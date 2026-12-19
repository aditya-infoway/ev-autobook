<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use App\Models\Profession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class ProfessionController extends Controller
{
    public function index()
    {
        return view('mainbranch.profession');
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
        $base = DB::table('profession as p')
            ->select([
                'p.id',
                'p.professionName',
                'p.status',
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y') as created")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('p.professionName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'p.id', 1=>'p.professionName', 2=>'p.created', 3=>'p.status'];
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
                'professionName' => $r->professionName,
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
            'professionName'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Profession::create($data);

        return response()->json(['success' => 'Profession added successfully.']);
    }

     // get single profession for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $profession = Profession::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$profession) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $profession
        ]);
    }

     // update colour
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $profession = Profession::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$profession) return response()->json(['error' => 'Not found'], 404);

        $data = $request->only([
            'professionName'
        ]);

        $profession->fill($data);
        $profession->status = $request->has('status') ? (int)$request->status : $profession->status;
        $profession->save();

        return response()->json(['success' => 'Profession updated successfully.']);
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
        $profession = Profession::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$profession) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Lead table me use ho raha hai ya nahi
        $isUsed = Lead::where('professionId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Profession is already used in lead. Cannot delete.'
            ], 400);
        }

        $profession->delete = true;
        $profession->save();

        return response()->json(['success' => 'Profession deleted successfully.']);
    }

}
