@extends('employee.layouts.app')
@section('title', 'Chassis Approved Request Details')

@section('content')

<style>
    :root {
        --brand-blue:   #1a56db;
        --brand-green:  #0e9f6e;
        --brand-orange: #d97706;
        --brand-purple: #7e3af2;
        --brand-teal:   #0694a2;
        --brand-red:    #e02424;
        --brand-slate:  #1e293b;

        --card-radius: 16px;
        --card-shadow: 0 2px 20px rgba(0,0,0,.07);
        --row-sep: 1px dashed #e8eaed;
        --label-color: #64748b;
        --value-color: #0f172a;
    }

    /* ── Page shell ─────────────────────────────────────── */
    .cr-wrap { padding: 20px 0; }

    /* ── Section heading ─────────────────────────────────── */
    .cr-section-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--label-color);
        margin-bottom: 14px;
        padding-left: 2px;
    }

    /* ── Summary strip cards ─────────────────────────────── */
    .kpi-card {
        border-radius: var(--card-radius);
        padding: 18px 22px 16px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .kpi-card::after {
        content: '';
        position: absolute;
        right: -18px; bottom: -18px;
        width: 90px; height: 90px;
        border-radius: 50%;
        background: rgba(255,255,255,.12);
    }
    .kpi-card .kpi-label { font-size: 11px; font-weight: 600; letter-spacing: .07em; opacity: .85; text-transform: uppercase; }
    .kpi-card .kpi-value { font-size: 22px; font-weight: 800; margin-top: 4px; line-height: 1.2; word-break: break-all; }

    /* ── Info cards ──────────────────────────────────────── */
    .info-card {
        border-radius: var(--card-radius);
        border: 1px solid #e9ecef;
        box-shadow: var(--card-shadow);
        height: 100%;
        overflow: hidden;
    }
    .info-card .ic-header {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 13px 18px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .03em;
        color: #fff;
    }
    .info-card .ic-header i { font-size: 15px; }
    .info-card .ic-body { padding: 6px 18px 14px; }

    /* ── Info rows ───────────────────────────────────────── */
    .ir {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 9px 0;
        border-bottom: var(--row-sep);
        font-size: 13px;
    }
    .ir:last-child { border-bottom: none; }
    .ir-label { color: var(--label-color); font-weight: 500; flex-shrink: 0; }
    .ir-value { color: var(--value-color); font-weight: 600; text-align: right; word-break: break-all; }

    /* ── Payment table ───────────────────────────────────── */
    .pay-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-top: 4px; }
    .pay-table thead tr { background: #f1f5f9; }
    .pay-table th {
        padding: 9px 14px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--label-color);
        border-bottom: 2px solid #e2e8f0;
    }
    .pay-table td {
        padding: 10px 14px;
        color: var(--value-color);
        font-weight: 500;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .pay-table tbody tr:last-child td { border-bottom: none; }
    .pay-table tbody tr:hover td { background: #f8fafc; }
    .pay-amount { font-weight: 700; color: var(--brand-green); }
    .pay-total-row td { background: #f0fdf4; font-weight: 700; color: #065f46; border-top: 2px solid #bbf7d0; }

    /* ── Challan items ───────────────────────────────────── */
    .challan-item {
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 12px 8px;
        text-align: center;
        transition: border-color .2s, box-shadow .2s;
    }
    .challan-item.checked {
        border-color: #6ee7b7;
        background: #f0fdf4;
    }
    .challan-item .ci-icon { font-size: 20px; margin-bottom: 5px; }
    .challan-item .ci-label { font-size: 11px; font-weight: 600; color: var(--value-color); margin-bottom: 8px; }

    /* ── Doc thumbnails ──────────────────────────────────── */
    .doc-thumb {
        width: 100%;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: transform .2s;
    }
    .doc-thumb:hover { transform: scale(1.03); }
    .no-img-box {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 3px; color: #94a3b8; font-size: 10px;
        padding: 10px 0; border: 1px dashed #cbd5e1; border-radius: 8px; background: #f8fafc;
    }
    .no-img-box i { font-size: 16px; }

    /* ── Colour helpers ──────────────────────────────────── */
    .bg-brand-blue   { background: linear-gradient(135deg, #1a56db 0%, #1245b5 100%); }
    .bg-brand-green  { background: linear-gradient(135deg, #0e9f6e 0%, #057a55 100%); }
    .bg-brand-orange { background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%); }
    .bg-brand-purple { background: linear-gradient(135deg, #7e3af2 0%, #5521b5 100%); }
    .bg-brand-teal   { background: linear-gradient(135deg, #0694a2 0%, #036672 100%); }
    .bg-brand-red    { background: linear-gradient(135deg, #e02424 0%, #9b1c1c 100%); }
    .bg-brand-slate  { background: linear-gradient(135deg, #334155 0%, #1e293b 100%); }
    .bg-brand-amber  { background: linear-gradient(135deg, #d97706 0%, #92400e 100%); }
    .bg-brand-sky    { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); }

    .text-brand-green  { color: var(--brand-green); }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content cr-wrap">

        <!-- ── Page Header ── -->
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Chassis Approved Request Details</div>
                </div>
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="PDF" id="exportPDFBtn">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="pdf">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="excel">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.salesmanager.chassis-approved-request') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- ── KPI Strip ── -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="kpi-card bg-brand-blue">
                    <div class="kpi-label">Booking No</div>
                    <div class="kpi-value">{{ $booking->bookingNo ?? '-' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card bg-brand-green">
                    <div class="kpi-label">Booking Date</div>
                    <div class="kpi-value">
                        {{ $booking && $booking->bookingDate ? \Carbon\Carbon::parse($booking->bookingDate)->format('d M Y') : '-' }}
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card bg-brand-orange">
                    <div class="kpi-label">Lead Status</div>
                    <div class="kpi-value">{{ $leadData->leadStatus ?? '-' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-card bg-brand-purple">
                    <div class="kpi-label">Request Status</div>
                    <div class="kpi-value">
                        @if(($booking->requestStatus ?? 0) == 1)
                            <i class="fa-solid fa-circle-check me-1" style="font-size:16px;vertical-align:middle;"></i>Approved
                        @else
                            <i class="fa-solid fa-clock me-1" style="font-size:16px;vertical-align:middle;"></i>Pending
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Row 1: Client · Vehicle · Chassis ── -->
        <div class="row g-3 mb-3">

            {{-- CLIENT INFO --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-blue">
                        <i class="fa-solid fa-user"></i> Client Info
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Account Name</span><span class="ir-value">{{ $leadData->accountName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Mobile No</span><span class="ir-value">{{ $leadData->mobileNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">City</span><span class="ir-value">{{ $leadData->cityName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">PAN No</span><span class="ir-value">{{ $leadData->panNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Aadhar No</span><span class="ir-value">{{ $leadData->aadharCardNo ?? '-' }}</span></div>

                        @if($leadData->panImage || $leadData->aadharImage)
                        <div class="row mt-3 g-2">
                            @if($leadData->panImage)
                            <div class="col-6 text-center">
                                <img src="{{ asset($leadData->panImage) }}" class="doc-thumb"
                                     onclick="previewDoc('{{ asset($leadData->panImage) }}','PAN Card')"
                                     data-bs-toggle="modal" data-bs-target="#docPreviewModal">
                                <div style="font-size:11px;color:var(--label-color);margin-top:4px;">PAN Card</div>
                            </div>
                            @endif
                            @if($leadData->aadharImage)
                            <div class="col-6 text-center">
                                <img src="{{ asset($leadData->aadharImage) }}" class="doc-thumb"
                                     onclick="previewDoc('{{ asset($leadData->aadharImage) }}','Aadhar Card')"
                                     data-bs-toggle="modal" data-bs-target="#docPreviewModal">
                                <div style="font-size:11px;color:var(--label-color);margin-top:4px;">Aadhar Card</div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- VEHICLE INFO --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-green">
                        <i class="fa-solid fa-motorcycle"></i> Vehicle Info
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Quotation No</span><span class="ir-value">{{ $leadData->quotationNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Model</span><span class="ir-value">{{ $leadData->modelName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Variant</span><span class="ir-value">{{ $leadData->variantName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Colour</span><span class="ir-value">{{ $leadData->colourName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Payment Type</span><span class="ir-value">{{ $leadData->paymentType ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Quotation Amount</span><span class="ir-value">₹ {{ number_format($leadData->totalAmount ?? 0, 2) }}</span></div>
                    </div>
                </div>
            </div>

            {{-- CHASSIS ALLOCATION --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-teal">
                        <i class="fa-solid fa-microchip"></i> Chassis Allocation
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Chassis No</span><span class="ir-value">{{ $booking->chassisNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Battery No</span><span class="ir-value">{{ $booking->batteryNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Key No</span><span class="ir-value">{{ $booking->keyNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Motor No</span><span class="ir-value">{{ $booking->motorNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Charger No</span><span class="ir-value">{{ $booking->chargerNo ?? '-' }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Row 2: Conditional cards ── -->
        @php $hasFinance  = ($leadData->paymentType ?? '') == 'FINANCE';
             $hasExchange = ($booking->changeVehicle ?? 0) == 1;
             $hasInsurance = $booking && ($booking->policyNo || $booking->nomineeName);
        @endphp

        @if($hasFinance || $hasExchange || $hasInsurance)
        <div class="row g-3 mb-3">

            {{-- FINANCE DETAILS --}}
            @if($hasFinance)
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-amber">
                        <i class="fa-solid fa-building-columns"></i> Finance Details
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Finance Done By</span><span class="ir-value">{{ $leadData->financeName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Finance Scheme</span><span class="ir-value">{{ $leadData->schemeName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Finance Amount</span><span class="ir-value">₹ {{ number_format($leadData->financeAmount ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">EMI</span><span class="ir-value">₹ {{ number_format($leadData->emiAmount ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Tenure (Months)</span><span class="ir-value">{{ $leadData->tenureInMonth ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Loan ROI</span><span class="ir-value">{{ $leadData->loanROI ?? '-' }}%</span></div>
                        <div class="ir"><span class="ir-label">Margin Money</span><span class="ir-value">₹ {{ number_format($leadData->marginMoney ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Processing Charge</span><span class="ir-value">₹ {{ number_format($leadData->processingCharge ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Stamp Duty</span><span class="ir-value">₹ {{ number_format($leadData->stampDuty ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Do Charge</span><span class="ir-value">₹ {{ number_format($leadData->doCharge ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Other Charge</span><span class="ir-value">₹ {{ number_format($leadData->otherCharge ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Assign To</span><span class="ir-value">{{ $leadData->salesExecutiveName ?? '-' }}</span></div>
                    </div>
                </div>
            </div>
            @endif

            {{-- EXCHANGE DETAILS --}}
            @if($hasExchange)
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-red">
                        <i class="fa-solid fa-right-left"></i> Exchange Details
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Existing Model</span><span class="ir-value">{{ $booking->existingCustomerModel ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Existing Variant</span><span class="ir-value">{{ $booking->existingCustomerVariant ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Vehicle Year</span><span class="ir-value">{{ $booking->existingVehicleYear ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Customer Expected Price</span><span class="ir-value">₹ {{ number_format($booking->customerExpectedPrice ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Market Price</span><span class="ir-value">₹ {{ number_format($booking->marketPrice ?? 0, 2) }}</span></div>
                    </div>
                </div>
            </div>
            @endif

            {{-- PAYMENT SUMMARY (always) --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-sky">
                        <i class="fa-solid fa-wallet"></i> Payment Summary
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Vehicle / Total Amount</span><span class="ir-value">₹ {{ number_format($booking->totalAmount ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Exchange Discount</span><span class="ir-value">₹ {{ number_format($booking->exchangeDiscount ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Invoice Amount</span><span class="ir-value">₹ {{ number_format($booking->invoiceAmount ?? 0, 2) }}</span></div>
                        <div class="ir"><span class="ir-label">Broker Amount</span><span class="ir-value">₹ {{ number_format($booking->brokerAmount ?? 0, 2) }}</span></div>
                    </div>
                </div>
            </div>

            {{-- INSURANCE & NOMINEE --}}
            @if($hasInsurance)
            <div class="col-md-4">
                <div class="info-card">
                    <div class="ic-header bg-brand-slate">
                        <i class="fa-solid fa-shield-halved"></i> Insurance & Nominee
                    </div>
                    <div class="ic-body">
                        <div class="ir"><span class="ir-label">Policy No</span><span class="ir-value">{{ $booking->policyNo ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Nominee Name</span><span class="ir-value">{{ $booking->nomineeName ?? '-' }}</span></div>
                        <div class="ir"><span class="ir-label">Nominee DOB</span>
                            <span class="ir-value">{{ $booking->nomineeDateOfBirth ? \Carbon\Carbon::parse($booking->nomineeDateOfBirth)->format('d-m-Y') : '-' }}</span>
                        </div>
                        <div class="ir"><span class="ir-label">Relation</span><span class="ir-value">{{ $booking->relationNominee ?? '-' }}</span></div>
                    </div>
                </div>
            </div>
            @endif

        </div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="info-card">
                    <div class="ic-header bg-brand-green">
                        <i class="fa-solid fa-receipt"></i> Payment Details
                    </div>
                    <div class="ic-body pt-3">
                        <div class="table-responsive">
                            <table class="pay-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Voucher No</th>
                                        <th>Payment Type</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($paymentList as $index => $payment)
                                    <tr>
                                        <td style="color:var(--label-color);font-size:12px;">{{ $index + 1 }}</td>
                                        <td>{{ !empty($payment->date) ? \Carbon\Carbon::parse($payment->date)->format('d-m-Y') : '-' }}</td>
                                        <td>{{ $payment->unicode ?? '-' }}</td>
                                        <td>
                                            <span class="badge rounded-pill"
                                                  style="background:{{ $payment->paymentType == 'CASH' ? '#dcfce7;color:#166534' : '#dbeafe;color:#1e40af' }}; font-size:11px; padding:4px 10px;">
                                                {{ $payment->paymentType ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="text-end pay-amount">₹ {{ number_format($payment->amount ?? 0, 2) }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4" style="color:var(--label-color);">
                                            <i class="fa-solid fa-circle-info me-2"></i>No payment records found
                                        </td>
                                    </tr>
                                    @endforelse

                                    @if($paymentList->count())
                                    <tr class="pay-total-row">
                                        <td colspan="4" class="text-end">Total Amount Received</td>
                                        <td class="text-end">₹ {{ number_format($paymentList->sum('amount'), 2) }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Delivery Challan Items ── -->
        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="info-card">
                    <div class="ic-header bg-brand-slate">
                        <i class="fa-solid fa-box-open"></i> Delivery Challan Items
                    </div>
                    <div class="ic-body pt-3">
                        @php
                            $challanItems = [
                                'invoiceBill'         => ['label' => 'Invoice Bill',         'icon' => 'fa-file-invoice'],
                                'accessoriesInvoice'  => ['label' => 'Accessories Invoice',  'icon' => 'fa-file-invoice-dollar'],
                                'serviceBook'         => ['label' => 'Service Book',         'icon' => 'fa-book'],
                                'insuranceCopy'       => ['label' => 'Insurance Copy',       'icon' => 'fa-shield-halved'],
                                'helmetInvoice'       => ['label' => 'Helmet Invoice',       'icon' => 'fa-file-alt'],
                                'warrantyBook'        => ['label' => 'Warranty Book',        'icon' => 'fa-certificate'],
                                'rtoReceipt'          => ['label' => 'RTO Receipt',          'icon' => 'fa-stamp'],
                                'keychainPouch'       => ['label' => 'Keychain Pouch',       'icon' => 'fa-key'],
                                'allGuard'            => ['label' => 'All Guard',            'icon' => 'fa-shield'],
                                'matting'             => ['label' => 'Matting',              'icon' => 'fa-border-all'],
                                'footrest'            => ['label' => 'Footrest',             'icon' => 'fa-shoe-prints'],
                                'helmet'              => ['label' => 'Helmet',               'icon' => 'fa-hard-hat'],
                                'visor'               => ['label' => 'Visor',                'icon' => 'fa-glasses'],
                                'seatCover'           => ['label' => 'Seat Cover',           'icon' => 'fa-couch'],
                                'bodyCover'           => ['label' => 'Body Cover',           'icon' => 'fa-tarp'],
                                'mirrorSet'           => ['label' => 'Mirror Set',           'icon' => 'fa-circle-half-stroke'],
                                'other'               => ['label' => 'Other',                'icon' => 'fa-ellipsis'],
                            ];
                        @endphp

                        <div class="row g-2">
                            @foreach($challanItems as $field => $meta)
                                @php
                                    $checked    = $booking->{$field} ?? 0;
                                    $imageField = $field . 'Image';
                                    $image      = $booking->{$imageField} ?? null;
                                @endphp
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                    <div class="challan-item {{ $checked ? 'checked' : '' }}">
                                        <div class="ci-icon">
                                            @if($checked)
                                                <i class="fa-solid {{ $meta['icon'] }} text-success"></i>
                                            @else
                                                <i class="fa-solid {{ $meta['icon'] }} text-muted" style="opacity:.35;"></i>
                                            @endif
                                        </div>
                                        <div class="ci-label">{{ $meta['label'] }}</div>

                                        @if($image)
                                            <img src="{{ asset($image) }}"
                                                 alt="{{ $meta['label'] }}"
                                                 class="doc-thumb"
                                                 onclick="previewDoc('{{ asset($image) }}','{{ $meta['label'] }}')"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#docPreviewModal">
                                        @elseif($checked)
                                            <div class="no-img-box">
                                                <i class="fa-regular fa-image"></i>
                                                <span>No image</span>
                                            </div>
                                        @else
                                            <div style="font-size:10px;color:#cbd5e1;">Not included</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ── Document Preview Modal ── -->
<div class="modal fade" id="docPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;padding:14px 20px;">
                <h6 class="modal-title mb-0 fw-bold" id="docPreviewTitle">Document Preview</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img id="docPreviewImg" src="" style="max-width:100%;max-height:72vh;border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,.12);">
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function previewDoc(src, title) {
        document.getElementById('docPreviewImg').src   = src;
        document.getElementById('docPreviewTitle').textContent = title || 'Document Preview';
    }
</script>
@endpush