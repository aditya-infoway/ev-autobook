@extends('employee.layouts.app')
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
                                <th>Q. No</th>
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
                                <th>Required Choice No</th>
                                <th>Suggest No</th>
                                <th>Branch</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Broker Status</th>
                                <th>Finance Status</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>Delivery Print</th>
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
            url: "{{ route('employee.accountant.vehicle-delivery.data') }}",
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
            { data: 'requiredChoiceNo', name: 'requiredChoiceNo' },
            { data: 'suggestNo', name: 'suggestNo' },
            { data: 'branchName', name: 'branchName' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'vehicleDeliveryCreatedType', name: 'vehicleDeliveryCreatedType' },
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
                data: 'financeStatus',
                name: 'financeStatus',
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
                name: 'status',
                render: function (data, type, row) {
                    // Both broker and finance approved
                    if (row.brokerStatus == 2 && row.financeStatus == 2) {
                        return '<span class="badge bg-success">Success</span>';
                    } else {
                        return '<span class="badge bg-warning text-dark">Pending</span>';
                    }
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    return `
                        <div class="edit-delete-action d-flex align-items-center gap-1">
                            <a class="btn btn-sm ms-1 p-2" href="/employee/accountant/vehicle-delivery/view/${enc}"
                                title="View" data-bs-toggle="tooltip">
                                <i class="fas fa-eye"></i>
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
                            ${isApproved ? `onclick="window.open('/employee/delivery-print/${enc}', '_blank')"` : 'disabled'}>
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