<!DOCTYPE html>
<html lang="en">

@php
$logo = !empty($userCompany->logoImages)
    ? asset('company_logo/' . $userCompany->logoImages)
    : asset('company_logo/default.jpg');

$money = fn ($v) => \App\Http\Controllers\Controller::indian($v);
@endphp

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>AUTOBOOK - Estimate {{ $estimate->estimateNo }}</title>

    <style>
        @page { size: A4; margin: 10mm; }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body { font-family: Arial, sans-serif; font-size: 13px; margin: 0; padding: 0; background: #f5f5f5; }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 15px auto;
            padding: 10mm;
            background: #fff;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.25);
        }

        @media print {
            body { background: none; }
            .page { margin: 0; padding: 0; box-shadow: none; width: auto; min-height: auto; }
            .print-btn { display: none; }
        }

        .print-btn { text-align: center; margin: 20px; }
        .print-btn button {
            padding: 10px 25px; font-size: 14px; background: #003399; color: #fff;
            border: none; cursor: pointer; border-radius: 3px;
        }

        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #000; padding: 3px 7px; vertical-align: top; line-height: 16px; }
        tr { page-break-inside: avoid; }
        .no-border td { border: none; }

        .header-title { font-size: 20px; font-weight: bold; text-align: center; text-transform: uppercase; padding: 6px 0; }
        .section-title { background: #003399; font-weight: bold; text-transform: uppercase; color: #fff; }
        .col-header { background: #f0f5ff; font-weight: bold; }
        .items { font-size: 11px; }
        .items td { padding: 4px 5px; }
        .right  { text-align: right; }
        .center { text-align: center; }
    </style>
</head>

<body>

<div class="page">

    <div style="border: 2px solid #000; padding: 15px;">

        <!-- ===== HEADER ===== -->
        <table class="no-border">
            <tr>
                <td>
                    <strong>{{ $userCompany->companyName }}</strong><br>
                    {{ $userCompany->address1 }} {{ $userCompany->address2 }}<br>
                    Dist.{{ $userCompany->cityName }}, {{ $userCompany->stateName }}, Pin-{{ $userCompany->pinCode }}.<br>
                    Mob- Sales : {{ $userCompany->mobileNo }} | Phone: {{ $userCompany->phoneNo }}<br>
                    Email : {{ $userCompany->email }}<br>
                    CIN - {{ $userCompany->cin }}<br>
                    GST No. - {{ $userCompany->GSTNo }}
                </td>
                <td class="right" style="width:180px;">
                    <img src="{{ $logo }}" style="width:150px;">
                </td>
            </tr>
        </table>

        <table class="no-border">
            <tr><td class="header-title">Estimate</td></tr>
        </table>

        <!-- ===== ESTIMATE / GATE PASS DETAILS ===== -->
        <table>
            <tr class="section-title"><td colspan="4">Estimate Details</td></tr>
            <tr>
                <td width="20%"><strong>Estimate No</strong></td>
                <td width="30%">{{ $estimate->estimateNo }}</td>
                <td width="20%"><strong>Estimate Date</strong></td>
                <td width="30%">{{ \Carbon\Carbon::parse($estimate->estimateDate)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td><strong>Gate Pass No</strong></td>
                <td>{{ $gatepass->gatePassNo }}</td>
                <td><strong>Gate Pass Date</strong></td>
                <td>{{ $gatepass->gatePassDate }} {{ $gatepass->gatePassTime }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER & VEHICLE ===== -->
        <table style="margin-top:12px;">
            <tr class="section-title"><td colspan="4">Customer &amp; Vehicle Details</td></tr>
            <tr>
                <td width="20%"><strong>Customer Name</strong></td>
                <td width="30%">{{ $gatepass->customerName }}</td>
                <td width="20%"><strong>Mobile No</strong></td>
                <td width="30%">{{ $gatepass->mobileNo }}</td>
            </tr>
            <tr>
                <td><strong>Address</strong></td>
                <td colspan="3">{{ $gatepass->address }}</td>
            </tr>
            <tr>
                <td><strong>Model</strong></td>
                <td>{{ $gatepass->modelName }}</td>
                <td><strong>Variant</strong></td>
                <td>{{ $gatepass->variantName }}</td>
            </tr>
            <tr>
                <td><strong>Colour</strong></td>
                <td>{{ $gatepass->colourName }}</td>
                <td><strong>Registration No</strong></td>
                <td>{{ $gatepass->registrationNo }}</td>
            </tr>
            <tr>
                <td><strong>Chassis No</strong></td>
                <td>{{ $gatepass->chassisNo }}</td>
                <td><strong>KMS</strong></td>
                <td>{{ $gatepass->kms }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER VOICE ===== -->
        @if($voices->count() > 0)
        <table style="margin-top:12px;">
            <tr class="section-title"><td>Customer Voice</td></tr>
            @foreach($voices as $key => $voiceText)
                <tr><td>{{ $key + 1 }}. {{ $voiceText }}</td></tr>
            @endforeach
        </table>
        @endif

        <!-- ===== LABOUR ===== -->
        @if($labours->count() > 0)
        <table class="items" style="margin-top:12px;">
            <tr class="section-title"><td colspan="10">Labour Details</td></tr>
            <tr class="col-header">
                <td class="center">#</td>
                <td>Labour</td>
                <td>Code</td>
                <td>HSN</td>
                <td class="right">Qty</td>
                <td class="right">Rate</td>
                <td class="right">Amount</td>
                <td class="right">CGST</td>
                <td class="right">SGST</td>
                <td class="right">Net Amount</td>
            </tr>
            @foreach($labours as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row->labourName }}</td>
                    <td>{{ $row->labourCode }}</td>
                    <td>{{ $row->hsnCode }}</td>
                    <td class="right">{{ (float) $row->qty }}</td>
                    <td class="right">{{ $money($row->rate) }}</td>
                    <td class="right">{{ $money($row->amount) }}</td>
                    <td class="right">{{ $money($row->cgst) }}<br>({{ $row->taxSlab / 2 }}%)</td>
                    <td class="right">{{ $money($row->sgst) }}<br>({{ $row->taxSlab / 2 }}%)</td>
                    <td class="right">{{ $money($row->netAmount) }}</td>
                </tr>
            @endforeach
            <tr class="col-header">
                <td colspan="6" class="right">Total</td>
                <td class="right">{{ $money($labours->sum('amount')) }}</td>
                <td class="right">{{ $money($labours->sum('cgst')) }}</td>
                <td class="right">{{ $money($labours->sum('sgst')) }}</td>
                <td class="right">{{ $money($labours->sum('netAmount')) }}</td>
            </tr>
        </table>
        @endif

        <!-- ===== PARTS ===== -->
        @if($parts->count() > 0)
        <table class="items" style="margin-top:12px;">
            <tr class="section-title"><td colspan="11">Part Details</td></tr>
            <tr class="col-header">
                <td class="center">#</td>
                <td>Part</td>
                <td>Code</td>
                <td>HSN</td>
                <td class="right">Qty</td>
                <td class="right">Rate</td>
                <td class="right">Amount</td>
                <td class="right">Discount</td>
                <td class="right">CGST</td>
                <td class="right">SGST</td>
                <td class="right">Net Amount</td>
            </tr>
            @foreach($parts as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row->partName }}</td>
                    <td>{{ $row->partCode }}</td>
                    <td>{{ $row->hsnCode }}</td>
                    <td class="right">{{ (float) $row->qty }}</td>
                    <td class="right">{{ $money($row->rate) }}</td>
                    <td class="right">{{ $money($row->amount) }}</td>
                    <td class="right">{{ $money($row->discAmount) }}<br>({{ (float) $row->discount }}%)</td>
                    <td class="right">{{ $money($row->cgst) }}<br>({{ $row->taxSlab / 2 }}%)</td>
                    <td class="right">{{ $money($row->sgst) }}<br>({{ $row->taxSlab / 2 }}%)</td>
                    <td class="right">{{ $money($row->netAmount) }}</td>
                </tr>
            @endforeach
            <tr class="col-header">
                <td colspan="6" class="right">Total</td>
                <td class="right">{{ $money($parts->sum('amount')) }}</td>
                <td class="right">{{ $money($parts->sum('discAmount')) }}</td>
                <td class="right">{{ $money($parts->sum('cgst')) }}</td>
                <td class="right">{{ $money($parts->sum('sgst')) }}</td>
                <td class="right">{{ $money($parts->sum('netAmount')) }}</td>
            </tr>
        </table>
        @endif

        <!-- ===== SUMMARY ===== -->
        @php
            $cgstTotal = $labours->sum('cgst') + $parts->sum('cgst');
            $sgstTotal = $labours->sum('sgst') + $parts->sum('sgst');
        @endphp
        <table style="margin-top:12px; page-break-inside: avoid;">
            <tr>
                <td rowspan="5" width="55%">
                    <strong>Amount in Words:</strong><br>
                    Rupees {{ $amountInWords }}
                </td>
                <td width="25%">Total Labour Amount</td>
                <td width="20%" class="right">{{ $money($estimate->labourTotal) }}</td>
            </tr>
            <tr>
                <td>Total Part Amount</td>
                <td class="right">{{ $money($estimate->partTotal) }}</td>
            </tr>
            <tr>
                <td>CGST Amount</td>
                <td class="right">{{ $money($cgstTotal) }}</td>
            </tr>
            <tr>
                <td>SGST Amount</td>
                <td class="right">{{ $money($sgstTotal) }}</td>
            </tr>
            <tr class="col-header">
                <td>Grand Total</td>
                <td class="right">&#8377; {{ $money($estimate->grandTotal) }}</td>
            </tr>
        </table>

        <!-- ===== SIGNATURE ===== -->
        <table class="no-border" style="margin-top:35px; text-align:center; page-break-inside: avoid;">
            <tr>
                <td width="50%">______________________<br><strong>Customer Signature</strong><br>{{ $gatepass->customerName }}</td>
                <td width="50%">______________________<br><strong>Authorised Signature</strong><br>{{ $userCompany->companyName }}</td>
            </tr>
        </table>

    </div><!-- /border box -->

</div><!-- /page -->

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

</body>
</html>