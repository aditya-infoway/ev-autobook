<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSalaryRecord extends Model
{
    protected $table = 'employeesalaryrecords';

    protected $fillable = [
        'companyId',
        'branchId',
        'employeeId',
        'employeeSource',
        'date',
        'basicSalary',
        'perDaySalary',
        'perHourSalary',
        'actualWorkingMinutes',
        'payableMinutes',
        'overtimeMinutes',
        'overtimePay',
        'lateMark',
        'latePenalty',
        'payableDays',
        'earnedSalary',
        'attendanceStatus',
        'calculationStatus',
        'delete',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'basicSalary' => 'decimal:2',
        'perDaySalary' => 'decimal:2',
        'perHourSalary' => 'decimal:4',
        'payableDays' => 'decimal:2',
        'earnedSalary' => 'decimal:2',
        'actualWorkingMinutes' => 'integer',
        'payableMinutes' => 'integer',
        'overtimeMinutes' => 'integer',
        'overtimePay' => 'decimal:2',
        'lateMark' => 'boolean',
        'latePenalty' => 'decimal:2',
        'delete' => 'boolean',
    ];

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
}