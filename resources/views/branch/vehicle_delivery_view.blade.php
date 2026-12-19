@extends('branch.layouts.app')
@section('title', 'Vehicle Delivery View')

@php
    // ===== Small local helper to render an uploaded image/pdf as preview =====
    $previewFile = function ($path) {
        if (!$path) {
            return '<span class="text-muted small">Not uploaded</span>';
        }
        $isPdf = preg_match('/\.pdf$/i', $path);
        $url = asset($path);
        if ($isPdf) {
            return '<a href="' . $url . '" target="_blank" class="account-preview-pdf-box">
                        <i class="fa fa-file-pdf"></i>
                        <span>View PDF</span>
                    </a>';
        }
        return '<a href="' . $url . '" target="_blank">
                    <img src="' . $url . '" class="account-preview-img" style="max-width:100%;max-height:120px;border-radius:8px;border:1px solid #ddd;">
                </a>';
    };

    // ===== Status label helper (0=Pending,1=Reject,2=Approved) =====
    $statusLabel = function ($status) {
        $map = [
            0 => '<span class="badge bg-warning text-dark">Pending</span>',
            1 => '<span class="badge bg-danger">Reject</span>',
            2 => '<span class="badge bg-success">Approved</span>',
        ];
        return $map[$status] ?? '<span class="badge bg-secondary">N/A</span>';
    };

    // ===== Payment calculation (same logic as add page JS, done server side) =====
    $changeVehicle   = (int) ($lead->changeVehicle ?? 0);
    $marketPrice     = (float) ($lead->marketPrice ?? 0);
    $exchangeDiscount = $changeVehicle == 1 ? $marketPrice : 0;

    $financeAmountRaw = (float) ($lead->financeAmount ?? 0);
    $financeAmountDisplay = ($lead->paymentType ?? '') === 'FINANCE' ? $financeAmountRaw : 0;

    $actualAmount  = (float) ($lead->actualAmount ?? $lead->totalAmount ?? 0);
    $invoiceAmount = $actualAmount;
    $pendingAmount = $invoiceAmount - $exchangeDiscount - (float) $receivedPayment + $financeAmountDisplay;
    if ($pendingAmount < 0) {
        $pendingAmount = 0;
    }

    // ===== Delivery challan checklist items (key => label) =====
    $deliveryItems = [
        'bChassisNo'      => ['Chassis No', 'chassisImage'],
        'bBatteryNo'      => ['Battery No', 'batteryImage'],
        'bMotorNo'        => ['Motor No', 'motorImage'],
        'bChargerNo'      => ['Charger No', 'chargerImage'],
        'bKeyNo'          => ['Key No', 'keyImage'],
        'warrantyBook'    => ['Delivery Certificate', 'warrantyBookImage'],
        'odoMeter'        => ['Odo Meter', 'odoMeterImage'],
        'left'            => ['Left View', 'vehicleLeftImage'],
        'right'           => ['Right View', 'vehicleRightImage'],
        'top'             => ['Top View', 'vehicleTopImage'],
        'bottom'          => ['Bottom View', 'vehicleBottomImage'],
        'vehicleDelivery' => ['Vehicle Delivery Img', 'vehicleDeliveryImage'],
        'pme'             => ['PME Img', 'pmeImage'],
    ];

    $challanOptions = [
        'matin'             => 'Matin',
        'grabRail'          => 'Grab Rail',
        'lhMirror'          => 'LH Mirror',
        'rhMirror'          => 'RH Mirror',
        'toolKit'           => 'Tool Kit',
        'ladiesFootrest'    => 'Ladies Footrest',
        'manual'            => 'Manual',
        'crashGuard'        => 'Crash Guard',
        'frontTyrePressure' => 'Front Tyre Pressure',
        'rearTyrePressure'  => 'Rear Tyre Pressure',
    ];
@endphp

