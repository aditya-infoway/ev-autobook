<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedbackstatus extends Model
{
    protected $table = 'feedbackstatus';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;          // set to true so Eloquent updates 'created'/'updated'

    // Option B: If you don't want Eloquent to manage timestamps, use:
    // public $timestamps = false;

    protected $fillable = [
        'companyId','feedBackStatus','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];
}
