<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Broker extends Model
{
    protected $table = 'broker';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','brokerName','mobileNo','email','GSTNo','panNo',
        'city','address','password','logo','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
