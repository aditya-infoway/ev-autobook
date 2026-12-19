<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploader;
use App\Models\Accessoriesallot;
use App\Models\Booking;
use App\Models\Broker;
use App\Models\Country;
use App\Models\Financescheme;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\PurchaseDetail;
use App\Models\Useraccount;
use App\Models\UserCompany;
use App\Models\ModelItem;
use App\Models\Variant;
use App\Models\Colour;
use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
use App\Http\Controllers\Concerns\ExportsExcel;

class BookingController extends Controller
{
    use ExportsExcel;

    public function index()
    {
        $companyId = Session::get('companyId');

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();

        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();

        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('branchName')->get(['id', 'branchName']);

        $employeeList = Employee::where('companyId', $companyId)
            ->where('delete', 0)->whereIn('roleId', [2, 3, 4])
            ->orderBy('name')->get(['id', 'name']);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        return view('pages.booking', compact(
            'modelsList', 'variantList', 'colourList', 'branchList', 'employeeList', 'usercompany'
        ));
    }

    public function addBooking()
    {
        $companyId = Session::get('companyId');

        // Option 2: Single query with subquery (cleaner)
        $leadList = Lead::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('createQuotation', 1)
            ->where('leadStatus', '!=', 'Lost')
            ->whereNotIn('id', function($query) use ($companyId) {
                $query->select('leadId')
                    ->from('booking')
                    ->where('companyId', $companyId)
                    ->where('delete', 0);
            })
            ->select(['id', 'quotationNo', 'customerName', 'mobileNo'])
            ->get();

        $financeList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [36, 37])
            ->orderBy('accountName')
            ->get();

        $financeschemeList = Financescheme::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('schemeName')
            ->get();

        $brokerList = Broker::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('brokerName')
            ->get();

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        return view('pages.create_booking', compact('countries', 'usercompany', 'leadList','financeList', 'financeschemeList', 'brokerList'));
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        // direct column map
        $columnMap = [
            'quotationNo'    => 'l.quotationNo',
            'bookingNo'      => 'b.bookingNo',
            'customerName'   => 'ua.accountName',
            'mobileNo'       => 'ua.mobileNo',
            'cityName'       => 'ct.cityName',
            'modelName'      => 'm.modelName',
            'variantName'    => 'v.variantName',
            'colourName'     => 'c.colourName',
            'chassisNo'      => 'pd.chassisNo',
            'batteryNo'      => 'pd.batteryNo',
            'motorNo'        => 'pd.motorNo',
            'executiveName'  => 'em.name',
            'paymentType'    => 'l.paymentType',
            'createdType'    => 'b.createdType',
            'followUpStatus' => 'l.callResponse',
            'leadStatus'     => 'l.leadStatus',
            'requestStatus'  => 'b.requestStatus',
        ];

