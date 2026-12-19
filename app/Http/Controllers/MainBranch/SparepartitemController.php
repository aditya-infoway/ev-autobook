<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sparepartitem;
use App\Models\Sparepartpurchasedetails;
use App\Helpers\ImageUploader;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SparepartitemController extends Controller
{
    public function index()
    {
        $companyId = Session::get('company_id');

        $variantList = DB::table('variant as v')
            ->leftJoin('models as m', 'v.modelsId', '=', 'm.id')
            ->select([
                'v.id',
                'm.modelName',
                'v.variantName',
            ])
            ->where('v.companyId', $companyId)
            ->where('v.delete', false)
            ->get();

            $parttypeList = DB::table('parttype')
                ->select('id', 'partTypeName')
                ->where('companyId', $companyId)
                ->where('status', 1)
                ->where('delete', false)
                ->orderBy('partTypeName')
                ->get();

            $sparepartbrandList = DB::table('sparepartbrand')
                ->select('id', 'brandName')
                ->where('companyId', $companyId)
                ->where('status', 1)
                ->where('delete', false)
                ->orderBy('brandName')
                ->get();

        return view('mainbranch.spare_part_item', compact('variantList','parttypeList','sparepartbrandList')); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('sparepartitem as spi')
            ->leftJoin('variant as v', 'spi.variantId', '=', 'v.id')
            ->leftJoin('parttype as pt', 'spi.parttypeId', '=', 'pt.id')
            ->leftJoin('sparepartbrand as spb', 'spi.sparepartbrandId', '=', 'spb.id')
            ->select([
                'spi.id',
                'v.variantName',
                'pt.partTypeName',
                'spb.brandName',
                'spi.itemName',
                'spi.codeNo',
                'spi.shortName',
                'spi.HSNCode',
                'spi.taxSlab',
                'spi.listofGroup',
                'spi.unit',
                'spi.modelType',
                'spi.vehicleType',
                'spi.purchesePrice',
                'spi.salesPrice',
                'spi.branchPrice',
                'spi.mrp',
                'spi.openingStock',
                'spi.barcode',
                'spi.serialNotype',
                'spi.itemImage',
                'spi.itemCategory',
                DB::raw("DATE_FORMAT(spi.created, '%d-%m-%Y') as created")
            ])
            ->where('spi.companyId', $companyId)
            ->where('spi.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('spi.itemName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('pt.partTypeName', 'like', "%{$search}%")
                ->orWhere('spb.brandName', 'like', "%{$search}%")
                ->orWhere('spi.codeNo', 'like', "%{$search}%")
                ->orWhere('spi.shortName', 'like', "%{$search}%")
                ->orWhere('spi.barcode', 'like', "%{$search}%")
                ->orWhere('spi.itemCategory', 'like', "%{$search}%")
                ->orWhere('spi.HSNCode', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'spi.id', 1=>'spi.HSNCode', 2=>'spi.itemName', 3=>'spi.codeNo', 4=>'spi.created',];
        $orderBy = $columnsMap[$orderIndex] ?? 'spi.id';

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
                'variantName' => $r->variantName,
                'partTypeName' => $r->partTypeName,
                'brandName' => $r->brandName,
                'itemCategory' => $r->itemCategory,
                'itemName' => $r->itemName,
                'codeNo' => $r->codeNo ?? '',
                'shortName' => $r->shortName ?? '',
                'HSNCode' => $r->HSNCode ?? '',
                'taxSlab' => $r->taxSlab ?? '',
                'listofGroup' => $r->listofGroup ?? '',
                'unit' => $r->unit ?? '',
                'modelType' => $r->modelType ?? '',
                'vehicleType' => $r->vehicleType ?? '',
                'purchesePrice' => $r->purchesePrice ?? '',
                'salesPrice' => $r->salesPrice ?? '',
                'branchPrice' => $r->branchPrice ?? '',
                'mrp' => $r->mrp ?? '',
                'openingStock' => $r->openingStock ?? '',
                'barcode' => $r->barcode ?? '',
                'serialNotype' => $r->serialNotype ?? '',
                'itemImage' => $r->itemImage ? asset($r->itemImage) : '',
                'created' => $r->created,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

     // store new item
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $request->validate([
            'itemCategory' => 'required|in:Accessories,Part',
            'itemImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'itemCategory','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
            'itemImage.image' => 'Please select a valid image.',
            'itemImage.max'   => 'Image size must be less than 5 MB.',
        ]);

        $data = $request->only([
            'companyId','itemCategory','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
            'parttypeId','sparepartbrandId','unit','modelType','vehicleType','purchesePrice',
            'salesPrice','branchPrice','mrp','openingStock','variantId','serialNotype'
        ]);

        // ---- Barcode resolve ----
        $barcodeType = $request->input('barcodeType', 'manual');
        $barcodeResult = $this->resolveBarcode($companyId, $barcodeType, $request->input('barcode'));

        if (isset($barcodeResult['error'])) {
            return response()->json(['errors' => ['barcode' => [$barcodeResult['error']]]], 422);
        }

        $data['barcodeType'] = $barcodeType;
        $data['barcode'] = $barcodeResult['barcode'];

        $calculatedPurchesePrice = $request->purchesePrice + ($request->purchesePrice * ($request->taxSlab / 100));
        $calculatedSalesPrice = $request->salesPrice + ($request->salesPrice * ($request->taxSlab / 100));

        $data['companyId'] = $companyId;
        $data['calculatedPurchesePrice'] = $calculatedPurchesePrice;
        $data['calculatedSalesPrice'] = $calculatedSalesPrice;
        $data['currentStock'] = $request->openingStock;

        if ($request->hasFile('itemImage') && $request->file('itemImage')->isValid()) {
            $data['itemImage'] = ImageUploader::store(
                $request->file('itemImage'),
                'upload/spare_part_item',
                'itemImage'
            );
        }
        
        /* CREATE ITEM & GET ID */
        $sparepartItem = Sparepartitem::create($data);
        $sparepartitemId = $sparepartItem->id;

        /* OPENING STOCK ENTRY */
        if (!empty($request->openingStock) && $request->openingStock > 0) {

            $netAmount = $calculatedPurchesePrice * $request->openingStock;
            $gstAmount = ($request->purchesePrice * $request->openingStock)
                            * ($request->taxSlab / 100);

            Sparepartpurchasedetails::create([
                'companyId' => $companyId,
                'sparepartitemId' => $sparepartitemId,
                'quantity' => $request->openingStock,
                'currentStock' => $request->openingStock,
                'purchesePrice' => $request->purchesePrice,
                'salesPrice' => $request->salesPrice,
                'netAmount' => $netAmount,
                'gstPercent' => $request->taxSlab,
                'otherChargesPercentage' => 0,
                'otherChargesAmount' => 0,
                'gstAmount' => $gstAmount,
                'finalNetAmount' => $netAmount,
                'inWardDate'     => Carbon::today()->toDateString(),
                'inWardTime'     => Carbon::now()->format('H:i:s'),
                'inWardStatus'   => 1,
            ]);
        }

        return response()->json(['success' => 'Spare Part Item added successfully.']);
    }

    // get single item for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $sparepartitem = Sparepartitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$sparepartitem) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $sparepartitem,
            'image_url' => $sparepartitem->itemImage ? asset($sparepartitem->itemImage) : '',
        ]);
    }

    // update item
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $sparepartitem = Sparepartitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$sparepartitem) return response()->json(['error' => 'Not found'], 404);

        $request->validate([
            'itemImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->itemCategory !== $sparepartitem->itemCategory && $sparepartitem->itemCategory === 'Accessories') {
            $linked = \App\Models\Variantdetails::where('sparepartitemId', $id)->where('delete', false)->exists()
                || DB::table('accessoriesallot')->where('sparepartitemId', $id)->where('delete', 0)->exists();
            if ($linked) {
                return response()->json(['errors' => ['itemCategory' => ['This accessory is already linked to a variant or allotment and its category cannot be changed.']]], 422);
            }
        }

        $data = $request->only([
            'companyId','itemCategory','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
            'parttypeId','sparepartbrandId','unit','modelType','vehicleType','purchesePrice',
            'mrp','salesPrice','branchPrice','variantId','serialNotype'
        ]);

        // ---- Barcode resolve ----
        $barcodeType = $request->input('barcodeType', 'manual');

        // Agar pehle se generate tha aur value already hai to same rakho — dobara generate mat karo
        if ($barcodeType === 'generate' && $sparepartitem->barcodeType === 'generate' && $sparepartitem->barcode) {
            $data['barcode'] = $sparepartitem->barcode;
        } else {
            $barcodeResult = $this->resolveBarcode($companyId, $barcodeType, $request->input('barcode'), $id);
            if (isset($barcodeResult['error'])) {
                return response()->json(['errors' => ['barcode' => [$barcodeResult['error']]]], 422);
            }
            $data['barcode'] = $barcodeResult['barcode'];
        }
        $data['barcodeType'] = $barcodeType;

        $calculatedPurchesePrice = $request->purchesePrice + ($request->purchesePrice * ($request->taxSlab / 100));
        $calculatedSalesPrice = $request->salesPrice + ($request->salesPrice * ($request->taxSlab / 100));

        $oldCalculatedSalesPrice = $sparepartitem->calculatedSalesPrice; // fill se pehle
        // ... fill + save ke baad (Accessoriesitem wala price-sync yaha move):
        if ($sparepartitem->itemCategory === 'Accessories'
            && (float)$oldCalculatedSalesPrice !== (float)$calculatedSalesPrice) {

            $rows = \App\Models\Variantdetails::where('sparepartitemId', $sparepartitem->id)
                ->where('companyId', $companyId)->where('delete', false)->get();

            foreach ($rows as $row) {
                $variant = \App\Models\Variant::where('id', $row->variantId)->where('companyId', $companyId)->first();
                if ($variant) {
                    $variant->salesPrice = $variant->salesPrice - $oldCalculatedSalesPrice + $calculatedSalesPrice;
                    $variant->save();
                }
            }
        }

        $data['calculatedPurchesePrice'] = $calculatedPurchesePrice;
        $data['calculatedSalesPrice'] = $calculatedSalesPrice;

        // Nayi image aayi -> upload karo + purani delete
        if ($request->hasFile('itemImage') && $request->file('itemImage')->isValid()) {
            $newPath = ImageUploader::store(
                $request->file('itemImage'),
                'upload/spare_part_item',
                'itemImage'
            );

            if ($sparepartitem->itemImage && File::exists(public_path($sparepartitem->itemImage))) {
                File::delete(public_path($sparepartitem->itemImage));
            }
            $data['itemImage'] = $newPath;
        }
        // User ne "Remove" dabaya
        elseif ($request->input('removeImage') == '1') {
            if ($sparepartitem->itemImage && File::exists(public_path($sparepartitem->itemImage))) {
                File::delete(public_path($sparepartitem->itemImage));
            }
            $data['itemImage'] = null;
        }
        
        $sparepartitem->fill($data);
        $sparepartitem->save();

        return response()->json(['success' => 'Spare Part Item updated successfully.']);
    }

    // soft delete
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $sparepartitem = Sparepartitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$sparepartitem) return response()->json(['error' => 'Not found'], 404);

        $used = Sparepartpurchasedetails::where('sparepartitemId', $id)->where('delete', 0)
            ->where(fn($q)=>$q->where('sparepartpurchaseId','>',0))->exists()
            || DB::table('sparepartsalesdetails')->where('sparepartitemId', $id)->where('delete', 0)->exists()
            || DB::table('variantdetails')->where('sparepartitemId', $id)->where('delete', 0)->exists()
            || DB::table('accessoriesallot')->where('sparepartitemId', $id)->where('delete', 0)->exists();
        if ($used) return response()->json(['error' => 'Item is already used. Cannot delete.'], 400);

        $sparepartitem->delete = true;
        $sparepartitem->save();

        return response()->json(['success' => 'Spare Part Item deleted successfully.']);
    }

    public function sparePartItemList(Request $request)
    {
        $companyId = Session::get('company_id');
        $variantId = $request->input('variantId');

        $query = DB::table('sparepartitem')
            ->select('id', 'itemName', 'taxSlab', 'salesPrice', 'branchPrice', 'calculatedSalesPrice')
            ->where('companyId', $companyId)
            ->where('delete', false);

        if (!empty($variantId)) {
            $query->whereRaw('FIND_IN_SET(?, variantId)', [$variantId]);
        }

        if ($request->filled('category')) {
            $query->where('itemCategory', $request->category);
        }

        $rows = $query->orderBy('itemName')->get();

        return response()->json($rows);
    }

    public function getItems(Request $request)
    {
        $companyId = Session::get('company_id');

        $itemList = DB::table('sparepartitem as spi')
            ->leftJoin('parttype as pt', 'spi.parttypeId', '=', 'pt.id')
            ->leftJoin('sparepartbrand as spb', 'spi.sparepartbrandId', '=', 'spb.id')
            ->select([
                'spi.id',
                'spi.itemName',
                'spi.codeNo',
                'spi.HSNCode',
                'spi.unit',
                'spi.listofGroup',
                'spi.taxSlab',
                'spi.purchesePrice',
                'spi.salesPrice',
                'spi.branchPrice',
                'spi.serialNotype',
                'pt.partTypeName',
                'spb.brandName',
            ])
            ->where('spi.companyId', $companyId)
            ->where('spi.delete', false)
            ->get();

        return response()->json($itemList);
    }

    // ---------------- Barcode generator: ITM + company-wise sequential number ----------------
    private function generateBarcodeForCompany($companyId)
    {
        $prefix = 'SPITM';

        $barcodes = DB::table('sparepartitem')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->whereNotNull('barcode')
            ->pluck('barcode');

        $maxNum = 0;
        foreach ($barcodes as $barcode) {
            if (Str::startsWith($barcode, $prefix)) {
                $num = (int) substr($barcode, strlen($prefix));
                if ($num > $maxNum) $maxNum = $num;
            }
        }

        $next = $maxNum + 1;
        return $prefix . str_pad($next, 7, '0', STR_PAD_LEFT);
    }

    // ---------------- GET NEXT BARCODE (preview, modal open hote hi) ----------------
    public function getNextBarcode()
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $barcode = $this->generateBarcodeForCompany($companyId);
        return response()->json(['barcode' => $barcode]);
    }

    // ---------------- Resolve barcode (create/update dono me use hoga) ----------------
    private function resolveBarcode($companyId, $barcodeType, $manualBarcode, $excludeId = null)
    {
        $finalBarcode = '';

        if ($barcodeType === 'generate') {
            $attempts = 0;
            do {
                $finalBarcode = $this->generateBarcodeForCompany($companyId);

                $clash = DB::table('sparepartitem')
                    ->where('companyId', $companyId)
                    ->where('barcode', $finalBarcode)
                    ->where('delete', false)
                    ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                    ->exists();

                if (!$clash) break;
                $attempts++;
            } while ($attempts < 5);
        } else {
            $finalBarcode = trim((string) $manualBarcode);
        }

        // barcode uniqueness — sirf tab check karo jab barcode non-empty ho
        if ($finalBarcode !== '') {
            $barcodeExists = DB::table('sparepartitem')
                ->where('companyId', $companyId)
                ->where('barcode', $finalBarcode)
                ->where('delete', false)
                ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists();

            if ($barcodeExists) {
                return ['error' => 'This barcode is already in use. Please choose a different one.'];
            }
        }

        return ['barcode' => $finalBarcode ?: null];
    }

    // ---------------- SET MANUAL BARCODE ----------------
    public function setBarcode(Request $request, $encryptedId)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $item = Sparepartitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$item) return response()->json(['error' => 'Item not found'], 404);

        $result = $this->resolveBarcode($companyId, 'manual', $request->input('barcode'), $id);
        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], 400);
        }

        $item->barcode = $result['barcode'];
        $item->barcodeType = 'manual';
        $item->save();

        return response()->json(['success' => 'Barcode saved successfully', 'barcode' => $item->barcode]);
    }

    // ---------------- AUTO GENERATE for single item ----------------
    public function autoGenerateBarcode($encryptedId)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $item = Sparepartitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$item) return response()->json(['error' => 'Item not found'], 404);

        $result = $this->resolveBarcode($companyId, 'generate', null, $id);

        $item->barcode = $result['barcode'];
        $item->barcodeType = 'generate';
        $item->save();

        return response()->json(['success' => 'Barcode generated successfully', 'barcode' => $item->barcode]);
    }

    // ---------------- BULK AUTO GENERATE ----------------
    public function bulkAutoGenerateBarcode(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $encryptedIds = $request->input('ids', []);
        if (!is_array($encryptedIds) || count($encryptedIds) === 0) {
            return response()->json(['error' => 'No items selected.'], 400);
        }

        $results = [];
        foreach ($encryptedIds as $encId) {
            try {
                $id = (int) Crypt::decryptString($encId);
            } catch (\Exception $e) {
                continue;
            }

            $item = Sparepartitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
            if (!$item) continue;

            $result = $this->resolveBarcode($companyId, 'generate', null, $id);
            $item->barcode = $result['barcode'];
            $item->barcodeType = 'generate';
            $item->save();

            $results[] = ['id' => $encId, 'barcode' => $item->barcode];
        }

        return response()->json(['success' => 'Barcodes generated successfully', 'data' => $results]);
    }

    // ---------------- ITEM LOOKUP BY BARCODE (scan input) ----------------
    public function getItemByBarcode($barcode)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $item = DB::table('sparepartitem as spi')
            ->select(['spi.id', 'spi.itemName', 'spi.codeNo', 'spi.HSNCode', 'spi.unit', 'spi.taxSlab', 'spi.salesPrice', 'branchPrice', 'spi.barcode'])
            ->where('spi.companyId', $companyId)
            ->where('spi.barcode', trim($barcode))
            ->where('spi.delete', false)
            ->first();

        if (!$item) return response()->json(['error' => 'No item found for this barcode.'], 404);

        return response()->json(['data' => $item]);
    }

    // ---------------- BARCODE MANAGER PAGE ----------------
    public function barcodeManagerIndex()
    {
        return view('mainbranch.spare_part_barcode_manager');
    }

    // ---------------- BARCODE MANAGER DATA (list for Pending/Generated tabs) ----------------
    public function barcodeManagerData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $search = trim($request->input('search.value', ''));
        $tab    = $request->input('tab', 'pending'); // pending | generated

        // base query: item page ke getData jaisa hi (joins + companyId + delete)
        $makeBase = function () use ($companyId) {
            return DB::table('sparepartitem as spi')
                ->leftJoin('parttype as pt', 'spi.parttypeId', '=', 'pt.id')
                ->leftJoin('sparepartbrand as spb', 'spi.sparepartbrandId', '=', 'spb.id')
                ->where('spi.companyId', $companyId)
                ->where('spi.delete', false);
        };

        $isPending = function ($q) {
            $q->where(function ($w) {
                $w->whereNull('spi.barcode')->orWhere('spi.barcode', '');
            });
        };
        $isGenerated = function ($q) {
            $q->whereNotNull('spi.barcode')->where('spi.barcode', '!=', '');
        };

        // tab counts (search se independent)
        $pendingCount   = (int) tap($makeBase(), $isPending)->count();
        $generatedCount = (int) tap($makeBase(), $isGenerated)->count();

        $base = $makeBase()->select([
            'spi.id',
            'spi.itemName',
            'spi.codeNo',
            'spi.mrp',
            'spi.salesPrice',
            'spi.branchPrice',
            'spi.currentStock',
            'spi.barcode',
            'spi.barcodeType',
            'pt.partTypeName',
            'spb.brandName',
        ]);

        $tab === 'generated' ? $isGenerated($base) : $isPending($base);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('spi.itemName', 'like', "%{$search}%")
                  ->orWhere('spi.codeNo', 'like', "%{$search}%")
                  ->orWhere('spi.barcode', 'like', "%{$search}%")
                  ->orWhere('pt.partTypeName', 'like', "%{$search}%")
                  ->orWhere('spb.brandName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $base->orderBy('spi.id', 'desc')->offset($start);
        if ($length > 0) $base->limit($length);   // length = -1 => all
        $rows = $base->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }
            return [
                'id'           => $enc,
                'itemName'     => $r->itemName,
                'codeNo'       => $r->codeNo ?? '',
                'partTypeName' => $r->partTypeName ?? '',
                'brandName'    => $r->brandName ?? '',
                'mrp'          => $r->mrp ?? '0',
                'salesPrice'   => $r->salesPrice ?? '0',
                'branchPrice'  => $r->branchPrice ?? '0',
                'stock'        => (int) ($r->currentStock ?? 0),
                'barcode'      => $r->barcode ?? '',
                'barcodeType'  => $r->barcodeType ?? 'manual',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
            'pendingCount'    => $pendingCount,
            'generatedCount'  => $generatedCount,
        ]);
    }
    
}