<?php

namespace App\Http\Controllers\MainBranch;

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
use App\Models\Purchaseorderdetails;
use App\Models\Purchasepriceupdatehistory;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Exception;

class VehiclePurchaseOrderController extends Controller
{

    public function index()
    {
        return view('mainbranch.vehicle_purchase_order'); // keep your blade name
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
        $total = DB::table('purchaseorder')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('purchaseorder as po')
            ->leftJoin('useraccount as ua', 'po.useraccountId', '=', 'ua.id')
            ->where('po.companyId', $companyId)
            ->where('po.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('po.orderNo', 'like', "%{$search}%")
                ->orWhere('po.totalValue', 'like', "%{$search}%")
                ->orWhere('po.cgstAmount', 'like', "%{$search}%")
                ->orWhere('po.sgstAmount', 'like', "%{$search}%")
                ->orWhere('po.igstAmount', 'like', "%{$search}%")
                ->orWhere('po.groundTotal', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $filteredQuery->count();


        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('purchaseorder as po')
            ->leftJoin('useraccount as ua', 'po.useraccountId', '=', 'ua.id')
            ->leftJoin('branch as b', 'po.branchId', '=', 'b.id')
            ->leftJoin('purchaseorderdetails as pod', function ($join) {
                $join->on('pod.purchaseorderId', '=', 'po.id')
                    ->where('pod.delete', 0);
            })
            ->select([
                'po.id',
                'ua.accountName',
                'po.orderNo',
                'po.totalValue',
                'po.cgstAmount',
                'po.sgstAmount',
                'po.igstAmount',
                'po.groundTotal',
                DB::raw('SUM(pod.quantity) as qtyTotal'),
                DB::raw("DATE_FORMAT(po.date, '%d-%m-%Y') as date"),
                DB::raw("IFNULL(b.branchName, " . DB::getPdo()->quote($companyName) . ") as branchName"),
            ])
            ->where('po.companyId', $companyId)
            ->where('po.delete', 0)
            ->groupBy(
                'po.id',
                'ua.accountName',
                'po.orderNo',
                'po.totalValue',
                'po.cgstAmount',
                'po.sgstAmount',
                'po.igstAmount',
                'po.groundTotal',
                'po.date',
                'b.branchName'
            );

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('po.orderNo', 'like', "%{$search}%")
                ->orWhere('po.totalValue', 'like', "%{$search}%")
                ->orWhere('po.cgstAmount', 'like', "%{$search}%")
                ->orWhere('po.sgstAmount', 'like', "%{$search}%")
                ->orWhere('po.igstAmount', 'like', "%{$search}%")
                ->orWhere('po.groundTotal', 'like', "%{$search}%");
            });
        }

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'po.id', 
            1=>'ua.accountName',
            2=>'po.orderNo', 
            3=>'p.groundTotal', 
            4=>'qtyTotal',
            5=>'cgstAmount',
            6=>'sgstAmount',
            7=>'igstAmount',
            8=>'totalValue',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'po.id';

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
                'groundTotal' => $r->groundTotal,
                'qtyTotal' => $r->qtyTotal,
                'totalValue' => $r->totalValue,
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

