@extends('employee.layouts.app')
@section('title', 'Journal Entries')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Journal Entries</div>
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
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="journal-entries-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="journal-entries-report">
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
                <a href="#" class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" data-bs-toggle="offcanvas" data-bs-target="#add-journal"><i
                    class="ti ti-circle-plus me-1"></i>Add Journal Entries</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="contraTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Account</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Narration</th>
                                <th>Created Type</th>
                                <th>Created By</th>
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

<div class="offcanvas offcanvas-end offcanvas-fixed bg-white" tabindex="-1" id="add-journal" style="width:800px; max-width:100%;">

    <div class="offcanvas-header modal-header flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="text-white">Add Journal Entries</h5>
            <button type="button" class="btn-close offcanvas-btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <form id="addJournalEntriesForm" enctype="multipart/form-data" autocomplete="off"
        class="d-flex flex-column flex-grow-1" style="min-height:0;">
        @csrf
        <div class="offcanvas-body">
            <div class="row">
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
                <div class="col-md-4 mb-3">
                    <label class="form-label">Voucher No.</label>
                    <input type="text" class="form-control" placeholder="Voucher No." name="unicode" id="unicode" readonly>
                    <div id="add-unicode-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Refrance No.</label>
                    <input type="text" class="form-control" placeholder="Refrance No." name="refranceNo" id="refranceNo">
                    <div id="add-refranceNo-error" class="invalid-feedback d-none"></div>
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
            <div class="card-body p-0 purchase-entry">
                <div class="table-responsive custom-table-container">
                    <table class="table table-bordered align-middle mb-0 custom-table y-scroll" style="height: 350px;">
                        <thead class="custom-thead">
                            <!-- Row 1: Labels -->
                            <tr class="bg-light">
                                <th style="min-width:200px;">Select Party</th>
                                <th style="min-width:150px;">Debit</th>
                                <th style="min-width:150px;">Credit</th>
                                <th style="min-width:150px;">Narration</th>
                                <th class="text-center">Action</th>
                            </tr>

                            <!-- Row 2: Input Fields -->
                            <tr class="filter-row">
                                <td class="w-25">
                                    <select class="form-select select2" name="useraccountId" id="useraccountId">
                                        <option value="">Select Party</option>
                                        @foreach($useraccountList as $party)
                                            <option value="{{ $party->id }}" data-left="{{ $party->accountName }}" data-right="{{ $party->openingBalance }}{{ $party->drORCr }}"> {{ $party->accountName }} <br>({{ $party->mobileNo }})</option>
                                        @endforeach
                                    </select>
                                    <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td>
                                    <input type="text" class="form-control" placeholder="Debit" name="debit" id="debit">
                                    <div id="add-debit-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td>
                                    <input type="text" class="form-control" placeholder="Credit" name="credit" id="credit">
                                    <div id="add-credit-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                                    <div id="add-narration-error" class="invalid-feedback d-none"></div>
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-success btn-sm" id="addEntrySubmit">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                        </thead>

                        <tbody id="modalServiceList">
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                <th id="totalDebit">0.00</th>
                                <th id="totalCredit">0.00</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
        <div class="p-3 border-top d-flex gap-2">
            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="offcanvas">Cancel</button>
            <button class="btn btn-primary w-50" id="saveJournalBtn">Submit</button>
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


        // Prevent negative & non-numeric input
        $(document).on("input", "#debit, #credit", function () {
            this.value = this.value
                .replace(/[^0-9.]/g, "")     // Only numbers & dot
                .replace(/(\..*)\./g, "$1"); // Only 1 decimal
        });

        // Debit → disable Credit
        $(document).on('input', '#debit', function () {
            $("#credit").prop("disabled", $(this).val() !== "");
        });

        // Credit → disable Debit
        $(document).on('input', '#credit', function () {
            $("#debit").prop("disabled", $(this).val() !== "");
        });

        let journalRows = [];

        // Add Entry Button
        $(document).on("click", "#addEntrySubmit", function (e) {
            e.preventDefault();

            let account = $("#useraccountId").val();
            let accountName = $("#useraccountId option:selected").text().trim();
            let debit = $("#debit").val();
            let credit = $("#credit").val();
            let narration = $("#narration").val();

            // Validation
            if (!account) {
                toastr.error("Please select a party");
                return;
            }

            // Prevent same party multiple times
            let exists = journalRows.find(r => r.useraccountId == account);
            if (exists) {
                toastr.error("This party already added");
                return;
            }

            if (debit === "" && credit === "") {
                toastr.error("Enter Debit or Credit");
                return;
            }

            journalRows.push({
                useraccountId: account,
                debit: parseFloat(debit || 0),
                credit: parseFloat(credit || 0),
                narration: narration
            });

            $("#modalServiceList").append(`
                <tr>
                    <td>${accountName}</td>
                    <td>${debit || "-"}</td>
                    <td>${credit || "-"}</td>
                    <td>${narration}</td>
                    <td class="text-center">
                        <button class="btn btn-danger btn-sm deleteRow" data-index="${journalRows.length - 1}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `);

            updateTotalFooter(); // 👈 Update totals

            // Reset input fields
            $("#useraccountId").val("").trigger("change");
            $("#debit").val("").prop("disabled", false);
            $("#credit").val("").prop("disabled", false);
            $("#narration").val("");
        });

        // Delete row
        $(document).on("click", ".deleteRow", function () {
            let index = $(this).data("index");
            journalRows.splice(index, 1);
            $(this).closest("tr").remove();
            updateTotalFooter();
        });

        // Footer Calculation
        function updateTotalFooter() {
            let totalDebit = 0;
            let totalCredit = 0;

            journalRows.forEach(r => {
                totalDebit += parseFloat(r.debit || 0);
                totalCredit += parseFloat(r.credit || 0);
            });

            $("#totalDebit").text(totalDebit.toFixed(2));
            $("#totalCredit").text(totalCredit.toFixed(2));
        }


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
                url: "{{ route('employee.accountant.journal-entries.data') }}",
                data: function (d) {
                    d.moduleType = moduleType;   // 👈 send to backend
                }
            },
            columns: [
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
                    data: 'accountName',
                    name: 'accountName'
                },
                {
                    data: 'debit',
                    name: 'debit'
                },
                {
                    data: 'credit',
                    name: 'credit'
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
                    data: 'createdType',
                    name: 'createdType'
                },
                {
                    data: 'createdByName',
                    name: 'createdByName'
                },
            ],
            order: [
                [0, 'desc']
            ],
            pageLength: 15,
            lengthMenu: [15,30,50,70,100],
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

         // When Add add-journal offcanvas opens
        $('#add-journal').on('shown.bs.offcanvas', function () {

            const type = "JOURNAL ENTRIES";   // value to send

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


     // Add addJournalEntriesForm validation
    $('#addJournalEntriesForm').validate({
        rules: {
            unicode: { required: true },
            date: { required: true },
        },
        messages: {
            unicode: { required: "Please generate unicode" },
            date: { required: "Please enter date" },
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

            // Check minimum one record added
                if (journalRows.length === 0) {
                    toastr.error("Add at least one journal entry before saving.");
                    return;
                }

            // Check Debit = Credit
                let totalDebit = 0;
                let totalCredit = 0;

                journalRows.forEach(r => {
                    totalDebit += parseFloat(r.debit || 0);
                    totalCredit += parseFloat(r.credit || 0);
                });

                if (totalDebit !== totalCredit) {
                    toastr.error("Total Debit and Total Credit must be equal.");
                    return;
                }

            // If everything OK → Prepare & Send Data
                let formData = new FormData($("#addJournalEntriesForm")[0]);
                formData.append("rows", JSON.stringify(journalRows));

            $.ajax({
                url: "{{ route('employee.accountant.journal-entries.store') }}",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#saveJournalBtn').prop('disabled', true); },
                success: function(res){
                    hideOffcanvas('add-journal');
                    form.reset();
                    $('#addJournalEntriesForm').validate().resetForm();
                    $('#addJournalEntriesForm .is-valid, #addJournalEntriesForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Journal Entries added') || alert('Journal Entries added'); }

                    setTimeout(function () {
                        location.reload();
                    }, 800);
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
                            window.toastr?.error('Error adding Journal Entries') || alert('Error adding Journal Entries');
                        }
                    }
                },
                complete: function(){ $('#saveJournalBtn').prop('disabled', false); }
            });

        } // submitHandler
    }); // add finance end

}); // end ready
</script>
@endpush
