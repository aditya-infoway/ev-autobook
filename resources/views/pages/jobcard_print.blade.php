<!DOCTYPE html>
<html lang="en">

@php
$logo = !empty($userCompany->logoImages)
    ? asset('company_logo/' . $userCompany->logoImages)
    : asset('company_logo/default.jpg');
@endphp

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>AUTOBOOK - Job Card</title>

    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        tr {
            page-break-inside: avoid;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 15px auto;
            padding: 10mm;
            background: #fff;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.25);
        }

        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }

            body {
                background: none;
            }

            .page {
                margin: 0;
                padding: 10mm;
                box-shadow: none;
                width: auto;
                min-height: auto;
            }

            .print-btn {
                display: none;
            }
        }

        .print-btn {
            text-align: center;
            margin: 20px;
        }

        .print-btn button {
            padding: 10px 25px;
            font-size: 14px;
            background: #003399;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid #000;
            padding: 5px 7px;
            vertical-align: top;
            line-height: 18px;
        }

        .no-border td {
            border: none;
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
            font-weight: bold;
            text-transform: uppercase;
            color: #fff;
        }

        .col-header {
            background: #f0f5ff;
            font-weight: bold;
        }

        .right  { text-align: right; }
        .center { text-align: center; }

        .line {
            border-top: 1px solid #000;
            margin: 8px 0;
        }

        .small { font-size: 11px; }

        /* Vehicle Images */
        .img-box {
            text-align: center;
            border: 1px solid #ccc;
            padding: 4px;
        }

        .img-box img {
            width: 100%;
            height: 100px;
            object-fit: cover;
        }

        .img-label {
            font-size: 10px;
            margin-top: 3px;
            font-weight: bold;
        }

        .img-empty {
            height: 100px;
            border: 1px dashed #999;
            text-align: center;
            line-height: 100px;
            font-size: 10px;
            color: #999;
        }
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
                    <img src="{{ $logo }}" style="width:150px;"><br>
                    <div style="margin-top:6px;">
                        <strong>Date:</strong> {{ $jobcard->jobCardDate }}
                    </div>
                </td>
            </tr>
        </table>

        <table class="no-border">
            <tr>
                <td class="header-title">Job Card</td>
            </tr>
        </table>

        <!-- ===== JOB DETAILS ===== -->
        <table>
            <tr class="section-title">
                <td colspan="4">Job Details</td>
            </tr>
            <tr>
                <td><strong>Job No</strong></td>
                <td>{{ $jobcard->jobCardNo }}</td>
                <td><strong>Job Date</strong></td>
                <td>{{ $jobcard->jobCardDate }}</td>
            </tr>
            <tr>
                <td><strong>Job Time</strong></td>
                <td>{{ $jobcard->jobCardTime }}</td>
                <td><strong>Model</strong></td>
                <td>{{ $jobcard->modelName }}</td>
            </tr>
            <tr>
                <td><strong>Variant</strong></td>
                <td>{{ $jobcard->variantName }}</td>
                <td><strong>Colour</strong></td>
                <td>{{ $jobcard->colourName }}</td>
            </tr>
            <tr>
                <td><strong>Registration No</strong></td>
                <td>{{ $jobcard->registrationNo }}</td>
                <td><strong>KMS</strong></td>
                <td>{{ $jobcard->kms }}</td>
            </tr>
            <tr>
                <td><strong>Invoice No</strong></td>
                <td>{{ $jobcard->invoiceNo }}</td>
                <td><strong>Invoice Date</strong></td>
                <td>{{ $jobcard->invoiceDate }}</td>
            </tr>
            <tr>
                <td><strong>Chassis No</strong></td>
                <td>{{ $jobcard->chassisNo }}</td>
                <td><strong>Battery No</strong></td>
                <td>{{ $jobcard->batteryNo }}</td>
            </tr>
            <tr>
                <td><strong>Motor No</strong></td>
                <td>{{ $jobcard->motorNo }}</td>
                <td><strong>Charger No</strong></td>
                <td>{{ $jobcard->chargerNo }}</td>
            </tr>
            <tr>
                <td><strong>Key No</strong></td>
                <td>{{ $jobcard->keyNo }}</td>
                <td><strong>JC Invoice No</strong></td>
                <td>{{ $jcInvoiceNo ?: '-' }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER DETAILS ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="4">Customer Details</td>
            </tr>
            <tr>
                <td><strong>Customer Name</strong></td>
                <td>{{ $jobcard->accountName }}</td>
                <td><strong>City</strong></td>
                <td>{{ $jobcard->cityName }}</td>
            </tr>
            <tr>
                <td><strong>Mobile / SMS</strong></td>
                <td colspan="3">{{ $jobcard->mobileNo }}</td>
            </tr>
        </table>

        <!-- ===== COMPLAINT / WORK DETAILS ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="3">Work Details</td>
            </tr>
            <tr class="col-header">
                <td width="30%">Complaint</td>
                <td width="30%">Solution</td>
                <td width="40%">Customer Voice</td>
            </tr>
            @if($services->count() > 0)
                @foreach($services as $key => $voice)
                    <tr>
                        <td>{{ $key + 1 }}. {{ $voice->complaintName }}</td>
                        <td>{{ $voice->solutionName }}</td>
                        <td>{{ $voice->customerVoice }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" class="center">No service details found.</td>
                </tr>
            @endif
        </table>

        <!-- ===== LABOUR DETAILS ===== -->
        @php $cols = $sameState ? 9 : 8; @endphp
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="{{ $cols }}">Labour Details</td>
            </tr>
            <tr class="col-header">
                <td width="5%">Sr</td>
                <td>Labour</td>
                <td width="10%">HSN</td>
                <td class="right" width="8%">Qty</td>
                <td class="right" width="11%">Rate</td>
                <td class="right" width="12%">Amount</td>
                @if($sameState)
                    <td class="right" width="10%">CGST</td>
                    <td class="right" width="10%">SGST</td>
                @else
                    <td class="right" width="12%">IGST</td>
                @endif
                <td class="right" width="13%">Net Amt</td>
            </tr>
            @forelse($labours as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['code'] }}<br>{{ $item['name'] }}</td>
                    <td>{{ $item['hsnCode'] }}</td>
                    <td class="right">{{ number_format($item['qty'], 2) }}</td>
                    <td class="right">{{ number_format($item['rate'], 2) }}</td>
                    <td class="right">{{ number_format($item['amount'], 2) }}</td>
                    @if($sameState)
                        <td class="right">{{ number_format($item['cgst'], 2) }}<div class="small">{{ $item['taxSlab'] / 2 }}%</div></td>
                        <td class="right">{{ number_format($item['sgst'], 2) }}<div class="small">{{ $item['taxSlab'] / 2 }}%</div></td>
                    @else
                        <td class="right">{{ number_format($item['igst'], 2) }}<div class="small">{{ $item['taxSlab'] }}%</div></td>
                    @endif
                    <td class="right">{{ number_format($item['netAmount'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $cols }}" class="center">No labour added.</td>
                </tr>
            @endforelse
            @if($labours->count() > 0)
                <tr class="col-header">
                    <td colspan="{{ $cols - 1 }}">Labour Total</td>
                    <td class="right">{{ number_format($labours->sum('netAmount'), 2) }}</td>
                </tr>
            @endif
        </table>

        <!-- ===== PARTS DETAILS ===== -->
        @php $cols = $sameState ? 9 : 8; @endphp
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="{{ $cols }}">Parts Details</td>
            </tr>
            <tr class="col-header">
                <td width="5%">Sr</td>
                <td>Part</td>
                <td width="10%">HSN</td>
                <td class="right" width="8%">Qty</td>
                <td class="right" width="11%">Rate</td>
                <td class="right" width="12%">Amount</td>
                @if($sameState)
                    <td class="right" width="10%">CGST</td>
                    <td class="right" width="10%">SGST</td>
                @else
                    <td class="right" width="12%">IGST</td>
                @endif
                <td class="right" width="13%">Net Amt</td>
            </tr>
            @forelse($parts as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['code'] }}<br>{{ $item['name'] }}</td>
                    <td>{{ $item['hsnCode'] }}</td>
                    <td class="right">{{ number_format($item['qty'], 2) }}</td>
                    <td class="right">{{ number_format($item['rate'], 2) }}</td>
                    <td class="right">{{ number_format($item['amount'], 2) }}</td>
                    @if($sameState)
                        <td class="right">{{ number_format($item['cgst'], 2) }}<div class="small">{{ $item['taxSlab'] / 2 }}%</div></td>
                        <td class="right">{{ number_format($item['sgst'], 2) }}<div class="small">{{ $item['taxSlab'] / 2 }}%</div></td>
                    @else
                        <td class="right">{{ number_format($item['igst'], 2) }}<div class="small">{{ $item['taxSlab'] }}%</div></td>
                    @endif
                    <td class="right">{{ number_format($item['netAmount'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $cols }}" class="center">No parts added.</td>
                </tr>
            @endforelse
            @if($parts->count() > 0)
                <tr class="col-header">
                    <td colspan="{{ $cols - 1 }}">Parts Total</td>
                    <td class="right">{{ number_format($parts->sum('netAmount'), 2) }}</td>
                </tr>
            @endif
        </table>

        <!-- ===== SUMMARY ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="2">Summary</td>
            </tr>
            <tr>
                <td width="70%">Labour Amount</td>
                <td class="right">Rs. {{ number_format($summary['labourAmount'], 2) }}</td>
            </tr>
            <tr>
                <td>Parts Amount</td>
                <td class="right">Rs. {{ number_format($summary['partAmount'], 2) }}</td>
            </tr>
            <tr>
                <td><strong>Taxable Amount</strong></td>
                <td class="right"><strong>Rs. {{ number_format($summary['taxable'], 2) }}</strong></td>
            </tr>
            @if($sameState)
                <tr>
                    <td>CGST</td>
                    <td class="right">Rs. {{ number_format($summary['cgst'], 2) }}</td>
                </tr>
                <tr>
                    <td>SGST</td>
                    <td class="right">Rs. {{ number_format($summary['sgst'], 2) }}</td>
                </tr>
            @else
                <tr>
                    <td>IGST</td>
                    <td class="right">Rs. {{ number_format($summary['igst'], 2) }}</td>
                </tr>
            @endif
            <tr>
                <td>Round Off</td>
                <td class="right">Rs. {{ number_format($summary['roundAmount'], 2) }}</td>
            </tr>
            <tr class="col-header">
                <td><strong>Grand Total</strong></td>
                <td class="right"><strong>Rs. {{ number_format($summary['grandTotal'], 2) }}/-</strong></td>
            </tr>
        </table>

        <!-- ===== VEHICLE IMAGES ===== -->
        @if(!empty($vehicleImages) && count($vehicleImages) > 0)
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="3">Vehicle Images</td>
            </tr>
        </table>
        <table style="margin-top:5px;">
            @foreach(array_chunk($vehicleImages, 3) as $row)
                <tr>
                    @foreach($row as $img)
                        <td width="33%" style="border:1px solid #ddd; padding:6px;">
                            <div class="img-box">
                                @if(!empty($img['base64']))
                                    <img src="{{ $img['base64'] }}">
                                @else
                                    <div class="img-empty">No Image</div>
                                @endif
                                <div class="img-label">{{ $img['label'] }}</div>
                            </div>
                        </td>
                    @endforeach
                    @if(count($row) < 3)
                        @for($e = count($row); $e < 3; $e++)
                            <td width="33%" style="border:1px solid #ddd;"></td>
                        @endfor
                    @endif
                </tr>
            @endforeach
        </table>
        @endif

        <!-- ===== TERMS & CONDITIONS ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td>Terms &amp; Conditions</td>
            </tr>
            <tr>
                <td class="small" style="line-height:1.8;">
                    1. The Dealer will not be responsible for any damage to the vehicle during repair, testing and storage.<br>
                    2. Machinery to be collected within one week of completion.<br>
                    3. Garage charges will be applicable from the 15th day after repair completion.<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;Brush Cutter / Water Pump / Small machinery: Rs. 10 per day<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;Generator / Lawn Mower / Medium machinery: Rs. 20 per day<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;Weeder / Power Tiller / Big machinery: Rs. 50 per day<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;Tractor / Tractor Attachments: Rs. 100 per day<br>
                    4. Long pending machinery will be scrapped.
                </td>
            </tr>
        </table>

        <!-- ===== SIGNATURE ===== -->
        <br>
        <table style="width:100%; border-collapse:collapse; text-align:center;">
            <tr>
                <td style="border:none;">Mechanic Name<br><br>______________________</td>
                <td style="border:none;">Back Office<br><br>______________________</td>
                <td style="border:none;">Accounts<br><br>______________________</td>
                <td style="border:none;">Authority Sign<br><br>______________________</td>
            </tr>
        </table>

        <!-- ===== SATISFACTION NOTE ===== -->
        <br>
        <table>
            <tr class="section-title">
                <td class="center">Satisfaction Note</td>
            </tr>
            <tr>
                <td class="center small">
                    My Vehicle is duly serviced / repaired to my entire satisfaction.
                </td>
            </tr>
        </table>

        <br>

        <p style="text-align:right; font-weight:bold;">
            Customer Signature<br><br>
            _________________<br>
            {{ $jobcard->accountName }}
        </p>

        <!-- ===== RECEIPT TEAR-OFF ===== -->
        <div style="border-top: 2px dashed #000; margin-top: 20px; padding-top: 10px;">
            <table class="no-border">
                <tr>
                    <td><strong>Receipt of Vehicle</strong></td>
                    <td class="right small">Please bring this receipt at the time of collecting your vehicle.</td>
                </tr>
            </table>
            <table style="margin-top:8px;">
                <tr>
                    <td width="50%"><strong>Job No:</strong> {{ $jobcard->jobCardNo }}</td>
                    <td><strong>Job Date:</strong> {{ $jobcard->jobCardDate }}</td>
                </tr>
                <tr>
                    <td><strong>Customer:</strong> {{ $jobcard->accountName }}</td>
                    <td><strong>Model:</strong> {{ $jobcard->modelName }}</td>
                </tr>
                <tr>
                    <td><strong>Reg No:</strong> {{ $jobcard->registrationNo }}</td>
                    <td><strong>Grand Total:</strong> Rs. {{ number_format($summary['grandTotal'], 2) }}/-</td>
                </tr>
            </table>
            <br>
            <table style="width:100%; border-collapse:collapse; text-align:center;">
                <tr>
                    <td style="border:none;">Customer Signature<br><br>__________________</td>
                    <td style="border:none;">Authorised Signatory<br><br>__________________</td>
                </tr>
            </table>
        </div>

    </div><!-- /border box -->

</div><!-- /page -->

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

</body>
</html>