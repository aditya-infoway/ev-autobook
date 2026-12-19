@extends('mainbranch.layouts.app')
@section('title', 'Follow-up History')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/f-task.css') }}">
<div class="page-wrapper bg-light-blue pt-0">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Follow-up History</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ url()->previous() }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="container-fluid">

             <div class="modal-body">
                    <ul class="nav nav-tabs justify-content-center mb-3" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="followup-tab" data-bs-toggle="tab"
                                data-bs-target="#followup-content" type="button" role="tab" aria-controls="followup-content"
                                aria-selected="true">Follow-up History</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="feedback-tab" data-bs-toggle="tab"
                                data-bs-target="#feedback-content" type="button" role="tab"
                                aria-controls="feedback-content" aria-selected="false">FeedBack History</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active task-history" id="followup-content" role="tabpanel"
                            aria-labelledby="followup-tab">
                            <div class="timeline">
                                @foreach ($followupHistoryList as $item)
                                    <div class="timeline-item d-flex position-relative mb-4">

                                        <!-- Dot -->
                                        <div class="timeline-dot position-absolute start-0 top-0 translate-middle bg-primary rounded-circle"></div>

                                        <!-- Line -->
                                        <div class="timeline-line position-absolute start-0 top-0 bg-secondary"
                                            style="width:2px; height:100%; left:6px;"></div>

                                        <!-- Card -->
                                        <div class="card ms-4 w-100">
                                            <div class="card-body">

                                                <div class="row align-items-center">
                                                    <div class="col-12 col-lg-8">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-user text-primary me-2"></i>
                                                            {{ $lead->createdByName }}
                                                            <small class="text-muted">( {{ $lead->createdType }} )</small>
                                                        </h6>
                                                    </div>
                                                    <div class="col-12 col-lg-4">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-user text-primary me-2"></i> Employee Name :
                                                            <small class="text-muted">{{ $item->createdByName }}
                                                            ( {{ $item->createdType }} )</small>
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center">
                                                    <div class="col-12 col-lg-8">
                                                    <h6 class="mb-2 text-dark">
                                                        <i class="fa fa-calendar text-primary me-2"></i> Follow-up Date :
                                                        {{ $item->followUpDate ? \Carbon\Carbon::parse($item->followUpDate)->format('d-m-Y') : '-' }}
                                                    </h6>
                                                    </div>
                                                    <div class="col-12 col-lg-4 mb-2">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-calendar text-primary me-2"></i>
                                                            Created Date & Time :
                                                            <small class="text-muted">
                                                                {{ \Carbon\Carbon::parse($item->created)->format('d-m-Y, h:i A') }}
                                                            </small>
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-lg-12">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-clock text-primary me-2"></i> Follow-up Time :
                                                            {{ $item->callTime ? \Carbon\Carbon::parse($item->callTime)->format('h:i A') : '-' }}
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-lg-12">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-calendar text-primary me-2"></i> Ex. Pu. Date :
                                                            {{ $item->followUpDate ? \Carbon\Carbon::parse($item->expectedPurchaseDate)->format('d-m-Y') : '-' }}
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-lg-12">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-phone text-primary me-2"></i> Call Response :
                                                            <button class="btn btn-sm btn-secondary" style="border-radius: 20px;">{{ $item->callResponse }}</button>
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-lg-12">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa-brands fa-nfc-symbol text-primary me-2"></i> Call Discussion :
                                                            {{ $item->callDiscussion }}
                                                        </h6>
                                                    </div>
                                                </div>
                                                @if($usercompany->advancedLeadSetting == 'Yes')
                                                    <div class="row">
                                                        <div class="col-12 col-lg-12">
                                                            <h6 class="mb-2 text-dark">
                                                                <i class="fa-regular fa-circle-check text-primary me-2"></i> Enquiry Status :
                                                                {{ $item->enquiryStatus }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="tab-pane fade task-history" id="feedback-content" role="tabpanel" aria-labelledby="feedback-tab">
                           <div class="timeline">
                                @foreach ($leadfeedbackList as $leadIitem)
                                    <div class="timeline-item d-flex position-relative mb-4">

                                        <!-- Dot -->
                                        <div class="timeline-dot position-absolute start-0 top-0 translate-middle bg-primary rounded-circle"></div>

                                        <!-- Line -->
                                        <div class="timeline-line position-absolute start-0 top-0 bg-secondary"
                                            style="width:2px; height:100%; left:6px;"></div>

                                        <!-- Card -->
                                        <div class="card ms-4 w-100">
                                            <div class="card-body">

                                               <div class="row align-items-center">
                                                    <div class="col-12 col-lg-8">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-user text-primary me-2"></i>
                                                            {{ $lead->createdByName }}
                                                            <small class="text-muted">( {{ $lead->createdType }} )</small>
                                                        </h6>
                                                    </div>
                                                    <div class="col-12 col-lg-4">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa fa-user text-primary me-2"></i> Employee Name :
                                                            {{ $leadIitem->createdByName }}
                                                            <small class="text-muted">( {{ $leadIitem->createdType }} )</small>
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center">
                                                    <div class="col-12 col-lg-8">
                                                    <h6 class="mb-2 text-dark">
                                                        <i class="fa fa-phone text-primary me-2"></i> Call Response :
                                                        <button class="btn btn-sm btn-secondary" style="border-radius: 20px;">{{ $leadIitem->callResponse }}</button>
                                                    </h6>
                                                    </div>
                                                    <div class="col-12 col-lg-4 mb-2">
                                                        <small class="text-muted">
                                                            <i class="fa fa-calendar me-2"></i>
                                                            Created Date & Time :
                                                            {{ \Carbon\Carbon::parse($leadIitem->created)->format('d-m-Y, h:i A') }}
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-lg-12">
                                                        <h6 class="mb-2 text-dark">
                                                            <i class="fa-regular fa-circle-check text-primary me-2"></i> FeedBack Status :
                                                            @if($leadIitem->feedbackType == 'Invoice')
                                                                <button class="btn btn-sm btn-success" style="border-radius: 20px;">Sold</button>
                                                            @else
                                                                <button class="btn btn-sm btn-primary" style="border-radius: 20px;">Lost</button>
                                                            @endif
                                                        </h6>
                                                    </div>
                                                </div>
                                                @if($leadIitem->callResponse != 'Connected')
                                                    <div class="row">
                                                        <div class="col-12 col-lg-12">
                                                            <h6 class="mb-2 text-dark">
                                                                <i class="fa fa-calendar text-primary me-2"></i> Follow-up Date :
                                                                {{ $leadIitem->followUpDate ? \Carbon\Carbon::parse($item->followUpDate)->format('d-m-Y') : '-' }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if($leadIitem->callResponse == 'Connected')
                                                    <div class="row">
                                                        <div class="col-12 col-lg-12">
                                                            <h6 class="mb-2 text-dark">
                                                                <i class="fa-regular fa-message text-primary me-2"></i> FeedBack :
                                                                {{ $leadIitem->feedback  }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-lg-12">
                                                            <h6 class="mb-2 text-dark">
                                                                <i class="fa-regular fa-comments text-primary me-2"></i> Sub FeedBack :
                                                                {{ $leadIitem->subFeedback  }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>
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
@endsection