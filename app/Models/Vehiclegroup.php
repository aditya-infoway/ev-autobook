<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiclegroup extends Model
{
    protected $table = 'vehiclegroup';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','groupName','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];

}
