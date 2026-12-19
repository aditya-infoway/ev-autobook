@extends('layouts.app')
@section('title', 'Add Estimate')

@section('content')

<style>
    .hidden { display: none !important; }
    .jc-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: 1.5rem;
    }
    .btn-jc-next {
        background: #003399; color: #fff; border: none;
        border-radius: 8px; padding: 9px 26px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
    }
    .btn-jc-next:hover { background: #1748c4; color: #fff; }
    .btn-jc-back {
        background: #fff; color: #64748b; border: 1px solid #e2e8f0; border-radius: 8px;
        padding: 9px 22px; font-size: 14px; font-weight: 500; cursor: pointer;
    }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Add Estimate</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('gate-pass') }}" class="btn btn-primary"><i class="ti ti-arrow-left me-1"></i>Back</a>
            </div>
        </div>

        <form id="estimateForm" autocomplete="off">
            @csrf

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Gate Pass No</label>
                            <input type="text" class="form-control" value="{{ $gatepass->gatePassNo }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Gate Pass Date</label>
                            <input type="text" class="form-control"
                                value="{{ $gatepass->gatePassDate ? \Carbon\Carbon::parse($gatepass->gatePassDate)->format('d-m-Y') : '' }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Estimate No</label>
                            <input type="text" class="form-control" value="{{ $estimateNo }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Estimate Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild"
                                    placeholder="Select Date" name="estimateDate" id="estimateDate"
                                    value="{{ now()->format('Y-m-d') }}" required>
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Customer Name</label>
                            <input type="text" class="form-control" value="{{ $gatepass->customerName }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Mobile No</label>
                            <input type="text" class="form-control" value="{{ $gatepass->mobileNo }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Registration No</label>
                            <input type="text" class="form-control" value="{{ $gatepass->registrationNo }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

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
                <a href="{{ route('gate-pass') }}" class="btn-jc-back">Cancel</a>
                <button type="submit" id="estimateSubmit" class="btn-jc-next" style="background:#0f6e56;">
                    <i class="ti ti-device-floppy me-1"></i> Submit
                </button>
            </div>
        </form>

    </div>
</div>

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

@endsection

@push('scripts')
<script>
$(function () {

    // Qty box me Enter dabane par form submit na ho
    $('#estimateForm').on('keydown', 'input', function (e) {
        if (e.key === 'Enter') e.preventDefault();
    });

    /* ═══════════════════════════════════════
       LABOUR — LOAD MODAL TABLE
    ═══════════════════════════════════════ */
    function loadLabourTable() {
        $.ajax({
            url: "{{ route('labour-code-get') }}",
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
                            <td>${escAttr(item.labourName)}</td>
                            <td>${escAttr(item.labourCode)}</td>
                            <td>${escAttr(item.hsnCode)}</td>
                            <td>${escAttr(item.labourRate)}</td>
                            <td>${escAttr(item.taxSlab)}</td>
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
            url: "{{ route('gate-pass.estimate.spare-parts') }}",
            type: 'GET',
            success: function (items) {
                if (!items || !items.length) {
                    $('#partTableBody').html('<tr><td colspan="8" class="text-center text-muted">No spare parts found</td></tr>');
                    return;
                }
                let html = '';
                $.each(items, function (i, item) {
                    html += `
                        <tr class="partItemRow"
                            data-id="${item.id}"
                            data-partname="${escAttr(item.itemName)}"
                            data-partcode="${escAttr(item.codeNo)}"
                            data-hsncode="${escAttr(item.HSNCode)}"
                            data-taxslab="${escAttr(item.taxSlab)}"
                            data-salesprice="${escAttr(item.salesPrice)}">
                            <td>
                                <button type="button" class="btn btn-success btn-sm selectPartItemBtn">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </td>
                            <td>${escAttr(item.itemName)}</td>
                            <td>${escAttr(item.codeNo)}</td>
                            <td>${escAttr(item.HSNCode)}</td>
                            <td>${escAttr(item.listofGroup)}</td>
                            <td>${escAttr(item.unit)}</td>
                            <td>${escAttr(item.salesPrice)}</td>
                            <td>${escAttr(item.taxSlab)}</td>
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
                        <td>${escAttr(r.name)}</td>
                        <td>${escAttr(r.code)}</td>
                        <td>${escAttr(r.hsn)}</td>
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
        $('#estimateForm input[name^="labours["]').remove();
        labourRows.forEach(function (r, i) {
            const n = i + 1;
            $('#estimateForm').append(`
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
                        <td>${escAttr(r.name)}</td>
                        <td>${escAttr(r.code)}</td>
                        <td>${escAttr(r.hsn)}</td>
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
        $('#estimateForm input[name^="parts["]').remove();
        partsRows.forEach(function (r, i) {
            const n = i + 1;
            $('#estimateForm').append(`
                <input type="hidden" name="parts[${n}][sparepartitemId]" value="${r.id}">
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
        $('#estimateForm').append(`<input type="hidden" id="grandTotalHidden" name="grandTotal" value="${grandTotal.toFixed(2)}">`);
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


    renderLabourRows();
    renderPartRows();

    /* ═══════════════════════════════════════
       FORM SUBMIT
    ═══════════════════════════════════════ */
    $('#estimateForm').on('submit', function (e) {
        e.preventDefault();

        if (!labourRows.length && !partsRows.length) {
            toastr.error('Please add at least one labour or part.');
            return;
        }

        const $btn = $('#estimateSubmit');
        $btn.prop('disabled', true);

        $.ajax({
            url: "{{ route('gate-pass.estimate.store', $encId) }}",
            method: 'POST',
            data: new FormData(this),
            contentType: false,
            processData: false,
            success: function (res) {
                toastr.success(res.success);
                setTimeout(function () {
                    window.location.href = "{{ route('gate-pass') }}";
                }, 700);
            },
            error: function (xhr) {
                const errs = xhr.responseJSON?.errors;
                toastr.error(errs ? Object.values(errs)[0][0] : (xhr.responseJSON?.message ?? 'Something went wrong.'));
                $btn.prop('disabled', false);
            }
        });
    });

});
</script>
@endpush