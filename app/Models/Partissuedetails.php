<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partissuedetails extends Model
{
    protected $table = 'partissuedetails';
    
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','partissueId','partitemId','quantity','salePrice','taxSlab','warranty','netAmount','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

    public function partissue()
    {
        return $this->belongsTo(Partissue::class, 'partissueId');
    }

    public function partitem()
    {
        return $this->belongsTo(Partitem::class, 'partitemId');
    }
}
