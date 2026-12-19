@extends('branch.layouts.app')
@section('title', 'Bank Payment')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Bank Payment Register</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="bank-payment-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="bank-payment-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#add-bank-payment"><i
                        class="ti ti-circle-plus me-1"></i>Add Bank Payment</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="bankPaymentTable">
                        <thead class="thead-light">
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
                                <th>Invoice Available</th>
                                <th>Invoice Status</th>
                                <th class="no-sort text-center">Invoice</th>
                                <th>Created Type</th>
                                <th>Created By</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- /product list -->
    </div>

</div>

<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="add-bank-payment" style="width:800px; max-width:100%;">

    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white">Add Bank Payment</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="addBankPaymentForm" enctype="multipart/form-data" autocomplete="off"
        class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf
        <div class="offcanvas-body">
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
                    <select class="form-select select2" name="leadId" id="leadId">
                        <option value="">Select Booking No.</option>
                        @foreach($leadList as $lead)
                            <option value="{{ $lead->id }}"> {{ $lead->bookingNo }} </option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3 d-none" id="stocktransferIdDiv">
                    <label class="form-label">Stock Transfer Code</label>
                    <select class="form-select select2" name="stocktransferId" id="stocktransferId">
                        <option value="">Select Stock Transfer Code</option>
                        @foreach($stocktransferList as $stocktransfer)
                            <option value="{{ $stocktransfer->id }}">{{ $stocktransfer->stockTransferCode }}</option>
                        @endforeach
                    </select>
                    <div id="add-stocktransferId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3 d-none" id="sparepartpurchaseIdDiv">
                    <label class="form-label">Purchase Bill No.</label>
                    <select class="form-select select2" name="sparepartpurchaseId" id="sparepartpurchaseId">
                        <option value="">Select Purchase Bill No.</option>
                        @foreach($sparepartpurchaseList as $sp)
                            <option value="{{ $sp->id }}" data-amount="{{ $sp->groundTotal }}">
                                {{ $sp->billNo }}{{ $sp->purchaseBillNo ? ' ('.$sp->purchaseBillNo.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div id="add-sparepartpurchaseId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Bank Account</label>
                    <select class="form-select select2" name="accountId" id="accountId">
                        <option value="">Select Bank Account</option>
                        @foreach($useraccountBankList as $useraccountBank)
                            <option value="{{ $useraccountBank->id }}"> {{ $useraccountBank->accountName }} </option>
                        @endforeach
                    </select>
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
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <div id="oppAccountSelectDiv">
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
                    {{-- Spare Part Purchase: Company Name --}}
                    <div id="companyPartyDiv" class="d-none">
                        <label class="form-label mb-2">Opp. Account</label>
                        <input type="text" class="form-control" id="companyPartyName"
                            value="{{ $usercompany->companyName ?? '' }}" readonly>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text" class="form-control" placeholder="Amount" name="amount" id="amount">
                    <div id="add-amount-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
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
                <div class="col-md-4 mb-3 d-none" id="chequeNoDiv">
                    <label class="form-label">Cheque No.</label>
                    <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                    <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3 d-none" id="chequeDateDiv">
                    <label class="form-label">Cheque Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3 d-none" id="chequeClearDateDiv">
                    <label class="form-label">Cheque Clear Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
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
                </div>
                @if($paymentGroupList->count() > 0)
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payment Group</label>
                        <select class="form-select" name="paymentgroupId" id="paymentgroupId">
                            <option value="">Select Payment Group</option>
                            @foreach($paymentGroupList as $paymentGroup)
                                <option value="{{ $paymentGroup->id }}">{{ $paymentGroup->groupName }}</option>
                            @endforeach
                        </select>
                        <div id="add-paymentgroupId-error" class="invalid-feedback d-none"></div>
                    </div>
                @endif
            </div>
        </div>
        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary w-50" id="addBankPaymentSubmit">Add Bank Payment</button>
        </div>
    </form>
</div>

<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="edit-bank-payment" style="width:800px; max-width:100%;">

    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white">Upload Invoice</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="editBankPaymentForm" enctype="multipart/form-data" autocomplete="off"
          class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf
        <input type="hidden" id="edit_encrypted_id">

        <div class="offcanvas-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Payment Type</label>
                    <input type="text" class="form-control" id="e_managePayment" disabled>
                </div>
                <div class="col-md-6 mb-3 d-none" id="e_bookingDiv">
                    <label class="form-label">Booking No.</label>
                    <input type="text" class="form-control" id="e_bookingNo" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Bank Account</label>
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
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Mode</label>
                    <input type="text" class="form-control" id="e_mode" disabled>
                </div>
                <div class="col-md-4 mb-3 d-none" id="e_chequeNoDiv">
                    <label class="form-label">Cheque No.</label>
                    <input type="text" class="form-control" id="e_chequeNo" disabled>
                </div>
                <div class="col-md-4 mb-3 d-none" id="e_chequeDateDiv">
                    <label class="form-label">Cheque Date</label>
                    <input type="text" class="form-control" id="e_chequeDate" disabled>
                </div>
                <div class="col-md-4 mb-3 d-none" id="e_chequeClearDateDiv">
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
            <button type="submit" class="btn btn-primary w-50" id="editBankPaymentSubmit">Upload Invoice</button>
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
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">State</label>
                    <select class="form-select dark-border select2" id="stateId" name="stateId">
                        <option value="">Select State</option>
                    </select>
                    <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">City</label>
                    <select class="form-select dark-border select2" name="cityId" id="cityId">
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
$(function(){

    const IS_CLOSED = @json($isClosed);
    const ASSET_BASE = "{{ rtrim(asset(''), '/') }}/";

    // Get today’s date
    const d = new Date();
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();

    const PASSED_GROUP_ID = "30";

    // Format for HTML date input (DD-MM-YYYY)
    const today = `${day}-${month}-${year}`;

    // Set value to input with id="date"
    $('#date').val(today);

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

     $('input[name="mode"]').on('change', function () {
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

    // Load groups
        function loadGroups() {
            return $.getJSON("{{ route('api.branch.group') }}")
                .done(function(list){
                    const addSel = $('#groupId');
                    addSel.empty().append('<option value="">Select Group</option>');
                    (list || []).forEach(function(g){
                        const opt = $(`<option value="${g.id}" data-left="${g.groupName}" data-right="${g.role}">${g.groupName}</option>`);
                        addSel.append(opt);
                    });
                    // Coming from Create using encrypted group ID
                    if (PASSED_GROUP_ID) {
                        addSel.val(PASSED_GROUP_ID).trigger('change');
                    }

                }).fail(function(){ toastr.error('Failed to load groups'); });
        }
        loadGroups();

        $('#create-account').on('shown.bs.offcanvas', function () {
            if ($('#groupId').hasClass('select2-hidden-accessible')) {
                $('#groupId').select2('destroy');
            }

            $('#groupId').select2({
                placeholder: 'Select Group',
                width: '100%',
                dropdownParent: $('#create-account'),
                templateResult: function (data) {
                    if (!data.id) return data.text;
                    const $el = $(data.element);
                    const leftText = $el.data('left') || data.text;
                    const rightText = $el.data('right') || '';

                    return $(`<div style="display:flex; justify-content:space-between;">
                                <span>${leftText}</span>
                                <span style="margin-left:auto;">${rightText}</span>
                            </div>`);
                },
                templateSelection: function (data) {
                    return data.text;
                }
            });
        });

        // "+" button, Create Account ka Cancel / Close
        $('#add-party-btn').on('click', function () {
            switchOffcanvas('add-bank-payment', 'create-account');
        });
        $('#createAccountCancelBtn, #createAccountCloseBtn').on('click', function () {
            switchOffcanvas('create-account', 'add-bank-payment');
        });

        getAccount();
            
        function getAccount(managePayment = 'Manual') {
            return $.ajax({
                url: "{{ route('branch.create-account.account-list') }}",
                method: 'GET',
                data: { managePayment: managePayment },
                dataType: 'json'
            }).done(function(account) {
                let html = '<option value="">Select</option>';

                account.forEach(function(ac) {
                    const leftText  = `${ac.accountName} (${ac.mobileNo ?? ''})`;
                    const rightText = `${ac.balance ?? ''} ${ac.drOrCr ?? ''}`;

                    const escLeft  = $('<div>').text(leftText).html();
                    const escRight = $('<div>').text(rightText).html();

                    html += `<option value="${ac.id}" data-left="${escLeft}" data-right="${escRight}">${escLeft}</option>`;
                });

                $('#useraccountId').html(html).trigger('change.select2');

            }).fail(function() {
                console.error("Failed to load accounts.");
                $('#useraccountId').html('<option value="">Select</option>').trigger('change.select2');
            });
        }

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

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#bankPaymentTable')) {
        $('#bankPaymentTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#bankPaymentTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch.bank-payment.data') }}",
            data: function (d) {
                d.moduleType = moduleType;   // 👈 send to backend
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'date', name: 'date' },
            { data: 'unicode', name: 'unicode' },
            { data: 'paymentCollectedByModules', name: 'paymentCollectedByModules' },
            { data: 'byAccountName', name: 'byAccountName' },
            { data: 'accountName', name: 'accountName' },
            { data: 'amount', name: 'amount' },
            { data: 'mode', name: 'mode' },
            { data: 'chequeNo', name: 'chequeNo' },
            { data: 'chequeDate', name: 'chequeDate' },
            { data: 'chequeClearDate', name: 'chequeClearDate' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    return `
                        <div class="wrap-250"> ${row.narration}</div>
                    `;
                }
            },
            {
                data: 'paymentProof',
                orderable: false,
                searchable: false,
                className: 'text-center action-table-data',
                render: function (data) {
                    if (!data) {
                        return '<span class="text-muted">-</span>';
                    }

                    // relative path ko full URL banao (leading slash hata ke)
                    const url = "{{ rtrim(asset(''), '/') }}/" + String(data).replace(/^\/+/, '');

                    return `
                        <div class="edit-delete-action">
                            <a href="${url}" target="_blank" rel="noopener noreferrer"
                            class="p-2" title="View Payment Proof">
                                <i class="ti ti-eye fs-18"></i>
                            </a>
                        </div>`;
                }
            },
            {
                data: 'invoiceAvailable',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data) {
                    return data === 'Yes'
                        ? '<span class="badge bg-success">Yes</span>'
                        : '<span class="badge bg-secondary">No</span>';
                }
            },
            {
                data: 'invoiceStatus',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data) {
                    if (data === 'Verified') return '<span class="badge bg-success">Verified</span>';
                    if (data === 'Pending')  return '<span class="badge bg-warning text-dark">Pending</span>';
                    return ''; // "No" hone par kuch show nahi hoga
                }
            },
            {
                data: 'invoiceFile',
                orderable: false,
                searchable: false,
                className: 'text-center action-table-data',
                render: function (data) {
                    if (!data) return '<span class="text-muted">-</span>';

                    const url = "{{ rtrim(asset(''), '/') }}/" + String(data).replace(/^\/+/, '');

                    return `
                        <div class="edit-delete-action">
                            <a href="${url}" target="_blank" rel="noopener noreferrer"
                            class="p-2" title="View Invoice">
                                <i class="ti ti-eye fs-18"></i>
                            </a>
                        </div>`;
                }
            },
            { data: 'createdType', name: 'createdType' },
            { data: 'createdByName', name: 'createdByName' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const voucherPreviewUrl = "{{ route('branch.voucher.preview', ':id') }}";
                    const url = voucherPreviewUrl.replace(':id', enc);

                    // Edit sirf tab: Invoice Yes + file upload nahi + year closed nahi
                    const editBtn = (row.canEditInvoice && !IS_CLOSED)
                        ? `<a class="p-2 edit-invoice-btn me-2" href="javascript:void(0);" data-id="${enc}" title="Upload Invoice">
                                <i data-feather="edit"></i>
                        </a>`
                        : '';

                    return `
                        <div class="edit-delete-action">
                        ${editBtn}
                        <a class="p-2 print-btn" href="${url}" target="_blank">
                            <i data-feather="printer"></i>
                        </a>
                        </div>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10,25,50,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

     /* TOGGLE CHANGE */
        $('input[name="moduleType"]').on('change', function () {
            moduleType = this.value;
            table.ajax.reload();   // 👈 reload datatable
        });

     // When Add Cash payment offcanvas opens
        $('#add-bank-payment').on('shown.bs.offcanvas', function () {

            const type = "BANK PAYMENT";   // value to send

            $.ajax({
                url: "{{ route('branch.cash-receipt.unicode', ':type') }}".replace(':type', encodeURIComponent(type)),
                method: "GET",
                success: function(res) {
                    if (res.unicode) {
                        $('#unicode').val(res.unicode); // auto-set voucher number
                    }
                },
                error: function() {
                    console.error("Failed to fetch unicode.");
                }
            });

        });

        if ($('#useraccountId').hasClass('select2-hidden-accessible')) {
            $('#useraccountId').select2('destroy');
        }

        // ✅ Select2 Initialize WITH dropdownParent
        $('#useraccountId').select2({
            placeholder: "Select Opp. Account",
            width: '100%',
            dropdownParent: $('#add-bank-payment'),
            templateResult: formatOptionPayment,
            templateSelection: formatSelectionPayment,
            escapeMarkup: function (markup) { return markup; }
        });

        // when select2 or normal select changes
        $('#useraccountId').on('change', function() {
            const selected = $(this).find(':selected');
            const balance = selected.data('right'); // get balance value

            // handle undefined/null/empty balances
            const displayBalance = (balance !== undefined && balance !== null && balance !== '') ? balance : 0;

            // update label text with color
            $('#balanceLabel').html('<span style="color:#003399">Balance : </span> ' + displayBalance);
        });

        function toggleOppAccountUI(mode) {
            if (mode === 'Spare Part Purchase') {
                $('#oppAccountSelectDiv').addClass('d-none');
                $('#companyPartyDiv').removeClass('d-none');
            } else {
                $('#oppAccountSelectDiv').removeClass('d-none');
                $('#companyPartyDiv').addClass('d-none');
            }
        }

        $('input[name="managePayment"]').on('change', function () {
            var mode = $(this).val();

            getAccount(mode);
            toggleOppAccountUI(mode);

            // sab dropdown pehle hide + reset
            $('#leadIdDiv, #stocktransferIdDiv, #sparepartpurchaseIdDiv').addClass('d-none');
            $('#leadId, #stocktransferId, #sparepartpurchaseId').val(null).trigger('change');
            removeSelect2ReadOnly('#useraccountId');
            $('#useraccountId').val(null).trigger('change');
            $('#amount').val('');

            if (mode == 'Lead') {
                $('#leadIdDiv').removeClass('d-none');
            } else if (mode == 'Stock Transfer') {
                $('#stocktransferIdDiv').removeClass('d-none');
            } else if (mode == 'Spare Part Purchase') {
                $('#sparepartpurchaseIdDiv').removeClass('d-none');
            }
        });

        // Purchase select hone par amount auto-fill
        $('#sparepartpurchaseId').on('change', function () {
            const amt = $(this).find(':selected').data('amount');
            $('#amount').val(amt ? amt : '');
        });

        $('input[name="invoiceAvailable"]').on('change', function () {
            if ($(this).val() === 'Yes') {
                $('#invoiceFileDiv').removeClass('d-none');
            } else {
                $('#invoiceFileDiv').addClass('d-none');
                $('#invoiceFile').val('');
            }
        });

        // When Lead is selected fetch lead details
        $('#leadId').on('change', function () {

            const leadId = $(this).val();
            if (!leadId) return;

            $.ajax({
                url: "/branch/get-lead-details/" + leadId,
                type: "GET",
                success: function (res) {

                    if (res.useraccountId) {
                        $('#useraccountId')
                            .val(res.useraccountId)
                            .trigger('change');

                        // Apply readonly safely for Select2
                        makeSelect2ReadOnly('#useraccountId');
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });

        });

        $('#stocktransferId').on('change', function () {

            const stocktransferId = $(this).val();
            if (!stocktransferId) return;

            $.ajax({
                url: "/branch/get-vehicle-stock-transfer/" + stocktransferId,
                type: "GET",
                success: function (res) {

                    if (res.useraccountId) {
                        $('#useraccountId')
                            .val(res.useraccountId)
                            .trigger('change');

                        // Apply readonly safely for Select2
                        makeSelect2ReadOnly('#useraccountId');
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });

        });

        function makeSelect2ReadOnly(selector) {
            let s2 = $(selector).data('select2');
            if (!s2) return;

            // disable opening dropdown
            $(selector).on('select2:opening.readonly', function (e) {
                e.preventDefault();
            });

            // disable removing / searching
            s2.$container.addClass('readonly-select');
        }

        function removeSelect2ReadOnly(selector) {
            let s2 = $(selector).data('select2');
            if (!s2) return;

            // enable opening again
            $(selector).off('select2:opening.readonly');

            // remove readonly style
            s2.$container.removeClass('readonly-select');
        }

        // Add finance validation
        $('#addBankPaymentForm').validate({
            rules: {
                accountId: { required: true },
                useraccountId: { required: true },
                leadId: { required: true },
                stocktransferId: { required: true },
                sparepartpurchaseId: { required: true },
                unicode: { required: true },
                date: { required: true },
                chequeDate: { required: true },
                chequeClearDate: { required: true },
                chequeNo: { required: true },
                amount: { required: true, number: true },
            },
            messages: {
                accountId: { required: "Please select account" },
                useraccountId: { required: "Please select Opp.Account" },
                leadId: { required: "Please select booking" },
                stocktransferId: { required: "Please select stock transfer code" },
                sparepartpurchaseId: { required: "Please select spare part purchase bill" },
                unicode: { required: "Please generate unicode" },
                date: { required: "Please enter date" },
                chequeDate: { required: "Please cheque date" },
                chequeClearDate: { required: "Please cheque clear date" },
                chequeNo: { required: "Please enter cheque no" },
                amount: { required: "Please enter amount", number: "Please enter only number" },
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
            highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
            unhighlight: function(el){
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('branch.bank-payment.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function(){ $('#addBankPaymentSubmit').prop('disabled', true); },
                    success: function(res){
                        hideOffcanvas('add-bank-payment');
                        form.reset();
                        $('#addBankPaymentForm').validate().resetForm();
                        $('#addBankPaymentForm .is-valid, #addBankPaymentForm .is-invalid').removeClass('is-valid is-invalid');
                        $('#invoiceFileDiv').addClass('d-none');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                        else { window.toastr?.success('bank payment added') || alert('bank payment added'); }
                    },
                    error: function(xhr){
                        // If validation error
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {

                            const errs = xhr.responseJSON.errors;

                            Object.keys(errs).forEach(function(k){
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

                            // ⬇️ NEW LOGIC: Show backend message if provided
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                window.toastr?.error(xhr.responseJSON.message) || alert(xhr.responseJSON.message);
                            } else {
                                window.toastr?.error('Error adding cash payment') || alert('Error adding cash payment');
                            }
                        }
                    },
                    complete: function(){ $('#addBankPaymentSubmit').prop('disabled', false); }
                });

            } // submitHandler
        }); // add finance end

        // Edit button click -> load details
        $(document).on('click', '.edit-invoice-btn', function () {
            const enc = $(this).data('id');
            const url = "{{ route('branch.cash-bank-payment.edit', ':id') }}".replace(':id', encodeURIComponent(enc));

            $.getJSON(url)
                .done(function (res) {
                    if (!res.status) {
                        window.toastr?.error(res.message || 'Unable to load');
                        return;
                    }
                    const d = res.data;

                    $('#edit_encrypted_id').val(enc);
                    $('#e_managePayment').val(d.managePayment === 'Lead' ? 'Booking Cancel' : 'Manual');
                    $('#e_bookingDiv').toggleClass('d-none', d.managePayment !== 'Lead');
                    $('#e_bookingNo').val(d.bookingNo || '');
                    $('#e_cashAccount').val(d.cashAccountName || '');
                    $('#e_unicode').val(d.unicode || '');
                    $('#e_date').val(d.date || '');
                    $('#e_oppAccount').val(d.oppAccountName || '');
                    $('#e_amount').val(d.amount || '');
                    $('#e_narration').val(d.narration || '');
                    $('#e_invoiceAvailable').val(d.invoiceAvailable || '');

                    // Mode + Cheque details
                    $('#e_mode').val(d.mode || '');

                    if (d.mode === 'CHEQUE') {
                        $('#e_chequeNo').val(d.chequeNo || '');
                        $('#e_chequeDate').val(d.chequeDate || '');
                        $('#e_chequeClearDate').val(d.chequeClearDate || '');
                        $('#e_chequeNoDiv, #e_chequeDateDiv, #e_chequeClearDateDiv').removeClass('d-none');
                    } else {
                        $('#e_chequeNo, #e_chequeDate, #e_chequeClearDate').val('');
                        $('#e_chequeNoDiv, #e_chequeDateDiv, #e_chequeClearDateDiv').addClass('d-none');
                    }

                    if (d.groupName) {
                        $('#e_paymentGroup').val(d.groupName || '');
                        $('#e_paymentGroupDiv').removeClass('d-none');
                    }else{
                        $('#e_paymentGroupDiv').addClass('d-none');
                    }

                    if (d.paymentProof) {
                        $('#e_paymentProofLink')
                            .attr('href', ASSET_BASE + String(d.paymentProof).replace(/^\/+/, ''))
                            .removeClass('d-none');
                        $('#e_paymentProofNone').addClass('d-none');
                    } else {
                        $('#e_paymentProofLink').addClass('d-none');
                        $('#e_paymentProofNone').removeClass('d-none');
                    }

                    $('#e_invoiceFile').val('').removeClass('is-invalid');
                    $('#edit-invoiceFile-error').addClass('d-none').text('');

                    showOffcanvas('edit-bank-payment');
                })
                .fail(function (xhr) {
                    window.toastr?.error(xhr.responseJSON?.message || 'Unable to load details');
                });
        });

        // Invoice upload submit
        $('#editBankPaymentForm').on('submit', function (e) {
            e.preventDefault();

            const fileInput = document.getElementById('e_invoiceFile');
            if (!fileInput.files.length) {
                $('#e_invoiceFile').addClass('is-invalid');
                $('#edit-invoiceFile-error').removeClass('d-none').text('Please upload invoice');
                return;
            }
            $('#e_invoiceFile').removeClass('is-invalid');
            $('#edit-invoiceFile-error').addClass('d-none').text('');

            const enc = $('#edit_encrypted_id').val();
            const url = "{{ route('branch.cash-bank-payment.invoice-upload', ':id') }}".replace(':id', encodeURIComponent(enc));
            const fd = new FormData();
            fd.append('invoiceFile', fileInput.files[0]);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#editBankPaymentSubmit').prop('disabled', true); },
                success: function (res) {
                    hideOffcanvas('edit-bank-payment');
                    table.ajax.reload(null, false);
                    window.toastr?.success(res.success || 'Invoice uploaded');
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors?.invoiceFile) {
                        $('#e_invoiceFile').addClass('is-invalid');
                        $('#edit-invoiceFile-error').removeClass('d-none').text(xhr.responseJSON.errors.invoiceFile[0]);
                    } else {
                        window.toastr?.error(xhr.responseJSON?.message || 'Invoice upload failed');
                    }
                },
                complete: function () { $('#editBankPaymentSubmit').prop('disabled', false); }
            });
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
                    groupId: {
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
                    let url = "{{ route('branch.user-create-account.store') }}";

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

                            getAccount();
                            switchOffcanvas('create-account', 'add-bank-payment');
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
