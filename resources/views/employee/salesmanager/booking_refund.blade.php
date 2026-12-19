@extends('employee.layouts.app')
@section('title', 'Booking Refund')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Booking Refund Register</div>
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

        </div>

        <!-- Product List -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="todayFllowupTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                 <th>Action</th>
                                <th>Lead Date</th>
                                <th>Q. No</th>
                                <th>Customer Name</th>
                                <th>Contact</th>
                                <th>City</th>
                                <th>Created by</th>
                                <th>Age Lead</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>R-Count</th>
                                <th>Received Amount</th>
                                <th>Payment History</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-cash-payment">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Refund Payment</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addLeadPaymentForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="leadId" id="leadId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="me-3 fw-bold">Payment Mode:</label>
                            <div class="d-flex">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="paymentMode" id="paymentModeBANK" value="CASH" checked>
                                    <label class="form-check-label" for="paymentModeBANK">CASH</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMode" id="paymentModeBANK" value="BANK">
                                    <label class="form-check-label" for="paymentModeBANK">BANK</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Select Account</label>
                            <select class="form-select" name="accountId" id="accountId">
                                <option value="">Select Account</option>
                            </select>
                            <div id="add-accountId-error" class="invalid-feedback d-none"></div>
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
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Opp. Account</label>
                                <label class="form-label mb-0 text-end text-red" id="balanceLabel"></label>
                            </div>
                            <select class="form-select" name="useraccountId" id="useraccountId">
                                <option value="" data-left="Account Name" data-right="Balance">Select</option>
                                @foreach($useraccount as $party)
                                    <option value="{{ $party->id }}" data-left="{{ $party->accountName }} ({{ $party->mobileNo }})" data-right="{{ \App\Http\Controllers\Controller::indian($party->currentBalance) }} {{ $party->currentDrOrCr }}"> {{ $party->accountName }} ({{ $party->mobileNo }})</option>
                                @endforeach
                            </select>
                            <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="text" class="form-control" placeholder="Amount" name="amount" id="amount">
                            <div id="add-amount-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-12 mb-3 d-none" id="modeDiv">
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
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Narration</label>
                            <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                            <div id="add-narration-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addLeadPaymentSubmit">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

     // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#todayFllowupTable')) {
        $('#todayFllowupTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
     const table = $('#todayFllowupTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employee.salesmanager.booking-refund.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    let isClosed = @json(session('companyYearStatus') == 1);

                    if(isClosed){
                        return `
                        <div class="edit-delete-action" style="pointer-events:none;opacity:0.5;">
                            <a class="p-2 me-2">
                                <i data-feather="rotate-ccw"></i>
                            </a>
                        </div>`;
                    }else{
                        return `
                        <div class="edit-delete-action">
                            <a class="p-2 me-2 refund-payment-btn" data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#add-cash-payment">
                                <i data-feather="rotate-ccw"></i>
                            </a>
                        </div>`;
                    }
                }
            },
            { data: "date" },
            { data: "quotationNo" },
            { data: "accountName" },
            { data: "mobileNo" },
            { data: "cityName" },
            { data: "createdByName" },
            { data: "dayCount" },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "historyCount" },
            { data: 'pendingAmount'},
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {

                    return `
                    <div class="edit-delete-action">
                        <a class="p-2 me-2" href="/employee/sales-manager/booking-balance/payment-history/${row.encrypted_id}">
                            <i data-feather="eye" class="feather-eye"></i>
                        </a>
                    </div>`;
                }
            },
            
        ],
        order: [[0, 'asc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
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

    $('input[name="paymentMode"]').on('change', function() {
        var paymentMode = $(this).val();
        if (paymentMode == 'BANK') {
            $('#modeDiv').removeClass('d-none');
        } else {
            $('#modeDiv').addClass('d-none');
            $('#chequeNoDiv').addClass('d-none');
            $('#chequeDateDiv').addClass('d-none');
            $('#chequeClearDateDiv').addClass('d-none');
        }

        getAccount(paymentMode);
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

    let ACCOUNT_OPTIONS = []; // array of {id, accountName}
    function getAccount(paymentMode) {
        if (paymentMode == 'BANK') {
            groupId = 1;
        } else {
            groupId = 4;
        }
        return $.getJSON("{{ url('employee/create-account/group-account-list') }}/" + groupId)
            .done(function(list) {
                ACCOUNT_OPTIONS = list || [];
                const addSel = $('#accountId');
                addSel.empty().append('<option value="">Select Account</option>');
                ACCOUNT_OPTIONS.forEach(function(c) {
                    const opt = `<option value="${c.id}">${c.accountName}</option>`;
                    addSel.append(opt);
                });
            }).fail(function() {
                toastr.error('Failed to load account');
            });
    }

    // call once on page load
    getAccount('CASH');

    $(document).on('click', '.refund-payment-btn', function () {
        var leadId = $(this).data('id');
        
        $('#leadId').val(leadId);

        $.ajax({
            url: "/employee/sales-manager/get-lead-details/" + leadId,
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

    if ($('#useraccountId').hasClass('select2-hidden-accessible')) {
            $('#useraccountId').select2('destroy');
        }

        // ✅ Select2 Initialize WITH dropdownParent
        $('#useraccountId').select2({
            placeholder: "Select Opp. Account",
            width: '100%',
            dropdownParent: $('#add-bank-receipt'),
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

    // Add lead payment validation
    $('#addLeadPaymentForm').validate({
        rules: {
            accountId: { required: true },
            useraccountId: { required: true },
            date: { required: true },
            chequeDate: { required: true },
            chequeClearDate: { required: true },
            chequeNo: { required: true },
            amount: { required: true, number: true },
        },
        messages: {
            accountId: { required: "Please select account" },
            useraccountId: { required: "Please select Opp.Account" },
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
                url: "{{ route('employee.salesmanager.booking-refund.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addLeadPaymentSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-cash-payment').modal('hide');
                    form.reset();
                    $('#addLeadPaymentForm').validate().resetForm();
                    $('#addLeadPaymentForm .is-valid, #addLeadPaymentForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('booking refund added') || alert('booking refund added'); }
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
                            window.toastr?.error('Error adding booking refund') || alert('Error adding booking refund');
                        }
                    }
                },
                complete: function(){ $('#addLeadPaymentSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add lead payment end


</script>
@endpush