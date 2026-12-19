<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquirysource;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class EnquirysourceController extends Controller
{
    public function index()
    {
        return view('mainbranch.enquiry_source');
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
        $base = DB::table('enquirysource as es')
            ->select([
                'es.id',
                'es.source',
                'es.status',
                DB::raw("DATE_FORMAT(es.created, '%d-%m-%Y') as created")
            ])
            ->where('es.companyId', $companyId)
            ->where('es.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('es.source', 'like', "%{$search}%")
                ->orWhere('es.sourceSlug', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'es.id', 1=>'es.source', 2=>'m.created', 3=>'m.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'es.id';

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
                'source' => $r->source,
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

    // store new variant
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'source'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Enquirysource::create($data);

        return response()->json(['success' => 'Source added successfully.']);
    }

    // get single variant for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $source = Enquirysource::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$source) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $source
        ]);
    }

    // update colour
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $source = Enquirysource::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$source) return response()->json(['error' => 'Not found'], 404);

        $data = $request->only([
            'source'
        ]);

        $source->fill($data);
        $source->status = $request->has('status') ? (int)$request->status : $source->status;
        $source->save();

        return response()->json(['success' => 'Source updated successfully.']);
    }

    // soft delete
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $source = Enquirysource::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$source) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Lead table me use ho raha hai ya nahi
        $isUsed = Lead::where('enquirysourceId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Enquiry source is already used in lead. Cannot delete.'
            ], 400);
        }

        $source->delete = true;
        $source->save();

        return response()->json(['success' => 'Source deleted successfully.']);
    }

    public function leadReportChart(Request $request)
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
            ->leftJoin('enquirysource as es', 'es.id', 'l.enquirysourceId')
            ->select(
                'es.source',
                DB::raw("COUNT(*) as total")
            )
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.createQuotation', 1)
            ->where('l.branchId', 0)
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
            ->where('l.companyyearId', $companyyearId)
            ->where('l.createQuotation', 1)
            ->where('l.branchId', 0)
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

}
