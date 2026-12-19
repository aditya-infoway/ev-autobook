<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeInterview extends Model
{
    protected $table = 'employeeinterview';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'branchId', 'name', 'mobileNo', 'email', 'countryId', 
        'stateId', 'cityId', 'address', 'resume', 'status', 'createdBy', 
        'createdType', 'delete'
    ];
}