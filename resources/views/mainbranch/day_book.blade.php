@extends('mainbranch.layouts.app')
@section('title', 'Day Book')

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
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2 me-2">Day Book</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <!-- <input type="text" class="form-control date-range reportdategrange" placeholder="Date select"> -->
                <input type="text" class="form-control date-range reportdategrange">
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="day-book-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>

        </div>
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

        <!-- Product List -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="todayFllowupTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Branch</th>
                                <th>Cash</th>
                                <th>Bank</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- /Product List -->
    </div>
</div>
@endsection

@push('scripts')
<script>
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    const inr = n => '₹' + Number(n || 0).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const txn = n => (n || 0) + (n == 1 ? ' transaction' : ' transactions');

    // ---------------- DATE RANGE PICKER (default = Today) ----------------
    function updateDateDisplay(start, end) {
        $('.reportdategrange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
    }

    const fy = getFinancialYearRange();
    const prevFyStart = moment(fy.start).subtract(1, 'year');
    const prevFyEnd   = moment(fy.end).subtract(1, 'year');

    const start = moment();
    const end   = moment();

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
    if ($.fn.DataTable.isDataTable('#todayFllowupTable')) {
        $('#todayFllowupTable').DataTable().destroy();
    }

    const table = $('#todayFllowupTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: "{{ route('main-branch.day-book.data') }}",
            data: function (d) {
                const drp = $('.reportdategrange').data('daterangepicker');
                d.startDate = drp.startDate.format('YYYY-MM-DD');
                d.endDate   = drp.endDate.format('YYYY-MM-DD');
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
                return json.data;
            }
        },
        columns: [
            { data: null, orderable: false, searchable: false,
              render: (d, t, r, m) => m.row + 1 },
            { data: 'branchName' },
            { data: 'cashAmount', className: 'text-end', render: (d, t) => t === 'display' ? inr(d) : d },
            { data: 'bankAmount', className: 'text-end', render: (d, t) => t === 'display' ? inr(d) : d },
            { data: null, orderable: false, searchable: false, className: 'text-center action-table-data',
              render: (data, type, row) => `
                <div class="edit-delete-action">
                    <a class="p-2 me-2 btn-branch-detail" href="javascript:void(0)"
                       data-branch="${row.encrypted_id}">
                        <i class="ti ti-arrow-down"></i>
                    </a>
                </div>`
            },
        ],
        order: [[0, 'asc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 70, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        }
    });

    // Date apply -> reload
    $('.reportdategrange').on('apply.daterangepicker', function () {
        table.ajax.reload();
    });

    // Refresh button
    $('#refreshBtn').on('click', function () {
        table.ajax.reload();
    });

    // Branch detail page
    $(document).on('click', '.btn-branch-detail', function () {
        const drp = $('.reportdategrange').data('daterangepicker');
        const params = new URLSearchParams({
            branch:    $(this).data('branch'),
            startDate: drp.startDate.format('YYYY-MM-DD'),
            endDate:   drp.endDate.format('YYYY-MM-DD'),
        });
        window.location.href = "{{ route('main-branch.day-book.details') }}?" + params.toString();
    });
</script>
@endpush