@extends('layouts.app')
@section('title', $edit ? 'Edit Job Card' : 'Create Job Card')

@section('content')

<style>
    .hidden { display: none !important; }

    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399;
        text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin-bottom: 14px;
    }

    /* ── Steps ── */
    .jc-steps { display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
    .jc-step {
        flex: 1; min-width: 180px; display: flex; align-items: center; gap: 10px;
        background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px;
        font-weight: 600; color: #64748b;
    }
    .jc-step span {
        width: 26px; height: 26px; border-radius: 50%; background: #e2e8f0;
        display: inline-flex; align-items: center; justify-content: center; font-size: 13px;
    }
    .jc-step.active { border-color: #003399; color: #003399; }
    .jc-step.active span { background: #003399; color: #fff; }
    .jc-step.done span { background: #0f6e56; color: #fff; }

    .jc-data { border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 10px; height: 100%; }
    .jc-data small { display: block; color: #64748b; font-size: 11px; }
    .jc-data b { font-size: 13.5px; color: #1a1a2e; word-break: break-word; }
    .jc-thumb { width: 110px; text-align: center; font-size: 11px; color: #64748b; }
    .jc-thumb img { width: 110px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; }

    #customerResults { max-height: 300px; overflow-y: auto; }

    /* ── Documents / check point images ── */
    .file-list { display: flex; flex-wrap: wrap; gap: 10px; }
    .file-card { position: relative; display: flex; flex-direction: column; width: 96px; flex: 0 0 96px; text-align: center; }
    .file-card .file-preview {
        width: 96px; height: 78px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc;
        display: flex; align-items: center; justify-content: center; overflow: hidden;
    }
    .file-card .file-preview img { width: 100%; height: 100%; object-fit: cover; }
    .file-card .file-preview i { font-size: 32px; color: #dc2626; }
    .file-card .file-name { font-size: 11px; color: #64748b; line-height: 1.2; margin: 4px 0; }
    .file-card .file-actions { display: flex; gap: 6px; margin-top: auto; }
    .file-card .file-actions a {
        flex: 1; padding: 3px 0; border-radius: 6px; background: #eef2ff; color: #003399; font-size: 15px;
    }
    .file-card .file-actions a:hover { background: #dbe6ff; }
    .file-card .remove-new {
        position: absolute; top: -6px; right: -6px; width: 20px; height: 20px; border: none; border-radius: 50%;
        background: #dc2626; color: #fff; font-size: 12px; line-height: 1; padding: 0;
    }
    .cp-item { padding: 8px 0; border-bottom: 1px dashed #e2e8f0; }
    .cp-item:last-child { border-bottom: 0; }

    /* ── Party select + add button ── */
    .party-field { display: flex; align-items: stretch; gap: 8px; }
    .party-select { flex: 1 1 auto; min-width: 0; }
    .party-add {
        flex: 0 0 40px; width: 40px; min-height: 38px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center; font-size: 18px;
    }

    select.jc-locked + .select2-container { cursor: not-allowed; }
    select.jc-locked + .select2-container .select2-selection { background: #e9ecef !important; pointer-events: none; }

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

    /* ═══════════ TABLET + MOBILE (desktop par koi asar nahi) ═══════════ */
    @media (max-width: 1199.98px) {
        .main-wrapper.purchase-entry { width: 100%; max-width: 100%; min-width: 0; }
        #jobcardForm .card, #jobcardForm .card-body { min-width: 0; max-width: 100%; }
        #jobcardForm input[type="file"] { max-width: 100%; }
        #customerResults .list-group-item, .jc-data { overflow-wrap: anywhere; }
        .field-section-label { gap: 8px; }
        .field-section-label > button { flex-shrink: 0; }

        /* theme ki CSS row ko ek column bana deti hai, isliye wapas row */
        #jobcardForm .row { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; }

        /* fixed Back button steps ke upar aa jata tha */
        #backBtn { position: static; flex-shrink: 0; }

        /* Service table -> har service ek card */
        .custom-table-container { max-height: none !important; overflow: visible !important; border: 0; }
        #serviceDetailsTable, #serviceDetailsTable tbody, #serviceDetailsTable tr, #serviceDetailsTable td {
            display: block; width: 100% !important; min-width: 0 !important;
        }
        #serviceDetailsTable { border: 0; }
        #serviceDetailsTable thead { display: none; }
        #serviceDetailsTable tr {
            border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 12px; overflow: hidden;
        }
        #serviceDetailsTable td {
            border: 0; border-bottom: 1px solid #eef2f7; padding: 10px 12px;
            white-space: normal !important; text-align: left; overflow-wrap: anywhere;
        }
        #serviceDetailsTable td:last-child { border-bottom: 0; }
        #serviceDetailsTable td[data-label]::before {
            content: attr(data-label); display: block; margin-bottom: 4px;
            font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: .05em;
        }
        #serviceDetailsTable td.svc-action { display: flex; justify-content: flex-end; gap: 6px; background: #f8fafc; }
    }

    /* Tablet : Party card 2 x 2 */
    @media (min-width: 768px) and (max-width: 1199.98px) {
        .party-row > [class*="col-"] { flex: 0 0 auto; width: 50%; }
    }

    /* Mobile */
    @media (max-width: 767.98px) {
        #backBtn { padding: 6px 14px !important; }

        .jc-steps { flex-wrap: nowrap; gap: 6px; }
        .jc-step {
            min-width: 0; flex-direction: column; justify-content: flex-start; gap: 4px;
            padding: 8px 4px; font-size: 11.5px; line-height: 1.25; text-align: center;
        }

        #jobcardForm .card-body { padding: 14px 12px; }

        .file-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); }
        .file-card { width: auto; }
        .file-card .file-preview { width: 100%; }
        #gpImages { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 10px !important; }
        .jc-thumb, .jc-thumb img { width: 100%; }

        .jc-footer { gap: 8px; }
        .jc-footer > button { flex: 1; justify-content: center; }
    }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">{{ $edit ? 'Edit Job Card - ' . $edit['jobCardNo'] : 'Create Job Card' }}</div>
        <a href="{{ route('job-card') }}" id="backBtn" class="btn btn-primary px-4">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <div class="jc-steps">
        <div class="jc-step active" data-step="1"><span>1</span> Gate Pass</div>
        <div class="jc-step" data-step="2"><span>2</span> Customer &amp; Party</div>
        <div class="jc-step" data-step="3"><span>3</span> Service Details</div>
    </div>

    <form id="jobcardForm" autocomplete="off">
        @csrf
        <input type="hidden" name="customerSource" id="customerSource">
        <input type="hidden" name="customerId" id="customerId">

        {{-- ═══════════ STEP 1 : GATE PASS ═══════════ --}}
        <div class="jc-pane" data-step="1">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-id-badge-2 me-1"></i>Gate Pass</div>
                    <div class="row g-3">
                        <div class="col-lg-4 col-md-6">
                            <label class="form-label fw-bold">Gate Pass No</label>
                            <select class="form-select" name="gatepassId" id="gatepassId" style="width:100%" {{ $edit ? 'disabled' : '' }}>
                                <option value=""></option>
                                @foreach($gatePassList as $gp)
                                    <option value="{{ $gp->id }}" {{ $edit ? 'selected' : '' }}>
                                        {{ $gp->gatePassNo }}{{ $gp->customerName ? ' — ' . $gp->customerName : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @if($edit)
                                <input type="hidden" name="gatepassId" value="{{ $edit['gatepassId'] }}">
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div id="gatePassData" class="hidden">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="field-section-label"><i class="ti ti-car me-1"></i>Chassis / Battery / Motor / Charger</div>
                        <div class="row g-3">
                            @foreach(['chassisNo' => 'Chassis No', 'batteryNo' => 'Battery No', 'motorNo' => 'Motor No', 'chargerNo' => 'Charger No'] as $name => $label)
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label fw-bold">{{ $label }}</label>
                                    <input type="text" class="form-control vehicle-input" name="{{ $name }}" id="{{ $name }}"
                                           maxlength="100" placeholder="Enter {{ $label }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <div class="field-section-label"><i class="ti ti-file-info me-1"></i>Gate Pass Details</div>
                        <div class="row g-2" id="gpInfo"></div>

                        <div class="field-section-label mt-4">Checklist</div>
                        <div class="row g-2" id="gpChecklist"></div>

                        <div class="field-section-label mt-4">Customer Voice</div>
                        <div id="gpVoices"></div>

                        <div class="field-section-label mt-4">Images</div>
                        <div class="d-flex flex-wrap gap-3" id="gpImages"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════ STEP 2 : CUSTOMER + PARTY ═══════════ --}}
        <div class="jc-pane hidden" data-step="2">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerType" id="typeOld" value="old" checked {{ $edit ? 'disabled' : '' }}>
                            <label class="form-check-label fw-bold" for="typeOld">Old Customer</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="customerType" id="typeNew" value="new" {{ $edit ? 'disabled' : '' }}>
                            <label class="form-check-label fw-bold" for="typeNew">New Customer</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3" id="oldCustomerBox">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-search me-1"></i>Search Customer</div>
                    <input type="text" class="form-control" id="customerSearch"
                        placeholder="Customer Name, Mobile No, Chassis No, Battery No, Motor No, Charger No">
                    <div class="list-group mt-2" id="customerResults"></div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="field-section-label"><i class="ti ti-users me-1"></i>Party</div>
                    <div class="row party-row">
                        <div class="col-lg-5 col-md-6 mb-3">
                            <label class="form-label fw-bold">Party Name <span class="text-danger">*</span></label>
                            <div class="party-field">
                                <div class="party-select">
                                    <select class="form-select" name="useraccountId" id="useraccountId" style="width:100%">
                                        <option value="">Select Party</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-primary party-add" id="addPartyBtn" title="Add Party"
                                        data-bs-toggle="modal" data-bs-target="#create-account">
                                    <i class="ti ti-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3">
                            <label class="form-label fw-bold" for="dmsNo">DMS No
                                <span class="text-danger dms-star">*</span>
                                <small class="text-muted dms-optional hidden">(Optional)</small>
                            </label>
                            <input type="text" class="form-control dms-input" name="dmsNo" id="dmsNo" maxlength="100"
                                   placeholder="Enter DMS No">
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3">
                            <label class="form-label fw-bold" for="dmsDate">DMS Date
                                <span class="text-danger dms-star">*</span>
                                <small class="text-muted dms-optional hidden">(Optional)</small>
                            </label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker dms-input" name="dmsDate" id="dmsDate"
                                       placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <label class="form-label fw-bold" for="dmsProof">DMS Proof
                                <span class="text-danger dms-star">*</span>
                                <small class="text-muted dms-optional hidden">(Optional)</small>
                            </label>
                            <input type="file" class="form-control dms-input" name="dmsProof" id="dmsProof"
                                   accept=".jpg,.jpeg,.png,.webp,.pdf">
                            <small class="text-muted">Max 5 MB</small>
                            @if($edit && $edit['dmsProof'])
                                <div class="small mt-1">
                                    Saved proof:
                                    <a href="{{ $edit['dmsProof'] }}" target="_blank">View</a> |
                                    <a href="{{ $edit['dmsProof'] }}" download>Download</a>
                                    <div class="text-muted">Choose a file only to replace it.</div>
                                </div>
                            @endif
                            <div class="file-list mt-2" id="dmsPreview"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3 hidden" id="customerCard">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center field-section-label">
                        <span><i class="ti ti-user me-1"></i>Customer Details <span class="badge ms-2" id="customerBadge"></span></span>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="clearCustomer">Remove</button>
                    </div>
                    <div class="row g-2" id="customerInfo"></div>

                    <div id="customerDocsWrapper" class="hidden">
                        <div class="field-section-label mt-4"><i class="ti ti-files me-1"></i>Images &amp; Documents</div>
                        <div class="file-list" id="customerDocs"></div>
                    </div>
                </div>
            </div>

            <div class="card mb-3 hidden" id="newCustomerBox">
                <div class="card-body">
                    @foreach($customerGroups as $group => $groupFields)
                        <div class="field-section-label mt-3">{{ $group }}</div>
                        <div class="row g-3">
                            @foreach($groupFields as $key => [$label, $type])
                                @php
                                    $required = in_array($key, \App\Support\CustomerDataFields::REQUIRED);
                                    $options = $type === 'yesno' ? ['Yes', 'No']
                                        : (str_starts_with($type, 'select:') ? explode(',', substr($type, 7)) : []);
                                @endphp
                                <div class="{{ $type === 'long' ? 'col-lg-6 col-12' : 'col-lg-3 col-md-6' }}">
                                    <label class="form-label fw-bold" for="nc_{{ $key }}">
                                        {{ $label }} @if($required)<span class="text-danger">*</span>@endif
                                    </label>

                                    @if($options)
                                        <select class="form-select nc-input" name="newCustomer[{{ $key }}]" id="nc_{{ $key }}" disabled>
                                            <option value="">Select</option>
                                            @foreach($options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($type === 'long')
                                        <textarea class="form-control nc-input" name="newCustomer[{{ $key }}]" id="nc_{{ $key }}"
                                                rows="2" maxlength="1000" disabled></textarea>
                                    @elseif($type === 'date')
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker nc-input" name="newCustomer[{{ $key }}]"
                                                id="nc_{{ $key }}" placeholder="Select Date" disabled>
                                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                        </div>
                                    @else
                                        <input class="form-control nc-input" name="newCustomer[{{ $key }}]" id="nc_{{ $key }}"
                                            type="{{ $type === 'money' ? 'number' : 'text' }}"
                                            @if($type === 'money') step="0.01" @endif
                                            @if($type === 'mobile') maxlength="10" inputmode="numeric" @endif
                                            @if($required) data-required="{{ $label }}" @endif
                                            disabled>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ═══════════ STEP 3 : SERVICE DETAILS ═══════════ --}}
        <div class="jc-pane hidden" data-step="3">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center field-section-label">
                        <span><i class="ti ti-calendar-event me-1"></i>Service Details</span>
                        <button type="button" class="btn btn-sm btn-success" id="addServiceBtn">
                            <i class="fa-solid fa-plus me-1"></i> Add Service
                        </button>
                    </div>

                    <div class="table-responsive custom-table-container" style="max-height:600px;">
                        <table class="table table-bordered align-middle mb-0 custom-table" id="serviceDetailsTable">
                            <thead class="custom-thead">
                                <tr>
                                    <th style="min-width:200px;">Customer Voice</th>
                                    <th style="min-width:320px;">Check Point Type</th>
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
        </div>

        <div class="jc-footer">
            <button type="button" class="btn btn-secondary px-4 hidden" id="prevBtn">Previous</button>
            <button type="button" class="btn btn-primary px-4" id="nextBtn">Next</button>
            <button type="submit" id="jobcardSubmit" class="btn-jc-submit hidden">
                <i class="ti ti-device-floppy me-1"></i> {{ $edit ? 'Update' : 'Submit' }}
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
                    <small class="text-danger hidden" id="svcVoiceHint"></small>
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
    const EDIT = @json($edit);      // create me null

    function esc(v) { return $('<div>').text(v ?? '').html().replace(/"/g, '&quot;'); }

    let services = [];
    let editIdx = null;
    let pendingPartyId = null;
    let step = 1;
    let gatePassLoaded = false;
    let searchTimer = null;
    let searchSeq = 0;
    let customerSeq = 0;
    let gatePassInfo = {};
    let checkpoints = {};   // voiceId => [{key, type, images}]
    let cpFiles = {};       // "voiceId|key" => [File] (job card me upload hone wali)

    // image / pdf card : neeche view aur download icon
    function fileCard(url, label) {
        const isPdf = /\.pdf$/i.test(url);
        return `<div class="file-card">
                    <div class="file-preview">${isPdf
                        ? '<i class="ti ti-file-type-pdf"></i>'
                        : `<img src="${esc(url)}" alt="${esc(label)}">`}</div>
                    <div class="file-name">${esc(label)}</div>
                    <div class="file-actions">
                        <a href="${esc(url)}" target="_blank" title="View"><i class="ti ti-eye"></i></a>
                        <a href="${esc(url)}" download title="Download"><i class="ti ti-download"></i></a>
                    </div>
                </div>`;
    }

    $('#gatepassId').select2({ width: '100%', placeholder: 'Select Gate Pass', allowClear: true });
    $('#useraccountId').select2({ width: '100%', placeholder: 'Select Party' });
    $('#svcVoiceId, #svcComplaintId, #svcSolutionId').select2({ width: '100%', dropdownParent: $('#serviceModal') });

    /* ═══════════════════════════════════════
       STEPS
    ═══════════════════════════════════════ */
    function showStep(n) {
        step = n;
        $('.jc-pane').each(function () { $(this).toggleClass('hidden', $(this).data('step') !== n); });
        $('.jc-step').each(function () {
            const s = $(this).data('step');
            $(this).toggleClass('active', s === n).toggleClass('done', s < n);
        });
        $('#prevBtn').toggleClass('hidden', n === 1);
        $('#nextBtn').toggleClass('hidden', n === 3);
        $('#jobcardSubmit').toggleClass('hidden', n !== 3);
        window.scrollTo(0, 0);
    }

    function stepValid(n) {
        if (n === 1 && (!$('#gatepassId').val() || !gatePassLoaded)) {
            toastr.error('Please select a gate pass.');
            return false;
        }
        if (n === 2 && !$('#useraccountId').val()) {
            toastr.error('Please select a party.');
            return false;
        }
        if (n === 2 && customerType() === 'new') {
            const $empty = $('.nc-input[data-required]').filter(function () { return !$.trim($(this).val()); });
            if ($empty.length) {
                $empty.addClass('is-invalid');
                toastr.error('Please enter ' + $empty.first().data('required') + '.');
                return false;
            }
            if (!/^\d{10}$/.test($.trim($('#nc_mobileNo').val()))) {
                $('#nc_mobileNo').addClass('is-invalid');
                toastr.error('Mobile number must be 10 digits.');
                return false;
            }
        }
        if (n === 2 && customerType() === 'old') {
            const required = [['#dmsNo', 'Please enter DMS No.'], ['#dmsDate', 'Please select DMS date.'], ['#dmsProof', 'Please upload DMS proof.']];
            // edit me proof pehle se saved ho to dobara zaruri nahi
            const missing = required.filter(([field]) => !$.trim($(field).val())
                && !(field === '#dmsProof' && EDIT && EDIT.dmsProof));

            missing.forEach(([field]) => $(field).addClass('is-invalid'));
            if (missing.length) {
                toastr.error(missing[0][1]);
                return false;
            }
        }
        return true;
    }

    $('#nextBtn').on('click', function () { if (stepValid(step)) showStep(step + 1); });
    $('#prevBtn').on('click', function () { showStep(step - 1); });

    /* ═══════════════════════════════════════
       PARTY
    ═══════════════════════════════════════ */
    function setParty(id) {
        $('#useraccountId').val(id ? String(id) : '').trigger('change.select2');
    }

    function lockParty(lock) {
        $('#useraccountId').toggleClass('jc-locked', lock).attr('tabindex', lock ? -1 : 0);
        $('#addPartyBtn').prop('disabled', lock);
    }

    function addPartyOption(party) {
        if ($('#useraccountId option[value="' + party.id + '"]').length) return;
        const text = party.accountName + (party.mobileNo ? ' — ' + party.mobileNo : '');
        $('#useraccountId').append(new Option(text, party.id));
    }

    function getCustomerAccount(selectId) {
        $.getJSON("{{ route('create-account.customer-list') }}")
            .done(function (accounts) {
                const current = selectId || $('#useraccountId').val() || pendingPartyId;
                const $locked = $('#useraccountId').hasClass('jc-locked') ? $('#useraccountId option:selected').clone() : null;

                let html = '<option value="">Select Party</option>';
                accounts.forEach(function (ac) {
                    html += `<option value="${ac.id}">${esc(ac.accountName)}${ac.mobileNo ? ' — ' + esc(ac.mobileNo) : ''}</option>`;
                });
                $('#useraccountId').html(html);

                if ($locked && !$('#useraccountId option[value="' + $locked.val() + '"]').length) {
                    $('#useraccountId').append($locked);
                }
                if (EDIT && EDIT.party) addPartyOption(EDIT.party);
                setParty(current);
            })
            .fail(function () { toastr.error('Failed to load party list.'); });
    }
    getCustomerAccount();

    /* ═══════════════════════════════════════
       DMS DETAILS
    ═══════════════════════════════════════ */
    let dmsUrl = null;

    function clearDmsPreview() {
        if (dmsUrl) URL.revokeObjectURL(dmsUrl);
        dmsUrl = null;
        $('#dmsPreview').empty();
    }

    $('.dms-input').on('input change dp.change', function () { $(this).removeClass('is-invalid'); });

    $('#dmsProof').on('change', function () {
        clearDmsPreview();
        const file = this.files[0];
        if (!file) return;

        if (!/\.(jpe?g|png|webp|pdf)$/i.test(file.name) || file.size > 5 * 1024 * 1024) {
            toastr.error('DMS proof must be an image or PDF up to 5 MB.');
            $(this).val('');
            return;
        }

        dmsUrl = URL.createObjectURL(file);
        $('#dmsPreview').html(`
            <div class="file-card">
                <div class="file-preview">${/\.pdf$/i.test(file.name)
                    ? '<i class="ti ti-file-type-pdf"></i>'
                    : `<img src="${dmsUrl}" alt="DMS Proof">`}</div>
                <div class="file-name">DMS Proof</div>
                <div class="file-actions">
                    <a href="${dmsUrl}" target="_blank" title="View"><i class="ti ti-eye"></i></a>
                </div>
                <button type="button" class="remove-new" id="removeDmsProof" title="Remove">&times;</button>
            </div>`);
    });

    $(document).on('click', '#removeDmsProof', function () {
        $('#dmsProof').val('');
        clearDmsPreview();
    });

    /* ═══════════════════════════════════════
       STEP 1 : GATE PASS
    ═══════════════════════════════════════ */
    function box(label, value, col) {
        return `<div class="${col || 'col-lg-3 col-md-4 col-6'}"><div class="jc-data"><small>${esc(label)}</small><b>${esc(value === null || value === '' ? '—' : value)}</b></div></div>`;
    }

    function clearCustomer() {
        customerSeq++;
        searchSeq++;
        $('#customerSource, #customerId, #customerSearch').val('');
        $('#customerResults, #customerInfo, #customerDocs').empty();
        $('#customerDocsWrapper').addClass('hidden');
        $('#customerCard').addClass('hidden');
        if ($('#useraccountId').hasClass('jc-locked')) {
            lockParty(false);
            setParty(pendingPartyId);
        }
    }

    function clearGatePass() {
        gatePassLoaded = false;
        pendingPartyId = null;
        clearCustomer();
        setParty(null);
        $('#gatePassData').addClass('hidden');
        $('#gpInfo, #gpChecklist, #gpVoices, #gpImages').empty();
        $('.vehicle-input').val('').prop('readonly', false);
        $('.dms-input').val('').removeClass('is-invalid');
        clearDmsPreview();
        services = [];
        checkpoints = {};
        cpFiles = {};
        renderServices();
        gatePassInfo = {};
        $('.nc-input').val('').prop('readonly', false).removeClass('is-invalid');
        $('#typeOld').prop('checked', true);
        setCustomerType('old');
    }

    $('#gatepassId').on('change', function () {
        const gatepassId = $(this).val();
        clearGatePass();
        if (!gatepassId) return;

        $.getJSON("{{ route('job-card.gatepass-details') }}", { gatepassId, jobcardId: EDIT ? EDIT.id : '' })
            .done(function (res) {
                if (gatepassId !== $('#gatepassId').val()) return;   // purana response

                // gate pass me value hai to readonly, nahi to enter kar sakte hain
                $.each(res.vehicle, function (name, value) {
                    $('#' + name).val(value || '').prop('readonly', !!value);
                });

                gatePassInfo = res.info;
                $('#gpInfo').html($.map(res.info, (v, k) => box(k, v)).join(''));
                $('#gpChecklist').html($.map(res.checklist, (v, k) => box(k, v, 'col-lg-2 col-md-3 col-6')).join(''));

                $('#gpVoices').html(res.voices.length
                    ? '<ol class="mb-0">' + res.voices.map(v => `<li>${esc(v.voiceText)}</li>`).join('') + '</ol>'
                    : '<span class="text-muted">No customer voice</span>');

                $('#gpImages').html(res.images.length
                    ? res.images.map(i => `<a class="jc-thumb" href="${esc(i.url)}" target="_blank">
                            ${/\.pdf$/i.test(i.url)
                                ? '<i class="ti ti-file-type-pdf d-block fs-1"></i>'
                                : `<img src="${esc(i.url)}" alt="${esc(i.label)}">`}
                            <div>${esc(i.label)}</div></a>`).join('')
                    : '<span class="text-muted">No images</span>');

                // Appointment wale gate pass me party auto-select
                if (res.useraccountId) {
                    pendingPartyId = res.useraccountId;
                    setParty(pendingPartyId);
                }

                checkpoints = res.checkpoints || {};
                services = res.voices.map(function (v) {
                    return {
                        customervoiceId: v.customervoiceId, voiceText: v.voiceText,
                        pickVoice: !v.customervoiceId,      // id nahi mili to list se select karni hogi
                        complaintId: '', complaintText: '', solutionId: '', solutionText: '',
                        fromGatePass: true
                    };
                });
                renderServices();
                if (EDIT) applyEdit();

                gatePassLoaded = true;
                $('#gatePassData').removeClass('hidden');
            })
            .fail(function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Failed to load gate pass details.');
                $('#gatepassId').val(null).trigger('change.select2');
                clearGatePass();
            });
    });

    /* ═══════════ EDIT : saved data wapas bharo ═══════════ */
    function applyEdit() {
        pendingPartyId = EDIT.useraccountId;
        if (EDIT.party) addPartyOption(EDIT.party);
        setParty(pendingPartyId);

        $('#dmsNo').val(EDIT.dmsNo);
        $('#dmsDate').val(EDIT.dmsDate);

        if (EDIT.isNewCustomer) {
            $.each(EDIT.newCustomer, function (key, value) { $('#nc_' + key).val(value); });
            $('#typeNew').prop('checked', true);
            setCustomerType('new');
        }

        services = EDIT.services.map(s => ({ ...s }));
        renderServices();
    }

    /* ═══════════ OLD / NEW CUSTOMER ═══════════ */
    function customerType() {
        return $('input[name="customerType"]:checked').val();
    }

    function setCustomerType(type) {
        const isNew = type === 'new';
        if (isNew) clearCustomer();

        $('#oldCustomerBox').toggleClass('hidden', isNew);
        $('#newCustomerBox').toggleClass('hidden', !isNew);
        $('.nc-input').prop('disabled', !isNew);

        // New Customer me DMS optional
        $('.dms-star').toggleClass('hidden', isNew);
        $('.dms-optional').toggleClass('hidden', !isNew);
        if (isNew) $('.dms-input').removeClass('is-invalid');

        if (isNew) prefillNewCustomer();
    }

    // gate pass me jo data hai wo pehle se bhar do
    function prefillNewCustomer() {
        const values = {
            customerName: gatePassInfo['Customer Name'],
            mobileNo: gatePassInfo['Mobile No'],
            address: gatePassInfo['Address'],
            modelName: gatePassInfo['Model'],
            variantName: gatePassInfo['Variant'],
            colourName: gatePassInfo['Colour']
        };
        // edit me saved data hi rahega, gate pass se dobara nahi bharna
        if (!EDIT) {
            $.each(values, function (key, value) {
                const $el = $('#nc_' + key);
                if (!$el.val()) $el.val(value || '');
            });
        }

        $('.vehicle-input').each(function () {
            $('#nc_' + this.id).val(this.value).prop('readonly', this.readOnly);
        });
    }

    $('input[name="customerType"]').on('change', function () { setCustomerType(this.value); });
    $('.vehicle-input').on('input', function () { $('#nc_' + this.id).val(this.value); });
    $('.nc-input').on('input change dp.change', function () { $(this).removeClass('is-invalid'); });

    /* ═══════════════════════════════════════
       STEP 2 : CUSTOMER SEARCH
    ═══════════════════════════════════════ */
    $('#customerSearch')
        .on('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); })
        .on('input', function () {
            clearTimeout(searchTimer);
            const q = $.trim($(this).val());
            const seq = ++searchSeq;

            if (q.length < 2) { $('#customerResults').empty(); return; }

            searchTimer = setTimeout(function () {
                $.getJSON("{{ route('job-card.customer-search') }}", { q })
                    .done(function (rows) {
                        if (seq !== searchSeq) return;

                        if (!rows.length) {
                            $('#customerResults').html('<div class="list-group-item text-muted">No customer found</div>');
                            return;
                        }

                        $('#customerResults').html(rows.map(function (r) {
                            const vehicle = [['Chassis', r.chassisNo], ['Battery', r.batteryNo], ['Motor', r.motorNo], ['Charger', r.chargerNo]]
                                .filter(x => x[1]).map(x => x[0] + ': ' + esc(x[1])).join(' | ');

                            return `<button type="button" class="list-group-item list-group-item-action customer-row"
                                        data-id="${r.id}" data-source="${r.source}">
                                        <b>${esc(r.customerName)}</b> ${r.mobileNo ? '— ' + esc(r.mobileNo) : ''}
                                        <span class="badge float-end ${r.source === 'booking' ? 'bg-success' : 'bg-info'}">
                                            ${r.source === 'booking' ? 'Booking' : 'Customer Data'}</span>
                                        <div class="small text-muted">${vehicle}</div>
                                    </button>`;
                        }).join(''));
                    })
                    .fail(function () { toastr.error('Customer search failed.'); });
            }, 350);
        });

    $(document).on('click', '.customer-row', function () {
        const id = $(this).data('id'), source = $(this).data('source');
        clearCustomer();
        const seq = customerSeq;

        $.getJSON("{{ route('job-card.customer-details') }}", { id, source })
            .done(function (res) {
                if (seq !== customerSeq) return;

                $('#customerSource').val(res.source);
                $('#customerId').val(id);
                $('#customerInfo').html(res.details.map(d => box(d.label, d.value)).join(''));
                $('#customerBadge')
                    .text(res.source === 'booking' ? 'Booking' : 'Customer Data')
                    .removeClass('bg-success bg-info')
                    .addClass(res.source === 'booking' ? 'bg-success' : 'bg-info');

                const docs = res.documents || [];
                $('#customerDocs').html(docs.length
                    ? docs.map(d => fileCard(d.url, d.label)).join('')
                    : '<span class="text-muted">No images / documents</span>');
                $('#customerDocsWrapper').toggleClass('hidden', res.source !== 'booking');
                $('#customerCard').removeClass('hidden');

                if (res.party) {            // booking : party auto + readonly
                    addPartyOption(res.party);
                    setParty(res.party.id);
                    lockParty(true);
                } else {                    // customerdata : dropdown / plus button
                    setParty(null);
                    if (res.source === 'booking') toastr.warning('Booking me party account nahi mila, manually select karein.');
                }
            })
            .fail(function (xhr) { toastr.error(xhr.responseJSON?.message || 'Failed to load customer.'); });
    });

    $('#clearCustomer').on('click', clearCustomer);

    /* ═══════════════════════════════════════
       SERVICE TABLE
    ═══════════════════════════════════════ */
    function renderServices() {
        const $tbody = $('#serviceTableBody').empty();

        if (!services.length) {
            $tbody.html(`
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                        No service added. Use Add Service.
                    </td>
                </tr>`);
        } else {
            services.forEach(function (s, i) {
                const incomplete = (!s.customervoiceId || !s.complaintId || !s.solutionId);
                $tbody.append(`
                    <tr class="${incomplete ? 'table-warning' : ''}">
                        <td data-label="Customer Voice">${esc(s.voiceText)}</td>
                        <td data-label="Check Point Type">${checkpointCell(s.customervoiceId, i)}</td>
                        <td data-label="Complaint">${s.complaintText ? esc(s.complaintText) : '<span class="text-muted">—</span>'}</td>
                        <td data-label="Solution">${s.solutionText ? esc(s.solutionText) : '<span class="text-muted">—</span>'}</td>
                        <td class="text-center svc-action">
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

    // Ek voice ke check point sirf uski pehli row me dikhte hain
    function checkpointCell(voiceId, rowIndex) {
        if (!voiceId) return '<span class="text-muted">Select customer voice</span>';

        const first = services.findIndex(s => String(s.customervoiceId) === String(voiceId));
        if (first !== rowIndex) return '<span class="text-muted">Same as above</span>';

        const list = checkpoints[voiceId] || [];
        if (!list.length) return '<span class="text-muted">No check point type added</span>';

        return list.map(function (cp) {
            const id = `${voiceId}|${cp.key}`;
            let body = '';

            if (cp.images.length) {
                // gate pass wali images : view / download
                body = cp.images.map((url, n) => fileCard(url, 'Image ' + (n + 1))).join('');
            } else {
                body = (cpFiles[id] || []).map(function (f, n) {
                    return `<div class="file-card">
                                <div class="file-preview"><img src="${f.previewUrl}" alt=""></div>
                                <div class="file-name">New</div>
                                <button type="button" class="remove-new" data-id="${id}" data-n="${n}" title="Remove">&times;</button>
                            </div>`;
                }).join('');
            }

            return `<div class="cp-item">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="fw-semibold">${esc(cp.type)}</span>
                            ${cp.images.length ? '' : `
                            <label class="btn btn-sm btn-outline-primary mb-0">
                                <i class="ti ti-camera-plus me-1"></i>Upload
                                <input type="file" class="d-none cp-file" data-id="${id}" multiple
                                       accept=".jpg,.jpeg,.png,.webp">
                            </label>`}
                        </div>
                        <div class="file-list">${body}</div>
                    </div>`;
        }).join('');
    }

    $(document).on('change', '.cp-file', function () {
        const id = $(this).data('id');
        const list = cpFiles[id] || (cpFiles[id] = []);

        Array.from(this.files).forEach(function (file) {
            if (!/\.(jpe?g|png|webp)$/i.test(file.name)) { toastr.error(file.name + ' is not a valid image'); return; }
            if (file.size > 10 * 1024 * 1024) { toastr.error(file.name + ' is larger than 10 MB'); return; }
            file.previewUrl = URL.createObjectURL(file);
            list.push(file);
        });
        renderServices();
    });

    $(document).on('click', '.remove-new', function () {
        cpFiles[$(this).data('id')].splice(Number($(this).data('n')), 1);
        renderServices();
    });

    function rebuildServiceHidden() {
        $('#jobcardForm input[name^="services["]').remove();
        services.forEach(function (s, i) {
            $('#jobcardForm').append(`
                <input type="hidden" name="services[${i}][id]"              value="${s.id || ''}">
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
        $('#svcVoiceId .tmp-voice').remove();
        $('#svcVoiceHint').addClass('hidden');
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

        // voice master list me na ho (delete ho gayi ho) to bhi gate pass wala naam dikhe
        $('#svcVoiceId .tmp-voice').remove();
        if (s.customervoiceId && !$('#svcVoiceId option[value="' + s.customervoiceId + '"]').length) {
            $('#svcVoiceId').append($(new Option(s.voiceText, s.customervoiceId)).addClass('tmp-voice'));
        }

        $('#svcVoiceHint')
            .text(s.pickVoice ? 'Gate pass voice "' + s.voiceText + '" master list me nahi mili, list se select karein.' : '')
            .toggleClass('hidden', !s.pickVoice);

        // Gate pass ki voice change nahi hogi (jiski id nahi thi use chhod kar)
        $('#svcVoiceId')
            .val(s.customervoiceId ? String(s.customervoiceId) : '')
            .prop('disabled', !!s.fromGatePass && !s.pickVoice)
            .trigger('change.select2');

        $('#svcComplaintId .tmp-complaint').remove();
        if (s.complaintId && !$('#svcComplaintId option[value="' + s.complaintId + '"]').length) {
            $('#svcComplaintId').append($(new Option(s.complaintText, s.complaintId)).addClass('tmp-complaint'));
        }
        $('#svcComplaintId').val(s.complaintId ? String(s.complaintId) : '').trigger('change.select2');
        loadSolutions(s.complaintId, s.solutionId);

        $('#serviceModal').modal('show');
    });

    // SAVE (add + edit dono)
    $('#saveServiceBtn').on('click', function () {
        const isNew = (editIdx === null);

        const fromList = isNew || services[editIdx].pickVoice;
        const vId = fromList ? $('#svcVoiceId').val() : services[editIdx].customervoiceId;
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
            id: isNew ? '' : services[editIdx].id,
            customervoiceId: vId,
            voiceText: fromList ? $('#svcVoiceId option:selected').text().trim() : services[editIdx].voiceText,
            pickVoice: isNew ? false : services[editIdx].pickVoice,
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
        for (const n of [1, 2]) {
            if (!stepValid(n)) { showStep(n); return false; }
        }
        if (!services.length) {
            toastr.error('Please add at least one service.');
            return false;
        }
        if (services.some(s => !s.customervoiceId || !s.complaintId || !s.solutionId)) {
            renderServices();   // incomplete rows highlight
            toastr.error('Please select Customer Voice, Complaint and Solution for every service.');
            return false;
        }
        return true;
    }

    function buildFormData(form) {
        const fd = new FormData(form);
        const used = services.map(s => String(s.customervoiceId));

        $.each(cpFiles, function (id, files) {
            const [voiceId, key] = id.split('|');
            if (!used.includes(voiceId)) return;   // hata di gayi service ki images nahi bhejni
            files.forEach(f => fd.append(`checkpointImages[${voiceId}][${key}][]`, f));
        });
        return fd;
    }

    $('#jobcardForm').on('submit', function (e) {
        e.preventDefault();

        if (step < 3) { $('#nextBtn').trigger('click'); return; }
        if (!validateForm()) return;

        const $btn = $('#jobcardSubmit');
        $btn.prop('disabled', true);

        $.ajax({
            url: EDIT ? EDIT.updateUrl : "{{ route('job-card.store') }}",
            method: 'POST',
            data: buildFormData(this),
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

    // edit me gate pass apne aap load ho
    if (EDIT) $('#gatepassId').trigger('change');

});
</script>
@endpush