@extends('mainbranch.layouts.app')
@section('title', 'Create Sales Invoice')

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
</style>
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Create Sales Invoice</div>
            <a href="{{ route('main-branch.sales-invoice') }}" id="backBtn" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="invoiceForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                <div class="col-lg-3">
                    <label class="form-label">Select Booking No</label>
                    <select class="form-select select2" id="leadId" name="leadId">
                        <option value="">Select Booking No</option>
                        @foreach($bookingList as $booking)
                            <option value="{{ $booking->id }}">  <strong>{{ $booking->bookingNo }}</strong> ({{ $booking->accountName }} - {{ $booking->mobileNo }}) </option>
                        @endforeach
                    </select>
                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Model</label>
                    <input type="text" class="form-control require-feild" name="modelName" id="modelName" placeholder="Model" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Variant</label>
                    <input type="text" class="form-control require-feild" name="variantName" id="variantName" placeholder="Variant" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Colour</label>
                    <input type="text" class="form-control require-feild" name="colourName" id="colourName" placeholder="Colour" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Chassis No</label>
                    <input type="text" class="form-control require-feild" name="chassisNo" id="chassisNo" placeholder="Chassis No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Battery No</label>
                    <input type="text" class="form-control require-feild" name="batteryNo" id="batteryNo" placeholder="Battery No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Charger No</label>
                    <input type="text" class="form-control require-feild" name="chargerNo" id="chargerNo" placeholder="Charger No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Motor No</label>
                    <input type="text" class="form-control require-feild" name="motorNo" id="motorNo" placeholder="Motor No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Key No</label>
                    <input type="text" class="form-control require-feild" name="keyNo" id="keyNo" placeholder="Key No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Customer Name</label>
                    <input type="text" class="form-control require-feild" name="accountName" id="accountName" placeholder="Customer Name" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Mobile No</label>
                    <input type="text" class="form-control require-feild" name="mobileNo" id="mobileNo" placeholder="Mobile No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">City</label>
                    <input type="text" class="form-control require-feild" name="cityName" id="cityName" placeholder="City" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Invoice No</label>
                    <input type="text" class="form-control require-feild" name="invoiceNo" id="invoiceNo" placeholder="Invoice No" value="{{ $invoiceNo }}" readonly>
                </div>
                <div class="col-lg-3">
                   <label class="form-label">Invoice Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="invoiceDate" name="invoiceDate">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-invoiceDate-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Invoice Amount</label>
                    <input type="text" class="form-control require-feild" name="invoiceAmount" id="invoiceAmount" placeholder="Invoice Amount" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Received Payment</label>
                    <input type="text" class="form-control require-feild" name="receivedPayment" id="receivedPayment" placeholder="Received Payment" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Pending Amount</label>
                    <input type="text" class="form-control require-feild" name="pendingAmount" id="pendingAmount" placeholder="Pending Amount" readonly>
                </div>

            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="addInvoiceSubmit" class="btn btn-primary px-4">Generate Invoice</button>
                </div>
            </div>

        </form>

    </div>

    @endsection

    @push('scripts')

    <script>
        $(function() {

            $('#leadId').select2({
            templateResult: formatBooking,
            templateSelection: formatBooking
        });

        function formatBooking(option) {
            if (!option.id) {
                return option.text;
            }

            let text = option.text;
            let bookingNo = text.split('(')[0].trim();
            let remaining = text.substring(bookingNo.length);

            return $(
                '<span><strong>' + bookingNo + '</strong> ' + remaining + '</span>'
            );
        }

        $('#leadId').on('change', function () {
            const leadId = $(this).val();
            if (!leadId) return;

            $.ajax({
                url: "/main-branch/get-booking-details/"+leadId,
                type: "GET",
                success: function (res) {

                    $('#modelName').val(res.data.modelName);
                    $('#variantName').val(res.data.variantName);
                    $('#colourName').val(res.data.colourName);
                    $('#accountName').val(res.data.accountName);
                    $('#mobileNo').val(res.data.mobileNo);
                    $('#cityName').val(res.data.cityName);
                    $('#chassisNo').val(res.data.chassisNo);
                    $('#batteryNo').val(res.data.batteryNo);
                    $('#keyNo').val(res.data.keyNo);
                    $('#motorNo').val(res.data.motorNo);
                    $('#chargerNo').val(res.data.chargerNo);
                    
                    $('#invoiceAmount').val(res.data.invoiceAmount);

                    $('#receivedPayment').val(res.receivedPayment);

                    var pendingAmount = res.data.invoiceAmount - res.receivedPayment;
                    $('#pendingAmount').val(pendingAmount);
                    
                }
            });
        });

         // Add validation
        $('#invoiceForm').validate({
            rules: {
                leadId: {
                    required: true
                },
                invoiceNo: {
                    required: true
                },
                invoiceDate: {
                    required: true
                },
            },
            messages: {
                leadId: {
                    required: "Please select booking no"
                },
                invoiceNo: {
                    required: "Please select invoice no"
                },
                invoiceDate: {
                    required: "Please select invoice date"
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
                    url: "{{ route('main-branch.sales-invoice.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addInvoiceSubmit').prop('disabled', true);
                    },
                    success: function(res) {

                        // Clear validation
                        $("form .is-valid, form .is-invalid").removeClass("is-valid is-invalid");

                        if (res?.success) {
                            toastr.success(res.success);
                        } else {
                            toastr.success("Data saved successfully.");
                        }

                        setTimeout(function () {
                            window.location.href = "{{ route('main-branch.sales-invoice') }}";
                        }, 700);
                    },

                    error: function(xhr) {
                        let msg = "Error saving purchase";

                        // Try parse JSON
                        if (xhr.responseJSON) {
                            const json = xhr.responseJSON;

                            // 422 validation errors
                            if (xhr.status === 422 && json.errors) {
                                const errs = json.errors;

                                Object.keys(errs).forEach(function(k) {
                                    const el = $(`[name="${k}"]`);
                                    const errMsg = Array.isArray(errs[k]) ? errs[k][0] : errs[k];

                                    if (el.length) {
                                        el.addClass('is-invalid');
                                        const target = $(`#add-${(el.attr('id') || k)}-error`);

                                        if (target.length) {
                                            target.removeClass('d-none').text(errMsg);
                                        } else {
                                            $('<span class="text-danger small">'+errMsg+'</span>').insertAfter(el);
                                        }
                                    }
                                });

                                // Show validation general message if exists
                                if (json.message) msg = json.message;

                                window.toastr.error(msg);
                                return;
                            }

                            // Non-validation error message (your case)
                            if (json.message) {
                                msg = json.message;
                            }
                        }

                        window.toastr.error(msg);
                    },

                    complete: function() {
                        $("#addInvoiceSubmit").prop("disabled", false);
                    }
                });

            } // submitHandler
        });

        }); // end ready
    </script>
    @endpush