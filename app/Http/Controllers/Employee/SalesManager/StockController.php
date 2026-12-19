<?php

namespace App\Http\Controllers\Employee\SalesManager;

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
        $companyId   = Session::get('company_id');
        $userCompany = UserCompany::where('companyId', $companyId)->first();

        $mainBranchName = $userCompany->companyName ?? 'Main Branch';

        // Un branches ki list jinka stock (purchasedetails) me hai
        $branchList = DB::table('branch as b')
            ->where('b.companyId', $companyId)
            ->where('b.delete', 0)
            ->whereExists(function ($q) use ($companyId) {
                $q->select(DB::raw(1))
                ->from('purchasedetails as pd')
                ->whereColumn('pd.branchId', 'b.id')
                ->where('pd.companyId', $companyId)
                ->where('pd.delete', 0)
                ->where('pd.isBooked', 0);
            })
            ->orderBy('b.branchName')
            ->get(['b.id', 'b.branchName']);

        // Main branch (branchId NULL/0) ka stock hai ya nahi
        $hasMainStock = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('isBooked', 0)
            ->where(function ($q) {
                $q->whereNull('branchId')->orWhere('branchId', 0);
            })
            ->exists();

        return view('employee.salesmanager.vehicle_stock_register', compact('branchList', 'mainBranchName', 'hasMainStock'));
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
        $status = $request->input('status', 'all');
        $branchFilter = $request->input('branchId', 'all');

        $applyBranch = function ($q) use ($branchFilter) {
            if ($branchFilter === 'main') {
                $q->where(function ($x) {
                    $x->whereNull('pd.branchId')->orWhere('pd.branchId', 0);
                });
            } elseif ($branchFilter !== 'all' && $branchFilter !== '' && $branchFilter !== null) {
                $q->where('pd.branchId', (int) $branchFilter);
            }
        };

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
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0);

            if ($status !== 'all') {
                $filteredQuery->where(
                    'pd.inWardStatus',
                    $status === 'Present' ? 1 : 0
                );
            }

            $applyBranch($filteredQuery);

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
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0);

        if ($status !== 'all') {
            $dataQuery->where(
                'pd.inWardStatus',
                $status === 'Present' ? 1 : 0
            );
        }

        $applyBranch($dataQuery);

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
        $data = $rows->map(function($r) use ($companyName) {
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

    public function branchWiseInventory()
    {
        return view('employee.salesmanager.branch_wise_inventory');
    }

    public function branchWiseInventoryData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;
    
        // -------------------------------------------------------
        // 1) FETCH ALL BRANCHES (dynamic) — Main Branch first
        // -------------------------------------------------------
        $branches = DB::table('branch')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('id')
            ->select('id', 'branchName')
            ->get();
    
        $allBranches = collect([
            (object)['id' => 0, 'branchName' => $companyName]
        ])->merge($branches);
    
        // -------------------------------------------------------
        // 2) STOCK DATA grouped by model → colour → branch
        // -------------------------------------------------------
        $stockRows = DB::table('purchasedetails as pd')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'pd.vehicleitemId')
            ->leftJoin('models as m',       'm.id',  '=', 'vi.modelsId')
            ->leftJoin('variant as va',     'va.id', '=', 'vi.variantId')
            ->leftJoin('colour as c',       'c.id',  '=', 'vi.colourId')
            ->select(
                'm.id   as modelId',
                'm.modelName',
                'va.id   as variantId',
                'va.variantName',
                'c.id   as colourId',
                'c.colourName',
                DB::raw('COALESCE(pd.branchId, 0) as branchId'),
                DB::raw('COUNT(*) as stockTotal')
            )
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0)
            ->where('pd.inWardStatus', 1)
            ->where('m.delete', 0)
            ->where('c.delete', 0)
            ->groupBy(
                'm.id', 'm.modelName',
                'va.id', 'va.variantName',
                'c.id', 'c.colourName',
                DB::raw('COALESCE(pd.branchId, 0)')
            )
            ->get();
    
        // -------------------------------------------------------
        // 3) PIVOT: model → colour → branchId → stockTotal
        // -------------------------------------------------------
        $pivot = [];
        foreach ($stockRows as $row) {
            $mid = $row->modelId;
            $cid = $row->colourId;
    
            if (!isset($pivot[$mid][$cid])) {
                $pivot[$mid][$cid] = [
                    'modelId'     => $mid,
                    'colourId'    => $cid,
                    'modelName'   => $row->modelName,
                    'variantName' => $row->variantName ?? '-',
                    'colourName'  => $row->colourName,
                    'branches'    => [],
                ];
            }
            $pivot[$mid][$cid]['branches'][$row->branchId] = (int) $row->stockTotal;
        }
    
        // -------------------------------------------------------
        // 4) BUILD RESPONSE ROWS + COLUMN TOTALS
        //    modelRowspan = number of colour rows for that model
        //    (only first colour row gets value > 0; rest get 0 = skip td)
        // -------------------------------------------------------
        $tableRows  = [];
        $srNo       = 1;
        $colTotals  = array_fill(0, count($allBranches), 0);
        $grandTotal = 0;
    
        $branchIds = $allBranches->pluck('id')->toArray();
    
        foreach ($pivot as $colours) {
            $colourCount = count($colours);
            $firstColour = true;
    
            foreach ($colours as $info) {
                $branchQtys = [];
                $rowTotal   = 0;
    
                foreach ($branchIds as $idx => $bid) {
                    $qty             = $info['branches'][$bid] ?? 0;
                    $branchQtys[]    = $qty;
                    $rowTotal        += $qty;
                    $colTotals[$idx] += $qty;
                    $grandTotal      += $qty;
                }
    
                $tableRows[] = [
                    'srNo'         => $srNo++,
                    'modelId'      => Crypt::encryptString((string) $info['modelId']),
                    'colourId'     => Crypt::encryptString((string) $info['colourId']),
                    'modelName'    => $info['modelName'],
                    'variantName'  => $info['variantName'],
                    'colourName'   => $info['colourName'],
                    'branches'     => $branchQtys,
                    'rowTotal'     => $rowTotal,
                    'modelRowspan' => $firstColour ? $colourCount : 0,
                ];
    
                $firstColour = false;
            }
        }
    
        return response()->json([
            'branches'   => $allBranches->values(),
            'rows'       => $tableRows,
            'colTotals'  => $colTotals,
            'grandTotal' => $grandTotal,
        ]);
    }

    public function branchWiseInventoryDetail(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        try {
            $modelId  = (int) Crypt::decryptString($request->input('modelId'));
            $colourId = (int) Crypt::decryptString($request->input('colourId'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid parameters'], 422);
        }

        // branchId null/empty aane ka matlab TOTAL icon click hua he -> saari branches
        $branchParam = $request->input('branchId');
        $showBranch  = ($branchParam === null || $branchParam === '');

        $query = DB::table('purchasedetails as pd')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'pd.vehicleitemId')
            ->leftJoin('variant as va', 'va.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->leftJoin('branch as b', 'b.id', '=', 'pd.branchId')
            ->select([
                'pd.chassisNo',
                'va.variantName',
                'c.colourName',
                'pd.batteryNo',
                'pd.keyNo',
                'pd.chargerNo',
                'pd.motorNo',
                DB::raw("COALESCE(NULLIF(b.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
            ])
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0)
            ->where('pd.inWardStatus', 1)
            ->where('vi.modelsId', $modelId)
            ->where('vi.colourId', $colourId);

        if (!$showBranch) {
            $branchId = (int) $branchParam;
            if ($branchId === 0) {
                $query->where(function ($q) {
                    $q->whereNull('pd.branchId')->orWhere('pd.branchId', 0);
                });
            } else {
                $query->where('pd.branchId', $branchId);
            }
        }

        $rows = $query->get();

        return response()->json([
            'rows'       => $rows,
            'showBranch' => $showBranch,
        ]);
    }

}