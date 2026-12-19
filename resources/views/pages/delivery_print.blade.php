<!DOCTYPE html>
<html lang="en">
@php
    $isPdf  = $isPdf  ?? false;
    $pdfImg = $pdfImg ?? null;

    // Decide whether to use Branch details or Company details
    $useBranch = ($userCompany->documentInfoSetting == 'Branch')
                  && !empty($branch)
                  && !empty($branch->id);

    // Logo
    if ($useBranch && !empty($branch->logoImages)) {
        $logoRelPath = 'branch_logo/' . basename(parse_url($branch->logoImages, PHP_URL_PATH));
    } else {
        $logoRelPath = 'company_logo/' . (
            $userCompany->logoImages
                ? basename(parse_url($userCompany->logoImages, PHP_URL_PATH))
                : 'default.jpg'
        );
    }

    $logoPath = asset($logoRelPath);
    $logoPdf  = ($isPdf && $pdfImg) ? $pdfImg($logoRelPath, 150, 100) : null;

    // Display fields (Branch first, fallback to Company if branch field empty/null)
    $displayName    = $useBranch && !empty($branch->branchName) ? $branch->branchName : $userCompany->companyName;
    $displayAddress1 = $useBranch && !empty($branch->address1) ? $branch->address1 : $userCompany->address1;
    $displayAddress2 = $useBranch && !empty($branch->address2) ? $branch->address2 : $userCompany->address2;
    $displayCity     = $useBranch && !empty($branch->cityName) ? $branch->cityName : $userCompany->cityName;
    $displayState    = $useBranch && !empty($branch->stateName) ? $branch->stateName : $userCompany->stateName;
    $displayMobile   = $useBranch && !empty($branch->mobileNo) ? $branch->mobileNo : $userCompany->mobileNo;
    $displayPhone    = $useBranch && !empty($branch->phoneNo) ? $branch->phoneNo : $userCompany->phoneNo;
    $displayGST      = $useBranch && !empty($branch->gstNo) ? $branch->gstNo : $userCompany->GSTNo;
    $displayEmail    = $useBranch && !empty($branch->email) ? $branch->email : $userCompany->email;
    $displayCin      = $useBranch && !empty($branch->cin) ? $branch->cin : $userCompany->cin;
    $displayPinCode  = $useBranch && !empty($branch->pinCode) ? $branch->pinCode : $userCompany->pinCode;
    
    // payment details
    $displayAccountHolderName  = $useBranch && !empty($branch->accountHolderName) ? $branch->accountHolderName : $userCompany->accountHolderName;
    $displayBankName  = $useBranch && !empty($branch->bankName) ? $branch->bankName : $userCompany->bankName;
    $displayAccountNumber  = $useBranch && !empty($branch->accountNumber) ? $branch->accountNumber : $userCompany->accountNumber;
    $displayIfscCode  = $useBranch && !empty($branch->ifscCode) ? $branch->ifscCode : $userCompany->ifscCode;
@endphp

@php

$deliveryImages = [
    'Chassis No'           => $lead->chassisImage ?? '',
    'Battery No'           => $lead->batteryImage ?? '',
    'Motor No'             => $lead->motorImage ?? '',
    'Charger No'           => $lead->chargerImage ?? '',
    'Key No'               => $lead->keyImage ?? '',
    'Delivery Certificate' => $lead->warrantyBookImage ?? '',
    'Odo Meter'            => $lead->odoMeterImage ?? '',
    'Left View'            => $lead->vehicleLeftImage ?? '',
    'Right View'           => $lead->vehicleRightImage ?? '',
    'Top View'             => $lead->vehicleTopImage ?? '',
    'Bottom View'          => $lead->vehicleBottomImage ?? '',
    'VehicleDelivery Img'  => $lead->vehicleDeliveryImage ?? '',
    'PME Img'              => $lead->pmeImage ?? '',
];

$deliveryChecklist = [
    'Chassis No'           => $lead->bChassisNo ?? 0,
    'Battery No'           => $lead->bBatteryNo ?? 0,
    'Motor No'             => $lead->bMotorNo ?? 0,
    'Charger No'           => $lead->bChargerNo ?? 0,
    'Key No'               => $lead->bKeyNo ?? 0,
    'Delivery Certificate' => $lead->warrantyBook ?? 0,
    'Odo Meter'            => $lead->odoMeter ?? 0,
    'Left View'            => $lead->left ?? 0,
    'Right View'           => $lead->right ?? 0,
    'Top View'             => $lead->top ?? 0,
    'Bottom View'          => $lead->bottom ?? 0,
    'Vehicle Delivery Img' => $lead->vehicleDelivery ?? 0,
    'PME Img'              => $lead->pme ?? 0,
];

