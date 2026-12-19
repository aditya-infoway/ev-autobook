@extends('employee.layouts.app')
@section('title', 'Job Card Part Request Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title"><div class="section-title mb-2">Job Card Part Request Register</div></div>
            </div>
            <ul class="table-top-head">
                <li><a id="btnFilter" title="Filter"><i class="ti ti-filter"></i></a></li>
                <li><a id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a></li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.storemanager.job-card-part-request.create') }}" class="btn btn-primary">
                    <i class="ti ti-circle-plus me-1"></i>Create Job Card Part Request
                </a>
            </div>
        </div>

        <div class="card mb-3 d-none" id="filterCard">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Job Card</label>
                        <select class="form-select" id="fJobcard">
                            <option value="">All</option>
                            @foreach($jobcardList as $jc)
                                <option value="{{ $jc->id }}">{{ $jc->jobCardNo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-bold">Type</label>
                        <select class="form-select" id="fType">
                            <option value="">All</option>
                            <option>Issue</option>
                            <option>Return</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6"><label class="form-label fw-bold">From</label><input type="date" class="form-control" id="fFrom"></div>
                    <div class="col-lg-2 col-md-6"><label class="form-label fw-bold">To</label><input type="date" class="form-control" id="fTo"></div>
                    <div class="col-lg-3">
                        <button type="button" class="btn btn-primary" id="fApply">Apply</button>
                        <button type="button" class="btn btn-light" id="fReset">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="jcprTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th><th>Date</th><th>Request No.</th><th>Type</th>
                                <th>Requested By</th><th>Job Card No.</th><th>Issue No.</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="detailsDrawer" style="--bs-offcanvas-width:700px;">
    <div class="offcanvas-header bg-theme">
        <h5 class="offcanvas-title fw-bold text-white" id="dTitle">Request</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <p class="mb-3" id="dMeta"></p>
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-light"><tr><th>Item Code</th><th>Item Name</th><th>HSN</th><th>Unit</th><th class="text-end">Qty</th></tr></thead>
                <tbody id="dBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const esc = v => $('<div>').text(v ?? '').html();
    const filters = () => ({ jobcardId: $('#fJobcard').val(), type: $('#fType').val(), dateFrom: $('#fFrom').val(), dateTo: $('#fTo').val() });

    if ($.fn.DataTable.isDataTable('#jcprTable')) $('#jcprTable').DataTable().destroy();

    const table = $('#jcprTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('employee.storemanager.job-card-part-request.data') }}", data: d => $.extend(d, filters()) },
        columns: [
            { data: null, orderable: false, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'requestDate' },
            { data: 'requestNo', render: esc },
            { data: 'type' },
            { data: 'requestedBy', render: esc },
            { data: 'jobCardNo', render: esc },
            { data: 'issueNo', render: esc },
            { data: 'encrypted_id', orderable: false, className: 'action-table-data',
              render: v => `<a href="#" class="btn btn-sm p-2 act-view" data-enc="${v}" title="View"><i class="fas fa-eye"></i></a>` },
        ],
        order: [[1, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 100],
        language: { paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' } }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));
    $('#btnFilter').on('click', () => $('#filterCard').toggleClass('d-none'));
    $('#fApply').on('click', () => table.draw());
    $('#fReset').on('click', () => { $('#fJobcard, #fType, #fFrom, #fTo').val(''); table.draw(); });

    const exportUrl = base => base + '?' + $.param($.extend({ q: table.search() }, filters()));
    $('#btnExcel').on('click', () => window.location = exportUrl("{{ route('employee.storemanager.job-card-part-request.export.excel') }}"));
    $('#btnPdf').on('click', () => window.open(exportUrl("{{ route('employee.storemanager.job-card-part-request.export.pdf') }}"), '_blank'));

    const drawer = new bootstrap.Offcanvas('#detailsDrawer');

    $(document).on('click', '.act-view', function (e) {
        e.preventDefault();
        const url = "{{ route('employee.storemanager.job-card-part-request.details', ':id') }}".replace(':id', $(this).data('enc'));

        $.getJSON(url).done(function (res) {
            const r = res.entry;
            $('#dTitle').text(r.requestNo);
            $('#dMeta').html(`<b>Type:</b> ${esc(r.type)} &nbsp; <b>Date:</b> ${esc(r.requestDate)} &nbsp; <b>Job Card:</b> ${esc(r.jobCardNo)} &nbsp; <b>Issue No:</b> ${esc(r.issueNo)}`);
            $('#dBody').html(res.items.map(i => `<tr><td>${esc(i.codeNo)}</td><td>${esc(i.itemName)}</td><td>${esc(i.HSNCode)}</td><td>${esc(i.unit)}</td><td class="text-end fw-bold text-primary">${+i.qty}</td></tr>`).join(''));
            drawer.show();
        }).fail(() => toastr.error('Failed to load details.'));
    });
});
</script>
@endpush
