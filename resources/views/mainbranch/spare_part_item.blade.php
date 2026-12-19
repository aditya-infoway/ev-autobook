@extends('mainbranch.layouts.app')
@section('title', 'Spare Part Item')

@section('content')
<style>
    .item-img-preview {
        width: 110px; height: 110px; object-fit: cover;
        border: 1px solid #dee2e6; border-radius: 8px; padding: 2px; background: #fff;
    }
    .item-thumb {
        width: 40px; height: 40px; object-fit: cover;
        border-radius: 6px; border: 1px solid #dee2e6; cursor: pointer;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Spare Part Item</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="spare-part-item-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="spare-part-item-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-item"><i
                        class="ti ti-circle-plus me-1"></i>Add Spare Part Item</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="itemTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th class="no-sort">Image</th>
                                <th>Type</th>
                                <th>Item</th>
                                <th>Code No</th>
                                <th>Short Name</th>
                                <th>HSN Code</th>
                                <th>Tax Slab</th>
                                <th>Part Type</th>
                                <th>Spare Part Brand</th>
                                <th>Unit</th>
                                <th>Model Type</th>
                                <th>Vehicle Type</th>
                                <th>Serial No</th>
                                <th>Purchase Price</th>
                                <th>Retail Price</th>
                                <th>Branch Price</th>
                                <th>MRP</th>
                                <th>Barcode</th>
                                <th>Opening Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- /product list -->
    </div>

</div>

<!-- add modal -->
<div class="modal fade" id="add-item" tabindex="-1" aria-labelledby="addItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addItemLabel">Add Spare Part Item</h4>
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

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <label class="d-flex align-items-center gap-2"><input type="radio" name="itemCategory" value="Part" checked> Part</label>
                                <label class="d-flex align-items-center gap-2"><input type="radio" name="itemCategory" value="Accessories"> Accessories</label>
                            </div>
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
                                <select class="form-select" name="taxSlab" id="add_taxSlab">
                                    <option selected disabled>Choose tax slab</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                                <div id="add-add_taxSlab-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- List of Group -->
                            <div class="col-md-4">
                                <label class="form-label">Part Type</label>
                                <select class="form-select select2" name="parttypeId" id="add_parttypeId">
                                    <option selected disabled>Select Part Type</option>
                                    @foreach($parttypeList as $parttype)
                                        <option value="{{ $parttype->id }}">{{ $parttype->partTypeName }}</option>
                                    @endforeach
                                </select>
                                <div id="add-add_parttypeId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Spare Part Brand</label>
                                <select class="form-select select2" name="sparepartbrandId" id="add_sparepartbrandId">
                                    <option selected disabled>Select Spare Part Brand</option>
                                    @foreach($sparepartbrandList as $sparepartbrand)
                                        <option value="{{ $sparepartbrand->id }}">{{ $sparepartbrand->brandName }}</option>
                                    @endforeach
                                </select>
                                <div id="add-add_sparepartbrandId-error" class="invalid-feedback d-none"></div>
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

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Serial No</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="serialNotype" value="Yes">
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="serialNotype" value="No" checked>
                                        <label class="form-check-label">No</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Purchese Price (Without GST)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePrice" id="add_purchesePrice">
                                <div id="add-add_purchesePrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Retail Price (Without GST)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Retail Price" name="salesPrice" id="add_salesPrice">
                                <div id="add-add_salesPrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Branch Price (Without GST)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Branch Price" name="branchPrice" id="add_branchPrice">
                                <div id="add-add_branchPrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">MRP<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter MRP" name="mrp" id="add_mrp">
                                <div id="add-add_mrp-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Op. Stock <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter P. Stock" name="openingStock" id="add_openingStock">
                                <div id="add-add_openingStock-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Variant Multi-Select - ADD MODAL -->
                            <div class="col-md-6">
                                <label class="form-label">Variant <span class="text-danger">*</span></label>
                                <div class="custom-multiselect-wrapper position-relative">
                                    
                                    <!-- Display Box -->
                                    <div class="custom-ms-box form-control d-flex align-items-center justify-content-between" 
                                        id="add_variantDisplay" style="cursor:pointer; min-height:38px; user-select:none; padding: 6px 10px;">
                                        <span class="add_ms-placeholder text-muted small">Select variant(s)</span>
                                        <i class="ti ti-chevron-down ms-1 text-muted" style="font-size:14px;"></i>
                                    </div>

                                    <!-- Dropdown Panel -->
                                    <div class="custom-ms-panel border bg-white rounded shadow" id="add_variantDropdown"
                                        style="display:none; position:absolute; z-index:1055; width:100%; top:calc(100% + 2px); left:0; overflow:hidden;">
                                        
                                        <!-- Search -->
                                        <div class="px-2 pt-2 pb-1 border-bottom">
                                            <input type="text" class="form-control form-control-sm ms-search" placeholder="Search variant..." style="border-radius:6px;">
                                        </div>

                                        <!-- Options -->
                                        <div style="max-height:200px; overflow-y:auto;">
                                            @foreach($variantList as $v)
                                            <label class="ms-option d-flex align-items-center gap-2 px-3 py-2" 
                                                style="cursor:pointer; margin:0; transition: background 0.15s;"
                                                onmouseenter="this.style.background='#f0f4ff'" 
                                                onmouseleave="this.style.background='transparent'">
                                                
                                                <!-- Checkbox LEFT -->
                                                <input type="checkbox" class="variant-checkbox form-check-input mt-0 flex-shrink-0"
                                                    value="{{ $v->id }}"
                                                    data-label="{{ $v->variantName }} - {{ $v->modelName }}"
                                                    style="width:16px; height:16px; cursor:pointer; accent-color:#4361ee;">
                                                
                                                <!-- Variant Name -->
                                                <span class="text-dark flex-grow-1" style="font-size:13.5px;">{{ $v->variantName }}</span>
                                                
                                                <!-- Model Name RIGHT -->
                                                <span class="text-muted" style="font-size:12px;">{{ $v->modelName }}</span>
                                                
                                            </label>
                                            @endforeach
                                        </div>

                                    </div>
                                </div>
                                <input type="hidden" name="variantId" id="add_variantId">
                                <div id="add-add_variantId-error" class="text-danger small d-none mt-1"></div>
                            </div>

                            <!-- Item Image -->
                            <div class="col-md-6">
                                <label class="form-label">Item Image</label>
                                <input type="file" class="form-control item-image-input" name="itemImage" id="add_itemImage"
                                    accept="image/png,image/jpeg,image/webp" data-preview="#add_imagePreview">
                                <div id="add-add_itemImage-error" class="invalid-feedback d-none"></div>
                                <div class="mt-2">
                                    <img id="add_imagePreview" src="" alt="Preview" class="d-none item-img-preview">
                                </div>
                            </div>

                            <!-- Barcode Setup -->
                            <div class="col-md-12 mt-3">
                                <label class="form-label fw-semibold d-block">Barcode Setup</label>
                                <div class="d-flex align-items-center gap-4 mb-2">
                                    <label class="d-flex align-items-center gap-2">
                                        <input type="radio" name="barcodeType" value="manual" class="barcode-type-radio" checked>
                                        Manually
                                    </label>
                                    <label class="d-flex align-items-center gap-2">
                                        <input type="radio" name="barcodeType" value="generate" class="barcode-type-radio">
                                        Generate Automatically
                                    </label>
                                </div>
    
                                <div style="max-width: 320px;">
                                    <input type="text" class="form-control barcode-input" placeholder="Enter barcode manually (optional)" name="barcode" id="add_barcode">
                                    <div id="add-add_barcode-error" class="invalid-feedback d-none"></div>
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

<!-- edit modal -->
<div class="modal fade" id="edit-item" tabindex="-1" aria-labelledby="addItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addItemLabel">Edit Spare Part Item</h4>
                <button type="button" class="close bg-danger text-white " data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="editItemForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row g-3">

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                                <div class="d-flex gap-4">
                                    <label class="d-flex align-items-center gap-2"><input type="radio" name="itemCategory" value="Part" checked> Part</label>
                                    <label class="d-flex align-items-center gap-2"><input type="radio" name="itemCategory" value="Accessories"> Accessories</label>
                                </div>
                            </div>

                            <!-- Item Name -->
                            <div class="col-md-4">
                                <label class="form-label">Item Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter item name" name="itemName" id="edit_itemName">
                                <div id="edit-edit_itemName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Code No -->
                            <div class="col-md-4">
                                <label class="form-label">Code No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter code" name="codeNo" id="edit_codeNo">
                                <div id="edit-edit_codeNo-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Short Name -->
                            <div class="col-md-4">
                                <label class="form-label">Short Name</label>
                                <input type="text" class="form-control" placeholder="Enter short name" name="shortName" id="edit_shortName">
                                <div id="edit-edit_itemName-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- HSN Code -->
                            <div class="col-md-4">
                                <label class="form-label">HSN Code</label>
                                <input type="text" class="form-control" placeholder="Enter HSN code" name="HSNCode" id="edit_HSNCode">
                                <div id="edit-edit_HSNCode-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Tax Slab -->
                            <div class="col-md-4">
                                <label class="form-label">Tax Slab</label>
                                <select class="form-select" name="taxSlab" id="edit_taxSlab">
                                    <option selected disabled>Choose tax slab</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                                <div id="edit-edit_taxSlab-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- List of Group -->
                            <div class="col-md-4">
                                <label class="form-label">Part Type</label>
                                <select class="form-select" name="parttypeId" id="edit_parttypeId">
                                    <option selected disabled>Select Part Type</option>
                                    @foreach($parttypeList as $parttype)
                                        <option value="{{ $parttype->id }}">{{ $parttype->partTypeName }}</option>
                                    @endforeach
                                </select>
                                <div id="edit-edit_parttypeId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Spare Part Brand</label>
                                <select class="form-select" name="sparepartbrandId" id="edit_sparepartbrandId">
                                    <option selected disabled>Select Spare Part Brand</option>
                                    @foreach($sparepartbrandList as $sparepartbrand)
                                        <option value="{{ $sparepartbrand->id }}">{{ $sparepartbrand->brandName }}</option>
                                    @endforeach
                                </select>
                                <div id="edit-edit_sparepartbrandId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Unit -->
                            <div class="col-md-4">
                                <label class="form-label">Unit</label>
                                <select class="form-select" name="unit" id="edit_unit">
                                    <option selected disabled>Select unit</option>
                                    <option>Piece</option>
                                    <option>Box</option>
                                    <option>Kg</option>
                                    <option>Lit</option>
                                    <option>Set</option>
                                    <option>Dozen</option>
                                </select>
                                <div id="edit-edit_unit-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Model Type -->
                            <div class="col-md-4">
                                <label class="form-label">Model Type</label>
                                <select class="form-select" name="modelType" id="edit_modelType">
                                    <option selected disabled>Select model type</option>
                                    <option value="Vehicle">Vehicle</option>
                                    <option value="Scooter">Scooter</option>
                                </select>
                                <div id="edit-edit_modelType-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Vehicle Type -->
                            <div class="col-md-4" id="editVehicleTypeDiv">
                                <label class="form-label">Vehicle Type</label>
                                <select class="form-select" name="vehicleType" id="edit_vehicleType">
                                    <option selected disabled>Select vehicle type</option>
                                    <option>2 Wheeler</option>
                                    <option>3 Wheeler</option>
                                    <option>4 Vehicle</option>
                                </select>
                                <div id="edit-edit_vehicleType-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Serial No</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="serialNotype" value="Yes">
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="serialNotype" value="No" checked>
                                        <label class="form-check-label">No</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Purchese Price (Without GST)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePrice" id="edit_purchesePrice">
                                <div id="edit-edit_purchesePrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Retail Price (Without GST)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Retail Price" name="salesPrice" id="edit_salesPrice">
                                <div id="edit-edit_salesPrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Branch Price (Without GST)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Branch Price" name="branchPrice" id="edit_branchPrice">
                                <div id="edit-edit_branchPrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">MRP<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter MRP" name="mrp" id="edit_mrp">
                                <div id="edit-edit_mrp-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Variant Multi-Select - EDIT MODAL -->
                            <div class="col-md-6">
                                <label class="form-label">Variant <span class="text-danger">*</span></label>
                                <div class="custom-multiselect-wrapper position-relative">
                                    <div class="custom-ms-box form-control d-flex align-items-center justify-content-between" 
                                        id="edit_variantDisplay" style="cursor:pointer; min-height:38px; user-select:none; padding: 6px 10px;">
                                        <span class="edit_ms-placeholder text-muted small">Select variant(s)</span>
                                        <i class="ti ti-chevron-down ms-1 text-muted" style="font-size:14px;"></i>
                                    </div>
                                    <div class="custom-ms-panel border bg-white rounded shadow" id="edit_variantDropdown"
                                        style="display:none; position:absolute; z-index:1055; width:100%; top:calc(100% + 2px); left:0; overflow:hidden;">
                                        <div class="px-2 pt-2 pb-1 border-bottom">
                                            <input type="text" class="form-control form-control-sm ms-search" placeholder="Search variant..." style="border-radius:6px;">
                                        </div>
                                        <div style="max-height:200px; overflow-y:auto;">
                                            @foreach($variantList as $v)
                                            <label class="ms-option d-flex align-items-center gap-2 px-3 py-2" 
                                                style="cursor:pointer; margin:0;"
                                                onmouseenter="this.style.background='#f0f4ff'" 
                                                onmouseleave="this.style.background='transparent'">
                                                <input type="checkbox" class="variant-checkbox form-check-input mt-0 flex-shrink-0"
                                                    value="{{ $v->id }}"
                                                    data-label="{{ $v->variantName }} - {{ $v->modelName }}"
                                                    style="width:16px; height:16px; cursor:pointer; accent-color:#4361ee;">
                                                <span class="text-dark flex-grow-1" style="font-size:13.5px;">{{ $v->variantName }}</span>
                                                <span class="text-muted" style="font-size:12px;">{{ $v->modelName }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="variantId" id="edit_variantId">
                                <div id="edit-edit_variantId-error" class="text-danger small d-none mt-1"></div>
                            </div>

                            <!-- Item Image -->
                            <div class="col-md-6">
                                <label class="form-label">Item Image</label>
                                <input type="file" class="form-control item-image-input" name="itemImage" id="edit_itemImage"
                                    accept="image/png,image/jpeg,image/webp" data-preview="#edit_imagePreview">
                                <div id="edit-edit_itemImage-error" class="invalid-feedback d-none"></div>

                                <input type="hidden" name="removeImage" id="edit_removeImage" value="0">

                                <div class="mt-2 d-flex align-items-start gap-2">
                                    <img id="edit_imagePreview" src="" alt="Preview" class="d-none item-img-preview">
                                    <button type="button" id="edit_removeImageBtn" class="btn btn-sm btn-outline-danger d-none">
                                        <i class="ti ti-trash"></i> Remove
                                    </button>
                                </div>
                            </div>

                            <!-- Barcode Setup -->
                            <div class="col-md-12 mt-3">
                                <label class="form-label fw-semibold d-block">Barcode Setup</label>
                                <div class="d-flex align-items-center gap-4 mb-2">
                                    <label class="d-flex align-items-center gap-2">
                                        <input type="radio" name="barcodeType" value="manual" class="barcode-type-radio" checked>
                                        Manually
                                    </label>
                                    <label class="d-flex align-items-center gap-2">
                                        <input type="radio" name="barcodeType" value="generate" class="barcode-type-radio">
                                        Generate Automatically
                                    </label>
                                </div>

                                <div style="max-width: 320px;">
                                    <input type="text" class="form-control barcode-input" placeholder="Enter barcode manually (optional)" name="barcode" id="edit_barcode">
                                    <div id="edit-edit_barcode-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="editItemSubmit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(function() {

        // CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // ===== Image preview (add + edit) =====
        $(document).on('change', '.item-image-input', function () {
            const file   = this.files[0];
            const $prev  = $($(this).data('preview'));
            const isEdit = this.id === 'edit_itemImage';

            if (file) {
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    toastr.error('Only JPG, PNG or WEBP images are allowed.');
                    this.value = '';
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    toastr.error('Image size must be less than 5 MB.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = e => $prev.attr('src', e.target.result).removeClass('d-none');
                reader.readAsDataURL(file);

                if (isEdit) $('#edit_removeImage').val('0');
            } else {
                // selection clear hui -> purani image (agar thi) wapas dikhao
                const original = $prev.data('original');
                if (original) $prev.attr('src', original).removeClass('d-none');
                else $prev.attr('src', '').addClass('d-none');
            }
        });

        // Edit: existing image remove
        $('#edit_removeImageBtn').on('click', function () {
            $('#edit_itemImage').val('');
            $('#edit_imagePreview').attr('src', '').addClass('d-none').data('original', '');
            $('#edit_removeImage').val('1');
            $(this).addClass('d-none');
        });

        function resetImagePreview(prefix) {
            $(`#${prefix}_itemImage`).val('');
            $(`#${prefix}_imagePreview`).attr('src', '').addClass('d-none').data('original', '');
            if (prefix === 'edit') {
                $('#edit_removeImage').val('0');
                $('#edit_removeImageBtn').addClass('d-none');
            }
        }

        $('#add_modelType, #edit_modelType').on('change', function() {
            var add_modelType = $('#add_modelType').val();
            var edit_modelType = $('#edit_modelType').val();

            if(add_modelType == 'Scooter'){
                $('#vehicleTypeDiv').css('display', 'none'); // hide using style attribute
                $('#add_vehicleType').val('');
            } else {
                $('#vehicleTypeDiv').css('display', 'block'); // show using style attribute
                $('#add_vehicleType').val('2 Wheeler');
            }
            if(edit_modelType == 'Scooter'){
                $('#editVehicleTypeDiv').css('display', 'none'); // hide using style attribute
                $('#edit_vehicleType').val('');
            } else {
                $('#editVehicleTypeDiv').css('display', 'block'); // show using style attribute
                $('#edit_vehicleType').val('2 Wheeler');
            }
            
        });

        // ---- Barcode type toggle (shared logic for add + edit) ----
        function setupBarcodeToggle(scope, prefix, generateRoute) {
            scope.on('change', '.barcode-type-radio', function () {
                const type = $(this).val();
                const input = scope.find(`#${prefix}_barcode`);

                if (type === 'generate') {
                    input.val('Generating...').prop('readonly', true);

                    $.get(generateRoute).done(function (res) {
                        input.val(res.barcode || '');
                    }).fail(function () {
                        toastr.error('Failed to generate barcode');
                        input.val('');
                    });
                } else {
                    input.val('').prop('readonly', false);
                }
            });
        }

        setupBarcodeToggle($('#addItemForm'), 'add', "{{ route('main-branch.spare-part-item.generate-barcode') }}");
        setupBarcodeToggle($('#editItemForm'), 'edit', "{{ route('main-branch.spare-part-item.generate-barcode') }}");

        // ===== Custom Multi-Select for Variant =====
        function initVariantMultiSelect(prefix) {
            const box       = $('#' + prefix + 'variantDisplay');
            const panel     = $('#' + prefix + 'variantDropdown');
            const hidden    = $('#' + prefix + 'variantId');
            const ph        = '.' + prefix + 'ms-placeholder';

            if (!box.length || !panel.length) return;

            // Helper: update display + hidden input
            function updateSelection() {
                const checked = panel.find('.variant-checkbox:checked');
                const ids     = checked.map(function() { return $(this).val(); }).get().join(',');
                const labels  = checked.map(function() { return $(this).data('label'); }).get().join(', ');

                hidden.val(ids);

                if (labels.length) {
                    box.find(ph).text(labels).removeClass('text-muted').addClass('text-dark');
                } else {
                    box.find(ph).text('Select variant(s)').removeClass('text-dark').addClass('text-muted');
                }

                // Chevron rotate
                box.find('i').css('transform', panel.is(':visible') ? 'rotate(180deg)' : 'rotate(0deg)');

                // Validation error clear karo jab kuch select ho
                if (ids) {
                    const errId = (prefix === 'add_') ? '#add-add_variantId-error' : '#edit-edit_variantId-error';
                    $(errId).addClass('d-none').text('');
                    hidden.removeClass('is-invalid');
                }
            }

            // Toggle panel
            box.off('click').on('click', function(e) {
                e.stopPropagation();
                $('.custom-ms-panel').not(panel).hide();
                panel.toggle();
                box.find('i').css('transform', panel.is(':visible') ? 'rotate(180deg)' : 'rotate(0deg)');
                if (panel.is(':visible')) {
                    panel.find('.ms-search').focus();
                }
            });

            // Checkbox change
            panel.off('change', '.variant-checkbox').on('change', '.variant-checkbox', function() {
                updateSelection();
            });

            // Search filter
            panel.off('input', '.ms-search').on('input', '.ms-search', function() {
                const q = $(this).val().toLowerCase();
                panel.find('.ms-option').each(function() {
                    const text = $(this).text().toLowerCase();
                    $(this).toggle(text.includes(q));
                });
            });

            // Stop panel click from bubbling
            panel.off('click').on('click', function(e) {
                e.stopPropagation();
            });

            // Expose reset helper
            box.data('reset', function() {
                panel.find('.variant-checkbox').prop('checked', false);
                panel.find('.ms-search').val('');
                panel.find('.ms-option').show();
                hidden.val('');
                box.find(ph).text('Select variant(s)').removeClass('text-dark').addClass('text-muted');
                panel.hide();
                box.find('i').css('transform', 'rotate(0deg)');
            });

            // Expose preselect helper
            box.data('preselect', function(ids) {
                const arr = (ids || '').split(',').map(s => s.trim()).filter(Boolean);
                panel.find('.variant-checkbox').each(function() {
                    $(this).prop('checked', arr.includes(String($(this).val())));
                });
                updateSelection();
            });
        }

        initVariantMultiSelect('add_');
        initVariantMultiSelect('edit_');

        // Global outside click
        $(document).off('click.multiselect').on('click.multiselect', function() {
            $('.custom-ms-panel').hide();
            $('.custom-ms-box i').css('transform', 'rotate(0deg)');
        });

        // Reset add modal on close
        $('#add-item').on('hidden.bs.modal', function() {
            $('#add_variantDisplay').data('reset') && $('#add_variantDisplay').data('reset')();
            $('#addItemForm').validate().resetForm();
            $('#addItemForm')[0].reset();
            resetImagePreview('add');
        });
        
        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#itemTable')) {
            $('#itemTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#itemTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('main-branch.spare-part-item.data') }}",
            columns: [{
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-center action-table-data',
                    render: (data, type, row) => {
                        const enc = row.encrypted_id;
                        return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-item-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-item-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'itemImage',
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    render: function (data) {
                        return data
                            ? `<a href="${data}" target="_blank"><img src="${data}" class="item-thumb" alt="img"></a>`
                            : '<span class="text-muted">—</span>';
                    }
                },
                {
                    data: 'itemCategory',
                    name: 'itemCategory'
                },
                {
                    data: 'itemName',
                    name: 'itemName'
                },
                {
                    data: 'codeNo',
                    name: 'codeNo'
                },
                {
                    data: 'shortName',
                    name: 'shortName'
                },
                {
                    data: 'HSNCode',
                    name: 'HSNCode'
                },
                {
                    data: 'taxSlab',
                    name: 'taxSlab'
                },
                {
                    data: 'partTypeName',
                    name: 'partTypeName'
                },
                {
                    data: 'brandName',
                    name: 'brandName'
                },
                {
                    data: 'unit',
                    name: 'unit'
                },
                {
                    data: 'modelType',
                    name: 'modelType'
                },
                {
                    data: 'vehicleType',
                    name: 'vehicleType'
                },
                {
                    data: 'serialNotype',
                    name: 'serialNotype'
                },
                {
                    data: 'purchesePrice',
                    name: 'purchesePrice'
                },
                {
                    data: 'salesPrice',
                    name: 'salesPrice'
                },
                {
                    data: 'branchPrice',
                    name: 'branchPrice'
                },
                {
                    data: 'mrp',
                    name: 'mrp'
                },
                {
                    data: 'barcode',
                    name: 'barcode'
                },
                {
                    data: 'openingStock',
                    name: 'openingStock'
                },
            ],
            order: [
                [0, 'desc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                processing: '<div class="spinner-border text-primary" role="status"></div>',
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                lengthMenu: "Row Per Page _MENU_",
                paginate: {
                    next: '<i class="ti ti-chevron-right"></i>',
                    previous: '<i class="ti ti-chevron-left"></i>'
                }
            },
            drawCallback: function() {
                if (typeof feather !== 'undefined') feather.replace();
            }
        });

        // refresh
        $('#refreshBtn').on('click', function() {
            table.ajax.reload(null, false);
        });

        // Custom rule for hidden input (variant)
        $.validator.addMethod('requiredHidden', function(value) {
            return $.trim(value).length > 0;
        }, 'Please select variant');

        // Add finance validation
        $('#addItemForm').validate({
            ignore: ':hidden:not(#add_variantId)',
            rules: {
                variantId: {
                    requiredHidden: true,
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
                parttypeId: {
                    required: true,
                },
                sparepartbrandId: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                modelType: {
                    required: true,
                },
                vehicleType: {
                    required: true,
                },
                purchesePrice: {
                    required: true,
                    number: true,
                },
                salesPrice: {
                    required: true,
                    number: true,
                },
                branchPrice: {
                    required: true,
                    number: true,
                },
                mrp: {
                    required: true,
                    number: true,
                },
                openingStock: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                variantId: {
                    requiredHidden: "Please select variant",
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
                parttypeId: {
                    required: "Please select part type",
                },
                sparepartbrandId: {
                    required: "Please select spare part brand",
                },
                unit: {
                    required: "Please select unit",
                },
                modelType: {
                    required: "Please select model type",
                },
                vehicleType: {
                    required: "Please select vehicle type",
                },
                purchesePrice: {
                    required: "Please enter purchese price",
                    number: "Please enter only number",
                },
                salesPrice: {
                    required: "Please enter retail price",
                    number: "Please enter only number",
                },
                branchPrice: {
                    required: "Please enter branch price",
                    number: "Please enter only number",
                },
                mrp: {
                    required: "Please enter mrp",
                    number: "Please enter only number",
                },
                openingStock: {
                    required: "Please enter opening stock",
                    number: "Please enter only number",
                },
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                if (element.attr('name') === 'variantId') {
                    $('#add-add_variantId-error').removeClass('d-none').html(error.text());
                    return;
                }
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
                if (el.name === 'variantId') {
                    $('#add-add_variantId-error').addClass('d-none').text('');
                    return;
                }
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('main-branch.spare-part-item.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addItemSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-item').modal('hide');
                        form.reset();
                        $('#addItemForm').validate().resetForm();
                        $('#addItemForm .is-valid, #addItemForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Spare Part Item added') || alert('Spare Part Item added');
                        }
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
                            window.toastr?.error('Error adding Spare Part Item') || alert('Error adding Spare Part Item');
                        }
                    },
                    complete: function() {
                        $('#addItemSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add item end

        // ============ Edit button - load existing scheme data ============
        $('#itemTable').on('click', '.edit-item-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/main-branch/spare-part-item/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Populate other fields
                    $('#edit_itemName').val(d.itemName || '');
                    $('#edit_codeNo').val(d.codeNo || '');
                    $('#edit_shortName').val(d.shortName || '');
                    $('#edit_HSNCode').val(d.HSNCode || '');
                    $('#edit_taxSlab').val(d.taxSlab || '');
                    $('#edit_parttypeId').val(d.parttypeId || '');
                    $('#edit_sparepartbrandId').val(d.sparepartbrandId || '');
                    $('#edit_unit').val(d.unit || '');
                    $('#edit_modelType').val(d.modelType || '');
                    $('#edit_vehicleType').val(d.vehicleType || '');
                    $('#edit_purchesePrice').val(d.purchesePrice || '');
                    $('#edit_salesPrice').val(d.salesPrice || '');
                    $('#edit_branchPrice').val(d.branchPrice || '');
                    $('#edit_mrp').val(d.mrp || '');

                    // Existing image show
                    resetImagePreview('edit');
                    if (res.image_url) {
                        $('#edit_imagePreview')
                            .attr('src', res.image_url)
                            .data('original', res.image_url)
                            .removeClass('d-none');
                        $('#edit_removeImageBtn').removeClass('d-none');
                    }

                    // Type + Serial
                    const serialNotype = d.serialNotype || 'No';
                    $('#editItemForm input[name="serialNotype"][value="' + serialNotype + '"]').prop('checked', true);

                    $('#editItemForm input[name="itemCategory"][value="' + (d.itemCategory || 'Part') + '"]').prop('checked', true);

                    const editForm = $('#editItemForm');
                    const barcodeType = d.barcodeType || 'manual';
                    editForm.find(`input[name="barcodeType"][value="${barcodeType}"]`).prop('checked', true);
                    $('#edit_barcode').val(d.barcode || '').prop('readonly', barcodeType === 'generate');

                    // Show modal
                    $('#edit-item').modal('show');

                    // Variant preselect
                    $('#edit_variantDisplay').data('preselect') && 
                    $('#edit_variantDisplay').data('preselect')(d.variantId || '');
                    
                    if(d.modelType == 'Scooter'){
                        $('#editVehicleTypeDiv').css('display', 'none'); // hide using style attribute
                    } else {
                        $('#editVehicleTypeDiv').css('display', 'block'); // show using style attribute
                    }
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ========== Edit finance Validation & AJAX ==========
        $('#editItemForm').validate({
            ignore: ':hidden:not(#edit_variantId)',
            rules: {
                variantId: {
                    requiredHidden: true,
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
                parttypeId: {
                    required: true,
                },
                sparepartbrandId: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                modelType: {
                    required: true,
                },
                vehicleType: {
                    required: true,
                },
                purchesePrice: {
                    required: true,
                    number: true,
                },
                salesPrice: {
                    required: true,
                    number: true,
                },
                branchPrice: {
                    required: true,
                    number: true,
                },
                mrp: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                variantId: {
                    requiredHidden: "Please select variant",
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
                parttypeId: {
                    required: "Please select part type",
                },
                sparepartbrandId: {
                    required: "Please select spare part brand",
                },
                unit: {
                    required: "Please select unit",
                },
                modelType: {
                    required: "Please select model type",
                },
                vehicleType: {
                    required: "Please select vehicle type",
                },
                purchesePrice: {
                    required: "Please enter purchese price",
                    number: "Please enter only number",
                },
                salesPrice: {
                    required: "Please enter retail price",
                    number: "Please enter only number",
                },
                branchPrice: {
                    required: "Please enter branch price",
                    number: "Please enter only number",
                },
                mrp: {
                    required: "Please enter mrp",
                    number: "Please enter only number",
                },
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            // editItemForm errorPlacement replace karo
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                
                // Variant special case
                if (element.attr('name') === 'variantId') {
                    $('#edit-edit_variantId-error').removeClass('d-none').html(error.text());
                    return;
                }
                
                const target = $(`#edit-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    if (element.hasClass('select2-hidden-accessible')) element.next('.select2').after(error);
                    else error.insertAfter(element);
                }
            },

            // editItemForm unhighlight replace karo
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                if (el.name === 'variantId') {
                    $('#edit-edit_variantId-error').addClass('d-none').text('');
                    return;
                }
                $(`#edit-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                // ensure encrypted id present
                const enc = $('#edit_encrypted_id').val();
                if (!enc) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/main-branch/spare-part-item/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editItemSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-item').modal('hide');
                        $('#editItemForm')[0].reset();
                        $('#editItemForm').validate().resetForm();
                        $('#editItemForm .is-valid, #editItemForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Spare Part Item updated') || alert('Spare Part Item updated');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#edit-${(el.attr('id')||k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                        errSpan.insertAfter(el);
                                    }
                                }
                            });
                        } else {
                            window.toastr?.error('Error updating Spare Part Item') || alert('Error updating Spare Part Item');
                        }
                    },
                    complete: function() {
                        $('#editItemSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit item end

        $('#edit-item').on('hidden.bs.modal', function() {
            $('#edit_variantDisplay').data('reset') && $('#edit_variantDisplay').data('reset')();
            $('#editItemForm').validate().resetForm();
            $('#editItemForm')[0].reset();
            resetImagePreview('edit');
        });

        // ------------- DELETE -------------
        $('#itemTable').on('click', '.delete-item-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('main-branch/spare-part-item/delete') }}/" + enc;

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
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            table.ajax.reload(null, false);
                            toastr.success(res.success || 'Deleted');
                        },
                        error: function() {
                            toastr.error('Delete failed');
                        }
                    });
                }
            });
        });

    }); // end ready
</script>
@endpush