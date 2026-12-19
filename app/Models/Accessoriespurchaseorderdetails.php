<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accessoriespurchaseorderdetails extends Model
{
    protected $table = 'accessoriespurchaseorderdetails';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'accessoriespurchaseorderId', 'accessoriesitemId', 'quantity', 'gstPercent',
        'purchasePrice','netAmount', 'createdBy', 'createdType', 'delete', 'mergedId'
    ];

    public function accessoriesitem()
    {
        // if your FK is accessoriesitemId
        return $this->belongsTo(\App\Models\Accessoriesitem::class, 'accessoriesitemId');
    }
}
?>
