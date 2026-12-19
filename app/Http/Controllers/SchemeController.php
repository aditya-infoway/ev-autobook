<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Schemetype;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SchemeController extends Controller
{
    public function index()
    {
        $companyId = Session::get('companyId');

        $schemetypeList = Schemetype::where('delete', 0)
                            ->where('companyId', $companyId)
                            ->get();

        $branchList = Branch::where('delete', 0)
                        ->where('companyId', $companyId)
                        ->get();

        $modelsList = DB::table('models as m')
            ->select(['m.id', 'm.modelName'])
            ->where('m.companyId', $companyId)
            ->where('m.delete', false)
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        return view('pages.scheme', compact('schemetypeList', 'branchList', 'modelsList','usercompany'));
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  DataTable  —  comma-separated IDs → GROUP_CONCAT names
    // ─────────────────────────────────────────────────────────────────────────
    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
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

    // ─────────────────────────────────────────────────────────────────────────
    //  Store  —  one row per combination, comma-sep kept for display
    //  OR store comma-separated (single row) — uncomment the block you prefer.
    //  Below stores ONE ROW with comma-separated IDs (simpler approach).
    // ─────────────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), [
            'modelsId'     => 'required',
            'variantsId'   => 'required',
            'coloursId'    => 'required',
            'schemetypeId' => 'required',
            'descriptionScheme' => 'required',
            'schemeAmount' => 'required|numeric',
            'fromDate'     => 'required',
            'toDate'       => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Sanitise the comma-separated strings coming from the multi-selects
        $modelsId  = implode(',', array_filter(array_map('trim', explode(',', $request->modelsId))));
        $variantId = implode(',', array_filter(array_map('trim', explode(',', $request->variantsId))));
        $colourId  = implode(',', array_filter(array_map('trim', explode(',', $request->coloursId))));

        $fromDate = Carbon::createFromFormat('d-m-Y', $request->fromDate)->format('Y-m-d');
        $toDate   = Carbon::createFromFormat('d-m-Y', $request->toDate)->format('Y-m-d');
        $status   = $request->has('status') ? (int) $request->status : 1;

        // Single row with comma-separated IDs
        Scheme::create([
            'companyId'    => $companyId,
            'modelsId'     => $modelsId,
            'variantId'    => $variantId,
            'colourId'     => $colourId,
            'branchId'     => $request->branchId ?? 0,
            'schemetypeId' => $request->schemetypeId,
            'descriptionScheme' => $request->descriptionScheme,
            'schemeAmount' => $request->schemeAmount,
            'fromDate'     => $fromDate,
            'toDate'       => $toDate,
            'status'       => $status,
        ]);

        return response()->json(['success' => 'Scheme added successfully.']);
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Edit  —  return raw comma-separated IDs so JS can pre-tick checkboxes
    // ─────────────────────────────────────────────────────────────────────────
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $scheme = Scheme::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$scheme) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id'   => $encryptedId,
            'data' => $scheme,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Update  —  store comma-separated IDs
    // ─────────────────────────────────────────────────────────────────────────
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $scheme = Scheme::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$scheme) return response()->json(['error' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'modelsId'     => 'required',
            'variantsId'   => 'required',
            'coloursId'    => 'required',
            'schemetypeId' => 'required',
            'descriptionScheme' => 'required',
            'schemeAmount' => 'required|numeric',
            'fromDate'     => 'required',
            'toDate'       => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $modelsId  = implode(',', array_filter(array_map('trim', explode(',', $request->modelsId))));
        $variantId = implode(',', array_filter(array_map('trim', explode(',', $request->variantsId))));
        $colourId  = implode(',', array_filter(array_map('trim', explode(',', $request->coloursId))));

        $fromDate = !empty($request->fromDate)
            ? Carbon::parse($request->fromDate)->format('Y-m-d')
            : $scheme->fromDate;

        $toDate = !empty($request->toDate)
            ? Carbon::parse($request->toDate)->format('Y-m-d')
            : $scheme->toDate;

        $scheme->modelsId     = $modelsId;
        $scheme->variantId    = $variantId;
        $scheme->colourId     = $colourId;
        $scheme->branchId     = $request->branchId     ?? $scheme->branchId;
        $scheme->schemetypeId = $request->schemetypeId ?? $scheme->schemetypeId;
        $scheme->descriptionScheme = $request->descriptionScheme ?? $scheme->descriptionScheme;
        $scheme->schemeAmount = $request->schemeAmount ?? $scheme->schemeAmount;
        $scheme->fromDate     = $fromDate;
        $scheme->toDate       = $toDate;
        $scheme->status       = $request->has('status') ? (int) $request->status : $scheme->status;
        $scheme->save();

        return response()->json(['success' => 'Scheme updated successfully.']);
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Soft-delete
    // ─────────────────────────────────────────────────────────────────────────
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $scheme = Scheme::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$scheme) return response()->json(['error' => 'Not found'], 404);

        $scheme->delete = true;
        $scheme->save();

        return response()->json(['success' => 'Scheme deleted successfully.']);
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Active scheme list for booking/sales  (FIND_IN_SET for comma-sep IDs)
    // ─────────────────────────────────────────────────────────────────────────
    public function list(Request $request)
    {
        $companyId   = Session::get('companyId');
        $modelsId    = $request->modelsId;
        $variantId   = $request->variantId;
        $colourId    = $request->colourId;
        $currentDate = Carbon::now()->format('Y-m-d');

        $scheme = Scheme::leftJoin('models',     'models.id',     '=', 'scheme.modelsId')
            ->leftJoin('variant',    'variant.id',    '=', 'scheme.variantId')
            ->leftJoin('colour',     'colour.id',     '=', 'scheme.colourId')
            ->leftJoin('schemetype', 'schemetype.id', '=', 'scheme.schemetypeId')
            ->where('scheme.companyId', $companyId)
            ->whereRaw('FIND_IN_SET(?, scheme.modelsId)',  [$modelsId])
            ->whereRaw('FIND_IN_SET(?, scheme.variantId)', [$variantId])
            ->whereRaw('FIND_IN_SET(?, scheme.colourId)',  [$colourId])
            ->where('scheme.delete', 0)
            ->whereDate('scheme.fromDate', '<=', $currentDate)
            ->whereDate('scheme.toDate',   '>=', $currentDate)
            ->select(
                'scheme.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'schemetype.schemeTypeName'
            )
            ->get();

        return response()->json(['data' => $scheme]);
    }

    public function employeeList(Request $request)
    {
        $companyId   = Session::get('company_id');
        $modelsId    = $request->modelsId;
        $variantId   = $request->variantId;
        $colourId    = $request->colourId;
        $currentDate = Carbon::now()->format('Y-m-d');

        $scheme = Scheme::leftJoin('models',     'models.id',     '=', 'scheme.modelsId')
            ->leftJoin('variant',    'variant.id',    '=', 'scheme.variantId')
            ->leftJoin('colour',     'colour.id',     '=', 'scheme.colourId')
            ->leftJoin('schemetype', 'schemetype.id', '=', 'scheme.schemetypeId')
            ->where('scheme.companyId', $companyId)
            ->whereRaw('FIND_IN_SET(?, scheme.modelsId)',  [$modelsId])
            ->whereRaw('FIND_IN_SET(?, scheme.variantId)', [$variantId])
            ->whereRaw('FIND_IN_SET(?, scheme.colourId)',  [$colourId])
            ->where('scheme.delete', 0)
            ->whereDate('scheme.fromDate', '<=', $currentDate)
            ->whereDate('scheme.toDate',   '>=', $currentDate)
            ->select(
                'scheme.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'schemetype.schemeTypeName'
            )
            ->get();

        return response()->json(['data' => $scheme]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Variant list filtered by model(s)
    // ─────────────────────────────────────────────────────────────────────────
    public function schemeVariantList(Request $request)
    {
        $companyId = Session::get('companyId');
        $modelsId  = $request->input('modelsId', '');

        $query = DB::table('variant')
            ->select('id', 'variantName', 'modelsId')
            ->where('companyId', $companyId)
            ->where('delete', false);

        if ($modelsId !== '') {
            $ids = array_filter(array_map('trim', explode(',', $modelsId)));
            if (!empty($ids)) {
                $query->whereIn('modelsId', $ids);
            }
        }

        return response()->json($query->orderBy('variantName')->get());
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Colour list filtered by variant(s)
    // ─────────────────────────────────────────────────────────────────────────
    public function schemeColourList(Request $request)
    {
        $companyId  = Session::get('companyId');
        $variantsId = $request->input('variantsId', '');

        $query = DB::table('colour')
            ->select('id', 'colourName', 'variantId')
            ->where('companyId', $companyId)
            ->where('delete', false);

        if ($variantsId !== '') {
            $ids = array_filter(array_map('trim', explode(',', $variantsId)));
            if (!empty($ids)) {
                $query->whereIn('variantId', $ids);
            }
        }

        return response()->json($query->orderBy('colourName')->get());
    }

    // ─────────────────────────────────────────────────────────────
    //  SCHEME REGISTER
    // ─────────────────────────────────────────────────────────────

    /**
     * Lead ke saare *SchemeId columns ko ek list me badalta hai:
     * leadId | schemeId | discount | component
     */
    private function schemeUsageUnion($companyId)
    {
        $map = [
            'exShowroomSchemeId'            => ['exShowroomDiscount',            'Ex Showroom Price'],
            'insuranceSchemeId'             => ['insuranceDiscount',             'Insurance'],
            'roadSideAssistanceSchemeId'    => ['roadSideAssistanceDiscount',    'Road Side Assistance'],
            'RTORegistrationChargeSchemeId' => ['RTORegistrationChargeDiscount', 'RTO & Registration Charge'],
            'pdiSchemeId'                   => ['pdiDiscount',                   'PDI'],
            'exWarranty3_2SchemeId'         => ['exWarranty3_2Discount',         'Battery Ex-Warranty (3+2)'],
            'hypothecationChargeSchemeId'   => ['hypothecationChargeDiscount',   'Hypothecation Charge'],
            'hsrpChargeSchemeId'            => ['hsrpChargeDiscount',            'HSRP Charge'],
        ];

        $union = null;
        foreach ($map as $schemeCol => [$discCol, $label]) {
            $q = DB::table('lead')
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->where($schemeCol, '>', 0)
                ->select([
                    'id as leadId',
                    DB::raw("`$schemeCol` as schemeId"),
                    DB::raw("`$discCol` as discount"),
                    DB::raw("'" . addslashes($label) . "' as component"),
                ]);

            $union = $union ? $union->unionAll($q) : $q;
        }
        return $union;
    }

    /** Usage + booking join + date filter (booking date) */
    private function schemeUsageBase($companyId, $start, $end)
    {
        return DB::query()->fromSub($this->schemeUsageUnion($companyId), 'u')
            ->join('lead as l', 'l.id', '=', 'u.leadId')
            ->join('booking as b', function ($j) {
                $j->on('b.leadId', '=', 'l.id')->where('b.delete', 0);
            })
            ->where('u.discount', '>', 0)
            ->whereBetween('b.bookingDate', [$start, $end]);
    }

    public function schemeRegister()
    {
        return view('pages.scheme_register');
    }

    // ---------- PAGE 1 : chart ----------
    public function schemeRegisterChart(Request $request)
    {
        $companyId = Session::get('companyId');

        $rows = $this->schemeUsageBase($companyId, $request->startDate, $request->endDate)
            ->join('scheme as s', 's.id', '=', 'u.schemeId')
            ->groupBy('s.id', 's.descriptionScheme')
            ->select('s.descriptionScheme', DB::raw('COUNT(DISTINCT u.leadId) as total'))
            ->get();

        return response()->json([
            'chart' => [
                'labels' => $rows->pluck('descriptionScheme'),
                'values' => $rows->pluck('total'),
            ],
        ]);
    }

    // ---------- PAGE 1 : scheme list ----------
    public function schemeRegisterData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $usage = $this->schemeUsageBase($companyId, $request->startDate, $request->endDate)
            ->groupBy('u.schemeId')
            ->select([
                'u.schemeId',
                DB::raw('COUNT(DISTINCT u.leadId) as totalEnq'),
                DB::raw('SUM(u.discount) as totalDiscount'),
            ]);

        $base = DB::table('scheme as s')
            ->joinSub($usage, 'US', 'US.schemeId', '=', 's.id')
            ->leftJoin('schemetype as st', 'st.id', '=', 's.schemetypeId')
            ->where('s.companyId', $companyId)
            ->where('s.delete', 0)
            ->select([
                's.id',
                's.descriptionScheme',
                's.schemeAmount',
                'st.schemeTypeName',
                'US.totalEnq',
                'US.totalDiscount',
                DB::raw("DATE_FORMAT(s.fromDate, '%d-%m-%Y') as fromDate"),
                DB::raw("DATE_FORMAT(s.toDate, '%d-%m-%Y') as toDate"),
            ]);

        $recordsTotal = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('s.descriptionScheme', 'like', "%{$search}%")
                ->orWhere('st.schemeTypeName', 'like', "%{$search}%")
                ->orWhere('s.schemeAmount', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();

        $data = $base->orderBy('US.totalEnq', 'desc')->offset($start)->limit($length)->get();

        foreach ($data as $row) {
            $row->encryptedSchemeId = Crypt::encryptString((string) $row->id);
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    // ---------- PAGE 2 : scheme ke model / variant / colour ----------
    public function schemeRegisterModels($encScheme)
    {
        try {
            $schemeId = (int) Crypt::decryptString($encScheme);
        } catch (\Exception $e) {
            abort(404);
        }

        $scheme = Scheme::where('id', $schemeId)
            ->where('companyId', Session::get('companyId'))
            ->firstOrFail();

        return view('pages.scheme_register_models', [
            'encScheme' => $encScheme,
            'scheme'    => $scheme,
        ]);
    }

    public function schemeRegisterModelsData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $schemeId = (int) Crypt::decryptString($request->encScheme);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = $this->schemeUsageBase($companyId, $request->startDate, $request->endDate)
            ->where('u.schemeId', $schemeId)
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId', 'm.modelName', 'v.variantName', 'c.colourName')
            ->select([
                'm.modelName', 'v.variantName', 'c.colourName', 'l.colourId',
                DB::raw('COUNT(DISTINCT u.leadId) as totalEnq'),
                DB::raw('SUM(u.discount) as totalDiscount'),
            ]);

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $total = DB::query()->fromSub($base, 'x')->count();
        $data  = DB::query()->fromSub($base, 'x')->orderBy('modelName')->offset($start)->limit($length)->get();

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

    // ---------- PAGE 3 : details ----------
    public function schemeRegisterDetails($encScheme, $encColour)
    {
        try {
            $schemeId = (int) Crypt::decryptString($encScheme);
            $colourId = (int) Crypt::decryptString($encColour);
        } catch (\Exception $e) {
            abort(404);
        }

        $scheme = Scheme::where('id', $schemeId)
            ->where('companyId', Session::get('companyId'))
            ->firstOrFail();

        return view('pages.scheme_register_details', compact('schemeId', 'colourId', 'scheme'));
    }

    public function schemeRegisterDetailsData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $schemeId = (int) $request->schemeId;
        $colourId = (int) $request->colourId;
        if (!$schemeId || !$colourId) return response()->json(['error' => 'Invalid id'], 422);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = $this->schemeUsageBase($companyId, $request->startDate, $request->endDate)
            ->where('u.schemeId', $schemeId)
            ->where('l.colourId', $colourId)
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('employee as em', 'em.id', '=', 'l.salesexecutiveId')
            ->leftJoin('branch as brn', 'brn.id', '=', 'l.quotationBranchId')
            ->leftJoin('company as cmp', function ($j) {
                $j->on('cmp.id', '=', 'b.createdBy')->where('b.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($j) {
                $j->on('br.id', '=', 'b.createdBy')->whereIn('b.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($j) {
                $j->on('emp.id', '=', 'b.createdBy')->whereNotIn('b.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'm.modelName', 'v.variantName', 'c.colourName',
                'l.quotationNo', 'l.dmsEnquiryNo',
                'ua.accountName', 'ua.mobileNo',
                'pd.chassisNo',
                'u.component',
                'u.discount as schemeDiscount',
                'b.bookingNo', 'b.invoiceAmount', 'b.createdType',
                'em.name as salesexecutiveName',
                DB::raw("COALESCE(cmp.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("COALESCE(brn.branchName, 'Main Branch') as branchName"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
            ]);

        $recordsTotal = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('b.bookingNo', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();
        $data = $base->orderBy('b.bookingDate', 'desc')->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }
}