@extends('layouts.app')
@section('title', 'Generate Job Card Invoice')

@section('content')
<style>
    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399; text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin: 22px 0 14px;
    }
    .jci-stat { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; }
    .jci-stat small { color: #64748b; display: block; font-size: 12px; }
    .jci-stat b { font-size: 18px; }
    .jci-grand { background: #003399; color: #fff; border-radius: 8px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; }
    .jci-grand b { font-size: 22px; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Generate Job Card Invoice</div>
            <a href="{{ route('job-card-invoice') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <div class="card mb-3">
            <div class="card-body">

                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Select Job Card</label>
                        <select class="form-select" id="jobcardId" style="width:100%">
                            <option value=""></option>
                            @foreach($jobcardList as $jc)
                                <option value="{{ $jc->id }}">{{ $jc->jobCardNo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Invoice Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" id="invDate" value="{{ now()->format('d-m-Y') }}">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Terms</label>
                        <select class="form-select" id="terms">
                            <option value="Credit">Credit</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank">Bank</option>
                            <option value="Cash/Bank">Cash/Bank</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Invoice No</label>
                        <input type="text" class="form-control" id="invoiceNo" value="{{ $invoiceNo }}" readonly>
                    </div>

                    <div class="col-lg-3 col-md-6" id="dueDateDiv">
                        <label class="form-label fw-bold">Due Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" id="dueDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-none" id="cashAccDiv">
                        <label class="form-label fw-bold">Cash Account</label>
                        <select class="form-select" id="cashAccountId"><option value="">Select Cash Account</option></select>
                    </div>
                    <div class="col-lg-3 col-md-6 d-none" id="cashAmtDiv">
                        <label class="form-label fw-bold">Cash Amount</label>
                        <input type="number" class="form-control" id="cashAmount" min="0" step="any" placeholder="0.00">
                    </div>

                    <div class="col-lg-3 col-md-6 d-none" id="bankAccDiv">
                        <label class="form-label fw-bold">Bank Account</label>
                        <div class="d-flex gap-2">
                            <select class="form-select" id="bankAccountId"><option value="">Select Bank Account</option></select>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#bankModal" title="Bank details">
                                <i class="fa-solid fa-building-columns"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 d-none" id="bankAmtDiv">
                        <label class="form-label fw-bold">Bank Amount</label>
                        <input type="number" class="form-control" id="bankAmount" min="0" step="any" placeholder="0.00">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Narration</label>
                        <input type="text" class="form-control" id="narration" placeholder="Enter narration">
                    </div>
                </div>

                <div id="detailArea" class="d-none">

                    <div class="field-section-label">Party Details</div>
                    <div class="row g-3" id="secParty"></div>

                    <div class="field-section-label">Parts</div>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm mb-0" style="white-space:nowrap;">
                            <thead class="table-light">
                                <tr><th>#</th><th>Code</th><th>Item</th><th>HSN</th><th>Unit</th><th>Qty</th><th>Rate</th><th>Amount</th><th>Tax %</th><th>CGST</th><th>SGST</th><th>IGST</th><th class="text-end">Total</th></tr>
                            </thead>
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

                    <div class="field-section-label">Amount Summary</div>
                    <div class="row g-3 mb-3" id="secSummary"></div>
                    <div class="jci-grand"><span class="fw-bold">Grand Total</span><b id="grandTotal">₹0.00</b></div>

                    <div class="text-end mt-4">
                        <a href="{{ route('job-card-invoice') }}" class="btn btn-light me-2">Cancel</a>
                        <button type="button" class="btn btn-primary" id="btnSave"><i class="ti ti-device-floppy me-1"></i>Save Invoice</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bank details modal --}}
<div class="modal fade" id="bankModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Bank Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="fw-bold mb-2">Mode:</label>
                <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI','CARD'] as $m)
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="mode" value="{{ $m }}" id="m{{ $m }}" {{ $m === 'UPI' ? 'checked' : '' }}>
                            <label class="form-check-label" for="m{{ $m }}">{{ $m }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="row d-none" id="chequeRow">
                    <div class="col-md-4 mb-3"><label class="form-label">Cheque No.</label><input type="text" class="form-control" id="chequeNo"></div>
                    <div class="col-md-4 mb-3"><label class="form-label">Cheque Date</label><input type="text" class="form-control datepicker" id="chequeDate"></div>
                    <div class="col-md-4 mb-3"><label class="form-label">Cheque Clear Date</label><input type="text" class="form-control datepicker" id="chequeClearDate"></div>
                </div>
                <label class="form-label">Narration</label>
                <input type="text" class="form-control" id="bankNarration" placeholder="Enter narration">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Done</button>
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

    let grand = 0;

    $('#jobcardId').select2({ width: '100%', placeholder: 'Select Job Card' });

    /* ═══════ ACCOUNTS ═══════ */
    function loadAccounts(groupId, $sel, label) {
        $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId).done(function (list) {
            $sel.html('<option value="">' + label + '</option>' +
                (list || []).map(c => `<option value="${c.id}">${esc(c.accountName)}</option>`).join(''));
        }).fail(() => toastr.error('Failed to load accounts.'));
    }
    loadAccounts(4, $('#cashAccountId'), 'Select Cash Account');   // cash
    loadAccounts(1, $('#bankAccountId'), 'Select Bank Account');   // bank

    /* ═══════ TERMS ═══════ */
    function applyTerms() {
        const t = $('#terms').val();
        $('#dueDateDiv').toggleClass('d-none', t !== 'Credit');
        $('#cashAccDiv').toggleClass('d-none', !(t === 'Cash' || t === 'Cash/Bank'));
        $('#bankAccDiv').toggleClass('d-none', !(t === 'Bank' || t === 'Cash/Bank'));
        $('#cashAmtDiv, #bankAmtDiv').toggleClass('d-none', t !== 'Cash/Bank');
    }
    $('#terms').on('change', applyTerms);
    applyTerms();

    // Cash/Bank: cash dalte hi bank auto = grand - cash
    $('#cashAmount').on('input', function () {
        $('#bankAmount').val(Math.max(0, grand - num($(this).val())).toFixed(2));
    });
    $('#bankAmount').on('input', function () {
        $('#cashAmount').val(Math.max(0, grand - num($(this).val())).toFixed(2));
    });

    $('input[name="mode"]').on('change', function () {
        $('#chequeRow').toggleClass('d-none', $(this).val() !== 'CHEQUE');
    });

    /* ═══════ JOB CARD DETAILS ═══════ */
    const kv = (l, v) => `<div class="col-lg-3 col-md-6"><small class="text-muted d-block">${l}</small><b>${esc(v || '-')}</b></div>`;

    const lineRow = (i, n) => `<tr><td>${n + 1}</td><td>${esc(i.code)}</td><td>${esc(i.name)}</td><td>${esc(i.hsnCode)}</td>
        ${i.unit !== undefined && i.sparepartitemId ? `<td>${esc(i.unit)}</td>` : ''}
        <td>${qty(i.qty)}</td><td>${num(i.rate).toFixed(2)}</td><td>${num(i.amount).toFixed(2)}</td><td>${num(i.taxSlab)}%</td>
        <td>${num(i.cgst).toFixed(2)}</td><td>${num(i.sgst).toFixed(2)}</td><td>${num(i.igst).toFixed(2)}</td>
        <td class="text-end">${num(i.netAmount).toFixed(2)}</td></tr>`;

    const empty = (c, m) => `<tr><td colspan="${c}" class="text-center text-muted py-3">${m}</td></tr>`;

    function load(id) {
        grand = 0;
        if (!id) { $('#detailArea').addClass('d-none'); return; }

        $.getJSON("{{ route('job-card-invoice.details', ':id') }}".replace(':id', id))
            .done(render)
            .fail(function (xhr) {
                $('#detailArea').addClass('d-none');
                toastr.error(xhr.responseJSON?.message || 'Failed to load job card details.');
            });
    }

    function render(res) {
        const j = res.jobcard, s = res.summary;
        grand = num(s.grandTotal);

        $('#secParty').html(
            kv('Job Card No', j.jobCardNo) + kv('Job Card Date', j.jobCardDate) + kv('Party', j.accountName) +
            kv('Mobile', j.mobileNo) + kv('City', j.cityName) + kv('Vehicle', [j.modelName, j.variantName, j.colourName].filter(Boolean).join(' / ')) +
            kv('Registration No', j.registrationNo) + kv('GST Type', res.sameState ? 'CGST + SGST (Same State)' : 'IGST (Other State)')
        );

        $('#secParts').html(res.parts.map(lineRow).join('') || empty(13, 'No parts issued.'));
        $('#secLabour').html(res.labour.map((l, n) => lineRow(Object.assign({}, l, { unit: undefined }), n)
            .replace(/^(<tr>)/, '$1')).join('') || empty(12, 'No labour added.'));

        const stat = (l, v) => `<div class="col-lg-3 col-md-4 col-6"><div class="jci-stat"><small>${l}</small><b>${v}</b></div></div>`;
        $('#secSummary').html(
            stat('Parts Amount', money(s.partAmount)) + stat('Labour Amount', money(s.labourAmount)) +
            stat('Taxable Value', money(s.taxable)) + stat('Total GST', money(s.gst)) +
            stat('CGST', money(s.cgst)) + stat('SGST', money(s.sgst)) + stat('IGST', money(s.igst)) +
            stat('Round Off', money(s.roundAmount))
        );
        $('#grandTotal').text(money(s.grandTotal));

        if ($('#terms').val() === 'Cash/Bank') { $('#cashAmount, #bankAmount').val(''); }
        $('#detailArea').removeClass('d-none');
    }

    $('#jobcardId').on('change', function () { load($(this).val()); });

    /* ═══════ SAVE ═══════ */
    $('#btnSave').on('click', function () {
        const t = $('#terms').val();
        const mode = $('input[name="mode"]:checked').val();

        if (!$('#jobcardId').val()) { toastr.error('Please select a job card.'); return; }
        if (!$('#invDate').val())   { toastr.error('Please select invoice date.'); return; }
        if (t === 'Credit' && !$('#dueDate').val()) { toastr.error('Please select due date.'); return; }
        if ((t === 'Cash' || t === 'Cash/Bank') && !$('#cashAccountId').val()) { toastr.error('Please select cash account.'); return; }
        if ((t === 'Bank' || t === 'Cash/Bank') && !$('#bankAccountId').val()) { toastr.error('Please select bank account.'); return; }
        if (t === 'Cash/Bank' && Math.abs(num($('#cashAmount').val()) + num($('#bankAmount').val()) - grand) > 0.01) {
            toastr.error('Cash + Bank amount must be equal to Grand Total.'); return;
        }
        if ((t === 'Bank' || t === 'Cash/Bank') && mode === 'CHEQUE' && !$('#chequeNo').val()) {
            $('#bankModal').modal('show'); return;
        }

        const $b = $(this).prop('disabled', true);

        $.post("{{ route('job-card-invoice.store') }}", {
            jobcardId: $('#jobcardId').val(),
            date: $('#invDate').val(),
            terms: t,
            dueDate: $('#dueDate').val(),
            narration: $('#narration').val(),
            cashAccountId: $('#cashAccountId').val(),
            bankAccountId: $('#bankAccountId').val(),
            cashAmount: $('#cashAmount').val(),
            bankAmount: $('#bankAmount').val(),
            mode: (t === 'Bank' || t === 'Cash/Bank') ? mode : '',
            chequeNo: $('#chequeNo').val(),
            chequeDate: $('#chequeDate').val(),
            chequeClearDate: $('#chequeClearDate').val(),
            bankNarration: $('#bankNarration').val()
        }).done(function (res) {
            toastr.success(res.success || 'Invoice generated.');
            setTimeout(() => window.location.href = "{{ route('job-card-invoice') }}", 700);
        }).fail(function (xhr) {
            const e = xhr.responseJSON?.errors;
            toastr.error(e ? Object.values(e)[0][0] : (xhr.responseJSON?.message || 'Something went wrong.'));
            $b.prop('disabled', false);
        });
    });
});
</script>
@endpush