<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcardlabour extends Model
{
    protected $table = 'jobcardlabour';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId',
        'jobcardId',
        'labourcodeId',
        'qty',
        'rate',
        'amount',
        'taxSlab',
        'cgst',
        'sgst',
        'igst',
        'netAmount',
        'delete',
    ];

    protected $casts = [
        'qty'       => 'float',
        'rate'      => 'float',
        'amount'    => 'float',
        'taxSlab'   => 'float',
        'cgst'      => 'float',
        'sgst'      => 'float',
        'igst'      => 'float',
        'netAmount' => 'float',
        'delete'    => 'boolean',
    ];

    public function jobcard()
    {
        return $this->belongsTo(Jobcard::class, 'jobcardId');
    }

    public function labourcode()
    {
        return $this->belongsTo(Labourcode::class, 'labourcodeId');
    }
}