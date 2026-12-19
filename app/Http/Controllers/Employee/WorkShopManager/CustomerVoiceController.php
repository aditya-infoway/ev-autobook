<?php
namespace App\Http\Controllers\Employee\WorkShopManager;

use App\Http\Controllers\Controller;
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
        return view('employee.workshopmanager.customer_voice ');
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
        $columnsMap = [0=>'cv.id', 1=>'cv.customerVoice', 2=>'cv.created', 3=>'cv.status'];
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

    // store new labour code
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'customerVoice'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Customervoice::create($data);

        return response()->json(['success' => 'Customer voice added successfully.']);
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
        $customervoice = Customervoice::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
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

        $companyId = Session::get('company_id');
        $customervoice = Customervoice::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$customervoice) return response()->json(['error' => 'Not found'], 404);

        $data = $request->only([
            'customerVoice'
        ]);

        $customervoice->fill($data);
        $customervoice->status = $request->has('status') ? (int)$request->status : $customervoice->status;
        $customervoice->save();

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

        $companyId = Session::get('company_id');
        $customervoice = Customervoice::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$customervoice) return response()->json(['error' => 'Not found'], 404);

        $customervoice->delete = true;
        $customervoice->save();

        return response()->json(['success' => 'Customer voice deleted successfully.']);
    }
}
