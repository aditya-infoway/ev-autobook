<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Jobcard;
use App\Models\Jobcardlabourentry;
use App\Models\Jobcardlabourentryitem;
use App\Models\Jobcardsolution;
use App\Models\Jobcardsolutionitem;
use App\Models\Labourcode;
use App\Models\Sparepartitem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class JobCardSolutionController extends Controller
{
    // Store manager ka roleId pata ho to yahan daal do (null = saare employees)
    const STORE_MANAGER_ROLE_ID = null;

    private array $creatorCache = [];

    // ───────────────────────── helpers ─────────────────────────
    private function jobcards($companyId, $companyyearId, $onlyOpen = false)
    {
        return Jobcard::where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('delete', 0)
            ->when($onlyOpen, fn($q) => $q->where('status', 'Open'))
            ->orderByDesc('id')
            ->get(['id', 'jobCardNo']);
    }

    private function creatorName($type, $id)
    {
        $key = $type . '|' . $id;
        if (isset($this->creatorCache[$key])) return $this->creatorCache[$key];

        if ($type === 'Super Admin')                        $name = DB::table('company')->where('id', $id)->value('companyName');
        elseif (in_array($type, ['Branch', 'Main Branch'])) $name = DB::table('branch')->where('id', $id)->value('branchName');
        else                                                $name = DB::table('employee')->where('id', $id)->value('name');

        return $this->creatorCache[$key] = ($name ?: '-');
    }

    private function entryNoPrefix($type)
    {
        $fy    = now()->month >= 4 ? now()->year : now()->year - 1;
        $label = sprintf('%02d-%02d', $fy % 100, ($fy + 1) % 100);
        return ($type === 'Return' ? 'JCSR' : 'JCSI') . '/' . $label . '/';
    }

    private function nextEntryNo($companyId, $type, $lock = false)
    {
        $prefix = $this->entryNoPrefix($type);

        $q = DB::table('jobcardsolution')
            ->where('companyId', $companyId)
            ->where('type', $type)
            ->where('entryNo', 'like', $prefix . '%')
            ->orderByDesc('id');
        if ($lock) $q->lockForUpdate();

        $last = $q->value('entryNo');
        $n    = $last ? (int) substr($last, strlen($prefix)) : 0;

        return $prefix . str_pad($n + 1, 3, '0', STR_PAD_LEFT);
    }

    // Job card ke har part ka net issued qty (issue - return)
    private function netIssued($jobcardId, $itemIds = null)
    {
        $q = DB::table('jobcardsolutionitem as i')
            ->join('jobcardsolution as s', 's.id', '=', 'i.solutionId')
            ->where('s.jobcardId', $jobcardId)
            ->where('s.delete', 0)
            ->where('i.delete', 0)
            ->groupBy('i.sparepartitemId')
            ->selectRaw("i.sparepartitemId, SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) AS net");

        if ($itemIds) $q->whereIn('i.sparepartitemId', $itemIds);

        return $q;
    }

    private function parseDate($value)
    {
        try { return Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d'); }
        catch (\Exception $e) {
            try { return Carbon::parse($value)->format('Y-m-d'); }
            catch (\Exception $e2) { return now()->format('Y-m-d'); }
        }
    }

    // ───────────────────────── pages ─────────────────────────
    public function index()
    {
        $companyId = Session::get('companyId'); $yearId = Session::get('companyyearId');
        $jobcardList     = $this->jobcards($companyId, $yearId);        // filter
        $openJobcardList = $this->jobcards($companyId, $yearId, true);  // Add Labour drawer
        return view('pages.job_card_solution', compact('jobcardList', 'openJobcardList'));
    }

    public function create()
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $jobcardList = $this->jobcards($companyId, $companyyearId, true);

        $storeManagers = Employee::where('delete', 0)
            ->where('companyId', $companyId)
            ->when(self::STORE_MANAGER_ROLE_ID, fn($q) => $q->where('roleId', self::STORE_MANAGER_ROLE_ID))
            ->orderBy('name')
            ->get(['id', 'name']);

        $issueNo  = $this->nextEntryNo($companyId, 'Issue');
        $returnNo = $this->nextEntryNo($companyId, 'Return');

        return view('pages.job_card_solution_create', compact('jobcardList', 'storeManagers', 'issueNo', 'returnNo'));
    }

    // ───────────────────────── list ─────────────────────────
    private function listQuery(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $sol = "FROM jobcardsolutionitem i JOIN jobcardsolution s ON s.id = i.solutionId
                WHERE s.jobcardId = jc.id AND s.`delete` = 0 AND i.`delete` = 0";

        $q = DB::table('jobcard as jc')
            ->select([
                'jc.id',
                'jc.jobCardNo',
                DB::raw("(SELECT COUNT(*) $sol) AS totalItems"),
                DB::raw("(SELECT COALESCE(SUM(CASE WHEN s.type='Return' THEN -i.qty ELSE i.qty END),0) $sol) AS totalQty"),
            ])
            ->where('jc.companyId', $companyId)
            ->where('jc.companyyearId', $companyyearId)
            ->where('jc.delete', 0)
            ->whereRaw("(EXISTS (SELECT 1 FROM jobcardsolution s WHERE s.jobcardId = jc.id AND s.`delete` = 0)
                      OR EXISTS (SELECT 1 FROM jobcardlabourentry l WHERE l.jobcardId = jc.id AND l.`delete` = 0))");

        if ($request->filled('jobcardId')) {
            $q->where('jc.id', (int) $request->jobcardId);
        }

        if ($request->filled('dateFrom') && $request->filled('dateTo')) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $request->dateFrom)->format('Y-m-d');
                $to   = Carbon::createFromFormat('d-m-Y', $request->dateTo)->format('Y-m-d');
                $q->whereRaw("(EXISTS (SELECT 1 FROM jobcardsolution s WHERE s.jobcardId = jc.id AND s.`delete` = 0 AND DATE(s.created) BETWEEN ? AND ?)
                            OR EXISTS (SELECT 1 FROM jobcardlabourentry l WHERE l.jobcardId = jc.id AND l.`delete` = 0 AND DATE(l.created) BETWEEN ? AND ?))",
                    [$from, $to, $from, $to]);
            } catch (\Exception $e) {}
        }

        return $q;
    }

    private function formatRows($rows)
    {
        $ids = $rows->pluck('id')->all();

        $sol = DB::table('jobcardsolution')->whereIn('jobcardId', $ids)->where('delete', 0)->get()->groupBy('jobcardId');
        $lab = DB::table('jobcardlabourentry')->whereIn('jobcardId', $ids)->where('delete', 0)->get()->groupBy('jobcardId');

        return $rows->map(function ($r) use ($sol, $lab) {
            $cands = collect($sol[$r->id] ?? [])->merge($lab[$r->id] ?? []);
            $last  = $cands->sortBy('created')->last();

            try { $enc = Crypt::encryptString((string) $r->id); }
            catch (\Exception $e) { $enc = (string) $r->id; }

            return [
                'id'           => $r->id,
                'encrypted_id' => $enc,
                'jobCardNo'    => $r->jobCardNo,
                'totalItems'   => (int) $r->totalItems,
                'totalQty'     => rtrim(rtrim(number_format((float) $r->totalQty, 3, '.', ''), '0'), '.') ?: '0',
                'createdBy'    => $last ? $this->creatorName($last->createdType, $last->createdBy) : '-',
                'createdType'  => $last->createdType ?? '-',
                'createdOn'    => $last ? Carbon::parse($last->created)->format('d-m-Y') : '-',
            ];
        });
    }

    public function getData(Request $request)
    {
        if (!Session::get('companyId')) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base  = $this->listQuery($request);
        $total = (int) $base->count();

        if ($search !== '') $base->where('jc.jobCardNo', 'like', "%{$search}%");

        $filtered = (int) $base->count();

        $orderMap = [1 => 'jc.jobCardNo', 2 => 'totalItems', 3 => 'totalQty'];
        $orderCol = $orderMap[$request->input('order.0.column')] ?? 'jc.id';
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy($orderCol, $orderDir)->offset($start)->limit($length)->get();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $this->formatRows($rows),
        ]);
    }

    // ───────────────────────── export ─────────────────────────
    private function exportRows(Request $request)
    {
        $base = $this->listQuery($request);
        if ($request->filled('q')) $base->where('jc.jobCardNo', 'like', '%' . trim($request->q) . '%');

        return $this->formatRows($base->orderByDesc('jc.id')->get());
    }

    public function exportExcel(Request $request)
    {
        $rows = $this->exportRows($request);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Job Card No', 'Total Items', 'Total Qty', 'Created By', 'Created Type', 'Created On']);
            foreach ($rows as $r) {
                fputcsv($out, [$r['jobCardNo'], $r['totalItems'], $r['totalQty'], $r['createdBy'], $r['createdType'], $r['createdOn']]);
            }
            fclose($out);
        }, 'job-card-solution-' . now()->format('d-m-Y') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $rows = $this->exportRows($request);

        return Pdf::loadView('pages.job_card_solution_pdf', ['rows' => $rows])
            ->setPaper('a4', 'landscape')
            ->stream('job-card-solution.pdf');
    }

    // ───────────────────────── dropdown data ─────────────────────────
    public function items()
    {
        $rows = DB::table('sparepartitem')
            ->where('companyId', Session::get('companyId'))
            ->where('delete', false)
            ->where('itemCategory', 'Part')
            ->orderBy('itemName')
            ->get(['id', 'itemName', 'codeNo', 'HSNCode', 'unit', 'itemCategory', 'currentStock']);

        return response()->json($rows->map(fn($r) => [
            'id'           => $r->id,
            'itemName'     => $r->itemName,
            'codeNo'       => $r->codeNo,
            'hsnCode'      => $r->HSNCode,
            'unit'         => $r->unit,
            'itemCategory' => $r->itemCategory,
            'available'    => (float) $r->currentStock,
        ]));
    }

    public function issuedItems(Request $request)
    {
        $companyId = Session::get('companyId');

        $jobcard = Jobcard::where('id', $request->jobcardId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$jobcard) return response()->json([]);

        $net = $this->netIssued($jobcard->id)->pluck('net', 'sparepartitemId')->filter(fn($n) => (float) $n > 0);
        if ($net->isEmpty()) return response()->json([]);

        $items = DB::table('sparepartitem')
            ->where('companyId', $companyId)
            ->whereIn('id', $net->keys())
            ->orderBy('itemName')
            ->get(['id', 'itemName', 'codeNo', 'HSNCode', 'unit', 'itemCategory']);

        return response()->json($items->map(fn($r) => [
            'id'           => $r->id,
            'itemName'     => $r->itemName,
            'codeNo'       => $r->codeNo,
            'hsnCode'      => $r->HSNCode,
            'unit'         => $r->unit,
            'itemCategory' => $r->itemCategory,
            'available'    => (float) $net[$r->id],
        ])->values());
    }

    public function labours()
    {
        $rows = Labourcode::where('companyId', Session::get('companyId'))
            ->where('delete', false)
            ->where('status', 1)
            ->orderBy('labourName')
            ->get(['id', 'labourName', 'labourCode', 'hsnCode', 'labourRate', 'taxSlab']);

        return response()->json($rows);
    }

    // ───────────────────────── store (parts issue / return) ─────────────────────────
    public function store(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $request->validate([
            'type'           => 'required|in:Issue,Return',
            'jobcardId'      => ['required', 'integer',
                Rule::exists('jobcard', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0))],
            'entryDate'      => 'required|string|max:20',
            'items'                    => 'required|array|min:1',
            'items.*.sparepartitemId'  => ['required', 'integer',
                Rule::exists('sparepartitem', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', false)->where('itemCategory', 'Part'))],
            'items.*.qty'              => 'required|numeric|gt:0',
        ], [
            'jobcardId.required'       => 'Please select a job card.',
            'items.required'           => 'Please add at least one item.',
            'items.min'                => 'Please add at least one item.',
        ]);

        $type = $request->type;

        // Same item ki qty jod do
        $need = collect($request->items)
            ->groupBy('sparepartitemId')
            ->map(fn($g) => round($g->sum(fn($r) => (float) $r['qty']), 3));

        DB::beginTransaction();

        try {
            // Job card lock: double submit / parallel return se bachne ke liye
            $jc = Jobcard::where('id', $request->jobcardId)->lockForUpdate()->first();

            if ($jc->status === 'Closed') {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'This job card is closed. You cannot add labour.'], 422);
            }

            $stock = Sparepartitem::where('companyId', $companyId)
                ->whereIn('id', $need->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($type === 'Return') {
                $net = $this->netIssued($request->jobcardId, $need->keys()->all())->pluck('net', 'sparepartitemId');
                foreach ($need as $id => $qty) {
                    $can = (float) ($net[$id] ?? 0);
                    if ($qty > $can) {
                        DB::rollBack();
                        return response()->json([
                            'status'  => false,
                            'message' => "Return qty for {$stock[$id]->itemName} cannot exceed issued qty ({$can}).",
                        ], 422);
                    }
                }
            }

            $entry = Jobcardsolution::create([
                'companyId'      => $companyId,
                'companyyearId'  => $companyyearId,
                'jobcardId'      => (int) $request->jobcardId,
                'type'           => $type,
                'entryNo'        => $this->nextEntryNo($companyId, $type, true),
                'entryDate'      => $this->parseDate($request->entryDate),
                'createdBy'      => $companyId,
                'createdType'    => 'Super Admin',
            ]);

            foreach ($need as $id => $qty) {
                Jobcardsolutionitem::create([
                    'companyId'       => $companyId,
                    'solutionId'      => $entry->id,
                    'sparepartitemId' => (int) $id,
                    'qty'             => $qty,
                ]);

                $item = $stock[$id];
                $item->currentStock = round((float) $item->currentStock + ($type === 'Issue' ? -$qty : $qty), 3);
                $item->save();
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => $type . ' saved successfully. (' . $entry->entryNo . ')',
                'id'      => $entry->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    // ───────────────────────── labour store ─────────────────────────
    public function labourStore(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $request->validate([
            'jobcardId' => ['required', 'integer',
                Rule::exists('jobcard', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0))],
            'items'                  => 'required|array|min:1',
            'items.*.labourcodeId'   => ['required', 'integer',
                Rule::exists('labourcode', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', false))],
            'items.*.qty'            => 'required|numeric|gt:0',
            'items.*.rate'           => 'required|numeric|min:0',
        ], [
            'jobcardId.required' => 'Please select a job card.',
            'items.required'     => 'Please add at least one labour.',
            'items.min'          => 'Please add at least one labour.',
        ]);

        $codes = Labourcode::where('companyId', $companyId)
            ->whereIn('id', collect($request->items)->pluck('labourcodeId'))
            ->get()->keyBy('id');

        DB::beginTransaction();

        $jc = Jobcard::where('id', $request->jobcardId)->lockForUpdate()->first();

        if ($jc->status === 'Closed') {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'This job card is closed. You cannot add labour.'], 422);
        }

        try {
            $entry = Jobcardlabourentry::create([
                'companyId'     => $companyId,
                'companyyearId' => $companyyearId,
                'jobcardId'     => (int) $request->jobcardId,
                'createdBy'     => $companyId,
                'createdType'   => 'Super Admin',
            ]);

            foreach ($request->items as $row) {
                $qty  = (float) $row['qty'];
                $rate = (float) $row['rate'];
                $tax  = (float) ($codes[$row['labourcodeId']]->taxSlab ?? 0);   // tax server se, browser se nahi

                $amount = round($qty * $rate, 2);
                $cgst   = round($amount * ($tax / 2) / 100, 2);
                $sgst   = round($amount * ($tax / 2) / 100, 2);

                Jobcardlabourentryitem::create([
                    'companyId'    => $companyId,
                    'entryId'      => $entry->id,
                    'labourcodeId' => (int) $row['labourcodeId'],
                    'qty'          => $qty,
                    'rate'         => $rate,
                    'amount'       => $amount,
                    'taxSlab'      => $tax,
                    'cgst'         => $cgst,
                    'sgst'         => $sgst,
                    'netAmount'    => round($amount + $cgst + $sgst, 2),
                ]);
            }

            DB::commit();

            return response()->json(['status' => true, 'success' => 'Labour added successfully.'], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    // ───────────────────────── details (drawer) ─────────────────────────
    public function details($enc)
    {
        try { $id = (int) Crypt::decryptString($enc); }
        catch (\Exception $e) { return response()->json(['status' => false], 404); }

        $companyId = Session::get('companyId');

        $jc = Jobcard::where('id', $id)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$jc) return response()->json(['status' => false, 'message' => 'Job card not found.'], 404);

        $fmt = fn($d) => Carbon::parse($d)->format('d-m-Y h:i A');

        // ── Parts ──
        $entries = Jobcardsolution::where('jobcardId', $id)->where('delete', 0)->orderBy('id')->get();

        $partItems = DB::table('jobcardsolutionitem as i')
            ->join('sparepartitem as spi', 'spi.id', '=', 'i.sparepartitemId')
            ->whereIn('i.solutionId', $entries->pluck('id'))
            ->where('i.delete', 0)
            ->get(['i.solutionId', 'spi.codeNo', 'spi.itemName', 'spi.HSNCode', 'spi.unit', 'i.qty'])
            ->groupBy('solutionId');


        $totalItems = 0; $netQty = 0.0;

        $parts = $entries->map(function ($e) use ($partItems, $fmt, &$totalItems, &$netQty) {
            $items = collect($partItems[$e->id] ?? [])->map(fn($i) => [
                'codeNo'   => $i->codeNo,
                'itemName' => $i->itemName,
                'hsnCode'  => $i->HSNCode,
                'unit'     => $i->unit,
                'qty'      => (float) $i->qty,
            ])->values();

            $sum = $items->sum('qty');
            $totalItems += $items->count();
            $netQty     += $e->type === 'Return' ? -$sum : $sum;

            return [
                'entryNo'      => $e->entryNo,
                'type'         => $e->type,
                'createdOn'    => $fmt($e->created),
                'items'        => $items,
                'totalQty'     => $sum,
            ];
        })->values();

        // ── Labour ──
        $lEntries = Jobcardlabourentry::where('jobcardId', $id)->where('delete', 0)->orderBy('id')->get();

        $labItems = DB::table('jobcardlabourentryitem as li')
            ->leftJoin('labourcode as lc', 'lc.id', '=', 'li.labourcodeId')
            ->whereIn('li.entryId', $lEntries->pluck('id'))
            ->where('li.delete', 0)
            ->get(['li.entryId', 'lc.labourCode', 'lc.labourName', 'lc.hsnCode', 'li.qty', 'li.rate', 'li.amount', 'li.taxSlab', 'li.cgst', 'li.sgst', 'li.netAmount'])
            ->groupBy('entryId');

        $lLines = 0; $lAmount = 0.0; $lTax = 0.0; $lTotal = 0.0;

        $labour = $lEntries->map(function ($e) use ($labItems, $fmt, &$lLines, &$lAmount, &$lTax, &$lTotal) {
            $items = collect($labItems[$e->id] ?? []);

            $lLines  += $items->count();
            $lAmount += $items->sum('amount');
            $lTax    += $items->sum(fn($i) => $i->cgst + $i->sgst);
            $lTotal  += $items->sum('netAmount');

            return [
                'createdOn'   => $fmt($e->created),
                'createdBy'   => $this->creatorName($e->createdType, $e->createdBy),
                'createdType' => $e->createdType,
                'items'       => $items->map(fn($i) => [
                    'labourCode' => $i->labourCode,
                    'labourName' => $i->labourName,
                    'hsnCode'    => $i->hsnCode,
                    'qty'        => (float) $i->qty,
                    'rate'       => (float) $i->rate,
                    'amount'     => (float) $i->amount,
                    'taxSlab'    => (float) $i->taxSlab,
                    'netAmount'  => (float) $i->netAmount,
                ])->values(),
                'totalQty'    => $items->sum('qty'),
                'totalAmount' => round($items->sum('amount'), 2),
                'totalNet'    => round($items->sum('netAmount'), 2),
            ];
        })->values();

        return response()->json([
            'status'    => true,
            'jobCardNo' => $jc->jobCardNo,
            'parts'     => $parts,
            'labour'    => $labour,
            'summary'   => [
                'totalIssues' => $entries->count(),
                'totalItems'  => $totalItems,
                'totalQty'    => round($netQty, 3),
                'labourLines' => $lLines,
                'amount'      => round($lAmount, 2),
                'tax'         => round($lTax, 2),
                'labourTotal' => round($lTotal, 2),
            ],
        ]);
    }
}