<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\PurchaseDetail;
use App\Models\Vehiclegroup;
use Illuminate\Http\Request;
use App\Models\Vehicleitem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class VehicleitemController extends Controller
{
    public function index()
    {
        $companyId = Session::get('company_id');

        $groupList = Vehiclegroup::where('companyId', $companyId)
                    ->where('delete', 0)
                    ->get();

        return view('mainbranch.create_item', compact('groupList'));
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
        $base = DB::table('vehicleitem as vi')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
            ->leftJoin('vehiclegroup as vg', 'vi.vehiclegroupId', '=', 'vg.id')
            ->select([
                'vi.id',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'vg.groupName',
                'vi.itemName',
                'vi.codeNo',
                'vi.shortName',
                'vi.HSNCode',
                'vi.unit',
                'vi.withBattery',
                'vi.modelType',
                'vi.vehicleType',
                'vi.status',
                DB::raw("DATE_FORMAT(vi.created, '%d-%m-%Y') as created")
            ])
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('vi.itemName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('vi.codeNo', 'like', "%{$search}%")
                ->orWhere('vi.shortName', 'like', "%{$search}%")
                ->orWhere('vi.HSNCode', 'like', "%{$search}%");

            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'vi.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'vi.itemName', 5=>'vi.codeNo', 6=>'vi.created', 7=>'vi.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'vi.id';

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
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'itemName' => $r->itemName,
                'codeNo' => $r->codeNo ?? '',
                'shortName' => $r->shortName ?? '',
                'HSNCode' => $r->HSNCode ?? '',
                'groupName' => $r->groupName ?? '',
                'unit' => $r->unit ?? '',
                'withBattery' => $r->withBattery ?? '',
                'modelType' => $r->modelType ?? '',
                'vehicleType' => $r->vehicleType ?? '',
                'status' => $r->status ? 'Active' : 'Inactive',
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

    // store new scheme
    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $data = $request->only([
            'companyId','modelsId','variantId','colourId','itemName','codeNo','shortName','HSNCode','vehiclegroupId',
            'unit','withBattery','modelType','vehicleType','typeofFuel','batteryCapacity'
        ]);

        $data['companyId'] = $companyId;
        $data['status'] = $request->has('status') ? (int)$request->status : 1;

        Vehicleitem::create($data);

        return response()->json(['success' => 'Item added successfully.']);
    }

     // get single scheme for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $vehicleitem = Vehicleitem::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();
        if (!$vehicleitem) return response()->json(['error' => 'Not found'], 404);

        $isLocked = PurchaseDetail::where('companyId', $companyId)
            ->where('vehicleitemId', $id)
            ->where('delete', false)
            ->exists();

        return response()->json([
            'id'       => $encryptedId,
            'data'     => $vehicleitem,
            'isLocked' => $isLocked,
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
        $vehicleitem = Vehicleitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$vehicleitem) return response()->json(['error' => 'Not found'], 404);

        // ---- Purchase me use ho chuka hai to Model / Variant / Colour lock ----
        $isUsedInPurchase = PurchaseDetail::where('companyId', $companyId)
            ->where('vehicleitemId', $id)
            ->where('delete', false)
            ->exists();

        if ($isUsedInPurchase) {
            $errors = [];

            // Loose compare (string vs int) se bachne ke liye (int) cast
            if ($request->has('modelsId') && (int) $request->modelsId !== (int) $vehicleitem->modelsId) {
                $errors['modelsId'] = ['Purchase entry ho chuki hai, isliye Model change nahi kar sakte.'];
            }
            if ($request->has('variantId') && (int) $request->variantId !== (int) $vehicleitem->variantId) {
                $errors['variantId'] = ['Purchase entry ho chuki hai, isliye Variant change nahi kar sakte.'];
            }
            if ($request->has('colourId') && (int) $request->colourId !== (int) $vehicleitem->colourId) {
                $errors['colourId'] = ['Purchase entry ho chuki hai, isliye Colour change nahi kar sakte.'];
            }

            if (!empty($errors)) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors'  => $errors,
                ], 422);
            }

            // Extra safety: in teeno fields ko data se hata do,
            // taaki kisi bhi case me DB me change na ho
            unset($data['modelsId'], $data['variantId'], $data['colourId']);
        }

        $data = $request->only([
            'companyId','modelsId','variantId','colourId','itemName','codeNo','shortName','HSNCode','vehiclegroupId',
            'unit','withBattery','modelType','vehicleType','typeofFuel','batteryCapacity'
        ]);

        $vehicleitem->fill($data);
        $vehicleitem->status = $request->has('status') ? (int)$request->status : $vehicleitem->status;
        $vehicleitem->save();

        return response()->json(['success' => 'Item updated successfully.']);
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
        $vehicleitem = Vehicleitem::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$vehicleitem) return response()->json(['error' => 'Not found'], 404);

        // CHECK: purchase table me use ho raha hai ya nahi
        $isUsed = PurchaseDetail::where('vehicleitemId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Item is already used in purchase. Cannot delete.'
            ], 400);
        }

        $vehicleitem->delete = true;
        $vehicleitem->save();

        return response()->json(['success' => 'Item deleted successfully.']);
    }

    public function getItems(Request $request)
    {
        $companyId = Session::get('company_id');

        $itemList = DB::table('vehicleitem as vi')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
             ->select([
                'vi.id',
                'm.modelName',
                'v.variantName',
                'v.purchasePrice',
                'v.purchasePriceTax',
                'v.exShowroomPrice',
                'v.subsidy',
                'c.colourName',
                'vi.itemName',
                'vi.codeNo',
            ])
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', false)
            ->get();

        return response()->json($itemList);
    }

    public function employeeGetItems(Request $request)
    {
        $companyId = Session::get('company_id');

        $itemList = DB::table('vehicleitem as vi')
            ->leftJoin('models as m', 'vi.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'vi.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'vi.colourId', '=', 'c.id')
             ->select([
                'vi.id',
                'm.modelName',
                'v.variantName',
                'v.purchasePrice',
                'v.purchasePriceTax',
                'v.exShowroomPrice',
                'v.subsidy',
                'c.colourName',
                'vi.itemName',
                'vi.codeNo',
            ])
            ->where('vi.companyId', $companyId)
            ->where('vi.delete', false)
            ->get();

        return response()->json($itemList);
    }

    public function getPurchasePriceHistory(Request $request)
    {
        $companyId = Session::get('company_id');

        try {
            $id = (int) Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $itemList = DB::table('purchasepriceupdatehistory as ph')
            ->leftJoin('purchase as p', 'ph.purchaseId', '=', 'p.id')
            ->leftJoin('company as c', function($join) {
                $join->on('c.id', '=', 'ph.createdBy')
                     ->where('ph.createdType', 'company');
            })
            ->leftJoin('employee as e', function($join) {
                $join->on('e.id', '=', 'ph.createdBy')
                     ->where('ph.createdType', '!=', 'company');
            })
             ->select([
                'ph.id',
                'ph.oldPurchasePrice',
                'ph.newPurchasePrice',
                'ph.createdType',
                'p.billNo',
                DB::raw("COALESCE(c.companyName, e.name) as createdByName"),
                DB::raw("DATE_FORMAT(ph.created, '%d-%m-%Y %h:%i:%s %p') as created")
            ])
            ->where('ph.companyId', $companyId)
            ->where('ph.vehicleitemId', $id)
            ->where('ph.delete', false)
            ->orderBy('ph.created', 'desc')
            ->limit(10)
            ->get();

        return response()->json($itemList);
    }


}
