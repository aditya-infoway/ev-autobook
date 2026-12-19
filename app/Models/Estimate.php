<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimate extends Model
{
    protected $table = 'estimate';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','jobcardId','type','useraccountId','modelsId','chassisNo','engineNo',
        'remark','companyName','policyNo','validUpToDate','totalPartAmount','totalLabourCharges',
        'partCgstAmount','partSgstAmount','partIgstAmount','partGrandTotal','totalServiceAmount',
        'serviceCgstAmount','serviceSgstAmount','serviceIgstAmount','serviceGrandTotal',
        'gstAmount','cgstAmount','sgstAmount','igstAmount','groundTotal','mechanicalId','status',
        'createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
