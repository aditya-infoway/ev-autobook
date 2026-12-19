<?php


namespace App\Http\Controllers\Employee\SalesManager;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\UserCompany;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index()
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

       $leadCounts = DB::table('lead as l')
            ->selectRaw("
                COUNT(*) as totalLead,
                SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hotLead,
                SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warmLead,
                SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as coldLead,
                SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as bookedLead
            ")
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', false)
            ->first();

        $totalLead  = $leadCounts->totalLead ?? 0;
        $hotLead    = $leadCounts->hotLead ?? 0;
        $warmLead   = $leadCounts->warmLead ?? 0;
        $coldLead   = $leadCounts->coldLead ?? 0;
        $bookedLead = $leadCounts->bookedLead ?? 0;

        $totalTeamLeader = Employee::where('companyId', $companyId)
                    ->where('roleId', 3)
                    ->where('delete', false)
                    ->count();

        $totalSalesExecutive = Employee::where('companyId', $companyId)
                    ->where('roleId', 4)
                    ->where('delete', false)
                    ->count();

        return view('employee.salesmanager.dashboard', compact('totalLead','hotLead','warmLead','coldLead','bookedLead','totalTeamLeader','totalSalesExecutive'));
    }

    public function modelChartReportData(Request $request)
    {
        $companyId = Session::get('company_id');

        $start = $request->startDate;
        $end   = $request->endDate;
        $status = $request->status ?? null; // Hot, Warm, Cold, Booked, Lost

        // STATUS FILTER
        $statusFilter = function($query) use ($status) {
            if ($status) {
                $query->where('l.leadStatus', $status);
            }
        };

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::table('lead as l')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        // ----------------------------
        // B) MODEL ANALYSIS TABLE (Corrected)
        // ----------------------------
        $statusMap = [
            'Hot' => ['Hot'],
            'Warm' => ['Warm'],
            'Cold' => ['Cold'],
            'Booked' => ['Booked'],
            'Lost' => ['Lost'],
        ];

        $modelAnalysis = DB::table('lead as l')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total"),

                // STATUS COUNTS
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hot"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warm"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as booked"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END) as lost"),
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('m.modelName')
            ->get()
            ->map(function ($row) use ($status, $statusMap) {

                if ($status && isset($statusMap[$status])) {

                    // column name mapping
                    $columnMap = [
                        'Hot'           => 'hot',
                        'Warm'          => 'warm',
                        'Cold'          => 'cold',
                        'Booked'        => 'booked',
                        'Lost'          => 'lost',
                    ];

                    $key = $columnMap[$status];
                    $value = $row->$key ?? 0;

                    $row->percent = $row->total > 0
                        ? round(($value / $row->total) * 100, 2)
                        : 0;
                } else {
                    $row->percent = 0;
                }

                return $row;
            });

        // FOOTER TOTAL
        $footer = [
            'total' => $modelAnalysis->sum('total'),
        ];

        if ($status) {
            $columnMap = [
                'Hot'           => 'hot',
                'Warm'          => 'warm',
                'Cold'          => 'cold',
                'Booked'        => 'booked',
                'Lost'          => 'lost',
            ];

            $key = $columnMap[$status] ?? null;

            if ($key) {
                $activeCount = $modelAnalysis->sum($key);
                $footer['active_count'] = $activeCount;
                $footer['percent'] = $footer['total'] > 0
                    ? round(($activeCount / $footer['total']) * 100, 2)
                    : 0;
            }
        }

        return response()->json([
            'chart' => $chartData,
            'modelAnalysis' => $modelAnalysis,
            'footer' => $footer,
        ]);
    }

    public function enquirySourceReportChart(Request $request)
    {
        $companyId = Session::get('company_id');

        $start = $request->startDate;
        $end   = $request->endDate;
        $status = $request->status ?? null; // Hot, Warm, Cold, Booked, Sold, Lost

        // STATUS FILTER
        $statusFilter = function($query) use ($status) {
            if ($status) {
                $query->where('l.leadStatus', $status);
            }
        };

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::table('lead as l')
            ->leftJoin('enquirysource as es', 'es.id', 'l.enquirysourceId')
            ->select(
                'es.source',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.enquirysourceId', "!=", 0)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('es.source')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('source'),
            'values' => $chart->pluck('total')
        ];

        // ----------------------------
        // B) MODEL ANALYSIS TABLE (Corrected)
        // ----------------------------
        $statusMap = [
            'Hot' => ['Hot'],
            'Warm' => ['Warm'],
            'Cold' => ['Cold'],
            'Booked' => ['Booked'],
            'Lost' => ['Lost'],
        ];

        $modelAnalysis = DB::table('lead as l')
            ->leftJoin('enquirysource as es', 'es.id', 'l.enquirysourceId')
            ->select(
                'es.source',

                // TOTAL enquiries (without status filter)
                DB::raw("COUNT(*) as total"),

                // STATUS-WISE COUNTS (filtered inside CASE only)
                // STATUS COUNTS
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hot"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warm"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as booked"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END) as lost"),

            )
            ->where('l.companyId', $companyId)
            ->where('l.enquirysourceId', "!=", 0)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('es.source')
            ->get()
            ->map(function($row) use ($status) {

                if ($status && isset($statusMap[$status])) {

                    // column name mapping
                    $columnMap = [
                        'Hot'           => 'hot',
                        'Warm'          => 'warm',
                        'Cold'          => 'cold',
                        'Booked'        => 'booked',
                        'Lost'          => 'lost',
                    ];

                    $key = $columnMap[$status];
                    $value = $row->$key ?? 0;

                    $row->percent = $row->total > 0
                        ? round(($value / $row->total) * 100, 2)
                        : 0;
                } else {
                    $row->percent = 0;
                }

                return $row;
            });

        // FOOTER TOTAL
        $footer = [
            'total' => $modelAnalysis->sum('total'),
        ];

        if ($status) {
            $columnMap = [
                'Hot'           => 'hot',
                'Warm'          => 'warm',
                'Cold'          => 'cold',
                'Booked'        => 'booked',
                'Lost'          => 'lost',
            ];

            $key = $columnMap[$status] ?? null;

            if ($key) {
                $activeCount = $modelAnalysis->sum($key);
                $footer['active_count'] = $activeCount;
                $footer['percent'] = $footer['total'] > 0
                    ? round(($activeCount / $footer['total']) * 100, 2)
                    : 0;
            }
        }

        return response()->json([
            'chart' => $chartData,
            'modelAnalysis' => $modelAnalysis,
            'footer' => $footer,
        ]);
    }

    public function branchWiseLeadCount(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $start = $request->startDate;
        $end   = $request->endDate;

        // -------------------------------------------------------
        // 1) ALL BRANCHES — "Main Branch" (id=0) hamesha pehle
        // -------------------------------------------------------
        $branches = DB::table('branch')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('id')
            ->select('id', 'branchName')
            ->get();

        $allBranches = collect([
            (object)['id' => 0, 'branchName' => $companyName]
        ])->merge($branches);

        // -------------------------------------------------------
        // 2) LEAD + BOOKING JOIN — Sale count booking se aayega
        //    (invoiceNo & invoiceDate dono NOT NULL matlab Sale)
        // -------------------------------------------------------
        $query = DB::table('lead as l')
            ->leftJoin('booking as b', function ($join) use ($companyId) {
                $join->on('b.leadId', '=', 'l.id')
                    ->where('b.companyId', $companyId)
                    ->where('b.delete', 0);
            })
            ->select(
                DB::raw('COALESCE(l.branchId, 0) as branchId'),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hot"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warm"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as booked"),
                DB::raw("SUM(CASE WHEN b.invoiceNo IS NOT NULL AND b.invoiceNo != '' AND b.invoiceDate IS NOT NULL THEN 1 ELSE 0 END) as sale"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END) as lost")
            )
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', false);

        if ($start && $end) {
            $query->whereBetween('l.date', [$start, $end]);
        }

        $leadRows = $query->groupBy(DB::raw('COALESCE(l.branchId, 0)'))
                        ->get()
                        ->keyBy('branchId');

        // -------------------------------------------------------
        // 3) MERGE with allBranches
        // -------------------------------------------------------
        $tableRows = [];
        $footer = [
            'total' => 0, 'hot' => 0, 'warm' => 0,
            'cold' => 0, 'booked' => 0, 'sale' => 0, 'lost' => 0,
        ];

        foreach ($allBranches as $branch) {
            $row = $leadRows->get($branch->id);

            $data = [
                'branchName' => $branch->branchName,
                'total'      => $row->total  ?? 0,
                'hot'        => $row->hot    ?? 0,
                'warm'       => $row->warm   ?? 0,
                'cold'       => $row->cold   ?? 0,
                'booked'     => $row->booked ?? 0,
                'sale'       => $row->sale   ?? 0,
                'lost'       => $row->lost   ?? 0,
            ];

            foreach ($footer as $key => $val) {
                $footer[$key] += $data[$key];
            }

            $tableRows[] = $data;
        }

        return response()->json([
            'rows'   => $tableRows,
            'footer' => $footer,
        ]);
    }

}
