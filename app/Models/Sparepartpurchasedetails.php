<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartpurchasedetails extends Model
{
    protected $table = 'sparepartpurchasedetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'sparepartpurchaseId', 'sparepartitemId','sparepartpurchaseorderdetailsId', 'sparepartsalesdetailsId', 'serialNo',
        'itemType','quantity', 'purchesePrice', 'netAmount', 'gstPercent', 'otherChargesPercentage',
        'otherChargesAmount', 'gstAmount', 'finalNetAmount', 'inWardDate', 'inWardTime',
        'stockActive', 'inWardStatus', 'salesPrice', 'currentStock', 'delete'
    ];

    public function purchase()
    {
        return $this->belongsTo(Sparepartpurchase::class, 'sparepartpurchaseId');
    }

    public function sparepartitem()
    {
        // if your FK is sparepartitemId
        return $this->belongsTo(\App\Models\Sparepartitem::class, 'sparepartitemId');
    }

}
?>