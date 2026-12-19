<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partitem extends Model
{
    protected $table = 'partitem';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;



    protected $fillable = [
        'companyId','partName','partCode','image','workshopgroupId','subgroupId','manufacture','supplier',
        'minOrder','rol','maxStock','minStock','unitId','hsnCode','locationBinNo','barcode','suplierPurchasePrice',
        'actualPurchasePrice','averagePurchasePrice','taxSlab','openingStock','mrp','salePrice','wholesalePrice',
        'discountOnSalePercentage','description','sePercentage','agentPercentage','salesManagerPercentage',
        'mechanicalPercentage','hsnApplyDate','salePricePercentage','createdBy','createdType','delete',
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
