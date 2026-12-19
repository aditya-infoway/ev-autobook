<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employee';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    // upload hone wali document fields
    public const DOC_FIELDS = ['aadharCard', 'panCard', 'bankPassbook', 'resume', 'employeePhoto'];

    protected $fillable = [
        'companyId','branchId','roleId','teamLeaderId','departmentType','name','mobileNo','alternateNumber','email',
        'joiningDate','aadharCard','panCard','bankPassbook','resume','employeePhoto','status','reason','leftDate',
        'password','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete'      => 'boolean',
        'joiningDate' => 'date:Y-m-d',
        'leftDate'    => 'date:Y-m-d',
    ];

    // edit modal me preview dikhane ke liye full URLs
    public function documentUrls(): array
    {
        $urls = [];
        foreach (self::DOC_FIELDS as $f) {
            $urls[$f] = $this->$f ? asset($this->$f) : null;
        }
        return $urls;
    }
}