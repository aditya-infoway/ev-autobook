    <!DOCTYPE html>
    <html lang="en">
    @php
    $logo = !empty($userCompany->logoImages)
        ? asset('company_logo/' . $userCompany->logoImages)
        : asset('company_logo/default.jpg');

    $cgstPer = $lead->gstPercent / 2;
    $sgstPer = $lead->gstPercent / 2;

    $netAmount = 0;
    $totalGst = 0;

    $isSameState = ($userCompany->stateId == $useraccount->stateId);

    $subsidyAmount = floatval($lead->subsidy ?? 0);
    $exShowroomEffective = floatval($lead->exShowroomPrice) - $subsidyAmount;
    if ($exShowroomEffective < 0) $exShowroomEffective = 0;

    $netAmount = $lead->exShowroomPriceAmount + $lead->insurance + $lead->roadSideAssistanceAmount + $lead->hypothecationCharge + $lead->RTORegistrationChargeAmount + $lead->hsrpChargeAmount + $lead->pdiAmount;

    $exShowroomPriceGst = ($lead->exShowroomPriceAmount * $lead->exShowroomPriceTax) / 100;
    $insuranceVariantGst = 0;
    $roadSideAssistanceGst = ($lead->roadSideAssistanceAmount * $lead->roadSideAssistanceTax) / 100;
    $hypothecationChargeGst = 0;
    $RTORegistrationChargeGst = ($lead->RTORegistrationChargeAmount * $lead->RTORegistrationChargeTax) / 100;
    $hsrpChargeGst = ($lead->hsrpChargeAmount * $lead->hsrpChargeTax) / 100;
    $pdiGst = ($lead->pdiAmount * $lead->pdiTax) / 100;

    $totalGst = $exShowroomPriceGst + $insuranceVariantGst + $roadSideAssistanceGst + $hypothecationChargeGst + $RTORegistrationChargeGst + $hsrpChargeGst + $pdiGst;

    if($lead->exWarranty3_2_checkBox){
        $netAmount += $lead->exWarranty3_2Amount;
        $exWarranty3_2Gst = ($lead->exWarranty3_2 * $lead->exWarranty3_2Tax) / 100;
        $totalGst += $exWarranty3_2Gst;
    }

    if(!empty($accessoriesallotList)){
        foreach($accessoriesallotList as $row){
            $salesPriceGst = ($row->salesPrice * $row->taxSlab) / 100;
            $netAmount += $salesPriceGst + $row->salesPrice;
            $totalGst += $salesPriceGst;
        }
    }

    // Discount deduction
    $netAmount -= (float) ($lead->discount ?? 0);
    $netAmount -= (float) ($lead->schemeDiscount ?? 0);
    $netAmount -= (float) ($lead->exchangeDiscount ?? 0);

    @endphp

@php

    $totalRate = 0;
    $totalDiscount = 0;

    // Main Items — Ex-Showroom ab subsidy minus karke (effective basic) count hoga
    $totalRate += $exShowroomEffective;
    $totalDiscount += $lead->exShowroomDiscount;

    $totalRate += $lead->insurance;
    $totalDiscount += $lead->insuranceDiscount;

    $totalRate += $lead->roadSideAssistance;
    $totalDiscount += $lead->roadSideAssistanceDiscount;

    if($lead->exWarranty3_2_checkBox){
        $totalRate += $lead->exWarranty3_2;
        $totalDiscount += $lead->exWarranty3_2Discount;
    }

    $totalRate += $lead->hypothecationCharge;
    $totalDiscount += $lead->hypothecationChargeDiscount;

    $totalRate += $lead->RTORegistrationCharge;
    $totalDiscount += $lead->RTORegistrationChargeDiscount;

    $totalRate += $lead->pdi;
    $totalDiscount += $lead->pdiDiscount;

    $totalRate += $lead->hsrpCharge;
    $totalDiscount += $lead->hsrpChargeDiscount;

    // Accessories
    if(!empty($accessoriesallotList)){
        foreach($accessoriesallotList as $row){
            $totalRate += $row->salesPrice;
            $totalDiscount += $row->discount;
        }
    }

