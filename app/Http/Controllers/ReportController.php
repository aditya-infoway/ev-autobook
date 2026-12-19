<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colour;
use App\Models\Variant;
use App\Models\ModelItem;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function dynemiceReports()
    {
        $companyId = Session::get('companyId');

        return view('pages.dynemice_reports');
    }

    public function chartReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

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
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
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
            'Regi. Process' => [
                'Vehi. Application',
                'Vehi. Registration',
                'HSRP',
                'Delivery',
            ],
            'Alloted' => [
                'Vehicle Alloted',
                'Accessories Alloted',
                'Chassis Alloted',
            ],
            'Sold' => [
                'Invoice'
            ],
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
            ->where('l.companyyearId', $companyyearId)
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

    public function mainBranchChartReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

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
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.branchId', 0)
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
            'Regi. Process' => [
                'Vehi. Application',
                'Vehi. Registration',
                'HSRP',
                'Delivery',
            ],
            'Alloted' => [
                'Vehicle Alloted',
                'Accessories Alloted',
                'Chassis Alloted',
            ],
            'Sold' => [
                'Invoice'
            ],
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
            ->where('l.companyyearId', $companyyearId)
            ->where('l.branchId', 0)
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

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::connection('companyDB')->table('lead')
            ->selectRaw("
                modelsId,
                variantId,
                colourId,
                COUNT(id) AS totalEnq,
                SUM(CASE WHEN leadStatus IN ('Hot','Warm','Cold','Booked') THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN leadStatus  IN ('Vehicle Alloted','Accessories Alloted','Chassis Alloted') THEN 1 ELSE 0 END) AS alloted,
                SUM(CASE WHEN leadStatus  IN ('Vehi. Application','Vehi. Registration','HSRP','Delivery') THEN 1 ELSE 0 END) AS regi_process,
                SUM(CASE WHEN leadStatus = 'Lost' THEN 1 ELSE 0 END) AS lost,
                SUM(CASE WHEN leadStatus = 'Invoice' THEN 1 ELSE 0 END) AS sold
            ")
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('modelsId', 'variantId', 'colourId');

        // STOCK SUBQUERY
        $stockSub = DB::connection('companyDB')->table('vehicleitem as vi')
            ->join('purchasedetails as pd', 'pd.vehicleitemId', '=', 'vi.id')
            ->selectRaw("
                vi.modelsId,
                vi.variantId,
                vi.colourId,
                SUM(CASE WHEN pd.inWardStatus = 1 THEN 1 ELSE 0 END) as stock
            ")
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', 0)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0)
            ->groupBy('vi.modelsId','vi.variantId','vi.colourId');

        // Transit SUBQUERY
        $transitSub = DB::connection('companyDB')->table('vehicleitem as vi')
            ->join('purchasedetails as pd', 'pd.vehicleitemId', '=', 'vi.id')
            ->selectRaw("
                vi.modelsId,
                vi.variantId,
                vi.colourId,
                SUM(CASE WHEN pd.inWardStatus = 0 THEN 1 ELSE 0 END) as transit
            ")
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', 0)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0)
            ->groupBy('vi.modelsId','vi.variantId','vi.colourId');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId', '=', 'm.id')->where('v.delete', 0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId', '=', 'v.id')->where('c.delete', 0);
            })
            ->whereNotNull('v.id')
            ->whereNotNull('c.id')
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId', '=', 'm.id')
                ->on('L.variantId', '=', 'v.id')
                ->on('L.colourId', '=', 'c.id');
            })
            ->leftJoinSub($stockSub, 'S', function($j){
                $j->on('S.modelsId', '=', 'm.id')
                ->on('S.variantId', '=', 'v.id')
                ->on('S.colourId', '=', 'c.id');
            })
            ->leftJoinSub($transitSub, 'T', function($j){
                $j->on('T.modelsId', '=', 'm.id')
                ->on('T.variantId', '=', 'v.id')
                ->on('T.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            // ->whereRaw('COALESCE(L.totalEnq, 0) > 0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.totalEnq, 0) AS totalEnq"),
                DB::raw("COALESCE(L.pending, 0) AS pending"),
                DB::raw("COALESCE(L.lost, 0) AS lost"),
                DB::raw("COALESCE(L.alloted, 0) AS alloted"),
                DB::raw("COALESCE(L.sold, 0) AS sold"),
                DB::raw("COALESCE(L.regi_process, 0) AS regi_process"),
                DB::raw("COALESCE(S.stock, 0) AS stock"),
                DB::raw("COALESCE(T.transit, 0) AS transit"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function totalQnquiryView($encryptedId){

        try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        
        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        $model = ModelItem::where('id', $variant->modelsId)->where('companyId', $companyId)->first();

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        $leadList = Lead::leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('enquirytype', 'enquirytype.id', '=', 'lead.enquirytypeId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
            ->where('lead.modelsId', $model->id)
            ->where('lead.variantId', $variant->id)
            ->where('lead.colourId', $colour->id)
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->select(
                'lead.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'useraccount.accountName',
                'city.cityName',
                'enquirytype.type as enquiryType',
                'enquirysource.source',
                'profession.professionName'
            )
            ->get();

        return view('pages.total_enquiry', compact('colourId','variantId','modelsId'));
    }

    public function getTotalEnqueryChart(Request $request)
    {
        $companyId = Session::get('companyId');
        $start = $request->startDate;
        $end   = $request->endDate;
        $colourId   = $request->colourId;

        $statusCounts = DB::connection('companyDB')->table('lead as l')
            ->select(
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END), 0) as hot"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END), 0) as warm"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END), 0) as cold"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END), 0) as booked"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus IN ('Vehicle Alloted','Accessories Alloted','Chassis Alloted') THEN 1 ELSE 0 END), 0) as alloted"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus IN ('Vehi. Application','Vehi. Registration','HSRP','Delivery') THEN 1 ELSE 0 END), 0) as regi_process"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Invoice' THEN 1 ELSE 0 END), 0) as sold"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END), 0) as lost"),
            )
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$start, $end])
            ->first();

        // ---------------------------------------
        // B) TABLE BELOW CHART – NAME + COUNT
        // ---------------------------------------
        $tableData = [
            ['status' => 'Hot', 'count' => $statusCounts->hot],
            ['status' => 'Warm', 'count' => $statusCounts->warm],
            ['status' => 'Cold', 'count' => $statusCounts->cold],
            ['status' => 'Booked', 'count' => $statusCounts->booked],
            ['status' => 'Alloted', 'count' => $statusCounts->alloted],
            ['status' => 'Sold', 'count' => $statusCounts->sold],
            ['status' => 'Lost', 'count' => $statusCounts->lost],
            ['status' => 'Regi. Process', 'count' => $statusCounts->regi_process],
        ];

        return response()->json([
            'chart' => $statusCounts,
            'table' => $tableData,
        ]);
    }

    public function getTotalEnqueryData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        // PLAIN IDs — NO decrypt
        $modelsId  = $request->modelsId;
        $variantId = $request->variantId;
        $colourId  = $request->colourId;

        if (!$modelsId || !$variantId || !$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin("$mainDb.employee as em", 'lead.salesexecutiveId', '=', 'em.id')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->where('lead.modelsId', $modelsId)
            ->where('lead.variantId', $variantId)
            ->where('lead.colourId', $colourId)
            ->whereBetween('lead.date', [$startDate, $endDate])
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.dmsEnquiryNo',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'city.cityName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'em.name as salesexecutiveName',
                DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(lead.followUpDate, '%d-%m-%Y') as followUpDate"),
                DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATEDIFF(CURDATE(), lead.date) AS dayCount"),
                'enquirysource.source',
                'profession.professionName',

                // ⭐ Conditional Status Logic
                DB::raw("
                    CASE
                        -- BASIC PENDING
                        WHEN lead.leadStatus IN ('Hot', 'Warm', 'Cold', 'Booked')
                            THEN 'Pending'

                        -- REGI. PENDING
                        WHEN lead.leadStatus IN (
                            'Vehi. Application',
                            'Vehi. Registration',
                            'HSRP',
                            'Delivery'
                        )
                            THEN 'Regi. Process'

                        -- ALLOTED
                        WHEN lead.leadStatus IN (
                            'Vehicle Alloted',
                            'Accessories Alloted',
                            'Chassis Alloted'
                        )
                            THEN 'Alloted'

                        -- SOLD
                        WHEN lead.leadStatus = 'Invoice'
                            THEN 'Sold'

                        -- LOST
                        WHEN lead.leadStatus = 'Lost'
                            THEN 'Lost'

                        -- FALLBACK
                        ELSE lead.leadStatus
                    END as status
                "),

                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function feedbackActivity()
    {

        return view('pages.feedback_activity');
    }

     public function feedbackActivityData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::connection('companyDB')->table('lead')
            ->selectRaw("
                modelsId,
                variantId,
                colourId,
                COUNT(id) AS totalEnq,
               SUM(CASE WHEN leadStatus IN ('Hot','Warm','Cold','Booked') THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN leadStatus = 'Lost' THEN 1 ELSE 0 END) AS lost,
                SUM(CASE WHEN leadStatus  IN ('Vehicle Alloted','Accessories Alloted','Chassis Alloted') THEN 1 ELSE 0 END) AS alloted,
                SUM(CASE WHEN leadStatus  IN ('Vehi. Application','Vehi. Registration','HSRP','Delivery') THEN 1 ELSE 0 END) AS regi_process,
                SUM(CASE WHEN leadStatus = 'Invoice' THEN 1 ELSE 0 END) AS sold
            ")
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->groupBy('modelsId', 'variantId', 'colourId');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId', '=', 'm.id')->where('v.delete', 0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId', '=', 'v.id')->where('c.delete', 0);
            })
            ->whereNotNull('v.id')
            ->whereNotNull('c.id')
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId', '=', 'm.id')
                ->on('L.variantId', '=', 'v.id')
                ->on('L.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->whereRaw('COALESCE(L.totalEnq, 0) > 0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.totalEnq, 0) AS totalEnq"),
                DB::raw("COALESCE(L.pending, 0) AS pending"),
                DB::raw("COALESCE(L.lost, 0) AS lost"),
                DB::raw("COALESCE(L.alloted, 0) AS alloted"),
                DB::raw("COALESCE(L.sold, 0) AS sold"),
                DB::raw("COALESCE(L.regi_process, 0) AS regi_process"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function feedbackActivitySold($encryptedId)
    {
         try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.feedback_activity_sold', compact('colourId','variantId','modelsId'));
    }

    public function feedbackActivityChartSold(Request $request)
    {
        $companyId = Session::get('companyId');
        $start = $request->startDate;
        $end   = $request->endDate;
        $colourId   = $request->colourId;

        // ---------------------------------------
        // A) FEEDBACK STATUS WISE COUNTS FOR CHART
        // ---------------------------------------

        $latestFeedback = DB::connection('companyDB')->table('leadfeedback')
        ->select(
            'leadfeedback.*',
            DB::raw("ROW_NUMBER() OVER (PARTITION BY leadId ORDER BY id DESC) as rn")
        );

        $statusCounts = DB::connection('companyDB')->table('lead as l')
            ->leftJoinSub($latestFeedback, 'lf', function($join) {
                $join->on('l.id', '=', 'lf.leadId')
                    ->where('lf.rn', '=', 1); // ONLY LAST FEEDBACK RECORD
            })
            ->select(
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Delivery Experience' THEN 1 ELSE 0 END), 0) as deliveryExperience"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Sales Executive Feedback' THEN 1 ELSE 0 END), 0) as salesExecutive"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Vehicle Experience' THEN 1 ELSE 0 END), 0) as vehicleExperience"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Showroom Experience' THEN 1 ELSE 0 END), 0) as showroomExperience"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Documentation & Finance Experience' THEN 1 ELSE 0 END), 0) as documentation"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Overall Satisfaction' THEN 1 ELSE 0 END), 0) as overallSatisfaction"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Additional Inputs' THEN 1 ELSE 0 END), 0) as additionalInputs"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback IS NULL OR lf.feedback='' THEN 1 ELSE 0 END), 0) as pending")
            )
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->where('l.delete', false)
            ->where('l.leadStatus', 'Invoice')
            ->whereBetween('l.date', [$start, $end])
            ->first();

        // ---------------------------------------
        // B) TABLE BELOW CHART – NAME + COUNT
        // ---------------------------------------
        $tableData = [
            ['status' => 'Delivery Experience', 'count' => $statusCounts->deliveryExperience],
            ['status' => 'Sales Executive Feedback', 'count' => $statusCounts->salesExecutive],
            ['status' => 'Vehicle Experience', 'count' => $statusCounts->vehicleExperience],
            ['status' => 'Showroom Experience', 'count' => $statusCounts->showroomExperience],
            ['status' => 'Documentation & Finance Experience', 'count' => $statusCounts->documentation],
            ['status' => 'Overall Satisfaction', 'count' => $statusCounts->overallSatisfaction],
            ['status' => 'Additional Inputs', 'count' => $statusCounts->additionalInputs],
            ['status' => 'Pending', 'count' => $statusCounts->pending],
        ];

        return response()->json([
            'chart' => $statusCounts,
            'table' => $tableData,
        ]);
    }

    public function feedbackActivitySoldData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            // Conditional Join for Created By
            ->leftJoin("$mainDb.company as com", function ($join) {
                $join->on('com.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', '=', 'Super Admin');
            })
            ->leftJoin("$mainDb.employee as emp", function ($join) {
                $join->on('emp.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', '!=', 'Super Admin');
            })
            ->leftJoin(DB::raw("
                (
                    SELECT lf1.*
                    FROM leadfeedback lf1
                    JOIN (
                        SELECT leadId, MAX(id) AS maxId
                        FROM leadfeedback
                        GROUP BY leadId
                    ) lf2 ON lf1.id = lf2.maxId
                ) AS lf
            "), function ($join) {
                $join->on('lf.leadId', '=', 'lead.id')
                    ->where('lf.callResponse', '=', 'Connected');
            })
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->where('lead.leadStatus', 'Invoice')
            ->where('lead.colourId', $colourId)
            ->whereBetween('lead.date', [$startDate, $endDate])
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.dmsEnquiryNo',
                'lead.callResponse',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'useraccount.address1',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                DB::raw('COALESCE(com.companyName, emp.name) as createdByName'),
                DB::raw("IFNULL(DATE_FORMAT(useraccount.birthDate, '%d-%m-%Y'), '') as birthDate"),
                DB::raw("IFNULL(DATE_FORMAT(booking.invoiceDate, '%d-%m-%Y'), '') as invoiceDate"),
                DB::raw("DATE_FORMAT(lead.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),

                DB::raw("IFNULL(booking.invoiceNo, '') as invoiceNo"),
                DB::raw("IFNULL(lf.feedback, '') as feedback"),
                DB::raw("IFNULL(lf.subFeedback, '') as subFeedback"),
                DB::raw("IFNULL(lf.callResponse, 'New') as feedbackCallResponse"),
                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function feedbackActivityAlloted($encryptedId)
    {
         try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.feedback_activity_alloted', compact('colourId','variantId','modelsId'));
    }

    public function feedbackActivityAllotedData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $colourId  = $request->colourId;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            // Conditional Join for Created By
            ->leftJoin("$mainDb.company as com", function ($join) {
                $join->on('com.id', '=', 'booking.createdBy')
                    ->where('booking.createdType', '=', 'Super Admin');
            })
            ->leftJoin("$mainDb.employee as emp", function ($join) {
                $join->on('emp.id', '=', 'booking.createdBy')
                    ->where('booking.createdType', '!=', 'Super Admin');
            })
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->whereIn('lead.leadStatus', ['Vehicle Alloted','Accessories Alloted','Chassis Alloted',])
            ->where('lead.colourId', $colourId)
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.dmsEnquiryNo',
                'lead.callResponse',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'useraccount.address1',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'booking.policyNo',
                'booking.nomineeName',
                'purchasedetails.chassisNo',
                DB::raw('COALESCE(com.companyName, emp.name) as createdByName'),
                DB::raw("IFNULL(DATE_FORMAT(useraccount.birthDate, '%d-%m-%Y'), '') as birthDate"),
                DB::raw("IFNULL(DATE_FORMAT(booking.orderDate, '%d-%m-%Y'), '') as orderDate"),
                DB::raw("DATE_FORMAT(lead.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),

                DB::raw("IFNULL(booking.orderCode, '') as orderCode"),
                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function feedbackActivityLost($encryptedId)
    {
         try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.feedback_activity_lost', compact('colourId','variantId','modelsId'));
    }

     public function feedbackActivityChartLost(Request $request)
    {
        $companyId = Session::get('companyId');
        $start = $request->startDate;
        $end   = $request->endDate;
        $colourId   = $request->colourId;

        // ---------------------------------------
        // A) FEEDBACK STATUS WISE COUNTS FOR CHART
        // ---------------------------------------

        $latestFeedback = DB::connection('companyDB')->table('leadfeedback')
        ->select(
            'leadfeedback.*',
            DB::raw("ROW_NUMBER() OVER (PARTITION BY leadId ORDER BY id DESC) as rn")
        );

        $statusCounts = DB::connection('companyDB')->table('lead as l')
            ->leftJoinSub($latestFeedback, 'lf', function($join) {
                $join->on('l.id', '=', 'lf.leadId')
                    ->where('lf.rn', '=', 1); // ONLY LAST FEEDBACK RECORD
            })
            ->select(
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Sales/Enquiry Related' THEN 1 ELSE 0 END), 0) as salesRelated"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Finance Related' THEN 1 ELSE 0 END), 0) as financeRelated"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Product Related' THEN 1 ELSE 0 END), 0) as productRelated"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Service/After-Sales Related' THEN 1 ELSE 0 END), 0) as serviceRelated"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Customer Decision Related' THEN 1 ELSE 0 END), 0) as customerRelated"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback = 'Other Reasons' THEN 1 ELSE 0 END), 0) as otherReasons"),
                DB::raw("COALESCE(SUM(CASE WHEN lf.feedback IS NULL OR lf.feedback='' THEN 1 ELSE 0 END), 0) as pending")
            )
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->where('l.delete', false)
            ->where('l.leadStatus', 'Lost')
            ->whereBetween('l.date', [$start, $end])
            ->first();

        // ---------------------------------------
        // B) TABLE BELOW CHART – NAME + COUNT
        // ---------------------------------------
        $tableData = [
            ['status' => 'Sales/Enquiry Related', 'count' => $statusCounts->salesRelated],
            ['status' => 'Finance Related', 'count' => $statusCounts->financeRelated],
            ['status' => 'Product Related', 'count' => $statusCounts->productRelated],
            ['status' => 'Service/After-Sales Related', 'count' => $statusCounts->serviceRelated],
            ['status' => 'Customer Decision Related', 'count' => $statusCounts->customerRelated],
            ['status' => 'Other Reasons', 'count' => $statusCounts->otherReasons],
            ['status' => 'Pending', 'count' => $statusCounts->pending],
        ];

        return response()->json([
            'chart' => $statusCounts,
            'table' => $tableData,
        ]);
    }

    public function feedbackActivityLostdData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            ->leftJoin(DB::raw("
                (
                    SELECT lf1.*
                    FROM leadfeedback lf1
                    JOIN (
                        SELECT leadId, MAX(id) AS maxId
                        FROM leadfeedback
                        GROUP BY leadId
                    ) lf2 ON lf1.id = lf2.maxId
                ) AS lf
            "), 'lf.leadId', '=', 'lead.id')
            // Conditional Join for Created By
            ->leftJoin("$mainDb.company as com", function ($join) {
                $join->on('com.id', '=', 'lf.createdBy')
                    ->where('lf.createdType', '=', 'Super Admin');
            })
            ->leftJoin("$mainDb.employee as emp", function ($join) {
                $join->on('emp.id', '=', 'lf.createdBy')
                    ->where('lf.createdType', '!=', 'Super Admin');
            })
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->where('lead.leadStatus', 'Lost')
            ->where('lead.colourId', $colourId)
            ->whereBetween('lead.date', [$startDate, $endDate])
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.dmsEnquiryNo',
                'lead.callResponse',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'useraccount.address1',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                DB::raw("IFNULL(DATE_FORMAT(useraccount.birthDate, '%d-%m-%Y'), '') as birthDate"),
                DB::raw("DATE_FORMAT(lead.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),

                DB::raw("IFNULL(COALESCE(com.companyName, emp.name), '') as createdByName"),
                DB::raw("IFNULL(lf.createdType, '') as createdType"),
                DB::raw("IFNULL(lf.feedback, '') as feedback"),
                DB::raw("IFNULL(lf.subFeedback, '') as subFeedback"),
                DB::raw("
                    CASE 
                        WHEN lf.callResponse = 'Connected' THEN 'Completed'
                        ELSE 'Pending'
                    END as feedbackStatus
                "),
                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function feedbackActivityPending($encryptedId)
    {
         try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.feedback_activity_pending', compact('colourId','variantId','modelsId'));
    }

    public function feedbackActivityChartPending(Request $request)
    {
        $companyId = Session::get('companyId');
        $start = $request->startDate;
        $end   = $request->endDate;
        $colourId   = $request->colourId;

        $statusCounts = DB::connection('companyDB')->table('lead as l')
            ->select(
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END), 0) as hot"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END), 0) as warm"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END), 0) as cold"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END), 0) as booked"),
            )
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->where('l.delete', false)
            ->whereIn('l.leadStatus', ['Hot', 'Warm', 'Cold', 'Booked'])
            ->whereBetween('l.date', [$start, $end])
            ->first();

        // ---------------------------------------
        // B) TABLE BELOW CHART – NAME + COUNT
        // ---------------------------------------
        $tableData = [
            ['status' => 'Hot', 'count' => $statusCounts->hot],
            ['status' => 'Warm', 'count' => $statusCounts->warm],
            ['status' => 'Cold', 'count' => $statusCounts->cold],
            ['status' => 'Booked', 'count' => $statusCounts->booked],
        ];

        return response()->json([
            'chart' => $statusCounts,
            'table' => $tableData,
        ]);
    }

    public function feedbackActivityPendingData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $modelsId  = $request->modelsId;
        $variantId = $request->variantId;
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$modelsId || !$variantId || !$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin("$mainDb.employee as em", 'lead.salesexecutiveId', '=', 'em.id')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->whereIn('lead.leadStatus', ['Hot', 'Warm', 'Cold', 'Booked'])
            ->where('lead.modelsId', $modelsId)
            ->where('lead.variantId', $variantId)
            ->where('lead.colourId', $colourId)
            ->whereBetween('lead.date', [$startDate, $endDate])
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.dmsEnquiryNo',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'city.cityName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'em.name as salesexecutiveName',
                DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(lead.followUpDate, '%d-%m-%Y') as followUpDate"),
                DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATEDIFF(CURDATE(), lead.date) AS dayCount"),
                'enquirysource.source',
                'profession.professionName',

                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function feedbackActivityProcess($encryptedId)
    {
         try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.feedback_activity_process', compact('colourId','variantId','modelsId'));
    }

    public function feedbackActivityChartProcess(Request $request)
    {
        $companyId = Session::get('companyId');
        $start = $request->startDate;
        $end   = $request->endDate;
        $colourId   = $request->colourId;

        $statusCounts = DB::connection('companyDB')->table('lead as l')
            ->select(
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Vehi. Application' THEN 1 ELSE 0 END), 0) as vehiApplication"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Vehi. Registration' THEN 1 ELSE 0 END), 0) as vehiRegistration"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'HSRP' THEN 1 ELSE 0 END), 0) as hsrp"),
                DB::raw("COALESCE(SUM(CASE WHEN l.leadStatus = 'Delivery' THEN 1 ELSE 0 END), 0) as delivery"),
            )
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->where('l.delete', false)
            ->whereIn('l.leadStatus', ['Vehi. Application', 'Vehi. Registration', 'HSRP', 'Delivery'])
            ->whereBetween('l.date', [$start, $end])
            ->first();

        // ---------------------------------------
        // B) TABLE BELOW CHART – NAME + COUNT
        // ---------------------------------------
        $tableData = [
            ['status' => 'Vehi. Application', 'count' => $statusCounts->vehiApplication],
            ['status' => 'Vehi. Registration', 'count' => $statusCounts->vehiRegistration],
            ['status' => 'HSRP', 'count' => $statusCounts->hsrp],
            ['status' => 'Delivery', 'count' => $statusCounts->delivery],
        ];

        return response()->json([
            'chart' => $statusCounts,
            'table' => $tableData,
        ]);
    }

    public function feedbackActivityProcessData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $modelsId  = $request->modelsId;
        $variantId = $request->variantId;
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$modelsId || !$variantId || !$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            ->leftJoin("$mainDb.employee as em", 'lead.salesexecutiveId', '=', 'em.id')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->whereIn('lead.leadStatus', ['Vehi. Application', 'Vehi. Registration', 'HSRP', 'Delivery'])
            ->where('lead.modelsId', $modelsId)
            ->where('lead.variantId', $variantId)
            ->where('lead.colourId', $colourId)
            ->whereBetween('lead.date', [$startDate, $endDate])
            ->select([
                'lead.id',
                'lead.quotationNo',
                'lead.dmsEnquiryNo',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'city.cityName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'em.name as salesexecutiveName',
                DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(lead.followUpDate, '%d-%m-%Y') as followUpDate"),
                DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATEDIFF(CURDATE(), lead.date) AS dayCount"),
                'enquirysource.source',
                'profession.professionName',
                'purchasedetails.chassisNo',
                'booking.invoiceNo',
                DB::raw("DATE_FORMAT(booking.invoiceDate, '%d-%m-%Y') as invoiceDate"),

                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function birthdayReport()
    {
        $companyId = Session::get('companyId');

        return view('pages.birthday_report');
    }

    public function birthdayReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $filterType = $request->filterType; // all | upcoming

        // base query: join with category to get categoryName
        $base = DB::connection('companyDB')->table('useraccount as ua')
            ->leftJoin("$mainDb.group as g", 'ua.groupId', '=', 'g.id')
            ->leftJoin("$mainDb.city as c", 'ua.cityId', '=', 'c.id')
            ->leftJoin("$mainDb.city as t", 'ua.talukaId', '=', 't.id')
            ->leftJoin("$mainDb.city as d", 'ua.districtId', '=', 'd.id')
            ->leftJoin("$mainDb.state as s", 'ua.stateId', '=', 's.id')
            ->select([
                'ua.id',
                'ua.accountName',
                'ua.pincode',
                'g.groupName',
                'c.cityName',
                't.cityName as talukaName',
                'd.cityName as districtName',
                's.stateName',
                'ua.mobileNo',
                'ua.aadharCardNo',
                'ua.panNo',
                DB::raw("DATE_FORMAT(ua.birthDate, '%d-%m-%Y') as birthDate"),
            ])
            ->where('ua.companyId', $companyId)
            ->whereNotNull('ua.birthDate')
            ->where('ua.delete', false);

            /* --------------------------------------------
            | Upcoming Filter (Today → Next 7 days)
            -------------------------------------------- */
            if ($filterType == 'upcoming') {

                $today = now()->format('m-d');
                $weekAhead = now()->addDays(7)->format('m-d');

                if ($today <= $weekAhead) {

                    $base->whereRaw("DATE_FORMAT(ua.birthDate, '%m-%d') BETWEEN ? AND ?", [$today, $weekAhead]);

                } else {

                    $base->where(function($q) use ($today, $weekAhead) {
                        $q->whereRaw("DATE_FORMAT(ua.birthDate, '%m-%d') >= ?", [$today])
                        ->orWhereRaw("DATE_FORMAT(ua.birthDate, '%m-%d') <= ?", [$weekAhead]);
                    });
                }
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
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'ua.id', 1=>'ua.accountName', 2=>'g.groupName', 3=>'c.cityName', 4=>'s.stateName',5=>'address1'];
        $orderBy = $columnsMap[$orderIndex] ?? 'ua.id';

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
                'talukaName' => $r->talukaName ?? '',
                'districtName' => $r->districtName ?? '',
                'mobileNo' => $r->mobileNo ?? '',
                'pincode' => $r->pincode ?? '',
                'birthDate' => $r->birthDate ?? '',
                'aadharCardNo' => $r->aadharCardNo ?? '',
                'panNo' => $r->panNo ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function hypothicationReport()
    {
        $companyId = Session::get('companyId');

        return view('pages.hypothication_report');
    }

    public function hypothicationChartReportData(Request $request)
    {
        $companyId = Session::get('companyId');

        $start = $request->startDate;
        $end   = $request->endDate;
        $status = $request->status ?? null; // Hot, Warm, Cold, Booked, Sold, Lost

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->leftJoin('booking as b', 'b.leadId', 'l.id')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->where('l.financeId', '!=', '0')
            ->where('l.financeAmount', '!=', '0')
            ->where('l.marginMoney', '!=', '0')
            ->whereNotNull('b.id')
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        return response()->json([
            'chart' => $chartData,
        ]);
    }

    public function hypothicationReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->selectRaw("
                l.modelsId,
                l.variantId,
                l.colourId,
                COUNT(l.id) AS totalEnq
            ")
            ->where('l.companyId', $companyId)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('l.delete', 0)
            ->where('l.financeId', '!=', '0')
            ->where('l.financeAmount', '!=', '0')
            ->where('l.marginMoney', '!=', '0')
            ->whereNotNull('b.id') // only leads that have bookings
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId', '=', 'm.id')->where('v.delete', 0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId', '=', 'v.id')->where('c.delete', 0);
            })
            ->whereNotNull('v.id')
            ->whereNotNull('c.id')
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId', '=', 'm.id')
                ->on('L.variantId', '=', 'v.id')
                ->on('L.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->whereRaw('COALESCE(L.totalEnq, 0) > 0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.totalEnq, 0) AS totalEnq"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function hypothicationDetailsReport($encryptedId){

        try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.hypothication_details_report', compact('colourId','variantId','modelsId'));
    }

    public function hypothicationDetailsReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin("$mainDb.company as cm", 'cm.id', '=', 'l.createdBy')
            ->leftJoin('useraccount as fua', 'fua.id', '=', 'l.financeId')
            ->leftJoin('banker as bn', 'bn.id', '=', 'l.bankerId')
            ->whereNotNull('b.id')
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('l.delete', 0)
            ->where('l.financeId', '!=', '0')
            ->where('l.financeAmount', '!=', '0')
            ->where('l.marginMoney', '!=', '0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'l.financeAmount',
                'l.emiAmount',
                'l.tenureInMonth',
                'l.marginMoney',
                'l.loanROI',
                'l.apronCharge',
                'ua.accountName',
                'ua.mobileNo',
                'cm.companyName',
                'fua.accountName as financeName',
                'bn.bankerName',
                'b.discount',
                'b.invoiceAmount',
                'b.totalAmount',
                'b.vslNo',
                'b.invoiceNo',
                DB::raw("DATE_FORMAT(b.vslDate, '%d-%m-%Y') as vslDate"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('fua.accountName', 'like', "%{$search}%")
                ->orWhere('bn.bankerName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function exchangeReport()
    {
        return view('pages.exchange_report');
    }

    public function exchangeChartReportData(Request $request)
    {
        $companyId = Session::get('companyId');

        $start = $request->startDate;
        $end   = $request->endDate;
        $status = $request->status ?? null; // Hot, Warm, Cold, Booked, Sold, Lost

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->leftJoin('booking as b', 'b.leadId', 'l.id')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->where('l.existingCustomerModel', '!=', '')
            ->where('l.existingCustomerVariant', '!=', '')
            ->whereNotNull('b.id')
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        return response()->json([
            'chart' => $chartData,
        ]);
    }

    public function exchangeReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->selectRaw("
                l.modelsId,
                l.variantId,
                l.colourId,
                COUNT(l.id) AS totalEnq
            ")
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('l.existingCustomerModel', '!=', '')
            ->where('l.existingCustomerVariant', '!=', '')
            ->whereNotNull('b.id') // only leads that have bookings
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId', '=', 'm.id')->where('v.delete', 0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId', '=', 'v.id')->where('c.delete', 0);
            })
            ->whereNotNull('v.id')
            ->whereNotNull('c.id')
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId', '=', 'm.id')
                ->on('L.variantId', '=', 'v.id')
                ->on('L.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->whereRaw('COALESCE(L.totalEnq, 0) > 0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.totalEnq, 0) AS totalEnq"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function exchangeDetailsReport($encryptedId){

        try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.exchange_details_report', compact('colourId','variantId','modelsId'));
    }

    public function exchangeDetailsReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin("$mainDb.company as cm", 'cm.id', '=', 'l.createdBy')
            ->whereNotNull('b.id')
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('l.delete', 0)
            ->where('l.existingCustomerModel', '!=', '')
            ->where('l.existingCustomerVariant', '!=', '')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'l.existingCustomerModel',
                'l.existingCustomerVariant',
                'l.existingVehicleYear',
                'l.customerExpectedPrice',
                'l.marketPrice',
                'l.exchangeBonus',
                'l.smiplShares',
                'l.dealerShares',
                'l.valueAddAccessories',
                'l.insurance',
                'l.totalValue',
                'ua.accountName',
                'ua.mobileNo',
                'cm.companyName',
                'b.discount',
                'b.invoiceAmount',
                'b.totalAmount',
                'b.vslNo',
                'b.invoiceNo',
                DB::raw("DATE_FORMAT(b.vslDate, '%d-%m-%Y') as vslDate"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('f.financeName', 'like', "%{$search}%")
                ->orWhere('bn.bankerName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function insuranceReport()
    {
        return view('pages.insurance_report');
    }

    public function insuranceChartReportData(Request $request)
    {
        $companyId = Session::get('companyId');

        $start = $request->startDate;
        $end   = $request->endDate;
        $status = $request->status ?? null; // Hot, Warm, Cold, Booked, Sold, Lost

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->leftJoin('booking as b', 'b.leadId', 'l.id')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->where('l.insuranceVariant', '!=', 0)
            ->whereNotNull('b.id')
            ->whereNotNull('b.invoiceDate')
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        return response()->json([
            'chart' => $chartData,
        ]);
    }

    public function insuranceReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->selectRaw("
                l.modelsId,
                l.variantId,
                l.colourId,
                COUNT(l.id) AS totalEnq
            ")
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('l.insuranceVariant', '!=', 0)
            ->whereNotNull('b.id') // only leads that have bookings
            ->whereNotNull('b.invoiceDate')
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId', '=', 'm.id')->where('v.delete', 0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId', '=', 'v.id')->where('c.delete', 0);
            })
            ->whereNotNull('v.id')
            ->whereNotNull('c.id')
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId', '=', 'm.id')
                ->on('L.variantId', '=', 'v.id')
                ->on('L.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->whereRaw('COALESCE(L.totalEnq, 0) > 0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.totalEnq, 0) AS totalEnq"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function insuranceDetailsReport($encryptedId){

        try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $colour = Colour::where('id', $colourId)->where('companyId', $companyId)->first();
        $variantId = $colour->variantId;

        $variant = Variant::where('id', $colour->variantId)->where('companyId', $companyId)->first();
        $modelsId = $variant->modelsId;

        return view('pages.insurance_details_report', compact('colourId','variantId','modelsId'));
    }

    public function insuranceDetailsReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');
        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin("$mainDb.company as cm", 'cm.id', '=', 'l.createdBy')
            ->whereNotNull('b.id')
            ->whereNotNull('b.invoiceDate')
            ->where('l.companyId', $companyId)
            ->where('l.colourId', $colourId)
            ->where('l.delete', 0)
            ->whereBetween('l.date', [$startDate, $endDate])
            ->where('l.insuranceVariant', '!=', 0)
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'l.insuranceVariantAmount',
                'ua.accountName',
                'ua.mobileNo',
                'cm.companyName',
                'pd.chassisNo',
                'b.policyNo',
                'b.nomineeName',
                'b.relationNominee',
                'b.invoiceAmount',
                'b.invoiceNo',
                'b.insuranceType',
                'b.company',
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("DATE_FORMAT(b.validity, '%d-%m-%Y') as validity"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function duePaymentReport()
    {
        return view('pages.due_payment_report');
    }

    public function duePaymentReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        /* ---------------------------------
        PURCHASE QUERY
        --------------------------------- */
        $purchaseQuery = DB::connection('companyDB')->table('purchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->where('p.companyId', $companyId)
            ->where('p.delete', 0)
            ->select([
                'ua.accountName',
                'ua.mobileNo',
                'p.billNo',
                'p.purchaseBillNo',
                'p.groundTotal',
                DB::raw("'Vehicle' as purchaseType"),
                DB::raw("DATE(p.dueDate) as dueDateRaw"),
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.purchaseDate, '%d-%m-%Y') as purchaseDate"),
                DB::raw("DATE_FORMAT(p.dueDate, '%d-%m-%Y') as dueDate"),
            ]);

        /* ---------------------------------
        ACCESSORIES PURCHASE QUERY
        --------------------------------- */
        $accessoriesQuery = DB::connection('companyDB')->table('accessoriesipurchase as ap')
            ->leftJoin('useraccount as ua', 'ap.useraccountId', '=', 'ua.id')
            ->where('ap.companyId', $companyId)
            ->where('ap.delete', 0)
            ->select([
                'ua.accountName',
                'ua.mobileNo',
                'ap.billNo',
                'ap.purchaseBillNo',
                'ap.groundTotal',
                DB::raw("'Accessories' as purchaseType"),
                DB::raw("DATE(ap.dueDate) as dueDateRaw"),
                DB::raw("DATE_FORMAT(ap.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(ap.purchaseDate, '%d-%m-%Y') as purchaseDate"),
                DB::raw("DATE_FORMAT(ap.dueDate, '%d-%m-%Y') as dueDate"),
            ]);

        /* ---------------------------------
        DATE FILTER (APPLIED TO BOTH)
        --------------------------------- */
        if ($startDate && $endDate) {
            $purchaseQuery->whereBetween('p.dueDate', [$startDate, $endDate]);
            $accessoriesQuery->whereBetween('ap.dueDate', [$startDate, $endDate]);
        }

        /* ---------------------------------
        UNION BOTH
        --------------------------------- */
        $unionQuery = $purchaseQuery->unionAll($accessoriesQuery);

        $finalQuery = DB::connection('companyDB')->query()->fromSub($unionQuery, 't');

        /* ---------------------------------
        SEARCH
        --------------------------------- */
        if (!empty($search)) {
            $finalQuery->where(function ($q) use ($search) {
                $q->where('accountName', 'like', "%{$search}%")
                ->orWhere('mobileNo', 'like', "%{$search}%")
                ->orWhere('purchaseBillNo', 'like', "%{$search}%")
                ->orWhere('billNo', 'like', "%{$search}%");
            });
        }

        /* ---------------------------------
        COUNTS
        --------------------------------- */
        $recordsFiltered = $finalQuery->count();

        $data = $finalQuery
            ->orderBy('dueDateRaw', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $recordsTotal =
            DB::connection('companyDB')->table('purchase')->where('companyId', $companyId)->where('delete', 0)->count()
            +
            DB::connection('companyDB')->table('accessoriesipurchase')->where('companyId', $companyId)->where('delete', 0)->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function enquiryStatusReport()
    {
        return view('pages.enquiry_status_report');
    }

    public function enquiryStatusReportChart(Request $request)
    {
        $companyId = Session::get('companyId');

        $start  = $request->startDate;
        $end    = $request->endDate;
        $status = $request->status ?? null;

        /*
        |--------------------------------------------------------------------------
        | A) CHART — ENQUIRY STATUS
        |--------------------------------------------------------------------------
        */
        $chart = DB::connection('companyDB')->table('lead')
            ->select(
                'enquiryStatus',
                DB::raw('COUNT(*) as total')
            )
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->whereBetween('date', [$start, $end])
            ->groupBy('enquiryStatus')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('enquiryStatus'),
            'values' => $chart->pluck('total'),
        ];

        /*
        |--------------------------------------------------------------------------
        | B) MODEL ANALYSIS — ENQUIRY STATUS WISE ✅
        |--------------------------------------------------------------------------
        */
        $modelAnalysis = DB::connection('companyDB')->table('lead as l')
            ->select(
                'l.enquiryStatus',

                DB::raw("COUNT(*) as total"),

                // STATUS COUNTS
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hot"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warm"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as booked"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END) as lost"),

                // REGI PENDING (MULTI STATUS)
                DB::raw("
                    SUM(CASE 
                        WHEN l.leadStatus IN ('Vehi. Application','Vehi. Registration','HSRP','Delivery') 
                        THEN 1 ELSE 0 END
                    ) as regi_process
                "),

                // ALLOTED (MULTI STATUS)
                DB::raw("
                    SUM(CASE 
                        WHEN l.leadStatus IN ('Vehicle Alloted','Accessories Alloted','Chassis Alloted') 
                        THEN 1 ELSE 0 END
                    ) as alloted
                "),

                // SOLD
                DB::raw("
                    SUM(CASE 
                        WHEN l.leadStatus = 'Invoice' 
                        THEN 1 ELSE 0 END
                    ) as sold
                ")
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->whereBetween('l.date', [$start, $end])
            ->groupBy('l.enquiryStatus')
            ->get()
            ->map(function ($row) use ($status) {

                if ($status && isset($statusMap[$status])) {

                    // column name mapping
                    $columnMap = [
                        'Regi. Process' => 'regi_process',
                        'Alloted'       => 'alloted',
                        'Sold'          => 'sold',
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

        /*
        |--------------------------------------------------------------------------
        | FOOTER TOTAL
        |--------------------------------------------------------------------------
        */
        $footer = [
            'total' => $modelAnalysis->sum('total'),
        ];

        if ($status) {
            $columnMap = [
                'Regi. Process' => 'regi_process',
                'Alloted'       => 'alloted',
                'Sold'          => 'sold',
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

    public function enquiryStatusReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        $baseQuery = DB::connection('companyDB')->table('lead')
        ->selectRaw("
            enquiryStatus,

            COUNT(id) AS totalEnq,

            SUM(CASE WHEN leadStatus IN ('Hot','Warm','Cold','Booked') THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN leadStatus = 'Lost' THEN 1 ELSE 0 END) AS lost,
            SUM(CASE WHEN leadStatus  IN ('Vehicle Alloted','Accessories Alloted','Chassis Alloted') THEN 1 ELSE 0 END) AS alloted,
            SUM(CASE WHEN leadStatus  IN ('Vehi. Application','Vehi. Registration','HSRP','Delivery') THEN 1 ELSE 0 END) AS regi_process,
            SUM(CASE WHEN leadStatus = 'Invoice' THEN 1 ELSE 0 END) AS sold
        ")
        ->where('companyId', $companyId)
        ->where('delete', 0)
        ->whereBetween('date', [$startDate, $endDate])
        ->groupBy('enquiryStatus');

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('enquiryStatus', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt source ID for each row
        foreach ($data as $row) {
            $row->encryptedEnquiryStatus = Crypt::encryptString((string) $row->enquiryStatus);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function enquiryStatusDetailsReport($type, $encryptedEnquiryStatus)
    {
        try {
            $enquiryStatus = Crypt::decryptString($encryptedEnquiryStatus);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid status'], 404);
        }

        $type = ucfirst(strtolower($type)); // Alloted | Sold | Lost

        if (! in_array($type, ['Pending','Alloted', 'Sold', 'Regi-process', 'Lost'])) {
            abort(404);
        }

        return view('pages.enquiry_status_details', compact('enquiryStatus','type'));
    }

    public function enquiryStatusDetailsReportChart(Request $request)
    {
        $companyId = Session::get('companyId');

        $enquiryStatus = $request->enquiryStatus;   // e.g. Finance Loan Process
        $type          = $request->type;            // Pending / Lost / Sold / Alloted
        $start         = $request->startDate;
        $end           = $request->endDate;

        $chartQuery = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',
                DB::raw('COUNT(*) as total')
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->where('l.enquiryStatus', $enquiryStatus)
            ->whereBetween('l.date', [$start, $end]);

        /*
        |--------------------------------------------------------------------------
        | TYPE CONDITION
        |--------------------------------------------------------------------------
        */
        if ($type === 'Pending') {
            $chartQuery->whereIn('l.leadStatus', [
                'Hot',
                'Warm',
                'Cold',
                'Booked'
            ]);
         } else if($type === 'Alloted'){
             $chartQuery->whereIn('l.leadStatus', [
                'Vehicle Alloted',
                'Accessories Alloted',
                'Chassis Alloted'
            ]);
        } else if($type === 'Regi-process'){
             $chartQuery->whereIn('l.leadStatus', [
                'Vehi. Application',
                'Vehi. Registration',
                'HSRP',
                'Delivery'
            ]);
        } else {
            $chartQuery->where('l.leadStatus', $type);
        }

        $chart = $chartQuery
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total'),
        ];

        return response()->json([
            'chart' => $chartData,
        ]);
    }

    public function getEnquiryStatusDetailsReportData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $enquiryStatus = $request->enquiryStatus;
        $type          = $request->type;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$enquiryStatus) {
            return response()->json(['error' => 'Invalid status'], 422);
        }

        // DataTable inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY
        |--------------------------------------------------------------------------
        */

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');
        
        $baseQuery = DB::connection('companyDB')->table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->leftJoin("$mainDb.employee as em", 'lead.salesexecutiveId', '=', 'em.id')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->whereBetween('lead.date', [$startDate, $endDate])
            ->where('lead.enquiryStatus', $enquiryStatus);

        /*
        |--------------------------------------------------------------------------
        | SAME PENDING CONDITION AS CHART
        |--------------------------------------------------------------------------
        */

         if ($type === 'Pending') {
            $baseQuery->whereIn('lead.leadStatus', [
                'Hot',
                'Warm',
                'Cold',
                'Booked'
            ]);
         } else if($type === 'Alloted'){
             $baseQuery->whereIn('lead.leadStatus', [
                'Vehicle Alloted',
                'Accessories Alloted',
                'Chassis Alloted'
            ]);
        } else if($type === 'Regi-process'){
             $baseQuery->whereIn('lead.leadStatus', [
                'Vehi. Application',
                'Vehi. Registration',
                'HSRP',
                'Delivery'
            ]);
        } else {
            $baseQuery->where('lead.leadStatus', $type);
        }

        /*
        |--------------------------------------------------------------------------
        | SELECT
        |--------------------------------------------------------------------------
        */
        $baseQuery->select([
            'lead.id',
            'lead.quotationNo',
            'lead.dmsEnquiryNo',
            'useraccount.accountName',
            'useraccount.mobileNo',
            'city.cityName',
            'models.modelName',
            'variant.variantName',
            'colour.colourName',
            'em.name as salesexecutiveName',
            DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
            DB::raw("DATE_FORMAT(lead.followUpDate, '%d-%m-%Y') as followUpDate"),
            DB::raw("DATE_FORMAT(lead.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            DB::raw("DATEDIFF(CURDATE(), lead.date) AS dayCount"),
            'enquirysource.source',
            'profession.professionName',

            // Display-friendly status
            DB::raw("
                CASE
                    -- BASIC PENDING
                    WHEN lead.leadStatus IN ('Hot', 'Warm', 'Cold', 'Booked')
                        THEN 'Pending'

                    -- REGI. PENDING
                    WHEN lead.leadStatus IN (
                        'Vehi. Application',
                        'Vehi. Registration',
                        'HSRP',
                        'Delivery'
                    )
                        THEN 'Regi. Process'

                    -- ALLOTED
                    WHEN lead.leadStatus IN (
                        'Vehicle Alloted',
                        'Accessories Alloted',
                        'Chassis Alloted'
                    )
                        THEN 'Alloted'

                    -- SOLD
                    WHEN lead.leadStatus = 'Invoice'
                        THEN 'Sold'

                    -- LOST
                    WHEN lead.leadStatus = 'Lost'
                        THEN 'Lost'

                    -- FALLBACK
                    ELSE lead.leadStatus
                END as status
            "),

            'lead.leadStatus'
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%{$search}%")
                ->orWhere('useraccount.accountName', 'like', "%{$search}%")
                ->orWhere('useraccount.mobileNo', 'like', "%{$search}%")
                ->orWhere('models.modelName', 'like', "%{$search}%")
                ->orWhere('variant.variantName', 'like', "%{$search}%")
                ->orWhere('colour.colourName', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | COUNTS & DATA
        |--------------------------------------------------------------------------
        */
        $recordsFiltered = $baseQuery->count();

        $data = $baseQuery
            ->skip($start)
            ->take($length)
            ->get();

        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function dueInsurance()
    {
        $companyId = Session::get('companyId');

        return view('pages.due_insurance');
    }

    public function dueInsuranceData(Request $request)
    {
       $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');
         $filterType = $request->filterType; // today | upcoming

         // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // MAIN QUERY
        $baseQuery = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin("$mainDb.company as cm", 'cm.id', '=', 'l.createdBy')
            ->whereNotNull('b.id')
            ->whereNotNull('b.invoiceDate')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->where('l.insuranceVariant', '!=', 0)
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'l.insuranceVariantAmount',
                'ua.accountName',
                'ua.mobileNo',
                'cm.companyName',
                'pd.chassisNo',
                'b.policyNo',
                'b.nomineeName',
                'b.relationNominee',
                'b.invoiceAmount',
                'b.invoiceNo',
                'b.insuranceType',
                'b.company',
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("DATE_FORMAT(b.validity, '%d-%m-%Y') as validity"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        // FILTER TYPE: today | upcoming
        if (!empty($filterType)) {

            if ($filterType == 'today') {
                $baseQuery->whereDate('b.validity', now()->toDateString());
            }

            if ($filterType == 'upcoming') {
                $today = now()->format('m-d');
                $weekAhead = now()->addDays(7)->format('m-d');

                if ($today <= $weekAhead) {
                    $baseQuery->whereRaw("DATE_FORMAT(b.validity, '%m-%d') BETWEEN ? AND ?", [$today, $weekAhead]);
                } else {
                    $baseQuery->where(function($q) use ($today, $weekAhead) {
                        $q->whereRaw("DATE_FORMAT(b.validity, '%m-%d') >= ?", [$today])
                        ->orWhereRaw("DATE_FORMAT(b.validity, '%m-%d') <= ?", [$weekAhead]);
                    });
                }
            }
        }


        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function deliveryRegister()
    {

        return view('pages.delivery_register');
    }

    public function deliveryRegisterChartData(Request $request)
    {
        $companyId = Session::get('companyId');

        $start = $request->startDate;
        $end   = $request->endDate;

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', 'l.id')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->where('b.deliveryStatus', 1)
            ->whereBetween('b.deliveryDate', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        // ----------------------------
        // B) MODEL ANALYSIS TABLE (Corrected)
        // ----------------------------
        $modelAnalysis = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', 'l.id')
            ->leftJoin('models as m', 'm.id', 'l.modelsId')
            ->select(
                'm.modelName',

                // TOTAL enquiries (without status filter)
                DB::raw("COUNT(*) as total"),
            )
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->where('b.deliveryStatus', 1)
            ->whereBetween('b.deliveryDate', [$start, $end])
            ->groupBy('m.modelName')
            ->get();

        // FOOTER TOTAL
        $footer = [
            "total" => $modelAnalysis->sum('total'),
        ];


        return response()->json([
            'chart' => $chartData,
            'modelAnalysis' => $modelAnalysis,
            'footer' => $footer,
        ]);
    }

    public function deliveryRegisterData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        /*
        |--------------------------------------------------------------------------
        | SUB QUERY : Delivered Count (deliveryStatus = 1)
        |--------------------------------------------------------------------------
        */
        $deliverySub = DB::connection('companyDB')->table('lead as l')
            ->join('booking as b', 'b.leadId', '=', 'l.id')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->whereBetween('b.deliveryDate', [$startDate, $endDate])
            ->where('b.deliveryStatus', 1)
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId')
            ->select([
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                DB::raw('COUNT(l.id) AS totalDelivered')
            ]);

        /*
        |--------------------------------------------------------------------------
        | MAIN QUERY
        |--------------------------------------------------------------------------
        */
        $baseQuery = DB::connection('companyDB')->table('models as m')
            ->join('variant as v', function ($q) {
                $q->on('v.modelsId', '=', 'm.id')
                ->where('v.delete', 0);
            })
            ->join('colour as c', function ($q) {
                $q->on('c.variantId', '=', 'v.id')
                ->where('c.delete', 0);
            })
            ->leftJoinSub($deliverySub, 'D', function ($join) {
                $join->on('D.modelsId', '=', 'm.id')
                    ->on('D.variantId', '=', 'v.id')
                    ->on('D.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->whereRaw('COALESCE(D.totalDelivered, 0) > 0')
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw('COALESCE(D.totalDelivered, 0) AS totalDelivered'),
            ]);

        /*
        |--------------------------------------------------------------------------
        | SEARCH FILTER
        |--------------------------------------------------------------------------
        */
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | RECORD COUNTS
        |--------------------------------------------------------------------------
        */
        $recordsFiltered = $baseQuery->count();

        $data = $baseQuery
            ->skip($start)
            ->take($length)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | ENCRYPT IDS
        |--------------------------------------------------------------------------
        */
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string) $row->colourId);
        }

        $recordsTotal = DB::connection('companyDB')->table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data
        ]);
    }

    public function deliveryRegisterDetails($encryptedId){

        try {
            $colourId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        return view('pages.delivery_register_details', compact('colourId'));
    }

    public function deliveryRegisterDetailsData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $colourId  = $request->colourId;
        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::connection('companyDB')->table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin("$mainDb.company as cm", 'cm.id', '=', 'b.deliveryCreatedBy')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->where('b.deliveryStatus', 1)
            ->where('l.colourId', $colourId)
            ->whereBetween('b.deliveryDate', [$startDate, $endDate])
            ->select([
                'l.id',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'cm.companyName',
                'ua.accountName',
                'ua.mobileNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'pd.chassisNo',
                'b.policyNo',
                'b.nomineeName',
                'b.relationNominee',
                'b.invoiceAmount',
                'b.deliveryCreatedType',
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("DATE_FORMAT(b.deliveryDate, '%d-%m-%Y') as deliveryDate"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%$search%")
                    ->orWhere('ua.accountName', 'like', "%$search%")
                    ->orWhere('ua.mobileNo', 'like', "%$search%")
                    ->orWhere('m.modelName', 'like', "%$search%")
                    ->orWhere('v.variantName', 'like', "%$search%")
                    ->orWhere('c.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::connection('companyDB')->table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

}