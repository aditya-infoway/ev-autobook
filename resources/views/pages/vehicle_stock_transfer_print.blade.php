<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>EV AUTOBOOK - Stock Transfer Report</title>

    <style>
        @page {
            size: A4;
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        .pdf-container {
            width: 210mm;
            min-height: 297mm;
            margin: 15px auto;
            background: #fff;
            padding: 10mm;
            box-shadow: 0 0 8px rgba(0,0,0,0.25);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td, th {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
            line-height: 18px;
            word-wrap: break-word;
        }

        .no-border td {
            border: none !important;
        }

        .header-title {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            padding: 10px 0;
        }

        .section-title {
            background: #003399;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
        }

        .section-title2 {
            background: #f0f5ff;
            font-weight: bold;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .print-btn {
            text-align: center;
            margin: 20px;
        }

        .print-btn button {
            padding: 12px 25px;
            font-size: 15px;
            cursor: pointer;
            border: none;
            background: #003399;
            color: #fff;
            border-radius: 5px;
        }

        tr {
            page-break-inside: avoid;
        }

        img {
            max-width: 150px;
        }

        .flex {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }

        .half {
            flex: 1;
        }

        .box {
            flex: 1;
        }

        .box-title {
            font-weight: bold;
            font-size: 14px;
            border-bottom: 1px solid #000;
            margin-bottom: 6px;
            padding-bottom: 4px;
        }

        .row {
            display: flex;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .label {
            width: 140px;
            font-weight: 600;
        }

        .value {
            flex: 1;
            border-bottom: 1px dotted #000;
        }

        .full-box {
            /* border: 1px solid #000;
            padding: 10px; */
            margin-top: 15px;
        }

        .amount-box {
            /* border: 2px solid #000; */
            /* padding: 5px; */
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
            text-align: right;
        }

        @media print {

          body {
              background: none;
          }

            .pdf-container {
                width: 210mm;
                min-height: 297mm;
                margin: 15px auto;     /* ✅ same as screen */
                padding: 10mm;         /* ✅ same as screen */
                box-shadow: none;      /* shadow print me nahi chahiye */
            }

            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

@php
    // Logo
    $logoPath = $userCompany->logoImages
        ? asset('company_logo/' . $userCompany->logoImages)
        : asset('company_logo/default.jpg');
@endphp

<div class="pdf-container">

    <table>
        <!-- Header -->
        <tr>
            <td colspan="2" class="no-border">
                <table class="no-border">
                    <tr>
                        <td style="width:70%;">
                            <strong>{{ $userCompany->companyName }}</strong><br>
                            {{ $userCompany->address1 }} {{ $userCompany->address2 }}<br>
                            Dist.{{ $userCompany->cityName }}, {{ $userCompany->stateName }}, Pin-{{ $userCompany->pinCode }}.<br>
                            Mob- Sales: {{ $userCompany->mobileNo }} | Phone: {{ $userCompany->phoneNo }}<br>
                            Email: {{ $userCompany->email }}<br>
                            @if(!empty($userCompany->cin))
                                CIN - {{ $userCompany->cin }} <br>
                            @endif
                            GST No. - {{ $userCompany->GSTNo }}
                        </td>
                        <td class="right" style="width:30%;">
                            <img src="{{ $logoPath }}">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: right;">Date : {{ \Carbon\Carbon::parse($transfer->date)->format('d-m-Y') }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2" class="header-title">Stock Transfer Report</td>
        </tr>

        <!-- Branch Details -->
        <tr>
            <td colspan="2">
                <table>
                    <tr class="section-title">
                        <td colspan="4">Branch Details</td>
                    </tr>

                    <tr>
                        <td><strong>Transfer Code</strong></td>
                        <td>{{ $transfer->stockTransferCode }}</td>
                        <td><strong>Branch Name</strong></td>
                        <td>{{ $transfer->branchName }}</td>
                    </tr>

                    <tr>
                        <td><strong>Address</strong></td>
                        <td colspan="3">{{ $transfer->address1 }} {{ $transfer->address2 }}</td>
                    </tr>

                    <tr>
                        <td><strong>City</strong></td>
                        <td>{{ $transfer->cityName }}</td>
                        <td><strong>District</strong></td>
                        <td>{{ $transfer->districtName }}</td>
                    </tr>

                    <tr>
                        <td><strong>State</strong></td>
                        <td>{{ $transfer->stateName }}</td>
                        <td><strong>Mobile</strong></td>
                        <td>{{ $transfer->mobileNo }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Chassis Details -->
        <tr>
            <td colspan="2">
                <table>
                    <tr class="section-title">
                        <td colspan="5">Chassis Details</td>
                    </tr>
                    <tr>
                        <th>Model</th>
                        <th>Variant</th>
                        <th>Colour</th>
                        <th>Chassis No</th>
                        <th>Dealer Price</th>
                    </tr>

                    @forelse($items as $index => $item)
                        <tr>
                            <td>{{ $item->modelName }}</td>
                            <td>{{ $item->variantName }}</td>
                            <td>{{ $item->colourName }}</td>
                            <td>{{ $item->chassisNo }}</td>
                            <td>{{ number_format($item->dealerPrice, 2) }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>

        <!-- Insurance Details -->
        @php
            $insuranceItems = $items->filter(function ($item) {
                return (int)($item->insuranceActive ?? 1) === 1;
            });
        @endphp
        @if($insuranceItems->count() > 0)
        <tr>
            <td colspan="2">
                <table>
                    <tr class="section-title">
                        <td colspan="2">Insurance Details</td>
                    </tr>
                    <tr>
                        <th>Chassis No</th>
                        <th>Insurance Amount</th>
                    </tr>

                    @foreach($insuranceItems as $item)
                        <tr>
                            <td>{{ $item->chassisNo }}</td>
                            <td>{{ number_format($item->insuranceAmount, 2) }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        @endif

        <!-- Road Side Assistance Details -->
        @php
            $rsaItems = $items->filter(function ($item) {
                return (int)($item->roadSideAssistanceActive ?? 1) === 1;
            });
        @endphp
        @if($rsaItems->count() > 0)
        <tr>
            <td colspan="2">
                <table>
                    <tr class="section-title">
                        <td colspan="2">Road Side Assistance Details</td>
                    </tr>
                    <tr>
                        <th>Chassis No</th>
                        <th>Road Side Assistance Amount</th>
                    </tr>

                    @foreach($rsaItems as $item)
                        <tr>
                            <td>{{ $item->chassisNo }}</td>
                            <td>{{ number_format($item->roadSideAssistanceAmount, 2) }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        @endif

        {{-- ===== Amount Summary (Total Value / GST / Grand Total) ===== --}}
        @php
            $totalValue  = (float) ($transfer->totalValue ?? 0);
            $gstAmount   = (float) ($transfer->gstAmount ?? 0);
            $cgstAmount  = (float) ($transfer->cgstAmount ?? 0);
            $sgstAmount  = (float) ($transfer->sgstAmount ?? 0);
            $igstAmount  = (float) ($transfer->igstAmount ?? 0);
            $actualTotal = (float) ($transfer->actualGroundTotal ?? 0);
            $grandTotal  = (float) ($transfer->groundTotal ?? 0);
            $roundOff    = round($grandTotal - $actualTotal, 2);
        @endphp
        <tr>
            <td colspan="2">
                <table>
                    <tr class="section-title">
                        <td colspan="2">Amount Summary</td>
                    </tr>

                    <tr>
                        <td><strong>Total Value</strong></td>
                        <td class="right">₹ {{ number_format($totalValue, 2) }}</td>
                    </tr>

                    @if($igstAmount > 0)
                        <tr>
                            <td><strong>IGST</strong></td>
                            <td class="right">₹ {{ number_format($igstAmount, 2) }}</td>
                        </tr>
                    @elseif($gstAmount > 0)
                        <tr>
                            <td><strong>CGST</strong></td>
                            <td class="right">₹ {{ number_format($cgstAmount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>SGST</strong></td>
                            <td class="right">₹ {{ number_format($sgstAmount, 2) }}</td>
                        </tr>
                    @endif

                    <tr>
                        <td><strong>Total GST</strong></td>
                        <td class="right">₹ {{ number_format($gstAmount, 2) }}</td>
                    </tr>

                    @if($roundOff != 0)
                        <tr>
                            <td><strong>Round Off</strong></td>
                            <td class="right">{{ $roundOff > 0 ? '+' : '-' }} ₹ {{ number_format(abs($roundOff), 2) }}</td>
                        </tr>
                    @endif

                    <tr class="section-title2">
                        <td style="font-size:14px;"><strong>Grand Total</strong></td>
                        <td class="right" style="font-size:14px;"><strong>₹ {{ number_format($grandTotal, 2) }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <strong>Terms & Conditions:</strong>
                {!! $userCompany->stockTransferTerms !!}
            </td>
        </tr>

    </table>

</div>

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

</body>
</html>