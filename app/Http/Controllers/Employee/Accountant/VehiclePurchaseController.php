<?php

namespace App\Http\Controllers\Employee\Accountant;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Company;
use App\Models\Country;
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

class VehiclePurchaseController extends Controller
{

    public function index()
    {
        // loads blade that contains datatable + modals
        return view('employee.accountant.vehicle_purchase'); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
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
        $total = DB::table('purchase')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('purchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->where('p.companyId', $companyId)
            ->where('p.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('p.type', 'like', "%{$search}%")
                ->orWhere('p.terms', 'like', "%{$search}%")
                ->orWhere('p.billNo', 'like', "%{$search}%")
                ->orWhere('p.purchaseBillNo', 'like', "%{$search}%")
                ->orWhere('p.transportName', 'like', "%{$search}%")
                ->orWhere('p.mobileNo', 'like', "%{$search}%")
                ->orWhere('p.vehicalNo', 'like', "%{$search}%")
                ->orWhere('p.totalValue', 'like', "%{$search}%")
                ->orWhere('p.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('p.cgstAmount', 'like', "%{$search}%")
                ->orWhere('p.sgstAmount', 'like', "%{$search}%")
                ->orWhere('p.igstAmount', 'like', "%{$search}%")
                ->orWhere('p.groundTotal', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $filteredQuery->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('purchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('branch as b', 'p.branchId', '=', 'b.id')
            ->leftJoin('purchaseorder as po', 'p.purchaseorderId', '=', 'po.id')
            ->leftJoin('purchasedetails as pd', function ($join) {
                $join->on('pd.purchaseId', '=', 'p.id')
                    ->where('pd.delete', 0);
            })
            ->select([
                'p.id',
                'ua.accountName',
                'po.orderNo',
                'p.type',
                'p.terms',
                'p.billNo',
                'p.purchaseBillNo',
                'p.billStatus',
                'p.totalValue',
                'p.freightInsuranceOther',
                'p.cgstAmount',
                'p.sgstAmount',
                'p.igstAmount',
                'p.transportName',
                'p.mobileNo',
                'p.vehicalNo',
                'p.groundTotal',
                'p.purchaseBillDocument',
                'p.gstPortalSubmission',
                'p.gstPortalSubmissionChanged',
                DB::raw('SUM(pd.quantity) as qtyTotal'),
                DB::raw("
                    CASE 
                        WHEN SUM(CASE WHEN pd.grnVerify = 3 THEN 0 ELSE 1 END) > 0 
                            THEN 'Pending'
                        ELSE 'Success'
                    END as inWardStatusText
                "),
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("IFNULL(b.branchName, " . DB::getPdo()->quote($companyName) . ") as branchName"),
            ])
            ->where('p.companyId', $companyId)
            ->where('p.delete', 0)
            ->groupBy(
                'p.id','ua.accountName','po.orderNo','p.type','p.terms','p.billNo','p.purchaseBillNo', 'billStatus',
                'p.freightInsuranceOther','p.cgstAmount','p.sgstAmount','p.igstAmount','p.groundTotal',
                'p.purchaseBillDocument','p.gstPortalSubmission','p.gstPortalSubmissionChanged','p.date',
                'p.transportName','p.mobileNo','p.vehicalNo','p.totalValue','b.branchName'
            );

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('po.orderNo', 'like', "%{$search}%")
                ->orWhere('p.type', 'like', "%{$search}%")
                ->orWhere('p.terms', 'like', "%{$search}%")
                ->orWhere('p.billNo', 'like', "%{$search}%")
                ->orWhere('p.purchaseBillNo', 'like', "%{$search}%")
                ->orWhere('p.transportName', 'like', "%{$search}%")
                ->orWhere('p.mobileNo', 'like', "%{$search}%")
                ->orWhere('p.vehicalNo', 'like', "%{$search}%")
                ->orWhere('p.totalValue', 'like', "%{$search}%")
                ->orWhere('p.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('p.cgstAmount', 'like', "%{$search}%")
                ->orWhere('p.sgstAmount', 'like', "%{$search}%")
                ->orWhere('p.igstAmount', 'like', "%{$search}%")
                ->orWhere('p.groundTotal', 'like', "%{$search}%");
            });
        }

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'p.id', 
            1=>'ua.accountName',
            2=>'p.terms', 
            3=>'p.billNo', 
            4=>'p.purchaseBillNo', 
            5=>'p.groundTotal', 
            6=>'p.groundTotal', 
            7=>'qtyTotal',
            8=>'freightInsuranceOther',
            9=>'cgstAmount',
            10=>'sgstAmount',
            11=>'igstAmount',
            12=>'transportName',
            13=>'mobileNo',
            14=>'vehicalNo',
            15=>'totalValue',
            16=>'inWardStatusText',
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
                'orderNo' => $r->orderNo,
                'type' => $r->type,
                'terms' => $r->terms,
                'billNo' => $r->billNo,
                'purchaseBillNo' => $r->purchaseBillNo,
                'billStatus' => $r->billStatus,
                'transportName' => $r->transportName,
                'mobileNo' => $r->mobileNo,
                'vehicalNo' => $r->vehicalNo,
                'groundTotal' => $r->groundTotal,
                'qtyTotal' => $r->qtyTotal,
                'status' => $r->inWardStatusText,
                'totalValue' => $r->totalValue,
                'freightInsuranceOther' => $r->freightInsuranceOther,
                'cgstAmount' => $r->cgstAmount,
                'sgstAmount' => $r->sgstAmount,
                'igstAmount' => $r->igstAmount,
                'date' => $r->date,
                'branchName' => $r->branchName,
                'purchaseBillDocument' => $r->purchaseBillDocument,
                'gstPortalSubmission' => $r->gstPortalSubmission,
                'gstPortalSubmissionChanged' => (int) $r->gstPortalSubmissionChanged,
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
        $companyId = Session::get('company_id');

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $branchs = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $purchaseorderList = Purchaseorder::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('isAdd', 0)
            ->get();

        $billNo = $this->vehiclePurchaseBillNoGenerate($companyId);

        // pass everything to view
        return view('employee.accountant.vehicle_purchase_entry', compact('countries', 'branchs', 'usercompany', 'groupList', 'purchaseorderList', 'billNo'));
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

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

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        // pass everything to view
        return view('employee.accountant.vehicle_purchase_edit', compact('purchase','payment','purchaseDetail','branchs','groupList','usercompany'));
    }

    public function checkDuplicateChassisBattery(Request $request)
    {
        $chassisNo = strtoupper(trim($request->chassisNo ?? ''));
        $batteryNo  = strtoupper(trim($request->batteryNo ?? ''));
        $motorNo  = strtoupper(trim($request->motorNo ?? ''));
        $excludeId = $request->purchaseDetailsId ?? null; // 👈 OPTIONAL

        // If both empty → skip DB check
        if ($chassisNo === '' && $batteryNo === '' && $motorNo === '') {
            return response()->json([
                'exists'         => false,
                'chassis_exists' => false,
                'battery_exists'  => false,
                'motor_exists'  => false,
            ]);
        }

        // -------- Chassis Check --------
        $chassisExists = false;
        if ($chassisNo !== '') {
            $chassisQuery = PurchaseDetail::whereRaw(
                "UPPER(TRIM(chassisNo)) = ?",
                [$chassisNo]
            );

            // 👇 exclude ONLY if id provided
            if (!empty($excludeId)) {
                $chassisQuery->where('id', '!=', $excludeId);
            }

            $chassisExists = $chassisQuery->exists();
        }

        // -------- battery Check --------
        $batteryExists = false;
        if ($batteryNo !== '') {
            $batteryQuery = PurchaseDetail::whereRaw(
                "UPPER(TRIM(batteryNo)) = ?",
                [$batteryNo]
            );

            if (!empty($excludeId)) {
                $batteryQuery->where('id', '!=', $excludeId);
            }

            $batteryExists = $batteryQuery->exists();
        }

        // -------- motor Check --------
        $motorExists = false;
        if ($motorNo !== '') {
            $motorQuery = PurchaseDetail::whereRaw(
                "UPPER(TRIM(motorNo)) = ?",
                [$motorNo]
            );

            if (!empty($excludeId)) {
                $motorQuery->where('id', '!=', $excludeId);
            }

            $motorExists = $motorQuery->exists();
        }

        return response()->json([
            'exists'         => $chassisExists || $batteryExists || $motorExists,
            'chassis_exists' => $chassisExists,
            'battery_exists'  => $batteryExists,
            'motor_exists'  => $motorExists,
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $companyId = Session::get('company_id');
            $employeeId = Session::get('employeeId');
            $branchId = Session::get('branchId');
            $companyyearId = Session::get('companyyearId');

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

            // -------------------------
            // 1. VALIDATION
            // -------------------------
            $request->validate([
                'type'           => 'required',
                'terms'           => 'required',
                'useraccountId'   => 'required|integer',
                'purchaseBillNo'  => 'required',
                'purchaseDate'    => 'required|date_format:d-m-Y',
                'items'           => 'required|array|min:1',
                'items.*.vehicleitemId'      => 'required',
                'items.*.chassisNo'   => 'required',
                'items.*.batteryNo'    => 'required',
                'items.*.motorNo'    => 'required',
                'items.*.quantity'    => 'required|numeric',
                'items.*.purchesePrice' => 'required|numeric',
                'items.*.gstPercent'  => 'required|numeric',
            ]);

            // Convert date
            $purchaseDate  = Carbon::createFromFormat('d-m-Y', $request->purchaseDate)->format('Y-m-d');
            $dueDate       = $request->dueDate ? Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d') : null;

            $documentPath = null;
            if ($request->hasFile('purchaseBillDocument')) {
                $documentPath = ImageUploader::store(
                    $request->file('purchaseBillDocument'),
                    'upload/vehicle_purchase',
                    'bill'
                );
            }

            // -------------------------
            // 2. INSERT MAIN PURCHASE
            // -------------------------
            $purchase = Purchase::create([
                'companyId'       => $companyId,
                'companyyearId'   => $companyyearId,
                'date'            => date('Y-m-d'),
                'type'            => $request->type,
                'purchaseorderId' => $request->purchaseorderId ?? 0,
                'terms'           => $request->terms,
                'useraccountId'   => $request->useraccountId,
                'billNo'          => $request->billNo,
                'purchaseBillNo'  => $request->purchaseBillNo,
                'purchaseDate'    => $purchaseDate,
                'branchId'        => $request->branchId,
                'dueDate'         => $dueDate,
                'narration'       => $request->narration,
                'billStatus'       => $request->billStatus,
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
                'purchaseBillDocument' => $documentPath,

                'createdBy' => $employeeId,
                'createdType' => 'Accountant',
            ]);

            if($request->type == 'Purchase Order'){
                 $purchaseorder = Purchaseorder::where('id', $request->purchaseorderId)
                ->where('companyId', $companyId)
                ->firstOrFail();

                $purchaseorder->update([
                    'isAdd' => 1
                ]);
            }

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            foreach ($request->items as $row) {
                PurchaseDetail::create([
                    'purchaseId' => $purchase->id,
                    'companyId' => $companyId,
                    'vehicleitemId' => $row['vehicleitemId'],
                    'chassisNo' => $row['chassisNo'],
                    'batteryNo' => $row['batteryNo'],
                    'motorNo' => $row['motorNo'],
                    'quantity' => $row['quantity'],
                    'purchesePrice' => $row['purchesePrice'],
                    'gstPercent' => $row['gstPercent'],
                    'otherChargesPercentage' => $row['otherChargesPercentage'],
                    'otherChargesAmount' => $row['otherChargesAmount'],
                    'gstAmount' => $row['gstAmount'],
                    'netAmount' => $row['netAmount'],

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                ]);

                $vehicleitemData = DB::table('vehicleitem as vi')
                    ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
                    ->where('vi.id', $row['vehicleitemId'])
                    ->select([
                        'v.id',
                        'v.purchasePrice'
                    ])
                    ->first();

                if($vehicleitemData->purchasePrice != $row['purchesePrice']){
                    Purchasepriceupdatehistory::create([
                        'companyId' => $companyId,
                        'purchaseId' => $purchase->id,
                        'variantId' => $vehicleitemData->id,
                        'vehicleitemId' => $row['vehicleitemId'],
                        'oldPurchasePrice' => $vehicleitemData->purchasePrice,
                        'newPurchasePrice' => $row['purchesePrice'],
                        'createdBy' => $employeeId,
                        'createdType' => 'Accountant',
                    ]);

                    DB::table('variant')
                        ->where('id', $vehicleitemData->id)
                        ->update([
                            'purchasePrice' => $row['purchesePrice']
                        ]);
                }
            }

            $useraccountDetails = Useraccount::where('id', $request->useraccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms = $request->terms;
            if($terms == 'Credit'){
                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'purchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'PURCHASE',
                    'voucherType' => 'PURCHASE',
                    'paymentCollectedByModules' => 'PUR',
                    'paymentType' => 'CREDIT',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                ]);
                
                $useraccountDetails->updateBalance($request->groundTotal, 'CR');
            }else if($terms == 'Cash'){
                // cash payment entery

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'purchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'PURCHASE',
                    'voucherType' => 'PURCHASE',
                    'paymentCollectedByModules' => 'PUR',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                ]);

                $unicode = $this->generateCashPaymentCode($companyId);
                $voucherType = 'CASH PAYMENT';
                $paymentCollectedByModules = 'PCP';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'purchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'PURCHASE',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                ]); 

                $cashAcc = Useraccount::find($request->accountId);

                $currentBalance = floatval($cashAcc->currentBalance);
                $currentType    = $cashAcc->currentDrOrCr;
                $amount         = floatval($request->groundTotal);

                // CASH ACCOUNT MUST HAVE SUFFICIENT BALANCE
                if ($currentBalance < $amount) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Insufficient Cash Balance! You need ₹ ' . $amount . ' but only ₹ ' . $currentBalance . ' available.'
                    ], 422);
                }

                // CASH ACCOUNT CREDITED (money goes OUT)
                $cashAcc->updateBalance($request->groundTotal, 'CR');

            }else if($terms == 'Bank'){
                $chequeDate = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'purchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'PURCHASE',
                    'voucherType' => 'PURCHASE',
                    'paymentCollectedByModules' => 'PUR',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                ]); 

