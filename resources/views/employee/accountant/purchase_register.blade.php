@extends('employee.layouts.app')
@section('title', 'Purchase Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Purchase Register</div>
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
                    <table class="table datatable table-bordered" id="purchaseRegisterTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Purchase Date</th>
                                <th>Purchase From</th>
                                <th>Type</th>
                                <th>Purchase Order No</th>
                                <th>Terms</th>
                                <th>Supplier Name</th>
                                <th>Bill No.</th>
                                <th>Purchase Bill No.</th>
                                <th>Purchase Bill</th>
                                <th>Location</th>
                                <th>Total Quantity</th>
                                <th>Total Amount</th>
                                <th>Freight + Insurance + Other</th>
                                <th>CGST Amount</th>
                                <th>SGST Amount</th>
                                <th>IGST Amount</th>
                                <th>Grand Total</th>
                                <th class="text-center">GST Portal Submission</th>
                                <th>Status</th>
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

    if ($.fn.DataTable.isDataTable('#purchaseRegisterTable')) {
        $('#purchaseRegisterTable').DataTable().destroy();
    }

    // source ke hisaab se URL
    const urls = {
        'Vehicle': {
            item: id => `/vehicle-purchase-item/${id}`,
            edit: id => `/vehicle-purchase-edit/${id}`,
            gst:  "{{ route('vehicle-purchase.gst-portal-update') }}"
        },
        'Spare Part': {
            item: id => `/spare-part-purchase-item/${id}`,
            edit: id => `/spare-part-purchase-edit/${id}`,
            gst:  "{{ route('spare-part-purchase.gst-portal-update') }}"
        }
    };

    const table = $('#purchaseRegisterTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employee.accountant.purchase-register.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false,
              render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },

            { data: 'date', name: 'date' },
            { data: 'source', name: 'source',
              render: d => `<span class="badge ${d === 'Vehicle' ? 'bg-info' : 'bg-secondary'}">${d}</span>` },
            { data: 'type', name: 'type' },
            { data: 'orderNo', name: 'orderNo' },
            { data: 'terms', name: 'terms' },
            { data: 'accountName', name: 'accountName' },
            { data: 'billNo', name: 'billNo' },
            { data: 'purchaseBillNo', name: 'purchaseBillNo' },
            {
                data: 'purchaseBillDocument', name: 'purchaseBillDocument',
                orderable:false, searchable:false, className:'text-center action-table-data',
                render: function (data) {
                    if (data) {
                        return `<div class="edit-delete-action">
                                    <a class="me-2 p-2" href="/${data}" target="_blank">
                                        <i data-feather="eye"></i>
                                    </a>
                                </div>`;
                    }
                    return '<span class="text-muted">No Purchase Bill</span>';
                }
            },
            { data: 'branchName', name: 'branchName' },
            { data: 'qtyTotal', name: 'qtyTotal' },
            { data: 'totalValue', name: 'totalValue' },
            { data: 'freightInsuranceOther', name: 'freightInsuranceOther' },
            { data: 'cgstAmount', name: 'cgstAmount' },
            { data: 'sgstAmount', name: 'sgstAmount' },
            { data: 'igstAmount', name: 'igstAmount' },
            { data: 'groundTotal', name: 'groundTotal' },
            {
                data: 'gstPortalSubmission', name: 'gstPortalSubmission',
                orderable:false, searchable:false, className:'text-center',
                render: function (data, type, row) {
                    const val    = data || 'Yes';
                    const locked = parseInt(row.gstPortalSubmissionChanged) === 1;
                    return `
                        <select class="form-select form-select-sm gst-portal-select"
                                style="min-width:80px"
                                data-id="${row.encrypted_id}"
                                data-source="${row.source}"
                                data-old="${val}"
                                ${locked ? 'disabled title="Already changed once. Cannot be changed again."' : ''}>
                            <option value="Yes" ${val === 'Yes' ? 'selected' : ''}>Yes</option>
                            <option value="No"  ${val === 'No'  ? 'selected' : ''}>No</option>
                        </select>`;
                }
            },
            { data: 'status', name: 'status', className:'text-center',
              render: d => `<span class="badge ${d === 'Success' ? 'bg-success' : 'bg-warning'}">${d}</span>` },
        ],
        order: [[8, 'asc']],           // default: Bill No. (001, 002, 003 ...)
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

    // GST Portal Submission - one-time change
    $('#purchaseRegisterTable').on('change', '.gst-portal-select', function () {
        const $sel   = $(this);
        const newVal = $sel.val();
        const oldVal = $sel.data('old');
        const id     = $sel.data('id');
        const source = $sel.data('source');

        if (newVal === oldVal) return;

        Swal.fire({
            title: 'Are you sure?',
            html: `Set GST Portal Submission to <b>${newVal}</b>?<br><small class="text-danger">This can be changed only once. After that it will be locked.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, change it',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            allowOutsideClick: false,
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return $.post(urls[source].gst, { id: id, value: newVal })
                    .catch(function (xhr) {
                        let msg = 'Something went wrong. Please try again.';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                msg = Object.values(xhr.responseJSON.errors)[0][0];
                            } else if (xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                        }
                        Swal.showValidationMessage(msg);
                    });
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                $sel.prop('disabled', true);
                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: result.value.message || 'GST Portal Submission updated successfully!',
                    timer: 1500,
                    showConfirmButton: false
                });
                table.ajax.reload(null, false);
            } else {
                $sel.val(oldVal);
            }
        });
    });

});
</script>
@endpush