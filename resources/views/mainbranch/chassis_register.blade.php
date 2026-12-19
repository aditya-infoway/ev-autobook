@extends('mainbranch.layouts.app')
@section('title', 'Chassis Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Chassis Register</div>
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
                                <th>Chassis No</th>
                                <th>Status</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Bill No</th>
                                <th>Purchase Bill No</th>
                                <th>Q. No</th>
                                <th>Booking No</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th class="text-center">Action</th>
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
            url: "{{ route('main-branch.chassis-register.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'chassisNo', name: 'chassisNo' },
            {
                data: null,
                name: 'inWardStatus',
                className: 'text-center',
                render: function(data, type, row) {

                    let text = '';
                    let badge = '';

                    if (row.isBooked == 1 && row.requestStatus == 1) {
                        text = 'Alloted';
                        badge = 'bg-success';
                    }
                    else if (row.isBooked == 1 && row.requestStatus == 0) {
                        text = 'Requested';
                        badge = 'bg-warning';
                    }
                    else if (row.inWardStatus == 1) {
                        text = 'Present';
                        badge = 'bg-secondary';
                    }
                    else {
                        text = 'Transit';
                        badge = 'bg-danger';
                    }

                    return `<span class="badge ${badge}">${text}</span>`;
                }
            },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'billNo', name: 'billNo' },
            { data: 'purchaseBillNo', name: 'purchaseBillNo' },
            { data: 'quotationNo', name: 'quotationNo' },
            { data: 'bookingNo', name: 'bookingNo' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'cityName', name: 'cityName' },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: function (d, t, row) {
                    const url = "{{ route('stock.history', ':id') }}".replace(':id', row.encrypted_id);
                    return `<a href="${url}" class="btn btn-sm btn-outline-primary" title="Stock History">
                                <i class="ti ti-eye"></i>
                            </a>`;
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