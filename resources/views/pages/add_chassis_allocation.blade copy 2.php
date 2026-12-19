@extends('layouts.app')
@section('title', 'Vehicle Booking')

@section('content')
<style>
    /* Desktop / Tablet */
    @media (min-width: 768px) {
        .broker-card {
            height: 30%;
        }

        .challan-card {
            height: 66%;
        }
    }

    /* Mobile */
    @media (max-width: 767px) {
        .broker-card,
        .challan-card {
            height: auto;
        }
    }

    .challan-card .card-body {
        max-height: 60vh;
        overflow-y: auto;
    }

    .scheme-card {
        border-radius: 12px;
        background: #fff;
    }

    .scheme-card:hover {
        transform: translateY(-2px);
        transition: 0.2s ease-in-out;
    }

    .scheme-details p {
        font-size: 13px;
        color: #555;
    }
    .account-preview-pdf-box {
        max-width: 100%;
        max-height: 120px;
        border-radius: 6px;
        border: 1px solid #ddd;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #fdf2f2;
        color: #dc3545 !important;
        padding: 10px 16px;
    }

    .account-preview-pdf-box:hover {
        background: #fbe5e5;
    }

    .account-preview-pdf-box i {
        font-size: 28px;
    }

    .account-preview-pdf-box span {
        font-size: 11px;
        margin-top: 4px;
        color: #555;
    }
