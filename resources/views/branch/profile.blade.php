@extends('branch.layouts.app')

@section('title', 'Profile')

<style>
.password-strength .progress { background-color: #e9ecef; border-radius: 4px; }
.password-strength .progress-bar { border-radius: 4px; transition: width 0.3s ease; }
.password-requirements ul { list-style: none; padding-left: 0; }
.password-requirements li { margin-bottom: 5px; display: flex; align-items: center; }
.password-requirements li.invalid { color: #dc3545; }
.password-requirements li.invalid i { color: #dc3545; }
.password-requirements li.valid i { color: #198754; }
.card { border: 1px solid #e0e0e0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.card-header { background-color: #f8f9fa; border-bottom: 1px solid #e0e0e0; padding: 1rem 1.25rem; }
.card-title { color: #333; font-weight: 600; }
.input-group .btn-outline-secondary { border-color: #ced4da; border-left: none; }
.input-group .btn-outline-secondary:hover { background-color: #f8f9fa; }
.is-valid { border-color: #198754 !important; }
.is-invalid { border-color: #dc3545 !important; }
</style>

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Profile</h4>
            </div>
        </div>

        <div class="card">
            <div class="card-body profile-body">
                <form id="branchProfileForm" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Logo Upload -->
                    <h5 class="mb-2 section-title"><i class="ti ti-photo text-primary me-1"></i>Branch Logo</h5>
                    <div class="profile-pic-upload image-field mb-4">
                        <div class="profile-pic p-2">
                            <img id="previewImg"
                                src="{{ $branch->logoImages ? asset('branch_logo/'.$branch->logoImages) : asset('company_logo/default.jpg') }}"
                                class="object-fit-contain h-100 rounded-1" alt="branch logo">

                            <button type="button" class="close rounded-1" id="removeImgBtn">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="mb-3">
                            <div class="image-upload mb-0 d-inline-flex">
                                <input type="file" id="imageInput" name="logoImages" accept="image/png, image/jpeg" hidden>
                                <button type="button" class="btn btn-primary fs-13" id="uploadBtn">Change Image</button>
                            </div>
                            <p class="mt-2">
                                Upload an image below 2 MB, Accepted File format JPG, PNG
                            </p>
                        </div>
                    </div>

                    <h5 class="mb-2 section-title"><i class="ti ti-building-store text-primary me-1"></i>Basic Information</h5>
                    <div class="row">
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Branch Code</label>
                                <input type="text" class="form-control" name="branchCode" id="branchCode" value="{{ $branch->branchCode }}" readonly>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="branchName" id="branchName" value="{{ $branch->branchName }}">
                                <div id="branchNameError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Branch Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="branchType" name="branchType">
                                    <option value="">Select Branch Type</option>
                                    <option value="Sales" {{ $branch->branchType == 'Sales' ? 'selected' : '' }}>Sales</option>
                                    <option value="WorkShop" {{ $branch->branchType == 'WorkShop' ? 'selected' : '' }}>WorkShop</option>
                                    <option value="Both" {{ $branch->branchType == 'Both' ? 'selected' : '' }}>Both</option>
                                </select>
                                <div id="branchTypeError" class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Address 1 <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="address1" id="address1" value="{{ $branch->address1 }}">
                                <div id="address1Error" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Address 2</label>
                                <input type="text" class="form-control" name="address2" id="address2" value="{{ $branch->address2 }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">GST No</label>
                                <input type="text" class="form-control" name="gstNo" id="gstNo" value="{{ $branch->gstNo }}">
                            </div>
                        </div>
                       <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">CIN</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="CIN" name="cin" value="{{ $branch->cin }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Area <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="area" id="area" value="{{ $branch->area }}">
                                <div id="areaError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Pin Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="pinCode" id="pinCode" 
                                    value="{{ $branch->pinCode }}" maxlength="6" inputmode="numeric">
                                <div id="pinCodeError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="mobileNo" id="mobileNo" 
                                    value="{{ $branch->mobileNo }}" maxlength="10" inputmode="numeric">
                                <div id="mobileNoError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Phone No</label>
                                <input type="text" class="form-control" name="phoneNo" id="phoneNo" 
                                    value="{{ $branch->phoneNo }}" maxlength="15" inputmode="numeric">
                                <div id="phoneNoError" class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Country</label>
                                <select class="form-select dark-border" id="countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}" {{ $country->id == $branch->countryId ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="countryIdError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">State</label>
                                <select class="form-select dark-border" id="stateId" name="stateId">
                                    <option value="">Select State</option>
                                </select>
                                <div id="stateIdError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">District</label>
                                <select class="form-select dark-border" id="districtId" name="districtId">
                                    <option value="">Select District</option>
                                </select>
                                <div id="districtIdError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">City</label>
                                <select class="form-select dark-border" id="cityId" name="cityId">
                                    <option value="">Select City</option>
                                </select>
                                <div id="cityIdError" class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <h5 class="mt-3 mb-2 section-title"><i class="ti ti-credit-card text-primary me-1"></i>Payment Details</h5>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Account Holder Name</label>
                                <input type="text" class="form-control" placeholder="Account Holder Name" name="accountHolderName" id="accountHolderName" value="{{ $branch->accountHolderName }}">
                                <div id="accountHolderNameError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Bank Name</label>
                                <input type="text" class="form-control" placeholder="Bank Name" name="bankName" id="bankName" value="{{ $branch->bankName }}">
                                <div id="bankNameError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Account Number</label>
                                <input type="text" class="form-control" placeholder="Account Number" name="accountNumber" id="accountNumber" value="{{ $branch->accountNumber }}">
                                <div id="accountNumberError" class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">IFSC Code</label>
                                <input type="text" class="form-control" placeholder="IFSC Code" name="ifscCode" id="ifscCode" value="{{ $branch->ifscCode }}">
                                <div id="ifscCodeError" class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 d-flex justify-content-end">
                            <a href="javascript:void(0);" class="btn btn-secondary me-2 shadow-none">Cancel</a>
                            <button type="submit" class="btn btn-primary shadow-none">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="ti ti-lock text-primary me-2"></i>Change Password
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="changePasswordForm" method="POST" action="{{ route('branch.profile.change-password') }}">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 col-sm-12">
                                    <label class="form-label fw-bold">Current Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="current_password" id="current_password"
                                            placeholder="Enter current password" autocomplete="current-password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#current_password">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>
                                    <div id="current_password_error" class="text-danger mt-1 small"></div>
                                </div>

                                <div class="col-lg-4 col-sm-12">
                                    <label class="form-label fw-bold">New Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="new_password" id="new_password"
                                            placeholder="Enter new password" autocomplete="new-password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#new_password">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>
                                    <div class="password-strength mt-2">
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        <small class="text-muted" id="password-strength-text">Password strength</small>
                                    </div>
                                    <div id="new_password_error" class="text-danger mt-1 small"></div>
                                </div>

                                <div class="col-lg-4 col-sm-12">
                                    <label class="form-label fw-bold">Confirm New Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="new_password_confirmation" id="new_password_confirmation"
                                            placeholder="Confirm new password" autocomplete="new-password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#new_password_confirmation">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>
                                    <div id="new_password_confirmation_error" class="text-danger mt-1 small"></div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="showPasswordRules">
                                    <label class="form-check-label small" for="showPasswordRules">Show password requirements</label>
                                </div>
                                <button type="submit" class="btn btn-primary shadow-none" id="changePasswordBtn">
                                    <i class="ti ti-key me-1"></i>Change Password
                                </button>
                            </div>

                            <div class="password-requirements mt-3 p-3 bg-light rounded d-none" id="passwordRules">
                                <h6 class="mb-2 fw-bold">Password must contain:</h6>
                                <ul class="mb-0 small">
                                    <li class="requirement length"><i class="ti ti-circle-check text-success me-1"></i>At least 8 characters</li>
                                    <li class="requirement uppercase"><i class="ti ti-circle-check text-success me-1"></i>One uppercase letter</li>
                                    <li class="requirement lowercase"><i class="ti ti-circle-check text-success me-1"></i>One lowercase letter</li>
                                    <li class="requirement number"><i class="ti ti-circle-check text-success me-1"></i>One number</li>
                                    <li class="requirement special"><i class="ti ti-circle-check text-success me-1"></i>One special character</li>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    const branch = @json($branch);

    function loadStates(countryId, selectedStateId = null) {
        if (!countryId) return;
        $.get("{{ url('/api/states') }}/" + countryId, function(states) {
            let html = '<option value="">Select State</option>';
            states.forEach(s => {
                html += `<option value="${s.id}" ${selectedStateId == s.id ? 'selected' : ''}>${s.stateName}</option>`;
            });
            $('#stateId').html(html);
        });
    }

    function loadCities(stateId, selectedDistrictId = null, selectedCityId = null) {
        if (!stateId) return;
        $.get("{{ url('/api/cities') }}/" + stateId, function(cities) {
            let html = '<option value="">Select</option>';
            cities.forEach(c => {
                html += `<option value="${c.id}">${c.cityName}</option>`;
            });
            $('#districtId').html(html).val(selectedDistrictId);
            $('#cityId').html(html).val(selectedCityId);
        });
    }

    // Pre-fill on load
    if (branch.countryId) {
        loadStates(branch.countryId, branch.stateId);
        setTimeout(() => loadCities(branch.stateId, branch.districtId, branch.cityId), 500);
    }

    $('#countryId').change(function() {
        loadStates($(this).val());
        $('#districtId, #cityId').html('<option value="">Select</option>');
    });

    $('#stateId').change(function() {
        loadCities($(this).val());
    });

    // ---- Logo Upload Handling (same as Edit Company) ----
    $('#uploadBtn').click(function() {
        $('#imageInput').click();
    });

    $('#imageInput').on('change', function(event) {
        const file = event.target.files[0];
        if (!file) return;

        const validTypes = ['image/jpeg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            alert("Only JPG and PNG files are allowed!");
            $(this).val('');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert("File size must be less than 2MB!");
            $(this).val('');
            return;
        }

        let reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $('#removeImgBtn').click(function() {
        const defaultImage = "{{ asset('company_logo/default.jpg') }}";
        $('#previewImg').attr('src', defaultImage);
        $('#imageInput').val('');
    });

    // Branch profile validation + submit
    $('#branchProfileForm').validate({
        rules: {
            branchName: { required: true },
            branchType: { required: true },
            address1: { required: true },
            area: { required: true },
            pinCode: { required: true, digits: true, minlength: 6, maxlength: 6 },
            mobileNo: { required: true, digits: true, minlength: 10, maxlength: 10 },
            phoneNo: { digits: true, minlength: 6, maxlength: 15 },
            countryId: { required: true },
            stateId: { required: true },
            districtId: { required: true },
            cityId: { required: true },
        },
        messages: {
            branchName: { required: 'Enter Branch Name' },
            branchType: { required: 'Select Branch Type' },
            address1: { required: 'Enter Address' },
            area: { required: 'Enter Area' },
            pinCode: { 
                required: 'Enter Pin Code', 
                digits: 'Only numbers allowed', 
                minlength: 'Pin Code must be 6 digits', 
                maxlength: 'Pin Code must be 6 digits' 
            },
            mobileNo: { 
                required: 'Enter Mobile Number', 
                digits: 'Only numbers allowed', 
                minlength: 'Mobile Number must be 10 digits', 
                maxlength: 'Mobile Number must be 10 digits' 
            },
            phoneNo: { 
                digits: 'Only numbers allowed', 
                minlength: 'Phone Number must be at least 6 digits', 
                maxlength: 'Phone Number cannot exceed 15 digits' 
            },
            countryId: { required: 'Select Country' },
            stateId: { required: 'Select State' },
            districtId: { required: 'Select District' },
            cityId: { required: 'Select City' },
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function(el) { $(el).addClass('is-invalid'); },
        unhighlight: function(el) { $(el).removeClass('is-invalid').addClass('is-valid'); },
        submitHandler: function(form) {
            const formData = new FormData(form);
            $.ajax({
                url: "{{ route('branch.profile.update') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                success: function(res) {
                    toastr.success(res.message);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k) {
                            $(`#${k}`).addClass('is-invalid');
                            $(`#${k}Error`).text(errs[k][0]);
                        });
                    }
                    toastr.error('Update failed');
                }
            });
            return false;
        }
    });

    // Password toggle
    $(document).on('click', '.toggle-password', function() {
        const target = $(this).data('target');
        const input = $(target);
        const icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('ti-eye').addClass('ti-eye-off');
        } else {
            input.attr('type', 'password');
            icon.removeClass('ti-eye-off').addClass('ti-eye');
        }
        input.focus();
    });

    $('#new_password').on('input', function() {
        updatePasswordRequirements($(this).val());
    });

    $('#showPasswordRules').change(function() {
        $('#passwordRules').toggleClass('d-none', !$(this).is(':checked'));
    });

    $.validator.addMethod('strongPassword', function(value, element) {
        return this.optional(element) ||
            /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
    });

    $.validator.addMethod('notEqualToCurrent', function(value, element, param) {
        return value !== $(param).val();
    }, 'New password must be different from current password');

    $('#changePasswordForm').validate({
        rules: {
            current_password: { required: true, minlength: 6 },
            new_password: { required: true, minlength: 8, strongPassword: true, notEqualToCurrent: '#current_password' },
            new_password_confirmation: { required: true, equalTo: '#new_password' }
        },
        messages: {
            current_password: { required: 'Current password is required', minlength: 'Password must be at least 6 characters' },
            new_password: {
                required: 'New password is required',
                minlength: 'Password must be at least 8 characters',
                strongPassword: 'Password must contain uppercase, lowercase, number and special character',
                notEqualToCurrent: 'New password cannot be same as current password'
            },
            new_password_confirmation: { required: 'Please confirm your new password', equalTo: 'Passwords do not match' }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        errorPlacement: function(error, element) {
            element.parent().parent().find('.text-danger').html(error);
        },
        highlight: function(el) { $(el).addClass('is-invalid'); },
        unhighlight: function(el) { $(el).removeClass('is-invalid').addClass('is-valid'); },
        submitHandler: function(form) {
            const submitBtn = $('#changePasswordBtn');
            const originalText = submitBtn.html();
            submitBtn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Changing...');

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: $(form).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        form.reset();
                        $('.password-strength .progress-bar').css('width', '0%');
                        $('#password-strength-text').text('Password strength');
                        $('.is-valid').removeClass('is-valid');
                        $('.requirement i').removeClass('ti-circle-x text-danger').addClass('ti-circle-check text-success');
                        $('#showPasswordRules').prop('checked', false);
                        $('#passwordRules').addClass('d-none');
                    } else {
                        toastr.error(response.message || 'Failed to change password');
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    $.each(errors, function(key, value) {
                        $(`#${key}_error`).html(value[0]);
                        $(`#${key}`).addClass('is-invalid');
                    });
                    if (!$.isEmptyObject(errors)) toastr.error('Please fix the errors');
                    else toastr.error('An error occurred. Please try again.');
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html(originalText);
                }
            });
            return false;
        }
    });

    function updatePasswordRequirements(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /\d/.test(password),
            special: /[@$!%*?&]/.test(password)
        };
        $.each(requirements, function(key, isValid) {
            const icon = $(`.requirement.${key}`).find('i');
            if (isValid) icon.removeClass('ti-circle-x text-danger').addClass('ti-circle-check text-success');
            else icon.removeClass('ti-circle-check text-success').addClass('ti-circle-x text-danger');
        });
    }

    $('#new_password').trigger('input');
});
</script>
@endpush