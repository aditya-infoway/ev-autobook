<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leadhistory extends Model
{
    protected $table = 'leadhistory';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'leadId', 'quotationNo', 'quotationData','modelsId','variantId', 'colourId','exWarranty3_2_checkBox', 
        'exShowroomPrice','exShowroomPriceTax','exShowroomSchemeId','exShowroomDiscount','exShowroomPriceAmount','subsidy',
        'insurance','insuranceSchemeId','insuranceDiscount','insuranceAmount','RTORegistrationCharge','RTORegistrationChargeTax',
        'RTORegistrationChargeSchemeId','RTORegistrationChargeDiscount','RTORegistrationChargeAmount','exWarranty3_2',
        'exWarranty3_2Tax','exWarranty3_2SchemeId','exWarranty3_2Discount','exWarranty3_2Amount','hypothecationCharge',
        'hypothecationChargeSchemeId','hypothecationChargeDiscount','hypothecationChargeAmount','roadSideAssistance',
        'roadSideAssistanceTax','roadSideAssistanceSchemeId','roadSideAssistanceDiscount','roadSideAssistanceAmount',
        'hsrpCharge','hsrpChargeTax','hsrpChargeSchemeId','hsrpChargeDiscount','hsrpChargeAmount','pdi','pdiTax',
        'pdiSchemeId','pdiDiscount','pdiAmount', 'insuranceActive', 'roadSideAssistanceActive', 'RTORegistrationChargeActive', 
        'hypothecationChargeActive', 'hsrpChargeActive', 'pdiActive', 'discount', 'schemeDiscount', 'schemeId', 
        'accessoriesArray', 'totalAmount', 'delete', 'createdBy', 'createdType'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
