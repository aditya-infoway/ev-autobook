<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyYear extends Model
{
    protected $table = 'companyyear';
    public $timestamps = false;

    protected $fillable = [
        'usercompanyId','startDate','endDate','status','created','updated','delete'
    ];

    protected $casts = [
        'startDate' => 'date',
        'endDate' => 'date',
        'delete' => 'boolean'
    ];

    public function company()
    {
        return $this->belongsTo(UserCompany::class, 'usercompanyId', 'id');
    }
}
