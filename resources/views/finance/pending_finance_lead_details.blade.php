@extends('finance.layouts.app')
@section('title', 'Pending Finance Lead Details')

@php
    $encryptedGroupId = Crypt::encryptString(34);
@endphp
@section('content')
<style>
    .hidden {
        display: none !important;
    }
    /* Add this in your <style> tag or external CSS */
    .highlight-edit-row {
        background-color: #e6e6e6 !important;   /* light yellow */
        border: 2px solid #e6e6e6 !important;   /* yellow border */
        box-shadow: 0 0 8px rgba(223, 220, 214, 0.6);
        transition: all 0.2s ease;
    }

    .highlight-edit-row td {
        background-color: inherit !important;
    }
</style>
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Pending Finance Lead Details</div>
            <a href="{{ route('finance.pending-finance-lead') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="financeForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <input type="hidden" id="leadId" name="leadId" value="{{ $leadData->id }}">

            <div class="card card-body">
                <h5 class="card-title fw-bold text-primary mb-3 border-bottom pb-2">Customer Details</h5>
                <div class="row g-3 purchase-entry p-0">
    
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Customer Name</label>
                        <input type="text" class="form-control require-feild" name="customerName" id="customerName" placeholder="Customer Name" value="{{ $leadData->accountName }}" readonly>
                    </div>
    
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Mobile No</label>
                        <input type="text" class="form-control require-feild" name="mobileNo" id="mobileNo" placeholder="Mobile No" value="{{ $leadData->mobileNo }}" readonly>
                    </div>
    
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">State</label>
                        <input type="text" class="form-control require-feild" placeholder="State" value="{{ $leadData->stateName }}" readonly>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-bold">City</label>
                        <input type="text" class="form-control require-feild" placeholder="City" value="{{ $leadData->cityName }}" readonly>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Address 1</label>
                        <textarea class="form-control require-feild" placeholder="Address 1" disabled>{{ $leadData->address1 }}</textarea>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Address 2</label>
                        <textarea class="form-control require-feild" placeholder="Address 2" disabled>{{ $leadData->address2 }}</textarea>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Pincode</label>
                        <input type="text" class="form-control require-feild" placeholder="Pincode" value="{{ $leadData->pincode }}" readonly>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Contact Person Name</label>
                        <input type="text" class="form-control require-feild" placeholder="Contact Person Name" value="{{ $leadData->contactPersonName }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="text" class="form-control require-feild" placeholder="Email" value="{{ $leadData->email }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Bank Account Number</label>
                        <input type="text" class="form-control require-feild" placeholder="Bank Account Number" value="{{ $leadData->bankAccountNumber }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Bank Name</label>
                        <input type="text" class="form-control require-feild" placeholder="Bank Name" value="{{ $leadData->bankName }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">IFSC Code</label>
                        <input type="text" class="form-control require-feild" placeholder="IFSC Code" value="{{ $leadData->ifscCode }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Branch Name</label>
                        <input type="text" class="form-control require-feild" placeholder="Branch Name" value="{{ $leadData->branchName }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Pan No</label>
                        <input type="text" class="form-control require-feild" placeholder="Pan No" value="{{ $leadData->panNo }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">GST No</label>
                        <input type="text" class="form-control require-feild" placeholder="GST" value="{{ $leadData->GSTNo }}" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Aadhar Card No</label>
                        <input type="text" class="form-control require-feild" placeholder="Pan No" value="{{ $leadData->aadharCardNo }}" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Pan Card Image</label>
                        <div id="panImage">
                            <img src="{{ $leadData->panImage ? asset($leadData->panImage) : '' }}" 
                                class="account-preview-img {{ $leadData->panImage ? '' : 'd-none' }}" 
                                style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                onclick="openLightbox(this.src)">
                            @if($leadData->panImage)
                                <a href="{{ asset($leadData->panImage) }}" download class="btn btn-sm btn-outline-primary mt-1">
                                    <i class="ti ti-download"></i> Download
                                </a>
                            @else
                                <span class="text-muted small">No image uploaded</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Aadhar Card Image</label>
                        <div id="aadharImage">
                            <img src="{{ $leadData->aadharImage ? asset($leadData->aadharImage) : '' }}" 
                                class="account-preview-img {{ $leadData->aadharImage ? '' : 'd-none' }}" 
                                style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                onclick="openLightbox(this.src)">
                            @if($leadData->aadharImage)
                                <a href="{{ asset($leadData->aadharImage) }}" download class="btn btn-sm btn-outline-primary mt-1">
                                    <i class="ti ti-download"></i> Download
                                </a>
                            @else
                                <span class="text-muted small">No image uploaded</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Light Bill Image</label>
                        <div id="lightBillImage">
                            <img src="{{ $leadData->lightBillImage ? asset($leadData->lightBillImage) : '' }}" 
                                class="account-preview-img {{ $leadData->lightBillImage ? '' : 'd-none' }}" 
                                style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                onclick="openLightbox(this.src)">
                            @if($leadData->lightBillImage)
                                <a href="{{ asset($leadData->lightBillImage) }}" download class="btn btn-sm btn-outline-primary mt-1">
                                    <i class="ti ti-download"></i> Download
                                </a>
                            @else
                                <span class="text-muted small">No image uploaded</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Other Document</label>
                        <div id="otherDocument">
                            <img src="{{ $leadData->otherDocument ? asset($leadData->otherDocument) : '' }}" 
                                class="account-preview-img {{ $leadData->otherDocument ? '' : 'd-none' }}" 
                                style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                onclick="openLightbox(this.src)">
                            @if($leadData->otherDocument)
                                <a href="{{ asset($leadData->otherDocument) }}" download class="btn btn-sm btn-outline-primary mt-1">
                                    <i class="ti ti-download"></i> Download
                                </a>
                            @else
                                <span class="text-muted small">No image uploaded</span>
                            @endif
                        </div>
                    </div>
    
                </div>
            </div>
            <!-- Top Form Fields -->

            <div class="card card-body">
                <div class="row g-3 purchase-entry p-0">
                    <h5 class="card-title fw-bold text-primary mb-3 border-bottom pb-2">Quotation Finance Details</h5>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Done By</label>
                        <input type="text" class="form-control" name="financeLedgerName" id="financeLedgerName" placeholder="Finance" value="{{ $leadData->financeLedgerName }}" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Scheme</label>
                        <input type="text" class="form-control" name="schemeName" id="schemeName" placeholder="Scheme" value="{{ $leadData->schemeName }}" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Loan ROI</label>
                        <input type="number" class="form-control" name="loanROI" id="loanROI" placeholder="Enter LOAN ROI" value="{{ $leadData->loanROI }}" readonly>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Margin Money (Down Payment)</label>
                        <input type="number" class="form-control" name="marginMoney" id="marginMoney" placeholder="Enter Margin Money" value="{{ $leadData->marginMoney }}" readonly>
                        <div id="add-marginMoney-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Amount</label>
                        <input type="number" class="form-control" name="financeAmount" id="financeAmount" placeholder="Enter Amount" value="{{ $leadData->financeAmount }}" readonly>
                        <div id="add-financeAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">EMI</label>
                        <input type="number" class="form-control" name="emiAmount" id="emiAmount" placeholder="Enter EMI Amount" value="{{ $leadData->emiAmount }}" readonly>
                        <div id="add-emiAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Tenure (Months)</label>
                        <input type="number" class="form-control" name="tenureInMonth" id="tenureInMonth" placeholder="Enter Tenure months" value="{{ $leadData->tenureInMonth }}" readonly>
                        <div id="add-tenureInMonth-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Processing Charge</label>
                        <input type="number" class="form-control" name="processingCharge" id="processingCharge" placeholder="Enter Processing Charge" value="{{ $leadData->processingCharge }}" readonly>
                        <div id="add-processingCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Stamp Duty</label>
                        <input type="number" class="form-control" name="stampDuty" id="stampDuty" placeholder="Enter Stamp Duty" value="{{ $leadData->stampDuty }}" readonly>
                        <div id="add-stampDuty-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Do Charge</label>
                        <input type="number" class="form-control" name="doCharge" id="doCharge" placeholder="Enter Do Charge" value="{{ $leadData->doCharge }}" readonly>
                        <div id="add-doCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Other Charge</label>
                        <input type="number" class="form-control" name="otherCharge" id="otherCharge" placeholder="Enter Other Charge" value="{{ $leadData->otherCharge }}" readonly>
                        <div id="add-otherCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>

            </div>

            <div class="card card-body">
                <div class="row g-3 purchase-entry p-0">
                    <h5 class="card-title fw-bold text-primary mb-3 border-bottom pb-2">Final Finance Details</h5>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Scheme</label>
                        <select class="form-select select2" name="finalFinanceschemeId" id="finalFinanceschemeId">
                            <option value="">Select Finance Scheme</option>
                            @foreach($financeschemeList as $financescheme)
                                <option value="{{ $financescheme->id }}" {{ $bookingData->finalFinanceschemeId == $financescheme->id ? 'selected' : '' }}>{{ $financescheme->schemeName }}</option>
                            @endforeach
                        </select>
                        <div id="add-finalFinanceschemeId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Quotation Amount</label>
                        <input type="number" class="form-control" name="totalAmountFinance" id="totalAmountFinance" placeholder="Enter Quotation Amount" value="{{ $leadData->totalAmount }}" readonly>
                        <div id="add-totalAmountFinance-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Loan ROI</label>
                        <input type="number" class="form-control" name="finalLoanROI" id="finalLoanROI" placeholder="Enter LOAN ROI" value="{{ ($bookingData->finalLoanROI ?? 0) > 0 ? $bookingData->finalLoanROI : '' }}" readonly>
                        <div id="add-finalLoanROI-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Margin Money (Down Payment)</label>
                        <input type="number" class="form-control" name="finalMarginMoney" id="finalMarginMoney" placeholder="Enter Margin Money" value="{{ ($bookingData->finalMarginMoney ?? 0) > 0 ? $bookingData->finalMarginMoney : '' }}">
                        <div id="add-finalMarginMoney-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Amount</label>
                        <input type="number" class="form-control" name="finalFinanceAmount" id="finalFinanceAmount" placeholder="Enter Amount" value="{{ ($bookingData->finalFinanceAmount ?? 0) > 0 ? $bookingData->finalFinanceAmount : '' }}">
                        <div id="add-finalFinanceAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">EMI</label>
                        <input type="number" class="form-control" name="finalEmiAmount" id="finalEmiAmount" placeholder="Enter EMI Amount" value="{{ ($bookingData->finalEmiAmount ?? 0) > 0 ? $bookingData->finalEmiAmount : '' }}" readonly>
                        <div id="add-finalEmiAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Tenure (Months)</label>
                        <input type="number" class="form-control" name="finalTenureInMonth" id="finalTenureInMonth" placeholder="Enter Tenure months" value="{{ ($bookingData->finalTenureInMonth ?? 0) > 0 ? $bookingData->finalTenureInMonth : '' }}" readonly>
                        <div id="add-finalTenureInMonth-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Processing Charge</label>
                        <input type="number" class="form-control" name="finalProcessingCharge" id="finalProcessingCharge" placeholder="Enter Processing Charge" readonly value="{{ ($bookingData->finalProcessingCharge ?? 0) > 0 ? $bookingData->finalProcessingCharge : '' }}">
                        <div id="add-finalProcessingCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Stamp Duty</label>
                        <input type="number" class="form-control" name="finalStampDuty" id="finalStampDuty" placeholder="Enter Stamp Duty" value="{{ ($bookingData->finalStampDuty ?? 0) > 0 ? $bookingData->finalStampDuty : '' }}" readonly >
                        <div id="add-finalStampDuty-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Do Charge</label>
                        <input type="number" class="form-control" name="finalDoCharge" id="finalDoCharge" placeholder="Enter Do Charge" value="{{ ($bookingData->finalDoCharge ?? 0) > 0 ? $bookingData->finalDoCharge : '' }}" readonly>
                        <div id="add-finalDoCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Other Charge</label>
                        <input type="number" class="form-control" name="finalOtherCharge" id="finalOtherCharge" placeholder="Enter Other Charge" value="{{ ($bookingData->finalOtherCharge ?? 0) > 0 ? $bookingData->finalOtherCharge : '' }}" readonly>
                        <div id="add-finalOtherCharge-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Finance Invoice Amount</label>
                        <input type="number" class="form-control" name="financeInvoiceAmount" id="financeInvoiceAmount" placeholder="Finance Invoice Amount" readonly>
                        <div id="add-financeInvoiceAmount-error" class="invalid-feedback d-none"></div>
                    </div>
                    <!-- <div class="col-lg-3 mb-3">
                        <label class="form-label">Do Letter</label>
                        <input type="file" class="form-control" name="doLetter" id="doLetter" accept="image/*">
                        <div class="account-image-preview-wrapper mt-2 d-none" id="doLetterWrapper">
                            <img id="view_doLetter" class="account-preview-img" style="max-width:100%; max-height:120px; border-radius:6px;">
                        </div>
                        <div id="add-doLetter-error" class="invalid-feedback d-none"></div>
                    </div> -->
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Do Letter</label>
                        <input type="file"
                            class="form-control"
                            name="doLetter"
                            id="doLetter"
                            accept="image/*">

                        {{-- Existing uploaded file preview --}}
                        @if(!empty($bookingData->doLetter))
                            <div class="mt-2" id="existingDoLetterWrapper">
                                <a href="{{ asset($bookingData->doLetter) }}"
                                target="_blank"
                                class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-eye"></i> View
                                </a>
                            </div>
                        @endif

                        {{-- Preview for newly selected file --}}
                        <div class="account-image-preview-wrapper mt-2 d-none" id="doLetterWrapper">
                            <img id="view_doLetter"
                                class="account-preview-img"
                                style="max-width:100%; max-height:120px; border-radius:6px;">
                        </div>

                        <div id="add-doLetter-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Assign Status</label>
                        <select class="form-select select2" id="financeStatus" name="financeStatus">
                            <option value="0" {{ $leadData->financeStatus == 0 ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ $leadData->financeStatus == 1 ? 'selected' : '' }}>Reject</option>
                            <option value="2" {{ $leadData->financeStatus == 2 ? 'selected' : '' }}>Approved</option>
                        </select>
                        <div id="add-financeStatus-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>

                <div class="row justify-content-center mt-5">
                    <div class="col-lg-3 d-flex justify-content-center">
                        <button type="submit" id="addPurchaseSubmit" class="btn btn-primary px-4">Save</button>
                    </div>
                </div>
            </div>

        </form>
    </div>

@endsection

@push('scripts')

<script>
    $(function() {

        $('#finalFinanceschemeId').on('change', function() {
            const financeschemeId = $(this).val();
            if (!financeschemeId) return;

            $.ajax({
                url: "/finance/get-finance-scheme/" + financeschemeId,
                type: "GET",
                success: function(res) {

                    $('#finalLoanROI').val(res.data.loanROI);
                    $('#finalProcessingCharge').val(res.data.processingCharge);
                    $('#finalStampDuty').val(res.data.stampDuty);
                    $('#finalDoCharge').val(res.data.doCharge);
                    $('#finalOtherCharge').val(res.data.otherCharge);
                    $('#finalTenureInMonth').val(res.data.emiMonth);

                    var financeAmount = $('#totalAmountFinance').val();
                    $('#finalFinanceAmount').val(financeAmount);
                    $('#finalMarginMoney').val(0);

                    var tenure = res.data.emiMonth;

                    if (financeAmount > 0 && tenure > 0) {
                        let emi = financeAmount / tenure;

                        $('#finalEmiAmount').val(Math.ceil(emi)); // round up
                    }

                    calculateFinanceInvoiceAmount();

                }
            });
        });

        function calculateFinanceInvoiceAmount() {

            let totalAmountFinance = parseFloat($('#totalAmountFinance').val()) || 0;
            let processingCharge  = parseFloat($('#finalProcessingCharge').val()) || 0;
            let stampDuty         = parseFloat($('#finalStampDuty').val()) || 0;
            let doCharge          = parseFloat($('#finalDoCharge').val()) || 0;
            let otherCharge       = parseFloat($('#finalOtherCharge').val()) || 0;

            let financeInvoiceAmount =
                totalAmountFinance +
                processingCharge +
                stampDuty +
                doCharge +
                otherCharge;

            $('#financeInvoiceAmount').val(financeInvoiceAmount.toFixed(2));
        }

        function calculateFinanceValues(type = '') {

            let totalAmountFinance = parseFloat($('#totalAmountFinance').val()) || 0;

            if (type === 'margin') {

                let marginMoney = parseFloat($('#finalMarginMoney').val()) || 0;

                if (marginMoney > totalAmountFinance) {
                    marginMoney = totalAmountFinance;
                    $('#finalMarginMoney').val(marginMoney);
                }

                $('#finalFinanceAmount').val(totalAmountFinance - marginMoney);

            } else if (type === 'finance') {

                let financeAmount = parseFloat($('#finalFinanceAmount').val()) || 0;

                if (financeAmount > totalAmountFinance) {
                    financeAmount = totalAmountFinance;
                    $('#finalFinanceAmount').val(financeAmount);
                }

                $('#finalMarginMoney').val(totalAmountFinance - financeAmount);

            } else {

                // Default Load
                $('#finalFinanceAmount').val(totalAmountFinance);
                $('#finalMarginMoney').val(0);
            }

            // EMI Recalculate
            let financeAmount = parseFloat($('#finalFinanceAmount').val()) || 0;
            let tenure = parseFloat($('#finalTenureInMonth').val()) || 0;

            if (financeAmount > 0 && tenure > 0) {
                $('#finalEmiAmount').val(Math.ceil(financeAmount / tenure));
            } else {
                $('#finalEmiAmount').val('');
            }
        }

        // Margin Money Change
        $('#finalMarginMoney').on('input', function () {
            calculateFinanceValues('margin');
        });

        // Finance Amount Change
        $('#finalFinanceAmount').on('input', function () {
            calculateFinanceValues('finance');
        });

        const existingDoLetter = @json($bookingData->doLetter ?? '');

        // Add validation
        $('#financeForm').validate({
            rules: {
                doLetter: {
                    required: function () {
                        // Required only when no file is already uploaded
                        return existingDoLetter === '';
                    }
                },
                finalFinanceschemeId: {
                    required: true
                },
                finalLoanROI: {
                    required: true,
                    number: true,
                },
                finalMarginMoney: {
                    required: true,
                    number: true,
                },
                finalFinanceAmount: {
                    required: true,
                    number: true,
                },
                finalEmiAmount: {
                    required: true,
                    number: true,
                },
                finalTenureInMonth: {
                    required: true,
                    number: true,
                },
                finalProcessingCharge: {
                    required: true,
                    number: true,
                },
                finalStampDuty: {
                    required: true,
                    number: true,
                },
                finalDoCharge: {
                    required: true,
                    number: true,
                },
                finalOtherCharge: {
                    required: true,
                    number: true,
                },
                financeStatus: {
                    required: true,
                },
            },
            messages: {
                doLetter: {
                    required: "Please select do letter"
                },
                finalFinanceschemeId: {
                    required: "Please select finance scheme"
                },
                fianlLoanROI: {
                    required: "Please enter loan ROI",
                    number: "Please enter only number"
                },
                finalMarginMoney: {
                    required: "Please enter margin money",
                    number: "Please enter only number"
                },
                finalFinanceAmount: {
                    required: "Please enter finance amount",
                    number: "Please enter only number"
                },
                finalEmiAmount: {
                    required: "Please enter emi amount",
                    number: "Please enter only number"
                },
                finalTenureInMonth: {
                    required: "Please enter tenure month",
                    number: "Please enter only number"
                },
                finalProcessingCharge: {
                    required: "Please enter processing charge",
                    number: "Please enter only number"
                },
                finalStampDuty: {
                    required: "Please enter stamp duty",
                    number: "Please enter only number"
                },
                finalDoCharge: {
                    required: "Please enter do charge",
                    number: "Please enter only number"
                },
                finalOtherCharge: {
                    required: "Please enter other charge",
                    number: "Please enter only number"
                },
                financeStatus: {
                    required: "Please select status",
                },
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function(error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#add-${id}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);

                $.ajax({
                    url: "{{ route('finance.pending-finance-lead.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#leadSaveBtn').prop('disabled', true);
                    },
                    success: function(res) {

                        // Reset all forms
                        form.reset();

                        // Clear validation
                        $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                        if (res?.success) {
                            toastr.success(res.success);
                        } else {
                            toastr.success("Data saved successfully.");
                        }

                        setTimeout(function () {
                            window.location.href = "{{ route('finance.pending-finance-lead') }}";
                        }, 700);
                    },

                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;

                            Object.keys(errs).forEach(function(field) {
                                const el = $(`[name="${field}"]`);
                                if (el.length) {
                                    el.addClass("is-invalid");

                                    let errBox = $(`#${el.attr("id")}-error`);
                                    if (!errBox.length) {
                                        errBox = $(`<span class="text-danger small"></span>`).insertAfter(el);
                                    }
                                    errBox.text(errs[field][0]).removeClass("d-none");
                                }
                            });
                        } else {
                            toastr.error("Something went wrong.");
                        }
                    },

                    complete: function() {
                        $("#leadSaveBtn").prop("disabled", false);
                    }
                });

            } // submitHandler
        });

        function handleImageField(inputId, previewId, downloadId, wrapperId) {
            $('#' + inputId).on('change', function () {
                const file = this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#' + previewId).attr('src', e.target.result);
                    $('#' + downloadId).attr('href', e.target.result);
                    $('#' + wrapperId).removeClass('d-none');
                };
                reader.readAsDataURL(file);
            });
        }

        handleImageField('doLetter', 'view_doLetter', 'download_doLetter', 'doLetterWrapper');


    }); // end ready
</script>
@endpush