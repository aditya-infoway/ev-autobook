@extends('mainbranch.layouts.app')
@section('title', 'Variant')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Variant</div>
                </div>
            </div>
            <ul class="table-top-head">
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Variant"><i class="ti ti-circle-plus me-1"></i>Add Variant</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="variantTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Variant Name</th>
                                <th>Model</th>
                                <th>Subsidy</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Add Variant Modal -->
<div class="modal fade" id="add-Variant">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Variant</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="addVariantForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Select Model <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="modelsId" id="add_modelsId">
                                <option value="">Loading models...</option>
                            </select>
                            <div id="add-add_modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Variant Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Variant Name" name="variantName" id="add_variantName">
                            <div id="add-add_variantName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Subsidy <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Subsidy" name="subsidy" id="add_subsidy">
                            <div id="add-add_subsidy-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Brochure</label>
                            <input type="file" class="form-control" name="brochure" id="add_brochure">
                            <div id="add-add_brochure-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <div class="mb-0 mt-3">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="addStatus" name="status" class="check" checked="">
                            <label for="addStatus" class="checktoggle"></label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addVariantSubmit">Add Variant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Variant Modal -->
<div class="modal fade" id="edit-Variant">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Edit Variant</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="editVariantForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Select Model <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="modelsId" id="edit_modelsId" disabled>
                                <option value="">Loading models...</option>
                            </select>
                            <div id="edit-modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Variant Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Variant Name" name="variantName" id="edit_variantName">
                            <div id="edit-variantName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subsidy <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Subsidy" name="subsidy" id="edit_subsidy">
                            <div id="edit-edit_subsidy-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Brochure</label>
                            <input type="file" class="form-control" name="brochure" id="edit_brochure">
                            <div id="edit-edit_brochure-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <div class="mb-0 mt-3">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="editStatus" name="status" class="check">
                            <label for="editStatus" class="checktoggle"></label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editVariantSubmit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- jQuery Validate CDN -->
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {
    // setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // fetch modal list once and populate selects
    let MODELS_OPTIONS = []; // array of {id, modelName}
    function loadCategories() {
        return $.getJSON("{{ route('main-branch.model.list') }}")
            .done(function(list){
                MODELS_OPTIONS = list || [];
                const addSel = $('#add_modelsId');
                const editSel = $('#edit_modelsId');
                addSel.empty().append('<option value="">Select Model</option>');
                editSel.empty().append('<option value="">Select Model </option>');
                MODELS_OPTIONS.forEach(function(m){
                    const opt = `<option value="${m.id}">${m.modelName}</option>`;
                    addSel.append(opt);
                    editSel.append(opt);
                });
            }).fail(function(){
                toastr.error('Failed to load model');
            });
    }

    // call once on page load
    loadCategories();

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#variantTable')) {
        $('#variantTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable initialization
    window.table = $('#variantTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('main-branch.variant.data') }}",
            type: 'GET',
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    let brochureBtn = '';

                    if (row.brochure) {
                        brochureBtn = `
                            <a href="/upload/brochures/${row.brochure}" target="_blank" class="me-2 p-2">
                                <i data-feather="eye"></i>
                            </a>`;
                    }

                    return `
                        <div class="edit-delete-action">
                            <a class="me-2 p-2 edit-varaint-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-Variant">
                                <i data-feather="edit"></i>
                            </a>
                            <a class="me-2 p-2 delete-varaint-btn" href="#" data-id="${enc}">
                                <i data-feather="trash-2"></i>
                            </a>
                            ${brochureBtn}
                        </div>`;
                }
            },
            { data: 'variantName', name: 'variantName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'subsidy', name: 'subsidy' },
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

    // ============ Edit button - load existing data ============
    $('#variantTable').on('click', '.edit-varaint-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/variant/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_variantName').val(d.variantName || '');
            $('#edit_subsidy').val(d.subsidy || '0');
            $('#edit_modelsId').val(d.modelsId || '').trigger('change');
            $('#editStatus').prop('checked', Number(d.status) === 1);

            $('#edit-Variant').modal('show');

        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

     // ------------- DELETE -------------
    $('#variantTable').on('click', '.delete-varaint-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/variant/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this variant?",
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

     // Add Variant validation
    $('#addVariantForm').validate({
        rules: {
            variantName: { required: true, minlength: 2 },
            modelsId: { required: true },
            subsidy: { required: true, number: true },
            brochure: {
                extension: "jpg|jpeg|png|pdf"
            }
        },
        messages: {
            variantName: { required: "Please enter variant name", minlength: "At least 2 characters" },
            modelsId: { required: "Please select a model" },
            subsidy: { required: "Please enter subsidy", number: "Please enter only number" },
            brochure: {
                extension: "Only JPG, PNG or PDF allowed"
            }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',

        highlight: function(element) {
            if (element.tagName.toLowerCase() === 'input') {
                $(element).addClass('is-invalid').removeClass('is-valid');
            }
        },

        unhighlight: function(element) {
            if (element.tagName.toLowerCase() === 'input') {
                $(element).removeClass('is-invalid').addClass('is-valid');
            }
        },

        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);

            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);
            fd.set('status', $('#addStatus').is(':checked') ? 1 : 0);

            $.ajax({
                url: "{{ route('main-branch.variant.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addVariantSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-Variant').modal('hide');
                    form.reset();
                    $('#addVariantForm').validate().resetForm();
                    $('#addVariantForm .is-valid, #addVariantForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Variant added') || alert('Variant added'); }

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
                        window.toastr?.error('Error adding variant') || alert('Error adding variant');
                    }
                },
                complete: function(){ $('#addVariantSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add validate end

     // ========== Edit Variant Validation & AJAX ==========
    $('#editVariantForm').validate({
        rules: {
            variantName: { required: true, minlength: 2 },
            modelsId: { required: true },
            subsidy: { required: true, number: true },
            brochure: {
                extension: "jpg|jpeg|png|pdf"
            }
        },
        messages: {
            variantName: { required: "Please enter variant name", minlength: "At least 2 characters" },
            modelsId: { required: "Please select a model" },
            subsidy: { required: "Please enter subsidy", number: "Please enter only number" },
            brochure: {
                extension: "Only JPG, PNG or PDF allowed"
            }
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
                if (element.hasClass('select2-hidden-accessible')) {
                    element.next('.select2').after(error);
                } else {
                    error.insertAfter(element);
                }
            }
        },

        highlight: function(el) {
            if (el.tagName.toLowerCase() === 'input') {
                $(el).addClass('is-invalid').removeClass('is-valid');
            }
        },

        unhighlight: function(el) {
            if (el.tagName.toLowerCase() === 'input') {
                $(el).removeClass('is-invalid').addClass('is-valid');
            }

            let id = el.id || el.name || '';
            id = id.replace(/\[\]$/g, '').replace(/[^a-zA-Z0-9\-_]/g, '');
            $(`#edit-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);
            fd.set('status', $('#editStatus').is(':checked') ? 1 : 0);

            // ensure encrypted id present
            const enc = $('#edit_encrypted_id').val();
            if (!enc) {
                window.toastr?.error('Invalid record') || alert('Invalid record');
                return;
            }

            $.ajax({
                url: `/main-branch/variant/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editVariantSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-Variant').modal('hide');
                    $('#editVariantForm')[0].reset();
                    $('#editVariantForm').validate().resetForm();
                    $('#editVariantForm .is-valid, #editVariantForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Variant updated') || alert('Variant updated'); }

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
                        window.toastr?.error('Error updating variant') || alert('Error updating variant');
                    }
                },
                complete: function(){ $('#editVariantSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit validate end

});
</script>
@endpush
