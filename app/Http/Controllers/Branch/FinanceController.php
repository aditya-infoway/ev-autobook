<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\Useraccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class FinanceController extends Controller
{
    public function index()
    {
        return view('branch.finance');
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
        $base = DB::table('finance as f')
            ->leftJoin('useraccount as ua', 'f.useraccountId', '=', 'ua.id')
            ->select([
                'f.id',
                'ua.accountName',
                'f.salesExecutiveName',
                'f.mobileNo',
                'f.email',
                'f.status',
                DB::raw("DATE_FORMAT(f.created, '%d-%m-%Y') as created")
            ])
            ->where('f.companyId', $companyId)
            ->where('f.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('f.salesExecutiveName', 'like', "%{$search}%")
                    ->orWhere('f.mobileNo', 'like', "%{$search}%")
                    ->orWhere('f.email', 'like', "%{$search}%")
                    ->orWhere('ua.accountName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'f.id', 1=>'f.salesExecutiveName', 2=>'f.created', 3=>'f.status'];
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
                'accountName' => $r->accountName,
                'salesExecutiveName' => $r->salesExecutiveName,
                'mobileNo' => $r->mobileNo,
                'email' => $r->email,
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

    public function financeList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional useraccountId from query (e.g. /variant/list?useraccountId=5)
        $useraccountId = $request->input('financeLedgerId', null);

        $query = DB::table('finance')
            ->select('id', 'salesExecutiveName', 'useraccountId') // include useraccountId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if useraccountId provided and not empty, filter by it
        if (!is_null($useraccountId) && $useraccountId !== '') {
            $query->where('useraccountId', $useraccountId);
        }

        $rows = $query->orderBy('salesExecutiveName')->get();
        
        return response()->json($rows);
    }

}
