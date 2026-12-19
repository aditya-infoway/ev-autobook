<?php

namespace App\Http\Controllers;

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
        $companyId   = Session::get('companyId');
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

        return view('pages.vehicle_stock_register', compact('branchList', 'mainBranchName', 'hasMainStock'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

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

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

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

    public function soldOutData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN QUERY
        $baseQuery = DB::table('lead as l')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('company as cm', 'cm.id', '=', 'b.createdBy')
            ->whereNotNull('b.id')
            ->whereNotNull('b.invoiceDate')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'vi.itemName',
                'l.quotationNo',
                'ua.accountName',
                'ua.mobileNo',
                'cm.companyName',
                'pd.chassisNo',
                'pd.engineNo',
                'pd.muNo',
                'pd.keyNo',
                'pd.batteryMake',
                'pd.batteryNo',
                'pd.fr',
                'pd.pr',
                'b.invoiceNo',
                'b.createdType',
                DB::raw("DATE_FORMAT(pd.mfgDate, '%d-%m-%Y') as mfgDate"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        $recordsTotal = DB::table('lead')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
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

    public function soldOutStock()
    {
        // loads blade that contains datatable + modals
        return view('pages.sold_out_stock'); // keep your blade name
    }

    public function allotedInventory()
    {

        return view('pages.alloted_inventory');
    }

    public function allotedInventoryData(Request $request)
    {
        $companyId = Session::get('companyId');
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
        $total = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->count();


        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('lead as l')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('purchase as p', 'pd.purchaseId', '=', 'p.id')
            ->leftJoin('useraccount as cua', 'l.useraccountId', '=', 'cua.id')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->select([
                'pd.id',
                'l.quotationNo',
                'cua.accountName as customerName',
                'cua.mobileNo as customerMobileNo',
                'b.invoiceAmount',
                'ua.accountName',
                'vi.itemName',
                'vi.typeofFuel',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'p.billNo',
                'pd.muNo',
                'pd.keyNo',
                'pd.batteryMake',
                'pd.batteryNo',
                'pd.fr',
                'pd.pr',
                'pd.grnNumber',
                'pd.stockActive',
                'pd.chassisNo',
                'pd.engineNo',
                'pd.inWardStatus',
                DB::raw("DATE_FORMAT(pd.mfgDate, '%d-%m-%Y') as mfgDate"),
                DB::raw("DATE_FORMAT(pd.grnDate, '%d-%m-%Y') as grnDate"),
                DB::raw("DATE_FORMAT(pd.grnRecordDate, '%d-%m-%Y') as grnRecordDate")
            ])
            ->where('pd.companyId', $companyId)
            ->where('l.companyId', $companyId)
            ->where('pd.delete', 0)
            ->whereNull('b.invoiceDate')
            ->whereNotNull('b.orderDate')
            ->where('l.delete', 0);

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('cua.accountName', 'like', "%{$search}%")
                ->orWhere('vi.itemName', 'like', "%{$search}%")
                ->orWhere('vi.typeofFuel', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('p.billNo', 'like', "%{$search}%")
                ->orWhere('pd.muNo', 'like', "%{$search}%")
                ->orWhere('pd.keyNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryMake', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                ->orWhere('pd.fr', 'like', "%{$search}%")
                ->orWhere('pd.pr', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('pd.engineNo', 'like', "%{$search}%")
                ->orWhere('pd.grnNumber', 'like', "%{$search}%");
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
            10=>'pd.batteryMake',
            11=>'pd.batteryNo',
            12=>'pd.fr',
            13=>'pd.pr',
            14=>'pd.grnNumber',
            15=>'pd.stockActive',
            16=>'pd.chassisNo',
            16=>'pd.engineNo',
            17=>'pd.inWardStatus',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

        $recordsFiltered = $dataQuery->count();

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
                'quotationNo' => $r->quotationNo,
                'customerName' => $r->customerName,
                'customerMobileNo' => $r->customerMobileNo,
                'invoiceAmount' => $r->invoiceAmount,
                'accountName' => $r->accountName,
                'itemName' => $r->itemName,
                'typeofFuel' => $r->typeofFuel,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'billNo' => $r->billNo,
                'chassisNo' => $r->chassisNo,
                'engineNo' => $r->engineNo,
                'muNo' => $r->muNo,
                'keyNo' => $r->keyNo,
                'batteryMake' => $r->batteryMake,
                'batteryNo' => $r->batteryNo,
                'fr' => $r->fr,
                'pr' => $r->pr,
                'grnNumber' => $r->grnNumber,
                'stockActive' => $r->stockActive,
                'mfgDate' => $r->mfgDate,
                'grnDate' => $r->grnDate,
                'grnRecordDate' => $r->grnRecordDate,
                'inWardStatus' => $r->inWardStatus,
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

    public function inventoryOverview()
    {
        $companyId = Session::get('companyId');

       $leadCounts = DB::table('lead as l')
            ->selectRaw("
                SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) as hotLead,
                SUM(CASE WHEN l.leadStatus = 'Warm' THEN 1 ELSE 0 END) as warmLead,
                SUM(CASE WHEN l.leadStatus = 'Cold' THEN 1 ELSE 0 END) as coldLead,
                SUM(CASE WHEN l.leadStatus = 'Booked' THEN 1 ELSE 0 END) as bookedLead
            ")
            ->where('l.companyId', $companyId)
            ->where('l.delete', false)
            ->first();

        $hotLead    = $leadCounts->hotLead ?? 0;
        $warmLead   = $leadCounts->warmLead ?? 0;
        $coldLead   = $leadCounts->coldLead ?? 0;
        $bookedLead = $leadCounts->bookedLead ?? 0;

        return view('pages.inventory_overview', compact('hotLead','warmLead','coldLead','bookedLead'));
    }

    public function inventoryOverviewChart(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $start = $request->startDate;
        $end   = $request->endDate;

        // ----------------------------
        // A) CHART — MODEL GROUP BY
        // ----------------------------
        $chart = DB::table('purchasedetails as pd')
            ->leftJoin('vehicleitem as vi', 'vi.id', 'pd.vehicleitemId')
            ->leftJoin('models as m', 'm.id', 'vi.modelsId')
            ->select(
                'm.modelName',
                DB::raw("COUNT(*) as total")
            )
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->where('m.delete', 0)
            ->where('pd.isBooked', 0)
            ->groupBy('m.modelName')
            ->get();

        $chartData = [
            'labels' => $chart->pluck('modelName'),
            'values' => $chart->pluck('total')
        ];

        // ----------------------------
        // B) MODEL ANALYSIS TABLE (Corrected)
        // ----------------------------

        // =====================================================
        // SELL SUBQUERY (LEAD TABLE)
        // =====================================================
       $sellSub = DB::table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')

            ->select(
                'l.modelsId',
                DB::raw("COUNT(*) as sellCount")
            )

            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)

            ->where('l.delete', 0)

            // ONLY INVOICED SALES
            ->whereNotNull('b.invoiceDate')

            // DATE FILTER
            ->when(!empty($start) && !empty($end), function ($q) use ($start, $end) {
                $q->whereBetween(
                    DB::raw("DATE(b.invoiceDate)"),
                    [$start, $end]
                );
            })
            ->groupBy('l.modelsId');

        // =====================================================
        // PURCHASE SUBQUERY (MODEL WISE PURCHASE COUNT)
        // =====================================================
        $purchaseSub = DB::table('purchasedetails as pd')
            ->leftJoin('vehicleitem as vi', 'vi.id', 'pd.vehicleitemId')
            ->leftJoin('purchase as p', 'p.id', 'pd.purchaseId')
            ->select(
                'vi.modelsId',
                DB::raw("SUM(CASE WHEN pd.inWardStatus = 1 THEN 1 ELSE 0 END) as purchaseCount"),
            )
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0)

            // DATE FILTER
            ->when(!empty($start) && !empty($end), function ($q) use ($start, $end) {
                $q->whereBetween(DB::raw("DATE(p.purchaseDate)"), [$start, $end]);
            })

            ->groupBy('vi.modelsId');

        $modelAnalysis = DB::table('purchasedetails as pd')
            ->leftJoin('vehicleitem as vi', 'vi.id', 'pd.vehicleitemId')
            ->leftJoin('models as m', 'm.id', 'vi.modelsId')
            // PURCHASE JOIN
            ->leftJoinSub($purchaseSub, 'P', function ($join) {
                $join->on('P.modelsId', '=', 'm.id');
            })

            // SELL JOIN
            ->leftJoinSub($sellSub, 'S', function ($join) {
                $join->on('S.modelsId', '=', 'm.id');
            })
            ->select(
                'm.modelName',

                // TOTAL enquiries (without status filter)
                DB::raw("COUNT(*) as total"),

                // STATUS-WISE COUNTS (filtered inside CASE only)
                DB::raw("SUM(CASE WHEN pd.inWardStatus = '1' THEN 1 ELSE 0 END) as inventory"),
                DB::raw("SUM(CASE WHEN pd.inWardStatus = '0' THEN 1 ELSE 0 END) as transit"),

                DB::raw("MAX(COALESCE(P.purchaseCount,0)) as purchaseCount"),

                DB::raw("MAX(COALESCE(S.sellCount,0)) as sellCount"),
            )
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->where('m.delete', 0)
            ->where('pd.isBooked', 0)
            ->groupBy('m.id', 'm.modelName')
            ->get();

        // FOOTER TOTAL
        $footer = [
            'totalInventory' => $modelAnalysis->sum('inventory'),
            'totalTransit' => $modelAnalysis->sum('transit'),
            'totalPurchase' => $modelAnalysis->sum('purchaseCount'),
            'totalSell' => $modelAnalysis->sum('sellCount'),
        ];

        return response()->json([
            'chart' => $chartData,
            'modelAnalysis' => $modelAnalysis,
            'footer' => $footer,
        ]);
    }

    public function inventoryOverviewData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // LEAD SUBQUERY
        $leadSub = DB::table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS receivedAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    AND voucherType IN ('CASH RECEIPT','BANK RECEIPT')
                    GROUP BY leadId
                ) as p
            "), 'p.leadId', '=', 'l.id')
            ->selectRaw("
                l.modelsId,
                l.variantId,
                l.colourId,
                SUM(CASE WHEN l.leadStatus = 'Hot' THEN 1 ELSE 0 END) AS hot,
                SUM(CASE WHEN l.leadStatus = 'Lost' THEN 1 ELSE 0 END) AS lost,
                
                SUM(CASE 
                    WHEN IFNULL(p.receivedAmount,0) != 0
                    AND (COALESCE(b.invoiceAmount, l.totalAmount) - IFNULL(p.receivedAmount,0)) != 0
                    THEN 1 ELSE 0 
                END) AS booked
            ")
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->groupBy('l.modelsId', 'l.variantId', 'l.colourId');

        $leadBookSub = DB::table('lead')
            ->selectRaw("
                modelsId,
                variantId,
                colourId,
                COUNT(*) AS leadCount
            ")
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('delete', 0)
            ->whereIn('leadStatus', ['Hot','Booked'])
            ->groupBy('modelsId','variantId','colourId');

        // STOCK SUBQUERY
        $stockSub = DB::table('vehicleitem as vi')
            ->join('purchasedetails as pd', 'pd.vehicleitemId', '=', 'vi.id')
            ->selectRaw("
                vi.modelsId,
                vi.variantId,
                vi.colourId,
                SUM(pd.quantity) AS stock
            ")
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', 0)
            ->where('pd.delete', 0)
            ->where('pd.isBooked', 0)
            ->where('pd.inWardStatus', 1)
            ->groupBy('vi.modelsId','vi.variantId','vi.colourId');

        // Transit SUBQUERY
        $transitSub = DB::table('vehicleitem as vi')
            ->join('purchasedetails as pd', 'pd.vehicleitemId', '=', 'vi.id')
            ->selectRaw("
                vi.modelsId,
                vi.variantId,
                vi.colourId,
                SUM(CASE WHEN pd.inWardStatus = 0 THEN 1 ELSE 0 END) as transit
            ")
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', 0)
            ->where('pd.delete', 0)
            ->groupBy('vi.modelsId','vi.variantId','vi.colourId');

        // MAIN QUERY
        $baseQuery = DB::table('models as m')
            ->leftJoin('variant as v', function($q){
                $q->on('v.modelsId', '=', 'm.id')->where('v.delete', 0);
            })
            ->leftJoin('colour as c', function($q){
                $q->on('c.variantId', '=', 'v.id')->where('c.delete', 0);
            })
            ->whereNotNull('v.id')
            ->whereNotNull('c.id')
            ->leftJoinSub($leadSub, 'L', function($j){
                $j->on('L.modelsId', '=', 'm.id')
                ->on('L.variantId', '=', 'v.id')
                ->on('L.colourId', '=', 'c.id');
            })
            ->leftJoinSub($leadBookSub, 'LB', function($j){
                $j->on('LB.modelsId', '=', 'm.id')
                ->on('LB.variantId', '=', 'v.id')
                ->on('LB.colourId', '=', 'c.id');
            })
            ->leftJoinSub($stockSub, 'S', function($j){
                $j->on('S.modelsId', '=', 'm.id')
                ->on('S.variantId', '=', 'v.id')
                ->on('S.colourId', '=', 'c.id');
            })
            ->leftJoinSub($transitSub, 'T', function($j){
                $j->on('T.modelsId', '=', 'm.id')
                ->on('T.variantId', '=', 'v.id')
                ->on('T.colourId', '=', 'c.id');
            })
            ->where('m.companyId', $companyId)
            ->where('m.delete', 0)
            ->where(function ($q) {
                $q->whereRaw("COALESCE(L.hot, 0) > 0")
                ->orWhereRaw("COALESCE(L.booked, 0) > 0")
                ->orWhereRaw("COALESCE(S.stock, 0) > 0")
                ->orWhereRaw("COALESCE(T.transit, 0) > 0");
            })
            ->select([
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'c.id as colourId',
                DB::raw("COALESCE(L.hot, 0) AS hot"),
                DB::raw("COALESCE(L.lost, 0) AS lost"),
                DB::raw("COALESCE(L.booked, 0) AS booked"),
                DB::raw("COALESCE(S.stock, 0) AS stock"),
                DB::raw("COALESCE(T.transit, 0) AS transit"),
                DB::raw("
                    GREATEST(
                        (COALESCE(S.stock,0) + COALESCE(T.transit,0) - COALESCE(LB.leadCount,0)),
                        0
                    ) AS purchaseOrder
                ")
            ]);

        // SEARCH
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $baseQuery->count();

        // FETCH DATA
        // $data = $baseQuery->skip($start)->take($length)->get();
        // PURCHASE ORDER DESC
        // =========================
        $data = $baseQuery
            ->orderByRaw("
                GREATEST(
                    (
                        COALESCE(S.stock,0)
                        + COALESCE(T.transit,0)
                        - COALESCE(LB.leadCount,0)
                    ),
                    0
                ) DESC
            ")
            ->skip($start)
            ->take($length)
            ->get();

        // Encrypt colour ID for each row
        foreach ($data as $row) {
            $row->encryptedColourId = Crypt::encryptString((string)$row->colourId);
        }

        $recordsTotal = DB::table('models')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function branchWiseInventory()
    {
        $companyId = Session::get('companyId');


        return view('pages.branch_wise_inventory');
    }

    public function branchWiseInventoryData(Request $request)
    {
        $companyId = Session::get('companyId');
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
        $companyId = Session::get('companyId');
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
                'pd.id', 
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

        $rows = $query->get()->map(function ($r) {
            $r->encryptedId = Crypt::encryptString((string) $r->id);
            return $r;
        });

        return response()->json([
            'rows'       => $rows,
            'showBranch' => $showBranch,
        ]);
    }

    public function chassisRegister()
    {
        return view('pages.chassis_register');
    }

    public function chassisRegisterData(Request $request)
    {
        $companyId = Session::get('companyId');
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
        $total = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'pd.purchaseId', '=', 'p.id')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->leftJoin('booking as b', 'pd.id', '=', 'b.purchasedetailsId')
            ->leftJoin('lead as l', 'b.leadId', '=', 'l.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->select([
                'pd.id',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.quotationNo',
                'b.bookingNo',
                'b.requestStatus',
                'pd.keyNo',
                'pd.motorNo',
                'pd.batteryNo',
                'pd.chargerNo',
                'pd.chassisNo',
                'pd.inWardStatus',
                'pd.isBooked',
                'p.billNo',
                'p.purchaseBillNo',
            ])
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0);

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('pd.keyNo', 'like', "%{$search}%")
                ->orWhere('pd.motorNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                ->orWhere('pd.chargerNo', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $dataQuery->count();

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'pd.id', 
            1=>'ua.accountName',
            2=>'m.modelName',
            3=>'v.variantName',
            4=>'c.colourName',
            5=>'pd.motorNo',
            6=>'pd.batteryNo',
            7=>'pd.chargerNo',
            8=>'pd.batchNumber',
            9=>'pd.chassisNo',
            10=>'pd.inWardStatus',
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
                'mobileNo' => $r->mobileNo,
                'cityName' => $r->cityName,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'quotationNo' => $r->quotationNo,
                'bookingNo' => $r->bookingNo,
                'chassisNo' => $r->chassisNo,
                'keyNo' => $r->keyNo,
                'motorNo' => $r->motorNo,
                'batteryNo' => $r->batteryNo,
                'chargerNo' => $r->chargerNo,
                'billNo' => $r->billNo,
                'purchaseBillNo' => $r->purchaseBillNo,
                'inWardStatus' => $r->inWardStatus,
                'isBooked' => $r->isBooked,
                'requestStatus' => $r->requestStatus
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function stockHistory($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId   = Session::get('companyId');
        $usercompany = UserCompany::where('companyId', $companyId)->first();
        $mainName    = $usercompany->companyName ?? 'Main Branch';

        // ── 1) Stock + purchase (inward) details ──
        $stock = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'p.id', '=', 'pd.purchaseId')
            ->leftJoin('useraccount as sup', 'sup.id', '=', 'p.useraccountId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'pd.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->leftJoin('branch as cb', 'cb.id', '=', 'pd.branchId')
            ->leftJoin('company as com', function ($j) {
                $j->on('com.id', '=', 'p.createdBy')->where('p.createdType', 'Super Admin');
            })
            ->select([
                'pd.id', 'pd.chassisNo', 'pd.batteryNo', 'pd.motorNo', 'pd.keyNo', 'pd.chargerNo',
                'pd.branchId', 'pd.inWardStatus', 'pd.stockTransferVerify', 'pd.isBooked',
                'pd.inWardDate', 'pd.inWardTime',
                'vi.itemName', 'm.modelName', 'v.variantName', 'c.colourName',
                'p.billNo', 'p.purchaseBillNo', 'p.purchaseDate', 'p.createdType as purchaseCreatedType',
                'sup.accountName as supplierName',
                'cb.branchName as currentBranchName',
                DB::raw("COALESCE(com.companyName, '-') as purchaseCreatedByName"),
            ])
            ->where('pd.id', $id)
            ->where('pd.companyId', $companyId)
            ->where('pd.delete', 0)
            ->first();

        if (!$stock) abort(404);

        // ── 2) Saari stock transfers (oldest -> newest) ──
        $transfers = DB::table('stocktransferdetails as std')
            ->join('stocktransfer as st', 'st.id', '=', 'std.stocktransferId')
            ->leftJoin('branch as fb', 'fb.id', '=', 'st.fromBranchId')
            ->leftJoin('branch as tb', 'tb.id', '=', 'st.toBranchId')
            ->leftJoin('company as com', function ($j) {
                $j->on('com.id', '=', 'st.createdBy')->where('st.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($j) {
                $j->on('br.id', '=', 'st.createdBy')->whereIn('st.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($j) {
                $j->on('emp.id', '=', 'st.createdBy')->whereNotIn('st.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'st.id', 'st.stockTransferCode', 'st.fromBranchId', 'st.toBranchId',
                'st.terms', 'st.groundTotal', 'st.createdType', 'st.created', 'st.date', 'st.entryDate',
                'fb.branchName as fromBranchName', 'tb.branchName as toBranchName',
                'std.chassisNo', 'std.batteryNo', 'std.motorNo', 'std.keyNo', 'std.chargerNo',
                'std.dealerPrice', 'std.superAdminVerify', 'std.isVerify',
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name, '-') as createdByName"),
            ])
            ->where('std.purchasedetailsId', $id)
            ->where('std.delete', 0)
            ->where('st.delete', 0)
            ->where('st.companyId', $companyId)
            ->orderBy('st.id', 'asc')
            ->get()
            ->map(function ($t) use ($mainName) {
                $t->fromName = ((int) $t->fromBranchId === 0) ? $mainName : $t->fromBranchName;
                $t->toName   = ((int) $t->toBranchId === 0) ? $mainName : $t->toBranchName;
                return $t;
            });

        // ── 3) Booking / sale (agar hua ho) ──
        $booking = DB::table('booking as b')
            ->leftJoin('lead as l', 'l.id', '=', 'b.leadId')
            ->leftJoin('useraccount as cua', 'cua.id', '=', 'l.useraccountId')
            ->select('b.bookingNo', 'b.invoiceNo', 'b.invoiceDate', 'b.requestStatus',
                    'cua.accountName as customerName', 'cua.mobileNo as customerMobile')
            ->where('b.purchasedetailsId', $id)
            ->where('b.delete', 0)
            ->orderByDesc('b.id')
            ->first();

        // ── 4) Current location label ──
        $currentLocation = ((int) $stock->branchId === 0) ? $mainName : ($stock->currentBranchName ?? '-');

        return view('pages.stock_history', compact('stock', 'transfers', 'booking', 'currentLocation', 'mainName'));
    }

    public function b2cReport()
    {
        return view('pages.b2c_report');
    }

    public function b2cReportGetData(Request $request)
    {
        $companyId = Session::get('companyId');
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
        $total = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'pd.purchaseId', '=', 'p.id')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->select([
                'pd.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'pd.chassisNo',
                'v.purchasePrice', 
                'v.purchasePriceTax',
                'v.salesPrice',
                
            ])
            ->where('pd.companyId', $companyId)
            ->where('pd.branchId', 0)
            ->where('pd.delete', 0);

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->Where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $dataQuery->count();

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'pd.id', 
            1=>'m.modelName',
            2=>'v.variantName',
            3=>'c.colourName',
            4=>'pd.chassisNo',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

        $rows = $dataQuery
                    ->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        /* format result */
        $data = $rows->map(function($r){
            $purchasePrice = (float) ($r->purchasePrice ?? 0); 
            $purchasePriceTax = (float) ($r->purchasePriceTax ?? 0); 

            // Purchase Price + Purchase Tax 
            $totalPurchasePrice = $purchasePrice + ($purchasePrice * $purchasePriceTax)/100; 
            $salesPrice = (float) ($r->salesPrice ?? 0); 

            $plAmount = $salesPrice - $totalPurchasePrice;

            return [
                'id' => $r->id,
                'encrypted_id' => Crypt::encryptString((string)$r->id),
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'chassisNo' => $r->chassisNo,
                'plAmount' => $plAmount,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function b2bReport()
    {
        return view('pages.pl_b2b_report');
    }

    public function b2bReportGetData(Request $request)
    {
        $companyId = Session::get('companyId');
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
        $total = DB::table('purchasedetails')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('purchasedetails as pd')
            ->leftJoin('purchase as p', 'pd.purchaseId', '=', 'p.id')
            ->leftJoin('vehicleitem as vi', 'pd.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->select([
                'pd.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'pd.chassisNo',
                'v.dealerPrice', 
                'v.dealerPriceTax',
                'v.salesPrice',
                
            ])
            ->where('pd.companyId', $companyId)
            ->where('pd.branchId', "!=", 0)
            ->where('pd.delete', 0);

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->Where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $dataQuery->count();

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'pd.id', 
            1=>'m.modelName',
            2=>'v.variantName',
            3=>'c.colourName',
            4=>'pd.chassisNo',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

        $rows = $dataQuery
                    ->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        /* format result */
        $data = $rows->map(function($r){
            $dealerPrice = (float) ($r->dealerPrice ?? 0); 
            $dealerPriceTax = (float) ($r->dealerPriceTax ?? 0); 

            // Purchase Price + Purchase Tax 
            $totalDealerPrice = $dealerPrice + ($dealerPrice * $dealerPriceTax)/100; 
            $salesPrice = (float) ($r->salesPrice ?? 0);

            $plAmount = $salesPrice - $totalDealerPrice;

            return [
                'id' => $r->id,
                'encrypted_id' => Crypt::encryptString((string)$r->id),
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'chassisNo' => $r->chassisNo,
                'plAmount' => $plAmount,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function vehicleLedger()
    {
        return view('pages.vehicle_ledger');
    }

    /**
     * Common query: table aur excel dono yahi use karte hain
     */
    private function vehicleLedgerQuery($companyId, $search = '')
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
        $companyId = Session::get('companyId');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);   // -1 => export ke liye saara data
        $search = trim($request->input('search.value', ''));

        $total    = (int) $this->vehicleLedgerQuery($companyId, '')->count();
        $filtered = (int) $this->vehicleLedgerQuery($companyId, $search)->count();

        $orderDir = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        $orderBy  = $this->vehicleLedgerOrderBy($request->input('order.0.column'));

        $query = $this->vehicleLedgerQuery($companyId, $search)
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