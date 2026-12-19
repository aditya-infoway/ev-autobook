<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Labourcode extends Model
{
    protected $table = 'labourcode';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','labourName','labourCode','hsnCode','labourRate','taxSlab','totalLabourCharge',
        'taxableLabourCharge','labourTime','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];
}
