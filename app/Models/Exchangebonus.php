<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exchangebonus extends Model
{
    protected $table = 'exchangebonus';        // your actual table name
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;          // set to true so Eloquent updates 'created'/'updated'

    protected $fillable = [
        'companyId','modelsId','exchangeBonusAmount','companyShare','dealerShare','fromDate','toDate','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
