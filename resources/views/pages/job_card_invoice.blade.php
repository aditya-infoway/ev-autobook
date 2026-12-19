@extends('layouts.app')
@section('title', 'Job Card Invoice')

@section('content')
<style>
    .jci-wide { --bs-offcanvas-width: 900px; width: var(--bs-offcanvas-width) !important; max-width: 100vw; }
    .jci-meta { background: #f8fafc; padding: 12px 16px; display: flex; flex-wrap: wrap; gap: 24px; border: 1px solid #e2e8f0; border-radius: 8px; }
    .jci-meta small { display: block; color: #64748b; font-size: 12px; }
    .jci-grand { background: #003399; color: #fff; border-radius: 8px; padding: 12px 18px; display: flex; justify-content: space-between; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title"><div class="section-title mb-2">Job Card Invoice</div></div>
            </div>
            <ul class="table-top-head">
                <li><a id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a></li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('job-card-invoice.create') }}" class="btn btn-primary">
                    <i class="ti ti-file-invoice me-1"></i>Generate Invoice
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="jciTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th><th>Invoice No.</th><th>Date</th><th>Job Card No.</th><th>Party</th>
                                <th>Terms</th><th class="text-end">Taxable</th><th class="text-end">GST</th>
                                <th class="text-end">Grand Total</th><th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- View drawer --}}
<div class="offcanvas offcanvas-end jci-wide" tabindex="-1" id="viewDrawer">
    <div class="offcanvas-header bg-theme">
        <h5 class="offcanvas-title fw-bold text-white" id="vTitle">Invoice</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body" id="vBody"></div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const esc   = v => $('<div>').text(v ?? '').html();
    const num   = v => (parseFloat(v) || 0);
    const money = v => '₹' + num(v).toFixed(2);
    const qty   = v => String(+num(v).toFixed(3));
    const printUrl = "{{ route('job-card-invoice.print', ':id') }}";

    if ($.fn.DataTable.isDataTable('#jciTable')) $('#jciTable').DataTable().destroy();

    const table = $('#jciTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('job-card-invoice.data') }}",
        columns: [
            { data: null, orderable: false, searchable: false, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'invoiceNo', render: esc },
            { data: 'invoiceDate' },
            { data: 'jobCardNo', render: esc },
            { data: 'accountName', render: esc },
            { data: 'terms' },
            { data: 'taxableValue', className: 'text-end' },
            { data: 'gstAmount', className: 'text-end' },
            { data: 'groundTotal', className: 'text-end fw-bold' },
            { data: 'encrypted_id', orderable: false, searchable: false, className: 'action-table-data',
              render: v => `
                <div class="d-flex align-items-center gap-1">
                    <a href="#" class="btn btn-sm p-2 act-view" data-enc="${v}" title="View"><i class="fas fa-eye"></i></a>
                    <a href="${printUrl.replace(':id', v)}" target="_blank" class="btn btn-sm p-2" title="Print / PDF"><i class="fas fa-print"></i></a>
                </div>` },
        ],
        order: [[1, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 100],
        language: { paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' } }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));

    const drawer = new bootstrap.Offcanvas('#viewDrawer');

    const rows = (list) => list.map((i, n) => `<tr><td>${n + 1}</td><td>${esc(i.code)}</td><td>${esc(i.name)}</td><td>${esc(i.hsnCode)}</td>
        <td>${qty(i.qty)}</td><td>${num(i.rate).toFixed(2)}</td><td>${num(i.amount).toFixed(2)}</td><td>${num(i.taxSlab)}%</td>
        <td>${num(i.cgst).toFixed(2)}</td><td>${num(i.sgst).toFixed(2)}</td><td>${num(i.igst).toFixed(2)}</td>
        <td class="text-end">${num(i.netAmount).toFixed(2)}</td></tr>`).join('')
        || '<tr><td colspan="12" class="text-center text-muted py-3">None</td></tr>';

    const tbl = (title, list) => `
        <h6 class="fw-bold mt-4">${title}</h6>
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0" style="white-space:nowrap;">
                <thead class="table-light"><tr><th>#</th><th>Code</th><th>Name</th><th>HSN</th><th>Qty</th><th>Rate</th><th>Amount</th><th>Tax</th><th>CGST</th><th>SGST</th><th>IGST</th><th class="text-end">Total</th></tr></thead>
                <tbody>${rows(list)}</tbody>
            </table>
        </div>`;

    $(document).on('click', '.act-view', function (e) {
        e.preventDefault();
        $('#vBody').html('<div class="text-center text-muted py-4">Loading...</div>');
        drawer.show();

        $.getJSON("{{ route('job-card-invoice.show', ':id') }}".replace(':id', $(this).data('enc')))
            .done(function (res) {
                const v = res.invoice;
                $('#vTitle').text('Invoice ' + v.invoiceNo);
                $('#vBody').html(`
                    <div class="jci-meta">
                        <div><small>Job Card</small><b>${esc(v.jobCardNo)}</b></div>
                        <div><small>Party</small><b>${esc(v.accountName)}</b></div>
                        <div><small>Date</small><b>${esc(v.invoiceDateF)}</b></div>
                        <div><small>Terms</small><b>${esc(v.terms)}</b></div>
                    </div>
                    ${tbl('Parts', res.parts)}
                    ${tbl('Labour', res.labour)}
                    <div class="row g-2 mt-3 text-center">
                        <div class="col"><small class="text-muted d-block">Taxable</small><b>${money(v.taxableValue)}</b></div>
                        <div class="col"><small class="text-muted d-block">CGST</small><b>${money(v.cgstAmount)}</b></div>
                        <div class="col"><small class="text-muted d-block">SGST</small><b>${money(v.sgstAmount)}</b></div>
                        <div class="col"><small class="text-muted d-block">IGST</small><b>${money(v.igstAmount)}</b></div>
                        <div class="col"><small class="text-muted d-block">Round Off</small><b>${money(v.roundAmount)}</b></div>
                    </div>
                    <div class="jci-grand mt-3"><b>Grand Total</b><b>${money(v.groundTotal)}</b></div>`);
            })
            .fail(() => toastr.error('Failed to load invoice.'));
    });
});
</script>
@endpush