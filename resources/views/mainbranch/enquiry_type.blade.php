@extends('mainbranch.layouts.app')
@section('title', 'Enquiry Type')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Enquiry Type</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-EnquiryType"><i
                        class="ti ti-circle-plus me-1"></i>Add Enquiry Type</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="enquiryTypeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Enquiry Type</th>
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

<!-- Add Enquiry Type -->
    <div class="modal fade" id="add-EnquiryType">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Enquiry Type</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addEnquiryTypeForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">

                        <!-- enquiry Type -->
                        <div class="mb-3">
                            <label class="form-label">Enquiry Type<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Enquiry Type" name="type" id="add_type">
                            <div id="add-add_type-error" class="invalid-feedback d-none"></div>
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
                        <button type="submit" class="btn btn-primary" id="addEnquiryTypeSubmit">Add Enquiry Type</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Enquiry Type -->

    <!-- edit Enquiry Type -->
    <div class="modal fade" id="edit-EnquiryType">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Enquiry Type</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editEnquiryTypeForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                    <div class="modal-body">

                        <!-- Enquiry Type -->
                        <div class="mb-3">
                            <label class="form-label">Enquiry Type<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Enquiry Type" name="type" id="edit_type">
                            <div id="edit-edit_type-error" class="invalid-feedback d-none"></div>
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
                        <button type="submit" class="btn btn-primary" id="editEnquiryTypeSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit FeedBack -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#enquiryTypeTable')) {
        $('#enquiryTypeTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#enquiryTypeTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('main-branch.enquiry-type.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div class="edit-delete-action">
                        <a class="me-2 p-2 edit-EnquiryType-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                            <i data-feather="edit"></i>
                        </a>
                        <a class="p-2 delete-EnquiryType-btn" href="#" data-id="${enc}">
                            <i data-feather="trash-2"></i>
                        </a>
                        </div>`;
                }
            },
            { data: 'type', name: 'type' },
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

    // Add FeedBack validation
    $('#addEnquiryTypeForm').validate({
        rules: {
            type: { required: true, minlength: 2 },
        },
        messages: {
            type: { required: "Please enter Enquiry Type", minlength: "At least 2 characters" },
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
                url: "{{ route('main-branch.enquiry-type.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addEnquiryTypeSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-EnquiryType').modal('hide');
                    form.reset();
                    $('#addEnquiryTypeForm').validate().resetForm();
                    $('#addEnquiryTypeForm .is-valid, #addEnquiryTypeForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Enquiry Type added') || alert('Enquiry Type added'); }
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
                        window.toastr?.error('Error adding Enquiry Type') || alert('Error adding Enquiry Type');
                    }
                },
                complete: function(){ $('#addEnquiryTypeSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add Enquiry Type end

     // ============ Edit button - load existing data ============
    $('#enquiryTypeTable').on('click', '.edit-EnquiryType-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/enquiry-type/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_type').val(d.type || '');

            $('#edit_status').prop('checked', Number(d.status) === 1);


            $('#edit-EnquiryType').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit FeedBack Validation & AJAX ==========
    $('#editEnquiryTypeForm').validate({
        rules: {
            type: { required: true, minlength: 2 },
        },
        messages: {
            type: { required: "Please enter Enquiry Type", minlength: "At least 2 characters" },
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
                url: `/main-branch/enquiry-type/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editEnquiryTypeSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-EnquiryType').modal('hide');
                    $('#editEnquiryTypeForm')[0].reset();
                    $('#editEnquiryTypeForm').validate().resetForm();
                    $('#editEnquiryTypeForm .is-valid, #editEnquiryTypeForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Enquiry Type updated') || alert('Enquiry Type updated'); }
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
                        window.toastr?.error('Error updating Enquiry Type') || alert('Error updating Enquiry Type');
                    }
                },
                complete: function(){ $('#editEnquiryTypeSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit Enquiry Type end

     // ------------- DELETE -------------
    $('#enquiryTypeTable').on('click', '.delete-EnquiryType-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/enquiry-type/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this enquiry type?",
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
