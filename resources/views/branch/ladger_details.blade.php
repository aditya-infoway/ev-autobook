@extends('branch.layouts.app')
@section('title', 'Ledger Details')

@section('content')
<style>
    /* ── Ledger Modal Card ── */
    .ledger-modal-wrap {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 32px rgba(0,0,0,0.13);
        overflow: hidden;
        /* max-width: 1100px; */
        /* margin: 24px auto; */
    }

    /* ── Header ── */
    .ledger-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px 12px 24px;
        border-bottom: 1px solid #e8eaf0;
        flex-wrap: wrap;
        gap: 10px;
    }
    .ledger-modal-title h4 {
        font-size: 20px;
        font-weight: 700;
        color: #1a237e;
        margin: 0 0 2px 0;
        letter-spacing: 0.3px;
    }
    .ledger-modal-title p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }
    .ledger-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn-print {
        background: #fff;
        border: 1.5px solid #d0d5e8;
        border-radius: 8px;
        padding: 7px 18px;
        font-size: 13px;
        font-weight: 600;
        color: #444;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
    }
    .btn-print:hover { background: #f3f4fa; }
    .btn-close-modal {
        background: #f3f4fa;
        border: none;
        border-radius: 8px;
        width: 34px; height: 34px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; color: #888; cursor: pointer;
        transition: background 0.15s;
    }
    .btn-close-modal:hover { background: #e0e3ee; color: #333; }

    /* ── Date Filter Bar ── */
    .ledger-filter-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 24px;
        border-bottom: 1px solid #e8eaf0;
        flex-wrap: wrap;
    }
    .ledger-filter-bar label {
        font-size: 13px;
        font-weight: 600;
        color: #555;
        white-space: nowrap;
    }
    .ledger-filter-bar input[type="date"] {
        border: 1.5px solid #d0d5e8;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        color: #333;
        outline: none;
        transition: border 0.15s;
    }
    .ledger-filter-bar input[type="date"]:focus { border-color: #3d5afe; }
    .ledger-filter-bar .to-label { color: #aaa; font-size: 13px; }
    .btn-apply {
        background: #3d5afe;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 7px 22px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-apply:hover { background: #2947e0; }
    .btn-clear {
        background: none;
        border: none;
        color: #e53935;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        padding: 7px 8px;
    }

    /* ── Summary Cards ── */
    .ledger-summary-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
        border-bottom: 1px solid #e8eaf0;
    }
    .ledger-summary-card {
        padding: 18px 24px;
        text-align: center;
        border-right: 1px solid #e8eaf0;
    }
    .ledger-summary-card:last-child { border-right: none; }
    .ledger-summary-card .s-label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
        letter-spacing: 0.2px;
    }
    .ledger-summary-card .s-value {
        font-size: 22px;
        font-weight: 700;
    }
    .s-opening   { background: #f0f4ff; }
    .s-opening   .s-label  { color: #3d5afe; }
    .s-opening   .s-value  { color: #3d5afe; }
    .s-debit     { background: #f0fff6; }
    .s-debit     .s-label  { color: #1b8c4e; }
    .s-debit     .s-value  { color: #1b8c4e; }
    .s-credit    { background: #fff8f0; }
    .s-credit    .s-label  { color: #e07a1f; }
    .s-credit    .s-value  { color: #e07a1f; }
    .s-closing   { background: #faf0ff; }
    .s-closing   .s-label  { color: #7b1fa2; }
    .s-closing   .s-value  { color: #7b1fa2; }

    /* ── Table ── */
    .ledger-table-wrap {
        /* overflow-x: auto; */
        padding: 0;
    }
    #ladgerTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    #ladgerTable thead tr th {
        background: #2d4ecf;
        color: #fff;
        font-weight: 600;
        padding: 12px 14px;
        text-align: left;
        white-space: nowrap;
        border: none;
    }
    #ladgerTable thead tr th:first-child { border-radius: 0; }
    #ladgerTable tbody tr td {
        padding: 10px 14px;
        border-bottom: 1px solid #f0f2f8;
        color: #333;
        vertical-align: middle;
    }
    #ladgerTable tbody tr:last-child td { border-bottom: none; }
    #ladgerTable tbody tr:hover td { background: #f5f7ff; }

    /* Opening row */
    #ladgerTable tbody tr.opening-row td {
        font-weight: 600;
        color: #555;
        background: #f8f9fd;
    }

    /* Type badges */
    .badge-type {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .badge-PBP { background: #e8f0ff; color: #2d4ecf; }
    .badge-PI  { background: #e8f8ee; color: #1b8c4e; }
    .badge-PR  { background: #fff3e0; color: #e07a1f; }
    .badge-OB  { background: #f0f0f0; color: #888; }
    .badge-JV  { background: #f3e8ff; color: #7b1fa2; }
    .badge-SP  { background: #ffe8ea; color: #c62828; }
    .badge-STO { background: #e8f0ff; color: #2d4ecf; }

    /* Debit / Credit / Balance amounts */
    .amt-debit   { color: #1b8c4e; font-weight: 600; }
    .amt-credit  { color: #e07a1f; font-weight: 600; }
    .amt-balance-dr { color: #2d4ecf; font-weight: 600; }
    .amt-balance-cr { color: #e53935; font-weight: 600; }

    /* Total row */
    #ladgerTable tfoot tr td {
        background: #f0f4ff;
        font-weight: 700;
        font-size: 13px;
        padding: 12px 14px;
        border-top: 2px solid #d0d9f5;
    }
    .total-label {
        text-align: right;
        color: #333;
        font-weight: 700;
    }

    /* ── Footer / Close ── */
    .ledger-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 14px 24px;
        border-top: 1px solid #e8eaf0;
    }
    .btn-back {
        background: #fff;
        border: 1.5px solid #d0d5e8;
        border-radius: 8px;
        padding: 8px 22px;
        font-size: 13px;
        font-weight: 600;
        color: #444;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
    }
    .btn-back:hover { background: #f3f4fa; color: #222; }

    /* Export icons */
    .export-icons {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
    }
    .export-icons a, .export-icons button {
        background: none; border: none; cursor: pointer;
        opacity: 0.7; transition: opacity 0.15s;
        padding: 4px;
    }
    .export-icons a:hover, .export-icons button:hover { opacity: 1; }

    @media (max-width: 700px) {
        .ledger-summary-row { grid-template-columns: repeat(2, 1fr); }
        .ledger-modal-header { flex-direction: column; align-items: flex-start; }
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">

        <div class="ledger-modal-wrap">

            {{-- ── HEADER ── --}}
            <div class="ledger-modal-header">
                <div class="ledger-modal-title">
                    <h4>{{ strtoupper($useraccountDetails->accountName) }}</h4>
                    <p>{{ $useraccountDetails->groupName }} &middot; Opening:
                        <strong id="headerOpeningBal">—</strong>
                    </p>
                </div>
                <div class="ledger-header-actions">
                    <a href="{{ route('branch.ladger.index') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
                </div>
            </div>

            {{-- ── DATE FILTER BAR ── --}}
            <div class="ledger-filter-bar">
                <label>Date Range:</label>
                <input type="date" id="fromDateInput" value="{{ $fromDb }}">
                <span class="to-label">to</span>
                <input type="date" id="toDateInput" value="{{ $toDb }}">
                <button class="btn btn-primary" id="applyDateFilter">Apply</button>
                <button class="btn btn-secondary" id="clearDateFilter">Clear</button>
                <div class="export-icons ms-auto">
                    <a data-bs-toggle="tooltip" title="Export Excel" id="exportExcelBtn" data-type="ledger-details-report" style="cursor:pointer;">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="Excel" width="22">
                    </a>
                    <a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn" style="cursor:pointer;">
                        <i class="ti ti-refresh" style="font-size:20px; color:#888;"></i>
                    </a>
                </div>
            </div>

            {{-- ── SUMMARY CARDS ── --}}
            <div class="ledger-summary-row">
                <div class="ledger-summary-card s-opening">
                    <div class="s-label">Opening Balance</div>
                    <div class="s-value" id="summaryOpeningBal">—</div>
                </div>
                <div class="ledger-summary-card s-debit">
                    <div class="s-label">Total Debit</div>
                    <div class="s-value" id="totalDebitAmt">—</div>
                </div>
                <div class="ledger-summary-card s-credit">
                    <div class="s-label">Total Credit</div>
                    <div class="s-value" id="totalCreditAmt">—</div>
                </div>
                <div class="ledger-summary-card s-closing">
                    <div class="s-label">Closing Balance</div>
                    <div class="s-value" id="summaryClosingBal">—</div>
                </div>
            </div>

            {{-- ── TABLE ── --}}
            <div class="ledger-table-wrap">
                <table id="ladgerTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Voucher</th>
                            <th>Type</th>
                            <th>Particulars</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="total-label">TOTAL</td>
                            <td id="footTotalDebit" class="amt-debit">—</td>
                            <td id="footTotalCredit" class="amt-credit">—</td>
                            <td id="footClosingBalance" class="amt-balance-dr">—</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>{{-- end ledger-modal-wrap --}}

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
 
    let currentFrom = "{{ $fromDb }}";
    let currentTo   = "{{ $toDb }}";
 
    // Format number Indian style
    function fmtNum(num) {
        return Math.abs(num).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
 
    // Format with Dr/Cr suffix
    function fmtDrCr(num) {
        return fmtNum(num) + (num >= 0 ? ' Dr' : ' Cr');
    }
 
    const table = $('#ladgerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch.ladger-details.data') }}",
            type: "GET",
            data: function (d) {
                d.useraccountId = '{{ $useraccountDetails->id }}';
                d.groupId       = '{{ $useraccountDetails->groupId }}';
                d.fromDate      = currentFrom;
                d.toDate        = currentTo;
            }
        },
        columns: [
            { data: null, orderable: false, searchable: false,
              render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'date',   name: 'date' },
            { data: 'unicode', name: 'unicode',
              render: d => `<span style="font-size:11px;color:#888;">${d}</span>` },
            { data: 'paymentCollectedByModules', name: 'paymentCollectedByModules',
              render: d => `<span class="badge-type badge-${d}">${d}</span>` },
            { data: 'oppAccountName', name: 'oppAccountName' },
            { data: 'debit',  name: 'debit',
              render: d => d !== '-' ? `<span class="amt-debit">${d}</span>` : '<span style="color:#bbb;">—</span>' },
            { data: 'credit', name: 'credit',
              render: d => d !== '-' ? `<span class="amt-credit">${d}</span>` : '<span style="color:#bbb;">—</span>' },
            { data: 'closingBalance', name: 'closingBalance',
                render: function(d) {
                  if (!d || d === '—' || d === '-') return '<span style="color:#bbb;">—</span>';
                  const isCr = String(d).toLowerCase().includes('cr');
                  return `<span class="${isCr ? 'amt-balance-cr' : 'amt-balance-dr'}">${d}</span>`;
                }
            },
        ],
        order: [[0, 'asc']],
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status" style="width:1.4rem;height:1.4rem;"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Rows per page _MENU_",
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        },
        drawCallback: function (settings) {
            if (typeof feather !== 'undefined') feather.replace();
 
            const json = settings.json;
 
            // ── Total Debit & Credit (same as before — from all rows) ──
            let totalDebit = 0, totalCredit = 0;
            this.api().rows({ page: 'all' }).data().each(function (row) {
                if (row.debit  && row.debit  !== '-') totalDebit  += parseFloat(String(row.debit).replace(/,/g,''))  || 0;
                if (row.credit && row.credit !== '-') totalCredit += parseFloat(String(row.credit).replace(/,/g,'')) || 0;
            });
 
            const fmt = n => n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            $('#totalDebitAmt').text(fmt(totalDebit));
            $('#totalCreditAmt').text(fmt(totalCredit));
            $('#footTotalDebit').text(fmt(totalDebit));
            $('#footTotalCredit').text(fmt(totalCredit));
 
            // ── Opening & Closing Balance (same route se — settings.json se) ──
            if (json) {
                var ob    = parseFloat(json.openingBalance) || 0;
                var cb    = parseFloat(json.closingBalance) || 0;
                var obTxt = fmtDrCr(ob);
                var cbTxt = fmtDrCr(cb);
                var cbCls = cb >= 0 ? 'amt-balance-dr' : 'amt-balance-cr';
 
                $('#summaryOpeningBal').text(obTxt);
                $('#headerOpeningBal').text(obTxt);
                $('#summaryClosingBal').text(cbTxt);
                $('#footClosingBalance').text(cbTxt)
                    .removeClass('amt-balance-dr amt-balance-cr').addClass(cbCls);
            }
        }
    });
 
    // Apply filter
    $('#applyDateFilter').on('click', function () {
        currentFrom = $('#fromDateInput').val();
        currentTo   = $('#toDateInput').val();
        table.ajax.reload(null, false);
    });
 
    // Clear filter
    $('#clearDateFilter').on('click', function () {
        $('#fromDateInput').val('');
        $('#toDateInput').val('');
        currentFrom = '';
        currentTo   = '';
        table.ajax.reload(null, false);
    });
 
    // Refresh
    $('#refreshBtn').on('click', function () {
        table.ajax.reload(null, false);
    });
 
});
</script>
@endpush