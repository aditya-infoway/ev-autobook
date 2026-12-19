<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploader;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Company;
use App\Models\Country;
use App\Models\Directsales;
use App\Models\Directsalesdetails;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Payment;
use App\Models\Purchaseorder;
use App\Models\Purchasepriceupdatehistory;
use App\Models\Subdealervariant;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Exception;

class DirectsalesController extends Controller
{

    public function index()
    {
        // loads blade that contains datatable + modals
        return view('pages.direct_sales'); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int)$request->input('draw', 1);
        $start  = max(0, (int)$request->input('start', 0));
        $length = max(1, (int)$request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        /* ----------------------------------------------------
        *  1) TOTAL COUNT — NO GROUP BY — NO JOIN
        * ---------------------------------------------------- */
        $total = DB::table('directsales')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('directsales as ds')
            ->leftJoin('useraccount as ua', 'ds.useraccountId', '=', 'ua.id')
            ->where('ds.companyId', $companyId)
            ->where('ds.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ds.terms', 'like', "%{$search}%")
                ->orWhere('ds.billNo', 'like', "%{$search}%")
                ->orWhere('ds.totalValue', 'like', "%{$search}%")
                ->orWhere('ds.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('ds.cgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.sgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.igstAmount', 'like', "%{$search}%")
                ->orWhere('ds.groundTotal', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $filteredQuery->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('directsales as ds')
            ->leftJoin('useraccount as ua', 'ds.useraccountId', '=', 'ua.id')
            ->leftJoin('directsalesdetails as dsd', function ($join) {
                $join->on('dsd.directsalesId', '=', 'ds.id')
                    ->where('dsd.delete', 0);
            })
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'ds.createdBy')->where('ds.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function ($join) {
                $join->on('br.id', '=', 'ds.createdBy')->whereIn('ds.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'ds.createdBy')->whereNotIn('ds.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'ds.id',
                'ua.accountName',
                'ds.terms',
                'ds.billNo',
                'ds.totalValue',
                'ds.freightInsuranceOther',
                'ds.cgstAmount',
                'ds.sgstAmount',
                'ds.igstAmount',
                'ds.groundTotal',
                'ds.createdType',
                DB::raw('SUM(dsd.quantity) as qtyTotal'),
                DB::raw("DATE_FORMAT(ds.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(ds.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('ds.companyId', $companyId)
            ->where('ds.delete', 0)
            ->groupBy(
                'ds.id','ua.accountName','ds.terms','ds.billNo',
                'ds.freightInsuranceOther','ds.cgstAmount','ds.sgstAmount','ds.igstAmount','ds.groundTotal',
                'ds.createdType','ds.date','ds.invoiceDate','ds.totalValue','com.companyName','br.branchName','emp.name'
            );

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ds.terms', 'like', "%{$search}%")
                ->orWhere('ds.billNo', 'like', "%{$search}%")
                ->orWhere('ds.totalValue', 'like', "%{$search}%")
                ->orWhere('ds.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('ds.cgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.sgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.igstAmount', 'like', "%{$search}%")
                ->orWhere('ds.groundTotal', 'like', "%{$search}%");
            });
        }

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'ds.id', 
            1=>'ua.accountName',
            2=>'ds.terms', 
            3=>'ds.billNo', 
            4=>'ds.groundTotal', 
            5=>'ds.groundTotal', 
            6=>'qtyTotal',
            7=>'freightInsuranceOther',
            8=>'cgstAmount',
            9=>'sgstAmount',
            10=>'igstAmount',
            11=>'totalValue',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'ds.id';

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
                'terms' => $r->terms,
                'billNo' => $r->billNo,
                'groundTotal' => $r->groundTotal,
                'qtyTotal' => $r->qtyTotal,
                'totalValue' => $r->totalValue,
                'freightInsuranceOther' => $r->freightInsuranceOther,
                'cgstAmount' => $r->cgstAmount,
                'sgstAmount' => $r->sgstAmount,
                'igstAmount' => $r->igstAmount,
                'date' => $r->date,
                'invoiceDate' => $r->invoiceDate,
                'createdType' => $r->createdType,
                'createdByName' => $r->createdByName,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function add()
    {
        $companyId = Session::get('companyId');

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $branchs = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $purchasedetailsList = PurchaseDetail::leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->leftJoin('models', 'vehicleitem.modelsId', '=', 'models.id')
            ->leftJoin('variant', 'vehicleitem.variantId', '=', 'variant.id')
            ->leftJoin('colour', 'vehicleitem.colourId', '=', 'colour.id')
            ->where('purchasedetails.companyId', $companyId)
            ->where('purchasedetails.branchId', 0)
            ->where('purchasedetails.delete', 0)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.stockActive', 1)
            ->where('purchasedetails.isBooked', 0)
            ->get([
                'purchasedetails.id', 
                'purchasedetails.chassisNo', 
                'purchasedetails.batteryNo',
                'purchasedetails.keyNo', 
                'purchasedetails.motorNo',
                'purchasedetails.chargerNo',
                'purchasedetails.inWardDate',
                'vehicleitem.itemName',
                'vehicleitem.codeNo',
                'vehicleitem.HSNCode',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'variant.exShowroomPrice',
                'variant.exShowroomPriceTax',
                'variant.subsidy',
            ]);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $billNo = $this->vehicleDirectSalesBillNoGenerate($companyId);

        // pass everything to view
        return view('pages.direct_sales_entry', compact('countries', 'branchs', 'groupList', 'purchasedetailsList', 'billNo','usercompany'));
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');

        $purchase = Purchase::where('id', $id)
            ->where('companyId', $companyId)
            ->first();

        $payment = Payment::where('purchaseId', $id)
            ->where('companyId', $companyId)
            ->orderBy('id', 'desc')
            ->first();

        $purchaseDetail = PurchaseDetail::with('vehicleitem.variant')
            ->where('purchaseId', $id)
            ->get();

        $branchs = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        // pass everything to view
        return view('pages.vehicle_purchase_edit', compact('purchase','payment','purchaseDetail','branchs','groupList','usercompany'));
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

            // -------------------------
            // 1. VALIDATION
            // -------------------------
            $request->validate([
                'terms'           => 'required',
                'useraccountId'   => 'required|integer',
                'items'           => 'required|array|min:1',
                'items.*.purchasedetailsId'      => 'required',
                'items.*.quantity'    => 'required|numeric',
                'items.*.exShowroomPrice' => 'required|numeric',
                'items.*.gstPercent'  => 'required|numeric',
            ]);

            $dueDate       = $request->dueDate ? Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d') : null;
            $invoiceDate   = $request->date ? Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d') : null;

            // -------------------------
            // 2. INSERT MAIN PURCHASE
            // -------------------------
            $directsales = Directsales::create([
                'companyId'       => $companyId,
                'companyyearId'   => $companyyearId,
                'date'            => date('Y-m-d'),
                'invoiceDate'     => $invoiceDate,
                'terms'           => $request->terms,
                'useraccountId'   => $request->useraccountId,
                'billNo'          => $request->billNo,
                'dueDate'         => $dueDate,
                'narration'       => $request->narration,
                'freightCharge'   => $request->freightCharge ?? 0,
                'insurance'       => $request->insurance ?? 0,
                'otherCharge'     => $request->otherCharge ?? 0,
                'totalValue'     => $request->totalValue,
                'freightInsuranceOther'     => $request->freightInsuranceOther,
                'newTaxbleValue'     => $request->newTaxbleValue,
                'gstAmount'     => $request->gstAmount,
                'cgstAmount'     => $request->cgstAmount,
                'sgstAmount'     => $request->sgstAmount,
                'igstAmount'     => $request->igstAmount,
                'totalSubsidy'     => $request->totalSubsidy,
                'actualGroundTotal'     => $request->actualGroundTotal,
                'groundTotal'     => $request->groundTotal,

                'createdBy' => $companyId,
                'createdType' => 'Super Admin',
            ]);

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            foreach ($request->items as $row) {
                Directsalesdetails::create([
                    'directsalesId' => $directsales->id,
                    'companyId' => $companyId,
                    'purchasedetailsId' => $row['purchasedetailsId'],
                    'exShowroomPrice' => $row['exShowroomPrice'],
                    'gstPercent' => $row['gstPercent'],
                    'quantity' => 1,
                    'otherChargesPercentage' => $row['otherChargesPercentage'],
                    'otherChargesAmount' => $row['otherChargesAmount'],
                    'gstAmount' => $row['gstAmount'],
                    'netAmount' => $row['netAmount'],

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                ]);

                PurchaseDetail::where('id', $row['purchasedetailsId'])
                    ->where('companyId', $companyId)
                    ->update([
                        'isBooked' => 1
                    ]);
            }

            $useraccountDetails = Useraccount::where('id', $request->useraccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms = $request->terms;
            if($terms == 'Credit'){
                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => 'DIRECT SALES',
                    'paymentCollectedByModules' => 'DIRECT SALE',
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
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => 'DIRECT SALES',
                    'paymentCollectedByModules' => 'DIRECT SALE',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'DR');

                $unicode = $this->generateCashReceiptCode($companyId);
                $voucherType = 'CASH RECEIPT';
                $paymentCollectedByModules = 'DSCR';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'DIRECT SALES',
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
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => 'DIRECT SALES',
                    'paymentCollectedByModules' => 'DIRECT SALE',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'DR');

                $voucherType = 'BANK RECEIPT';
                $paymentCollectedByModules = 'DSBR';
                $unicode = $this->generateBankReceiptCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'DIRECT SALES',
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
                'message' => 'Direct sales saved successfully!',
                'id'      => $directsales->id
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId = Session::get('companyId');

            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            try {
                $purchaseCgst = $this->getRequiredAccount($companyId, 'purchase cgst', 8);
                $purchaseSgst = $this->getRequiredAccount($companyId, 'purchase sgst', 8);
                $purchaseIgst = $this->getRequiredAccount($companyId, 'purchase igst', 8);

                $cgst = $this->getRequiredAccount($companyId, 'cgst', 8);
                $sgst = $this->getRequiredAccount($companyId, 'sgst', 8);
                $igst = $this->getRequiredAccount($companyId, 'igst', 8);

                $purchaseLedger = $this->getRequiredAccount($companyId, 'purchase ledger', 24);
                $freightChargeLedger = $this->getRequiredAccount($companyId, 'freight charge', 38);
                $otherChargeLedger = $this->getRequiredAccount($companyId, 'other charge', 38);
                $roundOffExpensesLedger = $this->getRequiredAccount($companyId, 'round off expenses', 38);
                $purchaseInsuranceChargeLedger = $this->getRequiredAccount($companyId, 'purchase insurance', 39);

            } catch (\Exception $e) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage()
                ], 422);
            }

            // ────────────────────────────────────────────────
            // 1. VALIDATION
            // ────────────────────────────────────────────────
            $validated = $request->validate([
                'purchaseId'          => 'required|integer',

                'freightCharge'       => 'nullable|numeric|min:0',
                'insurance'           => 'nullable|numeric|min:0',
                'otherCharge'         => 'nullable|numeric|min:0',

                'totalValue'          => 'required|numeric|min:0',
                'freightInsuranceOther' => 'required|numeric|min:0',
                'newTaxbleValue'      => 'required|numeric|min:0',
                'gstAmount'           => 'required|numeric|min:0',
                'cgstAmount'          => 'required|numeric|min:0',
                'sgstAmount'          => 'required|numeric|min:0',
                'igstAmount'          => 'required|numeric|min:0',
                'actualGroundTotal'   => 'required|numeric|min:0',
                'groundTotal'         => 'required|numeric|min:0',

                'items'               => 'required|array|min:1',
                'items.*.vehicleitemId'   => 'required|integer',
                'items.*.chassisNo'       => 'required|string|max:100',
                'items.*.batteryNo'        => 'required|string|max:100',
                'items.*.motorNo'        => 'required|string|max:100',
                'items.*.quantity'        => 'required|numeric|min:1',
                'items.*.purchesePrice'   => 'required|numeric|min:0',
                'items.*.gstPercent'      => 'required|numeric|min:0|max:100',

                // Optional fields coming from JS calculation
                'items.*.otherChargesPercentage' => 'nullable|numeric',
                'items.*.otherChargesAmount'     => 'nullable|numeric',
                'items.*.gstAmount'              => 'nullable|numeric',
                'items.*.netAmount'              => 'nullable|numeric',

                // If you send purchasedetailsId for existing items
                'items.*.purchasedetailsId'      => 'nullable|integer',
            ]);

            // ────────────────────────────────────────────────
            // 2. Find existing Purchase
            // ────────────────────────────────────────────────
            $purchase = Purchase::where('id', $request->purchaseId)
                ->where('companyId', $companyId)
                ->firstOrFail();

            // ────────────────────────────────────────────────
            // PAYMENT + BALANCE UPDATE (FINAL)
            // ────────────────────────────────────────────────

            $oldGroundTotal = (float) $purchase->groundTotal;
            $newGroundTotal = (float) $request->groundTotal;
            $difference     = $newGroundTotal - $oldGroundTotal;

            // 🔹 Supplier Account
            $supplier = Useraccount::where('id', $purchase->useraccountId)
                ->where('companyId', $companyId)
                ->firstOrFail();

            // 🔹 Update ALL Payment Amounts
            Payment::where('purchaseId', $purchase->id)
                ->where('managePayment', 'PURCHASE')
                ->update([
                    'amount' => $newGroundTotal
                ]);

            // 🔹 SUPPLIER BALANCE (ONLY CREDIT TERMS)
            if ($purchase->terms === 'Credit' && $difference != 0) {

                $supplier->updateBalance(
                    abs($difference),
                    $difference > 0 ? 'CR' : 'DR'
                );
            }

            // 🔹 CASH / BANK BALANCE
            if (in_array($purchase->terms, ['Cash', 'Bank']) && $difference != 0) {

                $paymentRecord = Payment::where('purchaseId', $purchase->id)
                    ->where('managePayment', 'PURCHASE')
                    ->whereIn('paymentType', ['CASH', 'BANK'])
                    ->whereNotNull('accountId')
                    ->latest()
                    ->first();

                if (!$paymentRecord) {
                    throw new \Exception("Payment record not found for Cash/Bank");
                }

                $account = Useraccount::findOrFail($paymentRecord->accountId);

                // 🔹 Balance check (only when increasing payment)
                if ($difference > 0 && floatval($account->currentBalance) < $difference) {
                    throw new \Exception(
                        "Insufficient balance! Need ₹{$difference}, Available ₹{$account->currentBalance}"
                    );
                }

                // 🔹 Update balance
                if($paymentRecord->verifyStatus == 'Verified'){
                    $account->updateBalance(
                        abs($difference),
                        $difference > 0 ? 'CR' : 'DR'
                    );

                    $supplier->updateBalance(
                        abs($difference),
                        $difference > 0 ? 'CR' : 'DR'
                    );
                }else{
                    $supplier->updateBalance(
                        abs($difference),
                        $difference > 0 ? 'CR' : 'DR'
                    );
                }
            }

            $purchaseDate  = Carbon::createFromFormat('d-m-Y', $request->purchaseDate)->format('Y-m-d');

            // ────────────────────────────────────────────────
            // 3. Update main Purchase record
            // ────────────────────────────────────────────────
            $purchase->update([

                'purchaseDate'        => $purchaseDate,
                'billStatus'          => $request->billStatus,
                'freightCharge'       => $request->freightCharge ?? 0,
                'insurance'           => $request->insurance ?? 0,
                'otherCharge'         => $request->otherCharge ?? 0,

                'totalValue'          => $request->totalValue,
                'freightInsuranceOther' => $request->freightInsuranceOther,
                'newTaxbleValue'      => $request->newTaxbleValue,
                'gstAmount'           => $request->gstAmount,
                'cgstAmount'          => $request->cgstAmount,
                'sgstAmount'          => $request->sgstAmount,
                'igstAmount'          => $request->igstAmount,
                'totalSubsidy'        => $request->totalSubsidy,
                'actualGroundTotal'   => $request->actualGroundTotal,
                'groundTotal'         => $request->groundTotal,

            ]);

            // ────────────────────────────────────────────────
            // 4. Handle Purchase Details (sync-like behavior)
            // ────────────────────────────────────────────────
            $incomingDetailIds = collect($request->items)
                ->pluck('purchasedetailsId')
                ->filter()
                ->map(fn($id) => (int)$id)
                ->toArray();

            // Delete items that are no longer present
            PurchaseDetail::where('purchaseId', $purchase->id)
                ->whereNotIn('id', $incomingDetailIds)
                ->delete();

            // Process each incoming item
            foreach ($request->items as $item) {
                $detailData = [
                    'companyId'             => $companyId,
                    'purchaseId'            => $purchase->id,
                    'vehicleitemId'         => $item['vehicleitemId'],
                    'chassisNo'             => $item['chassisNo'],
                    'batteryNo'             => $item['batteryNo'],
                    'motorNo'             => $item['motorNo'],
                    'quantity'              => $item['quantity'],
                    'purchesePrice'         => $item['purchesePrice'],
                    'gstPercent'            => $item['gstPercent'],

                    'otherChargesPercentage' => $item['otherChargesPercentage'] ?? 0,
                    'otherChargesAmount'     => $item['otherChargesAmount'] ?? 0,
                    'gstAmount'              => $item['gstAmount'] ?? 0,
                    'netAmount'              => $item['netAmount'] ?? 0,

                    'createdBy' => $companyId,
                    'createdType' => 'Super Admin',
                ];

                if (!empty($item['purchasedetailsId'])) {
                    // Update existing detail
                    $detail = PurchaseDetail::where('id', $item['purchasedetailsId'])
                        ->where('purchaseId', $purchase->id)
                        ->first();

                    if ($detail) {
                        $detail->update($detailData);
                    }
                    if ($item['oldPurchesePrice'] !== $item['purchesePrice']) {
                        $vehicleitemData = DB::table('vehicleitem as vi')
                        ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
                        ->where('vi.id', $item['vehicleitemId'])
                        ->select([
                            'v.id',
                            'v.purchasePrice'
                        ])
                        ->first();

                        if($vehicleitemData->purchasePrice != $item['purchesePrice']){
                            Purchasepriceupdatehistory::create([
                                'companyId' => $companyId,
                                'purchaseId' => $purchase->id,
                                'variantId' => $vehicleitemData->id,
                                'vehicleitemId' => $item['vehicleitemId'],
                                'oldPurchasePrice' => $vehicleitemData->purchasePrice,
                                'newPurchasePrice' => $item['purchesePrice'],
                                'createdBy' => $companyId,
                                'createdType' => 'Super Admin',
                            ]);

                            DB::table('variant')
                                ->where('id', $vehicleitemData->id)
                                ->update([
                                    'purchasePrice' => $item['purchesePrice']
                                ]);
                        }
                    }
                } else {
                    // Create new detail
                    PurchaseDetail::create($detailData);
                }
            }

            // update purchase gst Ledger 
            $this->updatePurchaseGSTLedger(
                $companyId,
                $purchase->id,
                0,
                $request->cgstAmount,
                $request->sgstAmount,
                $request->igstAmount,
                $companyId,
                'Super Admin'
            );

            // purchase ledger
            $this->updatePurchaseLedger(
                $companyId,
                $purchase->id,
                0,
                $request->totalValue,
                $companyId,
                'Super Admin'
            );

            $freight   = (float) ($request->freightCharge ?? 0);
            $insurance = (float) ($request->insurance ?? 0);
            $other     = (float) ($request->otherCharge ?? 0);

            $this->updatePurchaseFreightInsuranceOtherLedger(
                $companyId,
                $purchase->id,
                0,
                $freight,
                $insurance,
                $other,
                $companyId,
                'Super Admin'
            );

            $this->updatePurchaseRoundOffLedger(
                $companyId,
                $purchase->id,
                0,
                $request->roundAmount,
                $companyId,
                'Super Admin'
            );

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Purchase bill updated successfully!',
                'id'      => $purchase->id
            ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update purchase bill',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function purchaseItemView($encryptedId){

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $purchase = Purchase::where('id', $id)
            ->where('companyId', $companyId)
            ->first();

        $details = PurchaseDetail::with(['vehicleitem.colour'])
        ->where('purchaseId', $id)
        ->where('companyId', $companyId)
        ->where('delete', 0)
        ->get()
        ->map(function($d) {
            return [
                'id' => $d->id,
                'itemName' => $d->vehicleitem->itemName ?? '',
                'HSNCode' => $d->vehicleitem->HSNCode ?? '',
                'modelName' => $d->vehicleitem->ModelItem->modelName ?? $d->modelName ?? '',
                'variantName' => $d->vehicleitem->variant->variantName ?? $d->variantName ?? '',
                'colourName' => $d->vehicleitem->colour->colourName ?? $d->colourName ?? '',
                'chassisNo' => $d->chassisNo,
                'batteryNo' => $d->batteryNo,
                'keyNo' => $d->keyNo,
                'motorNo' => $d->motorNo,
                'chargerNo' => $d->chargerNo,
                'quantity' => $d->quantity,
                'gstPercent' => $d->gstPercent,
                'purchesePrice' => $d->purchesePrice,
                'netAmount' => $d->netAmount,
                'inWardStatus' => $d->inWardStatus,
                'grnVerify' => $d->grnVerify,
            ];
        });

        $prefix = DB::table('company')->where('id', $companyId)->value('vehicleSrPrefix') ?? '';

        $existingCount = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('inWardStatus', 1)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 5, '0', STR_PAD_LEFT);

