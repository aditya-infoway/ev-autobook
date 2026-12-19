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
                    <select class="form-select" id="searchField" style="min-width:170px;">
                        <option value="leadNo">Lead ID</option>
                        <option value="leadDate">Date</option>
                        <option value="customerName">Customer Name</option>
                        <option value="mobileNo">Mobile No</option>
                        <option value="address">Address</option>
                        <option value="cityName">City</option>
                        <option value="modelName">Model</option>
                        <option value="variantName">Variant</option>
                        <option value="colourName">Colour</option>
                        <option value="source">Source</option>
                        <option value="branchName">Branch</option>
                        <option value="createdByName">Created By</option>
                        <option value="createdType">Created Type</option>
                        <option value="quotationStatus">Quotation Status</option>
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
                const fieldKey = $('#searchField').val();
                d.searchField = fieldKey;

                if (fieldKey === 'leadDate') {
                    const val = $('#searchValue').val();
                    if (val && val.includes(' - ')) {
                        const parts = val.split(' - ');
                        d.dateFrom = parts[0];
                        d.dateTo = parts[1];
                    }
                } else {
                    d.searchValue = $('#searchValue').val();
                }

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

    let sourceOptionsHtml = '';
    @foreach($enquirysourceList as $es)
        sourceOptionsHtml += `<option value="{{ e($es->source) }}">{{ e($es->source) }}</option>`;
    @endforeach

    let branchOptionsHtml = '<option value="main">{{ $usercompany->companyName }}</option>';
    @foreach($branchList as $br)
        branchOptionsHtml += `<option value="{{ $br->id }}">{{ e($br->branchName) }}</option>`;
    @endforeach

    // ===== Field -> input type config =====
    const searchFieldConfig = {
        leadNo:          { label: 'Lead ID', type: 'text' },
        leadDate:        { label: 'Date', type: 'daterange' },
        customerName:    { label: 'Customer Name', type: 'text' },
        mobileNo:        { label: 'Mobile No', type: 'text' },
        address:         { label: 'Address', type: 'text' },
        cityName:        { label: 'City', type: 'text' },
        modelName:       { label: 'Model', type: 'select', options: modelOptionsHtml },
        variantName:     { label: 'Variant', type: 'select', options: variantOptionsHtml },
        colourName:      { label: 'Colour', type: 'select', options: colourOptionsHtml },
        source:          { label: 'Source', type: 'select', options: sourceOptionsHtml },
        branchName:      { label: 'Branch', type: 'select', options: branchOptionsHtml },
        createdByName:   { label: 'Created By', type: 'text' },
        createdType:     { label: 'Created Type', type: 'select', options: `
            <option value="Super Admin">Super Admin</option>
            <option value="Branch">Branch</option>
            <option value="Sales Manager">Sales Manager</option>
            <option value="Sales Executive">Sales Executive</option>
            <option value="Team Leader">Team Leader</option>` },
        quotationStatus: { label: 'Quotation Status', type: 'select', options: `
            <option value="Generated">Generated</option>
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
        reportExport("{{ route('create-lead.data') }}", 'GET', ['leadDate'], table.search());
    });

    // page load par default input
    renderSearchInput('leadNo');

</script>
@endpush