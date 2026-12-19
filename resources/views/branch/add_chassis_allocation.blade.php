@extends('branch.layouts.app')
@section('title', 'Vehicle Booking')

@section('content')
<style>
    .account-preview-pdf-box {
        max-width: 100%; max-height: 120px; border-radius: 6px; border: 1px solid #ddd;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        text-decoration: none; background: #fdf2f2; color: #dc3545 !important; padding: 10px 16px;
    }
    .account-preview-pdf-box:hover { background: #fbe5e5; }
    .account-preview-pdf-box i { font-size: 28px; }
    .account-preview-pdf-box span { font-size: 11px; margin-top: 4px; color: #555; }

    .delivery-item {
        position: relative; border: 2px solid #e5e7eb; border-radius: 16px; background: #fff;
        padding: 15px; transition: all .3s ease; cursor: pointer; height: 100%;
    }
    .delivery-item:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,.08); }
    .delivery-item.active { border-color: #198754; background: #f0fff5; }
    .delivery-title { text-align: center; font-weight: 600; font-size: 14px; }
    .delivery-check { position: absolute; top: 16px; right: 15px; transform: scale(1.3); }
    .upload-box { display: none; margin-top: 15px; }
    .preview-box { width: 100%; height: 120px; border: 1px dashed #ced4da; border-radius: 10px; overflow: hidden; margin-top: 10px; }
    .preview-box img { width: 100%; height: 100%; object-fit: cover; }

    .bk-sub { font-size:12px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; color:#7a8699; margin:6px 0 10px; }
    .bk-divider { border-top:1px dashed #dfe5ee; margin:14px 0; }
    .bk-stat { border-radius:10px; padding:10px 12px; height:100%; border:1px solid transparent; }
    .bk-stat .lbl { font-size:12px; font-weight:600; opacity:.85; }
    .bk-stat .val { font-size:18px; font-weight:800; margin-top:2px; }
    .bk-stat.blue   { background:#e8f0fe; color:#1d4ed8; border-color:#c7d8fb; }
    .bk-stat.purple { background:#f1ebff; color:#6d28d9; border-color:#dccffb; }
    .bk-stat.green  { background:#e7f8ee; color:#15803d; border-color:#bfe9cf; }
    .bk-stat.orange { background:#fff4e5; color:#c2410c; border-color:#fcd9a8; }
    .bk-entry { border:1px solid #cfd8e6; border-radius:10px; padding:14px; background:#fbfcfe; margin-top:12px; }
</style>

@php
    // Delivery challan items: [checkbox name, image field, title]
    $deliveryItems = [
        ['bChassisNo',     'chassisImage',         'Chassis No'],
        ['bBatteryNo',     'batteryImage',         'Battery No'],
        ['bMotorNo',       'motorImage',           'Motor No'],
        ['bChargerNo',     'chargerImage',         'Charger No'],
        ['bKeyNo',         'keyImage',             'Key No'],
        ['warrantyBook',   'warrantyBookImage',    'Delivery Certificate'],
        ['odoMeter',       'odoMeterImage',        'Odo Meter'],
        ['left',           'vehicleLeftImage',     'Left View'],
        ['right',          'vehicleRightImage',    'Right View'],
        ['top',            'vehicleTopImage',      'Top View'],
        ['bottom',         'vehicleBottomImage',   'Bottom View'],
        ['vehicleDelivery','vehicleDeliveryImage', 'Vehicle Delivery Img'],
        ['pme',            'pmeImage',             'PME Img'],
    ];

    // Exchange files: [field, label]
    $exchangeFiles = [
        ['rcBookImage', 'RC Book Image'],
        ['leftImage',   'Left Side Image'],
        ['rightImage',  'Right Side Image'],
        ['topImage',    'Top Side Image'],
        ['bottomImage', 'Bottom Side Image'],
        ['meterImage',  'Meter Image'],
    ];

    $challanOptions = [
        'matin' => 'Matin', 'grabRail' => 'Grab Rail', 'lhMirror' => 'LH Mirror', 'rhMirror' => 'RH Mirror',
        'toolKit' => 'Tool Kit', 'ladiesFootrest' => 'Ladies Footrest', 'manual' => 'Manual',
        'crashGuard' => 'Crash Guard', 'frontTyrePressure' => 'Front Tyre Pressure', 'rearTyrePressure' => 'Rear Tyre Pressure',
    ];

    $vehicleInfoFields = [
        ['exShowroomPriceAmount', 'Ex-Showroom Price'], ['insurance', 'Insurance'],
        ['roadSideAssistanceAmount', 'Road Side Assistance'], ['exWarranty3_2Amount', 'Ex. Warranty (3+2)'],
        ['hypothecationCharge', 'Hypothecation Charges'], ['RTORegistrationChargeAmount', 'RTO & Registration Charges'],
        ['hsrpCharge', 'HSRP Charge'],
    ];
@endphp

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Vehicle Booking</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a></li>
                <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a></li>
                <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a></li>
                <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a></li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('branch.chassis-allocation') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <form id="addBookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="row g-4">

                {{-- ================= CLIENT INFO ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-primary text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-user me-2"></i>Client Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Booking No</label>
                                    <select class="form-select select2" id="leadId" name="leadId">
                                        <option value="">Select Booking No</option>
                                        @foreach($bookingList as $booking)
                                            <option value="{{ $booking->id }}">{{ $booking->bookingNo }} ({{ $booking->accountName }} - {{ $booking->mobileNo }})</option>
                                        @endforeach
                                    </select>
                                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Account Name</label>
                                    <input type="text" class="form-control" id="accountName" placeholder="Account Name" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile No</label>
                                    <input type="text" class="form-control" id="mobileNo" placeholder="Mobile No" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" id="cityName" placeholder="City" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">PAN Card</label>
                                    <input type="text" class="form-control dark-border require-feild" placeholder="PAN Card Number" name="panNo" id="panNo">
                                    <div id="add-panNo-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Aadhar Card No</label>
                                    <input type="text" class="form-control dark-border require-feild" placeholder="Aadhar Number" name="aadharCardNo" id="aadharCardNo">
                                    <div id="add-aadharCardNo-error" class="invalid-feedback d-none"></div>
                                </div>

                                @foreach([['panImage','PAN Card Image'], ['aadharImage','Aadhar Card Image']] as [$f, $lbl])
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label class="form-label">{{ $lbl }}</label>
                                        <a id="download_{{ $f }}" class="text-primary d-none" download target="_blank"><i class="fa fa-download"></i></a>
                                    </div>
                                    <input type="file" class="form-control dark-border" name="{{ $f }}" id="{{ $f }}" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="{{ $f }}Wrapper">
                                        <img id="view_{{ $f }}" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_{{ $f }}_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i><span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-{{ $f }}-error" class="invalid-feedback d-none"></div>
                                </div>
                                @endforeach

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nominee Name</label>
                                    <input type="text" class="form-control" name="nomineeName" placeholder="Enter Nominee Name">
                                    <div id="add-nomineeName-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nominee DOB</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" name="nomineeDateOfBirth" id="nomineeDateOfBirth" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                    <div id="add-nomineeDateOfBirth-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Relation With Nominee</label>
                                    <select class="form-select select2" id="relationNominee" name="relationNominee">
                                        <option value="">Select Relation</option>
                                        @foreach(['Father (FAT)','Mother (MOT)','Spouse (SPO)','Son (SON)','Daughter (DAU)','Brother (BRO)','Sister (SIS)','Husband (HSBD)','Wife (WIFE)','Father-in-law (FIL)','Mother-in-law (MLI)','Other (OTH)'] as $rel)
                                        <option>{{ $rel }}</option>
                                        @endforeach
                                    </select>
                                    <div id="add-relationNominee-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= VEHICLE INFO ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-success text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-clipboard-list me-2"></i>Vehicle Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Booking No</label>
                                    <input type="text" class="form-control require-feild" id="bookingNo" value="" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Booking Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="bookingDate" name="bookingDate" disabled>
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                    <div id="add-bookingDate-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3"><label class="form-label">Model</label>
                                    <input type="text" class="form-control" id="modelName" placeholder="Model" readonly></div>
                                <div class="col-md-6 mb-3"><label class="form-label">Variant</label>
                                    <input type="text" class="form-control" id="variantName" placeholder="Variant" readonly></div>
                                <div class="col-md-6 mb-3"><label class="form-label">Colour</label>
                                    <input type="text" class="form-control" id="colourName" placeholder="Colour" readonly></div>
                                @foreach($vehicleInfoFields as [$id, $lbl])
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">{{ $lbl }}</label>
                                    <input type="text" class="form-control" id="{{ $id }}" readonly>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= PAYMENT MODE ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-info text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-bank me-2"></i>Payment Mode</h5>
                            <a href="#" class="text-white edit-icon" title="Edit"><i class="fa-solid fa-pen-to-square fs-4"></i></a>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Type</label>
                                    <select class="form-select" name="paymentType" id="paymentType">
                                        <option value="" selected>Select Payment Type</option>
                                        <option>CASH</option>
                                        <option>BANK</option>
                                        <option>FINANCE</option>
                                    </select>
                                    <div id="add-paymentType-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>

                            {{-- CASH / BANK: receive payment by --}}
                            <div class="d-none mb-3" id="plainEntryWrap">
                                <label class="form-label fw-bold d-block">Receive Payment By</label>
                                <div class="d-flex flex-wrap gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="plainEntryMode" id="plainCash" value="CASH">
                                        <label class="form-check-label" for="plainCash">Cash</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="plainEntryMode" id="plainBank" value="BANK">
                                        <label class="form-check-label" for="plainBank">Bank</label>
                                    </div>
                                </div>
                            </div>

                            {{-- ===================== FINANCE ===================== --}}
                            <div class="d-none" id="financeDiv">
                                <div class="alert alert-info py-2 d-none" id="financeLockNote">
                                    Finance details were added at booking, so they are view only.
                                </div>

                                <div class="bk-sub">Finance Details</div>
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Finance Done By</label>
                                        <select class="form-select select2" name="financeLedgerId" id="financeLedgerId">
                                            <option value="">Open this select menu</option>
                                            @foreach($financeList as $finance)
                                            <option value="{{ $finance->id }}">{{ $finance->accountName }}</option>
                                            @endforeach
                                        </select>
                                        <div id="add-financeLedgerId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Finance Scheme</label>
                                        <select class="form-select select2" name="financeschemeId" id="financeschemeId">
                                            <option value="">Select Finance Scheme</option>
                                        </select>
                                        <div id="add-financeschemeId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    @foreach([
                                        ['loanROI','Loan ROI','Loan ROI'], ['tenureInMonth','Tenure (Months)','Months'], ['emiAmount','EMI','EMI'],
                                        ['processingCharge','Processing Charge',''], ['stampDuty','Stamp Duty',''],
                                        ['doCharge','Do Charge',''], ['otherCharge','Other Charge',''],
                                    ] as [$id, $lbl, $ph])
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">{{ $lbl }}</label>
                                        <input type="number" step="any" class="form-control" name="{{ $id }}" id="{{ $id }}" @if($ph) placeholder="{{ $ph }}" @endif readonly>
                                        <div id="add-{{ $id }}-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="bk-divider"></div>
                                <div class="bk-sub">Amount Summary</div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="bk-stat blue">
                                            <div class="lbl">Quotation Amount</div>
                                            <div class="val" id="quotationAmountText">₹ 0</div>
                                        </div>
                                        <input type="hidden" name="totalAmountFinance" id="totalAmountFinance">
                                    </div>
                                    <div class="col-6">
                                        <div class="bk-stat purple">
                                            <div class="lbl">Finance Invoice Amount</div>
                                            <div class="val" id="financeInvoiceText">₹ 0</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold mb-1">Finance Amount</label>
                                        <input type="number" step="any" class="form-control fw-bold" name="financeAmount" id="financeAmount" placeholder="Finance Amount">
                                        <div id="add-financeAmount-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold mb-1">Margin Money (Down Payment)</label>
                                        <input type="number" step="any" class="form-control fw-bold" name="marginMoney" id="marginMoney" placeholder="Margin Money">
                                        <div id="add-marginMoney-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bk-stat green">
                                            <div class="lbl">Down Payment Received</div>
                                            <div class="val" id="dpReceivedText">₹ 0</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bk-stat orange">
                                            <div class="lbl">Down Payment Pending</div>
                                            <div class="val" id="dpPendingText">₹ 0</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Do Letter / Assign To / Assign Status --}}
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Do Letter</label>
                                        <input type="file" class="form-control" name="doLetter" id="doLetter" accept="image/*,application/pdf">
                                        <div class="account-image-preview-wrapper mt-2 d-none" id="doLetterWrapper">
                                            <img id="view_doLetter" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                            <a id="view_doLetter_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                                <i class="fa fa-file-pdf"></i><span>View PDF</span>
                                            </a>
                                        </div>
                                        <div id="add-doLetter-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Assign To</label>
                                        <select class="form-select select2" name="financeId" id="financeId">
                                            <option value="">Select Assign To</option>
                                        </select>
                                        <div id="add-financeId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label fw-bold">Assign Status</label>
                                        <select class="form-select select2" id="financeStatus" name="financeStatus">
                                            <option value="0">Pending</option>
                                            <option value="1">Reject</option>
                                            <option value="2">Approved</option>
                                        </select>
                                        <div id="add-financeStatus-error" class="invalid-feedback d-none"></div>
                                    </div>
                                </div>

                                <div class="bk-divider"></div>
                                <div class="bk-sub">Add Entry</div>
                                <div class="d-flex flex-wrap gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="financeEntryType" id="entryFinance" value="FINANCE">
                                        <label class="form-check-label fw-bold" for="entryFinance">Finance</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="financeEntryType" id="entryDown" value="DOWN">
                                        <label class="form-check-label fw-bold" for="entryDown">Down Payment</label>
                                    </div>
                                </div>

                                <div class="d-none mt-3" id="downModeWrap">
                                    <label class="form-label fw-bold d-block">Down Payment By</label>
                                    <div class="d-flex flex-wrap gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="downPaymentMode" id="downCash" value="CASH">
                                            <label class="form-check-label" for="downCash">Cash</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="downPaymentMode" id="downBank" value="BANK">
                                            <label class="form-check-label" for="downBank">Bank</label>
                                        </div>
                                    </div>
                                </div>

                                {{-- FINANCE ENTRY (Bank Receipt, FIN) --}}
                                <div class="bk-entry d-none" id="financeEntryDiv">
                                    <div class="bk-sub">Finance Payment Entry (Bank Receipt)</div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label">Date</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" id="finEntryDate" placeholder="Select Date">
                                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-bold">Account Of</label>
                                            <div class="d-flex flex-wrap gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="finBranchType" id="finBT_main" value="Main Branch" checked>
                                                    <label class="form-check-label" for="finBT_main">{{ $usercompany->companyName }}</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="finBranchType" id="finBT_branch" value="Branch">
                                                    <label class="form-check-label" for="finBT_branch">{{ $branchData->branchName }}</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Bank Account</label>
                                            <select class="form-select" id="finBankAccountId"><option value="">Select Account</option></select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Finance Amount</label>
                                            <input type="number" class="form-control fw-bold" id="finEntryAmount" readonly>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Payment Proof</label>
                                            <input type="file" class="form-control" id="finProof" accept="image/*,application/pdf">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold">Mode</label>
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $m)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="finEntryMode" id="fem{{ $m }}" value="{{ $m }}" {{ $m === 'NEFT' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="fem{{ $m }}">{{ $m }}</label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="col-12 d-none finChequeField">
                                            <label class="form-label">Cheque No.</label>
                                            <input type="text" class="form-control" id="finChequeNo" placeholder="Enter Cheque No">
                                        </div>
                                        <div class="col-6 d-none finChequeField">
                                            <label class="form-label">Cheque Date</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" id="finChequeDate" placeholder="Select Date">
                                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-6 d-none finChequeField">
                                            <label class="form-label">Cheque Clear Date</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" id="finChequeClearDate" placeholder="Select Date">
                                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Narration</label>
                                            <input type="text" class="form-control" id="finEntryNarration" placeholder="Enter Narration">
                                        </div>
                                    </div>
                                    <small class="text-danger d-none" id="financeDoneMsg">Finance entry is already done.</small>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="button" id="saveFinanceEntryBtn" class="btn btn-primary px-4">Save Finance</button>
                                    </div>
                                </div>
                            </div>

                            {{-- ===================== CASH ENTRY ===================== --}}
                            <div class="bk-entry d-none" id="cashDiv">
                                <div class="bk-sub">Cash Payment</div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label">Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="cashDate" placeholder="Select Date">
                                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold">Account Of</label>
                                        <div class="d-flex flex-wrap gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="cashBranchType" id="cashBT_main" value="Main Branch" checked>
                                                <label class="form-check-label" for="cashBT_main">{{ $usercompany->companyName }}</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="cashBranchType" id="cashBT_branch" value="Branch">
                                                <label class="form-check-label" for="cashBT_branch">{{ $branchData->branchName }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Cash Account</label>
                                        <select class="form-select" id="cashAccountId"><option value="">Select Cash Account</option></select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Paid Amount</label>
                                        <input type="number" class="form-control" id="cashPaidAmount" placeholder="Enter Paid Amount">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Narration</label>
                                        <input type="text" class="form-control" id="cashNarration" placeholder="Enter Narration">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" id="saveCashPaymentBtn" class="btn btn-primary px-4">Save</button>
                                </div>
                            </div>

                            {{-- ===================== BANK ENTRY ===================== --}}
                            <div class="bk-entry d-none" id="bankDiv">
                                <div class="bk-sub">Bank Payment</div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label">Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="bankDate" placeholder="Select Date">
                                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold">Account Of</label>
                                        <div class="d-flex flex-wrap gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="bankBranchType" id="bankBT_main" value="Main Branch" checked>
                                                <label class="form-check-label" for="bankBT_main">{{ $usercompany->companyName }}</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="bankBranchType" id="bankBT_branch" value="Branch">
                                                <label class="form-check-label" for="bankBT_branch">{{ $branchData->branchName }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Bank Account</label>
                                        <select class="form-select" id="bankAccountId"><option value="">Select Bank Account</option></select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Paid Amount</label>
                                        <input type="number" class="form-control" id="bankPaidAmount" placeholder="Enter Paid Amount">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Payment Proof</label>
                                        <input type="file" class="form-control" id="bankProof" accept="image/*,application/pdf">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Mode</label>
                                        <div class="d-flex flex-wrap gap-3">
                                            @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $m)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="bankEntryMode" id="bem{{ $m }}" value="{{ $m }}" {{ $m === 'NEFT' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="bem{{ $m }}">{{ $m }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-12 d-none bankChequeField">
                                        <label class="form-label">Cheque No.</label>
                                        <input type="text" class="form-control" id="bankChequeNo" placeholder="Enter Cheque No">
                                    </div>
                                    <div class="col-6 d-none bankChequeField">
                                        <label class="form-label">Cheque Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="bankChequeDate" placeholder="Select Date">
                                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-6 d-none bankChequeField">
                                        <label class="form-label">Cheque Clear Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" id="bankChequeClearDate" placeholder="Select Date">
                                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Narration</label>
                                        <input type="text" class="form-control" id="bankNarration" placeholder="Enter Narration">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" id="saveBankPaymentBtn" class="btn btn-primary px-4">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= EXCHANGE DETAILS ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-danger text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-repeat me-2"></i>Exchange Details</h5>
                            <a href="#" class="text-white edit-icon" title="Edit"><i class="fa-solid fa-pen-to-square fs-4"></i></a>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="row">
                                <div class="col-lg-12">
                                    <label class="form-label" for="changeVehicle">Change Current Vehicle?</label>
                                    <div><input class="form-check-input" type="checkbox" id="changeVehicle" name="changeVehicle" value="1"></div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                @foreach([
                                    ['existingCustomerModel','Existing Customer Model','Enter Customer Model'],
                                    ['existingCustomerVariant','Existing Customer Variant','Enter Customer Variant'],
                                    ['existingVehicleYear','Existing Vehicle Year','Enter Existing Vehicle Year'],
                                    ['customerExpectedPrice','Customer Expected Price for Existing Vehicle','Enter Expected Price'],
                                ] as [$id, $lbl, $ph])
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">{{ $lbl }}</label>
                                    <input class="form-control" name="{{ $id }}" id="{{ $id }}" placeholder="{{ $ph }}">
                                    <div id="add-{{ $id }}-error" class="invalid-feedback d-none"></div>
                                </div>
                                @endforeach

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Assign To Broker</label>
                                    <select class="form-select select2" name="brokerId" id="brokerId">
                                        <option value="">Select Broker</option>
                                        @foreach($brokerList as $broker)
                                        <option value="{{ $broker->id }}">{{ $broker->brokerName }}</option>
                                        @endforeach
                                    </select>
                                    <div id="add-brokerId-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">RTO No</label>
                                    <input class="form-control" name="rtoNo" id="rtoNo" placeholder="Enter RTO No">
                                    <div id="add-rtoNo-error" class="invalid-feedback d-none"></div>
                                </div>

                                @foreach($exchangeFiles as [$f, $lbl])
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">{{ $lbl }}</label>
                                    <input type="file" class="form-control" name="{{ $f }}" id="{{ $f }}" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="{{ $f }}Wrapper">
                                        <img id="view_{{ $f }}" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_{{ $f }}_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i><span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-{{ $f }}-error" class="invalid-feedback d-none"></div>
                                </div>
                                @endforeach

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label fw-bold">Market Price</label>
                                    <input type="text" class="form-control require-feild" name="marketPrice" id="marketPrice" placeholder="Enter Market Price">
                                    <div id="add-marketPrice-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label fw-bold">Difference Amount</label>
                                    <input type="text" class="form-control require-feild" name="differenceAmount" id="differenceAmount" placeholder="Difference Amount" readonly>
                                    <div id="add-differenceAmount-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label fw-bold">Assign Status</label>
                                    <select class="form-select select2" id="brokerStatus" name="brokerStatus">
                                        <option value="0">Pending</option>
                                        <option value="1">Reject</option>
                                        <option value="2">Approved</option>
                                    </select>
                                    <div id="add-brokerStatus-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= PAYMENT DETAILS ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-warning text-white rounded-top-4 py-2">
                            <h5 class="mb-0"><i class="fa-solid fa-wallet me-2"></i>Payment Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Vehicle Amount</label>
                                    <input type="text" class="form-control" name="totalAmount" id="totalAmount" readonly>
                                    <input type="hidden" class="form-control" name="actualAmount" id="actualAmount">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Exchange Discount</label>
                                    <input type="text" class="form-control" name="exchangeDiscount" id="exchangeDiscount" readonly>
                                </div>
                                <div class="col-md-6 mb-3 financePaymentDiv">
                                    <label class="form-label">Finance Amount</label>
                                    <input type="text" class="form-control" id="paymentFinanceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Received Payment</label>
                                    <input type="text" class="form-control" id="receivedPayment" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Invoice Amount</label>
                                    <input type="text" class="form-control" name="invoiceAmount" id="invoiceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pending Amount</label>
                                    <input type="text" class="form-control" name="pendingAmount" id="pendingAmount" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= ASSIGN CHASSIS ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-success text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Assign Chassis No</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach([['chassisNo','Chassis No'],['batteryNo','Battery No'],['keyNo','Key No'],['motorNo','Motor No'],['chargerNo','Charger No']] as [$id, $lbl])
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ $lbl }}</label>
                                    <input type="text" class="form-control" id="{{ $id }}" readonly>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= DELIVERY CHALLAN ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-info text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Delivery Challan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($deliveryItems as [$chk, $img, $title])
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox" class="form-check-input delivery-checkbox delivery-check" id="{{ $chk }}" name="{{ $chk }}" value="1">
                                        <div class="delivery-title">{{ $title }}</div>
                                        <div class="upload-box">
                                            <input type="file" name="{{ $img }}" class="form-control image-input" accept="image/*" disabled>
                                            <div class="preview-box d-none"><img></div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= ACCESSORIES ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-warning text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-screwdriver-wrench me-2"></i>Delivery With Accessories</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($challanOptions as $name => $label)
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">{{ $label }}</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $name }}_yes" value="Yes" checked>
                                            <label class="form-check-label" for="{{ $name }}_yes">Yes</label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $name }}_no" value="No">
                                            <label class="form-check-label" for="{{ $name }}_no">No</label>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= CHOICE NUMBER ================= --}}
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-danger text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-hashtag me-2"></i>Choice Number</h5>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Required Choice No</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="requiredChoiceNo" value="Yes">
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="requiredChoiceNo" value="No" checked>
                                            <label class="form-check-label">No</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-3 d-none" id="suggestNoDiv">
                                    <label class="form-label">Suggest No</label>
                                    <input type="text" class="form-control" name="suggestNo" id="suggestNo" placeholder="Enter Suggest No">
                                    <div id="add-suggestNo-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- END: All Cards -->

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title mb-0">Payment History</div>
            </div>

            <div class="card-body p-0 purchase-entry">
                <div class="table-responsive custom-table-container" style="height: 350px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="paymentDetailsTable">
                        <thead class="custom-thead">
                            <tr>
                                <th>#</th><th>Date</th><th>Voucher No.</th><th>Type</th><th>Bank Account</th>
                                <th>Opp. Account</th><th>Amount</th><th>Payment Type</th><th>Cheque No</th>
                                <th>Cheque Date</th><th>Cheque Clear Date</th><th>Narration</th>
                                <th>Payment Proof</th><th>Created Type</th><th>Created By</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="submit-section text-center mt-5">
                <button class="btn btn-lg btn-primary px-5" id="addBookingSubmit">Submit</button>
            </div>
        </form>
    </div>
</div>

@include('branch.partials.booking_payment_edit')

@endsection

@push('scripts')
<script>
$(function () {

    let financeAtBooking = false, financeEntered = false;
    let alreadyPaidTotal = 0, dpPaidTotal = 0, partyId = 0;
    let financeMode = '';              // 'auto' | 'manual' | ''
    const FINANCE_SCHEME_FIELDS = ['loanROI', 'processingCharge', 'stampDuty', 'doCharge', 'otherCharge', 'tenureInMonth'];
    const r2  = n => Math.round(n * 100) / 100;
    const inr = n => '₹ ' + (Number(n) || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });

    const CASH_LIST_URL = "{{ url('branch/create-account/cash-account-list') }}/";
    const BANK_LIST_URL = "{{ url('branch/create-account/bank-account-list') }}/";

    const _d = new Date();
    const today = String(_d.getDate()).padStart(2, '0') + '-' + String(_d.getMonth() + 1).padStart(2, '0') + '-' + _d.getFullYear();
    $('#finEntryDate, #cashDate, #bankDate').val(today);

    let existingPanNo = false, existingAadharNo = false, existingPanImage = false, existingAadharImage = false;

    // ---------- Branch type ke hisaab se account list ----------
    function loadAccounts(kind, branchType, $sel, placeholder) {
        $.getJSON((kind === 'BANK' ? BANK_LIST_URL : CASH_LIST_URL) + encodeURIComponent(branchType))
            .done(list => {
                $sel.html('<option value="">' + placeholder + '</option>');
                (list || []).forEach(c => $sel.append(`<option value="${c.id}">${c.accountName}</option>`));
            })
            .fail(() => toastr.error('Failed to load account'));
    }

    function showEntryForm(mode) {
        $('#cashDiv').toggleClass('d-none', mode !== 'CASH');
        $('#bankDiv').toggleClass('d-none', mode !== 'BANK');
        if (mode === 'CASH') {
            $('input[name="cashBranchType"][value="Main Branch"]').prop('checked', true);
            loadAccounts('CASH', 'Main Branch', $('#cashAccountId'), 'Select Cash Account');
        }
        if (mode === 'BANK') {
            $('input[name="bankBranchType"][value="Main Branch"]').prop('checked', true);
            loadAccounts('BANK', 'Main Branch', $('#bankAccountId'), 'Select Bank Account');
        }
    }

    $('input[name="cashBranchType"]').on('change', function () { loadAccounts('CASH', $(this).val(), $('#cashAccountId'), 'Select Cash Account'); });
    $('input[name="bankBranchType"]').on('change', function () { loadAccounts('BANK', $(this).val(), $('#bankAccountId'), 'Select Bank Account'); });
    $('input[name="finBranchType"]').on('change',  function () { loadAccounts('BANK', $(this).val(), $('#finBankAccountId'), 'Select Account'); });

    // Booking me finance add hua ho ya finance entry ho chuki ho -> view only
    function isFinanceLocked() { return financeAtBooking || financeEntered; }

    function applySchemeMode(mode) {
        financeMode = mode;
        const manual = (mode === 'manual') && !isFinanceLocked();
        FINANCE_SCHEME_FIELDS.forEach(id => $('#' + id).prop('readonly', !manual));
        $('#emiAmount').prop('readonly', !manual);
    }

    function applyFinanceLock() {
        const locked = isFinanceLocked();
        $('#financeLedgerId, #financeschemeId, #paymentType').prop('disabled', locked);
        $('#financeAmount, #marginMoney').prop('readonly', locked);
        applySchemeMode(financeMode);
        $('#financeLockNote').toggleClass('d-none', !financeAtBooking);
        $('#saveFinanceEntryBtn').prop('disabled', financeEntered);
        $('#financeDoneMsg').toggleClass('d-none', !financeEntered);
    }

    function recalcEmi() {
        if (financeMode === 'manual') return;
        const fa     = parseFloat($('#financeAmount').val()) || 0;
        const tenure = parseFloat($('#tenureInMonth').val()) || 0;
        $('#emiAmount').val(fa > 0 && tenure > 0 ? Math.ceil(fa / tenure) : '');
    }

    function calculateFinanceValues(type = '') {
        const total = parseFloat($('#totalAmountFinance').val()) || 0;

        if (type === 'margin') {
            let margin = parseFloat($('#marginMoney').val()) || 0;
            if (margin > total) { margin = total; $('#marginMoney').val(margin); }
            $('#financeAmount').val(r2(total - margin));
        } else if (type === 'finance') {
            let fa = parseFloat($('#financeAmount').val()) || 0;
            if (fa > total) { fa = total; $('#financeAmount').val(fa); }
            $('#marginMoney').val(r2(total - fa));
        } else {
            $('#financeAmount').val(total);
            $('#marginMoney').val(0);
        }
        recalcEmi();
    }

    function calculateFinanceInvoiceAmount() {
        const total = parseFloat($('#totalAmountFinance').val()) || 0;
        const sum = ['processingCharge', 'stampDuty', 'doCharge', 'otherCharge']
            .reduce((s, id) => s + (parseFloat($('#' + id).val()) || 0), 0);
        $('#financeInvoiceText').text(inr(total + sum));
    }

    // Saved finance data ko form me bharo (handlers trigger kiye bina)
    function loadFinanceSchemeAndSet(financeLedgerId, financeschemeId, data) {
        if (!financeLedgerId) {
            $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2');
            return;
        }

        $('#financeschemeId').html('<option value="">Loading…</option>').trigger('change.select2');

        $.getJSON("{{ route('branch.finance-scheme.list') }}?financeLedgerId=" + financeLedgerId)
            .done(function (res) {
                let html = '<option value="">Select Finance Scheme</option>';
                res.forEach(f => { html += `<option value="${f.id}">${f.schemeName}</option>`; });
                $('#financeschemeId').html(html).val(financeschemeId).trigger('change.select2');

                $('#loanROI').val(data.loanROI);
                $('#financeAmount').val(data.financeAmount);
                $('#emiAmount').val(data.emiAmount);
                $('#tenureInMonth').val(data.tenureInMonth);
                $('#processingCharge').val(data.processingCharge);
                $('#stampDuty').val(data.stampDuty);
                $('#doCharge').val(data.doCharge);
                $('#otherCharge').val(data.otherCharge);
                $('#marginMoney').val(data.marginMoney);

                calculateFinanceInvoiceAmount();
                updateDownPaymentUi();
                syncPaymentDetails();

                if (financeschemeId) {
                    $.get("{{ url('branch/get-finance-scheme') }}/" + financeschemeId, function (r) {
                        applySchemeMode((r.data || {}).valueType === 'manual' ? 'manual' : 'auto');
                    });
                }
            })
            .fail(function () {
                $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2');
            });
    }

    $('#financeschemeId').on('change', function () {
        if (isFinanceLocked()) return;   // view only

        const id = $(this).val();
        if (!id) {
            applySchemeMode('');
            FINANCE_SCHEME_FIELDS.forEach(f => $('#' + f).val(''));
            $('#emiAmount').val('');
            calculateFinanceInvoiceAmount();
            updateDownPaymentUi();
            syncPaymentDetails();
            return;
        }

        $.get("{{ url('branch/get-finance-scheme') }}/" + id, function (res) {
            const d    = res.data || {};
            const mode = (d.valueType === 'manual') ? 'manual' : 'auto';
            applySchemeMode(mode);

            if (mode === 'auto') {
                $('#loanROI').val(d.loanROI);
                $('#processingCharge').val(d.processingCharge);
                $('#stampDuty').val(d.stampDuty);
                $('#doCharge').val(d.doCharge);
                $('#otherCharge').val(d.otherCharge);
                $('#tenureInMonth').val(d.emiMonth);
            } else {
                FINANCE_SCHEME_FIELDS.forEach(f => $('#' + f).val(''));
                $('#emiAmount').val('');
            }

            calculateFinanceValues('');       // finance = total, margin = 0
            calculateFinanceInvoiceAmount();
            updateDownPaymentUi();
            syncPaymentDetails();
        });
    });

    $('#processingCharge, #stampDuty, #doCharge, #otherCharge').on('input', calculateFinanceInvoiceAmount);
    $('#tenureInMonth').on('input', recalcEmi);
    $('#marginMoney').on('input',  function () { calculateFinanceValues('margin');  updateDownPaymentUi(); syncPaymentDetails(); });
    $('#financeAmount').on('input', function () { calculateFinanceValues('finance'); updateDownPaymentUi(); syncPaymentDetails(); });

    // ---------- Down payment stats ----------
    function refreshDownPayment() {
        const margin   = parseFloat($('#marginMoney').val()) || 0;
        const pending  = Math.max(r2(margin - dpPaidTotal), 0);
        const received = r2(Math.min(dpPaidTotal, margin));
        $('#dpReceivedText').text(inr(received));
        $('#dpPendingText').text(inr(pending));
    }

    function updateDownPaymentUi() {
        refreshDownPayment();
        $('#quotationAmountText').text(inr($('#totalAmountFinance').val()));
        $('#finEntryAmount').val($('#financeAmount').val());
        applyFinanceLock();
    }

    // ---------- Entry type ----------
    $('input[name="financeEntryType"]').on('change', function () {
        const t = $('input[name="financeEntryType"]:checked').val();
        $('#financeEntryDiv').toggleClass('d-none', t !== 'FINANCE');
        $('#downModeWrap').toggleClass('d-none', t !== 'DOWN');
        if (t !== 'DOWN') {
            $('input[name="downPaymentMode"]').prop('checked', false);
            $('#cashDiv, #bankDiv').addClass('d-none');
        }
        if (t === 'FINANCE') {
            $('input[name="finBranchType"][value="Main Branch"]').prop('checked', true);
            loadAccounts('BANK', 'Main Branch', $('#finBankAccountId'), 'Select Account');
            updateDownPaymentUi();
        }
    });

    $('input[name="downPaymentMode"]').on('change', function () {
        showEntryForm($('input[name="downPaymentMode"]:checked').val());
    });
    $('input[name="plainEntryMode"]').on('change', function () {
        showEntryForm($('input[name="plainEntryMode"]:checked').val());
    });

    // Cheque toggles
    $('input[name="finEntryMode"]').on('change', function () {
        $('.finChequeField').toggleClass('d-none', $('input[name="finEntryMode"]:checked').val() !== 'CHEQUE');
    });
    $('input[name="bankEntryMode"]').on('change', function () {
        $('.bankChequeField').toggleClass('d-none', $('input[name="bankEntryMode"]:checked').val() !== 'CHEQUE');
    });

    function serverError(xhr, fallback) {
        const j = xhr.responseJSON || {};
        return (j.errors && Object.values(j.errors)[0][0]) || j.error || j.message || fallback;
    }

    // ---------- Save finance entry ----------
    $('#saveFinanceEntryBtn').on('click', function () {
        if (financeEntered)                   return toastr.error('Finance entry is already done.');
        if (!$('#leadId').val())              return toastr.error('Please select Booking No first.');
        if (!$('#financeLedgerId').val())     return toastr.error('Please select Finance Done By.');
        if (!$('#finEntryDate').val())        return toastr.error('Please select date.');
        if (!$('#finBankAccountId').val())    return toastr.error('Please select bank account.');
        const amt = parseFloat($('#financeAmount').val()) || 0;
        if (amt <= 0)                         return toastr.error('Finance amount must be greater than 0.');

        const mode = $('input[name="finEntryMode"]:checked').val();
        if (mode === 'CHEQUE') {
            if (!$('#finChequeNo').val())        return toastr.error('Please enter Cheque No.');
            if (!$('#finChequeDate').val())      return toastr.error('Please enter Cheque Date.');
            if (!$('#finChequeClearDate').val()) return toastr.error('Please enter Cheque Clear Date.');
        }

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('leadId', $('#leadId').val());
        fd.append('financeLedgerId', $('#financeLedgerId').val());
        fd.append('financeAccountId', $('#finBankAccountId').val());
        fd.append('financeAmount', amt);
        fd.append('date', $('#finEntryDate').val());
        fd.append('branchType', $('input[name="finBranchType"]:checked').val());
        fd.append('mode', mode);
        fd.append('narration', $('#finEntryNarration').val());
        if (mode === 'CHEQUE') {
            fd.append('chequeNo', $('#finChequeNo').val());
            fd.append('chequeDate', $('#finChequeDate').val());
            fd.append('chequeClearDate', $('#finChequeClearDate').val());
        }
        const proof = $('#finProof')[0].files[0];
        if (proof) fd.append('paymentProof', proof);

        const $btn = $(this).prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('branch.booking.save-finance-payment') }}",
            method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                toastr.success(res.success || 'Finance entry saved.');
                $('#finEntryNarration, #finChequeNo, #finChequeDate, #finChequeClearDate').val('');
                $('#finProof').val('');
                initPaymentTable($('#leadId').val(), true);
            },
            error: function (xhr) {
                toastr.error(serverError(xhr, 'Finance save failed.'));
                $btn.prop('disabled', false);
            },
            complete: function () { $btn.text('Save Finance'); }
        });
    });

    // ---------- Save cash entry (delivery stage -> DCR) ----------
    $('#saveCashPaymentBtn').on('click', function () {
        if (!$('#leadId').val())        return toastr.error('Please select Booking No first.');
        if (!$('#cashDate').val())      return toastr.error('Please select Date.');
        if (!partyId)                   return toastr.error('Party not found for this booking.');
        if (!$('#cashAccountId').val()) return toastr.error('Please select Cash Account.');
        if (!(parseFloat($('#cashPaidAmount').val()) > 0)) return toastr.error('Please enter valid Paid Amount.');

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('source', 'delivery');                 // DCR module
        fd.append('leadId', $('#leadId').val());
        fd.append('useraccountId', partyId);
        fd.append('paymentType', 'CASH');
        fd.append('cashBranchType', $('input[name="cashBranchType"]:checked').val());
        fd.append('cashDate', $('#cashDate').val());
        fd.append('cashAccountId', $('#cashAccountId').val());
        fd.append('cashPaidAmount', $('#cashPaidAmount').val());
        fd.append('cashNarration', $('#cashNarration').val());

        $('#saveCashPaymentBtn').prop('disabled', true).text('Saving...');
        $.ajax({
            url: "{{ route('branch.booking.save-payment') }}", method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                if (res?.success) toastr.success(res.success);
                $('#cashAccountId').val('');
                $('#cashPaidAmount, #cashNarration').val('');
                initPaymentTable($('#leadId').val(), true);
            },
            error: xhr => toastr.error(serverError(xhr, 'Payment save failed. Please try again.')),
            complete: () => $('#saveCashPaymentBtn').prop('disabled', false).text('Save')
        });
    });

    // ---------- Save bank entry (delivery stage -> DBR) ----------
    $('#saveBankPaymentBtn').on('click', function () {
        if (!$('#leadId').val())        return toastr.error('Please select Booking No first.');
        if (!$('#bankDate').val())      return toastr.error('Please select Date.');
        if (!partyId)                   return toastr.error('Party not found for this booking.');
        if (!$('#bankAccountId').val()) return toastr.error('Please select Bank Account.');
        if (!(parseFloat($('#bankPaidAmount').val()) > 0)) return toastr.error('Please enter valid Paid Amount.');

        const mode = $('input[name="bankEntryMode"]:checked').val();
        if (mode === 'CHEQUE') {
            if (!$('#bankChequeNo').val())        return toastr.error('Please enter Cheque No.');
            if (!$('#bankChequeDate').val())      return toastr.error('Please enter Cheque Date.');
            if (!$('#bankChequeClearDate').val()) return toastr.error('Please enter Cheque Clear Date.');
        }

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('source', 'delivery');                 // DBR module
        fd.append('leadId', $('#leadId').val());
        fd.append('useraccountId', partyId);
        fd.append('paymentType', 'BANK');
        fd.append('branchType', $('input[name="bankBranchType"]:checked').val());
        fd.append('bankDate', $('#bankDate').val());
        fd.append('bankAccountId', $('#bankAccountId').val());
        fd.append('bankPaidAmount', $('#bankPaidAmount').val());
        fd.append('bankNarration', $('#bankNarration').val());
        fd.append('mode', mode);
        fd.append('chequeNo', $('#bankChequeNo').val());
        fd.append('chequeDate', $('#bankChequeDate').val());
        fd.append('chequeClearDate', $('#bankChequeClearDate').val());
        const proof = $('#bankProof')[0].files[0];
        if (proof) fd.append('paymentProof', proof);

        $('#saveBankPaymentBtn').prop('disabled', true).text('Saving...');
        $.ajax({
            url: "{{ route('branch.booking.save-payment') }}", method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                if (res?.success) toastr.success(res.success);
                $('#bankAccountId').val('');
                $('#bankPaidAmount, #bankNarration, #bankProof, #bankChequeNo, #bankChequeDate, #bankChequeClearDate').val('');
                $('input[name="bankEntryMode"][value="NEFT"]').prop('checked', true).trigger('change');
                initPaymentTable($('#leadId').val(), true);
            },
            error: xhr => toastr.error(serverError(xhr, 'Payment save failed. Please try again.')),
            complete: () => $('#saveBankPaymentBtn').prop('disabled', false).text('Save')
        });
    });

    // =====================================================
    //  BOOKING SELECT
    // =====================================================
    function formatBooking(option) {
        if (!option.id) return option.text;
        const text = option.text;
        const bookingNo = text.split('(')[0].trim();
        const remaining = text.substring(bookingNo.length);
        return $('<span><strong>' + bookingNo + '</strong> ' + remaining + '</span>');
    }
    $('#leadId').select2({ templateResult: formatBooking, templateSelection: formatBooking });

    $('input[name="requiredChoiceNo"]').on('change', function () {
        $('#suggestNoDiv').toggleClass('d-none', $(this).val() !== 'Yes');
    });

    $('#leadId').on('change', function () {
        const leadId = $(this).val();
        if (!leadId) return;

        $.ajax({
            url: "/branch/get-booking-data/" + leadId,
            type: "GET",
            success: function (res) {

                alreadyPaidTotal = 0;
                const rawDate = res.data.bookingDate; // 2026-04-28

                existingPanNo       = !!res.data.panNo;
                existingAadharNo    = !!res.data.aadharCardNo;
                existingPanImage    = !!res.data.panImage;
                existingAadharImage = !!res.data.aadharImage;

                if (rawDate) {
                    const parts = rawDate.split('-');
                    $('#bookingDate').val(`${parts[2]}-${parts[1]}-${parts[0]}`);
                }

                const actualAmount = parseFloat(res.data.totalAmount);

                $('#bookingNo').val(res.data.bookingNo);
                $('#modelName').val(res.data.modelName);
                $('#variantName').val(res.data.variantName);
                $('#colourName').val(res.data.colourName);
                $('#accountName').val(res.data.accountName);
                $('#mobileNo').val(res.data.mobileNo);
                $('#cityName').val(res.data.cityName);
                $('#aadharCardNo').val(res.data.aadharCardNo);
                $('#panNo').val(res.data.panNo);

                setExistingFilePreview(res.data.panImage, 'view_panImage', 'download_panImage', 'panImageWrapper');
                setExistingFilePreview(res.data.aadharImage, 'view_aadharImage', 'download_aadharImage', 'aadharImageWrapper');

                $('#totalAmount').val(res.data.totalAmount);
                $('#schemeId').val(res.data.schemeId);
                $('#actualAmount').val(actualAmount);
                $('#totalAmountFinance').val(res.data.totalAmount);

                $('#exShowroomPriceAmount').val(res.data.exShowroomPriceAmount);
                $('#insurance').val(res.data.insurance);
                $('#roadSideAssistanceAmount').val(res.data.roadSideAssistanceAmount);
                $('#RTORegistrationChargeAmount').val(res.data.RTORegistrationChargeAmount);
                $('#exWarranty3_2Amount').val(res.data.exWarranty3_2Amount);
                $('#hypothecationCharge').val(res.data.hypothecationCharge);
                $('#hsrpCharge').val(res.data.hsrpCharge);

                $('#chassisNo').val(res.data.chassisNo);
                $('#batteryNo').val(res.data.batteryNo);
                $('#keyNo').val(res.data.keyNo);
                $('#motorNo').val(res.data.motorNo);
                $('#chargerNo').val(res.data.chargerNo);

                $('#invoiceAmount').val(res.data.invoiceAmount);
                $('#exchangeDiscount').val(res.data.marketPrice);
                $('#paymentFinanceAmount').val(res.data.financeAmount);

                $('#existingCustomerModel').val(res.data.existingCustomerModel);
                $('#existingCustomerVariant').val(res.data.existingCustomerVariant);
                $('#existingVehicleYear').val(res.data.existingVehicleYear);
                $('#customerExpectedPrice').val(res.data.customerExpectedPrice);

                partyId          = Number(res.data.useraccountId) || 0;
                financeAtBooking = Number(res.data.financeAtBooking) === 1;
                applyFinanceLock();

                $('#paymentType').val(res.data.paymentType).trigger('change');

                if (res.data.paymentType === 'FINANCE') {
                    // change.select2 = handlers nahi chalenge, saved values overwrite nahi hongi
                    $('#financeLedgerId').val(res.data.financeLedgerId).trigger('change.select2');
                    loadFinanceExecutive(res.data.financeLedgerId);
                    loadFinanceSchemeAndSet(res.data.financeLedgerId, res.data.financeschemeId, res.data);
                }

                $('#changeVehicle').prop('checked', res.data.changeVehicle == 1).trigger('change');

                $('#receivedPayment').val(res.receivedPayment);

                syncPaymentDetails();
                initPaymentTable(leadId);
            }
        });
    });

    // ===============================
    // PAYMENT HISTORY
    // ===============================
    function initPaymentTable(leadId, updateReceived = false) {
        if (!leadId) return;

        const tbody = $('#paymentDetailsTable tbody');
        tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

        $.ajax({
            url: "{{ route('branch.booking.payment-history') }}",
            type: "GET",
            data: { leadId: leadId },
            success: function (res) {
                tbody.empty();
                alreadyPaidTotal = 0; dpPaidTotal = 0; financeEntered = false;

                if (!res.data || res.data.length === 0) {
                    tbody.html(`<tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>`);
                    updateDownPaymentUi();
                    return;
                }

                $.each(res.data, function (index, row) {
                    const isFin = row.paymentCollectedByModules === 'FIN';
                    const rowAmount = parseFloat(row.amount) || 0;
                    alreadyPaidTotal += rowAmount;
                    if (isFin) financeEntered = true; else dpPaidTotal += rowAmount;

                    const proofHtml = row.paymentProof
                        ? `<a href="/${row.paymentProof}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ti ti-eye"></i> View</a>` : '-';
                    const amount = row.amount ? parseFloat(row.amount).toLocaleString('en-IN') : '0';
                    const url = "{{ route('branch.voucher.preview', ':id') }}".replace(':id', row.encrypted_id);
                    const finBadge = isFin ? ' <span class="badge bg-primary">FIN</span>' : '';

                    tbody.append(`<tr>
                        <td>${index + 1}</td>
                        <td>${row.date ?? '-'}</td>
                        <td>${row.unicode ?? '-'}${finBadge}</td>
                        <td>${row.voucherType ?? '-'}</td>
                        <td>${row.byAccountName ?? '-'}</td>
                        <td>${row.partyName ?? '-'}</td>
                        <td>${amount}</td>
                        <td>${row.paymentType ?? '-'}</td>
                        <td>${row.chequeNo ?? '-'}</td>
                        <td>${row.chequeDate ?? '-'}</td>
                        <td>${row.chequeClearDate ?? '-'}</td>
                        <td><div class="wrap-250">${row.narration ?? '-'}</div></td>
                        <td>${proofHtml}</td>
                        <td>${row.createdType ?? '-'}</td>
                        <td>${row.companyName ?? '-'}</td>
                        <td><div class="edit-delete-action">${window.payActionButtons(row)}
                            <a class="p-2 print-btn" href="${url}" target="_blank"><i class="fa-solid fa-print fs-20"></i></a>
                        </div></td>
                    </tr>`);
                });

                if (updateReceived) {            // entry save hone ke baad Payment Details card bhi update ho
                    $('#receivedPayment').val(alreadyPaidTotal.toFixed(2));
                    syncPaymentDetails();
                }
                updateDownPaymentUi();
            },
            error: function () {
                tbody.html('<tr><td colspan="16" class="text-center text-danger">Failed to load payment history.</td></tr>');
            }
        });
    }

    $(document).on('payment:changed', function () {
        initPaymentTable($('#leadId').val(), true);   // true = Received Payment card bhi update ho
    });

    // ================================================================
    // Show EXISTING (already uploaded) image/pdf from server path
    // ================================================================
    function setExistingFilePreview(path, previewId, downloadId, wrapperId) {
        const $wrapper  = $('#' + wrapperId);
        const $img      = $('#' + previewId);
        const $pdfBox   = $('#' + previewId + '_pdf');
        const $download = $('#' + downloadId);

        if (!path) {
            $wrapper.addClass('d-none');
            $img.attr('src', '').addClass('d-none');
            $pdfBox.attr('href', '#').addClass('d-none');
            $download.attr('href', '').addClass('d-none');
            return;
        }

        const fullUrl = "/" + path;
        if (/\.pdf$/i.test(path)) {
            $img.attr('src', '').addClass('d-none');
            $pdfBox.attr('href', fullUrl).removeClass('d-none');
        } else {
            $img.attr('src', fullUrl).removeClass('d-none');
            $pdfBox.attr('href', '#').addClass('d-none');
        }
        $download.attr('href', fullUrl).removeClass('d-none');
        $wrapper.removeClass('d-none');
    }

    function toggleExchangeDiv() {
        if ($('#changeVehicle').is(':checked')) {
            $('.exchangeDiv').removeClass('d-none');
        } else {
            $('.exchangeDiv').addClass('d-none');

            $('#existingCustomerModel, #existingCustomerVariant, #existingVehicleYear, #customerExpectedPrice, #marketPrice, #differenceAmount').val('');
            $('#brokerId').val('').trigger('change');

            const files = ['rcBookImage', 'leftImage', 'rightImage', 'topImage', 'bottomImage', 'meterImage'];
            files.forEach(f => {
                $('#' + f).val('');
                $('#' + f + 'Wrapper').addClass('d-none');
                $('#view_' + f).attr('src', '').addClass('d-none');
                $('#view_' + f + '_pdf').attr('href', '#').addClass('d-none');
            });
        }
        syncPaymentDetails();
    }
    $('#changeVehicle').on('change', toggleExchangeDiv);

    $('#paymentType').on('change', function () {
        const type = $(this).val();

        $('#financeDiv').toggleClass('d-none', type !== 'FINANCE');
        $('#plainEntryWrap').toggleClass('d-none', !(type === 'CASH' || type === 'BANK'));

        if (type === 'CASH' || type === 'BANK') {
            $('input[name="plainEntryMode"][value="' + type + '"]').prop('checked', true).trigger('change');
        } else {
            $('input[name="plainEntryMode"]').prop('checked', false);
        }

        if (type !== 'FINANCE') {
            $('input[name="financeEntryType"]').prop('checked', false).trigger('change');
            if (type !== 'CASH' && type !== 'BANK') $('#cashDiv, #bankDiv').addClass('d-none');

            // finance fields clear
            $('#financeLedgerId').val('').trigger('change');
            $('#financeschemeId').val('').trigger('change');
            $('#financeId').val('').trigger('change');
            ['loanROI','marginMoney','financeAmount','emiAmount','tenureInMonth','processingCharge','stampDuty','doCharge','otherCharge']
                .forEach(id => $('#' + id).val(''));
        }

        updateDownPaymentUi();
        syncPaymentDetails();
    });

    function calculateDifferenceAmount() {
        const marketPrice      = parseFloat($('#marketPrice').val()) || 0;
        const customerExpected = parseFloat($('#customerExpectedPrice').val()) || 0;
        $('#differenceAmount').val(marketPrice > 0 ? (customerExpected - marketPrice) : '');
    }

    $('#marketPrice, #customerExpectedPrice').on('input', function () {
        calculateDifferenceAmount();
        syncPaymentDetails();
    });

    function loadFinanceExecutive(financeLedgerId) {
        if (!financeLedgerId || financeLedgerId == 0) {
            $('#financeId').html('<option value="">Select Sales Executive</option>').trigger('change.select2');
            return;
        }
        $('#financeId').html('<option value="">Loading…</option>').trigger('change.select2');

        $.getJSON("{{ route('branch.create-finance.list') }}?financeLedgerId=" + financeLedgerId)
            .done(function (res) {
                let html = '<option value="">Select Sales Executive</option>';
                res.forEach(f => { html += `<option value="${f.id}">${f.salesExecutiveName}</option>`; });
                $('#financeId').html(html).trigger('change.select2');
            })
            .fail(() => $('#financeId').html('<option value="">Select Sales Executive</option>').trigger('change.select2'));
    }

    function loadFinanceScheme(financeLedgerId) {
        if (!financeLedgerId || financeLedgerId == 0) {
            $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2');
            return;
        }
        $('#financeschemeId').html('<option value="">Loading…</option>').trigger('change.select2');

        $.getJSON("{{ route('branch.finance-scheme.list') }}?financeLedgerId=" + financeLedgerId)
            .done(function (res) {
                let html = '<option value="">Select Finance Scheme</option>';
                res.forEach(f => { html += `<option value="${f.id}">${f.schemeName}</option>`; });
                $('#financeschemeId').html(html).trigger('change.select2');
            })
            .fail(() => $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2'));
    }

    $('#financeLedgerId').on('change', function () {
        const id = $(this).val();
        loadFinanceExecutive(id);
        loadFinanceScheme(id);
    });

    // ===============================
    // Invoice & Pending amount
    // ===============================
    function parseAmount(value) {
        value = value ? value.toString().replace(/,/g, '') : '0';
        return parseFloat(value) || 0;
    }
    function formatAmount(value) { return parseFloat(value).toFixed(2); }

    function syncPaymentDetails() {
        let marketPrice   = parseAmount($('#marketPrice').val());
        let financeAmount = parseAmount($('#financeAmount').val());

        if (!$('#changeVehicle').is(':checked')) marketPrice = 0;           // exchange band -> discount 0
        if ($('#paymentType').val() !== 'FINANCE') financeAmount = 0;       // finance nahi -> finance amount 0

        $('#exchangeDiscount').val(formatAmount(marketPrice));
        $('#paymentFinanceAmount').val(formatAmount(financeAmount));

        calculateAmounts();
    }

    function calculateAmounts() {
        const quotationAmount  = parseAmount($('#actualAmount').val());
        const exchangeDiscount = parseAmount($('#exchangeDiscount').val());
        const financeAmount    = parseAmount($('#paymentFinanceAmount').val());
        const receivedPayment  = parseAmount($('#receivedPayment').val());

        const totalAmount   = quotationAmount;
        const invoiceAmount = Math.max(quotationAmount, 0);
        const pendingAmount = Math.max(invoiceAmount - exchangeDiscount - receivedPayment + financeAmount, 0);

        $('#totalAmount').val(formatAmount(totalAmount));
        $('#invoiceAmount').val(formatAmount(invoiceAmount));
        $('#pendingAmount').val(formatAmount(pendingAmount));
    }

    // ================================================================
    // Custom validator: image OR pdf allowed
    // ================================================================
    $.validator.addMethod("fileTypeOnly", function (value, element) {
        if (!element.files || element.files.length === 0) return true;
        const file = element.files[0];
        return /^image\//.test(file.type) || file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
    }, "Only image or PDF files are allowed");

    // ---------- Form validation + submit ----------
    const REQ_FILE = (msg) => ({ required: msg, fileTypeOnly: "Only image or PDF allowed" });

    $('#addBookingForm').validate({
        rules: {
            leadId: { required: true },
            paymentType: { required: true },
            nomineeName: { required: true },
            nomineeDateOfBirth: { required: true },
            relationNominee: { required: true },
            financeLedgerId: { required: true },
            financeId: { required: true },
            brokerId: { required: true },
            existingCustomerModel: { required: true },
            existingCustomerVariant: { required: true },
            existingVehicleYear: { required: true },
            rtoNo: { required: true },
            rcBookImage: { required: true, fileTypeOnly: true },
            leftImage: { required: true, fileTypeOnly: true },
            rightImage: { required: true, fileTypeOnly: true },
            topImage: { required: true, fileTypeOnly: true },
            bottomImage: { required: true, fileTypeOnly: true },
            meterImage: { required: true, fileTypeOnly: true },
            financeschemeId: { required: true },
            doLetter: { required: true, fileTypeOnly: true },
            customerExpectedPrice: { required: true, number: true },
            loanROI: { required: true, number: true },
            marginMoney: { required: true, number: true },
            financeAmount: { required: true, number: true },
            emiAmount: { required: true, number: true },
            tenureInMonth: { required: true, number: true },
            processingCharge: { required: true, number: true },
            stampDuty: { required: true, number: true },
            doCharge: { required: true, number: true },
            otherCharge: { required: true, number: true },
            marketPrice: { required: true, number: true },
            differenceAmount: { required: true, number: true },
            brokerStatus: { required: true },
            suggestNo: { required: true },
            panNo: { required: function () { return !existingPanNo && !$('#panNo').val(); } },
            aadharCardNo: { required: function () { return !existingAadharNo && !$('#aadharCardNo').val(); } },
            panImage: { required: function (el) { return !existingPanImage && el.files.length === 0; }, fileTypeOnly: true },
            aadharImage: { required: function (el) { return !existingAadharImage && el.files.length === 0; }, fileTypeOnly: true },
        },
        messages: {
            leadId: { required: "Please select booking no" },
            paymentType: { required: "Please select payment type" },
            nomineeName: { required: "Please enter nominee name" },
            nomineeDateOfBirth: { required: "Please select nominee date of birth" },
            relationNominee: { required: "Please select relation nominee" },
            financeLedgerId: { required: "Please select finance" },
            financeId: { required: "Please select assign to" },
            brokerId: { required: "Please select assign to broker" },
            existingCustomerModel: { required: "Please enter existing customer model" },
            existingCustomerVariant: { required: "Please enter existing customer variant" },
            existingVehicleYear: { required: "Please enter existing vehicle year" },
            rtoNo: { required: "Please enter rto no" },
            rcBookImage: REQ_FILE("Please select rc book image or pdf"),
            leftImage: REQ_FILE("Please select left side image or pdf"),
            rightImage: REQ_FILE("Please select right side image or pdf"),
            topImage: REQ_FILE("Please select top side image or pdf"),
            bottomImage: REQ_FILE("Please select bottom side image or pdf"),
            meterImage: REQ_FILE("Please select meter image or pdf"),
            financeschemeId: { required: "Please select finance scheme" },
            doLetter: REQ_FILE("Please select do letter"),
            customerExpectedPrice: { required: "Please enter customer expected price", number: "Please enter only number" },
            loanROI: { required: "Please enter loan ROI", number: "Please enter only number" },
            marginMoney: { required: "Please enter margin money", number: "Please enter only number" },
            financeAmount: { required: "Please enter finance amount", number: "Please enter only number" },
            emiAmount: { required: "Please enter emi amount", number: "Please enter only number" },
            tenureInMonth: { required: "Please enter tenure month", number: "Please enter only number" },
            processingCharge: { required: "Please enter processing charge", number: "Please enter only number" },
            stampDuty: { required: "Please enter stamp duty", number: "Please enter only number" },
            doCharge: { required: "Please enter do charge", number: "Please enter only number" },
            otherCharge: { required: "Please enter other charge", number: "Please enter only number" },
            marketPrice: { required: "Please enter market price", number: "Please enter only number" },
            differenceAmount: { required: "Please enter difference amount", number: "Please enter only number" },
            brokerStatus: { required: "Please select broker status" },
            suggestNo: { required: "Please enter suggest no" },
            panNo: { required: "Please enter PAN card number" },
            aadharCardNo: { required: "Please enter Aadhar card number" },
            panImage: REQ_FILE("Please upload PAN card image or pdf"),
            aadharImage: REQ_FILE("Please upload Aadhar card image or pdf"),
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) target.removeClass('d-none').html(error.text()); else error.insertAfter(element);
        },
        highlight: el => $(el).addClass('is-invalid').removeClass('is-valid'),
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            // disabled fields FormData me nahi jate -> pehle enable karo, phir wapas lock
            $('#paymentType, #financeLedgerId, #financeschemeId').prop('disabled', false);
            const fd = new FormData(form);
            applyFinanceLock();

            $.ajax({
                url: "{{ route('branch.chassis-allocation.store') }}",
                method: 'POST', data: fd, contentType: false, processData: false,
                beforeSend: () => $('#addBookingSubmit').prop('disabled', true),
                success: function (res) {
                    $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");
                    toastr.success(res?.success || "Data saved successfully.");
                    setTimeout(() => { window.location.href = "{{ route('branch.chassis-allocation') }}"; }, 700);
                },
                error: function (xhr) {
                    const j = xhr.responseJSON || {};
                    if (xhr.status === 422 && j.message && !j.errors) return toastr.error(j.message);
                    if (xhr.status === 422 && j.error)   return toastr.error(j.error);
                    if (xhr.status === 422 && j.errors) {
                        Object.keys(j.errors).forEach(function (k) {
                            const el = $(`[name="${k}"]`);
                            if (!el.length) return;
                            el.addClass('is-invalid');
                            const target = $(`#add-${(el.attr('id') || k)}-error`);
                            if (target.length) target.removeClass('d-none').text(j.errors[k][0]);
                            else $('<span class="text-danger small">' + j.errors[k][0] + '</span>').insertAfter(el);
                        });
                        return;
                    }
                    toastr.error('Error saving vehicle booking');
                },
                complete: () => $("#addBookingSubmit").prop("disabled", false)
            });
        }
    });

    // ================================================================
    // Preview handler — image AND pdf
    // ================================================================
    function handleImageField(inputId, previewId, downloadId, wrapperId) {
        $('#' + inputId).on('change', function () {
            const file = this.files[0];
            const $wrapper  = $('#' + wrapperId);
            const $img      = $('#' + previewId);
            const $pdfBox   = $('#' + previewId + '_pdf');
            const $download = $('#' + downloadId);

            if (!file) {
                $wrapper.addClass('d-none');
                $img.attr('src', '').addClass('d-none');
                $pdfBox.attr('href', '#').addClass('d-none');
                if ($download.length) $download.attr('href', '').addClass('d-none');
                return;
            }

            if (file.type === 'application/pdf' || /\.pdf$/i.test(file.name)) {
                const blobUrl = URL.createObjectURL(file);
                $img.attr('src', '').addClass('d-none');
                $pdfBox.attr('href', blobUrl).removeClass('d-none');
                if ($download.length) $download.attr('href', blobUrl).removeClass('d-none');
                $wrapper.removeClass('d-none');
            } else {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $pdfBox.attr('href', '#').addClass('d-none');
                    $img.attr('src', e.target.result).removeClass('d-none');
                    if ($download.length) $download.attr('href', e.target.result).removeClass('d-none');
                    $wrapper.removeClass('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    ['panImage', 'aadharImage', 'rcBookImage', 'leftImage', 'rightImage', 'topImage', 'bottomImage', 'meterImage', 'doLetter']
        .forEach(f => handleImageField(f, 'view_' + f, 'download_' + f, f + 'Wrapper'));

    // ---------- Delivery challan checkboxes ----------
    $(document).on('change', '.delivery-checkbox', function () {
        const card      = $(this).closest('.delivery-item');
        const uploadBox = card.find('.upload-box');
        const fileInput = card.find('.image-input');

        if ($(this).is(':checked')) {
            card.addClass('active');
            uploadBox.slideDown();
            fileInput.prop('disabled', false);
        } else {
            card.removeClass('active');
            uploadBox.slideUp();
            fileInput.prop('disabled', true).val('');
            card.find('.preview-box').addClass('d-none');
            card.find('img').attr('src', '');
        }
    });

    $(document).on('change', '.image-input', function () {
        const file = this.files[0];
        if (!file) return;

        const previewBox = $(this).closest('.delivery-item').find('.preview-box');
        const reader = new FileReader();
        reader.onload = function (e) {
            previewBox.find('img').attr('src', e.target.result);
            previewBox.removeClass('d-none');
        };
        reader.readAsDataURL(file);
    });

}); // end ready
</script>
@endpush