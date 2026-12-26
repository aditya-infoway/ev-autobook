<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Labourcode;
use App\Models\Complaint;
use App\Models\Customervoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CustomerVoiceController extends Controller
{
    public function index()
    {
        return view('pages.customer_voice');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('customervoice as cv')
            ->select([
                'cv.id',
                'cv.customerVoice',
                'cv.status',
                DB::raw("DATE_FORMAT(cv.created, '%d-%m-%Y') as created")
            ])
            ->where('cv.companyId', $companyId)
            ->where('cv.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('cv.customerVoice', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'cv.id', 2=>'cv.customerVoice', 3=>'cv.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'cv.id';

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
                'customerVoice' => $r->customerVoice,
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

    // store new customer voice
    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $this->validateData($request);

        $data = $request->only([
            'customerVoice'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        DB::transaction(function () use ($data, $request) {
            $customervoice = Customervoice::create($data);
            $this->saveCheckpoints($customervoice, $request->input('checkpoints', []));
        });

        return response()->json(['success' => 'Customer voice added successfully.']);
    }

    // get single customer voice (edit + view)
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $customervoice = Customervoice::with('checkpoints')->where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$customervoice) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $customervoice
        ]);
    }

     // update customer voice code
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $customervoice = Customervoice::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$customervoice) return response()->json(['error' => 'Not found'], 404);

        $this->validateData($request);

        $data = $request->only([
            'customerVoice'
        ]);

        DB::transaction(function () use ($customervoice, $data, $request) {
            $customervoice->fill($data);
            $customervoice->status = $request->has('status') ? (int)$request->status : $customervoice->status;
            $customervoice->save();

            // purane checkpoint hata ke naye save
            $customervoice->checkpoints()->delete();
            $this->saveCheckpoints($customervoice, $request->input('checkpoints', []));
        });

        return response()->json(['success' => 'Customer voice updated successfully.']);
    }

    // soft delete
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $customervoice = Customervoice::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$customervoice) return response()->json(['error' => 'Not found'], 404);

        $customervoice->delete = true;
        $customervoice->save();

        return response()->json(['success' => 'Customer voice deleted successfully.']);
    }

    private function validateData(Request $request)
    {
        $request->validate([
            'customerVoice' => 'required|string|max:255',
            'checkpoints'   => 'required|array',
            'checkpoints.0' => 'required|string|max:255',
            'checkpoints.*' => 'nullable|string|max:255',
        ], [
            'checkpoints.required'   => 'Please enter check point type',
            'checkpoints.0.required' => 'Please enter check point type',
        ]);
    }

    private function saveCheckpoints(Customervoice $customervoice, $checkpoints)
    {
        foreach ((array) $checkpoints as $type) {
            $type = trim((string) $type);
            if ($type === '') continue; // khali row skip

            $customervoice->checkpoints()->create(['checkPointType' => $type]);
        }
    }
}