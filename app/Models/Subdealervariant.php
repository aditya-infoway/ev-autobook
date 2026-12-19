<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subdealervariant extends Model
{
    protected $table = 'subdealervariant';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','modelsId','variantId','exShowroomPrice','exShowroomPriceTax','insurance',
        'RTORegistrationCharge','RTORegistrationChargeTax','exWarranty3_2','exWarranty3_2Tax',
        'hypothecationCharge','roadSideAssistance','roadSideAssistanceTax','hsrpCharge',
        'hsrpChargeTax','pdi','pdiTax','salesPrice','addType','effectiveDate','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
