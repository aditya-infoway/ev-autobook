<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accessoriesitem extends Model
{
    protected $table = 'accessoriesitem'; 

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
        'unit','modelType','vehicleType','purchesePrice','calculatedPurchesePrice','salesPrice',
        'calculatedSalesPrice','openingStock','mrp','currentStock','variantId','barcodeType',
        'barcode','itemImage','delete','mergedId'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
