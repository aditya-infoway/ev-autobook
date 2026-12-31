<!-- Edit Payment Modal (shared) -->
<div class="modal fade" id="payEditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Edit Payment</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="payEditForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" id="payEditId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Type</label>
                            <input type="text" class="form-control" id="peVoucher" readonly>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Voucher No.</label>
                            <input type="text" class="form-control" id="peUnicode" readonly>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Party</label>
                            <input type="text" class="form-control" id="peParty" readonly>
                        </div>

                        <div class="col-md-4 mb-3 d-none" id="peBranchTypeWrap">
                            <label class="form-label">Account Of</label>
                            <input type="text" class="form-control" id="peBranchTypeView" readonly>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" id="peDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" id="peAccountLabel">Account</label>
                            <select class="form-select" id="peAccount"><option value="">Select Account</option></select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Amount</label>
                            <input type="number" step="any" class="form-control" id="peAmount" placeholder="Enter Amount">
                            <small class="text-muted d-none" id="peAmountNote">Finance amount cannot be changed here.</small>
                        </div>

                        <div class="col-12 d-none" id="peBankRow">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Mode</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI'] as $m)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="peMode" id="pem{{ $m }}" value="{{ $m }}">
                                            <label class="form-check-label" for="pem{{ $m }}">{{ $m }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3 peCheque d-none">
                                    <label class="form-label">Cheque No.</label>
                                    <input type="text" class="form-control" id="peChequeNo" placeholder="Enter Cheque No">
                                </div>
                                <div class="col-md-4 mb-3 peCheque d-none">
                                    <label class="form-label">Cheque Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" id="peChequeDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3 peCheque d-none">
                                    <label class="form-label">Cheque Clear Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" id="peChequeClearDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Narration</label>
                            <input type="text" class="form-control" id="peNarration" placeholder="Enter Narration">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Proof</label>
                            <input type="file" class="form-control" id="peProof" accept="image/*,application/pdf">
                            <div id="peProofCurrent" class="mt-1 d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="payEditSubmit">Update Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const CLOSED     = @json(session('companyYearStatus') == 1);
    const GET_URL    = "{{ url('/employee/sales-executive/booking/payment') }}/";
    const UPDATE_URL = "{{ route('employee.salesexecutive.booking.payment.update') }}";
    const DELETE_URL = "{{ route('employee.salesexecutive.booking.payment.delete') }}";
    const ACCOUNTS   = "{{ url('employee/create-account/group-account-list') }}/";
    const CASH_LIST  = "{{ url('employee/sales-executive/create-account/cash-account-list') }}/";
    const BANK_LIST  = "{{ url('employee/sales-executive/create-account/bank-account-list') }}/";
    const ASSET      = "{{ rtrim(asset(''), '/') }}/";
    const csrf       = () => $('meta[name="csrf-token"]').attr('content');

    // Har page apni history row me ye helper use karega
    window.payActionButtons = function (row) {
        if (CLOSED || !row.canModify) return '';
        const enc = row.encrypted_id;
        return `<a class="p-2 pay-edit-btn" href="javascript:void(0)" data-id="${enc}" title="Edit"><i class="ti ti-edit fs-20"></i></a>
                <a class="p-2 pay-delete-btn text-danger" href="javascript:void(0)" data-id="${enc}" title="Delete"><i class="ti ti-trash fs-20"></i></a>`;
    };

    function errMsg(xhr, fallback) {
        const j = xhr.responseJSON || {};
        if (j.errors) return Object.values(j.errors)[0][0];
        return j.message || j.error || fallback;
    }

    function toggleCheque() {
        $('.peCheque').toggleClass('d-none', $('input[name="peMode"]:checked').val() !== 'CHEQUE');
    }
    $(document).on('change', 'input[name="peMode"]', toggleCheque);

    // branchType khali (branchId = 0 wali entry) -> purana group list
    function loadAccounts(isBank, branchType, branchId, selected) {
        const url = branchType
            ? (isBank ? BANK_LIST : CASH_LIST) + encodeURIComponent(branchType) + '?branchId=' + (branchId || 0)
            : ACCOUNTS + (isBank ? 1 : 4);
        $('#peAccount').html('<option value="">Select Account</option>');
        return $.getJSON(url).done(function (list) {
            let html = '<option value="">Select Account</option>';
            (list || []).forEach(c => html += `<option value="${c.id}">${c.accountName}</option>`);
            $('#peAccount').html(html).val(String(selected || ''));
        }).fail(() => toastr.error('Failed to load account'));
    }

    // ---------- EDIT ----------
    $(document).on('click', '.pay-edit-btn', function () {
        const enc = $(this).data('id');

        $.getJSON(GET_URL + encodeURIComponent(enc)).done(function (r) {
            if (r.verifyStatus !== 'Pending') return toastr.error('Only pending payments can be edited.');

            const isBank = r.voucherType === 'BANK RECEIPT';

            $('#payEditId').val(r.encrypted_id);
            $('#peBranchTypeWrap').toggleClass('d-none', !r.branchType);
            $('#peBranchTypeView').val(r.branchType || '');
            $('#peVoucher').val(r.voucherType + (r.isFin ? ' (FIN)' : ''));
            $('#peUnicode').val(r.unicode || '');
            $('#peParty').val(r.partyName || '');
            $('#peDate').val(r.date || '');
            $('#peAmount').val(r.amount).prop('readonly', !!r.isFin);
            $('#peAmountNote').toggleClass('d-none', !r.isFin);
            $('#peNarration').val(r.narration || '');
            $('#peProof').val('');
            $('#peAccountLabel').text(isBank ? 'Bank Account' : 'Cash Account');

            $('#peBankRow').toggleClass('d-none', !isBank);
            $('input[name="peMode"]').prop('checked', false);
            if (isBank) $(`input[name="peMode"][value="${r.mode}"]`).prop('checked', true);
            $('#peChequeNo').val(r.chequeNo || '');
            $('#peChequeDate').val(r.chequeDate || '');
            $('#peChequeClearDate').val(r.chequeClearDate || '');
            toggleCheque();

            $('#peProofCurrent').toggleClass('d-none', !r.paymentProof)
                .html(r.paymentProof ? `<a href="${ASSET + String(r.paymentProof).replace(/^\/+/, '')}" target="_blank" rel="noopener">View current proof</a> <small class="text-muted">(nayi file select karoge to replace hogi)</small>` : '');

            loadAccounts(isBank, r.branchType, r.branchId, r.accountId);
            $('#payEditModal').modal('show');
        }).fail(xhr => toastr.error(errMsg(xhr, 'Failed to load payment details.')));
    });

    $('#payEditForm').on('submit', function (e) {
        e.preventDefault();

        const isBank = !$('#peBankRow').hasClass('d-none');
        const mode   = $('input[name="peMode"]:checked').val();

        if (!$('#peDate').val())    return toastr.error('Please select date.');
        if (!$('#peAccount').val()) return toastr.error('Please select account.');
        if (!(parseFloat($('#peAmount').val()) > 0)) return toastr.error('Please enter valid amount.');
        if (isBank && !mode)        return toastr.error('Please select mode.');
        if (isBank && mode === 'CHEQUE') {
            if (!$('#peChequeNo').val())        return toastr.error('Please enter cheque no.');
            if (!$('#peChequeDate').val())      return toastr.error('Please enter cheque date.');
            if (!$('#peChequeClearDate').val()) return toastr.error('Please enter cheque clear date.');
        }

        const fd = new FormData();
        fd.append('_token', csrf());
        fd.append('paymentId', $('#payEditId').val());
        fd.append('date', $('#peDate').val());
        fd.append('accountId', $('#peAccount').val());
        fd.append('amount', $('#peAmount').val());
        fd.append('narration', $('#peNarration').val());
        if (isBank) {
            fd.append('mode', mode);
            if (mode === 'CHEQUE') {
                fd.append('chequeNo', $('#peChequeNo').val());
                fd.append('chequeDate', $('#peChequeDate').val());
                fd.append('chequeClearDate', $('#peChequeClearDate').val());
            }
        }
        const proof = $('#peProof')[0].files[0];
        if (proof) fd.append('paymentProof', proof);

        $('#payEditSubmit').prop('disabled', true);
        $.ajax({
            url: UPDATE_URL, method: 'POST', data: fd, contentType: false, processData: false,
            success: function (res) {
                $('#payEditModal').modal('hide');
                toastr.success(res.success || 'Payment updated successfully.');
                $(document).trigger('payment:changed', [res]);
            },
            error: xhr => toastr.error(errMsg(xhr, 'Update failed. Please try again.')),
            complete: () => $('#payEditSubmit').prop('disabled', false)
        });
    });

    // ---------- DELETE ----------
    $(document).on('click', '.pay-delete-btn', function () {
        const enc = $(this).data('id');

        const doDelete = () => $.post(DELETE_URL, { _token: csrf(), paymentId: enc })
            .done(function (res) {
                toastr.success(res.success || 'Payment deleted successfully.');
                $(document).trigger('payment:changed', [res]);
            })
            .fail(xhr => toastr.error(errMsg(xhr, 'Delete failed.')));

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Delete this payment?',
                text: 'Ye entry delete ho jayegi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete'
            }).then(r => { if (r.isConfirmed) doDelete(); });
        } else if (confirm('Delete this payment?')) {
            doDelete();
        }
    });
})();
</script>
@endpush