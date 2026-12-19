<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Labour extends Model
{
    protected $table = 'labour';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','serviceName','serviceCode','hsnCode','taxSlab','group','unit',
        'serviceCharge','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
