<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Useraccount extends Model
{
    protected $table = 'useraccount';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','branchId','accountName','printName','groupId','openingBalance','drORCr',
        'address1','address2','cityId','talukaId','districtId','area','stateId',
        'countryId','pincode','phoneNo','mobileNo','contactPersonName','birthDate',
        'anniversaryDate','bankAccountNumber','bankName','ifscCode','branchName',
        'type','GSTNo','panNo','aadharCardNo','discount','maintainBillBalance','creditLimit',
        'creditDaysForSale','creditDaysForPurchase','email','currentBalance','currentDrOrCr',
        'isLedger','panImage','aadharImage', 'lightBillImage', 'otherDocument','addType',
        'createdBy','createdType','delete','status'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];


    public function updateBalance($amount, $type)
    {
        // Convert existing balance to signed value
        $current = $this->currentDrOrCr === 'DR'
            ? $this->currentBalance
            : -$this->currentBalance;

        // Convert incoming amount to signed value
        $incoming = $type === 'DR'
            ? $amount
            : -$amount;
        
        // New balance
        $new = $current + $incoming;

        // Determine Dr/Cr based on new balance
        if ($new >= 0) {
            $this->currentDrOrCr = 'DR';
            $this->currentBalance = $new;
        } else {
            $this->currentDrOrCr = 'CR';
            $this->currentBalance = abs($new);
        }

        $this->save();
    }
}
