<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customervoice extends Model
{
    protected $table = 'customervoice';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','customerVoice','status','delete'
    ];

    protected $casts = [
        'status' => 'integer',
        'delete' => 'boolean',
    ];

    public function checkpoints()
    {
        return $this->hasMany(CustomervoiceCheckpoint::class, 'customerVoiceId')->orderBy('id');
    }
}