<?php

namespace App\Http\Controllers\Employee\RTO;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class GrnApprovalController extends Controller
{
    public function index()
    {
        return view('employee.rto.grn_approval');
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'p.id', '=', 'pd.purchaseId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'p.useraccountId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'pd.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->whereIn('pd.grnVerify', [1, 2]);

        $total = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('pd.chassisNo', 'like', "%{$search}%")
                  ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                  ->orWhere('ua.accountName', 'like', "%{$search}%")
                  ->orWhere('m.modelName', 'like', "%{$search}%")
                  ->orWhere('v.variantName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();

        $rows = $base->select([
                'pd.id', 'pd.chassisNo', 'pd.batteryNo', 'pd.motorNo', 'pd.grnVerify',
                'ua.accountName', 'm.modelName', 'v.variantName',
                DB::raw("DATE_FORMAT(pd.inWardDate, '%d-%m-%Y') as inWardDate"),
            ])
            ->orderBy('pd.id', 'desc')
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            return [
                'id'            => $r->id,
                'encrypted_id'  => Crypt::encryptString((string) $r->id),
                'accountName'   => $r->accountName,
                'modelName'     => $r->modelName,
                'variantName'   => $r->variantName,
                'chassisNo'     => $r->chassisNo,
                'batteryNo'     => $r->batteryNo,
                'motorNo'       => $r->motorNo,
                'inWardDate'    => $r->inWardDate,
                'statusText'    => $r->grnVerify == 2 ? 'Needs Correction' : 'Pending Approval',
                'statusBadge'   => $r->grnVerify == 2 ? 'bg-danger' : 'bg-warning',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function show($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            abort(404, 'Invalid id');
        }

        $companyId = Session::get('company_id');

        $detail = PurchaseDetail::with(['vehicleitem.colour', 'vehicleitem.variant', 'vehicleitem.ModelItem'])
            ->where('id', $id)
            ->where('companyId', $companyId)
            ->firstOrFail();

        $purchase = Purchase::find($detail->purchaseId);

        return view('employee.rto.grn_approval_detail', compact('detail', 'purchase'));
    }

    public function approve(Request $request, $id)
    {
        $detail = PurchaseDetail::findOrFail($id);

        // Identity fields
        $identityFieldMap = [
            'chassisNo' => 'chassisNoStatus',
            'batteryNo' => 'batteryNoStatus',
            'motorNo'   => 'motorNoStatus',
            'chargerNo' => 'chargerNoStatus',
            'keyNo'     => 'keyNoStatus',
        ];

        // Vehicle images
        $vehicleImageFieldMap = [
            'leftImage'   => 'leftImageStatus',
            'rightImage'  => 'rightImageStatus',
            'topImage'    => 'topImageStatus',
            'bottomImage' => 'bottomImageStatus',
        ];

        // Accessories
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

        $updateData   = [];
        $hasNotVerify = false;

        // ── Identity fields ──
        foreach ($identityFieldMap as $field => $statusCol) {
            // pehle se locked (Approved cycle me verify hua) field ko touch mat karo
            if ($detail->$statusCol === 'verify' && (int) $detail->grnVerify === 3) continue;

            $val = $request->input('vr_' . $field, 'verify');
            $updateData[$statusCol] = $val;
            if ($val === 'not_verify') $hasNotVerify = true;
        }

        // ── Vehicle images (left/right/top/bottom) ──
        foreach ($vehicleImageFieldMap as $field => $statusCol) {
            if ($detail->$statusCol === 'verify' && (int) $detail->grnVerify === 3) continue;

            $val = $request->input('vr_' . $field, 'verify');
            $updateData[$statusCol] = $val;
            if ($val === 'not_verify') $hasNotVerify = true;
        }

        // ── Accessories ──
        foreach ($accVerifyMap as $key => $verifyCol) {
            if ($detail->$verifyCol == 1 && (int) $detail->grnVerify === 3) continue;

            // "No" accessories auto-pass, sirf "Yes" wale ko checkbox se verify karna hoga
            if ($detail->$key !== 'Yes') {
                $updateData[$verifyCol] = 1;
                continue;
            }

            $checked = $request->boolean('acc_verify_' . $key);
            $updateData[$verifyCol] = $checked ? 1 : 0;
            if (!$checked) $hasNotVerify = true;
        }

        if ($hasNotVerify) {
            $updateData['grnVerify']    = 2; // Needs Correction
            $updateData['inWardStatus'] = 0;
        } else {
            $updateData['grnVerify']    = 3; // Approved
            $updateData['inWardStatus'] = 1;
        }

        $detail->update($updateData);

        return response()->json([
            'success' => $hasNotVerify
                ? 'Submitted. Rejected fields sent back for correction.'
                : 'GRN approved successfully.'
        ]);
    }
}