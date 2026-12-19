@extends('branch.layouts.app')
@section('title', 'Create Booking')

@section('content')
<style>
    .hidden { display: none !important; }

    /* ---------- Section cards ---------- */
    .bk-card { background:#fff; border:1px solid #e3e8ef; border-radius:12px; margin-bottom:18px; box-shadow:0 1px 3px rgba(16,24,40,.05); }
    .bk-card-head { display:flex; align-items:center; gap:10px; padding:12px 18px; border-bottom:1px solid #eef1f6; background:#f8fafc; border-radius:12px 12px 0 0; }
    .bk-card-head .bk-icon { width:32px; height:32px; border-radius:8px; background:#e8f0fe; color:#2f5fd0; display:flex; align-items:center; justify-content:center; font-size:16px; }
    .bk-card-head h6 { margin:0; font-weight:700; font-size:15px; }
    .bk-card-head small { color:#7a8699; }
    .bk-card-body { padding:18px; }
    .bk-sub { font-size:12px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; color:#7a8699; margin:4px 0 10px; }
    .bk-divider { border-top:1px dashed #dfe5ee; margin:16px 0; }

    /* ---------- Stat tiles ---------- */
    .bk-stat { border-radius:10px; padding:12px 14px; height:100%; border:1px solid transparent; }
    .bk-stat .lbl { font-size:12px; font-weight:600; opacity:.85; }
    .bk-stat .val { font-size:20px; font-weight:800; margin-top:2px; }
    .bk-stat.blue   { background:#e8f0fe; color:#1d4ed8; border-color:#c7d8fb; }
    .bk-stat.purple { background:#f1ebff; color:#6d28d9; border-color:#dccffb; }
    .bk-stat.green  { background:#e7f8ee; color:#15803d; border-color:#bfe9cf; }
    .bk-stat.orange { background:#fff4e5; color:#c2410c; border-color:#fcd9a8; }

    /* ---------- Chassis chips ---------- */
    .bk-chip { background:#f5f7fb; border:1px solid #e3e8ef; border-radius:8px; padding:8px 12px; }
    .bk-chip .k { font-size:11px; color:#7a8699; text-transform:uppercase; font-weight:600; }
    .bk-chip .v { font-weight:700; font-size:14px; word-break:break-all; min-height:20px; }

    /* ---------- Segmented choice ---------- */
    .bk-seg .btn { min-width:150px; font-weight:600; }
    .bk-entry { border:1px solid #cfd8e6; border-radius:10px; padding:16px; background:#fbfcfe; margin-top:14px; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Create Booking</div>
            <a href="{{ route('branch.booking') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="bookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            {{-- ============ 1. QUOTATION ============ --}}
            <div class="bk-card">
                <div class="bk-card-head">
                    <div class="bk-icon"><i class="ti ti-file-invoice"></i></div>
                    <div><h6>Quotation Details</h6><small>Select quotation to auto-fill customer & vehicle</small></div>
                </div>
                <div class="bk-card-body">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label fw-bold">Select Quotation No</label>
                            <select class="form-select select2" id="leadId" name="leadId">
                                <option value="">Select Quotation No</option>
                                @foreach($leadList as $lead)
                                <option value="{{ $lead->id }}">{{ $lead->quotationNo }} ({{ $lead->customerName }} - {{ $lead->mobileNo }})</option>
                                @endforeach
                            </select>
                            <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label fw-bold">Quotation Payment Type</label>
                            <input type="text" class="form-control" id="quotationPaymentType" readonly>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label fw-bold">Quotation Amount</label>
                            <input type="text" class="form-control fw-bold" id="quotationAmountView" readonly>
                        </div>
                        <div class="col-lg-3"><label class="form-label">Customer Name</label>
                            <input type="text" class="form-control" id="customerName" readonly></div>
                        <div class="col-lg-3"><label class="form-label">Mobile No</label>
                            <input type="text" class="form-control" id="quotationMobile" readonly></div>
                        <div class="col-lg-3"><label class="form-label">City</label>
                            <input type="text" class="form-control" id="cityName" readonly></div>
                        <div class="col-lg-3"><label class="form-label">Model</label>
                            <input type="text" class="form-control" id="modelName" readonly></div>
                        <div class="col-lg-3"><label class="form-label">Variant</label>
                            <input type="text" class="form-control" id="variantName" readonly></div>
                        <div class="col-lg-3"><label class="form-label">Colour</label>
                            <input type="text" class="form-control" id="colourName" readonly></div>
                    </div>
                </div>
            </div>

            {{-- ============ 2. PARTY & CHASSIS ============ --}}
            <div class="bk-card">
                <div class="bk-card-head">
                    <div class="bk-icon"><i class="ti ti-motorbike"></i></div>
                    <div><h6>Party & Chassis Details</h6><small>Booking party and vehicle allotment</small></div>
                </div>
                <div class="bk-card-body">
                    <div class="row g-3">
                        <div class="col-lg-4 col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">Party Name</label>
                                <label class="form-label fw-bold mb-0 text-end text-red" id="balanceLabel"></label>
                            </div>
                            <div class="row g-2">
                                <div class="col-10">
                                    <select class="form-select select2" name="useraccountId" id="useraccountId">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                                <div class="col-2 d-flex">
                                    <a class="btn btn-outline-secondary" id="add-party-btn" data-bs-toggle="modal" data-bs-target="#create-account">+</a>
                                </div>
                            </div>
                            <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-8 col-md-6">
                            <label class="form-label fw-bold">Select Chassis No</label>
                            <select class="form-select select2" id="purchasedetailsId" name="purchasedetailsId">
                                <option value="">Select Chassis No</option>
                            </select>
                            <div id="add-purchasedetailsId-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <div class="bk-divider"></div>
                    <div class="row g-3">
                        <div class="col-lg col-md-4 col-6"><div class="bk-chip"><div class="k">Chassis No</div><div class="v" id="chassisNoView">-</div></div></div>
                        <div class="col-lg col-md-4 col-6"><div class="bk-chip"><div class="k">Battery No</div><div class="v" id="batteryNoView">-</div></div></div>
                        <div class="col-lg col-md-4 col-6"><div class="bk-chip"><div class="k">Key No</div><div class="v" id="keyNoView">-</div></div></div>
                        <div class="col-lg col-md-4 col-6"><div class="bk-chip"><div class="k">Motor No</div><div class="v" id="motorNoView">-</div></div></div>
                        <div class="col-lg col-md-4 col-6"><div class="bk-chip"><div class="k">Charger No</div><div class="v" id="chargerNoView">-</div></div></div>
                    </div>
                </div>
            </div>

            {{-- ============ 3. PAYMENT ============ --}}
            <div class="bk-card">
                <div class="bk-card-head">
                    <div class="bk-icon"><i class="ti ti-cash"></i></div>
                    <div><h6>Payment</h6><small>Choose how the customer is paying</small></div>
                </div>
                <div class="bk-card-body">
                    <div class="row">
                        <div class="col-lg-3">
                            <label class="form-label fw-bold">Payment Type</label>
                            <select class="form-select" name="paymentType" id="paymentType">
                                <option value="" selected>Select Payment Type</option>
                                <option>CASH</option>
                                <option>BANK</option>
                                <option>FINANCE</option>
                            </select>
                            <div id="add-paymentType-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    {{-- ===================== FINANCE ===================== --}}
                    <div class="d-none mt-4" id="financeDiv">
                        <div class="bk-divider"></div>
                        <div class="bk-sub">Finance Details</div>
                        <div class="row g-3">
                            <div class="col-lg-3">
                                <label class="form-label">Finance Done By</label>
                                <select class="form-select select2" name="financeLedgerId" id="financeLedgerId">
                                    <option value="">Select Finance</option>
                                    @foreach($financeList as $finance)
                                    <option value="{{ $finance->id }}">{{ $finance->accountName }}</option>
                                    @endforeach
                                </select>
                                <div id="add-financeLedgerId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Finance Scheme</label>
                                <select class="form-select select2" name="financeschemeId" id="financeschemeId">
                                    <option value="">Select Finance Scheme</option>
                                </select>
                                <small id="schemeModeHint" class="text-muted"></small>
                                <div id="add-financeschemeId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Loan ROI</label>
                                <input type="number" step="any" class="form-control" name="loanROI" id="loanROI" placeholder="ROI" readonly>
                                <div id="add-loanROI-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">Tenure (Months)</label>
                                <input type="number" step="any" class="form-control" name="tenureInMonth" id="tenureInMonth" placeholder="Months" readonly>
                                <div id="add-tenureInMonth-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">EMI</label>
                                <input type="number" step="any" class="form-control" name="emiAmount" id="emiAmount" placeholder="EMI" readonly>
                                <div id="add-emiAmount-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Processing Charge</label>
                                <input type="number" step="any" class="form-control" name="processingCharge" id="processingCharge" readonly>
                                <div id="add-processingCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Stamp Duty</label>
                                <input type="number" step="any" class="form-control" name="stampDuty" id="stampDuty" readonly>
                                <div id="add-stampDuty-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Do Charge</label>
                                <input type="number" step="any" class="form-control" name="doCharge" id="doCharge" readonly>
                                <div id="add-doCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Other Charge</label>
                                <input type="number" step="any" class="form-control" name="otherCharge" id="otherCharge" readonly>
                                <div id="add-otherCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <div class="bk-divider"></div>
                        <div class="bk-sub">Amount Summary</div>
                        <div class="row g-3 align-items-stretch">
                            <div class="col-lg-3 col-md-6">
                                <div class="bk-stat blue">
                                    <div class="lbl">Quotation Amount</div>
                                    <div class="val" id="quotationAmountText">₹ 0</div>
                                </div>
                                <input type="hidden" name="totalAmountFinance" id="totalAmountFinance">
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-bold mb-1">Finance Amount</label>
                                <input type="number" step="any" class="form-control form-control-lg fw-bold" name="financeAmount" id="financeAmount" placeholder="Finance Amount">
                                <div id="add-financeAmount-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-bold mb-1">Margin Money (Down Payment)</label>
                                <input type="number" step="any" class="form-control form-control-lg fw-bold" name="marginMoney" id="marginMoney" placeholder="Margin Money">
                                <div id="add-marginMoney-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="bk-stat purple">
                                    <div class="lbl">Finance Invoice Amount</div>
                                    <div class="val" id="financeInvoiceText">₹ 0</div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="bk-stat green">
                                    <div class="lbl">Down Payment Received</div>
                                    <div class="val" id="dpReceivedText">₹ 0</div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="bk-stat orange">
                                    <div class="lbl">Down Payment Pending</div>
                                    <div class="val" id="dpPendingText">₹ 0</div>
                                </div>
                            </div>
                        </div>

                        <div class="bk-divider"></div>
                        <div class="bk-sub">Add Entry</div>
                        <div class="btn-group bk-seg" role="group">
                            <input type="radio" class="btn-check" name="financeEntryType" id="entryFinance" value="FINANCE">
                            <label class="btn btn-outline-primary" for="entryFinance"><i class="ti ti-building-bank"></i> Finance</label>
                            <input type="radio" class="btn-check" name="financeEntryType" id="entryDown" value="DOWN">
                            <label class="btn btn-outline-primary" for="entryDown"><i class="ti ti-wallet"></i> Down Payment</label>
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

                        {{-- FINANCE ENTRY --}}
                        <div class="bk-entry d-none" id="financeEntryDiv">
                            <div class="bk-sub">Finance Payment Entry (Bank Receipt)</div>
                            <div class="row g-3">
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" id="financeEntryDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label fw-bold">Account Of</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="financeBranchType" id="finBT_main" value="Main Branch" checked>
                                            <label class="form-check-label" for="finBT_main">{{ $usercompany->companyName }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="financeBranchType" id="finBT_branch" value="Branch">
                                            <label class="form-check-label" for="finBT_branch">{{ $branchData->branchName }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Select Bank Account</label>
                                    <select class="form-select" id="financeBankAccountId">
                                        <option value="">Select Account</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Finance Amount</label>
                                    <input type="number" class="form-control fw-bold" id="financeEntryAmount" readonly>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Payment Proof</label>
                                    <input type="file" class="form-control" id="financeProof" accept="image/*,application/pdf">
                                </div>

                                <div class="col-lg-5">
                                    <label class="form-label fw-bold">Mode</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $m)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="financeMode" id="fm{{ $m }}" value="{{ $m }}" {{ $m === 'NEFT' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="fm{{ $m }}">{{ $m }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label">Narration</label>
                                    <input type="text" class="form-control" id="financeEntryNarration" placeholder="Enter Narration">
                                </div>

                                <div class="col-lg-4 d-none financeChequeField">
                                    <label class="form-label">Cheque No.</label>
                                    <input type="text" class="form-control" id="financeChequeNo" placeholder="Enter Cheque No">
                                </div>
                                <div class="col-lg-4 d-none financeChequeField">
                                    <label class="form-label">Cheque Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" id="financeChequeDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                </div>
                                <div class="col-lg-4 d-none financeChequeField">
                                    <label class="form-label">Cheque Clear Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" id="financeChequeClearDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                            <small class="text-danger d-none" id="financeDoneMsg">Finance entry is already done.</small>
                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" id="saveFinanceEntryBtn" class="btn btn-primary px-4">Save Finance</button>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== CASH ===================== --}}
                    <div class="bk-entry d-none" id="cashDiv">
                        <div class="bk-sub">Cash Payment</div>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="cashDate" id="cashDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-lg-3">
                                <label class="form-label">Select Cash Account</label>
                                <select class="form-select" name="cashAccountId" id="cashAccountId">
                                    <option value="">Select Cash Account</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Quotation Amount</label>
                                <input type="number" class="form-control" name="cashQuotationAmount" id="cashQuotationAmount" readonly>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" class="form-control" name="cashPaidAmount" id="cashPaidAmount" placeholder="Enter Paid Amount">
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Pending Amount</label>
                                <input type="number" class="form-control" name="cashPendingAmount" id="cashPendingAmount" readonly>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Narration</label>
                                <textarea class="form-control" name="cashNarration" id="cashNarration" rows="2" placeholder="Enter Narration"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="button" id="saveCashPaymentBtn" class="btn btn-primary px-4">Save</button>
                        </div>
                    </div>

                    {{-- ===================== BANK ===================== --}}
                    <div class="bk-entry d-none" id="bankDiv">
                        <div class="bk-sub">Bank Payment</div>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="bankDate" id="bankDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Account Of</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="branchType" id="bankBT_main" value="Main Branch" checked>
                                        <label class="form-check-label" for="bankBT_main">{{ $usercompany->companyName }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="branchType" id="bankBT_branch" value="Branch">
                                        <label class="form-check-label" for="bankBT_branch">{{ $branchData->branchName }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Select Bank Account</label>
                                <select class="form-select" name="bankAccountId" id="bankAccountId">
                                    <option value="">Select Bank Account</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Quotation Amount</label>
                                <input type="number" class="form-control" name="bankQuotationAmount" id="bankQuotationAmount" readonly>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" class="form-control" name="bankPaidAmount" id="bankPaidAmount" placeholder="Enter Paid Amount">
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Pending Amount</label>
                                <input type="number" class="form-control" name="bankPendingAmount" id="bankPendingAmount" readonly>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Mode</label>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $m)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="mode" id="bm{{ $m }}" value="{{ $m }}" {{ $m === 'NEFT' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="bm{{ $m }}">{{ $m }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-lg-3 d-none" id="chequeNoDiv">
                                <label class="form-label">Cheque No.</label>
                                <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                            </div>
                            <div class="col-lg-3 d-none" id="chequeDateDiv">
                                <label class="form-label">Cheque Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="col-lg-3 d-none" id="chequeClearDateDiv">
                                <label class="form-label">Cheque Clear Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">Payment Proof</label>
                                <input type="file" class="form-control" name="paymentProof" id="paymentProof" accept="image/*,application/pdf">
                            </div>
                            <div class="col-lg-9">
                                <label class="form-label">Narration</label>
                                <textarea class="form-control" name="bankNarration" id="bankNarration" rows="2" placeholder="Enter Narration"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="button" id="saveBankPaymentBtn" class="btn btn-primary px-4">Save</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ 4. PAYMENT HISTORY ============ --}}
            <div class="bk-card">
                <div class="bk-card-head">
                    <div class="bk-icon"><i class="ti ti-history"></i></div>
                    <div><h6>Payment History</h6><small>All receipts entered for this quotation</small></div>
                </div>
                <div class="bk-card-body p-0 purchase-entry">
                    <div class="table-responsive custom-table-container" style="height: 360px;">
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
            </div>

            <div class="row justify-content-center mb-4">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="leadSaveBtn" class="btn btn-primary btn-lg px-5">Confirm Booking</button>
                </div>
            </div>
        </form>
    </div>

    <!-- create account -->
    <div class="modal fade" id="create-account">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title"><h4>Create Account</h4></div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form id="addCreateAccountForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="groupId" id="groupId" value="31">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Account Name</label>
                                <input type="text" class="form-control dark-border require-feild" placeholder="Enter Account Name" name="accountName" id="accountName">
                                <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Mobile</label>
                                <input type="text" class="form-control dark-border require-feild" placeholder="Mobile" name="mobileNo" id="mobileNo">
                                <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" class="form-control dark-border require-feild" placeholder="Email" name="email" id="email">
                                <div id="add-email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Country</label>
                                <select class="form-select dark-border select2" id="countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}" @if(old('countryId', $usercompany->countryId ?? '') == $country->id) selected @endif>{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                <div id="add-countryId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">State</label>
                                <select class="form-select dark-border select2" id="stateId" name="stateId"><option value="">Select State</option></select>
                                <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">City</label>
                                <select class="form-select dark-border select2" name="cityId" id="cityId"><option value="">Select City</option></select>
                                <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <input type="text" class="form-control dark-border require-feild" placeholder="Enter Address" name="address1" id="address1">
                                <div id="add-address1-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Pincode</label>
                                <input type="text" class="form-control dark-border require-feild" placeholder="Pincode" name="pincode" id="pincode">
                                <div id="add-pincode-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Type</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check me-3"><input class="form-check-input" type="radio" name="type" id="typeB2C" value="B2C" checked><label class="form-check-label" for="typeB2C">B2C</label></div>
                                    <div class="form-check me-3"><input class="form-check-input" type="radio" name="type" id="typeB2B" value="B2B"><label class="form-check-label" for="typeB2B">B2B</label></div>
                                </div>
                                <div id="add-type-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 col-sm-12 d-none" id="gstNoWrapper">
                                <label class="form-label fw-bold">GST No.</label>
                                <div class="input-group">
                                    <input type="text" class="form-control dark-border require-feild" placeholder="GST Number" name="GSTNo" id="GSTNo">
                                    <button type="button" class="btn btn-outline-success">Verify</button>
                                </div>
                                <div id="add-GSTNo-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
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
                    <div class="page-title"><h4>Edit Payment</h4></div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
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
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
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
$(function () {

    const d = new Date();
    const today = String(d.getDate()).padStart(2, '0') + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + d.getFullYear();
    $('#cashDate, #bankDate, #financeEntryDate').val(today);

    const r2  = n => Math.round(n * 100) / 100;
    const inr = n => '₹ ' + (Number(n) || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });

    let alreadyPaidTotal = 0;   // sab entries (cash/bank pending amount ke liye)
    let dpPaidTotal      = 0;   // FIN ko chhod ke (down payment)
    let financeEntered   = false;

    const CASH_LIST_URL = "{{ url('branch/create-account/cash-account-list') }}/";
    const BANK_LIST_URL = "{{ url('branch/create-account/bank-account-list') }}/";

    // branch type ke hisaab se account list (CASH ya BANK)
    function loadAccounts(kind, branchType, $sel, placeholder) {
        $.getJSON((kind === 'BANK' ? BANK_LIST_URL : CASH_LIST_URL) + encodeURIComponent(branchType))
            .done(list => {
                $sel.html('<option value="">' + placeholder + '</option>');
                (list || []).forEach(c => $sel.append(`<option value="${c.id}">${c.accountName}</option>`));
            })
            .fail(() => toastr.error('Failed to load account'));
    }

    function openCash() {
        $('input[name="cashBranchType"][value="Main Branch"]').prop('checked', true);
        loadAccounts('CASH', 'Main Branch', $('#cashAccountId'), 'Select Cash Account');
        $('#cashDiv').removeClass('d-none'); $('#bankDiv').addClass('d-none');
    }
    function openBank() {
        $('input[name="branchType"][value="Main Branch"]').prop('checked', true);
        loadAccounts('BANK', 'Main Branch', $('#bankAccountId'), 'Select Bank Account');
        $('#bankDiv').removeClass('d-none'); $('#cashDiv').addClass('d-none');
    }

    $('input[name="cashBranchType"]').on('change', function () {
        loadAccounts('CASH', $(this).val(), $('#cashAccountId'), 'Select Cash Account');
    });
    $('input[name="branchType"]').on('change', function () {
        loadAccounts('BANK', $(this).val(), $('#bankAccountId'), 'Select Bank Account');
    });
    $('input[name="financeBranchType"]').on('change', function () {
        loadAccounts('BANK', $(this).val(), $('#financeBankAccountId'), 'Select Account');
    });

    // =====================================================
    //  QUOTATION SELECT
    // =====================================================
    $('#leadId').on('change', function () {
        const leadId = $(this).val();
        if (!leadId) return;

        $.get("/branch/get-quotation-data/" + leadId, function (res) {
            const q = res.data;
            $('#modelName').val(q.modelName);
            $('#variantName').val(q.variantName);
            $('#colourName').val(q.colourName);
            $('#customerName').val(q.customerName);
            $('#quotationMobile').val(q.mobileNo);
            $('#cityName').val(q.cityName);
            $('#quotationPaymentType').val(q.paymentType);
            $('#quotationAmountView').val(inr(q.totalAmount));
            $('#quotationAmountText').text(inr(q.totalAmount));
            $('#totalAmountFinance, #cashQuotationAmount, #bankQuotationAmount').val(q.totalAmount);

            resetFinanceSection();
            $('#paymentType').val(q.paymentType).trigger('change');

            if (q.paymentType === 'FINANCE' && Number(q.financeLedgerId) > 0) {
                $('#financeLedgerId').val(q.financeLedgerId).trigger('change');
            }

            // chassis dropdown
            const $dd = $('#purchasedetailsId').empty().append('<option value="">Select Chassis No</option>');
            const list = res.purchasedetailsList || [];
            if (list.length) {
                list.forEach(item => {
                    $dd.append(`<option value="${item.id}"
                        data-chassis="${item.chassisNo}" data-battery="${item.batteryNo}"
                        data-key="${item.keyNo}" data-motor="${item.motorNo}"
                        data-charger="${item.chargerNo}" data-date="${formatDate(item.inWardDate)}">${item.chassisNo}</option>`);
                });
            } else {
                $dd.append('<option value="">No Chassis Available</option>');
            }
            $dd.trigger('change');

            initPaymentTable(leadId);
        });
    });

    function formatDate(s) {
        if (!s) return '';
        const x = new Date(s);
        return String(x.getDate()).padStart(2, '0') + '-' + String(x.getMonth() + 1).padStart(2, '0') + '-' + x.getFullYear();
    }

    // ---------- Chassis select2 ----------
    function formatOption(option) {
        if (!option.id) return option.text;
        const $o = $('#purchasedetailsId option[value="' + option.id + '"]');
        if (!$o.length) return option.text;

        const chassis = $o.attr('data-chassis') || '', battery = $o.attr('data-battery') || '',
              key = $o.attr('data-key') || '', motor = $o.attr('data-motor') || '',
              charger = $o.attr('data-charger') || '', date = $o.attr('data-date') || '';
        if (!chassis && !battery && !key && !motor && !charger && !date) return option.text;

        let days = '';
        if (date) {
            const p = date.split('-');
            if (p.length === 3) {
                const a = new Date(p[2], p[1] - 1, p[0]), b = new Date();
                a.setHours(0, 0, 0, 0); b.setHours(0, 0, 0, 0);
                days = Math.floor((b - a) / 86400000);
            }
        }
        const pill = 'font-size:11px;background:#f1f3f5;padding:4px 8px;border-radius:6px;color:#555;white-space:nowrap;';
        return `<div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;">
            <div style="font-weight:600;font-size:14px;">
                Chassis No : ${chassis}<br>Battery No : ${battery}<br>Key No : ${key}<br>Motor No : ${motor}<br>Charger No : ${charger}
            </div>
            <div>
                <div style="font-weight:600;">Inward Date : <span style="${pill}">${date}</span></div>
                <div style="font-weight:600;margin-top:5px;">Days : <span style="${pill}">${days}</span></div>
            </div></div>`;
    }
    function formatSelection(option) {
        if (!option.id) return option.text;
        const $o = $('#purchasedetailsId option[value="' + option.id + '"]');
        return $o.attr('data-chassis') || option.text;
    }
    $('#purchasedetailsId').select2({
        placeholder: "Select Chassis No", width: '100%',
        templateResult: formatOption, templateSelection: formatSelection,
        escapeMarkup: m => m
    });
    $('#purchasedetailsId').on('change', function () {
        const s = $(this).find(':selected');
        $('#chassisNoView').text(s.data('chassis') || '-');
        $('#batteryNoView').text(s.data('battery') || '-');
        $('#keyNoView').text(s.data('key') || '-');
        $('#motorNoView').text(s.data('motor') || '-');
        $('#chargerNoView').text(s.data('charger') || '-');
    });

    // =====================================================
    //  PAYMENT TYPE
    // =====================================================
    $('#paymentType').on('change', function () {
        const type = $(this).val();

        if (type === 'FINANCE') {
            $('#financeDiv').removeClass('d-none');
            $('#cashDiv, #bankDiv').addClass('d-none');
            return;
        }
        resetFinanceSection();

        if (type === 'CASH')      openCash();
        else if (type === 'BANK') openBank();
        else $('#cashDiv, #bankDiv').addClass('d-none');
    });

    // =====================================================
    //  FINANCE
    // =====================================================
    const FINANCE_SCHEME_FIELDS = ['loanROI', 'processingCharge', 'stampDuty', 'doCharge', 'otherCharge', 'tenureInMonth'];
    const FINANCE_ALL_FIELDS    = FINANCE_SCHEME_FIELDS.concat(['marginMoney', 'financeAmount', 'emiAmount']);
    let financeMode = '';

    function setFinanceFieldsMode(mode) {
        financeMode = mode;
        const manual = (mode === 'manual');
        FINANCE_SCHEME_FIELDS.forEach(id => $('#' + id).prop('readonly', !manual));
        $('#emiAmount').prop('readonly', !manual);
        $('#schemeModeHint').text(
            manual ? 'Manual scheme: please enter tenure, EMI and other values.' :
            mode === 'auto' ? 'Values are set automatically from the scheme.' : ''
        );
    }

    function recalcEmi() {
        if (financeMode === 'manual') return;
        const fa = parseFloat($('#financeAmount').val()) || 0;
        const tn = parseFloat($('#tenureInMonth').val()) || 0;
        $('#emiAmount').val((fa > 0 && tn > 0) ? Math.ceil(fa / tn) : '');
    }

    function calculateFinanceInvoiceAmount() {
        const total = parseFloat($('#totalAmountFinance').val()) || 0;
        const sum = ['processingCharge', 'stampDuty', 'doCharge', 'otherCharge']
            .reduce((s, id) => s + (parseFloat($('#' + id).val()) || 0), 0);
        $('#financeInvoiceText').text(inr(total + sum));
    }

    function calculateFinanceValues(type) {
        const total = parseFloat($('#totalAmountFinance').val()) || 0;
        if (type === 'margin') {
            let m = parseFloat($('#marginMoney').val()) || 0;
            if (m > total) { m = total; $('#marginMoney').val(m); }
            $('#financeAmount').val((total - m).toFixed(2));
        } else if (type === 'finance') {
            let f = parseFloat($('#financeAmount').val()) || 0;
            if (f > total) { f = total; $('#financeAmount').val(f); }
            $('#marginMoney').val((total - f).toFixed(2));
        } else {
            $('#financeAmount').val(total.toFixed(2));
            $('#marginMoney').val(0);
        }
        recalcEmi();
    }

    function loadFinanceScheme(ledgerId) {
        const empty = '<option value="">Select Finance Scheme</option>';
        if (!ledgerId) { $('#financeschemeId').html(empty).trigger('change'); return; }
        $.getJSON("{{ route('branch.finance-scheme.list') }}?financeLedgerId=" + ledgerId)
            .done(res => {
                let html = empty;
                res.forEach(f => { html += `<option value="${f.id}">${f.schemeName}</option>`; });
                $('#financeschemeId').html(html).trigger('change');
            })
            .fail(() => $('#financeschemeId').html(empty).trigger('change'));
    }

    $('#financeLedgerId').on('change', function () { loadFinanceScheme($(this).val()); });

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
        $.get("{{ url('branch/get-finance-scheme') }}/" + id, function (res) {
            const x = res.data || {};
            const mode = (x.valueType === 'manual') ? 'manual' : 'auto';
            setFinanceFieldsMode(mode);

            if (mode === 'auto') {
                $('#loanROI').val(x.loanROI);
                $('#processingCharge').val(x.processingCharge);
                $('#stampDuty').val(x.stampDuty);
                $('#doCharge').val(x.doCharge);
                $('#otherCharge').val(x.otherCharge);
                $('#tenureInMonth').val(x.emiMonth);
            } else {
                FINANCE_SCHEME_FIELDS.forEach(f => $('#' + f).val(''));
                $('#emiAmount').val('');
            }
            calculateFinanceValues('');
            calculateFinanceInvoiceAmount();
            updateDownPaymentUi();
        });
    });

    $('#processingCharge, #stampDuty, #doCharge, #otherCharge').on('input', calculateFinanceInvoiceAmount);
    $('#tenureInMonth').on('input', recalcEmi);
    $('#marginMoney').on('input', function () { calculateFinanceValues('margin'); updateDownPaymentUi(); });
    $('#financeAmount').on('input', function () { calculateFinanceValues('finance'); updateDownPaymentUi(); });

    // ---------- Down payment stats ----------
    function refreshDownPayment() {
        const margin   = parseFloat($('#marginMoney').val()) || 0;
        const pending  = Math.max(r2(margin - dpPaidTotal), 0);
        const received = r2(Math.min(dpPaidTotal, margin));
        $('#dpReceivedText').text(inr(received));
        $('#dpPendingText').text(inr(pending));
    }

    function lockFinanceFields() {
        $('#marginMoney, #financeAmount').prop('readonly', financeEntered);
        $('#financeLedgerId, #financeschemeId').prop('disabled', financeEntered);
        $('#saveFinanceEntryBtn').prop('disabled', financeEntered);
        $('#financeDoneMsg').toggleClass('d-none', !financeEntered);
    }

    function updateDownPaymentUi() {
        refreshDownPayment();
        $('#financeEntryAmount').val($('#financeAmount').val());
        lockFinanceFields();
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
            $('input[name="financeBranchType"][value="Main Branch"]').prop('checked', true);
            loadAccounts('BANK', 'Main Branch', $('#financeBankAccountId'), 'Select Account');
            updateDownPaymentUi();
        }
    });

    $('input[name="downPaymentMode"]').on('change', function () {
        const m = $('input[name="downPaymentMode"]:checked').val();
        if (m === 'CASH') openCash();
        else if (m === 'BANK') openBank();
    });

    $('input[name="financeMode"]').on('change', function () {
        $('.financeChequeField').toggleClass('d-none', $('input[name="financeMode"]:checked').val() !== 'CHEQUE');
    });

    // ---------- Save finance entry ----------
    $('#saveFinanceEntryBtn').on('click', function () {
        if (financeEntered)                    return toastr.error('Finance entry is already done.');
        if (!$('#leadId').val())               return toastr.error('Please select Quotation No first.');
        if (!$('#financeLedgerId').val())      return toastr.error('Please select Finance Done By.');
        if (!$('#financeEntryDate').val())     return toastr.error('Please select date.');
        if (!$('#financeBankAccountId').val()) return toastr.error('Please select bank account.');
        const amt = parseFloat($('#financeAmount').val()) || 0;
        if (amt <= 0)                          return toastr.error('Finance amount must be greater than 0.');

        const mode = $('input[name="financeMode"]:checked').val();
        if (mode === 'CHEQUE') {
            if (!$('#financeChequeNo').val())        return toastr.error('Please enter Cheque No.');
            if (!$('#financeChequeDate').val())      return toastr.error('Please enter Cheque Date.');
            if (!$('#financeChequeClearDate').val()) return toastr.error('Please enter Cheque Clear Date.');
        }

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('leadId', $('#leadId').val());
        fd.append('financeLedgerId', $('#financeLedgerId').val());
        fd.append('financeAccountId', $('#financeBankAccountId').val());
        fd.append('financeAmount', amt);
        fd.append('date', $('#financeEntryDate').val());
        fd.append('branchType', $('input[name="financeBranchType"]:checked').val());
        fd.append('mode', mode);
        fd.append('narration', $('#financeEntryNarration').val());
        if (mode === 'CHEQUE') {
            fd.append('chequeNo', $('#financeChequeNo').val());
            fd.append('chequeDate', $('#financeChequeDate').val());
            fd.append('chequeClearDate', $('#financeChequeClearDate').val());
        }
        const proof = $('#financeProof')[0].files[0];
        if (proof) fd.append('paymentProof', proof);

        const $btn = $(this).prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('branch.booking.save-finance-payment') }}",
            method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                toastr.success(res.success || 'Finance entry saved.');
                $('#financeEntryNarration, #financeChequeNo, #financeChequeDate, #financeChequeClearDate').val('');
                $('#financeProof').val('');
                initPaymentTable($('#leadId').val());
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

    // ---------- Reset ----------
    function resetFinanceSection() {
        $('#financeDiv').addClass('d-none');
        $('#financeLedgerId').val('').trigger('change');
        FINANCE_ALL_FIELDS.forEach(id => $('#' + id).val(''));
        setFinanceFieldsMode('');
        $('input[name="financeEntryType"]').prop('checked', false).trigger('change');
        $('#financeEntryAmount').val('');
        $('#financeInvoiceText').text(inr(0));
        $('#dpReceivedText, #dpPendingText').text(inr(0));
    }

    // =====================================================
    //  CASH / BANK
    // =====================================================
    $('#cashPaidAmount, #bankPaidAmount').on('input', recalcPendingAmounts);

    $('input[name="mode"]').on('change', function () {
        const isCheque = $('input[name="mode"]:checked').val() === 'CHEQUE';
        $('#chequeNoDiv, #chequeDateDiv, #chequeClearDateDiv').toggleClass('d-none', !isCheque);
    });

    function recalcPendingAmounts() {
        const cq = parseFloat($('#cashQuotationAmount').val()) || 0;
        const cp = parseFloat($('#cashPaidAmount').val()) || 0;
        $('#cashPendingAmount').val(Math.max(cq - (alreadyPaidTotal + cp), 0));

        const bq = parseFloat($('#bankQuotationAmount').val()) || 0;
        const bp = parseFloat($('#bankPaidAmount').val()) || 0;
        $('#bankPendingAmount').val(Math.max(bq - (alreadyPaidTotal + bp), 0));
    }

    // GST toggle (create account modal)
    function toggleGSTField() {
        if ($('input[name="type"]:checked').val() === 'B2B') {
            $('#gstNoWrapper').removeClass('d-none');
        } else {
            $('#gstNoWrapper').addClass('d-none');
            $('#GSTNo').removeClass('is-invalid is-valid');
            $('#add-GSTNo-error').addClass('d-none').text('');
        }
    }
    toggleGSTField();
    $('input[name="type"]').on('change', toggleGSTField);

    getCustomerAccount();
    function getCustomerAccount() {
        $.getJSON("{{ route('branch.create-account.customer-list') }}")
            .done(account => {
                let html = '<option value="">Select party</option>';
                account.forEach(ac => { html += `<option value="${ac.id}">${ac.accountName}</option>`; });
                $('#useraccountId').html(html).trigger('change.select2');
            })
            .fail(() => $('#useraccountId').html('<option value="">Select party</option>').trigger('change.select2'));
    }

    // =====================================================
    //  PAYMENT HISTORY
    // =====================================================
    function initPaymentTable(leadId) {
        if (!leadId) return;
        const tbody = $('#paymentDetailsTable tbody');
        tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

        $.get("{{ route('branch.booking.payment-history') }}", { leadId: leadId }, function (res) {
            tbody.empty();
            alreadyPaidTotal = 0; dpPaidTotal = 0; financeEntered = false;

            if (!res.data || !res.data.length) {
                tbody.html(`<tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>`);
                recalcPendingAmounts(); updateDownPaymentUi();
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
                const enc = row.encrypted_id;
                const url = "{{ route('branch.voucher.preview', ':id') }}".replace(':id', enc);

                const canEdit = row.verifyStatus === 'Pending' && !isFin;
                const editBtn = canEdit
                    ? `<a class="p-2 edit-payment-btn" href="javascript:void(0)" data-id="${enc}" title="Edit"><i class="ti ti-edit fs-20"></i></a>`
                    : `<a class="p-2 disabled" href="javascript:void(0)" style="pointer-events:none;opacity:.4;cursor:not-allowed;" title="Cannot be edited"><i class="ti ti-edit fs-20"></i></a>`;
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
                    <td><div class="edit-delete-action">${editBtn}
                        <a class="p-2 print-btn" href="${url}" target="_blank"><i class="fa-solid fa-print fs-20"></i></a></div></td>
                </tr>`);
            });

            recalcPendingAmounts(); updateDownPaymentUi();
        }).fail(function () {
            tbody.html('<tr><td colspan="16" class="text-center text-danger">Failed to load payment history.</td></tr>');
        });
    }

    function serverError(xhr, fallback) {
        const j = xhr.responseJSON || {};
        return (j.errors && Object.values(j.errors)[0][0]) || j.error || j.message || fallback;
    }

    // ---------- Cash save ----------
    $('#saveCashPaymentBtn').on('click', function () {
        if (!$('#leadId').val())         return toastr.error('Please select Quotation No first.');
        if (!$('#cashDate').val())       return toastr.error('Please select Date.');
        if (!$('#useraccountId').val())  return toastr.error('Please select Party Name.');
        if (!$('#cashAccountId').val())  return toastr.error('Please select Cash Account.');
        if (!(parseFloat($('#cashPaidAmount').val()) > 0)) return toastr.error('Please enter valid Paid Amount.');

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('cashDate', $('#cashDate').val());
        fd.append('leadId', $('#leadId').val());
        fd.append('useraccountId', $('#useraccountId').val());
        fd.append('paymentType', 'CASH');
        fd.append('cashBranchType', $('input[name="cashBranchType"]:checked').val());
        fd.append('cashAccountId', $('#cashAccountId').val());
        fd.append('cashPaidAmount', $('#cashPaidAmount').val());
        fd.append('cashNarration', $('#cashNarration').val());

        $('#saveCashPaymentBtn').prop('disabled', true).text('Saving...');
        $.ajax({
            url: "{{ route('branch.booking.save-payment') }}", method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                if (res?.success) toastr.success(res.success);
                $('#cashAccountId').val('');
                $('#cashPaidAmount, #cashPendingAmount, #cashNarration').val('');
                initPaymentTable($('#leadId').val());
            },
            error: xhr => toastr.error(serverError(xhr, 'Payment save failed. Please try again.')),
            complete: () => $('#saveCashPaymentBtn').prop('disabled', false).text('Save')
        });
    });

    // ---------- Bank save ----------
    $('#saveBankPaymentBtn').on('click', function () {
        if (!$('#leadId').val())         return toastr.error('Please select Quotation No first.');
        if (!$('#bankDate').val())       return toastr.error('Please select Date.');
        if (!$('#useraccountId').val())  return toastr.error('Please select Party Name.');
        if (!$('#bankAccountId').val())  return toastr.error('Please select Bank Account.');
        if (!(parseFloat($('#bankPaidAmount').val()) > 0)) return toastr.error('Please enter valid Paid Amount.');

        const mode = $('input[name="mode"]:checked').val();
        if (mode === 'CHEQUE') {
            if (!$('#chequeNo').val())        return toastr.error('Please enter Cheque No.');
            if (!$('#chequeDate').val())      return toastr.error('Please enter Cheque Date.');
            if (!$('#chequeClearDate').val()) return toastr.error('Please enter Cheque Clear Date.');
        }

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('leadId', $('#leadId').val());
        fd.append('bankDate', $('#bankDate').val());
        fd.append('useraccountId', $('#useraccountId').val());
        fd.append('paymentType', 'BANK');
        fd.append('branchType', $('input[name="branchType"]:checked').val());
        fd.append('bankAccountId', $('#bankAccountId').val());
        fd.append('bankPaidAmount', $('#bankPaidAmount').val());
        fd.append('bankNarration', $('#bankNarration').val());
        fd.append('mode', mode);
        fd.append('chequeNo', $('#chequeNo').val());
        fd.append('chequeDate', $('#chequeDate').val());
        fd.append('chequeClearDate', $('#chequeClearDate').val());
        const proof = $('#paymentProof')[0].files[0];
        if (proof) fd.append('paymentProof', proof);

        $('#saveBankPaymentBtn').prop('disabled', true).text('Saving...');
        $.ajax({
            url: "{{ route('branch.booking.save-payment') }}", method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                if (res?.success) toastr.success(res.success);
                $('#bankAccountId').val('');
                $('#bankPaidAmount, #bankPendingAmount, #bankNarration, #paymentProof, #chequeNo, #chequeDate, #chequeClearDate').val('');
                $('input[name="mode"][value="NEFT"]').prop('checked', true).trigger('change');
                initPaymentTable($('#leadId').val());
            },
            error: xhr => toastr.error(serverError(xhr, 'Payment save failed. Please try again.')),
            complete: () => $('#saveBankPaymentBtn').prop('disabled', false).text('Save')
        });
    });

    // =====================================================
    //  CONFIRM BOOKING
    // =====================================================
    $('#bookingForm').validate({
        rules: {
            leadId: { required: true },
            useraccountId: { required: true },
            paymentType: { required: true },
            financeLedgerId:  { required: true },
            financeschemeId:  { required: true },
            loanROI:          { required: true, number: true, min: 0 },
            processingCharge: { required: true, number: true, min: 0 },
            stampDuty:        { required: true, number: true, min: 0 },
            doCharge:         { required: true, number: true, min: 0 },
            otherCharge:      { required: true, number: true, min: 0 },
            tenureInMonth:    { required: true, number: true, min: 1 },
            marginMoney:      { required: true, number: true, min: 0 },
            financeAmount:    { required: true, number: true, min: 1 },
            emiAmount:        { required: true, number: true, min: 1 },
        },
        messages: {
            leadId: { required: "Please select lead no" },
            useraccountId: { required: "Please select party" },
            paymentType: { required: "Please select payment type" },
            financeLedgerId:  { required: 'Please select finance' },
            financeschemeId:  { required: 'Please select finance scheme' },
            loanROI:          { required: 'Please enter loan ROI', number: 'Numbers only' },
            processingCharge: { required: 'Please enter processing charge', number: 'Numbers only' },
            stampDuty:        { required: 'Please enter stamp duty', number: 'Numbers only' },
            doCharge:         { required: 'Please enter do charge', number: 'Numbers only' },
            otherCharge:      { required: 'Please enter other charge', number: 'Numbers only' },
            tenureInMonth:    { required: 'Please enter tenure', number: 'Numbers only', min: 'Tenure must be at least 1' },
            marginMoney:      { required: 'Please enter margin money', number: 'Numbers only' },
            financeAmount:    { required: 'Please enter finance amount', number: 'Numbers only', min: 'Finance amount must be greater than 0' },
            emiAmount:        { required: 'Please enter EMI amount', number: 'Numbers only', min: 'EMI must be greater than 0' },
        },
        errorClass: 'is-invalid', validClass: 'is-valid', errorElement: 'span',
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

            // disabled fields FormData me nahi jate -> pehle enable karo
            $('#financeLedgerId, #financeschemeId').prop('disabled', false);
            const fd = new FormData(form);
            lockFinanceFields();

            $.ajax({
                url: "{{ route('branch.booking.store') }}", method: 'POST', data: fd, contentType: false, processData: false,
                beforeSend: () => $('#leadSaveBtn').prop('disabled', true),
                success: function (res) {
                    toastr.success(res?.success || "Data saved successfully.");
                    setTimeout(() => { window.location.href = "{{ route('branch.booking') }}"; }, 700);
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
                    toastr.error('Error saving booking');
                },
                complete: () => $("#leadSaveBtn").prop("disabled", false)
            });
        }
    });

    // =====================================================
    //  EDIT PAYMENT
    // =====================================================
    $(document).on('click', '.edit-payment-btn', function () {
        const enc = $(this).data('id');
        $.get("{{ url('/branch/booking/payment') }}/" + enc, function (res) {
            if (res.verifyStatus !== 'Pending') return toastr.error('Only pending payments can be edited.');
            $('#editPaymentId').val(res.encrypted_id);
            $('#editPaymentDate').val(res.date);
            $('#editPaymentAmount').val(res.amount);
            $('#editPaymentForm .is-invalid, #editPaymentForm .is-valid').removeClass('is-invalid is-valid');
            $('#edit-date-error, #edit-amount-error').addClass('d-none').text('');
            $('#edit-payment').modal('show');
        }).fail(() => toastr.error('Failed to load payment details.'));
    });

    $('#editPaymentForm').validate({
        rules: { date: { required: true }, amount: { required: true, number: true, min: 1 } },
        messages: {
            date: { required: "Please select date" },
            amount: { required: "Please enter amount", number: "Enter valid amount", min: "Amount must be greater than 0" }
        },
        errorClass: 'is-invalid', validClass: 'is-valid', errorElement: 'span',
        errorPlacement: function (error, element) {
            const target = $(`#edit-${element.attr('name')}-error`);
            if (target.length) target.removeClass('d-none').html(error.text()); else error.insertAfter(element);
        },
        highlight: el => $(el).addClass('is-invalid').removeClass('is-valid'),
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#edit-${el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            $('#editPaymentSubmitBtn').prop('disabled', true);
            $.ajax({
                url: "{{ route('branch.booking.payment.update') }}", method: 'POST', data: new FormData(form),
                contentType: false, processData: false,
                success: function (res) {
                    $('#edit-payment').modal('hide');
                    toastr.success(res.success || 'Payment updated successfully.');
                    initPaymentTable($('#leadId').val());
                },
                error: function (xhr) {
                    const j = xhr.responseJSON || {};
                    if (xhr.status === 422) {
                        if (j.message && !j.errors) return toastr.error(j.message);
                        Object.keys(j.errors || {}).forEach(k => {
                            $(`#editPaymentForm [name="${k}"]`).addClass('is-invalid');
                            $(`#edit-${k}-error`).removeClass('d-none').text(j.errors[k][0]);
                        });
                    } else toastr.error('Update failed. Please try again.');
                },
                complete: () => $('#editPaymentSubmitBtn').prop('disabled', false)
            });
        }
    });

    // =====================================================
    //  CREATE ACCOUNT MODAL
    // =====================================================
    const UC = {!! json_encode($usercompany ?? null) !!};
    const getNameField = o => o.name ?? o.stateName ?? o.cityName ?? '';
    $('#countryId, #stateId, #cityId').select2({ width: '100%', dropdownParent: $('#create-account') });

    $('#countryId').on('change', function () {
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change');
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        if (!countryId) { $('#stateId').html('<option value="">Select State</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/states') }}/" + countryId)
            .done(function (states) {
                let html = '<option value="">Select State</option>';
                states.forEach(s => { html += `<option value="${s.id}" data-code="${s.iso2 ?? ''}">${getNameField(s)}</option>`; });
                $('#stateId').html(html).trigger('change');
                if (UC && UC.stateId) $('#stateId').val(UC.stateId).trigger('change');
            })
            .fail(() => $('#stateId').html('<option value="">Select State</option>').trigger('change'));
    });

    $('#stateId').on('change', function () {
        const stateId = $(this).val();
        $('#cityId').html('<option value="">Loading…</option>').trigger('change');
        if (!stateId) { $('#cityId').html('<option value="">Select City</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function (cities) {
                let html = '<option value="">Select City</option>';
                cities.forEach(c => { html += `<option value="${c.id}">${getNameField(c)}</option>`; });
                $('#cityId').html(html).trigger('change');
            })
            .fail(() => $('#cityId').html('<option value="">Select City</option>').trigger('change'));
    });

    if (UC && UC.countryId) $('#countryId').val(UC.countryId).trigger('change');

    $('#addCreateAccountForm').validate({
        rules: {
            accountName: { required: true, minlength: 2 },
            address1: { required: true, minlength: 2 },
            countryId: { required: true }, cityId: { required: true }, stateId: { required: true },
            email: { email: true },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10 },
            pincode: { required: true, number: true },
            GSTNo: { required: () => $('input[name="type"]:checked').val() === 'B2B', minlength: 15, maxlength: 15 },
        },
        messages: {
            mobileNo: { required: "Please enter mobile number", minlength: "Mobile number must be 10 digits", maxlength: "Mobile number must be 10 digits" },
            GSTNo: { required: "GST number is required for B2B", minlength: "GST number must be 15 characters", maxlength: "GST number must be 15 characters" },
        },
        errorClass: 'is-invalid', validClass: 'is-valid', errorElement: 'span',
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
            $('#addCreateAccountSubmitBtn').prop('disabled', true);
            $.ajax({
                url: "{{ route('branch.user-create-account.store') }}", method: 'POST', data: new FormData(form),
                contentType: false, processData: false,
                success: function (res) {
                    $('#create-account').modal('hide');
                    form.reset();
                    $('#addCreateAccountForm').validate().resetForm();
                    $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid').removeClass('is-valid is-invalid');
                    toastr.success((res && (res.success || res.message)) || 'Saved successfully');
                    getCustomerAccount();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            const el = $(`#addCreateAccountForm [name="${k}"]`);
                            if (!el.length) return;
                            el.addClass('is-invalid');
                            const target = $(`#add-${(el.attr('id') || k)}-error`);
                            if (target.length) target.removeClass('d-none').text(errs[k][0]);
                            else $(`<span class="text-danger small">${errs[k][0]}</span>`).insertAfter(el);
                        });
                    } else toastr.error('Save failed. Please try again.');
                },
                complete: () => $('#addCreateAccountSubmitBtn').prop('disabled', false)
            });
        }
    });

});
</script>
@endpush