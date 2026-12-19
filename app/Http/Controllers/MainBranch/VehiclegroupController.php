<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Colour;
use App\Models\Vehiclegroup;
use App\Models\Vehicleitem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class VehiclegroupController extends Controller
{
    public function index()
    {
        return view('mainbranch.vehicle_group');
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
        $base = DB::table('vehiclegroup as g')
            ->select([
                'g.id',
                'g.groupName',
                'g.status',
                DB::raw("DATE_FORMAT(g.created, '%d-%m-%Y') as created")
            ])
            ->where('g.companyId', $companyId)
            ->where('g.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('g.groupName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'g.id', 1=>'g.groupName', 2=>'m.created', 3=>'m.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'c.id';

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
                'groupName' => $r->groupName,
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

    // store new variant
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        $addType = Session::get('app_mode');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'groupName',
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Vehiclegroup::create($data);

        return response()->json(['success' => 'Group saved  successfully.']);
    }

     // get single variant for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $vehiclegroup = Vehiclegroup::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$vehiclegroup) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $vehiclegroup
        ]);
    }

     // update vehiclegroup
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $vehiclegroup = Vehiclegroup::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$vehiclegroup) return response()->json(['error' => 'Not found'], 404);


        $data = $request->only([
            'groupName',
        ]);

        $vehiclegroup->fill($data);
        $vehiclegroup->status = $request->has('status') ? (int)$request->status : $vehiclegroup->status;
        $vehiclegroup->save();

        return response()->json(['success' => 'Group updated successfully.']);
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
        $vehiclegroup = Vehiclegroup::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$vehiclegroup) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Vehicle item table me use ho raha hai ya nahi
        $isUsed = Vehicleitem::where('vehiclegroupId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Group is already used in item. Cannot delete.'
            ], 400);
        }

        $vehiclegroup->delete = true;
        $vehiclegroup->save();

        return response()->json(['success' => 'Group deleted successfully.']);
    }

    public function groupList(Request $request)
    {
        $companyId = Session::get('company_id');

        $query = DB::table('vehiclegroup')
            ->select('id', 'groupName')
            ->where('companyId', $companyId)
            ->where('delete', false);

        $rows = $query->orderBy('groupName')->get();
        
        return response()->json($rows);
    }

    public function employeeColourList(Request $request)
    {
        $companyId = Session::get('company_id');

        $query = DB::table('vehiclegroup')
            ->select('id', 'groupName')
            ->where('companyId', $companyId)
            ->where('delete', false);

        $rows = $query->orderBy('groupName')->get();
        
        return response()->json($rows);
    }

}
