@extends('layouts.app')
@section('title', 'Sales Entry V2')

@section('content')
<style>
    /* Make the main container exactly fit the screen, no page scroll */
    .pos-container { 
        display: flex; 
        gap: 20px; 
        height: calc(100vh - 210px);
        overflow: hidden; 
    }
        
    .pos-left { 
        width: 70%;
        display: flex; 
        flex-direction: column; 
        overflow: hidden; 
    }
        
    .item-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); 
        gap: 15px; 
        overflow-y: auto;
        padding-right: 5px;
        align-content: start;
    }
        
    .pos-right { 
        width: 30%;
        min-width: 400px;
        display: flex; 
        flex-direction: column; 
        background: #fff; 
        border-radius: 8px; 
        padding: 15px; 
        box-shadow: 0 0 10px rgba(0,0,0,0.05); 
        overflow: hidden; 
    }

    .item-card { 
        border: 1px solid #e0e0e0; 
        border-radius: 12px;
        padding: 12px; 
        cursor: pointer; 
        transition: all 0.2s; 
        background: #f8f9fa;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .item-card:hover { 
        border-color: #003399; 
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,51,153,0.1); 
        transform: translateY(-2px); 
    }
    .item-card .item-name { font-weight: bold; font-size: 14px; color: #333; margin-bottom: 4px; }
    .item-card .item-meta { font-size: 11px; color: #666; margin-bottom: 2px; }
    .item-card .item-price { font-weight: bold; font-size: 15px; color: #003399; margin-top: 8px; }
    
    .form-label { font-size: 12px; margin-bottom: 2px; font-weight: 600; color: #555; }
    .form-control, .form-select { font-size: 13px; padding: 6px 10px; }
    
    .custom-table th { font-size: 12px; }
    .custom-table td { font-size: 12px; padding: 6px; }

    .pos-right .form-control, 
    .pos-right .form-select, 
    .pos-right .input-group-text {
        border: 1px solid #333 !important;
    }

    #narration {
        height: 38px !important;
    }
    
    #partyDiv .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #333 !important;
    }
    #partyDiv .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
    }
    #partyDiv .select2-container .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
    
    #add-party-btn {
        height: 38px;
        padding: 0 12px;
        border: 1px solid #333 !important;
    }

    .pos-right .form-control, .pos-right .form-select, .pos-right .input-group-text {
        border: 1px solid #333 !important;
    }

    /* Compact Type select */
    .row-type {
        font-size: 11px !important;
        padding: 2px 4px !important;
        height: 26px !important;
        border: 1px solid #ccc !important;
    }

</style>

