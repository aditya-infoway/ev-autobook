@extends('employee.layouts.app')
@section('title', 'Receipt')

@php
    $isClosed = session('companyYearStatus') == 1;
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
                    <label class="form-label">Booking No.</label>
                    <select class="form-select select2" name="leadId" id="leadId">
                        <option value="">Select Booking No.</option>
                        @foreach($leadList as $lead)
                            <option value="{{ $lead->id }}"
                                data-quotation="{{ $lead->quotationNo }}"
                                data-booking="{{ $lead->bookingNo }}"
                                data-account="{{ $lead->accountName }}"
                                data-mobile="{{ $lead->mobileNo }}">
                                {{ $lead->bookingNo }}
                            </option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>

            <div class="row">
                {{-- sirf branch wale sales executive (branchId != 0) --}}
                @include('employee.partials.se_branch_type', ['name' => 'branchType', 'prefix' => 'receipt', 'col' => 'col-md-12 mb-3'])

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
                    <select class="form-select" name="useraccountId" id="useraccountId">
                        <option value="">Select</option>
                        @foreach($useraccount as $party)
                            <option value="{{ $party->id }}"
                                data-left="{{ $party->accountName }} ({{ $party->mobileNo }})"
                                data-right="{{ \App\Http\Controllers\Controller::indian($party->currentBalance) }} {{ $party->currentDrOrCr }}">
                                {{ $party->accountName }} ({{ $party->mobileNo }})
                            </option>
                        @endforeach
                    </select>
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
@endsection

@include('employee.partials.se_account_js')

