<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partissue extends Model
{
    protected $table = 'partissue';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','jobcardId','mechanicalId','date','totalAmount',
        'createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];


    public function items()
    {
        return $this->hasMany(Partissuedetails::class, 'partissueId');
    }

    public function mechanical()
    {
        return $this->belongsTo(Employee::class, 'mechanicalId');
    }
}
