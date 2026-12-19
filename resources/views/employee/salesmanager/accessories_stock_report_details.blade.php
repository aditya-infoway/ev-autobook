@extends('employee.layouts.app')
@section('title', 'Accessories Stock Report')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Accessories Stock Report</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.salesmanager.accessories-stock-report') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dynamicReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Item Name</th>
                                <th>Item Code</th>
                                <th>HSN</th>
                                <th>Unit</th>
                                <th>Group</th>
                                <th>Total Stock</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- /Product List -->
    </div>
</div>

<div class="modal fade" id="acessoriesModal" tabindex="-1" aria-labelledby="vehicleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold" id="vehicleModalLabel">
                        Accessories Stock Details
                    </h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 1.3rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <!-- Table with Scroll -->
                    <div class="table-responsive"
                        style="max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6;">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>InWord Date</th>
                                    <th>Type</th>
                                    <th>Tax</th>
                                    <th>P.Price</th>
                                    <th>S.Price</th>
                                    <th>Current S.Price</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody id="stockDetailsBody">
                                <tr>
                                    <td colspan="7" class="text-center">Loading...</td>
                                </tr>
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
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#dynamicReportTable')) {
        $('#dynamicReportTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#dynamicReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesmanager.accessories-stock-report-details.data') }}",
            type: "GET",
            data: {
                modelsId: "{{ $modelsId }}"
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "itemName" },
            { data: "codeNo" },
            { data: "HSNCode" },
            { data: "unit" },
            { data: "listofGroup" },
            { data: "totalStock" },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (data, type, row) => {
                    return `
                        <a href="javascript:void(0)"
                        class="p-2 me-2 view-stock"
                        data-item-id="${row.id}">
                            <i data-feather="eye"></i>
                        </a>
                    `;
                }
            }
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

    $(document).on('click', '.view-stock', function () {

        let accessoriesItemId = $(this).data('item-id');

        $('#stockDetailsBody').html(`
            <tr>
                <td colspan="7" class="text-center">
                    <div class="spinner-border text-primary"></div>
                </td>
            </tr>
        `);

       $.ajax({
            url: "{{ route('employee.salesmanager.accessories-stock-details.modal') }}",
            type: "GET",
            data: { accessoriesItemId: accessoriesItemId },
            success: function (res) {

                if (!res.data || res.data.length === 0) {

                    $('#stockDetailsBody').html(`
                        <tr>
                            <td colspan="7" class="text-center text-danger">
                                No stock data found
                            </td>
                        </tr>
                    `);

                    $('#acessoriesModal').modal('show'); // ✅ OPEN MODAL
                    return;
                }

                let rows = '';
                res.data.forEach(row => {
                    rows += `
                        <tr>
                            <td>${row.inwardDate}</td>
                            <td>${row.type}</td>
                            <td>${row.gstPercent}%</td>
                            <td>${row.purchesePrice}</td>
                            <td>${row.salesPrice}</td>
                            <td>${row.calculatedSalesPrice}</td>
                            <td>${row.currentStock}</td>
                        </tr>
                    `;
                });

                $('#stockDetailsBody').html(rows);
                $('#acessoriesModal').modal('show');
            },
            error: function () {
                alert('Failed to load stock details');
            }
        });
    });
</script>
@endpush