$deliveryChecklist = array_filter($deliveryChecklist, function($v) {
    return $v == 1;
});

// Naye Yes/No items
$challanOptions = [
    'Matin'               => $lead->matin ?? 'Yes',
    'Grab Rail'           => $lead->grabRail ?? 'Yes',
    'LH Mirror'           => $lead->lhMirror ?? 'Yes',
    'RH Mirror'           => $lead->rhMirror ?? 'Yes',
    'Tool Kit'            => $lead->toolKit ?? 'Yes',
    'Ladies Footrest'     => $lead->ladiesFootrest ?? 'Yes',
    'Manual'              => $lead->manual ?? 'Yes',
    'Crash Guard'         => $lead->crashGuard ?? 'Yes',
    'Front Tyre Pressure' => $lead->frontTyrePressure ?? 'Yes',
    'Rear Tyre Pressure'  => $lead->rearTyrePressure ?? 'Yes',
];

$deliveryImages = array_filter($deliveryImages);

$accessoriesArray = json_decode($lead->accessoriesArray, true);

@endphp

@php

    $subsidyAmount = floatval($lead->subsidy ?? 0);

  // Stored exShowroomPrice = full basic (subsidy nahi lagi ismein)
  $exShowroomBasicForTable = floatval($lead->exShowroomPrice);
  if ($exShowroomBasicForTable < 0) $exShowroomBasicForTable = 0;

  $exShowroomGSTInclude = $exShowroomBasicForTable + ($exShowroomBasicForTable * $lead->exShowroomPriceTax) / 100;
  $exShowroomAfterSubsidy = $exShowroomGSTInclude - $subsidyAmount;

  $tax = floatval($lead->exShowroomPriceTax);

  // Final net amount (discount/subsidy ke baad, GST included)
  $exShowroomFinalAmount = floatval($lead->exShowroomPriceAmount);

  // Basic = Net ÷ (1 + tax/100)
  $exShowroomBasicPrice = round($exShowroomFinalAmount / (1 + ($tax / 100)), 2);

  // GST = Net - Basic (isse total hamesha match karega)
  $exShowroomGstAmount  = round($exShowroomFinalAmount - $exShowroomBasicPrice, 2);

  $totalBasicPrice = 0;
  $totalDiscount = 0;
  $totalGST = 0;

  // Main Items
  $totalBasicPrice += $exShowroomBasicPrice;
  $totalDiscount += $lead->exShowroomDiscount;
  $totalGST += $exShowroomGstAmount;

  $totalBasicPrice += $lead->insurance;
  $totalDiscount += $lead->insuranceDiscount;

  $totalBasicPrice += $lead->roadSideAssistance;
  $totalDiscount += $lead->roadSideAssistanceDiscount;
  $totalGST += (($lead->roadSideAssistance - $lead->roadSideAssistanceDiscount) * $lead->roadSideAssistanceTax) / 100;

  $totalBasicPrice += $lead->exWarranty3_2;
  $totalDiscount += $lead->exWarranty3_2Discount;
  $totalGST += (($lead->exWarranty3_2 - $lead->exWarranty3_2Discount) * $lead->exWarranty3_2Tax) / 100;

  $totalBasicPrice += $lead->hypothecationCharge;
  $totalDiscount += $lead->hypothecationChargeDiscount;

  $totalBasicPrice += $lead->RTORegistrationCharge;
  $totalDiscount += $lead->RTORegistrationChargeDiscount;
  $totalGST += (($lead->RTORegistrationCharge - $lead->RTORegistrationChargeDiscount) * $lead->RTORegistrationChargeTax) / 100;

  $totalBasicPrice += $lead->hsrpCharge;
  $totalDiscount += $lead->hsrpChargeDiscount;

  // Accessories
  if(!empty($accessoriesArray)){
      foreach($accessoriesArray as $row){

          $totalBasicPrice += $row['salesPrice'] ?? 0;
          $totalDiscount += $row['discount'] ?? 0;

          $totalGST += (
              (($row['salesPrice'] ?? 0) - ($row['discount'] ?? 0))
              * ($row['taxSlab'] ?? 0)
          ) / 100;
      }
  }

