@extends('employee.layouts.app')
@section('title', 'Job Card Details — ' . $jobcard->jobCardNo)

@section('content')
<style>
:root {
    --brand:    #003399;
    --brand-lt: #e8f0fe;
    --green:    #0f6e56;
    --green-lt: #e6f4f0;
    --radius:   14px;
    --shadow:   0 2px 12px rgba(0,0,0,0.07);
}
.jcd-page { background:#f0f4f8; min-height:100vh; padding:24px 0 48px; }

.jcd-header {
    background: linear-gradient(135deg, #003399 0%, #1a4db3 100%);
    border-radius: var(--radius);
    padding: 28px 32px;
    color: #fff;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 16px;
    box-shadow: var(--shadow);
    margin-bottom: 24px;
}
.jcd-header-left h2 { font-size: 22px; font-weight: 700; margin: 0; letter-spacing: .02em; }
.jcd-header-left p  { margin: 4px 0 0; opacity: .8; font-size: 13px; }
.jcd-badge {
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 30px; padding: 6px 18px;
    font-size: 14px; font-weight: 600; color: #fff;
    white-space: nowrap;
}

.jcd-card {
    background: #fff;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 24px;
    overflow: hidden;
}
.jcd-card-header {
    background: var(--brand-lt);
    border-bottom: 2px solid #d0ddf8;
    padding: 14px 24px;
    display: flex; align-items: center; gap: 10px;
}
.jcd-card-header i { color: var(--brand); font-size: 18px; }
.jcd-card-header h5 {
    margin: 0; font-size: 15px; font-weight: 700; color: var(--brand);
    text-transform: uppercase; letter-spacing: .05em;
}
.jcd-card-body { padding: 20px 24px; }

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 14px;
}
.info-item label {
    font-size: 11px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: .07em;
    display: block; margin-bottom: 4px;
}
.info-item .info-val {
    font-size: 14px; font-weight: 600; color: #1e293b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    min-height: 38px;
    word-break: break-all;
}
.info-val.empty { color: #94a3b8; font-weight: 400; font-style: italic; }

/* ── Tables ── */
.jcd-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.jcd-table thead th {
    background: var(--brand); color: #fff;
    padding: 10px 12px; font-weight: 600;
    text-align: left; white-space: nowrap;
    position: sticky; top: 0; z-index: 1;
}
.jcd-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
.jcd-table tbody tr:hover { background: #f8fafc; }
.jcd-table tbody td { padding: 9px 12px; color: #334155; vertical-align: middle; white-space: nowrap; }
.jcd-table tbody tr:last-child { border-bottom: none; }
.jcd-table .text-end { text-align: right; }
.jcd-table .text-center { text-align: center; }
.jcd-table tfoot td {
    background: #f1f5f9; font-weight: 700;
    padding: 10px 12px; font-size: 13px; color: #1e293b;
    white-space: nowrap;
}
.tbl-wrap { overflow-x: auto; }
.no-data td { text-align: center; padding: 32px; color: #94a3b8; font-size: 13px; white-space: normal; }

.badge-code {
    background: #f1f5f9; color: #475569;
    border: 1px solid #e2e8f0; border-radius: 6px;
    padding: 2px 8px; font-size: 12px; font-weight: 600;
    white-space: nowrap;
}

/* ── Summary Cards ── */
.summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
@media(max-width:900px) { .summary-grid { grid-template-columns: 1fr; } }
.sum-card { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
.sum-card-head { padding: 14px 20px; font-size: 14px; font-weight: 700; color: #fff; }
.sum-card-head.blue  { background: var(--brand); }
.sum-card-head.green { background: var(--green); }
.sum-card-head.dark  { background: #1e293b; }
.sum-card-body { background: #fff; }
.sum-row {
    display: flex; justify-content: space-between;
    padding: 10px 20px; border-bottom: 1px solid #f1f5f9;
    font-size: 13px; color: #475569;
}
.sum-row:last-child { border-bottom: none; }
.sum-row.total {
    font-weight: 700; font-size: 15px;
    color: var(--brand); background: var(--brand-lt);
    border-top: 2px solid #d0ddf8;
}
.sum-row.total.green-total { color: var(--green); background: var(--green-lt); border-color: #b2dfd4; }
.sum-row.total.dark-total  { color: #1e293b; background: #f1f5f9; border-color: #cbd5e1; }

/* ── Image Gallery ── */
.img-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(155px, 1fr));
    gap: 14px;
}
.img-thumb-box {
    border-radius: 10px; overflow: hidden;
    border: 2px solid #e2e8f0; background: #f8fafc;
    cursor: pointer; transition: box-shadow .2s, border-color .2s;
}
.img-thumb-box:hover { box-shadow: 0 4px 16px rgba(0,51,153,0.15); border-color: var(--brand); }
.img-thumb-box img { width: 100%; height: 130px; object-fit: cover; display: block; }
.img-thumb-label {
    font-size: 11px; font-weight: 600; color: #64748b;
    text-align: center; padding: 6px 4px;
    text-transform: uppercase; letter-spacing: .04em;
}
.img-empty-box {
    border-radius: 10px; border: 2px dashed #e2e8f0;
    background: #fafafa; height: 160px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 6px;
}
.img-empty-box i { font-size: 28px; color: #cbd5e1; }
.img-empty-box span { font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase; text-align:center; padding:0 6px; }

/* ── Back button ── */
.btn-back {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.35);
    color: #fff; border-radius: 8px;
    padding: 8px 20px; font-size: 14px; font-weight: 500;
    text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
    transition: background .2s;
}
.btn-back:hover { background: rgba(255,255,255,0.25); color: #fff; }

/* ── Lightbox ── */
.jcd-lightbox {
    display: none; position: fixed; inset: 0; z-index: 9999;
    background: rgba(0,0,0,0.88); align-items: center; justify-content: center;
}
.jcd-lightbox.open { display: flex; }
.jcd-lightbox img { max-width: 90vw; max-height: 88vh; border-radius: 10px; object-fit: contain; }
.lb-close {
    position: absolute; top: 20px; right: 28px; font-size: 36px;
    color: #fff; cursor: pointer; line-height: 1; user-select: none;
}
.lb-caption {
    position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
    background: rgba(255,255,255,0.12); color: #fff;
    padding: 6px 20px; border-radius: 20px; font-size: 13px; font-weight: 600;
    white-space: nowrap;
}

@media(max-width:576px) {
    .jcd-header { padding: 20px 16px; }
    .jcd-card-body { padding: 14px; }
    .info-grid { grid-template-columns: 1fr 1fr; }
    .summary-grid { grid-template-columns: 1fr; }
}
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Job Card Details</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('employee.workshopmanager.job-card') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        {{-- ═══════ HEADER ═══════ --}}
        <div class="jcd-header">
            <div class="jcd-header-left">
                <h2 class="text-white"><i class="ti ti-clipboard-list me-2"></i>Job Card Details</h2>
                <p>
                    <i class="ti ti-calendar me-1"></i>{{ $jobcard->jobCardDate }}
                    &nbsp;|&nbsp;
                    <i class="ti ti-clock me-1"></i>{{ $jobcard->jobCardTime }}
                </p>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="jcd-badge">
                    <i class="ti ti-file-description me-1"></i>{{ $jobcard->jobCardNo }}
                </div>
            </div>
        </div>

        {{-- ═══════ PARTY & VEHICLE INFO ═══════ --}}
        <div class="jcd-card">
            <div class="jcd-card-header">
                <i class="ti ti-user-circle"></i>
                <h5>Party & Vehicle Information</h5>
            </div>
            <div class="jcd-card-body">
                <div class="info-grid">
                    @php
                        $infoFields = [
                            ['Party Name',      $jobcard->accountName],
                            ['Mobile No',       $jobcard->mobileNo],
                            ['City',            $jobcard->cityName],
                            ['Model',           $jobcard->modelName],
                            ['Variant',         $jobcard->variantName],
                            ['Colour',          $jobcard->colourName],
                            ['Invoice No',      $jobcard->invoiceNo],
                            ['Invoice Date',    $jobcard->invoiceDate],
                            ['Registration No', $jobcard->registrationNo],
                            ['KMS',             $jobcard->kms],
                            ['Chassis No',      $jobcard->chassisNo],
                            ['Battery No',      $jobcard->batteryNo],
                            ['Motor No',        $jobcard->motorNo],
                            ['Charger No',      $jobcard->chargerNo],
                            ['Key No',          $jobcard->keyNo],
                        ];
                    @endphp
                    @foreach($infoFields as [$label, $value])
                        <div class="info-item">
                            <label>{{ $label }}</label>
                            <div class="info-val {{ $value ? '' : 'empty' }}">
                                {{ $value ?: '—' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ═══════ SERVICES ═══════ --}}
        <div class="jcd-card">
            <div class="jcd-card-header">
                <i class="ti ti-tool"></i>
                <h5>Service Details</h5>
            </div>
            <div class="jcd-card-body p-0">
                <div class="tbl-wrap">
                    <table class="jcd-table">
                        <thead>
                            <tr>
                                <th style="width:50px;">#</th>
                                <th style="min-width:180px;">Customer Voice</th>
                                <th style="min-width:200px;">Complaint</th>
                                <th style="min-width:200px;">Solution</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $i => $s)
                                <tr>
                                    <td class="text-center fw-bold text-muted">{{ $i + 1 }}</td>
                                    <td>{{ $s->customerVoice  ?? '—' }}</td>
                                    <td>{{ $s->complaintName  ?? '—' }}</td>
                                    <td>{{ $s->solutionName   ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr class="no-data">
                                    <td colspan="4">
                                        <i class="ti ti-inbox me-1"></i> No services found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ═══════ LABOUR ═══════ --}}
        <div class="jcd-card">
            <div class="jcd-card-header">
                <i class="ti ti-hammer"></i>
                <h5>Labour Details</h5>
            </div>
            <div class="jcd-card-body p-0">
                <div class="tbl-wrap">
                    <table class="jcd-table">
                        <thead>
                            <tr>
                                <th style="width:45px;">#</th>
                                <th style="min-width:160px;">Labour Name</th>
                                <th style="min-width:120px;">Labour Code</th>
                                <th style="min-width:110px;">HSN Code</th>
                                <th style="min-width:70px;" class="text-end">Qty</th>
                                <th style="min-width:90px;" class="text-end">Rate</th>
                                <th style="min-width:100px;" class="text-end">Amount</th>
                                <th style="min-width:80px;" class="text-center">Tax %</th>
                                <th style="min-width:90px;" class="text-end">CGST</th>
                                <th style="min-width:90px;" class="text-end">SGST</th>
                                <th style="min-width:110px;" class="text-end">Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($labours as $i => $l)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ $i + 1 }}</td>
                                    <td>{{ $l->labourName ?? '—' }}</td>
                                    <td><span class="badge-code">{{ $l->labourCode ?? '—' }}</span></td>
                                    <td>{{ $l->hsnCode ?? '—' }}</td>
                                    <td class="text-end">{{ $l->qty }}</td>
                                    <td class="text-end">{{ number_format($l->rate, 2) }}</td>
                                    <td class="text-end">{{ number_format($l->amount, 2) }}</td>
                                    <td class="text-center">{{ $l->taxSlab }}%</td>
                                    <td class="text-end">{{ number_format($l->cgst, 2) }}</td>
                                    <td class="text-end">{{ number_format($l->sgst, 2) }}</td>
                                    <td class="text-end fw-bold" style="color:var(--brand);">
                                        ₹ {{ number_format($l->netAmount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="no-data">
                                    <td colspan="11"><i class="ti ti-inbox me-1"></i> No labour added</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($labours->count())
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-end">Labour Sub-total</td>
                                <td class="text-end">₹ {{ number_format($jobcard->labourTotal, 2) }}</td>
                                <td></td>
                                <td class="text-end">₹ {{ number_format($jobcard->labourTaxTotal / 2, 2) }}</td>
                                <td class="text-end">₹ {{ number_format($jobcard->labourTaxTotal / 2, 2) }}</td>
                                <td class="text-end" style="color:var(--brand);">
                                    ₹ {{ number_format($jobcard->labourTotal + $jobcard->labourTaxTotal, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- ═══════ PARTS ═══════ --}}
        <div class="jcd-card">
            <div class="jcd-card-header">
                <i class="ti ti-settings"></i>
                <h5>Parts Details</h5>
            </div>
            <div class="jcd-card-body p-0">
                <div class="tbl-wrap">
                    <table class="jcd-table">
                        <thead>
                            <tr>
                                <th style="width:45px;">#</th>
                                <th style="min-width:160px;">Part Name</th>
                                <th style="min-width:110px;">Part Code</th>
                                <th style="min-width:110px;">HSN Code</th>
                                <th style="min-width:70px;" class="text-end">Qty</th>
                                <th style="min-width:100px;" class="text-end">Sale Price</th>
                                <th style="min-width:100px;" class="text-end">Amount</th>
                                <th style="min-width:70px;" class="text-center">Dis %</th>
                                <th style="min-width:90px;" class="text-end">Dis Amt</th>
                                <th style="min-width:75px;" class="text-center">Tax %</th>
                                <th style="min-width:90px;" class="text-end">CGST</th>
                                <th style="min-width:90px;" class="text-end">SGST</th>
                                <th style="min-width:110px;" class="text-end">Net Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parts as $i => $p)
                                <tr>
                                    <td class="text-center text-muted fw-bold">{{ $i + 1 }}</td>
                                    <td>{{ $p->partName ?? '—' }}</td>
                                    <td><span class="badge-code">{{ $p->partCode ?? '—' }}</span></td>
                                    <td>{{ $p->hsnCode ?? '—' }}</td>
                                    <td class="text-end">{{ $p->qty }}</td>
                                    <td class="text-end">{{ number_format($p->salesPrice, 2) }}</td>
                                    <td class="text-end">{{ number_format($p->amount, 2) }}</td>
                                    <td class="text-center">{{ $p->discount }}%</td>
                                    <td class="text-end">{{ number_format($p->discAmount, 2) }}</td>
                                    <td class="text-center">{{ $p->taxSlab }}%</td>
                                    <td class="text-end">{{ number_format($p->cgst, 2) }}</td>
                                    <td class="text-end">{{ number_format($p->sgst, 2) }}</td>
                                    <td class="text-end fw-bold" style="color:var(--green);">
                                        ₹ {{ number_format($p->netAmount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="no-data">
                                    <td colspan="13"><i class="ti ti-inbox me-1"></i> No parts added</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($parts->count())
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-end">Parts Sub-total</td>
                                <td class="text-end">₹ {{ number_format($jobcard->partTotal + $parts->sum('discAmount'), 2) }}</td>
                                <td></td>
                                <td class="text-end">₹ {{ number_format($parts->sum('discAmount'), 2) }}</td>
                                <td></td>
                                <td class="text-end">₹ {{ number_format($jobcard->partTaxTotal / 2, 2) }}</td>
                                <td class="text-end">₹ {{ number_format($jobcard->partTaxTotal / 2, 2) }}</td>
                                <td class="text-end" style="color:var(--green);">
                                    ₹ {{ number_format($jobcard->partTotal + $jobcard->partTaxTotal, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- ═══════ SUMMARY ═══════ --}}
        <div class="summary-grid mb-4">

            <div class="sum-card">
                <div class="sum-card-head blue">
                    <i class="ti ti-hammer me-2"></i>Labour Summary
                </div>
                <div class="sum-card-body">
                    <div class="sum-row">
                        <span>Labour Amount</span>
                        <span>₹ {{ number_format($jobcard->labourTotal, 2) }}</span>
                    </div>
                    @if($jobcard->labourTaxTotal > 0)
                    <div class="sum-row">
                        <span>CGST</span>
                        <span>₹ {{ number_format($jobcard->labourTaxTotal / 2, 2) }}</span>
                    </div>
                    <div class="sum-row">
                        <span>SGST</span>
                        <span>₹ {{ number_format($jobcard->labourTaxTotal / 2, 2) }}</span>
                    </div>
                    @endif
                    <div class="sum-row total">
                        <span>Labour Grand Total</span>
                        <span>₹ {{ number_format($jobcard->labourTotal + $jobcard->labourTaxTotal, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="sum-card">
                <div class="sum-card-head green">
                    <i class="ti ti-settings me-2"></i>Parts Summary
                </div>
                <div class="sum-card-body">
                    <div class="sum-row">
                        <span>Parts Amount</span>
                        <span>₹ {{ number_format($jobcard->partTotal, 2) }}</span>
                    </div>
                    @if($jobcard->partTaxTotal > 0)
                    <div class="sum-row">
                        <span>CGST</span>
                        <span>₹ {{ number_format($jobcard->partTaxTotal / 2, 2) }}</span>
                    </div>
                    <div class="sum-row">
                        <span>SGST</span>
                        <span>₹ {{ number_format($jobcard->partTaxTotal / 2, 2) }}</span>
                    </div>
                    @endif
                    <div class="sum-row total green-total">
                        <span>Parts Grand Total</span>
                        <span>₹ {{ number_format($jobcard->partTotal + $jobcard->partTaxTotal, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="sum-card">
                <div class="sum-card-head dark">
                    <i class="ti ti-report-money me-2"></i>Grand Summary
                </div>
                <div class="sum-card-body">
                    <div class="sum-row">
                        <span>Labour Grand Total</span>
                        <span>₹ {{ number_format($jobcard->labourTotal + $jobcard->labourTaxTotal, 2) }}</span>
                    </div>
                    <div class="sum-row">
                        <span>Parts Grand Total</span>
                        <span>₹ {{ number_format($jobcard->partTotal + $jobcard->partTaxTotal, 2) }}</span>
                    </div>
                    @if(($jobcard->labourTaxTotal + $jobcard->partTaxTotal) > 0)
                    <div class="sum-row">
                        <span>Total Tax</span>
                        <span>₹ {{ number_format($jobcard->labourTaxTotal + $jobcard->partTaxTotal, 2) }}</span>
                    </div>
                    @endif
                    <div class="sum-row total dark-total">
                        <span>GRAND TOTAL</span>
                        <span style="font-size:17px;">₹ {{ number_format($jobcard->grandTotal, 2) }}</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ═══════ IMAGES ═══════ --}}
        @php
            $imgDefs = [
                ['chassisImage',        'Chassis'],
                ['batteryImage',        'Battery'],
                ['motorImage',          'Motor'],
                ['chargerImage',        'Charger'],
                ['keyImage',            'Key'],
                ['metinImage',          'Metin'],
                ['guardsImage',         'Guards'],
                ['mirrorImage',         'Mirror'],
                ['warrantyBookImage',   'Warranty Book'],
                ['toolKitImage',        'Tool Kit'],
                ['lediseFootRestImage', 'Ledise Foot Rest'],
                ['odoMeterImage',       'Odo Meter'],
                ['manualImage',         'Manual'],
                ['leftImage',           'Left Side'],
                ['rightImage',          'Right Side'],
                ['topImage',            'Top Side'],
                ['bottomImage',         'Bottom Side'],
            ];
            $hasAnyImage = collect($imgDefs)->some(fn($d) => !empty($jobcard->{$d[0]}));
        @endphp

        <div class="jcd-card">
            <div class="jcd-card-header">
                <i class="ti ti-photo"></i>
                <h5>Vehicle Images</h5>
            </div>
            <div class="jcd-card-body">
                @if($hasAnyImage)
                    <div class="img-gallery">
                        @foreach($imgDefs as [$field, $label])
                            @if(!empty($jobcard->$field))
                                <div class="img-thumb-box"
                                    onclick="openLightbox('{{ asset($jobcard->$field) }}', '{{ $label }}')">
                                    <img src="{{ asset($jobcard->$field) }}" alt="{{ $label }}" loading="lazy">
                                    <div class="img-thumb-label">{{ $label }}</div>
                                </div>
                            @else
                                <div class="img-empty-box">
                                    <i class="ti ti-camera-off"></i>
                                    <span>{{ $label }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="ti ti-photo-off" style="font-size:48px;color:#cbd5e1;"></i>
                        <p class="mt-3 mb-0 fs-6">No images uploaded for this job card.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- Lightbox --}}
<div class="jcd-lightbox" id="jcdLightbox" onclick="closeLightbox()">
    <span class="lb-close" onclick="closeLightbox()">&times;</span>
    <img id="lbImg" src="" alt="">
    <div class="lb-caption" id="lbCaption"></div>
</div>

@endsection

@push('scripts')
<script>
function openLightbox(src, caption) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lbCaption').textContent = caption;
    document.getElementById('jcdLightbox').classList.add('open');
}
function closeLightbox() {
    document.getElementById('jcdLightbox').classList.remove('open');
    document.getElementById('lbImg').src = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endpush