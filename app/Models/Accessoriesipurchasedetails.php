<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accessoriesipurchasedetails extends Model
{
    protected $table = 'accessoriesipurchasedetails';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'accessoriesipurchaseId', 'accessoriesitemId',
        'quantity', 'purchesePrice', 'netAmount', 'gstPercent', 'otherChargesPercentage',
        'otherChargesAmount', 'gstAmount', 'finalNetAmount', 'inWardDate', 'inWardTime',
        'stockActive', 'inWardStatus', 'salesPrice', 'currentStock', 'delete', 'mergedId'
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'accessoriesipurchaseId');
    }

    public function accessoriesitem()
    {
        // if your FK is accessoriesitemId
        return $this->belongsTo(\App\Models\Accessoriesitem::class, 'accessoriesitemId');
    }

}
?>