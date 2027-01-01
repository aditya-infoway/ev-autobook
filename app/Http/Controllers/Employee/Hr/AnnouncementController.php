<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AnnouncementController extends Controller
{
    private function company(): int
    {
        abort_unless(session('company_id') && session('employeeId'), 401);

        return session('company_id');
    }

    private function categories()
    {
        return DB::table('hr_announcement_categories')->where('company_id', $this->company());
    }

    private function staff()
    {
        return DB::table('employee')->where('companyId', $this->company())->where('delete', 0);
    }

    private function records()
    {
        return DB::table('hr_announcements')->where('company_id', $this->company());
    }

    private function visible()
    {
        $query = $this->records();
        if (! request()->routeIs('employee.hr.announcements.*')) {
            $query->where('publish_date', '<=', today()->toDateString())
                ->whereIn('id', DB::table('hr_announcement_recipients')
                    ->where('employee_id', session('employeeId'))->select('announcement_id'));
        }

        return $query;
    }

    public function category()
    {
        return view('employee.hr.announcement_category');
    }

    public function announcements()
    {
        return view('employee.hr.announcements', [
            'categories' => $this->categories()->orderBy('name')->get(),
            'employees' => $this->staff()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function categoryData()
    {
        return response()->json(['data' => $this->categories()->get()]);
    }

    public function saveCategory(Request $request, ?int $id = null)
    {
        if ($id) {
            abort_unless($this->categories()->where('id', $id)->exists(), 404);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('hr_announcement_categories')
                ->where('company_id', $this->company())->ignore($id)],
            'active' => 'required|boolean',
        ]);
        $data['updated_at'] = now();
        if ($id) {
            $this->categories()->where('id', $id)->update($data);
        } else {
            $this->categories()->insert($data + ['company_id' => $this->company(), 'created_at' => now()]);
        }

        return response()->noContent();
    }

    public function deleteCategory(int $id)
    {
        DB::transaction(function () use ($id) {
            $category = $this->categories()->where('id', $id);
            abort_unless($category->lockForUpdate()->first(), 404);
            if ($this->records()->where('category_id', $id)->exists()) {
                throw ValidationException::withMessages(['name' => 'This category is in use. Set it to inactive instead.']);
            }
            $category->delete();
        });

        return response()->noContent();
    }

    public function data()
    {
        $rows = $this->visible()->get();
        $ids = $rows->pluck('id');
        $names = $this->categories()->pluck('name', 'id');
        $media = DB::table('hr_announcement_media')->whereIn('announcement_id', $ids)
            ->get(['announcement_id', 'id', 'name', 'mime'])->groupBy('announcement_id');
        $hr = request()->routeIs('employee.hr.announcements.*');
        if ($hr) {
            $people = DB::table('hr_announcement_recipients')->whereIn('announcement_id', $ids)
                ->get()->groupBy('announcement_id');
        }
        foreach ($rows as $row) {
            $row->category = $names[$row->category_id];
            $row->media = $media->get($row->id, []);
            if ($hr) {
                $row->employees = $people->get($row->id, collect())->pluck('employee_id');
            }
        }

        return response()->json(['data' => $rows])->header('Cache-Control', 'private, no-store');
    }

    public function save(Request $request, ?int $id = null)
    {
        $values = $request->validate([
            'category_id' => 'required|integer|min:1',
            'title' => 'required|string|max:180',
            'message' => 'required|string|max:10000',
            'publish_date' => 'required|date_format:Y-m-d',
            'employees' => 'required|array|min:1',
            'employees.*' => 'required|integer|min:1|distinct',
            'media' => 'sometimes|array|max:10',
            'media.*' => 'file|mimes:jpg,jpeg,png,webp,pdf,mp4|max:10240',
            'remove' => 'sometimes|array',
            'remove.*' => 'integer|min:1',
        ]);
        $employees = $values['employees'];
        if ($this->staff()->whereIn('id', $employees)->count() !== count($employees)) {
            throw ValidationException::withMessages(['employees' => 'Select employees from this company.']);
        }
        $new = [];
        try {
            $removed = DB::transaction(function () use ($request, $id, $values, $employees, &$new) {
                $category = $this->categories()->where('id', $values['category_id'])->lockForUpdate()->first();
                $old = $id ? $this->records()->where('id', $id)->lockForUpdate()->first() : null;
                abort_if($id && ! $old, 404);
                if (! $category || (! $category->active && $old?->category_id != $category->id)) {
                    throw ValidationException::withMessages(['category_id' => 'Choose an active category.']);
                }
                $data = $request->only('category_id', 'title', 'message', 'publish_date') + ['updated_at' => now()];
                if ($id) {
                    $this->records()->where('id', $id)->update($data);
                } else {
                    $id = $this->records()->insertGetId($data + ['company_id' => $this->company(), 'created_at' => now()]);
                }
                DB::table('hr_announcement_recipients')->where('announcement_id', $id)->delete();
                DB::table('hr_announcement_recipients')->insert(array_map(fn ($employee) => ['employee_id' => $employee, 'announcement_id' => $id], $employees));
                $files = DB::table('hr_announcement_media')->where('announcement_id', $id);
                $remove = (clone $files)->whereIn('id', $values['remove'] ?? []);
                $paths = $remove->pluck('path')->all();
                $remove->delete();
                if ($files->count() + count($request->file('media', [])) > 10) {
                    throw ValidationException::withMessages(['media' => 'Keep up to 10 files per announcement.']);
                }
                foreach ($request->file('media', []) as $file) {
                    $path = $file->store('announcements/'.$this->company(), 'local');
                    if (! $path) {
                        throw new \RuntimeException('Media storage failed.');
                    }
                    $new[] = $path;
                    $files->insert(['announcement_id' => $id, 'path' => $path, 'mime' => $file->getMimeType(),
                        'name' => mb_substr($file->getClientOriginalName(), 0, 240)]);
                }

                return $paths;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($new);
            throw $e;
        }
        Storage::disk('local')->delete($removed);

        return response()->noContent();
    }

    public function delete(int $id)
    {
        $paths = DB::transaction(function () use ($id) {
            $row = $this->records()->where('id', $id);
            abort_unless($row->lockForUpdate()->first(), 404);
            $paths = DB::table('hr_announcement_media')->where('announcement_id', $id)->pluck('path')->all();
            $row->delete();

            return $paths;
        });
        Storage::disk('local')->delete($paths);

        return response()->noContent();
    }

    public function media(Request $request, int $id)
    {
        $file = DB::table('hr_announcement_media')->where('id', $id)
            ->whereIn('announcement_id', $this->visible()->select('id'))->first();
        abort_unless($file && Storage::disk('local')->exists($file->path), 404);

        return response()->file(Storage::disk('local')->path($file->path), [
            'Content-Type' => $file->mime, 'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ])->setContentDisposition($request->boolean('download') ? 'attachment' : 'inline',
            str_replace(['/', '\\', "\r", "\n"], '_', $file->name), preg_replace('/[^a-zA-Z0-9._ -]/', '_', $file->name));
    }
}
