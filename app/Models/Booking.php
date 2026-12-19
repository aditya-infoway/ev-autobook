<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'booking';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'branchId', 'leadId', 'bookingNo', 'bookingDate', 'invoiceNo', 
        'invoiceDate', 'invoiceCompanyYearId', 'invoiceCreatedBy', 'invoiceCreatedType', 'purchasedetailsId', 
        'policyNo', 'nomineeName', 'nomineeDateOfBirth', 'relationNominee', 'totalAmount', 'actualAmount', 'invoiceAmount', 
        'discount', 'schemeDiscount', 'exchangeDiscount', 'schemeId', 'finalFinanceschemeId' , 'finalLoanROI', 
        'finalMarginMoney', 'finalFinanceAmount', 'finalEmiAmount', 'finalTenureInMonth', 'finalProcessingCharge', 
        'finalStampDuty', 'finalDoCharge', 'finalOtherCharge', 'doLetter', 'validity', 'tallyBusyDate', 'bChassisNo',
        'bBatteryNo','bMotorNo','bChargerNo','bKeyNo','warrantyBook','odoMeter','left','right','top','bottom','vehicleDelivery',
        'pme','chassisImage','batteryImage','motorImage','chargerImage','keyImage','warrantyBookImage','odoMeterImage','vehicleLeftImage',
        'vehicleRightImage','vehicleTopImage','vehicleBottomImage','vehicleDeliveryImage','pmeImage','matin','grabRail','lhMirror',
        'rhMirror','toolKit','ladiesFootrest','manual','crashGuard','frontTyrePressure','rearTyrePressure','vehicleDeliveryBranchId',
        'vehicleDeliveryCreatedBy','vehicleDeliveryCreatedType','createdBy', 'createdType', 'isBooking','requestStatus','requiredChoiceNo',
        'suggestNo','dmsInvoiceNo','dmsInvoiceDate','dmsInvoiceFile','companyName','insuranceDate','dueDate','insurancePDF',
        'rtoApplicationDate','rtoApplicationNo','rtoRegistrationDate','rtoRegistrationNo','rcBook','extendedWarrantyBattery',
        'extendedWarrantyBatteryImage','extendedWarrantyCertificate','subsidyToken','subsidyAcknowledge','subsidyStatus',
        'numberPlateFitment','frontNumberPlateImage','rearNumberPlateImage','invoiceStepStatus','insuranceStepStatus','rtoStepStatus',
        'warrantyStepStatus','subsidyStepStatus','hsrpStepStatus','rtoDocumentAdd','documentCreatedBy','documentCreatedType',
        'chassisApprovedCreatedBy','chassisApprovedCreatedType','chassisApprovedTime','financeAtBooking','financeDownPaymentReceived','delete',
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
    
}
