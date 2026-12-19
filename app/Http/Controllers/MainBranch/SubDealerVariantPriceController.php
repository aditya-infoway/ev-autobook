<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Subdealervariant;
use App\Models\Subdealervarianthistory;
use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Variantdetails;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SubDealerVariantPriceController extends Controller
{
    public function index()
    {
        return view('mainbranch.sub_dealer_variant_price');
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
                'sdv.hsrpChargeTax',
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
                'hsrpCharge' => $r->hsrpCharge.' ('.$r->hsrpChargeTax.'%)',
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

        $request->validate([
            'variantId' => [
                'required',
                Rule::unique('subdealervariant', 'variantId')
                    ->where(function ($query) use ($companyId) {
                        return $query->where('companyId', $companyId)
                                    ->where('delete', 0);
                    }),
            ],
        ], [
            'variantId.required' => 'Please select variant.',
            'variantId.unique'   => 'This variant is already added.',
        ]);

        DB::beginTransaction();

        try {

           $variantData = $request->only([
                'modelsId',
                'variantId',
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

            $variantData['companyId'] = $companyId;
            $variantData['addType'] = $addType;

            $variant = Subdealervariant::create($variantData);

            DB::commit();

            return response()->json(['success' => 'Sub dealer variant price saved successfully.']);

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
        $variant = Subdealervariant::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$variant) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $variant
        ]);
    }

    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $variant = Subdealervariant::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$variant) {
            return response()->json(['error' => 'Not found'], 404);
        }

        // $request->validate([
        //     'variantId' => [
        //         'required',
        //         Rule::unique('subdealervariant', 'variantId')
        //             ->ignore($variant->id)
        //             ->where(function ($query) use ($companyId) {
        //                 return $query->where('companyId', $companyId)
        //                             ->where('delete', 0);
        //             }),
        //     ],
        // ], [
        //     'variantId.required' => 'Please select variant.',
        //     'variantId.unique'   => 'This variant is already added.',
        // ]);

        // Update Variant Main Data
        $data = $request->only([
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

        return response()->json(['success' => 'Sub dealer variant price updated successfully.']);
    }

    // Plus button submit -> current data history me, naya data subdealervariant me
    public function storeHistory(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $variant = Subdealervariant::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->first();

        if (!$variant) {
            return response()->json(['error' => 'Not found'], 404);
        }

        // ---------- CHANGE CHECK: agar kuch bhi change nahi hua to error ----------
        $compareFields = [
            'exShowroomPrice','exShowroomPriceTax','insurance',
            'roadSideAssistance','roadSideAssistanceTax',
            'RTORegistrationCharge','RTORegistrationChargeTax',
            'exWarranty3_2','exWarranty3_2Tax','hypothecationCharge',
            'hsrpCharge','hsrpChargeTax','pdi','pdiTax','salesPrice'
        ];

        $hasChanged = false;

        foreach ($compareFields as $field) {
            $oldValue = (float) $variant->{$field};
            $newValue = (float) $request->input($field, 0);

            // float compare (2 decimal tak round karke, taaki 0.000001 jaisa farak na aaye)
            if (round($oldValue, 2) !== round($newValue, 2)) {
                $hasChanged = true;
                break;
            }
        }

        if (!$hasChanged) {
            return response()->json([
                'error' => 'No changes detected. Please modify at least one value before saving.'
            ], 422);
        }
        // ---------- CHANGE CHECK END ----------

        DB::beginTransaction();

        try {
            // 1) Purana (current) data history table me save karo
            Subdealervarianthistory::create([
                'companyId'                => $variant->companyId,
                'subdealervariantId'       => $variant->id,
                'modelsId'                 => $variant->modelsId,
                'variantId'                => $variant->variantId,
                'exShowroomPrice'          => $variant->exShowroomPrice,
                'exShowroomPriceTax'       => $variant->exShowroomPriceTax,
                'insurance'                => $variant->insurance,
                'roadSideAssistance'       => $variant->roadSideAssistance,
                'roadSideAssistanceTax'    => $variant->roadSideAssistanceTax,
                'RTORegistrationCharge'    => $variant->RTORegistrationCharge,
                'RTORegistrationChargeTax' => $variant->RTORegistrationChargeTax,
                'exWarranty3_2'            => $variant->exWarranty3_2,
                'exWarranty3_2Tax'         => $variant->exWarranty3_2Tax,
                'hypothecationCharge'      => $variant->hypothecationCharge,
                'hsrpCharge'               => $variant->hsrpCharge,
                'hsrpChargeTax'            => $variant->hsrpChargeTax,
                'pdi'                      => $variant->pdi,
                'pdiTax'                   => $variant->pdiTax,
                'salesPrice'               => $variant->salesPrice,
                'addType'                  => $variant->addType,
                'effectiveDate'            => $variant->effectiveDate,
            ]);

            // 2) Naya data (plus modal se) subdealervariant me update karo
            $newData = $request->only([
                'exShowroomPrice','exShowroomPriceTax','insurance',
                'roadSideAssistance','roadSideAssistanceTax',
                'RTORegistrationCharge','RTORegistrationChargeTax',
                'exWarranty3_2','exWarranty3_2Tax','hypothecationCharge',
                'hsrpCharge','hsrpChargeTax','pdi','pdiTax','salesPrice'
            ]);

            $variant->fill($newData);
            $variant->effectiveDate = now()->toDateString();
            $variant->save();

            DB::commit();

            return response()->json(['success' => 'History saved & price updated successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Stock transfer dropdown ke liye: current + history dono se dates
    public function historyDates($encryptedId)
    {
        try {
            $subdealervariantId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $variant = Subdealervariant::where('id', $subdealervariantId)
            ->where('companyId', $companyId)
            ->first();

        $list = collect();

        if ($variant) {
            $list->push([
                'type'         => 'current',
                'source_id'    => $variant->id,
                'encrypted_id' => Crypt::encryptString('current-'.$variant->id),
                'date'         => Carbon::parse($variant->effectiveDate)->format('d-m-Y'),
            ]);
        }

        $history = Subdealervarianthistory::where('subdealervariantId', $subdealervariantId)
            ->where('companyId', $companyId)
            ->orderBy('effectiveDate', 'desc')
            ->get();

        foreach ($history as $h) {
            $list->push([
                'type'         => 'history',
                'source_id'    => $h->id,
                'encrypted_id' => Crypt::encryptString('history-'.$h->id),
                'date'         => Carbon::parse($h->effectiveDate)->format('d-m-Y'),
            ]);
        }

        return response()->json($list->values());
    }

        // Eye icon click -> full history list (current + history) table format me
    public function historyList($encryptedId)
    {
        try {
            $subdealervariantId = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');

        $variant = Subdealervariant::where('id', $subdealervariantId)
            ->where('companyId', $companyId)
            ->first();

        $list = collect();

        if ($variant) {
            $list->push([
                'type'                      => 'Current',
                'date'                      => Carbon::parse($variant->effectiveDate)->format('d-m-Y'),
                'exShowroomPrice'           => $variant->exShowroomPrice,
                'exShowroomPriceTax'        => $variant->exShowroomPriceTax,
                'insurance'                 => $variant->insurance,
                'roadSideAssistance'        => $variant->roadSideAssistance,
                'roadSideAssistanceTax'     => $variant->roadSideAssistanceTax,
                'RTORegistrationCharge'     => $variant->RTORegistrationCharge,
                'RTORegistrationChargeTax'  => $variant->RTORegistrationChargeTax,
                'exWarranty3_2'             => $variant->exWarranty3_2,
                'exWarranty3_2Tax'          => $variant->exWarranty3_2Tax,
                'hypothecationCharge'       => $variant->hypothecationCharge,
                'hsrpCharge'                => $variant->hsrpCharge,
                'hsrpChargeTax'             => $variant->hsrpChargeTax,
                'pdi'                       => $variant->pdi,
                'pdiTax'                    => $variant->pdiTax,
                'salesPrice'                => $variant->salesPrice,
            ]);
        }

        $history = Subdealervarianthistory::where('subdealervariantId', $subdealervariantId)
            ->where('companyId', $companyId)
            ->orderBy('effectiveDate', 'desc')
            ->get();

        foreach ($history as $h) {
            $list->push([
                'type'                      => 'History',
                'date'                      => Carbon::parse($h->effectiveDate)->format('d-m-Y'),
                'exShowroomPrice'           => $h->exShowroomPrice,
                'exShowroomPriceTax'        => $h->exShowroomPriceTax,
                'insurance'                 => $h->insurance,
                'roadSideAssistance'        => $h->roadSideAssistance,
                'roadSideAssistanceTax'     => $h->roadSideAssistanceTax,
                'RTORegistrationCharge'     => $h->RTORegistrationCharge,
                'RTORegistrationChargeTax'  => $h->RTORegistrationChargeTax,
                'exWarranty3_2'             => $h->exWarranty3_2,
                'exWarranty3_2Tax'          => $h->exWarranty3_2Tax,
                'hypothecationCharge'       => $h->hypothecationCharge,
                'hsrpCharge'                => $h->hsrpCharge,
                'hsrpChargeTax'             => $h->hsrpChargeTax,
                'pdi'                       => $h->pdi,
                'pdiTax'                    => $h->pdiTax,
                'salesPrice'                => $h->salesPrice,
            ]);
        }

        return response()->json($list->values());
    }

}
