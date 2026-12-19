<?php

namespace App\Http\Controllers\Employee\SalesManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Payment;
use App\Models\Branch;
use App\Models\Sparepartpurchase;
use App\Models\Sparepartpurchasedetails;
use App\Models\Sparepartpurchaseorder;
use App\Models\Vehiclegroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class SparepartpurchaseController extends Controller
{

    public function sparePartStockReport()
    {
        return view('employee.salesmanager.spare_part_stock_report');
    }

    public function sparePartStockReportData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = 0;
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw     = (int) $request->input('draw', 1);
        $start    = (int) $request->input('start', 0);
        $length   = (int) $request->input('length', 10);
        $search   = $request->input('search.value', '');
        $category = $request->input('category', '');   // '', 'Part', 'Accessories'

        // IN = Opening + Purchase (inward ho chuki)
        $inSub = DB::table('sparepartpurchasedetails as spd')
            ->leftJoin('sparepartpurchase as sp', 'sp.id', '=', 'spd.sparepartpurchaseId')
            ->where('spd.companyId', $companyId)
            ->where('spd.delete', 0)
            ->where('spd.inWardStatus', 1)
            ->where(function ($q) use ($branchId) {
                $q->where(function ($q2) use ($branchId) {
                    $q2->where('sp.delete', 0)->where('sp.branchId', $branchId);
                });
                if ($branchId === 0) {
                    $q->orWhereNull('spd.sparepartpurchaseId')
                    ->orWhere('spd.sparepartpurchaseId', 0);
                }
            })
            ->groupBy('spd.sparepartitemId')
            ->select(['spd.sparepartitemId', DB::raw('SUM(spd.quantity) as qtyIn')]);

        // OUT = Sale
        $outSub = DB::table('sparepartsalesdetails as ssd')
            ->join('sparepartsales as ss', 'ss.id', '=', 'ssd.sparepartsalesId')
            ->where('ssd.companyId', $companyId)
            ->where('ssd.delete', 0)
            ->where('ss.delete', 0)
            ->tap(fn ($q) => $this->applySalesLocation($q, $branchId))
            ->groupBy('ssd.sparepartitemId')
            ->select(['ssd.sparepartitemId', DB::raw('SUM(ssd.quantity) as qtyOut')]);

        // OUT = Accessories Allot (sirf Head Office stock se)
        $allotSub = DB::table('accessoriesallot as aa')
            ->where('aa.companyId', $companyId)
            ->where('aa.delete', 0)
            ->where('aa.allotedStatus', 1)
            ->when($branchId !== 0, fn ($q) => $q->whereRaw('1 = 0'))
            ->groupBy('aa.sparepartitemId')
            ->select(['aa.sparepartitemId', DB::raw('COUNT(*) as qtyAllot')]);

        $baseQuery = DB::table('sparepartitem as ai')
            ->leftJoin('parttype as pt', 'ai.parttypeId', '=', 'pt.id')
            ->leftJoin('sparepartbrand as spb', 'ai.sparepartbrandId', '=', 'spb.id')
            ->leftJoinSub($inSub, 'pin', fn ($j) => $j->on('pin.sparepartitemId', '=', 'ai.id'))
            ->leftJoinSub($outSub, 'pout', fn ($j) => $j->on('pout.sparepartitemId', '=', 'ai.id'))
            ->leftJoinSub($allotSub, 'pal', fn ($j) => $j->on('pal.sparepartitemId', '=', 'ai.id'))
            ->where('ai.companyId', $companyId)
            ->where('ai.delete', 0)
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
                // CURRENT STOCK = IN - SALE - ALLOT
                DB::raw('(COALESCE(pin.qtyIn,0) - COALESCE(pout.qtyOut,0) - COALESCE(pal.qtyAllot,0)) as totalStock'),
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

        $recordsTotal = DB::table('sparepartitem')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->when(in_array($category, ['Part', 'Accessories'], true), fn ($q) => $q->where('itemCategory', $category))
            ->count();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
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
 
        return view('employee.salesmanager.spare_part_stock_report_details', compact('itemDetails', 'sparepartitemId'));
    }
 
    // ---------------- ITEM DETAILS (LEDGER) DATA ----------------
    public function sparePartStockReportDetailsData(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId  = 0;
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $sparepartitemId = $request->sparepartitemId;
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 25);
        $draw   = (int) $request->input('draw', 1);

        if (!$sparepartitemId) {
            return response()->json(['error' => 'Item id required'], 422);
        }

        // 1) OPENING
        $opening = DB::table('sparepartpurchasedetails as spd')
            ->where('spd.sparepartitemId', $sparepartitemId)
            ->where('spd.companyId', $companyId)
            ->where('spd.delete', 0)
            ->where(function ($q) {
                $q->where('spd.sparepartpurchaseId', 0)->orWhereNull('spd.sparepartpurchaseId');
            })
            ->select([
                DB::raw("DATE(spd.created) as entryDate"),
                DB::raw("'Opening' as type"),
                DB::raw("'-' as partyName"),
                DB::raw("'-' as billNo"),
                DB::raw("NULL as itemType"),
                DB::raw("spd.quantity as qtyIn"),
                DB::raw("0 as qtyOut"),
                DB::raw("0 as billAmount"),
                DB::raw("spd.id as rowId"),
            ]);

        // 2) PURCHASE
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

        // 3) SALE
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

        // 4) ALLOT (vehicle ke saath accessories allot)
        $allots = DB::table('accessoriesallot as aa')
            ->leftJoin('lead as l', 'l.id', '=', 'aa.leadId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->leftJoin('booking as b', function ($j) {
                $j->on('b.leadId', '=', 'l.id')->where('b.delete', 0);
            })
            ->where('aa.sparepartitemId', $sparepartitemId)
            ->where('aa.companyId', $companyId)
            ->where('aa.delete', 0)
            ->where('aa.allotedStatus', 1)
            ->when($branchId !== 0, fn ($q) => $q->whereRaw('1 = 0'))
            ->select([
                DB::raw("DATE(aa.updated) as entryDate"),
                DB::raw("'Allot' as type"),
                DB::raw("COALESCE(ua.accountName, '-') as partyName"),
                DB::raw("COALESCE(NULLIF(b.invoiceNo,''), l.quotationNo, '-') as billNo"),
                DB::raw("NULL as itemType"),
                DB::raw("0 as qtyIn"),
                DB::raw("1 as qtyOut"),
                DB::raw("aa.salesPrice as billAmount"),
                DB::raw("aa.id as rowId"),
            ]);

        $union = $opening->unionAll($purchase)->unionAll($sales)->unionAll($allots);

        $allRows = DB::query()
            ->fromSub($union, 'entries')
            ->orderBy('entryDate', 'asc')
            ->orderByRaw("FIELD(type, 'Opening', 'Purchase', 'Sale', 'Allot')")
            ->orderBy('rowId', 'asc')
            ->get();

        $runningBalance = 0;
        $formatted      = [];
        $totalPurchased = 0;
        $totalSold      = 0;
        $totalAllot     = 0;
        $totalFree = $totalPaid = $totalWarranty = 0;

        foreach ($allRows as $row) {
            $runningBalance += ($row->qtyIn - $row->qtyOut);
            $totalPurchased += $row->qtyIn;

            if ($row->type === 'Allot') {
                $totalAllot += $row->qtyOut;
            } else {
                $totalSold += $row->qtyOut;
            }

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

            $qtySigned = $row->type === 'Opening'
                ? number_format($row->qtyIn, 2)
                : ($row->qtyIn > 0
                    ? '+' . number_format($row->qtyIn, 2)
                    : '-' . number_format($row->qtyOut, 2));

            $formatted[] = [
                'date'         => $row->type === 'Opening' ? '—' : Carbon::parse($row->entryDate)->format('d-m-Y'),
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

        $openingBalance  = $allRows->firstWhere('type', 'Opening')->qtyIn ?? 0;
        $recordsFiltered = count($formatted);
        $recordsTotal    = count($allRows);

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => array_slice($formatted, $start, $length),
            'openingStock'    => number_format($openingBalance, 2),
            'totalPurchased'  => number_format($totalPurchased, 2),
            'totalSold'       => number_format($totalSold, 2),
            'totalAllot'      => number_format($totalAllot, 2),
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

    public function sparePartStockModalData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $sparepartItemId = $request->sparepartItemId;

        $data = DB::table('sparepartpurchasedetails as ap')
            ->leftJoin('sparepartitem as ai', 'ai.id', '=', 'ap.sparepartitemId')
            ->where('ap.companyId', $companyId)
            ->where('ap.sparepartitemId', $sparepartItemId)
            ->where('ap.delete', 0)
            ->where('ap.inWardStatus', 1)
            ->where('ap.currentStock', '!=', 0)
            ->select([
                DB::raw("DATE_FORMAT(ap.inwardDate,'%d-%m-%Y') as inwardDate"),
                DB::raw("
                    CASE 
                        WHEN ap.sparepartpurchaseId = 0 
                        THEN 'OP.Stock'
                        ELSE '-'
                    END as type
                "),
                'ap.id',
                'ap.gstPercent',
                'ap.purchesePrice',
                'ap.salesPrice',
                'ap.currentStock',
                'ai.calculatedSalesPrice',
            ])
            ->get();

        return response()->json([
            'data' => $data
        ]);
    }

}