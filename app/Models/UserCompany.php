<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCompany extends Model
{
    protected $table = 'usercompany';
    public $timestamps = false;

    protected $fillable = [
        'companyId','companyName','natureOfBusiness','taxSystem','address1','address2',
        'city','pinCode','countryId','stateId','cityId','mobileNo','phoneNo','email',
        'website','dateFormat','GSTNo','VATNo','panNoOrPin','TANNo','cin','DLNo1','DLNo2',
        'dealsIn','accountNumber','accountHolderName','bankName','ifscCode','termsCondition',
        'quotationMessage','docketMessage','dealerCode','dealerLocation','exChangeMarketPrice',
        'grnStatus','quotationSetting','allowQuotationEditAfterBooking','chassisApprovalSetting',
        'documentInfoSetting','grnApprovalSetting','advancedLeadSetting','vehicleImages','emailMessageSetting',
        'quotationTerms','deliveryChallanTerms','directSalesTerms','salesTerms','stockTransferTerms',
        'serviceReminderDays','created','updated','delete'
    ];

    public function years()
    {
        return $this->hasMany(CompanyYear::class, 'usercompanyId', 'id');
    }
}
