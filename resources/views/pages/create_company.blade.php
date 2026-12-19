@extends('layouts.app')

@section('title','Create Company')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class=" py-4">
            <h4 class="mb-3">Create a New Organization</h4>
            <div class="card shadow-sm modern-form-card">
                <div class="card-body bg-light-blue">
                    <form id="companyForm" method="POST">
                        @csrf
                        <div class="row g-4">
                            <!-- LEFT COLUMN -->
                            <div class="col-lg-6 border-right">
                                <!-- Company Name -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Company / Firm / Organization Name</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Enter Company Name" name="companyName">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Nature of Business</label>
                                        <select class="form-select dark-border require-feild" name="natureOfBusiness">
                                            <option value="">Choose your Business</option>
                                            <option value="Automobile">Automobile</option>
                                            <option value="Retail">Retail</option>
                                            <option value="Wholesale">Wholesale</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Tax System</label>
                                        <select class="form-select dark-border require-feild" name="taxSystem">
                                            <option>GST</option>
                                            <option>VAT</option>
                                            <option>None</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Basic Details -->
                                <h5 class="section-title">Basic Details</h5>
                                <div class="row">
                                     <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Country</label>
                                        <select class="form-select dark-border require-feild" id="countryId" name="countryId">
                                            <option value="">Select Country</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}">
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="countryIdError"></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">State</label>
                                        <select class="form-select dark-border require-feild" id="stateId" name="stateId">
                                            <option value="">Select State</option>
                                        </select>
                                        <div id="stateIdError"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">State Code</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="State Code" id="stateCode" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">District</label>
                                        <select class="form-select dark-border require-feild" id="cityId" name="cityId">
                                            <option value="">Select City</option>
                                        </select>
                                        <div id="cityIdError"></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Address Line 1</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Enter Address Line 1" name="address1">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Address Line 2</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Enter Address Line 2" name="address2">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">City</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="City" name="city">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Pin Code</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Pin Code" name="pinCode">
                                    </div>
                                   

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Mobile</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Mobile Number" name="mobileNo">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Phone</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Phone Number" name="phoneNo">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Email</label>
                                        <input type="email" class="form-control dark-border require-feild"
                                            placeholder="Email Address" name="email">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Website</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Website URL" name="website">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Date Format</label>
                                        <select class="form-select dark-border require-feild" name="dateFormat">
                                            <option>Indian</option>
                                            <option>US</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT COLUMN -->
                            <div class="col-lg-6">
                                <!-- Registration Details -->
                                <h5 class="section-title">Registration Details</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">GST No.</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="GST Number" name="GSTNo">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">VAT No.</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="VAT Number" name="VATNo">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">PAN No. / PIN</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="PAN Number" name="panNoOrPin">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">TAN No.</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="TAN Number" name="TANNo">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">CIN</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="CIN" name="cin">
                                    </div>
                                </div>

                                <!-- Licensing -->
                                <h5 class="section-title">Licensing</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">DL No. 1</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="DL Number 1" name="DLNo1">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">DL No. 2</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="DL Number 2" name="DLNo2">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Deals In</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Enter Products/Services" name="dealsIn">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Dealer Code</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Dealer Code" name="dealerCode">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Dealer Location</label>
                                        <input type="text" class="form-control dark-border require-feild"
                                            placeholder="Dealer Location" name="dealerLocation">
                                    </div>
                                </div>

                                <!-- Financial Year -->
                                <h5 class="section-title">Financial Year</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3 position-relative">
                                        <label class="form-label fw-bold">Start Date</label>
                                        <div class="input-group">
                                            <input type="text" id="startDate"
                                                class="form-control dark-border require-feild datepicker"
                                                placeholder="Select Start Date" name="startDate">
                                            <span class="input-group-text calendar-icon"> <i
                                                    class="fa-solid fa-calendar tx-theme"></i>
                                            </span>
                                        </div>
                                        <div id="startDateError"></div>
                                    </div>
                                    <div class="col-md-6 mb-3 position-relative">
                                        <label class="form-label fw-bold">End Date</label>
                                        <div class="input-group">
                                            <input type="text" id="endDate"
                                                class="form-control dark-border require-feild datepicker"
                                                placeholder="Select End Date" name="endDate">
                                            <span class="input-group-text calendar-icon"> <i
                                                    class="fa-solid fa-calendar tx-theme"></i>
                                            </span>
                                        </div>
                                        <div id="endDateError"></div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary px-4">Create Company</button>
                            <button type="button" class="btn btn-secondary px-4 ms-2">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    
    // Ensure CSRF token available
    const csrf = $('meta[name="csrf-token"]').attr('content');

    // Flatpickr init
    if (typeof flatpickr !== 'undefined') {
        flatpickr(".datepicker", {
            dateFormat: "d-m-Y",
            allowInput: true,
            clickOpens: true
        });
    }

    // Calculate current financial year
    const today = new Date();
    let fyStart, fyEnd;

    // Financial year starts on 1st April
    if (today.getMonth() + 1 >= 4) { // April (4) to Dec (12)
        fyStart = new Date(today.getFullYear(), 3, 1); // 1st April current year
        fyEnd = new Date(today.getFullYear() + 1, 2, 31); // 31st March next year
    } else { // Jan (1) to Mar (3)
        fyStart = new Date(today.getFullYear() - 1, 3, 1); // 1st April previous year
        fyEnd = new Date(today.getFullYear(), 2, 31); // 31st March current year
    }

    // Format date as dd-mm-yyyy
    function formatDate(d) {
        const day = ("0" + d.getDate()).slice(-2);
        const month = ("0" + (d.getMonth() + 1)).slice(-2);
        const year = d.getFullYear();
        return `${day}-${month}-${year}`;
    }

    // Set default values
    $('#startDate').val(formatDate(fyStart));
    $('#endDate').val(formatDate(fyEnd));

    // Initialize flatpickr after setting default
    if (typeof flatpickr !== 'undefined') {
        flatpickr(".datepicker", {
            dateFormat: "d-m-Y",
            allowInput: true,
            clickOpens: true
        });
    }


    // Initialize select2
    $('#countryId, #stateId, #cityId').select2();

    function getNameField(obj) {
        return obj.name ?? obj.stateName ?? obj.cityName ?? '';
    }

    // When country changes -> load states
    $('#countryId').on('change', function() {
        
        const countryId = $(this).val();
        
        // Reset state and city selectors
        $('#stateId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');
        
        // **Issue Fix:** Resetting the State Code field. This now targets the correct ID.
        $('#stateCode').val('');

        if (!countryId) {
            $('#stateId').html('<option value="">Select State</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ url('/api/states') }}/" + countryId,
            method: 'GET',
            dataType: 'json'
        }).done(function(states) {
            let html = '<option value="">Select State</option>';
            states.forEach(function(s) {
                const code = s.iso2 ?? s.iso2 ?? '';
                const name = getNameField(s);
                html += `<option value="${s.id}" data-code="${code}">${name}</option>`;
            });
            $('#stateId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#stateId').html('<option value="">Select State</option>').trigger('change.select2');
        });
    });

    // When state changes -> load cities + set state code
    $('#stateId').on('change', function() {
        const stateId = $(this).val();
        $('#cityId').html('<option value="">Loading…</option>').trigger('change.select2');
        
        // Set the State Code value from the selected option's data attribute
        const selCode = $('#stateId option:selected').data('code') || '';
        // **Issue Fix:** Setting the State Code field. This now targets the correct ID.
        $('#stateCode').val(selCode);

        if (!stateId) {
            $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ url('/api/cities') }}/" + stateId,
            method: 'GET',
            dataType: 'json'
        }).done(function(cities) {
            let html = '<option value="">Select City</option>';
            cities.forEach(function(c) {
                const name = getNameField(c);
                html += `<option value="${c.id}">${name}</option>`;
            });
            $('#cityId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load cities.");
            $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');
        });
    });

    // Custom validator: Start Date must be 01-04-yyyy
    $.validator.addMethod("financialStartDate", function(value, element) {
        if (!value) return false;
        // Split dd-mm-yyyy
        const parts = value.split("-");
        if (parts.length !== 3) return false;
        const day = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10);
        return day === 1 && month === 4;
    }, "Start Date must be 01-04 of the year");

    // Custom validator: End Date must be 31-03-yyyy
    $.validator.addMethod("financialEndDate", function(value, element) {
        if (!value) return false;
        // Split dd-mm-yyyy
        const parts = value.split("-");
        if (parts.length !== 3) return false;
        const day = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10);
        return day === 31 && month === 3;
    }, "End Date must be 31-03 of the year");

    // Normalize field name mapping: adjust rules to actual input name attributes
    $('#companyForm').validate({
        rules: {
            companyName: { required: true },
            natureOfBusiness: { required: true },
            address1: { required: true },
            address2: { required: true },
            city: { required: true },
            countryId: { required: true },
            stateId: { required: true },
            cityId: { required: true },
            pinCode: { required: true, digits: true },
            mobileNo: { required: true, digits: true },    // primary contact
            phoneNo: { digits: true },
            email: { required: true, email: true },        // your input name=email
            GSTNo: { required: true }, 
            panNoOrPin: { required: true }, 
            startDate: { required: true, financialStartDate: true },
            endDate: { required: true, financialEndDate: true },
        },
        messages: {
            companyName: { required: 'Enter Company Name' },
            natureOfBusiness: { required: 'Select Nature of Business' },
            address1: { required: 'Enter Company Address' },
            address2: { required: 'Enter Company Address' },
            city: { required: 'Enter City' },
            countryId: { required: 'Select Country' },
            stateId: { required: 'Select State' },
            cityId: { required: 'Select District' },
            pinCode: { required: 'Enter Pin Code', digits: 'Only numbers allowed' },
            mobileNo: { required: 'Enter Mobile Number', digits: 'Only numbers allowed' },
            phoneNo: { digits: 'Only numbers allowed' },
            email: { required: 'Enter Email', email: 'Enter valid email' },
            GSTNo: { required: 'Enter GST No' },
            panNoOrPin: { required: 'Enter Pan No' },
            startDate: { required: 'Enter start Date' },
            endDate: { required: 'Enter End Date' },
        },
        errorClass: 'invalid-feedback d-block',
        errorElement: 'span',
        highlight: function(element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid');
        },
        errorPlacement: function(error, element) {
            // place error into custom spans for selects
            if (element.attr('name') === 'countryId') {
                error.appendTo('#countryIdError');
            } else if (element.attr('name') === 'stateId') {
                error.appendTo('#stateIdError');
            } else if (element.attr('name') === 'cityId') {
                error.appendTo('#cityIdError');
            } else if (element.attr('name') === 'startDate') {
                error.appendTo('#startDateError');
            }else if (element.attr('name') === 'endDate') {
                error.appendTo('#endDateError');
            } else {
                // default placement
                if (element.hasClass('select2-hidden-accessible')) {
                    // put after the select2 container
                    error.insertAfter(element.next('.select2'));
                } else {
                    error.insertAfter(element);
                }
            }
        },
        submitHandler: function(form) {
            const formData = new FormData(form);

            $.ajax({
                url: "{{ route('company.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': csrf },
                beforeSend: function() {
                    toastr.info('Saving company...');
                },
                success: function(res) {
                    toastr.clear();
                    toastr.success(res.message || 'Company saved successfully');
                    setTimeout(() => window.location.href = "{{ route('select-company') }}", 1000);
                },
                error: function(xhr) {
                    toastr.clear();
                    let msg = xhr.responseJSON?.message || 'Save failed';
                    toastr.error(msg);
                }
            });
            return false;
        }
    });

});
</script>
@endpush