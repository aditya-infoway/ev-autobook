<?php

namespace App\Http\Controllers\Employee\SalesExecutive;

use App\Traits\SalesExecutiveBranchType;
use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Models\Jobcard;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Useraccount;
use App\Models\Lead;
use App\Models\Paymentgroup;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PaymentController extends Controller
{
    use SalesExecutiveBranchType;

    public function receiptView()
    {
        $companyId  = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        $useraccount = Useraccount::where('companyId', $companyId)
            ->where('delete', false)
            ->orderBy('accountName')
            ->get(['id', 'accountName', 'mobileNo', 'currentBalance', 'currentDrOrCr']);

        $accounts = fn ($groupId) => Useraccount::where('groupId', $groupId)
            ->where('companyId', $companyId)
            ->where('createdType', 'Super Admin')
            ->where('status', 1)
            ->where('delete', false)
            ->orderBy('accountName')
            ->get(['id', 'accountName']);

        $groups = fn ($type) => Paymentgroup::where('type', $type)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->orderBy('groupName')
            ->get(['id', 'groupName']);

        $useraccountCashList = $accounts('4');
        $useraccountBankList = $accounts('1');
        $cashGroupList = $groups('Cash Receipt');
        $bankGroupList = $groups('Bank Receipt');

        $leadList = Lead::from('lead as l')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->where('l.companyId', $companyId)
            ->where('b.createdBy', $employeeId)
            ->where('b.createdType', 'Sales Executive')
            ->where('l.delete', false)
            ->select([
                'l.id', 'l.quotationNo', 'b.bookingNo', 'b.bookingDate',
                'ua.accountName', 'ua.mobileNo',
            ])
            ->get();

        return view('employee.salesexecutive.receipt', array_merge(compact(
            'useraccount', 'useraccountCashList', 'useraccountBankList',
            'cashGroupList', 'bankGroupList', 'leadList'
        ), $this->branchViewData()));
    }

    public function receiptData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $employeeId    = Session::get('employeeId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim((string) $request->input('search.value', ''));
        $voucherFilter = $request->input('voucherFilter', 'all');

        $voucherTypes = match ($voucherFilter) {
            'CASH'  => ['CASH RECEIPT'],
            'BANK'  => ['BANK RECEIPT'],
            default => ['CASH RECEIPT', 'BANK RECEIPT'],
        };

        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId', '=', 'ua2.id')
            ->leftJoin('company as com', function ($join) {
                $join->on('com.id', '=', 'p.createdBy')->where('p.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'p.createdBy')->whereIn('p.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'p.createdBy')->whereNotIn('p.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'p.id', 'p.voucherType', 'ua.accountName', 'ua2.accountName as byAccountName',
                'p.amount', 'p.unicode', 'p.paymentCollectedByModules', 'p.narration',
                'p.paymentProof', 'p.mode', 'p.chequeNo', 'p.createdType',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.chequeDate, '%d-%m-%Y') as chequeDate"),
                DB::raw("DATE_FORMAT(p.chequeClearDate, '%d-%m-%Y') as chequeClearDate"),
                DB::raw('COALESCE(com.companyName, br.branchName, emp.name) as createdByName'),
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.createdBy', $employeeId)
            ->where('p.createdType', 'Sales Executive')
            ->whereIn('p.voucherType', $voucherTypes)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                foreach (['ua.accountName', 'ua2.accountName', 'p.unicode', 'p.voucherType',
                        'p.paymentCollectedByModules', 'p.createdType', 'p.mode',
                        'p.chequeNo', 'p.amount', 'p.narration'] as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        $filtered = (int) $base->count();

        $columnsMap = [0 => 'p.id', 1 => 'p.date', 2 => 'p.unicode', 3 => 'p.voucherType',
                    4 => 'ua2.accountName', 5 => 'ua.accountName', 6 => 'p.amount'];
        $orderBy  = $columnsMap[(int) $request->input('order.0.column', 0)] ?? 'p.id';
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy($orderBy, $orderDir)
            ->orderBy('p.id', 'desc')
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            $isBank = $r->voucherType === 'BANK RECEIPT';
            return [
                'id' => $r->id,
                'encrypted_id' => Crypt::encryptString((string) $r->id),
                'voucherType' => $r->voucherType,
                'date' => $r->date ?? '',
                'unicode' => $r->unicode ?? '',
                'paymentCollectedByModules' => $r->paymentCollectedByModules ?? '',
                'byAccountName' => $r->byAccountName ?? '',
                'accountName' => $r->accountName ?? '',
                'amount' => $r->amount ?? '',
                'mode' => $isBank ? ($r->mode ?? '') : 'CASH',
                'chequeNo' => $r->chequeNo ?? '',
                'chequeDate' => $r->chequeDate ?? '',
                'chequeClearDate' => $r->chequeClearDate ?? '',
                'narration' => $r->narration ?? '',
                'paymentProof' => $r->paymentProof ?? '',
                'createdType' => $r->createdType ?? '',
                'createdByName' => $r->createdByName ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function receiptSave(Request $request)
    {
        $companyId     = Session::get('company_id');
        $employeeId    = Session::get('employeeId');
        $companyyearId = Session::get('companyyearId');
        $branchId      = Session::get('branchId');
        $addType       = Session::get('app_mode');

        $isBank   = $request->receiptVoucher === 'BANK';
        $isCheque = $isBank && $request->mode === 'CHEQUE';
        $chequeRule = $isCheque ? 'required|' : 'nullable|';

        $request->validate([
            'receiptVoucher'  => 'required|in:CASH,BANK',
            'accountId'       => 'required|integer',
            'useraccountId'   => 'required|integer',
            'leadId'          => 'required|integer',
            'unicode'         => 'required',
            'date'            => 'required|date_format:d-m-Y',
            'amount'          => 'required|numeric|gt:0',
            'mode'            => $isBank ? 'required|in:NEFT,RTGS,IMPS,CHEQUE,UPI' : 'nullable',
            'chequeNo'        => $chequeRule . 'string|max:50',
            'chequeDate'      => $chequeRule . 'date_format:d-m-Y',
            'chequeClearDate' => $chequeRule . 'date_format:d-m-Y',
            'paymentProof'    => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ], [
            'paymentProof.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'paymentProof.max'   => 'File size must not exceed 10MB',
        ]);

        // branchId = 0 -> branchType null (purana flow)
        [$branchType, $typeError] = $this->resolveBranchType($request, 'branchType');
        if ($typeError) {
            return response()->json(['status' => false, 'message' => $typeError], 422);
        }
        if ($branchType && !$this->isValidAccount($request->accountId, $isBank ? 1 : 4, $branchType, $branchId)) {
            return response()->json(['status' => false, 'message' => 'Selected account does not belong to this branch type.'], 422);
        }

        $parseDate = fn ($date) => empty($date) ? null : Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');

        $proofPath = $request->hasFile('paymentProof')
            ? ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof')
            : null;

        $data = [
            'companyId' => $companyId,
            'companyyearId' => $companyyearId,
            'branchId' => $branchId,
            'addType' => $addType,
            'date' => $parseDate($request->date),
            'useraccountId' => $request->useraccountId,
            'unicode' => $request->unicode,
            'voucherType' => $isBank ? 'BANK RECEIPT' : 'CASH RECEIPT',
            'paymentCollectedByModules' => $isBank ? 'LBR' : 'LCR',
            'managePayment' => 'Lead',
            'leadId' => $request->leadId ?: 0,
            'paymentType' => $isBank ? 'BANK' : 'CASH',
            'mode' => $isBank ? $request->mode : 'CASH',
            'amount' => $request->amount,
            'accountId' => $request->accountId,
            'narration' => $request->narration,
            'paymentgroupId' => $request->paymentgroupId ?: 0,
            'paymentProof' => $proofPath,
            'createdBy' => $employeeId,
            'createdType' => 'Sales Executive',
            'verifyStatus' => 'Pending',
        ];

        if ($branchType) {
            $data['branchType'] = $branchType;
        }

        if ($isCheque) {
            $data['chequeNo'] = $request->chequeNo;
            $data['chequeDate'] = $parseDate($request->chequeDate);
            $data['chequeClearDate'] = $parseDate($request->chequeClearDate);
        }

        Payment::create($data);

        return response()->json(['success' => ($isBank ? 'Bank' : 'Cash') . ' receipt added successfully.']);
    }

    public function cashReceiptView(){
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        $useraccount = Useraccount::where('companyId', $companyId)
        ->orderBy('accountName')
        ->where('delete', false)
        ->get(['id', 'accountName', 'mobileNo', 'currentBalance', 'currentDrOrCr']);

        $useraccountCaseList = Useraccount::where('groupId', '4')
            ->where('companyId', $companyId)
            ->orderBy('accountName')
            ->where('createdType', 'Super Admin')
            ->where('delete', false)
            ->get(['id', 'accountName']);

        $leadList = Lead::from('lead as l')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->where('l.companyId', $companyId)
            ->where('b.createdBy', $employeeId)
            ->where('b.createdType', 'Sales Executive')
            ->where('l.delete', false)
            ->select([
                'l.id',
                'l.quotationNo',
                'b.bookingNo',
                'b.bookingDate',
                'ua.accountName',
                'ua.mobileNo',
            ])
            ->get();

        $paymentGroupList = Paymentgroup::where('type', 'Cash Receipt')
            ->where('companyId', $companyId)
            ->orderBy('groupName')
            ->where('delete', false)
            ->get(['id', 'groupName']);

        return view('employee.salesexecutive.cash_receipt', compact('useraccount','useraccountCaseList','leadList','paymentGroupList')); // keep your blade name
    }

    public function bankReceiptView(){
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
        
        $useraccount = Useraccount::where('companyId', $companyId)
        ->orderBy('accountName')
        ->where('delete', false)
        ->get(['id', 'accountName', 'mobileNo', 'currentBalance', 'currentDrOrCr']);

        $useraccountBankList = Useraccount::where('groupId', '1')
            ->where('companyId', $companyId)
            ->orderBy('accountName')
            ->where('createdType', 'Super Admin')
            ->where('delete', false)
            ->get(['id', 'accountName']);

        $leadList = Lead::from('lead as l')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->where('l.companyId', $companyId)
            ->where('b.createdBy', $employeeId)
            ->where('b.createdType', 'Sales Executive')
            ->where('l.delete', false)
            ->select([
                'l.id',
                'l.quotationNo',
                'b.bookingNo',
                'b.bookingDate',
                'ua.accountName',
                'ua.mobileNo',
            ])
            ->get();

        $paymentGroupList = Paymentgroup::where('type', 'Bank Receipt')
            ->where('companyId', $companyId)
            ->orderBy('groupName')
            ->where('delete', false)
            ->get(['id', 'groupName']);

        return view('employee.salesexecutive.bank_receipt', compact('useraccount','useraccountBankList','leadList','paymentGroupList'));
    }

    public function codeGenerate($type)
    {
        $companyId = Session::get('company_id');

        if($type == 'CASH RECEIPT'){
            $unicode = $this->generateCashReceiptCode($companyId);
        }else if($type == 'BANK RECEIPT'){
            $unicode = $this->generateBankReceiptCode($companyId);
        }else if($type == 'CASH PAYMENT'){
            $unicode = $this->generateCashPaymentCode($companyId);
        }else if($type == 'BANK PAYMENT'){
             $unicode = $this->generateBankPaymentCode($companyId);
        }else if($type == 'CONTRA'){
            $unicode = $this->generateContraCode($companyId);
        }else if($type == 'JOURNAL ENTRIES'){
            $unicode = $this->generateJournalEntriesCode($companyId);
        }

        return response()->json([
            'unicode' => $unicode
        ]);
    }

    public function cashReceiptData(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $moduleType = $request->input('moduleType', 'all');


        // base query: join with category to get categoryName
        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId', '=', 'ua2.id')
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
                'p.id',
                'ua.accountName',
                'ua2.accountName as byAccountName',
                'p.amount',
                'p.unicode',
                'p.paymentCollectedByModules',
                'p.narration',
                'p.paymentProof',
                'p.createdType',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.createdBy', $employeeId)
            ->where('p.createdType', 'Sales Executive')
            ->where('p.voucherType', 'CASH RECEIPT')
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', false);

            if ($moduleType !== 'all') {
                $base->where('p.addType', $moduleType);
            }

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('p.unicode', 'like', "%{$search}%")
                ->orWhere('p.paymentCollectedByModules', 'like', "%{$search}%")
                ->orWhere('p.createdType', 'like', "%{$search}%")
                ->orWhere('p.amount', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'p.id', 1=>'ua.accountName', 2=>'p.amount', 3=>'p.date',4=>'p.unicode',5=>'p.paymentCollectedByModules'];
        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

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
                'createdByName' => $r->createdByName,
                'accountName' => $r->accountName,
                'byAccountName' => $r->byAccountName,
                'amount' => $r->amount ?? '',
                'unicode' => $r->unicode ?? '',
                'paymentCollectedByModules' => $r->paymentCollectedByModules ?? '',
                'narration' => $r->narration ?? '',
                'paymentProof' => $r->paymentProof ?? '',
                'createdType' => $r->createdType ?? '',
                'date' => $r->date ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function bankReceiptData(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $moduleType = $request->input('moduleType', 'all');

        // base query: join with category to get categoryName
        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId', '=', 'ua2.id')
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
                'p.id',
                'ua.accountName',
                'ua2.accountName as byAccountName',
                'p.amount',
                'p.unicode',
                'p.paymentCollectedByModules',
                'p.narration',
                'p.paymentProof',
                'p.mode',
                'p.chequeNo',
                'p.createdType',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.chequeDate, '%d-%m-%Y') as chequeDate"),
                DB::raw("DATE_FORMAT(p.chequeClearDate, '%d-%m-%Y') as chequeClearDate"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.createdBy', $employeeId)
            ->where('p.createdType', 'Sales Executive')
            ->where('p.voucherType', 'BANK RECEIPT')
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', false);

            if ($moduleType !== 'all') {
                $base->where('p.addType', $moduleType);
            }

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('p.unicode', 'like', "%{$search}%")
                ->orWhere('p.paymentCollectedByModules', 'like', "%{$search}%")
                ->orWhere('p.createdType', 'like', "%{$search}%")
                ->orWhere('p.mode', 'like', "%{$search}%")
                ->orWhere('p.chequeNo', 'like', "%{$search}%")
                ->orWhere('p.amount', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'p.id', 1=>'ua.accountName', 2=>'p.amount', 3=>'p.date',4=>'p.unicode',5=>'p.paymentCollectedByModules'];
        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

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
                'createdByName' => $r->createdByName,
                'accountName' => $r->accountName,
                'byAccountName' => $r->byAccountName,
                'amount' => $r->amount ?? '',
                'unicode' => $r->unicode ?? '',
                'paymentCollectedByModules' => $r->paymentCollectedByModules ?? '',
                'narration' => $r->narration ?? '',
                'paymentProof' => $r->paymentProof ?? '',
                'createdType' => $r->createdType ?? '',
                'mode' => $r->mode ?? '',
                'chequeNo' => $r->chequeNo ?? '',
                'chequeDate' => $r->chequeDate ?? '',
                'chequeClearDate' => $r->chequeClearDate ?? '',
                'date' => $r->date ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function cashReceiptSave(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');
        $addType = Session::get('app_mode');

        $voucherType = 'CASH RECEIPT';
        $paymentCollectedByModules = 'CR';

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $request->validate([
            'paymentProof' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ], [
            'paymentProof.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'paymentProof.max'   => 'File size must not exceed 10MB',
        ]);

        $managePayment = 'Lead';
        $paymentCollectedByModules = 'LCR';

        // Payment proof upload (image OR pdf — works as-is)
        $proofPath = null;
        if ($request->hasFile('paymentProof')) {
            $proofPath = ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof');
        }

        payment::create([
            'companyId' => $companyId,
            'companyyearId' => $companyyearId,
            'branchId' => $branchId,
            'addType' => $addType,
            'date' => $parseDate($request->date),
            'useraccountId' => $request->useraccountId,
            'unicode' => $request->unicode,
            'voucherType' => $voucherType,
            'paymentCollectedByModules' => $paymentCollectedByModules,
            'managePayment' => $managePayment,
            'leadId' => $request->leadId ?: 0,
            'paymentType' => 'CASH',
            'mode' => 'CASH',
            'amount' => $request->amount,
            'accountId' => $request->accountId,
            'narration' => $request->narration,
            'paymentProof' => $proofPath,

            'createdBy' => $employeeId,
            'createdType' => 'Sales Executive',
            'verifyStatus' => 'Pending',
        ]); 

        return response()->json(['success' => 'Cash receipt added successfully.']);
    }

    public function bankReceiptSave(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
        $branchId = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        $addType = Session::get('app_mode');

        $voucherType = 'BANK RECEIPT';
        $paymentCollectedByModules = 'BR';

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $request->validate([
            'paymentProof' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ], [
            'paymentProof.mimes' => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'paymentProof.max'   => 'File size must not exceed 5MB',
        ]);

        $managePayment = 'Lead';
        $paymentCollectedByModules = 'LBR';

        // Payment proof upload (image OR pdf — works as-is)
        $proofPath = null;
        if ($request->hasFile('paymentProof')) {
            $proofPath = ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof');
        }

        payment::create([
            'companyId' => $companyId,
            'companyyearId' => $companyyearId,
            'branchId' => $branchId,
            'addType' => $addType,
            'date' => $parseDate($request->date),
            'useraccountId' => $request->useraccountId,
            'unicode' => $request->unicode,
            'voucherType' => $voucherType,
            'paymentCollectedByModules' => $paymentCollectedByModules,
            'managePayment' => $managePayment,
            'leadId' => $request->leadId ?: 0,
            'paymentType' => 'BANK',
            'amount' => $request->amount,
            'accountId' => $request->accountId,
            'narration' => $request->narration,
            'mode' => $request->mode,
            'chequeNo' => $request->chequeNo,
            'chequeDate' => $parseDate($request->chequeDate),
            'chequeClearDate' => $parseDate($request->chequeClearDate),
            'paymentProof' => $proofPath,

            'createdBy' => $employeeId,
            'createdType' => 'Sales Executive',
            'verifyStatus' => 'Pending',
        ]); 

        return response()->json(['success' => 'Bank receipt added successfully.']);
    }

    public function bookingRefundSave(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $employeeId = Session::get('employeeId');
        $branchId = Session::get('branchId');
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
            'branchId' => $branchId,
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
            'createdType' => 'Sales Executive',
            'verifyStatus' => 'Pending',
        ]);

        return response()->json(['success' => 'Booking refund added successfully.']);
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

        return view('employee.salesexecutive.booking_payment_history', compact('leadData','paymentHistory'));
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

    public function paymentRejectedView()
    {
        return view('employee.salesexecutive.payment_rejected');
    }

    public function paymentRejectedData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $employeeId = Session::get('employeeId');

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
            ->where('p.createdBy', $employeeId)
            ->where('p.createdType', 'Sales Executive')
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

}