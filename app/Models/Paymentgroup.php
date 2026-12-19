<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paymentgroup extends Model
{
    protected $table = 'paymentgroup';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','type','groupName','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];

}
