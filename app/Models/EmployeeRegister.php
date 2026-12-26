<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeRegister extends Model
{
    protected $table = 'employeeregister';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    public $timestamps = true;

    protected $fillable = [
        'companyId',
        'employeeId',
        'shiftId',
        'employeeCode',
        'employeeSource',

        // Personal Information
        'firstName',
        'lastName',
        'middleName',
        'dob',
        'gender',
        'maritalStatus',
        'bloodGroup',
        'personalMobile',
        'personalEmail',

        // Nominee Information
        'nomineeName',
        'nomineeMobile',
        'nomineeEmail',
        'nomineeAddress',

        // Documents
        'employeePhoto',
        'aadharCardNo',
        'aadharCardFile',
        'drivingLicenceNo',
        'drivingLicenceFile',
        'panCardNo',
        'panCardFile',
        'voterIdNo',
        'voterIdFile',

        // Address Information
        'currentAddress',
        'currentCountryId',
        'currentStateId',
        'currentCityId',
        'currentPincode',
        'isPermanentSame',
        'permanentAddress',
        'permanentCountryId',
        'permanentStateId',
        'permanentCityId',
        'permanentPincode',

        // Employment Information
        'joiningDate',
        'employeeType',
        'designation',
        'branchLocation',
        'employeeStatus',
        'noticePeriod',
        'assets',

        // Bank Information
        'accountHolderName',
        'bankName',
        'accountNumber',
        'ifscCode',
        'bankBranchName',
        'basicSalary',

        // Work Information
        'weeklyOff',
        'workingHoursFrom',
        'workingHoursTo',
        'workingShift',

        // Record Information
        'createdBy',
        'createdType',
        'delete',
    ];

    protected $casts = [
        'dob'              => 'date:Y-m-d',
        'joiningDate'      => 'date:Y-m-d',
        'isPermanentSame'  => 'boolean',
        'delete'           => 'boolean',
        'basicSalary'      => 'float',
    ];
}
