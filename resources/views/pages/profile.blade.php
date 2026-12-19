@extends('layouts.app')

@section('title', 'Profile')

<style>
/* Password strength indicator */
.password-strength .progress {
    background-color: #e9ecef;
    border-radius: 4px;
}

.password-strength .progress-bar {
    border-radius: 4px;
    transition: width 0.3s ease;
}

/* Password requirement styles */
.password-requirements ul {
    list-style: none;
    padding-left: 0;
}

.password-requirements li {
    margin-bottom: 5px;
    display: flex;
    align-items: center;
}

.password-requirements li.invalid {
    color: #dc3545;
}

.password-requirements li.invalid i {
    color: #dc3545;
}

.password-requirements li.valid i {
    color: #198754;
}

/* Card enhancements */
.card {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    padding: 1rem 1.25rem;
}

.card-title {
    color: #333;
    font-weight: 600;
}

/* Input group enhancements */
.input-group .btn-outline-secondary {
    border-color: #ced4da;
    border-left: none;
}

.input-group .btn-outline-secondary:hover {
    background-color: #f8f9fa;
}

/* Form validation states */
.is-valid {
    border-color: #198754 !important;
}

.is-invalid {
    border-color: #dc3545 !important;
}
.input-group .btn-outline-secondary.toggle-password-profile {
    border-color: #ced4da;
    border-left: none;
}
</style>
@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Profile</h4>
            </div>
        </div> <!-- /product list -->
        <div class="card">
            <div class="card-body profile-body">
                <form id="companyForm" method="POST">
                    @csrf
                    <h5 class="mb-2 section-title"><i class="ti ti-user text-primary me-1"></i>Basic Information
                    </h5>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Company Name</label> 
                                <input type="text"
                                    class="form-control" name="companyName" id="companyName" value="{{$company->companyName}}"> 
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Country</label>
                                <select class="form-select dark-border require-feild" id="countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ $country->id == $company->countryId ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div id="countryIdError"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">State</label>
                                <select class="form-select dark-border require-feild" id="stateId" name="stateId">
                                    <option value="">Select State</option>
                                </select>
                                <div id="stateIdError"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">District</label>
                                <select class="form-select dark-border require-feild" id="cityId" name="cityId">
                                    <option value="">Select District</option>
                                </select>
                                <div id="cityIdError"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3"> <label class="form-label">Address</label>
                                <textarea type="text" class="form-control" name="companyAddress" placeholder="Enter Address">{{$company->companyAddress}}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Pincode</label> 
                                <input type="text"
                                    class="form-control" name="pincode" id="pincode" value="{{$company->pincode}}"> 
                                <div id="pincodeError"></div>
                            </div>
                        </div>
                    </div>
                    <h5 class="mt-2 section-title">Prefix</h5>
                    <div class="row">
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Purchase Prefix</label> 
                                <input type="text"
                                    class="form-control" name="purchasePrefix" id="purchasePrefix" value="{{$company->purchasePrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Vehicle Purchase Order Prefix</label> 
                                <input type="text"
                                    class="form-control" name="vehiclePurchaseOrderPrefix" id="vehiclePurchaseOrderPrefix" value="{{$company->vehiclePurchaseOrderPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Stock Transfer Prefix</label> 
                                <input type="text"
                                    class="form-control" name="stockTransferPrefix" id="stockTransferPrefix" value="{{$company->stockTransferPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Sales Prefix</label> 
                                <input type="text"
                                    class="form-control" name="salesPrefix" id="salesPrefix" value="{{$company->salesPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Lead Prefix</label> 
                                <input type="text"
                                    class="form-control" name="leadPrefix" id="leadPrefix" value="{{$company->leadPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Quotation Prefix</label> 
                                <input type="text"
                                    class="form-control" name="quotationPrefix" id="quotationPrefix" value="{{$company->quotationPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Order Prefix</label> 
                                <input type="text"
                                    class="form-control" name="orderPrefix" id="orderPrefix" value="{{$company->orderPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Booking Prefix</label> 
                                <input type="text"
                                    class="form-control" name="bookingPrefix" id="bookingPrefix" value="{{$company->bookingPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Sales Invoice Prefix</label> 
                                <input type="text"
                                    class="form-control" name="invoicePrefix" id="invoicePrefix" value="{{$company->invoicePrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Docket Prefix</label> 
                                <input type="text"
                                    class="form-control" name="docketPrefix" id="docketPrefix" value="{{$company->docketPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Cash Payment Prefix</label> 
                                <input type="text"
                                    class="form-control" name="cashPaymentPrefix" id="cashPaymentPrefix" value="{{$company->cashPaymentPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Cash Recept Prefix</label> 
                                <input type="text"
                                    class="form-control" name="cashReceptPrefix" id="cashReceptPrefix" value="{{$company->cashReceptPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Bank Payment Prefix</label> 
                                <input type="text"
                                    class="form-control" name="bankPaymentPrefix" id="bankPaymentPrefix" value="{{$company->bankPaymentPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Bank Recept Prefix</label> 
                                <input type="text"
                                    class="form-control" name="bankReceptPrefix" id="bankReceptPrefix" value="{{$company->bankReceptPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Journal Prefix</label> 
                                <input type="text"
                                    class="form-control" name="journalPrefix" id="journalPrefix" value="{{$company->journalPrefix}}"> 
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3"> 
                                <label class="form-label">Vehicle Sr. Prefix</label> 
                                <input type="text"
                                    class="form-control" name="vehicleSrPrefix" id="vehicleSrPrefix" value="{{$company->vehicleSrPrefix}}"> 
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 d-flex justify-content-end"> <a href="javascript:void(0);"
                                class="btn btn-secondary me-2 shadow-none">Cancel</a> <button
                                class="btn btn-primary shadow-none">Save Changes</button> </div>
                    </div>
                </form>
            </div>
        </div> <!-- /product list -->

         <!-- Add this after the existing company form card -->
                <div class="row mt-4">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="ti ti-lock text-primary me-2"></i>Change Password
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="changePasswordForm" method="POST" action="{{ route('profile.change-password') }}">
                                    @csrf
                                    
                                    <div class="row">
                                        <div class="col-lg-4 col-sm-12">
                                            <label class="form-label fw-bold">Current Password</label>
                                            <div class="input-group">
                                                <input type="password" 
                                                    class="form-control" 
                                                    name="current_password" 
                                                    id="current_password"
                                                    placeholder="Enter current password"
                                                    autocomplete="current-password">
                                                <button class="btn btn-outline-secondary toggle-password-profile" 
                                                        type="button"
                                                        data-target="#current_password">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                            </div>
                                            <div id="current_password_error" class="text-danger mt-1 small"></div>
                                        </div>
    
                                        <div class="col-lg-4 col-sm-12">
                                            <label class="form-label fw-bold">New Password</label>
                                            <div class="input-group">
                                                <input type="password" 
                                                    class="form-control" 
                                                    name="new_password" 
                                                    id="new_password"
                                                    placeholder="Enter new password"
                                                    autocomplete="new-password">
                                                <button class="btn btn-outline-secondary toggle-password-profile" 
                                                        type="button"
                                                        data-target="#new_password">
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
                                                <input type="password" 
                                                    class="form-control" 
                                                    name="new_password_confirmation" 
                                                    id="new_password_confirmation"
                                                    placeholder="Confirm new password"
                                                    autocomplete="new-password">
                                                <button class="btn btn-outline-secondary toggle-password-profile" 
                                                        type="button"
                                                        data-target="#new_password_confirmation">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                            </div>
                                            <div id="new_password_confirmation_error" class="text-danger mt-1 small"></div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="showPasswordRules">
                                            <label class="form-check-label small" for="showPasswordRules">
                                                Show password requirements
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-primary shadow-none" id="changePasswordBtn">
                                            <i class="ti ti-key me-1"></i>Change Password
                                        </button>
                                    </div>

                                    <!-- Password Requirements -->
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

        const csrf = $('meta[name="csrf-token"]').attr('content');
        const company = @json($company);

        // Select2 + Datepicker init
        $('#countryId, #stateId, #cityId').select2();

        // Load states based on country
        function loadStates(countryId, selectedStateId = null) {
            if (!countryId) return;
            $.get("{{ url('/api/states') }}/" + countryId, function(states) {
                let html = '<option value="">Select State</option>';
                states.forEach(s => {
                    html += `<option value="${s.id}" data-code="${s.iso2}" ${selectedStateId == s.id ? 'selected' : ''}>${s.stateName}</option>`;
                });
                $('#stateId').html(html).trigger('change.select2');
                const sel = $('#stateId option:selected').data('code') || '';
                $('#stateCode').val(sel);
            });
        }

        // Load cities based on state
        function loadCities(stateId, selectedCityId = null) {
            if (!stateId) return;
            $.get("{{ url('/api/cities') }}/" + stateId, function(cities) {
                let html = '<option value="">Select City</option>';
                cities.forEach(c => {
                    html += `<option value="${c.id}" ${selectedCityId == c.id ? 'selected' : ''}>${c.cityName}</option>`;
                });
                $('#cityId').html(html).trigger('change.select2');
            });
        }

        // On load, pre-fill states & cities
        if (company.countryId) {
            loadStates(company.countryId, company.stateId);
            setTimeout(() => loadCities(company.stateId, company.cityId), 500);
        }

        // When user changes country/state manually
        $('#countryId').change(function() {
            loadStates($(this).val());
            $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');
        });

        $('#stateId').change(function() {
            const code = $('#stateId option:selected').data('code') || '';
            $('#stateCode').val(code);
            loadCities($(this).val());
        });

        // jQuery Validate + AJAX
        $('#companyForm').validate({
            rules: {
                companyName: { required: true },
                companyAddress: { required: true },
                countryId: { required: true },
                stateId: { required: true },
                cityId: { required: true },
                pincode: { required: true },
            },
            messages: {
                companyName: { required: 'Enter Company Name' },
                companyAddress: { required: 'Enter Company Address' },
                countryId: { required: 'Select Country' },
                stateId: { required: 'Select State' },
                cityId: { required: 'Select City' },
                pincode: { required: 'Enter Pincode' },
            },
            errorElement: 'div',
            errorClass: 'invalid-feedback',

            errorPlacement: function (error, element) {
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2'));
                } else {
                    error.insertAfter(element);
                }
            },

            highlight: function (element) {
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).next('.select2')
                        .find('.select2-selection')
                        .addClass('is-invalid');
                } else {
                    $(element).addClass('is-invalid');
                }
            },

            unhighlight: function (element) {
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element).next('.select2')
                        .find('.select2-selection')
                        .removeClass('is-invalid')
                        .addClass('is-valid');
                } else {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                }
            },

            submitHandler: function(form) {
                const formData = new FormData(form);
                $.ajax({
                    url: "{{ route('profile.update') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        toastr.success(res.message);
                    },
                    error: function(err) {
                        toastr.error('Update failed');
                    }
                });
                return false;
            }
        });

    // Password strength indicator
    $('#new_password').on('input', function() {
        const password = $(this).val();
        
        // Update requirements
        updatePasswordRequirements(password);
    });

    // Toggle password requirements visibility
    $('#showPasswordRules').change(function() {
        if ($(this).is(':checked')) {
            $('#passwordRules').removeClass('d-none');
        } else {
            $('#passwordRules').addClass('d-none');
        }
    });

    // Password validation
    $('#changePasswordForm').validate({
        rules: {
            current_password: {
                required: true,
                minlength: 6
            },
            new_password: {
                required: true,
                minlength: 8,
                strongPassword: true,
                notEqualToCurrent: '#current_password'
            },
            new_password_confirmation: {
                required: true,
                equalTo: '#new_password'
            }
        },
        messages: {
            current_password: {
                required: 'Current password is required',
                minlength: 'Password must be at least 6 characters'
            },
            new_password: {
                required: 'New password is required',
                minlength: 'Password must be at least 8 characters',
                strongPassword: 'Password must contain uppercase, lowercase, number and special character',
                notEqualToCurrent: 'New password cannot be same as current password'
            },
            new_password_confirmation: {
                required: 'Please confirm your new password',
                equalTo: 'Passwords do not match'
            }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        errorPlacement: function(error, element) {
            const errorDiv = element.parent().parent().find('.text-danger');
            errorDiv.html(error);
        },
        highlight: function(element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        submitHandler: function(form) {
            const submitBtn = $('#changePasswordBtn');
            const originalText = submitBtn.html();
            
            // Disable button and show loading
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="ti ti-loader me-1"></i>Changing...');
            
            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: $(form).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        
                        // Reset form
                        form.reset();
                        $('.password-strength .progress-bar').css('width', '0%');
                        $('#password-strength-text').text('Password strength');
                        $('.is-valid').removeClass('is-valid');
                        
                        // Reset requirements
                        $('.requirement i').removeClass('text-success text-danger').addClass('text-success');
                        $('.requirement i').removeClass('ti-circle-x').addClass('ti-circle-check');
                        
                        // Hide password rules if visible
                        $('#showPasswordRules').prop('checked', false);
                        $('#passwordRules').addClass('d-none');
                    } else {
                        toastr.error(response.message || 'Failed to change password');
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    
                    // Display validation errors
                    $.each(errors, function(key, value) {
                        $(`#${key}_error`).html(value[0]);
                        $(`#${key}`).addClass('is-invalid');
                    });
                    
                    if (!$.isEmptyObject(errors)) {
                        toastr.error('Please fix the errors');
                    } else {
                        toastr.error('An error occurred. Please try again.');
                    }
                },
                complete: function() {
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalText);
                }
            });
            return false;
        }
    });

    // Custom validation rules
    $.validator.addMethod('strongPassword', function(value, element) {
        return this.optional(element) || 
               /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
    });

    $.validator.addMethod('notEqualToCurrent', function(value, element, param) {
        return value !== $(param).val();
    }, 'New password must be different from current password');

    function updatePasswordRequirements(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /\d/.test(password),
            special: /[@$!%*?&]/.test(password)
        };

        $.each(requirements, function(key, isValid) {
            const element = $(`.requirement.${key}`);
            const icon = element.find('i');
            
            if (isValid) {
                icon.removeClass('ti-circle-x text-danger').addClass('ti-circle-check text-success');
            } else {
                icon.removeClass('ti-circle-check text-success').addClass('ti-circle-x text-danger');
            }
        });
    }

    // Initialize password requirements visibility
    $('#new_password').trigger('input');

    // Password toggle visibility
    $(document).on('click', '.toggle-password-profile', function() {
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

    });
</script>
@endpush