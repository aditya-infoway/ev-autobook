<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    public $timestamps = true;

    protected $fillable = [
        'companyId',
        'branchId',
        'employeeId',
        'employeeSource',
        'date',

        // Check In
        'checkIn',
        'checkInPhoto',
        'checkInLocation',
        'checkInLat',
        'checkInLng',

        // Check Out
        'checkOut',
        'checkOutPhoto',
        'checkOutLocation',
        'checkOutLat',
        'checkOutLng',

        // Attendance Status
        'status',

        // Record Information
        'createdBy',
        'createdType',
        'delete',
    ];
}
