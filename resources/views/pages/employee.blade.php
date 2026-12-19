@extends('layouts.app')
@section('title', 'Create Employee')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Create Employee</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-employee"><i
                        class="ti ti-circle-plus me-1"></i>Add Employee</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="employeeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Type of Department</th>
                                <th>Branch</th>
                                <th>Role</th>
                                <th>Employee Name</th>
                                <th>Mobile No</th>
                                <th>Alternate No</th>
                                <th>Email</th>
                                <th>Joining Date</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Created Type</th>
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

<!-- Add Employee -->
    <div class="modal fade" id="add-employee">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Employee</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addEmployeeForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Type of Department<span class="text-danger ms-1">*</span></label>
                                <select class="form-select require-feild" id="add_departmentType" name="departmentType">
                                    <option value="">Select Department</option>
                                    <option value="Sales">Sales</option>
                                    <option value="WorkShop">WorkShop</option>
                                    <option value="HRMS">HRMS</option>
                                </select>
                                <div id="add-add_departmentType-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch</label>
                                <select class="form-select dark-border" id="add_branchId" name="branchId">
                                    <option value="0">{{ $usercompany->companyName }}</option>
                                </select>
                                <div id="add-add_branchId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select dark-border" id="add_roleId" name="roleId">
                                    <option value="">Select Role</option>
                                </select>
                                <div id="add-add_roleId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Employee Name <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Employee Name" name="name" id="add_name">
                                <div id="add-add_name-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Mobile Number" name="mobileNo" id="add_mobileNo">
                                <div id="add-add_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Alternate Number<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Alternate Number" name="alternateNumber" id="add_alternateNumber">
                                <div id="add-add_alternateNumber-error" class="invalid-feedback d-none"></div>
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
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Joining Date<span class="text-danger ms-1">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" placeholder="Select Date"
                                        name="joiningDate" id="add_joiningDate" autocomplete="off">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="add-add_joiningDate-error" class="invalid-feedback d-none"></div>
                            </div>

                            @php
                                $docs = [
                                    'aadharCard'    => 'Aadhar Card',
                                    'panCard'       => 'PAN Card',
                                    'bankPassbook'  => 'Bank Passbook',
                                    'resume'        => 'Resume',
                                    'employeePhoto' => 'Employee Photo',
                                ];
                            @endphp
                            @foreach($docs as $key => $label)
                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ $label }}</label>
                                <input type="file" class="form-control doc-input" name="{{ $key }}" id="add_{{ $key }}"
                                    data-preview="#add_{{ $key }}_preview"
                                    accept="{{ $key === 'employeePhoto' ? 'image/jpeg,image/png' : 'image/jpeg,image/png,application/pdf' }}">
                                <div id="add_{{ $key }}_preview" class="doc-preview mt-2"></div>
                                <div id="add-add_{{ $key }}-error" class="invalid-feedback d-none"></div>
                            </div>
                            @endforeach

                            <div class="col-md-12 mb-3">
                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                    <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                    <input type="checkbox" id="status-add" name="status" class="check" checked>
                                    <label for="status-add" class="checktoggle"></label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3 d-none" id="add_reasonBox">
                                <label class="form-label">Reason<span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" rows="2" name="reason" id="add_reason" placeholder="Enter reason"></textarea>
                                <div id="add-add_reason-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3 d-none" id="add_leftDateBox">
                                <label class="form-label">Left Date<span class="text-danger ms-1">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" placeholder="Select Date"
                                        name="leftDate" id="add_leftDate" autocomplete="off">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="add-add_leftDate-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addEmployeeSubmit">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Employee -->

    <!-- edit employee -->
    <div class="modal fade" id="edit-employee">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Employee</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editEmployeeForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Type of Department<span class="text-danger ms-1">*</span></label>
                                <select class="form-select require-feild" id="edit_departmentType" name="departmentType" disabled>
                                    <option value="">Select Department</option>
                                    <option value="Sales">Sales</option>
                                    <option value="WorkShop">WorkShop</option>
                                    <option value="HRMS">HRMS</option>
                                </select>
                                <div id="edit-edit_departmentType-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch</label>
                                <select class="form-select dark-border" id="edit_branchId" name="branchId" disabled>
                                    <option value="0">{{ $usercompany->companyName }}</option>
                                </select>
                                <div id="edit-edit_branchId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select dark-border" id="edit_roleId" name="roleId" disabled>
                                    <option value="">Select Role</option>
                                </select>
                                <div id="edit-edit_roleId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Employee Name <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Employee Name" name="name" id="edit_name">
                                <div id="edit-edit_name-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Mobile Number" name="mobileNo" id="edit_mobileNo">
                                <div id="edit-edit_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Alternate Number<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Alternate Number" name="alternateNumber" id="edit_alternateNumber">
                                <div id="edit-edit_alternateNumber-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Email" name="email" id="edit_email">
                                <div id="edit-edit_email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password</label>
                                <input type="text" class="form-control" placeholder="Leave blank to keep current password" name="password" id="edit_password">
                                <div id="edit-edit_password-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="text" class="form-control" placeholder="Re-enter new password" name="confirmPassword" id="edit_confirmPassword">
                                <div id="edit-edit_confirmPassword-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Joining Date<span class="text-danger ms-1">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" placeholder="Select Date"
                                        name="joiningDate" id="edit_joiningDate" autocomplete="off">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="edit-edit_joiningDate-error" class="invalid-feedback d-none"></div>
                            </div>

                            @foreach($docs as $key => $label)
                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ $label }}</label>
                                <input type="file" class="form-control doc-input" name="{{ $key }}" id="edit_{{ $key }}"
                                    data-preview="#edit_{{ $key }}_preview"
                                    accept="{{ $key === 'employeePhoto' ? 'image/jpeg,image/png' : 'image/jpeg,image/png,application/pdf' }}">
                                <div id="edit_{{ $key }}_preview" class="doc-preview mt-2"></div>
                                <div id="edit-edit_{{ $key }}-error" class="invalid-feedback d-none"></div>
                            </div>
                            @endforeach

                            <div class="col-md-12 mb-3">
                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                    <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                    <input type="checkbox" id="edit_status" name="status" class="check">
                                    <label for="edit_status" class="checktoggle"></label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3 d-none" id="edit_reasonBox">
                                <label class="form-label">Reason<span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" rows="2" name="reason" id="edit_reason" placeholder="Enter reason"></textarea>
                                <div id="edit-edit_reason-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3 d-none" id="edit_leftDateBox">
                                <label class="form-label">Left Date<span class="text-danger ms-1">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker" placeholder="Select Date"
                                        name="leftDate" id="edit_leftDate" autocomplete="off">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="edit-edit_leftDate-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="editEmployeeSubmit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit employee -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#employeeTable')) {
        $('#employeeTable').DataTable().destroy();
    }

    // DataTable
    const table = $('#employeeTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('create-employee.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-employee-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-employee">
                        <i data-feather="edit"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'departmentType', name: 'departmentType' },
            {
                data: 'branchName',
                name: 'branchName',
            },
            { data: 'roleName', name: 'roleName' },
            { data: 'name', name: 'name' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'alternateNumber', name: 'alternateNumber' },
            { data: 'email', name: 'email' },
            { data: 'joiningDate', name: 'joiningDate' },
            { data: 'status', name: 'status', className:'text-center',
                render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>` },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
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

    // ================= Status toggle -> reason + left date =================
    function toggleStatusFields(prefix) {   // prefix: 'add' | 'edit'
        const active = prefix === 'add' ? $('#status-add').is(':checked') : $('#edit_status').is(':checked');
        $(`#${prefix}_reasonBox, #${prefix}_leftDateBox`).toggleClass('d-none', active);
        if (active) {
            $(`#${prefix}_reason, #${prefix}_leftDate`).val('').removeClass('is-invalid is-valid');
            $(`#${prefix}-${prefix}_reason-error, #${prefix}-${prefix}_leftDate-error`).addClass('d-none').text('');
        }
    }
    $('#status-add').on('change', () => toggleStatusFields('add'));
    $('#edit_status').on('change', () => toggleStatusFields('edit'));

    function formatDate(dateStr) {
        if (!dateStr) return '';
        var date  = String(dateStr).split(' ')[0].split('T')[0];
        var parts = date.split('-');
        if (parts.length === 3 && parts[0].length === 4) {
            return parts[2] + '-' + parts[1] + '-' + parts[0];
        }
        return dateStr;
    }

    // ================= Document preview =================
    const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB

    function renderPreview(container, url, isPdf, label) {
        const $c = $(container).empty();
        if (!url) return;
        if (isPdf) {
            $c.html(`
            <a href="${url}" target="_blank" class="d-inline-flex align-items-center border rounded p-2 text-decoration-none">
                <i class="ti ti-file-type-pdf fs-24 text-danger me-2"></i>
                <span class="small">${label || 'View PDF'}</span>
            </a>`);
        } else {
            $c.html(`
            <a href="${url}" target="_blank">
                <img src="${url}" alt="preview" class="border rounded" style="max-height:90px;max-width:100%;object-fit:cover;">
            </a>`);
        }
    }

    // naya file select hone par preview
    $(document).on('change', '.doc-input', function () {
        const file = this.files[0];
        const target = $(this).data('preview');

        if (!file) { $(target).empty(); return; }

        if (file.size > MAX_FILE_SIZE) {
            window.toastr?.error('File size must be less than 2MB');
            this.value = '';
            $(target).empty();
            return;
        }

        const isPdf = file.type === 'application/pdf';
        renderPreview(target, URL.createObjectURL(file), isPdf, file.name);
    });

    function clearAllPreviews(formSel) {
        $(`${formSel} .doc-preview`).empty();
    }

    // ============= ADD MODAL: department change -> load branch + role =============
    $('#add_departmentType').on('change', function(){
        const departmentType = $(this).val();
        $('#add_branchId').html('<option value="0">{{ $usercompany->companyName }}</option>').trigger('change');
        $('#add_roleId').html('<option value="">Loading…</option>').trigger('change');

        $.getJSON("{{ url('/create-branch/get-department-list') }}/" + departmentType)
            .done(function(branchs){
                let html = '<option value="0">{{ $usercompany->companyName }}</option>';
                branchs.forEach(function(b){ html += `<option value="${b.id}">${b.branchName}</option>`; });
                $('#add_branchId').html(html).trigger('change');

            })
            .fail(function(){
                $('#add_branchId').html('<option value="0">{{ $usercompany->companyName }}</option>').trigger('change');
                console.error('Failed loading branch');
            });

        // role
        $.getJSON("{{ url('/role/get-department-list') }}/" + departmentType)
            .done(function(roles){
                let html = '<option value="">Select Role</option>';
                roles.forEach(function(r){ html += `<option value="${r.id}">${r.roleName}</option>`; });
                $('#add_roleId').html(html).trigger('change');

            })
            .fail(function(){
                $('#add_roleId').html('<option value="">Select Role</option>').trigger('change');
                console.error('Failed loading role');
            });
    });

    function getNameField(obj) { return obj.name ?? obj.stateName ?? obj.cityName ?? ''; }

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

    // File type check: sirf jpg, jpeg, png, gif, webp, pdf
    $.validator.addMethod("fileTypeOnly", function (value, element) {
        if (!element.files || !element.files.length) return true; // optional
        var allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
        var ext = element.files[0].name.split('.').pop().toLowerCase();
        return allowed.indexOf(ext) !== -1;
    }, "Only image (jpg, png, gif, webp) or PDF files are allowed");

    // ============================================================
    // ADD EMPLOYEE VALIDATION
    // ============================================================
    $('#addEmployeeForm').validate({
        rules: {
            name: { required: true },
            email: { required: true, email: true, },
            departmentType: { required: true, },
            branchId: { required: true, },
            roleId: { required: true, },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10  },
            alternateNumber: { number: true, minlength: 10, maxlength: 10  },
            joiningDate: { required: true },
            reason: { required: function(){ return !$('#status-add').is(':checked'); } },
            leftDate: { required: function(){ return !$('#status-add').is(':checked'); } },
            aadharCard:    { fileTypeOnly: true },
            panCard:       { fileTypeOnly: true },
            bankPassbook:  { fileTypeOnly: true },
            resume:        { fileTypeOnly: true },
            employeePhoto: { fileTypeOnly: true },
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
            name: { required: "Please enter name", },
            email: { required: "Please enter email", },
            departmentType: { required: "Please select department", },
            branchId: { required: "Please select branch", },
            roleId: { required: "Please select role", },
            mobileNo: {
                required: "Please enter mobile number",
                digits: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            alternateNumber: {
                digits: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            joiningDate: { required: "Please select joining date" },
            reason: { required: "Please enter reason" },
            leftDate: { required: "Please select left date" },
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
                url: "{{ route('create-employee.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addEmployeeSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-employee').modal('hide');
                    form.reset();
                    clearAllPreviews('#addEmployeeForm');
                    $('#status-add').prop('checked', true);
                    toggleStatusFields('add');

                    $('#addEmployeeForm').validate().resetForm();
                    $('#addEmployeeForm .is-valid, #addEmployeeForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('employee added') || alert('employee added'); }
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
                        window.toastr?.error('Error adding employee') || alert('Error adding employee');
                    }
                },
                complete: function(){ $('#addEmployeeSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add employee end


    // ============================================================
    // EDIT EMPLOYEE — open modal -> fetch data -> fill & disable
    // ============================================================
    $(document).on('click', '.edit-employee-btn', function(e){
        e.preventDefault();
        const encId = $(this).data('id');

        // reset form + validation state before loading fresh data
        $('#editEmployeeForm')[0].reset();
        $('#editEmployeeForm').validate().resetForm();
        $('#editEmployeeForm .is-valid, #editEmployeeForm .is-invalid').removeClass('is-valid is-invalid');

        $.ajax({
            url: "{{ url('/create-employee/edit') }}/" + encId,
            method: 'GET',
            success: function(res){
                if (!res || !res.data) {
                    window.toastr?.error('Unable to load employee') || alert('Unable to load employee');
                    return;
                }
                const emp = res.data;

                $('#edit_id').val(encId);
                $('#edit_name').val(emp.name);
                $('#edit_mobileNo').val(emp.mobileNo);
                $('#edit_alternateNumber').val(emp.alternateNumber);
                $('#edit_email').val(emp.email);
                $('#edit_password').val('');
                $('#edit_confirmPassword').val('');

                // Department — set value only (field is already disabled in HTML)
                $('#edit_departmentType').val(emp.departmentType);

                // Branch — populate correct list, set value (already disabled)
                let branchHtml = '<option value="0">{{ $usercompany->companyName }}</option>';
                (res.branches || []).forEach(function(b){
                    branchHtml += `<option value="${b.id}">${b.branchName}</option>`;
                });
                $('#edit_branchId').html(branchHtml).val(emp.branchId);

                // Role — populate correct list, set value (already disabled)
                let roleHtml = '<option value="">Select Role</option>';
                (res.roles || []).forEach(function(r){
                    roleHtml += `<option value="${r.id}">${r.roleName}</option>`;
                });
                $('#edit_roleId').html(roleHtml).val(emp.roleId);

                $('#edit_joiningDate').val(formatDate(emp.joiningDate));
                $('#edit_leftDate').val(formatDate(emp.leftDate));
                $('#edit_reason').val(emp.reason || '');
                $('#edit_status').prop('checked', Number(emp.status) === 1);
                toggleStatusFields('edit');
                // toggleStatusFields active hone par reason/left date clear karta hai,
                // isliye deactive ho to dobara set karo
                if (Number(emp.status) !== 1) {
                    $('#edit_reason').val(emp.reason || '');
                    $('#edit_leftDate').val(formatDate(emp.leftDate));
                }

                // existing documents ka preview
                const files = res.files || {};
                Object.keys(files).forEach(function (key) {
                    const url = files[key];
                    if (url) {
                        const isPdf = url.toLowerCase().split('?')[0].endsWith('.pdf');
                        renderPreview(`#edit_${key}_preview`, url, isPdf, 'View current file');
                    }
                });

            },
            error: function(){
                window.toastr?.error('Unable to load employee') || alert('Unable to load employee');
            }
        });
    });

    // ============================================================
    // EDIT EMPLOYEE VALIDATION
    // ============================================================
    $('#editEmployeeForm').validate({
        ignore: [], // ensures disabled fields don't break validation flow
        rules: {
            name: { required: true },
            email: { required: true, email: true },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10 },
            alternateNumber: { number: true, minlength: 10, maxlength: 10 },
            joiningDate: { required: true },
            reason: { required: function(){ return !$('#edit_status').is(':checked'); } },
            leftDate: { required: function(){ return !$('#edit_status').is(':checked'); } },
            aadharCard:    { fileTypeOnly: true },
            panCard:       { fileTypeOnly: true },
            bankPassbook:  { fileTypeOnly: true },
            resume:        { fileTypeOnly: true },
            employeePhoto: { fileTypeOnly: true },
            password: { simplePassword: true }, // optional on edit
            confirmPassword: { equalTo: "#edit_password" },
        },
        messages: {
            name: { required: "Please enter name" },
            email: { required: "Please enter email" },
            mobileNo: {
                required: "Please enter mobile number",
                number: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            alternateNumber: {
                number: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            joiningDate: { required: "Please select joining date" },
            reason: { required: "Please enter reason" },
            leftDate: { required: "Please select left date" },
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
                error.insertAfter(element);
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
            const encId = $('#edit_id').val();

            fd.set('status', $('#edit_status').is(':checked') ? 1 : 0);

            $.ajax({
                url: "{{ url('/create-employee/update') }}/" + encId,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editEmployeeSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-employee').modal('hide');
                    form.reset();
                    $('#editEmployeeForm').validate().resetForm();
                    $('#editEmployeeForm .is-valid, #editEmployeeForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('employee updated') || alert('employee updated'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`#edit_${k}`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#edit-edit_${k}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error updating employee') || alert('Error updating employee');
                    }
                },
                complete: function(){ $('#editEmployeeSubmit').prop('disabled', false); }
            });
        } // submitHandler
    }); // edit employee end

    // Modal close hote hi form reset (next open ke liye clean state)
    $('#edit-employee').on('hidden.bs.modal', function(){
        $('#editEmployeeForm')[0].reset();
        clearAllPreviews('#editEmployeeForm');
        $('#editEmployeeForm .is-valid, #editEmployeeForm .is-invalid').removeClass('is-valid is-invalid');
    });

}); // end ready
</script>
@endpush