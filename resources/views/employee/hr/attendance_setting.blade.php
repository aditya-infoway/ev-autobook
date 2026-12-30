@extends('employee.layouts.app')

@section('title', 'Attendance Setting')

@section('content')

    <style>
        .attendance-setting-page .setting-sidebar-card,
        .attendance-setting-page .setting-content-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .attendance-setting-page .setting-sidebar-card .card-body {
            padding: 20px;
        }

        .attendance-setting-page .setting-tab {
            border-radius: 7px;
            font-size: 13px;
            padding: 11px 12px;
            background: #003399;
            border-color: #003399;
        }

        .attendance-setting-page .setting-content-card .card-header {
            background: #003399 !important;
            border-color: #003399 !important;
            padding: 14px 18px;
            border-radius: 7px 7px 0 0;
        }

        .attendance-setting-page .setting-content-card .card-body {
            padding: 22px;
        }

        .attendance-setting-page .setting-section {
            padding: 22px 0;
            border-bottom: 1px solid #dedede;
        }

        .attendance-setting-page .setting-inner-card {
            width: 100%;
            max-width: 520px;
            border: 1px solid #d8d8d8;
            border-radius: 7px;
            padding: 16px;
        }

        .attendance-setting-page .form-label {
            font-size: 13px;
            color: #626b73;
            margin-bottom: 6px;
        }

        .attendance-setting-page .form-control,
        .attendance-setting-page .form-select {
            min-height: 39px;
            border-color: #d5d5d5 !important;
        }

        .attendance-setting-page .form-control:focus,
        .attendance-setting-page .form-select:focus {
            border-color: #003399 !important;
            box-shadow: 0 0 0 .15rem rgba(0, 51, 153, .12) !important;
        }

        .attendance-setting-page .form-check-input {
            cursor: pointer;
            width: 36px;
            height: 19px;
        }

        .attendance-setting-page .form-check-input:checked {
            background-color: #1689bd !important;
            border-color: #1689bd !important;
        }

        .attendance-setting-page #lateComingFields.is-disabled {
            opacity: .45;
        }

        @media(max-width: 767px) {
            .attendance-setting-page .setting-content-card .card-body {
                padding: 14px;
            }

            .attendance-setting-page .setting-inner-card {
                max-width: 100%;
            }
        }

        /* Force Attendance Setting blue theme */
        .attendance-setting-page .setting-tab.active,
        .attendance-setting-page #btnSave {
            background-color: #003399 !important;
            border-color: #003399 !important;
            color: #ffffff !important;
            box-shadow: none !important;
        }

        .attendance-setting-page .setting-tab.active:hover,
        .attendance-setting-page #btnSave:hover {
            background-color: #002776 !important;
            border-color: #002776 !important;
        }

        .attendance-setting-page .setting-tab.active:focus,
        .attendance-setting-page #btnSave:focus {
            background-color: #003399 !important;
            border-color: #003399 !important;
            box-shadow: 0 0 0 0.15rem rgba(0, 51, 153, .15) !important;
        }
    </style>

    <div class="page-wrapper bg-light-blue attendance-setting-page">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Attendance Setting</div>
                </div>
            </div>

            <div class="row g-3">

                {{-- LEFT SETTINGS MENU --}}
                <div class="col-lg-3 col-md-4">
                    <div class="card setting-sidebar-card">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Settings</h6>

                            <button type="button" class="btn btn-primary w-100 text-start setting-tab active">
                                <i class="ti ti-settings me-2"></i>
                                Automation Rules Template
                            </button>
                        </div>
                    </div>
                </div>

                {{-- RIGHT CONTENT --}}
                <div class="col-lg-9 col-md-8">
                    <div class="card setting-content-card">

                        <div class="card-header">
                            <h5 class="text-white mb-0">Automation Rules Template</h5>
                        </div>

                        <div class="card-body">

                            <form id="attendanceSettingForm">
                                @csrf

                                <input type="hidden" name="id" id="settingId">

                                {{-- OVERTIME --}}
                                <div class="setting-section row">

                                    <div class="col-lg-3">
                                        <h6 class="fw-semibold mb-1">Overtime</h6>
                                        <p class="text-muted mb-0">
                                            Configure overtime settings
                                        </p>
                                    </div>

                                    <div class="col-lg-9">
                                        <div class="setting-inner-card">

                                            <div class="mb-3">
                                                <label class="form-label">Overtime Type</label>
                                                <select class="form-select select2" name="overtimeType">
                                                    <option value="Fixed Per Hour Pay">
                                                        Fixed Per Hour Pay
                                                    </option>
                                                    {{-- <option value="Percentage Per Hour Pay">
                                                        Percentage Per Hour Pay
                                                    </option> --}}
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Overtime Pay Per Hour
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control" name="overtimePayPerHour"
                                                    min="0" step="0.01" value="0" required>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Buffer Period (Minutes)</label>
                                                    <div class="input-group">
                                                        <input type="number"
                                                            class="form-control"
                                                            name="overtimeBufferPeriod"
                                                            min="0"
                                                            step="1"
                                                            placeholder="Enter duration in minutes">
                                                        <span class="input-group-text">Min</span>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Overtime Period</label>
                                                    <select class="form-select select2" name="overtimePeriod">
                                                        <option value="15">15 Min</option>
                                                        <option value="30">30 Min</option>
                                                        <option value="45">45 Min</option>
                                                        <option value="60" selected>60 Min</option>
                                                    </select>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                {{-- LATE COMING PENALTY --}}
                                <div class="setting-section row">

                                    <div class="col-lg-3">
                                        <h6 class="fw-semibold mb-1">Late Coming Penalty</h6>
                                        <p class="text-muted mb-0">
                                            Configure late attendance penalties
                                        </p>
                                    </div>

                                    <div class="col-lg-9">
                                        <div class="setting-inner-card">

                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="mb-0">Late Coming Penalty</h6>

                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="lateComingPenalty"
                                                        id="lateComingPenalty" value="1">
                                                </div>
                                            </div>

                                            <div id="lateComingFields">

                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Allowed Days
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" class="form-control" name="lateComingAllowedDays"
                                                        min="0" value="5">
                                                </div>

                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Penalty Period</label>
                                                        <select class="form-select select2" name="latePenaltyPeriod">
                                                            <option value="Fixed Penalty Per Day">
                                                                Fixed Penalty Per Day
                                                            </option>
                                                            {{-- <option value="Percentage Per Day">
                                                                Percentage Per Day
                                                            </option> --}}
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Per Day Penalty</label>
                                                        <input type="number" class="form-control" name="latePerDayPenalty"
                                                            min="0" step="0.01" value="0">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary px-4" id="btnSave">
                                        <i class="ti ti-device-floppy me-1"></i>
                                        Save Settings
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(function() {

            const form = $('#attendanceSettingForm')[0];

            const errorText = xhr =>
                Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                xhr.responseJSON?.message ||
                'Something went wrong.';

            function toggleLatePenalty() {
                const enabled = $('#lateComingPenalty').is(':checked');

                $('#lateComingFields').toggle(enabled);

                $('#lateComingFields')
                    .find('input, select')
                    .prop('disabled', !enabled);
            }

            function loadSettings() {
                $.get("{{ route('employee.hr.attendance-setting.data') }}")
                    .done(function(res) {

                        const row = res.data;

                        if (!row) {
                            toggleLatePenalty();
                            return;
                        }

                        $('#settingId').val(row.id);

                        Object.entries(row).forEach(([key, value]) => {
                            const el = form.elements[key];

                            if (!el || key === 'id') return;

                            if (el.type === 'checkbox') {
                                el.checked = Number(value) === 1;
                            } else if (el.type === 'time') {
                                el.value = value ? String(value).substring(0, 5) : '';
                            } else {
                                el.value = value ?? '';
                            }
                        });

                        toggleLatePenalty();
                    })
                    .fail(xhr => window.toastr?.error(errorText(xhr)));
            }

            $('#lateComingPenalty').on('change', toggleLatePenalty);

            $('#attendanceSettingForm').on('submit', function(e) {
                e.preventDefault();

                const $btn = $('#btnSave');

                const data = $(this).serializeArray();

                // Checkbox must send 0 when unchecked.
                if (!$('#lateComingPenalty').is(':checked')) {
                    data.push({
                        name: 'lateComingPenalty',
                        value: 0
                    });
                }

                $btn.prop('disabled', true)
                    .html('<i class="ti ti-loader me-1"></i> Saving...');

                $.ajax({
                    url: "{{ route('employee.hr.attendance-setting.store') }}",
                    method: 'POST',
                    data: $.param(data),

                    success: function(res) {
                        window.toastr?.success(res.success);
                        loadSettings();
                    },

                    error: function(xhr) {
                        window.toastr?.error(errorText(xhr));
                    },

                    complete: function() {
                        $btn.prop('disabled', false)
                            .html('<i class="ti ti-device-floppy me-1"></i> Save Settings');
                    }
                });
            });

            toggleLatePenalty();
            loadSettings();

            // Open time picker when clicking anywhere on Buffer Period
            $('input[name="overtimeBufferPeriod"]').on('click', function () {
                if (this.showPicker) {
                    this.showPicker();
                }
            });

            // Attendance Setting Select2 theme override
            $('select[name="overtimeType"], select[name="overtimePeriod"], select[name="workingHourType"], select[name="latePenaltyPeriod"]')
                .on('select2:open', function () {
                    $('.select2-container--open .select2-dropdown')
                        .addClass('attendance-select2-dropdown');
                });

        });
    </script>
@endpush
