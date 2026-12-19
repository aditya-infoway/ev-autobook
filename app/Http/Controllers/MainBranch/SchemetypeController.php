<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Schemetype;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SchemetypeController extends Controller
{
    public function index()
    {
        return view('mainbranch.scheme_type');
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
        $base = DB::table('schemetype as st')
            ->select([
                'st.id',
                'st.schemeTypeName',
                'st.status',
                DB::raw("DATE_FORMAT(st.created, '%d-%m-%Y') as created")
            ])
            ->where('st.companyId', $companyId)
            ->where('st.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('st.schemeTypeName', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'st.id', 1=>'st.schemeTypeName', 2=>'st.created', 3=>'st.status'];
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
                'schemeTypeName' => $r->schemeTypeName,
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
            'schemeTypeName'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Schemetype::create($data);

        return response()->json(['success' => 'Scheme type added successfully.']);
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
        $schemetype = Schemetype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$schemetype) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $schemetype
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
        $schemetype = Schemetype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$schemetype) return response()->json(['error' => 'Not found'], 404);

        $data = $request->only([
            'schemeTypeName'
        ]);

        if(!empty($data['fromDate'])){
            $data['fromDate'] = Carbon::parse($data['fromDate'])->format('Y-m-d');
        }

        if(!empty($data['toDate'])){
            $data['toDate'] = Carbon::parse($data['toDate'])->format('Y-m-d');
        }

        $schemetype->fill($data);
        $schemetype->status = $request->has('status') ? (int)$request->status : $schemetype->status;
        $schemetype->save();

        return response()->json(['success' => 'Scheme tpye updated successfully.']);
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
        $schemetype = Schemetype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$schemetype) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Scheme table me use ho raha hai ya nahi
        $isUsed = Scheme::where('schemetypeId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Scheme Type is already used in scheme. Cannot delete.'
            ], 400);
        }

        $schemetype->delete = true;
        $schemetype->save();

        return response()->json(['success' => 'Scheme type deleted successfully.']);
    }
}
