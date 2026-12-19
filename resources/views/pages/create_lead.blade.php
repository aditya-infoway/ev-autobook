@extends('layouts.app')
@section('title', 'Create Lead')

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
.fs-search { width:100%; border:0; border-bottom:1px solid #e0e0e0; padding:6px 4px 6px 4px; margin:8px 0 4px; font-size:13px; outline:none; }
.fs-list label { display:flex; align-items:center; gap:10px; font-size:14px; padding:5px 0; margin:0; cursor:pointer; }
.fs-list label input { width:16px; height:16px; cursor:pointer; }
.fs-more { font-size:12px; color:#2874f0; font-weight:600; cursor:pointer; margin-top:4px; display:inline-block; }
.fs-close { font-size:26px; line-height:1; cursor:pointer; color:#dc3545; }
.fs-overlay { display:none; }

@media (max-width: 991.98px) {
    .filter-col {
        position: fixed;
        top: 0;
        left: 0;
        width: 290px;
        max-width: 85%;
        height: 100%;
        margin: 0 !important;
        padding: 0 !important;
        z-index: 1051;
        background: #fff;
        transform: translateX(-100%);
        transition: transform .25s ease;
    }
    .filter-col.show { transform: translateX(0); }

    .filter-col .filter-sidebar {
        position: static;
        height: 100%;
        max-height: 100vh;
        border: 0 !important;
        border-radius: 0;
    }

    .fs-overlay.show {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.45);
        z-index: 1050;
    }
}
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Lead Builder Report</div>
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
                <a href="#" class="btn btn-primary {{ $isClosed ? 'disabled' : '' }}" data-bs-toggle="modal" data-bs-target="#add-lead"><i
                        class="ti ti-circle-plus me-1"></i>Add Lead</a>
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
                    <div id="filterSidebar"></div>
                </div>
            </div>

            <div class="fs-overlay" id="fsOverlay"></div>

            <div class="col-lg-10 col-md-8">
                <!-- /product list -->
                <div class="card modern-card">

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="leadTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Lead ID</th>
                                        <th>Customer Name</th>
                                        <th>Mobile No</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>Model</th>
                                        <th>Variant</th>
                                        <th>Colour</th>
                                        <th>Source</th>
                                        <th>Branch</th>
                                        <th>Created By</th>
                                        <th>Created Type</th>
                                        <th>Quotation Status</th>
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

<div class="modal fade" id="add-lead">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Step 1 -->
            <div class="modalStep" id="step1">
                <form id="leadForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Lead Details</h5>
                        <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" class="form-control" name="customerName" id="customerName" placeholder="Customer Name">
                                <div id="add-customerName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Mobile No.</label>
                                <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Mobile No">
                                <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" id="address" placeholder="Address"></textarea>
                                <div id="add-address-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select City</label>
                                <select class="form-select select2" id="cityId" name="cityId">
                                    <option value="">Select City</option>
                                    @foreach($citys as $city)
                                        <option value="{{ $city->id }}"> {{ $city->cityName }} </option>
                                    @endforeach
                                </select>
                                <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select Model</label>
                                <select class="form-select select2" id="modelsId" name="modelsId">
                                    <option value="">Select Variant</option>
                                    @foreach($modelsList as $models)
                                    <option value="{{ $models->id }}"> {{ $models->modelName }} </option>
                                    @endforeach
                                </select>
                                <div id="add-modelsId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select Variant</label>
                                <select class="form-select select2" name="variantId" id="variantId">
                                    <option value="">Select Variant</option>
                                </select>
                                <div id="add-variantId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Select Colour</label>
                                <select class="form-select select2" name="colourId" id="colourId">
                                    <option value="">Select Colour</option>
                                </select>
                                <div id="add-colourId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Enquiry Source</label>
                                <select class="form-select select2" name="enquirysourceId" id="enquirysourceId">
                                    <option value="">Select Enquiry Source</option>
                                    @foreach($enquirysourceList as $enquirysource)
                                        <option value="{{ $enquirysource->id }}">{{ $enquirysource->source }}</option>
                                    @endforeach
                                </select>
                                <div id="add-enquirysourceId-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-danger" id="leadSaveBtn">Save</button>
                    </div>
                </form>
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
            url: "{{ route('create-lead.data') }}",
            data: function (d) {
                d.filters = collectFilters();

                const entryRange = $('#entryDateRange').val();
                if (entryRange && entryRange.includes(' - ')) {
                    const ep = entryRange.split(' - ');
                    d.entryFrom = ep[0];
                    d.entryTo   = ep[1];
                }
            }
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
            { data: 'date', name: 'date' },
            { data: 'leadNo', name: 'leadNo' },
            { data: 'customerName', name: 'customerName' },
            { data: 'mobileNo', name: 'mobileNo' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    return `
                        <div class="wrap-250"> ${row.address ?? ''}</div>
                    `;
                }
            },
            { data: 'cityName', name: 'cityName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'source', name: 'source' },
            { data: 'branchName', name: 'branchName' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
            {
                data: 'quotationNo',
                name: 'quotationNo',
                className: 'text-center',
                render: function(data, type, row) {

                    if (row.quotationNo && row.quotationNo !== '') {
                        return `<span class="badge bg-success">Generated</span>`;
                    }

                    return `<span class="badge bg-warning">Pending</span>`;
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

    // variant list get
    $('#modelsId').on('change', function() {

        const modelsId = $(this).val();

        // Reset state and city selectors
        $('#variantId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');


        if (!modelsId) {
            $('#variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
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
            $('#variantId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#variantId').html('<option value="">Select variant</option>').trigger('change.select2');
        });
    });

    // When variant changes -> load colour
    $('#variantId').on('change', function() {
        const variantId = $(this).val();
        $('#colourId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!variantId) {
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('colour.list') }}?variantId=" + variantId,
            method: 'GET',
            dataType: 'json'
        }).done(function(cities) {
            let html = '<option value="">Select Colour</option>';
            cities.forEach(function(c) {
                html += `<option value="${c.id}">${c.colourName}</option>`;
            });
            $('#colourId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load cities.");
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
        });
    });

    // Add validation
    $('#leadForm').validate({
        rules: {
            customerName: {
                required: true
            },
            address: {
                required: true
            },
            cityId: {
                required: true
            },
            modelsId: {
                required: true
            },
            variantId: {
                required: true
            },
            colourId: {
                required: true
            },
            enquirysourceId: {
                required: true
            },
            mobileNo: { 
                required: true, 
                number: true, 
                minlength: 10, 
                maxlength: 10  
            },
        },
        messages: {
            customerName: {
                required: "Please enter customer name"
            },
            address: {
                required: "Please enter Address"
            },
            cityId: {
                required: "Please selec City"
            },
            modelsId: {
                required: "Please selec Model"
            },
            variantId: {
                required: "Please selec Variant"
            },
            colourId: {
                required: "Please selec colour"
            },
            enquirysourceId: {
                required: "Please selec enquiry source"
            },
            mobileNo: { 
                required: "Please enter mobile no", 
                number: "Please enter only number", 
                minlength: "Mobile number must be exactly 10 digits", 
                maxlength: "Mobile number must be exactly 10 digits"  
            },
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
        highlight: function(el) {
            $(el).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);

            $.ajax({
                url: "{{ route('create-lead.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#leadSaveBtn').prop('disabled', true);
                },
                success: function(res) {
                    $("#add-lead").modal("hide");

                    // Reset all forms
                    form.reset();

                    // Clear validation
                    $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                    if (typeof table !== "undefined") table.ajax.reload(null, false);

                    if (res?.success) {
                        toastr.success(res.success);
                    } else {
                        toastr.success("Data saved successfully.");
                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;

                        Object.keys(errs).forEach(function(field) {
                            const el = $(`[name="${field}"]`);
                            if (el.length) {
                                el.addClass("is-invalid");

                                let errBox = $(`#${el.attr("id")}-error`);
                                if (!errBox.length) {
                                    errBox = $(`<span class="text-danger small"></span>`).insertAfter(el);
                                }
                                errBox.text(errs[field][0]).removeClass("d-none");
                            }
                        });
                    } else {
                        toastr.error("Something went wrong.");
                    }
                },

                complete: function() {
                    $("#leadSaveBtn").prop("disabled", false);
                }
            });
        } // submitHandler
    });

    // ===== Sidebar filter data (server se) =====
    const toItems = arr => arr.map(v => ({ value: v, label: v }));

    const filterSections = [
        { key: 'modelName',   title: 'Model',   items: toItems(@json($modelsList->pluck('modelName')->unique()->values())) },
        { key: 'variantName', title: 'Variant', items: toItems(@json($variantList->pluck('variantName')->values())) },
        { key: 'colourName',  title: 'Colour',  items: toItems(@json($colourList->pluck('colourName')->values())) },
        { key: 'source',      title: 'Source',  items: toItems(@json($enquirysourceList->pluck('source')->unique()->values())) },
        { key: 'cityName',    title: 'City',    items: toItems(@json($citys->pluck('cityName')->unique()->values())), collapsed: true },
        { key: 'branchName',  title: 'Branch',  items: [
            { value: 'main', label: @json($usercompany->companyName) },
            ...@json($branchList->map(fn($b) => ['value' => (string) $b->id, 'label' => $b->branchName])->values())
        ]},
        { key: 'createdType', title: 'Created Type', items: toItems(['Super Admin','Branch','Sales Manager','Sales Executive','Team Leader']), collapsed: true },
        { key: 'quotationStatus', title: 'Quotation Status', items: toItems(['Generated','Pending']) },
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
        table.draw();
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

    // desktop size par resize ho to drawer state reset
    $(window).on('resize', function () {
        if (window.innerWidth >= 992) closeFilterDrawer();
    });

    // Excel export (current filters ke saath)
    $('#exportExcelBtn').off('click').on('click', function (e) {
        e.preventDefault(); e.stopPropagation();
        const params = $.param({
            export: 1,
            filters: collectFilters(),
            'search[value]': table.search(),
            entryFrom: ($('#entryDateRange').val() || '').split(' - ')[0] || '',
            entryTo:   ($('#entryDateRange').val() || '').split(' - ')[1] || ''
        });
        window.location.href = "{{ route('create-lead.data') }}?" + params;
    });

</script>
@endpush