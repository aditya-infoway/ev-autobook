@extends('branch.layouts.app')
@section('title', 'Vehicle Stock Verify')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Vehicle Stock Verify</div>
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
                                <th>Action</th>
                                <th>Stock Transfer ID</th>
                                <th>Stock Transfer Date</th>
                                <th>Entry Date</th>
                                <th>From Branch</th>
                                <th>To Branch</th>
                                <th>Qty</th>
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
            url: "{{ route('branch.vehicle-stock-verify.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                  const enc = row.encrypted_id;

                  return `
                    <div class="edit-delete-action">
                        <button class="btn btn-sm border me-2 fs-14" aria-label="Download"
                            onclick="window.location.href='/branch/vehicle-stock-verify-item/${enc}'">
                            <i class="ti ti-arrow-down"></i>
                        </button>
                    </div>`;
              }
            },
            { data: 'stockTransferCode', name: 'stockTransferCode' },
            { data: 'date', name: 'date' },
            { data: 'entryDate', name: 'entryDate' },
            { data: 'fromBranchName', name: 'fromBranchName' },
            { data: 'toBranchName', name: 'toBranchName' },
            { data: 'qtyTotal', name: 'qtyTotal' },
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

    $(document).on('click', '.viewItemsBtn', function () {
        let id = $(this).data('id');

        $.ajax({
            url: "/vehicle-stock-transfer/items/" + id,
            type: "GET",
            success: function (res) {

                let html = '';

                if (res.data.length > 0) {
                    res.data.forEach(item => {
                        html += `
                            <tr>
                                <td>${item.itemName}</td>
                                <td>${item.modelName}</td>
                                <td>${item.variantName}</td>
                                <td>${item.colourName}</td>
                                <td>${item.chassisNo}</td>
                                <td>${item.batteryNo}</td>
                            </tr>
                        `;
                    });
                } else {
                    html = `<tr><td colspan="6" class="text-center">No Data</td></tr>`;
                }

                $('#itemsTableBody').html(html);

                $('#viewItemsModal').modal('show');
            }
        });
    });


    }); // end ready
</script>
@endpush