<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stocktransferdetails extends Model
{
    protected $table = 'stocktransferdetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','stocktransferId', 'purchasedetailsId', 'dealerPrice', 'exShowroomPrice','exShowroomPriceTax',
        'insurance', 'roadSideAssistance', 'roadSideAssistanceTax', 'exWarranty3_2', 'exWarranty3_2Tax',
        'hypothecationCharge', 'RTORegistrationCharge', 'RTORegistrationChargeTax', 'hsrpCharge', 'hsrpChargeTax', 'subsidy',
        'exShowroomPriceSchemeId','exShowroomPriceDiscount','exShowroomPriceGstAmount','exShowroomPriceAmount',
        'insuranceSchemeId','insuranceDiscount','insuranceGstAmount','insuranceAmount','roadSideAssistanceSchemeId',
        'roadSideAssistanceDiscount','roadSideAssistanceGstAmount','roadSideAssistanceAmount','RTORegistrationChargeSchemeId',
        'RTORegistrationChargeDiscount','RTORegistrationChargeGstAmount','RTORegistrationChargeAmount','exWarranty3_2SchemeId',
        'exWarranty3_2Discount','exWarranty3_2GstAmount','exWarranty3_2Amount','hypothecationChargeSchemeId',
        'hypothecationChargeDiscount','hypothecationChargeGstAmount','hypothecationChargeAmount','hsrpChargeSchemeId',
        'hsrpChargeDiscount','hsrpChargeGstAmount','hsrpChargeAmount','pdi','pdiTax','pdiSchemeId','pdiDiscount',
        'pdiGstAmount','pdiAmount','transportCharge','insuranceActive','roadSideAssistanceActive','RTORegistrationChargeActive',
        'pdiActive','exWarranty3_2Active','hypothecationChargeActive','hsrpChargeActive', 'chassisNo', 'batteryNo', 
        'mfgBatchDate', 'keyNo', 'motorNo','chargerNo','batchNumber','grnRecordDate','metin','guards','mirror',
        'warrantyBook','toolKit','lediseFootRest','odoMeter','manual','chassisImage','batteryImage','motorImage',
        'chargerImage','keyImage','leftImage','rightImage','topImage','bottomImage','metinImage','guardsImage',
        'mirrorImage','warrantyBookImage','toolKitImage','lediseFootRestImage','odoMeterImage','manualImage',
        'chassisNoStatus','batteryNoStatus','keyNoStatus','motorNoStatus','chargerNoStatus','branchChassisImage',
        'branchBatteryImage','branchMotorImage','branchChargerImage','branchKeyImage','verifyMetin','verifyGuards',
        'verifyMirror','verifyWarrantyBook','verifyToolKit','verifyLediseFootRest','verifyOdoMeter','verifyManual',
        'isVerify','adminVerify','superAdminVerify','stockApprovalBy','stockApprovalType','stockApprovalTime',
        'delete','rejectReason','rejectDate','rejectedBy','rejectedType'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
