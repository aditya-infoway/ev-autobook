<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Businessdocument extends Model
{
    protected $table = 'businessdocument';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = ['companyId', 'businessName', 'document', 'delete'];
}