<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartsalesdetails extends Model
{
    protected $table = 'sparepartsalesdetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'sparepartsalesId', 'sparepartitemId','itemType','quantity', 'salesPrice', 
        'netAmount', 'gstPercent', 'otherChargesPercentage','otherChargesAmount', 
        'discountAmount','gstAmount', 'finalNetAmount', 'inWardDate', 'inWardTime',
        'stockActive', 'inWardStatus', 'currentStock', 'delete'
    ];

    public function sales()
    {
        return $this->belongsTo(Sparepartsales::class, 'sparepartsalesId');
    }

    public function sparepartitem()
    {
        // if your FK is sparepartitemId
        return $this->belongsTo(\App\Models\Sparepartitem::class, 'sparepartitemId');
    }

}
?>