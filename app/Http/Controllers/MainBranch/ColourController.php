<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Colour;
use App\Models\Lead;
use App\Models\Vehicleitem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class ColourController extends Controller
{
    public function index()
    {
        return view('mainbranch.colour');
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
        $base = DB::table('colour as c')
            ->leftJoin('variant as v', function($join) use ($companyId) {
                $join->on('c.variantId', '=', 'v.id')
                    ->where('v.companyId', '=', $companyId);
            })
            ->leftJoin('models as m', function($join) use ($companyId) {
                $join->on('v.modelsId', '=', 'm.id')
                    ->where('m.companyId', '=', $companyId);
            })
            ->select([
                'c.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.colourPicker',
                'c.status',
                DB::raw("DATE_FORMAT(c.created, '%d-%m-%Y') as created")
            ])
            ->where('c.companyId', $companyId)
            ->where('c.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('c.colourName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'c.id', 1=>'v.variantName', 2=>'c.colourName', 3=>'c.colourPicker', 4=>'m.created', 5=>'m.status'];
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
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'colourPicker' => $r->colourPicker,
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
            'modelsId','variantId','colourName','colourPicker'
        ]);

        $data['companyId'] = $companyId;
        $data['addType'] = $addType;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Colour::create($data);

        return response()->json(['success' => 'Colour saved  successfully.']);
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
        $colour = Colour::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$colour) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $colour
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
        $colour = Colour::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$colour) return response()->json(['error' => 'Not found'], 404);


        $data = $request->only([
            'modelsId','variantId','colourName','colourPicker'
        ]);

        $colour->fill($data);
        $colour->status = $request->has('status') ? (int)$request->status : $colour->status;
        $colour->save();

        return response()->json(['success' => 'Colour updated successfully.']);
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
        $colour = Colour::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$colour) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Vehicle item table me use ho raha hai ya nahi
        $isUsed = Vehicleitem::where('colourId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Colour is already used in item. Cannot delete.'
            ], 400);
        }

        // CHECK: Lead table me use ho raha hai ya nahi
        $isUsed = Lead::where('colourId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Colour is already used in item. Cannot delete.'
            ], 400);
        }

        $colour->delete = true;
        $colour->save();

        return response()->json(['success' => 'Colour deleted successfully.']);
    }

    public function colourList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional variantId from query (e.g. /variant/list?variantId=5)
        $variantId = $request->input('variantId', null);

        $query = DB::table('colour')
            ->select('id', 'colourName', 'variantId') // include variantId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if variantId provided and not empty, filter by it
        if (!is_null($variantId) && $variantId !== '') {
            $query->where('variantId', $variantId);
        }

        $rows = $query->orderBy('colourName')->get();
        
        return response()->json($rows);
    }

    public function employeeColourList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional variantId from query (e.g. /variant/list?variantId=5)
        $variantId = $request->input('variantId', null);

        $query = DB::table('colour')
            ->select('id', 'colourName', 'variantId') // include variantId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if variantId provided and not empty, filter by it
        if (!is_null($variantId) && $variantId !== '') {
            $query->where('variantId', $variantId);
        }

        $rows = $query->orderBy('colourName')->get();
        
        return response()->json($rows);
    }

}
