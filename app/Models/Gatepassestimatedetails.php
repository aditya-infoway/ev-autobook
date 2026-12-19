<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gatepassestimatedetails extends Model
{
    protected $table = 'gatepassestimatedetails';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'gatepassestimateId', 'gatepassId', 'type', 'labourcodeId', 'partsId',
        'sparepartitemId','qty', 'rate', 'amount', 'discount', 'discAmount', 'taxSlab',
        'cgst', 'sgst', 'igst', 'netAmount', 'delete',
    ];
}