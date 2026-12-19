@extends('employee.layouts.app')
@section('title', 'Payment Approval')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-2">Payment Approval</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="paymentApprovalTable">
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
                                <th>Payment Proof</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Approved By</th>
                                <th>Approved Type</th>
                                <th>Approved Date & Time</th>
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

    if ($.fn.DataTable.isDataTable('#paymentApprovalTable')) {
        $('#paymentApprovalTable').DataTable().destroy();
    }

    const table = $('#paymentApprovalTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('employee.accountant.payment-approval.data') }}" },
        columns: [
            { data: null, orderable: false, searchable: false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'date' },
            { data: 'voucherType' },
            { data: 'unicode' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {

                    return `<span class="badge bg-secondary">${row.branchName ?? '-'}</span>`;
                }
            },
            { data: 'byAccountName' },
            { data: 'accountName' },
            { data: 'amount' },
            { data: 'narration' },
            {
                    data: 'paymentProof',
                    orderable: false,
                    searchable: false,
                    className: 'text-center action-table-data',
                    render: function (data) {
                        if (!data) {
                            return '<span class="text-muted">-</span>';
                        }

                        // relative path ko full URL banao (leading slash hata ke)
                        const url = "{{ rtrim(asset(''), '/') }}/" + String(data).replace(/^\/+/, '');

                        return `
                            <div class="edit-delete-action">
                                <a href="${url}" target="_blank" rel="noopener noreferrer"
                                class="p-2" title="View Payment Proof">
                                    <i class="ti ti-eye fs-18"></i>
                                </a>
                            </div>`;
                    }
                },
                { data: 'createdByName' },
                { data: 'createdType' },
                { data: 'verifyCreatedByName' },
                { data: 'verifyCreatedType' },
                { data: 'verifyTime' },
        ],
        order: [
            [0, 'desc']
        ],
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