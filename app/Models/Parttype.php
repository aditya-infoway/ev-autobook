<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parttype extends Model
{
    protected $table = 'parttype';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','partTypeName','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];

}
