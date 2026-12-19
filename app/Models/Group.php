<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    // explicitly set table name
    protected $table = 'group';

    protected $fillable = ['groupName', 'role'];

}
