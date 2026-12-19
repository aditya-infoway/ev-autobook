@extends('employee.layouts.app')
@section('title', 'Bank Book')

@section('content')
<style>
    /* ── Summary Cards ── */
    .bb-summary-wrap { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
    .bb-card {
        flex:1; min-width:200px; border-radius:10px; padding:18px 22px;
        background:#fff; border:1px solid #e5e7eb;
        box-shadow:0 1px 4px rgba(0,0,0,.06);
    }
    .bb-card .bb-label { font-size:11px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; }
    .bb-card .bb-value { font-size:22px; font-weight:700; margin:4px 0 2px; }
    .bb-card .bb-sub   { font-size:12px; color:#9ca3af; }
    .bb-card.receipt  .bb-value { color:#16a34a; }
    .bb-card.payment  .bb-value { color:#dc2626; }
    .bb-card.opening  .bb-value { color:#d97706; }
    .bb-card.closing  .bb-value { color:#2563eb; }
    .bb-card.closing  { border-left:4px solid #2563eb; }
    .bb-card.opening  { border-left:4px solid #d97706; }

    /* ── Filter Bar ── */
    .bb-filter-bar { background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:14px 16px; margin-bottom:14px; }
    .bb-filter-bar .row { align-items:flex-end; }
    .bb-filter-bar label { font-size:12px; font-weight:600; color:#374151; margin-bottom:4px; display:block; }
    .bb-filter-bar .form-control,
    .bb-filter-bar .form-select { font-size:13px; height:36px; }

    /* ── Table ── */
    #bankBookTable thead th { background:#f8fafc; font-size:12px; font-weight:700; color:#374151; white-space:nowrap; border-bottom:2px solid #e5e7eb; }
    #bankBookTable tbody tr:hover { background:#f0f9ff; }
    #bankBookTable td { font-size:13px; vertical-align:middle; }
    .voucher-link { color:#2563eb; font-weight:600; text-decoration:none; }
    .voucher-link:hover { text-decoration:underline; }

    /* ── Type Badges ── */
    .badge-type { display:inline-block; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
    .badge-scr     { background:#dcfce7; color:#15803d; }
    .badge-scp     { background:#fee2e2; color:#b91c1c; }
    .badge-srcp    { background:#fef9c3; color:#854d0e; }
    .badge-pcp     { background:#ede9fe; color:#5b21b6; }
    .badge-default { background:#f3f4f6; color:#374151; }

    /* ── Amount colours ── */
    td.col-receipt { color:#16a34a; font-weight:600; }
    td.col-payment { color:#dc2626; font-weight:600; }

    /* ── Footer total row ── */
    #bankBookTable tfoot td { font-weight:700; font-size:13px; background:#f8fafc; }
    .bal-text { color:#2563eb; font-weight:700; }
</style>

<div class="page-wrapper">
    <div class="content">

        {{-- Page Header --}}
        <div class="page-header mb-3">
            <div class="page-title"><h4>Bank Book</h4></div>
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
        <div class="bb-summary-wrap">
            <div class="bb-card opening">
                <div class="bb-label">Opening Balance</div>
                <div class="bb-value" id="sumOpening">₹0.00</div>
                <div class="bb-sub" id="sumOpeningSub">—</div>
            </div>
            <div class="bb-card receipt">
                <div class="bb-label">Total Receipts</div>
                <div class="bb-value" id="sumReceipts">₹0.00</div>
                <div class="bb-sub" id="sumReceiptsCount">0 transactions</div>
            </div>
            <div class="bb-card payment">
                <div class="bb-label">Total Payments</div>
                <div class="bb-value" id="sumPayments">₹0.00</div>
                <div class="bb-sub" id="sumPaymentsCount">0 transactions</div>
            </div>
            <div class="bb-card closing">
                <div class="bb-label">Closing Balance</div>
                <div class="bb-value" id="sumClosing">₹0.00</div>
                <div class="bb-sub" id="sumClosingCount">0 transactions</div>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="bb-filter-bar">
            <div class="row g-2">
                {{-- Search --}}
                <div class="col-md-3">
                    <label>Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" id="bbSearch" class="form-control" placeholder="Voucher No, Account, Narration...">
                    </div>
                </div>
                {{-- Bank Account --}}
                <div class="col-md-3">
                    <label>Bank Account</label>
                    <select id="bbAccountId" class="form-select select2">
                        <option value="ALL">All Banks</option>
                        @foreach($useraccountBankList as $bank)
                            <option
                                value="{{ $bank->id }}"
                                data-opening="{{ \App\Http\Controllers\Controller::indian($bank->openingBalance) }} {{ $bank->drORCr }}"
                                data-closing="{{ \App\Http\Controllers\Controller::indian($bank->currentBalance) }} {{ $bank->currentDrOrCr }}"
                            >
                                {{ $bank->accountName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- Transaction Type --}}
                <div class="col-md-2">
                    <label>Transaction Type</label>
                    <select id="bbVoucherType" class="form-select">
                        <option value="ALL">All Types</option>
                        <option value="BANK RECEIPT">Bank Receipt</option>
                        <option value="BANK PAYMENT">Bank Payment</option>
                    </select>
                </div>
                {{-- From Date --}}
                <div class="col-md-2">
                    <label>From Date</label>
                    <input type="date" id="bbFromDate" class="form-control">
                </div>
                {{-- To Date --}}
                <div class="col-md-2">
                    <label>To Date</label>
                    <input type="date" id="bbToDate" class="form-control">
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="bankBookTable">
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
                                <th>Mode</th>
                                <th>Cheque No.</th>
                                <th>Cheque Date</th>
                                <th>Clear Date</th>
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
                                <td colspan="4"></td>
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

    // ── Helpers ──────────────────────────────────────────
    function fmtINR(val) {
        return '₹' + parseFloat(val || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    }

    // ── Update Opening/Closing balance cards from <select> data attrs ──
    function updateBalanceCards() {
        const opt = $('#bbAccountId option:selected');
        const accountVal = opt.val();

        if (accountVal === 'ALL') {
            $('#sumOpening').text('—');
            $('#sumOpeningSub').text('Multiple banks selected');
        } else {
            $('#sumOpening').text(opt.data('opening') || '0.00');
            $('#sumOpeningSub').text(opt.text().trim());
        }
    }
    updateBalanceCards();

    // ── DataTable ────────────────────────────────────────
    const table = $('#bankBookTable').DataTable({
        processing : true,
        serverSide : true,
        searching  : false,
        ajax: {
            url  : "{{ route('employee.accountant.bank-book.data') }}",
            type : 'GET',
            data : function (d) {
                d.accountId   = $('#bbAccountId').val();
                d.voucherType = $('#bbVoucherType').val();
                d.fromDate    = $('#bbFromDate').val();
                d.toDate      = $('#bbToDate').val();
                d.search      = { value: $('#bbSearch').val() };
            },
            dataSrc: function (json) {
                // ── Summary cards ──
                $('#sumReceipts').text(fmtINR(json.totalReceipts));
                $('#sumPayments').text(fmtINR(json.totalPayments));

                const bal = parseFloat(json.closingBalance || 0);
                $('#sumClosing').text(
                    fmtINR(Math.abs(bal)) + (bal < 0 ? ' CR' : '')
                );

                $('#sumReceiptsCount').text((json.totalCount || 0) + ' transactions');
                $('#sumPaymentsCount').text((json.totalCount || 0) + ' transactions');
                $('#sumClosingCount').text((json.totalCount  || 0) + ' transactions');

                // ── Footer ──
                $('#footReceipt').text(fmtINR(json.totalReceipts));
                $('#footPayment').text(fmtINR(json.totalPayments));
                $('#footBal').text('Bal: ' + fmtINR(Math.abs(bal)));

                return json.data;
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false,
              render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'date' },
            { data: 'unicode',
              render: d => `<a class="voucher-link">${d || '-'}</a>` },
            { data: 'typeBadge', orderable:false },
            { data: 'byAccountName' },
            { data: 'accountName' },
            { data: 'debit',  className:'col-receipt text-end' },
            { data: 'credit', className:'col-payment text-end' },
            { data: 'mode' },
            { data: 'chequeNo' },
            { data: 'chequeDate' },
            { data: 'chequeClearDate' },
            { data: 'narration', orderable:false,
              render: d => `<div style="min-width:180px;max-width:260px;white-space:normal">${d || ''}</div>` },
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
    $('#bbSearch').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => table.ajax.reload(null, false), 400);
    });
    $('#bbVoucherType').on('change', function () {
        table.ajax.reload(null, false);
    });
    $('#bbFromDate, #bbToDate').on('change', function () {
        if ($('#bbFromDate').val() && $('#bbToDate').val()) {
            table.ajax.reload(null, false);
        }
    });
    $('#bbAccountId').on('change', function () {
        updateBalanceCards();
        table.ajax.reload(null, false);
    });

    // ── Refresh ──────────────────────────────────────────
    $('#refreshBtn').on('click', function () {
        $('#bbSearch').val('');
        $('#bbVoucherType').val('ALL');
        $('#bbAccountId').val('ALL').trigger('change');
        $('#bbFromDate, #bbToDate').val('');
        table.ajax.reload(null, false);
    });

});
</script>
@endpush