@endphp

@php

    $deliveryChecklist = [
        'Chassis No'       => $lead->bChassisNo ?? 0,
        'Battery No'       => $lead->bBatteryNo ?? 0,
        'Motor No'         => $lead->bMotorNo ?? 0,
        'Charger No'       => $lead->bChargerNo ?? 0,
        'Key No'           => $lead->bKeyNo ?? 0,
        'Metin'            => $lead->metin ?? 0,
        'Guards'           => $lead->guards ?? 0,
        'Mirror'           => $lead->mirror ?? 0,
        'Delivery Certificate' => $lead->warrantyBook ?? 0,
        'Tool Kit'         => $lead->toolKit ?? 0,
        'Ledise Foot Rest' => $lead->lediseFootRest ?? 0,
        'Odo Meter'        => $lead->odoMeter ?? 0,
        'Manual'           => $lead->manual ?? 0,
        'Left View'        => $lead->left ?? 0,
        'Right View'       => $lead->right ?? 0,
        'Top View'         => $lead->top ?? 0,
        'Bottom View'      => $lead->bottom ?? 0,
        'Vehicle Delivery Img' => $lead->vehicleDelivery ?? 0,
        'PME Img'          => $lead->pme ?? 0,
    ];

    // sirf jo value == 1 hai wahi rakho
    $deliveryChecklist = array_filter($deliveryChecklist, function($v) {
        return $v == 1;
    });

