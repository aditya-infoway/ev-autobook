@extends('mainbranch.layouts.app')
@section('title', 'Variant Price')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Variant Price</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-Variant"><i class="ti ti-circle-plus me-1"></i>Add Variant Price</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="variantTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Variant Name</th>
                                <th>Model</th>
                                <th>Pru. Price (%)</th>
                                <th>Dealer Price (%)</th>
                                <th>Ex-showroom Price (%)</th>
                                <th>Insurance</th>
                                <th>Road Side Assistance (%)</th>
                                <th>RTO & Registration Charge (%)</th>
                                <th>Battery Ex-Warranty (3 + 2) (%)</th>
                                <th>Hypothecation Charge</th>
                                <th>HSRP Charge (%)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Add Variant Modal -->
<div class="modal fade" id="add-Variant">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Variant Price</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="addVariantForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="subsidy" id="add_subsidy">
                <div class="modal-body">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Select Model <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="modelsId" id="add_modelsId">
                                <option value="">Loading models...</option>
                            </select>
                            <div id="add-add_modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Variant Name <span class="text-danger">*</span></label>
                            <select id="add_variantId" name="variantId" class="form-select select2">
                                <option value="">Select Variant</option>
                            </select>
                            <div id="add-add_variantId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Pur. Price</label>
                                <input type="text" class="form-control" placeholder="Enter Pur. Price" name="purchasePrice" id="add_purchasePrice">
                                <div id="add-add_purchasePrice-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="purchasePriceTax" id="add_purchasePriceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Sub Dealer Price</label>
                                <input type="text" class="form-control" placeholder="Enter Dealer Price" name="dealerPrice" id="add_dealerPrice">
                                <div id="add-add_dealerPrice-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="dealerPriceTax" id="add_dealerPriceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Ex-showroom Price</label>
                                <input type="text" class="form-control" placeholder="Enter Ex-showroom Price" name="exShowroomPrice" id="add_exShowroomPrice">
                                <div id="add-add_exShowroomPrice-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="exShowroomPriceTax" id="add_exShowroomPriceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <!-- Insurance -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Insurance</label>
                                <input type="text" class="form-control" placeholder="Enter Insurance" name="insurance" id="add_insurance" value="0">
                                <div id="add-add_insurance-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Road Side Assistance</label>
                                <input type="text" class="form-control" placeholder="Enter Road Side Assistance" name="roadSideAssistance" id="add_roadSideAssistance" value="0">
                                <div id="add-add_roadSideAssistance-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="roadSideAssistanceTax" id="add_roadSideAAssistanceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18" selected>18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <!-- Ex-Warranty (2+3) -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Battery Ex-Warranty (3+2)</label>
                                <input type="text" class="form-control" placeholder="Enter Ex-Warranty (3 + 2)" name="exWarranty3_2" id="add_exWarranty3_2" value="0">
                                <div id="add-add_exWarranty3_2-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="exWarranty3_2Tax" id="add_exWarranty3_2Tax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <!-- Hypothecation Charge -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Hypothecation Charge</label>
                                <input type="text" class="form-control" placeholder="Enter Hypothecation Charge" name="hypothecationCharge" id="add_hypothecationCharge" value="0">
                                <div id="add-add_hypothecationCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">PDI</label>
                                <input type="text" class="form-control" placeholder="Enter PDI" name="pdi" id="add_pdi">
                                <div id="add-add_pdi-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="pdiTax" id="add_pdiTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">RTO & Registration Charge</label>
                                <input type="text" class="form-control" placeholder="Enter RTO & Registration Charge" name="RTORegistrationCharge" id="add_RTORegistrationCharge">
                                <div id="add-add_RTORegistrationCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="RTORegistrationChargeTax" id="add_RTORegistrationChargeTax">
                                    <option value="0">0%</option>
                                    <option value="11" selected>11%</option>
                                    <option value="11.5">11.5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">HSRP Charge</label>
                                <input type="text" class="form-control" placeholder="Enter HSRP Charge" name="hsrpCharge" id="add_hsrpCharge" value="0">
                                <div id="add-add_hsrpCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="hsrpChargeTax" id="add_hsrpChargeTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="my-3" style="border: 1px dashed #003399"></div>
                    <h3 class="mb-3">Accessories</h3>

                   <div class="row g-3 d-none d-sm-flex">
                        <div class="col-md-4">
                            <label class="form-label">Item Name</label>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Price</label>
                            </div>
                            <div class="tax-wrapper">
                               <label class="form-label">Tax</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total</label>
                        </div>
                    </div>

                    <div id="accessoriesRows">
                        <div class="row g-3 accessories-row mb-2">
                            <div class="col-md-4">
                                <select class="form-select sparepartitemId" name="sparepartitemId[]">
                                    <option value="">Select Item</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="flex-grow-1 me-2">
                                    <input type="text" class="form-control price" placeholder="Price" readonly>
                                </div>
                                <div class="tax-wrapper text-center">
                                <input type="text" class="form-control tax" placeholder="Tax" readonly>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="flex-grow-1 me-2">
                                    <input type="text" class="form-control total" placeholder="Total Price" readonly>
                                </div>
                                <div class="tax-wrapper text-center">
                                    <button type="button" class="btn btn-primary add-row"><i class="fa-solid fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Sales Price</label>
                            <input type="text" class="form-control" placeholder="Sales Price" name="salesPrice" id="add_salesPrice" value="0" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sales Price (Subsidy Less)</label>
                            <input type="text" class="form-control" placeholder="Sales Price" name="salesPriceSubsidyLess" id="add_salesPriceSubsidyLess" value="0" readonly>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addVariantSubmit">Add Variant Price</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Variant Modal -->
