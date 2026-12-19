@extends('branch.layouts.app')
@section('title', 'Spare Part Purchase Bill')

@section('content')
<style>
    .hidden { display: none !important; }
    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }
    .highlight-edit-row {
        background-color: #e6e6e6 !important; border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6); transition: all 0.2s ease;
    }
    .highlight-edit-row td { background-color: inherit !important; }
    @media (max-width: 767px) {
        .filter-row { display: none !important; }
        .custom-table-container { height: 300px !important; }
    }
    .mobile-add-card { display: none; }
    @media (max-width: 767px) { .mobile-add-card { display: block; } }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Spare Part Purchase Bill</div>
            <a href="{{ route('branch.purchase-spare-part-register') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('branch.purchase-spare-part-register') }}"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="addPurchaseForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <input type="hidden" name="type" value="Sales Invoice">

            <!-- Sales Invoice select -->
            <div class="row mt-2 g-3">
                <div class="col-lg-4">
                    <label class="form-label fw-bold">Sales Invoice No <span class="text-danger">*</span></label>
                    <select class="form-select select2" id="sparepartsalesId" name="sparepartsalesId">
                        <option value="">Select Invoice No</option>
                        @foreach($salesInvoiceList as $inv)
                            <option value="{{ $inv->id }}">{{ $inv->invoiceNo }}</option>
                        @endforeach
                    </select>
                    <div id="add-sparepartsalesId-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-2">
                    <label class="form-label fw-bold">Invoice Date</label>
                    <input type="text" class="form-control" id="salesInvoiceDate" readonly>
                </div>
            </div>

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date" id="date" name="date" disabled>
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Terms</label>
                    <select class="form-select" id="terms" name="terms">
                        <option value="Credit">Credit</option>
                        <option value="Cash">Cash</option>
                        <option value="Bank">Bank</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6" id="accountDiv" style="display: none;">
                    <label class="form-label fw-bold">Select Account</label>
                    <div class="row g-2">
                        <div class="col-10">
                            <select class="form-select" name="accountId" id="accountId">
                                <option value="">Select Account</option>
                            </select>
                        </div>
                        <div class="col-2 d-flex">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="bankBtn"
                                data-bs-toggle="modal" data-bs-target="#add-bank-details">
                                <i class="fa-solid fa-building-columns"></i>
                            </button>
                        </div>
                    </div>
                    <div id="add-accountId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="form-label fw-bold">Party Name</label>
                    <input type="text" class="form-control" value="{{ $usercompany->companyName }}" readonly>
                    <input type="hidden" name="useraccountId" value="0">
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Bill No.</label>
                    <input type="text" class="form-control" name="billNo" id="billNo" value="{{ $billNo ?? '' }}" readonly>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill No</label>
                    <input type="text" class="form-control" name="purchaseBillNo" id="purchaseBillNo" placeholder="Enter Purchase Bill No">
                    <div id="add-purchaseBillNo-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date" id="purchaseDate" name="purchaseDate">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-purchaseDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Bill Upload</label>
                    <input type="file" class="form-control" name="purchaseBillDocument" id="purchaseBillDocument"
                        accept="image/jpeg,image/png,application/pdf">
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-bold">Purchase Location</label>
                    <input type="text" class="form-control" value="{{ $usercompany->companyName }}" readonly>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6" id="dueDateDiv">
                    <label class="form-label fw-bold">Due Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" placeholder="Select Date" name="dueDate" id="dueDate">
                        <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                    </div>
                    <div id="add-dueDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-6" id="narrationDiv">
                    <label class="form-label fw-bold">Narration</label>
                    <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                </div>
            </div>

            <!-- Items -->
            <div class="card-body p-0 purchase-entry">

                <!-- MOBILE ONLY -->
                <div class="mobile-add-card card p-3 mb-3 border">
                    <h6 class="fw-bold mb-3"><i class="fas fa-tools me-2"></i>Add Spare Part</h6>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Item</label>
                        <select class="form-select" id="m_itemData"><option value="">Select Item</option></select>
                        <small class="pending-info text-muted d-block mt-1"></small>
                    </div>
                    <div class="mb-2"><label class="form-label fw-bold">Item Code</label>
                        <input type="text" class="form-control" id="m_itemCode" readonly></div>
                    <div class="mb-2"><label class="form-label fw-bold">HSN Code</label>
                        <input type="text" class="form-control" id="m_HSNCode" readonly></div>
                    <div class="mb-2"><label class="form-label fw-bold">Unit</label>
                        <input type="text" class="form-control" id="m_unit" readonly></div>
                    <div class="mb-2 d-none" id="m_serialWrap">
                        <label class="form-label fw-bold">Serial No <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="m_serialNumber" placeholder="Enter Serial No"></div>
                    <div class="mb-2"><label class="form-label fw-bold">Quantity</label>
                        <input type="text" class="form-control" id="m_quantity" placeholder="Enter Quantity"></div>
                    <div class="mb-2"><label class="form-label fw-bold">Rate Per</label>
                        <input type="text" class="form-control" id="m_purchasePrice" readonly></div>
                    <div class="mb-3"><label class="form-label fw-bold">GST %</label>
                        <input type="text" class="form-control" id="m_gstPercent" readonly></div>
                    <button type="button" class="btn btn-success w-100" id="addPurchaseItemMobile">
                        <i class="fa-solid fa-check me-1"></i> Add Spare Part
                    </button>
                </div>

                <div class="table-responsive custom-table-container">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsHeaderTable">
                        <thead class="custom-thead">
                            <tr class="d-none d-md-table-row">
                                <th colspan="9" class="text-start">Select Item</th>
                            </tr>
                            <tr class="d-none d-md-table-row">
                                <td colspan="10">
                                    <select class="form-select select2" id="itemData">
                                        <option value="">Select Sales Invoice first</option>
                                    </select>
                                    <small class="pending-info text-muted d-block mt-1"></small>
                                </td>
                            </tr>
                            <tr>
                                <th style="min-width:180px;">Item</th>
                                <th style="min-width:130px;">Item Code</th>
                                <th style="min-width:120px;">HSN Code</th>
                                <th style="min-width:100px;">Unit</th>
                                <th style="min-width:150px;">Serial No</th>
                                <th style="width:80px;">Qty</th>
                                <th style="min-width:130px;">Rate Per</th>
                                <th style="width:80px;">GST %</th>
                                <th style="min-width:130px;">Net Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                            <tr class="filter-row verticalAlignTop">
                                <td><input type="text" class="form-control form-control-sm" placeholder="Item Name" id="selectedItemName" readonly></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Item Code" id="itemCode" readonly></td>
                                <td>
                                    <input type="hidden" id="sparepartitemId">
                                    <input type="hidden" id="salesDetailId">
                                    <input type="text" class="form-control form-control-sm" placeholder="HSN Code" id="HSNCode" readonly>
                                </td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Unit" id="unit" readonly></td>
                                <td><input type="text" class="form-control form-control-sm d-none" placeholder="Enter Serial No" id="serialNumber"></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Qty" id="quantity"></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Rate" id="purchasePrice" readonly></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="GST %" id="gstPercent" readonly></td>
                                <td><input type="text" class="form-control form-control-sm" placeholder="Net Amount" id="netAmount" readonly></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-success btn-sm" id="addPurchaseItem"><i class="fa-solid fa-check"></i></button>
                                </td>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="table-responsive custom-table-container mt-5" style="height: 400px;">
                    <table class="table table-bordered align-middle mb-0 custom-table" id="purchaseDetailsTable">
                        <thead class="custom-thead">
                            <tr>
                                <th style="min-width:180px;">Item</th>
                                <th style="min-width:130px;">Item Code</th>
                                <th style="min-width:120px;">HSN Code</th>
                                <th style="min-width:100px;">Unit</th>
                                <th style="min-width:150px;">Serial No</th>
                                <th style="width:80px;">Qty</th>
                                <th style="min-width:130px;">Rate Per</th>
                                <th style="width:80px;">GST %</th>
                                <th style="min-width:130px;">Net Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    <img src="{{ asset('assets/img/not_found.png') }}">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-light">
                    <table class="table table-bordered mb-0" id="purchaseDetailsFooterTable">
                        <tr>
                            <td colspan="5" class="text-end fw-bold" style="color: #003399 !important;">Total Quantity:</td>
                            <td style="width:150px;" class="text-center" id="totalQuantity">0</td>
                            <td colspan="5" class="text-end fw-bold" style="color: #003399 !important;">Total Amount:</td>
                            <td style="width:150px;" class="text-center" id="totalAmount">0</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-8 d-flex">
                    <div class="card shadow-sm bg-light p-3 border-dark w-100 mt-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Freight Charge</label>
                                <input type="text" class="form-control" name="freightCharge" id="freightCharge" placeholder="Enter Freight Charge">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Insurance</label>
                                <input type="text" class="form-control" name="insurance" id="insurance" placeholder="Enter Insurance">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Other Charge</label>
                                <input type="text" class="form-control" name="otherCharge" id="otherCharge" placeholder="Enter Other Charge">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label fw-bold">Round Amount</label>
                                <input type="text" class="form-control" name="roundAmount" id="roundAmount" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 d-flex">
                    <div class="card shadow-sm p-3 border-dark w-100 mt-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Total Value</span>
                                <span id="rhs_totalValue" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">Freight + Insurance + Other</span>
                                <span id="rhs_freightInsuranceOther" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div class="col-12 d-flex align-items-center border-bottom p-2">
                                <span class="fw-bold me-auto">New Taxable Value</span>
                                <span id="rhs_newTaxableValue" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_gst_total" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">GST Amount</span>
                                <span id="rhs_gstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_cgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">CGST Amount</span>
                                <span id="rhs_cgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_sgst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">SGST Amount</span>
                                <span id="rhs_sgstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                            <div id="row_igst" class="col-12 d-flex align-items-center p-2 hidden">
                                <span class="fw-bold me-auto">IGST Amount</span>
                                <span id="rhs_igstAmount" class="fw-bold">₹ 0.00</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex align-items-center border-top border-dark p-2 pt-3">
                            <label class="col-6 col-form-label fw-bold text-start"><h4 class="tx-theme">Grand Total</h4></label>
                            <div class="col-6 text-end"><h4 id="rhs_grandTotal" class="tx-theme">₹ 0.00</h4></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Save</button>
                    <input type="hidden" name="totalValue" id="totalValue">
                    <input type="hidden" name="freightInsuranceOther" id="freightInsuranceOther">
                    <input type="hidden" name="newTaxbleValue" id="newTaxbleValue">
                    <input type="hidden" name="gstAmount" id="gstAmount">
                    <input type="hidden" name="cgstAmount" id="cgstAmount">
                    <input type="hidden" name="sgstAmount" id="sgstAmount">
                    <input type="hidden" name="igstAmount" id="igstAmount">
                    <input type="hidden" name="actualGroundTotal" id="actualGroundTotal">
                    <input type="hidden" name="groundTotal" id="groundTotal">
                </div>
            </div>
        </form>
    </div>

