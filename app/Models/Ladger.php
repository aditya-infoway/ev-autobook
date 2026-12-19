<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ladger extends Model
{
    protected $table = 'ladger';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'useraccountId', 'purchaseId', 'accessoriesipurchaseId', 'sparepartpurchaseId', 'leadId', 'date', 'paymentCollectedByModules',
        'debit', 'credit','addType', 'createdBy', 'createdType', 'delete'
    ];

}
?>
