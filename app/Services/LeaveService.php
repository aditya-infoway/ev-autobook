<?php

namespace App\Services;

use App\Models\Festival;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    public function year($companyyearId)
    {
        $year = DB::table('companyyear')->where('id', $companyyearId)->first();
        abort_unless($year, 422, 'Company year not set.');

        return $year;
    }

    // Employee ka latest register record (weekly off, gender, joining date)
    public function profile($companyId, $employeeId)
    {
        return DB::table('employeeregister')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', 'employee')
            ->where('delete', 0)
            ->orderByDesc('id')
            ->first();
    }

    public function eligible(LeaveType $type, $profile): bool
    {
        return $type->gender === 'All' || $type->gender === ($profile->gender ?? null);
    }

    public function types($companyId, $profile)
    {
        return LeaveType::where('companyId', $companyId)
            ->where('delete', 0)->where('status', 1)
            ->orderBy('leaveName')->get()
            ->filter(fn ($t) => $this->eligible($t, $profile))
            ->values();
    }

    // Saal ki entitlement. null = unlimited
    public function entitlement(LeaveType $type, $profile, $year): ?float
    {
        if (!$type->isLimited) {
            return null;
        }

        $days = (float) $type->daysPerYear;

        if (!$type->proRata || empty($profile->joiningDate)) {
            return $days;
        }

        $start = Carbon::parse($year->startDate)->startOfDay();
        $end = Carbon::parse($year->endDate)->startOfDay();
        $joined = Carbon::parse($profile->joiningDate)->startOfDay();

        if ($joined->lte($start)) {
            return $days;
        }
        if ($joined->gt($end)) {
            return 0.0;
        }

        $months = ($end->year - $joined->year) * 12 + $end->month - $joined->month + 1;

        return round($days * min(12, $months) / 12 * 2) / 2; // nearest 0.5
    }

    public function used($companyId, $employeeId, $typeId, $yearId, array $statuses): float
    {
        return (float) DB::table('leaveapplication')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('leaveTypeId', $typeId)
            ->where('companyyearId', $yearId)
            ->where('delete', 0)
            ->whereIn('status', $statuses)
            ->sum('totalDays');
    }

    public function balance($companyId, $employeeId, LeaveType $type, $profile, $year): array
    {
        $entitled = $this->entitlement($type, $profile, $year);
        $approved = $this->used($companyId, $employeeId, $type->id, $year->id, ['Approved']);
        $pending = $this->used($companyId, $employeeId, $type->id, $year->id, ['Pending']);

        return $this->summarize($entitled, $approved, $pending);
    }

    public function summarize(?float $entitled, float $approved, float $pending): array
    {
        return [
            'entitled'  => $entitled,
            'approved'  => $approved,
            'pending'   => $pending,
            'available' => $entitled === null ? null : $entitled - $approved - $pending,
        ];
    }

    // Weekly Off aur Festival hata kar leave ke din
    public function countDays($companyId, $profile, LeaveType $type, Carbon $from, Carbon $to, string $dayType): float
    {
        $festivals = Festival::dateMap($companyId, $from->toDateString(), $to->toDateString());

        return $this->daysInPeriod($profile, $type, $from, $to, $dayType, $festivals, $from->toDateString(), $to->toDateString());
    }

    // Determine sandwich boundaries on the original leave before slicing the report range.
    public function daysInPeriod($profile, LeaveType $type, Carbon $from, Carbon $to, string $dayType,
        array $festivals, string $start, string $end): float
    {
        $weeklyOff = ($profile->weeklyOff ?? null) ?: 'Sunday';
        $days = [];
        for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
            $festivalType = $festivals[$d->toDateString()]['day_type'] ?? null;

            if ($d->format('l') === $weeklyOff || $festivalType === 'full') {
                $days[$d->toDateString()] = 0;
            } else {
                $days[$d->toDateString()] = $festivalType === 'half' ? 0.5 : 1;
            }
        }

        $working = array_filter($days);
        if (!$working) {
            return 0;
        }

        if ($dayType !== 'full') {
            $date = array_key_first($working);
            return $date >= $start && $date <= $end ? 0.5 : 0;
        }

        // Sandwich: pehle aur aakhri working day ke beech sab count
        if ($type->sandwichRule) {
            $days = array_fill_keys(array_keys($days), 1);
            $start = max($start, array_key_first($working));
            $end = min($end, array_key_last($working));
        }

        return array_sum(array_filter($days, fn ($date) => $date >= $start && $date <= $end, ARRAY_FILTER_USE_KEY));
    }
}
