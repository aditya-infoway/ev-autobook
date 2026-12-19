<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploader;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Role;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    // document field => file name prefix
    private const DOC_PREFIX = [
        'aadharCard'    => 'aadhar',
        'panCard'       => 'pan',
        'bankPassbook'  => 'passbook',
        'resume'        => 'resume',
        'employeePhoto' => 'photo',
    ];

    public function index()
    {
        $companyId = Session::get('companyId');

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $roleList = Role::where('delete', 0)
            ->where('id', '!=', 1)
            ->orderBy('roleName', 'ASC')
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        return view('pages.employee', compact('branchList', 'roleList', 'usercompany'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('employee as e')
            ->leftJoin('role as r', 'e.roleId', '=', 'r.id')
            ->leftJoin('branch as b', 'e.branchId', '=', 'b.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'e.createdBy')
                    ->where('e.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function ($join) {
                $join->on('br.id', '=', 'e.createdBy')
                    ->whereIn('e.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'e.createdBy')
                    ->whereNotIn('e.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'e.id',
                'e.departmentType',
                'e.name',
                'e.mobileNo',
                'e.alternateNumber',
                'e.email',
                'e.status',
                'r.roleName',
                'e.createdType',
                DB::raw("IFNULL(b.branchName, " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("DATE_FORMAT(e.joiningDate, '%d-%m-%Y') as joiningDate"),
                DB::raw("DATE_FORMAT(e.created, '%d-%m-%Y') as created"),
            ])
            ->where('e.companyId', $companyId)
            ->where('e.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('e.name', 'like', "%{$search}%")
                    ->orWhere('e.departmentType', 'like', "%{$search}%")
                    ->orWhere('e.mobileNo', 'like', "%{$search}%")
                    ->orWhere('e.email', 'like', "%{$search}%")
                    ->orWhere('r.roleName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0 => 'e.id', 1 => 'e.name', 2 => 'e.created'];
        $orderBy = $columnsMap[$orderIndex] ?? 'e.id';

        $rows = $base->orderBy($orderBy, $orderDir)
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }

            return [
                'id'              => $r->id,
                'encrypted_id'    => $enc,
                'roleName'        => $r->roleName,
                'branchName'      => $r->branchName,
                'departmentType'  => $r->departmentType,
                'name'            => $r->name,
                'mobileNo'        => $r->mobileNo,
                'alternateNumber' => $r->alternateNumber,
                'email'           => $r->email,
                'joiningDate'     => $r->joiningDate,
                'status'          => (int) $r->status === 1 ? 'Active' : 'Deactive',
                'createdType'     => $r->createdType,
                'createdByName'   => $r->createdByName,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // ---------- common rules ----------
    private function extraRules(): array
    {
        $fileRule = 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120';

        return [
            'joiningDate' => 'required|date_format:d-m-Y',
            'status'      => 'required|in:0,1',
            'reason'      => 'required_if:status,0|nullable|string|max:500',
            'leftDate'    => 'required_if:status,0|nullable|date_format:d-m-Y|after_or_equal:joiningDate',
            'aadharCard'    => $fileRule,
            'panCard'       => $fileRule,
            'bankPassbook'  => $fileRule,
            'resume'        => $fileRule,
            'employeePhoto' => $fileRule,
        ];
    }

    private function extraMessages(): array
    {
        return [
            '*.mimes'            => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            '*.max'              => 'File size must not exceed 5MB',
            'reason.required_if' => 'Please enter reason',
            'leftDate.required_if' => 'Please select left date',
            'joiningDate.date_format' => 'Invalid date format',
            'leftDate.date_format'    => 'Invalid date format',
            'leftDate.after_or_equal' => 'Left date must be on or after joining date',
        ];
    }

    private function parseDate($date)
    {
        if (empty($date)) return null;
        try {
            return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    // ---------- store ----------
    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validated = $request->validate(array_merge([
            'departmentType' => 'required',
            'name'           => 'required',
            'branchId'       => 'required',
            'roleId'         => 'required|not_in:1',
            'email'          => 'required|email|unique:employee,email',
            'mobileNo'       => 'required|digits:10|unique:employee,mobileNo',
            'alternateNumber' => 'nullable|digits:10',
            'password'       => 'required|min:6',
        ], $this->extraRules()), $this->extraMessages());

        $isActive = (int) $validated['status'] === 1;

        $data = [
            'companyId'       => $companyId,
            'departmentType'  => $validated['departmentType'],
            'name'            => $validated['name'],
            'roleId'          => $validated['roleId'],
            'branchId'        => $validated['branchId'],
            'email'           => $validated['email'],
            'mobileNo'        => $validated['mobileNo'],
            'alternateNumber' => $request->alternateNumber,
            'password'        => Hash::make($validated['password']),
            'joiningDate'     => $this->parseDate($validated['joiningDate']),
            'status'          => $validated['status'],
            'reason'          => $isActive ? null : $validated['reason'],
            'leftDate'        => $isActive ? null : $this->parseDate($validated['leftDate']),
            'createdBy'       => $companyId,
            'createdType'     => 'Super Admin',
        ];

        // documents upload (booking jaisa hi ImageUploader)
        foreach (self::DOC_PREFIX as $field => $prefix) {
            $data[$field] = $request->hasFile($field)
                ? ImageUploader::store($request->file($field), 'upload/employee', $prefix)
                : null;
        }

        Employee::create($data);

        return response()->json(['success' => 'Employee added successfully.']);
    }

    // ---------- edit ----------
    public function edit($encId)
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid employee'], 400);
        }

        $companyId = Session::get('companyId');
        $employee = Employee::where('companyId', $companyId)->where('id', $id)->first();

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $branches = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get(['id', 'branchName']);

        $roles = Role::where('type', $employee->departmentType)
            ->where('delete', 0)
            ->orderBy('roleName', 'ASC')
            ->get(['id', 'roleName']);

        return response()->json([
            'data'     => $employee,
            'files'    => $employee->documentUrls(),   // preview ke liye
            'branches' => $branches,
            'roles'    => $roles,
        ]);
    }

    // ---------- update ----------
    public function update(Request $request, $encId)
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid employee'], 400);
        }

        $companyId = Session::get('companyId');
        $employee = Employee::where('companyId', $companyId)->where('id', $id)->first();

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $validated = $request->validate(array_merge([
            'name'            => 'required',
            'email'           => 'required|email|unique:employee,email,' . $id,
            'mobileNo'        => 'required|digits:10|unique:employee,mobileNo,' . $id,
            'alternateNumber' => 'nullable|digits:10',
            'password'        => 'nullable|min:6',
        ], $this->extraRules()), $this->extraMessages());

        $isActive = (int) $validated['status'] === 1;

        $employee->name            = $validated['name'];
        $employee->email           = $validated['email'];
        $employee->mobileNo        = $validated['mobileNo'];
        $employee->alternateNumber = $request->alternateNumber;
        $employee->joiningDate     = $this->parseDate($validated['joiningDate']);
        $employee->status          = $validated['status'];
        $employee->reason          = $isActive ? null : $validated['reason'];
        $employee->leftDate        = $isActive ? null : $this->parseDate($validated['leftDate']);

        if (!empty($validated['password'])) {
            $employee->password = Hash::make($validated['password']);
        }

        // sirf tab replace jab naya file aaye, warna purani file rahegi
        foreach (self::DOC_PREFIX as $field => $prefix) {
            if ($request->hasFile($field)) {
                if ($employee->$field) {
                    ImageUploader::delete($employee->$field); // purani delete
                }
                $employee->$field = ImageUploader::store($request->file($field), 'upload/employee', $prefix);
            }
        }

        $employee->save();

        return response()->json(['success' => 'Employee updated successfully.']);
    }

    public function getDepartmentRoleList($departmentType)
    {
        $companyId = Session::get('companyId');
        $companyData = Company::find($companyId);

        $roles = Role::where('type', $departmentType)->where('delete', 0);

        if ($companyData->rtoPosition == 'Both Department') {
            $roles->whereNotIn('id', [16]);
        }

        $roles = $roles->orderBy('roleName')->get(['id', 'roleName']);

        return response()->json($roles);
    }
}