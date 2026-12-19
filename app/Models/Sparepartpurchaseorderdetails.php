<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartpurchaseorderdetails extends Model
{
    protected $table = 'sparepartpurchaseorderdetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'sparepartpurchaseorderId', 'sparepartitemId', 'quantity', 'receivedQuantity', 'status', 'gstPercent',
        'purchasePrice','netAmount', 'createdBy', 'createdType', 'delete'
    ];

    public function sparepartitem()
    {
        // if your FK is sparepartitemId
        return $this->belongsTo(\App\Models\Sparepartitem::class, 'sparepartitemId');
    }
}
?>
