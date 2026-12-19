<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Financescheme;
use App\Models\Useraccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FinanceSchemeController extends Controller
{
    public function index()
    {
        $companyId = Session::get('company_id');
        $useraccountList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [36, 37])
            ->orderBy('accountName')
            ->get();
            
        return view('mainbranch.finance_scheme', compact('useraccountList'));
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
        $base = DB::table('financescheme as fs')
            ->leftJoin('useraccount as ua', 'fs.useraccountId', '=', 'ua.id')
            ->select([
                'fs.id',
                'fs.schemeName',
                'fs.loanROI',
                'fs.processingCharge',
                'fs.stampDuty',
                'fs.doCharge',
                'fs.otherCharge',
                'fs.emiMonth',
                'fs.valueType',
                'fs.status',
                'fs.created',
                'ua.accountName',
            ])
            ->where('fs.companyId', $companyId)
            ->where('fs.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('fs.schemeName', 'like', "%{$search}%")
                ->orWhere('fs.loanROI', 'like', "%{$search}%")
                ->orWhere('fs.processingCharge', 'like', "%{$search}%")
                ->orWhere('fs.stampDuty', 'like', "%{$search}%")
                ->orWhere('st.doCharge', 'like', "%{$search}%")
                ->orWhere('st.otherCharge', 'like', "%{$search}%")
                ->orWhere('st.emiMonth', 'like', "%{$search}%")
                ->orWhere('st.valueType', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'fs.id', 1=>'fs.schemeName', 2=>'fs.loanROI', 3=>'fs.processingCharge', 4=>'fs.stampDuty', 5=>'fs.doCharge', 6=>'s.created', 7=>'s.status'];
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
                'schemeName' => $r->schemeName,
                'loanROI' => $r->loanROI,
                'processingCharge' => $r->processingCharge,
                'stampDuty' => $r->stampDuty,
                'doCharge' => $r->doCharge,
                'otherCharge' => $r->otherCharge,
                'emiMonth' => $r->emiMonth,
                'valueType' => $r->valueType,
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

    // store new scheme
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'useraccountId','schemeName','loanROI','processingCharge','stampDuty','doCharge','otherCharge','emiMonth','valueType'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Financescheme::create($data);

        return response()->json(['success' => 'Finance Scheme added successfully.']);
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
        $financescheme = Financescheme::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$financescheme) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $financescheme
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
        $financescheme = Financescheme::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$financescheme) return response()->json(['error' => 'Not found'], 404);


        $data = $request->only([
            'useraccountId','schemeName','loanROI','processingCharge','stampDuty','doCharge','otherCharge','emiMonth','valueType'
        ]);

        $financescheme->fill($data);
        $financescheme->status = $request->has('status') ? (int)$request->status : $financescheme->status;
        $financescheme->save();

        return response()->json(['success' => 'Finance Scheme updated successfully.']);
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
        $financescheme = Financescheme::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$financescheme) return response()->json(['error' => 'Not found'], 404);

        $financescheme->delete = true;
        $financescheme->save();

        return response()->json(['success' => 'Finances Scheme deleted successfully.']);
    }

    public function getFinanceSchemeData($id)
    {
       $financescheme = Financescheme::where('id', $id)
        ->first();

        return response()->json([
            'data' => $financescheme
        ]);
    }

    public function financeSchemeList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional useraccountId from query (e.g. /variant/list?useraccountId=5)
        $useraccountId = $request->input('financeLedgerId', null);

        $query = DB::table('financescheme')
            ->select('id', 'schemeName', 'useraccountId') // include useraccountId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if useraccountId provided and not empty, filter by it
        if (!is_null($useraccountId) && $useraccountId !== '') {
            $query->where('useraccountId', $useraccountId);
        }

        $rows = $query->orderBy('schemeName')->get();
        
        return response()->json($rows);
    }

    public function employeeFinanceSchemeList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional useraccountId from query (e.g. /variant/list?useraccountId=5)
        $useraccountId = $request->input('financeLedgerId', null);

        $query = DB::table('financescheme')
            ->select('id', 'schemeName', 'useraccountId') // include useraccountId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if useraccountId provided and not empty, filter by it
        if (!is_null($useraccountId) && $useraccountId !== '') {
            $query->where('useraccountId', $useraccountId);
        }

        $rows = $query->orderBy('schemeName')->get();
        
        return response()->json($rows);
    }
}
