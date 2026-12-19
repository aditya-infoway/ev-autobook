@extends('mainbranch.layouts.app')
@section('title', 'Sales Invoice')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Sales Invoice</div>
                </div>
            </div>
            <ul class="table-top-head mt-2">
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
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" href="{{ route('main-branch.create-sales-invoice') }}"><i
                        class="ti ti-circle-plus me-1"></i>Create Sales Invoice</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card modern-card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="leadTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Q. No</th>
                                <th>Booking No</th>
                                <th>Booking Date</th>
                                <th>Invoice No</th>
                                <th>Invoice Date</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Invoice Print</th>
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

@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#leadTable')) {
        $('#leadTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.sales-invoice.data') }}",
        },
        createdRow: function (row, data, dataIndex) {
            if (data.leadStatus && data.leadStatus.trim().toLowerCase() === "lost") {
                $(row).find('td').css('background-color', '#ffe5e5');
            }
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
            },
            { data: 'quotationNo', name: 'quotationNo' },
            { data: 'bookingNo', name: 'bookingNo' },
            { data: 'bookingDate', name: 'bookingDate' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'invoiceDate', name: 'invoiceDate' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'cityName', name: 'cityName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'invoiceCreatedType', name: 'invoiceCreatedType' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    return `
                            <button class="btn btn-sm ms-1"
                                style="background-color: #25D366; color: white; border-color: #25D366; width: max-content;"
                                onclick="window.open('/main-branch/invoice-print/${enc}', '_blank')">
                                <i class="fas fa-print"></i>
                            </button>
                        `;
                }
            },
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

</script>
@endpush