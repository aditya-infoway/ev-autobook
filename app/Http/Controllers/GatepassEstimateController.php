<?php

namespace App\Http\Controllers;

use App\Models\Gatepass;
use App\Models\Gatepassestimate;
use App\Models\Gatepassestimatedetails;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class GatepassEstimateController extends Controller
{

    public function create($id)
    {
        $gatepass = $this->findGatepass($id);

        // Estimate pehle se bana hai to dobara nahi banega
        if ($this->estimateExists($gatepass->id)) {
            return redirect()->route('gate-pass');
        }

        $estimateNo = $this->generateEstimateNo(Session::get('companyId'));
        $encId      = $id;

        return view('pages.gate_pass_estimate', compact('gatepass', 'estimateNo', 'encId'));
    }

    public function spareParts()
    {
        $items = DB::table('sparepartitem')
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->orderBy('itemName')
            ->get(['id', 'itemName', 'codeNo', 'HSNCode', 'listofGroup', 'unit', 'taxSlab', 'salesPrice']);

        return response()->json($items);
    }

    public function store(Request $request, $id)
    {
        $gatepass = $this->findGatepass($id);
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $request->validate([
            'estimateDate'           => 'required',

            'labours'                => 'nullable|array|required_without:parts',
            'labours.*.labourcodeId' => 'required|integer|exists:labourcode,id',
            'labours.*.qty'          => 'required|numeric|min:0.01',
            'labours.*.rate'         => 'required|numeric|min:0',
            'labours.*.taxSlab'      => 'nullable|numeric|min:0',

            'parts'                  => 'nullable|array',
            'parts.*.sparepartitemId' => [
                'required',
                'integer',
                Rule::exists('sparepartitem', 'id')->where(function ($q) use ($companyId) {
                    $q->where('companyId', $companyId)->where('delete', 0);
                }),
            ],
            'parts.*.qty'            => 'required|numeric|min:0.01',
            'parts.*.salesPrice'     => 'required|numeric|min:0',
            'parts.*.taxSlab'        => 'nullable|numeric|min:0',
            'parts.*.discount'       => 'nullable|numeric|min:0|max:100',
        ], [
            'labours.required_without' => 'Please add at least one labour or part.',
        ]);

        // ── Labour totals (server-side) ──
        $labourTotal = 0;
        $labourTax   = 0;
        $rows        = [];

        foreach ($request->input('labours', []) as $row) {
            $qty    = (float) $row['qty'];
            $rate   = (float) $row['rate'];
            $tax    = (float) ($row['taxSlab'] ?? 0);
            $amount = round($rate * $qty, 2);
            $cgst   = round($amount * ($tax / 2) / 100, 2);
            $sgst   = $cgst;

            $labourTotal += $amount;
            $labourTax   += $cgst + $sgst;

            $rows[] = [
                'type'         => 'Labour',
                'labourcodeId' => (int) $row['labourcodeId'],
                'qty'          => $qty,
                'rate'         => $rate,
                'amount'       => $amount,
                'taxSlab'      => $tax,
                'cgst'         => $cgst,
                'sgst'         => $sgst,
                'netAmount'    => round($amount + $cgst + $sgst, 2),
            ];
        }

        // ── Part totals (server-side) ──
        $partTotal = 0;
        $partTax   = 0;

        foreach ($request->input('parts', []) as $row) {
            $qty        = (float) $row['qty'];
            $rate       = (float) $row['salesPrice'];
            $tax        = (float) ($row['taxSlab'] ?? 0);
            $disc       = (float) ($row['discount'] ?? 0);
            $amount     = round($rate * $qty, 2);
            $discAmount = round($amount * $disc / 100, 2);
            $afterDisc  = round($amount - $discAmount, 2);
            $cgst       = round($afterDisc * ($tax / 2) / 100, 2);
            $sgst       = $cgst;

            $partTotal += $afterDisc;
            $partTax   += $cgst + $sgst;

            $rows[] = [
                'type'       => 'Part',
                'sparepartitemId' => (int) $row['sparepartitemId'],
                'qty'        => $qty,
                'rate'       => $rate,
                'amount'     => $amount,
                'discount'   => $disc,
                'discAmount' => $discAmount,
                'taxSlab'    => $tax,
                'cgst'       => $cgst,
                'sgst'       => $sgst,
                'netAmount'  => round($afterDisc + $cgst + $sgst, 2),
            ];
        }

        DB::beginTransaction();

        try {
            // Gate pass row lock, taaki ek gate pass ke 2 estimate na bane
            Gatepass::where('id', $gatepass->id)->lockForUpdate()->first();

            if ($this->estimateExists($gatepass->id)) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => 'Estimate already created for this gate pass.'], 422);
            }

            $estimateDate = now()->format('Y-m-d');
            try {
                $estimateDate = Carbon::createFromFormat('d-m-Y', $request->estimateDate)->format('Y-m-d');
            } catch (\Exception $e) {
                try {
                    $estimateDate = Carbon::parse($request->estimateDate)->format('Y-m-d');
                } catch (\Exception $e2) {
                    $estimateDate = now()->format('Y-m-d');
                }
            }

            $estimate = Gatepassestimate::create([
                'companyId'      => $companyId,
                'companyyearId'  => $companyyearId,
                'gatepassId'     => $gatepass->id,
                'estimateNo'     => $this->generateEstimateNo($companyId),
                'estimateDate'   => $estimateDate,
                'labourTotal'    => round($labourTotal, 2),
                'labourTaxTotal' => round($labourTax, 2),
                'partTotal'      => round($partTotal, 2),
                'partTaxTotal'   => round($partTax, 2),
                'grandTotal'     => round($labourTotal + $labourTax + $partTotal + $partTax, 2),
                'createdBy'      => $companyId,
                'createdType'    => 'Super Admin',
            ]);

            foreach ($rows as $row) {
                Gatepassestimatedetails::create(array_merge($row, [
                    'companyId'          => $companyId,
                    'gatepassestimateId' => $estimate->id,
                    'gatepassId'         => $gatepass->id,
                ]));
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => 'Estimate ' . $estimate->estimateNo . ' saved successfully.',
                'id'      => $estimate->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function print($id)
    {
        try {
            $estimateId = (int) Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(404, 'Invalid ID');
        }

        $companyId = Session::get('companyId');

        // ── Estimate ──
        $estimate = Gatepassestimate::where('id', $estimateId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$estimate) abort(404, 'Record not found');

        // ── Gate pass ──
        $gatepass = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            ->where('gp.id', $estimate->gatepassId)
            ->where('gp.companyId', $companyId)
            ->where('gp.delete', 0)
            ->select(
                'gp.*',
                DB::raw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') as gatePassDate"),
                DB::raw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') as gatePassTime"),
                DB::raw("COALESCE(m.modelName,   gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName,  gp.customColourName)  as colourName")
            )
            ->first();

        if (!$gatepass) abort(404, 'Record not found');

        // ── Company details ──
        $userCompany = UserCompany::leftJoin('state', 'state.id', '=', 'usercompany.stateId')
            ->leftJoin('city', 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select('usercompany.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        // ── Customer voice ──
        $voices = DB::table('gatepassvoice')
            ->where('gatepassId', $gatepass->id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->pluck('voiceText');

        // ── Labour rows ──
        $labours = DB::table('gatepassestimatedetails as d')
            ->leftJoin('labourcode as lc', 'd.labourcodeId', '=', 'lc.id')
            ->where('d.gatepassestimateId', $estimate->id)
            ->where('d.type', 'Labour')
            ->where('d.delete', 0)
            ->orderBy('d.id')
            ->select('d.*', 'lc.labourName', 'lc.labourCode', 'lc.hsnCode')
            ->get();

        // ── Part rows ──
        $parts = DB::table('gatepassestimatedetails as d')
            ->leftJoin('sparepartitem as spi', 'd.sparepartitemId', '=', 'spi.id')
            ->leftJoin('parts as p', 'd.partsId', '=', 'p.id')
            ->where('d.gatepassestimateId', $estimate->id)
            ->where('d.type', 'Part')
            ->where('d.delete', 0)
            ->orderBy('d.id')
            ->select(
                'd.*',
                DB::raw('COALESCE(spi.itemName, p.partName) as partName'),
                DB::raw('COALESCE(spi.codeNo,   p.partCode) as partCode'),
                DB::raw('COALESCE(spi.HSNCode,  p.hsnCode)  as hsnCode')
            )
            ->get();

        $amountInWords = self::numberToWordsIndian($estimate->grandTotal);

        return view('pages.gate_pass_estimate_print', compact(
            'estimate', 'gatepass', 'userCompany', 'voices', 'labours', 'parts', 'amountInWords'
        ));
    }

    private function findGatepass($encId): Gatepass
    {
        try {
            $gpId = Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }

        return Gatepass::where('id', $gpId)
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->firstOrFail();
    }

    private function estimateExists($gatepassId): bool
    {
        return Gatepassestimate::where('gatepassId', $gatepassId)->where('delete', 0)->exists();
    }

}