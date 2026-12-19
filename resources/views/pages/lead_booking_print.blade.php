<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <title>AUTOBOOK - Lead Booking</title>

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
    // Decide whether to use Branch details or Company details
    $useBranch = ($userCompany->documentInfoSetting == 'Branch')
                  && !empty($branch)
                  && !empty($branch->id);

    // Logo
    if ($useBranch && !empty($branch->logoImages)) {
        $logoPath = asset('branch_logo/' . $branch->logoImages);
    } else {
        $logoPath = $userCompany->logoImages
            ? asset('company_logo/' . $userCompany->logoImages)
            : asset('company_logo/default.jpg');
    }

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

<div class="pdf-container">

    <table>
        <!-- Header -->
        <tr>
            <td colspan="2" class="no-border">
                <table class="no-border">
                    <tr>
                        <td style="width:70%;">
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
                        <td class="right" style="width:30%;">
                            <img src="{{ $logoPath }}">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="2" class="header-title">Booking Form</td>
        </tr>

        <!-- Customer Details -->
        <tr>
            <td colspan="2">
                <table>
                    <tr class="section-title">
                        <td colspan="4">Customer Details</td>
                    </tr>

                    <tr>
                        <td><strong>Quotation No</strong></td>
                        <td>{{ $lead->quotationNo }}</td>
                        <td><strong>Quotation Date</strong></td>
                        <td>{{ $lead->quotationData ? date('d-m-Y', strtotime($lead->quotationData)) : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Name</strong></td>
                        <td colspan="3">{{ $useraccount->accountName }}</td>
                    </tr>

                    <tr>
                        <td><strong>Address</strong></td>
                        <td colspan="3">{{ $useraccount->address1 }} {{ $useraccount->address2 }}</td>
                    </tr>

                    <tr>
                        <td><strong>City</strong></td>
                        <td>{{ $useraccount->cityName }}</td>
                        <td><strong>Taluka</strong></td>
                        <td>{{ $useraccount->talukaName }}</td>
                    </tr>

                    <tr>
                        <td><strong>District</strong></td>
                        <td>{{ $useraccount->districtName }}</td>
                        <td><strong>State</strong></td>
                        <td>{{ $useraccount->stateName }}</td>
                    </tr>

                    <tr>
                        <td><strong>Mobile</strong></td>
                        <td>{{ $useraccount->mobileNo }}</td>
                        <td><strong>Model</strong></td>
                        <td>{{ $lead->modelName }}</td>
                    </tr>

                    <tr>
                        <td><strong>Variant</strong></td>
                        <td>{{ $lead->variantName }}</td>
                        <td><strong>Colour</strong></td>
                        <td>{{ $lead->colourName }}</td>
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
            </td>
        </tr>

        <!-- Subsidy Details -->
        @if($subsidyAmount > 0)
        <tr>
            <td colspan="2">
                <table>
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
            </td>
        </tr>
        @endif

        <!-- Description -->
        <tr>
            <td colspan="2">
                <table>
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
                        <td>Insurance</td>
                        <td></td>
                        <td>{{$lead->insurance}}</td>
                        <td></td>
                        <td>0</td>
                        <td>{{$lead->insuranceDiscount}}</td>
                        <td class="right">{{$lead->insuranceAmount}}/-</td>
                    </tr>
                    <tr>
                        <td>Road Side Assistance</td>
                        <td></td>
                        <td>{{$lead->roadSideAssistance}}</td>
                        <td>{{$lead->roadSideAssistanceTax}} %</td>
                        <td>{{(($lead->roadSideAssistance - $lead->roadSideAssistanceDiscount) * $lead->roadSideAssistanceTax)/100}}</td>
                        <td>{{$lead->roadSideAssistanceDiscount}}</td>
                        <td class="right">{{$lead->roadSideAssistanceAmount}}/-</td>
                    </tr>
                    @if($lead->exWarranty3_2_checkBox == 1)
                    <tr>
                        <td>Ex. Warranty (3+2)</td>
                        <td></td>
                        <td>{{$lead->exWarranty3_2}}</td>
                        <td>{{$lead->exWarranty3_2Tax}} %</td>
                        <td>{{(($lead->exWarranty3_2 - $lead->exWarranty3_2Discount) * $lead->exWarranty3_2Tax)/100}}</td>
                        <td>{{$lead->exWarranty3_2Discount}}</td>
                        <td class="right">{{$lead->exWarranty3_2Amount}}/-</td>
                    </tr>
                    @endif
                    <tr>
                        <td>Hypothecation Charges</td>
                        <td></td>
                        <td>{{$lead->hypothecationCharge}}</td>
                        <td></td>
                        <td>0</td>
                        <td>{{$lead->hypothecationChargeDiscount}}</td>
                        <td class="right">{{$lead->hypothecationChargeAmount}}/-</td>
                    </tr>
                    <tr>
                        <td>PDI</td>
                        <td></td>
                        <td>{{$lead->pdi}}</td>
                        <td>{{$lead->pdiTax}} %</td>
                        <td>{{(($lead->pdi - $lead->pdiDiscount) * $lead->pdiTax)/100}}</td>
                        <td>{{$lead->pdiDiscount}}</td>
                        <td class="right">{{$lead->pdiAmount}}/-</td>
                    </tr>
                    <tr>
                        <td>RTO & Registration Charges</td>
                        <td></td>
                        <td>{{$lead->RTORegistrationCharge}}</td>
                        <td>{{$lead->RTORegistrationChargeTax}} %</td>
                        <td>{{(($lead->RTORegistrationCharge - $lead->RTORegistrationChargeDiscount) * $lead->RTORegistrationChargeTax)/100}}</td>
                        <td>{{$lead->RTORegistrationChargeDiscount}}</td>
                        <td class="right">{{$lead->RTORegistrationChargeAmount}}/-</td>
                    </tr>
                    <tr>
                        <td>HSRP Charge</td>
                        <td></td>
                        <td>{{$lead->hsrpCharge}}</td>
                        <td>{{$lead->pdiTax}} %</td>
                        <td>{{(($lead->pdi - $lead->pdiDiscount) * $lead->pdiTax)/100}}</td>
                        <td>{{$lead->hsrpChargeDiscount}}</td>
                        <td class="right">{{$lead->hsrpChargeAmount}}/-</td>
                    </tr>
                    @if(!empty($accessoriesArray))
                        @foreach($accessoriesArray as $row)
                            @if(isset($row['activestatus']) && $row['activestatus'] == 1)
                                <tr>
                                    <td>{{ $row['itemName'] }}</td>
                                    <td>{{ $row['HSNCode'] ?? '' }}</td>
                                    <td>{{ $row['salesPrice'] }}</td>
                                    <td>{{ $row['taxSlab'] }} %</td>
                                    <td>{{ ((($row['salesPrice'] ?? 0) - ($row['discount'] ?? 0)) * ($row['taxSlab'] ?? 0))/100 }}</td>
                                    <td>{{ $row['discount'] ?? 0 }}</td>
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
            </td>
        </tr>

        <!-- Payment -->
        <tr>
            <td colspan="2">
                <div class="box-title">Receipt Info</div>
                <div class="flex">
                    <div class="box">
                        <div class="row"><div class="label">Quotation Amount</div><div class="value">₹ {{ number_format($lead->totalAmount, 2) }}</div></div>
                        <div class="row"><div class="label">Payment Type</div><div class="value">{{ $voucher->paymentType }}</div></div>
                        <div class="row"><div class="label">Receipt No</div><div class="value">{{ $voucher->unicode }}</div></div>
                    </div>

                    <div class="box">
                        <div class="row"><div class="label">Paid Amount</div><div class="value">₹ {{ number_format($voucher->amount, 2) }}</div></div>
                        <div class="row"><div class="label">Payment Mode</div><div class="value">{{ $voucher->mode }}</div></div>
                        <div class="row"><div class="label">Date</div><div class="value">{{ \Carbon\Carbon::parse($voucher->date)->format('d-m-Y') }}</div></div>
                    </div>
                </div>

                <div class="row"><div class="label">Narration</div><div class="value">{{ $voucher->narration }}</div></div>
                <div class="row"><div class="label">The Sum Of</div><div class="value">{{ $amountInWords }}</div></div>

                <!-- AMOUNT -->
                <div class="amount-box">
                    Paid Amount : ₹ {{ number_format($voucher->amount, 2) }}
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <strong>Terms & Conditions:</strong><br>
                {!! $userCompany->bookingTermsCondition !!}
            </td>
        </tr>

        <!-- Signature -->
        <tr>
            <td class="center" style="padding-top:60px;">
                _______________________<br>
                Authorized Signature
            </td>
            <td class="center" style="padding-top:60px;">
                _______________________<br>
                Customer Signature
            </td>
        </tr>
    </table>

</div>

<div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

</body>
</html>