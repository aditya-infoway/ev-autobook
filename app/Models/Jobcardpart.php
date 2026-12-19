<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcardpart extends Model
{
    protected $table = 'jobcardpart';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId',
        'jobcardId',
        'partsId',
        'qty',
        'salesPrice',
        'amount',
        'discount',
        'discAmount',
        'taxSlab',
        'cgst',
        'sgst',
        'igst',
        'netAmount',
        'delete',
    ];

    protected $casts = [
        'qty'        => 'float',
        'salesPrice' => 'float',
        'amount'     => 'float',
        'discount'   => 'float',
        'discAmount' => 'float',
        'taxSlab'    => 'float',
        'cgst'       => 'float',
        'sgst'       => 'float',
        'igst'       => 'float',
        'netAmount'  => 'float',
        'delete'     => 'boolean',
    ];

    public function jobcard()
    {
        return $this->belongsTo(Jobcard::class, 'jobcardId');
    }
}