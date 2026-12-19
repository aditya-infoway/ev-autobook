<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Payment;
use App\Models\Branch;
use App\Models\Sparepartpurchase;
use App\Models\Sparepartpurchasedetails;
use App\Models\Sparepartpurchaseorder;
use App\Models\Sparepartsales;
use App\Models\Sparepartsalesdetails;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class SparepartsalesController extends Controller
{

    public function index()
    {
        return view('pages.spare_part_sales_register');
    }

    public function add()
    {
        $companyId = Session::get('companyId');

         $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get()
            ->map(fn($b) => [
                'id'            => $b->id,
                'name'          => $b->branchName . ($b->branchCode ? ' (' . $b->branchCode . ')' : ''),
                'useraccountId' => $b->useraccountId,
            ]);

        $invoiceNo = $this->sparePartInvoiceNoGenerate($companyId);

        // pass everything to view
        return view('pages.spare_part_sales_entry', compact('countries', 'groupList', 'branchList', 'invoiceNo'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int)$request->input('draw', 1);
        $start  = max(0, (int)$request->input('start', 0));
        $length = max(1, (int)$request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        /* ----------------------------------------------------
        *  1) TOTAL COUNT — NO GROUP BY — NO JOIN
        * ---------------------------------------------------- */
        $total = DB::table('sparepartsales')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('sparepartsales as sps')
            ->leftJoin('useraccount as ua', 'sps.useraccountId', '=', 'ua.id')
            ->where('sps.companyId', $companyId)
            ->where('sps.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('sps.saleType', 'like', "%{$search}%")
                ->orWhere('sps.terms', 'like', "%{$search}%")
                ->orWhere('sps.invoiceNo', 'like', "%{$search}%")
                ->orWhere('sps.totalValue', 'like', "%{$search}%")
                ->orWhere('sps.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('sps.cgstAmount', 'like', "%{$search}%")
                ->orWhere('sps.sgstAmount', 'like', "%{$search}%")
                ->orWhere('sps.igstAmount', 'like', "%{$search}%")
                ->orWhere('sps.groundTotal', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $filteredQuery->count();


        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('sparepartsales as sps')
            ->leftJoin('useraccount as ua', 'sps.useraccountId', '=', 'ua.id')
            ->leftJoin('sparepartsalesdetails as spsd', function ($join) {
                $join->on('spsd.sparepartsalesId', '=', 'sps.id')
                    ->where('spsd.delete', 0);
            })
            ->select([
                'sps.id',
                'ua.accountName',
                'sps.saleType',
                'sps.terms',
                'sps.invoiceNo',
                'sps.totalValue',
                'sps.freightInsuranceOther',
                'sps.discount',
                'sps.cgstAmount',
                'sps.sgstAmount',
                'sps.igstAmount',
                'sps.groundTotal',
                DB::raw('SUM(spsd.quantity) as qtyTotal'),
                DB::raw("
                    CASE 
                        WHEN SUM(CASE WHEN spsd.inWardStatus = 0 THEN 1 ELSE 0 END) > 0 
                            THEN 'Pending'
                        ELSE 'Success'
                    END as inWardStatusText
                "),
                DB::raw("DATE_FORMAT(sps.date, '%d-%m-%Y') as date")
            ])
            ->where('sps.companyId', $companyId)
            ->where('sps.delete', 0)
            ->groupBy(
                'sps.id','ua.accountName', 'sps.saleType','sps.terms','sps.invoiceNo','sps.freightInsuranceOther',
                'sps.discount','sps.cgstAmount','sps.sgstAmount','sps.igstAmount','sps.groundTotal',
                'sps.date','sps.totalValue'
            );

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('sps.saleType', 'like', "%{$search}%")
                ->orWhere('sps.terms', 'like', "%{$search}%")
                ->orWhere('sps.invoiceNo', 'like', "%{$search}%")
                ->orWhere('sps.totalValue', 'like', "%{$search}%")
                ->orWhere('sps.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('sps.cgstAmount', 'like', "%{$search}%")
                ->orWhere('sps.sgstAmount', 'like', "%{$search}%")
                ->orWhere('sps.igstAmount', 'like', "%{$search}%")
                ->orWhere('sps.groundTotal', 'like', "%{$search}%");
            });
        }

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'sps.id', 
            1=>'ua.accountName',
            2=>'sps.terms', 
            3=>'sps.invoiceNo', 
            4=>'sps.groundTotal', 
            5=>'sps.groundTotal', 
            6=>'qtyTotal',
            7=>'freightInsuranceOther',
            8=>'cgstAmount',
            9=>'sgstAmount',
            10=>'igstAmount',
            11=>'totalValue',
            12=>'inWardStatusText',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

        $rows = $dataQuery
                    ->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();


        /* format result */
        $data = $rows->map(function($r){
            return [
                'id' => $r->id,
                'encrypted_id' => Crypt::encryptString((string)$r->id),
                'accountName' => $r->accountName,
                'saleType' => $r->saleType,
                'terms' => $r->terms,
                'invoiceNo' => $r->invoiceNo,
                'groundTotal' => $r->groundTotal,
                'qtyTotal' => $r->qtyTotal,
                'status' => $r->inWardStatusText,
                'totalValue' => $r->totalValue,
                'freightInsuranceOther' => $r->freightInsuranceOther,
                'discount' => $r->discount,
                'cgstAmount' => $r->cgstAmount,
                'sgstAmount' => $r->sgstAmount,
                'igstAmount' => $r->igstAmount,
                'date' => $r->date,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId = Session::get('companyId');
            $companyyearId = Session::get('companyyearId');
            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            // Purane form (accountId) ke liye support
            if ($request->filled('accountId')) {
                if ($request->terms === 'Cash' && !$request->filled('cashAccountId')) {
                    $request->merge(['cashAccountId' => $request->accountId]);
                }
                if ($request->terms === 'Bank' && !$request->filled('bankAccountId')) {
                    $request->merge(['bankAccountId' => $request->accountId]);
                }
            }

            // ─────────────────────────────────────────────
            // 1. VALIDATION
            // ─────────────────────────────────────────────
            $request->validate([
                'saleType'                       => 'required|in:B2C,B2B,Branch',
                'date'                           => 'required|date_format:d-m-Y',
                'terms'                          => 'required|in:Credit,Cash,Bank,Cash/Bank',
                'useraccountId'                  => 'required_unless:saleType,Branch|nullable|integer',
                'branchId'                       => 'required_if:saleType,Branch|nullable|integer',
                'items'                          => 'required|array|min:1',
                'items.*.sparepartitemId'        => 'required|integer',
                'items.*.itemType'               => 'required|in:Free,Paid,Warranty',
                'items.*.quantity'               => 'required|numeric|min:0.01',
                'items.*.salesPrice'             => 'required|numeric|min:0',
                'items.*.gstPercent'             => 'required|numeric|min:0',
                'items.*.netAmount'              => 'required|numeric|min:0',
                'items.*.otherChargesPercentage' => 'nullable|numeric',
                'items.*.otherChargesAmount'     => 'nullable|numeric',
                'items.*.gstAmount'              => 'nullable|numeric',
                'groundTotal'                    => 'required|numeric|min:0',
                'cashAccountId'                  => 'required_if:terms,Cash,Cash/Bank|nullable|integer',
                'bankAccountId'                  => 'required_if:terms,Bank,Cash/Bank|nullable|integer',
                'cashAmount'                     => 'required_if:terms,Cash/Bank|nullable|numeric|gt:0',
                'bankAmount'                     => 'required_if:terms,Cash/Bank|nullable|numeric|gt:0',
                'mode'                           => 'nullable|in:NEFT,RTGS,IMPS,CHEQUE,UPI,CARD',
                'chequeNo'                       => 'required_if:mode,CHEQUE',
                'chequeDate'                     => 'required_if:mode,CHEQUE|nullable|date_format:d-m-Y',
                'chequeClearDate'                => 'required_if:mode,CHEQUE|nullable|date_format:d-m-Y',
            ]);

            if ($request->terms === 'Cash/Bank'
                && abs((float) $request->cashAmount + (float) $request->bankAmount - (float) $request->groundTotal) > 0.01) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'cashAmount' => 'Cash + Bank amount must be equal to Grand Total.',
                ]);
            }

            // ── Party / Branch resolve ──
            $saleType       = $request->saleType;
            $partyAccountId = $request->useraccountId;
            $branchId       = 0;

            if ($saleType === 'Branch') {
                $branch = Branch::where('id', $request->branchId)
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->first();

                if (!$branch || !$branch->useraccountId) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'branchId' => 'Invalid branch or branch account is not linked.',
                    ]);
                }

                $branchId       = $branch->id;
                $partyAccountId = $branch->useraccountId;
            }

            // ─────────────────────────────────────────────
            // 2. DATE CONVERSIONS + LAST ENTRY DATE CHECK
            // ─────────────────────────────────────────────
            $saleDate = Carbon::createFromFormat('d-m-Y', $request->date)->startOfDay();

            // Is company ki last (sabse badi date wali) entry
            // $lastSale = Sparepartsales::where('companyId', $companyId)
            //     ->where('delete', 0)
            //     ->orderBy('date', 'desc')
            //     ->orderBy('id', 'desc')
            //     ->first();

            // if ($lastSale && $saleDate->lt(Carbon::parse($lastSale->date)->startOfDay())) {
            //     throw \Illuminate\Validation\ValidationException::withMessages([
            //         'date' => 'Date must be ' . Carbon::parse($lastSale->date)->format('d-m-Y') .
            //                 ' or later. You cannot select a date earlier than the last entry date.',
            //     ]);
            // }

            $dueDate = null;
            if ($request->terms === 'Credit' && $request->filled('dueDate')) {
                $dueDate = Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d');
            }

            // ─────────────────────────────────────────────
            // 3. INSERT MAIN PURCHASE RECORD
            // ─────────────────────────────────────────────
            $sales = Sparepartsales::create([
                'companyId'                  => $companyId,
                'companyyearId'              => $companyyearId,
                'date'                       => $saleDate->format('Y-m-d'),
                'saleType'                   => $request->saleType,
                'terms'                      => $request->terms,
                'useraccountId'              => $partyAccountId,
                'partyBranchId'              => $branchId,
                'invoiceNo'                  => $request->invoiceNo,
                'branchId'                   => $request->branchId ?? 0,
                'dueDate'                    => $dueDate,
                'narration'                  => $request->narration,
                'otherCharge'                => $request->otherCharge            ?? 0,
                'discount'                   => $request->discount               ?? 0,
                'totalValue'                 => $request->totalValue             ?? 0,
                'freightInsuranceOther'      => $request->freightInsuranceOther  ?? 0,
                'newTaxbleValue'             => $request->newTaxbleValue         ?? 0,
                'gstAmount'                  => $request->gstAmount              ?? 0,
                'cgstAmount'                 => $request->cgstAmount             ?? 0,
                'sgstAmount'                 => $request->sgstAmount             ?? 0,
                'igstAmount'                 => $request->igstAmount             ?? 0,
                'actualGroundTotal'          => $request->actualGroundTotal      ?? 0,
                'groundTotal'                => $request->groundTotal            ?? 0,
                'createdBy'                  => $companyId,
                'createdType'                => 'Super Admin',
            ]);

            // ─────────────────────────────────────────────
            // 4. INSERT ALL ITEM DETAILS
            // ─────────────────────────────────────────────
            foreach ($request->items as $row) {
                $qty            = floatval($row['quantity']);
                $salesPrice  = floatval($row['salesPrice']);    // blade sends "salesPrice"
                $gstPercent     = floatval($row['gstPercent']);
                $netAmount      = floatval($row['netAmount']);

                $otherChargesPercentage = floatval($row['otherChargesPercentage'] ?? 0);
                $otherChargesAmount     = floatval($row['otherChargesAmount']     ?? 0);
                $discountAmount         = floatval($row['discountAmount']         ?? 0);
                $gstAmount              = floatval($row['gstAmount']              ?? 0);
                $finalNetAmount         = floatval($row['netAmount']              ?? 0);

                Sparepartsalesdetails::create([
                    'companyId'              => $companyId,
                    'sparepartsalesId'       => $sales->id,
                    'sparepartitemId'        => $row['sparepartitemId'],
                    'itemType'               => $row['itemType'],
                    'quantity'               => $qty,
                    'salesPrice'             => $salesPrice,
                    'netAmount'              => $netAmount,
                    'gstPercent'             => $gstPercent,
                    'otherChargesPercentage' => $otherChargesPercentage,
                    'otherChargesAmount'     => $otherChargesAmount,
                    'discountAmount'         => $discountAmount,
                    'gstAmount'              => $gstAmount,
                    'finalNetAmount'         => $finalNetAmount,
                ]);
            }

            // ─────────────────────────────────────────────
            // 5. PAYMENT ENTRY + LEDGER UPDATE
            // ─────────────────────────────────────────────
            $useraccountDetails = Useraccount::where('id', $partyAccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms      = $request->terms;
            $grandTotal = (float) $request->groundTotal;

            // Terms ke hisab se Cash / Bank amount
            $cashAmount = $terms === 'Cash' ? $grandTotal : ($terms === 'Cash/Bank' ? (float) $request->cashAmount : 0);
            $bankAmount = $terms === 'Bank' ? $grandTotal : ($terms === 'Cash/Bank' ? (float) $request->bankAmount : 0);

            $base = [
                'companyId'        => $companyId,
                'companyyearId'    => $companyyearId,
                'sparepartsalesId' => $sales->id,
                'date'             => date('Y-m-d'),
                'useraccountId'    => $partyAccountId,
                'managePayment'    => 'SPARE PART SALES',
                'createdBy'        => $companyId,
                'createdType'      => 'Super Admin',
            ];

            // ── A) Sales debit entry (party ledger) ──
            Payment::create($base + [
                'unicode'                   => '-',
                'voucherType'               => 'SPARE PART SALES',
                'paymentCollectedByModules' => 'SP.SALE',
                'paymentType'               => 'CREDIT',
                'amount'                    => $grandTotal,
                'verifyStatus'              => 'Verified',
            ]);

            $useraccountDetails->updateBalance($grandTotal, 'DR');

            // ── B) Cash receipt ──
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

            // ── C) Bank receipt ──
            if ($bankAmount > 0) {
                $toDbDate = fn($d) => $d ? Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d') : null;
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
                    'chequeDate'                => $isCheque ? $toDbDate($request->chequeDate) : null,
                    'chequeClearDate'           => $isCheque ? $toDbDate($request->chequeClearDate) : null,
                    'narration'                 => $request->bankNarration,
                    'verifyStatus'              => 'Pending',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare Part sales saved successfully!',
                'id'      => $sales->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $ve->errors(),
            ], 422);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function storePOS(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId = Session::get('companyId');
            $companyyearId = Session::get('companyyearId');
            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            // ─────────────────────────────────────────────
            // 1. VALIDATION
            // ─────────────────────────────────────────────
            $request->validate([
                'saleType'                       => 'required|in:B2C,B2B,Branch',
                'date'                           => 'required|date_format:d-m-Y',
                'terms'                          => 'required|in:Credit,Cash,Bank',
                'useraccountId'                  => 'required_unless:saleType,Branch|nullable|integer',
                'branchId'                       => 'required_if:saleType,Branch|nullable|integer',
                'items'                          => 'required|array|min:1',
                'items.*.sparepartitemId'        => 'required|integer',
                'items.*.itemType'               => 'required|in:Free,Paid,Warranty',
                'items.*.quantity'               => 'required|numeric|min:0.01',
                'items.*.salesPrice'             => 'required|numeric|min:0',
                'items.*.gstPercent'             => 'required|numeric|min:0',
                'items.*.netAmount'              => 'required|numeric|min:0',
                'items.*.otherChargesPercentage' => 'nullable|numeric',
                'items.*.otherChargesAmount'     => 'nullable|numeric',
                'items.*.gstAmount'              => 'nullable|numeric',
            ]);

            // ── Party / Branch resolve ──
            $saleType       = $request->saleType;
            $partyAccountId = $request->useraccountId;
            $branchId       = 0;

            if ($saleType === 'Branch') {
                $branch = Branch::where('id', $request->branchId)
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->first();

                if (!$branch || !$branch->useraccountId) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'branchId' => 'Invalid branch or branch account is not linked.',
                    ]);
                }

                $branchId       = $branch->id;
                $partyAccountId = $branch->useraccountId;
            }

            // ─────────────────────────────────────────────
            // 2. DATE CONVERSIONS + LAST ENTRY DATE CHECK
            // ─────────────────────────────────────────────
            $saleDate = Carbon::createFromFormat('d-m-Y', $request->date)->startOfDay();

            // Is company ki last (sabse badi date wali) entry
            // $lastSale = Sparepartsales::where('companyId', $companyId)
            //     ->where('delete', 0)
            //     ->orderBy('date', 'desc')
            //     ->orderBy('id', 'desc')
            //     ->first();

            // if ($lastSale && $saleDate->lt(Carbon::parse($lastSale->date)->startOfDay())) {
            //     throw \Illuminate\Validation\ValidationException::withMessages([
            //         'date' => 'Date must be ' . Carbon::parse($lastSale->date)->format('d-m-Y') .
            //                 ' or later. You cannot select a date earlier than the last entry date.',
            //     ]);
            // }

            $dueDate = null;
            if ($request->terms === 'Credit' && $request->filled('dueDate')) {
                $dueDate = Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d');
            }

            // ─────────────────────────────────────────────
            // 3. INSERT MAIN PURCHASE RECORD
            // ─────────────────────────────────────────────
            $sales = Sparepartsales::create([
                'companyId'                  => $companyId,
                'companyyearId'              => $companyyearId,
                'date'                       => $saleDate->format('Y-m-d'),
                'saleType'                   => $request->saleType,
                'terms'                      => $request->terms,
                'useraccountId'              => $partyAccountId,
                'partyBranchId'              => $branchId,
                'invoiceNo'                  => $request->invoiceNo,
                'branchId'                   => $request->branchId ?? 0,
                'dueDate'                    => $dueDate,
                'narration'                  => $request->narration,
                'otherCharge'                => $request->otherCharge            ?? 0,
                'discount'                   => $request->discount               ?? 0,
                'totalValue'                 => $request->totalValue             ?? 0,
                'freightInsuranceOther'      => $request->freightInsuranceOther  ?? 0,
                'newTaxbleValue'             => $request->newTaxbleValue         ?? 0,
                'gstAmount'                  => $request->gstAmount              ?? 0,
                'cgstAmount'                 => $request->cgstAmount             ?? 0,
                'sgstAmount'                 => $request->sgstAmount             ?? 0,
                'igstAmount'                 => $request->igstAmount             ?? 0,
                'actualGroundTotal'          => $request->actualGroundTotal      ?? 0,
                'groundTotal'                => $request->groundTotal            ?? 0,
                'createdBy'                  => $companyId,
                'createdType'                => 'Super Admin',
            ]);

            // ─────────────────────────────────────────────
            // 4. INSERT ALL ITEM DETAILS
            // ─────────────────────────────────────────────
            foreach ($request->items as $row) {
                $qty            = floatval($row['quantity']);
                $salesPrice  = floatval($row['salesPrice']);    // blade sends "salesPrice"
                $gstPercent     = floatval($row['gstPercent']);
                $netAmount      = floatval($row['netAmount']);

                $otherChargesPercentage = floatval($row['otherChargesPercentage'] ?? 0);
                $otherChargesAmount     = floatval($row['otherChargesAmount']     ?? 0);
                $discountAmount         = floatval($row['discountAmount']         ?? 0);
                $gstAmount              = floatval($row['gstAmount']              ?? 0);
                $finalNetAmount         = floatval($row['netAmount']              ?? 0);

                Sparepartsalesdetails::create([
                    'companyId'              => $companyId,
                    'sparepartsalesId'       => $sales->id,
                    'sparepartitemId'        => $row['sparepartitemId'],
                    'itemType'               => $row['itemType'],
                    'quantity'               => $qty,
                    'salesPrice'             => $salesPrice,
                    'netAmount'              => $netAmount,
                    'gstPercent'             => $gstPercent,
                    'otherChargesPercentage' => $otherChargesPercentage,
                    'otherChargesAmount'     => $otherChargesAmount,
                    'discountAmount'         => $discountAmount,
                    'gstAmount'              => $gstAmount,
                    'finalNetAmount'         => $finalNetAmount,
                ]);
            }

            // ─────────────────────────────────────────────
            // 5. PAYMENT ENTRY + LEDGER UPDATE
            // ─────────────────────────────────────────────
            $useraccountDetails = Useraccount::where('id', $partyAccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms = $request->terms;
            if($terms == 'Credit'){
                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartsalesId' => $sales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $partyAccountId,
                    'unicode' => '-',
                    'managePayment' => 'SPARE PART SALES',
                    'voucherType' => 'SPARE PART SALES',
                    'paymentCollectedByModules' => 'SP.SALE',
                    'paymentType' => 'CREDIT',
                    'amount' => $request->groundTotal,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Verified',
                ]);
                
                $useraccountDetails->updateBalance($request->groundTotal, 'DR');
            }else if($terms == 'Cash'){
                // cash payment entery

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartsalesId' => $sales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $partyAccountId,
                    'unicode' => '-',
                    'managePayment' => 'SPARE PART SALES',
                    'voucherType' => 'SPARE PART SALES',
                    'paymentCollectedByModules' => 'SP.SALE',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'DR');

                $unicode = $this->generateCashReceiptCode($companyId);
                $voucherType = 'CASH RECEIPT';
                $paymentCollectedByModules = 'SCR';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartsalesId' => $sales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $partyAccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'SPARE PART SALES',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Pending',
                ]); 

            }else if($terms == 'Bank'){
                $chequeDate = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartsalesId' => $sales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $partyAccountId,
                    'unicode' => '-',
                    'managePayment' => 'SPARE PART SALES',
                    'voucherType' => 'SPARE PART SALES',
                    'paymentCollectedByModules' => 'SP.SALE',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'DR');

                $voucherType = 'BANK RECEIPT';
                $paymentCollectedByModules = 'SBR';
                $unicode = $this->generateBankReceiptCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartsalesId' => $sales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $partyAccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'SPARE PART SALES',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,
                    'mode' => $request->mode,
                    'chequeNo' => $request->chequeNo,
                    'chequeDate' => $chequeDate,
                    'chequeClearDate' => $chequeClearDate,
                    'narration' => $request->bankNarration,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Pending',
                ]); 
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare Part sales saved successfully!',
                'id'      => $sales->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $ve->errors(),
            ], 422);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function view($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // ── Main sales record ──
        $sales = DB::table('sparepartsales as sps')
            ->leftJoin('useraccount as ua', 'sps.useraccountId', '=', 'ua.id')
            ->select([
                'sps.id',
                'ua.accountName',
                'ua.mobileNo',
                'sps.terms',
                'sps.invoiceNo',
                'sps.narration',
                'sps.otherCharge',
                'sps.discount',
                'sps.totalValue',
                'sps.freightInsuranceOther',
                'sps.newTaxbleValue',
                'sps.gstAmount',
                'sps.cgstAmount',
                'sps.sgstAmount',
                'sps.igstAmount',
                'sps.actualGroundTotal',
                'sps.groundTotal',
                DB::raw("DATE_FORMAT(sps.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(sps.dueDate, '%d-%m-%Y') as dueDate"),
            ])
            ->where('sps.id', $id)
            ->where('sps.companyId', $companyId)
            ->where('sps.delete', 0)
            ->first();

        if (!$sales) {
            return response()->json(['error' => 'Sales record not found'], 404);
        }

        // ── Item-wise details ──
        $items = DB::table('sparepartsalesdetails as spsd')
            ->leftJoin('sparepartitem as spi', 'spsd.sparepartitemId', '=', 'spi.id')
            ->select([
                'spsd.id',
                'spi.itemName',
                'spi.codeNo',
                'spi.HSNCode',
                'spi.unit',
                'spsd.itemType',
                'spsd.quantity',
                'spsd.salesPrice',
                'spsd.gstPercent',
                'spsd.otherChargesPercentage',
                'spsd.otherChargesAmount',
                'spsd.discountAmount',
                'spsd.gstAmount',
                'spsd.netAmount',
                'spsd.finalNetAmount',
            ])
            ->where('spsd.sparepartsalesId', $id)
            ->where('spsd.companyId', $companyId)
            ->where('spsd.delete', 0)
            ->get();

        return response()->json([
            'success' => true,
            'sales'   => $sales,
            'items'   => $items,
        ]);
    }

    public function print($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        // ── Sales main record ──
        $sales = DB::table('sparepartsales')
            ->where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$sales) {
            abort(404, "Record not found");
        }

        // ── Items ──
        $items = DB::table('sparepartsalesdetails as spsd')
            ->leftJoin('sparepartitem as spi', 'spsd.sparepartitemId', '=', 'spi.id')
            ->select([
                'spsd.*',
                'spi.itemName',
                'spi.codeNo',
                'spi.HSNCode',
                'spi.unit',
            ])
            ->where('spsd.sparepartsalesId', $id)
            ->where('spsd.companyId', $companyId)
            ->where('spsd.delete', 0)
            ->get();

        // ── Company ──
        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
            ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select('usercompany.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        // ── Buyer ──
        $useraccount = Useraccount::leftJoin("state", 'state.id', '=', 'useraccount.stateId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin("city as district", 'district.id', '=', 'useraccount.districtId')
            ->leftJoin("city as taluka", 'taluka.id', '=', 'useraccount.talukaId')
            ->where('useraccount.companyId', $companyId)
            ->where('useraccount.id', $sales->useraccountId)
            ->select(
                'useraccount.*',
                'state.stateName',
                'state.iso2',
                'district.cityName as districtName',
                'taluka.cityName as talukaName',
                'city.cityName'
            )
            ->first();

        // ── Totals / words ──
        $grandTotal = round((float) $sales->groundTotal);
        $totalTax   = (float) $sales->cgstAmount + (float) $sales->sgstAmount + (float) $sales->igstAmount;

        $amountInWords = $this->numberToWordsIndian($grandTotal);
        $taxInWords    = $this->numberToWordsIndian($totalTax);

        return view('pages.spare_part_sales_invoice_print', [
            'sales'         => $sales,
            'items'         => $items,
            'userCompany'   => $userCompany,
            'useraccount'   => $useraccount,
            'amountInWords' => $amountInWords,
            'taxInWords'    => $taxInWords,
        ]);
    }

    public function addPos()
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get()
            ->map(fn($b) => [
                'id'            => $b->id,
                'name'          => $b->branchName . ($b->branchCode ? ' (' . $b->branchCode . ')' : ''),
                'useraccountId' => $b->useraccountId,
            ]);

        $invoiceNo = $this->sparePartInvoiceNoGenerate($companyId);
        
        // Fetch items for the card grid with Brand Name
        $itemsList = DB::table('sparepartitem as spi')
            ->leftJoin('sparepartbrand as spb', 'spi.sparepartbrandId', '=', 'spb.id')
            ->where('spi.companyId', $companyId)
            ->where('spi.delete', 0)
            ->select('spi.id', 'spi.itemName', 'spi.codeNo', 'spi.HSNCode', 'spi.taxSlab', 'spi.barcode', 'spi.salesPrice', 'spi.branchPrice', 'spi.unit', 'spi.openingStock', 'spi.itemImage', 'spb.brandName')
            ->get();

        return view('pages.spare_part_add_pos', compact('countries', 'groupList', 'branchList', 'invoiceNo', 'itemsList'));
    }

}