<?php

namespace App\Http\Controllers\Branch;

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
        return view('branch.variant_price');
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

        $base = Variant::from('variant as v')
            ->leftJoin('models as m', 'v.modelsId', '=', 'm.id')
            ->select([
                'v.id',
                'v.variantName',
                'v.modelsId',
                'm.modelName',
                'v.purchasePrice',
                'v.purchasePriceTax',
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

}
