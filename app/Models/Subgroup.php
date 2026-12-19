<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subgroup extends Model
{
    protected $table = 'subgroup';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;



    protected $fillable = [
        'companyId','workshopgroupId','subGroupName','status','delete'
    ];

    protected $casts = [
        'status' => 'boolean',
        'delete' => 'boolean',
    ];

}
