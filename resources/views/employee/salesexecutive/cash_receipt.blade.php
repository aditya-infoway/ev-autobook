@extends('employee.layouts.app')
@section('title', 'Cash Receipt')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Cash Receipt Register</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="cash-receipt-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="cash-receipt-report">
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
                <a href="#" class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#add-cash-receipt"><i
                        class="ti ti-circle-plus me-1"></i>Add Cash Receipt</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="cashReceiptTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Cash Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Narration</th>
                                <th>Payment Proof</th>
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

<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="add-cash-receipt" style="width:800px; max-width:100%;">

    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white">Add Cash Receipt</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="addCashReceiptForm" enctype="multipart/form-data" autocomplete="off"
          class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf

        <div class="offcanvas-body">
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
                            {{ $lead->bookingNo }} </option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="mb-3" style="border: 1px dashed #003399"></div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Cash Account</label>
                    <select class="form-select" name="accountId" id="accountId">
                        <option value="">Select Cash Account</option>
                        @foreach($useraccountCaseList as $useraccountCase)
                            <option value="{{ $useraccountCase->id }}"> {{ $useraccountCase->accountName }} </option>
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
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Opp. Account</label>
                        <label class="form-label mb-0 text-end text-red" id="balanceLabel"></label>
                    </div>
                    <select class="form-select" name="useraccountId" id="useraccountId">
                        <option value="">Select</option>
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
            @if($paymentGroupList->count() > 0)
                <div class="mb-3" style="border: 1px dashed #003399"></div>
                <div class="row">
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
                </div>
            @endif
        </div>
        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary w-50" id="addCashReceiptSubmit">Add Cash Receipt</button>
        </div>
    </form>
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
        $('#date').val(today);

        // CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if ($('#useraccountId').hasClass('select2-hidden-accessible')) {
            $('#useraccountId').select2('destroy');
        }

        // ✅ Select2 Initialize WITH dropdownParent
        $('#useraccountId').select2({
            placeholder: "Select Opp. Account",
            width: '100%',
            dropdownParent: $('#add-cash-receipt'),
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

        // ===== Booking No (leadId) custom templates =====
        function formatOptionLead(option) {
            if (!option.id) return option.text;

            const $original = $('#leadId option[value="' + option.id + '"]');
            if (!$original.length) return option.text;

            const booking   = $original.attr('data-booking') || '';
            const quotation = $original.attr('data-quotation') || '';
            const account   = $original.attr('data-account') || '';
            const mobile    = $original.attr('data-mobile') || '';

            if (!booking && !quotation && !account && !mobile) {
                return option.text;
            }

            return `
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 10px; border-radius:8px;">
                <div>
                    <div style="font-weight:600; font-size:14px;">
                        Booking No : ${booking} <br>
                        Quotation No : ${quotation}
                    </div>
                </div>
                <div>
                    <div style="font-weight:600;">Customer Name : ${account}</div>
                    <div style="font-weight:600; margin-top:5px;"> Mobile No : ${mobile}</div>
                </div>
            </div>
            `;
        }

        function formatSelectionLead(option) {
            if (!option.id) return option.text;

            const $original = $('#leadId option[value="' + option.id + '"]');
            if (!$original.length) return option.text;

            return $original.attr('data-booking') || option.text;
        }

        function initLeadSelect2() {
            if ($('#leadId').hasClass('select2-hidden-accessible')) {
                $('#leadId').select2('destroy');
            }

            $('#leadId').select2({
                placeholder: "Select Booking No",
                width: '100%',
                dropdownParent: $('#add-cash-receipt'),
                templateResult: formatOptionLead,
                templateSelection: formatSelectionLead,
                escapeMarkup: function (markup) { return markup; }
            });
        }

        // Page load par ek baar initialize (normal case ke liye)
        initLeadSelect2();

        // 🔑 ASLI FIX: modal open hone par layout ka global script leadId ko
        // plain select2 se overwrite kar deta hai. setTimeout se hum use
        // "sabse aakhir me" dobara apne custom design se re-init karte hain,
        // taaki global re-init ke baad hamesha hamara design hi final rahe.
        $('#add-cash-receipt').on('shown.bs.modal', function () {
            setTimeout(function () {
                initLeadSelect2();
            }, 0);
        });

        // When Lead is selected fetch lead details
        $('#leadId').on('change', function () {

            const leadId = $(this).val();
            if (!leadId) return;

            $.ajax({
                url: "/employee/get-lead-details/" + leadId,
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

        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#cashReceiptTable')) {
            $('#cashReceiptTable').DataTable().destroy();
        }

        let moduleType = 'all';

        // DataTable (shows categoryName returned by server)
        const table = $('#cashReceiptTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('employee.salesexecutive.cash-receipt.data') }}",
                data: function (d) {
                    d.moduleType = moduleType;   // 👈 send to backend
                }
            },
            columns: [{
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                },
                {
                    data: 'date',
                    name: 'date'
                },
                {
                    data: 'unicode',
                    name: 'unicode'
                },
                {
                    data: 'paymentCollectedByModules',
                    name: 'paymentCollectedByModules'
                },
                {
                    data: 'byAccountName',
                    name: 'byAccountName'
                },
                {
                    data: 'accountName',
                    name: 'accountName'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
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
                    data: 'createdType',
                    name: 'createdType'
                },
                {
                    data: 'createdByName',
                    name: 'createdByName'
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-center action-table-data',
                    render: (data, type, row) => {
                        const enc = row.encrypted_id;
                        const voucherPreviewUrl = "{{ route('employee.voucher.preview', ':id') }}";
                        const url = voucherPreviewUrl.replace(':id', enc);

                        return `
                            <div class="edit-delete-action">
                            <a class="p-2 print-btn" href="${url}" target="_blank">
                                <i data-feather="printer"></i>
                            </a>
                            </div>`;
                    }
                }
            ],
            order: [
                [0, 'desc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                processing: '<div class="spinner-border text-primary" role="status"></div>',
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                lengthMenu: "Row Per Page _MENU_",
                paginate: {
                    next: '<i class="ti ti-chevron-right"></i>',
                    previous: '<i class="ti ti-chevron-left"></i>'
                }
            },
            drawCallback: function() {
                if (typeof feather !== 'undefined') feather.replace();
            }
        });

        // refresh
        $('#refreshBtn').on('click', function() {
            table.ajax.reload(null, false);
        });

         /* TOGGLE CHANGE */
        $('input[name="moduleType"]').on('change', function () {
            moduleType = this.value;
            table.ajax.reload();   // 👈 reload datatable
        });

        // When Add Cash Receipt offcanvas opens
        $('#add-cash-receipt').on('shown.bs.offcanvas', function () {

            const type = "CASH RECEIPT";   // value to send

            $.ajax({
                url: "{{ route('employee.salesexecutive.cash-receipt.unicode', ':type') }}".replace(':type', encodeURIComponent(type)),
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

        // Add finance validation
        $('#addCashReceiptForm').validate({
            rules: {
                accountId: { required: true },
                useraccountId: { required: true },
                unicode: { required: true },
                date: { required: true },
                leadId: { required: true },
                jobcardId: { required: true },
                amount: { required: true, number: true },
            },
            messages: {
                accountId: { required: "Please select account" },
                useraccountId: { required: "Please select Opp.Account" },
                unicode: { required: "Please generate unicode" },
                date: { required: "Please enter date" },
                leadId: { required: "Please select lead" },
                jobcardId: { required: "Please select job card" },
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
                    url: "{{ route('employee.salesexecutive.cash-receipt.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function(){ $('#addCashReceiptSubmit').prop('disabled', true); },
                    success: function(res){
                        hideOffcanvas('add-cash-receipt');
                        form.reset();
                        $('#addCashReceiptForm').validate().resetForm();
                        $('#addCashReceiptForm .is-valid, #addCashReceiptForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                        else { window.toastr?.success('cash receipt added') || alert('cash receipt added'); }
                    },
                    error: function(xhr){
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k){
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id')||k)}-error`);
                                    if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                    else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                                }
                            });
                        } else {
                            window.toastr?.error('Error adding cash receipt') || alert('Error adding cash receipt');
                        }
                    },
                    complete: function(){ $('#addCashReceiptSubmit').prop('disabled', false); }
                });

            } // submitHandler
        }); // add finance end

    }); // end ready
</script>
@endpush