<?php

namespace App\Http\Controllers\Employee\StoreManager;

use App\Http\Controllers\Controller;
use App\Models\Jobcard;
use App\Models\Jobcardpartrequest;
use App\Models\Jobcardpartrequestitem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class JobCardPartRequestController extends Controller
{
    // ───────────────────────── helpers ─────────────────────────

    // NOTE: apne LoginController me jo session key employee id ke liye set hoti hai wahi yahan likho
    private function employeeId(): int
    {
        $id = (int) Session::get('employeeId');
        abort_if(!$id, 403, 'Employee session not found. Check employeeId() session key.');
        return $id;
    }

    private function nextRequestNo($companyId, $type, $lock = false)
    {
        $fy     = now()->month >= 4 ? now()->year : now()->year - 1;
        $label  = sprintf('%02d-%02d', $fy % 100, ($fy + 1) % 100);
        $prefix = ($type === 'Return' ? 'JCPRR' : 'JCPR') . '/' . $label . '/';

        $q = DB::table('jobcardpartrequest')
            ->where('companyId', $companyId)
            ->where('requestNo', 'like', $prefix . '%')
            ->orderByDesc('id');
        if ($lock) $q->lockForUpdate();

        $last = $q->value('requestNo');
        $n    = $last ? (int) substr($last, strlen($prefix)) : 0;

        return $prefix . str_pad($n + 1, 3, '0', STR_PAD_LEFT);
    }

        private function findEntry($entryId, string $type)
    {
        return DB::table('jobcardsolution as s')
            ->join('jobcard as jc', 'jc.id', '=', 's.jobcardId')
            ->where('s.id', (int) $entryId)
            ->where('s.companyId', Session::get('company_id'))
            ->where('s.companyyearId', Session::get('companyyearId'))
            ->where('s.type', $type)
            ->where('s.delete', 0)
            ->where('jc.delete', 0)
            ->first(['s.id', 's.entryNo', 's.jobcardId', 'jc.jobCardNo', 'jc.status']);
    }

    // Entry ki qty me se jo pehle request ho chuki hai wo minus karke bachi qty
    private function remainingQty($entryId, string $type)
    {
        $total = DB::table('jobcardsolutionitem')
            ->where('solutionId', $entryId)
            ->where('delete', 0)
            ->groupBy('sparepartitemId')
            ->selectRaw('sparepartitemId, SUM(qty) AS qty')
            ->pluck('qty', 'sparepartitemId');

        $done = DB::table('jobcardpartrequest as r')
            ->join('jobcardpartrequestitem as ri', 'ri.requestId', '=', 'r.id')
            ->where('r.issueId', $entryId)
            ->where('r.type', $type)
            ->where('r.delete', 0)
            ->where('ri.delete', 0)
            ->groupBy('ri.sparepartitemId')
            ->selectRaw('ri.sparepartitemId, SUM(ri.qty) AS qty')
            ->pluck('qty', 'sparepartitemId');

        return $total
            ->map(fn($qty, $id) => round((float) $qty - (float) ($done[$id] ?? 0), 3))
            ->filter(fn($qty) => $qty > 0);
    }

    private function entryItems($entry, string $type)
    {
        $items = $this->remainingQty($entry->id, $type);

        return DB::table('sparepartitem')
            ->where('companyId', Session::get('company_id'))
            ->whereIn('id', $items->keys())
            ->orderBy('itemName')
            ->get()
            ->map(fn($m) => [
                'id'           => $m->id,
                'itemName'     => $m->itemName,
                'codeNo'       => $m->codeNo,
                'hsnCode'      => $m->HSNCode,
                'unit'         => $m->unit,
                'itemCategory' => $m->itemCategory,
                'location'     => $m->location ?? ($m->itemLocation ?? ''),
                'orderQty'     => round((float) $items[$m->id], 3),
            ]);
    }

    // ───────────────────────── pages ─────────────────────────
    public function index()
    {
        $jobcardList = Jobcard::where('companyId', Session::get('company_id'))
            ->where('companyyearId', Session::get('companyyearId'))
            ->where('delete', 0)
            ->orderByDesc('id')
            ->get(['id', 'jobCardNo']);

        return view('employee.storemanager.job_card_part_request', compact('jobcardList'));
    }

    public function create()
    {
        $companyId = Session::get('company_id');

        $requestNos = [
            'Issue'  => $this->nextRequestNo($companyId, 'Issue'),
            'Return' => $this->nextRequestNo($companyId, 'Return'),
        ];

        return view('employee.storemanager.create_job_card_part_request', compact('requestNos'));
    }

    // ───────────────────────── dropdowns ─────────────────────────
    public function issues(Request $request)
    {
        $type = $request->type === 'Return' ? 'Return' : 'Issue';

        $rows = DB::table('jobcardsolution as s')
            ->join('jobcard as jc', 'jc.id', '=', 's.jobcardId')
            ->where('s.companyId', Session::get('company_id'))
            ->where('s.companyyearId', Session::get('companyyearId'))
            ->where('s.type', $type)
            ->where('s.delete', 0)
            ->where('jc.delete', 0)
            ->where('jc.status', 'Open')   // closed job card dropdown me nahi aayega
            ->whereRaw("(SELECT COALESCE(SUM(si.qty),0) FROM jobcardsolutionitem si
                          WHERE si.solutionId = s.id AND si.`delete` = 0)
                      > (SELECT COALESCE(SUM(ri.qty),0) FROM jobcardpartrequest r
                          JOIN jobcardpartrequestitem ri ON ri.requestId = r.id
                          WHERE r.issueId = s.id AND r.type = s.type AND r.`delete` = 0 AND ri.`delete` = 0)")
            ->orderByDesc('s.id')
            ->get(['s.id', 's.entryNo', 'jc.jobCardNo']);

        return response()->json($rows);
    }

    public function items(Request $request)
    {
        $type  = $request->type === 'Return' ? 'Return' : 'Issue';
        $entry = $this->findEntry($request->issueId, $type);
        if (!$entry || $entry->status === 'Closed') return response()->json([]);

        return response()->json($this->entryItems($entry, $type));
    }

    // ───────────────────────── store ─────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'type'                    => 'required|in:Issue,Return',
            'issueId'                 => 'required|integer',
            'requestDate'             => 'required|date',
            'items'                   => 'required|array|min:1',
            'items.*.sparepartitemId' => 'required|integer',
            'items.*.qty'             => 'required|numeric|gt:0',
        ], [
            'issueId.required' => 'Please select an issue no.',
            'items.required'   => 'Please add at least one item.',
        ]);

        $companyId  = Session::get('company_id');
        $employeeId = $this->employeeId();
        $type       = $request->type;

        $issue = $this->findEntry($request->issueId, $type);
        if (!$issue) return response()->json(['status' => false, 'message' => $type . ' no not found.'], 404);

        // Same item do baar aaye to qty jod do
        $need = collect($request->items)
            ->groupBy('sparepartitemId')
            ->map(fn($g) => round($g->sum(fn($r) => (float) $r['qty']), 3));

        DB::beginTransaction();

        try {
            // Job card lock: double submit / do user ek saath save kare to qty cross na ho
            $jc = Jobcard::where('id', $issue->jobcardId)->lockForUpdate()->first();

            if (!$jc || $jc->status === 'Closed') {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'This job card is closed. You cannot add part request.'], 422);
            }

            // Bill ab request se banta hai, isliye bachi qty se zyada request nahi
            $remaining = $this->remainingQty($issue->id, $type);
            foreach ($need as $id => $qty) {
                if ($qty > (float) ($remaining[$id] ?? 0)) {
                    DB::rollBack();
                    return response()->json(['status' => false, 'message' => 'Request qty cannot exceed remaining qty (' . ($remaining[$id] ?? 0) . ').'], 422);
                }
            }

            $entry = Jobcardpartrequest::create([
                'companyId'     => $companyId,
                'companyyearId' => Session::get('companyyearId'),
                'jobcardId'     => $issue->jobcardId,
                'issueId'       => $issue->id,
                'type'          => $type,
                'requestNo'     => $this->nextRequestNo($companyId, $type, true),
                'requestDate'   => Carbon::parse($request->requestDate)->format('Y-m-d'),
                'createdBy'     => $employeeId,
                'createdType'   => 'Store Manager',
            ]);

            foreach ($need as $id => $qty) {
                Jobcardpartrequestitem::create([
                    'companyId'       => $companyId,
                    'requestId'       => $entry->id,
                    'sparepartitemId' => (int) $id,
                    'qty'             => $qty,
                ]);
            }

            // Stock yahan update NAHI hota: super admin ki Issue entry me stock pehle hi minus ho chuka hai

            DB::commit();

            return response()->json(['status' => true, 'success' => "Saved successfully. ({$entry->requestNo})"], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return response()->json(['status' => false, 'message' => 'Something went wrong.'], 500);
        }
    }

    // ───────────────────────── list ─────────────────────────
    private function listQuery(Request $request)
    {
        $q = DB::table('jobcardpartrequest as r')
            ->join('jobcard as jc', 'jc.id', '=', 'r.jobcardId')
            ->join('jobcardsolution as s', 's.id', '=', 'r.issueId')
            ->leftJoin('employee as e', 'e.id', '=', 'r.createdBy')
            ->where('r.companyId', Session::get('company_id'))
            ->where('r.companyyearId', Session::get('companyyearId'))
            ->where('r.delete', 0)
            ->select([
                'r.id', 'r.requestNo', 'r.type', 'r.requestDate',
                'jc.jobCardNo', 's.entryNo as issueNo', 'e.name as requestedBy',
            ]);

        if ($request->filled('jobcardId')) $q->where('r.jobcardId', (int) $request->jobcardId);
        if ($request->filled('type'))      $q->where('r.type', $request->type);
        if ($request->filled('dateFrom'))  $q->whereDate('r.requestDate', '>=', $request->dateFrom);
        if ($request->filled('dateTo'))    $q->whereDate('r.requestDate', '<=', $request->dateTo);

        return $q;
    }

    private function applySearch($query, $search)
    {
        if ($search === '') return;

        $query->where(function ($q) use ($search) {
            $q->where('r.requestNo', 'like', "%{$search}%")
              ->orWhere('jc.jobCardNo', 'like', "%{$search}%")
              ->orWhere('s.entryNo', 'like', "%{$search}%")
              ->orWhere('e.name', 'like', "%{$search}%")
              ->orWhereRaw("DATE_FORMAT(r.requestDate, '%d-%m-%Y') like ?", ["%{$search}%"]);
        });
    }

    private function formatRow($r)
    {
        return [
            'encrypted_id' => Crypt::encryptString((string) $r->id),
            'requestDate'  => Carbon::parse($r->requestDate)->format('d-m-Y'),
            'requestNo'    => $r->requestNo,
            'type'         => $r->type,
            'requestedBy'  => $r->requestedBy ?? '-',
            'jobCardNo'    => $r->jobCardNo,
            'issueNo'      => $r->issueNo,
        ];
    }

    public function getData(Request $request)
    {
        $base  = $this->listQuery($request);
        $total = (clone $base)->count();

        $this->applySearch($base, trim($request->input('search.value', '')));
        $filtered = (clone $base)->count();

        $columns = [1 => 'r.requestDate', 2 => 'r.requestNo', 3 => 'r.type', 4 => 'e.name', 5 => 'jc.jobCardNo', 6 => 's.entryNo'];
        $orderBy = $columns[$request->input('order.0.column')] ?? 'r.id';
        $dir     = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy($orderBy, $dir)
            ->offset(max(0, (int) $request->input('start', 0)))
            ->limit(max(1, (int) $request->input('length', 10)))
            ->get();

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $rows->map(fn($r) => $this->formatRow($r)),
        ]);
    }

    public function details($enc)
    {
        try { $id = (int) Crypt::decryptString($enc); }
        catch (\Exception $e) { abort(404); }

        $row = $this->listQuery(new Request())->where('r.id', $id)->first();
        abort_if(!$row, 404);

        $items = DB::table('jobcardpartrequestitem as i')
            ->join('sparepartitem as spi', 'spi.id', '=', 'i.sparepartitemId')
            ->where('i.requestId', $id)
            ->where('i.delete', 0)
            ->get(['spi.codeNo', 'spi.itemName', 'spi.HSNCode', 'spi.unit', 'i.qty']);

        return response()->json(['entry' => $this->formatRow($row), 'items' => $items]);
    }

    // ───────────────────────── export ─────────────────────────
    private function exportRows(Request $request)
    {
        $q = $this->listQuery($request);
        $this->applySearch($q, trim($request->input('q', '')));

        return $q->orderByDesc('r.id')->get()->map(fn($r) => $this->formatRow($r));
    }

    public function exportExcel(Request $request)
    {
        $rows = $this->exportRows($request);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Date', 'Request No', 'Type', 'Requested By', 'Job Card No', 'Issue No']);
            foreach ($rows as $r) {
                fputcsv($out, [$r['requestDate'], $r['requestNo'], $r['type'], $r['requestedBy'], $r['jobCardNo'], $r['issueNo']]);
            }
            fclose($out);
        }, 'job-card-part-request-' . now()->format('d-m-Y') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        return Pdf::loadView('employee.storemanager.job_card_part_request.pdf', ['rows' => $this->exportRows($request)])
            ->setPaper('a4', 'landscape')
            ->stream('job-card-part-request.pdf');
    }
}