@extends('branch.layouts.app')
@section('title', 'Vehicle Stock Transfer')

@php
    $encryptedGroupId = Crypt::encryptString(34);
@endphp
@section('content')
<style>
    .hidden { display: none !important; }
    .text-left { text-align: left; }
    #backBtn {
        position: fixed;
        top: 80px;
        right: 30px;
        z-index: 1045;
    }
    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223,220,214,0.6);
        transition: all 0.2s ease;
    }
    .highlight-edit-row td { background-color: inherit !important; }
    #purchasedetailsId option:disabled { color:#999; background-color:#f2f2f2; }

    .upload-box {
        cursor: pointer;
        min-width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px dashed #ccc;
        border-radius: 6px;
        padding: 6px 10px;
        transition: 0.3s;
        text-align: center;
    }
    .upload-box:hover { background: #f8f9fa; }
    .upload-box.border-success { background:#e9f9ee; border:1px solid #28a745 !important; }
    .upload-box.border-danger  { border:1px solid #dc3545 !important; }

    .inline-upload-box {
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border-left: 1px solid #ced4da;
        transition: 0.3s;
    }
    .inline-upload-box:hover { background: #f8f9fa; }
    .inline-upload-box.border-success { background:#e9f9ee; border-color:#28a745 !important; color:#28a745; }
    .inline-upload-box.border-danger  { border-color:#dc3545 !important; color:#dc3545; }

    /* Disabled upload box */
    .upload-box.disabled-box,
    .inline-upload-box.disabled-box {
        opacity: 0.4;
        pointer-events: none;
        cursor: not-allowed;
    }

    .preview-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    #dealerPriceOffcanvas .btn-close {
        filter: invert(1);
        opacity: 1;
    }

    #dealerPriceOffcanvas {
        width: 75%;
        max-width: 1050px;
    }
    @media (max-width: 768px) {
        #dealerPriceOffcanvas {
            width: 100%;
            max-width: 100%;
        }
    }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Vehicle Stock Transfer</div>
            <a href="{{ route('branch.vehicle-stock-transfer') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('branch.vehicle-stock-transfer') }}"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="addPurchaseForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Entry Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="entryDate" name="entryDate" disabled>
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-entryDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Stock Transfer Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="date" name="date">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Stock Transfer ID</label>
                    <input type="text" class="form-control require-feild" placeholder="Enter Stock Transfer ID" name="stockTransferCode" id="stockTransferCode" value="{{ $stockTransferCode ?? '' }}" readonly>
                    <div id="add-billNo-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Select Branch</label>
                    <select class="form-select require-feild" name="branchId" id="branchId">
                        <option value="">Select Branch</option>
                        <option value="0">{{ $usercompany->companyName }}</option>
                        @foreach($branchs as $branch)
                            <option value="{{$branch->id}}">{{$branch->branchName}}</option>
                        @endforeach
                    </select>
                    <div id="add-branchId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Owner Name</label>
                    <input type="text" class="form-control" name="ownerName" id="ownerName" placeholder="Owner Name" readonly>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Mobile No</label>
                    <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Mobile No" readonly>
                </div>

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
                
            </div>

            <div class="row g-3 purchase-entry p-0 pb-4">
                <div class="col-lg-10 col-md-10 col-sm-12 mb-2">
                    <div>
                        <label class="form-label fw-bold">Select Chassis No</label>
                    </div>
                    <select class="form-select require-feild" name="purchasedetailsId" id="purchasedetailsId">
                        <option value="">Select Chassis No</option>
                        @foreach($purchasedetailsList as $purchasedetails)
                            <option
                                value="{{ $purchasedetails->id }}"
                                data-chassis="{{ $purchasedetails->chassisNo }}"
                                data-battery="{{ $purchasedetails->batteryNo }}"
                                data-key="{{ $purchasedetails->keyNo }}"
                                data-motor="{{ $purchasedetails->motorNo }}"
                                data-date="{{ \Carbon\Carbon::parse($purchasedetails->inWardDate)->format('d-m-Y') }}"
                            >{{ $purchasedetails->chassisNo }}</option>
                        @endforeach
                    </select>
                    <div id="add-purchasedetailsId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-6">
                    <label class="form-label fw-bold">Sub Dealer Price Date</label>
                    <select class="form-select require-feild" id="subDealerPriceId" name="subDealerPriceId">
                        <option value="">Select Date</option>
                    </select>
                    <div id="add-subDealerPriceId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <div class="card-body p-0 purchase-entry">
                <!-- ====== TABLE 1: INPUT FORM ROW ====== -->
                <div class="table-responsive">
                    <table class="table table-bordered align-left align-middle mb-0 custom-table" id="purchaseInputTable">
                        <thead class="custom-thead">
                            <tr>
                                <th>Details</th>
                                <th class="text-center" style="width:80px;">Action</th>
                            </tr>
                            <tr class="filter-row verticalAlignTop" id="inputFormRow">
                                <td class="verticalAlignTop">
                                    <div class="row g-2">

                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Vehicle Sr. No</label>
                                            <input type="text" class="form-control" name="vehicleSrNo" id="vehicleSrNo" placeholder="Vehicle Sr. No" readonly>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Model</label>
                                            <input type="text" class="form-control" name="modelName" id="modelName" placeholder="Model" readonly>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Variant</label>
                                            <input type="text" class="form-control" name="variantName" id="variantName" placeholder="Variant" readonly>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Colour</label>
                                            <input type="text" class="form-control" name="colourName" id="colourName" placeholder="Colour" readonly>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Item Name</label>
                                            <input type="text" class="form-control" name="itemName" id="itemName" placeholder="Item Name" readonly>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Item Code</label>
                                            <input type="text" class="form-control" name="itemCode" id="itemCode" placeholder="Item Code" readonly>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label fw-bold">Dealer Price</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="dealerPrice" id="dealerPrice" placeholder="Dealer Price" readonly>
                                                <span class="input-group-text" style="cursor:pointer;" id="openDealerPriceModalBtn" title="Calculate Dealer Price">
                                                    <i class="fa fa-calculator"></i>
                                                </span>
                                            </div>
                                            <div id="add-dealerPrice-error" class="invalid-feedback d-none"></div>
                                        </div>

                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">MFG Batch Date</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" name="mfgBatchDate" id="mfgBatchDate" placeholder="Select Date">
                                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">Batch No.</label>
                                            <input type="text" class="form-control" name="batchNumber" id="batchNumber" placeholder="Enter Batch Number">
                                        </div>

                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">GRN Rec. Date</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" id="grnRecordDate" name="grnRecordDate" placeholder="Select Date">
                                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                            </div>
                                        </div>

                                        <!-- Chassis No + inline upload -->
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">Chassis No</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="chassisNo" id="chassisNo" placeholder="Chassis No" readonly>
                                                <div class="input-group-text inline-upload-box transfer-upload-box" data-name="chassisImage" title="Upload Chassis Image">
                                                    <i class="fa fa-upload"></i>
                                                    <input type="file" class="transfer-file-input d-none" accept="image/*,application/pdf" data-fieldname="chassisImage">
                                                </div>
                                            </div>
                                            <div id="add-chassisImage-error" class="invalid-feedback d-none"></div>
                                        </div>

                                        <!-- Battery No + inline upload -->
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">Battery No</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="batteryNo" id="batteryNo" placeholder="Battery No">
                                                <div class="input-group-text inline-upload-box transfer-upload-box" data-name="batteryImage" title="Upload Battery Image">
                                                    <i class="fa fa-upload"></i>
                                                    <input type="file" class="transfer-file-input d-none" accept="image/*,application/pdf" data-fieldname="batteryImage">
                                                </div>
                                            </div>
                                            <div id="add-batteryImage-error" class="invalid-feedback d-none"></div>
                                        </div>

                                        <!-- Motor No + inline upload -->
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">Motor No</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="motorNo" id="motorNo" placeholder="Motor No">
                                                <div class="input-group-text inline-upload-box transfer-upload-box" data-name="motorImage" title="Upload Motor Image">
                                                    <i class="fa fa-upload"></i>
                                                    <input type="file" class="transfer-file-input d-none" accept="image/*,application/pdf" data-fieldname="motorImage">
                                                </div>
                                            </div>
                                            <div id="add-motorImage-error" class="invalid-feedback d-none"></div>
                                        </div>

                                        <!-- Charger No + inline upload -->
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">Charger No</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="chargerNo" id="chargerNo" placeholder="Charger No">
                                                <div class="input-group-text inline-upload-box transfer-upload-box" data-name="chargerImage" title="Upload Charger Image">
                                                    <i class="fa fa-upload"></i>
                                                    <input type="file" class="transfer-file-input d-none" accept="image/*,application/pdf" data-fieldname="chargerImage">
                                                </div>
                                            </div>
                                            <div id="add-chargerImage-error" class="invalid-feedback d-none"></div>
                                        </div>

                                        <!-- Key No + inline upload -->
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">Key No</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="keyNo" id="keyNo" placeholder="Key No">
                                                <div class="input-group-text inline-upload-box transfer-upload-box" data-name="keyImage" title="Upload Key Image">
                                                    <i class="fa fa-upload"></i>
                                                    <input type="file" class="transfer-file-input d-none" accept="image/*,application/pdf" data-fieldname="keyImage">
                                                </div>
                                            </div>
                                            <div id="add-keyImage-error" class="invalid-feedback d-none"></div>
                                        </div>

                                        <!-- =============================== -->
                                        <!-- ACCESSORIES with Yes/No + Image -->
                                        <!-- =============================== -->
                                        @php
                                        $accessoryFields = [
                                            'metin'          => 'Metin',
                                            'guards'         => 'Guards',
                                            'mirror'         => 'Mirror',
                                            'warrantyBook'   => 'Warranty Book',
                                            'toolKit'        => 'Tool Kit',
                                            'lediseFootRest' => 'Ledise Foot Rest',
                                            'odoMeter'       => 'Odo Meter',
                                            'manual'         => 'Manual',
                                        ];
                                        @endphp

                                        @foreach($accessoryFields as $key => $label)
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">{{ $label }}</label>
                                            <div class="input-group">
                                                {{-- Yes/No Radio --}}
                                                <div class="form-control d-flex align-items-center gap-3" style="min-width:120px;">
                                                    <div class="form-check form-check-inline mb-0">
                                                        <input class="form-check-input accessory-radio" type="radio"
                                                            name="{{ $key }}" id="{{ $key }}_yes"
                                                            value="Yes" checked
                                                            data-accessory-key="{{ $key }}">
                                                        <label class="form-check-label" for="{{ $key }}_yes">Yes</label>
                                                    </div>
                                                    <div class="form-check form-check-inline mb-0">
                                                        <input class="form-check-input accessory-radio" type="radio"
                                                            name="{{ $key }}" id="{{ $key }}_no"
                                                            value="No"
                                                            data-accessory-key="{{ $key }}">
                                                        <label class="form-check-label" for="{{ $key }}_no">No</label>
                                                    </div>
                                                </div>
                                                {{-- Image Upload --}}
                                                <div class="input-group-text inline-upload-box transfer-upload-box accessory-upload-box"
                                                    data-name="{{ $key }}Image"
                                                    data-accessory-key="{{ $key }}"
                                                    title="Upload {{ $label }} Image">
                                                    <i class="fa fa-upload"></i>
                                                    <input type="file" class="transfer-file-input d-none"
                                                        accept="image/*,application/pdf" data-fieldname="{{ $key }}Image">
                                                </div>
                                            </div>
                                            <div id="add-{{ $key }}Image-error" class="invalid-feedback d-none"></div>
                                        </div>
                                        @endforeach

                                        <!-- Vehicle View Images (box style) -->
                                        @foreach([
                                            'leftImage'   => 'Left View',
                                            'rightImage'  => 'Right View',
                                            'topImage'    => 'Top View',
                                            'bottomImage' => 'Bottom View',
                                        ] as $imgName => $imgLabel)
                                        <div class="col-lg-2 col-md-3 col-sm-6">
                                            <label class="form-label">{{ $imgLabel }}</label>
                                            <div class="upload-box transfer-upload-box" data-name="{{ $imgName }}">
                                                <i class="fa fa-upload me-1"></i>
                                                <small class="upload-label-text">Upload</small>
                                                <input type="file" class="transfer-file-input d-none" accept="image/*,application/pdf" data-fieldname="{{ $imgName }}">
                                            </div>
                                            <div id="add-{{ $imgName }}-error" class="invalid-feedback d-none"></div>
                                        </div>
                                        @endforeach

                                    </div>
                                </td>
                                <td class="text-center verticalAlignTop">
                                    <button type="button" class="btn btn-success btn-sm" id="addPurchaseItem">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                        </thead>
                    </table>
                </div>

                <!-- ====== TABLE 2: ADDED DATA TABLE ====== -->
                <div class="table-responsive custom-table-container mt-3" style="max-height:1000px;">
                    <table class="table table-bordered align-left align-middle mb-0 custom-table" id="purchaseDetailsTable">
                        <thead class="custom-thead">
                            <tr>
                                <th>Sr No</th>
                                <th>Item Name</th>
                                <th>Item Code</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Dealer Price</th>
                                <th>Sub Dealer Purchase Price</th>
                                <th>Insurance</th>
                                <th>Road Side Assistance</th>
                                <th>Battery Ex-Warranty (3+2)</th>
                                <th>Hypothecation Charge</th>
                                <th>RTO & Registration Charge</th>
                                <th>PDI</th>
                                <th>HSRP Charge</th>
                                <th>Transport Charge</th>
                                <th>MFG Date</th>
                                <th>GRN Date</th>
                                <th>Batch No</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th>Charger No</th>
                                <th>Key No</th>
                                <th>Metin</th>
                                <th>Guards</th>
                                <th>Mirror</th>
                                <th>Warranty</th>
                                <th>Tool Kit</th>
                                <th>Foot Rest</th>
                                <th>Odo Meter</th>
                                <th>Manual</th>
                                <th class="text-center" style="width:80px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr id="emptyRow">
                                <td colspan="33" class="text-center text-muted">
                                    <img src="{{ asset('assets/img/not_found.png') }}">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-8 d-flex">
                    
                </div>

                <div class="col-lg-4 d-flex">
                    <div class="card shadow-sm p-3 border-dark w-100 mt-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Value</span>
                                <span id="rhs_totalValue" class="fw-bold">₹ 0.00</span>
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
                    <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Save</button>
                    <input type="hidden" name="totalValue" id="totalValue">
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
</div>

<!-- Image View Modal -->
<div class="modal fade" id="transferImagesViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vehicle Images View</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6 class="text-primary mb-3">Vehicle Detail Images</h6>
                <div class="row g-3" id="modalVehicleImagesContainer"></div>

                <h6 class="text-primary mt-4 mb-3">Accessories Images</h6>
                <div class="row g-3" id="modalAccessoryImagesContainer"></div>

                <h6 class="text-primary mt-4 mb-3">Vehicle View Images</h6>
                <div class="row g-3" id="modalViewImagesContainer"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Dealer Price Calculation Modal -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="dealerPriceOffcanvas" aria-labelledby="dealerPriceOffcanvasLabel">
    <div class="offcanvas-header border-bottom modal-header">
        <h5 class="text-white" id="dealerPriceOffcanvasLabel">Dealer Price Calculation</h5>
        <button type="button" class="btn-close text-white fs-16" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-primary">
                    <tr>
                        <th style="min-width:160px;">Description</th>
                        <th style="min-width:100px;">HSN Code</th>
                        <th style="min-width:110px;" class="text-end">Basic Price</th>
                        <th style="min-width:80px;" class="text-center">Tax Slab (%)</th>
                        <th style="min-width:180px;" class="text-center">Select Scheme</th>
                        <th style="min-width:120px;" class="text-end">Discount</th>
                        <th style="min-width:120px;" class="text-end">Amount</th>
                        <th style="min-width:80px;" class="text-center">Active</th>
                    </tr>
                </thead>
                <tbody id="dealerPriceBreakdownBody"></tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2" class="text-end">TOTAL</td>
                        <td class="text-end" id="dealerTotalBasic">0.00</td>
                        <td colspan="2"></td>
                        <td class="text-end" id="dealerTotalDiscount">0.00</td>
                        <td class="text-end" id="dealerTotalAmount">0.00</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <label class="form-label">Transport Charge <span class="text-danger">*</span></label>
                <input type="text" class="form-control dp-input" placeholder="Enter Transport Charge" id="modal_transportCharge" value="0">
                <div id="modal-transportCharge-error" class="invalid-feedback d-none"></div>
            </div>
        </div>

        <div class="row px-0 mt-3 justify-content-end">
            <div class="col-lg-8">
                <div class="card border-dark shadow-sm p-3 d-none" id="dealerSubsidyBlock">
                    <div class="d-flex justify-content-between border-bottom py-1">
                        <span class="fw-bold">Sub Dealer Purchase Price</span>
                        <span id="dealerExShowroomOriginal" class="fw-bold">₹ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-1 text-danger">
                        <span class="fw-bold">Subsidy</span>
                        <span id="dealerSubsidyAmount" class="fw-bold">- ₹ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="fw-bold">Sub Dealer Purchase Price (After Subsidy)</span>
                        <span id="dealerExShowroomAfterSubsidy" class="fw-bold">₹ 0.00</span>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <div class="d-flex justify-content-end align-items-center">
            <h5 class="me-2 mb-0">Calculated Dealer Price:</h5>
            <h5 id="modalCalculatedDealerPrice" class="tx-theme mb-0">₹ 0.00</h5>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pb-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="button" class="btn btn-primary" id="applyDealerPriceBtn">Apply</button>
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

    // ── PHP variable: vehicleImages setting ─────────────────
    // vehicleImages == 1 → vehicle images required, else optional
    const vehicleImagesRequired = {{ $usercompany->vehicleImages == 1 ? 'true' : 'false' }};

    const TOGGLE_KEYS = ['insurance','roadSideAssistance','RTORegistrationCharge','pdi','exWarranty3_2','hypothecationCharge','hsrpCharge'];
    let selectedSubDealerSource = null; // selected date ka encrypted_id

    // ── Date init ───────────────────────────────────────────
    const d = new Date();
    const today = `${String(d.getDate()).padStart(2,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${d.getFullYear()}`;
    $('#date').val(today);
    $('#entryDate').val(today);

    // ── Accessory keys list ─────────────────────────────────
    const accessoryKeys = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];

    $('#terms').on('change', function() {
        const terms = $(this).val();

        if (terms == 'Cash') {
            $('#bankBtn').hide();
            $('#accountDiv').show();

            getAccount('CASH');
        }else if(terms == 'Bank'){
            $('#bankBtn').show();
            $('#accountDiv').show();

            getAccount('BANK');
        } else {
            $('#bankBtn').hide();
            $('#accountDiv').hide();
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

    let ACCOUNT_OPTIONS = []; // array of {id, accountName}
    function getAccount(paymentMode) {
        if (paymentMode == 'BANK') {
            groupId = 1;
        } else {
            groupId = 4;
        }
        return $.getJSON("{{ url('branch/create-account/group-account-list') }}/" + groupId)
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

    // =========================================================
    //  DEALER PRICE — QUOTATION-STYLE BREAKDOWN (subdealervariant based)
    // =========================================================
    let dealerBreakdown  = [];   // rows from server
    let dealerSchemes    = [];   // schemes for this variant
    let dealerSubsidy    = 0;
    const dealerRowState = {};   // { idx: { discount, schemeId } }

    let dealerPriceCalculated = false;     // tracks whether valid calc done
    let dealerPriceBreakup    = {};        // final flat object saved to hidden fields (used on row add + form submit)

    function num(v) {
        const n = parseFloat(v);
        return isNaN(n) ? 0 : n;
    }

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function formatValueWithTax(amount, taxPercent) {
        const amt = num(amount);
        const tax = num(taxPercent);
        return '₹' + amt.toLocaleString('en-IN', { minimumFractionDigits: 2 }) + ' (' + tax + '%)';
    }
    function formatValueOnly(amount) {
        return '₹' + num(amount).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    }

    // Quotation ke calcRowAmounts jaisa hi: GST (full basic par) → discount minus → subsidy minus
    function calcDealerRowAmounts(row, discount) {
        const basic       = num(row.basic);
        const tax         = num(row.tax);
        const gst         = basic * tax / 100;
        const gross       = basic + gst;
        const postSubsidy = (row.key === 'exShowroomPrice') ? num(row.subsidy) : 0;
        const maxDisc     = Math.max(gross - postSubsidy, 0);
        const disc        = Math.min(Math.max(num(discount), 0), maxDisc);
        const total       = Math.max(gross - disc - postSubsidy, 0);

        // display values (print jaisa)
        let dispGst, dispBasic;
        if (row.key === 'exShowroomPrice') {
            // Basic = Net ÷ (1 + tax/100), GST = Net - Basic
            dispBasic = Math.round((total / (1 + tax / 100)) * 100) / 100;
            dispGst   = Math.round((total - dispBasic) * 100) / 100;
        } else {
            dispGst   = (basic - disc) * tax / 100;
            dispBasic = basic;
        }
        
        return { basic, tax, gst, gross, maxDisc, discount: disc, total, dispBasic, dispGst };
    }

    function isDealerRowActive(row, state) {
        return TOGGLE_KEYS.includes(row.key) ? (state.activestatus == 1) : true;
    }

    // Modal ke footer totals (full re-render ke bina)
    function recalcDealerTotals() {
        let grandTotal = 0, sumBasic = 0, sumDiscount = 0;
        dealerBreakdown.forEach(function (row, i) {
            const st = dealerRowState[i] || { discount: 0, activestatus: 1 };
            if (!isDealerRowActive(row, st)) return;
            const c = calcDealerRowAmounts(row, st.discount);
            grandTotal  += c.total;
            sumBasic    += c.dispBasic;
            sumDiscount += c.discount;
        });
        $('#dealerTotalBasic').text(sumBasic.toFixed(2));
        $('#dealerTotalDiscount').text(sumDiscount.toFixed(2));
        $('#dealerTotalAmount').text(grandTotal.toFixed(2));
        updateDealerCalculatedPreview();
    }

    function updateDealerSubsidyBlock() {
        const exRow = dealerBreakdown.find(r => r.key === 'exShowroomPrice');
        if (!exRow || num(exRow.subsidy) <= 0) {
            $('#dealerSubsidyBlock').addClass('d-none');
            return;
        }
        const original = num(exRow.basic);
        const subsidy  = num(exRow.subsidy);
        const taxSlab  = num(exRow.tax);

        const gstAmt = original * taxSlab / 100;
        const totalBeforeSubsidy = original + gstAmt;
        const after = Math.max(totalBeforeSubsidy - subsidy, 0);
        $('#dealerExShowroomOriginal').text('₹ ' + totalBeforeSubsidy.toFixed(2));
        $('#dealerSubsidyAmount').text('- ₹ ' + subsidy.toFixed(2));
        $('#dealerExShowroomAfterSubsidy').text('₹ ' + after.toFixed(2));

        $('#dealerSubsidyBlock').removeClass('d-none');
    }

    // Reset modal (called before a fresh load and after row add)
    function resetDealerPriceModal() {
        dealerBreakdown = [];
        dealerSchemes   = [];
        dealerSubsidy   = 0;
        Object.keys(dealerRowState).forEach(k => delete dealerRowState[k]);

        $('#dealerPriceBreakdownBody').html('');
        $('#dealerTotalBasic').text('0.00');
        $('#dealerTotalDiscount').text('0.00');
        $('#dealerTotalAmount').text('0.00');
        $('#modal_transportCharge').val('0');
        $('#modalCalculatedDealerPrice').text('₹ 0.00');
        $('#dealerSubsidyBlock').addClass('d-none');
        $('#modal-transportCharge-error').addClass('d-none').text('');
        $('#modal_transportCharge').removeClass('is-invalid');
    }

        function loadSubDealerPriceDates(purchasedetailsId) {
        selectedSubDealerSource = null;
        $('#subDealerPriceId').html('<option value="">Select Date</option>');

        if (!purchasedetailsId) return;

        $.ajax({
            url: "{{ url('branch/vehicle-stock-transfer/sub-dealer-price-dates') }}/" + purchasedetailsId,
            type: 'GET',
            success: function (rows) {
                if (!rows || rows.length === 0) {
                    $('#subDealerPriceId').html('<option value="">No price found</option>');
                    return;
                }

                let html = '<option value="">Select Date</option>';
                rows.forEach(function (r, idx) {
                    const label = r.date + ' - ' + r.salesPrice;
                    const selected = idx === 0 ? 'selected' : '';
                    html += `<option value="${r.encrypted_id}" ${selected}>${label}</option>`;
                });

                $('#subDealerPriceId').html(html);
                selectedSubDealerSource = rows[0].encrypted_id; // default: latest date selected
            },
            error: function () {
                $('#subDealerPriceId').html('<option value="">Select Date</option>');
            }
        });
    }

    // Date dropdown change -> naya source set karo, purana calculation reset karo
    $('#subDealerPriceId').on('change', function () {
        selectedSubDealerSource = $(this).val() || null;

        $('#dealerPrice').val('');
        dealerPriceCalculated = false;
        dealerPriceBreakup = {};
        resetDealerPriceModal();
    });

    // ── Load breakdown from subdealervariant table (ajax) ────
    function loadDealerPriceBreakdown(purchasedetailsId) {
        resetDealerPriceModal();
        dealerPriceCalculated = false;
        dealerPriceBreakup    = {};
        $('#dealerPrice').val('');

        let url = "{{ url('branch/vehicle-stock-transfer/sub-dealer-variant-data') }}/" + purchasedetailsId;
        if (selectedSubDealerSource) {
            url += '?source=' + encodeURIComponent(selectedSubDealerSource);
        }

        $.ajax({
            url: url,
            type: 'GET',
            success: function (res) {
                dealerBreakdown = res.breakdown || [];
                dealerSchemes   = res.schemes   || [];
                dealerSubsidy   = num(res.subsidy);

                dealerBreakdown.forEach((row, idx) => {
                    dealerRowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
                });

                renderDealerBreakdownTable();
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.error || 'Sub dealer price not found for this variant');
            }
        });
    }

    // ── RENDER breakdown table inside modal ──────────────────
    function renderDealerBreakdownTable() {
        let html = '';

        dealerBreakdown.forEach(function (row, idx) {
            const state        = dealerRowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const isToggleable = TOGGLE_KEYS.includes(row.key);
            const isActive     = isDealerRowActive(row, state);
            const rowInactive  = !isActive;

            const c        = calcDealerRowAmounts(row, rowInactive ? 0 : state.discount);
            const taxSlab  = c.tax;
            const discount = rowInactive ? 0 : c.discount;
            const rowTotal = rowInactive ? 0 : c.total;

            const matched = dealerSchemes.filter(function (s) {
                const sd = (s.descriptionScheme || '').toLowerCase().trim();
                const rn = (row.name || '').toLowerCase().trim();
                return sd === rn || rn.includes(sd) || sd.includes(rn);
            });

            let schemeCell = '<span class="text-muted small">-</span>';
            if (!rowInactive && matched.length > 0) {
                let opts = '<option value="">-- No Scheme --</option>';
                matched.forEach(function (s) {
                    const sel = (state.schemeId == s.id) ? 'selected' : '';
                    opts += '<option value="' + s.id + '" data-amount="' + num(s.schemeAmount).toFixed(2) + '" ' + sel + '>'
                        + escHtml(s.schemeTypeName || s.descriptionScheme)
                        + ' (₹ ' + num(s.schemeAmount).toLocaleString('en-IN') + ')</option>';
                });
                schemeCell = '<select class="form-select form-select-sm dealer-scheme-select" data-row="' + idx + '">' + opts + '</select>';
            }

            const hasScheme    = matched.length > 0 && state.schemeId && !rowInactive;
            const isZeroBasic  = c.basic === 0;
            const discReadonly = (hasScheme || isZeroBasic || rowInactive) ? 'readonly' : '';
            const discVal      = (isZeroBasic || rowInactive) ? '0' : (discount > 0 ? discount : '');

            const discountCell = '<input type="number" min="0" max="' + c.maxDisc.toFixed(2) + '" '
                + 'class="form-control form-control-sm text-end dealer-discount-input" '
                + 'data-row="' + idx + '" value="' + discVal + '" placeholder="0" ' + discReadonly
                + (rowInactive ? ' style="background:#f8f9fa;cursor:not-allowed;"' : '') + '>';

            let activeCell = '<td></td>';
            if (isToggleable) {
                activeCell = '<td class="text-center"><input type="checkbox" class="form-check-input dealer-active-toggle" data-row="' + idx + '" ' + (isActive ? 'checked' : '') + '></td>';
            }

            html += '<tr ' + (rowInactive ? 'class="text-muted"' : '') + ' data-row="' + idx + '">'
                + '<td class="fw-bold">' + escHtml(row.name) + '</td>'
                + '<td>' + escHtml(row.hsnCode || '') + '</td>'
                + '<td class="text-end dealer-basic-cell">' + c.dispBasic.toFixed(2) + '</td>'
                + '<td class="text-center">' + (taxSlab > 0 ? taxSlab + '%' : '-') + '</td>'
                + '<td>' + schemeCell + '</td>'
                + '<td>' + discountCell + '</td>'
                + '<td class="text-end dealer-amount-cell">' + rowTotal.toFixed(2) + '</td>'
                + activeCell
                + '</tr>';
        });

        $('#dealerPriceBreakdownBody').html(html);
        updateDealerSubsidyBlock();
        recalcDealerTotals();
    }

    // ── SCHEME SELECT change ──────────────────────────────────
    $(document).on('change', '.dealer-scheme-select', function () {
        const idx      = parseInt($(this).data('row'));
        const selected = $(this).find(':selected');
        const schemeId = $(this).val();
        const amount   = num(selected.data('amount'));

        if (!dealerRowState[idx]) dealerRowState[idx] = { discount: 0, schemeId: null };

        if (schemeId) {
            const row = dealerBreakdown[idx];
            const c0  = row ? calcDealerRowAmounts(row, 0) : null;

            if (!c0 || c0.basic === 0) {
                $(this).val('');
                dealerRowState[idx].discount = 0;
                dealerRowState[idx].schemeId = null;
                toastr.warning('Scheme cannot be applied when Basic Price is 0.');
            } else {
                dealerRowState[idx].discount = Math.min(amount, c0.maxDisc);
                dealerRowState[idx].schemeId = schemeId;
            }
        } else {
            dealerRowState[idx].discount = 0;
            dealerRowState[idx].schemeId = null;
        }
        renderDealerBreakdownTable();
    });

    $(document).on('change', '.dealer-active-toggle', function () {
        const idx = parseInt($(this).data('row'));
        if (!dealerRowState[idx]) dealerRowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
        dealerRowState[idx].activestatus = $(this).is(':checked') ? 1 : 0;

        if (!$(this).is(':checked')) {
            dealerRowState[idx].discount = 0;
            dealerRowState[idx].schemeId = null;
        }
        renderDealerBreakdownTable();
    });

    // ── DISCOUNT INPUT change ─────────────────────────────────
    $(document).on('input', '.dealer-discount-input', function () {
        const idx = parseInt($(this).data('row'));
        const row = dealerBreakdown[idx];
        const c0  = calcDealerRowAmounts(row, 0);

        if (c0.basic === 0) { $(this).val('0'); return; }

        let discount = num($(this).val());
        if (discount > c0.maxDisc) { discount = c0.maxDisc; $(this).val(discount.toFixed(2)); }
        if (discount < 0) { discount = 0; $(this).val(0); }

        if (!dealerRowState[idx]) dealerRowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };
        dealerRowState[idx].discount = discount;

        const c = calcDealerRowAmounts(row, discount);
        $(this).closest('tr').find('.dealer-amount-cell').text(c.total.toFixed(2));
        $(this).closest('tr').find('.dealer-basic-cell').text(c.dispBasic.toFixed(2));

        recalcDealerTotals();
    });

    // ── TRANSPORT CHARGE input change ────────────────────────
    $(document).on('input change', '#modal_transportCharge', function () {
        updateDealerCalculatedPreview();
    });

    function updateDealerCalculatedPreview() {
        const breakdownTotal  = num($('#dealerTotalAmount').text());
        const transportCharge = num($('#modal_transportCharge').val());
        const total = breakdownTotal + transportCharge;
        $('#modalCalculatedDealerPrice').text('₹ ' + total.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
    }

    // ── OPEN MODAL BUTTON ──────────────────────────────────────
        // ── OPEN OFFCANVAS BUTTON ──────────────────────────────────
    $('#openDealerPriceModalBtn').on('click', function() {
        const purchasedetailsId = $('#purchasedetailsId').val();
        if (!purchasedetailsId) { toastr.error('Please select Chassis No first'); return; }

        if (!selectedSubDealerSource) {
            toastr.error('Please select Sub Dealer Price Date first');
            $('#add-subDealerPriceId-error').removeClass('d-none').text('Please select a date');
            return;
        }
        $('#add-subDealerPriceId-error').addClass('d-none').text('');

        const offcanvasEl = document.getElementById('dealerPriceOffcanvas');
        const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
        offcanvas.show();

        loadDealerPriceBreakdown(purchasedetailsId);
    });

    // ── APPLY BUTTON — validate + calculate + set Dealer Price ──
    $('#applyDealerPriceBtn').on('click', function() {
        const transportVal = $('#modal_transportCharge').val();
        if (transportVal === '' || transportVal === null || isNaN(parseFloat(transportVal))) {
            $('#modal-transportCharge-error').removeClass('d-none').text('Transport Charge is required');
            $('#modal_transportCharge').addClass('is-invalid');
            toastr.error('Please enter Transport Charge');
            return;
        }
        $('#modal-transportCharge-error').addClass('d-none').text('');
        $('#modal_transportCharge').removeClass('is-invalid');

        if (!dealerBreakdown.length) {
            toastr.error('Please select a Chassis No to load price');
            return;
        }

        const breakup = {};
        let grandTotal = 0;

        dealerBreakdown.forEach(function (row, idx) {
            const state        = dealerRowState[idx] || { discount: 0, schemeId: null, activestatus: 1 };
            const isToggleable = TOGGLE_KEYS.includes(row.key);
            const isActive     = isDealerRowActive(row, state);

            const c         = calcDealerRowAmounts(row, isActive ? state.discount : 0);
            const discount  = isActive ? c.discount : 0;
            const gstAmount = isActive ? c.dispGst  : 0;   // print wala GST save hoga
            const rowTotal  = isActive ? c.total    : 0;

            grandTotal += rowTotal;

            const k = row.key;
            breakup[k]               = c.basic;              // hamesha FULL basic
            breakup[k + 'Tax']       = c.tax;
            breakup[k + 'SchemeId']  = isActive ? (state.schemeId || 0) : 0;
            breakup[k + 'Discount']  = discount;
            breakup[k + 'GstAmount'] = gstAmount;
            breakup[k + 'Amount']    = rowTotal;

            if (isToggleable) breakup[k + 'Active'] = isActive ? 1 : 0;
            if (k === 'exShowroomPrice') breakup['subsidy'] = num(row.subsidy);
        });

        const transportCharge = num($('#modal_transportCharge').val());
        breakup['transportCharge'] = transportCharge;
        grandTotal += transportCharge;

        $('#dealerPrice').val(grandTotal.toFixed(2));
        dealerPriceBreakup    = breakup;
        dealerPriceCalculated = true;

        $('#add-dealerPrice-error').addClass('d-none').text('');

        // ── modal hide ki jagah offcanvas hide ──
        const offcanvasEl = document.getElementById('dealerPriceOffcanvas');
        const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
        offcanvas.hide();

        toastr.success('Dealer Price calculated successfully');
    });

    // ================================================================
    // ACCESSORIES: Yes/No radio → image upload enable/disable
    // (Same logic as Vehicle Purchase Items page)
    // ================================================================
    function setAccessoryUploadState(key, isYes) {
        const $uploadBox  = $('.accessory-upload-box[data-accessory-key="' + key + '"]');
        const $fileInput  = $uploadBox.find('input[type="file"]');
        const $errorDiv   = $('#add-' + key + 'Image-error');

        if (isYes) {
            // Enable upload box
            $uploadBox.removeClass('disabled-box');
            $uploadBox.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
            $fileInput.prop('disabled', false);
        } else {
            // Disable upload box
            $uploadBox.addClass('disabled-box');
            $uploadBox.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
            $fileInput.prop('disabled', true).val('');

            // Reset visual state of the box
            $uploadBox.removeClass('border-success border-danger');
            $uploadBox.find('i').removeClass().addClass('fa fa-upload');

            // Clear any error shown
            $errorDiv.addClass('d-none').text('');
        }
    }

    function initAllAccessoryStates() {
        accessoryKeys.forEach(function(key) {
            const selected = $('input[name="' + key + '"]:checked').val();
            // Default "Yes" is checked in HTML so isYes = true on init
            setAccessoryUploadState(key, selected === 'Yes');
        });
    }

    // Run once on page load
    initAllAccessoryStates();

    // Radio change handler
    $(document).on('change', '.accessory-radio', function() {
        const key = $(this).data('accessory-key');
        setAccessoryUploadState(key, $(this).val() === 'Yes');
    });

    // ── Upload box click ────────────────────────────────────
    $(document).on('click', '.transfer-upload-box', function(e) {
        if (!$(e.target).is('input')) {
            $(this).find('input[type="file"]').trigger('click');
        }
    });

    // ── File select → UI update ─────────────────────────────
    $(document).on('change', '.transfer-file-input', function() {
        const file = this.files[0];
        const box  = $(this).closest('.transfer-upload-box');
        if (file) {
            box.addClass('border-success').removeClass('border-danger');
            if (file.type === 'application/pdf') {
                box.find('> i').removeClass().addClass('fa fa-check-circle text-success');
                box.find('.upload-label-text').text('PDF Uploaded');
            } else {
                box.find('> i').removeClass().addClass('fa fa-check-circle text-success');
                box.find('.upload-label-text').text('Uploaded');
            }
        }
    });

    isSameState = true; // default fallback
    $('#branchId').on('change', function () {
        const branchId = $(this).val();

        // Main Branch => hamesha Credit, terms/account hide
        if (branchId === '0') {
            $('#terms').val('Credit').trigger('change').closest('.col-lg-2').hide();
            $('#accountDiv').hide();
        } else {
            $('#terms').closest('.col-lg-2').show();
        }

        if (branchId === '' || branchId === null) {
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
            isSameState = true;
            updateTotals();
            return;
        }

        $.ajax({
            url: `/branch/vehicle-stock-transfer/party-info/${branchId}`,
            method: 'GET',
            dataType: 'json',
            success: function (res) {

                $('#ownerName').val(res.data.accountName);
                $('#mobileNo').val(res.data.mobileNo);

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

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        return `${String(d.getDate()).padStart(2,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${d.getFullYear()}`;
    }

    // ── Select2 formatOption ────────────────────────────────
    function formatOption(option) {
        if (!option.id) return option.text;
        const $o = $('#purchasedetailsId option[value="' + option.id + '"]');
        if (!$o.length) return option.text;

        const chassis = $o.attr('data-chassis') || '';
        const battery = $o.attr('data-battery') || '';
        const key     = $o.attr('data-key') || '';
        const motor   = $o.attr('data-motor') || '';
        const date    = $o.attr('data-date') || '';

        let daysDiff = '';
        if (date) {
            const parts = date.split('-');
            if (parts.length === 3) {
                const inwardDate = new Date(parts[2], parts[1]-1, parts[0]);
                const todayD = new Date();
                inwardDate.setHours(0,0,0,0);
                todayD.setHours(0,0,0,0);
                daysDiff = Math.floor((todayD - inwardDate) / (1000*60*60*24));
            }
        }

        return `
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;">
                <div>
                    <div style="font-weight:600;font-size:14px;">
                        Chassis No : ${chassis} <br>
                        Battery No : ${battery} <br>
                        Key No : ${key}
                    </div>
                </div>
                <div>
                    <div style="font-weight:600;">Inward Date :
                        <span style="font-size:11px;background:#f1f3f5;padding:4px 8px;border-radius:6px;color:#555;">${date}</span>
                    </div>
                    <div style="font-weight:600;margin-top:5px;">Days :
                        <span style="font-size:11px;background:#f1f3f5;padding:4px 8px;border-radius:6px;color:#555;">${daysDiff}</span>
                    </div>
                    <div style="font-weight:600;margin-top:5px;">Motor No : ${motor}</div>
                </div>
            </div>`;
    }

    function formatSelection(option) {
        if (!option.id) return option.text;
        const $o = $('#purchasedetailsId option[value="' + option.id + '"]');
        return $o.length ? ($o.attr('data-chassis') || option.text) : option.text;
    }

    $('#purchasedetailsId').select2({
        placeholder: "Select Vehicle",
        width: '100%',
        templateResult: formatOption,
        templateSelection: formatSelection,
        escapeMarkup: function(m) { return m; }
    });

    // ── Chassis select → fill fields ────────────────────────
    // NOTE: Dealer Price ab chassis select hote hi auto-load nahi hoti.
    // User "Calculate Dealer Price" (calculator icon) click karega tabhi
    // Dealer Price Calculation modal khulega aur subdealervariant + scheme
    // wala breakdown load hoga (see openDealerPriceModalBtn handler above).
    $('#purchasedetailsId').on('change', function() {
        const id = $(this).val();

        // Reset Dealer Price whenever chassis changes
        $('#dealerPrice').val('');
        dealerPriceCalculated = false;
        dealerPriceBreakup = {};
        resetDealerPriceModal();
        loadSubDealerPriceDates(id);

        if (!id) return;
        $.ajax({
            url: "/branch/vehicle-purchase-item/view/" + id,
            type: "GET",
            success: function(res) {
                $('#modelName').val(res.modelName);
                $('#variantName').val(res.variantName);
                $('#colourName').val(res.colourName);
                $('#itemName').val(res.itemName);
                $('#itemCode').val(res.codeNo);
                $('#vehicleSrNo').val(res.vehicleSrNo);
                $('#chassisNo').val(res.chassisNo);
                $('#batteryNo').val(res.batteryNo);
                $('#motorNo').val(res.motorNo);
                $('#chargerNo').val(res.chargerNo);
                $('#keyNo').val(res.keyNo);
                $('#batchNumber').val(res.batchNumber);

                // Set accessory radio values from API response
                accessoryKeys.forEach(function(key) {
                    const val = res[key] || 'Yes';
                    $('input[name="' + key + '"][value="' + val + '"]').prop('checked', true);
                    // Update upload state based on API returned value
                    setAccessoryUploadState(key, val === 'Yes');
                });

                $('#mfgBatchDate').val(formatDate(res.mfgBatchDate));
                $('#grnRecordDate').val(formatDate(res.grnRecordDate));
            }
        });
    });

    // ── State ───────────────────────────────────────────────
    let selectedItems = [];
    let itemCounter   = 0;
    let storedImages  = {};

    const allImageFields = [
        'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
        'leftImage','rightImage','topImage','bottomImage',
        'metinImage','guardsImage','mirrorImage','warrantyBookImage',
        'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'
    ];

    // Vehicle-only images (not accessories) — same as Purchase Items page
    const vehicleOnlyImageFields = [
        'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
        'leftImage','rightImage','topImage','bottomImage'
    ];

    const readAsBase64 = (file) => new Promise((resolve) => {
        const reader = new FileReader();
        reader.onload = (e) => resolve(e.target.result);
        reader.readAsDataURL(file);
    });

    // ── Add Item ────────────────────────────────────────────
    $('#addPurchaseItem').on('click', function() {

        const purchasedetailsId = $('#purchasedetailsId').val();
        if (!purchasedetailsId) { toastr.error('Please select item'); return; }

        if (!dealerPriceCalculated || !$('#dealerPrice').val() || parseFloat($('#dealerPrice').val()) <= 0) {
            toastr.error('Please calculate Dealer Price first');
            $('#add-dealerPrice-error').removeClass('d-none').text('Dealer Price calculation is required');
            return;
        }

        const chassisNo = $('#chassisNo').val().trim().toUpperCase();
        const batteryNo = $('#batteryNo').val().trim().toUpperCase();
        const motorNo   = $('#motorNo').val().trim().toUpperCase();

        if (!chassisNo || !batteryNo) { toastr.error('Chassis No & Battery No required'); return; }

        if (selectedItems.includes(purchasedetailsId)) { toastr.error('This item already added'); return; }

        // ── Step 1: Validate vehicle images (based on vehicleImagesRequired) ─
        let imgMissing = false;

        vehicleOnlyImageFields.forEach(function(imgName) {
            const $uploadBox = $('.transfer-upload-box[data-name="' + imgName + '"]');
            const fileInput  = $uploadBox.find('input[type="file"]')[0];
            const $errorDiv  = $('#add-' + imgName + '-error');

            if (vehicleImagesRequired) {
                // Images are REQUIRED
                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    $errorDiv.removeClass('d-none').text(imgName.replace('Image','') + ' image is required');
                    $uploadBox.addClass('border-danger').removeClass('border-success');
                    imgMissing = true;
                } else if (!/^image\//.test(fileInput.files[0].type) && fileInput.files[0].type !== 'application/pdf') {
                    $errorDiv.removeClass('d-none').text('Only image or PDF files are allowed');
                    imgMissing = true;
                } else {
                    $errorDiv.addClass('d-none').text('');
                    $uploadBox.removeClass('border-danger');
                }
            } else {
                // Images are OPTIONAL — only check type if a file was selected
                if (fileInput && fileInput.files && fileInput.files.length > 0) {
                    if (!/^image\//.test(fileInput.files[0].type) && fileInput.files[0].type !== 'application/pdf') {
                        $errorDiv.removeClass('d-none').text('Only image or PDF files are allowed');
                        imgMissing = true;
                    } else {
                        $errorDiv.addClass('d-none').text('');
                    }
                } else {
                    $errorDiv.addClass('d-none').text('');
                    $uploadBox.removeClass('border-danger');
                }
            }
        });

        // ── Step 2: Validate accessory images (Yes → required, No → skip) ──
        accessoryKeys.forEach(function(key) {
            const selectedVal = $('input[name="' + key + '"]:checked').val();
            const $uploadBox  = $('.accessory-upload-box[data-accessory-key="' + key + '"]');
            const fileInput   = $uploadBox.find('input[type="file"]')[0];
            const $errorDiv   = $('#add-' + key + 'Image-error');

            if (selectedVal === 'Yes') {
                // Image is REQUIRED when Yes is selected
                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    $errorDiv.removeClass('d-none').text(key + ' image is required when Yes is selected');
                    $uploadBox.addClass('border-danger').removeClass('border-success');
                    imgMissing = true;
                } else if (!/^image\//.test(fileInput.files[0].type) && fileInput.files[0].type !== 'application/pdf') {
                    $errorDiv.removeClass('d-none').text('Only image or PDF files are allowed');
                    imgMissing = true;
                } else {
                    $errorDiv.addClass('d-none').text('');
                    $uploadBox.removeClass('border-danger');
                }
            } else {
                // No selected → image not required, clear any error
                $errorDiv.addClass('d-none').text('');
                $uploadBox.removeClass('border-danger');
            }
        });

        if (imgMissing) {
            toastr.error('Please fix image upload errors before adding');
            return;
        }

        // ── Step 3: Local duplicate check ───────────────────
        let localDuplicate = false;
        $('#purchaseDetailsTable tbody tr').each(function() {
            const rowChassis = String($(this).data('chassis') || '').toUpperCase();
            const rowBattery = String($(this).data('battery') || '').toUpperCase();
            const rowMotor   = String($(this).data('motor')   || '').toUpperCase();
            if (rowChassis === chassisNo || rowBattery === batteryNo || rowMotor === motorNo) {
                localDuplicate = true;
                return false;
            }
        });

        if (localDuplicate) {
            toastr.error('This Chassis No, Battery No or Motor No is already added in this transfer!');
            return;
        }

        // ── Step 4: DB duplicate check ───────────────────────
        $.ajax({
            url: "{{ route('branch.purchase.check_duplicate_chassis_battery') }}",
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                chassisNo:         chassisNo,
                batteryNo:         batteryNo,
                motorNo:           motorNo,
                purchaseDetailsId: purchasedetailsId
            },
            success: function(res) {
                if (res.exists) {
                    let msg = 'Duplicate found!';
                    if      (res.chassis_exists && res.battery_exists && res.motor_exists)
                        msg = 'Chassis No, Battery No, and Motor No already exist in another record.';
                    else if (res.chassis_exists && res.battery_exists)
                        msg = `Chassis No "${chassisNo}" and Battery No "${batteryNo}" already exist.`;
                    else if (res.chassis_exists && res.motor_exists)
                        msg = `Chassis No "${chassisNo}" and Motor No "${motorNo}" already exist.`;
                    else if (res.battery_exists && res.motor_exists)
                        msg = `Battery No "${batteryNo}" and Motor No "${motorNo}" already exist.`;
                    else if (res.chassis_exists)
                        msg = `Chassis No "${chassisNo}" already exists in another record.`;
                    else if (res.battery_exists)
                        msg = `Battery No "${batteryNo}" already exists in another record.`;
                    else if (res.motor_exists)
                        msg = `Motor No "${motorNo}" already exists in another record.`;
                    toastr.error(msg);
                    return;
                }
                proceedToAddRow();
            },
            error: function() {
                toastr.error('Could not verify duplicates. Please try again.');
            }
        });

        // ── Proceed to add row after all validations pass ───
        function proceedToAddRow() {

            const vehicleSrNo    = $('#vehicleSrNo').val();
            const modelName      = $('#modelName').val();
            const variantName    = $('#variantName').val();
            const colourName     = $('#colourName').val();
            const itemName       = $('#itemName').val();
            const itemCode       = $('#itemCode').val();
            const mfgBatchDate   = $('#mfgBatchDate').val();
            const batchNumber    = $('#batchNumber').val();
            const grnRecordDate  = $('#grnRecordDate').val();
            const chargerNo      = $('#chargerNo').val();
            const keyNo          = $('#keyNo').val();
            const dealerPrice    = $('#dealerPrice').val();

            const accessoryValues = {};
            accessoryKeys.forEach(function(key) {
                accessoryValues[key] = $('input[name="' + key + '"]:checked').val() || 'Yes';
            });

            itemCounter++;
            const currentIndex = itemCounter;
            storedImages[currentIndex] = {};

            const imagePromises = [];
            $('#inputFormRow .transfer-file-input').each(function() {
                const fieldName = $(this).data('fieldname');
                // Only read enabled (not disabled) file inputs that have a file
                if (!$(this).prop('disabled') && this.files && this.files.length > 0) {
                    const file = this.files[0];
                    const promise = readAsBase64(file).then(function(base64) {
                        storedImages[currentIndex][fieldName] = base64;
                    });
                    imagePromises.push(promise);
                }
            });

            Promise.all(imagePromises).then(function() {

                // Build image badge preview
                let imgPreviewHtml = '<div class="mt-2 d-flex flex-wrap gap-1">';
                allImageFields.forEach(function(fn) {
                    if (storedImages[currentIndex][fn]) {
                        imgPreviewHtml += '<span class="badge bg-success" style="font-size:11px;">'
                                        + fn.replace('Image','') + '</span>';
                    }
                });
                imgPreviewHtml += '</div>';

                const rowHtml =
                    '<tr data-index="' + currentIndex + '"'
                    + ' data-chassis="' + chassisNo + '"'
                    + ' data-battery="' + batteryNo + '"'
                    + ' data-motor="'   + motorNo   + '">' +
                        '<td>' + currentIndex + '</td>' +
                        '<td>' + itemName + '</td>' +
                        '<td>' + itemCode + '</td>' +
                        '<td>' + modelName + '</td>' +
                        '<td>' + variantName + '</td>' +
                        '<td>' + colourName + '</td>' +
                        '<td>' + dealerPrice + '</td>' +
                        '<td>' + formatValueWithTax(dealerPriceBreakup.exShowroomPrice, dealerPriceBreakup.exShowroomPriceTax) + '</td>' +
                        '<td>' + formatValueOnly(dealerPriceBreakup.insurance) + '</td>' +
                        '<td>' + formatValueWithTax(dealerPriceBreakup.roadSideAssistance, dealerPriceBreakup.roadSideAssistanceTax) + '</td>' +
                        '<td>' + formatValueWithTax(dealerPriceBreakup.exWarranty3_2, dealerPriceBreakup.exWarranty3_2Tax) + '</td>' +
                        '<td>' + formatValueOnly(dealerPriceBreakup.hypothecationCharge) + '</td>' +
                        '<td>' + formatValueWithTax(dealerPriceBreakup.RTORegistrationCharge, dealerPriceBreakup.RTORegistrationChargeTax) + '</td>' +
                        '<td>' + formatValueWithTax(dealerPriceBreakup.pdi, dealerPriceBreakup.pdiTax) + '</td>' +
                        '<td>' + formatValueWithTax(dealerPriceBreakup.hsrpCharge, dealerPriceBreakup.hsrpChargeTax) + '</td>' +
                        '<td>' + formatValueOnly(dealerPriceBreakup.transportCharge) + '</td>' +
                        '<td>' + mfgBatchDate + '</td>' +
                        '<td>' + grnRecordDate + '</td>' +
                        '<td>' + batchNumber + '</td>' +
                        '<td>' + chassisNo + '</td>' +
                        '<td>' + batteryNo + '</td>' +
                        '<td>' + motorNo + '</td>' +
                        '<td>' + chargerNo + '</td>' +
                        '<td>' + keyNo + '</td>' +
                        '<td>' + accessoryValues.metin + '</td>' +
                        '<td>' + accessoryValues.guards + '</td>' +
                        '<td>' + accessoryValues.mirror + '</td>' +
                        '<td>' + accessoryValues.warrantyBook + '</td>' +
                        '<td>' + accessoryValues.toolKit + '</td>' +
                        '<td>' + accessoryValues.lediseFootRest + '</td>' +
                        '<td>' + accessoryValues.odoMeter + '</td>' +
                        '<td>' + accessoryValues.manual + '</td>' +
                        '<td class="text-center">' +
                            '<button type="button" class="btn btn-info btn-sm viewRowImages mb-1" data-index="' + currentIndex + '" title="View Images"><i class="fa fa-eye"></i></button>' +
                            '<br>' +
                            '<button type="button" class="btn btn-danger btn-sm removeRow" title="Remove"><i class="fa fa-trash"></i></button>' +
                        '</td>' +
                    '</tr>';

                $('#emptyRow').remove();
                $('#purchaseDetailsTable tbody').append(rowHtml);

                // Hidden fields for form submit
                const h = currentIndex;
                let hiddenFields =
                    '<input type="hidden" name="items[' + h + '][purchasedetailsId]" value="' + purchasedetailsId + '">' +
                    '<input type="hidden" name="items[' + h + '][vehicleSrNo]"       value="' + vehicleSrNo + '">' +
                    '<input type="hidden" name="items[' + h + '][modelName]"          value="' + modelName + '">' +
                    '<input type="hidden" name="items[' + h + '][variantName]"        value="' + variantName + '">' +
                    '<input type="hidden" name="items[' + h + '][colourName]"         value="' + colourName + '">' +
                    '<input type="hidden" name="items[' + h + '][itemName]"           value="' + itemName + '">' +
                    '<input type="hidden" name="items[' + h + '][itemCode]"           value="' + itemCode + '">' +
                    '<input type="hidden" name="items[' + h + '][mfgBatchDate]"       value="' + mfgBatchDate + '">' +
                    '<input type="hidden" name="items[' + h + '][batchNumber]"        value="' + batchNumber + '">' +
                    '<input type="hidden" name="items[' + h + '][grnRecordDate]"      value="' + grnRecordDate + '">' +
                    '<input type="hidden" name="items[' + h + '][chassisNo]"          value="' + chassisNo + '">' +
                    '<input type="hidden" name="items[' + h + '][batteryNo]"          value="' + batteryNo + '">' +
                    '<input type="hidden" name="items[' + h + '][motorNo]"            value="' + motorNo + '">' +
                    '<input type="hidden" name="items[' + h + '][chargerNo]"          value="' + chargerNo + '">' +
                    '<input type="hidden" name="items[' + h + '][keyNo]"              value="' + keyNo + '">' +
                    '<input type="hidden" name="items[' + h + '][dealerPrice]"        value="' + dealerPrice + '">';

                    // Dealer Price breakup hidden fields
                    // (contains: exShowroomPrice, exShowroomPriceTax, exShowroomPriceSchemeId, exShowroomPriceDiscount,
                    //  exShowroomPriceGstAmount, exShowroomPriceAmount, subsidy, insurance..., transportCharge, etc.)
                    Object.keys(dealerPriceBreakup).forEach(function(key) {
                        hiddenFields += '<input type="hidden" name="items[' + h + '][' + key + ']" value="' + dealerPriceBreakup[key] + '">';
                    });

                // Accessory hidden fields
                accessoryKeys.forEach(function(key) {
                    hiddenFields += '<input type="hidden" name="items[' + h + '][' + key + ']" value="' + accessoryValues[key] + '">';
                });

                $('#addPurchaseForm').append(hiddenFields);

                // Mark option as already added in select
                const opt = $('#purchasedetailsId option[value="' + purchasedetailsId + '"]');
                opt.prop('disabled', true).text(opt.text() + ' (Already Added)');
                selectedItems.push(purchasedetailsId);

                $('#purchasedetailsId').val('').trigger('change.select2');
                resetFormValue();

                // Dealer Price reset
                $('#dealerPrice').val('');
                dealerPriceCalculated = false;
                dealerPriceBreakup = {};
                resetDealerPriceModal();

                toastr.success('Row added successfully');

                updateTotals();

            }); // Promise.all end
        } // proceedToAddRow end

    }); // #addPurchaseItem end

    // ── Remove row ──────────────────────────────────────────
    $(document).on('click', '.removeRow', function() {
        const row               = $(this).closest('tr');
        const index             = row.data('index');
        const purchasedetailsId = $('input[name="items[' + index + '][purchasedetailsId]"]').val();

        selectedItems = selectedItems.filter(function(id) { return id != purchasedetailsId; });
        delete storedImages[index];

        const opt = $('#purchasedetailsId option[value="' + purchasedetailsId + '"]');
        opt.prop('disabled', false).text(opt.text().replace(' (Already Added)', ''));

        $('input[name^="items[' + index + ']"]').remove();
        row.remove();

        updateTotals();

        if ($('#purchaseDetailsTable tbody tr').length === 0) {
            $('#purchaseDetailsTable tbody').html(
                '<tr id="emptyRow"><td colspan="33" class="text-center text-muted">' +
                '<img src="{{ asset('assets/img/not_found.png') }}"></td></tr>'
            );
        }
    });

    // ── View images modal ───────────────────────────────────
    $(document).on('click', '.viewRowImages', function() {
        const index = $(this).data('index');
        const imgs  = storedImages[index] || {};

        const vehicleFields   = ['chassisImage','batteryImage','motorImage','chargerImage','keyImage'];
        const accessoryFields = ['metinImage','guardsImage','mirrorImage','warrantyBookImage',
                                 'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'];
        const viewFields      = ['leftImage','rightImage','topImage','bottomImage'];

        const labels = {
            chassisImage:'Chassis', batteryImage:'Battery', motorImage:'Motor',
            chargerImage:'Charger', keyImage:'Key',
            metinImage:'Metin', guardsImage:'Guards', mirrorImage:'Mirror',
            warrantyBookImage:'Warranty Book', toolKitImage:'Tool Kit',
            lediseFootRestImage:'Foot Rest', odoMeterImage:'Odo Meter', manualImage:'Manual',
            leftImage:'Left View', rightImage:'Right View', topImage:'Top View', bottomImage:'Bottom View'
        };

        function buildImgSection(fields, containerId) {
            let html = '';
            fields.forEach(function(fn) {
                const src = imgs[fn];
                html += '<div class="col-lg-3 col-md-4 col-sm-6 text-center mb-3">' +
                        '<p class="fw-bold mb-1" style="font-size:13px;">' + labels[fn] + '</p>';
                if (src) {
                    const isPdf = src.indexOf('data:application/pdf') === 0;
                    if (isPdf) {
                        html += '<div style="height:160px;border:1px solid #ddd;border-radius:6px;display:flex;' +
                                'align-items:center;justify-content:center;background:#fafafa;">' +
                                '<i class="fa fa-file-pdf-o text-danger" style="font-size:48px;"></i></div>' +
                                '<a href="' + src + '" download="' + fn + '.pdf" class="btn btn-sm btn-outline-danger mt-2 d-block">' +
                                '<i class="fa fa-download me-1"></i>Download PDF</a>';
                    } else {
                        html += '<img src="' + src + '" class="preview-img">' +
                                '<a href="' + src + '" download="' + fn + '.jpg" class="btn btn-sm btn-outline-primary mt-2 d-block">' +
                                '<i class="fa fa-download me-1"></i>Download</a>';
                    }
                } else {
                    html += '<div style="height:160px;border:1px dashed #ccc;border-radius:6px;display:flex;' +
                            'align-items:center;justify-content:center;color:#999;font-size:13px;">Not uploaded</div>';
                }
                html += '</div>';
            });
            $(containerId).html(html);
        }

        buildImgSection(vehicleFields,   '#modalVehicleImagesContainer');
        buildImgSection(accessoryFields, '#modalAccessoryImagesContainer');
        buildImgSection(viewFields,      '#modalViewImagesContainer');

        $('#transferImagesViewModal').modal('show');
    });

    // ── Update RHS totals ───────────────────────────────────
        function updateTotals() {
            let totalValue     = 0;
            let totalGstAmount = 0;

            // purane per-item gstAmount + netAmount hidden fields hatao
            $('input[name^="items["][name$="][gstAmount]"],' +
            'input[name^="items["][name$="][netAmount]"]').remove();

            const itemsData = [];

            // modal ne jo final values (discount + GST + subsidy ke baad) save ki hain, wahi use karo
            const CHARGE_KEYS = [
                'exShowroomPrice', 'insurance', 'roadSideAssistance', 'exWarranty3_2',
                'hypothecationCharge', 'RTORegistrationCharge', 'pdi', 'hsrpCharge'
            ];

            $('#purchaseDetailsTable tbody tr').not('#emptyRow').each(function () {
                const index = $(this).data('index');
                if (!index) return;

                const val = function (field) {
                    return parseFloat($('input[name="items[' + index + '][' + field + ']"]').val()) || 0;
                };

                let sumAmount = 0;   // discount + GST - subsidy ke baad
                let sumGst    = 0;

                CHARGE_KEYS.forEach(function (k) {
                    sumAmount += val(k + 'Amount');   // inactive row ka 0 save hota hai
                    sumGst    += val(k + 'GstAmount');
                });

                const transportCharge = val('transportCharge');

                const netAmount = sumAmount + transportCharge;   // item ka final amount
                const baseValue = netAmount - sumGst;            // GST se pehle ki value

                totalValue     += baseValue;
                totalGstAmount += sumGst;

                itemsData.push({ index, baseValue, gstAmount: sumGst, netAmount });
            });

            // per-item hidden fields for backend
            itemsData.forEach(function (item) {
                $('#addPurchaseForm').append(
                    '<input type="hidden" name="items[' + item.index + '][gstAmount]" value="' + item.gstAmount.toFixed(2) + '">' +
                    '<input type="hidden" name="items[' + item.index + '][netAmount]" value="' + item.netAmount.toFixed(2) + '">'
                );
            });

            // CGST / SGST / IGST split
            let cgstAmount = 0, sgstAmount = 0, igstAmount = 0;
            if (isSameState) {
                cgstAmount = totalGstAmount / 2;
                sgstAmount = totalGstAmount / 2;
            } else {
                igstAmount = totalGstAmount;
            }

            const grandTotal   = totalValue + totalGstAmount;
            const roundedTotal = Math.round(grandTotal);

            // hidden fields for backend
            $('#totalValue').val(totalValue.toFixed(2));
            $('#gstAmount').val(totalGstAmount.toFixed(2));
            $('#cgstAmount').val(cgstAmount.toFixed(2));
            $('#sgstAmount').val(sgstAmount.toFixed(2));
            $('#igstAmount').val(igstAmount.toFixed(2));
            $('#actualGroundTotal').val(grandTotal.toFixed(2));
            $('#groundTotal').val(roundedTotal);

            // RHS display
            const fmt = function (n) {
                return '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2 });
            };

            $('#rhs_totalValue').text(fmt(totalValue));
            $('#rhs_gstAmount').text(fmt(totalGstAmount));
            $('#rhs_cgstAmount').text(fmt(cgstAmount));
            $('#rhs_sgstAmount').text(fmt(sgstAmount));
            $('#rhs_igstAmount').text(fmt(igstAmount));
            $('#rhs_grandTotal').text(fmt(roundedTotal));

            // GST row visibility
            if (!isSameState && igstAmount > 0) {
                $('#row_igst').removeClass('hidden');
                $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
            } else if (totalGstAmount > 0) {
                $('#row_igst').addClass('hidden');
                $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
            } else {
                $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
            }
        }

    // ── Reset form after row added ──────────────────────────
    function resetFormValue() {
        // Clear text inputs
        $('#modelName, #variantName, #colourName, #itemName, #itemCode, #dealerPrice').val('');
        $('#vehicleSrNo, #chassisNo, #batteryNo, #motorNo, #chargerNo, #keyNo').val('');
        $('#batchNumber').val('');
        $('#mfgBatchDate, #grnRecordDate').val('');

        // NEW: sub dealer price date dropdown reset
        $('#subDealerPriceId').html('<option value="">Select Date</option>');
        selectedSubDealerSource = null;

        // Reset accessories to default "Yes" and re-enable upload boxes
        accessoryKeys.forEach(function(key) {
            $('input[name="' + key + '"][value="Yes"]').prop('checked', true);
            setAccessoryUploadState(key, true);
        });

        // Reset upload boxes inside inputFormRow
        $('#inputFormRow .transfer-upload-box').each(function() {
            $(this).removeClass('border-success border-danger');
            $(this).find('i').removeClass().addClass('fa fa-upload');
            $(this).find('.upload-label-text').text('Upload');
            $(this).find('input[type="file"]').val('');
        });

        // Clear all error divs
        $('[id^="add-"][id$="-error"]').addClass('d-none').text('');
    }

    // ── Final form submit ───────────────────────────────────
    $('#addPurchaseForm').validate({
        rules: {
            date:              { required: true },
            entryDate:         { required: true },
            stockTransferCode: { required: true },
            branchId:          { required: true },
            terms:             { required: true },
            accountId:         { required: true },
        },
        messages: {
            date:              { required: "Please select Date" },
            entryDate:         { required: "Please select Date" },
            stockTransferCode: { required: "Please enter stock transfer id" },
            branchId:          { required: "Please select Branch" },
            terms:         { required: "Please select terms" },
            accountId:         { required: "Please select Account" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id     = element.attr('id') || element.attr('name');
            const target = $('#add-' + id + '-error');
            target.length ? target.removeClass('d-none').html(error.text()) : error.insertAfter(element);
        },
        highlight:   function(el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $('#add-' + (el.id || el.name) + '-error').addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const hasItems = $('#purchaseDetailsTable tbody tr').not('#emptyRow').length > 0;
            if (!hasItems) {
                toastr.error('Please add at least one item before saving.');
                return;
            }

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

            // Append base64 images per item
            Object.keys(storedImages).forEach(function(idx) {
                const imgMap = storedImages[idx];
                Object.keys(imgMap).forEach(function(fieldName) {
                    fd.append('items[' + idx + '][' + fieldName + '_base64]', imgMap[fieldName]);
                });
            });

            $.ajax({
                url: "{{ route('branch.vehicle-stock-transfer.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function() { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function(res) {
                    $('#addPurchaseForm .is-valid, #addPurchaseForm .is-invalid').removeClass('is-valid is-invalid');
                    window.toastr && toastr.success(res.message || 'Stock transfer saved');
                    window.location.href = "{{ route('branch.vehicle-stock-transfer') }}";
                },
                error: function(xhr) {
                    let msg = "Error saving stock transfer";
                    if (xhr.responseJSON) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el     = $('[name="' + k + '"]');
                                const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $('#add-' + (el.attr('id') || k) + '-error');
                                    target.length
                                        ? target.removeClass('d-none').text(errMsg)
                                        : $('<span class="text-danger small">' + errMsg + '</span>').insertAfter(el);
                                }
                            });
                            msg = xhr.responseJSON.message || msg;
                        } else if (xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                    }
                    toastr.error(msg);
                },
                complete: function() { $('#addPurchaseSubmit').prop('disabled', false); }
            });
        }
    });

}); // end ready
</script>
@endpush