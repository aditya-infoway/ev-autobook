<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accountopeningbalance extends Model
{
    protected $table = 'accountopeningbalance';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','companyyearId','useraccountId','openingBalance','drORCr','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
