<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchaseorderdetails extends Model
{
    protected $table = 'purchaseorderdetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'purchaseorderId', 'vehicleitemId', 'quantity', 'gstPercent',
        'purchasePrice','netAmount', 'createdBy', 'createdType', 'delete'
    ];

    public function vehicleitem()
    {
        // if your FK is vehicleitemId
        return $this->belongsTo(\App\Models\Vehicleitem::class, 'vehicleitemId');
    }
}
?>
