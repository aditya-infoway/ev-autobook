@extends('broker.layouts.app')
@section('title', 'Exchange Lead')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Exchange Lead</div>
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
        </div>
        <!-- /product list -->
        <div class="card modern-card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="leadTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Year</th>
                                <th>Status</th>
                                <th>Action</th>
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
            url: "{{ route('broker.exchange-lead.data') }}",
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
            },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'cityName', name: 'cityName' },
            { data: 'existingCustomerModel', name: 'existingCustomerModel' },
            { data: 'existingCustomerVariant', name: 'existingCustomerVariant' },
            { data: 'existingVehicleYear', name: 'existingVehicleYear' },
            {
                data: 'brokerStatus',
                name: 'brokerStatus',
                render: function (data, type, row) {
                    if (data == 0) {
                        return '<span class="badge bg-warning text-dark">Pending</span>';
                    } else if (data == 1) {
                        return '<span class="badge bg-danger">Reject</span>';
                    } else if (data == 2) {
                        return '<span class="badge bg-success">Approved</span>';
                    } else {
                        return '<span class="badge bg-secondary">N/A</span>';
                    }
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    // If status is Approved (2), disable details button
                    if (row.brokerStatus == 2) {
                        return `
                            <div class="edit-delete-action">
                                <a class="me-2 p-2 disabled"
                                href="javascript:void(0);"
                                style="pointer-events: none; opacity: 0.5; cursor: not-allowed;"
                                title="Approved - Details disabled">
                                    <i data-feather="eye"></i>
                                </a>
                            </div>`;
                    }

                    // Normal details button
                    return `
                        <div class="edit-delete-action">
                            <a class="me-2 p-2"
                            href="/broker/exchange-lead/details/${enc}"
                            title="View Details">
                                <i data-feather="eye"></i>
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

</script>
@endpush