@extends('branch.layouts.app')
@section('title', 'Payment')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Payment Register</div>
                </div>
            </div>
            @if(session('allow_switch'))
                <div class="module-toggle me-2">
                    <input type="radio" id="mod_all" name="moduleType" value="all" checked>
                    <input type="radio" id="mod_sales" name="moduleType" value="sales">
                    <input type="radio" id="mod_workshop" name="moduleType" value="workshop">

                    <div class="toggle-bg"></div>

                    <label for="mod_all">All</label>
                    <label for="mod_sales">Sales</label>
                    <label for="mod_workshop">Workshop</label>
                </div>
            @endif
            <div class="me-2">
                <select class="form-select" id="voucherFilter">
                    <option value="all">All Payment</option>
                    <option value="CASH">Cash Payment</option>
                    <option value="BANK">Bank Payment</option>
                </select>
            </div>
            <ul class="table-top-head">
                <li class="export-item d-none">
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="cash-payment-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li class="export-item d-none">
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="cash-payment-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#add-payment">
                    <i class="ti ti-circle-plus me-1"></i>Add Payment</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="paymentTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Cash / Bank Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Payment Mode</th>
                                <th>Cheque No</th>
                                <th>Cheque Date</th>
                                <th>Cheque Clear Date</th>
                                <th>Narration</th>
                                <th>Payment Proof</th>
                                <th>Invoice Available</th>
                                <th>Invoice Status</th>
                                <th class="no-sort text-center">Invoice</th>
                                <th>Created Type</th>
                                <th>Created By</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- add payment -->
