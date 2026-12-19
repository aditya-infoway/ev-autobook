<?php

namespace App\Http\Controllers\Employee\VehicleIncharge;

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
        return view('employee.vehicleincharge.vehicle_purchase');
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
            ->where('billStatus', 'Bill Verify')
            ->where('delete', 0)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('purchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->where('p.companyId', $companyId)
            ->where('p.billStatus', 'Bill Verify')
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
            ->where('p.billStatus', 'Bill Verify')
            ->where('p.delete', 0)
            ->groupBy(
                'p.id','ua.accountName','po.orderNo','p.type','p.terms','p.billNo','p.purchaseBillNo', 'billStatus',
                'p.freightInsuranceOther','p.cgstAmount','p.sgstAmount','p.igstAmount',
                'p.groundTotal','p.date','p.transportName','p.mobileNo','p.vehicalNo','p.totalValue','b.branchName'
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
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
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

        return view('employee.vehicleincharge.vehicle_purchase_item', compact('usercompany','details', 'purchase', 'vehicleSrNo'));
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
            'batchNumber'     => $data->batchNumber,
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
            $purchase->mfgBatchDate  = null;
            $purchase->batchNumber   = null;
            $purchase->grnRecordDate = null;
        }

        $purchase->save();

        return response()->json(['success' => 'Transport details updated successfully']);
    }

}