        // dropdown fields -> exact match
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'executiveName',
                            'paymentType', 'createdType', 'followUpStatus', 'leadStatus', 'requestStatus'];

        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('employee as em', 'l.salesexecutiveId', '=', 'em.id')          // NEW: executive
            ->leftJoin('branch as brn', 'b.branchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'b.createdBy')
                    ->where('b.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                $join->on('br.id', '=', 'b.createdBy')
                    ->whereIn('b.createdType', ['Branch', 'Mian Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'b.createdBy')
                    ->whereNotIn('b.createdType', ['Super Admin', 'Branch', 'Mian Branch']);
            })
            // NEW: quotation created by
            ->leftJoin("company as qcom", function ($join) {
                $join->on('qcom.id', '=', 'l.quotationCreatedBy')
                    ->where('l.quotationCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as qbr", function($join) {
                $join->on('qbr.id', '=', 'l.quotationCreatedBy')
                    ->whereIn('l.quotationCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as qemp", function ($join) {
                $join->on('qemp.id', '=', 'l.quotationCreatedBy')
                    ->whereNotIn('l.quotationCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            // NEW: payment total
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS paymentAmount
                    FROM payment
                    WHERE `delete` = 0 AND verifyStatus IN ('Pending','Verified')
                    GROUP BY leadId
                ) p
            "), 'p.leadId', '=', 'l.id')
            ->select([
                'l.id',
                'l.quotationNo',
                'l.totalAmount',
                'l.paymentType',
                'l.dmsEnquiryNo',
                'l.brokerStatus',
                'l.financeStatus',
                'l.leadStatus',
                'l.callResponse',
                'l.quotationCreatedType',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'em.name as salesexecutiveName',
                'b.id as bookingId',
                'b.bookingNo',
                'b.requestStatus',
                'b.purchasedetailsId',
                'b.isBooking',
                'b.invoiceAmount',
                'b.createdType',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("COALESCE(p.paymentAmount, 0) AS paymentAmount"),
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("COALESCE(qcom.companyName, qbr.branchName, qemp.name) as quotationCreatedByName"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('b.delete', 0);

        $total = (int) $base->count();

        // ---- global search (DataTable default) ----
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
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('pd.motorNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                ->orWhere('em.name', 'like', "%{$search}%")
                ->orWhere('l.paymentType', 'like', "%{$search}%")
                ->orWhere('l.leadStatus', 'like', "%{$search}%")
                ->orWhere('l.callResponse', 'like', "%{$search}%")
                ->orWhere('l.dmsEnquiryNo', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // ---- NEW: Entry date range filter (booking date) ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('b.bookingDate', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        // ---- dropdown/input field filter ----
        $dateColumns = [
            'quotationDate' => 'l.quotationData',
            'bookingDate'   => 'b.bookingDate',
            'purchaseDate'  => 'l.expectedPurchaseDate',
        ];

        if (isset($dateColumns[$searchField]) && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                $base->whereBetween($dateColumns[$searchField], [$from, $to]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
        elseif ($searchField === 'deliveryTime' && $searchValue !== '') {
            $base->whereRaw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'branchName' && $searchValue !== '') {
            if ($searchValue === 'main') {
                $base->whereNull('brn.id');
            } else {
                $base->where('brn.id', $searchValue); // dropdown value = branch id
            }
        }
        elseif ($searchField === 'createdByName' && $searchValue !== '') {
            $base->whereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $column = $columnMap[$searchField];
            if (in_array($searchField, $exactMatchFields)) {
                $base->where($column, $searchValue);
            } else {
                $base->where($column, 'like', "%{$searchValue}%");
            }
        }

        if ((int) $request->input('export') === 1) {
            return $this->exportBookingExcel($base);
        }

        $filtered = (int) $base->count();

        // ordering
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id'];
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
                'bookingId' => $r->bookingId,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'quotationNo' => $r->quotationNo,
                'quotationData' => $r->quotationData ?? '',
                'bookingNo' => $r->bookingNo,
                'isBooking' => $r->isBooking,
                'requestStatus' => $r->requestStatus,
                'purchasedetailsId' => $r->purchasedetailsId,
                'bookingDate' => $r->bookingDate,
                'paymentType' => $r->paymentType,
                'brokerStatus' => $r->brokerStatus,
                'financeStatus' => $r->financeStatus,
                'leadStatus' => $r->leadStatus,
                'callResponse' => $r->callResponse ?? '',
                'chassisNo' => $r->chassisNo,
                'batteryNo' => $r->batteryNo,
                'motorNo' => $r->motorNo,
                'salesexecutiveName' => $r->salesexecutiveName ?? '',
                'expectedPurchaseDate' => $r->expectedPurchaseDate ?? '',
                'expectedDeliveryTime' => $r->expectedDeliveryTime ?? '',
                'dmsEnquiryNo' => $r->dmsEnquiryNo ?? '',
                'dmsEnquiryDate' => $r->dmsEnquiryDate ?? '',
                'totalAmount' => $r->totalAmount ?? '0',
                'invoiceAmount' => $r->invoiceAmount ?? '0',
                'paymentAmount' => $r->paymentAmount ?? '0',
                'branchName' => $r->branchName,
                'createdType' => $r->createdType,
                'createdByName' => $r->createdByName,
                'quotationCreatedType' => $r->quotationCreatedType ?? '',
                'quotationCreatedByName' => $r->quotationCreatedByName ?? '',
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
        $leadId        = $request->leadId;
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $leadData = Lead::where('id', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $paymentType = $request->paymentType;
        if (!in_array($paymentType, ['CASH', 'BANK', 'FINANCE'], true)) {
            return response()->json(['error' => 'Please select a valid payment type.'], 422);
        }

        $fin = $this->emptyFinanceData();
        $downComplete = false;

        if ($paymentType === 'FINANCE') {
            // Agar finance entry ho chuki hai to margin usi se lock karo
            $finPaid = (float) Payment::where('companyId', $companyId)
                ->where('managePayment', 'Lead')->where('leadId', $leadId)
                ->where('paymentCollectedByModules', 'FIN')
                ->where('delete', 0)->whereIn('verifyStatus', ['Pending', 'Verified'])
                ->sum('amount');

            if ($finPaid > 0) {
                $request->merge(['marginMoney' => max((float) $leadData->totalAmount - $finPaid, 0)]);
            }

            $res = $this->buildFinanceData($request, $companyId, (float) $leadData->totalAmount);
            if (isset($res['error'])) {
                return response()->json(['error' => $res['error']], 422);
            }
            $fin = $res['data'];

            $margin       = (float) $fin['marginMoney'];
            $downComplete = $margin > 0 && $this->downPaymentPending($companyId, $leadId, $margin) <= 0;
        }

        $bookingNo = $this->generateBookingNo($companyId);

        $purchasedetailsId = (int) $request->purchasedetailsId;
        $requestStatus     = $purchasedetailsId === 0 ? 3 : 0;

        DB::transaction(function () use (
            $request, $leadData, $leadId, $companyId, $companyyearId, $bookingNo,
            $purchasedetailsId, $requestStatus, $paymentType, $fin, $downComplete
        ) {
            Booking::create([
                'companyId'     => $companyId,
                'companyyearId' => $companyyearId,
                'leadId'        => $leadId,

                'purchasedetailsId' => $purchasedetailsId,
                'requestStatus'     => $requestStatus,

                'bookingNo'   => $bookingNo,
                'bookingDate' => Carbon::today()->toDateString(),

                'financeAtBooking'           => $paymentType === 'FINANCE' ? 1 : 0,
                'financeDownPaymentReceived' => $downComplete ? 1 : 0,

                'createdBy'   => $companyId,
                'createdType' => 'Super Admin',
            ]);

            $leadData->update(array_merge([
                'useraccountId' => $request->useraccountId ?: 0,
                'leadStatus'    => 'Booked',
                'paymentType'   => $paymentType,
            ], $fin));

            if ($purchasedetailsId > 0) {
                PurchaseDetail::where('id', $purchasedetailsId)
                    ->where('companyId', $companyId)
                    ->update(['isBooked' => 1]);
            }

        });

        return response()->json(['success' => 'Create Booking successfully.']);
    }

    private function emptyFinanceData(): array
    {
        return [
            'financeLedgerId' => 0, 'financeschemeId' => 0, 'loanROI' => 0, 'marginMoney' => 0,
            'financeAmount' => 0, 'emiAmount' => 0, 'tenureInMonth' => 0,
            'processingCharge' => 0, 'stampDuty' => 0, 'doCharge' => 0, 'otherCharge' => 0,
        ];
    }

    private function leadFinanceData(Lead $lead): array
    {
        $out = [];
        foreach (array_keys($this->emptyFinanceData()) as $key) {
            $out[$key] = $lead->$key ?: 0;
        }
        return $out;
    }

    /**
     * Scheme ke Auto/Manual setting ke hisaab se finance values banata hai.
     * Auto  -> ROI, charges, tenure DB scheme se (client ki value ignore)
     * Manual-> ROI, charges, tenure request se
     */
    private function buildFinanceData(Request $request, $companyId, float $totalAmount): array
    {
        $scheme = Financescheme::where('id', $request->financeschemeId)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$scheme || (int) $scheme->useraccountId !== (int) $request->financeLedgerId) {
            return ['error' => 'Please select a valid finance and finance scheme.'];
        }

        $manual = ($scheme->valueType === 'manual');
        $num    = fn($key) => max((float) $request->input($key, 0), 0);

        $margin        = min($num('marginMoney'), $totalAmount);
        $financeAmount = round($totalAmount - $margin, 2);
        $tenure        = (int) ($manual ? $num('tenureInMonth') : $scheme->emiMonth);

        if ($financeAmount <= 0) {
            return ['error' => 'Finance amount must be greater than 0.'];
        }
        if ($tenure <= 0) {
            return ['error' => 'Please enter a valid tenure (months).'];
        }

        // Manual -> EMI user ki entered value | Auto -> calculate
        $emi = $manual ? round($num('emiAmount'), 2) : (float) ceil($financeAmount / $tenure);
        if ($emi <= 0) {
            return ['error' => 'Please enter a valid EMI amount.'];
        }

        return ['data' => [
            'financeLedgerId'  => (int) $request->financeLedgerId,
            'financeschemeId'  => (int) $scheme->id,
            'loanROI'          => $manual ? $num('loanROI')          : (float) $scheme->loanROI,
            'marginMoney'      => $margin,
            'financeAmount'    => $financeAmount,
            'emiAmount'        => $emi,
            'tenureInMonth'    => $tenure,
            'processingCharge' => $manual ? $num('processingCharge') : (float) $scheme->processingCharge,
            'stampDuty'        => $manual ? $num('stampDuty')        : (float) $scheme->stampDuty,
            'doCharge'         => $manual ? $num('doCharge')         : (float) $scheme->doCharge,
            'otherCharge'      => $manual ? $num('otherCharge')      : (float) $scheme->otherCharge,
        ]];
    }

    private function validateDownPayment(Request $request, float $margin): ?string
    {
        $cash = (float) $request->input('cashAmount', 0);
        $bank = (float) $request->input('bankAmount', 0);

        if (abs(($cash + $bank) - $margin) > 0.01) {
            return 'Cash + Bank amount must be equal to margin money.';
        }
        if ($cash > 0 && !$request->financeCashAccountId) {
            return 'Please select cash account.';
        }
        if ($bank > 0 && !$request->financeBankAccountId) {
            return 'Please select bank account.';
        }
        if ($bank > 0 && $request->financeMode === 'CHEQUE'
            && (!$request->financeChequeNo || !$request->financeChequeDate || !$request->financeChequeClearDate)) {
            return 'Please enter cheque details.';
        }
        return null;
    }

    private function createDownPayments(
        Request $request, $companyId, $companyyearId, $leadId, $useraccountId,
        string $cashModule, string $bankModule
    ): void {
        $parseDate = function ($date) {
            if (empty($date)) return null;
            try {
                return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        };

        $cash = (float) $request->input('cashAmount', 0);
        $bank = (float) $request->input('bankAmount', 0);

        if ($cash > 0) {
            Payment::create([
                'companyId' => $companyId, 'companyyearId' => $companyyearId,
                'date' => Carbon::today()->toDateString(),
                'managePayment' => 'Lead', 'leadId' => $leadId, 'useraccountId' => $useraccountId,
                'unicode' => $this->generateCashReceiptCode($companyId),
                'voucherType' => 'CASH RECEIPT',
                'paymentCollectedByModules' => $cashModule,
                'paymentType' => 'CASH',
                'amount' => $cash,
                'accountId' => $request->financeCashAccountId,
                'mode' => 'CASH',
                'narration' => $request->financeCashNarration,
                'createdBy' => $companyId, 'createdType' => 'Super Admin',
                'verifyStatus' => 'Pending',
            ]);
        }

        if ($bank > 0) {
            Payment::create([
                'companyId' => $companyId, 'companyyearId' => $companyyearId,
                'date' => Carbon::today()->toDateString(),
                'managePayment' => 'Lead', 'leadId' => $leadId, 'useraccountId' => $useraccountId,
                'unicode' => $this->generateBankReceiptCode($companyId),
                'voucherType' => 'BANK RECEIPT',
                'paymentCollectedByModules' => $bankModule,
                'paymentType' => 'BANK',
                'amount' => $bank,
                'accountId' => $request->financeBankAccountId,
                'mode' => $request->financeMode,
                'chequeNo' => $request->financeChequeNo,
                'chequeDate' => $parseDate($request->financeChequeDate),
                'chequeClearDate' => $parseDate($request->financeChequeClearDate),
                'narration' => $request->financeBankNarration,
                'createdBy' => $companyId, 'createdType' => 'Super Admin',
                'verifyStatus' => 'Pending',
            ]);
        }
    }

    /** Is lead par ab tak jitni payment hui (history jaisa hi filter) */
    private function leadPaidAmount($companyId, $leadId): float
    {
        return (float) Payment::where('companyId', $companyId)
            ->where('managePayment', 'Lead')
            ->where('leadId', $leadId)
            ->where('paymentCollectedByModules', '!=', 'FIN')   // NEW
            ->where('delete', 0)
            ->whereIn('verifyStatus', ['Pending', 'Verified'])
            ->sum('amount');
    }

    /** Down payment ka pending = margin - ab tak ki payment */
    private function downPaymentPending($companyId, $leadId, float $margin): float
    {
        return max(round($margin - $this->leadPaidAmount($companyId, $leadId), 2), 0);
    }

    public function savePayment(Request $request)
    {
        $leadId = $request->leadId;
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
    
        $leadData = Lead::where('id', $leadId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();
    
        if (!$leadData) return response()->json(['error' => 'Lead not found'], 404);
    
        // =========================================================
        // BACKEND VALIDATION — paymentProof: image OR pdf
        // =========================================================
        $request->validate([
            'paymentProof' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ], [
            'paymentProof.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'paymentProof.max'   => 'File size must not exceed 5MB',
        ]);
    
        $parseDate = function($date) {
            if (empty($date)) return null;
            try {
                return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        };
    
        $paymentType = $request->paymentType;
    
        if ($paymentType == 'CASH') {
            $voucherType              = 'CASH RECEIPT';
            $paymentCollectedByModules = 'DCR';
            $unicode                  = $this->generateCashReceiptCode($companyId);
            $mode                     = 'CASH';
            $date                     = $parseDate($request->cashDate);
            $accountId                = $request->cashAccountId;
            $amount                   = $request->cashPaidAmount;
            $narration                = $request->cashNarration;
        } elseif ($paymentType == 'BANK') {
            $voucherType              = 'BANK RECEIPT';
            $paymentCollectedByModules = 'DBR';
            $unicode                  = $this->generateBankReceiptCode($companyId);
            $date                     = $parseDate($request->bankDate);
            $mode                     = $request->mode;
            $accountId                = $request->bankAccountId;
            $amount                   = $request->bankPaidAmount;
            $narration                = $request->bankNarration;
        } else {
            return response()->json(['error' => 'Invalid payment type'], 422);
        }
    
        // Payment proof upload (image OR pdf — works as-is)
        $proofPath = null;
        if ($request->hasFile('paymentProof')) {
            $proofPath = ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof');
        }
    
        Payment::create([
            'companyId'                => $companyId,
            'companyyearId'            => $companyyearId,
            'date'                     => $date,
            'managePayment'            => 'Lead',
            'leadId'                   => $leadData->id,
            'useraccountId'            => $request->useraccountId,
            'unicode'                  => $unicode,
            'voucherType'              => $voucherType,
            'paymentCollectedByModules' => $paymentCollectedByModules,
            'paymentType'              => $paymentType,
            'amount'                   => $amount,
            'accountId'                => $accountId,
            'mode'                     => $mode,
            'chequeNo'                 => $request->chequeNo,
            'chequeDate'               => $parseDate($request->chequeDate),
            'chequeClearDate'          => $parseDate($request->chequeClearDate),
            'narration'                => $narration,
            'paymentProof'             => $proofPath,
            'createdBy'                => $companyId,
            'createdType'              => 'Super Admin',
            'verifyStatus'             => 'Pending',
        ]);
    
        return response()->json([
            'success' => 'Payment saved successfully.',
            'unicode' => $unicode,
        ]);
    }

    public function saveFinancePayment(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $request->validate([
            'leadId'           => 'required|integer',
            'financeLedgerId'  => 'required|integer',
            'financeAccountId' => 'required|integer',
            'financeAmount'    => 'required|numeric|gt:0',
            'date'             => 'required|date_format:d-m-Y',
            'mode'             => 'required|in:NEFT,RTGS,IMPS,CHEQUE,UPI',
            'chequeNo'         => 'required_if:mode,CHEQUE',
            'chequeDate'       => 'required_if:mode,CHEQUE|nullable|date_format:d-m-Y',
            'chequeClearDate'  => 'required_if:mode,CHEQUE|nullable|date_format:d-m-Y',
            'paymentProof'     => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ], [
            'financeLedgerId.required'  => 'Please select Finance Done By.',
            'financeAccountId.required' => 'Please select bank account.',
            'financeAmount.gt'          => 'Finance amount must be greater than 0.',
            'chequeNo.required_if'      => 'Please enter cheque no.',
            'chequeDate.required_if'    => 'Please enter cheque date.',
            'chequeClearDate.required_if' => 'Please enter cheque clear date.',
            'paymentProof.mimes'        => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'paymentProof.max'          => 'File size must not exceed 5MB',
        ]);

        $lead = Lead::where('id', $request->leadId)
            ->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$lead) return response()->json(['error' => 'Lead not found'], 404);

        // Finance ledger valid hai?
        $financeLedger = Useraccount::where('id', $request->financeLedgerId)
            ->where('companyId', $companyId)->where('delete', 0)
            ->whereIn('groupId', [36, 37])->first();
        if (!$financeLedger) {
            return response()->json(['error' => 'Invalid finance account.'], 422);
        }

        // Bank account valid hai? (group 1 = Bank)
        $bank = Useraccount::where('id', $request->financeAccountId)
            ->where('companyId', $companyId)->where('delete', 0)
            ->where('groupId', 1)->first();
        if (!$bank) {
            return response()->json(['error' => 'Invalid bank account.'], 422);
        }

        $amount = round((float) $request->financeAmount, 2);
        if ($amount > (float) $lead->totalAmount + 0.005) {
            return response()->json(['error' => 'Finance amount cannot be more than quotation amount.'], 422);
        }

        return DB::transaction(function () use ($request, $companyId, $companyyearId, $lead, $amount, $financeLedger) {

            // Duplicate check: finance ki entry sirf ek baar
            $exists = Payment::where('companyId', $companyId)
                ->where('managePayment', 'Lead')
                ->where('leadId', $lead->id)
                ->where('paymentCollectedByModules', 'FIN')
                ->where('delete', 0)
                ->whereIn('verifyStatus', ['Pending', 'Verified'])
                ->lockForUpdate()
                ->exists();

            if ($exists) {
                return response()->json(['error' => 'Finance entry is already done for this booking.'], 422);
            }

            $unicode = $this->generateBankReceiptCode($companyId);

            $parseDate = function ($date) {
                if (empty($date)) return null;
                try { return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d'); }
                catch (\Exception $e) { return null; }
            };

            $proofPath = null;
            if ($request->hasFile('paymentProof')) {
                $proofPath = ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof');
            }

            Payment::create([
                'companyId'                 => $companyId,
                'companyyearId'             => $companyyearId,
                'date'                      => Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d'),
                'managePayment'             => 'Lead',
                'leadId'                    => $lead->id,
                'useraccountId'             => $financeLedger->id,      // Finance Done By = party
                'unicode'                   => $unicode,
                'voucherType'               => 'BANK RECEIPT',
                'paymentCollectedByModules' => 'FIN',
                'paymentType'               => 'BANK',
                'amount'                    => $amount,
                'accountId'                 => $request->financeAccountId, // company bank
                'mode'                      => $request->mode,
                'chequeNo'                  => $request->mode === 'CHEQUE' ? $request->chequeNo : null,
                'chequeDate'                => $request->mode === 'CHEQUE' ? $parseDate($request->chequeDate) : null,
                'chequeClearDate'           => $request->mode === 'CHEQUE' ? $parseDate($request->chequeClearDate) : null,
                'paymentProof'              => $proofPath,
                'narration'                 => $request->narration,
                'createdBy'                 => $companyId,
                'createdType'               => 'Super Admin',
                'verifyStatus'              => 'Pending',
            ]);

            return response()->json(['success' => 'Finance entry saved successfully.', 'unicode' => $unicode]);
        });
    }

    public function getPaymentHistory(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $leadId = $request->input('leadId', '');

        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ba', 'p.accountId', '=', 'ba.id')
            ->leftJoin("company as c", 'p.createdBy', '=', 'c.id')
            ->select([
                'p.id',
                'p.date',
                'p.unicode',
                'p.voucherType',
                'p.paymentCollectedByModules',
                'p.paymentType',
                'p.amount',
                'p.mode',
                'p.chequeNo',
                'p.narration',
                'p.paymentProof',
                'p.createdType',
                'p.verifyStatus',
                DB::raw("DATE_FORMAT(p.chequeDate, '%d-%m-%Y') as chequeDate"),
                DB::raw("DATE_FORMAT(p.chequeClearDate, '%d-%m-%Y') as chequeClearDate"),
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as formattedDate"),
                'ua.accountName as partyName',
                'ba.accountName as byAccountName',
                'c.companyName',
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', 0)
            ->where('p.managePayment', 'Lead')
            ->where('p.leadId', $leadId);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search) {
                $q->where('p.unicode', 'like', "%{$search}%")
                ->orWhere('p.voucherType', 'like', "%{$search}%")
                ->orWhere('p.amount', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ba.accountName', 'like', "%{$search}%")
                ->orWhere('p.mode', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $rows = $base->orderBy('p.id', 'desc')
                    ->offset($start)
                    ->limit($length)
                    ->get();

        $data = $rows->map(function($r) {
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id'                       => $r->id,
                'encrypted_id'             => $enc,
                'date'                     => $r->formattedDate,
                'unicode'                  => $r->unicode,
                'voucherType'              => $r->voucherType,
                'paymentCollectedByModules' => $r->paymentCollectedByModules,
                'paymentType'              => $r->paymentType,
                'amount'                   => $r->amount,
                'mode'                     => $r->mode,
                'chequeNo'                 => $r->chequeNo ?? '-',
                'chequeDate'               => $r->chequeDate ?? '-',
                'chequeClearDate'          => $r->chequeClearDate ?? '-',
                'narration'                => $r->narration ?? '-',
                'paymentProof'             => $r->paymentProof,
                'verifyStatus'             => $r->verifyStatus,
                'createdType'              => $r->createdType,
                'partyName'                => $r->partyName ?? '-',
                'byAccountName'            => $r->byAccountName ?? '-',
                'companyName'              => $r->companyName ?? '-',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function getPayment($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');

        $p = DB::table('payment as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->where('p.id', $id)
            ->where('p.companyId', $companyId)
            ->where('p.managePayment', 'Lead')
            ->whereIn('p.voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
            ->where('p.delete', 0)
            ->select('p.*', 'ua.accountName as partyName')
            ->first();

        if (!$p) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        $fmt = fn ($d) => $d ? Carbon::parse($d)->format('d-m-Y') : '';

        return response()->json([
            'id'              => $p->id,
            'encrypted_id'    => $encryptedId,
            'leadId'          => $p->leadId,
            'verifyStatus'    => $p->verifyStatus,
            'voucherType'     => $p->voucherType,
            'isFin'           => $p->paymentCollectedByModules === 'FIN',
            'unicode'         => $p->unicode,
            'partyName'       => $p->partyName,
            'date'            => $fmt($p->date),
            'accountId'       => $p->accountId,
            'amount'          => $p->amount,
            'mode'            => $p->mode,
            'chequeNo'        => $p->chequeNo,
            'chequeDate'      => $fmt($p->chequeDate),
            'chequeClearDate' => $fmt($p->chequeClearDate),
            'narration'       => $p->narration,
            'paymentProof'    => $p->paymentProof,
        ]);
    }

    public function updatePayment(Request $request)
    {
        $companyId = Session::get('companyId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['message' => 'Company year is closed.'], 422);
        }

        $request->validate([
            'paymentId'       => 'required',
            'date'            => 'required|date_format:d-m-Y',
            'accountId'       => 'required|integer',
            'amount'          => 'required|numeric|gt:0',
            'mode'            => 'nullable|in:NEFT,RTGS,IMPS,CHEQUE,UPI',
            'chequeNo'        => 'nullable|string|max:50',
            'chequeDate'      => 'nullable|date_format:d-m-Y',
            'chequeClearDate' => 'nullable|date_format:d-m-Y',
            'paymentProof'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ], [
            'paymentProof.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'paymentProof.max'   => 'File size must not exceed 5MB',
        ]);

        try {
            $id = (int) Crypt::decryptString($request->paymentId);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid id'], 404);
        }

        $parseDate = fn ($d) => empty($d) ? null : Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d');

        return DB::transaction(function () use ($request, $id, $companyId, $parseDate) {

            // lockForUpdate: verify ke saath race na ho
            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('managePayment', 'Lead')
                ->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
                ->where('delete', 0)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['message' => 'Payment not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['message' => 'Only pending payments can be edited.'], 422);
            }

            // Cash/Bank type fix -> DB wali value
            $isBank = $payment->voucherType === 'BANK RECEIPT';
            $isFin  = $payment->paymentCollectedByModules === 'FIN';

            // Account valid hai? (Bank = group 1, Cash = group 4)
            $accOk = Useraccount::where('id', $request->accountId)
                ->where('companyId', $companyId)
                ->where('groupId', $isBank ? 1 : 4)
                ->where('delete', 0)
                ->exists();
            if (!$accOk) {
                return response()->json(['message' => 'Invalid ' . ($isBank ? 'bank' : 'cash') . ' account.'], 422);
            }

            $mode = 'CASH';
            $chequeNo = $chequeDate = $chequeClearDate = null;

            if ($isBank) {
                $mode = $request->mode;
                if (!$mode) {
                    return response()->json(['message' => 'Please select mode.'], 422);
                }
                if ($mode === 'CHEQUE') {
                    if (!$request->chequeNo)        return response()->json(['message' => 'Please enter cheque no.'], 422);
                    if (!$request->chequeDate)      return response()->json(['message' => 'Please enter cheque date.'], 422);
                    if (!$request->chequeClearDate) return response()->json(['message' => 'Please enter cheque clear date.'], 422);
                    $chequeNo        = $request->chequeNo;
                    $chequeDate      = $parseDate($request->chequeDate);
                    $chequeClearDate = $parseDate($request->chequeClearDate);
                }
            }

            $data = [
                'date'            => $parseDate($request->date),
                'accountId'       => $request->accountId,
                'amount'          => $isFin ? $payment->amount : $request->amount,   // FIN ka amount lock
                'mode'            => $mode,
                'chequeNo'        => $chequeNo,
                'chequeDate'      => $chequeDate,
                'chequeClearDate' => $chequeClearDate,
                'narration'       => $request->narration,
            ];

            $oldProof = $payment->paymentProof;
            if ($request->hasFile('paymentProof')) {
                $data['paymentProof'] = ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof');
            }

            // useraccountId, unicode, voucherType, paymentType, module, createdBy same rahenge
            $payment->update($data);

            if ($request->hasFile('paymentProof') && $oldProof) {
                ImageUploader::delete($oldProof);   // purani file hatao
            }

            $down = $this->syncDownPaymentFlag($companyId, $payment->leadId);

            return response()->json(['success' => 'Payment updated successfully.', 'downReceived' => $down]);
        });
    }

    public function deletePayment(Request $request)
    {
        $companyId = Session::get('companyId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['message' => 'Company year is closed.'], 422);
        }

        try {
            $id = (int) Crypt::decryptString($request->paymentId);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($id, $companyId) {

            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('managePayment', 'Lead')
                ->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
                ->where('delete', 0)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['message' => 'Payment not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['message' => 'Only pending payments can be deleted.'], 422);
            }

            // Pending me ledger update hua hi nahi, isliye sirf soft delete
            Payment::where('id', $payment->id)->update([
                'delete'      => true,
                'deletedBy'   => $companyId,
                'deletedType' => 'Super Admin',
                'deleteTime'  => now(),          // date + time
            ]);

            $down = $this->syncDownPaymentFlag($companyId, $payment->leadId);

            return response()->json(['success' => 'Payment deleted successfully.', 'downReceived' => $down]);
        });
    }

    /**
     * Down payment edit/delete ke baad booking ka financeDownPaymentReceived flag dobara set karta hai
     */
    private function syncDownPaymentFlag($companyId, $leadId): int
    {
        $lead = Lead::where('id', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        $booking = Booking::where('leadId', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$lead || !$booking) return 0;

        $margin = (float) $lead->marginMoney;
        $done = $lead->paymentType === 'FINANCE'
            && $margin > 0
            && $this->downPaymentPending($companyId, $leadId, $margin) <= 0;

        $booking->update(['financeDownPaymentReceived' => $done ? 1 : 0]);

        return $done ? 1 : 0;
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');

        $leadData = Lead::from('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->where('l.id', $id)
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->select([
                'l.id', 'l.useraccountId', 'l.modelsId', 'l.variantId', 'l.colourId',
                'l.leadStatus', 'l.quotationNo', 'l.totalAmount', 'l.paymentType',
                // finance
                'l.financeLedgerId', 'l.financeschemeId', 'l.loanROI', 'l.marginMoney',
                'l.financeAmount', 'l.emiAmount', 'l.tenureInMonth', 'l.processingCharge',
                'l.stampDuty', 'l.doCharge', 'l.otherCharge',
                'm.modelName', 'v.variantName', 'c.colourName',
                'ua.accountName', 'ua.mobileNo', 'ua.panNo', 'ua.aadharCardNo',
                'ua.panImage', 'ua.aadharImage', 'ct.cityName',
            ])
            ->first();

        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $booking = Booking::where('companyId', $companyId)
            ->where('leadId', $leadData->id)
            ->where('delete', 0)
            ->first();

        if (!$booking) return response()->json(['error' => 'Booking not found'], 404);

        $financeList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [36, 37])
            ->orderBy('accountName')
            ->get();

        $financeschemeList = Financescheme::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('schemeName')
            ->get();

        $brokerList = Broker::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('brokerName')
            ->get();

        return view('pages.edit_booking', compact('leadData', 'booking', 'financeList', 'financeschemeList', 'brokerList'));
    }

    public function update(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        $leadId        = $request->leadId;

        $leadData = Lead::where('id', $request->leadId)
            ->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $bookingData = Booking::where('leadId', $leadData->id)
            ->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$bookingData) return response()->json(['error' => 'Booking not found'], 404);

        if ((int) $bookingData->isBooking === 1) {
            return response()->json(['error' => 'Vehicle delivery is already done, booking cannot be edited.'], 422);
        }

        $downReceived = (int) $bookingData->financeDownPaymentReceived === 1;

        $newType = $downReceived ? 'FINANCE' : $request->paymentType;
        if (!in_array($newType, ['CASH', 'BANK', 'FINANCE'], true)) {
            return response()->json(['error' => 'Please select a valid payment type.'], 422);
        }

        $fin = $this->emptyFinanceData();
        $downComplete = false;

        if ($newType === 'FINANCE') {
            // Agar finance entry ho chuki hai to margin usi se lock karo
            $finPaid = (float) Payment::where('companyId', $companyId)
                ->where('managePayment', 'Lead')->where('leadId', $leadId)
                ->where('paymentCollectedByModules', 'FIN')
                ->where('delete', 0)->whereIn('verifyStatus', ['Pending', 'Verified'])
                ->sum('amount');

            if ($finPaid > 0) {
                $request->merge(['marginMoney' => max((float) $leadData->totalAmount - $finPaid, 0)]);
            }

            $res = $this->buildFinanceData($request, $companyId, (float) $leadData->totalAmount);
            if (isset($res['error'])) {
                return response()->json(['error' => $res['error']], 422);
            }
            $fin = $res['data'];

            $margin       = (float) $fin['marginMoney'];
            $downComplete = $margin > 0 && $this->downPaymentPending($companyId, $leadId, $margin) <= 0;
        }

        DB::transaction(function () use (
            $request, $leadData, $bookingData, $companyId, $companyyearId,
            $newType, $fin, $downComplete, $downReceived
        ) {
            $leadData->update(array_merge(['paymentType' => $newType], $fin));

            $bookingData->update([
                'financeAtBooking'           => $newType === 'FINANCE' ? 1 : 0,
                'financeDownPaymentReceived' => $downComplete ? 1 : 0,
            ]);

        });

        return response()->json(['success' => 'Booking updated successfully.']);
    }

    public function getBookingData($id)
    {
        $companyId = Session::get('companyId');

        $leadData = Lead::from('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->where('l.id', $id)
            ->select([
                'l.*',
                'b.bookingNo',
                'b.bookingDate',
                'b.financeAtBooking',            // NEW
                'b.financeDownPaymentReceived',  // NEW
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ua.panNo',
                'ua.aadharCardNo',
                'ua.panImage',
                'ua.aadharImage',
                'ct.cityName',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                'pd.chargerNo',
                'pd.keyNo',
            ])
            ->first();

        $receivedPayment = DB::table('payment')
        ->where('companyId', $companyId)
        ->where('delete', 0)
        ->where('managePayment', 'Lead')
        ->whereIn('verifyStatus', ['Pending', 'Verified'])
        ->where('leadId', $id)
        ->sum('amount');

        return response()->json([
            'data' => $leadData,
            'receivedPayment' => $receivedPayment
        ]);
    }

    public function getBookingDetails($id)
    {
        $companyId = Session::get('companyId');

        $leadData = Lead::from('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->where('l.id', $id)
            ->select([
                'l.*',
                'b.bookingNo',
                'b.bookingDate',
                'b.invoiceAmount',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ua.panNo',
                'ua.aadharCardNo',
                'ua.panImage',
                'ua.aadharImage',
                'ct.cityName',
                'pd.chassisNo',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.keyNo',
                'pd.motorNo',
                'pd.chargerNo',
            ])
            ->first();

        $receivedPayment = DB::table('payment')
        ->where('companyId', $companyId)
        ->where('delete', 0)
        ->where('managePayment', 'Lead')
        ->whereIn('verifyStatus', ['Pending', 'Verified'])
        ->where('leadId', $id)
        ->sum('amount');


        return response()->json([
            'data' => $leadData,
            'receivedPayment' => $receivedPayment
        ]);
    }

    public function chassisAllocation()
    {
        $companyId = Session::get('companyId');

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();

        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();

        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();

        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('branchName')->get(['id', 'branchName']);

        $employeeList = Employee::where('companyId', $companyId)
            ->where('delete', 0)->whereIn('roleId', [2, 3, 4])
            ->orderBy('name')->get(['id', 'name']);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        return view('pages.chassis_allocation', compact(
            'modelsList', 'variantList', 'colourList', 'branchList', 'employeeList','usercompany'
        ));
    }

    public function chassisAllocationGetData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        // direct column map
        $columnMap = [
            'quotationNo'      => 'l.quotationNo',
            'bookingNo'        => 'b.bookingNo',
            'customerName'     => 'ua.accountName',
            'mobileNo'         => 'ua.mobileNo',
            'cityName'         => 'ct.cityName',
            'nomineeName'      => 'b.nomineeName',
            'relationNominee'  => 'b.relationNominee',
            'modelName'        => 'm.modelName',
            'variantName'      => 'v.variantName',
            'colourName'       => 'c.colourName',
            'chassisNo'        => 'pd.chassisNo',
            'batteryNo'        => 'pd.batteryNo',
            'motorNo'          => 'pd.motorNo',
            'executiveName'    => 'em.name',
            'paymentType'      => 'l.paymentType',
            'requiredChoiceNo' => 'b.requiredChoiceNo',
            'suggestNo'        => 'b.suggestNo',
            'createdType'      => 'b.vehicleDeliveryCreatedType',
            'followUpStatus'   => 'l.callResponse',
            'leadStatus'       => 'l.leadStatus',
            'brokerStatus'     => 'l.brokerStatus',
            'financeStatus'    => 'l.financeStatus',
        ];

        // dropdown fields -> exact match
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'executiveName',
                            'paymentType', 'requiredChoiceNo', 'createdType', 'followUpStatus',
                            'leadStatus', 'brokerStatus', 'financeStatus'];

        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('employee as em', 'l.salesexecutiveId', '=', 'em.id')   // NEW: executive
            ->leftJoin('branch as brn', 'b.vehicleDeliveryBranchId', '=', 'brn.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'b.vehicleDeliveryCreatedBy')
                    ->where('b.vehicleDeliveryCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                $join->on('br.id', '=', 'b.vehicleDeliveryCreatedBy')
                    ->whereIn('b.vehicleDeliveryCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'b.vehicleDeliveryCreatedBy')
                    ->whereNotIn('b.vehicleDeliveryCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            // NEW: quotation created by
            ->leftJoin("company as qcom", function ($join) {
                $join->on('qcom.id', '=', 'l.quotationCreatedBy')
                    ->where('l.quotationCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as qbr", function($join) {
                $join->on('qbr.id', '=', 'l.quotationCreatedBy')
                    ->whereIn('l.quotationCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as qemp", function ($join) {
                $join->on('qemp.id', '=', 'l.quotationCreatedBy')
                    ->whereNotIn('l.quotationCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            // NEW: payment total
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS paymentAmount
                    FROM payment
                    GROUP BY leadId
                ) p
            "), 'p.leadId', '=', 'l.id')
            ->select([
                'l.id',
                'b.id as bookingId',
                'l.leadStatus',
                'l.quotationNo',
                'l.totalAmount',
                'l.paymentType',
                'l.dmsEnquiryNo',
                'l.brokerStatus',
                'l.financeStatus',
                'l.callResponse',
                'l.quotationCreatedType',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'em.name as salesexecutiveName',
                'b.bookingNo',
                'b.invoiceNo',
                'b.invoiceAmount',
                'b.requestStatus',
                'b.vehicleDeliveryCreatedType',
                'b.nomineeName',
                'b.relationNominee',
                'b.requiredChoiceNo',
                'b.suggestNo',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("COALESCE(p.paymentAmount, 0) AS paymentAmount"),
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirth"),
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
                DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("COALESCE(qcom.companyName, qbr.branchName, qemp.name) as quotationCreatedByName"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('b.delete', 0)
            ->where('b.isBooking', 1);

        $total = (int) $base->count();

        // ---- global search (DataTable default) ----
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
                ->orWhere('b.nomineeName', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('pd.motorNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                ->orWhere('em.name', 'like', "%{$search}%")
                ->orWhere('l.paymentType', 'like', "%{$search}%")
                ->orWhere('l.leadStatus', 'like', "%{$search}%")
                ->orWhere('l.callResponse', 'like', "%{$search}%")
                ->orWhere('l.dmsEnquiryNo', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // ---- NEW: Entry date range filter (booking date) ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('b.bookingDate', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }

        // ---- dropdown/input field filter ----
        $dateColumns = [
            'quotationDate' => 'l.quotationData',
            'bookingDate'   => 'b.bookingDate',
            'purchaseDate'  => 'l.expectedPurchaseDate',
            'nomineeDob'    => 'b.nomineeDateOfBirth',
        ];

        if (isset($dateColumns[$searchField]) && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                $base->whereBetween($dateColumns[$searchField], [$from, $to]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
        elseif ($searchField === 'deliveryTime' && $searchValue !== '') {
            $base->whereRaw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'branchName' && $searchValue !== '') {
            if ($searchValue === 'main') {
                $base->whereNull('brn.id');
            } else {
                $base->where('brn.id', $searchValue); // dropdown value = branch id
            }
        }
        elseif ($searchField === 'createdByName' && $searchValue !== '') {
            $base->whereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'status' && $searchValue !== '') {
            // Success = broker & finance dono approved (2), warna Pending
            if ($searchValue === 'Success') {
                $base->where('l.brokerStatus', 2)->where('l.financeStatus', 2);
            } else {
                $base->where(function ($q) {
                    $q->where('l.brokerStatus', '!=', 2)->orWhere('l.financeStatus', '!=', 2);
                });
            }
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $column = $columnMap[$searchField];
            if (in_array($searchField, $exactMatchFields)) {
                $base->where($column, $searchValue);
            } else {
                $base->where($column, 'like', "%{$searchValue}%");
            }
        }

        if ((int) $request->input('export') === 1) {
            return $this->exportVehicleDeliveryExcel($base);
        }

        $filtered = (int) $base->count();

        // ordering
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'l.id'];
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
                'bookingId' => $r->bookingId,
                'encrypted_id' => $enc,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'leadStatus' => $r->leadStatus,
                'callResponse' => $r->callResponse ?? '',
                'quotationNo' => $r->quotationNo,
                'quotationData' => $r->quotationData ?? '',
                'bookingNo' => $r->bookingNo,
                'invoiceNo' => $r->invoiceNo,
                'requestStatus' => $r->requestStatus,
                'bookingDate' => $r->bookingDate,
                'chassisNo' => $r->chassisNo,
                'batteryNo' => $r->batteryNo,
                'motorNo' => $r->motorNo,
                'brokerStatus' => $r->brokerStatus,
                'financeStatus' => $r->financeStatus,
                'nomineeName' => $r->nomineeName,
                'nomineeDateOfBirth' => $r->nomineeDateOfBirth,
                'relationNominee' => $r->relationNominee,
                'requiredChoiceNo' => $r->requiredChoiceNo,
                'suggestNo' => $r->suggestNo,
                'salesexecutiveName' => $r->salesexecutiveName ?? '',
                'expectedPurchaseDate' => $r->expectedPurchaseDate ?? '',
                'expectedDeliveryTime' => $r->expectedDeliveryTime ?? '',
                'dmsEnquiryNo' => $r->dmsEnquiryNo ?? '',
                'paymentType' => $r->paymentType,
                'totalAmount' => $r->totalAmount ?? '0',
                'invoiceAmount' => $r->invoiceAmount ?? '0',
                'paymentAmount' => $r->paymentAmount ?? '0',
                'branchName' => $r->branchName,
                'vehicleDeliveryCreatedType' => $r->vehicleDeliveryCreatedType,
                'createdByName' => $r->createdByName,
                'quotationCreatedType' => $r->quotationCreatedType ?? '',
                'quotationCreatedByName' => $r->quotationCreatedByName ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function chassisAllocationSelect()
    {
        $companyId = Session::get('companyId');

        // Option 2: Single query with subquery (cleaner)
        $bookingList = Booking::leftJoin('lead as l', 'l.id', '=', 'booking.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->where('booking.companyId', $companyId)
            ->where('booking.delete', 0)
            ->where('booking.requestStatus', 1)
            ->where('booking.isBooking', 0)
            ->where('l.leadStatus', '!=', 'Lost')
            ->select([
                    'l.id', 
                    'booking.bookingNo', 
                    'ua.accountName', 
                    'ua.mobileNo', 
                ])
            ->get();

        $financeList = Useraccount::where('companyId', $companyId)
            ->where('delete', 0)
            ->whereIn('groupId', [36, 37])
            ->orderBy('accountName')
            ->get();

        $brokerList = Broker::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('brokerName')
            ->get();

        return view('pages.add_chassis_allocation', compact('bookingList','financeList','brokerList'));
    }

    public function vehicleDeliveryView(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId = Session::get('companyId');

        // ===== Lead + related master data =====
        $lead = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('useraccount as fac', 'l.financeLedgerId', '=', 'fac.id')
            ->leftJoin('finance as f', 'l.financeId', '=', 'f.id')
            ->leftJoin('financescheme as fs', 'l.financeschemeId', '=', 'fs.id')
            ->leftJoin('broker as brk', 'l.brokerId', '=', 'brk.id')
            ->where('l.id', $id)
            ->where('l.companyId', $companyId)
            ->select(
                'l.*',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ua.panNo',
                'ua.aadharCardNo',
                'ua.panImage',
                'ua.aadharImage',
                'ct.cityName',
                'fac.accountName as financeName',
                'f.salesExecutiveName',
                'fs.schemeName',
                'brk.brokerName'
            )
            ->first();

        if (!$lead) {
            abort(404);
        }

        // ===== Booking + purchase details =====
        $booking = DB::table('booking as b')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->where('b.leadId', $id)
            ->where('b.companyId', $companyId)
            ->where('b.delete', 0)
            ->select(
                'b.*',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.keyNo',
                'pd.motorNo',
                'pd.chargerNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDateFormatted"),
                DB::raw("DATE_FORMAT(b.nomineeDateOfBirth, '%d-%m-%Y') as nomineeDateOfBirthFormatted")
            )
            ->first();

        $receivedPayment = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('managePayment', 'Lead')
            ->where('leadId', $id)
            ->sum('amount');

        // ── Back button URL (kaha se aaya uske hisaab se) ──
        $backUrl = match ($request->query('from')) {
            'rto'   => route('rto-vehicle-delivery'),
            default => route('chassis-allocation'),
        };

        return view('pages.vehicle_delivery_view', compact('lead', 'booking', 'receivedPayment','backUrl'));
    }

    public function chassisAllocationStore(Request $request)
    {
        $leadId        = $request->leadId;
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $leadData = Lead::where('id', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $bookingData = Booking::where('leadId', $leadId)->where('companyId', $companyId)->where('delete', 0)->first();
        if (!$bookingData) return response()->json(['error' => 'Not found'], 404);

        // =========================================================
        // PAYMENT TYPE + FINANCE
        // =========================================================
        $financeAtBooking = (int) $bookingData->financeAtBooking === 1;

        // Finance entry (FIN) ho chuki hai?
        $finPaid = (float) Payment::where('companyId', $companyId)
            ->where('managePayment', 'Lead')->where('leadId', $leadId)
            ->where('paymentCollectedByModules', 'FIN')
            ->where('delete', 0)->whereIn('verifyStatus', ['Pending', 'Verified'])
            ->sum('amount');

        $paymentType = ($financeAtBooking || $finPaid > 0) ? 'FINANCE' : $request->paymentType;
        if (!in_array($paymentType, ['CASH', 'BANK', 'FINANCE'], true)) {
            return response()->json(['error' => 'Please select a valid payment type.'], 422);
        }

        if ($paymentType === 'FINANCE') {
            if ($financeAtBooking) {
                $fin = $this->leadFinanceData($leadData);   // booking me jo save hua wahi
            } else {
                if ($finPaid > 0) {
                    // finance entry ho chuki hai -> margin usi se lock
                    $request->merge(['marginMoney' => max((float) $leadData->totalAmount - $finPaid, 0)]);
                }
                $res = $this->buildFinanceData($request, $companyId, (float) $leadData->totalAmount);
                if (isset($res['error'])) return response()->json(['error' => $res['error']], 422);
                $fin = $res['data'];
            }
        } else {
            $fin = $this->emptyFinanceData();
        }

        $margin        = (float) $fin['marginMoney'];
        $alreadyMarked = (int) $bookingData->financeDownPaymentReceived === 1;

        // margin poora entries se aa chuka hai
        $downComplete = $paymentType === 'FINANCE'
            && $margin > 0
            && $this->downPaymentPending($companyId, $leadId, $margin) <= 0;

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $useraccount = Useraccount::where('id', $leadData->useraccountId)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        // =========================================================
        // PAN / AADHAR NO + IMAGE — use new value if given, else existing
        // =========================================================
        $panNo        = $request->panNo ?: $useraccount->panNo;
        $aadharCardNo = $request->aadharCardNo ?: $useraccount->aadharCardNo;

        $pending = [];

        if (empty($panNo)) {
            $pending[] = 'PAN No';
        }
        if (empty($aadharCardNo)) {
            $pending[] = 'Aadhar No';
        }
        if (empty($useraccount->panImage) && !$request->hasFile('panImage')) {
            $pending[] = 'Pan Image';
        }
        if (empty($useraccount->aadharImage) && !$request->hasFile('aadharImage')) {
            $pending[] = 'Aadhar Image';
        }

        if (!empty($pending)) {
            return response()->json([
                'error' => 'Please fill the following details first: ' . implode(', ', $pending),
            ], 422);
        }

        // =========================================================
        // BACKEND VALIDATION — PAN/Aadhar image type check
        // =========================================================
        $request->validate([
            'panImage'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'aadharImage' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ], [
            'panImage.mimes'    => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'aadharImage.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
        ]);

        // =========================================================
        // BACKEND VALIDATION — image OR pdf for every upload field
        // (pehle hi validate, taaki fail hone par PAN/Aadhar update na ho)
        // =========================================================
        $request->validate([
            'doLetter'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'rcBookImage' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'leftImage'   => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'rightImage'  => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'topImage'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'bottomImage' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
            'meterImage'  => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ], [
            '*.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            '*.max'   => 'File size must not exceed 5MB',
        ]);

        // =========================================================
        // UPDATE PAN/AADHAR IMAGE — sirf tab jab naya file upload ho
        // =========================================================
        $useraccountUpdateData = [
            'panNo'        => $panNo,
            'aadharCardNo' => $aadharCardNo,
        ];

        foreach (['panImage' => 'pan', 'aadharImage' => 'aadhar'] as $field => $prefix) {
            if ($request->hasFile($field)) {
                ImageUploader::delete($useraccount->$field); // purani delete
                $useraccountUpdateData[$field] = ImageUploader::store($request->file($field), 'upload/account', $prefix);
            }
        }

        $useraccount->update($useraccountUpdateData);

        $doLetterPath = '';
        if ($request->hasFile('doLetter')) {
            $doLetterPath = ImageUploader::store($request->file('doLetter'), 'upload/finance', 'do_letter');
        }

        $accessories = json_decode($leadData->accessoriesArray, true) ?? [];

        $accessoriesCount = 0;
        foreach ($accessories as $acc) {
            if (isset($acc['activestatus']) && $acc['activestatus'] == 1) {
                Accessoriesallot::create([
                    'companyId'       => $companyId,
                    'leadId'          => $leadId,
                    'sparepartitemId' => $acc['id'],
                    'taxSlab'         => $acc['taxSlab'],
                    'salesPrice'      => $acc['salesPrice'],
                ]);
                $accessoriesCount++;
            }
        }

        $accessoriesAllotStatus = $accessoriesCount != 0 ? 0 : 1;

        $imageFields = [
            'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
            'warrantyBookImage','odoMeterImage',
            'vehicleLeftImage','vehicleRightImage','vehicleTopImage','vehicleBottomImage',
            'vehicleDeliveryImage','pmeImage',
        ];

        $uploadedImages = [];

        foreach ($imageFields as $field) {
            $uploadedImages[$field] = $request->hasFile($field)
                ? ImageUploader::store($request->file($field), 'uploads/delivery_challan', $field)
                : null;
        }

        $bookingData->update([
            'finalFinanceschemeId'  => $fin['financeschemeId'],
            'finalLoanROI'          => $fin['loanROI'],
            'finalMarginMoney'      => $fin['marginMoney'],
            'finalFinanceAmount'    => $fin['financeAmount'],
            'finalEmiAmount'        => $fin['emiAmount'],
            'finalTenureInMonth'    => $fin['tenureInMonth'],
            'finalProcessingCharge' => $fin['processingCharge'],
            'finalStampDuty'        => $fin['stampDuty'],
            'finalDoCharge'         => $fin['doCharge'],
            'finalOtherCharge'      => $fin['otherCharge'],
            'financeDownPaymentReceived' => ($alreadyMarked || $downComplete) ? 1 : 0,
            'doLetter'               => $doLetterPath,

            'nomineeName'        => $request->nomineeName ?: '',
            'nomineeDateOfBirth' => $parseDate($request->nomineeDateOfBirth),
            'relationNominee'    => $request->relationNominee ?: '',
            'exchangeDiscount'   => $request->exchangeDiscount ?: 0,
            'invoiceAmount'      => $request->invoiceAmount ?: 0,
            'totalAmount'        => $request->totalAmount ?: 0,
            'actualAmount'       => $request->actualAmount ?: 0,
            'brokerId'           => $request->brokerId ?: 0,
            'brokerAmount'       => $request->brokerAmount ?: 0,

            'bChassisNo'      => $request->bChassisNo ?: 0,
            'bBatteryNo'      => $request->bBatteryNo ?: 0,
            'bMotorNo'        => $request->bMotorNo ?: 0,
            'bChargerNo'      => $request->bChargerNo ?: 0,
            'bKeyNo'          => $request->bKeyNo ?: 0,
            'warrantyBook'    => $request->warrantyBook ?: 0,
            'odoMeter'        => $request->odoMeter ?: 0,
            'left'            => $request->left ?: 0,
            'right'           => $request->right ?: 0,
            'top'             => $request->top ?: 0,
            'bottom'          => $request->bottom ?: 0,
            'vehicleDelivery' => $request->vehicleDelivery ?: 0,
            'pme'             => $request->pme ?: 0,

            'requiredChoiceNo' => $request->requiredChoiceNo ?: 'No',
            'suggestNo'        => $request->suggestNo ?: '',

            'chassisImage'         => $uploadedImages['chassisImage'],
            'batteryImage'         => $uploadedImages['batteryImage'],
            'motorImage'           => $uploadedImages['motorImage'],
            'chargerImage'         => $uploadedImages['chargerImage'],
            'keyImage'             => $uploadedImages['keyImage'],
            'warrantyBookImage'    => $uploadedImages['warrantyBookImage'],
            'odoMeterImage'        => $uploadedImages['odoMeterImage'],
            'vehicleLeftImage'     => $uploadedImages['vehicleLeftImage'],
            'vehicleRightImage'    => $uploadedImages['vehicleRightImage'],
            'vehicleTopImage'      => $uploadedImages['vehicleTopImage'],
            'vehicleBottomImage'   => $uploadedImages['vehicleBottomImage'],
            'vehicleDeliveryImage' => $uploadedImages['vehicleDeliveryImage'],
            'pmeImage'             => $uploadedImages['pmeImage'],

            'matin'             => $request->matin === 'No' ? 'No' : 'Yes',
            'grabRail'          => $request->grabRail === 'No' ? 'No' : 'Yes',
            'lhMirror'          => $request->lhMirror === 'No' ? 'No' : 'Yes',
            'rhMirror'          => $request->rhMirror === 'No' ? 'No' : 'Yes',
            'toolKit'           => $request->toolKit === 'No' ? 'No' : 'Yes',
            'ladiesFootrest'    => $request->ladiesFootrest === 'No' ? 'No' : 'Yes',
            'manual'            => $request->manual === 'No' ? 'No' : 'Yes',
            'crashGuard'        => $request->crashGuard === 'No' ? 'No' : 'Yes',
            'frontTyrePressure' => $request->frontTyrePressure === 'No' ? 'No' : 'Yes',
            'rearTyrePressure'  => $request->rearTyrePressure === 'No' ? 'No' : 'Yes',

            'accessoriesAllotStatus' => $accessoriesAllotStatus,
            'isBooking'              => 1,

            'vehicleDeliveryCreatedBy'   => $companyId,
            'vehicleDeliveryCreatedType' => 'Super Admin',
        ]);

        $exchangeFields = [
            'rcBookImage' => 'rc',
            'leftImage'   => 'left',
            'rightImage'  => 'right',
            'topImage'    => 'top',
            'bottomImage' => 'bottom',
            'meterImage'  => 'meter',
        ];

        $uploadedImages = [];

        foreach ($exchangeFields as $field => $prefix) {
            if ($request->hasFile($field)) {
                $uploadedImages[$field] = ImageUploader::store($request->file($field), 'upload/exchange', $prefix);
            } else {
                $uploadedImages[$field] = $leadData->$field ?? '';
            }
        }

        $financeStatus = $paymentType === 'FINANCE' ? ($request->financeStatus ?: 0) : 2;

        $brokerStatus = $request->brokerStatus ?: 0;
        if ($request->changeVehicle != 1) {
            $brokerStatus = 2;
        }

        $leadData->update(array_merge([
            'changeVehicle' => $request->changeVehicle ?: 0,
            'paymentType'   => $paymentType,

            'existingCustomerModel'   => $request->existingCustomerModel ?: '',
            'existingCustomerVariant' => $request->existingCustomerVariant ?: '',
            'existingVehicleYear'     => $request->existingVehicleYear ?: '',
            'customerExpectedPrice'   => $request->customerExpectedPrice ?: 0,
            'brokerId'                => $request->brokerId ?: 0,
            'rtoNo'                   => $request->rtoNo ?: '',
            'marketPrice'             => $request->marketPrice ?: 0,
            'differenceAmount'        => $request->differenceAmount ?: 0,

            'rcBookImage' => $uploadedImages['rcBookImage'],
            'leftImage'   => $uploadedImages['leftImage'],
            'rightImage'  => $uploadedImages['rightImage'],
            'topImage'    => $uploadedImages['topImage'],
            'bottomImage' => $uploadedImages['bottomImage'],
            'meterImage'  => $uploadedImages['meterImage'],

            'financeId'     => $request->financeId ?: 0,
            'financeStatus' => $financeStatus ?: 0,
            'brokerStatus'  => $brokerStatus ?: 0,
        ], $fin));

        $this->sendDeliveryChallanEmail($companyId, $leadData->id);

        return response()->json(['success' => 'Chassis Allocation successfully.']);
    }

    public function bookingCancel($bookingId)
    {

        $companyId = Session::get('companyId');

        // Booking find karo — na mile to 404
        $booking = Booking::where('id', $bookingId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking record not found.'
            ], 404);
        }

        PurchaseDetail::where('id', $booking->purchasedetailsId)
        ->where('companyId', $companyId)
        ->update([
            'isBooked' => 0
        ]);

        $booking->purchasedetailsId = 0;
        $booking->requestStatus = 0;
        $booking->save();

        $lead = Lead::findOrFail($booking->leadId);
        $lead->leadStatus = 'Lost';
        $lead->save();

        return response()->json(['success' => true, 'message' => 'Booking cancel successfully.']);
    }

    public function vehicleDeliveryDelete($bookingId)
    {

        $companyId = Session::get('companyId');

        // Booking find karo — na mile to 404
        $booking = Booking::where('id', $bookingId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking record not found.'
            ], 404);
        }

        Accessoriesallot::where('companyId', $companyId)
            ->where('leadId', $booking->leadId)
            ->delete();

        $booking->isBooking = 0;
        $booking->accessoriesAllotStatus = 0;
        $booking->save();

        return response()->json(['success' => true, 'message' => 'Vehicle delivery delete successfully.']);
    }

    public function chassisApprovedRequest()
    {
        $companyId = Session::get('companyId');
 
        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();
 
        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();
 
        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();
 
        $branchList = Branch::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('branchName')->get(['id', 'branchName']);
 
        $employeeList = Employee::where('companyId', $companyId)
            ->where('delete', 0)->whereIn('roleId', [2, 3, 4])
            ->orderBy('name')->get(['id', 'name']);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();
 
        return view('pages.chassis_approved_request', compact(
            'modelsList', 'variantList', 'colourList', 'branchList', 'employeeList','usercompany'
        ));
    }
 
    public function chassisApprovedRequestData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;
 
        $draw       = (int) $request->input('draw', 1);
        $start      = max(0, (int) $request->input('start', 0));
        $length     = max(1, (int) $request->input('length', 10));
        $search     = trim($request->input('search.value', ''));
        $filterType = trim($request->input('filterType', 'Pending'));
 
        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');
 
        // direct column map
        $columnMap = [
            'quotationNo'   => 'l.quotationNo',
            'bookingNo'     => 'b.bookingNo',
            'customerName'  => 'ua.accountName',
            'mobileNo'      => 'ua.mobileNo',
            'cityName'      => 'ct.cityName',
            'modelName'     => 'm.modelName',
            'variantName'   => 'v.variantName',
            'colourName'    => 'c.colourName',
            'chassisNo'     => 'pd.chassisNo',
            'batteryNo'     => 'pd.batteryNo',
            'motorNo'       => 'pd.motorNo',
            'executiveName' => 'em.name',
            'paymentType'   => 'l.paymentType',
            'createdType'   => 'b.createdType',
            'leadStatus'    => 'l.leadStatus',
        ];
 
        // dropdown fields -> exact match
        $exactMatchFields = ['modelName', 'variantName', 'colourName', 'executiveName',
                             'paymentType', 'createdType', 'leadStatus'];
 
        $base = DB::table('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('employee as em', 'l.salesexecutiveId', '=', 'em.id')
            ->leftJoin('branch as brn', 'b.branchId', '=', 'brn.id')
            // booking created by
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'b.createdBy')
                    ->where('b.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function ($join) {
                $join->on('br.id', '=', 'b.createdBy')
                    ->whereIn('b.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'b.createdBy')
                    ->whereNotIn('b.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            // quotation created by
            ->leftJoin("company as qcom", function ($join) {
                $join->on('qcom.id', '=', 'l.quotationCreatedBy')
                    ->where('l.quotationCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as qbr", function ($join) {
                $join->on('qbr.id', '=', 'l.quotationCreatedBy')
                    ->whereIn('l.quotationCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as qemp", function ($join) {
                $join->on('qemp.id', '=', 'l.quotationCreatedBy')
                    ->whereNotIn('l.quotationCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            // chassis approved by
            ->leftJoin("company as acom", function ($join) {
                $join->on('acom.id', '=', 'b.chassisApprovedCreatedBy')
                    ->where('b.chassisApprovedCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as abr", function ($join) {
                $join->on('abr.id', '=', 'b.chassisApprovedCreatedBy')
                    ->whereIn('b.chassisApprovedCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as aemp", function ($join) {
                $join->on('aemp.id', '=', 'b.chassisApprovedCreatedBy')
                    ->whereNotIn('b.chassisApprovedCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'l.id',
                'b.id as bookingId',
                'l.quotationNo',
                'l.totalAmount',
                'l.paymentType',
                'l.leadStatus',
                'l.callResponse',
                'l.dmsEnquiryNo',
                'l.quotationCreatedType',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'em.name as salesexecutiveName',
                'b.bookingNo',
                'b.isBooking',
                'b.requestStatus',
                'b.createdType',
                'b.chassisApprovedCreatedType',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                DB::raw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') as quotationData"),
                DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
                DB::raw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') as expectedDeliveryTime"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("COALESCE(qcom.companyName, qbr.branchName, qemp.name) as quotationCreatedByName"),
                DB::raw("DATE_FORMAT(b.created, '%d-%m-%Y %h:%i %p') as created"),
                DB::raw("COALESCE(acom.companyName, abr.branchName, aemp.name) as chassisApprovedCreatedByName"),
                DB::raw("DATE_FORMAT(b.chassisApprovedTime, '%d-%m-%Y %h:%i %p') as chassisApprovedTime"),
            ])
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('b.delete', 0)
            ->where('b.purchasedetailsId', '!=', 0);
 
        // TAB FILTER
        if ($filterType === 'Approved') {
            $base->where('b.requestStatus', 1);
        } else {
            $base->where('b.requestStatus', 0);
        }
 
        $total = (int) $base->count();
 
        // ---- global search (DataTable default) ----
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('b.bookingNo', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('pd.motorNo', 'like', "%{$search}%")
                ->orWhere('pd.batteryNo', 'like', "%{$search}%")
                ->orWhere('em.name', 'like', "%{$search}%")
                ->orWhere('l.paymentType', 'like', "%{$search}%")
                ->orWhere('l.leadStatus', 'like', "%{$search}%")
                ->orWhere('brn.branchName', 'like', "%{$search}%")
                ->orWhereRaw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(l.quotationData, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // ---- NEW: Entry date range filter (booking date) ----
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');

        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('b.bookingDate', [$eFrom, $eTo]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
 
        // ---- dropdown/input field filter ----
        $dateColumns = [
            'quotationDate' => 'l.quotationData',
            'bookingDate'   => 'b.bookingDate',
            'purchaseDate'  => 'l.expectedPurchaseDate',
        ];
 
        if (isset($dateColumns[$searchField]) && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                $base->whereBetween($dateColumns[$searchField], [$from, $to]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
        elseif ($searchField === 'deliveryTime' && $searchValue !== '') {
            $base->whereRaw("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'branchName' && $searchValue !== '') {
            if ($searchValue === 'main') {
                $base->whereNull('brn.id');
            } else {
                $base->where('brn.id', $searchValue); // dropdown value = branch id
            }
        }
        elseif ($searchField === 'createdByName' && $searchValue !== '') {
            $base->whereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $column = $columnMap[$searchField];
            if (in_array($searchField, $exactMatchFields)) {
                $base->where($column, $searchValue);
            } else {
                $base->where($column, 'like', "%{$searchValue}%");
            }
        }
 
        $filtered = (int) $base->count();
 
        // ordering
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
 
        $rows = $base->orderBy('l.id', $orderDir)
                    ->offset($start)->limit($length)->get();
 
        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }
 
            return [
                'id'                     => $r->id,
                'bookingId'              => $r->bookingId,
                'encrypted_id'           => $enc,
                'accountName'            => $r->accountName,
                'mobileNo'               => $r->mobileNo ?? '',
                'cityName'               => $r->cityName ?? '',
                'modelName'              => $r->modelName,
                'variantName'            => $r->variantName,
                'colourName'             => $r->colourName,
                'quotationNo'            => $r->quotationNo,
                'quotationData'          => $r->quotationData ?? '',
                'bookingNo'              => $r->bookingNo,
                'bookingDate'            => $r->bookingDate,
                'requestStatus'          => $r->requestStatus,
                'isBooking'              => $r->isBooking,
                'chassisNo'              => $r->chassisNo,
                'batteryNo'              => $r->batteryNo,
                'motorNo'                => $r->motorNo,
                'paymentType'            => $r->paymentType ?? '',
                'leadStatus'             => $r->leadStatus ?? '',
                'callResponse'           => $r->callResponse ?? '',
                'salesexecutiveName'     => $r->salesexecutiveName ?? '',
                'expectedPurchaseDate'   => $r->expectedPurchaseDate ?? '',
                'expectedDeliveryTime'   => $r->expectedDeliveryTime ?? '',
                'branchName'             => $r->branchName,
                'createdType'            => $r->createdType,
                'createdByName'          => $r->createdByName,
                'quotationCreatedType'   => $r->quotationCreatedType ?? '',
                'quotationCreatedByName' => $r->quotationCreatedByName ?? '',
                'created'                => $r->created ?? '',
                'chassisApprovedCreatedType'   => $r->chassisApprovedCreatedType ?? '',
                'chassisApprovedCreatedByName' => $r->chassisApprovedCreatedByName ?? '',
                'chassisApprovedTime'          => $r->chassisApprovedTime ?? '',
            ];
        });
 
        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function chassisApprovedRequestDetails($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $leadData = Lead::from('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('useraccount as fac', 'l.financeLedgerId', '=', 'fac.id')
            ->leftJoin('finance as f', 'l.financeId', '=', 'f.id')
            ->leftJoin('financescheme as fs', 'l.financeschemeId', '=', 'fs.id')
            ->where('l.id', $id)
            ->select([
                'l.*',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ua.panNo',
                'ua.aadharCardNo',
                'ua.panImage',
                'ua.aadharImage',
                'ct.cityName',
                'fac.accountName as financeName',
                'f.salesExecutiveName',
                'fs.schemeName',
            ])
            ->first();

        if (!$leadData) return response()->json(['error' => 'Not found'], 404);

        $booking = Booking::leftJoin('purchasedetails as pd', 'booking.purchasedetailsId', '=', 'pd.id')
            ->where('booking.companyId', $companyId)
            ->where('booking.leadId', $leadData->id)
            ->where('booking.delete', 0)
            ->select([
                'booking.*',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                'pd.keyNo',
                'pd.chargerNo',
            ])
            ->first();

        $paymentList = Payment::where('leadId', $id)
            ->where('companyId', $companyId)
            ->where('managePayment', 'Lead')
            ->where('leadId', $id)
            ->where('delete', 0)
            ->get();

        return view('pages.chassis_approved_request_details', compact('leadData','booking','paymentList'));
    }

    public function updateRequestStatus(Request $request)
    {
        $request->validate([
            'bookingId'    => 'required|integer',
            'requestStatus' => 'required|in:0,1,2',
        ]);

        $companyId = Session::get('companyId');

        // Booking find karo — na mile to 404
        $booking = Booking::where('id', $request->bookingId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking record not found.'
            ], 404);
        }

        // Vehicle delivery ho chuki hai to status change allowed nahi
        if ((int) $booking->isBooking !== 0) {
            return response()->json([
                'success' => false,
                'message' => 'Status cannot be changed because vehicle delivery is already done.'
            ], 422);
        }

        $requestStatus = $request->requestStatus;

        if($requestStatus == '2'){  

            PurchaseDetail::where('id', $booking->purchasedetailsId)
            ->where('companyId', $companyId)
            ->update([
                'isBooked' => 0
            ]);
            $booking->purchasedetailsId = 0;
        }

        $booking->requestStatus = $requestStatus;
        $booking->chassisApprovedCreatedBy = $companyId;
        $booking->chassisApprovedCreatedType = 'Super Admin';
        $booking->chassisApprovedTime = now();
        $booking->save();

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }

    public function newChassisAllot($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');

        $leadData = Lead::from('lead as l')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->where('l.id', $id)
            ->where('l.companyId', $companyId)
            ->select([
                'l.id',
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                'l.totalAmount',
                'l.paymentType',
                'b.id as bookingId',
                'b.bookingNo',
                DB::raw("DATE_FORMAT(b.bookingDate, '%d-%m-%Y') as bookingDate"),
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName as customerName',
                'ua.mobileNo',
                'ct.cityName',
            ])
            ->first();

        if (!$leadData) return abort(404);

        return view('pages.new_chassis_allot', compact('leadData'));
    }

    public function newChassisAllotStore(Request $request)
    {
        $request->validate([
            'leadId' => 'required|integer',
            'purchasedetailsId' => 'required|integer',
        ], [
            'purchasedetailsId.required' => 'Please select chassis no',
        ]);

        $companyId = Session::get('companyId');
        $leadId = $request->leadId;

        $bookingData = Booking::where('leadId', $leadId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$bookingData) {
            return response()->json(['error' => 'Booking not found'], 404);
        }

        // ===== Purani chassis release karo (agar thi) =====
        if (!empty($bookingData->purchasedetailsId)) {
            PurchaseDetail::where('id', $bookingData->purchasedetailsId)
                ->where('companyId', $companyId)
                ->update(['isBooked' => 0]);
        }

        // ===== Nayi chassis assign karo =====
        PurchaseDetail::where('id', $request->purchasedetailsId)
            ->where('companyId', $companyId)
            ->update(['isBooked' => 1]);

        $bookingData->update([
            'purchasedetailsId' => $request->purchasedetailsId,
            'requestStatus' => 0, // dobara pending/verify ke liye reset
        ]);

        return response()->json(['success' => 'New Chassis Allot successfully.']);
    }

    private function exportBookingExcel($base)
    {
        $headings = [
            'Q. No', 'Q. Date', 'Booking No', 'Booking Date',
            'Customer Name', 'Mobile No', 'City',
            'Model', 'Variant', 'Colour',
            'Chassis No', 'Battery No', 'Motor No',
            'Executive', 'Purchase Date', 'Delivery Time',
            'Payment Type', 'Total Amount',
            'Branch', 'Created By', 'Created Type', 'Q. Created By',
            'Payment', 'Follow-up', 'Lead Status', 'Status',
        ];
 
        $query = $base->orderBy('l.id', 'desc');
 
        return $this->downloadExcel(
            $this->exportFileName('booking_report'),
            $headings,
            $query,
            function ($r) {
                return [
                    $r->quotationNo,
                    $r->quotationData,
                    $r->bookingNo,
                    $r->bookingDate,
                    $r->accountName,
                    $r->mobileNo,
                    $r->cityName,
                    $r->modelName,
                    $r->variantName,
                    $r->colourName,
                    $r->chassisNo,
                    $r->batteryNo,
                    $r->motorNo,
                    $r->salesexecutiveName,
                    $r->expectedPurchaseDate,
                    $r->expectedDeliveryTime,
                    $r->paymentType,
                    (float) $r->totalAmount,
                    $r->branchName,
                    $r->createdByName,
                    $r->createdType,
                    $r->quotationCreatedByName,
                    $this->exportPaymentStatus($r->invoiceAmount, $r->paymentAmount, $r->totalAmount),
                    $r->callResponse,
                    $r->leadStatus,
                    $this->exportRequestStatus($r->requestStatus),
                ];
            }
        );
    }

    private function exportVehicleDeliveryExcel($base)
    {
        $headings = [
            'Q. No', 'Q. Date', 'Booking No', 'Booking Date',
            'Customer Name', 'Mobile No', 'City',
            'Nominee Name', 'Nominee DOB', 'Relation With Nominee',
            'Model', 'Variant', 'Colour',
            'Chassis No', 'Battery No', 'Motor No',
            'Executive', 'Purchase Date', 'Delivery Time',
            'Payment Type', 'Total Amount',
            'Required Choice No', 'Suggest No',
            'Branch', 'Created By', 'Created Type', 'Q. Created By',
            'Payment', 'Follow-up', 'Lead Status',
            'Broker Status', 'Finance Status', 'Status',
        ];
 
        $query = $base->orderBy('l.id', 'desc');
 
        return $this->downloadExcel(
            $this->exportFileName('vehicle_delivery_report'),
            $headings,
            $query,
            function ($r) {
                $status = ((int) $r->brokerStatus === 2 && (int) $r->financeStatus === 2)
                    ? 'Success' : 'Pending';
 
                return [
                    $r->quotationNo,
                    $r->quotationData,
                    $r->bookingNo,
                    $r->bookingDate,
                    $r->accountName,
                    $r->mobileNo,
                    $r->cityName,
                    $r->nomineeName,
                    $r->nomineeDateOfBirth,
                    $r->relationNominee,
                    $r->modelName,
                    $r->variantName,
                    $r->colourName,
                    $r->chassisNo,
                    $r->batteryNo,
                    $r->motorNo,
                    $r->salesexecutiveName,
                    $r->expectedPurchaseDate,
                    $r->expectedDeliveryTime,
                    $r->paymentType,
                    (float) $r->totalAmount,
                    $r->requiredChoiceNo,
                    $r->suggestNo,
                    $r->branchName,
                    $r->createdByName,
                    $r->vehicleDeliveryCreatedType,
                    $r->quotationCreatedByName,
                    $this->exportPaymentStatus($r->invoiceAmount, $r->paymentAmount, $r->totalAmount),
                    $r->callResponse,
                    $r->leadStatus,
                    $this->exportApprovalStatus($r->brokerStatus),
                    $this->exportApprovalStatus($r->financeStatus),
                    $status,
                ];
            }
        );
    }

}