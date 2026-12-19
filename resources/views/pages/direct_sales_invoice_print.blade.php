<!DOCTYPE html>
<html lang="en">
@php
    $stateCode = fn($o) => $o->iso2 ?? '';

    // Indian number format (8,67,619.05)
    $inr = function ($n) {
        [$int, $dec] = explode('.', number_format((float) $n, 2, '.', ''));
        $neg = false;
        if (str_starts_with($int, '-')) { $neg = true; $int = substr($int, 1); }
        $last3 = substr($int, -3);
        $rest  = substr($int, 0, -3);
        if ($rest !== '') {
            $last3 = ',' . $last3;
            $rest  = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        }
        return ($neg ? '-' : '') . $rest . $last3 . '.' . $dec;
    };

    $invoiceDate = !empty($sales->date)
        ? \Carbon\Carbon::parse($sales->date)->format('d-M-y')
        : '';

    // ---------- Header totals ----------
    $cgst      = (float) $sales->cgstAmount;
    $sgst      = (float) $sales->sgstAmount;
    $igst      = (float) $sales->igstAmount;
    $isIgst    = $igst > 0;

    $freight   = (float) ($sales->freightInsuranceOther ?? 0);

    $grandTotal = round((float) $sales->groundTotal);
    $roundOff   = round($grandTotal - (float) $sales->actualGroundTotal, 2);
    $roundText  = abs($roundOff) > 0
        ? (($roundOff < 0 ? '(-)' : '') . $inr(abs($roundOff)))
        : '-';

    // ---------- Item calculation + HSN wise tax summary ----------
    $totalQty = 0;
    $rows = [];
    $hsnSummary = [];

    foreach ($items as $it) {
        $qty        = (float) $it->quantity;
        $rate       = (float) $it->exShowroomPrice;
        $gstPercent = $it->gstPercent;
        $amount     = round($qty * $rate, 2);

        $totalQty += $qty;

        $rows[] = [
            'name'       => $it->itemName,
            'code'       => $it->codeNo,
            'model'      => $it->modelName,
            'variant'    => $it->variantName,
            'colour'     => $it->colourName,
            'chassisNo'  => $it->chassisNo,
            'motorNo'    => $it->motorNo,
            'batteryNo'  => $it->batteryNo,
            'keyNo'      => $it->keyNo,
            'chargerNo'  => $it->chargerNo,
            'hsn'        => $it->HSNCode,
            'qty'        => $qty,
            'unit'       => 'nos',
            'rate'       => $rate,
            'gstPercent' => $gstPercent,
            'amount'     => $amount,
        ];

        $taxable = $amount + (float) ($it->otherChargesAmount ?? 0);
        $gstAmt  = (float) ($it->gstAmount ?? 0);
        $gstPer  = (float) $it->gstPercent;

        $key = ($it->HSNCode ?? '') . '|' . $gstPer;
        if (!isset($hsnSummary[$key])) {
            $hsnSummary[$key] = ['hsn' => $it->HSNCode, 'rate' => $gstPer, 'taxable' => 0, 'tax' => 0];
        }
        $hsnSummary[$key]['taxable'] += $taxable;
        $hsnSummary[$key]['tax']     += $gstAmt;
    }

    $sumTaxable = array_sum(array_column($hsnSummary, 'taxable'));
    $sumTax     = array_sum(array_column($hsnSummary, 'tax'));

    $fmtRate = fn($r) => rtrim(rtrim(number_format($r, 2), '0'), '.');
