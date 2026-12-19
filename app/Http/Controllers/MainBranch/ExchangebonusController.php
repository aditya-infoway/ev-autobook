<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exchangebonus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ExchangebonusController extends Controller
{
    public function index()
    {
        return view('mainbranch.exchange_bonus');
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
        $base = DB::table('exchangebonus as eb')
            ->leftJoin('models as m', 'eb.modelsId', '=', 'm.id')
            ->select([
                'eb.id',
                'm.modelName',
                'eb.exchangeBonusAmount',
                'eb.companyShare',
                'eb.dealerShare',
                DB::raw("DATE_FORMAT(eb.fromDate, '%d-%m-%Y') as fromDate"),
                DB::raw("DATE_FORMAT(eb.toDate, '%d-%m-%Y') as toDate"),
                DB::raw("DATE_FORMAT(eb.created, '%d-%m-%Y') as created")
            ])
            ->where('eb.companyId', $companyId)
            ->where('eb.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('eb.exchangeBonusAmount', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('eb.companyShare', 'like', "%{$search}%")
                ->orWhere('eb.dealerShare', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'eb.id', 1=>'m.modelName', 2=>'eb.exchangeBonusAmount', 3=>'eb.companyShare', 4=>'eb.created', 5=>'eb.dealerShare'];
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
                'modelName' => $r->modelName,
                'exchangeBonusAmount' => $r->exchangeBonusAmount,
                'dealerShare' => $r->dealerShare ?? '',
                'companyShare' => $r->companyShare ?? '',
                'fromDate' => $r->fromDate ?? '',
                'toDate' => $r->toDate ?? '',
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

    // store new scheme
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'modelsId','exchangeBonusAmount','companyShare','dealerShare','fromDate','toDate'
        ]);

         // Convert dates to MySQL format
        if(!empty($data['fromDate'])){
            $data['fromDate'] = Carbon::createFromFormat('d-m-Y', $data['fromDate'])->format('Y-m-d');
        }

        if(!empty($data['toDate'])){
            $data['toDate'] = Carbon::createFromFormat('d-m-Y', $data['toDate'])->format('Y-m-d');
        }

        $data['companyId'] = $companyId;

        Exchangebonus::create($data);

        return response()->json(['success' => 'Exchange Bonus added successfully.']);
    }

    // get single Exchange bonus for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $exchangebonus = Exchangebonus::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$exchangebonus) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $exchangebonus
        ]);
    }

     // update exchange-bonus
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $exchangebonus = Exchangebonus::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$exchangebonus) return response()->json(['error' => 'Not found'], 404);

        $data = $request->only([
            'modelsId','exchangeBonusAmount', 'companyShare', 'dealerShare','fromDate','toDate'
        ]);

        if(!empty($data['fromDate'])){
            $data['fromDate'] = Carbon::parse($data['fromDate'])->format('Y-m-d');
        }

        if(!empty($data['toDate'])){
            $data['toDate'] = Carbon::parse($data['toDate'])->format('Y-m-d');
        }

        $exchangebonus->fill($data);
        $exchangebonus->save();

        return response()->json(['success' => 'Exchange Bonus updated successfully.']);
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
        $exchangebonus = Exchangebonus::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$exchangebonus) return response()->json(['error' => 'Not found'], 404);

        $exchangebonus->delete = true;
        $exchangebonus->save();

        return response()->json(['success' => 'Exchange Bonus deleted successfully.']);
    }

    public function exchangeBonusCheck(Request $request)
    {
        $companyId   = Session::get('company_id');
        $currentDate = date('Y-m-d');

        $modelsId = $request->modelsId;

        $exchangebonus = DB::table('exchangebonus')
            ->where('companyId', $companyId)
            ->where('modelsId', $modelsId)              // ✅ model match
            ->where('delete', 0)
            ->whereDate('fromDate', '<=', $currentDate)
            ->whereDate('toDate', '>=', $currentDate)
            ->first();

        // ✅ if scheme + exchange bonus exists
        if ($exchangebonus && !empty($exchangebonus->exchangeBonusAmount)) {
            $exchangeBonusAmount = $exchangebonus->exchangeBonusAmount;
            $companyShare = $exchangebonus->companyShare;
            $dealerShare = $exchangebonus->dealerShare;
        } else {
            $exchangeBonusAmount = 0;
            $companyShare = 0;
            $dealerShare = 0;
        }

        return response()->json([
            'exchangeBonusAmount' => $exchangeBonusAmount,
            'companyShare' => $companyShare,
            'dealerShare' => $dealerShare,
        ]);
    }

    public function employeeExchangeBonusCheck(Request $request)
    {
        $companyId   = Session::get('company_id');
        $currentDate = date('Y-m-d');

        $modelsId = $request->modelsId;

        $exchangebonus = DB::table('exchangebonus')
            ->where('companyId', $companyId)
            ->where('modelsId', $modelsId)
            ->where('delete', 0)
            ->whereDate('fromDate', '<=', $currentDate)
            ->whereDate('toDate', '>=', $currentDate)
            ->first();

        // if scheme + exchange bonus exists
        if ($exchangebonus && !empty($exchangebonus->exchangeBonusAmount)) {
            $exchangeBonusAmount = $exchangebonus->exchangeBonusAmount;
            $companyShare = $exchangebonus->companyShare;
            $dealerShare = $exchangebonus->dealerShare;
        } else {
            $exchangeBonusAmount = 0;
            $companyShare = 0;
            $dealerShare = 0;
        }

        return response()->json([
            'exchangeBonusAmount' => $exchangeBonusAmount,
            'companyShare' => $companyShare,
            'dealerShare' => $dealerShare,
        ]);
    }


}