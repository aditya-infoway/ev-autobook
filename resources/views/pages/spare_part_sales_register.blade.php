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
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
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
                <a href="{{ route('spare-part.sales-entry-pos') }}" class="btn btn-primary d-inline-flex align-items-center">
                    <i class="ti ti-circle-plus me-1"></i> Add POS
                </a>
                <a href="{{ route('spare-part.sales-entry') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Sales</a>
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
                                <th>Sales Date</th>
                                <th>Sale Type</th>
                                <th>Terms</th>
                                <th>Supplier Name</th>
                                <th>Invoice No.</th>
                                <th>Total Quantity</th>
                                <th>Total Amount</th>
                                <th>Other Charge</th>
                                <th>Discount</th>
                                <th>CGST Amount</th>
                                <th>SGST Amount</th>
                                <th>IGST Amount</th>
                                <th>Grand Total</th>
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

<!-- View Sales Detail Modal -->
<div class="modal fade" id="viewSalesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-theme text-white">
                <h5 class="modal-title fw-bold"><i class="ti ti-file-invoice me-2"></i>Sales Bill Detail</h5>
                <button type="button" class="btn text-white p-0" data-bs-dismiss="modal" aria-label="Close"
                    style="font-size: 1.3rem;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="viewSalesModalBody">
                <div class="text-center text-muted py-5">
                    <div class="spinner-border text-primary" role="status"></div>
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
        ajax: "{{ route('spare-part.sales-register.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div class="edit-delete-action">
                            <button class="btn btn-sm border me-2 fs-14 btn-view-sales" aria-label="View"
                                data-id="${enc}">
                                <i class="ti ti-eye"></i>
                            </button>
                            <a class="p-2 me-2" href="/spare-part/sales-register/print/${enc}" target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                        </div>`;
                }
            },
            { data: 'date', name: 'date' },
            { data: 'saleType', name: 'saleType' },
            { data: 'terms', name: 'terms' },
            { data: 'accountName', name: 'accountName' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'totalValue', name: 'totalValue' },
            { data: 'freightInsuranceOther', name: 'freightInsuranceOther' },
            { data: 'discount', name: 'discount' },
            { data: 'cgstAmount', name: 'cgstAmount' },
            { data: 'sgstAmount', name: 'sgstAmount' },
            { data: 'igstAmount', name: 'igstAmount' },
            { data: 'groundTotal', name: 'groundTotal' },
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

    // ─────────────────────────────────────────────────────────────────────
    // VIEW SALES DETAIL MODAL
    // ─────────────────────────────────────────────────────────────────────
    $(document).on('click', '.btn-view-sales', function () {
        const encId = $(this).data('id');

        $('#viewSalesModalBody').html(`
            <div class="text-center text-muted py-5">
                <div class="spinner-border text-primary" role="status"></div>
            </div>
        `);
        $('#viewSalesModal').modal('show');

        $.ajax({
            url: "{{ url('spare-part/sales-entry/view') }}/" + encId,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    $('#viewSalesModalBody').html('<div class="text-center text-danger py-5">Record not found.</div>');
                    return;
                }
                renderSalesDetail(res.sales, res.items);
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.error || 'Failed to load details.';
                $('#viewSalesModalBody').html(`<div class="text-center text-danger py-5">${msg}</div>`);
            }
        });
    });

    function renderSalesDetail(sales, items) {
        const fmt = n => '₹ ' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 });

        let itemRows = '';
        let totalQty = 0;

        items.forEach(function (it, idx) {
            totalQty += parseFloat(it.quantity) || 0;
            itemRows += `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${it.itemName ?? '-'}</td>
                    <td>${it.codeNo ?? '-'}</td>
                    <td>${it.HSNCode ?? '-'}</td>
                    <td>${it.unit ?? '-'}</td>
                    <td>${it.itemType}</td>
                    <td class="text-center">${it.quantity}</td>
                    <td class="text-end">${fmt(it.salesPrice)}</td>
                    <td class="text-center">${it.gstPercent}%</td>
                    <td class="text-end">${fmt(it.otherChargesAmount)}</td>
                    <td class="text-end">${fmt(it.discountAmount)}</td>
                    <td class="text-end">${fmt(it.gstAmount)}</td>
                    <td class="text-end fw-bold">${fmt(it.finalNetAmount)}</td>
                </tr>`;
        });

        if (!items.length) {
            itemRows = `<tr><td colspan="13" class="text-center text-muted">No items found</td></tr>`;
        }

        const html = `
            <div class="row mb-3">
                <div class="col-md-3"><strong>Invoice No:</strong> ${sales.invoiceNo ?? '-'}</div>
                <div class="col-md-3"><strong>Date:</strong> ${sales.date ?? '-'}</div>
                <div class="col-md-3"><strong>Terms:</strong> ${sales.terms ?? '-'}</div>
                <div class="col-md-3"><strong>Due Date:</strong> ${sales.dueDate ?? '-'}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><strong>Party Name:</strong> ${sales.accountName ?? '-'}</div>
                <div class="col-md-6"><strong>Mobile:</strong> ${sales.mobileNo ?? '-'}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12"><strong>Narration:</strong> ${sales.narration ?? '-'}</div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Item Name</th>
                            <th>Item Code</th>
                            <th>HSN Code</th>
                            <th>Unit</th>
                            <th>Item Type</th>
                            <th>Qty</th>
                            <th>Rate</th>
                            <th>GST %</th>
                            <th>Other Charge</th>
                            <th>Discount</th>
                            <th>GST Amt</th>
                            <th>Net Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemRows}
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold bg-light">
                            <td colspan="6" class="text-end">Total Qty:</td>
                            <td class="text-center">${totalQty}</td>
                            <td colspan="6"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="row mt-4">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                        <tr><td class="fw-bold">Total Value</td><td class="text-end">${fmt(sales.totalValue)}</td></tr>
                        <tr><td class="fw-bold">Other Charge</td><td class="text-end">${fmt(sales.freightInsuranceOther)}</td></tr>
                        <tr><td class="fw-bold">Discount</td><td class="text-end text-danger">- ${fmt(sales.discount)}</td></tr>
                        <tr><td class="fw-bold">New Taxable Value</td><td class="text-end">${fmt(sales.newTaxbleValue)}</td></tr>
                        ${parseFloat(sales.cgstAmount) > 0 ? `
                        <tr><td class="fw-bold">CGST Amount</td><td class="text-end">${fmt(sales.cgstAmount)}</td></tr>
                        <tr><td class="fw-bold">SGST Amount</td><td class="text-end">${fmt(sales.sgstAmount)}</td></tr>
                        ` : ''}
                        ${parseFloat(sales.igstAmount) > 0 ? `
                        <tr><td class="fw-bold">IGST Amount</td><td class="text-end">${fmt(sales.igstAmount)}</td></tr>
                        ` : ''}
                        <tr class="border-top">
                            <td class="fw-bold"><h5 class="tx-theme mb-0">Grand Total</h5></td>
                            <td class="text-end"><h5 class="tx-theme mb-0">${fmt(sales.groundTotal)}</h5></td>
                        </tr>
                    </table>
                </div>
            </div>
        `;

        $('#viewSalesModalBody').html(html);
    }

    }); // end ready
</script>
@endpush