@extends('mainbranch.layouts.app')
@section('title', 'RTO Register')

@section('content')

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">RTO Register</div>
                </div>
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn">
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
        </div>

        <div class="card modern-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="rtoRegisterTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Q. No</th>
                                <th>Booking No</th>
                                <th>Booking Date</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Nominee Name</th>
                                <th>Nominee DOB</th>
                                <th>Relation With Nominee</th>
                                <th>DMS Invoice No</th>
                                <th>DMS Invoice Date</th>
                                <th>DMS Invoice File</th>
                                <th>Policy No</th>
                                <th>Insurance Company</th>
                                <th>Insurance Date</th>
                                <th>Due Date</th>
                                <th>Insurance PDF</th>
                                <th>RTO Application No</th>
                                <th>RTO Application Date</th>
                                <th>RTO Registration No</th>
                                <th>RTO Registration Date</th>
                                <th>RC Book</th>
                                <th>Battery Extended Warranty</th>
                                <th>Battery Warranty Image</th>
                                <th>Extended Warranty Certificate</th>
                                <th>Subsidy Token</th>
                                <th>Subsidy Acknowledge</th>
                                <th>Subsidy Status</th>
                                <th>Number Plate Fitment</th>
                                <th>Front Number Plate</th>
                                <th>Rear Number Plate</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Document Status</th>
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
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#rtoRegisterTable')) {
        $('#rtoRegisterTable').DataTable().destroy();
    }

    // Helper: file link ya "N/A" render karega
    function renderFileLink(url) {
        if (!url) return '<span class="text-muted">N/A</span>';
        return `<a href="${url}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye"></i> View
                </a>`;
    }

    // text ya "-" render karega (Subsidy "No" hone par blank rehta hai)
    function renderText(v) {
        return v ? v : '<span class="text-muted">-</span>';
    }

    // Yes / No badge
    function renderYesNo(v) {
        if (!v) return '<span class="text-muted">-</span>';
        return `<span class="badge ${v === 'Yes' ? 'bg-success' : 'bg-secondary'}">${v}</span>`;
    }

    // Approved / Rejected badge
    function renderSubsidyStatus(v) {
        if (!v) return '<span class="text-muted">-</span>';
        return `<span class="badge ${v === 'Approved' ? 'bg-success' : 'bg-danger'}">${v}</span>`;
    }

    // 6 steps ka Complete / Pending status
    function renderSteps(steps) {
        const labels = {
            invoice: 'Invoice', insurance: 'Insurance', rto: 'RTO',
            warranty: 'Ext. Warranty', subsidy: 'Subsidy', hsrp: 'HSRP'
        };
        return Object.keys(labels).map(k => {
            const done = steps && steps[k] == 1;
            return `<div class="mb-1" style="white-space:nowrap">
                        <span class="badge ${done ? 'bg-success' : 'bg-warning text-dark'}">
                            ${labels[k]}: ${done ? 'Complete' : 'Pending'}
                        </span>
                    </div>`;
        }).join('');
    }

    const rtoTable = $('#rtoRegisterTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.rto-register.data') }}",
            type: "POST",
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
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },

            { data: 'nomineeName', name: 'nomineeName' },
            { data: 'nomineeDateOfBirth', name: 'nomineeDateOfBirth' },
            { data: 'relationNominee', name: 'relationNominee' },

            { data: 'dmsInvoiceNo', name: 'dmsInvoiceNo' },
            { data: 'dmsInvoiceDate', name: 'dmsInvoiceDate' },
            {
                data: 'dmsInvoiceFile',
                name: 'dmsInvoiceFile',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },

            { data: 'policyNo', name: 'policyNo' },
            { data: 'companyName', name: 'companyName' },
            { data: 'insuranceDate', name: 'insuranceDate' },
            { data: 'dueDate', name: 'dueDate' },
            {
                data: 'insurancePDF',
                name: 'insurancePDF',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },

            { data: 'rtoApplicationNo', name: 'rtoApplicationNo' },
            { data: 'rtoApplicationDate', name: 'rtoApplicationDate' },
            { data: 'rtoRegistrationNo', name: 'rtoRegistrationNo' },
            { data: 'rtoRegistrationDate', name: 'rtoRegistrationDate' },
            {
                data: 'rcBook',
                name: 'rcBook',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },
            { data: 'extendedWarrantyBattery', name: 'extendedWarrantyBattery', render: (d) => renderText(d) },
            {
                data: 'extendedWarrantyBatteryImage',
                name: 'extendedWarrantyBatteryImage',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },
            {
                data: 'extendedWarrantyCertificate',
                name: 'extendedWarrantyCertificate',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },

            { data: 'subsidyToken', name: 'subsidyToken', render: (d) => renderYesNo(d) },
            {
                data: 'subsidyAcknowledge',
                name: 'subsidyAcknowledge',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },
            { data: 'subsidyStatus', name: 'subsidyStatus', render: (d) => renderSubsidyStatus(d) },

            { data: 'numberPlateFitment', name: 'numberPlateFitment', render: (d) => renderYesNo(d) },
            {
                data: 'frontNumberPlateImage',
                name: 'frontNumberPlateImage',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },
            {
                data: 'rearNumberPlateImage',
                name: 'rearNumberPlateImage',
                orderable: false,
                searchable: false,
                render: (data) => renderFileLink(data)
            },

            { data: 'createdByName', name: 'createdByName' },
            { data: 'documentCreatedType', name: 'documentCreatedType' },

            {
                data: 'steps',
                name: 'steps',
                orderable: false,
                searchable: false,
                render: (steps) => renderSteps(steps)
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
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });
</script>
@endpush