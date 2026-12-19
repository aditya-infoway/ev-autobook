@extends('mainbranch.layouts.app')
@section('title', 'Vehicle Purchase Bill')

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
        z-index: 1050; /* ensures it stays above other elements */
    }
    /* Add this in your <style> tag or external CSS */
    .highlight-edit-row {
        background-color: #e6e6e6 !important;   /* light yellow */
        border: 2px solid #e6e6e6 !important;   /* yellow border */
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6);
        transition: all 0.2s ease;
    }
    .highlight-edit-row td {
        background-color: inherit !important;
    }

    /* ── Mobile: thead input row hidden, shown only md+ ── */
    @media (max-width: 767px) {
        .filter-row { display: none !important; }
        .custom-table-container { height: 300px !important; }
    }
 
    /* ── Mobile add-vehicle card: only on small screens ── */
    .mobile-add-card { display: none; }
    @media (max-width: 767px) {
        .mobile-add-card { display: block; }
    }
</style>
<div class="page-wrapper bg-light-blue">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Vehicle Purchase Bill</div>
            <a href="{{ route('main-branch.vehicle-purchase') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('main-branch.vehicle-purchase') }}"><i class="ti ti-arrow-left"></i> Back</a>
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
                    <select class="form-select select2" id="purchaseorderId" name="purchaseorderId">
                        <option value="">Select Purchase Order No</option>
                        @foreach($purchaseorderList as $purchaseorder)
                            <option value="{{ $purchaseorder->id }}"> {{ $purchaseorder->orderNo }} </option>
                        @endforeach
                    </select>
                    <div id="add-purchaseorderId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 d-none purchase-order">
                    <label class="form-label fw-bold">Purchase Order Location</label>
                    <select class="form-select require-feild" name="orderBranchId" id="orderBranchId" disabled>
                        <option value="0">{{ $usercompany->companyName }}</option>
                        @foreach($branchs as $branch)
                            <option value="{{$branch->id}}">{{$branch->branchName}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 d-none purchase-order">
                    <label class="form-label fw-bold">Order Date</label>
                    <input type="text" class="form-control require-feild" name="orderDate" id="orderDate" readonly>
                </div>
            </div>

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <!-- Date -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="date" name="date" disabled>
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Terms -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Terms</label>
                    <select class="form-select require-feild" id="terms" name="terms">
                        <option value="Credit">Credit</option>
                        <option value="Cash">Cash</option>
                        <option value="Bank">Bank</option>
                    </select>
                    <div id="add-terms-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6" id="accountDiv" style="display: none;">
                    <label class="form-label fw-bold">Select Account</label>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select require-feild" name="accountId" id="accountId">
                                <option value="">Select Account</option>
                            </select>
                        </div>
                        <div class="col-2 d-flex">
                            <button class="btn btn-outline-secondary btn-sm" id="bankBtn" data-bs-toggle="modal" data-bs-target="#add-bank-details"><i class="fa-solid fa-building-columns"></i></button>
                        </div>
                    </div>
                    <div id="add-accountId-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Party Name with + Button -->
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
                            <button class="btn btn-outline-secondary" id="add-party-btn" data-bs-toggle="modal" data-bs-target="#create-account">+</button>
                        </div>
                    </div>
                    <div id="add-useraccountId-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Bill No.</label>
                    <input type="text" class="form-control require-feild" placeholder="Enter Bill No" name="billNo" id="billNo" value="{{ $billNo ?? '' }}" readonly>
                    <div id="add-billNo-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Bill No -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill No</label>
                    <input type="text" class="form-control require-feild" name="purchaseBillNo" id="purchaseBillNo" placeholder="Enter Purchase Bill No">
                    <div id="add-purchaseBillNo-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="purchaseDate" name="purchaseDate">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-purchaseDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill Upload</label>
                    <input type="file" class="form-control" name="purchaseBillDocument" 
                         id="purchaseBillDocument" accept="image/jpeg,image/png,application/pdf">
                    <div id="add-purchaseBillDocument-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Purchase Location -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Location</label>
                    <select class="form-select require-feild" name="branchId" id="branchId">
                        <option value="0">{{ $usercompany->companyName }}</option>
                    </select>
                    <div id="add-branchId-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Due Date -->
                <div class="col-lg-2 col-md-4 col-sm-6" id="dueDateDiv">
                    <label class="form-label fw-bold">Due Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" name="dueDate" id="dueDate">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-dueDate-error" class="invalid-feedback d-none"></div>
                </div>

                <!-- Narration -->
                <div class="col-lg-4 col-md-4 col-sm-6" id="narrationDiv">
                    <label class="form-label fw-bold">Narration</label>
                    <input type="text" class="form-control require-feild" name="narration" id="narration" placeholder="Enter Narration">
                </div>
            </div>

            <!-- Items Table -->
            <div class="card-body p-0 purchase-entry">

                <!-- ── MOBILE ONLY: Add Vehicle Card ── -->
                <div class="mobile-add-card card p-3 mb-3 border">
                    <h6 class="fw-bold mb-3"><i class="fas fa-car me-2"></i>Add Vehicle</h6>
 
                    <div class="mb-2">
                        <label class="form-label fw-bold">Item</label>
                        <button type="button"
                            class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1"
                            data-bs-toggle="modal" data-bs-target="#vehicleModal">
                            <i class="fas fa-plus"></i> Add Item
                        </button>
                    </div>
 
                    <div class="mb-2">
                        <label class="form-label fw-bold">Item Code</label>
                        <input type="text" class="form-control" id="m_itemCode" readonly placeholder="Item Code">
                    </div>
 
                    <div class="mb-2">
                        <label class="form-label fw-bold">Color</label>
                        <input type="text" class="form-control" id="m_colourName" readonly placeholder="Color">
                    </div>
 
                    <div class="mb-2">
                        <label class="form-label fw-bold">Chassis No</label>
                        <input type="text" class="form-control" id="m_chassisNo" placeholder="Enter Chassis No">
                    </div>
 
                    <div class="mb-2">
                        <label class="form-label fw-bold">Battery No</label>
                        <input type="text" class="form-control" id="m_batteryNo" placeholder="Enter Battery No">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Motor No</label>
                        <input type="text" class="form-control" id="m_motorNo" placeholder="Enter Motor No">
                    </div>
 
                    <div class="mb-2">
                        <label class="form-label fw-bold">Rate Per</label>
                        <input type="text" class="form-control" id="m_purchesePrice" placeholder="Enter Rate">
                    </div>
 
                    <div class="mb-3">
                        <label class="form-label fw-bold">GST %</label>
                        <input type="text" class="form-control" id="m_gstPercent" readonly placeholder="GST %">
                    </div>
 
                    <button type="button" class="btn btn-success w-100" id="addPurchaseItemMobile">
                        <i class="fa-solid fa-check me-1"></i> Add Vehicle
                    </button>
                </div>
                <!-- ── END MOBILE ONLY ── -->

                <div class="table-responsive custom-table-container" style="height: 400px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsTable">
                        <thead class="custom-thead">
                            <!-- Row 1: Labels -->
                            <tr>
                                <th style="min-width:150px;">Item</th>
                                <th style="min-width:150px;">Item Code</th>
                                <th style="min-width:150px;">Color</th>
                                <th style="min-width:150px;">Chassis No</th>
                                <th style="min-width:150px;">Battery No</th>
                                <th style="min-width:150px;">Motor No</th>
                                <th style="width:50px;">Qty</th>
                                <th style="min-width:150px;">Rate Per</th>
                                <th style="width:50px;">GST %</th>
                                <th style="min-width:150px;">Amount</th>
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
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Item Code" name="itemCode" id="itemCode" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="hidden" id="vehicleitemId" name="vehicleitemId">
                                    <input type="hidden" id="subsidy" name="subsidy">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Color" name="colourName" id="colourName" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Chassis No" name="chassisNo" id="chassisNo">
                                    <div id="add-chassisNo-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Battery No" name="batteryNo" id="batteryNo">
                                    <div id="add-batteryNo-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Motor No" name="motorNo" id="motorNo">
                                    <div id="add-motorNo-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Quantity" value="1" name="quantity" id="quantity" readonly>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Rate" name="purchesePrice" id="purchesePrice">
                                    <input type="hidden" id="exShowroomPrice" name="exShowroomPrice">
                                    <div id="add-purchesePrice-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="GST %" name="gstPercent" id="gstPercent" readonly>
                                    <div id="add-gstPercent-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="verticalAlignTop">
                                    <input type="text" class="form-control form-control-sm no-spinner"
                                        placeholder="Enter Amount" name="amount" id="amount" readonly>
                                    <div id="add-amount-error" class="invalid-feedback d-none"></div>
                                </td>
                                <td class="text-center verticalAlignTop">
                                    <button type="button" class="btn btn-success btn-sm" id="addPurchaseItem">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- Example Row -->
                            <tr>
                                <td colspan="11" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Totals Row (outside table) -->
                <div class="bg-light">
                    <table class="table table-bordered mb-0" id="purchaseDetailsFooterTable">
                        <tr>
                            <td colspan="5" class="text-end fw-bold" style="color: #003399 !important;">Total Quantity:</td>
                            <td style="width:150px;" class="text-center" id="totalQuantity">0</td> <!-- Example total quantity -->

                            <td colspan="5" class="text-end fw-bold" style="color: #003399 !important;">Total Amount:</td>
                            <td style="width:150px;" class="text-center" id="totalAmount">0</td> <!-- Example total amount -->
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
                                <input type="text" class="form-control require-feild" name="freightCharge" id="freightCharge" placeholder="Enter Freight Charge">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Insurance</label>
                                <input type="text" class="form-control require-feild" name="insurance" id="insurance" placeholder="Enter Insurance">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Other Charge</label>
                                <input type="text" class="form-control require-feild" name="otherCharge" id="otherCharge" placeholder="Enter Other Charge">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Round Amount</label>
                                <input type="text" class="form-control require-feild" name="roundAmount" id="roundAmount" placeholder="Enter Round Amoutn" readonly>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="billStatus" value="Bill Not Verify" checked>
                                        <label class="form-check-label fw-semibold">Bill Not Verify</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="billStatus" value="Bill Verify">
                                        <label class="form-check-label fw-semibold">Bill Verify</label>
                                    </div>
                                </div>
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
                                <span class="fw-bold me-auto">New Taxble Value</span>
                                <span id="rhs_newTaxableValue" class="fw-bold">₹ 0.00</span>
                            </div>

                            <!-- GST total (intra-state) -->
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
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">PM E-Drive</span>
                                <span id="rhs_totalSubsidy" class="fw-bold">₹ 0.00</span>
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
                    <input type="hidden" name="totalSubsidy" id="totalSubsidy">
                    <input type="hidden" name="groundTotal" id="groundTotal">
                </div>
            </div>

        </form>

    </div>

    <!-- Vehicle Details Modal -->
    <div class="modal fade" id="vehicleModal" tabindex="-1" aria-labelledby="vehicleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold" id="vehicleModalLabel">
                        <i class="fas fa-car me-2"></i> Vehicle Details
                    </h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 1.3rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <!-- Search bar -->
                    <div class="mb-3 d-flex justify-content-start">
                        <div class="position-relative" style="max-width: 300px; width: 100%;">
                            <input type="text" id="itemSearch" class="form-control form-control-sm ps-5 py-2"
                                placeholder="Search...">
                            <i
                                class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        </div>
                        <button class="btn btn-sm btn-secondary px-3 ms-2" data-bs-toggle="modal" data-bs-target="#add-item">+</button>
                    </div>

                    <!-- Table with Scroll -->
                    <div class="table-responsive"
                        style="max-height: 650px; overflow-y: auto; border: 1px solid #dee2e6;">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th style="width: 10%;">#</th>
                                    <th>Item Name</th>
                                    <th>Model</th>
                                    <th>Item Code</th>
                                    <th>Variant</th>
                                    <th>Colour</th>
                                </tr>
                            </thead>
                            <tbody id="itemTableBody">
                                <tr>
                                    <td colspan="6" class="text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-bank-details">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Bank Details</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addBankReceiptForm" enctype="multipart/form-data" autocomplete="off">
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
                            <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                            <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeDateDiv">
                            <label class="form-label">Cheque Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeClearDateDiv">
                            <label class="form-label">Cheque Clear Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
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
                            <input type="text" class="form-control" name="bankNarration" id="bankNarration" placeholder="Enter Narration">
                            <div id="add-bankNarration-error" class="invalid-feedback d-none"></div>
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

<!-- add vehicle item modal -->
<div class="modal fade" id="add-item" tabindex="-1" aria-labelledby="addItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addItemLabel">Add Vehicle Item</h4>
                <button type="button" class="close bg-danger text-white " data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="addItemForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row g-3">

                            <!-- Model -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Select Model</label>
                                <select id="add_modelsId" name="modelsId" class="form-select select2">
                                    <option value="">Select Model</option>
                                </select>
                                <div id="add-add_modelsId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Variant -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Select Variant</label>
                                <select id="add_variantId" name="variantId" class="form-select select2">
                                    <option value="">Select Variant</option>
                                </select>
                                <div id="add-add_variantId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Color -->
                            <div class="col-md-4">
                                <label  class="form-label fw-semibold">Select Colour</label>
                                <select id="add_colourId" name="colourId" class="form-select select2">
                                    <option value="">Select Colour</option>
                                </select>
                                <div id="add-add_colourId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Item Name -->
                            <div class="col-md-4">
                                <label class="form-label">Item Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter item name" name="itemName" id="add_itemName">
                                <div id="add-add_itemName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Code No -->
                            <div class="col-md-4">
                                <label class="form-label">Code No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter code" name="codeNo" id="add_codeNo">
                                <div id="add-add_codeNo-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Short Name -->
                            <div class="col-md-4">
                                <label class="form-label">Short Name</label>
                                <input type="text" class="form-control" placeholder="Enter short name" name="shortName" id="add_shortName">
                                <div id="add-add_shortName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- HSN Code -->
                            <div class="col-md-4">
                                <label class="form-label">HSN Code</label>
                                <input type="text" class="form-control" placeholder="Enter HSN code" name="HSNCode" id="add_HSNCode">
                                <div id="add-add_HSNCode-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Tax Slab -->
                            <div class="col-md-4">
                                <label class="form-label">Tax Slab</label>
                                <input type="text" class="form-control" placeholder="Tax Slab" name="taxSlab" id="add_taxSlab" readonly>
                                <div id="add-add_taxSlab-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- List of Group -->
                            <div class="col-md-4">
                                <label class="form-label">List of Group</label>
                                <select class="form-select" name="vehiclegroupId" id="add_vehiclegroupId">
                                    <option selected disabled>Select group</option>
                                    @foreach($groupList as $group)
                                        <option value="{{$group->id}}">{{$group->groupName}}</option>
                                    @endforeach
                                </select>
                                <div id="add-add_vehiclegroupId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Unit -->
                            <div class="col-md-4">
                                <label class="form-label">Unit</label>
                                <select class="form-select" name="unit" id="add_unit">
                                    <option selected disabled>Select unit</option>
                                    <option>Piece</option>
                                    <option>Box</option>
                                    <option>Kg</option>
                                    <option>Lit</option>
                                    <option>Set</option>
                                    <option>Dozen</option>
                                </select>
                                <div id="add-add_unit-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Battery -->
                            <div class="col-md-4">
                                <label class="form-label">With Battery</label>
                                <select class="form-select" name="withBattery" id="add_withBattery">
                                    <option selected disabled>Select</option>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                                <div id="add-add_withBattery-error" class="invalid-feedback d-none"></div>
                            </div>


                            <!-- Model Type -->
                            <div class="col-md-4">
                                <label class="form-label">Model Type</label>
                                <select class="form-select" name="modelType" id="add_modelType">
                                    <option selected disabled>Select model type</option>
                                    <option value="Vehicle">Vehicle</option>
                                    <option value="Scooter">Scooter</option>
                                </select>
                                <div id="add-add_modelType-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Vehicle Type -->
                            <div class="col-md-4" id="vehicleTypeDiv">
                                <label class="form-label">Vehicle Type</label>
                                <select class="form-select" name="vehicleType" id="add_vehicleType">
                                    <option selected disabled>Select vehicle type</option>
                                    <option>2 Wheeler</option>
                                    <option>3 Wheeler</option>
                                    <option>4 Vehicle</option>
                                </select>
                                <div id="add-add_vehicleType-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Type of Fuel</label>
                                <select class="form-select" name="typeofFuel" id="add_typeofFuel">
                                    <option selected disabled>Select type of Fuel</option>
                                    <option>Electric</option>
                                    <option>Hydrogen</option>
                                </select>
                                <div id="add-add_typeofFuel-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- battery Capacity -->
                            <div class="col-md-4">
                                <label class="form-label">Battery Capacity</label>
                                <input type="number" class="form-control" placeholder="Enter Capacity" name="batteryCapacity" id="add_batteryCapacity">
                                <div id="add-add_batteryCapacity-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Purchese Price (Without GST) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePrice" id="add_purchesePrice" readonly>
                                <div id="add-add_purchesePrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Purchese Price (Taxable) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePriceTax" id="add_purchesePriceTax" readonly>
                                <div id="add-add_purchesePrice-error" class="invalid-feedback d-none"></div>
                            </div>

                             <!-- Status Toggle -->
                            <div class="mt-5">
                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                    <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                    <input type="checkbox" id="status-add" name="status" class="check" checked="">
                                    <label for="status-add" class="checktoggle"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="addItemSubmit" class="btn btn-primary">Save</button>
                </div>
            </form>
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
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label fw-bold">Group</label>
                            <select class="form-select dark-border select2" name="groupId" id="groupId">
                                <option value="">Loading groups…</option>
                                <option value="30">Sundry Creditors</option>
                                <option value="34">Supplier</option>
                            </select>
                            <div id="add-groupId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Opening Balance and Dr/Cr -->
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label fw-bold">Opening Balance</label>
                            <input type="text" class="form-control dark-border require-feild"
                                placeholder="0.00" name="openingBalance" id="openingBalance"
                                value="0">
                            <div id="add-openingBalance-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dr./Cr.</label>
                            <select class="form-select dark-border require-feild" name="drORCr" id="drORCr">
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
                            <input type="text" class="form-control dark-border require-feild"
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
    $(function() {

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

        // Get today’s date
        const d = new Date();
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();

        // Format for HTML date input (DD-MM-YYYY)
        const today = `${day}-${month}-${year}`;

        // Set value to input with id="date"
        $('#date').val(today);

        let itemCounter = 0; // for unique hidden input names

        $('#terms').on('change', function() {
            const terms = $(this).val();

            if (terms == 'Cash') {
                $('#dueDateDiv').hide();
                $('#bankBtn').hide();
                $('#accountDiv').show();
                $('#narrationDiv').removeClass('col-lg-6').addClass('col-lg-4');

                getAccount('CASH');
            }else if(terms == 'Bank'){
                $('#dueDateDiv').hide();
                $('#bankBtn').show();
                $('#accountDiv').show();
                $('#narrationDiv').removeClass('col-lg-6').addClass('col-lg-4');

                getAccount('BANK');
            } else {
                $('#dueDateDiv').show();
                $('#bankBtn').hide();
                $('#accountDiv').hide();
                $('#narrationDiv').removeClass('col-lg-6').addClass('col-lg-4');
            }
        });

        $('input[name="mode"]').on('change', function () {
            var mode = $(this).val();
            if (mode == 'CHEQUE') {
                $('#chequeNoDiv').removeClass('d-none');
                $('#chequeDateDiv').removeClass('d-none');
                $('#chequeClearDateDiv').removeClass('d-none');
            } else {
                $('#chequeNoDiv').addClass('d-none');
                $('#chequeDateDiv').addClass('d-none');
                $('#chequeClearDateDiv').addClass('d-none');
            }

        });

        // Radio change
        $('input[name="type"]').on('change', function () {
            if ($(this).val() === 'Purchase Order') {
                $('.purchase-order').removeClass('d-none')
                $('#add-party-btn').prop('disabled', true);

            } else {
                $('.purchase-order').addClass('d-none')
                $('#add-party-btn').prop('disabled', false);
                $('#purchaseorderId').val('').trigger('change');
                $('#useraccountId').val('').trigger('change');
                $('#orderBranchId').val('0');
                $('#orderDate').val('');

                $('#purchaseDetailsTable tbody').html(`
                    <tr>
                        <td colspan="11" class="text-center text-muted">
                            <img src="{{ asset('assets/img/not_found.png') }}">
                        </td>
                    </tr>
                `);

                itemCounter = 0;
                $('input[name^="items["][name$="][otherChargesPercentage]"],' +
                'input[name^="items["][name$="][otherChargesAmount]"],' +
                'input[name^="items["][name$="][gstAmount]"],' +
                'input[name^="items["][name$="][netAmount]"]').remove();
            }
        });

        $('#purchaseorderId').on('change', function () {
            const purchaseorderId = $(this).val();
            if (!purchaseorderId) return;

            $.ajax({
                url: "{{ route('main-branch.vehicle-purchase-order.get-data') }}",
                type: "GET",
                data: { purchaseorderId: purchaseorderId },
                success: function (res) {
                    let purchaseOrderDetails = res.purchaseOrderDetails;

                    $('#useraccountId').val(res.purchaseOrder.useraccountId).trigger('change');
                    $('#orderBranchId').val(res.purchaseOrder.branchId).trigger('change');
                    let date = res.purchaseOrder.date;

                    if (date) {
                        let parts = date.split('-'); // [yyyy, mm, dd]
                        let formattedDate = parts[2] + '-' + parts[1] + '-' + parts[0];
                        $('#orderDate').val(formattedDate);
                    } else {
                        $('#orderDate').val('');
                    }

                    $('#purchaseDetailsTable tbody').html(`
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                <img src="{{ asset('assets/img/not_found.png') }}">
                            </td>
                        </tr>
                    `);

                    $('input[name^="items["][name$="][otherChargesPercentage]"],' +
                    'input[name^="items["][name$="][otherChargesAmount]"],' +
                    'input[name^="items["][name$="][gstAmount]"],' +
                    'input[name^="items["][name$="][netAmount]"]').remove();

                    let rowHtml = '';
                    itemCounter = 0;
                    $.each(purchaseOrderDetails, function (index, item) {

                        let qty = parseInt(item.quantity) || 0;

                        for (let i = 0; i < qty; i++) {
                            itemCounter++;

                            // Add Row
                            rowHtml += `
                                <tr data-index="${itemCounter}" data-chassis="" data-battery="" data-motor="">
                                    <td>${item.itemName}</td>
                                    <td>${item.codeNo}</td>
                                    <td>${item.colourName}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-center">1</td>
                                    <td class="text-end">${item.purchasePrice}</td>
                                    <td class="text-center">${item.gstPercent}%</td>
                                    <td class="text-end">${item.purchasePrice}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-warning btn-edit-po-item me-1" title="Edit">
                                            <i class="fa-solid fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger btn-remove-item">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>`;


                            // Add Hidden Fields
                            const hiddenFields = `
                                <input type="hidden" name="items[${itemCounter}][vehicleitemId]" value="${item.vehicleitemId}">
                                <input type="hidden" name="items[${itemCounter}][chassisNo]" value="">
                                <input type="hidden" name="items[${itemCounter}][batteryNo]" value="">
                                <input type="hidden" name="items[${itemCounter}][motorNo]" value="">
                                <input type="hidden" name="items[${itemCounter}][quantity]" value="1">
                                <input type="hidden" name="items[${itemCounter}][purchesePrice]" value="${item.purchasePrice}">
                                <input type="hidden" name="items[${itemCounter}][gstPercent]" value="${item.gstPercent}">
                                <input type="hidden" name="items[${itemCounter}][amount]" value="${item.purchasePrice}">
                                <input type="hidden" name="items[${itemCounter}][subsidy]" value="${item.subsidy}">
                            `;

                            $('#addPurchaseForm').append(hiddenFields);
                        }
                    });

                    // Remove placeholder
                    $('#purchaseDetailsTable tbody tr td[colspan="11"]').parent().remove();
                    $('#purchaseDetailsTable tbody').append(rowHtml);
                }
            });
        });

        let ACCOUNT_OPTIONS = []; // array of {id, accountName}
        function getAccount(paymentMode) {
            if (paymentMode == 'BANK') {
                groupId = 1;
            } else {
                groupId = 4;
            }
            return $.getJSON("{{ url('main-branch/create-account/group-account-list') }}/" + groupId)
                .done(function(list) {
                    ACCOUNT_OPTIONS = list || [];
                    const addSel = $('#accountId');
                    addSel.empty().append('<option value="">Select Account</option>');
                    ACCOUNT_OPTIONS.forEach(function(c) {
                        const opt = `<option value="${c.id}">${c.accountName}</option>`;
                        addSel.append(opt);
                    });
                }).fail(function() {
                    toastr.error('Failed to load account');
                });
        }

        getSupplierAccount();
        function getSupplierAccount(){
            $.ajax({
                url: "{{ route('main-branch.create-account.supplier-list') }}",
                method: 'GET',
                dataType: 'json'
            }).done(function(account) {
                let html = '<option value="">Select party</option>';
                account.forEach(function(ac) {
                    const balance = indian(ac.currentBalance);
                    html += `<option value="${ac.id}" data-left="${ac.accountName}" data-right="${balance} ${ac.currentDrOrCr}"> ${ac.accountName} </option>`;
                });
                $('#useraccountId').html(html).trigger('change.select2');

            }).fail(function() {
                console.error("Failed to load states.");
                $('#useraccountId').html('<option value="">Select party</option>').trigger('change.select2');
            });
        }

        isSameState = true; // default fallback
        $('#useraccountId').on('change', function () {
            const useraccountId = $(this).val();

            if (!useraccountId) {
                $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
                isSameState = true; // default fallback
                updateTotals();
                return;
            }

            $.ajax({
                url: `/main-branch/user-create-account/chcckState/${useraccountId}`,
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res && res.sameState !== undefined) {
                        isSameState = !!res.sameState; // ← SET THE FLAG HERE
                    } else {
                        isSameState = true; // fallback
                    }

                    // Now toggle UI
                    if (isSameState) {
                        $('#row_igst').addClass('hidden');
                        $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
                    } else {
                        $('#row_igst').removeClass('hidden');
                        $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
                    }

                    updateTotals(); // ← Recalculate with correct state
                },
                error: function () {
                    isSameState = true;
                    $('#row_igst').addClass('hidden');
                    $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
                    updateTotals();
                }
            });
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

        $(document).ready(function () {
            loadItemTable();
        });

        function loadItemTable() {
            $.ajax({
                url: "{{ route('main-branch.vehicle-item-get') }}",
                type: 'GET',
                success: function (items) {

                    let html = '';

                    if (items.length === 0) {
                        html = `
                            <tr>
                                <td colspan="6" class="text-center text-muted">No items found</td>
                            </tr>
                        `;
                    } else {
                        $.each(items, function (index, item) {
                            html += `
                                <tr class="itemRow"
                                    data-id="${item.id}"
                                    data-itemname="${item.itemName}"
                                    data-itemcode="${item.codeNo}"
                                    data-model="${item.modelName ?? ''}"
                                    data-variant="${item.variantName ?? ''}"
                                    data-colour="${item.colourName ?? ''}"
                                    data-taxslab="${item.purchasePriceTax}"
                                    data-exshowroomprice="${item.exShowroomPrice}"
                                    data-subsidy="${item.subsidy}"
                                    data-rate="${item.purchasePrice}">
                                    
                                    <td>
                                        <button type="button"
                                            class="btn btn-success btn-sm selectItemBtn">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                    </td>
                                    <td>${item.itemName}</td>
                                    <td>${item.modelName ?? ''}</td>
                                    <td>${item.codeNo ?? ''}</td>
                                    <td>${item.variantName ?? ''}</td>
                                    <td>${item.colourName ?? ''}</td>
                                </tr>
                            `;
                        });
                    }

                    $('#itemTableBody').html(html);
                }
            });
        }

        $('#useraccountId').select2({
            width: '100%',
            escapeMarkup: function(m) {
                return m;
            }, // if returning HTML string
            templateResult: function(data) {
                if (!data.id) return data.text;
                const $el = $(data.element);
                const leftText = $el.data('left') || data.text;

                // ← fixed: treat 0 as valid; only fallback if null/undefined/empty-string
                let rightText = $el.data('right');
                if (rightText === null || rightText === undefined || rightText === '') {
                    rightText = '';
                } else {
                    rightText = String(rightText); // convert to string so "0" displays
                }

                return `<div style="display:flex; justify-content:space-between; gap:8px;">
                            <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:70%;">${leftText}</span>
                            <small style="margin-left:auto; white-space:nowrap;">${rightText}</small>
                        </div>`;
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                const $el = $(data.element);
                return $el.data('left') || data.text;
            }
        });

        // when select2 or normal select changes
        $('#useraccountId').on('change', function() {
            const selected = $(this).find(':selected');
            const balance = selected.data('right'); // get balance value

            // handle undefined/null/empty balances
            const displayBalance = (balance !== undefined && balance !== null && balance !== '') ? balance : 0;

            // update label text with color
            $('#balanceLabel').html('<span style="color:#003399">Balance : </span> ' + displayBalance);
        });

        // --- Search in Vehicle Modal ---
        const searchInput = document.getElementById("itemSearch");
        const tableBody = document.getElementById("itemTableBody");

        if (searchInput && tableBody) {
            searchInput.addEventListener("keyup", function() {
                const searchTerm = this.value.toLowerCase();
                const rows = tableBody.getElementsByTagName("tr");

                for (let row of rows) {
                    const cells = Array.from(row.getElementsByTagName("td")).slice(1);
                    const match = cells.some(td =>
                        td.textContent.toLowerCase().includes(searchTerm)
                    );
                    row.style.display = match ? "" : "none";
                }
            });
        }

        $(document).on('click', '.selectItemBtn', function () {

            const row = $(this).closest('.itemRow'); // 👈 parent row

            const itemId = row.data('id');
            const itemName = row.data('itemname');
            const itemcode = row.data('itemcode');
            const model = row.data('model');
            const variant = row.data('variant');
            const colour = row.data('colour');
            const gstPercent = row.data('taxslab');
            const rate = row.data('rate');
            const exShowroomPrice = row.data('exshowroomprice');
            const subsidy = row.data('subsidy');

            // set values into main form
            $('#vehicleitemId').val(itemId);
            $('#itemCode').val(itemcode);
            $('#colourName').val(colour);
            $('#gstPercent').val(gstPercent);
            $('#purchesePrice').val(rate);
            $('#exShowroomPrice').val(exShowroomPrice);
            $('#subsidy').val(subsidy);
            $('#amount').val(rate);

            // ── Sync to mobile card fields ──
            $('#m_itemCode').val(itemcode);
            $('#m_colourName').val(colour);
            $('#m_gstPercent').val(gstPercent);
            $('#m_purchesePrice').val(rate);

            // close modal
            $('#vehicleModal').modal('hide');
        });

        // ====================== EDIT PURCHASE ORDER ITEM ======================
        $(document).on('click', '.btn-edit-po-item', function () {
            $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');

            const $row = $(this).closest('tr');
            const index = $row.data('index');

            $row.addClass('highlight-edit-row');

            // Get current values from row
            const itemName = $row.find('td').eq(0).text().trim();
            const itemCode = $row.find('td').eq(1).text().trim();
            const colour = $row.find('td').eq(2).text().trim();
            const chassisNo = $row.find('td').eq(3).text().trim();
            const batteryNo = $row.find('td').eq(4).text().trim();
            const motorNo = $row.find('td').eq(4).text().trim();
            const rate = parseFloat($row.find('td').eq(6).text().replace(/,/g, '')) || 0;
            const gstPercent = parseFloat($row.find('td').eq(7).text().replace('%', '')) || 0;
            const vehicleitemId = $(`input[name="items[${index}][vehicleitemId]"]`).val();

            // Set values back into the main input fields (exactly like when selecting from modal)
            $('#vehicleitemId').val(vehicleitemId);
            $('#itemCode').val(itemCode);
            $('#colourName').val(colour);
            $('#chassisNo').val(chassisNo);
            $('#batteryNo').val(batteryNo);
            $('#motorNo').val(motorNo);
            $('#purchesePrice').val(rate);
            $('#gstPercent').val(gstPercent);
            $('#amount').val(rate);

             // ── Sync to mobile card fields ──
            $('#m_itemCode').val(itemCode);
            $('#m_colourName').val(colour);
            $('#m_chassisNo').val(chassisNo);
            $('#m_batteryNo').val(batteryNo);
            $('#m_motorNo').val(motorNo);
            $('#m_gstPercent').val(gstPercent);
            $('#m_purchesePrice').val(rate);

            // Store the editing index so we know we are in edit mode
            $('#addPurchaseForm').data('editingIndex', index);

        });

        // === MAIN CHANGE: Add item locally without AJAX ===
        
        $('#addPurchaseItemMobile').on('click', function () {
            // Copy mobile values to the desktop hidden inputs
            $('#chassisNo').val($('#m_chassisNo').val());
            $('#batteryNo').val($('#m_batteryNo').val());
            $('#motorNo').val($('#m_motorNo').val());
            $('#purchesePrice').val($('#m_purchesePrice').val());
            $('#amount').val($('#m_purchesePrice').val());
            // Trigger the existing desktop add logic
            $('#addPurchaseItem').trigger('click');
        });

        $('#addPurchaseItem').on('click', function() {
            // Trigger validation for purchesePrice
            if (!$('#purchesePrice').valid()) {
                return; // validation fail → row add nahi hoga
            }
            
            // Get values
            const itemId = $('#vehicleitemId').val();
            const itemName = $('#vehicleModal').find(`tr[data-id="${itemId}"]`).data('itemname') || 
                            $('#purchaseDetailsTable tbody tr').find('td:first').text() || 'Unknown Item';
            
            const itemCode = $('#itemCode').val();
            const colour = $('#colourName').val();
            const chassisNo = $('#chassisNo').val().trim().toUpperCase();
            const batteryNo = $('#batteryNo').val().trim().toUpperCase();
            const motorNo = $('#motorNo').val().trim().toUpperCase();
            const rate = parseFloat($('#purchesePrice').val()) || 0;
            const subsidy = parseFloat($('#subsidy').val()) || 0;
            const gstPercent = parseFloat($('#gstPercent').val()) || 0;

            // Basic validation
            if (!itemId) {
                toastr.error('Please select a vehicle from the list');
                return;
            }
            if (!chassisNo || !batteryNo || !motorNo) {
                toastr.error('Chassis No, Battery No and Motor No are required');
                return;
            }
            if (rate <= 0) {
                toastr.error('Invalid rate');
                return;
            }

            // 1. Local duplicate check (fast)
            if ($(`#purchaseDetailsTable tbody tr[data-chassis="${chassisNo}"]`).length) {
                toastr.error('This Chassis No is already added in this bill!');
                return;
            }
            if ($(`#purchaseDetailsTable tbody tr[data-battery="${batteryNo}"]`).length) {
                toastr.error('This battery No is already added in this bill!');
                return;
            }
            if ($(`#purchaseDetailsTable tbody tr[data-motor="${motorNo}"]`).length) {
                toastr.error('This motor No is already added in this bill!');
                return;
            }

            const editingIndex = $('#addPurchaseForm').data('editingIndex');

            // 2. Database duplicate check (secure)
            $.ajax({
                url: "{{ route('main-branch.purchase.check_duplicate_chassis_battery') }}", // You need this route
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    chassisNo: chassisNo,
                    batteryNo: batteryNo,
                    motorNo: motorNo,
                },
                success: function(res) {
                    if (res.exists) {
                        let msg = '';
                        if (res.chassis_exists && res.battery_exists && res.motor_exists) {
                            msg = 'Chassis No, Battery No, and Motor No already exist in another purchase.';
                        } 
                        else if (res.chassis_exists && res.battery_exists) {
                            msg = `Chassis No "${chassisNo}" and Battery No "${batteryNo}" already exist in another purchase.`;
                        } 
                        else if (res.chassis_exists && res.motor_exists) {
                            msg = `Chassis No "${chassisNo}" and Motor No "${motorNo}" already exist in another purchase.`;
                        } 
                        else if (res.battery_exists && res.motor_exists) {
                            msg = `Battery No "${batteryNo}" and Motor No "${motorNo}" already exist in another purchase.`;
                        } 
                        else if (res.chassis_exists) {
                            msg = `Chassis No "${chassisNo}" already exists in another purchase.`;
                        } 
                        else if (res.battery_exists) {
                            msg = `Battery No "${batteryNo}" already exists in another purchase.`;
                        } 
                        else if (res.motor_exists) {
                            msg = `Motor No "${motorNo}" already exists in another purchase.`;
                        }

                        toastr.error(msg);
                        return;
                    }

                    if (editingIndex) {
                        editItemToTableAndForm()
                    }else{
                        // If no duplicate → proceed to add
                        addItemToTableAndForm();
                    }
                },
                error: function() {
                    toastr.error('Failed to check duplicate. Please try again.');
                },
            });

            // Local function to add item after duplicate check passes
            function addItemToTableAndForm() {
                itemCounter++;

                // Add Row
                const rowHtml = `
                    <tr data-index="${itemCounter}" data-chassis="${chassisNo}" data-battery="${batteryNo}" data-motor="${motorNo}">
                        <td>${itemName}</td>
                        <td>${itemCode}</td>
                        <td>${colour}</td>
                        <td>${chassisNo}</td>
                        <td>${batteryNo}</td>
                        <td>${motorNo}</td>
                        <td class="text-center">1</td>
                        <td class="text-end">${rate.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                        <td class="text-center">${gstPercent}%</td>
                        <td class="text-end">${rate.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger btn-remove-item">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;

                // Remove placeholder
                $('#purchaseDetailsTable tbody tr td[colspan="11"]').parent().remove();
                $('#purchaseDetailsTable tbody').append(rowHtml);

                // Add Hidden Fields
                const hiddenFields = `
                    <input type="hidden" name="items[${itemCounter}][vehicleitemId]" value="${itemId}">
                    <input type="hidden" name="items[${itemCounter}][chassisNo]" value="${chassisNo}">
                    <input type="hidden" name="items[${itemCounter}][batteryNo]" value="${batteryNo}">
                    <input type="hidden" name="items[${itemCounter}][motorNo]" value="${motorNo}">
                    <input type="hidden" name="items[${itemCounter}][quantity]" value="1">
                    <input type="hidden" name="items[${itemCounter}][purchesePrice]" value="${rate}">
                    <input type="hidden" name="items[${itemCounter}][gstPercent]" value="${gstPercent}">
                    <input type="hidden" name="items[${itemCounter}][amount]" value="${rate}">
                    <input type="hidden" name="items[${itemCounter}][subsidy]" value="${subsidy}">
                `;

                $('#addPurchaseForm').append(hiddenFields);

                // Update totals
                updateTotals();

                // Reset inputs
                resetFormValue();

                toastr.success('Vehicle added successfully!');
            }

            function editItemToTableAndForm() {
                const $row = $(`#purchaseDetailsTable tbody tr[data-index="${editingIndex}"]`);

                if ($row.length) {
                    // Update Table Row
                    $row.find('td').eq(3).text(chassisNo);   // Chassis
                    $row.find('td').eq(4).text(batteryNo);   // Battery
                    $row.find('td').eq(5).text(motorNo);   // Battery
                    $row.find('td').eq(7).text(rate.toLocaleString('en-IN', {minimumFractionDigits: 2})); // Rate
                    $row.find('td').eq(9).text(rate.toLocaleString('en-IN', {minimumFractionDigits: 2})); // Amount

                    // Update data attributes
                    $row.attr('data-chassis', chassisNo);   // HTML attribute
                    $row.attr('data-battery', batteryNo);   // HTML attribute
                    $row.attr('data-motor', motorNo);   // HTML attribute
                    $row.data('chassis', chassisNo);        // jQuery data cache
                    $row.data('battery', batteryNo);        // jQuery data cache
                    $row.data('motor', motorNo);        // jQuery data cache

                    // Update Hidden Fields
                    $(`input[name="items[${editingIndex}][chassisNo]"]`).val(chassisNo);
                    $(`input[name="items[${editingIndex}][batteryNo]"]`).val(batteryNo);
                    $(`input[name="items[${editingIndex}][motorNo]"]`).val(motorNo);
                    $(`input[name="items[${editingIndex}][purchesePrice]"]`).val(rate);
                    $(`input[name="items[${editingIndex}][amount]"]`).val(rate);

                    toastr.success('Item updated successfully!');
                }

                // Reset edit mode
                resetFormValue();
                updateTotals();
            }
        });

        // Remove item row & hidden fields with Swal confirmation
        $(document).on('click', '.btn-remove-item', function () {

            const $btn = $(this);
            const $row = $btn.closest('tr');
            const chassisNo = $row.data('chassis');
            const itemIndex = $row.data('index');

            Swal.fire({
                text: "Are you sure you want to delete this item?",
                icon: "question",
                showCancelButton: true,
                cancelButtonText: 'No',
                buttonsStyling: false,
                confirmButtonText: "Yes",
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function (result) {

                if (!result.isConfirmed) return;

                // Remove table row
                $row.remove();

                // Remove related hidden inputs
                $(`#addPurchaseForm input[name^="items[${itemIndex}]"]`).remove();

                // Update totals
                updateTotals();

                // Show placeholder if table empty
                if ($('#purchaseDetailsTable tbody tr').length === 0) {
                    $('#purchaseDetailsTable tbody').html(`
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                <img src="{{ asset('assets/img/not_found.png') }}">
                            </td>
                        </tr>
                    `);
                }

            });
        });


        $('#freightCharge, #insurance, #otherCharge').on('input', updateTotals);
        $(document).on('click', '.btn-remove-item', updateTotals);

        function updateTotals() {
            let totalQty           = 0;
            let totalPurchasePrice = 0;
            let totalSubsidy       = 0;  // ← NEW

            const freightCharge         = parseFloat($('#freightCharge').val()) || 0;
            const insurance             = parseFloat($('#insurance').val())     || 0;
            const otherCharge           = parseFloat($('#otherCharge').val())   || 0;
            const freightInsuranceOther = freightCharge + insurance + otherCharge;

            // 1. Remove previously calculated hidden fields
            $('input[name^="items["][name$="][otherChargesPercentage]"],' +
            'input[name^="items["][name$="][otherChargesAmount]"],' +
            'input[name^="items["][name$="][gstAmount]"],' +
            'input[name^="items["][name$="][netAmount]"]').remove();

            // 2. First pass: collect items + totalPurchasePrice + totalSubsidy
            const itemsData = [];

            $('#purchaseDetailsTable tbody tr').each(function () {
                if ($(this).find('td[colspan="11"]').length) return; // skip placeholder

                totalQty++;

                const $row      = $(this);
                const itemIndex = $row.data('index');

                const rateText = $row.find('td').eq(7).text().replace(/,/g, '');
                const gstText  = $row.find('td').eq(8).text().replace('%', '').trim();

                const purchesePrice = parseFloat(rateText) || 0;
                const gstPercent    = parseFloat(gstText)  || 0;

                // Subsidy: hidden input se lo
                const subsidy = parseFloat($(`input[name="items[${itemIndex}][subsidy]"]`).val()) || 0;

                totalPurchasePrice += purchesePrice;
                totalSubsidy       += subsidy;          // ← accumulate

                itemsData.push({ itemIndex, purchesePrice, gstPercent, subsidy });
            });

            // 3. Second pass: per-item GST + other charges
            let totalOtherCharges = 0;
            let totalGstAmount    = 0;

            itemsData.forEach(item => {
                let otherChargesPercentage = 0;
                let otherChargesAmount     = 0;
                let gstAmount              = 0;
                let netAmount              = item.purchesePrice;

                if (freightInsuranceOther > 0 && totalPurchasePrice > 0) {
                    otherChargesPercentage = (item.purchesePrice / totalPurchasePrice) * 100;
                    otherChargesAmount     = (freightInsuranceOther * otherChargesPercentage) / 100;

                    const taxableAmount = item.purchesePrice + otherChargesAmount;
                    gstAmount           = (taxableAmount * item.gstPercent) / 100;
                    netAmount           = taxableAmount + gstAmount;

                    totalOtherCharges += otherChargesAmount;
                } else {
                    gstAmount = (item.purchesePrice * item.gstPercent) / 100;
                    netAmount = item.purchesePrice + gstAmount;
                }

                totalGstAmount += gstAmount;

                otherChargesPercentage = Number(otherChargesPercentage.toFixed(4));
                otherChargesAmount     = Number(otherChargesAmount.toFixed(2));
                gstAmount              = Number(gstAmount.toFixed(2));
                netAmount              = Number(netAmount.toFixed(2));

                $('#addPurchaseForm').append(`
                    <input type="hidden" name="items[${item.itemIndex}][otherChargesPercentage]" value="${otherChargesPercentage}">
                    <input type="hidden" name="items[${item.itemIndex}][otherChargesAmount]"     value="${otherChargesAmount}">
                    <input type="hidden" name="items[${item.itemIndex}][gstAmount]"              value="${gstAmount}">
                    <input type="hidden" name="items[${item.itemIndex}][netAmount]"              value="${netAmount}">
                `);
            });

            // 4. Grand total
            // newTaxableValue = purchasePrice + otherCharges
            const newTaxableValue = totalPurchasePrice + totalOtherCharges;

            // beforeSubsidy = newTaxableValue + GST
            const beforeSubsidy   = newTaxableValue + totalGstAmount;

            // grandTotal = beforeSubsidy - totalSubsidy  ← subsidy deduct
            const grandTotal      = beforeSubsidy - totalSubsidy;

            // CGST / SGST / IGST split
            let cgstAmount = 0, sgstAmount = 0, igstAmount = 0;
            if (isSameState && totalGstAmount > 0) {
                cgstAmount = totalGstAmount / 2;
                sgstAmount = totalGstAmount / 2;
            } else if (totalGstAmount > 0) {
                igstAmount = totalGstAmount;
            }

            // Round off (0.50 rule)
            const roundedTotal   = Math.round(grandTotal);
            const roundOffAmount = Number((roundedTotal - grandTotal).toFixed(2));

            $('#roundAmount').val(roundOffAmount.toFixed(2));

            // 5. Update UI
            $('#totalQuantity').text(totalQty);
            $('#totalAmount').text(totalPurchasePrice.toLocaleString('en-IN', { minimumFractionDigits: 2 }));

            // Hidden fields for backend
            $('#totalValue').val(totalPurchasePrice);
            $('#freightInsuranceOther').val(freightInsuranceOther);
            $('#newTaxbleValue').val(newTaxableValue);
            $('#gstAmount').val(totalGstAmount);
            $('#cgstAmount').val(cgstAmount);
            $('#sgstAmount').val(sgstAmount);
            $('#igstAmount').val(igstAmount);
            $('#totalSubsidy').val(totalSubsidy);        // ← subsidy hidden field
            $('#actualGroundTotal').val(grandTotal);
            $('#groundTotal').val(roundedTotal);

            // RHS display
            $('#rhs_totalValue').text('₹ '              + totalPurchasePrice.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_freightInsuranceOther').text('₹ '   + freightInsuranceOther.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_newTaxableValue').text('₹ '         + newTaxableValue.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_gstAmount').text('₹ '               + totalGstAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_cgstAmount').text('₹ '              + cgstAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_sgstAmount').text('₹ '              + sgstAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_igstAmount').text('₹ '              + igstAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
            $('#rhs_totalSubsidy').text('₹ '            + totalSubsidy.toLocaleString('en-IN', { minimumFractionDigits: 2 }));  // ← PM E-Drive
            $('#rhs_grandTotal').text('₹ '              + roundedTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 }));

            // GST row visibility
            if (igstAmount > 0.01) {
                $('#row_igst').removeClass('hidden');
                $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
            } else if (totalGstAmount > 0.01) {
                $('#row_igst').addClass('hidden');
                $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
            }
        }

        $('#purchesePrice').on('keyup change', function () {
            $(this).valid(); // trigger validation instantly
            $('#amount').val($(this).val());
        });

        // Custom validation method
       // Purchase price must NOT be greater than Ex-showroom price
        $.validator.addMethod("lessThanOrEqual", function (value, element, param) {
            var target = $(param).val();

            if (this.optional(element)) return true;
            if (target === "" || target === null) return true;

            return parseFloat(value) <= parseFloat(target);
        }, "Purchase price cannot be greater than Ex-showroom price");

        // Add finance validation
        $('#addPurchaseForm').validate({
            rules: {
                date: {
                    required: true,
                },
                purchaseDate: {
                    required: true,
                },
                terms: {
                    required: true,
                },
                useraccountId: {
                    required: true,
                },
                purchaseorderId: {
                    required: true,
                },
                accountId: {
                    required: true,
                },
                branchId: {
                    required: true,
                },
                dueDate: {
                    required: true,
                },
                purchaseBillNo: {
                    required: true,
                },
                purchesePrice: {
                    number: true,
                    lessThanOrEqual: "#exShowroomPrice"
                }
            },
            messages: {
                date: {
                    required: "Please select Date",
                },
                purchaseDate: {
                    required: "Please select purchase Date",
                },
                terms: {
                    required: "Please select Terms",
                },
                useraccountId: {
                    required: "Please select Party",
                },
                purchaseorderId: {
                    required: "Please select purchase order",
                },
                accountId: {
                    required: "Please select bank",
                },
                branchId: {
                    required: "Please select Branch",
                },
                dueDate: {
                    required: "Please select Due Date",
                },
                purchaseBillNo: {
                    required: "Please enter purchase Bill No",
                },
                purchesePrice: {
                    number: "Please enter a valid amount",
                    lessThanOrEqual: "Purchase price should not be greater than Ex-showroom price"
                }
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

                // Step 1: Check if at least one item exists
                const hasItems = $('#purchaseDetailsTable tbody tr').not(':has(td[colspan="11"])').length > 0;
                if (!hasItems) {
                    toastr.error('Please add at least one vehicle/item before saving the purchase bill.');
                    return;
                }

                // Step 2: NEW VALIDATION - Check Chassis No & Battery No in ALL rows
                let hasEmptyChassisOrBattery = false;
                let errorMessages = [];

                $('#purchaseDetailsTable tbody tr').each(function () {
                    // Skip placeholder row
                    if ($(this).find('td[colspan="11"]').length > 0) return;

                    const chassisNo = $(this).find('td').eq(3).text().trim();   // 4th column (index 3)
                    const batteryNo = $(this).find('td').eq(4).text().trim();   // 5th column (index 4)
                    const motorNo = $(this).find('td').eq(5).text().trim();   // 5th column (index 4)

                    if (!chassisNo) {
                        hasEmptyChassisOrBattery = true;
                        errorMessages.push("Chassis No is required in one or more items.");
                    }
                    if (!batteryNo) {
                        hasEmptyChassisOrBattery = true;
                        errorMessages.push("Battery No is required in one or more items.");
                    }
                    if (!motorNo) {
                        hasEmptyChassisOrBattery = true;
                        errorMessages.push("Motor No is required in one or more items.");
                    }
                });

                if (hasEmptyChassisOrBattery) {
                    // Show unique error messages
                    const uniqueErrors = [...new Set(errorMessages)];
                    uniqueErrors.forEach(msg => toastr.error(msg));
                    
                    // Optional: Highlight rows with empty values
                    $('#purchaseDetailsTable tbody tr').each(function () {
                        const chassis = $(this).find('td').eq(3).text().trim();
                        const battery = $(this).find('td').eq(4).text().trim();
                        const motor = $(this).find('td').eq(5).text().trim();
                        if (!chassis || !battery || !motor) {
                            $(this).addClass('table-danger'); // red highlight
                        }
                    });

                    return; // Stop form submission
                }

                // Remove any previous red highlight if validation passed
                $('#purchaseDetailsTable tbody tr').removeClass('table-danger');

                let terms = $('#terms').val();
                let mode  = $('input[name="mode"]:checked').val();
                let chequeNo   = $('#chequeNo').val().trim();
                let chequeDate = $('#chequeDate').val().trim();
                let chequeClearDate  = $('#chequeClearDate').val().trim();
                let bankNarration  = $('#bankNarration').val().trim();

                // Only when Terms = Bank AND mode = CHEQUE
                if (terms === 'Bank' && mode === 'CHEQUE') {

                    // If ALL THREE are empty → open modal
                    if (chequeNo === "" && chequeDate === "" && chequeClearDate === "") {
                        $('#add-bank-details').modal('show');
                        return;
                    }
                }

                const fd = new FormData(form);

                // Add fields manually
                fd.append('mode', mode);
                fd.append('chequeNo', chequeNo);
                fd.append('chequeDate', chequeDate);
                fd.append('chequeClearDate', chequeClearDate);
                fd.append('bankNarration', bankNarration);

                $.ajax({
                    url: "{{ route('main-branch.vehicle-purchase-entry.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addPurchaseSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#addPurchaseForm .is-valid, #addPurchaseForm .is-invalid')
                            .removeClass('is-valid is-invalid');

                        if (res && res.status) {
                            // redirect after success
                            window.toastr?.success(res.message) || alert(res.message);
                            window.location.href = "{{ route('main-branch.vehicle-purchase') }}";
                            return;
                        }

                        // fallback success
                        window.toastr?.success('Purchase saved') || alert('Purchase saved');
                        window.location.href = "{{ route('main-branch.vehicle-purchase') }}";
                    },

                    error: function(xhr) {
                        let msg = "Error saving purchase";

                        // Try parse JSON
                        if (xhr.responseJSON) {
                            const json = xhr.responseJSON;

                            // 422 validation errors
                            if (xhr.status === 422 && json.errors) {
                                const errs = json.errors;

                                Object.keys(errs).forEach(function(k) {
                                    const el = $(`[name="${k}"]`);
                                    const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];

                                    if (el.length) {
                                        el.addClass('is-invalid');
                                        const target = $(`#add-${(el.attr('id') || k)}-error`);

                                        if (target.length) {
                                            target.removeClass('d-none').text(errMsg);
                                        } else {
                                            $('<span class="text-danger small">'+errMsg+'</span>').insertAfter(el);
                                        }
                                    }
                                });

                                // Show validation general message if exists
                                if (json.message) msg = json.message;

                                window.toastr.error(msg);
                                return;
                            }

                            // Non-validation error message (your case)
                            if (json.message) {
                                msg = json.message;
                            }
                        }

                        window.toastr.error(msg);
                    },
                    complete: function() {
                        $('#addPurchaseSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add item end

        function parseNumber(val) {
            if (val === null || val === undefined) return NaN;
            return Number(String(val).replace(/,/g, '').replace(/%/g, '').trim());
        }

        function formatCurrency(num) {
            if (num === null || num === undefined || isNaN(Number(num))) return '';
            return Number(num).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // ---------- Reset top input fields ----------
        function resetFormValue() {
            $('#vehicleitemId, #itemCode, #colourName, #chassisNo, #batteryNo, #motorNo, #purchesePrice, #gstPercent, #amount').val('');
            // Mobile card fields
            $('#m_itemCode, #m_colourName, #m_chassisNo, #m_batteryNo, #m_motorNo, #m_purchesePrice, #m_gstPercent').val('');

            $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        }


        // helper: format number as ₹ with 2 decimals and thousands separator
        function formatRupee(value) {
            const n = Number(value) || 0;
            return '₹ ' + n.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function loadModels() {
            return $.getJSON("{{ route('main-branch.model.list') }}")
                .done(function(list) {
                    MODELS_OPTIONS = list || [];
                    const addSel = $('#add_modelsId');
                    const editSel = $('#edit_modelsId');
                    addSel.empty().append('<option value="">Select Models</option>');
                    editSel.empty().append('<option value="">Select Models</option>');
                    MODELS_OPTIONS.forEach(function(m) {
                        const opt = `<option value="${m.id}">${m.modelName}</option>`;
                        addSel.append(opt);
                        editSel.append(opt);
                    });
                }).fail(function() {
                    toastr.error('Failed to load model');
                });
        }

        loadModels();

        // When country changes -> load states
        $('#add_modelsId').on('change', function() {

            const modelsId = $(this).val();

            // Reset state and city selectors
            $('#add_variantId').html('<option value="">Loading…</option>').trigger('change.select2');
            $('#add_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            $('#add_taxSlab').val('');
            $('#add_purchesePrice').val('');
            $('#add_purchesePriceTax').val('');

            if (!modelsId) {
                $('#add_variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
                return;
            }

            $.ajax({
                url: "{{ route('main-branch.variant.list') }}?modelsId=" + modelsId,
                method: 'GET',
                dataType: 'json'
            }).done(function(variant) {
                let html = '<option value="">Select State</option>';
                variant.forEach(function(v) {
                    html += `<option value="${v.id}" data-purchasePrice="${v.purchasePrice}" data-purchasePriceTax="${v.purchasePriceTax}">${v.variantName}</option>`;
                });
                $('#add_variantId').html(html).trigger('change.select2');

            }).fail(function() {
                console.error("Failed to load states.");
                $('#add_variantId').html('<option value="">Select variant</option>').trigger('change.select2');
            });
        });

        // When state changes -> load cities + set state code
        $('#add_variantId').on('change', function() {
            const variantId = $(this).val();

            const selected = $(this).find(':selected');

            const purchasePrice = selected.data('purchaseprice');       // data-purchasePrice
            const purchasePriceTax = selected.data('purchasepricetax'); // data-purchasePriceTax
            const purchasePriceAmount = purchasePrice * (purchasePriceTax / 100);
            const PurchasePriceFinal = parseFloat(purchasePrice) + parseFloat(purchasePriceAmount);
            
            $('#add_colourId').html('<option value="">Loading…</option>').trigger('change.select2');

            // Set values in inputs
            $('#add_purchesePrice').val(purchasePrice || '');
            $('#add_taxSlab').val(purchasePriceTax + ' %' || '');
            $('#add_purchesePriceTax').val(PurchasePriceFinal || '');

            if (!variantId) {
                $('#add_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
                return;
            }

            $.ajax({
                url: "{{ route('main-branch.colour.list') }}?variantId=" + variantId,
                method: 'GET',
                dataType: 'json'
            }).done(function(cities) {
                let html = '<option value="">Select Colour</option>';
                cities.forEach(function(c) {
                    html += `<option value="${c.id}">${c.colourName}</option>`;
                });
                $('#add_colourId').html(html).trigger('change.select2');

            }).fail(function() {
                console.error("Failed to load cities.");
                $('#add_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            });
        });

        $('#add_modelType').on('change', function() {
            var add_modelType = $('#add_modelType').val();

            if(add_modelType == 'Scooter'){
                $('#vehicleTypeDiv').css('display', 'none'); // hide using style attribute
                $('#add_vehicleType').val('');
            } else {
                $('#vehicleTypeDiv').css('display', 'block'); // show using style attribute
                $('#add_vehicleType').val('2 Wheeler');
            }
            
        });

        // Add finance validation
        $('#addItemForm').validate({
            rules: {
                modelsId: {
                    required: true,
                },
                variantId: {
                    required: true,
                },
                colourId: {
                    required: true,
                },
                itemName: {
                    required: true,
                },
                codeNo: {
                    required: true,
                },
                shortName: {
                    required: true,
                },
                HSNCode: {
                    required: true,
                },
                taxSlab: {
                    required: true,
                },
                vehiclegroupId: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                withBattery: {
                    required: true,
                },
                modelType: {
                    required: true,
                },
                vehicleType: {
                    required: true,
                },
                typeofFuel: {
                    required: true,
                },
                batteryCapacity: {
                    required: true,
                },
                purchesePrice: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                modelsId: {
                    required: "Please select Model",
                },
                variantId: {
                    required: "Please select Variant",
                },
                colourId: {
                    required: "Please select Colour",
                },
                itemName: {
                    required: "Please enter item name",
                },
                codeNo: {
                    required: "Please enter code No",
                },
                shortName: {
                    required: "Please enter short name",
                },
                HSNCode: {
                    required: "Please enter HSN code",
                },
                taxSlab: {
                    required: "Please select tax slab",
                },
                vehiclegroupId: {
                    required: "Please select list of group",
                },
                unit: {
                    required: "Please select unit",
                },
                withBattery: {
                    required: "Please select with battery",
                },
                modelType: {
                    required: "Please select model type",
                },
                vehicleType: {
                    required: "Please select vehicle type",
                },
                typeofFuel: {
                    required: "Please select type of fuel",
                },
                batteryCapacity: {
                    required: "Please enter battery capacity",
                },
                purchesePrice: {
                    required: "Please enter purchese price",
                    number: "Please enter only number",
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
                fd.set('status', $('#status-add').is(':checked') ? 1 : 0);

                $.ajax({
                    url: "{{ route('main-branch.create-item.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addItemSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-item').modal('hide');
                        $('#vehicleModal').modal('show');
                        form.reset();
                        $('#addItemForm').validate().resetForm();
                        $('#addItemForm .is-valid, #addItemForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Item added') || alert('Item added');
                        }
                        loadItemTable();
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
                            window.toastr?.error('Error adding item') || alert('Error adding item');
                        }
                    },
                    complete: function() {
                        $('#addItemSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add item end


    function getNameField(obj) { return obj.name ?? obj.stateName ?? obj.cityName ?? ''; }
    $('#countryId, #stateId, #cityId, #districtId').select2({ width: '100%' });

    // country -> states
    $('#countryId').on('change', function(){
        const countryId = $(this).val();
        $('#stateId').html('<option value="">Loading…</option>').trigger('change');
        $('#cityId').html('<option value="">Select City</option>').trigger('change');
        $('#districtId').html('<option value="">Select District</option>').trigger('change');
        $('#stateCode').val('');
        if (!countryId) { $('#stateId').html('<option value="">Select State</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/states') }}/" + countryId)
            .done(function(states){
                let html = '<option value="">Select State</option>';
                states.forEach(function(s){
                    const code = s.iso2 ?? '';
                    const name = getNameField(s);
                    html += `<option value="${s.id}" data-code="${code}">${name}</option>`;
                });
                $('#stateId').html(html).trigger('change');
            })
            .fail(function(){
                $('#stateId').html('<option value="">Select State</option>').trigger('change');
                console.error('Failed loading states');
            });
    });

    // state -> cities + stateCode
    $('#stateId').on('change', function(){
        const stateId = $(this).val();
        $('#cityId').html('<option value="">Loading…</option>').trigger('change');
        $('#districtId').html('<option value="">Loading…</option>').trigger('change');

        const selCode = $('#stateId option:selected').data('code') || '';
        $('#stateCode').val(selCode);

        if (!stateId) { $('#cityId').html('<option value="">Select City</option>').trigger('change'); return; }
        if (!stateId) { $('#districtId').html('<option value="">Select District</option>').trigger('change'); return; }

        $.getJSON("{{ url('/api/cities') }}/" + stateId)
            .done(function(cities){
                let html = '<option value="">Select City</option>';
                cities.forEach(function(c){ html += `<option value="${c.id}">${getNameField(c)}</option>`; });
                $('#cityId').html(html).trigger('change');
                $('#districtId').html(html).trigger('change');

            })
            .fail(function(){   
                $('#cityId').html('<option value="">Select City</option>').trigger('change');
                $('#districtId').html('<option value="">Select District</option>').trigger('change');
                console.error('Failed loading cities');
            });
    });

    // set country select (it is server-rendered). Trigger change to load states
    $('#countryId').val(101).trigger('change');

    $('#addCreateAccountForm').validate({
        rules: {
            accountName: { required: true, minlength: 2 },
            address1: { required: true, minlength: 2 },
            countryId: { required: true },
            districtId: { required: true },
            cityId: { required: true },
            stateId: { required: true },
            groupId: { required: true },
            GSTNo: {
                required: function () {
                    return $('#addCreateAccountForm input[name="accountType"]:checked').val() === 'B2B';
                },
                minlength: 15,
                maxlength: 15
            },
            openingBalance: { number: true },
            mobileNo: { required: true, number: true, minlength: 10, maxlength: 10  },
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
            if (target.length) { target.removeClass('d-none').html(error.text()); }
            else { error.insertAfter(element); }
        },
        highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el){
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
            let url = "{{ route('main-branch.user-create-account.store') }}";

            $('#addCreateAccountSubmitBtn').prop('disabled', true);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function(res){
                    $('#create-account').modal('hide');
                    form.reset();
                    $('#addCreateAccountForm').validate().resetForm();
                    $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid').removeClass('is-valid is-invalid');
                    if (res && res.success) { toastr.success(res.success); }
                    else if (res && res.message) { toastr.success(res.message); }
                    else { toastr.success('Saved successfully'); }
                    
                    getSupplierAccount();
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        toastr.error('Save failed. Please try again.');
                    }
                },
                complete: function(){ $('#addCreateAccountSubmitBtn').prop('disabled', false); }
            });
        }
    });

    }); // end ready
</script>
@endpush