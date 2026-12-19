@extends('branch.layouts.app')
@section('title', 'Item')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Item</div>
                </div>
            </div>
            <ul class="table-top-head">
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
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="itemTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Item</th>
                                <th>Code No</th>
                                <th>Short Name</th>
                                <th>HSN Code</th>
                                <th>List of Group</th>
                                <th>Unit</th>
                                <th>With Battery</th>
                                <th>Model Type</th>
                                <th>Vehicle Type</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- /product list -->
    </div>

</div>

<div class="modal fade" id="vehicleModal" tabindex="-1" aria-labelledby="vehicleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold" id="vehicleModalLabel">
                        <i class="fas fa-car me-2"></i> Purchase Price Update History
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
                        <table class="table table-bordered table-hover align-middle text-center mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Old Price</th>
                                    <th>New Price</th>
                                    <th>Difference</th>
                                    <th>Bill No</th>
                                    <th>Created By</th>
                                    <th>Created Type</th>
                                    <th>Updated Date & Time</th>
                                </tr>
                            </thead>
                            <tbody id="itemTableBody">
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(function() {

        // CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#itemTable')) {
            $('#itemTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#itemTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('branch.create-item.data') }}",
            columns: [{
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-center action-table-data',
                    render: (data, type, row) => {
                        const enc = row.encrypted_id;
                        return `
                            <div class="edit-delete-action">
                                <a class="p-2 view-history-btn" href="#" data-id="${enc}">
                                    <i data-feather="eye"></i>
                                </a>
                            </div>`;
                    }
                },
                {
                    data: 'itemName',
                    name: 'itemName'
                },
                {
                    data: 'codeNo',
                    name: 'codeNo'
                },
                {
                    data: 'shortName',
                    name: 'shortName'
                },
                {
                    data: 'HSNCode',
                    name: 'HSNCode'
                },
                {
                    data: 'groupName',
                    name: 'groupName'
                },
                {
                    data: 'unit',
                    name: 'unit'
                },
                {
                    data: 'withBattery',
                    name: 'withBattery'
                },
                {
                    data: 'modelType',
                    name: 'modelType'
                },
                {
                    data: 'vehicleType',
                    name: 'vehicleType'
                },
                {
                    data: 'modelName',
                    name: 'modelName'
                },
                {
                    data: 'variantName',
                    name: 'variantName'
                },
                {
                    data: 'colourName',
                    name: 'colourName'
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'text-center',
                    render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>`
                },
            ],
            order: [
                [0, 'desc']
            ],
            pageLength: 15,
            lengthMenu: [15,30,50,70,100],
            language: {
                processing: '<div class="spinner-border text-primary" role="status"></div>',
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                lengthMenu: "Row Per Page _MENU_",
                paginate: {
                    next: '<i class="ti ti-chevron-right"></i>',
                    previous: '<i class="ti ti-chevron-left"></i>'
                }
            },
            drawCallback: function() {
                if (typeof feather !== 'undefined') feather.replace();
            }
        });

        // refresh
        $('#refreshBtn').on('click', function() {
            table.ajax.reload(null, false);
        });

        $('#itemTable').on('click', '.view-history-btn', function(e) {
            const enc = $(this).data('id');
             $.ajax({
                url: "{{ route('branch.vehicle-item-price-history') }}",
                type: 'POST',
                data: {
                    id: enc,
                },
                success: function (items) {

                    let html = '';

                    if (items.length === 0) {
                        html = `
                            <tr>
                                <td colspan="7" class="text-center text-muted">No history found</td>
                            </tr>
                        `;
                    } else {
                        $.each(items, function (index, item) {
                            html += `
                                <tr>
                                    <td>${item.oldPurchasePrice}</td>
                                    <td>${item.newPurchasePrice}</td>
                                    <td>${(parseFloat(item.newPurchasePrice) - parseFloat(item.oldPurchasePrice)).toFixed(2)}</td>
                                    <td>${item.billNo}</td>
                                    <td>${item.createdByName}</td>
                                    <td>${item.createdType}</td>
                                    <td>${item.created}</td>
                                </tr>
                            `;
                        });
                    }

                    $('#itemTableBody').html(html);

                    // Show modal
                    $('#vehicleModal').modal('show');
                }
            });
        });

    }); // end ready
</script>
@endpush