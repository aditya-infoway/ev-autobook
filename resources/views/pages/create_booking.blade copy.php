@extends('layouts.app')
@section('title', 'Create Booking')

@php
$encryptedGroupId = Crypt::encryptString(34);
@endphp
@section('content')
<style>
    .hidden {
        display: none !important;
    }

    /* Add this in your <style> tag or external CSS */
    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        /* light yellow */
        border: 2px solid #e6e6e6 !important;
        /* yellow border */
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6);
        transition: all 0.2s ease;
    }

    .highlight-edit-row td {
        background-color: inherit !important;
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
<div class="page-wrapper bg-light-blue">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Create Booking</div>
            <a href="{{ route('booking') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="bookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-3">
                    <label class="form-label">Select Quotation No</label>
                    <select class="form-select select2" id="leadId" name="leadId">
                        <option value="">Select Quotation No</option>
                        @foreach($leadList as $lead)
                        <option value="{{ $lead->id }}"> {{ $lead->quotationNo }} ({{ $lead->customerName }} - {{ $lead->mobileNo }}) </option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Model</label>
                    <input type="text" class="form-control require-feild" name="modelName" id="modelName" placeholder="Model" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Variant</label>
                    <input type="text" class="form-control require-feild" name="variantName" id="variantName" placeholder="Variant" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Colour</label>
                    <input type="text" class="form-control require-feild" name="colourName" id="colourName" placeholder="Colour" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Customer Name</label>
                    <input type="text" class="form-control require-feild" name="customerName" id="customerName" placeholder="Customer Name" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Mobile No</label>
                    <input type="text" class="form-control require-feild" name="mobileNo" id="mobileNo" placeholder="Mobile No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">City</label>
                    <input type="text" class="form-control require-feild" name="cityName" id="cityName" placeholder="City" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Quotation Payment Type</label>
                    {{-- name hata diya: finance radio "paymentStatus" se clash ho raha tha --}}
                    <input type="text" class="form-control" id="quotationPaymentType" placeholder="Quotation Payment Type" readonly>
                </div>

            </div>

            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">
                <!-- Party Name with + Button -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">Party Name</label>
                        <label class="form-label fw-bold mb-0 text-end text-red" id="balanceLabel"></label>
                    </div>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select select2" name="useraccountId" id="useraccountId">
                                <option value="" data-left="Account Name" data-right="Balance">Select</option>
                            </select>
                        </div>

                        <div class="col-2 d-flex">
                            <a class="btn btn-outline-secondary" id="add-party-btn" data-bs-toggle="modal" data-bs-target="#create-account">+</a>
                        </div>
                    </div>
                    <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-8 col-md-6 col-sm-12">
                    <label class="form-label">Select Chassis No</label>
                    <select class="form-select select2" id="purchasedetailsId" name="purchasedetailsId">
                        <option value="">Select Chassis No</option>
                    </select>
                    <div id="add-purchasedetailsId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label">Chassis No</label>
                    <input type="text" class="form-control" id="chassisNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Battery No</label>
                    <input type="text" class="form-control" id="batteryNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Key No</label>
                    <input type="text" class="form-control" id="keyNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Motor No</label>
                    <input type="text" class="form-control" id="motorNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Charger No</label>
                    <input type="text" class="form-control" id="chargerNo" readonly>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-lg-3 mt-3">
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

            {{-- ===================== FINANCE SECTION ===================== --}}
            <div class="card card-body mt-3 d-none" id="financeDiv">
                <div class="row">
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Done By</label>
                        <select class="form-select select2" name="financeLedgerId" id="financeLedgerId">
                            <option value="">Select Finance</option>
                            @foreach($financeList as $finance)
                                <option value="{{ $finance->id }}">{{ $finance->accountName }}</option>
                            @endforeach
                        </select>
                        <div id="add-financeLedgerId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Scheme</label>
                        <select class="form-select select2" name="financeschemeId" id="financeschemeId">
                            <option value="">Select Finance Scheme</option>
                        </select>
                        <small id="schemeModeHint" class="text-muted"></small>
                        <div id="add-financeschemeId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Quotation Amount</label>
                        <input type="number" step="any" class="form-control" name="totalAmountFinance" id="totalAmountFinance" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Loan ROI</label>
                        <input type="number" step="any" class="form-control" name="loanROI" id="loanROI" placeholder="Loan ROI" readonly>
                        <div id="add-loanROI-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Amount</label>
                        <input type="number" step="any" class="form-control" name="financeAmount" id="financeAmount" placeholder="Enter Amount">
                        <div id="add-financeAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">EMI</label>
                        <input type="number" step="any" class="form-control" name="emiAmount" id="emiAmount" placeholder="EMI Amount" readonly>
                        <div id="add-emiAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Tenure (Months)</label>
                        <input type="number" step="any" class="form-control" name="tenureInMonth" id="tenureInMonth" placeholder="Tenure months" readonly>
                        <div id="add-tenureInMonth-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Processing Charge</label>
                        <input type="number" step="any" class="form-control" name="processingCharge" id="processingCharge" placeholder="Processing Charge" readonly>
                        <div id="add-processingCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Stamp Duty</label>
                        <input type="number" step="any" class="form-control" name="stampDuty" id="stampDuty" placeholder="Stamp Duty" readonly>
                        <div id="add-stampDuty-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Do Charge</label>
                        <input type="number" step="any" class="form-control" name="doCharge" id="doCharge" placeholder="Do Charge" readonly>
                        <div id="add-doCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Other Charge</label>
                        <input type="number" step="any" class="form-control" name="otherCharge" id="otherCharge" placeholder="Other Charge" readonly>
                        <div id="add-otherCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Margin Money (Down Payment)</label>
                        <input type="number" step="any" class="form-control" name="marginMoney" id="marginMoney" placeholder="Margin Money">
                        <div id="add-marginMoney-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Down Payment Received</label>
                        <input type="number" step="any" class="form-control" id="dpReceivedAmount" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Down Payment Pending</label>
                        <input type="number" step="any" class="form-control" id="dpPendingAmount" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Invoice Amount</label>
                        <input type="number" step="any" class="form-control" name="financeInvoiceAmount" id="financeInvoiceAmount" readonly>
                    </div>
                    <div class="col-lg-3 mb-3 d-none financePaymentStatusDiv">
                        <label class="form-label">Down Payment Status</label>
                        <div class="d-flex">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="paymentStatus" id="paymentStatusPending" value="Pending" checked>
                                <label class="form-check-label" for="paymentStatusPending">Pending</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentStatus" id="paymentStatusReceived" value="Received">
                                <label class="form-check-label" for="paymentStatusReceived">Received</label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cash / Bank split (sirf jab Received ho) --}}
                <div class="row d-none" id="financeCashBankPaymentDiv">
                    <div class="col-12 mb-2">
                        <span class="badge bg-warning text-dark">
                            Down Payment Pending: ₹ <span id="dpPendingBadge">0</span>
                        </span>
                        <small class="text-muted ms-2">Cash + Bank = Pending amount</small>
                    </div>
                    <div class="col-lg-6">
                        <div class="card card-body">
                            <div class="mb-3">
                                <label class="form-label">Cash Amount</label>
                                <input type="number" step="any" class="form-control" name="cashAmount" id="cashAmount" placeholder="Enter Cash Amount">
                            </div>
                            <div class="mb-3 d-none financePaymentDiv">
                                <label class="form-label">Select Account</label>
                                <select class="form-select" name="financeCashAccountId" id="financeCashAccountId">
                                    <option value="">Select Account</option>
                                </select>
                                <div id="add-financeCashAccountId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="mb-3 d-none financePaymentDiv">
                                <label class="form-label">Narration</label>
                                <input type="text" class="form-control" name="financeCashNarration" id="financeCashNarration" placeholder="Enter Narration">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card card-body">
                            <div class="mb-3">
                                <label class="form-label">Bank Amount</label>
                                <input type="number" step="any" class="form-control" name="bankAmount" id="bankAmount" placeholder="Enter Bank Amount">
                            </div>
                            <div class="mb-3 d-none financePaymentDiv">
                                <label class="form-label">Select Account</label>
                                <select class="form-select" name="financeBankAccountId" id="financeBankAccountId">
                                    <option value="">Select Account</option>
                                </select>
                                <div id="add-financeBankAccountId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="mb-3 d-none" id="financeModeDiv">
                                <label class="me-3 fw-bold">Mode:</label>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $m)
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="financeMode" value="{{ $m }}" {{ $m === 'NEFT' ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $m }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3 d-none" id="financeChequeNoDiv">
                                <label class="form-label">Cheque No.</label>
                                <input type="text" class="form-control" name="financeChequeNo" id="financeChequeNo" placeholder="Enter Cheque No">
                                <div id="add-financeChequeNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="mb-3 d-none" id="financeChequeDateDiv">
                                <label class="form-label">Cheque Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="financeChequeDate" id="financeChequeDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-financeChequeDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="mb-3 d-none" id="financeChequeClearDateDiv">
                                <label class="form-label">Cheque Clear Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="financeChequeClearDate" id="financeChequeClearDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-financeChequeClearDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="mb-3 d-none financePaymentDiv">
                                <label class="form-label">Narration</label>
                                <input type="text" class="form-control" name="financeBankNarration" id="financeBankNarration" placeholder="Enter Narration">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-body mt-3 d-none" id="cashDiv">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="cashDate" id="cashDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-date-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Select Cash Account</label>
                        <select class="form-select" name="cashAccountId" id="cashAccountId">
                            <option value="">Select Cash Account</option>
                        </select>
                        <div id="add-cashAccountId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Quotation Amount</label>
                        <input type="number" class="form-control" name="cashQuotationAmount" id="cashQuotationAmount" placeholder="Enter Quotation Amount" readonly>
                        <div id="add-cashQuotationAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Paid Amount</label>
                        <input type="number" class="form-control" name="cashPaidAmount" id="cashPaidAmount" placeholder="Enter Paid Amount">
                        <div id="add-cashPaidAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Pending Amount</label>
                        <input type="number" class="form-control" name="cashPendingAmount" id="cashPendingAmount" placeholder="Enter Pending Amount">
                        <div id="add-cashPendingAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Narration</label>
                        <textarea class="form-control" name="cashNarration" id="cashNarration" placeholder="Enter Narration"></textarea>
                        <div id="add-cashNarration-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
                <div class="row justify-content-end mt-3">
                    <div class="col-lg-3 d-flex justify-content-end">
                        <button type="button" id="saveCashPaymentBtn" class="btn btn-primary px-4">Save</button>
                    </div>
                </div>
            </div>

            <div class="card card-body mt-3 d-none" id="bankDiv">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="bankDate" id="bankDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-date-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Select Bank Account</label>
                        <select class="form-select" name="bankAccountId" id="bankAccountId">
                            <option value="">Select Bank Account</option>
                        </select>
                        <div id="add-bankAccountId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Quotation Amount</label>
                        <input type="number" class="form-control" name="bankQuotationAmount" id="bankQuotationAmount" placeholder="Enter Quotation Amount" readonly>
                        <div id="add-bankQuotationAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Paid Amount</label>
                        <input type="number" class="form-control" name="bankPaidAmount" id="bankPaidAmount" placeholder="Enter Paid Amount">
                        <div id="add-bankPaidAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Pending Amount</label>
                        <input type="number" class="form-control" name="bankPendingAmount" id="bankPendingAmount" placeholder="Enter Pending Amount">
                        <div id="add-bankPendingAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="me-3 fw-bold">Mode:</label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="NEFT" checked>
                                <label class="form-check-label">NEFT</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="RTGS">
                                <label class="form-check-label">RTGS</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="IMPS">
                                <label class="form-check-label">IMPS</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="CHEQUE">
                                <label class="form-check-label">CHEQUE</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="UPI">
                                <label class="form-check-label">UPI</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 d-none" id="chequeNoDiv">
                        <label class="form-label">Cheque No.</label>
                        <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                        <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-md-3 mb-3 d-none" id="chequeDateDiv">
                        <label class="form-label">Cheque Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-md-3 mb-3 d-none" id="chequeClearDateDiv">
                        <label class="form-label">Cheque Clear Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Payment Proof</label>
                        <input type="file" class="form-control" name="paymentProof" id="paymentProof" accept="image/*,application/pdf">
                        <div class="account-image-preview-wrapper mt-2 d-none" id="paymentProofWrapper">
                            <img id="view_paymentProof" class="account-preview-img d-none" style="max-width:100%; max-height:120px; border-radius:6px;">
                            <a id="view_paymentProof_pdf" href="#" target="_blank" class="account-preview-pdf-box d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF</span>
                            </a>
                        </div>
                        <div id="add-paymentProof-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Narration</label>
                        <textarea class="form-control" name="bankNarration" id="bankNarration" placeholder="Enter Narration"></textarea>
                        <div id="add-bankNarration-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
                <div class="row justify-content-end mt-3">
                    <div class="col-lg-3 d-flex justify-content-end">
                        <button type="button" id="saveBankPaymentBtn" class="btn btn-primary px-4">Save</button>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title mb-0">Payment History</div>
            </div>

            <div class="card-body p-0 purchase-entry">
                <div class="table-responsive custom-table-container" style="height: 400px;">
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

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="leadSaveBtn" class="btn btn-primary px-4">Confirm Booking</button>
                </div>
            </div>

        </form>

    </div>

    <!-- create account -->
    <div class="modal fade" id="create-account">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Create Account</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addCreateAccountForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="groupId" id="groupId" value="31">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Account Name</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Enter Account Name" name="accountName" id="accountName">
                                <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Mobile</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Mobile" name="mobileNo" id="mobileNo">
                                <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Email" name="email" id="email">
                                <div id="add-email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Country</label>
                                <select class="form-select dark-border select2" id="countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}"
                                        @if(old('countryId', $usercompany->countryId ?? '') == $country->id) selected @endif>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div id="add-countryId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">State</label>
                                <select class="form-select dark-border select2" id="stateId" name="stateId">
                                    <option value="">Select State</option>
                                </select>
                                <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">City</label>
                                <select class="form-select dark-border select2" name="cityId" id="cityId">
                                    <option value="">Select City</option>
                                </select>
                                <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Enter Address" name="address1" id="address1">
                                <div id="add-address1-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Pincode</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Pincode" name="pincode" id="pincode">
                                <div id="add-pincode-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-6">
                            <label class="form-label fw-bold">Type</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="type" id="typeB2C" value="B2C" checked>
                                    <label class="form-check-label" for="typeB2C">B2C</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="type" id="typeB2B" value="B2B">
                                    <label class="form-check-label" for="typeB2B">B2B</label>
                                </div>
                            </div>
                            <div id="add-type-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6 col-sm-12 d-none" id="gstNoWrapper">
                            <label class="form-label fw-bold">GST No.</label>
                            <div class="input-group">
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="GST Number" name="GSTNo" id="GSTNo">
                                <button type="button" class="btn btn-outline-success">Verify</button>
                            </div>
                            <div id="add-GSTNo-error" class="invalid-feedback d-none"></div>
                        </div>

                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-toggle="modal" data-bs-target="#add-lead">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addCreateAccountSubmitBtn">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Payment Modal -->
    <div class="modal fade" id="edit-payment" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Payment</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editPaymentForm" autocomplete="off">
                    @csrf
                    <input type="hidden" name="paymentId" id="editPaymentId">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="date" id="editPaymentDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="edit-date-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Amount</label>
                                <input type="number" class="form-control" name="amount" id="editPaymentAmount" placeholder="Enter Amount" min="1" step="any">
                                <div id="edit-amount-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="editPaymentSubmitBtn">Update Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @endsection

    @push('scripts')

    <script>
        $(function() {

            // Get today’s date
            const d = new Date();
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();

            // Format for HTML date input (DD-MM-YYYY)
            const today = `${day}-${month}-${year}`;

            // Set value to input with id="date"
            $('#cashDate').val(today);
            $('#bankDate').val(today);

            let alreadyPaidTotal = 0; 

            $('#leadId').on('change', function() {
                const leadId = $(this).val();
                if (!leadId) return;

                $.ajax({
                    url: "/get-quotation-data/" + leadId,
                    type: "GET",
                    success: function(res) {

                        $('#modelName').val(res.data.modelName);
                        $('#variantName').val(res.data.variantName);
                        $('#colourName').val(res.data.colourName);
                        $('#customerName').val(res.data.customerName);
                        $('#mobileNo').val(res.data.mobileNo);
                        $('#panNo').val(res.data.panNo);
                        $('#aadharCardNo').val(res.data.aadharCardNo);
                        $('#cityName').val(res.data.cityName);
                        $('#totalAmount').val(res.data.totalAmount);
                        $('#totalAmountFinance').val(res.data.totalAmount);
                        $('#cashQuotationAmount').val(res.data.totalAmount);
                        $('#bankQuotationAmount').val(res.data.totalAmount);
                        $('#quotationPaymentType').val(res.data.paymentType);

                        resetFinanceSection();
                        $('#paymentType').val(res.data.paymentType).trigger('change');

                        // Quotation me jo Finance Done By select tha wo auto select ho jaye
                        if (res.data.paymentType === 'FINANCE' && Number(res.data.financeLedgerId) > 0) {
                            $('#financeLedgerId').val(res.data.financeLedgerId).trigger('change');
                        }

                        // ===== Populate Chassis Dropdown =====
                        let list = res.purchasedetailsList;

                        let $dropdown = $('#purchasedetailsId');
                        $dropdown.empty();
                        $dropdown.append('<option value="">Select Chassis No</option>');

                        if (list && list.length > 0) {
                            $.each(list, function (i, item) {
                                $dropdown.append(`
                                    <option 
                                        value="${item.id}"
                                        data-chassis="${item.chassisNo}"
                                        data-battery="${item.batteryNo}"
                                        data-key="${item.keyNo}"
                                        data-motor="${item.motorNo}"
                                        data-charger="${item.chargerNo}"
                                        data-date="${formatDate(item.inWardDate)}"
                                    >
                                        ${item.chassisNo}
                                    </option>
                                `);
                            });
                        } else {
                            $dropdown.append('<option value="">No Chassis Available</option>');
                        }

                        // refresh select2
                        $dropdown.trigger('change');

                        initPaymentTable(leadId);
                    }
                });
            });

            function formatDate(dateStr){
                if(!dateStr) return '';
                let date = new Date(dateStr);
                let day = String(date.getDate()).padStart(2, '0');
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let year = date.getFullYear();
                return day + '-' + month + '-' + year;
            }

            function formatOption(option) {
                if (!option.id) return option.text;

                const $original = $('#purchasedetailsId option[value="' + option.id + '"]');
                if (!$original.length) return option.text;

                const chassis = $original.attr('data-chassis') || '';
                const battery = $original.attr('data-battery') || '';
                const key     = $original.attr('data-key') || '';
                const motor   = $original.attr('data-motor') || '';
                const charger = $original.attr('data-charger') || '';
                const date    = $original.attr('data-date') || '';

                // system/empty items skip
                if (!chassis && !battery && !key && !motor && !charger && !date) {
                    return option.text;
                }

                let daysDiff = '';
                if (date) {
                    const parts = date.split('-'); // [dd, mm, yyyy]
                    if (parts.length === 3) {
                        const inwardDate = new Date(parts[2], parts[1] - 1, parts[0]);
                        const today = new Date();
                        inwardDate.setHours(0,0,0,0);
                        today.setHours(0,0,0,0);
                        const diffTime = today - inwardDate;
                        daysDiff = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                    }
                }

                return `
                <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    padding:8px 10px;
                    border-radius:8px;
                ">
                    <div>
                        <div style="font-weight:600; font-size:14px;">
                            Chassis No : ${chassis} <br>
                            Battery No : ${battery} <br>
                            Key No : ${key} <br>
                            Motor No : ${motor} <br>
                            Charger No : ${charger}
                        </div>
                    </div>

                    <div>
                        <div style="font-weight:600;">Inward Date :
                            <span style="
                                font-size:11px;
                                background:#f1f3f5;
                                padding:4px 8px;
                                border-radius:6px;
                                color:#555;
                                white-space:nowrap;
                            ">
                                ${date}
                            </span>
                        </div>
                        <div style="font-weight:600; margin-top:5px;">
                            Days :
                            <span style="
                                font-size:11px;
                                background:#f1f3f5;
                                padding:4px 8px;
                                border-radius:6px;
                                color:#555;
                                white-space:nowrap;
                            ">${daysDiff}</span>
                        </div>
                    </div>
                </div>
                `;
            }

            function formatSelection(option) {
                if (!option.id) return option.text;

                const $original = $('#purchasedetailsId option[value="' + option.id + '"]');
                if (!$original.length) return option.text;

                return $original.attr('data-chassis') || option.text;
            }

            // select2 init
            $('#purchasedetailsId').select2({
                placeholder: "Select Chassis No",
                width: '100%',
                templateResult: formatOption,
                templateSelection: formatSelection,
                escapeMarkup: function (markup) { return markup; }
            });

            $('#purchasedetailsId').on('change', function () {

                let selected = $(this).find(':selected');

                $('#chassisNo').val(selected.data('chassis') || '');
                $('#batteryNo').val(selected.data('battery') || '');
                $('#keyNo').val(selected.data('key') || '');
                $('#motorNo').val(selected.data('motor') || '');
                $('#chargerNo').val(selected.data('charger') || '');

            });

            $('#paymentType').on('change', function () {
                const type = $(this).val();

                if (type === 'FINANCE') {
                    $('#financeDiv').removeClass('d-none');
                    $('#cashDiv, #bankDiv').addClass('d-none');
                    return;
                }

                resetFinanceSection();

                if (type === 'CASH') {
                    getAccount('CASH');
                    $('#cashDiv').removeClass('d-none');
                    $('#bankDiv').addClass('d-none');
                } else if (type === 'BANK') {
                    getAccount('BANK');
                    $('#cashDiv').addClass('d-none');
                    $('#bankDiv').removeClass('d-none');
                } else {
                    $('#cashDiv, #bankDiv').addClass('d-none');
                }
            });

            // =====================================================
            //  FINANCE (CREATE BOOKING)
            // =====================================================
            const FINANCE_SCHEME_FIELDS = ['loanROI', 'processingCharge', 'stampDuty', 'doCharge', 'otherCharge', 'tenureInMonth'];
            const FINANCE_ALL_FIELDS    = FINANCE_SCHEME_FIELDS.concat(
                ['marginMoney', 'financeAmount', 'emiAmount', 'financeInvoiceAmount', 'dpReceivedAmount', 'dpPendingAmount']
            );
            let financeMode = '';   // 'auto' | 'manual' | ''
            const r2 = n => Math.round(n * 100) / 100;

            // auto -> readonly | manual -> ROI, charges, TENURE, EMI sab editable
            function setFinanceFieldsMode(mode) {
                financeMode = mode;
                const isManual = (mode === 'manual');
                FINANCE_SCHEME_FIELDS.forEach(id => $('#' + id).prop('readonly', !isManual));
                $('#emiAmount').prop('readonly', !isManual);
                $('#schemeModeHint').text(
                    mode === 'manual' ? 'Manual scheme: please enter tenure, EMI and other values.' :
                    mode === 'auto'   ? 'Values are set automatically from the scheme.' : ''
                );
            }

            // Manual me EMI auto calculate NAHI hoga
            function recalcEmi() {
                if (financeMode === 'manual') return;
                const fa     = parseFloat($('#financeAmount').val()) || 0;
                const tenure = parseFloat($('#tenureInMonth').val()) || 0;
                $('#emiAmount').val((fa > 0 && tenure > 0) ? Math.ceil(fa / tenure) : '');
            }

            function calculateFinanceInvoiceAmount() {
                const total = parseFloat($('#totalAmountFinance').val()) || 0;
                const sum = ['processingCharge', 'stampDuty', 'doCharge', 'otherCharge']
                    .reduce((s, id) => s + (parseFloat($('#' + id).val()) || 0), 0);
                $('#financeInvoiceAmount').val((total + sum).toFixed(2));
            }

            function calculateFinanceValues(type) {
                const total = parseFloat($('#totalAmountFinance').val()) || 0;

                if (type === 'margin') {
                    let margin = parseFloat($('#marginMoney').val()) || 0;
                    if (margin > total) { margin = total; $('#marginMoney').val(margin); }
                    $('#financeAmount').val((total - margin).toFixed(2));
                } else if (type === 'finance') {
                    let fa = parseFloat($('#financeAmount').val()) || 0;
                    if (fa > total) { fa = total; $('#financeAmount').val(fa); }
                    $('#marginMoney').val((total - fa).toFixed(2));
                } else {
                    $('#financeAmount').val(total.toFixed(2));
                    $('#marginMoney').val(0);
                }
                recalcEmi();
            }

            function loadFinanceScheme(ledgerId) {
                const empty = '<option value="">Select Finance Scheme</option>';
                if (!ledgerId) {
                    $('#financeschemeId').html(empty).trigger('change');
                    return;
                }
                $.getJSON("{{ route('finance-scheme.list') }}?financeLedgerId=" + ledgerId)
                    .done(function (res) {
                        let html = empty;
                        res.forEach(f => { html += `<option value="${f.id}">${f.schemeName}</option>`; });
                        $('#financeschemeId').html(html).trigger('change');
                    })
                    .fail(function () {
                        $('#financeschemeId').html(empty).trigger('change');
                    });
            }

            $('#financeLedgerId').on('change', function () {
                loadFinanceScheme($(this).val());
            });

            $('#financeschemeId').on('change', function () {
                const id = $(this).val();

                if (!id) {
                    setFinanceFieldsMode('');
                    FINANCE_SCHEME_FIELDS.forEach(f => $('#' + f).val(''));
                    $('#emiAmount').val('');
                    calculateFinanceInvoiceAmount();
                    updateDownPaymentUi();
                    return;
                }

                $.get('/get-finance-scheme/' + id, function (res) {
                    const d    = res.data || {};
                    const mode = (d.valueType === 'manual') ? 'manual' : 'auto';

                    setFinanceFieldsMode(mode);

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
                });
            });

            $('#processingCharge, #stampDuty, #doCharge, #otherCharge').on('input', calculateFinanceInvoiceAmount);
            $('#tenureInMonth').on('input', recalcEmi);          // manual me recalcEmi khud return kar deta hai

            $('#marginMoney').on('input', function () {
                calculateFinanceValues('margin');
                updateDownPaymentUi();
            });
            $('#financeAmount').on('input', function () {
                calculateFinanceValues('finance');
                updateDownPaymentUi();
            });

            // ---------- Down payment (Received / Pending) ----------
            function getDpPending() {
                const margin = parseFloat($('#marginMoney').val()) || 0;
                return Math.max(r2(margin - alreadyPaidTotal), 0);
            }

            // Received / Pending fields + badge update karta hai, pending return karta hai
            function refreshDownPayment() {
                const margin   = parseFloat($('#marginMoney').val()) || 0;
                const pending  = getDpPending();
                const received = r2(Math.min(alreadyPaidTotal, margin));

                $('#dpReceivedAmount').val(margin > 0 ? received.toFixed(2) : '');
                $('#dpPendingAmount').val(margin > 0 ? pending.toFixed(2) : '');
                $('#dpPendingBadge').text(pending.toLocaleString('en-IN'));
                return pending;
            }

            function fillDownSplit(pending) {
                $('#cashAmount').val(pending);
                $('#bankAmount').val(0);
                toggleCashFields(pending);
                toggleBankFields(0);
            }

            function updateDownPaymentUi() {
                const pending = refreshDownPayment();

                if (pending > 0) {
                    $('.financePaymentStatusDiv').removeClass('d-none');
                    if ($('input[name="paymentStatus"]:checked').val() === 'Received') {
                        fillDownSplit(pending);
                    }
                } else {
                    // margin 0 ho ya poora received ho chuka ho -> status choose karne ki zarurat nahi
                    $('.financePaymentStatusDiv').addClass('d-none');
                    $('input[name="paymentStatus"][value="Pending"]').prop('checked', true).trigger('change');
                }
            }

            $('input[name="paymentStatus"]').on('change', function () {
                if ($(this).val() === 'Received') {
                    $('#financeCashBankPaymentDiv').removeClass('d-none');
                    fillDownSplit(getDpPending());
                } else {
                    $('#financeCashBankPaymentDiv').addClass('d-none');
                    $('.financePaymentDiv, #financeModeDiv, #financeChequeNoDiv, #financeChequeDateDiv, #financeChequeClearDateDiv').addClass('d-none');
                    $('#cashAmount, #bankAmount').val('');
                    $('#financeCashAccountId, #financeCashNarration, #financeBankAccountId, #financeBankNarration').val('');
                }
            });

            // Cash + Bank = PENDING (margin nahi)
            $('#cashAmount').on('input', function () {
                const pending = getDpPending();
                const raw     = parseFloat($(this).val()) || 0;
                const cash    = Math.min(Math.max(raw, 0), pending);
                if (cash !== raw) $(this).val(cash);
                const bank = r2(pending - cash);
                $('#bankAmount').val(bank);
                toggleCashFields(cash);
                toggleBankFields(bank);
            });

            $('#bankAmount').on('input', function () {
                const pending = getDpPending();
                const raw     = parseFloat($(this).val()) || 0;
                const bank    = Math.min(Math.max(raw, 0), pending);
                if (bank !== raw) $(this).val(bank);
                const cash = r2(pending - bank);
                $('#cashAmount').val(cash);
                toggleCashFields(cash);
                toggleBankFields(bank);
            });

            function toggleCashFields(cash) {
                const $boxes = $('#financeCashAccountId, #financeCashNarration').closest('.financePaymentDiv');
                if (cash > 0) {
                    $boxes.removeClass('d-none');
                } else {
                    $boxes.addClass('d-none');
                    $('#financeCashAccountId, #financeCashNarration').val('');
                }
            }

            function toggleBankFields(bank) {
                const $boxes = $('#financeBankAccountId, #financeBankNarration').closest('.financePaymentDiv');
                if (bank > 0) {
                    $boxes.removeClass('d-none');
                    $('#financeModeDiv').removeClass('d-none');
                    $('#financeChequeNoDiv, #financeChequeDateDiv, #financeChequeClearDateDiv')
                        .toggleClass('d-none', $('input[name="financeMode"]:checked').val() !== 'CHEQUE');
                } else {
                    $boxes.addClass('d-none');
                    $('#financeModeDiv, #financeChequeNoDiv, #financeChequeDateDiv, #financeChequeClearDateDiv').addClass('d-none');
                    $('#financeBankAccountId').val('');
                }
            }

            $('input[name="financeMode"]').on('change', function () {
                const bank = parseFloat($('#bankAmount').val()) || 0;
                $('#financeChequeNoDiv, #financeChequeDateDiv, #financeChequeClearDateDiv')
                    .toggleClass('d-none', !($(this).val() === 'CHEQUE' && bank > 0));
            });

            function loadFinanceAccounts(groupId, $select) {
                $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
                    .done(function (list) {
                        $select.html('<option value="">Select Account</option>');
                        (list || []).forEach(c => $select.append(`<option value="${c.id}">${c.accountName}</option>`));
                    })
                    .fail(function () { toastr.error('Failed to load account'); });
            }
            loadFinanceAccounts(4, $('#financeCashAccountId'));   // Cash group
            loadFinanceAccounts(1, $('#financeBankAccountId'));   // Bank group

            // ---------- Reset ----------
            function resetFinanceSection() {
                $('#financeDiv').addClass('d-none');
                $('#financeLedgerId').val('').trigger('change');
                FINANCE_ALL_FIELDS.forEach(id => $('#' + id).val(''));
                setFinanceFieldsMode('');
                $('input[name="paymentStatus"][value="Pending"]').prop('checked', true).trigger('change');
                $('.financePaymentStatusDiv').addClass('d-none');
            }

            // ===============================
            // CASH AUTO PENDING CALCULATION
            // ===============================
            $('#cashPaidAmount').on('input', function() {
                recalcPendingAmounts();
            });

            // ===============================
            // BANK AUTO PENDING CALCULATION
            // ===============================
            $('#bankPaidAmount').on('input', function() {
                recalcPendingAmounts();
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

            // B2C / B2B ke according GST field show/hide
            function toggleGSTField() {
                const selectedType = $('input[name="type"]:checked').val();

                if (selectedType === 'B2B') {
                    $('#gstNoWrapper').removeClass('d-none');
                } else {
                    $('#gstNoWrapper').addClass('d-none');

                    // Hide hone par GST validation error bhi clear karein
                    $('#GSTNo')
                        .removeClass('is-invalid is-valid');

                    $('#add-GSTNo-error')
                        .addClass('d-none')
                        .text('');
                }
            }

            // Page load par bhi check karein (Create aur Edit dono)
            toggleGSTField();

            // Radio button change hone par
            $('input[name="type"]').on('change', function () {
                toggleGSTField();
            });

            getCustomerAccount();
            
            function getCustomerAccount() {
                $.ajax({
                    url: "{{ route('create-account.customer-list') }}",
                    method: 'GET',
                    dataType: 'json'
                }).done(function(account) {
                    let html = '<option value="">Select party</option>';
                    account.forEach(function(ac) {
                        html += `<option value="${ac.id}">${ac.accountName}</option>`;
                    });
                    $('#useraccountId').html(html).trigger('change.select2');

                }).fail(function() {
                    console.error("Failed to load states.");
                    $('#useraccountId').html('<option value="">Select party</option>').trigger('change.select2');
                });
            }

            let ACCOUNT_OPTIONS = []; // array of {id, accountName} 
            function getAccount(paymentMode) {

                let groupId = '';
                let addSel = null;

                if (paymentMode === 'BANK') {
                    groupId = 1;
                    addSel = $('#bankAccountId');
                } else {
                    groupId = 4;
                    addSel = $('#cashAccountId');
                }

                // check select exists
                if (addSel.length === 0) {
                    console.log('Select box not found');
                    return;
                }

                $.ajax({
                    url: "{{ url('create-account/group-account-list') }}/" + groupId,
                    type: "GET",
                    dataType: "json",
                    success: function(list) {

                        ACCOUNT_OPTIONS = list || [];

                        addSel.html('<option value="">Select Account</option>');

                        $.each(ACCOUNT_OPTIONS, function(index, c) {

                            addSel.append(
                                `<option value="${c.id}">${c.accountName}</option>`
                            );

                        });

                        // refresh if select2 used
                        addSel.trigger('change');
                    },
                    error: function() {
                        toastr.error('Failed to load account');
                    }
                });
            }

            // ===============================
            // PAYMENT HISTORY - SIMPLE TABLE
            // ===============================
            function initPaymentTable(leadId) {
                if (!leadId) return;

                const tbody = $('#paymentDetailsTable tbody');
                tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

                $.ajax({
                    url: "{{ route('booking.payment-history') }}",
                    type: "GET",
                    data: { leadId: leadId },
                    success: function(res) {
                        tbody.empty();

                        alreadyPaidTotal = 0; // reset

                        if (!res.data || res.data.length === 0) {
                            tbody.html(`<tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>`);
                            recalcPendingAmounts(); // 👈 table empty hone par bhi recalc karo
                            updateDownPaymentUi();
                            return;
                        }

                        $.each(res.data, function(index, row) {

                            let proofHtml = '-';
                            if (row.paymentProof) {
                                proofHtml = `<a href="/${row.paymentProof}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-eye"></i> View
                                            </a>`;
                            }

                            let rowAmount = parseFloat(row.amount) || 0;
                            alreadyPaidTotal += rowAmount; // 👈 sum karo

                            let amount = row.amount ? parseFloat(row.amount).toLocaleString('en-IN') : '0';

                            const enc = row.encrypted_id;
                            const voucherPreviewUrl = "{{ route('voucher.preview', ':id') }}";
                            const url = voucherPreviewUrl.replace(':id', enc);

                            const isPending = row.verifyStatus === 'Pending';

                            const editBtn = isPending
                                ? `<a class="p-2 edit-payment-btn" href="javascript:void(0)" data-id="${enc}" title="Edit">
                                        <i class="ti ti-edit fs-20"></i>
                                </a>`
                                : `<a class="p-2 disabled" href="javascript:void(0)" style="pointer-events:none; opacity:0.4; cursor:not-allowed;" title="Verified payment can't be edited">
                                        <i class="ti ti-edit fs-20"></i>
                                </a>`;

                            const tr = `<tr>
                                <td>${index + 1}</td>
                                <td>${row.date ?? '-'}</td>
                                <td>${row.unicode ?? '-'}</td>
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
                                <td>
                                    <div class="edit-delete-action">
                                        ${editBtn}
                                        <a class="p-2 print-btn" href="${url}" target="_blank">
                                            <i class="fa-solid fa-print fs-20"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>`;

                            tbody.append(tr);
                        });

                        recalcPendingAmounts(); // 👈 table load hone ke baad turant pending amount update karo
                        updateDownPaymentUi();
                    },
                    error: function() {
                        tbody.html('<tr><td colspan="16" class="text-center text-danger">Failed to load payment history.</td></tr>');
                    }
                });
            }

            function recalcPendingAmounts() {

                // ---- CASH ----
                let cashQuotationAmount = parseFloat($('#cashQuotationAmount').val()) || 0;
                let cashPaidAmount = parseFloat($('#cashPaidAmount').val()) || 0;

                let cashPending = cashQuotationAmount - (alreadyPaidTotal + cashPaidAmount);
                if (cashPending < 0) cashPending = 0;
                $('#cashPendingAmount').val(cashPending);

                // ---- BANK ----
                let bankQuotationAmount = parseFloat($('#bankQuotationAmount').val()) || 0;
                let bankPaidAmount = parseFloat($('#bankPaidAmount').val()) || 0;

                let bankPending = bankQuotationAmount - (alreadyPaidTotal + bankPaidAmount);
                if (bankPending < 0) bankPending = 0;
                $('#bankPendingAmount').val(bankPending);
            }

            // ===============================
            // CASH PAYMENT — SAVE
            // ===============================
            $('#saveCashPaymentBtn').on('click', function() {

                // Basic validation
                if (!$('#leadId').val()) {
                    toastr.error('Please select Quotation No first.');
                    return;
                }
                if (!$('#cashDate').val()) {
                    toastr.error('Please select Date.');
                    return;
                }
                if (!$('#useraccountId').val()) {
                    toastr.error('Please select Party Name.');
                    return;
                }
                if (!$('#cashAccountId').val()) {
                    toastr.error('Please select Cash Account.');
                    return;
                }
                if (!$('#cashPaidAmount').val() || parseFloat($('#cashPaidAmount').val()) <= 0) {
                    toastr.error('Please enter valid Paid Amount.');
                    return;
                }

                const fd = new FormData();
                fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
                fd.append('cashDate', $('#cashDate').val());
                fd.append('leadId', $('#leadId').val());
                fd.append('useraccountId', $('#useraccountId').val());
                fd.append('paymentType', 'CASH');
                fd.append('cashAccountId', $('#cashAccountId').val());
                fd.append('cashPaidAmount', $('#cashPaidAmount').val());
                fd.append('cashNarration', $('#cashNarration').val());

                $('#saveCashPaymentBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ route('booking.save-payment') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res?.success) {
                            toastr.success(res.success);
                        }

                        // Sirf cash section clear karo
                        $('#cashAccountId').val('').trigger('change');
                        $('#cashPaidAmount').val('');
                        $('#cashPendingAmount').val('');
                        $('#cashNarration').val('');
                        $('#cashQuotationAmount').val($('#cashQuotationAmount').val()); // amount rakho ya clear karo

                        initPaymentTable($('#leadId').val());
                    },
                    error: function(xhr) {
                        toastr.error('Payment save failed. Please try again.');
                    },
                    complete: function() {
                        $('#saveCashPaymentBtn').prop('disabled', false).html('<i class="ti ti-device-floppy"></i> Save Payment');
                    }
                });
            });

            // ===============================
            // BANK PAYMENT — SAVE
            // ===============================
            $('#saveBankPaymentBtn').on('click', function() {

                // Basic validation
                if (!$('#leadId').val()) {
                    toastr.error('Please select Quotation No first.');
                    return;
                }
                if (!$('#bankDate').val()) {
                    toastr.error('Please select Date.');
                    return;
                }
                if (!$('#useraccountId').val()) {
                    toastr.error('Please select Party Name.');
                    return;
                }
                if (!$('#bankAccountId').val()) {
                    toastr.error('Please select Bank Account.');
                    return;
                }
                if (!$('#bankPaidAmount').val() || parseFloat($('#bankPaidAmount').val()) <= 0) {
                    toastr.error('Please enter valid Paid Amount.');
                    return;
                }

                const mode = $('input[name="mode"]:checked').val();
                if (mode === 'CHEQUE') {
                    if (!$('#chequeNo').val()) {
                        toastr.error('Please enter Cheque No.');
                        return;
                    }
                    if (!$('#chequeDate').val()) {
                        toastr.error('Please enter Cheque Date.');
                        return;
                    }
                    if (!$('#chequeClearDate').val()) {
                        toastr.error('Please enter Cheque Clear Date.');
                        return;
                    }
                }

                const fd = new FormData();
                fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
                fd.append('leadId', $('#leadId').val());
                fd.append('bankDate', $('#bankDate').val());
                fd.append('useraccountId', $('#useraccountId').val());
                fd.append('paymentType', 'BANK');
                fd.append('bankAccountId', $('#bankAccountId').val());
                fd.append('bankPaidAmount', $('#bankPaidAmount').val());
                fd.append('bankNarration', $('#bankNarration').val());
                fd.append('mode', mode);
                fd.append('chequeNo', $('#chequeNo').val());
                fd.append('chequeDate', $('#chequeDate').val());
                fd.append('chequeClearDate', $('#chequeClearDate').val());

                // Payment proof file (image OR pdf)
                const proofFile = $('#paymentProof')[0].files[0];
                if (proofFile) {
                    fd.append('paymentProof', proofFile);
                }

                $('#saveBankPaymentBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ route('booking.save-payment') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res?.success) {
                            toastr.success(res.success);
                        }

                        // Sirf bank section clear karo
                        $('#bankAccountId').val('').trigger('change');
                        $('#bankPaidAmount').val('');
                        $('#bankPendingAmount').val('');
                        $('#bankNarration').val('');
                        $('#paymentProof').val('');
                        $('#paymentProofWrapper').addClass('d-none');
                        $('#view_paymentProof').attr('src', '').addClass('d-none');
                        $('#view_paymentProof_pdf').attr('href', '#').addClass('d-none');
                        $('#chequeNo').val('');
                        $('#chequeDate').val('');
                        $('#chequeClearDate').val('');
                        // Mode NEFT reset
                        $('input[name="mode"][value="NEFT"]').prop('checked', true).trigger('change');

                        // Table refresh after payment save
                        initPaymentTable($('#leadId').val());
                    },
                    error: function(xhr) {
                        toastr.error('Payment save failed. Please try again.');
                    },
                    complete: function() {
                        $('#saveBankPaymentBtn').prop('disabled', false).html('<i class="ti ti-device-floppy"></i> Save Payment');
                    }
                });
            });

            // Add validation
            $('#bookingForm').validate({
                rules: {
                    leadId: {
                        required: true
                    },
                    useraccountId: {
                        required: true
                    },
                    paymentType: {
                        required: true
                    },
                    financeLedgerId:   { required: true },
                    financeschemeId:   { required: true },
                    loanROI:           { required: true, number: true, min: 0 },
                    processingCharge:  { required: true, number: true, min: 0 },
                    stampDuty:         { required: true, number: true, min: 0 },
                    doCharge:          { required: true, number: true, min: 0 },
                    otherCharge:       { required: true, number: true, min: 0 },
                    tenureInMonth:     { required: true, number: true, min: 1 },
                    marginMoney:       { required: true, number: true, min: 0 },
                    financeAmount:     { required: true, number: true, min: 1 },
                    emiAmount:         { required: true, number: true, min: 1 },
                    financeCashAccountId:   { required: true },
                    financeBankAccountId:   { required: true },
                    financeChequeNo:        { required: true },
                    financeChequeDate:      { required: true },
                    financeChequeClearDate: { required: true },
                },
                messages: {
                    leadId: {
                        required: "Please select lead no"
                    },
                    useraccountId: {
                        required: "Please select party"
                    },
                    paymentType: {
                        required: "Please select payment type"
                    },
                    financeLedgerId:   { required: 'Please select finance' },
                    financeschemeId:   { required: 'Please select finance scheme' },
                    loanROI:           { required: 'Please enter loan ROI', number: 'Numbers only' },
                    processingCharge:  { required: 'Please enter processing charge', number: 'Numbers only' },
                    stampDuty:         { required: 'Please enter stamp duty', number: 'Numbers only' },
                    doCharge:          { required: 'Please enter do charge', number: 'Numbers only' },
                    otherCharge:       { required: 'Please enter other charge', number: 'Numbers only' },
                    tenureInMonth:     { required: 'Please enter tenure', number: 'Numbers only', min: 'Tenure must be at least 1' },
                    marginMoney:       { required: 'Please enter margin money', number: 'Numbers only' },
                    financeAmount:     { required: 'Please enter finance amount', number: 'Numbers only', min: 'Finance amount must be greater than 0' },
                    emiAmount:         { required: 'Please enter EMI amount', number: 'Numbers only', min: 'EMI must be greater than 0' },
                    financeCashAccountId:   { required: 'Please select account' },
                    financeBankAccountId:   { required: 'Please select account' },
                    financeChequeNo:        { required: 'Please enter cheque no' },
                    financeChequeDate:      { required: 'Please select cheque date' },
                    financeChequeClearDate: { required: 'Please select cheque clear date' },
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
                        url: "{{ route('booking.store') }}",
                        method: 'POST',
                        data: fd,
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            $('#leadSaveBtn').prop('disabled', true);
                        },
                        success: function(res) {

                            // Reset all forms
                            form.reset();

                            // Clear validation
                            $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                            if (res?.success) {
                                toastr.success(res.success);
                            } else {
                                toastr.success("Data saved successfully.");
                            }

                            setTimeout(function() {
                                window.location.href = "{{ route('booking') }}";
                            }, 700);
                        },

                        error: function (xhr) {

                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.message) {

                                window.toastr?.error(xhr.responseJSON.message) 
                                    || alert(xhr.responseJSON.message);

                                return;
                            }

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
                            $("#leadSaveBtn").prop("disabled", false);
                        }
                    });

                } // submitHandler
            });

            // ===============================
            // EDIT PAYMENT — OPEN MODAL
            // ===============================
            $(document).on('click', '.edit-payment-btn', function () {
                const enc = $(this).data('id');

                $.ajax({
                    url: "{{ url('/booking/payment') }}/" + enc,
                    type: "GET",
                    success: function (res) {
                        if (res.verifyStatus !== 'Pending') {
                            toastr.error('Only pending payments can be edited.');
                            return;
                        }

                        $('#editPaymentId').val(res.encrypted_id);
                        $('#editPaymentDate').val(res.date);
                        $('#editPaymentAmount').val(res.amount);

                        $('#editPaymentForm .is-invalid, #editPaymentForm .is-valid').removeClass('is-invalid is-valid');
                        $('#edit-date-error, #edit-amount-error').addClass('d-none').text('');

                        $('#edit-payment').modal('show');
                    },
                    error: function () {
                        toastr.error('Failed to load payment details.');
                    }
                });
            });

            // ===============================
            // EDIT PAYMENT — VALIDATE + UPDATE
            // ===============================
            $('#editPaymentForm').validate({
                rules: {
                    date:   { required: true },
                    amount: { required: true, number: true, min: 1 }
                },
                messages: {
                    date:   { required: "Please select date" },
                    amount: {
                        required: "Please enter amount",
                        number: "Enter valid amount",
                        min: "Amount must be greater than 0"
                    }
                },
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    const name = element.attr('name');
                    const target = $(`#edit-${name}-error`);
                    if (target.length) {
                        target.removeClass('d-none').html(error.text());
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function (el) {
                    $(el).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function (el) {
                    $(el).removeClass('is-invalid').addClass('is-valid');
                    $(`#edit-${el.name}-error`).addClass('d-none').text('');
                },
                submitHandler: function (form, event) {
                    event.preventDefault();
                    const fd = new FormData(form);

                    $('#editPaymentSubmitBtn').prop('disabled', true);

                    $.ajax({
                        url: "{{ route('booking.payment.update') }}",
                        method: 'POST',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (res) {
                            $('#edit-payment').modal('hide');
                            toastr.success(res.success || 'Payment updated successfully.');
                            initPaymentTable($('#leadId').val());
                        },
                        error: function (xhr) {
                            if (xhr.status === 422 && xhr.responseJSON) {
                                if (xhr.responseJSON.message && !xhr.responseJSON.errors) {
                                    toastr.error(xhr.responseJSON.message);
                                    return;
                                }
                                const errs = xhr.responseJSON.errors || {};
                                Object.keys(errs).forEach(function (k) {
                                    const el = $(`#editPaymentForm [name="${k}"]`);
                                    el.addClass('is-invalid');
                                    $(`#edit-${k}-error`).removeClass('d-none').text(errs[k][0]);
                                });
                            } else {
                                toastr.error('Update failed. Please try again.');
                            }
                        },
                        complete: function () {
                            $('#editPaymentSubmitBtn').prop('disabled', false);
                        }
                    });
                }
            });

            const UC = {!! json_encode($usercompany ?? null) !!};

            function getNameField(obj) {
                return obj.name ?? obj.stateName ?? obj.cityName ?? '';
            }
            $('#countryId, #stateId, #cityId').select2({
                width: '100%'
            });

            // country -> states
            $('#countryId').on('change', function() {
                const countryId = $(this).val();
                $('#stateId').html('<option value="">Loading…</option>').trigger('change');
                $('#cityId').html('<option value="">Select City</option>').trigger('change');
                if (!countryId) {
                    $('#stateId').html('<option value="">Select State</option>').trigger('change');
                    return;
                }

                $.getJSON("{{ url('/api/states') }}/" + countryId)
                    .done(function(states) {
                        let html = '<option value="">Select State</option>';
                        states.forEach(function(s) {
                            const code = s.iso2 ?? '';
                            const name = getNameField(s);
                            html += `<option value="${s.id}" data-code="${code}">${name}</option>`;
                        });
                        $('#stateId').html(html).trigger('change');

                        // If editing, set state immediately if available
                        if (UC && UC.stateId) {
                            $('#stateId').val(UC.stateId).trigger('change');
                        }
                    })
                    .fail(function() {
                        $('#stateId').html('<option value="">Select State</option>').trigger('change');
                        console.error('Failed loading states');
                    });
            });

            // state -> cities
            $('#stateId').on('change', function() {
                const stateId = $(this).val();
                $('#cityId').html('<option value="">Loading…</option>').trigger('change');

                if (!stateId) {
                    $('#cityId').html('<option value="">Select City</option>').trigger('change');
                    return;
                }

                $.getJSON("{{ url('/api/cities') }}/" + stateId)
                    .done(function(cities) {
                        let html = '<option value="">Select City</option>';
                        cities.forEach(function(c) {
                            html += `<option value="${c.id}">${getNameField(c)}</option>`;
                        });
                        $('#cityId').html(html).trigger('change');
                    })
                    .fail(function() {
                        $('#cityId').html('<option value="">Select City</option>').trigger('change');
                        console.error('Failed loading cities');
                    });
            });

            // If editing, pre-trigger country change to populate states (this will cascade to city)
            if (UC && UC.countryId) {
                // set country select (it is server-rendered). Trigger change to load states
                $('#countryId').val(UC.countryId).trigger('change');
            }

            $('#addCreateAccountForm').validate({
                rules: {
                    accountName: {
                        required: true,
                        minlength: 2
                    },
                    address1: {
                        required: true,
                        minlength: 2
                    },
                    countryId: {
                        required: true
                    },
                    cityId: {
                        required: true
                    },
                    stateId: {
                        required: true
                    },
                    email: {
                        email: true
                    },
                    mobileNo: {
                        required: true,
                        number: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    pincode: { required: true, number: true },
                    GSTNo: {
                        required: function () {
                            return $('input[name="type"]:checked').val() === 'B2B';
                        },
                        minlength: 15,
                        maxlength: 15
                    },
                },
                messages: {
                    mobileNo: {
                        required: "Please enter mobile number",
                        digits: "Only digits are allowed",
                        minlength: "Mobile number must be 10 digits",
                        maxlength: "Mobile number must be 10 digits"
                    },
                    phoneNo: {
                        digits: "Only digits are allowed",
                        minlength: "Phone number must be 10 digits",
                        maxlength: "Phone number must be 10 digits"
                    },
                    GSTNo: {
                        required: "GST number is required for B2B",
                        minlength: "GST number must be 15 characters",
                        maxlength: "GST number must be 15 characters"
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

                    // Decide URL: store vs update
                    let url = "{{ route('user-create-account.store') }}";

                    $('#addCreateAccountSubmitBtn').prop('disabled', true);

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function(res) {
                            $('#create-account').modal('hide');
                            form.reset();
                            $('#addCreateAccountForm').validate().resetForm();
                            $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid').removeClass('is-valid is-invalid');
                            if (res && res.success) {
                                toastr.success(res.success);
                            } else if (res && res.message) {
                                toastr.success(res.message);
                            } else {
                                toastr.success('Saved successfully');
                            }

                            getCustomerAccount();
                            $('#add-lead').modal('show');
                        },
                        error: function(xhr) {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                const errs = xhr.responseJSON.errors;
                                Object.keys(errs).forEach(function(k) {
                                    const el = $(`[name="${k}"]`);
                                    if (el.length) {
                                        el.addClass('is-invalid');
                                        const target = $(`#add-${(el.attr('id')||k)}-error`);
                                        if (target.length) {
                                            target.removeClass('d-none').text(errs[k][0]);
                                        } else {
                                            const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                            errSpan.insertAfter(el);
                                        }
                                    }
                                });
                            } else {
                                toastr.error('Save failed. Please try again.');
                            }
                        },
                        complete: function() {
                            $('#addCreateAccountSubmitBtn').prop('disabled', false);
                        }
                    });
                }
            });

        }); // end ready
    </script>
    @endpush