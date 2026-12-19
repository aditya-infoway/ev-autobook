<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicleitem extends Model
{
    protected $table = 'vehicleitem';        // your actual table name
    // Option A: Let Eloquent manage your non-standard timestamp columns:
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;          // set to true so Eloquent updates 'created'/'updated'

    // Option B: If you don't want Eloquent to manage timestamps, use:
    // public $timestamps = false;

    protected $fillable = [
        'companyId','modelsId','variantId','colourId','itemName','codeNo','shortName','HSNCode','vehiclegroupId',
        'unit','withBattery','modelType','vehicleType','typeofFuel','batteryCapacity','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];

    public function ModelItem()
    {
        // if VehicleItem has modelsId pointing to colours table
        return $this->belongsTo(\App\Models\ModelItem::class, 'modelsId');
    }

    public function variant()
    {
        // if VehicleItem has variantId pointing to colours table
        return $this->belongsTo(\App\Models\Variant::class, 'variantId');
    }

    public function colour()
    {
        // if VehicleItem has colourId pointing to colours table
        return $this->belongsTo(\App\Models\Colour::class, 'colourId');
    }

}