    public function add()
    {
        $companyId = Session::get('company_id');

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

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $orderNo = $this->vehiclePurchaseOrderNoGenerate($companyId);

        // pass everything to view
        return view('mainbranch.vehicle_purchase_order_add', compact('countries', 'branchs', 'groupList', 'orderNo','usercompany'));
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $purchaseorder = Purchaseorder::where('id', $id)
            ->where('companyId', $companyId)
            ->first();

        $purchaseorderdetails = Purchaseorderdetails::with('vehicleitem.variant')
            ->where('purchaseorderId', $id)
            ->get();

        $branchs = Branch::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $groupList = Vehiclegroup::where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        // pass everything to view
        return view('mainbranch.vehicle_purchase_order_edit', compact('purchaseorder','purchaseorderdetails','branchs','groupList','usercompany'));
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

            // -------------------------
            // 1. VALIDATION
            // -------------------------
            $request->validate([
                'useraccountId'   => 'required|integer',
                'items'           => 'required|array|min:1',
                'items.*.vehicleitemId'      => 'required',
                'items.*.quantity'    => 'required|numeric',
                'items.*.purchasePrice' => 'required|numeric',
                'items.*.gstPercent'  => 'required|numeric',
            ]);

            // -------------------------
            // 2. INSERT MAIN PURCHASE
            // -------------------------
            $purchaseorder = Purchaseorder::create([
                'companyId'       => $companyId,
                'companyyearId'   => $companyyearId,
                'date'            => date('Y-m-d'),
                'useraccountId'   => $request->useraccountId,
                'orderNo'         => $request->orderNo,
                'branchId'        => $request->branchId,
                'narration'       => $request->narration,
                'totalValue'      => $request->totalValue,
                'gstAmount'       => $request->gstAmount,
                'cgstAmount'      => $request->cgstAmount,
                'sgstAmount'      => $request->sgstAmount,
                'igstAmount'      => $request->igstAmount,
                'actualGroundTotal'     => $request->actualGroundTotal,
                'groundTotal'     => $request->groundTotal,

                'createdBy' => $branchId,
                'createdType' => 'Main Branch',
            ]);

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            foreach ($request->items as $row) {
                Purchaseorderdetails::create([
                    'purchaseorderId' => $purchaseorder->id,
                    'companyId' => $companyId,
                    'vehicleitemId' => $row['vehicleitemId'],
                    'quantity' => $row['quantity'],
                    'purchasePrice' => $row['purchasePrice'],
                    'gstPercent' => $row['gstPercent'],
                    'netAmount' => $row['netAmount'],

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Vehicle purchase order saved successfully!',
                'id'      => $purchaseorder->id
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId = Session::get('company_id');
            $branchId = Session::get('branchId');

            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }
            // ────────────────────────────────────────────────
            // 1. VALIDATION
            // ────────────────────────────────────────────────
            $validated = $request->validate([
                'purchaseorderId'          => 'required|integer',

                'totalValue'          => 'required|numeric|min:0',
                'gstAmount'           => 'required|numeric|min:0',
                'cgstAmount'          => 'required|numeric|min:0',
                'sgstAmount'          => 'required|numeric|min:0',
                'igstAmount'          => 'required|numeric|min:0',
                'actualGroundTotal'   => 'required|numeric|min:0',
                'groundTotal'         => 'required|numeric|min:0',

                'items'               => 'required|array|min:1',
                'items.*.vehicleitemId'   => 'required|integer',
                'items.*.quantity'        => 'required|numeric|min:1',
                'items.*.purchasePrice'   => 'required|numeric|min:0',
                'items.*.gstPercent'      => 'required|numeric|min:0|max:100',

                // If you send purchaseorderdetailsId for existing items
                'items.*.purchaseorderdetailsId'      => 'nullable|integer',
            ]);

            // ────────────────────────────────────────────────
            // 2. Find existing purchaseorder
            // ────────────────────────────────────────────────
            $purchaseorder = Purchaseorder::where('id', $request->purchaseorderId)
                ->where('companyId', $companyId)
                ->firstOrFail();

            // ────────────────────────────────────────────────
            // 3. Update main Purchase record
            // ────────────────────────────────────────────────
            $purchaseorder->update([

                'totalValue'          => $request->totalValue,
                'gstAmount'           => $request->gstAmount,
                'cgstAmount'          => $request->cgstAmount,
                'sgstAmount'          => $request->sgstAmount,
                'igstAmount'          => $request->igstAmount,
                'actualGroundTotal'   => $request->actualGroundTotal,
                'groundTotal'         => $request->groundTotal,

            ]);

            // ────────────────────────────────────────────────
            // 4. Handle Purchase Details (sync-like behavior)
            // ────────────────────────────────────────────────
            $incomingDetailIds = collect($request->items)
                ->pluck('purchaseorderdetailsId')
                ->filter()
                ->map(fn($id) => (int)$id)
                ->toArray();

            // Delete items that are no longer present
            Purchaseorderdetails::where('purchaseorderId', $purchaseorder->id)
                ->whereNotIn('id', $incomingDetailIds)
                ->delete();

            // Process each incoming item
            foreach ($request->items as $item) {
                $detailData = [
                    'companyId'             => $companyId,
                    'purchaseorderId'       => $purchaseorder->id,
                    'vehicleitemId'         => $item['vehicleitemId'],
                    'quantity'              => $item['quantity'],
                    'purchasePrice'         => $item['purchasePrice'],
                    'gstPercent'            => $item['gstPercent'],
                    'netAmount'             => $item['netAmount'] ?? 0,

                    'createdBy' => $branchId,
                    'createdType' => 'Main Branch',
                ];

                if (!empty($item['purchaseorderdetailsId'])) {
                    // Update existing detail
                    $detail = Purchaseorderdetails::where('id', $item['purchaseorderdetailsId'])
                        ->where('purchaseorderId', $purchaseorder->id)
                        ->first();

                    if ($detail) {
                        $detail->update($detailData);
                    }
                } else {
                    // Create new detail
                    Purchaseorderdetails::create($detailData);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Purchase order bill updated successfully!',
                'id'      => $purchaseorder->id
            ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update purchase bill',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function orderData(Request $request)
    {

        $purchaseorderId = $request->purchaseorderId;

        $purchaseOrder = Purchaseorder::where('id', $purchaseorderId)
            ->first();

        $purchaseOrderDetails = Purchaseorderdetails::leftJoin('vehicleitem as vi', 'purchaseorderdetails.vehicleitemId', '=', 'vi.id')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->where('purchaseorderId', $purchaseorderId)
            ->where('purchaseorderdetails.delete', 0)
            ->select([
                'purchaseorderdetails.*',
                'm.modelName',
                'v.variantName',
                'v.subsidy',
                'c.colourName',
                'vi.itemName',
                'vi.codeNo',
            ])
            ->get();

        return response()->json([
            'status' => true,
            'purchaseOrder'   => $purchaseOrder,
            'purchaseOrderDetails'   => $purchaseOrderDetails,
        ]);
    }

}
