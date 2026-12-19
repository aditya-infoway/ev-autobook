<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointmentcomplaint extends Model
{
    protected $table = 'appointmentcomplaint';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','appointmentId','complaintId','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
    
}
