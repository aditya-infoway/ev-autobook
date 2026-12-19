<?php

namespace App\Http\Controllers\Employee\WorkShopManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Labourcode;
use App\Models\Parts;
use App\Models\Schemetype;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class PartsCodeController extends Controller
{
    public function index()
    {
        return view('employee.workshopmanager.parts');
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
        $base = DB::table('parts as p')
            ->select([
                'p.id',
                'p.partName',
                'p.partCode',
                'p.shortName',
                'p.hsnCode',
                'p.taxSlab',
                'p.listofGroup',
                'p.unit',
                'p.purchesePrice',
                'p.salesPrice',
                'p.openingStock',
                'p.status',
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y') as created")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('p.partName', 'like', "%{$search}%")
                    ->orWhere('p.partCode', 'like', "%{$search}%")
                    ->orWhere('p.shortName', 'like', "%{$search}%")
                    ->orWhere('p.hsnCode', 'like', "%{$search}%")
                    ->orWhere('p.taxSlab', 'like', "%{$search}%")
                    ->orWhere('p.listofGroup', 'like', "%{$search}%")
                    ->orWhere('p.unit', 'like', "%{$search}%")
                    ->orWhere('p.purchesePrice', 'like', "%{$search}%")
                    ->orWhere('p.salesPrice', 'like', "%{$search}%")
                    ->orWhere('p.openingStock', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'p.id', 1=>'p.partName', 2=>'p.created', 3=>'p.status'];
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
                'partName' => $r->partName,
                'partCode' => $r->partCode,
                'shortName' => $r->shortName,
                'hsnCode' => $r->hsnCode,
                'taxSlab' => $r->taxSlab,
                'listofGroup' => $r->listofGroup,
                'unit' => $r->unit,
                'purchesePrice' => $r->purchesePrice,
                'salesPrice' => $r->salesPrice,
                'openingStock' => $r->openingStock,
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

    // store new parts code
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'partName' => 'required|string|max:255',
            'partCode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('parts', 'partCode')
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', false);
                    }),
            ],
            'salesPrice' => 'required|numeric|min:0',
            'purchesePrice' => 'required|numeric|min:0',
        ], [
            'partCode.unique' => 'part code already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'partName','partCode','shortName','hsnCode','taxSlab','listofGroup','unit','purchesePrice','salesPrice','openingStock'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Parts::create($data);

        return response()->json(['success' => 'Parts added successfully.']);
    }

    // get single parts for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $parts = Parts::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$parts) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $parts
        ]);
    }

     // update parts
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $parts = Parts::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$parts) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'partName' => 'required|string|max:255',
            'partCode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('parts', 'partCode')
                    ->ignore($id)
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', false);
                    }),
            ],
            'purchesePrice' => 'required|numeric|min:0',
            'salesPrice' => 'required|numeric|min:0',
        ], [
            'partCode.unique' => 'Part code already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'partName','partCode','shortName','hsnCode','taxSlab','listofGroup','unit','purchesePrice','salesPrice'
        ]);

        $parts->fill($data);
        $parts->status = $request->has('status') ? (int)$request->status : $parts->status;
        $parts->save();

        return response()->json(['success' => 'Parts updated successfully.']);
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
        $parts = Parts::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$parts) return response()->json(['error' => 'Not found'], 404);

        $parts->delete = true;
        $parts->save();

        return response()->json(['success' => 'Parts deleted successfully.']);
    }

    public function partsGet(Request $request)
    {
        $companyId = Session::get('company_id');

        $itemList = Parts::where('companyId', $companyId)
            ->where('delete', false)
            ->get();

        return response()->json($itemList);
    }
}
