<?php


namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Lead;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Useraccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index()
    {
        $companyId = Session::get('companyId');

        $totalEmployee = Employee::where('companyId', $companyId)
                ->where('branchId', 0)
                ->where('delete', 0)
                ->count();

        $totalLedger = Useraccount::where('companyId', $companyId)
                ->where('branchId', 0)
                ->where('delete', 0)
                ->count();

        return view('mainbranch.dashboard', compact('totalEmployee','totalLedger'));
    }

    public function dashboardCount(Request $request){
        $companyId = Session::get('company_id');

        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
        }

        $companyData = Company::find($companyId);
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $totalPurchase = Purchase::where('billStatus', 'Bill Verify')
                    ->where('companyId', $companyId)
                    ->whereBetween('purchaseDate', [$startDate, $endDate])
                    ->sum('groundTotal');

        $totalSales = Booking::whereNotNull('invoiceDate')
                    ->where('companyId', $companyId)
                    ->where('branchId', 0)
                    ->whereBetween('invoiceDate', [$startDate, $endDate])
                    ->sum('invoiceAmount');

        $totalPresentStockAmount = PurchaseDetail::where('isBooked', 0)
                    ->where('inWardStatus', 1)
                    ->where('companyId', $companyId)
                    ->where('branchId', 0)
                    ->sum('netAmount');

        $totalLead = Lead::where('companyId', $companyId)
                    ->where('branchId', 0)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->count();
                    
        $statusCounts = Lead::where('companyId', $companyId)
            ->where('branchId', 0)
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw("
                SUM(CASE WHEN leadStatus = 'Booked' THEN 1 ELSE 0 END) as booked,
                SUM(CASE WHEN leadStatus = 'Hot' THEN 1 ELSE 0 END) as hot,
                SUM(CASE WHEN leadStatus = 'Warm' THEN 1 ELSE 0 END) as warm,
                SUM(CASE WHEN leadStatus = 'Cold' THEN 1 ELSE 0 END) as cold,
                SUM(CASE WHEN leadStatus = 'Lost' THEN 1 ELSE 0 END) as rejected
            ")
            ->first();

        $teamLeaderLead = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin("employee as e", function($join) {
                $join->on('e.id', '=', 'l.createdBy')
                     ->where('l.createdType', '!=', 'company');
            })
            ->select([
                'l.id',
                'l.leadStatus',
                'l.quotationNo',
                'l.customerName',
                'm.modelName',
                'e.name',
            ])
            ->where('l.companyId', $companyId)
            ->where('l.branchId', 0)
            ->where('l.createQuotation', 1)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('e.roleId', 3)
            ->get();

        $salesExecutiveLead = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin("employee as e", function($join) {
                $join->on('e.id', '=', 'l.createdBy')
                     ->where('l.createdType', '!=', 'company');
            })
            ->select([
                'l.id',
                'l.leadStatus',
                'l.quotationNo',
                'l.customerName',
                'm.modelName',
                'e.name',
            ])
            ->where('l.companyId', $companyId)
            ->where('l.branchId', 0)
            ->where('l.createQuotation', 1)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('e.roleId', 4)
            ->get();

        return response()->json([
            'totalPurchase' => $this->indian($totalPurchase),
            'totalSales' => $this->indian($totalSales),
            'totalPresentStockAmount' => $this->indian($totalPresentStockAmount),
            'totalLead' => $totalLead,
            'booked' => $statusCounts->booked ?? 0,
            'hot' => $statusCounts->hot ?? 0,
            'warm' => $statusCounts->warm ?? 0,
            'cold' => $statusCounts->cold ?? 0,
            'rejected' => $statusCounts->rejected ?? 0,
            'teamLeaderLead' => $teamLeaderLead,
            'salesExecutiveLead' => $salesExecutiveLead,
        ]);
    }

    public function followUpReport(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

        // Base query + LAST FOLLOWUP subquery
        $data = DB::table('lead as l')

        ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
        ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')

        // ---- LAST FOLLOWUP ----
        ->leftJoin(DB::raw("
            (
                SELECT fh.*
                FROM followuphistory fh
                INNER JOIN (
                    SELECT leadId, MAX(id) AS max_id
                    FROM followuphistory
                    GROUP BY leadId
                ) AS last_fh
                ON last_fh.max_id = fh.id
            ) AS fh
        "), 'fh.leadId', '=', 'l.id')

        // ---- LAST FOLLOWUP COMPANY JOIN ----
        ->leftJoin("company as fc", function($j){
            $j->on('fh.createdBy', '=', 'fc.id');
        })

        // ---- SECOND LAST FOLLOWUP ----
        ->leftJoin(DB::raw("
            (
                SELECT fh2.*
                FROM followuphistory fh2
                INNER JOIN (
                    SELECT a.leadId, a.id AS second_id
                    FROM followuphistory a
                    INNER JOIN (
                        SELECT id, leadId,
                            ROW_NUMBER() OVER (PARTITION BY leadId ORDER BY id DESC) AS rn
                        FROM followuphistory
                    ) b
                    ON a.id = b.id AND a.leadId = b.leadId
                    WHERE b.rn = 2
                ) AS x
                ON x.second_id = fh2.id
            ) AS fh_prev
        "), 'fh_prev.leadId', '=', 'l.id')

        ->select([
            'l.id',
            'm.modelName',
            'ua.accountName',
            'l.leadStatus',
            'l.enquiryStatus',
            'l.quotationNo',
            'l.callResponse',
            DB::raw("DATE_FORMAT(fh.followUpDate,'%d-%m-%Y') as followUpDate"),
            DB::raw("DATE_FORMAT(l.callTime, '%h:%i %p') as callTime"),

            // NEW STATUS LOGIC 
            DB::raw("
                CASE 
                    WHEN DATE(fh.created) = CURDATE()
                    THEN 'ATTANDED'
                    ELSE 'PENDING'
                END AS currentFollowupStatus
            "),
        ])

        // ---- FINAL CONDITION ----
        ->where(function ($q) {
            $q->whereDate('fh.followUpDate', DB::raw('CURDATE()'))        // last is today
            ->orWhere(function ($q2) {
                $q2->orWhereRaw('DATE(fh.followUpDate) <> CURDATE()')   // last is NOT today
                    ->whereDate('fh_prev.followUpDate', DB::raw('CURDATE()')) // second last is today
                    ->whereDate('fh.created', DB::raw('CURDATE()'));  
            });
        })

        ->where('l.companyId', $companyId)
        ->where('l.companyyearId', $companyyearId)
        ->where('l.branchId', 0)
        ->where('l.delete', 0)
        ->orderBy('fh.followUpDate', 'asc')
        ->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    private array $accVoucherTypes = [
        'CASH RECEIPT', 'BANK RECEIPT', 'CASH PAYMENT', 'BANK PAYMENT', 'CONTRA', 'JOURNAL ENTRIES'
    ];
    
    /**
     * Account dashboard: balances + pending/approved/rejected + 4 voucher totals
     * Date filter: startDate, endDate (Y-m-d)  -> top wala date range
     */
    public function accountDashboardData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
    
        $startDate = $request->startDate ?: Carbon::today()->format('Y-m-d');
        $endDate   = $request->endDate   ?: Carbon::today()->format('Y-m-d');
    
        // ---- 1) Super Admin ke saare Cash (4) + Bank (1) accounts (date filter nahi lagta) ----
        $accounts = Useraccount::where('companyId', $companyId)
            ->whereIn('groupId', [4, 1])
            ->where('createdType', 'Super Admin')
            ->where('branchId', 0)
            ->where('delete', false)
            ->orderByRaw('FIELD(groupId, 4, 1)')      // pehle cash, phir bank
            ->orderBy('accountName')
            ->get(['id', 'accountName', 'groupId', 'currentBalance', 'currentDrOrCr'])
            ->map(fn($a) => [
                'id'      => $a->id,
                'name'    => $a->accountName,
                'type'    => $a->groupId == 4 ? 'cash' : 'bank',
                'balance' => (float) $a->currentBalance,
                'drcr'    => $a->currentDrOrCr,
            ]);
    
        // ---- 2) Pending / Approved / Rejected (date filter ke saath) ----
        $base = DB::table('payment as p')
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', 0)
            ->where('p.delete', false)
            ->whereIn('p.voucherType', $this->accVoucherTypes)
            ->whereBetween('p.date', [$startDate, $endDate]);
    
        $st = (clone $base)->selectRaw("
            SUM(CASE WHEN p.verifyStatus = 'Pending'  THEN p.amount ELSE 0 END) AS pendingAmt,
            SUM(CASE WHEN p.verifyStatus = 'Pending'  THEN 1 ELSE 0 END)        AS pendingCnt,
            SUM(CASE WHEN p.verifyStatus = 'Verified' THEN p.amount ELSE 0 END) AS approvedAmt,
            SUM(CASE WHEN p.verifyStatus = 'Verified' THEN 1 ELSE 0 END)        AS approvedCnt,
            SUM(CASE WHEN p.verifyStatus = 'Rejected' THEN p.amount ELSE 0 END) AS rejectedAmt,
            SUM(CASE WHEN p.verifyStatus = 'Rejected' THEN 1 ELSE 0 END)        AS rejectedCnt
        ")->first();
    
        // ---- 3) Cash/Bank Payment & Receipt (Pending + Verified, Rejected nahi) ----
        $vt = (clone $base)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->selectRaw("
                SUM(CASE WHEN p.voucherType = 'CASH PAYMENT' THEN p.amount ELSE 0 END) AS cashPayment,
                SUM(CASE WHEN p.voucherType = 'BANK PAYMENT' THEN p.amount ELSE 0 END) AS bankPayment,
                SUM(CASE WHEN p.voucherType = 'CASH RECEIPT' THEN p.amount ELSE 0 END) AS cashReceipt,
                SUM(CASE WHEN p.voucherType = 'BANK RECEIPT' THEN p.amount ELSE 0 END) AS bankReceipt
            ")->first();
    
        return response()->json([
            'accounts' => $accounts,
            'status' => [
                'pending'  => ['amount' => (float) $st->pendingAmt,  'count' => (int) $st->pendingCnt],
                'approved' => ['amount' => (float) $st->approvedAmt, 'count' => (int) $st->approvedCnt],
                'rejected' => ['amount' => (float) $st->rejectedAmt, 'count' => (int) $st->rejectedCnt],
            ],
            'totals' => [
                'cashPayment' => (float) $vt->cashPayment,
                'bankPayment' => (float) $vt->bankPayment,
                'cashReceipt' => (float) $vt->cashReceipt,
                'bankReceipt' => (float) $vt->bankReceipt,
            ],
        ]);
    }
    
    /**
     * Day Balance card: sirf EK date (apna alag date picker)
     */
    public function accountDayBalance(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
    
        $date = $request->date ?: Carbon::today()->format('Y-m-d');
    
        $r = DB::table('payment as p')
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', 0)
            ->where('p.delete', false)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->whereDate('p.date', $date)
            ->selectRaw("
                SUM(CASE WHEN p.voucherType = 'CASH PAYMENT' THEN p.amount ELSE 0 END) AS cashPayment,
                SUM(CASE WHEN p.voucherType = 'BANK PAYMENT' THEN p.amount ELSE 0 END) AS bankPayment,
                SUM(CASE WHEN p.voucherType = 'CASH RECEIPT' THEN p.amount ELSE 0 END) AS cashReceipt,
                SUM(CASE WHEN p.voucherType = 'BANK RECEIPT' THEN p.amount ELSE 0 END) AS bankReceipt
            ")->first();
    
        $cashPay = (float) $r->cashPayment;  $bankPay = (float) $r->bankPayment;
        $cashRec = (float) $r->cashReceipt;  $bankRec = (float) $r->bankReceipt;
    
        return response()->json([
            'payment' => ['cash' => $cashPay, 'bank' => $bankPay, 'total' => $cashPay + $bankPay],
            'receipt' => ['cash' => $cashRec, 'bank' => $bankRec, 'total' => $cashRec + $bankRec],
        ]);
    }
    
    /**
     * Due Payment: Credit terms wali entries jinki dueDate aaj se 7 din ke andar hai
     * (ya nikal chuki hai = Overdue)
     *   Purchase -> Vehicle + Accessories + Spare Part purchase
     *   Sales    -> Direct Sales + Spare Part Sales
     */
    public function accountDuePayments()
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
    
        $limit = Carbon::today()->addDays(7)->format('Y-m-d');
    
        $source = function (string $table, string $label, string $billCol) use ($companyId, $limit) {
            return DB::table("$table as t")
                ->leftJoin('useraccount as ua', 'ua.id', '=', 't.useraccountId')
                ->where('t.companyId', $companyId)
                ->where('t.delete', 0)
                ->where('t.terms', 'Credit')
                ->whereNotNull('t.dueDate')
                ->whereDate('t.dueDate', '>=', Carbon::today()->format('Y-m-d'))
                ->whereDate('t.dueDate', '<=', $limit)
                ->select([
                    DB::raw("'{$label}' as source"),
                    'ua.accountName',
                    DB::raw("t.{$billCol} as billNo"),
                    't.groundTotal as amount',
                    't.dueDate as dueDateRaw',
                    DB::raw("DATE_FORMAT(t.dueDate, '%d-%m-%Y') as dueDate"),
                    DB::raw("DATEDIFF(t.dueDate, CURDATE()) as daysLeft"),
                ])
                ->get();
        };
    
        $purchase = collect()
            ->merge($source('purchase', 'Vehicle', 'purchaseBillNo'))
            ->merge($source('accessoriesipurchase', 'Accessories', 'purchaseBillNo'))
            ->merge($source('sparepartpurchase', 'Spare Part', 'purchaseBillNo'))
            ->sortBy('dueDateRaw')->values();
    
        $sales = collect()
            ->merge($source('directsales', 'Direct Sales', 'billNo'))
            ->merge($source('sparepartsales', 'Spare Part Sale', 'invoiceNo'))   // columns check karna (niche note)
            ->sortBy('dueDateRaw')->values();
    
        return response()->json([
            'purchase'      => $purchase,
            'sales'         => $sales,
            'purchaseTotal' => (float) $purchase->sum('amount'),
            'salesTotal'    => (float) $sales->sum('amount'),
        ]);
    }

}
