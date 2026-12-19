<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Directsales extends Model
{
    protected $table = 'directsales';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'date', 'invoiceDate', 'terms', 'useraccountId', 'billNo', 'narration', 
        'freightCharge', 'insurance', 'otherCharge', 'totalValue', 'freightInsuranceOther', 
        'newTaxbleValue', 'gstAmount', 'cgstAmount', 'sgstAmount', 'igstAmount', 'totalSubsidy',
        'actualGroundTotal', 'groundTotal', 'createdBy', 'createdType', 'delete'
    ];

    public function details()
    {
        return $this->hasMany(Directsalesdetails::class, 'directsalesId');
    }
}
?>
