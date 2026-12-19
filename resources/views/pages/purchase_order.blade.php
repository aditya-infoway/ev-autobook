@extends('layouts.app')
@section('title', 'Purchase Order')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Purchase Order</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="assets/img/icons/pdf.svg" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="assets/img/icons/excel.svg" alt="img">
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

        </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="purchaseTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Qty</th>
                                <th>Action</th>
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
@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });



    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#purchaseTable')) {
        $('#purchaseTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#purchaseTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('purchase-order.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "qty" },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    return `
                        <div class="edit-delete-action">
                            <a class="p-2 me-2" href="/purchase-order-details/${row.encryptedColourId}/${row.qty}">
                                <i data-feather="eye" class="feather-eye"></i>
                            </a>
                        </div>`;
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

</script>
@endpush
