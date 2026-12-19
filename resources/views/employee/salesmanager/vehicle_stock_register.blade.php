@extends('employee.layouts.app')
@section('title', 'Vehicle Stock Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Vehicle Stock Register</div>
                </div>
            </div>
            <div class="module-toggle me-2">
                <input type="radio" id="mod_all" name="status" value="all" checked>
                <input type="radio" id="mod_sales" name="status" value="Transit">
                <input type="radio" id="mod_workshop" name="status" value="Present">

                <div class="toggle-bg"></div>

                <label for="mod_all">All</label>
                <label for="mod_sales">Transit</label>
                <label for="mod_workshop">Present</label>
            </div>
            <div class="me-2" style="min-width:220px;">
                <select id="branchFilter" class="form-select">
                    <option value="all">All Branches</option>
                    @if($hasMainStock)
                        <option value="main">{{ $mainBranchName }}</option>
                    @endif
                    @foreach($branchList as $b)
                        <option value="{{ $b->id }}">{{ $b->branchName }}</option>
                    @endforeach
                </select>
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
                                <!-- <th>Stock (On / Off)</th> -->
                                <th>Status</th>
                                <th>Inword Location</th>
                                <th>Current Location</th>
                                <th>Bill No</th>
                                <th>Supplier Name</th>
                                <th>Item Name</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Fuel Type</th>
                                <th>Vehicle Sr No</th>
                                <th>MFG Batch Date</th>
                                <th>Chassis Number</th>
                                <th>Battery Number</th>
                                <th>Key Number</th>
                                <th>Motor No</th>
                                <th>Charger No</th>
                                <th>Batch No</th>
                                <th>GRN Record Date</th>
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

    let status = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#stockTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesmanager.vehicle-stock-register.data') }}",
            data: function (d) {
                d.status = status;
                d.branchId = $('#branchFilter').val();
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            // {
            //     data: 'stockActive',
            //     name: 'stockActive',
            //     orderable: false,
            //     searchable: false,
            //     render: function (data, type, row) {

            //     if (row.inWardStatus != 1 && row.inWardStatus !== "1") {
            //         return '';
            //     }

            //         let checked = data == 1 || data === "1" ? 'checked' : '';
            //         return `<div class="form-check form-switch">
            //                     <input class="form-check-input updateStockActive" type="checkbox"  data-id="${row.encrypted_id}" ${checked}>
            //                 </div>`;
            //     }
            // },
            {
                data: 'inWardStatus',
                name: 'inWardStatus',
                className: 'text-center',
                render: function (data, type, row) {
                    if (data == 1) {
                        return '<span class="badge bg-success">Present</span>';
                    }

                    // inWardStatus = 0 (Transit)
                    if (parseInt(row.branchId) > 0) {
                        return '<span class="badge bg-info">Transit to Branch</span>';
                    }

                    return '<span class="badge bg-danger">Transit</span>';
                }
            },
            { data: 'branchName', name: 'branchName' },
            { data: 'currentBranchName', name: 'currentBranchName', className:'text-center', render: d => `<span class="badge ${d == 'In Transit' ? 'bg-danger' : 'bg-success'}">${d}</span>` },
            { data: 'billNo', name: 'billNo' },
            { data: 'accountName', name: 'accountName' },
            { data: 'itemName', name: 'itemName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'typeofFuel', name: 'typeofFuel' },
            { data: 'vehicleSrNo', name: 'vehicleSrNo' },
            { data: 'mfgBatchDate', name: 'mfgBatchDate' },
            { data: 'chassisNo', name: 'chassisNo' },
            { data: 'batteryNo', name: 'batteryNo' },
            { data: 'keyNo', name: 'keyNo' },
            { data: 'motorNo', name: 'motorNo' },
            { data: 'chargerNo', name: 'chargerNo' },
            { data: 'batchNumber', name: 'batchNumber' },
            { data: 'grnRecordDate', name: 'grnRecordDate' },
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

    $('#branchFilter').on('change', function () {
        table.ajax.reload();
    });

    /* TOGGLE CHANGE */
    $('input[name="status"]').on('change', function () {
        status = this.value;
        table.ajax.reload();   // 👈 reload datatable
    });

    $(document).on("change", ".updateStockActive", function () {
        let id = $(this).data("id");
        let statusValue = $(this).is(":checked") ? 1 : 0;

        $.ajax({
            url: "/vehicle-stock/update-status/" + id,
            method: "POST",
            data: {
                stockActive: statusValue,
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            success: function(res) {
                toastr.success("Stock status updated");
            },
            error: function() {
                toastr.error("Failed to update");
            }
        });
    });


    }); // end ready
</script>
@endpush