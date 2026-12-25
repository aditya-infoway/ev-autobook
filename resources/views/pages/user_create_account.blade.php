@extends('layouts.app')
@section('title', isset($useraccount) ? 'Edit Account' : 'Create Account')

@section('content')
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper  purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">{{ isset($useraccount) ? 'Edit Account' : 'Create Account' }}</div>
            <a href="{{ route('create-account.index') }}" class="btn btn-primary px-4 me-3"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        {{-- Note: we still submit via AJAX; action is only a fallback --}}
        <form id="addCreateAccountForm" enctype="multipart/form-data" autocomplete="off" method="POST"
                action="{{ isset($encryptedId) ? route('user-create-account.update', $encryptedId) : route('user-create-account.store') }}">
            @csrf

            {{-- If editing, keep encryptedId hidden (useful for JS too) --}}
            <input type="hidden" name="encryptedId" id="encryptedId" value="{{ old('encryptedId', $encryptedId ?? '') }}">

            <div class="row g-4">
                <!-- LEFT COLUMN -->
                <div class="col-lg-6 border-right">
                    <div class="row g-3">

                        <!-- Account Name -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Account Name</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Account Name" name="accountName" id="accountName"
                                value="{{ old('accountName', $useraccount->accountName ?? '') }}">
                            <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Print Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Print Name</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Print Name" name="printName" id="printName"
                                value="{{ old('printName', $useraccount->printName ?? '') }}">
                            <div id="add-printName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Group (populated by loadGroups AJAX) -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Group</label>
                            <select class="form-select dark-border select2" name="groupId" id="groupId">
                                <option value="">Loading groups…</option>
                            </select>
                            <div id="add-groupId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Opening Balance and Dr/Cr -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Opening Balance</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="0.00" name="openingBalance" id="openingBalance"
                                value="{{ old('openingBalance', $useraccount->openingBalance ?? '') }}">
                            <div id="add-openingBalance-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dr./Cr.</label>
                            <select class="form-select dark-border require-feild" name="drORCr" id="drORCr">
                                <option value="DR" @if(old('drORCr', $useraccount->drORCr ?? '') == 'DR') selected @endif>DR</option>
                                <option value="CR" @if(old('drORCr', $useraccount->drORCr ?? '') == 'CR') selected @endif>CR</option>
                            </select>
                        </div>

                        <!-- Country -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Country</label>
                            <select class="form-select dark-border select2" id="countryId" name="countryId">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}"
                                        @if(old('countryId', $useraccount->countryId ?? '') == $country->id) selected @endif>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="add-countryId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- State (populated by AJAX) -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">State</label>
                            <select class="form-select dark-border select2" id="stateId" name="stateId">
                                <option value="">Select State</option>
                            </select>
                            <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">State Code</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="24" id="stateCode" readonly value="{{ old('stateCode', $useraccount->stateCode ?? '') }}">
                        </div>

                        <!-- City, Area -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">District</label>
                            <select class="form-select dark-border select2" name="districtId" id="districtId">
                                <option value="">Select District</option>
                            </select>
                            <div id="add-districtId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Taluka</label>
                            <select class="form-select dark-border select2" name="talukaId" id="talukaId">
                                <option value="">Select Taluka</option>
                            </select>
                            <div id="add-talukaId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">City</label>
                            <select class="form-select dark-border select2" name="cityId" id="cityId">
                                <option value="">Select City</option>
                            </select>
                            <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Area</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Area" name="area" id="area" value="{{ old('area', $useraccount->area ?? '') }}">
                            <div id="add-area-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Address 1 & 2 -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Address Line 1</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Address" name="address1" id="address1" value="{{ old('address1', $useraccount->address1 ?? '') }}">
                            <div id="add-address1-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Address Line 2</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Enter Address Line 2" name="address2" id="address2" value="{{ old('address2', $useraccount->address2 ?? '') }}">
                            <div id="add-address2-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Pincode -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pincode</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Pincode" name="pincode" id="pincode" value="{{ old('pincode', $useraccount->pincode ?? '') }}">
                            <div id="add-pincode-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Phone, Mobile -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Phone" name="phoneNo" id="phoneNo" value="{{ old('phoneNo', $useraccount->phoneNo ?? '') }}">
                            <div id="add-phoneNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Mobile</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Mobile" name="mobileNo" id="mobileNo" value="{{ old('mobileNo', $useraccount->mobileNo ?? '') }}">
                            <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Mobile" name="email" id="email" value="{{ old('email', $useraccount->email ?? '') }}">
                            <div id="add-email-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Contact Person -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Contact Person</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Contact Name" name="contactPersonName" id="contactPersonName" value="{{ old('contactPersonName', $useraccount->contactPersonName ?? '') }}">
                            <div id="add-contactPersonName-error" class="invalid-feedback d-none"></div>
                        </div>

                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-lg-6">
                    <div class="row g-3">

                        <!-- Birthday, Anniversary -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Birthday On</label>
                            <div class="input-group">
                                <input type="text" id="birthDate" name="birthDate"
                                    class="form-control dark-border require-feild datepicker"
                                    placeholder="dd-mm-yyyy" value="{{ old('birthDate', $useraccount->birthDate ?? '') }}">
                                <span class="input-group-text calendar-icon border-dark"> <i class="fa-solid fa-calendar tx-theme"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Anniversary</label>
                            <div class="input-group">
                                <input type="text" id="anniversaryDate" name="anniversaryDate"
                                    class="form-control dark-border require-feild datepicker"
                                    placeholder="dd-mm-yyyy" value="{{ old('anniversaryDate', $useraccount->anniversaryDate ?? '') }}">
                                <span class="input-group-text calendar-icon border-dark"> <i class="fa-solid fa-calendar tx-theme"></i></span>
                            </div>
                        </div>

                        <!-- Bank Account, Bank Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Bank Account No.</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Account Number" name="bankAccountNumber" id="bankAccountNumber"
                                value="{{ old('bankAccountNumber', $useraccount->bankAccountNumber ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Bank Name</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Bank Name" name="bankName" id="bankName" value="{{ old('bankName', $useraccount->bankName ?? '') }}">
                        </div>

                        <!-- IFSC, Branch -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">IFSC Code</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="IFSC Code" name="ifscCode" id="ifscCode" value="{{ old('ifscCode', $useraccount->ifscCode ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Branch</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Branch Name" name="branchName" id="branchName" value="{{ old('branchName', $useraccount->branchName ?? '') }}">
                        </div>

                        <!-- GST, PAN, Aadhar -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Type</label>
                            @php $currentType = old('type', $useraccount->type ?? 'B2C'); @endphp
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="type" id="typeB2C" value="B2C"
                                        @if($currentType === 'B2C') checked @endif>
                                    <label class="form-check-label" for="typeB2C">B2C</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="type" id="typeB2B" value="B2B"
                                        @if($currentType === 'B2B') checked @endif>
                                    <label class="form-check-label" for="typeB2B">B2B</label>
                                </div>
                            </div>
                            <div id="add-type-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6 d-none" id="gstNoWrapper">
                            <label class="form-label fw-bold">GST No.</label>
                            <div class="input-group">
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="GST Number" name="GSTNo" id="GSTNo" value="{{ old('GSTNo', $useraccount->GSTNo ?? '') }}">
                                <button type="button" class="btn btn-outline-success">Verify</button>
                            </div>
                            <div id="add-GSTNo-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">PAN Card</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="PAN Card Number" name="panNo" id="panNo" value="{{ old('panNo', $useraccount->panNo ?? '') }}">
                            <div id="add-panNo-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Aadhar Card No</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="Aadhar Number" name="aadharCardNo" id="aadharCardNo" value="{{ old('aadharCardNo', $useraccount->aadharCardNo ?? '') }}">
                            <div id="add-aadharCardNo-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-bold">PAN Card Image</label>
                                <a id="download_panImage" class="text-primary d-none" download target="_blank">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                            <input type="file" class="form-control dark-border" name="panImage" id="panImage" accept="image/*,application/pdf">
                            <div class="account-image-preview-wrapper mt-2 d-none" id="panImageWrapper">
                                <img id="view_panImage" class="account-preview-img">
                                
                                <div class="account-image-overlay">
                                    <a id="download_panImage" target="_blank" class="btn btn-sm btn-light">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </div>
                            <div id="add-panImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-bold">Aadhar Card Image</label>
                                <a id="download_aadharImage" class="text-primary d-none" download target="_blank">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                            <input type="file" class="form-control dark-border" name="aadharImage" id="aadharImage" accept="image/*,application/pdf">
                            <div class="account-image-preview-wrapper mt-2 d-none" id="aadharImageWrapper">
                                <img id="view_aadharImage" class="account-preview-img">
                                
                                <div class="account-image-overlay">
                                    <a id="download_aadharImage" target="_blank" class="btn btn-sm btn-light">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </div>
                            <div id="add-aadharImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-bold">Light Bill Image</label>
                                <a id="download_lightBillImage" class="text-primary d-none" download target="_blank">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                            <input type="file" class="form-control dark-border" name="lightBillImage" id="lightBillImage" accept="image/*,application/pdf">
                            <div class="account-image-preview-wrapper mt-2 d-none" id="lightBillImageWrapper">
                                <img id="view_lightBillImage" class="account-preview-img">
                                
                                <div class="account-image-overlay">
                                    <a id="download_lightBillImage" target="_blank" class="btn btn-sm btn-light">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </div>
                            <div id="add-lightBillImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-bold">Other Document</label>
                                <a id="download_otherDocument" class="text-primary d-none" download target="_blank">
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                            <input type="file" class="form-control dark-border" name="otherDocument" id="otherDocument" accept="image/*,application/pdf">
                            <div class="account-image-preview-wrapper mt-2 d-none" id="otherDocumentWrapper">
                                <img id="view_otherDocument" class="account-preview-img">
                                
                                <div class="account-image-overlay">
                                    <a id="download_otherDocument" target="_blank" class="btn btn-sm btn-light">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </div>
                            <div id="add-otherDocument-error" class="invalid-feedback d-none"></div>
                        </div>

                    </div>
                    <div class="row g-3 mt-5">

                        <!-- Status -->
                        <div class="col-md-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label fw-bold">Status</span>
                                <input type="checkbox" id="status" name="status" value="1" class="check"
                                    @if(old('status', $useraccount->status ?? 1)) checked @endif>
                                <label for="status" class="checktoggle"></label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4" id="addCreateAccountSubmitBtn">Save</button>
                <a href="{{ route('create-account.index') }}" class="btn btn-secondary px-4 ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    // CSRF
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // Helpers
    function getNameField(obj) { return obj.name ?? obj.stateName ?? obj.cityName ?? ''; }
    const ENCRYPTED_ID = $('#encryptedId').val() || '';
    const IS_EDIT = !!ENCRYPTED_ID;
    const UA = {!! json_encode($useraccount ?? null) !!};
    const PASSED_GROUP_ID = "{{ $groupId ?? '' }}";
    const PAGE_TYPE = "{{ $type ?? '' }}";

    // Initialize select2 for dynamically created selects (group will be loaded)
    $('#groupId, #countryId, #stateId, #cityId').select2({ width: '100%' });

    // Load groups
    function loadGroups() {
        return $.getJSON("{{ route('api.group') }}")
            .done(function(list){
                const addSel = $('#groupId');
                addSel.empty().append('<option value="">Select Group</option>');
                (list || []).forEach(function(g){
                    const opt = $(`<option value="${g.id}" data-left="${g.groupName}" data-right="${g.role}">${g.groupName}</option>`);
                    addSel.append(opt);
                });
                // Coming from Create using encrypted group ID
                if (PASSED_GROUP_ID) {
                    addSel.val(PASSED_GROUP_ID).trigger('change');
                }

                // set group if editing
                if (IS_EDIT && UA && UA.groupId) {
                    addSel.val(UA.groupId).trigger('change');
                }
            }).fail(function(){ toastr.error('Failed to load groups'); });
    }
    loadGroups();

    $('#groupId').on('change', function(){
        const groupId = $(this).val();

        if(groupId == '30' || groupId == '34'){
             $('#drORCr').val('CR');
        }else{
            $('#drORCr').val('DR');
        }

    });

    // country -> states
    $('#countryId').on('change', function(){
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change');
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        $('#districtId').html('<option value="">Select District</option>').trigger('change');
        $('#talukaId').html('<option value="">Select Taluka</option>').trigger('change');
        $('#stateCode').val('');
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

                // If editing, set state immediately if available
                if (IS_EDIT && UA && UA.stateId) {
                    $('#stateId').val(UA.stateId).trigger('change');
                    // set stateCode from option data-code
                    const code = $('#stateId option:selected').data('code') || '';
                    if (code) $('#stateCode').val(code);
                }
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
        $('#talukaId').html('<option value="">Loading…</option>').trigger('change');

        const selCode = $('#stateId option:selected').data('code') || '';
        $('#stateCode').val(selCode);

        if (!stateId) { $('#cityId').html('<option value="">Select City</option>').trigger('change'); return; }
        if (!stateId) { $('#districtId').html('<option value="">Select District</option>').trigger('change'); return; }
        if (!stateId) { $('#talukaId').html('<option value="">Select Taluka</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function(cities){
                let html = '<option value="">Select City</option>';
                cities.forEach(function(c){ html += `<option value="${c.id}">${getNameField(c)}</option>`; });
                $('#cityId').html(html).trigger('change');
                $('#districtId').html(html).trigger('change');
                $('#talukaId').html(html).trigger('change');

                // If editing, set city if present
                if (IS_EDIT && UA && UA.cityId) {
                    $('#cityId').val(UA.cityId).trigger('change');
                    $('#talukaId').val(UA.talukaId).trigger('change');
                    $('#districtId').val(UA.districtId).trigger('change');
                }
            })
            .fail(function(){
                $('#cityId').html('<option value="">Select City</option>').trigger('change');
                $('#districtId').html('<option value="">Select District</option>').trigger('change');
                $('#talukaId').html('<option value="">Select Taluka</option>').trigger('change');
                console.error('Failed loading cities');
            });
    });

    // If editing, pre-trigger country change to populate states (this will cascade to city)
    if (IS_EDIT && UA && UA.countryId) {
        // set country select (it is server-rendered). Trigger change to load states
        $('#countryId').val(UA.countryId).trigger('change');
    }

    // Init datepickers (flatpickr already included in layout)
    if (typeof flatpickr !== 'undefined') {
        flatpickr(".datepicker", { dateFormat: "d-m-Y", allowInput: true, clickOpens: true });
    }

    // Convert possible ISO dates to d-m-Y for inputs (in case backend stores ISO)
    function isoToDMY(iso) {
        if (!iso) return '';
        const d = new Date(iso);
        if (isNaN(d.valueOf())) return iso;
        const dd = String(d.getDate()).padStart(2,'0'), mm = String(d.getMonth()+1).padStart(2,'0'), yy = d.getFullYear();
        return `${dd}-${mm}-${yy}`;
    }
    if (IS_EDIT && UA) {
        if (UA.birthDate) $('#birthDate').val(isoToDMY(UA.birthDate));
        if (UA.anniversaryDate) $('#anniversaryDate').val(isoToDMY(UA.anniversaryDate));
    }

    // B2C / B2B ke according GST field show/hide
    function toggleGSTField() {
        const selectedType = $('input[name="type"]:checked').val();

        if (selectedType === 'B2B') {
            $('#gstNoWrapper').removeClass('d-none');
        } else {
            $('#gstNoWrapper').addClass('d-none');

            // Hide hone par GST validation error bhi clear karein
            $('#GSTNo')
                .removeClass('is-invalid is-valid');

            $('#add-GSTNo-error')
                .addClass('d-none')
                .text('');
        }
    }

    // Page load par bhi check karein (Create aur Edit dono)
    toggleGSTField();

    // Radio button change hone par
    $('input[name="type"]').on('change', function () {
        toggleGSTField();
    });

    // Form validation and submission via AJAX (decides store vs update depending on ENCRYPTED_ID)
    $('#addCreateAccountForm').validate({
        rules: {
            accountName: { required: true, minlength: 2 },
            printName: { required: true, minlength: 2 },
            address1: { required: true, minlength: 2 },
            groupId: { required: true },
            countryId: { required: true },
            districtId: { required: true },
            talukaId: { required: true },
            cityId: { required: true },
            stateId: { required: true },
            openingBalance: { number: true },
            pincode: { required: true, number: true },
            phoneNo: { number: true, minlength: 10, maxlength: 10  },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10  },
            email: { email: true},
            creditLimit: { number: true },
            creditDaysForSale: { number: true },
            creditDaysForPurchase: { number: true },
            aadharCardNo: {
                digits: true,
                minlength: 12,
                maxlength: 12
            },
            GSTNo: {
                required: function () {
                    return $('input[name="type"]:checked').val() === 'B2B';
                },
                minlength: 15,
                maxlength: 15
            },
            panNo: {
                pattern: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/
            }
        },
        messages: {
            phoneNo: {
                digits: "Only digits are allowed",
                minlength: "Phone number must be 10 digits",
                maxlength: "Phone number must be 10 digits"
            },
            mobileNo: {
                required: "Please enter mobile number",
                digits: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            aadharCardNo: {
                digits: "Only digits allowed",
                minlength: "Aadhar number must be 12 digits",
                maxlength: "Aadhar number must be 12 digits"
            },
            GSTNo: {
                required: "GST number is required for B2B",
                minlength: "GST number must be 15 characters",
                maxlength: "GST number must be 15 characters"
            },
            panNo: {
                pattern: "Enter valid PAN number (ABCDE1234F)"
            }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) { target.removeClass('d-none').html(error.text()); }
            else { error.insertAfter(element); }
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
            fd.set('status', $('#status').is(':checked') ? 1 : 0);

            // Decide URL: store vs update
            let url = "{{ route('user-create-account.store') }}";
            if (ENCRYPTED_ID) {
                // update route expects encrypted id in URL
                url = "{{ url('/user-create-account/update') }}/" + ENCRYPTED_ID;
            }

            $('#addCreateAccountSubmitBtn').prop('disabled', true);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function(res){
                    if (res && res.success) { toastr.success(res.success); }
                    else if (res && res.message) { toastr.success(res.message); }
                    else { toastr.success('Saved successfully'); }

                    // If API returned redirect, use it; otherwise go to index
                    let redirect; // ✅ declare OUTSIDE

                        redirect = res && res.redirect
                            ? res.redirect
                            : "{{ route('create-account.index') }}";

                    setTimeout(function () {
                        window.location.href = redirect;
                    }, 700);
                },
                error: function(xhr){

                    // ✅ Laravel validation errors (422 with errors array)
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {

                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${(el.attr('id')||k)}-error`);
                                if (target.length) {
                                    target.removeClass('d-none').text(errs[k][0]);
                                } else {
                                    const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                    errSpan.insertAfter(el);
                                }
                            }
                        });

                    }
                    // ✅ Custom error (LIKE YOUR CASE)
                    else if (xhr.responseJSON && xhr.responseJSON.error) {

                        toastr.error(xhr.responseJSON.error);

                    }
                    // ✅ fallback
                    else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: function(){ $('#addCreateAccountSubmitBtn').prop('disabled', false); }
            });
        }
    });

    $('#groupId').select2({
        templateResult: function (data) {
            if (!data.id) return data.text; // placeholder
            const $el = $(data.element);
            const leftText = $el.data('left') || data.text;
            const rightText = $el.data('right') || '';

            return $(`<div style="display:flex; justify-content:space-between;">
                        <span>${leftText}</span>
                        <span style="margin-left:auto;">${rightText}</span>
                    </div>`);
        },
        templateSelection: function (data) {
            return data.text; // selected value shown normally
        }
    });

    const $account = $('#accountName');
    const $print = $('#printName');

    // Make Print Name readonly by default
    $print.prop('readonly', true);

    // Helper to sync the values
    function syncPrintName() {
        const acc = $.trim($account.val() || '');

        const existingPrint = $.trim($print.val() || '');
        $print.val(acc);
    }

    // On page load sync values (handles server-rendered existing data or blank)
    syncPrintName();

    // Sync while typing (live) and on blur
    $account.on('input change blur', function(){
        syncPrintName();
    });

    // ── Image Preview + Download Link ──────────────────────────────

    function handleImageField(inputId, previewId, downloadId, wrapperId) {
        $('#' + inputId).on('change', function () {
            const file = this.files[0];
            if (!file) return;

            const isPdf = file.type === 'application/pdf';

            const reader = new FileReader();
            reader.onload = function (e) {
                const $preview = $('#' + previewId);

                if (isPdf) {
                    // Replace <img> with a PDF placeholder box
                    $preview.attr('src', '').addClass('d-none');
                    let $pdfBox = $('#' + previewId + '_pdfBox');
                    if (!$pdfBox.length) {
                        $pdfBox = $(`
                            <div id="${previewId}_pdfBox" style="
                                width:100%; height:160px; border:1px solid #ddd; border-radius:6px;
                                display:flex; flex-direction:column; align-items:center; justify-content:center;
                                background:#fafafa; cursor:pointer;">
                                <i class="fa fa-file-pdf-o" style="font-size:40px;color:#dc3545;"></i>
                                <span style="font-size:12px;color:#6b7280;margin-top:6px;">Click to view PDF</span>
                            </div>
                        `);
                        $preview.after($pdfBox);
                    }
                    $pdfBox.removeClass('d-none').off('click').on('click', function () {
                        window.open(e.target.result, '_blank');
                    });
                } else {
                    $('#' + previewId + '_pdfBox').addClass('d-none');
                    $preview.attr('src', e.target.result).removeClass('d-none');
                }

                $('#' + downloadId).attr('href', e.target.result);
                $('#' + wrapperId).removeClass('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    handleImageField('panImage', 'view_panImage', 'download_panImage', 'panImageWrapper');
    handleImageField('aadharImage', 'view_aadharImage', 'download_aadharImage', 'aadharImageWrapper');
    handleImageField('lightBillImage', 'view_lightBillImage', 'download_lightBillImage', 'lightBillImageWrapper');
    handleImageField('otherDocument', 'view_otherDocument', 'download_otherDocument', 'otherDocumentWrapper');

    // ── Edit mode: show existing images ────────────────────────────
    function showExistingFile(fileUrlPath, previewId, downloadId, wrapperId) {
        if (!fileUrlPath) return;
        const url = '/' + fileUrlPath;
        const isPdf = url.toLowerCase().endsWith('.pdf');
        const $preview = $('#' + previewId);

        if (isPdf) {
            $preview.attr('src', '').addClass('d-none');
            let $pdfBox = $('#' + previewId + '_pdfBox');
            if (!$pdfBox.length) {
                $pdfBox = $(`
                    <div id="${previewId}_pdfBox" style="
                        width:100%; height:160px; border:1px solid #ddd; border-radius:6px;
                        display:flex; flex-direction:column; align-items:center; justify-content:center;
                        background:#fafafa; cursor:pointer;">
                        <i class="fa fa-file-pdf-o" style="font-size:40px;color:#dc3545;"></i>
                        <span style="font-size:12px;color:#6b7280;margin-top:6px;">Click to view PDF</span>
                    </div>
                `);
                $preview.after($pdfBox);
            }
            $pdfBox.removeClass('d-none').off('click').on('click', function () {
                window.open(url, '_blank');
            });
        } else {
            $('#' + previewId + '_pdfBox').addClass('d-none');
            $preview.attr('src', url).removeClass('d-none');
        }

        $('#' + downloadId).attr('href', url).removeClass('d-none');
        $('#' + wrapperId).removeClass('d-none');
    }

    if (IS_EDIT && UA) {
        showExistingFile(UA.panImage, 'view_panImage', 'download_panImage', 'panImageWrapper');
        showExistingFile(UA.aadharImage, 'view_aadharImage', 'download_aadharImage', 'aadharImageWrapper');
        showExistingFile(UA.lightBillImage, 'view_lightBillImage', 'download_lightBillImage', 'lightBillImageWrapper');
        showExistingFile(UA.otherDocument, 'view_otherDocument', 'download_otherDocument', 'otherDocumentWrapper');
    }

}); // dom ready
</script>
@endpush