<?php

namespace App\Services;

use App\Models\EmployeeSalaryRecord;
use App\Models\Festival;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalaryCalculationService
{
    private const DAILY_WORKING_MINUTES = 480;

    /**
     * Calculate and save daily salary records for one employee/month.
     */
    public function calculateAndSaveEmployeeMonth(
        $companyId,
        $employeeId,
        string $month,
        string $employeeSource = 'employee'
    ): array {
        $startDate = Carbon::createFromFormat('!Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        if ($endDate->gt(today())) {
            $endDate = today()->copy();
        }

        if ($startDate->gt(today())) {
            return [];
        }

        // Latest employee registration
        $profile = DB::table('employeeregister')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', $employeeSource)
            ->where('delete', 0)
            ->orderByDesc('id')
            ->first();

        if (!$profile) {
            return [];
        }

        $basicSalary = (float) ($profile->basicSalary ?? 0);

        $weeklyOff = $profile->weeklyOff ?: 'Sunday';

        // Calculate working days excluding all weekly offs
        $totalMonthDays = $startDate->daysInMonth;
        $weeklyOffCount = 0;

        for (
            $day = $startDate->copy();
            $day->lte($startDate->copy()->endOfMonth());
            $day->addDay()
        ) {
            if ($day->format('l') === $weeklyOff) {
                $weeklyOffCount++;
            }
        }

        $monthlyWorkingDays = max(
            0,
            $totalMonthDays - $weeklyOffCount
        );

        $perDaySalary = $monthlyWorkingDays > 0
            ? round($basicSalary / $monthlyWorkingDays, 2)
            : 0;

        $perHourSalary = $perDaySalary / 8;

        // Employee's assigned shift
        $shift = DB::table('shift')
            ->where('id', $profile->shiftId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 1)
            ->first();

        // Company Attendance Settings
        $attendanceSetting = DB::table('attendancesetting')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->orderByDesc('id')
            ->first();

        // Overtime settings
        $overtimeBuffer = max(
            0,
            (int) ($attendanceSetting->overtimeBufferPeriod ?? 0)
        );

        $overtimePeriod = max(
            1,
            (int) ($attendanceSetting->overtimePeriod ?? 60)
        );

        // Late penalty settings
        $latePenaltyEnabled = (bool) (
            $attendanceSetting->lateComingPenalty ?? false
        );

        $allowedLateDays = max(
            0,
            (int) ($attendanceSetting->lateComingAllowedDays ?? 0)
        );

        // Attendance records
        $attendanceRecords = DB::table('attendance')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', $employeeSource)
            ->where('delete', 0)
            ->whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->orderByDesc('id')
            ->get()
            ->unique('date')
            ->keyBy('date');

        // Calculate all monthly late marks and penalty-eligible late marks
        $lateMarks = [];
        $penaltyLateMarks = [];
        $lateCount = 0;

        if ($shift && $shift->shiftStartTime) {
            foreach ($attendanceRecords->sortBy('date') as $record) {
                if (!$record->checkIn) {
                    continue;
                }

                $dateRaw = Carbon::parse($record->date)->toDateString();

                $shiftStart = Carbon::parse(
                    $dateRaw . ' ' . $shift->shiftStartTime
                );

                $lateLimit = $shiftStart->copy()->addMinutes(
                    (int) ($shift->graceTime ?? 0)
                );

                $checkIn = Carbon::parse(
                    $dateRaw . ' ' . $record->checkIn
                );

                if ($checkIn->gt($lateLimit)) {
                    $lateCount++;
                    $lateMarks[$dateRaw] = true;

                    if ($latePenaltyEnabled && $lateCount > $allowedLateDays) {
                        $penaltyLateMarks[$dateRaw] = true;
                    }
                }
            }
        }

        // Festivals
        $festivalMap = Festival::dateMap(
            $companyId,
            $startDate->toDateString(),
            $endDate->toDateString()
        );

        // Approved leaves
        $leaves = LeaveApplication::where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('delete', 0)
            ->where('status', 'Approved')
            ->whereDate('fromDate', '<=', $endDate->toDateString())
            ->whereDate('toDate', '>=', $startDate->toDateString())
            ->get();

        if ($employeeSource !== 'employee') {
            $leaves = collect();
        }

        $savedRecords = [];

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {
            $dateRaw = $date->toDateString();
            $isToday = $dateRaw === today()->toDateString();

            $attendance = $attendanceRecords->get($dateRaw);
            $festival = $festivalMap[$dateRaw] ?? null;

            $hasAttendance = $attendance && !empty($attendance->checkIn)
                && ($isToday || (!empty($attendance->checkOut) && $attendance->checkOut !== '23:59:59'));

            // Preserve already finalized records.
            $existing = EmployeeSalaryRecord::where('companyId', $companyId)
                ->where('employeeId', $employeeId)
                ->where('employeeSource', $employeeSource)
                ->where('date', $dateRaw)
                ->where('delete', 0)
                ->first();

            $monthLocked = today()->gt($startDate->copy()->addMonth()->day(10));

            if (
                $monthLocked &&
                $existing &&
                $existing->calculationStatus === 'Finalized' &&
                (float) $existing->basicSalary > 0
            ) {
                $savedRecords[] = $existing;
                continue;
            }

            $actualMinutes = 0;
            $overtimeMinutes = 0;
            $payableMinutes = 0;
            $status = 'Absent';

            // Actual working minutes
            if ($attendance && $attendance->checkIn) {
                $checkIn = Carbon::parse(
                    $dateRaw . ' ' . $attendance->checkIn
                );

                if ($attendance->checkOut && $attendance->checkOut !== '23:59:59') {
                    $checkOut = Carbon::parse($dateRaw . ' ' . $attendance->checkOut);
                } elseif (!$attendance->checkOut && $isToday) {
                    $checkOut = now();
                } else {
                    $checkOut = null; // forgot to check out: no pay for worked time
                }

                if ($checkOut && $checkOut->gt($checkIn)) {
                    $workedSeconds = $checkIn->diffInSeconds($checkOut);

                    // Subtract actual break overlap
                    if ($shift && $shift->breakStart && $shift->breakEnd) {
                        $breakStart = Carbon::parse(
                            $dateRaw . ' ' . $shift->breakStart
                        );

                        $breakEnd = Carbon::parse(
                            $dateRaw . ' ' . $shift->breakEnd
                        );

                        if ($breakEnd->lt($breakStart)) {
                            $breakEnd->addDay();
                        }

                        $overlapStart = $checkIn->copy()->max($breakStart);
                        $overlapEnd = $checkOut->copy()->min($breakEnd);

                        if ($overlapEnd->gt($overlapStart)) {
                            $workedSeconds -= $overlapStart->diffInSeconds(
                                $overlapEnd
                            );
                        }
                    }

                    $actualMinutes = max(
                        0,
                        (int) floor($workedSeconds / 60)
                    );
                }
            }

            // Overtime calculation based on assigned shift
            $shiftWorkingMinutes = (int) round(
                ((float) ($shift->totalWorkingHours ?? 8)) * 60
            );

            if ($shiftWorkingMinutes <= 0) {
                $shiftWorkingMinutes = self::DAILY_WORKING_MINUTES;
            }

            $eligibleOvertimeMinutes = max(
                0,
                $actualMinutes - $shiftWorkingMinutes - $overtimeBuffer
            );

            $overtimeMinutes = $eligibleOvertimeMinutes > 0
                ? (int) (ceil($eligibleOvertimeMinutes / $overtimePeriod) * $overtimePeriod)
                : 0;

            $overtimeRate = (float) ($attendanceSetting->overtimePayPerHour ?? 0);

            if (stripos((string) ($attendanceSetting->overtimeType ?? ''), 'Percentage') !== false) {
                $overtimeRate = $perHourSalary * $overtimeRate / 100;
            }

            $overtimePay = round(($overtimeMinutes / 60) * $overtimeRate, 2);

            $workingPayableMinutes = min(
                $actualMinutes,
                self::DAILY_WORKING_MINUTES
            );

            // Late penalty calculation
            $latePenalty = 0;

            if (isset($penaltyLateMarks[$dateRaw])) {
                $lateRate = (float) ($attendanceSetting->latePerDayPenalty ?? 0);

                if (stripos((string) ($attendanceSetting->latePenaltyPeriod ?? ''), 'Percentage') !== false) {
                    $latePenalty = $perDaySalary * $lateRate / 100;
                } else {
                    $latePenalty = $lateRate;
                }

                $latePenalty = round($latePenalty, 2);
            }

            // Approved leave for this date
            $leave = $leaves->first(function ($item) use ($dateRaw) {
                return $dateRaw >= Carbon::parse($item->fromDate)->toDateString()
                    && $dateRaw <= Carbon::parse($item->toDate)->toDateString();
            });

            /*
             * Festival calculation
             */
            if ($festival) {
                if ($festival['day_type'] === 'full') {
                    $payableMinutes = $festival['is_paid']
                        ? self::DAILY_WORKING_MINUTES
                        : 0;

                    $status = $festival['is_paid']
                        ? 'Paid Holiday'
                        : 'Unpaid Holiday';
                } elseif ($festival['day_type'] === 'half') {
                    if ($festival['is_paid']) {
                        // Paid half festival:
                        // No attendance = 0.5
                        // Attendance = 1
                        $payableMinutes = ($hasAttendance || ($leave && $leave->isPaid))
                            ? self::DAILY_WORKING_MINUTES
                            : 240;

                        $status = 'Paid Half Festival';
                    } else {
                        // Unpaid half festival:
                        // No attendance = 0
                        // Attendance = 0.5
                        $payableMinutes = ($hasAttendance ? 240 : 0) + ($leave && $leave->isPaid ? 240 : 0);

                        $status = 'Unpaid Half Festival';
                    }
                }

                /*
             * Weekly Off calculation
             */
            } elseif ($date->format('l') === $weeklyOff) {

                // Week Off salary only when employee checks in
                $payableMinutes = $hasAttendance
                    ? $workingPayableMinutes
                    : 0;

                $status = 'Week Off';

                /*
             * Approved Leave calculation
             */
            } elseif ($leave) {
                $paidLeaves = $leaves->filter(fn($item) => (bool) $item->isPaid
                    && $dateRaw >= Carbon::parse($item->fromDate)->toDateString()
                    && $dateRaw <= Carbon::parse($item->toDate)->toDateString());

                $isPaid = $paidLeaves->isNotEmpty();

                $leaveMinutes = min(480, $paidLeaves->sum(
                    fn($item) => str_contains((string) $item->dayType, 'half') ? 240 : 480
                ));

                $payableMinutes = $isPaid
                    ? min(
                        self::DAILY_WORKING_MINUTES,
                        $workingPayableMinutes + $leaveMinutes
                    )
                    : $workingPayableMinutes;

                $status = $isPaid ? 'Paid Leave' : 'Unpaid Leave';

                /*
             * Normal attendance
             */
            } elseif ($attendance && $attendance->checkIn) {
                $payableMinutes = $workingPayableMinutes;

                $status = $attendance->status ?: 'Present';

                /*
             * No attendance
             */
            } elseif ($isToday) {
                $status = 'Not Checked In';
            } else {
                $status = 'Absent';
            }

            $payableMinutes = min(
                self::DAILY_WORKING_MINUTES,
                max(0, $payableMinutes)
            );

            $payableDays = round(
                $payableMinutes / self::DAILY_WORKING_MINUTES,
                2
            );

            $earnedSalary = round(
                ($payableMinutes / 60) * $perHourSalary,
                2
            );

            $calculationStatus = $isToday &&
                (!$hasAttendance || !$attendance->checkOut)
                ? 'Pending'
                : 'Finalized';

            $recordData = [
                'companyId' => $companyId,
                'branchId' => $attendance->branchId
                    ?? $profile->branchId
                    ?? null,
                'employeeId' => $employeeId,
                'employeeSource' => $employeeSource,
                'date' => $dateRaw,

                'basicSalary' => $basicSalary,
                'perDaySalary' => $perDaySalary,
                'perHourSalary' => $perHourSalary,

                'actualWorkingMinutes' => $actualMinutes,
                'payableMinutes' => $payableMinutes,
                'overtimeMinutes' => $overtimeMinutes,
                'overtimePay' => $overtimePay,
                'lateMark' => isset($lateMarks[$dateRaw]) ? 1 : 0,
                'latePenalty' => $latePenalty,

                'payableDays' => $payableDays,
                'earnedSalary' => $earnedSalary,

                'attendanceStatus' => $status,
                'calculationStatus' => $calculationStatus,
                'delete' => 0,
            ];

            $savedRecords[] = EmployeeSalaryRecord::updateOrCreate(
                [
                    'companyId' => $companyId,
                    'employeeId' => $employeeId,
                    'employeeSource' => $employeeSource,
                    'date' => $dateRaw,
                ],
                $recordData
            );
        }

        return $savedRecords;
    }
}
