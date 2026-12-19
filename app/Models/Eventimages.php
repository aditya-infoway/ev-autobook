<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eventimages extends Model
{
    protected $table = 'eventimages';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','eventId','employeeId','imagePath','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];
}
