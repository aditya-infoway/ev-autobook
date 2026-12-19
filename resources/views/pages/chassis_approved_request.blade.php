@extends('layouts.app')
@section('title', 'Chassis Approved Request')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

<style>
    /* Status Change Button */
    .btn-status-change {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        background: linear-gradient(135deg, #3caf68, #0c581d);
        color: #fff;
        font-size: 13px;
        transition: transform .15s, box-shadow .15s;
        box-shadow: 0 2px 6px rgba(99,102,241,.35);
    }
    .btn-status-change:hover {
        transform: scale(1.12);
        box-shadow: 0 4px 12px rgba(99,102,241,.45);
    }
    .btn-status-change:disabled {
        background: #cbd5e1;
        box-shadow: none;
        cursor: not-allowed;
        opacity: .7;
        transform: none;
    }
    .btn-status-change:disabled:hover { transform: none; box-shadow: none; }

    /* Status Modal */
    #statusModal .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 40px rgba(0,0,0,.15);
        overflow: hidden;
    }
    #statusModal .modal-header {
        background: linear-gradient(135deg, #1a56db, #1245b5);
        color: #fff;
        padding: 16px 22px;
        border-bottom: none;
    }
    #statusModal .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: .8;
    }
    #statusModal .modal-body { padding: 24px 22px; }
    #statusModal .modal-footer {
        padding: 14px 22px;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
    }

    .status-customer-info {
        background: #f8fafc;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 20px;
        font-size: 13px;
        border: 1px solid #e2e8f0;
    }
    .status-customer-info .sci-row { display: flex; gap: 8px; margin-bottom: 4px; }
    .status-customer-info .sci-row:last-child { margin-bottom: 0; }
    .status-customer-info .sci-label { color: #64748b; font-weight: 500; min-width: 110px; }
    .status-customer-info .sci-value { color: #0f172a; font-weight: 600; }

    #statusSelect {
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 600;
        border: 1.5px solid #e2e8f0;
        transition: border-color .2s;
        background-color: #fff;
        cursor: pointer;
    }
    #statusSelect:focus {
        border-color: #1a56db;
        box-shadow: 0 0 0 3px rgba(26,86,219,.12);
        outline: none;
    }
    #statusSelect option[value="0"] { color: #92400e; }
    #statusSelect option[value="1"] { color: #065f46; }
    #statusSelect option[value="2"] { color: #991b1b; }

    #saveStatusBtn {
        background: linear-gradient(135deg, #1a56db, #1245b5);
        border: none;
        border-radius: 10px;
        padding: 9px 26px;
        font-weight: 600;
        font-size: 14px;
        color: #fff;
        transition: opacity .2s, transform .15s;
    }
    #saveStatusBtn:hover { opacity: .9; transform: translateY(-1px); }
    #saveStatusBtn:disabled { opacity: .6; cursor: not-allowed; transform: none; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Chassis Approved Request</div>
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
                        <option value="leadStatus">Lead Status</option>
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
        </div>

        <div class="card modern-card">
            <div class="card-body p-0">
                <div class="modal-body">
                    <ul class="nav nav-tabs justify-content-center mt-2" id="myTab" role="tablist">
                        <li class="nav-item mb-2" role="presentation">
                            <button class="nav-link active" id="pending-tab" data-bs-toggle="tab"
                                data-bs-target="#pending-content" type="button" role="tab"
                                aria-controls="pending-content" aria-selected="true">Pending</button>
                        </li>
                        <li class="nav-item mb-2" role="presentation">
                            <button class="nav-link" id="approved-tab" data-bs-toggle="tab"
                                data-bs-target="#approved-content" type="button" role="tab"
                                aria-controls="approved-content" aria-selected="false">Approved</button>
                        </li>
                    </ul>
                </div>
                <div class="table-responsive">
                    <table class="table modern-table text-center align-middle" id="leadTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Chassis Detail</th>
                                <th>Quotation Details</th>
                                <th>Booking Details</th>
                                <th>Customer Detail</th>
                                <th>Vehicle Detail</th>
                                <th>Purchase Detail</th>
                                <th>Created Detail</th>
                                <th id="approvedDetailTh">Approved Detail</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════ STATUS CHANGE MODAL ══════════════ -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">

            <div class="modal-header">
                <h6 class="modal-title fw-bold mb-0" id="statusModalLabel">
                    <i class="fa-regular fa-circle-check me-2"></i>Change Request Status
                </h6>
                <button type="button" class="close bg-danger text-white fs-16"
                        data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="status-customer-info">
                    <div class="sci-row">
                        <span class="sci-label">Customer</span>
                        <span class="sci-value" id="modal_customer">-</span>
                    </div>
                    <div class="sci-row">
                        <span class="sci-label">Booking No</span>
                        <span class="sci-value" id="modal_booking">-</span>
                    </div>
                    <div class="sci-row">
                        <span class="sci-label">Chassis No</span>
                        <span class="sci-value" id="modal_chassis">-</span>
                    </div>
                </div>

                <input type="hidden" id="modal_booking_id">

                <label class="form-label fw-semibold mb-2" style="font-size:13px;color:#374151;">
                    Select New Status
                </label>
                <select class="form-select" id="statusSelect">
                    <option value="0">Pending</option>
                    <option value="1">Approved</option>
                    <option value="2">Reject</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light rounded-3 px-4 me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn" id="saveStatusBtn">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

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

    /* ── Helpers ── */
    function statusBadge(d) {
        const map = {
            '0': ['bg-warning', 'Pending'],
            '1': ['bg-success', 'Approved'],
            '2': ['bg-danger',  'Reject'],
        };
        const [cls, label] = map[String(d)] ?? ['bg-secondary', 'Unknown'];
        return `<span class="badge ${cls}">${label}</span>`;
    }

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
            case 'Lost':                return 'bg-primary';
            default:                    return 'bg-light text-dark';
        }
    }

    /* ── DataTable ── */
    if ($.fn.DataTable.isDataTable('#leadTable')) {
        $('#leadTable').DataTable().destroy();
    }

    let currentTab = "Pending"; // default tab
    const APPROVED_COL_INDEX = 8;

    $('#myTab button').on('shown.bs.tab', function (e) {
        currentTab = ($(e.target).attr('id') === 'approved-tab') ? "Approved" : "Pending";
        table.column(APPROVED_COL_INDEX).visible(currentTab === 'Approved', false);
        table.ajax.reload(null, false);
    });

    const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('chassis-approved-request.data') }}",
            data: function (d) {
                d.filterType = currentTab;

                const fieldKey = $('#searchField').val();
                d.searchField = fieldKey;

                const dateFields = ['quotationDate', 'bookingDate', 'purchaseDate'];
                if (dateFields.includes(fieldKey)) {
                    const val = $('#searchValue').val();
                    if (val && val.includes(' - ')) {
                        const parts = val.split(' - ');
                        d.dateFrom = parts[0];
                        d.dateTo   = parts[1];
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
        columns: [
            {
                data: null, orderable: false, searchable: false,
                render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div>
                        <span class="badge ${row.requestStatus == '1' ? 'bg-success' : 'bg-warning'}">
                            ${row.chassisNo ?? '-'}
                        </span>
                    </div>
                    <div class="mt-1"><strong>Battery No:</strong> ${row.batteryNo ?? '-'}</div>
                    <div><strong>Motor No:</strong> ${row.motorNo ?? '-'}</div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div><strong>Q. No:</strong> ${row.quotationNo ?? '-'}</div>
                    <div><strong>Q. Date:</strong> ${row.quotationData || '-'}</div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div><strong>Booking No:</strong> ${row.bookingNo ?? '-'}</div>
                    <div><strong>Booking Date:</strong> ${row.bookingDate ?? '-'}</div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <strong><i class="ti ti-user"></i> ${row.accountName ?? '-'}</strong>
                    <div class="small"><i class="ti ti-phone"></i> ${row.mobileNo}</div>
                    <div class="small" style="max-width: 300px; white-space: normal; word-break: break-word;">
                        <i class="ti ti-map-pin"></i> ${row.cityName}
                    </div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div><strong>Model:</strong> ${row.modelName ?? '-'}</div>
                    <div><strong>Variant:</strong> ${row.variantName ?? '-'}</div>
                    <div><strong>Colour:</strong> ${row.colourName ?? '-'}</div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div><strong>Executive:</strong> ${row.salesexecutiveName || '-'}</div>
                    <div><strong>Purchase Date:</strong> ${row.expectedPurchaseDate || '-'}</div>
                    <div><strong>Delivery Time:</strong> ${row.expectedDeliveryTime || '-'}</div>
                    <div><strong>Payment Type:</strong> <span class="badge bg-info">${row.paymentType || '-'}</span></div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div><strong>Branch:</strong> ${row.branchName ?? '-'}</div>
                    <div><strong>Created By:</strong> ${row.createdByName ?? '-'}</div>
                    <div><strong>Created Type:</strong> ${row.createdType ?? '-'}</div>
                    <div><strong>Created Date & Time:</strong> ${row.created ?? '-'}</div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div><strong>Approved By:</strong> ${row.chassisApprovedCreatedByName || '-'}</div>
                    <div><strong>Approved Type:</strong> ${row.chassisApprovedCreatedType || '-'}</div>
                    <div><strong>Approved Date & Time:</strong> ${row.chassisApprovedTime || '-'}</div>`
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `
                    <div class="status-row d-flex align-items-center">
                        <span class="status-label">Request:</span>
                        ${statusBadge(row.requestStatus)}
                    </div>
                    <div class="status-row d-flex align-items-center mt-1">
                        <span class="status-label">Lead status:</span>
                        <span class="badge ${getStatusBadgeClass(row.leadStatus)}">${row.leadStatus || '-'}</span>
                    </div>`
            },
            {
                data: null, orderable: false, searchable: false,
                className: 'text-start action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    // Approved tab me sirf isBooking == 0 ho tabhi status change allowed
                    const isLocked = (currentTab === 'Approved' && Number(row.isBooking) !== 0);
                    const statusTitle = isLocked
                        ? 'Vehicle delivery done - status cannot be changed'
                        : 'Change Status';

                    return `<div class="edit-delete-action d-flex align-items-center gap-1">
                        <a class="btn btn-sm ms-1 p-2" href="/chassis-approved-request/details/${enc}"
                           title="View Details" data-bs-toggle="tooltip">
                            <i class="fas fa-eye"></i>
                        </a>

                        <span class="ms-1 d-inline-block" title="${statusTitle}" data-bs-toggle="tooltip">
                            <button class="btn-status-change btn-open-status"
                                ${isLocked ? 'disabled' : ''}
                                data-booking-id="${row.bookingId}"
                                data-customer="${row.accountName ?? ''}"
                                data-booking-no="${row.bookingNo ?? ''}"
                                data-chassis="${row.chassisNo ?? ''}"
                                data-status="${row.requestStatus ?? 0}">
                                <i class="fa-regular fa-circle-check"></i>
                            </button>
                        </span>

                        <a class="btn btn-sm ms-1 p-2" target="_blank" href="download-quotation/${enc}/lead"
                           title="Quotation" data-bs-toggle="tooltip">
                            <i class="fas fa-print"></i>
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
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
            $('[data-bs-toggle="tooltip"]').tooltip({ trigger: 'hover' });
        }
    });

    // Page load par Pending tab default hai, isliye Approved Detail column hide
    table.column(APPROVED_COL_INDEX).visible(false, false);

    /* ── Open Status Modal ── */
    $(document).on('click', '.btn-open-status', function () {
        const btn = $(this);
        $('#modal_booking_id').val(btn.data('booking-id'));
        $('#modal_customer').text(btn.data('customer')  || '-');
        $('#modal_booking').text(btn.data('booking-no') || '-');
        $('#modal_chassis').text(btn.data('chassis')    || '-');
        $('#statusSelect').val(String(btn.data('status') ?? '0'));

        btn.tooltip('hide');

        const modal = new bootstrap.Modal(document.getElementById('statusModal'));
        modal.show();
    });

    /* ── Save Status ── */
    $('#saveStatusBtn').on('click', function () {
        const bookingId     = $('#modal_booking_id').val();
        const requestStatus = $('#statusSelect').val();

        if (!bookingId) {
            Swal.fire('Error', 'Booking ID not found.', 'error');
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving...');

        $.ajax({
            url: "{{ route('chassis-approved-request.update-status') }}",
            method: 'POST',
            data: { bookingId: bookingId, requestStatus: requestStatus },
            success: function (res) {
                bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
                table.ajax.reload(null, false);

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: res.message ?? 'Status updated successfully.',
                    timer: 1800,
                    showConfirmButton: false,
                });
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message ?? 'Something went wrong.';
                Swal.fire('Error', msg, 'error');
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="fa-solid fa-floppy-disk me-1"></i> Save');
            }
        });
    });

    /* ══════════ FILTER (same as Quotation page) ══════════ */

    // ===== Master data from server (for dropdown fields) =====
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
        quotationNo:    { label: 'Quotation No',   type: 'text' },
        quotationDate:  { label: 'Quotation Date', type: 'daterange' },
        bookingNo:      { label: 'Booking No',     type: 'text' },
        bookingDate:    { label: 'Booking Date',   type: 'daterange' },
        customerName:   { label: 'Customer Name',  type: 'text' },
        mobileNo:       { label: 'Mobile No',      type: 'text' },
        cityName:       { label: 'City',           type: 'text' },
        modelName:      { label: 'Model',          type: 'select', options: modelOptionsHtml },
        variantName:    { label: 'Variant',        type: 'select', options: variantOptionsHtml },
        colourName:     { label: 'Colour',         type: 'select', options: colourOptionsHtml },
        chassisNo:      { label: 'Chassis No',     type: 'text' },
        batteryNo:      { label: 'Battery No',     type: 'text' },
        motorNo:        { label: 'Motor No',       type: 'text' },
        executiveName:  { label: 'Executive',      type: 'select', options: executiveOptionsHtml },
        purchaseDate:   { label: 'Purchase Date',  type: 'daterange' },
        deliveryTime:   { label: 'Delivery Time',  type: 'text' },
        paymentType:    { label: 'Payment Type',   type: 'select', options: `
            <option value="CASH">CASH</option>
            <option value="BANK">BANK</option>
            <option value="FINANCE">FINANCE</option>` },
        branchName:     { label: 'Branch',         type: 'select', options: branchOptionsHtml },
        createdByName:  { label: 'Created By',     type: 'text' },
        createdType:    { label: 'Created Type',   type: 'select', options: `
            <option value="Super Admin">Super Admin</option>
            <option value="Branch">Branch</option>
            <option value="Sales Manager">Sales Manager</option>
            <option value="Sales Executive">Sales Executive</option>
            <option value="Team Leader">Team Leader</option>` },
        leadStatus:     { label: 'Lead Status',    type: 'select', options: `
            <option value="Hot">Hot</option>
            <option value="Warm">Warm</option>
            <option value="Cold">Cold</option>
            <option value="Booked">Booked</option>
            <option value="Vehicle Alloted">Vehicle Alloted</option>
            <option value="Accessories Alloted">Accessories Alloted</option>
            <option value="Chassis Alloted">Chassis Alloted</option>
            <option value="Invoice">Invoice</option>
            <option value="Lost">Lost</option>` },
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

    // page load par default input
    renderSearchInput('quotationNo');
</script>
@endpush