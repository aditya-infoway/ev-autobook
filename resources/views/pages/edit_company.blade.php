@extends('layouts.app')

@section('title', 'Edit Company')

@section('content')
<!-- summernote  -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor .dropdown-menu {
        z-index: 999999 !important;
    }
    .note-editable ul {
        list-style: disc !important;
        margin-left: 20px !important;
    }

    .note-editable ol {
        list-style: decimal !important;
        margin-left: 20px !important;
    }

</style>
<div class="page-wrapper bg-light-blue">
    <div class="content py-4">
        <h4 class="mb-3">Edit Company</h4>

        <div class="card shadow-sm modern-form-card">
            <div class="card-body bg-light-blue profile-body">

                <form id="companyForm" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $company->id }}">

                    <div class="row g-4">
                        <!-- LEFT COLUMN -->
                        <div class="col-lg-6 border-right">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Company Name</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    name="companyName" value="{{ $company->companyName }}">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nature of Business</label>
                                    <select class="form-select dark-border require-feild" name="natureOfBusiness">
                                        <option value="">Choose your Business</option>
                                        <option value="Automobile" {{ $company->natureOfBusiness == 'Automobile' ? 'selected' : '' }}>Automobile</option>
                                        <option value="Retail" {{ $company->natureOfBusiness == 'Retail' ? 'selected' : '' }}>Retail</option>
                                        <option value="Wholesale" {{ $company->natureOfBusiness == 'Wholesale' ? 'selected' : '' }}>Wholesale</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tax System</label>
                                    <select class="form-select dark-border require-feild" name="taxSystem">
                                        <option {{ $company->taxSystem == 'GST' ? 'selected' : '' }}>GST</option>
                                        <option {{ $company->taxSystem == 'VAT' ? 'selected' : '' }}>VAT</option>
                                        <option {{ $company->taxSystem == 'None' ? 'selected' : '' }}>None</option>
                                    </select>
                                </div>
                            </div>

                           <div class="profile-pic-upload image-field">
                                <div class="profile-pic p-2">
                                    <img id="previewImg" src="{{ $company->logoImages ? asset('company_logo/'.$company->logoImages) : asset('company_logo/default.jpg') }}"
                                        class="object-fit-contain h-100 rounded-1" alt="user">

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


                            <!-- Basic Details -->
                            <h5 class="section-title">Basic Details</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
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
                                        <option value="">Select District</option>
                                    </select>
                                    <div id="cityIdError"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Address Line 1</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Enter Address Line 1" name="address1" value="{{ $company->address1 }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Address Line 2</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Enter Address Line 2" name="address2" value="{{ $company->address2 }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">City</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="City" name="city" value="{{ $company->city }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Pin Code</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Pin Code" name="pinCode" value="{{ $company->pinCode }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Mobile</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Mobile Number" name="mobileNo" value="{{ $company->mobileNo }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Phone</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Phone Number" name="phoneNo" value="{{ $company->phoneNo }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control dark-border require-feild"
                                        placeholder="Email Address" name="email" value="{{ $company->email }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Website</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Website URL" name="website" value="{{ $company->website }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Date Format</label>
                                    <select class="form-select dark-border require-feild" name="dateFormat">
                                        <option {{ $company->dateFormat == 'Indian' ? 'selected' : '' }}>Indian</option>
                                        <option {{ $company->dateFormat == 'US' ? 'selected' : '' }}>US</option>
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
                                        placeholder="GST Number" name="GSTNo" value="{{ $company->GSTNo }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">VAT No.</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="VAT Number" name="VATNo" value="{{ $company->VATNo }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">PAN No. / PIN</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="PAN Number" name="panNoOrPin" value="{{ $company->panNoOrPin }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">TAN No.</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="TAN Number" name="TANNo" value="{{ $company->TANNo }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">CIN</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="CIN" name="cin" value="{{ $company->cin }}">
                                </div>
                            </div>

                            <!-- Licensing -->
                            <h5 class="section-title">Licensing</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">DL No. 1</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="DL Number 1" name="DLNo1" value="{{ $company->DLNo1 }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">DL No. 2</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="DL Number 2" name="DLNo2" value="{{ $company->DLNo2 }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Deals In</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Enter Products/Services" name="dealsIn" value="{{ $company->dealsIn }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Dealer Code</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Dealer Code" name="dealerCode" value="{{ $company->dealerCode }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Dealer Location</label>
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="Dealer Location" name="dealerLocation" value="{{ $company->dealerLocation }}">
                                </div>
                            </div>

                             <h5 class="mt-2 section-title">Payment Details</h5>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-3"> <label class="form-label">Account Holder Name</label> 
                                        <input type="text" class="form-control" placeholder="Account Holder Name" name="accountHolderName" id="accountHolderName" value="{{ $company->accountHolderName }}"> 
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-3"> <label class="form-label">Bank Name</label> 
                                        <input type="text" class="form-control" placeholder="Bank Name" name="bankName" id="bankName" value="{{ $company->bankName }}"> 
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-3"> <label class="form-label">Account Number</label> 
                                        <input type="text" class="form-control" placeholder="Account Number" name="accountNumber" id="accountNumber" value="{{ $company->accountNumber }}"> 
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="mb-3"> <label class="form-label">IFSC Code</label> 
                                        <input type="text" class="form-control" placeholder="IFSC Code" name="ifscCode" id="ifscCode" value="{{ $company->ifscCode }}"> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"> <label class="form-label">Terms & Condition</label> 
                        <textarea class="form-control summernote" name="termsCondition" id="termsCondition" rows="5">{{ $company->termsCondition }}</textarea>
                    </div>
                    <h5 class="mt-2 section-title">Send Message</h5>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3"> <label class="form-label">Quotation Message</label> 
                                <textarea class="form-control summernote" name="quotationMessage" id="quotationMessage">{{ $company->quotationMessage }}</textarea> 
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3"> <label class="form-label">Docket Message</label> 
                                <textarea class="form-control summernote" name="docketMessage" id="docketMessage">{{ $company->docketMessage }}</textarea> 
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                        <a href="{{ route('select-company') }}" class="btn btn-secondary px-4 ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Popper (Required) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<!-- Summernote CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">

<!-- Summernote JS (MISSING → added now) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

<script>
    $(function() {

        const csrf = $('meta[name="csrf-token"]').attr('content');
        const company = @json($company);

        $('.summernote').summernote({
            height: 200,
            placeholder: "Enter message…",
            dialogsInBody: true,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
            ]
        });


        // Select2 + Datepicker init
        $('#countryId, #stateId, #cityId').select2();
        flatpickr(".datepicker", {
            dateFormat: "d-m-Y"
        });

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
                companyName: {
                    required: true
                },
                natureOfBusiness: {
                    required: true
                },
                address1: {
                    required: true
                },
                address2: {
                    required: true
                },
                city: {
                    required: true
                },
                countryId: {
                    required: true
                },
                stateId: {
                    required: true
                },
                cityId: {
                    required: true
                },
                pinCode: {
                    required: true,
                    digits: true
                },
                mobileNo: {
                    required: true,
                    digits: true
                }, // primary contact
                phoneNo: {
                    digits: true
                },
                email: {
                    required: true,
                    email: true
                }, // your input name=email
                GSTNo: {
                    required: true
                },
                panNoOrPin: {
                    required: true
                },
                accountHolderName: {
                    required: true
                },
                bankName: {
                    required: true
                },
                accountNumber: {
                    required: true
                },
                ifscCode: {
                    required: true
                },
                termsCondition: {
                    required: true
                },
            },
            messages: {
                companyName: {
                    required: 'Enter Company Name'
                },
                natureOfBusiness: {
                    required: 'Select Nature of Business'
                },
                address1: {
                    required: 'Enter Company Address'
                },
                address2: {
                    required: 'Enter Company Address'
                },
                city: {
                    required: 'Enter City'
                },
                countryId: {
                    required: 'Select Country'
                },
                stateId: {
                    required: 'Select State'
                },
                cityId: {
                    required: 'Select District'
                },
                pinCode: {
                    required: 'Enter Pin Code',
                    digits: 'Only numbers allowed'
                },
                mobileNo: {
                    required: 'Enter Mobile Number',
                    digits: 'Only numbers allowed'
                },
                phoneNo: {
                    digits: 'Only numbers allowed'
                },
                email: {
                    required: 'Enter Email',
                    email: 'Enter valid email'
                },
                GSTNo: {
                    required: 'Enter GST No'
                },
                panNoOrPin: {
                    required: 'Enter Pan No'
                },
                accountHolderName: {
                    required: 'Enter Account Holder Name'
                },
                bankName: {
                    required: 'Enter Bank Name'
                },
                accountNumber: {
                    required: 'Enter Account Number'
                },
                ifscCode: {
                    required: 'Enter IFSC Code'
                },
                termsCondition: {
                    required: 'Enter Terms & Condition'
                },
            },
            errorClass: 'invalid-feedback d-block',
            highlight: el => $(el).addClass('is-invalid'),
            unhighlight: el => $(el).removeClass('is-invalid'),

            submitHandler: function(form) {
                const formData = new FormData(form);
                $.ajax({
                    url: "{{ route('update-company') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        toastr.success(res.message);
                        // setTimeout(() => window.location.href = "{{ route('select-company') }}", 1000);
                    },
                    error: function(err) {
                        toastr.error('Update failed');
                    }
                });
                return false;
            }
        });

        // Trigger file input
        $('#uploadBtn').click(function() {
            $('#imageInput').click();
        });

        // Image preview
        $('#imageInput').on('change', function(event) {
            const file = event.target.files[0];

            if (!file) return;

            // Validate type
            const validTypes = ['image/jpeg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                alert("Only JPG and PNG files are allowed!");
                $(this).val('');
                return;
            }

            // Validate size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert("File size must be less than 2MB!");
                $(this).val('');
                return;
            }

            // Preview
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImg').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        });

        // Remove image
       $('#removeImgBtn').click(function() {
            const defaultImage = "{{ asset('company_logo/default.jpg') }}";
            $('#previewImg').attr('src', defaultImage);
            $('#imageInput').val(''); // clear selected file
        });


    });
</script>
@endpush