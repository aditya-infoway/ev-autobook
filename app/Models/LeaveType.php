<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $table = 'leavetype';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    protected $fillable = [
        'companyId',
        'leaveName',
        'leaveCode',
        'isPaid',
        'isLimited',
        'daysPerYear',
        'proRata',
        'allowHalfDay',
        'sandwichRule',
        'maxConsecutiveDays',
        'minNoticeDays',
        'backDateDays',
        'documentAfterDays',
        'gender',
        'status',
        'delete',
    ];
}
