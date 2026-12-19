@extends('employee.layouts.app')
@section('title', 'Follow-up')

@section('content')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@php
$todayDate = \Carbon\Carbon::today()->format('d-m-Y');
$createdBy = '';
$createdType = '';
$followDate = '';

if ($lastFollowUp) {
    $createdBy = $lastFollowUp->followupCreatedByName;
    $createdType = $lastFollowUp->createdType;
    $followDate = \Carbon\Carbon::parse($lastFollowUp->created)->format('d-m-Y');
}

$exDate = \Carbon\Carbon::parse($lead->expectedPurchaseDate)->format('d-m-Y');
$response = $lead->callResponse;
$disableBtn = !($lead->enquiryStatus == 'Invoice' || $lead->leadStatus == 'Lost');

$feedbackType = $leadfeedbackData->feedbackType ?? null;
$callResponse = $leadfeedbackData->callResponse ?? null;
$disableFeedbakBtnOld = !(($lead->enquiryStatus == 'Invoice' || $lead->leadStatus == 'Lost') && $lead->callResponse != 'Connected');
$disableFeedbakBtn = !(
    (
        $lead->enquiryStatus === 'Invoice'
        && $lead->callResponse !== 'Connected'
    )
    ||
    (
        $lead->leadStatus === 'Lost'
        && ($feedbackType !== 'Lost' || $callResponse !== 'Connected')
    )
);

$historyUrl = route('employee.salesexecutive.followup-history.index', $encryptedId);
@endphp

@php
$disabledAttr = $disableFeedbakBtn ? 'disabled' : '';
$disabledFollowAttr = $disableBtn ? '' : 'disabled';
$opacityClass = $disableFeedbakBtn ? 'opacity-50 pointer-events-none' : '';
$followOpacityClass = $disableBtn ? '' : 'opacity-50 pointer-events-none';
$isClosedClass = $isClosed ? 'opacity-50 pointer-events-none' : '';
$isClosedAtt = $isClosed ? 'disabled' : '';

$cardHtml = <<<HTML
    <div class="card shadow-sm" draggable="true">
        <div class="card-body px-4 py-4">
            <p class="m-0"><strong class="text-secondary"><i class="fa-regular fa-user"></i> L-Follow-up By :</strong> {$createdBy}</p>
            <p class="m-0 mb-1" style="padding-left: 117px;">({$createdType})</p>
            <p class="m-0 mb-1"><strong class="text-secondary"><i class="fa-regular fa-calendar-days"></i> Ex. Date :</strong> {$exDate}</p>
            <p class="m-0 mb-3"><strong class="text-secondary"><i class="fa-regular fa-calendar-days"></i> F-up Date :</strong> {$followDate}</p>
            <p class="m-0 btn-column"><button class="btn btn-sm btn-outline-secondary">{$response}</button></p>
        </div>
        <div class="card-footer-icons">
            <button class="btn-icon {$followOpacityClass} {$isClosedClass}" data-bs-toggle="modal" data-bs-target="#modal-call-details" {$disabledFollowAttr} {$isClosedAtt}>
                <i class="fa fa-arrow-right"></i>
            </button>
            <a class="btn-icon" href="{$historyUrl}">
                <i class="fa fa-history"></i>
            </a>
            <button class="btn-icon">
                <i class="fa fa-comment me-1"></i> <span>{$historyCount}</span>
            </button>
            <button class="btn-icon {$opacityClass} {$isClosedClass}" data-bs-toggle="modal" data-bs-target="#modal-feedback" {$disabledAttr} {$isClosedAtt}>
                <i class="fa fa-exchange-alt"></i>
            </button>
        </div>
    </div>
