@extends('mainbranch.layouts.app')
@section('title', 'Item')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Item</div>
                </div>
            </div>
            <ul class="table-top-head">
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
                        class="ti ti-circle-plus me-1"></i>Add Item</a>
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
                                <th>Item</th>
                                <th>Code No</th>
                                <th>Short Name</th>
                                <th>HSN Code</th>
                                <th>List of Group</th>
                                <th>Unit</th>
                                <th>With Battery</th>
                                <th>Model Type</th>
                                <th>Vehicle Type</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Status</th>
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

<!-- edit modal -->
<div class="modal fade" id="edit-item" tabindex="-1" aria-labelledby="addItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="addItemLabel">Edit Vehicle Item</h4>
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

                            <!-- Model -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Select Model</label>
                                <select id="edit_modelsId" name="modelsId" class="form-select select2">
                                    <option value="">Select Model</option>
                                </select>
                                <div id="edit-edit_modelsId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Variant -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Select Variant</label>
                                <select id="edit_variantId" name="variantId" class="form-select select2">
                                    <option value="">Select Variant</option>
                                </select>
                                <div id="edit-edit_variantId-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Color -->
                            <div class="col-md-4">
                                <label  class="form-label fw-semibold">Select Colour</label>
                                <select id="edit_colourId" name="colourId" class="form-select select2">
                                    <option value="">Select Colour</option>
                                </select>
                                <div id="edit-edit_colourId-error" class="invalid-feedback d-none"></div>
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
                                <input type="text" class="form-control" placeholder="Tax Slab" name="taxSlab" id="edit_taxSlab" readonly>
                                <div id="edit-edit_taxSlab-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- List of Group -->
                            <div class="col-md-4">
                                <label class="form-label">List of Group</label>
                                <select class="form-select" name="vehiclegroupId" id="edit_vehiclegroupId">
                                    <option selected disabled>Select group</option>
                                    @foreach($groupList as $group)
                                        <option value="{{$group->id}}">{{$group->groupName}}</option>
                                    @endforeach
                                </select>
                                <div id="edit-edit_vehiclegroupId-error" class="invalid-feedback d-none"></div>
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

                            <!-- Battery -->
                            <div class="col-md-4">
                                <label class="form-label">With Battery</label>
                                <select class="form-select" name="withBattery" id="edit_withBattery">
                                    <option selected disabled>Select</option>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                                <div id="edit-edit_withBattery-error" class="invalid-feedback d-none"></div>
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

                            <div class="col-md-4">
                                <label class="form-label">Type of Fuel</label>
                                <select class="form-select" name="typeofFuel" id="edit_typeofFuel">
                                    <option selected disabled>Select type of Fuel</option>
                                    <option>Electric</option>
                                    <option>Hydrogen</option>
                                </select>
                                <div id="edit-edit_typeofFuel-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Fuel Battery -->
                            <div class="col-md-4">
                                <label class="form-label">Battery Capacity</label>
                                <input type="number" class="form-control" placeholder="Enter Battery" name="batteryCapacity" id="edit_batteryCapacity">
                                <div id="edit-edit_batteryCapacity-error" class="invalid-feedback d-none"></div>
                            </div>

                             <div class="col-md-4">
                                <label class="form-label">Purchese Price (Without GST) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePrice" id="edit_purchesePrice" readonly>
                                <div id="edit-edit_purchesePrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Purchese Price (Taxable) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePriceTax" id="edit_purchesePriceTax" readonly>
                                <div id="edit-edit_purchesePrice-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Status Toggle -->
                            <div class="mt-5">
                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                    <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                    <input type="checkbox" id="edit_status" name="status" class="check">
                                    <label for="edit_status" class="checktoggle"></label>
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

