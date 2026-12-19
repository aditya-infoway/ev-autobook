@extends('broker.layouts.app')
@section('title', 'Exchange Details')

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
    .account-preview-pdf-box {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fdf2f2;
        color: #dc3545 !important;
        text-decoration: none;
        min-width: 80px;
    }
    .account-preview-pdf-box:hover { background: #fbe5e5; }
    .account-preview-pdf-box i { font-size: 28px; }
    .account-preview-pdf-box span { font-size: 11px; margin-top: 4px; color: #555; }
</style>
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Exchange Details</div>
            <a href="{{ route('broker.exchange-lead') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="leadForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <input type="hidden" id="leadId" name="leadId" value="{{ $leadData->id }}">

            <div class="card card-body">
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
                        <label class="form-label fw-bold">City</label>
                        <input type="text" class="form-control require-feild" name="cityName" id="cityName" placeholder="City" value="{{ $leadData->cityName }}" readonly>
                    </div>
    
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Existing Customer Model</label>
                        <input class="form-control" name="existingCustomerModel" id="existingCustomerModel" placeholder="Enter Customer Model" value="{{ $leadData->existingCustomerModel }}" readonly>
                        <div id="add-existingCustomerModel-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Existing Customer Variant</label>
                        <input class="form-control" name="existingCustomerVariant" id="existingCustomerVariant" placeholder="Enter Customer Variant" value="{{ $leadData->existingCustomerVariant }}" readonly>
                        <div id="add-existingCustomerVariant-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Existing Vehicle Year</label>
                        <input class="form-control" name="existingVehicleYear" id="existingVehicleYear" placeholder="Enter Existing Vehicle Year" value="{{ $leadData->existingVehicleYear }}" readonly>
                        <div id="add-existingVehicleYear-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Customer Expected Price for Existing Vehicle</label>
                        <input class="form-control" name="customerExpectedPrice" id="customerExpectedPrice" placeholder="Enter Expected Price" value="{{ $leadData->customerExpectedPrice }}" readonly>
                        <div id="add-customerExpectedPrice-error" class="invalid-feedback d-none"></div>
                    </div>
    
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">RTO No</label>
                        <input class="form-control" name="rtoNo" id="rtoNo" placeholder="Enter RTO No" value="{{ $leadData->rtoNo }}" readonly>
                        <div id="add-rtoNo-error" class="invalid-feedback d-none"></div>
                    </div>
    
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">RC Book Image</label>
                        @if($leadData->rcBookImage)
                            @if(Str::endsWith($leadData->rcBookImage, '.pdf'))
                                <div class="mt-2">
                                    <a href="{{ asset($leadData->rcBookImage) }}" target="_blank" class="account-preview-pdf-box">
                                        <i class="fa fa-file-pdf"></i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ asset($leadData->rcBookImage) }}"
                                        class="account-preview-img"
                                        style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            @endif
                        @else
                            <span class="text-muted small">No file uploaded</span>
                        @endif
                    </div>

                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Left Side Image</label>
                        @if($leadData->leftImage)
                            @if(Str::endsWith($leadData->leftImage, '.pdf'))
                                <div class="mt-2">
                                    <a href="{{ asset($leadData->leftImage) }}" target="_blank" class="account-preview-pdf-box">
                                        <i class="fa fa-file-pdf"></i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ asset($leadData->leftImage) }}"
                                        class="account-preview-img"
                                        style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            @endif
                        @else
                            <span class="text-muted small">No file uploaded</span>
                        @endif
                    </div>

                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Right Side Image</label>
                        @if($leadData->rightImage)
                            @if(Str::endsWith($leadData->rightImage, '.pdf'))
                                <div class="mt-2">
                                    <a href="{{ asset($leadData->rightImage) }}" target="_blank" class="account-preview-pdf-box">
                                        <i class="fa fa-file-pdf"></i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ asset($leadData->rightImage) }}"
                                        class="account-preview-img"
                                        style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            @endif
                        @else
                            <span class="text-muted small">No file uploaded</span>
                        @endif
                    </div>

                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Top Side Image</label>
                        @if($leadData->topImage)
                            @if(Str::endsWith($leadData->topImage, '.pdf'))
                                <div class="mt-2">
                                    <a href="{{ asset($leadData->topImage) }}" target="_blank" class="account-preview-pdf-box">
                                        <i class="fa fa-file-pdf"></i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ asset($leadData->topImage) }}"
                                        class="account-preview-img"
                                        style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            @endif
                        @else
                            <span class="text-muted small">No file uploaded</span>
                        @endif
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Bottom Side Image</label>
                        @if($leadData->bottomImage)
                            @if(Str::endsWith($leadData->bottomImage, '.pdf'))
                                <div class="mt-2">
                                    <a href="{{ asset($leadData->bottomImage) }}" target="_blank" class="account-preview-pdf-box">
                                        <i class="fa fa-file-pdf"></i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ asset($leadData->bottomImage) }}"
                                        class="account-preview-img"
                                        style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            @endif
                        @else
                            <span class="text-muted small">No file uploaded</span>
                        @endif
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Meter Image</label>
                        @if($leadData->meterImage)
                            @if(Str::endsWith($leadData->meterImage, '.pdf'))
                                <div class="mt-2">
                                    <a href="{{ asset($leadData->meterImage) }}" target="_blank" class="account-preview-pdf-box">
                                        <i class="fa fa-file-pdf"></i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <img src="{{ asset($leadData->meterImage) }}"
                                        class="account-preview-img"
                                        style="max-width:100%; max-height:120px; border-radius:6px; cursor:pointer;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            @endif
                        @else
                            <span class="text-muted small">No file uploaded</span>
                        @endif
                    </div>
    
                </div>
            </div>
            <!-- Top Form Fields -->

            <div class="card card-body">
                <div class="row g-3 purchase-entry p-0">
    
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Market Price</label>
                        <input type="text" class="form-control require-feild" name="marketPrice" id="marketPrice" placeholder="Enter Market Price" value="{{ ($leadData->marketPrice ?? 0) > 0 ? $leadData->marketPrice : '' }}">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Difference Amount</label>
                        <input type="text" class="form-control require-feild" name="differenceAmount" id="differenceAmount" placeholder="Difference Amount" readonly>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-bold">Assign Status</label>
                        <select class="form-select select2" id="brokerStatus" name="brokerStatus">
                            <option value="0" {{ $leadData->brokerStatus == 0 ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ $leadData->brokerStatus == 1 ? 'selected' : '' }}>Reject</option>
                            <option value="2" {{ $leadData->brokerStatus == 2 ? 'selected' : '' }}>Approved</option>
                        </select>
                        <div id="add-brokerStatus-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-lg-3 mb-3">
                        <label class="me-3 fw-bold">Payment Mode:</label>
                        <div class="d-flex">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="paymentMode" id="paymentModeBANK" value="CASH" checked>
                                <label class="form-check-label" for="paymentModeBANK">CASH</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMode" id="paymentModeBANK" value="BANK">
                                <label class="form-check-label" for="paymentModeBANK">BANK</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label">Select Account</label>
                        <select class="form-select" name="accountId" id="accountId">
                            <option value="">Select Account</option>
                        </select>
                        <div id="add-accountId-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3 d-none" id="modeDiv">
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
                    <div class="col-lg-3 mb-3 d-none" id="chequeNoDiv">
                        <label class="form-label">Cheque No.</label>
                        <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                        <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3 d-none" id="chequeDateDiv">
                        <label class="form-label">Cheque Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>
                        </div>
                        <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                    </div>
                    <div class="col-lg-3 mb-3 d-none" id="chequeClearDateDiv">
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
                        <label class="form-label">Narration</label>
                        <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                        <div id="add-narration-error" class="invalid-feedback d-none"></div>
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

        function calculateDifferenceAmount() {
            let marketPrice = parseFloat($('#marketPrice').val()) || 0;
            let customerExpected = parseFloat('{{ $leadData->customerExpectedPrice }}') || 0;

            let difference = customerExpected - marketPrice;

            if(marketPrice > 0){
                $('#differenceAmount').val(difference);
            }else{
                $('#differenceAmount').val('');
            }
        }

        // Run calculation when market price changes
        $('#marketPrice').on('input', function () {
            calculateDifferenceAmount();
        });

        // Run calculation once when page loads
        calculateDifferenceAmount();

        $('input[name="paymentMode"]').on('change', function() {
            var paymentMode = $(this).val();
            if (paymentMode == 'BANK') {
                $('#modeDiv').removeClass('d-none');
            } else {
                $('#modeDiv').addClass('d-none');
                $('#chequeNoDiv').addClass('d-none');
                $('#chequeDateDiv').addClass('d-none');
                $('#chequeClearDateDiv').addClass('d-none');
            }

            getAccount(paymentMode);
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

        let ACCOUNT_OPTIONS = []; // array of {id, accountName}
        function getAccount(paymentMode) {
            if (paymentMode == 'BANK') {
                groupId = 1;
            } else {
                groupId = 4;
            }

            return $.getJSON("{{ url('broker/create-account/group-account-list') }}/" + groupId)
                .done(function(list) {
                    ACCOUNT_OPTIONS = list || [];
                    const addSel = $('#accountId');
                    addSel.empty().append('<option value="">Select Account</option>');
                    ACCOUNT_OPTIONS.forEach(function(c) {
                        const opt = `<option value="${c.id}">${c.accountName}</option>`;
                        addSel.append(opt);
                    });
                }).fail(function() {
                    toastr.error('Failed to load account');
                });
        }

        // call once on page load
        getAccount('CASH');

        // Add validation
        $('#leadForm').validate({
            rules: {
                marketPrice: {
                    required: true,
                    number: true,
                },
                differenceAmount: {
                    required: true,
                    number: true,
                },
                brokerStatus: {
                    required: true,
                },
            },
            messages: {
                marketPrice: {
                    required: "Please enter market price",
                    number: "Please enter only number"
                },
                differenceAmount: {
                    required: "Please enter difference amount",
                    number: "Please enter only number"
                },
                brokerStatus: {
                    required: "Please select broker status"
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
                    url: "{{ route('broker.exchange-lead.store') }}",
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
                            window.location.href = "{{ route('broker.exchange-lead') }}";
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


    }); // end ready
</script>
@endpush