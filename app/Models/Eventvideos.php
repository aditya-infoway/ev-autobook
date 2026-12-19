<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eventvideos extends Model
{
    protected $table = 'eventvideos';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','eventId','employeeId','videoPath','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
