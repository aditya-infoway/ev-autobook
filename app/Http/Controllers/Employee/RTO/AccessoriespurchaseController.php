<?php

namespace App\Http\Controllers\Employee\RTO;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Company;
use App\Models\Country;
use App\Models\Accessoriesipurchase;
use App\Models\Accessoriesipurchasedetails;
use App\Models\Accessoriesallot;
use App\Models\Accessoriespurchaseorder;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class AccessoriespurchaseController extends Controller
{

    public function index()
    {
        // loads blade that contains datatable + modals
        return view('employee.rto.purchase_accessories_register'); // keep your blade name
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

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $accessoriespurchaseorderList = Accessoriespurchaseorder::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('isAdd', 0)
            ->get();

        $billNo = $this->accessoriesPurchaseBillNoGenerate($companyId);

        // pass everything to view
        return view('employee.rto.accessories_purchase_entry', compact('useraccount', 'countries', 'branchs', 'groupList', 'billNo', 'accessoriespurchaseorderList', 'usercompany'));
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
        $total = DB::table('accessoriesipurchase')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('accessoriesipurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->where('p.companyId', $companyId)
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
        $dataQuery = DB::table('accessoriesipurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('accessoriespurchaseorder as po', 'p.accessoriespurchaseorderId', '=', 'po.id')
            ->leftJoin('accessoriesipurchasedetails as pd', function ($join) {
                $join->on('pd.accessoriesipurchaseId', '=', 'p.id')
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
            $branchId = Session::get('branchId');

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
                'items.*.accessoriesitemId'      => 'required|integer',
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
                $destinationPath = public_path('upload/accessories_purchase');
                
                // Folder exist nahi karta toh create karo
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                
                $file->move($destinationPath, $fileName);
                $documentPath = 'upload/accessories_purchase/' . $fileName;
            }

            // ─────────────────────────────────────────────
            // 3. INSERT MAIN PURCHASE RECORD
            // ─────────────────────────────────────────────
            $purchase = Accessoriesipurchase::create([
                'companyId'                  => $companyId,
                'companyyearId'              => $companyyearId,
                'type'                       => $request->type,
                'accessoriespurchaseorderId' => $request->accessoriespurchaseorderId ?? 0,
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
                $salesPrice = DB::table('accessoriesitem')
                    ->where('id', $row['accessoriesitemId'])
                    ->value('salesPrice') ?? 0;

                Accessoriesipurchasedetails::create([
                    'companyId'              => $companyId,
                    'accessoriesipurchaseId' => $purchase->id,
                    'accessoriesitemId'      => $row['accessoriesitemId'],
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
                    'branchId' => $branchId,
                    'accessoriesipurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'ACCESSORIES PURCHASE',
                    'voucherType' => 'ACCESSORIES PURCHASE',
                    'paymentCollectedByModules' => 'A.PUR',
                    'paymentType' => 'CREDIT',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'RTO',
                    'verifyStatus' => 'Verified',
                ]);
                
                $useraccountDetails->updateBalance($request->groundTotal, 'CR');
            }else if($terms == 'Cash'){
                // cash payment entery

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'accessoriesipurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'ACCESSORIES PURCHASE',
                    'voucherType' => 'ACCESSORIES PURCHASE',
                    'paymentCollectedByModules' => 'A.PUR',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'RTO',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'CR');

                $unicode = $this->generateCashPaymentCode($companyId);
                $voucherType = 'CASH PAYMENT';
                $paymentCollectedByModules = 'PCP';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'accessoriesipurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'ACCESSORIES PURCHASE',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,

                    'createdBy' => $employeeId,
                    'createdType' => 'RTO',
                    'verifyStatus' => 'Pending',
                ]); 

            }else if($terms == 'Bank'){
                $chequeDate = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'accessoriesipurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'ACCESSORIES PURCHASE',
                    'voucherType' => 'ACCESSORIES PURCHASE',
                    'paymentCollectedByModules' => 'A.PUR',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'RTO',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'CR');

                $voucherType = 'BANK PAYMENT';
                $paymentCollectedByModules = 'PBP';
                $unicode = $this->generateBankPaymentCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'branchId' => $branchId,
                    'accessoriesipurchaseId' => $purchase->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'ACCESSORIES PURCHASE',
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
                    'createdType' => 'RTO',
                    'verifyStatus' => 'Pending',
                ]); 
            }

            // ─────────────────────────────────────────────
            // 6. PURCHASE ORDER → mark as used
            // ─────────────────────────────────────────────
            if ($request->filled('accessoriespurchaseorderId')) {
                Accessoriespurchaseorder::where('id', $request->accessoriespurchaseorderId)
                    ->where('companyId', $companyId)
                    ->update(['isAdd' => 1]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Accessories purchase saved successfully!',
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

    public function purchaseItemView($encryptedId){

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $purchase = Accessoriesipurchase::where('id', $id)
            ->where('companyId', $companyId)
            ->first();

        $details = Accessoriesipurchasedetails::leftJoin('accessoriesitem','accessoriesitem.id','=','accessoriesipurchasedetails.accessoriesitemId')
        ->where('accessoriesipurchasedetails.accessoriesipurchaseId', $id)
        ->where('accessoriesipurchasedetails.companyId', $companyId)
        ->where('accessoriesipurchasedetails.delete', 0)
        ->select([
            'accessoriesipurchasedetails.id',
            'accessoriesitem.itemName',
            'accessoriesitem.codeNo',
            'accessoriesitem.HSNCode',
            'accessoriesitem.unit',
            'accessoriesitem.listofGroup',
            'accessoriesipurchasedetails.quantity',
            'accessoriesipurchasedetails.gstPercent',
            'accessoriesipurchasedetails.purchesePrice',
            'accessoriesipurchasedetails.netAmount',
            'accessoriesipurchasedetails.inWardStatus',
        ])
        ->get();

        return view('employee.rto.accessories_purchase_item', compact('details', 'purchase'));
    }

    public function updateTransportDetails(Request $request)
    {
        $request->validate([
            'accessoriesipurchaseId' => 'required|integer',
            'transportName' => 'nullable|string|max:255',
            'mobileNo'   => 'nullable|string|max:20',
        ]);

        $companyId = Session::get('company_id');

        $purchase = Accessoriesipurchase::where('id', $request->accessoriesipurchaseId)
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
        // Load purchase detail + item code from accessoriesitem table
        $detail = DB::table('accessoriesipurchasedetails as p')
            ->leftJoin('accessoriesitem as ai', 'p.accessoriesitemId', '=', 'ai.id')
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
        
        $detail = Accessoriesipurchasedetails::findOrFail($id);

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
        $affected = Accessoriesipurchase::where('id', $id)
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
        $item = DB::table('accessoriesipurchasedetails as p')
            ->leftJoin('accessoriesitem as ai', 'p.accessoriesitemId', '=', 'ai.id')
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