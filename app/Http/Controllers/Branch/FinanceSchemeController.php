<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Financescheme;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FinanceSchemeController extends Controller
{
    public function index()
    {
        return view('branch.finance_scheme');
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
        $base = DB::table('financescheme as fs')
            ->select([
                'fs.id',
                'fs.schemeName',
                'fs.loanROI',
                'fs.processingCharge',
                'fs.stampDuty',
                'fs.doCharge',
                'fs.otherCharge',
                'fs.emiMonth',
                'fs.status',
                'fs.created',
            ])
            ->where('fs.companyId', $companyId)
            ->where('fs.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('fs.schemeName', 'like', "%{$search}%")
                ->orWhere('fs.loanROI', 'like', "%{$search}%")
                ->orWhere('fs.processingCharge', 'like', "%{$search}%")
                ->orWhere('fs.stampDuty', 'like', "%{$search}%")
                ->orWhere('st.doCharge', 'like', "%{$search}%")
                ->orWhere('st.otherCharge', 'like', "%{$search}%")
                ->orWhere('st.emiMonth', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'fs.id', 1=>'fs.schemeName', 2=>'fs.loanROI', 3=>'fs.processingCharge', 4=>'fs.stampDuty', 5=>'fs.doCharge', 6=>'s.created', 7=>'s.status'];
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
                'schemeName' => $r->schemeName,
                'loanROI' => $r->loanROI,
                'processingCharge' => $r->processingCharge,
                'stampDuty' => $r->stampDuty,
                'doCharge' => $r->doCharge,
                'otherCharge' => $r->otherCharge,
                'emiMonth' => $r->emiMonth,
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

    public function getFinanceSchemeData($id)
    {
       $financescheme = Financescheme::where('id', $id)
        ->first();

        return response()->json([
            'data' => $financescheme
        ]);
    }

    public function financeSchemeList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional useraccountId from query (e.g. /variant/list?useraccountId=5)
        $useraccountId = $request->input('financeLedgerId', null);

        $query = DB::table('financescheme')
            ->select('id', 'schemeName', 'useraccountId') // include useraccountId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if useraccountId provided and not empty, filter by it
        if (!is_null($useraccountId) && $useraccountId !== '') {
            $query->where('useraccountId', $useraccountId);
        }

        $rows = $query->orderBy('schemeName')->get();
        
        return response()->json($rows);
    }
}
