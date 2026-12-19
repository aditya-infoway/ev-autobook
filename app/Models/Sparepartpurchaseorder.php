<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepartpurchaseorder extends Model
{
    protected $table = 'sparepartpurchaseorder';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'companyyearId', 'date', 'useraccountId', 'orderNo','branchId','narration',
        'totalValue',  'gstAmount', 'cgstAmount', 'sgstAmount', 'igstAmount', 'actualGroundTotal', 
        'groundTotal', 'isAdd', 'createdBy', 'createdType', 'delete'
    ];
}
?>
