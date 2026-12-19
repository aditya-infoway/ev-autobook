@extends('layouts.app')
@section('title', 'Vehicle Delivery')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Vehicle Delivery</div>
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
                        <option value="nomineeName">Nominee Name</option>
                        <option value="nomineeDob">Nominee DOB</option>
                        <option value="relationNominee">Relation With Nominee</option>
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
                        <option value="requiredChoiceNo">Required Choice No</option>
                        <option value="suggestNo">Suggest No</option>
                        <option value="branchName">Branch</option>
                        <option value="createdByName">Created By</option>
                        <option value="createdType">Created Type</option>
                        <option value="followUpStatus">Follow-up Status</option>
                        <option value="leadStatus">Lead Status</option>
                        <option value="brokerStatus">Broker Status</option>
                        <option value="financeStatus">Finance Status</option>
                        <option value="status">Status</option>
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
                <a class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" href="{{ route('chassis-allocation.select') }}"><i
                        class="ti ti-circle-plus me-1"></i>Vehicle Delivery</a>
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
                                <th>Nominee Name</th>
                                <th>Nominee DOB</th>
                                <th>Relation With Nominee</th>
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
                                <th>Required Choice No</th>
                                <th>Suggest No</th>
                                <th>Branch</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Q. Created By</th>
                                <th>Payment</th>
                                <th>Follow-up</th>
                                <th>Lead Status</th>
                                <th>Broker Status</th>
                                <th>Finance Status</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>Delivery Print</th>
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

    function approvalBadge(data) {
        if (data == 0) return '<span class="badge bg-warning text-dark">Pending</span>';
        if (data == 1) return '<span class="badge bg-danger">Reject</span>';
        if (data == 2) return '<span class="badge bg-success">Approved</span>';
        return '<span class="badge bg-secondary">N/A</span>';
    }

    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('chassis-allocation.data') }}",
            type: "POST",
            data: function (d) {
                const fieldKey = $('#searchField').val();
                d.searchField = fieldKey;

                const dateFields = ['quotationDate', 'bookingDate', 'purchaseDate', 'nomineeDob'];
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
            { data: 'nomineeName', name: 'nomineeName' },
            { data: 'nomineeDateOfBirth', name: 'nomineeDateOfBirth' },
            { data: 'relationNominee', name: 'relationNominee' },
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
            { data: 'requiredChoiceNo', name: 'requiredChoiceNo' },
            { data: 'suggestNo', name: 'suggestNo' },
            { data: 'branchName', name: 'branchName' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'vehicleDeliveryCreatedType', name: 'vehicleDeliveryCreatedType' },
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
            { data: 'brokerStatus', name: 'brokerStatus', render: d => approvalBadge(d) },
            { data: 'financeStatus', name: 'financeStatus', render: d => approvalBadge(d) },
            {
                data: null,
                name: 'status',
                render: function (data, type, row) {
                    if (row.brokerStatus == 2 && row.financeStatus == 2) {
                        return '<span class="badge bg-success">Success</span>';
                    }
                    return '<span class="badge bg-warning text-dark">Pending</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const bookingId = row.bookingId;

                    const canDelete =
                        row.invoiceNo == null && row.leadStatus !== 'Lost';

                    return `
                        <div class="edit-delete-action d-flex align-items-center gap-1">
                            <a class="btn btn-sm ms-1 p-2" href="/vehicle-delivery/view/${enc}?from=delivery"
                                title="View" data-bs-toggle="tooltip">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a class="btn btn-sm p-2 ms-1 ${canDelete ? 'delete-vehicle-delivery-btn' : 'disabled'}"
                                ${canDelete ? `data-id="${bookingId}"` : 'href="javascript:void(0)" style="pointer-events:none;opacity:.5;"'}
                                title="Delete Vehicle Delivery"
                                data-bs-toggle="tooltip">
                                <i data-feather="trash-2" class="feather-trash-2"></i>
                            </a>
                        </div>
                    `;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const isApproved = row.requestStatus == 1;

                    return `
                        <button class="btn btn-sm ms-1 ${isApproved ? '' : 'disabled'}"
                            style="
                                background-color:${isApproved ? '#25D366' : '#6c757d'};
                                color:white;
                                border-color:${isApproved ? '#25D366' : '#6c757d'};
                                width:max-content;
                                cursor:${isApproved ? 'pointer' : 'not-allowed'};
                            "
                            ${isApproved ? `onclick="window.open('/delivery-print/${enc}', '_blank')"` : 'disabled'}>
                            <i class="fas fa-print"></i>
                        </button>
                    `;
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

    // ------------- DELETE -------------
    $('#leadTable').on('click', '.delete-vehicle-delivery-btn', function(e) {
        e.preventDefault();
        const bookingId = $(this).data('id');
        const url = "{{ url('vehicle-delivery/delete') }}/" + bookingId;

        Swal.fire({
            text: "Are you sure you want to delete this vehicle delivery?",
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
                        if (res.success) toastr.success('Vehicle delivery deleted successfully.');
                        else toastr.error(res.message);
                    },
                    error: function(xhr) {
                        let message = 'Delete failed';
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

    const approvalOptions = `
        <option value="0">Pending</option>
        <option value="1">Reject</option>
        <option value="2">Approved</option>`;

    // ===== Field -> input type config =====
    const searchFieldConfig = {
        quotationNo:      { label: 'Quotation No', type: 'text' },
        quotationDate:    { label: 'Quotation Date', type: 'daterange' },
        bookingNo:        { label: 'Booking No', type: 'text' },
        bookingDate:      { label: 'Booking Date', type: 'daterange' },
        customerName:     { label: 'Customer Name', type: 'text' },
        mobileNo:         { label: 'Mobile No', type: 'text' },
        cityName:         { label: 'City', type: 'text' },
        nomineeName:      { label: 'Nominee Name', type: 'text' },
        nomineeDob:       { label: 'Nominee DOB', type: 'daterange' },
        relationNominee:  { label: 'Relation', type: 'text' },
        modelName:        { label: 'Model', type: 'select', options: modelOptionsHtml },
        variantName:      { label: 'Variant', type: 'select', options: variantOptionsHtml },
        colourName:       { label: 'Colour', type: 'select', options: colourOptionsHtml },
        chassisNo:        { label: 'Chassis No', type: 'text' },
        batteryNo:        { label: 'Battery No', type: 'text' },
        motorNo:          { label: 'Motor No', type: 'text' },
        executiveName:    { label: 'Executive', type: 'select', options: executiveOptionsHtml },
        purchaseDate:     { label: 'Purchase Date', type: 'daterange' },
        deliveryTime:     { label: 'Delivery Time', type: 'text' },
        paymentType:      { label: 'Payment Type', type: 'select', options: `
            <option value="CASH">CASH</option>
            <option value="BANK">BANK</option>
            <option value="FINANCE">FINANCE</option>` },
        requiredChoiceNo: { label: 'Required Choice No', type: 'select', options: `
            <option value="Yes">Yes</option>
            <option value="No">No</option>` },
        suggestNo:        { label: 'Suggest No', type: 'text' },
        branchName:       { label: 'Branch', type: 'select', options: branchOptionsHtml },
        createdByName:    { label: 'Created By', type: 'text' },
        createdType:      { label: 'Created Type', type: 'select', options: `
            <option value="Super Admin">Super Admin</option>
            <option value="Branch">Branch</option>
            <option value="Sales Manager">Sales Manager</option>
            <option value="Sales Executive">Sales Executive</option>
            <option value="Team Leader">Team Leader</option>` },
        followUpStatus:   { label: 'Follow-up Status', type: 'select', options: `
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
        leadStatus:       { label: 'Lead Status', type: 'select', options: `
            <option value="Hot">Hot</option>
            <option value="Warm">Warm</option>
            <option value="Cold">Cold</option>
            <option value="Booked">Booked</option>
            <option value="Vehicle Alloted">Vehicle Alloted</option>
            <option value="Accessories Alloted">Accessories Alloted</option>
            <option value="Chassis Alloted">Chassis Alloted</option>
            <option value="Invoice">Invoice</option>
            <option value="Lost">Lost</option>` },
        brokerStatus:     { label: 'Broker Status', type: 'select', options: approvalOptions },
        financeStatus:    { label: 'Finance Status', type: 'select', options: approvalOptions },
        status:           { label: 'Status', type: 'select', options: `
            <option value="Success">Success</option>
            <option value="Pending">Pending</option>` },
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
        reportExport("{{ route('chassis-allocation.data') }}", 'POST', ['quotationDate', 'bookingDate', 'purchaseDate', 'nomineeDob'], table.search());
    });

    // page load par default input
    renderSearchInput('quotationNo');
</script>
@endpush