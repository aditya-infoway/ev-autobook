<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\Useraccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class FinanceController extends Controller
{
    public function index()
    {
        $companyId = Session::get('company_id');
        $useraccountList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [36, 37])
            ->orderBy('accountName')
            ->get();

        return view('mainbranch.finance', compact('useraccountList')); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('finance as f')
            ->leftJoin('useraccount as ua', 'f.useraccountId', '=', 'ua.id')
            ->select([
                'f.id',
                'ua.accountName',
                'f.salesExecutiveName',
                'f.mobileNo',
                'f.email',
                'f.status',
                DB::raw("DATE_FORMAT(f.created, '%d-%m-%Y') as created")
            ])
            ->where('f.companyId', $companyId)
            ->where('f.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('f.salesExecutiveName', 'like', "%{$search}%")
                    ->orWhere('f.mobileNo', 'like', "%{$search}%")
                    ->orWhere('f.email', 'like', "%{$search}%")
                    ->orWhere('ua.accountName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'f.id', 1=>'f.salesExecutiveName', 2=>'f.created', 3=>'f.status'];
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
                'accountName' => $r->accountName,
                'salesExecutiveName' => $r->salesExecutiveName,
                'mobileNo' => $r->mobileNo,
                'email' => $r->email,
                'status' => $r->status ? 'Active' : 'Inactive',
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

    // store new finance
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        // Validation
        $validated = $request->validate([
            'email' => 'required|email|unique:finance,email',
            'mobileNo' => 'required|digits:10|unique:finance,mobileNo',
            'password' => 'required|min:6',
        ]);

        $data = [
            'companyId' => $companyId,
            'useraccountId' => $request->useraccountId,
            'salesExecutiveName' => $request->salesExecutiveName,
            'email' => $validated['email'],
            'mobileNo' => $validated['mobileNo'],
            'password' => Hash::make($validated['password']),
        ];

        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Finance::create($data);

        return response()->json(['success' => 'Finance added successfully.']);
    }

     // get single finance for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $finance = Finance::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$finance) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $finance
        ]);
    }

     // update finance
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $finance = Finance::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$finance) return response()->json(['error' => 'Not found'], 404);

         $validator = Validator::make($request->all(), [
            // ignore current broker's own id during unique check
            'mobileNo' => 'required|unique:finance,mobileNo,' . $id,
            'email'    => 'required|email|unique:finance,email,' . $id,
        ], [
            'mobileNo.required' => 'Mobile number is required.',
            'mobileNo.unique'   => 'This mobile number is already registered.',
            'email.required'    => 'Email is required.',
            'email.email'       => 'Please enter a valid email address.',
            'email.unique'      => 'This email is already registered.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'useraccountId', 'salesExecutiveName','mobileNo','email','password'
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $finance->fill($data);
        $finance->status = $request->has('status') ? (int)$request->status : $finance->status;
        $finance->save();

        return response()->json(['success' => 'Finance updated successfully.']);
    }

    // soft delete
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $finance = Finance::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$finance) return response()->json(['error' => 'Not found'], 404);

        $finance->delete = true;
        $finance->save();

        return response()->json(['success' => 'Finance deleted successfully.']);
    }

    public function financeList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional useraccountId from query (e.g. /variant/list?useraccountId=5)
        $useraccountId = $request->input('financeLedgerId', null);

        $query = DB::table('finance')
            ->select('id', 'salesExecutiveName', 'useraccountId') // include useraccountId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if useraccountId provided and not empty, filter by it
        if (!is_null($useraccountId) && $useraccountId !== '') {
            $query->where('useraccountId', $useraccountId);
        }

        $rows = $query->orderBy('salesExecutiveName')->get();
        
        return response()->json($rows);
    }

    public function employeeFinanceList(Request $request)
    {
       $companyId = Session::get('company_id');

        // optional useraccountId from query (e.g. /variant/list?useraccountId=5)
        $useraccountId = $request->input('financeLedgerId', null);

        $query = DB::table('finance')
            ->select('id', 'salesExecutiveName', 'useraccountId') // include useraccountId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if useraccountId provided and not empty, filter by it
        if (!is_null($useraccountId) && $useraccountId !== '') {
            $query->where('useraccountId', $useraccountId);
        }

        $rows = $query->orderBy('salesExecutiveName')->get();
        
        return response()->json($rows);
    }

}
