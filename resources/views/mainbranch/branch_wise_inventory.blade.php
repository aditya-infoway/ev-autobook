@extends('mainbranch.layouts.app')
@section('title', 'Branch Wise Inventory')

@section('content')
<style>
    /* ── Title row ── */
    #branchInventoryTable thead tr:nth-child(1) th {
        color: #000;
        text-align: center;
        font-weight: 700;
        font-size: 1rem;
        border: 1px solid #ccc;
        white-space: nowrap;
    }
    /* ── Column header row ── */
    #branchInventoryTable thead tr:nth-child(2) th {
        color: #000;
        text-align: center;
        font-weight: 700;
        border: 1px solid #ccc;
        white-space: nowrap;
        vertical-align: middle;
    }

    /* ── Body ── */
    #branchInventoryTable tbody tr td {
        vertical-align: middle;
        text-align: center;
        border: 1px solid #ccc;
        white-space: nowrap;
    }

    /* Sr No + Model + Colour left-align with light bg */
    #branchInventoryTable tbody tr td.col-srno,
    #branchInventoryTable tbody tr td.col-model,
    #branchInventoryTable tbody tr td.col-colour {
        text-align: left;
    }

    /* Model cell (rowspanned) — center-align & bold like image */
    #branchInventoryTable tbody tr td.col-model {
        font-weight: 600;
        vertical-align: middle;
        text-align: center;
    }

    /* ── Footer ── */
    #branchInventoryTable tfoot tr td {
        font-weight: 700;
        text-align: center;
        border: 1px solid #ccc;
        white-space: nowrap;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">

        {{-- Page Header --}}
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Branch Wise Inventory</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a href="javascript:void(0);" id="btnExportExcel"
                       data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0);" id="btnPrint"
                       data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0);" id="btnRefresh"
                       data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top"
                       title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
        </div>
        {{-- /Page Header --}}

        <div class="card">
            <div class="card-body p-0">

                <div id="tableLoader" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading…</span>
                    </div>
                    <p class="mt-2 text-muted">Loading inventory…</p>
                </div>

                <div class="table-responsive" id="tableWrapper" style="display:none;">
                    <table class="table table-bordered mb-0" id="branchInventoryTable">
                        <thead id="tableHead"></thead>
                        <tbody id="tableBody"></tbody>
                        <tfoot id="tableFoot"></tfoot>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="stockDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stock Details</h5>
                <button type="button" class="close bg-danger text-white fs-16"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead id="stockDetailHead"></thead>
                        <tbody id="stockDetailBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

$(document).ready(function () {
    loadBranchInventory();

    $('#btnRefresh').on('click', function () { loadBranchInventory(); });

    // ── Print ────────────────────────────────────────────
    $('#btnPrint').on('click', function () {
        const tbl = document.getElementById('branchInventoryTable').outerHTML;
        const win = window.open('', '_blank');
        win.document.write(`
            <html><head>
                <title>Branch Wise Inventory</title>
                <style>
                    body { font-family: Arial, sans-serif; font-size: 11px; }
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #999; padding: 4px 6px; text-align: center; }
                    .col-model, .col-colour { text-align: left; background: #FFFDE7; }
                </style>
            </head><body>${tbl}</body></html>`);
        win.document.close();
        win.print();
    });

    // ── Excel ────────────────────────────────────────────
    $('#btnExportExcel').on('click', function () {
        const tbl = document.getElementById('branchInventoryTable');
        const wb  = XLSX.utils.table_to_book(tbl, { sheet: 'Branch Inventory' });
        XLSX.writeFile(wb, 'Branch_Wise_Inventory.xlsx');
    });
});

// ─────────────────────────────────────────────────────────
function loadBranchInventory() {
    $('#tableLoader').show();
    $('#tableWrapper').hide();

    $.get('{{ route("main-branch.stock.branchWiseInventoryData") }}', function (res) {
        buildTable(res.branches, res.rows, res.colTotals, res.grandTotal);
        $('#tableLoader').hide();
        $('#tableWrapper').show();
    }).fail(function () {
        $('#tableLoader').html('<p class="text-danger py-3 px-3">Failed to load data. Please refresh.</p>');
    });
}

