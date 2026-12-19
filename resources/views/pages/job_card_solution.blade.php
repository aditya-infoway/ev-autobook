@extends('layouts.app')
@section('title', 'Job Card Solution')

@section('content')
<style>
    .jcs-wide { width: 760px !important; max-width: 100vw; }
    .jcs-card { border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 16px; overflow: hidden; }
    .jcs-meta { background: #f8fafc; padding: 12px 16px; display: flex; flex-wrap: wrap; gap: 24px; }
    .jcs-meta small { display: block; color: #64748b; font-size: 12px; }
    .jcs-meta b { font-size: 13.5px; }
    .jcs-card table { margin: 0; font-size: 13px; }
    .jcs-card th { font-size: 11.5px; text-transform: uppercase; color: #334155; }
    .jcs-total { padding: 8px 16px; text-align: right; font-weight: 600; border-top: 1px solid #e2e8f0; }
    .jcs-stat { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; }
    .jcs-stat small { color: #64748b; display: block; font-size: 12px; }
    .jcs-stat b { font-size: 20px; }
    .jcs-grand { background: #003399; color: #fff; border-radius: 8px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; }
    .jcs-grand b { font-size: 22px; }
    .badge-soft { background: #e8f0fe; color: #003399; border-radius: 20px; padding: 2px 10px; font-size: 12px; }

    /* ── Fixed width drawer ── */
    .offcanvas.jcs-wide {
        --bs-offcanvas-width: 900px;      /* yahan width badlo */
        width: var(--bs-offcanvas-width) !important;
        max-width: 100vw;
    }
    .offcanvas.jcs-wide .offcanvas-body { min-width: 0; }
    .offcanvas.jcs-wide .tab-content { min-width: 0; overflow-x: hidden; }

    /* ── Card: border radius bana rahe, scroll andar wale wrapper me ── */
    .jcs-card { border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 16px; overflow: hidden; }
    .jcs-scroll { overflow-x: auto; max-width: 100%; }
    .jcs-scroll table { min-width: 640px; white-space: nowrap; }   /* chhoti screen par scroll aayega */
    .jcs-scroll::-webkit-scrollbar { height: 8px; }
    .jcs-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }

    /* Tab ki lambi list ke liye vertical scroll */
    #tabParts, #tabLabour, #tabSummary { min-width: 0; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title"><div class="section-title mb-2">Job Card Solution</div></div>
            </div>
            <ul class="table-top-head">
                <li><a id="btnFilter" title="Filter"><i class="ti ti-filter"></i></a></li>
                <li><a id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a></li>
            </ul>
            <div class="page-btn d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" id="btnAddLabour"><i class="ti ti-tools me-1"></i>Add Labour</button>
                <a href="{{ route('job-card-solution.create') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Create Job Card Solution</a>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card mb-3 d-none" id="filterCard">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Job Card</label>
                        <select class="form-select select2" id="fJobcard" style="width:100%">
                            <option value="">All</option>
                            @foreach($jobcardList as $jc)
                                <option value="{{ $jc->id }}">{{ $jc->jobCardNo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label fw-bold">Date Range</label>
                        <input type="text" class="form-control" id="fDate" placeholder="Select Date Range" autocomplete="off">
                    </div>
                    <div class="col-lg-4">
                        <button type="button" class="btn btn-primary" id="fApply">Apply</button>
                        <button type="button" class="btn btn-light" id="fReset">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="jcsTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Job Card No.</th>
                                <th>Total Items</th>
                                <th>Total Qty</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Created On</th>
                                <th class="text-center no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ DETAILS DRAWER ═══════════ --}}
<div class="offcanvas offcanvas-end jcs-wide" tabindex="-1" id="detailsDrawer">
    <div class="offcanvas-header bg-theme text-white">
        <h5 class="offcanvas-title fw-bold text-white" id="drawerTitle">Job Card</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column">
        <ul class="nav nav-tabs px-3" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabParts" type="button" id="tabPartsBtn">Parts</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLabour" type="button" id="tabLabourBtn">Labour</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSummary" type="button">Summary</button></li>
        </ul>
        <div class="tab-content p-3 flex-grow-1" style="overflow-y:auto;">
            <div class="tab-pane fade show active" id="tabParts"></div>
            <div class="tab-pane fade" id="tabLabour"></div>
            <div class="tab-pane fade" id="tabSummary"></div>
        </div>
        <div class="p-3 border-top text-end">
            <button type="button" class="btn btn-light" data-bs-dismiss="offcanvas">Close</button>
        </div>
    </div>
</div>

{{-- ═══════════ ADD LABOUR DRAWER ═══════════ --}}
<div class="offcanvas offcanvas-end jcs-wide" tabindex="-1" id="labourDrawer">
    <div class="offcanvas-header bg-theme text-white">
        <h5 class="offcanvas-title fw-bold text-white">Add Labour</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Job Card</label>
                <select class="form-select" id="lJobcard" style="width:100%">
                    <option value=""></option>
                    @foreach($jobcardList as $jc)
                        <option value="{{ $jc->id }}">{{ $jc->jobCardNo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Labour Code</label>
                <select class="form-select" id="lLabour" style="width:100%">
                    <option value=""></option>
                </select>
            </div>
        </div>

        <div class="border rounded p-3 mb-3">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label fw-bold">Labour Code</label><input type="text" class="form-control" id="lCode" readonly></div>
                <div class="col-md-4"><label class="form-label fw-bold">Labour</label><input type="text" class="form-control" id="lName" readonly></div>
                <div class="col-md-4"><label class="form-label fw-bold">HSN Code</label><input type="text" class="form-control" id="lHsn" readonly></div>
                <div class="col-md-4"><label class="form-label fw-bold">Tax %</label><input type="text" class="form-control" id="lTax" readonly></div>
                <div class="col-md-4"><label class="form-label fw-bold">Qty</label><input type="number" class="form-control" id="lQty" min="0" step="any" value="1"></div>
                <div class="col-md-4"><label class="form-label fw-bold">Rate</label><input type="number" class="form-control" id="lRate" min="0" step="any"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-semibold">Amount: <span id="lAmount">₹0.00</span></span>
                <button type="button" class="btn btn-primary" id="lAdd"><i class="fa-solid fa-check"></i></button>
            </div>
        </div>

        <div class="table-responsive border rounded flex-grow-1">
            <table class="table table-sm mb-0 align-middle" style="min-width:640px; white-space:nowrap;">
                <thead class="table-light">
                    <tr><th>#</th><th>Code</th><th>Labour</th><th>HSN</th><th>Qty</th><th>Rate</th><th>Tax</th><th class="text-end">Total</th><th></th></tr>
                </thead>
                <tbody id="lBody"></tbody>
                <tfoot><tr class="fw-bold"><td colspan="7" class="text-end">Grand Total</td><td class="text-end" id="lGrand">₹0.00</td><td></td></tr></tfoot>
            </table>
        </div>

        <div class="pt-3 text-end border-top mt-3">
            <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="button" class="btn btn-primary" id="lSubmit">Submit</button>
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
    const money = v => '₹' + num(v).toFixed(2);
    const qtyFmt = v => String(+num(v).toFixed(3));

    /* ═══════ LIST ═══════ */
    $('#fJobcard').select2({ width: '100%' });
    $('#fDate').daterangepicker({ autoUpdateInput: false, locale: { format: 'DD-MM-YYYY', cancelLabel: 'Clear' } })
        .on('apply.daterangepicker', function (e, p) { $(this).val(p.startDate.format('DD-MM-YYYY') + ' - ' + p.endDate.format('DD-MM-YYYY')); })
        .on('cancel.daterangepicker', function () { $(this).val(''); });

    function filters() {
        const f = { jobcardId: $('#fJobcard').val() };
        const d = $('#fDate').val();
        if (d && d.includes(' - ')) { const p = d.split(' - '); f.dateFrom = p[0]; f.dateTo = p[1]; }
        return f;
    }

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#jcsTable')) {
        $('#jcsTable').DataTable().destroy();
    }

    const table = $('#jcsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('job-card-solution.data') }}", data: d => $.extend(d, filters()) },
        columns: [
            { data: null, orderable: false, searchable: false, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'jobCardNo' },
            { data: 'totalItems' },
            { data: 'totalQty' },
            { data: 'createdBy', orderable: false },
            { data: 'createdType', orderable: false },
            { data: 'createdOn', orderable: false },
            {
                data: null, orderable: false, searchable: false, className: 'text-start action-table-data',
                render: (d, t, r) => `
                    <div class="edit-delete-action d-flex align-items-center gap-1">
                        <a class="btn btn-sm ms-1 p-2 act-view" data-enc="${r.encrypted_id}" data-no="${esc(r.jobCardNo)}" title="View Details" data-bs-toggle="tooltip">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>`
            },
        ],
        order: [[1, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 70, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));
    $('#btnFilter').on('click', () => $('#filterCard').toggleClass('d-none'));
    $('#fApply').on('click', () => table.draw());
    $('#fReset').on('click', function () {
        $('#fJobcard').val('').trigger('change.select2');
        $('#fDate').val('');
        table.draw();
    });

    function exportUrl(base) {
        return base + '?' + $.param($.extend({ q: table.search() }, filters()));
    }
    $('#btnExcel').on('click', () => window.location = exportUrl("{{ route('job-card-solution.export.excel') }}"));
    $('#btnPdf').on('click', () => window.open(exportUrl("{{ route('job-card-solution.export.pdf') }}"), '_blank'));

    /* ═══════ DETAILS DRAWER ═══════ */
    const detailsDrawer = new bootstrap.Offcanvas('#detailsDrawer');

    $(document).on('click', '.act-view', function (e) {
        e.preventDefault();
        const enc = $(this).data('enc');

        $('#drawerTitle').text('Job Card ' + $(this).data('no'));
        $('#tabParts, #tabLabour, #tabSummary').html('<div class="text-center text-muted py-4">Loading...</div>');
        $('#tabPartsBtn').click();
        detailsDrawer.show();

        $.getJSON("{{ route('job-card-solution.details', ':id') }}".replace(':id', enc))
            .done(renderDetails)
            .fail(() => toastr.error('Failed to load details.'));
    });

    function renderDetails(res) {
        $('#tabPartsBtn').text('Parts (' + res.parts.length + ')');
        $('#tabLabourBtn').text('Labour (' + res.labour.length + ')');

        // Parts
        let p = '';
        res.parts.forEach(function (e) {
            p += `<div class="jcs-card">
                <div class="jcs-meta">
                    <div><small>${e.type} ID</small><b>${esc(e.entryNo)}</b></div>
                    <div><small>Type</small><b>${e.type}</b></div>
                    <div><small>Created On</small><b>${esc(e.createdOn)}</b></div>
                </div>
                <div class="jcs-scroll">
                    <table class="table table-borderless mb-0">
                        <thead><tr><th>Item Code</th><th>Item Name</th><th>HSN Code</th><th>Unit</th><th class="text-end">Qty</th></tr></thead>
                        <tbody>${e.items.map(i => `<tr><td>${esc(i.codeNo)}</td><td>${esc(i.itemName)}</td><td>${esc(i.hsnCode)}</td><td>${esc(i.unit)}</td><td class="text-end fw-bold text-primary">${qtyFmt(i.qty)}</td></tr>`).join('')}</tbody>
                    </table>
                </div>
                <div class="jcs-total">Total Qty: <span class="text-primary">${qtyFmt(e.totalQty)}</span></div>
            </div>`;
        });
        $('#tabParts').html(p || '<div class="text-center text-muted py-4">No parts issued.</div>');

        // Labour
        let l = '';
        res.labour.forEach(function (e) {
            l += `<div class="jcs-card">
                <div class="jcs-meta">
                    <div><small>Created On</small><b>${esc(e.createdOn)}</b></div>
                    <div><small>Created By</small><b>${esc(e.createdBy)}</b></div>
                    <div><small>Created Type</small><b>${esc(e.createdType)}</b></div>
                </div>
                <div class="jcs-scroll">
                    <table class="table table-borderless mb-0">
                        <thead><tr><th>#</th><th>Code</th><th>Labour</th><th>HSN</th><th>Qty</th><th>Rate</th><th>Amount</th><th>Tax</th><th class="text-end">Total</th></tr></thead>
                        <tbody>${e.items.map((i, n) => `<tr><td>${n + 1}</td><td>${esc(i.labourCode)}</td><td>${esc(i.labourName)}</td><td>${esc(i.hsnCode)}</td><td>${qtyFmt(i.qty)}</td><td>${i.rate.toFixed(2)}</td><td>${i.amount.toFixed(2)}</td><td>${i.taxSlab}%</td><td class="text-end">${i.netAmount.toFixed(2)}</td></tr>`).join('')}</tbody>
                        <tfoot><tr class="fw-bold"><td colspan="4" class="text-end">Total</td><td>${qtyFmt(e.totalQty)}</td><td></td><td>${e.totalAmount.toFixed(2)}</td><td></td><td class="text-end">${e.totalNet.toFixed(2)}</td></tr></tfoot>
                    </table>
                </div>
            </div>`;
        });
        $('#tabLabour').html(l || '<div class="text-center text-muted py-4">No labour added.</div>');

        // Summary
        const s = res.summary;
        $('#tabSummary').html(`
            <h6 class="fw-bold">Parts</h6>
            <div class="row g-3 mb-4">
                <div class="col-4"><div class="jcs-stat"><small>Total Entries</small><b>${s.totalIssues}</b></div></div>
                <div class="col-4"><div class="jcs-stat"><small>Total Items</small><b>${s.totalItems}</b></div></div>
                <div class="col-4"><div class="jcs-stat"><small>Net Qty</small><b>${qtyFmt(s.totalQty)}</b></div></div>
            </div>
            <h6 class="fw-bold">Labour</h6>
            <div class="row g-3 mb-4">
                <div class="col-3"><div class="jcs-stat"><small>Labour Lines</small><b>${s.labourLines}</b></div></div>
                <div class="col-3"><div class="jcs-stat"><small>Amount</small><b>${money(s.amount)}</b></div></div>
                <div class="col-3"><div class="jcs-stat"><small>Tax</small><b>${money(s.tax)}</b></div></div>
                <div class="col-3"><div class="jcs-stat"><small>Labour Total</small><b>${money(s.labourTotal)}</b></div></div>
            </div>
            <div class="jcs-grand"><span class="fw-bold">Grand Total (Labour incl. tax)</span><b>${money(s.labourTotal)}</b></div>`);
    }

    /* ═══════ ADD LABOUR DRAWER ═══════ */
    const labourDrawer = new bootstrap.Offcanvas('#labourDrawer');
    const dd = { width: '100%', dropdownParent: $('#labourDrawer') };
    $('#lJobcard').select2($.extend({ placeholder: 'Select Job Card' }, dd));
    $('#lLabour').select2($.extend({ placeholder: 'Select Labour Code' }, dd));

    let labourList = [], lRows = [];

    $.getJSON("{{ route('job-card-solution.labours') }}").done(function (res) {
        labourList = res;
        let h = '<option value=""></option>';
        res.forEach(r => h += `<option value="${r.id}">${esc(r.labourCode)} — ${esc(r.labourName)}</option>`);
        $('#lLabour').html(h).trigger('change.select2');
    });

    function openLabour(jobcardId) {
        lRows = []; renderLabour(); clearLabourForm();
        $('#lJobcard').val(jobcardId || '').trigger('change.select2');
        labourDrawer.show();
    }
    $('#btnAddLabour').on('click', () => openLabour(null));
    $(document).on('click', '.act-labour', function (e) { e.preventDefault(); openLabour($(this).data('id')); });

    function clearLabourForm() {
        $('#lLabour').val('').trigger('change.select2');
        $('#lCode, #lName, #lHsn, #lTax, #lRate').val('');
        $('#lQty').val(1);
        calcAmount();
    }

    function calcAmount() { $('#lAmount').text(money(num($('#lQty').val()) * num($('#lRate').val()))); }
    $('#lQty, #lRate').on('input', calcAmount);

    $('#lLabour').on('change', function () {
        const r = labourList.find(x => String(x.id) === String($(this).val()));
        if (!r) { $('#lCode, #lName, #lHsn, #lTax, #lRate').val(''); calcAmount(); return; }
        $('#lCode').val(r.labourCode); $('#lName').val(r.labourName); $('#lHsn').val(r.hsnCode);
        $('#lTax').val((r.taxSlab || 0) + '%'); $('#lRate').val(r.labourRate); $('#lQty').val(1);
        calcAmount();
    });

    $('#lAdd').on('click', function () {
        const r = labourList.find(x => String(x.id) === String($('#lLabour').val()));
        const qty = num($('#lQty').val()), rate = num($('#lRate').val());

        if (!r)       { toastr.error('Please select labour code.'); return; }
        if (qty <= 0) { toastr.error('Qty must be greater than 0.'); return; }
        if (lRows.some(x => x.id == r.id)) { toastr.error('This labour is already added.'); return; }

        lRows.push({ id: r.id, code: r.labourCode, name: r.labourName, hsn: r.hsnCode, qty, rate, tax: num(r.taxSlab) });
        renderLabour(); clearLabourForm();
    });

    function renderLabour() {
        let g = 0;
        const h = lRows.map(function (r, i) {
            const amt = r.qty * r.rate, tot = amt + amt * r.tax / 100;
            g += tot;
            return `<tr><td>${i + 1}</td><td>${esc(r.code)}</td><td>${esc(r.name)}</td><td>${esc(r.hsn)}</td><td>${qtyFmt(r.qty)}</td><td>${r.rate.toFixed(2)}</td><td>${r.tax}%</td><td class="text-end">${tot.toFixed(2)}</td>
                <td><a href="#" class="text-danger l-del" data-i="${i}"><i class="ti ti-trash"></i></a></td></tr>`;
        }).join('');
        $('#lBody').html(h || '<tr><td colspan="9" class="text-center text-muted py-3">No labour added yet</td></tr>');
        $('#lGrand').text(money(g));
    }
    $(document).on('click', '.l-del', function (e) { e.preventDefault(); lRows.splice($(this).data('i'), 1); renderLabour(); });

    $('#lSubmit').on('click', function () {
        if (!$('#lJobcard').val()) { toastr.error('Please select a job card.'); return; }
        if (!lRows.length)         { toastr.error('Please add at least one labour.'); return; }

        const $b = $(this).prop('disabled', true);
        $.post("{{ route('job-card-solution.labour.store') }}", {
            jobcardId: $('#lJobcard').val(),
            items: lRows.map(r => ({ labourcodeId: r.id, qty: r.qty, rate: r.rate }))
        }).done(function (res) {
            toastr.success(res.success || 'Saved.');
            labourDrawer.hide();
            table.ajax.reload(null, false);
        }).fail(function (xhr) {
            const e = xhr.responseJSON?.errors;
            toastr.error(e ? Object.values(e)[0][0] : (xhr.responseJSON?.message || 'Something went wrong.'));
        }).always(() => $b.prop('disabled', false));
    });
});
</script>
@endpush