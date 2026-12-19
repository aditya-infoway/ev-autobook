@extends('employee.layouts.app')
@section('title', 'Vehicle Purchese Items')

@section('content')
<style>
    .upload-box {
        cursor: pointer;
        min-width: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px dashed #ccc;
        border-radius: 6px;
        padding: 10px;
        transition: 0.3s;
        text-align: center;
    }

    .upload-box:hover {
        background: #f8f9fa;
    }

    .upload-box.border-success {
        background: #e9f9ee;
        border: 1px solid #28a745 !important;
    }

    .upload-box.border-danger {
        background: #fdecea;
        border: 1px solid #dc3545 !important;
    }

    .upload-success i {
        font-size: 18px;
    }

    .upload-success small {
        display: block;
        font-size: 12px;
    }

    .preview-img {
        width: 100%;
        height: 200px;        /* same height sab ke liye */
        object-fit: cover;    /* crop + proper fill */
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .preview-pdf-box {
        width: 100%;
        height: 200px;
        border-radius: 6px;
        border: 1px solid #ddd;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #fdf2f2;
        color: #dc3545 !important;
        transition: 0.2s;
    }

    .preview-pdf-box:hover {
        background: #fbe5e5;
    }

    .preview-pdf-box i {
        font-size: 42px;
    }

    .preview-pdf-box span {
        font-size: 12px;
        margin-top: 6px;
        color: #555;
    }
</style>
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper  purchase-entry">
        <div class="page-header">
           <div class="add-item d-flex">
               <div class="page-title">
                   <div class="section-title mb-2">Vehicle Purchese Items</div>
               </div>
           </div>
           <ul class="table-top-head">
               <li>
                   <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="vehicle-purchase-details-report">
                       <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                   </a>
               </li>
               <li>
                   <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                           class="ti ti-chevron-up"></i></a>
               </li>
           </ul>
           <div class="page-btn">
               <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Transport"><i
                       class="ti ti-circle-plus me-1"></i>Add Transport Detail</a>
               <a href="{{ route('employee.vehicleincharge.grn-report') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
           </div>
       </div>
        <!-- Top Form Fields -->

        <!-- Items Table -->
        <div class="card-body p-0 purchase-entry">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 custom-table">
                    <thead class="custom-thead">
                        <!-- Row 1: Labels -->
                        <tr>
                            <th class="text-center">Inward</th>
                            <th>Item</th>
                            <th>HSN Code</th>
                            <th>Model</th>
                            <th>Variant</th>
                            <th>Color</th>
                            <th>Chassis No</th>
                            <th>Battery No</th>
                            <th>Key No</th>
                            <th>Motor No</th>
                            <th>Charger No</th>
                            <th>Quantity</th>
                            <th>Rate Per</th>
                            <th>GST %</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody style="text-align: left;">
                        @forelse($details as $item)
                            <tr>
                                <td class="text-center">
                                    @if($item['grnVerify'] == 3)
                                        {{-- Fully approved --}}
                                        <button class="btn btn-sm border view-purchase-btn me-2 fs-14"
                                                data-id="{{ $item['id'] }}" aria-label="View"
                                                data-bs-toggle="modal" data-bs-target="#purchaseDetailsViewModal">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    @elseif($item['grnVerify'] == 0)
                                        {{-- Never filled -> Add --}}
                                        <button class="btn btn-sm border purchasedetails-btn me-2 fs-14"
                                                data-id="{{ $item['id'] }}"
                                                data-chassisno="{{ $item['chassisNo'] }}"
                                                data-batteryno="{{ $item['batteryNo'] }}"
                                                data-motorno="{{ $item['motorNo'] }}"
                                                aria-label="Add" data-bs-toggle="modal" data-bs-target="#purchaseDetailsModal">
                                            <i class="ti ti-arrow-down"></i>
                                        </button>
                                    @elseif($item['grnVerify'] == 1)
                                        {{-- Requested, approval pending -> View only --}}
                                        <button class="btn btn-sm border view-purchase-btn me-2 fs-14"
                                                data-id="{{ $item['id'] }}" aria-label="View"
                                                data-bs-toggle="modal" data-bs-target="#purchaseDetailsViewModal">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    @elseif($item['grnVerify'] == 2)
                                        {{-- Some fields rejected -> Edit (NEW separate modal) --}}
                                        <button class="btn btn-sm border text-warning purchasedetails-edit-btn me-2 fs-14"
                                                data-id="{{ $item['id'] }}"
                                                aria-label="Edit" data-bs-toggle="modal" data-bs-target="#purchaseDetailsEditModal">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                    @endif
                                </td>
                                <td>{{ $item['itemName'] }}</td>
                                <td>{{ $item['HSNCode'] }}</td>
                                <td>{{ $item['modelName'] }}</td>
                                <td>{{ $item['variantName'] }}</td>
                                <td>{{ $item['colourName'] }}</td>
                                <td>{{ $item['chassisNo'] }}</td>
                                <td>{{ $item['batteryNo'] }}</td>
                                <td>{{ $item['keyNo'] }}</td>
                                <td>{{ $item['motorNo'] }}</td>
                                <td>{{ $item['chargerNo'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ $item['purchesePrice'] }}</td>
                                <td>{{ $item['gstPercent'] }}</td>
                                <td>{{ $item['netAmount'] }}</td>
                                <td>
                                    @if($item['grnVerify'] == 3)
                                        <span class="badge bg-success">Complete</span>
                                    @elseif($item['grnVerify'] == 1)
                                        <span class="badge bg-warning">Pending Approval</span>
                                    @elseif($item['grnVerify'] == 2)
                                        <span class="badge bg-danger">Needs Correction</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>

                            </tr>
                         @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">No items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <div class="modal fade" id="add-Transport">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Transport Details</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addTransportDetailsForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="purchaseId" id="purchaseId" value="{{ $purchase->id ?? '' }}">
                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">Transport Name</label>
                                <input type="text" class="form-control" name="transportName" id="transportName" placeholder="Enter Transport Name" value="{{ $purchase->transportName ?? '' }}">
                                <div id="edit-transportName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Mobile No</label>
                                <input type="text" class="form-control" name="mobileNo" id="mobileNo" placeholder="Enter Mobile No" value="{{ $purchase->mobileNo ?? '' }}">
                                <div id="edit-mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Vehical No</label>
                                <input type="text" class="form-control" name="vehicalNo" id="vehicalNo" placeholder="Enter Vehical No" value="{{ $purchase->vehicalNo ?? '' }}">
                                <div id="edit-vehicalNo-error" class="invalid-feedback d-none"></div>
                            </div>

                            @if($usercompany->grnStatus == 'Per Invoice')
                                <div class="col-md-4">
                                    <label for="mfg-date" class="form-label">MFG Batch Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" name="mfgBatchDate" id="billMfgBatchDate" placeholder="Select Date" value="{{ $purchase->mfgBatchDate ? \Carbon\Carbon::parse($purchase->mfgBatchDate)->format('d-m-Y') : '' }}">
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="edit-billMfgBatchDate-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="Batch-number" class="form-label">Batch Number</label>
                                    <input type="text" class="form-control" name="batchNumber" id="billBatchNumber"
                                        placeholder="Enter Batch Number" value="{{ $purchase->batchNumber ?? '' }}">
                                    <div id="edit-billBatchNumber-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="grn-record-date" class="form-label">GRN Record Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" name="grnRecordDate" id="billGrnRecordDate" placeholder="Select Date" value="{{ $purchase->grnRecordDate ? \Carbon\Carbon::parse($purchase->grnRecordDate)->format('d-m-Y') : '' }}">
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="edit-billGrnRecordDate-error" class="invalid-feedback d-none"></div>
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="addTransportDetailsSubmit" class="btn btn-primary">Save Transport Details</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="purchaseDetailsModal" tabindex="-1" aria-labelledby="purchaseDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="purchaseDetailsModalLabel">Purchese Items Details</h5>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                 <form id="addPurchaseDetailsForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="purchasedetailsId" id="purchasedetailsId">
                <div class="modal-body" style="height: 75vh; overflow-y: auto;">

                    <!-- BASIC DETAILS -->
                    <h6 class="mb-3 text-primary">Basic Details</h6>
                    <div class="row g-3">

                        <div class="col-md-3">
                            <label for="mu-no" class="form-label">Vehicle Sr. No</label>
                            <input type="text" class="form-control" name="vehicleSrNo" id="vehicleSrNo" placeholder="Enter Vehicle Sr. No" value="{{$vehicleSrNo}}" readonly>
                            <div id="add-vehicleSrNo-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- MFG DATE -->
                        <div class="col-md-3">
                            <label class="form-label">MFG Batch Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control {{ $usercompany->grnStatus != 'Per Invoice' ? 'datepicker' : '' }}" name="mfgBatchDate" id="mfgBatchDate" placeholder="Select Date" value="{{ $purchase->mfgBatchDate ? \Carbon\Carbon::parse($purchase->mfgBatchDate)->format('d-m-Y') : '' }}" 
                                    @if($usercompany->grnStatus == 'Per Invoice')
                                        readonly tabindex="-1"
                                    @endif
                                    >
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-mfgBatchDate-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- GRN -->
                        <div class="col-md-3">
                           <label for="grn-number" class="form-label">Batch Number</label>
                            <input type="text" class="form-control" name="batchNumber" id="batchNumber"
                                    placeholder="Enter Batch Number" value="{{ $purchase->batchNumber ?? '' }}" 
                                    @if($usercompany->grnStatus == 'Per Invoice')
                                        readonly
                                    @endif
                                    >
                            <div id="add-batchNumber-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">GRN Record Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control {{ $usercompany->grnStatus != 'Per Invoice' ? 'datepicker' : '' }}" name="grnRecordDate" id="grnRecordDate" placeholder="Select Date" value="{{ $purchase->grnRecordDate ? \Carbon\Carbon::parse($purchase->grnRecordDate)->format('d-m-Y') : '' }}" 
                                    @if($usercompany->grnStatus == 'Per Invoice')
                                        readonly tabindex="-1"
                                    @endif
                                    >
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-grnRecordDate-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <!-- ========================= -->
                    <!-- INPUT + IMAGE/PDF UPLOAD -->
                    <!-- ========================= -->
                    <h6 class="mt-4 mb-3 text-primary">Vehicle Details</h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Chassis No</label>
                            <div class="input-group">
                               <input type="text" class="form-control" name="chassisNo" id="chassisNo"
                                    placeholder="Enter Chassis No" readonly>
                                <div class="input-group-text upload-box" data-label="chassisImage">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="chassisImage" id="chassisImage" class="file-input d-none" accept="image/*,application/pdf">
                                </div>
                            </div>
                            <div id="add-chassisImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Battery No</label>
                            <div class="input-group">
                               <input type="text" class="form-control" name="batteryNo" id="batteryNo"
                                    placeholder="Enter Battery No" readonly>
                                <div class="input-group-text upload-box" data-label="batteryImage">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="batteryImage" class="file-input d-none" accept="image/*,application/pdf">
                                </div>
                            </div>
                            <div id="add-batteryImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Motor No</label>
                            <div class="input-group">
                               <input type="text" class="form-control" name="motorNo" id="motorNo"
                                    placeholder="Enter Motor No" readonly>
                                <div class="input-group-text upload-box" data-label="motorImage">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="motorImage" id="motorImage" class="file-input d-none" accept="image/*,application/pdf">
                                </div>

                            </div>
                            <div id="add-motorNo-error" class="invalid-feedback d-none"></div>
                            <div id="add-motorImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Charger No</label>
                            <div class="input-group">
                               <input type="text" class="form-control" name="chargerNo" id="chargerNo"
                                    placeholder="Enter Charger No">
                                <div class="input-group-text upload-box" data-label="chargerImage">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="chargerImage" class="file-input d-none" accept="image/*,application/pdf">
                                </div>

                            </div>
                            <div id="add-chargerNo-error" class="invalid-feedback d-none"></div>
                            <div id="add-chargerImage-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Key No</label>
                            <div class="input-group">
                               <input type="text" class="form-control" name="keyNo" id="keyNo"
                                    placeholder="Enter Key No">
                                <div class="input-group-text upload-box" data-label="keyImage">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="keyImage" class="file-input d-none" accept="image/*,application/pdf">
                                </div>
                            </div>
                            <div id="add-keyNo-error" class="invalid-feedback d-none"></div>
                            <div id="add-keyImage-error" class="invalid-feedback d-none"></div>
                        </div>

                    </div>

                    <!-- ========================= -->
                    <!-- CHECKBOX WITH IMAGE/PDF -->
                    <!-- ========================= -->
                    <h6 class="mt-4 mb-3 text-primary">Accessories</h6>

                    <div class="row g-3">

                        @php
                        $checks = [
                            'metin' => 'Metin',
                            'guards' => 'Guards',
                            'mirror' => 'Mirror',
                            'warrantyBook' => 'Warranty Book',
                            'toolKit' => 'Tool Kit',
                            'lediseFootRest' => 'Ledise Foot Rest',
                            'odoMeter' => 'Odo Meter',
                            'manual' => 'Manual'
                        ];
                        @endphp

                        @foreach($checks as $key => $label)
                        <div class="col-md-6">
                            <label class="form-label">{{ $label }}</label>
                            <div class="input-group">
                                {{-- Yes/No Radio Buttons --}}
                                <div class="form-control d-flex align-items-center gap-3" style="background: var(--bs-body-bg);">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio"
                                            name="{{ $key }}" id="{{ $key }}_yes"
                                            value="Yes" checked>
                                        <label class="form-check-label" for="{{ $key }}_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio"
                                            name="{{ $key }}" id="{{ $key }}_no"
                                            value="No">
                                        <label class="form-check-label" for="{{ $key }}_no">No</label>
                                    </div>
                                </div>

                                {{-- Image/PDF Upload (same as before) --}}
                                <div class="input-group-text upload-box" data-label="{{ $key }}Image">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="{{ $key }}Image" class="file-input d-none" accept="image/*,application/pdf">
                                </div>
                            </div>
                            <div id="add-{{ $key }}-error" class="invalid-feedback d-none"></div>
                            <div id="add-{{ $key }}Image-error" class="invalid-feedback d-none"></div>
                        </div>
                        @endforeach
                    </div>

                    <!-- ========================= -->
                    <!-- VEHICLE IMAGES -->
                    <!-- ========================= -->
                    <h6 class="mt-4 mb-3 text-primary">Vehicle Images</h6>

                    <div class="row g-3">

                        @php
                        $images = ['left','right','top','bottom'];
                        @endphp

                        @foreach($images as $img)
                        <div class="col-md-3 text-center">
                            <label class="form-label text-capitalize">{{ $img }} View</label>

                            <div class="upload-box" data-label="{{ $img }}Image">
                                <i class="fa fa-image"></i>

                                <input type="file" name="{{ $img }}Image" class="file-input d-none" accept="image/*,application/pdf">
                            </div>
                            <div id="add-{{ $img }}Image-error" class="invalid-feedback d-none"></div>
                        </div>
                        @endforeach

                    </div>

                     <div class="row g-3 mt-3">
                        <div class="col-md-12">
                            <label for="mu-no" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="description" placeholder="Enter Description"></textarea>
                            <div id="add-description-error" class="invalid-feedback d-none"></div>
                        </div>
                     </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer">
                    <button class="btn btn-secondary w-100">
                        <i class="fa fa-save me-1"></i> Save Details
                    </button>
                </div>

            </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="purchaseDetailsViewModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="purchaseDetailsModalLabel">Purchese Items Details View</h5>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                   <div class="modal-body" style="height: 75vh; overflow-y: auto;">

                    <!-- BASIC DETAILS -->
                    <h6 class="mb-3 text-primary">Basic Details</h6>
                    <div class="row g-3">

                        <div class="col-md-3">
                            <label for="mu-no" class="form-label">Vehicle Sr. No</label>
                            <input type="text" class="form-control" id="viwe_vehicleSrNo" placeholder="Enter Vehicle Sr. No" disabled>
                        </div>

                        <!-- MFG DATE -->
                        <div class="col-md-3">
                            <label class="form-label">MFG Batch Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="view_mfgBatchDate" placeholder="Select Date" disabled>
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                        </div>

                        <!-- GRN -->
                        <div class="col-md-3">
                           <label for="grn-number" class="form-label">Batch Number</label>
                            <input type="text" class="form-control" id="view_batchNumber" disabled>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">GRN Record Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="view_grnRecordDate" placeholder="Select Date" disabled>
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- ========================= -->
                    <!-- INPUT + IMAGE/PDF PREVIEW -->
                    <!-- ========================= -->
                    <h6 class="mt-4 mb-3 text-primary">Vehicle Details</h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Chassis No</label>
                             <div class="input-group">
                                <input type="text" class="form-control" id="view_chassisNo"
                                    placeholder="Enter Chassis No" disabled>

                                <a id="download_chassisImage" class="input-group-text text-primary d-none" download>
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                            <img id="view_chassisImage" class="preview-img mt-2 d-none">
                            <a id="view_chassisImage_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Battery No</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="view_batteryNo"
                                    placeholder="Enter Battery No" disabled>

                                <a id="download_batteryImage" class="input-group-text text-primary d-none" download>
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>

                            <img id="view_batteryImage" class="preview-img mt-2 d-none">
                            <a id="view_batteryImage_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Motor No</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="view_motorNo"
                                    placeholder="Enter Motor No" disabled>

                                <a id="download_motorImage" class="input-group-text text-primary d-none" download>
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>

                            <img id="view_motorImage" class="preview-img mt-2 d-none">
                            <a id="view_motorImage_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Charger No</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="view_chargerNo"
                                    placeholder="Enter Charger No">

                                <a id="download_chargerImage" class="input-group-text text-primary d-none" download>
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>

                            <img id="view_chargerImage" class="preview-img mt-2 d-none">
                            <a id="view_chargerImage_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Key No</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="view_keyNo"
                                    placeholder="Enter Key No">

                                <a id="download_keyImage" class="input-group-text text-primary d-none" download>
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>

                            <img id="view_keyImage" class="preview-img mt-2 d-none">
                            <a id="view_keyImage_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>
                        </div>

                    </div>

                    <!-- ========================= -->
                    <!-- CHECKBOX WITH IMAGE/PDF -->
                    <!-- ========================= -->
                    <h6 class="mt-4 mb-3 text-primary">Accessories</h6>

                    <div class="row g-3">

                        @php
                        $checks = ['metin','guards','mirror','warrantyBook'];
                        $checks = [
                            'metin' => 'Metin',
                            'guards' => 'Guards',
                            'mirror' => 'Mirror',
                            'warrantyBook' => 'Warranty Book',
                            'toolKit' => 'Tool Kit',
                            'lediseFootRest' => 'Ledise Foot Rest',
                            'odoMeter' => 'Odo Meter',
                            'manual' => 'Manual'
                        ];
                        @endphp

                       @foreach($checks as $key => $label)
                        <div class="col-md-6">
                            <label class="form-label">{{ $label }}</label>
                            <div class="input-group">
                                {{-- Yes/No Display (disabled radio) --}}
                                <div class="form-control d-flex align-items-center gap-3" style="background: var(--bs-body-bg);">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio"
                                            name="view_{{ $key }}" id="view_{{ $key }}_yes"
                                            value="Yes" disabled>
                                        <label class="form-check-label" for="view_{{ $key }}_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio"
                                            name="view_{{ $key }}" id="view_{{ $key }}_no"
                                            value="No" disabled>
                                        <label class="form-check-label" for="view_{{ $key }}_no">No</label>
                                    </div>
                                </div>

                                {{-- Download Link (same as before) --}}
                                <a id="download_{{ $key }}Image" class="input-group-text text-primary d-none" download>
                                    <i class="fa fa-download"></i>
                                </a>
                            </div>
                            <img id="view_{{ $key }}Image" class="preview-img mt-2 d-none">
                            <a id="view_{{ $key }}Image_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>
                        </div>
                        @endforeach

                    </div>

                    <!-- ========================= -->
                    <!-- VEHICLE IMAGES -->
                    <!-- ========================= -->
                    <h6 class="mt-4 mb-3 text-primary">Vehicle Images</h6>

                    <div class="row g-3">

                        @php
                        $images = ['left','right','top','bottom'];
                        @endphp

                        @foreach($images as $img)
                        <div class="col-md-3 text-center">
                            <label class="form-label text-capitalize">{{ $img }} View</label>

                            <img id="view_{{ $img }}Image" class="preview-img mt-2 d-none">
                            <a id="view_{{ $img }}Image_pdf" href="#" target="_blank" class="preview-pdf-box mt-2 d-none">
                                <i class="fa fa-file-pdf"></i>
                                <span>View PDF Document</span>
                            </a>

                            <a id="download_{{ $img }}Image" class="btn btn-sm btn-outline-primary mt-2 d-none" download>
                                <i class="fa fa-download"></i> Download
                            </a>
                        </div>
                        @endforeach

                    </div>

                     <div class="row g-3 mt-3">
                        <div class="col-md-12">
                            <label for="mu-no" class="form-label">Description</label>
                            <textarea class="form-control" id="view_description" placeholder="Enter Description" disabled></textarea>
                        </div>
                     </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="purchaseDetailsEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Correct Rejected Details</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editPurchaseDetailsForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="purchasedetailsId" id="edit_purchasedetailsId">
                <div class="modal-body" style="height: 75vh; overflow-y: auto;">

                    <!-- BASIC DETAILS -->
                    <h6 class="mb-3 text-primary">Basic Details</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Vehicle Sr. No</label>
                            <input type="text" class="form-control" name="vehicleSrNo" id="edit_vehicleSrNo" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">MFG Batch Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control {{ $usercompany->grnStatus != 'Per Invoice' ? 'datepicker' : '' }}" name="mfgBatchDate" id="edit_mfgBatchDate" placeholder="Select Date"
                                    @if($usercompany->grnStatus == 'Per Invoice') readonly tabindex="-1" @endif>
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                            <div id="edit-mfgBatchDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Batch Number</label>
                            <input type="text" class="form-control" name="batchNumber" id="edit_batchNumber"
                                @if($usercompany->grnStatus == 'Per Invoice') readonly @endif>
                            <div id="edit-batchNumber-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">GRN Record Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control {{ $usercompany->grnStatus != 'Per Invoice' ? 'datepicker' : '' }}" name="grnRecordDate" id="edit_grnRecordDate" placeholder="Select Date"
                                    @if($usercompany->grnStatus == 'Per Invoice') readonly tabindex="-1" @endif>
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                            <div id="edit-grnRecordDate-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <!-- VEHICLE IDENTITY -->
                    <h6 class="mt-4 mb-3 text-primary">Vehicle Details</h6>
                    <div class="row g-3">
                        @php
                        $editIdentity = [
                            'chassisNo' => 'Chassis No', 'batteryNo' => 'Battery No',
                            'motorNo' => 'Motor No', 'chargerNo' => 'Charger No', 'keyNo' => 'Key No',
                        ];
                        @endphp
                        @foreach($editIdentity as $key => $label)
                        <div class="col-md-6">
                            <label class="form-label">{{ $label }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="{{ $key }}" id="edit_{{ $key }}" placeholder="Enter {{ $label }}" readonly>
                                <div class="input-group-text upload-box" id="edit_box_{{ $key }}Image" data-label="{{ $key }}Image">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="{{ $key }}Image" id="edit_{{ $key }}Image" class="file-input d-none" accept="image/*,application/pdf">
                                </div>
                            </div>
                            <span class="badge d-none mt-1" id="edit_badge_{{ $key }}">Already Verified</span>
                            <div id="edit-{{ $key }}Image-error" class="invalid-feedback d-none"></div>
                        </div>
                        @endforeach
                    </div>

                    <!-- ACCESSORIES -->
                    <h6 class="mt-4 mb-3 text-primary">Accessories</h6>
                    <div class="row g-3">
                        @php
                        $editChecks = [
                            'metin' => 'Metin', 'guards' => 'Guards', 'mirror' => 'Mirror',
                            'warrantyBook' => 'Warranty Book', 'toolKit' => 'Tool Kit',
                            'lediseFootRest' => 'Ledise Foot Rest', 'odoMeter' => 'Odo Meter', 'manual' => 'Manual'
                        ];
                        @endphp
                        @foreach($editChecks as $key => $label)
                        <div class="col-md-6">
                            <label class="form-label">{{ $label }}</label>
                            <div class="input-group">
                                <div class="form-control d-flex align-items-center gap-3" style="background: var(--bs-body-bg);">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio" name="{{ $key }}" id="edit_{{ $key }}_yes" value="Yes">
                                        <label class="form-check-label" for="edit_{{ $key }}_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input" type="radio" name="{{ $key }}" id="edit_{{ $key }}_no" value="No">
                                        <label class="form-check-label" for="edit_{{ $key }}_no">No</label>
                                    </div>
                                </div>
                                <div class="input-group-text upload-box" data-label="{{ $key }}Image">
                                    <i class="fa fa-upload"></i>
                                    <input type="file" name="{{ $key }}Image" id="edit_{{ $key }}Image" class="file-input d-none" accept="image/*,application/pdf">
                                </div>
                            </div>
                            <div id="edit-{{ $key }}Image-error" class="invalid-feedback d-none"></div>
                        </div>
                        @endforeach
                    </div>

                    <!-- VEHICLE IMAGES -->
                    <h6 class="mt-4 mb-3 text-primary">Vehicle Images</h6>
                    <div class="row g-3">
                        @php $editImages = ['left','right','top','bottom']; @endphp
                        @foreach($editImages as $img)
                        <div class="col-md-3 text-center">
                            <label class="form-label text-capitalize">{{ $img }} View</label>
                            <div class="upload-box" id="edit_box_{{ $img }}Image" data-label="{{ $img }}Image">
                                <i class="fa fa-image"></i>
                                <input type="file" name="{{ $img }}Image" id="edit_{{ $img }}Image" class="file-input d-none" accept="image/*,application/pdf">
                            </div>
                            <span class="badge d-none mt-1" id="edit_badge_{{ $img }}Image">Already Verified</span>
                            <div id="edit-{{ $img }}Image-error" class="invalid-feedback d-none"></div>
                        </div>
                        @endforeach
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_description"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary w-100">
                        <i class="fa fa-save me-1"></i> Save Corrections
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    // PHP variable JS me pass karo
    const vehicleImagesRequired = {{ $usercompany->vehicleImages == 1 ? 'true' : 'false' }};
    const grnPerInvoice = {{ $usercompany->grnStatus == 'Per Invoice' ? 'true' : 'false' }};

    $(function() {
        // CSRF
        $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

        // ================================================================
        // ACCESSORIES: Yes/No radio change → image upload enable/disable
        // ================================================================
        const accessoryKeys = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];

        function initAccessoryUpload() {
            accessoryKeys.forEach(function(key) {
                const selected = $(`input[name="${key}"]:checked`).val();
                setAccessoryUploadState(key, selected === 'Yes');
            });
        }

        function setAccessoryUploadState(key, isYes) {
            const $fileInput = $(`input[name="${key}Image"].file-input`);
            const $uploadBox = $fileInput.closest('.upload-box');

            if (isYes) {
                // Enable upload box
                $uploadBox.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
                $fileInput.prop('disabled', false);

                // Yes select hone par file required karo
                $fileInput.rules('add', {
                    required: true,
                    fileTypeOnly: true,
                    messages: { required: 'Please upload image or PDF', fileTypeOnly: 'Only image or PDF allowed' }
                });
            } else {
                // Disable upload box
                $uploadBox.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                $fileInput.prop('disabled', true).val('');

                // Reset visual state
                $uploadBox.removeClass('border-success border-danger');
                $uploadBox.find('i').removeClass().addClass('fa fa-upload');

                // Error clear karo
                $(`#add-${key}Image-error`).addClass('d-none').text('');
                $fileInput.removeClass('is-invalid is-valid');

                // Required rule hatao
                $fileInput.rules('remove', 'required');
            }
        }

        // Radio change handler
        $(document).on('change', `input[type="radio"]`, function() {
            const name = $(this).attr('name');
            if (accessoryKeys.includes(name)) {
                setAccessoryUploadState(name, $(this).val() === 'Yes');
            }
        });

        // Init on modal open
        $('#purchaseDetailsModal').on('show.bs.modal', function() {
            // Default all to Yes (as set in HTML), so enable all uploads
            initAccessoryUpload();
        });

        // ================================================================
        // purchasedetails-btn click → populate modal
        // ================================================================
        $(document).on('click', '.purchasedetails-btn', function () {
            const purchasedetailsId = $(this).data('id');
            const chassisNo = $(this).data('chassisno');
            const batteryNo = $(this).data('batteryno');
            const motorNo = $(this).data('motorno');

            $('#purchasedetailsId').val(purchasedetailsId);
            $('#chassisNo').val(chassisNo);
            $('#batteryNo').val(batteryNo);
            $('#motorNo').val(motorNo);
        });

        // ================================================================
        // Upload box click → trigger file input
        // ================================================================
        $(document).on('click', '.upload-box', function (e) {
            if (!$(e.target).is('input')) {
                $(this).find('input[type="file"]').trigger('click');
            }
        });

        // ================================================================
        // File selected → visual feedback (image icon ya PDF icon)
        // ================================================================
        $(document).on('change', '.file-input', function () {
            let file = this.files[0];
            let box = $(this).closest('.upload-box');

            if (file) {
                const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);

                box.removeClass('border-danger').addClass('border-success');

                if (isPdf) {
                    box.find('i').removeClass().addClass('fa fa-file-pdf text-danger me-2');
                } else {
                    box.find('i').removeClass().addClass('fa fa-check-circle text-success me-2');
                }

                if (box.find('small').length) {
                    box.find('small').text(isPdf ? 'PDF Selected' : 'Image Selected');
                }
            }
        });

        // ================================================================
        // Custom validators
        // ================================================================
        $.validator.addMethod("fileRequired", function(value, element) {
            return element.files && element.files.length > 0;
        }, "Please select a file");

        // Image ya PDF dono allowed -- naam imageOnly se fileTypeOnly kar diya hai clarity ke liye
        $.validator.addMethod("fileTypeOnly", function(value, element) {
            // Agar koi file select nahi ki to valid mano (required rule alag handle karega)
            if (!element.files || element.files.length === 0) return true;
            const file = element.files[0];
            const isImage = /^image\//.test(file.type);
            const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
            return isImage || isPdf;
        }, "Only image or PDF files are allowed");

        // ================================================================
        // Build validation rules dynamically based on vehicleImagesRequired
        // ================================================================
        const vehicleImageFields = ['chassisImage','batteryImage','motorImage','chargerImage','keyImage','leftImage','rightImage','topImage','bottomImage'];
        const accessoryImageFields = accessoryKeys.map(k => k + 'Image');

        let rules = {
            mfgBatchDate:  { required: true },
            chassisNo:     { required: true },
            batteryNo:     { required: true },
            motorNo:       { required: true },
            chargerNo:     { required: true },
            keyNo:         { required: true },
            batchNumber:   { required: true },
            grnRecordDate: { required: true },
        };

        let messages = {
            mfgBatchDate:  { required: "Please enter MFG Date" },
            chassisNo:     { required: "Please enter Chassis No" },
            batteryNo:     { required: "Please enter Battery No" },
            motorNo:       { required: "Please enter Motor No" },
            chargerNo:     { required: "Please enter Charger No" },
            keyNo:         { required: "Please enter Key No" },
            batchNumber:   { required: "Please enter Batch Number" },
            grnRecordDate: { required: "Please enter GRN Record Date" },
        };

        // Vehicle + vehicle-detail files: required only if vehicleImagesRequired == true
        vehicleImageFields.forEach(function(field) {
            if (vehicleImagesRequired) {
                rules[field]    = { required: true, fileTypeOnly: true };
                messages[field] = { required: "Please upload image or PDF", fileTypeOnly: "Only image or PDF allowed" };
            } else {
                rules[field]    = { fileTypeOnly: true };
                messages[field] = { fileTypeOnly: "Only image or PDF allowed" };
            }
        });

        // Accessories files: static rules me sirf fileTypeOnly (required dynamically add/remove hoga)
        accessoryImageFields.forEach(function(field) {
            rules[field]    = { fileTypeOnly: true };
            messages[field] = { fileTypeOnly: "Only image or PDF allowed" };
        });

        // ================================================================
        // Form validation & submit
        // ================================================================
        $('#addPurchaseDetailsForm').validate({
            ignore: ":hidden:not(.file-input)",
            rules: rules,
            messages: messages,
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#add-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    if (element.hasClass('select2-hidden-accessible')) element.next('.select2').after(error);
                    else error.insertAfter(element);
                }
            },
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
                if ($(el).hasClass('file-input')) {
                    $(el).closest('.upload-box').addClass('border-danger');
                }
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
                if ($(el).hasClass('file-input')) {
                    $(el).closest('.upload-box')
                        .removeClass('border-danger')
                        .addClass('border-success');
                }
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                const purchasedetailsId = $('#purchasedetailsId').val();
                if (!purchasedetailsId) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/employee/vehicle-incharge/vehicle-purchase-item/update/${purchasedetailsId}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function(){ $('#editPurchaseDetailsSubmit').prop('disabled', true); },
                    success: function(res){
                        $('#purchaseDetailsModal').modal('hide');
                        $('#addPurchaseDetailsForm')[0].reset();
                        $('#addPurchaseDetailsForm').validate().resetForm();
                        $('#addPurchaseDetailsForm .is-valid, #addPurchaseDetailsForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                        else { window.toastr?.success('Purchase Details updated') || alert('Purchase Details updated'); }

                        setTimeout(() => { location.reload(); }, 500);
                    },
                    error: function (xhr) {
                        $('#addPurchaseDetailsForm').find('.invalid-feedback').addClass('d-none').text('');

                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function (fieldName) {
                                const message = errs[fieldName][0];
                                const $input  = $(`[name="${fieldName}"]`);
                                if ($input.length) {
                                    $input.removeClass('is-valid').addClass('is-invalid');
                                    const inputId = $input.attr('id') || fieldName;
                                    const $target = $(`#add-${inputId}-error`);
                                    if ($target.length) {
                                        $target.removeClass('d-none').text(message);
                                    } else {
                                        $(`<span class="invalid-feedback d-block">${message}</span>`).insertAfter($input);
                                    }
                                }
                            });

                            const $firstError = $('#addPurchaseDetailsForm .is-invalid').first();
                            if ($firstError.length) {
                                $('html, body').animate({ scrollTop: $firstError.offset().top - 150 }, 300);
                            }
                        } else {
                            const msg = xhr.responseJSON?.message || xhr.responseText || 'Something went wrong. Please try again.';
                            window.toastr?.error(msg) || alert(msg);
                        }

                        $('#editPurchaseDetailsSubmit').prop('disabled', false);
                    },
                    complete: function(){ $('#editPurchaseDetailsSubmit').prop('disabled', false); }
                });
            }
        });

        // ================================================================
        // View modal — Image ya PDF dono ke liye decide karo kya dikhana hai
        // ================================================================

        // val ke URL extension dekh ke pata karta hai PDF hai ya image
        function isPdfUrl(url) {
            if (!url) return false;
            return /\.pdf($|\?)/i.test(url);
        }

        // fieldKey jaise "chassisImage", "metinImage", "leftImage" etc.
        function setPreview(fieldKey, val) {
            const img        = $('#view_' + fieldKey);
            const pdfBox      = $('#view_' + fieldKey + '_pdf');
            const downloadBtn = $('#download_' + fieldKey);

            // Reset state pehle
            img.addClass('d-none').attr('src', '');
            pdfBox.addClass('d-none').attr('href', '#');
            downloadBtn.addClass('d-none').attr('href', '');

            if (!val) return;

            if (isPdfUrl(val)) {
                // PDF -> preview box dikhao, naya tab me open ho
                pdfBox.attr('href', val).removeClass('d-none');
            } else {
                // Image -> img tag me dikhao
                img.attr('src', val).removeClass('d-none');
            }

            // Download button dono case me dikhega
            downloadBtn.attr('href', val).removeClass('d-none');
        }

        // ================================================================
        // purchasedetails-btn click → populate modal
        // ================================================================
        $(document).on('click', '.view-purchase-btn', function () {
            const id = $(this).data('id');

            $.get(`/employee/vehicle-incharge/vehicle-purchase-item/view/${id}`, function (data) {
                const formatDate = (dateStr) => {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr);
                    return `${String(d.getDate()).padStart(2,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${d.getFullYear()}`;
                };

                $('#viwe_vehicleSrNo').val(data.vehicleSrNo);
                $('#view_chassisNo').val(data.chassisNo);
                $('#view_batteryNo').val(data.batteryNo);
                $('#view_motorNo').val(data.motorNo);
                $('#view_chargerNo').val(data.chargerNo);
                $('#view_keyNo').val(data.keyNo);
                $('#view_description').val(data.description);

                accessoryKeys.forEach(function(key) {
                    const val = data[key] || 'Yes';
                    $(`input[name="view_${key}"][value="${val}"]`).prop('checked', true);
                });

                $('#view_batchNumber').val(data.batchNumber);
                $('#view_mfgBatchDate').val(formatDate(data.mfgBatchDate));
                $('#view_grnRecordDate').val(formatDate(data.grnRecordDate));

                // VEHICLE DETAIL FILES (image or pdf)
                setPreview('chassisImage', data.chassisImage);
                setPreview('batteryImage', data.batteryImage);
                setPreview('motorImage', data.motorImage);
                setPreview('chargerImage', data.chargerImage);
                setPreview('keyImage', data.keyImage);

                // ACCESSORY FILES (image or pdf)
                setPreview('metinImage', data.metinImage);
                setPreview('guardsImage', data.guardsImage);
                setPreview('mirrorImage', data.mirrorImage);
                setPreview('warrantyBookImage', data.warrantyBookImage);
                setPreview('toolKitImage', data.toolKitImage);
                setPreview('lediseFootRestImage', data.lediseFootRestImage);
                setPreview('odoMeterImage', data.odoMeterImage);
                setPreview('manualImage', data.manualImage);

                // VEHICLE IMAGES (image or pdf)
                setPreview('leftImage', data.leftImage);
                setPreview('rightImage', data.rightImage);
                setPreview('topImage', data.topImage);
                setPreview('bottomImage', data.bottomImage);
            });
        });

        // ================================================================
        // Transport form validation
        // ================================================================
        $('#addTransportDetailsForm').validate({
            rules: {
                transportName: { required: true },
                vehicalNo:     { required: true },
                mobileNo:      { required: true, number: true, minlength: 10, maxlength: 10 },
                mfgDate:       { required: true },
                grnNumber:     { required: true },
                grnDate:       { required: true },
                grnRecordDate: { required: true },
            },
            messages: {
                transportName: { required: "Please enter Transport Name" },
                vehicalNo:     { required: "Please enter Vehical No" },
                mobileNo:      { required: "Please enter Mobile No", number: "Please enter only number", minlength: "Mobile number must be 10 digits", maxlength: "Mobile number must be 10 digits" },
                mfgDate:       { required: "Please enter MFG Date" },
                grnNumber:     { required: "Please enter GRN Number" },
                grnDate:       { required: "Please enter GRN Date" },
                grnRecordDate: { required: "Please enter GRN Record Date" },
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#edit-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    error.insertAfter(element);
                }
            },
            highlight:   function(el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#edit-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();
                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('employee.vehicleincharge.purchase.transport.update') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() { $('#addTransportDetailsSubmit').prop('disabled', true); },
                    success: function(res) {
                        $('#add-Transport').modal('hide');
                        $('#addTransportDetailsForm .is-valid, #addTransportDetailsForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res?.success) { window.toastr?.success(res.success) || alert(res.success); }
                        else { window.toastr?.success('Transport Details added') || alert('Transport Details added'); }
                        setTimeout(() => { location.reload(); }, 500);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id')||k)}-error`);
                                    if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                    else { $(`<span class="text-danger small">${errs[k][0]}</span>`).insertAfter(el); }
                                }
                            });
                        } else {
                            window.toastr?.error('Error adding Transport Details') || alert('Error adding Transport Details');
                        }
                    },
                    complete: function() { $('#addTransportDetailsSubmit').prop('disabled', false); }
                });
            }
        });

        // ================================================================
        // EDIT MODAL — Correct Rejected Details (grnVerify == 2)
        // ================================================================
        const identityStatusMap = {
            chassisNo: 'chassisNoStatus',
            batteryNo: 'batteryNoStatus',
            motorNo:   'motorNoStatus',
            chargerNo: 'chargerNoStatus',
            keyNo:     'keyNoStatus',
        };

        const vehicleImgStatusMap = {
            leftImage:   'leftImageStatus',
            rightImage:  'rightImageStatus',
            topImage:    'topImageStatus',
            bottomImage: 'bottomImageStatus',
        };

        const accVerifyColMap = {
            metin: 'verifyMetin', guards: 'verifyGuards', mirror: 'verifyMirror',
            warrantyBook: 'verifyWarrantyBook', toolKit: 'verifyToolKit',
            lediseFootRest: 'verifyLediseFootRest', odoMeter: 'verifyOdoMeter', manual: 'verifyManual',
        };

        $(document).on('click', '.purchasedetails-edit-btn', function () {
            const id = $(this).data('id');
            $('#edit_purchasedetailsId').val(id);

            const $form = $('#editPurchaseDetailsForm');
            $form[0].reset();
            $form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
            $form.find('.badge').addClass('d-none');
            $form.find('input, textarea').prop('readonly', false).prop('disabled', false);
            $form.find('.upload-box').css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });

            // ── Ye 3 fields hamesha readonly rahenge — kabhi bhi editable nahi honge ──
            $('#edit_chassisNo, #edit_batteryNo, #edit_motorNo').prop('readonly', true);

            // ── Per Invoice mode ke fields lock (jo pehle se ho raha tha) ──
            if (grnPerInvoice) {
                $('#edit_mfgBatchDate, #edit_batchNumber, #edit_grnRecordDate')
                    .prop('readonly', true)
                    .attr('tabindex', -1);
            }

            // sab file rules reset (fresh)
            Object.keys(identityStatusMap).forEach(k => $(`#edit_${k}Image`).rules('remove', 'required'));
            Object.keys(vehicleImgStatusMap).forEach(k => $(`#edit_${k}`).rules('remove', 'required'));

            $.get(`/employee/vehicle-incharge/vehicle-purchase-item/view/${id}`, function (data) {
                // Basic
                $('#edit_vehicleSrNo').val(data.vehicleSrNo);
                $('#edit_batchNumber').val(data.batchNumber);
                $('#edit_description').val(data.description);

                const formatDate = (dateStr) => {
                    if (!dateStr) return '';
                    const d = new Date(dateStr);
                    return `${String(d.getDate()).padStart(2,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${d.getFullYear()}`;
                };
                $('#edit_mfgBatchDate').val(formatDate(data.mfgBatchDate));
                $('#edit_grnRecordDate').val(formatDate(data.grnRecordDate));

                // ── Identity fields: value fill + lock jo already verify he ──
                const alwaysReadonlyFields = ['chassisNo', 'batteryNo', 'motorNo'];

                Object.keys(identityStatusMap).forEach(function (key) {
                    const statusKey = identityStatusMap[key];
                    $(`#edit_${key}`).val(data[key]);

                    if (data[statusKey] === 'verify') {
                        // Already verified -> input + upload box dono lock
                        $(`#edit_${key}`).prop('readonly', true);
                        $(`#edit_box_${key}Image`).css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                        $(`#edit_badge_${key}`).removeClass('d-none bg-danger').addClass('bg-success').text('Already Verified').removeClass('d-none');
                        $(`#edit_${key}Image`).rules('remove', 'required');
                    } else {
                        // Not verify -> naya value + naya file zaroori
                        $(`#edit_badge_${key}`).removeClass('d-none bg-success').addClass('bg-danger').text('Needs Correction').removeClass('d-none');

                        // chassisNo/batteryNo/motorNo hamesha readonly rahenge, chahe not_verify ho
                        if (!alwaysReadonlyFields.includes(key)) {
                            $(`#edit_${key}`).prop('readonly', false);
                        }

                        $(`#edit_${key}Image`).rules('add', {
                            required: true, fileTypeOnly: true,
                            messages: { required: 'Please upload corrected image or PDF', fileTypeOnly: 'Only image or PDF allowed' }
                        });
                    }
                });

                // ── Vehicle images: lock jo already verify he ──
                Object.keys(vehicleImgStatusMap).forEach(function (imgField) {
                    const statusKey = vehicleImgStatusMap[imgField];
                    if (data[statusKey] === 'verify') {
                        $(`#edit_box_${imgField}`).css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                        $(`#edit_badge_${imgField}`).removeClass('d-none bg-danger').addClass('bg-success').text('Already Verified').removeClass('d-none');
                        $(`#edit_${imgField}`).rules('remove', 'required');
                    } else {
                        $(`#edit_badge_${imgField}`).removeClass('d-none bg-success').addClass('bg-danger').text('Needs Correction').removeClass('d-none');
                        $(`#edit_${imgField}`).rules('add', {
                            required: true, fileTypeOnly: true,
                            messages: { required: 'Please upload corrected image or PDF', fileTypeOnly: 'Only image or PDF allowed' }
                        });
                    }
                });

                // ── Accessories: DB ke actual Yes/No radio set karo ──
                Object.keys(accVerifyColMap).forEach(function (key) {
                    const val = data[key] || 'No';
                    $(`input[name="${key}"][value="${val}"]`).prop('checked', true);

                    const $fileInput = $(`#edit_${key}Image`);
                    const $uploadBox = $fileInput.closest('.upload-box');

                    if (val === 'Yes') {
                        $uploadBox.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
                        $fileInput.rules('add', {
                            fileTypeOnly: true,
                            messages: { fileTypeOnly: 'Only image or PDF allowed' }
                        });
                    } else {
                        $uploadBox.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                        $fileInput.prop('disabled', true).rules('remove', 'required');
                    }
                });
            });
        });

        // ── Accessories radio change (edit modal ke andar) → upload box toggle ──
        $(document).on('change', '#editPurchaseDetailsForm input[type="radio"]', function () {
            const name = $(this).attr('name');
            if (!accVerifyColMap.hasOwnProperty(name)) return;

            const isYes = $(this).val() === 'Yes';
            const $fileInput = $(`#edit_${name}Image`);
            const $uploadBox = $fileInput.closest('.upload-box');

            if (isYes) {
                $uploadBox.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
                $fileInput.prop('disabled', false);
            } else {
                $uploadBox.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                $fileInput.prop('disabled', true).val('');
            }
        });

        // ── Edit form validation + submit (same update endpoint use karo) ──
        $('#editPurchaseDetailsForm').validate({
            ignore: ':hidden:not(.file-input)',
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function (error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#edit-${id}-error`);
                if (target.length) target.removeClass('d-none').html(error.text());
                else error.insertAfter(element);
            },
            highlight: function (el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
                if ($(el).hasClass('file-input')) $(el).closest('.upload-box').addClass('border-danger');
            },
            unhighlight: function (el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#edit-${id}-error`).addClass('d-none').text('');
                if ($(el).hasClass('file-input')) $(el).closest('.upload-box').removeClass('border-danger').addClass('border-success');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
                const fd = new FormData(form);
                const purchasedetailsId = $('#edit_purchasedetailsId').val();

                $.ajax({
                    url: `/employee/vehicle-incharge/vehicle-purchase-item/update/${purchasedetailsId}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function () { $('#editPurchaseDetailsForm button[type=submit]').prop('disabled', true); },
                    success: function (res) {
                        $('#purchaseDetailsEditModal').modal('hide');
                        window.toastr?.success(res.success) || alert(res.success || 'Updated successfully');
                        setTimeout(() => { location.reload(); }, 500);
                    },
                    error: function (xhr) {
                        $('#editPurchaseDetailsForm').find('.invalid-feedback').addClass('d-none').text('');
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function (fieldName) {
                                const $input = $(`#editPurchaseDetailsForm [name="${fieldName}"]`).first();
                                if ($input.length) {
                                    $input.addClass('is-invalid');
                                    const inputId = $input.attr('id') || fieldName;
                                    $(`#edit-${inputId}-error`).removeClass('d-none').text(errs[fieldName][0]);
                                }
                            });
                        } else {
                            const msg = xhr.responseJSON?.message || 'Something went wrong';
                            window.toastr?.error(msg) || alert(msg);
                        }
                    },
                    complete: function () { $('#editPurchaseDetailsForm button[type=submit]').prop('disabled', false); }
                });
            }
        });

    }); // end ready
</script>
@endpush