@extends('branch.layouts.app')
@section('title', 'Receipt')

@php
    $isClosed = session('companyYearStatus') == 1;
    $isCommon = ($salesSerialType ?? 'Individual Series') === 'Common Series';
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Receipt Register</div>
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
                    <option value="all">All Receipt</option>
                    <option value="CASH">Cash Receipt</option>
                    <option value="BANK">Bank Receipt</option>
                </select>
            </div>
            <ul class="table-top-head">
                <li class="export-item d-none">
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="cash-receipt-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li class="export-item d-none">
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="cash-receipt-report">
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
                <a href="#" class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#add-receipt">
                    <i class="ti ti-circle-plus me-1"></i>Add Receipt</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="receiptTable">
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

<!-- add receipt -->
<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="add-receipt" style="width:800px; max-width:100%;">
    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white" id="addReceiptTitle">Add Cash Receipt</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="addReceiptForm" enctype="multipart/form-data" autocomplete="off"
          class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf

        <input type="hidden" id="editReceiptRealId">
        <div class="offcanvas-body">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Type</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="receiptVoucher" id="voucherCash" value="CASH" checked>
                            <label class="form-check-label" for="voucherCash">Cash Receipt</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="receiptVoucher" id="voucherBank" value="BANK">
                            <label class="form-check-label" for="voucherBank">Bank Receipt</label>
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
                            <label class="form-check-label">Booking</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Job Card">
                            <label class="form-check-label">Job Card</label>
                        </div>
                        @if($isCommon)
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Sales">
                            <label class="form-check-label">Sales</label>
                        </div>
                        @else
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Vehicle Sales">
                            <label class="form-check-label">Vehicle Sales</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="managePayment" value="Spare Part Sales">
                            <label class="form-check-label">Spare Part Sales</label>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 mb-3 d-none" id="leadIdDiv">
                    <label class="form-label">Booking No.</label>
                    <select class="form-select" name="leadId" id="leadId">
                        <option value="">Select Booking No.</option>
                        @foreach($leadList as $item)
                            <option value="{{ $item->id }}">{{ $item->bookingNo }}</option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-md-6 mb-3 d-none" id="jobcardIdDiv">
                    <label class="form-label">Job Card No.</label>
                    <select class="form-select" name="jobcardId" id="jobcardId">
                        <option value="">Select Job Card No.</option>
                        @foreach($jobcardList as $item)
                            <option value="{{ $item->id }}">{{ $item->jobCardNo }}</option>
                        @endforeach
                    </select>
                    <div id="add-jobcardId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-md-12 mb-3 d-none" id="salesIdDiv">
                    <label class="form-label">Sales Bill</label>
                    <select class="form-select" name="salesRef" id="salesRef">
                        <option value="">Select Sales Bill</option>
                    </select>
                    <div id="add-salesRef-error" class="invalid-feedback d-none"></div>
                </div>

            </div>

            <div class="mb-3" style="border: 1px dashed #003399"></div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Branch Type</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="branchType" id="typeMain" value="Main Branch" checked>
                            <label class="form-check-label" for="typeMain">{{ $usercompany->companyName ?? 'Main Branch' }}</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="branchType" id="typeOwn" value="Branch">
                            <label class="form-check-label" for="typeOwn">{{ $branchData->branchName ?? 'Branch' }}</label>
                        </div>
                    </div>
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
                <div class="col-md-8 mb-3">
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

            <!-- sirf Bank Receipt -->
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
            <div class="row">
                <div class="col-md-6 mb-3 d-none" id="paymentGroupDiv">
                    <label class="form-label">Payment Group</label>
                    <select class="form-select" name="paymentgroupId" id="paymentgroupId"></select>
                    <div id="add-paymentgroupId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
        </div>

        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary w-50" id="addReceiptSubmit">Add Cash Receipt</button>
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

    const ASSET_BASE  = "{{ rtrim(asset(''), '/') }}/";
    const ACCOUNT_URL = {
        CASH: "{{ url('branch/create-account/cash-account-list') }}",
        BANK: "{{ url('branch/create-account/bank-account-list') }}"
    };
    const GROUPS      = { CASH: @json($cashGroupList), BANK: @json($bankGroupList) };
    const PASSED_GROUP_ID = "31";

    const d = new Date();
    const today = `${String(d.getDate()).padStart(2, '0')}-${String(d.getMonth() + 1).padStart(2, '0')}-${d.getFullYear()}`;
    $('#date').val(today);

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const esc = (v) => $('<div>').text(v ?? '').html();
    const fileUrl = (p) => ASSET_BASE + String(p).replace(/^\/+/, '');
    const currentVoucher = () => $('input[name="receiptVoucher"]:checked').val();
    let editId = null;   // null = Add mode, otherwise encrypted id
    const IS_CLOSED = @json($isClosed);

    /* ───────── Select2 ───────── */
    function initSelect2(selector, parent, extra) {
        const el = $(selector);
        if (el.hasClass('select2-hidden-accessible')) el.select2('destroy');
        el.select2(Object.assign({ width: '100%', dropdownParent: $(parent) }, extra || {}));
    }
    initSelect2('#accountId', '#add-receipt');
    initSelect2('#leadId', '#add-receipt');
    initSelect2('#jobcardId', '#add-receipt');
    initSelect2('#salesRef', '#add-receipt', { placeholder: 'Select Sales Bill' });
    initSelect2('#useraccountId', '#add-receipt', {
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

    // Cash/Bank + Branch Type ke hisab se account list
    function loadAccounts() {
        const type = currentVoucher();
        const branchType = $('input[name="branchType"]:checked').val();
        const placeholder = `Select ${type === 'BANK' ? 'Bank' : 'Cash'} Account`;
        fillSelect('#accountId', [], 'accountName', placeholder);

        return $.getJSON(`${ACCOUNT_URL[type]}/${encodeURIComponent(branchType)}`)
            .done(function (list) {
                // purani request ka response ignore
                if (type !== currentVoucher() || branchType !== $('input[name="branchType"]:checked').val()) return;
                fillSelect('#accountId', list, 'accountName', placeholder);
            })
            .fail(() => toastr.error('Failed to load account'));
    }
    $('input[name="branchType"]').on('change', loadAccounts);

    function setVoucherType() {
        const type = currentVoucher();
        const isBank = type === 'BANK';
        const label = isBank ? 'Bank' : 'Cash';

        $('#addReceiptTitle').text(`${editId ? 'Edit' : 'Add'} ${label} Receipt`);
        $('#addReceiptSubmit').text(`${editId ? 'Update' : 'Add'} ${label} Receipt`);
        $('#accountLabel').text(`${label} Account`);
        const accountsReq = loadAccounts();

        const groups = GROUPS[type] || [];
        fillSelect('#paymentgroupId', groups, 'groupName', 'Select Payment Group');
        $('#paymentGroupDiv').toggleClass('d-none', groups.length === 0);
        $('#paymentgroupId').prop('disabled', groups.length === 0);

        // Cash me bank fields hide + disable (submit nahi honge)
        $('.bank-only').toggleClass('d-none', !isBank).find('input').prop('disabled', !isBank);
        toggleCheque();

        $('#accountId, #paymentgroupId').removeClass('is-valid is-invalid');
        $('#add-accountId-error, #add-receiptgroupId-error').addClass('d-none').text('');

        return accountsReq;
    }

    function loadUnicode() {
        if (editId) return;
        const type = currentVoucher();
        $('#unicode').val('');
        const url = "{{ route('branch.cash-receipt.unicode', ':type') }}".replace(':type', encodeURIComponent(type + ' RECEIPT'));
        $.getJSON(url)
            .done((res) => { if (type === currentVoucher() && res.unicode) $('#unicode').val(res.unicode); })
            .fail(() => toastr.error('Failed to fetch voucher number'));
    }

    $('input[name="receiptVoucher"]').on('change', function () { setVoucherType(); loadUnicode(); });
    $('input[name="mode"]').on('change', toggleCheque);
    $('#add-receipt').on('shown.bs.offcanvas', loadUnicode);
    setVoucherType();

    /* ───────── Accounts ───────── */
    function getAccount() {
        $.getJSON("{{ route('branch.create-account.account-list') }}")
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

    /* ───────── Manual / Booking / Job Card / Sales ───────── */
    const SALES_TYPE_MAP = { 'Sales': 'all', 'Vehicle Sales': 'vehicle', 'Spare Part Sales': 'sparepart' };
    const isSalesMode = (mode) => Object.prototype.hasOwnProperty.call(SALES_TYPE_MAP, mode);

    function applyManageMode(mode) {
        $('#leadIdDiv').toggleClass('d-none', mode !== 'Lead');
        $('#jobcardIdDiv').toggleClass('d-none', mode !== 'Job Card');
        $('#salesIdDiv').toggleClass('d-none', !isSalesMode(mode));
        $('#leadId, #jobcardId').val('').trigger('change');
        $('#salesRef').html('<option value="">Select Sales Bill</option>').trigger('change.select2');
        removeSelect2ReadOnly('#useraccountId');
        $('#useraccountId').val('').trigger('change');
        $('#amount').val('');
    }

    function loadSalesBills(mode, selected, onDone) {
        $.getJSON("{{ route('branch.payment.sales-bills') }}", {
            type: SALES_TYPE_MAP[mode],
            excludePaymentId: editId ? ($('#editReceiptRealId').val() || '') : ''
        })
        .done(function (list) {
            if ($('input[name="managePayment"]:checked').val() !== mode) return;
            let html = '<option value="">Select Sales Bill</option>';
            (list || []).forEach((b) => {
                html += `<option value="${b.value}" data-useraccount="${b.useraccountId}" data-pending="${b.pending}">${esc(b.label)}</option>`;
            });
            $('#salesRef').html(html);
            if (selected) $('#salesRef').val(selected);
            $('#salesRef').trigger('change.select2');
            if (onDone) onDone();
        })
        .fail(() => toastr.error('Failed to load sales bills'));
    }

    $('input[name="managePayment"]').on('change', function () {
        const mode = $(this).val();
        applyManageMode(mode);
        if (isSalesMode(mode)) loadSalesBills(mode);
    });

    $('#salesRef').on('change', function () {
        const opt = $(this).find(':selected');
        const uid = opt.data('useraccount');
        removeSelect2ReadOnly('#useraccountId');
        $('#useraccountId').val(uid ? String(uid) : '').trigger('change');
        $('#amount').val(uid ? opt.data('pending') : '');
        if (uid) makeSelect2ReadOnly('#useraccountId');
    });

    function selectAccount(res) {
        if (!res.useraccountId) return;
        $('#useraccountId').val(res.useraccountId).trigger('change');
        makeSelect2ReadOnly('#useraccountId');
    }

    $('#leadId').on('change', function () {
        const id = $(this).val();
        if (id) $.getJSON("/branch/get-lead-details/" + id).done(selectAccount);
    });

    $('#jobcardId').on('change', function () {
        const id = $(this).val();
        if (id) $.getJSON("/branch/get-job-card-details/" + id).done(selectAccount);
    });

    /* ───────── DataTable ───────── */
    let moduleType = 'all';

    if ($.fn.DataTable.isDataTable('#receiptTable')) $('#receiptTable').DataTable().destroy();

    const textCol = (name) => ({ data: name, name: name });
    const fileCol = (name, title) => ({
        data: name, orderable: false, searchable: false, className: 'text-center action-table-data',
        render: (data) => data
            ? `<div class="edit-delete-action"><a href="${fileUrl(data)}" target="_blank" rel="noopener noreferrer" class="p-2" title="${title}"><i class="ti ti-eye fs-18"></i></a></div>`
            : '<span class="text-muted">-</span>'
    });

    const table = $('#receiptTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch.receipt.data') }}",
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
                    const badge = data === 'BANK RECEIPT' ? 'bg-primary' : 'bg-info';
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
            { data: 'createdType', orderable: false },
            { data: 'createdByName', orderable: false },
            {
                data: null, orderable: false, searchable: false, className: 'text-center action-table-data',
                render: (data, type, row) => {
                    const url = "{{ route('branch.voucher.preview', ':id') }}".replace(':id', row.encrypted_id);
                    let btns = '';

                    if (!IS_CLOSED && row.canModify) {
                        btns += `<a class="p-2 edit-receipt-btn me-1" href="javascript:void(0);" data-id="${row.encrypted_id}" title="Edit"><i data-feather="edit"></i></a>`;
                        btns += `<a class="p-2 delete-receipt-btn me-1 text-danger" href="javascript:void(0);" data-id="${row.encrypted_id}" title="Delete"><i data-feather="trash-2"></i></a>`;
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
            const report = val === 'BANK' ? 'bank-receipt-report' : 'cash-receipt-report';
            $('#exportPDFBtn, #exportExcelBtn').attr('data-type', report).data('type', report);
        }
        table.ajax.reload();
    });

    /* ───────── Save ───────── */
    function resetAddForm(form) {
        form.reset();                       // type wapas Cash, branchType wapas Main Branch
        editId = null;
        $('#editReceiptRealId').val('');
        $('input[name="receiptVoucher"], input[name="branchType"]').prop('disabled', false);
        $('#currentProofLink').addClass('d-none').empty();
        $('#date').val(today);
        $('#leadIdDiv, #jobcardIdDiv, #salesIdDiv').addClass('d-none');
        $('#salesRef').html('<option value="">Select Sales Bill</option>').trigger('change.select2');
        removeSelect2ReadOnly('#useraccountId');
        $('#leadId, #jobcardId, #useraccountId').val('').trigger('change');
        $(form).validate().resetForm();
        $(form).find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $(form).find('[id^="add-"][id$="-error"]').addClass('d-none').text('');
        setVoucherType();
    }

    // "Add Receipt" button dabane par edit mode se bahar aao
    $('.page-btn a[data-bs-target="#add-receipt"]').on('click', function () {
        if (editId) resetAddForm($('#addReceiptForm')[0]);
    });

    function showServerErrors(errs) {
        Object.keys(errs).forEach(function (k) {
            const el = $(`#addReceiptForm [name="${k}"]`);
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

    $('#addReceiptForm').validate({
        rules: {
            accountId: { required: true },
            useraccountId: { required: true },
            leadId: { required: true },
            jobcardId: { required: true },
            salesRef: { required: true },
            unicode: { required: true },
            date: { required: true },
            chequeNo: { required: true },
            chequeDate: { required: true },
            chequeClearDate: { required: true },
            amount: { required: true, number: true }
        },
        messages: {
            accountId: { required: "Please select account" },
            useraccountId: { required: "Please select Opp.Account" },
            leadId: { required: "Please select booking" },
            jobcardId: { required: "Please select job card" },
            salesRef: { required: "Please select sales bill" },
            unicode: { required: "Please generate unicode" },
            date: { required: "Please enter date" },
            chequeNo: { required: "Please enter cheque no" },
            chequeDate: { required: "Please enter cheque date" },
            chequeClearDate: { required: "Please enter cheque clear date" },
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
                ? "{{ route('branch.receipt.update', ':id') }}".replace(':id', encodeURIComponent(editId))
                : "{{ route('branch.receipt.store') }}";

            $.ajax({
                url: url,
                method: 'POST',
                data: new FormData(form),
                contentType: false,
                processData: false,
                beforeSend: () => $('#addReceiptSubmit').prop('disabled', true),
                success: function (res) {
                    hideOffcanvas('add-receipt');
                    resetAddForm(form);
                    table.ajax.reload(null, false);
                    toastr.success(res.success || 'Receipt added');
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) showServerErrors(xhr.responseJSON.errors);
                    else toastr.error(xhr.responseJSON?.message || 'Error adding receipt');
                },
                complete: () => $('#addReceiptSubmit').prop('disabled', false)
            });
        }
    });

    /* ───────── Edit (Pending only) ───────── */
    $(document).on('click', '.edit-receipt-btn', function () {
        const enc = $(this).data('id');
        const url = "{{ route('branch.receipt.edit-data', ':id') }}".replace(':id', encodeURIComponent(enc));

        $.getJSON(url)
            .done(function (res) {
                if (!res.status) return toastr.error(res.message || 'Unable to load');
                const r = res.data;
                const form = $('#addReceiptForm')[0];

                resetAddForm(form);                       // clean start
                editId = enc;
                $('#editReceiptRealId').val(r.id);

                // Cash/Bank fix + Branch Type fix (pending = Main Branch type)
                $('input[name="receiptVoucher"]').prop('checked', false)
                    .filter(`[value="${r.voucher}"]`).prop('checked', true);
                $('input[name="branchType"]').prop('checked', false)
                    .filter('[value="Main Branch"]').prop('checked', true);
                $('input[name="receiptVoucher"], input[name="branchType"]').prop('disabled', true);

                // title + groups + bank fields fill, accounts load hone ke baad account set
                setVoucherType().done(function () {
                    $('#accountId').val(String(r.accountId)).trigger('change.select2');
                });

                $('#unicode').val(r.unicode);
                $('#date').val(r.date);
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

                // Existing proof
                if (r.paymentProof) {
                    $('#currentProofLink').removeClass('d-none')
                        .html(`<a href="${fileUrl(r.paymentProof)}" target="_blank" rel="noopener">View current proof</a> <small class="text-muted">(Selecting a new file will replace the current proof.)</small>`);
                }

                // Manual / Booking / Job Card / Sales
                const mode = r.managePayment;
                $(`input[name="managePayment"][value="${mode}"]`).prop('checked', true);
                applyManageMode(mode);

                const fillParty = () => {
                    removeSelect2ReadOnly('#useraccountId');
                    $('#useraccountId').val(String(r.useraccountId)).trigger('change');
                    if (mode !== 'Manual') makeSelect2ReadOnly('#useraccountId');
                    $('#amount').val(r.amount);           // pending se override hone se bachao
                };

                if (isSalesMode(mode)) {
                    loadSalesBills(mode, r.salesRef, fillParty);
                } else {
                    if (mode === 'Lead')     $('#leadId').val(String(r.leadId)).trigger('change.select2');
                    if (mode === 'Job Card') $('#jobcardId').val(String(r.jobcardId)).trigger('change.select2');
                    fillParty();
                }

                showOffcanvas('add-receipt');
            })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Unable to load details'));
    });

    /* ───────── Delete (Pending only) ───────── */
    $(document).on('click', '.delete-receipt-btn', function () {
        const enc = $(this).data('id');
        const url = "{{ route('branch.receipt.delete', ':id') }}".replace(':id', encodeURIComponent(enc));

        const doDelete = () => $.post(url)
            .done((res) => { table.ajax.reload(null, false); toastr.success(res.success || 'Deleted'); })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Delete failed'));

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Delete this receipt?',
                text: 'Ye entry delete ho jayegi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete'
            }).then((r) => { if (r.isConfirmed) doDelete(); });
        } else if (confirm('Delete this receipt?')) {
            doDelete();
        }
    });

    /* ───────── Create Account ───────── */
    $('#add-party-btn').on('click', () => switchOffcanvas('add-receipt', 'create-account'));
    $('#createAccountCancelBtn, #createAccountCloseBtn').on('click', () => switchOffcanvas('create-account', 'add-receipt'));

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
                    switchOffcanvas('create-account', 'add-receipt');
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