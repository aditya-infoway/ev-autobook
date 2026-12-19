<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Variantdetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class VariantPriceController extends Controller
{
    public function index()
    {
        return view('mainbranch.variant_price');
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
        $moduleType = $request->input('moduleType', 'all');

        $base = Variant::from('variant as v')
            ->leftJoin('models as m', 'v.modelsId', '=', 'm.id')
            ->select([
                'v.id',
                'v.variantName',
                'v.modelsId',
                'm.modelName',
                'v.purchasePrice',
                'v.purchasePriceTax',
                'v.dealerPrice',
                'v.dealerPriceTax',
                'v.exShowroomPrice',
                'v.exShowroomPriceTax',
                'v.insurance',
                'v.roadSideAssistance',
                'v.roadSideAssistanceTax',
                'v.RTORegistrationCharge',
                'v.RTORegistrationChargeTax',
                'v.exWarranty3_2',
                'v.exWarranty3_2Tax',
                'v.hypothecationCharge',
                'v.hsrpCharge',
                'v.hsrpChargeTax',
                DB::raw("DATE_FORMAT(v.created, '%d-%m-%Y') as created") // <-- use v.created
            ])
            ->where('v.companyId', $companyId)
            ->where('v.delete', false)
            ->where('v.variantPriceAdd', 1);

            if ($moduleType !== 'all') {
                $base->where('v.addType', $moduleType);
            }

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
                'modelsId' => $r->modelsId,
                'modelName' => $r->modelName ?? '',
                'purchasePrice' => $r->purchasePrice.' ('.$r->purchasePriceTax.'%)',
                'dealerPrice' => $r->dealerPrice.' ('.$r->dealerPriceTax.'%)',
                'exShowroomPrice' => $r->exShowroomPrice.' ('.$r->exShowroomPriceTax.'%)',
                'insurance' => $r->insurance,
                'roadSideAssistance' => $r->roadSideAssistance.' ('.$r->roadSideAssistanceTax.'%)',
                'RTORegistrationCharge' => $r->RTORegistrationCharge.' ('.$r->RTORegistrationChargeTax.'%)',
                'exWarranty3_2' => $r->exWarranty3_2.' ('.$r->exWarranty3_2Tax.'%)',
                'hypothecationCharge' => $r->hypothecationCharge,
                'hsrpCharge' => $r->hsrpCharge.' ('.$r->hsrpChargeTax.'%)',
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
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        DB::beginTransaction();

        try {
            // ---------- Save Variant ----------
            $id = $request->variantId;

            $variant = Variant::where('id', $id)
                ->where('companyId', $companyId)
                ->where('delete', false)
                ->first();

            if (!$variant) {
                return response()->json(['error' => 'Not found'], 404);
            }

            // Update Variant Main Data
            $data = $request->only([
                'purchasePrice',
                'purchasePriceTax',
                'dealerPrice',
                'dealerPriceTax',
                'exShowroomPrice',
                'exShowroomPriceTax',
                'insurance',
                'roadSideAssistance',
                'roadSideAssistanceTax',
                'RTORegistrationCharge',
                'RTORegistrationChargeTax',
                'exWarranty3_2',
                'exWarranty3_2Tax',
                'hypothecationCharge',
                'hsrpCharge',
                'hsrpChargeTax',
                'pdi',
                'pdiTax',
                'salesPrice'
            ]);

            $variant->fill($data);
            $variant->variantPriceAdd = 1;

            $variant->save();

            // ---------- Save Accessories (variantdetails) ----------
            if ($request->has('sparepartitemId')) {

                $accessoryIds = $request->input('sparepartitemId');

                foreach ($accessoryIds as $itemId) {
                    if (!empty($itemId)) {
                        Variantdetails::create([
                            'companyId'          => $companyId,
                            'variantId'          => $variant->id,
                            'sparepartitemId'  => $itemId,
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json(['success' => 'Variant price saved successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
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
            'purchasePrice',
            'purchasePriceTax',
            'dealerPrice',
            'dealerPriceTax',
            'exShowroomPrice',
            'exShowroomPriceTax',
            'insurance',
            'roadSideAssistance',
            'roadSideAssistanceTax',
            'RTORegistrationCharge',
            'RTORegistrationChargeTax',
            'exWarranty3_2',
            'exWarranty3_2Tax',
            'hypothecationCharge',
            'hsrpCharge',
            'hsrpChargeTax',
            'pdi',
            'pdiTax',
            'salesPrice'
        ]);

        $variant->fill($data);

        $variant->save();

        // HARD DELETE old accessories
        Variantdetails::where('variantId', $id)
            ->where('companyId', $companyId)
            ->delete();

        // Insert new accessories
        $accessories = $request->editAccessoriesitemId 
                        ?? $request->editAccessoriesitemId 
                        ?? [];

        if (!empty($accessories)) {
            foreach ($accessories as $accId) {
                if (!empty($accId)) {
                    Variantdetails::create([
                        'companyId'         => $companyId,
                        'variantId'         => $id,
                        'sparepartitemId' => $accId
                    ]);
                }
            }
        }

        return response()->json(['success' => 'Variant price updated successfully.']);
    }

    public function variantList(Request $request)
    {
        $companyId = Session::get('company_id');

        // optional modelsId from query (e.g. /variant/list?modelsId=5)
        $modelsId = $request->input('modelsId', null);

        $query = DB::table('variant')
            ->select('id', 'variantName', 'modelsId','purchasePrice','purchasePriceTax','subsidy') // include modelsId if useful
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('variantPriceAdd', 0);

        // if modelsId provided and not empty, filter by it
        if (!is_null($modelsId) && $modelsId !== '') {
            $query->where('modelsId', $modelsId);
        }

        $rows = $query->orderBy('variantName')->get();

        return response()->json($rows);
    }

}
