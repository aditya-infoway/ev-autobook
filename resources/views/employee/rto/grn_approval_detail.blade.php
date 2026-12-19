@extends('employee.layouts.app')
@section('title', 'GRN Approval Detail')

@section('content')
<style>
    .preview-img { width:100%; height:180px; object-fit:cover; border-radius:8px; border:1px solid #ddd; }
    .field-locked-badge { background:#28a745; color:#fff; font-size:11px; padding:3px 10px; border-radius:10px; }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="page-title"><div class="section-title mb-2">GRN Approval — Review</div></div>
            <div class="page-btn">
                <a href="{{ route('employee.rto.grn-approval') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="grnApproveForm">
                    @csrf
                    <input type="hidden" name="detailId" value="{{ $detail->id }}">

                    @php
                        $isApprovedCycle = (int) $detail->grnVerify === 3;
                        $identityFields = [
                            'chassisNo' => ['label' => 'Chassis No', 'status' => $detail->chassisNoStatus],
                            'batteryNo' => ['label' => 'Battery No', 'status' => $detail->batteryNoStatus],
                            'motorNo'   => ['label' => 'Motor No',   'status' => $detail->motorNoStatus],
                            'chargerNo' => ['label' => 'Charger No', 'status' => $detail->chargerNoStatus],
                            'keyNo'     => ['label' => 'Key No',     'status' => $detail->keyNoStatus],
                        ];
                    @endphp

                    <h6 class="text-primary mb-3">Vehicle Identity Details</h6>
                    <div class="row g-3 mb-4">
                        @foreach($identityFields as $key => $meta)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ $meta['label'] }}</label>
                            <input type="text" class="form-control bg-light mb-2" value="{{ $detail->$key }}" readonly>

                            @if($isApprovedCycle && $meta['status'] === 'verify')
                                <span class="field-locked-badge"><i class="fa fa-check"></i> Already Approved</span>
                            @else
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="vr_{{ $key }}" id="vr_{{ $key }}_verify" value="verify"
                                            {{ $meta['status'] === 'verify' ? 'checked' : '' }}>
                                        <label class="form-check-label text-success" for="vr_{{ $key }}_verify">Verify</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="vr_{{ $key }}" id="vr_{{ $key }}_not" value="not_verify"
                                            {{ $meta['status'] === 'not_verify' ? 'checked' : '' }}>
                                        <label class="form-check-label text-danger" for="vr_{{ $key }}_not">Not Verify</label>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <h6 class="text-primary mb-3">Vehicle Images (Left / Right / Top / Bottom)</h6>
                    <div class="row g-3 mb-4">
                        @php
                            $vehicleImages = [
                                'leftImage'   => ['label' => 'Left View',   'status' => $detail->leftImageStatus],
                                'rightImage'  => ['label' => 'Right View',  'status' => $detail->rightImageStatus],
                                'topImage'    => ['label' => 'Top View',    'status' => $detail->topImageStatus],
                                'bottomImage' => ['label' => 'Bottom View', 'status' => $detail->bottomImageStatus],
                            ];
                        @endphp

                        @foreach($vehicleImages as $key => $meta)
                        <div class="col-md-3 text-center">
                            <label class="form-label fw-semibold d-block">{{ $meta['label'] }}</label>

                            @if($detail->$key)
                                <img src="{{ asset('upload/vehicle_purchase/'.$detail->$key) }}" class="preview-img mb-2">
                            @else
                                <div class="preview-img mb-2 d-flex align-items-center justify-content-center text-muted">No Image</div>
                            @endif

                            @if($isApprovedCycle && $meta['status'] === 'verify')
                                <span class="field-locked-badge d-block"><i class="fa fa-check"></i> Already Approved</span>
                            @else
                                <div class="d-flex justify-content-center gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="vr_{{ $key }}" id="vr_{{ $key }}_verify" value="verify"
                                            {{ $meta['status'] === 'verify' ? 'checked' : '' }}>
                                        <label class="form-check-label text-success" for="vr_{{ $key }}_verify">Verify</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="vr_{{ $key }}" id="vr_{{ $key }}_not" value="not_verify"
                                            {{ $meta['status'] === 'not_verify' ? 'checked' : '' }}>
                                        <label class="form-check-label text-danger" for="vr_{{ $key }}_not">Not Verify</label>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <h6 class="text-primary mb-3">Accessories</h6>
                    <div class="row g-3 mb-4">
                        @php
                        $accessories = [
                            'metin' => ['label' => 'Metin', 'verifyCol' => 'verifyMetin'],
                            'guards' => ['label' => 'Guards', 'verifyCol' => 'verifyGuards'],
                            'mirror' => ['label' => 'Mirror', 'verifyCol' => 'verifyMirror'],
                            'warrantyBook' => ['label' => 'Warranty Book', 'verifyCol' => 'verifyWarrantyBook'],
                            'toolKit' => ['label' => 'Tool Kit', 'verifyCol' => 'verifyToolKit'],
                            'lediseFootRest' => ['label' => 'Ledise Foot Rest', 'verifyCol' => 'verifyLediseFootRest'],
                            'odoMeter' => ['label' => 'Odo Meter', 'verifyCol' => 'verifyOdoMeter'],
                            'manual' => ['label' => 'Manual', 'verifyCol' => 'verifyManual'],
                        ];
                        @endphp

                        @foreach($accessories as $key => $meta)
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light">
                                <label class="form-label fw-semibold mb-2">
                                    {{ $meta['label'] }}
                                    <span class="badge {{ $detail->$key === 'Yes' ? 'bg-success' : 'bg-secondary' }} ms-1">{{ $detail->$key ?? 'No' }}</span>
                                </label>

                                @if($detail->$key !== 'Yes')
                                    <div class="text-muted small"><i class="fa fa-minus-circle me-1"></i>Not applicable (marked No)</div>
                                @elseif($isApprovedCycle && $detail->{$meta['verifyCol']} == 1)
                                    <span class="field-locked-badge"><i class="fa fa-check"></i> Already Approved</span>
                                @else
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="acc_verify_{{ $key }}" id="acc_verify_{{ $key }}" value="1"
                                            {{ $detail->{$meta['verifyCol']} == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acc_verify_{{ $key }}">Verified present</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa fa-check-circle me-1"></i> Submit Approval
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    $('#grnApproveForm').on('submit', function(e){
        e.preventDefault();

        const detailId = $('input[name="detailId"]').val();
        const fd = new FormData(this);

        $.ajax({
            url: `/employee/rto/grn-approval/${detailId}/approve`,
            method: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            beforeSend: function(){ $('#grnApproveForm button[type=submit]').prop('disabled', true); },
            success: function(res){
                toastr?.success(res.success) || alert(res.success);
                window.location.href = "{{ route('employee.rto.grn-approval') }}";
            },
            error: function(xhr){
                const msg = xhr.responseJSON?.message || 'Something went wrong';
                toastr?.error(msg) || alert(msg);
                $('#grnApproveForm button[type=submit]').prop('disabled', false);
            }
        });
    });
});
</script>
@endpush