<?php

namespace App\Http\Controllers\Employee;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeeSalaryRecord;
use App\Services\SalaryCalculationService;
use App\Models\Festival;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class EmployeeAttendanceController extends Controller
{
    // Auto check-out for past working days only
    // Skip Weekly Off and Full-Day Festival dates
    private function autoCheckoutMissed()
    {
        DB::table('attendance')
            ->where('companyId', Session::get('company_id'))
            ->where('employeeId', Session::get('employeeId'))
            ->where('employeeSource', 'employee')
            ->where('date', '<', today()->toDateString())
            ->whereNotNull('checkIn')
            ->whereNull('checkOut')
            ->where('delete', 0)
            ->update(['checkOut' => '23:59:59', 'status' => 'Checked Out', 'updated' => now()]);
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

        // Get employee's latest registered Weekly Off
        $weeklyOff = DB::table('employeeregister')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', 'employee')   // added
            ->where('delete', 0)                    // added: skip deleted records
            ->orderByDesc('id')
            ->value('weeklyOff');

        // Legacy fallback if Weekly Off is not configured
        $weeklyOff = $weeklyOff ?: 'Sunday';

        // Get employee's assigned Shift Master details
        $shift = DB::table('employeeregister as er')
            ->join('shift as s', 's.id', '=', 'er.shiftId')
            ->where('er.companyId', $companyId)
            ->where('er.employeeId', $employeeId)
            ->where('er.employeeSource', 'employee')
            ->where('er.delete', 0)
            ->where('s.companyId', $companyId)
            ->where('s.delete', 0)
            ->where('s.status', 1)
            ->orderByDesc('er.id')
            ->select(
                's.shiftStartTime',
                's.shiftEndTime',
                's.graceTime',
                's.breakStart',
                's.breakEnd',
                's.totalWorkingHours'
            )
            ->first();

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        try {
            $startDate = Carbon::createFromFormat('!Y-m', $month)->startOfMonth();
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Invalid month'], 422);
        }

        $endDate = $startDate->copy()->endOfMonth();

        if ($endDate->gt(today())) {
            $endDate = today()->copy();
        }

        // Get active Festival / Holiday dates for selected month
        $festivalMap = Festival::dateMap(
            $companyId,
            $startDate->toDateString(),
            $endDate->toDateString()
        );

        $leaveRows = DB::table('leaveapplication as l')
            ->leftJoin('leavetype as t', 't.id', '=', 'l.leaveTypeId')
            ->where('l.companyId', $companyId)
            ->where('l.employeeId', $employeeId)
            ->where('l.delete', 0)
            ->where('l.status', 'Approved')
            ->where('l.fromDate', '<=', $endDate->toDateString())
            ->where('l.toDate', '>=', $startDate->toDateString())
            ->select(
                'l.id',
                'l.fromDate',
                'l.toDate',
                'l.dayType',
                'l.totalDays',
                'l.isPaid',
                'l.leaveTypeId',
                't.sandwichRule'
            )
            ->get();

        $rows = DB::table('attendance as a')
            ->where('a.companyId', $companyId)
            ->where('a.employeeId', $employeeId)
            ->where('a.employeeSource', 'employee')
            ->where('a.delete', 0)
            ->whereBetween('a.date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->orderBy('a.date', 'desc')
            ->orderBy('a.id', 'desc')
            ->get()
            ->groupBy(function ($row) {
                return Carbon::parse($row->date)->toDateString();
            });

        // Calculate and save daily salary records
        $salaryService = app(SalaryCalculationService::class);

        $salaryService->calculateAndSaveEmployeeMonth(
            $companyId,
            $employeeId,
            $month,
            'employee'
        );

        // Get saved overtime and late penalty calculations
        $salaryRecords = EmployeeSalaryRecord::where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', 'employee')
            ->where('delete', 0)
            ->whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->get()
            ->keyBy(function ($record) {
                return Carbon::parse($record->date)->toDateString();
            });

        // Map approved leaves date-wise
        $leaveMap = [];

        foreach ($leaveRows as $leave) {

            $leaveStart = Carbon::parse($leave->fromDate)->max($startDate);
            $leaveEnd = Carbon::parse($leave->toDate)->min($endDate);

            $leaveDates = [];

            // Identify eligible working dates
            for ($d = $leaveStart->copy(); $d->lte($leaveEnd); $d->addDay()) {

                $dateKey = $d->toDateString();
                $festival = $festivalMap[$dateKey] ?? null;

                if (
                    $d->format('l') === $weeklyOff ||
                    ($festival && $festival['day_type'] === 'full')
                ) {
                    continue;
                }

                $leaveDates[] = $dateKey;
            }

            if (empty($leaveDates)) {
                continue;
            }

            // Half-day leave
            if ($leave->dayType !== 'full') {

                $dateKey = $leaveDates[0];
                $daysToApply = [$dateKey => 0.5];
            } else {

                $daysToApply = [];

                // Sandwich rule: count dates between first and last eligible dates
                if ((bool) $leave->sandwichRule) {

                    $firstDate = Carbon::parse($leaveDates[0]);
                    $lastDate = Carbon::parse(end($leaveDates));

                    for ($d = $firstDate->copy(); $d->lte($lastDate); $d->addDay()) {
                        $daysToApply[$d->toDateString()] = 1;
                    }
                } else {

                    // Normal full-day leave
                    foreach ($leaveDates as $dateKey) {

                        $festival = $festivalMap[$dateKey] ?? null;

                        $daysToApply[$dateKey] =
                            ($festival && $festival['day_type'] === 'half')
                            ? 0.5
                            : 1;
                    }
                }
            }

            // Store paid/unpaid leave fractions
            foreach ($daysToApply as $dateKey => $days) {

                if (!isset($leaveMap[$dateKey])) {
                    $leaveMap[$dateKey] = [
                        'paid' => 0,
                        'unpaid' => 0,
                    ];
                }

                $key = (bool) $leave->isPaid ? 'paid' : 'unpaid';

                $leaveMap[$dateKey][$key] += $days;

                // Prevent total leave from exceeding one day
                $total = $leaveMap[$dateKey]['paid']
                    + $leaveMap[$dateKey]['unpaid'];

                if ($total > 1) {
                    $excess = $total - 1;

                    $leaveMap[$dateKey][$key] -= $excess;
                }
            }
        }

        $data = [];

        // Generate every date in selected month
        for ($date = $endDate->copy(); $date->gte($startDate); $date->subDay()) {

            $dateRaw = $date->toDateString();

            // Get Festival details for current date
            $festival = $festivalMap[$dateRaw] ?? null;

            // Use existing attendance record when available
            $record = $rows->get($dateRaw)?->first();

            if ($record) {
                // Calculate Late Mark
                $lateMark = false;

                if ($record->checkIn && $shift && $shift->shiftStartTime) {
                    $shiftStart = Carbon::parse($dateRaw . ' ' . $shift->shiftStartTime);
                    $lateLimit = $shiftStart->copy()->addMinutes((int) $shift->graceTime);
                    $checkInTime = Carbon::parse($dateRaw . ' ' . $record->checkIn);

                    $lateMark = $checkInTime->gt($lateLimit);
                }

                // Calculate Early Departure
                $early = false;

                if ($record->checkOut && $shift && $shift->shiftEndTime) {
                    $shiftEnd = Carbon::parse($dateRaw . ' ' . $shift->shiftEndTime);
                    $checkOutTime = Carbon::parse($dateRaw . ' ' . $record->checkOut);

                    $early = $checkOutTime->lt($shiftEnd);
                }
                $running = $record->checkIn &&
                    !$record->checkOut &&
                    $dateRaw === today()->toDateString();

                $duration = '-';

                if ($record->checkIn && $record->checkOut && $record->checkOut !== '23:59:59') {
                    $duration = Carbon::parse($record->checkIn)
                        ->diff(Carbon::parse($record->checkOut))
                        ->format('%H:%I:%S');
                }

                // Calculate Half Day
                $halfDay = false;

                if ($record->checkIn && $record->checkOut && $record->checkOut !== '23:59:59' && $shift && $shift->totalWorkingHours) {
                    $checkInTime = Carbon::parse($dateRaw . ' ' . $record->checkIn);
                    $checkOutTime = Carbon::parse($dateRaw . ' ' . $record->checkOut);

                    // Total elapsed working seconds
                    $workedSeconds = max(0, $checkInTime->diffInSeconds($checkOutTime, false));

                    // Calculate actual break overlap
                    if ($shift->breakStart && $shift->breakEnd) {
                        $breakStart = Carbon::parse($dateRaw . ' ' . $shift->breakStart);
                        $breakEnd = Carbon::parse($dateRaw . ' ' . $shift->breakEnd);

                        $overlapStart = $checkInTime->max($breakStart);
                        $overlapEnd = $checkOutTime->min($breakEnd);

                        if ($overlapEnd->gt($overlapStart)) {
                            $workedSeconds -= $overlapEnd->diffInSeconds($overlapStart);
                        }
                    }

                    // Half Day threshold = 50% of required hours + 1 hour
                    $requiredSeconds = (float) $shift->totalWorkingHours * 3600;
                    $halfDayThreshold = ($requiredSeconds / 2) + 3600;

                    $halfDay = $workedSeconds < $halfDayThreshold;
                }

                $leaveForDate = $leaveMap[$dateRaw] ?? [
                    'paid' => 0,
                    'unpaid' => 0,
                ];

                $leavePaidDays = (float) $leaveForDate['paid'];
                $leaveUnpaidDays = (float) $leaveForDate['unpaid'];

                $presentDays = ($record->checkIn)
                    ? max(0, 1 - $leavePaidDays - $leaveUnpaidDays)
                    : 0;

                $data[] = [
                    'id' => $record->id,
                    'date' => $date->format('d-m-Y'),
                    'dateRaw' => $dateRaw,
                    'employeeCode' => $record->employeeId,
                    'checkIn' => $record->checkIn
                        ? Carbon::parse($record->checkIn)->format('h:i:s A') : '-',
                    'checkOut' => $record->checkOut
                        ? Carbon::parse($record->checkOut)->format('h:i:s A') : '-',
                    'duration' => $duration,
                    'runningSeconds' => $running
                        ? max(0, now()->timestamp -
                            Carbon::parse("{$dateRaw} {$record->checkIn}")->timestamp)
                        : null,
                    'checkInPhoto' => $record->checkInPhoto
                        ? asset($record->checkInPhoto) : null,
                    'checkOutPhoto' => $record->checkOutPhoto
                        ? asset($record->checkOutPhoto) : null,
                    'checkInLocation' => $record->checkInLocation,
                    'checkInLat' => $record->checkInLat,
                    'checkInLng' => $record->checkInLng,
                    'checkOutLocation' => $record->checkOutLocation,
                    'checkOutLat' => $record->checkOutLat,
                    'checkOutLng' => $record->checkOutLng,
                    'lateMark' => $lateMark,
                    'overtimeMinutes' => (int) ($salaryRecords->get($dateRaw)->overtimeMinutes ?? 0),
                    'overtimePay' => (float) ($salaryRecords->get($dateRaw)->overtimePay ?? 0),
                    'latePenalty' => (float) ($salaryRecords->get($dateRaw)->latePenalty ?? 0),
                    'early' => $early,
                    'halfDay' => $halfDay,
                    'leavePaidDays' => $leavePaidDays,
                    'leaveUnpaidDays' => $leaveUnpaidDays,
                    'presentDays' => $presentDays,

                    // Festival details
                    'festivalName' => $festival['name'] ?? null,
                    'festivalType' => $festival['holiday_type'] ?? null,
                    'festivalDayType' => $festival['day_type'] ?? null,
                    'festivalPaid' => $festival['is_paid'] ?? null,
                    'festivalHalfDay' => $festival && $festival['day_type'] === 'half',

                    'status' => $record->status ?: 'Present',
                ];

                continue;
            }

            // Missing attendance record
            $leaveForDate = $leaveMap[$dateRaw] ?? [
                'paid' => 0,
                'unpaid' => 0,
            ];

            $leavePaidDays = (float) $leaveForDate['paid'];
            $leaveUnpaidDays = (float) $leaveForDate['unpaid'];

            $presentDays = 0;

            $festival = $festivalMap[$dateRaw] ?? null;

            if ($festival && $festival['day_type'] === 'full') {
                $status = $festival['is_paid']
                    ? 'Paid Holiday'
                    : 'Unpaid Holiday';
            } elseif ($date->format('l') === $weeklyOff) {
                $status = 'Week Off';
            } elseif ($leavePaidDays > 0 && $leaveUnpaidDays > 0) {
                $status = 'Leave';
            } elseif ($leavePaidDays > 0) {
                $status = 'Paid Leave';
            } elseif ($leaveUnpaidDays > 0) {
                $status = 'Unpaid Leave';
            } elseif ($date->isToday()) {
                $status = 'Not Checked In';
            } else {
                $status = 'Absent';
            }

            $data[] = [
                'id' => null,
                'date' => $date->format('d-m-Y'),
                'dateRaw' => $dateRaw,
                'employeeCode' => $employeeId,
                'checkIn' => '-',
                'checkOut' => '-',
                'duration' => '-',
                'runningSeconds' => null,
                'checkInPhoto' => null,
                'checkOutPhoto' => null,
                'checkInLocation' => null,
                'checkInLat' => null,
                'checkInLng' => null,
                'checkOutLocation' => null,
                'checkOutLat' => null,
                'checkOutLng' => null,
                'status' => $status,
                'leavePaidDays' => $leavePaidDays,
                'leaveUnpaidDays' => $leaveUnpaidDays,
                'presentDays' => $presentDays,
                'festivalName' => $festival['name'] ?? null,
                'festivalType' => $festival['holiday_type'] ?? null,
                'festivalDayType' => $festival['day_type'] ?? null,
                'festivalPaid' => $festival['is_paid'] ?? null,
                'festivalHalfDay' => $festival && $festival['day_type'] === 'half',
            ];
        }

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

    // public function address(Request $request)
    // {
    //     abort_unless(Session::get('employeeId'), 401);
    //     $v = $request->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180']);

    //     try {
    //         $res = Http::timeout(5)->get('https://maps.googleapis.com/maps/api/geocode/json', [
    //             'latlng'   => "{$v['lat']},{$v['lng']}",
    //             'language' => 'en',
    //             'key'      => config('services.google_geocoding.key'),
    //         ])->json();
    //     } catch (\Exception $e) {
    //         $res = null;
    //     }

    //     return response()->json(['address' => data_get($res, 'results.0.formatted_address')]);
    // }
}
