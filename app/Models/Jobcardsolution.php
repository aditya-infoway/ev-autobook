<?php // Jobcardsolution.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jobcardsolution extends Model
{
    protected $table = 'jobcardsolution';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    protected $fillable = ['companyId','companyyearId','jobcardId','type','entryNo','entryDate','storeManagerId','createdBy','createdType','delete'];
}