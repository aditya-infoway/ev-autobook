<?php

namespace App\Http\Controllers\Employee\SalesManager;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PaymentController extends Controller
{

    public function paymentRejectedView()
    {
        return view('employee.salesmanager.payment_rejected');
    }

    public function paymentRejectedData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');

        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua',  'p.useraccountId',   '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId',       '=', 'ua2.id')
            ->leftJoin('useraccount as ua3', 'p.contraAccountId', '=', 'ua3.id')
            ->leftJoin('branch as brn', 'p.branchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'p.createdBy')->where('p.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function ($join) {
                $join->on('br.id', '=', 'p.createdBy')->whereIn('p.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'p.createdBy')->whereNotIn('p.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'p.id',
                'p.voucherType',
                'p.amount',
                'p.unicode',
                'p.narration',
                'p.createdType',
                'p.rejectReason',
                'ua.accountName',
                'ua2.accountName as byAccountName',
                'ua3.accountName as contraAccountName',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.rejectedAt, '%d-%m-%Y %h:%i %p') as rejectedAt"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.verifyStatus', 'Rejected')
            ->where('p.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua2.accountName', 'like', "%{$search}%")
                ->orWhere('p.unicode', 'like', "%{$search}%")
                ->orWhere('p.voucherType', 'like', "%{$search}%")
                ->orWhere('p.amount', 'like', "%{$search}%")
                ->orWhere('p.narration', 'like', "%{$search}%")
                ->orWhere('p.rejectReason', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // Latest rejected sabse upar
        $rows = $base->orderBy('p.rejectedAt', 'desc')
                    ->orderBy('p.id', 'desc')
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            return [
                'id'            => $r->id,
                'date'          => $r->date,
                'voucherType'   => $r->voucherType,
                'unicode'       => $r->unicode ?? '',
                'branchName'    => $r->branchName ?? '',
                'byAccountName' => $r->byAccountName ?? '',
                'accountName'   => $r->accountName ?? $r->contraAccountName ?? '',
                'amount'        => $r->amount,
                'narration'     => $r->narration ?? '',
                'createdType'   => $r->createdType ?? '',
                'createdByName' => $r->createdByName ?? '',
                'rejectReason'  => $r->rejectReason ?? '',
                'rejectedAt'    => $r->rejectedAt ?? '',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function bookingRefundSave(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $employeeId = Session::get('employeeId');
        $addType = Session::get('app_mode');

        $paymentType = $request->paymentMode;
        if($paymentType == 'CASH'){
            $voucherType = 'CASH PAYMENT';
            $paymentCollectedByModules = 'RFCP';
            $unicode = $this->generateCashPaymentCode($companyId);
            $mode = "CASH";
        }else{
            $voucherType = 'BANK PAYMENT';
            $paymentCollectedByModules = 'RFBP';
            $unicode = $this->generateBankPaymentCode($companyId);
            $mode = $request->mode;
        }

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        Payment::create([
            'companyId' => $companyId,
            'companyyearId' => $companyyearId,
            'addType' => $addType,
            'date' => $parseDate($request->date),
            'managePayment' => 'Lead', 
            'leadId' => $request->leadId ?? 0, 
            'useraccountId' => $request->useraccountId,
            'unicode' => $unicode,
            'voucherType' => $voucherType,
            'paymentCollectedByModules' => $paymentCollectedByModules,
            'paymentType' => $request->paymentMode,
            'amount' => $request->amount,
            'accountId' => $request->accountId,
            'mode' => $mode,
            'chequeNo' => $request->chequeNo,
            'chequeDate' => $parseDate($request->chequeDate),
            'chequeClearDate' => $parseDate($request->chequeClearDate),
            'narration' => $request->narration,

            'createdBy' => $employeeId,
            'createdType' => 'Sales Manager',
            'verifyStatus' => 'Pending',
        ]);

        return response()->json(['success' => 'Booking refund added successfully.']);
    }

    public static function leadPaymentHistory($encryptedId)
    {
        try {
            $leadId = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['history' => []]);
        }

        $history = DB::table('payment as p')
            ->leftJoin('lead as l', 'p.leadId', '=', 'l.id')
           // join company when createdType = company
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'p.createdBy')
                    ->where('p.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'p.createdBy')
                        ->whereIn('p.createdType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'p.createdBy')
                    ->whereNotIn('p.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'p.amount',
                'l.totalAmount',
                'p.unicode',
                'p.mode',
                'p.narration',
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.created, '%h:%i %p') as time"),
                'p.createdType',
                
                // creator name (company OR employee)
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('p.leadId', $leadId)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->orderBy('p.id', 'desc')
            ->get();

        return response()->json([
            'history' => $history
        ]);
    }

    public function bookingBalacePaymentHistory($encryptedId)
    {
         try {
            $leadId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

         $companyId = Session::get('company_id');

        $leadData = DB::table('lead')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            // ✅ Conditional Join for Created By
            ->leftJoin("company as c", function ($join) {
                $join->on('c.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', '=', 'Super Admin');
            })
            ->leftJoin("employee as e", function ($join) {
                $join->on('e.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', '!=', 'Super Admin');
            })
            ->select(
                'lead.*',
                'booking.*',
                'purchasedetails.chassisNo',
                'purchasedetails.batteryNo',
                'purchasedetails.gstPercent',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'useraccount.email',
                'city.cityName',
                DB::raw('COALESCE(c.companyName, e.name) as createdByName'),
                // leadhistory count (default 0)
                DB::raw('(
                    SELECT COUNT(*)
                    FROM leadhistory
                    WHERE leadhistory.leadId = lead.id
                ) as leadHistoryCount')
            )
            ->where('lead.id', $leadId)
            ->first();

        $response = PaymentController::leadPaymentHistory($encryptedId);
        $paymentHistory = $response->getData()->history ?? [];

        return view('employee.salesmanager.booking_payment_history', compact('leadData','paymentHistory'));
    }

}