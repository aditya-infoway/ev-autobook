<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\DB;

// Close page, invoice page aur PDF teeno ka bill yahin se banta hai
trait BuildsJobCardBill
{
    private function splitGst(float $amount, float $tax, bool $sameState): array
    {
        if ($sameState) {
            $half = round($amount * ($tax / 2) / 100, 2);
            return ['cgst' => $half, 'sgst' => $half, 'igst' => 0.0, 'netAmount' => round($amount + $half * 2, 2)];
        }
        $igst = round($amount * $tax / 100, 2);
        return ['cgst' => 0.0, 'sgst' => 0.0, 'igst' => $igst, 'netAmount' => round($amount + $igst, 2)];
    }

    // Har part ki net qty (Issue - Return)
    private function partRows(int $jobcardId, bool $oldInvoice)
    {
        [$head, $item, $key] = $oldInvoice
            ? ['jobcardsolution', 'jobcardsolutionitem', 'solutionId']
            : ['jobcardpartrequest', 'jobcardpartrequestitem', 'requestId'];

        return DB::table("$item as i")
            ->join("$head as s", 's.id', '=', "i.$key")
            ->join('sparepartitem as spi', 'spi.id', '=', 'i.sparepartitemId')
            ->where('s.jobcardId', $jobcardId)
            ->where('s.delete', 0)
            ->where('i.delete', 0)
            ->groupBy('spi.id', 'spi.codeNo', 'spi.itemName', 'spi.HSNCode', 'spi.unit', 'spi.salesPrice', 'spi.taxSlab')
            ->havingRaw("SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) > 0")
            ->orderBy('spi.itemName')
            ->selectRaw("spi.id, spi.codeNo, spi.itemName, spi.HSNCode as hsnCode, spi.unit, spi.salesPrice, spi.taxSlab,
                         SUM(CASE WHEN s.type = 'Return' THEN -i.qty ELSE i.qty END) AS qty")
            ->get();
    }

    // Job card ka poora bill (party + parts + labour + totals). details(), show() aur store() teeno yahi use karte hain.
    private function buildBill(int $jobcardId, $companyId): ?array
    {
        $jc = DB::table('jobcard as jc')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'jc.useraccountId')
            ->leftJoin('city as ct', 'ct.id', '=', 'ua.cityId')
            ->leftJoin('models as jm',  'jm.id',  '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id',  '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id', '=', 'jc.colourId')
            ->where('jc.id', $jobcardId)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->select(
                'jc.id', 'jc.jobCardNo', 'jc.status', 'jc.useraccountId', 'jc.registrationNo', 'jc.chassisNo', 'jc.kms',
                'jc.jcInvoiceNo', 'jc.jcPartAmount',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                'ua.accountName', 'ua.mobileNo', 'ua.stateId as partyStateId', 'ct.cityName',
                DB::raw("COALESCE(jm.modelName,  jc.customModelName)   as modelName"),
                DB::raw("COALESCE(jv.variantName, jc.customVariantName) as variantName"),
                DB::raw("COALESCE(jco.colourName, jc.customColourName)  as colourName")
            )
            ->first();

        if (!$jc) return null;

        // Same state => CGST+SGST, alag state => IGST
        $companyStateId = (int) DB::table('usercompany')->where('companyId', $companyId)->value('stateId');
        $sameState = !$jc->partyStateId || (int) $jc->partyStateId === $companyStateId;

        // Parts: store manager ki request se (Issue - Return), rate aur GST sparepartitem se.
        // Exception: purana invoice (parts amount hai, par koi request nahi) super admin entry se hi dikhega.
        $oldInvoice = $jc->jcInvoiceNo && (float) $jc->jcPartAmount > 0
            && !DB::table('jobcardpartrequest')->where('jobcardId', $jobcardId)->where('delete', 0)->exists();

        $parts = $this->partRows($jobcardId, $oldInvoice)
            ->map(function ($p) use ($sameState) {
                $qty    = round((float) $p->qty, 3);
                $rate   = (float) $p->salesPrice;
                $tax    = (float) $p->taxSlab;
                $amount = round($qty * $rate, 2);

                return array_merge([
                    'sparepartitemId' => $p->id,
                    'code'    => $p->codeNo,
                    'name'    => $p->itemName,
                    'hsnCode' => $p->hsnCode,
                    'unit'    => $p->unit,
                    'qty'     => $qty,
                    'rate'    => $rate,
                    'amount'  => $amount,
                    'taxSlab' => $tax,
                ], $this->splitGst($amount, $tax, $sameState));
            })->values();

        // Labour
        $labour = DB::table('jobcardlabourentryitem as li')
            ->join('jobcardlabourentry as le', 'le.id', '=', 'li.entryId')
            ->leftJoin('labourcode as lc', 'lc.id', '=', 'li.labourcodeId')
            ->where('le.jobcardId', $jobcardId)
            ->where('le.delete', 0)
            ->where('li.delete', 0)
            ->orderBy('li.id')
            ->get(['li.labourcodeId', 'lc.labourCode', 'lc.labourName', 'lc.hsnCode', 'li.qty', 'li.rate', 'li.amount', 'li.taxSlab'])
            ->map(function ($l) use ($sameState) {
                $amount = round((float) $l->amount, 2);
                $tax    = (float) $l->taxSlab;

                return array_merge([
                    'labourcodeId' => $l->labourcodeId,
                    'code'    => $l->labourCode,
                    'name'    => $l->labourName,
                    'hsnCode' => $l->hsnCode,
                    'unit'    => '',
                    'qty'     => (float) $l->qty,
                    'rate'    => (float) $l->rate,
                    'amount'  => $amount,
                    'taxSlab' => $tax,
                ], $this->splitGst($amount, $tax, $sameState));
            })->values();

        $all = $parts->concat($labour);

        $taxable = round($all->sum('amount'), 2);
        $cgst    = round($all->sum('cgst'), 2);
        $sgst    = round($all->sum('sgst'), 2);
        $igst    = round($all->sum('igst'), 2);
        $gst     = round($cgst + $sgst + $igst, 2);
        $actual  = round($taxable + $gst, 2);
        $ground  = round($actual);

        return [
            'jobcard'   => $jc,
            'sameState' => $sameState,
            'parts'     => $parts,
            'labour'    => $labour,
            'summary'   => [
                'partAmount'   => round($parts->sum('amount'), 2),
                'labourAmount' => round($labour->sum('amount'), 2),
                'taxable'      => $taxable,
                'cgst'         => $cgst,
                'sgst'         => $sgst,
                'igst'         => $igst,
                'gst'          => $gst,
                'actual'       => $actual,
                'roundAmount'  => round($ground - $actual, 2),
                'grandTotal'   => (float) $ground,
            ],
        ];
    }
}