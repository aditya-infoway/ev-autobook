<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Colour;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Variantdetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class VariantController extends Controller
{
    public function index()
    {
        return view('mainbranch.variant');
    }

    // datatable / AJAX list
    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = Variant::from('variant as v')   // your table name is `variant`
            ->leftJoin('models as m', 'v.modelsId', '=', 'm.id')
            ->select([
                'v.id',
                'v.variantName',
                'v.subsidy',
                'v.brochure',
                'v.modelsId',
                'm.modelName',
                'v.status',
                DB::raw("DATE_FORMAT(v.created, '%d-%m-%Y') as created") // <-- use v.created
            ])
            ->where('v.companyId', $companyId)
            ->where('v.delete', false);

        $total = $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('v.variantName', 'like', "%{$search}%")
                ->orWhere('m.modelName', 'like', "%{$search}%");
            });
        }

        $filtered = $base->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'v.id',1=>'v.variantName',2=>'m.modelName',3=>'v.exShowroomPrice',4=>'v.status'];
        $orderBy = $columnsMap[$orderIndex] ?? 'v.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }
            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'variantName' => $r->variantName,
                'subsidy' => $r->subsidy,
                'brochure' => $r->brochure,
                'modelsId' => $r->modelsId,
                'modelName' => $r->modelName ?? '',
                'status' => $r->status ? 'Active' : 'Inactive',
                'created' => $r->created,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => (int)$total,
            'recordsFiltered' => (int)$filtered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('company_id');
        $addType = Session::get('app_mode');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        DB::beginTransaction();

        try {
            // ---------- Save Variant ----------
            $variantData = $request->only([
                'modelsId',
                'GSTType',
                'variantName',
                'subsidy',
            ]);

            if ($request->hasFile('brochure')) {
                $file = $request->file('brochure');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('upload/brochures'), $filename);

                $variantData['brochure'] = $filename;
            }

            $variantData['companyId'] = $companyId;
            $variantData['addType'] = $addType;
            $variantData['status'] = $request->status ? 1 : 0;

            // Create main variant
            $variant = Variant::create($variantData);

            DB::commit();

            return response()->json(['success' => 'Variant saved successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // get single variant for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $variant = Variant::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$variant) return response()->json(['error' => 'Not found'], 404);

        $variantdetails = Variantdetails::where('variantId', $id)->where('companyId', $companyId)->where('delete', false)->get();
        return response()->json([
            'id' => $encryptedId,
            'data' => $variant,
            'variantdetails' => $variantdetails
        ]);
    }

    // update variant (HARD delete accessories)
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $variant = Variant::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$variant) {
            return response()->json(['error' => 'Not found'], 404);
        }

        // Update Variant Main Data
        $data = $request->only([
            'variantName',
            'subsidy',
        ]);

        if ($request->hasFile('brochure')) {
            $file = $request->file('brochure');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/brochures'), $filename);

            $data['brochure'] = $filename;
        }

        $variant->fill($data);
        $variant->status = $request->has('status')
            ? (int) $request->status
            : $variant->status;

        $variant->save();

        return response()->json(['success' => 'Variant updated successfully.']);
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
        $variant = Variant::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$variant) return response()->json(['error' => 'Not found'], 404);

        // CHECK: Colour table me use ho raha hai ya nahi
        $isUsed = Colour::where('variantId', $id)
                    ->where('delete', 0)
                    ->exists();

        if ($isUsed) {
            return response()->json([
                'error' => 'Variant is already used in colour. Cannot delete.'
            ], 400);
        }

        $variant->delete = true;
        $variant->save();

        return response()->json(['success' => 'Variant deleted successfully.']);
    }

    public function variantList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional modelsId from query (e.g. /variant/list?modelsId=5)
        $modelsId = $request->input('modelsId', null);

        $query = DB::table('variant')
            ->select('id', 'variantName', 'modelsId','purchasePrice','purchasePriceTax') // include modelsId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if modelsId provided and not empty, filter by it
        if (!is_null($modelsId) && $modelsId !== '') {
            $query->where('modelsId', $modelsId);
        }

        $rows = $query->orderBy('variantName')->get();

        return response()->json($rows);
    }

    public function colourVariantList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional modelsId from query (e.g. /variant/list?modelsId=5)
        $modelsId = $request->input('modelsId', null);

        $query = DB::table('variant')
            ->select('id', 'variantName', 'modelsId','purchasePrice','purchasePriceTax') // include modelsId if useful
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where(function ($q) {
                $q->where('variantPriceAdd', 1)
                ->orWhere('addType', 'workshop');
            });

        // if modelsId provided and not empty, filter by it
        if (!is_null($modelsId) && $modelsId !== '') {
            $query->where('modelsId', $modelsId);
        }

        $rows = $query->orderBy('variantName')->get();

        return response()->json($rows);
    }

    public function employeeVariantList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional modelsId from query (e.g. /variant/list?modelsId=5)
        $modelsId = $request->input('modelsId', null);

        $query = DB::table('variant')
            ->select('id', 'variantName', 'modelsId','purchasePrice','purchasePriceTax') // include modelsId if useful
            ->where('companyId', $companyId)
            ->where('delete', false);

        // if modelsId provided and not empty, filter by it
        if (!is_null($modelsId) && $modelsId !== '') {
            $query->where('modelsId', $modelsId);
        }

        $rows = $query->orderBy('variantName')->get();

        return response()->json($rows);
    }

    public function getVariantDetails(Request $request)
    {
        $variant = Variant::find($request->variantId);

        if (!$variant) {
            return response()->json(['status' => false]);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'exShowroomPrice' => $variant->exShowroomPrice,
                'subsidy' => $variant->subsidy,
                'exShowroomPriceTax' => $variant->exShowroomPriceTax,
                'insurance' => $variant->insurance,
                'roadSideAssistance' => $variant->roadSideAssistance,
                'roadSideAssistanceTax' => $variant->roadSideAssistanceTax,
                'exWarranty3_2' => $variant->exWarranty3_2,
                'exWarranty3_2Tax' => $variant->exWarranty3_2Tax,
                'hypothecationCharge' => $variant->hypothecationCharge,
                'RTORegistrationCharge' => $variant->RTORegistrationCharge,
                'RTORegistrationChargeTax' => $variant->RTORegistrationChargeTax,
                'hsrpCharge' => $variant->hsrpCharge,
                'hsrpChargeTax' => $variant->hsrpChargeTax,
                'pdi' => $variant->pdi,
                'pdiTax' => $variant->pdiTax,
            ]
        ]);
    }

    public function employeeGetVariantDetails(Request $request)
    {
        $variant = Variant::find($request->variantId);

        if (!$variant) {
            return response()->json(['status' => false]);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'exShowroomPrice' => $variant->exShowroomPrice,
                'subsidy' => $variant->subsidy,
                'exShowroomPriceTax' => $variant->exShowroomPriceTax,
                'insurance' => $variant->insurance,
                'roadSideAssistance' => $variant->roadSideAssistance,
                'roadSideAssistanceTax' => $variant->roadSideAssistanceTax,
                'exWarranty3_2' => $variant->exWarranty3_2,
                'exWarranty3_2Tax' => $variant->exWarranty3_2Tax,
                'hypothecationCharge' => $variant->hypothecationCharge,
                'RTORegistrationCharge' => $variant->RTORegistrationCharge,
                'RTORegistrationChargeTax' => $variant->RTORegistrationChargeTax,
                'hsrpCharge' => $variant->hsrpCharge,
                'hsrpChargeTax' => $variant->hsrpChargeTax,
                'pdi' => $variant->pdi,
                'pdiTax' => $variant->pdiTax,
            ]
        ]);
    }

    public function getVariantAccessories(Request $request)
    {
        $companyId = Session::get('company_id');

        $variantId = $request->variantId;

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $accessories = DB::table('variantdetails')
            ->leftJoin('accessoriesitem', 'variantdetails.accessoriesitemId', '=', 'accessoriesitem.id')
            ->where('variantdetails.companyId', $companyId)
            ->where('variantdetails.variantId', $variantId)
            ->where('variantdetails.delete', 0)
            ->select(
                'accessoriesitem.id',
                'accessoriesitem.itemName',
                'accessoriesitem.HSNCode',
                'accessoriesitem.taxSlab',
                'accessoriesitem.purchesePrice',
                'accessoriesitem.salesPrice',
                'accessoriesitem.calculatedSalesPrice',
            )
            ->get();

        // quotationSetting logic
        $accessories = $accessories->map(function ($item) use ($usercompany) {
            $item->activestatus = ($usercompany->quotationSetting == 'Yes') ? 1 : 0;
            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $accessories
        ]);
    }

    public function employeeGetVariantAccessories(Request $request)
    {
        $companyId = Session::get('company_id');

        $variantId = $request->variantId;

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $accessories = DB::table('variantdetails')
            ->leftJoin('accessoriesitem', 'variantdetails.accessoriesitemId', '=', 'accessoriesitem.id')
            ->where('variantdetails.companyId', $companyId)
            ->where('variantdetails.variantId', $variantId)
            ->where('variantdetails.delete', 0)
            ->select(
                'accessoriesitem.id',
                'accessoriesitem.itemName',
                'accessoriesitem.HSNCode',
                'accessoriesitem.taxSlab',
                'accessoriesitem.purchesePrice',
                'accessoriesitem.salesPrice',
                'accessoriesitem.calculatedSalesPrice',
            )
            ->get();

        // quotationSetting logic
        $accessories = $accessories->map(function ($item) use ($usercompany) {
            $item->activestatus = ($usercompany->quotationSetting == 'Yes') ? 1 : 0;
            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $accessories
        ]);
    }

}
