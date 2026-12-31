<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSetting;
use App\Models\EmployeeSalaryRecord;
use App\Services\SalaryCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OvertimePenaltyReportController extends Controller
{
    public function index(Request $request, SalaryCalculationService $salaryService)
    {
        $companyId = Session::get('company_id');
        abort_unless($companyId, 401);

        // Invalid or future month falls back to the current month
        $month = (string) $request->input('month');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) || $month > today()->format('Y-m')) {
            $month = today()->format('Y-m');
        }

        $start = Carbon::createFromFormat('!Y-m', $month);
        $end = $start->copy()->endOfMonth()->min(today());
        $range = [$start->toDateString(), $end->toDateString()];

        // Active people, keyed like "employee_5" / "interview_5"
        $people = DB::table('employee')
            ->where('companyId', $companyId)->where('delete', 0)
            ->get(['id', 'name', 'departmentType'])
            ->keyBy(fn($p) => "employee_{$p->id}");

        $people = $people->merge(
            DB::table('employeeinterview')
                ->where('companyId', $companyId)->where('delete', 0)
                ->where('status', 'Selected')
                ->get(['id', 'name'])
                ->keyBy(fn($p) => "interview_{$p->id}")
        );

        // Latest register entry of each person
        $profiles = DB::table('employeeregister')
            ->where('companyId', $companyId)->where('delete', 0)
            ->orderByDesc('id')->get()
            ->unique(fn($r) => "{$r->employeeSource}_{$r->employeeId}")
            ->keyBy(fn($r) => "{$r->employeeSource}_{$r->employeeId}")
            ->intersectByKeys($people);

        // Refresh the daily salary records for this month
        foreach ($profiles as $p) {
            $salaryService->calculateAndSaveEmployeeMonth($companyId, $p->employeeId, $month, $p->employeeSource);
        }

        $records = EmployeeSalaryRecord::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereBetween('date', $range)
            ->where(fn($q) => $q->where('overtimeMinutes', '>', 0)->orWhere('latePenalty', '>', 0))
            ->orderBy('date')
            ->get()
            ->groupBy(fn($r) => "{$r->employeeSource}_{$r->employeeId}");

        // Used for the penalty remark
        $checkIns = DB::table('attendance')
            ->where('companyId', $companyId)->where('delete', 0)
            ->whereBetween('date', $range)
            ->get(['employeeId', 'employeeSource', 'date', 'checkIn'])
            ->keyBy(fn($a) => "{$a->employeeSource}_{$a->employeeId}_" . Carbon::parse($a->date)->toDateString());

        $shiftStarts = DB::table('shift')
            ->where('companyId', $companyId)
            ->pluck('shiftStartTime', 'id');

        $penaltyType = AttendanceSetting::where('companyId', $companyId)
            ->where('delete', 0)->orderByDesc('id')
            ->value('latePenaltyPeriod');
        $amountLabel = $penaltyType === 'Percentage Per Day' ? 'percentage amount' : 'fixed amount';

        $rows = [];
        $details = [];

        foreach ($profiles as $key => $profile) {
            $days = $records->get($key);
            if (!$days) {
                continue;
            }

            $person = $people[$key];
            $overtime = [];
            $penalties = [];

            foreach ($days as $r) {
                $date = Carbon::parse($r->date);
                $base = [
                    'date' => $date->format('d M Y'),
                    'day' => $date->format('l'),
                    'sort' => $date->toDateString(),
                ];

                if ($r->overtimeMinutes > 0) {
                    $overtime[] = $base + [
                        'minutes' => (int) $r->overtimeMinutes,
                        'amount' => (float) $r->overtimePay,
                    ];
                }

                if ($r->latePenalty > 0) {
                    $checkIn = $checkIns->get("{$key}_{$base['sort']}")?->checkIn;
                    $shiftStart = $shiftStarts->get($profile->shiftId);
                    $remark = ucfirst($amountLabel);

                    if ($checkIn && $shiftStart) {
                        $late = (int) floor((strtotime($checkIn) - strtotime($shiftStart)) / 60);
                        if ($late > 0) {
                            $remark = "{$late} minutes late, {$amountLabel}";
                        }
                    }

                    $penalties[] = $base + [
                        'type' => 'Late Coming Penalty',
                        'amount' => (float) $r->latePenalty,
                        'remark' => $remark,
                    ];
                }
            }

            $code = $profile->employeeCode ?: $profile->employeeId;
            $department = ($person->departmentType ?? null) ?: $profile->branchLocation;

            $rows[] = [
                'key' => $key,
                'name' => $person->name,
                'code' => $code,
                'designation' => $profile->designation ?: '-',
                'department' => $department,
                'minutes' => array_sum(array_column($overtime, 'minutes')),
                'overtimePay' => round(array_sum(array_column($overtime, 'amount')), 2),
                'penalty' => round(array_sum(array_column($penalties, 'amount')), 2),
            ];

            $details[$key] = [
                'name' => $person->name,
                'meta' => implode(' · ', array_filter([$code, $profile->designation, $department])),
                'overtime' => $overtime,
                'penalties' => $penalties,
            ];
        }

        // Highest overtime first
        $rows = collect($rows)->sortByDesc('minutes')->values();

        return view('employee.hr.overtime_penalty_report', compact('rows', 'details', 'month'));
    }
}