@extends('employee.layouts.app')

@section('title','Edit Lead')

@php
    $accessoriesArray = json_decode($leadData->accessoriesArray, true) ?? [];
@endphp

@section('content')
<style>
    .hidden { display: none !important; }

    /* Breakdown table tweaks */
    #editBreakdownBody td { vertical-align: middle; }
    .scheme-select-cell { min-width: 180px; }
    .discount-cell      { min-width: 120px; }
    .amount-cell        { min-width: 110px; white-space: nowrap; }
    .basic-price-cell   { min-width: 120px; }

    input[readonly].form-control { background-color: #f8f9fa; }

    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223,220,214,.6);
        transition: all .2s ease;
    }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="py-4">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <div class="section-title mb-3">Edit Lead</div>
                    </div>
                </div>
                <div class="page-btn">
                    <a href="{{ route('employee.salesexecutive.quotation') }}" class="btn btn-primary px-4">
                        <i class="ti ti-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <div class="card shadow-sm modern-form-card p-3">
                <div class="card-body bg-light-blue">
                    <form id="editLeadForm" method="POST">
                        @csrf

                        {{-- Hidden fields --}}
                        <input type="hidden" name="leadId"   id="leadId"   value="{{ $leadData->id }}">
                        <input type="hidden" name="schemeId" id="schemeId" value="{{ $leadData->schemeId ?? 0 }}">
                        <input type="hidden" name="rowData"  id="rowData"  value="">

                        {{-- ── MODEL / VARIANT / COLOUR ──────────────────── --}}
                        <div class="row mt-2">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Model</label>
                                <select class="form-select select2" id="modelsId" name="modelsId">
                                    <option value="">Select Model</option>
                                    @foreach($modelsList as $models)
                                        <option value="{{ $models->id }}"
                                            {{ $models->id == $leadData->modelsId ? 'selected' : '' }}>
                                            {{ $models->modelName }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="add-modelsId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Variant</label>
                                <select class="form-select select2" name="variantId" id="variantId">
                                    <option value="">Select Variant</option>
                                </select>
                                <div id="add-variantId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Colour</label>
                                <select class="form-select select2" name="colourId" id="colourId">
                                    <option value="">Select Colour</option>
                                </select>
                                <div id="add-colourId-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <div class="mb-3" style="border:1px dashed #003399"></div>

                        {{-- ── QUOTATION BREAKDOWN TABLE ──────────────────── --}}
                        <div class="table-responsive mb-3">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="min-width:160px;">Description</th>
                                        <th style="min-width:100px;">HSN Code</th>
                                        <th style="min-width:120px;" class="text-end">Basic Price</th>
                                        <th style="min-width:80px;"  class="text-center">Tax Slab (%)</th>
                                        <th style="min-width:180px;" class="text-center">Select Scheme</th>
                                        <th style="min-width:120px;" class="text-end">Discount</th>
                                        <th style="min-width:120px;" class="text-end">Amount</th>
                                        {{-- Accessory active toggle column --}}
                                        <th style="min-width:80px;" class="text-center" id="accessoryToggleHeader">Active</th>
                                    </tr>
                                </thead>
                                <tbody id="editBreakdownBody">
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-3">
                                            Select Model, Variant &amp; Colour to load breakdown
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="6" class="text-end">TOTAL</td>
                                        <td class="text-end" id="editTotalAmount">0.00</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        {{-- ── SUBSIDY + GST SUMMARY ──────────────────────── --}}
                        <div class="row justify-content-end mb-4">
                            <div class="col-lg-4">
                                <div class="card border-dark shadow-sm p-3 d-none" id="editSubsidyBlock">
                                    {{-- Subsidy block, only shown when subsidy > 0 --}}
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="fw-bold">Ex-Showroom Price</span>
                                        <span id="editExShowroomOriginal" class="fw-bold">₹ 0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom py-1 text-danger">
                                        <span class="fw-bold">Subsidy</span>
                                        <span id="editSubsidyAmount" class="fw-bold">- ₹ 0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="fw-bold">Ex-Showroom Price (After Subsidy)</span>
                                        <span id="editExShowroomAfterSubsidy" class="fw-bold">₹ 0.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                            </div>
                            <div class="col-lg-4">
                                <div class="card border-dark shadow-sm p-3">
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="fw-bold">Total Value</span>
                                        <span id="editTotalValue" class="fw-bold">₹ 0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="fw-bold">New Taxable Value</span>
                                        <span id="editTaxableValue" class="fw-bold">₹ 0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="fw-bold">GST Amount</span>
                                        <span id="editGstAmount" class="fw-bold">₹ 0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span class="fw-bold">CGST Amount</span>
                                        <span id="editCgstAmount" class="fw-bold">₹ 0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-1">
                                        <span class="fw-bold">SGST Amount</span>
                                        <span id="editSgstAmount" class="fw-bold">₹ 0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end mt-3">
                            <button type="submit" id="editLeadSubmit" class="btn btn-primary px-4">
                                Save Changes
                            </button>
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
$(function () {

    // =========================================================
    //  STATE
    // =========================================================
    let breakdown        = [];   // array of row objects
    let availableSchemes = [];   // schemes for current model/variant/colour
    const rowState       = {};   // rowState[idx] = { discount, schemeId, activestatus }
    const TOGGLE_KEYS = ['insurance','roadSideAssistance','RTORegistrationCharge','hypothecationCharge','pdi','hsrpCharge'];

    // Ex-Warranty checkbox state
    let exWarrantyChecked = {{ $leadData->exWarranty3_2_checkBox ? 'true' : 'false' }};

    // Saved IDs for page-load pre-select
    let savedVariantId = "{{ $leadData->variantId ?? '' }}";
    let savedColourId  = "{{ $leadData->colourId  ?? '' }}";

    // Saved accessories from DB
    const savedAccessories = @json($accessoriesArray);

    // =========================================================
    //  SUBSIDY HELPERS
    // =========================================================

    // Effective basic = basic
    function getEffectiveBasic(row) {
        if (!row) return 0;
        const basic = parseFloat(row.basic || 0);
        if (row.key === 'exShowroomPrice') {
            return basic; // 'No' => subsidy GST ke baad apply hogi
        }
        return basic;
    }

    // NEW helper: subsidy jo GST ke baad row-total se minus honi hai (sirf 'No' case me)
    function getPostGstSubsidy(row) {
        if (row && row.key === 'exShowroomPrice') {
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
        const exRow = breakdown.find(r => r.key === 'exShowroomPrice');
        if (!exRow) { $('#editSubsidyBlock').addClass('d-none'); return; }

        const subsidy = parseFloat(exRow.subsidy || 0);
        if (subsidy <= 0) {
            $('#editSubsidyBlock').addClass('d-none');
            return;
        }

        const original = parseFloat(exRow.basic || 0);
        const taxSlab  = parseFloat(exRow.tax || 0);

        const gstAmt = original * taxSlab / 100;
        const totalBeforeSubsidy = original + gstAmt;
        const after = Math.max(totalBeforeSubsidy - subsidy, 0);
        $('#editExShowroomOriginal').text('₹ ' + totalBeforeSubsidy.toFixed(2));
        $('#editSubsidyAmount').text('- ₹ ' + subsidy.toFixed(2));
        $('#editExShowroomAfterSubsidy').text('₹ ' + after.toFixed(2));

        $('#editSubsidyBlock').removeClass('d-none');
    }

    // =========================================================
    //  PAGE LOAD — load variants → colours → then load breakdown
    // =========================================================
    const initModelsId = $('#modelsId').val();
    if (initModelsId) {
        loadVariants(initModelsId, savedVariantId, function () {
            if (savedVariantId) {
                loadColours(savedVariantId, savedColourId, function () {
                    loadBreakdown(initModelsId, savedVariantId, savedColourId, true);
                    loadSchemes(initModelsId, savedVariantId, savedColourId);
                });
            }
        });
    }

    // =========================================================
    //  MODEL CHANGE
    // =========================================================
    $('#modelsId').on('change', function () {
        const modelsId = $(this).val();
        clearBreakdown();
        loadVariants(modelsId, null);
        $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
    });

    // =========================================================
    //  VARIANT CHANGE
    // =========================================================
    $('#variantId').on('change', function () {
        const variantId = $(this).val();
        clearBreakdown();
        loadColours(variantId, null);
    });

    // =========================================================
    //  COLOUR CHANGE → load breakdown + schemes
    // =========================================================
    $('#colourId').on('change', function () {
        const modelsId  = $('#modelsId').val();
        const variantId = $('#variantId').val();
        const colourId  = $(this).val();
        if (modelsId && variantId && colourId) {
            loadBreakdown(modelsId, variantId, colourId, false);
            loadSchemes(modelsId, variantId, colourId);
        } else {
            clearBreakdown();
        }
    });

    // =========================================================
    //  LOAD VARIANTS
    // =========================================================
    function loadVariants(modelsId, selectId, callback) {
        $('#variantId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');

        if (!modelsId) {
            $('#variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            if (callback) callback();
            return;
        }

        $.ajax({
            url: "{{ route('employee.variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function (variants) {
            let html = '<option value="">Select Variant</option>';
            variants.forEach(function (v) {
                html += `<option value="${v.id}">${v.variantName}</option>`;
            });
            $('#variantId').html(html);
            if (selectId) $('#variantId').val(selectId).trigger('change.select2');
            if (callback) callback();
        }).fail(function () {
            $('#variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            if (callback) callback();
        });
    }

    // =========================================================
    //  LOAD COLOURS
    // =========================================================
    function loadColours(variantId, selectId, callback) {
        $('#colourId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!variantId) {
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            if (callback) callback();
            return;
        }

        $.ajax({
            url: "{{ route('employee.colour.list') }}?variantId=" + variantId,
            method: 'GET',
            dataType: 'json'
        }).done(function (colours) {
            let html = '<option value="">Select Colour</option>';
            colours.forEach(function (c) {
                html += `<option value="${c.id}">${c.colourName}</option>`;
            });
            $('#colourId').html(html);
            if (selectId) $('#colourId').val(selectId).trigger('change.select2');
            if (callback) callback();
        }).fail(function () {
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            if (callback) callback();
        });
    }

    // =========================================================
    //  LOAD BREAKDOWN
    //  isPageLoad = true  → restore saved discounts & activestatus from DB
    //  isPageLoad = false → fresh load (variant/colour changed)
    // =========================================================
    function loadBreakdown(modelsId, variantId, colourId, isPageLoad) {

        if (isPageLoad) {
            const leadId = "{{ $leadData->id }}";
            $.ajax({
                url: '/employee/sales-executive/get-lead-data/' + leadId,
                type: 'GET',
                success: function (res) {
                    breakdown = res.breakdown || [];
                    availableSchemes = [];

                    Object.keys(rowState).forEach(k => delete rowState[k]);

                    breakdown.forEach(function (row, idx) {
                        let discount     = 0;
                        let schemeId     = null;
                        let activestatus = (row.activestatus !== undefined) ? row.activestatus : 1;

                        const k = row.key;
                        const savedDiscount = getSavedDiscount(k);
                        const savedSchemeId = getSavedSchemeId(k);
                        if (savedDiscount > 0) discount = savedDiscount;
                        if (savedSchemeId > 0) schemeId = savedSchemeId;

                        if (TOGGLE_KEYS.includes(k)) {           // ⭐ NEW
                            activestatus = getSavedActive(k);    // ⭐ NEW
                        }

                        // Restore saved basic price for non-exShowroom rows
                        // (Ex Showroom Price + its subsidy always come fresh from
                        //  the current variant data returned by get-lead-data)
                        if (row.key !== 'exShowroomPrice') {
                            const savedBasic = getSavedBasic(k);
                            if (savedBasic > 0) row.basic = savedBasic;
                        }

                        if (row.type === 'accessory') {
                            const match = savedAccessories.find(a => a.id == row.accessoryId);
                            if (match !== undefined) {
                                activestatus = match.activestatus ?? 0;
                                discount     = parseFloat(match.discount || 0);
                                schemeId     = match.schemeId || null;
                                // Restore saved accessory basic price
                                if (match.salesPrice) row.basic = parseFloat(match.salesPrice);
                            }
                        }

                        rowState[idx] = { discount, schemeId, activestatus };
                    });

                    renderBreakdownTable();
                }
            });
        } else {
            $.ajax({
                url: "{{ route('employee.variant.details') }}",
                method: 'GET',
                data: { variantId: variantId },
                success: function (res) {
                    if (!res.status) return;
                    const d = res.data;

                    breakdown = [
                        { key: 'exShowroomPrice',      name: 'Ex Showroom Price',       type: 'main',      hsnCode: '', basic: parseFloat(d.exShowroomPrice||0),      subsidy: parseFloat(d.subsidy||0),      tax: parseFloat(d.exShowroomPriceTax||0),      purchasePrice: parseFloat(d.purchasePrice||0), purchasePriceTax: parseFloat(d.purchasePriceTax||0) },
                        { key: 'insurance',             name: 'Insurance',               type: 'main',      hsnCode: '', basic: parseFloat(d.insurance||0),             tax: 0 },
                        { key: 'roadSideAssistance',    name: 'Road Side Assistance',    type: 'main',      hsnCode: '', basic: parseFloat(d.roadSideAssistance||0),    tax: parseFloat(d.roadSideAssistanceTax||0) },
                        { key: 'RTORegistrationCharge', name: 'RTO Registration Charge', type: 'main',      hsnCode: '', basic: parseFloat(d.RTORegistrationCharge||0), tax: parseFloat(d.RTORegistrationChargeTax||0) },
                        { key: 'pdi',                   name: 'PDI',                     type: 'main',      hsnCode: '', basic: parseFloat(d.pdi||0),                   tax: parseFloat(d.pdiTax||0) },
                        { key: 'exWarranty3_2',         name: 'Ex-Warranty (3+2)',        type: 'main',      hsnCode: '', basic: parseFloat(d.exWarranty3_2||0),         tax: parseFloat(d.exWarranty3_2Tax||0) },
                        { key: 'hypothecationCharge',   name: 'Hypothecation Charge',    type: 'main',      hsnCode: '', basic: parseFloat(d.hypothecationCharge||0),   tax: 0 },
                        { key: 'hsrpCharge',            name: 'HSRP Charge',             type: 'main',      hsnCode: '', basic: parseFloat(d.hsrpCharge||0),            tax: parseFloat(d.hsrpChargeTax||0) },
                    ];

                    $.ajax({
                        url: "{{ route('employee.variant.accessories') }}",
                        method: 'GET',
                        data: { variantId: variantId },
                        success: function (accRes) {
                            if (accRes.status && accRes.data) {
                                accRes.data.forEach(function (item) {
                                    breakdown.push({
                                        key:                  'accessory_' + item.id,
                                        name:                 item.itemName,
                                        type:                 'accessory',
                                        hsnCode:              item.HSNCode || '',
                                        basic:                parseFloat(item.salesPrice || 0),
                                        tax:                  parseFloat(item.taxSlab || 0),
                                        accessoryId:          item.id,
                                        calculatedSalesPrice: parseFloat(item.calculatedSalesPrice || 0),
                                        purchesePrice:        parseFloat(item.purchesePrice || 0),
                                        activestatus:         item.activestatus ?? 1,
                                    });
                                });
                            }

                            Object.keys(rowState).forEach(k => delete rowState[k]);
                            breakdown.forEach(function (row, idx) {
                                rowState[idx] = {
                                    discount:     0,
                                    schemeId:     null,
                                    activestatus: row.activestatus !== undefined ? row.activestatus : 1
                                };
                            });

                            renderBreakdownTable();
                        },
                        error: function () {
                            Object.keys(rowState).forEach(k => delete rowState[k]);
                            breakdown.forEach(function (row, idx) {
                                rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
                            });
                            renderBreakdownTable();
                        }
                    });
                },
                error: function () {
                    toastr.error('Failed to load variant data');
                }
            });
        }
    }

    // =========================================================
    //  SAVED DISCOUNT / SCHEME / BASIC HELPERS (from PHP → JS)
    // =========================================================
    const savedDiscountMap = {
        exShowroomPrice:       {{ $leadData->exShowroomDiscount          ?? 0 }},
        insurance:             {{ $leadData->insuranceDiscount            ?? 0 }},
        roadSideAssistance:    {{ $leadData->roadSideAssistanceDiscount   ?? 0 }},
        RTORegistrationCharge: {{ $leadData->RTORegistrationChargeDiscount ?? 0 }},
        pdi:                   {{ $leadData->pdiDiscount ?? 0 }},
        exWarranty3_2:         {{ $leadData->exWarranty3_2Discount        ?? 0 }},
        hypothecationCharge:   {{ $leadData->hypothecationChargeDiscount  ?? 0 }},
        hsrpCharge:            {{ $leadData->hsrpChargeDiscount           ?? 0 }},
    };

    const savedSchemeMap = {
        exShowroomPrice:       {{ $leadData->exShowroomSchemeId          ?? 0 }},
        insurance:             {{ $leadData->insuranceSchemeId            ?? 0 }},
        roadSideAssistance:    {{ $leadData->roadSideAssistanceSchemeId   ?? 0 }},
        RTORegistrationCharge: {{ $leadData->RTORegistrationChargeSchemeId ?? 0 }},
        pdi:                   {{ $leadData->pdiSchemeId ?? 0 }},
        exWarranty3_2:         {{ $leadData->exWarranty3_2SchemeId        ?? 0 }},
        hypothecationCharge:   {{ $leadData->hypothecationChargeSchemeId  ?? 0 }},
        hsrpCharge:            {{ $leadData->hsrpChargeSchemeId           ?? 0 }},
    };

    // Saved basic prices from DB (to restore edited values on page load)
    const savedBasicMap = {
        exShowroomPrice:       {{ $leadData->exShowroomPrice          ?? 0 }},
        insurance:             {{ $leadData->insurance                  ?? 0 }},
        roadSideAssistance:    {{ $leadData->roadSideAssistance         ?? 0 }},
        RTORegistrationCharge: {{ $leadData->RTORegistrationCharge      ?? 0 }},
        pdi:                   {{ $leadData->pdi                        ?? 0 }},
        exWarranty3_2:         {{ $leadData->exWarranty3_2              ?? 0 }},
        hypothecationCharge:   {{ $leadData->hypothecationCharge        ?? 0 }},
        hsrpCharge:            {{ $leadData->hsrpCharge                 ?? 0 }},
    };

    // Saved active/inactive flags for toggleable main charges
    const savedActiveMap = {
        insurance:             {{ $leadData->insuranceActive ?? 1 }},
        roadSideAssistance:    {{ $leadData->roadSideAssistanceActive ?? 1 }},
        RTORegistrationCharge: {{ $leadData->RTORegistrationChargeActive ?? 1 }},
        pdi:                   {{ $leadData->pdiActive ?? 1 }},
        hypothecationCharge:   {{ $leadData->hypothecationChargeActive ?? 1 }},
        hsrpCharge:            {{ $leadData->hsrpChargeActive ?? 1 }},
    };
    function getSavedActive(key) {
        return (savedActiveMap[key] !== undefined) ? parseInt(savedActiveMap[key]) : 1;
    }

    function getSavedDiscount(key) { return parseFloat(savedDiscountMap[key] || 0); }
    function getSavedSchemeId(key) { const v = savedSchemeMap[key]; return (v && v != 0) ? v : null; }
    function getSavedBasic(key)    { return parseFloat(savedBasicMap[key] || 0); }

    // =========================================================
    //  LOAD SCHEMES
    // =========================================================
    function loadSchemes(modelsId, variantId, colourId) {
        availableSchemes = [];
        $.ajax({
            url : "{{ route('employee.scheme.list') }}",
            type: 'GET',
            data: { modelsId, variantId, colourId },
            success: function (res) {
                availableSchemes = res.data || [];
                if (breakdown.length) renderBreakdownTable();
            }
        });
    }

    // =========================================================
    //  IS EX-WARRANTY ROW
    // =========================================================
    function isExWarrantyRow(row) {
        const n = (row.name || '').toLowerCase().replace(/[-\s]+/g, ' ').trim();
        return n.includes('ex warranty') || n.includes('exwarranty') || row.key === 'exWarranty3_2';
    }

    // =========================================================
    //  CLEAR BREAKDOWN
    // =========================================================
    function clearBreakdown() {
        breakdown = [];
        availableSchemes = [];
        Object.keys(rowState).forEach(k => delete rowState[k]);
        $('#editBreakdownBody').html(
            '<tr><td colspan="8" class="text-center text-muted py-3">Select Model, Variant &amp; Colour to load breakdown</td></tr>'
        );
        updateGstSummary(0, 0, 0);
        $('#editTotalAmount').text('0.00');
        $('#editSubsidyBlock').addClass('d-none');
    }

    // =========================================================
    //  RENDER BREAKDOWN TABLE
    // =========================================================
    function renderBreakdownTable() {
        let html       = '';
        let grandTotal = 0;
        let sumTaxable = 0;
        let sumGst     = 0;

        breakdown.forEach(function (row, idx) {
            const state       = rowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const basic       = getEffectiveBasic(row);   // CHANGED: subsidy applied here
            const taxSlab     = parseFloat(row.tax   || 0);
            const hsnCode     = row.hsnCode || '';
            const isExWar     = isExWarrantyRow(row);
            const isAccessory = (row.type === 'accessory');
            const isExShowroom = (row.key === 'exShowroomPrice');

            const isToggleable = isAccessory || TOGGLE_KEYS.includes(row.key);   // ⭐ NEW
            const isActive   = isExWar
                    ? exWarrantyChecked
                    : (isToggleable ? (state.activestatus == 1) : true);

            const rowInactive = !isActive;

            const c         = calcRowAmounts(row, rowInactive ? 0 : state.discount);
            const discount  = rowInactive ? 0 : c.discount;
            const gstAmount = rowInactive ? 0 : c.gst;
            const rowTotal  = rowInactive ? 0 : c.total;

            grandTotal += rowTotal;
            if (!rowInactive) {
                sumTaxable += c.dispBasic;
                sumGst     += c.dispGst;
            }

            // ── Scheme column ──────────────────────────────────────────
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
                    opts += `<option value="${s.id}" data-amount="${parseFloat(s.schemeAmount||0).toFixed(2)}" ${sel}>`
                          + `${escHtml(s.schemeTypeName || s.descriptionScheme)}`
                          + ` (₹ ${parseFloat(s.schemeAmount||0).toLocaleString('en-IN')})`
                          + `</option>`;
                });
                schemeCell = `<select class="form-select form-select-sm edit-scheme-select" data-row="${idx}">${opts}</select>`;
            }

            // ── Basic Price cell ───────────────────────────────────────
            // Ex Showroom Price: always readonly (text display, subsidy already applied)
            // Baaki sab: editable input (inactive hone par readonly)
            let basicCell;
            if (isExShowroom) {
                // Ex Showroom kabhi edit nahi hoti
                basicCell = `<td class="text-end basic-price-cell ex-basic" data-row="${idx}">
                    ${c.dispBasic.toFixed(2)}
                </td>`;
            } else {
                // Insurance, RSA, RTO, ExWarranty, Hypothecation, HSRP, Accessories — sab editable
                const bpReadonly = rowInactive
                    ? 'readonly style="background:#f8f9fa;cursor:not-allowed;"'
                    : '';
                basicCell = `<td class="basic-price-cell">
                    <input type="number" min="0"
                        class="form-control form-control-sm text-end edit-basic-price"
                        data-row="${idx}"
                        data-tax="${taxSlab}"
                        value="${rowInactive ? '' : basic.toFixed(2)}"
                        placeholder="0"
                        ${bpReadonly}>
                </td>`;
            }

            // ── Discount column ────────────────────────────────────────
            const hasScheme    = (!isAccessory && matched.length > 0 && state.schemeId);
            const isZeroBasic  = (basic === 0);
            const discReadonly = (hasScheme || isZeroBasic || rowInactive) ? 'readonly' : '';
            const discVal      = (isZeroBasic || rowInactive) ? '0' : (discount > 0 ? discount : '');
            const discClass    = isAccessory ? 'edit-acc-discount' : 'edit-row-discount';
            const discStyle    = (isZeroBasic || rowInactive) ? 'style="background:#f8f9fa;cursor:not-allowed;"' : '';

            const discountCell = `<input type="number" min="0" max="${c.maxDisc.toFixed(2)}"
                class="form-control form-control-sm text-end ${discClass}"
                data-row="${idx}" data-basic="${basic}" data-tax="${taxSlab}"
                value="${discVal}" placeholder="0"
                ${discReadonly} ${discStyle}>`;

            // ── Description cell — sirf naam, checkbox ab last column me hai ────
            let descCell = `<td class="fw-bold">${escHtml(row.name)}</td>`;

            // ── Active/Action toggle column (accessories + Ex-Warranty) ────────────────
            let activeCell;
            if (isAccessory) {
                const chk = isActive ? 'checked' : '';
                activeCell = `<td class="text-center">
                    <input type="checkbox" class="form-check-input edit-acc-toggle"
                        data-row="${idx}" ${chk}>
                </td>`;
            } else if (isExWar) {
                const chk = exWarrantyChecked ? 'checked' : '';
                activeCell = `<td class="text-center">
                    <input type="checkbox" class="form-check-input edit-exwarranty-toggle"
                        data-row="${idx}" ${chk}
                        title="Include Ex-Warranty in total">
                </td>`;
            }else if (TOGGLE_KEYS.includes(row.key)) {          // ⭐ NEW
                const chk = isActive ? 'checked' : '';
                activeCell = `<td class="text-center">
                    <input type="checkbox" class="form-check-input edit-main-toggle"
                        data-row="${idx}" ${chk}>
                </td>`;
            } else {
                activeCell = '<td></td>';
            }

            // ── Row styling when inactive ──────────────────────────────
            const rowClass = rowInactive ? 'class="text-muted"' : '';

            html += `<tr ${rowClass} data-row="${idx}">
                ${descCell}
                <td>${escHtml(hsnCode)}</td>
                ${basicCell}
                <td class="text-center">${taxSlab > 0 ? taxSlab + '%' : '-'}</td>
                <td class="scheme-select-cell">${schemeCell}</td>
                <td class="discount-cell">${discountCell}</td>
                <td class="text-end amount-cell edit-row-amount" data-row="${idx}">${rowTotal.toFixed(2)}</td>
                ${activeCell}
            </tr>`;
        });

        $('#editBreakdownBody').html(html);
        $('#editTotalAmount').text(grandTotal.toFixed(2));
        updateGstSummary(grandTotal, sumTaxable, sumGst);

        // Subsidy card (left card)
        updateSubsidyBlock();
    }

    // =========================================================
    //  UPDATE GST SUMMARY
    // =========================================================
    function updateGstSummary(total, taxable, gst) {
        $('#editTotalValue').text('₹ ' + total.toFixed(2));
        $('#editTaxableValue').text('₹ ' + taxable.toFixed(2));
        $('#editGstAmount').text('₹ ' + gst.toFixed(2));
        $('#editCgstAmount').text('₹ ' + (gst / 2).toFixed(2));
        $('#editSgstAmount').text('₹ ' + (gst / 2).toFixed(2));
    }

    // =========================================================
    //  RECALC GRAND TOTAL (without full re-render)
    // =========================================================
    function recalcGrandTotal() {
        let grandTotal = 0;
        let sumTaxable = 0;
        let sumGst     = 0;

        breakdown.forEach(function (row, idx) {
            const state        = rowState[idx] || { discount: 0, activestatus: 1 };
            const isExWar      = isExWarrantyRow(row);
            const isAccessory  = (row.type === 'accessory');
            const isToggleable = isAccessory || TOGGLE_KEYS.includes(row.key);
            const isActive     = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true);
            const rowInactive  = !isActive;

            // discount ko pehle cap karke state me sync karo
            const c = calcRowAmounts(row, rowInactive ? 0 : state.discount);
            if (rowState[idx] && !rowInactive) rowState[idx].discount = c.discount;

            const gstAmount = rowInactive ? 0 : c.gst;
            const rowTotal  = rowInactive ? 0 : c.total;

            grandTotal += rowTotal;
            if (!rowInactive) { sumTaxable += c.dispBasic; sumGst += c.dispGst; }

            if (row.key === 'exShowroomPrice') {
                $(`td.ex-basic[data-row="${idx}"]`).text(c.dispBasic.toFixed(2));
            }

            $(`td.edit-row-amount[data-row="${idx}"]`).text(rowTotal.toFixed(2));

            const discInput = $(`.edit-row-discount[data-row="${idx}"], .edit-acc-discount[data-row="${idx}"]`);
            if (discInput.length && rowState[idx]) {
                const capDisc = parseFloat(rowState[idx].discount) || 0;
                const curDisc = parseFloat(discInput.val()) || 0;
                if (curDisc !== capDisc) discInput.val(capDisc > 0 ? capDisc : '');
                discInput.attr('max', c.maxDisc.toFixed(2)).attr('data-basic', c.basic);
            }
        });

        $('#editTotalAmount').text(grandTotal.toFixed(2));
        updateGstSummary(grandTotal, sumTaxable, sumGst);

        // Subsidy card stays in sync even without full re-render
        updateSubsidyBlock();
    }

    // =========================================================
    //  BASIC PRICE INPUT CHANGE
    //  (Ex Showroom is plain text — yahan kabhi nahi aata)
    // =========================================================
    $(document).on('input', '.edit-basic-price', function () {
        const idx      = parseInt($(this).data('row'));
        let newBasic   = parseFloat($(this).val()) || 0;

        if (newBasic < 0) { newBasic = 0; $(this).val(0); }
        if (!breakdown[idx]) return;

        // breakdown array mein basic update karo
        breakdown[idx].basic = newBasic;

        if (rowState[idx]) {
            const maxDisc = calcRowAmounts(breakdown[idx], 0).maxDisc;
            const disc = parseFloat(rowState[idx].discount) || 0;
            if (disc > maxDisc) rowState[idx].discount = maxDisc;
            if (newBasic === 0 && rowState[idx].schemeId) {
                rowState[idx].discount = 0;
                rowState[idx].schemeId = null;
            }
        }

        recalcGrandTotal();
    });

    // =========================================================
    //  SCHEME SELECT CHANGE
    // =========================================================
    $(document).on('change', '.edit-scheme-select', function () {
        const idx      = parseInt($(this).data('row'));
        const selected = $(this).find(':selected');
        const schemeId = $(this).val();
        const amount   = parseFloat(selected.data('amount') || 0);

        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };

        if (schemeId) {
            const basic = getEffectiveBasic(breakdown[idx]);   // CHANGED: subsidy applied here
            if (basic === 0) {
                $(this).val('');
                rowState[idx].discount = 0;
                rowState[idx].schemeId = null;
                toastr.warning('Scheme cannot be applied when Basic Price is 0.');
                recalcGrandTotal();
                return;
            }
            rowState[idx].discount = Math.min(amount, calcRowAmounts(breakdown[idx], 0).maxDisc);
            rowState[idx].schemeId = schemeId;
        } else {
            rowState[idx].discount = 0;
            rowState[idx].schemeId = null;
        }

        renderBreakdownTable();
    });

    // =========================================================
    //  DISCOUNT INPUT CHANGE
    // =========================================================
    $(document).on('input', '.edit-row-discount, .edit-acc-discount', function () {
        const idx = parseInt($(this).data('row'));
        const row = breakdown[idx];
        if (!row) return;

        const c0 = calcRowAmounts(row, 0);
        if (c0.basic === 0) { $(this).val('0'); return; }

        let discount = parseFloat($(this).val()) || 0;
        if (discount > c0.maxDisc) { discount = c0.maxDisc; $(this).val(discount.toFixed(2)); }
        if (discount < 0)          { discount = 0;          $(this).val(0); }

        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
        rowState[idx].discount = discount;

        recalcGrandTotal();
    });

    // =========================================================
    //  EX-WARRANTY CHECKBOX TOGGLE
    // =========================================================
    $(document).on('change', '.edit-exwarranty-toggle', function () {
        exWarrantyChecked = $(this).is(':checked');

        if (!exWarrantyChecked) {
            const idx = parseInt($(this).data('row'));
            if (rowState[idx]) {
                rowState[idx].discount = 0;
                rowState[idx].schemeId = null;
            }
        }

        renderBreakdownTable();
    });

    // =========================================================
    //  ACCESSORY ACTIVE TOGGLE
    // =========================================================
    $(document).on('change', '.edit-acc-toggle', function () {
        const idx = parseInt($(this).data('row'));
        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
        rowState[idx].activestatus = $(this).is(':checked') ? 1 : 0;

        if (!$(this).is(':checked')) {
            rowState[idx].discount = 0;
        }

        renderBreakdownTable();
    });

    $(document).on('change', '.edit-main-toggle', function () {
        const idx = parseInt($(this).data('row'));
        if (!rowState[idx]) rowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
        rowState[idx].activestatus = $(this).is(':checked') ? 1 : 0;

        if (!$(this).is(':checked')) {
            rowState[idx].discount = 0;
            rowState[idx].schemeId = null;
        }

        renderBreakdownTable();
    });

    // =========================================================
    //  BUILD ROW DATA for form submit
    // =========================================================
    function buildRowData() {
        const result      = {};
        const accessories = [];

        breakdown.forEach(function (row, idx) {
            const state       = rowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const basic       = getEffectiveBasic(row);   // CHANGED: subsidy applied here
            const taxSlab     = parseFloat(row.tax   || 0);
            const isAccessory = (row.type === 'accessory');
            const isExWar       = isExWarrantyRow(row);
            const isToggleable  = isAccessory || TOGGLE_KEYS.includes(row.key);
            const isActive      = isExWar ? exWarrantyChecked : (isToggleable ? (state.activestatus == 1) : true);
            const rowInactive   = !isActive;

            const c         = calcRowAmounts(row, state.discount);
            const live      = !rowInactive && c.basic > 0;
            const discount  = live ? c.discount : 0;
            const gstAmount = live ? c.gst : 0;
            const rowTotal  = live ? c.total : 0;

            const schemeId  = state.schemeId || 0;

            if (isAccessory) {
                accessories.push({
                    id:                   row.accessoryId,
                    itemName:             row.name,
                    HSNCode:              row.hsnCode,
                    purchesePrice:        row.purchesePrice,
                    taxSlab:              taxSlab,
                    salesPrice:           basic,
                    calculatedSalesPrice: row.calculatedSalesPrice || basic,
                    discount:             discount,
                    gstAmount:            gstAmount,
                    amount:               rowTotal,
                    schemeId:             schemeId,
                    activestatus:         state.activestatus,
                });
            } else {
                const k = row.key;
                result[k]               = basic;
                result[k + 'Tax']       = taxSlab;
                result[k + 'SchemeId']  = schemeId;
                result[k + 'Discount']  = discount;
                result[k + 'GstAmount'] = gstAmount;
                result[k + 'Amount']    = rowTotal;

                if (TOGGLE_KEYS.includes(k)) {                     // ⭐ NEW
                    result[k + 'Active'] = state.activestatus == 1 ? 1 : 0;
                }

                if (k === 'exShowroomPrice') {
                    result['purchasePrice']    = row.purchasePrice    || 0;
                    result['purchasePriceTax'] = row.purchasePriceTax || 0;
                    result['subsidy']          = parseFloat(row.subsidy || 0); // NEW — saved to DB
                }
            }
        });

        // Totals
        let totalDiscount       = 0;
        let totalSchemeDiscount = 0;
        const totalAmount       = parseFloat($('#editTotalAmount').text()) || 0;

        breakdown.forEach(function (row, idx) {
            if (row.type === 'accessory') return;
            const state = rowState[idx] || { discount: 0, schemeId: null };
            const basic = getEffectiveBasic(row);   // CHANGED: subsidy applied here
            if (basic === 0) return;
            const disc = parseFloat(state.discount) || 0;
            if (state.schemeId) { totalSchemeDiscount += disc; }
            else                { totalDiscount       += disc; }
        });

        result['accessories']            = accessories;
        result['totalDiscount']          = totalDiscount;
        result['totalSchemeDiscount']    = totalSchemeDiscount;
        result['totalAmount']            = totalAmount;
        result['exWarranty3_2_checkBox'] = exWarrantyChecked ? 1 : 0;

        return JSON.stringify(result);
    }

    // =========================================================
    //  HTML ESCAPE
    // =========================================================
    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    // =========================================================
    //  FORM VALIDATION & SUBMIT
    // =========================================================
    $.validator.addMethod('positiveNumber', function (value, element) {
        if (!value) return true;
        value = value.toString().replace(/,/g, '').trim();
        return this.optional(element) || (!isNaN(value) && parseFloat(value) >= 0);
    }, 'Please enter a valid number.');

    $('#editLeadForm').validate({
        rules: {
            modelsId:  { required: true },
            variantId: { required: true },
            colourId:  { required: true },
        },
        messages: {
            modelsId:  { required: 'Please select a model' },
            variantId: { required: 'Please select a variant' },
            colourId:  { required: 'Please select a colour' },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id     = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                if (element.hasClass('select2-hidden-accessible')) {
                    element.next('.select2').after(error);
                } else {
                    error.insertAfter(element);
                }
            }
        },
        highlight: function (el) {
            $(el).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            if (breakdown.length === 0) {
                toastr.error('Please select Model, Variant and Colour first.');
                return;
            }

            $('#rowData').val(buildRowData());

            const fd = new FormData(form);

            $.ajax({
                url: "{{ route('employee.salesexecutive.edit-lead.update') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#editLeadSubmit').prop('disabled', true); },
                success: function (res) {
                    toastr.success(res?.success || 'Lead updated successfully.');
                    setTimeout(function () {
                        window.location.href = "{{ route('employee.salesexecutive.quotation') }}";
                    }, 700);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (field) {
                            const el = $(`[name="${field}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${el.attr('id') || field}-error`);
                                if (target.length) {
                                    target.removeClass('d-none').text(errs[field][0]);
                                } else {
                                    $(`<span class="text-danger small">${errs[field][0]}</span>`).insertAfter(el);
                                }
                            }
                        });
                    } else {
                        toastr.error('Something went wrong.');
                    }
                },
                complete: function () { $('#editLeadSubmit').prop('disabled', false); }
            });
        }
    });

}); // end ready
</script>
@endpush