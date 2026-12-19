<!DOCTYPE html>
<html lang="en">

@php
$logo = !empty($userCompany->logoImages)
    ? asset('company_logo/' . $userCompany->logoImages)
    : asset('company_logo/default.jpg');

$money = fn ($v) => \App\Http\Controllers\Controller::indian($v);

$same     = (bool) $inv->jcSameState;
$gstCols  = $same ? 2 : 1;      // CGST+SGST ya sirf IGST
$partCols = 9 + $gstCols;       // #, Part, Code, HSN, Unit, Qty, Rate, Amount, GST..., Net
$labCols  = 8 + $gstCols;       // #, Labour, Code, HSN, Qty, Rate, Amount, GST..., Net

$summary = [['Total Part Amount', $inv->jcPartAmount], ['Total Labour Amount', $inv->jcLabourAmount], ['Taxable Value', $inv->jcTaxableValue]];
if ($same) {
    $summary[] = ['CGST Amount', $inv->jcCgstAmount];
    $summary[] = ['SGST Amount', $inv->jcSgstAmount];
} else {
    $summary[] = ['IGST Amount', $inv->jcIgstAmount];
}
if ((float) $inv->jcRoundAmount != 0) {
    $summary[] = ['Round Off', $inv->jcRoundAmount];
}
@endphp

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>AUTOBOOK - Invoice {{ $inv->jcInvoiceNo }}</title>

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
            <tr><td class="header-title">Tax Invoice</td></tr>
        </table>

        <!-- ===== INVOICE DETAILS ===== -->
        <table>
            <tr class="section-title"><td colspan="4">Invoice Details</td></tr>
            <tr>
                <td width="20%"><strong>Invoice No</strong></td>
                <td width="30%">{{ $inv->jcInvoiceNo }}</td>
                <td width="20%"><strong>Invoice Date</strong></td>
                <td width="30%">{{ $inv->invoiceDateF }}</td>
            </tr>
            <tr>
                <td><strong>Job Card No</strong></td>
                <td>{{ $inv->jobCardNo }}</td>
                <td><strong>Job Card Date</strong></td>
                <td>{{ $inv->jobCardDateF }} {{ $inv->jobCardTimeF }}</td>
            </tr>
            <tr>
                <td><strong>Terms</strong></td>
                <td>{{ $inv->jcInvoiceTerms }}</td>
                <td><strong>{{ $inv->jcInvoiceTerms === 'Credit' ? 'Due Date' : 'Place of Supply' }}</strong></td>
                <td>{{ $inv->jcInvoiceTerms === 'Credit' ? ($inv->dueDateF ?: '-') : ($party->stateName ?? '-') }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER & VEHICLE ===== -->
        <table style="margin-top:12px;">
            <tr class="section-title"><td colspan="4">Customer &amp; Vehicle Details</td></tr>
            <tr>
                <td width="20%"><strong>Customer Name</strong></td>
                <td width="30%">{{ $party->accountName ?? '' }}</td>
                <td width="20%"><strong>Mobile No</strong></td>
                <td width="30%">{{ $party->mobileNo ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Address</strong></td>
                <td colspan="3">
                    {{ $party->address1 ?? '' }}
                    {{ !empty($party->cityName) ? ', ' . $party->cityName : '' }}
                    {{ !empty($party->stateName) ? ', ' . $party->stateName : '' }}
                </td>
            </tr>
            @if(!empty($party->GSTNo))
            <tr>
                <td><strong>GST No</strong></td>
                <td colspan="3">{{ $party->GSTNo }}</td>
            </tr>
            @endif
            <tr>
                <td><strong>Model</strong></td>
                <td>{{ $inv->modelName }}</td>
                <td><strong>Variant</strong></td>
                <td>{{ $inv->variantName }}</td>
            </tr>
            <tr>
                <td><strong>Colour</strong></td>
                <td>{{ $inv->colourName }}</td>
                <td><strong>Registration No</strong></td>
                <td>{{ $inv->registrationNo }}</td>
            </tr>
            <tr>
                <td><strong>Chassis No</strong></td>
                <td>{{ $inv->chassisNo }}</td>
                <td><strong>KMS</strong></td>
                <td>{{ $inv->kms }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER VOICE / COMPLAINT / SOLUTION ===== -->
        @if($services->count() > 0)
        <table class="items" style="margin-top:12px;">
            <tr class="section-title"><td colspan="4">Customer Voice / Complaint / Solution</td></tr>
            <tr class="col-header">
                <td class="center" width="5%">#</td>
                <td>Customer Voice</td>
                <td>Complaint</td>
                <td>Solution</td>
            </tr>
            @foreach($services as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row->customerVoice }}</td>
                    <td>{{ $row->complaintName }}</td>
                    <td>{{ $row->solutionName }}</td>
                </tr>
            @endforeach
        </table>
        @endif

        <!-- ===== PARTS ===== -->
        @if($parts->count() > 0)
        <table class="items" style="margin-top:12px;">
            <tr class="section-title"><td colspan="{{ $partCols }}">Part Details</td></tr>
            <tr class="col-header">
                <td class="center">#</td>
                <td>Part</td>
                <td>Code</td>
                <td>HSN</td>
                <td>Unit</td>
                <td class="right">Qty</td>
                <td class="right">Rate</td>
                <td class="right">Amount</td>
                @if($same)
                    <td class="right">CGST</td>
                    <td class="right">SGST</td>
                @else
                    <td class="right">IGST</td>
                @endif
                <td class="right">Net Amount</td>
            </tr>
            @foreach($parts as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['hsnCode'] }}</td>
                    <td>{{ $row['unit'] }}</td>
                    <td class="right">{{ (float) $row['qty'] }}</td>
                    <td class="right">{{ $money($row['rate']) }}</td>
                    <td class="right">{{ $money($row['amount']) }}</td>
                    @if($same)
                        <td class="right">{{ $money($row['cgst']) }}<br>({{ $row['taxSlab'] / 2 }}%)</td>
                        <td class="right">{{ $money($row['sgst']) }}<br>({{ $row['taxSlab'] / 2 }}%)</td>
                    @else
                        <td class="right">{{ $money($row['igst']) }}<br>({{ $row['taxSlab'] }}%)</td>
                    @endif
                    <td class="right">{{ $money($row['netAmount']) }}</td>
                </tr>
            @endforeach
            <tr class="col-header">
                <td colspan="7" class="right">Total</td>
                <td class="right">{{ $money($parts->sum('amount')) }}</td>
                @if($same)
                    <td class="right">{{ $money($parts->sum('cgst')) }}</td>
                    <td class="right">{{ $money($parts->sum('sgst')) }}</td>
                @else
                    <td class="right">{{ $money($parts->sum('igst')) }}</td>
                @endif
                <td class="right">{{ $money($parts->sum('netAmount')) }}</td>
            </tr>
        </table>
        @endif

        <!-- ===== LABOUR ===== -->
        @if($labour->count() > 0)
        <table class="items" style="margin-top:12px;">
            <tr class="section-title"><td colspan="{{ $labCols }}">Labour Details</td></tr>
            <tr class="col-header">
                <td class="center">#</td>
                <td>Labour</td>
                <td>Code</td>
                <td>HSN</td>
                <td class="right">Qty</td>
                <td class="right">Rate</td>
                <td class="right">Amount</td>
                @if($same)
                    <td class="right">CGST</td>
                    <td class="right">SGST</td>
                @else
                    <td class="right">IGST</td>
                @endif
                <td class="right">Net Amount</td>
            </tr>
            @foreach($labour as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['hsnCode'] }}</td>
                    <td class="right">{{ (float) $row['qty'] }}</td>
                    <td class="right">{{ $money($row['rate']) }}</td>
                    <td class="right">{{ $money($row['amount']) }}</td>
                    @if($same)
                        <td class="right">{{ $money($row['cgst']) }}<br>({{ $row['taxSlab'] / 2 }}%)</td>
                        <td class="right">{{ $money($row['sgst']) }}<br>({{ $row['taxSlab'] / 2 }}%)</td>
                    @else
                        <td class="right">{{ $money($row['igst']) }}<br>({{ $row['taxSlab'] }}%)</td>
                    @endif
                    <td class="right">{{ $money($row['netAmount']) }}</td>
                </tr>
            @endforeach
            <tr class="col-header">
                <td colspan="6" class="right">Total</td>
                <td class="right">{{ $money($labour->sum('amount')) }}</td>
                @if($same)
                    <td class="right">{{ $money($labour->sum('cgst')) }}</td>
                    <td class="right">{{ $money($labour->sum('sgst')) }}</td>
                @else
                    <td class="right">{{ $money($labour->sum('igst')) }}</td>
                @endif
                <td class="right">{{ $money($labour->sum('netAmount')) }}</td>
            </tr>
        </table>
        @endif

        <!-- ===== SUMMARY ===== -->
        <table style="margin-top:12px; page-break-inside: avoid;">
            @foreach($summary as $k => $s)
                <tr>
                    @if($k === 0)
                        <td rowspan="{{ count($summary) + 1 }}" width="55%">
                            <strong>Amount in Words:</strong><br>
                            Rupees {{ $amountInWords }}
                            @if(!empty($inv->jcInvoiceNarration))
                                <br><br><strong>Narration:</strong> {{ $inv->jcInvoiceNarration }}
                            @endif
                        </td>
                    @endif
                    <td width="25%">{{ $s[0] }}</td>
                    <td width="20%" class="right">{{ $money($s[1]) }}</td>
                </tr>
            @endforeach
            <tr class="col-header">
                <td>Grand Total</td>
                <td class="right">&#8377; {{ $money($inv->jcGrandTotal) }}</td>
            </tr>
        </table>

        <!-- ===== SIGNATURE ===== -->
        <table class="no-border" style="margin-top:35px; text-align:center; page-break-inside: avoid;">
            <tr>
                <td width="50%">______________________<br><strong>Customer Signature</strong><br>{{ $party->accountName ?? '' }}</td>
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