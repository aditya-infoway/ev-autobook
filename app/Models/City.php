<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    // explicitly set table name
    protected $table = 'city';

    protected $fillable = ['state_id', 'name'];

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