@push('scripts')
<script>
$(function () {

    const ASSET_BASE = "{{ rtrim(asset(''), '/') }}/";
    const ACCOUNTS   = { CASH: @json($useraccountCashList), BANK: @json($useraccountBankList) };
    const HAS_BRANCH = @json(!empty($hasBranch));
    const GROUPS     = { CASH: @json($cashGroupList), BANK: @json($bankGroupList) };

    const d = new Date();
    const today = `${String(d.getDate()).padStart(2, '0')}-${String(d.getMonth() + 1).padStart(2, '0')}-${d.getFullYear()}`;
    $('#date').val(today);

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const esc = (v) => $('<div>').text(v ?? '').html();
    const fileUrl = (p) => ASSET_BASE + String(p).replace(/^\/+/, '');
    const currentVoucher = () => $('input[name="receiptVoucher"]:checked').val();

    /* ───────── Select2 ───────── */
    function initSelect2(selector, parent, extra) {
        const el = $(selector);
        if (el.hasClass('select2-hidden-accessible')) el.select2('destroy');
        el.select2(Object.assign({ width: '100%', dropdownParent: $(parent) }, extra || {}));
    }

    initSelect2('#accountId', '#add-receipt');
    initSelect2('#useraccountId', '#add-receipt', {
        placeholder: 'Select Opp. Account',
        templateResult: formatOptionPayment,
        templateSelection: formatSelectionPayment,
        escapeMarkup: (m) => m
    });

    /* ── Booking No (leadId) custom template ── */
    function formatOptionLead(option) {
        if (!option.id) return option.text;
        const $o = $('#leadId option[value="' + option.id + '"]');
        if (!$o.length) return option.text;

        const booking   = $o.attr('data-booking') || '';
        const quotation = $o.attr('data-quotation') || '';
        const account   = $o.attr('data-account') || '';
        const mobile    = $o.attr('data-mobile') || '';
        if (!booking && !quotation && !account && !mobile) return option.text;

        return `
        <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 10px; border-radius:8px;">
            <div>
                <div style="font-weight:600; font-size:14px;">
                    Booking No : ${esc(booking)} <br>
                    Quotation No : ${esc(quotation)}
                </div>
            </div>
            <div>
                <div style="font-weight:600;">Customer Name : ${esc(account)}</div>
                <div style="font-weight:600; margin-top:5px;"> Mobile No : ${esc(mobile)}</div>
            </div>
        </div>`;
    }

    function formatSelectionLead(option) {
        if (!option.id) return option.text;
        const $o = $('#leadId option[value="' + option.id + '"]');
        return $o.length ? ($o.attr('data-booking') || option.text) : option.text;
    }

    function initLeadSelect2() {
        initSelect2('#leadId', '#add-receipt', {
            placeholder: 'Select Booking No',
            templateResult: formatOptionLead,
            templateSelection: formatSelectionLead,
            escapeMarkup: (m) => m
        });
    }
    initLeadSelect2();

    // layout ka global script leadId ko overwrite karta hai, isliye offcanvas khulne ke baad dobara apna design set karte hain
    $('#add-receipt').on('shown.bs.offcanvas shown.bs.modal', function () {
        setTimeout(initLeadSelect2, 0);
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

    // branchId != 0 -> branch type wise account (AJAX), warna purani list
    function loadAccounts() {
        const type = currentVoucher();
        const placeholder = `Select ${type === 'BANK' ? 'Bank' : 'Cash'} Account`;

        if (HAS_BRANCH) {
            SEAccount.load(type, 'branchType', $('#accountId'), placeholder);
            $('#accountId').trigger('change.select2');   // purana selection clear
        } else {
            fillSelect('#accountId', ACCOUNTS[type], 'accountName', placeholder);
        }

        $('#accountId').removeClass('is-valid is-invalid');
        $('#add-accountId-error').addClass('d-none').text('');
    }

    function setVoucherType() {
        const type = currentVoucher();
        const isBank = type === 'BANK';
        const label = isBank ? 'Bank' : 'Cash';

        $('#addReceiptTitle, #addReceiptSubmit').text(`Add ${label} Receipt`);
        $('#accountLabel').text(`${label} Account`);
        loadAccounts();

        const groups = GROUPS[type] || [];
        fillSelect('#paymentgroupId', groups, 'groupName', 'Select Payment Group');
        $('#paymentGroupDiv').toggleClass('d-none', groups.length === 0);
        $('#paymentgroupId').prop('disabled', groups.length === 0);

        // Cash me bank fields hide + disable (submit nahi honge)
        $('.bank-only').toggleClass('d-none', !isBank).find('input').prop('disabled', !isBank);
        toggleCheque();

        $('#paymentgroupId').removeClass('is-valid is-invalid');
    }

    function loadUnicode() {
        const type = currentVoucher();
        $('#unicode').val('');
        const url = "{{ route('employee.salesexecutive.cash-receipt.unicode', ':type') }}"
            .replace(':type', encodeURIComponent(type + ' RECEIPT'));
        $.getJSON(url)
            .done((res) => { if (type === currentVoucher() && res.unicode) $('#unicode').val(res.unicode); })
            .fail(() => toastr.error('Failed to fetch voucher number'));
    }

    $('input[name="receiptVoucher"]').on('change', function () { setVoucherType(); loadUnicode(); });
    $('input[name="mode"]').on('change', toggleCheque);
    $('input[name="branchType"]').on('change', loadAccounts);
    $('#add-receipt').on('shown.bs.offcanvas', loadUnicode);
    setVoucherType();

    /* ───────── Opp. Account balance ───────── */
    $('#useraccountId').on('change', function () {
        const balance = $(this).find(':selected').data('right');
        $('#balanceLabel').html('<span style="color:#003399">Balance : </span> ' + esc(balance || 0));
    });

    function makeSelect2ReadOnly(selector) {
        const s2 = $(selector).data('select2');
        if (!s2) return;
        $(selector).off('select2:opening.readonly').on('select2:opening.readonly', (e) => e.preventDefault());
        s2.$container.addClass('readonly-select');
    }
    function removeSelect2ReadOnly(selector) {
        const s2 = $(selector).data('select2');
        if (!s2) return;
        $(selector).off('select2:opening.readonly');
        s2.$container.removeClass('readonly-select');
    }

    /* ───────── Booking select → Opp. Account auto ───────── */
    $('#leadId').on('change', function () {
        const id = $(this).val();
        if (!id) {
            removeSelect2ReadOnly('#useraccountId');
            return;
        }
        $.getJSON("/employee/get-lead-details/" + id)
            .done(function (res) {
                if (!res.useraccountId) return;
                $('#useraccountId').val(res.useraccountId).trigger('change');
                makeSelect2ReadOnly('#useraccountId');
            })
            .fail((xhr) => console.log(xhr.responseText));
    });

    /* ───────── DataTable ───────── */
    if ($.fn.DataTable.isDataTable('#receiptTable')) $('#receiptTable').DataTable().destroy();

    const textCol = (name) => ({ data: name, name: name });

    const table = $('#receiptTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesexecutive.receipt.data') }}",
            data: function (d) { d.voucherFilter = $('#voucherFilter').val(); }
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
            {
                data: 'paymentProof', orderable: false, searchable: false, className: 'text-center action-table-data',
                render: (data) => data
                    ? `<div class="edit-delete-action"><a href="${fileUrl(data)}" target="_blank" rel="noopener noreferrer" class="p-2" title="View Payment Proof"><i class="ti ti-eye fs-18"></i></a></div>`
                    : '<span class="text-muted">-</span>'
            },
            { data: 'createdType', orderable: false },
            { data: 'createdByName', orderable: false },
            {
                data: null, orderable: false, searchable: false, className: 'text-center action-table-data',
                render: (data, type, row) => {
                    const url = "{{ route('employee.voucher.preview', ':id') }}".replace(':id', row.encrypted_id);
                    return `<div class="edit-delete-action"><a class="p-2 print-btn" href="${url}" target="_blank"><i data-feather="printer"></i></a></div>`;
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
        form.reset();                       // type wapas Cash (default)
        $('#date').val(today);
        removeSelect2ReadOnly('#useraccountId');
        $('#leadId, #useraccountId').val('').trigger('change');
        $(form).validate().resetForm();
        $(form).find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $(form).find('[id^="add-"][id$="-error"]').addClass('d-none').text('');
        setVoucherType();
    }

    function showServerErrors(errs) {
        Object.keys(errs).forEach(function (k) {
            const el = $(`#addReceiptForm [name="${k}"]`);
            const target = $(`#add-${k}-error`);
            el.addClass('is-invalid');
            if (target.length) target.removeClass('d-none').text(errs[k][0]);
            else toastr.error(errs[k][0]);
        });
    }

    $('#addReceiptForm').validate({
        rules: {
            accountId: { required: true },
            useraccountId: { required: true },
            leadId: { required: true },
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
        errorPlacement: function (error, element) {
            const target = $(`#add-${element.attr('id') || element.attr('name')}-error`);
            if (target.length) target.removeClass('d-none').html(error.text());
            else error.insertAfter(element);
        },
        highlight: (el) => $(el).addClass('is-invalid').removeClass('is-valid'),
        unhighlight: (el) => {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            $.ajax({
                url: "{{ route('employee.salesexecutive.receipt.store') }}",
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
});
</script>
@endpush