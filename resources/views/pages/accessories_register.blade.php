@extends('layouts.app')
@section('title', 'Accessories Sales Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Accessories Sales Register</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="assets/img/icons/pdf.svg" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="assets/img/icons/excel.svg" alt="img"></a>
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
                    <table class="table datatable table-bordered" id="accessoriesTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>VSL No</th>
                                <th>VSL Date</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Total Profit</th>
                                <th>Invoice No</th>
                                <th>Invoice Date</th>
                                <th class="no-sort text-center">Action</th>
                                <th class="no-sort text-center">Invoice</th>
                                <th>Created By</th>
                                <th>Created Type</th>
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

<div class="modal fade" id="view-accessories">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Acessories</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addServiceForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="card-body p-0 purchase-entry">

                        <div class="table-responsive custom-table-container">
                            <table class="table table-bordered align-middle mb-0 custom-table">
                                <thead class="custom-thead">
                                    <tr>
                                        <th>Item</th>
                                        <th>Item Code</th>
                                        <th>HSN Code</th>
                                        <th>Tax</th>
                                        <th>Sales Price</th>
                                        <th>Purchase Price</th>
                                        <th>Profit</th>
                                        <th>Purchase Date</th>
                                    </tr>
                                </thead>

                                <tbody id="accessoriesList">
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </form>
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
    if ($.fn.DataTable.isDataTable('#accessoriesTable')) {
        $('#accessoriesTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#accessoriesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('accessories-register.date') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'accessoriesVSLNo', name: 'accessoriesVSLNo' },
            { data: 'accessoriesVSLDate', name: 'accessoriesVSLDate' },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'chassisNo', name: 'chassisNo' },
            {
                data: 'totalProfit',
                name: 'totalProfit',
                className: 'text-end',
                render: function (data) {
                    const profit = parseFloat(data || 0);
                    return `<span class="${profit < 0 ? 'text-danger' : 'text-success'}">
                        ₹ ${profit.toFixed(2)}
                    </span>`;
                }
            },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'invoiceDate', name: 'invoiceDate' },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encryptedId;
                  return `
                    <div class="view-details-action">
                        <a class="p-2 me-2 view-accessories-btn"
                            href="javascript:void(0);"
                            data-id="${row.encryptedId}">
                            <i data-feather="eye" class="feather-eye"></i>
                        </a>
                    </div>`;
              }
            },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encryptedId;
                  return `
                    <div class="view-details-action">
                        <a class="p-2 me-2"
                            href="/accessories-invoice-print/${enc}" target="_blank">
                            <i class="fas fa-print"></i>
                        </a>
                    </div>`;
              }
            },
            { data: 'createdByName', name: 'createdByName' },
            { data: 'createdType', name: 'createdType' },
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

    // View Accessories
    $(document).on('click', '.view-accessories-btn', function () {

        let encryptedId = $(this).data('id');

        $('#accessoriesList').html(`
            <tr>
                <td colspan="8" class="text-center">
                    <div class="spinner-border text-primary"></div>
                </td>
            </tr>
        `);

        $.ajax({
            url: "{{ route('accessories-allot.view') }}",
            type: "POST",
            data: { id: encryptedId },
            success: function (res) {

                if (!res.data || res.data.length === 0) {
                    $('#accessoriesList').html(`
                        <tr>
                            <td colspan="8" class="text-center text-danger">
                                No accessories found
                            </td>
                        </tr>
                    `);
                    return;
                }

                let html = '';
                $.each(res.data, function (i, item) {

                    const salesPrice    = parseFloat(item.salesPrice) || 0;
                    const purchasePrice = parseFloat(item.purchesePrice) || 0;
                    const profit        = salesPrice - purchasePrice;

                    html += `
                        <tr>
                            <td>${item.itemName}</td>
                            <td>${item.codeNo}</td>
                            <td>${item.HSNCode}</td>
                            <td>${item.taxSlab}%</td>
                            <td>${parseFloat(item.salesPrice).toFixed(2)}</td>
                            <td>${parseFloat(item.purchesePrice).toFixed(2)}</td>
                            <td class="${profit < 0 ? 'text-danger' : 'text-success'}">
                                ${profit.toFixed(2)}
                            </td>
                            <td>${formatDate(item.purchaseDate)}</td>
                        </tr>
                    `;
                });

                $('#accessoriesList').html(html);
                $('#view-accessories').modal('show');
            },
            error: function () {
                alert('Failed to load accessories');
            }
        });
    });

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        const day   = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year  = d.getFullYear();
        return `${day}-${month}-${year}`;
    }


}); // end ready
</script>
@endpush
