<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vehiclepurchaseerrors extends Model
{
    protected $table = 'vehiclepurchaseerrors';        // your actual table name
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'purchaseBillNo', 'errorType', 'error', 'data', 'delete'
    ];

}
?>
