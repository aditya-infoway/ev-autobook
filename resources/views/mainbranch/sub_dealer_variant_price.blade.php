@extends('mainbranch.layouts.app')
@section('title', 'Sub Dealer Variant Price')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Sub Dealer Variant Price</div>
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
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Sub Dealer Purchase Price (%)</th>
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
                    <h4>Add Sub Dealer Variant Price</h4>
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
                            <label class="form-label">Select Variant <span class="text-danger">*</span></label>
                            <select id="add_variantId" name="variantId" class="form-select select2">
                                <option value="">Select Variant</option>
                            </select>
                            <div id="add-add_variantId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Sub Dealer Purchase Price</label>
                                <input type="text" class="form-control" placeholder="Enter Sub Dealer Purchase Price" name="exShowroomPrice" id="add_exShowroomPrice">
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

                    <div class="row g-3">
                        <div class="col-md-4 mt-4">
                            <label class="form-label">Sales Price</label>
                            <input type="text" class="form-control" placeholder="Sales Price" name="salesPrice" id="add_salesPrice" value="0" readonly>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addVariantSubmit">Add Sub Dealer Variant Price</button>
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
                <div class="page-title"><h4>Edit Sub Dealer Variant Price</h4></div>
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
                            <label class="form-label">Select Variant <span class="text-danger">*</span></label>
                            <select id="edit_variantId" name="variantId" class="form-select select2" disabled>
                                <option value="">Select Variant</option>
                            </select>
                            <div id="edit-edit_variantId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Sub Dealer Purchase Price</label>
                                <input type="text" class="form-control" placeholder="Enter Sub Dealer Purchase Price" name="exShowroomPrice" id="edit_exShowroomPrice">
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
                            <div id="edit-edit_exShowroomPrice-error" class="invalid-feedback d-none"></div>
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

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">PDI</label>
                                <input type="text" class="form-control" placeholder="Enter PDI" name="pdi" id="edit_pdi">
                                <div id="add-edit_pdi-error" class="invalid-feedback d-none"></div>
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
                            </div>
                            <div id="edit-edit_pdi-error" class="invalid-feedback d-none"></div>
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
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-4 mt-3">
                            <label class="form-label">Sales Price</label>
                            <input type="text" class="form-control" placeholder="Sales Price" name="salesPrice" id="edit_salesPrice" value="0" readonly>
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

<!-- Add History (Plus) Modal -->
<div class="modal fade" id="add-variant-history">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Update Price (with History)</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="historyVariantForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="history_encrypted_id">
                <div class="modal-body">
                    <div id="history_general_error" class="alert alert-danger d-none"></div>
                    <div class="row g-3">

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Sub Dealer Purchase Price</label>
                                <input type="text" class="form-control" name="exShowroomPrice" id="history_exShowroomPrice">
                                <div id="history-history_exShowroomPrice-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="exShowroomPriceTax" id="history_exShowroomPriceTax">
                                    <option value="0">0%</option><option value="5">5%</option>
                                    <option value="12">12%</option><option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Insurance</label>
                            <input type="text" class="form-control" name="insurance" id="history_insurance">
                            <div id="history-history_insurance-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Road Side Assistance</label>
                                <input type="text" class="form-control" name="roadSideAssistance" id="history_roadSideAssistance">
                                <div id="history-history_roadSideAssistance-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="roadSideAssistanceTax" id="history_roadSideAssistanceTax">
                                    <option value="0">0%</option><option value="5">5%</option>
                                    <option value="12">12%</option><option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">Battery Ex-Warranty (3+2)</label>
                                <input type="text" class="form-control" name="exWarranty3_2" id="history_exWarranty3_2">
                                <div id="history-history_exWarranty3_2-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="exWarranty3_2Tax" id="history_exWarranty3_2Tax">
                                    <option value="0">0%</option><option value="5">5%</option>
                                    <option value="12">12%</option><option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Hypothecation Charge</label>
                            <input type="text" class="form-control" name="hypothecationCharge" id="history_hypothecationCharge">
                            <div id="history-history_hypothecationCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">PDI</label>
                                <input type="text" class="form-control" name="pdi" id="history_pdi">
                                <div id="history-history_pdi-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="pdiTax" id="history_pdiTax">
                                    <option value="0">0%</option><option value="5">5%</option>
                                    <option value="12">12%</option><option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">RTO & Registration Charge</label>
                                <input type="text" class="form-control" name="RTORegistrationCharge" id="history_RTORegistrationCharge">
                                <div id="history-history_RTORegistrationCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="RTORegistrationChargeTax" id="history_RTORegistrationChargeTax">
                                    <option value="0">0%</option><option value="11">11%</option>
                                    <option value="11.5">11.5%</option><option value="12">12%</option>
                                    <option value="18">18%</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <label class="form-label">HSRP Charge</label>
                                <input type="text" class="form-control" name="hsrpCharge" id="history_hsrpCharge">
                                <div id="history-history_hsrpCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="tax-wrapper text-center">
                                <label class="form-label">Tax</label>
                                <select class="form-select" style="width:80px;" name="hsrpChargeTax" id="history_hsrpChargeTax">
                                    <option value="0">0%</option><option value="5">5%</option>
                                    <option value="12">12%</option><option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4 mt-3">
                            <label class="form-label">Sales Price</label>
                            <input type="text" class="form-control" name="salesPrice" id="history_salesPrice" readonly>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="historyVariantSubmit">Save & Update Price</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View History Modal -->
