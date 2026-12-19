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
use App\Http\Controllers\LadgerController as MainLadgerController;
use App\Models\UserCompany;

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

        // ── Company virtual row ──────────────────────────────
        $company = DB::table('usercompany as uc')
            ->leftJoin('state as s', 's.id', '=', 'uc.stateId')
            ->leftJoin('city as c', 'c.id', '=', 'uc.cityId')
            ->where('uc.companyId', $companyId)
            ->select('uc.companyName', 'uc.address1', 's.stateName', 'c.cityName')
            ->first();

        $showCompanyRow = $company && in_array($ledgerType, ['ledger', 'all']);
        $companyMatches = $showCompanyRow && (
            $search === '' ||
            stripos($company->companyName, $search) !== false ||
            stripos($company->cityName ?? '', $search) !== false ||
            stripos($company->stateName ?? '', $search) !== false
        );

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('s.stateName', 'like', "%{$search}%")
                ->orWhere('c.cityName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        if ($showCompanyRow)  $total++;
        if ($companyMatches)  $filtered++;

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = 'asc';
        $columnsMap = [0=>'ua.accountName', 1=>'ua.id', 2=>'g.groupName', 3=>'c.cityName', 4=>'s.stateName',5=>'address1'];
        $orderBy = $columnsMap[$orderIndex] ?? 'ua.accountName';

        // Company row hamesha page 1 ki first row hogi
        $offset = $start;
        $limit  = $length;
        if ($companyMatches) {
            if ($start == 0) { $limit = max(0, $length - 1); }
            else             { $offset = $start - 1; }
        }

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($offset)->limit($limit)->get();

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
                'openingBalance' => $r->openingBalance.' '.$r->drORCr,
                'currentBalance' => $r->currentBalance.' '.$r->currentDrOrCr,
                'created' => $r->created,
            ];
        })->values();

        // Company row prepend (page 1 par)
        if ($companyMatches && $start == 0) {
            $companyyearId = Session::get('companyyearId');
            $fy = DB::table('companyyear')->where('id', $companyyearId)->first();
            $fyStart = $fy ? $fy->startDate : now()->startOfYear()->format('Y-m-d');

            $cl = $this->companyLedgerData($companyId, $branchId, $fyStart, now()->format('Y-m-d'));
            $closing = number_format(abs($cl['closing']), 2) . ' ' . ($cl['closing'] >= 0 ? 'DR' : 'CR');

            $data->prepend([
                'id' => 'COMPANY',
                'encrypted_id' => Crypt::encryptString('COMPANY'),
                'accountName' => $company->companyName,
                'groupName' => 'Sundry Creditors',
                'stateName' => $company->stateName ?? '',
                'cityName' => $company->cityName ?? '',
                'address1' => $company->address1 ?? '',
                'mobileNo' => '',
                'openingBalance' => '0.00 DR',
                'currentBalance' => $closing,
                'created' => '',
            ]);
        }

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

                if ($useraccountId === 'COMPANY') {
            $branchId = Session::get('branchId');
            $uc = UserCompany::where('companyId', $companyId)->first();

            $useraccountDetails = (object)[
                'id'          => 'COMPANY',
                'accountName' => $uc->companyName ?? 'COMPANY',
                'groupName'   => 'Sundry Creditors',
                'groupId'     => 0,
            ];

            $cl = $this->companyLedgerData($companyId, $branchId, $fromDb, $toDb);
            $openingBalance = $cl['opening'];
            $closingBalance = $cl['closing'];

            return view('branch.ladger_details', compact(
                'useraccountDetails', 'from', 'to', 'fromDb', 'toDb',
                'openingBalance', 'closingBalance'
            ));
        }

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

                // =====================================================
        // 🏢 COMPANY VIRTUAL LEDGER (payment table, Main Branch only)
        // =====================================================
        if ($useraccountId === 'COMPANY') {
            $branchId = Session::get('branchId');
            $cl = $this->companyLedgerData($companyId, $branchId, $fromDate, $toDate);

            $running = $cl['opening'];

            $finalData = collect([[
                'date'                      => date('d-m-Y', strtotime($fromDate)),
                'unicode'                   => '-',
                'paymentCollectedByModules' => 'OPENING BALANCE',
                'oppAccountName'            => '-',
                'debit'                     => $running >= 0 ? number_format(abs($running), 2) : '-',
                'credit'                    => $running < 0  ? number_format(abs($running), 2) : '-',
                'closingBalance'            => number_format(abs($running), 2) . ' ' . ($running >= 0 ? 'DR' : 'CR'),
            ]]);

            foreach ($cl['rows'] as $r) {
                [$debit, $credit] = $this->companyDrCr($r);
                $running += ($debit - $credit);

                // Voucher column: ST me stock transfer code, SP.SALE me invoice no, baaki me unicode
                if ($r->voucherType === 'STOCK TRANSFER') {
                    $voucherNo = $r->stockTransferCode ?? '-';
                } elseif ($r->voucherType === 'SPARE PART SALES' && (int)($r->spPartyBranchId ?? 0) > 0) {
                    $voucherNo = $r->spInvoiceNo ?? '-';
                } elseif ($r->voucherType === 'SPARE PART PURCHASE') {
                    $voucherNo = $r->spBillNo ?? '-';
                } else {
                    $voucherNo = $r->unicode ?: '-';
                }

                $finalData->push([
                    'date'                      => date('d-m-Y', strtotime($r->date)),
                    'unicode'                   => $voucherNo,
                    'paymentCollectedByModules' => $r->paymentCollectedByModules ?? '',
                    'oppAccountName' => $this->buildCompanyParticulars($r, Crypt::encryptString('COMPANY')),
                    'debit'                     => $debit  > 0 ? number_format($debit, 2)  : '-',
                    'credit'                    => $credit > 0 ? number_format($credit, 2) : '-',
                    'closingBalance'            => number_format(abs($running), 2) . ' ' . ($running >= 0 ? 'DR' : 'CR'),
                ]);
            }

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $finalData->count(),
                'recordsFiltered' => $finalData->count(),
                'data'            => $finalData->slice($start, $length)->values(),
                'openingBalance'  => $cl['opening'],
                'closingBalance'  => $running,
            ]);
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
            [$debit, $credit] = $ledgerController->resolveDebitCredit($r, $debitTypes, $creditTypes, $groupId, $useraccountId);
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
            [$debit, $credit] = $ledgerController->resolveDebitCredit($r, $debitTypes, $creditTypes, $groupId, $useraccountId);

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

        /**
     * Company (Main Branch) virtual ledger.
     * Session branchId + branchType = 'Main Branch' + Verified entries hi aayengi.
     * Return: opening (fromDate se pehle tak, FY start se), rows (from→to), closing (signed: +DR / -CR)
     */
    private function companyLedgerData($companyId, $branchId, $fromDate, $toDate): array
    {
        $companyyearId = Session::get('companyyearId');
        $fy = DB::table('companyyear')->where('id', $companyyearId)->first();
        $fyStart = $fy ? $fy->startDate : $fromDate;

        // Common filter: normal vouchers (Main Branch) + Stock Transfer (toBranchId se)
        $base = function () use ($companyId, $branchId) {
            return DB::table('payment as p')
                ->leftJoin('stocktransfer as st', 'st.id', '=', 'p.stocktransferId')
                ->leftJoin('sparepartsales as sps', 'sps.id', '=', 'p.sparepartsalesId')   // ✅ NEW
                ->leftJoin('sparepartpurchase as spp', 'spp.id', '=', 'p.sparepartpurchaseId')
                ->where('p.companyId', $companyId)
                ->where('p.verifyStatus', 'Verified')
                ->where('p.delete', false)
                ->where(function ($q) use ($branchId) {
                    // Normal entries + Contra (Cash Deposit / Bank Transfer): Main Branch
                    $q->where(function ($q2) use ($branchId) {
                        $q2->where('p.branchId', $branchId)
                        ->where('p.branchType', 'Main Branch')
                        ->where('p.voucherType', '!=', 'STOCK TRANSFER')
                        ->where('p.voucherType', '!=', 'SPARE PART PURCHASE')   // NEW
                        ->whereRaw("COALESCE(p.paymentCollectedByModules,'') NOT IN ('SP.PUR')");;
                    })
                    // Cash Withdrawal
                    ->orWhere(function ($q2) use ($branchId) {
                        $q2->where('p.branchId', $branchId)
                        ->where('p.voucherType', 'CONTRA')
                        ->where('p.paymentCollectedByModules', 'CASH WITHDRAWAL');
                    })
                    // Stock Transfer: receiver (ST/STCR/STBR) + sender (sirf STO counter entry)
                    ->orWhere(function ($q2) use ($branchId) {
                        $q2->where('p.stocktransferId', '!=', 0)
                        ->where('st.delete', 0)
                        ->where(function ($q3) use ($branchId) {
                            $q3->where(function ($a) use ($branchId) {
                                    $a->where('st.toBranchId', $branchId)
                                        ->where('p.paymentCollectedByModules', '!=', 'STO');
                                })
                                ->orWhere(function ($a) use ($branchId) {
                                    $a->where('st.fromBranchId', $branchId)
                                        ->where('p.paymentCollectedByModules', 'STO');
                                });
                        });
                    })
                    // ✅ NEW: Spare Part Sales (Super Admin -> Branch): partyBranchId se
                    ->orWhere(function ($q2) use ($branchId) {
                        $q2->where('p.voucherType', 'SPARE PART SALES')
                        ->where('p.paymentCollectedByModules', 'SP.SALE')
                        ->where('sps.saleType', 'Branch')
                        ->where('sps.partyBranchId', $branchId)
                        ->where('sps.delete', 0);
                    })
                    // Sirf is branch ki apni spare part purchase (SP.PUR + PCP/PBP)
                    ->orWhere(function ($q2) use ($branchId) {
                        $q2->whereIn('p.voucherType', ['SPARE PART PURCHASE', 'CASH PAYMENT', 'BANK PAYMENT'])
                        ->where('p.sparepartpurchaseId', '!=', 0)
                        ->where('p.branchId', $branchId)
                        ->where('spp.branchId', $branchId)
                        ->where('spp.sparepartsalesId', '>', 0)
                        ->where('spp.delete', 0);
                    });
                });
        };

        // Opening: FY start → fromDate se pehle
        $opening = 0;
        $before = $base()
            ->whereDate('p.date', '>=', $fyStart)
            ->whereDate('p.date', '<', $fromDate)
            ->select('p.*', 'sps.partyBranchId as spPartyBranchId')   // ✅ changed
            ->get();
        foreach ($before as $r) {
            [$d, $c] = $this->companyDrCr($r);
            $opening += ($d - $c);
        }

                // Rows: fromDate → toDate
        $branchIdInt = (int) $branchId;

        $rows = $base()
            ->leftJoin('useraccount as ua_user',   'ua_user.id',   '=', 'p.useraccountId')
            ->leftJoin('useraccount as ua_contra', 'ua_contra.id', '=', 'p.contraAccountId')
            ->leftJoin('useraccount as ua_acc', 'ua_acc.id', '=', 'p.accountId')
            ->leftJoin('lead as l', 'l.id', '=', 'p.leadId')
            ->leftJoin('useraccount as cu', 'cu.id', '=', 'l.useraccountId')
            ->leftJoin('branch as fb', 'fb.id', '=', 'st.fromBranchId')
            ->leftJoin('branch as tb', 'tb.id', '=', 'st.toBranchId')
            ->leftJoin('booking as bk', function ($j) {
                $j->on('bk.leadId', '=', 'p.leadId')->where('bk.delete', 0);
            })
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'bk.purchasedetailsId')
            ->whereBetween('p.date', [$fromDate, $toDate])
            ->orderBy('p.date')
            ->orderBy('p.id')
            ->select([
                'p.*',
                'ua_user.accountName as userAccountName',
                'ua_contra.accountName as contraAccountName',
                'ua_acc.accountName as accountName',
                'l.quotationNo as quotationNo',
                'st.stockTransferCode as stockTransferCode',
                'st.fromBranchId as stFromBranchId',
                'st.toBranchId   as stToBranchId',
                'fb.branchName as fromBranchName', 'fb.branchCode as fromBranchCode',
                'tb.branchName as toBranchName',   'tb.branchCode as toBranchCode',
                'sps.invoiceNo as spInvoiceNo',
                'sps.partyBranchId as spPartyBranchId', 
                'bk.bookingNo',
                'pd.chassisNo',
                'cu.accountName as customerName',
                'spp.billNo as spBillNo',
                'spp.purchaseBillNo as spPurchaseBillNo',
                DB::raw("(SELECT s3.invoiceNo FROM sparepartsales s3 WHERE s3.id = spp.sparepartsalesId LIMIT 1) as spPurInvoiceNo"),
                // booking ki chassis jis stock transfer se aayi, uska code
                DB::raw("(SELECT st2.stockTransferCode
                          FROM stocktransferdetails sd2
                          INNER JOIN stocktransfer st2 ON st2.id = sd2.stocktransferId
                          WHERE sd2.purchasedetailsId = bk.purchasedetailsId
                            AND sd2.`delete` = 0
                            AND st2.`delete` = 0
                            AND st2.toBranchId = {$branchIdInt}
                          ORDER BY sd2.id DESC LIMIT 1) as bookingStCode"),

                DB::raw("(SELECT st2.id
                    FROM stocktransferdetails sd2
                    INNER JOIN stocktransfer st2 ON st2.id = sd2.stocktransferId
                    WHERE sd2.purchasedetailsId = bk.purchasedetailsId
                        AND sd2.`delete` = 0
                        AND st2.`delete` = 0
                        AND st2.toBranchId = {$branchIdInt}
                    ORDER BY sd2.id DESC LIMIT 1) as bookingStId"),
            ])
            ->get();

        $closing = $opening;
        foreach ($rows as $r) {
            [$d, $c] = $this->companyDrCr($r);
            $closing += ($d - $c);
        }

        return ['opening' => $opening, 'rows' => $rows, 'closing' => $closing];
    }

    /**
     * Company ledger Dr/Cr rules:
     *  CREDIT : Stock Transfer, Cash Payment, Bank Payment, Spare Part Purchase
     *  DEBIT  : Cash Receipt, Bank Receipt, Spare Part Sales
     *  CONTRA : Cash Withdrawal -> Debit
     *  JOURNAL: paymentType (DEBIT / CREDIT) ke hisaab se
     */
    private function companyDrCr($r): array
    {
        $amt = (float) $r->amount;

        // Branch ka spare part purchase payment = DEBIT (company ki liability kam)
        if (in_array($r->paymentCollectedByModules ?? '', ['PCP', 'PBP'])
            && !empty($r->sparepartpurchaseId)) {
            return [$amt, 0];
        }

        // Sender branch ki counter entry = DEBIT
        if (($r->paymentCollectedByModules ?? '') === 'STO') {
            return [$amt, 0];
        }

        // JOURNAL ENTRIES: paymentType se
        if ($r->voucherType === 'JOURNAL ENTRIES') {
            return strtoupper((string) $r->paymentType) === 'DEBIT'
                ? [$amt, 0]
                : [0, $amt];
        }

        // CONTRA (3 types)
        if ($r->voucherType === 'CONTRA') {
            switch ($r->paymentCollectedByModules) {
                case 'CASH DEPOSIT':
                case 'BANK TRANSFER':
                case 'CASH WITHDRAWAL':
                    return [$amt, 0];   // debit
            }
            return [0, 0];
        }

        // ✅ Spare Part Sales (Super Admin -> Branch) = CREDIT (stock transfer jaisa)
        // Branch ki apni spare part sales (neeche DEBIT wali) se alag
        if ($r->voucherType === 'SPARE PART SALES'
            && !empty($r->sparepartsalesId)
            && (int) ($r->spPartyBranchId ?? 0) > 0) {
            return [0, $amt];
        }

        // CREDIT side
        if (in_array($r->voucherType, [
            'STOCK TRANSFER',
            'CASH PAYMENT',
            'BANK PAYMENT',
            'SPARE PART PURCHASE',
        ])) {
            return [0, $amt];
        }

        // DEBIT side
        if (in_array($r->voucherType, [
            'CASH RECEIPT',
            'BANK RECEIPT',
            'SPARE PART SALES',
        ])) {
            return [$amt, 0];
        }

        return [0, 0];
    }

    /**
     * Particulars (HTML): 
     *  - Stock Transfer entry  → label + ST ID
     *  - Booking entry         → label + ST ID | Booking + Chassis | Customer
     */
    private function buildCompanyParticulars($r, $encLedger = null): string
    {
        $labels = [
            'ST'   => 'Stock Transfer',
            'STCR' => 'Stock Transfer Cash Receipt',
            'STBR' => 'Stock Transfer Bank Receipt',
            'STCP' => 'Stock Transfer Cash Payment',
            'STBP' => 'Stock Transfer Bank Payment',
            'BCR'  => 'Booking Cash Receipt',
            'BBR'  => 'Booking Bank Receipt',
            'LCR'  => 'Booking Cash Receipt',
            'LBR'  => 'Booking Bank Receipt',
            'DCR'  => 'Down Payment Cash Receipt',
            'DBR'  => 'Down Payment Bank Receipt',
            'RFCP' => 'Booking Refund Cash',
            'RFBP' => 'Booking Refund Bank',
            'LCP'  => 'Booking Cash Payment',
            'LBP'  => 'Booking Bank Payment',
            'CASH DEPOSIT'    => 'Cash Deposit',
            'CASH WITHDRAWAL' => 'Cash Withdrawal',
            'BANK TRANSFER'   => 'Bank Transfer',
            'SP.SALE' => 'Spare Part Sales',
            'STO' => 'Stock Transfer (Sent)',
            'PCP' => 'Spare Part Purchase Cash Payment',
            'PBP' => 'Spare Part Purchase Bank Payment',
            'SP.PUR' => 'Spare Part Purchase',
        ];

        $module = $r->paymentCollectedByModules ?? '';
        $label  = $labels[$module] ?? $module;
        $html   = '<b>' . e($label) . '</b>';

        // ---- Stock transfer entry ----
        if (!empty($r->stocktransferId)) {
            return $html
                . '<br>ST ID : ' . e($r->stockTransferCode ?? '-')
                . $this->stViewIcon($r->stocktransferId, $encLedger)          // ✅ eye icon
                . '<br>From : ' . e($this->branchLabel($r->stFromBranchId ?? null, $r->fromBranchName ?? null, $r->fromBranchCode ?? null))
                . ' &rarr; To : ' . e($this->branchLabel($r->stToBranchId ?? null, $r->toBranchName ?? null, $r->toBranchCode ?? null))
                . '<br>' . $this->stockStatusBadge($r->stFromBranchId ?? null);
        }

        // ---- Spare part purchase payment ----
        if (!empty($r->sparepartpurchaseId)) {
            return $html
                . '<br>Bill No : ' . e($r->spBillNo ?? '-')
                . ' | Purchase Bill : ' . e($r->spPurchaseBillNo ?? '-')
                . '<br>Invoice : ' . e($r->spPurInvoiceNo ?? '-');
        }

        // ---- Spare part sales entry ---- (same rahega)
        if (!empty($r->sparepartsalesId) && (int)($r->spPartyBranchId ?? 0) > 0) {
            return $html . '<br>Invoice : ' . e($r->spInvoiceNo ?? '-');
        }

        // ---- Booking entry ----
        $parts1 = [];
        if (!empty($r->bookingStCode)) {
            $parts1[] = 'ST ID : ' . e($r->bookingStCode)
                    . $this->stViewIcon($r->bookingStId ?? null, $encLedger);   // ✅ eye icon
        }
        if (!empty($r->bookingNo)) $parts1[] = 'Booking : ' . e($r->bookingNo);

        $parts2 = [];
        if (!empty($r->chassisNo))    $parts2[] = 'Chassis : ' . e($r->chassisNo);
        if (!empty($r->customerName)) $parts2[] = 'Customer : ' . e($r->customerName);

        if ($parts1) $html .= '<br>' . implode(' | ', $parts1);
        if ($parts2) $html .= '<br>' . implode(' | ', $parts2);

        // Contra / baaki entries jinme booking nahi hai
        if (!$parts1 && !$parts2) {
            if ($r->voucherType === 'CONTRA') {
                // From (branch ka account) -> To (opp. account)
                $from = $r->accountName ?? '';
                $to   = $r->contraAccountName ?? '';
                if ($from !== '' || $to !== '') {
                    $html .= '<br>' . e($from) . ' &rarr; ' . e($to);
                }
            } else {
                $opp = $r->userAccountName ?? '';
                if ($opp !== '') $html .= '<br>' . e($opp);
            }
        }

        return $html;
    }

    // Branch id 0 = Main Branch (company name), warna branchName (branchCode)
    private function branchLabel($id, $name, $code): string
    {
        if ((int) $id === 0) {
            return $this->mainBranchName();
        }
        return trim(($name ?? '-') . ($code ? " ({$code})" : ''));
    }

    private ?string $mainNameCache = null;
    private function mainBranchName(): string
    {
        if ($this->mainNameCache === null) {
            $this->mainNameCache = DB::table('usercompany')
                ->where('companyId', Session::get('company_id'))
                ->value('companyName') ?: 'Main Branch';
        }
        return $this->mainNameCache;
    }

    // Main branch se aaya = Direct, kisi branch se = In-Direct
    private function stockStatusBadge($fromBranchId): string
    {
        $direct = ((int) $fromBranchId === 0);
        $style  = $direct ? 'background:#e8f8ee;color:#1b8c4e;' : 'background:#fff3e0;color:#e07a1f;';
        $text   = $direct ? 'Direct' : 'In-Direct';

        return 'Stock Status : <span style="' . $style . 'padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;">'
            . $text . '</span>';
    }

    private function stViewIcon($stocktransferId, $encLedger = null): string
    {
        if (empty($stocktransferId)) return '';

        $encSt = Crypt::encryptString((string) $stocktransferId);

        $url = url('/branch/vehicle-stock-transfer/view/' . $encSt) . '?from=ledger';
        if ($encLedger) {
            $url .= '&ledger=' . urlencode($encLedger);
        }

        return ' <a href="' . e($url) . '" target="_blank" class="ms-1" title="View Stock Transfer"
                    style="color:#2d4ecf; font-size: 18px;"><i class="ti ti-eye"></i></a>';
    }

}