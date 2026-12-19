<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcardwork extends Model
{
    protected $table = 'jobcardwork';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','jobCode','jobName','hsnCode','group','outsideWorkPrice','marginOnWork','taxSlab','price',
        'withoutTaxPrice','modelsId','status','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
