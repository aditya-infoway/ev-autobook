@extends('mainbranch.layouts.app')
@section('title', 'Finance')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Finance</div>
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
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-finance"><i
                        class="ti ti-circle-plus me-1"></i>Add Finance</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="financeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Financer</th>
                                <th>Sales Executive</th>
                                <th>Mobile No</th>
                                <th>Email</th>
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

<!-- Add finance -->
    <div class="modal fade" id="add-finance">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Finance</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addFinanceForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                             <div class="col-md-4 mb-3">
                                <label class="form-label">Financer <span class="text-danger ms-1">*</span></label>
                                <select class="form-control select2" id="add_useraccountId" name="useraccountId">
                                    <option value="">Select Financer</option>
                                    @foreach($useraccountList as $useraccount)
                                        <option value="{{ $useraccount->id }}">{{ $useraccount->accountName }}</option>
                                    @endforeach
                                </select>
                                <div id="add-add_useraccountId-error" class="invalid-feedback d-none"></div>
                            </div>

                             <div class="col-md-4 mb-3">
                                <label class="form-label">Sales Executive <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Sales Executive" name="salesExecutiveName" id="add_salesExecutiveName">
                                <div id="add-add_salesExecutiveName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Mobile Number" name="mobileNo" id="add_mobileNo">
                                <div id="add-add_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Email" name="email" id="add_email">
                                <div id="add-add_email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Password" name="password" id="add_password">
                                <div id="add-add_password-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Confirm Password<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Confirm Password" name="confirmPassword" id="add_confirmPassword">
                                <div id="add-add_confirmPassword-error" class="invalid-feedback d-none"></div>
                            </div>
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
                        <button type="submit" class="btn btn-primary" id="addFinanceSubmit">Add Finance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add finance -->

    <!-- edit finance -->
    <div class="modal fade" id="edit-finance">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Finance</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editFinanceForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Financer <span class="text-danger ms-1">*</span></label>
                                <select class="form-control select2" id="edit_useraccountId" name="useraccountId">
                                    <option value="">Select Financer</option>
                                    @foreach($useraccountList as $useraccount)
                                        <option value="{{ $useraccount->id }}">{{ $useraccount->accountName }}</option>
                                    @endforeach
                                </select>
                                <div id="edit-edit_useraccountId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Sales Executive <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Sales Executive" name="salesExecutiveName" id="edit_salesExecutiveName">
                                <div id="edit-edit_salesExecutiveName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Mobile Number" name="mobileNo" id="edit_mobileNo">
                                <div id="edit-edit_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Email" name="email" id="edit_email">
                                <div id="edit-edit_email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Password" name="password" id="edit_password">
                                <div id="edit-edit_password-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Confirm Password<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Confirm Password" name="confirmPassword" id="edit_confirmPassword">
                                <div id="edit-edit_confirmPassword-error" class="invalid-feedback d-none"></div>
                            </div>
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
                        <button type="submit" class="btn btn-primary" id="editFinanceSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit finance -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#financeTable')) {
        $('#financeTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#financeTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('main-branch.create-finance.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-finance-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-finance-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'accountName', name: 'accountName' },
            { data: 'salesExecutiveName', name: 'salesExecutiveName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'email', name: 'email' },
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

    $.validator.addMethod(
        "strongPassword",
        function (value, element) {
            return this.optional(element) ||
                /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
        },
        "Password must contain at least 1 uppercase, 1 lowercase, 1 number, 1 special character and minimum 8 characters"
    );

    $.validator.addMethod(
        "simplePassword",
        function (value, element) {
            return this.optional(element) ||
                /^[A-Z][A-Za-z\d@$!%*?&]{3,}$/.test(value);
        },
        "Password must start with a capital letter and be at least 4 characters long"
    );

    // Add finance validation
    $('#addFinanceForm').validate({
        rules: {
            useraccountId: { required: true, },
            salesExecutiveName: { required: true, minlength: 2 },
            email: { required: true, email: true, },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10  },
            password: {
                required: true,
                simplePassword: true
            },
            confirmPassword: {
                required: true,
                equalTo: "#add_password"
            },
        },
        messages: {
            useraccountId: { required: "Please select financer" },
            salesExecutiveName: { required: "Please enter sales executive", minlength: "At least 2 characters" },
            email: { required: "Please enter email", },
            mobileNo: {
                required: "Please enter mobile number",
                digits: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            password: {
                required: "Please enter password",
                simplePassword: "Password must be like Admin"
            },
            confirmPassword: {
                required: "Please enter confirm password",
                equalTo: "Password and confirm password must be same"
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
                url: "{{ route('main-branch.create-finance.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addFinanceSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-finance').modal('hide');
                    form.reset();
                    $('#addFinanceForm').validate().resetForm();
                    $('#addFinanceForm .is-valid, #addFinanceForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Finance added') || alert('Finance added'); }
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
                        window.toastr?.error('Error adding Finance') || alert('Error adding Finance');
                    }
                },
                complete: function(){ $('#addFinanceSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add finance end

     // ============ Edit button - load existing data ============
    $('#financeTable').on('click', '.edit-finance-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/create-finance/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_salesExecutiveName').val(d.salesExecutiveName || '');
            $('#edit_useraccountId').val(d.useraccountId || '');
            $('#edit_mobileNo').val(d.mobileNo || '');
            $('#edit_email').val(d.email || '');

            $('#edit_status').prop('checked', Number(d.status) === 1);


            $('#edit-finance').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit finance Validation & AJAX ==========
    $('#editFinanceForm').validate({
        rules: {
            salesExecutiveName: { required: true, minlength: 2 },
            useraccountId: { required: true },
            email: { required: true, email: true, },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10  },
            password: {
                simplePassword: true
            },
            confirmPassword: {
                equalTo: "#edit_password"
            },
        },
        messages: {
            salesExecutiveName: { required: "Please enter sales executive", minlength: "At least 2 characters" },
            useraccountId: { required: "Please select financer" },
            email: { required: "Please enter email", },
            mobileNo: {
                required: "Please enter mobile number",
                digits: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            password: {
                simplePassword: "Password must be like Admin"
            },
            confirmPassword: {
                equalTo: "Password and confirm password must be same"
            },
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
                url: `/main-branch/create-finance/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editFinanceSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-finance').modal('hide');
                    $('#editFinanceForm')[0].reset();
                    $('#editFinanceForm').validate().resetForm();
                    $('#editFinanceForm .is-valid, #editFinanceForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('finance updated') || alert('finance updated'); }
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
                        window.toastr?.error('Error updating finance') || alert('Error updating finance');
                    }
                },
                complete: function(){ $('#editFinanceSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit finance end

     // ------------- DELETE -------------
    $('#financeTable').on('click', '.delete-finance-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/create-finance/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this finance?",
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
