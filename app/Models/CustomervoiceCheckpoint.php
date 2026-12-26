<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomervoiceCheckpoint extends Model
{
    protected $table = 'customervoice_checkpoint';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'customerVoiceId','checkPointType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}