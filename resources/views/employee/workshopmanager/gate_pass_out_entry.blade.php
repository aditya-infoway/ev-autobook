@extends('employee.layouts.app')
@section('title', 'Out Gate Pass')

@section('content')

<style>
    .field-section-label {
        font-size: 13px; font-weight: 600; color: #003399;
        text-transform: uppercase; letter-spacing: .06em;
        padding: 6px 0 4px; border-bottom: 2px solid #e8f0fe; margin-bottom: 14px;
    }
    .yn-radio-group { display: flex; gap: 18px; }
    .yn-radio-group .form-check { margin: 0; }
    .yes-radio:checked { background-color: #0f6e56 !important; border-color: #0f6e56 !important; }
    .no-radio:checked  { background-color: #dc2626 !important; border-color: #dc2626 !important; }
    .voice-table td { vertical-align: middle; }
    .voice-text { font-weight: 600; font-size: 13.5px; color: #1a1a2e; }
    .gp-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1rem; border-top: 1px solid #e2e8f0; margin-top: 1.5rem;
    }
    .btn-gp-submit {
        background: #0f6e56; color: #fff; border: none; border-radius: 8px;
        padding: 9px 26px; font-size: 14px; font-weight: 500;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
    }
    .btn-gp-submit:hover { background: #0c5945; color: #fff; }
    #backBtn { position: fixed; top: 80px; right: 30px; z-index: 1050; }
    .invalid-feedback:not(.d-none) { display: block; }
</style>

<div class="page-wrapper bg-light-blue">
<div class="main-wrapper purchase-entry">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title mb-0">Out Gate Pass</div>
        <a href="{{ route('employee.workshopmanager.gate-pass-out') }}" id="backBtn" class="btn btn-primary px-4">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form id="gatepassOutForm" autocomplete="off">
        @csrf

        {{-- ═══ GATE PASS DETAILS ═══ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-id-badge-2 me-1"></i>Gate Pass Details</div>
                <div class="row g-3">

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Gate Pass No</label>
                        <select class="form-select select2" name="gatepassId" id="gatepassId">
                            <option value="">Select Gate Pass No</option>
                            @foreach($gatePassList as $gp)
                                <option value="{{ $gp->id }}">{{ $gp->gatePassNo }}</option>
                            @endforeach
                        </select>
                        <div id="add-gatepassId-error" class="invalid-feedback d-none"></div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" name="gatePassOutDate"
                                   id="gatePassOutDate" value="{{ $currentDate }}" placeholder="Select Date">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                        <div id="add-gatePassOutDate-error" class="invalid-feedback d-none"></div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Time</label>
                        <div class="input-group">
                            <input type="text" class="form-control flatpickr-time" name="gatePassOutTime"
                                   id="gatePassOutTime" value="{{ $currentTime }}" placeholder="Select Time">
                            <span class="input-group-text time-icon"><i class="fa-solid fa-clock"></i></span>
                        </div>
                        <div id="add-gatePassOutTime-error" class="invalid-feedback d-none"></div>
                    </div>

                    <div class="col-lg-3 col-md-6"></div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Name of Customer</label>
                        <input type="text" class="form-control" id="customerName" placeholder="Customer Name" readonly>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Mobile No</label>
                        <input type="text" class="form-control" id="mobileNo" placeholder="Mobile No" readonly>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Out Name</label>
                        <input type="text" class="form-control" name="outName" id="outName"
                            placeholder="Enter Name" maxlength="100">
                        <div id="add-outName-error" class="invalid-feedback d-none"></div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Out Mobile No</label>
                        <input type="text" class="form-control" name="outMobileNo" id="outMobileNo"
                            placeholder="Enter Mobile No" maxlength="10" inputmode="numeric">
                        <div id="add-outMobileNo-error" class="invalid-feedback d-none"></div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold d-block">Invoice Generated</label>
                        <div class="yn-radio-group mt-2">
                            <div class="form-check">
                                <input class="form-check-input yes-radio" type="radio" name="invoiceGenerated" id="inv_yes" value="Yes">
                                <label class="form-check-label" for="inv_yes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input no-radio" type="radio" name="invoiceGenerated" id="inv_no" value="No" checked>
                                <label class="form-check-label" for="inv_no">No</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold d-block">Payment Received</label>
                        <div class="yn-radio-group mt-2">
                            <div class="form-check">
                                <input class="form-check-input yes-radio" type="radio" name="paymentReceived" id="pay_yes" value="Yes">
                                <label class="form-check-label" for="pay_yes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input no-radio" type="radio" name="paymentReceived" id="pay_no" value="No" checked>
                                <label class="form-check-label" for="pay_no">No</label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ═══ REMARKS + RATING ═══ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-notes me-1"></i>Remarks</div>
                <div class="row g-3">
                    <div class="col-lg-6">
                        <label class="form-label fw-bold">Service Technician Remark</label>
                        <textarea class="form-control" rows="3" name="serviceTechnicianRemark"
                                  id="serviceTechnicianRemark" placeholder="Service Technician Remark"></textarea>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label fw-bold">Workshop Manager Remark</label>
                        <textarea class="form-control" rows="3" name="workshopManagerRemark"
                                  id="workshopManagerRemark" placeholder="Workshop Manager Remark"></textarea>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-bold">Customer Rating (0 - 5)</label>
                        <input type="number" class="form-control" name="customerRating" id="customerRating"
                               min="0" max="5" step="0.5" placeholder="Customer Rating">
                        <div id="add-customerRating-error" class="invalid-feedback d-none"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══ CUSTOMER VOICE Yes/No ═══ --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="field-section-label"><i class="ti ti-message-2 me-1"></i>Customer Voice</div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 voice-table">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>Customer Voice</th>
                                <th style="width:220px;" class="text-center">Done?</th>
                            </tr>
                            {{-- All row --}}
                            <tr id="allVoiceRow" style="display:none;">
                                <th></th>
                                <th>All</th>
                                <th>
                                    <div class="yn-radio-group justify-content-center">
                                        <div class="form-check">
                                            <input class="form-check-input yes-radio" type="radio" name="voiceAll" id="all_yes" value="Yes" checked>
                                            <label class="form-check-label" for="all_yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input no-radio" type="radio" name="voiceAll" id="all_no" value="No">
                                            <label class="form-check-label" for="all_no">No</label>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="voiceBody">
                            <tr><td colspan="3" class="text-center text-muted">Select a gate pass no to load customer voices.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="gp-footer">
            <button type="submit" id="addGatePassOutSubmit" class="btn-gp-submit">
                <i class="ti ti-device-floppy me-1"></i> Submit
            </button>
        </div>

    </form>
</div>
</div>

@endsection

@push('scripts')
<script>
$(function () {

    /* ── Gate pass select → customer + voices load ── */
    function resetVoices() {
        $('#customerName, #mobileNo').val('');
        $('#allVoiceRow').hide();
        $('#voiceBody').html('<tr><td colspan="3" class="text-center text-muted">Select a gate pass no to load customer voices.</td></tr>');
    }

    $('#gatepassId').on('change', function () {
        const id = $(this).val();
        $(this).removeClass('is-invalid');
        $('#add-gatepassId-error').addClass('d-none').text('');

        if (!id) { resetVoices(); return; }

        $.ajax({
            url: "{{ route('employee.workshopmanager.gate-pass-out.voices') }}",
            method: 'GET',
            data: { gatepassId: id },
            success: function (res) {
                $('#customerName').val(res.customerName || '');
                $('#mobileNo').val(res.mobileNo || '');

                const $body = $('#voiceBody').empty();

                if (!res.voices || !res.voices.length) {
                    $('#allVoiceRow').hide();
                    $body.html('<tr><td colspan="3" class="text-center text-muted">No customer voice found for this gate pass.</td></tr>');
                    return;
                }

                res.voices.forEach(function (v, i) {
                    $body.append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td class="voice-text">${$('<div>').text(v.voiceText || '').html()}</td>
                            <td>
                                <div class="yn-radio-group justify-content-center">
                                    <div class="form-check">
                                        <input class="form-check-input yes-radio voice-radio" type="radio"
                                            name="voiceStatus[${v.id}]" id="vs_${v.id}_yes" value="Yes" checked>
                                        <label class="form-check-label" for="vs_${v.id}_yes">Yes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input no-radio voice-radio" type="radio"
                                            name="voiceStatus[${v.id}]" id="vs_${v.id}_no" value="No">
                                        <label class="form-check-label" for="vs_${v.id}_no">No</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `);
                });

                $('#all_yes').prop('checked', true);
                $('#allVoiceRow').show();
            },
            error: function () {
                resetVoices();
                toastr.error('Failed to load gate pass details.');
            }
        });
    });

    /* ── "All" radio → sab rows set ── */
    $(document).on('change', 'input[name="voiceAll"]', function () {
        const val = $(this).val();
        $('#voiceBody .voice-radio[value="' + val + '"]').prop('checked', true);
    });

    /* ── Koi row badle to "All" sync ── */
    $(document).on('change', '.voice-radio', function () {
        const total = $('#voiceBody tr').length;
        const yes   = $('#voiceBody .voice-radio[value="Yes"]:checked').length;
        const no    = $('#voiceBody .voice-radio[value="No"]:checked').length;

        if (yes === total)      $('#all_yes').prop('checked', true);
        else if (no === total)  $('#all_no').prop('checked', true);
        else                    $('input[name="voiceAll"]').prop('checked', false);
    });

    /* ── Validation + Submit ── */
    $('#gatepassOutForm').validate({
        ignore: [],
        rules: {
            gatepassId:      { required: true },
            gatePassOutDate: { required: true },
            gatePassOutTime: { required: true },
            outName:     { required: true },
            outMobileNo: { required: true, digits: true, minlength: 10, maxlength: 10 },
            customerRating:  { number: true, min: 0, max: 5 }
        },
        messages: {
            gatepassId:      { required: "Please select gate pass no" },
            gatePassOutDate: { required: "Please select a date" },
            gatePassOutTime: { required: "Please select a time" },
            outName:     { required: "Please enter name" },
            outMobileNo: {
                required: "Please enter mobile number",
                digits: "Please enter only digits",
                minlength: "Mobile number must be exactly 10 digits",
                maxlength: "Mobile number must be exactly 10 digits"
            },
            customerRating:  { number: "Enter valid rating", min: "Minimum 0", max: "Maximum 5" }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function (error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) target.removeClass('d-none').html(error.text());
            else error.insertAfter(element);
        },
        highlight: function (el) { $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function (el) {
            $(el).removeClass('is-invalid');
            $(`#add-${el.id || el.name}-error`).addClass('d-none').text('');
        },
        submitHandler: function (form, event) {
            event.preventDefault();

            $.ajax({
                url: "{{ route('employee.workshopmanager.gate-pass-out.store') }}",
                method: 'POST',
                data: $(form).serialize(),
                beforeSend: function () { $('#addGatePassOutSubmit').prop('disabled', true); },
                success: function (res) {
                    toastr.success(res?.success || 'Data saved successfully.');
                    setTimeout(function () {
                        window.location.href = "{{ route('employee.workshopmanager.gate-pass-out') }}";
                    }, 700);
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function (field) {
                            const el = $(`[name="${field}"]`);
                            if (!el.length) return;
                            el.addClass('is-invalid');
                            let box = $(`#add-${el.attr('id')}-error`);
                            if (!box.length) box = $('<span class="text-danger small"></span>').insertAfter(el);
                            box.text(errs[field][0]).removeClass('d-none');
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                    }
                },
                complete: function () { $('#addGatePassOutSubmit').prop('disabled', false); }
            });
        }
    });

});
</script>
@endpush