<div class="page-wrapper bg-light-blue">
    <div class="content p-3">
        
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary text-white rounded p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="ti ti-file-invoice fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: #333;">Sales Entry</h5>
                        <small class="text-muted">Point of Sale</small>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center text-muted">
                    <i class="ti ti-calendar-event me-2 fs-5"></i>
                    <span class="fw-semibold" style="font-size: 14px;">{{ date('D, d M Y') }}</span>
                </div>
                <a href="#" id="backBtn" data-url="{{ route('spare-part.sales-register') }}" class="btn btn-primary border shadow-sm px-3">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <form id="addPurchaseForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="pos-container">
                
                <!-- LEFT SIDE: Item Cards -->
                <div class="pos-left">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="position-relative flex-grow-1">
                            <input type="text" id="itemSearchV2" class="form-control py-2 ps-5" placeholder="Search by name, HSN, barcode, size, color...">
                            <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 1.3rem;"></i>
                        </div>
                        
                        <div class="btn-group border rounded">
                            <button type="button" class="btn btn-light active"><i class="ti ti-layout-grid"></i></button>
                            <button type="button" class="btn btn-light"><i class="ti ti-list"></i></button>
                        </div>
                        <span class="text-muted fw-bold" style="font-size: 13px;">{{ count($itemsList) }} items</span>
                    </div>

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="position-relative flex-grow-1">
                            <input type="text" id="barcode" class="form-control py-2 ps-5" placeholder="Scan barcode here (Enter to confirm)" name="barcode">
                            <i class="ti ti-barcode position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 1.3rem;"></i>
                        </div>
                    </div>
                    
                    <div class="item-grid" id="itemGrid">
                        @foreach($itemsList as $item)
                        <div class="item-card" 
                             data-id="{{ $item->id }}" 
                             data-name="{{ $item->itemName }}" 
                             data-code="{{ $item->codeNo }}"
                             data-barcode="{{ $item->barcode }}"
                             data-hsn="{{ $item->HSNCode }}"
                             data-tax="{{ $item->taxSlab }}"
                             data-price="{{ $item->salesPrice }}"
                             data-branch-price="{{ $item->branchPrice }}"
                             data-unit="{{ $item->unit }}"
                             data-stock="{{ $item->openingStock }}">
                             
                             @if($item->itemImage)
                                <img src="{{ asset($item->itemImage) }}" alt="{{ $item->itemName }}" style="width: 100%; height: 100px; object-fit: contain; margin-bottom: 8px; border-radius: 4px;">
                             @else
                                <div style="width: 100%; height: 100px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; margin-bottom: 8px; border-radius: 4px;">
                                    <i class="ti ti-package text-muted fs-1"></i>
                                </div>
                             @endif
                             
                             <div class="item-name text-truncate mb-1" style="font-size: 14px; font-weight: 600; color: #333;">{{ $item->itemName }}</div>
                             
                             <div class="d-flex align-items-center gap-1 mb-1" style="font-size: 11px; color: #666;">
                                 <i class="ti ti-barcode"></i> {{ $item->barcode ?: ($item->codeNo ?: 'No Code') }}
                             </div>
                             
                             <div class="d-flex gap-2 mb-1" style="font-size: 11px; color: #666;">
                                 <span>HSN: {{ $item->HSNCode ?: '-' }}</span>
                                 <span>GST {{ $item->taxSlab }}%</span>
                             </div>
                             <div class="mb-2" style="font-size: 11px; color: #666;">
                                 <span>Brand: {{ $item->brandName ?: '-' }}</span>
                             </div>
                             
                             <div class="d-flex justify-content-between align-items-end mt-2">
                                 <div style="font-weight: 700; font-size: 15px; color: #003399;">
                                     ₹{{ number_format($item->salesPrice, 2) }}
                                     <div style="font-size: 10px; color: #888; font-weight: normal;">per {{ $item->unit ?: 'Piece' }}</div>
                                 </div>
                             </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- RIGHT SIDE: Form & Table -->
                <div class="pos-right">
                    <div class="row g-2" style="flex-shrink: 0;">
                        <div class="col-md-12">
                            <label class="form-label">Sale Type</label>
                            <div class="d-flex gap-3">
                                <div class="form-check"><input class="form-check-input sale-type-radio" type="radio" name="saleType" value="B2C" checked> <label class="form-check-label">B2C</label></div>
                                <div class="form-check"><input class="form-check-input sale-type-radio" type="radio" name="saleType" value="B2B"> <label class="form-check-label">B2B</label></div>
                                <div class="form-check"><input class="form-check-input sale-type-radio" type="radio" name="saleType" value="Branch"> <label class="form-check-label">Branch</label></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" id="date" name="date" placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Invoice No.</label>
                            <input type="text" class="form-control" name="invoiceNo" value="{{ $invoiceNo ?? '' }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Terms</label>
                            <select class="form-select" id="terms" name="terms">
                                <option value="Credit">Credit</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="dueDateDiv">
                            <label class="form-label">Due Date</label>
                            <input type="text" class="form-control datepicker" name="dueDate" id="dueDate" placeholder="Select Date">
                        </div>

                        <div class="col-md-6" id="accountDiv" style="display: none;">
                            <label class="form-label">Select Account</label>
                            <div class="d-flex gap-1">
                                <select class="form-select w-100" name="accountId" id="accountId">
                                    <option value="">Select Account</option>
                                </select>
                                <div id="bankBtn" style="display: none;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#add-bank-details">
                                        <i class="fa-solid fa-building-columns"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Narration</label>
                            <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                        </div>

                        <div class="col-md-6" id="partyDiv">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label">Party Name</label>
                                <span class="mb-0 fw-bold" id="balanceLabel" style="font-size: 13px; color: #003399;"></span>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <select class="form-select select2 w-100" name="useraccountId" id="useraccountId">
                                        <option value="">Select Party</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-outline-secondary flex-shrink-0" style="width: 38px; height: 35px; padding: 0;" data-bs-toggle="modal" data-bs-target="#create-account">+</button>
                            </div>
                        </div>

                        <div class="col-md-6" id="branchDiv" style="display: none;">
                            <label class="form-label">Branch</label>
                            <select class="form-select select2" name="branchId" id="branchId">
                                <option value="">Select Branch</option>
                                @foreach($branchList as $b)
                                    <option value="{{ $b['id'] }}" data-useraccount="{{ $b['useraccountId'] }}">{{ $b['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="mt-3" style="flex-grow: 1; max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 6px;">
                        <table class="table table-sm table-hover align-middle mb-0" id="purchaseDetailsTable">
                            <thead style="position: sticky; top: 0; z-index: 1; background: #dc3545; color: #fff;">
                                <tr>
                                    <th style="font-size: 11px; padding: 6px 10px; font-weight: 700;">ITEM</th>
                                    <th style="font-size: 11px; padding: 6px 10px; font-weight: 700; text-align: center; width: 20%;">QTY</th>
                                    <th style="font-size: 11px; padding: 6px 10px; font-weight: 700; text-align: right; width: 20%;">RATE</th>
                                    <th style="font-size: 11px; padding: 6px 10px; font-weight: 700; text-align: right; width: 20%;">AMT</th>
                                    <th style="width: 30px; padding: 6px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="5" class="text-center text-muted small py-4">Click a card to add items</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals Section -->
                    <div class="mt-auto pt-2 border-top" style="flex-shrink: 0;">
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label">Other Charge</label>
                                <input type="text" class="form-control form-control-sm" name="otherCharge" id="otherCharge">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Discount</label>
                                <input type="text" class="form-control form-control-sm" name="discount" id="discount">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Total Value:</span> <span id="rhs_totalValue">₹ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Other Charge:</span> <span id="rhs_otherCharge">₹ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Discount:</span> <span id="rhs_discount" class="text-danger">- ₹ 0.00</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-1 small" id="row_gst_total">
                            <span>GST Amount:</span> <span id="rhs_gstAmount">₹ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small" id="row_cgst">
                            <span>CGST:</span> <span id="rhs_cgstAmount">₹ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small" id="row_sgst">
                            <span>SGST:</span> <span id="rhs_sgstAmount">₹ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 small" id="row_igst" style="display:none;">
                            <span>IGST:</span> <span id="rhs_igstAmount">₹ 0.00</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top mb-2">
                            <div>
                                <h5 class="mb-0 fw-bold text-primary">Grand Total</h5>
                                <h4 class="mb-0 fw-bold text-primary" id="rhs_grandTotal">₹ 0.00</h4>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 py-2" id="addPurchaseSubmit">
                                <i class="ti ti-device-floppy me-1"></i> Save Sale
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Hidden fields for submit -->
            <input type="hidden" name="totalValue" id="totalValue">
            <input type="hidden" name="freightInsuranceOther" id="freightInsuranceOther">
            <input type="hidden" name="newTaxbleValue" id="newTaxbleValue">
            <input type="hidden" name="gstAmount" id="gstAmount">
            <input type="hidden" name="cgstAmount" id="cgstAmount">
            <input type="hidden" name="sgstAmount" id="sgstAmount">
            <input type="hidden" name="igstAmount" id="igstAmount">
            <input type="hidden" name="actualGroundTotal" id="actualGroundTotal">
            <input type="hidden" name="groundTotal" id="groundTotal">
            <input type="hidden" name="discountAmount" id="discountAmount">
        </form>
    </div>
</div>

<!-- Bank Details Modal -->
<div class="modal fade" id="add-bank-details">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Bank Details</h4>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="addBankReceiptForm" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="me-3 fw-bold">Mode:</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" name="mode" value="NEFT"> <label class="form-check-label">NEFT</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="mode" value="RTGS"> <label class="form-check-label">RTGS</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="mode" value="IMPS"> <label class="form-check-label">IMPS</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="mode" value="CHEQUE"> <label class="form-check-label">CHEQUE</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="mode" value="UPI" checked> <label class="form-check-label">UPI</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="mode" value="CARD"> <label class="form-check-label">CARD</label></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Narration</label>
                            <input type="text" class="form-control" name="bankNarration" id="bankNarration" placeholder="Enter Narration">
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
                            <input type="text" class="form-control dark-border" placeholder="Enter Account Name" name="accountName" id="accountName">
                            <div id="add-accountName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-lg-6 col-sm-12 mb-3">
                            <label class="form-label fw-bold">Mobile</label>
                            <input type="text" class="form-control dark-border" placeholder="Mobile" name="mobileNo" id="mobileNo">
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
                            <input type="text" class="form-control dark-border" placeholder="0.00" name="openingBalance" id="openingBalance" value="0">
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
                                    <option value="{{ $country->id }}" @if(old('countryId', '101') == $country->id) selected @endif>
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
                            <input type="text" class="form-control dark-border" placeholder="24" id="stateCode" readonly>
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
                            <input type="text" class="form-control dark-border" placeholder="Enter Address" name="address1" id="address1">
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
                                <input type="text" class="form-control dark-border" placeholder="GST Number" name="GSTNo" id="GSTNo">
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

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // 1. Initialize Date
    const d = new Date();
    const today = String(d.getDate()).padStart(2, '0') + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + d.getFullYear();
    $('#date').val(today);

    let itemCounter = 0;
    let isSameState = true;

    // ── Sale Type helpers ─────────────────────────────────────────────
    function getSaleType() {
        return $('input[name="saleType"]:checked').val() || 'B2C';
    }

    function hasItemsInTable() {
        return $('#purchaseDetailsTable tbody tr[data-index]').length > 0;
    }

    // Protect Sale Type change
    $('input[name="saleType"]').on('click', function (e) {
        const clickedVal = $(this).val();
        const currentVal = $(this).data('prev') || 'B2C';

        if (clickedVal !== currentVal && hasItemsInTable()) {
            e.preventDefault();
            toastr.error('Sale Type cannot be changed while items are in the table. Remove all items first.');
            return false;
        }
    });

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
            getSupplierAccount();
        }

        $('#balanceLabel').html('');
        isSameState = true;
        toggleGSTRows();
        updateTotals();
    }

    $('input[name="saleType"]').on('change', function () {
        $('input[name="saleType"]').data('prev', $(this).val());
        toggleSaleTypeUI();
    });
    $('input[name="saleType"]').data('prev', getSaleType());

    // 2. Fetch Customers
    function getSupplierAccount() {
        const type = getSaleType();
        if (type === 'Branch') return;

        $.ajax({
            url: "{{ route('create-account.sales-list') }}",
            method: 'GET',
            data: { type: type },
            dataType: 'json'
        }).done(function (accounts) {
            let html = '<option value="">Select party</option>';
            accounts.forEach(function (ac) {
                const balance = indian(ac.currentBalance);
                html += `<option value="${ac.id}" data-right="${balance} ${ac.currentDrOrCr}">${ac.accountName}</option>`;
            });
            $('#useraccountId').html(html).trigger('change.select2');
        }).fail(function () {
            $('#useraccountId').html('<option value="">Select party</option>').trigger('change.select2');
        });
    }
    getSupplierAccount();

    // 3. Select2 Init
    $('#useraccountId').select2({ width: '100%' });
    $('#branchId').select2({ width: '100%' });

    // ── Same State GST Logic (from OG) ────────────────────────────────
    function checkStateAndUpdate(accountId) {
        if (!accountId) {
            isSameState = true;
            toggleGSTRows();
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

    function toggleGSTRows() {
        if (isSameState) {
            $('#row_igst').hide();
            $('#row_gst_total, #row_cgst, #row_sgst').show();
        } else {
            $('#row_igst').show();
            $('#row_gst_total, #row_cgst, #row_sgst').hide();
        }
    }

    $('#useraccountId').on('change', function () {
        const $opt = $(this).find(':selected');
        const balance = $opt.data('right');
        $('#balanceLabel').html(
            (balance !== undefined && balance !== null && balance !== '')
                ? '<span style="color:#003399">Balance : </span><span style="color: #dc3545;">' + balance + '</span>'
                : ''
        );
        checkStateAndUpdate($(this).val());
    });

    $('#branchId').on('change', function () {
        $('#balanceLabel').html('');
        checkStateAndUpdate($(this).find(':selected').data('useraccount'));
    });

    // 4. Terms Change
    $('#terms').on('change', function () {
        const terms = $(this).val();
        
        if (terms === 'Cash') {
            $('#dueDateDiv').hide();
            $('#accountDiv').show();
            $('#bankBtn').hide();
            getAccount('CASH');
        } else if (terms === 'Bank') {
            $('#dueDateDiv').hide();
            $('#accountDiv').show();
            $('#bankBtn').show();
            getAccount('BANK');
        } else {
            $('#dueDateDiv').show();
            $('#accountDiv').hide();
            $('#bankBtn').hide();
        }
    });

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

    // 5. Item Search
    $('#itemSearchV2').on('keyup', function () {
        const val = $(this).val().toLowerCase();
        $('.item-card').each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(val));
        });
    });

    // 6. Card Click → Add to Table
    $('.item-card').on('click', function () {
        const $card = $(this);
        const itemId = $card.data('id');
        const itemName = $card.data('name');
        const qty = 1;
        const gst = $card.data('tax');

        // Use branchPrice if Sale Type = Branch
        const rate = (getSaleType() === 'Branch') 
            ? (parseFloat($card.data('branch-price')) || 0) 
            : (parseFloat($card.data('price')) || 0);

        const netAmt = qty * rate;
        const itemType = 'Paid';

        // Check existing
        let $existingRow = null;
        $('#purchaseDetailsTable tbody tr').each(function () {
            const idx = $(this).data('index');
            if (idx === undefined) return;
            const existingItemId = $(`input[name="items[${idx}][sparepartitemId]"]`).val();
            const existingType = $(`input[name="items[${idx}][itemType]"]`).val();
            if (String(existingItemId) === String(itemId) && existingType === itemType) {
                $existingRow = $(this);
                return false;
            }
        });

        if ($existingRow) {
            const idx = $existingRow.data('index');
            const oldQty = parseFloat($existingRow.find('.row-qty').val()) || 0;
            const newQty = oldQty + qty;
            $existingRow.find('.row-qty').val(newQty).trigger('input');
            toastr.info('Item quantity updated!');
            return;
        }

        itemCounter++;

        const rowHtml = `<tr data-index="${itemCounter}" style="border-bottom: 1px solid #f0f0f0;">
            <td style="font-size: 12px; padding: 6px 10px; font-weight: 500; width: 45%;">${itemName}</td>
            <td style="padding: 4px; width: 15%;">
                <input type="number" class="form-control form-control-sm text-center row-qty" value="${qty}" min="1" style="border: none; background: transparent; font-weight: 600; font-size: 12px; width: 100%;">
            </td>
            <td style="padding: 4px; width: 20%;">
                <input type="number" class="form-control form-control-sm text-end row-rate" value="${rate}" min="0" style="border: none; background: transparent; font-weight: 600; font-size: 12px; width: 100%;">
            </td>
            <td class="text-end row-amt" style="font-size: 12px; font-weight: bold; padding: 6px 10px; color: #dc3545; width: 20%;">${netAmt.toFixed(2)}</td>
            <td class="text-center" style="padding: 4px;">
                <button type="button" class="btn btn-sm btn-link text-danger remove-row" style="padding: 0;"><i class="ti ti-trash" style="font-size: 14px;"></i></button>
            </td>
        </tr>`;
        
        $('#purchaseDetailsTable tbody tr:has(td[colspan])').remove();
        $('#purchaseDetailsTable tbody').append(rowHtml);

        // Hidden fields
        $('#addPurchaseForm').append(`
            <input type="hidden" name="items[${itemCounter}][sparepartitemId]" value="${itemId}">
            <input type="hidden" name="items[${itemCounter}][itemType]" value="${itemType}">
            <input type="hidden" name="items[${itemCounter}][quantity]" value="${qty}">
            <input type="hidden" name="items[${itemCounter}][salesPrice]" value="${rate}">
            <input type="hidden" name="items[${itemCounter}][gstPercent]" value="${gst}">
            <input type="hidden" name="items[${itemCounter}][netAmount]" value="${netAmt}">
        `);

        updateTotals();
    });

    // 7. Remove Row
    $(document).on('click', '.remove-row', function () {
        const index = $(this).closest('tr').data('index');
        $(this).closest('tr').remove();
        $(`#addPurchaseForm input[name^="items[${index}]"]`).remove();
        if ($('#purchaseDetailsTable tbody tr').length === 0) {
            $('#purchaseDetailsTable tbody').html('<tr><td colspan="6" class="text-center text-muted small py-4">Click a card to add items</td></tr>');
        }
        updateTotals();
    });

    // 8. Qty / Rate / Type change
    $(document).on('input change', '.row-qty, .row-rate, .row-type', function () {
        const $row = $(this).closest('tr');
        const index = $row.data('index');
        const qty = parseFloat($row.find('.row-qty').val()) || 0;
        const rate = parseFloat($row.find('.row-rate').val()) || 0;
        const itemType = $row.find('.row-type').val() || 'Paid';
        const amt = qty * rate;
        
        $row.find('.row-amt').text(amt.toFixed(2));
        
        $(`input[name="items[${index}][quantity]"]`).val(qty);
        $(`input[name="items[${index}][salesPrice]"]`).val(rate);
        $(`input[name="items[${index}][itemType]"]`).val(itemType);
        $(`input[name="items[${index}][netAmount]"]`).val(amt);

        updateTotals();
    });

    // Select existing quantity when clicked
    $(document).on('focus', '.row-qty', function () {
        this.select();
    });

    // 9. Update Totals (full OG logic)
    $('#otherCharge, #discount').on('input', updateTotals);

    function updateTotals() {
        const otherCharge = parseFloat($('#otherCharge').val()) || 0;
        const discount    = parseFloat($('#discount').val()) || 0;
        const freightInsuranceOther = otherCharge;

        // Remove old calculated fields
        $('input[name^="items["][name$="][otherChargesPercentage]"],' +
          'input[name^="items["][name$="][otherChargesAmount]"],' +
          'input[name^="items["][name$="][discountAmount]"],' +
          'input[name^="items["][name$="][gstAmount]"],' +
          'input[name^="items["][name$="][netAmount]"],' +
          'input[name^="items["][name$="][finalNetAmount]"]').remove();

        const itemsData = [];
        let totalPurchasePrice = 0;

        $('#purchaseDetailsTable tbody tr').each(function () {
            if ($(this).find('td[colspan]').length) return;

            const index     = $(this).data('index');
            const qty       = parseFloat($(this).find('.row-qty').val()) || 0;
            const rate      = parseFloat($(this).find('.row-rate').val()) || 0;
            const gstPct    = parseFloat($(`input[name="items[${index}][gstPercent]"]`).val()) || 0;
            const lineTotal = qty * rate;

            totalPurchasePrice += lineTotal;
            itemsData.push({ index, qty, rate, lineTotal, gstPct });
        });

        let totalOtherCharges = 0;
        let totalDiscount     = 0;
        let totalGstAmount    = 0;

        itemsData.forEach(function (item) {
            let otherChargesPercentage = 0;
            let otherChargesAmount     = 0;
            let discountAmount         = 0;

            if (totalPurchasePrice > 0) {
                const proportion = item.lineTotal / totalPurchasePrice;
                if (freightInsuranceOther > 0) {
                    otherChargesPercentage = proportion * 100;
                    otherChargesAmount = freightInsuranceOther * proportion;
                    totalOtherCharges += otherChargesAmount;
                }
                if (discount > 0) {
                    discountAmount = discount * proportion;
                    totalDiscount += discountAmount;
                }
            }

            const taxable = item.lineTotal + otherChargesAmount - discountAmount;
            const gstAmt  = (taxable * item.gstPct) / 100;
            const finalNet = taxable + gstAmt;
            
            totalGstAmount += gstAmt;

            $('#addPurchaseForm').append(`
                <input type="hidden" name="items[${item.index}][otherChargesPercentage]" value="${otherChargesPercentage.toFixed(4)}">
                <input type="hidden" name="items[${item.index}][otherChargesAmount]" value="${otherChargesAmount.toFixed(2)}">
                <input type="hidden" name="items[${item.index}][discountAmount]" value="${discountAmount.toFixed(2)}">
                <input type="hidden" name="items[${item.index}][gstAmount]" value="${gstAmt.toFixed(2)}">
                <input type="hidden" name="items[${item.index}][netAmount]" value="${taxable.toFixed(2)}">
                <input type="hidden" name="items[${item.index}][finalNetAmount]" value="${finalNet.toFixed(2)}">
            `);
        });

        const newTaxableValue = totalPurchasePrice + totalOtherCharges - totalDiscount;
        const grandTotal      = newTaxableValue + totalGstAmount;
        const roundedTotal    = Math.round(grandTotal);
        
        let cgstAmount = 0, sgstAmount = 0, igstAmount = 0;
        if (isSameState && totalGstAmount > 0) {
            cgstAmount = totalGstAmount / 2;
            sgstAmount = totalGstAmount / 2;
        } else if (totalGstAmount > 0) {
            igstAmount = totalGstAmount;
        }

        // UI
        $('#rhs_totalValue').text('₹ ' + totalPurchasePrice.toFixed(2));
        $('#rhs_otherCharge').text('₹ ' + totalOtherCharges.toFixed(2));
        $('#rhs_discount').text('- ₹ ' + totalDiscount.toFixed(2));
        $('#rhs_gstAmount').text('₹ ' + totalGstAmount.toFixed(2));
        $('#rhs_cgstAmount').text('₹ ' + cgstAmount.toFixed(2));
        $('#rhs_sgstAmount').text('₹ ' + sgstAmount.toFixed(2));
        $('#rhs_igstAmount').text('₹ ' + igstAmount.toFixed(2));
        $('#rhs_grandTotal').text('₹ ' + roundedTotal.toFixed(2));

        // Hidden fields
        $('#totalValue').val(totalPurchasePrice.toFixed(2));
        $('#freightInsuranceOther').val(freightInsuranceOther.toFixed(2));
        $('#newTaxbleValue').val(newTaxableValue.toFixed(2));
        $('#gstAmount').val(totalGstAmount.toFixed(2));
        $('#cgstAmount').val(cgstAmount.toFixed(2));
        $('#sgstAmount').val(sgstAmount.toFixed(2));
        $('#igstAmount').val(igstAmount.toFixed(2));
        $('#actualGroundTotal').val(grandTotal.toFixed(2));
        $('#groundTotal').val(roundedTotal);
        $('#discountAmount').val(totalDiscount.toFixed(2));

        // GST visibility
        if (totalGstAmount <= 0.001) {
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').hide();
        } else if (igstAmount > 0.001) {
            $('#row_igst').show();
            $('#row_gst_total, #row_cgst, #row_sgst').hide();
        } else {
            $('#row_igst').hide();
            $('#row_gst_total, #row_cgst, #row_sgst').show();
        }
    }

    // 10. Form Validate & Submit
    $('#addPurchaseForm').validate({
        rules: {
            date:            { required: true },
            terms:           { required: true },
            useraccountId:   { required: function () { return getSaleType() !== 'Branch'; } },
            branchId:        { required: function () { return getSaleType() === 'Branch'; } },
            dueDate:         { required: function () { return $('#terms').val() === 'Credit'; } },
            accountId:       { required: function () { return $('#terms').val() !== 'Credit'; } },
        },
        messages: {
            date:           { required: 'Please select date' },
            terms:          { required: 'Please select terms' },
            useraccountId:  { required: '' },
            branchId:       { required: 'Please select branch' },
            dueDate:        { required: '' },
            accountId:      { required: 'Please select account' },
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

            const hasItems = $('#purchaseDetailsTable tbody tr[data-index]').length > 0;
            if (!hasItems) {
                toastr.error('Please add at least one item before saving.');
                return;
            }

            const terms = $('#terms').val();
            const mode  = $('input[name="mode"]:checked').val() || '';
            const chequeNo        = $('#chequeNo').val() ? $('#chequeNo').val().trim() : '';
            const chequeDate      = $('#chequeDate').val() ? $('#chequeDate').val().trim() : '';
            const chequeClearDate = $('#chequeClearDate').val() ? $('#chequeClearDate').val().trim() : '';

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
            fd.append('bankNarration', $('#bankNarration').val() ? $('#bankNarration').val().trim() : '');

            $.ajax({
                url: "{{ route('spare-part.sales-entry-pos.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addPurchaseSubmit').prop('disabled', true).text('Saving...'); },
                success: function (res) {
                    $('#addPurchaseForm .is-valid, #addPurchaseForm .is-invalid').removeClass('is-valid is-invalid');
                    window.toastr?.success(res.message || 'Sales saved');
                    window.location.href = "{{ route('spare-part.sales-register') }}";
                },
                error: function (xhr) {
                    $('#addPurchaseForm .invalid-feedback').addClass('d-none').removeClass('d-block').css('display', '').text('');
                    $('#addPurchaseForm .is-invalid').removeClass('is-invalid');

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        let firstMsg = null;
                        Object.keys(errs).forEach(function (k) {
                            const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];
                            if (!firstMsg) firstMsg = errMsg;
                            const $el = $(`#addPurchaseForm [name="${k}"]`).first();
                            const fieldId = $el.attr('id') || k;
                            const $target = $(`#add-${fieldId}-error`);
                            if ($el.length && $target.length) {
                                $el.addClass('is-invalid');
                                $target.removeClass('d-none').addClass('d-block').css({ display: 'block', color: '#dc3545' }).text(errMsg);
                            }
                        });
                        if (firstMsg) window.toastr.error(firstMsg);
                        $('#addPurchaseForm .is-invalid').first().focus();
                        return;
                    }
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error saving sales';
                    window.toastr.error(msg);
                },
                complete: function () { $('#addPurchaseSubmit').prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Save Sale'); }
            });
        }
    });

    // Barcode Scan
    $('#barcode').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            const scannedValue = $(this).val().trim();
            if (!scannedValue) return;

            const $matchedCard = $('.item-card').filter(function() {
                const barcode = String($(this).data('barcode') || '');
                const code = String($(this).data('code') || '');
                return barcode === scannedValue || code === scannedValue;
            }).first();

            if ($matchedCard.length) {
                $matchedCard.trigger('click');
                $('#barcode').val('').focus();
            } else {
                toastr.error('No item found for this barcode/code.');
                $('#barcode').val('').focus();
            }
        }
    });

    // Back button
    $('#backBtn').on('click', function (e) {
        e.preventDefault();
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
                window.location.href = url;
            }
        });
    });

    // Create Account Form (kept same)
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

    // GST field toggle for Create Account
    function toggleGSTField() {
        const selectedType = $('input[name="type"]:checked').val();
        if (selectedType === 'B2B') {
            $('#gstNoWrapper').removeClass('d-none');
        } else {
            $('#gstNoWrapper').addClass('d-none');
            $('#GSTNo').removeClass('is-invalid is-valid');
            $('#add-GSTNo-error').addClass('d-none').text('');
        }
    }
    toggleGSTField();
    $('input[name="type"]').on('change', toggleGSTField);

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
                required: function () { return $('input[name="type"]:checked').val() === 'B2B'; },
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
                    $('#addCreateAccountForm .is-valid, #addCreateAccountForm .is-invalid').removeClass('is-valid is-invalid');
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

    // Initial state
    $('#terms').trigger('change');
    toggleSaleTypeUI();

});
</script>
@endpush