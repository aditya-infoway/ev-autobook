<?php

namespace App\Http\Controllers\Employee\RTO;

use App\Http\Controllers\Controller;
use App\Models\Accessoriespurchaseorder;
use App\Models\Accessoriespurchaseorderdetails;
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

class AccessoriesPurchaseOrderController extends Controller
{

    public function index()
    {
        return view('employee.rto.accessories_purchase_order'); // keep your blade name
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
        $total = DB::table('accessoriespurchaseorder')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->count();


        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('accessoriespurchaseorder as po')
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
        $dataQuery = DB::table('accessoriespurchaseorder as po')
            ->leftJoin('useraccount as ua', 'po.useraccountId', '=', 'ua.id')
            ->leftJoin('branch as b', 'po.branchId', '=', 'b.id')
            ->leftJoin('accessoriespurchaseorderdetails as pod', function ($join) {
                $join->on('pod.accessoriespurchaseorderId', '=', 'po.id')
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

        $orderNo = $this->accessoriesPurchaseOrderNoGenerate($companyId);

        // pass everything to view
        return view('employee.rto.accessories_purchase_order_add', compact('countries', 'branchs', 'groupList', 'orderNo','usercompany'));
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

        // pass everything to view
        return view('employee.rto.accessories_purchase_order_edit', compact('purchaseorder','purchaseorderdetails','branchs','groupList'));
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
                'items.*.accessoriesitemId'      => 'required',
                'items.*.quantity'    => 'required|numeric',
                'items.*.purchasePrice' => 'required|numeric',
                'items.*.gstPercent'  => 'required|numeric',
            ]);

            // -------------------------
            // 2. INSERT MAIN PURCHASE
            // -------------------------
            $accessoriespurchaseorder = Accessoriespurchaseorder::create([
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
                'createdType' => 'RTO',
            ]);

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            foreach ($request->items as $row) {
                Accessoriespurchaseorderdetails::create([
                    'accessoriespurchaseorderId' => $accessoriespurchaseorder->id,
                    'companyId' => $companyId,
                    'accessoriesitemId' => $row['accessoriesitemId'],
                    'quantity' => $row['quantity'],
                    'purchasePrice' => $row['purchasePrice'],
                    'gstPercent' => $row['gstPercent'],
                    'netAmount' => $row['netAmount'],

                    'createdBy' => $employeeId,
                    'createdType' => 'RTO',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Accessories purchase order saved successfully!',
                'id'      => $accessoriespurchaseorder->id
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    public function orderData(Request $request)
    {

        $accessoriespurchaseorderId = $request->accessoriespurchaseorderId;

        $accessoriesPurchaseOrder = Accessoriespurchaseorder::where('id', $accessoriespurchaseorderId)
            ->first();

        $accessoriesPurchaseOrderdetails = Accessoriespurchaseorderdetails::leftJoin('accessoriesitem as ai', 'accessoriespurchaseorderdetails.accessoriesitemId', '=', 'ai.id')
            ->where('accessoriespurchaseorderId', $accessoriespurchaseorderId)
            ->where('accessoriespurchaseorderdetails.delete', 0)
            ->select([
                'accessoriespurchaseorderdetails.*',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.listofGroup',
                'ai.unit',
            ])
            ->get();

        return response()->json([
            'status' => true,
            'accessoriesPurchaseOrder'   => $accessoriesPurchaseOrder,
            'accessoriesPurchaseOrderdetails'   => $accessoriesPurchaseOrderdetails,
        ]);
    }

}
