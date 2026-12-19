@extends('layouts.app')
@section('title', 'Stock History')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/f-task.css') }}">
<style>
    .sh-summary .label { font-size: 12px; color: #6c757d; display:block; }
    .sh-summary .value { font-weight: 600; color: #212529; }
    .sh-route { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .sh-route .branch-pill { background:#f1f3f5; border:1px solid #dee2e6; border-radius:20px; padding:4px 14px; font-weight:600; }
    .sh-route .arrow { color:#E20A17; font-size:20px; }
    .sh-dot-success { background:#28a745 !important; }
    .sh-dot-danger  { background:#E20A17 !important; }
    .sh-chip { display:inline-block; background:#f8f9fa; border:1px solid #e9ecef; border-radius:6px; padding:2px 8px; font-size:12px; margin:0 6px 6px 0; }
</style>

<div class="page-wrapper bg-light-blue pt-0">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Stock History</div>
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ url()->previous() }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="container-fluid">

            {{-- ───────── SUMMARY ───────── --}}
            <div class="card mb-4">
                <div class="card-body sh-summary">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <h5 class="mb-0"><i class="ti ti-barcode text-primary me-2"></i>Chassis No : {{ $stock->chassisNo }}</h5>
                        <div>
                            @if($booking && $booking->invoiceNo)
                                <span class="badge bg-success">Sold</span>
                            @elseif($stock->isBooked == 1)
                                <span class="badge bg-warning">Booked</span>
                            @elseif($stock->inWardStatus == 1)
                                <span class="badge bg-secondary">Present</span>
                            @else
                                <span class="badge bg-danger">Transit</span>
                            @endif
                            <span class="badge bg-info ms-1"><i class="ti ti-map-pin"></i> {{ $currentLocation }}</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6 col-md-3"><span class="label">Model</span><span class="value">{{ $stock->modelName ?? '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Variant</span><span class="value">{{ $stock->variantName ?? '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Colour</span><span class="value">{{ $stock->colourName ?? '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Item</span><span class="value">{{ $stock->itemName ?? '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Battery No</span><span class="value">{{ $stock->batteryNo ?: '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Motor No</span><span class="value">{{ $stock->motorNo ?: '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Key No</span><span class="value">{{ $stock->keyNo ?: '-' }}</span></div>
                        <div class="col-6 col-md-3"><span class="label">Charger No</span><span class="value">{{ $stock->chargerNo ?: '-' }}</span></div>
                    </div>
                </div>
            </div>

            {{-- ───────── TIMELINE ───────── --}}
            <div class="timeline">

                {{-- 1) INWARD (default Main Branch) --}}
                <div class="timeline-item d-flex position-relative mb-4">
                    <div class="timeline-dot position-absolute start-0 top-0 translate-middle bg-primary rounded-circle sh-dot-success"></div>
                    <div class="timeline-line position-absolute start-0 top-0 bg-secondary" style="width:2px; height:100%; left:6px;"></div>

                    <div class="card ms-4 w-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between flex-wrap mb-2">
                                <h6 class="text-dark mb-2">
                                    <i class="ti ti-package-import text-primary me-2"></i> Stock Inward
                                    <span class="badge bg-success ms-2">Purchase</span>
                                </h6>
                                <small class="text-muted">
                                    <i class="fa fa-calendar me-1"></i>
                                    {{ $stock->inWardDate ? \Carbon\Carbon::parse($stock->inWardDate)->format('d-m-Y') : '-' }}
                                    {{ $stock->inWardTime ? ', '.\Carbon\Carbon::parse($stock->inWardTime)->format('h:i A') : '' }}
                                </small>
                            </div>

                            <div class="sh-route mb-3">
                                <span class="text-muted">Stock at</span>
                                <span class="branch-pill"><i class="ti ti-building-store me-1"></i>{{ $mainName }}</span>
                                <span class="text-muted">(Main Branch)</span>
                            </div>

                            <div class="row">
                                <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-user text-primary me-2"></i> Created By : <small class="text-muted">{{ $stock->purchaseCreatedByName }} ( {{ $stock->purchaseCreatedType ?? '-' }} )</small></h6></div>
                                <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-truck text-primary me-2"></i> Supplier : <small class="text-muted">{{ $stock->supplierName ?? '-' }}</small></h6></div>
                                <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-calendar text-primary me-2"></i> Purchase Date : <small class="text-muted">{{ $stock->purchaseDate ? \Carbon\Carbon::parse($stock->purchaseDate)->format('d-m-Y') : '-' }}</small></h6></div>
                                <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-file-invoice text-primary me-2"></i> Bill No : <small class="text-muted">{{ $stock->billNo ?? '-' }}</small></h6></div>
                                <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-file-invoice text-primary me-2"></i> Purchase Bill No : <small class="text-muted">{{ $stock->purchaseBillNo ?? '-' }}</small></h6></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2) STOCK TRANSFERS --}}
                @foreach($transfers as $t)
                    @php $verified = ((int)$t->superAdminVerify === 1 || (int)$t->isVerify === 1); @endphp
                    <div class="timeline-item d-flex position-relative mb-4">
                        <div class="timeline-dot position-absolute start-0 top-0 translate-middle bg-primary rounded-circle {{ $verified ? '' : 'sh-dot-danger' }}"></div>
                        <div class="timeline-line position-absolute start-0 top-0 bg-secondary" style="width:2px; height:100%; left:6px;"></div>

                        <div class="card ms-4 w-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between flex-wrap mb-2">
                                    <h6 class="text-dark mb-2">
                                        <i class="ti ti-transfer text-primary me-2"></i> Stock Transfer
                                        <small class="text-muted">( {{ $t->stockTransferCode }} )</small>
                                        @if($verified)
                                            <span class="badge bg-success ms-2">Verified</span>
                                        @else
                                            <span class="badge bg-danger ms-2">Pending Verification</span>
                                        @endif
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fa fa-calendar me-1"></i> Created :
                                        {{ $t->created ? \Carbon\Carbon::parse($t->created)->format('d-m-Y, h:i A') : '-' }}
                                    </small>
                                </div>

                                {{-- FROM -> TO --}}
                                <div class="sh-route mb-3">
                                    <span class="text-muted">From</span>
                                    <span class="branch-pill">{{ $t->fromName ?? '-' }}</span>
                                    <i class="ti ti-arrow-right arrow"></i>
                                    <span class="text-muted">To</span>
                                    <span class="branch-pill">{{ $t->toName ?? '-' }}</span>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mb-2 text-dark"><i class="fa fa-user text-primary me-2"></i> Created By :
                                            <small class="text-muted">{{ $t->createdByName }} ( {{ $t->createdType }} )</small></h6>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mb-2 text-dark"><i class="fa fa-calendar text-primary me-2"></i> Transfer Date :
                                            <small class="text-muted">{{ $t->date ? \Carbon\Carbon::parse($t->date)->format('d-m-Y') : '-' }}</small></h6>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mb-2 text-dark"><i class="fa fa-calendar-check text-primary me-2"></i> Entry Date :
                                            <small class="text-muted">{{ $t->entryDate ? \Carbon\Carbon::parse($t->entryDate)->format('d-m-Y') : '-' }}</small></h6>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mb-2 text-dark"><i class="fa fa-credit-card text-primary me-2"></i> Terms :
                                            <small class="text-muted">{{ $t->terms ?? '-' }}</small></h6>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6 class="mb-2 text-dark"><i class="fa fa-indian-rupee-sign text-primary me-2"></i> Dealer Price :
                                            <small class="text-muted">{{ $t->dealerPrice !== null ? number_format((float)$t->dealerPrice, 2) : '-' }}</small></h6>
                                    </div>
                                </div>

                                <div class="mt-1">
                                    <span class="sh-chip"><b>Chassis:</b> {{ $t->chassisNo ?: '-' }}</span>
                                    <span class="sh-chip"><b>Battery:</b> {{ $t->batteryNo ?: '-' }}</span>
                                    <span class="sh-chip"><b>Motor:</b> {{ $t->motorNo ?: '-' }}</span>
                                    <span class="sh-chip"><b>Key:</b> {{ $t->keyNo ?: '-' }}</span>
                                    <span class="sh-chip"><b>Charger:</b> {{ $t->chargerNo ?: '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- 3) BOOKING / SALE --}}
                @if($booking)
                    <div class="timeline-item d-flex position-relative mb-4">
                        <div class="timeline-dot position-absolute start-0 top-0 translate-middle bg-primary rounded-circle sh-dot-success"></div>
                        <div class="card ms-4 w-100">
                            <div class="card-body">
                                <h6 class="text-dark mb-3">
                                    <i class="ti ti-shopping-cart text-primary me-2"></i>
                                    {{ $booking->invoiceNo ? 'Sold to Customer' : 'Booked for Customer' }}
                                    <span class="badge {{ $booking->invoiceNo ? 'bg-success' : 'bg-warning' }} ms-2">
                                        {{ $booking->invoiceNo ? 'Invoiced' : 'Booked' }}
                                    </span>
                                </h6>
                                <div class="row">
                                    <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-user text-primary me-2"></i> Customer : <small class="text-muted">{{ $booking->customerName ?? '-' }}</small></h6></div>
                                    <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-phone text-primary me-2"></i> Mobile : <small class="text-muted">{{ $booking->customerMobile ?? '-' }}</small></h6></div>
                                    <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-hashtag text-primary me-2"></i> Booking No : <small class="text-muted">{{ $booking->bookingNo ?? '-' }}</small></h6></div>
                                    @if($booking->invoiceNo)
                                        <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-file-invoice text-primary me-2"></i> Invoice No : <small class="text-muted">{{ $booking->invoiceNo }}</small></h6></div>
                                        <div class="col-12 col-lg-4"><h6 class="mb-2 text-dark"><i class="fa fa-calendar text-primary me-2"></i> Invoice Date : <small class="text-muted">{{ $booking->invoiceDate ? \Carbon\Carbon::parse($booking->invoiceDate)->format('d-m-Y') : '-' }}</small></h6></div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($transfers->isEmpty())
                    <div class="text-center text-muted py-3">Is stock ka abhi tak koi transfer nahi hua.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection