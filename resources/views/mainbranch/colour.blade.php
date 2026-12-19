@extends('mainbranch.layouts.app')
@section('title', 'Colour')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Colour</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Colour"><i
                    class="ti ti-circle-plus me-1"></i>Add Colour</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="colourTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour Name</th>
                                <th>Colour Picker</th>
                                <th>Created On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- /product list -->
    </div>

</div>

<!-- Add Colour -->
    <div class="modal fade" id="add-Colour">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Colour</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addColourForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <!-- Select Variant -->
                        <div class="mb-3">
                            <label class="form-label">Select Model<span class="text-danger ms-1">*</span></label>
                            <select class="form-control select2" id="add_modelsId" name="modelsId">
                                <option value="">Select Model</option>
                            </select>
                            <div id="add-add_modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Variant <span class="text-danger ms-1">*</span></label>
                            <select class="form-control select2" id="add_variantId" name="variantId">
                                <option value="">Select Variant</option>
                            </select>
                            <div id="add-add_variantId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Colour Name -->
                        <div class="mb-3">
                            <label class="form-label">Colour Name <span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Colour Name" name="colourName" id="add_colourName">
                            <div id="add-add_colourName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Colour Picker -->
                        <div class="mb-3">
                            <label class="form-label">Colour Picker <span class="text-danger ms-1">*</span></label>
                            <input type="color" class="form-control form-control-color" value="#ff0000"
                                title="Choose your color" name="colourPicker" id="add_colourPicker">
                                <div id="add-add_colourPicker-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Status Toggle -->
                        <div class="mb-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                <input type="checkbox" id="status-add" name="status" class="check" checked="">
                                <label for="status-add" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addColourSubmit">Add Colour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Colour -->

    <!-- edit Colour -->
    <div class="modal fade" id="edit-Colour">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Colour</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editColourForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                    <div class="modal-body">
                        <!-- Select Variant -->
                        <div class="mb-3">
                            <label class="form-label">Select Model <span class="text-danger ms-1">*</span></label>
                            <select class="form-control select2" id="edit_modelsId" name="modelsId">
                                <option value="">Select Model</option>
                            </select>
                            <div id="edit-edit_modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Variant <span class="text-danger ms-1">*</span></label>
                            <select class="form-control select2" id="edit_variantId" name="variantId">
                                <option value="">Select Variant</option>
                            </select>
                            <div id="edit-edit_variantId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Colour Name -->
                        <div class="mb-3">
                            <label class="form-label">Colour Name <span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Colour Name" name="colourName" id="edit_colourName">
                            <div id="edit-edit_colourName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Colour Picker -->
                        <div class="mb-3">
                            <label class="form-label">Colour Picker <span class="text-danger ms-1">*</span></label>
                            <input type="color" class="form-control form-control-color" value="#ff0000"
                                title="Choose your color" name="colourPicker" id="edit_colourPicker">
                                <div id="edit-edit_colourPicker-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Status Toggle -->
                        <div class="mb-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                <input type="checkbox" id="edit_status" name="status" class="check">
                                <label for="edit_status" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="editColourSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit Colour -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // fetch model list once and populate selects
    let MODELS_OPTIONS = [];

    function loadModels() {
        return $.getJSON("{{ route('main-branch.model.list') }}")
            .done(function(list) {
                MODELS_OPTIONS = list || [];
                const addSel = $('#add_modelsId');
                const editSel = $('#edit_modelsId');
                addSel.empty().append('<option value="">Select Models</option>');
                editSel.empty().append('<option value="">Select Models</option>');
                MODELS_OPTIONS.forEach(function(m) {
                    const opt = `<option value="${m.id}">${m.modelName}</option>`;
                    addSel.append(opt);
                    editSel.append(opt);
                });
            }).fail(function() {
                toastr.error('Failed to load model');
            });
    }

    // call once on page load
    loadModels();

    function getNameField(obj) {
        return obj.name ?? obj.stateName ?? obj.cityName ?? '';
    }

    // When country changes -> load states
    $('#add_modelsId').on('change', function() {

        const modelsId = $(this).val();

        // Reset state and city selectors
        $('#add_variantId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!modelsId) {
            $('#add_variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('main-branch.colour-variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function(variant) {
            let html = '<option value="">Select State</option>';
            variant.forEach(function(v) {
                html += `<option value="${v.id}" data-purchasePrice="${v.purchasePrice}" data-purchasePriceTax="${v.purchasePriceTax}">${v.variantName}</option>`;
            });
            $('#add_variantId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#add_variantId').html('<option value="">Select variant</option>').trigger('change.select2');
        });
    });

    function loadEditVariants(modelsId, selectedVariantId = null) {

        $('#edit_variantId')
            .html('<option value="">Loading…</option>')
            .trigger('change.select2');

        if (!modelsId) {
            $('#edit_variantId')
                .html('<option value="">Select Variant</option>')
                .trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('main-branch.colour-variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function(variant) {

            let html = '<option value="">Select Variant</option>';
            variant.forEach(function(v) {
                html += `<option value="${v.id}">${v.variantName}</option>`;
            });

            $('#edit_variantId')
                .html(html)
                .val(selectedVariantId)   // ✅ NOW set variant
                .trigger('change.select2');

        }).fail(function() {
            $('#edit_variantId')
                .html('<option value="">Select Variant</option>')
                .trigger('change.select2');
        });
    }

    $('#edit_modelsId').on('change', function () {
        loadEditVariants($(this).val());
    });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#colourTable')) {
        $('#colourTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#colourTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('main-branch.colour.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-colour-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-colour-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            {
                data: 'colourPicker',
                orderable:false,
                searchable:false,
                render: function(d) {
                    return `<input type="color" class="form-control form-control-color" value="${d}" title="Choose colour">`;
                }
            },
            { data: 'created', name: 'created' },
            { data: 'status', name: 'status', className:'text-center', render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>` },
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

    /* TOGGLE CHANGE */
    $('input[name="moduleType"]').on('change', function () {
        moduleType = this.value;
        table.ajax.reload();   // 👈 reload datatable
    });

    // Add Variant validation
    $('#addColourForm').validate({
        rules: {
            colourName: { required: true, minlength: 2 },
            modelsId: { required: true },
            variantId: { required: true },
            colourPicker: { required: true },
        },
        messages: {
            colourName: { required: "Please enter colour name", minlength: "At least 2 characters" },
            modelsId: { required: "Please select a model" },
            variantId: { required: "Please select a variant" },
            colourPicker: { required: "Please select a colour Picker" },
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
                url: "{{ route('main-branch.colour.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addColourSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-Colour').modal('hide');
                    form.reset();
                    $('#addColourForm').validate().resetForm();
                    $('#addColourForm .is-valid, #addColourForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Colour added') || alert('Colour added'); }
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
                        window.toastr?.error('Error adding Colour') || alert('Error adding Colour');
                    }
                },
                complete: function(){ $('#addColourSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add colour end

     // ============ Edit button - load existing data ============
    $('#colourTable').on('click', '.edit-colour-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/colour/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_colourName').val(d.colourName || '');
            $('#edit_colourPicker').val(d.colourPicker || '');
            $('#edit_modelsId').val(d.modelsId).trigger('change.select2');

            loadEditVariants(d.modelsId, d.variantId);

            $('#edit_status').prop('checked', Number(d.status) === 1);


            $('#edit-Colour').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit colour Validation & AJAX ==========
    $('#editColourForm').validate({
          rules: {
            colourName: { required: true, minlength: 2 },
            modelsId: { required: true },
            variantId: { required: true },
            colourPicker: { required: true },
        },
        messages: {
            colourName: { required: "Please enter colour name", minlength: "At least 2 characters" },
            modelsId: { required: "Please select a model" },
            variantId: { required: "Please select a variant" },
            colourPicker: { required: "Please select a colour Picker" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#edit-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                if (element.hasClass('select2-hidden-accessible')) element.next('.select2').after(error);
                else error.insertAfter(element);
            }
        },
        highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el){
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#edit-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);
            fd.set('status', $('#edit_status').is(':checked') ? 1 : 0);

            // ensure encrypted id present
            const enc = $('#edit_encrypted_id').val();
            if (!enc) {
                window.toastr?.error('Invalid record') || alert('Invalid record');
                return;
            }

            $.ajax({
                url: `/main-branch/colour/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editColourtSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-Colour').modal('hide');
                    $('#editColourForm')[0].reset();
                    $('#editColourForm').validate().resetForm();
                    $('#editColourForm .is-valid, #editColourForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Colour updated') || alert('Colour updated'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#edit-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error updating colour') || alert('Error updating colour');
                    }
                },
                complete: function(){ $('#editColourtSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit colour end

     // ------------- DELETE -------------
    $('#colourTable').on('click', '.delete-colour-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/colour/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this colour?",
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
                    error: function(xhr) {

                        let msg = 'Something went wrong!';

                        // ✅ Backend error message show
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            msg = xhr.responseJSON.error;
                        }

                        toastr.error(msg);
                    }
                });
            }
        });
    });

}); // end ready
</script>
@endpush
