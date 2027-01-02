<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseClaim extends Model
{
    protected $table = 'expenseclaim';

    protected $fillable = [
        'companyId',
        'employeeId',
        'expenseCategoryId',
        'expenseName',
        'expenseDate',
        'expenseProof',
        'description',
        'status',
        'delete',
    ];
}
