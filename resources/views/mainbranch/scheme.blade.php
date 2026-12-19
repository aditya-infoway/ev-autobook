@extends('mainbranch.layouts.app')
@section('title', 'Scheme')


@section('content')
<style>
/* ── Custom Multi-Select ─────────────────────────────────────── */
.custom-ms-box {
    cursor: pointer;
    min-height: 38px;
    user-select: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Panel uses FIXED so it escapes modal overflow clipping */
.custom-ms-panel {
    display: none;
    position: fixed !important;
    z-index: 99999;
    background: #fff;
    min-width: 200px;
    box-shadow: 0 4px 16px rgba(0,0,0,.15);
    border-radius: 6px;
    border: 1px solid #dee2e6;
}

.ms-option {
    cursor: pointer;
    transition: background .15s;
}
.ms-option:hover {
    background: #f0f4ff;
}
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Scheme</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-scheme">
                    <i class="ti ti-circle-plus me-1"></i>Add Scheme
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="schemeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Description Scheme</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Scheme Type</th>
                                <th>Scheme Amount</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== ADD SCHEME MODAL ===================== --}}
<div class="modal fade" id="add-scheme">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Add Scheme</h4></div>
                <button type="button" class="close bg-danger text-white fs-16"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addSchemeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row pb-3">

                        <div class="form-group col-md-4">
                            <label class="form-label fw-semibold">Description Scheme</label>
                            <select id="add_descriptionScheme" name="descriptionScheme" class="form-select select2">
                                <option value="">Select Description Scheme</option>
                                <option value="Ex Showroom Price">Ex Showroom Price</option>
                                <option value="Insurance">Insurance</option>
                                <option value="Road Side Assistance">Road Side Assistance</option>
                                <option value="Battery Ex-Warranty (3+2)">Battery Ex-Warranty (3+2)</option>
                                <option value="Hypothecation Charge">Hypothecation Charge</option>
                                <option value="RTO & Registration Charge">RTO & Registration Charge</option>
                                <option value="HSRP Charge">HSRP Charge</option>
                            </select>
                            <div id="add-add_descriptionScheme-error" class="invalid-feedback d-none"></div>
                        </div>

                        {{-- Model Multi-Select --}}
                        <div class="form-group col-md-4">
                            <label class="form-label fw-semibold">Select Model</label>
                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="add_modelDisplay">
                                    <span class="ms-placeholder text-muted small">Select model(s)</span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>
                                <div class="custom-ms-panel" id="add_modelDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text" class="form-control form-control-sm ms-search"
                                            placeholder="Search model...">
                                    </div>
                                    <div style="max-height:200px; overflow-y:auto;">
                                        @foreach($modelsList as $m)
                                        <label class="ms-option d-flex align-items-center gap-2 px-3 py-2"
                                            style="cursor:pointer; margin:0; transition: background 0.15s;"
                                                onmouseenter="this.style.background='#f0f4ff'" 
                                                onmouseleave="this.style.background='transparent'">
                                            <input type="checkbox" class="model-checkbox form-check-input mt-0"
                                                value="{{ $m->id }}" data-label="{{ $m->modelName }}">
                                            <span>{{ $m->modelName }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="modelsId" id="add_modelsId">
                            <div id="add-add_modelsId-error" class="text-danger small d-none mt-1"></div>
                        </div>

                        {{-- Variant Multi-Select --}}
                        <div class="form-group col-md-4">
                            <label class="form-label fw-semibold">Select Variant</label>
                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="add_variantDisplay">
                                    <span class="ms-placeholder text-muted small">Select variant(s)</span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>
                                <div class="custom-ms-panel" id="add_variantDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text" class="form-control form-control-sm ms-search"
                                            placeholder="Search variant...">
                                    </div>
                                    <div class="ms-options-container" style="max-height:200px; overflow-y:auto;">
                                        <div class="text-muted small px-3 py-2 ms-empty-msg">Select model first</div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="variantsId" id="add_variantsId">
                            <div id="add-add_variantsId-error" class="text-danger small d-none mt-1"></div>
                        </div>

                        {{-- Colour Multi-Select --}}
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Select Colour</label>
                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="add_colourDisplay">
                                    <span class="ms-placeholder text-muted small">Select colour(s)</span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>
                                <div class="custom-ms-panel" id="add_colourDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text" class="form-control form-control-sm ms-search"
                                            placeholder="Search colour...">
                                    </div>
                                    <div class="ms-options-container" style="max-height:200px; overflow-y:auto;">
                                        <div class="text-muted small px-3 py-2 ms-empty-msg">Select variant first</div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="coloursId" id="add_coloursId">
                            <div id="add-add_coloursId-error" class="text-danger small d-none mt-1"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Select Location</label>

                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="add_branchDisplay">
                                    <span class="ms-placeholder text-muted small">
                                        Select Branch(s)
                                    </span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>

                                <div class="custom-ms-panel" id="add_branchDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text"
                                            class="form-control form-control-sm ms-search"
                                            placeholder="Search branch...">
                                    </div>

                                    <div style="max-height:200px;overflow-y:auto;">

                                        <label class="ms-option d-flex align-items-center gap-2 px-3 py-2">
                                            <input type="checkbox"
                                                class="branch-checkbox form-check-input mt-0"
                                                value="0"
                                                data-label="{{ $usercompany->companyName }}">
                                            <span>{{ $usercompany->companyName }}</span>
                                        </label>

                                        @foreach($branchList as $branch)
                                        <label class="ms-option d-flex align-items-center gap-2 px-3 py-2">
                                            <input type="checkbox"
                                                class="branch-checkbox form-check-input mt-0"
                                                value="{{ $branch->id }}"
                                                data-label="{{ $branch->branchName }}">
                                            <span>{{ $branch->branchName }}</span>
                                        </label>
                                        @endforeach

                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="branchId" id="add_branchId">
                            <div id="add-add_branchId-error"
                                class="text-danger small d-none mt-1"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Scheme Type</label>
                            <select id="add_schemetypeId" name="schemetypeId" class="form-select select2">
                                <option value="">Select Scheme Type</option>
                                @foreach($schemetypeList as $schemetype)
                                    <option value="{{ $schemetype->id }}">{{ $schemetype->schemeTypeName }}</option>
                                @endforeach
                            </select>
                            <div id="add-add_schemetypeId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Scheme Amount</label>
                            <input type="text" class="form-control" placeholder="Enter Scheme Amount"
                                name="schemeAmount" id="add_schemeAmount">
                            <div id="add-add_schemeAmount-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="form-label fw-semibold">From Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="Select Date"
                                    name="fromDate" id="add_fromDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-add_fromDate-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="form-label fw-semibold">To Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="Select Date"
                                    name="toDate" id="add_toDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-add_toDate-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mt-5">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                <input type="checkbox" id="status-add" name="status" class="check" checked>
                                <label for="status-add" class="checktoggle"></label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="addSchemeSubmit" class="btn btn-primary">Add Scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== EDIT SCHEME MODAL ===================== --}}
