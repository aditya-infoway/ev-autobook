@extends('employee.layouts.app')
@section('title', 'Vehicle Stock Approval')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Vehicle Stock Approval</div>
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
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="modal-body">
                    <ul class="nav nav-tabs justify-content-center mt-2" id="myTab" role="tablist">
                        <li class="nav-item mb-2" role="presentation">
                            <button class="nav-link active" id="pending-tab" data-bs-toggle="tab"
                                type="button" role="tab" aria-selected="true">Pending</button>
                        </li>
                        <li class="nav-item mb-2" role="presentation">
                            <button class="nav-link" id="approved-tab" data-bs-toggle="tab"
                                type="button" role="tab" aria-selected="false">Approved</button>
                        </li>
                    </ul>
                </div>
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="stockTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Stock Transfer ID</th>
                                <th>Date</th>
                                <th>From Branch</th>
                                <th>From Branch Code</th>
                                <th>To Branch</th>
                                <th>To Branch Code</th>
                                <th>Owner Name</th>
                                <th>Mobile No</th>
                                <th id="qtyTh">Pending Qty</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Created Date & Time</th>
                                <th>Verify By</th>
                                <th>Verify Type</th>
                                <th>Verify Date & Time</th>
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
$(function(){

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#stockTable')) {
        $('#stockTable').DataTable().destroy();
    }

    let currentTab = 'Pending';
    const VERIFY_COLS = [14, 15, 16];

    const table = $('#stockTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesmanager.vehicle-stock-approval.data') }}",
            data: function (d) { d.filterType = currentTab; }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    const q   = currentTab === 'Approved' ? '?tab=approved' : '';
                    return `
                    <div class="edit-delete-action">
                        <a href="/employee/sales-manager/vehicle-stock-approval/view/${enc}${q}" class="btn btn-sm border me-2 fs-14" title="View Details">
                            <i class="ti ti-eye"></i>
                        </a>
                    </div>`;
                }
            },
            { data: 'stockTransferCode', name: 'stockTransferCode' },
            { data: 'date', name: 'date' },
            { data: 'fromBranchName', name: 'fromBranchName' },
            { data: 'fromBranchCode', name: 'fromBranchCode' },
            { data: 'toBranchName', name: 'toBranchName' },
            { data: 'toBranchCode', name: 'toBranchCode' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
            { data: 'created', name: 'created' },
            { data: 'verifyByName', name: 'verifyByName', orderable:false },
            { data: 'verifyType',   name: 'verifyType',   orderable:false },
            { data: 'verifyTime',   name: 'verifyTime',   orderable:false },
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

    // Pending tab default: Verify columns hide
    table.columns(VERIFY_COLS).visible(false, false);

    $('#myTab button').on('shown.bs.tab', function (e) {
        currentTab = ($(e.target).attr('id') === 'approved-tab') ? 'Approved' : 'Pending';
        const isApproved = currentTab === 'Approved';

        table.columns(VERIFY_COLS).visible(isApproved, false);
        $('#qtyTh').text(isApproved ? 'Approved Qty' : 'Pending Qty');
        table.ajax.reload(null, false);
    });

    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });
});
</script>
@endpush