                $voucherType = 'BANK PAYMENT';
                $paymentCollectedByModules = 'PBP';
                $unicode = $this->generateBankPaymentCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'purchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'PURCHASE',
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

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                ]); 

                $bankAcc = Useraccount::find($request->accountId);

                $currentBalance = floatval($bankAcc->currentBalance);
                $currentType    = $bankAcc->currentDrOrCr;
                $amount         = floatval($request->groundTotal);

                // BANK BALANCE VALIDATION
                if ($currentBalance < $amount) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Insufficient Bank Balance! You need ₹ ' . $amount . ' but only ₹ ' . $currentBalance . ' available.'
                    ], 422);
                }

                // Bank ACCOUNT CREDITED (money goes OUT)
                $bankAcc->updateBalance($request->groundTotal, 'CR');
            }

            // gst Ledger
            $this->purchaseGSTLedger(
                $companyId,
                $purchase->id,
                0,
                $request->cgstAmount,
                $request->sgstAmount,
                $request->igstAmount,
                $employeeId,
                'Accountant'
            );

            // purchase Ledger
            $this->purchaseLedger(
                $companyId,
                $purchase->id,
                0,
                $request->totalValue,
                $employeeId,
                'Accountant'
            );

            // pruchase freight charge, insurance, other charge leger 
            $freight   = (float) ($request->freightCharge ?? 0);
            $insurance = (float) ($request->insurance ?? 0);
            $other     = (float) ($request->otherCharge ?? 0);

            $this->purchaseFreightInsuranceOtherLedger(
                $companyId,
                $purchase->id,
                0,
                $freight,
                $insurance,
                $other,
                $employeeId,
                'Accountant'
            );

            $this->purchaseRoundOffLedger(
                $companyId,
                $purchase->id,
                0,
                $request->roundAmount,
                $employeeId,
                'Accountant'
            );

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Vehicle purchase saved successfully!',
                'id'      => $purchase->id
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
            $companyId = Session::get('company_id');
            $employeeId = Session::get('employeeId');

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
                $account->updateBalance(
                    abs($difference),
                    $difference > 0 ? 'CR' : 'DR'
                );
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

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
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
                                'createdBy' => $employeeId,
                                'createdType' => 'Accountant',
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
                $employeeId,
                'Accountant'
            );

            // purchase ledger
            $this->updatePurchaseLedger(
                $companyId,
                $purchase->id,
                0,
                $request->totalValue,
                $employeeId,
                'Accountant'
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
                $employeeId,
                'Accountant'
            );

            $this->updatePurchaseRoundOffLedger(
                $companyId,
                $purchase->id,
                0,
                $request->roundAmount,
                $employeeId,
                'Accountant'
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

        $companyId = Session::get('company_id');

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

        return view('employee.accountant.vehicle_purchase_item', compact('usercompany','details', 'purchase', 'vehicleSrNo'));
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

        $companyId = Session::get('company_id');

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

    public function updateGstPortalSubmission(Request $request)
    {
        $request->validate([
            'id'    => 'required|string',
            'value' => 'required|in:Yes,No',
        ], [
            'id.required'    => 'Purchase ID is required.',
            'value.required' => 'Please select Yes or No.',
            'value.in'       => 'GST Portal Submission must be Yes or No.',
        ]);

        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }

        try {
            $id = (int) Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid ID'], 404);
        }

        // Atomic update: only updates if it has never been changed before
        $affected = Purchase::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('gstPortalSubmissionChanged', 0)
            ->update([
                'gstPortalSubmission'        => $request->value,
                'gstPortalSubmissionChanged' => 1,
            ]);

        if ($affected === 0) {
            return response()->json([
                'status'  => false,
                'message' => 'GST Portal Submission has already been changed once and cannot be changed again.',
            ], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => 'GST Portal Submission updated successfully!',
            'value'   => $request->value,
        ]);
    }

    public function purchaseOrder()
    {
        // loads blade that contains datatable + modals
        return view('employee.accountant.purchase_order'); // keep your blade name
    }

    public function purchaseOrderData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::table('lead')
            ->selectRaw("
                modelsId,
                variantId,
                colourId,
                COUNT(*) AS leadCount
            ")
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('leadStatus', ['Hot','Booked'])
            ->groupBy('modelsId','variantId','colourId');

        // STOCK SUBQUERY
        $stockSub = DB::table('vehicleitem as vi')
            ->join('purchasedetails as pd', 'pd.vehicleitemId', '=', 'vi.id')
            ->selectRaw("
                vi.modelsId,
                vi.variantId,
                vi.colourId,
                SUM(pd.quantity) AS stock
            ")
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', 0)
            ->where('pd.delete', 0)
            ->where('pd.inWardStatus', 1)
            ->where('pd.stockActive', 1)
            ->where('pd.isBooked', 0)
            ->groupBy('vi.modelsId','vi.variantId','vi.colourId');

        // MAIN QUERY
        $baseQuery = DB::table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId','=','m.id')->where('v.delete',0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId','=','v.id')->where('c.delete',0);
            })
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId','=','m.id')
                ->on('L.variantId','=','v.id')
                ->on('L.colourId','=','c.id');
            })
            ->leftJoinSub($stockSub, 'S', function($j){
                $j->on('S.modelsId','=','m.id')
                ->on('S.variantId','=','v.id')
                ->on('S.colourId','=','c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.leadCount,0) AS leadCount"),
                DB::raw("COALESCE(S.stock,0) AS stock"),
                DB::raw("(COALESCE(L.leadCount,0) - COALESCE(S.stock,0)) AS qty")
            ])
            // IMPORTANT: only show rows where qty > 0
            ->havingRaw("qty > 0");

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // Encrypt colour ID
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string) $row->colourId);
        }

        $recordsTotal = DB::table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function purchaseOrderDetails($id, $qty)
    {
        try {
            $colourId = Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(404, 'Invalid ID');
        }

        return view('employee.accountant.purchase_order_details', compact('colourId', 'qty'));
    }

    public function purchaseOrderDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
        $colourId  = $request->colourId;
        $qty  = $request->qty;

        if (!$colourId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // final limit = whichever is smaller: length or qty
        $limit = $qty > 0 ? min($length, $qty) : $length;

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::table('lead')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin('profession', 'profession.id', '=', 'lead.professionId')
            ->leftJoin('enquirysource', 'enquirysource.id', '=', 'lead.enquirysourceId')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', 0)
            ->where('lead.colourId', $colourId)
            ->whereIn('lead.leadStatus', ['Hot','Booked'])
            ->select([
                'lead.id',
                'lead.quotationNo',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'city.cityName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                DB::raw("DATE_FORMAT(lead.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(lead.bookingDate, '%d-%m-%Y') as bookingDate"),
                'enquirysource.source',
                'profession.professionName',
                'lead.leadStatus'
            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('lead.quotationNo', 'like', "%$search%")
                    ->orWhere('useraccount.accountName', 'like', "%$search%")
                    ->orWhere('useraccount.mobileNo', 'like', "%$search%")
                    ->orWhere('models.modelName', 'like', "%$search%")
                    ->orWhere('variant.variantName', 'like', "%$search%")
                    ->orWhere('colour.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // Apply ORDER + LIMIT
        $data = $baseQuery
            ->orderBy('lead.id', 'desc')
            ->skip($start)
            ->take($limit)
            ->get();

        // TOTAL RECORDS
        $recordsTotal = DB::table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function vehicleSerialRegister()
    {
        return view('employee.accountant.vehicle_serial_register');
    }

    public function vehicleSerialRegisterData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        $startDate = $request->startDate;
        $endDate   = $request->endDate;
       
        // BASE QUERY
        $baseQuery = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'p.id', '=', 'pd.purchaseId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'pd.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'p.useraccountId')
            ->where('p.companyId', $companyId)
            ->where('p.delete', 0)
            ->where('pd.inWardStatus', 1)
            ->select([
                'pd.id',
                'pd.muNo',
                'pd.purchesePrice',
                'pd.gstPercent',
                'pd.netAmount',
                'pd.chassisNo',
                'pd.engineNo',
                'pd.keyNo',
                'pd.batteryMake',
                'pd.batteryNo',
                'pd.fr',
                'pd.pr',
                'pd.grnNumber',
                'ua.accountName',
                'vi.itemName',
                'vi.codeNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'p.billNo',
                'p.purchaseBillNo',
                DB::raw("'" . addslashes($companyName) . "' as branchName"),
                DB::raw("DATE_FORMAT(p.purchaseDate, '%d-%m-%Y') as purchaseDate"),
                DB::raw("DATE_FORMAT(pd.mfgDate, '%d-%m-%Y') as mfgDate"),
                DB::raw("DATE_FORMAT(pd.grnDate, '%d-%m-%Y') as grnDate"),
                DB::raw("DATE_FORMAT(pd.grnRecordDate, '%d-%m-%Y') as grnRecordDate"),
                DB::raw("DATE_FORMAT(pd.inWardDate, '%d-%m-%Y') as inWardDate"),
            ]);

            if ($startDate && $endDate) {
                $baseQuery->whereBetween('p.purchaseDate', [$startDate, $endDate]);
            }

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('p.billNo', 'like', "%$search%")
                    ->orWhere('p.purchaseBillNo', 'like', "%$search%")
                    ->orWhere('ua.accountName', 'like', "%$search%")
                    ->orWhere('m.modelName', 'like', "%$search%")
                    ->orWhere('v.variantName', 'like', "%$search%")
                    ->orWhere('c.colourName', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

}
