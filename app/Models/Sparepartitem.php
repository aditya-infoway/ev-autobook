<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartitem extends Model
{
    protected $table = 'sparepartitem'; 

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','itemCategory','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
        'parttypeId','sparepartbrandId','unit','modelType','vehicleType','serialNotype',
        'purchesePrice','calculatedPurchesePrice','salesPrice','branchPrice','calculatedSalesPrice',
        'openingStock','mrp','currentStock','variantId','barcodeType','barcode','itemImage','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
