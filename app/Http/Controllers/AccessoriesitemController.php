<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Accessoriesitem;
use App\Models\Variant;
use App\Models\Variantdetails;
use App\Models\Accessoriesipurchasedetails;
use App\Helpers\ImageUploader;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AccessoriesitemController extends Controller
{
    public function index()
    {
        $companyId = Session::get('companyId');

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

        return view('pages.accessories_item', compact('variantList')); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('accessoriesitem as ai')
            ->leftJoin('variant as v', 'ai.variantId', '=', 'v.id')
            ->select([
                'ai.id',
                'v.variantName',
                'ai.itemName',
                'ai.codeNo',
                'ai.shortName',
                'ai.HSNCode',
                'ai.taxSlab',
                'ai.listofGroup',
                'ai.unit',
                'ai.modelType',
                'ai.vehicleType',
                'ai.purchesePrice',
                'ai.salesPrice',
                'ai.mrp',
                'ai.openingStock',
                'ai.barcode',
                'ai.itemImage',
                DB::raw("DATE_FORMAT(ai.created, '%d-%m-%Y') as created")
            ])
            ->where('ai.companyId', $companyId)
            ->where('ai.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('ai.itemName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('ai.codeNo', 'like', "%{$search}%")
                ->orWhere('ai.shortName', 'like', "%{$search}%")
                ->orWhere('ai.barcode', 'like', "%{$search}%")
                ->orWhere('ai.HSNCode', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'ai.id', 1=>'ai.HSNCode', 2=>'ai.itemName', 3=>'ai.codeNo', 4=>'ai.created',];
        $orderBy = $columnsMap[$orderIndex] ?? 'ai.id';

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
                'mrp' => $r->mrp ?? '',
                'openingStock' => $r->openingStock ?? '',
                'barcode' => $r->barcode ?? '',
                'itemImage'   => $r->itemImage ? asset($r->itemImage) : '',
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
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $request->validate([
            'itemImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'itemImage.image' => 'Please select a valid image.',
            'itemImage.max'   => 'Image size must be less than 5 MB.',
        ]);

        $data = $request->only([
            'companyId','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
            'unit','modelType','vehicleType','purchesePrice','salesPrice','mrp','openingStock','variantId'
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
                'upload/accessories_item',
                'itemImage'
            );
        }
        
        /* CREATE ITEM & GET ID */
        $accessoryItem = Accessoriesitem::create($data);
        $accessoriesitemId = $accessoryItem->id;

        /* OPENING STOCK ENTRY */
        if (!empty($request->openingStock) && $request->openingStock > 0) {

            $netAmount = $calculatedPurchesePrice * $request->openingStock;
            $gstAmount = ($request->purchesePrice * $request->openingStock)
                            * ($request->taxSlab / 100);

            Accessoriesipurchasedetails::create([
                'companyId' => $companyId,
                'accessoriesitemId' => $accessoriesitemId,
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

        return response()->json(['success' => 'Accessories Item added successfully.']);
    }

    // get single item for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $Accessoriesitem = Accessoriesitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$Accessoriesitem) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $Accessoriesitem,
            'image_url' => $Accessoriesitem->itemImage ? asset($Accessoriesitem->itemImage) : '',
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

        $companyId = Session::get('companyId');
        $accessoriesitem = Accessoriesitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$accessoriesitem) return response()->json(['error' => 'Not found'], 404);

        $request->validate([
            'itemImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = $request->only([
            'companyId','itemName','codeNo','shortName','HSNCode','taxSlab','listofGroup',
            'unit','modelType','vehicleType','purchesePrice','mrp','salesPrice','variantId'
        ]);

        // ---- Barcode resolve ----
        $barcodeType = $request->input('barcodeType', 'manual');

        // Agar pehle se generate tha aur value already hai to same rakho — dobara generate mat karo
        if ($barcodeType === 'generate' && $accessoriesitem->barcodeType === 'generate' && $accessoriesitem->barcode) {
            $data['barcode'] = $accessoriesitem->barcode;
        } else {
            $barcodeResult = $this->resolveBarcode($companyId, $barcodeType, $request->input('barcode'), $id);
            if (isset($barcodeResult['error'])) {
                return response()->json(['errors' => ['barcode' => [$barcodeResult['error']]]], 422);
            }
            $data['barcode'] = $barcodeResult['barcode'];
        }
        $data['barcodeType'] = $barcodeType;

        $oldCalculatedSalesPrice = $accessoriesitem->calculatedSalesPrice;

        $calculatedPurchesePrice = $request->purchesePrice + ($request->purchesePrice * ($request->taxSlab / 100));
        $calculatedSalesPrice = $request->salesPrice + ($request->salesPrice * ($request->taxSlab / 100));

        $data['calculatedPurchesePrice'] = $calculatedPurchesePrice;
        $data['calculatedSalesPrice'] = $calculatedSalesPrice;

        // Nayi image aayi -> upload karo + purani delete
        if ($request->hasFile('itemImage') && $request->file('itemImage')->isValid()) {
            $newPath = ImageUploader::store(
                $request->file('itemImage'),
                'upload/accessories_item',
                'itemImage'
            );

            if ($accessoriesitem->itemImage && File::exists(public_path($accessoriesitem->itemImage))) {
                File::delete(public_path($accessoriesitem->itemImage));
            }
            $data['itemImage'] = $newPath;
        }
        // User ne "Remove image" dabaya
        elseif ($request->input('removeImage') == '1') {
            if ($accessoriesitem->itemImage && File::exists(public_path($accessoriesitem->itemImage))) {
                File::delete(public_path($accessoriesitem->itemImage));
            }
            $data['itemImage'] = null;
        }
        
        $accessoriesitem->fill($data);
        $accessoriesitem->save();
        
        if ($oldCalculatedSalesPrice != $data['calculatedSalesPrice']) {

            $variantdetails = Variantdetails::where('accessoriesitemId', $accessoriesitem->id)
                ->where('companyId', $companyId)
                ->where('delete', false)
                ->get();

            foreach ($variantdetails as $row) {

                $variant = Variant::where('id', $row['variantId'])
                    ->where('companyId', $companyId)
                    ->first();

                if ($variant) {

                    // Remove old price and add new price
                    $salesPriceWithoutOld = $variant->salesPrice - $oldCalculatedSalesPrice;
                    $finalSalesPrice = $salesPriceWithoutOld + $data['calculatedSalesPrice'];

                    // Update Variant sales price
                    $variant->salesPrice = $finalSalesPrice;
                    $variant->save();
                }
            }
        }

        return response()->json(['success' => 'Accessories Item updated successfully.']);
    }

    // soft delete
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $accessoriesitem = Accessoriesitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$accessoriesitem) return response()->json(['error' => 'Not found'], 404);

        // CHECK: purchase table me use ho raha hai ya nahi
        $isUsed = Accessoriesipurchasedetails::where('accessoriesitemId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Item is already used in purchase. Cannot delete.'
            ], 400);
        }

        $accessoriesitem->delete = true;
        $accessoriesitem->save();

        return response()->json(['success' => 'Accessories Item deleted successfully.']);
    }

    public function accessoriesItemList(Request $request)
    {
        $companyId = Session::get('companyId');
        $variantId = $request->input('variantId');

        $query = DB::table('accessoriesitem')
            ->select('id', 'itemName', 'taxSlab', 'salesPrice', 'calculatedSalesPrice')
            ->where('companyId', $companyId)
            ->where('delete', false);

        if (!empty($variantId)) {
            $query->whereRaw('FIND_IN_SET(?, variantId)', [$variantId]);
        }

        $rows = $query->orderBy('itemName')->get();

        return response()->json($rows);
    }

    public function getItems(Request $request)
    {
        $companyId = Session::get('companyId');

        $itemList = DB::table('accessoriesitem as ai')
             ->select([
                'ai.id',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.unit',
                'ai.listofGroup',
                'ai.taxSlab',
                'ai.purchesePrice',
                'ai.salesPrice',
            ])
            ->where('ai.companyId', $companyId)
            ->where('ai.delete', false)
            ->get();

        return response()->json($itemList);
    }

    public function employeeGetItems(Request $request)
    {
        $companyId = Session::get('company_id');

        $itemList = DB::table('accessoriesitem as ai')
             ->select([
                'ai.id',
                'ai.itemName',
                'ai.codeNo',
                'ai.HSNCode',
                'ai.unit',
                'ai.listofGroup',
                'ai.taxSlab',
                'ai.purchesePrice',
                'ai.salesPrice',
            ])
            ->where('ai.companyId', $companyId)
            ->where('ai.delete', false)
            ->get();

        return response()->json($itemList);
    }

    // ---------------- Barcode generator: ITM + company-wise sequential number ----------------
    private function generateBarcodeForCompany($companyId)
    {
        $prefix = 'ITM';

        $barcodes = DB::table('accessoriesitem')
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
        $companyId = Session::get('companyId');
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

                $clash = DB::table('accessoriesitem')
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
            $barcodeExists = DB::table('accessoriesitem')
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
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $item = Accessoriesitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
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
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $item = Accessoriesitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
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
        $companyId = Session::get('companyId');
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

            $item = Accessoriesitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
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
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $item = DB::table('accessoriesitem as ai')
            ->leftJoin('models as m', 'ai.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'ai.variantId', '=', 'v.id')
            ->select(['ai.id', 'm.modelName', 'v.variantName', 'ai.itemName', 'ai.codeNo', 'ai.barcode'])
            ->where('ai.companyId', $companyId)
            ->where('ai.barcode', trim($barcode))
            ->where('ai.delete', false)
            ->first();

        if (!$item) return response()->json(['error' => 'No item found for this barcode.'], 404);

        return response()->json(['data' => $item]);
    }

    // ---------------- BARCODE MANAGER PAGE ----------------
    public function barcodeManagerIndex()
    {
        return view('pages.accessories_barcode_manager');
    }

    // ---------------- BARCODE MANAGER DATA (list for Pending/Generated tabs) ----------------
    public function barcodeManagerData()
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $rows = DB::table('accessoriesitem')
            ->select(['id', 'itemName', 'mrp', 'salesPrice', 'currentStock', 'barcode', 'barcodeType'])
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->orderBy('id', 'desc')
            ->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }
            return [
                'id' => $enc,
                'itemName' => $r->itemName,
                'mrp' => $r->mrp ?? '0',
                'salesPrice' => $r->salesPrice ?? '0',
                'stock' => (int) ($r->currentStock ?? 0),
                'barcode' => $r->barcode ?? '',
                'barcodeType' => $r->barcodeType ?? 'manual',
            ];
        });

        return response()->json(['success' => true, 'data' => $data]);
    }
    
}