        $vehicleSrNo = sprintf('%s/%s', $prefix, $seqPadded);

        return view('pages.vehicle_purchase_item', compact('usercompany','details', 'purchase', 'vehicleSrNo'));
    }

    public function purchaseDetailsUpdate(Request $request, $id)
    {
        $detail = PurchaseDetail::findOrFail($id);
        $purchase = Purchase::findOrFail($detail->purchaseId);
        $companyId = $purchase->companyId;

        $usercompany = UserCompany::where('companyId', $companyId)->first();
        $grnApprovalRequired = ($usercompany->grnApprovalSetting ?? 'No') === 'Yes';

        // Transport validation
        if (
            empty(trim($purchase->transportName ?? '')) ||
            empty(trim($purchase->vehicalNo ?? ''))
        ) {
            return response()->json([
                'message' => 'First transport details save'
            ], 422);
        }

        // Match validation
        if (strcasecmp(trim($request->chassisNo), trim($detail->chassisNo)) !== 0) {
            return response()->json([
                'errors' => ['chassisNo' => ['Chassis No does not match']]
            ], 422);
        }

        // =========================
        // IMAGE FIELDS LIST
        // =========================
        $imageFields = [
            'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
            'leftImage','rightImage','topImage','bottomImage',
            'metinImage','guardsImage','mirrorImage','warrantyBookImage',
            'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'
        ];

        $fileRules = [];
        foreach ($imageFields as $field) {
            $fileRules[$field] = 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120';
        }

        $request->validate($fileRules, [
            '*.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            '*.max'   => 'File size must not exceed 5MB',
        ]);

        $parseDate = function($date) {
            return $date ? \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d') : null;
        };

        $uploadImage = function($file, $oldFile = null) {
            if (!$file) return $oldFile;

            // purani file delete
            if ($oldFile) {
                ImageUploader::delete('upload/vehicle_purchase/' . $oldFile);
            }

            // resize karke save (full path return karta hai, hume sirf filename chahiye)
            $fullPath = ImageUploader::store($file, 'upload/vehicle_purchase', 'grn');

            return basename($fullPath);
        };

        // field ko "locked" tabhi maano jab uska status verify ho AND record
        // kabhi fully Approved (grnVerify == 3) reh chuka ho
        $isFieldLocked = function($statusCol) use ($detail) {
            return $detail->$statusCol === 'verify' && (int) $detail->grnVerify === 3;
        };

        // ────────────────────────────────────────────
        // 1) Identity fields (text values, image optional)
        // ────────────────────────────────────────────
        $identityFieldMap = [
            'chassisNo' => 'chassisNoStatus',
            'batteryNo' => 'batteryNoStatus',
            'motorNo'   => 'motorNoStatus',
            'chargerNo' => 'chargerNoStatus',
            'keyNo'     => 'keyNoStatus',
        ];

        // ────────────────────────────────────────────
        // 2) Vehicle images (leftImage, rightImage, topImage, bottomImage) — image ONLY, no text value
        // ────────────────────────────────────────────
        $vehicleImageFieldMap = [
            'leftImage'   => 'leftImageStatus',
            'rightImage'  => 'rightImageStatus',
            'topImage'    => 'topImageStatus',
            'bottomImage' => 'bottomImageStatus',
        ];

        // ────────────────────────────────────────────
        // 3) Accessories Yes/No + verify checkbox
        // ────────────────────────────────────────────
        $accVerifyMap = [
            'metin'          => 'verifyMetin',
            'guards'         => 'verifyGuards',
            'mirror'         => 'verifyMirror',
            'warrantyBook'   => 'verifyWarrantyBook',
            'toolKit'        => 'verifyToolKit',
            'lediseFootRest' => 'verifyLediseFootRest',
            'odoMeter'       => 'verifyOdoMeter',
            'manual'         => 'verifyManual',
        ];

        // Common (non-per-field) data
        $data = [
            'vehicleSrNo'   => $request->vehicleSrNo,
            'batchNumber'   => $request->batchNumber,
            'description'   => $request->description,
            'grnRecordDate' => $parseDate($request->grnRecordDate),
            'mfgBatchDate'  => $parseDate($request->mfgBatchDate),
            'inWardDate'    => now()->toDateString(),
            'inWardTime'    => now()->format('H:i:s'),
        ];

        // Identity fields — sirf unlocked wale update, status reset "verify" taaki approver dekhe
        foreach ($identityFieldMap as $field => $statusCol) {
            if ($isFieldLocked($statusCol)) continue;
            $data[$field] = $request->input($field, $detail->$field);
            $data[$statusCol] = 'verify';
        }

        // Vehicle images — sirf unlocked wale update, naya file aaye to save karo
        foreach ($vehicleImageFieldMap as $field => $statusCol) {
            if ($isFieldLocked($statusCol)) continue;
            if ($request->hasFile($field)) {
                $data[$field] = $uploadImage($request->file($field), $detail->$field);
            }
            $data[$statusCol] = 'verify';
        }

        // Accessories Yes/No value — sirf unlocked wale update
        foreach ($accVerifyMap as $key => $verifyCol) {
            $wasApprovedLocked = $detail->$verifyCol == 1 && (int) $detail->grnVerify === 3;
            if ($wasApprovedLocked) continue;
            $data[$key] = $request->input($key, $detail->$key);
        }

        // Baaki images (chassis/battery/motor/charger/key + accessories) — naya file aaye to save
        $otherImageFields = [
            'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
            'metinImage','guardsImage','mirrorImage','warrantyBookImage',
            'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'
        ];
        foreach ($otherImageFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $uploadImage($request->file($field), $detail->$field);
            }
        }

        if ($grnApprovalRequired) {
            $data['grnVerify']    = 1; // Requested — GRN approval pending
            $data['inWardStatus'] = 0;
        } else {
            // GRN approval off -> seedha auto-approve, sab kuch verify
            $data['grnVerify']    = 3;
            $data['inWardStatus'] = 1;
            foreach ($identityFieldMap as $field => $statusCol) { $data[$statusCol] = 'verify'; }
            foreach ($vehicleImageFieldMap as $field => $statusCol) { $data[$statusCol] = 'verify'; }
            foreach ($accVerifyMap as $key => $verifyCol) { $data[$verifyCol] = 1; }
        }

        $detail->update($data);

        return response()->json([
            'success' => $grnApprovalRequired
                ? 'Details submitted for GRN approval'
                : 'Purchase details updated successfully'
        ]);
    }

    public function purchaseDetailsView($id)
    {
        $data = PurchaseDetail::with([
            'vehicleitem.ModelItem',
            'vehicleitem.variant',
            'vehicleitem.colour'
        ])->findOrFail($id);

        $fileUrl = function ($filename) {
            return $filename ? asset('upload/vehicle_purchase/'.$filename) : null;
        };

        $subDealerVariant = Subdealervariant::where('variantId', $data->vehicleitem->variantId ?? null)
            ->first();

        return response()->json([
            // VEHICLE DETAILS
            'itemName'    => $data->vehicleitem->itemName ?? '',
            'codeNo'      => $data->vehicleitem->codeNo ?? '',
            'modelName'   => $data->vehicleitem->ModelItem->modelName ?? '',
            'variantName' => $data->vehicleitem->variant->variantName ?? '',
            'dealerPrice' => $data->vehicleitem->variant->dealerPrice ?? '0',
            'dealerPriceTax' => $data->vehicleitem->variant->dealerPriceTax ?? '0',
            'colourName'  => $data->vehicleitem->colour->colourName ?? '',

            'vehicleSrNo'     => $data->vehicleSrNo,
            'mfgBatchDate'         => $data->mfgBatchDate,
            'chassisNo'       => $data->chassisNo,
            'batteryNo'       => $data->batteryNo,
            'motorNo'         => $data->motorNo,
            'chargerNo'       => $data->chargerNo,
            'keyNo'           => $data->keyNo,
            'batchNumber'       => $data->batchNumber,
            'grnRecordDate'   => $data->grnRecordDate,
            'metin'   => $data->metin,
            'guards'   => $data->guards,
            'mirror'   => $data->mirror,
            'warrantyBook'   => $data->warrantyBook,
            'toolKit'   => $data->toolKit,
            'lediseFootRest'   => $data->lediseFootRest,
            'odoMeter'   => $data->odoMeter,
            'manual'   => $data->manual,
            'description'   => $data->description,

            // ===== GRN status flags (frontend readonly-locking ke liye) =====
            'grnVerify'         => $data->grnVerify,
            'chassisNoStatus'   => $data->chassisNoStatus,
            'batteryNoStatus'   => $data->batteryNoStatus,
            'motorNoStatus'     => $data->motorNoStatus,
            'chargerNoStatus'   => $data->chargerNoStatus,
            'keyNoStatus'       => $data->keyNoStatus,
            'leftImageStatus'   => $data->leftImageStatus,
            'rightImageStatus'  => $data->rightImageStatus,
            'topImageStatus'    => $data->topImageStatus,
            'bottomImageStatus' => $data->bottomImageStatus,

            // ===== VEHICLE DETAIL FILES =====
            'chassisImage'  => $fileUrl($data->chassisImage),
            'batteryImage'  => $fileUrl($data->batteryImage),
            'motorImage'    => $fileUrl($data->motorImage),
            'chargerImage'  => $fileUrl($data->chargerImage),
            'keyImage'      => $fileUrl($data->keyImage),

            // ===== ACCESSORIES =====
            'metinImage'          => $fileUrl($data->metinImage),
            'guardsImage'         => $fileUrl($data->guardsImage),
            'mirrorImage'         => $fileUrl($data->mirrorImage),
            'warrantyBookImage'   => $fileUrl($data->warrantyBookImage),
            'toolKitImage'        => $fileUrl($data->toolKitImage),
            'lediseFootRestImage' => $fileUrl($data->lediseFootRestImage),
            'odoMeterImage'       => $fileUrl($data->odoMeterImage),
            'manualImage'         => $fileUrl($data->manualImage),

            // ===== VEHICLE IMAGES =====
            'leftImage'    => $fileUrl($data->leftImage),
            'rightImage'   => $fileUrl($data->rightImage),
            'topImage'     => $fileUrl($data->topImage),
            'bottomImage'  => $fileUrl($data->bottomImage),

            'subDealerVariant' => $subDealerVariant
        ]);
    }

    public function updateTransportDetails(Request $request)
    {
        $request->validate([
            'purchaseId' => 'required|integer',
            'transportName' => 'nullable|string|max:255',
            'mobileNo'   => 'nullable|string|max:20',
        ]);

        $companyId = Session::get('companyId');

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $purchase = Purchase::where('id', $request->purchaseId)
                    ->where('companyId', $companyId)
                    ->first();

        if (!$purchase) {
            return response()->json(['error' => 'Purchase not found'], 404);
        }

        // -----------------------------------------
        // SAFE DATE PARSER (NULL by default)
        // -----------------------------------------
        $parseDate = function ($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $purchase->transportName = $request->transportName;
        $purchase->mobileNo   = $request->mobileNo;
        $purchase->vehicalNo  = $request->vehicalNo;

        // -----------------------------------------
        // GRN fields → ONLY when Per Invoice
        // -----------------------------------------
        if ($usercompany->grnStatus === 'Per Invoice') {
            $purchase->mfgBatchDate       = $parseDate($request->mfgBatchDate);
            $purchase->batchNumber     = $request->batchNumber ?: null;
            $purchase->grnRecordDate = $parseDate($request->grnRecordDate);
        } else {
            // force NULL when condition false
            $purchase->mfgBatchDate       = null;
            $purchase->batchNumber     = null;
            $purchase->grnRecordDate = null;
        }

        $purchase->save();

        return response()->json(['success' => 'Transport details updated successfully']);
    }

}
