@extends('layouts.app')
@section('title', 'Branch')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Branch</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-branch"><i
                        class="ti ti-circle-plus me-1"></i>Add Branch</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="branchTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Branch Category</th>
                                <th>Branch Code</th>
                                <th>Branch Name</th>
                                <th>Branch Type</th>
                                <th>Owner Name</th>
                                <th>Mobile No</th>
                                <th>Gmail Id</th>
                                <th>Address 1</th>
                                <th>Address 2</th>
                                <th>GST No</th>
                                <th>Country</th>
                                <th>State</th>
                                <th>District</th>
                                <th>City</th>
                                <th>Area</th>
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

<!-- Add Branch -->
    <div class="modal fade" id="add-branch">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Branch</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addBranchForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch Category <span class="text-danger ms-1">*</span></label>
                                <select class="form-select" id="add_branchCategory" name="branchCategory">
                                    <option value="">Select Branch Category</option>
                                    <option value="Main Branch">Main Branch</option>
                                    <option value="Sub Branch">Sub Branch</option>
                                </select>
                                <div id="add-add_branchCategory-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3mb-3">
                                <label class="form-label">Branch Code <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Branch Code" name="branchCode" id="add_branchCode">
                                <div id="add-add_branchCode-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch Name <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Branch Name" name="branchName" id="add_branchName">
                                <div id="add-add_branchName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch Type <span class="text-danger ms-1">*</span></label>
                                <select class="form-select require-feild" id="add_branchType" name="branchType">
                                    <option value="">Select Branch Type</option>
                                    <option value="Sales">Sales</option>
                                    <option value="WorkShop">WorkShop</option>
                                    <option value="Both">Both</option>
                                </select>
                                <div id="add-add_branchType-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                        <div class="mb-3" style="border: 1px dashed #003399"></div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Select Owner<span class="text-danger ms-1">*</span></label>
                                <select class="form-control select2" id="add_useraccountId" name="useraccountId">
                                    <option value="">Select Owner</option>
                                    @foreach($useraccountList as $useraccount)
                                        <option value="{{ $useraccount->id }}" data-mobile="{{ $useraccount->mobileNo }}">{{ $useraccount->accountName }}</option>
                                    @endforeach
                                </select>
                                <div id="add-add_useraccountId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mobile No<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Mobile No" name="mobileNo" id="add_mobileNo" readonly>
                                <div id="add-add_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Gmail Id<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Gmail Id" name="email" id="add_email">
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
                        <div class="mb-3" style="border: 1px dashed #003399"></div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Address 1 <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Address 1" name="address1" id="add_address1">
                                <div id="add-add_address1-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Address 2 </label>
                                <input type="text" class="form-control" placeholder="Enter Address 2" name="address2" id="add_address2">
                                <div id="add-add_address2-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">GST No</label>
                                <input type="text" class="form-control" placeholder="Enter GST No" name="gstNo" id="add_gstNo">
                                <div id="add-add_gstNo-error" class="invalid-feedback d-none"></div>
                            </div>
                             <!-- Country -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Country</label>
                                <select class="form-select dark-border select2" id="countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                <div id="add-countryId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- State (populated by AJAX) -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <select class="form-select dark-border select2" id="stateId" name="stateId">
                                    <option value="">Select State</option>
                                </select>
                                <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- City -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">District</label>
                                <select class="form-select dark-border select2" name="districtId" id="districtId">
                                    <option value="">Select District</option>
                                </select>
                                <div id="add-districtId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <select class="form-select dark-border select2" name="cityId" id="cityId">
                                    <option value="">Select City</option>
                                </select>
                                <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Area<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Area" name="area" id="add_area">
                                <div id="add-add_area-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addBranchSubmit">Add Branch</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Branch -->

    <!-- edit Branch -->
     <div class="modal fade" id="edit-branch">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Branch</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editBranchForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch Category <span class="text-danger ms-1">*</span></label>
                                <select class="form-select" id="edit_branchCategory" name="branchCategory">
                                    <option value="">Select Branch Category</option>
                                    <option value="Main Branch">Main Branch</option>
                                    <option value="Sub Branch">Sub Branch</option>
                                </select>
                                <div id="edit-edit_branchCategory-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3mb-3">
                                <label class="form-label">Branch Code <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Branch Code" name="branchCode" id="edit_branchCode">
                                <div id="edit-edit_branchCode-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch Name <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Branch Name" name="branchName" id="edit_branchName">
                                <div id="edit-edit_branchName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Branch Type <span class="text-danger ms-1">*</span></label>
                                <select class="form-select require-feild" id="edit_branchType" name="branchType">
                                    <option value="">Select Branch Type</option>
                                    <option value="Sales">Sales</option>
                                    <option value="WorkShop">WorkShop</option>
                                    <option value="Both">Both</option>
                                </select>
                                <div id="edit-edit_branchType-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                        <div class="mb-3" style="border: 1px dashed #003399"></div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Select Owner <span class="text-danger ms-1">*</span></label>
                                <select class="form-control select2" id="edit_useraccountId" name="useraccountId">
                                    <option value="">Select Owner</option>
                                    @foreach($useraccountList as $useraccount)
                                        <option value="{{ $useraccount->id }}" data-mobile="{{ $useraccount->mobileNo }}">{{ $useraccount->accountName }}</option>
                                    @endforeach
                                </select>
                                <div id="edit-edit_useraccountId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mobile No<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Mobile No" name="mobileNo" id="edit_mobileNo" readonly>
                                <div id="edit-edit_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Gmail Id<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Gmail Id" name="email" id="edit_email">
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
                        <div class="mb-3" style="border: 1px dashed #003399"></div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Address 1 <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Address 1" name="address1" id="edit_address1">
                                <div id="edit-edit_address1-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Address 2 </label>
                                <input type="text" class="form-control" placeholder="Enter Address 2" name="address2" id="edit_address2">
                                <div id="edit-edit_address2-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">GST No</label>
                                <input type="text" class="form-control" placeholder="Enter GST No" name="gstNo" id="edit_gstNo">
                                <div id="edit-edit_gstNo-error" class="invalid-feedback d-none"></div>
                            </div>
                             <!-- Country -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Country</label>
                                <select class="form-select dark-border select2" id="edit_countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                <div id="edit-edit_countryId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- State (populated by AJAX) -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <select class="form-select dark-border select2" id="edit_stateId" name="stateId">
                                    <option value="">Select State</option>
                                </select>
                                <div id="edit-edit_stateId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- City -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">District</label>
                                <select class="form-select dark-border select2" name="districtId" id="edit_districtId">
                                    <option value="">Select District</option>
                                </select>
                                <div id="edit-edit_districtId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <select class="form-select dark-border select2" name="cityId" id="edit_cityId">
                                    <option value="">Select City</option>
                                </select>
                                <div id="edit-edit_cityId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Area<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Area" name="area" id="edit_area">
                                <div id="edit-edit_area-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="editBranchSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /edit Branch -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#branchTable')) {
        $('#branchTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#branchTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('create-branch.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-branch-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'branchCategory', name: 'branchCategory' },
            { data: 'branchCode', name: 'branchCode' },
            { data: 'branchName', name: 'branchName' },
            { data: 'branchType', name: 'branchType' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'email', name: 'email' },
            { data: 'address1', name: 'address1' },
            { data: 'address2', name: 'address2' },
            { data: 'gstNo', name: 'gstNo' },
            { data: 'currency_name', name: 'currency_name' },
            { data: 'stateName', name: 'stateName' },
            { data: 'districtName', name: 'districtName' },
            { data: 'cityName', name: 'cityName' },
            { data: 'area', name: 'area' },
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

    function getNameField(obj) { return obj.name ?? obj.stateName ?? obj.cityName ?? ''; }

    $('#add_useraccountId').on('change', function () {
        var mobileNo = $(this).find(':selected').data('mobile');
        $('#add_mobileNo').val(mobileNo);
    });

    $('#edit_useraccountId').on('change', function () {
        var mobileNo = $(this).find(':selected').data('mobile');
        $('#edit_mobileNo').val(mobileNo);
    });

    // country -> states
    $('#countryId').on('change', function(){
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change');
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        $('#districtId').html('<option value="">Select District</option>').trigger('change');
        if (!countryId) { $('#stateId').html('<option value="">Select State</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/states') }}/" + countryId)
            .done(function(states){
                let html = '<option value="">Select State</option>';
                states.forEach(function(s){
                    const code = s.iso2 ?? '';
                    const name = getNameField(s);
                    html += `<option value="${s.id}" data-code="${code}">${name}</option>`;
                });
                $('#stateId').html(html).trigger('change');

            })
            .fail(function(){
                $('#stateId').html('<option value="">Select State</option>').trigger('change');
                console.error('Failed loading states');
            });
    });

    // state -> cities + stateCode
    $('#stateId').on('change', function(){
        const stateId = $(this).val();
        $('#cityId').html('<option value="">Loading…</option>').trigger('change');
        $('#districtId').html('<option value="">Loading…</option>').trigger('change');

        if (!stateId) { $('#cityId').html('<option value="">Select City</option>').trigger('change'); return; }
        if (!stateId) { $('#districtId').html('<option value="">Select District</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function(cities){
                let html = '<option value="">Select City</option>';
                cities.forEach(function(c){ html += `<option value="${c.id}">${getNameField(c)}</option>`; });
                $('#cityId').html(html).trigger('change');
                $('#districtId').html(html).trigger('change');

            })
            .fail(function(){
                $('#cityId').html('<option value="">Select City</option>').trigger('change');
                $('#districtId').html('<option value="">Select District</option>').trigger('change');
                console.error('Failed loading cities');
            });
    });

    $.validator.addMethod(
        "strongPassword",
        function (value, element) {
            return this.optional(element) ||
                /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
        },
        "Password must contain at least 1 uppercase, 1 lowercase, 1 number, 1 special character and minimum 8 characters"
    );

    // Add branch validation
    $('#addBranchForm').validate({
        rules: {
            branchCategory: { required: true },
            branchCode: { required: true },
            branchName: { required: true },
            branchType: { required: true },
            useraccountId: { required: true },
            email: { required: true, email: true, },
            address1: { required: true, },
            countryId: { required: true, },
            stateId: { required: true, },
            districtId: { required: true, },
            cityId: { required: true, },
            area: { required: true, },
            password: {
                required: true,
                strongPassword: true
            },
            confirmPassword: {
                required: true,
                equalTo: "#add_password"
            },
        },
        messages: {
            branchCategory: { required: "Please select branch category", },
            branchCode: { required: "Please enter branch code", },
            branchName: { required: "Please enter branch name", },
            branchType: { required: "Please enter branch type", },
            useraccountId: { required: "Please select owner", },
            email: { required: "Please enter email", },
            address1: { required: "Please enter address", },
            countryId: { required: "Please select country", },
            stateId: { required: "Please select state", },
            districtId: { required: "Please select district", },
            cityId: { required: "Please select city", },
            area: { required: "Please enter area", },
            password: {
                required: "Please enter password",
                strongPassword: "Password must be like Admin@123"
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
                url: "{{ route('create-branch.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addBranchSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-branch').modal('hide');
                    form.reset();
                    $('#addBranchForm').validate().resetForm();
                    $('#addBranchForm .is-valid, #addBranchForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('branch added') || alert('branch added'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {

                            const prefix = form.id === 'addBranchForm' ? 'add' : 'edit';

                            const el = $('#' + prefix + '_' + k);

                            el.addClass('is-invalid');

                            $('#' + prefix + '-' + prefix + '_' + k + '-error')
                                .removeClass('d-none')
                                .text(errs[k][0]);

                        });
                    } else {
                        window.toastr?.error('Error adding branch') || alert('Error adding branch');
                    }
                },
                complete: function(){ $('#addBranchSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add branch end

     // ============ Edit button - load existing data ============
    $('#branchTable').on('click', '.edit-branch-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/create-branch/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_branchCategory').val(d.branchCategory || '');
            $('#edit_branchCode').val(d.branchCode || '');
            $('#edit_branchName').val(d.branchName || '');
            $('#edit_branchType').val(d.branchType || '');
            $('#edit_useraccountId').val(d.useraccountId || '').trigger('change');
            $('#edit_email').val(d.email || '');
            $('#edit_address1').val(d.address1 || '');
            $('#edit_address2').val(d.address2 || '');
            $('#edit_area').val(d.area || '');
            $('#edit_gstNo').val(d.gstNo || '');

            // =========================
            // COUNTRY SET
            // =========================
            $('#edit_countryId').val(d.countryId).trigger('change');

            // =========================
            // LOAD STATES
            // =========================
            $.getJSON("{{ url('/api/states') }}/" + d.countryId)
            .done(function(states){
                let html = '<option value="">Select State</option>';
                states.forEach(function(s){
                    html += `<option value="${s.id}">${s.stateName}</option>`;
                });

                $('#edit_stateId').html(html);
                $('#edit_stateId').val(d.stateId).trigger('change');

                // =========================
                // LOAD DISTRICT + CITY
                // =========================
                $.getJSON("{{ url('/api/cities') }}/" + d.stateId)
                .done(function(cities){
                    let html = '<option value="">Select</option>';
                    cities.forEach(function(c){
                        html += `<option value="${c.id}">${c.cityName}</option>`;
                    });

                    $('#edit_districtId').html(html);
                    $('#edit_cityId').html(html);

                    $('#edit_districtId').val(d.districtId).trigger('change');
                    $('#edit_cityId').val(d.cityId).trigger('change');
                });

            });

            $('#edit-branch').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit branch Validation & AJAX ==========
    $('#editBranchForm').validate({
         rules: {
            branchCategory: { required: true },
            branchCode: { required: true },
            branchName: { required: true },
            branchType: { required: true },
            useraccountId: { required: true },
            email: { required: true, email: true, },
            address1: { required: true, },
            countryId: { required: true, },
            stateId: { required: true, },
            districtId: { required: true, },
            cityId: { required: true, },
            area: { required: true, },
            password: {
                strongPassword: true
            },
            confirmPassword: {
                equalTo: "#edit_password"
            },
        },
        messages: {
            branchCategory: { required: "Please select branch category", },
            branchCode: { required: "Please enter branch code", },
            branchName: { required: "Please enter branch name", },
            branchType: { required: "Please enter branch type", },
            useraccountId: { required: "Please select owner", },
            email: { required: "Please enter email", },
            address1: { required: "Please enter address", },
            countryId: { required: "Please select country", },
            stateId: { required: "Please select state", },
            districtId: { required: "Please select district", },
            cityId: { required: "Please select city", },
            area: { required: "Please enter area", },
            password: {
                strongPassword: "Password must be like Admin@123"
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
                url: `/create-branch/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editBranchSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-branch').modal('hide');
                    $('#editBranchForm')[0].reset();
                    $('#editBranchForm').validate().resetForm();
                    $('#editBranchForm .is-valid, #editBranchForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('branch updated') || alert('branch updated'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {

                            const prefix = form.id === 'addBranchForm' ? 'add' : 'edit';

                            const el = $('#' + prefix + '_' + k);

                            el.addClass('is-invalid');

                            $('#' + prefix + '-' + prefix + '_' + k + '-error')
                                .removeClass('d-none')
                                .text(errs[k][0]);

                        });
                    } else {
                        window.toastr?.error('Error updating branch') || alert('Error updating branch');
                    }
                },
                complete: function(){ $('#editBranchSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit branch end


}); // end ready
</script>
@endpush
