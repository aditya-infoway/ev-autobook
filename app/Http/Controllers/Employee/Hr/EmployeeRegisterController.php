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
            // 'workingDays'        => 'required|array|min:1',
            'weeklyOff'          => 'required|string',
            'shiftId'            => 'required|integer',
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

        $data = $request->all();

        $data['companyId'] = $companyId;
        $data['shiftId'] = $shift->id;

        // $data['workingDays'] = implode(',', $request->workingDays);

        $data['dob'] = Carbon::createFromFormat('d-m-Y', $request->dob)
            ->format('Y-m-d');

        $data['joiningDate'] = Carbon::createFromFormat('d-m-Y', $request->joiningDate)
            ->format('Y-m-d');

        // Shift Master is the source of truth for working hours and shift name
        $data['workingShift'] = $shift->shiftName;
        $data['workingHoursFrom'] = Carbon::parse($shift->shiftStartTime)->format('H:i:s');
        $data['workingHoursTo'] = Carbon::parse($shift->shiftEndTime)->format('H:i:s');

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

    // View (modal data)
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
