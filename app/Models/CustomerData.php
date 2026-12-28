<?php

namespace App\Models;

use App\Support\CustomerDataFields;
use Illuminate\Database\Eloquent\Model;

class CustomerData extends Model
{
    protected $table = 'customerdata';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $casts = [
        'delete' => 'boolean',
    ];

    public function getFillable()
    {
        return array_merge(
            ['companyId', 'companyyearId', 'delete','jobcardId'],
            CustomerDataFields::keys()
        );
    }
}