<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="add-payment" style="width:800px; max-width:100%;">
    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white" id="addPaymentTitle">Add Cash Payment</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="addPaymentForm" enctype="multipart/form-data" autocomplete="off"
          class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf

        <input type="hidden" id="editPaymentRealId">
        <div class="offcanvas-body">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Type</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="paymentVoucher" id="voucherCash" value="CASH" checked>
                            <label class="form-check-label" for="voucherCash">Cash Payment</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="paymentVoucher" id="voucherBank" value="BANK">
                            <label class="form-check-label" for="voucherBank">Bank Payment</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Manual" checked>
                            <label class="form-check-label">Manual</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Lead">
                            <label class="form-check-label">Booking Cancel</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Stock Transfer">
                            <label class="form-check-label">Stock Transfer</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Spare Part Purchase">
                            <label class="form-check-label">Purchase</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3 d-none" id="leadIdDiv">
                    <label class="form-label">Booking No.</label>
                    <select class="form-select" name="leadId" id="leadId">
                        <option value="">Select Booking No.</option>
                        @foreach($leadList as $lead)
                            <option value="{{ $lead->id }}">{{ $lead->bookingNo }}</option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-md-6 mb-3 d-none" id="stocktransferIdDiv">
                    <label class="form-label">Stock Transfer Code</label>
                    <select class="form-select" name="stocktransferId" id="stocktransferId">
                        <option value="">Select Stock Transfer Code</option>
                        @foreach($stocktransferList as $st)
                            <option value="{{ $st->id }}">{{ $st->stockTransferCode }}</option>
                        @endforeach
                    </select>
                    <div id="add-stocktransferId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-md-12 mb-3 d-none" id="purchaseIdDiv">
                    <label class="form-label">Purchase Bill No.</label>
                    <select class="form-select" name="sparepartpurchaseId" id="sparepartpurchaseId">
                        <option value="">Select Purchase Bill</option>
                    </select>
                    <div id="add-sparepartpurchaseId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label" id="accountLabel">Cash Account</label>
                    <select class="form-select" name="accountId" id="accountId"></select>
                    <div id="add-accountId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Voucher No.</label>
                    <input type="text" class="form-control" placeholder="Voucher No." name="unicode" id="unicode" readonly>
                    <div id="add-unicode-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="date" id="date" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <div class="mb-3" style="border: 1px dashed #003399"></div>

            <div class="row">
                <div class="col-md-8 mb-3 d-none" id="companyPartyDiv">
                    <label class="form-label mb-2">Opp. Account</label>
                    <input type="text" class="form-control" value="{{ $usercompany->companyName ?? '' }}" readonly>
                </div>
                <div class="col-md-8 mb-3" id="oppAccountDiv">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Opp. Account</label>
                        <label class="form-label mb-0 text-end text-red" id="balanceLabel"></label>
                    </div>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select" name="useraccountId" id="useraccountId">
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="col-2 d-flex">
                            <a class="btn btn-outline-secondary" id="add-party-btn" href="javascript:void(0);">+</a>
                        </div>
                    </div>
                    <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text" class="form-control" placeholder="Amount" name="amount" id="amount">
                    <div id="add-amount-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <!-- sirf Bank Payment -->
            <div class="row bank-only d-none">
                <div class="col-md-12 mb-3">
                    <label class="me-3 fw-bold">Mode:</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $mode)
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="{{ $mode }}" @checked($mode === 'NEFT')>
                                <label class="form-check-label">{{ $mode }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-4 mb-3 cheque-field d-none">
                    <label class="form-label">Cheque No.</label>
                    <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                    <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3 cheque-field d-none">
                    <label class="form-label">Cheque Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3 cheque-field d-none">
                    <label class="form-label">Cheque Clear Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Payment Proof</label>
                    <input type="file" class="form-control" name="paymentProof" id="paymentProof" accept="image/*,application/pdf">
                    <div id="add-paymentProof-error" class="invalid-feedback d-none"></div>
                    <div id="currentProofLink" class="mt-1 d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Narration</label>
                    <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                    <div id="add-narration-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Invoice Available</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="invoiceAvailable" value="Yes">
                            <label class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="invoiceAvailable" value="No" checked>
                            <label class="form-check-label">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3 d-none" id="invoiceFileDiv">
                    <label class="form-label">Invoice Upload</label>
                    <input type="file" class="form-control" name="invoiceFile" id="invoiceFile" accept="image/*,application/pdf">
                    <div id="add-invoiceFile-error" class="invalid-feedback d-none"></div>
                    <div id="currentInvoiceLink" class="mt-1 d-none"></div>
                </div>
                <div class="col-md-6 mb-3 d-none" id="paymentGroupDiv">
                    <label class="form-label">Payment Group</label>
                    <select class="form-select" name="paymentgroupId" id="paymentgroupId"></select>
                    <div id="add-paymentgroupId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
        </div>

        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary w-50" id="addPaymentSubmit">Add Cash Payment</button>
        </div>
    </form>
</div>

<!-- upload invoice -->
<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="edit-payment" style="width:800px; max-width:100%;">
    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white">Upload Invoice</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="editPaymentForm" enctype="multipart/form-data" autocomplete="off"
          class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf
        <input type="hidden" id="edit_encrypted_id">
        <div class="offcanvas-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Type</label>
                    <input type="text" class="form-control" id="e_voucherType" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Payment Type</label>
                    <input type="text" class="form-control" id="e_managePayment" disabled>
                </div>
                <div class="col-md-4 mb-3 d-none" id="e_bookingDiv">
                    <label class="form-label">Booking No.</label>
                    <input type="text" class="form-control" id="e_bookingNo" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label" id="e_accountLabel">Cash Account</label>
                    <input type="text" class="form-control" id="e_cashAccount" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Voucher No.</label>
                    <input type="text" class="form-control" id="e_unicode" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date</label>
                    <input type="text" class="form-control" id="e_date" disabled>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Opp. Account</label>
                    <input type="text" class="form-control" id="e_oppAccount" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text" class="form-control" id="e_amount" disabled>
                </div>
            </div>
            <div class="row e-bank-only d-none">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Mode</label>
                    <input type="text" class="form-control" id="e_mode" disabled>
                </div>
                <div class="col-md-3 mb-3 e-cheque d-none">
                    <label class="form-label">Cheque No.</label>
                    <input type="text" class="form-control" id="e_chequeNo" disabled>
                </div>
                <div class="col-md-3 mb-3 e-cheque d-none">
                    <label class="form-label">Cheque Date</label>
                    <input type="text" class="form-control" id="e_chequeDate" disabled>
                </div>
                <div class="col-md-3 mb-3 e-cheque d-none">
                    <label class="form-label">Cheque Clear Date</label>
                    <input type="text" class="form-control" id="e_chequeClearDate" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Narration</label>
                    <input type="text" class="form-control" id="e_narration" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Payment Proof</label>
                    <div>
                        <a id="e_paymentProofLink" href="#" target="_blank" class="btn btn-outline-secondary btn-sm d-none">
                            <i class="ti ti-eye"></i> View Payment Proof
                        </a>
                        <span id="e_paymentProofNone" class="text-muted d-none">-</span>
                    </div>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Invoice Available</label>
                    <input type="text" class="form-control" id="e_invoiceAvailable" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Invoice Upload <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" name="invoiceFile" id="e_invoiceFile" accept="image/*,application/pdf">
                    <div id="edit-invoiceFile-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3" id="e_paymentGroupDiv">
                    <label class="form-label">Payment Group</label>
                    <input type="text" class="form-control" id="e_paymentGroup" disabled>
                </div>
            </div>
        </div>
        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary w-50" id="editPaymentSubmit">Upload Invoice</button>
        </div>
    </form>
</div>

<!-- create account -->
<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="create-account" style="width:800px; max-width:100%;">
    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white">Create Account</h5>
            <button type="button" class="btn-close offcanvas-btn-close" id="createAccountCloseBtn" aria-label="Close"></button>
        </div>
    </div>

    <form id="addCreateAccountForm" enctype="multipart/form-data" autocomplete="off"
          class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf
        <div class="offcanvas-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Account Name</label>
                    <input type="text" class="form-control dark-border" placeholder="Enter Account Name" name="accountName" id="accountName">
                    <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Mobile</label>
                    <input type="text" class="form-control dark-border" placeholder="Mobile" name="mobileNo" id="mobileNo">
                    <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="text" class="form-control dark-border" placeholder="Email" name="email" id="email">
                    <div id="add-email-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Group</label>
                    <select class="form-select dark-border" name="groupId" id="groupId">
                        <option value="">Loading groups…</option>
                    </select>
                    <div id="add-groupId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Country</label>
                    <select class="form-select dark-border" id="countryId" name="countryId">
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
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">State</label>
                    <select class="form-select dark-border" id="stateId" name="stateId">
                        <option value="">Select State</option>
                    </select>
                    <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">City</label>
                    <select class="form-select dark-border" name="cityId" id="cityId">
                        <option value="">Select City</option>
                    </select>
                    <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Address</label>
                    <input type="text" class="form-control dark-border" placeholder="Enter Address" name="address1" id="address1">
                    <div id="add-address1-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Pincode</label>
                    <input type="text" class="form-control dark-border" placeholder="Pincode" name="pincode" id="pincode">
                    <div id="add-pincode-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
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
                <div class="col-md-6 mb-3 d-none" id="gstNoWrapper">
                    <label class="form-label fw-bold">GST No.</label>
                    <div class="input-group">
                        <input type="text" class="form-control dark-border" placeholder="GST Number" name="GSTNo" id="GSTNo">
                        <button type="button" class="btn btn-outline-success">Verify</button>
                    </div>
                    <div id="add-GSTNo-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
        </div>
        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" id="createAccountCancelBtn">Cancel</button>
            <button type="submit" class="btn btn-primary w-50" id="addCreateAccountSubmitBtn">Create Account</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(function () {

    const IS_CLOSED   = @json($isClosed);
    const ASSET_BASE  = "{{ rtrim(asset(''), '/') }}/";
    const ACCOUNTS    = { CASH: @json($useraccountCashList), BANK: @json($useraccountBankList) };
    const GROUPS      = { CASH: @json($cashGroupList), BANK: @json($bankGroupList) };
    const PASSED_GROUP_ID = "30";

    const d = new Date();
    const today = `${String(d.getDate()).padStart(2, '0')}-${String(d.getMonth() + 1).padStart(2, '0')}-${d.getFullYear()}`;
    $('#date').val(today);

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const esc = (v) => $('<div>').text(v ?? '').html();
    const fileUrl = (p) => ASSET_BASE + String(p).replace(/^\/+/, '');
    const currentVoucher = () => $('input[name="paymentVoucher"]:checked').val();
    let editId = null;   // null = Add mode, otherwise encrypted id

    /* ───────── Select2 ───────── */
    function initSelect2(selector, parent, extra) {
        const el = $(selector);
        if (el.hasClass('select2-hidden-accessible')) el.select2('destroy');
        el.select2(Object.assign({ width: '100%', dropdownParent: $(parent) }, extra || {}));
    }
    initSelect2('#accountId', '#add-payment');
    initSelect2('#leadId', '#add-payment');
    initSelect2('#sparepartpurchaseId', '#add-payment', { placeholder: 'Select Purchase Bill' });
    initSelect2('#stocktransferId', '#add-payment');
    initSelect2('#useraccountId', '#add-payment', {
        placeholder: 'Select Opp. Account',
        templateResult: formatOptionPayment,
        templateSelection: formatSelectionPayment,
        escapeMarkup: (m) => m
    });

    /* ───────── Cash / Bank switch ───────── */
    function fillSelect(selector, list, textKey, placeholder) {
        let html = `<option value="">${placeholder}</option>`;
        (list || []).forEach((i) => html += `<option value="${i.id}">${esc(i[textKey])}</option>`);
        $(selector).html(html).trigger('change.select2');
    }

    function toggleCheque() {
        const show = currentVoucher() === 'BANK' && $('input[name="mode"]:checked').val() === 'CHEQUE';
        $('.cheque-field').toggleClass('d-none', !show).find('input').prop('disabled', !show);
    }

    function setVoucherType() {
        const type = currentVoucher();
        const isBank = type === 'BANK';
        const label = isBank ? 'Bank' : 'Cash';

        $('#addPaymentTitle').text(`${editId ? 'Edit' : 'Add'} ${label} Payment`);
        $('#addPaymentSubmit').text(`${editId ? 'Update' : 'Add'} ${label} Payment`);
        $('#accountLabel').text(`${label} Account`);
        fillSelect('#accountId', ACCOUNTS[type], 'accountName', `Select ${label} Account`);

        const groups = GROUPS[type] || [];
        fillSelect('#paymentgroupId', groups, 'groupName', 'Select Payment Group');
        $('#paymentGroupDiv').toggleClass('d-none', groups.length === 0);
        $('#paymentgroupId').prop('disabled', groups.length === 0);

        // Cash me bank fields hide + disable (submit nahi honge)
        $('.bank-only').toggleClass('d-none', !isBank).find('input').prop('disabled', !isBank);
        toggleCheque();

        $('#accountId, #paymentgroupId').removeClass('is-valid is-invalid');
        $('#add-accountId-error, #add-paymentgroupId-error').addClass('d-none').text('');
    }

    function loadUnicode() {
        if (editId) return;
        const type = currentVoucher();
        $('#unicode').val('');
        const url = "{{ route('branch.cash-receipt.unicode', ':type') }}".replace(':type', encodeURIComponent(type + ' PAYMENT'));
        $.getJSON(url)
            .done((res) => { if (type === currentVoucher() && res.unicode) $('#unicode').val(res.unicode); })
            .fail(() => toastr.error('Failed to fetch voucher number'));
    }

    $('input[name="paymentVoucher"]').on('change', function () { setVoucherType(); loadUnicode(); });
    $('input[name="mode"]').on('change', toggleCheque);
    $('#add-payment').on('shown.bs.offcanvas', loadUnicode);
    setVoucherType();

    /* ───────── Accounts ───────── */
    function getAccount() {
        return $.getJSON("{{ route('branch.create-account.account-list') }}", { managePayment: $('input[name="managePayment"]:checked').val() })
            .done(function (list) {
                let html = '<option value="">Select</option>';
                list.forEach(function (ac) {
                    const left = esc(`${ac.accountName} (${ac.mobileNo ?? ''})`);
                    const right = esc(`${ac.balance ?? ''} ${ac.drOrCr ?? ''}`);
                    html += `<option value="${ac.id}" data-left="${left}" data-right="${right}">${left}</option>`;
                });
                $('#useraccountId').html(html).trigger('change.select2');
            })
            .fail(() => $('#useraccountId').html('<option value="">Select</option>').trigger('change.select2'));
    }
    getAccount();

    $('#useraccountId').on('change', function () {
        const balance = $(this).find(':selected').data('right');
        $('#balanceLabel').html('<span style="color:#003399">Balance : </span> ' + esc(balance || 0));
    });

    function makeSelect2ReadOnly(selector) {
        const s2 = $(selector).data('select2');
        if (!s2) return;
        $(selector).on('select2:opening.readonly', (e) => e.preventDefault());
        s2.$container.addClass('readonly-select');
    }
    function removeSelect2ReadOnly(selector) {
        const s2 = $(selector).data('select2');
        if (!s2) return;
        $(selector).off('select2:opening.readonly');
        s2.$container.removeClass('readonly-select');
    }

    /* ───────── Manual / Booking / Stock Transfer / Purchase ───────── */
    function toggleManageUI(mode) {
        const isPurchase = mode === 'Spare Part Purchase';
        $('#leadIdDiv').toggleClass('d-none', mode !== 'Lead');
        $('#stocktransferIdDiv').toggleClass('d-none', mode !== 'Stock Transfer');
        $('#purchaseIdDiv, #companyPartyDiv').toggleClass('d-none', !isPurchase);
        $('#oppAccountDiv').toggleClass('d-none', isPurchase);
        $('#sparepartpurchaseId').html('<option value="">Select Purchase Bill</option>').trigger('change.select2');
        removeSelect2ReadOnly('#useraccountId');
        $('#leadId, #stocktransferId, #useraccountId').val('').trigger('change');
        $('#amount').val('');
    }

    function loadPurchaseBills(selected, onDone) {
        $.getJSON("{{ route('branch.payment.purchase-bills') }}", {
            excludePaymentId: editId ? ($('#editPaymentRealId').val() || '') : ''
        })
        .done(function (list) {
            if ($('input[name="managePayment"]:checked').val() !== 'Spare Part Purchase') return;
            let html = '<option value="">Select Purchase Bill</option>';
            (list || []).forEach((b) => html += `<option value="${b.id}" data-pending="${b.pending}">${esc(b.label)}</option>`);
            $('#sparepartpurchaseId').html(html);
            if (selected) $('#sparepartpurchaseId').val(String(selected));
            $('#sparepartpurchaseId').trigger('change.select2');
            if (onDone) onDone();
        })
        .fail(() => toastr.error('Failed to load purchase bills'));
    }

    $('input[name="managePayment"]').on('change', function () {
        toggleManageUI(this.value);
        getAccount();
        if (this.value === 'Spare Part Purchase') loadPurchaseBills();
    });

    $('#sparepartpurchaseId').on('change', function () {
        $('#amount').val($(this).find(':selected').data('pending') || '');
    });

    $('#stocktransferId').on('change', function () {
        const id = $(this).val();
        if (!id) return;
        $.getJSON("/branch/get-vehicle-stock-transfer/" + id).done(function (res) {
            if (!res.useraccountId) return;
            $('#useraccountId').val(res.useraccountId).trigger('change');
            makeSelect2ReadOnly('#useraccountId');
        });
    });

    $('#leadId').on('change', function () {
        const leadId = $(this).val();
        if (!leadId) return;
        $.getJSON("/branch/get-lead-details/" + leadId).done(function (res) {
            if (res.useraccountId) {
                $('#useraccountId').val(res.useraccountId).trigger('change');
                makeSelect2ReadOnly('#useraccountId');
            }
        });
    });

    $('input[name="invoiceAvailable"]').on('change', function () {
        const yes = $(this).val() === 'Yes';
        $('#invoiceFileDiv').toggleClass('d-none', !yes);
        if (!yes) $('#invoiceFile').val('');
    });

    /* ───────── DataTable ───────── */
    let moduleType = 'all';

    if ($.fn.DataTable.isDataTable('#paymentTable')) $('#paymentTable').DataTable().destroy();

    const textCol = (name) => ({ data: name, name: name });
    const fileCol = (name, title) => ({
        data: name, orderable: false, searchable: false, className: 'text-center action-table-data',
        render: (data) => data
            ? `<div class="edit-delete-action"><a href="${fileUrl(data)}" target="_blank" rel="noopener noreferrer" class="p-2" title="${title}"><i class="ti ti-eye fs-18"></i></a></div>`
            : '<span class="text-muted">-</span>'
    });

    const table = $('#paymentTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch.payment.data') }}",
            data: function (d) {
                d.moduleType = moduleType;
                d.voucherFilter = $('#voucherFilter').val();
            }
        },
        columns: [
            { data: null, orderable: true, searchable: false, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            textCol('date'),
            textCol('unicode'),
            {
                data: 'voucherType', name: 'voucherType',
                render: (data, type, row) => {
                    const badge = data === 'BANK PAYMENT' ? 'bg-primary' : 'bg-info';
                    return `<span class="badge ${badge}">${esc(data)}</span><br><small>${esc(row.paymentCollectedByModules)}</small>`;
                }
            },
            textCol('byAccountName'),
            textCol('accountName'),
            textCol('amount'),
            { data: 'mode', orderable: false },
            { data: 'chequeNo', orderable: false },
            { data: 'chequeDate', orderable: false },
            { data: 'chequeClearDate', orderable: false },
            { data: 'narration', orderable: false, className: 'text-start', render: (data) => `<div class="wrap-250">${esc(data)}</div>` },
            fileCol('paymentProof', 'View Payment Proof'),
            {
                data: 'invoiceAvailable', orderable: false, className: 'text-center',
                render: (data) => data === 'Yes' ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'
            },
            {
                data: 'invoiceStatus', orderable: false, className: 'text-center',
                render: (data) => {
                    if (data === 'Verified') return '<span class="badge bg-success">Verified</span>';
                    if (data === 'Pending') return '<span class="badge bg-warning text-dark">Pending</span>';
                    return '';
                }
            },
            fileCol('invoiceFile', 'View Invoice'),
            { data: 'createdType', orderable: false },
            { data: 'createdByName', orderable: false },
            {
                data: null, orderable: false, searchable: false, className: 'text-center action-table-data',
                render: (data, type, row) => {
                    const url = "{{ route('branch.voucher.preview', ':id') }}".replace(':id', row.encrypted_id);
                    let btns = '';

                    if (!IS_CLOSED && row.canModify) {
                        btns += `<a class="p-2 edit-payment-btn me-1" href="javascript:void(0);" data-id="${row.encrypted_id}" title="Edit"><i data-feather="edit"></i></a>`;
                        btns += `<a class="p-2 delete-payment-btn me-1 text-danger" href="javascript:void(0);" data-id="${row.encrypted_id}" title="Delete"><i data-feather="trash-2"></i></a>`;
                    } else if (row.canEditInvoice && !IS_CLOSED) {
                        // verified entry ke liye sirf invoice upload
                        btns += `<a class="p-2 edit-invoice-btn me-2" href="javascript:void(0);" data-id="${row.encrypted_id}" data-voucher="${row.voucherType}" title="Upload Invoice"><i data-feather="edit"></i></a>`;
                    }

                    return `<div class="edit-delete-action">${btns}<a class="p-2 print-btn" href="${url}" target="_blank"><i data-feather="printer"></i></a></div>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function () { if (typeof feather !== 'undefined') feather.replace(); }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));
    $('input[name="moduleType"]').on('change', function () { moduleType = this.value; table.ajax.reload(); });

    // Filter + export (export sirf Cash ya Bank select karne par)
    $('#voucherFilter').on('change', function () {
        const val = $(this).val();
        $('.export-item').toggleClass('d-none', val === 'all');
        if (val !== 'all') {
            const report = val === 'BANK' ? 'bank-payment-report' : 'cash-payment-report';
            $('#exportPDFBtn, #exportExcelBtn').attr('data-type', report).data('type', report);
        }
        table.ajax.reload();
    });

    /* ───────── Save ───────── */
    function resetAddForm(form, reload = true) {
        form.reset();                       // type wapas Cash (default)
        editId = null;
        $('#editPaymentRealId').val('');
        $('input[name="paymentVoucher"]').prop('disabled', false);
        $('#currentProofLink, #currentInvoiceLink').addClass('d-none').empty();
        $('#date').val(today);
        $('#invoiceFileDiv').addClass('d-none');
        toggleManageUI('Manual');
        if (reload) getAccount();
        $(form).validate().resetForm();
        $(form).find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $(form).find('[id^="add-"][id$="-error"]').addClass('d-none').text('');
        setVoucherType();
    }

    // "Add Payment" button dabane par edit mode se bahar aao
    $('.page-btn a[data-bs-target="#add-payment"]').on('click', function () {
        if (editId) resetAddForm($('#addPaymentForm')[0]);
    });

    function showServerErrors(errs) {
        Object.keys(errs).forEach(function (k) {
            const el = $(`#addPaymentForm [name="${k}"]`);
            const target = $(`#add-${k}-error`);
            el.addClass('is-invalid');
            if (target.length) target.removeClass('d-none').text(errs[k][0]);
            else toastr.error(errs[k][0]);
        });
    }

    const errorPlacement = function (error, element) {
        const target = $(`#add-${element.attr('id') || element.attr('name')}-error`);
        if (target.length) target.removeClass('d-none').html(error.text());
        else error.insertAfter(element);
    };
    const highlight = (el) => $(el).addClass('is-invalid').removeClass('is-valid');
    const unhighlight = (el) => {
        $(el).removeClass('is-invalid').addClass('is-valid');
        $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
    };

    $('#addPaymentForm').validate({
        rules: {
            accountId: { required: true },
            useraccountId: { required: true },
            leadId: { required: true },
            stocktransferId: { required: true },
            sparepartpurchaseId: { required: true },
            unicode: { required: true },
            date: { required: true },
            chequeNo: { required: true },
            chequeDate: { required: true },
            chequeClearDate: { required: true },
            paymentgroupId: { required: () => currentVoucher() === 'CASH' },
            amount: { required: true, number: true }
        },
        messages: {
            accountId: { required: "Please select account" },
            useraccountId: { required: "Please select Opp.Account" },
            leadId: { required: "Please select booking" },
            stocktransferId: { required: "Please select stock transfer code" },
            sparepartpurchaseId: { required: "Please select purchase bill" },
            unicode: { required: "Please generate unicode" },
            date: { required: "Please enter date" },
            chequeNo: { required: "Please enter cheque no" },
            chequeDate: { required: "Please enter cheque date" },
            chequeClearDate: { required: "Please enter cheque clear date" },
            paymentgroupId: { required: "Please select payment group" },
            amount: { required: "Please enter amount", number: "Please enter only number" }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: errorPlacement,
        highlight: highlight,
        unhighlight: unhighlight,
        submitHandler: function (form, event) {
            event.preventDefault();

            const url = editId
                ? "{{ route('branch.payment.update', ':id') }}".replace(':id', encodeURIComponent(editId))
                : "{{ route('branch.payment.store') }}";

            $.ajax({
                url: url,
                method: 'POST',
                data: new FormData(form),
                contentType: false,
                processData: false,
                beforeSend: () => $('#addPaymentSubmit').prop('disabled', true),
                success: function (res) {
                    hideOffcanvas('add-payment');
                    resetAddForm(form);
                    table.ajax.reload(null, false);
                    toastr.success(res.success || 'Payment added');
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) showServerErrors(xhr.responseJSON.errors);
                    else toastr.error(xhr.responseJSON?.message || 'Error adding payment');
                },
                complete: () => $('#addPaymentSubmit').prop('disabled', false)
            });
        }
    });

    /* ───────── Invoice upload ───────── */
    $(document).on('click', '.edit-invoice-btn', function () {
        const enc = $(this).data('id');
        const voucher = $(this).data('voucher');
        const isBank = voucher === 'BANK PAYMENT';
        const url = "{{ route('branch.cash-bank-payment.edit', ':id') }}".replace(':id', encodeURIComponent(enc));

        $.getJSON(url)
            .done(function (res) {
                if (!res.status) return toastr.error(res.message || 'Unable to load');
                const r = res.data;

                $('#edit_encrypted_id').val(enc);
                $('#e_voucherType').val(voucher);
                $('#e_accountLabel').text(isBank ? 'Bank Account' : 'Cash Account');
                $('#e_managePayment').val(r.managePayment === 'Lead' ? 'Booking Cancel' : (r.managePayment || 'Manual'));
                $('#e_bookingDiv').toggleClass('d-none', r.managePayment !== 'Lead');
                $('#e_bookingNo').val(r.bookingNo || '');
                $('#e_cashAccount').val(r.cashAccountName || '');
                $('#e_unicode').val(r.unicode || '');
                $('#e_date').val(r.date || '');
                $('#e_oppAccount').val(r.oppAccountName || '');
                $('#e_amount').val(r.amount || '');
                $('#e_narration').val(r.narration || '');
                $('#e_invoiceAvailable').val(r.invoiceAvailable || '');

                $('.e-bank-only').toggleClass('d-none', !isBank);
                $('.e-cheque').toggleClass('d-none', r.mode !== 'CHEQUE');
                $('#e_mode').val(r.mode || '');
                $('#e_chequeNo').val(r.chequeNo || '');
                $('#e_chequeDate').val(r.chequeDate || '');
                $('#e_chequeClearDate').val(r.chequeClearDate || '');

                $('#e_paymentGroup').val(r.groupName || '');
                $('#e_paymentGroupDiv').toggleClass('d-none', !r.groupName);

                $('#e_paymentProofLink').toggleClass('d-none', !r.paymentProof)
                    .attr('href', r.paymentProof ? fileUrl(r.paymentProof) : '#');
                $('#e_paymentProofNone').toggleClass('d-none', !!r.paymentProof);

                $('#e_invoiceFile').val('').removeClass('is-invalid');
                $('#edit-invoiceFile-error').addClass('d-none').text('');
                showOffcanvas('edit-payment');
            })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Unable to load details'));
    });

    $('#editPaymentForm').on('submit', function (e) {
        e.preventDefault();
        const input = document.getElementById('e_invoiceFile');
        const showError = (msg) => {
            $('#e_invoiceFile').addClass('is-invalid');
            $('#edit-invoiceFile-error').removeClass('d-none').text(msg);
        };
        if (!input.files.length) return showError('Please upload invoice');

        const fd = new FormData();
        fd.append('invoiceFile', input.files[0]);

        $.ajax({
            url: "{{ route('branch.cash-bank-payment.invoice-upload', ':id') }}".replace(':id', encodeURIComponent($('#edit_encrypted_id').val())),
            method: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            beforeSend: () => $('#editPaymentSubmit').prop('disabled', true),
            success: function (res) {
                hideOffcanvas('edit-payment');
                table.ajax.reload(null, false);
                toastr.success(res.success || 'Invoice uploaded');
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.errors?.invoiceFile?.[0];
                if (msg) showError(msg);
                else toastr.error(xhr.responseJSON?.message || 'Invoice upload failed');
            },
            complete: () => $('#editPaymentSubmit').prop('disabled', false)
        });
    });

    /* ───────── Edit (Pending only) ───────── */
    $(document).on('click', '.edit-payment-btn', function () {
        const enc = $(this).data('id');
        const url = "{{ route('branch.payment.edit-data', ':id') }}".replace(':id', encodeURIComponent(enc));

        $.getJSON(url)
            .done(function (res) {
                if (!res.status) return toastr.error(res.message || 'Unable to load');
                const r = res.data;
                const form = $('#addPaymentForm')[0];

                resetAddForm(form, false);                // clean start (accounts neeche load honge)
                editId = enc;
                $('#editPaymentRealId').val(r.id);

                // Cash/Bank fix: select karke disable
                $('input[name="paymentVoucher"]').prop('checked', false)
                    .filter(`[value="${r.voucher}"]`).prop('checked', true);
                $('input[name="paymentVoucher"]').prop('disabled', true);
                setVoucherType();                         // accounts + groups + title fill

                $('#unicode').val(r.unicode);
                $('#date').val(r.date);
                $('#accountId').val(String(r.accountId)).trigger('change.select2');
                $('#paymentgroupId').val(r.paymentgroupId && r.paymentgroupId != 0 ? String(r.paymentgroupId) : '').trigger('change.select2');
                $('#narration').val(r.narration || '');

                // Bank fields
                if (r.voucher === 'BANK') {
                    $(`input[name="mode"][value="${r.mode}"]`).prop('checked', true);
                    toggleCheque();
                    $('#chequeNo').val(r.chequeNo || '');
                    $('#chequeDate').val(r.chequeDate || '');
                    $('#chequeClearDate').val(r.chequeClearDate || '');
                }

                // Existing files
                if (r.paymentProof) {
                    $('#currentProofLink').removeClass('d-none')
                        .html(`<a href="${fileUrl(r.paymentProof)}" target="_blank" rel="noopener">View current proof</a> <small class="text-muted">(Selecting a new file will replace the current proof.)</small>`);
                }
                $(`input[name="invoiceAvailable"][value="${r.invoiceAvailable}"]`).prop('checked', true);
                $('#invoiceFileDiv').toggleClass('d-none', r.invoiceAvailable !== 'Yes');
                if (r.invoiceAvailable === 'Yes' && r.invoiceFile) {
                    $('#currentInvoiceLink').removeClass('d-none')
                        .html(`<a href="${fileUrl(r.invoiceFile)}" target="_blank" rel="noopener">View current invoice</a>`);
                }

                // Manual / Booking Cancel / Stock Transfer / Purchase
                const mode = r.managePayment;
                $(`input[name="managePayment"][value="${mode}"]`).prop('checked', true);
                toggleManageUI(mode);

                if (mode === 'Spare Part Purchase') {
                    // opp. account company hi hota hai, bill list aane ke baad amount set karo
                    loadPurchaseBills(r.sparepartpurchaseId, () => $('#amount').val(r.amount));
                } else {
                    if (mode === 'Lead')           $('#leadId').val(String(r.leadId)).trigger('change.select2');
                    if (mode === 'Stock Transfer') $('#stocktransferId').val(String(r.stocktransferId)).trigger('change.select2');

                    // Accounts load hone ke baad opp. account set karo
                    getAccount().done(function () {
                        removeSelect2ReadOnly('#useraccountId');
                        $('#useraccountId').val(String(r.useraccountId)).trigger('change');
                        if (mode !== 'Manual') makeSelect2ReadOnly('#useraccountId');
                        $('#amount').val(r.amount);
                    });
                }

                showOffcanvas('add-payment');
            })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Unable to load details'));
    });

    /* ───────── Delete (Pending only) ───────── */
    $(document).on('click', '.delete-payment-btn', function () {
        const enc = $(this).data('id');
        const url = "{{ route('branch.payment.delete', ':id') }}".replace(':id', encodeURIComponent(enc));

        const doDelete = () => $.post(url)
            .done((res) => { table.ajax.reload(null, false); toastr.success(res.success || 'Deleted'); })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Delete failed'));

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Delete this payment?',
                text: 'Ye entry delete ho jayegi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete'
            }).then((r) => { if (r.isConfirmed) doDelete(); });
        } else if (confirm('Delete this payment?')) {
            doDelete();
        }
    });

    /* ───────── Create Account ───────── */
    $('#add-party-btn').on('click', () => switchOffcanvas('add-payment', 'create-account'));
    $('#createAccountCancelBtn, #createAccountCloseBtn').on('click', () => switchOffcanvas('create-account', 'add-payment'));

    $.getJSON("{{ route('api.branch.group') }}")
        .done(function (list) {
            const sel = $('#groupId').empty().append('<option value="">Select Group</option>');
            (list || []).forEach((g) => sel.append($('<option>', { value: g.id, text: g.groupName }).attr({ 'data-left': g.groupName, 'data-right': g.role })));
            if (PASSED_GROUP_ID) sel.val(PASSED_GROUP_ID).trigger('change');
        })
        .fail(() => toastr.error('Failed to load groups'));

    $('#create-account').on('shown.bs.offcanvas', function () {
        initSelect2('#groupId', '#create-account', {
            placeholder: 'Select Group',
            templateResult: function (data) {
                if (!data.id) return data.text;
                const el = $(data.element);
                return $(`<div style="display:flex; justify-content:space-between;"><span>${esc(el.data('left') || data.text)}</span><span style="margin-left:auto;">${esc(el.data('right'))}</span></div>`);
            },
            templateSelection: (data) => data.text
        });
    });

    function toggleGSTField() {
        const isB2B = $('input[name="type"]:checked').val() === 'B2B';
        $('#gstNoWrapper').toggleClass('d-none', !isB2B);
        if (!isB2B) {
            $('#GSTNo').removeClass('is-invalid is-valid');
            $('#add-GSTNo-error').addClass('d-none').text('');
        }
    }
    toggleGSTField();
    $('input[name="type"]').on('change', toggleGSTField);

    const UC = {!! json_encode($usercompany ?? null) !!};
    const nameOf = (o) => o.name ?? o.stateName ?? o.cityName ?? '';
    ['#countryId', '#stateId', '#cityId'].forEach((s) => initSelect2(s, '#create-account'));

    $('#countryId').on('change', function () {
        const id = $(this).val();
        $('#stateId').html('<option value="">Select State</option>').trigger('change');
        if (!id) return;
        $.getJSON("{{ url('/api/states') }}/" + id).done(function (states) {
            let html = '<option value="">Select State</option>';
            states.forEach((s) => html += `<option value="${s.id}" data-code="${s.iso2 ?? ''}">${esc(nameOf(s))}</option>`);
            $('#stateId').html(html);
            if (UC && UC.stateId) $('#stateId').val(UC.stateId);
            $('#stateId').trigger('change');
        });
    });

    $('#stateId').on('change', function () {
        const id = $(this).val();
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        if (!id) return;
        $.getJSON("{{ url('/api/cities') }}/" + id).done(function (cities) {
            let html = '<option value="">Select City</option>';
            cities.forEach((c) => html += `<option value="${c.id}">${esc(nameOf(c))}</option>`);
            $('#cityId').html(html).trigger('change');
        });
    });

    if (UC && UC.countryId) $('#countryId').val(UC.countryId).trigger('change');

    $('#addCreateAccountForm').validate({
        rules: {
            accountName: { required: true, minlength: 2 },
            address1: { required: true, minlength: 2 },
            countryId: { required: true },
            stateId: { required: true },
            cityId: { required: true },
            groupId: { required: true },
            email: { email: true },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10 },
            pincode: { required: true, number: true },
            GSTNo: { required: () => $('input[name="type"]:checked').val() === 'B2B', minlength: 15, maxlength: 15 }
        },
        messages: {
            mobileNo: { required: "Please enter mobile number", minlength: "Mobile number must be 10 digits", maxlength: "Mobile number must be 10 digits" },
            GSTNo: { required: "GST number is required for B2B", minlength: "GST number must be 15 characters", maxlength: "GST number must be 15 characters" }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: errorPlacement,
        highlight: highlight,
        unhighlight: unhighlight,
        submitHandler: function (form, event) {
            event.preventDefault();
            $.ajax({
                url: "{{ route('branch.user-create-account.store') }}",
                method: 'POST',
                data: new FormData(form),
                contentType: false,
                processData: false,
                beforeSend: () => $('#addCreateAccountSubmitBtn').prop('disabled', true),
                success: function (res) {
                    form.reset();
                    $(form).validate().resetForm();
                    $(form).find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
                    toggleGSTField();
                    toastr.success(res.success || res.message || 'Saved successfully');
                    getAccount();
                    switchOffcanvas('create-account', 'add-payment');
                },
                error: function (xhr) {
                    const errs = xhr.responseJSON?.errors;
                    if (xhr.status === 422 && errs) {
                        Object.keys(errs).forEach((k) => {
                            $(`#addCreateAccountForm [name="${k}"]`).addClass('is-invalid');
                            $(`#add-${k}-error`).removeClass('d-none').text(errs[k][0]);
                        });
                    } else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: () => $('#addCreateAccountSubmitBtn').prop('disabled', false)
            });
        }
    });
});
</script>
@endpush