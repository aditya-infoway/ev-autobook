@extends('employee.layouts.app')
@section('title', 'Cash Book')

@section('content')
<style>
    /* ── Summary Cards ── */
    .cb-summary-wrap { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
    .cb-card {
        flex:1; min-width:200px; border-radius:10px; padding:18px 22px;
        background:#fff; border:1px solid #e5e7eb;
        box-shadow:0 1px 4px rgba(0,0,0,.06);
    }
    .cb-card .cb-label { font-size:11px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; }
    .cb-card .cb-value { font-size:22px; font-weight:700; margin:4px 0 2px; }
    .cb-card .cb-sub   { font-size:12px; color:#9ca3af; }
    .cb-card.receipt .cb-value { color:#16a34a; }
    .cb-card.payment .cb-value { color:#dc2626; }
    .cb-card.closing .cb-value { color:#2563eb; }
    .cb-card.closing { border-left:4px solid #2563eb; }

    /* ── Filter Bar ── */
    .cb-filter-bar { background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:14px 16px; margin-bottom:14px; }
    .cb-filter-bar .row { align-items:flex-end; }
    .cb-filter-bar label { font-size:12px; font-weight:600; color:#374151; margin-bottom:4px; display:block; }
    .cb-filter-bar .form-control,
    .cb-filter-bar .form-select { font-size:13px; height:36px; }

    /* ── Table ── */
    #cashBookTable thead th { background:#f8fafc; font-size:12px; font-weight:700; color:#374151; white-space:nowrap; border-bottom:2px solid #e5e7eb; }
    #cashBookTable tbody tr:hover { background:#f0f9ff; }
    #cashBookTable td { font-size:13px; vertical-align:middle; }
    .voucher-link { color:#2563eb; font-weight:600; text-decoration:none; }
    .voucher-link:hover { text-decoration:underline; }

    /* ── Type Badges ── */
    .badge-type { display:inline-block; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
    .badge-scr  { background:#dcfce7; color:#15803d; }
    .badge-scp  { background:#fee2e2; color:#b91c1c; }
    .badge-srcp { background:#fef9c3; color:#854d0e; }
    .badge-pcp  { background:#ede9fe; color:#5b21b6; }
    .badge-default { background:#f3f4f6; color:#374151; }

    /* ── Amount ── */
    td.col-receipt { color:#16a34a; font-weight:600; }
    td.col-payment { color:#dc2626; font-weight:600; }

    /* ── Footer total row ── */
    #cashBookTable tfoot td { font-weight:700; font-size:13px; background:#f8fafc; }
    .bal-text { color:#2563eb; font-weight:700; }
</style>

<div class="page-wrapper">
    <div class="content">

        {{-- Page Header --}}
        <div class="page-header mb-3">
            <div class="page-title"><h4>Cash Book</h4></div>
            <ul class="table-top-head">
                <li>
                    <a id="exportExcelBtn" data-bs-toggle="tooltip" title="Export Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="Excel">
                    </a>
                </li>
                <li>
                    <a id="exportPDFBtn" data-bs-toggle="tooltip" title="Export PDF">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="PDF">
                    </a>
                </li>
                <li>
                    <a id="refreshBtn" data-bs-toggle="tooltip" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Summary Cards --}}
        <div class="cb-summary-wrap">
            <div class="cb-card receipt">
                <div class="cb-label">Total Receipts</div>
                <div class="cb-value" id="sumReceipts">₹0.00</div>
                <div class="cb-sub" id="sumReceiptsCount">0 transactions</div>
            </div>
            <div class="cb-card payment">
                <div class="cb-label">Total Payments</div>
                <div class="cb-value" id="sumPayments">₹0.00</div>
                <div class="cb-sub" id="sumPaymentsCount">0 transactions</div>
            </div>
            <div class="cb-card closing">
                <div class="cb-label">Closing Balance</div>
                <div class="cb-value" id="sumClosing">₹0.00</div>
                <div class="cb-sub" id="sumClosingCount">0 transactions</div>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="cb-filter-bar">
            <div class="row g-2">
                {{-- Search --}}
                <div class="col-md-3">
                    <label>Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" id="cbSearch" class="form-control" placeholder="Voucher No, Party, Account, Narration...">
                    </div>
                </div>
                {{-- Transaction Type --}}
                <div class="col-md-2">
                    <label>Transaction Type</label>
                    <select id="cbVoucherType" class="form-select">
                        <option value="ALL">All Types</option>
                        <option value="CASH RECEIPT">Cash Receipt</option>
                        <option value="CASH PAYMENT">Cash Payment</option>
                    </select>
                </div>
                {{-- From Date --}}
                <div class="col-md-2">
                    <label>From Date</label>
                    <input type="date" id="cbFromDate" class="form-control">
                </div>
                {{-- To Date --}}
                <div class="col-md-2">
                    <label>To Date</label>
                    <input type="date" id="cbToDate" class="form-control">
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="cashBookTable">
                        <thead>
                            <tr>
                                <th>SR</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Account Name</th>
                                <th>Party Name</th>
                                <th>Receipt (₹)</th>
                                <th>Payment (₹)</th>
                                <th>Narration</th>
                                <th>Created Type</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-end">TOTAL —</td>
                                <td id="footReceipt" class="col-receipt">-</td>
                                <td id="footPayment" class="col-payment">-</td>
                                <td colspan="3" class="text-end bal-text" id="footBal">Bal: -</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {

    // ── DataTable ────────────────────────────────────────
    const table = $('#cashBookTable').DataTable({
        processing : true,
        serverSide : true,
        searching  : false,   // we use custom search input
        ajax: {
            url  : "{{ route('employee.accountant.cash-book.data') }}",
            type : 'GET',
            data : function (d) {
                d.fromDate    = $('#cbFromDate').val();
                d.toDate      = $('#cbToDate').val();
                d.voucherType = $('#cbVoucherType').val();
                d.search      = { value: $('#cbSearch').val() };
            },
            dataSrc: function (json) {
                // ── Update summary cards ──
                $('#sumReceipts').text('₹' + parseFloat(json.totalReceipts || 0).toLocaleString('en-IN', {minimumFractionDigits:2}));
                $('#sumPayments').text('₹' + parseFloat(json.totalPayments || 0).toLocaleString('en-IN', {minimumFractionDigits:2}));
                const bal = parseFloat(json.closingBalance || 0);
                $('#sumClosing').text('₹' + Math.abs(bal).toLocaleString('en-IN', {minimumFractionDigits:2}) + (bal < 0 ? ' CR' : ''));
                $('#sumReceiptsCount').text(json.totalCount + ' transactions');
                $('#sumPaymentsCount').text(json.totalCount + ' transactions');
                $('#sumClosingCount').text(json.totalCount + ' transactions');

                // ── Update footer ──
                $('#footReceipt').text('₹' + parseFloat(json.totalReceipts || 0).toLocaleString('en-IN', {minimumFractionDigits:2}));
                $('#footPayment').text('₹' + parseFloat(json.totalPayments || 0).toLocaleString('en-IN', {minimumFractionDigits:2}));
                $('#footBal').text('Bal: ₹' + Math.abs(bal).toLocaleString('en-IN', {minimumFractionDigits:2}));

                return json.data;
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false,
              render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'date' },
            { data: 'unicode', render: (d) =>
                `<a class="voucher-link">${d}</a>` },
            { data: 'typeBadge', orderable:false },
            { data: 'accountName' },
            { data: 'partyName' },
            { data: 'debit',  className:'col-receipt text-end' },
            { data: 'credit', className:'col-payment text-end' },
            { data: 'narration', orderable:false,
              render: (d) => `<div style="min-width:180px;max-width:260px;white-space:normal">${d||''}</div>` },
            { data: 'createdType' },
            { data: 'createdByName' },
        ],
        order: [[1, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        },
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // ── Filter triggers ──────────────────────────────────
    let searchTimer;
    $('#cbSearch').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => table.ajax.reload(null, false), 400);
    });
    $('#cbVoucherType').on('change', function () {
        table.ajax.reload(null, false);
    });
    $('#cbFromDate, #cbToDate').on('change', function () {
        if ($('#cbFromDate').val() && $('#cbToDate').val()) {
            table.ajax.reload(null, false);
        }
    });

    // ── Refresh ──────────────────────────────────────────
    $('#refreshBtn').on('click', function () {
        $('#cbSearch').val('');
        $('#cbVoucherType').val('ALL');
        $('#cbFromDate, #cbToDate').val('');
        table.ajax.reload(null, false);
    });

});
</script>
@endpush