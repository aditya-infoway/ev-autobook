@extends('branch.layouts.app')
@section('title', 'Vehicle Stock Verify Items')

@section('content')
<style>
    .preview-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }
    .scheme-chip {
        background: #e7f1ff;
        color: #0d47a1;
        border: 1px solid #cfe2ff;
        border-radius: 12px;
        padding: 2px 9px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .no-scheme { color: #bbb; font-size: 12px; }
</style>
<div class="page-wrapper bg-light-blue">
    <!-- Main Wrapper -->
    <div class="main-wrapper  purchase-entry">
        <div class="page-header">
           <div class="add-item d-flex">
               <div class="page-title">
                   <div class="section-title mb-2">Vehicle Stock Verify Items</div>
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
       </div>
        <!-- Top Form Fields -->

        <!-- Items Table -->
        <div class="card-body p-0 purchase-entry">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 custom-table">
                    <thead class="custom-thead">
                        <!-- Row 1: Labels -->
                        <tr>
                            <th class="text-center">Action</th>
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
                            <th>MFG Batch Date</th>
                            <th>Batch Number</th>
                            <th>GRN Record Date</th>
                            <th>Metin</th>
                            <th>Guards</th>
                            <th>Mirror</th>
                            <th>Warranty Book</th>
                            <th>Tool Kit</th>
                            <th>Ledise Foot Rest</th>
                            <th>Odo Meter</th>
                            <th>Manual</th>
                            <th class="text-center">Images</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody style="text-align: left;">
                        @forelse($details as $item)
                            <tr>
                                <td class="text-center">
                                    @if($item['isVerify'] == 0)
                                        <button class="btn btn-sm btn-success border verify-btn me-2 fs-14" data-id="{{ $item['id'] }}">
                                            <i class="fa-regular fa-circle-check"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-sm border me-2 fs-14" disabled>
                                            <i class="fa-regular fa-circle-check"></i>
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
                                <td>{{ \Carbon\Carbon::parse($item['mfgBatchDate'])->format('d-m-Y') }}</td>
                                <td>{{ $item['batchNumber'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($item['grnRecordDate'])->format('d-m-Y') }}</td>
                                <td>{{ $item['metin'] }}</td>
                                <td>{{ $item['guards'] }}</td>
                                <td>{{ $item['mirror'] }}</td>
                                <td>{{ $item['warrantyBook'] }}</td>
                                <td>{{ $item['toolKit'] }}</td>
                                <td>{{ $item['lediseFootRest'] }}</td>
                                <td>{{ $item['odoMeter'] }}</td>
                                <td>{{ $item['manual'] }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info border viewImagesBtn me-2 fs-14"
                                        data-id="{{ $item['stocktransferdetailsId'] ?? $item['id'] }}"
                                        title="View Images">
                                        <i class="fa fa-image"></i>
                                    </button>
                                </td>
                                <td>
                                    @if($item['isVerify'] == 0)
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-success">Verify</span>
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

<!-- Image View Modal -->
<div class="modal fade" id="verifyImagesViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);">
                <h5 class="modal-title text-white"><i class="fa fa-car me-2"></i>Vehicle Details & Images</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">

                <!-- Vehicle Detail Images -->
                <div class="section-heading mb-2">
                    <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#2d6a9f;border-left:3px solid #2d6a9f;padding-left:8px;">Vehicle Images</span>
                </div>
                <div class="row g-3 mb-4" id="modalVehicleImgs"></div>

                <!-- Accessories Images -->
                <div class="section-heading mb-2">
                    <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#2d6a9f;border-left:3px solid #2d6a9f;padding-left:8px;">Accessories Images</span>
                </div>
                <div class="row g-3 mb-4" id="modalAccessoryImgs"></div>

                <!-- View Images -->
                <div class="section-heading mb-2">
                    <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#2d6a9f;border-left:3px solid #2d6a9f;padding-left:8px;">Vehicle View Images</span>
                </div>
                <div class="row g-3" id="modalViewImgs"></div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ===== Verify Detail Modal ===== -->
<div class="modal fade" id="verifyDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);">
                <h5 class="modal-title text-white"><i class="fa fa-car me-2"></i>Vehicle Stock Verify</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form id="verifyDetailForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="stocktransferdetailsId" id="vd_stocktransferdetailsId">

                <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">

                    <!-- ── Vehicle Details ── -->
                    <div class="mb-3">
                        <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#2d6a9f;border-left:3px solid #2d6a9f;padding-left:8px;">
                            Vehicle Details
                        </span>
                    </div>

                    <div class="row g-3" id="vd_vehicleFields">

                        @php
                        $vdFields = [
                            'chassisNo'  => ['label'=>'Chassis No',  'imgField'=>'chassisImage'],
                            'batteryNo'  => ['label'=>'Battery No',  'imgField'=>'batteryImage'],
                            'motorNo'    => ['label'=>'Motor No',    'imgField'=>'motorImage'],
                            'chargerNo'  => ['label'=>'Charger No',  'imgField'=>'chargerImage'],
                            'keyNo'      => ['label'=>'Key No',      'imgField'=>'keyImage'],
                        ];
                        @endphp

                        @foreach($vdFields as $fieldKey => $fieldMeta)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ $fieldMeta['label'] }} <span class="text-danger">*</span></label>

                            <!-- Read-only value -->
                            <input type="text" class="form-control mb-2 bg-light"
                                   id="vd_{{ $fieldKey }}" name="{{ $fieldKey }}"
                                   placeholder="--" readonly>

                            <!-- Verify / Not Verify radio -->
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input vd-radio" type="radio"
                                           name="vr_{{ $fieldKey }}"
                                           id="vr_{{ $fieldKey }}_verify"
                                           value="verify"
                                           data-imgfield="{{ $fieldMeta['imgField'] }}"
                                           checked>
                                    <label class="form-check-label text-success fw-semibold" for="vr_{{ $fieldKey }}_verify">
                                        Verify
                                    </label>
                                </div>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input vd-radio" type="radio"
                                           name="vr_{{ $fieldKey }}"
                                           id="vr_{{ $fieldKey }}_not"
                                           value="not_verify"
                                           data-imgfield="{{ $fieldMeta['imgField'] }}">
                                    <label class="form-check-label text-danger fw-semibold" for="vr_{{ $fieldKey }}_not">
                                        Not Verify
                                    </label>
                                </div>
                            </div>

                            <!-- Image upload (disabled by default, enabled on "Not Verify") -->
                            <div class="input-group vd-upload-box disabled-upload"
                                 id="vd_upload_{{ $fieldMeta['imgField'] }}"
                                 style="opacity:0.4;pointer-events:none;cursor:not-allowed;">
                                <input type="text" class="form-control bg-light"
                                       placeholder="No image selected" readonly
                                       id="vd_filename_{{ $fieldMeta['imgField'] }}">
                                <label class="input-group-text btn btn-outline-secondary"
                                       for="vd_file_{{ $fieldMeta['imgField'] }}"
                                       style="cursor:pointer;">
                                    <i class="fa fa-upload"></i>
                                </label>
                                <input type="file" class="d-none vd-file-input"
                                    name="{{ $fieldMeta['imgField'] }}"
                                    id="vd_file_{{ $fieldMeta['imgField'] }}"
                                    accept="image/*,application/pdf">
                            </div>
                            <div class="invalid-feedback d-none" id="vd_err_{{ $fieldMeta['imgField'] }}"></div>
                        </div>
                        @endforeach

                    </div>

                    <!-- ── Accessories ── -->
                    <div class="mt-4 mb-3">
                        <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#2d6a9f;border-left:3px solid #2d6a9f;padding-left:8px;">
                            Accessories
                        </span>
                    </div>

                    <div class="row g-3" id="vd_accessoriesRow">

                        @php
                        $vdAccessories = [
                            'metin'         => 'Metin',
                            'guards'        => 'Guards',
                            'mirror'        => 'Mirror',
                            'warrantyBook'  => 'Warranty Book',
                            'toolKit'       => 'Tool Kit',
                            'lediseFootRest'=> 'Ledise Foot Rest',
                            'odoMeter'      => 'Odo Meter',
                            'manual'        => 'Manual',
                        ];
                        @endphp

                        @foreach($vdAccessories as $accKey => $accLabel)
                        <div class="col-md-6" id="vd_acc_col_{{ $accKey }}">
                            <div class="border rounded p-3 h-100 bg-light">
                                <label class="form-label fw-semibold mb-2">
                                    {{ $accLabel }}
                                    <span class="badge ms-1 vd-acc-badge" id="vd_acc_badge_{{ $accKey }}">--</span>
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="form-check" id="vd_acc_check_wrap_{{ $accKey }}">
                                    <input class="form-check-input vd-acc-checkbox"
                                           type="checkbox"
                                           name="acc_verify_{{ $accKey }}"
                                           id="vd_acc_{{ $accKey }}"
                                           value="1">
                                    <label class="form-check-label" for="vd_acc_{{ $accKey }}">
                                        Verified present
                                    </label>
                                </div>

                                <!-- Show when accessory value is "No" -->
                                <div class="text-muted small d-none" id="vd_acc_na_{{ $accKey }}">
                                    <i class="fa fa-minus-circle me-1"></i>Not applicable (marked No)
                                </div>

                                <div class="invalid-feedback d-none" id="vd_acc_err_{{ $accKey }}"></div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                    <!-- ── Dealer Price Details (Read Only) ── -->
                    <div class="mt-4 mb-3">
                        <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#2d6a9f;border-left:3px solid #2d6a9f;padding-left:8px;">
                            Dealer Price Details
                        </span>
                    </div>

                    <div id="vd_subsidyBlock" class="mb-2"></div>

                    <div class="table-responsive mb-2">
                        <table class="table table-bordered table-sm align-middle" id="vd_breakdownTable" style="font-size:12.5px;">
                            <thead style="background:#f0f3f9;">
                                <tr>
                                    <th>Description</th>
                                    <th class="text-end">Basic Price</th>
                                    <th class="text-center">Tax %</th>
                                    <th class="text-center">Scheme</th>
                                    <th class="text-end">Discount</th>
                                    <th class="text-end">GST Amount</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody id="vd_breakdownBody"></tbody>
                            <tfoot>
                                <tr style="background:#f7f9fc;font-weight:700;">
                                    <td>TOTAL</td>
                                    <td class="text-end" id="vd_bd_totalBasic">0.00</td>
                                    <td colspan="2"></td>
                                    <td class="text-end" id="vd_bd_totalDiscount">0.00</td>
                                    <td class="text-end" id="vd_bd_totalGst">0.00</td>
                                    <td class="text-end" id="vd_bd_totalAmount">0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="text-end mb-3">
                        <span class="fw-semibold me-2">Dealer Price:</span>
                        <span class="fw-bold fs-15 tx-theme" id="vd_view_dealerPrice">-</span>
                    </div>

                </div><!-- /modal-body -->

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success" id="vd_submitBtn">
                        <i class="fa fa-check-circle me-1"></i> Submit Verify
                    </button>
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
        $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

        function fmtAmount(val) {
            const n = parseFloat(val);
            return isNaN(n) ? '-' : '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2 });
        }

        function fmtAmountWithTax(val, taxVal) {
            const n = parseFloat(val);
            const t = parseFloat(taxVal);
            if (isNaN(n)) return '-';
            return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2 }) + ' (' + (isNaN(t) ? 0 : t) + '%)';
        }

        // ================================================================
        // VERIFY BUTTON CLICK → Modal open with item data
        // ================================================================
        $(document).on('click', '.verify-btn', function () {
            const $btn = $(this);
            const itemId = $btn.data('id');

            // Reset form
            $('#vd_stocktransferdetailsId').val(itemId);
            $('input.vd-radio[value="verify"]').prop('checked', true);
            $('.vd-upload-box').css({ opacity: '0.4', pointerEvents: 'none' });
            $('.vd-file-input').val('');
            $('[id^="vd_filename_"]').val('');
            $('#verifyDetailForm .is-invalid').removeClass('is-invalid');
            $('#verifyDetailForm .invalid-feedback').addClass('d-none').text('');

            // AJAX se data fetch karo
            $.ajax({
                url: "{{ url('/branch/vehicle-stock-verify/detail') }}/" + itemId,
                type: 'GET',
                beforeSend: function () {
                    $('#vd_submitBtn').prop('disabled', true);
                },
                success: function (res) {
                    if (!res.data) {
                        toastr.error('Data not found');
                        return;
                    }

                    const d = res.data;

                    // Vehicle fields populate
                    $('#vd_chassisNo').val(d.chassisNo  || '');
                    $('#vd_batteryNo').val(d.batteryNo  || '');
                    $('#vd_motorNo').val(d.motorNo    || '');
                    $('#vd_chargerNo').val(d.chargerNo  || '');
                    $('#vd_keyNo').val(d.keyNo      || '');

                    // ── Dealer Price Details populate ──
                   buildBreakdownTable(d);

                    // ── Radio previous state restore ──
                    const radioMap = {
                        chassisNo : d.chassisNoStatus  || 'verify',
                        batteryNo : d.batteryNoStatus  || 'verify',
                        motorNo   : d.motorNoStatus    || 'verify',
                        chargerNo : d.chargerNoStatus  || 'verify',
                        keyNo     : d.keyNoStatus      || 'verify',
                    };

                    Object.keys(radioMap).forEach(function(fieldKey) {
                        const val = radioMap[fieldKey];
                        $(`input[name="vr_${fieldKey}"][value="${val}"]`).prop('checked', true);

                        // Upload box state sync
                        const imgFieldMap = {
                            chassisNo : 'chassisImage',
                            batteryNo : 'batteryImage',
                            motorNo   : 'motorImage',
                            chargerNo : 'chargerImage',
                            keyNo     : 'keyImage',
                        };
                        const imgField = imgFieldMap[fieldKey];
                        const $box = $(`#vd_upload_${imgField}`);

                        if (val === 'not_verify') {
                            $box.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
                        } else {
                            $box.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                        }
                    });

                    // ── Accessories populate ──
                    const accKeys = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];
                    const verifyColMap = {
                        metin          : 'verifyMetin',
                        guards         : 'verifyGuards',
                        mirror         : 'verifyMirror',
                        warrantyBook   : 'verifyWarrantyBook',
                        toolKit        : 'verifyToolKit',
                        lediseFootRest : 'verifyLediseFootRest',
                        odoMeter       : 'verifyOdoMeter',
                        manual         : 'verifyManual',
                    };

                    accKeys.forEach(function (key) {
                        const val   = d[key] || '';
                        const isYes = val.toLowerCase() === 'yes';

                        const $badge     = $(`#vd_acc_badge_${key}`);
                        const $checkWrap = $(`#vd_acc_check_wrap_${key}`);
                        const $naDiv     = $(`#vd_acc_na_${key}`);
                        const $checkbox  = $(`#vd_acc_${key}`);

                        if (isYes) {
                            $badge.text('Yes').removeClass('bg-danger bg-secondary').addClass('bg-success');
                            $checkWrap.removeClass('d-none');
                            $naDiv.addClass('d-none');

                            // Previous checkbox state restore
                            const prevChecked = d[verifyColMap[key]];
                            $checkbox.prop({
                                disabled : false,
                                checked  : prevChecked == 1,
                                required : true
                            });
                        } else {
                            $badge.text('No').removeClass('bg-success bg-secondary').addClass('bg-danger');
                            $checkWrap.addClass('d-none');
                            $naDiv.removeClass('d-none');
                            $checkbox.prop({ disabled: true, checked: false, required: false });
                        }

                        $(`#vd_acc_err_${key}`).addClass('d-none').text('');
                    });

                    $('#verifyDetailModal').modal('show');
                },
                error: function () {
                    toastr.error('Failed to load vehicle data');
                },
                complete: function () {
                    $('#vd_submitBtn').prop('disabled', false);
                }
            });
        });

        function num(v) {
            const n = parseFloat(v);
            return isNaN(n) ? 0 : n;
        }

        function buildBreakdownTable(d) {
            const schemeNames = d.schemeNames || {};

            // ── Ex-Showroom: quotation PDF jaisa ──
            const subsidy      = num(d.subsidy);
            const exTax        = num(d.exShowroomPriceTax);
            const exBasicFull  = num(d.exShowroomPrice);
            const exGstInclude = exBasicFull + (exBasicFull * exTax / 100);   // incl. GST
            const exAfterSub   = exGstInclude - subsidy;                      // subsidy block ke liye chahiye
            const exFinal      = num(d.exShowroomPriceAmount);                // stored final (net) amount
            const exBasicDisp  = Math.round((exFinal / (1 + exTax / 100)) * 100) / 100;   // Basic = Net ÷ (1 + tax/100)
            const exGst        = Math.round((exFinal - exBasicDisp) * 100) / 100;         // GST = Net - Basic

            const rowsAll = [
                { label: 'Sub Dealer Purchase Price', basic: exBasicDisp, tax: exTax, schemeId: d.exShowroomPriceSchemeId, discount: num(d.exShowroomPriceDiscount), gst: exGst, amount: exFinal, active: true },
                { label: 'Insurance', basic: num(d.insurance), tax: 0, schemeId: d.insuranceSchemeId, discount: num(d.insuranceDiscount), gst: num(d.insuranceGstAmount), amount: num(d.insuranceAmount), active: (d.insuranceActive ?? 1) == 1 },
                { label: 'Road Side Assistance', basic: num(d.roadSideAssistance), tax: num(d.roadSideAssistanceTax), schemeId: d.roadSideAssistanceSchemeId, discount: num(d.roadSideAssistanceDiscount), gst: num(d.roadSideAssistanceGstAmount), amount: num(d.roadSideAssistanceAmount), active: (d.roadSideAssistanceActive ?? 1) == 1 },
                { label: 'Battery Ex-Warranty (3+2)', basic: num(d.exWarranty3_2), tax: num(d.exWarranty3_2Tax), schemeId: d.exWarranty3_2SchemeId, discount: num(d.exWarranty3_2Discount), gst: num(d.exWarranty3_2GstAmount), amount: num(d.exWarranty3_2Amount), active: (d.exWarranty3_2Active ?? 1) == 1 },
                { label: 'Hypothecation Charge', basic: num(d.hypothecationCharge), tax: 0, schemeId: d.hypothecationChargeSchemeId, discount: num(d.hypothecationChargeDiscount), gst: num(d.hypothecationChargeGstAmount), amount: num(d.hypothecationChargeAmount), active: (d.hypothecationChargeActive ?? 1) == 1 },
                { label: 'PDI', basic: num(d.pdi), tax: num(d.pdiTax), schemeId: d.pdiSchemeId, discount: num(d.pdiDiscount), gst: num(d.pdiGstAmount), amount: num(d.pdiAmount), active: (d.pdiActive ?? 1) == 1 },
                { label: 'RTO & Registration Charge', basic: num(d.RTORegistrationCharge), tax: num(d.RTORegistrationChargeTax), schemeId: d.RTORegistrationChargeSchemeId, discount: num(d.RTORegistrationChargeDiscount), gst: num(d.RTORegistrationChargeGstAmount), amount: num(d.RTORegistrationChargeAmount), active: (d.RTORegistrationChargeActive ?? 1) == 1 },
                { label: 'HSRP Charge', basic: num(d.hsrpCharge), tax: num(d.hsrpChargeTax), schemeId: d.hsrpChargeSchemeId, discount: num(d.hsrpChargeDiscount), gst: num(d.hsrpChargeGstAmount), amount: num(d.hsrpChargeAmount), active: (d.hsrpChargeActive ?? 1) == 1 },
            ];

            const rows = rowsAll.filter(r => r.active);

            // ── Subsidy block (quotation PDF jaisa) ──
            if (subsidy > 0) {
                $('#vd_subsidyBlock').html(
                    '<table class="table table-bordered table-sm mb-0" style="font-size:12.5px;max-width:520px;">' +
                        '<tr style="background:#f0f3f9;"><th colspan="2">Subsidy Details</th></tr>' +
                        '<tr><td><strong>Sub Dealer Purchase Price (incl. GST)</strong></td><td class="text-end">' + exGstInclude.toFixed(2) + '</td></tr>' +
                        '<tr><td><strong>Subsidy</strong></td><td class="text-end">- ' + subsidy.toFixed(2) + '</td></tr>' +
                        '<tr><td><strong>Sub Dealer Purchase Price (After Subsidy)</strong></td><td class="text-end">' + exAfterSub.toFixed(2) + '</td></tr>' +
                    '</table>'
                );
            } else {
                $('#vd_subsidyBlock').html('');
            }

            let sumBasic = 0, sumDiscount = 0, sumGst = 0, sumAmount = 0, html = '';

            rows.forEach(function (row) {
                sumBasic += row.basic; sumDiscount += row.discount; sumGst += row.gst; sumAmount += row.amount;

                const schemeId   = parseInt(row.schemeId) || 0;
                const schemeName = schemeId ? (schemeNames[schemeId] || ('Scheme #' + schemeId)) : null;

                html += '<tr>' +
                    '<td>' + row.label + '</td>' +
                    '<td class="text-end">' + row.basic.toFixed(2) + '</td>' +
                    '<td class="text-center">' + (row.tax > 0 ? row.tax.toFixed(2) + '%' : '-') + '</td>' +
                    '<td class="text-center">' + (schemeName ? '<span class="scheme-chip">' + schemeName + '</span>' : '<span class="no-scheme">-</span>') + '</td>' +
                    '<td class="text-end">' + (row.discount > 0 ? row.discount.toFixed(2) : '-') + '</td>' +
                    '<td class="text-end">' + (row.gst > 0 ? row.gst.toFixed(2) : '-') + '</td>' +
                    '<td class="text-end"><strong>' + row.amount.toFixed(2) + '</strong></td>' +
                '</tr>';
            });

            const transportCharge = num(d.transportCharge);
            html += '<tr>' +
                '<td>Transport Charge</td>' +
                '<td class="text-end">' + transportCharge.toFixed(2) + '</td>' +
                '<td class="text-center">-</td>' +
                '<td class="text-center"><span class="no-scheme">-</span></td>' +
                '<td class="text-end">-</td>' +
                '<td class="text-end">-</td>' +
                '<td class="text-end"><strong>' + transportCharge.toFixed(2) + '</strong></td>' +
            '</tr>';

            const grandTotal = sumAmount + transportCharge;

            $('#vd_breakdownBody').html(html);
            $('#vd_bd_totalBasic').text((sumBasic + transportCharge).toFixed(2));
            $('#vd_bd_totalDiscount').text(sumDiscount.toFixed(2));
            $('#vd_bd_totalGst').text(sumGst.toFixed(2));
            $('#vd_bd_totalAmount').text(grandTotal.toFixed(2));

            $('#vd_view_dealerPrice').text('₹' + num(d.dealerPrice).toLocaleString('en-IN', { minimumFractionDigits: 2 }));
        }


        // ================================================================
        // Radio change → Upload box enable/disable
        // ================================================================
        $(document).on('change', '.vd-radio', function () {
            const imgField = $(this).data('imgfield');
            const $box = $(`#vd_upload_${imgField}`);
            const $fileInput = $(`#vd_file_${imgField}`);

            if ($(this).val() === 'not_verify') {
                $box.css({ opacity: '1', pointerEvents: 'auto', cursor: 'pointer' });
            } else {
                $box.css({ opacity: '0.4', pointerEvents: 'none', cursor: 'not-allowed' });
                $fileInput.val('');
                $(`#vd_filename_${imgField}`).val('');
                $(`#vd_err_${imgField}`).addClass('d-none').text('');
            }
        });


        // ================================================================
        // File selected → filename show
        // ================================================================
        $(document).on('change', '.vd-file-input', function () {
            const file = this.files[0];
            if (file) {
                const imgField = $(this).attr('id').replace('vd_file_', '');
                $(`#vd_filename_${imgField}`).val(file.name);
            }
        });


        // ================================================================
        // Form Submit with Validation
        // ================================================================
        $('#verifyDetailForm').on('submit', function (e) {
            e.preventDefault();

            let isValid = true;

            // Clear previous errors
            $(this).find('.is-invalid').removeClass('is-invalid');
            $(this).find('.invalid-feedback').addClass('d-none').text('');

            // 1. Vehicle fields: each "Not Verify" must have image
            const vdImgFields = ['chassisImage','batteryImage','motorImage','chargerImage','keyImage'];
            const vdRadioMap  = {
                chassisImage : 'chassisNo',
                batteryImage : 'batteryNo',
                motorImage   : 'motorNo',
                chargerImage : 'chargerNo',
                keyImage     : 'keyNo',
            };

            vdImgFields.forEach(function (imgField) {
                const fieldKey   = vdRadioMap[imgField];
                const radioVal   = $(`input[name="vr_${fieldKey}"]:checked`).val();
                const $fileInput = $(`#vd_file_${imgField}`);
                const $errDiv    = $(`#vd_err_${imgField}`);

                // Radio required check
                if (!radioVal) {
                    isValid = false;
                    $(`input[name="vr_${fieldKey}"]`).addClass('is-invalid');
                    $errDiv.removeClass('d-none').text('Please select Verify or Not Verify.');
                }

                // If "Not Verify" → image required
                if (radioVal === 'not_verify') {
                    if (!$fileInput[0].files || $fileInput[0].files.length === 0) {
                        isValid = false;
                        $fileInput.addClass('is-invalid');
                        $errDiv.removeClass('d-none').text('Please upload image for Not Verify.');
                    } else {
                        const type = $fileInput[0].files[0].type;
                        if (!/^image\//.test(type) && type !== 'application/pdf') {
                            isValid = false;
                            $fileInput.addClass('is-invalid');
                            $errDiv.removeClass('d-none').text('Only image or PDF files allowed.');
                        }
                    }
                }
            });

            // 2. Accessories checkboxes (only "Yes" ones are required)
            const accKeys = ['metin','guards','mirror','warrantyBook','toolKit','lediseFootRest','odoMeter','manual'];
            accKeys.forEach(function (key) {
                const $checkbox = $(`#vd_acc_${key}`);
                if ($checkbox.prop('disabled')) return; // "No" wale skip

                if (!$checkbox.is(':checked')) {
                    isValid = false;
                    $checkbox.addClass('is-invalid');
                    $(`#vd_acc_err_${key}`).removeClass('d-none').text('Please verify this accessory.');
                }
            });

            if (!isValid) {
                // Scroll to first error
                const $first = $('#verifyDetailForm .is-invalid').first();
                if ($first.length) {
                    $('#verifyDetailModal .modal-body').animate({
                        scrollTop: $first.offset().top - $('#verifyDetailModal .modal-body').offset().top + $('#verifyDetailModal .modal-body').scrollTop() - 20
                    }, 300);
                }
                return;
            }

            // ── AJAX Submit ──
            const fd = new FormData(this);
            const stockId = $('#vd_stocktransferdetailsId').val();

            $('#vd_submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');

            $.ajax({
                url: "{{ url('/branch/vehicle-stock-verify/status') }}/" + stockId,
                type: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function (res) {
                    $('#verifyDetailModal').modal('hide');
                    toastr.success(res.success || 'Verified successfully');
                    setTimeout(() => { location.reload(); }, 500);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (k) {
                            const $el = $(`[name="${k}"]`);
                            if ($el.length) {
                                $el.addClass('is-invalid');
                                $(`#vd_err_${k}`).removeClass('d-none').text(errs[k][0]);
                            }
                        });
                    } else {
                        toastr.error('Verification failed. Please try again.');
                    }
                },
                complete: function () {
                    $('#vd_submitBtn').prop('disabled', false).html('<i class="fa fa-check-circle me-1"></i> Submit Verify');
                }
            });
        });

        const imgLabels = {
            chassisImage:'Chassis',
            batteryImage:'Battery',
            motorImage:'Motor',
            chargerImage:'Charger',
            keyImage:'Key',
            metinImage:'Metin',
            guardsImage:'Guards',
            mirrorImage:'Mirror',
            warrantyBookImage:'Warranty Book',
            toolKitImage:'Tool Kit',
            lediseFootRestImage:'Foot Rest',
            odoMeterImage:'Odo Meter',
            manualImage:'Manual',
            leftImage:'Left View',
            rightImage:'Right View',
            topImage:'Top View',
            bottomImage:'Bottom View'
        };

        const vehicleImgFields = [
            'chassisImage',
            'batteryImage',
            'motorImage',
            'chargerImage',
            'keyImage'
        ];

        const accessoryImgFields = [
            'metinImage',
            'guardsImage',
            'mirrorImage',
            'warrantyBookImage',
            'toolKitImage',
            'lediseFootRestImage',
            'odoMeterImage',
            'manualImage'
        ];

        const viewImgFields = [
            'leftImage',
            'rightImage',
            'topImage',
            'bottomImage'
        ];

        function buildImgSection(fields, data, containerId) {

            let html = '';
            const baseUrl = "{{ asset('upload/vehicle_purchase') }}/";

            fields.forEach(function(fn) {

                const file = data[fn];

                // title related value
                let value = '-';

                switch(fn) {

                    case 'chassisImage':
                        value = data.chassisNo || '-';
                        break;

                    case 'batteryImage':
                        value = data.batteryNo || '-';
                        break;

                    case 'motorImage':
                        value = data.motorNo || '-';
                        break;

                    case 'chargerImage':
                        value = data.chargerNo || '-';
                        break;

                    case 'keyImage':
                        value = data.keyNo || '-';
                        break;

                    case 'metinImage':
                        value = data.metin || '-';
                        break;

                    case 'guardsImage':
                        value = data.guards || '-';
                        break;

                    case 'mirrorImage':
                        value = data.mirror || '-';
                        break;

                    case 'warrantyBookImage':
                        value = data.warrantyBook || '-';
                        break;

                    case 'toolKitImage':
                        value = data.toolKit || '-';
                        break;

                    case 'lediseFootRestImage':
                        value = data.lediseFootRest || '-';
                        break;

                    case 'odoMeterImage':
                        value = data.odoMeter || '-';
                        break;

                    case 'manualImage':
                        value = data.manual || '-';
                        break;

                    case 'leftImage':
                        value = 'Vehicle Left Side';
                        break;

                    case 'rightImage':
                        value = 'Vehicle Right Side';
                        break;

                    case 'topImage':
                        value = 'Vehicle Top Side';
                        break;

                    case 'bottomImage':
                        value = 'Vehicle Bottom Side';
                        break;
                }

                html += `
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">

                        <div style="
                            border:1px solid #dce3ea;
                            border-radius:12px;
                            overflow:hidden;
                            background:#ffffff;
                            box-shadow:0 2px 10px rgba(0,0,0,0.06);
                            transition:0.3s;
                            height:100%;
                        ">

                            <!-- Header -->
                            <div style="
                                background:linear-gradient(135deg,#f8fbff,#eef5fc);
                                padding:10px;
                                border-bottom:1px solid #e4e9ef;
                            ">

                                <!-- Title -->
                                <div style="
                                    font-size:11px;
                                    font-weight:700;
                                    color:#6b7280;
                                    text-transform:uppercase;
                                    letter-spacing:0.5px;
                                    margin-bottom:4px;
                                ">
                                    ${imgLabels[fn]}
                                </div>

                                <!-- Data -->
                                <div style="
                                    font-size:14px;
                                    font-weight:700;
                                    color:#111827;
                                    word-break:break-word;
                                    line-height:1.4;
                                ">
                                    ${value}
                                </div>

                            </div>

                            <!-- Image Area -->
                            <div style="padding:10px;">

                `;

                if (file) {

                    const ext = file.split('.').pop().toLowerCase();
                    const isPdf = ext === 'pdf';

                    if (isPdf) {
                        html += `

                            <div 
                                onclick="window.open('${baseUrl + file}', '_blank')"
                                style="
                                    height:180px;
                                    border:1px solid #ddd;
                                    border-radius:8px;
                                    display:flex;
                                    flex-direction:column;
                                    align-items:center;
                                    justify-content:center;
                                    background:#fafafa;
                                    cursor:pointer;
                                "
                            >
                                <i class="fa fa-file-pdf-o" style="font-size:48px;color:#dc3545;"></i>
                                <span style="font-size:12px;color:#6b7280;margin-top:6px;">Click to view PDF</span>
                            </div>

                            <a 
                                href="${baseUrl + file}" 
                                download="${fn}.pdf"
                                class="btn btn-sm btn-outline-danger mt-2 w-100"
                            >
                                <i class="fa fa-download me-1"></i>
                                Download PDF
                            </a>

                        `;
                    } else {
                        html += `

                            <img 
                                src="${baseUrl + file}" 
                                class="preview-img"
                                style="
                                    width:100%;
                                    height:180px;
                                    object-fit:cover;
                                    border-radius:8px;
                                    border:1px solid #ddd;
                                "
                            >

                            <a 
                                href="${baseUrl + file}" 
                                download="${fn}.jpg"
                                class="btn btn-sm btn-primary mt-2 w-100"
                            >
                                <i class="fa fa-download me-1"></i>
                                Download
                            </a>

                        `;
                    }

                } else {

                    html += `

                        <div style="
                            height:180px;
                            border:2px dashed #d1d5db;
                            border-radius:8px;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:#9ca3af;
                            font-size:13px;
                            background:#fafafa;
                        ">
                            Not Uploaded
                        </div>

                    `;
                }

                html += `

                            </div>

                        </div>

                    </div>
                `;
            });

            $(containerId).html(
                html || `
                    <div class="col-12 text-center text-muted">
                        No Images Found
                    </div>
                `
            );
        }

        $(document).on('click', '.viewImagesBtn', function () {
            const detailId = $(this).data('id');

            $.ajax({
                url: "{{ url('/branch/vehicle-stock-verify/images') }}/" + detailId,
                type: "GET",
                success: function(res) {
                    if (!res.data) { toastr.error('Images not found'); return; }
                    const d = res.data;

                    // ── Images ──────────────────────────────────────
                    buildImgSection(vehicleImgFields,   d, '#modalVehicleImgs');
                    buildImgSection(accessoryImgFields, d, '#modalAccessoryImgs');
                    buildImgSection(viewImgFields,      d, '#modalViewImgs');

                    $('#verifyImagesViewModal').modal('show');
                },
                error: function() {
                    toastr.error('Failed to load images');
                }
            });
        });

        function formatDisplayDate(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return String(d.getDate()).padStart(2,'0') + '-' +
                String(d.getMonth()+1).padStart(2,'0') + '-' +
                d.getFullYear();
        }

    }); // end ready
</script>
@endpush