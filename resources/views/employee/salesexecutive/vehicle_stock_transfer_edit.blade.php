@extends('employee.layouts.app')
@section('title', 'Edit Vehicle Stock Transfer')

@section('content')
<style>
    .hidden { display: none !important; }
    .text-left { text-align: left; }
    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1045; }
    .highlight-edit-row { background-color: #e6e6e6 !important; border: 2px solid #e6e6e6 !important; box-shadow: 0 0 8px rgba(223,220,214,0.6); transition: all 0.2s ease; }
    .highlight-edit-row td { background-color: inherit !important; }
    #purchasedetailsId option:disabled { color:#999; background-color:#f2f2f2; }

    .upload-box { cursor: pointer; min-width: 40px; display: flex; align-items: center; justify-content: center; border: 1px dashed #ccc; border-radius: 6px; padding: 6px 10px; transition: 0.3s; text-align: center; }
    .upload-box:hover { background: #f8f9fa; }
    .upload-box.border-success { background:#e9f9ee; border:1px solid #28a745 !important; }
    .upload-box.border-danger  { border:1px solid #dc3545 !important; }

    .inline-upload-box { cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0 10px; border-left: 1px solid #ced4da; transition: 0.3s; }
    .inline-upload-box:hover { background: #f8f9fa; }
    .inline-upload-box.border-success { background:#e9f9ee; border-color:#28a745 !important; color:#28a745; }
    .inline-upload-box.border-danger  { border-color:#dc3545 !important; color:#dc3545; }

    .upload-box.disabled-box, .inline-upload-box.disabled-box { opacity: 0.4; pointer-events: none; cursor: not-allowed; }

    .preview-img { width: 100%; height: 160px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }

    #dealerPriceOffcanvas .btn-close { filter: invert(1); opacity: 1; }
    #dealerPriceOffcanvas { width: 75%; max-width: 1050px; }
    @media (max-width: 768px) { #dealerPriceOffcanvas { width: 100%; max-width: 100%; } }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Vehicle Stock Transfer (Edit)</div>
            <a href="{{ route('employee.salesexecutive.vehicle-stock-transfer') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('employee.salesexecutive.vehicle-stock-transfer') }}"><i class="ti ti-arrow-left"></i> Back</a>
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
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Stock Transfer Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="date" name="date"
                               value="{{ \Carbon\Carbon::parse($transfer->date)->format('d-m-Y') }}">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Stock Transfer ID</label>
                    <input type="text" class="form-control require-feild" name="stockTransferCode" id="stockTransferCode"
                           value="{{ $transfer->stockTransferCode }}" readonly>
                    <div id="add-stockTransferCode-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Branch</label>
                    <select class="form-select require-feild" name="branchId" id="branchId" disabled>
                        <option value="">Select Branch</option>
                        @foreach($branchs as $branch)
                            <option value="{{ $branch->id }}" {{ $transfer->toBranchId == $branch->id ? 'selected' : '' }}>{{ $branch->branchName }}</option>
                        @endforeach
                    </select>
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
                    <select class="form-select require-feild" id="terms" name="terms" disabled>
                        <option value="Credit" {{ $transfer->terms == 'Credit' ? 'selected' : '' }}>Credit</option>
                        <option value="Cash"   {{ $transfer->terms == 'Cash'   ? 'selected' : '' }}>Cash</option>
                        <option value="Bank"   {{ $transfer->terms == 'Bank'   ? 'selected' : '' }}>Bank</option>
                    </select>
                </div>

            </div>

            <div class="row g-3 purchase-entry p-0 pb-4">
                <div class="col-lg-10 col-md-10 col-sm-12 mb-2">
                    <div><label class="form-label fw-bold">Select Chassis No</label></div>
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
                                                <div class="form-control d-flex align-items-center gap-3" style="min-width:120px;">
                                                    <div class="form-check form-check-inline mb-0">
                                                        <input class="form-check-input accessory-radio" type="radio"
                                                            name="{{ $key }}" id="{{ $key }}_yes" value="Yes" checked
                                                            data-accessory-key="{{ $key }}">
                                                        <label class="form-check-label" for="{{ $key }}_yes">Yes</label>
                                                    </div>
                                                    <div class="form-check form-check-inline mb-0">
                                                        <input class="form-check-input accessory-radio" type="radio"
                                                            name="{{ $key }}" id="{{ $key }}_no" value="No"
                                                            data-accessory-key="{{ $key }}">
                                                        <label class="form-check-label" for="{{ $key }}_no">No</label>
                                                    </div>
                                                </div>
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
                                    <button type="button" class="btn btn-success btn-sm" id="addPurchaseItem" title="Add / Update item">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm mt-1 d-none" id="cancelEditBtn" title="Cancel edit">
                                        <i class="fa-solid fa-xmark"></i>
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
                                <th class="text-center" style="width:110px;">Action</th>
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
                <div class="col-lg-8 d-flex"></div>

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
                    <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Update</button>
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

<!-- Dealer Price Calculation Offcanvas -->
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

    // ── PHP -> JS data ──────────────────────────────────────
    const vehicleImagesRequired = {{ $usercompany->vehicleImages == 1 ? 'true' : 'false' }};
    const EXISTING_ITEMS = @json($existingItems);
    const EDIT_DATE      = @json(\Carbon\Carbon::parse($transfer->date)->format('d-m-Y'));
    const EDIT_ENTRY     = @json(\Carbon\Carbon::parse($transfer->entryDate)->format('d-m-Y'));
    const SUBMIT_URL     = "{{ route('employee.salesexecutive.vehicle-stock-transfer.update', $encryptedId) }}";
    const LIST_URL       = "{{ route('employee.salesexecutive.vehicle-stock-transfer') }}";
    const IMG_BASE       = "{{ asset('upload/vehicle_purchase') }}/";

    const TOGGLE_KEYS = ['insurance','roadSideAssistance','RTORegistrationCharge','pdi','exWarranty3_2','hypothecationCharge','hsrpCharge'];
    let selectedSubDealerSource = null;
    let isSameState = true;

    $('#date').val(EDIT_DATE);
    $('#entryDate').val(EDIT_ENTRY);

    const accessoryKeys = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];

    // =========================================================
    //  DEALER PRICE — BREAKDOWN (subdealervariant based)
    // =========================================================
    let dealerBreakdown  = [];
    let dealerSchemes    = [];
    let dealerSubsidy    = 0;
    const dealerRowState = {};

    let dealerPriceCalculated = false;
    let dealerPriceBreakup    = {};

    function num(v) {
        const n = parseFloat(v);
        return isNaN(n) ? 0 : n;
    }

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function formatValueWithTax(amount, taxPercent) {
        return '₹' + num(amount).toLocaleString('en-IN', { minimumFractionDigits: 2 }) + ' (' + num(taxPercent) + '%)';
    }
    function formatValueOnly(amount) {
        return '₹' + num(amount).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    }

    function calcDealerRowAmounts(row, discount) {
        const basic       = num(row.basic);
        const tax         = num(row.tax);
        const gst         = basic * tax / 100;
        const gross       = basic + gst;
        const postSubsidy = (row.key === 'exShowroomPrice') ? num(row.subsidy) : 0;
        const maxDisc     = Math.max(gross - postSubsidy, 0);
        const disc        = Math.min(Math.max(num(discount), 0), maxDisc);
        const total       = Math.max(gross - disc - postSubsidy, 0);

        let dispGst, dispBasic;
        if (row.key === 'exShowroomPrice') {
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
        const totalBeforeSubsidy = original + (original * taxSlab / 100);
        const after = Math.max(totalBeforeSubsidy - subsidy, 0);
        $('#dealerExShowroomOriginal').text('₹ ' + totalBeforeSubsidy.toFixed(2));
        $('#dealerSubsidyAmount').text('- ₹ ' + subsidy.toFixed(2));
        $('#dealerExShowroomAfterSubsidy').text('₹ ' + after.toFixed(2));
        $('#dealerSubsidyBlock').removeClass('d-none');
    }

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
            url: "{{ url('employee/sales-executive/vehicle-stock-transfer/sub-dealer-price-dates') }}/" + purchasedetailsId,
            type: 'GET',
            success: function (rows) {
                if (!rows || rows.length === 0) {
                    $('#subDealerPriceId').html('<option value="">No price found</option>');
                    return;
                }
                let html = '<option value="">Select Date</option>';
                rows.forEach(function (r, idx) {
                    html += `<option value="${r.encrypted_id}" ${idx === 0 ? 'selected' : ''}>${r.date} - ${r.salesPrice}</option>`;
                });
                $('#subDealerPriceId').html(html);
                selectedSubDealerSource = rows[0].encrypted_id;
            },
            error: function () {
                $('#subDealerPriceId').html('<option value="">Select Date</option>');
            }
        });
    }

    $('#subDealerPriceId').on('change', function () {
        selectedSubDealerSource = $(this).val() || null;
        $('#dealerPrice').val('');
        dealerPriceCalculated = false;
        dealerPriceBreakup = {};
        resetDealerPriceModal();
    });

    function loadDealerPriceBreakdown(purchasedetailsId) {
        resetDealerPriceModal();

        // edit mode: purana calculation tab tak rakho jab tak naya Apply na ho
        if (!editing) {
            dealerPriceCalculated = false;
            dealerPriceBreakup    = {};
            $('#dealerPrice').val('');
        }

        let url = "{{ url('employee/sales-executive/vehicle-stock-transfer/sub-dealer-variant-data') }}/" + purchasedetailsId;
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

    $(document).on('change', '.dealer-scheme-select', function () {
        const idx      = parseInt($(this).data('row'));
        const selected = $(this).find(':selected');
        const schemeId = $(this).val();
        const amount   = num(selected.data('amount'));

        if (!dealerRowState[idx]) dealerRowState[idx] = { discount: 0, schemeId: null, activestatus: 1 };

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

    $(document).on('input change', '#modal_transportCharge', function () {
        updateDealerCalculatedPreview();
    });

    function updateDealerCalculatedPreview() {
        const total = num($('#dealerTotalAmount').text()) + num($('#modal_transportCharge').val());
        $('#modalCalculatedDealerPrice').text('₹ ' + total.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
    }

    $('#openDealerPriceModalBtn').on('click', function() {
        const purchasedetailsId = $('#purchasedetailsId').val();
        if (!purchasedetailsId) { toastr.error('Please select Chassis No first'); return; }

        if (!selectedSubDealerSource) {
            toastr.error('Please select Sub Dealer Price Date first');
            $('#add-subDealerPriceId-error').removeClass('d-none').text('Please select a date');
            return;
        }
        $('#add-subDealerPriceId-error').addClass('d-none').text('');

        bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('dealerPriceOffcanvas')).show();
        loadDealerPriceBreakdown(purchasedetailsId);
    });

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
            const gstAmount = isActive ? c.dispGst  : 0;
            const rowTotal  = isActive ? c.total    : 0;

            grandTotal += rowTotal;

            const k = row.key;
            breakup[k]               = c.basic;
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

        bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('dealerPriceOffcanvas')).hide();
        toastr.success('Dealer Price calculated successfully');
    });

    // ================================================================
    // ACCESSORIES: Yes/No radio -> image upload enable/disable
    // ================================================================
    function setAccessoryUploadState(key, isYes) {
        const $uploadBox = $('.accessory-upload-box[data-accessory-key="' + key + '"]');
        const $fileInput = $uploadBox.find('input[type="file"]');
        const $errorDiv  = $('#add-' + key + 'Image-error');

        if (isYes) {
            $uploadBox.removeClass('disabled-box');
            $uploadBox.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
            $fileInput.prop('disabled', false);
        } else {
            $uploadBox.addClass('disabled-box');
            $uploadBox.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
            $fileInput.prop('disabled', true).val('');
            $uploadBox.removeClass('border-success border-danger');
            $uploadBox.find('i').removeClass().addClass('fa fa-upload');
            $errorDiv.addClass('d-none').text('');
        }
    }

    function initAllAccessoryStates() {
        accessoryKeys.forEach(function(key) {
            setAccessoryUploadState(key, $('input[name="' + key + '"]:checked').val() === 'Yes');
        });
    }
    initAllAccessoryStates();

    $(document).on('change', '.accessory-radio', function() {
        setAccessoryUploadState($(this).data('accessory-key'), $(this).val() === 'Yes');
    });

    $(document).on('click', '.transfer-upload-box', function(e) {
        if (!$(e.target).is('input')) {
            $(this).find('input[type="file"]').trigger('click');
        }
    });

    $(document).on('change', '.transfer-file-input', function() {
        const file = this.files[0];
        const box  = $(this).closest('.transfer-upload-box');
        if (file) {
            box.addClass('border-success').removeClass('border-danger');
            box.find('> i').removeClass().addClass('fa fa-check-circle text-success');
            box.find('.upload-label-text').text(file.type === 'application/pdf' ? 'PDF Uploaded' : 'Uploaded');
        }
    });

    // ── Branch change: owner, mobile, GST split ─────────────
    $('#branchId').on('change', function () {
        const branchId = $(this).val();

        if (!branchId) {
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
            isSameState = true;
            updateTotals();
            return;
        }

        $.ajax({
            url: `/employee/create-branch/chcckState/${branchId}`,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                $('#ownerName').val(res.data.accountName);
                $('#mobileNo').val(res.data.mobileNo);

                isSameState = (res && res.sameState !== undefined) ? !!res.sameState : true;

                if (isSameState) {
                    $('#row_igst').addClass('hidden');
                    $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
                } else {
                    $('#row_igst').removeClass('hidden');
                    $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
                }
                updateTotals();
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

    // ── Select2 ─────────────────────────────────────────────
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

    // ── Chassis select -> fill fields (naya item add karte waqt) ──
    $('#purchasedetailsId').on('change', function() {
        const id = $(this).val();

        $('#dealerPrice').val('');
        dealerPriceCalculated = false;
        dealerPriceBreakup = {};
        resetDealerPriceModal();
        loadSubDealerPriceDates(id);

        if (!id) return;
        $.ajax({
            url: "/employee/sales-executive/vehicle-purchase-item/view/" + id,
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

                accessoryKeys.forEach(function(key) {
                    const val = res[key] || 'Yes';
                    $('input[name="' + key + '"][value="' + val + '"]').prop('checked', true);
                    setAccessoryUploadState(key, val === 'Yes');
                });

                $('#mfgBatchDate').val(formatDate(res.mfgBatchDate));
                $('#grnRecordDate').val(formatDate(res.grnRecordDate));
            }
        });
    });

    // ── State ───────────────────────────────────────────────
    let selectedItems  = [];
    let itemCounter    = 0;
    let storedImages   = {};       // naye upload kiye base64 images
    let editing        = null;     // { idx, d } — form me jo existing row edit ho rahi hai
    const existingImages = {};     // { rowIndex: {chassisImage:'file.jpg', ...} }
    const existingMap    = {};     // { rowIndex: itemData }

    function hasExistingImage(name) {
        return !!(editing && editing.d.images && editing.d.images[name]);
    }

    const allImageFields = [
        'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
        'leftImage','rightImage','topImage','bottomImage',
        'metinImage','guardsImage','mirrorImage','warrantyBookImage',
        'toolKitImage','lediseFootRestImage','odoMeterImage','manualImage'
    ];

    const vehicleOnlyImageFields = [
        'chassisImage','batteryImage','motorImage','chargerImage','keyImage',
        'leftImage','rightImage','topImage','bottomImage'
    ];

    const readAsBase64 = (file) => new Promise((resolve) => {
        const reader = new FileReader();
        reader.onload = (e) => resolve(e.target.result);
        reader.readAsDataURL(file);
    });

    // ── Helpers (hidden fields / row html) ──────────────────
    const BREAKUP_KEYS = ['exShowroomPrice','insurance','roadSideAssistance','exWarranty3_2',
                          'hypothecationCharge','RTORegistrationCharge','pdi','hsrpCharge'];

    // server ko sirf zaroori fields bhejte hain (max_input_vars bachane ke liye)
    const PLAIN_KEYS = ['detailId','purchasedetailsId','dealerPrice','chassisNo','batteryNo',
                        'mfgBatchDate','grnRecordDate','keyNo','motorNo','chargerNo','batchNumber']
                        .concat(accessoryKeys);

    function pickBreakup(d) {
        const b = {};
        BREAKUP_KEYS.forEach(function (k) {
            b[k]               = num(d[k]);
            b[k + 'Tax']       = num(d[k + 'Tax']);
            b[k + 'SchemeId']  = num(d[k + 'SchemeId']);
            b[k + 'Discount']  = num(d[k + 'Discount']);
            b[k + 'GstAmount'] = num(d[k + 'GstAmount']);
            b[k + 'Amount']    = num(d[k + 'Amount']);
            if (TOGGLE_KEYS.includes(k)) b[k + 'Active'] = (d[k + 'Active'] == null) ? 1 : num(d[k + 'Active']);
        });
        b.subsidy         = num(d.subsidy);
        b.transportCharge = num(d.transportCharge);
        return b;
    }

    function submitData(d) {
        const o = pickBreakup(d);
        PLAIN_KEYS.forEach(function (k) { o[k] = d[k]; });
        return o;
    }

    function hiddenFieldsHtml(idx, obj) {
        let h = '';
        Object.keys(obj).forEach(function (k) {
            const val = obj[k];
            if (val === null || val === undefined || typeof val === 'object') return;
            h += '<input type="hidden" name="items[' + idx + '][' + k + ']" value="' + escHtml(val) + '">';
        });
        return h;
    }

    function buildRowHtml(idx, v, locked) {
        const viewBtn = '<button type="button" class="btn btn-info btn-sm viewRowImages mb-1" data-index="' + idx + '" title="View Images"><i class="fa fa-eye"></i></button>';
        let actions;
        if (locked) {
            actions = viewBtn + '<br><span class="badge bg-success"><i class="fa fa-lock"></i> Verified</span>';
        } else {
            actions = viewBtn + ' '
                + (v.detailId ? '<button type="button" class="btn btn-warning btn-sm editRow mb-1" data-index="' + idx + '" title="Edit"><i class="fa fa-pen"></i></button>' : '')
                + '<br><button type="button" class="btn btn-danger btn-sm removeRow" title="Remove"><i class="fa fa-trash"></i></button>';
        }
        const td = function (x) { return '<td>' + (x === null || x === undefined ? '' : escHtml(x)) + '</td>'; };
        const tdRaw = function (x) { return '<td>' + x + '</td>'; };

        return '<tr data-index="' + idx + '"'
            + ' data-chassis="' + escHtml(String(v.chassisNo || '').toUpperCase()) + '"'
            + ' data-battery="' + escHtml(String(v.batteryNo || '').toUpperCase()) + '"'
            + ' data-motor="'   + escHtml(String(v.motorNo   || '').toUpperCase()) + '"'
            + (locked ? ' class="table-light"' : '') + '>'
            + td(idx) + td(v.itemName) + td(v.itemCode) + td(v.modelName) + td(v.variantName) + td(v.colourName)
            + td(v.dealerPrice)
            + tdRaw(formatValueWithTax(v.exShowroomPrice, v.exShowroomPriceTax))
            + tdRaw(formatValueOnly(v.insurance))
            + tdRaw(formatValueWithTax(v.roadSideAssistance, v.roadSideAssistanceTax))
            + tdRaw(formatValueWithTax(v.exWarranty3_2, v.exWarranty3_2Tax))
            + tdRaw(formatValueOnly(v.hypothecationCharge))
            + tdRaw(formatValueWithTax(v.RTORegistrationCharge, v.RTORegistrationChargeTax))
            + tdRaw(formatValueWithTax(v.pdi, v.pdiTax))
            + tdRaw(formatValueWithTax(v.hsrpCharge, v.hsrpChargeTax))
            + tdRaw(formatValueOnly(v.transportCharge))
            + td(v.mfgBatchDate) + td(v.grnRecordDate) + td(v.batchNumber)
            + td(v.chassisNo) + td(v.batteryNo) + td(v.motorNo) + td(v.chargerNo) + td(v.keyNo)
            + td(v.metin) + td(v.guards) + td(v.mirror) + td(v.warrantyBook)
            + td(v.toolKit) + td(v.lediseFootRest) + td(v.odoMeter) + td(v.manual)
            + '<td class="text-center">' + actions + '</td></tr>';
    }

    // ── Edit mode se bahar aao ──────────────────────────────
    function exitEditMode() {
        editing = null;
        $('#purchasedetailsId').prop('disabled', false);
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        $('#cancelEditBtn').addClass('d-none');
        $('#purchasedetailsId').val('').trigger('change.select2');
        resetFormValue();
        $('#dealerPrice').val('');
        dealerPriceCalculated = false;
        dealerPriceBreakup = {};
        resetDealerPriceModal();
    }

    $('#cancelEditBtn').on('click', function () { exitEditMode(); });

    // ── Add / Update Item ───────────────────────────────────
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

        if (!editing && selectedItems.includes(purchasedetailsId)) { toastr.error('This item already added'); return; }

        // ── Step 1: vehicle images ──────────────────────────
        let imgMissing = false;

        vehicleOnlyImageFields.forEach(function(imgName) {
            const $uploadBox = $('.transfer-upload-box[data-name="' + imgName + '"]');
            const fileInput  = $uploadBox.find('input[type="file"]')[0];
            const $errorDiv  = $('#add-' + imgName + '-error');
            const noFile     = !fileInput || !fileInput.files || fileInput.files.length === 0;

            if (vehicleImagesRequired) {
                if (noFile && !hasExistingImage(imgName)) {
                    $errorDiv.removeClass('d-none').text(imgName.replace('Image','') + ' image is required');
                    $uploadBox.addClass('border-danger').removeClass('border-success');
                    imgMissing = true;
                } else if (!noFile && !/^image\//.test(fileInput.files[0].type) && fileInput.files[0].type !== 'application/pdf') {
                    $errorDiv.removeClass('d-none').text('Only image or PDF files are allowed');
                    imgMissing = true;
                } else {
                    $errorDiv.addClass('d-none').text('');
                    $uploadBox.removeClass('border-danger');
                }
            } else {
                if (!noFile && !/^image\//.test(fileInput.files[0].type) && fileInput.files[0].type !== 'application/pdf') {
                    $errorDiv.removeClass('d-none').text('Only image or PDF files are allowed');
                    imgMissing = true;
                } else {
                    $errorDiv.addClass('d-none').text('');
                    $uploadBox.removeClass('border-danger');
                }
            }
        });

        // ── Step 2: accessory images (Yes -> required) ──────
        accessoryKeys.forEach(function(key) {
            const selectedVal = $('input[name="' + key + '"]:checked').val();
            const $uploadBox  = $('.accessory-upload-box[data-accessory-key="' + key + '"]');
            const fileInput   = $uploadBox.find('input[type="file"]')[0];
            const $errorDiv   = $('#add-' + key + 'Image-error');
            const noFile      = !fileInput || !fileInput.files || fileInput.files.length === 0;

            if (selectedVal === 'Yes') {
                if (noFile && !hasExistingImage(key + 'Image')) {
                    $errorDiv.removeClass('d-none').text(key + ' image is required when Yes is selected');
                    $uploadBox.addClass('border-danger').removeClass('border-success');
                    imgMissing = true;
                } else if (!noFile && !/^image\//.test(fileInput.files[0].type) && fileInput.files[0].type !== 'application/pdf') {
                    $errorDiv.removeClass('d-none').text('Only image or PDF files are allowed');
                    imgMissing = true;
                } else {
                    $errorDiv.addClass('d-none').text('');
                    $uploadBox.removeClass('border-danger');
                }
            } else {
                $errorDiv.addClass('d-none').text('');
                $uploadBox.removeClass('border-danger');
            }
        });

        if (imgMissing) {
            toastr.error('Please fix image upload errors before adding');
            return;
        }

        // ── Step 3: local duplicate check ───────────────────
        let localDuplicate = false;
        $('#purchaseDetailsTable tbody tr').each(function() {
            if (editing && $(this).data('index') == editing.idx) return;
            const rowChassis = String($(this).data('chassis') || '').toUpperCase();
            const rowBattery = String($(this).data('battery') || '').toUpperCase();
            const rowMotor   = String($(this).data('motor')   || '').toUpperCase();
            if (rowChassis === chassisNo || rowBattery === batteryNo || (motorNo && rowMotor === motorNo)) {
                localDuplicate = true;
                return false;
            }
        });

        if (localDuplicate) {
            toastr.error('This Chassis No, Battery No or Motor No is already added in this transfer!');
            return;
        }

        // ── Step 4: DB duplicate check ──────────────────────
        $.ajax({
            url: "{{ route('employee.salesexecutive.purchase.check_duplicate_chassis_battery') }}",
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

        function proceedToAddRow() {
            const isEdit       = !!editing;
            const currentIndex = isEdit ? editing.idx : ++itemCounter;
            if (!storedImages[currentIndex]) storedImages[currentIndex] = {};

            const accessoryValues = {};
            accessoryKeys.forEach(function (key) {
                accessoryValues[key] = $('input[name="' + key + '"]:checked').val() || 'Yes';
            });

            const v = {
                modelName:     $('#modelName').val(),
                variantName:   $('#variantName').val(),
                colourName:    $('#colourName').val(),
                itemName:      $('#itemName').val(),
                itemCode:      $('#itemCode').val(),
                mfgBatchDate:  $('#mfgBatchDate').val(),
                batchNumber:   $('#batchNumber').val(),
                grnRecordDate: $('#grnRecordDate').val(),
                chassisNo:     chassisNo,
                batteryNo:     batteryNo,
                motorNo:       motorNo,
                chargerNo:     $('#chargerNo').val(),
                keyNo:         $('#keyNo').val(),
                dealerPrice:   $('#dealerPrice').val(),
                purchasedetailsId: purchasedetailsId
            };

            const imagePromises = [];
            $('#inputFormRow .transfer-file-input').each(function () {
                const fieldName = $(this).data('fieldname');
                if (!$(this).prop('disabled') && this.files && this.files.length > 0) {
                    imagePromises.push(readAsBase64(this.files[0]).then(function (b64) {
                        storedImages[currentIndex][fieldName] = b64;
                    }));
                }
            });

            Promise.all(imagePromises).then(function () {
                const merged = Object.assign({}, dealerPriceBreakup, accessoryValues, v);
                if (isEdit) merged.detailId = editing.d.detailId;

                const rowHtml = buildRowHtml(currentIndex, merged, false);

                if (isEdit) {
                    $('input[name^="items[' + currentIndex + ']"]').remove();
                    $('#purchaseDetailsTable tbody tr[data-index="' + currentIndex + '"]').replaceWith(rowHtml);
                } else {
                    $('#emptyRow').remove();
                    $('#purchaseDetailsTable tbody').append(rowHtml);
                }

                $('#addPurchaseForm').append(hiddenFieldsHtml(currentIndex, submitData(merged)));

                if (isEdit) {
                    existingMap[currentIndex] = Object.assign({}, editing.d, merged);
                    // option dubara select na ho paye
                    $('#purchasedetailsId option[value="' + purchasedetailsId + '"]').prop('disabled', true);
                    exitEditMode();
                } else {
                    const opt = $('#purchasedetailsId option[value="' + purchasedetailsId + '"]');
                    opt.prop('disabled', true).text(opt.text() + ' (Already Added)');
                    selectedItems.push(purchasedetailsId);

                    $('#purchasedetailsId').val('').trigger('change.select2');
                    resetFormValue();
                    $('#dealerPrice').val('');
                    dealerPriceCalculated = false;
                    dealerPriceBreakup = {};
                    resetDealerPriceModal();
                }

                toastr.success(isEdit ? 'Row updated successfully' : 'Row added successfully');
                updateTotals();
            });
        }

    }); // #addPurchaseItem end

    // ── Edit existing row ───────────────────────────────────
    $(document).on('click', '.editRow', function () {
        const $row = $(this).closest('tr');
        const idx  = $row.data('index');
        const d    = existingMap[idx];
        if (!d) return;

        if (editing && editing.idx != idx) {
            toastr.warning('Please finish the current edit first (green check) or cancel it.');
            return;
        }

        resetFormValue();

        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        $row.addClass('highlight-edit-row');
        editing = { idx: idx, d: d };
        $('#cancelEditBtn').removeClass('d-none');

        // chassis option list me nahi hota (transfer ho chuka) -> dynamically add
        const pid = String(d.purchasedetailsId);
        let $opt  = $('#purchasedetailsId option[value="' + pid + '"]');
        if (!$opt.length) {
            $('#purchasedetailsId').append(new Option(d.chassisNo, pid, false, false));
            $opt = $('#purchasedetailsId option[value="' + pid + '"]');
        }
        $opt.prop('disabled', false).attr({
            'data-chassis': d.chassisNo || '', 'data-battery': d.batteryNo || '',
            'data-key': d.keyNo || '', 'data-motor': d.motorNo || '', 'data-date': ''
        });
        $('#purchasedetailsId').val(pid).trigger('change.select2').prop('disabled', true);

        $('#modelName').val(d.modelName);     $('#variantName').val(d.variantName);
        $('#colourName').val(d.colourName);   $('#itemName').val(d.itemName);
        $('#itemCode').val(d.itemCode);
        $('#chassisNo').val(d.chassisNo);     $('#batteryNo').val(d.batteryNo);
        $('#motorNo').val(d.motorNo);         $('#chargerNo').val(d.chargerNo);
        $('#keyNo').val(d.keyNo);             $('#batchNumber').val(d.batchNumber);
        $('#mfgBatchDate').val(d.mfgBatchDate); $('#grnRecordDate').val(d.grnRecordDate);
        $('#dealerPrice').val(d.dealerPrice);

        accessoryKeys.forEach(function (k) {
            const val = d[k] || 'Yes';
            $('input[name="' + k + '"][value="' + val + '"]').prop('checked', true);
            setAccessoryUploadState(k, val === 'Yes');
        });

        dealerPriceBreakup    = pickBreakup(d);
        dealerPriceCalculated = true;
        loadSubDealerPriceDates(pid);

        $('html, body').animate({ scrollTop: $('#inputFormRow').offset().top - 150 }, 300);
    });

    // ── Remove row ──────────────────────────────────────────
    $(document).on('click', '.removeRow', function() {
        const row               = $(this).closest('tr');
        const index             = row.data('index');
        const purchasedetailsId = $('input[name="items[' + index + '][purchasedetailsId]"]').val();

        if (editing && editing.idx == index) {
            exitEditMode();
        }

        selectedItems = selectedItems.filter(function(id) { return id != purchasedetailsId; });
        delete storedImages[index];
        delete existingImages[index];
        delete existingMap[index];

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

        // purani (server) images ke URL + naye upload (base64) merge
        const urlMap = {};
        Object.keys(existingImages[index] || {}).forEach(function (k) {
            if (existingImages[index][k]) urlMap[k] = IMG_BASE + existingImages[index][k];
        });
        const imgs = Object.assign({}, urlMap, storedImages[index] || {});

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
                    const isPdf = src.indexOf('data:application/pdf') === 0 || /\.pdf$/i.test(src);
                    if (isPdf) {
                        html += '<div style="height:160px;border:1px solid #ddd;border-radius:6px;display:flex;' +
                                'align-items:center;justify-content:center;background:#fafafa;">' +
                                '<i class="fa fa-file-pdf-o text-danger" style="font-size:48px;"></i></div>' +
                                '<a href="' + src + '" target="_blank" download="' + fn + '.pdf" class="btn btn-sm btn-outline-danger mt-2 d-block">' +
                                '<i class="fa fa-download me-1"></i>Download PDF</a>';
                    } else {
                        html += '<img src="' + src + '" class="preview-img">' +
                                '<a href="' + src + '" target="_blank" download="' + fn + '.jpg" class="btn btn-sm btn-outline-primary mt-2 d-block">' +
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

        $('input[name^="items["][name$="][gstAmount]"],' +
          'input[name^="items["][name$="][netAmount]"]').remove();

        const itemsData = [];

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

            let sumAmount = 0;
            let sumGst    = 0;

            CHARGE_KEYS.forEach(function (k) {
                sumAmount += val(k + 'Amount');
                sumGst    += val(k + 'GstAmount');
            });

            const transportCharge = val('transportCharge');
            const netAmount = sumAmount + transportCharge;
            const baseValue = netAmount - sumGst;

            totalValue     += baseValue;
            totalGstAmount += sumGst;

            itemsData.push({ index, baseValue, gstAmount: sumGst, netAmount });
        });

        itemsData.forEach(function (item) {
            $('#addPurchaseForm').append(
                '<input type="hidden" name="items[' + item.index + '][gstAmount]" value="' + item.gstAmount.toFixed(2) + '">' +
                '<input type="hidden" name="items[' + item.index + '][netAmount]" value="' + item.netAmount.toFixed(2) + '">'
            );
        });

        let cgstAmount = 0, sgstAmount = 0, igstAmount = 0;
        if (isSameState) {
            cgstAmount = totalGstAmount / 2;
            sgstAmount = totalGstAmount / 2;
        } else {
            igstAmount = totalGstAmount;
        }

        const grandTotal   = totalValue + totalGstAmount;
        const roundedTotal = Math.round(grandTotal);

        $('#totalValue').val(totalValue.toFixed(2));
        $('#gstAmount').val(totalGstAmount.toFixed(2));
        $('#cgstAmount').val(cgstAmount.toFixed(2));
        $('#sgstAmount').val(sgstAmount.toFixed(2));
        $('#igstAmount').val(igstAmount.toFixed(2));
        $('#actualGroundTotal').val(grandTotal.toFixed(2));
        $('#groundTotal').val(roundedTotal);

        const fmt = function (n) {
            return '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2 });
        };

        $('#rhs_totalValue').text(fmt(totalValue));
        $('#rhs_gstAmount').text(fmt(totalGstAmount));
        $('#rhs_cgstAmount').text(fmt(cgstAmount));
        $('#rhs_sgstAmount').text(fmt(sgstAmount));
        $('#rhs_igstAmount').text(fmt(igstAmount));
        $('#rhs_grandTotal').text(fmt(roundedTotal));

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

    // ── Reset input row ─────────────────────────────────────
    function resetFormValue() {
        $('#modelName, #variantName, #colourName, #itemName, #itemCode, #dealerPrice').val('');
        $('#vehicleSrNo, #chassisNo, #batteryNo, #motorNo, #chargerNo, #keyNo').val('');
        $('#batchNumber').val('');
        $('#mfgBatchDate, #grnRecordDate').val('');

        $('#subDealerPriceId').html('<option value="">Select Date</option>');
        selectedSubDealerSource = null;

        accessoryKeys.forEach(function(key) {
            $('input[name="' + key + '"][value="Yes"]').prop('checked', true);
            setAccessoryUploadState(key, true);
        });

        $('#inputFormRow .transfer-upload-box').each(function() {
            $(this).removeClass('border-success border-danger');
            $(this).find('i').removeClass().addClass('fa fa-upload');
            $(this).find('.upload-label-text').text('Upload');
            $(this).find('input[type="file"]').val('');
        });

        $('[id^="add-"][id$="-error"]').addClass('d-none').text('');
    }

    // ── Existing items load ─────────────────────────────────
    EXISTING_ITEMS.forEach(function (d) {
        itemCounter++;
        const idx = itemCounter;

        existingImages[idx] = d.images || {};
        existingMap[idx]    = d;
        storedImages[idx]   = {};

        $('#emptyRow').remove();
        $('#purchaseDetailsTable tbody').append(buildRowHtml(idx, d, d.locked));
        $('#addPurchaseForm').append(hiddenFieldsHtml(idx, submitData(d)));
        selectedItems.push(String(d.purchasedetailsId));
    });

    updateTotals();
    $('#branchId').trigger('change');   // owner name, mobile aur GST split (same state) load

    // ── Final submit ────────────────────────────────────────
    $('#addPurchaseForm').validate({
        rules: {
            date:              { required: true },
            stockTransferCode: { required: true },
        },
        messages: {
            date:              { required: "Please select Date" },
            stockTransferCode: { required: "Please enter stock transfer id" },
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

            if (editing) {
                toastr.warning('Please finish the current row edit (green check) or cancel it before updating.');
                return;
            }

            const hasItems = $('#purchaseDetailsTable tbody tr').not('#emptyRow').length > 0;
            if (!hasItems) {
                toastr.error('Please keep at least one item before updating.');
                return;
            }

            const fd = new FormData(form);
            fd.append('isSameState', isSameState ? 1 : 0);

            // naye upload kiye base64 images
            Object.keys(storedImages).forEach(function(idx) {
                const imgMap = storedImages[idx];
                Object.keys(imgMap).forEach(function(fieldName) {
                    fd.append('items[' + idx + '][' + fieldName + '_base64]', imgMap[fieldName]);
                });
            });

            $.ajax({
                url: SUBMIT_URL,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function() { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function(res) {
                    window.toastr && toastr.success(res.message || 'Stock transfer updated');
                    window.location.href = LIST_URL;
                },
                error: function(xhr) {
                    let msg = "Error updating stock transfer";
                    if (xhr.responseJSON) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            msg = xhr.responseJSON.message || msg;
                            const first = Object.values(errs)[0];
                            if (first) msg = Array.isArray(first) ? first[0] : first;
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