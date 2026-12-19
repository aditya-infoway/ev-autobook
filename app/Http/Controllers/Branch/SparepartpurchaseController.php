<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Payment;
use App\Models\Branch;
use App\Models\Sparepartitem;
use App\Models\Sparepartpurchase;
use App\Models\Sparepartpurchasedetails;
use App\Models\Sparepartpurchaseorder;
use App\Models\Sparepartpurchaseorderdetails;
use App\Models\Sparepartsales;
use App\Models\Sparepartsalesdetails;
use App\Models\UserCompany;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class SparepartpurchaseController extends Controller
{

    public function index()
    {
        // loads blade that contains datatable + modals
        return view('branch.purchase_spare_part_register'); // keep your blade name
    }

    public function add()
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        $usercompany = UserCompany::where('companyId', $companyId)->first();
        $billNo      = $this->sparePartPurchaseBillNoGenerate($companyId);

        // Sirf is branch ke invoices jinme abhi kuch purchase baaki hai
        $salesInvoiceList = Sparepartsales::where('companyId', $companyId)
            ->where('saleType', 'Branch')
            ->where('partyBranchId', $branchId)
            ->where('delete', 0)
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('sparepartsalesdetails as d')
                ->whereColumn('d.sparepartsalesId', 'sparepartsales.id')
                ->where('d.delete', 0)
                ->whereRaw('d.quantity > COALESCE((SELECT SUM(pd.quantity)
                                FROM sparepartpurchasedetails pd
                                WHERE pd.sparepartsalesdetailsId = d.id AND pd.`delete` = 0), 0)');
            })
            ->orderByDesc('id')
            ->get(['id', 'invoiceNo', 'date']);

        return view('branch.spare_part_purchase_entry', compact(
            'billNo', 'usercompany', 'salesInvoiceList'
        ));
    }

    public function salesInvoiceData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $sales = Sparepartsales::where('id', $request->sparepartsalesId)
            ->where('companyId', $companyId)
            ->where('saleType', 'Branch')
            ->where('partyBranchId', $branchId)
            ->where('delete', 0)
            ->first();

        if (!$sales) {
            return response()->json(['status' => false, 'message' => 'Sales invoice not found.'], 404);
        }

        $details = DB::table('sparepartsalesdetails as ssd')
            ->leftJoin('sparepartitem as ai', 'ssd.sparepartitemId', '=', 'ai.id')
            ->where('ssd.sparepartsalesId', $sales->id)
            ->where('ssd.companyId', $companyId)
            ->where('ssd.delete', 0)
            ->select([
                'ssd.id', 'ssd.sparepartitemId', 'ssd.itemType', 'ssd.quantity',
                'ssd.salesPrice', 'ssd.gstPercent',
                'ai.itemName', 'ai.codeNo', 'ai.HSNCode', 'ai.unit', 'ai.serialNotype',
                DB::raw("COALESCE((SELECT SUM(pd.quantity) FROM sparepartpurchasedetails pd
                        WHERE pd.sparepartsalesdetailsId = ssd.id AND pd.`delete` = 0), 0) as receivedQuantity"),
            ])
            ->get()
            ->map(function ($d) {
                $d->pendingQuantity = max(0, $d->quantity - $d->receivedQuantity);
                return $d;
            });

        return response()->json([
            'status' => true,
            'sameState' => ((float) $sales->igstAmount) <= 0,   // NEW
            'sparepartSales' => [
                'id'        => $sales->id,
                'invoiceNo' => $sales->invoiceNo,
                'date'      => $sales->date,
            ],
            'details' => $details,
        ]);
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');
        if (! $companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userCompany = UserCompany::where('companyId', $companyId)->first();
        $companyName = $userCompany->companyName;

        $draw   = (int)$request->input('draw', 1);
        $start  = max(0, (int)$request->input('start', 0));
        $length = max(1, (int)$request->input('length', 15));
        $search = trim($request->input('search.value', ''));

        // 1) TOTAL
        $total = DB::table('sparepartpurchase')
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->where('delete', 0)
            ->count();

        // 2) FILTERED COUNT
        $filteredQuery = DB::table('sparepartpurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('sparepartsales as so', 'p.sparepartsalesId', '=', 'so.id')
            ->where('p.companyId', $companyId)
            ->where('p.branchId', $branchId)
            ->where('p.delete', 0);

        $applySearch = function ($q) use ($search) {
            $q->where('ua.accountName', 'like', "%{$search}%")
            ->orWhere('so.invoiceNo', 'like', "%{$search}%")
            ->orWhere('p.terms', 'like', "%{$search}%")
            ->orWhere('p.billNo', 'like', "%{$search}%")
            ->orWhere('p.purchaseBillNo', 'like', "%{$search}%")
            ->orWhere('p.transportName', 'like', "%{$search}%")
            ->orWhere('p.mobileNo', 'like', "%{$search}%")
            ->orWhere('p.vehicalNo', 'like', "%{$search}%")
            ->orWhere('p.totalValue', 'like', "%{$search}%")
            ->orWhere('p.freightInsuranceOther', 'like', "%{$search}%")
            ->orWhere('p.cgstAmount', 'like', "%{$search}%")
            ->orWhere('p.sgstAmount', 'like', "%{$search}%")
            ->orWhere('p.igstAmount', 'like', "%{$search}%")
            ->orWhere('p.groundTotal', 'like', "%{$search}%");
        };

        if ($search !== '') {
            $filteredQuery->where($applySearch);
        }
        $recordsFiltered = $filteredQuery->count();

        // 3) DATA
        $dataQuery = DB::table('sparepartpurchase as p')
            ->leftJoin('useraccount as ua', 'p.useraccountId', '=', 'ua.id')
            ->leftJoin('sparepartsales as so', 'p.sparepartsalesId', '=', 'so.id')
            ->leftJoin('sparepartpurchasedetails as pd', function ($join) {
                $join->on('pd.sparepartpurchaseId', '=', 'p.id')
                    ->where('pd.delete', 0);
            })
            ->select([
                'p.id',
                'ua.accountName',
                'so.invoiceNo as orderNo',      // blade me same key 'orderNo' use hoti hai
                'p.type',
                'p.terms',
                'p.billNo',
                'p.purchaseBillNo',
                'p.totalValue',
                'p.freightInsuranceOther',
                'p.cgstAmount',
                'p.sgstAmount',
                'p.igstAmount',
                'p.transportName',
                'p.mobileNo',
                'p.vehicalNo',
                'p.groundTotal',
                'p.purchaseBillDocument',
                'p.gstPortalSubmission',
                'p.gstPortalSubmissionChanged',
                DB::raw('SUM(pd.quantity) as qtyTotal'),
                DB::raw('SUM(CASE WHEN pd.inWardStatus = 1 THEN 1 ELSE 0 END) as inwardedCount'),
                DB::raw("CASE WHEN SUM(CASE WHEN pd.inWardStatus = 0 THEN 1 ELSE 0 END) > 0
                            THEN 'Pending' ELSE 'Success' END as inWardStatusText"),
                DB::raw("DATE_FORMAT(p.date, '%d-%m-%Y') as date"),
            ])
            ->where('p.companyId', $companyId)
            ->where('p.branchId', $branchId)
            ->where('p.delete', 0)
            ->groupBy(
                'p.id', 'ua.accountName', 'so.invoiceNo', 'p.type', 'p.terms', 'p.billNo', 'p.purchaseBillNo',
                'p.freightInsuranceOther', 'p.cgstAmount', 'p.sgstAmount', 'p.igstAmount', 'p.groundTotal',
                'p.purchaseBillDocument', 'p.gstPortalSubmission', 'p.gstPortalSubmissionChanged', 'p.date',
                'p.transportName', 'p.mobileNo', 'p.vehicalNo', 'p.totalValue'
            );

        if ($search !== '') {
            $dataQuery->where($applySearch);
        }

        $orderIndex = $request->input('order.0.column');
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0 => 'p.id', 1 => 'ua.accountName', 2 => 'p.terms', 3 => 'p.billNo',
            4 => 'p.purchaseBillNo', 5 => 'p.groundTotal', 6 => 'p.groundTotal',
            7 => 'qtyTotal', 8 => 'p.freightInsuranceOther', 9 => 'p.cgstAmount',
            10 => 'p.sgstAmount', 11 => 'p.igstAmount', 12 => 'p.transportName',
            13 => 'p.mobileNo', 14 => 'p.vehicalNo', 15 => 'p.totalValue',
            16 => 'inWardStatusText',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'p.id';

        $rows = $dataQuery->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) use ($companyName) {
            return [
                'id' => $r->id,
                'encrypted_id' => Crypt::encryptString((string)$r->id),
                'accountName' => $r->accountName ?: $companyName,
                'orderNo' => $r->orderNo,
                'type' => $r->type,
                'terms' => $r->terms,
                'billNo' => $r->billNo,
                'purchaseBillNo' => $r->purchaseBillNo,
                'transportName' => $r->transportName,
                'mobileNo' => $r->mobileNo,
                'vehicalNo' => $r->vehicalNo,
                'groundTotal' => $r->groundTotal,
                'qtyTotal' => $r->qtyTotal,
                'status' => $r->inWardStatusText,
                'totalValue' => $r->totalValue,
                'freightInsuranceOther' => $r->freightInsuranceOther,
                'cgstAmount' => $r->cgstAmount,
                'sgstAmount' => $r->sgstAmount,
                'igstAmount' => $r->igstAmount,
                'date' => $r->date,
                'branchName' => $companyName,
                'purchaseBillDocument' => $r->purchaseBillDocument,
                'gstPortalSubmission' => $r->gstPortalSubmission,
                'gstPortalSubmissionChanged' => (int) $r->gstPortalSubmissionChanged,
                'canEdit' => ((int) $r->inwardedCount === 0),
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId     = Session::get('company_id');
            $companyyearId = Session::get('companyyearId');
            $branchId      = Session::get('branchId');
            if (!$companyId || !$branchId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            // 1. VALIDATION
            $request->validate([
                'sparepartsalesId'                => 'required|integer',
                'terms'                           => 'required|in:Credit,Cash,Bank',
                // 'useraccountId'                   => 'required|integer',
                'purchaseBillNo'                  => 'required|string|max:100',
                'purchaseDate'                    => 'required|date_format:d-m-Y',
                'items'                           => 'required|array|min:1',
                'items.*.sparepartitemId'         => 'required|integer',
                'items.*.sparepartsalesdetailsId' => 'required|integer',
                'items.*.quantity'                => 'required|numeric|min:0.01',
                'items.*.purchasePrice'           => 'required|numeric|min:0',
                'items.*.gstPercent'              => 'required|numeric|min:0',
                'items.*.netAmount'               => 'required|numeric|min:0',
                'items.*.otherChargesPercentage'  => 'nullable|numeric',
                'items.*.otherChargesAmount'      => 'nullable|numeric',
                'items.*.gstAmount'               => 'nullable|numeric',
                'items.*.serialNo'                => 'nullable|string|max:100',
            ]);

            // 2. DATES + FILE
            $purchaseDate = Carbon::createFromFormat('d-m-Y', $request->purchaseDate)->format('Y-m-d');

            $dueDate = null;
            if ($request->terms === 'Credit' && $request->filled('dueDate')) {
                $dueDate = Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d');
            }

            $documentPath = null;
            if ($request->hasFile('purchaseBillDocument')) {
                $file     = $request->file('purchaseBillDocument');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('upload/spare_part_purchase');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $fileName);
                $documentPath = 'upload/spare_part_purchase/' . $fileName;
            }

            // Sales invoice sirf isi branch ka hona chahiye
            $soId = (int) $request->sparepartsalesId;
            $so = Sparepartsales::where('id', $soId)
                ->where('companyId', $companyId)
                ->where('saleType', 'Branch')
                ->where('partyBranchId', $branchId)
                ->where('delete', 0)
                ->first();
            if (!$so) throw new Exception('Sales invoice not found for this branch.');

            // 3. MAIN PURCHASE
            $purchase = Sparepartpurchase::create([
                'companyId'                => $companyId,
                'companyyearId'            => $companyyearId,
                'type'                     => 'Sales Invoice',
                'sparepartpurchaseorderId' => 0,
                'sparepartsalesId'         => $soId,
                'date'                     => date('Y-m-d'),
                'terms'                    => $request->terms,
                'useraccountId'            => 0,
                'billNo'                   => $request->billNo,
                'purchaseBillNo'           => $request->purchaseBillNo,
                'purchaseDate'             => $purchaseDate,
                'branchId'                 => $branchId,
                'dueDate'                  => $dueDate,
                'narration'                => $request->narration,
                'freightCharge'            => $request->freightCharge         ?? 0,
                'insurance'                => $request->insurance             ?? 0,
                'otherCharge'              => $request->otherCharge           ?? 0,
                'totalValue'               => $request->totalValue            ?? 0,
                'freightInsuranceOther'    => $request->freightInsuranceOther ?? 0,
                'newTaxbleValue'           => $request->newTaxbleValue        ?? 0,
                'gstAmount'                => $request->gstAmount             ?? 0,
                'cgstAmount'               => $request->cgstAmount            ?? 0,
                'sgstAmount'               => $request->sgstAmount            ?? 0,
                'igstAmount'               => $request->igstAmount            ?? 0,
                'actualGroundTotal'        => $request->actualGroundTotal     ?? 0,
                'groundTotal'              => $request->groundTotal           ?? 0,
                'purchaseBillDocument'     => $documentPath,
            ]);

            // 4. ITEMS
            $soReceived  = [];   // [salesDetailId => qty is bill me]
            $soItemMap   = [];   // [salesDetailId => itemId]
            $seenSerials = [];

            foreach ($request->items as $row) {
                $qty                    = floatval($row['quantity']);
                $purchesePrice          = floatval($row['purchasePrice']);
                $gstPercent             = floatval($row['gstPercent']);
                $netAmount              = floatval($row['netAmount']);
                $otherChargesPercentage = floatval($row['otherChargesPercentage'] ?? 0);
                $otherChargesAmount     = floatval($row['otherChargesAmount'] ?? 0);
                $gstAmount              = floatval($row['gstAmount'] ?? 0);
                $finalNetAmount         = floatval($row['finalNetAmount'] ?? $row['netAmount'] ?? 0);

                $item = Sparepartitem::where('id', $row['sparepartitemId'])
                    ->where('companyId', $companyId)->where('delete', false)->first();
                if (!$item) throw new Exception('Item not found.');

                // Serial check
                $serialNo = trim((string)($row['serialNo'] ?? ''));
                if ($item->serialNotype === 'Yes') {
                    if ($serialNo === '') {
                        throw new Exception("Serial number is required for item: {$item->itemName}");
                    }
                    if ($qty != 1) {
                        throw new Exception("Quantity must be 1 for serial item: {$item->itemName}");
                    }
                    $k = $item->id . '|' . strtolower($serialNo);
                    if (isset($seenSerials[$k])) {
                        throw new Exception("Duplicate serial number {$serialNo} for item: {$item->itemName}");
                    }
                    $seenSerials[$k] = true;

                    $exists = Sparepartpurchasedetails::where('companyId', $companyId)
                        ->where('sparepartitemId', $item->id)
                        ->where('serialNo', $serialNo)
                        ->where('delete', 0)->exists();
                    if ($exists) {
                        throw new Exception("Serial number {$serialNo} already exists for item: {$item->itemName}");
                    }
                } else {
                    $serialNo = null;
                }

                // Sales invoice item link
                $salesDetailId = (int) $row['sparepartsalesdetailsId'];
                $soReceived[$salesDetailId] = ($soReceived[$salesDetailId] ?? 0) + $qty;
                $soItemMap[$salesDetailId]  = $item->id;

                Sparepartpurchasedetails::create([
                    'companyId'                       => $companyId,
                    'sparepartpurchaseId'             => $purchase->id,
                    'sparepartitemId'                 => $item->id,
                    'sparepartpurchaseorderdetailsId' => 0,
                    'sparepartsalesdetailsId'         => $salesDetailId,
                    'serialNo'                        => $serialNo,
                    'quantity'                        => $qty,
                    'currentStock'                    => $qty,
                    'purchesePrice'                   => $purchesePrice,
                    'salesPrice'                      => $item->salesPrice ?? 0,
                    'netAmount'                       => $netAmount,
                    'gstPercent'                      => $gstPercent,
                    'otherChargesPercentage'          => $otherChargesPercentage,
                    'otherChargesAmount'              => $otherChargesAmount,
                    'gstAmount'                       => $gstAmount,
                    'finalNetAmount'                  => $finalNetAmount,
                ]);
            }

            // 4.1 Sales invoice qty verify (lock ke saath)
            foreach ($soReceived as $sdId => $recvQty) {
                $sd = Sparepartsalesdetails::where('id', $sdId)
                    ->where('sparepartsalesId', $soId)
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->lockForUpdate()->first();

                if (!$sd || (int)$sd->sparepartitemId !== (int)$soItemMap[$sdId]) {
                    throw new Exception('Invalid sales invoice item.');
                }

                $already = (float) Sparepartpurchasedetails::where('sparepartsalesdetailsId', $sdId)
                    ->where('sparepartpurchaseId', '!=', $purchase->id)
                    ->where('delete', 0)->sum('quantity');

                $pending = $sd->quantity - $already;
                if ($recvQty > $pending + 0.0001) {
                    throw new Exception("Quantity exceeds pending quantity ({$pending}) of sales invoice item.");
                }
            }

            // 5. PAYMENT (party = company, isliye party ka useraccount balance update nahi)
            $terms = $request->terms;

            // Cash/Bank me account sirf isi branch ka hona chahiye
            $payAccount = null;
            if (in_array($terms, ['Cash', 'Bank'])) {
                if (!$request->accountId) {
                    throw new Exception('Please select account.');
                }

                $payAccount = Useraccount::where('id', $request->accountId)
                    ->where('companyId', $companyId)
                    ->where('groupId', $terms === 'Cash' ? 4 : 1)
                    ->where('createdType', 'Branch')
                    ->where('createdBy', $branchId)
                    ->where('delete', false)
                    ->lockForUpdate()
                    ->first();

                if (!$payAccount) {
                    throw new Exception('Selected account is not valid for this branch.');
                }
            }

            $base = [
                'companyId'           => $companyId,
                'companyyearId'       => $companyyearId,
                'branchId'            => $branchId,
                'branchType'          => 'Branch',
                'addType'             => Session::get('app_mode'),
                'sparepartpurchaseId' => $purchase->id,
                'date'                => date('Y-m-d'),
                'useraccountId'       => 0,
                'managePayment'       => 'SPARE PART PURCHASE',
                'amount'              => $request->groundTotal,
                'createdBy'           => $branchId,
                'createdType'         => 'Branch',
                'verifyStatus'        => 'Verified',   // Branch entry = direct verified
            ];

            if ($terms == 'Credit') {
                Payment::create($base + [
                    'unicode' => '-', 'voucherType' => 'SPARE PART PURCHASE',
                    'paymentCollectedByModules' => 'SP.PUR', 'paymentType' => 'CREDIT',
                ]);

            } elseif ($terms == 'Cash') {
                Payment::create($base + [
                    'unicode' => '-', 'voucherType' => 'SPARE PART PURCHASE',
                    'paymentCollectedByModules' => 'SP.PUR', 'paymentType' => 'CASH',
                ]);
                Payment::create($base + [
                    'unicode' => $this->generateCashPaymentCode($companyId),
                    'voucherType' => 'CASH PAYMENT', 'paymentCollectedByModules' => 'PCP',
                    'paymentType' => 'CASH', 'mode' => 'CASH',
                    'accountId' => $request->accountId,
                ]);

                // Payment = paisa bahar gaya, isliye cash account CR
                $payAccount->updateBalance($request->groundTotal, 'CR');

            } elseif ($terms == 'Bank') {
                $chequeDate      = $request->chequeDate      ? Carbon::createFromFormat('d-m-Y', $request->chequeDate)->format('Y-m-d')      : null;
                $chequeClearDate = $request->chequeClearDate ? Carbon::createFromFormat('d-m-Y', $request->chequeClearDate)->format('Y-m-d') : null;

                Payment::create($base + [
                    'unicode' => '-', 'voucherType' => 'SPARE PART PURCHASE',
                    'paymentCollectedByModules' => 'SP.PUR', 'paymentType' => 'BANK',
                ]);
                Payment::create($base + [
                    'unicode' => $this->generateBankPaymentCode($companyId),
                    'voucherType' => 'BANK PAYMENT', 'paymentCollectedByModules' => 'PBP',
                    'paymentType' => 'BANK', 'accountId' => $request->accountId,
                    'mode' => $request->mode, 'chequeNo' => $request->chequeNo,
                    'chequeDate' => $chequeDate, 'chequeClearDate' => $chequeClearDate,
                    'narration' => $request->bankNarration,
                ]);

                // Payment = paisa bahar gaya, isliye bank account CR
                $payAccount->updateBalance($request->groundTotal, 'CR');
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare Part purchase saved successfully!',
                'id'      => $purchase->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json([
                'status' => false, 'message' => 'Validation failed.', 'errors' => $ve->errors(),
            ], 422);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function purchaseHasInwarded(int $purchaseId, int $companyId): bool
    {
        return Sparepartpurchasedetails::where('companyId', $companyId)
            ->where('sparepartpurchaseId', $purchaseId)
            ->where('delete', 0)
            ->where('inWardStatus', 1)
            ->exists();
    }

    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        $purchase = Sparepartpurchase::where('id', $id)
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->where('delete', 0)
            ->firstOrFail();

        if ($this->purchaseHasInwarded($id, $companyId)) {
            return redirect()->route('branch.purchase-spare-part-register')
                ->with('error', 'Inward ho chuka hai, ab edit nahi kar sakte.');
        }

        $details = Sparepartpurchasedetails::leftJoin('sparepartitem', 'sparepartitem.id', '=', 'sparepartpurchasedetails.sparepartitemId')
            ->where('sparepartpurchasedetails.sparepartpurchaseId', $id)
            ->where('sparepartpurchasedetails.companyId', $companyId)
            ->where('sparepartpurchasedetails.delete', 0)
            ->select([
                'sparepartpurchasedetails.*',
                'sparepartitem.itemName', 'sparepartitem.codeNo',
                'sparepartitem.HSNCode', 'sparepartitem.unit',
                'sparepartitem.serialNotype',
            ])
            ->get();

        $payment = Payment::where('sparepartpurchaseId', $id)
            ->where('companyId', $companyId)
            ->orderBy('id', 'desc')->first();

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        return view('branch.spare_part_purchase_edit', compact('purchase', 'details', 'payment', 'usercompany'));
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $companyId = Session::get('company_id');
            $branchId  = Session::get('branchId');
            if (!$companyId || !$branchId) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            $request->validate([
                'purchaseId'                      => 'required|integer',
                'purchaseBillNo'                  => 'required|string|max:100',
                'purchaseDate'                    => 'required|date_format:d-m-Y',
                'groundTotal'                     => 'required|numeric|min:0',
                'items'                           => 'required|array|min:1',
                'items.*.sparepartitemId'         => 'required|integer',
                'items.*.sparepartsalesdetailsId' => 'required|integer',
                'items.*.quantity'                => 'required|numeric|min:0.01',
                'items.*.purchasePrice'           => 'required|numeric|min:0',
                'items.*.gstPercent'              => 'required|numeric|min:0',
                'items.*.netAmount'               => 'required|numeric|min:0',
                'items.*.serialNo'                => 'nullable|string|max:100',
                'items.*.purchasedetailsId'       => 'nullable|integer',
            ]);

            $purchase = Sparepartpurchase::where('id', $request->purchaseId)
                ->where('companyId', $companyId)
                ->where('branchId', $branchId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->firstOrFail();

            // ---------- MAIN CONDITION ----------
            if ($this->purchaseHasInwarded($purchase->id, $companyId)) {
                throw new Exception('Inward ho chuka hai, ab edit nahi kar sakte.');
            }

            $soId = (int) $purchase->sparepartsalesId;

            // ---------- PAYMENT + ACCOUNT BALANCE ----------
            $difference = (float) $request->groundTotal - (float) $purchase->groundTotal;

            Payment::where('sparepartpurchaseId', $purchase->id)
                ->where('managePayment', 'SPARE PART PURCHASE')
                ->update(['amount' => (float) $request->groundTotal]);

            if (in_array($purchase->terms, ['Cash', 'Bank']) && $difference != 0) {
                $paymentRecord = Payment::where('sparepartpurchaseId', $purchase->id)
                    ->where('managePayment', 'SPARE PART PURCHASE')
                    ->whereIn('paymentType', ['CASH', 'BANK'])
                    ->whereNotNull('accountId')
                    ->latest()->first();

                if (!$paymentRecord) {
                    throw new Exception('Payment record not found for Cash/Bank');
                }

                $account = Useraccount::where('id', $paymentRecord->accountId)
                    ->where('companyId', $companyId)
                    ->where('createdType', 'Branch')
                    ->where('createdBy', $branchId)
                    ->lockForUpdate()
                    ->first();

                if (!$account) {
                    throw new Exception('Payment account not valid for this branch.');
                }

                // store me paisa bahar gaya = CR, isliye badhne par CR, ghatne par DR
                $account->updateBalance(abs($difference), $difference > 0 ? 'CR' : 'DR');
            }

            // ---------- MAIN PURCHASE UPDATE ----------
            $purchaseDate = Carbon::createFromFormat('d-m-Y', $request->purchaseDate)->format('Y-m-d');
            $dueDate = ($purchase->terms === 'Credit' && $request->filled('dueDate'))
                ? Carbon::createFromFormat('d-m-Y', $request->dueDate)->format('Y-m-d') : null;

            $documentPath = $purchase->purchaseBillDocument;
            if ($request->hasFile('purchaseBillDocument')) {
                $file = $request->file('purchaseBillDocument');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $dest = public_path('upload/spare_part_purchase');
                if (!file_exists($dest)) mkdir($dest, 0755, true);
                $file->move($dest, $fileName);
                $documentPath = 'upload/spare_part_purchase/' . $fileName;
            }

            $purchase->update([
                'purchaseBillNo'        => $request->purchaseBillNo,
                'purchaseDate'          => $purchaseDate,
                'dueDate'               => $dueDate,
                'narration'             => $request->narration,
                'freightCharge'         => $request->freightCharge ?? 0,
                'insurance'             => $request->insurance ?? 0,
                'otherCharge'           => $request->otherCharge ?? 0,
                'totalValue'            => $request->totalValue ?? 0,
                'freightInsuranceOther' => $request->freightInsuranceOther ?? 0,
                'newTaxbleValue'        => $request->newTaxbleValue ?? 0,
                'gstAmount'             => $request->gstAmount ?? 0,
                'cgstAmount'            => $request->cgstAmount ?? 0,
                'sgstAmount'            => $request->sgstAmount ?? 0,
                'igstAmount'            => $request->igstAmount ?? 0,
                'actualGroundTotal'     => $request->actualGroundTotal ?? 0,
                'groundTotal'           => $request->groundTotal ?? 0,
                'purchaseBillDocument'  => $documentPath,
            ]);

            // ---------- DETAILS SYNC ----------
            $oldDetails = Sparepartpurchasedetails::where('sparepartpurchaseId', $purchase->id)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $incomingIds = collect($request->items)->pluck('purchasedetailsId')
                ->filter()->map(fn ($v) => (int) $v)->toArray();

            // hata di gayi rows (sab inWardStatus = 0 hain, isliye safe)
            Sparepartpurchasedetails::where('sparepartpurchaseId', $purchase->id)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->whereNotIn('id', $incomingIds)
                ->update(['delete' => 1]);

            $soReceived  = [];
            $soItemMap   = [];
            $seenSerials = [];

            foreach ($request->items as $row) {
                $qty   = floatval($row['quantity']);
                $price = floatval($row['purchasePrice']);

                $item = Sparepartitem::where('id', $row['sparepartitemId'])
                    ->where('companyId', $companyId)->where('delete', false)->first();
                if (!$item) throw new Exception('Item not found.');

                $detailId = !empty($row['purchasedetailsId']) ? (int) $row['purchasedetailsId'] : null;
                if ($detailId && !$oldDetails->has($detailId)) {
                    throw new Exception('Invalid purchase detail.');
                }

                // serial check
                $serialNo = trim((string) ($row['serialNo'] ?? ''));
                if ($item->serialNotype === 'Yes') {
                    if ($serialNo === '') throw new Exception("Serial number is required for item: {$item->itemName}");
                    if ($qty != 1)        throw new Exception("Quantity must be 1 for serial item: {$item->itemName}");

                    $k = $item->id . '|' . strtolower($serialNo);
                    if (isset($seenSerials[$k])) throw new Exception("Duplicate serial number {$serialNo} for item: {$item->itemName}");
                    $seenSerials[$k] = true;

                    $exists = Sparepartpurchasedetails::where('companyId', $companyId)
                        ->where('sparepartitemId', $item->id)
                        ->where('serialNo', $serialNo)
                        ->where('delete', 0)
                        ->when($detailId, fn ($q) => $q->where('id', '!=', $detailId))
                        ->exists();
                    if ($exists) throw new Exception("Serial number {$serialNo} already exists for item: {$item->itemName}");
                } else {
                    $serialNo = null;
                }

                $salesDetailId = (int) $row['sparepartsalesdetailsId'];
                $soReceived[$salesDetailId] = ($soReceived[$salesDetailId] ?? 0) + $qty;
                $soItemMap[$salesDetailId]  = $item->id;

                $data = [
                    'companyId'                       => $companyId,
                    'sparepartpurchaseId'             => $purchase->id,
                    'sparepartitemId'                 => $item->id,
                    'sparepartpurchaseorderdetailsId' => 0,
                    'sparepartsalesdetailsId'         => $salesDetailId,
                    'serialNo'                        => $serialNo,
                    'quantity'                        => $qty,
                    'currentStock'                    => $qty,
                    'purchesePrice'                   => $price,
                    'netAmount'                       => floatval($row['netAmount']),
                    'gstPercent'                      => floatval($row['gstPercent']),
                    'otherChargesPercentage'          => floatval($row['otherChargesPercentage'] ?? 0),
                    'otherChargesAmount'              => floatval($row['otherChargesAmount'] ?? 0),
                    'gstAmount'                       => floatval($row['gstAmount'] ?? 0),
                    'finalNetAmount'                  => floatval($row['finalNetAmount'] ?? $row['netAmount'] ?? 0),
                ];

                if ($detailId) {
                    $oldDetails[$detailId]->update($data);
                } else {
                    $data['salesPrice'] = $item->salesPrice ?? 0;
                    Sparepartpurchasedetails::create($data);
                }
            }

            // ---------- SALES INVOICE QTY VERIFY (store jaisa) ----------
            foreach ($soReceived as $sdId => $recvQty) {
                $sd = Sparepartsalesdetails::where('id', $sdId)
                    ->where('sparepartsalesId', $soId)
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->lockForUpdate()->first();

                if (!$sd || (int) $sd->sparepartitemId !== (int) $soItemMap[$sdId]) {
                    throw new Exception('Invalid sales invoice item.');
                }

                $already = (float) Sparepartpurchasedetails::where('sparepartsalesdetailsId', $sdId)
                    ->where('sparepartpurchaseId', '!=', $purchase->id)
                    ->where('delete', 0)->sum('quantity');

                $pending = $sd->quantity - $already;
                if ($recvQty > $pending + 0.0001) {
                    throw new Exception("Quantity exceeds pending quantity ({$pending}) of sales invoice item.");
                }
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Spare part purchase updated successfully!',
                'id'      => $purchase->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Validation failed.', 'errors' => $ve->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function purchaseItemView($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $branchId  = Session::get('branchId');

        $purchase = Sparepartpurchase::where('id', $id)
            ->where('companyId', $companyId)
            ->where('branchId', $branchId)
            ->first();

        if (!$purchase) abort(404);

        $details = Sparepartpurchasedetails::leftJoin('sparepartitem', 'sparepartitem.id', '=', 'sparepartpurchasedetails.sparepartitemId')
            ->leftJoin('parttype', 'sparepartitem.parttypeId', '=', 'parttype.id')
            ->leftJoin('sparepartbrand', 'sparepartitem.sparepartbrandId', '=', 'sparepartbrand.id')
            ->where('sparepartpurchasedetails.sparepartpurchaseId', $id)
            ->where('sparepartpurchasedetails.companyId', $companyId)
            ->where('sparepartpurchasedetails.delete', 0)
            ->select([
                'sparepartpurchasedetails.id',
                'sparepartitem.itemName', 'sparepartitem.codeNo', 'sparepartitem.HSNCode',
                'sparepartitem.unit', 'sparepartitem.listofGroup',
                'parttype.partTypeName', 'sparepartbrand.brandName',
                'sparepartpurchasedetails.serialNo', 'sparepartpurchasedetails.quantity',
                'sparepartpurchasedetails.gstPercent', 'sparepartpurchasedetails.purchesePrice',
                'sparepartpurchasedetails.netAmount', 'sparepartpurchasedetails.inWardStatus',
            ])
            ->get();

        return view('branch.spare_part_purchase_item', compact('details', 'purchase'));
    }

    public function updateTransportDetails(Request $request)
    {
        $request->validate([
            'sparepartpurchaseId' => 'required|integer',
            'transportName' => 'nullable|string|max:255',
            'mobileNo'   => 'nullable|string|max:20',
        ]);

        $companyId = Session::get('company_id');

        $purchase = Sparepartpurchase::where('id', $request->sparepartpurchaseId)
                    ->where('companyId', $companyId)
                    ->first();

        if (!$purchase) {
            return response()->json(['error' => 'Purchase not found'], 404);
        }

        $purchase->transportName = $request->transportName;
        $purchase->mobileNo   = $request->mobileNo;
        $purchase->vehicalNo  = $request->vehicalNo;
        $purchase->save();

        return response()->json(['success' => 'Transport details updated successfully']);
    }

    public function purchaseDetailsUpdate(Request $request, $id)
    {
        // Load purchase detail + item code from sparepartitem table
        $detail = DB::table('sparepartpurchasedetails as p')
            ->leftJoin('sparepartitem as ai', 'p.sparepartitemId', '=', 'ai.id')
            ->where('p.id', $id)
            ->select('p.*', 'ai.codeNo as actualItemCode')
            ->first();

        if (!$detail) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        // Compare item codes
        $itemMismatch = strcasecmp(trim($request->itemCode), trim($detail->actualItemCode)) !== 0;

        if ($itemMismatch) {
            return response()->json([
                'errors' => [
                    'itemCode' => ['Item Code does not match saved record.']
                ]
            ], 422);
        }
        
        $detail = Sparepartpurchasedetails::findOrFail($id);

        // -----------------------------------------------------------------
        // 3. Prepare data for DB (camel → snake case)
        // -----------------------------------------------------------------
        $data = [
            'inWardDate'     =>  Carbon::today()->toDateString(),
            'inWardTime'     => Carbon::now()->format('H:i:s'),
            'inWardStatus'   => 1,
        ];

        // -----------------------------------------------------------------
        // 4. Save
        // -----------------------------------------------------------------
        $detail->update($data);

        return response()->json([
            'success' => 'Purchase details updated successfully.'
        ], 200);
    }

    public function updateGstPortalSubmission(Request $request)
    {
        $request->validate([
            'id'    => 'required|string',
            'value' => 'required|in:Yes,No',
        ], [
            'id.required'    => 'Purchase ID is required.',
            'value.required' => 'Please select Yes or No.',
            'value.in'       => 'GST Portal Submission must be Yes or No.',
        ]);

        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }

        try {
            $id = (int) Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid ID'], 404);
        }

        // Atomic update: only updates if it has never been changed before
        $affected = Sparepartpurchase::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('gstPortalSubmissionChanged', 0)
            ->update([
                'gstPortalSubmission'        => $request->value,
                'gstPortalSubmissionChanged' => 1,
            ]);

        if ($affected === 0) {
            return response()->json([
                'status'  => false,
                'message' => 'GST Portal Submission has already been changed once and cannot be changed again.',
            ], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => 'GST Portal Submission updated successfully!',
            'value'   => $request->value,
        ]);
    }

    public function checkCode($id, $code)
    {
        $item = DB::table('sparepartpurchasedetails as p')
            ->leftJoin('sparepartitem as ai', 'p.sparepartitemId', '=', 'ai.id')
            ->where('ai.codeNo', $code)
            ->where('p.id', $id)
            ->select(
                'p.id',
                'ai.codeNo',
                'ai.itemName',
                'ai.HSNCode',
                'ai.unit',
                'p.purchesePrice',
                'p.quantity',
                'p.gstPercent as taxSlab',
                'p.netAmount'
            )
            ->first();

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Item code not found'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'itemName'      => $item->itemName,
                'HSNCode'       => $item->HSNCode,
                'unit'          => $item->unit,
                'purchesePrice' => $item->purchesePrice,
                'quantity'      => $item->quantity,
                'taxSlab'       => $item->taxSlab,
                'netAmount'     => $item->netAmount,
            ]
        ]);
    }

    public function sparePartStockReport()
    {
        return view('branch.spare_part_stock_report');
    }

    public function sparePartStockReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = (int) Session::get('branchId');
        if (!$companyId || !$branchId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw     = (int) $request->input('draw', 1);
        $start    = (int) $request->input('start', 0);
        $length   = (int) $request->input('length', 10);
        $search   = $request->input('search.value', '');
        $category = $request->input('category', '');   // '', 'Part', 'Accessories'

        // IN = is branch ki purchase (inward ho chuki)
        $inSub = DB::table('sparepartpurchasedetails as spd')
            ->join('sparepartpurchase as sp', 'sp.id', '=', 'spd.sparepartpurchaseId')
            ->where('spd.companyId', $companyId)
            ->where('spd.delete', 0)
            ->where('spd.inWardStatus', 1)
            ->where('sp.delete', 0)
            ->where('sp.branchId', $branchId)
            ->groupBy('spd.sparepartitemId')
            ->select(['spd.sparepartitemId', DB::raw('SUM(spd.quantity) as qtyIn')]);

        // OUT = is branch ki sale
        $outSub = DB::table('sparepartsalesdetails as ssd')
            ->join('sparepartsales as ss', 'ss.id', '=', 'ssd.sparepartsalesId')
            ->where('ssd.companyId', $companyId)
            ->where('ssd.delete', 0)
            ->where('ss.delete', 0)
            ->tap(fn ($q) => $this->applySalesLocation($q, $branchId))
            ->groupBy('ssd.sparepartitemId')
            ->select(['ssd.sparepartitemId', DB::raw('SUM(ssd.quantity) as qtyOut')]);

        $baseQuery = DB::table('sparepartitem as ai')
            ->leftJoin('parttype as pt', 'ai.parttypeId', '=', 'pt.id')
            ->leftJoin('sparepartbrand as spb', 'ai.sparepartbrandId', '=', 'spb.id')
            ->leftJoinSub($inSub, 'pin', fn ($j) => $j->on('pin.sparepartitemId', '=', 'ai.id'))
            ->leftJoinSub($outSub, 'pout', fn ($j) => $j->on('pout.sparepartitemId', '=', 'ai.id'))
            ->where('ai.companyId', $companyId)
            ->where('ai.delete', 0)
            // sirf wahi items jinki is branch me koi movement hui hai
            ->whereRaw('(pin.sparepartitemId IS NOT NULL OR pout.sparepartitemId IS NOT NULL)')
            ->select([
                'ai.id',
                'ai.itemCategory',
                'ai.itemName',
                'ai.itemImage',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.unit',
                'ai.listofGroup',
                'pt.partTypeName',
                'spb.brandName',
                DB::raw('(COALESCE(pin.qtyIn,0) - COALESCE(pout.qtyOut,0)) as totalStock'),
            ]);

        if (in_array($category, ['Part', 'Accessories'], true)) {
            $baseQuery->where('ai.itemCategory', $category);
        }

        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('ai.itemName', 'like', "%{$search}%")
                ->orWhere('ai.HSNCode', 'like', "%{$search}%")
                ->orWhere('ai.unit', 'like', "%{$search}%")
                ->orWhere('ai.itemCategory', 'like', "%{$search}%")
                ->orWhere('ai.codeNo', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $data = $baseQuery
            ->orderBy('ai.itemName', 'asc')
            ->skip($start)
            ->take($length)
            ->get();

        foreach ($data as $row) {
            $row->totalStock  = (float) $row->totalStock + 0;
            $row->encryptedId = Crypt::encryptString((string) $row->id);
            $row->itemImage = $row->itemImage ? asset($row->itemImage) : '';
        }

        // total = is branch ke items (category filter ke saath)
        $recordsTotal = (clone $baseQuery)->reorder()->count();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    
    // ---------------- ITEM DETAILS (LEDGER) PAGE ----------------
    public function sparePartItemDetails($encryptedId)
    {
        try {
            $sparepartitemId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }
 
        $companyId = Session::get('company_id');
 
        $itemDetails = DB::table('sparepartitem')
            ->where('id', $sparepartitemId)
            ->where('companyId', $companyId)
            ->first(['id', 'itemName', 'codeNo', 'HSNCode', 'unit', 'itemCategory']);
 
        if (!$itemDetails) {
            abort(404, 'Item not found');
        }
 
        return view('branch.spare_part_stock_report_details', compact('itemDetails', 'sparepartitemId'));
    }
 
    // ---------------- ITEM DETAILS (LEDGER) DATA ----------------
    public function sparePartStockReportDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = (int) Session::get('branchId');
        if (!$companyId || !$branchId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $sparepartitemId = $request->sparepartitemId;
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 25);
        $draw   = (int) $request->input('draw', 1);

        if (!$sparepartitemId) {
            return response()->json(['error' => 'Item id required'], 422);
        }

        // 1) PURCHASE (is branch ki)
        $purchase = DB::table('sparepartpurchasedetails as spd')
            ->join('sparepartpurchase as sp', 'sp.id', '=', 'spd.sparepartpurchaseId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'sp.useraccountId')
            ->where('spd.sparepartitemId', $sparepartitemId)
            ->where('spd.companyId', $companyId)
            ->where('spd.inWardStatus', 1)
            ->where('spd.delete', 0)
            ->where('sp.delete', 0)
            ->where('sp.branchId', $branchId)
            ->select([
                DB::raw("DATE(sp.date) as entryDate"),
                DB::raw("'Purchase' as type"),
                DB::raw("COALESCE(ua.accountName, '-') as partyName"),
                DB::raw("COALESCE(sp.billNo, '-') as billNo"),
                DB::raw("NULL as itemType"),
                DB::raw("spd.quantity as qtyIn"),
                DB::raw("0 as qtyOut"),
                DB::raw("spd.finalNetAmount as billAmount"),
                DB::raw("spd.id as rowId"),
            ]);

        // 2) SALE (is branch ki)
        $sales = DB::table('sparepartsalesdetails as ssd')
            ->join('sparepartsales as ss', 'ss.id', '=', 'ssd.sparepartsalesId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'ss.useraccountId')
            ->where('ssd.sparepartitemId', $sparepartitemId)
            ->where('ssd.companyId', $companyId)
            ->where('ssd.delete', 0)
            ->where('ss.delete', 0)
            ->tap(fn ($q) => $this->applySalesLocation($q, $branchId))
            ->select([
                DB::raw("DATE(ss.date) as entryDate"),
                DB::raw("'Sale' as type"),
                DB::raw("COALESCE(ua.accountName, '-') as partyName"),
                DB::raw("COALESCE(ss.invoiceNo, '-') as billNo"),
                DB::raw("ssd.itemType as itemType"),
                DB::raw("0 as qtyIn"),
                DB::raw("ssd.quantity as qtyOut"),
                DB::raw("ssd.finalNetAmount as billAmount"),
                DB::raw("ssd.id as rowId"),
            ]);

        $union = $purchase->unionAll($sales);

        $allRows = DB::query()
            ->fromSub($union, 'entries')
            ->orderBy('entryDate', 'asc')
            ->orderByRaw("FIELD(type, 'Purchase', 'Sale')")
            ->orderBy('rowId', 'asc')
            ->get();

        $runningBalance = 0;
        $formatted      = [];
        $totalPurchased = 0;
        $totalSold      = 0;
        $totalFree = $totalPaid = $totalWarranty = 0;

        foreach ($allRows as $row) {
            $runningBalance += ($row->qtyIn - $row->qtyOut);
            $totalPurchased += $row->qtyIn;
            $totalSold      += $row->qtyOut;

            $freeQty = $paidQty = $warrantyQty = 0;
            if ($row->type === 'Sale' && $row->qtyOut > 0) {
                $t = strtolower(trim((string) $row->itemType));
                if ($t === 'free')         $freeQty     = $row->qtyOut;
                elseif ($t === 'paid')     $paidQty     = $row->qtyOut;
                elseif ($t === 'warranty') $warrantyQty = $row->qtyOut;
            }
            $totalFree     += $freeQty;
            $totalPaid     += $paidQty;
            $totalWarranty += $warrantyQty;

            $qtySigned = $row->qtyIn > 0
                ? '+' . number_format($row->qtyIn, 2)
                : '-' . number_format($row->qtyOut, 2);

            $formatted[] = [
                'date'         => Carbon::parse($row->entryDate)->format('d-m-Y'),
                'type'         => $row->type,
                'partyName'    => $row->partyName,
                'billNo'       => $row->billNo,
                'freeQty'      => $freeQty     > 0 ? number_format($freeQty, 2)     : '—',
                'paidQty'      => $paidQty     > 0 ? number_format($paidQty, 2)     : '—',
                'warrantyQty'  => $warrantyQty > 0 ? number_format($warrantyQty, 2) : '—',
                'qty'          => $qtySigned,
                'qtyPositive'  => $row->qtyIn > 0,
                'billAmount'   => $row->billAmount > 0 ? number_format($row->billAmount, 2) : '—',
                'currentStock' => number_format($runningBalance, 2),
            ];
        }

        $recordsFiltered = count($formatted);

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => count($allRows),
            'recordsFiltered' => $recordsFiltered,
            'data'            => array_slice($formatted, $start, $length),
            'openingStock'    => number_format(0, 2),   // branch me opening stock nahi hota
            'totalPurchased'  => number_format($totalPurchased, 2),
            'totalSold'       => number_format($totalSold, 2),
            'currentStock'    => number_format($runningBalance, 2),
            'totalFree'       => number_format($totalFree, 2),
            'totalPaid'       => number_format($totalPaid, 2),
            'totalWarranty'   => number_format($totalWarranty, 2),
            'totalEntries'    => $recordsFiltered,
        ]);
    }

    public function sparePartItemVariants($encryptedId)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
 
        try {
            $sparepartitemId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }
 
        $item = DB::table('sparepartitem')
            ->where('id', $sparepartitemId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first(['id', 'itemName', 'codeNo', 'variantId']);
 
        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }
 
        // variantId comma separated hoti hai (e.g. "3,7,12")
        $variantIds = array_filter(array_map('trim', explode(',', (string) $item->variantId)));
 
        $variants = [];
        if (!empty($variantIds)) {
            $variants = DB::table('variant as v')
                ->leftJoin('models as m', 'v.modelsId', '=', 'm.id')
                ->whereIn('v.id', $variantIds)
                ->where('v.companyId', $companyId)
                ->where('v.delete', 0)
                ->orderBy('m.modelName')
                ->orderBy('v.variantName')
                ->get([
                    'v.id',
                    'm.modelName',
                    'v.variantName',
                ]);
        }
 
        return response()->json([
            'itemName' => $item->itemName,
            'codeNo'   => $item->codeNo,
            'data'     => $variants,
        ]);
    }

    protected function applySalesLocation($q, int $branchId)
    {
        // Super Admin ki Branch-type sale: branchId = target branch (store ki aadat)
        $hoBranchSale = "(ss.saleType = 'Branch' AND ss.branchId = ss.partyBranchId)";

        if ($branchId === 0) {
            $q->where(function ($w) use ($hoBranchSale) {
                $w->where('ss.branchId', 0)->orWhereRaw($hoBranchSale);
            });
        } else {
            $q->where('ss.branchId', $branchId)->whereRaw("NOT $hoBranchSale");
        }
    }

}