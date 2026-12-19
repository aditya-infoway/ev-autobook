@extends('employee.layouts.app')
@section('title', 'Stock Transfer Details')

@section('content')
<style>
    .step-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        padding: 16px;
        margin-bottom: 24px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    }
    .step-nav-counter {
        font-size: 14px;
        font-weight: 700;
        color: #003399;
        min-width: 140px;
        text-align: center;
    }
    .step-nav .btn {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .step-nav .btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .detail-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        margin-bottom: 24px;
        overflow: hidden;
    }
    .detail-card-header {
        background: linear-gradient(135deg, #003399 0%, #0244c7 100%);
        color: white;
        padding: 14px 20px;
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 0;
    }
    .info-item {
        padding: 14px 20px;
        border-bottom: 1px solid #f0f0f0;
        border-right: 1px solid #f0f0f0;
    }
    .info-item:last-child { border-right: none; }
    .info-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #222;
    }
    .vehicle-item-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .vehicle-item-header {
        background: #f7f9fc;
        border-bottom: 1px solid #e8e8e8;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .badge-item { 
        background: #1e3a5f; 
        color: white; 
        padding: 4px 12px; 
        border-radius: 20px; 
        font-size: 12px; 
        font-weight: 600;
    }
    .img-upload-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px;
        padding: 16px;
    }
    .img-box {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e0e0e0;
        background: #fafafa;
    }
    .img-box-label {
        font-size: 11px;
        font-weight: 600;
        color: #555;
        text-align: center;
        padding: 6px 4px 4px;
        background: #f5f5f5;
        border-bottom: 1px solid #e8e8e8;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .img-box img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .img-box img:hover { transform: scale(1.03); }
    .img-box-empty {
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ccc;
        font-size: 12px;
        flex-direction: column;
        gap: 4px;
    }
    .section-divider {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #003399;
        padding: 12px 18px 6px;
        border-top: 1px solid #f0f0f0;
        margin-top: 4px;
    }
    .fields-row {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 0;
        padding: 0 10px 10px;
    }
    .field-chip {
        padding: 8px 10px;
        margin: 4px;
        background: #f7f9fc;
        border-radius: 6px;
        border: 1px solid #eaecef;
    }
    .field-chip .lbl { font-size: 10px; color: #999; font-weight: 600; text-transform: uppercase; }
    .field-chip .val { font-size: 13px; color: #333; font-weight: 600; margin-top: 2px; }
    .field-chip .val.empty { color: #ccc; font-style: italic; font-weight: 400; }

    /* Breakdown table (subsidy / scheme / discount / gst / amount) */
    .breakdown-table-wrap { padding: 0 18px 16px; }
    .breakdown-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }
    .breakdown-table th {
        background: #f0f3f9;
        color: #333;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-weight: 700;
        padding: 8px 10px;
        border: 1px solid #e6e9ef;
        text-align: left;
    }
    .breakdown-table td {
        padding: 8px 10px;
        border: 1px solid #e6e9ef;
        vertical-align: middle;
    }
    .breakdown-table td.text-end { text-align: right; }
    .breakdown-table td.text-center { text-align: center; }
    .breakdown-table tr.total-row td {
        background: #f7f9fc;
        font-weight: 700;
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
    .subsidy-note {
        font-size: 11px;
        color: #c0392b;
        margin-top: 2px;
    }

    /* Lightbox */
    #lightbox { display:none; position:fixed; top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.88);z-index:9999;align-items:center;justify-content:center; }
    #lightbox.active { display:flex; }
    #lightbox img { max-width:90vw; max-height:88vh; border-radius:8px; box-shadow:0 8px 40px rgba(0,0,0,0.6); }
    #lightbox .lb-close { position:fixed;top:20px;right:28px;color:white;font-size:32px;cursor:pointer;z-index:10000; }
    #lightbox .lb-download { position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#003399;color:white;padding:8px 22px;border-radius:20px;text-decoration:none;font-size:14px; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">

        {{-- Page Header --}}
        <div class="page-header mb-3">
            <div class="page-title">
                <div class="section-title mb-0">Stock Transfer Details</div>
            </div>
             <div class="page-btn">
                <a href="{{ $backUrl ?? route('employee.salesexecutive.vehicle-stock-transfer') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        {{-- Transfer Info --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="ti ti-transfer"></i>
                Transfer Information &nbsp;
                <span class="badge bg-light text-dark ms-2">{{ $transfer->stockTransferCode }}</span>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Transfer Code</div>
                    <div class="info-value">{{ $transfer->stockTransferCode }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Transfer Date</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($transfer->date)->format('d-m-Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Entry Date</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($transfer->entryDate)->format('d-m-Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Branch Name</div>
                    <div class="info-value">{{ $transfer->branchName ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Branch Code</div>
                    <div class="info-value">{{ $transfer->branchCode ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Owner Name</div>
                    <div class="info-value">{{ $transfer->accountName ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Mobile No</div>
                    <div class="info-value">{{ $transfer->mobileNo ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Address</div>
                    <div class="info-value">{{ $transfer->address1 ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Total Vehicles</div>
                    <div class="info-value text-primary">{{ $items->count() }}</div>
                </div>
            </div>
        </div>

        {{-- =====================================================
             STEP 1 : Vehicle Items TABLE (saari items ek table me)
             ===================================================== --}}
        <div id="summarySection">
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="ti ti-car"></i> Vehicle Items
                    <span class="badge bg-light text-dark ms-2">{{ $items->count() }} Vehicles</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th class="text-end">Dealer Price</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $i => $row)
                            @php
                                // Priority: GRN Verify (branch ne verify kiya) > Verified (super admin) > Pending
                                if ((int)($row->superAdminVerify ?? 0) === 2) {
                                    $statusText  = 'Rejected';
                                    $statusClass = 'bg-danger';
                                } elseif ((int)($row->isVerify ?? 0) === 1) {
                                    $statusText  = 'GRN Verify';
                                    $statusClass = 'bg-success';
                                } elseif ((int)($row->superAdminVerify ?? 0) === 1) {
                                    $statusText  = 'Verified';
                                    $statusClass = 'bg-info';
                                } else {
                                    $statusText  = 'Pending';
                                    $statusClass = 'bg-warning text-dark';
                                }
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->itemName ?? '-' }}</td>
                                <td>{{ $row->modelName ?? '-' }}</td>
                                <td>{{ $row->variantName ?? '-' }}</td>
                                <td>{{ $row->colourName ?? '-' }}</td>
                                <td>{{ $row->chassisNo ?? '-' }}</td>
                                <td>{{ $row->batteryNo ?? '-' }}</td>
                                <td>{{ $row->motorNo ?? '-' }}</td>
                                <td class="text-end">{{ number_format((float)($row->dealerPrice ?? 0), 2) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="10" class="text-center text-muted">No items found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($items->count() > 0)
            <div class="step-nav">
                <button type="button" class="btn btn-primary" onclick="showVehicleStep(0)">
                    Next <i class="ti ti-chevron-right"></i>
                </button>
            </div>
            @endif
        </div>

        {{-- =====================================================
             STEP 2+ : Ek-ek item ki detail (Previous / Next)
             ===================================================== --}}
        <div id="detailSection" style="display:none;">

            <div class="detail-card-header mb-3" style="border-radius:10px;">
                <i class="ti ti-car"></i>
                Vehicle Item Details ({{ $items->count() }})
            </div>

            <div id="vehicleItemsWrapper">
                @foreach($items as $index => $item)
                <div class="vehicle-item-card" data-step-index="{{ $index }}" style="display:none;">

                    {{-- Item Header --}}
                    <div class="vehicle-item-header">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge-item">#{{ $index + 1 }}</span>
                            <strong style="font-size:15px;">{{ $item->itemName ?? 'N/A' }}</strong>
                            @if($item->itemCode)
                                <span class="badge bg-secondary">{{ $item->itemCode }}</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            @if($item->modelName)
                                <span class="badge bg-info">{{ $item->modelName }}</span>
                            @endif
                            @if($item->variantName)
                                <span class="badge bg-warning text-dark">{{ $item->variantName }}</span>
                            @endif
                            @if($item->colourName)
                                <span class="badge bg-success">{{ $item->colourName }}</span>
                            @endif
                        </div>
                    </div>

                    {{--
                        PRICE BREAKDOWN (Ex-showroom, Insurance, RSA, Ex-Warranty,
                        Hypothecation, RTO, HSRP) — Basic, Subsidy, Tax%, Scheme,
                        Discount, GST Amount and final Amount.
                    --}}
                    @php
                        $num = fn($v) => is_numeric($v) ? (float)$v : 0;
                        $isActive = fn($v) => is_null($v) ? true : ((int)$v === 1);

                        $schemeNameMap = [
                            ($item->exShowroomPriceSchemeId ?? 0)      => $item->exShowroomPriceSchemeName      ?? null,
                            ($item->insuranceSchemeId ?? 0)             => $item->insuranceSchemeName             ?? null,
                            ($item->roadSideAssistanceSchemeId ?? 0)    => $item->roadSideAssistanceSchemeName    ?? null,
                            ($item->RTORegistrationChargeSchemeId ?? 0) => $item->RTORegistrationChargeSchemeName ?? null,
                            ($item->exWarranty3_2SchemeId ?? 0)         => $item->exWarranty3_2SchemeName         ?? null,
                            ($item->hypothecationChargeSchemeId ?? 0)   => $item->hypothecationChargeSchemeName   ?? null,
                            ($item->hsrpChargeSchemeId ?? 0)            => $item->hsrpChargeSchemeName            ?? null,
                        ];

                        // ── Ex-Showroom: quotation PDF jaisa ──
                        $subsidy      = $num($item->subsidy ?? 0);
                        $exTax        = $num($item->exShowroomPriceTax ?? 0);
                        $exBasicFull  = $num($item->exShowroomPrice ?? 0);
                        $exGstInclude = $exBasicFull + ($exBasicFull * $exTax / 100);
                        $exAfterSub   = $exGstInclude - $subsidy;
                        $exFinal      = $num($item->exShowroomPriceAmount ?? 0);
                        $exBasicDisp  = round($exFinal / (1 + ($exTax / 100)), 2);
                        $exGst        = round($exFinal - $exBasicDisp, 2);

                        $breakdownRowsAll = [
                            [
                                'label' => 'Sub Dealer Purchase Price', 'isEx' => true,
                                'basic' => $exBasicDisp, 'tax' => $exTax,
                                'schemeId' => $item->exShowroomPriceSchemeId ?? 0,
                                'discount' => $item->exShowroomPriceDiscount ?? 0,
                                'gst' => $exGst, 'amount' => $exFinal, 'active' => true,
                            ],
                            [
                                'label' => 'Insurance', 'isEx' => false,
                                'basic' => $item->insurance ?? 0, 'tax' => 0,
                                'schemeId' => $item->insuranceSchemeId ?? 0,
                                'discount' => $item->insuranceDiscount ?? 0,
                                'gst' => $item->insuranceGstAmount ?? 0,
                                'amount' => $item->insuranceAmount ?? 0,
                                'active' => $isActive($item->insuranceActive ?? 1),
                            ],
                            [
                                'label' => 'Road Side Assistance', 'isEx' => false,
                                'basic' => $item->roadSideAssistance ?? 0, 'tax' => $item->roadSideAssistanceTax ?? 0,
                                'schemeId' => $item->roadSideAssistanceSchemeId ?? 0,
                                'discount' => $item->roadSideAssistanceDiscount ?? 0,
                                'gst' => $item->roadSideAssistanceGstAmount ?? 0,
                                'amount' => $item->roadSideAssistanceAmount ?? 0,
                                'active' => $isActive($item->roadSideAssistanceActive ?? 1),
                            ],
                            [
                                'label' => 'Battery Ex-Warranty (3+2)', 'isEx' => false,
                                'basic' => $item->exWarranty3_2 ?? 0, 'tax' => $item->exWarranty3_2Tax ?? 0,
                                'schemeId' => $item->exWarranty3_2SchemeId ?? 0,
                                'discount' => $item->exWarranty3_2Discount ?? 0,
                                'gst' => $item->exWarranty3_2GstAmount ?? 0,
                                'amount' => $item->exWarranty3_2Amount ?? 0,
                                'active' => $isActive($item->exWarranty3_2Active ?? 1),
                            ],
                            [
                                'label' => 'Hypothecation Charge', 'isEx' => false,
                                'basic' => $item->hypothecationCharge ?? 0, 'tax' => 0,
                                'schemeId' => $item->hypothecationChargeSchemeId ?? 0,
                                'discount' => $item->hypothecationChargeDiscount ?? 0,
                                'gst' => $item->hypothecationChargeGstAmount ?? 0,
                                'amount' => $item->hypothecationChargeAmount ?? 0,
                                'active' => $isActive($item->hypothecationChargeActive ?? 1),
                            ],
                            [
                                'label' => 'PDI', 'isEx' => false,
                                'basic' => $item->pdi ?? 0, 'tax' => $item->pdiTax ?? 0,
                                'schemeId' => $item->pdiSchemeId ?? 0,
                                'discount' => $item->pdiDiscount ?? 0,
                                'gst' => $item->pdiGstAmount ?? 0,
                                'amount' => $item->pdiAmount ?? 0,
                                'active' => $isActive($item->pdiActive ?? 1),
                            ],
                            [
                                'label' => 'RTO & Registration Charge', 'isEx' => false,
                                'basic' => $item->RTORegistrationCharge ?? 0, 'tax' => $item->RTORegistrationChargeTax ?? 0,
                                'schemeId' => $item->RTORegistrationChargeSchemeId ?? 0,
                                'discount' => $item->RTORegistrationChargeDiscount ?? 0,
                                'gst' => $item->RTORegistrationChargeGstAmount ?? 0,
                                'amount' => $item->RTORegistrationChargeAmount ?? 0,
                                'active' => $isActive($item->RTORegistrationChargeActive ?? 1),
                            ],
                            [
                                'label' => 'HSRP Charge', 'isEx' => false,
                                'basic' => $item->hsrpCharge ?? 0, 'tax' => $item->hsrpChargeTax ?? 0,
                                'schemeId' => $item->hsrpChargeSchemeId ?? 0,
                                'discount' => $item->hsrpChargeDiscount ?? 0,
                                'gst' => $item->hsrpChargeGstAmount ?? 0,
                                'amount' => $item->hsrpChargeAmount ?? 0,
                                'active' => $isActive($item->hsrpChargeActive ?? 1),
                            ],
                        ];

                        $breakdownRows = array_values(array_filter($breakdownRowsAll, fn($r) => $r['active']));

                        $sumBasic = $sumDiscount = $sumGst = $sumAmount = 0;
                        foreach ($breakdownRows as $r) {
                            $sumBasic    += $num($r['basic']);
                            $sumDiscount += $num($r['discount']);
                            $sumGst      += $num($r['gst']);
                            $sumAmount   += $num($r['amount']);
                        }

                        $transportCharge = $num($item->transportCharge ?? 0);
                        $grandTotal      = $sumAmount + $transportCharge;
                    @endphp

                    <div class="section-divider">Price Breakdown</div>
                    <div class="breakdown-table-wrap">

                        {{-- Subsidy block --}}
                        @if($subsidy > 0)
                        <table class="breakdown-table mb-3" style="max-width:520px;">
                            <tr><th colspan="2">Subsidy Details</th></tr>
                            <tr><td><strong>Sub Dealer Purchase Price (incl. GST)</strong></td>
                                <td class="text-end">{{ number_format($exGstInclude, 2) }}</td></tr>
                            <tr><td><strong>Subsidy</strong></td>
                                <td class="text-end">- {{ number_format($subsidy, 2) }}</td></tr>
                            <tr><td><strong>Sub Dealer Purchase Price (After Subsidy)</strong></td>
                                <td class="text-end">{{ number_format($exAfterSub, 2) }}</td></tr>
                        </table>
                        @endif

                        <table class="breakdown-table">
                            <thead>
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
                            <tbody>
                                @foreach($breakdownRows as $row)
                                @php
                                    $schemeId   = (int) ($row['schemeId'] ?? 0);
                                    $schemeName = $schemeId ? ($schemeNameMap[$schemeId] ?? ('Scheme #' . $schemeId)) : null;
                                @endphp
                                <tr>
                                    <td>{{ $row['label'] }}</td>
                                    <td class="text-end">{{ number_format($num($row['basic']), 2) }}</td>
                                    <td class="text-center">{{ $num($row['tax']) > 0 ? number_format($num($row['tax']), 2) . '%' : '-' }}</td>
                                    <td class="text-center">
                                        @if($schemeName)
                                            <span class="scheme-chip">{{ $schemeName }}</span>
                                        @else
                                            <span class="no-scheme">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ $num($row['discount']) > 0 ? number_format($num($row['discount']), 2) : '-' }}</td>
                                    <td class="text-end">{{ $num($row['gst']) > 0 ? number_format($num($row['gst']), 2) : '-' }}</td>
                                    <td class="text-end"><strong>{{ number_format($num($row['amount']), 2) }}</strong></td>
                                </tr>
                                @endforeach

                                <tr>
                                    <td>Transport Charge</td>
                                    <td class="text-end">{{ number_format($transportCharge, 2) }}</td>
                                    <td class="text-center">-</td>
                                    <td class="text-center"><span class="no-scheme">-</span></td>
                                    <td class="text-end">-</td>
                                    <td class="text-end">-</td>
                                    <td class="text-end"><strong>{{ number_format($transportCharge, 2) }}</strong></td>
                                </tr>

                                <tr class="total-row">
                                    <td>TOTAL</td>
                                    <td class="text-end">{{ number_format($sumBasic + $transportCharge, 2) }}</td>
                                    <td class="text-center">-</td>
                                    <td class="text-center">-</td>
                                    <td class="text-end">{{ number_format($sumDiscount, 2) }}</td>
                                    <td class="text-end">{{ number_format($sumGst, 2) }}</td>
                                    <td class="text-end">{{ number_format($grandTotal, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Vehicle Identification Fields --}}
                    <div class="section-divider">Vehicle Identification</div>
                    <div class="fields-row">
                        <div class="field-chip">
                            <div class="lbl">Dealer Price</div>
                            <div class="val">{{ number_format($num($item->dealerPrice ?? 0), 2) }}</div>
                        </div>
                        @php
                        $vehicleFields = [
                            'Chassis No'   => $item->chassisNo,
                            'Battery No'   => $item->batteryNo,
                            'Motor No'     => $item->motorNo,
                            'Charger No'   => $item->chargerNo,
                            'Key No'       => $item->keyNo,
                            'Batch No'     => $item->batchNumber,
                            'MFG Batch Date' => $item->mfgBatchDate ? \Carbon\Carbon::parse($item->mfgBatchDate)->format('d-m-Y') : null,
                            'GRN Date'     => $item->grnRecordDate ? \Carbon\Carbon::parse($item->grnRecordDate)->format('d-m-Y') : null,
                        ];
                        @endphp
                        @foreach($vehicleFields as $lbl => $val)
                        <div class="field-chip">
                            <div class="lbl">{{ $lbl }}</div>
                            <div class="val {{ !$val ? 'empty' : '' }}">{{ $val ?: 'N/A' }}</div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Accessories Fields --}}
                    <div class="section-divider">Accessories</div>
                    <div class="fields-row">
                        @php
                        $accessoryFields = [
                            'Metin'          => $item->metin,
                            'Guards'         => $item->guards,
                            'Mirror'         => $item->mirror,
                            'Warranty Book'  => $item->warrantyBook,
                            'Tool Kit'       => $item->toolKit,
                            'Foot Rest'      => $item->lediseFootRest,
                            'Odo Meter'      => $item->odoMeter,
                            'Manual'         => $item->manual,
                        ];
                        @endphp
                        @foreach($accessoryFields as $lbl => $val)
                        <div class="field-chip">
                            <div class="lbl">{{ $lbl }}</div>
                            <div class="val {{ !$val ? 'empty' : '' }}">{{ $val ?: 'N/A' }}</div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Vehicle Detail Images --}}
                    @php
                    $vehicleImages = [
                        'Chassis'  => $item->chassisImage,
                        'Battery'  => $item->batteryImage,
                        'Motor'    => $item->motorImage,
                        'Charger'  => $item->chargerImage,
                        'Key'      => $item->keyImage,
                    ];
                    $accessoryImages = [
                        'Metin'      => $item->metinImage,
                        'Guards'     => $item->guardsImage,
                        'Mirror'     => $item->mirrorImage,
                        'Warranty'   => $item->warrantyBookImage,
                        'Tool Kit'   => $item->toolKitImage,
                        'Foot Rest'  => $item->lediseFootRestImage,
                        'Odo Meter'  => $item->odoMeterImage,
                        'Manual'     => $item->manualImage,
                    ];
                    $viewImages = [
                        'Left View'   => $item->leftImage,
                        'Right View'  => $item->rightImage,
                        'Top View'    => $item->topImage,
                        'Bottom View' => $item->bottomImage,
                    ];
                    $imgBase = asset('upload/vehicle_purchase/');
                    @endphp

                    <div class="section-divider">Vehicle Images</div>
                    <div class="img-upload-grid">
                        @foreach($vehicleImages as $lbl => $file)
                        <div class="img-box">
                            <div class="img-box-label">{{ $lbl }}</div>
                            @if($file)
                                @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                @if($ext === 'pdf')
                                    <div class="img-box-empty" style="cursor:pointer; color:#dc3545;"
                                        onclick="openLightbox('{{ $imgBase }}/{{ $file }}', '{{ $lbl }}', true)"
                                        title="Click to view PDF">
                                        <i class="fa fa-file-pdf-o" style="font-size:30px;"></i>
                                        <span>PDF File</span>
                                    </div>
                                @else
                                    <img src="{{ $imgBase }}/{{ $file }}" alt="{{ $lbl }}"
                                        onclick="openLightbox('{{ $imgBase }}/{{ $file }}', '{{ $lbl }}', false)"
                                        title="Click to enlarge">
                                @endif
                            @else
                                <div class="img-box-empty"><i class="ti ti-photo-off" style="font-size:20px;"></i><span>No Image</span></div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <div class="section-divider">Accessories Images</div>
                    <div class="img-upload-grid">
                        @foreach($accessoryImages as $lbl => $file)
                        <div class="img-box">
                            <div class="img-box-label">{{ $lbl }}</div>
                            @if($file)
                                @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                @if($ext === 'pdf')
                                    <div class="img-box-empty" style="cursor:pointer; color:#dc3545;"
                                        onclick="openLightbox('{{ $imgBase }}/{{ $file }}', '{{ $lbl }}', true)"
                                        title="Click to view PDF">
                                        <i class="fa fa-file-pdf-o" style="font-size:30px;"></i>
                                        <span>PDF File</span>
                                    </div>
                                @else
                                    <img src="{{ $imgBase }}/{{ $file }}" alt="{{ $lbl }}"
                                        onclick="openLightbox('{{ $imgBase }}/{{ $file }}', '{{ $lbl }}', false)"
                                        title="Click to enlarge">
                                @endif
                            @else
                                <div class="img-box-empty"><i class="ti ti-photo-off" style="font-size:20px;"></i><span>No Image</span></div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <div class="section-divider">Vehicle View Images</div>
                    <div class="img-upload-grid">
                        @foreach($viewImages as $lbl => $file)
                        <div class="img-box">
                            <div class="img-box-label">{{ $lbl }}</div>
                            @if($file)
                                @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                @if($ext === 'pdf')
                                    <div class="img-box-empty" style="cursor:pointer; color:#dc3545;"
                                        onclick="openLightbox('{{ $imgBase }}/{{ $file }}', '{{ $lbl }}', true)"
                                        title="Click to view PDF">
                                        <i class="fa fa-file-pdf-o" style="font-size:30px;"></i>
                                        <span>PDF File</span>
                                    </div>
                                @else
                                    <img src="{{ $imgBase }}/{{ $file }}" alt="{{ $lbl }}"
                                        onclick="openLightbox('{{ $imgBase }}/{{ $file }}', '{{ $lbl }}', false)"
                                        title="Click to enlarge">
                                @endif
                            @else
                                <div class="img-box-empty"><i class="ti ti-photo-off" style="font-size:20px;"></i><span>No Image</span></div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                </div>
                @endforeach
            </div><!-- /#vehicleItemsWrapper -->

            {{-- Previous / Next navigation --}}
            <div class="step-nav">
                <button type="button" class="btn btn-outline-primary" id="prevItemBtn" onclick="changeVehicleStep(-1)">
                    <i class="ti ti-chevron-left"></i> Previous
                </button>
                <span class="step-nav-counter" id="stepCounter">Item 1 of {{ $items->count() }}</span>
                <button type="button" class="btn btn-primary" id="nextItemBtn" onclick="changeVehicleStep(1)" {{ $items->count() <= 1 ? 'disabled' : '' }}>
                    Next <i class="ti ti-chevron-right"></i>
                </button>
            </div>

        </div><!-- /#detailSection -->

    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" onclick="if(event.target===this) closeLightbox()">
    <span class="lb-close" onclick="closeLightbox()">&times;</span>
    <img id="lightboxImg" src="" alt="">
    <iframe id="lightboxPdf" src="" style="display:none; width:90vw; height:88vh; border:none; border-radius:8px; background:#fff;"></iframe>
    <a id="lightboxDownload" href="" download class="lb-download">
        <i class="fa fa-download me-1"></i> Download
    </a>
</div>

@endsection

@push('scripts')
<script>
// -1 = table (list) view, 0..n-1 = item detail steps
let currentVehicleStep = -1;

function showVehicleStep(step) {
    const cards      = document.querySelectorAll('#vehicleItemsWrapper .vehicle-item-card');
    const summaryEl  = document.getElementById('summarySection');
    const detailEl   = document.getElementById('detailSection');
    if (!cards.length) return;

    currentVehicleStep = Math.max(-1, Math.min(step, cards.length - 1));

    cards.forEach(c => c.style.display = 'none');

    if (currentVehicleStep === -1) {
        // Table view
        detailEl.style.display  = 'none';
        summaryEl.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
    }

    // Detail view
    summaryEl.style.display = 'none';
    detailEl.style.display  = 'block';
    cards[currentVehicleStep].style.display = 'block';

    document.getElementById('stepCounter').textContent = 'Item ' + (currentVehicleStep + 1) + ' of ' + cards.length;
    // Pehle item par Previous dabane se wapas table aa jayegi
    document.getElementById('prevItemBtn').disabled = false;
    document.getElementById('nextItemBtn').disabled = currentVehicleStep === cards.length - 1;

    detailEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function changeVehicleStep(direction) {
    showVehicleStep(currentVehicleStep + direction);
}

function openLightbox(src, label, isPdf) {
    const imgEl  = document.getElementById('lightboxImg');
    const pdfEl  = document.getElementById('lightboxPdf');
    const dlEl   = document.getElementById('lightboxDownload');

    if (isPdf) {
        imgEl.style.display = 'none';
        imgEl.src = '';
        pdfEl.style.display = 'block';
        pdfEl.src = src;
        dlEl.download = label + '.pdf';
    } else {
        pdfEl.style.display = 'none';
        pdfEl.src = '';
        imgEl.style.display = 'block';
        imgEl.src = src;
        imgEl.alt = label;
        dlEl.download = label + '.jpg';
    }

    dlEl.href = src;
    document.getElementById('lightbox').classList.add('active');
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.getElementById('lightboxImg').src = '';
    document.getElementById('lightboxPdf').src = '';
    document.getElementById('lightboxPdf').style.display = 'none';
    document.getElementById('lightboxImg').style.display = 'block';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endpush