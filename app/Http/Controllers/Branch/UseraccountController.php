<?php

namespace App\Http\Controllers\Branch;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Models\Accountopeningbalance;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Company;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class UseraccountController extends Controller
{
    public function index()
    {
        return view('branch.create_account');
    }

    public function add()
    {
        $countries = Country::orderByRaw("name = 'India' DESC")
                    ->orderBy('name', 'ASC')
                    ->get();

        $groupList = Group::where('delete', false)
                    ->whereIn('id', [1, 4, 31, 35])
                    ->orderBy('id')
                    ->get(['id', 'groupName','role']);

        return view('branch.user_create_account', compact('countries','groupList'));
    }
    
    public function createAccount($id, Request $request)
    {
        $groupId = Crypt::decryptString($id);

        // type will be 'lead' OR ''
        $type = $request->query('type', '');
        $countries = Country::orderByRaw("name = 'India' DESC")
                    ->orderBy('name', 'ASC')
                    ->get();

        $groupList = Group::where('delete', false)
                    ->whereIn('id', [1, 4, 31, 35])
                    ->orderBy('id')
                    ->get(['id', 'groupName','role']);

        return view('branch.user_create_account', compact('countries', 'groupList', 'groupId', 'type'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $moduleType = $request->input('moduleType', 'all');

        // base query: join with category to get categoryName
        $base = DB::table('useraccount as ua')
            ->leftJoin('group as g', 'ua.groupId', '=', 'g.id')
            ->leftJoin('city as c', 'ua.cityId', '=', 'c.id')
            ->leftJoin('state as s', 'ua.stateId', '=', 's.id')
            ->select([
                'ua.id',
                'ua.accountName',
                'g.groupName',
                'c.cityName',
                's.stateName',
                'ua.address1',
                'ua.mobileNo',
                'ua.openingBalance',
                'ua.drORCr',
                'ua.currentBalance',
                'ua.currentDrOrCr',
                DB::raw("DATE_FORMAT(ua.created, '%d-%m-%Y') as created")
            ])
            ->where('ua.companyId', $companyId)
            ->where('ua.branchId', $branchId)
            ->where('ua.delete', false)
            ->whereIn('ua.groupId', [1,4,31,35])
            ->where('ua.isLedger', 1);

            if ($moduleType !== 'all') {
                $base->where('ua.addType', $moduleType);
            }

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('s.stateName', 'like', "%{$search}%")
                ->orWhere('c.cityName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'ua.id', 1=>'ua.accountName', 2=>'g.groupName', 3=>'c.cityName', 4=>'s.stateName',5=>'address1'];
        $orderBy = $columnsMap[$orderIndex] ?? 'ua.id';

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
                'accountName' => $r->accountName,
                'groupName' => $r->groupName ?? '',
                'stateName' => $r->stateName ?? '',
                'cityName' => $r->cityName ?? '',
                'address1' => $r->address1 ?? '',
                'mobileNo' => $r->mobileNo ?? '',
                'openingBalance' => $r->openingBalance.' '.$r->drORCr ?? '',
                'currentBalance' => $r->currentBalance.' '.$r->currentDrOrCr ?? '',
                'created' => $r->created,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    // store new account
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        $addType = Session::get('app_mode');
        
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'mobileNo'       => 'required|unique:useraccount,mobileNo',
            'email'          => 'nullable|email|unique:useraccount,email',
            'panImage'       => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'aadharImage'    => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'lightBillImage' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'otherDocument'  => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [
            'mobileNo.required' => 'Mobile number is required.',
            'mobileNo.unique'   => 'This mobile number is already registered.',
            'email.email'       => 'Please enter a valid email address.',
            'email.unique'      => 'This email is already registered.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'accountName','printName','groupId','openingBalance','drORCr',
            'address1','address2','cityId','talukaId','districtId','area','stateId',
            'countryId','pincode','phoneNo','mobileNo','contactPersonName','bankAccountNumber',
            'bankName','ifscCode','branchName','GSTNo','panNo','aadharCardNo','discount',
            'email','birthDate','anniversaryDate','type'
        ]);

        // Convert dates to MySQL format
        if(!empty($data['birthDate'])){
            $data['birthDate'] = Carbon::createFromFormat('d-m-Y', $data['birthDate'])->format('Y-m-d');
        }

        if(!empty($data['anniversaryDate'])){
            $data['anniversaryDate'] = Carbon::createFromFormat('d-m-Y', $data['anniversaryDate'])->format('Y-m-d');
        }

        // defaulrt
        $data['drORCr'] = $data['drORCr'] ?? 'DR';
        $data['printName'] = $data['printName'] ?? $data['accountName'];
        $data['address2'] = $data['address2'] ?? '';
        $data['area'] = $data['area'] ?? '';
        $data['pincode'] = $data['pincode'] ?? '';
        $data['phoneNo'] = $data['phoneNo'] ?? '';
        $data['contactPersonName'] = $data['contactPersonName'] ?? '';
        $data['bankAccountNumber'] = $data['bankAccountNumber'] ?? '';
        $data['bankName'] = $data['bankName'] ?? '';
        $data['GSTNo'] = $data['GSTNo'] ?? '';
        $data['panNo'] = $data['panNo'] ?? '';
        $data['aadharCardNo'] = $data['aadharCardNo'] ?? '';
        $data['email'] = $data['email'] ?? '';
        $data['districtId'] = $data['districtId'] ?? 0;

        // Set defaults for NOT NULL numeric fields
        $data['openingBalance'] = $data['openingBalance'] ?? 0;
        // $data['discount'] = $data['discount'] ?? 0;
        // $data['creditLimit'] = $data['creditLimit'] ?? 0;
        // $data['creditDaysForSale'] = $data['creditDaysForSale'] ?? 0;
        // $data['creditDaysForPurchase'] = $data['creditDaysForPurchase'] ?? 0;
        // $data['maintainBillBalance'] = $data['maintainBillBalance'] ?? 0;
        $data['currentBalance'] = $data['openingBalance'] ?? 0;
        $data['currentDrOrCr'] = $data['drORCr'];

        $data['isLedger'] = $request->has('isLedger') ? $request->isLedger : 1;
        
        $data['companyId'] = $companyId;
        $data['branchId'] = $branchId;
        $data['addType'] = $addType;
        $data['createdBy'] = $branchId;
        $data['createdType'] = 'Branch';

        foreach (['panImage' => 'pan', 'aadharImage' => 'aadhar', 'lightBillImage' => 'light_bill', 'otherDocument' => 'other'] as $field => $prefix) {
            if ($request->hasFile($field)) {
                $data[$field] = ImageUploader::store($request->file($field), 'upload/account', $prefix);
            }
        }

        $useraccount = Useraccount::create($data);

        if ($companyyearId) {
            Accountopeningbalance::updateOrCreate(
                [
                    'companyId'     => $companyId,
                    'companyyearId' => $companyyearId,
                    'useraccountId' => $useraccount->id,
                ],
                [
                    'openingBalance' => $data['openingBalance'],
                    'drORCr'         => $data['drORCr'],
                    'createdBy'      => $branchId,
                    'createdType'    => 'Branch',
                ]
            );
        }

        return response()->json(['success' => 'Create Account added successfully.']);
    }

     // get single account for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $useraccount = Useraccount::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$useraccount) return response()->json(['error' => 'Not found'], 404);

        $countries = Country::orderByRaw("name = 'India' DESC")
                    ->orderBy('name', 'ASC')
                    ->get();

        $groupList = Group::where('delete', false)
                    ->whereIn('id', [1, 4, 31, 35])
                    ->orderBy('id')
                    ->get(['id', 'groupName','role']);

         return view('branch.user_create_account', compact('countries','groupList','useraccount','encryptedId'));
    }

    // update account
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        $useraccount = Useraccount::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$useraccount) return response()->json(['error' => 'Not found'], 404);

