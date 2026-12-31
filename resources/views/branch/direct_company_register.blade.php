@extends('branch.layouts.app')
@section('title', 'Direct Company Payment Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-2">Direct Company Payment Register</div>
            </div>
        </div>

        {{-- Status filter (count + amount) --}}
        <div class="row g-2 mb-3" id="statusFilter">
            @foreach ([
                'all'      => ['All', 'primary'],
                'pending'  => ['Pending', 'warning'],
                'approved' => ['Approved', 'success'],
                'rejected' => ['Rejected', 'danger'],
                'deleted'  => ['Deleted', 'secondary'],
            ] as $key => [$label, $color])
                <div class="col-6 col-md">
                    <button type="button"
                            class="btn btn-outline-{{ $color }} w-100 text-start status-btn {{ $key === 'all' ? 'active' : '' }}"
                            data-status="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}">
                        <div class="fw-semibold">{{ $label }} (<span id="count-{{ $key }}">0</span>)</div>
                        @if ($key !== 'all')
                            <small id="amount-{{ $key }}">₹0.00</small>
                        @else
                            <small>All entries</small>
                        @endif
                    </button>
                </div>
            @endforeach
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" for="fromDate">From Date</label>
                        <input type="date" class="form-control" id="fromDate">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="toDate">To Date</label>
                        <input type="date" class="form-control" id="toDate">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="voucherType">Voucher Type</label>
                        <select class="form-select" id="voucherType">
                            <option value="all">All</option>
                            <option value="CASH RECEIPT">Cash Receipt</option>
                            <option value="BANK RECEIPT">Bank Receipt</option>
                            <option value="CONTRA">Contra</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-light" id="resetFilter">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="directRegisterTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Voucher Type</th>
                                <th>Voucher No.</th>
                                <th>Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Mode</th>
                                <th>Narration</th>
                                <th>Proof</th>
                                <th>Created By</th>
                                <th>Status Detail</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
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
    let currentStatus = 'all';

    // XSS se bachne ke liye text escape
    const esc = (s) => $('<div>').text(s ?? '').html().replace(/"/g, '&quot;');
    const money = (n) => '₹' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const text = (field) => ({ data: field, render: (d) => esc(d) || '-' });
    const badges = { Pending: 'bg-warning', Approved: 'bg-success', Rejected: 'bg-danger', Deleted: 'bg-secondary' };
    const wrap = (html) => `<div style="white-space:normal; min-width:180px;">${html}</div>`;

    const table = $('#directRegisterTable').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        ajax: {
            url: "{{ route('branch.direct-company-register.data') }}",
            data: function (d) {
                d.status      = currentStatus;
                d.fromDate    = $('#fromDate').val();
                d.toDate      = $('#toDate').val();
                d.voucherType = $('#voucherType').val();
            }
        },
        columns: [
            { data: null, render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'status', render: (d) => `<span class="badge ${badges[d] || 'bg-light text-dark'}">${esc(d)}</span>` },
            text('date'),
            text('voucherType'),
            text('unicode'),
            text('byAccountName'),
            text('accountName'),
            { data: 'amount', className: 'text-end', render: (d) => money(d) },
            { data: 'mode', render: (d,t,r) => (esc(d) || '-') + (r.chequeNo ? `<br><small>No. ${esc(r.chequeNo)}</small>` : '') },
            { data: 'narration', render: (d) => d ? wrap(esc(d)) : '-' },
            {
                data: 'paymentProof', className: 'text-center',
                render: (d) => {
                    if (!d) return '-';
                    const url = "{{ rtrim(asset(''), '/') }}/" + String(d).replace(/^\/+/, '');
                    return `<a href="${esc(url)}" target="_blank" rel="noopener noreferrer" title="View Payment Proof">
                                <i class="ti ti-eye fs-18"></i></a>`;
                }
            },
            { data: 'createdByName', render: (d,t,r) => `${esc(d) || '-'}<br><small class="text-muted">${esc(r.createdOn)}</small>` },
            {
                data: null,
                render: (d,t,r) => {
                    if (r.status === 'Approved') {
                        return wrap(`Approved by ${esc(r.verifiedByName) || '-'}<br><small class="text-muted">${esc(r.verifiedOn)}</small>`);
                    }
                    if (r.status === 'Rejected') {
                        return wrap(`<span class="text-danger">${esc(r.rejectReason) || '-'}</span><br><small class="text-muted">${esc(r.rejectedOn)}</small>`);
                    }
                    if (r.status === 'Deleted') {
                        return wrap(`Deleted by ${esc(r.deletedByName) || '-'}<br><small class="text-muted">${esc(r.deletedOn)}</small>`);
                    }
                    return wrap('Waiting for company approval');
                }
            }
        ],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            emptyTable: 'No entries found for this filter',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        }
    });

    // Har reload par cards ke count/amount update
    table.on('xhr.dt', function (e, settings, json) {
        if (!json || !json.summary) return;
        $.each(json.summary, function (key, s) {
            $('#count-' + key).text(s.count);
            $('#amount-' + key).text(money(s.amount));
        });
    });

    $('#statusFilter').on('click', '.status-btn', function () {
        currentStatus = $(this).data('status');
        $('.status-btn').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        table.ajax.reload();
    });

    $('#fromDate, #toDate, #voucherType').on('change', () => table.ajax.reload());

    $('#resetFilter').on('click', function () {
        $('#fromDate, #toDate').val('');
        $('#voucherType').val('all');
        $('.status-btn[data-status="all"]').trigger('click');
    });
});
</script>
@endpush