<div class="modal fade" id="edit-scheme">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Edit Scheme</h4></div>
                <button type="button" class="close bg-danger text-white fs-16"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editSchemeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row pb-3">

                        <div class="form-group col-md-4">
                            <label class="form-label fw-semibold">Description Scheme</label>
                            <select id="edit_descriptionScheme" name="descriptionScheme" class="form-select select2">
                                <option value="">Select Description Scheme</option>
                                <option value="Ex Showroom Price">Ex Showroom Price</option>
                                <option value="Insurance">Insurance</option>
                                <option value="Road Side Assistance">Road Side Assistance</option>
                                <option value="Battery Ex-Warranty (3+2)">Battery Ex-Warranty (3+2)</option>
                                <option value="Hypothecation Charge">Hypothecation Charge</option>
                                <option value="RTO & Registration Charge">RTO & Registration Charge</option>
                                <option value="HSRP Charge">HSRP Charge</option>
                            </select>
                            <div id="edit-edit_descriptionScheme-error" class="invalid-feedback d-none"></div>
                        </div>

                        {{-- Edit Model Multi-Select --}}
                        <div class="form-group col-md-4">
                            <label class="form-label fw-semibold">Select Model</label>
                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="edit_modelDisplay">
                                    <span class="ms-placeholder text-muted small">Select model(s)</span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>
                                <div class="custom-ms-panel" id="edit_modelDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text" class="form-control form-control-sm ms-search"
                                            placeholder="Search model...">
                                    </div>
                                    <div style="max-height:200px; overflow-y:auto;">
                                        @foreach($modelsList as $m)
                                        <label class="ms-option d-flex align-items-center gap-2 px-3 py-2">
                                            <input type="checkbox" class="model-checkbox form-check-input mt-0"
                                                value="{{ $m->id }}" data-label="{{ $m->modelName }}">
                                            <span>{{ $m->modelName }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="modelsId" id="edit_modelsId">
                            <div id="edit-edit_modelsId-error" class="text-danger small d-none mt-1"></div>
                        </div>

                        {{-- Edit Variant Multi-Select --}}
                        <div class="form-group col-md-4">
                            <label class="form-label fw-semibold">Select Variant</label>
                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="edit_variantDisplay">
                                    <span class="ms-placeholder text-muted small">Select variant(s)</span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>
                                <div class="custom-ms-panel" id="edit_variantDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text" class="form-control form-control-sm ms-search"
                                            placeholder="Search variant...">
                                    </div>
                                    <div class="ms-options-container" style="max-height:200px; overflow-y:auto;">
                                        <div class="text-muted small px-3 py-2 ms-empty-msg">Select model first</div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="variantsId" id="edit_variantsId">
                            <div id="edit-edit_variantsId-error" class="text-danger small d-none mt-1"></div>
                        </div>

                        {{-- Edit Colour Multi-Select --}}
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Select Colour</label>
                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="edit_colourDisplay">
                                    <span class="ms-placeholder text-muted small">Select colour(s)</span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>
                                <div class="custom-ms-panel" id="edit_colourDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text" class="form-control form-control-sm ms-search"
                                            placeholder="Search colour...">
                                    </div>
                                    <div class="ms-options-container" style="max-height:200px; overflow-y:auto;">
                                        <div class="text-muted small px-3 py-2 ms-empty-msg">Select variant first</div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="coloursId" id="edit_coloursId">
                            <div id="edit-edit_coloursId-error" class="text-danger small d-none mt-1"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Select Location</label>

                            <div class="custom-multiselect-wrapper position-relative">
                                <div class="custom-ms-box form-control d-flex align-items-center justify-content-between"
                                    id="edit_branchDisplay">
                                    <span class="ms-placeholder text-muted small">
                                        Select Branch(s)
                                    </span>
                                    <i class="ti ti-chevron-down ms-1 text-muted"></i>
                                </div>

                                <div class="custom-ms-panel" id="edit_branchDropdown">
                                    <div class="px-2 pt-2 pb-1 border-bottom">
                                        <input type="text"
                                            class="form-control form-control-sm ms-search"
                                            placeholder="Search branch...">
                                    </div>

                                    <div style="max-height:200px;overflow-y:auto;">

                                        <label class="ms-option d-flex align-items-center gap-2 px-3 py-2">
                                            <input type="checkbox"
                                                class="branch-checkbox form-check-input mt-0"
                                                value="0"
                                                data-label="{{ $usercompany->companyName }}">
                                            <span>{{ $usercompany->companyName }}</span>
                                        </label>

                                        @foreach($branchList as $branch)
                                        <label class="ms-option d-flex align-items-center gap-2 px-3 py-2">
                                            <input type="checkbox"
                                                class="branch-checkbox form-check-input mt-0"
                                                value="{{ $branch->id }}"
                                                data-label="{{ $branch->branchName }}">
                                            <span>{{ $branch->branchName }}</span>
                                        </label>
                                        @endforeach

                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="branchId" id="edit_branchId">
                            <div id="edit-edit_branchId-error"
                                class="text-danger small d-none mt-1"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Scheme Type</label>
                            <select id="edit_schemetypeId" name="schemetypeId" class="form-select select2">
                                <option value="">Select Scheme Type</option>
                                @foreach($schemetypeList as $schemetype)
                                    <option value="{{ $schemetype->id }}">{{ $schemetype->schemeTypeName }}</option>
                                @endforeach
                            </select>
                            <div id="edit-edit_schemetypeId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Scheme Amount</label>
                            <input type="text" class="form-control" placeholder="Enter Scheme Amount"
                                name="schemeAmount" id="edit_schemeAmount">
                            <div id="edit-edit_schemeAmount-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="form-label fw-semibold">From Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="Select Date"
                                    name="fromDate" id="edit_fromDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-edit_fromDate-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="form-label fw-semibold">To Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" placeholder="Select Date"
                                    name="toDate" id="edit_toDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-edit_toDate-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mt-5">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                <input type="checkbox" id="edit_status" name="status" class="check">
                                <label for="edit_status" class="checktoggle"></label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="editSchemeSubmit" class="btn btn-primary">Save Changes</button>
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

    // =========================================================
    //  HELPER: position a fixed panel below its trigger box
    // =========================================================
    function positionPanel(box, panel) {
        var rect = box[0].getBoundingClientRect();
        panel.css({
            top   : rect.bottom + 2 + 'px',
            left  : rect.left   + 'px',
            width : rect.width  + 'px'
        });
    }

    // =========================================================
    //  REUSABLE MULTI-SELECT BUILDER
    //  Static-option panels (model) use class "model-checkbox"
    //  Dynamic-option panels (variant/colour) use "ms-item-checkbox"
    // =========================================================
    function buildModelMS(displayId, dropdownId, hiddenId) {
        var box    = $('#' + displayId);
        var panel  = $('#' + dropdownId);
        var hidden = $('#' + hiddenId);
        var PH     = 'Select model(s)';

        function refresh() {
            var checked = panel.find('.model-checkbox:checked');
            var ids     = checked.map(function () { return $(this).val(); }).get();
            var labels  = checked.map(function () { return $(this).data('label'); }).get();
            hidden.val(ids.join(',')).trigger('change');
            var span = box.find('.ms-placeholder');
            labels.length
                ? span.text(labels.join(', ')).removeClass('text-muted').addClass('text-dark')
                : span.text(PH).removeClass('text-dark').addClass('text-muted');
        }

        box.on('click', function (e) {
            e.stopPropagation();
            $('.custom-ms-panel').not(panel).hide();
            if (panel.is(':hidden')) positionPanel(box, panel);
            panel.toggle();
        });
        panel.on('change', '.model-checkbox', function () { refresh(); });
        panel.on('input', '.ms-search', function () {
            var q = $(this).val().toLowerCase();
            panel.find('.ms-option').each(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
            });
        });
        panel.on('click', function (e) { e.stopPropagation(); });

        return {
            reset: function () {
                panel.find('.model-checkbox').prop('checked', false);
                panel.find('.ms-search').val('');
                panel.find('.ms-option').show();
                hidden.val('');
                box.find('.ms-placeholder').text(PH).removeClass('text-dark').addClass('text-muted');
            },
            setChecked: function (ids) {
                if (!ids || !ids.length) return;
                ids.forEach(function (id) {
                    panel.find('.model-checkbox[value="' + id + '"]').prop('checked', true);
                });
                refresh();
            },
            getValue: function () { return hidden.val(); }
        };
    }

    function buildDynamicMS(displayId, dropdownId, hiddenId, placeholder) {
        var box    = $('#' + displayId);
        var panel  = $('#' + dropdownId);
        var hidden = $('#' + hiddenId);

        function refresh() {
            var checked = panel.find('.ms-item-checkbox:checked');
            var ids     = checked.map(function () { return $(this).val(); }).get();
            var labels  = checked.map(function () { return $(this).data('label'); }).get();
            hidden.val(ids.join(',')).trigger('change');
            var span = box.find('.ms-placeholder');
            labels.length
                ? span.text(labels.join(', ')).removeClass('text-muted').addClass('text-dark')
                : span.text(placeholder).removeClass('text-dark').addClass('text-muted');
        }

        box.on('click', function (e) {
            e.stopPropagation();
            $('.custom-ms-panel').not(panel).hide();
            if (panel.is(':hidden')) positionPanel(box, panel);
            panel.toggle();
        });
        panel.on('change', '.ms-item-checkbox', function () { refresh(); });
        panel.on('input', '.ms-search', function () {
            var q = $(this).val().toLowerCase();
            panel.find('.ms-option').each(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
            });
        });
        panel.on('click', function (e) { e.stopPropagation(); });

        return {
            reset: function () {
                panel.find('.ms-item-checkbox').prop('checked', false);
                panel.find('.ms-search').val('');
                panel.find('.ms-option').show();
                hidden.val('');
                box.find('.ms-placeholder').text(placeholder).removeClass('text-dark').addClass('text-muted');
            },
            setOptions: function (items, emptyMsg) {
                var container = panel.find('.ms-options-container');
                if (!items || items.length === 0) {
                    container.html('<div class="text-muted small px-3 py-2">' + (emptyMsg || 'No options') + '</div>');
                    hidden.val('');
                    box.find('.ms-placeholder').text(placeholder).removeClass('text-dark').addClass('text-muted');
                    return;
                }
                var html = '';
                items.forEach(function (item) {
                    html += '<label class="ms-option d-flex align-items-center gap-2 px-3 py-2">' +
                        '<input type="checkbox" class="ms-item-checkbox form-check-input mt-0"' +
                        ' value="' + item.id + '" data-label="' + item.label + '">' +
                        '<span>' + item.label + '</span></label>';
                });
                container.html(html);
                hidden.val('');
                box.find('.ms-placeholder').text(placeholder).removeClass('text-dark').addClass('text-muted');
            },
            setChecked: function (ids) {
                if (!ids || !ids.length) return;
                ids.forEach(function (id) {
                    panel.find('.ms-item-checkbox[value="' + id + '"]').prop('checked', true);
                });
                refresh();
            },
            getValue: function () { return hidden.val(); }
        };
    }

    function buildBranchMS(displayId, dropdownId, hiddenId) {

        var box = $('#' + displayId);
        var panel = $('#' + dropdownId);
        var hidden = $('#' + hiddenId);

        function refresh() {

            var checked = panel.find('.branch-checkbox:checked');

            var ids = checked.map(function () {
                return $(this).val();
            }).get();

            var labels = checked.map(function () {
                return $(this).data('label');
            }).get();

            hidden.val(ids.join(','));

            var span = box.find('.ms-placeholder');

            if (labels.length) {
                span.text(labels.join(', '))
                    .removeClass('text-muted')
                    .addClass('text-dark');
            } else {
                span.text('Select Branch(s)')
                    .removeClass('text-dark')
                    .addClass('text-muted');
            }
        }

        box.on('click', function (e) {

            e.stopPropagation();

            $('.custom-ms-panel').not(panel).hide();

            if (panel.is(':hidden')) {
                positionPanel(box, panel);
            }

            panel.toggle();
        });

        panel.on('change', '.branch-checkbox', function () {
            refresh();
        });

        panel.on('input', '.ms-search', function () {

            var q = $(this).val().toLowerCase();

            panel.find('.ms-option').each(function () {

                $(this).toggle(
                    $(this).text().toLowerCase().indexOf(q) > -1
                );

            });
        });

        panel.on('click', function (e) {
            e.stopPropagation();
        });

        return {

            reset: function () {

                panel.find('.branch-checkbox')
                    .prop('checked', false);

                hidden.val('');

                box.find('.ms-placeholder')
                    .text('Select Branch(s)')
                    .removeClass('text-dark')
                    .addClass('text-muted');
            },

            setChecked: function (ids) {

                if (!ids || !ids.length) return;

                ids.forEach(function (id) {

                    panel.find(
                        '.branch-checkbox[value="' + id + '"]'
                    ).prop('checked', true);

                });

                refresh();
            }
        };
    }

    // =========================================================
    //  INIT — ADD modal
    // =========================================================
    var addModelMS   = buildModelMS('add_modelDisplay',   'add_modelDropdown',   'add_modelsId');
    var addVariantMS = buildDynamicMS('add_variantDisplay', 'add_variantDropdown', 'add_variantsId', 'Select variant(s)');
    var addColourMS  = buildDynamicMS('add_colourDisplay',  'add_colourDropdown',  'add_coloursId',  'Select colour(s)');

    // =========================================================
    //  INIT — EDIT modal
    // =========================================================
    var editModelMS   = buildModelMS('edit_modelDisplay',   'edit_modelDropdown',   'edit_modelsId');
    var editVariantMS = buildDynamicMS('edit_variantDisplay', 'edit_variantDropdown', 'edit_variantsId', 'Select variant(s)');
    var editColourMS  = buildDynamicMS('edit_colourDisplay',  'edit_colourDropdown',  'edit_coloursId',  'Select colour(s)');

    var addBranchMS = buildBranchMS(
        'add_branchDisplay',
        'add_branchDropdown',
        'add_branchId'
    );

    var editBranchMS = buildBranchMS(
        'edit_branchDisplay',
        'edit_branchDropdown',
        'edit_branchId'
    );

    // =========================================================
    //  CLOSE ALL PANELS ON OUTSIDE CLICK / MODAL SCROLL
    // =========================================================
    $(document).on('click', function () { $('.custom-ms-panel').hide(); });
    $('.modal').on('scroll', function () { $('.custom-ms-panel').hide(); });

    // =========================================================
    //  CASCADING — ADD modal
    // =========================================================
    $('#add_modelsId').on('change', function () {
        var modelsId = $(this).val();
        addVariantMS.setOptions([], 'Select model first');
        addColourMS.setOptions([], 'Select variant first');
        if (!modelsId) return;

        $.get("{{ route('main-branch.scheme.variant.list') }}", { modelsId: modelsId })
            .done(function (rows) {
                addVariantMS.setOptions(
                    rows.map(function (v) { return { id: v.id, label: v.variantName }; }),
                    'No variants found'
                );
            });
    });

    $('#add_variantsId').on('change', function () {
        var variantsId = $(this).val();
        addColourMS.setOptions([], 'Select variant first');
        if (!variantsId) return;

        $.get("{{ route('main-branch.scheme.colour.list') }}", { variantsId: variantsId })
            .done(function (rows) {
                addColourMS.setOptions(
                    rows.map(function (c) { return { id: c.id, label: c.colourName }; }),
                    'No colours found'
                );
            });
    });

    // =========================================================
    //  CASCADING — EDIT modal
    // =========================================================
    $('#edit_modelsId').on('change', function () {
        var modelsId = $(this).val();
        editVariantMS.setOptions([], 'Select model first');
        editColourMS.setOptions([], 'Select variant first');
        if (!modelsId) return;

        $.get("{{ route('main-branch.scheme.variant.list') }}", { modelsId: modelsId })
            .done(function (rows) {
                editVariantMS.setOptions(
                    rows.map(function (v) { return { id: v.id, label: v.variantName }; }),
                    'No variants found'
                );
            });
    });

    $('#edit_variantsId').on('change', function () {
        var variantsId = $(this).val();
        editColourMS.setOptions([], 'Select variant first');
        if (!variantsId) return;

        $.get("{{ route('main-branch.scheme.colour.list') }}", { variantsId: variantsId })
            .done(function (rows) {
                editColourMS.setOptions(
                    rows.map(function (c) { return { id: c.id, label: c.colourName }; }),
                    'No colours found'
                );
            });
    });

    // =========================================================
    //  RESET ADD MODAL ON CLOSE
    // =========================================================
    $('#add-scheme').on('hidden.bs.modal', function () {
        addModelMS.reset();
        addVariantMS.reset();
        addColourMS.reset();
        addBranchMS.reset();
        $('#addSchemeForm')[0].reset();
        $('#addSchemeForm').validate().resetForm();
        $('#addSchemeForm .is-valid, #addSchemeForm .is-invalid').removeClass('is-valid is-invalid');
        $('#addSchemeForm [id$="-error"]').addClass('d-none').text('');
    });

    // =========================================================
    //  DATATABLE
    // =========================================================
    if ($.fn.DataTable.isDataTable('#schemeTable')) {
        $('#schemeTable').DataTable().destroy();
    }

    var table = $('#schemeTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('main-branch.scheme.data') }}",
        columns: [
            {
                data: null, orderable: false, searchable: false,
                render: function (d, t, r, m) { return m.row + m.settings._iDisplayStart + 1; }
            },
            {
                data: null, orderable: false, searchable: false,
                className: 'text-center action-table-data',
                render: function (data, type, row) {
                    var enc = row.encrypted_id;
                    return '<div class="edit-delete-action">' +
                        '<a class="me-2 p-2 edit-scheme-btn" href="#" data-id="' + enc + '"><i data-feather="edit"></i></a>' +
                        '<a class="p-2 delete-scheme-btn" href="#" data-id="' + enc + '"><i data-feather="trash-2"></i></a>' +
                        '</div>';
                }
            },
            { data: 'descriptionScheme', name: 'descriptionScheme' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    return `
                        <div class="wrap-250"> ${row.modelName}</div>
                    `;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    return `
                        <div class="wrap-250"> ${row.variantName}</div>
                    `;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    return `
                        <div class="wrap-250"> ${row.colourName}</div>
                    `;
                }
            },
            { data: 'schemeTypeName', name: 'schemeTypeName' },
            { data: 'schemeAmount',   name: 'schemeAmount' },
            { data: 'fromDate',       name: 'fromDate' },
            { data: 'toDate',         name: 'toDate' },
            {
                data: 'status', name: 'status', className: 'text-center',
                render: function (d) {
                    return '<span class="badge ' + (d === 'Active' ? 'bg-success' : 'bg-danger') + '">' + d + '</span>';
                }
            },
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 70, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        },
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    $('#refreshBtn').on('click', function () { table.ajax.reload(null, false); });

    // =========================================================
    //  ADD SCHEME — VALIDATION & SUBMIT
    // =========================================================
    $('#addSchemeForm').validate({
        rules: {
            modelsId:     { required: true },
            variantsId:   { required: true },
            coloursId:    { required: true },
            branchId: { required:true },
            schemetypeId: { required: true },
            descriptionScheme: { required: true },
            fromDate:     { required: true },
            toDate:       { required: true },
            schemeAmount: { required: true, number: true },
        },
        messages: {
            modelsId:     { required: 'Please select Model' },
            variantsId:   { required: 'Please select Variant' },
            coloursId:    { required: 'Please select Colour' },
            branchId: { required:'Please select Branch' },
            schemetypeId: { required: 'Please select Scheme Type' },
            descriptionScheme: { required: 'Please select description scheme' },
            fromDate:     { required: 'Please select From Date' },
            toDate:       { required: 'Please select To Date' },
            schemeAmount: { required: 'Please enter Scheme Amount', number: 'Numbers only' },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            var id     = element.attr('id') || element.attr('name');
            var target = $('#add-' + id + '-error');
            target.length
                ? target.removeClass('d-none').html(error.text())
                : error.insertAfter(element);
        },
        highlight:   function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            var id = el.id || el.name;
            $('#add-' + id + '-error').addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            if (!$('#add_modelsId').val()) {
                $('#add-add_modelsId-error').removeClass('d-none').text('Please select Model'); return;
            }
            if (!$('#add_variantsId').val()) {
                $('#add-add_variantsId-error').removeClass('d-none').text('Please select Variant'); return;
            }
            if (!$('#add_coloursId').val()) {
                $('#add-add_coloursId-error').removeClass('d-none').text('Please select Colour'); return;
            }

            var fd = new FormData(form);
            fd.set('status', $('#status-add').is(':checked') ? 1 : 0);

            $.ajax({
                url: "{{ route('main-branch.scheme.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#addSchemeSubmit').prop('disabled', true); },
                success: function (res) {
                    $('#add-scheme').modal('hide');
                    table.ajax.reload(null, false);
                    window.toastr ? toastr.success(res.success || 'Scheme added') : alert(res.success);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            var el = $('[name="' + k + '"]');
                            if (el.length) {
                                el.addClass('is-invalid');
                                var t = $('#add-' + (el.attr('id') || k) + '-error');
                                if (t.length) t.removeClass('d-none').text(errs[k][0]);
                            }
                        });
                    } else {
                        window.toastr ? toastr.error('Error adding scheme') : alert('Error adding scheme');
                    }
                },
                complete: function () { $('#addSchemeSubmit').prop('disabled', false); }
            });
        }
    });

    // =========================================================
    //  EDIT BUTTON — load existing data
    // =========================================================
    $('#schemeTable').on('click', '.edit-scheme-btn', function (e) {
        e.preventDefault();
        var enc = $(this).data('id');
        if (!enc) { toastr.error('Invalid ID'); return; }

        $.get('/main-branch/scheme/edit/' + enc).done(function (res) {
            var d = res.data || {};

            $('#edit_encrypted_id').val(enc);
            $('#edit_status').prop('checked', Number(d.status) === 1);
            
            $('#edit_schemetypeId').val(d.schemetypeId).trigger('change.select2');
            $('#edit_descriptionScheme').val(d.descriptionScheme).trigger('change.select2');
            $('#edit_schemeAmount').val(d.schemeAmount || '');
            $('#edit_fromDate').val(formatDate(d.fromDate) || '');
            $('#edit_toDate').val(formatDate(d.toDate) || '');

            var storedBranchIds = d.branchId
                    ? String(d.branchId).split(',')
                    : [];

                editBranchMS.reset();
                editBranchMS.setChecked(storedBranchIds);

            var storedModelIds   = d.modelsId  ? String(d.modelsId).split(',').map(function (s) { return s.trim(); }).filter(Boolean)  : [];
            var storedVariantIds = d.variantId  ? String(d.variantId).split(',').map(function (s) { return s.trim(); }).filter(Boolean) : [];
            var storedColourIds  = d.colourId   ? String(d.colourId).split(',').map(function (s) { return s.trim(); }).filter(Boolean)  : [];

            editModelMS.reset();
            editVariantMS.reset();
            editColourMS.reset();

            editModelMS.setChecked(storedModelIds);

            if (storedModelIds.length) {
                $.get("{{ route('main-branch.scheme.variant.list') }}", { modelsId: storedModelIds.join(',') })
                    .done(function (rows) {
                        editVariantMS.setOptions(
                            rows.map(function (v) { return { id: v.id, label: v.variantName }; }),
                            'No variants found'
                        );
                        editVariantMS.setChecked(storedVariantIds);

                        if (storedVariantIds.length) {
                            $.get("{{ route('main-branch.scheme.colour.list') }}", { variantsId: storedVariantIds.join(',') })
                                .done(function (colRows) {
                                    editColourMS.setOptions(
                                        colRows.map(function (c) { return { id: c.id, label: c.colourName }; }),
                                        'No colours found'
                                    );
                                    editColourMS.setChecked(storedColourIds);
                                });
                        }
                    });
            }

            $('#edit-scheme').modal('show');

        }).fail(function () { toastr.error('Unable to fetch data'); });
    });

    function formatDate(dateStr) {
        if (!dateStr) return '';
        var date  = dateStr.split(' ')[0];
        var parts = date.split('-');
        if (parts.length === 3 && parts[0].length === 4) {
            return parts[2] + '-' + parts[1] + '-' + parts[0];
        }
        return dateStr;
    }

    // =========================================================
    //  EDIT SCHEME — VALIDATION & SUBMIT
    // =========================================================
    $('#editSchemeForm').validate({
        rules: {
            modelsId:     { required: true },
            variantsId:   { required: true },
            coloursId:    { required: true },
            branchId: { required:true },
            schemetypeId: { required: true },
            descriptionScheme: { required: true },
            fromDate:     { required: true },
            toDate:       { required: true },
            schemeAmount: { required: true, number: true },
        },
        messages: {
            modelsId:     { required: 'Please select Model' },
            variantsId:   { required: 'Please select Variant' },
            coloursId:    { required: 'Please select Colour' },
            branchId: { required:'Please select Branch' },
            schemetypeId: { required: 'Please select Scheme Type' },
            descriptionScheme: { required: 'Please select description scheme' },
            fromDate:     { required: 'Please select From Date' },
            toDate:       { required: 'Please select To Date' },
            schemeAmount: { required: 'Please enter Scheme Amount', number: 'Numbers only' },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            var id     = element.attr('id') || element.attr('name');
            var target = $('#edit-' + id + '-error');
            target.length
                ? target.removeClass('d-none').html(error.text())
                : error.insertAfter(element);
        },
        highlight:   function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            var id = el.id || el.name;
            $('#edit-' + id + '-error').addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            if (!$('#edit_modelsId').val()) {
                $('#edit-edit_modelsId-error').removeClass('d-none').text('Please select Model'); return;
            }
            if (!$('#edit_variantsId').val()) {
                $('#edit-edit_variantsId-error').removeClass('d-none').text('Please select Variant'); return;
            }
            if (!$('#edit_coloursId').val()) {
                $('#edit-edit_coloursId-error').removeClass('d-none').text('Please select Colour'); return;
            }

            var fd  = new FormData(form);
            var enc = $('#edit_encrypted_id').val();
            if (!enc) { window.toastr ? toastr.error('Invalid record') : alert('Invalid record'); return; }

            fd.set('status', $('#edit_status').is(':checked') ? 1 : 0);

            $.ajax({
                url: '/main-branch/scheme/update/' + enc,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function () { $('#editSchemeSubmit').prop('disabled', true); },
                success: function (res) {
                    $('#edit-scheme').modal('hide');
                    $('#editSchemeForm')[0].reset();
                    $('#editSchemeForm').validate().resetForm();
                    $('#editSchemeForm .is-valid, #editSchemeForm .is-invalid').removeClass('is-valid is-invalid');
                    table.ajax.reload(null, false);
                    window.toastr ? toastr.success(res.success || 'Scheme updated') : alert(res.success);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            var el = $('[name="' + k + '"]');
                            if (el.length) {
                                el.addClass('is-invalid');
                                var t = $('#edit-' + (el.attr('id') || k) + '-error');
                                if (t.length) t.removeClass('d-none').text(errs[k][0]);
                            }
                        });
                    } else {
                        window.toastr ? toastr.error('Error updating scheme') : alert('Error updating scheme');
                    }
                },
                complete: function () { $('#editSchemeSubmit').prop('disabled', false); }
            });
        }
    });

    // =========================================================
    //  DELETE
    // =========================================================
    $('#schemeTable').on('click', '.delete-scheme-btn', function (e) {
        e.preventDefault();
        var enc = $(this).data('id');
        var url = "{{ url('main-branch/scheme/delete') }}/" + enc;

        Swal.fire({
            text: 'Are you sure you want to delete this scheme?',
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'No',
            confirmButtonText: 'Yes',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function (res) {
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

}); // end ready
</script>
@endpush