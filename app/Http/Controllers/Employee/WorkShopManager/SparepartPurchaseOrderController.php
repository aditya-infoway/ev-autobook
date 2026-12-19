<?php

namespace App\Http\Controllers\Employee\WorkShopManager;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Sparepartpurchaseorder;
use App\Models\Sparepartpurchaseorderdetails;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Exception;

class SparepartPurchaseOrderController extends Controller
{

    public function index()
    {
        return view('employee.workshopmanager.spare_part_purchase_order');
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
        $total = DB::table('sparepartpurchaseorder')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('sparepartpurchaseorder as po')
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
        $dataQuery = DB::table('sparepartpurchaseorder as po')
            ->leftJoin('useraccount as ua', 'po.useraccountId', '=', 'ua.id')
            ->leftJoin('branch as b', 'po.branchId', '=', 'b.id')
            ->leftJoin('sparepartpurchaseorderdetails as pod', function ($join) {
                $join->on('pod.sparepartpurchaseorderId', '=', 'po.id')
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
                DB::raw("(SELECT COUNT(*) FROM sparepartpurchaseorderdetails x
                    WHERE x.sparepartpurchaseorderId = po.id AND x.`delete` = 0
                    AND x.quantity > COALESCE((SELECT SUM(d.quantity) FROM sparepartpurchasedetails d
                            WHERE d.sparepartpurchaseorderdetailsId = x.id
                            AND d.inWardStatus = 1 AND d.`delete` = 0), 0)) as pendingItems"),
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
                'status' => ((int)$r->pendingItems > 0) ? 'Pending' : 'Verified',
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

        $orderNo = $this->sparePartPurchaseOrderNoGenerate($companyId);

        // pass everything to view
        return view('employee.workshopmanager.spare_part_purchase_order_add', compact('countries', 'branchs', 'groupList', 'orderNo','usercompany'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $companyId = Session::get('company_id');
            $companyyearId = Session::get('companyyearId');
            $employeeId = Session::get('employeeId');

            if (!$companyId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            // -------------------------
            // 1. VALIDATION
            // -------------------------
            $request->validate([
                'useraccountId'   => 'required|integer',
                'items'           => 'required|array|min:1',
                'items.*.sparepartitemId'      => 'required',
                'items.*.quantity'    => 'required|numeric',
                'items.*.purchasePrice' => 'required|numeric',
                'items.*.gstPercent'  => 'required|numeric',
            ]);

            // -------------------------
            // 2. INSERT MAIN PURCHASE
            // -------------------------
            $sparepartpurchaseorder = Sparepartpurchaseorder::create([
                'companyId'       => $companyId,
                'companyyearId'   => $companyyearId,
                'date'            => date('Y-m-d'),
                'useraccountId'   => $request->useraccountId,
                'orderNo'          => $request->orderNo,
                'branchId'        => $request->branchId,
                'narration'       => $request->narration,
                'totalValue'     => $request->totalValue,
                'gstAmount'     => $request->gstAmount,
                'cgstAmount'     => $request->cgstAmount,
                'sgstAmount'     => $request->sgstAmount,
                'igstAmount'     => $request->igstAmount,
                'actualGroundTotal'     => $request->actualGroundTotal,
                'groundTotal'     => $request->groundTotal,

                'createdBy' => $employeeId,
                'createdType' => 'WorkShop Manager',
            ]);

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            foreach ($request->items as $row) {
                Sparepartpurchaseorderdetails::create([
                    'sparepartpurchaseorderId' => $sparepartpurchaseorder->id,
                    'companyId' => $companyId,
                    'sparepartitemId' => $row['sparepartitemId'],
                    'quantity' => $row['quantity'],
                    'purchasePrice' => $row['purchasePrice'],
                    'gstPercent' => $row['gstPercent'],
                    'netAmount' => $row['netAmount'],

                    'createdBy' => $employeeId,
                    'createdType' => 'WorkShop Manager',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare part purchase order saved successfully!',
                'id'      => $sparepartpurchaseorder->id
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function details($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId = Session::get('company_id');

        $order = DB::table('sparepartpurchaseorder as po')
            ->leftJoin('useraccount as ua', 'po.useraccountId', '=', 'ua.id')
            ->leftJoin('branch as b', 'po.branchId', '=', 'b.id')
            ->where('po.id', $id)
            ->where('po.companyId', $companyId)
            ->where('po.delete', 0)
            ->select('po.*', 'ua.accountName', 'b.branchName',
                DB::raw("DATE_FORMAT(po.date, '%d-%m-%Y') as orderDate"))
            ->first();

        if (!$order) abort(404);

        if (empty($order->branchName)) {
            $order->branchName = UserCompany::where('companyId', $companyId)->value('companyName');
        }

        // Item-wise: ordered / purchased / verified
        $items = DB::table('sparepartpurchaseorderdetails as pod')
            ->leftJoin('sparepartitem as ai', 'pod.sparepartitemId', '=', 'ai.id')
            ->where('pod.sparepartpurchaseorderId', $id)
            ->where('pod.companyId', $companyId)
            ->where('pod.delete', 0)
            ->select([
                'pod.id', 'pod.quantity', 'pod.receivedQuantity', 'pod.purchasePrice', 'pod.gstPercent',
                'ai.itemName', 'ai.codeNo', 'ai.HSNCode', 'ai.unit', 'ai.serialNotype',
                DB::raw("(SELECT COALESCE(SUM(d.quantity),0) FROM sparepartpurchasedetails d
                        WHERE d.sparepartpurchaseorderdetailsId = pod.id
                        AND d.inWardStatus = 1 AND d.`delete` = 0) as verifiedQty"),
            ])
            ->get()
            ->map(function ($i) {
                $i->verifiedQty   = (float) $i->verifiedQty;
                $i->purchasedQty  = (float) $i->receivedQuantity;
                $i->notPurchased  = max(0, $i->quantity - $i->purchasedQty);  // abhi bill hi nahi hua
                $i->pendingQty    = max(0, $i->quantity - $i->verifiedQty);   // verify baki
                $i->status = $i->verifiedQty >= $i->quantity ? 'Verified'
                        : ($i->verifiedQty > 0 ? 'Partial' : 'Pending');
                return $i;
            });

        // Purchase / inward history (serial wise)
        $history = collect();
        if ($items->count()) {
            $history = DB::table('sparepartpurchasedetails as d')
                ->join('sparepartpurchase as p', 'd.sparepartpurchaseId', '=', 'p.id')
                ->leftJoin('sparepartitem as ai', 'd.sparepartitemId', '=', 'ai.id')
                ->whereIn('d.sparepartpurchaseorderdetailsId', $items->pluck('id'))
                ->where('d.delete', 0)
                ->orderBy('d.id')
                ->select([
                    'ai.itemName', 'ai.codeNo', 'p.billNo', 'p.purchaseBillNo',
                    DB::raw("DATE_FORMAT(p.purchaseDate, '%d-%m-%Y') as purchaseDate"),
                    'd.serialNo', 'd.quantity', 'd.inWardStatus',
                    DB::raw("DATE_FORMAT(d.inWardDate, '%d-%m-%Y') as inWardDate"),
                ])
                ->get();
        }

        $totals = [
            'ordered'  => $items->sum('quantity'),
            'verified' => $items->sum('verifiedQty'),
            'pending'  => $items->sum('pendingQty'),
        ];
        $orderStatus = $items->contains(fn($i) => $i->status !== 'Verified') ? 'Pending' : 'Verified';

        return view('employee.workshopmanager.spare_part_purchase_order_details',
            compact('order', 'items', 'history', 'totals', 'orderStatus'));
    }

    public function orderData(Request $request)
    {
        $companyId = Session::get('company_id');
        $sparepartpurchaseorderId = $request->sparepartpurchaseorderId;

        $sparepartPurchaseOrder = Sparepartpurchaseorder::where('id', $sparepartpurchaseorderId)
            ->where('companyId', $companyId)
            ->first();

        $sparepartPurchaseOrderdetails = Sparepartpurchaseorderdetails::leftJoin('sparepartitem as ai', 'sparepartpurchaseorderdetails.sparepartitemId', '=', 'ai.id')
            ->where('sparepartpurchaseorderdetails.sparepartpurchaseorderId', $sparepartpurchaseorderId)
            ->where('sparepartpurchaseorderdetails.companyId', $companyId)
            ->where('sparepartpurchaseorderdetails.delete', 0)
            ->select([
                'sparepartpurchaseorderdetails.*',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.listofGroup',
                'ai.unit',
                'ai.serialNotype',
                DB::raw('(sparepartpurchaseorderdetails.quantity - sparepartpurchaseorderdetails.receivedQuantity) as pendingQuantity'),
            ])
            ->get();

        return response()->json([
            'status' => true,
            'sparepartPurchaseOrder' => $sparepartPurchaseOrder,
            'sparepartPurchaseOrderdetails' => $sparepartPurchaseOrderdetails,
        ]);
    }

}
