<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Financescheme extends Model
{
    protected $table = 'financescheme';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','useraccountId','schemeName','loanROI','processingCharge','stampDuty','doCharge',
        'otherCharge','emiMonth','valueType','status','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
