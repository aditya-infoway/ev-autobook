<?php

namespace App\Http\Controllers\Employee\SalesExecutive;

use App\Http\Controllers\Controller;
use App\Helpers\ImageUploader;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Company;
use App\Models\Country;
use App\Models\Directsales;
use App\Models\Directsalesdetails;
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

class DirectsalesController extends Controller
{

    public function index()
    {
        // loads blade that contains datatable + modals
        return view('employee.salesexecutive.direct_sales'); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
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
        $total = DB::table('directsales')
            ->where('companyId', $companyId)
            ->where('createdBy', $employeeId)
            ->where('createdType', 'Sales Executive')
            ->where('delete', 0)
            ->count();

        /* ----------------------------------------------------
        *  2) FILTERED COUNT (NO GROUP BY)
        * ---------------------------------------------------- */
        $filteredQuery = DB::table('directsales as ds')
            ->leftJoin('useraccount as ua', 'ds.useraccountId', '=', 'ua.id')
            ->where('ds.companyId', $companyId)
            ->where('ds.createdBy', $employeeId)
            ->where('ds.createdType', 'Sales Executive')
            ->where('ds.delete', 0);

        if ($search !== '') {
            $filteredQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ds.terms', 'like', "%{$search}%")
                ->orWhere('ds.billNo', 'like', "%{$search}%")
                ->orWhere('ds.totalValue', 'like', "%{$search}%")
                ->orWhere('ds.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('ds.cgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.sgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.igstAmount', 'like', "%{$search}%")
                ->orWhere('ds.groundTotal', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = $filteredQuery->count();

        /* ----------------------------------------------------
        *  3) DATA QUERY (WITH JOIN + GROUP BY)
        * ---------------------------------------------------- */
        $dataQuery = DB::table('directsales as ds')
            ->leftJoin('useraccount as ua', 'ds.useraccountId', '=', 'ua.id')
            ->leftJoin('directsalesdetails as dsd', function ($join) {
                $join->on('dsd.directsalesId', '=', 'ds.id')
                    ->where('dsd.delete', 0);
            })
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'ds.createdBy')->where('ds.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function ($join) {
                $join->on('br.id', '=', 'ds.createdBy')->whereIn('ds.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'ds.createdBy')->whereNotIn('ds.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'ds.id',
                'ua.accountName',
                'ds.terms',
                'ds.billNo',
                'ds.totalValue',
                'ds.freightInsuranceOther',
                'ds.cgstAmount',
                'ds.sgstAmount',
                'ds.igstAmount',
                'ds.groundTotal',
                'ds.createdType',
                DB::raw('SUM(dsd.quantity) as qtyTotal'),
                DB::raw("DATE_FORMAT(ds.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(ds.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('ds.companyId', $companyId)
            ->where('ds.createdBy', $employeeId)
            ->where('ds.createdType', 'Sales Executive')
            ->where('ds.delete', 0)
            ->groupBy(
                'ds.id','ua.accountName','ds.terms','ds.billNo',
                'ds.freightInsuranceOther','ds.cgstAmount','ds.sgstAmount','ds.igstAmount','ds.groundTotal',
                'ds.createdType','ds.date','ds.invoiceDate','ds.totalValue','com.companyName','br.branchName','emp.name'
            );

        // Apply search to data query also
        if ($search !== '') {
            $dataQuery->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ds.terms', 'like', "%{$search}%")
                ->orWhere('ds.billNo', 'like', "%{$search}%")
                ->orWhere('ds.totalValue', 'like', "%{$search}%")
                ->orWhere('ds.freightInsuranceOther', 'like', "%{$search}%")
                ->orWhere('ds.cgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.sgstAmount', 'like', "%{$search}%")
                ->orWhere('ds.igstAmount', 'like', "%{$search}%")
                ->orWhere('ds.groundTotal', 'like', "%{$search}%");
            });
        }

        // ordering
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0=>'ds.id', 
            1=>'ua.accountName',
            2=>'ds.terms', 
            3=>'ds.billNo', 
            4=>'ds.groundTotal', 
            5=>'ds.groundTotal', 
            6=>'qtyTotal',
            7=>'freightInsuranceOther',
            8=>'cgstAmount',
            9=>'sgstAmount',
            10=>'igstAmount',
            11=>'totalValue',
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'ds.id';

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
                'terms' => $r->terms,
                'billNo' => $r->billNo,
                'groundTotal' => $r->groundTotal,
                'qtyTotal' => $r->qtyTotal,
                'totalValue' => $r->totalValue,
                'freightInsuranceOther' => $r->freightInsuranceOther,
                'cgstAmount' => $r->cgstAmount,
                'sgstAmount' => $r->sgstAmount,
                'igstAmount' => $r->igstAmount,
                'date' => $r->date,
                'invoiceDate' => $r->invoiceDate,
                'createdType' => $r->createdType,
                'createdByName' => $r->createdByName,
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

        $purchasedetailsList = PurchaseDetail::leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->leftJoin('models', 'vehicleitem.modelsId', '=', 'models.id')
            ->leftJoin('variant', 'vehicleitem.variantId', '=', 'variant.id')
            ->leftJoin('colour', 'vehicleitem.colourId', '=', 'colour.id')
            ->where('purchasedetails.companyId', $companyId)
            ->where('purchasedetails.branchId', 0)
            ->where('purchasedetails.delete', 0)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.stockActive', 1)
            ->where('purchasedetails.isBooked', 0)
            ->get([
                'purchasedetails.id', 
                'purchasedetails.chassisNo', 
                'purchasedetails.batteryNo',
                'purchasedetails.keyNo', 
                'purchasedetails.motorNo',
                'purchasedetails.chargerNo',
                'purchasedetails.inWardDate',
                'vehicleitem.itemName',
                'vehicleitem.codeNo',
                'vehicleitem.HSNCode',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'variant.exShowroomPrice',
                'variant.exShowroomPriceTax',
                'variant.subsidy',
            ]);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $billNo = $this->vehicleDirectSalesBillNoGenerate($companyId);

        // pass everything to view
        return view('employee.salesexecutive.direct_sales_entry', compact('countries', 'branchs', 'groupList', 'purchasedetailsList', 'billNo','usercompany'));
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
                'terms'           => 'required',
                'useraccountId'   => 'required|integer',
                'items'           => 'required|array|min:1',
                'items.*.purchasedetailsId'      => 'required',
                'items.*.quantity'    => 'required|numeric',
                'items.*.exShowroomPrice' => 'required|numeric',
                'items.*.gstPercent'  => 'required|numeric',
            ]);

            $dueDate       = $request->dueDate ? Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d') : null;
            $invoiceDate   = $request->date ? Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d') : null;

            // -------------------------
            // 2. INSERT MAIN PURCHASE
            // -------------------------
            $directsales = Directsales::create([
                'companyId'       => $companyId,
                'companyyearId'   => $companyyearId,
                'date'            => date('Y-m-d'),
                'invoiceDate'     => $invoiceDate,
                'terms'           => $request->terms,
                'useraccountId'   => $request->useraccountId,
                'billNo'          => $request->billNo,
                'dueDate'         => $dueDate,
                'narration'       => $request->narration,
                'freightCharge'   => $request->freightCharge ?? 0,
                'insurance'       => $request->insurance ?? 0,
                'otherCharge'     => $request->otherCharge ?? 0,
                'totalValue'     => $request->totalValue,
                'freightInsuranceOther'     => $request->freightInsuranceOther,
                'newTaxbleValue'     => $request->newTaxbleValue,
                'gstAmount'     => $request->gstAmount,
                'cgstAmount'     => $request->cgstAmount,
                'sgstAmount'     => $request->sgstAmount,
                'igstAmount'     => $request->igstAmount,
                'totalSubsidy'     => $request->totalSubsidy,
                'actualGroundTotal'     => $request->actualGroundTotal,
                'groundTotal'     => $request->groundTotal,

                'createdBy' => $employeeId,
                'createdType' => 'Sales Executive',
            ]);

            // -------------------------
            // 3. INSERT ALL ITEMS
            // -------------------------
            foreach ($request->items as $row) {
                Directsalesdetails::create([
                    'directsalesId' => $directsales->id,
                    'companyId' => $companyId,
                    'purchasedetailsId' => $row['purchasedetailsId'],
                    'exShowroomPrice' => $row['exShowroomPrice'],
                    'gstPercent' => $row['gstPercent'],
                    'quantity' => 1,
                    'otherChargesPercentage' => $row['otherChargesPercentage'],
                    'otherChargesAmount' => $row['otherChargesAmount'],
                    'gstAmount' => $row['gstAmount'],
                    'netAmount' => $row['netAmount'],

                    'createdBy' => $employeeId,
                    'createdType' => 'Sales Executive',
                ]);

                PurchaseDetail::where('id', $row['purchasedetailsId'])
                    ->where('companyId', $companyId)
                    ->update([
                        'isBooked' => 1
                    ]);
            }

            $useraccountDetails = Useraccount::where('id', $request->useraccountId)
                ->where('companyId', $companyId)
                ->first();

            $terms = $request->terms;
            if($terms == 'Credit'){
                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => 'DIRECT SALES',
                    'paymentCollectedByModules' => 'DIRECT SALE',
                    'paymentType' => 'CREDIT',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Sales Executive',
                    'verifyStatus' => 'Verified',
                ]);
                
                $useraccountDetails->updateBalance($request->groundTotal, 'DR');
            }else if($terms == 'Cash'){
                // cash payment entery

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => 'DIRECT SALES',
                    'paymentCollectedByModules' => 'DIRECT SALE',
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Sales Executive',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'DR');

                $unicode = $this->generateCashReceiptCode($companyId);
                $voucherType = 'CASH RECEIPT';
                $paymentCollectedByModules = 'DSCR';

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'CASH',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,

                    'createdBy' => $employeeId,
                    'createdType' => 'Sales Executive',
                    'verifyStatus' => 'Pending',
                ]); 

            }else if($terms == 'Bank'){
                $chequeDate = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => '-',
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => 'DIRECT SALES',
                    'paymentCollectedByModules' => 'DIRECT SALE',
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,

                    'createdBy' => $employeeId,
                    'createdType' => 'Sales Executive',
                    'verifyStatus' => 'Verified',
                ]); 

                $useraccountDetails->updateBalance($request->groundTotal, 'DR');

                $voucherType = 'BANK RECEIPT';
                $paymentCollectedByModules = 'DSBR';
                $unicode = $this->generateBankReceiptCode($companyId);

                Payment::create([
                    'companyId' => $companyId,
                    'companyyearId' => $companyyearId,
                    'directsalesId' => $directsales->id,
                    'date' => date('Y-m-d'),
                    'useraccountId' => $request->useraccountId,
                    'unicode' => $unicode,
                    'managePayment' => 'DIRECT SALES',
                    'voucherType' => $voucherType,
                    'paymentCollectedByModules' => $paymentCollectedByModules,
                    'paymentType' => 'BANK',
                    'amount' => $request->groundTotal,
                    'accountId' => $request->accountId,
                    'mode' => $request->mode,
                    'chequeNo' => $request->chequeNo,
                    'chequeDate' => $chequeDate,
                    'chequeClearDate' => $chequeClearDate,
                    'narration' => $request->bankNarration,

                    'createdBy' => $employeeId,
                    'createdType' => 'Sales Executive',
                    'verifyStatus' => 'Pending',
                ]); 
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Direct sales saved successfully!',
                'id'      => $directsales->id
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
