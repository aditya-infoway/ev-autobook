<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $table = 'lead';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','companyyearId','branchId','date','leadNo','fixQuotationNo','quotationNo',
        'quotationData','createQuotation','modelsId','variantId','colourId','eventId','customerName',
        'mobileNo','cityId','address','useraccountId','salesexecutiveId','changeVehicle',
        'followUpDate','expectedPurchaseDate','expectedDeliveryDate','expectedDeliveryTime',
        'professionId','enquirytypeId','enquirysourceId','enquiryStatus','paymentType',
        'bookingDate','listOfBooking','customerRating','dmsEnquiryNo','dmsEnquiryDate',
        'otherModelInConsideration','competitormodelId','salesManagerRemarks',
        'dealerRemarks','exWarranty3_2_checkBox','existingCustomerModel',
        'existingCustomerVariant','existingVehicleYear','customerExpectedPrice','marketPrice',
        'differenceAmount','rtoNo','rcBookImage','leftImage','rightImage','topImage','bottomImage',
        'meterImage','brokerId','brokerStatus','financeLedgerId','loanROI','marginMoney','financeAmount',
        'emiAmount','tenureInMonth','processingCharge','stampDuty','doCharge','otherCharge',
        'financeId','financeStatus','purchasePrice','purchasePriceTax','exShowroomPrice','exShowroomPriceTax',
        'exShowroomSchemeId','exShowroomDiscount','exShowroomPriceAmount','subsidy','insurance','insuranceSchemeId',
        'insuranceDiscount','insuranceAmount','roadSideAssistance','roadSideAssistanceTax','roadSideAssistanceSchemeId',
        'roadSideAssistanceDiscount','roadSideAssistanceAmount','RTORegistrationCharge','RTORegistrationChargeTax',
        'RTORegistrationChargeSchemeId','RTORegistrationChargeDiscount','RTORegistrationChargeAmount','exWarranty3_2',
        'exWarranty3_2Tax','exWarranty3_2SchemeId','exWarranty3_2Discount','exWarranty3_2Amount','hypothecationCharge',
        'hypothecationChargeSchemeId','hypothecationChargeDiscount','hypothecationChargeAmount','hsrpCharge','hsrpChargeTax',
        'hsrpChargeSchemeId','hsrpChargeDiscount','hsrpChargeAmount','pdi','pdiTax','pdiSchemeId','pdiDiscount','pdiAmount',
        'insuranceActive','roadSideAssistanceActive','RTORegistrationChargeActive','hypothecationChargeActive','hsrpChargeActive',
        'pdiActive','discount','schemeDiscount','schemeId','accessoriesArray','totalAmount','callResponse','callTime','callDiscussion',
        'leadStatus','quotationBranchId','quotationCreatedBy','quotationCreatedType','createdBy','createdType','financeschemeId','delete',
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
