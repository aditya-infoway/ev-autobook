@extends('layouts.app')
@section('title', 'Create Job Card')

@section('content')

<style>
    .hidden { display: none !important; }

    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399;
        text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin-bottom: 14px;
    }

    .jc-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: 1.5rem;
    }
    .btn-jc-submit {
        background: #0f6e56; color: #fff; border: none; border-radius: 8px;
        padding: 9px 26px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: background .2s;
    }
    .btn-jc-submit:hover { background: #0c5945; color: #fff; }
    .btn-jc-submit:disabled { opacity: .6; cursor: not-allowed; }

    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }

    .select2-container { z-index: 1; }
    .modal .select2-container { z-index: 2000; }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">Create Job Card</div>
        <a href="{{ route('job-card') }}" id="backBtn" class="btn btn-primary px-4">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form id="jobcardForm" autocomplete="off">
        @csrf

        {{-- ═══════════ GATE PASS + PARTY ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-id-badge-2 me-1"></i>Gate Pass &amp; Party</div>
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Gate Pass No</label>
                        <select class="form-select" name="gatepassId" id="gatepassId" style="width:100%">
                            <option value=""></option>
                            @foreach($gatePassList as $gp)
                                <option value="{{ $gp->id }}">
                                    {{ $gp->gatePassNo }}{{ $gp->customerName ? ' — ' . $gp->customerName : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Party Name</label>
                        <div class="d-flex gap-2">
                            <select class="form-select" name="useraccountId" id="useraccountId" style="width:100%">
                                <option value="">Select Party</option>
                            </select>
                            <a class="btn btn-outline-secondary flex-shrink-0" data-bs-toggle="modal" data-bs-target="#create-account">+</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════ CUSTOMER + VEHICLE (gate pass se auto, readonly) ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-user me-1"></i>Customer &amp; Vehicle Info</div>
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Customer Name</label>
                        <input type="text" class="form-control" id="gpCustomerName" placeholder="Customer Name" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Mobile No</label>
                        <input type="text" class="form-control" id="gpMobileNo" placeholder="Mobile No" readonly>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <label class="form-label fw-bold">Address</label>
                        <input type="text" class="form-control" id="gpAddress" placeholder="Address" readonly>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Model</label>
                        <input type="text" class="form-control" id="gpModelName" placeholder="Model" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Variant</label>
                        <input type="text" class="form-control" id="gpVariantName" placeholder="Variant" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Colour</label>
                        <input type="text" class="form-control" id="gpColourName" placeholder="Colour" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Registration No</label>
                        <input type="text" class="form-control" id="gpRegistrationNo" placeholder="Registration No" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Chassis No</label>
                        <input type="text" class="form-control" id="gpChassisNo" placeholder="Chassis No" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Battery No</label>
                        <input type="text" class="form-control" id="gpBatteryNo" placeholder="Battery No" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Motor No</label>
                        <input type="text" class="form-control" id="gpMotorNo" placeholder="Motor No" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Charger No</label>
                        <input type="text" class="form-control" id="gpChargerNo" placeholder="Charger No" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">KMS</label>
                        <input type="text" class="form-control" id="gpKms" placeholder="Kilometres" readonly>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════ SERVICE DETAILS ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center field-section-label">
                    <span><i class="ti ti-calendar-event me-1"></i>Service Details</span>
                    <button type="button" class="btn btn-sm btn-success" id="addServiceBtn">
                        <i class="fa-solid fa-plus me-1"></i> Add Service
                    </button>
                </div>

                <div class="table-responsive custom-table-container" style="max-height:380px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="serviceDetailsTable">
                        <thead class="custom-thead">
                            <tr>
                                <th style="min-width:220px;">Customer Voice</th>
                                <th style="min-width:200px;">Complaint</th>
                                <th style="min-width:200px;">Solution</th>
                                <th class="text-center" style="min-width:110px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="serviceTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="jc-footer">
            <button type="submit" id="jobcardSubmit" class="btn-jc-submit">
                <i class="ti ti-device-floppy me-1"></i> Submit
            </button>
        </div>
    </form>

</div>
</div>


{{-- ═══════════ SERVICE ADD / EDIT MODAL ═══════════ --}}
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="serviceModalTitle">Edit Service</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Customer Voice</label>
                    <select id="svcVoiceId" class="form-select" style="width:100%">
                        <option value="">Select Customer Voice</option>
                        @foreach($customervoiceList as $cv)
                            <option value="{{ $cv->id }}">{{ $cv->customerVoice }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Complaint</label>
                    <select id="svcComplaintId" class="form-select" style="width:100%">
                        <option value="">Select Complaint</option>
                        @foreach($complaintList as $complaint)
                            <option value="{{ $complaint->id }}">{{ $complaint->complaintName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Solution</label>
                    <select id="svcSolutionId" class="form-select" style="width:100%">
                        <option value="">Select Solution</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveServiceBtn">Save</button>
            </div>
        </div>
    </div>
</div>


{{-- ═══════════ CREATE ACCOUNT MODAL ═══════════ --}}
<div class="modal fade" id="create-account">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Create Account</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addCreateAccountForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="groupId" id="groupId" value="31">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Account Name</label>
                            <input type="text" class="form-control dark-border" placeholder="Enter Account Name" name="accountName" id="accountName">
                            <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Mobile</label>
                            <input type="text" class="form-control dark-border" placeholder="Mobile" name="mobileNo" id="accMobileNo">
                            <div id="add-accMobileNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="text" class="form-control dark-border" placeholder="Email" name="email" id="email">
                            <div id="add-email-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Country</label>
                            <select class="form-select dark-border" id="countryId" name="countryId">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                            <div id="add-countryId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">State</label>
                            <select class="form-select dark-border" id="stateId" name="stateId">
                                <option value="">Select State</option>
                            </select>
                            <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">City</label>
                            <select class="form-select dark-border" name="cityId" id="cityId">
                                <option value="">Select City</option>
                            </select>
                            <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <input type="text" class="form-control dark-border" placeholder="Enter Address" name="address1" id="address1">
                            <div id="add-address1-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Type</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="accountType" id="typeB2C" value="B2C" checked>
                                    <label class="form-check-label" for="typeB2C">B2C</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="accountType" id="typeB2B" value="B2B">
                                    <label class="form-check-label" for="typeB2B">B2B</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12 d-none" id="gstNoWrapper">
                            <label class="form-label fw-bold">GST No.</label>
                            <input type="text" class="form-control dark-border" placeholder="GST Number" name="GSTNo" id="GSTNo" maxlength="15">
                            <div id="add-GSTNo-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addCreateAccountSubmitBtn">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function () {

    const UC = {!! json_encode($usercompany ?? null) !!};

    function esc(v) { return $('<div>').text(v ?? '').html(); }

    /* ═══════════════════════════════════════
       STATE
    ═══════════════════════════════════════ */
    // { customervoiceId, voiceText, complaintId, complaintText, solutionId, solutionText, fromGatePass }
    let services = [];
    let editIdx = null;
    let pendingPartyId = null;

    /* ═══════════════════════════════════════
       SELECT2 INIT
    ═══════════════════════════════════════ */
    $('#gatepassId').select2({ width: '100%', placeholder: 'Select Gate Pass', allowClear: true });
    $('#useraccountId').select2({ width: '100%', placeholder: 'Select Party' });

    $('#svcVoiceId, #svcComplaintId, #svcSolutionId').select2({
        width: '100%',
        dropdownParent: $('#serviceModal')
    });

    /* ═══════════════════════════════════════
       PARTY LIST
    ═══════════════════════════════════════ */
    function getCustomerAccount(selectId) {
        $.ajax({
            url: "{{ route('create-account.customer-list') }}",
            method: 'GET',
            dataType: 'json'
        }).done(function (account) {
            let html = '<option value="">Select Party</option>';
            account.forEach(function (ac) {
                html += `<option value="${ac.id}">${esc(ac.accountName)}${ac.mobileNo ? ' — ' + esc(ac.mobileNo) : ''}</option>`;
            });
            $('#useraccountId').html(html);

            const want = selectId || pendingPartyId;
            if (want) $('#useraccountId').val(String(want));
            $('#useraccountId').trigger('change.select2');
        }).fail(function () {
            $('#useraccountId').html('<option value="">Select Party</option>').trigger('change.select2');
            toastr.error('Failed to load party list.');
        });
    }
    getCustomerAccount();

    /* ═══════════════════════════════════════
       GATE PASS SELECT → AUTO FILL
    ═══════════════════════════════════════ */
    function clearGatePassFields() {
        $('#gpCustomerName, #gpMobileNo, #gpAddress, #gpModelName, #gpVariantName, #gpColourName, ' +
          '#gpRegistrationNo, #gpChassisNo, #gpBatteryNo, #gpMotorNo, #gpChargerNo, #gpKms').val('');
        services = [];
        pendingPartyId = null;
        renderServices();
    }

    $('#gatepassId').on('change', function () {
        const gatepassId = $(this).val();
        clearGatePassFields();
        if (!gatepassId) return;

        $.getJSON("{{ route('job-card.gatepass-details') }}", { gatepassId })
            .done(function (res) {
                const d = res.data || {};

                $('#gpCustomerName').val(d.customerName ?? '');
                $('#gpMobileNo').val(d.mobileNo ?? '');
                $('#gpAddress').val(d.address ?? '');
                $('#gpModelName').val(d.modelName ?? '');
                $('#gpVariantName').val(d.variantName ?? '');
                $('#gpColourName').val(d.colourName ?? '');
                $('#gpRegistrationNo').val(d.registrationNo ?? '');
                $('#gpChassisNo').val(d.chassisNo ?? '');
                $('#gpBatteryNo').val(d.batteryNo ?? '');
                $('#gpMotorNo').val(d.motorNo ?? '');
                $('#gpChargerNo').val(d.chargerNo ?? '');
                $('#gpKms').val(d.kms ?? '');

                // Appointment wale gate pass me party auto-select
                if (d.useraccountId) {
                    pendingPartyId = d.useraccountId;
                    $('#useraccountId').val(String(d.useraccountId)).trigger('change.select2');
                }

                services = (res.voices || []).map(function (v) {
                    return {
                        customervoiceId: v.customervoiceId,
                        voiceText: v.voiceText,
                        complaintId: '', complaintText: '',
                        solutionId: '',  solutionText: '',
                        fromGatePass: true
                    };
                });
                renderServices();
            })
            .fail(function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Failed to load gate pass details.');
                $('#gatepassId').val(null).trigger('change.select2');
                clearGatePassFields();
            });
    });

    /* ═══════════════════════════════════════
       SERVICE TABLE
    ═══════════════════════════════════════ */
    function renderServices() {
        const $tbody = $('#serviceTableBody').empty();

        if (!services.length) {
            $tbody.html(`
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">
                        Select a gate pass to load customer voices
                    </td>
                </tr>`);
        } else {
            services.forEach(function (s, i) {
                const incomplete = (!s.complaintId || !s.solutionId);
                $tbody.append(`
                    <tr class="${incomplete ? 'table-warning' : ''}">
                        <td>${esc(s.voiceText)}</td>
                        <td>${s.complaintText ? esc(s.complaintText) : '<span class="text-muted">—</span>'}</td>
                        <td>${s.solutionText ? esc(s.solutionText) : '<span class="text-muted">—</span>'}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary btn-edit-service" data-idx="${i}" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            ${s.fromGatePass ? '' : `
                            <button type="button" class="btn btn-sm btn-danger btn-remove-service ms-1" data-idx="${i}" title="Remove">
                                <i class="fa-solid fa-trash"></i>
                            </button>`}
                        </td>
                    </tr>`);
            });
        }

        rebuildServiceHidden();
    }

    function rebuildServiceHidden() {
        $('#jobcardForm input[name^="services["]').remove();
        services.forEach(function (s, i) {
            $('#jobcardForm').append(`
                <input type="hidden" name="services[${i}][customervoiceId]" value="${s.customervoiceId}">
                <input type="hidden" name="services[${i}][complaintId]"     value="${s.complaintId}">
                <input type="hidden" name="services[${i}][solutionId]"      value="${s.solutionId}">
            `);
        });
    }

    /* ═══════════════════════════════════════
       SERVICE MODAL (add / edit)
    ═══════════════════════════════════════ */
    function loadSolutions(complaintId, selectedId) {
        const $sol = $('#svcSolutionId');

        if (!complaintId) {
            $sol.html('<option value="">Select Solution</option>').trigger('change.select2');
            return;
        }
        $sol.html('<option value="">Loading...</option>').trigger('change.select2');

        $.ajax({
            url: "{{ route('solution.list') }}",
            method: 'GET',
            data: { complaintId },
            success: function (res) {
                let html = '<option value="">Select Solution</option>';
                (res || []).forEach(function (item) {
                    html += `<option value="${item.id}">${esc(item.solutionName)}</option>`;
                });
                $sol.html(html);
                if (selectedId) $sol.val(String(selectedId));
                $sol.trigger('change.select2');
            },
            error: function () {
                $sol.html('<option value="">Select Solution</option>').trigger('change.select2');
                toastr.error('Failed to load solutions.');
            }
        });
    }

    $('#svcComplaintId').on('change', function () {
        loadSolutions($(this).val(), null);
    });

    // ADD
    $('#addServiceBtn').on('click', function () {
        if (!$('#gatepassId').val()) {
            toastr.error('Please select a gate pass first.');
            return;
        }

        editIdx = null;
        $('#serviceModalTitle').text('Add Service');
        $('#svcVoiceId').prop('disabled', false).val('').trigger('change.select2');
        $('#svcComplaintId').val('').trigger('change.select2');
        loadSolutions(null, null);
        $('#serviceModal').modal('show');
    });

    // EDIT
    $(document).on('click', '.btn-edit-service', function () {
        editIdx = parseInt($(this).data('idx'));
        const s = services[editIdx];

        $('#serviceModalTitle').text('Edit Service');

        // Gate pass ki voice change nahi hogi
        $('#svcVoiceId')
            .val(String(s.customervoiceId))
            .prop('disabled', !!s.fromGatePass)
            .trigger('change.select2');

        $('#svcComplaintId').val(s.complaintId ? String(s.complaintId) : '').trigger('change.select2');
        loadSolutions(s.complaintId, s.solutionId);

        $('#serviceModal').modal('show');
    });

    // SAVE (add + edit dono)
    $('#saveServiceBtn').on('click', function () {
        const isNew = (editIdx === null);

        const vId = isNew ? $('#svcVoiceId').val() : services[editIdx].customervoiceId;
        const cId = $('#svcComplaintId').val();
        const sId = $('#svcSolutionId').val();

        if (!vId) { toastr.error('Please select Customer Voice'); return; }
        if (!cId) { toastr.error('Please select Complaint');      return; }
        if (!sId) { toastr.error('Please select Solution');       return; }

        // Duplicate check (same voice + complaint + solution)
        const dup = services.some(function (s, i) {
            return i !== editIdx &&
                   String(s.customervoiceId) === String(vId) &&
                   String(s.complaintId) === String(cId) &&
                   String(s.solutionId) === String(sId);
        });
        if (dup) { toastr.error('This service is already added.'); return; }

        const row = {
            customervoiceId: vId,
            voiceText: isNew ? $('#svcVoiceId option:selected').text().trim() : services[editIdx].voiceText,
            complaintId: cId,
            complaintText: $('#svcComplaintId option:selected').text().trim(),
            solutionId: sId,
            solutionText: $('#svcSolutionId option:selected').text().trim(),
            fromGatePass: isNew ? false : services[editIdx].fromGatePass
        };

        if (isNew) services.push(row);
        else services[editIdx] = row;

        renderServices();
        $('#serviceModal').modal('hide');
    });

    // REMOVE (sirf naye add kiye hue rows)
    $(document).on('click', '.btn-remove-service', function () {
        const idx = parseInt($(this).data('idx'));

        Swal.fire({
            text: 'Are you sure you want to delete this service?',
            icon: 'question', showCancelButton: true,
            cancelButtonText: 'No', confirmButtonText: 'Yes',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (r) {
            if (!r.isConfirmed) return;
            services.splice(idx, 1);
            renderServices();
        });
    });

    renderServices();

    /* ═══════════════════════════════════════
       FORM SUBMIT
    ═══════════════════════════════════════ */
    function validateForm() {
        if (!$('#gatepassId').val()) {
            toastr.error('Please select a gate pass.');
            return false;
        }
        if (!$('#useraccountId').val()) {
            toastr.error('Please select a party.');
            return false;
        }
        if (!services.length) {
            toastr.error('Please add at least one service.');
            return false;
        }
        if (services.some(s => !s.complaintId || !s.solutionId)) {
            renderServices();   // incomplete rows highlight
            toastr.error('Please select Complaint and Solution for every service.');
            return false;
        }
        return true;
    }

    $('#jobcardForm').on('submit', function (e) {
        e.preventDefault();

        if (!validateForm()) return;

        const $btn = $('#jobcardSubmit');
        $btn.prop('disabled', true);

        $.ajax({
            url: "{{ route('job-card.store') }}",
            method: 'POST',
            data: new FormData(this),
            contentType: false,
            processData: false,
            success: function (res) {
                toastr.success(res?.success ?? 'Job card saved successfully.');
                setTimeout(function () {
                    window.location.href = "{{ route('job-card') }}";
                }, 700);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const first = Object.values(xhr.responseJSON.errors)[0];
                    toastr.error(first ? first[0] : 'Please fix the validation errors.');
                } else if (xhr.responseJSON?.message) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('Something went wrong.');
                }
                $btn.prop('disabled', false);
            }
        });
    });


    /* ═══════════════════════════════════════
       CREATE ACCOUNT MODAL
    ═══════════════════════════════════════ */
    function getNameField(obj) { return obj.name ?? obj.stateName ?? obj.cityName ?? ''; }

    $('#countryId, #stateId, #cityId').select2({ width: '100%', dropdownParent: $('#create-account') });

    function toggleGSTField() {
        if ($('input[name="accountType"]:checked').val() === 'B2B') {
            $('#gstNoWrapper').removeClass('d-none');
        } else {
            $('#gstNoWrapper').addClass('d-none');
            $('#GSTNo').removeClass('is-invalid is-valid');
            $('#add-GSTNo-error').addClass('d-none').text('');
        }
    }
    toggleGSTField();
    $('input[name="accountType"]').on('change', toggleGSTField);

    // country -> states
    $('#countryId').on('change', function () {
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');

        if (!countryId) {
            $('#stateId').html('<option value="">Select State</option>').trigger('change.select2');
            return;
        }

        $.getJSON("{{ url('/api/states') }}/" + countryId)
            .done(function (states) {
                let html = '<option value="">Select State</option>';
                states.forEach(function (s) {
                    html += `<option value="${s.id}" data-code="${s.iso2 ?? ''}">${esc(getNameField(s))}</option>`;
                });
                $('#stateId').html(html).trigger('change.select2');

                if (UC && UC.stateId && String($('#countryId').val()) === String(UC.countryId)) {
                    $('#stateId').val(UC.stateId).trigger('change');
                }
            })
            .fail(function () {
                $('#stateId').html('<option value="">Select State</option>').trigger('change.select2');
            });
    });

    // state -> cities
    $('#stateId').on('change', function () {
        const stateId = $(this).val();
        $('#cityId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!stateId) {
            $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');
            return;
        }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function (cities) {
                let html = '<option value="">Select City</option>';
                cities.forEach(function (c) {
                    html += `<option value="${c.id}">${esc(getNameField(c))}</option>`;
                });
                $('#cityId').html(html).trigger('change.select2');
            })
            .fail(function () {
                $('#cityId').html('<option value="">Select City</option>').trigger('change.select2');
            });
    });

    if (UC && UC.countryId) {
        $('#countryId').val(UC.countryId).trigger('change');
    }

    $('#addCreateAccountForm').validate({
        rules: {
            accountName: { required: true, minlength: 2 },
            address1:    { required: true, minlength: 2 },
            countryId:   { required: true },
            stateId:     { required: true },
            cityId:      { required: true },
            email:       { required: true, email: true },
            mobileNo:    { required: true, digits: true, minlength: 10, maxlength: 10 },
            GSTNo: {
                required: function () {
                    return $('#addCreateAccountForm input[name="accountType"]:checked').val() === 'B2B';
                },
                minlength: 15,
                maxlength: 15
            },
        },
        messages: {
            mobileNo: {
                required: "Please enter mobile number",
                digits: "Only digits are allowed",
                minlength: "Mobile number must be 10 digits",
                maxlength: "Mobile number must be 10 digits"
            },
            GSTNo: {
                required: "GST number is required for B2B",
                minlength: "GST number must be 15 characters",
                maxlength: "GST number must be 15 characters"
            },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) target.removeClass('d-none').html(error.text());
            else error.insertAfter(element);
        },
        highlight: function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            const fd = new FormData(form);
            fd.set('type', $('#addCreateAccountForm input[name="accountType"]:checked').val() || 'B2C');

            $('#addCreateAccountSubmitBtn').prop('disabled', true);

            $.ajax({
                url: "{{ route('user-create-account.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function (res) {
                    $('#create-account').modal('hide');
                    form.reset();
                    $('#addCreateAccountForm').validate().resetForm();
                    $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid').removeClass('is-valid is-invalid');
                    toastr.success((res && (res.success || res.message)) || 'Saved successfully');

                    // Party list refresh (agar response me id aaye to wahi select ho jayegi)
                    getCustomerAccount(res && res.id ? res.id : null);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            const el = $(`#addCreateAccountForm [name="${k}"]`);
                            if (!el.length) return;
                            el.addClass('is-invalid');
                            const target = $(`#add-${(el.attr('id') || k)}-error`);
                            if (target.length) target.removeClass('d-none').text(errs[k][0]);
                            else $(`<span class="text-danger small">${esc(errs[k][0])}</span>`).insertAfter(el);
                        });
                    } else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: function () {
                    $('#addCreateAccountSubmitBtn').prop('disabled', false);
                }
            });
        }
    });

});
</script>
@endpush