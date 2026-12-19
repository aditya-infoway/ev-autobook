@extends('employee.layouts.app')
@section('title', 'Spare Part Item Details Report')

@section('content')
<style>
    .ledger-modal-wrap{background:#fff;border-radius:14px;box-shadow:0 4px 32px rgba(0,0,0,.13);overflow:hidden;}
    .ledger-modal-header{display:flex;align-items:center;justify-content:space-between;padding:18px 24px;background:#003399 ;color:#fff;flex-wrap:wrap;gap:10px;}
    .ledger-modal-title h4{font-size:20px;font-weight:700;color:#fff;margin:0 0 2px;letter-spacing:.3px;}
    .ledger-modal-title p{font-size:13px;color:rgba(255,255,255,.85);margin:0;}
    .ledger-header-actions{display:flex;gap:10px;}
    .btn-export, .btn-print{
        background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.4);color:#fff;
        border-radius:8px;padding:7px 16px;font-size:13px;font-weight:600;cursor:pointer;
        display:flex;align-items:center;gap:6px;transition:background .15s;
    }
    .btn-export:hover, .btn-print:hover{background:rgba(255,255,255,.28);color:#fff;}

    .ledger-summary-row{display:grid;grid-template-columns:repeat(4,1fr);border-bottom:1px solid #e8eaf0;}
    .ledger-summary-card{padding:18px 24px;text-align:center;border-right:1px solid #e8eaf0;}
    .ledger-summary-card:last-child{border-right:none;}
    .ledger-summary-card .s-label{font-size:12px;font-weight:600;margin-bottom:6px;}
    .ledger-summary-card .s-value{font-size:22px;font-weight:700;}
    .s-opening{background:#f0f4ff;} .s-opening .s-label,.s-opening .s-value{color:#3d5afe;}
    .s-purchased{background:#f0fff6;} .s-purchased .s-label,.s-purchased .s-value{color:#1b8c4e;}
    .s-sold{background:#fff8f0;} .s-sold .s-label,.s-sold .s-value{color:#e07a1f;}
    .s-current{background:#faf0ff;} .s-current .s-label,.s-current .s-value{color:#7b1fa2;}

    .ledger-table-meta{display:flex;align-items:center;justify-content:space-between;padding:12px 24px;}
    .ledger-table-meta .entries-count{font-size:13px;color:#555;}

    #ladgerTable{width:100%;border-collapse:collapse;font-size:13px;}
    #ladgerTable thead tr th{background:#003399 ;color:#fff;font-weight:600;padding:12px 14px;text-align:left;white-space:nowrap;}
    #ladgerTable tbody tr td{padding:10px 14px;border-bottom:1px solid #f0f2f8;color:#333;}
    #ladgerTable tbody tr:hover td{background:#f5f7ff;}
    .badge-type{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;}
    .badge-Opening{background:#f0f0f0;color:#888;}
    .badge-Purchase{background:#e8f8ee;color:#1b8c4e;}
    .badge-Sale{background:#ffe8ea;color:#c62828;}
    .amt-plus{color:#1b8c4e;font-weight:600;}
    .amt-minus{color:#e53935;font-weight:600;}
    .amt-balance{color:#003399 ;font-weight:600;}
    .tcol{text-align:center;}
    .t-free{color:#1b8c4e;font-weight:600;}
    .t-paid{color:#3d5afe;font-weight:600;}
    .t-warranty{color:#e07a1f;font-weight:600;}
    #ladgerTable tfoot tr td{background:#f0f4ff;font-weight:700;padding:12px 14px;border-top:2px solid #d0d9f5;}
    .badge-Allot{background:#fff3e0;color:#e07a1f;}
    .ledger-summary-row{grid-template-columns:repeat(5,1fr);}
    .s-allot{background:#fff3e0;} .s-allot .s-label,.s-allot .s-value{color:#e07a1f;}
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="ledger-modal-wrap">

            {{-- HEADER --}}
            <div class="ledger-modal-header">
                <div class="ledger-modal-title">
                    <h4>{{ strtoupper($itemDetails->itemName) }}</h4>
                    <p>Item Code: {{ $itemDetails->codeNo }} &middot; Unit: {{ $itemDetails->unit }} &middot; Type: {{ $itemDetails->itemCategory }}</p>
                </div>
                <div class="ledger-header-actions">
                    <a onclick="window.history.back()" class="btn-export"><i class="ti ti-arrow-left"></i> Back</a>
                </div>
            </div>

            {{-- SUMMARY --}}
            <div class="ledger-summary-row">
                <div class="ledger-summary-card s-opening">
                    <div class="s-label">Opening Stock</div>
                    <div class="s-value" id="openingStockVal">—</div>
                </div>
                <div class="ledger-summary-card s-purchased">
                    <div class="s-label">Total Purchased</div>
                    <div class="s-value" id="totalPurchasedVal">—</div>
                </div>
                <div class="ledger-summary-card s-sold">
                    <div class="s-label">Total Sold</div>
                    <div class="s-value" id="totalSoldVal">—</div>
                </div>
                <div class="ledger-summary-card s-allot">
                    <div class="s-label">Total Allot</div>
                    <div class="s-value" id="totalAllotVal">—</div>
                </div>
                <div class="ledger-summary-card s-current">
                    <div class="s-label">Current Stock</div>
                    <div class="s-value" id="currentStockVal">—</div>
                </div>
            </div>

            {{-- META BAR --}}
            <div class="ledger-table-meta">
                <div class="entries-count"><span id="totalEntriesCount">0</span> total entries</div>
            </div>

            {{-- TABLE --}}
            <div class="ledger-table-wrap table-responsive">
                <table id="ladgerTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Party Name</th>
                            <th>Bill No</th>
                            <th class="tcol">Free</th>
                            <th class="tcol">Paid</th>
                            <th class="tcol">Warranty</th>
                            <th>Qty</th>
                            <th>Bill Amount</th>
                            <th>Current Stock</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:right;">TOTAL / CLOSING STOCK</td>
                            <td class="tcol t-free"     id="footFree">—</td>
                            <td class="tcol t-paid"     id="footPaid">—</td>
                            <td class="tcol t-warranty" id="footWarranty">—</td>
                            <td><span id="footEntriesCount">0</span> entries</td>
                            <td></td>
                            <td id="footClosingStock" class="amt-balance">—</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    if ($.fn.DataTable.isDataTable('#ladgerTable')) {
        $('#ladgerTable').DataTable().destroy();
    }

    $('#ladgerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.workshopmanager.spare-part-stock-report-details.data') }}",
            type: "GET",
            data: function (d) {
                d.sparepartitemId = '{{ $sparepartitemId }}';
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false,
              render:(d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'date', name: 'date', orderable:false },
            { data: 'type', name: 'type', orderable:false,
              render: d => `<span class="badge-type badge-${d}">${d}</span>` },
            { data: 'partyName', name: 'partyName', orderable:false },
            { data: 'billNo', name: 'billNo', orderable:false },

            // ---- NEW: Free / Paid / Warranty ----
            { data: 'freeQty', name: 'freeQty', orderable:false, className:'tcol',
              render: d => d === '—' ? d : `<span class="t-free">${d}</span>` },
            { data: 'paidQty', name: 'paidQty', orderable:false, className:'tcol',
              render: d => d === '—' ? d : `<span class="t-paid">${d}</span>` },
            { data: 'warrantyQty', name: 'warrantyQty', orderable:false, className:'tcol',
              render: d => d === '—' ? d : `<span class="t-warranty">${d}</span>` },

            { data: 'qty', name: 'qty', orderable:false,
              render: (d, t, r) => `<span class="${r.qtyPositive ? 'amt-plus' : 'amt-minus'}">${d}</span>` },
            { data: 'billAmount', name: 'billAmount', orderable:false },
            { data: 'currentStock', name: 'currentStock', orderable:false,
              render: d => `<span class="amt-balance">${d}</span>` },
        ],
        ordering: false,
        pageLength: 25,
        paging: true,
        lengthChange: false,
        searching: false,
        info: false,
        dom: 'rtip',
        language: {
            processing: '<div class="spinner-border text-primary" role="status" style="width:1.4rem;height:1.4rem;"></div>',
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        },
        drawCallback: function () {
            const json = this.api().ajax.json();
            if (json) {
                $('#openingStockVal').text(json.openingStock);
                $('#totalPurchasedVal').text(json.totalPurchased);
                $('#totalSoldVal').text(json.totalSold);
                $('#totalAllotVal').text(json.totalAllot);
                $('#currentStockVal').text(json.currentStock);
                $('#totalEntriesCount').text(json.totalEntries);
                $('#footEntriesCount').text(json.totalEntries);
                $('#footClosingStock').text(json.currentStock);

                // NEW: bottom totals
                $('#footFree').text(json.totalFree);
                $('#footPaid').text(json.totalPaid);
                $('#footWarranty').text(json.totalWarranty);
            }
        }
    });
});
</script>
@endpush