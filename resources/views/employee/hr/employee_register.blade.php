@extends('employee.layouts.app')
@section('title', 'Employee Register')

@section('content')

    <style>
        .wizard-steps {
            position: relative;
        }

        .wizard-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e9ecef;
            z-index: 1;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 20%;
        }

        .step-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #e9ecef;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 8px;
            transition: 0.3s;
        }

        .step-title {
            font-size: 13px;
            color: #6c757d;
            font-weight: 500;
        }

        .step.active .step-circle {
            border-color: #003399;
            color: #003399;
        }

        .step.active .step-title {
            color: #003399;
        }

        .step.completed .step-circle {
            background: #003399;
            border-color: #003399;
            color: #fff;
        }

        .step.completed .step-title {
            color: #003399;
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <div class="section-title mb-2">Employee Register</div>
                    </div>
                </div>
                <div class="page-btn">
                    <a href="{{ route('employee.hr.register.list') }}" class="btn btn-primary">
                        <i class="ti ti-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <!-- Select Employee -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Select Employee</label>
                            <select class="form-select select2" id="selectEmployee">
                                <option value="">Select an employee...</option>

                                <optgroup label="Employees">
                                    @foreach ($employees as $emp)
                                        <option value="emp_{{ $emp->id }}" data-name="{{ $emp->name }}"
                                            data-mobile="{{ $emp->mobileNo }}">
                                            {{ $emp->name }} - {{ $emp->mobileNo }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="Selected Candidates">
                                    @foreach ($interviewees as $cand)
                                        <option value="int_{{ $cand->id }}" data-name="{{ $cand->name }}"
                                            data-mobile="{{ $cand->mobileNo }}">
                                            {{ $cand->name }} - {{ $cand->mobileNo }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <!-- Wizard Progress Bar -->
                    <div class="wizard-steps mb-5 d-flex justify-content-between position-relative">
                        <!-- Step 1 -->
                        <div class="step active" id="stepIndicator1">
                            <div class="step-circle">1</div>
                            <div class="step-title">Personal Details</div>
                        </div>
                        <!-- Step 2 -->
                        <div class="step" id="stepIndicator2">
                            <div class="step-circle">2</div>
                            <div class="step-title">Identity & KYC</div>
                        </div>
                        <!-- Step 3 -->
                        <div class="step" id="stepIndicator3">
                            <div class="step-circle">3</div>
                            <div class="step-title">Address Details</div>
                        </div>
                        <!-- Step 4 -->
                        <div class="step" id="stepIndicator4">
                            <div class="step-circle">4</div>
                            <div class="step-title">Employee Details</div>
                        </div>
                        <!-- Step 5 -->
                        <div class="step" id="stepIndicator5">
                            <div class="step-circle">5</div>
                            <div class="step-title">Work Information</div>
                        </div>
                    </div>

                    {{-- <form id="registerForm" enctype="multipart/form-data" autocomplete="off"> --}}
                    <form id="registerForm" enctype="multipart/form-data" autocomplete="off" novalidate>
                        @csrf
                        <input type="hidden" name="employeeId" id="employeeId" value="">
                        <input type="hidden" name="employeeSource" id="employeeSource" value="">
                        <input type="hidden" name="employeeCode" id="employeeCode" value="">

                        <!-- ========================================== -->
                        <!-- STEP 1: PERSONAL DETAILS -->
                        <!-- ========================================== -->
                        <div class="wizard-step" id="step1">

                            <!-- Personal Details Card -->
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Personal Details</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Employee ID</label>
                                        <input type="text" class="form-control bg-light" id="display_employeeId" readonly
                                            placeholder="Auto-generated">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="firstName" id="firstName"
                                            placeholder="Enter first name">
                                        <div id="firstName-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" name="lastName" id="lastName"
                                            placeholder="Enter last name">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Middle Name</label>
                                        <input type="text" class="form-control" name="middleName" id="middleName"
                                            placeholder="Enter middle name">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker"
                                                placeholder="Select Date" name="dob" id="dob"
                                                autocomplete="off">
                                            <span class="input-group-text calendar-icon">
                                                <i class="fa-solid fa-calendar"></i>
                                            </span>
                                        </div>
                                        <div id="dob-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Gender <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="gender" id="gender">
                                            <option value="">Select gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <div id="gender-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Marital Status <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2" name="maritalStatus" id="maritalStatus">
                                            <option value="">Select status</option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                            <option value="Divorced">Divorced</option>
                                            <option value="Widowed">Widowed</option>
                                        </select>
                                        <div id="maritalStatus-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Blood Group</label>
                                        <select class="form-select select2" name="bloodGroup" id="bloodGroup">
                                            <option value="">Select blood group</option>
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Personal Mobile No <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="personalMobile"
                                            id="personalMobile" placeholder="Enter mobile number" maxlength="10">
                                        <div id="personalMobile-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Personal Email <span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="personalEmail"
                                            id="personalEmail" placeholder="Enter email address">
                                        <div id="personalEmail-error" class="invalid-feedback d-none"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Nominee Information Card -->
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Nominee Information</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Nominee Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nomineeName" id="nomineeName"
                                            placeholder="Enter nominee name">
                                        <div id="nomineeName-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Nominee Mobile No <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nomineeMobile"
                                            id="nomineeMobile" placeholder="Enter mobile number" maxlength="10">
                                        <div id="nomineeMobile-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Nominee Email</label>
                                        <input type="email" class="form-control" name="nomineeEmail" id="nomineeEmail"
                                            placeholder="Enter email address">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Nominee Address <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control" name="nomineeAddress" id="nomineeAddress" rows="2"
                                            placeholder="Enter nominee address"></textarea>
                                        <div id="nomineeAddress-error" class="invalid-feedback d-none"></div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Placeholder for Step 2, 3, 4, 5 (We will add them later) -->
                        <!-- ========================================== -->
                        <!-- STEP 2: IDENTITY & KYC -->
                        <!-- ========================================== -->
                        <div class="wizard-step d-none" id="step2">
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Identity & KYC</h5>
                                <div class="row">

                                    <!-- Employee Photo -->
                                    <div class="col-md-12 mb-4">
                                        <label class="form-label d-block">Employee Photo</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="border rounded d-flex align-items-center justify-content-center bg-light"
                                                style="width: 100px; height: 100px; overflow: hidden;">
                                                <img id="photoPreview" src="" alt="Preview"
                                                    style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                                <span id="photoPlaceholder" class="text-muted small">No Photo</span>
                                            </div>
                                            <div>
                                                <input type="file" class="form-control" name="employeePhoto"
                                                    id="employeePhoto" accept="image/png, image/jpeg, image/jpg"
                                                    style="display: none;">
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    onclick="$('#employeePhoto').click()">
                                                    <i class="ti ti-upload me-1"></i> Upload Photo
                                                </button>
                                                {{-- <div id="employeePhoto-error" class="text-danger small mt-1 d-none"></div> --}}
                                                <div id="employeePhoto-error" class="text-danger fs-12 mt-1"></div>
                                                <!-- Error Div -->
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Aadhar Card -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Aadhar Card <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="aadharCardNo"
                                                id="aadharCardNo" placeholder="Enter Aadhar Card">
                                            <input type="file" class="form-control d-none" name="aadharCardFile"
                                                id="aadharCardFile"
                                                accept="image/png, image/jpeg, image/jpg, application/pdf">
                                            <button type="button" class="btn btn-outline-primary"
                                                onclick="$('#aadharCardFile').click()">
                                                <i class="ti ti-upload me-1"></i> Upload
                                            </button>
                                        </div>
                                        <span id="aadharFileName" class="text-success small d-none"></span>
                                        <div id="aadharCardNo-error" class="invalid-feedback d-none"></div>
                                    </div>

                                    <!-- Driving Licence -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Driving Licence</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="drivingLicenceNo"
                                                id="drivingLicenceNo" placeholder="Enter Driving Licence">
                                            <input type="file" class="form-control d-none" name="drivingLicenceFile"
                                                id="drivingLicenceFile"
                                                accept="image/png, image/jpeg, image/jpg, application/pdf">
                                            <button type="button" class="btn btn-outline-primary"
                                                onclick="$('#drivingLicenceFile').click()">
                                                <i class="ti ti-upload me-1"></i> Upload
                                            </button>
                                        </div>
                                        <span id="drivingLicenceFileName" class="text-success small d-none"></span>
                                    </div>

                                    <!-- PAN Card -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">PAN Card <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="panCardNo" id="panCardNo"
                                                placeholder="Enter PAN Card">
                                            <input type="file" class="form-control d-none" name="panCardFile"
                                                id="panCardFile"
                                                accept="image/png, image/jpeg, image/jpg, application/pdf">
                                            <button type="button" class="btn btn-outline-primary"
                                                onclick="$('#panCardFile').click()">
                                                <i class="ti ti-upload me-1"></i> Upload
                                            </button>
                                        </div>
                                        <span id="panCardFileName" class="text-success small d-none"></span>
                                        <div id="panCardNo-error" class="invalid-feedback d-none"></div>
                                    </div>

                                    <!-- Voter ID -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Voter ID</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="voterIdNo" id="voterIdNo"
                                                placeholder="Enter Voter ID">
                                            <input type="file" class="form-control d-none" name="voterIdFile"
                                                id="voterIdFile"
                                                accept="image/png, image/jpeg, image/jpg, application/pdf">
                                            <button type="button" class="btn btn-outline-primary"
                                                onclick="$('#voterIdFile').click()">
                                                <i class="ti ti-upload me-1"></i> Upload
                                            </button>
                                        </div>
                                        <span id="voterIdFileName" class="text-success small d-none"></span>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- ========================================== -->
                        <!-- STEP 3: ADDRESS DETAILS -->
                        <!-- ========================================== -->
                        <div class="wizard-step d-none" id="step3">

                            <!-- Current Address Card -->
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Current Address</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Address <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="currentAddress"
                                            id="currentAddress" placeholder="Enter address">
                                        <div id="currentAddress-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Country <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="currentCountryId"
                                            id="currentCountryId">
                                            <option value="">Select country</option>
                                            @foreach ($countries as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="currentCountryId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">State <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="currentStateId" id="currentStateId">
                                            <option value="">Select state</option>
                                        </select>
                                        <div id="currentStateId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">District / City <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2" name="currentCityId" id="currentCityId">
                                            <option value="">Select city</option>
                                        </select>
                                        <div id="currentCityId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="currentPincode"
                                            id="currentPincode" placeholder="Enter pincode" maxlength="6">
                                        <div id="currentPincode-error" class="invalid-feedback d-none"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Permanent Address Card -->
                            <div class="border rounded p-4 mb-4">

                                <!-- Toggle Row -->
                                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                                    <div class="form-check form-switch mb-0"
                                        style="transform: scale(1.3); transform-origin: left center; margin-left: 5px;">
                                        <input class="form-check-input" type="checkbox" id="isPermanentSame"
                                            name="isPermanentSame" value="1">
                                    </div>
                                    <label class="form-check-label fw-bold ms-3" for="isPermanentSame"
                                        style="font-size: 16px; cursor: pointer;">
                                        Same as Current Address
                                    </label>
                                </div>

                                <h5 class="text-primary mb-4">Permanent Address</h5>

                                <div class="row" id="permanentAddressFields">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Address <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="permanentAddress"
                                            id="permanentAddress" placeholder="Enter permanent address">
                                        <div id="permanentAddress-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Country <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="permanentCountryId"
                                            id="permanentCountryId">
                                            <option value="">Select country</option>
                                            @foreach ($countries as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                        <div id="permanentCountryId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">State <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="permanentStateId"
                                            id="permanentStateId">
                                            <option value="">Select state</option>
                                        </select>
                                        <div id="permanentStateId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">District / City <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2" name="permanentCityId" id="permanentCityId">
                                            <option value="">Select city</option>
                                        </select>
                                        <div id="permanentCityId-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="permanentPincode"
                                            id="permanentPincode" placeholder="Enter pincode" maxlength="6">
                                        <div id="permanentPincode-error" class="invalid-feedback d-none"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ========================================== -->
                        <!-- STEP 4: EMPLOYEE DETAILS -->
                        <!-- ========================================== -->
                        <div class="wizard-step d-none" id="step4">

                            <!-- Employee Details Card -->
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Employee Details</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Joining Date <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker"
                                                placeholder="Select Date" name="joiningDate" id="joiningDate"
                                                autocomplete="off">
                                            <span class="input-group-text calendar-icon">
                                                <i class="fa-solid fa-calendar"></i>
                                            </span>
                                        </div>
                                        <div id="joiningDate-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Employee Type <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="employeeType" id="employeeType">
                                            <option value="">Select employee type</option>
                                            <option value="Full Time">Full Time</option>
                                            <option value="Part Time">Part Time</option>
                                            <option value="Contract">Contract</option>
                                            <option value="Intern">Intern</option>
                                        </select>
                                        <div id="employeeType-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Designation <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="designation" id="designation"
                                            placeholder="Enter designation">
                                        <div id="designation-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Branch Location <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="branchLocation"
                                            id="branchLocation" placeholder="Enter branch location">
                                        <div id="branchLocation-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Employee Status <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2" name="employeeStatus" id="employeeStatus">
                                            <option value="">Select employee status</option>
                                            <option value="Active">Active</option>
                                            <option value="On Notice">On Notice</option>
                                            <option value="Suspended">Suspended</option>
                                            <option value="Resigned">Resigned</option>
                                            <option value="Terminated">Terminated</option>
                                            <option value="Retired">Retired</option>
                                        </select>
                                        <div id="employeeStatus-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Notice Period</label>
                                        <input type="text" class="form-control" name="noticePeriod" id="noticePeriod"
                                            placeholder="e.g. 30 days">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Select Assets</label>
                                        <select class="form-select select2" name="assets" id="assets">
                                            <option value="">Select asset items</option>
                                            <option value="Laptop">Laptop</option>
                                            <option value="Mobile">Mobile</option>
                                            <option value="SIM Card">SIM Card</option>
                                            <option value="None">None</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Details Card -->
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Bank Details</h5>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Account Holder Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="accountHolderName"
                                            id="accountHolderName" placeholder="Enter account holder name">
                                        <div id="accountHolderName-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="bankName" id="bankName"
                                            placeholder="Enter bank name">
                                        <div id="bankName-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Account Number <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="accountNumber"
                                            id="accountNumber" placeholder="Enter account number">
                                        <div id="accountNumber-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="ifscCode" id="ifscCode"
                                            placeholder="e.g. SBIN0001234">
                                        <div id="ifscCode-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="bankBranchName"
                                            id="bankBranchName" placeholder="Enter branch name">
                                        <div id="bankBranchName-error" class="invalid-feedback d-none"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ========================================== -->
                        <!-- STEP 5: WORK INFORMATION -->
                        <!-- ========================================== -->
                        <div class="wizard-step d-none" id="step5">
                            <div class="border rounded p-4 mb-4">
                                <h5 class="text-primary border-bottom pb-2 mb-4">Work Information</h5>
                                <div class="row">

                                    <!-- Weekly Off -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Weekly Off <span class="text-danger">*</span></label>
                                        <select class="form-select select2" name="weeklyOff" id="weeklyOff">
                                            <option value="">Select weekly off</option>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                            <option value="Saturday">Saturday</option>
                                            <option value="Sunday">Sunday</option>
                                        </select>
                                        <div id="weeklyOff-error" class="invalid-feedback d-none"></div>
                                    </div>


                                    <!-- Shift Master -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">
                                            Working Shift <span class="text-danger">*</span>
                                        </label>

                                        <select class="form-select select2" name="shiftId" id="shiftId">
                                            <option value="">Select working shift</option>

                                            @foreach ($shifts as $shift)
                                                <option value="{{ $shift->id }}"
                                                    data-start="{{ $shift->shiftStartTime }}"
                                                    data-end="{{ $shift->shiftEndTime }}"
                                                    data-break-start="{{ $shift->breakStart }}"
                                                    data-break-end="{{ $shift->breakEnd }}"
                                                    data-grace="{{ $shift->graceTime }}"
                                                    data-type="{{ $shift->shiftType }}" @selected($editData && $editData->shiftId == $shift->id)>
                                                    {{ $shift->shiftName }}
                                                    ({{ \Carbon\Carbon::parse($shift->shiftStartTime)->format('h:i A') }}
                                                    - {{ \Carbon\Carbon::parse($shift->shiftEndTime)->format('h:i A') }})
                                                </option>
                                            @endforeach
                                        </select>

                                        <div id="shiftId-error" class="invalid-feedback d-none"></div>
                                    </div>

                                    <!-- Working Hours From -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Working Hours From</label>

                                        <div class="input-group">
                                            <input type="text" class="form-control bg-light" id="workingHoursFrom"
                                                name="workingHoursFrom" placeholder="Select shift first" readonly>
                                            <span class="input-group-text">
                                                <i class="ti ti-clock"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Working Hours To -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Working Hours To</label>

                                        <div class="input-group">
                                            <input type="text" class="form-control bg-light" id="workingHoursTo"
                                                name="workingHoursTo" placeholder="Select shift first" readonly>
                                            <span class="input-group-text">
                                                <i class="ti ti-clock"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Basic Salary -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">
                                            Basic Salary <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="basicSalary"
                                                id="basicSalary" placeholder="Enter basic salary" step="0.01"
                                                min="0">
                                            <span class="input-group-text">₹</span>
                                        </div>
                                        <div id="basicSalary-error" class="invalid-feedback d-none"></div>
                                    </div>

                                    <!-- Shift Timing Information -->
                                    <div class="col-md-12">
                                        <div id="shiftTimingInfo" class="alert alert-light border d-none">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <small class="text-muted">Break Start</small>
                                                    <div class="fw-semibold" id="breakStartDisplay">-</div>
                                                </div>

                                                <div class="col-md-3">
                                                    <small class="text-muted">Break End</small>
                                                    <div class="fw-semibold" id="breakEndDisplay">-</div>
                                                </div>

                                                <div class="col-md-3">
                                                    <small class="text-muted">Grace Time</small>
                                                    <div class="fw-semibold" id="graceTimeDisplay">-</div>
                                                </div>

                                                <div class="col-md-3">
                                                    <small class="text-muted">Shift Type</small>
                                                    <div class="fw-semibold" id="shiftTypeDisplay">-</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <!-- Back Button (Hidden on Step 1) -->
                            <button type="button" class="btn btn-secondary d-none" id="btnPrev">Back</button>

                            <!-- Right Side Buttons (Cancel & Next/Submit) -->
                            <div class="ms-auto d-flex gap-2">
                                <a href="{{ route('employee.hr.register.list') }}" class="btn btn-secondary">Cancel</a>
                                <button type="button" class="btn btn-primary" id="btnNext">Next: Identity &
                                    KYC</button>
                                <button type="submit" class="btn btn-primary d-none" id="btnSubmit">Submit</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {

            function markStepDone(n) {
                $('#stepIndicator' + n).addClass('completed').removeClass('active');
                $('#stepIndicator' + n + ' .step-circle').html(
                    '<i class="ti ti-check" style="font-size:14px;"></i>');
            }

            function markStepActive(n) {
                $('#stepIndicator' + n).addClass('active').removeClass('completed');
                $('#stepIndicator' + n + ' .step-circle').text(n);
            }

            // ==========================================
            // SHIFT MASTER SELECTION
            // ==========================================

            function formatShiftTime(time) {
                if (!time) return '-';

                return moment(time, ['HH:mm:ss', 'HH:mm']).format('hh:mm A');
            }

            $('#shiftId').on('change', function() {
                const selected = $(this).find(':selected');

                // If no shift selected
                if (!$(this).val()) {
                    $('#workingHoursFrom').val('');
                    $('#workingHoursTo').val('');
                    $('#shiftTimingInfo').addClass('d-none');
                    return;
                }

                // Get selected shift timings
                const startTime = selected.data('start');
                const endTime = selected.data('end');

                // Automatically fill working hours
                $('#workingHoursFrom').val(formatShiftTime(startTime));
                $('#workingHoursTo').val(formatShiftTime(endTime));

                // Show shift details
                $('#breakStartDisplay').text(formatShiftTime(selected.data('break-start')));
                $('#breakEndDisplay').text(formatShiftTime(selected.data('break-end')));
                $('#graceTimeDisplay').text(selected.data('grace') + ' Minutes');
                $('#shiftTypeDisplay').text(selected.data('type'));

                // Show timing information
                $('#shiftTimingInfo').removeClass('d-none');

                // Clear validation error
                $('#shiftId').removeClass('is-invalid');
                $('#shiftId-error').addClass('d-none').html('');
            });

            // Initialize Flatpickr for Step 4
            if (typeof flatpickr !== 'undefined') {
                ['#dob', '#joiningDate'].forEach(function(sel) {
                    if ($(sel).length) {
                        flatpickr(sel, {
                            dateFormat: "d-m-Y",
                            allowInput: true,
                            clickOpens: true,
                            // maxDate: sel === '#dob' ? "today" : null
                        });
                    }
                });
            }

            $('#employeePhoto-error').html(
                '<span class="text-danger fs-12">Max file size 2MB (jpg, jpeg, png)</span>');

            // ==========================================
            // 1. INITIALIZE SELECT2
            // ==========================================
            if ($.fn.select2) {
                $('.select2').select2();
            }

            // ==========================================
            // 2. GENERATE EMPLOYEE ID
            // ==========================================
            const EDIT_MODE = @json((bool) $editData);

            $('#selectEmployee').on('change', function() {
                console.log('change fired, val:', $(this).val());

                let val = $(this).val();
                let empId = val ? val.split('_')[1] : '';
                let empSource = val ? (val.startsWith('emp_') ? 'employee' : 'interview') : '';

                $('#employeeSource').val(empSource);

                if (empId) {
                    $('#employeeId').val(empId);

                    // Generate a new ID only when adding a registration
                    if (!EDIT_MODE) {
                        $.get("{{ route('employee.hr.register.generate-id') }}", function(res) {
                            console.log('AJAX response:', res);
                            $('#display_employeeId').val(res.generatedId);
                            $('#employeeCode').val(res.generatedId);
                        }).fail(function(xhr) {
                            console.log('AJAX failed:', xhr.status, xhr.responseText);
                        });
                    }

                } else if (!EDIT_MODE) {
                    $('#employeeId').val('');
                    $('#display_employeeId').val('');
                    $('#employeeCode').val('');
                }
            });

            // ==========================================
            // 3. FILE PREVIEWS & SIZE VALIDATION
            // ==========================================
            $('#employeePhoto').on('change', function() {
                const file = this.files[0];
                const maxSize = 2 * 1024 * 1024; // 2MB

                // $('#employeePhoto-error').addClass('d-none').html('');
                $('#employeePhoto-error').html(
                    '<span class="text-danger fs-12">Max file size 2MB (jpg, jpeg, png)</span>');

                if (file) {
                    if (file.size > maxSize) {
                        $('#employeePhoto-error').html(
                            '<span class="text-danger fs-12">File size must be less than 2MB</span>');
                        this.value = '';
                        $('#photoPreview').hide();
                        $('#photoPlaceholder').show();
                        return;
                    }
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $('#photoPreview').attr('src', e.target.result).show();
                        $('#photoPlaceholder').hide();
                    }
                    reader.readAsDataURL(file);
                } else {
                    $('#photoPreview').hide();
                    $('#photoPlaceholder').show();
                }
            });

            function showFileName(inputId, textId) {
                $(inputId).on('change', function() {
                    const file = this.files[0];
                    if (file) {
                        $(textId).text(file.name).removeClass('d-none');
                    } else {
                        $(textId).addClass('d-none').text('');
                    }
                });
            }
            showFileName('#aadharCardFile', '#aadharFileName');
            showFileName('#drivingLicenceFile', '#drivingLicenceFileName');
            showFileName('#panCardFile', '#panCardFileName');
            showFileName('#voterIdFile', '#voterIdFileName');

            // ==========================================
            // STEP 3: ADDRESS LOGIC
            // ==========================================

            // 1. Current Address Dropdowns
            $('#currentCountryId').on('change', function() {
                const countryId = $(this).val();
                $('#currentStateId').html('<option value="">Loading…</option>');
                $('#currentCityId').html('<option value="">Select City</option>');
                if (!countryId) {
                    $('#currentStateId').html('<option value="">Select State</option>');
                    return;
                }

                $.getJSON("{{ url('/api/states') }}/" + countryId, function(states) {
                    let html = '<option value="">Select State</option>';
                    states.forEach(s => html += `<option value="${s.id}">${s.stateName}</option>`);
                    $('#currentStateId').html(html);
                });
            });

            $('#currentStateId').on('change', function() {
                const stateId = $(this).val();
                $('#currentCityId').html('<option value="">Loading…</option>');
                if (!stateId) {
                    $('#currentCityId').html('<option value="">Select City</option>');
                    return;
                }

                $.getJSON("{{ url('/api/cities') }}/" + stateId, function(cities) {
                    let html = '<option value="">Select City</option>';
                    cities.forEach(c => html += `<option value="${c.id}">${c.cityName}</option>`);
                    $('#currentCityId').html(html);
                });
            });

            // 2. Permanent Address Dropdowns
            $('#permanentCountryId').on('change', function() {
                const countryId = $(this).val();
                $('#permanentStateId').html('<option value="">Loading…</option>');
                $('#permanentCityId').html('<option value="">Select City</option>');
                if (!countryId) {
                    $('#permanentStateId').html('<option value="">Select State</option>');
                    return;
                }

                $.getJSON("{{ url('/api/states') }}/" + countryId, function(states) {
                    let html = '<option value="">Select State</option>';
                    states.forEach(s => html += `<option value="${s.id}">${s.stateName}</option>`);
                    $('#permanentStateId').html(html);
                });
            });

            $('#permanentStateId').on('change', function() {
                const stateId = $(this).val();
                $('#permanentCityId').html('<option value="">Loading…</option>');
                if (!stateId) {
                    $('#permanentCityId').html('<option value="">Select City</option>');
                    return;
                }

                $.getJSON("{{ url('/api/cities') }}/" + stateId, function(cities) {
                    let html = '<option value="">Select City</option>';
                    cities.forEach(c => html += `<option value="${c.id}">${c.cityName}</option>`);
                    $('#permanentCityId').html(html);
                });
            });

            // 3. Same as Current Address Toggle
            $('#isPermanentSame').on('change', function() {
                if ($(this).is(':checked')) {
                    // Mirror current → permanent in UI
                    $('#permanentAddress').val($('#currentAddress').val());
                    $('#permanentPincode').val($('#currentPincode').val());

                    const countryId = $('#currentCountryId').val();
                    const stateId = $('#currentStateId').val();
                    const cityId = $('#currentCityId').val();

                    $('#permanentCountryId').val(countryId).trigger('change');

                    if (countryId) {
                        $.getJSON("{{ url('/api/states') }}/" + countryId, function(states) {
                            let html = '<option value="">Select State</option>';
                            states.forEach(s => html +=
                                `<option value="${s.id}">${s.stateName}</option>`);
                            $('#permanentStateId').html(html).val(stateId).trigger('change');

                            if (stateId) {
                                $.getJSON("{{ url('/api/cities') }}/" + stateId, function(cities) {
                                    let cityHtml = '<option value="">Select City</option>';
                                    cities.forEach(c => cityHtml +=
                                        `<option value="${c.id}">${c.cityName}</option>`
                                    );
                                    $('#permanentCityId').html(cityHtml).val(cityId);
                                });
                            }
                        });
                    }

                    $('#permanentAddressFields').addClass('d-none');
                } else {
                    $('#permanentAddressFields').removeClass('d-none');
                }
            });

            // ==========================================
            // 4. NEXT BUTTON LOGIC (STEP 1 & STEP 2)
            // ==========================================
            $('#btnNext').on('click', function(e) {
                e.preventDefault();

                // --- STEP 1 VALIDATION ---
                if (!$('#step1').hasClass('d-none')) {
                    let isValid = true;
                    $('#step1 .is-invalid').removeClass('is-invalid');
                    $('#step1 .invalid-feedback').addClass('d-none').html('');

                    if (!$('#firstName').val().trim()) {
                        $('#firstName').addClass('is-invalid');
                        $('#firstName-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Please enter first name</span>');
                        isValid = false;
                    }
                    if (!$('#dob').val()) {
                        $('#dob').addClass('is-invalid');
                        $('#dob-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Date of birth is required</span>');
                        isValid = false;
                    }
                    if (!$('#gender').val()) {
                        $('#gender').addClass('is-invalid');
                        $('#gender-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Gender is required</span>');
                        isValid = false;
                    }
                    if (!$('#maritalStatus').val()) {
                        $('#maritalStatus').addClass('is-invalid');
                        $('#maritalStatus-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Marital status is required</span>');
                        isValid = false;
                    }
                    if (!$('#personalMobile').val() || $('#personalMobile').val().length !== 10) {
                        $('#personalMobile').addClass('is-invalid');
                        $('#personalMobile-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Valid 10-digit mobile required</span>');
                        isValid = false;
                    }
                    if (!$('#personalEmail').val()) {
                        $('#personalEmail').addClass('is-invalid');
                        $('#personalEmail-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Email is required</span>');
                        isValid = false;
                    }
                    if (!$('#nomineeName').val().trim()) {
                        $('#nomineeName').addClass('is-invalid');
                        $('#nomineeName-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Nominee name required</span>');
                        isValid = false;
                    }
                    if (!$('#nomineeMobile').val() || $('#nomineeMobile').val().length !== 10) {
                        $('#nomineeMobile').addClass('is-invalid');
                        $('#nomineeMobile-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Valid 10-digit mobile required</span>');
                        isValid = false;
                    }
                    if (!$('#nomineeAddress').val().trim()) {
                        $('#nomineeAddress').addClass('is-invalid');
                        $('#nomineeAddress-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Nominee address required</span>');
                        isValid = false;
                    }
                    if (!$('#employeeId').val()) {
                        window.toastr?.error('Select an employee first') || alert(
                            'Select an employee first');
                        isValid = false;
                    }

                    if (isValid) {
                        $('#step1').addClass('d-none');
                        $('#step2').removeClass('d-none');
                        markStepDone(1);
                        markStepActive(2);
                        $('#btnPrev').removeClass('d-none');
                        $('#btnNext').text('Next: Address Details');
                        window.scrollTo(0, 0);
                    }
                }
                // --- STEP 2 VALIDATION ---
                else if (!$('#step2').hasClass('d-none')) {
                    let isValid = true;
                    $('#step2 .is-invalid').removeClass('is-invalid');
                    $('#step2 .invalid-feedback').addClass('d-none').removeClass('d-block').html('');
                    if (!$('#aadharCardNo').val()) {
                        $('#aadharCardNo').addClass('is-invalid');
                        $('#aadharCardNo-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Aadhar number is required</span>');
                        isValid = false;
                    }
                    if (!$('#panCardNo').val()) {
                        $('#panCardNo').addClass('is-invalid');
                        $('#panCardNo-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">PAN number is required</span>');
                        isValid = false;
                    }

                    if (isValid) {
                        $('#step2').addClass('d-none');
                        $('#step3').removeClass('d-none');
                        markStepDone(2);
                        markStepActive(3);
                        $('#btnNext').text('Next: Employee Details');
                        window.scrollTo(0, 0);
                    }
                }
                // --- STEP 3 VALIDATION ---
                else if (!$('#step3').hasClass('d-none')) {
                    let isValid = true;
                    $('#step3 .is-invalid').removeClass('is-invalid');
                    $('#step3 .invalid-feedback').addClass('d-none').html('');

                    if (!$('#currentAddress').val().trim()) {
                        $('#currentAddress').addClass('is-invalid');
                        $('#currentAddress-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Current address is required</span>');
                        isValid = false;
                    }
                    if (!$('#currentCountryId').val()) {
                        $('#currentCountryId').addClass('is-invalid');
                        $('#currentCountryId-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Country is required</span>');
                        isValid = false;
                    }
                    if (!$('#currentStateId').val()) {
                        $('#currentStateId').addClass('is-invalid');
                        $('#currentStateId-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">State is required</span>');
                        isValid = false;
                    }
                    if (!$('#currentCityId').val()) {
                        $('#currentCityId').addClass('is-invalid');
                        $('#currentCityId-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">City is required</span>');
                        isValid = false;
                    }
                    if (!$('#currentPincode').val().trim()) {
                        $('#currentPincode').addClass('is-invalid');
                        $('#currentPincode-error').removeClass('d-none').html(
                            '<span class="text-danger fs-12">Pincode is required</span>');
                        isValid = false;
                    }

                    if (!$('#isPermanentSame').is(':checked')) {
                        if (!$('#permanentAddress').val().trim()) {
                            $('#permanentAddress').addClass('is-invalid');
                            $('#permanentAddress-error').removeClass('d-none').html(
                                '<span class="text-danger fs-12">Permanent address is required</span>');
                            isValid = false;
                        }
                        if (!$('#permanentCountryId').val()) {
                            $('#permanentCountryId').addClass('is-invalid');
                            $('#permanentCountryId-error').removeClass('d-none').html(
                                '<span class="text-danger fs-12">Country is required</span>');
                            isValid = false;
                        }
                        if (!$('#permanentStateId').val()) {
                            $('#permanentStateId').addClass('is-invalid');
                            $('#permanentStateId-error').removeClass('d-none').html(
                                '<span class="text-danger fs-12">State is required</span>');
                            isValid = false;
                        }
                        if (!$('#permanentCityId').val()) {
                            $('#permanentCityId').addClass('is-invalid');
                            $('#permanentCityId-error').removeClass('d-none').html(
                                '<span class="text-danger fs-12">City is required</span>');
                            isValid = false;
                        }
                        if (!$('#permanentPincode').val().trim()) {
                            $('#permanentPincode').addClass('is-invalid');
                            $('#permanentPincode-error').removeClass('d-none').html(
                                '<span class="text-danger fs-12">Pincode is required</span>');
                            isValid = false;
                        }
                    }

                    if (isValid) {
                        $('#step3').addClass('d-none');
                        $('#step4').removeClass('d-none');
                        markStepDone(3);
                        markStepActive(4);
                        $('#btnNext').text('Next: Work Information');
                        window.scrollTo(0, 0);
                    }
                }

                // --- STEP 4 VALIDATION ---
                else if (!$('#step4').hasClass('d-none')) {
                    let isValid = true;
                    $('#step4 .is-invalid').removeClass('is-invalid');
                    $('#step4 .invalid-feedback').addClass('d-none').removeClass('d-block').html('');

                    if (!$('#joiningDate').val()) {
                        $('#joiningDate').addClass('is-invalid');
                        $('#joiningDate-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Joining date is required</span>');
                        isValid = false;
                    }
                    if (!$('#employeeType').val()) {
                        $('#employeeType').addClass('is-invalid');
                        $('#employeeType-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Employee type is required</span>');
                        isValid = false;
                    }
                    if (!$('#designation').val()) {
                        $('#designation').addClass('is-invalid');
                        $('#designation-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Designation is required</span>');
                        isValid = false;
                    }
                    if (!$('#branchLocation').val()) {
                        $('#branchLocation').addClass('is-invalid');
                        $('#branchLocation-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Branch location is required</span>');
                        isValid = false;
                    }
                    if (!$('#employeeStatus').val()) {
                        $('#employeeStatus').addClass('is-invalid');
                        $('#employeeStatus-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Employee status is required</span>');
                        isValid = false;
                    }

                    if (!$('#accountHolderName').val()) {
                        $('#accountHolderName').addClass('is-invalid');
                        $('#accountHolderName-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Account holder name is required</span>');
                        isValid = false;
                    }
                    if (!$('#bankName').val()) {
                        $('#bankName').addClass('is-invalid');
                        $('#bankName-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Bank name is required</span>');
                        isValid = false;
                    }
                    if (!$('#accountNumber').val()) {
                        $('#accountNumber').addClass('is-invalid');
                        $('#accountNumber-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Account number is required</span>');
                        isValid = false;
                    }
                    if (!$('#ifscCode').val()) {
                        $('#ifscCode').addClass('is-invalid');
                        $('#ifscCode-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">IFSC code is required</span>');
                        isValid = false;
                    }
                    if (!$('#bankBranchName').val()) {
                        $('#bankBranchName').addClass('is-invalid');
                        $('#bankBranchName-error').removeClass('d-none').addClass('d-block').html(
                            '<span class="text-danger fs-12">Branch name is required</span>');
                        isValid = false;
                    }

                    if (isValid) {
                        $('#step4').addClass('d-none');
                        $('#step5').removeClass('d-none');
                        markStepDone(4);
                        markStepActive(5);

                        // Change Next button to Submit
                        $('#btnNext').addClass('d-none');
                        $('#btnSubmit').removeClass('d-none');

                        window.scrollTo(0, 0);
                    }
                }
            });

            // ==========================================
            // 5. BACK BUTTON LOGIC
            // ==========================================
            $('#btnPrev').on('click', function(e) {
                e.preventDefault();

                if (!$('#step2').hasClass('d-none')) {
                    $('#step2').addClass('d-none');
                    $('#step1').removeClass('d-none');
                    $('#stepIndicator2').removeClass('active');
                    $('#stepIndicator1').addClass('active').removeClass('completed');
                    $('#btnPrev').addClass('d-none');
                    $('#btnNext').text('Next: Identity & KYC');
                } else if (!$('#step3').hasClass('d-none')) {
                    $('#step3').addClass('d-none');
                    $('#step2').removeClass('d-none');
                    $('#stepIndicator3').removeClass('active');
                    $('#stepIndicator2').addClass('active').removeClass('completed');
                    $('#btnNext').text('Next: Address Details');
                } else if (!$('#step4').hasClass('d-none')) {
                    $('#step4').addClass('d-none');
                    $('#step3').removeClass('d-none');
                    $('#stepIndicator4').removeClass('active');
                    $('#stepIndicator3').addClass('active').removeClass('completed');
                    $('#btnNext').text('Next: Employee Details');
                } else if (!$('#step5').hasClass('d-none')) {
                    $('#step5').addClass('d-none');
                    $('#step4').removeClass('d-none');
                    $('#stepIndicator5').removeClass('active');
                    $('#stepIndicator4').addClass('active').removeClass('completed');

                    // Change Submit button back to Next
                    $('#btnSubmit').addClass('d-none');
                    $('#btnNext').removeClass('d-none').text('Next: Work Information');
                }

                window.scrollTo(0, 0);
            });

            // ==========================================
            // SUBMIT FORM VIA AJAX
            // ==========================================
            $('#registerForm').on('submit', function(e) {
                e.preventDefault();

                let isValid = true;

                // Clear previous Step 5 errors
                $('#registerForm .is-invalid').removeClass('is-invalid');
                $('#registerForm .invalid-feedback').addClass('d-none').removeClass('d-block').html('');

                // Weekly Off validation
                if (!$('#weeklyOff').val()) {
                    $('#weeklyOff').addClass('is-invalid');
                    $('#weeklyOff-error')
                        .removeClass('d-none')
                        .addClass('d-block')
                        .html('<span class="text-danger fs-12">Please select weekly off</span>');
                    isValid = false;
                }

                // Shift Master validation
                if (!$('#shiftId').val()) {
                    $('#shiftId').addClass('is-invalid');
                    $('#shiftId-error')
                        .removeClass('d-none')
                        .addClass('d-block')
                        .html('<span class="text-danger fs-12">Please select a working shift</span>');
                    isValid = false;
                }

                // Basic Salary validation  <-- ADDED HERE
                if (!$('#basicSalary').val() || parseFloat($('#basicSalary').val()) <= 0) {
                    $('#basicSalary').addClass('is-invalid');
                    $('#basicSalary-error')
                        .removeClass('d-none')
                        .addClass('d-block')
                        .html('<span class="text-danger fs-12">Please enter basic salary</span>');
                    isValid = false;
                }

                // Stop submission if validation fails
                if (!isValid) {
                    return;
                }

                const fd = new FormData(this);

                $.ajax({
                    url: "{{ route('employee.hr.register.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btnSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        window.toastr?.success(res.success) || alert(res.success);
                        setTimeout(() => {
                            window.location.href =
                                "{{ route('employee.hr.register.list') }}";
                        }, 800);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(k => {
                                const field = k.split('.')[0];
                                const $field = $('#' + field);
                                const $err = $('#' + field + '-error');

                                if ($field.length) {
                                    $field.addClass('is-invalid');
                                }
                                if ($err.length) {
                                    $err.removeClass('d-none').addClass('d-block')
                                        .html(
                                            `<span class="text-danger fs-12">${errs[k][0]}</span>`
                                        );
                                }
                            });

                            // Scroll to first invalid field
                            const $first = $('.is-invalid').first();
                            if ($first.length) {
                                $first[0].scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'center'
                                });
                            }
                        } else {
                            window.toastr?.error('Error saving data') || alert(
                                'Error saving data');
                        }
                    },
                    complete: function() {
                        $('#btnSubmit').prop('disabled', false);
                    }
                });
            });

            // ==========================================
            // EDIT MODE — pre-fill wizard from existing record
            // ==========================================
            @if ($editData)
                const EDIT = @json($editData);
                $(function() {

                    // Existing Employee Photo
                    if (EDIT.employeePhoto) {
                        $('#photoPreview')
                            .attr('src', "{{ asset('') }}" + EDIT.employeePhoto)
                            .show();

                        $('#photoPlaceholder').hide();
                    }

                    // Existing document files
                    const existingFiles = [
                        ['aadharCardFile', 'aadharFileName'],
                        ['drivingLicenceFile', 'drivingLicenceFileName'],
                        ['panCardFile', 'panCardFileName'],
                        ['voterIdFile', 'voterIdFileName']
                    ];

                    existingFiles.forEach(([field, displayId]) => {
                        if (EDIT[field]) {
                            const fileUrl = "{{ asset('') }}" + EDIT[field];

                            $('#' + displayId)
                                .html('<a href="' + fileUrl +
                                    '" target="_blank">View Existing File</a>')
                                .removeClass('d-none');
                        }
                    });

                    // Restore selected Employee / Interview Candidate in Edit Mode
                    const employeePrefix = EDIT.employeeSource === 'interview' ? 'int_' : 'emp_';

                    const selectedEmployeeValue = employeePrefix + EDIT.employeeId;

                    $('#selectEmployee')
                        .val(selectedEmployeeValue)
                        .trigger('change');

                    $('#selectEmployee').prop('disabled', true);
                    // simple fillers
                    const setVal = (id, v) => {
                        if (v !== null && v !== undefined && v !== '') $('#' + id).val(v);
                    };
                    // Load and select saved address values
                    const loadAddress = (prefix, countryId, stateId, cityId) => {
                        if (!countryId) return;

                        $('#' + prefix + 'CountryId').val(countryId).trigger('change');

                        $.getJSON("{{ url('/api/states') }}/" + countryId, function(states) {
                            let html = '<option value="">Select State</option>';
                            states.forEach(s => html +=
                                `<option value="${s.id}">${s.stateName}</option>`);

                            $('#' + prefix + 'StateId').html(html).val(stateId).trigger(
                                'change');

                            if (!stateId) return;

                            $.getJSON("{{ url('/api/cities') }}/" + stateId, function(cities) {
                                let cityHtml = '<option value="">Select City</option>';
                                cities.forEach(c => cityHtml +=
                                    `<option value="${c.id}">${c.cityName}</option>`
                                );

                                $('#' + prefix + 'CityId').html(cityHtml).val(cityId)
                                    .trigger('change');
                            });
                        });
                    };
                    setVal('firstName', EDIT.firstName);
                    setVal('lastName', EDIT.lastName);
                    setVal('middleName', EDIT.middleName);
                    setVal('dob', EDIT.dob ? new Date(EDIT.dob).toLocaleDateString('en-GB').replace(/\//g,
                        '-') : '');
                    setVal('gender', EDIT.gender);
                    setVal('maritalStatus', EDIT.maritalStatus);
                    setVal('bloodGroup', EDIT.bloodGroup);
                    setVal('personalMobile', EDIT.personalMobile);
                    setVal('personalEmail', EDIT.personalEmail);
                    setVal('nomineeName', EDIT.nomineeName);
                    setVal('nomineeMobile', EDIT.nomineeMobile);
                    setVal('nomineeEmail', EDIT.nomineeEmail);
                    setVal('nomineeAddress', EDIT.nomineeAddress);
                    setVal('aadharCardNo', EDIT.aadharCardNo);
                    setVal('drivingLicenceNo', EDIT.drivingLicenceNo);
                    setVal('panCardNo', EDIT.panCardNo);
                    setVal('voterIdNo', EDIT.voterIdNo);
                    setVal('currentAddress', EDIT.currentAddress);
                    setVal('currentPincode', EDIT.currentPincode);
                    setVal('permanentAddress', EDIT.permanentAddress);
                    setVal('permanentPincode', EDIT.permanentPincode);
                    // Current Address
                    loadAddress('current', EDIT.currentCountryId, EDIT.currentStateId, EDIT.currentCityId);

                    // Permanent Address
                    loadAddress('permanent', EDIT.permanentCountryId, EDIT.permanentStateId, EDIT
                        .permanentCityId);
                    setVal('joiningDate', EDIT.joiningDate ? new Date(EDIT.joiningDate).toLocaleDateString(
                        'en-GB').replace(/\//g, '-') : '');
                    $('#employeeType').val(EDIT.employeeType).trigger('change');
                    setVal('designation', EDIT.designation);
                    setVal('branchLocation', EDIT.branchLocation);
                    $('#employeeStatus').val(EDIT.employeeStatus).trigger('change');
                    setVal('noticePeriod', EDIT.noticePeriod);
                    $('#assets').val(EDIT.assets).trigger('change');
                    setVal('accountHolderName', EDIT.accountHolderName);
                    setVal('bankName', EDIT.bankName);
                    setVal('accountNumber', EDIT.accountNumber);
                    setVal('ifscCode', EDIT.ifscCode);
                    setVal('bankBranchName', EDIT.bankBranchName);
                    $('#weeklyOff').val(EDIT.weeklyOff).trigger('change');
                    setVal('basicSalary', EDIT.basicSalary);
                    // Restore previously assigned Shift Master
                    if (EDIT.shiftId) {
                        $('#shiftId').val(EDIT.shiftId).trigger('change');
                    } else {
                        // Legacy employee records without shiftId
                        setVal(
                            'workingHoursFrom',
                            EDIT.workingHoursFrom ?
                            moment(EDIT.workingHoursFrom, 'HH:mm:ss').format('hh:mm A') :
                            ''
                        );

                        setVal(
                            'workingHoursTo',
                            EDIT.workingHoursTo ?
                            moment(EDIT.workingHoursTo, 'HH:mm:ss').format('hh:mm A') :
                            ''
                        );
                    }

                    $('#employeeId').val(EDIT.employeeId);
                    $('#display_employeeId').val(EDIT.employeeCode || '');
                    $('#employeeCode').val(EDIT.employeeCode || '');

                    // Reflect permanent-same state in edit mode
                    if (EDIT.isPermanentSame == 1) {
                        $('#isPermanentSame').prop('checked', true);
                        $('#permanentAddressFields').addClass('d-none');
                    }
                });
            @endif

        });
    </script>
@endpush
