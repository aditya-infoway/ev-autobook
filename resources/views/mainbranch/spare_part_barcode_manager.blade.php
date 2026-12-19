@extends('mainbranch.layouts.app')
@section('title', 'Barcode Manager')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h4 class="page-title mb-0">Barcode Manager</h4>
                <p class="text-muted mb-0">Generate, manage &amp; print labels</p>
            </div>
            <button class="btn btn-outline-secondary" id="refreshBtn"><i class="ti ti-refresh me-1"></i>Refresh</button>
        </div>

        <div class="card">
            <div class="card-body">

                <ul class="nav nav-tabs mb-3" id="bmTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-tab="pending" href="#">Pending (<span id="pendingCount">0</span>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-tab="generated" href="#">Generated (<span id="generatedCount">0</span>)</a>
                    </li>
                </ul>

                <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                    <input type="text" class="form-control" style="max-width:280px;" id="searchInput" placeholder="Search item, code, brand, barcode...">
                    <button class="btn btn-primary" id="bulkGenerateBtn">Generate (0)</button>
                    <button class="btn btn-primary d-none" id="printBtn" disabled>Print</button>
                </div>

                <div id="pendingWrap">
                    <table class="table table-bordered align-middle w-100" id="pendingTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:30px;"><input type="checkbox" id="pendingSelectAll"></th>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>Code No</th>
                                <th>Brand</th>
                                <th>MRP</th>
                                <th>Stock</th>
                                <th style="min-width:220px;">Manual Barcode</th>
                                <th>Generated Barcode</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div id="generatedWrap" class="d-none">
                    <table class="table table-bordered align-middle w-100" id="generatedTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:30px;"><input type="checkbox" id="generatedSelectAll"></th>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>Code No</th>
                                <th>MRP</th>
                                <th>S.Price</th>
                                <th>Stock</th>
                                <th>Barcode</th>
                                <th style="min-width:110px;">Copies</th>
                                <th>Preview</th>
                                <th>Print</th>
                                <th style="min-width:220px;">Update</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Print Modal -->
<div class="modal fade" id="printModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="printModalTitle">Print — 0 labels</h4>
                <button type="button" class="close bg-danger text-white " data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="fw-semibold mb-2">Select Label Size</p>
                <div class="row g-2" id="labelSizeOptions"></div>
                <div class="bg-light rounded p-2 mt-2 small" id="pageInfo"></div>

                <div class="mt-3" id="printPreviewWrap" style="display:none;">
                    <p class="text-muted small mb-1">Preview (screen approximation)</p>
                    <div class="d-flex align-items-center justify-content-center border border-dashed rounded p-2 text-center" id="printPreviewBox">
                        <div>
                            <div class="fw-bold small" id="previewItemName"></div>
                            <div class="text-muted" style="font-size:10px;" id="previewItemPrice"></div>
                            <svg id="printPreviewBarcode"></svg>
                        </div>
                    </div>
                </div>

                <hr>
                <p class="text-muted small mb-1">Selected items</p>
                <div id="printItemsList" class="small" style="max-height:150px; overflow-y:auto;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="printNowBtn"><i class="ti ti-printer me-1"></i>Print Now</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.6/JsBarcode.all.min.js"></script>
