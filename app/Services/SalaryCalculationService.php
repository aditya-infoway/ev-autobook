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

            $hasAttendance = $attendance && !empty($attendance->checkIn);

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

                if ($attendance->checkOut) {

                    // Auto checkout is stored as 23:59:59.
                    // For salary, use the employee's shift end time.
                    if (
                        $attendance->checkOut === '23:59:59' &&
                        !$isToday &&
                        $shift &&
                        $shift->shiftEndTime
                    ) {
                        $checkOut = Carbon::parse(
                            $dateRaw . ' ' . $shift->shiftEndTime
                        );

                        // Handle overnight shifts
                        if ($checkOut->lte($checkIn)) {
                            $checkOut->addDay();
                        }
                    } else {
                        $checkOut = Carbon::parse(
                            $dateRaw . ' ' . $attendance->checkOut
                        );
                    }
                } elseif ($isToday) {
                    $checkOut = now();
                } else {
                    $checkOut = null;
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

            $overtimeMinutes = max(
                0,
                $actualMinutes - self::DAILY_WORKING_MINUTES
            );

            $workingPayableMinutes = min(
                $actualMinutes,
                self::DAILY_WORKING_MINUTES
            );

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
                        $payableMinutes = $hasAttendance
                            ? self::DAILY_WORKING_MINUTES
                            : 240;

                        $status = 'Paid Half Festival';
                    } else {
                        // Unpaid half festival:
                        // No attendance = 0
                        // Attendance = 0.5
                        $payableMinutes = $hasAttendance ? 240 : 0;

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
                $isPaid = (bool) $leave->isPaid;

                $leaveMinutes = str_contains((string) $leave->dayType, 'half') ? 240 : 480;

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
