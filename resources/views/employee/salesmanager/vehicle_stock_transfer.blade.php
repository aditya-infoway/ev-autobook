@extends('employee.layouts.app')
@section('title', 'Vehicle Stock Transfer')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Vehicle Stock Transfer</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="stock-register-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.salesmanager.vehicle-stock-transfer-entry') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Sock Transfer</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="stockTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Stock Transfer ID</th>
                                <th>Stock Transfer Date</th>
                                <th>Entry Date</th>
                                <th>From Branch</th>
                                <th>From Branch Code</th>
                                <th>To Branch</th>
                                <th>To Branch Code</th>
                                <th>Owner Name</th>
                                <th>Mobile No</th>
                                <th>Qty</th>
                                <th>Total Amount</th>
                                <th>GST Amount</th>
                                <th>Ground Total</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#stockTable')) {
        $('#stockTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#stockTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesmanager.vehicle-stock-transfer.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
 
                  return `
                    <div class="edit-delete-action">
                        <a href="/employee/sales-manager/vehicle-stock-transfer/view/${enc}" class="btn btn-sm border me-2 fs-14" title="View Details">
                            <i class="ti ti-eye"></i>
                        </a>

                        ${row.isLocked
                        ? `<button class="btn btn-sm border me-2 fs-14" disabled title="All items verified - edit not allowed">
                            <i data-feather="edit"></i>
                        </button>`
                        : `<a href="/employee/sales-manager/vehicle-stock-transfer/edit/${enc}" class="btn btn-sm border me-2 fs-14" title="Edit">
                            <i data-feather="edit"></i>
                        </a>`}

                        <a href="/employee/vehicle-stock-transfer/print/${enc}" target="_blank" class="btn btn-sm border me-2 fs-14" title="Print">
                            <i class="ti ti-printer"></i>
                        </a>
                    </div>`;
              }
            },
            { data: 'stockTransferCode', name: 'stockTransferCode' },
            { data: 'date', name: 'date' },
            { data: 'entryDate', name: 'entryDate' },
            { data: 'fromBranchName', name: 'fromBranchName' },
            { data: 'fromBranchCode', name: 'fromBranchCode' },
            { data: 'toBranchName', name: 'toBranchName' },
            { data: 'toBranchCode', name: 'toBranchCode' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'totalValue', name: 'totalValue' },
            { data: 'gstAmount', name: 'gstAmount' },
            { data: 'groundTotal', name: 'groundTotal' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
            {
                data: 'status',
                name: 'status',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data) {
                    if (data === 'Complete') return '<span class="badge bg-success">Complete</span>';
                    if (data === 'Rejected') return '<span class="badge bg-danger">Rejected</span>';
                    return '<span class="badge bg-warning text-dark">Pending</span>';
                }
            },
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

}); // end ready
</script>
@endpush