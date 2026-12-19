<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Broker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BrokerController extends Controller
{
    public function index()
    {

        return view('mainbranch.broker'); 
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
        $base = DB::table('broker as b')
            ->select([
                'b.id',
                'b.brokerName',
                'b.mobileNo',
                'b.email',
                'b.city',
                'b.address',
                DB::raw("DATE_FORMAT(b.created, '%d-%m-%Y') as created")
            ])
            ->where('b.companyId', $companyId)
            ->where('b.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('b.brokerName', 'like', "%{$search}%")
                    ->orWhere('b.mobileNo', 'like', "%{$search}%")
                    ->orWhere('b.email', 'like', "%{$search}%")
                    ->orWhere('b.city', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'b.id', 1=>'b.brokerName', 2=>'b.created'];
        $orderBy = $columnsMap[$orderIndex] ?? 'b.id';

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
                'brokerName' => $r->brokerName,
                'mobileNo' => $r->mobileNo,
                'email' => $r->email,
                'city' => $r->city,
                'address' => $r->address,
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
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        // Validation
        $validated = $request->validate([
            'brokerName' => 'required',
            'email' => 'required|email|unique:broker,email',
            'mobileNo' => 'required|digits:10|unique:broker,mobileNo',
            'password' => 'required|min:6',
        ]);

        $data = [
            'companyId' => $companyId,
            'brokerName' => $validated['brokerName'],
            'email' => $validated['email'],
            'mobileNo' => $validated['mobileNo'],
            'city' => $request->city,
            'address' => $request->address,
            'password' => Hash::make($validated['password']),
        ];

        Broker::create($data);

        return response()->json(['success' => 'Broker added successfully.']);
    }

     // get single scheme for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $broker = Broker::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$broker) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $broker
        ]);
    }

    // update broker
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $broker = Broker::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$broker) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            // ignore current broker's own id during unique check
            'mobileNo' => 'required|unique:broker,mobileNo,' . $id,
            'email'    => 'required|email|unique:broker,email,' . $id,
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
            'brokerName','mobileNo','email','password','address','city'
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $broker->fill($data);
        $broker->save();

        return response()->json(['success' => 'Broker updated successfully.']);
    }


}