<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    // explicitly set table name
    protected $table = 'country';

    protected $fillable = ['name', 'phonecode', 'numeric_code'];

    public function states()
    {
        return $this->hasMany(State::class, 'countryId'); // foreign key
    }
}
