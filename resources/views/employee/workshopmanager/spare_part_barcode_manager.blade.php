@extends('employee.layouts.app')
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

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="bmTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-tab="pending" href="#">Pending (<span id="pendingCount">0</span>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-tab="generated" href="#">Generated (<span id="generatedCount">0</span>)</a>
                    </li>
                </ul>

                <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                    <input type="text" class="form-control" style="max-width:280px;" id="searchInput" placeholder="Search item name...">
                    <button class="btn btn-primary" id="bulkGenerateBtn">Generate (0)</button>
                    <button class="btn btn-primary d-none" id="printBtn" disabled>Print</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0" id="pendingTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:30px;"><input type="checkbox" id="pendingSelectAll"></th>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>MRP</th>
                                <th>Stock</th>
                                <th style="min-width:220px;">Manual Barcode</th>
                                <th>Generated Barcode</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="pendingBody">
                            <tr><td colspan="8" class="text-center text-muted py-4">Loading...</td></tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered align-middle mb-0 d-none" id="generatedTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:30px;"><input type="checkbox" id="generatedSelectAll"></th>
                                <th>#</th>
                                <th>Item Name</th>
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
                        <tbody id="generatedBody">
                            <tr><td colspan="11" class="text-center text-muted py-4">Loading...</td></tr>
                        </tbody>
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
                <button type="button" class="close bg-danger text-white " data-bs-dismiss="modal"
                    aria-label="Close">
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

    // ---- Label sizes (React LABEL_SIZES ke jaisa) ----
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
    let items = [];
    let activeTab = 'pending';
    let searchTerm = '';
    let manualDraft = {};      // { id: value }
    let copies = {};           // { id: count }
    let pendingSelected = new Set();
    let generatedSelected = new Set();
    let printSingleId = null;

    // ---- Fetch all items ----
    function fetchAll() {
        $('#pendingBody').html('<tr><td colspan="8" class="text-center text-muted py-4">Loading...</td></tr>');
        $('#generatedBody').html('<tr><td colspan="11" class="text-center text-muted py-4">Loading...</td></tr>');

        $.get("{{ route('employee.workshopmanager.spare-part-item.barcode-manager-data') }}").done(function (res) {
            items = (res && res.data) || [];
            pendingSelected.clear();
            generatedSelected.clear();
            render();
        }).fail(function () {
            toastr.error('Failed to fetch items.');
        });
    }

    function pendingItems() {
        return items.filter(i => !i.barcode && (!searchTerm || i.itemName.toLowerCase().includes(searchTerm)));
    }
    function generatedItems() {
        return items.filter(i => i.barcode && (!searchTerm || i.itemName.toLowerCase().includes(searchTerm)));
    }

    function render() {
        const p = pendingItems();
        const g = generatedItems();

        $('#pendingCount').text(items.filter(i => !i.barcode).length);
        $('#generatedCount').text(items.filter(i => i.barcode).length);

        renderPending(p);
        renderGenerated(g);
        updateActionBar();
    }

    // ---- Render Pending tab ----
    function renderPending(list) {
        if (list.length === 0) {
            $('#pendingBody').html('<tr><td colspan="8" class="text-center text-muted py-4">No pending items found.</td></tr>');
            return;
        }
        let html = '';
        list.forEach((item, idx) => {
            const draftVal = manualDraft[item.id] ?? '';
            const checked = pendingSelected.has(item.id) ? 'checked' : '';
            html += `
                <tr>
                    <td><input type="checkbox" class="pending-row-check" data-id="${item.id}" ${checked}></td>
                    <td>${idx + 1}</td>
                    <td class="fw-medium">${item.itemName}</td>
                    <td>₹${item.mrp}</td>
                    <td>${item.stock > 0 ? `<span class="badge bg-success">✓ ${item.stock}</span>` : `<span class="badge bg-danger">Out</span>`}</td>
                    <td>
                        <div class="d-flex gap-1.5">
                            <input type="text" class="form-control form-control-sm manual-input" data-id="${item.id}" value="${draftVal}" placeholder="Manual...">
                            <button class="btn btn-sm btn-primary manual-save-btn" data-id="${item.id}" ${!draftVal ? 'disabled' : ''}>Save</button>
                        </div>
                    </td>
                    <td><span class="fst-italic text-warning small">Not generated</span></td>
                    <td class="text-center"><button class="btn btn-sm btn-primary auto-generate-btn" data-id="${item.id}">Auto</button></td>
                </tr>`;
        });
        $('#pendingBody').html(html);
    }

    // ---- Render Generated tab ----
    function renderGenerated(list) {
        if (list.length === 0) {
            $('#generatedBody').html('<tr><td colspan="11" class="text-center text-muted py-4">No generated barcodes found.</td></tr>');
            return;
        }
        let html = '';
        list.forEach((item, idx) => {
            const cVal = copies[item.id] ?? 0;
            const checked = generatedSelected.has(item.id) ? 'checked' : '';
            const updateVal = manualDraft[item.id] ?? item.barcode;
            const isManual = item.barcodeType === 'manual';
            html += `
                <tr>
                    <td><input type="checkbox" class="generated-row-check" data-id="${item.id}" ${checked}></td>
                    <td>${idx + 1}</td>
                    <td class="fw-medium">${item.itemName}</td>
                    <td>₹${item.mrp}</td>
                    <td>₹${item.salesPrice}</td>
                    <td>${item.stock > 0 ? `<span class="badge bg-success">✓ ${item.stock}</span>` : `<span class="badge bg-danger">Out</span>`}</td>
                    <td class="font-monospace small">${item.barcode}</td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            <button class="btn btn-sm btn-outline-secondary copies-minus" data-id="${item.id}">-</button>
                            <input type="text" class="form-control form-control-sm text-center copies-input" data-id="${item.id}" value="${cVal}" style="width:50px;">
                            <button class="btn btn-sm btn-outline-secondary copies-plus" data-id="${item.id}">+</button>
                        </div>
                    </td>
                    <td><svg class="barcode-preview" data-value="${item.barcode}"></svg></td>
                    <td><button class="btn btn-sm btn-outline-primary print-one-btn" data-id="${item.id}">Print</button></td>
                    <td>
                        <div class="d-flex gap-1.5">
                            <input type="text" class="form-control form-control-sm font-monospace update-input" data-id="${item.id}" value="${updateVal}" ${isManual ? '' : 'disabled'}>
                            ${isManual ? `<button class="btn btn-sm btn-primary manual-save-btn" data-id="${item.id}">Save</button>` : ''}
                        </div>
                    </td>
                </tr>`;
        });
        $('#generatedBody').html(html);

        // barcode previews render karo
        $('.barcode-preview').each(function () {
            const val = $(this).data('value');
            if (val) {
                try { JsBarcode(this, String(val), { format: 'CODE128', height: 30, width: 1, fontSize: 8, margin: 4 }); } catch (e) {}
            }
        });
    }

    function updateActionBar() {
        if (activeTab === 'pending') {
            $('#bulkGenerateBtn').removeClass('d-none');
            $('#printBtn').addClass('d-none');
            $('#bulkGenerateBtn').text(`Generate (${pendingSelected.size})`);
        } else {
            $('#bulkGenerateBtn').addClass('d-none');
            $('#printBtn').removeClass('d-none').prop('disabled', generatedSelected.size === 0);
        }
    }

    // ---- Tab switching ----
    $('#bmTabs').on('click', '.nav-link', function (e) {
        e.preventDefault();
        $('#bmTabs .nav-link').removeClass('active');
        $(this).addClass('active');
        activeTab = $(this).data('tab');
        $('#pendingTable').toggleClass('d-none', activeTab !== 'pending');
        $('#generatedTable').toggleClass('d-none', activeTab !== 'generated');
        updateActionBar();
    });

    // ---- Search ----
    $('#searchInput').on('input', function () {
        searchTerm = $(this).val().toLowerCase();
        render();
    });

    // ---- Refresh ----
    $('#refreshBtn').on('click', fetchAll);

    // ---- Manual draft change ----
    $(document).on('input', '.manual-input, .update-input', function () {
        const id = $(this).data('id');
        manualDraft[id] = $(this).val();
        $(`.manual-save-btn[data-id="${id}"]`).prop('disabled', !$(this).val());
    });

    // ---- Manual save ----
    $(document).on('click', '.manual-save-btn', function () {
        const id = $(this).data('id');
        const value = manualDraft[id] ?? '';
        const btn = $(this);
        btn.prop('disabled', true).text('...');

        $.ajax({
            url: "{{ url('employee/workshop-manager/spare-part-item/set-barcode') }}/" + id,
            method: 'POST',
            data: { barcode: value },
            success: function (res) {
                if (res && res.success) {
                    toastr.success('Barcode saved successfully.');
                    delete manualDraft[id];
                    fetchAll();
                } else {
                    toastr.error(res.error || 'Failed to save barcode.');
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
            url: "{{ url('employee/workshop-manager/spare-part-item/auto-generate-barcode') }}/" + id,
            method: 'POST',
            success: function (res) {
                if (res && res.success) {
                    toastr.success('Barcode generated successfully.');
                    fetchAll();
                } else {
                    toastr.error(res.error || 'Failed to generate barcode.');
                    btn.prop('disabled', false).text('Auto');
                }
            },
            error: function () {
                toastr.error('Something went wrong while generating barcode.');
                btn.prop('disabled', false).text('Auto');
            }
        });
    });

    // ---- Row selection ----
    $(document).on('change', '.pending-row-check', function () {
        const id = $(this).data('id');
        this.checked ? pendingSelected.add(id) : pendingSelected.delete(id);
        updateActionBar();
    });
    $(document).on('change', '.generated-row-check', function () {
        const id = $(this).data('id');
        this.checked ? generatedSelected.add(id) : generatedSelected.delete(id);
        updateActionBar();
    });
    $('#pendingSelectAll').on('change', function () {
        pendingSelected.clear();
        if (this.checked) pendingItems().forEach(i => pendingSelected.add(i.id));
        renderPending(pendingItems());
        updateActionBar();
    });
    $('#generatedSelectAll').on('change', function () {
        generatedSelected.clear();
        if (this.checked) generatedItems().forEach(i => generatedSelected.add(i.id));
        renderGenerated(generatedItems());
        updateActionBar();
    });

    // ---- Bulk generate (Pending tab) ----
    $('#bulkGenerateBtn').on('click', function () {
        const ids = Array.from(pendingSelected);
        if (ids.length === 0) {
            toastr.error('Please select at least one pending item.');
            return;
        }
        const btn = $(this);
        btn.prop('disabled', true).text('Generating...');

        $.ajax({
            url: "{{ route('employee.workshopmanager.spare-part-item.bulk-generate-barcode') }}",
            method: 'POST',
            data: { ids: ids },
            success: function (res) {
                if (res && res.success) {
                    toastr.success('Barcodes generated successfully.');
                    pendingSelected.clear();
                    fetchAll();
                } else {
                    toastr.error(res.error || 'Failed to generate barcodes.');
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
        $(`.copies-input[data-id="${id}"]`).val(copies[id]);
    });
    $(document).on('click', '.copies-plus', function () {
        const id = $(this).data('id');
        copies[id] = (copies[id] ?? 0) + 1;
        $(`.copies-input[data-id="${id}"]`).val(copies[id]);
    });
    $(document).on('input', '.copies-input', function () {
        const id = $(this).data('id');
        copies[id] = Number($(this).val()) || 0;
    });

    // ---- Print single ----
    $(document).on('click', '.print-one-btn', function () {
        const id = $(this).data('id');
        printSingleId = id;
        if (!copies[id]) copies[id] = 1;
        openPrintModal();
    });

    // ---- Print selected (Generated tab toolbar) ----
    $('#printBtn').on('click', function () {
        printSingleId = null;
        openPrintModal();
    });

    // ---- Print modal ----
    function selectedPrintItems() {
        if (printSingleId) {
            const item = items.find(i => i.id === printSingleId);
            return item ? [{ item, copies: copies[item.id] || 1 }] : [];
        }
        return items
            .filter(i => generatedSelected.has(i.id))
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

        // ---- Preview (first selected item ka barcode) ----
        if (sel.length > 0) {
            const first = sel[0].item;
            $('#previewItemName').text(first.itemName);
            $('#previewItemPrice').text(`₹${first.salesPrice} MRP:₹${first.mrp}`);

            const previewSvg = document.getElementById('printPreviewBarcode');
            previewSvg.innerHTML = '';
            if (first.barcode) {
                try {
                    JsBarcode(previewSvg, String(first.barcode), {
                        format: 'CODE128',
                        height: 30,
                        width: 1.2,
                        fontSize: 8,
                        margin: 4,
                    });
                } catch (e) {}
            }
            $('#printPreviewWrap').show();
        } else {
            $('#printPreviewWrap').hide();
        }

        let listHtml = '';
        sel.forEach(({ item, copies }) => {
            listHtml += `<div class="d-flex justify-content-between border-bottom py-1"><span>${item.itemName}</span><span class="text-muted">×${copies}</span></div>`;
        });
        $('#printItemsList').html(listHtml || '<span class="text-muted">No items selected.</span>');

        $('#printModal').modal('show');
    }

    // ---- Actual print (JsBarcode + new window) ----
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
                    <div class="label-name">${item.itemName}</div>
                    <div class="label-sub">₹${item.salesPrice} &nbsp; MRP:₹${item.mrp}</div>
                    <svg class="barcode" data-value="${item.barcode}"></svg>
                </div>`)
        ).join('');

        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) return;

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

    fetchAll();
});
</script>
@endpush