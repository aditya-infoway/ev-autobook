<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchasepriceupdatehistory extends Model
{
    protected $table = 'purchasepriceupdatehistory';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','purchaseId','variantId','vehicleitemId','oldPurchasePrice','newPurchasePrice',
        'createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
