<?php

namespace App\Models;

use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Model;

class Festival extends Model
{
    protected $table = 'festival';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    const TYPES = [
        'festival' => 'Festival',
        'national' => 'National Holiday',
        'company'  => 'Company Off',
        'other'    => 'Other',
    ];

    protected $fillable = [
        'companyId', 'name', 'holiday_type', 'from_date', 'to_date',
        'day_type', 'is_paid', 'description', 'status', 'delete',
    ];

    protected $casts = [
        'from_date' => 'date:Y-m-d',
        'to_date'   => 'date:Y-m-d',
        'is_paid'   => 'boolean',
        'status'    => 'integer',
        'delete'    => 'boolean',
    ];

    /**
     * Attendance / salary ke liye: date range ke andar ki saari holidays.
     * Return: ['2026-01-26' => ['name' => ..., 'is_paid' => true, 'day_type' => 'full'], ...]
     */
    public static function dateMap($companyId, string $from, string $to): array
    {
        $holidays = static::where('companyId', $companyId)
            ->where('delete', false)
            ->where('status', 1)
            ->whereDate('from_date', '<=', $to)
            ->whereDate('to_date', '>=', $from)
            ->get();

        $map = [];

        foreach ($holidays as $h) {
            foreach (CarbonPeriod::create($h->from_date, $h->to_date) as $day) {
                $date = $day->format('Y-m-d');

                if ($date < $from || $date > $to) {
                    continue;
                }

                $map[$date] = [
                    'name'     => $h->name,
                    'is_paid'  => $h->is_paid,
                    'day_type' => $h->day_type,
                ];
            }
        }

        return $map;
    }
}