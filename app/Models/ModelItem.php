<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelItem extends Model
{
    protected $table = 'models';

    protected $primaryKey = 'id';

    // Your table uses custom timestamp columns
    public $timestamps = true;
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    // mass assignable
    protected $fillable = [
        'companyId',
        'categoryId',
        'modelName',
        'status',
        'addType',
        'delete'
    ];
}
