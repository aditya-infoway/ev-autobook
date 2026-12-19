@extends('employee.layouts.app')
@section('title', 'Edit Spare Part Purchase Bill')

@section('content')
@php
    $po = $purchase->sparepartpurchaseorderId
        ? \App\Models\Sparepartpurchaseorder::find($purchase->sparepartpurchaseorderId)
        : null;

    $paymentAccount = ($payment && $payment->accountId)
        ? \App\Models\Useraccount::find($payment->accountId)
        : null;

    $savedQty = $details->groupBy('sparepartpurchaseorderdetailsId')
        ->map(fn ($g) => (float) $g->sum('quantity'))
        ->toArray();
@endphp

<style>
    .hidden { display: none !important; }
    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }
    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6);
        transition: all 0.2s ease;
    }
    .highlight-edit-row td { background-color: inherit !important; }
    @media (max-width: 767px) {
        .filter-row { display: none !important; }
        .custom-table-container { height: 300px !important; }
    }
    .mobile-add-card { display: none; }
    @media (max-width: 767px) { .mobile-add-card { display: block; } }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Edit Spare Part Purchase Bill</div>
            <a href="{{ route('employee.workshopmanager.purchase-spare-part-register') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('employee.workshopmanager.purchase-spare-part-register') }}"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="addPurchaseForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <input type="hidden" name="purchaseId" id="purchaseId" value="{{ $purchase->id }}">

            {{-- TYPE (locked) --}}
            <div class="row mt-2">
                <div class="col-lg-3 mb-3">
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="type" value="Manual" disabled
                                {{ $purchase->type === 'Manual' ? 'checked' : '' }}>
                            <label class="form-check-label">Manual</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="type" value="Purchase Order" disabled
                                {{ $purchase->type === 'Purchase Order' ? 'checked' : '' }}>
                            <label class="form-check-label">Purchase Order</label>
                        </div>
                    </div>
                </div>

                @if($purchase->type === 'Purchase Order' && $po)
                    <div class="col-lg-4">
                        <label class="form-label">Purchase Order No</label>
                        <select class="form-select" id="sparepartpurchaseorderId" disabled>
                            <option value="{{ $po->id }}" selected>{{ $po->orderNo }}</option>
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Purchase Order Location</label>
                        <select class="form-select" id="orderBranchId" disabled>
                            <option value="0">{{ $usercompany->companyName }}</option>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label fw-bold">Order Date</label>
                        <input type="text" class="form-control" id="orderDate" readonly
                            value="{{ $po->date ? \Carbon\Carbon::parse($po->date)->format('d-m-Y') : '' }}">
                    </div>
                @endif
            </div>

            {{-- TOP FORM FIELDS --}}
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <!-- Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="date" name="date" disabled
                            value="{{ \Carbon\Carbon::parse($purchase->date)->format('d-m-Y') }}">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                </div>

                <!-- Terms (locked) -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Terms</label>
                    <select class="form-select" id="terms" name="terms" disabled>
                        <option value="Credit" {{ $purchase->terms === 'Credit' ? 'selected' : '' }}>Credit</option>
                        <option value="Cash"   {{ $purchase->terms === 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Bank"   {{ $purchase->terms === 'Bank' ? 'selected' : '' }}>Bank</option>
                    </select>
                </div>

                <!-- Account (Cash/Bank, locked) -->
                @if(in_array($purchase->terms, ['Cash', 'Bank']))
                    <div class="col-lg-2 col-md-4 col-sm-6" id="accountDiv">
                        <label class="form-label fw-bold">Account</label>
                        <select class="form-select" id="accountId" disabled>
                            <option value="{{ $paymentAccount->id ?? '' }}" selected>
                                {{ $paymentAccount->accountName ?? '-' }}
                            </option>
                        </select>
                    </div>
                @endif

                <!-- Party (locked) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">Party Name</label>
                        <label class="form-label fw-bold mb-0 text-end text-red" id="balanceLabel"></label>
                    </div>
                    <select class="form-select" id="useraccountId" disabled>
                        <option value="{{ $party->id ?? '' }}" selected>{{ $party->accountName ?? '-' }}</option>
                    </select>
                </div>

                <!-- Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Bill No.</label>
                    <input type="text" class="form-control" id="billNo" value="{{ $purchase->billNo }}" readonly>
                </div>

                <!-- Purchase Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill No</label>
                    <input type="text" class="form-control" name="purchaseBillNo" id="purchaseBillNo"
                        placeholder="Enter Purchase Bill No" value="{{ $purchase->purchaseBillNo }}">
                    <div id="add-purchaseBillNo-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date"
                            id="purchaseDate" name="purchaseDate"
                            value="{{ $purchase->purchaseDate ? \Carbon\Carbon::parse($purchase->purchaseDate)->format('d-m-Y') : '' }}">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-purchaseDate-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Bill Upload -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">
                        Purchase Bill Upload
                        @if($purchase->purchaseBillDocument)
                            <a href="{{ asset($purchase->purchaseBillDocument) }}" target="_blank" class="ms-1">
                                <i class="ti ti-eye"></i>
                            </a>
                        @endif
                    </label>
                    <input type="file" class="form-control" name="purchaseBillDocument" id="purchaseBillDocument"
                        accept="image/jpeg,image/png,application/pdf">
                    <div id="add-purchaseBillDocument-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Location (locked) -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Location</label>
                    <select class="form-select" id="branchId" disabled>
                        <option value="0">{{ $usercompany->companyName }}</option>
                    </select>
                </div>

                <!-- Due Date -->
                @if($purchase->terms === 'Credit')
                    <div class="col-lg-2 col-md-4 col-sm-6" id="dueDateDiv">
                        <label class="form-label fw-bold">Due Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" placeholder="Select Date"
                                name="dueDate" id="dueDate"
                                value="{{ $purchase->dueDate ? \Carbon\Carbon::parse($purchase->dueDate)->format('d-m-Y') : '' }}">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                        <div id="add-dueDate-error" class="invalid-feedback d-none"></div>
                    </div>
                @endif

                <!-- Narration -->
                <div class="col-lg-4 col-md-4 col-sm-6" id="narrationDiv">
                    <label class="form-label fw-bold">Narration</label>
                    <input type="text" class="form-control" name="narration" id="narration"
                        placeholder="Enter Narration" value="{{ $purchase->narration }}">
                </div>
            </div>

            {{-- ITEMS --}}
            <div class="card-body p-0 purchase-entry">

                <!-- MOBILE ONLY: Add Spare Part Card -->
                <div class="mobile-add-card card p-3 mb-3 border">
                    <h6 class="fw-bold mb-3"><i class="fas fa-tools me-2"></i>Add / Edit Spare Part</h6>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Item</label>
                        <select class="form-select" id="m_itemData">
                            <option value="">Select Item</option>
                        </select>
                        <small class="pending-info text-muted d-block mt-1"></small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Item Code</label>
                        <input type="text" class="form-control" id="m_itemCode" readonly placeholder="Item Code">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">HSN Code</label>
                        <input type="text" class="form-control" id="m_HSNCode" readonly placeholder="HSN Code">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Unit</label>
                        <input type="text" class="form-control" id="m_unit" readonly placeholder="Unit">
                    </div>
                    <div class="mb-2 d-none" id="m_serialWrap">
                        <label class="form-label fw-bold">Serial No <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="m_serialNumber" placeholder="Enter Serial No">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Quantity</label>
                        <input type="text" class="form-control" id="m_quantity" placeholder="Enter Quantity">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Rate Per</label>
                        <input type="text" class="form-control" id="m_purchasePrice" placeholder="Enter Rate" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">GST %</label>
                        <input type="text" class="form-control" id="m_gstPercent" readonly placeholder="GST %">
                    </div>

                    <button type="button" class="btn btn-success w-100" id="addPurchaseItemMobile">
                        <i class="fa-solid fa-check me-1"></i> Add / Update Spare Part
                    </button>
                </div>
                <!-- END MOBILE ONLY -->

                <div class="table-responsive custom-table-container">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsHeaderTable">
                        <thead class="custom-thead">
                            <tr class="d-none d-md-table-row">
                                <th colspan="9" class="text-start">Select Item</th>
                            </tr>
                            <tr class="d-none d-md-table-row">
                                <td colspan="10">
                                    <select class="form-select select2" id="itemData">
                                        <option value="">Select Item</option>
                                    </select>
                                    <small class="pending-info text-muted d-block mt-1"></small>
                                </td>
                            </tr>
                            <tr>
                                <th style="min-width:180px;">Item</th>
                                <th style="min-width:130px;">Item Code</th>
                                <th style="min-width:120px;">HSN Code</th>
                                <th style="min-width:100px;">Unit</th>
                                <th style="min-width:150px;">Serial No</th>
                                <th style="width:80px;">Qty</th>
                                <th style="min-width:130px;">Rate Per</th>
                                <th style="width:80px;">GST %</th>
                                <th style="min-width:130px;">Net Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                            <tr class="filter-row verticalAlignTop">
                                <td><input type="text" class="form-control form-control-sm" placeholder="Item Name" id="selectedItemName" readonly></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Item Code" id="itemCode" readonly></td>
                                <td>
                                    <input type="hidden" id="sparepartitemId">
                                    <input type="hidden" id="orderDetailId">
                                    <input type="text" class="form-control form-control-sm" placeholder="HSN Code" id="HSNCode" readonly>
                                </td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Unit" id="unit" readonly></td>
                                <td><input type="text" class="form-control form-control-sm d-none" placeholder="Enter Serial No" id="serialNumber"></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Qty" id="quantity"></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Rate" id="purchasePrice" readonly></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="GST %" id="gstPercent" readonly></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Net Amount" id="netAmount" readonly></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-success btn-sm" id="addPurchaseItem"><i class="fa-solid fa-check"></i></button>
                                </td>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="table-responsive custom-table-container mt-5" style="height: 400px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsTable">
                        <thead class="custom-thead">
                            <tr>
                                <th style="min-width:180px;">Item</th>
                                <th style="min-width:130px;">Item Code</th>
                                <th style="min-width:120px;">HSN Code</th>
                                <th style="min-width:100px;">Unit</th>
                                <th style="min-width:150px;">Serial No</th>
                                <th style="width:80px;">Qty</th>
                                <th style="min-width:130px;">Rate Per</th>
                                <th style="width:80px;">GST %</th>
                                <th style="min-width:130px;">Net Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($details as $i => $d)
                                @php $idx = $i + 1; @endphp
                                <tr data-index="{{ $idx }}">
                                    <td>{{ $d->itemName }}</td>
                                    <td>{{ $d->codeNo }}</td>
                                    <td>{{ $d->HSNCode }}</td>
                                    <td>{{ $d->unit }}</td>
                                    <td>{{ $d->serialNo }}</td>
                                    <td class="text-center">{{ (float) $d->quantity }}</td>
                                    <td class="text-end">{{ number_format($d->purchesePrice, 2, '.', '') }}</td>
                                    <td class="text-center">{{ (float) $d->gstPercent }}%</td>
                                    <td class="text-end">{{ number_format($d->quantity * $d->purchesePrice, 2, '.', '') }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-warning btn-edit-po-item me-1" title="Edit"><i class="fa-solid fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger btn-remove-item"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">
                                        <img src="{{ asset('assets/img/not_found.png') }}">
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Totals Row -->
                <div class="bg-light">
                    <table class="table table-bordered mb-0" id="purchaseDetailsFooterTable">
                        <tr>
                            <td colspan="5" class="text-end fw-bold" style="color: #003399 !important;">Total Quantity:</td>
                            <td style="width:150px;" class="text-center" id="totalQuantity">0</td>
                            <td colspan="5" class="text-end fw-bold" style="color: #003399 !important;">Total Amount:</td>
                            <td style="width:150px;" class="text-center" id="totalAmount">0</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row align-items-stretch">
                <!-- Left Section -->
                <div class="col-lg-8 d-flex">
                    <div class="card shadow-sm bg-light p-3 border-dark w-100 mt-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Freight Charge</label>
                                <input type="text" class="form-control" name="freightCharge" id="freightCharge"
                                    placeholder="Enter Freight Charge" value="{{ (float) $purchase->freightCharge ?: '' }}">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Insurance</label>
                                <input type="text" class="form-control" name="insurance" id="insurance"
                                    placeholder="Enter Insurance" value="{{ (float) $purchase->insurance ?: '' }}">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Other Charge</label>
                                <input type="text" class="form-control" name="otherCharge" id="otherCharge"
                                    placeholder="Enter Other Charge" value="{{ (float) $purchase->otherCharge ?: '' }}">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Round Amount</label>
                                <input type="text" class="form-control" name="roundAmount" id="roundAmount"
                                    placeholder="Enter Round Amount" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Section -->
                <div class="col-lg-4 d-flex">
                    <div class="card shadow-sm p-3 border-dark w-100 mt-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Value</span>
                                <span id="rhs_totalValue" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Freight + Insurance + Other</span>
                                <span id="rhs_freightInsuranceOther" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">New Taxable Value</span>
                                <span id="rhs_newTaxableValue" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_gst_total" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">GST Amount</span>
                                <span id="rhs_gstAmount" class="fw-bold">₹ 0.00</span>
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

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Update</button>
                    <input type="hidden" name="totalValue" id="totalValue">
                    <input type="hidden" name="freightInsuranceOther" id="freightInsuranceOther">
                    <input type="hidden" name="newTaxbleValue" id="newTaxbleValue">
                    <input type="hidden" name="gstAmount" id="gstAmount">
                    <input type="hidden" name="cgstAmount" id="cgstAmount">
                    <input type="hidden" name="sgstAmount" id="sgstAmount">
                    <input type="hidden" name="igstAmount" id="igstAmount">
                    <input type="hidden" name="actualGroundTotal" id="actualGroundTotal">
                    <input type="hidden" name="groundTotal" id="groundTotal">
                </div>
            </div>

            {{-- EXISTING ITEMS: hidden fields (JS inhe edit/remove karta hai) --}}
            @foreach($details as $i => $d)
                @php $idx = $i + 1; @endphp
                <input type="hidden" name="items[{{ $idx }}][purchasedetailsId]" value="{{ $d->id }}">
                <input type="hidden" name="items[{{ $idx }}][sparepartitemId]" value="{{ $d->sparepartitemId }}">
                <input type="hidden" name="items[{{ $idx }}][sparepartpurchaseorderdetailsId]" value="{{ $d->sparepartpurchaseorderdetailsId ?: '' }}">
                <input type="hidden" name="items[{{ $idx }}][serialNo]" value="{{ $d->serialNo }}">
                <input type="hidden" name="items[{{ $idx }}][quantity]" value="{{ (float) $d->quantity }}">
                <input type="hidden" name="items[{{ $idx }}][purchasePrice]" value="{{ $d->purchesePrice }}">
                <input type="hidden" name="items[{{ $idx }}][gstPercent]" value="{{ $d->gstPercent }}">
            @endforeach
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {

    // Back button confirmation
    $('#backBtn').on('click', function (e) {
        e.preventDefault(); // direct redirect rok do

        const url = $(this).data('url');

        Swal.fire({
            text: "Are you sure you want to go back? Unsaved data will be lost.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "OK",
            cancelButtonText: "Cancel",
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-success me-2',
                cancelButton: 'btn btn-danger'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = url; // OK dabane par hi redirect
            }
            // Cancel par kuch nahi hoga, isi page par rahega
        });
    });

    // ── Config (server se) ────────────────────────────────────────────────
    const IS_PO     = {{ $purchase->type === 'Purchase Order' ? 'true' : 'false' }};
    const PO_ID     = {{ (int) $purchase->sparepartpurchaseorderId }};
    const TERMS     = @json($purchase->terms);
    const SAVED_QTY = @json($savedQty);   // { orderDetailId : qty is bill me }

    let itemCounter = {{ $details->count() }};
    let isSameState = true;

    const EMPTY_ROW = '<tr><td colspan="10" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>';

    // ── Party ka balance label ────────────────────────────────────────────
    $.getJSON("{{ route('employee.workshopmanager.create-account.supplier-list') }}").done(function (accounts) {
        const ac = (accounts || []).find(a => String(a.id) === String({{ (int) $purchase->useraccountId }}));
        if (ac) {
            $('#balanceLabel').html('<span style="color:#003399">Balance : </span>' + indian(ac.currentBalance) + ' ' + ac.currentDrOrCr);
        }
    });

    // ── Party same-state check → GST rows + totals ────────────────────────
    $.getJSON("/employee/user-create-account/chcckState/{{ (int) $purchase->useraccountId }}")
        .done(function (res) {
            isSameState = (res && res.sameState !== undefined) ? !!res.sameState : true;
        })
        .always(function () {
            updateTotals();
        });

    // ═════════════════ ITEM SELECT ═════════════════
    let ITEMS = {};

    $('#itemData, #m_itemData').select2({ width: '100%' });

    function renderItemSelect(list, placeholder) {
        ITEMS = {};
        let html = `<option value="">${placeholder}</option>`;
        list.forEach(function (it) {
            const key = it.orderDetailId ? 'po_' + it.orderDetailId : String(it.id);
            it.key = key;
            ITEMS[key] = it;
            const pend = it.orderDetailId ? ` | Pending: ${it.pendingQty}` : '';
            html += `<option value="${key}">${it.itemName} ( ${it.codeNo || '-'} )${pend}</option>`;
        });
        $('#itemData, #m_itemData').html(html).val('').trigger('change.select2');
    }

    function loadManualItems() {
        $.getJSON("{{ route('employee.spare-part-item-get') }}").done(function (items) {
            const list = (items || []).map(function (i) {
                return {
                    id: i.id, itemName: i.itemName, codeNo: i.codeNo || '',
                    HSNCode: i.HSNCode || '', unit: i.unit || '',
                    gst: i.taxSlab || 0, rate: i.purchesePrice || 0,
                    serialNotype: i.serialNotype || 'No', orderDetailId: null
                };
            });
            renderItemSelect(list, 'Select Item');
        }).fail(function () { toastr.error('Failed to load items'); });
    }

    function loadPOItems() {
        $.ajax({
            url: "{{ route('employee.spare-part-purchase-order.get-data') }}",
            type: 'GET',
            data: { sparepartpurchaseorderId: PO_ID },
            success: function (res) {
                const details = res.sparepartPurchaseOrderdetails || [];
                const list = [];
                details.forEach(function (d) {
                    const saved   = parseFloat(SAVED_QTY[d.id]) || 0;   // is bill ki qty wapas add
                    const pending = (parseFloat(d.pendingQuantity) || 0) + saved;
                    if (pending <= 0) return;
                    list.push({
                        id: d.sparepartitemId, itemName: d.itemName, codeNo: d.codeNo || '',
                        HSNCode: d.HSNCode || '', unit: d.unit || '',
                        gst: d.gstPercent, rate: d.purchasePrice,
                        serialNotype: d.serialNotype || 'No',
                        orderDetailId: d.id,
                        orderQty: parseFloat(d.quantity) || 0,
                        receivedQty: (parseFloat(d.receivedQuantity) || 0) - saved,
                        pendingQty: pending
                    });
                });
                renderItemSelect(list, 'Select Item');
            },
            error: function () { toastr.error('Failed to load purchase order items'); }
        });
    }

    if (IS_PO) { loadPOItems(); } else { loadManualItems(); }

    function setSerialUI(isSerial) {
        $('#serialNumber').toggleClass('d-none', !isSerial);
        $('#m_serialWrap').toggleClass('d-none', !isSerial);
        if (!isSerial) $('#serialNumber, #m_serialNumber').val('');
        $('#quantity, #m_quantity').prop('readonly', isSerial);
        if (isSerial) $('#quantity, #m_quantity').val(1);
    }

    function calcNet() {
        const qty  = parseFloat($('#quantity').val()) || 0;
        const rate = parseFloat($('#purchasePrice').val()) || 0;
        if ($('#sparepartitemId').val() && qty > 0 && rate > 0) {
            $('#netAmount').val((qty * rate).toFixed(2));
        } else {
            $('#netAmount').val('');
        }
    }

    function applyItem(key) {
        const it = ITEMS[key];
        if (!it) { resetFormInputs(); return; }

        $('#sparepartitemId').val(it.id);
        $('#orderDetailId').val(it.orderDetailId || '');
        $('#selectedItemName').val(it.itemName);
        $('#itemCode, #m_itemCode').val(it.codeNo);
        $('#HSNCode, #m_HSNCode').val(it.HSNCode);
        $('#unit, #m_unit').val(it.unit);
        $('#gstPercent, #m_gstPercent').val(it.gst);
        $('#purchasePrice, #m_purchasePrice').val(it.rate);
        $('#quantity, #m_quantity').val('');

        setSerialUI(it.serialNotype === 'Yes');

        $('.pending-info').text(it.orderDetailId
            ? `Ordered: ${it.orderQty} | Received: ${it.receivedQty} | Pending: ${it.pendingQty}`
            : '');
        calcNet();
    }

    // desktop + mobile select sync
    $('#itemData, #m_itemData').on('change', function () {
        const key = $(this).val();
        $('#itemData, #m_itemData').not(this).val(key).trigger('change.select2');
        $('#addPurchaseForm').removeData('editingIndex');
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        applyItem(key);
    });

    // ═════════════════ QTY / SERIAL ═════════════════
    $('#quantity, #purchasePrice').on('input change', function () {
        calcNet();
        if (this.id === 'quantity') $('#m_quantity').val($(this).val());
    });
    $('#serialNumber').on('input', function () { $('#m_serialNumber').val($(this).val()); });

    // Mobile → desktop add
    $('#addPurchaseItemMobile').on('click', function () {
        $('#serialNumber').val($('#m_serialNumber').val());
        if (!$('#quantity').prop('readonly')) $('#quantity').val($('#m_quantity').val());
        calcNet();
        $('#addPurchaseItem').trigger('click');
    });

    // is PO item ki bill me already add qty (exclude = edit ho rahi row)
    function addedQtyFor(it, excludeIdx) {
        let sum = 0;
        $('#purchaseDetailsTable tbody tr[data-index]').each(function () {
            const idx = $(this).data('index');
            if (String(idx) === String(excludeIdx)) return;
            const od = $(`input[name="items[${idx}][sparepartpurchaseorderdetailsId]"]`).val();
            if (String(od) !== String(it.orderDetailId)) return;
            sum += parseFloat($(`input[name="items[${idx}][quantity]"]`).val()) || 0;
        });
        return sum;
    }

    // ═════════════════ ADD / UPDATE ITEM ═════════════════
    $('#addPurchaseItem').on('click', function () {
        const key = $('#itemData').val() || $('#m_itemData').val();
        const it  = ITEMS[key];
        if (!it) { toastr.error('Please select an item'); return; }

        const isSerial   = it.serialNotype === 'Yes';
        const serialNo   = isSerial ? $('#serialNumber').val().trim() : '';
        const quantity   = isSerial ? 1 : (parseFloat($('#quantity').val()) || 0);
        const rate       = parseFloat($('#purchasePrice').val()) || 0;
        const gstPercent = parseFloat($('#gstPercent').val()) || 0;
        const netAmount  = parseFloat((quantity * rate).toFixed(2));
        const editingIndex = $('#addPurchaseForm').data('editingIndex');

        if (quantity <= 0) { toastr.error('Please enter a valid quantity'); return; }
        if (rate <= 0)     { toastr.error('Purchase rate is invalid'); return; }

        if (isSerial) {
            if (!serialNo) {
                toastr.error('Serial number is required for this item');
                $('#serialNumber').focus();
                return;
            }
            let dup = false;
            $('#addPurchaseForm input[name$="[serialNo]"]').each(function () {
                const idx = this.name.match(/^items\[(\d+)\]/)[1];
                if (String(idx) === String(editingIndex)) return;
                const sameItem = $(`input[name="items[${idx}][sparepartitemId]"]`).val() == it.id;
                if (sameItem && this.value.toLowerCase() === serialNo.toLowerCase()) dup = true;
            });
            if (dup) { toastr.error('This serial number is already added'); return; }
        }

        if (it.orderDetailId) {
            const already = addedQtyFor(it, editingIndex);
            if (already + quantity > it.pendingQty + 0.0001) {
                toastr.error('Quantity exceeds pending quantity. Pending: ' + (it.pendingQty - already));
                return;
            }
        }

        if (editingIndex) {
            const $row = $(`#purchaseDetailsTable tbody tr[data-index="${editingIndex}"]`);
            if ($row.length) {
                $row.find('td').eq(4).text(serialNo);
                $row.find('td').eq(5).text(quantity);
                $row.find('td').eq(6).text(rate.toFixed(2));
                $row.find('td').eq(7).text(gstPercent + '%');
                $row.find('td').eq(8).text(netAmount.toFixed(2));

                $(`input[name="items[${editingIndex}][quantity]"]`).val(quantity);
                $(`input[name="items[${editingIndex}][purchasePrice]"]`).val(rate);
                $(`input[name="items[${editingIndex}][gstPercent]"]`).val(gstPercent);
                $(`input[name="items[${editingIndex}][serialNo]"]`).val(serialNo);
                toastr.success('Item updated successfully!');
            }
        } else {
            itemCounter++;
            const rowHtml = buildTableRow(itemCounter, it.itemName, it.codeNo, it.HSNCode,
                it.unit, serialNo, quantity, rate, gstPercent, netAmount);

            $('#purchaseDetailsTable tbody tr td[colspan="10"]').parent().remove();
            $('#purchaseDetailsTable tbody').append(rowHtml);
            appendHiddenFields(itemCounter, it.id, it.orderDetailId, serialNo, quantity, rate, gstPercent);
            toastr.success('Item added successfully!');
        }

        updateTotals();
        resetFormInputs();
    });

    // ═════════════════ EDIT ROW ═════════════════
    $(document).on('click', '.btn-edit-po-item', function () {
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');

        const $row  = $(this).closest('tr');
        const index = $row.data('index');
        $row.addClass('highlight-edit-row');

        const itemId = $(`input[name="items[${index}][sparepartitemId]"]`).val();
        const odId   = $(`input[name="items[${index}][sparepartpurchaseorderdetailsId]"]`).val();
        const serial = $(`input[name="items[${index}][serialNo]"]`).val() || '';
        const qty    = $(`input[name="items[${index}][quantity]"]`).val();
        const key    = odId ? 'po_' + odId : String(itemId);

        if (!ITEMS[key]) {
            toastr.error('Item list is still loading, please try again.');
            $row.removeClass('highlight-edit-row');
            return;
        }

        $('#itemData, #m_itemData').val(key).trigger('change.select2');
        applyItem(key);

        if (!$('#quantity').prop('readonly')) $('#quantity, #m_quantity').val(qty);
        $('#serialNumber, #m_serialNumber').val(serial);
        calcNet();

        // applyItem ke baad hi editingIndex set karo
        $('#addPurchaseForm').data('editingIndex', index);
    });

    // ═════════════════ REMOVE ROW ═════════════════
    $(document).on('click', '.btn-remove-item', function () {
        const $row      = $(this).closest('tr');
        const itemIndex = $row.data('index');

        Swal.fire({
            text: 'Are you sure you want to delete this item?',
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'No',
            confirmButtonText: 'Yes',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $row.remove();
            $(`#addPurchaseForm input[name^="items[${itemIndex}]"]`).remove();
            updateTotals();
            if ($('#purchaseDetailsTable tbody tr').length === 0) {
                $('#purchaseDetailsTable tbody').html(EMPTY_ROW);
            }
        });
    });

    // ─────────────────────────────────────────────────────────────────────
    // FREIGHT / INSURANCE / OTHER → totals
    // ─────────────────────────────────────────────────────────────────────
    $('#freightCharge, #insurance, #otherCharge').on('input', updateTotals);

    // ─────────────────────────────────────────────────────────────────────
    // UPDATE TOTALS
    // ─────────────────────────────────────────────────────────────────────
    function updateTotals() {
        const freightCharge         = parseFloat($('#freightCharge').val()) || 0;
        const insurance             = parseFloat($('#insurance').val())     || 0;
        const otherCharge           = parseFloat($('#otherCharge').val())   || 0;
        const freightInsuranceOther = freightCharge + insurance + otherCharge;

        // purane calculated hidden fields hatao
        $('input[name^="items["][name$="][otherChargesPercentage]"],' +
          'input[name^="items["][name$="][otherChargesAmount]"],' +
          'input[name^="items["][name$="][gstAmount]"],' +
          'input[name^="items["][name$="][netAmount]"],' +
          'input[name^="items["][name$="][finalNetAmount]"]').remove();

        // 1st pass
        const itemsData = [];
        let totalQty           = 0;
        let totalPurchasePrice = 0;

        $('#purchaseDetailsTable tbody tr').each(function () {
            if ($(this).find('td[colspan="10"]').length) return;

            const index     = $(this).data('index');
            const qty       = parseFloat($(`input[name="items[${index}][quantity]"]`).val())      || 0;
            const rate      = parseFloat($(`input[name="items[${index}][purchasePrice]"]`).val()) || 0;
            const gstPct    = parseFloat($(`input[name="items[${index}][gstPercent]"]`).val())    || 0;
            const lineTotal = qty * rate;

            totalQty           += qty;
            totalPurchasePrice += lineTotal;

            itemsData.push({ index, qty, rate, lineTotal, gstPct });
        });

        // 2nd pass
        let totalOtherCharges = 0;
        let totalGstAmount    = 0;

        itemsData.forEach(function (item) {
            let otherChargesPercentage = 0;
            let otherChargesAmount     = 0;
            let gstAmount              = 0;
            let netAmount              = item.lineTotal;
            let finalNetAmount         = 0;

            if (freightInsuranceOther > 0 && totalPurchasePrice > 0) {
                otherChargesPercentage = (item.lineTotal / totalPurchasePrice) * 100;
                otherChargesAmount     = (freightInsuranceOther * otherChargesPercentage) / 100;
                const taxable          = item.lineTotal + otherChargesAmount;
                gstAmount              = (taxable * item.gstPct) / 100;
                netAmount              = taxable;
                finalNetAmount         = taxable + gstAmount;
                totalOtherCharges     += otherChargesAmount;
            } else {
                gstAmount      = (item.lineTotal * item.gstPct) / 100;
                netAmount      = item.lineTotal;
                finalNetAmount = item.lineTotal + gstAmount;
            }

            totalGstAmount += gstAmount;

            otherChargesPercentage = Number(otherChargesPercentage.toFixed(4));
            otherChargesAmount     = Number(otherChargesAmount.toFixed(2));
            gstAmount              = Number(gstAmount.toFixed(2));
            netAmount              = Number(netAmount.toFixed(2));
            finalNetAmount         = Number(finalNetAmount.toFixed(2));

            $('#addPurchaseForm').append(`
                <input type="hidden" name="items[${item.index}][otherChargesPercentage]" value="${otherChargesPercentage}">
                <input type="hidden" name="items[${item.index}][otherChargesAmount]"     value="${otherChargesAmount}">
                <input type="hidden" name="items[${item.index}][gstAmount]"              value="${gstAmount}">
                <input type="hidden" name="items[${item.index}][netAmount]"              value="${netAmount}">
                <input type="hidden" name="items[${item.index}][finalNetAmount]"         value="${finalNetAmount}">
            `);
        });

        // Grand total + rounding
        const newTaxableValue = totalPurchasePrice + totalOtherCharges;
        const grandTotal      = newTaxableValue + totalGstAmount;
        const roundedTotal    = Math.round(grandTotal);
        const roundOffAmount  = Number((roundedTotal - grandTotal).toFixed(2));

        let cgstAmount = 0, sgstAmount = 0, igstAmount = 0;
        if (isSameState && totalGstAmount > 0) {
            cgstAmount = totalGstAmount / 2;
            sgstAmount = totalGstAmount / 2;
        } else if (totalGstAmount > 0) {
            igstAmount = totalGstAmount;
        }

        // UI
        $('#totalQuantity').text(totalQty);
        $('#totalAmount').text(totalPurchasePrice.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
        $('#roundAmount').val(roundOffAmount.toFixed(2));

        $('#totalValue').val(totalPurchasePrice.toFixed(2));
        $('#freightInsuranceOther').val(freightInsuranceOther.toFixed(2));
        $('#newTaxbleValue').val(newTaxableValue.toFixed(2));
        $('#gstAmount').val(totalGstAmount.toFixed(2));
        $('#cgstAmount').val(cgstAmount.toFixed(2));
        $('#sgstAmount').val(sgstAmount.toFixed(2));
        $('#igstAmount').val(igstAmount.toFixed(2));
        $('#actualGroundTotal').val(grandTotal.toFixed(2));
        $('#groundTotal').val(roundedTotal);

        const fmt = n => '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2 });
        $('#rhs_totalValue').text(fmt(totalPurchasePrice));
        $('#rhs_freightInsuranceOther').text(fmt(freightInsuranceOther));
        $('#rhs_newTaxableValue').text(fmt(newTaxableValue));
        $('#rhs_gstAmount').text(fmt(totalGstAmount));
        $('#rhs_cgstAmount').text(fmt(cgstAmount));
        $('#rhs_sgstAmount').text(fmt(sgstAmount));
        $('#rhs_igstAmount').text(fmt(igstAmount));
        $('#rhs_grandTotal').text(fmt(roundedTotal));

        // GST row visibility
        if (totalGstAmount <= 0.001) {
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
        } else if (igstAmount > 0.001) {
            $('#row_igst').removeClass('hidden');
            $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
        } else {
            $('#row_igst').addClass('hidden');
            $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    // FORM VALIDATE + SUBMIT (UPDATE)
    // ─────────────────────────────────────────────────────────────────────
    $('#addPurchaseForm').validate({
        rules: {
            purchaseDate:   { required: true },
            purchaseBillNo: { required: true },
            dueDate:        { required: function () { return TERMS === 'Credit'; } }
        },
        messages: {
            purchaseDate:   { required: 'Please select purchase date' },
            purchaseBillNo: { required: 'Please enter purchase bill no' },
            dueDate:        { required: 'Please select due date' }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id     = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) { target.removeClass('d-none').html(error.text()); }
            else { error.insertAfter(element); }
        },
        highlight: function (el) {
            $(el).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            const hasItems = $('#purchaseDetailsTable tbody tr').not(':has(td[colspan="10"])').length > 0;
            if (!hasItems) {
                toastr.error('Please add at least one item before saving.');
                return;
            }

            // disabled fields (terms, party, etc.) submit nahi hote, backend purchase record se leta hai
            const fd = new FormData(form);

            $.ajax({
                url: "{{ route('employee.workshopmanager.spare-part-purchase.update') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function (res) {
                    window.toastr?.success(res.message || 'Purchase updated');
                    window.location.href = "{{ route('employee.workshopmanager.purchase-spare-part-register') }}";
                },
                error: function (xhr) {
                    let msg = 'Error updating purchase';
                    if (xhr.responseJSON) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function (k) {
                                const el = $(`[name="${k}"]`);
                                const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${el.attr('id') || k}-error`);
                                    if (target.length) { target.removeClass('d-none').text(errMsg); }
                                    else { $(`<span class="text-danger small">${errMsg}</span>`).insertAfter(el); }
                                }
                            });
                        }
                        msg = xhr.responseJSON.message || msg;
                    }
                    window.toastr.error(msg);
                },
                complete: function () { $('#addPurchaseSubmit').prop('disabled', false); }
            });
        }
    });

    // ─────────────────────────────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────────────────────────────
    function buildTableRow(index, itemName, itemCode, HSNCode, unit, serialNo, qty, rate, gstPct, netAmt) {
        return `<tr data-index="${index}">
                    <td>${itemName}</td>
                    <td>${itemCode}</td>
                    <td>${HSNCode}</td>
                    <td>${unit}</td>
                    <td>${$('<div>').text(serialNo || '').html()}</td>
                    <td class="text-center">${qty}</td>
                    <td class="text-end">${Number(parseFloat(rate).toFixed(2))}</td>
                    <td class="text-center">${gstPct}%</td>
                    <td class="text-end">${Number(parseFloat(netAmt).toFixed(2))}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning btn-edit-po-item me-1" title="Edit"><i class="fa-solid fa-edit"></i></button>
                        <button type="button" class="btn btn-sm btn-danger btn-remove-item"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>`;
    }

    function addHidden(name, value) {
        $('<input type="hidden">').attr({ name: name, value: value ?? '' }).appendTo('#addPurchaseForm');
    }

    // naya item: purchasedetailsId nahi bhejte, backend ise create karega
    function appendHiddenFields(index, itemId, orderDetailId, serialNo, qty, rate, gstPct) {
        addHidden(`items[${index}][sparepartitemId]`, itemId);
        addHidden(`items[${index}][sparepartpurchaseorderdetailsId]`, orderDetailId || '');
        addHidden(`items[${index}][serialNo]`, serialNo || '');
        addHidden(`items[${index}][quantity]`, qty);
        addHidden(`items[${index}][purchasePrice]`, rate);
        addHidden(`items[${index}][gstPercent]`, gstPct);
    }

    function resetFormInputs() {
        $('#sparepartitemId, #orderDetailId, #selectedItemName, #itemCode, #HSNCode, #unit, #gstPercent, #purchasePrice, #quantity, #netAmount, #serialNumber').val('');
        $('#m_itemCode, #m_HSNCode, #m_unit, #m_gstPercent, #m_purchasePrice, #m_quantity, #m_serialNumber').val('');
        $('#itemData, #m_itemData').val('').trigger('change.select2');
        $('.pending-info').text('');
        setSerialUI(false);
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        $('#addPurchaseForm').removeData('editingIndex');
    }

    // page load pe totals calculate (existing rows ke hidden fields se)
    updateTotals();

}); // end ready
</script>
@endpush