<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeRegister extends Model
{
    protected $table = 'employeeregister';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $guarded = []; // Allows mass assignment for all fields
}