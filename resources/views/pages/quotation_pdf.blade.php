<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
  <title>AUTOBOOK - Quotation</title>
  <style>
     /* @page { margin: 20px; } */
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
      color: #000;
      /* display: flex;
      justify-content: center; */
      /* background: #f9f9f9; */
      margin: 0;
      padding: 0;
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
      /* text-transform: uppercase; */
      color: #fff;
    }

    .section-title2 {
      background: #f0f5ff;
      font-weight: bold;
      /* text-transform: uppercase; */
    }

    .right {
      text-align: right;
    }

    .center {
      text-align: center;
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
        $logoPath = public_path('branch_logo/' . $branch->logoImages);
    } else {
        $logoPath = $userCompany->logoImages
            ? public_path('company_logo/' . $userCompany->logoImages)
            : public_path('company_logo/default.jpg');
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
          <table>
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
                <img src="{{ $logoPath }}" width="150px">
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="2" class="header-title">Quotation / Proforma Invoice</td>
      </tr>

      <!-- Customer Details -->
      <tr>
        <td colspan="2">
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
              <td><strong>Name:</strong></td>
              <td>{{$lead->customerName}}</td>
              <td><strong>City:</strong></td>
              <td>{{$lead->cityName}}</td>
            </tr>
            <tr>
              <td><strong>Mobile:</strong></td>
              <td>{{$lead->mobileNo}}</td>
              <td><strong>Model:</strong></td>
              <td>{{$lead->modelName}}</td>
            </tr>
            <tr>
              <td><strong>Variant:</strong></td>
              <td>{{$lead->variantName}}</td>
              <td><strong>Colour:</strong></td>
              <td>{{$lead->colourName}}</td>
            </tr>
            <tr>
              <td colspan="4">{{ $lead->employeeName }} ({{ $lead->roleName }})</td>
            </tr>
          </table>
        </td>
      </tr>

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

      <!-- Description Table -->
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
              <td>EX-Showroom Price</td>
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
              <td>{{$lead->hsrpChargeTax}} %</td>
              <td>{{(($lead->hsrpCharge - $lead->hsrpChargeDiscount) * $lead->hsrpChargeTax)/100}}</td>
              <td>{{$lead->hsrpChargeDiscount}}</td>
              <td class="right">{{$lead->hsrpChargeAmount}}/-</td>
            </tr>
            @if(!empty($accessoriesArray))
                @foreach($accessoriesArray as $row)
                  @if(isset($row['activestatus']) && $row['activestatus'] == 1)
                    <tr>
                        <td>{{ $row['itemName'] }}</td>
                        <td>{{ $row['HSNCode'] ?? '' }}</td>
                        <td>{{ $row['salesPrice'] ?? '' }}</td>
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

      <!-- Exchange Details -->
      @if($lead->changeVehicle == 1)
        <tr>
          <td colspan="2">
            <table>
              <tr class="section-title">
                <td colspan="4">Change Current Vehicle</td>
              </tr>
              <tr>
                <td><strong>Existing Model :</strong></td>
                <td>{{$lead->existingCustomerModel}}</td>
                <td><strong>Existing Vehicle Year :</strong></td>
                <td>{{$lead->existingVehicleYear}}</td>
              </tr>
              <tr>
                <td><strong>Existing Variant :</strong></td>
                <td>{{$lead->existingCustomerVariant}}</td>
                <td><strong>Expected Price for Existing Vehicle :</strong></td>
                <td>{{$lead->customerExpectedPrice}}</td>
              </tr>
            </table>
          </td>
        </tr>
      @endif

      <!-- Payment Details -->
      <tr>
        <td colspan="2">
          <table>
            <tr class="section-title">
              <td colspan="2">Payment Details</td>
            </tr>
            <tr>
              <td>DD/Cheque Payorder should be drawn in favour of:</td>
              <td>{{$displayAccountHolderName}}</td>
            </tr>
            <tr>
              <td>Bank</td>
              <td>{{$displayBankName}}</td>
            </tr>
            <tr>
              <td>Account Number</td>
              <td>{{$displayAccountNumber}}</td>
            </tr>
            <tr>
              <td>IFSC Code</td>
              <td>{{$displayIfscCode}}</td>
            </tr>
          </table>
        </td>
      </tr>

      <!-- Payable Amount -->
      <tr>
        <td colspan="2">
          <strong>Payable Amount:</strong> {{$amountInWords}}
        </td>
      </tr>

      <!-- Enquiry Info -->
      <tr>
        @if($userCompany->advancedLeadSetting == 'Yes')
          <td><strong>Enquiry Type:</strong> {{$lead->enquiryType}}</td>
          <td><strong>Enquiry Source:</strong> {{$lead->source}}</td>
        @else
          <td><strong>Enquiry Source:</strong> {{$lead->source}}</td>
          <td><strong>Profession:</strong> {{$lead->professionName}}</td>
        @endif
      </tr>
      
      @if($userCompany->advancedLeadSetting == 'Yes')
        <tr>
            <td colspan="2"><strong>Profession:</strong> {{$lead->professionName}}</td>
        </tr>
      @endif

      <!-- Terms and Conditions -->
      <tr>
        <td colspan="2">
          <strong>Terms & Conditions:</strong>
          {!! $userCompany->quotationTerms !!}
        </td>
      </tr>

      <!-- Signature Section -->
      <tr>
        <td class="center">
          <hr style="margin-top:60px;">
          Authorized Signature
        </td>
        <td class="center">
          <hr style="margin-top:60px;">
            Customer Signature
        </td>
      </tr>
    </table>
  </div>

  <script>
      window.print();
  </script>
</body>
</html>
