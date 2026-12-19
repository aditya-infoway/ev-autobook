<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Helpers\ImageUploader;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Payment;
use App\Models\PurchaseDetail;
use App\Models\Scheme;
use App\Models\Stocktransfer;
use App\Models\Stocktransferdetails;
use App\Models\Subdealervariant;
use App\Models\Subdealervarianthistory;
use App\Models\UserCompany;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class VehicleStockTransferController extends Controller
{

    public function index()
    {
        return view('mainbranch.vehicle_stock_transfer');
    }

    public function add(){
        $companyId = Session::get('company_id');

        $branchs = Branch::where('companyId', $companyId)
            ->where('branchCategory', 'Sub Branch')
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $purchasedetailsList = PurchaseDetail::leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->where('purchasedetails.companyId', $companyId)
            ->where('purchasedetails.delete', 0)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.stockActive', 1)
            ->where('purchasedetails.isBooked', 0)
            ->where('purchasedetails.branchId', 0)
            ->where('purchasedetails.stockTransferVerify', 0)
            ->get([
                'purchasedetails.id', 
                'purchasedetails.chassisNo', 
                'purchasedetails.batteryNo', 
                'purchasedetails.keyNo', 
                'purchasedetails.motorNo', 
                'purchasedetails.inWardDate'
            ]);

        $stockTransferCode = $this->vehicleStockTrasferCodeGenerate($companyId);

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        return view('mainbranch.vehicle_stock_transfer_entry', compact('branchs','purchasedetailsList','stockTransferCode','usercompany'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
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
        $total = DB::table('stocktransfer')
            ->where('companyId', $companyId)
            ->where('fromBranchId', 0)
            ->where('delete', 0)
            ->count();


        $companyName = optional(UserCompany::where('companyId', $companyId)->first())->companyName ?? 'Main Branch';
        $mainLabel   = $companyName;

        $applySearch = function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('fb.branchName', 'like', "%{$search}%")
                ->orWhere('fb.branchCode', 'like', "%{$search}%")
                ->orWhere('tb.branchName', 'like', "%{$search}%")
                ->orWhere('tb.branchCode', 'like', "%{$search}%")
                ->orWhere('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('st.entryDate', 'like', "%{$search}%")
                ->orWhere('st.date', 'like', "%{$search}%");
            });
        };

        /* 2) FILTERED COUNT */
        $filteredQuery = DB::table('stocktransfer as st')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->where('st.companyId', $companyId)
            ->where('st.fromBranchId', 0)
            ->where('st.delete', 0);

        if ($search !== '') $applySearch($filteredQuery);
        $recordsFiltered = $filteredQuery->count();

        /* 3) DATA QUERY */
        $dataQuery = DB::table('stocktransfer as st')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->leftJoin('useraccount as tua', 'tb.useraccountId', '=', 'tua.id')
            ->leftJoin('stocktransferdetails as std', function ($join) {
                $join->on('std.stocktransferId', '=', 'st.id')->where('std.delete', 0);
            })
            ->leftJoin('company as com', function ($join) {
                $join->on('com.id', '=', 'st.createdBy')->where('st.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'st.createdBy')->whereIn('st.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'st.createdBy')->whereNotIn('st.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'st.id', 'st.fromBranchId', 'st.toBranchId',
                'fb.branchName as fromBranchName', 'fb.branchCode as fromBranchCode',
                'tb.branchName as toBranchName',   'tb.branchCode as toBranchCode',
                'tua.accountName', 'tua.mobileNo',
                'st.stockTransferCode', 'st.totalValue', 'st.gstAmount', 'st.groundTotal', 'st.createdType',
                DB::raw('COUNT(std.id) as qtyTotal'),
                DB::raw('SUM(CASE WHEN std.superAdminVerify = 1 THEN 1 ELSE 0 END) as verifiedQty'),
                DB::raw('SUM(CASE WHEN std.superAdminVerify = 0 THEN 1 ELSE 0 END) as pendingQty'),
                DB::raw('SUM(CASE WHEN std.superAdminVerify = 2 THEN 1 ELSE 0 END) as rejectedQty'),
                DB::raw("DATE_FORMAT(st.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(st.entryDate, '%d-%m-%Y') as entryDate"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
            ])
            ->where('st.companyId', $companyId)
            ->where('st.fromBranchId', 0)
            ->where('st.delete', 0)
            ->groupBy(
                'st.id', 'st.fromBranchId', 'st.toBranchId',
                'fb.branchName', 'fb.branchCode', 'tb.branchName', 'tb.branchCode',
                'tua.accountName', 'tua.mobileNo',
                'st.stockTransferCode', 'st.totalValue', 'st.gstAmount', 'st.groundTotal', 'st.createdType',
                'st.date', 'st.entryDate', 'com.companyName', 'br.branchName', 'emp.name'
            );

        if ($search !== '') $applySearch($dataQuery);

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            2  => 'st.stockTransferCode',
            3  => 'st.date',
            4  => 'st.entryDate',
            5  => 'fb.branchName',
            6  => 'fb.branchCode',
            7  => 'tb.branchName',
            8  => 'tb.branchCode',
            9  => 'tua.accountName',
            11 => 'qtyTotal',
            12 => 'st.totalValue',
            13 => 'st.gstAmount',
            14 => 'st.groundTotal',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'st.id';

        $rows = $dataQuery->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        /* format result */
        $data = $rows->map(function ($r) use ($companyName, $mainLabel) {
            $fromMain = ((int)$r->fromBranchId === 0);
            $toMain   = ((int)$r->toBranchId === 0);

            $qty      = (int)$r->qtyTotal;
            $isLocked = $qty > 0 && (int)$r->pendingQty === 0;
            $status   = !$isLocked ? 'Pending' : (((int)$r->rejectedQty === $qty) ? 'Rejected' : 'Complete');

            return [
                'id'                => $r->id,
                'encrypted_id'      => Crypt::encryptString((string)$r->id),
                'fromBranchName'    => $fromMain ? $mainLabel : $r->fromBranchName,
                'fromBranchCode'    => $fromMain ? 'MAIN'     : $r->fromBranchCode,
                'toBranchName'      => $toMain ? $mainLabel : $r->toBranchName,
                'toBranchCode'      => $toMain ? 'MAIN'     : $r->toBranchCode,
                'accountName'       => $toMain ? $companyName : $r->accountName,
                'mobileNo'          => $toMain ? '-' : $r->mobileNo,
                'stockTransferCode' => $r->stockTransferCode,
                'date'              => $r->date,
                'entryDate'         => $r->entryDate,
                'qtyTotal'          => $r->qtyTotal,
                'totalValue'        => $r->totalValue,
                'gstAmount'         => $r->gstAmount,
                'groundTotal'       => $r->groundTotal,
                'createdType'       => $r->createdType,
                'createdByName'     => $r->createdByName,
                'status'            => $status,
                'isLocked'          => $isLocked,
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

            $companyId     = Session::get('company_id');
            $companyyearId = Session::get('companyyearId');
            $branchId      = Session::get('branchId');

            // -------------------------
            // 1. VALIDATION
            // -------------------------
            $request->validate([
                'branchId'                       => 'required|integer',
                'stockTransferCode'              => 'required',
                'items'                          => 'required|array|min:1',
                'items.*.purchasedetailsId'      => 'required',
                'items.*.chassisNo'              => 'required',
                'items.*.batteryNo'              => 'required',
            ]);

            // -------------------------
            // DATE FORMAT
            // -------------------------
            $parseDate = function($date) {
                return $date ? \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d') : null;
            };

            // -------------------------
            // BASE64 IMAGE SAVE FUNCTION  ← foreach ke BAHAR
            // -------------------------
            $uploadBase64Image = function($base64String, $oldFile = null) {
                if (!$base64String) return $oldFile;

                if ($oldFile) {
                    ImageUploader::delete('upload/vehicle_purchase/' . $oldFile);
                }

                return ImageUploader::storeBase64($base64String, 'upload/vehicle_purchase', 'st');
            };

            // -------------------------
            // 2. INSERT stocktransfer
            // -------------------------
            $stocktransfer = Stocktransfer::create([
                'companyId'         => $companyId,
                'companyyearId'     => $companyyearId,
                'entryDate'         => date('Y-m-d'),
                'date'              => $parseDate($request->date ?? null),
                'stockTransferCode' => $request->stockTransferCode,
                'fromBranchId'      => 0,
                'toBranchId'        => $request->branchId,
                'terms'             => $request->terms,
                'totalValue'        => $request->totalValue ?? 0,
                'gstAmount'         => $request->gstAmount ?? 0,
                'cgstAmount'        => $request->cgstAmount ?? 0,
                'sgstAmount'        => $request->sgstAmount ?? 0,
                'igstAmount'        => $request->igstAmount ?? 0,
                'actualGroundTotal' => $request->actualGroundTotal ?? 0,
                'groundTotal'       => $request->groundTotal ?? 0,
                'createdBy'         => $branchId,
                'createdType'       => 'Main Branch',
            ]);

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            $imageFields = [
                'chassisImage', 'batteryImage', 'motorImage', 'chargerImage', 'keyImage',
                'leftImage', 'rightImage', 'topImage', 'bottomImage',
                'metinImage', 'guardsImage', 'mirrorImage', 'warrantyBookImage',
                'toolKitImage', 'lediseFootRestImage', 'odoMeterImage', 'manualImage'
            ];

            foreach ($request->items as $index => $row) {

                // ── Base64 images save karo ─────────────────
                $imagePaths = [];
                foreach ($imageFields as $field) {
                    $base64Key = $field . '_base64';
                    if (!empty($row[$base64Key])) {
                        $imagePaths[$field] = $uploadBase64Image($row[$base64Key]);
                    }
                }

                // ── Record insert karo ──────────────────────
                Stocktransferdetails::create([
                    'companyId'                 => $companyId,
                    'stocktransferId'           => $stocktransfer->id,
                    'purchasedetailsId'         => $row['purchasedetailsId'],
                    'dealerPrice'               => $row['dealerPrice'],
                    'exShowroomPrice'           => $row['exShowroomPrice'],
                    'exShowroomPriceTax'        => $row['exShowroomPriceTax'],
                    'insurance'                 => $row['insurance'],
                    'roadSideAssistance'        => $row['roadSideAssistance'],
                    'roadSideAssistanceTax'     => $row['roadSideAssistanceTax'],
                    'exWarranty3_2'             => $row['exWarranty3_2'],
                    'exWarranty3_2Tax'          => $row['exWarranty3_2Tax'],
                    'hypothecationCharge'       => $row['hypothecationCharge'],
                    'RTORegistrationCharge'     => $row['RTORegistrationCharge'],
                    'RTORegistrationChargeTax'  => $row['RTORegistrationChargeTax'],
                    'hsrpCharge'                => $row['hsrpCharge'],
                    'hsrpChargeTax'             => $row['hsrpChargeTax'],
                    'pdi'                       => $row['pdi'],
                    'pdiTax'                    => $row['pdiTax'],
                    'transportCharge'           => $row['transportCharge'],

                    'subsidy' => $row['subsidy'] ?? 0,
                    'exShowroomPriceSchemeId'  => $row['exShowroomPriceSchemeId']  ?? 0,
                    'exShowroomPriceDiscount'  => $row['exShowroomPriceDiscount']  ?? 0,
                    'exShowroomPriceGstAmount' => $row['exShowroomPriceGstAmount'] ?? 0,
                    'exShowroomPriceAmount'    => $row['exShowroomPriceAmount']    ?? 0,
                    'insuranceSchemeId'  => $row['insuranceSchemeId']  ?? 0,
                    'insuranceDiscount'  => $row['insuranceDiscount']  ?? 0,
                    'insuranceGstAmount' => $row['insuranceGstAmount'] ?? 0,
                    'insuranceAmount'    => $row['insuranceAmount']    ?? 0,
                    'roadSideAssistanceSchemeId'  => $row['roadSideAssistanceSchemeId']  ?? 0,
                    'roadSideAssistanceDiscount'  => $row['roadSideAssistanceDiscount']  ?? 0,
                    'roadSideAssistanceGstAmount' => $row['roadSideAssistanceGstAmount'] ?? 0,
                    'roadSideAssistanceAmount'    => $row['roadSideAssistanceAmount']    ?? 0,
                    'RTORegistrationChargeSchemeId'  => $row['RTORegistrationChargeSchemeId']  ?? 0,
                    'RTORegistrationChargeDiscount'  => $row['RTORegistrationChargeDiscount']  ?? 0,
                    'RTORegistrationChargeGstAmount' => $row['RTORegistrationChargeGstAmount'] ?? 0,
                    'RTORegistrationChargeAmount'    => $row['RTORegistrationChargeAmount']    ?? 0,
                    'pdiSchemeId'  => $row['pdiSchemeId']  ?? 0,
                    'pdiDiscount'  => $row['pdiDiscount']  ?? 0,
                    'pdiGstAmount' => $row['pdiGstAmount'] ?? 0,
                    'pdiAmount'    => $row['pdiAmount']    ?? 0,
                    'exWarranty3_2SchemeId'  => $row['exWarranty3_2SchemeId']  ?? 0,
                    'exWarranty3_2Discount'  => $row['exWarranty3_2Discount']  ?? 0,
                    'exWarranty3_2GstAmount' => $row['exWarranty3_2GstAmount'] ?? 0,
                    'exWarranty3_2Amount'    => $row['exWarranty3_2Amount']    ?? 0,
                    'hypothecationChargeSchemeId'  => $row['hypothecationChargeSchemeId']  ?? 0,
                    'hypothecationChargeDiscount'  => $row['hypothecationChargeDiscount']  ?? 0,
                    'hypothecationChargeGstAmount' => $row['hypothecationChargeGstAmount'] ?? 0,
                    'hypothecationChargeAmount'    => $row['hypothecationChargeAmount']    ?? 0,
                    'hsrpChargeSchemeId'  => $row['hsrpChargeSchemeId']  ?? 0,
                    'hsrpChargeDiscount'  => $row['hsrpChargeDiscount']  ?? 0,
                    'hsrpChargeGstAmount' => $row['hsrpChargeGstAmount'] ?? 0,
                    'hsrpChargeAmount'    => $row['hsrpChargeAmount']    ?? 0,

                    'insuranceActive'             => $row['insuranceActive']             ?? 1,
                    'roadSideAssistanceActive'    => $row['roadSideAssistanceActive']    ?? 1,
                    'RTORegistrationChargeActive' => $row['RTORegistrationChargeActive'] ?? 1,
                    'pdiActive'                   => $row['pdiActive']                   ?? 1,
                    'exWarranty3_2Active'         => $row['exWarranty3_2Active']         ?? 1,
                    'hypothecationChargeActive'   => $row['hypothecationChargeActive']   ?? 1,
                    'hsrpChargeActive'            => $row['hsrpChargeActive']            ?? 1,

                    'chassisNo'                 => $row['chassisNo'],
                    'batteryNo'                 => $row['batteryNo'],
                    'mfgBatchDate'              => $parseDate($row['mfgBatchDate'] ?? null),
                    'keyNo'                     => $row['keyNo'] ?? null,
                    'motorNo'                   => $row['motorNo'] ?? null,
                    'chargerNo'                 => $row['chargerNo'] ?? null,
                    'batchNumber'               => $row['batchNumber'] ?? null,
                    'grnRecordDate'             => $parseDate($row['grnRecordDate'] ?? null),
                    'metin'                     => $row['metin'] ?? null,
                    'guards'                    => $row['guards'] ?? null,
                    'mirror'                    => $row['mirror'] ?? null,
                    'warrantyBook'              => $row['warrantyBook'] ?? null,
                    'toolKit'                   => $row['toolKit'] ?? null,
                    'lediseFootRest'            => $row['lediseFootRest'] ?? null,
                    'odoMeter'                  => $row['odoMeter'] ?? null,
                    'manual'                    => $row['manual'] ?? null,

                    // IMAGES
                    'chassisImage'        => $imagePaths['chassisImage'] ?? null,
                    'batteryImage'        => $imagePaths['batteryImage'] ?? null,
                    'motorImage'          => $imagePaths['motorImage'] ?? null,
                    'chargerImage'        => $imagePaths['chargerImage'] ?? null,
                    'keyImage'            => $imagePaths['keyImage'] ?? null,
                    'leftImage'           => $imagePaths['leftImage'] ?? null,
                    'rightImage'          => $imagePaths['rightImage'] ?? null,
                    'topImage'            => $imagePaths['topImage'] ?? null,
                    'bottomImage'         => $imagePaths['bottomImage'] ?? null,
                    'metinImage'          => $imagePaths['metinImage'] ?? null,
                    'guardsImage'         => $imagePaths['guardsImage'] ?? null,
                    'mirrorImage'         => $imagePaths['mirrorImage'] ?? null,
                    'warrantyBookImage'   => $imagePaths['warrantyBookImage'] ?? null,
                    'toolKitImage'        => $imagePaths['toolKitImage'] ?? null,
                    'lediseFootRestImage' => $imagePaths['lediseFootRestImage'] ?? null,
                    'odoMeterImage'       => $imagePaths['odoMeterImage'] ?? null,
                    'manualImage'         => $imagePaths['manualImage'] ?? null,
                ]);

                // ── purchasedetails branch update ───────────
                DB::table('purchasedetails')
                    ->where('id', $row['purchasedetailsId'])
                    ->update([
                        'branchId' => $request->branchId,
                        'stockTransferVerify' => 1,
                        'inWardStatus' => 0
                    ]);
            }

            $branch = Branch::where('branch.id', $request->branchId)
            ->where('branch.companyId', $companyId)
            ->where('branch.delete', false)
            ->first();

            $useraccountDetails = Useraccount::where('id', $branch->useraccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms = $request->terms;
            if($terms == 'Credit'){
                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'stocktransferId' => $stocktransfer->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $branch->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'Stock Transfer',
                    'voucherType' => 'STOCK TRANSFER',
                    'paymentCollectedByModules' => 'ST',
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
                    'stocktransferId' => $stocktransfer->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $branch->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'Stock Transfer',
                    'voucherType' => 'STOCK TRANSFER',
                    'paymentCollectedByModules' => 'ST',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'CR');

                $unicode = $this->generateCashReceiptCode($companyId);
                $voucherType = 'CASH RECEIPT';
                $paymentCollectedByModules = 'STCR';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'stocktransferId' => $stocktransfer->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $branch->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'Stock Transfer',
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
                    'stocktransferId' => $stocktransfer->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $branch->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'Stock Transfer',
                    'voucherType' => 'STOCK TRANSFER',
                    'paymentCollectedByModules' => 'ST',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'CR');

                $voucherType = 'BANK RECEIPT';
                $paymentCollectedByModules = 'STBR';
                $unicode = $this->generateBankReceiptCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'stocktransferId' => $stocktransfer->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $branch->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'Stock Transfer',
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

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Stock transfer successfully!',
                'id'      => $stocktransfer->id
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getItems($encId)
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return response()->json(['data' => []]);
        }

        $items = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select(
                'std.*',
                'vi.itemName',
                'vi.codeNo as itemCode',
                'm.modelName',
                'v.variantName',
                'c.colourName'
            )
            ->where('std.stocktransferId', $id)
            ->get();

        return response()->json(['data' => $items]);
    }

    public function verifyItem($encId)
    {
        try { $id = Crypt::decryptString($encId); }
        catch (\Exception $e) { return response()->json(['status' => false, 'message' => 'Invalid id'], 404); }

        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $detail = Stocktransferdetails::where('id', $id)
            ->where('companyId', $companyId)->where('delete', 0)->first();

        if (!$detail) return response()->json(['status' => false, 'message' => 'Item not found'], 404);
        if ($detail->superAdminVerify == 1) return response()->json(['status' => false, 'message' => 'Already verified'], 422);
        if ($detail->superAdminVerify == 2) return response()->json(['status' => false, 'message' => 'Already rejected'], 422);

        DB::transaction(function () use ($detail, $branchId) {
            $detail->update([
                'superAdminVerify'  => 1,
                'stockApprovalBy'   => $branchId,
                'stockApprovalType' => 'Main Branch',
                'stockApprovalTime' => now()
            ]);

            $transfer = Stocktransfer::find($detail->stocktransferId);

            // destination = Main Branch => koi branch verify nahi karegi, yahin stock inward kar do
            if ($transfer && (int)$transfer->toBranchId === 0) {
                $detail->update(['isVerify' => 1]);

                $copy = [
                    'chassisNo','batteryNo','keyNo','motorNo','chargerNo','mfgBatchDate','batchNumber','grnRecordDate',
                    'metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual',
                    'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
                    'leftImage','rightImage','topImage','bottomImage',
                    'metinImage','guardsImage','mirrorImage','warrantyBookImage',
                    'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage',
                ];

                DB::table('purchasedetails')
                    ->where('id', $detail->purchasedetailsId)
                    ->update($detail->only($copy) + [
                        'branchId' => 0, 'stockTransferVerify' => 2, 'inWardStatus' => 1,
                    ]);
            }
        });

        return response()->json(['status' => true, 'message' => 'Stock verified successfully']);
    }

    public function rejectItem(Request $request, $encId)
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $request->validate([
            'reason' => 'required|string|max:500',
        ], [
            'reason.required' => 'Please enter reject reason',
        ]);

        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $detail = Stocktransferdetails::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$detail) {
            return response()->json(['status' => false, 'message' => 'Item not found'], 404);
        }
        if ((int)$detail->superAdminVerify === 1) {
            return response()->json(['status' => false, 'message' => 'Already verified, cannot reject'], 422);
        }
        if ((int)$detail->superAdminVerify === 2) {
            return response()->json(['status' => false, 'message' => 'Already rejected'], 422);
        }

        try {
            DB::transaction(function () use ($detail, $request, $companyId, $branchId) {

                // 1) Item ko reject mark karo
                $detail->update([
                    'superAdminVerify' => 2,
                    'rejectReason'     => trim($request->reason),
                    'rejectDate'       => now(),
                    'rejectedBy'       => $branchId,
                    'rejectedType'     => 'Main Branch',
                ]);

                // 2) Stock wapas main stock me
                DB::table('purchasedetails')
                    ->where('id', $detail->purchasedetailsId)
                    ->update([
                        'branchId'            => 0,
                        'stockTransferVerify' => 0,
                        'inWardStatus'        => 1,
                    ]);

                // 3) Transfer totals dobara calculate (rejected items ke bina)
                $transfer = Stocktransfer::where('id', $detail->stocktransferId)
                    ->where('companyId', $companyId)
                    ->firstOrFail();

                $charges = ['exShowroomPrice','insurance','roadSideAssistance','exWarranty3_2',
                            'hypothecationCharge','RTORegistrationCharge','pdi','hsrpCharge'];

                $sumAmount = 0;
                $sumGst    = 0;
                $remaining = Stocktransferdetails::where('stocktransferId', $transfer->id)
                    ->where('delete', 0)
                    ->where('superAdminVerify', '!=', 2)
                    ->get();

                foreach ($remaining as $d) {
                    foreach ($charges as $k) {
                        $sumAmount += (float)$d->{$k . 'Amount'};
                        $sumGst    += (float)$d->{$k . 'GstAmount'};
                    }
                    $sumAmount += (float)$d->transportCharge;
                }

                $newTotal = round($sumAmount);
                $oldTotal = (float)$transfer->groundTotal;
                $diff     = $newTotal - $oldTotal;   // reject par hamesha <= 0

                // 4) Payment + branch ledger balance adjust
                // if ($diff != 0) {
                //     $receiptVerified = Payment::where('stocktransferId', $transfer->id)
                //         ->where('voucherType', '!=', 'STOCK TRANSFER')
                //         ->where('verifyStatus', 'Verified')
                //         ->exists();

                //     if ($receiptVerified) {
                //         throw new Exception('Receipt is already verified, so this item cannot be rejected.');
                //     }

                //     Payment::where('stocktransferId', $transfer->id)->update(['amount' => $newTotal]);

                //     $branch = Branch::where('id', $transfer->toBranchId)
                //         ->where('companyId', $companyId)
                //         ->first();

                //     if ($branch && $branch->useraccountId) {
                //         $useraccount = Useraccount::where('id', $branch->useraccountId)
                //             ->where('companyId', $companyId)
                //             ->first();

                //         // store() me CR se balance badha tha, ab wahi kam karna hai
                //         if ($useraccount) {
                //             $useraccount->updateBalance(abs($diff), 'DR');
                //         }
                //     }
                // }

                $isSame = (float)$transfer->igstAmount <= 0;

                $transfer->update([
                    'totalValue'        => round($sumAmount - $sumGst, 2),
                    'gstAmount'         => round($sumGst, 2),
                    'cgstAmount'        => $isSame ? round($sumGst / 2, 2) : 0,
                    'sgstAmount'        => $isSame ? round($sumGst / 2, 2) : 0,
                    'igstAmount'        => $isSame ? 0 : round($sumGst, 2),
                    'actualGroundTotal' => round($sumAmount, 2),
                    'groundTotal'       => $newTotal,
                ]);
            });
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['status' => true, 'message' => 'Stock rejected successfully']);
    }

    public function rejectReport()
    {
        return view('mainbranch.stock_reject_report');
    }

    public function rejectReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int)$request->input('draw', 1);
        $start  = max(0, (int)$request->input('start', 0));
        $length = max(1, (int)$request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $companyName = optional(UserCompany::where('companyId', $companyId)->first())->companyName ?? 'Main Branch';

        $base = DB::table('stocktransferdetails as std')
            ->join('stocktransfer as st', 'st.id', '=', 'std.stocktransferId')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->leftJoin('useraccount as tua', 'tb.useraccountId', '=', 'tua.id')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->leftJoin('company as com', 'com.id', '=', 'std.rejectedBy')
            ->where('st.companyId', $companyId)
            ->where('st.delete', 0)
            ->where('std.delete', 0)
            ->where('std.superAdminVerify', 2);

        $total = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('tb.branchName', 'like', "%{$search}%")
                ->orWhere('tb.branchCode', 'like', "%{$search}%")
                ->orWhere('tua.accountName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('std.chassisNo', 'like', "%{$search}%")
                ->orWhere('std.batteryNo', 'like', "%{$search}%")
                ->orWhere('std.motorNo', 'like', "%{$search}%")
                ->orWhere('std.rejectReason', 'like', "%{$search}%");
            });
        }

        $filtered = (clone $base)->count();

        $rows = $base->select([
                'std.id',
                'st.id as transferId',
                'st.stockTransferCode',
                'st.fromBranchId',
                'fb.branchName as fromBranchName',
                'tb.branchName as toBranchName',
                'tb.branchCode as toBranchCode',
                'tua.accountName',
                'tua.mobileNo',
                'vi.itemName',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'std.chassisNo',
                'std.batteryNo',
                'std.motorNo',
                'std.dealerPrice',
                'std.rejectReason',
                'com.companyName as rejectedByName',
                DB::raw("DATE_FORMAT(st.date, '%d-%m-%Y') as transferDate"),
                DB::raw("DATE_FORMAT(std.rejectDate, '%d-%m-%Y %h:%i %p') as rejectDate"),
            ])
            ->orderBy('std.rejectDate', 'desc')
            ->orderBy('std.id', 'desc')
            ->offset($start)->limit($length)
            ->get();

        $data = $rows->map(function ($r) use ($companyName) {
            return [
                'id'                => $r->id,
                'encrypted_id'      => Crypt::encryptString((string)$r->transferId),
                'stockTransferCode' => $r->stockTransferCode,
                'transferDate'      => $r->transferDate,
                'rejectDate'        => $r->rejectDate,
                'fromBranchName'    => ((int)$r->fromBranchId === 0) ? $companyName : $r->fromBranchName,
                'toBranchName'      => $r->toBranchName,
                'toBranchCode'      => $r->toBranchCode,
                'accountName'       => $r->accountName ?? '-',
                'mobileNo'          => $r->mobileNo ?? '-',
                'itemName'          => $r->itemName,
                'modelName'         => $r->modelName,
                'variantName'       => $r->variantName,
                'colourName'        => $r->colourName,
                'chassisNo'         => $r->chassisNo,
                'batteryNo'         => $r->batteryNo,
                'motorNo'           => $r->motorNo,
                'dealerPrice'       => number_format((float)$r->dealerPrice, 2),
                'rejectReason'      => $r->rejectReason,
                'rejectedByName'    => $r->rejectedByName ?? '-',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function getStockTransferDetails($id)
    {
        $companyId = Session::get('company_id');

        $stocktransfer = Stocktransfer::find($id);

        $branch = Branch::where('branch.id', $stocktransfer->toBranchId)
            ->where('branch.companyId', $companyId)
            ->where('branch.delete', false)
            ->first();

        return response()->json([
            'useraccountId' => $branch->useraccountId ?? null,
        ]);
    }

    public function show(Request $request, $encId)   // <-- Request add kiya
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId = Session::get('company_id');

        $transfer = DB::table('stocktransfer as st')
            ->leftJoin('branch as b', 'st.toBranchId', '=', 'b.id')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->select('st.*', 'b.branchName', 'b.branchCode', 'ua.accountName', 'ua.mobileNo', 'b.address1')
            ->where('st.id', $id)
            ->first();

        if (!$transfer) abort(404);

        $items = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select(
                'std.*',
                'vi.itemName',
                'vi.codeNo as itemCode',
                'm.modelName',
                'v.variantName',
                'c.colourName'
            )
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0)
            ->get();

        $encryptedId = $encId;

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        // ── Back button URL (kaha se aaya uske hisaab se) ──
        $backUrl = route('main-branch.vehicle-stock-transfer');   // default: stock transfer list

        if ($request->query('from') === 'branch-ledger') {
            $encBranch = $request->query('branch');

            try {
                // branch id valid hai ya nahi check karo
                $branchId = (int) Crypt::decryptString($encBranch);

                $backUrl = route('branch-ladger.details', $encBranch);
                // date range wapas bhejna ho to ye bhi laga sakte ho:
                // . '?from=' . ... . '&to=' . ...
            } catch (\Exception $e) {
                // invalid branch -> branch ledger list
                $backUrl = route('main-branch.branch-ladger.index');
            }
        }

        return view('mainbranch.vehicle_stock_transfer_view', compact(
            'transfer', 'items', 'encryptedId', 'usercompany', 'backUrl'
        ));
    }

    private array $stImageFields = [
        'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
        'leftImage','rightImage','topImage','bottomImage',
        'metinImage','guardsImage','mirrorImage','warrantyBookImage',
        'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'
    ];
    
    public function edit($encId)
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }
    
        $companyId = Session::get('company_id');
    
        $transfer = Stocktransfer::where('id', $id)
            ->where('companyId', $companyId)
            ->where('fromBranchId', 0)
            ->where('delete', 0)
            ->firstOrFail();
    
        $details = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select('std.*', 'vi.itemName', 'vi.codeNo as itemCode', 'm.modelName', 'v.variantName', 'c.colourName')
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0)
            ->where('std.superAdminVerify', '!=', 2)
            ->orderBy('std.id')
            ->get();
    
        // saare items verify ho chuke hain to edit allowed nahi
        if ($details->count() > 0 && $details->where('superAdminVerify', 0)->count() === 0) {
            return redirect()->route('vehicle-stock-transfer')
                ->with('error', 'All items are verified. Edit is not allowed.');
        }
    
        $imageFields = $this->stImageFields;
    
        $existingItems = $details->map(function ($d) use ($imageFields) {
            $arr = (array) $d;
            $arr['detailId'] = $d->id;
            $arr['locked']   = ((int)$d->superAdminVerify === 1);
            $arr['images']   = collect($imageFields)
                ->mapWithKeys(fn($f) => [$f => $d->$f])
                ->filter()
                ->all();
            foreach (['mfgBatchDate', 'grnRecordDate'] as $f) {
                $arr[$f] = $d->$f ? Carbon::parse($d->$f)->format('d-m-Y') : '';
            }
            return $arr;
        })->values();
    
        $branchs = Branch::where('companyId', $companyId)
            ->where('branchCategory', 'Sub Branch')
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();
    
        $purchasedetailsList = PurchaseDetail::leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->where('purchasedetails.companyId', $companyId)
            ->where('purchasedetails.delete', 0)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.stockActive', 1)
            ->where('purchasedetails.isBooked', 0)
            ->where('purchasedetails.branchId', 0)
            ->where('purchasedetails.stockTransferVerify', 0)
            ->get([
                'purchasedetails.id',
                'purchasedetails.chassisNo',
                'purchasedetails.batteryNo',
                'purchasedetails.keyNo',
                'purchasedetails.motorNo',
                'purchasedetails.inWardDate'
            ]);
    
        $usercompany = UserCompany::where('companyId', $companyId)->first();
        $encryptedId = $encId;
    
        return view('mainbranch.vehicle_stock_transfer_edit',
            compact('transfer', 'existingItems', 'branchs', 'purchasedetailsList', 'usercompany', 'encryptedId'));
    }
    
    public function update(Request $request, $encId)
    {
        DB::beginTransaction();
    
        try {
            $id        = Crypt::decryptString($encId);
            $companyId = Session::get('company_id');
    
            $request->validate([
                'items'                     => 'required|array|min:1',
                'items.*.purchasedetailsId' => 'required',
                'items.*.chassisNo'         => 'required',
                'items.*.batteryNo'         => 'required',
            ]);
    
            $stocktransfer = Stocktransfer::where('id', $id)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->firstOrFail();
    
            $existing = Stocktransferdetails::where('stocktransferId', $id)
                ->where('delete', 0)
                ->where('superAdminVerify', '!=', 2)
                ->get()
                ->keyBy('id');
    
            if ($existing->count() > 0 && $existing->where('superAdminVerify', 0)->count() === 0) {
                throw new Exception('All items are verified. Edit is not allowed.');
            }
    
            $parseDate = fn($date) => $date ? Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d') : null;
    
            $accessories = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];
    
            // base64 -> file (purani image replace hoti hai); accessory "No" ho to image hata do
            $saveImages = function (array $row, $detail = null) use ($accessories) {
                $paths = [];
                foreach ($this->stImageFields as $f) {
                    if (!empty($row[$f . '_base64'])) {
                        if ($detail && $detail->$f) {
                            ImageUploader::delete('upload/vehicle_purchase/' . $detail->$f);
                        }
                        $paths[$f] = ImageUploader::storeBase64($row[$f . '_base64'], 'upload/vehicle_purchase', 'st');
                    }
                }
                foreach ($accessories as $acc) {
                    if (($row[$acc] ?? '') === 'No') {
                        if ($detail && $detail->{$acc . 'Image'}) {
                            ImageUploader::delete('upload/vehicle_purchase/' . $detail->{$acc . 'Image'});
                        }
                        $paths[$acc . 'Image'] = null;
                    }
                }
                return $paths;
            };
    
            $keepIds = [];
    
            foreach ($request->items as $row) {
                $detailId = $row['detailId'] ?? null;
    
                if ($detailId) {
                    // ── existing item ──
                    $detail = $existing->get((int)$detailId);
                    if (!$detail) continue;
    
                    $keepIds[] = $detail->id;
    
                    // verified item lock hai, kuch change nahi hoga
                    if ((int)$detail->superAdminVerify === 1) continue;
    
                    $detail->update($this->detailPayload($row, $parseDate) + $saveImages($row, $detail));
                } else {
                    // ── naya item ──
                    Stocktransferdetails::create(
                        [
                            'companyId'         => $companyId,
                            'stocktransferId'   => $stocktransfer->id,
                            'purchasedetailsId' => $row['purchasedetailsId'],
                        ] + $this->detailPayload($row, $parseDate) + $saveImages($row)
                    );
    
                    DB::table('purchasedetails')
                        ->where('id', $row['purchasedetailsId'])
                        ->update(['stockTransferVerify' => 1, 'inWardStatus' => 0]);
                }
            }
    
            // jo unverified items table se hata diye gaye -> soft delete + stock wapas free
            foreach ($existing as $detail) {
                if (in_array($detail->id, $keepIds) || (int)$detail->superAdminVerify === 1) continue;
    
                $detail->update(['delete' => 1]);
    
                DB::table('purchasedetails')
                    ->where('id', $detail->purchasedetailsId)
                    ->update(['branchId' => 0, 'stockTransferVerify' => 0, 'inWardStatus' => 1]);
            }
    
            // ── Totals DB se dobara calculate ──
            $charges = ['exShowroomPrice','insurance','roadSideAssistance','exWarranty3_2',
                        'hypothecationCharge','RTORegistrationCharge','pdi','hsrpCharge'];
    
            $sumAmount = 0;
            $sumGst    = 0;
            foreach (Stocktransferdetails::where('stocktransferId', $id)->where('delete', 0)->where('superAdminVerify', '!=', 2)->get() as $d) {
                foreach ($charges as $k) {
                    $sumAmount += (float)$d->{$k . 'Amount'};
                    $sumGst    += (float)$d->{$k . 'GstAmount'};
                }
                $sumAmount += (float)$d->transportCharge;
            }
    
            $isSame     = filter_var($request->isSameState, FILTER_VALIDATE_BOOLEAN);
            $totalValue = $sumAmount - $sumGst;
            $newTotal   = round($sumAmount);
            $oldTotal   = (float)$stocktransfer->groundTotal;
    
            $stocktransfer->update([
                'date'              => $parseDate($request->date ?? null) ?? $stocktransfer->date,
                'totalValue'        => round($totalValue, 2),
                'gstAmount'         => round($sumGst, 2),
                'cgstAmount'        => $isSame ? round($sumGst / 2, 2) : 0,
                'sgstAmount'        => $isSame ? round($sumGst / 2, 2) : 0,
                'igstAmount'        => $isSame ? 0 : round($sumGst, 2),
                'actualGroundTotal' => round($sumAmount, 2),
                'groundTotal'       => $newTotal,
            ]);
    
            // ── Payment + balance adjust ──
            $diff = $newTotal - $oldTotal;
            if ($diff != 0) {
                $receiptVerified = Payment::where('stocktransferId', $id)
                    ->where('voucherType', '!=', 'STOCK TRANSFER')
                    ->where('verifyStatus', 'Verified')
                    ->exists();
    
                if ($receiptVerified) {
                    throw new Exception('Receipt is already verified, so the amount cannot be changed.');
                }
    
                Payment::where('stocktransferId', $id)->update(['amount' => $newTotal]);
    
                $branch = Branch::where('id', $stocktransfer->toBranchId)
                    ->where('companyId', $companyId)
                    ->first();
    
                $useraccount = Useraccount::where('id', $branch->useraccountId)
                    ->where('companyId', $companyId)
                    ->first();
    
                // 'CR' = balance badhta hai (store() jaisa), 'DR' = balance kam
                $diff > 0
                    ? $useraccount->updateBalance($diff, 'CR')
                    : $useraccount->updateBalance(abs($diff), 'DR');
            }
    
            DB::commit();
    
            return response()->json(['status' => true, 'message' => 'Stock transfer updated successfully!']);
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    // store() wale details ke fields (images chhodkar)
    private function detailPayload(array $row, callable $parseDate): array
    {
        $charges    = ['exShowroomPrice','insurance','roadSideAssistance','exWarranty3_2',
                    'hypothecationCharge','RTORegistrationCharge','hsrpCharge','pdi'];
        $withTax    = ['exShowroomPrice','roadSideAssistance','exWarranty3_2','RTORegistrationCharge','hsrpCharge','pdi'];
        $withActive = ['insurance','roadSideAssistance','exWarranty3_2','hypothecationCharge',
                    'RTORegistrationCharge','hsrpCharge','pdi'];
        $plain      = ['keyNo','motorNo','chargerNo','batchNumber','metin','guards','mirror',
                    'warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];
    
        $data = [
            'dealerPrice'     => $row['dealerPrice'] ?? 0,
            'transportCharge' => $row['transportCharge'] ?? 0,
            'subsidy'         => $row['subsidy'] ?? 0,
            'chassisNo'       => $row['chassisNo'],
            'batteryNo'       => $row['batteryNo'],
            'mfgBatchDate'    => $parseDate($row['mfgBatchDate'] ?? null),
            'grnRecordDate'   => $parseDate($row['grnRecordDate'] ?? null),
        ];
    
        foreach ($charges as $k) {
            $data[$k] = $row[$k] ?? 0;
            foreach (['SchemeId', 'Discount', 'GstAmount', 'Amount'] as $s) {
                $data[$k . $s] = $row[$k . $s] ?? 0;
            }
        }
        foreach ($withTax as $k)    $data[$k . 'Tax']    = $row[$k . 'Tax'] ?? 0;
        foreach ($withActive as $k) $data[$k . 'Active'] = $row[$k . 'Active'] ?? 1;
        foreach ($plain as $k)      $data[$k]            = $row[$k] ?? null;
    
        return $data;
    }

    /**
     * Quotation ke getLeadData() jaisa hi, bas variant ki jagah subdealervariant se data.
     * Subsidy hamesha variant table se hi aayegi.
     */
    public function getSubDealerVariantData(Request $request, $purchasedetailsId)
    {
        $companyId = Session::get('company_id');

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $purchaseDetail = PurchaseDetail::with('vehicleitem')
            ->where('id', $purchasedetailsId)
            ->first();

        if (!$purchaseDetail || !$purchaseDetail->vehicleitem) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $variantId = $purchaseDetail->vehicleitem->variantId;
        $modelsId  = $purchaseDetail->vehicleitem->modelsId;
        $colourId  = $purchaseDetail->vehicleitem->colourId;

        // ── SUBSIDY sirf variant table se ─────────────────────
        $variantData = Variant::where('id', $variantId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        $subsidy = $variantData ? floatval($variantData->subsidy ?? 0) : 0;

        // ── SELECTED DATE (source) ke hisab se sdv record uthao ──────────
        $sourceParam = $request->query('source'); // encrypted 'current-12' ya 'history-45'
        $sdv = null;

        if ($sourceParam) {
            try {
                $decoded = Crypt::decryptString($sourceParam);
                [$srcType, $srcId] = array_pad(explode('-', $decoded, 2), 2, null);
            } catch (\Exception $e) {
                $srcType = null;
                $srcId   = null;
            }

            if ($srcType === 'history') {
                $sdv = Subdealervarianthistory::where('id', $srcId)
                    ->where('companyId', $companyId)
                    ->where('variantId', $variantId)
                    ->first();
            } elseif ($srcType === 'current') {
                $sdv = Subdealervariant::where('id', $srcId)
                    ->where('companyId', $companyId)
                    ->where('variantId', $variantId)
                    ->where('delete', 0)
                    ->first();
            }
        }

        // fallback: agar source nahi mila to current record use karo (purana behavior)
        if (!$sdv) {
            $sdv = Subdealervariant::where('variantId', $variantId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->first();
        }

        if (!$sdv) {
            return response()->json(['error' => 'Sub dealer variant price not set for this variant'], 404);
        }

        $breakdown = [
            [
                'key'     => 'exShowroomPrice',
                'name'    => 'Sub Dealer Purchase Price',
                'hsnCode' => '',
                'basic'   => floatval($sdv->exShowroomPrice),
                'subsidy' => $subsidy,
                'tax'     => floatval($sdv->exShowroomPriceTax),
            ],
            [
                'key'     => 'insurance',
                'name'    => 'Insurance',
                'hsnCode' => '',
                'basic'   => floatval($sdv->insurance),
                'subsidy' => 0,
                'tax'     => 0,
            ],
            [
                'key'     => 'roadSideAssistance',
                'name'    => 'Road Side Assistance',
                'hsnCode' => '',
                'basic'   => floatval($sdv->roadSideAssistance),
                'subsidy' => 0,
                'tax'     => floatval($sdv->roadSideAssistanceTax),
            ],
            [
                'key'     => 'RTORegistrationCharge',
                'name'    => 'RTO Registration Charge',
                'hsnCode' => '',
                'basic'   => floatval($sdv->RTORegistrationCharge),
                'subsidy' => 0,
                'tax'     => floatval($sdv->RTORegistrationChargeTax),
            ],
            [
                'key'     => 'pdi',
                'name'    => 'PDI',
                'hsnCode' => '',
                'basic'   => floatval($sdv->pdi),
                'subsidy' => 0,
                'tax'     => floatval($sdv->pdiTax),
            ],
            [
                'key'     => 'exWarranty3_2',
                'name'    => 'Ex-Warranty (3+2)',
                'hsnCode' => '',
                'basic'   => floatval($sdv->exWarranty3_2),
                'subsidy' => 0,
                'tax'     => floatval($sdv->exWarranty3_2Tax),
            ],
            [
                'key'     => 'hypothecationCharge',
                'name'    => 'Hypothecation Charge',
                'hsnCode' => '',
                'basic'   => floatval($sdv->hypothecationCharge),
                'subsidy' => 0,
                'tax'     => 0,
            ],
            [
                'key'     => 'hsrpCharge',
                'name'    => 'HSRP Charge',
                'hsnCode' => '',
                'basic'   => floatval($sdv->hsrpCharge),
                'subsidy' => 0,
                'tax'     => floatval($sdv->hsrpChargeTax),
            ],
        ];

        $currentDate = Carbon::now()->format('Y-m-d');

        $schemes = Scheme::leftJoin('models',     'models.id',     '=', 'scheme.modelsId')
            ->leftJoin('variant',    'variant.id',    '=', 'scheme.variantId')
            ->leftJoin('colour',     'colour.id',     '=', 'scheme.colourId')
            ->leftJoin('schemetype', 'schemetype.id', '=', 'scheme.schemetypeId')
            ->where('scheme.companyId', $companyId)
            ->whereRaw('FIND_IN_SET(?, scheme.modelsId)',  [$modelsId])
            ->whereRaw('FIND_IN_SET(?, scheme.variantId)', [$variantId])
            ->whereRaw('FIND_IN_SET(?, scheme.colourId)',  [$colourId])
            ->where('scheme.delete', 0)
            ->whereDate('scheme.fromDate', '<=', $currentDate)
            ->whereDate('scheme.toDate',   '>=', $currentDate)
            ->select(
                'scheme.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'schemetype.schemeTypeName'
            )
            ->get();

        return response()->json([
            'breakdown' => $breakdown,
            'schemes'   => $schemes,
            'subsidy'   => $subsidy,
        ]);
    }

    // Chassis select hote hi variant ki sub dealer price dates (current + history)
    public function getSubDealerPriceDates($purchasedetailsId)
    {
        $companyId = Session::get('company_id');

        $purchaseDetail = PurchaseDetail::with('vehicleitem')
            ->where('id', $purchasedetailsId)
            ->first();

        if (!$purchaseDetail || !$purchaseDetail->vehicleitem) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $variantId = $purchaseDetail->vehicleitem->variantId;

        $sdv = Subdealervariant::where('variantId', $variantId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        $list = collect();

        if ($sdv) {
            $list->push([
                'type'         => 'current',
                'encrypted_id' => Crypt::encryptString('current-'.$sdv->id),
                'date'         => Carbon::parse($sdv->effectiveDate)->format('d-m-Y'),
                'salesPrice'   => $sdv->salesPrice,
            ]);

            $history = Subdealervarianthistory::where('subdealervariantId', $sdv->id)
                ->where('companyId', $companyId)
                ->orderBy('effectiveDate', 'desc')
                ->get();

            foreach ($history as $h) {
                $list->push([
                    'type'         => 'history',
                    'encrypted_id' => Crypt::encryptString('history-'.$h->id),
                    'date'         => Carbon::parse($h->effectiveDate)->format('d-m-Y'),
                    'salesPrice'   => $h->salesPrice,
                ]);
            }
        }

        return response()->json($list->values());
    }

    public function approvalIndex()
    {
        return view('mainbranch.vehicle_stock_approval');
    }

    public function approvalGetData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw       = (int)$request->input('draw', 1);
        $start      = max(0, (int)$request->input('start', 0));
        $length     = max(1, (int)$request->input('length', 15));
        $search     = trim($request->input('search.value', ''));
        $filterType = $request->input('filterType', 'Pending');

        $isApproved = ($filterType === 'Approved');
        $verifyVal  = $isApproved ? 1 : 0;   // Pending = 0, Approved = 1

        $companyName = optional(UserCompany::where('companyId', $companyId)->first())->companyName ?? 'Main Branch';
        $mainLabel   = $companyName;

        // transfer me kam se kam 1 item selected status (pending/approved) ka ho
        $hasItem = function ($q) use ($verifyVal) {
            $q->select(DB::raw(1))
            ->from('stocktransferdetails as sd')
            ->whereColumn('sd.stocktransferId', 'st.id')
            ->where('sd.delete', 0)
            ->where('sd.superAdminVerify', $verifyVal);
        };

        $total = DB::table('stocktransfer as st')
            ->where('st.companyId', $companyId)
            ->where('st.delete', 0)
            ->where(function ($q) {
                $q->where('st.fromBranchId', 0)
                ->orWhere('st.toBranchId', 0);
            })
            ->whereExists($hasItem)
            ->count();

        $applySearch = function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('fb.branchName', 'like', "%{$search}%")
                ->orWhere('fb.branchCode', 'like', "%{$search}%")
                ->orWhere('tb.branchName', 'like', "%{$search}%")
                ->orWhere('tb.branchCode', 'like', "%{$search}%")
                ->orWhere('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('st.date', 'like', "%{$search}%");
            });
        };

        $filteredQuery = DB::table('stocktransfer as st')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->where('st.companyId', $companyId)
            ->where(function ($q) {
                $q->where('st.fromBranchId', 0)
                ->orWhere('st.toBranchId', 0);
            })
            ->where('st.delete', 0)
            ->whereExists($hasItem);

        if ($search !== '') $applySearch($filteredQuery);
        $recordsFiltered = $filteredQuery->count();

        $dataQuery = DB::table('stocktransfer as st')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->leftJoin('useraccount as tua', 'tb.useraccountId', '=', 'tua.id')
            ->leftJoin('stocktransferdetails as std', function ($join) use ($verifyVal) {
                $join->on('std.stocktransferId', '=', 'st.id')
                    ->where('std.delete', 0)
                    ->where('std.superAdminVerify', $verifyVal);
            })
            ->leftJoin('company as com', function ($join) {
                $join->on('com.id', '=', 'st.createdBy')->where('st.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'st.createdBy')->whereIn('st.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'st.createdBy')->whereNotIn('st.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            });

        $select = [
            'st.id', 'st.fromBranchId', 'st.toBranchId',
            'fb.branchName as fromBranchName', 'fb.branchCode as fromBranchCode',
            'tb.branchName as toBranchName',   'tb.branchCode as toBranchCode',
            'tua.accountName', 'tua.mobileNo',
            'st.stockTransferCode',
            'st.createdType',
            DB::raw('COUNT(std.id) as qtyTotal'),
            DB::raw("DATE_FORMAT(st.date, '%d-%m-%Y') as date"),
            DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
            DB::raw("DATE_FORMAT(st.created, '%d-%m-%Y %h:%i %p') as created"),
        ];

        $groupBy = [
            'st.id', 'st.fromBranchId', 'st.toBranchId',
            'fb.branchName', 'fb.branchCode', 'tb.branchName', 'tb.branchCode',
            'tua.accountName', 'tua.mobileNo',
            'st.stockTransferCode', 'st.createdType', 'st.date',
            'com.companyName', 'br.branchName', 'emp.name', 'st.created',
        ];

        // Approved tab: latest approved item ka verify by / type / time
        if ($isApproved) {
            $dataQuery
                ->leftJoin(DB::raw("(
                    SELECT d1.stocktransferId, d1.stockApprovalBy, d1.stockApprovalType, d1.stockApprovalTime
                    FROM stocktransferdetails d1
                    INNER JOIN (
                        SELECT stocktransferId, MAX(id) AS mid
                        FROM stocktransferdetails
                        WHERE `delete` = 0 AND superAdminVerify = 1
                        GROUP BY stocktransferId
                    ) m ON m.mid = d1.id
                ) la"), 'la.stocktransferId', '=', 'st.id')
                ->leftJoin('company as vcom', function ($join) {
                    $join->on('vcom.id', '=', 'la.stockApprovalBy')->where('la.stockApprovalType', 'Super Admin');
                })
                ->leftJoin('branch as vbr', function ($join) {
                    $join->on('vbr.id', '=', 'la.stockApprovalBy')->whereIn('la.stockApprovalType', ['Branch', 'Main Branch']);
                })
                ->leftJoin('employee as vemp', function ($join) {
                    $join->on('vemp.id', '=', 'la.stockApprovalBy')->whereNotIn('la.stockApprovalType', ['Super Admin', 'Branch', 'Main Branch']);
                });

            $select[] = DB::raw("COALESCE(vcom.companyName, vbr.branchName, vemp.name) as verifyByName");
            $select[] = 'la.stockApprovalType as verifyType';
            $select[] = DB::raw("DATE_FORMAT(la.stockApprovalTime, '%d-%m-%Y %h:%i %p') as verifyTime");

            array_push($groupBy,
                'vcom.companyName', 'vbr.branchName', 'vemp.name',
                'la.stockApprovalType', 'la.stockApprovalTime'
            );
        }

        $dataQuery->select($select)
            ->where('st.companyId', $companyId)
            ->where('st.delete', 0)
            ->where(function ($q) {
                $q->where('st.fromBranchId', 0)
                ->orWhere('st.toBranchId', 0);
            })
            ->whereExists($hasItem)
            ->groupBy($groupBy);

        if ($search !== '') $applySearch($dataQuery);

        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            2  => 'st.stockTransferCode',
            3  => 'st.date',
            4  => 'fb.branchName',
            5  => 'fb.branchCode',
            6  => 'tb.branchName',
            7  => 'tb.branchCode',
            8  => 'tua.accountName',
            9  => 'tua.mobileNo',
            10 => 'qtyTotal',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'st.id';

        $rows = $dataQuery->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) use ($companyName, $mainLabel, $isApproved) {
            $fromMain = ((int)$r->fromBranchId === 0);
            $toMain   = ((int)$r->toBranchId === 0);

            return [
                'id'                => $r->id,
                'encrypted_id'      => Crypt::encryptString((string)$r->id),
                'fromBranchName'    => $fromMain ? $mainLabel : $r->fromBranchName,
                'fromBranchCode'    => $fromMain ? 'MAIN'     : $r->fromBranchCode,
                'toBranchName'      => $toMain ? $mainLabel : $r->toBranchName,
                'toBranchCode'      => $toMain ? 'MAIN'     : $r->toBranchCode,
                'accountName'       => $toMain ? $companyName : $r->accountName,
                'mobileNo'          => $toMain ? '-' : $r->mobileNo,
                'stockTransferCode' => $r->stockTransferCode,
                'date'              => $r->date,
                'qtyTotal'          => $r->qtyTotal,
                'createdType'       => $r->createdType,
                'createdByName'     => $r->createdByName,
                'created'           => $r->created,
                'verifyByName'      => $isApproved ? ($r->verifyByName ?? '-') : '-',
                'verifyType'        => $isApproved ? ($r->verifyType ?? '-')   : '-',
                'verifyTime'        => $isApproved ? ($r->verifyTime ?? '-')   : '-',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    public function approvalShow(Request $request, $encId)
    {
        try {
            $id = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId  = Session::get('company_id');
        $isApproved = ($request->query('tab') === 'approved');

        $transfer = DB::table('stocktransfer as st')
            ->leftJoin('branch as b', 'st.toBranchId', '=', 'b.id')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->select('st.*', 'b.branchName', 'b.branchCode', 'ua.accountName', 'ua.mobileNo', 'b.address1')
            ->where('st.id', $id)
            ->where('st.companyId', $companyId)
            ->where('st.delete', 0)
            ->first();

        if (!$transfer) abort(404);

        $itemsQuery = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->leftJoin('company as vcom', function ($join) {
                $join->on('vcom.id', '=', 'std.stockApprovalBy')->where('std.stockApprovalType', 'Super Admin');
            })
            ->leftJoin('branch as vbr', function ($join) {
                $join->on('vbr.id', '=', 'std.stockApprovalBy')->whereIn('std.stockApprovalType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as vemp', function ($join) {
                $join->on('vemp.id', '=', 'std.stockApprovalBy')->whereNotIn('std.stockApprovalType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select(
                'std.id', 'std.chassisNo', 'std.batteryNo', 'std.motorNo',
                'std.dealerPrice', 'std.superAdminVerify', 'std.rejectReason',
                'std.stockApprovalType',
                'vi.itemName', 'm.modelName', 'v.variantName', 'c.colourName',
                DB::raw("COALESCE(vcom.companyName, vbr.branchName, vemp.name) as verifyByName"),
                DB::raw("DATE_FORMAT(std.stockApprovalTime, '%d-%m-%Y %h:%i %p') as verifyTime")
            )
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0);

        // Approved view me sirf approved items
        if ($isApproved) {
            $itemsQuery->where('std.superAdminVerify', 1);
        }

        $items = $itemsQuery->get();

        return view('mainbranch.vehicle_stock_approval_view', compact('transfer', 'items', 'isApproved'));
    }

    public function b2bReport()
    {
        return view('mainbranch.b2b_report');
    }

    public function b2bReportGetData(Request $request)
    {
        $companyId = Session::get('company_id');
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
        $total = DB::table('branch')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('branch as b')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->select([
                'b.id',
                'b.branchName',
                'b.branchCode',
                'ua.accountName',
                'ua.mobileNo',
            ])
            ->where('b.companyId', $companyId)
            ->where('b.delete', 0)
            ->groupBy(
                'b.id',
                'b.branchName',
                'b.branchCode',
                'ua.accountName',
                'ua.mobileNo',
            );

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('b.brnachName', 'like', "%{$search}%")
                ->orWhere('b.branchCode', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $dataQuery->count();

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'b.id', 
            1=>'b.branchName',
            2=>'b.branchCode', 
            3=>'ua.accountName',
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
                'branchName' => $r->branchName,
                'branchCode' => $r->branchCode,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function b2bReportDetails($encId)
    {
        try {
            $branchId = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }


        return view('mainbranch.b2b_details_report', compact('branchId','encId'));
    }

    public function b2bReportDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw     = (int) $request->input('draw', 1);
        $start    = max(0, (int) $request->input('start', 0));
        $length   = max(1, (int) $request->input('length', 15));
        $search   = trim($request->input('search.value', ''));
        $branchId = $request->input('branchId');

        if (! $branchId) {
            return response()->json(['error' => 'Branch not specified'], 422);
        }

        /* ----------------------------------------------------
        *  BASE QUERY — stock transferred to this branch
        * ---------------------------------------------------- */
        $base = DB::table('stocktransferdetails as std')
            ->join('stocktransfer as st', 'std.stocktransferId', '=', 'st.id')
            ->leftJoin('booking as b', function ($join) {
                $join->on('b.purchasedetailsId', '=', 'std.purchasedetailsId')
                    ->where('b.delete', 0);
            })
            ->leftJoin('lead as l', 'l.id', '=', 'b.leadId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->select([
                'std.id',
                'st.stockTransferCode',
                'std.chassisNo',
                'std.dealerPrice',
                'b.invoiceAmount',
                DB::raw('(COALESCE(b.invoiceAmount,0) - COALESCE(std.dealerPrice,0)) as commission'),
                'ua.accountName',
                'ua.mobileNo',
                'b.invoiceNo',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
            ])
            ->where('st.companyId', $companyId)
            ->where('st.toBranchId', $branchId)
            ->where('st.delete', 0)
            ->where('std.delete', 0);

        $total = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('std.chassisNo', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('b.invoiceNo', 'like', "%{$search}%");
            });
        }

        $filtered = (clone $base)->count();

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            1 => 'st.stockTransferCode',
            2 => 'std.chassisNo',
            3 => 'std.dealerPrice',
            4 => 'b.invoiceAmount',
            5 => 'commission',
            6 => 'ua.accountName',
            7 => 'ua.mobileNo',
            8 => 'b.invoiceDate',
            9 => 'b.invoiceNo',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'std.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'                => $r->id,
                'stockTransferCode' => $r->stockTransferCode,
                'chassisNo'         => $r->chassisNo,
                'dealerPrice'       => $r->dealerPrice !== null ? number_format((float)$r->dealerPrice, 2) : '-',
                'salesPrice'        => $r->invoiceAmount ? number_format((float)$r->invoiceAmount, 2) : '-',
                'commission'        => $r->invoiceNo ? number_format((float)$r->commission, 2) : '-',
                'accountName'       => $r->accountName ?? '-',
                'mobileNo'          => $r->mobileNo ?? '-',
                'invoiceDate'       => $r->invoiceDate ?? '-',
                'invoiceNo'         => $r->invoiceNo ?? '-',
                'status'            => $r->invoiceNo ? 'Sales' : 'Pending',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

}