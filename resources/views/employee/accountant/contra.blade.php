@extends('employee.layouts.app')
@section('title', 'Contra')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Contra Register</div>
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
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="contra-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="contra-report">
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
                <a href="#" class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#add-contra"><i
                        class="ti ti-circle-plus me-1"></i>Add Contra</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="contraTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Cash/Bank Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Narration</th>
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


<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="add-contra" style="width:800px; max-width:100%;">

    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white" id="addContraTitle">Add Contra</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="addContraForm" enctype="multipart/form-data" autocomplete="off"
        class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf
        <div class="offcanvas-body">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="me-3 fw-bold">Type:</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="paymentCollectedByModules" value="CASH DEPOSIT" checked>
                            <label class="form-check-label">Cash Deposit</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="paymentCollectedByModules" value="CASH WITHDRAWAL">
                            <label class="form-check-label">Cash Withdrawal</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="paymentCollectedByModules" value="BANK TRANSFER">
                            <label class="form-check-label">Bank Transfer</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Cash/Bank Account</label>
                    <select class="form-select select2" name="accountId" id="accountId">
                        <option value="">Select Bank Account</option>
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
                    <select class="form-select" name="contraAccountId" id="contraAccountId">
                        <option value="" data-left="Account Name" data-right="">Select</option>
                    </select>
                    <div id="add-contraAccountId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Amount</label>
                    <input type="text" class="form-control" placeholder="Amount" name="amount" id="amount">
                    <div id="add-amount-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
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
            <button type="submit" class="btn btn-primary w-50" id="addContraSubmit">Add Contra</button>
        </div>
    </form>
</div>

@endsection

@push('scripts')