// ─────────────────────────────────────────────────────────
function buildTable(branches, rows, colTotals, grandTotal) {
    const $head = $('#tableHead').empty();
    const $body = $('#tableBody').empty();
    const $foot = $('#tableFoot').empty();

    const totalCols = 4 + branches.length + 1;

    const today   = new Date();
    const dateStr = today.toLocaleDateString('en-GB');

    // ── ROW 1: Title ──────────────────────────────────────
    $head.append(
        $('<tr>').append(
            $('<th>').attr('colspan', totalCols).text('STOCK REPORT ' + dateStr)
        )
    );

    // ── ROW 2: Column headers ──────────────────────────────
    const $r2 = $('<tr>');
    $r2.append($('<th>').addClass('col-srno').text('Sr No'));
    $r2.append($('<th>').addClass('col-model').text('Model'));
    $r2.append($('<th>').addClass('col-variant').text('Variant'));
    $r2.append($('<th>').addClass('col-colour').text('Colour'));
    branches.forEach(function (b) {
        $r2.append($('<th>').text(b.branchName));
    });
    $r2.append($('<th>').text('TOTAL'));
    $head.append($r2);

    // ── BODY ROWS with rowspan on Model column ─────────────
    rows.forEach(function (row) {
        const $tr = $('<tr>');

        // Sr No — always rendered
        $tr.append($('<td>').addClass('col-srno').text(row.srNo));

        // Model — only rendered when modelRowspan > 0 (first colour of model)
       if (row.modelRowspan > 0) {
            $tr.append(
                $('<td>')
                    .addClass('col-model')
                    .attr('rowspan', row.modelRowspan)
                    .text(row.modelName)
            );
        }

        // ADD — Variant column (always rendered, no rowspan)
        $tr.append($('<td>').addClass('col-variant').text(row.variantName || '-'));

        $tr.append($('<td>').addClass('col-colour').text(row.colourName));
        

        // Branch qty columns
        branches.forEach(function (b, idx) {
            const qty = row.branches[idx] || 0;
            const $td = $('<td>');
            if (qty > 0) {
                $td.append($('<span>').text(qty));
                $td.append(
                    $('<i>')
                        .addClass('ti ti-eye ms-1 stock-eye-icon')
                        .css({ cursor: 'pointer', fontSize: '20px', color: '#E20A17' })
                        .attr({
                            'data-model-id': row.modelId,
                            'data-colour-id': row.colourId,
                            'data-branch-id': b.id
                        })
                );
            }
            $tr.append($td);
        });

        // Row total
        const $totalTd = $('<td>');
        if (row.rowTotal > 0) {
            $totalTd.append($('<span>').text(row.rowTotal));
            $totalTd.append(
                $('<i>')
                    .addClass('ti ti-eye ms-1 stock-eye-icon')
                    .css({ cursor: 'pointer', fontSize: '20px', color: '#E20A17' })
                    .attr({
                        'data-model-id': row.modelId,
                        'data-colour-id': row.colourId
                        // data-branch-id jaan bujh kar nahi diya -> backend "all branches" treat karega
                    })
            );
        }
        $tr.append($totalTd);

        $body.append($tr);
    });

    // ── FOOTER ────────────────────────────────────────────
    const $ftr = $('<tr>');
    $ftr.append($('<td>').attr('colspan', 4).text('TOTAL'));
    branches.forEach(function (b, idx) {
        $ftr.append($('<td>').text(colTotals[idx] || 0));
    });
    $ftr.append($('<td>').text(grandTotal));
    $foot.append($ftr);

    // ── Eye icon click → show stock detail modal ─────────────
    $(document).on('click', '.stock-eye-icon', function () {
        const modelId  = $(this).data('model-id');
        const colourId = $(this).data('colour-id');
        const branchId = $(this).data('branch-id'); // undefined => TOTAL click

        $('#stockDetailBody').html('<tr><td class="text-center py-3">Loading…</td></tr>');
        $('#stockDetailModal').modal('show');

        $.get('{{ route("main-branch.stock.branchWiseInventoryDetail") }}', {
            modelId: modelId,
            colourId: colourId,
            branchId: branchId
        }, function (res) {
            renderDetailTable(res.rows, res.showBranch);
        }).fail(function () {
            $('#stockDetailBody').html('<tr><td class="text-center text-danger py-3">Failed to load details.</td></tr>');
        });
    });

    function renderDetailTable(rows, showBranch) {
        const $thead = $('#stockDetailHead').empty();
        const $tbody = $('#stockDetailBody').empty();

        let headers = ['#', 'Chassis No', 'Variant', 'Colour', 'Battery No', 'Key No', 'Charger No', 'Motor No'];
        if (showBranch) headers.push('Branch');
        headers.push('Action'); 

        const $htr = $('<tr>');
        headers.forEach(h => $htr.append($('<th>').text(h)));
        $thead.append($htr);

        if (!rows.length) {
            $tbody.append(
                $('<tr>').append(
                    $('<td>').attr('colspan', headers.length).addClass('text-center text-muted').text('No records found')
                )
            );
            return;
        }

        rows.forEach((r, i) => {
            const $row = $('<tr>');
            $row.append($('<td>').text(i + 1));
            $row.append($('<td>').text(r.chassisNo || '-'));
            $row.append($('<td>').text(r.variantName || '-'));
            $row.append($('<td>').text(r.colourName || '-'));
            $row.append($('<td>').text(r.batteryNo || '-'));
            $row.append($('<td>').text(r.keyNo || '-'));
            $row.append($('<td>').text(r.chargerNo || '-'));
            $row.append($('<td>').text(r.motorNo || '-'));
            if (showBranch) $row.append($('<td>').text(r.branchName || '-'));
            const hUrl = "{{ route('main-branch.stock.history', ':id') }}".replace(':id', r.encryptedId);
            $row.append(
                $('<td>').addClass('text-center').append(
                    $('<a>').attr({ href: hUrl, title: 'Stock History' })
                            .addClass('btn btn-sm btn-outline-primary')
                            .html('<i class="ti ti-eye"></i>')
                )
            );
            $tbody.append($row);
        });
    }
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endpush