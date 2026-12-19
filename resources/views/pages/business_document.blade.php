@extends('layouts.app')
@section('title', 'Business Document')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Business Document</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Doc"><i
                    class="ti ti-circle-plus me-1"></i>Add Document</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="docTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Business Name</th>
                                <th class="text-center">Document</th>
                                <th>Created On</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add -->
<div class="modal fade" id="add-Doc">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Add Business Document</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addDocForm" autocomplete="off" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Business Name <span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter Business Name" name="businessName" id="add_businessName">
                        <div id="add-add_businessName-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Document (Image / PDF) <span class="text-danger ms-1">*</span></label>
                        <input type="file" class="form-control" name="document" id="add_document" accept="image/jpeg,image/png,image/webp,application/pdf">
                        <div id="add-add_document-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addDocSubmit">Add Document</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit -->
<div class="modal fade" id="edit-Doc">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Edit Business Document</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editDocForm" autocomplete="off" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Business Name <span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter Business Name" name="businessName" id="edit_businessName">
                        <div id="edit-edit_businessName-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Document (Image / PDF)</label>
                        <input type="file" class="form-control" name="document" id="edit_document" accept="image/jpeg,image/png,image/webp,application/pdf">
                        <div id="edit-edit_document-error" class="invalid-feedback d-none"></div>
                        <small class="text-muted d-block mt-1">
                            Current: <a href="#" target="_blank" id="edit_currentDoc">View current document</a>
                            &nbsp;(naya file choose nahi karoge to purana hi rahega)
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editDocSubmit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#docTable')) {
        $('#docTable').DataTable().destroy();
    }

    function escHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    // WhatsApp link (quotation/brochure jaisa wa.me redirect)
    function waLink(name, url) {
        return "https://wa.me/?text=" + encodeURIComponent("Business Document (" + name + "): " + url);
    }

    const table = $('#docTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('business-document.data') }}" },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => `
                <div class="edit-delete-action">
                  <a class="me-2 p-2 edit-doc-btn" href="#" data-id="${row.encrypted_id}">
                    <i data-feather="edit"></i>
                  </a>
                  <a class="p-2 delete-doc-btn" href="#" data-id="${row.encrypted_id}">
                    <i data-feather="trash-2"></i>
                  </a>
                </div>`
            },
            { data: 'businessName', name: 'businessName' },
            { data: null, orderable:false, searchable:false, className:'text-center',
              render: (data, type, row) => {
                  if (!row.documentUrl) return '-';
                  return `
                    <a class="btn btn-outline-theme btn-sm me-1"
                       href="${escHtml(row.documentUrl)}" target="_blank" rel="noopener" title="View Document">
                        <i class="ti ti-eye"></i>
                    </a>
                    <a class="btn btn-sm" style="background-color:#25D366;color:white;border-color:#25D366;"
                       href="${waLink(row.businessName, row.documentUrl)}" target="_blank" title="Send on WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>`;
              }
            },
            { data: 'created', name: 'created' },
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

    function showServerErrors(xhr, prefix, fallbackMsg){
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            const errs = xhr.responseJSON.errors;
            Object.keys(errs).forEach(function(k){
                const el = $(`#${prefix}-Doc [name="${k}"]`);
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

    // custom rule: file type + size
    $.validator.addMethod('docFile', function(value, element){
        if (!element.files || !element.files.length) return true;
        const f = element.files[0];
        const ok = /\.(jpe?g|png|webp|pdf)$/i.test(f.name);
        return ok && f.size <= 5 * 1024 * 1024;
    }, 'Only image or PDF (max 5 MB) allowed');

    // ============ ADD ============
    $('#addDocForm').validate({
        rules: {
            businessName: { required: true, minlength: 2 },
            document: { required: true, docFile: true },
        },
        messages: {
            businessName: { required: "Please enter business name", minlength: "At least 2 characters" },
            document: { required: "Please select a document" },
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

            $.ajax({
                url: "{{ route('business-document.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addDocSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-Doc').modal('hide');
                    form.reset();
                    $('#addDocForm').validate().resetForm();
                    $('#addDocForm .is-valid, #addDocForm .is-invalid').removeClass('is-valid is-invalid');
                    table.ajax.reload(null, false);
                    window.toastr?.success((res && res.success) || 'Document added');
                },
                error: function(xhr){ showServerErrors(xhr, 'add', 'Error adding document'); },
                complete: function(){ $('#addDocSubmit').prop('disabled', false); }
            });
        }
    });

    // ============ EDIT - load data ============
    $('#docTable').on('click', '.edit-doc-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/business-document/edit/${enc}`)
        .done(function (res) {
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);
            $('#edit_businessName').val(d.businessName || '');
            $('#edit_document').val('');
            $('#edit_currentDoc').attr('href', d.documentUrl || '#').toggle(!!d.documentUrl);
            $('#edit-Doc').modal('show');
        })
        .fail(function () { alert('Unable to fetch data'); });
    });

    // ============ EDIT - submit ============
    $('#editDocForm').validate({
        rules: {
            businessName: { required: true, minlength: 2 },
            document: { docFile: true },
        },
        messages: {
            businessName: { required: "Please enter business name", minlength: "At least 2 characters" },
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

            const enc = $('#edit_encrypted_id').val();
            if (!enc) { window.toastr?.error('Invalid record'); return; }

            $.ajax({
                url: `/business-document/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editDocSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-Doc').modal('hide');
                    $('#editDocForm')[0].reset();
                    $('#editDocForm').validate().resetForm();
                    $('#editDocForm .is-valid, #editDocForm .is-invalid').removeClass('is-valid is-invalid');
                    table.ajax.reload(null, false);
                    window.toastr?.success((res && res.success) || 'Document updated');
                },
                error: function(xhr){ showServerErrors(xhr, 'edit', 'Error updating document'); },
                complete: function(){ $('#editDocSubmit').prop('disabled', false); }
            });
        }
    });

    // ============ DELETE ============
    $('#docTable').on('click', '.delete-doc-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('business-document/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this document?",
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