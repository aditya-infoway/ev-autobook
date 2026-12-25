@extends('layouts.app')
@section('title', 'Customer Data')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Customer Data</div>
                </div>
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <a href="#" title="Excel Export" id="exportExcelBtn">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="Excel">
                    </a>
                </li>
                <li>
                    <a href="#" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
            </ul>
            <div class="page-btn d-flex gap-2">
                <a href="{{ route('customer-data.demo') }}" class="btn btn-outline-primary">
                    <i class="ti ti-download me-1"></i>Demo File
                </a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal" {{ $isClosed ? 'disabled' : '' }}>
                    <i class="ti ti-upload me-1"></i>Import Excel
                </button>
            </div>
        </div>

        <div class="card modern-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap" id="customerDataTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                @foreach($fields as [$label, $type])
                                    <th>{{ $label }}</th>
                                @endforeach
                                <th>Document Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Import --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="importForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Import Customer Data</h5>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">
                        First, download the <a href="{{ route('customer-data.demo') }}">Demo File</a>,
                        fill in the customer details, and upload the completed file here.
                        Customer Name and Mobile Number are required.
                    </p>
                    <input type="file" class="form-control" name="excelFile" id="excelFile" accept=".xlsx,.xls,.csv" required>
                    <div id="importResult" class="mt-3" style="max-height:250px; overflow:auto;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger" id="importBtn">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View --}}
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Customer Details</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="viewBody"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    const FIELDS = @json($fields);
    const GROUPS = @json($groups);

    const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');
    const notify = (type, msg) => window.toastr ? toastr[type](msg) : alert(msg);
    const stepBadges = steps => Object.entries(steps).map(([name, done]) =>
        `<span class="badge me-1 ${done ? 'bg-success' : 'bg-warning text-dark'}">${esc(name)}: ${done ? 'Complete' : 'Pending'}</span>`
    ).join('');

    const columns = [{
        data: null, orderable: false,
        render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
    }];
    Object.keys(FIELDS).forEach(k => columns.push({ data: k, render: $.fn.dataTable.render.text() }));
    columns.push({ data: 'steps', orderable: false, render: stepBadges });

    columns.push({
        data: null, orderable: false, className: 'text-start action-table-data',
        render: (d, t, row) => `
            <div class="edit-delete-action d-flex align-items-center gap-1">
                <a class="btn btn-sm ms-1 p-2 view-btn" title="View" data-bs-toggle="tooltip">
                    <i class="fas fa-eye"></i>
                </a>
                ${row.rowSource === 'booking'
                    ? '<span class="badge bg-info">Booking</span>'
                    : `<a class="btn btn-sm ms-1 p-2 text-danger delete-btn" title="Delete" data-bs-toggle="tooltip">
                        <i class="fas fa-trash"></i>
                    </a>`}
            </div>`
    });

    const table = $('#customerDataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('customer-data.data') }}", type: 'POST' },
        columns: columns,
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            lengthMenu: 'Row Per Page _MENU_',
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        }
    });

    $('#refreshBtn').on('click', e => { e.preventDefault(); table.ajax.reload(null, false); });

    $('#exportExcelBtn').on('click', function (e) {
        e.preventDefault();
        window.location.href = "{{ route('customer-data.export') }}?" + $.param({ 'search[value]': table.search() });
    });

    $('#importForm').on('submit', function (e) {
        e.preventDefault();
        const $btn = $('#importBtn').prop('disabled', true).text('Importing...');
        $('#importResult').empty();

        $.ajax({
            url: "{{ route('customer-data.import') }}",
            method: 'POST',
            data: new FormData(this),
            contentType: false,
            processData: false,
            success: function (res) {
                let html = `<div class="alert ${res.skipped ? 'alert-warning' : 'alert-success'}">
                    Imported: <b>${res.imported}</b>,
                    Errors / Skipped: <b>${res.skipped}</b>
                </div>`;
                if (res.unknown.length) {
                    html += `<div class="text-muted mb-2">
                        The following columns were not imported: ${esc(res.unknown.join(', '))}
                    </div>`;
                }
                if (res.errors.length) {
                    html += '<ul class="text-danger">' + res.errors.map(m => `<li>${esc(m)}</li>`).join('') + '</ul>';
                }
                $('#importResult').html(html);
                $('#importForm')[0].reset();
                table.ajax.reload();
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.errors?.excelFile?.[0]
                    || xhr.responseJSON?.error
                    || 'Unable to import the file. Please try again.';

                notify('error', msg);
            },
            complete: () => $btn.prop('disabled', false).text('Import')
        });
    });

    $('#importModal').on('hidden.bs.modal', () => { $('#importForm')[0].reset(); $('#importResult').empty(); });

    $('#customerDataTable').on('click', '.view-btn', function () {
        const row = table.row($(this).closest('tr')).data();
        let html = `<div class="mb-3">${stepBadges(row.steps)}</div>`;

        Object.entries(GROUPS).forEach(([group, fields]) => {
            html += `<h6 class="fw-bold border-bottom pb-1 mt-3">${esc(group)}</h6><div class="row">`;
            Object.entries(fields).forEach(([key, [label]]) => {
                html += `<div class="col-md-3 col-6 mb-2"><small class="text-muted">${esc(label)}</small>
                    <div class="fw-bold text-break">${esc(row[key]) || '-'}</div></div>`;
            });
            html += '</div>';
        });

        $('#viewBody').html(html);
        $('#viewModal').modal('show');
    });

    $('#customerDataTable').on('click', '.delete-btn', function () {
        const row = table.row($(this).closest('tr')).data();
        if (!confirm(`Are you sure you want to delete the customer "${row.customerName}"?`)) return;

        $.ajax({ url: "{{ url('customer-data') }}/" + row.encrypted_id, method: 'DELETE' })
            .done(res => { notify('success', res.success); table.ajax.reload(null, false); })
            .fail(xhr => notify(
                'error',
                xhr.responseJSON?.error || 'Unable to delete customer data. Please try again.'
            ));
    });
</script>
@endpush
