<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquirytype;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class EnquirytypeController extends Controller
{
    public function index()
    {
        // loads blade that contains datatable + modals
        return view('mainbranch.enquiry_type'); // keep your blade name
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
        $base = DB::table('enquirytype as e')
            ->select([
                'e.id',
                'e.type',
                'e.status',
                DB::raw("DATE_FORMAT(e.created, '%d-%m-%Y') as created")
            ])
            ->where('e.companyId', $companyId)
            ->where('e.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('e.type', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'e.id', 1=>'e.type', 2=>'e.created', 3=>'e.status'];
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
                'type' => $r->type,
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
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'type'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Enquirytype::create($data);

        return response()->json(['success' => 'Enquiry type added successfully.']);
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
        $enquiry = Enquirytype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$enquiry) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $enquiry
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
        $enquiry = Enquirytype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$enquiry) return response()->json(['error' => 'Not found'], 404);


        $data = $request->only([
            'type'
        ]);

        $enquiry->fill($data);
        $enquiry->status = $request->has('status') ? (int)$request->status : $enquiry->status;
        $enquiry->save();

        return response()->json(['success' => 'Enquiry type updated successfully.']);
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
        $enquiry = Enquirytype::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$enquiry) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Lead table me use ho raha hai ya nahi
        $isUsed = Lead::where('enquirytypeId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Enquiry Type is already used in lead. Cannot delete.'
            ], 400);
        }

        $enquiry->delete = true;
        $enquiry->save();

        return response()->json(['success' => 'Enquiry type deleted successfully.']);
    }

}