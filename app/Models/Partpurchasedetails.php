<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partpurchasedetails extends Model
{
    protected $table = 'partpurchasedetails';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'partpurchaseId', 'partitemId',
        'quantity', 'purchasePrice', 'netAmount', 'gstPercent', 'otherChargesPercentage',
        'otherChargesAmount', 'gstAmount', 'finalNetAmount', 'inWardDate', 'inWardTime',
        'stockActive', 'inWardStatus','mrnStatus', 'salePrice', 'discount','currentStock', 'delete'
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'partpurchaseId');
    }

    public function partitem()
    {
        // if your FK is partitemId
        return $this->belongsTo(\App\Models\Partitem::class, 'partitemId');
    }

}
?>