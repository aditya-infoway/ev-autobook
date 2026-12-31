<?php

namespace App\Http\Controllers\Branch;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Country;
use App\Models\Jobcard;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Useraccount;
use App\Models\Lead;
use App\Models\Paymentgroup;
use App\Models\Sparepartpurchase;
use App\Models\Stocktransfer;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PaymentController extends Controller
{
    
    public function paymentView()
    {
        return $this->voucherView('payment');
    }

    public function receiptView()
    {
        return $this->voucherView('receipt');
    }

    private function voucherView(string $kind)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');
        $isPayment = $kind === 'payment';
        $word      = $isPayment ? 'Payment' : 'Receipt';

        // Payment me sirf branch ke account. Receipt me branchType ke hisab se AJAX se aate hai.
        $accounts = fn ($groupId) => Useraccount::where('groupId', $groupId)
            ->where('companyId', $companyId)
            ->where('createdType', 'Branch')
            ->where('createdBy', $branchId)
            ->where('status', 1)
            ->where('delete', false)
            ->orderBy('accountName')
            ->get(['id', 'accountName']);

        $groups = fn ($type) => Paymentgroup::where('type', $type)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->orderBy('groupName')
            ->get(['id', 'groupName']);

        $leadList = Lead::leftJoin('booking as b', 'lead.id', '=', 'b.leadId')
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->where('b.delete', 0)
            ->when($isPayment, fn ($q) => $q->where('lead.branchId', $branchId)->where('lead.leadStatus', 'Lost'))
            ->when(!$isPayment, fn ($q) => $q->where('b.branchId', $branchId)
                ->where(fn ($w) => $w->whereNull('b.invoiceNo')->orWhere('b.invoiceNo', '')))
            ->orderBy('lead.quotationNo')
            ->get(['lead.id', 'b.bookingNo']);

        $jobcardList = $isPayment ? collect() : Jobcard::where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->where('delete', false)
            ->orderBy('jobCardNo')
            ->get(['id', 'jobCardNo']);

        $stocktransferList = !$isPayment ? collect() : Stocktransfer::where('companyId', $companyId)
            ->where('toBranchId', $branchId)
            ->where('delete', false)
            ->where('terms', 'Credit')
            ->get(['id', 'stockTransferCode']);

        return view("branch.{$kind}", [
            'useraccountCashList' => $isPayment ? $accounts('4') : collect(),
            'useraccountBankList' => $isPayment ? $accounts('1') : collect(),
            'cashGroupList'     => $groups("Cash {$word}"),
            'bankGroupList'     => $groups("Bank {$word}"),
            'leadList'          => $leadList,
            'jobcardList'       => $jobcardList,
            'stocktransferList' => $stocktransferList,
            'countries'         => Country::orderByRaw("name = 'India' DESC")->orderBy('name')->get(),
            'usercompany'       => UserCompany::where('companyId', $companyId)->first(),
            'branchData'        => Branch::where('id', $branchId)->first(),
            'salesSerialType'   => $this->getPurchaseBillSerialType($companyId),
        ]);
    }

    public function contraView(){
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $paymentGroupList = Paymentgroup::where('type', 'Contra')
            ->where('companyId', $companyId)
            ->orderBy('groupName')
            ->where('delete', false)
            ->get(['id', 'groupName']);

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $branchData = Branch::where('id', $branchId)
            ->first();

        return view('branch.contra', compact('paymentGroupList','usercompany','branchData'));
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

    public function paymentData(Request $request)
    {
        return $this->voucherData($request, 'PAYMENT');
    }

    public function receiptData(Request $request)
    {
        return $this->voucherData($request, 'RECEIPT');
    }

    private function voucherData(Request $request, string $word)
    {
        $companyId     = Session::get('company_id');
        $branchId      = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $companyName = UserCompany::where('companyId', $companyId)->value('companyName');

        $start      = max(0, (int) $request->input('start', 0));
        $length     = max(1, (int) $request->input('length', 10));
        $search     = trim((string) $request->input('search.value', ''));
        $moduleType = $request->input('moduleType', 'all');

        $voucherTypes = match ($request->input('voucherFilter', 'all')) {
            'CASH'  => ["CASH {$word}"],
            'BANK'  => ["BANK {$word}"],
            default => ["CASH {$word}", "BANK {$word}"],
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
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->whereIn('p.voucherType', $voucherTypes)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', false);

        if ($moduleType !== 'all') $base->where('p.addType', $moduleType);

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

        $rows = $base->select([
                'p.id', 'p.voucherType', 'ua.accountName', 'ua2.accountName as byAccountName',
                'p.amount', 'p.unicode', 'p.paymentCollectedByModules', 'p.narration',
                'p.paymentProof', 'p.invoiceAvailable', 'p.invoiceFile', 'p.mode',
                'p.chequeNo', 'p.createdType', 'p.verifyStatus',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.chequeDate, '%d-%m-%Y') as chequeDate"),
                DB::raw("DATE_FORMAT(p.chequeClearDate, '%d-%m-%Y') as chequeClearDate"),
                DB::raw('COALESCE(com.companyName, br.branchName, emp.name) as createdByName'),
            ])
            ->orderBy($orderBy, $orderDir)
            ->orderBy('p.id', 'desc')
            ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) use ($companyName) {
            $isBank     = str_starts_with($r->voucherType, 'BANK');
            $hasInvoice = $r->invoiceAvailable === 'Yes';
            $isPurchase = in_array($r->paymentCollectedByModules, ['SPCP', 'SPBP', 'PCP', 'PBP']);

            return [
                'encrypted_id'              => Crypt::encryptString((string) $r->id),
                'voucherType'               => $r->voucherType,
                'date'                      => $r->date ?? '',
                'unicode'                   => $r->unicode ?? '',
                'paymentCollectedByModules' => $r->paymentCollectedByModules ?? '',
                'byAccountName'             => $r->byAccountName ?? '',
                'accountName'               => $r->accountName ?: ($isPurchase ? $companyName : ''),
                'amount'                    => $r->amount ?? '',
                'mode'                      => $isBank ? ($r->mode ?? '') : 'CASH',
                'chequeNo'                  => $r->chequeNo ?? '',
                'chequeDate'                => $r->chequeDate ?? '',
                'chequeClearDate'           => $r->chequeClearDate ?? '',
                'narration'                 => $r->narration ?? '',
                'paymentProof'              => $r->paymentProof ?? '',
                'invoiceAvailable'          => $r->invoiceAvailable ?? 'No',
                'invoiceFile'               => $r->invoiceFile ?? '',
                'invoiceStatus'             => $hasInvoice ? ($r->invoiceFile ? 'Verified' : 'Pending') : '',
                'canEditInvoice'            => $hasInvoice && empty($r->invoiceFile),
                'verifyStatus'              => $r->verifyStatus,
                'createdType'               => $r->createdType ?? '',
                'createdByName'             => $r->createdByName ?? '',
                'canModify'                 => $r->verifyStatus === 'Pending',
            ];
        });

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function contraData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
        $moduleType = $request->input('moduleType', 'all');

        // base query: join with category to get categoryName
        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua', 'p.contraAccountId', '=', 'ua.id')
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
                'p.createdType',
                'p.verifyStatus',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.voucherType', 'CONTRA')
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
                'accountName' => $r->accountName,
                'byAccountName' => $r->byAccountName,
                'amount' => $r->amount ?? '',
                'unicode' => $r->unicode ?? '',
                'paymentCollectedByModules' => $r->paymentCollectedByModules ?? '',
                'narration' => $r->narration ?? '',
                'createdType' => $r->createdType ?? '',
                'date' => $r->date ?? '',
                'createdByName' => $r->createdByName ?? '',
                'verifyStatus'  => $r->verifyStatus,
                'canModify'     => $r->verifyStatus === 'Pending',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function journalEntriesData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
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
                'p.paymentType',
                'p.amount',
                'p.unicode',
                'p.paymentCollectedByModules',
                'p.narration',
                'p.createdType',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName")
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.voucherType', 'JOURNAL ENTRIES')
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
        $orderDir = $request->input('order.0.dir', 'asc') === 'asc' ? 'asc' : 'asc';
        $columnsMap = [0=>'p.id', 1=>'ua.accountName', 2=>'p.amount', 3=>'p.date',4=>'p.unicode',5=>'p.paymentCollectedByModules'];
        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $printedUnicode = [];
        $data = $rows->map(function($r) use (&$printedUnicode) {
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            // debit / credit separation
            $debit  = $r->paymentType === 'DEBIT'  ? $r->amount : '-';
            $credit = $r->paymentType === 'CREDIT' ? $r->amount : '-';

             // Check if unicode already printed
            $isFirstOfUnicode = !in_array($r->unicode, $printedUnicode);

            if ($isFirstOfUnicode) {
                $printedUnicode[] = $r->unicode; // mark unicode as printed
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'accountName' => $r->accountName,
                'paymentType' => $r->paymentType,
                'narration' => $r->narration ?? '',
                
                // visible only for first row of same unicode
                'unicode' => $isFirstOfUnicode ? $r->unicode : '',
                'paymentCollectedByModules' => $isFirstOfUnicode ? $r->paymentCollectedByModules : '',
                'createdType' => $isFirstOfUnicode ? $r->createdType : '',
                'createdByName' => $isFirstOfUnicode ? $r->createdByName : '',
                'date' => $isFirstOfUnicode ? $r->date : '',

                // debit / credit
                'debit' => $debit === '-' ? '-' : number_format($debit, 2),
                'credit' => $credit === '-' ? '-' : number_format($credit, 2),
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    private function branchPurchasePaidMap($companyId, ?int $excludeId = null)
    {
        return DB::table('payment')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->whereIn('voucherType', ['CASH PAYMENT', 'BANK PAYMENT'])
            ->whereIn('verifyStatus', ['Pending', 'Verified'])
            ->where('sparepartpurchaseId', '>', 0)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->groupBy('sparepartpurchaseId')
            ->selectRaw('sparepartpurchaseId as refId, SUM(amount) as paid')
            ->pluck('paid', 'refId');
    }

    public function purchaseBillList(Request $request)
    {
        $companyId = Session::get('company_id');
        $excludeId = (int) $request->input('excludePaymentId', 0) ?: null;
        $paid      = $this->branchPurchasePaidMap($companyId, $excludeId);

        $list = Sparepartpurchase::where('companyId', $companyId)
            ->where('branchId', Session::get('branchId'))
            ->where('terms', 'Credit')
            ->where('delete', false)
            ->orderByDesc('id')
            ->get(['id', 'billNo', 'purchaseBillNo', 'groundTotal'])
            ->map(function ($b) use ($paid) {
                $pending = round((float) $b->groundTotal - (float) ($paid[$b->id] ?? 0), 2);
                $ref     = $b->purchaseBillNo ? " ({$b->purchaseBillNo})" : '';
                return ['id' => $b->id, 'pending' => $pending, 'label' => "{$b->billNo}{$ref} | Pending: {$pending}"];
            })
            ->filter(fn ($b) => $b['pending'] > 0)
            ->values();

        return response()->json($list);
    }

    /* ================= SAVE ================= */

    private function voucherRules(Request $request, bool $isBank): array
    {
        $cheque = $isBank && $request->mode === 'CHEQUE' ? 'required|' : 'nullable|';
        $file   = 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240';

        return [
            'accountId'       => 'required|integer',
            'unicode'         => 'required',
            'date'            => 'required|date_format:d-m-Y',
            'amount'          => 'required|numeric|gt:0',
            'mode'            => $isBank ? 'required|in:NEFT,RTGS,IMPS,CHEQUE,UPI' : 'nullable',
            'chequeNo'        => $cheque . 'string|max:50',
            'chequeDate'      => $cheque . 'date_format:d-m-Y',
            'chequeClearDate' => $cheque . 'date_format:d-m-Y',
            'paymentProof'    => $file,
            'invoiceFile'     => $file,
        ];
    }

    private function voucherBaseData(Request $request, bool $isBank): array
    {
        $isCheque  = $isBank && $request->mode === 'CHEQUE';
        $parseDate = fn ($d) => empty($d) ? null : Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d');
        $branchId  = Session::get('branchId');

        return [
            'companyId'       => Session::get('company_id'),
            'companyyearId'   => Session::get('companyyearId'),
            'branchId'        => $branchId,
            'addType'         => Session::get('app_mode'),
            'date'            => $parseDate($request->date),
            'unicode'         => $request->unicode,
            'paymentType'     => $isBank ? 'BANK' : 'CASH',
            'mode'            => $isBank ? $request->mode : 'CASH',
            'chequeNo'        => $isCheque ? $request->chequeNo : null,
            'chequeDate'      => $isCheque ? $parseDate($request->chequeDate) : null,
            'chequeClearDate' => $isCheque ? $parseDate($request->chequeClearDate) : null,
            'amount'          => $request->amount,
            'accountId'       => $request->accountId,
            'narration'       => $request->narration,
            'paymentgroupId'  => $request->paymentgroupId ?: 0,
            'paymentProof'    => $request->hasFile('paymentProof')
                ? ImageUploader::store($request->file('paymentProof'), 'upload/payments', 'proof')
                : null,
            'createdBy'       => $branchId,
            'createdType'     => 'Branch',
        ];
    }

    /**
     * Update ke liye base data: jo fields change nahi hone chahiye wo hata deta hai
     */
    private function voucherUpdateData(Request $request, bool $isBank): array
    {
        $data = $this->voucherBaseData($request, $isBank);

        unset(
            $data['companyId'], $data['companyyearId'], $data['branchId'], $data['addType'],
            $data['unicode'], $data['paymentType'], $data['createdBy'], $data['createdType']
        );

        // nayi file nahi aayi to purana proof rahe
        if (!$request->hasFile('paymentProof')) {
            unset($data['paymentProof']);
        }

        return $data;
    }

    /**
     * Add + Update dono ka common validation aur payment columns
     */
    private function buildPaymentData(Request $request, bool $isBank, ?int $excludeId = null): array
    {
        $companyId  = Session::get('company_id');
        $manage     = $request->managePayment;
        $isPurchase = $manage === 'Spare Part Purchase';

        $request->validate($this->voucherRules($request, $isBank) + [
            'managePayment'       => 'required|in:Manual,Lead,Stock Transfer,Spare Part Purchase',
            'useraccountId'       => $isPurchase ? 'nullable' : 'required|integer',
            'leadId'              => $manage === 'Lead' ? 'required|integer' : 'nullable',
            'stocktransferId'     => $manage === 'Stock Transfer' ? 'required|integer' : 'nullable',
            'sparepartpurchaseId' => $isPurchase ? 'required|integer' : 'nullable',
        ]);

        if ($isPurchase) {
            $bill = Sparepartpurchase::where('id', $request->sparepartpurchaseId)
                ->where('companyId', $companyId)
                ->where('branchId', Session::get('branchId'))
                ->where('terms', 'Credit')
                ->where('delete', false)
                ->first();

            if (!$bill) {
                return ['error' => 'Purchase bill not found.'];
            }

            $paid    = (float) ($this->branchPurchasePaidMap($companyId, $excludeId)[$bill->id] ?? 0);
            $pending = round((float) $bill->groundTotal - $paid, 2);

            if ((float) $request->amount > $pending + 0.005) {
                return ['error' => "Amount cannot be more than pending amount ({$pending})."];
            }
        }

        $suffix = $isBank ? 'BP' : 'CP';
        $module = match ($manage) {
            'Lead'                => 'L' . $suffix,
            'Stock Transfer'      => 'ST' . $suffix,
            'Spare Part Purchase' => 'SP' . $suffix,
            default               => $suffix,
        };

        return ['data' => [
            'paymentCollectedByModules' => $module,
            'managePayment'             => $manage,
            'useraccountId'             => $isPurchase ? 0 : $request->useraccountId,
            'leadId'                    => $manage === 'Lead' ? $request->leadId : 0,
            'stocktransferId'           => $manage === 'Stock Transfer' ? $request->stocktransferId : 0,
            'sparepartpurchaseId'       => $isPurchase ? $request->sparepartpurchaseId : 0,
        ]];
    }

    public function paymentSave(Request $request)
    {
        $request->validate(['paymentVoucher' => 'required|in:CASH,BANK']);

        $isBank = $request->paymentVoucher === 'BANK';

        $built = $this->buildPaymentData($request, $isBank);
        if (isset($built['error'])) {
            return response()->json(['status' => false, 'message' => $built['error']], 422);
        }

        $invoiceAvailable = $request->invoiceAvailable === 'Yes' ? 'Yes' : 'No';

        Payment::create(array_merge($this->voucherBaseData($request, $isBank), $built['data'], [
            'branchType'       => 'Branch',
            'voucherType'      => $isBank ? 'BANK PAYMENT' : 'CASH PAYMENT',
            'invoiceAvailable' => $invoiceAvailable,
            'invoiceFile'      => $invoiceAvailable === 'Yes' && $request->hasFile('invoiceFile')
                ? ImageUploader::store($request->file('invoiceFile'), 'upload/payments', 'invoice')
                : null,
            'verifyStatus'     => 'Pending',
        ]));

        return response()->json(['success' => ($isBank ? 'Bank' : 'Cash') . ' payment added successfully.']);
    }

    public function paymentEditData($encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $p = Payment::where('id', $id)
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->whereIn('voucherType', ['CASH PAYMENT', 'BANK PAYMENT'])
            ->where('delete', false)
            ->first();

        if (!$p) {
            return response()->json(['status' => false, 'message' => 'Record not found'], 404);
        }
        if ($p->verifyStatus !== 'Pending') {
            return response()->json(['status' => false, 'message' => 'Only pending entry can be edited'], 422);
        }

        $fmt = fn ($d) => $d ? Carbon::parse($d)->format('d-m-Y') : '';

        return response()->json([
            'status' => true,
            'data'   => [
                'id'                  => $p->id,
                'voucher'             => $p->voucherType === 'BANK PAYMENT' ? 'BANK' : 'CASH',
                'managePayment'       => $p->managePayment ?: 'Manual',
                'leadId'              => (int) $p->leadId,
                'stocktransferId'     => (int) $p->stocktransferId,
                'sparepartpurchaseId' => (int) $p->sparepartpurchaseId,
                'accountId'           => $p->accountId,
                'useraccountId'       => $p->useraccountId,
                'unicode'             => $p->unicode,
                'date'                => $fmt($p->date),
                'amount'              => $p->amount,
                'mode'                => $p->mode,
                'chequeNo'            => $p->chequeNo,
                'chequeDate'          => $fmt($p->chequeDate),
                'chequeClearDate'     => $fmt($p->chequeClearDate),
                'narration'           => $p->narration,
                'paymentgroupId'      => $p->paymentgroupId,
                'paymentProof'        => $p->paymentProof,
                'invoiceAvailable'    => $p->invoiceAvailable ?: 'No',
                'invoiceFile'         => $p->invoiceFile,
            ],
        ]);
    }

    public function paymentUpdate(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($request, $id, $companyId, $branchId) {

            // lockForUpdate: verify ke saath race na ho
            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->whereIn('voucherType', ['CASH PAYMENT', 'BANK PAYMENT'])
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['status' => false, 'message' => 'Only pending entry can be edited'], 422);
            }

            // Cash/Bank type change nahi hota -> DB wali value use hogi (request ki nahi)
            $isBank = $payment->voucherType === 'BANK PAYMENT';

            $built = $this->buildPaymentData($request, $isBank, (int) $payment->id);
            if (isset($built['error'])) {
                return response()->json(['status' => false, 'message' => $built['error']], 422);
            }

            $data = array_merge($this->voucherUpdateData($request, $isBank), $built['data']);

            // Invoice: nayi file aaye to replace, warna purani rahe
            $invoiceAvailable = $request->invoiceAvailable === 'Yes' ? 'Yes' : 'No';
            $data['invoiceAvailable'] = $invoiceAvailable;
            if ($invoiceAvailable === 'Yes') {
                $data['invoiceFile'] = $request->hasFile('invoiceFile')
                    ? ImageUploader::store($request->file('invoiceFile'), 'upload/payments', 'invoice')
                    : $payment->invoiceFile;
            } else {
                $data['invoiceFile'] = null;
            }

            // unicode, voucherType, paymentType, createdBy etc. same rahenge
            $payment->update($data);

            return response()->json(['success' => ($isBank ? 'Bank' : 'Cash') . ' payment updated successfully.']);
        });
    }

    public function paymentDelete($encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($id, $companyId, $branchId) {

            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->whereIn('voucherType', ['CASH PAYMENT', 'BANK PAYMENT'])
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['status' => false, 'message' => 'Only pending entry can be deleted'], 422);
            }

            // Pending me ledger update hua hi nahi, isliye sirf soft delete
            $this->softDeletePayment($payment->id);

            return response()->json(['success' => 'Payment deleted successfully.']);
        });
    }

    /**
     * Soft delete + kisne aur kab delete kiya wo store karta hai
     */
    private function softDeletePayment(int $paymentId): void
    {
        Payment::where('id', $paymentId)->update([
            'delete'      => true,
            'deletedBy'   => Session::get('branchId'),
            'deletedType' => 'Branch',
            'deleteTime'  => now(),
        ]);
    }

    /**
     * Add + Update dono ka common validation aur receipt columns
     */
    private function buildReceiptData(Request $request, bool $isBank, ?int $excludeId = null): array
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');
        $manage    = $request->managePayment;
        $isSales   = in_array($manage, ['Sales', 'Vehicle Sales', 'Spare Part Sales']);

        $request->validate($this->voucherRules($request, $isBank) + [
            'managePayment' => 'required|in:Manual,Lead,Job Card,Sales,Vehicle Sales,Spare Part Sales',
            'useraccountId' => $isSales ? 'nullable' : 'required|integer',
            'leadId'        => $manage === 'Lead' ? 'required|integer' : 'nullable',
            'jobcardId'     => $manage === 'Job Card' ? 'required|integer' : 'nullable',
        ]);

        $suffix = $isBank ? 'BR' : 'CR';
        $module = match ($manage) {
            'Lead'     => 'L' . $suffix,
            'Job Card' => 'J' . $suffix,
            default    => $suffix,
        };

        $useraccountId = $request->useraccountId;
        $dbManage      = $manage;

        // sales link reset (type change hone par purani link hat jaye)
        $salesCols = ['sparepartsalesId' => 0];

        if ($isSales) {
            $link = $this->resolveSalesLink($request, $companyId, $branchId, $manage, $isBank ? 'bank' : 'cash', $excludeId);
            if (isset($link['error'])) {
                return ['error' => $link['error']];
            }
            $salesCols     = array_merge($salesCols, $link['cols']);
            $useraccountId = $link['useraccountId'];
            $module        = $link['module'];
            $dbManage      = $link['managePayment'];
        }

        // salesCols baad me merge (vehicle sales ka leadId yahi se aata hai)
        return ['data' => array_merge([
            'paymentCollectedByModules' => $module,
            'managePayment'             => $dbManage,
            'useraccountId'             => $useraccountId,
            'leadId'                    => $manage === 'Lead' ? $request->leadId : 0,
            'jobcardId'                 => $manage === 'Job Card' ? $request->jobcardId : 0,
        ], $salesCols)];
    }

    public function receiptSave(Request $request)
    {
        $companyId = Session::get('company_id');

        $request->validate([
            'receiptVoucher' => 'required|in:CASH,BANK',
            'branchType'     => 'required|in:Main Branch,Branch',
        ]);

        $isBank = $request->receiptVoucher === 'BANK';

        $built = $this->buildReceiptData($request, $isBank);
        if (isset($built['error'])) {
            return response()->json(['status' => false, 'message' => $built['error']], 422);
        }

        // Main Branch = Pending (Super Admin verify karega), Branch = turant Verified + ledger update
        $isOwn = $request->branchType === 'Branch';

        $data = array_merge($this->voucherBaseData($request, $isBank), $built['data'], [
            'branchType'   => $request->branchType,
            'voucherType'  => $isBank ? 'BANK RECEIPT' : 'CASH RECEIPT',
            'verifyStatus' => 'Pending',
        ]);

        DB::transaction(function () use ($data, $isOwn, $companyId) {
            Payment::create($data);

        });

        return response()->json(['success' => ($isBank ? 'Bank' : 'Cash') . ' receipt added successfully.']);
    }

    public function receiptEditData($encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $p = Payment::where('id', $id)
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
            ->where('delete', false)
            ->first();

        if (!$p) {
            return response()->json(['status' => false, 'message' => 'Record not found'], 404);
        }
        if ($p->verifyStatus !== 'Pending') {
            return response()->json(['status' => false, 'message' => 'Only pending entry can be edited'], 422);
        }

        $fmt     = fn ($d) => $d ? Carbon::parse($d)->format('d-m-Y') : '';
        $isMerge = $this->getPurchaseBillSerialType($companyId) === 'Common Series';

        // Form ka radio + sales bill pehchano
        $uiMode   = 'Manual';
        $salesKey = null;
        $salesRef = '';

        if ($p->managePayment === 'Job Card') {
            $uiMode = 'Job Card';
        } elseif ((int) $p->sparepartsalesId > 0) {
            $salesKey = 'sparepart';
            $salesRef = 'sparepart:' . $p->sparepartsalesId;
        } elseif ($p->managePayment === 'Lead' && (int) $p->leadId > 0) {
            // Booking aur Vehicle Sales dono 'Lead' save hote hain -> invoice ho to Vehicle Sales
            $hasInvoice = DB::table('booking')
                ->where('leadId', $p->leadId)
                ->where('delete', 0)
                ->whereNotNull('invoiceNo')
                ->where('invoiceNo', '!=', '')
                ->exists();

            if ($hasInvoice) {
                $salesKey = 'vehicle';
                $salesRef = 'vehicle:' . $p->leadId;
            } else {
                $uiMode = 'Lead';
            }
        }

        if ($salesKey) {
            $uiMode = $isMerge
                ? 'Sales'
                : ['vehicle' => 'Vehicle Sales', 'sparepart' => 'Spare Part Sales'][$salesKey];
        }

        return response()->json([
            'status' => true,
            'data'   => [
                'id'              => $p->id,
                'voucher'         => $p->voucherType === 'BANK RECEIPT' ? 'BANK' : 'CASH',
                'managePayment'   => $uiMode,
                'leadId'          => (int) $p->leadId,
                'jobcardId'       => (int) $p->jobcardId,
                'salesRef'        => $salesRef,
                'accountId'       => $p->accountId,
                'useraccountId'   => $p->useraccountId,
                'unicode'         => $p->unicode,
                'date'            => $fmt($p->date),
                'amount'          => $p->amount,
                'mode'            => $p->mode,
                'chequeNo'        => $p->chequeNo,
                'chequeDate'      => $fmt($p->chequeDate),
                'chequeClearDate' => $fmt($p->chequeClearDate),
                'narration'       => $p->narration,
                'paymentgroupId'  => $p->paymentgroupId,
                'paymentProof'    => $p->paymentProof,
            ],
        ]);
    }

    public function receiptUpdate(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($request, $id, $companyId, $branchId) {

            // lockForUpdate: verify ke saath race na ho
            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['status' => false, 'message' => 'Only pending entry can be edited'], 422);
            }

            // Cash/Bank type change nahi hota -> DB wali value use hogi
            $isBank = $payment->voucherType === 'BANK RECEIPT';

            $built = $this->buildReceiptData($request, $isBank, (int) $payment->id);
            if (isset($built['error'])) {
                return response()->json(['status' => false, 'message' => $built['error']], 422);
            }

            // unicode, voucherType, paymentType, branchType, createdBy etc. same rahenge
            $payment->update(array_merge($this->voucherUpdateData($request, $isBank), $built['data']));

            return response()->json(['success' => ($isBank ? 'Bank' : 'Cash') . ' receipt updated successfully.']);
        });
    }

    public function receiptDelete($encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($id, $companyId, $branchId) {

            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['status' => false, 'message' => 'Only pending entry can be deleted'], 422);
            }

            // Pending me ledger update hua hi nahi, isliye sirf soft delete
            $this->softDeletePayment($payment->id);

            return response()->json(['success' => 'Receipt deleted successfully.']);
        });
    }

    public function contraSave(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId      = Session::get('branchId');
        $addType       = Session::get('app_mode');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        $request->validate([
            'paymentCollectedByModules' => 'required|in:CASH DEPOSIT,CASH WITHDRAWAL,BANK TRANSFER',
            'unicode'                   => 'required',
        ]);

        $type = $request->paymentCollectedByModules;

        // Cash Withdrawal hamesha Branch type
        $branchType = $type === 'CASH WITHDRAWAL' ? 'Branch' : $request->branchType;
        if (!in_array($branchType, ['Main Branch', 'Branch'])) {
            return response()->json(['status' => false, 'message' => 'Invalid branch type.'], 422);
        }

        $built = $this->buildContraData($request, $companyId, $type);
        if (isset($built['error'])) {
            return response()->json(['status' => false, 'message' => $built['error']], 422);
        }

        // Main Branch = Pending (Super Admin verify karega), Branch = turant Verified + ledger update
        $isOwn = $branchType === 'Branch';

        DB::transaction(function () use ($built, $request, $type, $branchType, $isOwn, $companyId, $companyyearId, $branchId, $addType) {
            Payment::create(array_merge($built['data'], [
                'companyId'                 => $companyId,
                'companyyearId'             => $companyyearId,
                'branchId'                  => $branchId,
                'branchType'                => $branchType,
                'addType'                   => $addType,
                'unicode'                   => $request->unicode,
                'voucherType'               => 'CONTRA',
                'paymentCollectedByModules' => $type,
                'paymentType'               => $type === 'CASH DEPOSIT' ? 'CASH' : 'BANK',
                'createdBy'                 => $branchId,
                'createdType'               => 'Branch',
                'verifyStatus'              => 'Pending',
            ]));

        });

        return response()->json(['success' => 'Contra added successfully.']);
    }

    /**
     * Add + Update dono ka common validation aur contra columns
     */
    private function buildContraData(Request $request, $companyId, string $type): array
    {
        $request->validate([
            'accountId'       => 'required|integer',
            'contraAccountId' => 'required|integer|different:accountId',
            'date'            => 'required|date_format:d-m-Y',
            'amount'          => 'required|numeric|gt:0',
        ], [
            'contraAccountId.different' => 'Cash/Bank Account and Opp. Account cannot be same',
        ]);

        // Type ke hisab se account ka group: 4 = Cash, 1 = Bank
        [$accGroup, $contraGroup] = match ($type) {
            'CASH DEPOSIT'    => [4, 1],
            'CASH WITHDRAWAL' => [1, 4],
            default           => [1, 1],   // BANK TRANSFER
        };

        $accOk = Useraccount::where('id', $request->accountId)
            ->where('companyId', $companyId)->where('groupId', $accGroup)->where('delete', false)->exists();
        $contraOk = Useraccount::where('id', $request->contraAccountId)
            ->where('companyId', $companyId)->where('groupId', $contraGroup)->where('delete', false)->exists();

        if (!$accOk || !$contraOk) {
            return ['error' => 'Invalid account selected for this contra type.'];
        }

        $parseDate = fn ($d) => empty($d) ? null : Carbon::createFromFormat('d-m-Y', $d)->format('Y-m-d');

        return ['data' => [
            'date'            => $parseDate($request->date),
            'amount'          => $request->amount,
            'accountId'       => $request->accountId,
            'contraAccountId' => $request->contraAccountId,
            'paymentgroupId'  => $request->paymentgroupId ?: 0,
            'narration'       => $request->narration,
        ]];
    }

    public function contraEditData($encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $p = Payment::where('id', $id)
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->where('voucherType', 'CONTRA')
            ->where('delete', false)
            ->first();

        if (!$p) {
            return response()->json(['status' => false, 'message' => 'Record not found'], 404);
        }
        if ($p->verifyStatus !== 'Pending') {
            return response()->json(['status' => false, 'message' => 'Only pending entry can be edited'], 422);
        }

        return response()->json([
            'status' => true,
            'data'   => [
                'id'              => $p->id,
                'type'            => $p->paymentCollectedByModules,
                'accountId'       => $p->accountId,
                'contraAccountId' => $p->contraAccountId,
                'unicode'         => $p->unicode,
                'date'            => $p->date ? Carbon::parse($p->date)->format('d-m-Y') : '',
                'amount'          => $p->amount,
                'narration'       => $p->narration,
                'paymentgroupId'  => $p->paymentgroupId,
            ],
        ]);
    }

    public function contraUpdate(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($request, $id, $companyId, $branchId) {

            // lockForUpdate: verify ke saath race na ho
            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->where('voucherType', 'CONTRA')
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['status' => false, 'message' => 'Only pending entry can be edited'], 422);
            }

            // Type change nahi hota -> DB wali value use hogi (request ki nahi)
            $built = $this->buildContraData($request, $companyId, $payment->paymentCollectedByModules);
            if (isset($built['error'])) {
                return response()->json(['status' => false, 'message' => $built['error']], 422);
            }

            // unicode, type, paymentType, branchType, createdBy etc. same rahenge
            $payment->update($built['data']);

            return response()->json(['success' => 'Contra updated successfully.']);
        });
    }

    public function contraDelete($encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        if (Session::get('companyYearStatus') == 1) {
            return response()->json(['status' => false, 'message' => 'Company year is closed'], 422);
        }

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        return DB::transaction(function () use ($id, $companyId, $branchId) {

            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->where('voucherType', 'CONTRA')
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }
            if ($payment->verifyStatus !== 'Pending') {
                return response()->json(['status' => false, 'message' => 'Only pending entry can be deleted'], 422);
            }

            // Pending me ledger update hua hi nahi, isliye sirf soft delete
            $this->softDeletePayment($payment->id);

            return response()->json(['success' => 'Contra deleted successfully.']);
        });
    }

    public function bookingRefundSave(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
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

        payment::create([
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

            'createdBy' => $branchId,
            'createdType' => 'Branch',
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

    public function bookingBalaceReport()
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        // BASE QUERY for all leads + their payment sum
        $base = DB::table('lead as l')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS receivedAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    GROUP BY leadId
                ) AS p
            "), 'p.leadId', '=', 'l.id')

            ->where('l.companyId', $companyId)
            ->where('l.branchId', $branchId)
            ->where('l.delete', 0)
            ->where('p.receivedAmount', '!=', 0)

            // Pending amount != 0 (calculated properly)
            ->whereRaw('
               (l.totalAmount - IFNULL(p.receivedAmount, 0)) != 0
            ')

            ->select([
                'l.id',
                'l.totalAmount',
                'b.invoiceAmount',
                DB::raw("IFNULL(p.receivedAmount, 0) AS receivedAmount"),

                // Base Amount (invoiceAmount if exists else totalAmount)
                DB::raw("l.totalAmount AS baseAmount"),

                // Pending Calculation
                DB::raw("
                    (l.totalAmount - IFNULL(p.receivedAmount, 0)) AS pendingAmount
                "),
            ])
            ->get();

        // ---------- TOTALS ----------
        $totalAmount = $base->sum('baseAmount');
        $totalPaid = $base->sum('receivedAmount');
        $pendingAmount = $base->sum('pendingAmount');

        // if ($pendingAmount < 0) $pendingAmount = 0;

        return view('branch.booking_balance', [
            'totalAmount'   => $totalAmount,
            'totalPaid'     => $totalPaid,
            'pendingAmount' => $pendingAmount
        ]);
    }

    public function bookingBalacePaymentHistory($encryptedId)
    {
         try {
            $leadId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $leadData = DB::table('lead')
            ->leftJoin('booking', 'booking.leadId', '=', 'lead.id')
            ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'lead.useraccountId')
            ->leftJoin("city", 'city.id', '=', 'useraccount.cityId')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', 'Super Admin');
            })
            ->leftJoin("branch as br", function($join) {
                    $join->on('br.id', '=', 'lead.createdBy')
                        ->whereIn('lead.createdType', ['Branch', 'Main Branch']);
                })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'lead.createdBy')
                    ->whereNotIn('lead.createdType', ['Super Admin', 'Branch', 'Main Branch']);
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
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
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

        return view('branch.booking_payment_history', compact('leadData','paymentHistory'));
    }

    public function paymentRegister()
    {

        return view('branch.payment_register');
    }

    public function paymentRegisterData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('lead as l')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS receivedAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    AND voucherType IN ('CASH RECEIPT','BANK RECEIPT')
                    GROUP BY leadId
                ) AS p
            "), 'p.leadId', '=', 'l.id')

            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.branchId', $branchId)
            ->where('l.delete', 0)
            ->whereRaw('
                IFNULL(p.receivedAmount,0) = COALESCE(b.invoiceAmount, l.totalAmount)
                AND COALESCE(b.invoiceAmount, l.totalAmount) > 0
            ')

            ->select([
                'l.id',
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'ua.accountName',
                'ua.mobileNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.totalAmount',
                'b.invoiceAmount',
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("IFNULL(p.receivedAmount, 0) AS receivedAmount"),

                // Base Amount (invoiceAmount if exists else totalAmount)
                DB::raw("COALESCE(b.invoiceAmount, l.totalAmount) AS baseAmount"),

                // Pending Calculation
                DB::raw("
                    (COALESCE(b.invoiceAmount, l.totalAmount) 
                    - IFNULL(p.receivedAmount, 0)) AS pendingAmount
                "),

                DB::raw("DATEDIFF(CURDATE(), l.date) AS dayCount"),
            ]);

        if ($search !== '') {
            $base->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // Sorting
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'asc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            0 => 'l.id',
            1 => 'quotationNo',
            2 => 'ua.accountName',
            3 => 'ua.mobileNo',
            4 => 'totalAmount',
            5 => 'receivedAmount',
            6 => 'pendingAmount'
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        $data = $rows->map(function($r){

            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'date' => $r->date,
                'quotationNo' => $r->quotationNo,
                'dmsEnquiryNo' => $r->dmsEnquiryNo,
                'dmsEnquiryDate' => $r->dmsEnquiryDate,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'totalAmount' => $r->totalAmount,
                'invoiceAmount' => $r->invoiceAmount,
                'baseAmount' => $r->baseAmount,
                'receivedAmount' => $r->receivedAmount,
                'pendingAmount' => $r->pendingAmount,
                'dayCount' => $r->dayCount,
            ];
        });


        return response()->json([
            'draw' => $draw,
            'recordsFiltered' => $filtered,
            'recordsTotal' => $filtered,
            'data' => $data
        ]);
    }

    public function bookingBalaceData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // -------------------------------------------------------------------
        // STEP 1: LOAD ALL PURCHASE VEHICLES (FIFO)
        // -------------------------------------------------------------------
        $purchaseList = DB::table('purchasedetails')
            ->leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->where('purchasedetails.companyId', $companyId)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.isBooked', 0)
            ->orderBy('purchasedetails.inWardDate', 'asc')
            ->orderBy('purchasedetails.inWardTime', 'asc')
            ->get([
                'purchasedetails.id',
                'vehicleitem.modelsId',
                'vehicleitem.variantId',
                'vehicleitem.colourId',
                'purchasedetails.chassisNo'
            ])
            ->toArray();

        // This array will work like a queue (FIFO)
        $purchaseQueue = $purchaseList;


        // -------------------------------------------------------------------
        // STEP 2: BASE LEAD QUERY
        // -------------------------------------------------------------------
        $base = DB::table('lead as l')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('models as m', 'm.id', '=', 'l.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'l.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'l.colourId')
            ->leftJoin('booking as b', 'b.leadId', '=', 'l.id')
            ->leftJoin(DB::raw("
                (
                    SELECT leadId, SUM(amount) AS receivedAmount
                    FROM payment
                    WHERE amount IS NOT NULL AND amount <> 0
                    AND voucherType IN ('CASH RECEIPT','BANK RECEIPT')
                    GROUP BY leadId
                ) AS p
            "), 'p.leadId', '=', 'l.id')

            ->where('l.companyId', $companyId)
            ->where('l.branchId', $branchId)
            ->where('l.delete', 0)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('p.receivedAmount', '!=', 0)

            // Pending amount != 0 (calculated properly)
            ->whereRaw('
                (l.totalAmount - IFNULL(p.receivedAmount, 0)) != 0
            ')

            ->select([
                'l.id',
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                'l.quotationNo',
                'l.dmsEnquiryNo',
                'ua.accountName',
                'ua.mobileNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'l.totalAmount',
                'b.invoiceAmount',
                DB::raw("DATE_FORMAT(l.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(l.dmsEnquiryDate, '%d-%m-%Y') as dmsEnquiryDate"),
                DB::raw("IFNULL(p.receivedAmount, 0) AS receivedAmount"),

                // ✅ Base Amount (totalAmount)
                DB::raw("l.totalAmount AS baseAmount"),

                // ✅ Pending Calculation
                DB::raw("
                    (l.totalAmount - IFNULL(p.receivedAmount, 0)) AS pendingAmount
                "),
                DB::raw("DATEDIFF(CURDATE(), l.date) AS dayCount"),
            ]);

        if ($search !== '') {
            $base->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // Sorting
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'asc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            0 => 'l.id',
            1 => 'quotationNo',
            2 => 'ua.accountName',
            3 => 'ua.mobileNo',
            4 => 'totalAmount',
            5 => 'receivedAmount',
            6 => 'pendingAmount'
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();


        // -------------------------------------------------------------------
        // STEP 3: MAP LEADS → FIFO VEHICLE SUGGESTION
        // -------------------------------------------------------------------
        $data = $rows->map(function($r) use (&$purchaseQueue) {

            $suggestChassisNo = '';

            // Loop purchase queue to find first match
            foreach ($purchaseQueue as $index => $p) {
                if (
                    $p->modelsId == $r->modelsId &&
                    $p->variantId == $r->variantId &&
                    $p->colourId == $r->colourId
                ) {
                    // MATCH FOUND → SUGGEST
                    $suggestChassisNo = $p->chassisNo;

                    // Remove used vehicle from queue (FIFO)
                    unset($purchaseQueue[$index]);

                    // Re-index queue
                    $purchaseQueue = array_values($purchaseQueue);

                    break;
                }
            }

            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'date' => $r->date,
                'quotationNo' => $r->quotationNo,
                'dmsEnquiryNo' => $r->dmsEnquiryNo,
                'dmsEnquiryDate' => $r->dmsEnquiryDate,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo,
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'totalAmount' => $r->totalAmount,
                'invoiceAmount' => $r->invoiceAmount,
                'baseAmount' => $r->baseAmount,
                'receivedAmount' => $r->receivedAmount,
                'pendingAmount' => $r->pendingAmount,
                'dayCount' => $r->dayCount,

                // FINAL FIFO SUGGESTION
                'suggestChassisNo' => $suggestChassisNo,
            ];
        });


        return response()->json([
            'draw' => $draw,
            'recordsFiltered' => $filtered,
            'recordsTotal' => $filtered,
            'data' => $data
        ]);
    }

    public function cashBook(){

        return view('branch.cash_book'); // keep your blade name
    }

    public function cashBookData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $branchId      = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $fromDate       = $request->input('fromDate');   // Y-m-d
        $toDate         = $request->input('toDate');     // Y-m-d
        $voucherType    = $request->input('voucherType'); // ALL / CASH RECEIPT / CASH PAYMENT

        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua',  'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId',     '=', 'ua2.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'p.createdBy')
                    ->where('p.createdType', '=', 'Super Admin');
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'p.createdBy')
                    ->where('p.createdType', '!=', 'Super Admin');
            })
            ->where('p.companyId',     $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId',      $branchId)
            ->whereIn('p.voucherType', ['CASH RECEIPT', 'CASH PAYMENT'])
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', false);

        // ── Filters ──────────────────────────────────────────
        if ($fromDate && $toDate) {
            $base->whereBetween('p.date', [$fromDate, $toDate]);
        }
        if ($voucherType && $voucherType !== 'ALL') {
            $base->where('p.voucherType', $voucherType);
        }

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('ua.accountName',  'like', "%{$search}%")
                ->orWhere('ua2.accountName','like', "%{$search}%")
                ->orWhere('p.unicode',      'like', "%{$search}%")
                ->orWhere('p.paymentCollectedByModules', 'like', "%{$search}%")
                ->orWhere('p.narration',    'like', "%{$search}%")
                ->orWhere('p.amount',       'like', "%{$search}%");
            });
        }

        // ── Summary (before pagination) ──────────────────────
        $summaryRows = (clone $base)
            ->select('p.voucherType', DB::raw('SUM(p.amount) as total'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('p.voucherType')
            ->get();

        $totalReceipts     = 0; $receiptCount  = 0;
        $totalPayments     = 0; $paymentCount  = 0;
        foreach ($summaryRows as $s) {
            if ($s->voucherType === 'CASH RECEIPT') { $totalReceipts = $s->total; $receiptCount = $s->cnt; }
            if ($s->voucherType === 'CASH PAYMENT') { $totalPayments = $s->total; $paymentCount = $s->cnt; }
        }
        $closingBalance  = $totalReceipts - $totalPayments;
        $totalCount      = $receiptCount + $paymentCount;

        $filtered = (int) $base->count();
        $total    = $filtered;

        // ── Order ────────────────────────────────────────────
        $orderIndex  = (int) $request->input('order.0.column', 0);
        $orderDir    = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap  = [1=>'p.date', 2=>'p.unicode', 3=>'p.voucherType', 4=>'ua2.accountName', 5=>'ua.accountName', 6=>'p.amount', 7=>'p.amount'];
        $orderBy     = $columnsMap[$orderIndex] ?? 'p.date';

        $rows = $base
            ->select([
                'p.id', 'p.unicode', 'p.amount', 'p.voucherType',
                'p.paymentCollectedByModules', 'p.narration',
                'p.createdType', 'p.date',
                'ua.accountName  as partyName',
                'ua2.accountName as accountName',
                DB::raw('COALESCE(com.companyName, emp.name) as createdByName'),
            ])
            ->orderBy($orderBy, $orderDir)
            ->offset($start)->limit($length)
            ->get();

        $data = $rows->map(function ($r) {
            $debit  = ($r->voucherType === 'CASH RECEIPT') ? number_format($r->amount, 2) : '-';
            $credit = ($r->voucherType === 'CASH PAYMENT') ? number_format($r->amount, 2) : '-';

            $typeBadge = match($r->paymentCollectedByModules) {
                'SCR'  => '<span class="badge-type badge-scr">SCR</span>',
                'SCP'  => '<span class="badge-type badge-scp">SCP</span>',
                'SRCP' => '<span class="badge-type badge-srcp">SRCP</span>',
                'PCP'  => '<span class="badge-type badge-pcp">PCP</span>',
                default=> '<span class="badge-type badge-default">'.$r->paymentCollectedByModules.'</span>',
            };

            return [
                'id'          => $r->id,
                'date'        => $r->date ? date('Y-m-d', strtotime($r->date)) : '',
                'unicode'     => $r->unicode ?? '-',
                'typeBadge'   => $typeBadge,
                'accountName' => $r->accountName ?? '-',
                'partyName'   => $r->partyName   ?? '-',
                'debit'       => $debit,
                'credit'      => $credit,
                'narration'   => $r->narration   ?? '',
                'createdType' => $r->createdType ?? '',
                'createdByName'=> $r->createdByName ?? '',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
            'totalReceipts'   => $totalReceipts,
            'totalPayments'   => $totalPayments,
            'closingBalance'  => $closingBalance,
            'totalCount'      => $totalCount,
        ]);
    }

    public function bankBook()
    {
        $companyId = Session::get('company_id');
    
        $useraccountBankList = Useraccount::where('groupId', '1')
            ->where('companyId', $companyId)
            ->orderBy('accountName')
            ->where('delete', false)
            ->get(['id', 'accountName', 'openingBalance', 'drORCr', 'currentBalance', 'currentDrOrCr']);
    
        return view('branch.bank_book', compact('useraccountBankList'));
    }

    public function bankBookData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $branchId      = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
    
        $draw      = (int) $request->input('draw', 1);
        $start     = max(0, (int) $request->input('start', 0));
        $length    = max(1, (int) $request->input('length', 15));
        $search    = trim($request->input('search.value', ''));
    
        $accountId   = $request->input('accountId');       // numeric id OR "ALL"
        $voucherType = $request->input('voucherType');     // ALL / BANK RECEIPT / BANK PAYMENT
        $fromDate    = $request->input('fromDate');        // Y-m-d
        $toDate      = $request->input('toDate');          // Y-m-d
    
        // ── Base Query ────────────────────────────────────────
        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua',  'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId',     '=', 'ua2.id')
            ->leftJoin("company as com", function ($join) {
                $join->on('com.id', '=', 'p.createdBy')
                    ->where('p.createdType', '=', 'Super Admin');
            })
            ->leftJoin("employee as emp", function ($join) {
                $join->on('emp.id', '=', 'p.createdBy')
                    ->where('p.createdType', '!=', 'Super Admin');
            })
            ->where('p.companyId',     $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId',      $branchId)
            ->whereIn('p.voucherType', ['BANK RECEIPT', 'BANK PAYMENT'])
            ->whereIn('p.verifyStatus', ['Pending', 'Verified'])
            ->where('p.delete', false);
    
        // ── Filters ───────────────────────────────────────────
        // Bank account: ALL → no filter, otherwise filter by accountId
        if ($accountId && $accountId !== 'ALL') {
            $base->where('p.accountId', $accountId);
        }
    
        if ($fromDate && $toDate) {
            $base->whereBetween('p.date', [$fromDate, $toDate]);
        }
    
        if ($voucherType && $voucherType !== 'ALL') {
            $base->where('p.voucherType', $voucherType);
        }
    
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('ua.accountName',  'like', "%{$search}%")
                ->orWhere('ua2.accountName','like', "%{$search}%")
                ->orWhere('p.unicode',      'like', "%{$search}%")
                ->orWhere('p.paymentCollectedByModules', 'like', "%{$search}%")
                ->orWhere('p.narration',    'like', "%{$search}%")
                ->orWhere('p.amount',       'like', "%{$search}%");
            });
        }
    
        // ── Summary (before pagination) ───────────────────────
        $summaryRows = (clone $base)
            ->select('p.voucherType', DB::raw('SUM(p.amount) as total'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('p.voucherType')
            ->get();
    
        $totalReceipts = 0; $receiptCount = 0;
        $totalPayments = 0; $paymentCount = 0;
    
        foreach ($summaryRows as $s) {
            if ($s->voucherType === 'BANK RECEIPT') { $totalReceipts = $s->total; $receiptCount = $s->cnt; }
            if ($s->voucherType === 'BANK PAYMENT') { $totalPayments = $s->total; $paymentCount = $s->cnt; }
        }
    
        $closingBalance = $totalReceipts - $totalPayments;
        $totalCount     = $receiptCount + $paymentCount;
        $filtered       = (int) $base->count();
    
        // ── Ordering ──────────────────────────────────────────
        $orderIndex = (int) $request->input('order.0.column', 1);
        $orderDir   = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            1 => 'p.date',
            2 => 'p.unicode',
            3 => 'p.voucherType',
            4 => 'ua2.accountName',
            5 => 'ua.accountName',
            6 => 'p.amount',
            7 => 'p.amount',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'p.date';
    
        // ── Fetch rows ────────────────────────────────────────
        $rows = $base
            ->select([
                'p.id', 'p.unicode', 'p.amount', 'p.voucherType',
                'p.paymentCollectedByModules', 'p.narration',
                'p.createdType', 'p.mode', 'p.chequeNo',
                'ua.accountName  as partyName',
                'ua2.accountName as byAccountName',
                DB::raw('COALESCE(com.companyName, emp.name) as createdByName'),
                DB::raw("DATE_FORMAT(p.date,            '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.chequeDate,      '%d-%m-%Y') as chequeDate"),
                DB::raw("DATE_FORMAT(p.chequeClearDate, '%d-%m-%Y') as chequeClearDate"),
            ])
            ->orderBy($orderBy, $orderDir)
            ->offset($start)->limit($length)
            ->get();
    
        // ── Map rows ──────────────────────────────────────────
        $data = $rows->map(function ($r) {
            $debit  = ($r->voucherType === 'BANK RECEIPT') ? number_format($r->amount, 2) : '-';
            $credit = ($r->voucherType === 'BANK PAYMENT') ? number_format($r->amount, 2) : '-';
    
            $typeBadge = match ($r->paymentCollectedByModules) {
                'SCR'  => '<span class="badge-type badge-scr">SCR</span>',
                'SCP'  => '<span class="badge-type badge-scp">SCP</span>',
                'SRCP' => '<span class="badge-type badge-srcp">SRCP</span>',
                'PCP'  => '<span class="badge-type badge-pcp">PCP</span>',
                default=> '<span class="badge-type badge-default">' . $r->paymentCollectedByModules . '</span>',
            };
    
            return [
                'id'                       => $r->id,
                'date'                     => $r->date ?? '-',
                'unicode'                  => $r->unicode ?? '-',
                'typeBadge'                => $typeBadge,
                'byAccountName'            => $r->byAccountName ?? '-',
                'accountName'              => $r->partyName     ?? '-',
                'debit'                    => $debit,
                'credit'                   => $credit,
                'mode'                     => $r->mode          ?? '-',
                'chequeNo'                 => $r->chequeNo      ?? '-',
                'chequeDate'               => $r->chequeDate    ?? '-',
                'chequeClearDate'          => $r->chequeClearDate ?? '-',
                'narration'                => $r->narration     ?? '',
                'createdType'              => $r->createdType   ?? '',
                'createdByName'            => $r->createdByName ?? '',
            ];
        });
    
        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $filtered,
            'recordsFiltered' => $filtered,
            'data'            => $data,
            'totalReceipts'   => $totalReceipts,
            'totalPayments'   => $totalPayments,
            'closingBalance'  => $closingBalance,
            'totalCount'      => $totalCount,
        ]);
    }

    public function journalEntries(){
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $useraccountList = Useraccount::where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->whereNotIn('groupId', [1, 4])
            ->orderBy('accountName')
            ->where('delete', false)
            ->get(['id', 'accountName', 'mobileNo', 'openingBalance', 'drORCr', 'currentBalance', 'currentDrOrCr']);

        $paymentGroupList = Paymentgroup::where('type', 'Journal Entries')
            ->where('companyId', $companyId)
            ->orderBy('groupName')
            ->where('delete', false)
            ->get(['id', 'groupName']);

        return view('branch.journal_entries', compact('useraccountList','paymentGroupList')); // keep your blade name
    }

    public function journalEntriesSave(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        $addType = Session::get('app_mode');

        $voucherType = 'JOURNAL ENTRIES';
        $paymentCollectedByModules = 'JNRL';

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        // Parse rows
        $rows = json_decode($request->rows, true);

        foreach ($rows as $r) {

            $amount = 0;
            $paymentType = '';
                
            // Detect Debit or Credit
            if (!empty($r['debit']) && $r['debit'] > 0) {
                $amount = $r['debit'];
                $paymentType = 'DEBIT';

            } elseif (!empty($r['credit']) && $r['credit'] > 0) {
                $amount = $r['credit'];
                $paymentType = 'CREDIT';

            }

            payment::create([
                'companyId' => $companyId,
                'companyyearId' => $companyyearId,
                'branchId' => $branchId,
                'addType' => $addType,
                'date' => $parseDate($request->date),
                'useraccountId' => $r['useraccountId'],
                'unicode' => $request->unicode,
                'voucherType' => $voucherType,
                'paymentCollectedByModules' => $paymentCollectedByModules,
                'paymentType' => $paymentType,
                'amount' => $amount,
                'narration' => $r['narration'],
                'refranceNo' => $request->refranceNo,
                'paymentgroupId' => $request->paymentgroupId ?: 0,
    
                'createdBy' => $branchId,
                'createdType' => 'Branch',
                'verifyStatus' => 'Pending',
            ]);
        }

        return response()->json(['success' => 'Journal Entries added successfully.']);
    }

    public function preview($id)
    {
        try {
            $voucherId = (int) Crypt::decryptString($id);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        // Get voucher data (example table)
        $voucher = DB::table('payment')
            ->leftJoin('useraccount', 'useraccount.id', '=', 'payment.useraccountId')
            ->where('payment.id', $voucherId)
            ->select([
                'payment.*',
                'useraccount.accountName',
                'useraccount.mobileNo',
                'useraccount.address1',
                'useraccount.address2',
                'useraccount.pincode',
            ])
            ->first();

        if (!$voucher) {
            abort(404);
        }

        $userCompany = UserCompany::leftJoin("state", 'state.id', '=', 'usercompany.stateId')
            ->leftJoin("city", 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();

            $branch = Branch::leftJoin("state", 'state.id', '=', 'branch.stateId')
            ->leftJoin("city", 'city.id', '=', 'branch.cityId')
            ->where('branch.companyId', $companyId)
            ->where('branch.id', $voucher->branchId)
            ->select(
                'branch.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();

        $amountInWords = $this->numberToWordsIndian($voucher->amount);

        return view('pages.voucher_preview', [
            'voucher' => $voucher,
            'userCompany' => $userCompany,
            'branch' => $branch,
            'amountInWords' => $amountInWords,
            'voucherType'    => $voucher->voucherType,
        ]);
    }

    public function cashBankPaymentEdit($encryptedId)
    {
        $companyId = Session::get('company_id');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $p = DB::table('payment as p')
            ->leftJoin('useraccount as ua',  'p.useraccountId', '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId', '=', 'ua2.id')
            ->leftJoin('booking as b', 'b.leadId', '=', 'p.leadId')
            ->leftJoin('paymentgroup as pg', 'p.paymentgroupId', '=', 'pg.id')
            ->where('p.id', $id)
            ->where('p.companyId', $companyId)
            ->where('p.delete', false)
            ->select([
                'p.managePayment',
                'p.unicode',
                'p.amount',
                'p.narration',
                'p.paymentProof',
                'p.invoiceAvailable',
                'p.invoiceFile',
                'p.mode',
                'p.chequeNo',
                'ua.accountName as oppAccountName',
                'ua2.accountName as cashAccountName',
                'b.bookingNo',
                'pg.groupName',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.chequeDate, '%d-%m-%Y') as chequeDate"),
                DB::raw("DATE_FORMAT(p.chequeClearDate, '%d-%m-%Y') as chequeClearDate"),
            ])
            ->first();

        if (!$p) {
            return response()->json(['status' => false, 'message' => 'Record not found'], 404);
        }

        // Sirf pending invoice wali entry edit ho sakti hai
        if ($p->invoiceAvailable !== 'Yes' || !empty($p->invoiceFile)) {
            return response()->json(['status' => false, 'message' => 'Invoice edit not allowed'], 422);
        }

        return response()->json(['status' => true, 'data' => $p]);
    }

    public function cashBankPaymentInvoiceUpload(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $request->validate([
            'invoiceFile' => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ], [
            'invoiceFile.required' => 'Please upload invoice',
            'invoiceFile.mimes'    => 'Only image (jpg, png, gif, webp) or PDF files are allowed',
            'invoiceFile.max'      => 'File size must not exceed 10MB',
        ]);

        $payment = Payment::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$payment) {
            return response()->json(['status' => false, 'message' => 'Record not found'], 404);
        }

        if ($payment->invoiceAvailable !== 'Yes' || !empty($payment->invoiceFile)) {
            return response()->json(['status' => false, 'message' => 'Invoice already uploaded or not required'], 422);
        }

        $payment->invoiceFile = ImageUploader::store($request->file('invoiceFile'), 'upload/payments', 'invoice');
        $payment->save();

        return response()->json(['success' => 'Invoice uploaded successfully.']);
    }

    private function salesSources(): array
    {
        return [
            'vehicle'   => ['manage' => 'Vehicle Sales',    'payCol' => 'leadId',           'dbManage' => 'Lead',             'cr' => 'LCR', 'br' => 'LBR'],
            'sparepart' => ['manage' => 'Spare Part Sales', 'payCol' => 'sparepartsalesId', 'dbManage' => 'SPARE PART SALES', 'cr' => 'SCR', 'br' => 'SBR'],
        ];
    }

    // [billId => receivedAmount] (Cash/Bank Receipt, rejected chhod ke)
    private function salesPaidMap($companyId, $payCol, ?int $excludeId = null)
    {
        return DB::table('payment')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->whereIn('voucherType', ['CASH RECEIPT', 'BANK RECEIPT'])
            ->whereIn('verifyStatus', ['Pending', 'Verified'])
            ->where($payCol, '>', 0)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->groupBy($payCol)
            ->selectRaw("{$payCol} as refId, SUM(amount) as paid")
            ->pluck('paid', 'refId');
    }

    private function salesBillQuery($companyId, $branchId, $key)
    {
        if ($key === 'vehicle') {
            return DB::table('booking as b')
                ->join('lead as l', 'l.id', '=', 'b.leadId')
                ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
                ->where('b.companyId', $companyId)
                ->where('b.branchId', $branchId)             // sirf is branch ki booking
                ->where('b.delete', 0)
                ->where('l.delete', 0)
                ->whereNotNull('b.invoiceNo')
                ->where('b.invoiceNo', '!=', '')             // sirf invoice generate wale
                ->select('l.id as id', 'b.invoiceNo as billNo', 'b.invoiceAmount as total', 'l.useraccountId', 'ua.accountName');
        }

        // sparepart
        return DB::table('sparepartsales as s')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 's.useraccountId')
            ->where('s.companyId', $companyId)
            ->where('s.branchId', $branchId)                 // sirf is branch ki sales
            ->where('s.delete', 0)
            ->where('s.terms', 'Credit')
            ->select('s.id', 's.invoiceNo as billNo', 's.groundTotal as total', 's.useraccountId', 'ua.accountName');
    }

    public function salesBillList(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $sources = $this->salesSources();
        $isMerge = $this->getPurchaseBillSerialType($companyId) === 'Common Series';
        $type    = $request->input('type');

        if ($isMerge) {
            $keys = array_keys($sources);
        } else {
            if (!isset($sources[$type])) return response()->json([]);
            $keys = [$type];
        }

        $typeLabel = ['vehicle' => 'Vehicle', 'sparepart' => 'Spare Part'];
        $list = [];

        $excludeId = (int) $request->input('excludePaymentId', 0) ?: null;   // NEW

        foreach ($keys as $key) {
            $paid  = $this->salesPaidMap($companyId, $sources[$key]['payCol'], $excludeId);   // CHANGED
            $bills = $this->salesBillQuery($companyId, $branchId, $key)->orderBy('id', 'desc')->get();

            foreach ($bills as $b) {
                $pending = round((float) $b->total - (float) ($paid[$b->id] ?? 0), 2);
                if ($pending <= 0) continue;

                $label = $b->billNo . ' - ' . $b->accountName . ' | Pending: ' . $pending;
                if ($isMerge) $label = $typeLabel[$key] . ' | ' . $label;

                $list[] = [
                    'value'         => $key . ':' . $b->id,
                    'label'         => $label,
                    'useraccountId' => $b->useraccountId,
                    'pending'       => $pending,
                ];
            }
        }

        return response()->json($list);
    }

    private function resolveSalesLink(Request $request, $companyId, $branchId, $managePayment, $mode, ?int $excludeId = null): array
    {
        $sources = $this->salesSources();
        $isMerge = $this->getPurchaseBillSerialType($companyId) === 'Common Series';

        if ($isMerge && $managePayment !== 'Sales')  return ['error' => 'Invalid payment type.'];
        if (!$isMerge && $managePayment === 'Sales') return ['error' => 'Invalid payment type.'];

        $ref = explode(':', (string) $request->salesRef);
        if (count($ref) !== 2 || !isset($sources[$ref[0]]) || !(int) $ref[1]) {
            return ['error' => 'Please select sales bill.'];
        }

        [$key, $billId] = [$ref[0], (int) $ref[1]];
        $cfg = $sources[$key];

        if (!$isMerge && $cfg['manage'] !== $managePayment) {
            return ['error' => 'Selected bill does not match payment type.'];
        }

        $bill = $this->salesBillQuery($companyId, $branchId, $key)
            ->where($key === 'vehicle' ? 'l.id' : 's.id', $billId)
            ->first();
        if (!$bill) return ['error' => 'Sales bill not found.'];

        $paid    = (float) ($this->salesPaidMap($companyId, $cfg['payCol'], $excludeId)[$billId] ?? 0);
        $pending = round((float) $bill->total - $paid, 2);

        if ((float) $request->amount > $pending + 0.005) {
            return ['error' => "Amount cannot be more than pending amount ({$pending})."];
        }

        return [
            'cols'          => [$cfg['payCol'] => $billId],
            'useraccountId' => $bill->useraccountId,
            'managePayment' => $cfg['dbManage'],             // vehicle ke liye 'Lead' hi rahega
            'module'        => $mode === 'cash' ? $cfg['cr'] : $cfg['br'],
        ];
    }

    public function paymentPendingView()
    {
        return view('branch.payment_pending');
    }

    public function paymentPendingData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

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
                'p.paymentCollectedByModules',
                'p.narration',
                'p.paymentProof',
                'p.createdType',
                'ua.accountName',
                'ua2.accountName as byAccountName',
                'ua3.accountName as contraAccountName',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y %h:%i %p') as created"),
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->where('p.branchType', 'Branch')
            ->where('p.verifyStatus', 'Pending')   // sirf pending yaha
            ->where('p.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('p.unicode', 'like', "%{$search}%")
                ->orWhere('p.voucherType', 'like', "%{$search}%")
                ->orWhere('p.amount', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $rows = $base->orderBy('p.id', 'desc')->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }
            return [
                'id'             => $r->id,
                'encrypted_id'   => $enc,
                'date'           => $r->date,
                'voucherType'    => $r->voucherType,
                'unicode'        => $r->unicode ?? '',
                'accountName'    => $r->accountName ?? $r->contraAccountName ?? '',
                'byAccountName'  => $r->byAccountName ?? '',
                'amount'         => $r->amount,
                'narration'      => $r->narration ?? '',
                'paymentProof' => $r->paymentProof ?? '',
                'branchName'    => $r->branchName ?? '',
                'createdType'    => $r->createdType ?? '',
                'createdByName'  => $r->createdByName ?? '',
                'created'  => $r->created ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function paymentApprovalView()
    {
        return view('branch.payment_approval');
    }

    public function paymentApprovalData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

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
            // approved by
            ->leftJoin("company as acom", function ($join) {
                $join->on('acom.id', '=', 'p.verifyCreatedBy')
                    ->where('p.verifyCreatedType', 'Super Admin');
            })
            ->leftJoin("branch as abr", function ($join) {
                $join->on('abr.id', '=', 'p.verifyCreatedBy')
                    ->whereIn('p.verifyCreatedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as aemp", function ($join) {
                $join->on('aemp.id', '=', 'p.verifyCreatedBy')
                    ->whereNotIn('p.verifyCreatedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'p.id',
                'p.voucherType',
                'p.amount',
                'p.unicode',
                'p.paymentCollectedByModules',
                'p.narration',
                'p.paymentProof',
                'p.createdType',
                'p.verifyCreatedType',
                'ua.accountName',
                'ua2.accountName as byAccountName',
                'ua3.accountName as contraAccountName',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("COALESCE(acom.companyName, abr.branchName, aemp.name) as verifyCreatedByName"),
                DB::raw("DATE_FORMAT(p.verifyTime, '%d-%m-%Y %h:%i %p') as verifyTime"),
            ])
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->where('p.branchType', 'Branch')
            ->where('p.verifyStatus', 'Verified')   // sirf Verified yaha
            ->whereIn('p.voucherType', ['CASH RECEIPT', 'BANK RECEIPT', 'CASH PAYMENT', 'BANK PAYMENT', 'CONTRA', 'JOURNAL ENTRIES'])
            ->where('p.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('p.unicode', 'like', "%{$search}%")
                ->orWhere('p.voucherType', 'like', "%{$search}%")
                ->orWhere('p.amount', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $rows = $base->orderBy('p.id', 'desc')->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }
            return [
                'id'             => $r->id,
                'encrypted_id'   => $enc,
                'date'           => $r->date,
                'voucherType'    => $r->voucherType,
                'unicode'        => $r->unicode ?? '',
                'accountName'    => $r->accountName ?? $r->contraAccountName ?? '',
                'byAccountName'  => $r->byAccountName ?? '',
                'amount'         => $r->amount,
                'narration'      => $r->narration ?? '',
                'paymentProof' => $r->paymentProof ?? '',
                'branchName'    => $r->branchName ?? '',
                'createdType'    => $r->createdType ?? '',
                'createdByName'  => $r->createdByName ?? '',
                'verifyCreatedType'   => $r->verifyCreatedType ?? '',
                'verifyCreatedByName' => $r->verifyCreatedByName ?? '',
                'verifyTime'          => $r->verifyTime ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function paymentVerify(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $validator = Validator::make($request->all(), [
            'date'   => 'required|date_format:d-m-Y',
            'amount' => 'required|numeric|gt:0',
        ], [
            'date.required'     => 'Date is required.',
            'date.date_format'  => 'Date format must be DD-MM-YYYY.',
            'amount.required'   => 'Amount is required.',
            'amount.numeric'    => 'Amount must be a number.',
            'amount.gt'         => 'Amount must be greater than 0.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        return DB::transaction(function () use ($request, $id, $companyId, $branchId) {

            // lockForUpdate: double click / 2 users same time verify na kar saken
            $payment = Payment::where('id', $id)
                ->where('companyId', $companyId)
                ->where('delete', false)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['status' => false, 'message' => 'Record not found'], 404);
            }

            if ($payment->verifyStatus === 'Verified') {
                return response()->json(['status' => false, 'message' => 'Already verified'], 422);
            }

            if ($payment->verifyStatus === 'Rejected') {
                return response()->json(['status' => false, 'message' => 'Rejected entry cannot be verified'], 422);
            }

            $isJournal = $payment->voucherType === 'JOURNAL ENTRIES';
            $newDate   = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

            // Journal me amount change allowed nahi (debit/credit balance bigad jayega)
            $amount = $isJournal ? floatval($payment->amount) : floatval($request->amount);

            // ── Date / Amount update (balance update se PEHLE) ──
            $payment->date = $newDate;
            if (!$isJournal) {
                $payment->amount = $amount;
            }
            $payment->save();

            // Journal voucher ki saari rows ki date same rakho
            if ($isJournal) {
                Payment::where('companyId', $companyId)
                    ->where('companyyearId', $payment->companyyearId)
                    ->where('voucherType', 'JOURNAL ENTRIES')
                    ->where('unicode', $payment->unicode)
                    ->where('delete', false)
                    ->update(['date' => $newDate]);
            }

            // ── Ledger / balance update (NEW amount se) ──
            switch ($payment->voucherType) {

                case 'CASH RECEIPT':
                case 'BANK RECEIPT':
                    $mainAccount = Useraccount::where('id', $payment->accountId)->where('companyId', $companyId)->first();
                    $oppAccount  = Useraccount::where('id', $payment->useraccountId)->where('companyId', $companyId)->first();
                    if ($mainAccount) $mainAccount->updateBalance($amount, 'DR');
                    if ($oppAccount)  $oppAccount->updateBalance($amount, 'CR');
                    break;

                case 'CASH PAYMENT':
                case 'BANK PAYMENT':
                    $mainAccount = Useraccount::where('id', $payment->accountId)->where('companyId', $companyId)->first();
                    $oppAccount  = Useraccount::where('id', $payment->useraccountId)->where('companyId', $companyId)->first();
                    if ($mainAccount) $mainAccount->updateBalance($amount, 'CR');
                    if ($oppAccount)  $oppAccount->updateBalance($amount, 'DR');
                    break;

                case 'CONTRA':
                    $mainAccount   = Useraccount::where('id', $payment->accountId)->where('companyId', $companyId)->first();
                    $contraAccount = Useraccount::where('id', $payment->contraAccountId)->where('companyId', $companyId)->first();
                    if ($mainAccount)   $mainAccount->updateBalance($amount, 'CR');
                    if ($contraAccount) $contraAccount->updateBalance($amount, 'DR');
                    break;

                case 'JOURNAL ENTRIES':
                    $userAccount = Useraccount::where('id', $payment->useraccountId)->where('companyId', $companyId)->first();
                    if ($userAccount) {
                        $userAccount->updateBalance($amount, $payment->paymentType === 'DEBIT' ? 'DR' : 'CR');
                    }
                    break;
            }

            $payment->verifyStatus = 'Verified';
            $payment->verifyCreatedBy = $branchId;
            $payment->verifyCreatedType = 'Branch';
            $payment->verifyTime = now();
            $payment->save();

            return response()->json(['status' => true, 'message' => 'Entry verified & ledger updated successfully.']);
        });
    }

    public function paymentReject(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');

        try {
            $id = Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid id'], 404);
        }

        $validator = Validator::make($request->all(), [
            'rejectReason' => 'required|string|min:3|max:1000',
        ], [
            'rejectReason.required' => 'Reject reason is required.',
            'rejectReason.min'      => 'Reject reason must be at least 3 characters.',
            'rejectReason.max'      => 'Reject reason must not exceed 1000 characters.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first('rejectReason'),
            ], 422);
        }

        $payment = Payment::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$payment) {
            return response()->json(['status' => false, 'message' => 'Record not found'], 404);
        }

        if ($payment->verifyStatus === 'Verified') {
            return response()->json(['status' => false, 'message' => 'Verified entry cannot be rejected'], 422);
        }

        if ($payment->verifyStatus === 'Rejected') {
            return response()->json(['status' => false, 'message' => 'Already rejected'], 422);
        }

        // Reject me ledger/balance update NAHI hota
        $payment->verifyStatus   = 'Rejected';
        $payment->rejectReason   = trim($request->rejectReason);
        $payment->rejectedAt     = Carbon::now();
        $payment->save();

        return response()->json(['status' => true, 'message' => 'Entry rejected successfully.']);
    }

    public function paymentRejectedView()
    {
        return view('branch.payment_rejected');
    }

    public function paymentRejectedData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');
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
                $join->on('emp.id', '=', 'p.createdBy')->whereIn('p.createdType', ['Super Admin', 'Branch', 'Main Branch']);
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
            ->where('p.branchId', $branchId)
            ->where('p.branchType', 'Branch')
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

    public function paymentDeletedView()
    {
        return view('branch.payment_deleted');
    }

    public function paymentDeletedData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');
        if (! $companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $companyName = UserCompany::where('companyId', $companyId)->value('companyName') ?? '';

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim((string) $request->input('search.value', ''));

        $adminTypes  = ['Super Admin'];
        $branchTypes = ['Branch', 'Main Branch'];
        $notEmployee = array_merge($adminTypes, $branchTypes);

        $base = DB::table('payment as p')
            ->leftJoin('useraccount as ua',  'p.useraccountId',   '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId',       '=', 'ua2.id')
            ->leftJoin('useraccount as ua3', 'p.contraAccountId', '=', 'ua3.id')
            ->leftJoin('branch as brn', 'p.branchId', '=', 'brn.id')

            // Created By
            ->leftJoin('company as com', function ($join) use ($adminTypes) {
                $join->on('com.id', '=', 'p.createdBy')->whereIn('p.createdType', $adminTypes);
            })
            ->leftJoin('branch as br', function ($join) use ($branchTypes) {
                $join->on('br.id', '=', 'p.createdBy')->whereIn('p.createdType', $branchTypes);
            })
            ->leftJoin('employee as emp', function ($join) use ($notEmployee) {
                $join->on('emp.id', '=', 'p.createdBy')->whereNotIn('p.createdType', $notEmployee);
            })

            // Deleted By
            ->leftJoin('company as dcom', function ($join) use ($adminTypes) {
                $join->on('dcom.id', '=', 'p.deletedBy')->whereIn('p.deletedType', $adminTypes);
            })
            ->leftJoin('branch as dbr', function ($join) use ($branchTypes) {
                $join->on('dbr.id', '=', 'p.deletedBy')->whereIn('p.deletedType', $branchTypes);
            })
            ->leftJoin('employee as demp', function ($join) use ($notEmployee) {
                $join->on('demp.id', '=', 'p.deletedBy')->whereNotIn('p.deletedType', $notEmployee);
            })

            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->where('p.branchType', 'Branch')
            ->where('p.delete', true);      // sirf deleted entries

        $total = (int) (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                foreach ([
                    'ua.accountName', 'ua2.accountName', 'ua3.accountName',
                    'p.unicode', 'p.voucherType', 'p.amount', 'p.narration',
                    'com.companyName', 'br.branchName', 'emp.name',
                    'dcom.companyName', 'dbr.branchName', 'demp.name',
                ] as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        $filtered = (int) (clone $base)->count();

        // Latest deleted sabse upar
        $rows = $base->select([
                'p.id', 'p.voucherType', 'p.amount', 'p.unicode', 'p.narration',
                'p.createdType', 'p.deletedType',
                'ua.accountName',
                'ua2.accountName as byAccountName',
                'ua3.accountName as contraAccountName',
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y %h:%i %p') as createdOn"),
                DB::raw("DATE_FORMAT(p.deleteTime, '%d-%m-%Y %h:%i %p') as deletedOn"),
                DB::raw("COALESCE(NULLIF(brn.branchName, ''), " . DB::getPdo()->quote($companyName) . ") as branchName"),
                DB::raw('COALESCE(com.companyName, br.branchName, emp.name) as createdByName'),
                DB::raw('COALESCE(dcom.companyName, dbr.branchName, demp.name) as deletedByName'),
            ])
            ->orderBy('p.deleteTime', 'desc')
            ->orderBy('p.id', 'desc')
            ->offset($start)->limit($length)
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'            => $r->id,
                'date'          => $r->date ?? '',
                'voucherType'   => $r->voucherType,
                'unicode'       => $r->unicode ?? '',
                'branchName'    => $r->branchName ?? '',
                'byAccountName' => $r->byAccountName ?? '',
                'accountName'   => $r->accountName ?? $r->contraAccountName ?? '',
                'amount'        => $r->amount,
                'narration'     => $r->narration ?? '',
                'createdType'   => $r->createdType ?? '',
                'createdByName' => $r->createdByName ?? '',
                'createdOn'     => $r->createdOn ?? '',
                'deletedType'   => $r->deletedType ?? '',
                'deletedByName' => $r->deletedByName ?? '',
                'deletedOn'     => $r->deletedOn ?? '',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function directCompanyRegisterView()
    {
        return view('branch.direct_company_register');
    }

    public function directCompanyRegisterData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $branchId      = Session::get('branchId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId || !$branchId) return response()->json(['error' => 'Unauthenticated'], 401);

        $start       = max(0, (int) $request->input('start', 0));
        $length      = min(100, max(1, (int) $request->input('length', 10)));
        $search      = trim((string) $request->input('search.value', ''));
        $status      = $request->input('status', 'all');
        $voucherType = $request->input('voucherType', 'all');
        $fromDate    = $request->input('fromDate');   // Y-m-d
        $toDate      = $request->input('toDate');     // Y-m-d

        // Is branch ki Main Branch wali sab entries (deleted bhi)
        $base = DB::table('payment as p')
            ->where('p.companyId', $companyId)
            ->where('p.companyyearId', $companyyearId)
            ->where('p.branchId', $branchId)
            ->where('p.branchType', 'Main Branch')
            ->when($voucherType !== 'all', fn ($q) => $q->where('p.voucherType', $voucherType))
            ->when($fromDate, fn ($q) => $q->whereDate('p.date', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('p.date', '<=', $toDate));

        // ── Cards ke count + amount (status filter se pehle) ──
        $conditions = [
            'pending'  => "p.`delete` = 0 AND p.verifyStatus = 'Pending'",
            'approved' => "p.`delete` = 0 AND p.verifyStatus = 'Verified'",
            'rejected' => "p.`delete` = 0 AND p.verifyStatus = 'Rejected'",
            'deleted'  => "p.`delete` = 1",
        ];

        $columns = ['COUNT(*) as allCount'];
        foreach ($conditions as $key => $cond) {
            $columns[] = "SUM(CASE WHEN {$cond} THEN 1 ELSE 0 END) as {$key}Count";
            $columns[] = "SUM(CASE WHEN {$cond} THEN p.amount ELSE 0 END) as {$key}Amount";
        }
        $totals = (clone $base)->selectRaw(implode(', ', $columns))->first();

        $summary = ['all' => ['count' => (int) $totals->allCount, 'amount' => 0]];
        foreach (array_keys($conditions) as $key) {
            $summary[$key] = [
                'count'  => (int) $totals->{$key . 'Count'},
                'amount' => round((float) $totals->{$key . 'Amount'}, 2),
            ];
        }

        // ── Status filter ──
        if (isset($conditions[$status])) {
            $base->whereRaw($conditions[$status]);
        }

        $total = (int) (clone $base)->count();

        // ── Joins ──
        $base->leftJoin('useraccount as ua',  'p.useraccountId',   '=', 'ua.id')
            ->leftJoin('useraccount as ua2', 'p.accountId',       '=', 'ua2.id')
            ->leftJoin('useraccount as ua3', 'p.contraAccountId', '=', 'ua3.id');

        // Created / Verified / Deleted by (company, branch ya employee)
        $people = [
            'c' => ['p.createdBy',       'p.createdType'],
            'v' => ['p.verifyCreatedBy', 'p.verifyCreatedType'],
            'd' => ['p.deletedBy',       'p.deletedType'],
        ];
        $branchTypes = ['Branch', 'Main Branch'];

        foreach ($people as $prefix => [$idCol, $typeCol]) {
            $base->leftJoin("company as {$prefix}com", function ($join) use ($prefix, $idCol, $typeCol) {
                    $join->on("{$prefix}com.id", '=', $idCol)->where($typeCol, 'Super Admin');
                })
                ->leftJoin("branch as {$prefix}br", function ($join) use ($prefix, $idCol, $typeCol, $branchTypes) {
                    $join->on("{$prefix}br.id", '=', $idCol)->whereIn($typeCol, $branchTypes);
                })
                ->leftJoin("employee as {$prefix}emp", function ($join) use ($prefix, $idCol, $typeCol, $branchTypes) {
                    $join->on("{$prefix}emp.id", '=', $idCol)
                        ->whereNotIn($typeCol, array_merge(['Super Admin'], $branchTypes));
                });
        }

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                foreach (['ua.accountName', 'ua2.accountName', 'ua3.accountName', 'p.unicode',
                          'p.voucherType', 'p.amount', 'p.mode', 'p.chequeNo',
                          'p.narration', 'p.rejectReason'] as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        $filtered = (int) (clone $base)->count();

        $rows = $base->select([
                'p.id', 'p.delete', 'p.verifyStatus', 'p.voucherType', 'p.unicode', 'p.amount',
                'p.mode', 'p.chequeNo', 'p.narration', 'p.paymentProof', 'p.rejectReason',
                'ua2.accountName as byAccountName',
                DB::raw('COALESCE(ua.accountName, ua3.accountName) as accountName'),
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(p.created, '%d-%m-%Y %h:%i %p') as createdOn"),
                DB::raw("DATE_FORMAT(p.verifyTime, '%d-%m-%Y %h:%i %p') as verifiedOn"),
                DB::raw("DATE_FORMAT(p.rejectedAt, '%d-%m-%Y %h:%i %p') as rejectedOn"),
                DB::raw("DATE_FORMAT(p.deleteTime, '%d-%m-%Y %h:%i %p') as deletedOn"),
                DB::raw('COALESCE(ccom.companyName, cbr.branchName, cemp.name) as createdByName'),
                DB::raw('COALESCE(vcom.companyName, vbr.branchName, vemp.name) as verifiedByName'),
                DB::raw('COALESCE(dcom.companyName, dbr.branchName, demp.name) as deletedByName'),
            ])
            ->orderBy('p.id', 'desc')
            ->offset($start)->limit($length)
            ->get();

        $data = $rows->map(function ($r) {
            // Deleted ko priority, baaki verifyStatus se
            $r->status = $r->delete ? 'Deleted'
                : ($r->verifyStatus === 'Verified' ? 'Approved' : $r->verifyStatus);

            return $r;
        });

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
            'summary'         => $summary,
        ]);
    }

}