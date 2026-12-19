<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competitormodel extends Model
{
    protected $table = 'competitormodel';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','competitorModelName','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

}
