<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Helpers\ImageUploader;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Payment;
use App\Models\PurchaseDetail;
use App\Models\Scheme;
use App\Models\Stocktransfer;
use App\Models\Stocktransferdetails;
use App\Models\Subdealervariant;
use App\Models\Subdealervarianthistory;
use App\Models\UserCompany;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
use Exception;

class VehicleStockTransferController extends Controller
{
    private array $stImageFields = [
        'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
        'leftImage','rightImage','topImage','bottomImage',
        'metinImage','guardsImage','mirrorImage','warrantyBookImage',
        'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'
    ];

    /* ------------------------------------------------------------
     *  HELPERS
     * ------------------------------------------------------------ */
    private function companyId()  { return Session::get('company_id'); }
    private function branchId(): int { return (int) Session::get('branchId'); }
    // NOTE: apne branch login me companyyearId ki session key jo ho wahi likho
    private function yearId()     { return Session::get('companyyearId', Session::get('companyyear_id')); }

    // sirf apni branch ka (outgoing) transfer
    private function ownTransfer($id): Stocktransfer
    {
        return Stocktransfer::where('id', $id)
            ->where('companyId', $this->companyId())
            ->where('fromBranchId', $this->branchId())
            ->where('delete', 0)
            ->firstOrFail();
    }

    // is branch ka transferable stock
    private function availableStock()
    {
        return PurchaseDetail::leftJoin('vehicleitem', 'vehicleitem.id', '=', 'purchasedetails.vehicleitemId')
            ->where('purchasedetails.companyId', $this->companyId())
            ->where('purchasedetails.branchId', $this->branchId())
            ->where('purchasedetails.delete', 0)
            ->where('purchasedetails.inWardStatus', 1)
            ->where('purchasedetails.stockActive', 1)
            ->where('purchasedetails.isBooked', 0)
            ->where(function ($q) {
                $q->whereNull('purchasedetails.stockTransferVerify')
                  ->orWhere('purchasedetails.stockTransferVerify', '!=', 1);
            })
            ->get([
                'purchasedetails.id', 'purchasedetails.chassisNo', 'purchasedetails.batteryNo',
                'purchasedetails.keyNo', 'purchasedetails.motorNo', 'purchasedetails.inWardDate'
            ]);
    }

    // branch id -> uski useraccount (0 = main branch => null)
    private function branchUseraccount(int $branchId): ?Useraccount
    {
        if ($branchId === 0) return null;

        $b = Branch::where('id', $branchId)
            ->where('companyId', $this->companyId())
            ->where('delete', false)
            ->first();

        return $b ? Useraccount::where('id', $b->useraccountId)
                    ->where('companyId', $this->companyId())->first() : null;
    }

    // stock sirf tab lo jab ye is branch ke paas available ho
    private function lockOwnStock($purchasedetailsId, $chassisNo = '')
    {
        $stock = DB::table('purchasedetails')
            ->where('id', $purchasedetailsId)
            ->where('companyId', $this->companyId())
            ->where('branchId', $this->branchId())
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->where('isBooked', 0)
            ->lockForUpdate()
            ->first();

        if (!$stock) {
            throw new Exception("Chassis {$chassisNo} is not available in your branch stock.");
        }
        return $stock;
    }

    private function saveImages(array $row, $detail = null): array
    {
        $accessories = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];
        $paths = [];

