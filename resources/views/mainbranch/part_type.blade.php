@extends('mainbranch.layouts.app')
@section('title', 'Part Type')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Part Type</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-PartType"><i
                    class="ti ti-circle-plus me-1"></i>Add Part Type</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="partTypeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Part Type Name</th>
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
    </div>
</div>

<!-- Add Part Type -->
<div class="modal fade" id="add-PartType">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Part Type</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addPartTypeForm" autocomplete="off">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Part Type Name <span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter Part Type Name" name="partTypeName" id="add_partTypeName">
                        <div id="add-add_partTypeName-error" class="invalid-feedback d-none"></div>
                    </div>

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
                    <button type="submit" class="btn btn-primary" id="addPartTypeSubmit">Add Part Type</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Add Part Type -->

<!-- Edit Part Type -->
<div class="modal fade" id="edit-PartType">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Part Type</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editPartTypeForm" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Part Type Name <span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter Part Type Name" name="partTypeName" id="edit_partTypeName">
                        <div id="edit-edit_partTypeName-error" class="invalid-feedback d-none"></div>
                    </div>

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
                    <button type="submit" class="btn btn-primary" id="editPartTypeSubmit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Edit Part Type -->
@endsection

@push('scripts')
<script>
$(function(){

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#partTypeTable')) {
        $('#partTypeTable').DataTable().destroy();
    }

    const table = $('#partTypeTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('main-branch.part-type.data') }}" },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-parttype-btn" href="#" data-id="${enc}">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-parttype-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'partTypeName', name: 'partTypeName' },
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

    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

    // helper: show server-side 422 errors
    function showServerErrors(xhr, prefix, fallbackMsg){
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            const errs = xhr.responseJSON.errors;
            Object.keys(errs).forEach(function(k){
                const el = $(`[name="${k}"]`);
                if (el.length) {
                    el.addClass('is-invalid');
                    const target = $(`#${prefix}-${(el.attr('id')||k)}-error`);
                    if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                    else { $(`<span class="text-danger small">${errs[k][0]}</span>`).insertAfter(el); }
                }
            });
        } else {
            window.toastr?.error(fallbackMsg) || alert(fallbackMsg);
        }
    }

    // ============ ADD ============
    $('#addPartTypeForm').validate({
        rules: {
            partTypeName: { required: true, minlength: 2 },
        },
        messages: {
            partTypeName: { required: "Please enter part type name", minlength: "At least 2 characters" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) target.removeClass('d-none').html(error.text());
            else error.insertAfter(element);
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
                url: "{{ route('main-branch.part-type.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addPartTypeSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-PartType').modal('hide');
                    form.reset();
                    $('#addPartTypeForm').validate().resetForm();
                    $('#addPartTypeForm .is-valid, #addPartTypeForm .is-invalid').removeClass('is-valid is-invalid');
                    table.ajax.reload(null, false);
                    window.toastr?.success((res && res.success) || 'Part type added');
                },
                error: function(xhr){ showServerErrors(xhr, 'add', 'Error adding part type'); },
                complete: function(){ $('#addPartTypeSubmit').prop('disabled', false); }
            });
        }
    });

    // ============ EDIT - load data ============
    $('#partTypeTable').on('click', '.edit-parttype-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/part-type/edit/${enc}`)
        .done(function (res) {
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);
            $('#edit_partTypeName').val(d.partTypeName || '');
            $('#edit_status').prop('checked', Number(d.status) === 1);
            $('#edit-PartType').modal('show');
        })
        .fail(function () { alert('Unable to fetch data'); });
    });

    // ============ EDIT - submit ============
    $('#editPartTypeForm').validate({
        rules: {
            partTypeName: { required: true, minlength: 2 },
        },
        messages: {
            partTypeName: { required: "Please enter part type name", minlength: "At least 2 characters" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#edit-${id}-error`);
            if (target.length) target.removeClass('d-none').html(error.text());
            else error.insertAfter(element);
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

            const enc = $('#edit_encrypted_id').val();
            if (!enc) { window.toastr?.error('Invalid record'); return; }

            $.ajax({
                url: `/main-branch/part-type/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editPartTypeSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-PartType').modal('hide');
                    $('#editPartTypeForm')[0].reset();
                    $('#editPartTypeForm').validate().resetForm();
                    $('#editPartTypeForm .is-valid, #editPartTypeForm .is-invalid').removeClass('is-valid is-invalid');
                    table.ajax.reload(null, false);
                    window.toastr?.success((res && res.success) || 'Part type updated');
                },
                error: function(xhr){ showServerErrors(xhr, 'edit', 'Error updating part type'); },
                complete: function(){ $('#editPartTypeSubmit').prop('disabled', false); }
            });
        }
    });

    // ============ DELETE ============
    $('#partTypeTable').on('click', '.delete-parttype-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/part-type/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this part type?",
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