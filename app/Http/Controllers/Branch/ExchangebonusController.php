<?php

namespace App\Http\Controllers\Branch;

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
        return view('branch.exchange_bonus');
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

}