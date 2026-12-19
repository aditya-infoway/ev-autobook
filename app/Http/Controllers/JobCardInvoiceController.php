<?php

namespace App\Http\Controllers;

use App\Models\Jobcard;
use App\Models\Payment;
use App\Models\Useraccount;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class JobCardInvoiceController extends Controller
{
    // Party ledger ki sales entry ka module code. Spare part ledger me hi dikhana ho to 'SP.SALE' kar do.
    const MODULE_SALE = 'JC.INV';

    // ───────────── helpers ─────────────
    private function splitGst(float $amount, float $tax, bool $sameState): array
    {
        if ($sameState) {
            $half = round($amount * ($tax / 2) / 100, 2);
            return ['cgst' => $half, 'sgst' => $half, 'igst' => 0.0, 'netAmount' => round($amount + $half * 2, 2)];
        }
        $igst = round($amount * $tax / 100, 2);
        return ['cgst' => 0.0, 'sgst' => 0.0, 'igst' => $igst, 'netAmount' => round($amount + $igst, 2)];
    }

    private function toDbDate($d)
    {
        return $d ? Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d') : null;
    }

    // Job card ka poora bill (party + parts + labour + totals). details(), show() aur store() teeno yahi use karte hain.
    private function buildBill(int $jobcardId, $companyId): ?array
    {
        $jc = DB::table('jobcard as jc')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'jc.useraccountId')
            ->leftJoin('city as ct', 'ct.id', '=', 'ua.cityId')
            ->leftJoin('models as jm',  'jm.id',  '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id',  '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id', '=', 'jc.colourId')
            ->where('jc.id', $jobcardId)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->select(
                'jc.id', 'jc.jobCardNo', 'jc.status', 'jc.useraccountId', 'jc.registrationNo', 'jc.chassisNo', 'jc.kms',
                'jc.jcInvoiceNo',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                'ua.accountName', 'ua.mobileNo', 'ua.stateId as partyStateId', 'ct.cityName',
                DB::raw("COALESCE(jm.modelName,  jc.customModelName)   as modelName"),
                DB::raw("COALESCE(jv.variantName, jc.customVariantName) as variantName"),
                DB::raw("COALESCE(jco.colourName, jc.customColourName)  as colourName")
            )
            ->first();

        if (!$jc) return null;

        // Same state => CGST+SGST, alag state => IGST
        $companyStateId = (int) DB::table('usercompany')->where('companyId', $companyId)->value('stateId');
        $sameState = !$jc->partyStateId || (int) $jc->partyStateId === $companyStateId;

        // Parts: net qty (Issue - Return), rate aur GST sparepartitem se
        $parts = DB::table('jobcardsolutionitem as i')
            ->join('jobcardsolution as s', 's.id', '=', 'i.solutionId')
            ->join('sparepartitem as spi', 'spi.id', '=', 'i.sparepartitemId')
            ->where('s.jobcardId', $jobcardId)
            ->where('s.delete', 0)
            ->where('i.delete', 0)
            ->groupBy('spi.id', 'spi.codeNo', 'spi.itemName', 'spi.HSNCode', 'spi.unit', 'spi.salesPrice', 'spi.taxSlab')
            ->havingRaw("SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) > 0")
            ->orderBy('spi.itemName')
            ->selectRaw("spi.id, spi.codeNo, spi.itemName, spi.HSNCode as hsnCode, spi.unit, spi.salesPrice, spi.taxSlab,
                         SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) AS qty")
            ->get()
            ->map(function ($p) use ($sameState) {
                $qty    = round((float) $p->qty, 3);
                $rate   = (float) $p->salesPrice;
                $tax    = (float) $p->taxSlab;
                $amount = round($qty * $rate, 2);

                return array_merge([
                    'sparepartitemId' => $p->id,
                    'code'    => $p->codeNo,
                    'name'    => $p->itemName,
                    'hsnCode' => $p->hsnCode,
                    'unit'    => $p->unit,
                    'qty'     => $qty,
                    'rate'    => $rate,
                    'amount'  => $amount,
                    'taxSlab' => $tax,
                ], $this->splitGst($amount, $tax, $sameState));
            })->values();

        // Labour
        $labour = DB::table('jobcardlabourentryitem as li')
            ->join('jobcardlabourentry as le', 'le.id', '=', 'li.entryId')
            ->leftJoin('labourcode as lc', 'lc.id', '=', 'li.labourcodeId')
            ->where('le.jobcardId', $jobcardId)
            ->where('le.delete', 0)
            ->where('li.delete', 0)
            ->orderBy('li.id')
            ->get(['li.labourcodeId', 'lc.labourCode', 'lc.labourName', 'lc.hsnCode', 'li.qty', 'li.rate', 'li.amount', 'li.taxSlab'])
            ->map(function ($l) use ($sameState) {
                $amount = round((float) $l->amount, 2);
                $tax    = (float) $l->taxSlab;

                return array_merge([
                    'labourcodeId' => $l->labourcodeId,
                    'code'    => $l->labourCode,
                    'name'    => $l->labourName,
                    'hsnCode' => $l->hsnCode,
                    'unit'    => '',
                    'qty'     => (float) $l->qty,
                    'rate'    => (float) $l->rate,
                    'amount'  => $amount,
                    'taxSlab' => $tax,
                ], $this->splitGst($amount, $tax, $sameState));
            })->values();

        $all = $parts->concat($labour);

        $taxable = round($all->sum('amount'), 2);
        $cgst    = round($all->sum('cgst'), 2);
        $sgst    = round($all->sum('sgst'), 2);
        $igst    = round($all->sum('igst'), 2);
        $gst     = round($cgst + $sgst + $igst, 2);
        $actual  = round($taxable + $gst, 2);
        $ground  = round($actual);

        return [
            'jobcard'   => $jc,
            'sameState' => $sameState,
            'parts'     => $parts,
            'labour'    => $labour,
            'summary'   => [
                'partAmount'   => round($parts->sum('amount'), 2),
                'labourAmount' => round($labour->sum('amount'), 2),
                'taxable'      => $taxable,
                'cgst'         => $cgst,
                'sgst'         => $sgst,
                'igst'         => $igst,
                'gst'          => $gst,
                'actual'       => $actual,
                'roundAmount'  => round($ground - $actual, 2),
                'grandTotal'   => (float) $ground,
            ],
        ];
    }

    // ───────────── pages ─────────────
    public function index()
    {
        return view('pages.job_card_invoice');
    }

    public function create()
    {
        // Sirf Closed aur jinka invoice abhi nahi bana
        $jobcardList = Jobcard::where('companyId', Session::get('companyId'))
            ->where('companyyearId', Session::get('companyyearId'))
            ->where('delete', 0)
            ->where('status', 'Closed')
            ->whereNull('jcInvoiceNo')
            ->orderByDesc('id')
            ->get(['id', 'jobCardNo']);

        $invoiceNo = $this->jobCardInvoiceNoGenerate(Session::get('companyId'));   // sirf preview, save par fir se banta hai

        return view('pages.job_card_invoice_create', compact('jobcardList', 'invoiceNo'));
    }

    // ───────────── list (jinka invoice ban chuka hai) ─────────────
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
            ->where('jc.companyId', $companyId)
            ->where('jc.companyyearId', $companyyearId)
            ->where('jc.delete', 0)
            ->whereNotNull('jc.jcInvoiceNo')
            ->select([
                'jc.id', 'jc.jobCardNo', 'jc.jcInvoiceNo', 'jc.jcInvoiceTerms',
                'jc.jcTaxableValue', 'jc.jcGstAmount', 'jc.jcGrandTotal',
                DB::raw("DATE_FORMAT(jc.jcInvoiceDate, '%d-%m-%Y') as invoiceDate"),
                'ua.accountName',
            ]);

        $total = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('jc.jcInvoiceNo', 'like', "%{$search}%")
                  ->orWhere('jc.jobCardNo', 'like', "%{$search}%")
                  ->orWhere('ua.accountName', 'like', "%{$search}%")
                  ->orWhere('jc.jcInvoiceTerms', 'like', "%{$search}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderMap = [1 => 'jc.jcInvoiceNo', 2 => 'jc.jcInvoiceDate', 3 => 'jc.jobCardNo', 4 => 'ua.accountName',
                     5 => 'jc.jcInvoiceTerms', 6 => 'jc.jcTaxableValue', 7 => 'jc.jcGstAmount', 8 => 'jc.jcGrandTotal'];
        $orderCol = $orderMap[$request->input('order.0.column')] ?? 'jc.id';
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy($orderCol, $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(fn($r) => [
            'encrypted_id' => Crypt::encryptString((string) $r->id),
            'invoiceNo'    => $r->jcInvoiceNo,
            'invoiceDate'  => $r->invoiceDate,
            'jobCardNo'    => $r->jobCardNo,
            'accountName'  => $r->accountName ?? '',
            'terms'        => $r->jcInvoiceTerms,
            'taxableValue' => number_format((float) $r->jcTaxableValue, 2, '.', ''),
            'gstAmount'    => number_format((float) $r->jcGstAmount, 2, '.', ''),
            'groundTotal'  => number_format((float) $r->jcGrandTotal, 2, '.', ''),
        ]);

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // ───────────── details for create page (AJAX) ─────────────
    public function details($id)
    {
        $bill = $this->buildBill((int) $id, Session::get('companyId'));
        if (!$bill) return response()->json(['status' => false, 'message' => 'Job card not found.'], 404);

        if ($bill['jobcard']->status !== 'Closed') {
            return response()->json(['status' => false, 'message' => 'Job card is not closed.'], 422);
        }

        if ($bill['jobcard']->jcInvoiceNo) {
            return response()->json(['status' => false, 'message' => 'Invoice already generated for this job card.'], 422);
        }

        return response()->json(['status' => true] + $bill);
    }

    // ───────────── view saved invoice (AJAX) ─────────────
    public function show($enc)
    {
        try { $id = (int) Crypt::decryptString($enc); }
        catch (\Exception $e) { return response()->json(['status' => false], 404); }

        $companyId = Session::get('companyId');

        $jc = DB::table('jobcard as jc')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'jc.useraccountId')
            ->where('jc.id', $id)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->whereNotNull('jc.jcInvoiceNo')
            ->select(
                'jc.jobCardNo', 'jc.jcInvoiceNo', 'jc.jcInvoiceTerms', 'jc.jcTaxableValue', 'jc.jcCgstAmount',
                'jc.jcSgstAmount', 'jc.jcIgstAmount', 'jc.jcRoundAmount', 'jc.jcGrandTotal', 'ua.accountName',
                DB::raw("DATE_FORMAT(jc.jcInvoiceDate, '%d-%m-%Y') as invoiceDateF")
            )
            ->first();

        if (!$jc) return response()->json(['status' => false, 'message' => 'Invoice not found.'], 404);

        // Lines job card ke parts/labour se (job card closed hai, to wo badalte nahi). Totals invoice time par save hue the.
        $bill = $this->buildBill($id, $companyId);

        return response()->json([
            'status'  => true,
            'invoice' => [
                'invoiceNo'    => $jc->jcInvoiceNo,
                'invoiceDateF' => $jc->invoiceDateF,
                'jobCardNo'    => $jc->jobCardNo,
                'accountName'  => $jc->accountName,
                'terms'        => $jc->jcInvoiceTerms,
                'taxableValue' => $jc->jcTaxableValue,
                'cgstAmount'   => $jc->jcCgstAmount,
                'sgstAmount'   => $jc->jcSgstAmount,
                'igstAmount'   => $jc->jcIgstAmount,
                'roundAmount'  => $jc->jcRoundAmount,
                'groundTotal'  => $jc->jcGrandTotal,
            ],
            'parts'  => $bill['parts'],
            'labour' => $bill['labour'],
        ]);
    }

    // ───────────── generate invoice ─────────────
    public function store(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $request->validate([
            'jobcardId' => ['required', 'integer',
                Rule::exists('jobcard', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0))],
            'date'            => 'required|date_format:d-m-Y',
            'terms'           => 'required|in:Credit,Cash,Bank,Cash/Bank',
            'dueDate'         => 'nullable|date_format:d-m-Y',
            'cashAccountId'   => 'required_if:terms,Cash,Cash/Bank|nullable|integer',
            'bankAccountId'   => 'required_if:terms,Bank,Cash/Bank|nullable|integer',
            'cashAmount'      => 'required_if:terms,Cash/Bank|nullable|numeric|gt:0',
            'bankAmount'      => 'required_if:terms,Cash/Bank|nullable|numeric|gt:0',
            'mode'            => 'nullable|in:NEFT,RTGS,IMPS,CHEQUE,UPI,CARD',
            'chequeNo'        => 'required_if:mode,CHEQUE',
            'chequeDate'      => 'required_if:mode,CHEQUE|nullable|date_format:d-m-Y',
            'chequeClearDate' => 'required_if:mode,CHEQUE|nullable|date_format:d-m-Y',
        ], [
            'jobcardId.required'        => 'Please select a job card.',
            'cashAccountId.required_if' => 'Please select cash account.',
            'bankAccountId.required_if' => 'Please select bank account.',
        ]);

        DB::beginTransaction();

        try {
            // Company row lock: parallel save par invoice no duplicate na bane
            DB::table('company')->where('id', $companyId)->lockForUpdate()->first();

            // Job card lock: double click / parallel invoice se bachne ke liye
            $jc = Jobcard::where('id', $request->jobcardId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->first();

            if (!$jc || $jc->status !== 'Closed') {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Only closed job card can be invoiced.'], 422);
            }

            if ($jc->jcInvoiceNo) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Invoice already generated for this job card.'], 422);
            }

            // Sab kuch server par dobara calculate
            $bill = $this->buildBill($jc->id, $companyId);
            $s    = $bill['summary'];

            if ($bill['parts']->concat($bill['labour'])->isEmpty()) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'No parts or labour found on this job card.'], 422);
            }

            $terms      = $request->terms;
            $grandTotal = (float) $s['grandTotal'];

            if ($terms === 'Cash/Bank' && abs((float) $request->cashAmount + (float) $request->bankAmount - $grandTotal) > 0.01) {
                DB::rollBack();
                return response()->json([
                    'status'  => false,
                    'message' => 'Cash + Bank amount must be equal to Grand Total (' . number_format($grandTotal, 2) . ').',
                ], 422);
            }

            $partyAccountId = (int) $jc->useraccountId;
            $party = Useraccount::where('id', $partyAccountId)->where('companyId', $companyId)->first();
            if (!$party) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Party account not found.'], 422);
            }

            $invoiceDate = $this->toDbDate($request->date);
            $invoiceNo   = $this->jobCardInvoiceNoGenerate($companyId);

            // ── Invoice data jobcard table me ──
            $jc->update([
                'jcInvoiceNo'        => $invoiceNo,
                'jcInvoiceDate'      => $invoiceDate,
                'jcInvoiceTerms'     => $terms,
                'jcInvoiceDueDate'   => $terms === 'Credit' ? $this->toDbDate($request->dueDate) : null,
                'jcInvoiceNarration' => $request->narration,
                'jcSameState'        => $bill['sameState'],
                'jcPartAmount'       => $s['partAmount'],
                'jcLabourAmount'     => $s['labourAmount'],
                'jcTaxableValue'     => $s['taxable'],
                'jcCgstAmount'       => $s['cgst'],
                'jcSgstAmount'       => $s['sgst'],
                'jcIgstAmount'       => $s['igst'],
                'jcGstAmount'        => $s['gst'],
                'jcActualTotal'      => $s['actual'],
                'jcRoundAmount'      => $s['roundAmount'],
                'jcGrandTotal'       => $grandTotal,
                'jcInvoicedOn'       => now(),
                'jcInvoicedBy'       => $companyId,
                'jcInvoicedType'     => 'Super Admin',
            ]);

            // ── Payment entries (spare part sales jaisi) ──
            $cashAmount = $terms === 'Cash' ? $grandTotal : ($terms === 'Cash/Bank' ? (float) $request->cashAmount : 0);
            $bankAmount = $terms === 'Bank' ? $grandTotal : ($terms === 'Cash/Bank' ? (float) $request->bankAmount : 0);

            $base = [
                'companyId'     => $companyId,
                'companyyearId' => $companyyearId,
                'jobcardId'     => $jc->id,
                'date'          => $invoiceDate,
                'useraccountId' => $partyAccountId,
                'managePayment' => 'JOB CARD INVOICE',
                'createdBy'     => $companyId,
                'createdType'   => 'Super Admin',
            ];

            // A) Sales entry (party ledger debit)
            Payment::create($base + [
                'unicode'                   => '-',
                'voucherType'               => 'JOB CARD INVOICE',
                'paymentCollectedByModules' => self::MODULE_SALE,
                'paymentType'               => 'CREDIT',
                'amount'                    => $grandTotal,
                'verifyStatus'              => 'Verified',
            ]);

            $party->updateBalance($grandTotal, 'DR');

            // B) Cash receipt
            if ($cashAmount > 0) {
                Payment::create($base + [
                    'unicode'                   => $this->generateCashReceiptCode($companyId),
                    'voucherType'               => 'CASH RECEIPT',
                    'paymentCollectedByModules' => 'SCR',
                    'paymentType'               => 'CASH',
                    'amount'                    => $cashAmount,
                    'accountId'                 => $request->cashAccountId,
                    'verifyStatus'              => 'Pending',
                ]);
            }

            // C) Bank receipt
            if ($bankAmount > 0) {
                $isCheque = $request->mode === 'CHEQUE';

                Payment::create($base + [
                    'unicode'                   => $this->generateBankReceiptCode($companyId),
                    'voucherType'               => 'BANK RECEIPT',
                    'paymentCollectedByModules' => 'SBR',
                    'paymentType'               => 'BANK',
                    'amount'                    => $bankAmount,
                    'accountId'                 => $request->bankAccountId,
                    'mode'                      => $request->mode,
                    'chequeNo'                  => $isCheque ? $request->chequeNo : null,
                    'chequeDate'                => $isCheque ? $this->toDbDate($request->chequeDate) : null,
                    'chequeClearDate'           => $isCheque ? $this->toDbDate($request->chequeClearDate) : null,
                    'narration'                 => $request->bankNarration,
                    'verifyStatus'              => 'Pending',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => "Invoice {$invoiceNo} generated successfully.",
                'id'      => $jc->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return response()->json(['status' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    // ───────────── print / PDF ─────────────
    public function print($enc)
    {
        try { $id = (int) Crypt::decryptString($enc); }
        catch (\Exception $e) { abort(404, 'Invalid ID'); }

        $companyId = Session::get('companyId');

        // ── Invoice (jobcard row) ──
        $inv = DB::table('jobcard as jc')
            ->leftJoin('models as jm',  'jm.id',  '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id',  '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id', '=', 'jc.colourId')
            ->where('jc.id', $id)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->whereNotNull('jc.jcInvoiceNo')
            ->select(
                'jc.*',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDateF"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTimeF"),
                DB::raw("DATE_FORMAT(jc.jcInvoiceDate, '%d-%m-%Y') as invoiceDateF"),
                DB::raw("DATE_FORMAT(jc.jcInvoiceDueDate, '%d-%m-%Y') as dueDateF"),
                DB::raw("COALESCE(jm.modelName,  jc.customModelName)   as modelName"),
                DB::raw("COALESCE(jv.variantName, jc.customVariantName) as variantName"),
                DB::raw("COALESCE(jco.colourName, jc.customColourName)  as colourName")
            )
            ->first();

        if (!$inv) abort(404, 'Record not found');

        // ── Company ──
        $userCompany = \App\Models\UserCompany::leftJoin('state', 'state.id', '=', 'usercompany.stateId')
            ->leftJoin('city', 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select('usercompany.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        // ── Party ──
        $party = Useraccount::leftJoin('state', 'state.id', '=', 'useraccount.stateId')
            ->leftJoin('city', 'city.id', '=', 'useraccount.cityId')
            ->where('useraccount.companyId', $companyId)
            ->where('useraccount.id', $inv->useraccountId)
            ->select('useraccount.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        // ── Customer voice / complaint / solution ──
        $services = DB::table('jobcarddetails as jd')
            ->leftJoin('customervoice as cv', 'jd.customervoiceId', '=', 'cv.id')
            ->leftJoin('complaint as cmp',    'jd.complaintId',     '=', 'cmp.id')
            ->leftJoin('solution as sol',     'jd.solutionId',      '=', 'sol.id')
            ->where('jd.jobcardId', $id)
            ->where('jd.delete', 0)
            ->select('cv.customerVoice', 'cmp.complaintName', 'sol.solutionName')
            ->get();

        // ── Parts / Labour lines ──
        $bill   = $this->buildBill($id, $companyId);
        $parts  = $bill['parts'];
        $labour = $bill['labour'];

        $amountInWords = self::numberToWordsIndian($inv->jcGrandTotal);

        return view('pages.job_card_invoice_print', compact(
            'inv', 'userCompany', 'party', 'services', 'parts', 'labour', 'amountInWords'
        ));
    }
}