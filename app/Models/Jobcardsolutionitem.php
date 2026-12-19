<?php // Jobcardsolutionitem.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jobcardsolutionitem extends Model
{
    protected $table = 'jobcardsolutionitem';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    protected $fillable = ['companyId','solutionId','sparepartitemId','qty','delete'];
}