<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gatepassestimate extends Model
{
    protected $table = 'gatepassestimate';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'gatepassId', 'estimateNo', 'estimateDate',
        'labourTotal', 'labourTaxTotal', 'partTotal', 'partTaxTotal', 'grandTotal',
        'createdBy', 'createdType', 'delete',
    ];
}