HTML;
@endphp

    <link rel="stylesheet" href="{{ asset('assets/css/f-task.css') }}">
    <div class="page-wrapper bg-light-blue pt-0">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <div class="section-title mb-2">Follow-up</div>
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

                <div class="row">
                    <main class="col-12 px-md-0">
                        <div>
                            <div class="p-3 board-wrap">
                                <div class="row py-2 board px-1">
                                    <div class="col" id="buy-column">
                                        <h2 class="h5"><i class="fa-solid fa-plus fa-xs text-secondary"></i> New
                                        </h2>
                                        @if($lead->callResponse == 'New')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="waiting-column">
                                        <h2 class="h5"><i class="fa fa-circle-nodes fa-xs text-secondary"></i> Connected
                                        </h2>
                                        @if($lead->callResponse == 'Connected')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="switchoff-column">
                                        <h2 class="h5"><i class="fa-solid fa-phone-slash fa-xs text-secondary"></i> Not Connected
                                        </h2>
                                        @if($lead->callResponse == 'Not Connected')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="pending-column">
                                        <h2 class="h5"><i class="fa fa-phone-volume fa-xs text-secondary"></i> Busy
                                        </h2>
                                        @if($lead->callResponse == 'Busy')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="received-column">
                                        <h2 class="h5"><i class="fa fa-toggle-off fa-xs text-secondary"></i> Switch Off
                                        </h2>
                                        @if($lead->callResponse == 'Switch Off')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                </div>
                                <div class="row py-2 board px-1">
                                    <div class="col" id="buy-column">
                                        <h2 class="h5"><i class="fa fa-circle-xmark fa-xs text-secondary"></i> Rejected
                                        </h2>
                                        @if($lead->callResponse == 'Rejected')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="waiting-column">
                                        <h2 class="h5"><i class="fa fa-rss fa-xs text-secondary"></i> Waiting
                                        </h2>
                                        @if($lead->callResponse == 'Waiting')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="switchoff-column">
                                        <h2 class="h5"><i class="fa-regular fa-circle-xmark fa-xs text-secondary"></i> Out Of Network
                                        </h2>
                                        @if($lead->callResponse == 'Out Of Network')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="pending-column">
                                        <h2 class="h5"><i class="fa-solid fa-phone fa-xs text-secondary"></i> Call Back
                                        </h2>
                                        @if($lead->callResponse == 'Call Back')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                    <div class="col" id="received-column">
                                        <h2 class="h5"><i class="fa-solid fa-ellipsis fa-2x text-secondary"></i> Other
                                        </h2>
                                        @if($lead->callResponse == 'Other')
                                        {!! $cardHtml !!}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>


                <!-- Modal 1: For Expected Date, Scheduled Date, Call Type -->
                <div class="modal fade" id="modal-call-details" tabindex="-1" aria-hidden="true">
                    <form id="addFollowupHistory" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Follow-up</h5>
                                    <button type="button" class="close bg-danger text-white fs-16"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="expectedDate">Expected Pur. Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" placeholder="Select Date"
                                                id="expectedPurchaseDate" name="expectedPurchaseDate" value="{{ \Carbon\Carbon::parse($lead->expectedPurchaseDate)->format('d-m-Y') }}">
                                            <span class="input-group-text calendar-icon" id="calendarBtn">
                                                <i class="fa-solid fa-calendar"></i>
                                            </span>
                                        </div>
                                        <div id="add-expectedPurchaseDate-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-lg-8 col-sm-12">
                                            <label for="scheduledDate">Next Scheduled Date</label>
                                            <!-- Date Picker with Calendar Icon -->
                                            <div class="input-group">
                                                <input type="text" class="form-control datepicker" placeholder="Select Date"
                                                    id="followUpDate" name="followUpDate" value="{{ \Carbon\Carbon::parse($lead->followUpDate)->format('d-m-Y') }}">
                                                <span class="input-group-text calendar-icon" id="calendarBtn">
                                                    <i class="fa-solid fa-calendar"></i>
                                                </span>
                                            </div>
                                            <div id="add-followUpDate-error" class="invalid-feedback d-none"></div>
                                        </div>
                                        <div class="col-lg-4 col-sm-12">
                                            <label for="scheduledDate">Call Time</label>
                                            <!-- Date Picker with Calendar Icon -->
                                            <div class="input-group">
                                                <input type="text" class="form-control flatpickr-time" name="callTime" id="callTime" value="{{ now()->format('h:i A') }}" placeholder="Select Time">
                                                <span class="input-group-text time-icon">
                                                    <i class="fa-solid fa-clock"></i>
                                                </span>
                                            </div>
                                            <div id="add-callTime-error" class="invalid-feedback d-none"></div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="callType">Call Response</label>
                                        <select class="form-select select2" name="callResponse" id="callResponse">
                                            <option value="New" {{ $lead->callResponse == 'New' ? 'selected' : '' }}>New</option>
                                            <option value="Connected" {{ $lead->callResponse == 'Connected' ? 'selected' : '' }}>Connected</option>
                                            <option value="Not Connected" {{ $lead->callResponse == 'Not Connected' ? 'selected' : '' }}>Not Connected</option>
                                            <option value="Busy" {{ $lead->callResponse == 'Busy' ? 'selected' : '' }}>Busy</option>
                                            <option value="Switch Off" {{ $lead->callResponse == 'Switch Off' ? 'selected' : '' }}>Switch Off</option>
                                            <option value="Rejected" {{ $lead->callResponse == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                            <option value="Waiting" {{ $lead->callResponse == 'Waiting' ? 'selected' : '' }}>Waiting</option>
                                            <option value="Out Of Network" {{ $lead->callResponse == 'Out Of Network' ? 'selected' : '' }}>Out Of Network</option>
                                            <option value="Call Back" {{ $lead->callResponse == 'Call Back' ? 'selected' : '' }}>Call Back</option>
                                            <option value="Other" {{ $lead->callResponse == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <div id="add-callResponse-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Call Discussion</label>
                                        <textarea class="form-control" name="callDiscussion" id="Discussion" placeholder="Call Discussion"></textarea>
                                    </div>
                                    @if($usercompany->advancedLeadSetting == 'Yes')
                                        <div class="mb-3">
                                            <label class="form-label">Enquiry Status</label>
                                            <select class="form-select select2" name="enquiryStatus" id="enquiryStatus" {{ $lead->enquiryStatus == 'Invoice' ? 'disabled' : '' }}>
                                                <option value="">Select Status</option>
                                                <option value="Exchange in Lineup" {{ $lead->enquiryStatus == 'Exchange in Lineup' ? 'selected' : '' }}>Exchange in Lineup</option>
                                                <option value="Banking Loan Process" {{ $lead->enquiryStatus == 'Banking Loan Process' ? 'selected' : '' }}>Banking Loan Process</option>
                                                <option value="Banking Loan Process Approved" {{ $lead->enquiryStatus == 'Banking Loan Process Approved' ? 'selected' : '' }}>Banking Loan Process Approved</option>
                                                <option value="Finance Process Approved" {{ $lead->enquiryStatus == 'Finance Process Approved' ? 'selected' : '' }}>Finance Process Approved</option>
                                                <option value="Finance Loan Process" {{ $lead->enquiryStatus == 'Finance Loan Process' ? 'selected' : '' }}>Finance Loan Process</option>
                                                <option value="Invoice" {{ $lead->enquiryStatus == 'Invoice' ? 'selected' : '' }} disabled>Invoice</option>
                                                <option value="On Time Cash and Purchase" {{ $lead->enquiryStatus == 'On Time Cash and Purchase' ? 'selected' : '' }}>On Time Cash and Purchase</option>
                                                <option value="Advance Payment" {{ $lead->enquiryStatus == 'Advance Payment' ? 'selected' : '' }}>Advance Payment</option>
                                            </select>
                                            <div id="add-enquiryStatus-error" class="invalid-feedback d-none"></div>
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary" id="addFollowupHistorySubmit" {{ $followDate == $todayDate ? 'disabled' : '' }}>Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                 <!-- Modal 2: For feedback -->
                <div class="modal fade" id="modal-feedback" tabindex="-1" aria-hidden="true">
                    <form id="addFeedback" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Feedback</h5>
                                    <button type="button" class="close bg-danger text-white fs-16"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <div class="d-flex">

                                            {{-- Invoice --}}
                                            <div class="form-check me-3">
                                                <input class="form-check-input" type="radio" name="feedbackType" value="Invoice"
                                                    {{ $lead->enquiryStatus == 'Invoice' ? 'checked' : '' }}
                                                    {{ $lead->leadStatus == 'Lost' ? 'disabled' : '' }}>
                                                <label class="form-check-label">Invoice</label>
                                            </div>

                                            {{-- Lost --}}
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="feedbackType" value="Lost"
                                                    {{ $lead->leadStatus == 'Lost' ? 'checked' : '' }}
                                                    {{ $lead->enquiryStatus == 'Invoice' ? 'disabled' : '' }}>
                                                <label class="form-check-label">Lost</label>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="callType">Call Response</label>
                                        <select class="form-select select2" name="feedbackCallResponse" id="feedbackCallResponse">
                                            <option value="New" {{ $lead->callResponse == 'New' ? 'selected' : '' }}>New</option>
                                            <option value="Connected" {{ $lead->callResponse == 'Connected' ? 'selected' : '' }}>Connected</option>
                                            <option value="Not Connected" {{ $lead->callResponse == 'Not Connected' ? 'selected' : '' }}>Not Connected</option>
                                            <option value="Busy" {{ $lead->callResponse == 'Busy' ? 'selected' : '' }}>Busy</option>
                                            <option value="Switch Off" {{ $lead->callResponse == 'Switch Off' ? 'selected' : '' }}>Switch Off</option>
                                            <option value="Rejected" {{ $lead->callResponse == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                            <option value="Waiting" {{ $lead->callResponse == 'Waiting' ? 'selected' : '' }}>Waiting</option>
                                            <option value="Out Of Network" {{ $lead->callResponse == 'Out Of Network' ? 'selected' : '' }}>Out Of Network</option>
                                            <option value="Call Back" {{ $lead->callResponse == 'Call Back' ? 'selected' : '' }}>Call Back</option>
                                            <option value="Other" {{ $lead->callResponse == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <div id="add-feedbackCallResponse-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    <div class="mb-3" id="blockNextDate">
                                        <label>Next Scheduled Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker"
                                                id="feedbackFollowUpDate"
                                                name="feedbackFollowUpDate"
                                                value="{{ \Carbon\Carbon::parse($lead->followUpDate)->format('d-m-Y') }}">
                                            <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                                        </div>
                                        <div id="add-feedbackFollowUpDate-error" class="invalid-feedback d-none"></div>
                                    </div>
                                    @if($usercompany->advancedLeadSetting == 'Yes')
                                        <div class="row mb-3" id="blockFeedback">
                                            <div class="col-lg-6 col-sm-12">
                                                <label>FeedBack</label>
                                                <select class="form-select select2" name="feedback" id="feedback">
                                                    <option value="">Select FeedBack</option>

                                                    @if ($lead->enquiryStatus == 'Invoice')
                                                        <option value="Delivery Experience">Delivery Experience</option>
                                                        <option value="Sales Executive Feedback">Sales Executive Feedback</option>
                                                        <option value="Vehicle Experience">Vehicle Experience</option>
                                                        <option value="Showroom Experience">Showroom Experience</option>
                                                        <option value="Documentation & Finance Experience">Documentation & Finance Experience</option>
                                                        <option value="Overall Satisfaction">Overall Satisfaction</option>
                                                        <option value="Additional Inputs">Additional Inputs</option>
                                                    @else
                                                        <option value="Sales/Enquiry Related">Sales/Enquiry Related</option>
                                                        <option value="Finance Related">Finance Related</option>
                                                        <option value="Product Related">Product Related</option>
                                                        <option value="Service/After-Sales Related">Service/After-Sales Related</option>
                                                        <option value="Customer Decision Related">Customer Decision Related</option>
                                                        <option value="Other Reasons">Other Reasons</option>
                                                    @endif
                                                </select>
                                                <div id="add-feedback-error" class="invalid-feedback d-none"></div>
                                            </div>
                                            <div class="col-lg-6 col-sm-12">
                                                <label>Sub FeedBack</label>
                                                <select class="form-select select2" name="subFeedback" id="subFeedback"></select>
                                                <div id="add-subFeedback-error" class="invalid-feedback d-none"></div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary" id="addFeedbackSubmit">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
    @endsection

    @push('scripts')
    <script>
        // Add validation
        $('#addFollowupHistory').validate({
            rules: {
                followUpDate: {
                    required: true
                },
                expectedPurchaseDate: {
                    required: true
                },
                callTime: {
                    required: true
                },
                enquiryStatus: {
                    required: true
                },
                callResponse: {
                    required: true
                },
            },
            messages: {
                followUpDate: {
                    required: "Please select Next Scheduled Date"
                },
                expectedPurchaseDate: {
                    required: "Please select expected purchase date"
                },
                callTime: {
                    required: "Please select call time"
                },
                enquiryStatus: {
                    required: "Please select enquiry status"
                },
                callResponse: {
                    required: "Please select call response"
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

                // Pass lead id here (Blade outputs the value)
                fd.append('leadId', "{{ $lead->id }}");

                $.ajax({
                    url: "{{ route('employee.salesexecutive.followup-history.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addFollowupHistorySubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#modal-call-details').modal('hide');
                        form.reset();
                        $('#addFollowupHistory').validate().resetForm();
                        $('#addFollowupHistory .is-valid, #addFollowupHistory .is-invalid').removeClass('is-valid is-invalid');
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Added') || alert('Added');
                        }

                        setTimeout(() => {
                            location.reload();
                        }, 600); // small delay to show toast
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id')||k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                        errSpan.insertAfter(el);
                                    }
                                }
                            });
                        } else {
                            window.toastr?.error('Error Added') || alert('Error Added');
                        }
                    },
                    complete: function() {
                        $('#addFollowupHistorySubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
            
        });


        $(document).ready(function () {

            function handleCallResponse() {
                let response = $("#feedbackCallResponse").val();

                if (response === "Connected") {
                    $("#blockNextDate").hide();
                    $("#blockFeedback").show();
                } else {
                    $("#blockNextDate").show();
                    $("#blockFeedback").hide();
                }
            }

            // run on load
            handleCallResponse();

            // run on change
            $("#feedbackCallResponse").change(function () {
                handleCallResponse();
            });


            // --- SUB FEEDBACK MAPPING ---
            const subFeedbackData = {
                "Delivery Experience": [
                    "Delivery Timeliness",
                    "Delivery Process Smoothness",
                    "Vehicle Handover Quality",
                    "Documentation Clarity",
                    "Demo Explanation Quality"
                ],
                "Sales Executive Feedback": [
                    "Sales Executive Behaviour",
                    "Product Knowledge",
                    "Communication Quality",
                    "Transparency in Pricing",
                    "Follow-up Support"
                ],
                "Vehicle Experience": [
                    "Vehicle Condition at Delivery",
                    "Features Explanation",
                    "Test Ride Experience",
                    "Initial Driving Satisfaction",
                    "Vehicle Cleanliness & Preparation"
                ],
                "Showroom Experience": [
                    "Showroom Ambience",
                    "Customer Waiting Time",
                    "Staff Professionalism",
                    "Hospitality (Tea/Water)",
                    "Ease of Process"
                ],
                "Documentation & Finance Experience": [
                    "Paperwork Accuracy",
                    "Loan/Finance Assistance",
                    "Insurance Explanation",
                    "RTO Processing Support",
                    "Delivery Kit Provided"
                ],
                "Overall Satisfaction": [
                    "Overall Buying Experience",
                    "Value for Money",
                    "Likelihood to Recommend (NPS)",
                    "Expectations Met",
                    "Rating (1–5 Star)"
                ],
                "Additional Inputs": [
                    "Suggestions for Improvement",
                    "Issues Faced (If Any)",
                    "Would You Come Again?",
                    "Open Remarks / Comments"
                ],

                // --- LOST RELATED ---
                "Sales/Enquiry Related": [
                    "Enquiry Lost",
                    "Wrong Enquiry",
                    "No Follow-up Contact",
                    "Delay in Response",
                    "Salesman Experience & Attitude",
                    "Personal Relationship",
                    "Better Deal From Other Dealer",
                    "Lost to Co-Dealer",
                    "Lost to Competition",
                    "Price Higher",
                    "Exchange Price Not Ok"
                ],
                "Finance Related": [
                    "Financing Problem",
                    "Delay Approval",
                    "Document Short",
                    "Down Payment Issue",
                    "Higher EMI",
                    "Loan Approved at Lower Value"
                ],
                "Product Related": [
                    "Features & Technology",
                    "Looks, Comfort & Design",
                    "Brand Popularity",
                    "Price Concern",
                    "Stock Not Available"
                ],
                "Service/After-Sales Related": [
                    "Service Network Not Available",
                    "Service Quality Poor",
                    "After-Sales Loss Feedback"
                ],
                "Customer Decision Related": [
                    "Purchase Plan Cancelled",
                    "Purchased Another Car",
                    "Purchased Used Car",
                    "Personal Issues"
                ],
                "Other Reasons": [
                    "Requirement Changed",
                    "Budget Issue",
                    "Not Interested"
                ]
            };

            // Handle Feedback Change → Load Sub Feedback
            $("#feedback").change(function () {
                let selected = $(this).val();
                let options = subFeedbackData[selected] || [];

                $("#subFeedback").empty();

                options.forEach(function (sub) {
                    $("#subFeedback").append(`<option value="${sub}">${sub}</option>`);
                });
            });

        });

        // Add validation
        $('#addFeedback').validate({
            rules: {
                feedbackFollowUpDate: {
                    required: true
                },
                feedback: {
                    required: true
                },
                subFeedback: {
                    required: true
                },
                feedbackCallResponse: {
                    required: true
                },
            },
            messages: {
                feedbackFollowUpDate: {
                    required: "Please select Next Scheduled Date"
                },
                feedback: {
                    required: "Please select feedback"
                },
                subFeedback: {
                    required: "Please select sub feedback"
                },
                feedbackCallResponse: {
                    required: "Please select call response"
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

                // Pass lead id here (Blade outputs the value)
                fd.append('leadId', "{{ $lead->id }}");

                $.ajax({
                    url: "{{ route('employee.salesexecutive.followup-history.addFeedback') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addFeedbackSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#modal-feedback').modal('hide');
                        form.reset();
                        $('#addFeedback').validate().resetForm();
                        $('#addFeedback .is-valid, #addFeedback .is-invalid').removeClass('is-valid is-invalid');
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Added') || alert('Added');
                        }

                        setTimeout(() => {
                            location.reload();
                        }, 600); // small delay to show toast
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id')||k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                        errSpan.insertAfter(el);
                                    }
                                }
                            });
                        } else {
                            window.toastr?.error('Error Added') || alert('Error Added');
                        }
                    },
                    complete: function() {
                        $('#addFeedbackSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
            
        });
    </script>
    @endpush