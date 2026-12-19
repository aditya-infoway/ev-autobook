@extends('employee.layouts.app')
@section('title', 'Direct Sales')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Direct Sales</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="vehicle-purchase-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="vehicle-purchase-report">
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
            <div class="page-btn">
                <a href="{{ route('employee.salesmanager.direct-sales-entry') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Direct Sales</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="purchaseTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Date</th>
                                <th>Invoice Date</th>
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
    </div>

</div>
@endsection

@push('scripts')

<script>
$(function(){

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
        ajax: "{{ route('employee.salesmanager.direct-sales.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;

                    return `
                    <div class="edit-delete-action">
                        <a class="p-2 me-2" href="/employee/direct-sales/print/${enc}" target="_blank">
                            <i class="fas fa-print"></i>
                        </a>
                    </div>`;
                }
            },
            { data: 'date', name: 'date' },
            { data: 'invoiceDate', name: 'invoiceDate' },
            { data: 'terms', name: 'terms' },
            { data: 'accountName', name: 'accountName' },
            { data: 'billNo', name: 'billNo' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'totalValue', name: 'totalValue' },
            { data: 'freightInsuranceOther', name: 'freightInsuranceOther' },
            { data: 'cgstAmount', name: 'cgstAmount' },
            { data: 'sgstAmount', name: 'sgstAmount' },
            { data: 'igstAmount', name: 'igstAmount' },
            { data: 'groundTotal', name: 'groundTotal' },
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

    }); // end ready
</script>
@endpush