<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Directsalesdetails extends Model
{
    protected $table = 'directsalesdetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'directsalesId', 'purchasedetailsId', 'exShowroomPrice', 'quantity','gstPercent', 'otherChargesPercentage',
        'otherChargesAmount', 'gstAmount', 'netAmount', 'createdBy', 'createdType', 'delete'
    ];

    public function directsales()
    {
        return $this->belongsTo(Purchase::class, 'directsalesId');
    }

}
?>