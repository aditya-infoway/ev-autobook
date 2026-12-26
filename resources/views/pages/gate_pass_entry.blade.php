@extends('layouts.app')
@section('title', isset($gatepass) ? 'Edit Gate Pass' : 'Create Gate Pass')

@section('content')

@php
$isEdit = isset($gatepass);

$uploadFields = [
    ['name' => 'chassisNo',      'image' => 'chassisNoImage',      'label' => 'VIN / Chassis No',         'type' => 'text',   'ph' => 'VIN / Chassis No'],
    ['name' => 'motorNo',        'image' => 'motorNoImage',        'label' => 'Motor No',                 'type' => 'text',   'ph' => 'Motor No'],
    ['name' => 'batteryNo',      'image' => 'batteryNoImage',      'label' => 'Battery No',               'type' => 'text',   'ph' => 'Battery No'],
    ['name' => 'chargerNo',      'image' => 'chargerNoImage',      'label' => 'Charger No',               'type' => 'text',   'ph' => 'Charger No'],
    ['name' => 'registrationNo', 'image' => 'registrationNoImage', 'label' => 'RTO No / Registration No', 'type' => 'text',   'ph' => 'RTO No'],
    ['name' => 'kms',            'image' => 'kmReadingImage',      'label' => 'KM Reading',               'type' => 'number', 'ph' => 'Kilometres'],
];

$voiceOptionsHtml = collect($customerVoiceList)
    ->map(fn($v) => '<option value="' . $v->id . '">' . e($v->customerVoice) . '</option>')
    ->implode('');

$checklistLeft = [
    'frontTyrePressure' => 'Front Tyre Pressure',
    'rearTyrePressure'  => 'Rear Tyre Pressure',
    'screwMissing'      => 'Screw Missing',
    'charger'           => 'Charger',
    'manual'            => 'Manual',
    'lhMirror'          => 'LH Mirror',
    'rhMirror'          => 'RH Mirror',
    'rearNumberPlate'   => 'Rear Number Plate',
];
$checklistRight = [
    'key'              => 'Key',
    'kitchen'          => 'Kitchen',
    'floorMate'        => 'Floor Mate',
    'seatCover'        => 'Seat Cover',
    'helmet'           => 'Helmet',
    'bootSpaceClear'   => 'Boot Space Clear',
    'frontNumberPlate' => 'Front Number Plate',
];

// Edit me saved value, add me default "Yes"
$chkVal = fn($k) => ($preset['checklist'][$k] ?? 'Yes');
@endphp

