@extends('layouts.app')
@section('title', 'Job Card Close')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title"><div class="section-title mb-2">Closed Job Cards</div></div>
            </div>
            <ul class="table-top-head">
                <li><a id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a></li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('job-card-close.create') }}" class="btn btn-primary">
                    <i class="ti ti-lock me-1"></i>Job Card Close
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="jccTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th><th>Job Card No.</th><th>Job Card Date</th><th>Party</th>
                                <th>Mobile</th><th>City</th><th>Closed On</th><th>Closed By</th>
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
    const esc = v => $('<div>').text(v ?? '').html();
    const viewUrl = "{{ route('job-card-close.show', ':id') }}";

    if ($.fn.DataTable.isDataTable('#jccTable')) $('#jccTable').DataTable().destroy();

    const table = $('#jccTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('job-card-close.data') }}",
        columns: [
            { data: null, orderable: false, searchable: false, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'jobCardNo', render: esc },
            { data: 'jobCardDate' },
            { data: 'accountName', render: esc },
            { data: 'mobileNo', orderable: false, render: esc },
            { data: 'cityName', orderable: false, render: esc },
            { data: 'closedOn' },
            { data: 'closedBy', orderable: false, render: esc },
        ],
        order: [[6, 'desc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 100],
        language: {
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));
});
</script>
@endpush