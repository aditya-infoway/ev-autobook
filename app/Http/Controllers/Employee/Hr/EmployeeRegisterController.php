<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Employee;
use App\Models\EmployeeRegister;
use App\Models\Shift;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class EmployeeRegisterController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Session::get('company_id');

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $employees = Employee::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        $interviewees = \App\Models\EmployeeInterview::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 'Selected')
            ->orderBy('name')
            ->get();

        // Active shifts belonging to the logged-in company
        $shifts = Shift::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 1)
            ->orderBy('shiftName')
            ->get();

        $editData = null;

        if ($request->filled('edit')) {
            $editData = EmployeeRegister::where('id', $request->edit)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->first();
        }

        return view(
            'employee.hr.employee_register',
            compact('countries', 'employees', 'interviewees', 'shifts', 'editData')
        );
    }

    // Generate Employee ID
    public function generateId(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

        $year = DB::table('companyyear')
            ->where('id', $companyyearId)
            ->first();

        if (!$year) {
            return response()->json([
                'generatedId' => 'Error: Year not set'
            ]);
        }

        $startYear = date('y', strtotime($year->startDate));
        $endYear = date('y', strtotime($year->endDate));
        $yearString = $startYear . '-' . $endYear;

        $count = EmployeeRegister::where('companyId', $companyId)
            ->whereBetween('created', [$year->startDate, $year->endDate])
            ->count();

        do {
            $count++;
            $sequence = str_pad($count, 3, '0', STR_PAD_LEFT);
            $generatedId = $yearString . '/' . $sequence;

            $exists = EmployeeRegister::where('companyId', $companyId)
                ->where('employeeCode', $generatedId)
                ->exists();
        } while ($exists);

        return response()->json([
            'generatedId' => $generatedId
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('company_id');

        $request->validate([
            'employeeId'         => 'required|integer',
            'employeeCode'       => 'nullable|string|max:30',
            'employeeSource'     => 'required|in:employee,interview',
            'firstName'          => 'required|string|max:100',
            'dob'                => 'required|date_format:d-m-Y',
            'gender'             => 'required|string',
            'maritalStatus'      => 'required|string',
            'personalMobile'     => 'required|digits:10',
            'personalEmail'      => 'required|email',
            'nomineeName'        => 'required|string|max:150',
            'nomineeMobile'      => 'required|digits:10',
            'nomineeAddress'     => 'required|string',
            'aadharCardNo'       => 'required|string',
            'panCardNo'          => 'required|string',
            'currentAddress'     => 'required|string',
            'currentCountryId'   => 'required|integer',
            'currentStateId'     => 'required|integer',
            'currentCityId'      => 'required|integer',
            'currentPincode'     => 'required|digits:6',
            'joiningDate'        => 'required|date_format:d-m-Y',
            'employeeType'       => 'required|string',
            'designation'        => 'required|string',
            'branchLocation'     => 'required|string',
            'employeeStatus'     => 'required|string',
            'accountHolderName'  => 'required|string',
            'bankName'           => 'required|string',
            'accountNumber'      => 'required|string',
            'ifscCode'           => 'required|string',
            'bankBranchName'     => 'required|string',
            'basicSalary'        => 'nullable|numeric|min:0|max:99999999.99',
            'weeklyOff'          => 'required|string',
            'shiftId'            => 'required|integer',
            'permanentAddress'   => 'required_if:isPermanentSame,0|nullable|string',
            'permanentCountryId' => 'required_if:isPermanentSame,0|nullable|integer',
            'permanentStateId'   => 'required_if:isPermanentSame,0|nullable|integer',
            'permanentCityId'    => 'required_if:isPermanentSame,0|nullable|integer',
            'permanentPincode'   => 'required_if:isPermanentSame,0|nullable|digits:6',
            'employeePhoto'      => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'aadharCardFile'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'drivingLicenceFile' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'panCardFile'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'voterIdFile'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Verify that the selected shift is active and belongs to this company
        $shift = Shift::where('id', $request->shiftId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 1)
            ->first();

        if (!$shift) {
            throw ValidationException::withMessages([
                'shiftId' => 'Please select a valid active shift.'
            ]);
        }

        // Build data explicitly from validated keys (no _token, no UploadedFile objects)
        $data = $request->only([
            'employeeId',
            'employeeCode',
            'employeeSource',
            'firstName',
            'lastName',
            'middleName',
            'dob',
            'gender',
            'maritalStatus',
            'bloodGroup',
            'personalMobile',
            'personalEmail',
            'nomineeName',
            'nomineeMobile',
            'nomineeEmail',
            'nomineeAddress',
            'aadharCardNo',
            'drivingLicenceNo',
            'panCardNo',
            'voterIdNo',
            'currentAddress',
            'currentCountryId',
            'currentStateId',
            'currentCityId',
            'currentPincode',
            'permanentAddress',
            'permanentCountryId',
            'permanentStateId',
            'permanentCityId',
            'permanentPincode',
            'joiningDate',
            'employeeType',
            'designation',
            'branchLocation',
            'employeeStatus',
            'noticePeriod',
            'assets',
            'accountHolderName',
            'bankName',
            'accountNumber',
            'ifscCode',
            'bankBranchName',
            'basicSalary',
            'weeklyOff',
        ]);

        $data['companyId'] = $companyId;
        $data['shiftId']   = $shift->id;

        // Normalize isPermanentSame + copy current → permanent when checked
        $isPermanentSame = $request->boolean('isPermanentSame') ? 1 : 0;
        $data['isPermanentSame'] = $isPermanentSame;

        if ($isPermanentSame) {
            $data['permanentAddress']   = $request->currentAddress;
            $data['permanentCountryId'] = $request->currentCountryId;
            $data['permanentStateId']   = $request->currentStateId;
            $data['permanentCityId']    = $request->currentCityId;
            $data['permanentPincode']   = $request->currentPincode;
        }

        $data['dob']         = Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d');
        $data['joiningDate'] = Carbon::createFromFormat('d-m-Y', $request->joiningDate)->format('Y-m-d');

        // Shift Master is the source of truth for working hours and shift name
        $data['workingShift']     = $shift->shiftName;
        $data['workingHoursFrom'] = Carbon::parse($shift->shiftStartTime)->format('H:i:s');
        $data['workingHoursTo']   = Carbon::parse($shift->shiftEndTime)->format('H:i:s');

        // File uploads
        $fileFields = [
            'employeePhoto'      => 'photo',
            'aadharCardFile'     => 'aadhar',
            'drivingLicenceFile' => 'licence',
            'panCardFile'        => 'pan',
            'voterIdFile'        => 'voter'
        ];

        foreach ($fileFields as $field => $prefix) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $prefix . '_' . $file->getClientOriginalName();
                $file->move(public_path('upload/employeeregister'), $filename);
                $data[$field] = 'upload/employeeregister/' . $filename;
            }
        }

        $existing = EmployeeRegister::where('employeeId', $request->employeeId)
            ->where('employeeSource', $request->employeeSource)
            ->where('companyId', $companyId)
            ->first();

        if ($existing) {
            if (empty($data['employeeCode'])) {
                $data['employeeCode'] = $existing->employeeCode;
            }
            $existing->update($data);
        } else {
            $data['createdBy']   = Session::get('employeeId', 0);
            $data['createdType'] = 'Employee';
            $data['delete']      = 0;
            EmployeeRegister::create($data);
        }

        return response()->json([
            'success' => $existing
                ? 'Employee Register updated successfully!'
                : 'Employee Register saved successfully!'
        ]);
    }

    // Listing page
    public function indexList()
    {
        return view('employee.hr.employee_register_list');
    }

    // DataTable data
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('employeeregister as er')
            ->leftJoin('employee as e', fn($j) => $j->on('e.id', '=', 'er.employeeId')
                ->where('er.employeeSource', '=', 'employee'))
            ->leftJoin('employeeinterview as ei', fn($j) => $j->on('ei.id', '=', 'er.employeeId')
                ->where('er.employeeSource', '=', 'interview'))
            ->where('er.companyId', $companyId)
            ->where('er.delete', 0);

        $total = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('er.firstName', 'like', "%{$search}%")
                    ->orWhere('er.personalMobile', 'like', "%{$search}%")
                    ->orWhere('er.designation', 'like', "%{$search}%")
                    ->orWhere('er.employeeType', 'like', "%{$search}%")
                    ->orWhere('e.departmentType', 'like', "%{$search}%")
                    ->orWhere('e.name', 'like', "%{$search}%")
                    ->orWhere('ei.name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('employeeType')) {
            $base->where('er.employeeType', $request->employeeType);
        }

        if ($request->filled('employeeStatus')) {
            $base->where('er.employeeStatus', $request->employeeStatus);
        }

        $filtered = (clone $base)->count();

        $rows = $base
            ->select([
                'er.id',
                'er.employeeId',
                'er.employeeCode',
                'er.employeePhoto',
                'er.firstName',
                'er.lastName',
                'er.personalMobile',
                'er.personalEmail',
                'er.designation',
                'er.employeeType',
                'er.joiningDate',
                'er.employeeStatus',
                'er.created',
                'e.departmentType',
                'e.name as employeeName',
                'ei.name as interviewName',
            ])
            ->orderBy('er.id', 'desc')
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'            => $r->id,
                'employeeId'    => $r->employeeId,
                'displayId'     => $r->employeeCode
                    ?: date('y', strtotime($r->created)) . '-' . date('y', strtotime($r->created . ' +1 year')) . '/' . str_pad($r->id, 3, '0', STR_PAD_LEFT),
                'name'          => trim($r->firstName . ' ' . $r->lastName) ?: ($r->employeeName ?: $r->interviewName),
                'mobile'        => $r->personalMobile,
                'email'         => $r->personalEmail,
                'employeePhoto' => $r->employeePhoto,
                'department'    => $r->departmentType,
                'designation'   => $r->designation,
                'employeeType'  => $r->employeeType,
                'joiningDate'   => $r->joiningDate ? date('d-m-Y', strtotime($r->joiningDate)) : '',
                'status'        => $r->employeeStatus,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // View (modal data)
    public function view($id)
    {
        $companyId = Session::get('company_id');

        $row = DB::table('employeeregister as er')
            ->leftJoin('employee as e', fn($j) => $j->on('e.id', '=', 'er.employeeId')
                ->where('er.employeeSource', '=', 'employee'))
            ->leftJoin('employeeinterview as ei', fn($j) => $j->on('ei.id', '=', 'er.employeeId')
                ->where('er.employeeSource', '=', 'interview'))
            ->where('er.id', $id)
            ->where('er.companyId', $companyId)
            ->where('er.delete', 0)
            ->select('er.*', 'e.departmentType', 'e.name as empName', 'ei.name as interviewName')
            ->first();

        if (!$row) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json(['data' => $row]);
    }

    public function edit($id)
    {
        return redirect()->route('employee.hr.register.index', ['edit' => $id]);
    }
}
