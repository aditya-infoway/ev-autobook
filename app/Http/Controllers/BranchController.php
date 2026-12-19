<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\Useraccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $companyId = Session::get('companyId');
        
        $countries = Country::orderByRaw("name = 'India' DESC")
                    ->orderBy('name', 'ASC')
                    ->get();

        $useraccountList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [40, 41])
            ->orderBy('accountName')
            ->get();

        return view('pages.branch', compact('countries','useraccountList'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('branch as b')
            ->leftJoin('country as c', 'b.countryId', '=', 'c.id')
            ->leftJoin('state as s', 'b.stateId', '=', 's.id')
            ->leftJoin('city as district', 'b.districtId', '=', 'district.id')
            ->leftJoin('city as ct', 'b.cityId', '=', 'ct.id')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->select([
                'b.id',
                'b.branchCategory',
                'b.branchCode',
                'b.branchName',
                'b.branchType',
                'ua.accountName',
                'ua.mobileNo',
                'b.email',
                'b.address1',
                'b.address2',
                'b.area',
                'b.gstNo',
                'c.currency_name',
                's.stateName',
                'district.cityName as districtName',
                'ct.cityName',
                DB::raw("DATE_FORMAT(b.created, '%d-%m-%Y') as created")
            ])
            ->where('b.companyId', $companyId)
            ->where('b.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('b.branchCode', 'like', "%{$search}%")
                    ->orWhere('b.branchCategory', 'like', "%{$search}%")
                    ->orWhere('b.branchName', 'like', "%{$search}%")
                    ->orWhere('ua.accountName', 'like', "%{$search}%")
                    ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                    ->orWhere('b.email', 'like', "%{$search}%")
                    ->orWhere('b.branchType', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'b.id', 1=>'b.branchName', 2=>'b.created'];
        $orderBy = $columnsMap[$orderIndex] ?? 'f.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function($r){
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }
            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'branchCategory' => $r->branchCategory,
                'branchCode' => $r->branchCode,
                'branchName' => $r->branchName,
                'branchType' => $r->branchType,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo,
                'email' => $r->email,
                'address1' => $r->address1,
                'address2' => $r->address2,
                'created' => $r->created,
                'currency_name' => $r->currency_name,
                'stateName' => $r->stateName,
                'districtName' => $r->districtName,
                'cityName' => $r->cityName,
                'area' => $r->area,
                'gstNo' => $r->gstNo,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

     // store new branch
    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        // Validation
        $validated = $request->validate([
            'useraccountId' => [
                'required',
                Rule::unique('branch', 'useraccountId')
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', 0);
                    }),
            ],
            'email' => 'required|email|unique:branch,email',
            'password' => 'required|min:6',
        ], [
            'useraccountId.unique' => 'This owner is already assigned to another branch.',
        ]);

        $data = $request->only([
            'branchCategory','branchCode','branchName','branchType','useraccountId','email','password','address1',
            'address2','countryId','stateId','districtId','cityId','area','gstNo'
        ]);

        $data['companyId'] = $companyId;

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        Branch::create($data);

        return response()->json(['success' => 'Branch added successfully.']);
    }

     // get single scheme for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $branch = Branch::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$branch) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $branch
        ]);
    }

    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        
        $branch = Branch::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$branch) return response()->json(['error' => 'Not found'], 404);

        $validated = $request->validate([
            'useraccountId' => [
                'required',
                Rule::unique('branch', 'useraccountId')
                    ->ignore($branch->id)
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', 0);
                    }),
            ],
            'email' => 'required|email|unique:branch,email,' . $branch->id,
            'password' => 'nullable|min:6',
        ], [
            'useraccountId.unique' => 'This owner is already assigned to another branch.',
        ]);

        $data = $request->only([
            'branchCategory','branchCode','branchName','branchType','useraccountId','email',
            'password','address1','address2','countryId','stateId','districtId','cityId','area','gstNo'
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $branch->fill($data);
        $branch->save();

        return response()->json(['success' => 'Branch updated successfully.']);
    }

    public function getList($departmentType)
    {
        $companyId = Session::get('companyId');

        $branchs = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName')
            ->get(['id', 'branchName']);

        return response()->json($branchs);
    }

    public function getDepartmentList($departmentType)
    {
        $companyId = Session::get('companyId');

        $branchs = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->where(function ($query) use ($departmentType) {
                $query->where('branchType', $departmentType)
                    ->orWhere('branchType', 'Both');
            })
            ->orderBy('branchName')
            ->get(['id', 'branchName']);

        return response()->json($branchs);
    }

    public function getBranchData($id)
    {
        $branch = Branch::find($id);

        return response()->json([
            'data' => $branch
        ]);
    }

    public function chcckState($id)
    {
        $companyId = Session::get('companyId');

        $company = Company::find($companyId);
        $branch = Branch::leftJoin('useraccount as ua', 'branch.useraccountId', '=', 'ua.id')
            ->select([
                'branch.id',
                'branch.branchName',
                'branch.useraccountId',
                'ua.accountName',
                'ua.mobileNo',
                'ua.stateId',
            ])
            ->where('branch.id', $id)
            ->where('branch.companyId', $companyId)
            ->where('branch.delete', false)
            ->first();

        if (!$branch) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $companyStateId = $company->stateId ?? null;
        $partyStateId   = $branch->stateId ?? null;

        $sameState = false;
        if ($companyStateId !== null && $partyStateId !== null && $companyStateId == $partyStateId) {
            $sameState = true;
        }

        return response()->json([
            'data' => $branch,
            'companyStateId' => $companyStateId,
            'partyStateId'   => $partyStateId,
            'sameState'      => $sameState
        ]);
    }

    public function employeeChcckState($id)
    {
        $companyId = Session::get('company_id');

        $company = Company::find($companyId);
        $branch = Branch::leftJoin('useraccount as ua', 'branch.useraccountId', '=', 'ua.id')
            ->select([
                'branch.id',
                'branch.branchName',
                'branch.useraccountId',
                'ua.accountName',
                'ua.mobileNo',
                'ua.stateId',
            ])
            ->where('branch.id', $id)
            ->where('branch.companyId', $companyId)
            ->where('branch.delete', false)
            ->first();

        if (!$branch) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $companyStateId = $company->stateId ?? null;
        $partyStateId   = $branch->stateId ?? null;

        $sameState = false;
        if ($companyStateId !== null && $partyStateId !== null && $companyStateId == $partyStateId) {
            $sameState = true;
        }

        return response()->json([
            'data' => $branch,
            'companyStateId' => $companyStateId,
            'partyStateId'   => $partyStateId,
            'sameState'      => $sameState
        ]);
    }

}