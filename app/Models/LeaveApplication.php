<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveApplication extends Model
{
    protected $table = 'leaveapplication';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    protected $fillable = [
        'companyId', 'branchId', 'companyyearId', 'employeeId', 'leaveTypeId', 'fromDate', 'toDate',
        'dayType', 'totalDays', 'isPaid', 'reason', 'attachment', 'status', 'actionBy', 'actionAt',
        'actionRemark', 'delete',
    ];
}
