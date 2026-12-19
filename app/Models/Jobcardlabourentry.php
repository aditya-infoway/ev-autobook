<?php // Jobcardlabourentry.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jobcardlabourentry extends Model
{
    protected $table = 'jobcardlabourentry';
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    protected $fillable = ['companyId','companyyearId','jobcardId','createdBy','createdType','delete'];
}