</style>
<style>
    .delivery-item {
        position: relative;
        border: 2px solid #e5e7eb;
        border-radius: 16px;
        background: #fff;
        padding: 15px;
        transition: all .3s ease;
        cursor: pointer;
        height: 100%;
    }

    .delivery-item:hover{
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,.08);
    }

    .delivery-item.active{
        border-color:#198754;
        background:#f0fff5;
    }

    .delivery-icon{
        width:55px;
        height:55px;
        border-radius:50%;
        background:#eef6ff;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:24px;
        margin:auto;
    }

    .delivery-title{
        text-align:center;
        /* margin-top:10px; */
        font-weight:600;
        font-size:14px;
    }

    .delivery-check{
        position:absolute;
        top:16px;
        right:15px;
        transform:scale(1.3);
    }

    .upload-box{
        display:none;
        margin-top:15px;
    }

    .preview-box{
        width:100%;
        height:120px;
        border:1px dashed #ced4da;
        border-radius:10px;
        overflow:hidden;
        margin-top:10px;
    }

    .preview-box img{
        width:100%;
        height:100%;
        object-fit:cover;
    }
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
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Vehicle Booking</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('chassis-allocation') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <form id="addBookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <!-- ======== All Cards ======== -->
            <div class="row g-4">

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
                                            <option value="{{ $booking->id }}">  <strong>{{ $booking->bookingNo }}</strong> ({{ $booking->accountName }} - {{ $booking->mobileNo }}) </option>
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
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="PAN Card Number" name="panNo" id="panNo">
                                    <div id="add-panNo-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Aadhar Card No</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Aadhar Number" name="aadharCardNo" id="aadharCardNo">
                                    <div id="add-aadharCardNo-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label class="form-label">PAN Card Image</label>
                                        <a id="download_panImage" class="text-primary d-none" download target="_blank">
                                            <i class="fa fa-download"></i>
                                        </a>
                                    </div>
                                    <input type="file" class="form-control dark-border" name="panImage" id="panImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="panImageWrapper">
                                        <img id="view_panImage" class="account-preview-img">
                                        
                                        <div class="account-image-overlay">
                                            <a id="download_panImage" target="_blank" class="btn btn-sm btn-light">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div id="add-panImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label class="form-label">Aadhar Card Image</label>
                                        <a id="download_aadharImage" class="text-primary d-none" download target="_blank">
                                            <i class="fa fa-download"></i>
                                        </a>
                                    </div>
                                    <input type="file" class="form-control dark-border" name="aadharImage" id="aadharImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="aadharImageWrapper">
                                        <img id="view_aadharImage" class="account-preview-img">
                                        
                                        <div class="account-image-overlay">
                                            <a id="download_aadharImage" target="_blank" class="btn btn-sm btn-light">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div id="add-aadharImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nominee Name</label>
                                    <input type="text" class="form-control" name="nomineeName" placeholder="Enter Nominee Name">
                                    <div id="add-nomineeName-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nominee DOB</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" name="nomineeDateOfBirth" id="nomineeDateOfBirth" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="add-nomineeDateOfBirth-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Relation With Nominee</label>
                                    <select class="form-select select2" id="relationNominee" name="relationNominee">
                                        <option value="">Select Relation</option>
                                        <option>Father (FAT)</option>
                                        <option>Mother (MOT)</option>
                                        <option>Spouse (SPO)</option>
                                        <option>Son (SON)</option>
                                        <option>Daughter (DAU)</option>
                                        <option>Brother (BRO)</option>
                                        <option>Sister (SIS)</option>
                                        <option>Husband (HSBD)</option>
                                        <option>Wife (WIFE)</option>
                                        <option>Father-in-law (FIL)</option>
                                        <option>Mother-in-law (MLI)</option>
                                        <option>Other (OTH)</option>
                                    </select>
                                    <div id="add-relationNominee-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-success text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-clipboard-list me-2"></i>Vehicle
                                Info</h5>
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
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="add-bookingDate-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Model</label>
                                    <input type="text" class="form-control" id="modelName" placeholder="Model" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Variant</label>
                                    <input type="text" class="form-control" id="variantName" placeholder="Variant" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Colour</label>
                                    <input type="text" class="form-control" id="colourName" placeholder="Colour" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Ex-Showroom Price</label>
                                    <input type="text" class="form-control" id="exShowroomPriceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Insurance</label>
                                    <input type="text" class="form-control" id="insurance" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Road Side Assistance</label>
                                    <input type="text" class="form-control" id="roadSideAssistanceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Ex. Warranty (3+2)</label>
                                    <input type="text" class="form-control" id="exWarranty3_2Amount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Hypothecation Charges</label>
                                    <input type="text" class="form-control" id="hypothecationCharge" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">RTO & Registration Charges</label>
                                    <input type="text" class="form-control" id="RTORegistrationChargeAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">HSRP Charge</label>
                                    <input type="text" class="form-control" id="hsrpCharge" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PAYMENT MODE CARD -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-info text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white">
                                <i class="fa-solid fa-bank me-2"></i>Payment Mode
                            </h5>
                            <a href="#" class="text-white edit-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </a>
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
                                            <option value="{{ $finance->id }}"> {{ $finance->accountName }} </option>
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
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Loan ROI</label>
                                        <input type="number" step="any" class="form-control" name="loanROI" id="loanROI" placeholder="Loan ROI" readonly>
                                        <div id="add-loanROI-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Tenure (Months)</label>
                                        <input type="number" step="any" class="form-control" name="tenureInMonth" id="tenureInMonth" placeholder="Months" readonly>
                                        <div id="add-tenureInMonth-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">EMI</label>
                                        <input type="number" step="any" class="form-control" name="emiAmount" id="emiAmount" placeholder="EMI" readonly>
                                        <div id="add-emiAmount-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Processing Charge</label>
                                        <input type="number" step="any" class="form-control" name="processingCharge" id="processingCharge" readonly>
                                        <div id="add-processingCharge-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Stamp Duty</label>
                                        <input type="number" step="any" class="form-control" name="stampDuty" id="stampDuty" readonly>
                                        <div id="add-stampDuty-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Do Charge</label>
                                        <input type="number" step="any" class="form-control" name="doCharge" id="doCharge" readonly>
                                        <div id="add-doCharge-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Other Charge</label>
                                        <input type="number" step="any" class="form-control" name="otherCharge" id="otherCharge" readonly>
                                        <div id="add-otherCharge-error" class="invalid-feedback d-none"></div>
                                    </div>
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

                                {{-- Do Letter / Assign To / Assign Status (pehle jaise) --}}
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Do Letter</label>
                                        <input type="file" class="form-control" name="doLetter" id="doLetter" accept="image/*,application/pdf">
                                        <div class="account-image-preview-wrapper mt-2 d-none" id="doLetterWrapper">
                                            <img id="view_doLetter" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                            <a id="view_doLetter_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                                <i class="fa fa-file-pdf"></i>
                                                <span>View PDF</span>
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
                                            <label class="form-label">Bank Account</label>
                                            <select class="form-select" id="finBankAccountId"><option value="">Select Account</option></select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Finance Amount</label>
                                            <input type="number" class="form-control fw-bold" id="finEntryAmount" readonly>
                                        </div>
                                        <div class="col-6">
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
                                        <label class="form-label">Cash Account</label>
                                        <select class="form-select" id="cashAccountId"><option value="">Select Cash Account</option></select>
                                    </div>
                                    <div class="col-12">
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
                                        <label class="form-label">Bank Account</label>
                                        <select class="form-select" id="bankAccountId"><option value="">Select Bank Account</option></select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Paid Amount</label>
                                        <input type="number" class="form-control" id="bankPaidAmount" placeholder="Enter Paid Amount">
                                    </div>
                                    <div class="col-6">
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

                <!-- EXCHANGE DETAILS CARD -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div
                            class="card-header bg-danger text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white">
                                <i class="fa-solid fa-repeat me-2"></i>Exchange Details
                            </h5>
                            <a href="#" class="text-white edit-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </a>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="row">
                                <div class="col-lg-12">
                                    <label class="form-label" for="changeVehicle">Change Current Vehicle?</label>
                                    <div>
                                        <input class="form-check-input" type="checkbox" id="changeVehicle" name="changeVehicle" value="1">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Existing Customer Model</label>
                                    <input class="form-control" name="existingCustomerModel" id="existingCustomerModel" placeholder="Enter Customer Model">
                                    <div id="add-existingCustomerModel-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Existing Customer Variant</label>
                                    <input class="form-control" name="existingCustomerVariant" id="existingCustomerVariant" placeholder="Enter Customer Variant">
                                    <div id="add-existingCustomerVariant-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Existing Vehicle Year</label>
                                    <input class="form-control" name="existingVehicleYear" id="existingVehicleYear" placeholder="Enter Existing Vehicle Year">
                                    <div id="add-existingVehicleYear-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Customer Expected Price for Existing Vehicle</label>
                                    <input class="form-control" name="customerExpectedPrice" id="customerExpectedPrice" placeholder="Enter Expected Price">
                                    <div id="add-customerExpectedPrice-error" class="invalid-feedback d-none"></div>
                                </div>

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

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">RC Book Image</label>
                                    <input type="file" class="form-control" name="rcBookImage" id="rcBookImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="rcBookImageWrapper">
                                        <img id="view_rcBookImage" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_rcBookImage_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i>
                                            <span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-rcBookImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Left Side Image</label>
                                    <input type="file" class="form-control" name="leftImage" id="leftImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="leftImageWrapper">
                                        <img id="view_leftImage" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_leftImage_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i>
                                            <span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-leftImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Right Side Image</label>
                                    <input type="file" class="form-control" name="rightImage" id="rightImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="rightImageWrapper">
                                        <img id="view_rightImage" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_rightImage_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i>
                                            <span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-rightImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Top Side Image</label>
                                    <input type="file" class="form-control" name="topImage" id="topImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="topImageWrapper">
                                        <img id="view_topImage" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_topImage_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i>
                                            <span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-topImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Bottom Side Image</label>
                                    <input type="file" class="form-control" name="bottomImage" id="bottomImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="bottomImageWrapper">
                                        <img id="view_bottomImage" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_bottomImage_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i>
                                            <span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-bottomImage-error" class="invalid-feedback d-none"></div>
                                </div>

                                <div class="col-lg-6 mb-3 exchangeDiv d-none">
                                    <label class="form-label">Meter Image</label>
                                    <input type="file" class="form-control" name="meterImage" id="meterImage" accept="image/*,application/pdf">
                                    <div class="account-image-preview-wrapper mt-2 d-none" id="meterImageWrapper">
                                        <img id="view_meterImage" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                                        <a id="view_meterImage_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                            <i class="fa fa-file-pdf"></i>
                                            <span>View PDF</span>
                                        </a>
                                    </div>
                                    <div id="add-meterImage-error" class="invalid-feedback d-none"></div>
                                </div>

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

                <!-- PAYMENT DETAILS CARD -->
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

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-success text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Assign Chassis No</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Chassis No</label>
                                    <input type="text" class="form-control" id="chassisNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Battery No</label>
                                    <input type="text" class="form-control" id="batteryNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Key No</label>
                                    <input type="text" class="form-control" id="keyNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Motor No</label>
                                    <input type="text" class="form-control" id="motorNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Charger No</label>
                                    <input type="text" class="form-control" id="chargerNo" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-info text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Delivery Challan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="bChassisNo"
                                            name="bChassisNo" value="1">

                                        <div class="delivery-title">
                                            Chassis No
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="chassisImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="bBatteryNo"
                                            name="bBatteryNo" value="1">

                                        <div class="delivery-title">
                                            Battery No
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="batteryImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="bMotorNo"
                                            name="bMotorNo" value="1">

                                        <div class="delivery-title">
                                            Motor No
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="motorImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="bChargerNo"
                                            name="bChargerNo" value="1">

                                        <div class="delivery-title">
                                            Charger No
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="chargerImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="bKeyNo"
                                            name="bKeyNo" value="1">

                                        <div class="delivery-title">
                                            Key No
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="keyImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="warrantyBook"
                                            name="warrantyBook" value="1">

                                        <div class="delivery-title">
                                            Delivery Certificate
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="warrantyBookImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="odoMeter"
                                            name="odoMeter" value="1">

                                        <div class="delivery-title">
                                            Odo Meter
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="odoMeterImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="left"
                                            name="left" value="1">

                                        <div class="delivery-title">
                                            Left View
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="vehicleLeftImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="right"
                                            name="right" value="1">

                                        <div class="delivery-title">
                                            Right View
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="vehicleRightImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="top"
                                            name="top" value="1">

                                        <div class="delivery-title">
                                            Top View
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="vehicleTopImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="bottom"
                                            name="bottom" value="1">

                                        <div class="delivery-title">
                                            Bottom View
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="vehicleBottomImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="vehicleDelivery"
                                            name="vehicleDelivery" value="1">

                                        <div class="delivery-title">
                                            Vehicle Delivery Img
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="vehicleDeliveryImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item">
                                        <input type="checkbox"
                                            class="form-check-input delivery-checkbox delivery-check"
                                            id="pme"
                                            name="pme" value="1">

                                        <div class="delivery-title">
                                            PME Img
                                        </div>
                                        <div class="upload-box">
                                            <input type="file"
                                                name="pmeImage"
                                                class="form-control image-input"
                                                accept="image/*"
                                                disabled>
                                            <div class="preview-box d-none">
                                                <img>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-warning text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-screwdriver-wrench me-2"></i>Delivery With Accessories</h5>
                        </div>
                        <div class="card-body">

                            @php
                                $challanOptions = [
                                    'matin'             => 'Matin',
                                    'grabRail'          => 'Grab Rail',
                                    'lhMirror'          => 'LH Mirror',
                                    'rhMirror'          => 'RH Mirror',
                                    'toolKit'           => 'Tool Kit',
                                    'ladiesFootrest'    => 'Ladies Footrest',
                                    'manual'            => 'Manual',
                                    'crashGuard'        => 'Crash Guard',
                                    'frontTyrePressure' => 'Front Tyre Pressure',
                                    'rearTyrePressure'  => 'Rear Tyre Pressure',
                                ];
                            @endphp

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

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div
                            class="card-header bg-danger text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white">
                                <i class="fa-solid fa-hashtag me-2"></i>Choice Number
                            </h5>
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
                            <!-- Row 1: Labels -->
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Bank Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Payment Type</th>
                                <th>Cheque No</th>
                                <th>Cheque Date</th>
                                <th>Cheque Clear Date</th>
                                <th>Narration</th>
                                <th>Payment Proof</th>
                                <th>Created Type</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- Example Row -->
                            <tr>
                                <td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="submit-section text-center mt-5">
                <button class="btn btn-lg btn-primary px-5" id="addBookingSubmit">Submit</button>
            </div>
        </form>
    </div>

