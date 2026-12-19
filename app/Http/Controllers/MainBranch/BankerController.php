<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class BankerController extends Controller
{
    public function index()
    {
        return view('mainbranch.banker');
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
        $base = DB::table('banker as b')
            ->select([
                'b.id',
                'b.bankerName',
                'b.status',
                DB::raw("DATE_FORMAT(b.created, '%d-%m-%Y') as created")
            ])
            ->where('b.companyId', $companyId)
            ->where('b.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('b.bankerName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'b.id', 1=>'b.bankerName', 2=>'b.created', 3=>'b.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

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
                'bankerName' => $r->bankerName,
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

    // store new profession
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'bankerName'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Banker::create($data);

        return response()->json(['success' => 'Banker added successfully.']);
    }

     // get single enquiry status for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $banker = Banker::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$banker) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $banker
        ]);
    }

     // update enquiry status
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $banker = Banker::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$banker) return response()->json(['error' => 'Not found'], 404);


        $data = $request->only([
            'bankerName'
        ]);

        $banker->fill($data);
        $banker->status = $request->has('status') ? (int)$request->status : $banker->status;
        $banker->save();

        return response()->json(['success' => 'Banker updated successfully.']);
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
        $banker = Banker::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$banker) return response()->json(['error' => 'Not found'], 404);

        $banker->delete = true;
        $banker->save();

        return response()->json(['success' => 'Banker deleted successfully.']);
    }

}
