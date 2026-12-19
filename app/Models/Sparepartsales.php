<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartsales extends Model
{
    protected $table = 'sparepartsales';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId','branchId','date', 'saleType', 'terms', 'useraccountId', 'partyBranchId','invoiceNo','dueDate', 
        'narration','otherCharge', 'discount', 'totalValue', 'freightInsuranceOther', 'newTaxbleValue', 'gstAmount', 
        'cgstAmount', 'sgstAmount', 'igstAmount', 'actualGroundTotal', 'groundTotal', 'createdBy', 'createdType', 'delete'
    ];

    public function details()
    {
        return $this->hasMany(Sparepartpurchasedetails::class, 'sparepartpurchaseId');
    }
}
?>
