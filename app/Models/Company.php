<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Admin.php
class Company extends Model
{
    protected $table = 'company';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;          // set to true so Eloquent updates 'created'/'updated'

    protected $fillable = [
        'companyName','gmail','password','companyAddress','countryId','stateId','cityId','pincode',
        'purchasePrefix','vehiclePurchaseOrderPrefix','salesPrefix','leadPrefix','quotationPrefix',
        'accessoriesPurchaseOrderPrefix','orderPrefix','bookingPrefix','invoicePrefix','stockTransferPrefix',
        'docketPrefix','cashPaymentPrefix','cashReceptPrefix','bankPaymentPrefix','bankReceptPrefix',
        'journalPrefix','vehicleSrPrefix','workshopPurchasePrefix','jobCardPrefix','gatePassPrefix',
        'sparePartPurchaseOrderPrefix','databaseName',
        'databaseUserName','databasePassword','invoiceType','moduleType','rtoPosition','purchaseBillSerial','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}

