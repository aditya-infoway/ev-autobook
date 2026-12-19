<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payment';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'branchId', 'branchType', 'useraccountId', 'date', 'unicode', 'voucherType', 'paymentType', 
        'paymentCollectedByModules', 'managePayment', 'leadId', 'jobcardId','purchaseId', 'accessoriesipurchaseId', 'sparepartpurchaseId',
        'stocktransferId', 'sparepartsalesId', 'directsalesId','amount', 'accountId', 'mode', 'chequeNo', 'chequeDate', 'chequeClearDate', 
        'contraAccountId','narration','paymentProof','invoiceAvailable','invoiceFile','paymentgroupId','addType','verifyStatus','rejectReason',
        'rejectedAt','verifyCreatedBy','verifyCreatedType','verifyTime','deletedBy','deletedType','deleteTime','createdBy', 'createdType', 'delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
    
}
