@extends('employee.layouts.app')
@section('title', 'Payment Pending')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-2">Payment Pending</div>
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
                                <th>Created Type</th>
                                <th>Created By</th>
                                <th>Created Date & Time</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Verify Modal --}}
<div class="modal fade" id="verifyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verify Entry</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="verifyForm" novalidate>
                <div class="modal-body">
                    <input type="hidden" id="verifyEncryptedId">
                    <input type="hidden" id="verifyVoucherType">

                    <div class="mb-3 text-muted" id="verifyVoucherInfo"></div>

                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" id="verifyDate" placeholder="DD-MM-YYYY">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                        <div class="invalid-feedback d-block" id="verifyDateError"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="verifyAmount" placeholder="Amount">
                        <div class="invalid-feedback d-block" id="verifyAmountError"></div>
                        <small class="text-muted d-none" id="verifyJournalNote">
                            Amount cannot be changed for Journal Entries.
                        </small>
                    </div>
                </div>
                <div class="modal-footer gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="verifySubmitBtn">Verify</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Entry</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="rejectForm" novalidate>
                <div class="modal-body">
                    <input type="hidden" id="rejectEncryptedId">

                    <div class="mb-2 text-muted" id="rejectVoucherInfo"></div>

                    <div class="mb-3">
                        <label for="rejectReason" class="form-label">
                            Reject Reason <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="rejectReason" name="rejectReason" rows="4"
                                  maxlength="1000" placeholder="Enter reason for rejection..."></textarea>
                        <div class="invalid-feedback" id="rejectReasonError"></div>
                    </div>
                </div>
                <div class="modal-footer gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="rejectSubmitBtn">Reject</button>
                </div>
            </form>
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
        ajax: { url: "{{ route('employee.accountant.payment-pending.data') }}" },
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
            { data: 'createdType' },
            { data: 'createdByName' },
            { data: 'created' },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: (data, type, row) => `
                    <button class="btn btn-sm btn-success verify-btn"
                            data-id="${row.encrypted_id}"
                            data-unicode="${row.unicode ?? ''}"
                            data-type="${row.voucherType ?? ''}"
                            data-date="${row.date ?? ''}"
                            data-amount="${row.amount ?? ''}">
                        <i class="ti ti-check"></i>
                    </button>
                    <button class="btn btn-sm btn-danger reject-btn ms-1"
                            data-id="${row.encrypted_id}"
                            data-unicode="${row.unicode ?? ''}"
                            data-type="${row.voucherType ?? ''}">
                        <i class="ti ti-x"></i>
                    </button>`
            }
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

    // ───────── VERIFY (with Date & Amount edit) ─────────
    const verifyModalEl = document.getElementById('verifyModal');
    const verifyModal   = new bootstrap.Modal(verifyModalEl);

    function resetVerifyForm() {
        $('#verifyEncryptedId, #verifyVoucherType').val('');
        $('#verifyDate, #verifyAmount').val('').removeClass('is-invalid').prop('readonly', false);
        $('#verifyDateError, #verifyAmountError').text('');
        $('#verifyJournalNote').addClass('d-none');
        $('#verifySubmitBtn').prop('disabled', false).text('Verify');
    }

    $('#paymentApprovalTable').on('click', '.verify-btn', function () {
        resetVerifyForm();

        const type = $(this).data('type');

        $('#verifyEncryptedId').val($(this).data('id'));
        $('#verifyVoucherType').val(type);
        $('#verifyVoucherInfo').text((type || '') + ' - ' + ($(this).data('unicode') || ''));
        $('#verifyDate').val($(this).data('date'));
        $('#verifyAmount').val($(this).data('amount'));

        // Journal me amount lock
        if (type === 'JOURNAL ENTRIES') {
            $('#verifyAmount').prop('readonly', true);
            $('#verifyJournalNote').removeClass('d-none');
        }

        verifyModal.show();
    });

    verifyModalEl.addEventListener('hidden.bs.modal', resetVerifyForm);

    $('#verifyForm').on('submit', function (e) {
        e.preventDefault();

        const id     = $('#verifyEncryptedId').val();
        const date   = $('#verifyDate').val().trim();
        const amount = $('#verifyAmount').val().trim();
        const btn    = $('#verifySubmitBtn');

        // client-side validation
        let ok = true;
        $('#verifyDateError, #verifyAmountError').text('');
        $('#verifyDate, #verifyAmount').removeClass('is-invalid');

        if (!/^\d{2}-\d{2}-\d{4}$/.test(date)) {
            $('#verifyDate').addClass('is-invalid');
            $('#verifyDateError').text('Please enter valid date (DD-MM-YYYY).');
            ok = false;
        }
        if (amount === '' || isNaN(amount) || parseFloat(amount) <= 0) {
            $('#verifyAmount').addClass('is-invalid');
            $('#verifyAmountError').text('Please enter valid amount greater than 0.');
            ok = false;
        }
        if (!ok) return;

        Swal.fire({
            title: 'Are you sure?',
            text: 'Verify this entry? Balance & ledger will update.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#00c9a7',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Verify it!',
            cancelButtonText: 'No, Cancel'
        }).then((result) => {
            if (!result.isConfirmed) return;

            btn.prop('disabled', true).text('Verifying...');

            $.ajax({
                url: "{{ route('employee.accountant.payment-approval.verify', ':id') }}".replace(':id', id),
                method: 'POST',
                data: { date: date, amount: amount },
                success: function (res) {
                    verifyModal.hide();
                    toastr.success(res.message || 'Verified successfully');
                    table.ajax.reload(null, false);
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Verify failed');
                    btn.prop('disabled', false).text('Verify');
                }
            });
        });
    });

    // ───────── REJECT ─────────
    const rejectModalEl = document.getElementById('rejectModal');
    const rejectModal   = new bootstrap.Modal(rejectModalEl);

    function resetRejectForm() {
        $('#rejectEncryptedId').val('');
        $('#rejectReason').val('').removeClass('is-invalid');
        $('#rejectReasonError').text('');
        $('#rejectSubmitBtn').prop('disabled', false).text('Reject');
    }

    // Open modal
    $('#paymentApprovalTable').on('click', '.reject-btn', function () {
        resetRejectForm();

        $('#rejectEncryptedId').val($(this).data('id'));
        $('#rejectVoucherInfo').text(
            ($(this).data('type') || '') + ' - ' + ($(this).data('unicode') || '')
        );

        rejectModal.show();
    });

    // Focus on textarea after modal opens
    rejectModalEl.addEventListener('shown.bs.modal', function () {
        $('#rejectReason').trigger('focus');
    });

    // Clear form when modal closes
    rejectModalEl.addEventListener('hidden.bs.modal', resetRejectForm);

    // Remove error while typing
    $('#rejectReason').on('input', function () {
        if ($(this).val().trim().length >= 3) {
            $(this).removeClass('is-invalid');
            $('#rejectReasonError').text('');
        }
    });

    // Submit
    $('#rejectForm').on('submit', function (e) {
        e.preventDefault();

        const id     = $('#rejectEncryptedId').val();
        const reason = $('#rejectReason').val().trim();
        const btn    = $('#rejectSubmitBtn');

        // Client-side validation
        if (reason.length < 3) {
            $('#rejectReason').addClass('is-invalid');
            $('#rejectReasonError').text(
                reason.length === 0 ? 'Reject reason is required.' : 'Reject reason must be at least 3 characters.'
            );
            return;
        }

        btn.prop('disabled', true).text('Rejecting...');

        $.ajax({
            url: "{{ route('employee.accountant.payment-approval.reject', ':id') }}".replace(':id', id),
            method: 'POST',
            data: { rejectReason: reason },
            success: function (res) {
                rejectModal.hide();
                toastr.success(res.message || 'Entry rejected successfully');
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Reject failed';
                if (xhr.status === 422) {
                    $('#rejectReason').addClass('is-invalid');
                    $('#rejectReasonError').text(msg);
                } else {
                    toastr.error(msg);
                }
                btn.prop('disabled', false).text('Reject');
            }
        });
    });
});
</script>
@endpush