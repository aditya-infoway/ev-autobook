<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eventexpanse extends Model
{
    protected $table = 'eventexpanse';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','eventId','employeeId','expanseDate','expanseName','expanseAmount','status','expanseBill','narration','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
