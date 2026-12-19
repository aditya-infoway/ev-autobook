<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Accessoriesallot;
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
        return view('mainbranch.purchase_spare_part_register'); // keep your blade name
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
        return view('mainbranch.spare_part_purchase_entry', compact('useraccount', 'countries', 'branchs', 'groupList', 'billNo', 'sparepartpurchaseorderList','usercompany'));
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
                'items.*.sparepartitemId'      => 'required|integer',
                'items.*.quantity'               => 'required|numeric|min:0.01',
                'items.*.purchasePrice'          => 'required|numeric|min:0',
                'items.*.gstPercent'             => 'required|numeric|min:0',
                'items.*.netAmount'              => 'required|numeric|min:0',
                'items.*.otherChargesPercentage' => 'nullable|numeric',
                'items.*.otherChargesAmount'     => 'nullable|numeric',
                'items.*.gstAmount'              => 'nullable|numeric',
                'items.*.serialNo' => 'nullable|string|max:100',
                'items.*.sparepartpurchaseorderdetailsId' => 'nullable|integer',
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

            $poId = $request->sparepartpurchaseorderId ?: null;
            if ($request->type === 'Purchase Order' && !$poId) {
                throw new Exception('Please select a purchase order.');
            }
            if ($poId) {
                $po = Sparepartpurchaseorder::where('id', $poId)
                    ->where('companyId', $companyId)->where('delete', 0)->first();
                if (!$po) throw new Exception('Purchase order not found.');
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
            $poReceived = [];   // [orderDetailId => qty is bill me]
            $poItemMap  = [];   // [orderDetailId => itemId]
            $seenSerials = [];

            foreach ($request->items as $row) {
                $qty            = floatval($row['quantity']);
                $purchesePrice  = floatval($row['purchasePrice']);
                $gstPercent     = floatval($row['gstPercent']);
                $netAmount      = floatval($row['netAmount']);
                $otherChargesPercentage = floatval($row['otherChargesPercentage'] ?? 0);
                $otherChargesAmount     = floatval($row['otherChargesAmount'] ?? 0);
                $gstAmount              = floatval($row['gstAmount'] ?? 0);
                $finalNetAmount         = floatval($row['finalNetAmount'] ?? $row['netAmount'] ?? 0);

                $item = Sparepartitem::where('id', $row['sparepartitemId'])
                    ->where('companyId', $companyId)->where('delete', false)->first();
                if (!$item) throw new Exception('Item not found.');

                // ---- Serial number check ----
                $serialNo = trim((string)($row['serialNo'] ?? ''));
                if ($item->serialNotype === 'Yes') {
                    if ($serialNo === '') {
                        throw new Exception("Serial number is required for item: {$item->itemName}");
                    }
                    if ($qty != 1) {
                        throw new Exception("Quantity must be 1 for serial item: {$item->itemName}");
                    }
                    $k = $item->id . '|' . strtolower($serialNo);
                    if (isset($seenSerials[$k])) {
                        throw new Exception("Duplicate serial number {$serialNo} for item: {$item->itemName}");
                    }
                    $seenSerials[$k] = true;

                    $exists = Sparepartpurchasedetails::where('companyId', $companyId)
                        ->where('sparepartitemId', $item->id)
                        ->where('serialNo', $serialNo)
                        ->where('delete', 0)->exists();
                    if ($exists) {
                        throw new Exception("Serial number {$serialNo} already exists for item: {$item->itemName}");
                    }
                } else {
                    $serialNo = null;
                }

                // ---- Purchase order item link ----
                $orderDetailId = $row['sparepartpurchaseorderdetailsId'] ?? null;
                if ($poId) {
                    if (!$orderDetailId) {
                        throw new Exception("Item {$item->itemName} is not part of the selected purchase order.");
                    }
                    $poReceived[$orderDetailId] = ($poReceived[$orderDetailId] ?? 0) + $qty;
                    $poItemMap[$orderDetailId]  = $item->id;
                } else {
                    $orderDetailId = 0;
                }

                Sparepartpurchasedetails::create([
                    'companyId'              => $companyId,
                    'sparepartpurchaseId'    => $purchase->id,
                    'sparepartitemId'        => $item->id,
                    'sparepartpurchaseorderdetailsId' => $orderDetailId,
                    'serialNo'               => $serialNo,
                    'quantity'               => $qty,
                    'currentStock'           => $qty,
                    'purchesePrice'          => $purchesePrice,
                    'salesPrice'             => $item->salesPrice ?? 0,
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

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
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

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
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

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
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

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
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

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
                    'verifyStatus' => 'Pending',
                ]); 
            }

            // ─────────────────────────────────────────────
            // 6. PURCHASE ORDER → mark as used
            // ─────────────────────────────────────────────
            if ($poId) {
                foreach ($poReceived as $odId => $recvQty) {
                    $pod = Sparepartpurchaseorderdetails::where('id', $odId)
                        ->where('sparepartpurchaseorderId', $poId)
                        ->where('companyId', $companyId)
                        ->where('delete', 0)
                        ->lockForUpdate()->first();

                    if (!$pod || (int)$pod->sparepartitemId !== (int)$poItemMap[$odId]) {
                        throw new Exception('Invalid purchase order item.');
                    }

                    $pending = $pod->quantity - $pod->receivedQuantity;
                    if ($recvQty > $pending + 0.0001) {
                        throw new Exception("Quantity exceeds pending quantity ({$pending}) of purchase order item.");
                    }

                    $pod->receivedQuantity = $pod->receivedQuantity + $recvQty;
                    $pod->status = ($pod->receivedQuantity >= $pod->quantity) ? 2 : 1;
                    $pod->save();
                }

                // PO tabhi close jab saare items complete
                $hasPending = Sparepartpurchaseorderdetails::where('sparepartpurchaseorderId', $poId)
                    ->where('delete', 0)
                    ->whereColumn('receivedQuantity', '<', 'quantity')
                    ->exists();

                if (!$hasPending) {
                    Sparepartpurchaseorder::where('id', $poId)
                        ->where('companyId', $companyId)->update(['isAdd' => 1]);
                }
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

        return view('mainbranch.spare_part_purchase_edit', compact('purchase', 'details', 'payment', 'party', 'usercompany'));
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
        ->leftJoin('parttype','sparepartitem.parttypeId','=','parttype.id')
        ->leftJoin('sparepartbrand','sparepartitem.sparepartbrandId','=','sparepartbrand.id')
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
            'parttype.partTypeName',
            'sparepartbrand.brandName',
            'sparepartpurchasedetails.serialNo',
            'sparepartpurchasedetails.quantity',
            'sparepartpurchasedetails.gstPercent',
            'sparepartpurchasedetails.purchesePrice',
            'sparepartpurchasedetails.netAmount',
            'sparepartpurchasedetails.inWardStatus',
        ])
        ->get();

        return view('mainbranch.spare_part_purchase_item', compact('details', 'purchase'));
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

    public function sparePartStockReport()
    {
        return view('mainbranch.spare_part_stock_report');
    }

    public function sparePartStockReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = 0;
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw     = (int) $request->input('draw', 1);
        $start    = (int) $request->input('start', 0);
        $length   = (int) $request->input('length', 10);
        $search   = $request->input('search.value', '');
        $category = $request->input('category', '');   // '', 'Part', 'Accessories'

        // IN = Opening + Purchase (inward ho chuki)
        $inSub = DB::table('sparepartpurchasedetails as spd')
            ->leftJoin('sparepartpurchase as sp', 'sp.id', '=', 'spd.sparepartpurchaseId')
            ->where('spd.companyId', $companyId)
            ->where('spd.delete', 0)
            ->where('spd.inWardStatus', 1)
            ->where(function ($q) use ($branchId) {
                $q->where(function ($q2) use ($branchId) {
                    $q2->where('sp.delete', 0)->where('sp.branchId', $branchId);
                });
                if ($branchId === 0) {
                    $q->orWhereNull('spd.sparepartpurchaseId')
                    ->orWhere('spd.sparepartpurchaseId', 0);
                }
            })
            ->groupBy('spd.sparepartitemId')
            ->select(['spd.sparepartitemId', DB::raw('SUM(spd.quantity) as qtyIn')]);

        // OUT = Sale
        $outSub = DB::table('sparepartsalesdetails as ssd')
            ->join('sparepartsales as ss', 'ss.id', '=', 'ssd.sparepartsalesId')
            ->where('ssd.companyId', $companyId)
            ->where('ssd.delete', 0)
            ->where('ss.delete', 0)
            ->tap(fn ($q) => $this->applySalesLocation($q, $branchId))
            ->groupBy('ssd.sparepartitemId')
            ->select(['ssd.sparepartitemId', DB::raw('SUM(ssd.quantity) as qtyOut')]);

        // OUT = Accessories Allot (sirf Head Office stock se)
        $allotSub = DB::table('accessoriesallot as aa')
            ->where('aa.companyId', $companyId)
            ->where('aa.delete', 0)
            ->where('aa.allotedStatus', 1)
            ->when($branchId !== 0, fn ($q) => $q->whereRaw('1 = 0'))
            ->groupBy('aa.sparepartitemId')
            ->select(['aa.sparepartitemId', DB::raw('COUNT(*) as qtyAllot')]);

        $baseQuery = DB::table('sparepartitem as ai')
            ->leftJoin('parttype as pt', 'ai.parttypeId', '=', 'pt.id')
            ->leftJoin('sparepartbrand as spb', 'ai.sparepartbrandId', '=', 'spb.id')
            ->leftJoinSub($inSub, 'pin', fn ($j) => $j->on('pin.sparepartitemId', '=', 'ai.id'))
            ->leftJoinSub($outSub, 'pout', fn ($j) => $j->on('pout.sparepartitemId', '=', 'ai.id'))
            ->leftJoinSub($allotSub, 'pal', fn ($j) => $j->on('pal.sparepartitemId', '=', 'ai.id'))
            ->where('ai.companyId', $companyId)
            ->where('ai.delete', 0)
            ->select([
                'ai.id',
                'ai.itemCategory',
                'ai.itemImage',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.unit',
                'ai.listofGroup',
                'pt.partTypeName',
                'spb.brandName',
                // CURRENT STOCK = IN - SALE - ALLOT
                DB::raw('(COALESCE(pin.qtyIn,0) - COALESCE(pout.qtyOut,0) - COALESCE(pal.qtyAllot,0)) as totalStock'),
            ]);

        if (in_array($category, ['Part', 'Accessories'], true)) {
            $baseQuery->where('ai.itemCategory', $category);
        }

        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('ai.itemName', 'like', "%{$search}%")
                ->orWhere('ai.HSNCode', 'like', "%{$search}%")
                ->orWhere('ai.unit', 'like', "%{$search}%")
                ->orWhere('ai.itemCategory', 'like', "%{$search}%")
                ->orWhere('ai.codeNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $data = $baseQuery
            ->orderBy('ai.itemName', 'asc')
            ->skip($start)
            ->take($length)
            ->get();

        foreach ($data as $row) {
            $row->totalStock  = (float) $row->totalStock + 0;
            $row->encryptedId = Crypt::encryptString((string) $row->id);
            $row->itemImage = $row->itemImage ? asset($row->itemImage) : '';
        }

        $recordsTotal = DB::table('sparepartitem')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->when(in_array($category, ['Part', 'Accessories'], true), fn ($q) => $q->where('itemCategory', $category))
            ->count();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    
    // ---------------- ITEM DETAILS (LEDGER) PAGE ----------------
    public function sparePartItemDetails($encryptedId)
    {
        try {
            $sparepartitemId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }
 
        $companyId = Session::get('company_id');

        $itemDetails = DB::table('sparepartitem')
            ->where('id', $sparepartitemId)
            ->where('companyId', $companyId)
            ->first(['id', 'itemName', 'codeNo', 'HSNCode', 'unit', 'itemCategory']);
 
        if (!$itemDetails) {
            abort(404, 'Item not found');
        }
 
        return view('mainbranch.spare_part_stock_report_details', compact('itemDetails', 'sparepartitemId'));
    }
 
    // ---------------- ITEM DETAILS (LEDGER) DATA ----------------
    public function sparePartStockReportDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = 0;
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $sparepartitemId = $request->sparepartitemId;
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 25);
        $draw   = (int) $request->input('draw', 1);

        if (!$sparepartitemId) {
            return response()->json(['error' => 'Item id required'], 422);
        }

        // 1) OPENING
        $opening = DB::table('sparepartpurchasedetails as spd')
            ->where('spd.sparepartitemId', $sparepartitemId)
            ->where('spd.companyId', $companyId)
            ->where('spd.delete', 0)
            ->where(function ($q) {
                $q->where('spd.sparepartpurchaseId', 0)->orWhereNull('spd.sparepartpurchaseId');
            })
            ->select([
                DB::raw("DATE(spd.created) as entryDate"),
                DB::raw("'Opening' as type"),
                DB::raw("'-' as partyName"),
                DB::raw("'-' as billNo"),
                DB::raw("NULL as itemType"),
                DB::raw("spd.quantity as qtyIn"),
                DB::raw("0 as qtyOut"),
                DB::raw("0 as billAmount"),
                DB::raw("spd.id as rowId"),
            ]);

        // 2) PURCHASE
        $purchase = DB::table('sparepartpurchasedetails as spd')
            ->join('sparepartpurchase as sp', 'sp.id', '=', 'spd.sparepartpurchaseId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'sp.useraccountId')
            ->where('spd.sparepartitemId', $sparepartitemId)
            ->where('spd.companyId', $companyId)
            ->where('spd.inWardStatus', 1)
            ->where('spd.delete', 0)
            ->where('sp.delete', 0)
            ->where('sp.branchId', $branchId)
            ->select([
                DB::raw("DATE(sp.date) as entryDate"),
                DB::raw("'Purchase' as type"),
                DB::raw("COALESCE(ua.accountName, '-') as partyName"),
                DB::raw("COALESCE(sp.billNo, '-') as billNo"),
                DB::raw("NULL as itemType"),
                DB::raw("spd.quantity as qtyIn"),
                DB::raw("0 as qtyOut"),
                DB::raw("spd.finalNetAmount as billAmount"),
                DB::raw("spd.id as rowId"),
            ]);

        // 3) SALE
        $sales = DB::table('sparepartsalesdetails as ssd')
            ->join('sparepartsales as ss', 'ss.id', '=', 'ssd.sparepartsalesId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'ss.useraccountId')
            ->where('ssd.sparepartitemId', $sparepartitemId)
            ->where('ssd.companyId', $companyId)
            ->where('ssd.delete', 0)
            ->where('ss.delete', 0)
            ->tap(fn ($q) => $this->applySalesLocation($q, $branchId))
            ->select([
                DB::raw("DATE(ss.date) as entryDate"),
                DB::raw("'Sale' as type"),
                DB::raw("COALESCE(ua.accountName, '-') as partyName"),
                DB::raw("COALESCE(ss.invoiceNo, '-') as billNo"),
                DB::raw("ssd.itemType as itemType"),
                DB::raw("0 as qtyIn"),
                DB::raw("ssd.quantity as qtyOut"),
                DB::raw("ssd.finalNetAmount as billAmount"),
                DB::raw("ssd.id as rowId"),
            ]);

        // 4) ALLOT (vehicle ke saath accessories allot)
        $allots = DB::table('accessoriesallot as aa')
            ->leftJoin('lead as l', 'l.id', '=', 'aa.leadId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('booking as b', function ($j) {
                $j->on('b.leadId', '=', 'l.id')->where('b.delete', 0);
            })
            ->where('aa.sparepartitemId', $sparepartitemId)
            ->where('aa.companyId', $companyId)
            ->where('aa.delete', 0)
            ->where('aa.allotedStatus', 1)
            ->when($branchId !== 0, fn ($q) => $q->whereRaw('1 = 0'))
            ->select([
                DB::raw("DATE(aa.updated) as entryDate"),
                DB::raw("'Allot' as type"),
                DB::raw("COALESCE(ua.accountName, '-') as partyName"),
                DB::raw("COALESCE(NULLIF(b.invoiceNo,''), l.quotationNo, '-') as billNo"),
                DB::raw("NULL as itemType"),
                DB::raw("0 as qtyIn"),
                DB::raw("1 as qtyOut"),
                DB::raw("aa.salesPrice as billAmount"),
                DB::raw("aa.id as rowId"),
            ]);

        $union = $opening->unionAll($purchase)->unionAll($sales)->unionAll($allots);

        $allRows = DB::query()
            ->fromSub($union, 'entries')
            ->orderBy('entryDate', 'asc')
            ->orderByRaw("FIELD(type, 'Opening', 'Purchase', 'Sale', 'Allot')")
            ->orderBy('rowId', 'asc')
            ->get();

        $runningBalance = 0;
        $formatted      = [];
        $totalPurchased = 0;
        $totalSold      = 0;
        $totalAllot     = 0;
        $totalFree = $totalPaid = $totalWarranty = 0;

        foreach ($allRows as $row) {
            $runningBalance += ($row->qtyIn - $row->qtyOut);
            $totalPurchased += $row->qtyIn;

            if ($row->type === 'Allot') {
                $totalAllot += $row->qtyOut;
            } else {
                $totalSold += $row->qtyOut;
            }

            $freeQty = $paidQty = $warrantyQty = 0;
            if ($row->type === 'Sale' && $row->qtyOut > 0) {
                $t = strtolower(trim((string) $row->itemType));
                if ($t === 'free')         $freeQty     = $row->qtyOut;
                elseif ($t === 'paid')     $paidQty     = $row->qtyOut;
                elseif ($t === 'warranty') $warrantyQty = $row->qtyOut;
            }
            $totalFree     += $freeQty;
            $totalPaid     += $paidQty;
            $totalWarranty += $warrantyQty;

            $qtySigned = $row->type === 'Opening'
                ? number_format($row->qtyIn, 2)
                : ($row->qtyIn > 0
                    ? '+' . number_format($row->qtyIn, 2)
                    : '-' . number_format($row->qtyOut, 2));

            $formatted[] = [
                'date'         => $row->type === 'Opening' ? '—' : Carbon::parse($row->entryDate)->format('d-m-Y'),
                'type'         => $row->type,
                'partyName'    => $row->partyName,
                'billNo'       => $row->billNo,
                'freeQty'      => $freeQty     > 0 ? number_format($freeQty, 2)     : '—',
                'paidQty'      => $paidQty     > 0 ? number_format($paidQty, 2)     : '—',
                'warrantyQty'  => $warrantyQty > 0 ? number_format($warrantyQty, 2) : '—',
                'qty'          => $qtySigned,
                'qtyPositive'  => $row->qtyIn > 0,
                'billAmount'   => $row->billAmount > 0 ? number_format($row->billAmount, 2) : '—',
                'currentStock' => number_format($runningBalance, 2),
            ];
        }

        $openingBalance  = $allRows->firstWhere('type', 'Opening')->qtyIn ?? 0;
        $recordsFiltered = count($formatted);
        $recordsTotal    = count($allRows);

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => array_slice($formatted, $start, $length),
            'openingStock'    => number_format($openingBalance, 2),
            'totalPurchased'  => number_format($totalPurchased, 2),
            'totalSold'       => number_format($totalSold, 2),
            'totalAllot'      => number_format($totalAllot, 2),
            'currentStock'    => number_format($runningBalance, 2),
            'totalFree'       => number_format($totalFree, 2),
            'totalPaid'       => number_format($totalPaid, 2),
            'totalWarranty'   => number_format($totalWarranty, 2),
            'totalEntries'    => $recordsFiltered,
        ]);
    }

    public function sparePartItemVariants($encryptedId)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
 
        try {
            $sparepartitemId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }
 
        $item = DB::table('sparepartitem')
            ->where('id', $sparepartitemId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first(['id', 'itemName', 'codeNo', 'variantId']);
 
        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }
 
        // variantId comma separated hoti hai (e.g. "3,7,12")
        $variantIds = array_filter(array_map('trim', explode(',', (string) $item->variantId)));
 
        $variants = [];
        if (!empty($variantIds)) {
            $variants = DB::table('variant as v')
                ->leftJoin('models as m', 'v.modelsId', '=', 'm.id')
                ->whereIn('v.id', $variantIds)
                ->where('v.companyId', $companyId)
                ->where('v.delete', 0)
                ->orderBy('m.modelName')
                ->orderBy('v.variantName')
                ->get([
                    'v.id',
                    'm.modelName',
                    'v.variantName',
                ]);
        }
 
        return response()->json([
            'itemName' => $item->itemName,
            'codeNo'   => $item->codeNo,
            'data'     => $variants,
        ]);
    }

    protected function applySalesLocation($q, int $branchId)
    {
        // Super Admin ki Branch-type sale: branchId = target branch (store ki aadat)
        $hoBranchSale = "(ss.saleType = 'Branch' AND ss.branchId = ss.partyBranchId)";

        if ($branchId === 0) {
            $q->where(function ($w) use ($hoBranchSale) {
                $w->where('ss.branchId', 0)->orWhereRaw($hoBranchSale);
            });
        } else {
            $q->where('ss.branchId', $branchId)->whereRaw("NOT $hoBranchSale");
        }
    }

    /** Item ka current stock = Opening/Purchase IN - Sale OUT - Allot */
    protected function itemStock(int $companyId, int $itemId, int $branchId = 0): float
    {
        $in = DB::table('sparepartpurchasedetails as spd')
            ->leftJoin('sparepartpurchase as sp', 'sp.id', '=', 'spd.sparepartpurchaseId')
            ->where('spd.companyId', $companyId)
            ->where('spd.sparepartitemId', $itemId)
            ->where('spd.delete', 0)
            ->where('spd.inWardStatus', 1)
            ->where(function ($q) use ($branchId) {
                $q->where(fn ($q2) => $q2->where('sp.delete', 0)->where('sp.branchId', $branchId));
                if ($branchId === 0) {
                    $q->orWhereNull('spd.sparepartpurchaseId')->orWhere('spd.sparepartpurchaseId', 0);
                }
            })
            ->sum('spd.quantity');

        $out = DB::table('sparepartsalesdetails as ssd')
            ->join('sparepartsales as ss', 'ss.id', '=', 'ssd.sparepartsalesId')
            ->where('ssd.companyId', $companyId)
            ->where('ssd.sparepartitemId', $itemId)
            ->where('ssd.delete', 0)
            ->where('ss.delete', 0)
            ->tap(fn ($q) => $this->applySalesLocation($q, $branchId))
            ->sum('ssd.quantity');

        $allot = $branchId === 0
            ? DB::table('accessoriesallot')
                ->where('companyId', $companyId)
                ->where('sparepartitemId', $itemId)
                ->where('delete', 0)
                ->where('allotedStatus', 1)
                ->count()
            : 0;

        return (float) $in - (float) $out - (float) $allot;
    }

    public function accessoriesAllotDetails($encryptedId)
    {
        try {
            $leadId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $accessoriesallotList = Accessoriesallot::leftJoin('sparepartitem', 'sparepartitem.id', '=', 'accessoriesallot.sparepartitemId')
            ->where('accessoriesallot.leadId', $leadId)
            ->where('accessoriesallot.companyId', $companyId)
            ->where('accessoriesallot.delete', 0)
            ->select([
                'accessoriesallot.id as accessoriesallotId',
                'accessoriesallot.taxSlab',
                'accessoriesallot.salesPrice',
                'accessoriesallot.allotedStatus',
                'sparepartitem.id',
                'sparepartitem.itemName',
                'sparepartitem.codeNo',
                'sparepartitem.HSNCode',
                'sparepartitem.unit',
                'sparepartitem.listofGroup',
            ])
            ->get()
            ->map(function ($r) use ($companyId) {
                // blade ko dikhane ke liye: abhi kitna stock bacha hai
                $r->availableStock = $r->id ? $this->itemStock($companyId, (int) $r->id) : 0;
                return $r;
            });

        return view('mainbranch.accessories_allot_details', compact('accessoriesallotList', 'leadId'));
    }

    public function accessoriesStockModalData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $itemId = (int) $request->accessoriesItemId;

        $itemStock = $this->itemStock($companyId, $itemId);

        if ($itemStock <= 0) {
            return response()->json(['data' => [], 'itemStock' => 0]);
        }

        $data = DB::table('sparepartpurchasedetails as ap')
            ->leftJoin('sparepartpurchase as sp', 'sp.id', '=', 'ap.sparepartpurchaseId')
            ->leftJoin('sparepartitem as ai', 'ai.id', '=', 'ap.sparepartitemId')
            ->where('ap.companyId', $companyId)
            ->where('ap.sparepartitemId', $itemId)
            ->where('ap.delete', 0)
            ->where('ap.inWardStatus', 1)
            ->where(function ($q) {
                // Head Office ki purchase ya opening stock
                $q->where(fn ($q2) => $q2->where('sp.delete', 0)->where('sp.branchId', 0))
                ->orWhereNull('ap.sparepartpurchaseId')
                ->orWhere('ap.sparepartpurchaseId', 0);
            })
            ->select([
                DB::raw("DATE_FORMAT(ap.inWardDate, '%d-%m-%Y') as inwardDate"),
                DB::raw("CASE WHEN COALESCE(ap.sparepartpurchaseId, 0) = 0 THEN 'OP.Stock' ELSE '-' END as type"),
                'ap.id',
                'ap.gstPercent',
                'ap.purchesePrice',
                'ap.salesPrice',
                'ap.quantity as currentStock',   // blade ke purane key ke liye
                'ai.calculatedSalesPrice',
            ])
            ->orderBy('ap.id', 'asc')
            ->get();

        return response()->json([
            'data'      => $data,
            'itemStock' => $itemStock,
        ]);
    }

    public function accessoriesRegisterData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        $baseQuery = DB::table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('company as com', function ($join) {
                $join->on('com.id', '=', 'b.createdBy')->where('b.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'b.createdBy')->whereIn('b.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'b.createdBy')
                    ->whereNotIn('b.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->leftJoin('accessoriesallot as aa', function ($join) {
                $join->on('aa.leadId', '=', 'l.id')->where('aa.delete', 0);
            })
            ->leftJoin('sparepartpurchasedetails as apd', 'apd.id', '=', 'aa.sparepartpurchasedetailsId')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->where('l.leadStatus', 'Accessories Alloted')
            ->whereNotNull('b.id')
            ->whereNotNull('b.accessoriesVSLNo')
            ->groupBy(
                'l.id',
                DB::raw('COALESCE(com.companyName, br.branchName, emp.name)'),
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'l.quotationNo',
                'pd.chassisNo',
                'b.accessoriesVSLNo',
                'b.invoiceNo',
                'b.createdType',
                'b.accessoriesVSLDate',
                'b.invoiceDate'
            )
            ->select([
                'l.id',
                DB::raw('COALESCE(com.companyName, br.branchName, emp.name) as createdByName'),
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'l.quotationNo',
                'pd.chassisNo',
                'b.accessoriesVSLNo',
                'b.invoiceNo',
                'b.createdType',
                DB::raw("DATE_FORMAT(b.accessoriesVSLDate, '%d-%m-%Y') as accessoriesVSLDate"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("IFNULL(SUM(aa.salesPrice - IFNULL(apd.purchesePrice, 0)), 0) as totalProfit"),
            ]);

        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%");
            });
        }

        // grouped query ka sahi count
        $recordsFiltered = DB::query()->fromSub($baseQuery, 'x')->count();

        $data = $baseQuery->orderBy('l.id', 'desc')->skip($start)->take($length)->get();

        foreach ($data as $row) {
            $row->encryptedId = Crypt::encryptString((string) $row->id);
        }

        $recordsTotal = DB::table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('leadStatus', 'Accessories Alloted')
            ->count();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    public function accessoriesAllotView(Request $request)
    {
        try {
            $leadId = (int) Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            return response()->json(['data' => []]);
        }

        $companyId = Session::get('company_id');

        $data = DB::table('accessoriesallot as a')
            ->leftJoin('sparepartitem as ai', 'ai.id', '=', 'a.sparepartitemId')
            ->leftJoin('sparepartpurchasedetails as apd', 'apd.id', '=', 'a.sparepartpurchasedetailsId')
            ->leftJoin('sparepartpurchase as ap', 'ap.id', '=', 'apd.sparepartpurchaseId')
            ->where('a.leadId', $leadId)
            ->where('a.companyId', $companyId)
            ->where('a.delete', 0)
            ->select([
                'a.id',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'a.taxSlab',
                'a.salesPrice',
                'a.verify',
                'apd.purchesePrice',
                DB::raw("DATE_FORMAT(ap.purchaseDate, '%d-%m-%Y') as purchaseDate"),
            ])
            ->get();

        return response()->json(['data' => $data]);
    }

}