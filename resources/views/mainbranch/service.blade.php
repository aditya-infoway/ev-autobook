@extends('mainbranch.layouts.app')
@section('title', 'Service')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Service Master</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-service">
                    <i class="ti ti-circle-plus me-1"></i>Add Service
                </a>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="serviceTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Modal</th>
                                <th class="no-sort text-center">Action</th>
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

<div class="modal fade" id="add-service">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Services</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addServiceForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row pb-3">
                        <div class="form-group col-md-6">
                            <label for="serviceCategory" class="form-label fw-semibold">Select Model</label>
                            <select class="form-select select2" name="modelsId" id="modelsId">
                            </select>
                            <div id="add-modelsId-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                    <div class="card-body p-0 purchase-entry">

                        <div class="table-responsive custom-table-container" style="height: 400px;">
                            <table class="table table-bordered align-middle mb-0 custom-table">
                                <thead class="custom-thead">
                                    <!-- Row 1: Labels -->
                                    <tr>
                                        <th>Service No</th>
                                        <th>Distance</th>
                                        <th>Time Period</th>
                                        <th>Service Type</th>

                                        <th class="text-center">Action</th>
                                    </tr>

                                    <!-- Row 2: Input Fields -->
                                    <tr class="filter-row">
                                        <td>
                                            <select class="form-select" name="serviceNo" id="serviceNo">
                                                <option value="">Select</option>
                                                <option value="1">Service 1</option>
                                                <option value="2">Service 2</option>
                                                <option value="3">Service 3</option>
                                                <option value="4">Service 4</option>
                                                <option value="5">Service 5</option>
                                                <option value="6">Service 6</option>
                                                <option value="7">Service 7</option>
                                                <option value="8">Service 8</option>
                                                <option value="9">Service 9</option>
                                                <option value="10">Service 10</option>
                                            </select>
                                            <div id="add-serviceNo-error" class="invalid-feedback d-none"></div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm no-spinner"
                                                placeholder="Enter Distance" name="distance" id="distance">
                                            <div id="add-distance-error" class="invalid-feedback d-none"></div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm no-spinner"
                                                placeholder="Enter Time Period" name="timePeriod" id="timePeriod">
                                            <div id="add-timePeriod-error" class="invalid-feedback d-none"></div>
                                        </td>
                                        <td>
                                            <select class="form-select" name="serviceType" id="serviceType">
                                                <option value="">Select</option>
                                                <option value="FREE">FREE</option>
                                                <option value="PAID">PAID</option>
                                            </select>
                                            <div id="add-serviceType-error" class="invalid-feedback d-none"></div>
                                        </td>

                                        <td class="text-center">
                                            <button class="btn btn-success btn-sm" id="addServiceSubmit">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Service No</th>
                                        <th>Distance</th>
                                        <th>Time Period</th>
                                        <th>Service Type</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody id="modalServiceList">
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

     // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#serviceTable')) {
        $('#serviceTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#serviceTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.service.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'modelName', name: 'modelName' },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_modelsId;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 view-service-btn" href="#" data-id="${row.modelsId}">
                        <i data-feather="eye" class="feather-eye"></i>
                      </a>
                      <a class="p-2 delete-service-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

    // fetch modal list once and populate selects
    let MODELS_OPTIONS = []; // array of {id, modelName}
    function loadCategories() {
        return $.getJSON("{{ route('main-branch.model.list') }}")
            .done(function(list){
                MODELS_OPTIONS = list || [];
                const addSel = $('#modelsId');
                addSel.empty().append('<option value="">Select Model </option>');
                MODELS_OPTIONS.forEach(function(m){
                    const opt = `<option value="${m.id}">${m.modelName}</option>`;
                    addSel.append(opt);
                });
            }).fail(function(){
                toastr.error('Failed to load model');
            });
    }

    // call once on page load
    loadCategories();

    // Add Variant validation
    $('#addServiceForm').validate({
        rules: {
            modelsId: { required: true},
            serviceNo: { required: true},
            distance: { required: true, number: true },
            timePeriod: { required: true, number: true },
            serviceType: { required: true },
        },
        messages: {
            modelsId: { required: "Please selet a Model" },
            serviceNo: { required: "Please selet a Service No" },
            distance: { required: "Please Enter Distance", number: "Enter only number" },
            timePeriod: { required: "Please Enter Time Period", number: "Enter only number" },
            serviceType: { required: "Please select a Service Type" },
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

            $.ajax({
                url: "{{ route('main-branch.service.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addServiceSubmit').prop('disabled', true); },
                success: function(res){
                    // $('#add-Colour').modal('hide');
                    resetForm();
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }

                    const modelId = $('#modelsId').val();
                    if (modelId) {
                        // call by-model endpoint and refresh modal list
                        $.getJSON("{{ route('main-branch.service.byModel', ['modelId' => 'MODEL_PLACEHOLDER']) }}".replace('MODEL_PLACEHOLDER', modelId))
                            .done(function(resp){
                                renderModalListForModelRows(resp.data || []);
                            })
                            .fail(function(){
                                toastr.error('Failed to refresh services for selected model');
                            });
                    }

                    else { window.toastr?.success('Service added') || alert('Service added'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;

                        // clear old error states
                        $('#addServiceForm .is-invalid').removeClass('is-invalid');
                        $('.invalid-feedback').addClass('d-none').text('');

                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            const message = errs[k][0];
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${(el.attr('id') || k)}-error`);
                                if (target.length) {
                                    target.removeClass('d-none').text(message);
                                } else {
                                    el.after(`<span class="invalid-feedback d-block">${message}</span>`);
                                }
                            } else {
                                toastr.error(message);
                            }
                        });
                    } else {
                        window.toastr?.error('Error adding Service') || alert('Error adding Service');
                    }
                },
                complete: function(){ $('#addServiceSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add service end

    
    // reset modal form and errors
    function resetForm() {
        $('#serviceNo, #distance, #timePeriod, #serviceType').val('');
        $('#addServiceForm .is-valid, #addServiceForm .is-invalid').removeClass('is-valid is-invalid');
        $('.invalid-feedback').addClass('d-none').text('');
    }

    // render helper (accepts array of service objects)
    function renderModalListForModelRows(rows) {
        const tbody = $('#modalServiceList');
        tbody.empty();
        if (!rows || rows.length === 0) {
            tbody.append(`<tr class="text-center"><td colspan="5">No services for this model yet.</td></tr>`);
            return;
        }
        rows.forEach(function(s){
            tbody.append(createModalRow(s));
        });
    }

     // ============ view button - load existing data ============
    $('#serviceTable').on('click', '.view-service-btn', function (e) {
        e.preventDefault();
        const modelsId = $(this).data('id');

        $('#modelsId').val(modelsId).trigger('change');
        $('#add-service').modal('show');
    });

    // when model changes, request server for services of that model
    $('#modelsId').on('change', function(){
        const modelId = $(this).val();
        $('#add-modelsId-error').addClass('d-none').text('');

        if (!modelId) {
            // empty selection -> clear list
            renderModalListForModelRows([]);
            return;
        }

        // call server route that returns { data: [...] }
        $.getJSON("{{ route('main-branch.service.byModel', ['modelId' => 'MODEL_PLACEHOLDER']) }}".replace('MODEL_PLACEHOLDER', modelId))
            .done(function(res){
                // res.data is array
                renderModalListForModelRows(res.data || []);
            })
            .fail(function(){
                toastr.error('Failed to load services for selected model');
                renderModalListForModelRows([]);
            });
    });

    function createModalRow(s) {
        const enc = s.encId || '';
        const deleteBtn = enc
            ? `<button class="btn btn-danger btn-sm modal-delete" data-enc="${enc}" type="button"><i class="fa-solid fa-trash"></i></button>`
            : `<button class="btn btn-danger btn-sm modal-delete-local" type="button"><i class="fa-solid fa-trash"></i></button>`;

        return $(`
            <tr data-id="${enc}">
                <td class="text-center service-no">${s.serviceNo}</td>
                <td class="text-center service-distance">${s.distance}</td>
                <td class="text-center service-time">${s.timePeriod}</td>
                <td class="text-center service-type">${s.serviceType}</td>
                <td class="text-center">${deleteBtn}</td>
            </tr>
        `);
    }

    // delete single entry
    $(document).on('click', '.modal-delete', function(e) {
        e.preventDefault();
        const enc = $(this).data('enc');  // Encrypted id from backend
        const url = "{{ url('main-branch/service/delete') }}/" + encodeURIComponent(enc);
        const $tr = $(this).closest('tr');

        Swal.fire({
            text: "Are you sure you want to delete this service?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            buttonsStyling: false,
            confirmButtonText: "Yes",
            customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-secondary' }
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $tr.remove();
                        toastr.success(res.success || 'Deleted');

                        // show placeholder if list empty
                        const tbody = $('#modalServiceList');
                        if (tbody.children().length === 0) {
                            tbody.append(`<tr class="text-center"><td colspan="5">No services for this model yet.</td></tr>`);
                        }

                        // refresh main datatable if available
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.error || 'Delete failed');
                    }
                });
            }
        });
    });

     // ------------- DELETE ALL -------------
    $('#serviceTable').on('click', '.delete-service-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/service/delete_all') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this all service?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            buttonsStyling: false,
            confirmButtonText: "Yes",
            customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-secondary' }
        }).then(function(result){
            if (result.isConfirmed){
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res){
                        table.ajax.reload(null,false);
                        toastr.success(res.success || 'Deleted');
                    },
                    error: function(){ toastr.error('Delete failed'); }
                });
            }
        });
    });


});
</script>
@endpush