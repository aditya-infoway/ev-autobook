<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stocktransfer extends Model
{
    protected $table = 'stocktransfer';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','companyyearId', 'stockTransferCode', 'date', 'entryDate', 'fromBranchId', 'toBranchId', 
        'terms', 'totalValue', 'gstAmount', 'cgstAmount', 'sgstAmount', 'igstAmount', 'actualGroundTotal', 
        'groundTotal', 'createdBy', 'createdType','delete',
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
