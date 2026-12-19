@extends('mainbranch.layouts.app')
@section('title', 'Create Quotation')

@php
    $encryptedGroupId = Crypt::encryptString(34);
@endphp
@section('content')
<style>
    .hidden { display: none !important; }

    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223,220,214,.6);
        transition: all .2s ease;
    }
    .highlight-edit-row td { background-color: inherit !important; }

    /* Quotation breakdown table tweaks */
    #quotationBreakdownBody td { vertical-align: middle; }
    .scheme-select-cell { min-width: 180px; }
    .discount-cell      { min-width: 120px; }
    .amount-cell        { min-width: 110px; white-space: nowrap; }

    input[readonly].form-control { background-color: #f8f9fa; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Create Quotation</div>
            <a href="{{ route('main-branch.quotation') }}" class="btn btn-primary px-4">
                <i class="ti ti-arrow-left"></i> Back
            </a>
        </div>

        <form id="quotationForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <input type="hidden" name="rowData" id="rowData" value="">
            {{-- ── TOP FIELDS ─────────────────────────────── --}}
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Select Lead</label>
                    <select class="form-select select2" id="leadId" name="leadId">
                        <option value="">Select Lead No</option>
                        @foreach($leadList as $lead)
                            <option value="{{ $lead->id }}">
                                {{ $lead->leadNo }} ({{ $lead->customerName }} - {{ $lead->mobileNo }})
                            </option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Model</label>
                    <input type="text" class="form-control" name="modelName" id="modelName" placeholder="Model" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Variant</label>
                    <input type="text" class="form-control" name="variantName" id="variantName" placeholder="Variant" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Colour</label>
                    <input type="text" class="form-control" name="colourName" id="colourName" placeholder="Colour" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Customer Name</label>
                    <input type="text" class="form-control" name="customerName" id="customerName" placeholder="Customer Name" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Mobile No</label>
                    <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Mobile No" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">City</label>
                    <input type="text" class="form-control" name="cityName" id="cityName" placeholder="City" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Quotation Amount</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="quotationAmount" id="quotationAmount"
                               placeholder="Quotation Amount" readonly>
                        <span class="input-group-text calendar-icon" id="viewQuotationDetails" style="cursor:pointer;">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
                </div>

            </div>

            <div class="mb-3" style="border:1px dashed #003399"></div>

            {{-- ── SECOND ROW FIELDS ───────────────────────── --}}
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4 entry-part d-none">

                <div class="col-lg-2">
                    <label class="form-label">Sales Executive</label>
                    <select class="form-select select2" id="salesexecutiveId" name="salesexecutiveId">
                        <option value="">Select Sales Executive</option>
                        @foreach($employeeList as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->roleName }})</option>
                        @endforeach
                    </select>
                    <div id="add-salesexecutiveId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Expected Purchase Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="expectedPurchaseDate" id="expectedPurchaseDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-expectedPurchaseDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Expected Delivery Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="expectedDeliveryDate" id="expectedDeliveryDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-expectedDeliveryDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 advancedLeadSetting">
                    <label class="form-label">Expected Delivery Time</label>
                    <div class="input-group">
                        <input type="text" class="form-control flatpickr-time" name="expectedDeliveryTime" id="expectedDeliveryTime" placeholder="Select Time">
                        <span class="input-group-text time-icon"><i class="fa-solid fa-clock"></i></span>
                    </div>
                    <div id="add-expectedDeliveryTime-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Profession</label>
                    <select class="form-select select2" name="professionId" id="professionId">
                        <option value="">Select Profession</option>
                        @foreach($professionList as $profession)
                            <option value="{{ $profession->id }}">{{ $profession->professionName }}</option>
                        @endforeach
                    </select>
                    <div id="add-professionId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 advancedLeadSetting">
                    <label class="form-label">Enquiry Type</label>
                    <select class="form-select select2" name="enquirytypeId" id="enquirytypeId">
                        <option value="">Select Enquiry Type</option>
                        @foreach($enquirytypeList as $enquirytype)
                            <option value="{{ $enquirytype->id }}">{{ $enquirytype->type }}</option>
                        @endforeach
                    </select>
                    <div id="add-enquirytypeId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Enquiry Source</label>
                    <select class="form-select select2" name="enquirysourceId" id="enquirysourceId">
                        <option value="">Select Enquiry Source</option>
                        @foreach($enquirysourceList as $enquirysource)
                            <option value="{{ $enquirysource->id }}">{{ $enquirysource->source }}</option>
                        @endforeach
                    </select>
                    <div id="add-enquirysourceId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 advancedLeadSetting">
                    <label class="form-label">Booking Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="bookingDate" id="bookingDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-bookingDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 advancedLeadSetting">
                    <label class="form-label">Customer Rating</label>
                    <input type="text" class="form-control" name="customerRating" id="customerRating" placeholder="Rate out of 10">
                    <div id="add-customerRating-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Follow-up Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="followUpDate" id="followUpDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-followUpDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 advancedLeadSetting">
                    <label class="form-label">Enquiry Status</label>
                    <select class="form-select select2" name="enquiryStatus" id="enquiryStatus">
                        <option value="">Select Enquiry Status</option>
                        <option>Exchange in Lineup</option>
                        <option>Banking Loan Process</option>
                        <option>Banking Loan Process Approved</option>
                        <option>Finance Process Approved</option>
                        <option>Finance Loan Process</option>
                        <option disabled>Invoice</option>
                        <option>On Time Cash and Purchase</option>
                        <option>Advance Payment</option>
                    </select>
                    <div id="add-enquiryStatus-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Lead Priority</label>
                    <select class="form-select select2" name="leadPriority" id="leadPriority">
                        <option value="">Select Lead Priority</option>
                        <option>Hot</option>
                        <option>Warm</option>
                        <option>Cold</option>
                    </select>
                    <div id="add-leadPriority-error" class="invalid-feedback d-none"></div>
                </div>

                {{-- Hidden fields to carry totals for form submit --}}
                <input type="hidden" name="totalDiscount"     id="totalDiscountHidden"     value="0">
                <input type="hidden" name="totalSchemeDiscount" id="totalSchemeDiscountHidden" value="0">
                <input type="hidden" name="schemeId"          id="schemeId"                value="">

                {{-- Ex-Warranty ab modal ke Active column me control hoti hai --}}
                <input type="hidden" name="exWarranty3_2_checkBox" id="exWarranty3_2_checkBox_hidden" value="1">

                <div class="col-lg-2">
                    <label class="form-label" for="changeVehicle">Change Current Vehicle?</label>
                    <div>
                        <input class="form-check-input" type="checkbox" id="changeVehicle" name="changeVehicle" value="1">
                    </div>
                </div>

                <div class="col-lg-3 mb-3 exchangeDiv d-none">
                    <label class="form-label">Existing Customer Model</label>
                    <input class="form-control" name="existingCustomerModel" id="existingCustomerModel" placeholder="Enter Customer Model">
                    <div id="add-existingCustomerModel-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 mb-3 exchangeDiv d-none">
                    <label class="form-label">Existing Customer Variant</label>
                    <input class="form-control" name="existingCustomerVariant" id="existingCustomerVariant" placeholder="Enter Customer Variant">
                    <div id="add-existingCustomerVariant-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 mb-3 exchangeDiv d-none">
                    <label class="form-label">Existing Vehicle Year</label>
                    <input class="form-control" name="existingVehicleYear" id="existingVehicleYear" placeholder="Enter Existing Vehicle Year">
                    <div id="add-existingVehicleYear-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 mb-3 exchangeDiv d-none">
                    <label class="form-label">Customer Expected Price for Existing Vehicle</label>
                    <input class="form-control" name="customerExpectedPrice" id="customerExpectedPrice" placeholder="Enter Expected Price">
                    <div id="add-customerExpectedPrice-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Payment Type</label>
                    <select class="form-select" name="paymentType" id="paymentType">
                        <option value="" selected>Select Payment Type</option>
                        <option>CASH</option>
                        <option>BANK</option>
                        <option>FINANCE</option>
                    </select>
                    <div id="add-paymentType-error" class="invalid-feedback d-none"></div>
                </div>

            </div>

            {{-- ── FINANCE SECTION ─────────────────────────── --}}
            <div class="row mt-3 d-none" id="financeDiv">
                <div class="col-lg-3 mb-3">
                    <label class="form-label">Finance Done By</label>
                    <select class="form-select select2" name="financeLedgerId" id="financeLedgerId">
                        <option value="">Open this select menu</option>
                        @foreach($financeList as $finance)
                            <option value="{{ $finance->id }}">{{ $finance->accountName }}</option>
                        @endforeach
                    </select>
                    <div id="add-financeLedgerId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            {{-- ── REMARKS ─────────────────────────────────── --}}
            <div class="row entry-part d-none">
                <div class="col-md-6 advancedLeadSetting">
                    <label class="form-label">Other Model In consideration</label>
                    <input type="text" class="form-control" name="otherModelInConsideration" id="otherModelInConsideration" placeholder="Enter Other Model In consideration">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Any Competitor model test ride taken</label>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select select2" name="competitormodelId" id="competitormodelId">
                                <option value="">Select Any Competitor model test ride taken</option>
                            </select>
                        </div>

                        <div class="col-2 d-flex">
                            <a class="btn btn-outline-secondary" id="add-competitor-model-btn" data-bs-toggle="modal" data-bs-target="#create-competitor-model">+</a>
                        </div>
                    </div>
                    <div id="add-competitormodelId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sales Manager Remarks</label>
                    <textarea class="form-control" rows="2" name="salesManagerRemarks" id="salesManagerRemarks" placeholder="Enter Sales Manager Remarks"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Dealer Remarks</label>
                    <textarea class="form-control" rows="2" name="dealerRemarks" id="dealerRemarks" placeholder="Enter Dealer Remarks"></textarea>
                </div>
            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Save</button>
                </div>
            </div>

        </form>
    </div>

    {{-- ===================== QUOTATION DETAIL MODAL ===================== --}}
    <div class="modal fade" id="quotationDetailModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Quotation Details</h5>
                    <button type="button" class="close bg-danger text-white fs-16"
                            data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-0">

                    {{-- Customer Details --}}
                    <div class="table-responsive px-3 pt-3">
                        <table class="table table-bordered table-sm mb-3">
                            <thead class="table-primary">
                                <tr><th colspan="4">CUSTOMER DETAILS</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>Customer Name</b></td><td id="modalCustomerName"></td>
                                    <td><b>Mobile No</b></td>   <td id="modalMobileNo"></td>
                                </tr>
                                <tr>
                                    <td><b>City</b></td>  <td id="modalCity"></td>
                                    <td><b>Model</b></td> <td id="modalModel"></td>
                                </tr>
                                <tr>
                                    <td><b>Variant</b></td><td id="modalVariant"></td>
                                    <td><b>Colour</b></td> <td id="modalColour"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Breakdown Table --}}
                    <div class="table-responsive px-3">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th style="min-width:160px;">Description</th>
                                    <th style="min-width:100px;">HSN Code</th>
                                    <th style="min-width:110px;" class="text-end">Basic Price</th>
                                    <th style="min-width:80px;"  class="text-center">Tax Slab (%)</th>
                                    <th style="min-width:180px;" class="text-center">Select Scheme</th>
                                    <th style="min-width:120px;" class="text-end">Discount</th>
                                    <th style="min-width:120px;" class="text-end">Amount</th>
                                    <th style="min-width:80px;"  class="text-center">Active</th>
                                </tr>
                            </thead>
                            <tbody id="quotationBreakdownBody"></tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="2" class="text-end">TOTAL</td>
                                    <td class="text-end" id="modalTotalBasic">0.00</td>
                                    <td colspan="2"></td>
                                    <td class="text-end" id="modalTotalDiscount">0.00</td>
                                    <td class="text-end" id="modalTotalAmount">0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- GST Summary --}}
                    <div class="row px-3 pb-3 mt-2 justify-content-end">
                        <div class="col-lg-4">
                            <div class="card border-dark shadow-sm p-3 d-none" id="subsidyBlock">
                                {{-- Subsidy block, only shown when subsidy > 0 --}}
                                <div class="d-flex justify-content-between border-bottom py-1">
                                    <span class="fw-bold">Ex-Showroom Price</span>
                                    <span id="modalExShowroomOriginal" class="fw-bold">₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-1 text-danger">
                                    <span class="fw-bold">Subsidy</span>
                                    <span id="modalSubsidyAmount" class="fw-bold">- ₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-1">
                                    <span class="fw-bold">Ex-Showroom Price (After Subsidy)</span>
                                    <span id="modalExShowroomAfterSubsidy" class="fw-bold">₹ 0.00</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                        </div>
                        <div class="col-lg-4">
                            <div class="card border-dark shadow-sm p-3">
                                <div class="d-flex justify-content-between border-bottom py-1">
                                    <span class="fw-bold">Total Value</span>
                                    <span id="modalTotalValue" class="fw-bold">₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-1">
                                    <span class="fw-bold">New Taxable Value</span>
                                    <span id="modalTaxableValue" class="fw-bold">₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-1">
                                    <span class="fw-bold">GST Amount</span>
                                    <span id="modalGstAmount" class="fw-bold">₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-1">
                                    <span class="fw-bold">CGST Amount</span>
                                    <span id="modalCgstAmount" class="fw-bold">₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="fw-bold">SGST Amount</span>
                                    <span id="modalSgstAmount" class="fw-bold">₹ 0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>{{-- /modal-body --}}
            </div>
        </div>
    </div>

    <!-- create competitor model -->
    <div class="modal fade" id="create-competitor-model">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Create Any Competitor model test ride taken</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addCreateCompetitorModelForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="createdType" value="Main Branch">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12 col-sm-12 mb-3">
                                <label class="form-label fw-bold">Any Competitor model test ride taken</label>
                                <input type="text" class="form-control dark-border require-feild"
                                    placeholder="Any Competitor model test ride taken" name="competitorModelName" id="competitorModelName">
                                <div id="add-competitorModelName-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addCreateCompetitorModelSubmitBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(function () {

    // =========================================================
    //  STATE
    // =========================================================
    let originalQuotationAmount = 0;   // raw total from server (no discounts)
    let quotationBreakdown      = [];  // array of row objects from server
    let availableSchemes        = [];  // schemes for current model/variant/colour
    let exWarrantyChecked       = true;

    let advancedLeadSetting = '{{ $usercompany->advancedLeadSetting }}';

    if(advancedLeadSetting == 'Yes'){
        $('.advancedLeadSetting').removeClass('d-none');
    }else{
        $('.advancedLeadSetting').addClass('d-none');
    }

    // Per-row state stored in JS (indexed by row index)
    // rowState[idx] = { discount: 0, schemeId: null }
    const rowState = {};
    const TOGGLE_KEYS = ['insurance','roadSideAssistance','RTORegistrationCharge','hypothecationCharge','pdi','hsrpCharge']; // NEW

    function isToggleableRow(row) { // NEW
        return row.type === 'accessory' || TOGGLE_KEYS.includes(row.key);
    }

    // =========================================================
    //  SUBSIDY HELPERS
    // =========================================================

    // Effective basic = basic
    // Jab 'No' ho, to basic full hi rahega — subsidy GST ke baad row-total se minus hogi
    function getEffectiveBasic(row) {
        const basic = parseFloat(row.basic || row.amount || 0);
        if (row.key === 'exShowroomPrice') {
            return basic;
        }
        return basic;
    }

    // NEW helper: subsidy jo GST ke baad row-total se minus honi hai (sirf 'No' case me)
    function getPostGstSubsidy(row) {
        if (row.key === 'exShowroomPrice') {
            return parseFloat(row.subsidy || 0);
        }
        return 0;
    }

    // Naya flow: GST (full basic par) → discount minus → subsidy minus
    function calcRowAmounts(row, discount) {
        const basic       = getEffectiveBasic(row);
        const tax         = parseFloat(row.tax || 0);
        const gst         = basic * tax / 100;
        const gross       = basic + gst;
        const postSubsidy = getPostGstSubsidy(row);
        const maxDisc     = Math.max(gross - postSubsidy, 0);
        const disc        = Math.min(Math.max(parseFloat(discount) || 0, 0), maxDisc);
        const total       = Math.max(gross - disc - postSubsidy, 0);

        // ── Sirf display ke liye (PDF jaisa) ──
        let dispGst, dispBasic;
        if (row.key === 'exShowroomPrice') {
            // PDF jaisa: Basic = Net Amount ÷ (1 + tax/100), GST = Net - Basic
            dispBasic = Math.round((total / (1 + tax / 100)) * 100) / 100;
            dispGst   = Math.round((total - dispBasic) * 100) / 100;
        } else {
            dispGst   = (basic - disc) * tax / 100;
            dispBasic = basic;
        }

        return { basic, tax, gst, gross, maxDisc, discount: disc, total, dispBasic, dispGst };
    }

    // Show/hide + fill the "Ex-Showroom Price / Subsidy / After Subsidy" block
    function updateSubsidyBlock() {
        const exRow = quotationBreakdown.find(r => r.key === 'exShowroomPrice');
        if (!exRow) { $('#subsidyBlock').addClass('d-none'); return; }

        const subsidy = parseFloat(exRow.subsidy || 0);
        if (subsidy <= 0) {
            $('#subsidyBlock').addClass('d-none');
            return;
        }

        const original = parseFloat(exRow.basic || 0);
        const taxSlab  = parseFloat(exRow.tax || 0);

        // Pehle GST (full basic par), fir us total me se subsidy minus
        const gstAmt = original * taxSlab / 100;
        const totalBeforeSubsidy = original + gstAmt;
        const after = Math.max(totalBeforeSubsidy - subsidy, 0);
        $('#modalExShowroomOriginal').text('₹ ' + totalBeforeSubsidy.toFixed(2));
        $('#modalSubsidyAmount').text('- ₹ ' + subsidy.toFixed(2));
        $('#modalExShowroomAfterSubsidy').text('₹ ' + after.toFixed(2));

        $('#subsidyBlock').removeClass('d-none');
    }

    // =========================================================
    //  LEAD CHANGE → load data + schemes
    // =========================================================
    $('#leadId').on('change', function () {
        const leadId = $(this).val();
        if (!leadId) return;

        $('.entry-part').removeClass('d-none');

        $.ajax({
            url : '/main-branch/get-lead-data/' + leadId,
            type: 'GET',
            success: function (res) {

                quotationBreakdown = res.breakdown || [];
                exWarrantyChecked = true;   // ⭐ NEW — naye lead ke saath default checked
                $('#exWarranty3_2_checkBox_hidden').val(1);

                // Store ex-warranty amount on checkbox
                $('#exWarranty3_2_checkBox').data('amount', res.exWarranty3_2Amount);

                // Fill readonly fields
                $('#modelName').val(res.data.modelName);
                $('#variantName').val(res.data.variantName);
                $('#colourName').val(res.data.colourName);
                $('#customerName').val(res.data.customerName);
                $('#mobileNo').val(res.data.mobileNo);
                $('#cityName').val(res.data.cityName);
                $('#enquirysourceId').val(res.data.enquirysourceId || '').trigger('change');

                originalQuotationAmount = parseFloat(res.quotationAmount) || 0;

                // Reset row state
                Object.keys(rowState).forEach(k => delete rowState[k]);
                quotationBreakdown.forEach((row, idx) => {
                    rowState[idx] = {
                        discount: 0,
                        schemeId: null,
                        activestatus: (row.activestatus !== undefined ? row.activestatus : 1) // default checked
                    };
                });

                // Recalc main quotation amount field
                recalcQuotationAmount();
                updateSubsidyBlock();
                calculateFinanceInvoiceAmount();

                // Load schemes for this vehicle
                if (res.data.modelsId && res.data.variantId && res.data.colourId) {
                    loadSchemes(res.data.modelsId, res.data.variantId, res.data.colourId);
                }
            }
        });
    });

    // =========================================================
    //  LOAD SCHEMES
    // =========================================================
    function loadSchemes(modelsId, variantId, colourId) {
        availableSchemes = [];
        $.ajax({
            url : "{{ route('main-branch.scheme.list') }}",
            type: 'GET',
            data: { modelsId, variantId, colourId },
            success: function (res) {
                availableSchemes = res.data || [];
            }
        });
    }

    // =========================================================
    //  RECALC MAIN QUOTATION AMOUNT  (shown in top field)
    //  Formula: sum of all row amounts (effectiveBasic - discount + gst)
    //  minus ex-warranty if unchecked
    //  (effectiveBasic = basic - subsidy for exShowroomPrice row)
    // =========================================================
    function recalcQuotationAmount() {
        let total = 0, totalDiscount = 0, totalSchemeDiscount = 0;

        quotationBreakdown.forEach(function (row, idx) {
            const state  = rowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };

            const isExWar       = isExWarrantyRow(row);
            const isToggleable  = isToggleableRow(row);
            const isActive      = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true);

            if (!isActive) return;

            const c = calcRowAmounts(row, state.discount);
            if (c.basic === 0) return;

            total += c.total;
            state.schemeId ? (totalSchemeDiscount += c.discount) : (totalDiscount += c.discount);
        });

        $('#quotationAmount').val(total.toFixed(2));
        $('#totalAmountFinance').val(total.toFixed(2));
        $('#totalDiscountHidden').val(totalDiscount.toFixed(2));
        $('#totalSchemeDiscountHidden').val(totalSchemeDiscount.toFixed(2));

        const schemeIds = [];
        quotationBreakdown.forEach((row, idx) => { const sid = (rowState[idx] || {}).schemeId; if (sid) schemeIds.push(sid); });
        $('#schemeId').val(schemeIds.join(','));

    }

    function isExWarrantyRow(row) {
        const n = (row.name || '').toLowerCase().replace(/[-\s]+/g, ' ').trim();
        return n.includes('ex warranty') || n.includes('exwarranty');
    }

    // =========================================================
    //  OPEN QUOTATION DETAIL MODAL
    // =========================================================
    $('#viewQuotationDetails').on('click', function () {
        if (!originalQuotationAmount && quotationBreakdown.length === 0) return;

        // Fill customer details
        $('#modalCustomerName').text($('#customerName').val());
        $('#modalMobileNo').text($('#mobileNo').val());
        $('#modalCity').text($('#cityName').val());
        $('#modalModel').text($('#modelName').val());
        $('#modalVariant').text($('#variantName').val());
        $('#modalColour').text($('#colourName').val());

        renderModalTable();
        $('#quotationDetailModal').modal('show');
    });

    // =========================================================
    //  RENDER MODAL TABLE  (called on open + on every change)
    // =========================================================
    function renderModalTable() {
        let html = '', grandTotal = 0, sumTaxable = 0, sumGst = 0, sumBasic = 0, sumDiscount = 0;

        quotationBreakdown.forEach(function (row, idx) {
            const state        = rowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const basic        = getEffectiveBasic(row);
            const taxSlab       = parseFloat(row.tax || 0);
            const hsnCode        = row.hsnCode || '';
            const isExWar        = isExWarrantyRow(row);
            const isAccessory    = (row.type === 'accessory');
            const isToggleable   = isToggleableRow(row);
            const isActive        = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true); // CHANGED
            const rowInactive     = !isActive;

            const c = calcRowAmounts(row, rowInactive ? 0 : state.discount);
            const discount   = rowInactive ? 0 : c.discount;
            const gstAmount  = rowInactive ? 0 : c.gst;
            const rowTotal   = rowInactive ? 0 : c.total;

            grandTotal += rowTotal;
            if (!rowInactive) { sumTaxable += c.dispBasic; sumGst += c.dispGst; }
            sumBasic += c.dispBasic;
            sumDiscount += discount;

            let schemeCell = '<span class="text-muted small">-</span>';
            const matched = availableSchemes.filter(function (s) {
                const sd = (s.descriptionScheme || '').toLowerCase().trim();
                const rn = (row.name || '').toLowerCase().trim();
                return sd === rn || rn.includes(sd) || sd.includes(rn);
            });

            if (!isAccessory && !rowInactive && matched.length > 0) {
                let opts = '<option value="">-- No Scheme --</option>';
                matched.forEach(function (s) {
                    const sel = (state.schemeId == s.id) ? 'selected' : '';
                    opts += '<option value="' + s.id + '" data-amount="' + parseFloat(s.schemeAmount || 0).toFixed(2) + '" ' + sel + '>'
                        + escHtml(s.schemeTypeName || s.descriptionScheme) + ' (₹ ' + parseFloat(s.schemeAmount || 0).toLocaleString('en-IN') + ')</option>';
                });
                schemeCell = '<select class="form-select form-select-sm row-scheme-select" data-row="' + idx + '">' + opts + '</select>';
            }

            const hasScheme    = (!isAccessory && matched.length > 0 && state.schemeId);
            const isZeroBasic  = (basic === 0);
            const discReadonly = (hasScheme || isZeroBasic || rowInactive) ? 'readonly' : '';
            const discDisabled = (isZeroBasic || rowInactive) ? 'style="background:#f8f9fa;cursor:not-allowed;"' : '';
            const discClass    = isAccessory ? 'acc-discount-input' : 'row-discount-input';
            const discVal      = (isZeroBasic || rowInactive) ? '0' : (discount > 0 ? discount : '');

            const discountCell = '<input type="number" min="0" max="' + c.maxDisc.toFixed(2) + '" class="form-control form-control-sm text-end ' + discClass + '" '
                + 'data-row="' + idx + '" data-basic="' + basic + '" data-tax="' + taxSlab + '" '
                + 'value="' + discVal + '" placeholder="0" ' + discReadonly + ' ' + discDisabled + '>';

            // ⭐ Active column — Ex-Warranty ke liye alag class, baaki toggleable ke liye pehle jaisa
            let activeCell = '<td></td>';
            if (isExWar) {
                const chk = isActive ? 'checked' : '';
                activeCell = '<td class="text-center"><input type="checkbox" class="form-check-input row-exwarranty-toggle" '
                        + 'data-row="' + idx + '" ' + chk + ' title="Include Ex-Warranty in total"></td>';
            } else if (isToggleable) {
                const chk = isActive ? 'checked' : '';
                const cls = isAccessory ? 'acc-active-toggle' : 'row-active-toggle';
                activeCell = '<td class="text-center"><input type="checkbox" class="form-check-input ' + cls + '" data-row="' + idx + '" ' + chk + '></td>';
            }

            const rowClass = rowInactive ? 'class="text-muted"' : '';

            html += '<tr ' + rowClass + ' data-row="' + idx + '">'
                + '<td class="fw-bold">' + escHtml(row.name) + '</td>'
                + '<td>' + escHtml(hsnCode) + '</td>'
                + '<td class="text-end row-basic-cell">' + c.dispBasic.toFixed(2) + '</td>'
                + '<td class="text-center">' + (taxSlab > 0 ? taxSlab + '%' : '-') + '</td>'
                + '<td class="scheme-select-cell">' + schemeCell + '</td>'
                + '<td class="discount-cell">' + discountCell + '</td>'
                + '<td class="text-end amount-cell row-amount-cell">' + rowTotal.toFixed(2) + '</td>'
                + activeCell
                + '</tr>';
        });

        $('#quotationBreakdownBody').html(html);
        $('#modalTotalAmount').text(grandTotal.toFixed(2));
        $('#modalTotalBasic').text(sumBasic.toFixed(2));
        $('#modalTotalDiscount').text(sumDiscount.toFixed(2));
        $('#modalTotalValue').text('₹ ' + grandTotal.toFixed(2));
        $('#modalTaxableValue').text('₹ ' + sumTaxable.toFixed(2));
        $('#modalGstAmount').text('₹ ' + sumGst.toFixed(2));
        $('#modalCgstAmount').text('₹ ' + (sumGst / 2).toFixed(2));
        $('#modalSgstAmount').text('₹ ' + (sumGst / 2).toFixed(2));
        updateSubsidyBlock();
    }

    // Row shown as zero/strikethrough when ex-warranty unchecked
    function buildSkippedRow(row, idx, hsnCode, basic, taxSlab) {
        return '<tr data-row="' + idx + '" class="text-muted">'
             + '<td><s>' + escHtml(row.name) + '</s></td>'
             + '<td>' + escHtml(hsnCode) + '</td>'
             + '<td class="text-end"><s>' + basic.toFixed(2) + '</s></td>'
             + '<td class="text-center">' + (taxSlab > 0 ? taxSlab + '%' : '-') + '</td>'
             + '<td>-</td>'
             + '<td>-</td>'
             + '<td class="text-end">0.00</td>'
             + '<td>-</td>'
             + '</tr>';
    }

    // =========================================================
    //  SCHEME SELECT CHANGE inside modal
    // =========================================================
    $(document).on('change', '.row-scheme-select', function () {
        const idx      = parseInt($(this).data('row'));
        const selected = $(this).find(':selected');
        const schemeId = $(this).val();
        const amount   = parseFloat(selected.data('amount') || 0);

        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null };

        if (schemeId) {
            // Get effective basic price for this row (subsidy applied for exShowroomPrice)
            const rowData = quotationBreakdown[idx];
            const basic   = rowData ? getEffectiveBasic(rowData) : 0;

            // Basic Price = 0 → scheme apply nahi hogi, reset to No Scheme
            if (basic === 0) {
                $(this).val('');  // reset dropdown
                rowState[idx].discount = 0;
                rowState[idx].schemeId = null;
                // Show small alert
                toastr.warning('Scheme cannot be applied when Basic Price is 0.');
                recalcQuotationAmount();
                renderModalTable();
                return;
            }

            // Normal case: apply scheme amount as discount, cap at (basic + GST - subsidy)
            const cappedAmount      = Math.min(amount, calcRowAmounts(rowData, 0).maxDisc);
            rowState[idx].discount  = cappedAmount;
            rowState[idx].schemeId  = schemeId;
        } else {
            // No Scheme selected → clear discount
            rowState[idx].discount = 0;
            rowState[idx].schemeId = null;
        }

        recalcQuotationAmount();
        renderModalTable();
    });

    $(document).on('change', '.row-exwarranty-toggle', function () {
        exWarrantyChecked = $(this).is(':checked');
        $('#exWarranty3_2_checkBox_hidden').val(exWarrantyChecked ? 1 : 0);

        const idx = parseInt($(this).data('row'));
        if (!exWarrantyChecked && rowState[idx]) {
            rowState[idx].discount = 0;
            rowState[idx].schemeId = null;
        }

        recalcQuotationAmount();
        renderModalTable();
    });

    $(document).on('change', '.row-active-toggle, .acc-active-toggle', function () {
        const idx = parseInt($(this).data('row'));
        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };

        rowState[idx].activestatus = $(this).is(':checked') ? 1 : 0;
        if (!$(this).is(':checked')) {
            rowState[idx].discount = 0;
            rowState[idx].schemeId = null;
        }

        recalcQuotationAmount();
        renderModalTable();
    });

    // =========================================================
    //  DISCOUNT INPUT CHANGE inside modal
    // =========================================================
    $(document).on('input', '.row-discount-input, .acc-discount-input', function () {
        const idx = parseInt($(this).data('row'));
        const row = quotationBreakdown[idx];
        const c0  = calcRowAmounts(row, 0);

        if (c0.basic === 0) { $(this).val('0'); return; }

        let discount = parseFloat($(this).val()) || 0;
        if (discount > c0.maxDisc) { discount = c0.maxDisc; $(this).val(discount.toFixed(2)); }
        if (discount < 0) { discount = 0; $(this).val(0); }

        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
        rowState[idx].discount = discount;

        const c = calcRowAmounts(row, discount);
        $(this).closest('tr').find('.row-amount-cell').text(c.total.toFixed(2));
        $(this).closest('tr').find('.row-basic-cell').text(c.dispBasic.toFixed(2));

        recalcModalGrandTotal();
        recalcQuotationAmount();
    });

    // =========================================================
    //  RECALC GRAND TOTAL & GST in modal (without full re-render)
    // =========================================================
    function recalcModalGrandTotal() {
        let grandTotal = 0, sumTaxable = 0, sumGst = 0, sumBasic = 0, sumDiscount = 0;

        quotationBreakdown.forEach(function (row, idx) {
            const state        = rowState[idx] || { discount: 0, activestatus: 1 };
            const isExWar      = isExWarrantyRow(row);
            const isToggleable = isToggleableRow(row);
            const isActive     = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true);
            const rowInactive  = !isActive;

            const c        = calcRowAmounts(row, rowInactive ? 0 : state.discount);
            const discount = rowInactive ? 0 : c.discount;
            const gstAmt   = rowInactive ? 0 : c.gst;
            const rowTotal = rowInactive ? 0 : c.total;

            grandTotal += rowTotal;
            if (!rowInactive) { sumTaxable += c.dispBasic; sumGst += c.dispGst; }
            sumBasic += c.dispBasic; sumDiscount += discount;
        });

        $('#modalTotalAmount').text(grandTotal.toFixed(2));
        $('#modalTotalBasic').text(sumBasic.toFixed(2));
        $('#modalTotalDiscount').text(sumDiscount.toFixed(2));
        $('#modalTotalValue').text('₹ ' + grandTotal.toFixed(2));
        $('#modalTaxableValue').text('₹ ' + sumTaxable.toFixed(2));
        $('#modalGstAmount').text('₹ ' + sumGst.toFixed(2));
        $('#modalCgstAmount').text('₹ ' + (sumGst / 2).toFixed(2));
        $('#modalSgstAmount').text('₹ ' + (sumGst / 2).toFixed(2));
        updateSubsidyBlock();
    }

    // =========================================================
    //  FINANCE CALCULATIONS
    // =========================================================
    function calculateFinanceInvoiceAmount() {
        const total = parseFloat($('#totalAmountFinance').val()) || 0;
        const pc    = parseFloat($('#processingCharge').val())  || 0;
        const sd    = parseFloat($('#stampDuty').val())         || 0;
        const dc    = parseFloat($('#doCharge').val())          || 0;
        const oc    = parseFloat($('#otherCharge').val())       || 0;
        $('#financeInvoiceAmount').val((total + pc + sd + dc + oc).toFixed(2));
    }

    $('#paymentType').on('change', function () {
        if ($(this).val() === 'FINANCE') {
            $('#financeDiv').removeClass('d-none');
        } else {
            $('#financeDiv').addClass('d-none');
            ['financeLedgerId'].forEach(id => $('#' + id).val('').trigger('change'));
        }
    });

    $('input[name="changeVehicle"]').on('change', function () {
        $('.exchangeDiv').toggleClass('d-none', !$(this).is(':checked'));
    });

    // =========================================================
    //  HTML ESCAPE
    // =========================================================
    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function buildRowData() {
        const result = {};
        const accessories = [];

        quotationBreakdown.forEach(function (row, idx) {
            const state        = rowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const basic         = getEffectiveBasic(row);
            const taxSlab        = parseFloat(row.tax || 0);
            const isExWar         = isExWarrantyRow(row);
            const isToggleable    = isToggleableRow(row);
            const isActive         = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true); // CHANGED

            const c        = calcRowAmounts(row, state.discount);
            const live     = isActive && c.basic > 0;
            const discount = live ? c.discount : 0;
            const gstAmount = live ? c.gst : 0;
            const rowTotal = live ? c.total : 0;

            const schemeId = state.schemeId || 0;

            if (row.type === 'accessory') {
                accessories.push({
                    id: row.accessoryId, itemName: row.name, HSNCode: row.hsnCode,
                    purchesePrice: row.purchesePrice, taxSlab: taxSlab,
                    salesPrice: basic, calculatedSalesPrice: basic,
                    discount: discount, gstAmount: gstAmount, amount: rowTotal,
                    schemeId: schemeId,
                    activestatus: state.activestatus == 1 ? 1 : 0,
                });
            } else {
                const k = row.key;
                result[k]               = basic;
                result[k + 'Tax']       = taxSlab;
                result[k + 'SchemeId']  = schemeId;
                result[k + 'Discount']  = discount;
                result[k + 'GstAmount'] = gstAmount;
                result[k + 'Amount']    = rowTotal;

                if (TOGGLE_KEYS.includes(k)) {
                    result[k + 'Active'] = state.activestatus == 1 ? 1 : 0;
                }

                if (k === 'exShowroomPrice') {
                    result['purchasePrice']    = row.purchasePrice    || 0;
                    result['purchasePriceTax'] = row.purchasePriceTax || 0;
                    result['subsidy']          = parseFloat(row.subsidy || 0);
                }
            }
        });

        let totalDiscount = 0, totalSchemeDiscount = 0;
        const totalAmount = parseFloat($('#quotationAmount').val()) || 0;

        quotationBreakdown.forEach(function (row, idx) {
            if (row.type === 'accessory') return;
            const state         = rowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const basic          = getEffectiveBasic(row);
            const isExWar         = isExWarrantyRow(row);
            const isToggleable     = isToggleableRow(row);
            const isActive          = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true); // CHANGED
            if (!isActive || basic === 0) return;

            const disc = parseFloat(state.discount) || 0;
            state.schemeId ? (totalSchemeDiscount += disc) : (totalDiscount += disc);
        });

        result['accessories']            = accessories;
        result['totalDiscount']          = totalDiscount;
        result['totalSchemeDiscount']    = totalSchemeDiscount;
        result['totalAmount']            = totalAmount;
        result['exWarranty3_2_checkBox'] = exWarrantyChecked ? 1 : 0;   // ⭐ NEW — ab yaha se bhejenge

        return JSON.stringify(result);
    }

    getCompetitorModel();

    function getCompetitorModel() {
        $.ajax({
            url: "{{ route('main-branch.competitor-model.list') }}",
            method: 'GET',
            dataType: 'json'
        }).done(function(account) {
            let html = '<option value="">Select Any Competitor model test ride taken</option>';
            account.forEach(function(cm) {
                html += `<option value="${cm.id}">${cm.competitorModelName}</option>`;
            });
            $('#competitormodelId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load states.");
            $('#competitormodelId').html('<option value="">Select Any Competitor model test ride taken</option>').trigger('change.select2');
        });
    }

    // =========================================================
    //  FORM VALIDATION & SUBMIT
    // =========================================================
    $('#quotationForm').validate({
        rules: {
            leadId:               { required: true },
            salesexecutiveId:     { required: true },
            followUpDate:         { required: true },
            expectedPurchaseDate: { required: true },
            expectedDeliveryDate: { required: true },
            expectedDeliveryTime: { required: true },
            professionId:         { required: true },
            enquirytypeId:        { required: true },
            enquirysourceId:      { required: true },
            enquiryStatus:        { required: true },
            paymentType:          { required: true },
            leadPriority:         { required: true },
            existingCustomerModel:   { required: true },
            existingCustomerVariant: { required: true },
            existingVehicleYear:     { required: true },
            financeLedgerId:      { required: true },
            customerExpectedPrice: { required: true, number: true },
            loanROI:              { required: true, number: true },
            marginMoney:          { required: true, number: true },
            financeAmount:        { required: true, number: true },
            emiAmount:            { required: true, number: true },
            tenureInMonth:        { required: true, number: true },
            processingCharge:     { required: true, number: true },
            stampDuty:            { required: true, number: true },
            doCharge:             { required: true, number: true },
            otherCharge:          { required: true, number: true },
            customerRating:       { number: true, min: 1, max: 10 },
        },
        messages: {
            leadId:               { required: 'Please select lead no' },
            salesexecutiveId:     { required: 'Please select sales executive' },
            followUpDate:         { required: 'Please select follow-up date' },
            expectedPurchaseDate: { required: 'Please select expected purchase date' },
            expectedDeliveryDate: { required: 'Please select expected delivery date' },
            expectedDeliveryTime: { required: 'Please select expected delivery time' },
            professionId:         { required: 'Please select profession' },
            enquirytypeId:        { required: 'Please select enquiry type' },
            enquirysourceId:      { required: 'Please select enquiry source' },
            enquiryStatus:        { required: 'Please select enquiry status' },
            paymentType:          { required: 'Please select payment type' },
            leadPriority:         { required: 'Please select lead priority' },
            existingCustomerModel:   { required: 'Please enter existing customer model' },
            existingCustomerVariant: { required: 'Please enter existing customer variant' },
            existingVehicleYear:     { required: 'Please enter existing vehicle year' },
            financeLedgerId:      { required: 'Please select finance' },
            customerExpectedPrice: { required: 'Please enter customer expected price', number: 'Numbers only' },
            loanROI:              { required: 'Please enter loan ROI', number: 'Numbers only' },
            marginMoney:          { required: 'Please enter margin money', number: 'Numbers only' },
            financeAmount:        { required: 'Please enter finance amount', number: 'Numbers only' },
            emiAmount:            { required: 'Please enter EMI amount', number: 'Numbers only' },
            tenureInMonth:        { required: 'Please enter tenure months', number: 'Numbers only' },
            processingCharge:     { required: 'Please enter processing charge', number: 'Numbers only' },
            stampDuty:            { required: 'Please enter stamp duty', number: 'Numbers only' },
            doCharge:             { required: 'Please enter do charge', number: 'Numbers only' },
            otherCharge:          { required: 'Please enter other charge', number: 'Numbers only' },
            customerRating:       { number: 'Numbers only', min: 'Min 1', max: 'Max 10' },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const t  = $('#add-' + id + '-error');
            t.length ? t.removeClass('d-none').html(error.text()) : error.insertAfter(element);
        },
        highlight:   function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $('#add-' + (el.id || el.name) + '-error').addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            $('#rowData').val(buildRowData());

            const fd = new FormData(form);

            $.ajax({
                url: "{{ route('main-branch.quotation.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function (res) {
                    form.reset();
                    $('form .is-valid, form .is-invalid').removeClass('is-valid is-invalid');
                    toastr.success(res?.success || 'Data saved successfully.');
                    setTimeout(function () {
                        window.location.href = "{{ route('main-branch.quotation') }}";
                    }, 700);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (field) {
                            const el = $('[name="' + field + '"]');
                            if (el.length) {
                                el.addClass('is-invalid');
                                let box = $('#' + el.attr('id') + '-error');
                                if (!box.length) box = $('<span class="text-danger small"></span>').insertAfter(el);
                                box.text(errs[field][0]).removeClass('d-none');
                            }
                        });
                    } else {
                        toastr.error('Something went wrong.');
                    }
                },
                complete: function () { $('#addPurchaseSubmit').prop('disabled', false); }
            });
        }
    });

    $('#addCreateCompetitorModelForm').validate({
        rules: {
            competitorModelName: {
                required: true,
                minlength: 2
            },
        },
        messages: {
            competitorModelName: {
                required: "Please enter Any Competitor model test ride taken",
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

            // Decide URL: store vs update
            let url = "{{ route('main-branch.competitor-model.store') }}";

            $('#addCreateCompetitorModelSubmitBtn').prop('disabled', true);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function(res) {
                    $('#create-competitor-model').modal('hide');
                    form.reset();
                    $('#addCreateCompetitorModelForm').validate().resetForm();
                    $('#addCreateCompetitorModelForm .is-valid, #addCreateCompetitorModelForm .is-invalid').removeClass('is-valid is-invalid');
                    if (res && res.success) {
                        toastr.success(res.success);
                    } else if (res && res.message) {
                        toastr.success(res.message);
                    } else {
                        toastr.success('Saved successfully');
                    }

                    getCompetitorModel();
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
                    $('#addCreateCompetitorModelSubmitBtn').prop('disabled', false);
                }
            });
        }
    });

}); // end ready
</script>
@endpush