{{-- resources/views/pages/partials/payment_terms_card.blade.php --}}
{{-- Ye card #addPurchaseForm ke ANDAR include karna hai --}}

<style>
    .pt-stat { border-radius:10px; padding:10px 14px; border:1px solid transparent; height:100%; }
    .pt-stat .lbl { font-size:12px; font-weight:600; }
    .pt-stat .val { font-size:19px; font-weight:800; }
    .pt-blue   { background:#e8f0fe; color:#1d4ed8; border-color:#c7d8fb; }
    .pt-green  { background:#e7f8ee; color:#15803d; border-color:#bfe9cf; }
    .pt-purple { background:#f1ebff; color:#6d28d9; border-color:#dccffb; }
    .pt-orange { background:#fff4e5; color:#c2410c; border-color:#fcd9a8; }
    .pt-box { border:1px solid #cfd8e6; border-radius:10px; padding:14px; background:#fbfcfe; margin-top:14px; }
    .pt-title { font-size:12px; font-weight:700; text-transform:uppercase; color:#7a8699; margin-bottom:10px; }
</style>

<div class="card shadow-sm border-dark p-3 mt-4" id="paymentTermsCard">
    <h5 class="fw-bold tx-theme mb-3"><i class="ti ti-cash me-1"></i> Payment Terms</h5>

    <div class="row g-3">
        <div class="col-lg-3 col-md-6">
            <label class="form-label fw-bold">Terms</label>
            <select class="form-select" id="terms" name="terms">
                <option value="Credit">Credit</option>
                <option value="Cash">Cash</option>
                <option value="Bank">Bank</option>
                <option value="Cash/Bank">Cash/Bank</option>
            </select>
            <div id="add-terms-error" class="invalid-feedback d-none"></div>
        </div>

        <div class="col-lg-3 col-md-6" id="ptDueWrap">
            <label class="form-label fw-bold">Due Date</label>
            <div class="input-group">
                <input type="text" class="form-control datepicker" placeholder="Select Date" name="dueDate" id="dueDate">
                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
            </div>
            <div id="add-dueDate-error" class="invalid-feedback d-none"></div>
        </div>
    </div>

    {{-- Summary --}}
    <div class="row g-3 mt-0">
        <div class="col-lg-3 col-6">
            <div class="pt-stat pt-blue"><div class="lbl">Grand Total</div><div class="val" id="ptTotalText">₹ 0</div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="pt-stat pt-green"><div class="lbl">Cash Amount</div><div class="val" id="ptCashText">₹ 0</div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="pt-stat pt-purple"><div class="lbl">Bank Amount</div><div class="val" id="ptBankText">₹ 0</div></div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="pt-stat pt-orange"><div class="lbl" id="ptPendingLabel">Credit Amount</div><div class="val" id="ptPendingText">₹ 0</div></div>
        </div>
    </div>

    {{-- CASH --}}
    <div class="pt-box d-none" id="ptCashWrap">
        <div class="pt-title">Cash Payment</div>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Select Cash Account</label>
                <select class="form-select" name="cashAccountId" id="cashAccountId">
                    <option value="">Select Cash Account</option>
                </select>
                <div id="add-cashAccountId-error" class="invalid-feedback d-none"></div>
            </div>
            <div class="col-lg-4 col-md-6" id="ptCashAmountWrap">
                <label class="form-label fw-bold">Cash Amount</label>
                <input type="number" step="0.01" min="0" class="form-control fw-bold" name="cashAmount" id="cashAmount" placeholder="Enter Cash Amount">
                <div id="add-cashAmount-error" class="invalid-feedback d-none"></div>
            </div>
        </div>
    </div>

    {{-- BANK --}}
    <div class="pt-box d-none" id="ptBankWrap">
        <div class="pt-title">Bank Payment</div>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Select Bank Account</label>
                <select class="form-select" name="bankAccountId" id="bankAccountId">
                    <option value="">Select Bank Account</option>
                </select>
                <div id="add-bankAccountId-error" class="invalid-feedback d-none"></div>
            </div>
            <div class="col-lg-4 col-md-6" id="ptBankAmountWrap">
                <label class="form-label fw-bold">Bank Amount</label>
                <input type="number" step="0.01" min="0" class="form-control fw-bold" name="bankAmount" id="bankAmount" placeholder="Enter Bank Amount">
                <div id="add-bankAmount-error" class="invalid-feedback d-none"></div>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold d-block">Mode</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI','CARD'] as $m)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="mode" id="ptMode{{ $m }}" value="{{ $m }}" {{ $m === 'UPI' ? 'checked' : '' }}>
                            <label class="form-check-label" for="ptMode{{ $m }}">{{ $m }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 col-md-6 pt-cheque d-none">
                <label class="form-label">Cheque No.</label>
                <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
            </div>
            <div class="col-lg-4 col-md-6 pt-cheque d-none">
                <label class="form-label">Cheque Date</label>
                <div class="input-group">
                    <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                </div>
                <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
            </div>
            <div class="col-lg-4 col-md-6 pt-cheque d-none">
                <label class="form-label">Cheque Clear Date</label>
                <div class="input-group">
                    <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                    <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                </div>
                <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
            </div>

            <div class="col-12">
                <label class="form-label">Narration</label>
                <input type="text" class="form-control" name="bankNarration" id="bankNarration" placeholder="Enter Narration">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    let lastEdited = 'cash';

    const num = sel => parseFloat($(sel).val()) || 0;
    const r2  = n => Math.round(n * 100) / 100;
    const inr = n => '₹ ' + Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });

    // Hidden section ke fields disable -> submit aur validate dono me skip honge
    function toggleBox($box, show) {
        $box.toggleClass('d-none', !show);
        $box.find('input, select').prop('disabled', !show);
    }

    function applyCheque() {
        const t = $('#terms').val();
        const isBank = t === 'Bank' || t === 'Cash/Bank';
        toggleBox($('.pt-cheque'), isBank && $('input[name="mode"]:checked').val() === 'CHEQUE');
    }

    function applyTerms() {
        const t = $('#terms').val();
        const split = t === 'Cash/Bank';

        toggleBox($('#ptDueWrap'), t === 'Credit');
        toggleBox($('#ptCashWrap'), t === 'Cash' || split);
        toggleBox($('#ptBankWrap'), t === 'Bank' || split);
        // section ke baad amount fields toggle karna zaruri hai
        toggleBox($('#ptCashAmountWrap'), split);
        toggleBox($('#ptBankAmountWrap'), split);
        applyCheque();
        calcSplit();
    }

    // Ek amount dalo, dusra apne aap bache hue total se bhar jayega
    function calcSplit() {
        if ($('#terms').val() === 'Cash/Bank') {
            const total  = num('#groundTotal');
            const $from  = lastEdited === 'cash' ? $('#cashAmount') : $('#bankAmount');
            const $other = lastEdited === 'cash' ? $('#bankAmount') : $('#cashAmount');

            if ($from.val() === '') {
                $other.val('');
            } else {
                let value = parseFloat($from.val()) || 0;
                if (total > 0 && value > total) {
                    value = total;
                    $from.val(value);
                }
                $other.val(r2(Math.max(total - value, 0)));
            }
        }
        updateSummary();
    }

    function updateSummary() {
        const t = $('#terms').val();
        const total = num('#groundTotal');
        let cash = 0, bank = 0;

        if (t === 'Cash') cash = total;
        else if (t === 'Bank') bank = total;
        else if (t === 'Cash/Bank') {
            cash = num('#cashAmount');
            bank = num('#bankAmount');
        }

        $('#ptTotalText').text(inr(total));
        $('#ptCashText').text(inr(cash));
        $('#ptBankText').text(inr(bank));
        $('#ptPendingLabel').text(t === 'Credit' ? 'Credit Amount' : 'Pending Amount');
        $('#ptPendingText').text(inr(r2(Math.max(total - cash - bank, 0))));
    }

    function loadAccounts(groupId, $select, label) {
        $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
            .done(function (list) {
                $select.html(`<option value="">${label}</option>`);
                (list || []).forEach(c => $select.append(`<option value="${c.id}">${c.accountName}</option>`));
            })
            .fail(() => toastr.error('Failed to load account'));
    }

    $('#terms').on('change', applyTerms);
    $('input[name="mode"]').on('change', applyCheque);
    $('#cashAmount').on('input', function () { lastEdited = 'cash'; calcSplit(); });
    $('#bankAmount').on('input', function () { lastEdited = 'bank'; calcSplit(); });

    // Main page ka updateTotals() isko call karega
    window.refreshPaymentCard = calcSplit;

    loadAccounts(4, $('#cashAccountId'), 'Select Cash Account');
    loadAccounts(1, $('#bankAccountId'), 'Select Bank Account');
    applyTerms();
});
</script>
@endpush