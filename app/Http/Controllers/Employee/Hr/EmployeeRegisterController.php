<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Employee;
use App\Models\EmployeeRegister;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB; // <-- Important import
use Carbon\Carbon;

class EmployeeRegisterController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Session::get('company_id');
        $countries = Country::orderByRaw("name = 'India' DESC")->orderBy('name', 'ASC')->get();
        $employees = \App\Models\Employee::where('companyId', $companyId)->where('delete', 0)->where('status', 1)->orderBy('name')->get();
        $interviewees = \App\Models\EmployeeInterview::where('companyId', $companyId)->where('delete', 0)->where('status', 'Selected')->orderBy('name')->get();

        $editData = null;
        if ($request->filled('edit')) {
            $editData = EmployeeRegister::where('id', $request->edit)
                ->where('companyId', $companyId)->where('delete', 0)->first();
        }

        return view('employee.hr.employee_register', compact('countries', 'employees', 'interviewees', 'editData'));
    }

    // API to generate the Employee ID when selected in the dropdown
    public function generateId(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

        // 1. Get Financial Year
        $year = DB::table('companyyear')->where('id', $companyyearId)->first();

        if (!$year) {
            return response()->json(['generatedId' => 'Error: Year not set']);
        }

        $startYear = date('y', strtotime($year->startDate));
        $endYear   = date('y', strtotime($year->endDate));
        $yearString = $startYear . '-' . $endYear;

        // 2. Count employees registered in THIS financial year (between startDate and endDate)
        $count = EmployeeRegister::where('companyId', $companyId)
            ->whereBetween('created', [$year->startDate, $year->endDate])
            ->count() + 1;

        $sequence = str_pad($count, 3, '0', STR_PAD_LEFT);

        return response()->json([
            'generatedId' => $yearString . '/' . $sequence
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
            'workingDays'        => 'required|array|min:1',
            'weeklyOff'          => 'required|string',
            'workingHoursFrom'   => 'required|string',
            'workingHoursTo'     => 'required|string',
            'workingShift'       => 'required|string',
        ]);

        $data = $request->all();
        $data['companyId']  = $companyId;
        $data['workingDays'] = implode(',', $request->workingDays);
        $data['dob']         = \Carbon\Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d');
        $data['joiningDate'] = \Carbon\Carbon::createFromFormat('d-m-Y', $request->joiningDate)->format('Y-m-d');

        if ($request->workingHoursFrom) {
            $data['workingHoursFrom'] = \Carbon\Carbon::createFromFormat('h:i A', $request->workingHoursFrom)->format('H:i:s');
        }
        if ($request->workingHoursTo) {
            $data['workingHoursTo'] = \Carbon\Carbon::createFromFormat('h:i A', $request->workingHoursTo)->format('H:i:s');
        }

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

        // Save or update
        $existing = EmployeeRegister::where('employeeId', $request->employeeId)
            ->where('employeeSource', $request->employeeSource)
            ->where('companyId', $companyId)
            ->first();

        if ($existing) {
            // Preserve existing Employee ID if no new value is submitted
            if (empty($data['employeeCode'])) {
                $data['employeeCode'] = $existing->employeeCode;
            }

            $existing->update($data);
        } else {
            $data['createdBy'] = Session::get('employeeId', 0);
            $data['createdType'] = 'Employee';

            EmployeeRegister::create($data);
        }

        return response()->json([
            'success' => $existing
                ? 'Employee Register updated successfully!'
                : 'Employee Register saved successfully!'
        ]);
    }

    // ---------- Listing page ----------
    public function indexList()
    {
        return view('employee.hr.employee_register_list');
    }

    // ---------- DataTable data ----------
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('employeeregister as er')
            ->leftJoin('employee as e', 'e.id', '=', 'er.employeeId')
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
                    ->orWhere('e.name', 'like', "%{$search}%");
            });
        }

        // Employee Type filter
        if ($request->filled('employeeType')) {
            $base->where('er.employeeType', $request->employeeType);
        }

        // Employee Status filter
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
            ])
            ->orderBy('er.id', 'desc')
            ->offset($start)
            ->limit($length)
            ->get();


        $data = $rows->map(function ($r) {
            return [
                'id'             => $r->id,
                'employeeId'     => $r->employeeId,
                'displayId'      => date('y', strtotime($r->created)) . '-' . date('y', strtotime($r->created . ' +1 year')) . '/' . str_pad($r->id, 3, '0', STR_PAD_LEFT),
                'name'           => trim($r->firstName . ' ' . $r->lastName) ?: $r->employeeName,
                'mobile'         => $r->personalMobile,
                'email'          => $r->personalEmail,
                'employeePhoto'  => $r->employeePhoto,
                'department'     => $r->departmentType,
                'designation'    => $r->designation,
                'employeeType'   => $r->employeeType,
                'joiningDate'    => $r->joiningDate ? date('d-m-Y', strtotime($r->joiningDate)) : '',
                'status'         => $r->employeeStatus,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // ---------- View (modal data) ----------
    public function view($id)
    {
        $companyId = Session::get('company_id');

        $row = DB::table('employeeregister as er')
            ->leftJoin('employee as e', 'e.id', '=', 'er.employeeId')
            ->where('er.id', $id)
            ->where('er.companyId', $companyId)
            ->where('er.delete', 0)
            ->select('er.*', 'e.departmentType', 'e.name as empName')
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
