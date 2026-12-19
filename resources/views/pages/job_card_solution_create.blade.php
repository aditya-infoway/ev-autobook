@extends('layouts.app')
@section('title', 'Job Card Solution Entry')

@section('content')
<style>
    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399; text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin-bottom: 14px;
    }
    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">Job Card Solution Entry</div>
        <a href="{{ route('job-card-solution') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">

            <div class="d-flex gap-4 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="entryType" id="typeIssue" value="Issue" checked>
                    <label class="form-check-label fw-semibold" for="typeIssue">Issue</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="entryType" id="typeReturn" value="Return">
                    <label class="form-check-label fw-semibold" for="typeReturn">Return</label>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold" id="lblEntryNo">Issue ID</label>
                    <input type="text" class="form-control" id="entryNo" value="{{ $issueNo }}" readonly>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold" id="lblEntryDate">Issue Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" id="entryDate" value="{{ now()->format('d-m-Y') }}">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold">Select Job Card</label>
                    <select class="form-select" id="jobcardId" style="width:100%">
                        <option value=""></option>
                        @foreach($jobcardList as $jc)
                            <option value="{{ $jc->id }}">{{ $jc->jobCardNo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="my-4">

            <div class="row g-3 align-items-end">
                <div class="col-lg-4 col-md-12">
                    <label class="form-label fw-bold">Select Item</label>
                    <select class="form-select" id="itemSelect" style="width:100%"><option value=""></option></select>
                </div>
                <div class="col-lg-3 col-md-6"><label class="form-label fw-bold">Item Code</label><input type="text" class="form-control" id="fCode" readonly></div>
                <div class="col-lg-5 col-md-6"><label class="form-label fw-bold">Item Name</label><input type="text" class="form-control" id="fName" readonly></div>

                <div class="col-lg-2 col-md-6"><label class="form-label fw-bold">HSN Code</label><input type="text" class="form-control" id="fHsn" readonly></div>
                <div class="col-lg-3 col-md-6"><label class="form-label fw-bold">Unit</label><input type="text" class="form-control" id="fUnit" readonly></div>
                <div class="col-lg-3 col-md-6"><label class="form-label fw-bold">Item Category</label><input type="text" class="form-control" id="fCat" readonly></div>
                <div class="col-lg-3 col-md-6"><label class="form-label fw-bold text-primary" id="lblQty">Issue Qty</label><input type="number" class="form-control" id="fQty" min="0" step="any" placeholder="Enter Qty"></div>
                <div class="col-lg-1 col-md-6"><button type="button" class="btn btn-primary w-100" id="btnStage"><i class="fa-solid fa-check"></i></button></div>
            </div>

            <hr class="my-4">

            <div class="field-section-label">Staged Items</div>
            <div class="table-responsive border rounded">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Item Code</th><th>Item Name</th><th>HSN Code</th><th>Unit</th><th>Qty</th><th class="text-center">Action</th></tr>
                    </thead>
                    <tbody id="stagedBody"></tbody>
                </table>
            </div>

            <div class="text-end mt-3">
                <button type="button" class="btn btn-primary" id="btnSave"><i class="ti ti-device-floppy me-1"></i><span id="saveLabel">Save All Issued Items</span></button>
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

    const esc = v => $('<div>').text(v ?? '').html();
    const num = v => (parseFloat(v) || 0);
    const fmt = v => String(+num(v).toFixed(3));

    const entryNos = { Issue: @json($issueNo), Return: @json($returnNo) };

    $('#jobcardId').select2({ width: '100%', placeholder: 'Select Job Card' });
    $('#itemSelect').select2({ width: '100%', placeholder: 'Search Item' });

    let staged = [];       // { id, code, name, hsn, unit, cat, qty, max }
    let itemList = [];     // current dropdown source

    const type = () => $('input[name="entryType"]:checked').val();

    /* ═══════ ITEM DROPDOWN ═══════ */
    function fillItemSelect() {
        let h = '<option value=""></option>';
        itemList.forEach(r => h += `<option value="${r.id}">${esc(r.itemName)} (${esc(r.codeNo)})</option>`);
        $('#itemSelect').html(h).val('').trigger('change.select2');
        clearItemFields();
    }

    function clearItemFields() {
        $('#fCode, #fName, #fHsn, #fUnit, #fCat, #fQty').val('');
    }

    function loadItems() {
        itemList = [];
        fillItemSelect();

        if (type() === 'Issue') {
            $.getJSON("{{ route('job-card-solution.items') }}").done(r => { itemList = r; fillItemSelect(); });
        } else {
            const jc = $('#jobcardId').val();
            if (!jc) return;
            $.getJSON("{{ route('job-card-solution.issued-items') }}", { jobcardId: jc })
                .done(r => { itemList = r; fillItemSelect(); if (!r.length) toastr.info('No issued items for this job card.'); });
        }
    }

    $('#itemSelect').on('change', function () {
        const r = itemList.find(x => String(x.id) === String($(this).val()));
        if (!r) { clearItemFields(); return; }
        $('#fCode').val(r.codeNo); $('#fName').val(r.itemName); $('#fHsn').val(r.hsnCode);
        $('#fUnit').val(r.unit); $('#fCat').val(r.itemCategory);
    });

    /* ═══════ TYPE TOGGLE ═══════ */
    function applyType() {
        const t = type();
        $('#entryNo').val(entryNos[t]);
        $('#lblEntryNo').text(t + ' ID');
        $('#lblEntryDate').text(t + ' Date');
        $('#lblQty').text(t + ' Qty');
        $('#lblAvail').text(t === 'Issue' ? 'Available Stock' : 'Returnable Qty');
        $('#saveLabel').text(t === 'Issue' ? 'Save All Issued Items' : 'Save All Returned Items');
        staged = []; renderStaged();
        loadItems();
    }
    $('input[name="entryType"]').on('change', applyType);

    $('#jobcardId').on('change', function () {
        if (staged.length) { staged = []; renderStaged(); toastr.info('Staged items cleared.'); }
        if (type() === 'Return') loadItems();
    });

    /* ═══════ STAGE ═══════ */
    const stagedQty = id => staged.filter(s => s.id == id).reduce((a, s) => a + s.qty, 0);

    $('#btnStage').on('click', function () {
        if (!$('#jobcardId').val()) { toastr.error('Please select a job card.'); return; }

        const r = itemList.find(x => String(x.id) === String($('#itemSelect').val()));
        const qty = num($('#fQty').val());

        if (!r)       { toastr.error('Please select an item.'); return; }
        if (qty <= 0) { toastr.error('Please enter a valid qty.'); return; }

        if (stagedQty(r.id) + qty > r.available + 1e-9) {
            if(type() === 'Return'){
                toastr.error('Cannot return more than issued. Returnable: ' + fmt(r.available - stagedQty(r.id)));
                return;
            }
        }

        const ex = staged.find(s => s.id == r.id);
        if (ex) ex.qty = +(ex.qty + qty).toFixed(3);
        else staged.push({ id: r.id, code: r.codeNo, name: r.itemName, hsn: r.hsnCode, unit: r.unit, qty, max: r.available });

        renderStaged();
        $('#itemSelect').val('').trigger('change');
    });

    function renderStaged() {
        const h = staged.map((s, i) => `
            <tr>
                <td>${esc(s.code)}</td><td>${esc(s.name)}</td><td>${esc(s.hsn)}</td><td>${esc(s.unit)}</td>
                <td class="fw-bold text-primary">${fmt(s.qty)}</td>
                <td class="text-center">
                    <a href="#" class="text-primary me-2 st-edit" data-i="${i}"><i class="ti ti-edit"></i></a>
                    <a href="#" class="text-danger st-del" data-i="${i}"><i class="ti ti-trash"></i></a>
                </td>
            </tr>`).join('');
        $('#stagedBody').html(h || '<tr><td colspan="6" class="text-center text-muted py-4">No items staged yet. Select an item above and confirm.</td></tr>');
    }

    $(document).on('click', '.st-del', function (e) {
        e.preventDefault();
        staged.splice($(this).data('i'), 1);
        renderStaged();
    });

    $(document).on('click', '.st-edit', function (e) {
        e.preventDefault();
        const s = staged[$(this).data('i')];

        Swal.fire({
            title: 'Edit Qty', input: 'number', inputValue: s.qty,
            inputAttributes: { min: 0, step: 'any' },
            showCancelButton: true, confirmButtonText: 'Update', buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success me-2', cancelButton: 'btn btn-danger' }
        }).then(function (r) {
            if (!r.isConfirmed) return;
            const q = num(r.value);
            if (q <= 0)       { toastr.error('Please enter a valid qty.'); return; }
            if (q > s.max)    { toastr.error('Max allowed qty is ' + fmt(s.max)); return; }
            s.qty = q;
            renderStaged();
        });
    });

    /* ═══════ SAVE ═══════ */
    $('#btnSave').on('click', function () {
        if (!$('#jobcardId').val())      { toastr.error('Please select a job card.'); return; }
        if (!staged.length)              { toastr.error('Please add at least one item.'); return; }

        const $b = $(this).prop('disabled', true);

        $.post("{{ route('job-card-solution.store') }}", {
            type: type(),
            jobcardId: $('#jobcardId').val(),
            entryDate: $('#entryDate').val(),
            items: staged.map(s => ({ sparepartitemId: s.id, qty: s.qty }))
        }).done(function (res) {
            toastr.success(res.success || 'Saved.');
            setTimeout(() => window.location.href = "{{ route('job-card-solution') }}", 700);
        }).fail(function (xhr) {
            const e = xhr.responseJSON?.errors;
            toastr.error(e ? Object.values(e)[0][0] : (xhr.responseJSON?.message || 'Something went wrong.'));
            $b.prop('disabled', false);
        });
    });

    renderStaged();
    loadItems();
});
</script>
@endpush