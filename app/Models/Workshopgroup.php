<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workshopgroup extends Model
{
    protected $table = 'workshopgroup';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;



    protected $fillable = [
        'companyId','groupName','status','delete'
    ];

    protected $casts = [
        'status' => 'boolean',
        'delete' => 'boolean',
    ];

}
