@extends('layouts.app')
@section('title', 'Sales Bill')

@php
    $encryptedGroupId = Crypt::encryptString(34);
@endphp
@section('content')
<style>
    .hidden {
        display: none !important;
    }
    #backBtn {
        position: fixed;
        top: 80px;
        right: 30px;
        z-index: 1050;
    }
    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6);
        transition: all 0.2s ease;
    }
    .highlight-edit-row td {
        background-color: inherit !important;
    }
    @media (max-width: 767px) {
        .filter-row { display: none !important; }
        .custom-table-container { height: 300px !important; }
    }
    .mobile-add-card { display: none; }
    @media (max-width: 767px) {
        .mobile-add-card { display: block; }
    }
    .pt-stat { border-radius:10px; padding:10px 14px; border:1px solid transparent; height:100%; }
    .pt-stat .lbl { font-size:12px; font-weight:600; }
    .pt-stat .val { font-size:19px; font-weight:800; }
    .pt-blue   { background:#e8f0fe; color:#1d4ed8; border-color:#c7d8fb; }
    .pt-green  { background:#e7f8ee; color:#15803d; border-color:#bfe9cf; }
    .pt-purple { background:#f1ebff; color:#6d28d9; border-color:#dccffb; }
    .pt-orange { background:#fff4e5; color:#c2410c; border-color:#fcd9a8; }
    .pt-box { border:1px solid #cfd8e6; border-radius:10px; padding:14px; background:#fbfcfe; margin-top:14px; }
    .pt-title { font-size:12px; font-weight:700; text-transform:uppercase; color:#7a8699; margin-bottom:10px; }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Sales Bill</div>
            <a href="{{ route('spare-part.sales-register') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('spare-part.sales-register') }}"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="addPurchaseForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-md-12">
                    <label class="form-label fw-bold">Sale Type</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="saleType" id="saleTypeB2C" value="B2C" checked>
                            <label class="form-check-label" for="typeB2C">B2C</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="saleType" id="saleTypeB2B" value="B2B">
                            <label class="form-check-label" for="typeB2B">B2B</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="saleType" id="saleTypeB2B" value="Branch">
                            <label class="form-check-label" for="typeB2B">Branch</label>
                        </div>
                    </div>
                    <div id="add-type-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date" id="date" name="date">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Terms -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Terms</label>
                    <select class="form-select" id="terms" name="terms">
                        <option value="Credit">Credit</option>
                        <option value="Cash">Cash</option>
                        <option value="Bank">Bank</option>
                    </select>
                    <div id="add-terms-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Account (Cash/Bank) -->
                <div class="col-lg-2 col-md-4 col-sm-6" id="accountDiv" style="display: none;">
                    <label class="form-label fw-bold">Select Account</label>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select" name="accountId" id="accountId">
                                <option value="">Select Account</option>
                            </select>
                        </div>
                        <div class="col-2 d-flex">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="bankBtn"
                                data-bs-toggle="modal" data-bs-target="#add-bank-details">
                                <i class="fa-solid fa-building-columns"></i>
                            </button>
                        </div>
                    </div>
                    <div id="add-accountId-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Party Name (B2C / B2B) -->
                <div class="col-lg-4 col-md-6 col-sm-12" id="partyDiv">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">Party Name</label>
                        <label class="form-label fw-bold mb-0 text-end text-red" id="balanceLabel"></label>
                    </div>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select select2" name="useraccountId" id="useraccountId">
                                <option value="" data-left="Account Name" data-right="Balance">Select</option>
                            </select>
                        </div>
                        <div class="col-2 d-flex">
                            <button type="button" class="btn btn-outline-secondary" id="add-party-btn"
                                data-bs-toggle="modal" data-bs-target="#create-account">+</button>
                        </div>
                    </div>
                    <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Branch (sirf Branch sale type par) -->
                <div class="col-lg-4 col-md-6 col-sm-12" id="branchDiv" style="display:none;">
                    <label class="form-label fw-bold mb-2">Branch</label>
                    <select class="form-select select2" name="branchId" id="branchId">
                        <option value="">Select Branch</option>
                        @foreach($branchList as $b)
                            <option value="{{ $b['id'] }}" data-useraccount="{{ $b['useraccountId'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                    <div id="add-branchId-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Invoice No.</label>
                    <input type="text" class="form-control" placeholder="Enter invoice No" name="invoiceNo" id="invoiceNo"
                        value="{{ $invoiceNo ?? '' }}" readonly>
                    <div id="add-invoiceNo-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Due Date -->
                <div class="col-lg-2 col-md-4 col-sm-6" id="dueDateDiv">
                    <label class="form-label fw-bold">Due Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date"
                            name="dueDate" id="dueDate">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-dueDate-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Narration -->
                <div class="col-lg-10 col-md-10 col-sm-12" id="narrationDiv">
                    <label class="form-label fw-bold">Narration</label>
                    <input type="text" class="form-control" name="narration" id="narration"
                        placeholder="Enter Narration">
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Barcode</label>
                    <input type="text" class="form-control" placeholder="Enter Barcode" name="barcode" id="barcode">
                    <div id="add-barcode-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="card-body p-0 purchase-entry">

                <!-- MOBILE ONLY: Add Spare Part Card -->
                <div class="mobile-add-card card p-3 mb-3 border">
                    <h6 class="fw-bold mb-3"><i class="fas fa-tools me-2"></i>Add Spare Part</h6>

                    <div class="mb-2">
                        <label class="form-label fw-bold">Item</label>
                        <button type="button"
                            class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1"
                            data-bs-toggle="modal" data-bs-target="#vehicleModal">
                            <i class="fas fa-plus"></i> Add Item
                        </button>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Item Name</label>
                        <input type="text" class="form-control" id="m_itemName" readonly placeholder="Item Name">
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
                    <div class="mb-2">
                        <label class="form-label fw-bold">Item Type</label>
                        <select class="form-select" id="m_itemType">
                            <option value="Paid">Paid</option>
                            <option value="Free">Free</option>
                            <option value="Warranty">Warranty</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Quantity</label>
                        <input type="text" class="form-control" id="m_quantity" placeholder="Enter Quantity">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Rate Per</label>
                        <input type="text" class="form-control" id="m_salesPrice" placeholder="Enter Rate">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">GST %</label>
                        <input type="text" class="form-control" id="m_gstPercent" readonly placeholder="GST %">
                    </div>

                    <button type="button" class="btn btn-success w-100" id="addPurchaseItemMobile">
                        <i class="fa-solid fa-check me-1"></i> Add Spare Part
                    </button>
                </div>
                <!-- END MOBILE ONLY -->

                <div class="table-responsive custom-table-container" style="height: 400px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsTable">
                        <thead class="custom-thead">
                            <!-- Row 1: Labels -->
                            <tr>
                                <th style="min-width:180px;">Item</th>
                                <th style="min-width:130px;">Item Code</th>
                                <th style="min-width:120px;">HSN Code</th>
                                <th style="min-width:100px;">Unit</th>
                                <th style="min-width:150px;">Item Type</th>
                                <th style="width:80px;">Qty</th>
                                <th style="min-width:130px;">Rate Per</th>
                                <th style="width:80px;">GST %</th>
                                <th style="min-width:130px;">Net Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                            <!-- Row 2: Input Fields -->
                            <tr class="filter-row verticalAlignTop">
                                <td class="verticalAlignTop">
                                    <button type="button"
                                        class="btn btn-outline-secondary text-center justify-content-center btn-md w-100 d-flex align-items-center gap-1"
                                        data-bs-toggle="modal" data-bs-target="#vehicleModal">
                                        <i class="fas fa-plus"></i> Add
                                    </button>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Item Code" id="itemCode" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="hidden" id="sparepartitemId">
                                    <input type="hidden" id="selectedItemName">
                                    <input type="hidden" id="itemSalesPrice">
                                    <input type="hidden" id="itemBranchPrice">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="HSN Code" id="HSNCode" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Unit" id="unit" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <select class="form-select form-select-sm" name="itemType" id="itemType">
                                        <option value="Paid">Paid</option>
                                        <option value="Free">Free</option>
                                        <option value="Warranty">Warranty</option>
                                    </select>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Qty" id="quantity">
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Enter Rate" id="salesPrice">
                                    <div id="add-salesPrice-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="GST %" id="gstPercent" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Net Amount" id="netAmount" readonly>
                                </td>
                                <td class="text-center verticalAlignTop">
                                    <button type="button" class="btn btn-success btn-sm" id="addPurchaseItem">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    <img src="{{ asset('assets/img/not_found.png') }}">
                                </td>
                            </tr>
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
                                <label class="form-label fw-bold">Other Charge</label>
                                <input type="text" class="form-control" name="otherCharge" id="otherCharge"
                                    placeholder="Enter Other Charge">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Discount</label>
                                <input type="text" class="form-control" name="discount" id="discount"
                                    placeholder="Enter Discount">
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
                                <span class="fw-bold me-auto">Other Charge</span>
                                <span id="rhs_freightInsuranceOther" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">New Taxable Value</span>
                                <span id="rhs_newTaxableValue" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Discount</span>
                                <span id="rhs_discount" class="fw-bold text-danger">- ₹ 0.00</span>
                            </div>
                            <!-- GST (intra-state) -->
                            <div id="row_gst_total" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">GST Amount</span>
                                <span id="rhs_gstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <!-- CGST -->
                            <div id="row_cgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">CGST Amount</span>
                                <span id="rhs_cgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <!-- SGST -->
                            <div id="row_sgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">SGST Amount</span>
                                <span id="rhs_sgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <!-- IGST (inter-state) -->
                            <div id="row_igst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">IGST Amount</span>
                                <span id="rhs_igstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                        </div>

                        <!-- Grand Total -->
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
                    <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Save</button>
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
        </form>
    </div>

    <!-- Vehicle/Item Selection Modal -->
    <div class="modal fade" id="vehicleModal" tabindex="-1" aria-labelledby="vehicleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold" id="vehicleModalLabel">
                        <i class="fas fa-tools me-2"></i> Spare Part Items
                    </h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 1.3rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 d-flex justify-content-start">
                        <div class="position-relative" style="max-width: 300px; width: 100%;">
                            <input type="text" id="itemSearch" class="form-control form-control-sm ps-5 py-2"
                                placeholder="Search...">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        </div>
                        <button class="btn btn-sm btn-secondary px-3 ms-2"
                            data-bs-toggle="modal" data-bs-target="#add-item">+</button>
                    </div>
                    <div class="table-responsive" style="max-height: 650px; overflow-y: auto; border: 1px solid #dee2e6;">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th style="width: 10%;">#</th>
                                    <th>Item Name</th>
                                    <th>Item Code No</th>
                                    <th>HSN Code</th>
                                    <th>Part Type</th>
                                    <th>Brand Name</th>
                                    <th>Unit</th>
                                    <th>Tax Slab</th>
                                    <th>Purchase Price</th>
                                    <th>Retail Price</th>
                                    <th>Branch Price</th>
                                </tr>
                            </thead>
                            <tbody id="itemTableBody">
                                <tr>
                                    <td colspan="11" class="text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bank Details Modal -->
<div class="modal fade" id="add-bank-details">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Bank Details</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addBankReceiptForm" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="me-3 fw-bold">Mode:</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="NEFT">
                                    <label class="form-check-label">NEFT</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="RTGS">
                                    <label class="form-check-label">RTGS</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="IMPS">
                                    <label class="form-check-label">IMPS</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="CHEQUE">
                                    <label class="form-check-label">CHEQUE</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="UPI" checked>
                                    <label class="form-check-label">UPI</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="CARD">
                                    <label class="form-check-label">CARD</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeNoDiv">
                            <label class="form-label">Cheque No.</label>
                            <input type="text" class="form-control" name="chequeNo" id="chequeNo"
                                placeholder="Enter Cheque No">
                            <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeDateDiv">
                            <label class="form-label">Cheque Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate"
                                    placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeClearDateDiv">
                            <label class="form-label">Cheque Clear Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="chequeClearDate"
                                    id="chequeClearDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Narration</label>
                            <input type="text" class="form-control" name="bankNarration" id="bankNarration"
                                placeholder="Enter Narration">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Add Bank Details</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Create Account Modal -->
<div class="modal fade" id="create-account">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Create Account</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addCreateAccountForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Account Name</label>
                            <input type="text" class="form-control dark-border"
                                placeholder="Enter Account Name" name="accountName" id="accountName">
                            <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Mobile</label>
                            <input type="text" class="form-control dark-border"
                                placeholder="Mobile" name="mobileNo" id="mobileNo">
                            <div id="add-mobileNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label fw-bold">Group</label>
                            <select class="form-select dark-border select2" name="groupId" id="createAccGroupId">
                                <option value="">Select Group</option>
                                <option value="31">Sundry Debtors</option>
                                <option value="35">Customer</option>
                            </select>
                            <div id="add-createAccGroupId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label fw-bold">Opening Balance</label>
                            <input type="text" class="form-control dark-border"
                                placeholder="0.00" name="openingBalance" id="openingBalance" value="0">
                            <div id="add-openingBalance-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dr./Cr.</label>
                            <select class="form-select dark-border" name="drORCr" id="drORCr">
                                <option value="CR">CR</option>
                                <option value="DR">DR</option>
                            </select>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Country</label>
                            <select class="form-select dark-border select2" id="countryId" name="countryId">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}"
                                        @if(old('countryId', '101') == $country->id) selected @endif>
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
                            <label class="form-label fw-bold">State Code</label>
                            <input type="text" class="form-control dark-border"
                                placeholder="24" id="stateCode" readonly>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">District</label>
                            <select class="form-select dark-border select2" name="districtId" id="districtId">
                                <option value="">Select District</option>
                            </select>
                            <div id="add-districtId-error" class="invalid-feedback d-none"></div>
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
                            <input type="text" class="form-control dark-border"
                                placeholder="Enter Address" name="address1" id="address1">
                            <div id="add-address1-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Type</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="type" id="typeB2C" value="B2C" checked>
                                    <label class="form-check-label" for="typeB2C">B2C</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="type" id="typeB2B" value="B2B">
                                    <label class="form-check-label" for="typeB2B">B2B</label>
                                </div>
                            </div>
                            <div id="add-type-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6 col-sm-12 d-none" id="gstNoWrapper">
                            <label class="form-label fw-bold">GST No.</label>
                            <div class="input-group">
                                <input type="text" class="form-control dark-border"
                                    placeholder="GST Number" name="GSTNo" id="GSTNo">
                                <button type="button" class="btn btn-outline-success">Verify</button>
                            </div>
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

    // ── Set today's date ──────────────────────────────────────────────────
    const d = new Date();
    const today = [
        String(d.getDate()).padStart(2, '0'),
        String(d.getMonth() + 1).padStart(2, '0'),
        d.getFullYear()
    ].join('-');
    $('#date').val(today);

    // ── State tracker ─────────────────────────────────────────────────────
    let itemCounter  = 0;
    let isSameState  = true; // default: intra-state GST

    // ─────────────────────────────────────────────────────────────────────
    // TERMS CHANGE
    // ─────────────────────────────────────────────────────────────────────
    $('#terms').on('change', function () {
        const terms = $(this).val();
        if (terms === 'Cash') {
            $('#dueDateDiv').hide();
            $('#bankBtn').hide();
            $('#accountDiv').show();
            getAccount('CASH');
        } else if (terms === 'Bank') {
            $('#dueDateDiv').hide();
            $('#bankBtn').show();
            $('#accountDiv').show();
            getAccount('BANK');
        } else {
            // Credit
            $('#dueDateDiv').show();
            $('#bankBtn').hide();
            $('#accountDiv').hide();
        }
    });

    // ─────────────────────────────────────────────────────────────────────
    // BANK MODAL – cheque fields toggle
    // ─────────────────────────────────────────────────────────────────────
    $('input[name="mode"]').on('change', function () {
        const isCheque = $(this).val() === 'CHEQUE';
        $('#chequeNoDiv, #chequeDateDiv, #chequeClearDateDiv').toggleClass('d-none', !isCheque);
    });


    // ─────────────────────────────────────────────────────────────────────
    // ACCOUNT LOADER
    // ─────────────────────────────────────────────────────────────────────
    function getAccount(paymentMode) {
        const groupId = (paymentMode === 'BANK') ? 1 : 4;
        $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
            .done(function (list) {
                const $sel = $('#accountId').empty().append('<option value="">Select Account</option>');
                (list || []).forEach(function (c) {
                    $sel.append(`<option value="${c.id}">${c.accountName}</option>`);
                });
            })
            .fail(function () { toastr.error('Failed to load account'); });
    }

    // ─────────────────────────────────────────────────────────────────────
    // SUPPLIER LIST
    // ─────────────────────────────────────────────────────────────────────
    function getSupplierAccount() {
        const type = getSaleType();
        if (type === 'Branch') return;   // branch me party list nahi chahiye

        $.ajax({
            url: "{{ route('create-account.sales-list') }}",
            method: 'GET',
            data: { type: type },          // B2C / B2B
            dataType: 'json'
        }).done(function (accounts) {
            let html = '<option value="">Select party</option>';
            accounts.forEach(function (ac) {
                const balance = indian(ac.currentBalance);
                html += `<option value="${ac.id}"
                            data-left="${ac.accountName}"
                            data-right="${balance} ${ac.currentDrOrCr}">
                            ${ac.accountName}
                        </option>`;
            });
            $('#useraccountId').html(html).trigger('change.select2');
        }).fail(function () {
            $('#useraccountId').html('<option value="">Select party</option>').trigger('change.select2');
        });
    }
    getSupplierAccount();

    // ─────────────────────────────────────────────────────────────────────
    // PARTY SELECT → check same-state & update totals
    // ─────────────────────────────────────────────────────────────────────
    function checkStateAndUpdate(accountId) {
        if (!accountId) {
            isSameState = true;
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
            updateTotals();
            return;
        }
        $.ajax({
            url: `/user-create-account/chcckState/${accountId}`,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                isSameState = (res && res.sameState !== undefined) ? !!res.sameState : true;
                toggleGSTRows();
                updateTotals();
            },
            error: function () {
                isSameState = true;
                toggleGSTRows();
                updateTotals();
            }
        });
    }

    $('#useraccountId').on('change', function () {
        const $opt = $(this).find(':selected');
        const balance = $opt.data('right');
        $('#balanceLabel').html(
            (balance !== undefined && balance !== null && balance !== '')
                ? '<span style="color:#003399">Balance : </span>' + balance
                : ''
        );
        checkStateAndUpdate($(this).val());
    });

    $('#branchId').on('change', function () {
        $('#balanceLabel').html('');
        checkStateAndUpdate($(this).find(':selected').data('useraccount'));
    });

    $('#branchId').select2({ width: '100%' });

    function toggleGSTRows() {
        if (isSameState) {
            $('#row_igst').addClass('hidden');
            $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
        } else {
            $('#row_igst').removeClass('hidden');
            $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
        }
    }

    // Select2 for party
    $('#useraccountId').select2({
        width: '100%',
        escapeMarkup: function (m) { return m; },
        templateResult: function (data) {
            if (!data.id) return data.text;
            const $el = $(data.element);
            const left  = $el.data('left') || data.text;
            let   right = $el.data('right');
            right = (right === null || right === undefined || right === '') ? '' : String(right);
            return `<div style="display:flex;justify-content:space-between;gap:8px;">
                        <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:70%;">${left}</span>
                        <small style="margin-left:auto;white-space:nowrap;">${right}</small>
                    </div>`;
        },
        templateSelection: function (data) {
            if (!data.id) return data.text;
            return $(data.element).data('left') || data.text;
        }
    });

    // B2C / B2B ke according GST field show/hide
    function toggleGSTField() {
        const selectedType = $('input[name="type"]:checked').val();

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
    $('input[name="type"]').on('change', function () {
        toggleGSTField();
    });

    // ── SALE TYPE helpers ─────────────────────────────────────────────
    function getSaleType() {
        return $('input[name="saleType"]:checked').val() || 'B2C';
    }

    function hasItemsInTable() {
        return $('#purchaseDetailsTable tbody tr[data-index]').length > 0;
    }

    // B2C => salesPrice, B2B => branchPrice
    function applyRateBySaleType() {
        if (!$('#sparepartitemId').val()) return;

        const sp = parseFloat($('#itemSalesPrice').val())  || 0;
        const bp = parseFloat($('#itemBranchPrice').val()) || 0;
        const rate = (getSaleType() === 'Branch') ? bp : sp;   // B2C & B2B => salesPrice

        $('#salesPrice').val(rate).trigger('input');
        $('#m_salesPrice').val(rate);
    }

    // Table me item ho to saleType change block karo
    $('input[name="saleType"]').on('click', function (e) {
        const clickedVal = $(this).val();
        const currentVal = $(this).data('prev') || 'B2C';

        if (clickedVal !== currentVal && hasItemsInTable()) {
            e.preventDefault();
            toastr.error('Sale Type cannot be changed while items are in the table. Remove all items first.');
            return false;
        }
    });

    // Change successful hone par rate update + previous value yaad rakho
    function toggleSaleTypeUI() {
        const type = getSaleType();

        if (type === 'Branch') {
            $('#partyDiv').hide();
            $('#branchDiv').show();
            $('#useraccountId').val('').trigger('change.select2');
        } else {
            $('#branchDiv').hide();
            $('#partyDiv').show();
            $('#branchId').val('').trigger('change.select2');
        }

        $('#balanceLabel').html('');
        isSameState = true;
        toggleGSTRows();
        updateTotals();

        if (type !== 'Branch') {
            getSupplierAccount();           // B2C / B2B ke type ke customers load
        }
    }

    $('input[name="saleType"]').on('change', function () {
        $('input[name="saleType"]').data('prev', $(this).val());
        toggleSaleTypeUI();
        applyRateBySaleType();
    });
    $('input[name="saleType"]').data('prev', getSaleType());

    // ─────────────────────────────────────────────────────────────────────
    // LOAD ITEM TABLE (modal)
    // ─────────────────────────────────────────────────────────────────────
    loadItemTable();

    function loadItemTable() {
        $.ajax({
            url: "{{ route('spare-part-item-get') }}",
            type: 'GET',
            success: function (items) {
                if (!items.length) {
                    $('#itemTableBody').html('<tr><td colspan="11" class="text-center text-muted">No items found</td></tr>');
                    return;
                }
                let html = '';
                items.forEach(function (item) {
                    html += `<tr class="itemRow"
                                data-id="${item.id}"
                                data-itemname="${item.itemName}"
                                data-codeno="${item.codeNo}"
                                data-hsncode="${item.HSNCode || ''}"
                                data-unit="${item.unit}"
                                data-taxslab="${item.taxSlab}"
                                data-salesprice="${item.salesPrice}"
                                data-branchprice="${item.branchPrice}">
                                <td>
                                    <button type="button" class="btn btn-success btn-sm selectItemBtn">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </td>
                                <td>${item.itemName}</td>
                                <td>${item.codeNo}</td>
                                <td>${item.HSNCode || ''}</td>
                                <td>${item.partTypeName || ''}</td>
                                <td>${item.brandName || ''}</td>
                                <td>${item.unit}</td>
                                <td>${item.taxSlab}</td>
                                <td>${item.purchesePrice}</td>
                                <td>${item.salesPrice}</td>
                                <td>${item.branchPrice}</td>
                              </tr>`;
                });
                $('#itemTableBody').html(html);
            }
        });
    }

    // Reload table after new item added
    $('#addItemForm').on('submit-success', function () {
        loadItemTable();
    });

    $('#addPurchaseItemMobile').on('click', function () {
        $('#quantity').val($('#m_quantity').val());
        $('#salesPrice').val($('#m_salesPrice').val());
        $('#quantity').trigger('input');
        $('#addPurchaseItem').trigger('click');
    });

    // ─────────────────────────────────────────────────────────────────────
    // ITEM SEARCH (modal)
    // ─────────────────────────────────────────────────────────────────────
    $('#itemSearch').on('keyup', function () {
        const term = this.value.toLowerCase();
        $('#itemTableBody tr').each(function () {
            const text = Array.from($(this).find('td').slice(1))
                .map(td => td.textContent.toLowerCase()).join(' ');
            $(this).toggle(text.includes(term));
        });
    });

    // ─────────────────────────────────────────────────────────────────────
    // SELECT ITEM FROM MODAL
    // ─────────────────────────────────────────────────────────────────────
    $(document).on('click', '.selectItemBtn', function () {
        const $row = $(this).closest('.itemRow');

        const itemId       = $row.data('id');
        const itemName     = $row.data('itemname');
        const codeNo       = $row.data('codeno');
        const HSNCode      = $row.data('hsncode');
        const unit         = $row.data('unit');
        const gstPercent   = $row.data('taxslab');
        const salesPrice = $row.data('salesprice');
        const branchPrice = $row.data('branchprice');

        // Desktop fields
        $('#sparepartitemId').val(itemId);
        $('#selectedItemName').val(itemName);
        $('#itemCode').val(codeNo);
        $('#HSNCode').val(HSNCode);
        $('#unit').val(unit);
        $('#gstPercent').val(gstPercent);
        $('#quantity').val('');
        $('#netAmount').val('');

        // Mobile fields
        $('#m_itemName').val(itemName);
        $('#m_itemCode').val(codeNo);
        $('#m_HSNCode').val(HSNCode);
        $('#m_unit').val(unit);
        $('#m_gstPercent').val(gstPercent);
        $('#m_quantity').val('');

        $('#itemSalesPrice').val(salesPrice);
        $('#itemBranchPrice').val(branchPrice);
        applyRateBySaleType();

        $('#vehicleModal').modal('hide');
    });

    // ─────────────────────────────────────────────────────────────────────
    // BARCODE SCAN / ENTER → fetch item and populate fields (same as modal select)
    // ─────────────────────────────────────────────────────────────────────
    $('#barcode').on('keypress', function (e) {
        if (e.which === 13) { // Enter key (scanner bhi Enter bhejta hai scan ke baad)
            e.preventDefault();
            fetchItemByBarcode();
        }
    });

    // Agar scanner Enter na bheje, to blur par bhi try kar lo
    $('#barcode').on('blur', function () {
        if ($(this).val().trim() !== '') {
            fetchItemByBarcode();
        }
    });

    function fetchItemByBarcode() {
        const barcode = $('#barcode').val().trim();
        if (!barcode) return;

        $.ajax({
            url: "{{ url('spare-part-item/get-by-barcode') }}/" + encodeURIComponent(barcode),
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                const item = res.data;
                if (!item) {
                    toastr.error('No item found for this barcode.');
                    $('#barcode').val('').focus();
                    return;
                }
                populateItemFields(item);
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.error || 'No item found for this barcode.';
                toastr.error(msg);
                $('#barcode').val('').focus();
            }
        });
    }

    /** Common function: item data se desktop + mobile fields fill karo (modal-select jaisa) */
    function populateItemFields(item) {
        // getItemByBarcode controller HSNCode nahi bhejta abhi, taxSlab/salesPrice bhi nahi bhejta.
        // Isliye fallback ke liye getItems se already loaded #itemTableBody se match kar lete hain
        const $matchedRow = $(`#itemTableBody tr[data-id="${item.id}"]`);

        const itemId     = item.id;
        const itemName   = item.itemName;
        const codeNo     = item.codeNo;
        const HSNCode    = $matchedRow.data('hsncode')   ?? item.HSNCode ?? '';
        const unit       = $matchedRow.data('unit')      ?? item.unit ?? '';
        const gstPercent = $matchedRow.data('taxslab')   ?? item.taxSlab ?? 0;
        const salesPrice  = $matchedRow.data('salesprice')  ?? item.salesPrice  ?? 0;
        const branchPrice = $matchedRow.data('branchprice') ?? item.branchPrice ?? 0;

        // Desktop fields
        $('#sparepartitemId').val(itemId);
        $('#selectedItemName').val(itemName);
        $('#itemCode').val(codeNo);
        $('#HSNCode').val(HSNCode);
        $('#unit').val(unit);
        $('#gstPercent').val(gstPercent);
        $('#quantity').val('');
        $('#netAmount').val('');

        // Mobile fields
        $('#m_itemName').val(itemName);
        $('#m_itemCode').val(codeNo);
        $('#m_HSNCode').val(HSNCode);
        $('#m_unit').val(unit);
        $('#m_gstPercent').val(gstPercent);
        $('#m_quantity').val('');

        $('#itemSalesPrice').val(salesPrice);
        $('#itemBranchPrice').val(branchPrice);
        applyRateBySaleType();

        toastr.success('Item found: ' + itemName);

        // Barcode field clear karke Qty field par focus le jao (scanner workflow ke liye)
        $('#barcode').val('');
        $('#quantity').focus();
    }

    $('#itemType').on('change', function () { $('#m_itemType').val($(this).val()); });
    $('#m_itemType').on('change', function () { $('#itemType').val($(this).val()); });

    // ─────────────────────────────────────────────────────────────────────
    // QUANTITY / RATE → calculate net amount
    // ─────────────────────────────────────────────────────────────────────
    $('#quantity, #salesPrice').on('input change', function () {
        const qty   = parseFloat($('#quantity').val()) || 0;
        const rate  = parseFloat($('#salesPrice').val()) || 0;

        if ($('#sparepartitemId').val() && qty > 0 && rate > 0) {
            $('#netAmount').val((qty * rate).toFixed(2));
        } else {
            $('#netAmount').val('');
        }

        // Sync to mobile
        if (this.id === 'quantity') $('#m_quantity').val($(this).val());
        if (this.id === 'salesPrice') $('#m_salesPrice').val($(this).val());
    });

    // Mobile → trigger desktop add
    $('#addPurchaseItemMobile').on('click', function () {
        $('#itemType').val($('#m_itemType').val());
        $('#quantity').val($('#m_quantity').val()).trigger('input');
        $('#addPurchaseItem').trigger('click');
    });

    // ─────────────────────────────────────────────────────────────────────
    // ADD ITEM BUTTON
    // ─────────────────────────────────────────────────────────────────────
    $('#addPurchaseItem').on('click', function () {
        const itemId      = $('#sparepartitemId').val();
        const itemName    = $('#selectedItemName').val() || 'Unknown Item';
        const itemCode    = $('#itemCode').val();
        const HSNCode     = $('#HSNCode').val();
        const unit        = $('#unit').val();
        const itemType    = $('#itemType').val() || 'Paid';
        const quantity    = parseFloat($('#quantity').val()) || 0;
        const salesPrice  = parseFloat($('#salesPrice').val()) || 0;
        const gstPercent  = parseFloat($('#gstPercent').val()) || 0;

        if (!itemId)         { toastr.error('Please select an item from the list'); return; }
        if (quantity <= 0)   { toastr.error('Please enter a valid quantity'); return; }
        if (salesPrice <= 0) { toastr.error('Sales rate is invalid'); return; }

        const editingIndex = $('#addPurchaseForm').data('editingIndex');

        if (editingIndex) {
            // ── EDIT MODE ──
            const $row = $(`#purchaseDetailsTable tbody tr[data-index="${editingIndex}"]`);
            if ($row.length) {
                const netAmount = quantity * salesPrice;

                $row.find('td').eq(4).text(itemType);
                $row.find('td').eq(5).text(quantity);
                $row.find('td').eq(6).text(salesPrice.toFixed(2));
                $row.find('td').eq(7).text(gstPercent + '%');
                $row.find('td').eq(8).text(netAmount.toFixed(2));

                $(`input[name="items[${editingIndex}][itemType]"]`).val(itemType);
                $(`input[name="items[${editingIndex}][quantity]"]`).val(quantity);
                $(`input[name="items[${editingIndex}][salesPrice]"]`).val(salesPrice);
                $(`input[name="items[${editingIndex}][gstPercent]"]`).val(gstPercent);

                toastr.success('Item updated successfully!');
            }
        } else {
            // ── Same item + same itemType already table me hai? ──
            let $existingRow = null;

            $('#purchaseDetailsTable tbody tr').each(function () {
                const idx = $(this).data('index');
                if (idx === undefined) return;

                const existingItemId = $(`input[name="items[${idx}][sparepartitemId]"]`).val();
                const existingType   = $(`input[name="items[${idx}][itemType]"]`).val();

                if (String(existingItemId) === String(itemId) && existingType === itemType) {
                    $existingRow = $(this);
                    return false;
                }
            });

            if ($existingRow) {
                const idx    = $existingRow.data('index');
                const oldQty = parseFloat($(`input[name="items[${idx}][quantity]"]`).val()) || 0;
                const rate   = parseFloat($(`input[name="items[${idx}][salesPrice]"]`).val()) || salesPrice;

                const newQty       = oldQty + quantity;
                const newNetAmount = newQty * rate;

                $existingRow.find('td').eq(5).text(newQty);
                $existingRow.find('td').eq(8).text(newNetAmount.toFixed(2));

                $(`input[name="items[${idx}][quantity]"]`).val(newQty);
                $(`input[name="items[${idx}][netAmount]"]`).val(newNetAmount.toFixed(2));

                $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
                $existingRow.addClass('highlight-edit-row');
                setTimeout(() => $existingRow.removeClass('highlight-edit-row'), 1200);

                toastr.info('Item already added — quantity updated!');
            } else {
                itemCounter++;
                const netAmount = quantity * salesPrice;

                const rowHtml = buildTableRow(itemCounter, itemName, itemCode, HSNCode,
                    unit, itemType, quantity, salesPrice, gstPercent, netAmount, true);

                $('#purchaseDetailsTable tbody tr td[colspan="10"]').parent().remove();
                $('#purchaseDetailsTable tbody').append(rowHtml);

                appendHiddenFields(itemCounter, itemId, itemType, quantity, salesPrice, gstPercent, netAmount);

                toastr.success('Item added successfully!');
            }
        }

        updateTotals();
        resetFormInputs();
    });

    // ─────────────────────────────────────────────────────────────────────
    // EDIT ITEM ROW (PO items or manually added)
    // ─────────────────────────────────────────────────────────────────────
    $(document).on('click', '.btn-edit-po-item', function () {
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');

        const $row    = $(this).closest('tr');
        const index   = $row.data('index');

        $row.addClass('highlight-edit-row');

        // Read from hidden inputs (most reliable)
        const sparepartitemId = $(`input[name="items[${index}][sparepartitemId]"]`).val();
        const qty           = $(`input[name="items[${index}][quantity]"]`).val();
        const itemType = $(`input[name="items[${index}][itemType]"]`).val() || 'Paid';
        const rate          = $(`input[name="items[${index}][salesPrice]"]`).val();
        const gst           = $(`input[name="items[${index}][gstPercent]"]`).val();
        const itemName      = $row.find('td').eq(0).text().trim();
        const itemCode      = $row.find('td').eq(1).text().trim();
        const hsnCode       = $row.find('td').eq(2).text().trim();
        const unitVal       = $row.find('td').eq(3).text().trim();

        // Populate desktop inputs
        $('#sparepartitemId').val(sparepartitemId);
        $('#selectedItemName').val(itemName);
        $('#itemCode').val(itemCode);
        $('#HSNCode').val(hsnCode);
        $('#unit').val(unitVal);
        $('#itemType, #m_itemType').val(itemType);
        $('#quantity').val(qty);
        $('#salesPrice').val(rate);
        $('#gstPercent').val(gst);
        $('#netAmount').val((parseFloat(qty) * parseFloat(rate)).toFixed(2));

        // Mobile
        $('#m_itemName').val(itemName);
        $('#m_itemCode').val(itemCode);
        $('#m_HSNCode').val(hsnCode);
        $('#m_unit').val(unitVal);
        $('#m_quantity').val(qty);
        $('#m_salesPrice').val(rate);
        $('#m_gstPercent').val(gst);

        $('#addPurchaseForm').data('editingIndex', index);
    });

    // ─────────────────────────────────────────────────────────────────────
    // REMOVE ITEM ROW
    // ─────────────────────────────────────────────────────────────────────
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
            customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
            }
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $row.remove();
            $(`#addPurchaseForm input[name^="items[${itemIndex}]"]`).remove();
            updateTotals();

            if ($('#purchaseDetailsTable tbody tr').length === 0) {
                $('#purchaseDetailsTable tbody').html(
                    '<tr><td colspan="10" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>'
                );
            }
        });
    });

    // ─────────────────────────────────────────────────────────────────────
    // FREIGHT / INSURANCE / OTHER CHARGE → update totals
    // ─────────────────────────────────────────────────────────────────────
    $('#otherCharge, #discount').on('input', updateTotals);

    // ─────────────────────────────────────────────────────────────────────
    // UPDATE TOTALS
    // ─────────────────────────────────────────────────────────────────────
    function updateTotals() {
        const otherCharge           = parseFloat($('#otherCharge').val()) || 0;
        const discount               = parseFloat($('#discount').val())    || 0;
        const freightInsuranceOther = otherCharge;

        // Remove old per-item calculated hidden fields
        $('input[name^="items["][name$="][otherChargesPercentage]"],' +
        'input[name^="items["][name$="][otherChargesAmount]"],' +
        'input[name^="items["][name$="][discountAmount]"],' +
        'input[name^="items["][name$="][gstAmount]"],' +
        'input[name^="items["][name$="][netAmount]"],' +
        'input[name^="items["][name$="][finalNetAmount]"]').remove();

        // ── First pass: gather items + total value ──────────────
        const itemsData = [];
        let totalQty           = 0;
        let totalPurchasePrice = 0;

        $('#purchaseDetailsTable tbody tr').each(function () {
            if ($(this).find('td[colspan="10"]').length) return;

            const index     = $(this).data('index');
            const qty       = parseFloat($(`input[name="items[${index}][quantity]"]`).val())    || 0;
            const rate      = parseFloat($(`input[name="items[${index}][salesPrice]"]`).val())   || 0;
            const gstPct    = parseFloat($(`input[name="items[${index}][gstPercent]"]`).val())   || 0;
            const lineTotal = qty * rate;

            totalQty           += qty;
            totalPurchasePrice += lineTotal;

            itemsData.push({ index, qty, rate, lineTotal, gstPct });
        });

        // ── Second pass: proportional freight + discount allocation + GST ──
        let totalOtherCharges = 0;
        let totalDiscount     = 0;
        let totalGstAmount    = 0;

        itemsData.forEach(function (item) {
            let otherChargesPercentage = 0;
            let otherChargesAmount     = 0;
            let discountAmount         = 0;
            let gstAmount              = 0;
            let finalNetAmount         = 0;

            if (totalPurchasePrice > 0) {
                const proportion = item.lineTotal / totalPurchasePrice;

                if (freightInsuranceOther > 0) {
                    otherChargesPercentage = proportion * 100;
                    otherChargesAmount     = freightInsuranceOther * proportion;
                    totalOtherCharges     += otherChargesAmount;
                }
                if (discount > 0) {
                    discountAmount = discount * proportion;
                    totalDiscount += discountAmount;
                }
            }

            // taxable = line total + allocated other charge - allocated discount
            const taxable  = item.lineTotal + otherChargesAmount - discountAmount;
            gstAmount       = (taxable * item.gstPct) / 100;
            finalNetAmount  = taxable + gstAmount;

            totalGstAmount += gstAmount;

            // Round values
            otherChargesPercentage = Number(otherChargesPercentage.toFixed(4));
            otherChargesAmount     = Number(otherChargesAmount.toFixed(2));
            discountAmount         = Number(discountAmount.toFixed(2));
            gstAmount              = Number(gstAmount.toFixed(2));
            const netAmountRounded = Number(taxable.toFixed(2));
            finalNetAmount         = Number(finalNetAmount.toFixed(2));

            $('#addPurchaseForm').append(`
                <input type="hidden" name="items[${item.index}][salesPrice]"             value="${item.rate}">
                <input type="hidden" name="items[${item.index}][otherChargesPercentage]" value="${otherChargesPercentage}">
                <input type="hidden" name="items[${item.index}][otherChargesAmount]"     value="${otherChargesAmount}">
                <input type="hidden" name="items[${item.index}][discountAmount]"         value="${discountAmount}">
                <input type="hidden" name="items[${item.index}][gstAmount]"              value="${gstAmount}">
                <input type="hidden" name="items[${item.index}][netAmount]"              value="${netAmountRounded}">
                <input type="hidden" name="items[${item.index}][finalNetAmount]"         value="${finalNetAmount}">
            `);
        });

        // ── Grand total + rounding ────────────────────────────────
        const newTaxableValue = totalPurchasePrice + totalOtherCharges - totalDiscount;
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

        // ── Update UI ─────────────────────────────────────────────
        $('#totalQuantity').text(totalQty);
        $('#totalAmount').text(totalPurchasePrice.toLocaleString('en-IN', { minimumFractionDigits: 2 }));

        // Hidden submit fields
        $('#totalValue').val(totalPurchasePrice.toFixed(2));
        $('#freightInsuranceOther').val(freightInsuranceOther.toFixed(2));
        $('#newTaxbleValue').val(newTaxableValue.toFixed(2));
        $('#gstAmount').val(totalGstAmount.toFixed(2));
        $('#cgstAmount').val(cgstAmount.toFixed(2));
        $('#sgstAmount').val(sgstAmount.toFixed(2));
        $('#igstAmount').val(igstAmount.toFixed(2));
        $('#actualGroundTotal').val(grandTotal.toFixed(2));
        $('#groundTotal').val(roundedTotal);

        // Total discount ke liye ek hidden field bhi bhej do (agar backend me chahiye)
        if (!$('#totalDiscountAmount').length) {
            $('#addPurchaseForm').append('<input type="hidden" name="totalDiscountAmount" id="totalDiscountAmount">');
        }
        $('#totalDiscountAmount').val(totalDiscount.toFixed(2));

        // RHS display
        const fmt = n => '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2 });
        $('#rhs_totalValue').text(fmt(totalPurchasePrice));
        $('#rhs_freightInsuranceOther').text(fmt(freightInsuranceOther));
        $('#rhs_discount').text('- ' + fmt(totalDiscount));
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
    // FORM VALIDATE + SUBMIT
    // ─────────────────────────────────────────────────────────────────────
    $('#addPurchaseForm').validate({
        rules: {
            date:            { required: true },
            purchaseDate:    { required: true },
            terms:           { required: true },
            useraccountId:   { required: true },
            branchId:      { required: function () { return getSaleType() === 'Branch'; } },
            dueDate:         { required: function () { return $('#terms').val() === 'Credit'; } },
            purchaseBillNo:  { required: true },
            accountId:       { required: function () { return $('#accountDiv').is(':visible'); } },
        },
        messages: {
            date:           { required: 'Please select date' },
            purchaseDate:   { required: 'Please select purchase date' },
            terms:          { required: 'Please select terms' },
            useraccountId:  { required: 'Please select party' },
            branchId:       { required: 'Please select branch' },
            dueDate:        { required: 'Please select due date' },
            purchaseBillNo: { required: 'Please enter purchase bill no' },
            accountId:      { required: 'Please select account' },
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

            // Check at least one item
            const hasItems = $('#purchaseDetailsTable tbody tr').not(':has(td[colspan="10"])').length > 0;
            if (!hasItems) {
                toastr.error('Please add at least one item before saving.');
                return;
            }

            // Bank + CHEQUE check
            const terms   = $('#terms').val();
            const mode    = $('input[name="mode"]:checked').val() || '';
            const chequeNo         = $('#chequeNo').val().trim();
            const chequeDate       = $('#chequeDate').val().trim();
            const chequeClearDate  = $('#chequeClearDate').val().trim();

            if (terms === 'Bank' && mode === 'CHEQUE') {
                if (!chequeNo && !chequeDate && !chequeClearDate) {
                    $('#add-bank-details').modal('show');
                    return;
                }
            }

            const fd = new FormData(form);
            fd.append('mode', mode);
            fd.append('chequeNo', chequeNo);
            fd.append('chequeDate', chequeDate);
            fd.append('chequeClearDate', chequeClearDate);
            fd.append('bankNarration', $('#bankNarration').val().trim());

            $.ajax({
                url: "{{ route('spare-part.sales-entry.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function (res) {
                    $('#addPurchaseForm .is-valid, #addPurchaseForm .is-invalid')
                        .removeClass('is-valid is-invalid');
                    window.toastr?.success(res.message || 'Sales saved');
                    window.location.href = "{{ route('spare-part.sales-register') }}";
                },
                error: function (xhr) {
                    // Purane errors clear
                    $('#addPurchaseForm .invalid-feedback')
                        .addClass('d-none').removeClass('d-block').css('display', '').text('');
                    $('#addPurchaseForm .is-invalid').removeClass('is-invalid');

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        let firstMsg = null;

                        Object.keys(errs).forEach(function (k) {
                            const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];
                            if (!firstMsg) firstMsg = errMsg;

                            // items.0.quantity jaise keys ke liye alag handle
                            const $el = $(`#addPurchaseForm [name="${k}"]`).first();
                            const fieldId = $el.attr('id') || k;
                            const $target = $(`#add-${fieldId}-error`);

                            if ($el.length && $target.length) {
                                $el.addClass('is-invalid');
                                $target
                                    .removeClass('d-none')
                                    .addClass('d-block')
                                    .css({ display: 'block', color: '#dc3545' })  // force show
                                    .text(errMsg);
                            }
                        });

                        // Hamesha toastr bhi dikhao taaki message miss na ho
                        if (firstMsg) window.toastr.error(firstMsg);

                        $('#addPurchaseForm .is-invalid').first().focus();
                        return;
                    }

                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving sales';
                    window.toastr.error(msg);
                },
                complete: function () { $('#addPurchaseSubmit').prop('disabled', false); }
            });
        }
    });

    // ─────────────────────────────────────────────────────────────────────
    // CREATE ACCOUNT FORM
    // ─────────────────────────────────────────────────────────────────────
    function getNameField(obj) { return obj.name ?? obj.stateName ?? obj.cityName ?? ''; }
    $('#countryId, #stateId, #cityId, #districtId').select2({ width: '100%' });

    $('#countryId').on('change', function () {
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change');
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        $('#districtId').html('<option value="">Select District</option>').trigger('change');
        $('#stateCode').val('');
        if (!countryId) { $('#stateId').html('<option value="">Select State</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/states') }}/" + countryId)
            .done(function (states) {
                let html = '<option value="">Select State</option>';
                states.forEach(function (s) {
                    html += `<option value="${s.id}" data-code="${s.iso2 ?? ''}">${getNameField(s)}</option>`;
                });
                $('#stateId').html(html).trigger('change');
            })
            .fail(function () {
                $('#stateId').html('<option value="">Select State</option>').trigger('change');
            });
    });

    $('#stateId').on('change', function () {
        const stateId = $(this).val();
        $('#stateCode').val($('#stateId option:selected').data('code') || '');
        $('#cityId').html('<option value="">Loading…</option>').trigger('change');
        $('#districtId').html('<option value="">Loading…</option>').trigger('change');
        if (!stateId) {
            $('#cityId').html('<option value="">Select City</option>').trigger('change');
            $('#districtId').html('<option value="">Select District</option>').trigger('change');
            return;
        }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function (cities) {
                let html = '<option value="">Select City</option>';
                cities.forEach(function (c) { html += `<option value="${c.id}">${getNameField(c)}</option>`; });
                $('#cityId').html(html).trigger('change');
                $('#districtId').html(html).trigger('change');
            })
            .fail(function () {
                $('#cityId').html('<option value="">Select City</option>').trigger('change');
                $('#districtId').html('<option value="">Select District</option>').trigger('change');
            });
    });

    $('#countryId').val(101).trigger('change');

    $('#addCreateAccountForm').validate({
        rules: {
            accountName:    { required: true, minlength: 2 },
            address1:       { required: true, minlength: 2 },
            countryId:      { required: true },
            districtId:     { required: true },
            cityId:         { required: true },
            stateId:        { required: true },
            createAccGroupId: { required: true },
            GSTNo: {
                required: function () {
                    return $('input[name="type"]:checked').val() === 'B2B';
                },
                minlength: 15,
                maxlength: 15
            },
            openingBalance: { number: true },
            mobileNo:       { required: true, digits: true, minlength: 10, maxlength: 10 }
        },
        messages: {
            mobileNo: {
                required: 'Please enter mobile number',
                digits:   'Only digits are allowed',
                minlength:'Mobile number must be 10 digits',
                maxlength:'Mobile number must be 10 digits'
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
            if (target.length) { target.removeClass('d-none').html(error.text()); }
            else { error.insertAfter(element); }
        },
        highlight:   function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            $('#addCreateAccountSubmitBtn').prop('disabled', true);

            $.ajax({
                url: "{{ route('user-create-account.store') }}",
                method: 'POST',
                data: new FormData(form),
                contentType: false,
                processData: false,
                success: function (res) {
                    $('#create-account').modal('hide');
                    form.reset();
                    $('#addCreateAccountForm').validate().resetForm();
                    $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid')
                        .removeClass('is-valid is-invalid');
                    toastr.success(res.success || res.message || 'Saved successfully');
                    getSupplierAccount();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${el.attr('id') || k}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { $(`<span class="text-danger small">${errs[k][0]}</span>`).insertAfter(el); }
                            }
                        });
                    } else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: function () { $('#addCreateAccountSubmitBtn').prop('disabled', false); }
            });
        }
    });

    // ─────────────────────────────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────────────────────────────

    /** Build a <tr> for the items table */
    function buildTableRow(index, itemName, itemCode, HSNCode, unit, itemType, qty, rate, gstPct, netAmt, showEdit) {
        const editBtn = showEdit
            ? `<button type="button" class="btn btn-sm btn-warning btn-edit-po-item me-1" title="Edit"><i class="fa-solid fa-edit"></i></button>`
            : '';
        return `<tr data-index="${index}">
                    <td>${itemName}</td>
                    <td>${itemCode}</td>
                    <td>${HSNCode}</td>
                    <td>${unit}</td>
                    <td class="text-center">${itemType}</td>
                    <td class="text-center">${qty}</td>
                    <td class="text-end">${Number(parseFloat(rate).toFixed(2))}</td>
                    <td class="text-center">${gstPct}%</td>
                    <td class="text-end">${Number(parseFloat(netAmt).toFixed(2))}</td>
                    <td class="text-center">
                        ${editBtn}
                        <button type="button" class="btn btn-sm btn-danger btn-remove-item">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
    }

    /** Append base hidden fields for an item */
    function appendHiddenFields(index, itemId, itemType, qty, rate, gstPct, netAmt) {
        $('#addPurchaseForm').append(`
            <input type="hidden" name="items[${index}][sparepartitemId]" value="${itemId}">
            <input type="hidden" name="items[${index}][itemType]"        value="${itemType}">
            <input type="hidden" name="items[${index}][quantity]"        value="${qty}">
            <input type="hidden" name="items[${index}][salesPrice]"      value="${rate}">
            <input type="hidden" name="items[${index}][gstPercent]"      value="${gstPct}">
            <input type="hidden" name="items[${index}][netAmount]"       value="${netAmt}">
        `);
    }

    /** Reset the input row fields */
    function resetFormInputs() {
        $('#sparepartitemId, #selectedItemName, #itemSalesPrice, #itemBranchPrice, #itemCode, #HSNCode, #unit, #gstPercent, #salesPrice, #quantity, #netAmount').val('');
        $('#m_itemName, #m_itemCode, #m_HSNCode, #m_unit, #m_gstPercent, #m_salesPrice, #m_quantity').val('');
        $('#itemType, #m_itemType').val('Paid');
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        $('#addPurchaseForm').removeData('editingIndex');
    }

    /** Clear entire item table and all item hidden inputs */
    function clearItemTable() {
        itemCounter = 0;
        $('#addPurchaseForm input[name^="items["]').remove();
        $('#purchaseDetailsTable tbody').html(
            '<tr><td colspan="10" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>'
        );
        updateTotals();
    }

}); // end document ready
</script>
@endpush