<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    protected $table = 'purchasedetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'purchaseId', 'vehicleitemId', 'branchId', 'chassisNo', 'batteryNo',
        'quantity', 'purchesePrice', 'gstPercent', 'otherChargesPercentage',
        'otherChargesAmount', 'gstAmount', 'netAmount', 'vehicleSrNo', 'mfgBatchDate', 
        'keyNo','motorNo','chargerNo','batchNumber','grnRecordDate','metin', 
        'guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter',
        'manual','chassisImage','batteryImage', 'motorImage', 'chargerImage', 
        'keyImage','leftImage','rightImage','topImage','bottomImage','metinImage',
        'guardsImage', 'mirrorImage', 'warrantyBookImage', 'toolKitImage', 
        'lediseFootRestImage', 'odoMeterImage', 'manualImage','description',
        'chassisNoStatus','batteryNoStatus','motorNoStatus','chargerNoStatus',
        'keyNoStatus','leftImageStatus','rightImageStatus','topImageStatus',
        'bottomImageStatus','verifyMetin','verifyGuards','verifyMirror',
        'verifyWarrantyBook','verifyToolKit','verifyToolKit','verifyOdoMeter',
        'verifyManual','inWardDate','inWardTime', 'stockActive', 'inWardStatus',
        'isBooked', 'stockTransferVerify','grnVerify','createdBy', 'createdType', 
        'delete'
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchaseId');
    }

    public function vehicleitem()
    {
        // if your FK is vehicleitemId
        return $this->belongsTo(\App\Models\Vehicleitem::class, 'vehicleitemId');
    }

}
?>