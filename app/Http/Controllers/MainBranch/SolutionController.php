<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Solution;
use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class SolutionController extends Controller
{
    public function index()
    {
        $companyId = Session::get('company_id');

        $complaintList = Complaint::where('delete', 0)
                            ->where('companyId', $companyId)
                            ->get();

        return view('mainbranch.solution', compact('complaintList'));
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
        $base = DB::table('solution as s')
            ->leftJoin('complaint as c', 's.complaintId', '=', 'c.id')
            ->select([
                's.id',
                's.solutionName',
                's.solutionDescription',
                's.status',
                'c.complaintName',
                DB::raw("DATE_FORMAT(s.created, '%d-%m-%Y') as created")
            ])
            ->where('s.companyId', $companyId)
            ->where('s.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('s.solutionName', 'like', "%{$search}%")
                    ->orWhere('s.solutionDescription', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'s.id', 1=>'s.solutionName', 2=>'s.created', 3=>'s.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 's.id';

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
                'solutionName' => $r->solutionName,
                'solutionDescription' => $r->solutionDescription,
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

        $data = $request->only([
            'complaintId','solutionName','solutionDescription'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Solution::create($data);

        return response()->json(['success' => 'Solution added successfully.']);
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
        $solution = Solution::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$solution) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $solution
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
        $solution = Solution::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$solution) return response()->json(['error' => 'Not found'], 404);

        $data = $request->only([
            'complaintId','solutionName','solutionDescription'
        ]);

        $solution->fill($data);
        $solution->status = $request->has('status') ? (int)$request->status : $solution->status;
        $solution->save();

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
        $solution = Solution::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$solution) return response()->json(['error' => 'Not found'], 404);

        $solution->delete = true;
        $solution->save();

        return response()->json(['success' => 'Solution deleted successfully.']);
    }

    public function solutionList(Request $request)
    {
        $companyId = Session::get('company_id');

        $complaintId = $request->input('complaintId', null);

        $query = DB::table('solution')
            ->select('id', 'solutionName', 'complaintId') // include complaintId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if complaintId provided and not empty, filter by it
        if (!is_null($complaintId) && $complaintId !== '') {
            $query->where('complaintId', $complaintId);
        }

        $rows = $query->orderBy('solutionName')->get();
        
        return response()->json($rows);
    }
}
