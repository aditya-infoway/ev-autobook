@extends('employee.layouts.app')
@section('title', 'Deleted Payments')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-2">Deleted Payments</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="paymentDeletedTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Voucher Type</th>
                                <th>Voucher No.</th>
                                <th>Branch</th>
                                <th>Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Narration</th>
                                <th>Created Type</th>
                                <th>Created By</th>
                                <th>Created On</th>
                                <th>Deleted Type</th>
                                <th>Deleted By</th>
                                <th>Deleted On</th>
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
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    if ($.fn.DataTable.isDataTable('#paymentDeletedTable')) {
        $('#paymentDeletedTable').DataTable().destroy();
    }

    // XSS se bachne ke liye text escape
    const esc = (s) => $('<div>').text(s ?? '').html();
    const text = (field) => ({ data: field, orderable: false, render: (d) => esc(d) || '-' });

    $('#paymentDeletedTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('employee.accountant.payment-deleted.data') }}" },
        columns: [
            { data: null, orderable: false, searchable: false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            text('date'),
            text('voucherType'),
            text('unicode'),
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `<span class="badge bg-secondary">${esc(row.branchName) || '-'}</span>`
            },
            text('byAccountName'),
            text('accountName'),
            text('amount'),
            text('narration'),
            text('createdType'),
            text('createdByName'),
            text('createdOn'),
            text('deletedType'),
            text('deletedByName'),
            text('deletedOn')
        ],
        order: [],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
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
});
</script>
@endpush