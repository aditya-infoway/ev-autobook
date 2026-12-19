<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gatepassvoice extends Model
{
    protected $table = 'gatepassvoice';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId', 'gatepassId', 'customervoiceId', 'voiceText', 'outStatus', 'delete'
    ];

}
?>