        foreach ($this->stImageFields as $f) {
            if (!empty($row[$f . '_base64'])) {
                if ($detail && $detail->$f) {
                    ImageUploader::delete('upload/vehicle_purchase/' . $detail->$f);
                }
                $paths[$f] = ImageUploader::storeBase64($row[$f . '_base64'], 'upload/vehicle_purchase', 'st');
            }
        }
        foreach ($accessories as $acc) {
            if (($row[$acc] ?? '') === 'No') {
                if ($detail && $detail->{$acc . 'Image'}) {
                    ImageUploader::delete('upload/vehicle_purchase/' . $detail->{$acc . 'Image'});
                }
                $paths[$acc . 'Image'] = null;
            }
        }
        return $paths;
    }

    /* ------------------------------------------------------------
     *  PAGES
     * ------------------------------------------------------------ */
    public function index()
    {
        return view('branch.vehicle_stock_transfer');
    }

    public function add()
    {
        $companyId = $this->companyId();

        $branchs = Branch::where('companyId', $companyId)
            ->where('id', '!=', $this->branchId())
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $purchasedetailsList = $this->availableStock();
        $stockTransferCode   = $this->vehicleStockTrasferCodeGenerate($companyId);
        $usercompany         = UserCompany::where('companyId', $companyId)->first();

        return view('branch.vehicle_stock_transfer_entry',
            compact('branchs', 'purchasedetailsList', 'stockTransferCode', 'usercompany'));
    }

    // Branch select hone par: owner/mobile + same state check
    // (response shape purane chcckState jaisa hi hai)
    public function partyInfo($toId)
    {
        $companyId = $this->companyId();
        $toId      = (int) $toId;

        $company = UserCompany::where('companyId', $companyId)->first();
        $from    = Branch::where('id', $this->branchId())->where('companyId', $companyId)->first();

        // NOTE: neeche ke state columns (stateId) apne table ke hisaab se adjust karo
        if ($toId === 0) {
            $accountName = $company->companyName ?? 'Main Branch';
            $mobileNo    = $company->mobileNo ?? '';
            $toState     = $company->stateId ?? null;
        } else {
            $to = Branch::where('id', $toId)->where('companyId', $companyId)->where('delete', false)->firstOrFail();
            $ua = Useraccount::where('id', $to->useraccountId)->first();
            $accountName = $ua->accountName ?? '';
            $mobileNo    = $ua->mobileNo ?? '';
            $toState     = $to->stateId ?? null;
        }

        $sameState = ($from && $toState !== null) ? ($from->stateId == $toState) : true;

        return response()->json([
            'data'      => ['accountName' => $accountName, 'mobileNo' => $mobileNo],
            'sameState' => $sameState,
        ]);
    }

    /* ------------------------------------------------------------
     *  LIST (sirf is branch se gaye hue transfers)
     * ------------------------------------------------------------ */
    public function getData(Request $request)
    {
        $companyId = $this->companyId();
        $branchId  = $this->branchId();
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $companyName = optional(UserCompany::where('companyId', $companyId)->first())->companyName ?? 'Main Branch';
        $mainLabel   = $companyName;

        $draw   = (int)$request->input('draw', 1);
        $start  = max(0, (int)$request->input('start', 0));
        $length = max(1, (int)$request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        $base = function () use ($companyId, $branchId) {
            return DB::table('stocktransfer as st')
                ->where('st.companyId', $companyId)
                ->where('st.fromBranchId', $branchId)
                ->where('st.delete', 0);
        };

        // from (fb) + to (tb) dono branch join
        $applySearch = function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('fb.branchName', 'like', "%{$search}%")
                ->orWhere('fb.branchCode', 'like', "%{$search}%")
                ->orWhere('tb.branchName', 'like', "%{$search}%")
                ->orWhere('tb.branchCode', 'like', "%{$search}%")
                ->orWhere('st.stockTransferCode', 'like', "%{$search}%")
                ->orWhere('st.entryDate', 'like', "%{$search}%")
                ->orWhere('st.date', 'like', "%{$search}%");
            });
        };

        $total = $base()->count();

        $filteredQuery = $base()
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id');
        if ($search !== '') $applySearch($filteredQuery);
        $recordsFiltered = $filteredQuery->count();

        $dataQuery = $base()
            ->leftJoin('branch as fb', 'st.fromBranchId', '=', 'fb.id')
            ->leftJoin('useraccount as fua', 'fb.useraccountId', '=', 'fua.id')
            ->leftJoin('branch as tb', 'st.toBranchId', '=', 'tb.id')
            ->leftJoin('useraccount as tua', 'tb.useraccountId', '=', 'tua.id')
            ->leftJoin('stocktransferdetails as std', function ($join) {
                $join->on('std.stocktransferId', '=', 'st.id')->where('std.delete', 0);
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'st.createdBy')->whereIn('st.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'st.createdBy')->whereNotIn('st.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'st.id', 'st.fromBranchId', 'st.toBranchId',
                'fb.branchName as fromBranchName', 'fb.branchCode as fromBranchCode',
                'fua.accountName as fromAccountName', 'fua.mobileNo as fromMobileNo',
                'tb.branchName as toBranchName', 'tb.branchCode as toBranchCode',
                'tua.accountName as toAccountName', 'tua.mobileNo as toMobileNo',
                'st.stockTransferCode', 'st.totalValue', 'st.gstAmount', 'st.groundTotal', 'st.createdType',
                DB::raw('COUNT(std.id) as qtyTotal'),
                DB::raw('SUM(CASE WHEN std.superAdminVerify = 1 THEN 1 ELSE 0 END) as verifiedQty'),
                DB::raw("DATE_FORMAT(st.date, '%d-%m-%Y') as date"),
                DB::raw("DATE_FORMAT(st.entryDate, '%d-%m-%Y') as entryDate"),
                DB::raw("COALESCE(br.branchName, emp.name) as createdByName"),
            ])
            ->groupBy(
                'st.id', 'st.fromBranchId', 'st.toBranchId',
                'fb.branchName', 'fb.branchCode', 'fua.accountName', 'fua.mobileNo',
                'tb.branchName', 'tb.branchCode', 'tua.accountName', 'tua.mobileNo',
                'st.stockTransferCode', 'st.totalValue', 'st.gstAmount', 'st.groundTotal', 'st.createdType',
                'st.date', 'st.entryDate', 'br.branchName', 'emp.name'
            );

        if ($search !== '') $applySearch($dataQuery);

        // Columns: 0 #, 1 Action, 2 Code, 3 Date, 4 Entry Date, 5 From, 6 From Code, 7 To, 8 To Code, 9 Owner, 10 Mobile, 11 Qty ...
        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            2  => 'st.stockTransferCode',
            3  => 'st.date',
            4  => 'st.entryDate',
            5  => 'fb.branchName',
            6  => 'fb.branchCode',
            7  => 'tb.branchName',
            8  => 'tb.branchCode',
            9  => 'tua.accountName',
            11 => 'qtyTotal',
            12 => 'st.totalValue',
            13 => 'st.gstAmount',
            14 => 'st.groundTotal',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'st.id';

        $rows = $dataQuery->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) use ($companyName, $mainLabel) {
            $fromMain = ((int)$r->fromBranchId === 0);
            $toMain   = ((int)$r->toBranchId === 0);

            return [
                'id'                => $r->id,
                'encrypted_id'      => Crypt::encryptString((string)$r->id),

                'fromBranchName'    => $fromMain ? $mainLabel : $r->fromBranchName,
                'fromBranchCode'    => $fromMain ? 'MAIN'     : $r->fromBranchCode,

                'toBranchName'      => $toMain ? $mainLabel : $r->toBranchName,
                'toBranchCode'      => $toMain ? 'MAIN'     : $r->toBranchCode,
                'accountName'       => $toMain ? $companyName : $r->toAccountName,   // receiver owner
                'mobileNo'          => $toMain ? '-' : $r->toMobileNo,

                'stockTransferCode' => $r->stockTransferCode,
                'date'              => $r->date,
                'entryDate'         => $r->entryDate,
                'qtyTotal'          => $r->qtyTotal,
                'totalValue'        => $r->totalValue,
                'gstAmount'         => $r->gstAmount,
                'groundTotal'       => $r->groundTotal,
                'createdType'       => $r->createdType,
                'createdByName'     => $r->createdByName,
                'status'            => ((int)$r->qtyTotal > 0 && (int)$r->verifiedQty >= (int)$r->qtyTotal)
                            ? 'Complete'
                            : 'Pending',
                'isLocked'          => ((int)$r->qtyTotal > 0 && (int)$r->verifiedQty >= (int)$r->qtyTotal),
            ];
        });

        return response()->json([
            'draw' => $draw, 'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered, 'data' => $data,
        ]);
    }

    /* ------------------------------------------------------------
     *  STORE
     * ------------------------------------------------------------ */
    public function store(Request $request)
    {
        $companyId    = $this->companyId();
        $yearId       = $this->yearId();
        $fromBranchId = $this->branchId();

        // validation transaction se pehle (taaki 422 sahi jaye)
        $request->validate([
            'branchId'                  => 'required|integer|min:0',
            'stockTransferCode'         => 'required',
            'items'                     => 'required|array|min:1',
            'items.*.purchasedetailsId' => 'required',
            'items.*.chassisNo'         => 'required',
            'items.*.batteryNo'         => 'required',
        ]);

        $toBranchId = (int) $request->branchId;

        if ($toBranchId === $fromBranchId) {
            return response()->json(['status' => false, 'message' => 'Cannot transfer stock to the same branch'], 422);
        }

        DB::beginTransaction();

        try {
            if ($toBranchId !== 0) {
                $exists = Branch::where('id', $toBranchId)->where('companyId', $companyId)->where('delete', false)->exists();
                if (!$exists) throw new Exception('Invalid destination branch');
            }

            // Main branch ko transfer hamesha Credit (ledger se settle hoga)
            $terms = $toBranchId === 0 ? 'Credit' : $request->terms;

            $parseDate = fn($date) => $date ? Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d') : null;

            $stocktransfer = Stocktransfer::create([
                'companyId'         => $companyId,
                'companyyearId'     => $yearId,
                'entryDate'         => date('Y-m-d'),
                'date'              => $parseDate($request->date ?? null),
                'stockTransferCode' => $request->stockTransferCode,
                'fromBranchId'      => $fromBranchId,
                'toBranchId'        => $toBranchId,
                'terms'             => $terms,
                'totalValue'        => $request->totalValue ?? 0,
                'gstAmount'         => $request->gstAmount ?? 0,
                'cgstAmount'        => $request->cgstAmount ?? 0,
                'sgstAmount'        => $request->sgstAmount ?? 0,
                'igstAmount'        => $request->igstAmount ?? 0,
                'actualGroundTotal' => $request->actualGroundTotal ?? 0,
                'groundTotal'       => $request->groundTotal ?? 0,
                'createdBy'         => $fromBranchId,
                'createdType'       => 'Branch',
            ]);

            foreach ($request->items as $row) {
                $this->lockOwnStock($row['purchasedetailsId'], $row['chassisNo'] ?? '');

                Stocktransferdetails::create(
                    [
                        'companyId'         => $companyId,
                        'stocktransferId'   => $stocktransfer->id,
                        'purchasedetailsId' => $row['purchasedetailsId'],
                    ] + $this->detailPayload($row, $parseDate) + $this->saveImages($row)
                );

                // stock "in transfer" - branchId abhi nahi badlega, verify hone par badlega
                DB::table('purchasedetails')
                    ->where('id', $row['purchasedetailsId'])
                    ->update(['stockTransferVerify' => 1, 'inWardStatus' => 0]);
            }

            $this->postLedger($stocktransfer, $request, $terms, $fromBranchId, $toBranchId);

            DB::commit();

            return response()->json([
                'status' => true, 'message' => 'Stock transfer successfully!', 'id' => $stocktransfer->id
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Ledger entries
     *  - Receiver branch (toBranchId != 0): pehle jaisa entry + CR balance (+ cash/bank receipt pending)
     *  - Sender branch: counter entry DEBIT + DR balance (company level par net zero)
     */
    private function postLedger(Stocktransfer $st, Request $request, string $terms, int $from, int $to): void
    {
        $companyId = $this->companyId();
        $amount    = $st->groundTotal;

        $base = [
            'companyId'       => $companyId,
            'companyyearId'   => $this->yearId(),
            'stocktransferId' => $st->id,
            'date'            => date('Y-m-d'),
            'managePayment'   => 'Stock Transfer',
            'createdBy'       => $from,
            'createdType'     => 'Branch',
        ];

        // ---------- RECEIVER ----------
        $buyer = $this->branchUseraccount($to);
        if ($buyer) {
            Payment::create($base + [
                'useraccountId' => $buyer->id, 'unicode' => '-',
                'voucherType' => 'STOCK TRANSFER', 'paymentCollectedByModules' => 'ST',
                'paymentType' => strtoupper($terms),   // CREDIT / CASH / BANK
                'amount' => $amount, 'verifyStatus' => 'Verified',
            ]);
            $buyer->updateBalance($amount, 'CR');

            if ($terms === 'Cash') {
                Payment::create($base + [
                    'useraccountId' => $buyer->id,
                    'unicode' => $this->generateCashReceiptCode($companyId),
                    'voucherType' => 'CASH RECEIPT', 'paymentCollectedByModules' => 'STCR',
                    'paymentType' => 'CASH', 'amount' => $amount,
                    'accountId' => $request->accountId, 'verifyStatus' => 'Pending',
                ]);
            } elseif ($terms === 'Bank') {
                $chequeDate      = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create($base + [
                    'useraccountId' => $buyer->id,
                    'unicode' => $this->generateBankReceiptCode($companyId),
                    'voucherType' => 'BANK RECEIPT', 'paymentCollectedByModules' => 'STBR',
                    'paymentType' => 'BANK', 'amount' => $amount,
                    'accountId' => $request->accountId, 'mode' => $request->mode,
                    'chequeNo' => $request->chequeNo, 'chequeDate' => $chequeDate,
                    'chequeClearDate' => $chequeClearDate, 'narration' => $request->bankNarration,
                    'verifyStatus' => 'Pending',
                ]);
            }
        }

        // ---------- SENDER (counter entry) ----------
        // NOTE: paymentType 'DEBIT' / module 'STO' apne ledger query ke hisaab se confirm kar lena
        $seller = $this->branchUseraccount($from);
        if ($seller) {
            Payment::create($base + [
                'useraccountId' => $seller->id, 'unicode' => '-',
                'voucherType' => 'STOCK TRANSFER', 'paymentCollectedByModules' => 'STO',
                'paymentType' => 'DEBIT', 'amount' => $amount, 'verifyStatus' => 'Verified',
            ]);
            $seller->updateBalance($amount, 'DR');
        }
    }

    /* ------------------------------------------------------------
     *  VIEW / ITEMS
     * ------------------------------------------------------------ */
    public function getItems($encId)
    {
        try { $id = Crypt::decryptString($encId); }
        catch (\Exception $e) { return response()->json(['data' => []]); }

        $this->ownTransfer($id);

        $items = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select('std.*', 'vi.itemName', 'vi.codeNo as itemCode', 'm.modelName', 'v.variantName', 'c.colourName')
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0)
            ->get();

        return response()->json(['data' => $items]);
    }

    public function show(Request $request, $encId)
    {
        try { $id = Crypt::decryptString($encId); }
        catch (\Exception $e) { abort(404); }

        $companyId = $this->companyId();
        $branchId  = $this->branchId();

        // bhejne wali ya receive karne wali branch dekh sakti hai
        $transfer = DB::table('stocktransfer as st')
            ->leftJoin('branch as b', 'st.toBranchId', '=', 'b.id')
            ->leftJoin('useraccount as ua', 'b.useraccountId', '=', 'ua.id')
            ->select('st.*', 'b.branchName', 'b.branchCode', 'ua.accountName', 'ua.mobileNo', 'b.address1')
            ->where('st.id', $id)
            ->where('st.companyId', $companyId)
            ->where('st.delete', 0)
            ->where(function ($q) use ($branchId) {
                $q->where('st.fromBranchId', $branchId)->orWhere('st.toBranchId', $branchId);
            })
            ->first();

        if (!$transfer) abort(404);

        $items = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select('std.*', 'vi.itemName', 'vi.codeNo as itemCode', 'm.modelName', 'v.variantName', 'c.colourName')
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0)
            ->get();

        $encryptedId = $encId;
        $usercompany = UserCompany::where('companyId', $companyId)->first();
        $backUrl = route('branch.vehicle-stock-transfer');

        if ($request->query('from') === 'ledger' && $request->query('ledger')) {
            $backUrl = route('branch.ladger.details', $request->query('ledger'));
        }

        // view me branchName null ho (main branch) to $usercompany->companyName dikhao
        return view('branch.vehicle_stock_transfer_view',
            compact('transfer', 'items', 'encryptedId', 'usercompany', 'backUrl'));
    }

    /* ------------------------------------------------------------
     *  EDIT / UPDATE
     * ------------------------------------------------------------ */
    public function edit($encId)
    {
        try { $id = Crypt::decryptString($encId); }
        catch (\Exception $e) { abort(404); }

        $companyId = $this->companyId();
        $transfer  = $this->ownTransfer($id);

        $details = DB::table('stocktransferdetails as std')
            ->leftJoin('purchasedetails as vp', 'vp.id', '=', 'std.purchasedetailsId')
            ->leftJoin('vehicleitem as vi', 'vi.id', '=', 'vp.vehicleitemId')
            ->leftJoin('models as m', 'm.id', '=', 'vi.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'vi.variantId')
            ->leftJoin('colour as c', 'c.id', '=', 'vi.colourId')
            ->select('std.*', 'vi.itemName', 'vi.codeNo as itemCode', 'm.modelName', 'v.variantName', 'c.colourName')
            ->where('std.stocktransferId', $id)
            ->where('std.delete', 0)
            ->orderBy('std.id')
            ->get();

        if ($details->count() > 0 && $details->where('superAdminVerify', 0)->count() === 0) {
            return redirect()->route('branch.vehicle-stock-transfer')
                ->with('error', 'All items are verified. Edit is not allowed.');
        }

        $imageFields = $this->stImageFields;

        $existingItems = $details->map(function ($d) use ($imageFields) {
            $arr = (array) $d;
            $arr['detailId'] = $d->id;
            $arr['locked']   = ((int)$d->superAdminVerify === 1);
            $arr['images']   = collect($imageFields)->mapWithKeys(fn($f) => [$f => $d->$f])->filter()->all();
            foreach (['mfgBatchDate', 'grnRecordDate'] as $f) {
                $arr[$f] = $d->$f ? Carbon::parse($d->$f)->format('d-m-Y') : '';
            }
            return $arr;
        })->values();

        $branchs = Branch::where('companyId', $companyId)
            ->where('id', '!=', $this->branchId())
            ->where('delete', 0)
            ->orderBy('branchName', 'ASC')
            ->get();

        $purchasedetailsList = $this->availableStock();
        $usercompany         = UserCompany::where('companyId', $companyId)->first();
        $encryptedId         = $encId;

        return view('branch.vehicle_stock_transfer_edit',
            compact('transfer', 'existingItems', 'branchs', 'purchasedetailsList', 'usercompany', 'encryptedId'));
    }

    public function update(Request $request, $encId)
    {
        $request->validate([
            'items'                     => 'required|array|min:1',
            'items.*.purchasedetailsId' => 'required',
            'items.*.chassisNo'         => 'required',
            'items.*.batteryNo'         => 'required',
        ]);

        DB::beginTransaction();

        try {
            $id        = Crypt::decryptString($encId);
            $companyId = $this->companyId();

            $stocktransfer = $this->ownTransfer($id);

            $existing = Stocktransferdetails::where('stocktransferId', $id)
                ->where('delete', 0)->get()->keyBy('id');

            if ($existing->count() > 0 && $existing->where('superAdminVerify', 0)->count() === 0) {
                throw new Exception('All items are verified. Edit is not allowed.');
            }

            $parseDate = fn($date) => $date ? Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d') : null;
            $keepIds   = [];

            foreach ($request->items as $row) {
                $detailId = $row['detailId'] ?? null;

                if ($detailId) {
                    $detail = $existing->get((int)$detailId);
                    if (!$detail) continue;

                    $keepIds[] = $detail->id;
                    if ((int)$detail->superAdminVerify === 1) continue;   // verified = locked

                    $detail->update($this->detailPayload($row, $parseDate) + $this->saveImages($row, $detail));
                } else {
                    $this->lockOwnStock($row['purchasedetailsId'], $row['chassisNo'] ?? '');

                    Stocktransferdetails::create(
                        [
                            'companyId'         => $companyId,
                            'stocktransferId'   => $stocktransfer->id,
                            'purchasedetailsId' => $row['purchasedetailsId'],
                        ] + $this->detailPayload($row, $parseDate) + $this->saveImages($row)
                    );

                    DB::table('purchasedetails')
                        ->where('id', $row['purchasedetailsId'])
                        ->update(['stockTransferVerify' => 1, 'inWardStatus' => 0]);
                }
            }

            // hataye gaye unverified items -> soft delete + stock wapas free (branchId same hi hai)
            foreach ($existing as $detail) {
                if (in_array($detail->id, $keepIds) || (int)$detail->superAdminVerify === 1) continue;

                $detail->update(['delete' => 1]);

                DB::table('purchasedetails')
                    ->where('id', $detail->purchasedetailsId)
                    ->update(['stockTransferVerify' => 0, 'inWardStatus' => 1]);
            }

            // ---- totals DB se dobara ----
            $charges = ['exShowroomPrice','insurance','roadSideAssistance','exWarranty3_2',
                        'hypothecationCharge','RTORegistrationCharge','pdi','hsrpCharge'];

            $sumAmount = 0; $sumGst = 0;
            foreach (Stocktransferdetails::where('stocktransferId', $id)->where('delete', 0)->get() as $d) {
                foreach ($charges as $k) {
                    $sumAmount += (float)$d->{$k . 'Amount'};
                    $sumGst    += (float)$d->{$k . 'GstAmount'};
                }
                $sumAmount += (float)$d->transportCharge;
            }

            $isSame   = filter_var($request->isSameState, FILTER_VALIDATE_BOOLEAN);
            $newTotal = round($sumAmount);
            $oldTotal = (float)$stocktransfer->groundTotal;

            $stocktransfer->update([
                'date'              => $parseDate($request->date ?? null) ?? $stocktransfer->date,
                'totalValue'        => round($sumAmount - $sumGst, 2),
                'gstAmount'         => round($sumGst, 2),
                'cgstAmount'        => $isSame ? round($sumGst / 2, 2) : 0,
                'sgstAmount'        => $isSame ? round($sumGst / 2, 2) : 0,
                'igstAmount'        => $isSame ? 0 : round($sumGst, 2),
                'actualGroundTotal' => round($sumAmount, 2),
                'groundTotal'       => $newTotal,
            ]);

            // ---- ledger adjust ----
            $diff = $newTotal - $oldTotal;
            if ($diff != 0) {
                $receiptVerified = Payment::where('stocktransferId', $id)
                    ->where('voucherType', '!=', 'STOCK TRANSFER')
                    ->where('verifyStatus', 'Verified')
                    ->exists();

                if ($receiptVerified) {
                    throw new Exception('Receipt is already verified, so the amount cannot be changed.');
                }

                Payment::where('stocktransferId', $id)->update(['amount' => $newTotal]);

                // receiver: diff>0 => CR badhao, diff<0 => DR
                if ($buyer = $this->branchUseraccount((int)$stocktransfer->toBranchId)) {
                    $diff > 0 ? $buyer->updateBalance($diff, 'CR') : $buyer->updateBalance(abs($diff), 'DR');
                }
                // sender: ulta
                if ($seller = $this->branchUseraccount((int)$stocktransfer->fromBranchId)) {
                    $diff > 0 ? $seller->updateBalance($diff, 'DR') : $seller->updateBalance(abs($diff), 'CR');
                }
            }

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Stock transfer updated successfully!']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // details ke fields (images chhodkar) - store + update dono use karte hain
    private function detailPayload(array $row, callable $parseDate): array
    {
        $charges    = ['exShowroomPrice','insurance','roadSideAssistance','exWarranty3_2',
                       'hypothecationCharge','RTORegistrationCharge','hsrpCharge','pdi'];
        $withTax    = ['exShowroomPrice','roadSideAssistance','exWarranty3_2','RTORegistrationCharge','hsrpCharge','pdi'];
        $withActive = ['insurance','roadSideAssistance','exWarranty3_2','hypothecationCharge',
                       'RTORegistrationCharge','hsrpCharge','pdi'];
        $plain      = ['keyNo','motorNo','chargerNo','batchNumber','metin','guards','mirror',
                       'warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];

        $data = [
            'dealerPrice'     => $row['dealerPrice'] ?? 0,
            'transportCharge' => $row['transportCharge'] ?? 0,
            'subsidy'         => $row['subsidy'] ?? 0,
            'chassisNo'       => $row['chassisNo'],
            'batteryNo'       => $row['batteryNo'],
            'mfgBatchDate'    => $parseDate($row['mfgBatchDate'] ?? null),
            'grnRecordDate'   => $parseDate($row['grnRecordDate'] ?? null),
        ];

        foreach ($charges as $k) {
            $data[$k] = $row[$k] ?? 0;
            foreach (['SchemeId', 'Discount', 'GstAmount', 'Amount'] as $s) {
                $data[$k . $s] = $row[$k . $s] ?? 0;
            }
        }
        foreach ($withTax as $k)    $data[$k . 'Tax']    = $row[$k . 'Tax'] ?? 0;
        foreach ($withActive as $k) $data[$k . 'Active'] = $row[$k . 'Active'] ?? 1;
        foreach ($plain as $k)      $data[$k]            = $row[$k] ?? null;

        return $data;
    }

    // Chassis select hote hi variant ki sub dealer price dates (current + history)
    public function getSubDealerPriceDates($purchasedetailsId)
    {
        $companyId = Session::get('company_id');

        $purchaseDetail = PurchaseDetail::with('vehicleitem')
            ->where('id', $purchasedetailsId)
            ->first();

        if (!$purchaseDetail || !$purchaseDetail->vehicleitem) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $variantId = $purchaseDetail->vehicleitem->variantId;

        $sdv = Subdealervariant::where('variantId', $variantId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        $list = collect();

        if ($sdv) {
            $list->push([
                'type'         => 'current',
                'encrypted_id' => Crypt::encryptString('current-'.$sdv->id),
                'date'         => Carbon::parse($sdv->effectiveDate)->format('d-m-Y'),
                'salesPrice'   => $sdv->salesPrice,
            ]);

            $history = Subdealervarianthistory::where('subdealervariantId', $sdv->id)
                ->where('companyId', $companyId)
                ->orderBy('effectiveDate', 'desc')
                ->get();

            foreach ($history as $h) {
                $list->push([
                    'type'         => 'history',
                    'encrypted_id' => Crypt::encryptString('history-'.$h->id),
                    'date'         => Carbon::parse($h->effectiveDate)->format('d-m-Y'),
                    'salesPrice'   => $h->salesPrice,
                ]);
            }
        }

        return response()->json($list->values());
    }

    /**
     * Quotation ke getLeadData() jaisa hi, bas variant ki jagah subdealervariant se data.
     * Subsidy hamesha variant table se hi aayegi.
     */
    public function getSubDealerVariantData(Request $request, $purchasedetailsId)
    {
        $companyId = Session::get('company_id');

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $purchaseDetail = PurchaseDetail::with('vehicleitem')
            ->where('id', $purchasedetailsId)
            ->first();

        if (!$purchaseDetail || !$purchaseDetail->vehicleitem) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $variantId = $purchaseDetail->vehicleitem->variantId;
        $modelsId  = $purchaseDetail->vehicleitem->modelsId;
        $colourId  = $purchaseDetail->vehicleitem->colourId;

        // ── SUBSIDY sirf variant table se ─────────────────────
        $variantData = Variant::where('id', $variantId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        $subsidy = $variantData ? floatval($variantData->subsidy ?? 0) : 0;

        // ── SELECTED DATE (source) ke hisab se sdv record uthao ──────────
        $sourceParam = $request->query('source'); // encrypted 'current-12' ya 'history-45'
        $sdv = null;

        if ($sourceParam) {
            try {
                $decoded = Crypt::decryptString($sourceParam);
                [$srcType, $srcId] = array_pad(explode('-', $decoded, 2), 2, null);
            } catch (\Exception $e) {
                $srcType = null;
                $srcId   = null;
            }

            if ($srcType === 'history') {
                $sdv = Subdealervarianthistory::where('id', $srcId)
                    ->where('companyId', $companyId)
                    ->where('variantId', $variantId)
                    ->first();
            } elseif ($srcType === 'current') {
                $sdv = Subdealervariant::where('id', $srcId)
                    ->where('companyId', $companyId)
                    ->where('variantId', $variantId)
                    ->where('delete', 0)
                    ->first();
            }
        }

        // fallback: agar source nahi mila to current record use karo (purana behavior)
        if (!$sdv) {
            $sdv = Subdealervariant::where('variantId', $variantId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->first();
        }

        if (!$sdv) {
            return response()->json(['error' => 'Sub dealer variant price not set for this variant'], 404);
        }

        $breakdown = [
            [
                'key'     => 'exShowroomPrice',
                'name'    => 'Sub Dealer Purchase Price',
                'hsnCode' => '',
                'basic'   => floatval($sdv->exShowroomPrice),
                'subsidy' => $subsidy,
                'tax'     => floatval($sdv->exShowroomPriceTax),
            ],
            [
                'key'     => 'insurance',
                'name'    => 'Insurance',
                'hsnCode' => '',
                'basic'   => floatval($sdv->insurance),
                'subsidy' => 0,
                'tax'     => 0,
            ],
            [
                'key'     => 'roadSideAssistance',
                'name'    => 'Road Side Assistance',
                'hsnCode' => '',
                'basic'   => floatval($sdv->roadSideAssistance),
                'subsidy' => 0,
                'tax'     => floatval($sdv->roadSideAssistanceTax),
            ],
            [
                'key'     => 'RTORegistrationCharge',
                'name'    => 'RTO Registration Charge',
                'hsnCode' => '',
                'basic'   => floatval($sdv->RTORegistrationCharge),
                'subsidy' => 0,
                'tax'     => floatval($sdv->RTORegistrationChargeTax),
            ],
            [
                'key'     => 'pdi',
                'name'    => 'PDI',
                'hsnCode' => '',
                'basic'   => floatval($sdv->pdi),
                'subsidy' => 0,
                'tax'     => floatval($sdv->pdiTax),
            ],
            [
                'key'     => 'exWarranty3_2',
                'name'    => 'Ex-Warranty (3+2)',
                'hsnCode' => '',
                'basic'   => floatval($sdv->exWarranty3_2),
                'subsidy' => 0,
                'tax'     => floatval($sdv->exWarranty3_2Tax),
            ],
            [
                'key'     => 'hypothecationCharge',
                'name'    => 'Hypothecation Charge',
                'hsnCode' => '',
                'basic'   => floatval($sdv->hypothecationCharge),
                'subsidy' => 0,
                'tax'     => 0,
            ],
            [
                'key'     => 'hsrpCharge',
                'name'    => 'HSRP Charge',
                'hsnCode' => '',
                'basic'   => floatval($sdv->hsrpCharge),
                'subsidy' => 0,
                'tax'     => floatval($sdv->hsrpChargeTax),
            ],
        ];

        $currentDate = Carbon::now()->format('Y-m-d');

        $schemes = Scheme::leftJoin('models',     'models.id',     '=', 'scheme.modelsId')
            ->leftJoin('variant',    'variant.id',    '=', 'scheme.variantId')
            ->leftJoin('colour',     'colour.id',     '=', 'scheme.colourId')
            ->leftJoin('schemetype', 'schemetype.id', '=', 'scheme.schemetypeId')
            ->where('scheme.companyId', $companyId)
            ->whereRaw('FIND_IN_SET(?, scheme.modelsId)',  [$modelsId])
            ->whereRaw('FIND_IN_SET(?, scheme.variantId)', [$variantId])
            ->whereRaw('FIND_IN_SET(?, scheme.colourId)',  [$colourId])
            ->where('scheme.delete', 0)
            ->whereDate('scheme.fromDate', '<=', $currentDate)
            ->whereDate('scheme.toDate',   '>=', $currentDate)
            ->select(
                'scheme.*',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                'schemetype.schemeTypeName'
            )
            ->get();

        return response()->json([
            'breakdown' => $breakdown,
            'schemes'   => $schemes,
            'subsidy'   => $subsidy,
        ]);
    }

}