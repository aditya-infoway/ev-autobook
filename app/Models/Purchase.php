<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'purchase';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'type', 'purchaseorderId','date', 'terms', 
        'useraccountId', 'billNo', 'purchaseBillNo', 'branchId', 'dueDate', 'narration', 
        'freightCharge', 'insurance', 'otherCharge', 'totalValue', 'freightInsuranceOther', 
        'newTaxbleValue', 'gstAmount', 'cgstAmount', 'sgstAmount', 'igstAmount', 'totalSubsidy',
        'actualGroundTotal', 'groundTotal', 'purchaseDate', 'transportName', 'mobileNo', 'vehicalNo',
        'mfgBatchDate','batchNumber','grnDate','grnRecordDate', 'billStatus', 'purchaseBillDocument', 
        'gstPortalSubmission', 'gstPortalSubmissionChanged', 'createdBy', 'createdType', 'delete'
    ];

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class, 'purchaseId');
    }
}
?>
