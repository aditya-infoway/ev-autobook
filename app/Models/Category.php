<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category'; // 👈 this fixes the error

    protected $primaryKey = 'id'; // optional, default is 'id'
    public $timestamps = false;   // since your table uses custom 'created'/'updated' columns

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

     protected $fillable = [
        'companyId',
        'categoryName',
        'status',
        'addType',
        'created',
        'updated',
        'delete',
    ];
}
