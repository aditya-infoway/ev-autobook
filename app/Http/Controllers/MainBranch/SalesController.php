<?php 

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Accessoriesallot;
use App\Models\Booking;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Useraccount;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class SalesController extends Controller
{

    public function index()
    {

        return view('mainbranch.sales_invoice');
    }

    public function addSalesInvoice()
    {
        $companyId = Session::get('company_id');

        $bookingList = Booking::leftJoin('lead as l', 'l.id', '=', 'booking.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->where('booking.companyId', $companyId)
            ->where('booking.branchId', 0)
            ->where('booking.delete', 0)
            ->where('booking.isBooking', 1)
            ->whereNull('booking.invoiceNo')
            ->select([
                    'l.id', 
                    'booking.bookingNo', 
                    'ua.accountName', 
                    'ua.mobileNo', 
                ])
            ->get();

        $invoiceNo = $this->generateInvoiceNo($companyId);

        return view('mainbranch.create_sales_invoice', compact('bookingList', 'invoiceNo'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'b.invoiceCreatedBy')
                    ->where('b.invoiceCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'b.invoiceCreatedBy')
                        ->whereIn('b.invoiceCreatedType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'b.invoiceCreatedBy')
                    ->whereNotIn('b.invoiceCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id',
                'l.quotationNo',
                'l.totalAmount',
                'l.paymentType',
                'l.dmsEnquiryNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'b.bookingNo',
                'b.invoiceNo',
                'b.invoiceCreatedType',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.branchId', 0)
            ->where('l.delete', 0)
            ->where('b.delete', 0)
            ->where('b.invoiceNo', '!=', '');

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('b.bookingNo', 'like', "%{$search}%")
                ->orWhere('b.bookingDate', 'like', "%{$search}%")
                ->orWhere('b.invoiceNo', 'like', "%{$search}%")
                ->orWhere('b.invoiceDate', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'ua.accountName', 5=>'ua.mobileNo'];
        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function($r){
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'quotationNo' => $r->quotationNo,
                'bookingNo' => $r->bookingNo,
                'bookingDate' => $r->bookingDate,
                'invoiceNo' => $r->invoiceNo,
                'invoiceDate' => $r->invoiceDate,
                'invoiceCreatedType' => $r->invoiceCreatedType,
                'createdByName' => $r->createdByName,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {

        $leadId = $request->leadId;
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');

        try {
            $salesLedger = $this->getRequiredAccount($companyId, 'Sales Ledger', 27);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 422);
        }

        $leadData = Lead::where('id', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);


        $bookingData = Booking::where('leadId', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$bookingData) return response()->json(['error' => 'Not found'], 404);

       // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $bookingData->update([
            'invoiceNo' => $request->invoiceNo,
            'invoiceDate' => $parseDate($request->invoiceDate),
            'invoiceCompanyYearId' => $companyyearId,
            'invoiceCreatedBy' => $branchId,
            'invoiceCreatedType' => 'Main Branch',
        ]);

        $userAccount = Useraccount::where('id', $leadData->useraccountId)
            ->where('companyId', $companyId)
            ->first();

        // customer account sales entry
        Payment::create([
            'companyId' => $companyId,
            'companyyearId' => $companyyearId,
            'leadId' => $leadData->id,
            'date' => date('Y-m-d'),
            'useraccountId' => $leadData->useraccountId,
            'unicode' => '-',
            'managePayment' => 'Lead',
            'voucherType' => 'LEAD',
            'paymentCollectedByModules' => 'SALE',
            'paymentType' => 'DEBIT',
            'amount' => $bookingData->invoiceAmount,

            'createdBy' => $branchId,
            'createdType' => 'Main Branch',
            'verifyStatus' => 'Verified',
        ]);

        $userAccount->updateBalance($bookingData->invoiceAmount, 'DR');

        // sales Ledger
        $this->salesLedger(
            $companyId,
            $leadData->id,
            $bookingData->invoiceAmount,
            $branchId,
            'Main Branch',
        );

        return response()->json(['success' => 'Sales invoice created successfully.']);
    }

}