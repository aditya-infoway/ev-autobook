<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accessoriesipurchase extends Model
{
    protected $table = 'accessoriesipurchase';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'type', 'accessoriespurchaseorderId', 'date', 'terms', 
        'useraccountId', 'billNo', 'purchaseBillNo','branchId', 'dueDate', 'narration', 
        'freightCharge', 'insurance', 'otherCharge', 'totalValue', 'freightInsuranceOther', 
        'newTaxbleValue', 'gstAmount', 'cgstAmount', 'sgstAmount', 'igstAmount', 'actualGroundTotal', 
        'groundTotal', 'purchaseDate','transportName', 'mobileNo', 'vehicalNo', 'purchaseBillDocument',
        'gstPortalSubmission', 'gstPortalSubmissionChanged', 'delete', 'mergedId'
    ];

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class, 'accessoriesipurchaseId');
    }
}
?>
