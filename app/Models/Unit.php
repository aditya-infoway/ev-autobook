<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'unit';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;



    protected $fillable = [
        'companyId','unitName','status','delete'
    ];

    protected $casts = [
        'status' => 'boolean',
        'delete' => 'boolean',
    ];

}
