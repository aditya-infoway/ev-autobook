<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'service';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;          // set to true so Eloquent updates 'created'/'updated'

    // Option B: If you don't want Eloquent to manage timestamps, use:
    // public $timestamps = false;

    protected $fillable = [
        'companyId','modelsId','serviceNo','distance','timePeriod','serviceType','addType','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];
}
