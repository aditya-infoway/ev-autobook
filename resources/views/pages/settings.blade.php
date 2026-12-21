@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
<style>
    .settings-sidebar-div {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.sidebar-title {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 15px;
    border-bottom: 1px solid #eee;
    padding-bottom: 8px;
}

.settings-menu .nav-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    margin-bottom: 6px;
    border-radius: 8px;
    color: #555;
    font-weight: 500;
    transition: all 0.3s ease;
}

/* ICON */
.settings-menu .nav-link i {
    font-size: 18px;
}

/* HOVER EFFECT */
.settings-menu .nav-link:hover {
    background: #f5f7fb;
    color: #000;
}

/* ACTIVE TAB */
.settings-menu .nav-link.active {
    background-color: #003399 !important;
    color: #fff;
}

/* ACTIVE ICON */
.settings-menu .nav-link.active i {
    color: #fff;
}

    .note-editor .dropdown-menu { z-index: 999999 !important; }
    .note-editable ul { list-style: disc !important; margin-left: 20px !important; }
    .note-editable ol { list-style: decimal !important; margin-left: 20px !important; }

    .terms-item { border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 10px; overflow: hidden; }
    .terms-header {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 15px; cursor: pointer; background: #f8f9fc; font-weight: 600;
    }
    .terms-header:hover { background: #eef1f8; }
    .terms-header i { transition: transform .3s; }
    .terms-header.open i { transform: rotate(180deg); }
    .terms-body { display: none; padding: 15px; border-top: 1px solid #e5e7eb; }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Settings</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <!-- <div class="card"> -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="row">
                        <div class="col-lg-3 col-sm-12">
                            <div class="card flex-fill mb-0 p-3">
                                <div id="sidebar-menu5" class="sidebar-menu">
                                    <div class="settings-sidebar-div">
                                        <h4 class="sidebar-title">Settings</h4>

                                        <div class="nav flex-column nav-pills settings-menu" id="myTab" role="tablist">

                                            <button class="nav-link active" id="ex-change-tab"
                                                data-bs-toggle="tab" data-bs-target="#ex-change-content" type="button">
                                                <i class="ti ti-refresh"></i>
                                                <span>Ex-Change</span>
                                            </button>

                                            <button class="nav-link" id="grn-tab"
                                                data-bs-toggle="tab" data-bs-target="#grn-content" type="button">
                                                <i class="ti ti-package"></i>
                                                <span>GRN Manage</span>
                                            </button>

                                            <button class="nav-link" id="quotation-tab"
                                                data-bs-toggle="tab" data-bs-target="#quotation-content" type="button">
                                                <i class="ti ti-file-text"></i>
                                                <span>Quotation</span>
                                            </button>
                                            <button class="nav-link" id="vehicle-images-tab"
                                                data-bs-toggle="tab" data-bs-target="#vehicle-images-content" type="button">
                                                <i class="ti ti-car"></i>
                                                <span>Vehicle Images</span>
                                            </button>
                                            <button class="nav-link" id="chassis-approval-tab"
                                                data-bs-toggle="tab" data-bs-target="#chassis-approval-content" type="button">
                                                <i class="ti ti-shield-check"></i>
                                                <span>Chassis Approval</span>
                                            </button>
                                            <button class="nav-link" id="document-info-tab"
                                                data-bs-toggle="tab" data-bs-target="#document-info-content" type="button">
                                                <i class="ti ti-id"></i>
                                                <span>Document Info</span>
                                            </button>
                                            <button class="nav-link" id="advanced-lead-tab"
                                                data-bs-toggle="tab" data-bs-target="#advanced-lead-content" type="button">
                                                <i class="ti ti-id-badge"></i>
                                                <span>Advanced Lead</span>
                                            </button>

                                            <button class="nav-link" id="sms-tab"
                                                data-bs-toggle="tab" data-bs-target="#sms-content" type="button">
                                                <i class="ti ti-message text-gray-900 fs-18"></i>
                                                <span>SMS</span>
                                            </button>

                                            <button class="nav-link" id="service-tab"
                                                data-bs-toggle="tab" data-bs-target="#service-content" type="button">
                                                <i class="ti ti-tool text-gray-900 fs-18"></i>
                                                <span>Service</span>
                                            </button>

                                            <button class="nav-link" id="terms-condition-tab"
                                                data-bs-toggle="tab" data-bs-target="#terms-condition-content" type="button">
                                                <i class="ti ti-file-text text-gray-900 fs-18"></i>
                                                <span>Terms & Condition</span>
                                            </button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9 col-sm-12">
                            <div class="card flex-fill mb-0">
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="ex-change-content" role="tabpanel"
                                        aria-labelledby="ex-change-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Ex-Change</h4>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3 border-bottom mb-3 pb-3">
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-lg border bg-light fs-24 me-2">
                                                            <i class="ti ti-currency-dollar text-gray-900 fs-18"></i>
                                                        </span>
                                                        <div>
                                                            <h5 class="fs-16 fw-medium mb-1">Market Price Add</h5>
                                                        </div>
                                                    </div>
                                                    <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                        <input type="checkbox" id="exChangeMarketPrice" class="check" {{ $usercompany->exChangeMarketPrice ? 'checked' : '' }}>
                                                        <label for="exChangeMarketPrice" class="checktoggle"> </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="grn-content" role="tabpanel"
                                        aria-labelledby="grn-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">GRN Manage</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mt-3">
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="grnStatus" value="Per Product" {{ ($usercompany->grnStatus ?? '') === 'Per Product' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Per Product</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="grnStatus" value="Per Invoice" {{ ($usercompany->grnStatus ?? '') === 'Per Invoice' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Per Invoice</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <label class="form-label">Do you want to enable GRN Approval?</label>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="grnApprovalSetting" value="Yes" {{ ($usercompany->grnApprovalSetting ?? '') === 'Yes' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Yes</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="grnApprovalSetting" value="No" {{ ($usercompany->grnApprovalSetting ?? '') === 'No' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="quotation-content" role="tabpanel"
                                        aria-labelledby="quotation-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Quotation</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mt-3">
                                                    <label class="form-label">Do you have to show accessaries in the Quotation?</label>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="quotationSetting" value="Yes" {{ ($usercompany->quotationSetting ?? '') === 'Yes' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Yes</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="quotationSetting" value="No" {{ ($usercompany->quotationSetting ?? '') === 'No' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-3">
                                                    <label class="form-label">Allow Quotation Edit After Booking?</label>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" id="quotationEditYes" name="allowQuotationEditAfterBooking" value="Yes" {{ ($usercompany->allowQuotationEditAfterBooking ?? 'No') === 'Yes' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold" for="quotationEditYes">Yes</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" id="quotationEditNo" name="allowQuotationEditAfterBooking" value="No" {{ ($usercompany->allowQuotationEditAfterBooking ?? 'No') === 'No' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold" for="quotationEditNo">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="vehicle-images-content" role="tabpanel"
                                        aria-labelledby="vehicle-images-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Vehicle Images</h4>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3 border-bottom mb-3 pb-3">
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-lg border bg-light fs-24 me-2">
                                                            <i class="ti ti-currency-dollar text-gray-900 fs-18"></i>
                                                        </span>
                                                        <div>
                                                            <h5 class="fs-16 fw-medium mb-1">Vehicle Images</h5>
                                                        </div>
                                                    </div>
                                                    <div class="status-toggle modal-status d-flex justify-content-between align-items-center ms-2">
                                                        <input type="checkbox" id="vehicleImages" class="check" {{ $usercompany->vehicleImages ? 'checked' : '' }}>
                                                        <label for="vehicleImages" class="checktoggle"> </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="chassis-approval-content" role="tabpanel"
                                        aria-labelledby="chassis-approval-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Chassis Approval</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="chassisApprovalSetting" value="Main Branch" {{ ($usercompany->chassisApprovalSetting ?? '') === 'Main Branch' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">{{ $usercompany->companyName }}</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="chassisApprovalSetting" value="Per Branch" {{ ($usercompany->chassisApprovalSetting ?? '') === 'Per Branch' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Per Branch</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="document-info-content" role="tabpanel"
                                        aria-labelledby="document-info-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Document Info</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="documentInfoSetting" value="Head Office" {{ ($usercompany->documentInfoSetting ?? '') === 'Head Office' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Head Office</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="documentInfoSetting" value="Branch" {{ ($usercompany->documentInfoSetting ?? '') === 'Branch' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Branch</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="advanced-lead-content" role="tabpanel"
                                        aria-labelledby="advanced-lead-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Advanced Lead</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mt-3">
                                                    <label class="form-label">Do you have to show Advanced Lead fields while creating Lead?</label>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="advancedLeadSetting" value="Yes" {{ ($usercompany->advancedLeadSetting ?? '') === 'Yes' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Yes</label>
                                                        </div>
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="advancedLeadSetting" value="No" {{ ($usercompany->advancedLeadSetting ?? '') === 'No' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="sms-content" role="tabpanel"
                                        aria-labelledby="sms-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">SMS Setting</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12 mt-3">
                                                    <label class="form-label">Email Messaging?</label>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="emailMessageSetting" value="Yes"
                                                                {{ ($usercompany->emailMessageSetting ?? '') === 'Yes' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">Yes</label>
                                                        </div>

                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="emailMessageSetting" value="No"
                                                                {{ ($usercompany->emailMessageSetting ?? '') === 'No' ? 'checked' : '' }}>
                                                            <label class="form-check-label fw-semibold">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="service-content" role="tabpanel"
                                        aria-labelledby="service-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Service Setting</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mt-3">
                                                    <label class="form-label" for="serviceReminderDays">
                                                        How many days before the service date should the email reminder be sent?
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number" id="serviceReminderDays" class="form-control"
                                                            min="1" max="365" placeholder="e.g. 3"
                                                            value="{{ $usercompany->serviceReminderDays ?? '' }}">
                                                        <span class="input-group-text">Days</span>
                                                        <button type="button" id="saveServiceReminderDays" class="btn btn-primary">Save</button>
                                                    </div>
                                                    <small class="text-muted">Example: Entering 3 will send the email 3 days before the service date.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="terms-condition-content" role="tabpanel"
                                        aria-labelledby="terms-condition-tab">
                                        <div class="card-header">
                                            <h4 class="fs-18 fw-bold card-title">Terms & Condition Setting</h4>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $termsList = [
                                                    'quotationTerms'       => 'Quotation',
                                                    'deliveryChallanTerms' => 'Delivery Challan',
                                                    'directSalesTerms'     => 'Direct Sales',
                                                    'salesTerms'           => 'Sales',
                                                    'stockTransferTerms'   => 'Stock Transfer',
                                                ];
                                            @endphp

                                            @foreach($termsList as $field => $label)
                                                <div class="terms-item">
                                                    <div class="terms-header" data-target="#box-{{ $field }}">
                                                        <span>{{ $label }}</span>
                                                        <i class="ti ti-chevron-down"></i>
                                                    </div>
                                                    <div class="terms-body" id="box-{{ $field }}">
                                                        <textarea class="form-control summernote-terms" id="{{ $field }}">{{ $usercompany->$field }}</textarea>
                                                        <div class="text-end mt-3">
                                                            <button type="button" class="btn btn-primary save-terms"
                                                                    data-type="{{ $field }}" data-label="{{ $label }}">
                                                                Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- </div> -->
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
<script>
$(document).ready(function () {

    $('#exChangeMarketPrice').on('change', function () {

        let status = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('settings-exchange-market-price') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                status: status
            },
            success: function (res) {
                toastr.success(
                    status ? 'Market price enabled successfully' : 'Market price disabled successfully'
                );
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="grnStatus"]', function () {

        let grnStatus = $(this).val();

        $.ajax({
            url: "{{ route('settings-grn-manage') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                grnStatus: grnStatus
            },
            success: function (res) {
                toastr.success('GRN setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="quotationSetting"]', function () {

        let quotationSetting = $(this).val();

        $.ajax({
            url: "{{ route('settings-quotation') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                quotationSetting: quotationSetting
            },
            success: function (res) {
                toastr.success('Quotation setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="allowQuotationEditAfterBooking"]', function () {

        $.ajax({
            url: "{{ route('settings-quotation-edit-after-booking') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                allowQuotationEditAfterBooking: $(this).val()
            },
            success: function () {
                toastr.success('Quotation edit setting changed successfully');
            },
            error: function () {
                toastr.error('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="chassisApprovalSetting"]', function () {

        let chassisApprovalSetting = $(this).val();

        $.ajax({
            url: "{{ route('settings-chassis-approval') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                chassisApprovalSetting: chassisApprovalSetting
            },
            success: function (res) {
                toastr.success('chassis approval setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="documentInfoSetting"]', function () {

        let documentInfoSetting = $(this).val();

        $.ajax({
            url: "{{ route('settings-document-info') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                documentInfoSetting: documentInfoSetting
            },
            success: function (res) {
                toastr.success('Document info setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="grnApprovalSetting"]', function () {

        let grnApprovalSetting = $(this).val();

        $.ajax({
            url: "{{ route('settings-grn-approval') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                grnApprovalSetting: grnApprovalSetting
            },
            success: function (res) {
                toastr.success('GRN approval setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="advancedLeadSetting"]', function () {

        let advancedLeadSetting = $(this).val();

        $.ajax({
            url: "{{ route('settings-advanced-lead') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                advancedLeadSetting: advancedLeadSetting
            },
            success: function (res) {
                toastr.success('Advanced Lead setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $('#vehicleImages').on('change', function () {

        let status = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('settings-vehicle-images') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                status: status
            },
            success: function (res) {
                toastr.success(
                    status ? 'Vehicle Images enabled successfully' : 'Vehicle Images disabled successfully'
                );
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('change', 'input[name="emailMessageSetting"]', function () {

        let emailMessageSetting = $(this).val();

        $.ajax({
            url: "{{ route('settings-email-message') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                emailMessageSetting: emailMessageSetting
            },
            success: function (res) {
                toastr.success('Email message setting change successfully');
            },
            error: function () {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('click', '#saveServiceReminderDays', function () {

        let days = parseInt($('#serviceReminderDays').val());

        if (isNaN(days) || days < 1 || days > 365) {
            toastr.error('Please enter days between 1 and 365');
            return;
        }

        $.ajax({
            url: "{{ route('settings-service-reminder-days') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                serviceReminderDays: days
            },
            success: function (res) {
                toastr.success('Service reminder days saved successfully');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    toastr.error('Invalid value. Enter days between 1 and 365');
                } else {
                    alert('Something went wrong!');
                }
            }
        });
    });

    // ---------- TERMS & CONDITION ----------
    $('.summernote-terms').summernote({
        height: 200,
        placeholder: "Enter Terms & Condition…",
        dialogsInBody: true,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['fontsize', 'color']],
            ['para', ['ul', 'ol', 'paragraph']],
        ]
    });

    // Click par open/close (accordion: ek open to baaki band)
    $(document).on('click', '.terms-header', function () {
        const target = $($(this).data('target'));
        const isOpen = target.is(':visible');

        // sab band karo
        $('.terms-body').slideUp(200);
        $('.terms-header').removeClass('open');

        // agar band tha to open karo
        if (!isOpen) {
            target.slideDown(200);
            $(this).addClass('open');
        }
    });

    // Save
    $(document).on('click', '.save-terms', function () {
        const btn   = $(this);
        const type  = btn.data('type');
        const label = btn.data('label');
        const terms = $('#' + type).summernote('code');

        btn.prop('disabled', true);

        $.ajax({
            url: "{{ route('settings-terms-condition') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                type: type,
                terms: terms
            },
            success: function () {
                toastr.success(label + ' Terms & Condition saved successfully');
            },
            error: function () {
                toastr.error('Something went wrong!');
            },
            complete: function () {
                btn.prop('disabled', false);
            }
        });
    });

});
</script>
@endpush