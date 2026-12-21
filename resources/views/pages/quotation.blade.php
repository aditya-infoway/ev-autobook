@extends('layouts.app')
@section('title', 'Quotation')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

@php
$encryptedGroupId = Crypt::encryptString(35);
@endphp
<style>
    #add-lead .modal-content {
        max-height: 95vh !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }

.otp-box {
    width: 45px;
    height: 50px;
    text-align: center;
    font-size: 20px;
    border: 2px solid #ced4da;
    border-radius: 8px;
    outline: none;
}

.otp-box:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13,110,253,.25);
}
.filter-sidebar { background:#fff; border:1px solid #e9ecef; border-radius:6px; position:sticky; top:80px; max-height:calc(100vh - 100px); overflow-y:auto; }
.filter-sidebar .fs-head { padding:14px 16px; border-bottom:1px solid #e9ecef; display:flex; justify-content:space-between; align-items:center; }
.filter-sidebar .fs-head h5 { margin:0; font-weight:600; }
.filter-sidebar .fs-clear { font-size:12px; color:#2874f0; cursor:pointer; font-weight:600; }
.fs-section { padding:12px 16px; border-bottom:1px solid #e9ecef; }
.fs-title { display:flex; justify-content:space-between; align-items:center; cursor:pointer; font-size:12px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; }
.fs-title i { transition:transform .2s; }
.fs-section.collapsed .fs-title i { transform:rotate(180deg); }
.fs-section.collapsed .fs-body { display:none; }
.fs-search { width:100%; border:0; border-bottom:1px solid #e0e0e0; padding:6px 4px; margin:8px 0 4px; font-size:13px; outline:none; }
.fs-list label { display:flex; align-items:center; gap:10px; font-size:14px; padding:5px 0; margin:0; cursor:pointer; }
.fs-list label input { width:16px; height:16px; cursor:pointer; }
.fs-more { font-size:12px; color:#2874f0; font-weight:600; cursor:pointer; margin-top:4px; display:inline-block; }
.fs-close { font-size:26px; line-height:1; cursor:pointer; color:#dc3545; }
.fs-overlay { display:none; }

@media (max-width: 991.98px) {
    .filter-col {
        position: fixed; top: 0; left: 0;
        width: 290px; max-width: 85%; height: 100%;
        margin: 0 !important; padding: 0 !important;
        z-index: 1051; background: #fff;
        transform: translateX(-100%);
        transition: transform .25s ease;
    }
    .filter-col.show { transform: translateX(0); }
    .filter-col .filter-sidebar {
        position: static; height: 100%; max-height: 100vh;
        border: 0 !important; border-radius: 0;
    }
    .fs-overlay.show {
        display: block; position: fixed; inset: 0;
        background: rgba(0,0,0,.45); z-index: 1050;
    }
}
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Quotation Report</div>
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
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="lead-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="lead-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li class="d-lg-none">
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Filter" id="mobileFilterBtn">
                        <i class="ti ti-filter"></i>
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
                <a class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" href="{{ route('create-quotation') }}"><i
                        class="ti ti-circle-plus me-1"></i>Add Quotation</a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 mb-3 filter-col" id="filterCol">
                <div class="filter-sidebar border-dark">
                    <div class="fs-head">
                        <h5>Filters</h5>
                        <div class="d-flex align-items-center gap-3">
                            <span class="fs-clear" id="fsClearAll">CLEAR ALL</span>
                            <span class="d-lg-none fs-close" id="fsCloseBtn">&times;</span>
                        </div>
                    </div>

                    <div class="fs-section">
                        <div class="fs-title"><span>Purchase Date</span></div>
                        <input type="text" class="form-control mt-2" id="purchaseDateRange"
                            placeholder="Select Date Range" autocomplete="off">
                    </div>

                    <div id="filterSidebar"></div>
                </div>
            </div>

            <div class="fs-overlay" id="fsOverlay"></div>

            <div class="col-lg-10">
                <!-- /product list -->
                <div class="card modern-card">

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table modern-table text-center align-middle" id="leadTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Quotation Details</th>
                                        <th>Customer Detail</th>
                                        <th>Vehicle Detail</th>
                                        <th>Purchase Detail</th>
                                        <th>Created Detail</th>
                                        <th>Update</th>
                                        <th>Lost</th>
                                        <th>Status</th>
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

    </div>
</div>

<!-- Cancel modal -->
<div class="modal fade" id="cancel-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content p-5 px-3 text-center">
                    <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i class="ti ti-x text-danger fs-24"></i></span>
                    <h4 class="fs-20 fw-bold mb-2 mt-1">Cancel Lead</h4>
                    <p class="mb-0 fs-16">Are you sure you want to cancel Lead?</p>

                    <!-- Hidden input to store the lead ID -->
                    <input type="hidden" id="cancel-lead-id">

                    <div class="modal-footer-btn mt-3 d-flex justify-content-center">
                        <button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none"
                            data-bs-dismiss="modal">No</button>
                        <button type="submit" id="confirm-cancel-lead" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes</button>
                        <button class="btn ms-2"
                            style="background-color: #25D366; color: white;  border-color: #25D366;width: max-content; border-radius: 30px;">
                            <i class="fab fa-whatsapp "></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addTestDriveModal" tabindex="-1" aria-labelledby="addTestDriveModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header ">
                <h5 class="modal-title" id="addTestDriveModalLabel">Add Test Drive</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addTestDriveForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="testDriveModel" class="form-label">Model</label>
                            <select class="form-select select2" id="testDriveModelsId" name="testDriveModelsId">
                                <option value="">Select Model</option>
                                @foreach($modelsList as $models)
                                    <option value="{{ $models->id }}"> {{ $models->modelName }} </option>
                                @endforeach
                            </select>
                            <div id="add-testDriveModelsId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="testDriveVariant" class="form-label">Variant</label>
                            <select class="form-select select2" id="testDriveVariantId" name="testDriveVariantId">
                                <option value="">Select Variant</option>
                            </select>
                            <div id="add-testDriveVariantId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="testDriveColour" class="form-label">Colour</label>
                            <select class="form-select select2" id="testDriveColourId" name="testDriveColourId">
                                <option value="">Select Colour</option>
                            </select>
                            <div id="add-testDriveColourId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="testDriveDate" class="form-label">Test Drive Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="testDriveDate" id="testDriveDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-testDriveDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="testDriveFromTime" class="form-label">Test Drive From Time</label>
                            <div class="input-group">
                                <input type="time" class="form-control flatpickr-time" id="testDriveFromTime" name="testDriveFromTime" placeholder="Select Time">
                                <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                            </div>
                            <div id="add-testDriveFromTime-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="testDriveToTime" class="form-label">Test Drive To Time</label>
                            <div class="input-group">
                                <input type="time" class="form-control flatpickr-time" id="testDriveToTime" name="testDriveToTime" placeholder="Select Time">
                                <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                            </div>
                            <div id="add-testDriveToTime-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="testDriveDuration" class="form-label">Duration</label>
                            <input type="text" class="form-control" id="testDriveDuration" name="testDriveDuration" placeholder="Duration">
                            <div id="add-testDriveDuration-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="vehicleSpeedometerRunning" class="form-label">Vehicle Speedometer
                                Running</label>
                            <input type="text" class="form-control" id="vehicleSpeedometerRunning" name="vehicleSpeedometerRunning" placeholder="Vehicle Speedometer Running">
                            <div id="add-vehicleSpeedometerRunning-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="licenceNo" class="form-label">Licence No</label>
                            <input type="text" class="form-control" id="licenceNo" name="licenceNo" placeholder="Licence No">
                        </div>
                        <div class="col-md-4">
                            <label for="testDriveFeedback" class="form-label">Feedback</label>
                            <select class="form-select" id="testDriveFeedback" name="testDriveFeedback">
                                <option>Setisfied</option>
                                <option>Unsetisfied</option>
                            </select>
                            <div id="add-testDriveFeedback-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="testDriveRemarks" class="form-label">Remarks</label>
                            <textarea class="form-control" id="testDriveRemarks" name="testDriveRemarks" rows="2" placeholder="Remarks"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mention the Place of Test Drive Given</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="testDrivePlace" id="dealershipRadio"
                                    value="Dealership" checked>
                                <label class="form-check-label" for="dealershipRadio">
                                    Dealership
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="testDrivePlace" id="otherPlaceRadio"
                                    value="Other Place">
                                <label class="form-check-label" for="otherPlaceRadio">
                                    Other Place
                                </label>
                            </div>
                            <div id="add-testDrivePlace-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-end p-3">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                    <button id="addTestDriveSubmit" class="btn btn-danger">Submit</button>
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

    let isClosed = @json(session('companyYearStatus') == 1);

    let advancedLeadSetting = '{{ $usercompany->advancedLeadSetting }}';
    let allowEditAfterBooking = @json($usercompany->allowQuotationEditAfterBooking === 'Yes');

    // Get today’s date
    const d = new Date();
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();

    // Format for HTML date input (DD-MM-YYYY)
    const today = `${day}-${month}-${year}`;

    // Set value to input with id="date"
    $('#testDriveDate').val(today);

    // ---------- NEW: Entry Date Range (default This Month) ----------
    let fyRange;
    try {
        fyRange = getFinancialYearRange();   // Inventory Overview me jo use hota hai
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

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#leadTable')) {
        $('#leadTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('quotation.data') }}",
            data: function (d) {
                d.filters = collectFilters();

                const entryRange = $('#entryDateRange').val();
                if (entryRange && entryRange.includes(' - ')) {
                    const ep = entryRange.split(' - ');
                    d.entryFrom = ep[0];
                    d.entryTo   = ep[1];
                }

                const pRange = $('#purchaseDateRange').val();
                if (pRange && pRange.includes(' - ')) {
                    const pp = pRange.split(' - ');
                    d.purchaseFrom = pp[0];
                    d.purchaseTo   = pp[1];
                }
            }
        },
        createdRow: function (row, data, dataIndex) {
            if (data.leadStatus && data.leadStatus.trim().toLowerCase() === "lost") {
                $(row).find('td').css('background-color', '#ffe5e5');
            }
        },
        columns: [{
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div><strong>Q. No:</strong> ${row.quotationNo}</div>
                        <div><strong>Q. Date:</strong> ${row.quotationData}</div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <strong><i class="ti ti-user"></i> ${row.customerName}</strong>
                        <div class="small"><i class="ti ti-phone"></i> ${row.mobileNo}</div>
                        <div class="small" style="max-width: 300px; white-space: normal; word-break: break-word;">
                            <i class="ti ti-map-pin"></i> ${row.cityName}
                        </div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div><strong>Model:</strong> ${row.modelName}</div>
                        <div><strong>Variant:</strong> ${row.variantName}</div>
                        <div><strong>Colour:</strong> ${row.colourName}</div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div><strong>Executive:</strong> ${row.salesexecutiveName}</div>
                        <div><strong>Purchase Date:</strong> ${row.expectedPurchaseDate}</div>
                        <div><strong>Delivery Time:</strong> ${row.expectedDeliveryTime}</div>
                        <div><strong>Payment Type:</strong> <span class="badge bg-info">${row.paymentType}</span></div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div><strong>Branch:</strong> ${row.branchName}</div>
                        <div><strong>Created By:</strong> ${row.createdByName}</div>
                        <div><strong>Created Type:</strong> ${row.quotationCreatedType}</div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: '',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const status = row.leadStatus;
                    const allowTestDrive = !isClosed;

                    // Allowed statuses
                    const editQuotationAllowed = allowEditAfterBooking
                        ? ['Hot', 'Warm', 'Cold', 'Booked']
                        : ['Hot', 'Warm', 'Cold'];

                    const canEditQuotation = editQuotationAllowed.includes(status)
                        && !(allowEditAfterBooking && Number(row.isDelivered) === 1);

                    // Brochure tabhi dikhega jab upload hua ho
                    const hasBrochure = row.brochure && String(row.brochure).trim() !== '';
                    const brochureUrl = hasBrochure ? getBrochureUrl(row.brochure) : '';

                    // Image ho ya PDF, dono new tab me khulenge (browser khud image/PDF render karta hai)
                    const brochureBtns = hasBrochure ? `
                        <a class="btn btn-outline-theme btn-sm mb-1" style="border-radius: 20px;"
                            target="_blank" rel="noopener" href="${brochureUrl}">
                            Brochure
                        </a>
                        <a class="btn btn-sm mb-1"
                            style="background-color: #25D366; color: white; border-color: #25D366; width: max-content;"
                            target="_blank" href="send-brochure/${enc}"
                            title="Send Brochure on WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>` : '';

                    return `
                    <div class="btn-flex">
                        <a class="btn btn-outline-theme btn-sm mb-1" style="border-radius: 20px;"
                            href="followup/${enc}">
                            Follow-up
                        </a>
                        <div class="text-start">
                            <a class="btn btn-outline-theme btn-sm mb-1" style="border-radius: 20px;" target="__blank" href="download-quotation/${enc}/lead">
                                Send Quotation
                            </a>
                            <a class="btn btn-sm mb-1"
                                style="background-color: #25D366; color: white; border-color: #25D366;width: max-content;"
                                target="_blank" href="download-quotation/${enc}/lead?send=whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a class="btn btn-primary btn-sm mb-1 ${canEditQuotation ? '' : 'disabled'} ${allowTestDrive ? '' : 'disabled'}" 
                                href="${canEditQuotation ? `create-lead/edit/${enc}` : 'javascript:void(0)'}"
                                style="width:max-content; ${canEditQuotation ? '' : 'pointer-events:none;opacity:0.6;'}"
                                onmouseover="this.querySelector('i').style.color='white'">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                        ${hasBrochure ? `<div class="text-start">${brochureBtns}</div>` : ''}
                        <div class="text-start">
                            <button class="btn btn-outline-theme btn-sm ${allowTestDrive ? '' : 'disabled'}" style="border-radius: 20px;" type="button" data-id="${enc}"
                                data-bs-toggle="modal" data-bs-target="#addTestDriveModal">Test Drive</button>
                        </div>
                    </div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: '',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const allowBtn = !isClosed;

                   // ✅ Allowed statuses
                    const allowedStatuses = ['Hot', 'Warm', 'Cold', 'Booked'];

                    // ✅ Check if allowed
                    const isAllowed = allowedStatuses.includes(row.leadStatus);

                    const disableCancel = !isAllowed ? "disabled" : "";

                    return `
                        <div class="btn-flex">
                            <button class="cancel-lead-btn btn ${isAllowed ? "btn-primary" : "btn-outline-theme"} btn-sm mb-1 ${allowBtn ? '' : 'disabled'}" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#cancel-modal" style="border-radius: 20px;" ${disableCancel}>Cancel</button>
                        </div>`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    let pay = getPaymentStatus(
                        row.invoiceAmount,
                        row.paymentAmount,
                        row.totalAmount
                    );

                    let enquiryStatusHtml = '';

                    if (advancedLeadSetting === 'Yes') {
                        enquiryStatusHtml = `
                            <div class="status-row d-flex align-items-center mt-1">
                                <span class="status-label">Enquiry status:</span>
                                <span class="badge bg-info">${row.enquiryStatus ?? '-'}</span>
                            </div>
                        `;
                    }

                    return `
                        <div class="status-row d-flex align-items-center">
                            <span class="status-label">Payment:</span>
                            <span class="badge ${pay.class}">${pay.text}</span>
                        </div>

                        <div class="status-row d-flex align-items-center mt-1">
                            <span class="status-label">Follow-up:</span>
                            <span class="badge bg-info">${row.callResponse}</span>
                        </div>

                        <div class="status-row d-flex align-items-center mt-1">
                            <span class="status-label">Lead status:</span>
                            <span class="badge ${getStatusBadgeClass(row.leadStatus)}">
                                ${row.leadStatus}
                            </span>
                        </div>

                        ${enquiryStatusHtml}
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

    // Brochure file ka URL banao
    function getBrochureUrl(brochure) {
        if (!brochure) return '';
        // Agar full URL ho to wahi use karo
        if (/^https?:\/\//i.test(brochure)) return brochure;
        // DB me sirf file ka naam hai, folder: public/upload/brochures/
        return "{{ url('upload/brochures') }}/" + encodeURIComponent(brochure);
    }

    function getStatusBadgeClass(status) {

        switch (status) {
            case 'Hot':
                return 'bg-danger';            // Red
            case 'Warm':
                return 'bg-warning text-dark'; // Orange
            case 'Cold':
                return 'bg-info';              // Blue
            case 'Booked':
                return 'bg-primary';           // Dark Blue
            case 'Vehicle Alloted':
                return 'bg-secondary';         // Gray
            case 'Accessories Alloted':
                return 'bg-dark';              // Black
            case 'Invoice':
                return 'bg-success';           // Green
            case 'Chassis Alloted':
                return 'bg-info';
            case 'Lost':
                return 'bg-primary';           // Green
            default:
                return 'bg-light text-dark';
        }
    }

    function getPaymentStatus(invoiceAmount, paymentAmount, totalAmount) {

        invoiceAmount  = parseFloat(invoiceAmount)  || 0;
        paymentAmount  = parseFloat(paymentAmount)  || 0;
        totalAmount    = parseFloat(totalAmount)    || 0;

        // 1️⃣ No invoice generated
        if (invoiceAmount === 0) {

            if (totalAmount === 0) {
                return { text: 'Pending', class: 'bg-warning' };
            }

            invoiceAmount = totalAmount;
            // return { text: 'Advance Received', class: 'bg-info' };
        }

        // 2️⃣ Invoice exists
        if (paymentAmount === 0) {
            return { text: 'Pending', class: 'bg-warning' };
        }

        if (paymentAmount === invoiceAmount) {
            return { text: 'Completed', class: 'bg-success' };
        }

        if (paymentAmount < invoiceAmount) {
            return { text: 'Short', class: 'bg-danger' };
        }

        if (paymentAmount > invoiceAmount) {
            return { text: 'Extra', class: 'bg-primary' };
        }

        return { text: 'Pending', class: 'bg-warning' };
    }


    $('#customSearch').on('keyup change', function () {
        table.draw();
    });

    // test drive lead id set
    $(document).on('click', '[data-bs-target="#addTestDriveModal"]', function () {
        let enc = $(this).data('id');   // get encrypted id
        $('#edit_encrypted_id').val(enc);  // set inside hidden field
    });

    // test drive variant list get
    $('#testDriveModelsId').on('change', function() {

        const modelsId = $(this).val();

        // Reset state and city selectors
        $('#testDriveVariantId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#testDriveColourId').html('<option value="">Select Colour</option>').trigger('change.select2');

        if (!modelsId) {
            $('#testDriveVariantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function(variant) {
            let html = '<option value="">Select variant</option>';
            variant.forEach(function(v) {
                html += `<option value="${v.id}">${v.variantName}</option>`;
            });
            $('#testDriveVariantId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#testDriveVariantId').html('<option value="">Select variant</option>').trigger('change.select2');
        });
    });

    // When test drive variant changes -> load test drive colour
    $('#testDriveVariantId').on('change', function() {
        const variantId = $(this).val();
        $('#testDriveColourId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!variantId) {
            $('#testDriveColourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('colour.list') }}?variantId=" + variantId,
            method: 'GET',
            dataType: 'json'
        }).done(function(colours) {
            let html = '<option value="">Select Colour</option>';
            colours.forEach(function(c) {
                html += `<option value="${c.id}">${c.colourName}</option>`;
            });
            $('#testDriveColourId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load colour.");
            $('#testDriveColourId').html('<option value="">Select Colour</option>').trigger('change.select2');
        });
    });

    // Add Variant validation
    $('#addTestDriveForm').validate({
        rules: {
            testDriveModelsId: { required: true },
            testDriveVariantId: { required: true },
            testDriveColourId: { required: true },
            testDriveDate: { required: true },
            testDriveFromTime: { required: true },
            testDriveToTime: { required: true },
            testDriveDuration: { required: true },
            vehicleSpeedometerRunning: { required: true },
            licenceNo: { required: true },
            testDriveFeedback: { required: true },
        },
        messages: {
            testDriveModelsId: { required: "Please select a model" },
            testDriveVariantId: { required: "Please select a variant" },
            testDriveColourId: { required: "Please select a colour" },
            testDriveDate: { required: "Please select a date" },
            testDriveFromTime: { required: "Please select a from time" },
            testDriveToTime: { required: "Please select a to time" },
            testDriveDuration: { required: "Please enter duration" },
            vehicleSpeedometerRunning: { required: "Please enter vehicle speedometer running" },
            licenceNo: { required: "Please enter licence no" },
            testDriveFeedback: { required: "Please enter feedback" },
            testDrivePlace: { required: "Please select test drive place" },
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

            const fd = new FormData(form);
            fd.set('status', $('#status-add').is(':checked') ? 1 : 0);

            $.ajax({
                url: "{{ route('test-drive.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addTestDriveSubmit').prop('disabled', true); },
                success: function(res){
                    $('#addTestDriveModal').modal('hide');
                    form.reset();
                    $('#addTestDriveForm').validate().resetForm();
                    $('#addTestDriveForm .is-valid, #addTestDriveForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Test Drive added') || alert('Test Drive added'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error adding Test Drive') || alert('Error adding Test Drive');
                    }
                },
                complete: function(){ $('#addTestDriveSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add test end

    // When Cancel Lead button is clicked → store encrypted_id and open modal
    $(document).on('click', '.cancel-lead-btn', function () {
        var encryptedId = $(this).data('id');
        $('#cancel-lead-id').val(encryptedId);
    });

    // When "Yes, Cancel It" is clicked → AJAX to update status to Lost
    $('#confirm-cancel-lead').on('click', function () {
        var btn = $(this);
        var encryptedId = $('#cancel-lead-id').val();

        $.ajax({
            url: '/cancel-lead/' + encryptedId,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),  // Laravel CSRF
                status: 'Lost'
            },
            success: function (res) {
                if (res.success) {
                    $('#cancel-modal').modal('hide');
                    toastr.success('Lead cancelled');
                    
                    // Reload DataTable without losing current page
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                } else {
                    toastr.error(res.message || 'Something went wrong');
                }
            },
            error: function () {
                toastr.error('Server error. Please try again.');
            },
        });
    });

    // ===== Sidebar filter data (server se) =====
    const toItems = arr => arr.map(v => ({ value: v, label: v }));

    const filterSections = [
        { key: 'modelName',      title: 'Model',     items: toItems(@json($modelsList->pluck('modelName')->unique()->values())) },
        { key: 'variantName',    title: 'Variant',   items: toItems(@json($variantList->pluck('variantName')->values())) },
        { key: 'colourName',     title: 'Colour',    items: toItems(@json($colourList->pluck('colourName')->values())) },
        { key: 'executiveName',  title: 'Executive', items: toItems(@json($employeeList->pluck('name')->unique()->values())) },
        { key: 'leadStatus',     title: 'Lead Status', items: toItems(['Hot','Warm','Cold','Booked','Vehicle Alloted','Accessories Alloted','Chassis Alloted','Invoice','Lost']) },
        { key: 'followUpStatus', title: 'Follow-up Status', items: toItems(['New','Connected','Not Connected','Busy','Switch Off','Rejected','Waiting','Out Of Network','Call Back','Other']), collapsed: true },
        { key: 'paymentType',    title: 'Payment Type', items: toItems(['CASH','BANK','FINANCE']) },
        { key: 'cityName',       title: 'City',      items: toItems(@json($citys->pluck('cityName')->unique()->values())), collapsed: true },
        { key: 'branchName',     title: 'Branch',    items: [
            { value: 'main', label: @json($usercompany->companyName) },
            ...@json($branchList->map(fn($b) => ['value' => (string) $b->id, 'label' => $b->branchName])->values())
        ]},
        { key: 'createdType',    title: 'Created Type', items: toItems(['Super Admin','Branch','Sales Manager','Sales Executive','Team Leader']), collapsed: true },
    ];

    const VISIBLE_COUNT = 5;

    function escHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function renderFilterSidebar() {
        const $root = $('#filterSidebar').empty();

        filterSections.forEach(sec => {
            const hasSearch = sec.items.length > VISIBLE_COUNT;

            const itemsHtml = sec.items.map((it, idx) => `
                <label class="fs-item ${idx >= VISIBLE_COUNT ? 'fs-extra d-none' : ''}" data-text="${escHtml(it.label.toLowerCase())}">
                    <input type="checkbox" value="${escHtml(it.value)}">
                    <span>${escHtml(it.label)}</span>
                </label>`).join('');

            const moreCount = sec.items.length - VISIBLE_COUNT;

            $root.append(`
                <div class="fs-section ${sec.collapsed ? 'collapsed' : ''}" data-key="${sec.key}">
                    <div class="fs-title"><span>${sec.title}</span><i class="ti ti-chevron-up"></i></div>
                    <div class="fs-body">
                        ${hasSearch ? `<input type="text" class="fs-search" placeholder="Search ${sec.title}">` : ''}
                        <div class="fs-list">${itemsHtml}</div>
                        ${moreCount > 0 ? `<span class="fs-more" data-more="${moreCount}">${moreCount} MORE</span>` : ''}
                    </div>
                </div>`);
        });
    }

    function collectFilters() {
        const out = {};
        $('#filterSidebar .fs-section').each(function () {
            const key = $(this).data('key');
            const vals = $(this).find('input[type=checkbox]:checked').map(function () { return this.value; }).get();
            if (vals.length) out[key] = vals;
        });
        return out;
    }

    renderFilterSidebar();

    // Purchase date range
    $('#purchaseDateRange').daterangepicker({
        autoUpdateInput: false,
        locale: { format: 'DD-MM-YYYY', cancelLabel: 'Clear' }
    });
    $('#purchaseDateRange').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
        table.draw();
    });
    $('#purchaseDateRange').on('cancel.daterangepicker', function () {
        $(this).val('');
        table.draw();
    });

    // collapse / expand
    $(document).on('click', '.fs-title', function () {
        $(this).closest('.fs-section').toggleClass('collapsed');
    });

    // checkbox change -> reload table
    $(document).on('change', '#filterSidebar input[type=checkbox]', function () {
        table.draw();
    });

    // section ke andar search
    $(document).on('input', '.fs-search', function () {
        const q = $(this).val().toLowerCase().trim();
        const $sec = $(this).closest('.fs-section');
        const $items = $sec.find('.fs-item');

        if (q === '') {
            $items.each(function (i) { $(this).toggleClass('d-none', i >= VISIBLE_COUNT && !$sec.data('expanded')); });
            $sec.find('.fs-more').toggle(!$sec.data('expanded'));
            return;
        }
        $items.each(function () {
            $(this).toggleClass('d-none', !$(this).data('text').includes(q));
        });
        $sec.find('.fs-more').hide();
    });

    // X MORE / SHOW LESS
    $(document).on('click', '.fs-more', function () {
        const $sec = $(this).closest('.fs-section');
        const expanded = !$sec.data('expanded');
        $sec.data('expanded', expanded);
        $sec.find('.fs-extra').toggleClass('d-none', !expanded);
        $(this).text(expanded ? 'SHOW LESS' : $(this).data('more') + ' MORE');
    });

    // clear all
    $('#fsClearAll').on('click', function () {
        $('#filterSidebar input[type=checkbox]').prop('checked', false);
        $('#filterSidebar .fs-search').val('').trigger('input');
        $('#purchaseDateRange').val('');
        table.draw();
    });

    // Excel export (current filters ke saath)
    $('#exportExcelBtn').off('click').on('click', function (e) {
        e.preventDefault(); e.stopPropagation();
        const er = ($('#entryDateRange').val() || '').split(' - ');
        const pr = ($('#purchaseDateRange').val() || '').split(' - ');
        const params = $.param({
            export: 1,
            filters: collectFilters(),
            'search[value]': table.search(),
            entryFrom: er[0] || '',
            entryTo:   er[1] || '',
            purchaseFrom: pr[0] || '',
            purchaseTo:   pr[1] || ''
        });
        window.location.href = "{{ route('quotation.data') }}?" + params;
    });

    // ===== Mobile filter drawer =====
    function openFilterDrawer() {
        $('#filterCol, #fsOverlay').addClass('show');
        $('body').css('overflow', 'hidden');
    }
    function closeFilterDrawer() {
        $('#filterCol, #fsOverlay').removeClass('show');
        $('body').css('overflow', '');
    }

    $('#mobileFilterBtn').on('click', function (e) {
        e.preventDefault();
        openFilterDrawer();
    });
    $('#fsCloseBtn, #fsOverlay').on('click', closeFilterDrawer);

    $(window).on('resize', function () {
        if (window.innerWidth >= 992) closeFilterDrawer();
    });

</script>
@endpush