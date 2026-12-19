@extends('employee.layouts.app')
@section('title', 'New Chassis Allot')

@section('content')
<style>
    .account-preview-pdf-box {
        max-width: 100%;
        max-height: 120px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">New Chassis Allot</div>
            <a href="{{ route('employee.salesexecutive.booking') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="chassisAllotForm" autocomplete="off">
            @csrf
            <input type="hidden" name="leadId" id="leadId" value="{{ $leadData->id }}">

            <!-- Top Form Fields — sab readonly -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">
                <div class="col-lg-3">
                    <label class="form-label">Booking No</label>
                    <input type="text" class="form-control" value="{{ $leadData->bookingNo }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Booking Date</label>
                    <input type="text" class="form-control" value="{{ $leadData->bookingDate }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Model</label>
                    <input type="text" class="form-control" value="{{ $leadData->modelName }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Variant</label>
                    <input type="text" class="form-control" value="{{ $leadData->variantName }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Colour</label>
                    <input type="text" class="form-control" value="{{ $leadData->colourName }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" class="form-control" value="{{ $leadData->customerName }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Mobile No</label>
                    <input type="text" class="form-control" value="{{ $leadData->mobileNo }}" readonly>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">City</label>
                    <input type="text" class="form-control" value="{{ $leadData->cityName }}" readonly>
                </div>
            </div>

            <!-- ===== NEW CHASSIS SELECT (sirf yahi active) ===== -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">
                <div class="col-lg-8 col-md-8 col-sm-12">
                    <label class="form-label fw-bold">Select New Chassis No</label>
                    <select class="form-select select2" id="purchasedetailsId" name="purchasedetailsId">
                        <option value="">Select Chassis No</option>
                    </select>
                    <div id="add-purchasedetailsId-error" class="invalid-feedback d-none"></div>
                </div>
            </div>

            <!-- New chassis preview (readonly, auto-fill hote hi) -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">
                <div class="col-md-2 mb-3">
                    <label class="form-label">New Chassis No</label>
                    <input type="text" class="form-control" id="newChassisNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">New Battery No</label>
                    <input type="text" class="form-control" id="newBatteryNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">New Key No</label>
                    <input type="text" class="form-control" id="newKeyNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">New Motor No</label>
                    <input type="text" class="form-control" id="newMotorNo" readonly>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">New Charger No</label>
                    <input type="text" class="form-control" id="newChargerNo" readonly>
                </div>
            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="allotSaveBtn" class="btn btn-primary px-4">Request</button>
                </div>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function () {

        const leadId = $('#leadId').val();

        function formatDate(dateStr){
            if(!dateStr) return '';
            let date = new Date(dateStr);
            let day = String(date.getDate()).padStart(2, '0');
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let year = date.getFullYear();
            return day + '-' + month + '-' + year;
        }

        function formatOption(option) {
            if (!option.id) return option.text;

            const $original = $('#purchasedetailsId option[value="' + option.id + '"]');
            if (!$original.length) return option.text;

            const chassis = $original.attr('data-chassis') || '';
            const battery = $original.attr('data-battery') || '';
            const key     = $original.attr('data-key') || '';
            const motor   = $original.attr('data-motor') || '';
            const charger = $original.attr('data-charger') || '';
            const date    = $original.attr('data-date') || '';

            if (!chassis && !battery && !key && !motor && !charger && !date) {
                return option.text;
            }

            let daysDiff = '';
            if (date) {
                const parts = date.split('-');
                if (parts.length === 3) {
                    const inwardDate = new Date(parts[2], parts[1] - 1, parts[0]);
                    const today = new Date();
                    inwardDate.setHours(0,0,0,0);
                    today.setHours(0,0,0,0);
                    daysDiff = Math.floor((today - inwardDate) / (1000 * 60 * 60 * 24));
                }
            }

            return `
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 10px; border-radius:8px;">
                <div>
                    <div style="font-weight:600; font-size:14px;">
                        Chassis No : ${chassis} <br>
                        Battery No : ${battery} <br>
                        Key No : ${key} <br>
                        Motor No : ${motor} <br>
                        Charger No : ${charger}
                    </div>
                </div>
                <div>
                    <div style="font-weight:600;">Inward Date :
                        <span style="font-size:11px; background:#f1f3f5; padding:4px 8px; border-radius:6px; color:#555; white-space:nowrap;">${date}</span>
                    </div>
                    <div style="font-weight:600; margin-top:5px;">
                        Days :
                        <span style="font-size:11px; background:#f1f3f5; padding:4px 8px; border-radius:6px; color:#555; white-space:nowrap;">${daysDiff}</span>
                    </div>
                </div>
            </div>
            `;
        }

        function formatSelection(option) {
            if (!option.id) return option.text;
            const $original = $('#purchasedetailsId option[value="' + option.id + '"]');
            if (!$original.length) return option.text;
            return $original.attr('data-chassis') || option.text;
        }

        $('#purchasedetailsId').select2({
            placeholder: "Select Chassis No",
            width: '100%',
            templateResult: formatOption,
            templateSelection: formatSelection,
            escapeMarkup: function (markup) { return markup; }
        });

        $('#purchasedetailsId').on('change', function () {
            let selected = $(this).find(':selected');
            $('#newChassisNo').val(selected.data('chassis') || '');
            $('#newBatteryNo').val(selected.data('battery') || '');
            $('#newKeyNo').val(selected.data('key') || '');
            $('#newMotorNo').val(selected.data('motor') || '');
            $('#newChargerNo').val(selected.data('charger') || '');
        });

        // ===== Available chassis list load karo (same model/variant/colour, not booked) =====
        $.ajax({
            url: "/employee/sales-executive/get-quotation-data/" + leadId,
            type: "GET",
            success: function (res) {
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
                                data-date="${formatDate(item.inWardDate)}"
                            >
                                ${item.chassisNo}
                            </option>
                        `);
                    });
                } else {
                    $dropdown.append('<option value="">No Chassis Available</option>');
                }

                $dropdown.trigger('change');
            },
            error: function() {
                toastr.error('Failed to load chassis list.');
            }
        });

        // Validation
        $('#chassisAllotForm').validate({
            rules: {
                purchasedetailsId: { required: true }
            },
            messages: {
                purchasedetailsId: { required: "Please select new chassis no" }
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

                $.ajax({
                    url: "{{ route('employee.salesexecutive.new-chassis-allot.store') }}",
                    method: 'POST',
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#allotSaveBtn').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res?.success) {
                            toastr.success(res.success);
                        } else {
                            toastr.success("Chassis allotted successfully.");
                        }
                        setTimeout(function () {
                            window.location.href = "{{ route('employee.salesexecutive.booking') }}";
                        }, 700);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const target = $(`#add-${k}-error`);
                                if (target.length) target.removeClass('d-none').text(errs[k][0]);
                            });
                        } else {
                            toastr.error(xhr.responseJSON?.error || "Something went wrong.");
                        }
                    },
                    complete: function() {
                        $('#allotSaveBtn').prop('disabled', false);
                    }
                });
            }
        });

    });
</script>
@endpush