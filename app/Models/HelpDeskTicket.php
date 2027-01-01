<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpDeskTicket extends Model
{
    protected $table = 'helpdeskticket';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    public $timestamps = true;

    protected $fillable = [
        'companyId',
        'employeeId',
        'ticketNo',
        'ticketTypeId',
        'priority',
        'description',
        'status',
        'actionBy',
        'actionAt',
        'actionRemark',
        'delete',
    ];

    protected $casts = [
        'actionAt' => 'datetime',
        'delete' => 'boolean',
    ];
}