@extends('layouts.app')
@section('title', 'Vehicle Booking')

@section('content')
<style>
    /* Desktop / Tablet */
    @media (min-width: 768px) {
        .broker-card {
            height: 30%;
        }

        .challan-card {
            height: 66%;
        }
    }

    /* Mobile */
    @media (max-width: 767px) {
        .broker-card,
        .challan-card {
            height: auto;
        }
    }

    .challan-card .card-body {
        max-height: 60vh;
        overflow-y: auto;
    }

    .scheme-card {
        border-radius: 12px;
        background: #fff;
    }

    .scheme-card:hover {
        transform: translateY(-2px);
        transition: 0.2s ease-in-out;
    }

    .scheme-details p {
        font-size: 13px;
        color: #555;
    }

</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Vehicle Booking</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('vehicle-booking') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <form id="addBookingForm" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <!-- ======== All Cards ======== -->
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-primary text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-user me-2"></i>Client Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Booking No</label>
                                    <select class="form-select select2" id="leadId" name="leadId">
                                        <option value="">Select Booking No</option>
                                        @foreach($bookingList as $booking)
                                            <option value="{{ $booking->id }}"> {{ $booking->bookingNo }} </option>
                                        @endforeach
                                    </select>
                                    <div id="add-leadId-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Account Name</label>
                                    <input type="text" class="form-control" id="accountName" placeholder="Account Name" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile No</label>
                                    <input type="text" class="form-control" id="mobileNo" placeholder="Mobile No" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" id="cityName" placeholder="City" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-success text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-clipboard-list me-2"></i>Vehicle
                                Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Booking No</label>
                                    <input type="text" class="form-control require-feild" id="bookingNo" value="" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Booking Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="bookingDate" name="bookingDate" disabled>
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="add-bookingDate-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Model</label>
                                    <input type="text" class="form-control" id="modelName" placeholder="Model" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Variant</label>
                                    <input type="text" class="form-control" id="variantName" placeholder="Variant" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Colour</label>
                                    <input type="text" class="form-control" id="colourName" placeholder="Colour" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Ex-Showroom Price</label>
                                    <input type="text" class="form-control" id="exShowroomPriceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Insurance</label>
                                    <input type="text" class="form-control" id="insurance" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Road Side Assistance</label>
                                    <input type="text" class="form-control" id="roadSideAssistanceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Ex. Warranty (3+2)</label>
                                    <input type="text" class="form-control" id="exWarranty3_2Amount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Hypothecation Charges</label>
                                    <input type="text" class="form-control" id="hypothecationCharge" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">RTO & Registration Charges</label>
                                    <input type="text" class="form-control" id="RTORegistrationChargeAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">HSRP Charge</label>
                                    <input type="text" class="form-control" id="hsrpCharge" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HYPOTHECATION CARD -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div
                            class="card-header bg-info text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white">
                                <i class="fa-solid fa-bank me-2"></i>Payment Mode
                            </h5>
                            <a href="#" class="text-white edit-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="row mt-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Type</label>
                                    <input type="text" class="form-control" id="paymentType" readonly>
                                </div>
                            </div>
                            <div class="row mt-3 d-none" id="financeDiv">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Finance Done By</label>
                                    <input type="text" class="form-control" id="financeName" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Finance Scheme</label>
                                    <input type="text" class="form-control" id="financeScheme" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Finance Amount</label>
                                    <input type="text" class="form-control" id="financeAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">EMI</label>
                                    <input type="text" class="form-control" id="emiAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tenure (Months)</label>
                                    <input type="text" class="form-control" id="tenureInMonth" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Apron Charge (Processing Charge)</label>
                                    <input type="text" class="form-control" id="apronCharge" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Loan ROI</label>
                                    <input type="text" class="form-control" id="loanROI" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Margin Money (Down Payment)</label>
                                    <input type="text" class="form-control" id="marginMoney" readonly>
                                </div>
                                <div class="col-md-6 mb-3 mb-3">
                                    <label class="form-label">Assign To</label>
                                    <input type="text" class="form-control" id="assignName" readonly>
                                </div>
                                <div class="col-md-6 mb-3 mb-3">
                                    <label class="form-label">Status</label>
                                    <input type="text" class="form-control" id="status" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EXCHANGE DETAILS CARD -->
                <div class="col-md-4 d-none" id="exchangeDiv">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div
                            class="card-header bg-danger text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white">
                                <i class="fa-solid fa-repeat me-2"></i>Exchange Details
                            </h5>
                            <a href="#" class="text-white edit-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </a>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Existing Customer Model</label>
                                    <input class="form-control" id="existingCustomerModel" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Existing Customer Variant</label>
                                    <input class="form-control" id="existingCustomerVariant" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Existing Vehicle Year</label>
                                    <input class="form-control" id="existingVehicleYear" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Customer Expected Price for Existing Vehicle</label>
                                    <input class="form-control" id="customerExpectedPrice" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Market Price for Existing Vehicle</label>
                                    <input class="form-control" id="marketPrice" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Exchange Bonus</label>
                                    <input class="form-control" id="exchangeBonus" readonly>
                                </div>
                            </div>
                            <div class="mt-auto text-end pt-3 border-top">
                                <h6 class="fw-bold mb-0 px-3 fs-17">
                                    Total Value: <span class="text-primary" id="totalValueLabel">0</span>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PAYMENT DETAILS CARD -->
                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-warning text-white rounded-top-4 py-2">
                            <h5 class="mb-0"><i class="fa-solid fa-wallet me-2"></i>Payment Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                 <div class="col-md-6 mb-3">
                                    <label class="form-label">Quotation Amount</label>
                                    <input type="text" class="form-control" id="totalAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Scheme Discount</label>
                                    <input type="text" class="form-control" id="schemeDiscount" value="0" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Exchange Discount</label>
                                    <input type="text" class="form-control" id="exchangeDiscount" readonly>
                                </div>
                                <div class="col-md-6 mb-3 financePaymentDiv">
                                    <label class="form-label">Finance Amount</label>
                                    <input type="text" class="form-control" id="paymentFinanceAmount" readonly>
                                </div>
                                <div class="col-md-6 mb-3 financePaymentDiv">
                                    <label class="form-label">Apron Charge</label>
                                    <input type="text" class="form-control" id="paymentApronCharge" readonly>
                                </div>
                                <div class="col-md-6 mb-3 financePaymentDiv">
                                    <label class="form-label">Down Payment</label>
                                    <input type="text" class="form-control" id="downPayment" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Invoice Amount</label>
                                    <input type="text" class="form-control" id="invoiceAmount" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div class="card-header bg-success text-white rounded-top-4 py-2">
                            <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Assign Chassis No</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Chassis No</label>
                                    <select class="form-select select2" id="purchasedetailsId" name="purchasedetailsId">
                                        <option value="">Select Chassis No</option>
                                    </select>
                                    <div id="add-purchasedetailsId-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Chassis No</label>
                                    <input type="text" class="form-control" id="chassisNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Battery No</label>
                                    <input type="text" class="form-control" id="batteryNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Key No</label>
                                    <input type="text" class="form-control" id="keyNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Motor No</label>
                                    <input type="text" class="form-control" id="motorNo" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Charger No</label>
                                    <input type="text" class="form-control" id="chargerNo" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-lg border-light rounded-4 h-100">
                        <div
                            class="card-header bg-info text-white rounded-top-4 py-2 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-white">
                                <i class="fa-solid fa-bank me-2"></i>Booking Payment
                            </h5>
                            <a href="#" class="text-white edit-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="row mt-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">List of Booking ($)</label>
                                    <input type="text" class="form-control" name="listOfBooking" id="listOfBooking" placeholder="Enter List of Booking">
                                    <div id="add-listOfBooking-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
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
                                <div class="col-md-12 mb-3 d-none" id="modeDiv">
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
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Account</label>
                                    <select class="form-select" name="accountId" id="accountId">
                                        <option value="">Select Account</option>
                                    </select>
                                    <div id="add-accountId-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3 d-none" id="chequeNoDiv">
                                    <label class="form-label">Cheque No.</label>
                                    <input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque No">
                                    <div id="add-chequeNo-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3 d-none" id="chequeDateDiv">
                                    <label class="form-label">Cheque Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" name="chequeDate" id="chequeDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="add-chequeDate-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3 d-none" id="chequeClearDateDiv">
                                    <label class="form-label">Cheque Clear Date</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control datepicker" name="chequeClearDate" id="chequeClearDate" placeholder="Select Date">
                                        <span class="input-group-text calendar-icon">
                                            <i class="fa-solid fa-calendar"></i>
                                        </span>
                                    </div>
                                    <div id="add-chequeClearDate-error" class="invalid-feedback d-none"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Narration</label>
                                    <input type="text" class="form-control" name="narration" id="narration" placeholder="Enter Narration">
                                    <div id="add-narration-error" class="invalid-feedback d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- END: All Cards -->

            <!-- Submit Button -->
            <div class="submit-section text-center mt-5">
                <button class="btn btn-lg btn-primary px-5" id="addOrderSubmit">Submit</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(function() {

        $('#leadId').on('change', function () {
            const leadId = $(this).val();
            if (!leadId) return;

            $.ajax({
                url: "/get-booking-data/"+leadId,
                type: "GET",
                success: function (res) {

                    let rawDate = res.data.bookingDate; // 2026-04-28

                    if (rawDate) {
                        let parts = rawDate.split('-');
                        let formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                        $('#bookingDate').val(formattedDate);
                    }

                    let downPayment = res.data.invoiceAmount - res.data.financeAmount;

                    $('#bookingNo').val(res.data.bookingNo);
                    $('#modelName').val(res.data.modelName);
                    $('#variantName').val(res.data.variantName);
                    $('#colourName').val(res.data.colourName);
                    $('#accountName').val(res.data.accountName);
                    $('#mobileNo').val(res.data.mobileNo);
                    $('#cityName').val(res.data.cityName);
                    $('#totalAmount').val(res.data.totalAmount);
                    $('#totalAmountFinance').val(res.data.totalAmount);
                    $('#paymentType').val(res.data.paymentType);

                    $('#exShowroomPriceAmount').val(res.data.exShowroomPriceAmount);
                    $('#insurance').val(res.data.insurance);
                    $('#roadSideAssistanceAmount').val(res.data.roadSideAssistanceAmount);
                    $('#RTORegistrationChargeAmount').val(res.data.RTORegistrationChargeAmount);
                    $('#exWarranty3_2Amount').val(res.data.exWarranty3_2Amount);
                    $('#hypothecationCharge').val(res.data.hypothecationCharge);
                    $('#hsrpCharge').val(res.data.hsrpCharge);

                    $('#financeName').val(res.data.financeName);
                    $('#financeScheme').val(res.data.financeScheme);
                    $('#financeAmount').val(res.data.financeAmount);
                    $('#emiAmount').val(res.data.emiAmount);
                    $('#tenureInMonth').val(res.data.tenureInMonth);
                    $('#apronCharge').val(res.data.apronCharge);
                    $('#loanROI').val(res.data.loanROI);
                    $('#marginMoney').val(res.data.marginMoney);
                    $('#assignName').val(res.data.salesExecutiveName);
                    $('#status').val(res.data.status);

                    $('#existingCustomerModel').val(res.data.existingCustomerModel);
                    $('#existingCustomerVariant').val(res.data.existingCustomerVariant);
                    $('#existingVehicleYear').val(res.data.existingVehicleYear);
                    $('#customerExpectedPrice').val(res.data.customerExpectedPrice);
                    $('#marketPrice').val(res.data.marketPrice);
                    $('#exchangeBonus').val(res.data.exchangeBonus);
                    $('#totalValueLabel').text(res.data.totalValue);
                    
                    $('#invoiceAmount').val(res.data.invoiceAmount);
                    $('#schemeDiscount').val(res.data.schemeDiscount);
                    $('#exchangeDiscount').val(res.data.exchangeDiscount);
                    $('#paymentFinanceAmount').val(res.data.financeAmount);
                    $('#paymentApronCharge').val(res.data.apronCharge);
                    $('#downPayment').val(downPayment);

                    if(res.data.changeVehicle == '1'){
                        $('#exchangeDiv').removeClass('d-none');
                    }else{
                        $('#exchangeDiv').addClass('d-none');
                    }
                    
                    if(res.data.paymentType == 'FINANCE'){
                        $('#financeDiv').removeClass('d-none');
                    }else{
                        $('#financeDiv').addClass('d-none');
                    }

                    // ===== Populate Chassis Dropdown =====
                    let list = res.purchasedetailsList;

                    let $dropdown = $('#purchasedetailsId');
                    $dropdown.empty();
                    $dropdown.append('<option value="">Select Chassis No</option>');

                    if (list && list.length > 0) {
                        $.each(list, function (i, item) {
                            $dropdown.append(`
                               <option 
                                    value="${item.id}"
                                    data-chassis="${item.chassisNo}"
                                    data-battery="${item.batteryNo}"
                                    data-key="${item.keyNo}"
                                    data-motor="${item.motorNo}"
                                    data-charger="${item.chargerNo}"
                                >
                                    ${item.chassisNo}
                                </option>
                            `);
                        });
                    } else {
                        $dropdown.append('<option value="">No Chassis Available</option>');
                    }

                    // refresh select2
                    $dropdown.trigger('change');
                }
            });
        });

        $('#purchasedetailsId').on('change', function () {

            let selected = $(this).find(':selected');

            $('#chassisNo').val(selected.data('chassis') || '');
            $('#batteryNo').val(selected.data('battery') || '');
            $('#keyNo').val(selected.data('key') || '');
            $('#motorNo').val(selected.data('motor') || '');
            $('#chargerNo').val(selected.data('charger') || '');

        });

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
            return $.getJSON("{{ url('create-account/group-account-list') }}/" + groupId)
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
        $('#addBookingForm').validate({
            rules: {
                leadId: {
                    required: true
                },
                purchasedetailsId: {
                    required: true
                },
            },
            messages: {
                leadId: {
                    required: "Please select quotation no"
                },
                purchasedetailsId: {
                    required: "Please select chassis no"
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
                    url: "{{ route('vehicle-booking.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addBookingSubmit').prop('disabled', true);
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
                            window.location.href = "{{ route('vehicle-booking') }}";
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
                        $("#addBookingSubmit").prop("disabled", false);
                    }
                });

            } // submitHandler
        });



    }); // end ready
</script>
@endpush