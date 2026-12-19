@extends('mainbranch.layouts.app')
@section('title', 'Account')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Account</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Group"><i
                    class="ti ti-circle-plus me-1"></i>Add Account</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="groupTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Type</th>
                                <th>Group Name</th>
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

<!-- Add Group -->
    <div class="modal fade" id="add-Group">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Account</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addGroupForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">

                        <!-- Type -->
                        <div class="mb-3">
                           <label class="form-label">Type</label>
                            <select class="form-select select2" name="type" id="type">
                                <option value="">Select Type</option>
                                <option>Debit Note</option>
                                <option>Credit Note</option>
                                <option>Cash Payment</option>
                                <option>Cash Receipt</option>
                                <option>Bank Payment</option>
                                <option>Bank Receipt</option>
                                <option>Contra</option>
                                <option>Journal Entries</option>
                            </select>
                            <div id="add-type-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Group Name -->
                        <div class="mb-3">
                            <label class="form-label">Group Name <span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Group Name" name="groupName" id="add_groupName">
                            <div id="add-add_groupName-error" class="invalid-feedback d-none"></div>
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
                        <button type="submit" class="btn btn-primary" id="addGroupSubmit">Add Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Group -->

    <!-- edit Group -->
    <div class="modal fade" id="edit-Group">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Account</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editGroupForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                    <div class="modal-body">

                        <!-- Type -->
                        <div class="mb-3">
                           <label class="form-label">Type</label>
                            <select class="form-select select2" name="type" id="edit_type">
                                <option value="">Select Type</option>
                                <option>Debit Note</option>
                                <option>Credit Note</option>
                                <option>Cash Payment</option>
                                <option>Cash Receipt</option>
                                <option>Bank Payment</option>
                                <option>Bank Receipt</option>
                                <option>Contra</option>
                                <option>Journal Entries</option>
                            </select>
                            <div id="edit-edit_type-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Group Name -->
                        <div class="mb-3">
                            <label class="form-label">Group Name <span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Group Name" name="groupName" id="edit_groupName">
                            <div id="edit-edit_groupName-error" class="invalid-feedback d-none"></div>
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
                        <button type="submit" class="btn btn-primary" id="editGroupSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit Group -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#groupTable')) {
        $('#groupTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#groupTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('main-branch.payment-group.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-group-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-group-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'type', name: 'type' },
            { data: 'groupName', name: 'groupName' },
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
    $('#addGroupForm').validate({
        rules: {
            type: { required: true },
            groupName: { required: true, minlength: 2 },
        },
        messages: {
            type: { required: "Please select type" },
            groupName: { required: "Please enter group name", minlength: "At least 2 characters" },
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
                url: "{{ route('main-branch.payment-group.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addGroupSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-Group').modal('hide');
                    form.reset();
                    $('#addGroupForm').validate().resetForm();
                    $('#addGroupForm .is-valid, #addGroupForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Account added') || alert('Account added'); }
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
                        window.toastr?.error('Error adding Account') || alert('Error adding Account');
                    }
                },
                complete: function(){ $('#addGroupSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add Group end

     // ============ Edit button - load existing data ============
    $('#groupTable').on('click', '.edit-group-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/payment-group/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_groupName').val(d.groupName || '');
            $('#edit_type').val(d.type || '');

            $('#edit_status').prop('checked', Number(d.status) === 1);

            $('#edit-Group').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit Group Validation & AJAX ==========
    $('#editGroupForm').validate({
          rules: {
            type: { required: true },
            groupName: { required: true, minlength: 2 },
        },
        messages: {
            type: { required: "Please select type" },
            groupName: { required: "Please enter group name", minlength: "At least 2 characters" },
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
                url: `/main-branch/payment-group/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editGroupSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-Group').modal('hide');
                    $('#editGroupForm')[0].reset();
                    $('#editGroupForm').validate().resetForm();
                    $('#editGroupForm .is-valid, #editGroupForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Account updated') || alert('Account updated'); }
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
                        window.toastr?.error('Error updating Account') || alert('Error updating Account');
                    }
                },
                complete: function(){ $('#editGroupSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit Group end

     // ------------- DELETE -------------
    $('#groupTable').on('click', '.delete-group-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/payment-group/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this account?",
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

}); // end ready
</script>
@endpush
