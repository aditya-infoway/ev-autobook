@extends('employee.layouts.app')
@section('title', 'B2B Report')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">B2B Report</div>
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
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="stockTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Transfer ID</th>
                                <th>Chassis No</th>
                                <th>Sub Dealer Price</th>
                                <th>Sales Price</th>
                                <th>Commission</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>Invoice Date</th>
                                <th>Invoice No</th>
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

    let branchId = '{{ $branchId }}';

    // DataTable (shows categoryName returned by server)
    const table = $('#stockTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesexecutive.b2b-report-details.data') }}",
            data: function (d) {
                d.branchId = branchId;   // 👈 send to backend
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'stockTransferCode', name: 'stockTransferCode' },
            {
                data: 'chassisNo', name: 'chassisNo',
                render: function(data) {
                    if (!data || data === '-') {
                        return '<span class="badge badge-soft-success">-</span>';
                    }
                    return '<span class="badge badge-soft-success">' + data + '</span>';
                }
            },
            { data: 'dealerPrice', name: 'dealerPrice' },
            { data: 'salesPrice', name: 'salesPrice' },
            { data: 'commission', name: 'commission' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'invoiceDate', name: 'invoiceDate' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            {
                data: 'status', name: 'status', orderable: false, searchable: false,
                render: function(data) {
                    if (data === 'Sales') {
                        return '<span class="badge badge-soft-success">Sales</span>';
                    }
                    return '<span class="badge badge-soft-warning">Pending</span>';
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