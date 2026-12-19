<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\PurchaseDetail;
use App\Models\Stocktransfer;
use App\Models\Stocktransferdetails;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Http\Request;
use App\Models\Vehicleitem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class VehicleStockVerifyController extends Controller
{
    public function index()
    {
        return view('branch.vehicle_stock_verify');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int)$request->input('draw', 1);
        $start  = max(0, (int)$request->input('start', 0));
        $length = max(1, (int)$request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $hasVerified = function ($q) {
            $q->select(DB::raw(1))
            ->from('stocktransferdetails as sd')
            ->whereColumn('sd.stocktransferId', 'st.id')
            ->where('sd.delete', 0)
            ->where('sd.superAdminVerify', 1);
        };

        $hasPending = function ($q) {
            $q->select(DB::raw(1))
                ->from('stocktransferdetails as sd')
                ->whereColumn('sd.stocktransferId', 'st.id')
                ->where('sd.delete', 0)
                ->where(function ($query) {
                    $query->where('sd.isVerify', 0)
                        ->orWhereNull('sd.isVerify');
                });
        };

        /* ----------------------------------------------------
        *  1) TOTAL COUNT — NO GROUP BY — NO JOIN
        * ---------------------------------------------------- */
        $total = DB::table('stocktransfer as st')
            ->where('companyId', $companyId)
            ->where('toBranchId', $branchId)
            ->where('delete', 0)
            ->whereExists($hasVerified)
            ->whereExists($hasPending)
            ->count();


        $companyName = $userCompany->companyName;
        $mainLabel   = $companyName;

        /* 2) FILTERED COUNT */
        $filteredQuery = DB::table('stocktransfer as st')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->where('st.companyId', $companyId)
            ->where('st.toBranchId', $branchId)
            ->whereExists($hasVerified)
            ->whereExists($hasPending)
            ->where('st.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('fb.branchName', 'like', "%{$search}%")
                ->orWhere('tb.branchName', 'like', "%{$search}%")
                ->orWhere('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('st.entryDate', 'like', "%{$search}%")
                ->orWhere('st.date', 'like', "%{$search}%");
            });
        }
        $recordsFiltered = $filteredQuery->count();

        /* 3) DATA QUERY */
        $dataQuery = DB::table('stocktransfer as st')
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->leftJoin('stocktransferdetails as std', function ($join) {
                $join->on('std.stocktransferId', '=', 'st.id')
                    ->where('std.delete', 0)
                    ->where('std.superAdminVerify', 1);
            })
            ->select([
                'st.id',
                DB::raw("IFNULL(fb.branchName, " . DB::getPdo()->quote($mainLabel) . ") as fromBranchName"),
                DB::raw("IFNULL(tb.branchName, " . DB::getPdo()->quote($mainLabel) . ") as toBranchName"),
                'st.stockTransferCode',
                DB::raw('COUNT(std.id) as qtyTotal'),
                DB::raw("DATE_FORMAT(st.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(st.entryDate, '%d-%m-%Y') as entryDate"),
            ])
            ->where('st.companyId', $companyId)
            ->where('st.toBranchId', $branchId)
            ->where('st.delete', 0)
            ->whereExists($hasVerified)
            ->whereExists($hasPending)
            ->groupBy('st.id', 'fb.branchName', 'tb.branchName', 'st.stockTransferCode', 'st.date', 'st.entryDate');

        if ($search !== '') {
            $dataQuery->where(function ($q) use ($search) {
                $q->where('fb.branchName', 'like', "%{$search}%")
                ->orWhere('tb.branchName', 'like', "%{$search}%")
                ->orWhere('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('st.date', 'like', "%{$search}%")
                ->orWhere('st.entryDate', 'like', "%{$search}%");
            });
        }

        // ordering  (0 #, 1 Action, 2 Code, 3 Date, 4 Entry Date, 5 From, 6 To, 7 Qty)
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            2 => 'st.stockTransferCode',
            3 => 'st.date',
            4 => 'st.entryDate',
            5 => 'fb.branchName',
            6 => 'tb.branchName',
            7 => 'qtyTotal',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'st.id';

        $rows = $dataQuery
                    ->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();


        /* format result */
        $data = $rows->map(function ($r) {
            return [
                'id'                => $r->id,
                'encrypted_id'      => Crypt::encryptString((string)$r->id),
                'fromBranchName'    => $r->fromBranchName,
                'toBranchName'      => $r->toBranchName,
                'stockTransferCode' => $r->stockTransferCode,
                'date'              => $r->date,
                'entryDate'         => $r->entryDate,
                'qtyTotal'          => $r->qtyTotal,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function itemView($encryptedId){

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $stocktransfer = Stocktransfer::where('id', $id)
            ->where('companyId', $companyId)
            ->first();

        $details = Stocktransferdetails::leftJoin('purchasedetails', 'purchasedetails.id', '=', 'stocktransferdetails.purchasedetailsId')
        ->leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
        ->leftJoin('models', 'models.id', '=', 'vehicleitem.modelsId')
        ->leftJoin('variant', 'variant.id', '=', 'vehicleitem.variantId')
        ->leftJoin('colour', 'colour.id', '=', 'vehicleitem.colourId')
        ->where('stocktransferdetails.stocktransferId', $id)
        ->where('stocktransferdetails.companyId', $companyId)
        ->where('stocktransferdetails.delete', 0)
        ->where('stocktransferdetails.superAdminVerify', 1)
        ->select([
            'stocktransferdetails.*',
            'vehicleitem.itemName',
            'vehicleitem.codeNo',
            'vehicleitem.HSNCode',
            'models.modelName',
            'variant.variantName',
            'colour.colourName',
        ])
        ->get();

        return view('branch.vehicle_stock_verify_item', compact('details', 'stocktransfer',));
    }

    public function stockVerifyOld($id)
    {
        $detail = Stocktransferdetails::findOrFail($id);

        // SAVE
        $detail->update([
            'isVerify' => 1
        ]);

        $stocktransfer = Stocktransfer::where('id', $detail->stocktransferId)->first();

        $purchasedetails= PurchaseDetail::where('id', $detail->purchasedetailsId)->first();

        $purchasedetails->update([
            'branchId' => $stocktransfer->toBranchId,
            'chassisNo' => $detail->chassisNo,
            'batteryNo' => $detail->batteryNo,
            'keyNo' => $detail->keyNo,
            'motorNo' => $detail->motorNo,
            'chargerNo' => $detail->chargerNo,
            'mfgBatchDate' => $detail->mfgBatchDate,
            'batchNumber' => $detail->batchNumber,
            'grnRecordDate' => $detail->grnRecordDate,
            'metin' => $detail->metin,
            'guards' => $detail->guards,
            'mirror' => $detail->mirror,
            'warrantyBook' => $detail->warrantyBook,
            'toolKit' => $detail->toolKit,
            'lediseFootRest' => $detail->lediseFootRest,
            'odoMeter' => $detail->odoMeter,
            'manual' => $detail->manual,

            // IMAGES
            'chassisImage'        => $detail->chassisImage,
            'batteryImage'        => $detail->batteryImage,
            'motorImage'          => $detail->motorImage,
            'chargerImage'        => $detail->chargerImage,
            'keyImage'            => $detail->keyImage,
            'leftImage'           => $detail->leftImage,
            'rightImage'          => $detail->rightImage,
            'topImage'            => $detail->topImage,
            'bottomImage'         => $detail->bottomImage,
            'metinImage'          => $detail->metinImage,
            'guardsImage'         => $detail->guardsImage,
            'mirrorImage'         => $detail->mirrorImage,
            'warrantyBookImage'   => $detail->warrantyBookImage,
            'toolKitImage'        => $detail->toolKitImage,
            'lediseFootRestImage' => $detail->lediseFootRestImage,
            'odoMeterImage'       => $detail->odoMeterImage,
            'manualImage'         => $detail->manualImage,

            'stockTransferVerify' => 2,
            'inWardStatus' => 1,
        ]);

        return response()->json([
            'success' => 'Stock verify successfully'
        ]);
    }

    public function stockVerify(Request $request, $id)
    {
       
        $detail = Stocktransferdetails::findOrFail($id);

        // ── Server-side file validation (image or pdf only) ──
        $validator = Validator::make($request->all(), [
            'chassisImage' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'batteryImage' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'motorImage'   => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'chargerImage' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'keyImage'     => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $hasNotVerify = false;

        // ── Vehicle fields radio + branch images save ──
        $vehicleFields = [
            'chassisNo'  => ['statusCol' => 'chassisNoStatus',  'imgCol' => 'branchChassisImage',  'fileKey' => 'chassisImage'],
            'batteryNo'  => ['statusCol' => 'batteryNoStatus',  'imgCol' => 'branchBatteryImage',  'fileKey' => 'batteryImage'],
            'motorNo'    => ['statusCol' => 'motorNoStatus',    'imgCol' => 'branchMotorImage',    'fileKey' => 'motorImage'],
            'chargerNo'  => ['statusCol' => 'chargerNoStatus',  'imgCol' => 'branchChargerImage',  'fileKey' => 'chargerImage'],
            'keyNo'      => ['statusCol' => 'keyNoStatus',      'imgCol' => 'branchKeyImage',      'fileKey' => 'keyImage'],
        ];

        $updateData = [];

        foreach ($vehicleFields as $field => $meta) {
            $radioVal = $request->input('vr_' . $field, 'verify'); // 'verify' or 'not_verify'

            // Status save
            $updateData[$meta['statusCol']] = $radioVal;

            if ($radioVal === 'not_verify') {
                $hasNotVerify = true;

                // Image save
                if ($request->hasFile($meta['fileKey'])) {
                    $file     = $request->file($meta['fileKey']);
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('upload/vehicle_verify'), $filename);
                    $updateData[$meta['imgCol']] = $filename;
                }
            }
        }

        // ── Accessories checkbox save ──
        $accFields = [
            'metin'          => 'verifyMetin',
            'guards'         => 'verifyGuards',
            'mirror'         => 'verifyMirror',
            'warrantyBook'   => 'verifyWarrantyBook',
            'toolKit'        => 'verifyToolKit',
            'lediseFootRest' => 'verifyLediseFootRest',
            'odoMeter'       => 'verifyOdoMeter',
            'manual'         => 'verifyManual',
        ];

        foreach ($accFields as $accKey => $verifyCol) {
            $updateData[$verifyCol] = $request->has('acc_verify_' . $accKey) ? 1 : 0;
        }

        // ── isVerify logic ──
        // Agar koi bhi "not_verify" hai to isVerify = 0 (super admin se verify hoga)
        // Agar sab "verify" hai to isVerify = 1
        $updateData['isVerify'] = $hasNotVerify ? 0 : 1;
        $updateData['adminVerify'] = $hasNotVerify ? 1 : 0;

        $detail->update($updateData);

        // ── Agar sab verify hai tabhi purchasedetails update karo ──
        if (!$hasNotVerify) {
            $stocktransfer  = Stocktransfer::where('id', $detail->stocktransferId)->first();
            $purchasedetail = PurchaseDetail::where('id', $detail->purchasedetailsId)->first();

            if ($purchasedetail && $stocktransfer) {
                $purchasedetail->update([
                    'branchId'            => $stocktransfer->toBranchId,
                    'chassisNo'           => $detail->chassisNo,
                    'batteryNo'           => $detail->batteryNo,
                    'keyNo'               => $detail->keyNo,
                    'motorNo'             => $detail->motorNo,
                    'chargerNo'           => $detail->chargerNo,
                    'mfgBatchDate'        => $detail->mfgBatchDate,
                    'batchNumber'         => $detail->batchNumber,
                    'grnRecordDate'       => $detail->grnRecordDate,
                    'metin'               => $detail->metin,
                    'guards'              => $detail->guards,
                    'mirror'              => $detail->mirror,
                    'warrantyBook'        => $detail->warrantyBook,
                    'toolKit'             => $detail->toolKit,
                    'lediseFootRest'      => $detail->lediseFootRest,
                    'odoMeter'            => $detail->odoMeter,
                    'manual'              => $detail->manual,
                    'chassisImage'        => $detail->chassisImage,
                    'batteryImage'        => $detail->batteryImage,
                    'motorImage'          => $detail->motorImage,
                    'chargerImage'        => $detail->chargerImage,
                    'keyImage'            => $detail->keyImage,
                    'leftImage'           => $detail->leftImage,
                    'rightImage'          => $detail->rightImage,
                    'topImage'            => $detail->topImage,
                    'bottomImage'         => $detail->bottomImage,
                    'metinImage'          => $detail->metinImage,
                    'guardsImage'         => $detail->guardsImage,
                    'mirrorImage'         => $detail->mirrorImage,
                    'warrantyBookImage'   => $detail->warrantyBookImage,
                    'toolKitImage'        => $detail->toolKitImage,
                    'lediseFootRestImage' => $detail->lediseFootRestImage,
                    'odoMeterImage'       => $detail->odoMeterImage,
                    'manualImage'         => $detail->manualImage,
                    'stockTransferVerify' => 2,
                    'inWardStatus'        => 1,
                ]);
            }
        }

        $message = $hasNotVerify
            ? 'Submitted. Items with Not Verify will be reviewed by Super Admin.'
            : 'Stock verified successfully.';

        return response()->json(['success' => $message]);
    }

    public function getItemImages($id)
    {
        $item = DB::table('stocktransferdetails')->where('id', $id)->first();
        if (!$item) {
            return response()->json(['data' => null], 404);
        }
        return response()->json(['data' => $item]);
    }

    public function getDetail($id)
    {
        $item = Stocktransferdetails::find($id);

        if (!$item) {
            return response()->json(['data' => null], 404);
        }

        $companyId   = Session::get('company_id');
        $usercompany = UserCompany::where('companyId', $companyId)->first();

        // ── Collect all schemeIds used across price components ──
        $schemeIdFields = [
            'exShowroomPriceSchemeId',
            'insuranceSchemeId',
            'roadSideAssistanceSchemeId',
            'exWarranty3_2SchemeId',
            'hypothecationChargeSchemeId',
            'pdiSchemeId',
            'RTORegistrationChargeSchemeId',
            'hsrpChargeSchemeId',
        ];

        $schemeIds = [];
        foreach ($schemeIdFields as $f) {
            if (!empty($item->$f) && $item->$f > 0) {
                $schemeIds[] = $item->$f;
            }
        }
        $schemeIds = array_unique($schemeIds);

        $schemeNames = [];
        if (!empty($schemeIds)) {
            $schemes = DB::table('scheme')
                ->leftJoin('schemetype', 'schemetype.id', '=', 'scheme.schemetypeId')
                ->whereIn('scheme.id', $schemeIds)
                ->select('scheme.id', 'schemetype.schemeTypeName', 'scheme.descriptionScheme')
                ->get();

            foreach ($schemes as $s) {
                $schemeNames[$s->id] = $s->schemeTypeName ?: $s->descriptionScheme;
            }
        }

        return response()->json([
            'data' => [
                // Vehicle Numbers
                'chassisNo' => $item->chassisNo,
                'batteryNo' => $item->batteryNo,
                'motorNo'   => $item->motorNo,
                'chargerNo' => $item->chargerNo,
                'keyNo'     => $item->keyNo,

                // Dealer Price + subsidy
                'dealerPrice'      => $item->dealerPrice,
                'subsidy'          => $item->subsidy,

                'exShowroomPrice'          => $item->exShowroomPrice,
                'exShowroomPriceTax'       => $item->exShowroomPriceTax,
                'exShowroomPriceSchemeId'  => $item->exShowroomPriceSchemeId,
                'exShowroomPriceDiscount'  => $item->exShowroomPriceDiscount,
                'exShowroomPriceGstAmount' => $item->exShowroomPriceGstAmount,
                'exShowroomPriceAmount'    => $item->exShowroomPriceAmount,

                'insurance'          => $item->insurance,
                'insuranceSchemeId'  => $item->insuranceSchemeId,
                'insuranceDiscount'  => $item->insuranceDiscount,
                'insuranceGstAmount' => $item->insuranceGstAmount,
                'insuranceAmount'    => $item->insuranceAmount,
                'insuranceActive'    => $item->insuranceActive ?? 1,

                'roadSideAssistance'          => $item->roadSideAssistance,
                'roadSideAssistanceTax'       => $item->roadSideAssistanceTax,
                'roadSideAssistanceSchemeId'  => $item->roadSideAssistanceSchemeId,
                'roadSideAssistanceDiscount'  => $item->roadSideAssistanceDiscount,
                'roadSideAssistanceGstAmount' => $item->roadSideAssistanceGstAmount,
                'roadSideAssistanceAmount'    => $item->roadSideAssistanceAmount,
                'roadSideAssistanceActive'    => $item->roadSideAssistanceActive ?? 1,

                'exWarranty3_2'          => $item->exWarranty3_2,
                'exWarranty3_2Tax'       => $item->exWarranty3_2Tax,
                'exWarranty3_2SchemeId'  => $item->exWarranty3_2SchemeId,
                'exWarranty3_2Discount'  => $item->exWarranty3_2Discount,
                'exWarranty3_2GstAmount' => $item->exWarranty3_2GstAmount,
                'exWarranty3_2Amount'    => $item->exWarranty3_2Amount,
                'exWarranty3_2Active'    => $item->exWarranty3_2Active ?? 1,

                'hypothecationCharge'          => $item->hypothecationCharge,
                'hypothecationChargeSchemeId'  => $item->hypothecationChargeSchemeId,
                'hypothecationChargeDiscount'  => $item->hypothecationChargeDiscount,
                'hypothecationChargeGstAmount' => $item->hypothecationChargeGstAmount,
                'hypothecationChargeAmount'    => $item->hypothecationChargeAmount,
                'hypothecationChargeActive'    => $item->hypothecationChargeActive ?? 1,

                'RTORegistrationCharge'          => $item->RTORegistrationCharge,
                'RTORegistrationChargeTax'       => $item->RTORegistrationChargeTax,
                'RTORegistrationChargeSchemeId'  => $item->RTORegistrationChargeSchemeId,
                'RTORegistrationChargeDiscount'  => $item->RTORegistrationChargeDiscount,
                'RTORegistrationChargeGstAmount' => $item->RTORegistrationChargeGstAmount,
                'RTORegistrationChargeAmount'    => $item->RTORegistrationChargeAmount,
                'RTORegistrationChargeActive'    => $item->RTORegistrationChargeActive ?? 1,

                'hsrpCharge'          => $item->hsrpCharge,
                'hsrpChargeTax'       => $item->hsrpChargeTax,
                'hsrpChargeSchemeId'  => $item->hsrpChargeSchemeId,
                'hsrpChargeDiscount'  => $item->hsrpChargeDiscount,
                'hsrpChargeGstAmount' => $item->hsrpChargeGstAmount,
                'hsrpChargeAmount'    => $item->hsrpChargeAmount,
                'hsrpChargeActive'    => $item->hsrpChargeActive ?? 1,

                'pdi'          => $item->pdi,
                'pdiTax'       => $item->pdiTax,
                'pdiSchemeId'  => $item->pdiSchemeId,
                'pdiDiscount'  => $item->pdiDiscount,
                'pdiGstAmount' => $item->pdiGstAmount,
                'pdiAmount'    => $item->pdiAmount,
                'pdiActive'    => $item->pdiActive ?? 1,

                'transportCharge' => $item->transportCharge,

                'schemeNames' => $schemeNames,

                // Accessories values
                'metin'          => $item->metin,
                'guards'         => $item->guards,
                'mirror'         => $item->mirror,
                'warrantyBook'   => $item->warrantyBook,
                'toolKit'        => $item->toolKit,
                'lediseFootRest' => $item->lediseFootRest,
                'odoMeter'       => $item->odoMeter,
                'manual'         => $item->manual,

                // Previous radio status
                'chassisNoStatus' => $item->chassisNoStatus,
                'batteryNoStatus' => $item->batteryNoStatus,
                'motorNoStatus'   => $item->motorNoStatus,
                'chargerNoStatus' => $item->chargerNoStatus,
                'keyNoStatus'     => $item->keyNoStatus,

                // Previous checkbox status
                'verifyMetin'          => $item->verifyMetin,
                'verifyGuards'         => $item->verifyGuards,
                'verifyMirror'         => $item->verifyMirror,
                'verifyWarrantyBook'   => $item->verifyWarrantyBook,
                'verifyToolKit'        => $item->verifyToolKit,
                'verifyLediseFootRest' => $item->verifyLediseFootRest,
                'verifyOdoMeter'       => $item->verifyOdoMeter,
                'verifyManual'         => $item->verifyManual,
            ]
        ]);
    }

}