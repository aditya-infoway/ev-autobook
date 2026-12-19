@extends('layouts.app')
@section('title', 'Booking')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Booking</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <input type="text" class="form-control" id="entryDateRange" autocomplete="off" style="min-width:220px;">
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <select class="form-select" id="searchField" style="min-width:170px;">
                        <option value="quotationNo">Quotation No</option>
                        <option value="quotationDate">Quotation Date</option>
                        <option value="bookingNo">Booking No</option>
                        <option value="bookingDate">Booking Date</option>
                        <option value="customerName">Customer Name</option>
                        <option value="mobileNo">Mobile No</option>
                        <option value="cityName">City</option>
                        <option value="modelName">Model</option>
                        <option value="variantName">Variant</option>
                        <option value="colourName">Colour</option>
                        <option value="chassisNo">Chassis No</option>
                        <option value="batteryNo">Battery No</option>
                        <option value="motorNo">Motor No</option>
                        <option value="executiveName">Executive Name</option>
                        <option value="purchaseDate">Purchase Date</option>
                        <option value="deliveryTime">Delivery Time</option>
                        <option value="paymentType">Payment Type</option>
                        <option value="branchName">Branch</option>
                        <option value="createdByName">Created By</option>
                        <option value="createdType">Created Type</option>
                        <option value="followUpStatus">Follow-up Status</option>
                        <option value="leadStatus">Lead Status</option>
                        <option value="requestStatus">Status</option>
                    </select>
                </li>
                <li>
                    <span id="searchValueContainer" style="display:inline-block; min-width:200px;"></span>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="lead-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="lead-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" href="{{ route('create-booking') }}"><i
                        class="ti ti-circle-plus me-1"></i>Add Booking</a>
            </div>
        </div>

        <div class="card modern-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="leadTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Q. No</th>
                                <th>Q. Date</th>
                                <th>Booking No</th>
                                <th>Booking Date</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th>Executive</th>
                                <th>Purchase Date</th>
                                <th>Delivery Time</th>
                                <th>Payment Type</th>
                                <th>Total Amount</th>
                                <th>Branch</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Q. Created By</th>
                                <th>Payment</th>
                                <th>Follow-up</th>
                                <th>Lead Status</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>New Chassis Allot</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // ---------- NEW: Entry Date Range (default This Month) ----------
    let fyRange;
    try {
        fyRange = getFinancialYearRange();
    } catch (e) {
        fyRange = { start: moment().startOf('year'), end: moment().endOf('year') };
    }

    const entryStart = moment().startOf('month');
    const entryEnd   = moment();

    function updateEntryDateDisplay(s, e) {
        $('#entryDateRange').val(s.format('DD-MM-YYYY') + ' - ' + e.format('DD-MM-YYYY'));
    }

    $('#entryDateRange').daterangepicker({
        startDate: entryStart,
        endDate: entryEnd,
        autoUpdateInput: false,
        locale: { format: 'DD-MM-YYYY' },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment()],
            'Last Month': [
                moment().subtract(1, 'month').startOf('month'),
                moment().subtract(1, 'month').endOf('month')
            ],
            'This Year': [fyRange.start, fyRange.end]
        }
    }, updateEntryDateDisplay);

    updateEntryDateDisplay(entryStart, entryEnd);

    $('#entryDateRange').on('apply.daterangepicker', function (ev, picker) {
        updateEntryDateDisplay(picker.startDate, picker.endDate);
        table.draw();
    });

    if ($.fn.DataTable.isDataTable('#leadTable')) {
        $('#leadTable').DataTable().destroy();
    }

    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('booking.data') }}",
            data: function (d) {
                const fieldKey = $('#searchField').val();
                d.searchField = fieldKey;

                const dateFields = ['quotationDate', 'bookingDate', 'purchaseDate'];
                if (dateFields.includes(fieldKey)) {
                    const val = $('#searchValue').val();
                    if (val && val.includes(' - ')) {
                        const parts = val.split(' - ');
                        d.dateFrom = parts[0];
                        d.dateTo = parts[1];
                    }
                } else {
                    d.searchValue = $('#searchValue').val();
                }

                // ---- NEW: entry date range ----
                const entryRange = $('#entryDateRange').val();
                if (entryRange && entryRange.includes(' - ')) {
                    const ep = entryRange.split(' - ');
                    d.entryFrom = ep[0];
                    d.entryTo   = ep[1];
                }
            }
        },
        createdRow: function (row, data) {
            if (data.leadStatus && data.leadStatus.trim().toLowerCase() === "lost") {
                $(row).find('td').css('background-color', '#ffe5e5');
            }
        },
        columns: [
            { data: null, orderable: false, searchable: false,
              render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'quotationNo', name: 'quotationNo' },
            { data: 'quotationData', name: 'quotationData' },
            { data: 'bookingNo', name: 'bookingNo' },
            { data: 'bookingDate', name: 'bookingDate' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'cityName', name: 'cityName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'chassisNo', name: 'chassisNo' },
            { data: 'batteryNo', name: 'batteryNo' },
            { data: 'motorNo', name: 'motorNo' },
            { data: 'salesexecutiveName', name: 'salesexecutiveName' },
            { data: 'expectedPurchaseDate', name: 'expectedPurchaseDate' },
            { data: 'expectedDeliveryTime', name: 'expectedDeliveryTime' },
            { data: 'paymentType', name: 'paymentType',
              render: d => d ? `<span class="badge bg-info">${d}</span>` : '' },
            { data: 'totalAmount', name: 'totalAmount' },
            { data: 'branchName', name: 'branchName' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
            { data: 'quotationCreatedByName', name: 'quotationCreatedByName' },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: (data, type, row) => {
                    const pay = getPaymentStatus(row.invoiceAmount, row.paymentAmount, row.totalAmount);
                    return `<span class="badge ${pay.class}">${pay.text}</span>`;
                }
            },
            { data: 'callResponse', name: 'callResponse', className: 'text-center',
              render: d => d ? `<span class="badge bg-info">${d}</span>` : '' },
            { data: 'leadStatus', name: 'leadStatus', className: 'text-center',
              render: d => d ? `<span class="badge ${getStatusBadgeClass(d)}">${d}</span>` : '' },
            {
                data: 'requestStatus',
                name: 'requestStatus',
                className: 'text-center',
                render: function(d) {
                    let badgeClass = 'bg-warning';
                    let text = 'Pending';

                    if (d == '1') { badgeClass = 'bg-success'; text = 'Approved'; }
                    else if (d == '2') { badgeClass = 'bg-danger'; text = 'Reject'; }
                    else if (d == '3') { badgeClass = 'bg-secondary'; text = 'Chassis Pending'; }

                    return `<span class="badge ${badgeClass}">${text}</span>`;
                }
            },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const bookingId = row.bookingId;
                    const canDelete =
                        (row.isBooking == 0 || row.isBooking == null) &&
                        row.leadStatus !== 'Lost';

                    return `
                        <div class="edit-delete-action">
                            <a class="me-2 p-2" href="/booking/edit/${enc}">
                                <i data-feather="edit"></i>
                            </a>
                            <a class="me-2 p-2" href="#">
                                <i data-feather="eye"></i>
                            </a>
                            <a class="btn btn-sm p-2 ms-1 ${canDelete ? 'cancel-booking-btn' : 'disabled'}"
                                ${canDelete ? `data-id="${bookingId}"` : 'href="javascript:void(0)" style="pointer-events:none;opacity:.5;"'}
                                title="${canDelete ? 'Cancel' : 'Chassis Allocated'}"
                                data-bs-toggle="tooltip">
                                <i class="fa-regular fa-circle-xmark"></i>
                            </a>
                        </div>`;
                }
            },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const allotBtn =
                        (row.requestStatus == 2 || row.requestStatus == 3) &&
                        row.leadStatus !== 'Lost';

                    return `
                        <div class="edit-delete-action">
                            <a class="btn btn-sm p-2 ms-1 ${allotBtn ? 'new-chassis-allot-btn' : 'disabled'}"
                                ${allotBtn ? `href="/new-chassis-allot/${enc}"` : `href="javascript:void(0)" style="pointer-events:none;opacity:.5;"`}
                                title="${allotBtn ? 'New Chassis Allot' : 'Not Available'}"
                                data-bs-toggle="tooltip">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>`;
                }
            },
        ],
        order: [[0, 'desc']],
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

    function getStatusBadgeClass(status) {
        switch (status) {
            case 'Hot': return 'bg-danger';
            case 'Warm': return 'bg-warning text-dark';
            case 'Cold': return 'bg-info';
            case 'Booked': return 'bg-primary';
            case 'Vehicle Alloted': return 'bg-secondary';
            case 'Accessories Alloted': return 'bg-dark';
            case 'Invoice': return 'bg-success';
            case 'Chassis Alloted': return 'bg-info';
            case 'Lost': return 'bg-primary';
            default: return 'bg-light text-dark';
        }
    }

    function getPaymentStatus(invoiceAmount, paymentAmount, totalAmount) {
        invoiceAmount = parseFloat(invoiceAmount) || 0;
        paymentAmount = parseFloat(paymentAmount) || 0;
        totalAmount   = parseFloat(totalAmount)   || 0;

        if (invoiceAmount === 0) {
            if (totalAmount === 0) return { text: 'Pending', class: 'bg-warning' };
            invoiceAmount = totalAmount;
        }
        if (paymentAmount === 0) return { text: 'Pending', class: 'bg-warning' };
        if (paymentAmount === invoiceAmount) return { text: 'Completed', class: 'bg-success' };
        if (paymentAmount < invoiceAmount) return { text: 'Short', class: 'bg-danger' };
        if (paymentAmount > invoiceAmount) return { text: 'Extra', class: 'bg-primary' };
        return { text: 'Pending', class: 'bg-warning' };
    }

    // ------------- CANCEL BOOKING -------------
    $('#leadTable').on('click', '.cancel-booking-btn', function(e) {
        e.preventDefault();
        const bookingId = $(this).data('id');
        const url = "{{ url('booking/cancel') }}/" + bookingId;

        Swal.fire({
            text: "Are you sure you want to cancel this booking?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            buttonsStyling: false,
            confirmButtonText: "Yes",
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        table.ajax.reload(null, false);
                        if (res.success) toastr.success('Booking cancel successfully.');
                        else toastr.error(res.message);
                    },
                    error: function(xhr) {
                        let message = 'Cancel failed';
                        if (xhr.responseJSON && xhr.responseJSON.message) message = xhr.responseJSON.message;
                        toastr.error(message);
                    }
                });
            }
        });
    });

    // ===== Master data from server (dropdown fields) =====
    let modelOptionsHtml = '';
    @foreach($modelsList as $md)
        modelOptionsHtml += `<option value="{{ e($md->modelName) }}">{{ e($md->modelName) }}</option>`;
    @endforeach

    let variantOptionsHtml = '';
    @foreach($variantList as $vr)
        variantOptionsHtml += `<option value="{{ e($vr->variantName) }}">{{ e($vr->variantName) }}</option>`;
    @endforeach

    let colourOptionsHtml = '';
    @foreach($colourList as $cl)
        colourOptionsHtml += `<option value="{{ e($cl->colourName) }}">{{ e($cl->colourName) }}</option>`;
    @endforeach

    let branchOptionsHtml = '<option value="main">{{ $usercompany->companyName }}</option>';
    @foreach($branchList as $br)
        branchOptionsHtml += `<option value="{{ $br->id }}">{{ e($br->branchName) }}</option>`;
    @endforeach

    let executiveOptionsHtml = '';
    @foreach($employeeList as $emp)
        executiveOptionsHtml += `<option value="{{ e($emp->name) }}">{{ e($emp->name) }}</option>`;
    @endforeach

    // ===== Field -> input type config =====
    const searchFieldConfig = {
        quotationNo:    { label: 'Quotation No', type: 'text' },
        quotationDate:  { label: 'Quotation Date', type: 'daterange' },
        bookingNo:      { label: 'Booking No', type: 'text' },
        bookingDate:    { label: 'Booking Date', type: 'daterange' },
        customerName:   { label: 'Customer Name', type: 'text' },
        mobileNo:       { label: 'Mobile No', type: 'text' },
        cityName:       { label: 'City', type: 'text' },
        modelName:      { label: 'Model', type: 'select', options: modelOptionsHtml },
        variantName:    { label: 'Variant', type: 'select', options: variantOptionsHtml },
        colourName:     { label: 'Colour', type: 'select', options: colourOptionsHtml },
        chassisNo:      { label: 'Chassis No', type: 'text' },
        batteryNo:      { label: 'Battery No', type: 'text' },
        motorNo:        { label: 'Motor No', type: 'text' },
        executiveName:  { label: 'Executive', type: 'select', options: executiveOptionsHtml },
        purchaseDate:   { label: 'Purchase Date', type: 'daterange' },
        deliveryTime:   { label: 'Delivery Time', type: 'text' },
        paymentType:    { label: 'Payment Type', type: 'select', options: `
            <option value="CASH">CASH</option>
            <option value="BANK">BANK</option>
            <option value="FINANCE">FINANCE</option>` },
        branchName:     { label: 'Branch', type: 'select', options: branchOptionsHtml },
        createdByName:  { label: 'Created By', type: 'text' },
        createdType:    { label: 'Created Type', type: 'select', options: `
            <option value="Super Admin">Super Admin</option>
            <option value="Branch">Branch</option>
            <option value="Sales Manager">Sales Manager</option>
            <option value="Sales Executive">Sales Executive</option>
            <option value="Team Leader">Team Leader</option>` },
        followUpStatus: { label: 'Follow-up Status', type: 'select', options: `
            <option value="New">New</option>
            <option value="Connected">Connected</option>
            <option value="Not Connected">Not Connected</option>
            <option value="Busy">Busy</option>
            <option value="Switch Off">Switch Off</option>
            <option value="Rejected">Rejected</option>
            <option value="Waiting">Waiting</option>
            <option value="Out Of Network">Out Of Network</option>
            <option value="Call Back">Call Back</option>
            <option value="Other">Other</option>` },
        leadStatus:     { label: 'Lead Status', type: 'select', options: `
            <option value="Hot">Hot</option>
            <option value="Warm">Warm</option>
            <option value="Cold">Cold</option>
            <option value="Booked">Booked</option>
            <option value="Vehicle Alloted">Vehicle Alloted</option>
            <option value="Accessories Alloted">Accessories Alloted</option>
            <option value="Chassis Alloted">Chassis Alloted</option>
            <option value="Invoice">Invoice</option>
            <option value="Lost">Lost</option>` },
        requestStatus:  { label: 'Status', type: 'select', options: `
            <option value="0">Pending</option>
            <option value="1">Approved</option>
            <option value="2">Reject</option>
            <option value="3">Chassis Pending</option>` },
    };

    // ===== Render input based on selected field =====
    function renderSearchInput(fieldKey) {
        const cfg = searchFieldConfig[fieldKey];
        const $container = $('#searchValueContainer');
        $container.empty();
        if (!cfg) return;

        if (cfg.type === 'text') {
            $container.html(`<input type="text" class="form-control" id="searchValue" placeholder="Enter ${cfg.label}">`);
            $('#searchValue').on('keyup change', function () { table.draw(); });
        }
        else if (cfg.type === 'select') {
            $container.html(`<select class="form-select select2" id="searchValue" style="width:200px;">
                <option value="">Select ${cfg.label}</option>${cfg.options}</select>`);
            $('#searchValue').select2({ dropdownAutoWidth: true, width: '200px' });
            $('#searchValue').on('change', function () { table.draw(); });
        }
        else if (cfg.type === 'daterange') {
            $container.html(`<input type="text" class="form-control" id="searchValue" placeholder="Select Date Range" autocomplete="off">`);
            $('#searchValue').daterangepicker({
                autoUpdateInput: false,
                locale: { format: 'DD-MM-YYYY', cancelLabel: 'Clear' }
            });
            $('#searchValue').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
                table.draw();
            });
            $('#searchValue').on('cancel.daterangepicker', function () {
                $(this).val('');
                table.draw();
            });
        }
    }

    $('#searchField').on('change', function () {
        renderSearchInput($(this).val());
        table.draw();
    });

    $('#exportExcelBtn').off('click').on('click', function (e) {
        e.preventDefault(); e.stopPropagation();
        reportExport("{{ route('booking.data') }}", 'GET', ['quotationDate', 'bookingDate', 'purchaseDate'], table.search());
    });

    // page load par default input
    renderSearchInput('quotationNo');
</script>
@endpush