<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimatedetails extends Model
{
    protected $table = 'estimatedetails';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','estimateId','type','partitemId','jobcardworkId','customerVoice','quantity','salePrice',
        'taxSlab','discount','labor','amount','status','netAmount','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
