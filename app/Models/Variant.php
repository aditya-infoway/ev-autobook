<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variant extends Model
{
    protected $table = 'variant';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','modelsId','variantName','subsidy','purchasePrice','purchasePriceTax',
        'dealerPrice','dealerPriceTax','exShowroomPrice','exShowroomPriceTax','insurance',
        'RTORegistrationCharge','RTORegistrationChargeTax','exWarranty3_2','exWarranty3_2Tax',
        'hypothecationCharge','roadSideAssistance','roadSideAssistanceTax','hsrpCharge',
        'hsrpChargeTax','pdi','pdiTax','salesPrice','status','variantPriceAdd','addType',
        'brochure','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];

    public function modelItem()
    {
        return $this->belongsTo(ModelItem::class, 'modelsId');
    }
}
