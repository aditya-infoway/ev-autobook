@extends('layouts.app')
@section('title', 'Sales Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Sales Register</div>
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

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="salesRegisterTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Sales Date</th>
                                <th>Invoice Date</th>
                                <th>Sales From</th>
                                <th>Terms</th>
                                <th>Customer Name</th>
                                <th>Invoice No.</th>
                                <th>Total Quantity</th>
                                <th>Total Amount</th>
                                <th>Freight + Insurance + Other</th>
                                <th>CGST Amount</th>
                                <th>SGST Amount</th>
                                <th>IGST Amount</th>
                                <th>Grand Total</th>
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
$(function () {

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#salesRegisterTable')) {
        $('#salesRegisterTable').DataTable().destroy();
    }

    // source ke hisaab se print URL
    const printUrl = {
        'Vehicle Sales':    id => `/invoice-print/${id}`,
        'Direct Sales':     id => `/direct-sales/print/${id}`,
        'Spare Part Sales': id => `/spare-part/sales-register/print/${id}`
    };

    const badgeClass = {
        'Vehicle Sales':    'bg-info',
        'Direct Sales':     'bg-primary',
        'Spare Part Sales': 'bg-secondary'
    };

    const table = $('#salesRegisterTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('sales-register.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false,
              render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },

            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const url = printUrl[row.source](row.encrypted_id);
                  return `
                    <div class="edit-delete-action">
                        <a class="p-2 me-2" href="${url}" target="_blank">
                            <i class="fas fa-print"></i>
                        </a>
                    </div>`;
              }
            },

            { data: 'date', name: 'date' },
            { data: 'invoiceDate', name: 'invoiceDate' },
            { data: 'source', name: 'source',
              render: d => `<span class="badge ${badgeClass[d] || 'bg-secondary'}">${d}</span>` },
            { data: 'terms', name: 'terms' },
            { data: 'accountName', name: 'accountName' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'totalValue', name: 'totalValue' },
            { data: 'freightInsuranceOther', name: 'freightInsuranceOther' },
            { data: 'cgstAmount', name: 'cgstAmount' },
            { data: 'sgstAmount', name: 'sgstAmount' },
            { data: 'igstAmount', name: 'igstAmount' },
            { data: 'groundTotal', name: 'groundTotal' },
        ],
        order: [[7, 'asc']],           // default: Invoice No. (001, 002, 003 ...)
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    $('#refreshBtn').on('click', function () { table.ajax.reload(null, false); });

});
</script>
@endpush