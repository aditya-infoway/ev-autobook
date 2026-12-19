@extends('layouts.app')
@section('title', 'Day Book Details')

@section('content')
<style>
    .bb-summary-wrap { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
    .bb-card {
        flex:1; min-width:200px; border-radius:10px; padding:18px 22px;
        background:#fff; border:1px solid #e5e7eb; box-shadow:0 1px 4px rgba(0,0,0,.06);
    }
    .bb-card .bb-label { font-size:11px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; }
    .bb-card .bb-value { font-size:22px; font-weight:700; margin:4px 0 2px; }
    .bb-card .bb-sub   { font-size:12px; color:#9ca3af; }
    .bb-card.receipt .bb-value { color:#16a34a; }
    .bb-card.payment .bb-value { color:#dc2626; }
    .bb-card.opening .bb-value { color:#d97706; }
    .bb-card.closing .bb-value { color:#2563eb; }
    .bb-card.closing { border-left:4px solid #2563eb; }
    .bb-card.opening { border-left:4px solid #d97706; }

    .bb-filter-bar { background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:14px 16px; margin-bottom:14px; }
    .bb-filter-bar label { font-size:12px; font-weight:600; color:#374151; margin-bottom:4px; display:block; }
    .bb-filter-bar .form-control { font-size:13px; height:36px; }

    #dayBookDetailTable thead th { background:#f8fafc; font-size:12px; font-weight:700; color:#374151; white-space:nowrap; border-bottom:2px solid #e5e7eb; }
    #dayBookDetailTable tbody tr:hover { background:#f0f9ff; }
    #dayBookDetailTable td { font-size:13px; vertical-align:middle; }
    .voucher-link { color:#2563eb; font-weight:600; text-decoration:none; }

    .badge-type { display:inline-block; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
    .badge-scr     { background:#dcfce7; color:#15803d; }
    .badge-scp     { background:#fee2e2; color:#b91c1c; }
    .badge-srcp    { background:#fef9c3; color:#854d0e; }
    .badge-pcp     { background:#ede9fe; color:#5b21b6; }
    .badge-default { background:#f3f4f6; color:#374151; }

    td.col-receipt { color:#16a34a; font-weight:600; }
    td.col-payment { color:#dc2626; font-weight:600; }
    td.col-contra  { color:#d97706; font-weight:600; }
    #dayBookDetailTable tfoot td { font-weight:700; font-size:13px; background:#f8fafc; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">

        {{-- Page Header --}}
        <div class="page-header">
            <div class="add-item d-flex align-items-center">
                <div class="page-title">
                    <div class="section-title mb-2 me-2">Day Book - {{ $branchName }}</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9"><i class="ti ti-calendar"></i></span>
                <input type="text" class="form-control date-range reportdategrange">
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
            </ul>
            <div class="page-btn">
               <a href="{{ route('day-book.index') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
           </div>
        </div>

        {{-- Summary Cards --}}
        <div class="bb-summary-wrap">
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
            <div class="bb-card opening">
                <div class="bb-label">Cash Balance</div>
                <div class="bb-value" id="sumCash">₹0.00</div>
                <div class="bb-sub" id="sumCashCount">0 transactions</div>
            </div>
            <div class="bb-card closing">
                <div class="bb-label">Bank Balance</div>
                <div class="bb-value" id="sumBank">₹0.00</div>
                <div class="bb-sub" id="sumBankCount">0 transactions</div>
            </div>
        </div>

        {{-- Search --}}
        <div class="bb-filter-bar">
            <div class="row g-2">
                <div class="col-md-4">
                    <label>Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" id="ddSearch" class="form-control"
                               placeholder="Voucher No, Party, Account, Narration...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dayBookDetailTable">
                        <thead>
                            <tr>
                                <th>SR</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Voucher Type</th>
                                <th>Account Name</th>
                                <th>Party Name</th>
                                <th>Receipt (₹)</th>
                                <th>Payment (₹)</th>
                                <th>Contra (₹)</th>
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
                                <td colspan="7" class="text-end">TOTAL —</td>
                                <td id="footReceipt" class="col-receipt">-</td>
                                <td id="footPayment" class="col-payment">-</td>
                                <td id="footContra"  class="col-contra">-</td>
                                <td colspan="7"></td>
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

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    const inr = n => '₹' + Number(n || 0).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const txn = n => (n || 0) + (n == 1 ? ' transaction' : ' transactions');

    const branchToken = @json($encryptedBranch);

    // ---------------- DATE RANGE (Day Book se aayi date, warna Today) ----------------
    const qs = new URLSearchParams(window.location.search);
    const start = qs.get('startDate') ? moment(qs.get('startDate'), 'YYYY-MM-DD') : moment();
    const end   = qs.get('endDate')   ? moment(qs.get('endDate'),   'YYYY-MM-DD') : moment();

    function updateDateDisplay(s, e) {
        $('.reportdategrange').val(s.format('DD-MM-YYYY') + ' - ' + e.format('DD-MM-YYYY'));
    }

    const fy = getFinancialYearRange();
    const prevFyStart = moment(fy.start).subtract(1, 'year');
    const prevFyEnd   = moment(fy.end).subtract(1, 'year');

    $('.reportdategrange').daterangepicker({
        startDate: start,
        endDate: end,
        locale: { format: 'DD-MM-YYYY' },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1,'days'), moment().subtract(1,'days')],
            'Last 7 Days': [moment().subtract(6,'days'), moment()],
            'Last 30 Days': [moment().subtract(29,'days'), moment()],
            'This Month': [moment().startOf('month'), moment()],
            'Last Month': [
                moment().subtract(1,'month').startOf('month'),
                moment().subtract(1,'month').endOf('month')
            ],
            'Current Year': [fy.start, fy.end],
            'Previous Year': [prevFyStart, prevFyEnd]
        }
    }, updateDateDisplay);

    updateDateDisplay(start, end);

    // ---------------- DATATABLE ----------------
    const table = $('#dayBookDetailTable').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        ajax: {
            url: "{{ route('day-book.details.data') }}",
            type: 'GET',
            data: function (d) {
                const drp = $('.reportdategrange').data('daterangepicker');
                d.branch    = branchToken;
                d.startDate = drp.startDate.format('YYYY-MM-DD');
                d.endDate   = drp.endDate.format('YYYY-MM-DD');
                d.search    = { value: $('#ddSearch').val() };
            },
            dataSrc: function (json) {
                const s = json.summary || {};
                $('#sumReceipts').text(inr(s.totalReceipts));
                $('#sumReceiptsCount').text(txn(s.receiptCount));
                $('#sumPayments').text(inr(s.totalPayments));
                $('#sumPaymentsCount').text(txn(s.paymentCount));
                $('#sumCash').text(inr(s.cashBalance));
                $('#sumCashCount').text(txn(s.cashCount));
                $('#sumBank').text(inr(s.bankBalance));
                $('#sumBankCount').text(txn(s.bankCount));

                $('#footReceipt').text(inr(s.totalReceipts));
                $('#footPayment').text(inr(s.totalPayments));
                $('#footContra').text(inr(s.contraTotal));
                return json.data;
            }
        },
        columns: [
            { data: null, orderable: false, searchable: false,
              render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'date' },
            { data: 'unicode', render: d => `<a class="voucher-link">${d || '-'}</a>` },
            { data: 'typeBadge', orderable: false },
            { data: 'voucherType' },
            { data: 'byAccountName' },
            { data: 'partyName' },
            { data: 'receipt', className: 'col-receipt text-end' },
            { data: 'payment', className: 'col-payment text-end' },
            { data: 'contra',  className: 'col-contra text-end' },
            { data: 'mode' },
            { data: 'chequeNo', orderable: false },
            { data: 'chequeDate', orderable: false },
            { data: 'chequeClearDate', orderable: false },
            { data: 'narration', orderable: false,
              render: d => `<div style="min-width:180px;max-width:260px;white-space:normal">${d || ''}</div>` },
            { data: 'createdType', orderable: false },
            { data: 'createdByName', orderable: false },
        ],
        order: [[1, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // Date apply -> reload
    $('.reportdategrange').on('apply.daterangepicker', function () {
        table.ajax.reload();
    });

    // Search (debounce)
    let searchTimer;
    $('#ddSearch').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => table.ajax.reload(null, false), 400);
    });

    // Refresh
    $('#refreshBtn').on('click', function () {
        $('#ddSearch').val('');
        table.ajax.reload(null, false);
    });
});
</script>
@endpush