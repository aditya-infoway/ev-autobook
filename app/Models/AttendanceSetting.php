<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $table = 'attendancesetting';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    protected $fillable = [
        'companyId',
        'templateName',

        // Overtime
        'overtimeType',
        'overtimePayPerHour',
        'overtimeBufferPeriod',
        'overtimePeriod',

        // Full Day Penalty
        'fullDayPenalty',
        'fullDayAllowedDays',
        'fullDayPenaltyTime',

        // Half Day Penalty
        'halfDayPenalty',
        'halfDayAllowedDays',
        'halfDayPenaltyTime',

        // Late Coming Penalty
        'lateComingPenalty',
        'lateComingAllowedDays',
        'latePenaltyPeriod',
        'latePerDayPenalty',

        // Grace Time
        'graceTime',

        // Working Hour Type
        'workingHourType',

        // Attendance Mode
        'attendanceMode',

        'status',
        'delete',
    ];
}
