<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeInterview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    // Change if your image column has another name
    private const EMPLOYEE_PHOTO = 'photo';
    private const CANDIDATE_PHOTO = 'photo';

    // Auto check-out for past days where check-out is missing
    private function autoCheckoutMissed()
    {
        DB::table('attendance')
            ->where('companyId', Session::get('company_id'))
            ->where('date', '<', today()->toDateString())
            ->whereNull('checkOut')
            ->whereNotNull('checkIn')
            ->where('delete', 0)
            ->update([
                'checkOut' => '23:59:59',
                'status'   => 'Checked Out',
                'updated'  => now(),
            ]);
    }

    public function dayIndex()
    {
        $today = today()->format('d-m-Y');

        return view('employee.hr.attendance_day', compact('today'));
    }

    public function dayData(Request $request)
    {
        $this->autoCheckoutMissed();

        return $this->buildData($request, true);
    }

    public function registerIndex()
    {
        return view('employee.hr.attendance_register');
    }

    public function registerData(Request $request)
    {
        $this->autoCheckoutMissed();

        return $this->buildData($request, false);
    }

    // DataTable JSON
    private function buildData(Request $request, $todayOnly)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw         = (int) $request->input('draw', 1);
        $start        = max(0, (int) $request->input('start', 0));
        $length       = min(100, max(1, (int) $request->input('length', 10)));
        $search       = trim((string) $request->input('search.value', ''));
        $filterName   = trim((string) $request->input('name', ''));
        $filterStatus = trim((string) $request->input('status', ''));

        $base = DB::table('attendance as a')
            ->leftJoin('employee as e', fn($j) => $j->on('a.employeeId', '=', 'e.id')
                ->where('a.employeeSource', 'employee'))
            ->leftJoin('employeeinterview as ei', fn($j) => $j->on('a.employeeId', '=', 'ei.id')
                ->where('a.employeeSource', 'interview'))
            ->select([
                'a.id',
                'a.employeeId',
                'a.employeeSource',
                'a.date',
                'a.checkIn',
                'a.checkOut',
                'a.status',
                'a.checkInPhoto',
                'a.checkOutPhoto',
                'a.checkInLocation',
                'a.checkInLat',
                'a.checkInLng',
                'a.checkOutLocation',
                'a.checkOutLat',
                'a.checkOutLng',
                DB::raw("CASE WHEN a.employeeSource = 'employee' THEN e.name ELSE ei.name END as employeeName"),
            ])
            ->where('a.companyId', $companyId)
            ->where('a.delete', 0);

        if ($todayOnly) {
            $date = (string) $request->input('date');
            $base->where('a.date', preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : today()->toDateString());
        }

        $total = (int) $base->count();

        foreach ([$search, $filterName] as $term) {
            if ($term !== '') {
                $base->where(function ($q) use ($term) {
                    $q->where('e.name', 'like', "%{$term}%")
                        ->orWhere('ei.name', 'like', "%{$term}%");
                });
            }
        }

        if ($filterStatus !== '') {
            $base->where('a.status', $filterStatus);
        }

        $filtered = (int) $base->count();

        $rows = $base->orderBy('a.date', 'desc')->orderBy('a.id', 'desc')
            ->offset($start)->limit($length)->get();

        $employeePhotos = Employee::where('companyId', $companyId)
            ->whereIn('id', $rows->where('employeeSource', 'employee')->pluck('employeeId'))
            ->get()->keyBy('id');
        $candidatePhotos = EmployeeInterview::where('companyId', $companyId)
            ->whereIn('id', $rows->where('employeeSource', 'interview')->pluck('employeeId'))
            ->get()->keyBy('id');

        $data = $rows->map(function ($r) use ($employeePhotos, $candidatePhotos) {
            $isEmployee = $r->employeeSource === 'employee';
            $person = ($isEmployee ? $employeePhotos : $candidatePhotos)->get($r->employeeId);
            $photo = $person?->getAttribute($isEmployee ? self::EMPLOYEE_PHOTO : self::CANDIDATE_PHOTO);
            $running = $r->checkIn && !$r->checkOut && $r->date === today()->toDateString();

            // No duration for auto check-out. Earlier time = next day.
            $duration = '-';
            if ($r->checkIn && $r->checkOut && $r->checkOut !== '23:59:59') {
                $in = Carbon::parse($r->checkIn);
                $out = Carbon::parse($r->checkOut);

                if ($out->lt($in)) {
                    $out->addDay();
                }

                $duration = $in->diff($out)->format('%H:%I:%S');
            }

            return [
                'id'               => $r->id,
                'encrypted_id'     => Crypt::encryptString((string) $r->id),
                'employeeId'       => $r->employeeId,
                'employeeName'     => $r->employeeName,
                'date'             => $r->date ? Carbon::parse($r->date)->format('Y-m-d') : '',
                'checkIn'          => $r->checkIn ? Carbon::parse($r->checkIn)->format('h:i:s A') : '-',
                'checkOut'         => $r->checkOut ? Carbon::parse($r->checkOut)->format('h:i:s A') : '-',
                'duration'         => $duration,
                'employeePhoto'    => $photo ? asset($photo) : null,
                'runningSeconds'   => $running
                    ? max(0, now()->timestamp - Carbon::parse("{$r->date} {$r->checkIn}")->timestamp)
                    : null,
                'checkInPhoto'     => $r->checkInPhoto ? asset($r->checkInPhoto) : null,
                'checkOutPhoto'    => $r->checkOutPhoto ? asset($r->checkOutPhoto) : null,
                'checkInLocation'  => $r->checkInLocation,
                'checkInLat'       => $r->checkInLat,
                'checkInLng'       => $r->checkInLng,
                'checkOutLocation' => $r->checkOutLocation,
                'checkOutLat'      => $r->checkOutLat,
                'checkOutLng'      => $r->checkOutLng,
                'status'           => $r->status,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function addForm()
    {
        $this->autoCheckoutMissed();
        $companyId = Session::get('company_id');

        [$employees, $interviewees] = $this->people($companyId);

        // Today's records, so selecting a person opens their edit form
        $editUrls = Attendance::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('date', today()->toDateString())
            ->get()
            ->mapWithKeys(fn($a) => [
                ($a->employeeSource === 'employee' ? 'emp_' : 'int_') . $a->employeeId
                => url('employee/hr/attendance-edit/' . Crypt::encryptString((string) $a->id)),
            ]);

        return view('employee.hr.attendance_form', compact('employees', 'interviewees', 'editUrls'));
    }

    public function store(Request $request)
    {
        $table = $request->input('employeeSource') === 'interview' ? 'employeeinterview' : 'employee';

        $request->validate([
            'employeeSource' => 'required|in:employee,interview',
            'employeeId'     => [
                'required',
                'integer',
                Rule::exists($table, 'id')
                    ->where('companyId', Session::get('company_id'))
                    ->where('delete', 0),
            ],
        ]);

        return $this->punch($request, (int) $request->employeeId, $request->employeeSource);
    }

    // Employees who can be checked in / out on a date
    public function bulkList(Request $request)
    {
        $input = $request->validate([
            'type' => 'required|in:checkIn,checkOut',
            'date' => 'required|date_format:Y-m-d|before_or_equal:today',
        ]);

        return response()->json($this->eligible($input['type'], $input['date'])->values());
    }

    public function bulkSave(Request $request)
    {
        $input = $request->validate([
            'type'        => 'required|in:checkIn,checkOut',
            'date'        => 'required|date_format:Y-m-d|before_or_equal:today',
            'time'        => 'required|date_format:H:i',
            'employees'   => 'required|array|min:1',
            'employees.*' => 'string',
            'lat'         => 'nullable|numeric|between:-90,90',
            'lng'         => 'nullable|numeric|between:-180,180',
            'location'    => 'nullable|string|max:500',
        ]);
        $type = $input['type'];
        $date = $input['date'];

        // HR can set Check-Out at any time.
        if ($type === 'checkIn' && Carbon::parse("{$date} {$input['time']}")->isFuture()) {
            throw ValidationException::withMessages([
                'time' => 'Check-in time cannot be in the future.',
            ]);
        }

        $selected = $this->eligible($type, $date)->whereIn('key', $input['employees']);
        if ($selected->isEmpty()) {
            throw ValidationException::withMessages(['employees' => 'No eligible employee selected.']);
        }

        DB::transaction(function () use ($selected, $type, $date, $input) {
            foreach ($selected as $p) {
                $keys = [
                    'companyId' => Session::get('company_id'),
                    'employeeId' => $p['id'],
                    'employeeSource' => $p['source'],
                    'date' => $date,
                ];
                $a = Attendance::where($keys)->lockForUpdate()->first() ?? new Attendance($keys);

                if ($type === 'checkIn') {
                    $a->forceFill([
                        'branchId' => Session::get('branch_id', 0),
                        'createdBy' => Session::get('employeeId', 0),
                        'createdType' => 'HR',
                        'delete' => 0,
                        'checkInPhoto' => null,
                        'checkOut' => null,
                        'checkOutPhoto' => null,
                        'checkOutLocation' => null,
                        'checkOutLat' => null,
                        'checkOutLng' => null,
                    ]);
                }

                // Editing a check-out keeps the old location if none is sent
                $keep = $type === 'checkOut';

                $a->forceFill([
                    $type => $input['time'] . ':00',
                    "{$type}Lat" => $input['lat'] ?? ($keep ? $a->{"{$type}Lat"} : null),
                    "{$type}Lng" => $input['lng'] ?? ($keep ? $a->{"{$type}Lng"} : null),
                    "{$type}Location" => $input['location'] ?? ($keep ? $a->{"{$type}Location"} : null),
                    'status' => $type === 'checkIn' ? 'Checked In' : 'Checked Out',
                ])->save();
            }
        });

        return response()->json(['success' => 'Attendance saved.']);
    }

    private function eligible(string $type, string $date)
    {
        $companyId = Session::get('company_id');
        abort_unless($companyId, 401);

        [$employees, $interviewees] = $this->people($companyId);
        $records = Attendance::where('companyId', $companyId)->where('delete', 0)
            ->where('date', $date)->get()
            ->keyBy(fn($a) => $a->employeeSource . '_' . $a->employeeId);

        $map = fn($list, $source) => $list->toBase()->map(fn($p) => [
            'key' => "{$source}_{$p->id}",
            'id' => $p->id,
            'source' => $source,
            'name' => trim($p->name . ' - ' . $p->mobileNo, ' -'),
        ]);

        return $map($employees, 'employee')->concat($map($interviewees, 'interview'))
            ->filter(function ($p) use ($records, $type) {
                $a = $records->get($p['key']);

                // Check-out: anyone who checked in, so HR can also correct it
                return $type === 'checkIn' ? !$a?->checkIn : (bool) $a?->checkIn;
            });
    }

    private function people($companyId)
    {
        $employees = Employee::where('companyId', $companyId)
            ->where('delete', 0)->where('status', 1)->orderBy('name')->get();

        $interviewees = EmployeeInterview::where('companyId', $companyId)
            ->where('delete', 0)->where('status', 'Selected')->orderBy('name')->get();

        return [$employees, $interviewees];
    }

    private function findRecord($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }

        return Attendance::where('id', $id)
            ->where('companyId', Session::get('company_id'))
            ->where('delete', 0)
            ->firstOrFail();
    }

    // Save one check-in or check-out
    private function punch(Request $request, int $employeeId, string $source)
    {
        $companyId = Session::get('company_id');
        abort_unless($companyId, 401);

        $type = $request->validate(['_type' => 'required|in:checkIn,checkOut'])['_type'];

        $request->validate([
            "{$type}Photo"    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            "{$type}Lat"      => 'required|numeric|between:-90,90',
            "{$type}Lng"      => 'required|numeric|between:-180,180',
            "{$type}Location" => 'nullable|string|max:500',
        ]);

        $path = null;

        try {
            DB::transaction(function () use ($request, $companyId, $employeeId, $source, $type, &$path) {
                $keys = [
                    'companyId'      => $companyId,
                    'employeeId'     => $employeeId,
                    'employeeSource' => $source,
                    'date'           => today()->toDateString(),
                ];

                $a = Attendance::where($keys)->lockForUpdate()->first() ?? new Attendance($keys);

                // New row, or reuse a soft-deleted one
                if (!$a->exists || (int) $a->getRawOriginal('delete') === 1) {
                    $a->forceFill([
                        'branchId'    => Session::get('branch_id', 0),
                        'createdBy'   => Session::get('employeeId', 0),
                        'createdType' => 'HR',
                        'delete'      => 0,
                        'checkIn' => null,
                        'checkInPhoto' => null,
                        'checkInLocation' => null,
                        'checkInLat' => null,
                        'checkInLng' => null,
                        'checkOut' => null,
                        'checkOutPhoto' => null,
                        'checkOutLocation' => null,
                        'checkOutLat' => null,
                        'checkOutLng' => null,
                    ]);
                }

                $error = match (true) {
                    (bool) $a->$type => 'Already captured for today.',
                    $type === 'checkOut' && !$a->checkIn => 'Check in first.',
                    default => null,
                };
                if ($error) {
                    throw ValidationException::withMessages(['_type' => $error]);
                }

                $file = $request->file("{$type}Photo");
                $name = $file->hashName();
                $file->move(public_path('upload/attendance'), $name);
                $path = "upload/attendance/{$name}";

                $a->$type = now()->format('H:i:s');
                $a->{"{$type}Photo"} = $path;
                foreach (['Lat', 'Lng', 'Location'] as $field) {
                    $a->{$type . $field} = $request->input($type . $field);
                }
                $a->status = $type === 'checkIn' ? 'Checked In' : 'Checked Out';
                $a->save();
            });
        } catch (\Throwable $e) {
            if ($path && is_file(public_path($path))) {
                unlink(public_path($path));
            }
            throw $e;
        }

        return response()->json(['success' => 'Attendance saved successfully!']);
    }
}
