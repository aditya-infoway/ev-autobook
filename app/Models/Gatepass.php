<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gatepass extends Model
{
    protected $table = 'gatepass';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'branchId', 'gatePassNo', 'gatePassDate', 'gatePassTime',
        'appointmentId', 'leadId', 'customerName', 'mobileNo', 'address', 'modelsId', 'variantId', 
        'colourId', 'customModelName', 'customVariantName', 'customColourName', 'chassisNo', 'batteryNo', 
        'motorNo', 'chargerNo', 'registrationNo', 'kms', 'frontImage', 'rearImage', 'lhSideImage', 
        'rhSideImage', 'odoMeterImage', 'bootSpaceImage','chassisNoImage','motorNoImage', 'batteryNoImage', 
        'chargerNoImage', 'registrationNoImage','kmReadingImage','receivedBy', 'workshopManager', 
        'frontTyrePressure', 'rearTyrePressure', 'screwMissing', 'charger', 'manual', 'lhMirror', 'rhMirror', 
        'rearNumberPlate', 'key', 'kitchen', 'floorMate', 'seatCover', 'helmet', 'bootSpaceClear', 
        'frontNumberPlate','gatePassStatus', 'gatePassOutDate', 'gatePassOutTime', 'outName', 'outMobileNo', 
        'invoiceGenerated', 'paymentReceived','serviceTechnicianRemark', 'workshopManagerRemark', 
        'customerRating', 'approvalStatus', 'approvedBy', 'approvedType', 'approvedTime', 'createdBy', 
        'createdType', 'delete'
    ];

}
?>
