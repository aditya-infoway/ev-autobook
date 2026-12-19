<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class SchemeController extends Controller
{
    public function index()
    {
        return view('branch.scheme');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        /*
         * Because modelsId / variantId / colourId are now stored as
         * comma-separated strings we use FIND_IN_SET via a sub-select
         * alias approach, or simpler: just pull the raw IDs and resolve
         * names with a subquery / raw GROUP_CONCAT.
         *
         * We keep the join for single-value fallback, but also fetch the
         * raw IDs so we can resolve multi-value names in PHP.
         */
        $base = DB::table('scheme as s')
            ->leftJoin('schemetype as st', 's.schemetypeId', '=', 'st.id')
            ->select([
                's.id',
                's.modelsId',
                's.variantId',
                's.colourId',
                's.schemeAmount',
                's.status',
                's.branchId',
                's.schemetypeId',
                's.descriptionScheme',
                'st.schemeTypeName',
                DB::raw("DATE_FORMAT(s.fromDate, '%d-%m-%Y') as fromDate"),
                DB::raw("DATE_FORMAT(s.toDate,   '%d-%m-%Y') as toDate"),
                DB::raw("DATE_FORMAT(s.created,  '%d-%m-%Y') as created"),
            ])
            ->where('s.companyId', $companyId)
            ->where('s.delete', false);

        $total = (int) (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('s.schemeAmount',   'like', "%{$search}%")
                  ->orWhere('st.schemeTypeName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) (clone $base)->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir   = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            0 => 's.id',
            2 => 's.modelsId',
            5 => 'st.schemeTypeName',
            6 => 's.schemeAmount',
            7 => 's.fromDate',
            8 => 's.toDate',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 's.id';

        $rows = $base->orderBy($orderBy, $orderDir)
            ->offset($start)->limit($length)->get();

        // ── Resolve comma-separated IDs → names in one query each ──────────
        // Collect all unique IDs across all rows
        $allModelIds   = collect();
        $allVariantIds = collect();
        $allColourIds  = collect();

        foreach ($rows as $r) {
            collect(explode(',', $r->modelsId  ?? ''))->filter()->each(fn($v) => $allModelIds->push(trim($v)));
            collect(explode(',', $r->variantId ?? ''))->filter()->each(fn($v) => $allVariantIds->push(trim($v)));
            collect(explode(',', $r->colourId  ?? ''))->filter()->each(fn($v) => $allColourIds->push(trim($v)));
        }

        $modelNames   = $allModelIds->unique()->isNotEmpty()
            ? DB::table('models')->whereIn('id', $allModelIds->unique()->values())->pluck('modelName', 'id')
            : collect();

        $variantNames = $allVariantIds->unique()->isNotEmpty()
            ? DB::table('variant')->whereIn('id', $allVariantIds->unique()->values())->pluck('variantName', 'id')
            : collect();

        $colourNames  = $allColourIds->unique()->isNotEmpty()
            ? DB::table('colour')->whereIn('id', $allColourIds->unique()->values())->pluck('colourName', 'id')
            : collect();

        // ── Build response ──────────────────────────────────────────────────
        $data = $rows->map(function ($r) use ($modelNames, $variantNames, $colourNames) {
            try { $enc = Crypt::encryptString((string) $r->id); }
            catch (\Exception $e) { $enc = (string) $r->id; }

            $resolveNames = function ($rawIds, $nameMap) {
                return collect(explode(',', $rawIds ?? ''))
                    ->map(fn($id) => trim($id))
                    ->filter()
                    ->map(fn($id) => $nameMap[$id] ?? '')
                    ->filter()
                    ->implode(', ');
            };

            return [
                'id'             => $r->id,
                'encrypted_id'   => $enc,
                'modelName'      => $resolveNames($r->modelsId,  $modelNames),
                'variantName'    => $resolveNames($r->variantId, $variantNames),
                'colourName'     => $resolveNames($r->colourId,  $colourNames),
                'schemeTypeName' => $r->schemeTypeName ?? '',
                'schemeAmount'   => $r->schemeAmount   ?? '',
                'fromDate'       => $r->fromDate        ?? '',
                'toDate'         => $r->toDate          ?? '',
                'status'         => $r->status ? 'Active' : 'Inactive',
                'created'        => $r->created         ?? '',
                // raw IDs for edit modal
                'modelsId'       => $r->modelsId  ?? '',
                'variantId'      => $r->variantId ?? '',
                'colourId'       => $r->colourId  ?? '',
                'branchId'       => $r->branchId  ?? 0,
                'schemetypeId'   => $r->schemetypeId ?? '',
                'descriptionScheme'   => $r->descriptionScheme ?? '',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

     public function list(Request $request){
        $companyId = Session::get('company_id');

        $modelsId  = $request->modelsId;
        $variantId = $request->variantId;
        $colourId  = $request->colourId;

        $currentDate = Carbon::now()->format('Y-m-d');

        $scheme = Scheme::leftJoin('models', 'models.id', '=', 'scheme.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'scheme.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'scheme.colourId')
            ->leftJoin('schemetype', 'schemetype.id', '=', 'scheme.schemetypeId')
            ->where('scheme.companyId', $companyId)
            ->where('scheme.modelsId', $modelsId)
            ->where('scheme.variantId', $variantId)
            ->where('scheme.colourId', $colourId)
            ->where('scheme.delete', 0)
            ->whereDate('scheme.fromDate', '<=', $currentDate)
            ->whereDate('scheme.toDate', '>=', $currentDate)
            ->select(
                'scheme.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'schemetype.schemeTypeName',
            )
            ->get();

        return response()->json([
            'data' => $scheme
        ]);
    }

}
