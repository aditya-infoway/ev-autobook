@extends('employee.layouts.app')
@section('title', 'Spare Part Purchase Bill')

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
</style>
<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Spare Part Purchase Bill</div>
            <a href="{{ route('employee.accountant.purchase-spare-part-register') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('employee.accountant.purchase-spare-part-register') }}"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="addPurchaseForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <input type="hidden" name="purchaseId" id="purchaseId">

            <div class="row mt-2">
                <div class="col-lg-3 mb-3">
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="type" value="Manual" checked>
                            <label class="form-check-label">Manual</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="type" value="Purchase Order">
                            <label class="form-check-label">Purchase Order</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 d-none purchase-order">
                    <label class="form-label">Purchase Order No <span class="text-danger">*</span></label>
                    <select class="form-select select2" id="sparepartpurchaseorderId" name="sparepartpurchaseorderId">
                        <option value="">Select Purchase Order No</option>
                        @foreach($sparepartpurchaseorderList as $purchaseorder)
                            <option value="{{ $purchaseorder->id }}">{{ $purchaseorder->orderNo }}</option>
                        @endforeach
                    </select>
                    <div id="add-sparepartpurchaseorderId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 d-none purchase-order">
                    <label class="form-label fw-bold">Purchase Order Location</label>
                    <select class="form-select" name="orderBranchId" id="orderBranchId" disabled>
                        <option value="0">{{ $usercompany->companyName }}</option>
                        @foreach($branchs as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->branchName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 d-none purchase-order">
                    <label class="form-label fw-bold">Order Date</label>
                    <input type="text" class="form-control" name="orderDate" id="orderDate" readonly>
                </div>
            </div>

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <!-- Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date" id="date" name="date" disabled>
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

                <!-- Party Name -->
                <div class="col-lg-4 col-md-6 col-sm-12">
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

                <!-- Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Bill No.</label>
                    <input type="text" class="form-control" placeholder="Enter Bill No" name="billNo" id="billNo"
                        value="{{ $billNo ?? '' }}" readonly>
                    <div id="add-billNo-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill No</label>
                    <input type="text" class="form-control" name="purchaseBillNo" id="purchaseBillNo"
                        placeholder="Enter Purchase Bill No">
                    <div id="add-purchaseBillNo-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date"
                            id="purchaseDate" name="purchaseDate">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-purchaseDate-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Bill Upload -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill Upload</label>
                    <input type="file" class="form-control" name="purchaseBillDocument" id="purchaseBillDocument"
                        accept="image/jpeg,image/png,application/pdf">
                    <div id="add-purchaseBillDocument-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Location -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Location</label>
                    <select class="form-select" name="branchId" id="branchId">
                        <option value="0">{{ $usercompany->companyName }}</option>
                    </select>
                    <div id="add-branchId-error" class="invalid-feedback d-none"></div>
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
                <div class="col-lg-4 col-md-4 col-sm-6" id="narrationDiv">
                    <label class="form-label fw-bold">Narration</label>
                    <input type="text" class="form-control" name="narration" id="narration"
                        placeholder="Enter Narration">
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
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="HSN Code" id="HSNCode" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Unit" id="unit" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Qty" id="quantity">
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="Enter Rate" id="purchasePrice" readonly>
                                    <div id="add-purchasePrice-error" class="invalid-feedback d-none"></div>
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
                                <td colspan="9" class="text-center text-muted">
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
                                <label class="form-label fw-bold">Freight Charge</label>
                                <input type="text" class="form-control" name="freightCharge" id="freightCharge"
                                    placeholder="Enter Freight Charge">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Insurance</label>
                                <input type="text" class="form-control" name="insurance" id="insurance"
                                    placeholder="Enter Insurance">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Other Charge</label>
                                <input type="text" class="form-control" name="otherCharge" id="otherCharge"
                                    placeholder="Enter Other Charge">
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
                                    <th>Group</th>
                                    <th>Unit</th>
                                    <th>Tax Slab</th>
                                    <th>Purchase Price</th>
                                    <th>Sales Price</th>
                                </tr>
                            </thead>
                            <tbody id="itemTableBody">
                                <tr>
                                    <td colspan="9" class="text-muted">Loading...</td>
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
                                <option value="30">Sundry Creditors</option>
                                <option value="34">Supplier</option>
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
    // TYPE RADIO (Manual / Purchase Order)
    // ─────────────────────────────────────────────────────────────────────
    $('input[name="type"]').on('change', function () {
        if ($(this).val() === 'Purchase Order') {
            $('.purchase-order').removeClass('d-none');
            $('#add-party-btn').prop('disabled', true);
        } else {
            $('.purchase-order').addClass('d-none');
            $('#add-party-btn').prop('disabled', false);
            $('#sparepartpurchaseorderId').val('').trigger('change');
            $('#useraccountId').val('').trigger('change');
            $('#orderBranchId').val('0');
            $('#orderDate').val('');
            clearItemTable();
        }
    });

    // ─────────────────────────────────────────────────────────────────────
    // PURCHASE ORDER SELECT
    // ─────────────────────────────────────────────────────────────────────
    $('#sparepartpurchaseorderId').on('change', function () {
        const poId = $(this).val();
        if (!poId) return;

        $.ajax({
            url: "{{ route('employee.spare-part-purchase-order.get-data') }}",
            type: 'GET',
            data: { sparepartpurchaseorderId: poId },
            success: function (res) {
                const po = res.sparepartPurchaseOrder;
                const details = res.sparepartPurchaseOrderdetails;

                // Set party
                $('#useraccountId').val(po.useraccountId).trigger('change');
                $('#orderBranchId').val(po.branchId).trigger('change');

                // Set order date (yyyy-mm-dd → dd-mm-yyyy)
                if (po.date) {
                    const parts = po.date.split('-');
                    $('#orderDate').val(parts[2] + '-' + parts[1] + '-' + parts[0]);
                } else {
                    $('#orderDate').val('');
                }

                // Rebuild item table
                clearItemTable();
                let rowHtml = '';

                $.each(details, function (i, item) {
                    itemCounter++;
                    rowHtml += buildTableRow(itemCounter, item.itemName, item.codeNo, item.HSNCode,
                        item.unit, item.quantity, item.purchasePrice, item.gstPercent, item.netAmount,
                        /*editBtn=*/true);

                    appendHiddenFields(itemCounter, item.sparepartitemId, item.quantity,
                        item.purchasePrice, item.gstPercent, item.netAmount);
                });

                $('#purchaseDetailsTable tbody').html(rowHtml);
                updateTotals();
            }
        });
    });

    // ─────────────────────────────────────────────────────────────────────
    // ACCOUNT LOADER
    // ─────────────────────────────────────────────────────────────────────
    function getAccount(paymentMode) {
        const groupId = (paymentMode === 'BANK') ? 1 : 4;
        $.getJSON("{{ url('employee/create-account/group-account-list') }}/" + groupId)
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
        $.ajax({
            url: "{{ route('employee.accountant.create-account.supplier-list') }}",
            method: 'GET',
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
    $('#useraccountId').on('change', function () {
        const id = $(this).val();

        // Update balance label
        const $opt = $(this).find(':selected');
        const balance = $opt.data('right');
        $('#balanceLabel').html(
            (balance !== undefined && balance !== null && balance !== '')
                ? '<span style="color:#003399">Balance : </span>' + balance
                : ''
        );

        if (!id) {
            isSameState = true;
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
            updateTotals();
            return;
        }

        $.ajax({
            url: `/employee/user-create-account/chcckState/${id}`,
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
    });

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

    // ─────────────────────────────────────────────────────────────────────
    // LOAD ITEM TABLE (modal)
    // ─────────────────────────────────────────────────────────────────────
    loadItemTable();

    function loadItemTable() {
        $.ajax({
            url: "{{ route('employee.spare-part-item-get') }}",
            type: 'GET',
            success: function (items) {
                if (!items.length) {
                    $('#itemTableBody').html('<tr><td colspan="9" class="text-center text-muted">No items found</td></tr>');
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
                                data-purcheseprice="${item.purchesePrice}">
                                <td>
                                    <button type="button" class="btn btn-success btn-sm selectItemBtn">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </td>
                                <td>${item.itemName}</td>
                                <td>${item.codeNo}</td>
                                <td>${item.HSNCode || ''}</td>
                                <td>${item.listofGroup || ''}</td>
                                <td>${item.unit}</td>
                                <td>${item.taxSlab}</td>
                                <td>${item.purchesePrice}</td>
                                <td>${item.salesPrice}</td>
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
        const purchasePrice = $row.data('purcheseprice');

        // Desktop fields
        $('#sparepartitemId').val(itemId);
        $('#selectedItemName').val(itemName);
        $('#itemCode').val(codeNo);
        $('#HSNCode').val(HSNCode);
        $('#unit').val(unit);
        $('#gstPercent').val(gstPercent);
        $('#purchasePrice').val(purchasePrice);
        $('#quantity').val('');
        $('#netAmount').val('');

        // Mobile fields
        $('#m_itemName').val(itemName);
        $('#m_itemCode').val(codeNo);
        $('#m_HSNCode').val(HSNCode);
        $('#m_unit').val(unit);
        $('#m_gstPercent').val(gstPercent);
        $('#m_purchasePrice').val(purchasePrice);
        $('#m_quantity').val('');

        $('#vehicleModal').modal('hide');
    });

    // ─────────────────────────────────────────────────────────────────────
    // QUANTITY / RATE → calculate net amount
    // ─────────────────────────────────────────────────────────────────────
    $('#quantity, #purchasePrice').on('input change', function () {
        const qty   = parseFloat($('#quantity').val()) || 0;
        const rate  = parseFloat($('#purchasePrice').val()) || 0;

        if ($('#sparepartitemId').val() && qty > 0 && rate > 0) {
            $('#netAmount').val((qty * rate).toFixed(2));
        } else {
            $('#netAmount').val('');
        }

        // Sync to mobile
        if (this.id === 'quantity') $('#m_quantity').val($(this).val());
        if (this.id === 'purchasePrice') $('#m_purchasePrice').val($(this).val());
    });

    // Mobile → trigger desktop add
    $('#addPurchaseItemMobile').on('click', function () {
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
        const quantity    = parseFloat($('#quantity').val()) || 0;
        const purchasePrice = parseFloat($('#purchasePrice').val()) || 0;
        const gstPercent  = parseFloat($('#gstPercent').val()) || 0;
        const netAmount   = parseFloat($('#netAmount').val()) || 0;

        // Validations
        if (!itemId) {
            toastr.error('Please select an item from the list');
            return;
        }
        if (quantity <= 0) {
            toastr.error('Please enter a valid quantity');
            return;
        }
        if (purchasePrice <= 0) {
            toastr.error('Purchase rate is invalid');
            return;
        }

        const editingIndex = $('#addPurchaseForm').data('editingIndex');

        if (editingIndex) {
            // ── EDIT MODE ──
            const $row = $(`#purchaseDetailsTable tbody tr[data-index="${editingIndex}"]`);
            if ($row.length) {
                $row.find('td').eq(4).text(quantity);
                $row.find('td').eq(5).text(purchasePrice.toFixed(2));
                $row.find('td').eq(6).text(gstPercent + '%');
                $row.find('td').eq(7).text(netAmount.toFixed(2));

                // Update hidden fields
                $(`input[name="items[${editingIndex}][quantity]"]`).val(quantity);
                $(`input[name="items[${editingIndex}][purchasePrice]"]`).val(purchasePrice);
                $(`input[name="items[${editingIndex}][gstPercent]"]`).val(gstPercent);
                // netAmount hidden will be recalculated in updateTotals

                toastr.success('Item updated successfully!');
            }
        } else {
            // ── ADD MODE ──
            itemCounter++;

            const rowHtml = buildTableRow(itemCounter, itemName, itemCode, HSNCode,
                unit, quantity, purchasePrice, gstPercent, netAmount, /*editBtn=*/true);

            // Remove placeholder if present
            $('#purchaseDetailsTable tbody tr td[colspan="9"]').parent().remove();
            $('#purchaseDetailsTable tbody').append(rowHtml);

            appendHiddenFields(itemCounter, itemId, quantity, purchasePrice, gstPercent, netAmount);

            toastr.success('Item added successfully!');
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
        const rate          = $(`input[name="items[${index}][purchasePrice]"]`).val();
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
        $('#quantity').val(qty);
        $('#purchasePrice').val(rate);
        $('#gstPercent').val(gst);
        $('#netAmount').val((parseFloat(qty) * parseFloat(rate)).toFixed(2));

        // Mobile
        $('#m_itemName').val(itemName);
        $('#m_itemCode').val(itemCode);
        $('#m_HSNCode').val(hsnCode);
        $('#m_unit').val(unitVal);
        $('#m_quantity').val(qty);
        $('#m_purchasePrice').val(rate);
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
                    '<tr><td colspan="9" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>'
                );
            }
        });
    });

    // ─────────────────────────────────────────────────────────────────────
    // FREIGHT / INSURANCE / OTHER CHARGE → update totals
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

        // Remove old per-item calculated hidden fields
        $('input[name^="items["][name$="][otherChargesPercentage]"],' +
        'input[name^="items["][name$="][otherChargesAmount]"],' +
        'input[name^="items["][name$="][gstAmount]"],' +
        'input[name^="items["][name$="][netAmount]"],' +
        'input[name^="items["][name$="][finalNetAmount]"]').remove();

        // ── First pass: gather items + total purchase value ──────────────
        const itemsData = [];
        let totalQty           = 0;
        let totalPurchasePrice = 0;  // sum of (qty × rate) for all items

        $('#purchaseDetailsTable tbody tr').each(function () {
            if ($(this).find('td[colspan="9"]').length) return; // skip placeholder

            const index     = $(this).data('index');
            const qty       = parseFloat($(`input[name="items[${index}][quantity]"]`).val())       || 0;
            const rate      = parseFloat($(`input[name="items[${index}][purchasePrice]"]`).val())  || 0;
            const gstPct    = parseFloat($(`input[name="items[${index}][gstPercent]"]`).val())     || 0;
            const lineTotal = qty * rate;  // ✅ qty × rate = line total

            totalQty           += qty;
            totalPurchasePrice += lineTotal;

            itemsData.push({ index, qty, rate, lineTotal, gstPct });
        });

        // ── Second pass: per-item freight allocation + GST ───────────────
        let totalOtherCharges = 0;
        let totalGstAmount    = 0;

        itemsData.forEach(function (item) {
            let otherChargesPercentage = 0;
            let otherChargesAmount     = 0;
            let gstAmount              = 0;
            let netAmount              = item.lineTotal;
            let finalNetAmount         = 0;

            if (freightInsuranceOther > 0 && totalPurchasePrice > 0) {
                // Proportional freight allocation based on line total
                otherChargesPercentage = (item.lineTotal / totalPurchasePrice) * 100;
                otherChargesAmount     = (freightInsuranceOther * otherChargesPercentage) / 100;
                const taxable          = item.lineTotal + otherChargesAmount;
                gstAmount              = (taxable * item.gstPct) / 100;
                netAmount              = taxable;
                finalNetAmount         = taxable + gstAmount;
                totalOtherCharges      += otherChargesAmount;
            } else {
                gstAmount      = (item.lineTotal * item.gstPct) / 100;
                netAmount      = item.lineTotal;
                finalNetAmount = item.lineTotal + gstAmount;
            }

            totalGstAmount += gstAmount;

            // Round values
            otherChargesPercentage = Number(otherChargesPercentage.toFixed(4));
            otherChargesAmount     = Number(otherChargesAmount.toFixed(2));
            gstAmount              = Number(gstAmount.toFixed(2));
            netAmount              = Number(netAmount.toFixed(2));
            finalNetAmount         = Number(finalNetAmount.toFixed(2));

            // Append hidden fields for backend
            $('#addPurchaseForm').append(`
                <input type="hidden" name="items[${item.index}][salesPrice]"             value="${item.rate}">
                <input type="hidden" name="items[${item.index}][otherChargesPercentage]" value="${otherChargesPercentage}">
                <input type="hidden" name="items[${item.index}][otherChargesAmount]"     value="${otherChargesAmount}">
                <input type="hidden" name="items[${item.index}][gstAmount]"              value="${gstAmount}">
                <input type="hidden" name="items[${item.index}][netAmount]"              value="${netAmount}">
                <input type="hidden" name="items[${item.index}][finalNetAmount]"         value="${finalNetAmount}">
            `);
        });

        // ── Grand total + rounding ────────────────────────────────────────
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

        // ── Update UI ─────────────────────────────────────────────────────
        $('#totalQuantity').text(totalQty);
        $('#totalAmount').text(totalPurchasePrice.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
        $('#roundAmount').val(roundOffAmount.toFixed(2));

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

        // RHS display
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
    // FORM VALIDATE + SUBMIT
    // ─────────────────────────────────────────────────────────────────────
    $('#addPurchaseForm').validate({
        rules: {
            date:            { required: true },
            purchaseDate:    { required: true },
            terms:           { required: true },
            useraccountId:   { required: true },
            branchId:        { required: true },
            dueDate:         { required: function () { return $('#terms').val() === 'Credit'; } },
            purchaseBillNo:  { required: true },
            accountId:       { required: function () { return $('#accountDiv').is(':visible'); } },
            sparepartpurchaseorderId: {
                required: function () {
                    return $('input[name="type"]:checked').val() === 'Purchase Order';
                }
            }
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
            sparepartpurchaseorderId: { required: 'Please select purchase order' }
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
            const hasItems = $('#purchaseDetailsTable tbody tr').not(':has(td[colspan="9"])').length > 0;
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
                url: "{{ route('employee.accountant.spare-part-purchase-entry.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function (res) {
                    $('#addPurchaseForm .is-valid, #addPurchaseForm .is-invalid')
                        .removeClass('is-valid is-invalid');
                    window.toastr?.success(res.message || 'Purchase saved');
                    window.location.href = "{{ route('employee.accountant.purchase-spare-part-register') }}";
                },
                error: function (xhr) {
                    let msg = 'Error saving purchase';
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
                            msg = xhr.responseJSON.message || msg;
                        } else {
                            msg = xhr.responseJSON.message || msg;
                        }
                    }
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
                    return $('#addCreateAccountForm input[name="accountType"]:checked').val() === 'B2B';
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
            const fd = new FormData(form);

            const accountType = $('#addCreateAccountForm input[name="accountType"]:checked').val() || 'B2C';
            fd.set('type', accountType);

            $('#addCreateAccountSubmitBtn').prop('disabled', true);

            $.ajax({
                url: "{{ route('employee.accountant.user-create-account.store') }}",
                method: 'POST',
                data: fd,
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
    function buildTableRow(index, itemName, itemCode, HSNCode, unit, qty, rate, gstPct, netAmt, showEdit) {
        const editBtn = showEdit
            ? `<button type="button" class="btn btn-sm btn-warning btn-edit-po-item me-1" title="Edit"><i class="fa-solid fa-edit"></i></button>`
            : '';
        return `<tr data-index="${index}">
                    <td>${itemName}</td>
                    <td>${itemCode}</td>
                    <td>${HSNCode}</td>
                    <td>${unit}</td>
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
    function appendHiddenFields(index, itemId, qty, rate, gstPct, netAmt) {
        $('#addPurchaseForm').append(`
            <input type="hidden" name="items[${index}][sparepartitemId]" value="${itemId}">
            <input type="hidden" name="items[${index}][quantity]"          value="${qty}">
            <input type="hidden" name="items[${index}][purchasePrice]"     value="${rate}">
            <input type="hidden" name="items[${index}][gstPercent]"        value="${gstPct}">
            <input type="hidden" name="items[${index}][netAmount]"         value="${netAmt}">
        `);
    }

    /** Reset the input row fields */
    function resetFormInputs() {
        $('#sparepartitemId, #selectedItemName, #itemCode, #HSNCode, #unit, #gstPercent, #purchasePrice, #quantity, #netAmount').val('');
        $('#m_itemName, #m_itemCode, #m_HSNCode, #m_unit, #m_gstPercent, #m_purchasePrice, #m_quantity').val('');
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        $('#addPurchaseForm').removeData('editingIndex');
    }

    /** Clear entire item table and all item hidden inputs */
    function clearItemTable() {
        itemCounter = 0;
        $('#addPurchaseForm input[name^="items["]').remove();
        $('#purchaseDetailsTable tbody').html(
            '<tr><td colspan="9" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>'
        );
        updateTotals();
    }

}); // end document ready
</script>
@endpush