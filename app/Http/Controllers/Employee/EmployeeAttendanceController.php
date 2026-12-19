<?php

namespace App\Http\Controllers\Employee;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class EmployeeAttendanceController extends Controller
{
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

    public function index()
    {
        return view('employee.attendance');
    }

    // Data for the page (list + summary)
    public function data(Request $request)
    {
        $this->autoCheckoutMissed();

        $companyId  = Session::get('company_id');
        $employeeId = Session::get('employeeId');
        $month      = trim((string) $request->input('month', ''));

        if (!$companyId || !$employeeId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $base = DB::table('attendance as a')
            ->where('a.companyId', $companyId)
            ->where('a.employeeId', $employeeId)
            ->where('a.employeeSource', 'employee')
            ->where('a.delete', 0);

        if (preg_match('/^\d{4}-\d{2}$/', $month)) {
            $base->whereRaw("DATE_FORMAT(a.date, '%Y-%m') = ?", [$month]);
        }

        $rows = $base
            ->select([
                'a.id',
                'a.employeeId',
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
            ])
            ->orderBy('a.date', 'desc')
            ->orderBy('a.id', 'desc')
            ->limit(62)
            ->get();

        $data = $rows->map(function ($r) {
            $running = $r->checkIn && !$r->checkOut && $r->date === today()->toDateString();

            $duration = '-';
            if ($r->checkIn && $r->checkOut) {
                $duration = Carbon::parse($r->checkIn)
                    ->diff(Carbon::parse($r->checkOut))
                    ->format('%H:%I:%S');
            }

            return [
                'id'               => $r->id,
                'date'             => $r->date ? Carbon::parse($r->date)->format('d-m-Y') : '',
                'dateRaw'          => $r->date,
                'employeeCode'     => $r->employeeId,   // ← fallback: numeric id
                'checkIn'          => $r->checkIn ? Carbon::parse($r->checkIn)->format('h:i:s A') : '-',
                'checkOut'         => $r->checkOut ? Carbon::parse($r->checkOut)->format('h:i:s A') : '-',
                'duration'         => $duration,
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

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $companyId  = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        if (!$companyId || !$employeeId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $active = Employee::where('id', $employeeId)->where('companyId', $companyId)
            ->where('delete', 0)->where('status', 1)->exists();
        if (!$active) {
            return response()->json(['message' => 'Your account is not active.'], 403);
        }

        $type = $request->validate(['_type' => 'required|in:checkIn,checkOut'])['_type'];

        $request->validate([
            "{$type}Photo"    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            "{$type}Lat"      => 'required|numeric|between:-90,90',
            "{$type}Lng"      => 'required|numeric|between:-180,180',
            "{$type}Location" => 'nullable|string|max:500',
        ], [
            "{$type}Photo.required" => 'Please capture a photo.',
            "{$type}Photo.image"    => 'The file must be a photo.',
            "{$type}Photo.max"      => 'Photo is too large (max 2 MB).',
            "{$type}Lat.required"   => 'Location is required.',
            "{$type}Lng.required"   => 'Location is required.',
        ]);

        $keys = [
            'companyId'      => $companyId,
            'employeeId'     => $employeeId,
            'employeeSource' => 'employee',
            'date'           => today()->toDateString(),
        ];

        $path = null;

        try {
            DB::transaction(function () use ($request, $keys, $type, $employeeId, &$path) {
                $a = Attendance::where($keys)->lockForUpdate()->first() ?? new Attendance($keys);

                // New row, or reuse a soft-deleted one; never touch an existing row's creator
                if (!$a->exists || (int) $a->getRawOriginal('delete') === 1) {
                    $a->forceFill([
                        'branchId'    => Session::get('branch_id', 0),
                        'createdBy'   => $employeeId,
                        'createdType' => 'Employee',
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
                    (bool) $a->$type                     => 'Already captured for today.',
                    $type === 'checkOut' && !$a->checkIn => 'Check in first.',
                    default                              => null,
                };
                if ($error) {
                    throw ValidationException::withMessages(['_type' => $error]);
                }

                $file = $request->file("{$type}Photo");
                $name = $file->hashName();
                $file->move(public_path('upload/attendance'), $name);
                $path = "upload/attendance/{$name}";

                $a->forceFill([
                    $type             => now()->format('H:i:s'),
                    "{$type}Photo"    => $path,
                    "{$type}Lat"      => $request->input("{$type}Lat"),
                    "{$type}Lng"      => $request->input("{$type}Lng"),
                    "{$type}Location" => $request->input("{$type}Location"),
                    'status'          => $type === 'checkIn' ? 'Checked In' : 'Checked Out',
                ])->save();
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