       $validator = Validator::make($request->all(), [
            // ignore current useraccount's own id during unique check
            'mobileNo'       => 'required|unique:useraccount,mobileNo,' . $id,
            'email'          => 'nullable|email|unique:useraccount,email,' . $id,
            'panImage'       => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'aadharImage'    => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'lightBillImage' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'otherDocument'  => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [
            'mobileNo.required' => 'Mobile number is required.',
            'mobileNo.unique'   => 'This mobile number is already registered.',
            'email.email'       => 'Please enter a valid email address.',
            'email.unique'      => 'This email is already registered.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

       $data = $request->only([
            'accountName','printName','groupId','openingBalance','drORCr',
            'address1','address2','cityId','talukaId','districtId','area','stateId',
            'countryId','pincode','phoneNo','mobileNo','contactPersonName','bankAccountNumber',
            'bankName','ifscCode','branchName','GSTNo','panNo','aadharCardNo','discount',
            'email','birthDate','anniversaryDate','type'
        ]);

        // Convert dates to MySQL format
        if(!empty($data['birthDate'])){
            $data['birthDate'] = Carbon::createFromFormat('d-m-Y', $data['birthDate'])->format('Y-m-d');
        }

        if(!empty($data['anniversaryDate'])){
            $data['anniversaryDate'] = Carbon::createFromFormat('d-m-Y', $data['anniversaryDate'])->format('Y-m-d');
        }

        // Set defaults for NOT NULL numeric fields
        $data['openingBalance'] = $data['openingBalance'] ?? 0;
        // $data['discount'] = $data['discount'] ?? 0;
        // $data['creditLimit'] = $data['creditLimit'] ?? 0;
        // $data['creditDaysForSale'] = $data['creditDaysForSale'] ?? 0;
        // $data['creditDaysForPurchase'] = $data['creditDaysForPurchase'] ?? 0;
        // $data['maintainBillBalance'] = $data['maintainBillBalance'] ?? 0;
        $data['currentBalance'] = $data['openingBalance'] ?? 0;
        $data['currentDrOrCr'] = $data['drORCr'];
       
        
        // ✅ OLD VALUES
        $oldOpeningBalance = (float) ($useraccount->openingBalance ?? 0);
        $oldDrCr           = $useraccount->drORCr;
        $oldCurrentBalance = (float) ($useraccount->currentBalance ?? 0);
        $oldCurrentDrOrCr  = $useraccount->currentDrOrCr;

        // ✅ NEW VALUES
        $newOpeningBalance = (float) ($data['openingBalance'] ?? 0);
        $newDrCr           = $data['drORCr'] ?? 'DR';

        // =====================================================
        // ✅ CONDITION 1: currentBalance aur openingBalance
        //    same hone chahiye tabhi opening change allow hoga
        //    matlab koi transaction nahi hui abhi tak
        // =====================================================
        $openingChanged = ($oldOpeningBalance != $newOpeningBalance || $oldDrCr != $newDrCr);

        if ($openingChanged) {

            // currentBalance aur openingBalance same nahi → matlab transactions hain
            if ($oldCurrentBalance != $oldOpeningBalance || $oldCurrentDrOrCr != $oldDrCr) {
                return response()->json([
                    'error' => 'Opening balance cannot be changed because current balance has transactions applied.'
                ], 422);
            }

            // =====================================================
            // ✅ CONDITION 2: payment ya ladger me koi entry hai?
            // =====================================================
            $hasPayment = DB::table('payment')
                ->where('companyId', $companyId)
                ->where('delete', false)
                ->where(function ($q) use ($id) {
                    $q->where('useraccountId', $id)
                    ->orWhere('accountId', $id)
                    ->orWhere('contraAccountId', $id);
                })
                ->exists();

            if ($hasPayment) {
                return response()->json([
                    'error' => 'Opening balance cannot be changed because payment entries exist for this account.'
                ], 422);
            }

            $hasLadger = DB::table('ladger')
                ->where('companyId', $companyId)
                ->where('delete', false)
                ->where('useraccountId', $id)
                ->exists();

            if ($hasLadger) {
                return response()->json([
                    'error' => 'Opening balance cannot be changed because ledger entries exist for this account.'
                ], 422);
            }

            // =====================================================
            // ✅ CONDITION 3: Sab clear hai — opening update karo
            //    currentBalance bhi naye opening se set karo
            //    account_opening_balance bhi update karo
            // =====================================================
            $data['openingBalance'] = $newOpeningBalance;
            $data['drORCr']         = $newDrCr;
            $data['currentBalance'] = $newOpeningBalance;
            $data['currentDrOrCr']  = $newDrCr;

            // account_opening_balance table update
            if ($companyyearId) {
                AccountOpeningBalance::updateOrCreate(
                    [
                        'companyId'     => $companyId,
                        'companyyearId' => $companyyearId,
                        'useraccountId' => $id,
                    ],
                    [
                        'openingBalance' => $newOpeningBalance,
                        'drORCr'         => $newDrCr,
                        'createdBy'     => $branchId,
                        'createdType'   => 'Branch',
                    ]
                );
            }

        } else {
            // ✅ Opening balance change nahi hua —
            //    in columns ko data me se hata do (unnecessary update avoid)
            unset($data['openingBalance']);
            unset($data['drORCr']);
            unset($data['currentBalance']);
            unset($data['currentDrOrCr']);
        }

        foreach (['panImage' => 'pan', 'aadharImage' => 'aadhar', 'lightBillImage' => 'light_bill', 'otherDocument' => 'other'] as $field => $prefix) {
            if ($request->hasFile($field)) {
                ImageUploader::delete($useraccount->$field); // purani file delete
                $data[$field] = ImageUploader::store($request->file($field), 'upload/account', $prefix);
            }
        }

        $useraccount->fill($data);
        $useraccount->save();

        return response()->json(['success' => 'Account updated successfully.']);
    }

    public function chcckState($id)
    {
        $companyId = Session::get('company_id');

        $company = Company::find($companyId);
        $useraccount = Useraccount::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$useraccount) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $companyStateId = $company->stateId ?? null;
        $partyStateId   = $useraccount->stateId ?? null;

        $sameState = false;
        if ($companyStateId !== null && $partyStateId !== null && $companyStateId == $partyStateId) {
            $sameState = true;
        }

        return response()->json([
            'data' => $useraccount,
            'companyStateId' => $companyStateId,
            'partyStateId'   => $partyStateId,
            'sameState'      => $sameState
        ]);
    }

    public function getGroupAccountList($id)
    {
        $companyId = Session::get('company_id');
        $groupId = $id;

        $rows = DB::table('useraccount')
            ->select('id', 'accountName','currentBalance','currentDrOrCr')
            ->where('companyId', $companyId)
            ->where('groupId', $groupId)
            ->where('createdType', 'Super Admin')
            ->where('status', 1)
            ->where('delete', false)
            ->get();

        return response()->json($rows);
    }

    public function getBankAccountList($type)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $query = DB::table('useraccount')
            ->select(
                'id',
                'accountName',
                'currentBalance',
                'currentDrOrCr'
            )
            ->where('companyId', $companyId)
            ->where('groupId', 1)
            ->where('status', 1)
            ->where('delete', false);

        if ($type == 'Branch') {
            $query->where('createdType', 'Branch')
            ->where('createdBy', $branchId);
        } else {
            $query->where('createdType', 'Super Admin');
        }

        $rows = $query->get();

        return response()->json($rows);
    }

