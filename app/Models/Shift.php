<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shift';

    protected $fillable = [
        'companyId',
        'shiftCode',
        'shiftName',
        'shiftStartTime',
        'shiftEndTime',
        'breakStart',
        'breakEnd',
        'totalWorkingHours',
        'halfDayWorkingHours',
        'graceTime',
        'shiftType',
        'status',
        'delete',
    ];

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
}