<style>
    .hidden { display: none !important; }

    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399;
        text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin-bottom: 14px;
    }

    /* ── Image Upload Grid ── */
    .img-upload-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 14px; }
    .img-upload-box {
        border: 2px dashed #cbd5e1; border-radius: 12px; height: 120px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        cursor: pointer; position: relative; overflow: hidden; background: #f8fafc; transition: all .2s ease;
    }
    .img-upload-box:hover { border-color: #003399; background: #eef2ff; }
    .img-upload-box input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2; }
    .img-upload-box .upload-icon { font-size: 26px; color: #cbd5e1; transition: color .2s; }
    .img-upload-box:hover .upload-icon { color: #003399; }
    .img-upload-box .img-box-label {
        font-size: 11px; color: #64748b; margin-top: 6px; text-align: center;
        font-weight: 600; padding: 0 6px; line-height: 1.3;
    }
    .img-upload-box .img-preview-thumb {
        width: 100%; height: 100%; object-fit: cover; border-radius: 10px;
        position: absolute; inset: 0; z-index: 1;
    }
    .img-upload-box .img-remove-btn {
        position: absolute; top: 5px; right: 5px; z-index: 3;
        background: rgba(220,38,38,0.85); color: #fff; border: none; border-radius: 50%;
        width: 22px; height: 22px; font-size: 12px; display: none;
        align-items: center; justify-content: center; cursor: pointer;
    }
    .img-upload-box.has-image .img-remove-btn { display: flex; }
    .img-upload-box.showing-existing .img-remove-btn { display: none !important; } /* server wali image remove nahi hoti */
    .img-upload-box.has-image .upload-icon,
    .img-upload-box.has-image .img-box-label { display: none; }

    /* ── Checklist ── */
    .checklist-table td { vertical-align: middle; }
    .checklist-item-name { font-weight: 600; font-size: 13.5px; color: #1a1a2e; }
    .yn-radio-group { display: flex; gap: 18px; justify-content: center; }
    .yn-radio-group .form-check { margin: 0; }
    .yn-radio-group .form-check-input.yes-radio:checked { background-color: #0f6e56; border-color: #0f6e56; }
    .yn-radio-group .form-check-input.no-radio:checked  { background-color: #dc2626; border-color: #dc2626; }

    /* ── Customer Voice ── */
    .voice-table td, .voice-table th { vertical-align: top; }
    .cp-item { padding: 8px 0; border-bottom: 1px dashed #e2e8f0; }
    .cp-item:last-child { border-bottom: 0; }
    .cp-previews { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
    .cp-thumb { position: relative; width: 70px; height: 70px; }
    .cp-thumb img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; }
    .cp-thumb button {
        position: absolute; top: -6px; right: -6px; width: 20px; height: 20px; border: none; border-radius: 50%;
        background: #dc2626; color: #fff; font-size: 12px; line-height: 1; padding: 0;
    }
    .btn-add-voice {
        background: #eef2ff; border: 1px dashed #003399; color: #003399; border-radius: 8px;
        padding: 6px 16px; font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
    }
    .btn-add-voice:hover { background: #dbe6ff; }

    /* ── Footer ── */
    .gp-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: 1.5rem;
    }
    .btn-gp-submit {
        background: #0f6e56; color: #fff; border: none; border-radius: 8px;
        padding: 9px 26px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: background .2s;
    }
    .btn-gp-submit:hover { background: #0c5945; color: #fff; }
    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }

    .img-upload-item { min-width: 0; }
    .img-upload-item .img-validation-error { display: none; color: #dc2626; font-size: 12px; margin-top: 5px; line-height: 1.3; }
    .img-upload-item .img-validation-error.show { display: block !important; }
    .img-upload-item.has-error .img-upload-box { border-color: #dc2626 !important; background: #fff5f5; }
    .img-upload-item.has-error .img-validation-error { display: block; }
    .invalid-feedback:not(.d-none) { display: block; }

    /* ── Input upload icon ── */
    .field-upload-box { cursor: pointer; min-width: 46px; display: flex; align-items: center; justify-content: center; transition: .2s; }
    .field-upload-box:hover { background: #eef2ff; color: #003399; }
    .field-upload-box.border-success { background: #e9f9ee; border: 1px solid #28a745 !important; }
    .field-upload-box.border-danger  { background: #fdecea; border: 1px solid #dc3545 !important; }

    input.gp-locked { background: #e9ecef !important; cursor: not-allowed; }
    select.gp-locked + .select2-container { cursor: not-allowed; }
    select.gp-locked + .select2-container .select2-selection {
        background: #e9ecef !important; pointer-events: none;
    }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">{{ $isEdit ? 'Edit Gate Pass' : 'Create Gate Pass' }}</div>
        <a href="{{ route('gate-pass') }}" id="backBtn" class="btn btn-primary px-4">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form id="gatepassForm" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
    
        @php $gpType = $isEdit ? ($gatepass->type ?: 'Custom') : 'Appointment'; @endphp

        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-search me-1"></i>Search Party</div>

                <div class="d-flex gap-3 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="typeAppointment"
                               value="Appointment" {{ $gpType === 'Appointment' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="typeAppointment">Appointment</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" id="typeCustom"
                               value="Custom" {{ $gpType === 'Custom' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="typeCustom">Custom</label>
                    </div>
                </div>

                <div id="appointmentWrapper" class="{{ $gpType === 'Custom' ? 'hidden' : '' }}">
                    <label class="form-label fw-bold">Appointment Party</label>
                    <select class="form-select" name="appointmentId" id="appointmentId" style="width:100%">
                        <option value=""></option>
                    </select>
                    <div id="add-appointmentId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>
        </div>

        {{-- ═══════════ GATE PASS + CUSTOMER INFO ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-id-badge-2 me-1"></i>Gate Pass Details</div>
                <div class="row g-3">
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold">Gate Pass No</label>
                        <input type="text" class="form-control" name="gatePassNo" id="gatePassNo"
                               placeholder="Auto Generated" value="{{ $gatePassNo }}" readonly>
                        <div id="add-gatePassNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker require-feild"
                                   placeholder="Select Date" name="gatePassDate" id="gatePassDate"
                                   value="{{ $gpDate ?? '' }}">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                        <div id="add-gatePassDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Time</label>
                        <div class="input-group">
                            <input type="text" class="form-control flatpickr-time" name="gatePassTime"
                                   id="gatePassTime" placeholder="Select Time" value="{{ $gpTime ?? '' }}">
                            <span class="input-group-text time-icon"><i class="fa-solid fa-clock"></i></span>
                        </div>
                        <div id="add-gatePassTime-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Name of Customer</label>
                        <input type="text" class="form-control" name="customerName" id="customerName"
                               placeholder="Customer Name" value="{{ $gatepass->customerName ?? '' }}">
                        <div id="add-customerName-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Mobile No</label>
                        <input type="text" class="form-control" name="mobileNo" id="mobileNo"
                               placeholder="Mobile No" value="{{ $gatepass->mobileNo ?? '' }}">
                        <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <label class="form-label fw-bold">Address</label>
                        <input type="text" class="form-control" name="address" id="address"
                               placeholder="Address" value="{{ $gatepass->address ?? '' }}">
                        <div id="add-address-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════ VEHICLE INFO ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-car me-1"></i>Vehicle Info</div>
                <div class="row g-3">

                    {{-- MODEL --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Model</label>
                        <div id="modelsIdSelect">
                            <select class="form-select select2" name="modelsId" id="modelsId">
                                <option value="">Select Model</option>
                                @foreach($modelList as $model)
                                    <option value="{{ $model->id }}">{{ $model->modelName }}</option>
                                @endforeach
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="input-group hidden" id="modelsIdOther">
                            <input type="text" class="form-control" name="customModelName" id="customModelName"
                                   placeholder="Enter model name" maxlength="100">
                            <button type="button" class="btn btn-outline-danger btn-back-to-list" data-target="modelsId" title="Back to list">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                        <div id="add-modelsId-error" class="invalid-feedback d-none"></div>
                        <div id="add-customModelName-error" class="invalid-feedback d-none"></div>
                    </div>

                    {{-- VARIANT --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Variant</label>
                        <div id="variantIdSelect">
                            <select class="form-select select2" name="variantId" id="variantId">
                                <option value="">Select Variant</option>
                            </select>
                        </div>
                        <div class="input-group hidden" id="variantIdOther">
                            <input type="text" class="form-control" name="customVariantName" id="customVariantName"
                                   placeholder="Enter variant name" maxlength="100">
                            <button type="button" class="btn btn-outline-danger btn-back-to-list" data-target="variantId" title="Back to list">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                        <div id="add-variantId-error" class="invalid-feedback d-none"></div>
                        <div id="add-customVariantName-error" class="invalid-feedback d-none"></div>
                    </div>

                    {{-- COLOUR --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Colour</label>
                        <div id="colourIdSelect">
                            <select class="form-select select2" name="colourId" id="colourId">
                                <option value="">Select Colour</option>
                            </select>
                        </div>
                        <div class="input-group hidden" id="colourIdOther">
                            <input type="text" class="form-control" name="customColourName" id="customColourName"
                                   placeholder="Enter colour name" maxlength="100">
                            <button type="button" class="btn btn-outline-danger btn-back-to-list" data-target="colourId" title="Back to list">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                        <div id="add-colourId-error" class="invalid-feedback d-none"></div>
                        <div id="add-customColourName-error" class="invalid-feedback d-none"></div>
                    </div>

                    @foreach($uploadFields as $f)
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-bold">{{ $f['label'] }}</label>
                            <div class="input-group">
                                <input type="{{ $f['type'] }}" class="form-control"
                                       name="{{ $f['name'] }}" id="{{ $f['name'] }}" placeholder="{{ $f['ph'] }}"
                                       value="{{ $gatepass->{$f['name']} ?? '' }}">
                                <div class="input-group-text field-upload-box" title="Upload {{ $f['label'] }} image">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="{{ $f['image'] }}" id="{{ $f['image'] }}"
                                           class="field-file-input d-none" accept="image/*">
                                </div>
                            </div>
                            <div id="add-{{ $f['name'] }}-error" class="invalid-feedback d-none"></div>
                            <div id="add-{{ $f['image'] }}-error" class="invalid-feedback d-none"></div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        {{-- ═══════════ VEHICLE IMAGES ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-photo me-1"></i>Vehicle Images</div>
                <div class="img-upload-grid" id="imgGrid"></div>
            </div>
        </div>

        {{-- ═══════════ VEHICLE CHECKLIST ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-clipboard-check me-1"></i>Vehicle Checklist</div>
                <div class="row g-3">
                    @foreach([$checklistLeft, $checklistRight] as $group)
                        <div class="col-lg-6">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0 checklist-table">
                                    <tbody>
                                        @foreach($group as $key => $label)
                                            <tr>
                                                <td class="checklist-item-name">{{ $label }}</td>
                                                <td>
                                                    <div class="yn-radio-group">
                                                        <div class="form-check">
                                                            <input class="form-check-input yes-radio" type="radio"
                                                                   name="checklist[{{ $key }}]" id="chk_{{ $key }}_yes" value="Yes"
                                                                   {{ $chkVal($key) === 'Yes' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="chk_{{ $key }}_yes">Yes</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input no-radio" type="radio"
                                                                   name="checklist[{{ $key }}]" id="chk_{{ $key }}_no" value="No"
                                                                   {{ $chkVal($key) === 'No' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="chk_{{ $key }}_no">No</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ═══════════ CUSTOMER VOICE ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-message-2 me-1"></i>Customer Voice</div>
                <div class="table-responsive">
                    <table class="table table-bordered voice-table">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:30%; min-width:220px;">Customer Voice</th>
                                <th style="min-width:280px;">Check Point Type</th>
                                <th style="width:70px;" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="voiceRowsWrapper"></tbody>
                    </table>
                </div>

                <div id="customerVoiceError" class="text-danger" style="display:none; font-size:12px; margin-top:5px;">
                    Please select at least one customer voice.
                </div>

                <button type="button" class="btn-add-voice" id="addVoiceRowBtn">
                    <i class="fa-solid fa-plus"></i> Add Voice
                </button>
            </div>
        </div>

        {{-- ═══════════ SIGN-OFF ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Received By</label>
                        <input type="text" class="form-control" name="receivedBy" id="receivedBy"
                               placeholder="Received By" value="{{ $usercompany->companyName }}" readonly>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Workshop Manager</label>
                        <select class="form-select select2" name="workshopManager" id="workshopManager">
                            <option value="">Select Workshop Manager</option>
                            @foreach($workshopManagerList as $workshop)
                                <option value="{{ $workshop->id }}"
                                    {{ (($gatepass->workshopManager ?? '') == $workshop->id || (!$isEdit && $workshopManagerList->count() == 1)) ? 'selected' : '' }}>
                                    {{ $workshop->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="add-workshopManager-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="gp-footer">
            <button type="submit" id="addGatePassSubmit" class="btn-gp-submit">
                <i class="ti ti-device-floppy me-1"></i> {{ $isEdit ? 'Update' : 'Submit' }}
            </button>
        </div>

    </form>

</div>
</div>

@endsection

@push('scripts')
<script>
$(function () {

    const isEdit = @json($isEdit);
    const preset = @json($preset ?? null);
    let pending  = null;   // edit me variant/colour cascade ke liye

    /* ═══════════════════════════════════════
       Model → Variant → Colour cascade (+ "Other")
    ═══════════════════════════════════════ */
    const otherInputMap = { modelsId: '#customModelName', variantId: '#customVariantName', colourId: '#customColourName' };
    const placeholderMap = { modelsId: 'Select Model', variantId: 'Select Variant', colourId: 'Select Colour' };

    function toggleOther(selId, isOther) {
        $('#' + selId + 'Select').toggleClass('hidden', isOther);
        $('#' + selId + 'Other').toggleClass('hidden', !isOther);

        const $inp = $(otherInputMap[selId]);
        if (isOther) {
            if (!pending) $inp.trigger('focus');
        } else {
            $inp.val('').removeClass('is-invalid is-valid');
            $('#add-' + $inp.attr('id') + '-error').addClass('d-none').text('');
        }
    }

    function forceOther(selId) {
        $('#' + selId)
            .html(`<option value="">${placeholderMap[selId]}</option><option value="other" selected>Other</option>`)
            .val('other')
            .trigger('change.select2');
        toggleOther(selId, true);
    }

    $(document).on('click', '.btn-back-to-list', function () {
        const selId = $(this).data('target');
        $('#' + selId).val('').trigger('change');
    });

    // MODEL
    $('#modelsId').on('change', function () {
        const modelsId = $(this).val();

        if (modelsId === 'other') {
            toggleOther('modelsId', true);
            forceOther('variantId');
            forceOther('colourId');
            return;
        }

        toggleOther('modelsId', false);
        toggleOther('variantId', false);
        toggleOther('colourId', false);

        $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
        $('#variantId').html('<option value="">Loading...</option>').trigger('change.select2');

        if (!modelsId) {
            $('#variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('variant.list') }}",
            method: 'GET',
            data: { modelsId },
            success: function (res) {
                let html = '<option value="">Select Variant</option>';
                (res || []).forEach(function (v) {
                    html += `<option value="${v.id}">${v.variantName}</option>`;
                });
                html += '<option value="other">Other</option>';
                $('#variantId').html(html).trigger('change.select2');

                // EDIT: saved variant select karo
                if (pending && pending.variantId) {
                    const v = String(pending.variantId);
                    pending.variantId = null;
                    $('#variantId').val(v).trigger('change');

                    if (v === 'other') {
                        $('#customVariantName').val(preset.customVariantName || '');
                        $('#customColourName').val(preset.customColourName || '');
                        pending = null;
                    }
                }
            },
            error: function () {
                $('#variantId').html('<option value="">Select Variant</option><option value="other">Other</option>')
                               .trigger('change.select2');
                pending = null;
            }
        });
    });

    // VARIANT
    $('#variantId').on('change', function () {
        const variantId = $(this).val();

        if (variantId === 'other') {
            toggleOther('variantId', true);
            forceOther('colourId');
            return;
        }

        toggleOther('variantId', false);
        toggleOther('colourId', false);
        $('#colourId').html('<option value="">Loading...</option>').trigger('change.select2');

        if (!variantId) {
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('colour.list') }}",
            method: 'GET',
            data: { variantId },
            success: function (res) {
                let html = '<option value="">Select Colour</option>';
                (res || []).forEach(function (c) {
                    html += `<option value="${c.id}">${c.colourName}</option>`;
                });
                html += '<option value="other">Other</option>';
                $('#colourId').html(html).trigger('change.select2');

                // EDIT: saved colour select karo
                if (pending && pending.colourId) {
                    const c = String(pending.colourId);
                    $('#colourId').val(c).trigger('change');
                    if (c === 'other') $('#customColourName').val(preset.customColourName || '');
                    pending = null;
                }
            },
            error: function () {
                $('#colourId').html('<option value="">Select Colour</option><option value="other">Other</option>')
                              .trigger('change.select2');
                pending = null;
                toastr.error('Failed to load colours.');
            }
        });
    });

    // COLOUR
    $('#colourId').on('change', function () {
        toggleOther('colourId', $(this).val() === 'other');
    });

    /* ═══════════════════════════════════════
       VEHICLE IMAGE UPLOAD GRID — 6 boxes
    ═══════════════════════════════════════ */
    const imgFields = [
        { label: 'Front',      name: 'frontImage' },
        { label: 'Rear',       name: 'rearImage' },
        { label: 'LH Side',    name: 'lhSideImage' },
        { label: 'RH Side',    name: 'rhSideImage' },
        { label: 'ODO Meter',  name: 'odoMeterImage' },
        { label: 'Boot Space', name: 'bootSpaceImage' },
    ];

    function buildImgGrid() {
        const $grid = $('#imgGrid').empty();

        imgFields.forEach(function (f, i) {
            $grid.append(`
                <div class="img-upload-item" id="imgItem${i}">
                    <div class="img-upload-box" id="imgBox${i}">
                        <input type="file" name="${f.name}" id="${f.name}" accept="image/*" data-index="${i}">
                        <i class="ti ti-camera-plus upload-icon"></i>
                        <div class="img-box-label">${f.label}</div>
                        <button type="button" class="img-remove-btn" data-index="${i}" title="Remove">
                            <i class="ti ti-x" style="font-size:10px;"></i>
                        </button>
                    </div>
                    <div id="add-${f.name}-error" class="img-validation-error">Please upload ${f.label} image</div>
                </div>
            `);
        });
    }
    buildImgGrid();

    function existingUrl(name) {
        return (preset && preset.images && preset.images[name]) ? preset.images[name] : null;
    }

    $(document).on('change', '#imgGrid input[type=file]', function () {
        const i    = $(this).data('index');
        const file = this.files[0];
        const $item = $('#imgItem' + i);
        const $box  = $('#imgBox' + i);

        if (!file) return;

        $item.removeClass('has-error');
        $item.find('.img-validation-error').removeClass('show').hide().text('');

        const reader = new FileReader();
        reader.onload = function (e) {
            $box.find('.img-preview-thumb').remove();
            $box.addClass('has-image').removeClass('showing-existing');
            $box.append(`<img class="img-preview-thumb" src="${e.target.result}" alt="">`);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '.img-remove-btn', function (e) {
        e.stopPropagation();

        const i     = $(this).data('index');
        const name  = imgFields[i].name;
        const $item = $('#imgItem' + i);
        const $box  = $('#imgBox' + i);

        $box.find('.img-preview-thumb').remove();
        $box.find('input[type=file]').val('');

        // EDIT: naya file hata diya to server wali purani image wapas dikhao
        const old = existingUrl(name);
        if (isEdit && old) {
            $box.addClass('has-image showing-existing')
                .append(`<img class="img-preview-thumb" src="${old}" alt="">`);
            return;
        }

        $box.removeClass('has-image');

        if (!isEdit) {
            $item.addClass('has-error');
            $item.find('.img-validation-error').addClass('show').show()
                 .text('Please upload ' + imgFields[i].label + ' image');
        }
    });

    /* ═══════════════════════════════════════
       Input ke baju wala image upload
    ═══════════════════════════════════════ */
    $(document).on('click', '.field-upload-box', function (e) {
        if (!$(e.target).is('input')) {
            $(this).find('input[type=file]').trigger('click');
        }
    });

    function markFieldBoxOk($box, title) {
        $box.removeClass('border-danger').addClass('border-success').attr('title', title);
        $box.find('i').removeClass().addClass('fa fa-check-circle text-success');
    }

    $(document).on('change', '.field-file-input', function () {
        const file = this.files[0];
        const $box = $(this).closest('.field-upload-box');

        if (file) {
            markFieldBoxOk($box, file.name);
        } else if (existingUrl(this.id)) {
            markFieldBoxOk($box, 'Image already uploaded');
        } else {
            $box.removeClass('border-success').attr('title', 'Upload image');
            $box.find('i').removeClass().addClass('fa fa-upload');
        }

        $(this).valid();
    });

    /* ═══════════════════════════════════════
       CUSTOMER VOICE — dynamic rows
    ═══════════════════════════════════════ */
    const voiceOptionsHtml = @json($voiceOptionsHtml);
    let voiceCounter = 0;

    function addVoiceRow(selected) {
        voiceCounter++;
        const idx = voiceCounter;

        const $row = $(`
            <tr class="voice-row" data-index="${idx}">
                <td>
                    <select class="form-select customer-voice-input" name="customerVoices[${idx}]" style="width:100%;">
                        <option value="">Select Customer Voice</option>
                        ${voiceOptionsHtml}
                    </select>
                </td>
                <td class="checkpoint-cell"><span class="text-muted">Select customer voice</span></td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger btn-remove-voice" data-index="${idx}">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `);

        $('#voiceRowsWrapper').append($row);
        $row.find('select').select2({ width: '100%' });
        if (selected) $row.find('select').val(String(selected)).trigger('change');

        toggleFirstVoiceRemove();
    }

    /* ── Check Point Type + multiple images (optional) ── */
    const voiceCheckpoints = @json($voiceCheckpoints);

    function thumb(url) {
        const $t = $('<div class="cp-thumb"><a target="_blank"><img alt=""></a><button type="button" title="Remove">&times;</button></div>');
        $t.find('img').attr('src', url);
        $t.find('a').attr('href', url);
        return $t;
    }

    function renderCheckpoints($row, voiceId) {
        const $cell = $row.find('.checkpoint-cell').empty();

        if (!voiceId) {
            $cell.html('<span class="text-muted">Select customer voice</span>');
            return;
        }

        // Edit: saved check points pehle, phir master ke naye
        const saved = (preset && preset.checkpoints && preset.checkpoints[voiceId]) || [];
        const list = saved.slice();
        (voiceCheckpoints[voiceId] || []).forEach(function (m) {
            if (!list.some(c => c.key === m.key)) list.push(m);
        });

        if (!list.length) {
            $cell.html('<span class="text-muted">No check point type added</span>');
            return;
        }

        list.forEach(function (cp) {
            const $item = $(`
                <div class="cp-item">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="fw-semibold cp-name"></span>
                        <label class="btn btn-sm btn-outline-primary mb-0">
                            <i class="ti ti-camera-plus me-1"></i>Upload Images
                            <input type="file" class="d-none cp-file" accept=".jpg,.jpeg,.png,.webp" multiple
                                   name="checkpointImages[${voiceId}][${cp.key}][]">
                        </label>
                    </div>
                    <div class="cp-previews"></div>
                </div>`);

            $item.find('.cp-name').text(cp.type);

            (cp.images || []).forEach(function (img) {
                const $t = thumb(img.url).addClass('cp-old');
                $('<input type="hidden">')
                    .attr('name', `keepImages[${voiceId}][${cp.key}][]`)
                    .val(img.path)
                    .appendTo($t);
                $item.find('.cp-previews').append($t);
            });

            $cell.append($item);
        });
    }

    // input.files ko selected list ke saath sync karo
    function syncFiles(input, files) {
        const dt = new DataTransfer();
        files.forEach(f => dt.items.add(f));
        input.files = dt.files;
        $(input).data('files', files);
    }

    // Baar baar choose karne par images judti jaati hain
    $(document).on('change', '.cp-file', function () {
        const input = this;
        const files = ($(input).data('files') || []).slice();
        const $previews = $(input).closest('.cp-item').find('.cp-previews');

        Array.from(input.files).forEach(function (file) {
            if (file.size > 10 * 1024 * 1024) {
                toastr.error(file.name + ' is larger than 10 MB');
                return;
            }
            files.push(file);
            thumb(URL.createObjectURL(file)).data('file', file).appendTo($previews);
        });

        syncFiles(input, files);
    });

    $(document).on('click', '.cp-thumb button', function () {
        const $t = $(this).closest('.cp-thumb');
        const file = $t.data('file');

        if (file) {
            const input = $t.closest('.cp-item').find('.cp-file')[0];
            syncFiles(input, ($(input).data('files') || []).filter(f => f !== file));
        }
        $t.remove();   // purani image ka hidden input bhi hat jata hai
    });

    function showVoiceError(msg) {
        $('#customerVoiceError').text(msg).show();
        $('#voiceRowsWrapper').addClass('customer-voice-error');
    }

    function validateCustomerVoice() {
        const values = [];
        $('#voiceRowsWrapper .customer-voice-input').each(function () {
            const v = ($(this).val() || '').toString().trim();
            if (v !== '') values.push(v);
        });

        if (values.length === 0) { showVoiceError('Please select at least one customer voice.'); return false; }
        if (new Set(values).size !== values.length) { showVoiceError('Same customer voice cannot be selected twice.'); return false; }

        $('#customerVoiceError').hide();
        $('#voiceRowsWrapper').removeClass('customer-voice-error');
        return true;
    }

    $(document).on('change', '.customer-voice-input', function () {
        renderCheckpoints($(this).closest('.voice-row'), $(this).val());

        if (($(this).val() || '') !== '') {
            $('#customerVoiceError').hide();
            $('#voiceRowsWrapper').removeClass('customer-voice-error');
        }
    });

    function toggleFirstVoiceRemove() {
        const $rows = $('#voiceRowsWrapper .voice-row');
        $rows.find('.btn-remove-voice').toggle($rows.length > 1);
    }

    $('#addVoiceRowBtn').on('click', function () {
        addVoiceRow();
        $('#customerVoiceError').hide();
    });

    $(document).on('click', '.btn-remove-voice', function () {
        $(this).closest('.voice-row').remove();
        toggleFirstVoiceRemove();
        validateCustomerVoice();
    });

    // Edit me saved voices, add me ek khali row
    if (preset && preset.voiceIds && preset.voiceIds.length) {
        preset.voiceIds.forEach(function (id) { addVoiceRow(id); });
    } else {
        addVoiceRow();
    }

    /* ═══════════════════════════════════════
       Optional field + conditional image
    ═══════════════════════════════════════ */
    const optionalPairs = {
        chassisNo: 'chassisNoImage', motorNo: 'motorNoImage', batteryNo: 'batteryNoImage',
        chargerNo: 'chargerNoImage', registrationNo: 'registrationNoImage', kms: 'kmReadingImage'
    };

    function hasValue(id) {
        return $.trim($('#' + id).val() || '') !== '';
    }

    // Edit me image pehle se saved ho to dobara required nahi
    function needImg(field, imgField) {
        return hasValue(field) && !existingUrl(imgField);
    }

    let triedSubmit = false;

    $.each(optionalPairs, function (field, imgField) {
        $('#' + field).on('input', function () {
            const $img = $('#' + imgField);

            if (hasValue(field)) {
                if (triedSubmit) $img.valid();
            } else {
                $img.removeClass('is-invalid');
                $('#add-' + imgField + '-error').addClass('d-none').removeClass('show').text('');
                if (!$img[0].files.length && !existingUrl(imgField)) {
                    $img.closest('.field-upload-box').removeClass('border-danger border-success');
                }
            }
        });
    });

    /* ═══════════════════════════════════════
       VALIDATION + SUBMIT
    ═══════════════════════════════════════ */
    // JS me koi error aaye to bhi page reload / URL me data na jaye
    $('#gatepassForm').on('submit', function (e) { e.preventDefault(); });

    // Name me [ ] hone par $('#...') selector crash karta hai, isliye getElementById
    function errorBox(id) {
        return $(document.getElementById('add-' + id + '-error'));
    }

    $('#gatepassForm').validate({
        // Customer voice ka validation alag se hota hai, check point images optional hain
        ignore: '.cp-file, .customer-voice-input, [name^="keepImages"]',
        rules: {
            gatePassNo:   { required: true },
            gatePassDate: { required: true },
            gatePassTime: { required: true },
            customerName: { required: true },
            mobileNo:     { required: true, digits: true, minlength: 10, maxlength: 10 },
            address:      { required: true },
            modelsId:     { required: true },
            variantId:    { required: true },
            colourId:     { required: true },
            chassisNoImage:      { required: function () { return needImg('chassisNo', 'chassisNoImage'); } },
            motorNoImage:        { required: function () { return needImg('motorNo', 'motorNoImage'); } },
            batteryNoImage:      { required: function () { return needImg('batteryNo', 'batteryNoImage'); } },
            chargerNoImage:      { required: function () { return needImg('chargerNo', 'chargerNoImage'); } },
            registrationNoImage: { required: function () { return needImg('registrationNo', 'registrationNoImage'); } },
            kmReadingImage:      { required: function () { return needImg('kms', 'kmReadingImage'); } },
            workshopManager:     { required: true },
            customModelName:   { required: function () { return $('#modelsId').val() === 'other'; } },
            customVariantName: { required: function () { return $('#variantId').val() === 'other'; } },
            customColourName:  { required: function () { return $('#colourId').val() === 'other'; } },
        },
        messages: {
            gatePassNo:   { required: "Please enter Gate Pass No" },
            gatePassDate: { required: "Please select a date" },
            gatePassTime: { required: "Please select a time" },
            modelsId:     { required: "Please select model" },
            variantId:    { required: "Please select variant" },
            colourId:     { required: "Please select colour" },
            customerName: { required: "Please enter customer name" },
            mobileNo: {
                required: "Please enter mobile number",
                digits: "Please enter only digits",
                minlength: "Mobile number must be exactly 10 digits",
                maxlength: "Mobile number must be exactly 10 digits"
            },
            address: { required: "Please enter address" },
            chassisNoImage:      { required: "Please upload chassis no image" },
            motorNoImage:        { required: "Please upload motor no image" },
            batteryNoImage:      { required: "Please upload battery no image" },
            chargerNoImage:      { required: "Please upload charger no image" },
            registrationNoImage: { required: "Please upload RTO / registration no image" },
            kmReadingImage:      { required: "Please upload KM reading image" },
            customModelName:   { required: "Please enter model name" },
            customVariantName: { required: "Please enter variant name" },
            customColourName:  { required: "Please enter colour name" },
            workshopManager:   { required: "Please select Workshop Manager" },
        },
        invalidHandler: function () { triedSubmit = true; },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = errorBox(id);

            if (target.length) {
                target.removeClass('d-none').addClass('show').html(error.text());
                if (element.attr('type') === 'file') {
                    element.closest('.img-upload-item').addClass('has-error');
                }
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (el) {
            $(el).addClass('is-invalid').removeClass('is-valid');
            if ($(el).hasClass('field-file-input')) {
                $(el).closest('.field-upload-box').removeClass('border-success').addClass('border-danger');
            }
        },
        unhighlight: function (el) {
            const $el = $(el);

            $el.removeClass('is-invalid');
            if ($.trim($el.val() || '') !== '') $el.addClass('is-valid');
            else $el.removeClass('is-valid');

            const id = el.id || el.name;
            errorBox(id).addClass('d-none').removeClass('show').text('');

            if (el.type === 'file') {
                $el.closest('.img-upload-item').removeClass('has-error');
            }

            if ($el.hasClass('field-file-input')) {
                const $box = $el.closest('.field-upload-box').removeClass('border-danger');
                if ((el.files && el.files.length) || existingUrl(el.id)) $box.addClass('border-success');
                else $box.removeClass('border-success');
            }
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            if (!validateCustomerVoice()) {
                $('html, body').animate({ scrollTop: $('#voiceRowsWrapper').offset().top - 120 }, 300);
                return false;
            }

            const fd = new FormData(form);

            $.ajax({
                url: isEdit
                    ? "{{ isset($encId) ? route('gate-pass.update', $encId) : '' }}"
                    : "{{ route('gate-pass.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addGatePassSubmit').prop('disabled', true); },
                success: function (res) {
                    if (!isEdit) form.reset();
                    $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                    toastr.success(res?.success || "Data saved successfully.");

                    setTimeout(function () {
                        window.location.href = "{{ route('gate-pass') }}";
                    }, 700);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;

                        Object.keys(errs).forEach(function (field) {
                            if (field.startsWith('checkpointImages')) {
                                toastr.error(errs[field][0]);
                                return;
                            }

                            const el = $(`[name="${field}"]`);
                            if (!el.length) return;

                            el.addClass("is-invalid");

                            let errBox = $(`#add-${el.attr("id")}-error`);
                            if (!errBox.length) {
                                errBox = $(`<span class="text-danger small"></span>`).insertAfter(el);
                            }
                            errBox.text(errs[field][0]).removeClass("d-none").addClass("show");

                            if (el.hasClass('field-file-input')) {
                                el.closest('.field-upload-box').addClass('border-danger');
                            }
                            if (el.attr('type') === 'file') {
                                el.closest('.img-upload-item').addClass('has-error');
                            }
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || "Something went wrong.");
                    }
                },
                complete: function () { $("#addGatePassSubmit").prop("disabled", false); }
            });
        }
    });

    /* ═══════════════════════════════════════
       EDIT MODE: saved data fill karo
    ═══════════════════════════════════════ */
    if (preset) {

        // Existing images: grid + input ke baju wale icon
        $.each(preset.images || {}, function (name, url) {
            const idx = imgFields.findIndex(f => f.name === name);

            if (idx > -1) {
                $('#imgBox' + idx).addClass('has-image showing-existing')
                    .append(`<img class="img-preview-thumb" src="${url}" alt="">`);
            } else {
                markFieldBoxOk($('#' + name).closest('.field-upload-box'), 'Image already uploaded');
            }
        });

        // Model -> Variant -> Colour
        if (preset.modelsId) {
            pending = { variantId: preset.variantId, colourId: preset.colourId };

            $('#modelsId').val(String(preset.modelsId)).trigger('change');

            if (String(preset.modelsId) === 'other') {
                $('#customModelName').val(preset.customModelName || '');
                $('#customVariantName').val(preset.customVariantName || '');
                $('#customColourName').val(preset.customColourName || '');
                pending = null;
            }
        }
    }

        /* ═══════════════════════════════════════
       APPOINTMENT / CUSTOM
    ═══════════════════════════════════════ */
    const savedAppointmentId = @json($gatepass->appointmentId ?? null);
    let appointmentFilled = !!savedAppointmentId;

    let lockData = {};   // selected appointment ka data

    function isAppointment() {
        return $('input[name="type"]:checked').val() === 'Appointment';
    }

    // Jis field me appointment se value aayi hai, sirf wahi readonly hogi
    function refreshLocks() {
        const textFields = {
            customerName:   lockData.accountName,
            mobileNo:       lockData.mobileNo,
            address:        lockData.address1 || lockData.cityName,
            chassisNo:      lockData.chassisNo,
            motorNo:        lockData.motorNo,
            batteryNo:      lockData.batteryNo,
            chargerNo:      lockData.chargerNo,
            registrationNo: lockData.registrationNo
        };

        $.each(textFields, function (id, source) {
            const $el = $('#' + id);
            let lock = isAppointment() && !!source && $.trim($el.val()) !== '';

            // Galat mobile no lock ho gaya to form submit nahi hoga
            if (id === 'mobileNo') lock = lock && /^\d{10}$/.test($el.val());

            $el.prop('readonly', lock).toggleClass('gp-locked', lock);
        });

        // Select readonly nahi hota, aur disabled karne par database me save nahi hoga
        ['modelsId', 'variantId', 'colourId'].forEach(function (id) {
            const $el  = $('#' + id);
            const lock = isAppointment() && !!lockData[id] && String($el.val()) === String(lockData[id]);

            $el.toggleClass('gp-locked', lock);
            $el.next('.select2-container').find('.select2-selection').attr('tabindex', lock ? -1 : 0);
        });
    }

    $('#modelsId, #variantId, #colourId')
        .on('change.gpLock', refreshLocks)
        .on('select2:opening', function (e) {
            if ($(this).hasClass('gp-locked')) e.preventDefault();
        });

    $('#appointmentId').rules('add', {
        required: isAppointment,
        messages: { required: 'Please select appointment party' }
    });

    $.getJSON("{{ route('gate-pass.appointments') }}")
        .done(function (res) {
            const list = (res.data || []).map(function (r) {
                return $.extend({}, r, {
                    id: r.appointmentId,
                    text: [r.accountName, r.mobileNo, r.registrationNo, r.chassisNo, r.visitDate]
                            .filter(Boolean).join(' | ')
                });
            });

            $('#appointmentId').select2({
                width: '100%',
                placeholder: 'Search by name, mobile, registration no or chassis no...',
                allowClear: true,
                data: list
            });

            // Edit: saved party sirf dikhani hai, data dobara fill nahi karna
            if (savedAppointmentId) {
                $('#appointmentId').val(String(savedAppointmentId)).trigger('change.select2');
                lockData = list.find(r => String(r.id) === String(savedAppointmentId)) || {};
                refreshLocks();
            }
        })
        .fail(function () { toastr.error('Failed to load appointment list.'); });

    function fillFromAppointment(d) {
        const values = {
            customerName:   d.accountName,
            mobileNo:       d.mobileNo,
            address:        [d.address1, d.cityName].filter(Boolean).join(', '),
            chassisNo:      d.chassisNo,
            motorNo:        d.motorNo,
            batteryNo:      d.batteryNo,
            chargerNo:      d.chargerNo,
            registrationNo: d.registrationNo
        };

        $.each(values, function (id, val) {
            $('#' + id).val(val || '').trigger('input');
        });

        // Model -> Variant -> Colour (existing cascade use hoga)
        pending = (d.modelsId && d.variantId)
            ? { variantId: d.variantId, colourId: d.colourId }
            : null;
        lockData = d;
        $('#modelsId').val(d.modelsId ? String(d.modelsId) : '').trigger('change');
        refreshLocks();

        appointmentFilled = true;
    }

    function clearAppointmentData() {
        if (!appointmentFilled) return;   // manual typed data delete nahi hoga

        fillFromAppointment({});
        appointmentFilled = false;
    }

    $('#appointmentId')
        .on('select2:select', function (e) {
            fillFromAppointment(e.params.data);
            $(this).valid();
        })
        .on('select2:clear', clearAppointmentData);

    $('input[name="type"]').on('change', function () {
        $('#appointmentWrapper').toggleClass('hidden', !isAppointment());

        if (!isAppointment()) {
            $('#appointmentId').val(null).trigger('change.select2');
            clearAppointmentData();
        }
    });

});
</script>
@endpush