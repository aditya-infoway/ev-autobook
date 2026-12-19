<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcardpartrequest extends Model
{
    protected $table = 'jobcardpartrequest';
    protected $guarded = ['id'];
    public $timestamps = false;   // 'created' column DB default se bharta hai
}
