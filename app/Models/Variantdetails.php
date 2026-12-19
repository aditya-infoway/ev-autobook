<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variantdetails extends Model
{
    protected $table = 'variantdetails';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;          // set to true so Eloquent updates 'created'/'updated'

    protected $fillable = [
        'companyId','variantId','accessoriesitemId','sparepartitemId','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
