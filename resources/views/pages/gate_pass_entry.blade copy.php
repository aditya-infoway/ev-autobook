@extends('layouts.app')
@section('title', 'Create Gate Pass')

@section('content')

@php
$uploadFields = [
    ['name' => 'chassisNo',      'image' => 'chassisNoImage',      'label' => 'VIN / Chassis No',        'type' => 'text',   'ph' => 'VIN / Chassis No'],
    ['name' => 'motorNo',        'image' => 'motorNoImage',        'label' => 'Motor No',                'type' => 'text',   'ph' => 'Motor No'],
    ['name' => 'batteryNo',      'image' => 'batteryNoImage',      'label' => 'Battery No',              'type' => 'text',   'ph' => 'Battery No'],
    ['name' => 'chargerNo',      'image' => 'chargerNoImage',      'label' => 'Charger No',              'type' => 'text',   'ph' => 'Charger No'],
    ['name' => 'registrationNo', 'image' => 'registrationNoImage', 'label' => 'RTO No / Registration No','type' => 'text',   'ph' => 'RTO No'],
    ['name' => 'kms',            'image' => 'kmReadingImage',      'label' => 'KM Reading',              'type' => 'number', 'ph' => 'Kilometres'],
];

$voiceOptionsHtml = collect($customerVoiceList)
    ->map(fn($v) => '<option value="' . $v->id . '">' . e($v->customerVoice) . '</option>')
    ->implode('');

@endphp

