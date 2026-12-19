<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'branch';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','branchCategory','branchCode','branchName','branchType','useraccountId','ownerName','mobileNo','phoneNo','email',
        'password','address1','address2','countryId','stateId','districtId','cityId','area','pinCode','gstNo','cin','accountHolderName',
        'bankName','logoImages','accountNumber','ifscCode','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
