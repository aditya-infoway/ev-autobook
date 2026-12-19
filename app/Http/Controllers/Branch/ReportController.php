<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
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

    public function chartReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');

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
            ->where('l.branchId', $branchId)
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
            ->where('l.branchId', $branchId)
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

}