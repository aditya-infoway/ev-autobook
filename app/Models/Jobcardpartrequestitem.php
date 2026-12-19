<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobcardpartrequestitem extends Model
{
    protected $table = 'jobcardpartrequestitem';
    protected $guarded = ['id'];
    public $timestamps = false;   // 'created' column DB default se bharta hai
}