<!-- Bank Details Modal -->
<div class="modal fade" id="add-bank-details">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Bank Details</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addBankReceiptForm" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="me-3 fw-bold">Mode:</label>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach(['NEFT','RTGS','IMPS','CHEQUE','UPI','CARD'] as $m)
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="mode" value="{{ $m }}" {{ $m === 'UPI' ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ $m }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeNoDiv">
                            <label class="form-label">Cheque No.</label>
                            <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeDateDiv">
                            <label class="form-label">Cheque Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 d-none" id="chequeClearDateDiv">
                            <label class="form-label">Cheque Clear Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Narration</label>
                            <input type="text" class="form-control" name="bankNarration" id="bankNarration" placeholder="Enter Narration">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Add Bank Details</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(function () {

    // Back button confirmation
    $('#backBtn').on('click', function (e) {
        e.preventDefault(); // direct redirect rok do

        const url = $(this).data('url');

        Swal.fire({
            text: "Are you sure you want to go back? Unsaved data will be lost.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "OK",
            cancelButtonText: "Cancel",
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-success me-2',
                cancelButton: 'btn btn-danger'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = url; // OK dabane par hi redirect
            }
            // Cancel par kuch nahi hoga, isi page par rahega
        });
    });

    // ── Today's date ──
    const d = new Date();
    $('#date').val([String(d.getDate()).padStart(2, '0'), String(d.getMonth() + 1).padStart(2, '0'), d.getFullYear()].join('-'));

    let itemCounter = 0;
    let isSameState = true;

    const EMPTY_ROW = '<tr><td colspan="10" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>';
    const SI_URL    = "{{ route('branch.spare-part-purchase.sales-invoice-data') }}";

    // ── TERMS ──
    $('#terms').on('change', function () {
        const terms = $(this).val();
        if (terms === 'Cash') {
            $('#dueDateDiv').hide(); $('#bankBtn').hide(); $('#accountDiv').show(); getAccount('CASH');
        } else if (terms === 'Bank') {
            $('#dueDateDiv').hide(); $('#bankBtn').show(); $('#accountDiv').show(); getAccount('BANK');
        } else {
            $('#dueDateDiv').show(); $('#bankBtn').hide(); $('#accountDiv').hide();
        }
    });

    $('input[name="mode"]').on('change', function () {
        $('#chequeNoDiv, #chequeDateDiv, #chequeClearDateDiv').toggleClass('d-none', $(this).val() !== 'CHEQUE');
    });

    function getAccount(paymentMode) {
        const endpoint = (paymentMode === 'BANK')
            ? "{{ url('branch/create-account/bank-account-list') }}/Branch"
            : "{{ url('branch/create-account/cash-account-list') }}/Branch";

        $.getJSON(endpoint)
            .done(function (list) {
                const $sel = $('#accountId').empty().append('<option value="">Select Account</option>');
                (list || []).forEach(function (c) {
                    $sel.append(`<option value="${c.id}">${c.accountName}</option>`);
                });
            })
            .fail(function () { toastr.error('Failed to load account'); });
    }

    // ═════════════ ITEMS (Sales Invoice) ═════════════
    let ITEMS = {};
    $('#itemData, #m_itemData, #sparepartsalesId').select2({ width: '100%' });

    function renderItemSelect(list, placeholder) {
        ITEMS = {};
        let html = `<option value="">${placeholder}</option>`;
        list.forEach(function (it) {
            const key = 'so_' + it.salesDetailId;
            it.key = key;
            ITEMS[key] = it;
            html += `<option value="${key}">${it.itemName} ( ${it.codeNo || '-'} ) [${it.itemType}] | Pending: ${it.pendingQty}</option>`;
        });
        $('#itemData, #m_itemData').html(html).val('').trigger('change.select2');
    }
    renderItemSelect([], 'Select Sales Invoice first');

    function setSerialUI(isSerial) {
        $('#serialNumber').toggleClass('d-none', !isSerial);
        $('#m_serialWrap').toggleClass('d-none', !isSerial);
        if (!isSerial) $('#serialNumber, #m_serialNumber').val('');
        $('#quantity, #m_quantity').prop('readonly', isSerial);
        if (isSerial) $('#quantity, #m_quantity').val(1);
    }

    function calcNet() {
        const qty  = parseFloat($('#quantity').val()) || 0;
        const rate = parseFloat($('#purchasePrice').val()) || 0;
        if ($('#sparepartitemId').val() && qty > 0 && rate > 0) {
            $('#netAmount').val((qty * rate).toFixed(2));
        } else {
            $('#netAmount').val('');
        }
    }

    function applyItem(key) {
        const it = ITEMS[key];
        if (!it) { resetFormInputs(); return; }

        $('#sparepartitemId').val(it.id);
        $('#salesDetailId').val(it.salesDetailId);
        $('#selectedItemName').val(it.itemName);
        $('#itemCode, #m_itemCode').val(it.codeNo);
        $('#HSNCode, #m_HSNCode').val(it.HSNCode);
        $('#unit, #m_unit').val(it.unit);
        $('#gstPercent, #m_gstPercent').val(it.gst);
        $('#purchasePrice, #m_purchasePrice').val(it.rate);
        $('#quantity, #m_quantity').val('');

        setSerialUI(it.serialNotype === 'Yes');
        $('.pending-info').text(`Invoice Qty: ${it.orderQty} | Received: ${it.receivedQty} | Pending: ${it.pendingQty}`);
        calcNet();
    }

    $('#itemData, #m_itemData').on('change', function () {
        const key = $(this).val();
        $('#itemData, #m_itemData').not(this).val(key).trigger('change.select2');
        $('#addPurchaseForm').removeData('editingIndex');
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        applyItem(key);
    });

    // ═════════════ SALES INVOICE SELECT ═════════════
    $('#sparepartsalesId').on('change', function () {
        const soId = $(this).val();
        clearItemTable();
        resetFormInputs();
        $('#salesInvoiceDate').val('');

        if (!soId) { renderItemSelect([], 'Select Sales Invoice first'); return; }

        $.getJSON(SI_URL, { sparepartsalesId: soId }).done(function (res) {
            const s = res.sparepartSales;
            isSameState = (res.sameState === undefined) ? true : !!res.sameState;
            if (s.date) {
                const p = String(s.date).substring(0, 10).split('-');
                $('#salesInvoiceDate').val(p[2] + '-' + p[1] + '-' + p[0]);
            }
            const list = [];
            (res.details || []).forEach(function (x) {
                const pending = parseFloat(x.pendingQuantity) || 0;
                if (pending <= 0) return;
                list.push({
                    id: x.sparepartitemId, itemName: x.itemName, codeNo: x.codeNo || '',
                    HSNCode: x.HSNCode || '', unit: x.unit || '',
                    gst: x.gstPercent, rate: x.salesPrice,
                    serialNotype: x.serialNotype || 'No',
                    itemType: x.itemType,
                    salesDetailId: x.id,
                    orderQty: parseFloat(x.quantity) || 0,
                    receivedQty: parseFloat(x.receivedQuantity) || 0,
                    pendingQty: pending
                });
            });
            if (!list.length) toastr.info('All items of this invoice are already received.');
            renderItemSelect(list, 'Select Item');
            updateTotals();
        }).fail(function () { toastr.error('Failed to load invoice items'); });
    });

    // ── QTY / SERIAL ──
    $('#quantity, #purchasePrice').on('input change', function () {
        calcNet();
        if (this.id === 'quantity') $('#m_quantity').val($(this).val());
    });
    $('#serialNumber').on('input', function () { $('#m_serialNumber').val($(this).val()); });

    $('#addPurchaseItemMobile').on('click', function () {
        $('#serialNumber').val($('#m_serialNumber').val());
        if (!$('#quantity').prop('readonly')) $('#quantity').val($('#m_quantity').val());
        calcNet();
        $('#addPurchaseItem').trigger('click');
    });

    // Is invoice item ki bill me pehle se add ki hui qty
    function addedQtyFor(it, excludeIdx) {
        let sum = 0;
        $('#purchaseDetailsTable tbody tr[data-index]').each(function () {
            const idx = $(this).data('index');
            if (String(idx) === String(excludeIdx)) return;
            const sd = $(`input[name="items[${idx}][sparepartsalesdetailsId]"]`).val();
            if (String(sd) !== String(it.salesDetailId)) return;
            sum += parseFloat($(`input[name="items[${idx}][quantity]"]`).val()) || 0;
        });
        return sum;
    }

    // ═════════════ ADD / UPDATE ITEM ═════════════
    $('#addPurchaseItem').on('click', function () {
        const key = $('#itemData').val() || $('#m_itemData').val();
        const it  = ITEMS[key];
        if (!it) { toastr.error('Please select an item'); return; }

        const isSerial   = it.serialNotype === 'Yes';
        const serialNo   = isSerial ? $('#serialNumber').val().trim() : '';
        const quantity   = isSerial ? 1 : (parseFloat($('#quantity').val()) || 0);
        const rate       = parseFloat($('#purchasePrice').val()) || 0;
        const gstPercent = parseFloat($('#gstPercent').val()) || 0;
        const netAmount  = parseFloat((quantity * rate).toFixed(2));
        const editingIndex = $('#addPurchaseForm').data('editingIndex');

        if (quantity <= 0) { toastr.error('Please enter a valid quantity'); return; }
        if (rate <= 0)     { toastr.error('Purchase rate is invalid'); return; }

        if (isSerial) {
            if (!serialNo) { toastr.error('Serial number is required for this item'); $('#serialNumber').focus(); return; }
            let dup = false;
            $('#addPurchaseForm input[name$="[serialNo]"]').each(function () {
                const idx = this.name.match(/^items\[(\d+)\]/)[1];
                if (String(idx) === String(editingIndex)) return;
                const sameItem = $(`input[name="items[${idx}][sparepartitemId]"]`).val() == it.id;
                if (sameItem && this.value.toLowerCase() === serialNo.toLowerCase()) dup = true;
            });
            if (dup) { toastr.error('This serial number is already added'); return; }
        }

        // Pending qty check
        const already = addedQtyFor(it, editingIndex);
        if (already + quantity > it.pendingQty + 0.0001) {
            toastr.error('Quantity exceeds pending quantity. Pending: ' + (it.pendingQty - already));
            return;
        }

        if (editingIndex) {
            const $row = $(`#purchaseDetailsTable tbody tr[data-index="${editingIndex}"]`);
            if ($row.length) {
                $row.find('td').eq(4).text(serialNo);
                $row.find('td').eq(5).text(quantity);
                $row.find('td').eq(6).text(rate.toFixed(2));
                $row.find('td').eq(7).text(gstPercent + '%');
                $row.find('td').eq(8).text(netAmount.toFixed(2));

                $(`input[name="items[${editingIndex}][quantity]"]`).val(quantity);
                $(`input[name="items[${editingIndex}][purchasePrice]"]`).val(rate);
                $(`input[name="items[${editingIndex}][gstPercent]"]`).val(gstPercent);
                $(`input[name="items[${editingIndex}][serialNo]"]`).val(serialNo);
                toastr.success('Item updated successfully!');
            }
        } else {
            itemCounter++;
            $('#purchaseDetailsTable tbody tr td[colspan="10"]').parent().remove();
            $('#purchaseDetailsTable tbody').append(
                buildTableRow(itemCounter, it.itemName, it.codeNo, it.HSNCode, it.unit, serialNo, quantity, rate, gstPercent, netAmount)
            );
            appendHiddenFields(itemCounter, it.id, it.salesDetailId, serialNo, quantity, rate, gstPercent, netAmount);
            toastr.success('Item added successfully!');
        }

        updateTotals();
        resetFormInputs();
    });

    // ═════════════ EDIT ROW ═════════════
    $(document).on('click', '.btn-edit-po-item', function () {
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');

        const $row  = $(this).closest('tr');
        const index = $row.data('index');
        $row.addClass('highlight-edit-row');

        const sdId   = $(`input[name="items[${index}][sparepartsalesdetailsId]"]`).val();
        const serial = $(`input[name="items[${index}][serialNo]"]`).val() || '';
        const qty    = $(`input[name="items[${index}][quantity]"]`).val();
        const key    = 'so_' + sdId;

        $('#itemData, #m_itemData').val(key).trigger('change.select2');
        applyItem(key);

        if (!$('#quantity').prop('readonly')) $('#quantity, #m_quantity').val(qty);
        $('#serialNumber, #m_serialNumber').val(serial);
        calcNet();

        $('#addPurchaseForm').data('editingIndex', index);
    });

    // ═════════════ REMOVE ROW ═════════════
    $(document).on('click', '.btn-remove-item', function () {
        const $row = $(this).closest('tr');
        const itemIndex = $row.data('index');

        Swal.fire({
            text: 'Are you sure you want to delete this item?',
            icon: 'question', showCancelButton: true,
            cancelButtonText: 'No', confirmButtonText: 'Yes', buttonsStyling: false,
            customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' }
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $row.remove();
            $(`#addPurchaseForm input[name^="items[${itemIndex}]"]`).remove();
            updateTotals();
            if ($('#purchaseDetailsTable tbody tr').length === 0) {
                $('#purchaseDetailsTable tbody').html(EMPTY_ROW);
            }
        });
    });

    $('#freightCharge, #insurance, #otherCharge').on('input', updateTotals);

    // ═════════════ UPDATE TOTALS ═════════════
    function updateTotals() {
        const freightCharge = parseFloat($('#freightCharge').val()) || 0;
        const insurance     = parseFloat($('#insurance').val())     || 0;
        const otherCharge   = parseFloat($('#otherCharge').val())   || 0;
        const freightInsuranceOther = freightCharge + insurance + otherCharge;

        $('input[name^="items["][name$="][otherChargesPercentage]"],' +
          'input[name^="items["][name$="][otherChargesAmount]"],' +
          'input[name^="items["][name$="][gstAmount]"],' +
          'input[name^="items["][name$="][netAmount]"],' +
          'input[name^="items["][name$="][finalNetAmount]"]').remove();

        const itemsData = [];
        let totalQty = 0, totalPurchasePrice = 0;

        $('#purchaseDetailsTable tbody tr').each(function () {
            if ($(this).find('td[colspan="10"]').length) return;
            const index  = $(this).data('index');
            const qty    = parseFloat($(`input[name="items[${index}][quantity]"]`).val())      || 0;
            const rate   = parseFloat($(`input[name="items[${index}][purchasePrice]"]`).val()) || 0;
            const gstPct = parseFloat($(`input[name="items[${index}][gstPercent]"]`).val())    || 0;
            const lineTotal = qty * rate;
            totalQty += qty;
            totalPurchasePrice += lineTotal;
            itemsData.push({ index, qty, rate, lineTotal, gstPct });
        });

        let totalOtherCharges = 0, totalGstAmount = 0;

        itemsData.forEach(function (item) {
            let otherChargesPercentage = 0, otherChargesAmount = 0, gstAmount = 0;
            let netAmount = item.lineTotal, finalNetAmount = 0;

            if (freightInsuranceOther > 0 && totalPurchasePrice > 0) {
                otherChargesPercentage = (item.lineTotal / totalPurchasePrice) * 100;
                otherChargesAmount     = (freightInsuranceOther * otherChargesPercentage) / 100;
                const taxable          = item.lineTotal + otherChargesAmount;
                gstAmount              = (taxable * item.gstPct) / 100;
                netAmount              = taxable;
                finalNetAmount         = taxable + gstAmount;
                totalOtherCharges     += otherChargesAmount;
            } else {
                gstAmount      = (item.lineTotal * item.gstPct) / 100;
                finalNetAmount = item.lineTotal + gstAmount;
            }
            totalGstAmount += gstAmount;

            otherChargesPercentage = Number(otherChargesPercentage.toFixed(4));
            otherChargesAmount     = Number(otherChargesAmount.toFixed(2));
            gstAmount              = Number(gstAmount.toFixed(2));
            netAmount              = Number(netAmount.toFixed(2));
            finalNetAmount         = Number(finalNetAmount.toFixed(2));

            $('#addPurchaseForm').append(`
                <input type="hidden" name="items[${item.index}][otherChargesPercentage]" value="${otherChargesPercentage}">
                <input type="hidden" name="items[${item.index}][otherChargesAmount]"     value="${otherChargesAmount}">
                <input type="hidden" name="items[${item.index}][gstAmount]"              value="${gstAmount}">
                <input type="hidden" name="items[${item.index}][netAmount]"              value="${netAmount}">
                <input type="hidden" name="items[${item.index}][finalNetAmount]"         value="${finalNetAmount}">
            `);
        });

        const newTaxableValue = totalPurchasePrice + totalOtherCharges;
        const grandTotal      = newTaxableValue + totalGstAmount;
        const roundedTotal    = Math.round(grandTotal);
        const roundOffAmount  = Number((roundedTotal - grandTotal).toFixed(2));

        let cgstAmount = 0, sgstAmount = 0, igstAmount = 0;
        if (isSameState && totalGstAmount > 0) {
            cgstAmount = totalGstAmount / 2;
            sgstAmount = totalGstAmount / 2;
        } else if (totalGstAmount > 0) {
            igstAmount = totalGstAmount;
        }

        $('#totalQuantity').text(totalQty);
        $('#totalAmount').text(totalPurchasePrice.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
        $('#roundAmount').val(roundOffAmount.toFixed(2));

        $('#totalValue').val(totalPurchasePrice.toFixed(2));
        $('#freightInsuranceOther').val(freightInsuranceOther.toFixed(2));
        $('#newTaxbleValue').val(newTaxableValue.toFixed(2));
        $('#gstAmount').val(totalGstAmount.toFixed(2));
        $('#cgstAmount').val(cgstAmount.toFixed(2));
        $('#sgstAmount').val(sgstAmount.toFixed(2));
        $('#igstAmount').val(igstAmount.toFixed(2));
        $('#actualGroundTotal').val(grandTotal.toFixed(2));
        $('#groundTotal').val(roundedTotal);

        const fmt = n => '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2 });
        $('#rhs_totalValue').text(fmt(totalPurchasePrice));
        $('#rhs_freightInsuranceOther').text(fmt(freightInsuranceOther));
        $('#rhs_newTaxableValue').text(fmt(newTaxableValue));
        $('#rhs_gstAmount').text(fmt(totalGstAmount));
        $('#rhs_cgstAmount').text(fmt(cgstAmount));
        $('#rhs_sgstAmount').text(fmt(sgstAmount));
        $('#rhs_igstAmount').text(fmt(igstAmount));
        $('#rhs_grandTotal').text(fmt(roundedTotal));

        if (totalGstAmount <= 0.001) {
            $('#row_gst_total, #row_cgst, #row_sgst, #row_igst').addClass('hidden');
        } else if (igstAmount > 0.001) {
            $('#row_igst').removeClass('hidden');
            $('#row_gst_total, #row_cgst, #row_sgst').addClass('hidden');
        } else {
            $('#row_igst').addClass('hidden');
            $('#row_gst_total, #row_cgst, #row_sgst').removeClass('hidden');
        }
    }

    // ═════════════ FORM VALIDATE + SUBMIT ═════════════
    $('#addPurchaseForm').validate({
        rules: {
            sparepartsalesId: { required: true },
            purchaseDate:     { required: true },
            terms:            { required: true },
            useraccountId:    { required: true },
            dueDate:          { required: function () { return $('#terms').val() === 'Credit'; } },
            purchaseBillNo:   { required: true },
            accountId:        { required: function () { return $('#accountDiv').is(':visible'); } }
        },
        messages: {
            sparepartsalesId: { required: 'Please select sales invoice' },
            purchaseDate:     { required: 'Please select purchase date' },
            terms:            { required: 'Please select terms' },
            useraccountId:    { required: 'Please select party' },
            dueDate:          { required: 'Please select due date' },
            purchaseBillNo:   { required: 'Please enter purchase bill no' },
            accountId:        { required: 'Please select account' }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) { target.removeClass('d-none').html(error.text()); }
            else { error.insertAfter(element); }
        },
        highlight: function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid').addClass('is-valid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            const hasItems = $('#purchaseDetailsTable tbody tr').not(':has(td[colspan="10"])').length > 0;
            if (!hasItems) { toastr.error('Please add at least one item before saving.'); return; }

            const terms = $('#terms').val();
            const mode  = $('input[name="mode"]:checked').val() || '';
            const chequeNo        = $('#chequeNo').val().trim();
            const chequeDate      = $('#chequeDate').val().trim();
            const chequeClearDate = $('#chequeClearDate').val().trim();

            if (terms === 'Bank' && mode === 'CHEQUE' && !chequeNo && !chequeDate && !chequeClearDate) {
                $('#add-bank-details').modal('show');
                return;
            }

            const fd = new FormData(form);
            fd.append('mode', mode);
            fd.append('chequeNo', chequeNo);
            fd.append('chequeDate', chequeDate);
            fd.append('chequeClearDate', chequeClearDate);
            fd.append('bankNarration', $('#bankNarration').val().trim());

            $.ajax({
                url: "{{ route('branch.spare-part-purchase-entry.store') }}",
                method: 'POST', data: fd, contentType: false, processData: false,
                beforeSend: function () { $('#addPurchaseSubmit').prop('disabled', true); },
                success: function (res) {
                    window.toastr?.success(res.message || 'Purchase saved');
                    window.location.href = "{{ route('branch.purchase-spare-part-register') }}";
                },
                error: function (xhr) {
                    let msg = 'Error saving purchase';
                    if (xhr.responseJSON) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function (k) {
                                const el = $(`[name="${k}"]`);
                                const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${el.attr('id') || k}-error`);
                                    if (target.length) { target.removeClass('d-none').text(errMsg); }
                                    else { $(`<span class="text-danger small">${errMsg}</span>`).insertAfter(el); }
                                }
                            });
                            msg = Object.values(errs)[0][0] || xhr.responseJSON.message || msg;
                        } else {
                            msg = xhr.responseJSON.message || msg;
                        }
                    }
                    window.toastr.error(msg);
                },
                complete: function () { $('#addPurchaseSubmit').prop('disabled', false); }
            });
        }
    });

    // ═════════════ HELPERS ═════════════
    function buildTableRow(index, itemName, itemCode, HSNCode, unit, serialNo, qty, rate, gstPct, netAmt) {
        return `<tr data-index="${index}">
                    <td>${itemName}</td>
                    <td>${itemCode}</td>
                    <td>${HSNCode}</td>
                    <td>${unit}</td>
                    <td>${$('<div>').text(serialNo || '').html()}</td>
                    <td class="text-center">${qty}</td>
                    <td class="text-end">${Number(parseFloat(rate).toFixed(2))}</td>
                    <td class="text-center">${gstPct}%</td>
                    <td class="text-end">${Number(parseFloat(netAmt).toFixed(2))}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning btn-edit-po-item me-1" title="Edit"><i class="fa-solid fa-edit"></i></button>
                        <button type="button" class="btn btn-sm btn-danger btn-remove-item"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>`;
    }

    function addHidden(name, value) {
        $('<input type="hidden">').attr({ name: name, value: value ?? '' }).appendTo('#addPurchaseForm');
    }

    function appendHiddenFields(index, itemId, salesDetailId, serialNo, qty, rate, gstPct, netAmt) {
        addHidden(`items[${index}][sparepartitemId]`, itemId);
        addHidden(`items[${index}][sparepartsalesdetailsId]`, salesDetailId);
        addHidden(`items[${index}][serialNo]`, serialNo || '');
        addHidden(`items[${index}][quantity]`, qty);
        addHidden(`items[${index}][purchasePrice]`, rate);
        addHidden(`items[${index}][gstPercent]`, gstPct);
        addHidden(`items[${index}][netAmount]`, netAmt);
    }

    function resetFormInputs() {
        $('#sparepartitemId, #salesDetailId, #selectedItemName, #itemCode, #HSNCode, #unit, #gstPercent, #purchasePrice, #quantity, #netAmount, #serialNumber').val('');
        $('#m_itemCode, #m_HSNCode, #m_unit, #m_gstPercent, #m_purchasePrice, #m_quantity, #m_serialNumber').val('');
        $('#itemData, #m_itemData').val('').trigger('change.select2');
        $('.pending-info').text('');
        setSerialUI(false);
        $('#purchaseDetailsTable tbody tr').removeClass('highlight-edit-row');
        $('#addPurchaseForm').removeData('editingIndex');
    }

    function clearItemTable() {
        itemCounter = 0;
        $('#addPurchaseForm input[name^="items["]').remove();
        $('#purchaseDetailsTable tbody').html(EMPTY_ROW);
        updateTotals();
    }

});
</script>
@endpush