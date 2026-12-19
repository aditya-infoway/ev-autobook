<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partpurchase extends Model
{
    protected $table = 'partpurchase';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'date', 'terms', 'useraccountId', 'billNo', 'purchaseBillNo',
        'branchId', 'dueDate', 'narration', 'freightCharge', 'insurance', 'otherCharge', 
        'totalValue', 'freightInsuranceOther', 'newTaxbleValue', 'gstAmount', 'cgstAmount', 
        'sgstAmount', 'igstAmount', 'actualGroundTotal', 'groundTotal', 'purchaseDate',
        'transportName', 'mobileNo', 'vehicalNo', 'createdBy', 'createdType', 'delete'
    ];

    public function details()
    {
        return $this->hasMany(Partpurchasedetails::class, 'partpurchaseId');
    }
}
?>
