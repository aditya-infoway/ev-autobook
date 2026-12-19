<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sparepartbrand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SparepartbrandController extends Controller
{
    public function index()
    {
        return view('mainbranch.spare_part_brand');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('sparepartbrand as b')
            ->select([
                'b.id',
                'b.brandName',
                'b.status',
                DB::raw("DATE_FORMAT(b.created, '%d-%m-%Y') as created")
            ])
            ->where('b.companyId', $companyId)
            ->where('b.delete', false);

        $total = (int) (clone $base)->count();

        if ($search !== '') {
            $base->where('b.brandName', 'like', "%{$search}%");
        }

        $filtered = (int) (clone $base)->count();

        // columns => 0:#, 1:action, 2:brandName, 3:created, 4:status
        $orderIndex = $request->input('order.0.column', null);
        $orderDir   = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0 => 'b.id', 2 => 'b.brandName', 3 => 'b.created', 4 => 'b.status'];
        $orderBy    = $columnsMap[$orderIndex] ?? 'b.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                     ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            return [
                'id'           => $r->id,
                'encrypted_id' => Crypt::encryptString((string) $r->id),
                'brandName'    => $r->brandName,
                'status'       => $r->status ? 'Active' : 'Inactive',
                'created'      => $r->created,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'brandName' => [
                'required', 'string', 'min:2', 'max:150',
                Rule::unique('sparepartbrand', 'brandName')
                    ->where('companyId', $companyId)
                    ->where('delete', false),
            ],
        ], [
            'brandName.unique' => 'This brand already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['brandName']);
        $data['companyId'] = $companyId;
        $data['status']    = $request->has('status') ? (int) $request->status : 1;

        Sparepartbrand::create($data);

        return response()->json(['success' => 'Brand saved successfully.']);
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $brand = Sparepartbrand::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$brand) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id'   => $encryptedId,
            'data' => $brand
        ]);
    }

    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $brand = Sparepartbrand::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$brand) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'brandName' => [
                'required', 'string', 'min:2', 'max:150',
                Rule::unique('sparepartbrand', 'brandName')
                    ->where('companyId', $companyId)
                    ->where('delete', false)
                    ->ignore($brand->id),
            ],
        ], [
            'brandName.unique' => 'This brand already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $brand->fill($request->only(['brandName']));
        $brand->status = $request->has('status') ? (int) $request->status : $brand->status;
        $brand->save();

        return response()->json(['success' => 'Brand updated successfully.']);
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
        $brand = Sparepartbrand::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$brand) return response()->json(['error' => 'Not found'], 404);

        $brand->delete = true;
        $brand->save();

        return response()->json(['success' => 'Brand deleted successfully.']);
    }

    // list for dropdowns
    public function brandList(Request $request)
    {
        $companyId = Session::get('company_id');

        $rows = DB::table('sparepartbrand')
            ->select('id', 'brandName')
            ->where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', false)
            ->orderBy('brandName')
            ->get();

        return response()->json($rows);
    }
}