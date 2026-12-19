@extends('layouts.app')
@section('title', 'Edit Booking')

@section('content')
<style>
    .hidden {
        display: none !important;
    }

    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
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
    .account-preview-pdf-box:hover { background: #fbe5e5; }
    .account-preview-pdf-box i { font-size: 28px; }
    .account-preview-pdf-box span { font-size: 11px; margin-top: 4px; color: #555; }
</style>

<div class="page-wrapper bg-light-blue">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Edit Booking</div>
            <a href="{{ route('booking') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="bookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-3">
                    <label class="form-label">Quotation No</label>
                    <input type="text" class="form-control require-feild" value="{{ $leadData->quotationNo }}" readonly>
                    <input type="hidden" name="leadId" id="leadId" value="{{ $leadData->id }}">
                    <input type="hidden" name="useraccountId" id="useraccountId" value="{{ $leadData->useraccountId }}">
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Model</label>
                    <input type="text" class="form-control require-feild" id="modelName" placeholder="Model" value="{{ $leadData->modelName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Variant</label>
                    <input type="text" class="form-control require-feild" id="variantName" placeholder="Variant" value="{{ $leadData->variantName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Colour</label>
                    <input type="text" class="form-control require-feild" id="colourName" placeholder="Colour" value="{{ $leadData->colourName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Customer Name</label>
                    <input type="text" class="form-control require-feild" id="customerName" placeholder="Customer Name" value="{{ $leadData->accountName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Mobile No</label>
                    <input type="text" class="form-control require-feild" id="mobileNo" placeholder="Mobile No" value="{{ $leadData->mobileNo }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">City</label>
                    <input type="text" class="form-control require-feild" id="cityName" placeholder="City" value="{{ $leadData->cityName }}" readonly>
                </div>

            </div>

            <div class="alert alert-warning d-none" id="bookingLockedNote">
                Vehicle delivery is already done, so payment type and finance details are view only.
                You can still add cash / bank payments below.
            </div>

            <div class="row mt-3">
                <div class="col-lg-3 mt-3">
                    <label class="form-label">Booking Payment Type</label>
                    <select class="form-select" name="paymentType" id="paymentType">
                        <option value="">Select Payment Type</option>
                        <option value="CASH">CASH</option>
                        <option value="BANK">BANK</option>
                        <option value="FINANCE">FINANCE</option>
                    </select>
                    <div id="add-paymentType-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="form-label">Receive Payment By</label>
                    {{-- name nahi hai: ye sirf cash / bank entry form dikhane ke liye hai, booking ke saath submit nahi hota --}}
                    <select class="form-select" id="entryMode">
                        <option value="">Select Cash / Bank</option>
                        <option value="CASH">CASH</option>
                        <option value="BANK">BANK</option>
                    </select>
                </div>
            </div>

            {{-- ===================== FINANCE SECTION ===================== --}}
            <div class="card card-body mt-3 d-none" id="financeDiv">
                <div class="row">
                    <div class="col-12 mb-2 d-none" id="downPaymentReceivedNote">
                        <span class="badge bg-success">Down payment received</span>
                        <small class="text-muted ms-2">Payment type, margin money and finance amount are locked.</small>
                    </div>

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

            {{-- ===================== CASH SECTION ===================== --}}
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

            {{-- ===================== BANK SECTION ===================== --}}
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
                            <tr>
                                <td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row justify-content-center mt-3" id="bookingUpdateWrap">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="bookingUpdateBtn" class="btn btn-primary px-4">Update Booking</button>
                </div>
            </div>

        </form>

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
$(function () {

    // ---------- Today's date (dd-mm-yyyy) ----------
    const d = new Date();
    const today = String(d.getDate()).padStart(2, '0') + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + d.getFullYear();
    $('#cashDate').val(today);
    $('#bankDate').val(today);

    let alreadyPaidTotal = 0;

    // ---------- Server state ----------
    const BK = {!! json_encode([
        'leadId'           => $leadData->id,
        'paymentType'      => $leadData->paymentType,
        'totalAmount'      => (float) $leadData->totalAmount,
        'financeLedgerId'  => (int) $leadData->financeLedgerId,
        'financeschemeId'  => (int) $leadData->financeschemeId,
        'loanROI'          => $leadData->loanROI,
        'marginMoney'      => (float) $leadData->marginMoney,
        'financeAmount'    => $leadData->financeAmount,
        'emiAmount'        => $leadData->emiAmount,
        'tenureInMonth'    => $leadData->tenureInMonth,
        'processingCharge' => $leadData->processingCharge,
        'stampDuty'        => $leadData->stampDuty,
        'doCharge'         => $leadData->doCharge,
        'otherCharge'      => $leadData->otherCharge,
        'isBooking'        => (int) ($booking->isBooking ?? 0),
        'downReceived'     => (int) ($booking->financeDownPaymentReceived ?? 0),
    ]) !!};

    const FINANCE_SCHEME_FIELDS = ['loanROI', 'processingCharge', 'stampDuty', 'doCharge', 'otherCharge', 'tenureInMonth'];
    const SCHEME_LIST_URL = "{{ route('finance-scheme.list') }}?financeLedgerId=";
    let financeMode = '';
    const r2 = n => Math.round(n * 100) / 100;

    // ---------- Locks ----------
    // Cash / bank payment entry (aur payment history) kabhi lock nahi hoti.
    // Vehicle delivery hone par sirf payment type + finance details + Update button lock hote hain.
    function applyLocks() {
        if (BK.isBooking === 1) {
            $('#bookingLockedNote').removeClass('d-none');
            $('#paymentType').prop('disabled', true);
            $('#financeDiv :input').prop('disabled', true);
            $('#bookingUpdateWrap').addClass('d-none');
            return;
        }
        if (BK.downReceived === 1) {
            $('#paymentType').prop('disabled', true);
            $('#marginMoney, #financeAmount').prop('readonly', true);
            $('#downPaymentReceivedNote').removeClass('d-none');
        }
    }

    // ---------- Booking payment type (sirf finance section control karta hai) ----------
    $('#paymentType').on('change', function () {
        const type = $(this).val();

        $('#financeDiv').toggleClass('d-none', type !== 'FINANCE');

        // CASH / BANK select karne par entry form bhi wahi khul jaye
        if (type === 'CASH' || type === 'BANK') {
            $('#entryMode').val(type).trigger('change');
        }
    });

    // ---------- Cash / Bank entry form (payment type se independent) ----------
    $('#entryMode').on('change', function () {
        const mode = $(this).val();

        $('#cashDiv').toggleClass('d-none', mode !== 'CASH');
        $('#bankDiv').toggleClass('d-none', mode !== 'BANK');

        if (mode === 'CASH') getAccount('CASH');
        if (mode === 'BANK') getAccount('BANK');
    });

    // =====================================================
    //  FINANCE
    // =====================================================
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

    function recalcEmi() {
        if (financeMode === 'manual') return;     // manual me EMI auto nahi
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

    // Saved finance data ko form me bharo (handlers trigger kiye bina)
    function initFinanceFromSaved() {
        if (BK.paymentType !== 'FINANCE') return;

        $('#financeLedgerId').val(BK.financeLedgerId || '').trigger('change.select2');
        if (!BK.financeLedgerId) return;

        $.getJSON(SCHEME_LIST_URL + BK.financeLedgerId).done(function (res) {
            let html = '<option value="">Select Finance Scheme</option>';
            res.forEach(f => { html += `<option value="${f.id}">${f.schemeName}</option>`; });
            $('#financeschemeId').html(html);

            if (BK.financeschemeId) {
                $('#financeschemeId').val(BK.financeschemeId).trigger('change.select2');

                $('#loanROI').val(BK.loanROI);
                $('#processingCharge').val(BK.processingCharge);
                $('#stampDuty').val(BK.stampDuty);
                $('#doCharge').val(BK.doCharge);
                $('#otherCharge').val(BK.otherCharge);
                $('#tenureInMonth').val(BK.tenureInMonth);
                $('#marginMoney').val(BK.marginMoney);
                $('#financeAmount').val(BK.financeAmount);
                $('#emiAmount').val(BK.emiAmount);

                $.get('/get-finance-scheme/' + BK.financeschemeId, function (r) {
                    setFinanceFieldsMode(((r.data || {}).valueType === 'manual') ? 'manual' : 'auto');
                });
            } else {
                $('#financeschemeId').trigger('change.select2');
                setFinanceFieldsMode('');
            }

            calculateFinanceInvoiceAmount();
            updateDownPaymentUi();
        });
    }

    function loadFinanceScheme(ledgerId) {
        const empty = '<option value="">Select Finance Scheme</option>';
        if (!ledgerId) {
            $('#financeschemeId').html(empty).trigger('change');
            return;
        }
        $.getJSON(SCHEME_LIST_URL + ledgerId)
            .done(function (res) {
                let html = empty;
                res.forEach(f => { html += `<option value="${f.id}">${f.schemeName}</option>`; });
                $('#financeschemeId').html(html).trigger('change');
            })
            .fail(function () { $('#financeschemeId').html(empty).trigger('change'); });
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
            const dt   = res.data || {};
            const mode = (dt.valueType === 'manual') ? 'manual' : 'auto';
            setFinanceFieldsMode(mode);

            if (mode === 'auto') {
                $('#loanROI').val(dt.loanROI);
                $('#processingCharge').val(dt.processingCharge);
                $('#stampDuty').val(dt.stampDuty);
                $('#doCharge').val(dt.doCharge);
                $('#otherCharge').val(dt.otherCharge);
                $('#tenureInMonth').val(dt.emiMonth);
            } else {
                FINANCE_SCHEME_FIELDS.forEach(f => $('#' + f).val(''));
                $('#emiAmount').val('');
            }

            if (BK.downReceived === 1) {
                $('#marginMoney').val(BK.marginMoney);
                calculateFinanceValues('margin');
            } else {
                calculateFinanceValues('');
            }
            calculateFinanceInvoiceAmount();
            updateDownPaymentUi();
        });
    });

    $('#processingCharge, #stampDuty, #doCharge, #otherCharge').on('input', calculateFinanceInvoiceAmount);
    $('#tenureInMonth').on('input', recalcEmi);
    $('#marginMoney').on('input',  function () { calculateFinanceValues('margin');  updateDownPaymentUi(); });
    $('#financeAmount').on('input', function () { calculateFinanceValues('finance'); updateDownPaymentUi(); });

    // ---------- Down payment (Received / Pending) ----------
    function getDpPending() {
        const margin = parseFloat($('#marginMoney').val()) || 0;
        return Math.max(r2(margin - alreadyPaidTotal), 0);
    }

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
        const pending = refreshDownPayment();     // Received / Pending hamesha dikhe (locked ho tab bhi)

        if (BK.downReceived === 1 || BK.isBooking === 1) {
            $('.financePaymentStatusDiv').addClass('d-none');
            return;
        }

        if (pending > 0) {
            $('.financePaymentStatusDiv').removeClass('d-none');
            if ($('input[name="paymentStatus"]:checked').val() === 'Received') {
                fillDownSplit(pending);
            }
        } else {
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

    // =====================================================
    //  CASH / BANK (turant payment save)
    // =====================================================
    $('#cashPaidAmount').on('input', recalcPendingAmounts);
    $('#bankPaidAmount').on('input', recalcPendingAmounts);

    $('input[name="mode"]').on('change', function () {
        const isCheque = ($(this).val() === 'CHEQUE');
        $('#chequeNoDiv, #chequeDateDiv, #chequeClearDateDiv').toggleClass('d-none', !isCheque);
    });

    function getAccount(paymentMode) {
        const groupId = (paymentMode === 'BANK') ? 1 : 4;
        const $sel    = (paymentMode === 'BANK') ? $('#bankAccountId') : $('#cashAccountId');
        if (!$sel.length) return;

        $.ajax({
            url: "{{ url('create-account/group-account-list') }}/" + groupId,
            type: "GET",
            dataType: "json",
            success: function (list) {
                $sel.html('<option value="">Select Account</option>');
                (list || []).forEach(c => $sel.append(`<option value="${c.id}">${c.accountName}</option>`));
                $sel.trigger('change');
            },
            error: function () { toastr.error('Failed to load account'); }
        });
    }

    // ===============================
    // PAYMENT HISTORY
    // ===============================
    function initPaymentTable(leadId) {
        if (!leadId) return;

        const tbody = $('#paymentDetailsTable tbody');
        tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

        $.ajax({
            url: "{{ route('booking.payment-history') }}",
            type: "GET",
            data: { leadId: leadId },
            success: function (res) {
                tbody.empty();
                alreadyPaidTotal = 0;

                if (!res.data || res.data.length === 0) {
                    tbody.html(`<tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>`);
                    recalcPendingAmounts();
                    updateDownPaymentUi();
                    return;
                }

                $.each(res.data, function (index, row) {

                    let proofHtml = '-';
                    if (row.paymentProof) {
                        proofHtml = `<a href="/${row.paymentProof}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-eye"></i> View
                                    </a>`;
                    }

                    alreadyPaidTotal += parseFloat(row.amount) || 0;
                    const amount = row.amount ? parseFloat(row.amount).toLocaleString('en-IN') : '0';

                    const enc = row.encrypted_id;
                    const url = "{{ route('voucher.preview', ':id') }}".replace(':id', enc);

                    const isPending = row.verifyStatus === 'Pending';

                    const editBtn = isPending
                        ? `<a class="p-2 edit-payment-btn" href="javascript:void(0)" data-id="${enc}" title="Edit">
                                <i class="ti ti-edit fs-20"></i>
                           </a>`
                        : `<a class="p-2 disabled" href="javascript:void(0)" style="pointer-events:none; opacity:0.4; cursor:not-allowed;" title="Verified payment can't be edited">
                                <i class="ti ti-edit fs-20"></i>
                           </a>`;

                    tbody.append(`<tr>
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
                    </tr>`);
                });

                recalcPendingAmounts();
                updateDownPaymentUi();
            },
            error: function () {
                tbody.html('<tr><td colspan="16" class="text-center text-danger">Failed to load payment history.</td></tr>');
            }
        });
    }

    function recalcPendingAmounts() {
        // ---- CASH ----
        const cashQ    = parseFloat($('#cashQuotationAmount').val()) || 0;
        const cashPaid = parseFloat($('#cashPaidAmount').val()) || 0;
        $('#cashPendingAmount').val(Math.max(cashQ - (alreadyPaidTotal + cashPaid), 0));

        // ---- BANK ----
        const bankQ    = parseFloat($('#bankQuotationAmount').val()) || 0;
        const bankPaid = parseFloat($('#bankPaidAmount').val()) || 0;
        $('#bankPendingAmount').val(Math.max(bankQ - (alreadyPaidTotal + bankPaid), 0));
    }

    // ===============================
    // CASH PAYMENT — SAVE
    // ===============================
    $('#saveCashPaymentBtn').on('click', function () {

        if (!$('#leadId').val())         { toastr.error('Quotation not found.'); return; }
        if (!$('#cashDate').val())       { toastr.error('Please select Date.'); return; }
        if (!$('#useraccountId').val())  { toastr.error('Party not found for this booking.'); return; }
        if (!$('#cashAccountId').val())  { toastr.error('Please select Cash Account.'); return; }
        if (!$('#cashPaidAmount').val() || parseFloat($('#cashPaidAmount').val()) <= 0) {
            toastr.error('Please enter valid Paid Amount.');
            return;
        }

        const fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('leadId', $('#leadId').val());
        fd.append('cashDate', $('#cashDate').val());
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
            success: function (res) {
                if (res?.success) toastr.success(res.success);

                $('#cashAccountId').val('').trigger('change');
                $('#cashPaidAmount').val('');
                $('#cashPendingAmount').val('');
                $('#cashNarration').val('');

                initPaymentTable($('#leadId').val());
            },
            error: function () { toastr.error('Payment save failed. Please try again.'); },
            complete: function () { $('#saveCashPaymentBtn').prop('disabled', false).text('Save'); }
        });
    });

    // ===============================
    // BANK PAYMENT — SAVE
    // ===============================
    $('#saveBankPaymentBtn').on('click', function () {

        if (!$('#leadId').val())         { toastr.error('Quotation not found.'); return; }
        if (!$('#bankDate').val())       { toastr.error('Please select Date.'); return; }
        if (!$('#useraccountId').val())  { toastr.error('Party not found for this booking.'); return; }
        if (!$('#bankAccountId').val())  { toastr.error('Please select Bank Account.'); return; }
        if (!$('#bankPaidAmount').val() || parseFloat($('#bankPaidAmount').val()) <= 0) {
            toastr.error('Please enter valid Paid Amount.');
            return;
        }

        const mode = $('input[name="mode"]:checked').val();
        if (mode === 'CHEQUE') {
            if (!$('#chequeNo').val())        { toastr.error('Please enter Cheque No.'); return; }
            if (!$('#chequeDate').val())      { toastr.error('Please enter Cheque Date.'); return; }
            if (!$('#chequeClearDate').val()) { toastr.error('Please enter Cheque Clear Date.'); return; }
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

        const proofFile = $('#paymentProof')[0].files[0];
        if (proofFile) fd.append('paymentProof', proofFile);

        $('#saveBankPaymentBtn').prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('booking.save-payment') }}",
            method: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            success: function (res) {
                if (res?.success) toastr.success(res.success);

                $('#bankAccountId').val('').trigger('change');
                $('#bankPaidAmount').val('');
                $('#bankPendingAmount').val('');
                $('#bankNarration').val('');
                $('#paymentProof').val('');
                $('#chequeNo').val('');
                $('#chequeDate').val('');
                $('#chequeClearDate').val('');
                $('input[name="mode"][value="NEFT"]').prop('checked', true).trigger('change');

                initPaymentTable($('#leadId').val());
            },
            error: function () { toastr.error('Payment save failed. Please try again.'); },
            complete: function () { $('#saveBankPaymentBtn').prop('disabled', false).text('Save'); }
        });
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
            error: function () { toastr.error('Failed to load payment details.'); }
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
            amount: { required: "Please enter amount", number: "Enter valid amount", min: "Amount must be greater than 0" }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const target = $(`#edit-${element.attr('name')}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
            }
        },
        highlight:   function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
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
                            $(`#editPaymentForm [name="${k}"]`).addClass('is-invalid');
                            $(`#edit-${k}-error`).removeClass('d-none').text(errs[k][0]);
                        });
                    } else {
                        toastr.error('Update failed. Please try again.');
                    }
                },
                complete: function () { $('#editPaymentSubmitBtn').prop('disabled', false); }
            });
        }
    });

    // =====================================================
    //  UPDATE BOOKING (validate + submit)
    // =====================================================
    $('#bookingForm').validate({
        rules: {
            paymentType:       { required: true },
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
            paymentType:       { required: 'Please select payment type' },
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
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
            }
        },
        highlight:   function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            const fd = new FormData(form);
            fd.set('paymentType', $('#paymentType').val());   // disabled hone par bhi jaye

            $.ajax({
                url: "{{ route('booking.update') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#bookingUpdateBtn').prop('disabled', true); },
                success: function (res) {
                    toastr.success(res?.success || 'Booking updated successfully.');
                    setTimeout(function () { window.location.reload(); }, 700);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.error) {
                        toastr.error(xhr.responseJSON.error);
                        return;
                    }
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                $(`#add-${el.attr('id') || k}-error`).removeClass('d-none').text(errs[k][0]);
                            }
                        });
                        return;
                    }
                    toastr.error('Update failed. Please try again.');
                },
                complete: function () { $('#bookingUpdateBtn').prop('disabled', false); }
            });
        }
    });

    // =====================================================
    //  PAGE INIT  (handlers register hone ke baad)
    // =====================================================
    $('#totalAmountFinance, #cashQuotationAmount, #bankQuotationAmount').val(BK.totalAmount);
    $('#paymentType').val(BK.paymentType || '');

    loadFinanceAccounts(4, $('#financeCashAccountId'));   // Cash group
    loadFinanceAccounts(1, $('#financeBankAccountId'));   // Bank group

    initPaymentTable(BK.leadId);
    initFinanceFromSaved();
    $('#paymentType').trigger('change');   // CASH/BANK ho to entryMode bhi set ho jata hai
    applyLocks();

}); // end ready
</script>
@endpush