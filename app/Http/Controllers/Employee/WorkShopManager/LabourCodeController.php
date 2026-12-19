<?php

namespace App\Http\Controllers\Employee\WorkShopManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Labourcode;
use App\Models\Schemetype;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class LabourCodeController extends Controller
{
    public function index()
    {
        return view('employee.workshopmanager.labour_code');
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
        $base = DB::table('labourcode as lc')
            ->select([
                'lc.id',
                'lc.labourName',
                'lc.labourCode',
                'lc.hsnCode',
                'lc.labourRate',
                'lc.taxSlab',
                'lc.totalLabourCharge',
                'lc.taxableLabourCharge',
                'lc.labourTime',
                'lc.status',
                DB::raw("DATE_FORMAT(lc.created, '%d-%m-%Y') as created")
            ])
            ->where('lc.companyId', $companyId)
            ->where('lc.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('lc.labourName', 'like', "%{$search}%")
                    ->orWhere('lc.labourCode', 'like', "%{$search}%")
                    ->orWhere('lc.hsnCode', 'like', "%{$search}%")
                    ->orWhere('lc.labourRate', 'like', "%{$search}%")
                    ->orWhere('lc.taxSlab', 'like', "%{$search}%")
                    ->orWhere('lc.totalLabourCharge', 'like', "%{$search}%")
                    ->orWhere('lc.taxableLabourCharge', 'like', "%{$search}%")
                    ->orWhere('lc.labourTime', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'lc.id', 1=>'lc.labourName', 2=>'lc.created', 3=>'lc.status'];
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
                'labourName' => $r->labourName,
                'labourCode' => $r->labourCode,
                'hsnCode' => $r->hsnCode,
                'labourRate' => $r->labourRate,
                'taxSlab' => $r->taxSlab,
                'totalLabourCharge' => $r->totalLabourCharge,
                'taxableLabourCharge' => $r->taxableLabourCharge,
                'labourTime' => $r->labourTime,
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

    // store new labour code
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'labourName' => 'required|string|max:255',
            'labourCode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('labourcode', 'labourCode')
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', false);
                    }),
            ],
            'labourRate' => 'required|numeric|min:0',
        ], [
            'labourCode.unique' => 'Labour code already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'labourName','labourCode','hsnCode','labourRate','taxSlab','totalLabourCharge','taxableLabourCharge','labourTime'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Labourcode::create($data);

        return response()->json(['success' => 'Labour code added successfully.']);
    }

    // get single labour code for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $labourcode = Labourcode::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$labourcode) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $labourcode
        ]);
    }

     // update labour code
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $labourcode = Labourcode::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$labourcode) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'labourName' => 'required|string|max:255',
            'labourCode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('labourcode', 'labourCode')
                    ->ignore($id)
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', false);
                    }),
            ],
            'labourRate' => 'required|numeric|min:0',
        ], [
            'labourCode.unique' => 'Labour code already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'labourName','labourCode','hsnCode','labourRate','taxSlab','totalLabourCharge','taxableLabourCharge','labourTime'
        ]);

        $labourcode->fill($data);
        $labourcode->status = $request->has('status') ? (int)$request->status : $labourcode->status;
        $labourcode->save();

        return response()->json(['success' => 'Labour code updated successfully.']);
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
        $labourcode = Labourcode::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$labourcode) return response()->json(['error' => 'Not found'], 404);

        $labourcode->delete = true;
        $labourcode->save();

        return response()->json(['success' => 'Labour code deleted successfully.']);
    }

    public function labourCodeGet(Request $request)
    {
        $companyId = Session::get('company_id');

        $itemList = Labourcode::where('companyId', $companyId)
            ->where('delete', false)
            ->get();

        return response()->json($itemList);
    }
}
