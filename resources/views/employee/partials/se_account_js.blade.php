@push('scripts')
<script>
window.SEAccount = (function () {
    const HAS_BRANCH = @json(!empty($hasBranch));
    const GROUP_URL  = "{{ url('employee/create-account/group-account-list') }}/";
    const CASH_URL   = "{{ url('employee/sales-executive/create-account/cash-account-list') }}/";
    const BANK_URL   = "{{ url('employee/sales-executive/create-account/bank-account-list') }}/";

    const type = name => $(`input[name="${name}"]:checked`).val() || 'Main Branch';

    return {
        // kind = 'CASH' | 'BANK'
        load(kind, radioName, $sel, placeholder) {
            const url = HAS_BRANCH
                ? (kind === 'BANK' ? BANK_URL : CASH_URL) + encodeURIComponent(type(radioName))
                : GROUP_URL + (kind === 'BANK' ? 1 : 4);   // branchId = 0 -> purana flow

            $sel.html('<option value="">' + placeholder + '</option>');

            // fast radio change par purana response ignore karo
            const reqNo = ($sel.data('reqNo') || 0) + 1;
            $sel.data('reqNo', reqNo);

            $.getJSON(url)
                .done(list => {
                    if ($sel.data('reqNo') !== reqNo) return;
                    (list || []).forEach(c => $sel.append(`<option value="${c.id}">${c.accountName}</option>`));
                })
                .fail(() => toastr.error('Failed to load account'));
        },
        reset(radioName) {
            $(`input[name="${radioName}"][value="Main Branch"]`).prop('checked', true);
        },
        append(fd, key, radioName) {
            if (HAS_BRANCH) fd.append(key, type(radioName));
        }
    };
})();
</script>
@endpush
