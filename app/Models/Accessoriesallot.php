<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accessoriesallot extends Model
{
    protected $table = 'accessoriesallot';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'leadId', 'accessoriesitemId', 'sparepartitemId', 'taxSlab', 'salesPrice', 
        'accessoriesipurchasedetailsId', 'sparepartpurchasedetailsId', 'allotedStatus', 'verify', 'delete'
    ];

}
?>