</div>

@endsection

@push('scripts')

<script>
    $(function() {

        let financeAtBooking = false, financeEntered = false;
        let alreadyPaidTotal = 0, dpPaidTotal = 0, partyId = 0;
        let financeMode = '';              // 'auto' | 'manual' | ''
        const FINANCE_SCHEME_FIELDS = ['loanROI', 'processingCharge', 'stampDuty', 'doCharge', 'otherCharge', 'tenureInMonth'];
        const r2  = n => Math.round(n * 100) / 100;
        const inr = n => '₹ ' + (Number(n) || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });

        const _d = new Date();
        const today = String(_d.getDate()).padStart(2, '0') + '-' + String(_d.getMonth() + 1).padStart(2, '0') + '-' + _d.getFullYear();
        $('#finEntryDate, #cashDate, #bankDate').val(today);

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

        // Saved finance data ko form me bharo (handlers trigger kiye bina)
        function loadFinanceSchemeAndSet(financeLedgerId, financeschemeId, data) {
            if (!financeLedgerId) {
                $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2');
                return;
            }

            $('#financeschemeId').html('<option value="">Loading…</option>').trigger('change.select2');

            $.getJSON("{{ route('finance-scheme.list') }}?financeLedgerId=" + financeLedgerId)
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
                        $.get('/get-finance-scheme/' + financeschemeId, function (r) {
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

            $.get('/get-finance-scheme/' + id, function (res) {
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

        $('#tenureInMonth').on('input', recalcEmi);
        $('#marginMoney').on('input',  function () { calculateFinanceValues('margin');  updateDownPaymentUi(); syncPaymentDetails(); });
        $('#financeAmount').on('input', function () { calculateFinanceValues('finance'); updateDownPaymentUi(); syncPaymentDetails(); });

        // ---------- Down payment stats (badges, not inputs) ----------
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
        function loadAccounts(groupId, $sel) {
            $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
                .done(list => {
                    $sel.html('<option value="">Select Account</option>');
                    (list || []).forEach(c => $sel.append(`<option value="${c.id}">${c.accountName}</option>`));
                })
                .fail(() => toastr.error('Failed to load account'));
        }
        loadAccounts(1, $('#finBankAccountId'));   // finance entry -> company bank accounts

        function showEntryForm(mode) {
            $('#cashDiv').toggleClass('d-none', mode !== 'CASH');
            $('#bankDiv').toggleClass('d-none', mode !== 'BANK');
            if (mode === 'CASH') loadAccounts(4, $('#cashAccountId'));
            if (mode === 'BANK') loadAccounts(1, $('#bankAccountId'));
        }

        $('input[name="financeEntryType"]').on('change', function () {
            const t = $('input[name="financeEntryType"]:checked').val();
            $('#financeEntryDiv').toggleClass('d-none', t !== 'FINANCE');
            $('#downModeWrap').toggleClass('d-none', t !== 'DOWN');
            if (t !== 'DOWN') {
                $('input[name="downPaymentMode"]').prop('checked', false);
                $('#cashDiv, #bankDiv').addClass('d-none');
            }
            if (t === 'FINANCE') updateDownPaymentUi();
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
                url: "{{ route('booking.save-finance-payment') }}",
                method: 'POST', data: fd, contentType: false, processData: false,
                success: function (res) {
                    toastr.success(res.success || 'Finance entry saved.');
                    $('#finEntryNarration, #finChequeNo, #finChequeDate, #finChequeClearDate').val('');
                    $('#finProof').val('');
                    initPaymentTable($('#leadId').val(), true);
                },
                error: function (xhr) {
                    const j = xhr.responseJSON || {};
                    let msg = j.error || j.message || 'Finance save failed.';
                    if (j.errors) msg = Object.values(j.errors)[0][0];
                    toastr.error(msg);
                    $btn.prop('disabled', false);
                },
                complete: function () { $btn.text('Save Finance'); }
            });
        });

        // ---------- Save cash entry ----------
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
            fd.append('cashDate', $('#cashDate').val());
            fd.append('cashAccountId', $('#cashAccountId').val());
            fd.append('cashPaidAmount', $('#cashPaidAmount').val());
            fd.append('cashNarration', $('#cashNarration').val());

            $('#saveCashPaymentBtn').prop('disabled', true).text('Saving...');
            $.ajax({
                url: "{{ route('booking.save-payment') }}", method: 'POST', data: fd, contentType: false, processData: false,
                success: function (res) {
                    if (res?.success) toastr.success(res.success);
                    $('#cashAccountId').val('');
                    $('#cashPaidAmount, #cashNarration').val('');
                    initPaymentTable($('#leadId').val(), true);
                },
                error: function (xhr) {
                    const j = xhr.responseJSON || {};
                    toastr.error((j.errors && Object.values(j.errors)[0][0]) || j.error || 'Payment save failed. Please try again.');
                },
                complete: () => $('#saveCashPaymentBtn').prop('disabled', false).text('Save')
            });
        });

        // ---------- Save bank entry ----------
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
                url: "{{ route('booking.save-payment') }}", method: 'POST', data: fd, contentType: false, processData: false,
                success: function (res) {
                    if (res?.success) toastr.success(res.success);
                    $('#bankAccountId').val('');
                    $('#bankPaidAmount, #bankNarration, #bankProof, #bankChequeNo, #bankChequeDate, #bankChequeClearDate').val('');
                    $('input[name="bankEntryMode"][value="NEFT"]').prop('checked', true).trigger('change');
                    initPaymentTable($('#leadId').val(), true);
                },
                error: function (xhr) {
                    const j = xhr.responseJSON || {};
                    toastr.error((j.errors && Object.values(j.errors)[0][0]) || j.error || 'Payment save failed. Please try again.');
                },
                complete: () => $('#saveBankPaymentBtn').prop('disabled', false).text('Save')
            });
        });

        $('#leadId').select2({
            templateResult: formatBooking,
            templateSelection: formatBooking
        });

        let existingPanNo = false, existingAadharNo = false, existingPanImage = false, existingAadharImage = false;

        function formatBooking(option) {
            if (!option.id) {
                return option.text;
            }

            let text = option.text;
            let bookingNo = text.split('(')[0].trim();
            let remaining = text.substring(bookingNo.length);

            return $(
                '<span><strong>' + bookingNo + '</strong> ' + remaining + '</span>'
            );
        }

        $('input[name="requiredChoiceNo"]').on('change', function() {
            var requiredChoiceNo = $(this).val();
            if (requiredChoiceNo == 'Yes') {
                $('#suggestNoDiv').removeClass('d-none');
            } else {
                $('#suggestNoDiv').addClass('d-none');
            }
        });

        $('#leadId').on('change', function () {
            const leadId = $(this).val();
            if (!leadId) return;

            $.ajax({
                url: "/get-booking-data/"+leadId,
                type: "GET",
                success: function (res) {

                    alreadyPaidTotal = 0;
                    let rawDate = res.data.bookingDate; // 2026-04-28

                    existingPanNo = !!res.data.panNo;
                    existingAadharNo = !!res.data.aadharCardNo;
                    existingPanImage = !!res.data.panImage;
                    existingAadharImage = !!res.data.aadharImage;

                    if (rawDate) {
                        let parts = rawDate.split('-');
                        let formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                        $('#bookingDate').val(formattedDate);
                    }

                    let actualAmount = parseFloat(res.data.totalAmount);

                    $('#bookingNo').val(res.data.bookingNo);
                    $('#modelName').val(res.data.modelName);
                    $('#variantName').val(res.data.variantName);
                    $('#colourName').val(res.data.colourName);
                    $('#accountName').val(res.data.accountName);
                    $('#mobileNo').val(res.data.mobileNo);
                    $('#cityName').val(res.data.cityName);
                    $('#aadharCardNo').val(res.data.aadharCardNo);
                    $('#panNo').val(res.data.panNo);

                    // ===== PAN Image existing preview =====
                    setExistingFilePreview(
                        res.data.panImage,
                        'view_panImage',
                        'download_panImage',
                        'panImageWrapper'
                    );

                    // ===== Aadhar Image existing preview =====
                    setExistingFilePreview(
                        res.data.aadharImage,
                        'view_aadharImage',
                        'download_aadharImage',
                        'aadharImageWrapper'
                    );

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

                    // checkbox set
                    if (res.data.changeVehicle == 1) {
                        $('#changeVehicle').prop('checked', true);
                    } else {
                        $('#changeVehicle').prop('checked', false);
                    }

                    // IMPORTANT: trigger change
                    $('#changeVehicle').trigger('change');
                    
                    $('#receivedPayment').val(res.receivedPayment);
                    

                    syncPaymentDetails();
                    initPaymentTable(leadId);
                }
            });
        });

        // ===============================
        // PAYMENT HISTORY - SIMPLE TABLE
        // ===============================
        // ===============================
        // PAYMENT HISTORY
        // ===============================
        function initPaymentTable(leadId, updateReceived = false) {
            if (!leadId) return;

            const tbody = $('#paymentDetailsTable tbody');
            tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

            $.ajax({
                url: "{{ route('booking.payment-history') }}",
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
                        const url = "{{ route('voucher.preview', ':id') }}".replace(':id', row.encrypted_id);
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
                            <td><div class="edit-delete-action">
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
                if ($pdfBox.length) $pdfBox.attr('href', '#').addClass('d-none');
                if ($download.length) $download.attr('href', '').addClass('d-none');
                return;
            }

            const fullUrl = "/" + path; // public_path se store hua relative path
            const isPdf = /\.pdf$/i.test(path);

            if (isPdf) {
                $img.attr('src', '').addClass('d-none');
                if ($pdfBox.length) $pdfBox.attr('href', fullUrl).removeClass('d-none');
            } else {
                $img.attr('src', fullUrl).removeClass('d-none');
                if ($pdfBox.length) $pdfBox.attr('href', '#').addClass('d-none');
            }

            if ($download.length) $download.attr('href', fullUrl).removeClass('d-none');

            $wrapper.removeClass('d-none');
        }

            $('#processingCharge, #stampDuty, #doCharge, #otherCharge').on('input', calculateFinanceInvoiceAmount);

            function calculateFinanceInvoiceAmount() {

                let totalAmountFinance = parseFloat($('#totalAmountFinance').val()) || 0;
                let processingCharge  = parseFloat($('#processingCharge').val()) || 0;
                let stampDuty         = parseFloat($('#stampDuty').val()) || 0;
                let doCharge          = parseFloat($('#doCharge').val()) || 0;
                let otherCharge       = parseFloat($('#otherCharge').val()) || 0;

                let financeInvoiceAmount =
                    totalAmountFinance +
                    processingCharge +
                    stampDuty +
                    doCharge +
                    otherCharge;

                $('#financeInvoiceText').text(inr(financeInvoiceAmount));
            }

            function toggleExchangeDiv() {
                if ($('#changeVehicle').is(':checked')) {
                    $('.exchangeDiv').removeClass('d-none');
                } else {
                    $('.exchangeDiv').addClass('d-none');

                    // optional: clear fields
                    $('#existingCustomerModel').val('');
                    $('#existingCustomerVariant').val('');
                    $('#existingVehicleYear').val('');
                    $('#customerExpectedPrice').val('');
                    $('#marketPrice').val('');           // 👈 naya
                    $('#differenceAmount').val('');      // 👈 naya
                    $('#brokerId').val('').trigger('change');

                    // Image/PDF fields clear karo
                    $('#rcBookImage, #leftImage, #rightImage, #topImage, #bottomImage, #meterImage').val('');
                    $('#rcBookImageWrapper, #leftImageWrapper, #rightImageWrapper, #topImageWrapper, #bottomImageWrapper, #meterImageWrapper').addClass('d-none');
                    $('#view_rcBookImage, #view_leftImage, #view_rightImage, #view_topImage, #view_bottomImage, #view_meterImage').attr('src', '').addClass('d-none');
                    $('#view_rcBookImage_pdf, #view_leftImage_pdf, #view_rightImage_pdf, #view_topImage_pdf, #view_bottomImage_pdf, #view_meterImage_pdf').attr('href', '#').addClass('d-none');
                }

                syncPaymentDetails(); // 👈 naya
            }

            $('#changeVehicle').on('change', function() {
                toggleExchangeDiv();
            });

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
                let marketPrice = parseFloat($('#marketPrice').val()) || 0;
                let customerExpected = parseFloat($('#customerExpectedPrice').val()) || 0;

                let difference = customerExpected - marketPrice;

                if(marketPrice > 0){
                    $('#differenceAmount').val(difference);
                }else{
                    $('#differenceAmount').val('');
                }
            }

            // Run calculation when market price changes
            $('#marketPrice, #customerExpectedPrice').on('input', function () {
                calculateDifferenceAmount();
                syncPaymentDetails(); // 👈 naya
            });

            $('input[name="mode"]').on('change', function() {
                var mode = $(this).val();
                if (mode == 'CHEQUE') {
                    $('#chequeNoDiv').removeClass('d-none');
                    $('#chequeDateDiv').removeClass('d-none');
                    $('#chequeClearDateDiv').removeClass('d-none');
                } else {
                    $('#chequeNoDiv').addClass('d-none');
                    $('#chequeDateDiv').addClass('d-none');
                    $('#chequeClearDateDiv').addClass('d-none');
                }

            });

            function loadFinanceExecutive(financeLedgerId) {
                if (!financeLedgerId || financeLedgerId == 0) {
                    $('#financeId').html('<option value="">Select Sales Executive</option>').trigger('change.select2');
                    return;
                }

                $('#financeId').html('<option value="">Loading…</option>').trigger('change.select2');

                $.ajax({
                    url: "{{ route('create-finance.list') }}?financeLedgerId=" + financeLedgerId,
                    method: 'GET',
                    dataType: 'json'
                }).done(function(res) {
                    let html = '<option value="">Select Sales Executive</option>';

                    res.forEach(function(f) {

                        html += `<option value="${f.id}">${f.salesExecutiveName}</option>`;
                    });

                    $('#financeId').html(html).trigger('change.select2');

                }).fail(function() {
                    $('#financeId').html('<option value="">Select Sales Executive</option>').trigger('change.select2');
                });
            }

            function loadFinanceScheme(financeLedgerId) {
                if (!financeLedgerId || financeLedgerId == 0) {
                    $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2');
                    return;
                }

                $('#financeschemeId').html('<option value="">Loading…</option>').trigger('change.select2');

                $.ajax({
                    url: "{{ route('finance-scheme.list') }}?financeLedgerId=" + financeLedgerId,
                    method: 'GET',
                    dataType: 'json'
                }).done(function(res) {
                    let html = '<option value="">Select Finance Scheme</option>';

                    res.forEach(function(f) {

                        html += `<option value="${f.id}">${f.schemeName}</option>`;
                    });

                    $('#financeschemeId').html(html).trigger('change.select2');

                }).fail(function() {
                    $('#financeschemeId').html('<option value="">Select Finance Scheme</option>').trigger('change.select2');
                });
            }

            $('#financeLedgerId').on('change', function() {
                let financeLedgerId = $(this).val();
                loadFinanceExecutive(financeLedgerId);
                loadFinanceScheme(financeLedgerId);
            });

            let ACCOUNT_OPTIONS2 = []; // array of {id, accountName}
            let ACCOUNT_OPTIONS3 = []; // array of {id, accountName}

            function getFinanceCashAccount() {
                groupId = 4;
                return $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
                    .done(function(list) {
                        ACCOUNT_OPTIONS2 = list || [];
                        const addSel = $('#financeCashAccountId');
                        addSel.empty().append('<option value="">Select Account</option>');
                        ACCOUNT_OPTIONS2.forEach(function(c) {
                            const opt = `<option value="${c.id}">${c.accountName}</option>`;
                            addSel.append(opt);
                        });

                    }).fail(function() {
                        toastr.error('Failed to load account');
                    });
            }

            function getFinanceBankAccount() {
                groupId = 1;
                return $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
                    .done(function(list) {
                        ACCOUNT_OPTIONS3 = list || [];
                        const addSel = $('#financeBankAccountId');
                        addSel.empty().append('<option value="">Select Account</option>');
                        ACCOUNT_OPTIONS3.forEach(function(c) {
                            const opt = `<option value="${c.id}">${c.accountName}</option>`;
                            addSel.append(opt);
                        });

                    }).fail(function() {
                        toastr.error('Failed to load account');
                    });
            }

            // call once on page load
            getFinanceCashAccount();
            getFinanceBankAccount();
    
        // =========================================================
        //  HTML ESCAPE HELPER
        // =========================================================
        function escHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        // ===============================
        // Calculate Invoice & Pending Amount
        // ===============================
        function parseAmount(value) {
            value = value ? value.toString().replace(/,/g, '') : '0';
            return parseFloat(value) || 0;
        }

        function formatAmount(value) {
            return parseFloat(value).toFixed(2);
        }

        // ===============================
        // SYNC Payment Details (exchangeDiscount <- marketPrice, paymentFinanceAmount <- financeAmount)
        // ===============================
        function syncPaymentDetails() {
            let marketPrice = parseAmount($('#marketPrice').val());
            let financeAmount = parseAmount($('#financeAmount').val());

            // agar exchange band hai to discount 0 rahega
            if (!$('#changeVehicle').is(':checked')) {
                marketPrice = 0;
            }

            // agar payment type FINANCE nahi hai to finance amount 0 rahega
            if ($('#paymentType').val() !== 'FINANCE') {
                financeAmount = 0;
            }

            $('#exchangeDiscount').val(formatAmount(marketPrice));
            $('#paymentFinanceAmount').val(formatAmount(financeAmount));

            calculateAmounts();
        }

        function calculateAmounts() {
            // Base Values
            let quotationAmount   = parseAmount($('#actualAmount').val());
            let exchangeDiscount  = parseAmount($('#exchangeDiscount').val());
            let financeAmount     = parseAmount($('#paymentFinanceAmount').val());
            let receivedPayment   = parseAmount($('#receivedPayment').val());

            let invoiceAmount = quotationAmount;

            let totalAmount = invoiceAmount;

            // Prevent negative invoice amount
            if (invoiceAmount < 0) {
                invoiceAmount = 0;
            }

            // ==========================================
            // ==========================================
            let pendingAmount = invoiceAmount - exchangeDiscount - receivedPayment + financeAmount;

            // Prevent negative pending amount
            if (pendingAmount < 0) {
                pendingAmount = 0;
            }

            // Set Values
            $('#totalAmount').val(formatAmount(totalAmount));
            $('#invoiceAmount').val(formatAmount(invoiceAmount));
            $('#pendingAmount').val(formatAmount(pendingAmount));
        }
        
        // Add validation
        $('#addBookingForm').validate({
            rules: {
                leadId: {
                    required: true
                },
                paymentType: {
                    required: true
                },
                nomineeName: {
                    required: true
                },
                nomineeDateOfBirth: {
                    required: true
                },
                relationNominee: {
                    required: true
                },
                financeLedgerId: {
                    required: true
                },
                financeId: {
                    required: true
                },
                brokerId: {
                    required: true
                },
                existingCustomerModel: {
                    required: true
                },
                existingCustomerVariant: {
                    required: true
                },
                existingVehicleYear: {
                    required: true
                },
                rtoNo: {
                    required: true
                },
                rcBookImage: {
                    required: true,
                    fileTypeOnly: true
                },
                leftImage: {
                    required: true,
                    fileTypeOnly: true
                },
                rightImage: {
                    required: true,
                    fileTypeOnly: true
                },
                topImage: {
                    required: true,
                    fileTypeOnly: true
                },
                bottomImage: {
                    required: true,
                    fileTypeOnly: true
                },
                meterImage: {
                    required: true,
                    fileTypeOnly: true
                },
                financeschemeId: {
                    required: true
                },
                doLetter: {
                    required: true,
                    fileTypeOnly: true
                },
                customerExpectedPrice: {
                    required: true,
                    number: true,
                },
                loanROI: {
                    required: true,
                    number: true,
                },
                marginMoney: {
                    required: true,
                    number: true,
                },
                financeAmount: {
                    required: true,
                    number: true,
                },
                emiAmount: {
                    required: true,
                    number: true,
                },
                tenureInMonth: {
                    required: true,
                    number: true,
                },
                processingCharge: {
                    required: true,
                    number: true,
                },
                stampDuty: {
                    required: true,
                    number: true,
                },
                doCharge: {
                    required: true,
                    number: true,
                },
                otherCharge: {
                    required: true,
                    number: true,
                },
                customerRating: {
                    number: true,
                    min: 1,
                    max: 10
                },
                financeCashAccountId: {
                    required: true,
                },
                financeBankAccountId: {
                    required: true,
                },
                financeChequeDate: {
                    required: true
                },
                financeChequeClearDate: {
                    required: true
                },
                financeChequeNo: {
                    required: true
                },
                marketPrice: {
                    required: true,
                    number: true,
                },
                differenceAmount: {
                    required: true,
                    number: true,
                },
                brokerStatus: {
                    required: true,
                },
                suggestNo: {
                    required: true
                },
                paymentProof: {
                    fileTypeOnly: true
                },
                panNo: {
                    required: function() {
                        return !existingPanNo && !$('#panNo').val();
                    }
                },
                aadharCardNo: {
                    required: function() {
                        return !existingAadharNo && !$('#aadharCardNo').val();
                    }
                },
                panImage: {
                    required: function(element) {
                        return !existingPanImage && element.files.length === 0;
                    },
                    fileTypeOnly: true
                },
                aadharImage: {
                    required: function(element) {
                        return !existingAadharImage && element.files.length === 0;
                    },
                    fileTypeOnly: true
                },
            },
            messages: {
                leadId: {
                    required: "Please select quotation no"
                },
                paymentType: {
                    required: "Please select payment type"
                },
                nomineeName: {
                    required: "Please enter nominee name"
                },
                nomineeDateOfBirth: {
                    required: "Please select nominee dte of birth"
                },
                relationNominee: {
                    required: "Please select relation nominee"
                },
                financeLedgerId: {
                    required: "Please select finance"
                },
                financeId: {
                    required: "Please select  assign to"
                },
                brokerId: {
                    required: "Please select  assign to broker"
                },
                existingCustomerModel: {
                    required: "Please enter existing customer model"
                },
                existingCustomerVariant: {
                    required: "Please enter existing customer variant"
                },
                existingVehicleYear: {
                    required: "Please enter existing vehicle year"
                },
                rtoNo: {
                    required: "Please enter rto no"
                },
                rcBookImage: {
                    required: "Please select rc book image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                leftImage: {
                    required: "Please select left side image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                rightImage: {
                    required: "Please select right side image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                topImage: {
                    required: "Please select top side image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                bottomImage: {
                    required: "Please select bottom side image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                meterImage: {
                    required: "Please select meter image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                financeschemeId: {
                    required: "Please select finance scheme"
                },
                doLetter: {
                    required: "Please select do letter",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                customerExpectedPrice: {
                    required: "Please enter customer expected price",
                    number: "Please enter only number"
                },
                loanROI: {
                    required: "Please enter loan ROI",
                    number: "Please enter only number"
                },
                marginMoney: {
                    required: "Please enter margin money",
                    number: "Please enter only number"
                },
                financeAmount: {
                    required: "Please enter finance amount",
                    number: "Please enter only number"
                },
                emiAmount: {
                    required: "Please enter emi amount",
                    number: "Please enter only number"
                },
                tenureInMonth: {
                    required: "Please enter tenure month",
                    number: "Please enter only number"
                },
                processingCharge: {
                    required: "Please enter processing charge",
                    number: "Please enter only number"
                },
                stampDuty: {
                    required: "Please enter stamp duty",
                    number: "Please enter only number"
                },
                doCharge: {
                    required: "Please enter do charge",
                    number: "Please enter only number"
                },
                otherCharge: {
                    required: "Please enter other charge",
                    number: "Please enter only number"
                },
                customerRating: {
                    number: "Please enter only number",
                    min: "Rating must be at least 1",
                    max: "Rating cannot be more than 10"
                },
                financeCashAccountId: {
                    required: "Please select account",
                },
                financeBankAccountId: {
                    required: "Please select account",
                },
                financeChequeDate: {
                    required: "Please select cheque date"
                },
                financeChequeClearDate: {
                    required: "Please select cheque clear date"
                },
                financeChequeNo: {
                    required: "Please enter cheque no"
                },
                marketPrice: {
                    required: "Please enter market price",
                    number: "Please enter only number"
                },
                differenceAmount: {
                    required: "Please enter difference amount",
                    number: "Please enter only number"
                },
                brokerStatus: {
                    required: "Please select broker status"
                },
                suggestNo: {
                    required: "Please enter suggest no"
                },
                paymentProof: {
                    fileTypeOnly: "Only image or PDF allowed"
                },
                panNo: {
                    required: "Please enter PAN card number"
                },
                aadharCardNo: {
                    required: "Please enter Aadhar card number"
                },
                panImage: {
                    required: "Please upload PAN card image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
                aadharImage: {
                    required: "Please upload Aadhar card image or pdf",
                    fileTypeOnly: "Only image or PDF allowed"
                },
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#add-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('chassis-allocation.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addBookingSubmit').prop('disabled', true);
                    },
                    success: function(res) {

                        // Clear validation
                        $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                        if (res?.success) {
                            toastr.success(res.success);
                        } else {
                            toastr.success("Data saved successfully.");
                        }

                        setTimeout(function () {
                            window.location.href = "{{ route('chassis-allocation') }}";
                        }, 700);
                    },

                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.message) {

                            window.toastr?.error(xhr.responseJSON.message) 
                                || alert(xhr.responseJSON.message);

                            return;
                        }

                        // CASE 1: Custom 422 error message (your case)
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.error) {

                            toastr.error(xhr.responseJSON.error);

                            return;
                        }


                        // CASE 2: Laravel validation errors
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function (k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id') || k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        $('<span class="text-danger small">' + errs[k][0] + '</span>').insertAfter(el);
                                    }
                                }
                            });
                            return;
                        }

                        // CASE 3: Other errors
                        window.toastr?.error('Error updating order') || alert('Error updating order');
                    },

                    complete: function() {
                        $("#addBookingSubmit").prop("disabled", false);
                    }
                });

            } // submitHandler
        });

        // ================================================================
            // Custom validator: image OR pdf allowed (used by fileTypeOnly rule)
            // ================================================================
            $.validator.addMethod("fileTypeOnly", function(value, element) {
                if (!element.files || element.files.length === 0) return true;
                const file = element.files[0];
                const isImage = /^image\//.test(file.type);
                const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
                return isImage || isPdf;
            }, "Only image or PDF files are allowed");

            // ================================================================
            // Preview handler — works for image AND pdf.
            // Shows <img> for images, shows a clickable PDF box for pdfs.
            // For images we use FileReader (data URL) so it previews before upload.
            // For PDFs we just create a blob URL (no need to read entire base64).
            // ================================================================
            function handleImageField(inputId, previewId, downloadId, wrapperId) {
                $('#' + inputId).on('change', function() {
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

                    const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);

                    if (isPdf) {
                        // Use an object URL — fast, no need to base64-encode large PDFs
                        const blobUrl = URL.createObjectURL(file);

                        $img.attr('src', '').addClass('d-none');
                        $pdfBox.attr('href', blobUrl).removeClass('d-none');
                        if ($download.length) $download.attr('href', blobUrl).removeClass('d-none');

                        $wrapper.removeClass('d-none');
                    } else {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            $pdfBox.attr('href', '#').addClass('d-none');
                            $img.attr('src', e.target.result).removeClass('d-none');
                            if ($download.length) $download.attr('href', e.target.result).removeClass('d-none');

                            $wrapper.removeClass('d-none');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            handleImageField('panImage', 'view_panImage', 'download_panImage', 'panImageWrapper');
            handleImageField('aadharImage', 'view_aadharImage', 'download_aadharImage', 'aadharImageWrapper');
            handleImageField('lightBillImage', 'view_lightBillImage', 'download_lightBillImage', 'lightBillImageWrapper');
            handleImageField('otherDocument', 'view_otherDocument', 'download_otherDocument', 'otherDocumentWrapper');

            handleImageField('rcBookImage', 'view_rcBookImage', 'download_rcBookImage', 'rcBookImageWrapper');
            handleImageField('leftImage', 'view_leftImage', 'download_leftImage', 'leftImageWrapper');
            handleImageField('rightImage', 'view_rightImage', 'download_rightImage', 'rightImageWrapper');
            handleImageField('topImage', 'view_topImage', 'download_topImage', 'topImageWrapper');
            handleImageField('bottomImage', 'view_bottomImage', 'download_bottomImage', 'bottomImageWrapper');
            handleImageField('meterImage', 'view_meterImage', 'download_meterImage', 'meterImageWrapper');

            handleImageField('doLetter', 'view_doLetter', 'download_doLetter', 'doLetterWrapper');
            handleImageField('paymentProof', 'view_paymentProof', 'download_paymentProof', 'paymentProofWrapper');

        $(document).on('change','.delivery-checkbox',function(){

            let card = $(this).closest('.delivery-item');
            let uploadBox = card.find('.upload-box');
            let fileInput = card.find('.image-input');

            if($(this).is(':checked')){

                card.addClass('active');

                uploadBox.slideDown();

                fileInput.prop('disabled',false);

            }else{

                card.removeClass('active');

                uploadBox.slideUp();

                fileInput.prop('disabled',true);
                fileInput.val('');

                card.find('.preview-box')
                    .addClass('d-none');

                card.find('img').attr('src','');
            }

        });

        $(document).on('change','.image-input',function(){

            let file = this.files[0];

            if(!file) return;

            let previewBox = $(this)
                .closest('.delivery-item')
                .find('.preview-box');

            let img = previewBox.find('img');

            let reader = new FileReader();

            reader.onload = function(e){

                img.attr('src',e.target.result);

                previewBox.removeClass('d-none');
            };

            reader.readAsDataURL(file);

        });

    }); // end ready
</script>
@endpush