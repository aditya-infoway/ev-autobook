@extends('layouts.app')
@section('title', 'Gate Pass Details — ' . $gatepass->gatePassNo)

@section('content')
<style>
:root { --brand:#003399; --brand-lt:#e8f0fe; --green:#0f6e56; --radius:14px; --shadow:0 2px 12px rgba(0,0,0,0.07); }

.gpd-header {
    background: linear-gradient(135deg, #003399 0%, #1a4db3 100%);
    border-radius: var(--radius); padding: 28px 32px; color: #fff;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 16px; box-shadow: var(--shadow); margin-bottom: 24px;
}
.gpd-header h2 { font-size: 22px; font-weight: 700; margin: 0; }
.gpd-header p  { margin: 4px 0 0; opacity: .8; font-size: 13px; }
.gpd-badge {
    background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3);
    border-radius: 30px; padding: 6px 18px; font-size: 14px; font-weight: 600; color: #fff;
}
.gpd-badge.status-in  { background: rgba(255,193,7,0.25); border-color: rgba(255,193,7,0.6); }
.gpd-badge.status-out { background: rgba(25,195,125,0.25); border-color: rgba(25,195,125,0.6); }

.gpd-card { background:#fff; border-radius:var(--radius); box-shadow:var(--shadow); margin-bottom:24px; overflow:hidden; }
.gpd-card-header {
    background: var(--brand-lt); border-bottom: 2px solid #d0ddf8;
    padding: 14px 24px; display: flex; align-items: center; gap: 10px;
}
.gpd-card-header i { color: var(--brand); font-size: 18px; }
.gpd-card-header h5 { margin:0; font-size:15px; font-weight:700; color:var(--brand); text-transform:uppercase; letter-spacing:.05em; }
.gpd-card-body { padding: 20px 24px; }

.info-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:14px; }
.info-item label {
    font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase;
    letter-spacing:.07em; display:block; margin-bottom:4px;
}
.info-item .info-val {
    font-size:14px; font-weight:600; color:#1e293b; background:#f8fafc;
    border:1px solid #e2e8f0; border-radius:8px; padding:8px 12px; min-height:38px; word-break:break-word;
}
.info-val.empty { color:#94a3b8; font-weight:400; font-style:italic; }
.remark-box { white-space: pre-line; }

/* Checklist */
.chk-table { width:100%; border-collapse:collapse; font-size:13.5px; }
.chk-table td { padding:10px 12px; border-bottom:1px solid #f1f5f9; }
.chk-table tr:last-child td { border-bottom:none; }
.chk-name { font-weight:600; color:#1e293b; }
.chk-yes { background:#e6f4f0; color:#0f6e56; padding:3px 14px; border-radius:20px; font-size:12px; font-weight:700; }
.chk-no  { background:#fdecea; color:#dc2626; padding:3px 14px; border-radius:20px; font-size:12px; font-weight:700; }

/* Out Yes/No badges */
.out-yes { background:#e6f4f0; color:#0f6e56; padding:3px 14px; border-radius:20px; font-size:12px; font-weight:700; }
.out-no  { background:#fdecea; color:#dc2626; padding:3px 14px; border-radius:20px; font-size:12px; font-weight:700; }

/* Voice */
.voice-table { width:100%; margin:0; font-size:13.5px; }
.voice-table th { background:#f8fafc; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; }
.voice-table td { vertical-align:top; }
.voice-no {
    background:var(--brand); color:#fff; border-radius:50%; width:24px; height:24px;
    display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;
}
.cp-row { padding:8px 0; border-bottom:1px dashed #e2e8f0; }
.cp-row:first-child { padding-top:0; }
.cp-row:last-child { border-bottom:0; padding-bottom:0; }
.cp-title { font-weight:600; color:#1e293b; }
.cp-images { display:flex; flex-wrap:wrap; gap:12px; margin-top:6px; }
.cp-image { display:flex; flex-direction:column; gap:6px; width:96px; flex:0 0 96px; }
.cp-image img {
    display:block; width:96px; height:84px; object-fit:cover;
    border-radius:8px; border:2px solid #e2e8f0; cursor:pointer;
}
.cp-image img:hover { border-color:var(--brand); }
.cp-image a {
    display:flex; align-items:center; justify-content:center; gap:4px; width:100%;
    padding:5px 0; border-radius:6px; background:#eef2ff; color:#003399;
    font-size:11px; font-weight:600; line-height:1.2; white-space:nowrap; text-decoration:none;
}
.cp-image a:hover { background:#dbe6ff; color:#003399; }

/* Gallery */
.img-gallery { display:grid; grid-template-columns:repeat(auto-fill, minmax(155px, 1fr)); gap:14px; }
.img-thumb-box {
    border-radius:10px; overflow:hidden; border:2px solid #e2e8f0; background:#f8fafc;
    cursor:pointer; transition:box-shadow .2s, border-color .2s;
}
.img-thumb-box:hover { box-shadow:0 4px 16px rgba(0,51,153,0.15); border-color:var(--brand); }
.img-thumb-box img { width:100%; height:130px; object-fit:cover; display:block; }
.img-thumb-label { font-size:11px; font-weight:600; color:#64748b; text-align:center; padding:6px 4px; text-transform:uppercase; }
.img-empty-box {
    border-radius:10px; border:2px dashed #e2e8f0; background:#fafafa; height:160px;
    display:flex; flex-direction:column; align-items:center; justify-content:center; gap:6px;
}
.img-empty-box i { font-size:28px; color:#cbd5e1; }
.img-empty-box span { font-size:11px; color:#94a3b8; font-weight:600; text-transform:uppercase; text-align:center; padding:0 6px; }

/* Lightbox */
.gpd-lightbox { display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.88); align-items:center; justify-content:center; }
.gpd-lightbox.open { display:flex; }
.gpd-lightbox img { max-width:90vw; max-height:88vh; border-radius:10px; object-fit:contain; }
.lb-close { position:absolute; top:20px; right:28px; font-size:36px; color:#fff; cursor:pointer; line-height:1; }
.lb-caption {
    position:absolute; bottom:24px; left:50%; transform:translateX(-50%);
    background:rgba(255,255,255,0.12); color:#fff; padding:6px 20px; border-radius:20px; font-size:13px; font-weight:600;
}

.img-actions { display:flex; gap:6px; margin-top:6px; }
.img-actions a { flex:1; text-align:center; font-size:12px; font-weight:600; padding:5px 0;
    border-radius:6px; background:#eef2ff; color:#003399; text-decoration:none; }
.img-actions a:hover { background:#dbe6ff; }
.pdf-thumb { height:130px; display:flex; flex-direction:column; align-items:center; justify-content:center; background:#fff5f5; color:#dc2626; }
.pdf-thumb i { font-size:40px; }
.img-empty-box { cursor:pointer; position:relative; transition:.2s; }
.img-empty-box:hover { border-color:#003399; background:#eef2ff; }
.img-empty-box.uploading { opacity:.6; pointer-events:none; }

@media(max-width:576px){
    .gpd-header{padding:20px 16px;} .gpd-card-body{padding:14px;} .info-grid{grid-template-columns:1fr 1fr;}
}
</style>

@php
    $isOut = ($gatepass->gatePassStatus ?? 'In') === 'Out';

    // Customer & vehicle info
    $infoFields = [
        ['Customer Name',  $gatepass->customerName],
        ['Mobile No',      $gatepass->mobileNo],
        ['Address',        $gatepass->address],
        ['Model',          $gatepass->modelName],
        ['Variant',        $gatepass->variantName],
        ['Colour',         $gatepass->colourName],
        ['Chassis No',     $gatepass->chassisNo],
        ['Motor No',       $gatepass->motorNo],
        ['Battery No',     $gatepass->batteryNo],
        ['Charger No',     $gatepass->chargerNo],
        ['Registration No',$gatepass->registrationNo],
        ['KMS',            $gatepass->kms],
        ['Received By',    $gatepass->receivedBy],
        ['Workshop Manager', $gatepass->workshopManagerName],
    ];

    // Out details
    $outFields = [
        ['Out Date',      $gatepass->gatePassOutDateFmt ?? null],
        ['Out Time',      $gatepass->gatePassOutTimeFmt ?? null],
        ['Out Name',      $gatepass->outName ?? null],
        ['Out Mobile No', $gatepass->outMobileNo ?? null],
    ];

    // Checklist
    $checkLeft = [
        ['frontTyrePressure','Front Tyre Pressure'], ['rearTyrePressure','Rear Tyre Pressure'],
        ['screwMissing','Screw Missing'], ['charger','Charger'], ['manual','Manual'],
        ['lhMirror','LH Mirror'], ['rhMirror','RH Mirror'], ['rearNumberPlate','Rear Number Plate'],
    ];
    $checkRight = [
        ['key','Key'], ['kitchen','Kitchen'], ['floorMate','Floor Mate'], ['seatCover','Seat Cover'],
        ['helmet','Helmet'], ['bootSpaceClear','Boot Space Clear'], ['frontNumberPlate','Front Number Plate'],
    ];

    // Images
    $imgDefs = [
        ['frontImage','Front'], ['rearImage','Rear'], ['lhSideImage','LH Side'], ['rhSideImage','RH Side'],
        ['odoMeterImage','ODO Meter'], ['bootSpaceImage','Boot Space'],
        ['chassisNoImage','Chassis No'], ['motorNoImage','Motor No'], ['batteryNoImage','Battery No'],
        ['chargerNoImage','Charger No'], ['registrationNoImage','Registration No'], ['kmReadingImage','KM Reading'],
    ];
    $hasAnyImage = collect($imgDefs)->some(fn($d) => !empty($gatepass->{$d[0]}));
@endphp

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Gate Pass Details</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ $isOut ? route('gate-pass-out') : route('gate-pass') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        {{-- HEADER --}}
        <div class="gpd-header">
            <div>
                <h2 class="text-white"><i class="ti ti-id-badge-2 me-2"></i>Gate Pass Details</h2>
                <p>
                    <i class="ti ti-login me-1"></i>In:
                    <i class="ti ti-calendar ms-1 me-1"></i>{{ $gatepass->gatePassDateFmt }}
                    &nbsp;
                    <i class="ti ti-clock me-1"></i>{{ $gatepass->gatePassTimeFmt }}

                    @if($isOut && !empty($gatepass->gatePassOutDateFmt))
                        &nbsp;|&nbsp;
                        <i class="ti ti-logout me-1"></i>Out:
                        <i class="ti ti-calendar ms-1 me-1"></i>{{ $gatepass->gatePassOutDateFmt }}
                        &nbsp;
                        <i class="ti ti-clock me-1"></i>{{ $gatepass->gatePassOutTimeFmt }}
                    @endif
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="gpd-badge {{ $isOut ? 'status-out' : 'status-in' }}">
                    {{ $isOut ? 'Out' : 'In' }}
                </div>
                <div class="gpd-badge">
                    <i class="ti ti-file-description me-1"></i>{{ $gatepass->gatePassNo }}
                </div>
            </div>
        </div>

        {{-- CUSTOMER & VEHICLE INFO --}}
        <div class="gpd-card">
            <div class="gpd-card-header">
                <i class="ti ti-user-circle"></i>
                <h5>Customer & Vehicle Information</h5>
            </div>
            <div class="gpd-card-body">
                <div class="info-grid">
                    @foreach($infoFields as [$label, $value])
                        <div class="info-item">
                            <label>{{ $label }}</label>
                            <div class="info-val {{ $value ? '' : 'empty' }}">{{ $value ?: '—' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- CHECKLIST --}}
        <div class="gpd-card">
            <div class="gpd-card-header">
                <i class="ti ti-clipboard-check"></i>
                <h5>Vehicle Checklist</h5>
            </div>
            <div class="gpd-card-body">
                <div class="row g-4">
                    @foreach([$checkLeft, $checkRight] as $group)
                        <div class="col-lg-6">
                            <table class="chk-table">
                                @foreach($group as [$field, $label])
                                    <tr>
                                        <td class="chk-name">{{ $label }}</td>
                                        <td class="text-end">
                                            @if(($gatepass->$field ?? 'Yes') === 'Yes')
                                                <span class="chk-yes">Yes</span>
                                            @else
                                                <span class="chk-no">No</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- CUSTOMER VOICE --}}
        <div class="gpd-card">
            <div class="gpd-card-header">
                <i class="ti ti-message-2"></i>
                <h5>Customer Voice</h5>
            </div>
            <div class="gpd-card-body">
                @php $voiceList = $voices->where('delete', 0)->values(); @endphp

                @if($voiceList->isEmpty())
                    <div class="text-center text-muted py-3">
                        <i class="ti ti-inbox me-1"></i> No customer voice found
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered voice-table">
                            <thead>
                                <tr>
                                    <th style="width:60px;" class="text-center">#</th>
                                    <th style="width:28%; min-width:180px;">Customer Voice</th>
                                    <th style="min-width:260px;">Check Point Type / Images</th>
                                    @if($isOut)
                                        <th style="width:90px;" class="text-center">Status</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($voiceList as $v)
                                    <tr>
                                        <td class="text-center"><span class="voice-no">{{ $loop->iteration }}</span></td>
                                        <td>{{ $v->voiceText }}</td>
                                        <td>
                                            @forelse($voiceCheckpoints->get($v->customervoiceId, collect()) as $cp)
                                                <div class="cp-row">
                                                    <div class="cp-title">{{ $cp->checkPointType }}</div>

                                                    @if(!empty($cp->images))
                                                        <div class="cp-images">
                                                            @foreach($cp->images as $img)
                                                                <div class="cp-image">
                                                                    <img src="{{ asset($img) }}" alt="{{ $cp->checkPointType }}" loading="lazy"
                                                                         data-caption="{{ $cp->checkPointType }}"
                                                                         onclick="openLightbox(this.src, this.dataset.caption)">
                                                                    <a href="{{ asset($img) }}" download>
                                                                        <i class="ti ti-download"></i> Download
                                                                    </a>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <small class="text-muted">No image</small>
                                                    @endif
                                                </div>
                                            @empty
                                                <span class="text-muted">—</span>
                                            @endforelse
                                        </td>
                                        @if($isOut)
                                            <td class="text-center">
                                                @if(!empty($v->outStatus))
                                                    <span class="{{ $v->outStatus === 'Yes' ? 'out-yes' : 'out-no' }}">{{ $v->outStatus }}</span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- OUT DETAILS (sirf status Out ho tab) --}}
        @if($isOut)
        <div class="gpd-card">
            <div class="gpd-card-header">
                <i class="ti ti-logout"></i>
                <h5>Gate Pass Out Details</h5>
            </div>
            <div class="gpd-card-body">

                <div class="info-grid mb-3">
                    @foreach($outFields as [$label, $value])
                        <div class="info-item">
                            <label>{{ $label }}</label>
                            <div class="info-val {{ $value ? '' : 'empty' }}">{{ $value ?: '—' }}</div>
                        </div>
                    @endforeach

                    <div class="info-item">
                        <label>Invoice Generated</label>
                        <div class="info-val">
                            @if(!empty($gatepass->invoiceGenerated))
                                <span class="{{ $gatepass->invoiceGenerated === 'Yes' ? 'out-yes' : 'out-no' }}">{{ $gatepass->invoiceGenerated }}</span>
                            @else
                                <span class="empty">—</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item">
                        <label>Payment Received</label>
                        <div class="info-val">
                            @if(!empty($gatepass->paymentReceived))
                                <span class="{{ $gatepass->paymentReceived === 'Yes' ? 'out-yes' : 'out-no' }}">{{ $gatepass->paymentReceived }}</span>
                            @else
                                <span class="empty">—</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item">
                        <label>Customer Rating</label>
                        <div class="info-val {{ $gatepass->customerRating !== null ? '' : 'empty' }}">
                            @if($gatepass->customerRating !== null)
                                <i class="ti ti-star-filled text-warning me-1"></i>{{ number_format($gatepass->customerRating, 1) }} / 5
                            @else
                                —
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-6">
                        <div class="info-item">
                            <label>Service Technician Remark</label>
                            <div class="info-val remark-box {{ $gatepass->serviceTechnicianRemark ? '' : 'empty' }}">{{ $gatepass->serviceTechnicianRemark ?: '—' }}</div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info-item">
                            <label>Workshop Manager Remark</label>
                            <div class="info-val remark-box {{ $gatepass->workshopManagerRemark ? '' : 'empty' }}">{{ $gatepass->workshopManagerRemark ?: '—' }}</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        @endif

        {{-- IMAGES --}}
        <div class="gpd-card">
            <div class="gpd-card-header">
                <i class="ti ti-photo"></i>
                <h5>Vehicle Images</h5>
            </div>
            <div class="gpd-card-body">
                <div class="img-gallery">
                    @foreach($imgDefs as [$field, $label])
                        @php
                            $path  = $gatepass->$field ?? null;
                            $isPdf = $path && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf';
                        @endphp

                        @if(!empty($path))
                            <div>
                                <div class="img-thumb-box"
                                    @if($isPdf)
                                        onclick="window.open('{{ asset($path) }}', '_blank')"
                                    @else
                                        onclick="openLightbox('{{ asset($path) }}', '{{ $label }}')"
                                    @endif>
                                    @if($isPdf)
                                        <div class="pdf-thumb"><i class="ti ti-file-type-pdf"></i><small>PDF</small></div>
                                    @else
                                        <img src="{{ asset($path) }}" alt="{{ $label }}" loading="lazy">
                                    @endif
                                    <div class="img-thumb-label">{{ $label }}</div>
                                </div>
                                <div class="img-actions">
                                    <a href="{{ route('gate-pass.download-image', ['id' => $encId, 'field' => $field]) }}">
                                        <i class="ti ti-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        @else
                            <label class="img-empty-box" for="up_{{ $field }}">
                                <i class="ti ti-camera-plus"></i>
                                <span>{{ $label }}<br>Click to upload</span>
                                <input type="file" id="up_{{ $field }}" class="pending-upload-input d-none"
                                    data-field="{{ $field }}" accept="image/*,application/pdf">
                            </label>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Lightbox --}}
<div class="gpd-lightbox" id="gpdLightbox" onclick="closeLightbox()">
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
    document.getElementById('gpdLightbox').classList.add('open');
}
function closeLightbox() {
    document.getElementById('gpdLightbox').classList.remove('open');
    document.getElementById('lbImg').src = '';
}
$(document).on('change', '.pending-upload-input', function () {
    const input = this;
    const file  = input.files[0];
    if (!file) return;

    if (file.size > 10 * 1024 * 1024) {
        toastr.error('File 10MB se chhoti honi chahiye.');
        input.value = '';
        return;
    }

    const $box = $(input).closest('.img-empty-box').addClass('uploading');

    const fd = new FormData();
    fd.append('_token', '{{ csrf_token() }}');
    fd.append('id', '{{ $encId }}');
    fd.append('field', $(input).data('field'));
    fd.append('file', file);

    $.ajax({
        url: "{{ route('gate-pass.upload-image') }}",
        method: 'POST',
        data: fd,
        contentType: false,
        processData: false,
        success: function (res) {
            toastr.success(res.success || 'Uploaded successfully.');
            setTimeout(() => location.reload(), 600);
        },
        error: function (xhr) {
            $box.removeClass('uploading');
            input.value = '';
            const msg = xhr.responseJSON?.errors
                ? Object.values(xhr.responseJSON.errors)[0][0]
                : (xhr.responseJSON?.message || 'Upload failed.');
            toastr.error(msg);
        }
    });
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endpush