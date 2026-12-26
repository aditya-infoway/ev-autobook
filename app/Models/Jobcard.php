<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcard extends Model
{
    protected $table = 'jobcard';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','companyyearId','branchId','type','gatepassId','jobCardNo','jobCardDate','jobCardTime','leadId','useraccountId',
        'modelsId','variantId','colourId','invoiceNo','invoiceDate','chassisNo','batteryNo','motorNo','chargerNo',
        'keyNo','registrationNo','kms','dmsNo','dmsDate','dmsProof','status','closedOn','closedBy','closedType',
        'jcInvoiceNo','jcInvoiceDate','jcInvoiceTerms','jcInvoiceDueDate','jcInvoiceNarration','jcSameState',
        'jcPartAmount','jcLabourAmount','jcTaxableValue','jcCgstAmount','jcSgstAmount','jcIgstAmount',
        'jcGstAmount','jcActualTotal','jcRoundAmount','jcGrandTotal','jcInvoicedOn','jcInvoicedBy','jcInvoicedType',
        'createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

    
    // ── Relationships ──────────────────────────────────────────────────────────
 
    public function details()
    {
        return $this->hasMany(Jobcarddetails::class, 'jobcardId')
                    ->where('delete', 0);
    }
 
}
