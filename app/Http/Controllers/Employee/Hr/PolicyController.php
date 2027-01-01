<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PolicyController extends Controller
{
    private function company()
    {
        abort_unless(session('company_id') && session('employeeId'), 401);
        return session('company_id');
    }

    private function categories()
    {
        return DB::table('hr_policy_categories')->where('company_id', $this->company());
    }

    // public function categoryIndex()
    // {
    //     return view('employee.hr.policy_categories');
    // }
    public function categoryIndex()
    {
        $categories = $this->categories()
            ->latest('id')
            ->get(['id', 'name', 'status', 'created_at']);

        $employees = $this->employees()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('employee.hr.policy_categories', compact('categories', 'employees'));
    }

    public function categoryData()
    {
        return response()->json(['data' => $this->categories()->latest('id')
            ->get(['id', 'name', 'status', 'created_at'])]);
    }

    public function saveCategory(Request $request)
    {
        $company = $this->company();
        $id = $request->validate(['id' => 'nullable|integer|min:1'])['id'] ?? null;
        if ($id) {
            $this->categories()->where('id', $id)->firstOrFail();
        }
        $values = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('hr_policy_categories', 'name')->where('company_id', $company)->ignore($id)
            ],
            'status' => 'required|boolean',
        ]);
        $values['updated_at'] = now();
        if ($id) {
            $this->categories()->where('id', $id)->update($values);
        } else {
            DB::table('hr_policy_categories')->insert($values + ['company_id' => $company, 'created_at' => now()]);
        }
        return response()->noContent();
    }

    private function employees()
    {
        return DB::table('employee')->where('companyId', $this->company())->where('delete', 0);
    }

    public function create()
    {
        $categories = $this->categories()->where('status', 1)->orderBy('name')->get(['id', 'name']);
        $employees = $this->employees()->orderBy('name')->get(['id', 'name']);
        return view('employee.hr.create_policy', compact('categories', 'employees'));
    }

    public function data()
    {
        $rows = DB::table('hr_policies as p')
            ->join('hr_policy_categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.company_id', $this->company())->where('c.company_id', $this->company())
            ->select('p.id', 'p.title', 'p.created_at', 'c.name as category')
            ->selectSub(DB::table('hr_policy_employees')->selectRaw('COUNT(*)')
                ->whereColumn('policy_id', 'p.id'), 'recipients')
            ->latest('p.id')->get();
        return response()->json(['data' => $rows]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $values = $request->validate([
            'title' => 'required|string|max:180',
            'category_id' => ['required', 'integer', Rule::exists('hr_policy_categories', 'id')
                ->where('company_id', $company)->where('status', 1)],
            'document' => 'required|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,webp|extensions:pdf,doc,docx,jpg,jpeg,png,webp',
            'employees' => 'required|array|min:1',
            'employees.*' => 'required|integer|distinct|min:1',
        ], [
            'document.max' => 'Select a file up to 10 MB.',
            'document.mimes' => 'Upload a valid PDF, DOC, DOCX, JPG, JPEG, PNG or WebP file.',
            'document.extensions' => 'Upload a PDF, DOC, DOCX, JPG, JPEG, PNG or WebP file.',
            'employees.required' => 'Select at least one employee.',
        ]);
        $file = $request->file('document');
        $imageTypes = [
            'jpg' => IMAGETYPE_JPEG,
            'jpeg' => IMAGETYPE_JPEG,
            'png' => IMAGETYPE_PNG,
            'webp' => IMAGETYPE_WEBP
        ];
        $extension = strtolower($file->getClientOriginalExtension());
        if (isset($imageTypes[$extension])) {
            $image = @getimagesize($file->getRealPath());
            if (($image[2] ?? null) !== $imageTypes[$extension]) {
                throw ValidationException::withMessages(['document' => 'Choose a valid image that matches its file extension.']);
            }
        }

        $ids = $values['employees'];
        if ($this->employees()->whereIn('id', $ids)->count() !== count($ids)) {
            throw ValidationException::withMessages(['employees' => 'Select employees from this company.']);
        }

        $path = $file->store("hr-policies/$company", 'local');
        abort_unless($path, 500, 'Could not save document.');
        try {
            DB::transaction(function () use ($company, $values, $path, $ids) {
                $policy = DB::table('hr_policies')->insertGetId([
                    'company_id' => $company,
                    'category_id' => $values['category_id'],
                    'title' => $values['title'],
                    'path' => $path,
                    'created_by' => session('employeeId'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                foreach (array_chunk($ids, 500) as $chunk) {
                    DB::table('hr_policy_employees')->insert(array_map(fn($id) =>
                    ['policy_id' => $policy, 'employee_id' => $id], $chunk));
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }
        return response()->noContent();
    }

    public function preview(int $id)
    {
        $policy = DB::table('hr_policies as p')
            ->join('hr_policy_categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.company_id', $this->company())->where('c.company_id', $this->company())
            ->where('p.id', $id)->select('p.id', 'p.path', 'p.title', 'c.name as category')->firstOrFail();
        return \App\Services\PolicyPreview::show($policy, route('employee.hr.policy.download', $id));
    }

    public function download(int $id)
    {
        $policy = DB::table('hr_policies')->where('company_id', $this->company())->where('id', $id)->firstOrFail();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($policy->path), 404);
        $name = Str::slug($policy->title) ?: 'policy-' . $id;
        return $disk->download($policy->path, $name . '.' . pathinfo($policy->path, PATHINFO_EXTENSION));
    }
}