@endphp

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>AUTOBOOK - Tax Invoice {{ $sales->billNo }}</title>

    <style>
        @page { size: A4; margin: 8mm; }
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            background: #f5f5f5;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 15px auto;
            padding: 10mm;
            background: #fff;
            box-shadow: 0 0 8px rgba(0,0,0,.25);
        }

        .title { text-align: center; font-weight: bold; font-size: 13px; margin-bottom: 2px; }

        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 3px 5px; vertical-align: top; }

        .box { border: 1px solid #000; }
        .bt { border-top: 1px solid #000; }
        .bb { border-bottom: 1px solid #000; }
        .bl { border-left: 1px solid #000; }
        .br { border-right: 1px solid #000; }
        .b  { font-weight: bold; }
        .c  { text-align: center; }
        .r  { text-align: right; }
        .lbl { font-size: 12px; }

        .top td { height: 53px; }
        .items td.col { height: 140px; }

        .print-btn { text-align: center; margin: 20px; }
        .print-btn button {
            padding: 10px 25px; font-size: 14px; background: #003399;
            color: #fff; border: none; cursor: pointer;
        }

        @media print {
            body { background: none; }
            .page { margin: 0; box-shadow: none; padding: 0; min-height: auto; }
            .print-btn { display: none; }
        }
    </style>
</head>

<body>
<div class="page">

    <div class="title">TAX INVOICE</div>

    {{-- ================= TOP SECTION ================= --}}
    <table class="box" style="table-layout:fixed;">
        <tr>
            {{-- LEFT: Company + Buyer --}}
            <td style="width:50%; padding:0; height:460px;" class="br">
                <div style="padding:4px 5px; line-height:1.55;" class="bb">
                    <div class="b" style="text-transform:uppercase;">{{ $userCompany->companyName }}</div>
                    <div style="text-transform:uppercase;">{{ $userCompany->address1 }}</div>
                    @if(!empty($userCompany->address2))
                        <div style="text-transform:uppercase;">{{ $userCompany->address2 }}</div>
                    @endif
                    <div style="text-transform:uppercase;">{{ $userCompany->cityName }}</div>
                    <div>GSTIN/UIN: {{ $userCompany->GSTNo }}</div>
                    <div>State Name: {{ $userCompany->stateName }}, Code: {{ $stateCode($userCompany) }}</div>
                </div>

                <div style="padding:4px 5px; line-height:1.55;">
                    <div>Buyer</div>
                    <div class="b" style="text-transform:uppercase;">{{ $useraccount->accountName ?? '' }}</div>
                    <div style="text-transform:uppercase;">
                        {{ trim(($useraccount->address1 ?? '') . ' ' . ($useraccount->address2 ?? '')) }}
                    </div>
                    <div style="text-transform:uppercase;">
                        @if(!empty($useraccount->talukaName)) TAL- {{ $useraccount->talukaName }} @endif
                        @if(!empty($useraccount->districtName)) &nbsp; DIST- {{ $useraccount->districtName }} @endif
                    </div>
                    @if(!empty($useraccount->mobileNo))
                        <div>Mobile: {{ $useraccount->mobileNo }}</div>
                    @endif
                    @if(!empty($useraccount->GSTNo))
                        <div>GSTIN/UIN: {{ $useraccount->GSTNo }}</div>
                    @endif
                    <div>State Name: {{ $useraccount->stateName ?? '' }}, Code: {{ $stateCode($useraccount) }}</div>
                </div>
            </td>

            {{-- RIGHT: Reference grid --}}
            <td style="width:50%; padding:0;">
                <table class="top" style="table-layout:fixed;">
                    <tr>
                        <td class="bb br" style="width:50%;">
                            <div class="lbl">Invoice No.</div>
                            <div class="b">{{ $sales->billNo ?? '' }}</div>
                        </td>
                        <td class="bb" style="width:50%;">
                            <div class="lbl">Dated</div>
                            <div class="b">{{ $invoiceDate }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="bb br"><div class="lbl">Delivery Note</div></td>
                        <td class="bb">
                            <div class="lbl">Mode/Terms of Payment</div>
                            <div class="b">{{ strtoupper($sales->terms ?? '') }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="bb br"><div class="lbl">Supplier's Ref.</div></td>
                        <td class="bb"><div class="lbl">Other Reference(s)</div></td>
                    </tr>
                    <tr>
                        <td class="bb br"><div class="lbl">Buyer's Order No.</div></td>
                        <td class="bb"><div class="lbl">Dated</div></td>
                    </tr>
                    <tr>
                        <td class="bb br"><div class="lbl">Despatch Document No.</div></td>
                        <td class="bb"><div class="lbl">Delivery Note Date</div></td>
                    </tr>
                    <tr>
                        <td class="bb br"><div class="lbl">Despatched through</div></td>
                        <td class="bb"><div class="lbl">Destination</div></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="height:90px; border:0;">
                            <div class="lbl">Terms of Delivery</div>
                            @if(!empty($sales->narration))
                                <div class="b" style="margin-top:4px; text-transform:uppercase;">{{ $sales->narration }}</div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- ================= ITEMS ================= --}}
    <table class="items" style="table-layout:fixed; border:1px solid #000; border-top:0;">
        <thead>
            <tr class="bb">
                <th class="br" style="width:7%;  font-weight:normal;">Sr No.</th>
                <th class="br" style="width:37%; font-weight:normal;">Description of Goods</th>
                <th class="br" style="width:12%; font-weight:normal;">HSN/SAC</th>
                <th class="br" style="width:6%;  font-weight:normal;">Unit</th>
                <th class="br" style="width:11%; font-weight:normal;">Quantity</th>
                <th class="br" style="width:13%; font-weight:normal;">Rate</th>
                <th class="br" style="width:11%; font-weight:normal;">Tax</th>
                <th style="width:14%; font-weight:normal;">Amount</th>
            </tr>
        </thead>
        <tbody>
            {{-- item rows --}}
            @foreach($rows as $i => $row)
            <tr>
                <td class="br c">{{ $i + 1 }}</td>
                <td class="br" style="line-height:1.6;">
                    <div class="b" style="text-transform:uppercase;">{{ $row['name'] }}</div>
                    @if(!empty($row['code']))
                        <div>CODE - {{ $row['code'] }}</div>
                    @endif
                    @if(!empty($row['model']) || !empty($row['variant']) || !empty($row['colour']))
                        <div style="text-transform:uppercase;">
                            {{ trim(($row['model'] ?? '') . ' ' . ($row['variant'] ?? '') . ' ' . ($row['colour'] ?? '')) }}
                        </div>
                    @endif
                    @if(!empty($row['chassisNo']))
                        <div>CHASSIS NO - {{ $row['chassisNo'] }}</div>
                    @endif
                    @if(!empty($row['motorNo']))
                        <div>MOTOR NO - {{ $row['motorNo'] }}</div>
                    @endif
                    @if(!empty($row['batteryNo']))
                        <div>BATTERY NO - {{ $row['batteryNo'] }}</div>
                    @endif
                    @if(!empty($row['chargerNo']))
                        <div>CHARGER NO - {{ $row['chargerNo'] }}</div>
                    @endif
                    @if(!empty($row['keyNo']))
                        <div>KEY NO - {{ $row['keyNo'] }}</div>
                    @endif
                </td>
                <td class="br">{{ $row['hsn'] }}</td>
                <td class="br c">{{ $row['unit'] }}</td>
                <td class="br r b">{{ rtrim(rtrim(number_format($row['qty'], 2), '0'), '.') }} {{ $row['unit'] }}</td>
                <td class="br r">{{ $inr($row['rate']) }}</td>
                <td class="br r">{{ $row['gstPercent'] }}</td>
                <td class="r b">{{ $inr($row['amount']) }}</td>
            </tr>
            @endforeach

            {{-- Charges / Taxes / Round --}}
            <tr>
                <td class="col br"></td>
                <td class="col br">
                    <div class="b r" style="padding-top:30px; line-height:1.7;">
                        @if($freight > 0) FREIGHT / INSURANCE / OTHER CHARGE<br> @endif
                        @if($isIgst)
                            IGST<br>
                        @else
                            CGST<br>SGST<br>
                        @endif
                        ROUND
                    </div>
                    <div style="font-style:italic; padding-left:40px; padding-top:6px;">Less:</div>
                </td>
                <td class="col br"></td>
                <td class="col br"></td>
                <td class="col br"></td>
                <td class="col br"></td>
                <td class="col br"></td>
                <td class="col">
                    <div class="b r" style="padding-top:30px; line-height:1.7;">
                        @if($freight > 0) {{ $inr($freight) }}<br> @endif
                        @if($isIgst)
                            {{ $inr($igst) }}<br>
                        @else
                            {{ $inr($cgst) }}<br>{{ $inr($sgst) }}<br>
                        @endif
                        {{ $roundText }}
                    </div>
                </td>
            </tr>

            {{-- total --}}
            <tr class="bt">
                <td class="br"></td>
                <td class="br r">Total</td>
                <td class="br"></td>
                <td class="br"></td>
                <td class="br r b">{{ rtrim(rtrim(number_format($totalQty, 2), '0'), '.') }} nos</td>
                <td class="br"></td>
                <td class="br"></td>
                <td class="r b" style="font-size:13px;">{{ $inr($grandTotal) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Amount in words --}}
    <table style="border:1px solid #000; border-top:0;">
        <tr>
            <td style="height:30px;">
                <span class="b">INR {{ $amountInWords }} Only</span>
            </td>
        </tr>
    </table>

    {{-- ================= TAX SUMMARY ================= --}}
    <table style="table-layout:fixed; border:1px solid #000; border-top:0;">
        @if($isIgst)
            <tr class="bb">
                <td rowspan="2" class="c br" style="width:25%;">HSN/SAC</td>
                <td rowspan="2" class="c br" style="width:25%;">Taxable<br>Value</td>
                <td colspan="2" class="c br bb">Integrated Tax</td>
                <td class="c bb" style="width:20%;">Total</td>
            </tr>
            <tr class="bb">
                <td class="c br" style="width:10%;">Rate</td>
                <td class="c br" style="width:20%;">Amount</td>
                <td class="c">Tax Amount</td>
            </tr>
            @foreach($hsnSummary as $h)
            <tr class="bb">
                <td class="br" style="height:26px;">{{ $h['hsn'] }}</td>
                <td class="br r">{{ $inr($h['taxable']) }}</td>
                <td class="br c">{{ $fmtRate($h['rate']) }}%</td>
                <td class="br r">{{ $inr($h['tax']) }}</td>
                <td class="r">{{ $inr($h['tax']) }}</td>
            </tr>
            @endforeach
            <tr class="bb">
                <td class="r b br" style="height:24px;">Total</td>
                <td class="r b br">{{ $inr($sumTaxable) }}</td>
                <td class="br"></td>
                <td class="r b br">{{ $inr($sumTax) }}</td>
                <td class="r b">{{ $inr($sumTax) }}</td>
            </tr>
            <tr>
                <td colspan="5" style="height:50px;">
                    <span class="b">Tax Amount (in words):</span>
                    @if(!empty($taxInWords)) INR {{ $taxInWords }} Only @endif
                </td>
            </tr>
        @else
            <tr class="bb">
                <td rowspan="2" class="c br" style="width:22%;">HSN/SAC</td>
                <td rowspan="2" class="c br" style="width:17%;">Taxable<br>Value</td>
                <td colspan="2" class="c br bb">Central Tax</td>
                <td colspan="2" class="c br bb">State Tax</td>
                <td class="c bb" style="width:16%;">Total</td>
            </tr>
            <tr class="bb">
                <td class="c br" style="width:7%;">Rate</td>
                <td class="c br" style="width:14%;">Amount</td>
                <td class="c br" style="width:7%;">Rate</td>
                <td class="c br" style="width:14%;">Amount</td>
                <td class="c">Tax Amount</td>
            </tr>
            @foreach($hsnSummary as $h)
            @php $half = $h['rate'] / 2; $halfTax = $h['tax'] / 2; @endphp
            <tr class="bb">
                <td class="br" style="height:26px;">{{ $h['hsn'] }}</td>
                <td class="br r">{{ $inr($h['taxable']) }}</td>
                <td class="br c">{{ $fmtRate($half) }}%</td>
                <td class="br r">{{ $inr($halfTax) }}</td>
                <td class="br c">{{ $fmtRate($half) }}%</td>
                <td class="br r">{{ $inr($halfTax) }}</td>
                <td class="r">{{ $inr($h['tax']) }}</td>
            </tr>
            @endforeach
            <tr class="bb">
                <td class="r b br" style="height:24px;">Total</td>
                <td class="r b br">{{ $inr($sumTaxable) }}</td>
                <td class="br"></td>
                <td class="r b br">{{ $inr($sumTax / 2) }}</td>
                <td class="br"></td>
                <td class="r b br">{{ $inr($sumTax / 2) }}</td>
                <td class="r b">{{ $inr($sumTax) }}</td>
            </tr>
            <tr>
                <td colspan="7" style="height:50px;">
                    <span class="b">Tax Amount (in words):</span>
                    @if(!empty($taxInWords)) INR {{ $taxInWords }} Only @endif
                </td>
            </tr>
        @endif
    </table>

    <table style="table-layout:fixed; border:1px solid #000; border-top:0;">
        <tr>
            <td class="br">
                <strong>Terms & Conditions:</strong>
                {!! $userCompany->directSalesTerms !!}
            </td>
        </tr>
    </table>

    {{-- ================= DECLARATION / SIGN ================= --}}
    <table style="table-layout:fixed; border:1px solid #000; border-top:0;">
        <tr>
            <td style="width:50%; height:85px;" class="br">
                <div class="b" style="text-decoration:underline;">Declaration</div>
                <div>We declare that invoice shows the actual price of the goods described and that all particulars are true and correct.</div>
            </td>
            <td style="width:50%; padding:0;">
                <div class="b r" style="padding:4px 5px; height:55px;">for {{ strtoupper($userCompany->companyName) }}</div>
                <div class="r" style="padding:4px 5px;">Authorised Signatory</div>
            </td>
        </tr>
    </table>

    <div class="c" style="margin-top:6px;">This is a Computer Generated Invoice</div>
</div>

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>
</body>
</html>