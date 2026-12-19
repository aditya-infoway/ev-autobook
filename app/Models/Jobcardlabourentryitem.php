<?php // Jobcardlabourentryitem.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jobcardlabourentryitem extends Model
{
    protected $table = 'jobcardlabourentryitem';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    protected $fillable = ['companyId','entryId','labourcodeId','qty','rate','amount','taxSlab','cgst','sgst','netAmount','delete'];
}