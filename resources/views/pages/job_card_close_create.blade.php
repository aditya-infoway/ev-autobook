@extends('layouts.app')
@section('title', 'Job Card Close')

@section('content')
<style>
    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399; text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin: 22px 0 14px;
    }
    .jcc-stat { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; }
    .jcc-stat small { color: #64748b; display: block; font-size: 12px; }
    .jcc-stat b { font-size: 18px; }
    .jcc-grand { background: #003399; color: #fff; border-radius: 8px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; }
    .jcc-grand b { font-size: 22px; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Job Card Close</div>
            <a href="{{ route('job-card-close') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Select Job Card</label>
                        <select class="form-select" id="jobcardId" style="width:100%" {{ $readonly ? 'disabled' : '' }}>
                            <option value=""></option>
                            @foreach($jobcardList as $jc)
                                <option value="{{ $jc->id }}">{{ $jc->jobCardNo }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="detailArea" class="d-none">

                    <div class="field-section-label">Party Details</div>
                    <div class="row g-3" id="secParty"></div>

                    <div class="field-section-label">Vehicle Details</div>
                    <div class="row g-3" id="secVehicle"></div>

                    <div class="field-section-label">Customer Voice / Complaint / Solution</div>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm mb-0">
                            <thead class="table-light"><tr><th>#</th><th>Customer Voice</th><th>Complaint</th><th>Solution</th></tr></thead>
                            <tbody id="secServices"></tbody>
                        </table>
                    </div>

                    <div class="field-section-label">Parts</div>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm mb-0" style="white-space:nowrap;">
                            <thead class="table-light"><tr><th>#</th><th>Item Code</th><th>Item Name</th><th>HSN</th><th>Unit</th><th>Net Qty</th><th>Rate</th><th>Amount</th><th>Tax %</th><th>CGST</th><th>SGST</th><th>IGST</th><th class="text-end">Total</th></tr></thead>
                            <tbody id="secParts"></tbody>
                        </table>
                    </div>

                    <div class="field-section-label">Labour</div>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm mb-0" style="white-space:nowrap;">
                            <thead class="table-light">
                                <tr><th>#</th><th>Code</th><th>Labour</th><th>HSN</th><th>Qty</th><th>Rate</th><th>Amount</th><th>Tax %</th><th>CGST</th><th>SGST</th><th>IGST</th><th class="text-end">Total</th></tr>
                            </thead>
                            <tbody id="secLabour"></tbody>
                        </table>
                    </div>

                    <div class="field-section-label">Summary</div>
                    <div class="row g-3 mb-3" id="secSummary"></div>
                    <div class="jcc-grand"><span class="fw-bold">Grand Total (Parts + Labour incl. GST)</span><b id="grandTotal">₹0.00</b></div>

                    <div class="text-end mt-4">
                        <span id="closedBadge" class="badge bg-success fs-6 d-none"></span>
                        <button type="button" class="btn btn-danger" id="btnClose">
                            <i class="ti ti-lock me-1"></i>Close Job Card
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const esc   = v => $('<div>').text(v ?? '').html();
    const num   = v => (parseFloat(v) || 0);
    const money = v => '₹' + num(v).toFixed(2);
    const qty   = v => String(+num(v).toFixed(3));

    const readonly   = @json($readonly);
    const selectedId = @json($selectedId);

    $('#jobcardId').select2({ width: '100%', placeholder: 'Select Job Card' });

    const kv = (l, v) => `<div class="col-lg-3 col-md-6"><small class="text-muted d-block">${l}</small><b>${esc(v || '-')}</b></div>`;
    const empty = (cols, msg) => `<tr><td colspan="${cols}" class="text-center text-muted py-3">${msg}</td></tr>`;

    function load(id) {
        if (!id) { $('#detailArea').addClass('d-none'); return; }

        $.getJSON("{{ route('job-card-close.details', ':id') }}".replace(':id', id))
            .done(render)
            .fail(() => toastr.error('Failed to load job card details.'));
    }

    function render(res) {
        const j = res.jobcard, s = res.summary;

        $('#secParty').html(
            kv('Job Card No', j.jobCardNo) + kv('Job Card Date', j.jobCardDate + ' ' + (j.jobCardTime || '')) +
            kv('Party', j.accountName) + kv('Mobile', j.mobileNo) + kv('City', j.cityName)
        );

        $('#secVehicle').html(
            kv('Model', j.modelName) + kv('Variant', j.variantName) + kv('Colour', j.colourName) +
            kv('Registration No', j.registrationNo) + kv('Chassis No', j.chassisNo) + kv('Battery No', j.batteryNo) +
            kv('Motor No', j.motorNo) + kv('Charger No', j.chargerNo) + kv('Key No', j.keyNo) + kv('KMs', j.kms)
        );

        $('#secServices').html(res.services.map((r, i) =>
            `<tr><td>${i + 1}</td><td>${esc(r.customerVoice)}</td><td>${esc(r.complaintName)}</td><td>${esc(r.solutionName)}</td></tr>`
        ).join('') || empty(4, 'No services added.'));

        const gstCells = r =>
            `<td>${num(r.rate).toFixed(2)}</td><td>${num(r.amount).toFixed(2)}</td><td>${num(r.taxSlab)}%</td>
             <td>${num(r.cgst).toFixed(2)}</td><td>${num(r.sgst).toFixed(2)}</td><td>${num(r.igst).toFixed(2)}</td>
             <td class="text-end">${num(r.netAmount).toFixed(2)}</td>`;

        $('#secParts').html(res.parts.map((p, i) =>
            `<tr><td>${i + 1}</td><td>${esc(p.code)}</td><td>${esc(p.name)}</td><td>${esc(p.hsnCode)}</td><td>${esc(p.unit)}</td><td class="fw-bold text-primary">${qty(p.qty)}</td>${gstCells(p)}</tr>`
        ).join('') || empty(13, 'No parts requested.'));

        $('#secLabour').html(res.labour.map((l, i) =>
            `<tr><td>${i + 1}</td><td>${esc(l.code)}</td><td>${esc(l.name)}</td><td>${esc(l.hsnCode)}</td><td>${qty(l.qty)}</td>${gstCells(l)}</tr>`
        ).join('') || empty(12, 'No labour added.'));

        const stat = (l, v) => `<div class="col-lg-3 col-md-4 col-6"><div class="jcc-stat"><small>${l}</small><b>${v}</b></div></div>`;
        $('#secSummary').html(
            stat('Part Items', s.partItems) + stat('Parts Net Qty', qty(s.partQty)) + stat('Labour Lines', s.labourLines) +
            stat('Parts Amount', money(s.partAmount)) + stat('Labour Amount', money(s.labourAmount)) +
            stat('CGST', money(s.cgst)) + stat('SGST', money(s.sgst)) + stat('IGST', money(s.igst)) +
            stat('Total GST', money(s.gst)) + stat('Round Off', money(s.roundAmount))
        );
        $('#grandTotal').text(money(s.grandTotal));

        // Already closed? to button hide
        if (j.status === 'Closed') {
            $('#btnClose').addClass('d-none');
            $('#closedBadge').removeClass('d-none').text('Closed on ' + (j.closedOn || ''));
        } else {
            $('#btnClose').removeClass('d-none');
            $('#closedBadge').addClass('d-none');
        }

        $('#detailArea').removeClass('d-none');
    }

    $('#jobcardId').on('change', function () { load($(this).val()); });

    $('#btnClose').on('click', function () {
        const id = $('#jobcardId').val();
        if (!id) { toastr.error('Please select a job card.'); return; }

        Swal.fire({
            title: 'Close this job card?',
            text: 'After closing, parts and labour cannot be added.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Close',
            buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-light' }
        }).then(function (r) {
            if (!r.isConfirmed) return;

            const $b = $('#btnClose').prop('disabled', true);
            $.post("{{ route('job-card-close.store') }}", { jobcardId: id })
                .done(function (res) {
                    toastr.success(res.success || 'Job card closed.');
                    setTimeout(() => window.location.href = "{{ route('job-card-close') }}", 700);
                })
                .fail(function (xhr) {
                    const e = xhr.responseJSON?.errors;
                    toastr.error(e ? Object.values(e)[0][0] : (xhr.responseJSON?.message || 'Something went wrong.'));
                    $b.prop('disabled', false);
                });
        });
    });

    if (selectedId) $('#jobcardId').val(selectedId).trigger('change');
});
</script>
@endpush