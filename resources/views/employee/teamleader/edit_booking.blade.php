@extends('employee.layouts.app')
@section('title', 'Edit Booking')

@section('content')
<style>
    .hidden {
        display: none !important;
    }

    /* Add this in your <style> tag or external CSS */
    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        /* light yellow */
        border: 2px solid #e6e6e6 !important;
        /* yellow border */
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6);
        transition: all 0.2s ease;
    }

    .highlight-edit-row td {
        background-color: inherit !important;
    }
    .account-preview-pdf-box {
        max-width: 100%;
        max-height: 120px;
        border-radius: 6px;
        border: 1px solid #ddd;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #fdf2f2;
        color: #dc3545 !important;
        padding: 10px 16px;
    }
    .account-preview-pdf-box:hover { background: #fbe5e5; }
    .account-preview-pdf-box i { font-size: 28px; }
    .account-preview-pdf-box span { font-size: 11px; margin-top: 4px; color: #555; }
</style>
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Edit Booking</div>
            <a href="{{ route('employee.teamleader.booking') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="bookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-3">
                    <label class="form-label">Quotation No</label>
                    <input type="text" class="form-control require-feild" value="{{ $leadData->quotationNo }}" readonly>
                    <input type="hidden" name="leadId" id="leadId" value="{{ $leadData->id }}">
                    <input type="hidden" name="useraccountId" id="useraccountId" value="{{ $leadData->useraccountId }}">
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Model</label>
                    <input type="text" class="form-control require-feild" name="modelName" id="modelName" placeholder="Model" value="{{ $leadData->modelName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Variant</label>
                    <input type="text" class="form-control require-feild" name="variantName" id="variantName" placeholder="Variant" value="{{ $leadData->variantName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Colour</label>
                    <input type="text" class="form-control require-feild" name="colourName" id="colourName" placeholder="Colour" value="{{ $leadData->colourName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Customer Name</label>
                    <input type="text" class="form-control require-feild" name="customerName" id="customerName" placeholder="Customer Name" value="{{ $leadData->accountName }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Mobile No</label>
                    <input type="text" class="form-control require-feild" name="mobileNo" id="mobileNo" placeholder="Mobile No" value="{{ $leadData->mobileNo }}" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">City</label>
                    <input type="text" class="form-control require-feild" name="cityName" id="cityName" placeholder="City" value="{{ $leadData->cityName }}" readonly>
                </div>

            </div>

            <div class="row mt-3">
                <div class="col-lg-3 mt-3">
                    <label class="form-label">Payment Type</label>
                    <select class="form-select" name="paymentType" id="paymentType" disabled>
                        <option value="" selected>Select Payment Type</option>
                        <option value="CASH">CASH</option>
                        <option value="BANK">BANK</option>
                        <option value="FINANCE">FINANCE</option>
                    </select>
                    <div id="add-paymentType-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3 mt-3">
                    <label class="form-label">Payment Status</label>
                    <input type="text" class="form-control require-feild" name="paymentStatus" id="paymentStatus" placeholder="Payment Status" readonly>
                </div>
            </div>
            <div class="card card-body mt-3 d-none" id="cashDiv">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="cashDate" id="cashDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-date-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Select Cash Account</label>
                        <select class="form-select" name="cashAccountId" id="cashAccountId">
                            <option value="">Select Cash Account</option>
                        </select>
                        <div id="add-cashAccountId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Quotation Amount</label>
                        <input type="number" class="form-control" name="cashQuotationAmount" id="cashQuotationAmount" placeholder="Enter Quotation Amount" readonly>
                        <div id="add-cashQuotationAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Paid Amount</label>
                        <input type="number" class="form-control" name="cashPaidAmount" id="cashPaidAmount" placeholder="Enter Paid Amount">
                        <div id="add-cashPaidAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Pending Amount</label>
                        <input type="number" class="form-control" name="cashPendingAmount" id="cashPendingAmount" placeholder="Enter Pending Amount">
                        <div id="add-cashPendingAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Narration</label>
                        <textarea class="form-control" name="cashNarration" id="cashNarration" placeholder="Enter Narration"></textarea>
                        <div id="add-cashNarration-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
                <div class="row justify-content-end mt-3">
                    <div class="col-lg-3 d-flex justify-content-end">
                        <button type="button" id="saveCashPaymentBtn" class="btn btn-primary px-4">Save</button>
                    </div>
                </div>
            </div>
            <div class="card card-body mt-3 d-none" id="bankDiv">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="bankDate" id="bankDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-date-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Select Bank Account</label>
                        <select class="form-select" name="bankAccountId" id="bankAccountId">
                            <option value="">Select Bank Account</option>
                        </select>
                        <div id="add-bankAccountId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Quotation Amount</label>
                        <input type="number" class="form-control" name="bankQuotationAmount" id="bankQuotationAmount" placeholder="Enter Quotation Amount" readonly>
                        <div id="add-bankQuotationAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Paid Amount</label>
                        <input type="number" class="form-control" name="bankPaidAmount" id="bankPaidAmount" placeholder="Enter Paid Amount">
                        <div id="add-bankPaidAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label">Pending Amount</label>
                        <input type="number" class="form-control" name="bankPendingAmount" id="bankPendingAmount" placeholder="Enter Pending Amount">
                        <div id="add-bankPendingAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="me-3 fw-bold">Mode:</label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="NEFT" checked>
                                <label class="form-check-label">NEFT</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="RTGS">
                                <label class="form-check-label">RTGS</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="IMPS">
                                <label class="form-check-label">IMPS</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="CHEQUE">
                                <label class="form-check-label">CHEQUE</label>
                            </div>
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="mode" value="UPI">
                                <label class="form-check-label">UPI</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 d-none" id="chequeNoDiv">
                        <label class="form-label">Cheque No.</label>
                        <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                        <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-md-3 mb-3 d-none" id="chequeDateDiv">
                        <label class="form-label">Cheque Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-md-3 mb-3 d-none" id="chequeClearDateDiv">
                        <label class="form-label">Cheque Clear Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Payment Proof</label>
                        <input type="file" class="form-control" name="paymentProof" id="paymentProof">
                        <div id="add-paymentProof-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Narration</label>
                        <textarea class="form-control" name="bankNarration" id="bankNarration" placeholder="Enter Narration"></textarea>
                        <div id="add-bankNarration-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
                <div class="row justify-content-end mt-3">
                    <div class="col-lg-3 d-flex justify-content-end">
                        <button type="button" id="saveBankPaymentBtn" class="btn btn-primary px-4">Save</button>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title mb-0">Payment History</div>
            </div>
            <div class="card-body p-0 purchase-entry">
                <div class="table-responsive custom-table-container" style="height: 400px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="paymentDetailsTable">
                        <thead class="custom-thead">
                            <!-- Row 1: Labels -->
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Voucher No.</th>
                                <th>Type</th>
                                <th>Bank Account</th>
                                <th>Opp. Account</th>
                                <th>Amount</th>
                                <th>Payment Type</th>
                                <th>Cheque No</th>
                                <th>Cheque Date</th>
                                <th>Cheque Clear Date</th>
                                <th>Narration</th>
                                <th>Payment Proof</th>
                                <th>Created Type</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- Example Row -->
                            <tr>
                                <td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </form>

    </div>

    @endsection

    @push('scripts')

    <script>
        $(function() {

            // Get today’s date
            const d = new Date();
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();

            // Format for HTML date input (DD-MM-YYYY)
            const today = `${day}-${month}-${year}`;

            // Set value to input with id="date"
            $('#cashDate').val(today);
            $('#bankDate').val(today);

            let alreadyPaidTotal = 0; 

            $(document).ready(function () {
                const leadId = $('#leadId').val();

                // =============================================
                // HELPER: Image ya PDF dono handle karta hai
                // =============================================
                function showFilePreview(fieldName, filePath) {
                    if (!filePath) return;

                    const $wrapper = $('#' + fieldName + 'Wrapper');
                    const $img     = $('#view_' + fieldName);
                    const $pdf     = $('#view_' + fieldName + '_pdf');

                    const isPdf = /\.pdf$/i.test(filePath);

                    $wrapper.removeClass('d-none');

                    if (isPdf) {
                        $img.addClass('d-none');
                        $pdf.attr('href', '/' + filePath).removeClass('d-none');
                    } else {
                        if ($pdf.length) $pdf.addClass('d-none');
                        $img.attr('src', '/' + filePath).removeClass('d-none');
                    }
                }

                $.ajax({
                    url: "/employee/team-leader/get-quotation-data/" + leadId,
                    type: "GET",
                    success: function(res) {

                        $('#totalAmountFinance').val(res.data.totalAmount);
                        $('#cashQuotationAmount').val(res.data.totalAmount);
                        $('#bankQuotationAmount').val(res.data.totalAmount);
                        $('#paymentStatus').val(res.data.paymentType);


                        $('#paymentType').val(res.data.paymentType).trigger('change');

                        if (res.data.paymentType === 'FINANCE') {
                            $('#paymentType').prop('disabled', false);
                        } else {
                            $('#paymentType').prop('disabled', false);
                            $('#paymentType option[value="FINANCE"]').prop('disabled', true);
                        }

                        initPaymentTable(leadId);
                    }
                });
            });

            $('#paymentType').on('change', function() {
                if ($(this).val() === 'FINANCE') {
                    $('#financeDiv').removeClass('d-none');
                    $('#cashDiv').addClass('d-none');
                    $('#bankDiv').addClass('d-none');
                } else if ($(this).val() === 'CASH') {
                    getAccount('CASH');

                    $('#cashDiv').removeClass('d-none');
                    $('#financeDiv').addClass('d-none');
                    $('#bankDiv').addClass('d-none');

                } else if ($(this).val() === 'BANK') {
                    getAccount('BANK');

                    $('#financeDiv').addClass('d-none');
                    $('#cashDiv').addClass('d-none');
                    $('#bankDiv').removeClass('d-none');
                }
            });

            // ===============================
            // CASH AUTO PENDING CALCULATION
            // ===============================
            $('#cashPaidAmount').on('input', function() {
                recalcPendingAmounts();
            });

            // ===============================
            // BANK AUTO PENDING CALCULATION
            // ===============================
            $('#bankPaidAmount').on('input', function() {
                recalcPendingAmounts();
            });

            $('input[name="mode"]').on('change', function() {
                var mode = $(this).val();
                if (mode == 'CHEQUE') {
                    $('#chequeNoDiv').removeClass('d-none');
                    $('#chequeDateDiv').removeClass('d-none');
                    $('#chequeClearDateDiv').removeClass('d-none');
                } else {
                    $('#chequeNoDiv').addClass('d-none');
                    $('#chequeDateDiv').addClass('d-none');
                    $('#chequeClearDateDiv').addClass('d-none');
                }

            });

            getCustomerAccount();

            function getCustomerAccount() {
                $.ajax({
                    url: "{{ route('employee.teamleader.create-account.customer-list') }}",
                    method: 'GET',
                    dataType: 'json'
                }).done(function(account) {
                    let html = '<option value="">Select party</option>';
                    account.forEach(function(ac) {
                        html += `<option value="${ac.id}">${ac.accountName}</option>`;
                    });
                    $('#useraccountId').html(html).trigger('change.select2');

                }).fail(function() {
                    console.error("Failed to load states.");
                    $('#useraccountId').html('<option value="">Select party</option>').trigger('change.select2');
                });
            }

            let ACCOUNT_OPTIONS = []; // array of {id, accountName} 
            function getAccount(paymentMode) {

                let groupId = '';
                let addSel = null;

                if (paymentMode === 'BANK') {
                    groupId = 1;
                    addSel = $('#bankAccountId');
                } else {
                    groupId = 4;
                    addSel = $('#cashAccountId');
                }

                // check select exists
                if (addSel.length === 0) {
                    console.log('Select box not found');
                    return;
                }

                $.ajax({
                    url: "{{ url('employee/team-leader/create-account/group-account-list') }}/" + groupId,
                    type: "GET",
                    dataType: "json",
                    success: function(list) {

                        ACCOUNT_OPTIONS = list || [];

                        addSel.html('<option value="">Select Account</option>');

                        $.each(ACCOUNT_OPTIONS, function(index, c) {

                            addSel.append(
                                `<option value="${c.id}">${c.accountName}</option>`
                            );

                        });

                        // refresh if select2 used
                        addSel.trigger('change');
                    },
                    error: function() {
                        toastr.error('Failed to load account');
                    }
                });
            }

            // ===============================
            // PAYMENT HISTORY - SIMPLE TABLE
            // ===============================
            function initPaymentTable(leadId) {
                if (!leadId) return;

                const tbody = $('#paymentDetailsTable tbody');
                tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

                $.ajax({
                    url: "{{ route('employee.teamleader.booking.payment-history') }}",
                    type: "GET",
                    data: { leadId: leadId },
                    success: function(res) {
                        tbody.empty();

                        alreadyPaidTotal = 0; // reset

                        if (!res.data || res.data.length === 0) {
                            tbody.html(`<tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>`);
                             recalcPendingAmounts(); // 👈 table empty hone par bhi recalc karo
                            return;
                        }

                        $.each(res.data, function(index, row) {

                            let proofHtml = '-';
                            if (row.paymentProof) {
                                proofHtml = `<a href="/${row.paymentProof}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-eye"></i> View
                                            </a>`;
                            }

                            let rowAmount = parseFloat(row.amount) || 0;
                            alreadyPaidTotal += rowAmount; // 👈 sum karo

                            let amount = row.amount ? parseFloat(row.amount).toLocaleString('en-IN') : '0';

                            const enc = row.encrypted_id;
                            const voucherPreviewUrl = "{{ route('employee.voucher.preview', ':id') }}";
                            const url = voucherPreviewUrl.replace(':id', enc);

                            const tr = `<tr>
                                <td>${index + 1}</td>
                                <td>${row.date ?? '-'}</td>
                                <td>${row.unicode ?? '-'}</td>
                                <td>${row.voucherType ?? '-'}</td>
                                <td>${row.byAccountName ?? '-'}</td>
                                <td>${row.partyName ?? '-'}</td>
                                <td>${amount}</td>
                                <td>${row.paymentType ?? '-'}</td>
                                <td>${row.chequeNo ?? '-'}</td>
                                <td>${row.chequeDate ?? '-'}</td>
                                <td>${row.chequeClearDate ?? '-'}</td>
                                <td><div class="wrap-250">${row.narration ?? '-'}</div></td>
                                <td>${proofHtml}</td>
                                <td>${row.createdType ?? '-'}</td>
                                <td>${row.companyName ?? '-'}</td>
                                <td>
                                    <div class="edit-delete-action">
                                        <a class="p-2 print-btn" href="${url}" target="_blank">
                                            <i class="fa-solid fa-print fs-20"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>`;

                            tbody.append(tr);
                        });

                        recalcPendingAmounts(); // 👈 table load hone ke baad turant pending amount update karo
                    },
                    error: function() {
                        tbody.html('<tr><td colspan="16" class="text-center text-danger">Failed to load payment history.</td></tr>');
                    }
                });
            }

            function recalcPendingAmounts() {

                // ---- CASH ----
                let cashQuotationAmount = parseFloat($('#cashQuotationAmount').val()) || 0;
                let cashPaidAmount = parseFloat($('#cashPaidAmount').val()) || 0;

                let cashPending = cashQuotationAmount - (alreadyPaidTotal + cashPaidAmount);
                if (cashPending < 0) cashPending = 0;
                $('#cashPendingAmount').val(cashPending);

                // ---- BANK ----
                let bankQuotationAmount = parseFloat($('#bankQuotationAmount').val()) || 0;
                let bankPaidAmount = parseFloat($('#bankPaidAmount').val()) || 0;

                let bankPending = bankQuotationAmount - (alreadyPaidTotal + bankPaidAmount);
                if (bankPending < 0) bankPending = 0;
                $('#bankPendingAmount').val(bankPending);
            }

            // ===============================
            // CASH PAYMENT — SAVE
            // ===============================
            $('#saveCashPaymentBtn').on('click', function() {

                // Basic validation
                if (!$('#leadId').val()) {
                    toastr.error('Please select Quotation No first.');
                    return;
                }
                if (!$('#cashDate').val()) {
                    toastr.error('Please select Date.');
                    return;
                }
                if (!$('#useraccountId').val()) {
                    toastr.error('Please select Party Name.');
                    return;
                }
                if (!$('#cashAccountId').val()) {
                    toastr.error('Please select Cash Account.');
                    return;
                }
                if (!$('#cashPaidAmount').val() || parseFloat($('#cashPaidAmount').val()) <= 0) {
                    toastr.error('Please enter valid Paid Amount.');
                    return;
                }

                const fd = new FormData();
                fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
                fd.append('leadId', $('#leadId').val());
                fd.append('cashDate', $('#cashDate').val());
                fd.append('useraccountId', $('#useraccountId').val());
                fd.append('paymentType', 'CASH');
                fd.append('cashAccountId', $('#cashAccountId').val());
                fd.append('cashPaidAmount', $('#cashPaidAmount').val());
                fd.append('cashNarration', $('#cashNarration').val());

                $('#saveCashPaymentBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ route('employee.teamleader.booking.save-payment') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res?.success) {
                            toastr.success(res.success);
                        }

                        // Sirf cash section clear karo
                        $('#cashAccountId').val('').trigger('change');
                        $('#cashPaidAmount').val('');
                        $('#cashPendingAmount').val('');
                        $('#cashNarration').val('');
                        $('#cashQuotationAmount').val($('#cashQuotationAmount').val()); // amount rakho ya clear karo

                        initPaymentTable($('#leadId').val());
                    },
                    error: function(xhr) {
                        toastr.error('Payment save failed. Please try again.');
                    },
                    complete: function() {
                        $('#saveCashPaymentBtn').prop('disabled', false).html('<i class="ti ti-device-floppy"></i> Save Payment');
                    }
                });
            });

            // ===============================
            // BANK PAYMENT — SAVE
            // ===============================
            $('#saveBankPaymentBtn').on('click', function() {

                // Basic validation
                if (!$('#leadId').val()) {
                    toastr.error('Please select Quotation No first.');
                    return;
                }
                if (!$('#bankDate').val()) {
                    toastr.error('Please select Date.');
                    return;
                }
                if (!$('#useraccountId').val()) {
                    toastr.error('Please select Party Name.');
                    return;
                }
                if (!$('#bankAccountId').val()) {
                    toastr.error('Please select Bank Account.');
                    return;
                }
                if (!$('#bankPaidAmount').val() || parseFloat($('#bankPaidAmount').val()) <= 0) {
                    toastr.error('Please enter valid Paid Amount.');
                    return;
                }

                const mode = $('input[name="mode"]:checked').val();
                if (mode === 'CHEQUE') {
                    if (!$('#chequeNo').val()) {
                        toastr.error('Please enter Cheque No.');
                        return;
                    }
                    if (!$('#chequeDate').val()) {
                        toastr.error('Please enter Cheque Date.');
                        return;
                    }
                    if (!$('#chequeClearDate').val()) {
                        toastr.error('Please enter Cheque Clear Date.');
                        return;
                    }
                }

                const fd = new FormData();
                fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
                fd.append('leadId', $('#leadId').val());
                fd.append('bankDate', $('#bankDate').val());
                fd.append('useraccountId', $('#useraccountId').val());
                fd.append('paymentType', 'BANK');
                fd.append('bankAccountId', $('#bankAccountId').val());
                fd.append('bankPaidAmount', $('#bankPaidAmount').val());
                fd.append('bankNarration', $('#bankNarration').val());
                fd.append('mode', mode);
                fd.append('chequeNo', $('#chequeNo').val());
                fd.append('chequeDate', $('#chequeDate').val());
                fd.append('chequeClearDate', $('#chequeClearDate').val());

                // Payment proof file
                const proofFile = $('#paymentProof')[0].files[0];
                if (proofFile) {
                    fd.append('paymentProof', proofFile);
                }

                $('#saveBankPaymentBtn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ route('employee.teamleader.booking.save-payment') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res?.success) {
                            toastr.success(res.success);
                        }

                        // Sirf bank section clear karo
                        $('#bankAccountId').val('').trigger('change');
                        $('#bankPaidAmount').val('');
                        $('#bankPendingAmount').val('');
                        $('#bankNarration').val('');
                        $('#paymentProof').val('');
                        $('#chequeNo').val('');
                        $('#chequeDate').val('');
                        $('#chequeClearDate').val('');
                        // Mode NEFT reset
                        $('input[name="mode"][value="NEFT"]').prop('checked', true).trigger('change');

                        // Table refresh after payment save
                        initPaymentTable($('#leadId').val());
                    },
                    error: function(xhr) {
                        toastr.error('Payment save failed. Please try again.');
                    },
                    complete: function() {
                        $('#saveBankPaymentBtn').prop('disabled', false).html('<i class="ti ti-device-floppy"></i> Save Payment');
                    }
                });
            });


        }); // end ready
    </script>
    @endpush