@extends('layouts.app')
@section('title', 'Stock Reject Report')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Stock Reject Report</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="rejectTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Stock Transfer ID</th>
                                <th>Transfer Date</th>
                                <th>Reject Date</th>
                                <th>From Branch</th>
                                <th>To Branch</th>
                                <th>Branch Code</th>
                                <th>Owner Name</th>
                                <th>Mobile No</th>
                                <th>Item Name</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th class="text-end">Dealer Price</th>
                                <th>Reject Reason</th>
                                <th>Rejected By</th>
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

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#rejectTable')) {
        $('#rejectTable').DataTable().destroy();
    }

    const table = $('#rejectTable').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        ajax: { url: "{{ route('stock-reject-report.data') }}" },
        columns: [
            { data: null, searchable: false, render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },
            { data: null, searchable: false, className: 'text-center action-table-data',
              render: (data, type, row) => `
                <div class="edit-delete-action">
                    <a href="/vehicle-stock-transfer/view/${row.encrypted_id}" class="btn btn-sm border me-2 fs-14" title="View Transfer">
                        <i class="ti ti-eye"></i>
                    </a>
                </div>`
            },
            { data: 'stockTransferCode' },
            { data: 'transferDate' },
            { data: 'rejectDate' },
            { data: 'fromBranchName' },
            { data: 'toBranchName' },
            { data: 'toBranchCode' },
            { data: 'accountName' },
            { data: 'mobileNo' },
            { data: 'itemName' },
            { data: 'modelName' },
            { data: 'variantName' },
            { data: 'colourName' },
            { data: 'chassisNo' },
            { data: 'batteryNo' },
            { data: 'motorNo' },
            { data: 'dealerPrice', className: 'text-end' },
            { data: 'rejectReason', render: d => '<div style="min-width:220px;white-space:normal;">' + $('<div>').text(d || '-').html() + '</div>' },
            { data: 'rejectedByName' },
        ],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 70, 100],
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

    $('#refreshBtn').on('click', function () { table.ajax.reload(null, false); });
});
</script>
@endpush