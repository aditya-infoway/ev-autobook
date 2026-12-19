<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class BranchLadgerController extends Controller
{
    public function index()
    {
        return view('mainbranch.branch_ladger');
    }

    // =====================================================
    // 1) ALL BRANCH LIST
    // =====================================================
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('branch as b')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'b.cityId', '=', 'ct.id')
            ->leftJoin('state as s', 'b.stateId', '=', 's.id')
            ->select([
                'b.id',
                'b.branchCode',
                'b.branchName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                's.stateName',
            ])
            ->where('b.companyId', $companyId)
            ->where('b.branchCategory', 'Sub Branch')
            ->where('b.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('b.branchName', 'like', "%{$search}%")
                  ->orWhere('b.branchCode', 'like', "%{$search}%")
                  ->orWhere('ua.accountName', 'like', "%{$search}%")
                  ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                  ->orWhere('ct.cityName', 'like', "%{$search}%")
                  ->orWhere('s.stateName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir   = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';
        $columnsMap = [
            1 => 'b.branchCode',
            2 => 'b.branchName',
            3 => 'ua.accountName',
            4 => 'ua.mobileNo',
            5 => 'ct.cityName',
            6 => 's.stateName',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'b.branchName';

        $rows = $base->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $fyStart = $this->fyStartDate();
        $today   = Carbon::today()->format('Y-m-d');

        $data = $rows->map(function ($r) use ($companyId, $fyStart, $today) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }

            // FY start se aaj tak ka closing balance
            $closing = 0;
            $entries = $this->entriesQuery($companyId, $r->id)
                ->whereDate('p.date', '>=', $fyStart)
                ->whereDate('p.date', '<=', $today)
                ->get();
            foreach ($entries as $e) {
                [$d, $c] = $this->resolveDebitCredit($e);
                $closing += ($d - $c);
            }

            return [
                'id'             => $r->id,
                'encrypted_id'   => $enc,
                'branchCode'     => $r->branchCode ?? '',
                'branchName'     => $r->branchName ?? '',
                'accountName'    => $r->accountName ?? '',
                'mobileNo'       => $r->mobileNo ?? '',
                'cityName'       => $r->cityName ?? '',
                'stateName'      => $r->stateName ?? '',
                'closingBalance' => $this->fmtBal($closing),
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // =====================================================
    // 2) DETAILS PAGE
    // =====================================================
    public function details(Request $request, $encrypted_id)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) abort(401);

        try {
            $branchId = (int) Crypt::decryptString($encrypted_id);
        } catch (\Exception $e) {
            abort(404);
        }

        $branch = DB::table('branch as b')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'b.useraccountId')
            ->where('b.id', $branchId)
            ->where('b.companyId', $companyId)
            ->where('b.delete', false)
            ->select('b.*', 'ua.accountName as ownerName')
            ->first();

        if (!$branch) abort(404);

        $from = $request->query('from');
        $to   = $request->query('to');

        if (!$from || !$to) {
            $from = Carbon::parse($this->fyStartDate())->format('d-m-Y');
            $to   = now()->format('d-m-Y');
        }

        $fromDb = Carbon::createFromFormat('d-m-Y', $from)->format('Y-m-d');
        $toDb   = Carbon::createFromFormat('d-m-Y', $to)->format('Y-m-d');

        return view('mainbranch.branch_ladger_details', [
            'branch'      => $branch,
            'encryptedId' => $encrypted_id,
            'from'        => $from,
            'to'          => $to,
            'fromDb'      => $fromDb,
            'toDb'        => $toDb,
        ]);
    }

    // =====================================================
    // 3) DETAILS DATA (DataTable)
    // =====================================================
    public function getDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $branchId = (int) Crypt::decryptString($request->input('branch'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid branch'], 422);
        }

        $branchExists = DB::table('branch')
            ->where('id', $branchId)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->exists();
        if (!$branchExists) return response()->json(['error' => 'Branch not found'], 404);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));

        $fyStart  = $this->fyStartDate();
        $fromDate = $request->input('fromDate') ?: $fyStart;
        $toDate   = $request->input('toDate')   ?: now()->format('Y-m-d');

        // ---------- Opening balance (FY start -> fromDate) ----------
        $running = 0;
        $beforeRows = $this->entriesQuery($companyId, $branchId)
            ->whereDate('p.date', '>=', $fyStart)
            ->whereDate('p.date', '<',  $fromDate)
            ->orderBy('p.date')->orderBy('p.id')
            ->get();

        foreach ($beforeRows as $r) {
            [$d, $c] = $this->resolveDebitCredit($r);
            $running += ($d - $c);
        }
        $opening = $running;

        $finalData = collect([[
            'date'           => date('d-m-Y', strtotime($fromDate)),
            'unicode'        => '-',
            'type'           => 'OB',
            'particulars'    => 'Opening Balance',
            'debit'          => $running > 0 ? number_format($running, 2) : '-',
            'credit'         => $running < 0 ? number_format(abs($running), 2) : '-',
            'closingBalance' => $this->fmtBal($running),
        ]]);

        // ---------- fromDate -> toDate ----------
        $rows = $this->entriesQuery($companyId, $branchId)
            ->whereDate('p.date', '>=', $fromDate)
            ->whereDate('p.date', '<=', $toDate)
            ->orderBy('p.date')->orderBy('p.id')
            ->get();

        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($rows as $r) {
            [$debit, $credit] = $this->resolveDebitCredit($r);
            $running      += ($debit - $credit);
            $totalDebit   += $debit;
            $totalCredit  += $credit;

            // Voucher / Transfer ID
            if ($r->voucherType === 'STOCK TRANSFER') {
                $voucherNo = $r->stockTransferCode ?? '-';
            } elseif ($r->voucherType === 'SPARE PART SALES') {
                $voucherNo = $r->spareInvoiceNo ?? '-';
            } elseif ($r->voucherType === 'SPARE PART PURCHASE') {
                $voucherNo = $r->spBillNo ?? '-';
            } else {
                $voucherNo = $r->unicode ?: '-';
            }

            $finalData->push([
                'date'           => date('d-m-Y', strtotime($r->date)),
                'unicode'        => $voucherNo,
                'type'           => $r->paymentCollectedByModules,
                'particulars'    => $this->buildParticulars($r, $request->input('branch')),
                'debit'          => $debit  > 0 ? number_format($debit, 2)  : '-',
                'credit'         => $credit > 0 ? number_format($credit, 2) : '-',
                'closingBalance' => $this->fmtBal($running),
            ]);
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $finalData->count(),
            'recordsFiltered' => $finalData->count(),
            'data'            => $finalData->slice($start, $length)->values(),
            'openingBalance'  => $opening,
            'closingBalance'  => $running,
            'totalDebit'      => $totalDebit,
            'totalCredit'     => $totalCredit,
        ]);
    }

    // =====================================================
    // HELPERS
    // =====================================================

    /**
     * Branch ledger ki saari entries:
     *  - Stock transfer related (stocktransfer.toBranchId = branch)
     *  - Booking related (payment.branchId = branch AND branchType = 'Main Branch')
     *  - sirf Verified + not deleted
     */
    private function entriesQuery($companyId, $branchId)
    {
        $branchId = (int) $branchId;

        return DB::table('payment as p')
            ->leftJoin('stocktransfer as st', 'st.id', '=', 'p.stocktransferId')
            ->leftJoin('branch as fb', 'fb.id', '=', 'st.fromBranchId')   // NEW: from branch
            ->leftJoin('branch as tb', 'tb.id', '=', 'st.toBranchId')     // NEW: to branch
            ->leftJoin('sparepartsales as sps', 'sps.id', '=', 'p.sparepartsalesId')
            ->leftJoin('sparepartpurchase as spp', 'spp.id', '=', 'p.sparepartpurchaseId')
            ->leftJoin('lead as l', 'l.id', '=', 'p.leadId')
            ->leftJoin('useraccount as cu', 'cu.id', '=', 'l.useraccountId')
            ->leftJoin('useraccount as pa', 'pa.id', '=', 'p.useraccountId')
            ->leftJoin('useraccount as ba', 'ba.id', '=', 'p.accountId')
            ->leftJoin('useraccount as ca', 'ca.id', '=', 'p.contraAccountId')
            ->leftJoin('booking as bk', function ($j) {
                $j->on('bk.leadId', '=', 'p.leadId')->where('bk.delete', 0);
            })
            ->leftJoin('purchasedetails as pd', 'pd.id', '=', 'bk.purchasedetailsId')
            ->where('p.companyId', $companyId)
            ->where('p.delete', false)
            ->where('p.verifyStatus', 'Verified')
            ->where(function ($q) use ($branchId) {
                // 1) Stock transfer entries (receiver + sender dono)
                $q->where(function ($q2) use ($branchId) {
                    $q2->where('p.stocktransferId', '!=', 0)
                    ->where('st.delete', 0)
                    ->where(function ($q3) use ($branchId) {
                        // receiver: ST / STCR / STBR ... (STO ko chhodkar)
                        $q3->where(function ($a) use ($branchId) {
                            $a->where('st.toBranchId', $branchId)
                                ->where('p.paymentCollectedByModules', '!=', 'STO');
                        })
                        // sender: sirf STO (counter entry)
                        ->orWhere(function ($a) use ($branchId) {
                            $a->where('st.fromBranchId', $branchId)
                                ->where('p.paymentCollectedByModules', 'STO');
                        });
                    });
                })
                // 2) Spare part sales entries
                ->orWhere(function ($q2) use ($branchId) {
                    $q2->where('p.sparepartsalesId', '!=', 0)
                    ->where('sps.partyBranchId', $branchId)
                    ->where('sps.delete', 0);
                })
                // 3) Branch ki baaki payment entries
                ->orWhere(function ($q2) use ($branchId) {
                    $q2->where('p.branchId', $branchId)
                    ->where('p.branchType', 'Main Branch')
                    ->where('p.voucherType', '!=', 'SPARE PART PURCHASE')   // NEW
                    ->where(function ($w) {                                  // NEW
                        $w->whereNull('p.sparepartpurchaseId')->orWhere('p.sparepartpurchaseId', 0);
                    });
                })
                // 4) Sirf is branch ki apni spare part purchase (SP.PUR + PCP/PBP)
                ->orWhere(function ($q2) use ($branchId) {
                    $q2->whereIn('p.voucherType', ['SPARE PART PURCHASE', 'CASH PAYMENT', 'BANK PAYMENT'])
                    ->where('p.sparepartpurchaseId', '!=', 0)
                    ->where('p.branchId', $branchId)
                    ->where('spp.branchId', $branchId)
                    ->where('spp.sparepartsalesId', '>', 0)
                    ->where('spp.delete', 0);
                });
            })
            ->select([
                'p.id', 'p.date', 'p.unicode', 'p.voucherType', 'p.paymentType',
                'p.paymentCollectedByModules', 'p.amount', 'p.narration',
                'p.stocktransferId', 'p.sparepartsalesId', 'p.leadId',
                'st.stockTransferCode',
                'st.fromBranchId', 'st.toBranchId',                        // NEW
                'fb.branchName as fromBranchName', 'fb.branchCode as fromBranchCode',  // NEW
                'tb.branchName as toBranchName',   'tb.branchCode as toBranchCode',    // NEW
                'sps.invoiceNo as spareInvoiceNo',
                'bk.bookingNo', 'pd.chassisNo',
                'cu.accountName as customerName',
                'pa.accountName as partyName',
                'ba.accountName as byAccountName',
                'ca.accountName as contraAccountName',
                'p.sparepartpurchaseId',
                'spp.billNo as spBillNo',
                'spp.purchaseBillNo as spPurchaseBillNo',
                DB::raw("(SELECT s3.invoiceNo FROM sparepartsales s3 WHERE s3.id = spp.sparepartsalesId LIMIT 1) as spPurInvoiceNo"),
                DB::raw("(SELECT st2.stockTransferCode
                        FROM stocktransferdetails sd2
                        INNER JOIN stocktransfer st2 ON st2.id = sd2.stocktransferId
                        WHERE sd2.purchasedetailsId = bk.purchasedetailsId
                            AND sd2.`delete` = 0
                            AND st2.`delete` = 0
                            AND st2.toBranchId = {$branchId}
                        ORDER BY sd2.id DESC LIMIT 1) as bookingStCode"),
                DB::raw("(SELECT st2.id
                        FROM stocktransferdetails sd2
                        INNER JOIN stocktransfer st2 ON st2.id = sd2.stocktransferId
                        WHERE sd2.purchasedetailsId = bk.purchasedetailsId
                            AND sd2.`delete` = 0
                            AND st2.`delete` = 0
                            AND st2.toBranchId = {$branchId}
                        ORDER BY sd2.id DESC LIMIT 1) as bookingStId"),
            ]);
    }

    /** [debit, credit] */
    private function resolveDebitCredit($r): array
    {
        $amt    = (float) $r->amount;
        $module = $r->paymentCollectedByModules ?? '';

        // Branch ka purchase payment = CREDIT (branch ne company ko paisa diya)
        if (in_array($module, ['PCP', 'PBP']) && !empty($r->sparepartpurchaseId)) {
            return [0, $amt];
        }

        // ── 1) Module code se (sabse pehle check) ──
        switch ($module) {
            case 'STO':                         // NEW: sender branch = credit
                return [0, $amt];
            case 'SP.SALE':
                return [$amt, 0];               // sale = debit
            case 'SP.PUR':
                return [0, $amt];               // purchase = credit

            // Contra
            case 'CASH DEPOSIT':
                return [0, $amt,];               // cash -> bank : debit
            case 'CASH WITHDRAWAL':
                return [$amt, 0];               // bank -> cash : credit
            case 'BANK TRANSFER':
                return [0, $amt];               // bank -> bank : debit
        }

        // ── 2) Voucher type se ──
        switch ($r->voucherType) {
            case 'STOCK TRANSFER':
                return [$amt, 0];

            case 'CASH RECEIPT':
            case 'BANK RECEIPT':
                return [0, $amt];

            case 'CASH PAYMENT':
            case 'BANK PAYMENT':
                // ST ka payment = credit, baaki (booking refund, expense) = debit
                return $r->stocktransferId ? [0, $amt] : [$amt, 0];

            case 'JOURNAL ENTRIES':
                return $r->paymentType === 'DEBIT' ? [$amt, 0] : [0, $amt];

            case 'CONTRA':
                return [$amt, 0];               // koi aur contra type ho to bhi amount dikhe
        }

        // ── 3) Fallback: paymentType me DEBIT / CREDIT ho to wahi use karo ──
        if ($r->paymentType === 'DEBIT')  return [$amt, 0];
        if ($r->paymentType === 'CREDIT') return [0, $amt];

        return [0, 0];
    }

    private function buildParticulars($r, $encBranch = null): string
    {
        $labels = [
            'ST'   => 'Stock Transfer',
            'STCR' => 'Stock Transfer Cash Receipt',
            'STBR' => 'Stock Transfer Bank Receipt',
            'STCP' => 'Stock Transfer Cash Payment',
            'STBP' => 'Stock Transfer Bank Payment',
            'BCR'  => 'Booking Cash Receipt',
            'BBR'  => 'Booking Bank Receipt',
            'LCR'  => 'Booking Cash Receipt',
            'LBR'  => 'Booking Bank Receipt',
            'DCR'  => 'Down Payment Cash Receipt',
            'DBR'  => 'Down Payment Bank Receipt',
            'RFCP' => 'Booking Refund Cash',
            'RFBP' => 'Booking Refund Bank',
            'LCP'  => 'Booking Cash Payment',
            'LBP'  => 'Booking Bank Payment',
            'CR'   => 'Cash Receipt',
            'BR'   => 'Bank Receipt',
            'CP'   => 'Cash Payment',
            'BP'   => 'Bank Payment',
            'JNRL' => 'Journal Entry',
            'CASH DEPOSIT'    => 'Contra - Cash Deposit',
            'CASH WITHDRAWAL' => 'Contra - Cash Withdrawal',
            'SP.SALE'       => 'Sub Dealer Sale',
            'SP.PUR'        => 'Sub Dealer Purchase',
            'SCR' => 'Spare Part Sales Cash Receipt',
            'SBR' => 'Spare Part Sales Bank Receipt',
            'BANK TRANSFER' => 'Contra - Bank Transfer',
            'STO' => 'Stock Transfer (Sent)',
            'PCP' => 'Spare Part Purchase Cash Payment',
            'PBP' => 'Spare Part Purchase Bank Payment',
        ];

        $label = $labels[$r->paymentCollectedByModules] ?? $r->paymentCollectedByModules;
        $html  = '<b>' . e($label) . '</b>';

        // ---- Spare part purchase payment ----
        if (!empty($r->sparepartpurchaseId)) {
            $html .= '<br>Bill No : ' . e($r->spBillNo ?? '-')
                . ' | Purchase Bill : ' . e($r->spPurchaseBillNo ?? '-')
                . '<br>Invoice : ' . e($r->spPurInvoiceNo ?? '-');
            return $html;
        }

        // ---- Spare part sales entry ----
        if (!empty($r->sparepartsalesId)) {
            $html .= '<br>Invoice No : ' . e($r->spareInvoiceNo ?? '-');
            return $html;
        }

        // ---- Stock transfer entry ----
        if (!empty($r->stocktransferId)) {
            $html .= '<br>ST ID : ' . e($r->stockTransferCode ?? '-')
                . $this->stViewIcon($r->stocktransferId, $encBranch);
            $html .= '<br>From : ' . e($this->branchLabel($r->fromBranchId, $r->fromBranchName, $r->fromBranchCode))
                . ' &rarr; To : ' . e($this->branchLabel($r->toBranchId, $r->toBranchName, $r->toBranchCode));
            $html .= '<br>' . $this->stockStatusBadge($r->fromBranchId);
            return $html;
        }

        // ---- Normal entries (receipt / payment / journal / contra) ----
        if (empty($r->leadId)) {
            $lines = [];
            if ($r->voucherType === 'CONTRA') {
                $lines[] = 'Account : ' . e($r->byAccountName ?? '-') . ' → ' . e($r->contraAccountName ?? '-');
            } else {
                if (!empty($r->partyName))     $lines[] = 'Account : ' . e($r->partyName);
                if (!empty($r->byAccountName)) $lines[] = 'By : ' . e($r->byAccountName);
            }
            if (!empty($r->narration)) $lines[] = 'Narration : ' . e($r->narration);

            if ($lines) $html .= '<br>' . implode(' | ', $lines);
            return $html;
        }

        // ---- Booking entry ----
        $parts1 = [];
        if (!empty($r->bookingStCode)) {
            $parts1[] = 'ST ID : ' . e($r->bookingStCode)
                    . $this->stViewIcon($r->bookingStId, $encBranch);
        }
        if (!empty($r->bookingNo)) $parts1[] = 'Booking : ' . e($r->bookingNo);

        $parts2 = [];
        if (!empty($r->chassisNo))    $parts2[] = 'Chassis : ' . e($r->chassisNo);
        if (!empty($r->customerName)) $parts2[] = 'Customer : ' . e($r->customerName);

        if ($parts1) $html .= '<br>' . implode(' | ', $parts1);
        if ($parts2) $html .= '<br>' . implode(' | ', $parts2);

        return $html;
    }

    /**
     * Stock transfer code ke side ka eye icon (Stock Transfer Details page kholta hai)
     */
    private function stViewIcon($stocktransferId, $encBranch = null): string
    {
        if (empty($stocktransferId)) return '';

        $encSt = Crypt::encryptString((string) $stocktransferId);

        $url = route('vehicle-stock-transfer.show', $encSt) . '?from=branch-ledger';
        if ($encBranch) {
            $url .= '&branch=' . urlencode($encBranch);
        }

        return ' <a href="' . e($url) . '" target="_blank" class="ms-1" title="View Stock Transfer"
                    style="color:#2d4ecf; font-size: 18px;"><i class="ti ti-eye"></i></a>';
    }

    private function fmtBal($v): string
    {
        return number_format(abs($v), 2) . ' ' . ($v >= 0 ? 'DR' : 'CR');
    }

    private function fyStartDate(): string
    {
        $fy = DB::table('companyyear')->where('id', Session::get('companyyearId'))->first();
        if ($fy && $fy->startDate) {
            return Carbon::parse($fy->startDate)->format('Y-m-d');
        }
        $n = now();
        $year = $n->month >= 4 ? $n->year : $n->year - 1;
        return $year . '-04-01';
    }

    // Branch id 0 = Main Branch (company name), warna branchName (branchCode)
    private function branchLabel($id, $name, $code): string
    {
        if ((int) $id === 0) {
            return $this->mainBranchName();
        }
        return trim(($name ?? '-') . ($code ? " ({$code})" : ''));
    }

    private ?string $mainNameCache = null;
    private function mainBranchName(): string
    {
        if ($this->mainNameCache === null) {
            $this->mainNameCache = DB::table('usercompany')
                ->where('companyId', Session::get('companyId'))
                ->value('companyName') ?: 'Main Branch';
        }
        return $this->mainNameCache;
    }

    // Main branch se aaya = Direct, kisi branch se aaya = In-Direct
    private function stockStatusBadge($fromBranchId): string
    {
        $direct = ((int) $fromBranchId === 0);
        $style  = $direct ? 'background:#e8f8ee;color:#1b8c4e;' : 'background:#fff3e0;color:#e07a1f;';
        $text   = $direct ? 'Direct' : 'In-Direct';

        return 'Stock Status : <span style="' . $style . 'padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;">'
            . $text . '</span>';
    }
}