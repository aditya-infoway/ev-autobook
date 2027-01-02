<?php

namespace App\Services;

use Carbon\CarbonImmutable;

class AttendanceDay
{
    public const LABELS = ['Status', 'Late In', 'Early Out', 'First Punch', 'Last Punch', 'Working Hours', 'Excess Hours', 'Break Hours', 'Punches'];

    public static function duration(?int $seconds): string
    {
        return $seconds === null ? '—' : sprintf('%dh %02dm', intdiv($seconds, 3600), intdiv($seconds % 3600, 60));
    }

    public function calculate(CarbonImmutable $date, ?object $shift, iterable $records, ?string $special = null): array
    {
        $time = fn ($value) => $value ? $date->setTimeFromTimeString($value)->timestamp : null;
        $start = $time($shift->shiftStartTime ?? null);
        $end = $time($shift->shiftEndTime ?? null);
        $pause = $time($shift->breakStart ?? null);
        $resume = $time($shift->breakEnd ?? null);
        $overnight = $start && $end && $end < $start;
        if ($overnight) {
            $end += 86400;
            if ($pause && $pause < $start) {
                $pause += 86400;
            }
        }
        if ($pause && $resume && $resume < $pause) {
            $resume += 86400;
        }

        $first = $last = $through = null;
        $work = $break = 0;
        $intervals = [];
        $open = false;
        $punches = [];
        foreach ($records as $record) {
            $in = $time($record->checkIn);
            $out = $record->checkOut === '23:59:59' ? null : $time($record->checkOut);
            if ($overnight && $in && $in <= $end - 86400) {
                $in += 86400;
            }
            if ($out && $in && $out < $in) {
                $out += 86400;
            }
            if ($in) {
                $first = min($first ?? $in, $in);
                $punches[] = 'In '.date('h:i A', $in);
            }
            if ($out) {
                $last = max($last ?? $out, $out);
                $punches[] = 'Out '.date('h:i A', $out);
            }
            if (! $in || ! $out) {
                $open = true;

                continue;
            }
            $intervals[] = [$in, $out];
        }
        // Count overlapping sessions only once, including the scheduled break.
        sort($intervals);
        foreach ($intervals as [$in, $out]) {
            $in = max($in, $through ?? $in);
            $through = max($through ?? $out, $out);
            $overlap = $pause && $resume ? max(0, min($out, $resume) - max($in, $pause)) : 0;
            $break += $overlap;
            $work += max(0, $out - $in) - $overlap;
        }
        $required = (int) round((float) ($shift->totalWorkingHours ?? 0) * 60) * 60;
        $late = $first && $start && $first > $start + 60 * (int) ($shift->graceTime ?? 0) ? $first - $start : null;
        $early = ! $open && $last && $end && $last < $end ? $end - $last : null;
        $complete = ! $open && $intervals;
        $excess = $complete && $required && $work > $required ? $work - $required : null;
        $status = $date->isToday() ? 'Not Checked In' : 'Absent';
        if ($open) {
            $status = $date->isToday() && $first ? 'Checked In' : 'Incomplete';
        }
        if ($complete) {
            $status = $required && $work < $required / 2 + 3600 ? 'Half Day' : 'Full Day';
        }
        if ($special) {
            $status = $punches ? "$status · $special" : $special;
        }

        return [
            'values' => [$status, self::duration($late), self::duration($early),
                $first ? date('h:i A', $first) : '—', $last ? date('h:i A', $last) : '—',
                self::duration($complete ? $work : null), self::duration($excess),
                self::duration($complete ? $break : null), count($punches)],
            'seconds' => $complete ? $work : 0, 'late' => (bool) $late, 'early' => (bool) $early,
            'punches' => implode(' · ', $punches),
        ];
    }
}