<script>
$(function(){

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
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    const IS_CLOSED = @json($isClosed);
    let editId = null;   // null = Add mode, otherwise encrypted id
    const TYPE_ACCOUNTS = {              // [account group, opp. account group]
        'CASH DEPOSIT':    ['CASH', 'BANK'],
        'CASH WITHDRAWAL': ['BANK', 'CASH'],
        'BANK TRANSFER':   ['BANK', 'BANK']
    };

     $('input[name="paymentCollectedByModules"]').on('change', function() {
        var paymentCollectedByModules = $(this).val();
        if (paymentCollectedByModules == 'CASH DEPOSIT') {
            getAccount('CASH');
            getContraAccount('BANK');
        } else if(paymentCollectedByModules == 'CASH WITHDRAWAL') {
            getAccount('BANK');
            getContraAccount('CASH');
        }else{
            getAccount('BANK');
            getContraAccount('BANK');
        }

    });

    let ACCOUNT_OPTIONS = []; // array of {id, accountName}
    let CONTRA_ACCOUNT_OPTIONS = []; // array of {id, accountName}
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

    function getContraAccount(paymentMode) {
        if (paymentMode == 'BANK') {
            groupId = 1;
        } else {
            groupId = 4;
        }
        return $.getJSON("{{ url('employee/create-account/group-account-list') }}/" + groupId)
            .done(function(list) {
                CONTRA_ACCOUNT_OPTIONS = list || [];
                const addSel = $('#contraAccountId');
                addSel.empty().append('<option value="" data-left="Account Name" data-right="">Select</option>');
                CONTRA_ACCOUNT_OPTIONS.forEach(function(c) {
                    const balance = indian(c.currentBalance);
                    const opt = `<option value="${c.id}" data-left="${c.accountName}" data-right="${balance} ${c.currentDrOrCr}"> ${c.accountName} </option>`;
                    addSel.append(opt);
                });
            }).fail(function() {
                toastr.error('Failed to load account');
            });
    }

    $('#contraAccountId').select2({
        width: '100%',
        escapeMarkup: function(m) {
            return m;
        }, // if returning HTML string
        templateResult: function(data) {
            if (!data.id) return data.text;
            const $el = $(data.element);
            const leftText = $el.data('left') || data.text;

            // ← fixed: treat 0 as valid; only fallback if null/undefined/empty-string
            let rightText = $el.data('right');
            if (rightText === null || rightText === undefined || rightText === '') {
                rightText = '';
            } else {
                rightText = String(rightText); // convert to string so "0" displays
            }

            return `<div style="display:flex; justify-content:space-between; gap:8px;">
                        <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:70%;">${leftText}</span>
                        <small style="margin-left:auto; white-space:nowrap;">${rightText}</small>
                    </div>`;
        },
        templateSelection: function(data) {
            if (!data.id) return data.text;
            const $el = $(data.element);
            return $el.data('left') || data.text;
        }
    });

    // when select2 or normal select changes
    $('#contraAccountId').on('change', function() {
        const selected = $(this).find(':selected');
        const balance = selected.data('right'); // get balance value

        // handle undefined/null/empty balances
        const displayBalance = (balance !== undefined && balance !== null && balance !== '') ? balance : 0;

        // update label text with color
        $('#balanceLabel').html('<span style="color:#003399">Balance : </span> ' + displayBalance);
    });

    // call once on page load
    getAccount('CASH');
    getContraAccount('BANK');

     // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#contraTable')) {
            $('#contraTable').DataTable().destroy();
        }

        let moduleType = 'all';

        // DataTable (shows categoryName returned by server)
        const table = $('#contraTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('employee.accountant.contra.data') }}",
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
                    data: 'narration',
                    name: 'narration'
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
                        if (IS_CLOSED || !row.canModify) return '<span class="text-muted">-</span>';
                        const enc = row.encrypted_id;
                        return `
                            <div class="edit-delete-action">
                            <a class="me-2 p-2 edit-contra-btn" href="javascript:void(0);" data-id="${enc}" title="Edit">
                                <i data-feather="edit"></i>
                            </a>
                            <a class="p-2 delete-contra-btn text-danger" href="javascript:void(0);" data-id="${enc}" title="Delete">
                                <i data-feather="trash-2"></i>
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
        $('#add-contra').on('shown.bs.offcanvas', function () {
            if (editId) return;

            const type = "CONTRA";   // value to send

            $.ajax({
                url: "{{ route('employee.accountant.cash-receipt.unicode', ':type') }}".replace(':type', encodeURIComponent(type)),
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

    // Custom rule to check different accounts
    $.validator.addMethod("notEqualToSelect", function (value, element, param) {
        let otherVal = $(param).val();
        if (!value || !otherVal) return true;   // skip if empty
        return value !== otherVal;
    }, "Account and Opp. Account cannot be same");

    function resetAddForm(form, reload = true) {
        form.reset();                                   // type wapas Cash Deposit
        editId = null;
        $('input[name="paymentCollectedByModules"]').prop('disabled', false);
        $('#addContraTitle').text('Add Contra');
        $('#addContraSubmit').text('Add Contra');
        $('#date').val(today);
        $('#paymentgroupId').val('');
        $('#contraAccountId').val('').trigger('change');
        $(form).validate().resetForm();
        $(form).find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $(form).find('[id^="add-"][id$="-error"]').addClass('d-none').text('');
        if (reload) { getAccount('CASH'); getContraAccount('BANK'); }
    }

    // Edit me offcanvas band karo (cancel / close) to form add mode me wapas aa jaye
    $('#add-contra').on('hidden.bs.offcanvas', function () {
        if (editId) resetAddForm($('#addContraForm')[0]);
    });

     // Add finance validation
    $('#addContraForm').validate({
        rules: {
            accountId: { 
                required: true, 
                notEqualToSelect: "#contraAccountId"
            },
            contraAccountId: { 
                required: true, 
                notEqualToSelect: "#accountId" 
            },
            unicode: { required: true },
            date: { required: true },
            amount: { required: true, number: true },
        },
        messages: {
            accountId: { 
                required: "Please select account", 
                notEqualToSelect: "Cash/Bank Account and Opp. Account cannot be same"
            },
            contraAccountId: { 
                required: "Please select Opp.Account", 
                notEqualToSelect: "Opp. Account cannot be same as Cash/Bank Account"
            },
            unicode: { required: "Please generate unicode" },
            date: { required: "Please enter date" },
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

            const url = editId
                ? "{{ route('employee.accountant.contra.update', ':id') }}".replace(':id', encodeURIComponent(editId))
                : "{{ route('employee.accountant.contra.store') }}";

            $.ajax({
                url: url,
                method: 'POST',
                data: new FormData(form),
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addContraSubmit').prop('disabled', true); },
                success: function(res){
                    hideOffcanvas('add-contra');
                    resetAddForm(form);
                    table.ajax.reload(null, false);
                    toastr.success((res && res.success) || 'Saved');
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

                        // NEW LOGIC: Show backend message if provided
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            window.toastr?.error(xhr.responseJSON.message) || alert(xhr.responseJSON.message);
                        } else {
                            window.toastr?.error('Error adding cash payment') || alert('Error adding cash payment');
                        }
                    }
                },
                complete: function(){ $('#addContraSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add finance end

    /* ───────── Edit (Pending only) ───────── */
    $(document).on('click', '.edit-contra-btn', function () {
        const enc = $(this).data('id');
        const url = "{{ route('employee.accountant.contra.edit-data', ':id') }}".replace(':id', encodeURIComponent(enc));

        $.getJSON(url)
            .done(function (res) {
                if (!res.status) return toastr.error(res.message || 'Unable to load');
                const r = res.data;
                const form = $('#addContraForm')[0];

                resetAddForm(form, false);              // clean start (accounts neeche load honge)
                editId = enc;

                // Type fix: select karke disable
                $('input[name="paymentCollectedByModules"]').prop('checked', false)
                    .filter(`[value="${r.type}"]`).prop('checked', true);
                $('input[name="paymentCollectedByModules"]').prop('disabled', true);

                $('#addContraTitle').text('Edit Contra');
                $('#addContraSubmit').text('Update Contra');

                $('#unicode').val(r.unicode);
                $('#date').val(r.date);
                $('#amount').val(r.amount);
                $('#narration').val(r.narration || '');
                if ($('#paymentgroupId').length) {
                    $('#paymentgroupId').val(r.paymentgroupId && r.paymentgroupId != 0 ? String(r.paymentgroupId) : '');
                }

                // Accounts load hone ke baad value set karo
                const [accType, contraType] = TYPE_ACCOUNTS[r.type] || ['CASH', 'BANK'];
                $.when(getAccount(accType), getContraAccount(contraType)).done(function () {
                    $('#accountId').val(String(r.accountId)).trigger('change');
                    $('#contraAccountId').val(String(r.contraAccountId)).trigger('change');
                });

                showOffcanvas('add-contra');
            })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Unable to load details'));
    });

    /* ───────── Delete (Pending only) ───────── */
    $(document).on('click', '.delete-contra-btn', function () {
        const enc = $(this).data('id');
        const url = "{{ route('employee.accountant.contra.delete', ':id') }}".replace(':id', encodeURIComponent(enc));

        const doDelete = () => $.post(url)
            .done((res) => { table.ajax.reload(null, false); toastr.success(res.success || 'Deleted'); })
            .fail((xhr) => toastr.error(xhr.responseJSON?.message || 'Delete failed'));

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Delete this contra?',
                text: 'Ye entry delete ho jayegi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete'
            }).then((r) => { if (r.isConfirmed) doDelete(); });
        } else if (confirm('Delete this contra?')) {
            doDelete();
        }
    });

}); // end ready
</script>
@endpush
