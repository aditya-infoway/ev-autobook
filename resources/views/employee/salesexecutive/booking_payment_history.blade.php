@extends('employee.layouts.app')
@section('title', 'Booking Balance Payment History')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <div class="section-title mb-0">Booking Balance Payment History</div>
            </div>
            <div class="page-btn">
                <a href="{{ route('employee.salesexecutive.booking-refund') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div> <!-- /product list -->

        <div class="row">
            <div class="col-lg-12 col-sm-12">
                <div class="client-vehicle-box p-3 mb-4">
                    <div class="row">
        
                        <!-- Client Info -->
                        <div class="col-md-6 border-end">
        
                           <div class="info-row">
                                <label class="fw-bold">Quotation No</label>
                                <span>{{$leadData->quotationNo}}</span>
                            </div>
                           <div class="info-row">
                                <label class="fw-bold">Customer Name</label>
                                <span>{{$leadData->accountName}}</span>
                            </div>
                           <div class="info-row">
                                <label class="fw-bold">Mobile No</label>
                                <span>{{$leadData->mobileNo}}</span>
                            </div>
                        </div>
        
                        <!-- Vehicle Info -->
                        <div class="col-md-6 ps-md-4">
        
                            <div class="info-row">
                                <label class="fw-bold">Created By</label>
                                <span>{{$leadData->createdByName}} ({{$leadData->createdType}})</span>
                            </div>
                            <div class="info-row">
                                <label class="fw-bold">Model</label>
                                <span>{{$leadData->modelName}}</span>
                            </div>
        
                            <div class="info-row">
                                <label class="fw-bold">Variant</label>
                                <span>{{{$leadData->variantName}}}</span>
                            </div>
        
                            <div class="info-row">
                                <label class="fw-bold">Colour</label>
                                <span>{{$leadData->colourName}}</span>
                            </div>
        
                        </div>
        
                    </div>
        
                </div>
            </div>
        </div>

        <div class="row">

            <!-- Top Selling Products -->
            <div class="col-xxl-12 col-md-12 d-flex">
                <div class="card flex-fill sales-card">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-pink fs-16 me-2">
                               <i class="ti ti-currency-rupee"></i>
                            </span>
                            <h5 class="card-title mb-0">Payment Info</h5>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body sales-body pt-0">
                        <!-- Table Header -->
                        <div class="row fw-bold border-bottom py-2 text-center sales-row bg-lightgray">
                            <div class="col-2">Vou. No</div>
                            <div class="col-2">Date</div>
                            <div class="col-2">Mode</div>
                            <div class="col-3">Amount</div>
                            <div class="col-3">Created By</div>

                        </div>

                        <!-- Scrollable Area -->
                        <div class="sales-scroll">

                            @if(count($paymentHistory))
                                @foreach($paymentHistory as $pay)
                                    <div class="row py-2 border-bottom text-center sales-row">
                                        <div class="col-2 text-truncate">
                                            {{$pay->unicode}}
                                        </div>
                                        <div class="col-2 text-truncate">
                                            {{$pay->date}}
                                        </div>
                                        <div class="col-2 text-truncate">
                                            {{$pay->mode}}
                                        </div>
                                        <div class="col-3">{{ \App\Http\Controllers\Controller::indian($pay->amount) }}</div>
                                        <div class="col-3">{{$pay->createdByName}} <br>({{$pay->createdType}})</div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-12 text-truncate">No payment history</div>
                                </div>
                            @endif
                            <!-- Add more rows to test scroll -->
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection