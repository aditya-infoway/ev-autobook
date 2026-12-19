<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\LadgerController as MainLadgerController;;

class LadgerController extends Controller
{


    public function index()
    {
        // loads blade that contains datatable + modals
        return view('branch.ladger_report');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $ledgerType = $request->input('ledgerType', 'ledger');

        // base query: join with category to get categoryName
        $base = DB::table('useraccount as ua')
            ->leftJoin("group as g", 'ua.groupId', '=', 'g.id')
            ->leftJoin("city as c", 'ua.cityId', '=', 'c.id')
            ->leftJoin("state as s", 'ua.stateId', '=', 's.id')
            ->select([
                'ua.id',
                'ua.accountName',
                'g.groupName',
                'c.cityName',
                's.stateName',
                'ua.address1',
                'ua.mobileNo',
                'ua.openingBalance',
                'ua.drORCr',
                'ua.currentBalance',
                'ua.currentDrOrCr',
                DB::raw("DATE_FORMAT(ua.created, '%d-%m-%Y') as created")
            ])
            ->where('ua.companyId', $companyId)
            ->where('ua.branchId', $branchId)
            ->where('ua.delete', false);

            if ($ledgerType == 'ledger') {
                $base->whereIn('ua.groupId', [1,4,30,31,34,35,36]);
            }else if($ledgerType == 'default'){
                $base->whereIn('ua.groupId', [8, 24, 27, 38, 39]);
            }

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('s.stateName', 'like', "%{$search}%")
                ->orWhere('c.cityName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'asc') === 'asc' ? 'asc' : 'asc';
        $columnsMap = [0=>'ua.accountName', 1=>'ua.id', 2=>'g.groupName', 3=>'c.cityName', 4=>'s.stateName',5=>'address1'];
        $orderBy = $columnsMap[$orderIndex] ?? 'ua.accountName';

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
                'groupName' => $r->groupName ?? '',
                'stateName' => $r->stateName ?? '',
                'cityName' => $r->cityName ?? '',
                'address1' => $r->address1 ?? '',
                'mobileNo' => $r->mobileNo ?? '',
                'openingBalance' => $r->openingBalance.' '.$r->drORCr ?? '',
                'currentBalance' => $r->currentBalance.' '.$r->currentDrOrCr ?? '',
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

    public function details(Request $request, $encrypted_id)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) abort(401);

        $ledgerController = new MainLadgerController();

        try {
            $useraccountId = Crypt::decryptString($encrypted_id);
        } catch (\Exception $e) {
            abort(404);
        }

        // Dates (dd-mm-yyyy from UI)
        $from = $request->query('from');
        $to   = $request->query('to');

        if (!$from || !$to) {
            // ✅ Default: current FY start → today
            $companyyearId = Session::get('companyyearId');
            $fy = DB::table('companyyear')->where('id', $companyyearId)->first();
            $from = $fy ? Carbon::parse($fy->startDate)->format('d-m-Y') : now()->startOfYear()->format('d-m-Y');
            $to   = now()->format('d-m-Y');
        }

        $fromDb = Carbon::createFromFormat('d-m-Y', $from)->format('Y-m-d');
        $toDb   = Carbon::createFromFormat('d-m-Y', $to)->format('Y-m-d');


        $useraccountDetails = DB::table('useraccount as ua')
            ->leftJoin("group as g", 'ua.groupId', '=', 'g.id')
            ->where('ua.id', $useraccountId)
            ->where('ua.companyId', $companyId)
            ->select(
                'ua.*',
                'g.groupName'
            )->first();

        if (in_array($useraccountDetails->groupId, [8, 24, 27, 38, 39])) {
            // GST accounts → ladger table
            $balances = $ledgerController->calculateLedgerBalanceFromLadger(
                $companyId,
                $useraccountId,
                $fromDb,
                $toDb
            );
        }else{
            $balances = $ledgerController->calculateLedgerBalance(
                $companyId,
                $useraccountId,
                $useraccountDetails->groupId,
                $fromDb,
                $toDb
            );
        }

        $openingBalance = $balances['opening'];
        $closingBalance = $balances['closing'];


        return view('branch.ladger_details', compact(
            'useraccountDetails',
            'from',
            'to',
            'fromDb',
            'toDb',
            'openingBalance',
            'closingBalance'
        ));
    }

    public function getDetailsData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $ledgerController = new MainLadgerController();

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));

        $useraccountId = $request->useraccountId;
        $groupId       = (int) $request->groupId;
        $fromDate      = $request->fromDate; // Y-m-d
        $toDate        = $request->toDate;   // Y-m-d

       // Get company financial year start date
        $companyYear = DB::table('companyyear')
            ->where('id', $companyyearId)
            ->first();

        // If fromDate is blank/null, use company financial year start date
        if (empty($fromDate)) {
            $fromDate = $companyYear->startDate ?? date('Y-m-d');
        }

        // If toDate is blank/null, use current date
        if (empty($toDate)) {
            $toDate = date('Y-m-d');
        }

        // Validate required parameter
        if (!$useraccountId) {
            return response()->json(['error' => 'Invalid parameters'], 422);
        }

        // ✅ FY opening balance + FY start date
        $acc = $ledgerController->getOpeningBalanceForYear($companyId, $useraccountId);
        $fyOpeningSigned = ($acc->drORCr === 'CR')
            ? -(float)$acc->openingBalance
            :  (float)$acc->openingBalance;

        $fy = DB::table('companyyear')->where('id', $companyyearId)->first();
        $fyStartDate = $fy ? $fy->startDate : $fromDate;

        // =====================================================
        // 🔥 DEFAULT LEDGER (GST accounts) — ladger table
        // =====================================================
        if (in_array($groupId, [8, 24, 27, 38, 39])) {

            // ✅ FY start → fromDate ke beech ki entries
            $beforeRows = DB::table('ladger as l')
                ->where('l.companyId', $companyId)
                ->where('l.delete', false)
                ->where('l.useraccountId', $useraccountId)
                ->whereDate('l.date', '>=', $fyStartDate)
                ->whereDate('l.date', '<', $fromDate)
                ->orderBy('l.date')
                ->get();

            $runningBalance = $fyOpeningSigned;
            foreach ($beforeRows as $r) {
                $runningBalance += (floatval($r->debit) - floatval($r->credit));
            }

            // ✅ Opening balance row
            $finalData = collect([[
                'date'                     => date('d-m-Y', strtotime($fromDate)),
                'unicode'                  => '-',
                'paymentCollectedByModules'=> 'OPENING BALANCE',
                'oppAccountName'           => '-',
                'debit'                    => $runningBalance >= 0 ? number_format(abs($runningBalance), 2) : '-',
                'credit'                   => $runningBalance < 0  ? number_format(abs($runningBalance), 2) : '-',
                'closingBalance'           => number_format(abs($runningBalance), 2) . ' ' . ($runningBalance >= 0 ? 'DR' : 'CR'),
            ]]);

            // ✅ fromDate → toDate entries
            $rows = DB::table('ladger as l')
                ->leftJoin('purchase as p', 'p.id', '=', 'l.purchaseId')
                ->leftJoin('accessoriesipurchase as ap', 'ap.id', '=', 'l.accessoriesipurchaseId')
                ->leftJoin('lead as ld', 'ld.id', '=', 'l.leadId')
                ->leftJoin('useraccount as ua', 'ua.id', '=', 'ld.useraccountId')
                ->where('l.companyId', $companyId)
                ->where('l.delete', false)
                ->where('l.useraccountId', $useraccountId)
                ->whereBetween('l.date', [$fromDate, $toDate])
                ->orderBy('l.date')
                ->select(
                    'l.*',
                    DB::raw("
                        CASE
                            WHEN l.purchaseId != 0 THEN p.billNo
                            WHEN l.accessoriesipurchaseId != 0 THEN ap.billNo
                            WHEN l.leadId != 0 THEN CONCAT(IFNULL(ua.accountName,''), ' (', IFNULL(ld.quotationNo,''), ')')
                            ELSE ''
                        END as billNo
                    ")
                )
                ->get();

            foreach ($rows as $r) {
                $debit  = floatval($r->debit);
                $credit = floatval($r->credit);
                $runningBalance += ($debit - $credit);

                $module = $r->paymentCollectedByModules ?? 'GST';
                // particulars ke liye ek dummy object banao
                $dummy = (object)['oppAccountName' => $r->billNo ?? '', 'accountName' => ''];

                $finalData->push([
                    'date'                     => date('d-m-Y', strtotime($r->date)),
                    'unicode'                  => $r->unicode ?? '-',
                    'paymentCollectedByModules'=> $module,
                    'oppAccountName'           => $ledgerController->getParticularsLabel($module, $dummy),
                    'debit'                    => $debit  > 0 ? number_format($debit, 2)  : '-',
                    'credit'                   => $credit > 0 ? number_format($credit, 2) : '-',
                    'closingBalance'           => number_format(abs($runningBalance), 2) . ' ' . ($runningBalance >= 0 ? 'DR' : 'CR'),
                ]);
            }

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $finalData->count(),
                'recordsFiltered' => $finalData->count(),
                'data'            => $finalData->slice($start, $length)->values(),
                'openingBalance'  => $fyOpeningSigned,   // ye variable already exist karta hai upar
                'closingBalance'  => $runningBalance,   // ye final closing balance hai
            ]);
        }

        // =====================================================
        // ✅ NORMAL LEDGER — payment table
        // =====================================================
        if (in_array($groupId, [1, 4])) {
            $debitTypes  = ['CASH RECEIPT', 'BANK RECEIPT', 'PURCHASE', 'ACCESSORIES PURCHASE'];
            $creditTypes = ['CASH PAYMENT', 'BANK PAYMENT','STOCK TRANSFER'];
        } else {
            $creditTypes = ['CASH RECEIPT', 'BANK RECEIPT', 'PURCHASE', 'ACCESSORIES PURCHASE'];
            $debitTypes  = ['CASH PAYMENT', 'BANK PAYMENT','STOCK TRANSFER'];
        }

        // ✅ FY start → fromDate ke beech ki transactions
        $beforeRows = DB::table('payment as p')
            ->where('p.companyId', $companyId)
            ->where('p.delete', false)
            ->where('p.verifyStatus', 'Verified')
            ->whereDate('p.date', '>=', $fyStartDate)
            ->whereDate('p.date', '<', $fromDate)
            ->where(function ($q) use ($groupId, $useraccountId) {
                if (in_array($groupId, [1, 4])) {
                    $q->where('p.accountId', $useraccountId)
                      ->orWhere('p.contraAccountId', $useraccountId);
                } else {
                    $q->where('p.useraccountId', $useraccountId);
                }
            })
            ->orderBy('p.date')
            ->get();

        $runningBalance = $fyOpeningSigned;
        foreach ($beforeRows as $r) {
            [$debit, $credit] = $ledgerController->resolveDebitCredit($r, $debitTypes, $creditTypes, $groupId);
            $runningBalance += ($debit - $credit);
        }

        // ✅ Opening balance row (date filter ke hisaab se)
        $finalData = collect([[
            'date'                     => date('d-m-Y', strtotime($fromDate)),
            'unicode'                  => '-',
            'paymentCollectedByModules'=> 'OPENING BALANCE',
            'oppAccountName'           => '-',
            'debit'                    => $runningBalance >= 0 ? number_format(abs($runningBalance), 2) : '-',
            'credit'                   => $runningBalance < 0  ? number_format(abs($runningBalance), 2) : '-',
            'closingBalance'           => number_format(abs($runningBalance), 2) . ' ' . ($runningBalance >= 0 ? 'DR' : 'CR'),
        ]]);

        // ✅ fromDate → toDate transactions
        $rows = DB::table('payment as p')
            ->leftJoin('useraccount as ua_account', 'ua_account.id', '=', 'p.accountId')
            ->leftJoin('useraccount as ua_user', 'ua_user.id', '=', 'p.useraccountId')
            ->leftJoin('useraccount as ua_contra', 'ua_contra.id', '=', 'p.accountId')
            ->leftJoin('lead as l', 'l.id', '=', 'p.leadId')
            ->leftJoin('stocktransfer as st', 'st.id', '=', 'p.stocktransferId')
            ->where('p.companyId', $companyId)
            ->where('p.delete', false)
            ->where('p.verifyStatus', 'Verified')
            ->whereBetween('p.date', [$fromDate, $toDate])
            ->where(function ($q) use ($groupId, $useraccountId) {
                if (in_array($groupId, [1, 4])) {
                    $q->where('p.accountId', $useraccountId)
                      ->orWhere('p.contraAccountId', $useraccountId);
                } else {
                    $q->where('p.useraccountId', $useraccountId);
                }
            })
            ->orderBy('p.date')
            ->select(
                'p.*',
                'ua_account.accountName as accountName',
                'ua_user.accountName as userAccountName',
                'ua_contra.accountName as contraAccountName',
                'l.quotationNo as quotationNo',
                'st.stockTransferCode as stockTransferCode',
            )
            ->get();

        foreach ($rows as $r) {
            [$debit, $credit] = $ledgerController->resolveDebitCredit($r, $debitTypes, $creditTypes, $groupId);

           // Opposite account name (existing logic same rakho)
            if (in_array($groupId, [1, 4])) {
                $oppName = $r->voucherType === 'CONTRA'
                    ? ($r->contraAccountName ?? '')
                    : ($r->userAccountName ?? '');
            } else {
                $oppName = $r->voucherType === 'CONTRA'
                    ? ($r->contraAccountName ?? '')
                    : ($r->accountName ?? '');
            }

            if (in_array($r->paymentCollectedByModules, ['FIN', 'SALE'])) {
                $oppName = $r->quotationNo ?? '';
            }

            if($r->paymentCollectedByModules == 'ST'){
                $oppName = $r->stockTransferCode ?? '';
            }

            // ✅ Particulars label build karo
            $module  = $r->paymentCollectedByModules ?? '';
            $dummy   = (object)['oppAccountName' => $oppName, 'accountName' => $oppName];
            $particulars = $ledgerController->getParticularsLabel($module, $dummy);

            $runningBalance += ($debit - $credit);

            $finalData->push([
                'date'                     => date('d-m-Y', strtotime($r->date)),
                'unicode'                  => $r->unicode,
                'paymentCollectedByModules'=> $module,
                'oppAccountName'           => $particulars,   // ✅ Particulars column
                'debit'                    => abs($debit)  > 0 ? number_format(abs($debit), 2)  : '-',
                'credit'                   => abs($credit) > 0 ? number_format(abs($credit), 2) : '-',
                'closingBalance'           => number_format(abs($runningBalance), 2) . ' ' . ($runningBalance >= 0 ? 'DR' : 'CR'),
            ]);
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $finalData->count(),
            'recordsFiltered' => $finalData->count(),
            'data'            => $finalData->slice($start, $length)->values(),
            'openingBalance'  => $fyOpeningSigned,   // ye variable already exist karta hai upar
            'closingBalance'  => $runningBalance,   // ye final closing balance hai
        ]);
    }


}