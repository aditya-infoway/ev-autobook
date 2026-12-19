<?php

namespace App\Http\Controllers\Branch;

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
        return view('branch.vehicle_stock_register');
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
            // isVerify=0 wale stocktransferdetails join karo
            ->leftJoin('stocktransferdetails as std', function ($join) {
                $join->on('std.purchasedetailsId', '=', 'pd.id')
                    ->where('std.delete', 0);
            })
            ->leftJoin('stocktransfer as st', 'std.stocktransferId', '=', 'st.id')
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
            ->where('st.toBranchId', $branchId)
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
        return view('branch.branch_wise_inventory');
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

    public function vehicleLedger()
    {
        return view('branch.vehicle_ledger');
    }

    /**
     * Common query: table aur excel dono yahi use karte hain
     */
    private function vehicleLedgerQuery($companyId, $branchId, $search = '')
    {

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;
        
        $receivedSub = "(
            SELECT leadId, SUM(amount) AS receivedAmount
            FROM payment
            WHERE `delete` = 0
            AND managePayment = 'Lead'
            AND amount IS NOT NULL AND amount <> 0
            AND voucherType IN ('CASH RECEIPT','BANK RECEIPT')
            GROUP BY leadId
        ) as rp";

        $totalExpr = "IF(IFNULL(b.invoiceAmount,0) > 0, b.invoiceAmount, IFNULL(l.totalAmount,0))";

        $base = DB::table('booking as b')
            ->join('lead as l', 'l.id', '=', 'b.leadId')
            ->join('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('branch as br', 'br.id', '=', 'pd.branchId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin(DB::raw($receivedSub), 'rp.leadId', '=', 'l.id')
            ->where('b.companyId', $companyId)
            ->where('pd.branchId', $branchId)
            ->where('b.delete', 0)
            ->where('b.requestStatus', 1)
            ->where('b.purchasedetailsId', '!=', 0)
            ->where('l.delete', 0)
            ->select([
                'b.id as bookingId',
                'b.bookingNo',
                'pd.chassisNo',
                'ua.accountName',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                DB::raw("COALESCE(NULLIF(br.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as location"),
                DB::raw("{$totalExpr} as totalAmount"),
                DB::raw("IFNULL(rp.receivedAmount,0) as receivedAmount"),
                DB::raw("({$totalExpr} - IFNULL(rp.receivedAmount,0)) as pendingAmount"),
            ]);

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('b.bookingNo', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('br.branchName', 'like', "%{$search}%");
            });
        }

        return $base;
    }

    private function vehicleLedgerOrderBy($orderIndex)
    {
        $columnsMap = [
            1 => 'pd.chassisNo',
            2 => 'ua.accountName',
            3 => 'location',
            4 => 'totalAmount',
            5 => 'receivedAmount',
            6 => 'pendingAmount',
        ];

        return $columnsMap[$orderIndex] ?? 'b.id';
    }

    public function vehicleLedgerData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);   // -1 => export ke liye saara data
        $search = trim($request->input('search.value', ''));

        $total    = (int) $this->vehicleLedgerQuery($companyId, $branchId, '')->count();
        $filtered = (int) $this->vehicleLedgerQuery($companyId, $branchId, $search)->count();

        $orderDir = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        $orderBy  = $this->vehicleLedgerOrderBy($request->input('order.0.column'));

        $query = $this->vehicleLedgerQuery($companyId, $branchId, $search)
            ->orderBy($orderBy, $orderDir);

        if ($length !== -1) {
            $query->offset($start)->limit(max(1, $length));
        }

        $rows = $query->get();

        $data = $rows->map(function ($r) {
            return [
                'bookingId'      => $r->bookingId,
                'bookingNo'      => $r->bookingNo,
                'chassisNo'      => $r->chassisNo,
                'accountName'    => $r->accountName,
                'modelName'      => $r->modelName,
                'variantName'    => $r->variantName,
                'colourName'     => $r->colourName,
                'location'       => $r->location,
                'totalAmount'    => (float) $r->totalAmount,
                'receivedAmount' => (float) $r->receivedAmount,
                'pendingAmount'  => (float) $r->pendingAmount,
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