<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\Concerns\ExportsExcel;

class SourceWiseLeadController extends Controller
{
    use ExportsExcel;

    /**
     * Common base: company + year ke saare leads, date range ke saath
     * (enquirysource join; source na ho to 0 = "No Source")
     */
    private function base($companyId, $companyyearId, $start, $end)
    {
        return DB::table('lead as l')
            ->leftJoin('enquirysource as es', 'es.id', '=', 'l.enquirysourceId')
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->whereDate('l.date', '>=', $start)
            ->whereDate('l.date', '<=', $end);
    }

    /** Source ko company ke andar verify karke laata hai (0 = No Source) */
    private function findSource($sourceId)
    {
        if ($sourceId === 0) {
            return (object) ['id' => 0, 'source' => 'No Source'];
        }

        return DB::table('enquirysource')
            ->where('id', $sourceId)
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->select('id', 'source')
            ->first();
    }

    // ================= PAGE 1 =================
    public function index()
    {
        return view('pages.source_wise_lead');
    }

    // Page 1 : chart + analysis (source wise)
    public function chartData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $rows = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->groupBy(DB::raw('COALESCE(l.enquirysourceId, 0)'), 'es.source')
            ->select([
                DB::raw("COALESCE(es.source, 'No Source') as label"),
                DB::raw('COUNT(l.id) as total'),
            ])
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'chart' => [
                'labels' => $rows->pluck('label'),
                'values' => $rows->pluck('total'),
            ],
            'chartTable' => $rows,
            'footer' => [
                'total' => $rows->sum('total'),
            ],
        ]);
    }

    // Page 1 : source list
    public function data(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->groupBy(DB::raw('COALESCE(l.enquirysourceId, 0)'), 'es.source')
            ->select([
                DB::raw('COALESCE(l.enquirysourceId, 0) as sourceId'),
                DB::raw("COALESCE(es.source, 'No Source') as sourceName"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hot"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warm"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as booked"),
                DB::raw("SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END) as lost"),
                DB::raw('COUNT(l.id) as totalEnq'),
            ]);

        $recordsTotal = DB::query()->fromSub($base, 't')->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('es.source', 'like', "%{$search}%");
                if (stripos('No Source', $search) !== false) {
                    $q->orWhereNull('es.source');
                }
            });
        }

        $recordsFiltered = DB::query()->fromSub($base, 'x')->count();

        $data = $base->orderByDesc('totalEnq')->offset($start)->limit($length)->get();

        foreach ($data as $row) {
            $row->encryptedSourceId = Crypt::encryptString((string) $row->sourceId);
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    // ================= PAGE 2 : source ke model / variant / colour =================
    public function models($encSource)
    {
        try {
            $sourceId = (int) Crypt::decryptString($encSource);
        } catch (\Exception $e) {
            abort(404);
        }

        $source = $this->findSource($sourceId);
        if (!$source) abort(404);

        return view('pages.source_wise_lead_models', [
            'encSource' => $encSource,
            'source'    => $source,
        ]);
    }

    public function modelsData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $sourceId = (int) Crypt::decryptString($request->encSource);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->whereRaw('COALESCE(l.enquirysourceId, 0) = ?', [$sourceId])
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId', 'm.modelName', 'v.variantName', 'c.colourName')
            ->select([
                'm.modelName', 'v.variantName', 'c.colourName', 'l.colourId',
                DB::raw('COUNT(l.id) as totalEnq'),
            ]);

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                  ->orWhere('v.variantName', 'like', "%{$search}%")
                  ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $total = DB::query()->fromSub($base, 'x')->count();
        $data  = DB::query()->fromSub($base, 'x')
            ->orderBy('modelName')->orderBy('variantName')->orderBy('colourName')
            ->offset($start)->limit($length)->get();

        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string) $row->colourId);
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }

    // ================= PAGE 3 : details =================
    public function details($encSource, $encColour)
    {
        try {
            $sourceId = (int) Crypt::decryptString($encSource);
            $colourId = (int) Crypt::decryptString($encColour);
        } catch (\Exception $e) {
            abort(404);
        }

        $source = $this->findSource($sourceId);
        if (!$source) abort(404);

        return view('pages.source_wise_lead_details', compact('sourceId', 'colourId', 'source'));
    }

    public function detailsData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $sourceId = (int) $request->sourceId;
        $colourId = (int) $request->colourId;
        if (!$colourId) return response()->json(['error' => 'Invalid id'], 422);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $companyName = UserCompany::where('companyId', $companyId)->value('companyName');

        $base = $this->base($companyId, $companyyearId, $request->startDate, $request->endDate)
            ->whereRaw('COALESCE(l.enquirysourceId, 0) = ?', [$sourceId])
            ->where('l.colourId', $colourId)
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('city as ct', 'ct.id', '=', 'l.cityId')
            ->leftJoin('branch as brn', 'brn.id', '=', 'l.branchId')
            ->leftJoin('company as com', function ($j) {
                $j->on('com.id', '=', 'l.createdBy')->where('l.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($j) {
                $j->on('br.id', '=', 'l.createdBy')->whereIn('l.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($j) {
                $j->on('emp.id', '=', 'l.createdBy')->whereNotIn('l.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id', 'l.leadNo', 'l.customerName', 'l.mobileNo', 'l.address',
                'l.quotationNo', 'l.createdType',
                'ct.cityName', 'm.modelName', 'v.variantName', 'c.colourName',
                DB::raw("COALESCE(es.source, 'No Source') as source"),
                DB::raw("COALESCE(NULLIF(TRIM(l.leadStatus), ''), 'Other') as leadStatus"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
            ]);

        $recordsTotal = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.leadNo', 'like', "%{$search}%")
                  ->orWhere('l.quotationNo', 'like', "%{$search}%")
                  ->orWhere('l.customerName', 'like', "%{$search}%")
                  ->orWhere('l.mobileNo', 'like', "%{$search}%")
                  ->orWhere('l.address', 'like', "%{$search}%")
                  ->orWhere('ct.cityName', 'like', "%{$search}%")
                  ->orWhere('m.modelName', 'like', "%{$search}%")
                  ->orWhere('v.variantName', 'like', "%{$search}%")
                  ->orWhere('brn.branchName', 'like', "%{$search}%");
            });
        }

        // Excel export (date + search filter ke saath)
        if ((int) $request->input('export') === 1) {
            return $this->exportSourceWiseLeadExcel($base);
        }

        $recordsFiltered = (clone $base)->count();
        $data = $base->orderByDesc('l.id')->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    private function exportSourceWiseLeadExcel($base)
    {
        $headings = [
            'Date', 'Lead ID', 'Customer Name', 'Mobile No', 'Address', 'City',
            'Source', 'Model', 'Variant', 'Colour',
            'Quotation No', 'Quotation Date', 'Lead Status',
            'Branch', 'Created By', 'Created Type',
        ];

        $query = $base->orderByDesc('l.id');

        return $this->downloadExcel(
            $this->exportFileName('source_wise_lead'),
            $headings,
            $query,
            function ($r) {
                return [
                    $r->date, $r->leadNo, $r->customerName, $r->mobileNo, $r->address, $r->cityName,
                    $r->source, $r->modelName, $r->variantName, $r->colourName,
                    $r->quotationNo, $r->quotationData, $r->leadStatus,
                    $r->branchName, $r->createdByName, $r->createdType,
                ];
            }
        );
    }
}