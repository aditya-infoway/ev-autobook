<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parttype;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ParttypeController extends Controller
{
    public function index()
    {
        return view('mainbranch.part_type');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('parttype as p')
            ->select([
                'p.id',
                'p.partTypeName',
                'p.status',
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y') as created")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.delete', false);

        $total = (int) (clone $base)->count();

        if ($search !== '') {
            $base->where('p.partTypeName', 'like', "%{$search}%");
        }

        $filtered = (int) (clone $base)->count();

        // ordering: columns => 0:#, 1:action, 2:partTypeName, 3:created, 4:status
        $orderIndex = $request->input('order.0.column', null);
        $orderDir   = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0 => 'p.id', 2 => 'p.partTypeName', 3 => 'p.created', 4 => 'p.status'];
        $orderBy    = $columnsMap[$orderIndex] ?? 'p.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                     ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            return [
                'id'           => $r->id,
                'encrypted_id' => Crypt::encryptString((string) $r->id),
                'partTypeName' => $r->partTypeName,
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

    // store new part type
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'partTypeName' => [
                'required', 'string', 'min:2', 'max:150',
                Rule::unique('parttype', 'partTypeName')
                    ->where('companyId', $companyId)
                    ->where('delete', false),
            ],
        ], [
            'partTypeName.unique' => 'This part type already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['partTypeName']);
        $data['companyId'] = $companyId;
        $data['status']    = $request->has('status') ? (int) $request->status : 1;

        Parttype::create($data);

        return response()->json(['success' => 'Part type saved successfully.']);
    }

    // get single part type for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $parttype = Parttype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$parttype) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id'   => $encryptedId,
            'data' => $parttype
        ]);
    }

    // update part type
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $parttype = Parttype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$parttype) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'partTypeName' => [
                'required', 'string', 'min:2', 'max:150',
                Rule::unique('parttype', 'partTypeName')
                    ->where('companyId', $companyId)
                    ->where('delete', false)
                    ->ignore($parttype->id),
            ],
        ], [
            'partTypeName.unique' => 'This part type already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $parttype->fill($request->only(['partTypeName']));
        $parttype->status = $request->has('status') ? (int) $request->status : $parttype->status;
        $parttype->save();

        return response()->json(['success' => 'Part type updated successfully.']);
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
        $parttype = Parttype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$parttype) return response()->json(['error' => 'Not found'], 404);

        $parttype->delete = true;
        $parttype->save();

        return response()->json(['success' => 'Part type deleted successfully.']);
    }

    // list for dropdowns
    public function partTypeList(Request $request)
    {
        $companyId = Session::get('company_id');

        $rows = DB::table('parttype')
            ->select('id', 'partTypeName')
            ->where('companyId', $companyId)
            ->where('status', 1)
            ->where('delete', false)
            ->orderBy('partTypeName')
            ->get();

        return response()->json($rows);
    }
}