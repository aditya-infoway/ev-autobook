@extends('employee.layouts.app')
@section('title', 'Rejected Payments')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-2">Rejected Payments</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="paymentRejectedTable">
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
                                <th>Reject Reason</th>
                                <th>Rejected On</th>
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

    if ($.fn.DataTable.isDataTable('#paymentRejectedTable')) {
        $('#paymentRejectedTable').DataTable().destroy();
    }

    // XSS se bachne ke liye text escape
    const esc = (s) => $('<div>').text(s ?? '').html();

    $('#paymentRejectedTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('employee.salesmanager.payment-rejected.data') }}" },
        columns: [
            { data: null, orderable: false, searchable: false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'date', orderable: false },
            { data: 'voucherType', orderable: false },
            { data: 'unicode', orderable: false },
            {
                data: null, orderable: false, searchable: false, className: 'text-start',
                render: (data, type, row) => `<span class="badge bg-secondary">${esc(row.branchName) || '-'}</span>`
            },
            { data: 'byAccountName', orderable: false },
            { data: 'accountName', orderable: false },
            { data: 'amount', orderable: false },
            { data: 'narration', orderable: false },
            { data: 'createdType', orderable: false },
            { data: 'createdByName', orderable: false },
            {
                data: 'rejectReason', orderable: false,
                render: (data) => data
                    ? `<span class="text-danger" style="white-space:normal; min-width:200px; display:inline-block;">${esc(data)}</span>`
                    : '-'
            },
            { data: 'rejectedAt', orderable: false }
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