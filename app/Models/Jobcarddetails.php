<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcarddetails extends Model
{
    protected $table = 'jobcarddetails';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','jobcardId','customervoiceId','complaintId','solutionId','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
    
}
