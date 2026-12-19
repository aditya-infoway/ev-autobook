<?php


namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        return view('branch.dashboard',);
    }

    public function dashboardCount(Request $request){
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        if (! $companyId) {
            return redirect()->route('signin.form')->withErrors(['Please login first.']);
        }

        $companyData = Company::find($companyId);
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $totalPurchase = Purchase::leftJoin('purchasedetails as pd', 'purchase.id', '=', 'pd.purchaseId')
                    ->where('purchase.billStatus', 'Bill Verify')
                    ->where('purchase.companyId', $companyId)
                    ->where('pd.branchId', $branchId)
                    ->whereBetween('purchase.purchaseDate', [$startDate, $endDate])
                    ->sum('pd.netAmount');

        $totalSales = Booking::whereNotNull('invoiceDate')
                    ->where('companyId', $companyId)
                    ->where('branchId', $branchId)
                    ->whereBetween('invoiceDate', [$startDate, $endDate])
                    ->sum('invoiceAmount');

        $totalPresentStockAmount = PurchaseDetail::where('isBooked', 0)
                    ->where('inWardStatus', 1)
                    ->where('companyId', $companyId)
                    ->where('branchId', $branchId)
                    ->sum('netAmount');

        $totalLead = Lead::where('companyId', $companyId)
                    ->where('branchId', $branchId)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->count();
                    
        $statusCounts = Lead::where('companyId', $companyId)
            ->where('branchId', $branchId)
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
            ->where('l.branchId', $branchId)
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
            ->where('l.branchId', $branchId)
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
        $branchId = Session::get('branchId');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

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
        ->leftJoin("$mainDb.company as fc", function($j){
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
        ->where('l.branchId', $branchId)
        ->where('l.delete', 0)
        ->orderBy('fh.followUpDate', 'asc')
        ->get();

        return response()->json([
            'data' => $data,
        ]);
    }

}
