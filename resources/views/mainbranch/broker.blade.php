@extends('mainbranch.layouts.app')
@section('title', 'Create Broker')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Create Broker</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-broker"><i
                        class="ti ti-circle-plus me-1"></i>Add Broker</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="brokerTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Broker Name</th>
                                <th>Mobile No</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>Address</th>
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

<!-- Add Broker -->
    <div class="modal fade" id="add-broker">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Broker</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addBrokerForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3mb-3">
                                <label class="form-label">Broker Name <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Broker Name" name="brokerName" id="add_brokerName">
                                <div id="add-add_brokerName-error" class="invalid-feedback d-none"></div>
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
                                <label class="form-label">City<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter City" name="city" id="add_city">
                                <div id="add-add_city-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Address" name="address" id="add_address">
                                <div id="add-add_address-error" class="invalid-feedback d-none"></div>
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
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addBrokerSubmit">Add Broker</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add broker -->

    <!-- edit broker -->
    <div class="modal fade" id="edit-broker">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Broker</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editBrokerForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3mb-3">
                                <label class="form-label">Broker Name <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Broker Name" name="brokerName" id="edit_brokerName">
                                <div id="edit-edit_brokerName-error" class="invalid-feedback d-none"></div>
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
                                <label class="form-label">City<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter City" name="city" id="edit_city">
                                <div id="edit-edit_city-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Address" name="address" id="edit_address">
                                <div id="edit-edit_address-error" class="invalid-feedback d-none"></div>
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
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="editBrokerSubmit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit broker -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });


    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#brokerTable')) {
        $('#brokerTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#brokerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('main-branch.create-broker.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-broker-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'brokerName', name: 'brokerName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'email', name: 'email' },
            { data: 'city', name: 'city' },
            { data: 'address', name: 'address' },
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

    // Add broker validation
    $('#addBrokerForm').validate({
        rules: {
            brokerName: { required: true },
            email: { required: true, email: true, },
            city: { required: true, },
            address: { required: true, },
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
            brokerName: { required: "Please enter broker name", },
            email: { required: "Please enter email", },
            city: { required: "Please enter city", },
            address: { required: "Please enter address", },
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

            $.ajax({
                url: "{{ route('main-branch.create-broker.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addBrokerSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-broker').modal('hide');
                    form.reset();
                    $('#addBrokerForm').validate().resetForm();
                    $('#addBrokerForm .is-valid, #addBrokerForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('broker added') || alert('broker added'); }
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
                        window.toastr?.error('Error adding broker') || alert('Error adding broker');
                    }
                },
                complete: function(){ $('#addBrokerSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add broker end

    // ============ Edit button - load existing data ============
    $('#brokerTable').on('click', '.edit-broker-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/create-broker/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_brokerName').val(d.brokerName || '');
            $('#edit_mobileNo').val(d.mobileNo || '');
            $('#edit_email').val(d.email || '');
            $('#edit_address').val(d.address || '');
            $('#edit_city').val(d.city || '');

            $('#edit-broker').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit broker Validation & AJAX ==========
    $('#editBrokerForm').validate({
        rules: {
            brokerName: { required: true },
            email: { required: true, email: true, },
            city: { required: true, },
            address: { required: true, },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10  },
            password: {
                simplePassword: true
            },
            confirmPassword: {
                equalTo: "#edit_password"
            },
        },
        messages: {
            brokerName: { required: "Please enter broker name", },
            email: { required: "Please enter email", },
            city: { required: "Please enter city", },
            address: { required: "Please enter address", },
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
                url: `/main-branch/create-broker/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editBrokerSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-broker').modal('hide');
                    $('#editBrokerForm')[0].reset();
                    $('#editBrokerForm').validate().resetForm();
                    $('#editBrokerForm .is-valid, #editBrokerForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('broker updated') || alert('broker updated'); }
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
                        window.toastr?.error('Error updating broker') || alert('Error updating broker');
                    }
                },
                complete: function(){ $('#editbrokerSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit broker end



}); // end ready
</script>
@endpush