@endphp

    <head>
        <meta charset="UTF-8">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
        <title>AUTOBOOK - Invoice Print</title>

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

                @page {
                    size: A4;
                    margin: 10mm;
                }

                body {
                    background: none;
                }

                .page {
                    page-break-after: always;
                    padding: 10mm;
                    /* ✅ IMPORTANT */
                    min-height: 277mm;
                    /* ✅ A4 height fix */
                    box-sizing: border-box;
                    /* ✅ MUST */
                    box-shadow: none;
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
            }
        </style>
    </head>

    <body
        style="font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0px; color: #333; font-size: 10pt;">

        <div class="page">
            <div style="position: relative;">
                <h2 style="text-align:center; font-size:18px; color:#003399; margin:0;">
                    Invoice
                </h2>

                <div style="
                    position:absolute;
                    top:0;
                    right:0;
                    font-size:12px;
                ">
                    <strong>(Original for Receipt)</strong>
                </div>
            </div>


            <table
                style="width: 100%; border-collapse: collapse; border-bottom: 3px solid #003399; padding-bottom: 15px; margin-bottom: 5px;">
                <tr>
                    <td style="width: 100px;">
                        <img src="{{ $logo }}" alt="Company Logo" style="width: 150px;">
                    </td>
                    <td style="padding-left: 20px; vertical-align: top;">
                        <h2 style="font-size: 18pt; margin: 0 0 5px 0; color: #003399;">{{$userCompany->companyName}}</h2>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;">{{$userCompany->address1}} {{$userCompany->address2}} <br><strong>Dist.</strong>{{$userCompany->cityName}},
                            <strong>State: </strong>{{$userCompany->stateName}}, <strong>State Code:</strong> {{$userCompany->iso2}}, <strong>Pin-</strong>{{$userCompany->pinCode}}.
                        </p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>GSTIN/UIN:</strong> {{$userCompany->GSTNo}} | <strong>CIN:</strong>
                            {{$userCompany->cin}}
                        </p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt; font-weight: bold;">PAN: {{$userCompany->panNoOrPin}}</p>
                    </td>
                </tr>
            </table>

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                <tr>
                    <td
                        style="width: 50%; border: 1px solid #ddd; padding: 12px; vertical-align: top; background-color: #f9f9f9;">
                        <strong style="font-size: 11pt; color: #003399;">Bayer (Bill to)</strong><br>
                        <p style="margin: 4px 0; line-height: 1.4;"><strong>{{$useraccount->accountName}}</strong></p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;">{{$useraccount->address1}} {{$useraccount->address2}}</p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>Dist : </strong>{{$useraccount->districtName}}</p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>State :</strong> {{$useraccount->stateName}}, <strong>State Code :</strong> {{$useraccount->iso2}}, <strong>Pin - </strong>{{$useraccount->pincode}}. </p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>Mobile :</strong> {{$useraccount->mobileNo}}</p>
                    </td>
                    <td
                        style="width: 50%; border: 1px solid #ddd; padding: 12px; vertical-align: top; background-color: #f9f9f9;">
                        <strong style="font-size: 11pt; color: #003399;">Invoice Details</strong><br>
                        <p style="margin: 4px 0; line-height: 1.4;"><strong>Invoice No &nbsp;:</strong> {{$lead->invoiceNo}}</p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>Invoice Date :</strong> {{ !empty($lead->invoiceDate) ? \Carbon\Carbon::parse($lead->invoiceDate)->format('d-m-Y') : '' }}
                        </p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>Dealer Code :</strong> {{$userCompany->dealerCode}}</p>
                        <p style="margin: 2px 0; line-height: 1.4; font-size: 9pt;"><strong>Location &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</strong> {{$userCompany->dealerLocation}}</p>
                        @if(!empty($lead->financeName))
                        <p style="margin: 4px 0; line-height: 1.4;">
                            <strong>Finance Name :</strong> {{ $lead->financeName }}
                        </p>
                        @endif
                    </td>
                </tr>
            </table>

            @if($subsidyAmount > 0)
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                <tr>
                    <td colspan="2" style="background-color:#003399; color:#fff; padding:8px; font-weight:bold; font-size:11pt;">
                        Subsidy Details
                    </td>
                </tr>
                <tr>
                    <td style="border:1px solid #ddd; padding:8px; font-weight:bold; width:60%;">Ex-Showroom Price</td>
                    <td style="border:1px solid #ddd; padding:8px; text-align:right;">{{ number_format($lead->exShowroomPrice, 2) }}</td>
                </tr>
                <tr>
                    <td style="border:1px solid #ddd; padding:8px; font-weight:bold;">Subsidy</td>
                    <td style="border:1px solid #ddd; padding:8px; text-align:right; color:#c00;">- {{ number_format($subsidyAmount, 2) }}</td>
                </tr>
                <tr>
                    <td style="border:1px solid #ddd; padding:8px; font-weight:bold;">Ex-Showroom Price (After Subsidy)</td>
                    <td style="border:1px solid #ddd; padding:8px; text-align:right;">{{ number_format($exShowroomEffective, 2) }}</td>
                </tr>
            </table>
            @endif

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                <thead>
                    <tr style="background-color: #003399; color: #fff;">
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: left; width: 41%; font-size: 10pt;">
                            Description of Goods</th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: center; width: 8%; font-size: 10pt;">
                            HSN/SAC</th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: right; width: 10%; font-size: 10pt;">
                            Rate</th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: center; width: 5%; font-size: 10pt;">
                            Qty</th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: center; width: 8%; font-size: 10pt;">
                            CGST </th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: center; width: 8%; font-size: 10pt;">
                            SGST </th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: center; width: 8%; font-size: 10pt;">
                            IGST </th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: center; width: 8%; font-size: 10pt;">
                            Discount </th>
                        <th
                            style="border: 1px solid #003399; padding: 10px 8px; text-align: right; width: 15%; font-size: 10pt;">
                            Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>{{$lead->itemName}}</strong>
                            <table style="padding-left: 10px; font-size:12px; width:100%;">
                                <tr>
                                    <td>Chassi No : {{$lead->chassisNo}}</td>
                                </tr>
                                <tr>
                                    <td>Engine No : {{$lead->batteryNo}}</td>
                                </tr>
                                <tr>
                                    <td>Motor No : {{$lead->motorNo}}</td>
                                </tr>
                                <tr>
                                    <td>Charger No : {{$lead->chargerNo}}</td>
                                </tr>
                                <tr>
                                    <td>Key No : {{$lead->keyNo}}</td>
                                </tr>
                                <tr>
                                    <td>Colour : {{$lead->colourName}}</td>
                                </tr>
                            </table>
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->HSNCode}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($exShowroomEffective, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->gstPercent/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->gstPercent/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            {{$lead->gstPercent}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->exShowroomDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->exShowroomPriceAmount, 2)}}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>Insurance</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->insurance, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            0%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            0%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            0%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->insuranceDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->insuranceAmount, 2)}}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>Road Side Assistance</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->roadSideAssistance, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->roadSideAssistanceTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->roadSideAssistanceTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            {{$lead->roadSideAssistanceTax}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->roadSideAssistanceDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->roadSideAssistanceAmount, 2)}}</td>
                    </tr>
                    @if ($lead->exWarranty3_2_checkBox)
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>Ex-Warranty (3 + 2)</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->exWarranty3_2, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->exWarranty3_2Tax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->exWarranty3_2Tax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            {{$lead->exWarranty3_2Tax}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->exWarranty3_2Discount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->exWarranty3_2Amount, 2)}}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>Hypothecation Charge</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->hypothecationCharge, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            0%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            0%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            0%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->hypothecationChargeDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->hypothecationChargeAmount, 2)}}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>PDI</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->pdi, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->pdiTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->pdiTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            {{$lead->pdiTax}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->pdiDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->pdiAmount, 2)}}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>RTO Charge</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->RTORegistrationCharge, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->RTORegistrationChargeTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->RTORegistrationChargeTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            {{$lead->RTORegistrationChargeTax}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->RTORegistrationChargeDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->RTORegistrationChargeAmount, 2)}}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>HSRP Charge</strong></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;"></td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->hsrpCharge, 2)}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->hsrpChargeTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if($isSameState)
                            {{$lead->hsrpChargeTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                            @if(!$isSameState)
                            {{$lead->hsrpChargeTax/2}}%
                            @endif
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$lead->hsrpChargeDiscount}}</td>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{number_format($lead->hsrpChargeAmount, 2)}}</td>
                    </tr>
                    @if(!empty($accessoriesallotList))
                        @foreach($accessoriesallotList as $row)
                            @if(isset($row['activestatus']) && $row['activestatus'] == 1)
                                <tr>
                                    <td style="border: 1px solid #ddd; padding: 8px; padding-bottom:20px;"><strong>{{ $row->itemName }}</strong></td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{ $row->HSNCode }}</td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{ number_format($row->salesPrice, 2) }}</td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">1</td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                                        @if($isSameState)
                                        {{$row->taxSlab/2}}%
                                        @endif
                                    </td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                                        @if($isSameState)
                                        {{$row->taxSlab/2}}%
                                        @endif
                                    </td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">
                                        @if(!$isSameState)
                                        {{$row->taxSlab}}%
                                        @endif
                                    </td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: center; padding-bottom:20px;">{{$row->discount}}</td>
                                    <td style="border: 1px solid #ddd; padding: 8px; text-align: right; padding-bottom:20px;">{{ number_format($row->amount, 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    @endif
                    <tr style="font-weight: bold; background-color: #f0f5ff;">
                        <td colspan="2" style="border:1px solid #ddd; padding:8px; text-align:right;">Total</td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:right;">
                            {{ number_format($totalRate, 2) }}
                        </td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:center;">-</td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:right;">---</td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:right;">---</td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:right;">---</td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:right;">
                            {{ number_format($totalDiscount, 2) }}
                        </td>

                        <td style="border:1px solid #ddd; padding:8px; text-align:right;">
                            {{ number_format($netAmount, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="clear: both; height: 10px;"></div>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 50%; padding: 0; vertical-align: top;">
                        <table style="width: 100%; border-collapse: collapse; border: 2px solid #003399;">
                            <tbody>
                                <tr style="background-color: #f0f5ff;">
                                    <td
                                        style="padding: 8px 10px; font-weight: bold; width: 60%; border-bottom: 1px solid #ccc;">
                                        Account Holder Name</td>
                                    <td
                                        style="padding: 8px 10px; text-align: right; width: 40%; border-bottom: 1px solid #ccc;">
                                        {{$userCompany->accountHolderName}}
                                    </td>
                                </tr>
                                <tr style="background-color: #f0f5ff;">
                                    <td
                                        style="padding: 8px 10px; font-weight: bold; width: 60%; border-bottom: 1px solid #ccc;">
                                        Bank Name</td>
                                    <td
                                        style="padding: 8px 10px; text-align: right; width: 40%; border-bottom: 1px solid #ccc;">
                                        {{$userCompany->bankName}}
                                    </td>
                                </tr>
                                <tr style="background-color: #f0f5ff;">
                                    <td
                                        style="padding: 8px 10px; font-weight: bold; width: 60%; border-bottom: 1px solid #ccc;">
                                        Account Number</td>
                                    <td
                                        style="padding: 8px 10px; text-align: right; width: 40%; border-bottom: 1px solid #ccc;">
                                        {{$userCompany->accountNumber}}
                                    </td>
                                </tr>
                                <tr style="background-color: #f0f5ff;">
                                    <td
                                        style="padding: 8px 10px; font-weight: bold; width: 60%; border-bottom: 1px solid #ccc;">
                                        IFSC Code</td>
                                    <td
                                        style="padding: 8px 10px; text-align: right; width: 40%; border-bottom: 1px solid #ccc;">
                                        {{$userCompany->ifscCode}}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>

                    <td style="width: 50%; padding: 0;">
                        <table style="width: 100%; border-collapse: collapse; border: 2px solid #003399; padding-left:10px;">
                            <tbody>
                                <tr style="background-color: #f0f5ff;">
                                    <td
                                        style="padding: 8px 10px; font-weight: bold; width: 60%; border-bottom: 1px solid #ccc;">
                                        Total Amount</td>
                                    <td
                                        style="padding: 8px 10px; text-align: right; width: 40%; border-bottom: 1px solid #ccc;">
                                        {{number_format($netAmount, 2)}}
                                    </td>
                                </tr>
                                @if($isSameState)
                                {{-- CGST + SGST --}}
                                <tr>
                                    <td style="padding: 8px 10px; font-weight: bold; border-bottom: 1px solid #ccc;">
                                        CGST
                                    </td>
                                    <td style="padding: 8px 10px; text-align: right; border-bottom: 1px solid #ccc;">
                                        {{ number_format($totalGst/2, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 10px; font-weight: bold; border-bottom: 1px solid #ccc;">
                                        SGST
                                    </td>
                                    <td style="padding: 8px 10px; text-align: right; border-bottom: 1px solid #ccc;">
                                        {{ number_format($totalGst/2, 2) }}
                                    </td>
                                </tr>
                                @else
                                {{-- IGST --}}
                                <tr>
                                    <td style="padding: 8px 10px; font-weight: bold; border-bottom: 1px solid #ccc;">
                                        IGST
                                    </td>
                                    <td style="padding: 8px 10px; text-align: right; border-bottom: 1px solid #ccc;">
                                        {{ number_format($totalGst, 2) }}
                                    </td>
                                </tr>
                                @endif
                                @if($lead->exchangeDiscount)
                                    <tr>
                                        <td style="padding: 8px 10px; font-weight: bold; border-bottom: 1px solid #ccc;">
                                            Exchange Discount
                                        </td>
                                        <td style="padding: 8px 10px; text-align: right; border-bottom: 1px solid #ccc;">
                                            {{ number_format($lead->exchangeDiscount, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                <tr style="background-color: #003399; color: #fff; font-size: 13pt;">
                                    <td style="padding: 10px; font-weight: bold;">GRAND TOTAL</td>
                                    <td style="padding: 10px; text-align: right; font-weight: bold;">{{number_format($netAmount, 2)}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>

            <div style="margin-top: 10px; padding-top: 10px;">
                <p style="font-size: 9pt; text-align: right; font-style: italic; margin: 2px 0;">
                    Amount in Words: <strong style="color: #000;">{{\App\Http\Controllers\Controller::numberToWordsIndian($netAmount)}}</strong>
                </p>
            </div>

            <table style="width: 100%; border-collapse: collapse; margin:25px 0 25px;">
                <tr>
                    <td
                        style="width: 50%; border: 1px solid #ddd; padding: 12px; vertical-align: top; background-color: #f9f9f9;">
                        <strong style="font-size: 11pt; color: #003399;">Declaration</strong><br>
                        <p style="font-size: 9pt; margin: 5px 0;">We declare that this invoice shows the actual price of the
                            goods described and that all particulars are true and correct.</p>
                    </td>
                    <td
                        style="width: 50%; border: 1px solid #ddd; padding: 12px; vertical-align: top; background-color: #f9f9f9;">
                        <strong style="font-size: 11pt; color: #003399;">Remarks</strong><br>
                        <p style="font-size: 9pt; margin: 5px 0;">Please handle the goods with care. Warranty as per company
                            policy.</p>
                    </td>
                </tr>
            </table>

            <strong>Terms & Conditions:</strong>
            {!! $userCompany->salesTerms !!}

            <table style="width: 100%; margin-top: 70px; border-collapse: collapse;">
                <tr>
                    <td style="width: 48%; text-align: center; vertical-align: bottom;">
                        <p style="margin-bottom: 60px; border-top: 1px solid #555;">Customer Signature</p>
                    </td>
                    <td style="width: 48%; text-align: center; vertical-align: bottom;">
                        <p style="margin-bottom: 60px; border-top: 1px solid #555;">Company Signature</p>
                    </td>
                </tr>
            </table>

        </div>

        <div class="print-btn">
            <button onclick="window.print()">Print</button>
        </div>

    </body>

</html>