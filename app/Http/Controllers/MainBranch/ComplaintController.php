<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Labourcode;
use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ComplaintController extends Controller
{
    public function index()
    {
        return view('mainbranch.complaint ');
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
        $base = DB::table('complaint as c')
            ->select([
                'c.id',
                'c.complaintName',
                'c.complaintCode',
                'c.status',
                DB::raw("DATE_FORMAT(c.created, '%d-%m-%Y') as created")
            ])
            ->where('c.companyId', $companyId)
            ->where('c.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('c.complaintCode', 'like', "%{$search}%")
                    ->orWhere('c.complaintName', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'c.id', 1=>'c.complaintName', 2=>'c.created', 3=>'c.status'];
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
                'complaintName' => $r->complaintName,
                'complaintCode' => $r->complaintCode,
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
            'complaintName' => 'required|string|max:255',
            'complaintCode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('complaint', 'complaintCode')
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', false);
                    }),
            ],
        ], [
            'complaintCode.unique' => 'Complaint code already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'complaintName','complaintCode'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Complaint::create($data);

        return response()->json(['success' => 'Complaint added successfully.']);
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
        $complaint = Complaint::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$complaint) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $complaint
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
        $complaint = Complaint::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$complaint) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'complaintName' => 'required|string|max:255',
            'complaintCode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('complaint', 'complaintCode')
                    ->ignore($id)
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', false);
                    }),
            ],
        ], [
            'complaintCode.unique' => 'Complaint code already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'complaintCode','complaintName'
        ]);

        $complaint->fill($data);
        $complaint->status = $request->has('status') ? (int)$request->status : $complaint->status;
        $complaint->save();

        return response()->json(['success' => 'Complaint updated successfully.']);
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
        $complaint = Complaint::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$complaint) return response()->json(['error' => 'Not found'], 404);

        $complaint->delete = true;
        $complaint->save();

        return response()->json(['success' => 'Complaint deleted successfully.']);
    }
}
