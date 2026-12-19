@extends('layouts.app')
@section('title', 'Branch Wise Lead Details')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">

        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">
                        Lead Details - {{ $branchName }}
                        <span class="badge bg-primary ms-2">{{ $statusLabel }}</span>
                    </div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('branch-wise-lead') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="card modern-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="leadDetailTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                {{-- Lead --}}
                                <th>Date</th>
                                <th>Lead ID</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>Source</th>
                                <th>Lead Created By</th>
                                <th>Lead Created Type</th>
                                {{-- Quotation --}}
                                <th>Q. No</th>
                                <th>Q. Date</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Executive</th>
                                <th>Purchase Date</th>
                                <th>Delivery Time</th>
                                <th>Payment Type</th>
                                <th>DMS Enquiry No</th>
                                <th>DMS Enquiry Date</th>
                                <th>Total Amount</th>
                                <th>Q. Created By</th>
                                <th>Q. Created Type</th>
                                <th>Payment</th>
                                <th>Follow-up</th>
                                <th>Lead Status</th>
                                <th>Quotation Status</th>
                                {{-- Booking --}}
                                <th>Booking No</th>
                                <th>Booking Date</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th>Booking Created By</th>
                                <th>Booking Created Type</th>
                                <th>Booking Status</th>
                                {{-- Vehicle Delivery --}}
                                <th>Nominee Name</th>
                                <th>Nominee DOB</th>
                                <th>Relation With Nominee</th>
                                <th>Required Choice No</th>
                                <th>Suggest No</th>
                                <th>Invoice No</th>
                                <th>Invoice Amount</th>
                                <th>Broker Status</th>
                                <th>Finance Status</th>
                                <th>Delivery Status</th>
                                <th>Delivery Created By</th>
                                <th>Delivery Created Type</th>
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
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    function getStatusBadgeClass(status) {
        switch (status) {
            case 'Hot':                 return 'bg-danger';
            case 'Warm':                return 'bg-warning text-dark';
            case 'Cold':                return 'bg-info';
            case 'Booked':              return 'bg-primary';
            case 'Vehicle Alloted':     return 'bg-secondary';
            case 'Accessories Alloted': return 'bg-dark';
            case 'Invoice':             return 'bg-success';
            case 'Chassis Alloted':     return 'bg-info';
            case 'Lost':                return 'bg-secondary';
            default:                    return 'bg-light text-dark';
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

    function approvalBadge(data) {
        if (data == null || data === '') return '';
        if (data == 0) return '<span class="badge bg-warning text-dark">Pending</span>';
        if (data == 1) return '<span class="badge bg-danger">Reject</span>';
        if (data == 2) return '<span class="badge bg-success">Approved</span>';
        return '<span class="badge bg-secondary">N/A</span>';
    }

    function bookingStatusBadge(row) {
        if (!row.bookingNo) return '';
        let cls = 'bg-warning', text = 'Pending';
        if (row.requestStatus == '1')      { cls = 'bg-success';   text = 'Approved'; }
        else if (row.requestStatus == '2') { cls = 'bg-danger';    text = 'Reject'; }
        else if (row.requestStatus == '3') { cls = 'bg-secondary'; text = 'Chassis Pending'; }
        return `<span class="badge ${cls}">${text}</span>`;
    }

    function deliveryStatusBadge(row) {
        if (!row.bookingNo) return '';
        return row.isBooking == 1
            ? '<span class="badge bg-success">Delivered</span>'
            : '<span class="badge bg-warning text-dark">Pending</span>';
    }

    if ($.fn.DataTable.isDataTable('#leadDetailTable')) {
        $('#leadDetailTable').DataTable().destroy();
    }

    const table = $('#leadDetailTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch-wise-lead.details.data') }}",
            type: "POST",
            data: function (d) {
                d.branch = @json($encBranch);
                d.status = @json($encStatus);
            }
        },
        createdRow: function (row, data) {
            if (data.leadStatus && data.leadStatus.trim().toLowerCase() === 'lost') {
                $(row).find('td').css('background-color', '#ffe5e5');
            }
        },
        columns: [
            {
                data: null, orderable: false, searchable: false,
                render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
            },

            // ---------- Lead ----------
            { data: 'date', name: 'date' },
            { data: 'leadNo', name: 'leadNo' },
            { data: 'customerName', name: 'customerName' },
            { data: 'mobileNo', name: 'mobileNo' },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (d, t, row) => `<div class="wrap-250">${row.address ?? ''}</div>`
            },
            { data: 'cityName', name: 'cityName' },
            { data: 'source', name: 'source' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },

            // ---------- Quotation ----------
            { data: 'quotationNo', name: 'quotationNo' },
            { data: 'quotationData', name: 'quotationData' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'salesexecutiveName', name: 'salesexecutiveName' },
            { data: 'expectedPurchaseDate', name: 'expectedPurchaseDate' },
            { data: 'expectedDeliveryTime', name: 'expectedDeliveryTime' },
            {
                data: 'paymentType', name: 'paymentType',
                render: d => d ? `<span class="badge bg-info">${d}</span>` : ''
            },
            { data: 'dmsEnquiryNo', name: 'dmsEnquiryNo' },
            { data: 'dmsEnquiryDate', name: 'dmsEnquiryDate' },
            { data: 'totalAmount', name: 'totalAmount' },
            { data: 'quotationCreatedByName', name: 'quotationCreatedByName' },
            { data: 'quotationCreatedType', name: 'quotationCreatedType' },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: (d, t, row) => {
                    if (!row.quotationNo) return '';
                    const pay = getPaymentStatus(row.invoiceAmount, row.paymentAmount, row.totalAmount);
                    return `<span class="badge ${pay.class}">${pay.text}</span>`;
                }
            },
            {
                data: 'callResponse', name: 'callResponse', className: 'text-center',
                render: d => d ? `<span class="badge bg-info">${d}</span>` : ''
            },
            {
                data: 'leadStatus', name: 'leadStatus', className: 'text-center',
                render: d => `<span class="badge ${getStatusBadgeClass(d)}">${d}</span>`
            },
            {
                data: 'quotationNo', name: 'quotationStatus', className: 'text-center',
                render: d => (d && d !== '')
                    ? '<span class="badge bg-success">Generated</span>'
                    : '<span class="badge bg-warning">Pending</span>'
            },

            // ---------- Booking ----------
            { data: 'bookingNo', name: 'bookingNo' },
            { data: 'bookingDate', name: 'bookingDate' },
            { data: 'chassisNo', name: 'chassisNo' },
            { data: 'batteryNo', name: 'batteryNo' },
            { data: 'motorNo', name: 'motorNo' },
            { data: 'bookingCreatedByName', name: 'bookingCreatedByName' },
            { data: 'bookingCreatedType', name: 'bookingCreatedType' },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: (d, t, row) => bookingStatusBadge(row)
            },

            // ---------- Vehicle Delivery ----------
            { data: 'nomineeName', name: 'nomineeName' },
            { data: 'nomineeDateOfBirth', name: 'nomineeDateOfBirth' },
            { data: 'relationNominee', name: 'relationNominee' },
            { data: 'requiredChoiceNo', name: 'requiredChoiceNo' },
            { data: 'suggestNo', name: 'suggestNo' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'invoiceAmount', name: 'invoiceAmount' },
            {
                data: 'brokerStatus', name: 'brokerStatus', className: 'text-center',
                render: (d, t, row) => row.isBooking == 1 ? approvalBadge(d) : ''
            },
            {
                data: 'financeStatus', name: 'financeStatus', className: 'text-center',
                render: (d, t, row) => row.isBooking == 1 ? approvalBadge(d) : ''
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: (d, t, row) => deliveryStatusBadge(row)
            },
            { data: 'deliveryCreatedByName', name: 'deliveryCreatedByName' },
            { data: 'vehicleDeliveryCreatedType', name: 'vehicleDeliveryCreatedType' },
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
        }
    });

    $('#btnRefresh').on('click', function () { table.ajax.reload(null, false); });
</script>
@endpush