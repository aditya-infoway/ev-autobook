<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marketingtemplates extends Model
{
    protected $table = 'marketingtemplates';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','name','html','design_json','download_count','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