<div class="modal fade" id="vehicleModal" tabindex="-1" aria-labelledby="vehicleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold" id="vehicleModalLabel">
                        <i class="fas fa-car me-2"></i> Purchase Price Update History
                    </h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 1.3rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">

                    <!-- Table with Scroll -->
                    <div class="table-responsive"
                        style="max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6;">
                        <table class="table table-bordered table-hover align-middle text-center mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Old Price</th>
                                    <th>New Price</th>
                                    <th>Difference</th>
                                    <th>Bill No</th>
                                    <th>Created By</th>
                                    <th>Created Type</th>
                                    <th>Updated Date & Time</th>
                                </tr>
                            </thead>
                            <tbody id="itemTableBody">
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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

        let EDIT_LOCKED = false;

        function applyEditLock(locked) {
            $('#edit_modelsId, #edit_variantId, #edit_colourId').prop('disabled', locked);
            // Select2 ko refresh karo
            $('#edit_modelsId, #edit_variantId, #edit_colourId').trigger('change.select2');
        }

        function clearFormErrors($form) {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').addClass('d-none').removeClass('d-block').text('');
            $form.find('.server-error').remove();
        }

        function showServerErrors($form, prefix, errs) {
            Object.keys(errs).forEach(function(k) {
                // sirf isi form ka field (add/edit confusion nahi hoga)
                const $el = $form.find(`[name="${k}"]`).first();
                if (!$el.length) return;

                $el.addClass('is-invalid');
                const $target = $(`#${prefix}-${$el.attr('id') || k}-error`);

                if ($target.length) {
                    // select2 ho to error uske container ke neeche dikhao
                    const $s2 = $el.next('.select2');
                    if ($s2.length) $target.insertAfter($s2);
                    $target.removeClass('d-none').addClass('d-block').text(errs[k][0]);
                } else {
                    $(`<span class="text-danger small server-error d-block">${errs[k][0]}</span>`).insertAfter($el.next('.select2').length ? $el.next('.select2') : $el);
                }
            });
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

        // fetch model list once and populate selects
        let MODELS_OPTIONS = [];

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

        // call once on page load
        loadModels();

        function getNameField(obj) {
            return obj.name ?? obj.stateName ?? obj.cityName ?? '';
        }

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

        // When country changes -> load states
        $('#edit_modelsId').on('change', function() {

            const modelsId = $(this).val();

            // Reset state and city selectors
            $('#edit_variantId').html('<option value="">Loading…</option>').trigger('change.select2');
            $('#edit_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            $('#edit_taxSlab').val('');
            $('#edit_purchesePrice').val('');
            $('#edit_purchesePriceTax').val('');


            if (!modelsId) {
                $('#edit_variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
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
                $('#edit_variantId').html(html).trigger('change.select2');

            }).fail(function() {
                console.error("Failed to load states.");
                $('#edit_variantId').html('<option value="">Select variant</option>').trigger('change.select2');
            });
        });

        // When state changes -> load cities + set state code
        $('#edit_variantId').on('change', function() {
            const variantId = $(this).val();
            const selected = $(this).find(':selected');

            const purchasePrice = selected.data('purchaseprice');       // data-purchasePrice
            const purchasePriceTax = selected.data('purchasepricetax'); // data-purchasePriceTax
            const purchasePriceAmount = purchasePrice * (purchasePriceTax / 100);
            const PurchasePriceFinal = parseFloat(purchasePrice) + parseFloat(purchasePriceAmount);

            $('#add_colourId').html('<option value="">Loading…</option>').trigger('change.select2');

            // Set values in inputs
            $('#edit_purchesePrice').val(purchasePrice || '');
            $('#edit_taxSlab').val(purchasePriceTax + ' %' || '');
            $('#edit_purchesePriceTax').val(PurchasePriceFinal || '');

            if (!variantId) {
                $('#edit_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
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
                $('#edit_colourId').html(html).trigger('change.select2');

            }).fail(function() {
                console.error("Failed to load cities.");
                $('#edit_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            });
        });

        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#itemTable')) {
            $('#itemTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#itemTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('main-branch.create-item.data') }}",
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
                                <a class="me-2 p-2 edit-item-btn" href="#" data-id="${enc}">
                                    <i data-feather="edit"></i>
                                </a>
                                <a class="me-2 p-2 delete-item-btn" href="#" data-id="${enc}">
                                    <i data-feather="trash-2"></i>
                                </a>
                                <a class="p-2 view-history-btn" href="#" data-id="${enc}">
                                    <i data-feather="eye"></i>
                                </a>
                            </div>`;
                    }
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
                    data: 'groupName',
                    name: 'groupName'
                },
                {
                    data: 'unit',
                    name: 'unit'
                },
                {
                    data: 'withBattery',
                    name: 'withBattery'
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
                    data: 'modelName',
                    name: 'modelName'
                },
                {
                    data: 'variantName',
                    name: 'variantName'
                },
                {
                    data: 'colourName',
                    name: 'colourName'
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'text-center',
                    render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>`
                },
            ],
            order: [
                [0, 'desc']
            ],
            pageLength: 15,
            lengthMenu: [15,30,50,70,100],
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
                        form.reset();
                        $('#addItemForm').validate().resetForm();
                        $('#addItemForm .is-valid, #addItemForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Item added') || alert('Item added');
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
                            window.toastr?.error('Error adding item') || alert('Error adding item');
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

            $.get(`/main-branch/create-item/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    EDIT_LOCKED = !!res.isLocked;
                    clearFormErrors($('#editItemForm'));

                    $('#edit_encrypted_id').val(enc);

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    // Populate Model select first
                    const editModelSel = $('#edit_modelsId');
                    editModelSel.val(d.modelsId).trigger('change.select2');

                    // Load variants for the selected model
                    if (d.modelsId) {
                        $.ajax({
                            url: "{{ route('main-branch.variant.list') }}?modelsId=" + d.modelsId,
                            method: 'GET',
                            dataType: 'json'
                        }).done(function(variants) {
                            let html = '<option value="">Select Variant</option>';
                            variants.forEach(function(v) {
                                html += `<option value="${v.id}" data-purchasePrice="${v.purchasePrice}" data-purchasePriceTax="${v.purchasePriceTax}">${v.variantName}</option>`;
                            });
                            const editVariantSel = $('#edit_variantId');
                            editVariantSel.html(html).val(d.variantId).trigger('change.select2');

                             // Set purchase price fields from selected option
                            const selectedOpt = editVariantSel.find('option:selected');

                            const purchasePrice = selectedOpt.data('purchaseprice');       // data-purchasePrice
                            const purchasePriceTax = selectedOpt.data('purchasepricetax'); // data-purchasePriceTax
                            const purchasePriceAmount = purchasePrice * (purchasePriceTax / 100);
                            const PurchasePriceFinal = parseFloat(purchasePrice) + parseFloat(purchasePriceAmount);

                            // Set values in inputs
                            $('#edit_purchesePrice').val(purchasePrice || '');
                            $('#edit_taxSlab').val(purchasePriceTax + ' %' || '');
                            $('#edit_purchesePriceTax').val(PurchasePriceFinal || '');

                            // Load colours for selected variant
                            if (d.variantId) {
                                $.ajax({
                                    url: "{{ route('main-branch.colour.list') }}?variantId=" + d.variantId,
                                    method: 'GET',
                                    dataType: 'json'
                                }).done(function(colours) {
                                    let html = '<option value="">Select Colour</option>';
                                    colours.forEach(function(c) {
                                        html += `<option value="${c.id}">${c.colourName}</option>`;
                                    });
                                    $('#edit_colourId').html(html).val(d.colourId).trigger('change.select2');
                                });
                            } else {
                                $('#edit_colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
                            }
                        });
                    }

                    // Populate other fields
                    $('#edit_itemName').val(d.itemName || '');
                    $('#edit_codeNo').val(d.codeNo || '');
                    $('#edit_shortName').val(d.shortName || '');
                    $('#edit_HSNCode').val(d.HSNCode || '');
                    $('#edit_vehiclegroupId').val(d.vehiclegroupId || '');
                    $('#edit_unit').val(d.unit || '');
                    $('#edit_withBattery').val(d.withBattery || '');
                    $('#edit_modelType').val(d.modelType || '');
                    $('#edit_vehicleType').val(d.vehicleType || '');
                    $('#edit_typeofFuel').val(d.typeofFuel || '');
                    $('#edit_batteryCapacity').val(d.batteryCapacity || '');

                    // Show modal
                    $('#edit-item').modal('show');
                    applyEditLock(EDIT_LOCKED);
                    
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

        // modal poora khulne ke baad bhi lock lagao (Select2 reset se bachne ke liye)
        $('#edit-item').on('shown.bs.modal', function () {
            applyEditLock(EDIT_LOCKED);
        });

        $('#edit-item').on('hidden.bs.modal', function () {
            EDIT_LOCKED = false;
            applyEditLock(false);
            clearFormErrors($('#editItemForm'));
        });

        // ========== Edit finance Validation & AJAX ==========
        $('#editItemForm').validate({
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
                const target = $(`#edit-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    if (element.hasClass('select2-hidden-accessible')) element.next('.select2').after(error);
                    else error.insertAfter(element);
                }
            },
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#edit-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);
                fd.set('status', $('#edit_status').is(':checked') ? 1 : 0);

                // ensure encrypted id present
                const enc = $('#edit_encrypted_id').val();
                if (!enc) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/main-branch/create-item/update/${enc}`,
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
                            window.toastr?.success('item updated') || alert('item updated');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            clearFormErrors($('#editItemForm'));
                            showServerErrors($('#editItemForm'), 'edit', xhr.responseJSON.errors);
                            window.toastr?.error(Object.values(xhr.responseJSON.errors)[0][0]);
                        } else {
                            window.toastr?.error('Error updating item') || alert('Error updating item');
                        }
                    },
                    complete: function() {
                        $('#editItemSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit item end

        // ------------- DELETE -------------
        $('#itemTable').on('click', '.delete-item-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('main-branch/create-item/delete') }}/" + enc;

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
                        error: function(xhr) {

                            let msg = 'Something went wrong!';

                            // ✅ Backend error message show
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                msg = xhr.responseJSON.error;
                            }

                            toastr.error(msg);
                        }
                    });
                }
            });
        });

        $('#itemTable').on('click', '.view-history-btn', function(e) {
            const enc = $(this).data('id');
             $.ajax({
                url: "{{ route('main-branch.vehicle-item-price-history') }}",
                type: 'POST',
                data: {
                    id: enc,
                },
                success: function (items) {

                    let html = '';

                    if (items.length === 0) {
                        html = `
                            <tr>
                                <td colspan="7" class="text-center text-muted">No history found</td>
                            </tr>
                        `;
                    } else {
                        $.each(items, function (index, item) {
                            html += `
                                <tr>
                                    <td>${item.oldPurchasePrice}</td>
                                    <td>${item.newPurchasePrice}</td>
                                    <td>${(parseFloat(item.newPurchasePrice) - parseFloat(item.oldPurchasePrice)).toFixed(2)}</td>
                                    <td>${item.billNo}</td>
                                    <td>${item.createdByName}</td>
                                    <td>${item.createdType}</td>
                                    <td>${item.created}</td>
                                </tr>
                            `;
                        });
                    }

                    $('#itemTableBody').html(html);

                    // Show modal
                    $('#vehicleModal').modal('show');
                }
            });
        });

    }); // end ready
</script>
@endpush