<style>
    .hidden { display: none !important; }

    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399;
        text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px;
        border-bottom: 2px solid #e8f0fe;
        margin-bottom: 14px;
    }

    /* ── Image Upload Grid ── */
    .img-upload-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 14px;
    }
    .img-upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        height: 120px;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        cursor: pointer; position: relative; overflow: hidden;
        background: #f8fafc;
        transition: all .2s ease;
    }
    .img-upload-box:hover { border-color: #003399; background: #eef2ff; }
    .img-upload-box input[type=file] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2;
    }
    .img-upload-box .upload-icon { font-size: 26px; color: #cbd5e1; transition: color .2s; }
    .img-upload-box:hover .upload-icon { color: #003399; }
    .img-upload-box .img-box-label {
        font-size: 11px; color: #64748b; margin-top: 6px;
        text-align: center; font-weight: 600; padding: 0 6px; line-height: 1.3;
    }
    .img-upload-box .img-preview-thumb {
        width: 100%; height: 100%; object-fit: cover;
        border-radius: 10px; position: absolute; inset: 0; z-index: 1;
    }
    .img-upload-box .img-remove-btn {
        position: absolute; top: 5px; right: 5px; z-index: 3;
        background: rgba(220,38,38,0.85); color: #fff; border: none;
        border-radius: 50%; width: 22px; height: 22px;
        font-size: 12px; display: none;
        align-items: center; justify-content: center; cursor: pointer;
    }
    .img-upload-box.has-image .img-remove-btn { display: flex; }
    .img-upload-box.has-image .upload-icon,
    .img-upload-box.has-image .img-box-label { display: none; }

    /* ── Checklist ── */
    .checklist-table td { vertical-align: middle; }
    .checklist-item-name { font-weight: 600; font-size: 13.5px; color: #1a1a2e; }
    .yn-radio-group { display: flex; gap: 18px; justify-content: center; }
    .yn-radio-group .form-check { margin: 0; }
    .yn-radio-group .form-check-input.yes-radio:checked { background-color: #0f6e56; border-color: #0f6e56; }
    .yn-radio-group .form-check-input.no-radio:checked  { background-color: #dc2626; border-color: #dc2626; }

    /* ── Customer Voice dynamic rows ── */
    .voice-row { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
    .voice-row .btn-remove-voice { flex-shrink: 0; }
    .btn-add-voice {
        background: #eef2ff; border: 1px dashed #003399; color: #003399;
        border-radius: 8px; padding: 6px 16px; font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
    }
    .btn-add-voice:hover { background: #dbe6ff; }

    /* ── Footer buttons ── */
    .gp-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: 1.5rem;
    }
    .btn-gp-submit {
        background: #0f6e56; color: #fff; border: none;
        border-radius: 8px; padding: 9px 26px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px;
        cursor: pointer; transition: background .2s;
    }
    .btn-gp-submit:hover { background: #0c5945; color: #fff; }

    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }

    .img-upload-item {
        min-width: 0;
    }

    .img-upload-item .img-validation-error {
        display: none;
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
        line-height: 1.3;
    }

    .img-upload-item .img-validation-error.show {
        display: block !important;
    }

    .img-upload-item.has-error .img-upload-box {
        border-color: #dc2626 !important;
        background: #fff5f5;
    }

    .img-upload-item.has-error .img-validation-error {
        display: block;
    }

    .voice-validation-error {
        display: none;
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    .voice-validation-error.show {
        display: block;
    }
    .invalid-feedback:not(.d-none) { 
        display: block; 
    }

    /* ── Input upload icon ── */
    .field-upload-box {
        cursor: pointer; min-width: 46px;
        display: flex; align-items: center; justify-content: center;
        transition: .2s;
    }
    .field-upload-box:hover { background: #eef2ff; color: #003399; }
    .field-upload-box.border-success { background: #e9f9ee; border: 1px solid #28a745 !important; }
    .field-upload-box.border-danger  { background: #fdecea; border: 1px solid #dc3545 !important; }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">Create Gate Pass</div>
        <a href="{{ route('gate-pass') }}" id="backBtn" class="btn btn-primary px-4">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form id="gatepassForm" enctype="multipart/form-data" autocomplete="off">
        @csrf

        {{-- ═══════════ GATE PASS + CUSTOMER INFO ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-id-badge-2 me-1"></i>Gate Pass Details</div>
                <div class="row g-3">
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold">Gate Pass No</label>
                        <input type="text" class="form-control" name="gatePassNo" id="gatePassNo" placeholder="Auto Generated" value="{{ $gatePassNo }}" readonly>
                        <div id="add-gatePassNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker require-feild"
                                placeholder="Select Date" name="gatePassDate" id="gatePassDate">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-gatePassDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Time</label>
                        <div class="input-group">
                            <input type="text" class="form-control flatpickr-time" name="gatePassTime" id="gatePassTime" placeholder="Select Time">
                            <span class="input-group-text time-icon">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                        </div>
                        <div id="add-gatePassTime-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Name of Customer</label>
                        <input type="text" class="form-control" name="customerName" id="customerName" placeholder="Customer Name">
                        <div id="add-customerName-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Mobile No</label>
                        <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Mobile No">
                        <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <label class="form-label fw-bold">Address</label>
                        <input type="text" class="form-control" name="address" id="address" placeholder="Address">
                        <div id="add-address-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════ PARTY & VEHICLE INFO ═══════════ --}}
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
                                    name="{{ $f['name'] }}" id="{{ $f['name'] }}" placeholder="{{ $f['ph'] }}">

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

                    {{-- ── Table 1: Vehicle Parts ── --}}
                    <div class="col-lg-6">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 checklist-table" id="checklistTablePart1">
                                <tbody>
                                    <tr>
                                        <td class="checklist-item-name">Front Tyre Pressure</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[frontTyrePressure]" id="chk_frontTyrePressure_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_frontTyrePressure_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[frontTyrePressure]" id="chk_frontTyrePressure_no" value="No">
                                                    <label class="form-check-label" for="chk_frontTyrePressure_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Rear Tyre Pressure</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[rearTyrePressure]" id="chk_rearTyrePressure_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_rearTyrePressure_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[rearTyrePressure]" id="chk_rearTyrePressure_no" value="No">
                                                    <label class="form-check-label" for="chk_rearTyrePressure_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Screw Missing</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[screwMissing]" id="chk_screwMissing_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_screwMissing_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[screwMissing]" id="chk_screwMissing_no" value="No">
                                                    <label class="form-check-label" for="chk_screwMissing_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Charger</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[charger]" id="chk_charger_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_charger_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[charger]" id="chk_charger_no" value="No">
                                                    <label class="form-check-label" for="chk_charger_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Manual</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[manual]" id="chk_manual_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_manual_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[manual]" id="chk_manual_no" value="No">
                                                    <label class="form-check-label" for="chk_manual_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">LH Mirror</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[lhMirror]" id="chk_lhMirror_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_lhMirror_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[lhMirror]" id="chk_lhMirror_no" value="No">
                                                    <label class="form-check-label" for="chk_lhMirror_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">RH Mirror</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[rhMirror]" id="chk_rhMirror_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_rhMirror_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[rhMirror]" id="chk_rhMirror_no" value="No">
                                                    <label class="form-check-label" for="chk_rhMirror_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Rear Number Plate</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[rearNumberPlate]" id="chk_rearNumberPlate_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_rearNumberPlate_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[rearNumberPlate]" id="chk_rearNumberPlate_no" value="No">
                                                    <label class="form-check-label" for="chk_rearNumberPlate_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ── Table 2: Accessories / Interior ── --}}
                    <div class="col-lg-6">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 checklist-table" id="checklistTablePart2">
                                <tbody>
                                    <tr>
                                        <td class="checklist-item-name">Key</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[key]" id="chk_key_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_key_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[key]" id="chk_key_no" value="No">
                                                    <label class="form-check-label" for="chk_key_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Kitchen</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[kitchen]" id="chk_kitchen_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_kitchen_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[kitchen]" id="chk_kitchen_no" value="No">
                                                    <label class="form-check-label" for="chk_kitchen_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Floor Mate</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[floorMate]" id="chk_floorMate_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_floorMate_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[floorMate]" id="chk_floorMate_no" value="No">
                                                    <label class="form-check-label" for="chk_floorMate_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Seat Cover</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[seatCover]" id="chk_seatCover_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_seatCover_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[seatCover]" id="chk_seatCover_no" value="No">
                                                    <label class="form-check-label" for="chk_seatCover_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Helmet</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[helmet]" id="chk_helmet_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_helmet_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[helmet]" id="chk_helmet_no" value="No">
                                                    <label class="form-check-label" for="chk_helmet_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Boot Space Clear</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[bootSpaceClear]" id="chk_bootSpaceClear_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_bootSpaceClear_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[bootSpaceClear]" id="chk_bootSpaceClear_no" value="No">
                                                    <label class="form-check-label" for="chk_bootSpaceClear_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="checklist-item-name">Front Number Plate</td>
                                        <td>
                                            <div class="yn-radio-group">
                                                <div class="form-check">
                                                    <input class="form-check-input yes-radio" type="radio"
                                                        name="checklist[frontNumberPlate]" id="chk_frontNumberPlate_yes" value="Yes" checked>
                                                    <label class="form-check-label" for="chk_frontNumberPlate_yes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input no-radio" type="radio"
                                                        name="checklist[frontNumberPlate]" id="chk_frontNumberPlate_no" value="No">
                                                    <label class="form-check-label" for="chk_frontNumberPlate_no">No</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ═══════════ CUSTOMER VOICE (dynamic) ═══════════ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-message-2 me-1"></i>Customer Voice</div>
                <div id="voiceRowsWrapper"></div>

                <div id="customerVoiceError"
                    class="text-danger"
                    style="display:none; font-size:12px; margin-top:5px;">
                    Please enter at least one customer voice.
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
                        <input type="text" class="form-control" name="receivedBy" id="receivedBy" placeholder="Received By" value="{{ $usercompany->companyName }}" readonly>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Workshop Manager</label>
                        <select class="form-select select2" name="workshopManager" id="workshopManager">
                            <option value="">Select Model</option>
                            @foreach($workshopManagerList as $workshop)
                                <option value="{{ $workshop->id }}"
                                    {{ $workshopManagerList->count() == 1 ? 'selected' : '' }}>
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
                <i class="ti ti-device-floppy me-1"></i> Submit
            </button>
        </div>

    </form>

</div>{{-- /main-wrapper --}}
</div>{{-- /page-wrapper --}}

@endsection

@push('scripts')
<script>
$(function () {

    /* ═══════════════════════════════════════
    Model → Variant → Colour cascade  (+ "Other" support)
    ═══════════════════════════════════════ */
    const otherInputMap = {
        modelsId:  '#customModelName',
        variantId: '#customVariantName',
        colourId:  '#customColourName'
    };
    const placeholderMap = {
        modelsId:  'Select Model',
        variantId: 'Select Variant',
        colourId:  'Select Colour'
    };

    // dropdown <-> input toggle
    function toggleOther(selId, isOther) {
        $('#' + selId + 'Select').toggleClass('hidden', isOther);
        $('#' + selId + 'Other').toggleClass('hidden', !isOther);

        const $inp = $(otherInputMap[selId]);
        if (isOther) {
            $inp.trigger('focus');
        } else {
            $inp.val('').removeClass('is-invalid is-valid');
            $('#add-' + $inp.attr('id') + '-error').addClass('d-none').text('');
        }
    }

    // dropdown me sirf "Other" rakho aur auto-select karke input dikha do
    function forceOther(selId) {
        $('#' + selId)
            .html(`<option value="">${placeholderMap[selId]}</option><option value="other" selected>Other</option>`)
            .val('other')
            .trigger('change.select2');
        toggleOther(selId, true);
    }

    // ✕ button → wapas dropdown list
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
            },
            error: function () {
                $('#variantId').html('<option value="">Select Variant</option><option value="other">Other</option>')
                            .trigger('change.select2');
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
            },
            error: function () {
                $('#colourId').html('<option value="">Select Colour</option><option value="other">Other</option>')
                            .trigger('change.select2');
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
        const $grid = $('#imgGrid');
        $grid.empty();

        imgFields.forEach(function (f, i) {
            $grid.append(`
                <div class="img-upload-item" id="imgItem${i}">
                    
                    <div class="img-upload-box" id="imgBox${i}">
                        
                        <input type="file"
                            name="${f.name}"
                            id="${f.name}"
                            accept="image/*"
                            data-index="${i}">

                        <i class="ti ti-camera-plus upload-icon"></i>

                        <div class="img-box-label">
                            ${f.label}
                        </div>

                        <button type="button"
                                class="img-remove-btn"
                                data-index="${i}"
                                title="Remove">
                            <i class="ti ti-x" style="font-size:10px;"></i>
                        </button>

                    </div>

                    <div id="add-${f.name}-error"
                        class="img-validation-error">
                        Please upload ${f.label} image
                    </div>

                </div>
            `);
        });
    }
    buildImgGrid();

    $(document).on('change', '#imgGrid input[type=file]', function () {

        const i = $(this).data('index');
        const file = this.files[0];

        const $item = $('#imgItem' + i);
        const $box = $('#imgBox' + i);

        if (!file) {
            return;
        }

        // Remove validation error
        $item.removeClass('has-error');

        $item.find('.img-validation-error')
            .removeClass('show')
            .hide()
            .text('');

        const reader = new FileReader();

        reader.onload = function (e) {

            $box.find('.img-preview-thumb').remove();

            $box.addClass('has-image');

            $box.append(`
                <img class="img-preview-thumb"
                    src="${e.target.result}"
                    alt="">
            `);
        };

        reader.readAsDataURL(file);
    });

    $(document).on('click', '.img-remove-btn', function (e) {

        e.stopPropagation();

        const i = $(this).data('index');

        const $item = $('#imgItem' + i);
        const $box = $('#imgBox' + i);

        $box.removeClass('has-image');

        $box.find('.img-preview-thumb').remove();

        $box.find('input[type=file]').val('');

        // Show validation again
        $item.addClass('has-error');

        $item.find('.img-validation-error')
            .addClass('show')
            .show()
            .text('Please upload ' + imgFields[i].label + ' image');
    });

    /* ═══════════════════════════════════════
    Input ke baju wala image upload
    ═══════════════════════════════════════ */
    $(document).on('click', '.field-upload-box', function (e) {
        if (!$(e.target).is('input')) {
            $(this).find('input[type=file]').trigger('click');
        }
    });

    $(document).on('change', '.field-file-input', function () {
        const file = this.files[0];
        const $box = $(this).closest('.field-upload-box');

        if (file) {
            $box.removeClass('border-danger').addClass('border-success').attr('title', file.name);
            $box.find('i').removeClass().addClass('fa fa-check-circle text-success');
        } else {
            // user ne file dialog cancel kiya
            $box.removeClass('border-success').attr('title', 'Upload image');
            $box.find('i').removeClass().addClass('fa fa-upload');
        }

        $(this).valid();   // turant validate, taaki error/green state update ho
    });

    /* ═══════════════════════════════════════
    CUSTOMER VOICE — dynamic rows from master (default 1, + to add)
    ═══════════════════════════════════════ */
    const voiceOptionsHtml = @json($voiceOptionsHtml);
    let voiceCounter = 0;

    function addVoiceRow() {
        voiceCounter++;
        const idx = voiceCounter;

        const $row = $(`
            <div class="voice-row" data-index="${idx}">
                <div style="flex:1; min-width:0;">
                    <select class="form-select customer-voice-input"
                            name="customerVoices[${idx}]"
                            style="width:100%;">
                        <option value="">Select Customer Voice</option>
                        ${voiceOptionsHtml}
                    </select>
                </div>

                <button type="button"
                        class="btn btn-sm btn-danger btn-remove-voice"
                        data-index="${idx}">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `);

        $('#voiceRowsWrapper').append($row);
        $row.find('select').select2({ width: '100%' });

        toggleFirstVoiceRemove();
    }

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

        if (values.length === 0) {
            showVoiceError('Please select at least one customer voice.');
            return false;
        }

        if (new Set(values).size !== values.length) {
            showVoiceError('Same customer voice cannot be selected twice.');
            return false;
        }

        $('#customerVoiceError').hide();
        $('#voiceRowsWrapper').removeClass('customer-voice-error');
        return true;
    }

    $(document).on('change', '.customer-voice-input', function () {
        if (($(this).val() || '') !== '') {
            $('#customerVoiceError').hide();
            $('#voiceRowsWrapper').removeClass('customer-voice-error');
        }
    });

    function toggleFirstVoiceRemove() {
        const $rows = $('#voiceRowsWrapper .voice-row');
        // Minimum 1 row always stays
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

    // Default: one voice row
    addVoiceRow();

    /* ═══════════════════════════════════════
    Optional field + conditional image
    ═══════════════════════════════════════ */
    const optionalPairs = {
        chassisNo:      'chassisNoImage',
        motorNo:        'motorNoImage',
        batteryNo:      'batteryNoImage',
        chargerNo:      'chargerNoImage',
        registrationNo: 'registrationNoImage',
        kms:            'kmReadingImage'
    };

    function hasValue(id) {
        return $.trim($('#' + id).val() || '') !== '';
    }

    let triedSubmit = false;

    // input me value likhte/hatate hi image ka status update ho
    $.each(optionalPairs, function (field, imgField) {
        $('#' + field).on('input', function () {
            const $img = $('#' + imgField);

            if (hasValue(field)) {
                // submit try ho chuka hai to turant image error dikhao
                if (triedSubmit) $img.valid();
            } else {
                // value hata di -> image ka error hata do
                $img.removeClass('is-invalid');
                $('#add-' + imgField + '-error').addClass('d-none').removeClass('show').text('');
                if (!$img[0].files.length) {
                    $img.closest('.field-upload-box').removeClass('border-danger border-success');
                }
            }
        });
    });

    /* ═══════════════════════════════════════
       FORM SUBMIT
    ═══════════════════════════════════════ */
    // Add validation
        $('#gatepassForm').validate({
            ignore: [],
            rules: {
                gatePassNo: {
                    required: true
                },
                gatePassDate: {
                    required: true
                },
                gatePassTime: {
                    required: true
                },
                customerName: {
                    required: true
                },
                mobileNo: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 10
                },
                address: {
                    required: true
                },
                modelsId: {
                    required: true
                },
                variantId: {
                    required: true
                },
                colourId: {
                    required: true
                },
                chassisNoImage:      { required: function () { return hasValue('chassisNo'); } },
                motorNoImage:        { required: function () { return hasValue('motorNo'); } },
                batteryNoImage:      { required: function () { return hasValue('batteryNo'); } },
                chargerNoImage:      { required: function () { return hasValue('chargerNo'); } },
                registrationNoImage: { required: function () { return hasValue('registrationNo'); } },
                kmReadingImage:      { required: function () { return hasValue('kms'); } },
                workshopManager:     { required: true },
                customModelName: {
                    required: function () { return $('#modelsId').val() === 'other'; }
                },
                customVariantName: {
                    required: function () { return $('#variantId').val() === 'other'; }
                },
                customColourName: {
                    required: function () { return $('#colourId').val() === 'other'; }
                },
            },
            messages: {
                gatePassNo: {
                    required: "Please enter Gate Pass No"
                },
                gatePassDate: {
                    required: "Please select a date"
                },
                gatePassTime: {
                    required: "Please select a time"
                },
                modelsId: {
                    required: "Please select model"
                },
                variantId: {
                    required: "Please select variant"
                },
                colourId: {
                    required: "Please select colour"
                },
                customerName: {
                    required: "Please enter customer name"
                },
                mobileNo: {
                    required: "Please enter mobile number",
                    digits: "Please enter only digits",
                    minlength: "Mobile number must be exactly 10 digits",
                    maxlength: "Mobile number must be exactly 10 digits"
                },
                address: {
                    required: "Please enter address"
                },
                chassisNoImage:      { required: "Please upload chassis no image" },
                motorNoImage:        { required: "Please upload motor no image" },
                batteryNoImage:      { required: "Please upload battery no image" },
                chargerNoImage:      { required: "Please upload charger no image" },
                registrationNoImage: { required: "Please upload RTO / registration no image" },
                kmReadingImage:      { required: "Please upload KM reading image" },
                customModelName:   { required: "Please enter model name" },
                customVariantName: { required: "Please enter variant name" },
                customColourName:  { required: "Please enter colour name" },
                workshopManager:  { required: "Please select Workshop Manager" },
            },
            invalidHandler: function () {
                triedSubmit = true;
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {

                const id = element.attr('id') || element.attr('name');
                const target = $(`#add-${id}-error`);

                if (target.length) {

                    target
                        .removeClass('d-none')
                        .addClass('show')
                        .html(error.text());

                    // Image validation ke liye parent box red karo
                    if (element.attr('type') === 'file') {
                        element.closest('.img-upload-item').addClass('has-error');
                    }

                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
                if ($(el).hasClass('field-file-input')) {
                    $(el).closest('.field-upload-box').removeClass('border-success').addClass('border-danger');
                }
            },
            unhighlight: function (el) {
                const $el = $(el);

                // sirf tab green jab value/file sach me ho
                $el.removeClass('is-invalid');
                if ($.trim($el.val() || '') !== '') $el.addClass('is-valid');
                else $el.removeClass('is-valid');

                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').removeClass('show').text('');

                if (el.type === 'file') {
                    $el.closest('.img-upload-item').removeClass('has-error');
                }

                if ($el.hasClass('field-file-input')) {
                    const $box = $el.closest('.field-upload-box').removeClass('border-danger');
                    if (el.files && el.files.length) $box.addClass('border-success');
                    else $box.removeClass('border-success');
                }
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                if (!validateCustomerVoice()) {
                    $('html, body').animate({
                        scrollTop: $('#voiceRowsWrapper').offset().top - 120
                    }, 300);

                    return false;
                }

                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('gate-pass.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addGatePassSubmit').prop('disabled', true);
                    },
                    success: function(res) {

                        // Reset all forms
                        form.reset();

                        // Clear validation
                        $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                        // if (typeof table !== "undefined") table.ajax.reload(null, false);

                        if (res?.success) {
                            toastr.success(res.success);
                        } else {
                            toastr.success("Data saved successfully.");
                        }

                        setTimeout(function () {
                            window.location.href = "{{ route('gate-pass') }}";
                        }, 700);
                    },

                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;

                            Object.keys(errs).forEach(function(field) {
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
                            toastr.error("Something went wrong.");
                        }
                    },

                    complete: function() {
                        $("#addGatePassSubmit").prop("disabled", false);
                    }
                });

            } // submitHandler
        });

});
</script>
@endpush