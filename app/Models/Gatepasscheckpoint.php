<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gatepasscheckpoint extends Model
{
    protected $table = 'gatepasscheckpoint';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','gatepassId','customervoiceId','checkPointType','images','delete'
    ];

    protected $casts = [
        'images' => 'array',
    ];
}