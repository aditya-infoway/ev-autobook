@extends('employee.layouts.app')
@section('title', 'Create Job Card')

@section('content')

<style>
    .hidden { display: none !important; }

    /* ── Stepper ── */
    .jc-stepper {
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 32px;
        margin-bottom: 24px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .jc-step { display: flex; align-items: center; }
    .jc-step-inner { display: flex; flex-direction: column; align-items: center; gap: 5px; }
    .jc-step-circle {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; font-weight: 700;
        border: 2px solid #cbd5e1;
        background: #fff; color: #94a3b8;
        transition: all .3s ease;
    }
    .jc-step-circle.active  { border-color: #003399; background: #003399; color: #fff; }
    .jc-step-circle.done    { border-color: #0f6e56; background: #0f6e56; color: #fff; }
    .jc-step-label { font-size: 12px; font-weight: 500; color: #94a3b8; white-space: nowrap; }
    .jc-step-label.active   { color: #003399; font-weight: 600; }
    .jc-step-label.done     { color: #0f6e56; }
    .jc-step-line { flex: 1; height: 2px; background: #e2e8f0; margin: 0 10px; margin-bottom: 18px; transition: background .3s; }
    .jc-step-line.done { background: #0f6e56; }

    /* ── Panels ── */
    .jc-panel { display: none; }
    .jc-panel.active { display: block; }

    /* ── Section label ── */
    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399;
        text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px;
        border-bottom: 2px solid #e8f0fe;
        margin-bottom: 14px;
    }

    /* ── Search Dropdown ── */
    #searchDropdown {
        border: 1px solid #dee2e6 !important;
        border-radius: 10px !important;
        box-shadow: 0 6px 24px rgba(0,0,0,0.10) !important;
        background: #fff !important;
        overflow: hidden;
    }
    .search-result-item { transition: background 0.15s ease; }
    .search-result-item:hover { background-color: #f0f4ff !important; }
    .search-result-item:last-child { border-bottom: none !important; }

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

    /* ── Footer buttons ── */
    .jc-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: 1.5rem;
    }
    .btn-jc-next {
        background: #003399; color: #fff; border: none;
        border-radius: 8px; padding: 9px 26px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px;
        cursor: pointer; transition: background .2s;
    }
    .btn-jc-next:hover { background: #1748c4; color: #fff; }
    .btn-jc-back {
        background: #fff; color: #64748b;
        border: 1px solid #e2e8f0; border-radius: 8px;
        padding: 9px 22px; font-size: 14px; font-weight: 500; cursor: pointer;
    }
    .btn-jc-back:hover { background: #f8fafc; }

    /* ── Mobile ── */
    @media (max-width: 767px) {
        .filter-row { display: none !important; }
        .mobile-add-card { display: block !important; }
        .jc-stepper { padding: 14px 12px; }
        .jc-step-label { font-size: 10px; }
    }
    .mobile-add-card { display: none; }

    #backBtn {
        position: fixed; top: 80px; right: 30px; z-index: 1050;
    }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">Create Job Card</div>
        <a href="{{ route('employee.workshopmanager.job-card') }}" id="backBtn" class="btn btn-primary px-4">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    {{-- ═══════════ STEPPER ═══════════ --}}
    <div class="jc-stepper">
        <div class="jc-step">
            <div class="jc-step-inner">
                <div class="jc-step-circle active" id="sc1">1</div>
                <div class="jc-step-label active" id="sl1">Job Card Details</div>
            </div>
        </div>
        <div class="jc-step-line" id="line1"></div>
        <div class="jc-step">
            <div class="jc-step-inner">
                <div class="jc-step-circle" id="sc2">2</div>
                <div class="jc-step-label" id="sl2">Images</div>
            </div>
        </div>
        <div class="jc-step-line" id="line2"></div>
        <div class="jc-step">
            <div class="jc-step-inner">
                <div class="jc-step-circle" id="sc3">3</div>
                <div class="jc-step-label" id="sl3">Estimate</div>
            </div>
        </div>
    </div>

    <form id="appointmentForm" enctype="multipart/form-data" autocomplete="off">
        @csrf

        {{-- ═══════════ STEP 1 — JOB CARD DETAILS ═══════════ --}}
        <div class="jc-panel active" id="panel1">

            {{-- Search Party --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-search me-1"></i>Search Party</div>
                    <div class="row g-3">
                        {{-- Type Toggle --}}
                        <div class="col-lg-12 mb-1">
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="typeAppointment" value="Appointment" checked>
                                    <label class="form-check-label fw-semibold" for="typeAppointment">Appointment</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="typeCustom" value="Custom">
                                    <label class="form-check-label fw-semibold" for="typeCustom">Custom</label>
                                </div>
                            </div>
                        </div>

                        {{-- APPOINTMENT: Search input --}}
                        <div class="col-lg-12" id="appointmentSearchWrapper">
                            <label class="form-label fw-bold">Search Party</label>
                            <select class="form-select" id="leadSelect" name="leadId" style="width:100%">
                                <option value=""></option>
                            </select>
                            <div id="add-leadIdHidden-error" class="invalid-feedback d-none"></div>
                        </div>

                        {{-- CUSTOM: Party select dropdown --}}
                        <div class="col-lg-4 col-md-6 hidden" id="customPartyWrapper">
                            <label class="form-label fw-bold">Party Name</label>
                            <div class="d-flex gap-2">
                                <select class="form-select select2" name="customUseraccountId" id="customUseraccountId">
                                    <option value="">Select Party</option>
                                </select>
                                <a class="btn btn-outline-secondary flex-shrink-0" data-bs-toggle="modal" data-bs-target="#create-account">+</a>
                            </div>
                            <div id="add-customUseraccountId-error" class="invalid-feedback d-none"></div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Party & Vehicle Info --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-user me-1"></i>Party &amp; Vehicle Info</div>
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-bold">Party Name</label>
                            <input type="text" class="form-control" name="partyName" id="partyName" placeholder="Party Name" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-bold">Mobile No</label>
                            <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Mobile No" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-bold">City</label>
                            <input type="text" class="form-control" name="cityName" id="cityName" placeholder="City" readonly>
                        </div>

                        {{-- Appointment-only fields (readonly from search) --}}
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Model</label>
                            <input type="text" class="form-control" name="modelName" id="modelName" placeholder="Model" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Variant</label>
                            <input type="text" class="form-control" name="variantName" id="variantName" placeholder="Variant" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Colour</label>
                            <input type="text" class="form-control" name="colourName" id="colourName" placeholder="Colour" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Invoice No</label>
                            <input type="text" class="form-control" name="invoiceNo" id="invoiceNo" placeholder="Invoice No" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Invoice Date</label>
                            <input type="text" class="form-control" name="invoiceDate" id="invoiceDate" placeholder="Invoice Date" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Chassis No</label>
                            <input type="text" class="form-control" name="chassisNo" id="chassisNo" placeholder="Chassis No" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Battery No</label>
                            <input type="text" class="form-control" name="batteryNo" id="batteryNo" placeholder="Battery No" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Motor No</label>
                            <input type="text" class="form-control" name="motorNo" id="motorNo" placeholder="Motor No" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Charger No</label>
                            <input type="text" class="form-control" name="chargerNo" id="chargerNo" placeholder="Charger No" readonly>
                        </div>
                        <div class="col-lg-3 col-md-6 appt-only-field">
                            <label class="form-label fw-bold">Key No</label>
                            <input type="text" class="form-control" name="keyNo" id="keyNo" placeholder="Key No" readonly>
                        </div>

                        {{-- Custom-only fields (dropdowns, editable) --}}
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Model</label>
                            <select class="form-select select2" name="customModelsId" id="customModelsId">
                                <option value="">Select Model</option>
                                @foreach($modelList as $model)
                                    <option value="{{ $model->id }}">{{ $model->modelName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Variant</label>
                            <select class="form-select select2" name="customVariantId" id="customVariantId">
                                <option value="">Select Variant</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Colour</label>
                            <select class="form-select select2" name="customColourId" id="customColourId">
                                <option value="">Select Colour</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Invoice No</label>
                            <input type="text" class="form-control" name="customInvoiceNo" id="customInvoiceNo" placeholder="Invoice No">
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Invoice Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="customInvoiceDate" id="customInvoiceDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Chassis No</label>
                            <input type="text" class="form-control" name="customChassisNo" id="customChassisNo" placeholder="Chassis No">
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Battery No</label>
                            <input type="text" class="form-control" name="customBatteryNo" id="customBatteryNo" placeholder="Battery No">
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Motor No</label>
                            <input type="text" class="form-control" name="customMotorNo" id="customMotorNo" placeholder="Motor No">
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Charger No</label>
                            <input type="text" class="form-control" name="customChargerNo" id="customChargerNo" placeholder="Charger No">
                        </div>
                        <div class="col-lg-3 col-md-6 custom-only-field hidden">
                            <label class="form-label fw-bold">Key No</label>
                            <input type="text" class="form-control" name="customKeyNo" id="customKeyNo" placeholder="Key No">
                        </div>

                        {{-- Common always-visible fields --}}
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-bold">Registration No</label>
                            <input type="text" class="form-control" name="registrationNo" id="registrationNo" placeholder="Registration No">
                            <div id="add-registrationNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label fw-bold">KMS</label>
                            <input type="number" class="form-control" name="kms" id="kms" placeholder="Kilometres">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Services / Complaints --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-calendar-event me-1"></i>Service Details</div>

                    {{-- Mobile add card --}}
                    <div class="mobile-add-card card p-3 mb-3 border">
                        <div class="mb-2">
                            <label class="form-label fw-bold">Customer Voice</label>
                            <select id="m_customervoiceId" class="form-select select2">
                                <option value="">Select Customer Voice</option>
                                @foreach($customervoiceList as $customervoice)
                                    <option value="{{ $customervoice->id }}">{{ $customervoice->customerVoice }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">Complaint</label>
                            <select id="m_complaintId" class="form-select select2">
                                <option value="">Select Complaint</option>
                                @foreach($complaintList as $complaint)
                                    <option value="{{ $complaint->id }}">{{ $complaint->complaintName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">Solution</label>
                            <select id="m_solutionId" class="form-select select2">
                                <option value="">Select Solution</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-success w-100" id="addServiceItemMobile">
                            <i class="fa-solid fa-check me-1"></i> Add Service
                        </button>
                    </div>

                    {{-- Desktop table --}}
                    <div class="table-responsive custom-table-container" style="height:380px;">
                        <table class="table table-bordered align-middle mb-0 custom-table" id="serviceDetailsTable">
                            <thead class="custom-thead">
                                <tr>
                                    <th style="min-width:200px;">Customer Voice</th>
                                    <th style="min-width:200px;">Complaint</th>
                                    <th style="min-width:200px;">Solution</th>
                                    <th class="text-center" style="min-width:80px;">Action</th>
                                </tr>
                                <tr class="filter-row verticalAlignTop">
                                    <td class="verticalAlignTop">
                                        <select id="customervoiceId" class="form-select select2">
                                            <option value="">Select Customer Voice</option>
                                            @foreach($customervoiceList as $customervoice)
                                                <option value="{{ $customervoice->id }}">{{ $customervoice->customerVoice }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="verticalAlignTop">
                                        <select id="complaintId" class="form-select select2">
                                            <option value="">Select Complaint</option>
                                            @foreach($complaintList as $complaint)
                                                <option value="{{ $complaint->id }}">{{ $complaint->complaintName }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="verticalAlignTop">
                                        <select id="solutionId" class="form-select select2">
                                            <option value="">Select Solution</option>
                                        </select>
                                    </td>
                                    <td class="text-center verticalAlignTop">
                                        <button type="button" class="btn btn-success btn-sm" id="addServiceItem">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                    </td>
                                </tr>
                            </thead>
                            <tbody id="serviceTableBody">
                                <tr id="servicePlaceholder">
                                    <td colspan="4" class="text-center text-muted">
                                        <img src="{{ asset('assets/img/not_found.png') }}" alt="No services added">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="jc-footer">
                <button type="button" class="btn-jc-next" id="nextToStep2Btn">
                    Next <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>{{-- /panel1 --}}


        {{-- ═══════════ STEP 2 — IMAGES ═══════════ --}}
        <div class="jc-panel" id="panel2">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-photo me-1"></i>Vehicle Images</div>
                    <div class="img-upload-grid" id="imgGrid"></div>
                </div>
            </div>

            <div class="jc-footer">
                <button type="button" class="btn-jc-back" onclick="goStep(1)">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </button>
                <button type="button" class="btn-jc-next" onclick="goStep(3)">
                    Next <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>{{-- /panel2 --}}


        {{-- ═══════════ STEP 3 — LABOUR & PARTS ═══════════ --}}
        <div class="jc-panel" id="panel3">
            <div class="card mb-3">
                <div class="card-body">
                    <ul class="nav nav-tabs justify-content-center mb-0" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="labour-tab" data-bs-toggle="tab"
                                data-bs-target="#labour-content" type="button" role="tab">Labour</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="part-tab" data-bs-toggle="tab"
                                data-bs-target="#part-content" type="button" role="tab">Part</button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3" id="myTabContent">

                        {{-- ── LABOUR TAB ── --}}
                        <div class="tab-pane fade show active" id="labour-content" role="tabpanel">
                            <div class="table-responsive custom-table-container" style="height:400px;">
                                <table class="table table-bordered align-middle mb-0 custom-table" id="labourDetailsTable">
                                    <thead class="custom-thead">
                                        <tr>
                                            <th style="min-width:180px;">Labour</th>
                                            <th style="min-width:130px;">Labour Code</th>
                                            <th style="min-width:120px;">HSN Code</th>
                                            <th style="min-width:100px;">Qty</th>
                                            <th style="min-width:120px;">Amount</th>
                                            <th style="min-width:120px;">Tax Slab (%)</th>
                                            <th style="min-width:130px;">Net Amount</th>
                                            <th class="text-center" style="min-width:80px;">Action</th>
                                        </tr>
                                        <tr class="filter-row verticalAlignTop">
                                            <td>
                                                <button type="button"
                                                    class="btn btn-outline-secondary btn-md w-100 d-flex align-items-center justify-content-center gap-1"
                                                    data-bs-toggle="modal" data-bs-target="#labourModal">
                                                    <i class="fas fa-plus"></i> Add
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Labour Code" id="labourCode" readonly>
                                                <input type="hidden" id="labourcodeId">
                                                <input type="hidden" id="labourName">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="HSN Code" id="labourHsnCode" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                    placeholder="Qty" id="labourQuantity" min="1" value="1">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Amount" id="labourAmount" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Tax %" id="labourTaxSlab" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Net Amount" id="labourNetAmount" readonly>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-success btn-sm" id="addLabourDetails">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody id="labourTableBodyRows"></tbody>
                                </table>
                            </div>
                            <table class="table table-bordered align-middle mb-0 custom-table">
                                <tbody>
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="6" class="text-end">Gross Total</td>
                                        <td class="text-end" id="labourGrossTotalAmount">0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- ── PARTS TAB ── --}}
                        <div class="tab-pane fade" id="part-content" role="tabpanel">
                            <div class="table-responsive custom-table-container" style="height:400px;">
                                <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsTable">
                                    <thead class="custom-thead">
                                        <tr>
                                            <th style="min-width:180px;">Part</th>
                                            <th style="min-width:130px;">Part Code</th>
                                            <th style="min-width:120px;">HSN Code</th>
                                            <th style="min-width:100px;">Qty</th>
                                            <th style="min-width:120px;">Sale Price</th>
                                            <th style="min-width:120px;">Tax Slab (%)</th>
                                            <th style="min-width:100px;">Dis (%)</th>
                                            <th style="min-width:130px;">Net Amount</th>
                                            <th class="text-center" style="min-width:80px;">Action</th>
                                        </tr>
                                        <tr class="filter-row verticalAlignTop">
                                            <td>
                                                <button type="button"
                                                    class="btn btn-outline-secondary btn-md w-100 d-flex align-items-center justify-content-center gap-1"
                                                    data-bs-toggle="modal" data-bs-target="#partModal">
                                                    <i class="fas fa-plus"></i> Add
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Part Code" id="partCode" readonly>
                                                <input type="hidden" id="partsId">
                                                <input type="hidden" id="partName">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="HSN Code" id="partHsnCode" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                    placeholder="Qty" id="partQuantity" min="1" value="1">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Sale Price" id="salesPrice" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Tax %" id="partTaxSlab" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                    placeholder="Discount" id="discount" min="0" max="100" value="0">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    placeholder="Net Amount" id="partNetAmount" readonly>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-success btn-sm" id="addPartDetails">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody id="partTableBodyRows"></tbody>
                                </table>
                            </div>
                            <table class="table table-bordered align-middle mb-0 custom-table">
                                <tbody>
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="7" class="text-end">Gross Total</td>
                                        <td class="text-end" id="partGrossTotalAmount">0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ── Summary Cards ── --}}
            <div class="row align-items-stretch">

                {{-- Labour Summary --}}
                <div class="col-lg-4 d-flex">
                    <div class="card shadow-sm p-3 border-dark w-100 mt-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Labour Amount</span>
                                <span id="rhs_labourTotalLabourAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_labourCgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">Labour CGST Amount</span>
                                <span id="rhs_labourCgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_labourSgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">Labour SGST Amount</span>
                                <span id="rhs_labourSgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_labourIgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">Labour IGST Amount</span>
                                <span id="rhs_labourIgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex align-items-center border-top border-dark p-2 pt-3">
                            <label class="col-6 col-form-label fw-bold text-start">
                                <h4 class="tx-theme">Labour Grand Total</h4>
                            </label>
                            <div class="col-6 text-end">
                                <h4 id="rhs_labourGrandTotal" class="tx-theme">₹ 0.00</h4>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Part Summary --}}
                <div class="col-lg-4 d-flex">
                    <div class="card shadow-sm p-3 border-dark w-100 mt-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Part Amount</span>
                                <span id="rhs_partTotalPartAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_partCgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">Part CGST Amount</span>
                                <span id="rhs_partCgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_partSgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">Part SGST Amount</span>
                                <span id="rhs_partSgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_partIgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">Part IGST Amount</span>
                                <span id="rhs_partIgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex align-items-center border-top border-dark p-2 pt-3">
                            <label class="col-6 col-form-label fw-bold text-start">
                                <h4 class="tx-theme">Part Grand Total</h4>
                            </label>
                            <div class="col-6 text-end">
                                <h4 id="rhs_partGrandTotal" class="tx-theme">₹ 0.00</h4>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Combined Summary --}}
                <div class="col-lg-4 d-flex">
                    <div class="card shadow-sm p-3 border-dark w-100 mt-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Labour Amount</span>
                                <span id="rhs_totalLabourAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Part Amount</span>
                                <span id="rhs_totalPartAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_cgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">CGST Amount</span>
                                <span id="rhs_cgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_sgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">SGST Amount</span>
                                <span id="rhs_sgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_igst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">IGST Amount</span>
                                <span id="rhs_igstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex align-items-center border-top border-dark p-2 pt-3">
                            <label class="col-6 col-form-label fw-bold text-start">
                                <h4 class="tx-theme">Grand Total</h4>
                            </label>
                            <div class="col-6 text-end">
                                <h4 id="rhs_grandTotal" class="tx-theme">₹ 0.00</h4>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="jc-footer">
                <button type="button" class="btn-jc-back" onclick="goStep(2)">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </button>
                <button type="submit" id="addAppointmentSubmit" class="btn-jc-next" style="background:#0f6e56;">
                    <i class="ti ti-device-floppy me-1"></i> Submit
                </button>
            </div>
        </div>{{-- /panel3 --}}

    </form>

</div>{{-- /main-wrapper --}}
</div>{{-- /page-wrapper --}}


{{-- ═══════════ LABOUR MODAL ═══════════ --}}
<div class="modal fade" id="labourModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-theme text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-tools me-2"></i> Labour Details
                </h5>
                <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" style="font-size:1.3rem;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="position-relative" style="max-width:300px;">
                        <input type="text" id="labourItemSearch" class="form-control form-control-sm ps-5 py-2"
                            placeholder="Search...">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>
                <div class="table-responsive" style="max-height:550px;overflow-y:auto;border:1px solid #dee2e6;">
                    <table class="table table-bordered table-hover align-middle text-center mb-0">
                        <thead class="table-light" style="position:sticky;top:0;z-index:1;">
                            <tr>
                                <th style="width:10%;">#</th>
                                <th>Labour Name</th>
                                <th>Labour Code</th>
                                <th>HSN Code</th>
                                <th>Labour Rate</th>
                                <th>Tax Slab (%)</th>
                            </tr>
                        </thead>
                        <tbody id="labourTableBody">
                            <tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ PARTS MODAL ═══════════ --}}
<div class="modal fade" id="partModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-theme text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-cogs me-2"></i> Parts Details
                </h5>
                <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" style="font-size:1.3rem;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="position-relative" style="max-width:300px;">
                        <input type="text" id="partItemSearch" class="form-control form-control-sm ps-5 py-2"
                            placeholder="Search...">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>
                <div class="table-responsive" style="max-height:550px;overflow-y:auto;border:1px solid #dee2e6;">
                    <table class="table table-bordered table-hover align-middle text-center mb-0">
                        <thead class="table-light" style="position:sticky;top:0;z-index:1;">
                            <tr>
                                <th style="width:10%;">#</th>
                                <th>Part Name</th>
                                <th>Part Code</th>
                                <th>HSN Code</th>
                                <th>Group</th>
                                <th>Unit</th>
                                <th>Sales Price</th>
                                <th>Tax Slab (%)</th>
                            </tr>
                        </thead>
                        <tbody id="partTableBody">
                            <tr><td colspan="8" class="text-center text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- create account -->
    <div class="modal fade" id="create-account">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Create Account</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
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
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Enter Account Name" name="accountName" id="accountName">
                                <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Mobile</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Mobile" name="mobileNo" id="mobileNo">
                                <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Email" name="email" id="email">
                                <div id="add-email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Country</label>
                                <select class="form-select dark-border select2" id="countryId" name="countryId">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}"
                                        @if(old('countryId', $usercompany->countryId ?? '') == $country->id) selected @endif>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div id="add-countryId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">State</label>
                                <select class="form-select dark-border select2" id="stateId" name="stateId">
                                    <option value="">Select State</option>
                                </select>
                                <div id="add-stateId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">City</label>
                                <select class="form-select dark-border select2" name="cityId" id="cityId">
                                    <option value="">Select City</option>
                                </select>
                                <div id="add-cityId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-lg-6 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Enter Address" name="address1" id="address1">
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
                                <div id="add-accountType-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-6 col-sm-12 d-none" id="gstNoWrapper">
                                <label class="form-label fw-bold">GST No. <span class="text-danger d-none" id="gstStar">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control dark-border require-feild"
                                        placeholder="GST Number" name="GSTNo" id="GSTNo" maxlength="15">
                                    <button type="button" class="btn btn-outline-success">Verify</button>
                                </div>
                                <div id="add-GSTNo-error" class="invalid-feedback d-none"></div>
                            </div>

                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-toggle="modal" data-bs-target="#add-lead">Cancel</button>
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

    /* ═══════════════════════════════════════
       STEPPER
    ═══════════════════════════════════════ */
    let currentStep = 1;

    window.goStep = function (n) {
        $('#panel' + currentStep).removeClass('active');
        updateStepper(n);
        currentStep = n;
        $('#panel' + n).addClass('active');
        $('html, body').animate({ scrollTop: 0 }, 300);
    };

    function updateStepper(n) {
        for (let i = 1; i <= 3; i++) {
            const $c = $('#sc' + i);
            const $l = $('#sl' + i);
            $c.removeClass('active done');
            $l.removeClass('active done');
            if (i < n) {
                $c.addClass('done').html('<i class="ti ti-check" style="font-size:15px"></i>');
                $l.addClass('done');
            } else if (i === n) {
                $c.addClass('active').text(i);
                $l.addClass('active');
            } else {
                $c.text(i);
            }
        }
        $('#line1').toggleClass('done', n > 1);
        $('#line2').toggleClass('done', n > 2);
    }

    // Step1 → Step2 validation
    $('#nextToStep2Btn').on('click', function () {
        const isCustom = (getCurrentType() === 'Custom');

        if (isCustom) {
            if (!$('#customUseraccountId').val()) {
                toastr.error('Please select a party.');
                return;
            }

            // Custom required fields validation
            const customRequiredFields = [
                { id: 'customModelsId',   label: 'Model' },
                { id: 'customVariantId',  label: 'Variant' },
                { id: 'customColourId',   label: 'Colour' },
                { id: 'customInvoiceNo',  label: 'Invoice No' },
                { id: 'customInvoiceDate',label: 'Invoice Date' },
                { id: 'customChassisNo',  label: 'Chassis No' },
                { id: 'customBatteryNo',  label: 'Battery No' },
                { id: 'customMotorNo',    label: 'Motor No' },
                { id: 'customChargerNo',  label: 'Charger No' },
                { id: 'customKeyNo',      label: 'Key No' },
                { id: 'registrationNo',   label: 'Registration No' },
            ];

            let hasError = false;
            customRequiredFields.forEach(function (f) {
                const $el = $('#' + f.id);
                const val = $el.val() ? $el.val().trim() : '';
                if (!val) {
                    $el.addClass('is-invalid');
                    toastr.error(f.label + ' is required.');
                    hasError = true;
                } else {
                    $el.removeClass('is-invalid');
                }
            });

            if (hasError) return;

        } else {
            if (!$('#leadSelect').val()) {
                toastr.error('Please select a party from appointment search.');
                return;
            }
        }

        if ($('#serviceTableBody tr').not('#servicePlaceholder').length === 0) {
            toastr.error('Please add at least one service before proceeding.');
            return;
        }
        goStep(2);
    });

    /* ── Custom fields: is-invalid clear on input/change ── */
    $('#customModelsId, #customVariantId, #customColourId').on('change', function () {
        $(this).removeClass('is-invalid');
    });
    $('#customInvoiceNo, #customInvoiceDate, #customChassisNo, #customBatteryNo, #customMotorNo, #customChargerNo, #customKeyNo, #registrationNo').on('input', function () {
        $(this).removeClass('is-invalid');
    });

    /* ═══════════════════════════════════════
    TYPE TOGGLE (Appointment / Custom)
    ═══════════════════════════════════════ */
    function getCurrentType() {
        return $('input[name="type"]:checked').val();
    }

    $('input[name="type"]').on('change', function () {
        const isCustom = (this.value === 'Custom');
        $('#appointmentSearchWrapper').toggleClass('hidden', isCustom);
        $('#customPartyWrapper').toggleClass('hidden', !isCustom);
        $('.appt-only-field').toggleClass('hidden', isCustom);
        $('.custom-only-field').toggleClass('hidden', !isCustom);
        clearPartyFields();
        $('#leadSelect').val(null).trigger('change');
        $('#customUseraccountId').val('').trigger('change.select2');
    });

    function clearPartyFields() {
        $('#partyName, #mobileNo, #cityName').val('');
        // Appointment-only display fields
        $('#modelName, #variantName, #colourName, #invoiceNo, #invoiceDate').val('');
        $('#chassisNo, #batteryNo, #motorNo, #chargerNo, #keyNo').val('');
        // Custom dropdowns/inputs
        $('#customModelsId, #customVariantId, #customColourId').val('').trigger('change.select2');
        $('#customInvoiceNo, #customInvoiceDate, #customChassisNo, #customBatteryNo, #customMotorNo, #customChargerNo, #customKeyNo').val('');
        $('#registrationNo').val('');
        $('#kms').val('');
    }

    /* ── Custom: Party select → auto-fill name/mobile/city ── */
    $('#customUseraccountId').on('change', function () {
        const $opt = $(this).find('option:selected');
        $('#partyName').val($opt.text() !== 'Select Party' ? $opt.text() : '');
        $('#mobileNo').val($opt.data('mobile') ?? '');
        $('#cityName').val($opt.data('city') ?? '');
    });

    // B2C / B2B ke according GST field show/hide
    function toggleGSTField() {
        const selectedType = $('input[name="accountType"]:checked').val();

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
    $('input[name="accountType"]').on('change', function () {
        toggleGSTField();
    });

    getCustomerAccount();

    function getCustomerAccount() {
        $.ajax({
            url: "{{ route('employee.workshopmanager.create-account.customer-list') }}",
            method: 'GET',
            dataType: 'json'
        }).done(function(account) {
            let html = '<option value="">Select party</option>';
            account.forEach(function(ac) {
                html += `<option value="${ac.id}"
                                            data-mobile="${ac.mobileNo}"
                                            data-city="${ac.cityName}">
                                            ${ac.accountName}
                                        </option>`;
            });
            $('#customUseraccountId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#customUseraccountId').html('<option value="">Select party</option>').trigger('change.select2');
        });
    }

    /* ── Custom: Model → load variants + reset colour ── */
    $('#customModelsId').on('change', function () {
        const modelsId = $(this).val();
        
        // Colour bhi reset karo jab model change ho
        $('#customColourId').html('<option value="">Select Colour</option>').trigger('change.select2');
        $('#customVariantId').html('<option value="">Loading...</option>').trigger('change.select2');
        
        if (!modelsId) {
            $('#customVariantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }
        
        $.ajax({
            url: "{{ route('employee.variant.list') }}",
            method: 'GET',
            data: { modelsId },
            success: function (res) {
                let html = '<option value="">Select Variant</option>';
                (res || []).forEach(function (v) {
                    html += `<option value="${v.id}">${v.variantName}</option>`;
                });
                $('#customVariantId').html(html).trigger('change.select2');
            },
            error: function () {
                $('#customVariantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            }
        });
    });

    /* ── Custom: Variant → load colours ── */
    $('#customVariantId').on('change', function () {
        const variantId = $(this).val();
        $('#customColourId').html('<option value="">Loading...</option>').trigger('change.select2');
        
        if (!variantId) {
            $('#customColourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            return;
        }
        
        $.ajax({
            url: "{{ route('employee.colour.list') }}",
            method: 'GET',
            data: { variantId },
            success: function (res) {
                let html = '<option value="">Select Colour</option>';
                (res || []).forEach(function (c) {
                    html += `<option value="${c.id}">${c.colourName}</option>`;
                });
                $('#customColourId').html(html).trigger('change.select2');
            },
            error: function () {
                $('#customColourId').html('<option value="">Select Colour</option>').trigger('change.select2');
                toastr.error('Failed to load colours.');
            }
        });
    });

    /* ═══════════════════════════════════════
    PARTY SELECT2 (Appointment) — Full preload + client search
    ═══════════════════════════════════════ */
    let partyListData = [];

    function loadAllParties() {
        return $.ajax({
            url: "{{ route('employee.workshopmanager.job-card.all-parties') }}",
            type: 'GET',
            dataType: 'json'
        }).done(function (res) {
            partyListData = (res.data || []).map(function (r) {
                return $.extend({}, r, {
                    id: r.id,
                    text: r.accountName + ' — ' + r.mobileNo
                });
            });
            initLeadSelect2();
        }).fail(function () {
            toastr.error('Failed to load party list.');
        });
    }

    function initLeadSelect2() {
        $('#leadSelect').select2({
            width: '100%',
            placeholder: 'Search by name, mobile, registration no or chassis no...',
            allowClear: true,
            data: partyListData,
            matcher: partyMatcher,
            templateResult: formatLeadResult,
            templateSelection: formatLeadSelection
        });
    }

    // Custom matcher — accountName, mobileNo, chassisNo, registrationNo sab me search kare
    function partyMatcher(params, data) {
        if ($.trim(params.term) === '') return data;
        if (typeof data.text === 'undefined') return null;

        const term = params.term.toLowerCase();
        const haystack = [
            data.accountName,
            data.mobileNo,
            data.chassisNo,
            data.registrationNo,
            data.modelName,
            data.cityName
        ].filter(Boolean).join(' ').toLowerCase();

        if (haystack.indexOf(term) > -1) {
            return data;
        }
        return null;
    }

    function formatLeadResult(item) {
        if (item.loading) return item.text;

        return $(`
            <div class="search-result-item px-2 py-1">
                <div style="font-size:14px;font-weight:600;color:#1a1a2e;margin-bottom:3px;">
                    ${item.accountName ?? item.text}
                </div>
                <div style="display:flex;align-items:center;gap:12px;font-size:12px;color:#888;flex-wrap:wrap;">
                    <span><i class="ti ti-phone" style="font-size:13px;color:#003399"></i> ${item.mobileNo ?? ''}</span>
                    ${item.chassisNo ? `<span><i class="ti ti-car" style="font-size:13px;color:#003399"></i> ${item.chassisNo}</span>` : ''}
                    ${item.registrationNo ? `<span><i class="ti ti-id" style="font-size:13px;color:#003399"></i> ${item.registrationNo}</span>` : ''}
                    <span style="background:#e8f0fe;color:#003399;font-size:11px;font-weight:500;padding:2px 8px;border-radius:20px;margin-left:auto;">${item.modelName ?? '—'}</span>
                </div>
            </div>
        `);
    }

    function formatLeadSelection(item) {
        if (!item.id) return item.text;
        return (item.accountName ?? item.text) + (item.mobileNo ? ' — ' + item.mobileNo : '');
    }

    // Page load hote hi poora data fetch kar lo
    loadAllParties();

    $('#leadSelect').on('select2:select', function (e) {
        const found = e.params.data;
        $('#partyName').val(found.accountName ?? '');
        $('#mobileNo').val(found.mobileNo ?? '');
        $('#cityName').val(found.cityName ?? '');
        $('#modelName').val(found.modelName ?? '');
        $('#variantName').val(found.variantName ?? '');
        $('#colourName').val(found.colourName ?? '');
        $('#invoiceNo').val(found.invoiceNo ?? '');
        $('#invoiceDate').val(found.invoiceDate ?? '');
        $('#chassisNo').val(found.chassisNo ?? '');
        $('#batteryNo').val(found.batteryNo ?? '');
        $('#motorNo').val(found.motorNo ?? '');
        $('#chargerNo').val(found.chargerNo ?? '');
        $('#keyNo').val(found.keyNo ?? '');
        $('#registrationNo').val(found.registrationNo ?? '');
        $('#leadSelect').removeClass('is-invalid');
    });

    $('#leadSelect').on('select2:clear', function () {
        clearPartyFields();
    });


    /* ═══════════════════════════════════════
       COMPLAINT → SOLUTION LOADER
    ═══════════════════════════════════════ */
    $('#complaintId, #m_complaintId').on('change', function () {
        const isDesktop = (this.id === 'complaintId');
        const $sol      = isDesktop ? $('#solutionId') : $('#m_solutionId');
        const complaintId = $(this).val();
        $sol.html('<option value="">Loading...</option>');
        if (!complaintId) { $sol.html('<option value="">Select Solution</option>'); return; }
        $.ajax({
            url: "{{ route('employee.workshopmanager.solution.list') }}",
            method: 'GET',
            data: { complaintId },
            success: function (response) {
                let html = '<option value="">Select Solution</option>';
                (response || []).forEach(item => {
                    html += `<option value="${item.id}">${item.solutionName}</option>`;
                });
                $sol.html(html).trigger('change.select2');
            },
            error: function () {
                $sol.html('<option value="">Select Solution</option>');
                toastr.error('Failed to load solutions.');
            }
        });
    });


    /* ═══════════════════════════════════════
       SERVICE ITEMS
    ═══════════════════════════════════════ */
    let serviceCounter = 0;

    // Mobile → bridge to desktop add
    $('#addServiceItemMobile').on('click', function () {
        $('#customervoiceId').val($('#m_customervoiceId').val()).trigger('change.select2');
        $('#complaintId').val($('#m_complaintId').val()).trigger('change.select2');
        // Wait for solution dropdown to populate then mirror
        const solVal = $('#m_solutionId').val();
        setTimeout(function () {
            $('#solutionId').val(solVal).trigger('change.select2');
            $('#addServiceItem').trigger('click');
        }, 100);
    });

    $('#addServiceItem').on('click', function () {
        const $btn = $(this);
        if ($btn.prop('disabled')) return;
        $btn.prop('disabled', true);

        const cvId   = $('#customervoiceId').val();
        const cvText = $('#customervoiceId option:selected').text().trim();
        const cId    = $('#complaintId').val();
        const cText  = $('#complaintId option:selected').text().trim();
        const sId    = $('#solutionId').val();
        const sText  = $('#solutionId option:selected').text().trim();

        if (!cvId) { toastr.error('Please select Customer Voice'); $btn.prop('disabled', false); return; }
        if (!cId)  { toastr.error('Please select Complaint');      $btn.prop('disabled', false); return; }
        if (!sId)  { toastr.error('Please select Solution');       $btn.prop('disabled', false); return; }

        // Duplicate check
        let isDuplicate = false;
        $('#serviceTableBody tr[data-complaint]').each(function () {
            if ($(this).data('complaint') == cId && $(this).data('solution') == sId) {
                isDuplicate = true; return false;
            }
        });
        if (isDuplicate) {
            toastr.error('This Complaint + Solution already added!');
            $btn.prop('disabled', false); return;
        }

        serviceCounter++;
        $('#servicePlaceholder').remove();
        $('#serviceTableBody').append(`
            <tr data-index="${serviceCounter}" data-customervoice="${cvId}" data-complaint="${cId}" data-solution="${sId}">
                <td>${cvText}</td>
                <td>${cText}</td>
                <td>${sText}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger btn-remove-service">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>`);

        // Hidden inputs for submission
        $('#appointmentForm').append(`
            <input type="hidden" name="services[${serviceCounter}][customervoiceId]" value="${cvId}">
            <input type="hidden" name="services[${serviceCounter}][complaintId]"     value="${cId}">
            <input type="hidden" name="services[${serviceCounter}][solutionId]"      value="${sId}">
        `);

        resetServiceInputs();
        toastr.success('Service added!');
        $btn.prop('disabled', false);
    });

    $(document).on('click', '.btn-remove-service', function () {
        const $row = $(this).closest('tr');
        const idx  = $row.data('index');
        Swal.fire({
            text: 'Are you sure you want to delete this service?',
            icon: 'question', showCancelButton: true,
            cancelButtonText: 'No', confirmButtonText: 'Yes',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $row.remove();
            $(`#appointmentForm input[name^="services[${idx}]"]`).remove();
            if ($('#serviceTableBody tr').length === 0) {
                $('#serviceTableBody').html(`
                    <tr id="servicePlaceholder">
                        <td colspan="4" class="text-center text-muted">
                            <img src="{{ asset('assets/img/not_found.png') }}" alt="">
                        </td>
                    </tr>`);
            }
        });
    });

    function resetServiceInputs() {
        $('#customervoiceId, #m_customervoiceId').val('').trigger('change.select2');
        $('#complaintId, #m_complaintId').val('').trigger('change.select2');
        $('#solutionId, #m_solutionId').html('<option value="">Select Solution</option>').trigger('change.select2');
    }

    /* ═══════════════════════════════════════
       IMAGE UPLOAD GRID
    ═══════════════════════════════════════ */
    const imgFields = [
        { label: 'Chassis',           name: 'chassisImage' },
        { label: 'Battery',           name: 'batteryImage' },
        { label: 'Motor',             name: 'motorImage' },
        { label: 'Charger',           name: 'chargerImage' },
        { label: 'Key',               name: 'keyImage' },
        { label: 'Metin',             name: 'metinImage' },
        { label: 'Guards',            name: 'guardsImage' },
        { label: 'Mirror',            name: 'mirrorImage' },
        { label: 'Warranty Book',     name: 'warrantyBookImage' },
        { label: 'Tool Kit',          name: 'toolKitImage' },
        { label: 'Ledise Foot Rest',  name: 'lediseFootRestImage' },
        { label: 'Odo Meter',         name: 'odoMeterImage' },
        { label: 'Manual',            name: 'manualImage' },
        { label: 'Left Side Image',   name: 'leftImage' },
        { label: 'Right Side Image',  name: 'rightImage' },
        { label: 'Top Side Image',    name: 'topImage' },
        { label: 'Bottom Side Image', name: 'bottomImage' },
    ];

    function buildImgGrid() {
        const $grid = $('#imgGrid');
        $grid.empty();
        imgFields.forEach(function (f, i) {
            $grid.append(`
                <div class="img-upload-box" id="imgBox${i}">
                    <input type="file" name="${f.name}" accept="image/*" data-index="${i}">
                    <i class="ti ti-camera-plus upload-icon"></i>
                    <div class="img-box-label">${f.label}</div>
                    <button type="button" class="img-remove-btn" data-index="${i}" title="Remove">
                        <i class="ti ti-x" style="font-size:10px;"></i>
                    </button>
                </div>`);
        });
    }
    buildImgGrid();

    $(document).on('change', '#imgGrid input[type=file]', function () {
        const i    = $(this).data('index');
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const $box = $('#imgBox' + i);
            $box.find('.img-preview-thumb').remove();
            $box.addClass('has-image');
            $box.append(`<img class="img-preview-thumb" src="${e.target.result}" alt="">`);
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '.img-remove-btn', function (e) {
        e.stopPropagation();
        const i    = $(this).data('index');
        const $box = $('#imgBox' + i);
        $box.removeClass('has-image');
        $box.find('.img-preview-thumb').remove();
        $box.find('input[type=file]').val('');
    });


    /* ═══════════════════════════════════════
       LABOUR — LOAD MODAL TABLE
    ═══════════════════════════════════════ */
    function loadLabourTable() {
        $.ajax({
            url: "{{ route('employee.workshopmanager.labour-code-get') }}",
            type: 'GET',
            success: function (items) {
                if (!items || !items.length) {
                    $('#labourTableBody').html('<tr><td colspan="6" class="text-center text-muted">No labour found</td></tr>');
                    return;
                }
                let html = '';
                $.each(items, function (i, item) {
                    html += `
                        <tr class="labourItemRow"
                            data-id="${item.id}"
                            data-labourname="${escAttr(item.labourName)}"
                            data-labourcode="${escAttr(item.labourCode)}"
                            data-hsncode="${escAttr(item.hsnCode)}"
                            data-taxslab="${escAttr(item.taxSlab)}"
                            data-labourrate="${escAttr(item.labourRate)}">
                            <td>
                                <button type="button" class="btn btn-success btn-sm selectLabourItemBtn">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </td>
                            <td>${item.labourName ?? ''}</td>
                            <td>${item.labourCode ?? ''}</td>
                            <td>${item.hsnCode ?? ''}</td>
                            <td>${item.labourRate ?? ''}</td>
                            <td>${item.taxSlab ?? ''}</td>
                        </tr>`;
                });
                $('#labourTableBody').html(html);
            },
            error: function () {
                $('#labourTableBody').html('<tr><td colspan="6" class="text-center text-danger">Failed to load.</td></tr>');
            }
        });
    }

    // Load when modal opens (once)
    let labourLoaded = false;
    $('#labourModal').on('show.bs.modal', function () {
        if (!labourLoaded) { loadLabourTable(); labourLoaded = true; }
    });

    // Search filter in modal
    $('#labourItemSearch').on('keyup', function () {
        const q = this.value.toLowerCase();
        $('#labourTableBody tr').each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(q));
        });
    });

    // Select labour item
    $(document).on('click', '.selectLabourItemBtn', function () {
        const $row = $(this).closest('.labourItemRow');
        $('#labourcodeId').val($row.data('id'));
        $('#labourName').val($row.data('labourname'));
        $('#labourCode').val($row.data('labourcode'));
        $('#labourHsnCode').val($row.data('hsncode'));
        $('#labourAmount').val($row.data('labourrate'));
        $('#labourTaxSlab').val($row.data('taxslab'));
        $('#labourQuantity').val(1);
        recalcLabourNet();
        $('#labourModal').modal('hide');
    });

    // Recalc labour net amount on qty change
    $('#labourQuantity').on('input', function () { recalcLabourNet(); });

    function recalcLabourNet() {
        const rate = parseFloat($('#labourAmount').val()) || 0;
        const qty  = parseFloat($('#labourQuantity').val()) || 0;
        const tax  = parseFloat($('#labourTaxSlab').val()) || 0;
        const base = rate * qty;
        const net  = base + (base * tax / 100);
        $('#labourNetAmount').val(net.toFixed(2));
    }


    /* ═══════════════════════════════════════
       PARTS — LOAD MODAL TABLE
    ═══════════════════════════════════════ */
    function loadPartTable() {
        $.ajax({
            url: "{{ route('employee.workshopmanager.parts-get') }}",
            type: 'GET',
            success: function (items) {
                if (!items || !items.length) {
                    $('#partTableBody').html('<tr><td colspan="8" class="text-center text-muted">No parts found</td></tr>');
                    return;
                }
                let html = '';
                $.each(items, function (i, item) {
                    html += `
                        <tr class="partItemRow"
                            data-id="${item.id}"
                            data-partname="${escAttr(item.partName)}"
                            data-partcode="${escAttr(item.partCode)}"
                            data-hsncode="${escAttr(item.hsnCode)}"
                            data-group="${escAttr(item.listofGroup)}"
                            data-unit="${escAttr(item.unit)}"
                            data-taxslab="${escAttr(item.taxSlab)}"
                            data-salesprice="${escAttr(item.salesPrice)}">
                            <td>
                                <button type="button" class="btn btn-success btn-sm selectPartItemBtn">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </td>
                            <td>${item.partName ?? ''}</td>
                            <td>${item.partCode ?? ''}</td>
                            <td>${item.hsnCode ?? ''}</td>
                            <td>${item.listofGroup ?? ''}</td>
                            <td>${item.unit ?? ''}</td>
                            <td>${item.salesPrice ?? ''}</td>
                            <td>${item.taxSlab ?? ''}</td>
                        </tr>`;
                });
                $('#partTableBody').html(html);
            },
            error: function () {
                $('#partTableBody').html('<tr><td colspan="8" class="text-center text-danger">Failed to load.</td></tr>');
            }
        });
    }

    let partLoaded = false;
    $('#partModal').on('show.bs.modal', function () {
        if (!partLoaded) { loadPartTable(); partLoaded = true; }
    });

    $('#partItemSearch').on('keyup', function () {
        const q = this.value.toLowerCase();
        $('#partTableBody tr').each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(q));
        });
    });

    $(document).on('click', '.selectPartItemBtn', function () {
        const $row = $(this).closest('.partItemRow');
        $('#partsId').val($row.data('id'));
        $('#partName').val($row.data('partname'));
        $('#partCode').val($row.data('partcode'));
        $('#partHsnCode').val($row.data('hsncode'));
        $('#salesPrice').val($row.data('salesprice'));
        $('#partTaxSlab').val($row.data('taxslab'));
        $('#partQuantity').val(1);
        $('#discount').val(0);
        recalcPartNet();
        $('#partModal').modal('hide');
    });

    // Recalc part net on qty/discount change
    $('#partQuantity, #discount').on('input', function () { recalcPartNet(); });

    function recalcPartNet() {
        const price    = parseFloat($('#salesPrice').val()) || 0;
        const qty      = parseFloat($('#partQuantity').val()) || 0;
        const tax      = parseFloat($('#partTaxSlab').val()) || 0;
        const disc     = parseFloat($('#discount').val()) || 0;
        const base     = price * qty;
        const afterDis = base - (base * disc / 100);
        const net      = afterDis + (afterDis * tax / 100);
        $('#partNetAmount').val(net.toFixed(2));
    }


    /* ═══════════════════════════════════════
       LABOUR ROWS — ADD / REMOVE
    ═══════════════════════════════════════ */
    let labourRows = [];

    $('#addLabourDetails').on('click', function () {
        const id      = $('#labourcodeId').val();
        const name    = $('#labourName').val().trim();
        const code    = $('#labourCode').val().trim();
        const hsn     = $('#labourHsnCode').val().trim();
        const qty     = parseFloat($('#labourQuantity').val()) || 0;
        const rate    = parseFloat($('#labourAmount').val()) || 0;
        const tax     = parseFloat($('#labourTaxSlab').val()) || 0;
        const net     = parseFloat($('#labourNetAmount').val()) || 0;

        if (!id)   { toastr.error('Please select a labour item.'); return; }
        if (qty <= 0) { toastr.error('Qty must be greater than 0.'); return; }

        // Duplicate check
        const exists = labourRows.some(r => r.id == id);
        if (exists) { toastr.error('This labour item is already added.'); return; }

        labourRows.push({ id, name, code, hsn, qty, rate, tax, net });
        renderLabourRows();
        updateAllSummary();
        clearLabourInputs();
        toastr.success('Labour added!');
    });

    function renderLabourRows() {
        const $tbody = $('#labourTableBodyRows');
        $tbody.empty();
        let gross = 0;

        if (!labourRows.length) {
            $tbody.html('<tr><td colspan="8" class="text-center text-muted py-3">No labour added yet</td></tr>');
        } else {
            labourRows.forEach(function (r, i) {
                gross += r.net;
                $tbody.append(`
                    <tr>
                        <td>${r.name}</td>
                        <td>${r.code}</td>
                        <td>${r.hsn}</td>
                        <td>${r.qty}</td>
                        <td>${(r.rate * r.qty).toFixed(2)}</td>
                        <td>${r.tax}%</td>
                        <td>${r.net.toFixed(2)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger btn-remove-labour" data-idx="${i}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>`);
            });
        }
        $('#labourGrossTotalAmount').text(gross.toFixed(2));
        rebuildLabourHidden();
    }

    $(document).on('click', '.btn-remove-labour', function () {
        const idx = parseInt($(this).data('idx'));
        Swal.fire({
            text: 'Remove this labour?', icon: 'question', showCancelButton: true,
            cancelButtonText: 'No', confirmButtonText: 'Yes',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (r) {
            if (!r.isConfirmed) return;
            labourRows.splice(idx, 1);
            renderLabourRows();
            updateAllSummary();
        });
    });

    function rebuildLabourHidden() {
        $('#appointmentForm input[name^="labours["]').remove();
        labourRows.forEach(function (r, i) {
            const n = i + 1;
            $('#appointmentForm').append(`
                <input type="hidden" name="labours[${n}][labourcodeId]" value="${r.id}">
                <input type="hidden" name="labours[${n}][qty]"          value="${r.qty}">
                <input type="hidden" name="labours[${n}][rate]"         value="${r.rate}">
                <input type="hidden" name="labours[${n}][taxSlab]"      value="${r.tax}">
                <input type="hidden" name="labours[${n}][netAmount]"    value="${r.net.toFixed(2)}">`);
        });
    }

    function clearLabourInputs() {
        $('#labourcodeId, #labourName, #labourCode, #labourHsnCode, #labourAmount, #labourTaxSlab, #labourNetAmount').val('');
        $('#labourQuantity').val(1);
    }


    /* ═══════════════════════════════════════
       PARTS ROWS — ADD / REMOVE
    ═══════════════════════════════════════ */
    let partsRows = [];

    $('#addPartDetails').on('click', function () {
        const id    = $('#partsId').val();
        const name  = $('#partName').val().trim();
        const code  = $('#partCode').val().trim();
        const hsn   = $('#partHsnCode').val().trim();
        const qty   = parseFloat($('#partQuantity').val()) || 0;
        const price = parseFloat($('#salesPrice').val()) || 0;
        const tax   = parseFloat($('#partTaxSlab').val()) || 0;
        const disc  = parseFloat($('#discount').val()) || 0;
        const net   = parseFloat($('#partNetAmount').val()) || 0;

        if (!id)   { toastr.error('Please select a part.'); return; }
        if (qty <= 0) { toastr.error('Qty must be greater than 0.'); return; }

        const exists = partsRows.some(r => r.id == id);
        if (exists) { toastr.error('This part is already added.'); return; }

        partsRows.push({ id, name, code, hsn, qty, price, tax, disc, net });
        renderPartRows();
        updateAllSummary();
        clearPartInputs();
        toastr.success('Part added!');
    });

    function renderPartRows() {
        const $tbody = $('#partTableBodyRows');
        $tbody.empty();
        let gross = 0;

        if (!partsRows.length) {
            $tbody.html('<tr><td colspan="9" class="text-center text-muted py-3">No parts added yet</td></tr>');
        } else {
            partsRows.forEach(function (r, i) {
                gross += r.net;
                $tbody.append(`
                    <tr>
                        <td>${r.name}</td>
                        <td>${r.code}</td>
                        <td>${r.hsn}</td>
                        <td>${r.qty}</td>
                        <td>${r.price.toFixed(2)}</td>
                        <td>${r.tax}%</td>
                        <td>${r.disc}%</td>
                        <td>${r.net.toFixed(2)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger btn-remove-part" data-idx="${i}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>`);
            });
        }
        $('#partGrossTotalAmount').text(gross.toFixed(2));
        rebuildPartHidden();
    }

    $(document).on('click', '.btn-remove-part', function () {
        const idx = parseInt($(this).data('idx'));
        Swal.fire({
            text: 'Remove this part?', icon: 'question', showCancelButton: true,
            cancelButtonText: 'No', confirmButtonText: 'Yes',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (r) {
            if (!r.isConfirmed) return;
            partsRows.splice(idx, 1);
            renderPartRows();
            updateAllSummary();
        });
    });

    function rebuildPartHidden() {
        $('#appointmentForm input[name^="parts["]').remove();
        partsRows.forEach(function (r, i) {
            const n = i + 1;
            $('#appointmentForm').append(`
                <input type="hidden" name="parts[${n}][partsId]"    value="${r.id}">
                <input type="hidden" name="parts[${n}][qty]"        value="${r.qty}">
                <input type="hidden" name="parts[${n}][salesPrice]" value="${r.price}">
                <input type="hidden" name="parts[${n}][taxSlab]"    value="${r.tax}">
                <input type="hidden" name="parts[${n}][discount]"   value="${r.disc}">
                <input type="hidden" name="parts[${n}][netAmount]"  value="${r.net.toFixed(2)}">`);
        });
    }

    function clearPartInputs() {
        $('#partsId, #partName, #partCode, #partHsnCode, #salesPrice, #partTaxSlab, #partNetAmount').val('');
        $('#partQuantity').val(1);
        $('#discount').val(0);
    }


    /* ═══════════════════════════════════════
       SUMMARY — update all three cards
    ═══════════════════════════════════════ */
    function fmt(n) { return '₹ ' + n.toFixed(2); }

    function updateAllSummary() {
        // Labour totals
        const labourBase  = labourRows.reduce((s, r) => s + (r.rate * r.qty), 0);
        const labourTax   = labourRows.reduce((s, r) => s + (r.rate * r.qty * r.tax / 100), 0);
        const labourGrand = labourBase + labourTax;

        // Part totals
        const partBase    = partsRows.reduce((s, r) => {
            const b = r.price * r.qty;
            return s + (b - b * r.disc / 100);
        }, 0);
        const partTax     = partsRows.reduce((s, r) => {
            const b = r.price * r.qty;
            const afterDis = b - b * r.disc / 100;
            return s + (afterDis * r.tax / 100);
        }, 0);
        const partGrand   = partBase + partTax;

        const cgstLabour  = labourTax / 2;
        const sgstLabour  = labourTax / 2;
        const cgstPart    = partTax / 2;
        const sgstPart    = partTax / 2;
        const cgstTotal   = (labourTax + partTax) / 2;
        const sgstTotal   = (labourTax + partTax) / 2;
        const grandTotal  = labourGrand + partGrand;

        // Labour card
        $('#rhs_labourTotalLabourAmount').text(fmt(labourBase));
        $('#rhs_labourCgstAmount').text(fmt(cgstLabour));
        $('#rhs_labourSgstAmount').text(fmt(sgstLabour));
        $('#rhs_labourGrandTotal').text(fmt(labourGrand));
        $('#row_labourCgst, #row_labourSgst').toggleClass('hidden', labourTax === 0);

        // Part card
        $('#rhs_partTotalPartAmount').text(fmt(partBase));
        $('#rhs_partCgstAmount').text(fmt(cgstPart));
        $('#rhs_partSgstAmount').text(fmt(sgstPart));
        $('#rhs_partGrandTotal').text(fmt(partGrand));
        $('#row_partCgst, #row_partSgst').toggleClass('hidden', partTax === 0);

        // Combined card
        $('#rhs_totalLabourAmount').text(fmt(labourGrand));
        $('#rhs_totalPartAmount').text(fmt(partGrand));
        $('#rhs_cgstAmount').text(fmt(cgstTotal));
        $('#rhs_sgstAmount').text(fmt(sgstTotal));
        $('#rhs_grandTotal').text(fmt(grandTotal));
        $('#row_cgst, #row_sgst').toggleClass('hidden', (labourTax + partTax) === 0);

        // Hidden grand total for form
        $('#grandTotalHidden').remove();
        $('#appointmentForm').append(`<input type="hidden" id="grandTotalHidden" name="grandTotal" value="${grandTotal.toFixed(2)}">`);
    }


    /* ═══════════════════════════════════════
       HELPER: escape HTML attribute values
    ═══════════════════════════════════════ */
    function escAttr(val) {
        if (val == null) return '';
        return String(val)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }


    /* ═══════════════════════════════════════
       FORM SUBMIT
    ═══════════════════════════════════════ */
    $('#appointmentForm').on('submit', function (e) {
        e.preventDefault();

        const isCustom = (getCurrentType() === 'Custom');

        if (isCustom) {
            if (!$('#customUseraccountId').val()) {
                toastr.error('Please select a party.');
                goStep(1); return;
            }
        } else {
            if (!$('#leadSelect').val()) {
                toastr.error('Please select a party.');
                goStep(1); return;
            }
        }

        if ($('#serviceTableBody tr').not('#servicePlaceholder').length === 0) {
            toastr.error('Please add at least one service.');
            goStep(1); return;
        }

        // baki existing submit code same rahega...
        const $btn = $('#addAppointmentSubmit');
        $btn.prop('disabled', true);
        const fd = new FormData(this);

        $.ajax({
            url: "{{ route('employee.workshopmanager.job-card.store') }}",
            method: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            success: function (res) {
                toastr.success(res?.success ?? 'Job card saved successfully.');
                setTimeout(function () {
                    window.location.href = "{{ route('employee.workshopmanager.job-card') }}";
                }, 700);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const errs = xhr.responseJSON.errors;
                    Object.keys(errs).forEach(function (field) {
                        const $el = $(`[name="${field}"]`);
                        if ($el.length) {
                            $el.addClass('is-invalid');
                            let $errBox = $(`#add-${field}-error`);
                            if ($errBox.length) $errBox.text(errs[field][0]).removeClass('d-none');
                        }
                    });
                    toastr.error('Please fix the validation errors.');
                } else {
                    toastr.error(xhr.responseJSON?.message ?? 'Something went wrong.');
                }
            },
            complete: function () { $btn.prop('disabled', false); }
        });
    });

    const UC = {!! json_encode($usercompany ?? null) !!};

    function getNameField(obj) {
        return obj.name ?? obj.stateName ?? obj.cityName ?? '';
    }
    $('#countryId, #stateId, #cityId').select2({
        width: '100%'
    });

    // country -> states
    $('#countryId').on('change', function() {
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change');
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        if (!countryId) {
            $('#stateId').html('<option value="">Select State</option>').trigger('change');
            return;
        }

        $.getJSON("{{ url('/api/states') }}/" + countryId)
            .done(function(states) {
                let html = '<option value="">Select State</option>';
                states.forEach(function(s) {
                    const code = s.iso2 ?? '';
                    const name = getNameField(s);
                    html += `<option value="${s.id}" data-code="${code}">${name}</option>`;
                });
                $('#stateId').html(html).trigger('change');

                // If editing, set state immediately if available
                if (UC && UC.stateId) {
                    $('#stateId').val(UC.stateId).trigger('change');
                }
            })
            .fail(function() {
                $('#stateId').html('<option value="">Select State</option>').trigger('change');
                console.error('Failed loading states');
            });
    });

    // state -> cities
    $('#stateId').on('change', function() {
        const stateId = $(this).val();
        $('#cityId').html('<option value="">Loading…</option>').trigger('change');

        if (!stateId) {
            $('#cityId').html('<option value="">Select City</option>').trigger('change');
            return;
        }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function(cities) {
                let html = '<option value="">Select City</option>';
                cities.forEach(function(c) {
                    html += `<option value="${c.id}">${getNameField(c)}</option>`;
                });
                $('#cityId').html(html).trigger('change');
            })
            .fail(function() {
                $('#cityId').html('<option value="">Select City</option>').trigger('change');
                console.error('Failed loading cities');
            });
    });

    // If editing, pre-trigger country change to populate states (this will cascade to city)
    if (UC && UC.countryId) {
        // set country select (it is server-rendered). Trigger change to load states
        $('#countryId').val(UC.countryId).trigger('change');
    }

    $('#addCreateAccountForm').validate({
        rules: {
            accountName: {
                required: true,
                minlength: 2
            },
            address1: {
                required: true,
                minlength: 2
            },
            countryId: {
                required: true
            },
            cityId: {
                required: true
            },
            stateId: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            mobileNo: {
                required: true,
                number: true,
                minlength: 10,
                maxlength: 10
            },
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
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function(el) {
            $(el).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            const fd = new FormData(form);

            const accountType = $('#addCreateAccountForm input[name="accountType"]:checked').val() || 'B2C';
            fd.set('type', accountType);

            // Decide URL: store vs update
            let url = "{{ route('employee.workshopmanager.user-create-account.store') }}";

            $('#addCreateAccountSubmitBtn').prop('disabled', true);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function(res) {
                    $('#create-account').modal('hide');
                    form.reset();
                    $('#addCreateAccountForm').validate().resetForm();
                    $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid').removeClass('is-valid is-invalid');
                    if (res && res.success) {
                        toastr.success(res.success);
                    } else if (res && res.message) {
                        toastr.success(res.message);
                    } else {
                        toastr.success('Saved successfully');
                    }

                    getCustomerAccount();
                    $('#add-lead').modal('show');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k) {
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
                    } else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: function() {
                    $('#addCreateAccountSubmitBtn').prop('disabled', false);
                }
            });
        }
    });

}); // end document ready
</script>
@endpush