<script>
$(function () {

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const DATA_URL = "{{ route('main-branch.spare-part-item.barcode-manager-data') }}";

    const LABEL_SIZES = [
        { id: '38x25-2', label: '38×25 mm (2/row)', w: 38, h: 25, cols: 2 },
        { id: '50x25-2', label: '50×25 mm (2/row)', w: 50, h: 25, cols: 2 },
        { id: '50x30-2', label: '50×30 mm (2/row)', w: 50, h: 30, cols: 2 },
        { id: '40x25-2', label: '40×25 mm (2/row)', w: 40, h: 25, cols: 2 },
        { id: '100x50-1', label: '100×50 mm (1/row)', w: 100, h: 50, cols: 1 },
        { id: '100x30-1', label: '100×30 mm (1/row)', w: 100, h: 30, cols: 1 },
        { id: '58x40-1', label: '58×40 mm (1/row)', w: 58, h: 40, cols: 1 },
    ];
    let selectedSizeId = '50x25-2';

    // ---- State ----
    let activeTab = 'pending';
    let manualDraft = {};            // { encId: value }
    let copies = {};                 // { encId: count }
    let rowCache = {};               // { encId: item }  (print ke liye, pages ke beech)
    let pendingSelected = new Set();
    let generatedSelected = new Set();
    let printSingleId = null;

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const enc = id => encodeURIComponent(id);
    const stockBadge = n => n > 0 ? `<span class="badge bg-success">✓ ${n}</span>` : `<span class="badge bg-danger">Out</span>`;
    const rowNo = (d, t, r, m) => m.row + m.settings._iDisplayStart + 1;

    function updateCounts(json) {
        if (json && json.pendingCount !== undefined) {
            $('#pendingCount').text(json.pendingCount);
            $('#generatedCount').text(json.generatedCount);
        }
    }

    function cacheRows(api) {
        api.rows({ page: 'current' }).data().each(r => { rowCache[r.id] = r; });
    }

    const dtLang = {
        processing: '<div class="spinner-border text-primary" role="status"></div>',
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        lengthMenu: "Row Per Page _MENU_",
        paginate: {
            next: '<i class="ti ti-chevron-right"></i>',
            previous: '<i class="ti ti-chevron-left"></i>'
        }
    };
    const dtDom = 'rt<"d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2"lip>';

    // ================= PENDING TABLE =================
    const pendingTable = $('#pendingTable').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        searching: true,
        dom: dtDom,
        ajax: {
            url: DATA_URL,
            data: d => { d.tab = 'pending'; },
            dataSrc: json => { updateCounts(json); return json.data; }
        },
        columns: [
            { data: null, render: (d, t, r) => `<input type="checkbox" class="pending-row-check" data-id="${esc(r.id)}" ${pendingSelected.has(r.id) ? 'checked' : ''}>` },
            { data: null, render: rowNo },
            { data: 'itemName', render: d => `<span class="fw-medium">${esc(d)}</span>` },
            { data: 'codeNo', render: d => esc(d) },
            { data: 'brandName', render: d => esc(d) },
            { data: 'mrp', render: d => `₹${esc(d)}` },
            { data: 'stock', render: d => stockBadge(d) },
            { data: null, render: (d, t, r) => {
                const v = manualDraft[r.id] ?? '';
                return `<div class="d-flex gap-1">
                    <input type="text" class="form-control form-control-sm manual-input" data-id="${esc(r.id)}" value="${esc(v)}" placeholder="Manual...">
                    <button class="btn btn-sm btn-primary manual-save-btn" data-id="${esc(r.id)}" ${!v ? 'disabled' : ''}>Save</button>
                </div>`;
            }},
            { data: null, render: () => '<span class="fst-italic text-warning small">Not generated</span>' },
            { data: null, className: 'text-center', render: (d, t, r) => `<button class="btn btn-sm btn-primary auto-generate-btn" data-id="${esc(r.id)}">Auto</button>` },
        ],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: dtLang,
        drawCallback: function () {
            cacheRows(this.api());
            $('#pendingSelectAll').prop('checked', false);
            updateActionBar();
        }
    });

    // ================= GENERATED TABLE =================
    const generatedTable = $('#generatedTable').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        searching: true,
        dom: dtDom,
        ajax: {
            url: DATA_URL,
            data: d => { d.tab = 'generated'; },
            dataSrc: json => { updateCounts(json); return json.data; }
        },
        columns: [
            { data: null, render: (d, t, r) => `<input type="checkbox" class="generated-row-check" data-id="${esc(r.id)}" ${generatedSelected.has(r.id) ? 'checked' : ''}>` },
            { data: null, render: rowNo },
            { data: 'itemName', render: d => `<span class="fw-medium">${esc(d)}</span>` },
            { data: 'codeNo', render: d => esc(d) },
            { data: 'mrp', render: d => `₹${esc(d)}` },
            { data: 'salesPrice', render: d => `₹${esc(d)}` },
            { data: 'stock', render: d => stockBadge(d) },
            { data: 'barcode', render: d => `<span class="font-monospace small">${esc(d)}</span>` },
            { data: null, render: (d, t, r) => `
                <div class="d-flex align-items-center gap-1">
                    <button class="btn btn-sm btn-outline-secondary copies-minus" data-id="${esc(r.id)}">-</button>
                    <input type="text" class="form-control form-control-sm text-center copies-input" data-id="${esc(r.id)}" value="${copies[r.id] ?? 0}" style="width:50px;">
                    <button class="btn btn-sm btn-outline-secondary copies-plus" data-id="${esc(r.id)}">+</button>
                </div>` },
            { data: null, render: (d, t, r) => `<svg class="barcode-preview" data-value="${esc(r.barcode)}"></svg>` },
            { data: null, render: (d, t, r) => `<button class="btn btn-sm btn-outline-primary print-one-btn" data-id="${esc(r.id)}">Print</button>` },
            { data: null, render: (d, t, r) => {
                const isManual = r.barcodeType === 'manual';
                const v = manualDraft[r.id] ?? r.barcode;
                return `<div class="d-flex gap-1">
                    <input type="text" class="form-control form-control-sm font-monospace update-input" data-id="${esc(r.id)}" value="${esc(v)}" ${isManual ? '' : 'disabled'}>
                    ${isManual ? `<button class="btn btn-sm btn-primary manual-save-btn" data-id="${esc(r.id)}">Save</button>` : ''}
                </div>`;
            }},
        ],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: dtLang,
        drawCallback: function () {
            cacheRows(this.api());
            $('#generatedSelectAll').prop('checked', false);
            $('#generatedTable .barcode-preview').each(function () {
                const val = $(this).attr('data-value');
                if (val) { try { JsBarcode(this, String(val), { format: 'CODE128', height: 30, width: 1, fontSize: 8, margin: 4 }); } catch (e) {} }
            });
            updateActionBar();
        }
    });

    function reloadAll() {
        pendingTable.ajax.reload(null, false);
        generatedTable.ajax.reload(null, false);
    }

    function updateActionBar() {
        if (activeTab === 'pending') {
            $('#bulkGenerateBtn').removeClass('d-none').text(`Generate (${pendingSelected.size})`);
            $('#printBtn').addClass('d-none');
        } else {
            $('#bulkGenerateBtn').addClass('d-none');
            $('#printBtn').removeClass('d-none').prop('disabled', generatedSelected.size === 0);
        }
    }

    // ---- Tabs ----
    $('#bmTabs').on('click', '.nav-link', function (e) {
        e.preventDefault();
        $('#bmTabs .nav-link').removeClass('active');
        $(this).addClass('active');
        activeTab = $(this).data('tab');
        $('#pendingWrap').toggleClass('d-none', activeTab !== 'pending');
        $('#generatedWrap').toggleClass('d-none', activeTab !== 'generated');
        (activeTab === 'pending' ? pendingTable : generatedTable).columns.adjust();
        updateActionBar();
    });

    // ---- Search (dono tables, server-side) ----
    let searchTimer;
    $('#searchInput').on('input', function () {
        const v = $(this).val();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            pendingTable.search(v).draw();
            generatedTable.search(v).draw();
        }, 350);
    });

    $('#refreshBtn').on('click', reloadAll);

    // ---- Manual draft ----
    $(document).on('input', '.manual-input, .update-input', function () {
        const id = $(this).data('id');
        manualDraft[id] = $(this).val();
        $(this).closest('div').find('.manual-save-btn').prop('disabled', !$(this).val());
    });

    // ---- Manual save ----
    $(document).on('click', '.manual-save-btn', function () {
        const id = $(this).data('id');
        const value = manualDraft[id] ?? '';
        const btn = $(this);
        btn.prop('disabled', true).text('...');

        $.ajax({
            url: "{{ url('main-branch/spare-part-item/set-barcode') }}/" + enc(id),
            method: 'POST',
            data: { barcode: value },
            success: function (res) {
                if (res && res.success) {
                    toastr.success('Barcode saved successfully.');
                    delete manualDraft[id];
                    reloadAll();
                } else {
                    toastr.error((res && res.error) || 'Failed to save barcode.');
                    btn.prop('disabled', false).text('Save');
                }
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.error || 'Something went wrong while saving barcode.');
                btn.prop('disabled', false).text('Save');
            }
        });
    });

    // ---- Auto generate (single) ----
    $(document).on('click', '.auto-generate-btn', function () {
        const id = $(this).data('id');
        const btn = $(this);
        btn.prop('disabled', true).text('...');

        $.ajax({
            url: "{{ url('main-branch/spare-part-item/auto-generate-barcode') }}/" + enc(id),
            method: 'POST',
            success: function (res) {
                if (res && res.success) {
                    toastr.success('Barcode generated successfully.');
                    reloadAll();
                } else {
                    toastr.error((res && res.error) || 'Failed to generate barcode.');
                    btn.prop('disabled', false).text('Auto');
                }
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.error || 'Something went wrong while generating barcode.');
                btn.prop('disabled', false).text('Auto');
            }
        });
    });

    // ---- Row selection ----
    $(document).on('change', '.pending-row-check', function () {
        const id = String($(this).data('id'));
        this.checked ? pendingSelected.add(id) : pendingSelected.delete(id);
        updateActionBar();
    });
    $(document).on('change', '.generated-row-check', function () {
        const id = String($(this).data('id'));
        this.checked ? generatedSelected.add(id) : generatedSelected.delete(id);
        updateActionBar();
    });
    // select all = current page ke rows
    $('#pendingSelectAll').on('change', function () {
        const on = this.checked;
        $('#pendingTable .pending-row-check').each(function () {
            const id = String($(this).data('id'));
            $(this).prop('checked', on);
            on ? pendingSelected.add(id) : pendingSelected.delete(id);
        });
        updateActionBar();
    });
    $('#generatedSelectAll').on('change', function () {
        const on = this.checked;
        $('#generatedTable .generated-row-check').each(function () {
            const id = String($(this).data('id'));
            $(this).prop('checked', on);
            on ? generatedSelected.add(id) : generatedSelected.delete(id);
        });
        updateActionBar();
    });

    // ---- Bulk generate ----
    $('#bulkGenerateBtn').on('click', function () {
        const ids = Array.from(pendingSelected);
        if (ids.length === 0) {
            toastr.error('Please select at least one pending item.');
            return;
        }
        const btn = $(this);
        btn.prop('disabled', true).text('Generating...');

        $.ajax({
            url: "{{ route('main-branch.spare-part-item.bulk-generate-barcode') }}",
            method: 'POST',
            data: { ids: ids },
            success: function (res) {
                if (res && res.success) {
                    toastr.success('Barcodes generated successfully.');
                    pendingSelected.clear();
                    reloadAll();
                } else {
                    toastr.error((res && res.error) || 'Failed to generate barcodes.');
                }
            },
            error: function () {
                toastr.error('Something went wrong while generating barcodes.');
            },
            complete: function () {
                btn.prop('disabled', false);
                updateActionBar();
            }
        });
    });

    // ---- Copies +/- ----
    $(document).on('click', '.copies-minus', function () {
        const id = $(this).data('id');
        copies[id] = Math.max(0, (copies[id] ?? 0) - 1);
        $(this).siblings('.copies-input').val(copies[id]);
    });
    $(document).on('click', '.copies-plus', function () {
        const id = $(this).data('id');
        copies[id] = (copies[id] ?? 0) + 1;
        $(this).siblings('.copies-input').val(copies[id]);
    });
    $(document).on('input', '.copies-input', function () {
        copies[$(this).data('id')] = Number($(this).val()) || 0;
    });

    // ---- Print single / selected ----
    $(document).on('click', '.print-one-btn', function () {
        const id = String($(this).data('id'));
        printSingleId = id;
        if (!copies[id]) copies[id] = 1;
        openPrintModal();
    });
    $('#printBtn').on('click', function () {
        printSingleId = null;
        openPrintModal();
    });

    function selectedPrintItems() {
        if (printSingleId) {
            const item = rowCache[printSingleId];
            return item ? [{ item, copies: copies[item.id] || 1 }] : [];
        }
        return Array.from(generatedSelected)
            .map(id => rowCache[id])
            .filter(Boolean)
            .map(item => ({ item, copies: copies[item.id] || 1 }));
    }

    function renderLabelSizeOptions() {
        let html = '';
        LABEL_SIZES.forEach(size => {
            const active = size.id === selectedSizeId ? 'btn-primary text-white' : 'btn-outline-secondary';
            html += `<div class="col-6"><button type="button" class="btn btn-sm w-100 text-start label-size-btn ${active}" data-id="${size.id}">${size.label}</button></div>`;
        });
        $('#labelSizeOptions').html(html);
    }

    $(document).on('click', '.label-size-btn', function () {
        selectedSizeId = $(this).data('id');
        renderLabelSizeOptions();
        renderPageInfo();
    });

    function renderPageInfo() {
        const size = LABEL_SIZES.find(s => s.id === selectedSizeId);
        const pageWidth = size.w * size.cols + (size.cols - 1) * 2;
        $('#pageInfo').html(`Page: <strong>${pageWidth}×${size.h}mm</strong> &nbsp; Label: <strong>${size.w}×${size.h}mm</strong> &nbsp; Cols: <strong>${size.cols}</strong>`);
    }

    function openPrintModal() {
        const sel = selectedPrintItems();
        const total = sel.reduce((sum, i) => sum + (i.copies || 1), 0);
        $('#printModalTitle').text(`Print — ${total} label${total !== 1 ? 's' : ''}`);

        renderLabelSizeOptions();
        renderPageInfo();

        if (sel.length > 0) {
            const first = sel[0].item;
            $('#previewItemName').text(first.itemName);
            $('#previewItemPrice').text(`₹${first.salesPrice} MRP:₹${first.mrp}`);
            const previewSvg = document.getElementById('printPreviewBarcode');
            previewSvg.innerHTML = '';
            if (first.barcode) {
                try { JsBarcode(previewSvg, String(first.barcode), { format: 'CODE128', height: 30, width: 1.2, fontSize: 8, margin: 4 }); } catch (e) {}
            }
            $('#printPreviewWrap').show();
        } else {
            $('#printPreviewWrap').hide();
        }

        let listHtml = '';
        sel.forEach(({ item, copies }) => {
            listHtml += `<div class="d-flex justify-content-between border-bottom py-1"><span>${esc(item.itemName)}</span><span class="text-muted">×${copies}</span></div>`;
        });
        $('#printItemsList').html(listHtml || '<span class="text-muted">No items selected.</span>');

        $('#printModal').modal('show');
    }

    $('#printNowBtn').on('click', function () {
        const sel = selectedPrintItems();
        if (sel.length === 0) {
            toastr.error('No items selected to print.');
            return;
        }
        const size = LABEL_SIZES.find(s => s.id === selectedSizeId);
        const pageWidth = size.w * size.cols + (size.cols - 1) * 2;

        const labelsHtml = sel.flatMap(({ item, copies }) =>
            Array.from({ length: copies || 1 }).map(() => `
                <div class="label">
                    <div class="label-name">${esc(item.itemName)}</div>
                    <div class="label-sub">₹${esc(item.salesPrice)} &nbsp; MRP:₹${esc(item.mrp)}</div>
                    <svg class="barcode" data-value="${esc(item.barcode)}"></svg>
                </div>`)
        ).join('');

        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) { toastr.error('Popup blocked. Please allow popups.'); return; }

        printWindow.document.write(`
            <html>
            <head>
                <title>Print Labels</title>
                <style>
                    @page { size: ${pageWidth}mm ${size.h}mm; margin: 0; }
                    body { margin: 0; font-family: sans-serif; }
                    .sheet { display: grid; grid-template-columns: repeat(${size.cols}, ${size.w}mm); gap: 2mm; }
                    .label { width: ${size.w}mm; height: ${size.h}mm; border: 1px dashed #999; box-sizing: border-box; padding: 1mm; text-align: center; overflow: hidden; page-break-inside: avoid; }
                    .label-name { font-weight: bold; font-size: 8px; }
                    .label-sub { font-size: 6px; }
                    svg.barcode { width: 100%; height: auto; }
                </style>
            </head>
            <body>
                <div class="sheet">${labelsHtml}</div>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.6/JsBarcode.all.min.js"><\/script>
                <script>
                    document.querySelectorAll('.barcode').forEach(function (el) {
                        try { JsBarcode(el, el.getAttribute('data-value'), { format: 'CODE128', height: 30, width: 1.2, fontSize: 8, margin: 2 }); } catch (e) {}
                    });
                    window.onload = function () { setTimeout(function () { window.print(); window.close(); }, 300); };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
        $('#printModal').modal('hide');
    });

    $('#printModal').on('hidden.bs.modal', function () { printSingleId = null; });
});
</script>
@endpush