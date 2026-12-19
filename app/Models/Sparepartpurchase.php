<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartpurchase extends Model
{
    protected $table = 'sparepartpurchase';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'type', 'sparepartpurchaseorderId', 'sparepartsalesId', 'date', 'terms', 
        'useraccountId', 'billNo', 'purchaseBillNo','branchId', 'dueDate', 'narration', 
        'freightCharge', 'insurance', 'otherCharge', 'totalValue', 'freightInsuranceOther', 
        'newTaxbleValue', 'gstAmount', 'cgstAmount', 'sgstAmount', 'igstAmount', 'actualGroundTotal', 
        'groundTotal', 'purchaseDate','transportName', 'mobileNo', 'vehicalNo', 'purchaseBillDocument', 
        'gstPortalSubmission', 'gstPortalSubmissionChanged','delete'
    ];

    public function details()
    {
        return $this->hasMany(Sparepartpurchasedetails::class, 'sparepartpurchaseId');
    }
}
?>
