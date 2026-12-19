@extends('employee.layouts.app')
@section('title', 'Job Card Part Request')

@section('content')
<style>
    .field-section-label { font-size: 13px; font-weight: 600; color: #003399; text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin-bottom: 14px; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Job Card Part Request Entry</div>
            <a href="{{ route('employee.storemanager.job-card-part-request') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <div class="card">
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
                        <label class="form-label fw-bold" id="lblSrc">Select Issue No</label>
                        <select class="form-select" id="issueId" style="width:100%"><option value=""></option></select>
                    </div>
                    <div class="col-lg-3 col-md-6"><label class="form-label fw-bold">Job Card</label><input type="text" class="form-control" id="jobCardNo" readonly></div>
                    <div class="col-lg-3 col-md-6"><label class="form-label fw-bold" id="lblNo">Issue ID</label><input type="text" class="form-control" id="requestNo" readonly></div>
                    <div class="col-lg-3 col-md-6"><label class="form-label fw-bold" id="lblDate">Issue Date</label><input type="date" class="form-control" id="requestDate" value="{{ now()->format('Y-m-d') }}"></div>

                    <div class="col-lg-4">
                        <label class="form-label fw-bold">Select Item</label>
                        <select class="form-select" id="itemSelect" style="width:100%"><option value=""></option></select>
                    </div>
                    <div class="col-lg-3 col-md-6"><label class="form-label fw-bold">Item Code</label><input type="text" class="form-control" id="fCode" readonly></div>
                    <div class="col-lg-5 col-md-6"><label class="form-label fw-bold">Item Name</label><input type="text" class="form-control" id="fName" readonly></div>
                </div>

                <hr class="my-4">

                <div class="row g-3 align-items-end">
                    <div class="col-lg-2 col-md-4"><label class="form-label fw-bold">HSN Code</label><input type="text" class="form-control" id="fHsn" readonly></div>
                    <div class="col-lg-1 col-md-4"><label class="form-label fw-bold">Unit</label><input type="text" class="form-control" id="fUnit" readonly></div>
                    <div class="col-lg-2 col-md-4"><label class="form-label fw-bold">Item Location</label><input type="text" class="form-control" id="fLoc" readonly></div>
                    <div class="col-lg-2 col-md-4"><label class="form-label fw-bold">Item Category</label><input type="text" class="form-control" id="fCat" readonly></div>
                    <div class="col-lg-2 col-md-4"><label class="form-label fw-bold">Order Qty</label><input type="text" class="form-control" id="fOrder" readonly></div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fw-bold text-primary" id="lblQty">Issue Qty</label>
                        <input type="number" class="form-control" id="fQty" min="0" step="any" placeholder="Enter Qty">
                    </div>
                    <div class="col-lg-1 col-md-4"><button type="button" class="btn btn-primary w-100" id="btnStage"><i class="fa-solid fa-check"></i></button></div>
                    <div class="col-12"><small class="text-muted" id="fHint"></small></div>
                </div>

                <hr class="my-4">

                <div class="field-section-label">Staged Items</div>
                <div class="table-responsive border rounded">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Item Code</th><th>Item Name</th><th>HSN Code</th><th>Unit</th><th>Location</th><th>Qty</th><th class="text-center">Action</th></tr>
                        </thead>
                        <tbody id="stagedBody"></tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="button" class="btn btn-primary" id="btnSave"><i class="ti ti-device-floppy me-1"></i>Save</button>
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
    const requestNos = @json($requestNos);
    const type = () => $('input[name="entryType"]:checked').val();

    let issues = [], items = [], staged = [];

    $('#issueId').select2({ width: '100%', placeholder: 'Select Issue No' });
    $('#itemSelect').select2({ width: '100%', placeholder: 'Select Item' });

    const options = (rows, label) => '<option value=""></option>' + rows.map(r => `<option value="${r.id}">${esc(label(r))}</option>`).join('');
    const findItem = () => items.find(x => String(x.id) === String($('#itemSelect').val()));
    const stagedQty = id => staged.filter(s => s.id == id).reduce((a, s) => a + s.qty, 0);

    function clearFields() {
        $('#fCode, #fName, #fHsn, #fUnit, #fLoc, #fCat, #fOrder, #fQty').val('');
        $('#fHint').text('');
    }

    function resetItems() {
        items = []; staged = [];
        $('#itemSelect').html('<option value=""></option>').trigger('change.select2');
        clearFields(); renderStaged();
    }

    function loadIssues() {
        issues = [];
        $('#issueId').html('<option value=""></option>').trigger('change.select2');
        $('#jobCardNo').val('');
        resetItems();

        const t = type();
        $.getJSON("{{ route('employee.storemanager.job-card-part-request.issues') }}", { type: t }).done(function (res) {
            if (t !== type()) return;
            issues = res;
            $('#issueId').html(options(res, r => r.entryNo)).trigger('change.select2');
        });
    }

    $('#issueId').on('change', function () {
        const id = $(this).val(), t = type();
        const issue = issues.find(x => String(x.id) === String(id));
        $('#jobCardNo').val(issue ? issue.jobCardNo : '');
        resetItems();
        if (!issue) return;

        $.getJSON("{{ route('employee.storemanager.job-card-part-request.items') }}", { issueId: id, type: t }).done(function (res) {
            if (id !== $('#issueId').val() || t !== type()) return;
            items = res;
            $('#itemSelect').html(options(res, r => `${r.itemName} (${r.codeNo})`)).trigger('change.select2');
            if (!res.length) toastr.info('No pending items for this issue no.');
        });
    });

    $('#itemSelect').on('change', function () {
        const r = findItem();
        if (!r) { clearFields(); return; }
        $('#fCode').val(r.codeNo); $('#fName').val(r.itemName); $('#fHsn').val(r.hsnCode);
        $('#fUnit').val(r.unit); $('#fLoc').val(r.location); $('#fCat').val(r.itemCategory);
        $('#fOrder').val(fmt(r.orderQty)); $('#fQty').val('').focus();
    });

    $('#btnStage').on('click', function () {
        const r = findItem(), qty = +num($('#fQty').val()).toFixed(3);

        if (!r)       { toastr.error('Please select an item.'); return; }
        if (qty <= 0) { toastr.error('Please enter a valid qty.'); return; }

        const left = +(r.orderQty - stagedQty(r.id)).toFixed(3);
        if (qty > left) { toastr.error('Max allowed qty is ' + fmt(left)); return; }

        const ex = staged.find(s => s.id == r.id);
        if (ex) ex.qty = +(ex.qty + qty).toFixed(3);
        else staged.push({ id: r.id, code: r.codeNo, name: r.itemName, hsn: r.hsnCode, unit: r.unit, loc: r.location, qty, max: r.orderQty });

        renderStaged();
        $('#itemSelect').val('').trigger('change');
    });

    function renderStaged() {
        const h = staged.map((s, i) => `
            <tr>
                <td>${esc(s.code)}</td><td>${esc(s.name)}</td><td>${esc(s.hsn)}</td><td>${esc(s.unit)}</td><td>${esc(s.loc)}</td>
                <td style="width:140px"><input type="number" class="form-control form-control-sm st-qty" data-i="${i}" value="${s.qty}" min="0" step="any"></td>
                <td class="text-center"><a href="#" class="text-danger st-del" data-i="${i}"><i class="ti ti-trash"></i></a></td>
            </tr>`).join('');
        $('#stagedBody').html(h || '<tr><td colspan="7" class="text-center text-muted py-4">No items staged yet. Select an item above and confirm.</td></tr>');
    }

    // Table me qty edit: max se zyada nahi
    $(document).on('change', '.st-qty', function () {
        const s = staged[$(this).data('i')], q = +num($(this).val()).toFixed(3);
        if (q <= 0 || q > s.max) { toastr.error('Qty must be between 0 and ' + fmt(s.max)); $(this).val(s.qty); return; }
        s.qty = q;
    });

    $(document).on('click', '.st-del', function (e) {
        e.preventDefault();
        staged.splice($(this).data('i'), 1);
        renderStaged();
    });

    function applyType() {
        const t = type();
        $('#requestNo').val(requestNos[t]);
        $('#lblNo').text(t + ' ID'); $('#lblDate').text(t + ' Date'); $('#lblQty').text(t + ' Qty');
        $('#lblSrc').text(`Select ${t} No`);
        $('#issueId').select2({ width: '100%', placeholder: `Select ${t} No` });
        loadIssues();
    }
    $('input[name="entryType"]').on('change', applyType);

    $('#btnSave').on('click', function () {
        if (!$('#issueId').val()) { toastr.error('Please select an issue no.'); return; }
        if (!staged.length)       { toastr.error('Please add at least one item.'); return; }

        const $b = $(this).prop('disabled', true);
        $.post("{{ route('employee.storemanager.job-card-part-request.store') }}", {
            type: type(),
            issueId: $('#issueId').val(),
            requestDate: $('#requestDate').val(),
            items: staged.map(s => ({ sparepartitemId: s.id, qty: s.qty }))
        }).done(function (res) {
            toastr.success(res.success);
            setTimeout(() => window.location.href = "{{ route('employee.storemanager.job-card-part-request') }}", 700);
        }).fail(function (xhr) {
            const e = xhr.responseJSON?.errors;
            toastr.error(e ? Object.values(e)[0][0] : (xhr.responseJSON?.message || 'Something went wrong.'));
            $b.prop('disabled', false);
        });
    });

    applyType();
});
</script>
@endpush