@section('content')
<style>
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

    .delivery-item {
        position: relative;
        border: 2px solid #e5e7eb;
        border-radius: 16px;
        background: #fff;
        padding: 15px;
        height: 100%;
    }
    .delivery-item.active { border-color: #198754; background: #f0fff5; }
    .delivery-title { text-align: center; font-weight: 600; font-size: 14px; margin-top: 8px; }
    .delivery-check { position: absolute; top: 16px; right: 15px; transform: scale(1.2); }
    .delivery-preview { margin-top: 10px; text-align: center; }
    .form-control[readonly], .form-select:disabled { background-color: #f5f6fa; opacity: 1; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Vehicle Delivery - View</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('branch.chassis-allocation') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="row g-4">

            {{-- ================= CLIENT INFO ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-primary text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-user me-2"></i>Client Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Booking No</label>
                                <input type="text" class="form-control" value="{{ $booking->bookingNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Name</label>
                                <input type="text" class="form-control" value="{{ $lead->accountName ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile No</label>
                                <input type="text" class="form-control" value="{{ $lead->mobileNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" value="{{ $lead->cityName ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PAN Card No</label>
                                <input type="text" class="form-control" value="{{ $lead->panNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Aadhar Card No</label>
                                <input type="text" class="form-control" value="{{ $lead->aadharCardNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PAN Card Image</label>
                                <div>{!! $previewFile($lead->panImage ?? null) !!}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Aadhar Card Image</label>
                                <div>{!! $previewFile($lead->aadharImage ?? null) !!}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nominee Name</label>
                                <input type="text" class="form-control" value="{{ $booking->nomineeName ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nominee DOB</label>
                                <input type="text" class="form-control" value="{{ $booking->nomineeDateOfBirthFormatted ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Relation With Nominee</label>
                                <input type="text" class="form-control" value="{{ $booking->relationNominee ?? '-' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= VEHICLE INFO ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-success text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-clipboard-list me-2"></i>Vehicle Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Booking No</label>
                                <input type="text" class="form-control" value="{{ $booking->bookingNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Booking Date</label>
                                <input type="text" class="form-control" value="{{ $booking->bookingDateFormatted ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" value="{{ $lead->modelName ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Variant</label>
                                <input type="text" class="form-control" value="{{ $lead->variantName ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Colour</label>
                                <input type="text" class="form-control" value="{{ $lead->colourName ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Ex-Showroom Price</label>
                                <input type="text" class="form-control" value="{{ $lead->exShowroomPriceAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Insurance</label>
                                <input type="text" class="form-control" value="{{ $lead->insurance ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Road Side Assistance</label>
                                <input type="text" class="form-control" value="{{ $lead->roadSideAssistanceAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Ex. Warranty (3+2)</label>
                                <input type="text" class="form-control" value="{{ $lead->exWarranty3_2Amount ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Hypothecation Charges</label>
                                <input type="text" class="form-control" value="{{ $lead->hypothecationCharge ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">RTO & Registration Charges</label>
                                <input type="text" class="form-control" value="{{ $lead->RTORegistrationChargeAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">HSRP Charge</label>
                                <input type="text" class="form-control" value="{{ $lead->hsrpCharge ?? '-' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= PAYMENT MODE / FINANCE ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-info text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-bank me-2"></i>Payment Mode</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Type</label>
                                <input type="text" class="form-control" value="{{ $lead->paymentType ?? '-' }}" readonly>
                            </div>

                            @if(($lead->paymentType ?? '') === 'FINANCE')
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Finance Done By</label>
                                <input type="text" class="form-control" value="{{ $lead->financeName ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Finance Scheme</label>
                                <input type="text" class="form-control" value="{{ $lead->schemeName ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Quotation Amount</label>
                                <input type="text" class="form-control" value="{{ $lead->totalAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Loan ROI</label>
                                <input type="text" class="form-control" value="{{ $lead->loanROI ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Finance Amount</label>
                                <input type="text" class="form-control" value="{{ $lead->financeAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">EMI</label>
                                <input type="text" class="form-control" value="{{ $lead->emiAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Tenure (Months)</label>
                                <input type="text" class="form-control" value="{{ $lead->tenureInMonth ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Processing Charge</label>
                                <input type="text" class="form-control" value="{{ $lead->processingCharge ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Stamp Duty</label>
                                <input type="text" class="form-control" value="{{ $lead->stampDuty ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Do Charge</label>
                                <input type="text" class="form-control" value="{{ $lead->doCharge ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Other Charge</label>
                                <input type="text" class="form-control" value="{{ $lead->otherCharge ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Margin Money (Down Payment)</label>
                                <input type="text" class="form-control" value="{{ $lead->marginMoney ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Do Letter</label>
                                <div>{!! $previewFile($booking->doLetter ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Assign To</label>
                                <input type="text" class="form-control" value="{{ $lead->salesExecutiveName ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label fw-bold">Assign Status</label>
                                <div>{!! $statusLabel($lead->financeStatus ?? null) !!}</div>
                            </div>
                            @else
                            <div class="col-12 text-muted">Finance not applicable for this booking.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= EXCHANGE DETAILS ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-danger text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-repeat me-2"></i>Exchange Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Change Current Vehicle?</label>
                                <div>
                                    <input class="form-check-input" type="checkbox" {{ $changeVehicle == 1 ? 'checked' : '' }} disabled>
                                </div>
                            </div>

                            @if($changeVehicle == 1)
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Existing Customer Model</label>
                                <input class="form-control" value="{{ $lead->existingCustomerModel ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Existing Customer Variant</label>
                                <input class="form-control" value="{{ $lead->existingCustomerVariant ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Existing Vehicle Year</label>
                                <input class="form-control" value="{{ $lead->existingVehicleYear ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Customer Expected Price</label>
                                <input class="form-control" value="{{ $lead->customerExpectedPrice ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Assign To Broker</label>
                                <input class="form-control" value="{{ $lead->brokerName ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">RTO No</label>
                                <input class="form-control" value="{{ $lead->rtoNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">RC Book Image</label>
                                <div>{!! $previewFile($lead->rcBookImage ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Left Side Image</label>
                                <div>{!! $previewFile($lead->leftImage ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Right Side Image</label>
                                <div>{!! $previewFile($lead->rightImage ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Top Side Image</label>
                                <div>{!! $previewFile($lead->topImage ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Bottom Side Image</label>
                                <div>{!! $previewFile($lead->bottomImage ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Meter Image</label>
                                <div>{!! $previewFile($lead->meterImage ?? null) !!}</div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label fw-bold">Market Price</label>
                                <input type="text" class="form-control" value="{{ $lead->marketPrice ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label fw-bold">Difference Amount</label>
                                <input type="text" class="form-control" value="{{ $lead->differenceAmount ?? '-' }}" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label fw-bold">Assign Status</label>
                                <div>{!! $statusLabel($lead->brokerStatus ?? null) !!}</div>
                            </div>
                            @else
                            <div class="col-12 text-muted">No exchange vehicle for this booking.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= PAYMENT DETAILS ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-warning text-white rounded-top-4 py-2">
                        <h5 class="mb-0"><i class="fa-solid fa-wallet me-2"></i>Payment Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Amount</label>
                                <input type="text" class="form-control" value="{{ number_format($actualAmount, 2) }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exchange Discount</label>
                                <input type="text" class="form-control" value="{{ number_format($exchangeDiscount, 2) }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Finance Amount</label>
                                <input type="text" class="form-control" value="{{ number_format($financeAmountDisplay, 2) }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Received Payment</label>
                                <input type="text" class="form-control" value="{{ number_format($receivedPayment, 2) }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Invoice Amount</label>
                                <input type="text" class="form-control" value="{{ number_format($invoiceAmount, 2) }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pending Amount</label>
                                <input type="text" class="form-control" value="{{ number_format($pendingAmount, 2) }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= ASSIGN CHASSIS NO ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-success text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Assign Chassis No</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Chassis No</label>
                                <input type="text" class="form-control" value="{{ $booking->chassisNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Battery No</label>
                                <input type="text" class="form-control" value="{{ $booking->batteryNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Key No</label>
                                <input type="text" class="form-control" value="{{ $booking->keyNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Motor No</label>
                                <input type="text" class="form-control" value="{{ $booking->motorNo ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Charger No</label>
                                <input type="text" class="form-control" value="{{ $booking->chargerNo ?? '-' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= DELIVERY CHALLAN ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-info text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-tasks me-2"></i>Delivery Challan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($deliveryItems as $key => $meta)
                                @php
                                    $checked = (int) ($booking->{$key} ?? 0) == 1;
                                    $imagePath = $booking->{$meta[1]} ?? null;
                                @endphp
                                <div class="col-md-6 col-sm-6 mb-3">
                                    <div class="delivery-item {{ $checked ? 'active' : '' }}">
                                        <input type="checkbox"
                                            class="form-check-input delivery-check"
                                            {{ $checked ? 'checked' : '' }}
                                            disabled>
                                        <div class="delivery-title">{{ $meta[0] }}</div>
                                        @if($checked)
                                            <div class="delivery-preview">
                                                {!! $previewFile($imagePath) !!}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-warning text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-screwdriver-wrench me-2"></i>Delivery With Accessories</h5>
                    </div>
                    <div class="card-body">

                        <div class="row">
                            @foreach($challanOptions as $name => $label)
                                @php $val = $booking->{$name} ?? 'Yes'; @endphp
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">{{ $label }}</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" {{ $val == 'Yes' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" {{ $val == 'No' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label">No</label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= CHOICE NUMBER ================= --}}
            <div class="col-md-4">
                <div class="card shadow-lg border-light rounded-4 h-100">
                    <div class="card-header bg-danger text-white rounded-top-4 py-2">
                        <h5 class="mb-0 text-white"><i class="fa-solid fa-hashtag me-2"></i>Choice Number</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Required Choice No</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio"
                                            {{ ($booking->requiredChoiceNo ?? 'No') == 'Yes' ? 'checked' : '' }} disabled>
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio"
                                            {{ ($booking->requiredChoiceNo ?? 'No') == 'No' ? 'checked' : '' }} disabled>
                                        <label class="form-check-label">No</label>
                                    </div>
                                </div>
                            </div>
                            @if(($booking->requiredChoiceNo ?? 'No') == 'Yes')
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Suggest No</label>
                                <input type="text" class="form-control" value="{{ $booking->suggestNo ?? '-' }}" readonly>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- END: All Cards -->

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
                <input type="hidden" name="leadId" id="leadId" value="{{ $lead->id }}">
                <input type="hidden" name="useraccountId" id="useraccountId" value="{{ $lead->useraccountId }}">
            </div>
            <div class="col-lg-3 mt-3">
                <label class="form-label">Payment Status</label>
                <input type="text" class="form-control require-feild" name="paymentStatus" id="paymentStatus" placeholder="Payment Status" readonly>
            </div>
        </div>
        <div class="card card-body mt-3 d-none" id="cashDiv">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label class="form-label">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="cashDate" id="cashDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label"></label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="cashBranchType" value="Main Branch" checked>
                            <label class="form-check-label">{{ $usercompany->companyName }}</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="cashBranchType" value="Branch">
                            <label class="form-check-label">{{ $branchData->branchName }}</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 mb-3">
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
                <div class="col-md-2 mb-3">
                    <label class="form-label">Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker" name="bankDate" id="bankDate" placeholder="Select Date">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-date-error" class="invalid-feedback d-none"></div>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label"></label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="branchType" value="Main Branch" checked>
                            <label class="form-check-label">{{ $usercompany->companyName }}</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="branchType" value="Branch">
                            <label class="form-check-label">{{ $branchData->branchName }}</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 mb-3">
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
            <div class="table-responsive custom-table-container" style="height: 350px;">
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

    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="edit-payment" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Payment</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editPaymentForm" autocomplete="off">
                @csrf
                <input type="hidden" name="paymentId" id="editPaymentId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" name="date" id="editPaymentDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-date-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Amount</label>
                            <input type="number" class="form-control" name="amount" id="editPaymentAmount" placeholder="Enter Amount" min="1" step="any">
                            <div id="edit-amount-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editPaymentSubmitBtn">Update Payment</button>
                </div>
            </form>
        </div>
    </div>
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
                url: "/branch/get-quotation-data/" + leadId,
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
                $('input[name="cashBranchType"][value="Main Branch"]')
                    .prop('checked', true);

                getCash('Main Branch');

                $('#cashDiv').removeClass('d-none');
                $('#financeDiv').addClass('d-none');
                $('#bankDiv').addClass('d-none');

            } else if ($(this).val() === 'BANK') {
                $('input[name="branchType"][value="Main Branch"]')
                    .prop('checked', true);

                getBank('Main Branch');

                $('#financeDiv').addClass('d-none');
                $('#cashDiv').addClass('d-none');
                $('#bankDiv').removeClass('d-none');
            }
        });

        $('input[name="cashBranchType"]').on('change', function () {
            var branchType = $(this).val();
            getCash(branchType);
        });

        $('input[name="branchType"]').on('change', function () {
            var branchType = $(this).val();
            getBank(branchType);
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
                url: "{{ route('branch.create-account.customer-list') }}",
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

        let CASH_ACCOUNT_OPTIONS = []; // array of {id, accountName} 
        function getCash(branchType) {

            let addSel = $('#cashAccountId');

            // check select exists
            if (addSel.length === 0) {
                console.log('Select box not found');
                return;
            }

            $.ajax({
                url: "{{ url('branch/create-account/cash-account-list') }}/" + branchType,
                type: "GET",
                dataType: "json",
                success: function(list) {

                    CASH_ACCOUNT_OPTIONS = list || [];

                    addSel.html('<option value="">Select Cash Account</option>');

                    $.each(CASH_ACCOUNT_OPTIONS, function(index, c) {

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

        let BANK_ACCOUNT_OPTIONS = []; // array of {id, accountName} 
        function getBank(branchType) {

            let addSel = $('#bankAccountId');

            // check select exists
            if (addSel.length === 0) {
                console.log('Select box not found');
                return;
            }

            $.ajax({
                url: "{{ url('branch/create-account/bank-account-list') }}/" + branchType,
                type: "GET",
                dataType: "json",
                success: function(list) {

                    BANK_ACCOUNT_OPTIONS = list || [];

                    addSel.html('<option value="">Select Bank Account</option>');

                    $.each(BANK_ACCOUNT_OPTIONS, function(index, c) {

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

        function initPaymentTable() {
            var leadId = '{{ $lead->id }}';

            const tbody = $('#paymentDetailsTable tbody');
            tbody.html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');

            $.ajax({
                url: "{{ route('branch.booking.payment-history') }}",
                type: "GET",
                data: { leadId: leadId },
                success: function(res) {
                    tbody.empty();

                    alreadyPaidTotal = 0; // reset

                    if (!res.data || res.data.length === 0) {
                        tbody.html(`<tr><td colspan="16" class="text-center text-muted"><img src="{{ asset('assets/img/not_found.png') }}"></td></tr>`);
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
                        const voucherPreviewUrl = "{{ route('branch.voucher.preview', ':id') }}";
                        const url = voucherPreviewUrl.replace(':id', enc);

                        const isPending = row.verifyStatus === 'Pending';

                        const editBtn = isPending
                            ? `<a class="p-2 edit-payment-btn" href="javascript:void(0)" data-id="${enc}" title="Edit">
                                    <i class="ti ti-edit fs-20"></i>
                            </a>`
                            : `<a class="p-2 disabled" href="javascript:void(0)" style="pointer-events:none; opacity:0.4; cursor:not-allowed;" title="Verified payment can't be edited">
                                    <i class="ti ti-edit fs-20"></i>
                            </a>`;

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
                                    ${editBtn}
                                    <a class="p-2 print-btn" href="${url}" target="_blank">
                                        <i class="fa-solid fa-print fs-20"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>`;

                        tbody.append(tr);
                    });

                    recalcPendingAmounts();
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

            const cashBranchType = $('input[name="cashBranchType"]:checked').val();
            const fd = new FormData();
            fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
            fd.append('leadId', $('#leadId').val());
            fd.append('cashDate', $('#cashDate').val());
            fd.append('useraccountId', $('#useraccountId').val());
            fd.append('paymentType', 'CASH');
            fd.append('cashAccountId', $('#cashAccountId').val());
            fd.append('cashPaidAmount', $('#cashPaidAmount').val());
            fd.append('cashNarration', $('#cashNarration').val());
            fd.append('cashBranchType', cashBranchType);

            $('#saveCashPaymentBtn').prop('disabled', true).text('Saving...');

            $.ajax({
                url: "{{ route('branch.booking.save-payment') }}",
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

            const branchType = $('input[name="branchType"]:checked').val();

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
            fd.append('branchType', branchType);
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
                url: "{{ route('branch.booking.save-payment') }}",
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

        // ===============================
        // EDIT PAYMENT — OPEN MODAL
        // ===============================
        $(document).on('click', '.edit-payment-btn', function () {
            const enc = $(this).data('id');

            $.ajax({
                url: "{{ url('/branch/booking/payment') }}/" + enc,
                type: "GET",
                success: function (res) {
                    if (res.verifyStatus !== 'Pending') {
                        toastr.error('Only pending payments can be edited.');
                        return;
                    }

                    $('#editPaymentId').val(res.encrypted_id);
                    $('#editPaymentDate').val(res.date);
                    $('#editPaymentAmount').val(res.amount);

                    $('#editPaymentForm .is-invalid, #editPaymentForm .is-valid').removeClass('is-invalid is-valid');
                    $('#edit-date-error, #edit-amount-error').addClass('d-none').text('');

                    $('#edit-payment').modal('show');
                },
                error: function () {
                    toastr.error('Failed to load payment details.');
                }
            });
        });

        // ===============================
        // EDIT PAYMENT — VALIDATE + UPDATE
        // ===============================
        $('#editPaymentForm').validate({
            rules: {
                date:   { required: true },
                amount: { required: true, number: true, min: 1 }
            },
            messages: {
                date:   { required: "Please select date" },
                amount: {
                    required: "Please enter amount",
                    number: "Enter valid amount",
                    min: "Amount must be greater than 0"
                }
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function (error, element) {
                const name = element.attr('name');
                const target = $(`#edit-${name}-error`);
                if (target.length) {
                    target.removeClass('d-none').html(error.text());
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function (el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function (el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                $(`#edit-${el.name}-error`).addClass('d-none').text('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();
                const fd = new FormData(form);

                $('#editPaymentSubmitBtn').prop('disabled', true);

                $.ajax({
                    url: "{{ route('branch.booking.payment.update') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        $('#edit-payment').modal('hide');
                        toastr.success(res.success || 'Payment updated successfully.');
                        initPaymentTable($('#leadId').val());
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON) {
                            if (xhr.responseJSON.message && !xhr.responseJSON.errors) {
                                toastr.error(xhr.responseJSON.message);
                                return;
                            }
                            const errs = xhr.responseJSON.errors || {};
                            Object.keys(errs).forEach(function (k) {
                                const el = $(`#editPaymentForm [name="${k}"]`);
                                el.addClass('is-invalid');
                                $(`#edit-${k}-error`).removeClass('d-none').text(errs[k][0]);
                            });
                        } else {
                            toastr.error('Update failed. Please try again.');
                        }
                    },
                    complete: function () {
                        $('#editPaymentSubmitBtn').prop('disabled', false);
                    }
                });
            }
        });

    }); // end ready
</script>
@endpush