<div class="modal fade" id="view-variant-history">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Price History</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="viewHistoryTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Sub Dealer Purchase Price</th>
                                <th>Insurance</th>
                                <th>Road Side Assistance</th>
                                <th>RTO & Registration Charge</th>
                                <th>Battery Ex-Warranty (3+2)</th>
                                <th>Hypothecation Charge</th>
                                <th>HSRP Charge</th>
                                <th>PDI</th>
                                <th>Sales Price</th>
                            </tr>
                        </thead>
                        <tbody id="viewHistoryTableBody">
                            <tr><td colspan="11" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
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

    let historyOriginalData = {};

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
            url: "{{ route('main-branch.variant.list') }}?modelsId=" + modelsId,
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

    // When model changes in EDIT modal -> load variant list
    $('#edit_modelsId').on('change', function () {
        const modelsId = $(this).val();
        const preselectVariantId = $(this).data('preselect-variant'); // used only when called programmatically

        $('#edit_variantId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!modelsId) {
            $('#edit_variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('main-branch.variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function (variant) {
            let html = '<option value="">Select Variant</option>';
            variant.forEach(function (v) {
                html += `<option value="${v.id}" data-purchasePrice="${v.purchasePrice}" data-purchasePriceTax="${v.purchasePriceTax}" data-subsidy="${v.subsidy}">${v.variantName}</option>`;
            });
            $('#edit_variantId').html(html);

            // agar edit button se preselect value bheji gayi hai to set karo
            if (preselectVariantId) {
                $('#edit_variantId').val(preselectVariantId);
            }
            $('#edit_variantId').trigger('change.select2');

        }).fail(function () {
            $('#edit_variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
        });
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
            url: "{{ route('main-branch.sub-dealer-variant-price.data') }}",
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
                            <a class="me-2 p-2 history-varaint-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#add-variant-history">
                                <i data-feather="plus"></i>
                            </a>
                            <a class="me-2 p-2 view-history-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#view-variant-history">
                                <i data-feather="eye"></i>
                            </a>
                        </div>`;
                }
            },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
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

        $.get(`/main-branch/sub-dealer-variant-price/edit/${enc}`)
        .done(function (res) {
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            $('#edit_insurance').val(d.insurance || '0');
            $('#edit_hypothecationCharge').val(d.hypothecationCharge || '0');

            // ---------- PRICE / CHARGE FIELDS ----------
            const set = (field, tax = null) => {
                $(`#edit_${field}`).val(d[field] ?? '');
                if (tax) $(`#edit_${tax}`).val(d[tax] ?? '');
            };

            set('exShowroomPrice', 'exShowroomPriceTax');
            set('roadSideAssistance', 'roadSideAssistanceTax');
            set('RTORegistrationCharge', 'RTORegistrationChargeTax');
            set('pdi', 'pdiTax');
            set('exWarranty3_2', 'exWarranty3_2Tax');
            set('hsrpCharge', 'hsrpChargeTax');

            // ---------- MODEL + VARIANT SET KARO ----------
            // pehle model set karo, saath me variantId ko data attribute me store karo
            $('#edit_modelsId')
                .data('preselect-variant', d.variantId || '')
                .val(d.modelsId || '')
                .trigger('change'); // ye upar wala change handler chalayega jo variant list load karke variantId set karega

            // ---------- LOAD ACCESSORIES INTO EDIT MODAL ----------
            $('#edit_accessoriesRows').html('');

            calculateEditSalesPrice();
            $('#edit-Variant').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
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


        $('#add_salesPrice').val(total.toFixed(2));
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

        $('#edit_salesPrice').val(total.toFixed(2));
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


     // Add Variant validation
    $('#addVariantForm').validate({
        rules: {
            variantId: { required: true },
            modelsId: { required: true },

            // Required numeric fields
            exShowroomPrice: { required: true, positiveNumber: true, },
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
            exShowroomPrice: { required: "Please enter sub dealer purchase price" },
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
                url: "{{ route('main-branch.sub-dealer-variant-price.store') }}",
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
            variantId: { required: true, },
            modelsId: { required: true },

            // Required numeric fields
            exShowroomPrice: { required: true, positiveNumber: true, },
            insurance: { required: true, positiveNumber: true },
            roadSideAssistance: { required: true, positiveNumber: true },
            RTORegistrationCharge: { required: true, positiveNumber: true },
            pdi: { required: true, positiveNumber: true },
            exWarranty3_2: { required: true, positiveNumber: true },
            hypothecationCharge: { required: true, positiveNumber: true },
            hsrpCharge: { required: true, positiveNumber: true },
        },
        messages: {
            variantId: { required: "Please select variant" },
            modelsId: { required: "Please select a model" },
            exShowroomPrice: { required: "Please enter sub dealer purchase price" },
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
                url: `/main-branch/sub-dealer-variant-price/update/${enc}`,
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

    // ---- Sales price calc for history modal (edit wale jaisa hi) ----
    function calculateHistorySalesPrice() {
        let total = 0;
        const fieldsWithTax = [
            { base: '#history_exShowroomPrice', tax: '#history_exShowroomPriceTax' },
            { base: '#history_roadSideAssistance', tax: '#history_roadSideAssistanceTax' },
            { base: '#history_RTORegistrationCharge', tax: '#history_RTORegistrationChargeTax' },
            { base: '#history_pdi', tax: '#history_pdiTax' },
            { base: '#history_exWarranty3_2', tax: '#history_exWarranty3_2Tax' },
            { base: '#history_hsrpCharge', tax: '#history_hsrpChargeTax' },
        ];
        fieldsWithTax.forEach(field => {
            let baseValue = parseFloat(($(field.base).val() || '0').replace(/,/g, '')) || 0;
            let taxRate = parseFloat($(field.tax).val()) || 0;
            total += baseValue + (baseValue * taxRate / 100);
        });
        ['#history_insurance', '#history_hypothecationCharge'].forEach(sel => {
            total += parseFloat(($(sel).val() || '0').replace(/,/g, '')) || 0;
        });
        $('#history_salesPrice').val(total.toFixed(2));
    }

    $('#add-variant-history').on('input change', 'input[type="text"], select', function () {
        calculateHistorySalesPrice();
    });

    // Plus button click -> current data se history-add modal prefill (edit ke endpoint se hi)
        $('#variantTable').on('click', '.history-varaint-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/main-branch/sub-dealer-variant-price/edit/${enc}`)
            .done(function (res) {
                const d = res.data || {};
                $('#history_encrypted_id').val(res.id || enc);

                $('#history_exShowroomPrice').val(d.exShowroomPrice ?? '');
                $('#history_exShowroomPriceTax').val(d.exShowroomPriceTax ?? '0');
                $('#history_insurance').val(d.insurance ?? '0');
                $('#history_roadSideAssistance').val(d.roadSideAssistance ?? '0');
                $('#history_roadSideAssistanceTax').val(d.roadSideAssistanceTax ?? '0');
                $('#history_RTORegistrationCharge').val(d.RTORegistrationCharge ?? '0');
                $('#history_RTORegistrationChargeTax').val(d.RTORegistrationChargeTax ?? '0');
                $('#history_exWarranty3_2').val(d.exWarranty3_2 ?? '0');
                $('#history_exWarranty3_2Tax').val(d.exWarranty3_2Tax ?? '0');
                $('#history_hypothecationCharge').val(d.hypothecationCharge ?? '0');
                $('#history_pdi').val(d.pdi ?? '');
                $('#history_pdiTax').val(d.pdiTax ?? '0');
                $('#history_hsrpCharge').val(d.hsrpCharge ?? '0');
                $('#history_hsrpChargeTax').val(d.hsrpChargeTax ?? '0');

                // ---------- ORIGINAL DATA SNAPSHOT (change check ke liye) ----------
                historyOriginalData = {
                    exShowroomPrice: d.exShowroomPrice ?? 0,
                    exShowroomPriceTax: d.exShowroomPriceTax ?? 0,
                    insurance: d.insurance ?? 0,
                    roadSideAssistance: d.roadSideAssistance ?? 0,
                    roadSideAssistanceTax: d.roadSideAssistanceTax ?? 0,
                    RTORegistrationCharge: d.RTORegistrationCharge ?? 0,
                    RTORegistrationChargeTax: d.RTORegistrationChargeTax ?? 0,
                    exWarranty3_2: d.exWarranty3_2 ?? 0,
                    exWarranty3_2Tax: d.exWarranty3_2Tax ?? 0,
                    hypothecationCharge: d.hypothecationCharge ?? 0,
                    hsrpCharge: d.hsrpCharge ?? 0,
                    hsrpChargeTax: d.hsrpChargeTax ?? 0,
                    pdi: d.pdi ?? 0,
                    pdiTax: d.pdiTax ?? 0,
                    salesPrice: d.salesPrice ?? 0,
                };
                // ---------- END ----------

                calculateHistorySalesPrice();

                // salesPrice calc hone ke baad usko bhi original me update karo (kyuki ye readonly/calculated hai)
                historyOriginalData.salesPrice = $('#history_salesPrice').val();

                $('#add-variant-history').modal('show');
            })
            .fail(function () {
                alert('Unable to fetch data');
            });
    });

    // ========== History Variant Validation & AJAX ==========
    $('#historyVariantForm').validate({
        rules: {
            exShowroomPrice: { required: true, positiveNumber: true },
            insurance: { required: true, positiveNumber: true },
            roadSideAssistance: { required: true, positiveNumber: true },
            RTORegistrationCharge: { required: true, positiveNumber: true },
            pdi: { required: true, positiveNumber: true },
            exWarranty3_2: { required: true, positiveNumber: true },
            hypothecationCharge: { required: true, positiveNumber: true },
            hsrpCharge: { required: true, positiveNumber: true },
        },
        messages: {
            exShowroomPrice: { required: "Please enter sub dealer purchase price" },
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
            const target = $(`#history-${id}-error`);

            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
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
            $(`#history-${id}-error`).addClass('d-none').text('');
        },

                submitHandler: function(form, event) {
            event.preventDefault();

            $('#history_general_error').addClass('d-none').text('');

            const enc = $('#history_encrypted_id').val();
            if (!enc) {
                window.toastr?.error('Invalid record') || alert('Invalid record');
                return;
            }

            // ---------- CHANGE CHECK (client-side) ----------
            const compareFields = [
                'exShowroomPrice','exShowroomPriceTax','insurance',
                'roadSideAssistance','roadSideAssistanceTax',
                'RTORegistrationCharge','RTORegistrationChargeTax',
                'exWarranty3_2','exWarranty3_2Tax','hypothecationCharge',
                'hsrpCharge','hsrpChargeTax','pdi','pdiTax','salesPrice'
            ];

            let isChanged = false;

            compareFields.forEach(function (field) {
                const currentVal = parseFloat(($(`#history_${field}`).val() || '0').toString().replace(/,/g, '')) || 0;
                const originalVal = parseFloat(historyOriginalData[field] ?? 0) || 0;

                if (Math.round(currentVal * 100) !== Math.round(originalVal * 100)) {
                    isChanged = true;
                }
            });

            if (!isChanged) {
                $('#history_general_error')
                    .removeClass('d-none')
                    .text('No changes detected. Please modify at least one value before saving.');
                window.toastr?.error('No changes detected. Please modify at least one value before saving.');
                return;
            }
            // ---------- CHANGE CHECK END ----------

            // sanitize numeric inputs (remove commas)
            $(form).find('input').each(function(){
                const name = $(this).attr('name') || '';
                if (/price|charge|insurance|warranty|assistance|hypothecation/i.test(name)) {
                    this.value = this.value.toString().replace(/,/g, '').trim();
                }
            });

            const fd = new FormData(form);

            $.ajax({
                url: `/main-branch/sub-dealer-variant-price/store-history/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#historyVariantSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-variant-history').modal('hide');
                    form.reset();
                    $('#historyVariantForm').validate().resetForm();
                    $('#historyVariantForm .is-valid, #historyVariantForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Updated') || alert('Updated'); }

                    setTimeout(function () {
                        location.reload();
                    }, 800);
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.error && !xhr.responseJSON.errors) {
                        // controller ka "No changes detected" wala error
                        $('#history_general_error').removeClass('d-none').text(xhr.responseJSON.error);
                        window.toastr?.error(xhr.responseJSON.error) || alert(xhr.responseJSON.error);
                    } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#history-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error saving history') || alert('Error saving history');
                    }
                },
                complete: function(){ $('#historyVariantSubmit').prop('disabled', false); }
            });
        } // submitHandler
    }); // history validate end

        // ============ Eye icon - view full history ============
    $('#variantTable').on('click', '.view-history-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $('#viewHistoryTableBody').html('<tr><td colspan="11" class="text-center">Loading...</td></tr>');

        $.get(`/main-branch/sub-dealer-variant-price/history-list/${enc}`)
            .done(function (rows) {
                if (!rows || rows.length === 0) {
                    $('#viewHistoryTableBody').html('<tr><td colspan="11" class="text-center">No history found</td></tr>');
                    return;
                }

                let html = '';
                rows.forEach(function (r) {
                    const badge = r.type === 'Current'
                        ? '<span class="badge bg-success">Current</span>'
                        : '<span class="badge bg-secondary">History</span>';

                    html += `
                        <tr>
                            <td>${badge}</td>
                            <td>${r.date ?? '-'}</td>
                            <td>${r.exShowroomPrice ?? 0} (${r.exShowroomPriceTax ?? 0}%)</td>
                            <td>${r.insurance ?? 0}</td>
                            <td>${r.roadSideAssistance ?? 0} (${r.roadSideAssistanceTax ?? 0}%)</td>
                            <td>${r.RTORegistrationCharge ?? 0} (${r.RTORegistrationChargeTax ?? 0}%)</td>
                            <td>${r.exWarranty3_2 ?? 0} (${r.exWarranty3_2Tax ?? 0}%)</td>
                            <td>${r.hypothecationCharge ?? 0}</td>
                            <td>${r.hsrpCharge ?? 0} (${r.hsrpChargeTax ?? 0}%)</td>
                            <td>${r.pdi ?? 0} (${r.pdiTax ?? 0}%)</td>
                            <td>${r.salesPrice ?? 0}</td>
                        </tr>`;
                });

                $('#viewHistoryTableBody').html(html);
            })
            .fail(function () {
                $('#viewHistoryTableBody').html('<tr><td colspan="11" class="text-center text-danger">Unable to load history</td></tr>');
            });
    });

});
</script>
@endpush
