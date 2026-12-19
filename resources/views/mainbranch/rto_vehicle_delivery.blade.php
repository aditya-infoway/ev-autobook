@extends('mainbranch.layouts.app')
@section('title', 'Vehicle Delivery')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<style>
    .doc-steps .nav-link { display:flex; align-items:center; gap:6px; border:1px solid #dee2e6; margin:0 4px 6px 0; color:#555; }
    .doc-steps .nav-link.active { background:#dc3545; color:#fff; border-color:#dc3545; }
    .doc-steps .step-no { width:22px; height:22px; border-radius:50%; background:#e9ecef; color:#333; font-size:12px; display:inline-flex; align-items:center; justify-content:center; }
    .doc-steps .nav-link.active .step-no { background:#fff; color:#dc3545; }
    .doc-steps .step-state.done { color:#28a745; }
    .doc-steps .nav-link.active .step-state.done { color:#fff; }
    .doc-steps .step-state.pending { color:#ffc107; }
    .step-pane { display:none; }
    .step-pane.active { display:block; }
    .existing-file a { font-size:12px; }
    .radio-error { display:block; }
</style>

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
                                <th>Action</th>
                                <th>Delivery Print</th>
                                <th>Document</th>
                                <th>Document Status</th>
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

<div class="modal fade" id="addDocumentModal" tabindex="-1" aria-labelledby="addDocumentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDocumentModalLabel">Add Document</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="addDcoumentForm" enctype="multipart/form-data" autocomplete="off" novalidate>
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">

                <div class="modal-body">

                    <!-- Step nav -->
                    <ul class="nav nav-pills doc-steps mb-3" id="docSteps">
                        <li class="nav-item"><a href="#" class="nav-link active" data-step="1"><span class="step-no">1</span> Invoice <i class="step-state"></i></a></li>
                        <li class="nav-item"><a href="#" class="nav-link" data-step="2"><span class="step-no">2</span> Insurance <i class="step-state"></i></a></li>
                        <li class="nav-item"><a href="#" class="nav-link" data-step="3"><span class="step-no">3</span> RTO <i class="step-state"></i></a></li>
                        <li class="nav-item"><a href="#" class="nav-link" data-step="4"><span class="step-no">4</span> Extended Warranty <i class="step-state"></i></a></li>
                        <li class="nav-item"><a href="#" class="nav-link" data-step="5"><span class="step-no">5</span> Subsidy <i class="step-state"></i></a></li>
                        <li class="nav-item"><a href="#" class="nav-link" data-step="6"><span class="step-no">6</span> HSRP <i class="step-state"></i></a></li>
                    </ul>

                    <!-- STEP 1: Invoice -->
                    <div class="step-pane active" data-pane="1">
                        <h5 class="section-title">Invoice Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">DMS Invoice No.</label>
                                <input type="text" class="form-control step-field" data-step="1" id="dmsInvoiceNo" name="dmsInvoiceNo" placeholder="DMS Invoice No">
                                <div id="add-dmsInvoiceNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">DMS Invoice Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker step-field" data-step="1" name="dmsInvoiceDate" id="dmsInvoiceDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-dmsInvoiceDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">DMS Invoice Upload</label>
                                <input type="file" class="form-control step-field" data-step="1" id="dmsInvoiceFile" name="dmsInvoiceFile">
                                <div class="existing-file" id="existing-dmsInvoiceFile"></div>
                                <div id="add-dmsInvoiceFile-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Insurance -->
                    <div class="step-pane" data-pane="2">
                        <h5 class="section-title">Insurance Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Nominee Name</label>
                                <input type="text" class="form-control" name="nomineeName" id="nomineeName" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nominee DOB</label>
                                <input type="text" class="form-control" name="nomineeDateOfBirth" id="nomineeDateOfBirth" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Relation With Nominee</label>
                                <input type="text" class="form-control" id="relationNominee" name="relationNominee" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Policy No.</label>
                                <input type="text" class="form-control step-field" data-step="2" id="policyNo" name="policyNo" placeholder="Policy No">
                                <div id="add-policyNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Company Name</label>
                                <input type="text" class="form-control step-field" data-step="2" id="companyName" name="companyName" placeholder="Company Name">
                                <div id="add-companyName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Insurance Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker step-field" data-step="2" name="insuranceDate" id="insuranceDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-insuranceDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Due Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker step-field" data-step="2" name="dueDate" id="dueDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-dueDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Insurance PDF</label>
                                <input type="file" class="form-control step-field" data-step="2" id="insurancePDF" name="insurancePDF">
                                <div class="existing-file" id="existing-insurancePDF"></div>
                                <div id="add-insurancePDF-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: RTO -->
                    <div class="step-pane" data-pane="3">
                        <h5 class="section-title">RTO Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">RTO Application Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker step-field" data-step="3" name="rtoApplicationDate" id="rtoApplicationDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-rtoApplicationDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">RTO Application No</label>
                                <input type="text" class="form-control step-field" data-step="3" name="rtoApplicationNo" id="rtoApplicationNo" placeholder="Enter RTO Application No">
                                <div id="add-rtoApplicationNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">RTO Registration Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker step-field" data-step="3" name="rtoRegistrationDate" id="rtoRegistrationDate" placeholder="Select Date">
                                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                </div>
                                <div id="add-rtoRegistrationDate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">RTO Registration No</label>
                                <input type="text" class="form-control step-field" data-step="3" name="rtoRegistrationNo" id="rtoRegistrationNo" placeholder="Enter RTO Registration No">
                                <div id="add-rtoRegistrationNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">RC Book Upload</label>
                                <input type="file" class="form-control step-field" data-step="3" id="rcBook" name="rcBook">
                                <div class="existing-file" id="existing-rcBook"></div>
                                <div id="add-rcBook-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: Extended Warranty -->
                    <div class="step-pane" data-pane="4">
                        <h5 class="section-title">Extended Warranty</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Battery Extended Warranty</label>
                                <input type="text" class="form-control step-field" data-step="4" id="extendedWarrantyBattery" name="extendedWarrantyBattery" placeholder="e.g. 3 Years / 36 Months">
                                <div id="add-extendedWarrantyBattery-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Battery Warranty Image</label>
                                <input type="file" class="form-control step-field" data-step="4" id="extendedWarrantyBatteryImage" name="extendedWarrantyBatteryImage">
                                <div class="existing-file" id="existing-extendedWarrantyBatteryImage"></div>
                                <div id="add-extendedWarrantyBatteryImage-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Extended Warranty Certificate</label>
                                <input type="file" class="form-control step-field" data-step="4" id="extendedWarrantyCertificate" name="extendedWarrantyCertificate">
                                <div class="existing-file" id="existing-extendedWarrantyCertificate"></div>
                                <div id="add-extendedWarrantyCertificate-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 5: Subsidy -->
                    <div class="step-pane" data-pane="5">
                        <h5 class="section-title">Subsidy Process</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label d-block">Subsidy Token</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input step-field step-gate" type="radio" data-step="5"
                                        name="subsidyToken" id="subsidyToken_yes" value="Yes">
                                    <label class="form-check-label" for="subsidyToken_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input step-field step-gate" type="radio" data-step="5"
                                        name="subsidyToken" id="subsidyToken_no" value="No">
                                    <label class="form-check-label" for="subsidyToken_no">No</label>
                                </div>
                                <div id="add-subsidyToken-error" class="invalid-feedback radio-error d-none"></div>
                            </div>
                            <div class="col-md-4 d-none cond-box" data-showif="subsidyToken">
                                <label class="form-label">Subsidy Acknowledge</label>
                                <input type="file" class="form-control step-field" data-step="5" data-showif="subsidyToken:Yes" id="subsidyAcknowledge" name="subsidyAcknowledge">
                                <div class="existing-file" id="existing-subsidyAcknowledge"></div>
                                <div id="add-subsidyAcknowledge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 d-none cond-box" data-showif="subsidyToken">
                                <label class="form-label">Subsidy Status</label>
                                <select class="form-select step-field" data-step="5" data-showif="subsidyToken:Yes" id="subsidyStatus" name="subsidyStatus">
                                    <option value="">Select</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                                <div id="add-subsidyStatus-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 6: HSRP -->
                    <div class="step-pane" data-pane="6">
                        <h5 class="section-title">HSRP Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label d-block">Number Plate Fitment</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input step-field step-gate" type="radio" data-step="6"
                                        name="numberPlateFitment" id="numberPlateFitment_yes" value="Yes">
                                    <label class="form-check-label" for="numberPlateFitment_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input step-field step-gate" type="radio" data-step="6"
                                        name="numberPlateFitment" id="numberPlateFitment_no" value="No">
                                    <label class="form-check-label" for="numberPlateFitment_no">No</label>
                                </div>
                                <div id="add-numberPlateFitment-error" class="invalid-feedback radio-error d-none"></div>
                            </div>
                            <div class="col-md-4 d-none cond-box" data-showif="numberPlateFitment">
                                <label class="form-label">Front Number Plate Photo</label>
                                <input type="file" class="form-control step-field" data-step="6" data-showif="numberPlateFitment:Yes" id="frontNumberPlateImage" name="frontNumberPlateImage">
                                <div class="existing-file" id="existing-frontNumberPlateImage"></div>
                                <div id="add-frontNumberPlateImage-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 d-none cond-box" data-showif="numberPlateFitment">
                                <label class="form-label">Rear Number Plate Photo</label>
                                <input type="file" class="form-control step-field" data-step="6" data-showif="numberPlateFitment:Yes" id="rearNumberPlateImage" name="rearNumberPlateImage">
                                <div class="existing-file" id="existing-rearNumberPlateImage"></div>
                                <div id="add-rearNumberPlateImage-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between p-3">
                    <div>
                        <button type="button" class="btn btn-outline-secondary" id="btnPrev">Previous</button>
                        <button type="button" class="btn btn-outline-primary" id="btnNext">Next</button>
                        <button type="button" class="btn btn-outline-warning" id="btnSkip">Skip</button>
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="addDocumentSubmit" class="btn btn-danger">Save</button>
                    </div>
                </div>
            </form>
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

    // DataTable
    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.rto-vehicle-delivery.data') }}",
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
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    return `
                        <div class="edit-delete-action d-flex align-items-center gap-1">
                            <a class="btn btn-sm ms-1 p-2" href="/main-branch/vehicle-delivery/view/${enc}"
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
                            ${isApproved ? `onclick="window.open('/main-branch/delivery-print/${enc}', '_blank')"` : 'disabled'}>
                            <i class="fas fa-print"></i>
                        </button>
                    `;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const allDone = Object.values(row.steps).every(v => v == 1);

                    return `
                        <div class="edit-delete-action d-flex align-items-center gap-1">
                            <a class="btn btn-sm ms-1 p-2 ${allDone ? 'disabled' : ''}"
                                ${allDone ? 'style="pointer-events:none; opacity:0.5; cursor:not-allowed;"' : ''}
                                data-id="${enc}"
                                data-bs-toggle="modal" data-bs-target="#addDocumentModal"
                                title="Add / Update Document">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>`;
                }
            },
            {
                data: 'steps',
                orderable: false,
                searchable: false,
                render: (steps) => {
                    const labels = {
                        invoice: 'Invoice', insurance: 'Insurance', rto: 'RTO',
                        warranty: 'Ext. Warranty', subsidy: 'Subsidy', hsrp: 'HSRP'
                    };
                    return Object.keys(labels).map(k => {
                        const done = steps[k] == 1;
                        return `<div class="mb-1" style="white-space:nowrap">
                            <span class="badge ${done ? 'bg-success' : 'bg-warning text-dark'}">
                                ${labels[k]}: ${done ? 'Complete' : 'Pending'}
                            </span></div>`;
                    }).join('');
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

    const FILE_BASE = "{{ asset('') }}";
    const $form = $('#addDcoumentForm');
    const fileFieldNames = ['dmsInvoiceFile','insurancePDF','rcBook','extendedWarrantyBatteryImage',
        'extendedWarrantyCertificate','subsidyAcknowledge','frontNumberPlateImage','rearNumberPlateImage'];
    const TOTAL_STEPS = 6;
    const STEP_KEYS = {1:'invoice', 2:'insurance', 3:'rto', 4:'warranty', 5:'subsidy', 6:'hsrp'};
    let currentStep = 1;
    let dirtySteps = new Set();   // jin steps me user ne khud data dala / select kiya
    let savedSteps = {};          // DB ka saved status (row.steps)

    /* ---------- helpers ---------- */

    // radio group ki selected value
    function getVal(name) {
        return $form.find(`input[name="${name}"]:checked`).val() || '';
    }

    // is element ki condition (Yes/No) match hoti hai?
    function condMet($el) {
        const cond = $el.data('showif');
        if (!cond) return true;
        const [dep, val] = cond.split(':');
        return getVal(dep) === val;
    }

    // step me kuch bhara / select kiya hai? (steps 5 & 6 me Yes/No radio dekhte hain)
    function stepTouched(step) {
        const $gate = $form.find(`.step-gate[data-step="${step}"]`);
        if ($gate.length) return getVal($gate.first().attr('name')) !== '';

        let touched = false;
        $form.find(`.step-field[data-step="${step}"]`).each(function () {
            const $el = $(this);
            if ($el.is('[type=file]')) {
                if (this.files.length || $el.data('existing')) touched = true;
            } else if ($.trim($el.val()) !== '') {
                touched = true;
            }
        });
        return touched;
    }

    // user ne is step me khud kaam kiya hai (aur kuch bhara / select bhi hai)
    function stepActive(step) {
        return dirtySteps.has(Number(step)) && stepTouched(step);
    }

    // step ki saari zaruri fields bhari hain?
    //  - Subsidy / HSRP: "No" select = complete, "Yes" = uska saara data bhi zaruri
    function stepFilled(step) {
        const $gate = $form.find(`.step-gate[data-step="${step}"]`);
        if ($gate.length) {
            const v = getVal($gate.first().attr('name'));
            if (v === 'No') return true;
            if (v !== 'Yes') return false;
        }

        let ok = true;
        $form.find(`.step-field[data-step="${step}"]`).each(function () {
            const $el = $(this);
            if ($el.is(':radio')) return;
            if (!condMet($el)) return;
            if ($el.is('[type=file]')) {
                if (!this.files.length && !$el.data('existing')) ok = false;
            } else if ($.trim($el.val()) === '') {
                ok = false;
            }
        });
        return ok;
    }

    // dirty step => live check, warna DB ka saved status
    function stepDone(step) {
        return dirtySteps.has(Number(step)) ? stepFilled(step) : savedSteps[STEP_KEYS[step]] == 1;
    }

    // nav pills par live Complete/Pending icon
    function refreshStepIcons() {
        for (let s = 1; s <= TOTAL_STEPS; s++) {
            $(`#docSteps .nav-link[data-step="${s}"] .step-state`)
                .attr('class', 'step-state fas ' + (stepDone(s) ? 'fa-check-circle done' : 'fa-clock pending'));
        }
    }

    function toggleConditional() {
        ['subsidyToken', 'numberPlateFitment'].forEach(name => {
            $(`.cond-box[data-showif="${name}"]`).toggleClass('d-none', getVal(name) !== 'Yes');
        });
    }

    function showStep(n) {
        currentStep = n;
        $('.step-pane').removeClass('active');
        $(`.step-pane[data-pane="${n}"]`).addClass('active');
        $('#docSteps .nav-link').removeClass('active');
        $(`#docSteps .nav-link[data-step="${n}"]`).addClass('active');
        $('#btnPrev').toggle(n > 1);
        $('#btnNext, #btnSkip').toggle(n < TOTAL_STEPS);
    }

    // current step ki fields validate
    function validateStep(step) {
        let ok = true;
        $form.find(`.step-field[data-step="${step}"]`).each(function () {
            if (!$(this).valid()) ok = false;
        });
        return ok;
    }

    /* ---------- custom rule ---------- */
    $.validator.addMethod('docFileType', function (value, element) {
        if (!element.files || !element.files.length) return true;
        const f = element.files[0];
        const okExt = /\.(jpe?g|png|gif|webp|pdf)$/i.test(f.name);
        return okExt && f.size <= 5 * 1024 * 1024;
    }, 'Only image or PDF allowed (max 5MB)');

    /* ---------- validate init ---------- */
    const validator = $form.validate({
        ignore: [],               // hidden panes bhi validate honge
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.is(':radio') ? element.attr('name') : (element.attr('id') || element.attr('name'));
            const target = $(`#add-${id}-error`);
            if (target.length) target.removeClass('d-none').html(error.text());
            else error.insertAfter(element);
        },
        highlight: el => $(el).addClass('is-invalid').removeClass('is-valid'),
        unhighlight: function (el) {
            const id = $(el).is(':radio') ? el.name : (el.id || el.name);
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        invalidHandler: function (e, v) {
            // save par error ho to pehle error wale step par jao
            if (v.errorList.length) {
                const step = $(v.errorList[0].element).data('step');
                if (step) showStep(step);
            }
        },
        submitHandler: function (form) {
            // sirf wahi steps jinme user ne data add kiya
            const active = Object.keys(STEP_KEYS).filter(s => stepActive(s)).map(s => STEP_KEYS[s]);
            if (!active.length) {
                window.toastr ? toastr.warning('Please add data in at least one step.') : alert('Please add data in at least one step.');
                return;
            }

            const fd = new FormData(form);
            fd.append('touchedSteps', JSON.stringify(active));

            $.ajax({
                url: "{{ route('main-branch.rto-document-add.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: () => $('#addDocumentSubmit').prop('disabled', true),
                success: function (res) {
                    $('#addDocumentModal').modal('hide');
                    table.ajax.reload(null, false);
                    window.toastr ? toastr.success(res.success || 'Saved') : alert(res.success || 'Saved');
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        let firstStep = null;
                        Object.keys(errs).forEach(function (k) {
                            const el = $(`[name="${k}"]`);
                            if (!el.length) return;
                            el.addClass('is-invalid');
                            $(`#add-${k}-error`).removeClass('d-none').text(errs[k][0]);
                            if (!firstStep) firstStep = el.first().data('step');
                        });
                        if (firstStep) showStep(firstStep);
                    } else {
                        const msg = xhr.responseJSON?.error || 'Error saving document';
                        window.toastr ? toastr.error(msg) : alert(msg);
                    }
                },
                complete: () => $('#addDocumentSubmit').prop('disabled', false)
            });
        }
    });

    // Rules: user ne jis step me data dala sirf wahi required (existing file ho to required nahi)
    $form.find('.step-field').each(function () {
        const $el = $(this);
        const step = $el.data('step');
        const isFile = $el.is('[type=file]');

        $el.rules('add', {
            required: function () {
                if (!condMet($el)) return false;                    // Yes/No condition
                if (!stepActive(step)) return false;                // user ne is step me data nahi dala
                if (isFile && $el.data('existing')) return false;   // file pehle se saved hai
                return true;
            },
            docFileType: isFile,
            messages: { required: 'This field is required' }
        });
    });

    /* ---------- events ---------- */
    $('#docSteps').on('click', '.nav-link', function (e) {
        e.preventDefault();
        showStep($(this).data('step'));
    });

    $('#btnPrev').on('click', () => showStep(Math.max(1, currentStep - 1)));

    $('#btnNext').on('click', function () {
        if (validateStep(currentStep)) showStep(Math.min(TOTAL_STEPS, currentStep + 1));
    });

    $('#btnSkip').on('click', function () {
        // skip: step me data nahi dala to seedha aage, warna Next jaisa validation
        if (!stepActive(currentStep) || validateStep(currentStep)) {
            showStep(Math.min(TOTAL_STEPS, currentStep + 1));
        }
    });

    $form.on('change input changeDate dp.change', '.step-field', function () {
        const step = Number($(this).data('step'));
        dirtySteps.add(step);                       // user ne is step me kaam kiya
        toggleConditional();
        refreshStepIcons();
        // us step ka error state refresh karo
        $form.find(`.step-field[data-step="${step}"]`).each(function () {
            if ($(this).hasClass('is-invalid') || $(this).hasClass('is-valid')) $(this).valid();
        });
    });

    /* ---------- modal open: reset + prefill ---------- */
    $(document).on('click', '[data-bs-target="#addDocumentModal"]', function () {
        const row = table.row($(this).closest('tr')).data();
        if (!row) return;

        $form[0].reset();
        validator.resetForm();
        $form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $form.find('.invalid-feedback').addClass('d-none').text('');
        $form.find('.existing-file').empty();
        $form.find('[type=file]').removeData('existing');

        $('#edit_encrypted_id').val(row.encrypted_id);
        $('#nomineeName').val(row.nomineeName);
        $('#nomineeDateOfBirth').val(row.nomineeDateOfBirth);
        $('#relationNominee').val(row.relationNominee);

        // text / date / select fields  (radio wale yaha nahi)
        ['dmsInvoiceNo','dmsInvoiceDate','policyNo','companyName','insuranceDate','dueDate',
        'rtoApplicationNo','rtoApplicationDate','rtoRegistrationNo','rtoRegistrationDate',
        'extendedWarrantyBattery','subsidyStatus'
        ].forEach(k => $('#' + k).val(row[k] || ''));

        // radio fields: sirf tab prefill jab us step ka status pehle se Complete ho
        // (taaki Invoice se save karne par Subsidy / HSRP apne aap complete na ho jayein)
        const radioStep = { subsidyToken: 'subsidy', numberPlateFitment: 'hsrp' };
        ['subsidyToken', 'numberPlateFitment'].forEach(name => {
            const stepDoneInDb = row.steps && row.steps[radioStep[name]] == 1;
            if (row[name] && stepDoneInDb) {
                $form.find(`input[name="${name}"][value="${row[name]}"]`).prop('checked', true);
            }
        });

        // pehle se saved files
        fileFieldNames.forEach(k => {
            if (row[k]) {
                $('#' + k).data('existing', true);
                $('#existing-' + k).html(`<a href="${FILE_BASE}${row[k]}" target="_blank">View uploaded file</a>`);
            }
        });

        // naya session: koi step dirty nahi, DB ka saved status base rahega
        dirtySteps.clear();
        savedSteps = row.steps || {};

        toggleConditional();
        refreshStepIcons();
        showStep(1);
    });

</script>
@endpush