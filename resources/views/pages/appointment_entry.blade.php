@extends('layouts.app')
@section('title', 'Appointment Entry')

@php
$encryptedGroupId = Crypt::encryptString(34);
@endphp
@section('content')
{{-- Quill CSS --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
     .hidden { display: none !important; }

    .highlight-edit-row {
        background-color: #e6e6e6 !important;
        border: 2px solid #e6e6e6 !important;
        box-shadow: 0 0 8px rgba(223,220,214,0.6);
        transition: all 0.2s ease;
    }
    .highlight-edit-row td { background-color: inherit !important; }

    /* ── Search Dropdown ── */
    #searchDropdown {
        border: 1px solid #dee2e6 !important;
        border-radius: 10px !important;
        box-shadow: 0 6px 24px rgba(0,0,0,0.10) !important;
        background: #fff !important;
        overflow: hidden;
    }
    .search-result-item { transition: background 0.15s ease; }
    .search-result-item:hover { background-color: #f0f4ff !important; }
    .search-result-item:last-child { border-bottom: none !important; }

    /* ── Quill Rich Text Editor ── */
    .quill-wrapper {
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }
    .quill-wrapper .ql-toolbar {
        border: none !important;
        border-bottom: 1px solid #e9ecef !important;
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 0;
    }
    .quill-wrapper .ql-container {
        border: none !important;
        font-size: 14px;
        font-family: inherit;
    }
    .quill-wrapper .ql-editor {
        min-height: 130px;
        padding: 12px 16px;
        color: #1a1a2e;
    }
    .quill-wrapper .ql-editor.ql-blank::before {
        color: #adb5bd;
        font-style: normal;
        font-size: 13px;
    }
    .quill-wrapper .ql-toolbar .ql-formats button:hover .ql-stroke,
    .quill-wrapper .ql-toolbar .ql-formats button.ql-active .ql-stroke {
        stroke: #1a56db !important;
    }
    .quill-wrapper .ql-toolbar .ql-formats button:hover .ql-fill,
    .quill-wrapper .ql-toolbar .ql-formats button.ql-active .ql-fill {
        fill: #1a56db !important;
    }

    /* ── Section Label ── */
    .field-section-label {
        font-size: 13px;
        font-weight: 600;
        color: #1a56db;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 6px 0 4px;
        border-bottom: 2px solid #e8f0fe;
        margin-bottom: 12px;
    }
</style>
<div class="page-wrapper bg-light-blue	">
    <!-- Main Wrapper -->
    <div class="main-wrapper purchase-entry">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title mb-0">Appointment Entry</div>
            <a href="{{ route('appointment') }}" id="backBtn" class="btn btn-primary px-4" data-url="{{ route('appointment') }}"><i class="ti ti-arrow-left"></i> Back</a>
        </div>

        <form id="appointmentForm" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <!-- Top Form Fields -->
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">

                {{-- ── SEARCH ── --}}
                <div class="row g-3 purchase-entry p-0 mt-3 pb-2">
                    <div class="col-lg-12">
                        <label class="form-label fw-bold">Search Party</label>
                        <div class="position-relative" id="searchWrapper">
                            <span class="position-absolute" style="left:12px;top:50%;transform:translateY(-50%);z-index:1;color:#aaa;">
                                <i class="ti ti-search"></i>
                            </span>
                            <input type="text" id="partySearch" class="form-control ps-4"
                                placeholder="Search by party name, mobile number, or chassis no..."
                                autocomplete="off">
                            <input type="hidden" name="leadId" id="leadIdHidden">
                            <div id="add-leadIdHidden-error" class="invalid-feedback d-none"></div>
                            <div id="searchDropdown"
                                style="display:none;position:absolute;top:calc(100% + 4px);left:0;right:0;z-index:1050;max-height:300px;overflow-y:auto;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 purchase-entry p-0 mt-3 pb-4">
                <div class="col-12">
                    <div class="field-section-label"><i class="ti ti-user me-1"></i>Party & Vehicle Info</div>
                </div>
                <div class="col-lg-3">
                    <label class="form-label fw-bold">Party Name</label>
                    <input type="text" class="form-control require-feild" name="partyName" id="partyName" placeholder="Party Name" readonly>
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
                    <label class="form-label fw-bold">Motor No</label>
                    <input type="text" class="form-control require-feild" name="motorNo" id="motorNo" placeholder="Motor No" readonly>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Invoice Date</label>
                    <input type="text" class="form-control require-feild" name="invoiceDate" id="invoiceDate" placeholder="Invoice Date" readonly>
                </div>
            </div>
             <div class="row g-3 purchase-entry p-0 mt-2 pb-2">
                <div class="col-12">
                    <div class="field-section-label"><i class="ti ti-calendar-event me-1"></i>Appointment Details</div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Registration No</label>
                    <input type="text" class="form-control require-feild" name="registrationNo" id="add_registrationNo" placeholder="Enter Registration No">
                    <div id="add-add_registrationNo-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Visit Date</label>
                    <div class="input-group">
                        <input type="text" class="form-control datepicker require-feild"
                            placeholder="Select Date" name="visitDate" id="add_visitDate">
                        <span class="input-group-text calendar-icon">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                    </div>
                    <div id="add-add_visitDate-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Visit Time</label>
                    <div class="input-group">
                        <input type="text" class="form-control flatpickr-time" name="visitTime" id="add_visitTime" placeholder="Select Time">
                        <span class="input-group-text time-icon">
                            <i class="fa-solid fa-clock"></i>
                        </span>
                    </div>
                    <div id="add-add_visitTime-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label fw-bold">Appointment Date & Time</label>

                    <div class="input-group">
                        <input type="text"
                            class="form-control require-feild"
                            name="appointmentDateTime"
                            id="appointmentDateTime"
                            placeholder="Select Appointment Date & Time">

                        <span class="input-group-text">
                            <i class="fa-solid fa-calendar-days"></i>
                        </span>
                    </div>

                    <div id="add-appointmentDateTime-error" class="invalid-feedback d-none"></div>
                </div>

                <div class="col-lg-12">
                    <label class="form-label fw-bold">Complaint</label>

                    <div id="complaintWrapper">
                        <div class="row g-2 mb-2 complaint-row">
                            <div class="col-lg-6 col-10">
                                <select name="complaintId[]" class="form-select complaint-select">
                                    <option value="">-- Select Complaint --</option>
                                    @foreach ($complaints as $complaint)
                                        <option value="{{ $complaint->id }}">
                                            {{ $complaint->complaintCode }} - {{ $complaint->complaintName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-secondary add-complaint">
                                    <i class="ti ti-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="complaintError" class="text-danger small d-none"></div>
                </div>

            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-lg-3 d-flex justify-content-center">
                    <button type="submit" id="addAppointmentSubmit" class="btn btn-primary px-4">Submit</button>
                </div>
            </div>

        </form>

    </div>
</div>
@endsection

@push('scripts')
{{-- Quill JS --}}
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
    $(function () {

        // Back button confirmation
        $('#backBtn').on('click', function (e) {
            e.preventDefault(); // direct redirect rok do

            const url = $(this).data('url');

            Swal.fire({
                text: "Are you sure you want to go back? Unsaved data will be lost.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "OK",
                cancelButtonText: "Cancel",
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-success me-2',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = url; // OK dabane par hi redirect
                }
                // Cancel par kuch nahi hoga, isi page par rahega
            });
        });

        $('#appointmentDateTime').flatpickr({
            enableTime: true,
            enableSeconds: false,
            dateFormat: "d-m-Y h:i K",
            time_24hr: false,
            minuteIncrement: 1
        });

        let searchTimer;

        $('#partySearch').on('input', function () {
            const q = $(this).val().trim();
            clearTimeout(searchTimer);
            if (q.length < 2) {
                $('#searchDropdown').hide();
                return;
            }

            searchTimer = setTimeout(function () {
                $.ajax({
                    url: "{{ route('appointment.search') }}",
                    type: "GET",
                    data: { q: q },
                    success: function (res) {
                        renderDropdown(res.data, q);
                    }
                });
            }, 300);
        });

        function highlight(text, q) {
            if (!text || !q) return text ?? '';   // ← null/undefined guard
            const escaped = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return String(text).replace(new RegExp('(' + escaped + ')', 'gi'),
                '<mark style="background:#fef9c3;border-radius:2px;padding:0 1px">$1</mark>');
        }

        function renderDropdown(results, q) {
            const $dd = $('#searchDropdown');
            if (!results.length) {
                $dd.html(`<div class="px-3 py-3 text-muted text-center" style="font-size:13px;background:#fff;border-radius:10px;border:1px solid #dee2e6;">
                            <i class="ti ti-search-off me-1"></i>No results found
                        </div>`).show();
                return;
            }

            let html = results.map(r => `
                <div class="search-result-item" data-id="${r.id}"
                    style="cursor:pointer;border-bottom:1px solid #f0f0f0;padding:10px 16px;background:#fff;">
                    <div style="font-size:14px;font-weight:600;color:#1a1a2e;margin-bottom:4px;">
                        ${highlight(r.accountName, q)}
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;font-size:12px;color:#888;flex-wrap:wrap;">
                        <span><i class="ti ti-phone" style="font-size:13px;color:#1a56db"></i> ${highlight(r.mobileNo, q)}</span>
                        ${r.chassisNo ? `<span><i class="ti ti-car" style="font-size:13px;color:#1a56db"></i> ${highlight(r.chassisNo, q)}</span>` : ''}
                        <span style="background:#e8f0fe;color:#1a56db;font-size:11px;font-weight:500;padding:2px 8px;border-radius:20px;margin-left:auto;">
                            ${r.modelName ?? '—'}
                        </span>
                    </div>
                </div>`).join('');

            $dd.html(html).show();

            $dd.find('.search-result-item').on('click', function () {
                const id = $(this).data('id');
                const found = results.find(r => r.id == id);
                if (!found) return;

                $('#partySearch').val(found.accountName + ' — ' + found.mobileNo);
                $('#leadIdHidden').val(found.id);
                $dd.hide();

                $('#modelName').val(found.modelName);
                $('#variantName').val(found.variantName);
                $('#colourName').val(found.colourName);
                $('#partyName').val(found.accountName);
                $('#mobileNo').val(found.mobileNo);
                $('#cityName').val(found.cityName);
                $('#chassisNo').val(found.chassisNo ?? '');
                $('#batteryNo').val(found.batteryNo ?? '');
                $('#motorNo').val(found.motorNo ?? '');
                $('#invoiceDate').val(found.invoiceDate ?? '');
            });
        }

        // Close dropdown on outside click
        $(document).on('click', function (e) {
            if (!$('#searchWrapper').is(e.target) && $('#searchWrapper').has(e.target).length === 0) {
                $('#searchDropdown').hide();
            }
        });

        // Hover effect
        $(document).on('mouseenter', '.search-result-item', function () {
            $(this).css('background', '#f8f9fa');
        }).on('mouseleave', '.search-result-item', function () {
            $(this).css('background', '');
        });

        // Jo complaint select ho chuki hai, wo dusre dropdown me disable ho
        function refreshComplaintOptions() {
            const selected = $('.complaint-select').map(function () {
                return $(this).val();
            }).get().filter(Boolean);

            $('.complaint-select').each(function () {
                const current = $(this).val();
                $(this).find('option').each(function () {
                    const val = $(this).val();
                    $(this).prop('disabled', val !== '' && val !== current && selected.includes(val));
                });
            });
        }

        // Plus button
        $(document).on('click', '.add-complaint', function () {
            const total = $('.complaint-select:first option').length - 1;
            if ($('.complaint-row').length >= total) {
                toastr.warning('No more complaints available');
                return;
            }

            const $row = $('.complaint-row:first').clone();
            $row.find('select').val('').removeClass('is-invalid is-valid');
            $row.find('.add-complaint')
                .removeClass('add-complaint btn-success')
                .addClass('remove-complaint btn-danger')
                .html('<i class="ti ti-trash"></i>');

            $('#complaintWrapper').append($row);
            refreshComplaintOptions();
        });

        // Remove button
        $(document).on('click', '.remove-complaint', function () {
            $(this).closest('.complaint-row').remove();
            refreshComplaintOptions();
        });

        $(document).on('change', '.complaint-select', function () {
            $(this).removeClass('is-invalid');
            $('#complaintError').addClass('d-none').text('');
            refreshComplaintOptions();
        });

        // Add validation
        $('#appointmentForm').validate({
            ignore: [],
            rules: {
                leadId: { required: true },
                registrationNo: { required: true },
                visitDate: { required: true },
                visitTime: { required: true },
                appointmentDateTime: { required: true }
            },
            messages: {
                leadId: { required: "Please select party" },
                registrationNo: { required: "Please enter registration no" },
                visitDate: { required: "Please enter visit date" },
                visitTime: { required: "Please enter visit time" },
                appointmentDateTime: { required: "Please enter appointment date & time" }
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: 'span',
            errorPlacement: function (error, element) {
                const id = element.attr('id') || element.attr('name');
                const target = $(`#add-${id}-error`);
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
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function (form, event) {
                event.preventDefault();

                // Har dropdown me complaint select honi chahiye
                const $empty = $('.complaint-select').filter(function () {
                    return !$(this).val();
                });

                if ($empty.length) {
                    $empty.addClass('is-invalid');
                    $('#complaintError').removeClass('d-none').text('Please select complaint');
                    return false;
                }

                $.ajax({
                    url: "{{ route('appointment.store') }}",
                    method: 'POST',
                    data: new FormData(form),
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                        $('#addAppointmentSubmit').prop('disabled', true);
                    },
                    success: function (res) {
                        toastr.success(res?.success || "Data saved successfully.");
                        setTimeout(function () {
                            window.location.href = "{{ route('appointment') }}";
                        }, 700);
                    },
                    error: function (xhr) {
                        $('#addAppointmentSubmit').prop('disabled', false);

                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            $.each(xhr.responseJSON.errors, function (field, messages) {
                                if (field.startsWith('complaintId')) {
                                    $('#complaintError').removeClass('d-none').text(messages[0]);
                                } else {
                                    toastr.error(messages[0]);
                                }
                            });
                        } else {
                            toastr.error("Something went wrong.");
                        }
                    }
                });
            }
        });

    });
    </script>
@endpush