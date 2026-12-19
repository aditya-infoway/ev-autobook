<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','companyyearId','eventName','eventPrintName','eventStartDate','eventEndDate','zone','rmName','amName','eventLocation','dayOfActivity',
        'enquiry','testDrive','booking','sales','employeeId','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
