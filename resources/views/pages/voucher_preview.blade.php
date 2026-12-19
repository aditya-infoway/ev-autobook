<!DOCTYPE html>
<html>
<head>
    @php
        $isReceipt = in_array($voucherType, ['CASH RECEIPT', 'BANK RECEIPT']);
    @endphp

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
        $displayIso2    = $useBranch && !empty($branch->iso2) ? $branch->iso2 : $userCompany->iso2;
        $displayMobile   = $useBranch && !empty($branch->mobileNo) ? $branch->mobileNo : $userCompany->mobileNo;
        $displayPhone    = $useBranch && !empty($branch->phoneNo) ? $branch->phoneNo : $userCompany->phoneNo;
        $displayGST      = $useBranch && !empty($branch->gstNo) ? $branch->gstNo : $userCompany->GSTNo;
        $displayEmail    = $useBranch && !empty($branch->email) ? $branch->email : $userCompany->email;
        $displayCin      = $useBranch && !empty($branch->cin) ? $branch->cin : $userCompany->cin;
        $displayPinCode  = $useBranch && !empty($branch->pinCode) ? $branch->pinCode : $userCompany->pinCode;
        

    @endphp

    <title>{{ $isReceipt ? 'Receipt Voucher' : 'Payment Voucher' }}</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f2f2f2;
        }

        .voucher {
            max-width: 190mm;
            margin: 20px auto;
            background: #fff;
            border: 1px solid #000;
            padding: 20px;
        }

        /* .header {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
        }

        .sub-header {
            text-align: right;
            font-size: 12px;
            margin-top: 5px;
        } */

        .header {
            position: relative;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
        }

        .header-center {
            pointer-events: none;
        }

        .sub-header {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            font-weight: normal;
            text-transform: none;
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
            /* border: 1px solid #000; */
            /* padding: 10px; */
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
            font-size: 14px;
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

        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .sign {
            width: 260px;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 6px;
            font-size: 14px;
        }

        .print-btn {
            text-align: center;
            margin-top: 20px;
        }

        @media print {
            body { background: #fff; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

@for($i = 1; $i<= 2; $i++)

    @if($i == 2)
        <div class="value" style="max-width: 200mm; margin: 0px auto;"></div>
    @endif

    <div class="voucher">

        <div class="header">
            <div class="header-center">
                {{ $isReceipt ? 'Receipt Voucher' : 'Payment Voucher' }}
            </div>
            <div class="sub-header">
                @if($i == 2)
                    Company Copy
                @else
                    Customer Copy
                @endif
            </div>
        </div>

        <!-- TOP TWO COLUMN -->
        <div class="flex">
            <div class="box">
                <div class="box-title">Company Details</div>
                <div class="row"><div class="label">Company Name</div><div class="value">{{ $displayName }}</div></div>
                <div class="row"><div class="label">Address</div><div class="value">{{ $displayAddress1 }} {{ $displayAddress2 }}</div></div>
                <div class="row"><div class="label">District</div><div class="value">{{ $displayCity }}</div></div>
                <div class="row"><div class="label">State / Code</div><div class="value">{{ $displayState }} - {{ $displayIso2 }}</div></div>
                <div class="row"><div class="label">GSTIN</div><div class="value">{{ $displayGST }}</div></div>
                <div class="row"><div class="label">Phone</div><div class="value">{{ $displayPinCode }}</div></div>
            </div>

            <div class="box">
                <div class="box-title">Receipt Info</div>
                <div class="row"><div class="label">Receipt No</div><div class="value">{{ $voucher->unicode }}</div></div>
                <div class="row"><div class="label">Date</div><div class="value">{{ \Carbon\Carbon::parse($voucher->date)->format('d-m-Y') }}</div></div>
                <div class="row"><div class="label">Payment Type</div><div class="value">{{ $voucher->paymentType }}</div></div>
                <div class="row"><div class="label">Payment Mode</div><div class="value">{{ $voucher->mode }}</div></div>
                <div class="row"><div class="label">Amount</div><div class="value">₹ {{ number_format($voucher->amount, 2) }}</div></div>
                <div class="row"><div class="label">Narration</div><div class="value">{{ $voucher->narration }}</div></div>
            </div>
        </div>

        <!-- PARTY DETAILS -->
        <div class="full-box">
            <div class="box-title">
                {{ $isReceipt ? 'Received With Thanks From' : 'Payable With Thanks To' }}
            </div>

            <div class="row"><div class="label">Name</div><div class="value">{{ $voucher->accountName }}</div></div>
            <div class="row"><div class="label">Address</div><div class="value">{{ $voucher->address1 }} {{ $voucher->address2 }} </div></div>
            
            <!-- SAME WIDTH -->
            <div class="flex">
                <div class="half">
                    <div class="row">
                        <div class="label">Mobile No</div>
                        <div class="value">{{ $voucher->mobileNo }}</div>
                    </div>
                </div>

                <div class="half">
                    <div class="row">
                        <div class="label">Pin Code</div>
                        <div class="value">{{ $voucher->pincode }}</div>
                    </div>
                </div>
            </div>

            <div class="row"><div class="label">The Sum Of</div><div class="value">{{ $amountInWords }}</div></div>
            
        </div>

        <!-- AMOUNT -->
        <div class="amount-box">
            Total Amount : ₹ {{ number_format($voucher->amount, 2) }}
        </div>

        <!-- SIGNATURE -->
        <div class="footer">
            <div class="sign">Signature of Customer</div>
            <div class="sign">Authorised Signatory</div>
        </div>

    </div>
@endfor

<div class="print-btn">
    <button onclick="window.print()">🖨 Print Voucher</button>
</div>

</body>
</html>