@endphp

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>AUTOBOOK - Delivery Challan</title>

    <style>
        @page {
            size: A4;
            margin: 10mm;
            /* SAME as container padding */
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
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

            .print-btn {
                display: none !important;
            }

            .page {
                margin: 0 !important;
                box-shadow: none !important;
            }

            .print-copy {
                display: block !important;
                page-break-after: always;
            }

            .print-copy:last-child {
                page-break-after: auto;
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
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 6px;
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
            color: #fff;
        }

        .section-title2 {
            background: #f0f5ff;
            font-weight: bold;
        }

        .no-border td {
            border: none;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }
    </style>
    <style>
.delivery-gallery{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

.delivery-gallery td{
    width:50%;
    padding:10px;
    vertical-align:top;
    border:1px solid #ddd;
}

.delivery-title{
    font-weight:bold;
    text-align:center;
    margin-bottom:8px;
}

.delivery-img{
    width:100%;
    height:220px;
    object-fit:contain;
    border:1px solid #ccc;
    padding:5px;
}
</style>

@if($isPdf)
<style>
    body { background: #fff !important; }
    .page {
        width: auto !important;
        min-height: 0 !important;   /* warna extra blank page banta hai */
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
    }
    .copy-1 > div { margin-bottom: 0 !important; }
    tr { page-break-inside: avoid; }
</style>
@endif
</head>

<body style="font-family: Arial, sans-serif; font-size: 14px; margin: 0px; color: #000;">

    <div class="page">

            <div class="copy copy-1">
                <div style="border: 2px solid #000; padding: 15px; margin-bottom: 40px;">

                    <!-- Header -->
                    <table class="no-border">
                        <tr>
                            <td>
                                <strong>{{ $displayName }}</strong><br>
                                {{ $displayAddress1 }} {{ $displayAddress2 }}<br>
                                Dist.{{ $displayCity }}, {{ $displayState }}, Pin-{{ $displayPinCode }}.<br>
                                Mob- Sales: {{ $displayMobile }} | Phone: {{ $displayPhone }}<br>
                                Email: {{ $displayEmail }}<br>
                                @if(!empty($displayCin))
                                    CIN - {{ $displayCin }} <br>
                                @endif
                                GST No. - {{ $displayGST }}
                            </td>
                            <td class="right">
                                @if($isPdf && $logoPdf)
                                    <img src="{{ $logoPdf['src'] }}" width="{{ $logoPdf['width'] }}" height="{{ $logoPdf['height'] }}">
                                @else
                                    <img src="{{ $logoPath }}" style="width:150px;">
                                @endif

                                <div>
                                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($lead->bookingDate)->format('d-m-Y') }}
                                </div>
                            </td>
                        </tr>
                    </table>

                    <table class="no-border">
                        <tr>
                            <td colspan="2" class="header-title">Delivery Challan</td>
                        </tr>
                    </table>

                    <table>
                        <tr class="section-title">
                            <td colspan="4">Customer Details</td>
                        </tr>
                        <tr>
                            <td><strong>Quotation No.:</strong></td>
                            <td>{{$lead->quotationNo}}</td>
                            <td><strong>Quotation Date:</strong></td>
                            <td>{{ $lead->quotationData ? date('d-m-Y', strtotime($lead->quotationData)) : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Customer Name</strong></td>
                            <td>{{$useraccount->accountName}}</td>
                            <td><strong>City</strong></td>
                            <td>{{$useraccount->cityName}}</td>
                        </tr>
                        <tr>
                            <td><strong>Mobile</strong></td>
                            <td>{{$useraccount->mobileNo}}</td>
                            <td><strong>Model</strong></td>
                            <td>{{$lead->modelName}}</td>
                        </tr>
                        <tr>
                            <td><strong>Variant</strong></td>
                            <td>{{$lead->variantName}}</td>
                            <td><strong>Colour</strong></td>
                            <td>{{$lead->colourName}}</td>
                        </tr>
                        <tr>
                            <td><strong>Chassis No</strong></td>
                            <td>{{$lead->chassisNo}}</td>
                            <td><strong>Battery No</strong></td>
                            <td>{{$lead->batteryNo}}</td>
                        </tr>
                        <tr>
                            <td><strong>Motor No</strong></td>
                            <td>{{$lead->motorNo}}</td>
                            <td><strong>Key No</strong></td>
                            <td>{{$lead->keyNo}}</td>
                        </tr>
                        <tr>
                            <td><strong>Sales Executive</strong></td>
                            <td>{{ $lead->employeeName }}</td>
                            <td><strong>Position</strong></td>
                            <td>{{ $lead->roleName }}</td>
                        </tr>
                        <tr>
                            <td><strong>Enquiry Source</strong></td>
                            <td>{{ $lead->source }}</td>
                            <td><strong>Profession</strong></td>
                            <td>{{ $lead->professionName }}</td>
                        </tr>
                    </table>

                    @if($subsidyAmount > 0)
                    <table style="margin-top: 10px;">
                        <tr class="section-title">
                            <td colspan="2">Subsidy Details</td>
                        </tr>
                        <tr>
                            <td><strong>Ex-Showroom Price (incl. GST)</strong></td>
                            <td class="right">{{ number_format($exShowroomGSTInclude, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Subsidy</strong></td>
                            <td class="right">- {{ number_format($subsidyAmount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Ex-Showroom Price (After Subsidy)</strong></td>
                            <td class="right">{{ number_format($exShowroomAfterSubsidy, 2) }}</td>
                        </tr>
                    </table>
                    @endif

                    <table style="margin-top: 10px;">
                        <tr class="section-title">
                            <td>Description</td>
                            <td>HSN Code</td>
                            <td>Basic Price</td>
                            <td style="text-align: center;">Tax Slab<br>(%)</td>
                            <td>GST Amount </td>
                            <td>Discount</td>
                            <td class="right">Amount</td>
                        </tr>
                        <tr>
                            <td><strong>EX-Showroom Price</strong></td>
                            <td></td>
                            <td>{{ number_format($exShowroomBasicPrice, 2) }}</td>
                            <td>{{$lead->exShowroomPriceTax}} %</td>
                            <td>{{ number_format($exShowroomGstAmount, 2) }}</td>
                            <td>{{$lead->exShowroomDiscount}}</td>
                            <td class="right">{{ number_format($exShowroomFinalAmount, 2) }}/-</td>
                        </tr>
                        <tr>
                            <td><strong>Insurance</strong></td>
                            <td></td>
                            <td>{{$lead->insurance}}</td>
                            <td></td>
                            <td>0</td>
                            <td>{{$lead->insuranceDiscount}}</td>
                            <td class="right">{{$lead->insuranceAmount}}/-</td>
                        </tr>
                        <tr>
                            <td><strong>Road Side Assistance</strong></td>
                            <td></td>
                            <td>{{$lead->roadSideAssistance}} ({{$lead->roadSideAssistanceTax}} %)</td>
                            <td>{{$lead->roadSideAssistanceTax}} %</td>
                            <td>{{(($lead->roadSideAssistance - $lead->roadSideAssistanceDiscount) * $lead->roadSideAssistanceTax)/100}}</td>
                            <td>{{$lead->roadSideAssistanceDiscount}}</td>
                            <td class="right">{{$lead->roadSideAssistanceAmount}}/-</td>
                        </tr>
                        @if($lead->exWarranty3_2_checkBox == 1)
                        <tr>
                            <td><strong>Ex. Warranty (3+2)</strong></td>
                            <td></td>
                            <td>{{$lead->exWarranty3_2}}</td>
                            <td>{{$lead->exWarranty3_2Tax}} %</td>
                            <td>{{(($lead->exWarranty3_2 - $lead->exWarranty3_2Discount) * $lead->exWarranty3_2Tax)/100}}</td>
                            <td>{{$lead->exWarranty3_2Discount}}</td>
                            <td class="right">{{$lead->exWarranty3_2Amount}}/-</td>
                        </tr>
                        @endif
                        <tr>
                            <td><strong>Hypothecation Charges</strong></td>
                            <td></td>
                            <td>{{$lead->hypothecationCharge}}</td>
                            <td></td>
                            <td>0</td>
                            <td>{{$lead->hypothecationChargeDiscount}}</td>
                            <td class="right">{{$lead->hypothecationChargeAmount}}/-</td>
                        </tr>
                        <tr>
                            <td><strong>PDI</strong></td>
                            <td></td>
                            <td>{{$lead->pdi}}</td>
                            <td>{{$lead->pdiTax}} %</td>
                            <td>{{(($lead->pdi - $lead->pdiDiscount) * $lead->pdiTax)/100}}</td>
                            <td>{{$lead->pdiDiscount}}</td>
                            <td class="right">{{$lead->pdiAmount}}/-</td>
                        </tr>
                        <tr>
                            <td><strong>RTO & Registration Charges</strong></td>
                            <td></td>
                            <td>{{$lead->RTORegistrationCharge}}</td>
                            <td>{{$lead->RTORegistrationChargeTax}} %</td>
                            <td>{{(($lead->RTORegistrationCharge - $lead->RTORegistrationChargeDiscount) * $lead->RTORegistrationChargeTax)/100}}</td>
                            <td>{{$lead->RTORegistrationChargeDiscount}}</td>
                            <td class="right">{{$lead->RTORegistrationChargeAmount}}/-</td>
                        </tr>
                        <tr>
                            <td><strong>HSRP Charge</strong></td>
                            <td></td>
                            <td>{{$lead->hsrpCharge}}</td>
                            <td>{{$lead->hsrpChargeTax}} %</td>
                            <td>{{(($lead->hsrpCharge - $lead->hsrpChargeDiscount) * $lead->hsrpChargeTax)/100}}</td>
                            <td>{{$lead->hsrpChargeDiscount}}</td>
                            <td class="right">{{$lead->hsrpChargeAmount}}/-</td>
                        </tr>
                        @if(!empty($accessoriesArray))
                            @foreach($accessoriesArray as $row)
                                @if(isset($row['activestatus']) && $row['activestatus'] == 1)
                                    <tr>
                                        <td><strong>{{ $row['itemName'] }}</strong></td>
                                        <td>{{ $row['HSNCode'] ?? '' }}</td>
                                        <td>{{ $row['salesPrice'] ?? '' }}</td>
                                        <td>{{ $row['taxSlab'] }} %</td>
                                        <td>{{ $row['discount'] ?? 0 }}</td>
                                        <td>{{ ((($row['salesPrice'] ?? 0) - ($row['discount'] ?? 0)) * ($row['taxSlab'] ?? 0))/100 }}</td>
                                        <td class="right">
                                            {{ (isset($row['activestatus']) && $row['activestatus'] == 1) 
                                                ? $row['amount'] ?? 0 
                                                : '0' }} /-
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif
                        <tr class="section-title2">
                            <td colspan="2"><strong>Total</strong></td>
                            <td><strong>{{ number_format($totalBasicPrice,2) }}</strong></td>
                            <td></td>
                            <td><strong>{{ number_format($totalGST,2) }}</strong></td>
                            <td><strong>{{ number_format($totalDiscount,2) }}</strong></td>
                            <td class="right"><strong>{{ number_format($lead->totalAmount,2) }}/-</strong></td>
                        </tr>
                    </table>

                    @if($lead->changeVehicle == 1)
                        <table style="margin-top:15px;">
                            <tr class="section-title">
                                <td colspan="4">Exchange Details</td>
                            </tr>
                            <tr>
                                <td><strong>Existing Customer Model</strong></td>
                                <td>{{$lead->existingCustomerModel}}</td>
                                <td><strong>Existing Customer Variant</strong></td>
                                <td>{{$lead->existingCustomerVariant}}</td>
                            </tr>
                            <tr>
                                <td><strong>Existing Vehicle Year</strong></td>
                                <td>{{$lead->existingVehicleYear}}</td>
                                <td><strong>Customer Expected Price for Existing Vehicle</strong></td>
                                <td>{{$lead->customerExpectedPrice}}</td>
                            </tr>
                            <tr>
                                <td><strong>Market Price for Existing Vehicle</strong></td>
                                <td>{{$lead->marketPrice}}</td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>
                    @endif

                    @if($lead->paymentType == 'FINANCE')
                        <table style="margin-top:15px;">
                            <tr class="section-title">
                                <td colspan="4">Finance Details</td>
                            </tr>
                            <tr>
                                <td><strong>Finance Done By</strong></td>
                                <td>{{$lead->financeName}}</td>
                                <td><strong>Finance Scheme</strong></td>
                                <td>{{$lead->schemeName}}</td>
                            </tr>
                            <tr>
                                <td><strong>Loan ROI</strong></td>
                                <td>{{$lead->loanROI}}</td>
                                <td><strong>Margin Money (Down Payment)</strong></td>
                                <td>{{$lead->marginMoney}}</td>
                            </tr>
                            <tr>
                                <td><strong>Finance Amount</strong></td>
                                <td>{{$lead->financeAmount}}</td>
                                <td><strong>EMI</strong></td>
                                <td>{{$lead->emiAmount}}</td>
                            </tr>
                            <tr>
                                <td><strong>Tenure (Months)</strong></td>
                                <td>{{$lead->tenureInMonth}}</td>
                                <td><strong>Processing Charge</strong></td>
                                <td>{{$lead->processingCharge}}</td>
                            </tr>
                            <tr>
                                <td><strong>Stamp Duty</strong></td>
                                <td>{{$lead->stampDuty}}</td>
                                <td><strong>Do Charge</strong></td>
                                <td>{{$lead->doCharge}}</td>
                            </tr>
                            <tr>
                                <td><strong>Other Charge</strong></td>
                                <td>{{$lead->otherCharge}}</td>
                                <td><strong>Assign To</strong></td>
                                <td>{{$lead->salesExecutiveName}}</td>
                            </tr>
                        </table>
                    @endif

                    @if($lead->paymentType == 'CASH' || $lead->paymentType == 'BANK')
                        <table style="margin-top:15px;">
                            <tr class="section-title">
                                <td colspan="4">Payment Details</td>
                            </tr>
                            <tr style="font-weight:bold; background:#f5f5f5;">
                                <td style="width:20%;">Date</td>
                                <td style="width:25%;">Voucher No</td>
                                <td style="width:25%;">Type</td>
                                <td style="width:30%;">Amount</td>
                            </tr>
                            @forelse($paymentList as $payment)
                                <tr>
                                    <td>
                                        {{ !empty($payment->date) ? \Carbon\Carbon::parse($payment->date)->format('d-m-Y') : '' }}
                                    </td>
                                    <td>{{ $payment->unicode ?? '' }}</td>
                                    <td>{{ $payment->paymentType ?? '' }}</td>
                                    <td>
                                        Rs. {{ number_format($payment->amount ?? 0, 2) }}/-
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;">
                                        No Payment Found
                                    </td>
                                </tr>
                            @endforelse
                        </table>
                    @endif

                    @if(count($deliveryChecklist))
                        <table style="margin-top:15px;">
                            <tr class="section-title">
                                <td colspan="4">Delivery Details</td>
                            </tr>

                            @foreach(array_chunk(array_keys($deliveryChecklist), 2) as $row)
                                <tr>
                                    @foreach($row as $title)
                                        <td><strong>{{ $title }}</strong></td>
                                        <td>
                                            @if($isPdf)
                                                <span style="font-family:'DejaVu Sans';">&#10004;</span>
                                            @else
                                                <input type="checkbox" checked>
                                            @endif
                                        </td>
                                    @endforeach

                                    @if(count($row) == 1)
                                        <td colspan="2"></td>
                                    @endif
                                </tr>
                            @endforeach
                        </table>
                    @endif

                    <table style="margin-top:15px;">
                        <tr class="section-title">
                            <td colspan="4">Vehicle Items</td>
                        </tr>

                        @foreach(array_chunk($challanOptions, 2, true) as $row)
                            <tr>
                                @foreach($row as $title => $value)
                                    <td style="width:30%;"><strong>{{ $title }}</strong></td>
                                    <td style="width:20%;">{{ $value }}</td>
                                @endforeach

                                @if(count($row) == 1)
                                    <td colspan="2"></td>
                                @endif
                            </tr>
                        @endforeach
                    </table>

                    @if(count($deliveryImages))

                    <table class="delivery-gallery">

                        <tr class="section-title">
                            <td colspan="2">Delivery Images</td>
                        </tr>

                        @foreach(array_chunk($deliveryImages,2,true) as $row)

                            <tr>

                                @foreach($row as $title => $image)

                                    <td>
                                        <div class="delivery-title">{{ $title }}</div>

                                        @if($isPdf)
                                            @php $img = $pdfImg ? $pdfImg($image, 300, 220) : null; @endphp
                                            @if($img)
                                                <div style="text-align:center; border:1px solid #ccc; padding:5px;">
                                                    <img src="{{ $img['src'] }}" width="{{ $img['width'] }}" height="{{ $img['height'] }}">
                                                </div>
                                            @endif
                                        @else
                                            <img src="{{ asset($image) }}" class="delivery-img">
                                        @endif
                                    </td>

                                @endforeach

                                @if(count($row) == 1)
                                    <td></td>
                                @endif

                            </tr>

                        @endforeach

                    </table>

                    @endif

                    <br>
                    <strong>Terms & Conditions:</strong>
                    {!! $userCompany->deliveryChallanTerms !!}

                    <!-- Signature Lines -->
                    <br><br>
                    <table style="width:100%; border-collapse:collapse; text-align:center;">
                        <tr>
                            <td>Sales Executive<br>
                                {{ $lead->createdByName }} <br>
                                {{ $lead->createdByMobileNo }}
                             <br>______________________</td>
                            <td>Back Office <br>_____________________</td>
                            <td>Accounts <br>___________________</td>
                            <td>Authority Sign <br>__________________</td>
                        </tr>
                    </table>

                    <!-- Declaration -->
                    <p style="margin-top:20px; font-size:13px; text-align:justify;">
                        I have been informed that due to the NEW RTO REGISTRATION POLICY, I will get the delivery of my vehicle
                        after registration.
                        I have received detailed information regarding features, warranty policy, and service schedule, and also
                        received all related documents.
                        I am satisfied with the same.
                    </p>

                    <p style="text-align:right; font-weight:bold;">Customer Signature <br>_________________</p>
                </div>
            </div>

    </div>

    @unless($isPdf)
        <div class="print-btn">

            <label style="margin-right: 15px;">
                <input type="radio" name="printCopies" value="1" checked>
                Single Copy
            </label>

            <label style="margin-right: 15px;">
                <input type="radio" name="printCopies" value="2">
                Two Copies
            </label>

            <button type="button" onclick="printDeliveryChallan()">
                Print
            </button>

        </div>
    @endunless

</body>

@unless($isPdf)
<script>
function printDeliveryChallan() {

    const selected = document.querySelector(
        'input[name="printCopies"]:checked'
    );

    const copies = selected ? selected.value : '1';

    // Old temporary copies remove karo
    document.querySelectorAll('.print-copy').forEach(function (element) {
        element.remove();
    });

    // Sirf 2 copies ke case mein duplicate banao
    if (copies === '2') {

        const original = document.querySelector('.copy');

        if (original) {

            const secondCopy = original.cloneNode(true);

            secondCopy.classList.add('print-copy');

            document.querySelector('.page').appendChild(secondCopy);
        }
    }

    window.print();
}
</script>
@endunless

</html>