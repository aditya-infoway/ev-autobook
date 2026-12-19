<?php

namespace App\Http\Controllers\Employee\Accountant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Payment;
use App\Models\Branch;
use App\Models\Sparepartitem;
use App\Models\Sparepartpurchase;
use App\Models\Sparepartpurchasedetails;
use App\Models\Sparepartpurchaseorder;
use App\Models\Sparepartpurchaseorderdetails;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class SparepartpurchaseController extends Controller
{

    public function index()
    {
        // loads blade that contains datatable + modals
        return view('employee.accountant.purchase_spare_part_register'); // keep your blade name
    }

    public function add()
    {
        $companyId = Session::get('company_id');
        $useraccount = Useraccount::whereIn('groupId', [30, 34])
        ->where('companyId', $companyId)
        ->orderBy('accountName')
        ->where('delete', false)
        ->get(['id', 'accountName', 'currentBalance', 'currentDrOrCr']);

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

        $sparepartpurchaseorderList = Sparepartpurchaseorder::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('isAdd', 0)
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $billNo = $this->sparePartPurchaseBillNoGenerate($companyId);

        // pass everything to view
        return view('employee.accountant.spare_part_purchase_entry', compact('useraccount', 'countries', 'branchs', 'groupList', 'billNo', 'sparepartpurchaseorderList','usercompany'));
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
        $total = DB::table('sparepartpurchase')
            ->where('companyId', $companyId)
            ->where('branchId', 0)
            ->where('delete', 0)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('sparepartpurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->where('p.companyId', $companyId)
            ->where('p.branchId', 0)
            ->where('p.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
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
        $dataQuery = DB::table('sparepartpurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('sparepartpurchaseorder as po', 'p.sparepartpurchaseorderId', '=', 'po.id')
            ->leftJoin('sparepartpurchasedetails as pd', function ($join) {
                $join->on('pd.sparepartpurchaseId', '=', 'p.id')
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
                DB::raw('SUM(CASE WHEN pd.inWardStatus = 1 THEN 1 ELSE 0 END) as inwardedCount'),
                DB::raw("
                    CASE 
                        WHEN SUM(CASE WHEN pd.inWardStatus = 0 THEN 1 ELSE 0 END) > 0 
                            THEN 'Pending'
                        ELSE 'Success'
                    END as inWardStatusText
                "),
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.branchId', 0)
            ->where('p.delete', 0)
            ->groupBy(
                'p.id','ua.accountName','po.orderNo','p.type','p.terms','p.billNo','p.purchaseBillNo',
                'p.freightInsuranceOther','p.cgstAmount','p.sgstAmount','p.igstAmount','p.groundTotal',
                'p.purchaseBillDocument','p.gstPortalSubmission','p.gstPortalSubmissionChanged','p.date',
                'p.transportName','p.mobileNo','p.vehicalNo','p.totalValue'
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
        $data = $rows->map(function($r) use ($companyName){
            return [
                'id' => $r->id,
                'encrypted_id' => Crypt::encryptString((string)$r->id),
                'accountName' => $r->accountName,
                'orderNo' => $r->orderNo,
                'type' => $r->type,
                'terms' => $r->terms,
                'billNo' => $r->billNo,
                'purchaseBillNo' => $r->purchaseBillNo,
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
                'branchName' => $companyName,
                'purchaseBillDocument' => $r->purchaseBillDocument,
                'gstPortalSubmission' => $r->gstPortalSubmission,
                'gstPortalSubmissionChanged' => (int) $r->gstPortalSubmissionChanged,
                'canEdit' => ((int) $r->inwardedCount === 0),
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
            $companyId = Session::get('company_id');
            $companyyearId = Session::get('companyyearId');
            $employeeId = Session::get('employeeId');
            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            // ─────────────────────────────────────────────
            // 1. VALIDATION
            // ─────────────────────────────────────────────
            $request->validate([
                'type'                           => 'required',
                'terms'                          => 'required|in:Credit,Cash,Bank',
                'useraccountId'                  => 'required|integer',
                'purchaseBillNo'                 => 'required|string|max:100',
                'purchaseDate'                   => 'required|date_format:d-m-Y',
                'items'                          => 'required|array|min:1',
                'items.*.sparepartitemId'      => 'required|integer',
                'items.*.quantity'               => 'required|numeric|min:0.01',
                'items.*.purchasePrice'          => 'required|numeric|min:0',
                'items.*.gstPercent'             => 'required|numeric|min:0',
                'items.*.netAmount'              => 'required|numeric|min:0',
                'items.*.otherChargesPercentage' => 'nullable|numeric',
                'items.*.otherChargesAmount'     => 'nullable|numeric',
                'items.*.gstAmount'              => 'nullable|numeric',
            ]);

            // ─────────────────────────────────────────────
            // 2. DATE CONVERSIONS
            // ─────────────────────────────────────────────
            $purchaseDate = Carbon::createFromFormat('d-m-Y', $request->purchaseDate)->format('Y-m-d');

            $dueDate = null;
            if ($request->terms === 'Credit' && $request->filled('dueDate')) {
                $dueDate = Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d');
            }

            $documentPath = null;
            if ($request->hasFile('purchaseBillDocument')) {
                $file = $request->file('purchaseBillDocument');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // upload/vehicle_purchase folder mein save karo
                $destinationPath = public_path('upload/spare_part_purchase');
                
                // Folder exist nahi karta toh create karo
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                
                $file->move($destinationPath, $fileName);
                $documentPath = 'upload/spare_part_purchase/' . $fileName;
            }

            // ─────────────────────────────────────────────
            // 3. INSERT MAIN PURCHASE RECORD
            // ─────────────────────────────────────────────
            $purchase = Sparepartpurchase::create([
                'companyId'                  => $companyId,
                'companyyearId'              => $companyyearId,
                'type'                       => $request->type,
                'sparepartpurchaseorderId' => $request->sparepartpurchaseorderId ?? 0,
                'date'                       => date('Y-m-d'),
                'terms'                      => $request->terms,
                'useraccountId'              => $request->useraccountId,
                'billNo'                     => $request->billNo,
                'purchaseBillNo'             => $request->purchaseBillNo,
                'purchaseDate'               => $purchaseDate,
                'branchId'                   => $request->branchId ?? 0,
                'dueDate'                    => $dueDate,
                'narration'                  => $request->narration,
                'freightCharge'              => $request->freightCharge          ?? 0,
                'insurance'                  => $request->insurance              ?? 0,
                'otherCharge'                => $request->otherCharge            ?? 0,
                'totalValue'                 => $request->totalValue             ?? 0,
                'freightInsuranceOther'      => $request->freightInsuranceOther  ?? 0,
                'newTaxbleValue'             => $request->newTaxbleValue         ?? 0,
                'gstAmount'                  => $request->gstAmount              ?? 0,
                'cgstAmount'                 => $request->cgstAmount             ?? 0,
                'sgstAmount'                 => $request->sgstAmount             ?? 0,
                'igstAmount'                 => $request->igstAmount             ?? 0,
                'actualGroundTotal'          => $request->actualGroundTotal      ?? 0,
                'groundTotal'                => $request->groundTotal            ?? 0,
                'purchaseBillDocument'       => $documentPath,
            ]);

            // ─────────────────────────────────────────────
            // 4. INSERT ALL ITEM DETAILS
            // ─────────────────────────────────────────────
            foreach ($request->items as $row) {
                $qty            = floatval($row['quantity']);
                $purchesePrice  = floatval($row['purchasePrice']);    // blade sends "purchasePrice"
                $gstPercent     = floatval($row['gstPercent']);
                $netAmount      = floatval($row['netAmount']);

                $otherChargesPercentage = floatval($row['otherChargesPercentage'] ?? 0);
                $otherChargesAmount     = floatval($row['otherChargesAmount']     ?? 0);
                $gstAmount              = floatval($row['gstAmount']              ?? 0);
                $finalNetAmount         = floatval($row['netAmount']              ?? 0);

                // salesPrice: try to get from item master, fallback 0
                $salesPrice = DB::table('sparepartitem')
                    ->where('id', $row['sparepartitemId'])
                    ->value('salesPrice') ?? 0;

                Sparepartpurchasedetails::create([
                    'companyId'              => $companyId,
                    'sparepartpurchaseId'    => $purchase->id,
                    'sparepartitemId'        => $row['sparepartitemId'],
                    'quantity'               => $qty,
                    'currentStock'           => $qty,        // initial stock = purchased qty
                    'purchesePrice'          => $purchesePrice,
                    'salesPrice'             => $salesPrice,
                    'netAmount'              => $netAmount,
                    'gstPercent'             => $gstPercent,
                    'otherChargesPercentage' => $otherChargesPercentage,
                    'otherChargesAmount'     => $otherChargesAmount,
                    'gstAmount'              => $gstAmount,
                    'finalNetAmount'         => $finalNetAmount,
                ]);
            }

            // ─────────────────────────────────────────────
            // 5. PAYMENT ENTRY + LEDGER UPDATE
            // ─────────────────────────────────────────────
            $useraccountDetails = Useraccount::where('id', $request->useraccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms = $request->terms;
            if($terms == 'Credit'){
                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartpurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'SPARE PART PURCHASE',
                    'voucherType' => 'SPARE PART PURCHASE',
                    'paymentCollectedByModules' => 'SP.PUR',
                    'paymentType' => 'CREDIT',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                    'verifyStatus' => 'Verified',
                ]);
                
                $useraccountDetails->updateBalance($request->groundTotal, 'CR');
            }else if($terms == 'Cash'){
                // cash payment entery

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartpurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'SPARE PART PURCHASE',
                    'voucherType' => 'SPARE PART PURCHASE',
                    'paymentCollectedByModules' => 'SP.PUR',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'CR');

                $unicode = $this->generateCashPaymentCode($companyId);
                $voucherType = 'CASH PAYMENT';
                $paymentCollectedByModules = 'PCP';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartpurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'SPARE PART PURCHASE',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                    'verifyStatus' => 'Pending',
                ]); 

            }else if($terms == 'Bank'){
                $chequeDate = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartpurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'SPARE PART PURCHASE',
                    'voucherType' => 'SPARE PART PURCHASE',
                    'paymentCollectedByModules' => 'SP.PUR',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Accountant',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'CR');

                $voucherType = 'BANK PAYMENT';
                $paymentCollectedByModules = 'PBP';
                $unicode = $this->generateBankPaymentCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'sparepartpurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'SPARE PART PURCHASE',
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
                    'verifyStatus' => 'Pending',
                ]); 
            }

            // ─────────────────────────────────────────────
            // 6. PURCHASE ORDER → mark as used
            // ─────────────────────────────────────────────
            if ($request->filled('sparepartpurchaseorderId')) {
                Sparepartpurchaseorder::where('id', $request->sparepartpurchaseorderId)
                    ->where('companyId', $companyId)
                    ->update(['isAdd' => 1]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare Part purchase saved successfully!',
                'id'      => $purchase->id,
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

    private function purchaseHasInwarded(int $purchaseId, int $companyId): bool
    {
        return Sparepartpurchasedetails::where('companyId', $companyId)
            ->where('sparepartpurchaseId', $purchaseId)
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->exists();
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $purchase = Sparepartpurchase::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->firstOrFail();

        // inWardStatus = 1 ho chuka hai to edit nahi
        if ($this->purchaseHasInwarded($id, $companyId)) {
            return redirect()->route('purchase-spare-part-register')
                ->with('error', 'Inward ho chuka hai, ab edit nahi kar sakte.');
        }

        $details = Sparepartpurchasedetails::leftJoin('sparepartitem', 'sparepartitem.id', '=', 'sparepartpurchasedetails.sparepartitemId')
            ->where('sparepartpurchasedetails.sparepartpurchaseId', $id)
            ->where('sparepartpurchasedetails.companyId', $companyId)
            ->where('sparepartpurchasedetails.delete', 0)
            ->select([
                'sparepartpurchasedetails.*',
                'sparepartitem.itemName', 'sparepartitem.codeNo',
                'sparepartitem.HSNCode', 'sparepartitem.unit',
                'sparepartitem.serialNotype',
            ])
            ->get();

        $payment = Payment::where('sparepartpurchaseId', $id)
            ->where('companyId', $companyId)
            ->orderBy('id', 'desc')->first();

        $party = Useraccount::where('id', $purchase->useraccountId)->where('companyId', $companyId)->first();
        $usercompany = UserCompany::where('companyId', $companyId)->first();

        return view('employee.accountant.spare_part_purchase_edit', compact('purchase', 'details', 'payment', 'party', 'usercompany'));
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId = Session::get('company_id');
            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            $request->validate([
                'purchaseId'                     => 'required|integer',
                'purchaseBillNo'                 => 'required|string|max:100',
                'purchaseDate'                   => 'required|date_format:d-m-Y',
                'items'                          => 'required|array|min:1',
                'items.*.sparepartitemId'        => 'required|integer',
                'items.*.quantity'               => 'required|numeric|min:0.01',
                'items.*.purchasePrice'          => 'required|numeric|min:0',
                'items.*.gstPercent'             => 'required|numeric|min:0',
                'items.*.netAmount'              => 'required|numeric|min:0',
                'items.*.serialNo'               => 'nullable|string|max:100',
                'items.*.purchasedetailsId'      => 'nullable|integer',
                'items.*.sparepartpurchaseorderdetailsId' => 'nullable|integer',
                'groundTotal'                    => 'required|numeric|min:0',
            ]);

            $purchase = Sparepartpurchase::where('id', $request->purchaseId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->firstOrFail();

            // ---------- MAIN CONDITION ----------
            if ($this->purchaseHasInwarded($purchase->id, $companyId)) {
                throw new Exception('Inward ho chuka hai, ab edit nahi kar sakte.');
            }

            $poId = (int) $purchase->sparepartpurchaseorderId;

            // ---------- PAYMENT + BALANCE (vehicle jaisa) ----------
            $oldGroundTotal = (float) $purchase->groundTotal;
            $newGroundTotal = (float) $request->groundTotal;
            $difference     = $newGroundTotal - $oldGroundTotal;

            $supplier = Useraccount::where('id', $purchase->useraccountId)
                ->where('companyId', $companyId)->firstOrFail();

            Payment::where('sparepartpurchaseId', $purchase->id)
                ->where('managePayment', 'SPARE PART PURCHASE')
                ->update(['amount' => $newGroundTotal]);

            if ($purchase->terms === 'Credit' && $difference != 0) {
                $supplier->updateBalance(abs($difference), $difference > 0 ? 'CR' : 'DR');
            }

            if (in_array($purchase->terms, ['Cash', 'Bank']) && $difference != 0) {
                $paymentRecord = Payment::where('sparepartpurchaseId', $purchase->id)
                    ->where('managePayment', 'SPARE PART PURCHASE')
                    ->whereIn('paymentType', ['CASH', 'BANK'])
                    ->whereNotNull('accountId')
                    ->latest()->first();

                if (!$paymentRecord) {
                    throw new Exception('Payment record not found for Cash/Bank');
                }

                $account = Useraccount::findOrFail($paymentRecord->accountId);

                if ($difference > 0 && floatval($account->currentBalance) < $difference) {
                    throw new Exception("Insufficient balance! Need ₹{$difference}, Available ₹{$account->currentBalance}");
                }

                if ($paymentRecord->verifyStatus == 'Verified') {
                    $account->updateBalance(abs($difference), $difference > 0 ? 'CR' : 'DR');
                }
                $supplier->updateBalance(abs($difference), $difference > 0 ? 'CR' : 'DR');
            }

            // ---------- MAIN PURCHASE UPDATE ----------
            $purchaseDate = Carbon::createFromFormat('d-m-Y', $request->purchaseDate)->format('Y-m-d');
            $dueDate = ($purchase->terms === 'Credit' && $request->filled('dueDate'))
                ? Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d') : null;

            $documentPath = $purchase->purchaseBillDocument;
            if ($request->hasFile('purchaseBillDocument')) {
                $file = $request->file('purchaseBillDocument');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $dest = public_path('upload/spare_part_purchase');
                if (!file_exists($dest)) mkdir($dest, 0755, true);
                $file->move($dest, $fileName);
                $documentPath = 'upload/spare_part_purchase/' . $fileName;
            }

            $purchase->update([
                'purchaseBillNo'        => $request->purchaseBillNo,
                'purchaseDate'          => $purchaseDate,
                'dueDate'               => $dueDate,
                'narration'             => $request->narration,
                'freightCharge'         => $request->freightCharge ?? 0,
                'insurance'             => $request->insurance ?? 0,
                'otherCharge'           => $request->otherCharge ?? 0,
                'totalValue'            => $request->totalValue ?? 0,
                'freightInsuranceOther' => $request->freightInsuranceOther ?? 0,
                'newTaxbleValue'        => $request->newTaxbleValue ?? 0,
                'gstAmount'             => $request->gstAmount ?? 0,
                'cgstAmount'            => $request->cgstAmount ?? 0,
                'sgstAmount'            => $request->sgstAmount ?? 0,
                'igstAmount'            => $request->igstAmount ?? 0,
                'actualGroundTotal'     => $request->actualGroundTotal ?? 0,
                'groundTotal'           => $request->groundTotal ?? 0,
                'purchaseBillDocument'  => $documentPath,
            ]);

            // ---------- PURCHASE ORDER: purani received qty wapas ----------
            $oldDetails = Sparepartpurchasedetails::where('sparepartpurchaseId', $purchase->id)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($poId) {
                foreach ($oldDetails as $old) {
                    if ((int) $old->sparepartpurchaseorderdetailsId > 0) {
                        $pod = Sparepartpurchaseorderdetails::where('id', $old->sparepartpurchaseorderdetailsId)
                            ->lockForUpdate()->first();
                        if ($pod) {
                            $pod->receivedQuantity = max(0, $pod->receivedQuantity - $old->quantity);
                            $pod->save();
                        }
                    }
                }
            }

            // ---------- DETAILS SYNC ----------
            $incomingIds = collect($request->items)->pluck('purchasedetailsId')
                ->filter()->map(fn ($v) => (int) $v)->toArray();

            // jo rows hata di gayi (sab inWardStatus=0 hain, isliye safe)
            Sparepartpurchasedetails::where('sparepartpurchaseId', $purchase->id)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->whereNotIn('id', $incomingIds)
                ->update(['delete' => 1]);

            $poReceived = [];
            $poItemMap  = [];
            $seenSerials = [];

            foreach ($request->items as $row) {
                $qty   = floatval($row['quantity']);
                $price = floatval($row['purchasePrice']);

                $item = Sparepartitem::where('id', $row['sparepartitemId'])
                    ->where('companyId', $companyId)->where('delete', false)->first();
                if (!$item) throw new Exception('Item not found.');

                $detailId = !empty($row['purchasedetailsId']) ? (int) $row['purchasedetailsId'] : null;
                if ($detailId && !$oldDetails->has($detailId)) {
                    throw new Exception('Invalid purchase detail.');
                }

                // serial check
                $serialNo = trim((string) ($row['serialNo'] ?? ''));
                if ($item->serialNotype === 'Yes') {
                    if ($serialNo === '') throw new Exception("Serial number is required for item: {$item->itemName}");
                    if ($qty != 1)        throw new Exception("Quantity must be 1 for serial item: {$item->itemName}");

                    $k = $item->id . '|' . strtolower($serialNo);
                    if (isset($seenSerials[$k])) throw new Exception("Duplicate serial number {$serialNo} for item: {$item->itemName}");
                    $seenSerials[$k] = true;

                    $exists = Sparepartpurchasedetails::where('companyId', $companyId)
                        ->where('sparepartitemId', $item->id)
                        ->where('serialNo', $serialNo)
                        ->where('delete', 0)
                        ->when($detailId, fn ($q) => $q->where('id', '!=', $detailId))
                        ->exists();
                    if ($exists) throw new Exception("Serial number {$serialNo} already exists for item: {$item->itemName}");
                } else {
                    $serialNo = null;
                }

                // PO link
                $orderDetailId = $row['sparepartpurchaseorderdetailsId'] ?? null;
                if ($poId) {
                    if (!$orderDetailId) throw new Exception("Item {$item->itemName} is not part of the purchase order.");
                    $poReceived[$orderDetailId] = ($poReceived[$orderDetailId] ?? 0) + $qty;
                    $poItemMap[$orderDetailId]  = $item->id;
                } else {
                    $orderDetailId = 0;
                }

                $data = [
                    'companyId'                       => $companyId,
                    'sparepartpurchaseId'             => $purchase->id,
                    'sparepartitemId'                 => $item->id,
                    'sparepartpurchaseorderdetailsId' => $orderDetailId,
                    'serialNo'                        => $serialNo,
                    'quantity'                        => $qty,
                    'currentStock'                    => $qty,
                    'purchesePrice'                   => $price,
                    'netAmount'                       => floatval($row['netAmount']),
                    'gstPercent'                      => floatval($row['gstPercent']),
                    'otherChargesPercentage'          => floatval($row['otherChargesPercentage'] ?? 0),
                    'otherChargesAmount'              => floatval($row['otherChargesAmount'] ?? 0),
                    'gstAmount'                       => floatval($row['gstAmount'] ?? 0),
                    'finalNetAmount'                  => floatval($row['finalNetAmount'] ?? $row['netAmount'] ?? 0),
                ];

                if ($detailId) {
                    $oldDetails[$detailId]->update($data);
                } else {
                    $data['salesPrice'] = $item->salesPrice ?? 0;
                    Sparepartpurchasedetails::create($data);
                }
            }

            // ---------- PURCHASE ORDER: nayi received qty apply ----------
            if ($poId) {
                foreach ($poReceived as $odId => $recvQty) {
                    $pod = Sparepartpurchaseorderdetails::where('id', $odId)
                        ->where('sparepartpurchaseorderId', $poId)
                        ->where('companyId', $companyId)
                        ->where('delete', 0)
                        ->lockForUpdate()->first();

                    if (!$pod || (int) $pod->sparepartitemId !== (int) $poItemMap[$odId]) {
                        throw new Exception('Invalid purchase order item.');
                    }

                    $pending = $pod->quantity - $pod->receivedQuantity;
                    if ($recvQty > $pending + 0.0001) {
                        throw new Exception("Quantity exceeds pending quantity ({$pending}) of purchase order item.");
                    }

                    $pod->receivedQuantity += $recvQty;
                    $pod->status = ($pod->receivedQuantity >= $pod->quantity) ? 2 : ($pod->receivedQuantity > 0 ? 1 : 0);
                    $pod->save();
                }

                // jo PO lines ab bill me nahi hain unka status bhi reset
                Sparepartpurchaseorderdetails::where('sparepartpurchaseorderId', $poId)
                    ->where('delete', 0)
                    ->where('receivedQuantity', '<=', 0)
                    ->update(['status' => 0]);

                $hasPending = Sparepartpurchaseorderdetails::where('sparepartpurchaseorderId', $poId)
                    ->where('delete', 0)
                    ->whereColumn('receivedQuantity', '<', 'quantity')
                    ->exists();

                Sparepartpurchaseorder::where('id', $poId)
                    ->where('companyId', $companyId)
                    ->update(['isAdd' => $hasPending ? 0 : 1]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare part purchase updated successfully!',
                'id'      => $purchase->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Validation failed.', 'errors' => $ve->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function purchaseItemView($encryptedId){

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $purchase = Sparepartpurchase::where('id', $id)
            ->where('companyId', $companyId)
            ->first();

        $details = Sparepartpurchasedetails::leftJoin('sparepartitem','sparepartitem.id','=','sparepartpurchasedetails.sparepartitemId')
        ->where('sparepartpurchasedetails.sparepartpurchaseId', $id)
        ->where('sparepartpurchasedetails.companyId', $companyId)
        ->where('sparepartpurchasedetails.delete', 0)
        ->select([
            'sparepartpurchasedetails.id',
            'sparepartitem.itemName',
            'sparepartitem.codeNo',
            'sparepartitem.HSNCode',
            'sparepartitem.unit',
            'sparepartitem.listofGroup',
            'sparepartpurchasedetails.quantity',
            'sparepartpurchasedetails.gstPercent',
            'sparepartpurchasedetails.purchesePrice',
            'sparepartpurchasedetails.netAmount',
            'sparepartpurchasedetails.inWardStatus',
        ])
        ->get();

        return view('employee.accountant.spare_part_purchase_item', compact('details', 'purchase'));
    }

    public function updateTransportDetails(Request $request)
    {
        $request->validate([
            'sparepartpurchaseId' => 'required|integer',
            'transportName' => 'nullable|string|max:255',
            'mobileNo'   => 'nullable|string|max:20',
        ]);

        $companyId = Session::get('company_id');

        $purchase = Sparepartpurchase::where('id', $request->sparepartpurchaseId)
                    ->where('companyId', $companyId)
                    ->first();

        if (!$purchase) {
            return response()->json(['error' => 'Purchase not found'], 404);
        }

        $purchase->transportName = $request->transportName;
        $purchase->mobileNo   = $request->mobileNo;
        $purchase->vehicalNo  = $request->vehicalNo;
        $purchase->save();

        return response()->json(['success' => 'Transport details updated successfully']);
    }

    public function purchaseDetailsUpdate(Request $request, $id)
    {
        // Load purchase detail + item code from sparepartitem table
        $detail = DB::table('sparepartpurchasedetails as p')
            ->leftJoin('sparepartitem as ai', 'p.sparepartitemId', '=', 'ai.id')
            ->where('p.id', $id)
            ->select('p.*', 'ai.codeNo as actualItemCode')
            ->first();

        if (!$detail) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        // Compare item codes
        $itemMismatch = strcasecmp(trim($request->itemCode), trim($detail->actualItemCode)) !== 0;

        if ($itemMismatch) {
            return response()->json([
                'errors' => [
                    'itemCode' => ['Item Code does not match saved record.']
                ]
            ], 422);
        }
        
        $detail = Sparepartpurchasedetails::findOrFail($id);

        // -----------------------------------------------------------------
        // 3. Prepare data for DB (camel → snake case)
        // -----------------------------------------------------------------
        $data = [
            'inWardDate'     =>  Carbon::today()->toDateString(),
            'inWardTime'     => Carbon::now()->format('H:i:s'),
            'inWardStatus'   => 1,
        ];

        // -----------------------------------------------------------------
        // 4. Save
        // -----------------------------------------------------------------
        $detail->update($data);

        return response()->json([
            'success' => 'Purchase details updated successfully.'
        ], 200);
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
        $affected = Sparepartpurchase::where('id', $id)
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

    public function checkCode($id, $code)
    {
        $item = DB::table('sparepartpurchasedetails as p')
            ->leftJoin('sparepartitem as ai', 'p.sparepartitemId', '=', 'ai.id')
            ->where('ai.codeNo', $code)
            ->where('p.id', $id)
            ->select(
                'p.id',
                'ai.codeNo',
                'ai.itemName',
                'ai.HSNCode',
                'ai.unit',
                'p.purchesePrice',
                'p.quantity',
                'p.gstPercent as taxSlab',
                'p.netAmount'
            )
            ->first();

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Item code not found'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'itemName'      => $item->itemName,
                'HSNCode'       => $item->HSNCode,
                'unit'          => $item->unit,
                'purchesePrice' => $item->purchesePrice,
                'quantity'      => $item->quantity,
                'taxSlab'       => $item->taxSlab,
                'netAmount'     => $item->netAmount,
            ]
        ]);
    }

}