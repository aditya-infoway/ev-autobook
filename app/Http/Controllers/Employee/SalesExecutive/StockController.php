<?php

namespace App\Http\Controllers\Employee\SalesExecutive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Company;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class StockController extends Controller
{

    public function index()
    {
        return view('employee.salesexecutive.vehicle_stock_register');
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
        $status = $request->input('status', 'all');

        /* ----------------------------------------------------
        *  1) TOTAL COUNT — NO GROUP BY — NO JOIN
        * ---------------------------------------------------- */
        $total = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'pd.purchaseId', '=', 'p.id')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->where('pd.companyId', $companyId)
            ->where('pd.branchId', $branchId)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0);

            if ($status !== 'all') {
                $filteredQuery->where(
                    'pd.inWardStatus',
                    $status === 'Present' ? 1 : 0
                );
            }


        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                    ->orWhere('vi.itemName', 'like', "%{$search}%")
                    ->orWhere('vi.typeofFuel', 'like', "%{$search}%")
                    ->orWhere('m.modelName', 'like', "%{$search}%")
                    ->orWhere('v.variantName', 'like', "%{$search}%")
                    ->orWhere('c.colourName', 'like', "%{$search}%")
                    ->orWhere('p.billNo', 'like', "%{$search}%")
                    ->orWhere('pd.vehicleSrNo', 'like', "%{$search}%")
                    ->orWhere('pd.keyNo', 'like', "%{$search}%")
                    ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                    ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                    ->orWhere('pd.batchNumber', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $filteredQuery->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'pd.purchaseId', '=', 'p.id')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->leftJoin('branch as b', 'pd.branchId', '=', 'b.id')
            ->select([
                'pd.id',
                'pd.branchId',
                'ua.accountName',
                'vi.itemName',
                'vi.typeofFuel',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'b.branchName',
                'p.billNo',
                'pd.vehicleSrNo',
                'pd.keyNo',
                'pd.motorNo',
                'pd.batteryNo',
                'pd.chargerNo',
                'pd.batchNumber',
                'pd.stockActive',
                'pd.chassisNo',
                'pd.inWardStatus',
                'pd.stockTransferVerify',
                DB::raw("DATE_FORMAT(pd.mfgBatchDate, '%d-%m-%Y') as mfgBatchDate"),
                DB::raw("DATE_FORMAT(pd.grnRecordDate, '%d-%m-%Y') as grnRecordDate")
            ])
            ->where('pd.companyId', $companyId)
            ->where('pd.branchId', $branchId)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0);

        if ($status !== 'all') {
            $dataQuery->where(
                'pd.inWardStatus',
                $status === 'Present' ? 1 : 0
            );
        }

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('vi.itemName', 'like', "%{$search}%")
                ->orWhere('vi.typeofFuel', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('b.branchName', 'like', "%{$search}%")
                ->orWhere('p.billNo', 'like', "%{$search}%")
                ->orWhere('pd.keyNo', 'like', "%{$search}%")
                ->orWhere('pd.motorNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                ->orWhere('pd.chargerNo', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('pd.batchNumber', 'like', "%{$search}%");
            });
        }

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'pd.id', 
            1=>'ua.accountName',
            2=>'vi.itemName',
            3=>'vi.typeofFuel',
            4=>'m.modelName',
            5=>'v.variantName',
            6=>'c.colourName',
            7=>'p.billNo',
            8=>'pd.muNo',
            9=>'pd.keyNo',
            10=>'pd.motorNo',
            11=>'pd.batteryNo',
            12=>'pd.chargerNo',
            14=>'pd.batchNumber',
            15=>'pd.stockActive',
            16=>'pd.chassisNo',
            17=>'pd.inWardStatus',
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
                'branchId' => $r->branchId,
                'accountName' => $r->accountName,
                'itemName' => $r->itemName,
                'typeofFuel' => $r->typeofFuel,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'billNo' => $r->billNo,
                'chassisNo' => $r->chassisNo,
                'vehicleSrNo' => $r->vehicleSrNo,
                'keyNo' => $r->keyNo,
                'motorNo' => $r->motorNo,
                'batteryNo' => $r->batteryNo,
                'chargerNo' => $r->chargerNo,
                'batchNumber' => $r->batchNumber,
                'stockActive' => $r->stockActive,
                'mfgBatchDate' => $r->mfgBatchDate,
                'grnRecordDate' => $r->grnRecordDate,
                'inWardStatus' => $r->inWardStatus,
                'currentBranchName' =>
                    (!empty($r->branchName)
                        ? $r->branchName
                        : $companyName),

                'branchName' => $companyName,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $id = (int) Crypt::decryptString($id);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $item = PurchaseDetail::findOrFail($id);

        $item->stockActive = $request->stockActive;
        $item->save();

        return response()->json(['success' => true]);
    }

}