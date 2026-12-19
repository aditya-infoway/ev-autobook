<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Subdealervariant;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Variantdetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SubDealerVariantPriceController extends Controller
{
    public function index()
    {
        return view('branch.sub_dealer_variant_price');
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

        $base = Variant::from('subdealervariant as sdv')
            ->leftJoin('models as m', 'sdv.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'sdv.variantId', '=', 'v.id')
            ->select([
                'sdv.id',
                'sdv.modelsId',
                'm.modelName',
                'v.variantName',
                'sdv.exShowroomPrice',
                'sdv.exShowroomPriceTax',
                'sdv.insurance',
                'sdv.roadSideAssistance',
                'sdv.roadSideAssistanceTax',
                'sdv.RTORegistrationCharge',
                'sdv.RTORegistrationChargeTax',
                'sdv.exWarranty3_2',
                'sdv.exWarranty3_2Tax',
                'sdv.hypothecationCharge',
                'sdv.hsrpCharge',
                DB::raw("DATE_FORMAT(sdv.created, '%d-%m-%Y') as created")
            ])
            ->where('sdv.companyId', $companyId)
            ->where('sdv.delete', false);

            if ($moduleType !== 'all') {
                $base->where('sdv.addType', $moduleType);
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
        $columnsMap = [0=>'sdv.id',1=>'v.variantName',2=>'m.modelName',3=>'sdv.exShowroomPrice'];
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
                'exShowroomPrice' => $r->exShowroomPrice.' ('.$r->exShowroomPriceTax.'%)',
                'insurance' => $r->insurance,
                'roadSideAssistance' => $r->roadSideAssistance.' ('.$r->roadSideAssistanceTax.'%)',
                'RTORegistrationCharge' => $r->RTORegistrationCharge.' ('.$r->RTORegistrationChargeTax.'%)',
                'exWarranty3_2' => $r->exWarranty3_2.' ('.$r->exWarranty3_2Tax.'%)',
                'hypothecationCharge' => $r->hypothecationCharge,
                'hsrpCharge' => $r->hsrpCharge,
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
