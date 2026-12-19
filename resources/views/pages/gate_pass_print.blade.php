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
    <title>AUTOBOOK - Gate Pass</title>

    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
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

        /* Checklist */
        .check-yes { color: #067d06; font-weight: bold; }
        .check-no  { color: #c00000; font-weight: bold; }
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
                        <strong>Date:</strong> {{ $gatepass->gatePassDate }}
                    </div>
                </td>
            </tr>
        </table>

        <table class="no-border">
            <tr>
                <td class="header-title">Gate Pass</td>
            </tr>
        </table>

        <!-- ===== GATE PASS DETAILS ===== -->
        <table>
            <tr class="section-title">
                <td colspan="4">Gate Pass Details</td>
            </tr>
            <tr>
                <td><strong>Gate Pass No</strong></td>
                <td>{{ $gatepass->gatePassNo }}</td>
                <td><strong>Gate Pass Date</strong></td>
                <td>{{ $gatepass->gatePassDate }}</td>
            </tr>
            <tr>
                <td><strong>Gate Pass Time</strong></td>
                <td>{{ $gatepass->gatePassTime }}</td>
                <td><strong>Model</strong></td>
                <td>{{ $gatepass->modelName }}</td>
            </tr>
            <tr>
                <td><strong>Variant</strong></td>
                <td>{{ $gatepass->variantName }}</td>
                <td><strong>Colour</strong></td>
                <td>{{ $gatepass->colourName }}</td>
            </tr>
            <tr>
                <td><strong>Registration No</strong></td>
                <td>{{ $gatepass->registrationNo }}</td>
                <td><strong>KMS</strong></td>
                <td>{{ $gatepass->kms }}</td>
            </tr>
            <tr>
                <td><strong>Chassis No</strong></td>
                <td>{{ $gatepass->chassisNo }}</td>
                <td><strong>Battery No</strong></td>
                <td>{{ $gatepass->batteryNo }}</td>
            </tr>
            <tr>
                <td><strong>Motor No</strong></td>
                <td>{{ $gatepass->motorNo }}</td>
                <td><strong>Charger No</strong></td>
                <td>{{ $gatepass->chargerNo }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER DETAILS ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="4">Customer Details</td>
            </tr>
            <tr>
                <td><strong>Customer Name</strong></td>
                <td>{{ $gatepass->customerName }}</td>
                <td><strong>Mobile No</strong></td>
                <td>{{ $gatepass->mobileNo }}</td>
            </tr>
            <tr>
                <td><strong>Address</strong></td>
                <td colspan="3">{{ $gatepass->address }}</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER VOICE ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td>Customer Voice</td>
            </tr>
            @if($voices->count() > 0)
                @foreach($voices as $key => $voiceText)
                    <tr>
                        <td>{{ $key + 1 }}. {{ $voiceText }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="center">No customer voice added.</td>
                </tr>
            @endif
        </table>

        <!-- ===== CHECKLIST ===== -->
        <table style="margin-top:15px;">
            <tr class="section-title">
                <td colspan="4">Checklist</td>
            </tr>
            @foreach(array_chunk($checklist, 2, true) as $row)
                <tr>
                    @foreach($row as $label => $value)
                        <td width="25%"><strong>{{ $label }}</strong></td>
                        <td width="25%" class="{{ $value === 'Yes' ? 'check-yes' : 'check-no' }}">{{ $value }}</td>
                    @endforeach
                    @if(count($row) < 2)
                        <td width="25%"></td>
                        <td width="25%"></td>
                    @endif
                </tr>
            @endforeach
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

        <!-- ===== SIGNATURE ===== -->
        <br>
        <table style="width:100%; border-collapse:collapse; text-align:center;">
            <tr>
                <td style="border:none;">Received By<br>{{ $gatepass->receivedBy }}<br>______________________</td>
                <td style="border:none;">Workshop Manager<br>{{ $gatepass->workshopManagerName }}<br>______________________</td>
            </tr>
        </table>

        <!-- ===== CUSTOMER SIGNATURE ===== -->
        <br>
        <p style="text-align:right; font-weight:bold;">
            Customer Signature<br><br>
            _________________<br>
            {{ $gatepass->customerName }}
        </p>

    </div><!-- /border box -->

</div><!-- /page -->

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

</body>
</html>