<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schemetype extends Model
{
    protected $table = 'schemetype';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','schemeTypeName','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];
}
