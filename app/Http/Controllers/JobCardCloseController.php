<?php

namespace App\Http\Controllers;

use App\Models\Jobcard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class JobCardCloseController extends Controller
{
    private array $creatorCache = [];

    private function creatorName($type, $id)
    {
        $key = $type . '|' . $id;
        if (isset($this->creatorCache[$key])) return $this->creatorCache[$key];

        if ($type === 'Super Admin')                        $name = DB::table('company')->where('id', $id)->value('companyName');
        elseif (in_array($type, ['Branch', 'Main Branch'])) $name = DB::table('branch')->where('id', $id)->value('branchName');
        else                                                $name = DB::table('employee')->where('id', $id)->value('name');

        return $this->creatorCache[$key] = ($name ?: '-');
    }

    // ───────────── pages ─────────────
    public function index()
    {
        return view('pages.job_card_close');
    }

    public function create()
    {
        $jobcardList = Jobcard::where('companyId', Session::get('companyId'))
            ->where('companyyearId', Session::get('companyyearId'))
            ->where('delete', 0)
            ->where('status', 'Open')
            ->orderByDesc('id')
            ->get(['id', 'jobCardNo']);

        return view('pages.job_card_close_create', [
            'jobcardList' => $jobcardList,
            'selectedId'  => null,
            'readonly'    => false,
        ]);
    }

    // List se eye icon: closed job card ko read-only dikhata hai
    public function show($enc)
    {
        try { $id = (int) Crypt::decryptString($enc); }
        catch (\Exception $e) { abort(404); }

        $jc = Jobcard::where('id', $id)
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->where('status', 'Closed')
            ->first(['id', 'jobCardNo']);
        abort_if(!$jc, 404);

        return view('pages.job_card_close_create', [
            'jobcardList' => collect([$jc]),
            'selectedId'  => $jc->id,
            'readonly'    => true,
        ]);
    }

    // ───────────── list (DataTable) ─────────────
    public function getData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('jobcard as jc')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'jc.useraccountId')
            ->leftJoin('city as ct', 'ct.id', '=', 'ua.cityId')
            ->where('jc.companyId', $companyId)
            ->where('jc.companyyearId', $companyyearId)
            ->where('jc.delete', 0)
            ->where('jc.status', 'Closed')
            ->select([
                'jc.id', 'jc.jobCardNo', 'jc.closedBy', 'jc.closedType',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("DATE_FORMAT(jc.closedOn, '%d-%m-%Y %h:%i %p') as closedOn"),
                'ua.accountName', 'ua.mobileNo', 'ct.cityName',
            ]);

        $total = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('jc.jobCardNo', 'like', "%{$search}%")
                  ->orWhere('ua.accountName', 'like', "%{$search}%")
                  ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                  ->orWhere('ct.cityName', 'like', "%{$search}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderMap = [1 => 'jc.jobCardNo', 2 => 'jc.jobCardDate', 3 => 'ua.accountName', 6 => 'jc.closedOn'];
        $orderCol = $orderMap[$request->input('order.0.column')] ?? 'jc.closedOn';
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy($orderCol, $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(fn($r) => [
            'encrypted_id' => Crypt::encryptString((string) $r->id),
            'jobCardNo'    => $r->jobCardNo,
            'jobCardDate'  => $r->jobCardDate,
            'accountName'  => $r->accountName ?? '',
            'mobileNo'     => $r->mobileNo ?? '',
            'cityName'     => $r->cityName ?? '',
            'closedOn'     => $r->closedOn ?? '-',
            'closedBy'     => $this->creatorName($r->closedType, $r->closedBy),
        ]);

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // ───────────── details (AJAX) ─────────────
    public function details($id)
    {
        $companyId = Session::get('companyId');
        $id = (int) $id;

        $jc = DB::table('jobcard as jc')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'jc.useraccountId')
            ->leftJoin('city as ct', 'ct.id', '=', 'ua.cityId')
            ->leftJoin('models as jm',  'jm.id',  '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id',  '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id', '=', 'jc.colourId')
            ->where('jc.id', $id)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->select(
                'jc.id', 'jc.jobCardNo', 'jc.status', 'jc.registrationNo', 'jc.kms',
                'jc.chassisNo', 'jc.batteryNo', 'jc.motorNo', 'jc.chargerNo', 'jc.keyNo',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTime"),
                DB::raw("DATE_FORMAT(jc.closedOn, '%d-%m-%Y %h:%i %p') as closedOn"),
                'ua.accountName', 'ua.mobileNo', 'ct.cityName',
                DB::raw("COALESCE(jm.modelName,  jc.customModelName)   as modelName"),
                DB::raw("COALESCE(jv.variantName, jc.customVariantName) as variantName"),
                DB::raw("COALESCE(jco.colourName, jc.customColourName)  as colourName")
            )
            ->first();

        if (!$jc) return response()->json(['status' => false, 'message' => 'Job card not found.'], 404);

        // Customer voice / complaint / solution
        $services = DB::table('jobcarddetails as jd')
            ->leftJoin('customervoice as cv', 'jd.customervoiceId', '=', 'cv.id')
            ->leftJoin('complaint as cmp',    'jd.complaintId',     '=', 'cmp.id')
            ->leftJoin('solution as sol',     'jd.solutionId',      '=', 'sol.id')
            ->where('jd.jobcardId', $id)
            ->where('jd.delete', 0)
            ->select('cv.customerVoice', 'cmp.complaintName', 'sol.solutionName')
            ->get();

        // Parts: net qty (Issue - Return). Sirf jinka net > 0 hai
        // NOTE: agar sparepartitem me rate / gst columns hain to yahan select karke neeche JS me dikha sakte ho
        $parts = DB::table('jobcardsolutionitem as i')
            ->join('jobcardsolution as s', 's.id', '=', 'i.solutionId')
            ->join('sparepartitem as spi', 'spi.id', '=', 'i.sparepartitemId')
            ->where('s.jobcardId', $id)
            ->where('s.delete', 0)
            ->where('i.delete', 0)
            ->groupBy('spi.id', 'spi.codeNo', 'spi.itemName', 'spi.HSNCode', 'spi.unit')
            ->havingRaw("SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) > 0")
            ->orderBy('spi.itemName')
            ->selectRaw("spi.codeNo, spi.itemName, spi.HSNCode as hsnCode, spi.unit,
                         SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) AS qty")
            ->get()
            ->map(fn($p) => [
                'codeNo'   => $p->codeNo,
                'itemName' => $p->itemName,
                'hsnCode'  => $p->hsnCode,
                'unit'     => $p->unit,
                'qty'      => (float) $p->qty,
            ]);

        // Labour
        $labour = DB::table('jobcardlabourentryitem as li')
            ->join('jobcardlabourentry as le', 'le.id', '=', 'li.entryId')
            ->leftJoin('labourcode as lc', 'lc.id', '=', 'li.labourcodeId')
            ->where('le.jobcardId', $id)
            ->where('le.delete', 0)
            ->where('li.delete', 0)
            ->orderBy('li.id')
            ->get(['lc.labourCode', 'lc.labourName', 'lc.hsnCode', 'li.qty', 'li.rate', 'li.amount', 'li.taxSlab', 'li.cgst', 'li.sgst', 'li.netAmount'])
            ->map(fn($l) => [
                'labourCode' => $l->labourCode,
                'labourName' => $l->labourName,
                'hsnCode'    => $l->hsnCode,
                'qty'        => (float) $l->qty,
                'rate'       => (float) $l->rate,
                'amount'     => (float) $l->amount,
                'taxSlab'    => (float) $l->taxSlab,
                'cgst'       => (float) $l->cgst,
                'sgst'       => (float) $l->sgst,
                'netAmount'  => (float) $l->netAmount,
            ]);

        return response()->json([
            'status'   => true,
            'jobcard'  => $jc,
            'services' => $services,
            'parts'    => $parts->values(),
            'labour'   => $labour->values(),
            'summary'  => [
                'partItems'   => $parts->count(),
                'partQty'     => round($parts->sum('qty'), 3),
                'labourLines' => $labour->count(),
                'amount'      => round($labour->sum('amount'), 2),
                'cgst'        => round($labour->sum('cgst'), 2),
                'sgst'        => round($labour->sum('sgst'), 2),
                'tax'         => round($labour->sum('cgst') + $labour->sum('sgst'), 2),
                'netTotal'    => round($labour->sum('netAmount'), 2),
            ],
        ]);
    }

    // ───────────── close ─────────────
    public function store(Request $request)
    {
        $companyId = Session::get('companyId');

        $request->validate([
            'jobcardId' => ['required', 'integer',
                Rule::exists('jobcard', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0))],
        ], [
            'jobcardId.required' => 'Please select a job card.',
        ]);

        DB::beginTransaction();

        try {
            // Lock: double click / parallel close se bachne ke liye
            $jc = Jobcard::where('id', $request->jobcardId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->first();

            if (!$jc || $jc->status === 'Closed') {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Job card is already closed.'], 422);
            }

            $jc->status     = 'Closed';
            $jc->closedOn   = now();
            $jc->closedBy   = $companyId;
            $jc->closedType = 'Super Admin';
            $jc->save();

            DB::commit();

            return response()->json(['status' => true, 'success' => "Job card {$jc->jobCardNo} closed successfully."], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return response()->json(['status' => false, 'message' => 'Something went wrong.'], 500);
        }
    }
}