<div class="modal fade" id="edit-Variant">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Edit Variant</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="editVariantForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <input type="hidden" name="subsidy" id="edit_subsidy">
                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Select Model <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="modelsId" id="edit_modelsId" disabled>
                                <option value="">Loading models...</option>
                            </select>
                            <div id="edit-modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Variant <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Variant" name="variantName" id="edit_variantName" disabled>
                            <div id="edit-variantName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Pur. Price</label>
                                <input type="text" class="form-control" name="purchasePrice" id="edit_purchasePrice">
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="purchasePriceTax" id="edit_purchasePriceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Sub Dealer Price</label>
                                <input type="text" class="form-control" name="dealerPrice" id="edit_dealerPrice">
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="dealerPriceTax" id="edit_dealerPriceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Ex-showroom Price</label>
                                <input type="text" class="form-control" placeholder="Enter Ex-showroom Price" name="exShowroomPrice" id="edit_exShowroomPrice">
                                <div id="add-edit_exShowroomPrice-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="exShowroomPriceTax" id="edit_exShowroomPriceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                         <!-- Insurance -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Insurance</label>
                                <input type="text" class="form-control" placeholder="Enter Insurance" name="insurance" id="edit_insurance" value="0">
                                <div id="edit-edit_insurance-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Road Side Assistance</label>
                                <input type="text" class="form-control" placeholder="Enter Road Side Assistance" name="roadSideAssistance" id="edit_roadSideAssistance" value="0">
                                <div id="edit-edit_roadSideAssistance-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="roadSideAssistanceTax" id="edit_roadSideAAssistanceTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18" selected>18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <!-- Ex-Warranty (2+3) -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Battery Ex-Warranty (3+2)</label>
                                <input type="text" class="form-control" placeholder="Enter Ex-Warranty (3 + 2)" name="exWarranty3_2" id="edit_exWarranty3_2" value="0">
                                <div id="edit-edit_exWarranty3_2-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="exWarranty3_2Tax" id="edit_exWarranty3_2Tax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                                <div id="edit-edit_exWarranty3_2Tax-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <!-- Hypothecation Charge -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Hypothecation Charge</label>
                                <input type="text" class="form-control" placeholder="Enter Hypothecation Charge" name="hypothecationCharge" id="edit_hypothecationCharge" value="0">
                                <div id="edit-edit_hypothecationCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <!-- PDI -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">PDI</label>
                                <input type="text" class="form-control" placeholder="Enter PDI" name="pdi" id="edit_pdi" value="0">
                                <div id="edit-edit_pdi-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="pdiTax" id="edit_pdiTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                                <div id="edit-edit_pdiTax-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <!-- RTO & Registration -->
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">RTO & Registration Charge</label>
                                <input type="text" class="form-control" placeholder="Enter RTO & Registration Charge" name="RTORegistrationCharge" id="edit_RTORegistrationCharge" value="0">
                                <div id="edit-edit_RTORegistrationCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="RTORegistrationChargeTax" id="edit_RTORegistrationChargeTax">
                                    <option value="0">0%</option>
                                    <option value="11">11%</option>
                                    <option value="11.5">11.5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                </select>
                                <div id="edit-edit_RTORegistrationChargeTax-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">HSRP Charge</label>
                                <input type="text" class="form-control" placeholder="Enter HSRP Charge" name="hsrpCharge" id="edit_hsrpCharge" value="0">
                                <div id="edit-edit_hsrpCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="hsrpChargeTax" id="edit_hsrpChargeTax">
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                                <div id="edit-edit_hsrpChargeTax-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                    </div>

                    <div class="my-3" style="border: 1px dashed #003399"></div>
                    <h3 class="mb-1">Accessories</h3>

                    <div class="row d-none d-sm-flex">
                        <div class="col-md-4"><label class="form-label">Item Name</label></div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2"><label class="form-label">Price</label></div>
                            <div class="tax-wrapper"><label class="form-label">Tax</label></div>
                        </div>
                        <div class="col-md-4"><label class="form-label">Total</label></div>
                    </div>

                    <div id="edit_accessoriesRows">
                        <!-- Rows will be injected dynamically -->
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Sales Price</label>
                            <input type="text" class="form-control" placeholder="Sales Price" name="salesPrice" id="edit_salesPrice" value="0" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sales Price (Subsidy Less)</label>
                            <input type="text" class="form-control" placeholder="Sales Price" name="salesPriceSubsidyLess" id="edit_salesPriceSubsidyLess" value="0" readonly>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editVariantSubmit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- jQuery Validate CDN -->
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {
    // setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // fetch modal list once and populate selects
    let MODELS_OPTIONS = []; // array of {id, modelName}
    function loadCategories() {
        return $.getJSON("{{ route('main-branch.model.list') }}")
            .done(function(list){
                MODELS_OPTIONS = list || [];
                const addSel = $('#add_modelsId');
                const editSel = $('#edit_modelsId');
                addSel.empty().append('<option value="">Select Model</option>');
                editSel.empty().append('<option value="">Select Model </option>');
                MODELS_OPTIONS.forEach(function(m){
                    const opt = `<option value="${m.id}">${m.modelName}</option>`;
                    addSel.append(opt);
                    editSel.append(opt);
                });
            }).fail(function(){
                toastr.error('Failed to load model');
            });
    }

    // call once on page load
    loadCategories();

    // When country changes -> load model
    $('#add_modelsId').on('change', function() {

        const modelsId = $(this).val();

        // Reset state and city selectors
        $('#add_variantId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!modelsId) {
            $('#add_variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('main-branch.variant-price.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function(variant) {
            let html = '<option value="">Select Variant</option>';
            variant.forEach(function(v) {
                html += `<option value="${v.id}" data-purchasePrice="${v.purchasePrice}" data-purchasePriceTax="${v.purchasePriceTax}" data-subsidy="${v.subsidy}">${v.variantName}</option>`;
            });
            $('#add_variantId').html(html).trigger('change.select2');

        }).fail(function() {
            console.error("Failed to load variant.");
            $('#add_variantId').html('<option value="">Select variant</option>').trigger('change.select2');
        });
    });

    // Store accessories items globally
    let ACCESSORY_ITEMS = [];
    let EDIT_ACCESSORY_ITEMS = [];


    // Load accessories when model changes
    $('#add_variantId').on('change', function () {
        const variantId = $(this).val();

        // Selected option se subsidy lo
        const subsidy = $(this).find(':selected').data('subsidy') || 0;

        // Hidden input me set karo
        $('#add_subsidy').val(subsidy);

        if (!variantId) return;

        $.get("{{ route('main-branch.spare-part-item.list') }}?category=Accessories&variantId=" + variantId, function (data) {
            ACCESSORY_ITEMS = data;
            populateAllAccessorySelects();
        });
    });

    function populateAllAccessorySelects() {
        let options = '<option value="">Select Item</option>';

        ACCESSORY_ITEMS.forEach(function (item) {

            options += `
                <option value="${item.id}" 
                    data-price="${item.salesPrice}"
                    data-tax="${item.taxSlab}">
                    ${item.itemName}
                </option>`;
        });

        $('.sparepartitemId').each(function () {
            const currentVal = $(this).val();   // store selected value

            $(this).html(options);              // rebuild options

            if (currentVal) {                   // restore old value
                $(this).val(currentVal);
            }
        });
    }


    // Prevent duplicate accessory selection
    $(document).on('change', '.sparepartitemId', function () {
        const selectedVal = $(this).val();
        const currentSelect = $(this);

        if (!selectedVal) return;

        let isDuplicate = false;

        // check all other selects
        $('.sparepartitemId').not(currentSelect).each(function () {
            if ($(this).val() == selectedVal) {
                isDuplicate = true;
                return false; // break loop
            }
        });

        // if same item selected
        if (isDuplicate) {
            window.toastr?.error('This item is already selected. Please choose another.');

            // reset current selection
            currentSelect.val('').trigger('change.select2');

            // clear values
            const row = currentSelect.closest('.accessories-row');
            row.find('.price').val('');
            row.find('.tax').val('');
            row.find('.total').val('');

            return;
        }

        // ---- NORMAL PRICE/TAX/TOTAL CALCULATION ----
        const option = currentSelect.find(':selected');
        const price = parseFloat(option.data('price')) || 0;
        const tax = parseFloat(option.data('tax')) || 0;

        const taxAmount = (price * tax) / 100;
        const total = price + taxAmount;

        const row = currentSelect.closest('.accessories-row');

        row.find('.price').val(price.toFixed(2));
        row.find('.tax').val(tax + '%');
        row.find('.total').val(total.toFixed(2));

        calculateAddSalesPrice();
    });

    // Add new row
    $(document).on('click', '.add-row', function () {
        const newRow = `
        <div class="row g-3 accessories-row mb-2">
            <div class="col-md-4">
                <select class="form-select sparepartitemId" name="sparepartitemId[]">
                    <option value="">Select Item</option>
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <div class="flex-grow-1 me-2">
                    <input type="text" class="form-control price" placeholder="Price" readonly>
                </div>
                <div class="tax-wrapper text-center">
                <input type="text" class="form-control tax" placeholder="Tax" readonly>
                </div>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <div class="flex-grow-1 me-2">
                    <input type="text" class="form-control total" placeholder="Total Price" readonly>
                </div>
                <div class="tax-wrapper text-center">
                    <button type="button" class="btn btn-secondary remove-row">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                </div>
            </div>
        </div>`;

        $('#accessoriesRows').append(newRow);

        populateAllAccessorySelects();
        $('.select2').select2();
    });

    // Remove row
    $(document).on('click', '.remove-row', function () {
        $(this).closest('.accessories-row').remove();
        calculateAddSalesPrice();
    });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#variantTable')) {
        $('#variantTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable initialization
    window.table = $('#variantTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('main-branch.variant-price.data') }}",
            type: 'GET',
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div class="edit-delete-action">
                            <a class="me-2 p-2 edit-varaint-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-Variant">
                                <i data-feather="edit"></i>
                            </a>
                        </div>`;
                }
            },
            { data: 'variantName', name: 'variantName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'purchasePrice', name: 'purchasePrice' },
            { data: 'dealerPrice', name: 'dealerPrice' },
            { data: 'exShowroomPrice', name: 'exShowroomPrice' },
            { data: 'insurance', name: 'insurance' },
            { data: 'roadSideAssistance', name: 'roadSideAssistance' },
            { data: 'RTORegistrationCharge', name: 'RTORegistrationCharge' },
            { data: 'exWarranty3_2', name: 'exWarranty3_2' },
            { data: 'hypothecationCharge', name: 'hypothecationCharge' },
            { data: 'hsrpCharge', name: 'hsrpCharge' },
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

    // Custom validator: positiveNumber (allow decimal and commas)
    $.validator.addMethod('positiveNumber', function(value, element) {
        if (!value) return true; // optional unless required:true
        value = value.toString().replace(/,/g, '').trim();
        return this.optional(element) || (!isNaN(value) && parseFloat(value) >= 0);
    }, 'Please enter a valid number.');

    // helper for checking Add GST state
    function isAddWithoutGST() {
        return $('#withoutGST').is(':checked');
    }
    // helper for edit GST
    function isEditWithoutGST() {
        return $('#edit_withoutGST').is(':checked');
    }

    // Numeric input filter for add/edit
    $('#addVariantForm, #editVariantForm').on('input', 'input', function(){
        const name = $(this).attr('name') || '';
        if (/price|charge|insurance|warranty|assistance|other|hypothecation|mattin|footrest/i.test(name)) {
            this.value = this.value.replace(/[^\d\.,]/g, '');
        }
    });

    // ============ Edit button - load existing data ============
    $('#variantTable').on('click', '.edit-varaint-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/variant/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // map fields safely
            $('#edit_variantName').val(d.variantName || '');
            $('#edit_insurance').val(d.insurance || '0');
            $('#edit_hypothecationCharge').val(d.hypothecationCharge || '0');
            $('#edit_subsidy').val(d.subsidy || '0');
            $('#edit_modelsId').val(d.modelsId || '').trigger('change');

            // ---------- PRICE / CHARGE FIELDS ----------
            const set = (field, tax = null) => {
                $(`#edit_${field}`).val(d[field] ?? '');
                if (tax) $(`#edit_${tax}`).val(d[tax] ?? '');
            };

            set('purchasePrice', 'purchasePriceTax');
            set('dealerPrice', 'dealerPriceTax');
            set('exShowroomPrice', 'exShowroomPriceTax');
            set('roadSideAssistance', 'roadSideAssistanceTax');
            set('RTORegistrationCharge', 'RTORegistrationChargeTax');
            set('pdi', 'pdiTax');
            set('exWarranty3_2', 'exWarranty3_2Tax');
            set('hsrpCharge', 'hsrpChargeTax');

            // ---------- LOAD ACCESSORIES INTO EDIT MODAL ----------
            $('#edit_accessoriesRows').html('');

            $.get("{{ route('main-branch.spare-part-item.list') }}?category=Accessories&variantId=" + d.id, function (items) {

                EDIT_ACCESSORY_ITEMS = items;

                let options = '<option value="">Select Item</option>';
                items.forEach(function (it) {
                    options += `
                        <option value="${it.id}"
                            data-price="${it.salesPrice}"
                            data-tax="${it.taxSlab}">
                            ${it.itemName}
                        </option>
                    `;
                });

                // ✅ If NO saved data – add one blank row
                if (!res.variantdetails || res.variantdetails.length === 0) {

                    let emptyRow = `
                    <div class="row accessories-row mb-2">
                        <div class="col-md-4 mb-2">
                            <select class="form-select editAccessoriesitemId" name="editAccessoriesitemId[]">
                                ${options}
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-center mb-2">
                            <div class="flex-grow-1 me-2">
                                <input type="text" class="form-control price" placeholder="Price" readonly>
                            </div>
                            <div class="tax-wrapper text-center">
                                <input type="text" class="form-control tax" placeholder="Tax" readonly>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center mb-2">
                            <div class="flex-grow-1 me-2">
                                <input type="text" class="form-control total" placeholder="Total" readonly>
                            </div>
                            <div class="tax-wrapper text-center">
                                <button type="button" class="btn btn-primary add-row-edit">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>`;

                    $('#edit_accessoriesRows').append(emptyRow);

                } else {
                    // ✅ If data exists – load saved rows
                    res.variantdetails.forEach(function (det, index) {

                        let isFirstRow = (index === 0);

                        let row = `
                        <div class="row accessories-row mb-2">
                            <div class="col-md-4 mb-2">
                                <select class="form-select editAccessoriesitemId" name="editAccessoriesitemId[]">
                                    ${options}
                                </select>
                            </div>

                            <div class="col-md-4 d-flex align-items-center mb-2">
                                <div class="flex-grow-1 me-2">
                                    <input type="text" class="form-control price" readonly>
                                </div>
                                <div class="tax-wrapper text-center">
                                    <input type="text" class="form-control tax" readonly>
                                </div>
                            </div>

                            <div class="col-md-4 d-flex align-items-center mb-2">
                                <div class="flex-grow-1 me-2">
                                    <input type="text" class="form-control total" readonly>
                                </div>
                                <div class="tax-wrapper text-center">
                                    ${
                                        isFirstRow
                                            ? `<button type="button" class="btn btn-primary add-row-edit">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>`
                                            : `<button type="button" class="btn btn-secondary remove-row-edit">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>`
                                    }
                                </div>
                            </div>
                        </div>`;

                        $('#edit_accessoriesRows').append(row);

                        let lastRow = $('#edit_accessoriesRows .accessories-row:last');
                        lastRow.find('.editAccessoriesitemId').val(det.sparepartitemId).trigger('change');

                        const optionSelected = lastRow.find(':selected');
                        const price = parseFloat(optionSelected.data('price')) || 0;
                        const tax = parseFloat(optionSelected.data('tax')) || 0;

                        const taxAmount = (price * tax) / 100;
                        const total = price + taxAmount;

                        lastRow.find('.price').val(price.toFixed(2));
                        lastRow.find('.tax').val(tax + '%');
                        lastRow.find('.total').val(total.toFixed(2));
                    });
                }

                calculateEditSalesPrice();
            });

            // Final UI show
            calculateEditSalesPrice();
            $('#edit-Variant').modal('show');

        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

     function editPopulateAllAccessorySelects() {
        let options = '<option value="">Select Item</option>';

        EDIT_ACCESSORY_ITEMS.forEach(function (item) {
            options += `
                <option value="${item.id}" 
                    data-price="${item.salesPrice}"
                    data-tax="${item.taxSlab}">
                    ${item.itemName}
                </option>`;
        });

        $('.editAccessoriesitemId').each(function () {
            const currentVal = $(this).val();   // store selected value

            $(this).html(options);              // rebuild options

            if (currentVal) {                   // restore old value
                $(this).val(currentVal);
            }
        });
    }

    // Add new row
    $(document).on('click', '.add-row-edit', function () {
        const newRow = `
        <div class="row g-3 accessories-row mb-2">
            <div class="col-md-4">
                <select class="form-select editAccessoriesitemId" name="editAccessoriesitemId[]">
                    <option value="">Select Item</option>
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <div class="flex-grow-1 me-2">
                    <input type="text" class="form-control price" placeholder="Price" readonly>
                </div>
                <div class="tax-wrapper text-center">
                <input type="text" class="form-control tax" placeholder="Tax" readonly>
                </div>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <div class="flex-grow-1 me-2">
                    <input type="text" class="form-control total" placeholder="Total Price" readonly>
                </div>
                <div class="tax-wrapper text-center">
                    <button type="button" class="btn btn-secondary remove-row-edit">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                </div>
            </div>
        </div>`;

        $('#edit_accessoriesRows').append(newRow);

        editPopulateAllAccessorySelects();
        $('.select2').select2();
    });

    // Prevent duplicate accessory selection
    $(document).on('change', '.editAccessoriesitemId', function () {
        const selectedVal = $(this).val();
        const currentSelect = $(this);

        if (!selectedVal) return;

        let isDuplicate = false;

        // check all other selects
        $('.editAccessoriesitemId').not(currentSelect).each(function () {
            if ($(this).val() == selectedVal) {
                isDuplicate = true;
                return false; // break loop
            }
        });

        // if same item selected
        if (isDuplicate) {
            window.toastr?.error('This item is already selected. Please choose another.');

            // reset current selection
            currentSelect.val('').trigger('change.select2');

            // clear values
            const row = currentSelect.closest('.accessories-row');
            row.find('.price').val('');
            row.find('.tax').val('');
            row.find('.total').val('');

            return;
        }

        // ---- NORMAL PRICE/TAX/TOTAL CALCULATION ----
        const option = currentSelect.find(':selected');
        const price = parseFloat(option.data('price')) || 0;
        const tax = parseFloat(option.data('tax')) || 0;

        const taxAmount = (price * tax) / 100;
        const total = price + taxAmount;

        const row = currentSelect.closest('.accessories-row');

        row.find('.price').val(price.toFixed(2));
        row.find('.tax').val(tax + '%');
        row.find('.total').val(total.toFixed(2));

        calculateEditSalesPrice();
    });

    // Remove row
    $(document).on('click', '.remove-row-edit', function () {
        $(this).closest('.accessories-row').remove();
        calculateEditSalesPrice();
    });

    // NEW: Calculation logic for Add Modal
    function calculateAddSalesPrice() {

        let total = 0;

        // ---- WITH TAX ----
        const fieldsWithTax = [
            { base: '#add_exShowroomPrice', tax: '#add_exShowroomPriceTax' },
            { base: '#add_roadSideAssistance', tax: '#add_roadSideAAssistanceTax' },
            { base: '#add_RTORegistrationCharge', tax: '#add_RTORegistrationChargeTax' },
            { base: '#add_pdi', tax: '#add_pdiTax' },
            { base: '#add_exWarranty3_2', tax: '#add_exWarranty3_2Tax' },
            { base: '#add_hsrpCharge', tax: '#add_hsrpChargeTax' },
        ];

        fieldsWithTax.forEach(field => {
            let baseValue = parseFloat($(field.base).val().replace(/,/g, '')) || 0;
            let taxRate = parseFloat($(field.tax).val()) || 0;

            let taxAmount = baseValue * (taxRate / 100);
            total += baseValue + taxAmount;
        });

        // ---- WITHOUT TAX ----
        const fieldsWithoutTax = [
            '#add_insurance',
            '#add_hypothecationCharge'
        ];

        fieldsWithoutTax.forEach(selector => {
            let value = parseFloat($(selector).val().replace(/,/g, '')) || 0;
            total += value;
        });

        // ---- ACCESSORIES ----
        $('#accessoriesRows .total').each(function () {
            total += parseFloat($(this).val()) || 0;
        });

        let subsidy = $('#add_subsidy').val();

        totalSubsidy = total - subsidy;

        $('#add_salesPrice').val(total.toFixed(2));
        $('#add_salesPriceSubsidyLess').val(totalSubsidy.toFixed(2));
    }

    // NEW: Calculation logic for Edit Modal
    function calculateEditSalesPrice() {

        let total = 0;

        // ---- WITH TAX ----
        const fieldsWithTax = [
            { base: '#edit_exShowroomPrice', tax: '#edit_exShowroomPriceTax' },
            { base: '#edit_roadSideAssistance', tax: '#edit_roadSideAAssistanceTax' },
            { base: '#edit_RTORegistrationCharge', tax: '#edit_RTORegistrationChargeTax' },
            { base: '#edit_pdi', tax: '#edit_pdiTax' },
            { base: '#edit_exWarranty3_2', tax: '#edit_exWarranty3_2Tax' },
            { base: '#edit_hsrpCharge', tax: '#edit_hsrpChargeTax' },
        ];

        fieldsWithTax.forEach(field => {
            let baseValue = parseFloat($(field.base).val().replace(/,/g, '')) || 0;
            let taxRate = parseFloat($(field.tax).val()) || 0;

            let taxAmount = baseValue * (taxRate / 100);
            total += baseValue + taxAmount;
        });

        // ---- WITHOUT TAX ----
        const fieldsWithoutTax = [
            '#edit_insurance',
            '#edit_hypothecationCharge'
        ];

        fieldsWithoutTax.forEach(selector => {
            let value = parseFloat($(selector).val().replace(/,/g, '')) || 0;
            total += value;
        });

        // ---- ACCESSORIES ----
        $('#edit_accessoriesRows .total').each(function () {
            total += parseFloat($(this).val()) || 0;
        });

        let subsidy = $('#edit_subsidy').val();

        totalSubsidy = total - subsidy;

        $('#edit_salesPrice').val(total.toFixed(2));
        $('#edit_salesPriceSubsidyLess').val(totalSubsidy.toFixed(2));
    }

    // Attach listeners for Add Modal
    $('#add-Variant').on('input change', 'input[type="text"], select, input[type="radio"]', function() {
        calculateAddSalesPrice();
    });

    // Attach listeners for Edit Modal
    $('#edit-Variant').on('input change', 'input[type="text"], select, input[type="radio"]', function() {
        calculateEditSalesPrice();
    });

    // Initial calculation on modal show (for add, defaults to 0)
    $('#add-Variant').on('shown.bs.modal', function() {
        calculateAddSalesPrice();
    });

    $.validator.addMethod("greaterThanOrEqual", function (value, element, param) {
        var target = $(param).val();

        if (this.optional(element)) return true;
        if (target === "") return true;

        return parseFloat(value) >= parseFloat(target);
    }, "Ex-showroom price must be equal to or greater than Purchase price");


     // Add Variant validation
    $('#addVariantForm').validate({
        rules: {
            variantId: { required: true },
            modelsId: { required: true },

            // Required numeric fields
            purchasePrice: { required: true, positiveNumber: true, },
            dealerPrice: { required: true, positiveNumber: true, },
            exShowroomPrice: { required: true, positiveNumber: true, greaterThanOrEqual: "#add_purchasePrice" },
            insurance: { required: true, positiveNumber: true },
            RTORegistrationCharge: { required: true, positiveNumber: true },
            pdi: { required: true, positiveNumber: true },
            exWarranty3_2: { required: true, positiveNumber: true },
            hypothecationCharge: { required: true, positiveNumber: true },
            roadSideAssistance: { required: true, positiveNumber: true },
            hsrpCharge: { required: true, positiveNumber: true },
            },
        messages: {
            variantId: { required: "Please select variant" },
            modelsId: { required: "Please select a model" },
            exShowroomPrice: { required: "Please enter ex-showroom price" },
            purchasePrice: { required: "Please enter pru. price" },
            dealerPrice: { required: "Please enter dealer price" },
            insurance: { required: "Please enter insurance" },
            RTORegistrationCharge: { required: "Please enter RTO & Registration Charge" },
            pdi: { required: "Please enter PDI" },
            exWarranty3_2: { required: "Please enter Ex-Warranty (3 + 2)" },
            hypothecationCharge: { required: "Please enter Hypothecation Charge" },
            roadSideAssistance: { required: "Please enter Road Side Assistance" },
            hsrpCharge: { required: "Please enter HSRP Charge" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',

        highlight: function(element) {
            if (element.tagName.toLowerCase() === 'input') {
                $(element).addClass('is-invalid').removeClass('is-valid');
            }
        },

        unhighlight: function(element) {
            if (element.tagName.toLowerCase() === 'input') {
                $(element).removeClass('is-invalid').addClass('is-valid');
            }
        },

        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);

            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            // sanitize numeric inputs (remove commas)
            $(form).find('input').each(function(){
                const name = $(this).attr('name') || '';
                if (/price|charge|insurance|warranty|assistance|other|hypothecation|mattin|footrest/i.test(name)) {
                    this.value = this.value.toString().replace(/,/g, '').trim();
                }
            });

            const fd = new FormData(form);

            $.ajax({
                url: "{{ route('main-branch.variant-price.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addVariantSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-Variant').modal('hide');
                    form.reset();
                    $('#addVariantForm').validate().resetForm();
                    $('#addVariantForm .is-valid, #addVariantForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Variant added') || alert('Variant added'); }

                    // Reload full page
                    setTimeout(function () {
                        location.reload();
                    }, 800);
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
                        window.toastr?.error('Error adding variant') || alert('Error adding variant');
                    }
                },
                complete: function(){ $('#addVariantSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add validate end

     // ========== Edit Variant Validation & AJAX ==========
    $('#editVariantForm').validate({
        rules: {
            variantName: { required: true, minlength: 2 },
            modelsId: { required: true },

            // Required numeric fields
            purchasePrice: { required: true, positiveNumber: true },
            dealerPrice: { required: true, positiveNumber: true },
            exShowroomPrice: { required: true, positiveNumber: true, greaterThanOrEqual: "#edit_purchasePrice" },
            insurance: { required: true, positiveNumber: true },
            roadSideAssistance: { required: true, positiveNumber: true },
            RTORegistrationCharge: { required: true, positiveNumber: true },
            pdi: { required: true, positiveNumber: true },
            exWarranty3_2: { required: true, positiveNumber: true },
            hypothecationCharge: { required: true, positiveNumber: true },
            hsrpCharge: { required: true, positiveNumber: true },
        },
        messages: {
            variantName: { required: "Please enter variant name", minlength: "At least 2 characters" },
            modelsId: { required: "Please select a model" },
            exShowroomPrice: { required: "Please enter ex-showroom price" },
            purchasePrice: { required: "Please enter pru. price" },
            dealerPrice: { required: "Please enter dealer price" },
            insurance: { required: "Please enter insurance" },
            roadSideAssistance: { required: "Please enter Road Side Assistance" },
            RTORegistrationCharge: { required: "Please enter RTO & Registration Charge" },
            pdi: { required: "Please enter PDI" },
            exWarranty3_2: { required: "Please enter Ex-Warranty (3 + 2)" },
            hypothecationCharge: { required: "Please enter Hypothecation Charge" },
            hsrpCharge: { required: "Please enter HSRP Charge" },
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
                if (element.hasClass('select2-hidden-accessible')) {
                    element.next('.select2').after(error);
                } else {
                    error.insertAfter(element);
                }
            }
        },

        highlight: function(el) {
            if (el.tagName.toLowerCase() === 'input') {
                $(el).addClass('is-invalid').removeClass('is-valid');
            }
        },

        unhighlight: function(el) {
            if (el.tagName.toLowerCase() === 'input') {
                $(el).removeClass('is-invalid').addClass('is-valid');
            }

            let id = el.id || el.name || '';
            id = id.replace(/\[\]$/g, '').replace(/[^a-zA-Z0-9\-_]/g, '');
            $(`#edit-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();
            // sanitize numeric inputs
            $(form).find('input').each(function(){
                const name = $(this).attr('name') || '';
                if (/price|charge|insurance|warranty|assistance|other|hypothecation|mattin|footrest/i.test(name)) {
                    this.value = this.value.toString().replace(/,/g, '').trim();
                }
            });

            const fd = new FormData(form);
            fd.set('status', $('#edit_status').is(':checked') ? 1 : 0);

            // ensure encrypted id present
            const enc = $('#edit_encrypted_id').val();
            if (!enc) {
                window.toastr?.error('Invalid record') || alert('Invalid record');
                return;
            }

            $.ajax({
                url: `/main-branch/variant-price/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editVariantSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-Variant').modal('hide');
                    $('#editVariantForm')[0].reset();
                    $('#editVariantForm').validate().resetForm();
                    $('#editVariantForm .is-valid, #editVariantForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Variant updated') || alert('Variant updated'); }

                    // Reload full page
                    setTimeout(function () {
                        location.reload();
                    }, 800);
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#edit-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error updating variant') || alert('Error updating variant');
                    }
                },
                complete: function(){ $('#editVariantSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit validate end

});
</script>
@endpush
