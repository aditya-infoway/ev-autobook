@extends('employee.layouts.app')
@section('title', 'GRN Report')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">GRN Report</div>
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
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="purchaseTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Purchase Date</th>
                                <th>Type</th>
                                <th>Purchase Order No</th>
                                <th>Terms</th>
                                <th>Supplier Name</th>
                                <th>Bill No.</th>
                                <th>Purchase Bill No.</th>
                                <th>Location</th>
                                <th>Total Quantity</th>
                                <th>Total Amount</th>
                                <th>Freight + Insurance + Other</th>
                                <th>CGST Amount</th>
                                <th>SGST Amount</th>
                                <th>IGST Amount</th>
                                <th>Grand Total</th>
                                <th>Transport Name</th>
                                <th>Mobile No</th>
                                <th>Vehical No</th>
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
    if ($.fn.DataTable.isDataTable('#purchaseTable')) {
        $('#purchaseTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#purchaseTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employee.vehicleincharge.grn-report.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  // Edit allowed ONLY if any purchasedetail is Pending
                  const showInWord = row.billStatus === 'Bill Verify';

                  return `
                    <div class="edit-delete-action">

                        ${
                            showInWord
                            ? `<button class="btn btn-sm border me-2 fs-14" aria-label="Download"
                                onclick="window.location.href='/employee/vehicle-incharge/vehicle-purchase-item/${enc}'">
                                <i class="ti ti-arrow-down"></i>
                            </button>`
                            : ''
                        }

                    </div>`;
              }
            },
            { data: 'date', name: 'date' },
            { data: 'type', name: 'type' },
            { data: 'orderNo', name: 'orderNo' },
            { data: 'terms', name: 'terms' },
            { data: 'accountName', name: 'accountName' },
            { data: 'billNo', name: 'billNo' },
            { data: 'purchaseBillNo', name: 'purchaseBillNo' },
            { data: 'branchName', name: 'branchName' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'totalValue', name: 'totalValue' },
            { data: 'freightInsuranceOther', name: 'freightInsuranceOther' },
            { data: 'cgstAmount', name: 'cgstAmount' },
            { data: 'sgstAmount', name: 'sgstAmount' },
            { data: 'igstAmount', name: 'igstAmount' },
            { data: 'groundTotal', name: 'groundTotal' },
            { data: 'transportName', name: 'transportName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'vehicalNo', name: 'vehicalNo' },
            { data: 'status', name: 'status', className:'text-center', render: d => `<span class="badge ${d === 'Success' ? 'bg-success' : 'bg-warning'}">${d}</span>` },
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