    public function getCashAccountList($type)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $query = DB::table('useraccount')
            ->select(
                'id',
                'accountName',
                'currentBalance',
                'currentDrOrCr'
            )
            ->where('companyId', $companyId)
            ->where('groupId', 4)
            ->where('status', 1)
            ->where('delete', false);

        if ($type == 'Branch') {
            $query->where('createdType', 'Branch')
            ->where('createdBy', $branchId);
        } else {
            $query->where('createdType', 'Super Admin');
        }

        $rows = $query->get();

        return response()->json($rows);
    }

    public function getGroupAccountListBroker($id)
    {
        $companyId = Session::get('company_id');
        $groupId = $id;

        $rows = DB::table('useraccount')
            ->select('id', 'accountName','currentBalance','currentDrOrCr')
            ->where('companyId', $companyId)
            ->where('groupId', $groupId)
            ->where('status', 1)
            ->where('delete', false)
            ->get();

        return response()->json($rows);
    }

    public function getCustomerAccountList()
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $rows = Useraccount::whereIn('groupId', [31, 35])
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->where('status', 1)
            ->where('delete', false)
            ->orderBy('accountName')
            ->get(['id', 'accountName','mobileNo']);

        return response()->json($rows);
    }

    public function getSupplierAccountList()
    {
        $companyId = Session::get('company_id');

        $rows = Useraccount::whereIn('groupId', [30, 34])
            ->where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', false)
            ->orderBy('accountName')
            ->get(['id', 'accountName', 'currentBalance', 'currentDrOrCr']);

        return response()->json($rows);
    }

    public function getSalesAccountList(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $query = Useraccount::whereIn('groupId', [31, 35, 40, 41])
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->where('status', 1)
            ->where('delete', false);

        // B2C / B2B select hone par sirf usi type ke customer
        if (in_array($request->query('type'), ['B2C', 'B2B'])) {
            $query->where('type', $request->query('type'));
        }

        $rows = $query->orderBy('accountName')
            ->get(['id', 'accountName', 'currentBalance', 'currentDrOrCr']);

        return response()->json($rows);
    }

    public function getAccountList(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        $query = Useraccount::where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', false);

        // Stock Transfer me saare branches ka data aayega, baaki me sirf current branch ka
        if ($request->input('managePayment') !== 'Stock Transfer') {
            $query->where('branchId', $branchId);
        }

        $rows = $query->orderBy('accountName')
            ->get(['id', 'accountName', 'mobileNo', 'currentBalance', 'currentDrOrCr']);

        $data = $rows->map(function ($row) {
            return [
                'id'          => $row->id,
                'accountName' => $row->accountName,
                'mobileNo'    => $row->mobileNo,
                'balance'     => \App\Http\Controllers\Controller::indian($row->currentBalance),
                'drOrCr'      => $row->currentDrOrCr,
            ];
        });

        return response()->json($data);
    }

}
