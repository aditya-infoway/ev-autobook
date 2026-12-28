@extends('employee.layouts.app')
@section('title', 'Employee Monthly Overview')

@section('content')
    <style>
        .emo-page {
            padding: 10px 0 25px;
        }

        .emo-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .emo-filters {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .emo-filter-group {
            min-width: 220px;
        }

        .emo-filters {
            align-items: flex-end;
        }

        .emo-filter-group:first-child {
            width: 220px;
            min-width: 220px;
            flex: 0 0 220px;
        }

        .emo-filter-group:nth-child(2) {
            width: 170px;
            min-width: 170px;
            flex: 0 0 170px;
        }

        .emo-filter-group select {
            width: 100% !important;
        }

        .emo-filter-group .select2-container {
            width: 100% !important;
        }

        #emoEmployee,
        #emoMonth,
        #emoLoadBtn {
            height: 40px;
        }

        #emoLoadBtn {
            min-width: 170px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .emo-filter-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .emo-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 16px;
        }

        .emo-panel:has(.emo-calendar-wrap) {
            overflow: visible;
        }

        .emo-calendar-wrap {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            min-height: 0;
            box-sizing: border-box;
        }

        #emoOverviewContent,
        .emo-page,
        .emo-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .emo-calendar {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .emo-calendar>* {
            min-width: 0;
            box-sizing: border-box;
        }

        .emo-employee-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 16px;
        }

        .emo-employee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ccfbf1;
            color: #0f766e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .emo-employee-name {
            font-size: 14px;
            font-weight: 700;
            color: #134e4a;
        }

        .emo-employee-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
        }

        .emo-panel-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .emo-summary-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
        }

        .emo-stat {
            border: 1px solid #e5eaf0;
            border-radius: 8px;
            padding: 12px 8px;
            text-align: center;
        }

        .emo-stat-value {
            font-size: 22px;
            line-height: 1.3;
            font-weight: 700;
            color: #0f766e;
        }

        .emo-stat-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
        }

        .emo-stat.present .emo-stat-value {
            color: #059669;
        }

        .emo-stat.absent .emo-stat-value {
            color: #dc2626;
        }

        .emo-stat.weekoff .emo-stat-value {
            color: #8b5cf6;
        }

        .emo-stat.late .emo-stat-value {
            color: #d97706;
        }

        .emo-stat.early .emo-stat-value {
            color: #2563eb;
        }

        .emo-stat.half .emo-stat-value {
            color: #0891b2;
        }

        .emo-calendar {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 0;
            width: 100%;
            align-items: stretch;
        }

        .emo-calendar-weekday {
            text-align: center;
            padding: 11px 5px;
            color: #475569;
            background: #F8FAFC;
            border: 1px solid #e2e8f0;
            border-radius: 0;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .emo-calendar-blank {
            min-height: 1px;
        }

        .emo-calendar-day {
            min-width: 0;
            min-height: 150px;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 0;
            background: #fff;
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
        }

        .emo-calendar-day.is-present {
            background: #ECFDF5;
            border-color: #D1FAE5;
        }

        .emo-calendar-day.is-absent {
            background: #FEF2F2;
            border-color: #FECACA;
        }

        .emo-calendar-day.is-weekoff {
            background: #F1F5F9;
            border-color: #E2E8F0;
        }

        .emo-calendar-day.is-holiday {
            background: #F6F4FF;
            border-color: #E9DFFF;
        }

        .emo-calendar-day.is-holiday .emo-calendar-status {
            color: #7738a5;
        }

        .emo-calendar-day.is-today {
            outline: 2px solid #0d9488;
            outline-offset: -2px;
        }

        .emo-calendar-date {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 5px;
            width: 100%;
        }

        .emo-calendar-details {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 100px;
            gap: 7px;
            margin-top: 5px;
        }

        .emo-calendar-details .emo-calendar-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-top: auto;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #52616b;
        }

        .emo-calendar-details .emo-calendar-line strong {
            font-size: 14px;
            font-weight: 700;
            color: #263238;
            white-space: nowrap;
        }

        .emo-calendar-salary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 5px;
            margin-top: auto;
            padding-top: 7px;
            border-top: 1px dashed #cbd5e1;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .emo-calendar-salary strong {
            font-size: 14px;
            font-weight: 700;
            color: #0f766e;
            white-space: nowrap;
        }

        @media(max-width:767px) {
            .emo-calendar-salary {
                font-size: 7px;
                padding-top: 3px;
                gap: 1px;
            }

            .emo-calendar-salary strong {
                font-size: 8px;
            }
        }

        .emo-calendar-number {
            font-size: 25px;
            line-height: 1;
            font-weight: 700;
            color: #263238;
            margin-left: auto;
        }

        .emo-calendar-day.is-present .emo-calendar-number {
            color: #0F766E;
        }

        .emo-calendar-day.is-absent .emo-calendar-number {
            color: #ef2929;
        }

        .emo-calendar-day.is-weekoff .emo-calendar-number {
            color: #475569;
        }

        .emo-calendar-day.is-holiday .emo-calendar-number {
            color: #7C3AED;
        }

        .emo-calendar-status {
            display: inline-block;
            width: fit-content;
            max-width: 100%;
            padding: 0;
            border-radius: 0;
            background: transparent;
            font-size: 15px;
            line-height: 1.4;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
            word-break: keep-all;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .emo-status-present {
            color: #0F766E;
            background: transparent;
        }

        .emo-status-absent {
            color: #B91C1C;
            background: transparent;
        }

        .emo-status-weekoff {
            color: #475569;
            background: transparent;
            font-size: 15px;
        }

        .emo-status-holiday {
            color: #7C3AED;
            background: transparent;
        }

        .emo-status-pending {
            color: #c2410c;
            background: transparent;
        }

        .emo-status-neutral {
            color: #475569;
            background: transparent;
        }

        .emo-calendar-line {
            font-size: 13px;
            line-height: 1.5;
            color: #52616b;
            font-weight: 13px;
            overflow-wrap: anywhere;
        }

        .emo-calendar-line strong {
            color: #263238;
            font-size: 13px;
            font-weight: 700;
        }

        .emo-calendar-flag {
            display: inline-flex;
            align-items: center;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 3px;
            background: #fff0d6;
            color: #b77912;
        }

        .emo-calendar-flag.early {
            background: #e0edff;
            color: #2563a6;
        }

        .emo-calendar-flag.half {
            background: #d9f5f2;
            color: #087e78;
        }

        .emo-calendar-flag.festival {
            background: #eadcf8;
            color: #7738a5;
        }

        .emo-calendar-flags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 0;
            padding-bottom: 8px;
        }

        .emo-empty,
        .emo-loading {
            text-align: center;
            padding: 35px 12px;
            color: #94a3b8;
            font-size: 13px;
        }

        .emo-empty i,
        .emo-loading i {
            display: block;
            font-size: 28px;
            margin-bottom: 10px;
            color: #cbd5e1;
        }

        .emo-error {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 10px 13px;
            border-radius: 6px;
            font-size: 12px;
            margin-bottom: 14px;
        }

        .emo-initial {
            text-align: center;
            padding: 45px 12px;
            color: #94a3b8;
        }

        .emo-initial i {
            display: block;
            font-size: 32px;
            margin-bottom: 10px;
            color: #cbd5e1;
        }

        @media(max-width:1100px) {
            .emo-summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .emo-calendar {
                gap: 6px;
            }

            .emo-calendar-day {
                min-height: 135px;
                padding: 7px;
            }
        }

        @media(max-width:767px) {
            .emo-heading {
                align-items: stretch;
            }

            .emo-filters {
                display: flex;
                flex-direction: row;
                align-items: flex-end;
                flex-wrap: nowrap;
                gap: 6px;
                width: 100%;
            }

            .emo-filter-group:first-child,
            .emo-filter-group:nth-child(2) {
                flex: 1;
                width: 0;
                min-width: 0;
            }

            #emoLoadBtn {
                width: 40px;
                min-width: 40px;
                height: 40px;
                padding: 0;
                flex: 0 0 40px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            #emoLoadBtn .emo-btn-text {
                display: none;
            }

            #emoLoadBtn i {
                margin: 0 !important;
            }

            .emo-summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .emo-calendar-wrap {
                width: 100%;
                max-width: 100%;
                max-height: 65vh;
                overflow-x: hidden;
                overflow-y: auto;
                padding-bottom: 8px;
                -webkit-overflow-scrolling: touch;
            }

            .emo-calendar {
                width: 100%;
                grid-template-columns: repeat(7, minmax(0, 1fr));
                gap: 0;
            }

            .emo-calendar-day {
                min-width: 0;
                min-height: 85px;
                padding: 5px 2px;
                gap: 4px;
                overflow: hidden;
            }

            .emo-calendar-weekday {
                padding: 8px 1px;
                font-size: 10px;
            }

            .emo-calendar-status {
                max-width: 100%;
                font-size: 7px;
                line-height: 1.2;
                font-weight: 700;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .emo-calendar-number {
                font-size: 14px;
                line-height: 1;
            }

            .emo-calendar-details {
                min-height: 45px;
                gap: 2px;
                margin-top: 2px;
            }

            .emo-calendar-details .emo-calendar-line {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 2px;
                margin-bottom: 2px;
                font-size: 8px;
            }

            .emo-calendar-details .emo-calendar-line strong {
                font-size: 8px;
            }

            .emo-calendar-flags {
                gap: 2px;
                padding-bottom: 2px;
            }

            .emo-calendar-flag {
                font-size: 7px;
                padding: 2px;
            }
        }

        @media(max-width:480px) {
            .emo-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .emo-filter-group {
                min-width: 100%;
            }
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="emo-page">
                <div class="emo-heading">
                    <div class="page-title">
                        <div class="section-title mb-2">Employee Monthly Overview</div>
                    </div>
                    <div class="emo-filters">
                        <div class="emo-filter-group">
                            <label for="emoEmployee">Select Employee</label>
                            <select id="emoEmployee" class="form-select select2">
                                <option value="">Select Employee</option>

                                <optgroup label="Employees">
                                    @foreach ($employees->where('employeeSource', 'employee') as $employee)
                                        <option value="{{ $employee->id }}" data-source="employee">
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="Interview Candidates">
                                    @foreach ($employees->where('employeeSource', 'interview') as $employee)
                                        <option value="{{ $employee->id }}" data-source="interview">
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                        <div class="emo-filter-group" style="min-width:170px;">
                            <label for="emoMonth">Select Month</label>
                            <div class="input-group" id="monthGroup">
                                <select class="form-select select 2" id="emoMonth">
                                    @for ($i = 0; $i < 12; $i++)
                                        @php $m = today()->copy()->subMonths($i); @endphp
                                        <option value="{{ $m->format('Y-m') }}" {{ $i === 0 ? 'selected' : '' }}>
                                            {{ $m->format('M Y') }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger" id="emoLoadBtn">
                            <i class="fas fa-search"></i>
                            <span class="emo-btn-text">View Overview</span>
                        </button>
                    </div>
                </div>

                <div class="emo-error" id="emoError"></div>

                <div id="emoOverviewContent" style="display:none;">
                    {{-- <div class="emo-panel">
                        <div class="emo-employee-info">
                            <div class="emo-employee-avatar" id="emoAvatar">E</div>
                            <div>
                                <div class="emo-employee-name" id="emoEmployeeName">-</div>
                                <div class="emo-employee-sub" id="emoEmployeeMonth">Monthly Overview</div>
                            </div>
                        </div>
                        <div class="emo-panel-title">Monthly Attendance Summary</div>
                        <div class="emo-summary-grid">
                            <div class="emo-stat present">
                                <div class="emo-stat-value" id="sumPresent">0</div>
                                <div class="emo-stat-label">Present</div>
                            </div>
                            <div class="emo-stat absent">
                                <div class="emo-stat-value" id="sumAbsent">0</div>
                                <div class="emo-stat-label">Absent</div>
                            </div>
                            <div class="emo-stat weekoff">
                                <div class="emo-stat-value" id="sumWeekOff">0</div>
                                <div class="emo-stat-label">Week Off</div>
                            </div>
                            <div class="emo-stat late">
                                <div class="emo-stat-value" id="sumLate">0</div>
                                <div class="emo-stat-label">Late Mark</div>
                            </div>
                            <div class="emo-stat early">
                                <div class="emo-stat-value" id="sumEarly">0</div>
                                <div class="emo-stat-label">Early</div>
                            </div>
                            <div class="emo-stat half">
                                <div class="emo-stat-value" id="sumHalf">0</div>
                                <div class="emo-stat-label">Half Day</div>
                            </div>
                        </div>
                    </div> --}}

                    <div class="emo-panel">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h6 class="mb-0">Monthly Attendance Calendar</h6>
                            <span class="badge bg-light text-dark" id="emoRecordCount">0 Days</span>
                        </div>
                        <div class="emo-calendar-wrap">
                            <div class="emo-calendar" id="emoCalendar"></div>
                        </div>
                    </div>
                    <div class="emo-panel">
                        <h6 class="mb-3">Monthly Salary Summary</h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 rounded border bg-light">
                                    <div class="text-muted small mb-1">Basic Salary</div>
                                    <h4 class="mb-0 fw-bold text-dark" id="emoBasicSalary">₹0.00</h4>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded border bg-light">
                                    <div class="text-muted small mb-1">Net Amount</div>
                                    <h4 class="mb-0 fw-bold text-success" id="emoNetAmount">₹0.00</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="emo-panel" id="emoInitialState">
                    <div class="emo-initial">
                        <i class="fas fa-calendar-alt"></i>
                        <strong>Select an employee to view monthly overview</strong>
                        <div class="small mt-2">Choose an employee and month, then click View Overview.</div>
                    </div>
                </div>
                <div class="emo-panel" id="emoLoading" style="display:none;">
                    <div class="emo-loading"><i class="fas fa-spinner fa-spin"></i>Loading monthly overview...</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const dataUrl = @json(route('employee.hr.monthly-overview.data'));
            const $employee = $('#emoEmployee');
            const $month = $('#emoMonth');
            const $loadBtn = $('#emoLoadBtn');
            const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function(char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    } [char];
                });
            }

            function monthLabel(value) {
                const parts = value.split('-');
                return new Date(Number(parts[0]), Number(parts[1]) - 1, 1)
                    .toLocaleDateString('en-IN', {
                        month: 'long',
                        year: 'numeric'
                    });
            }

            function statusClass(status) {
                const value = String(status || '').toLowerCase();
                if (value.includes('present') || value.includes('checked')) return 'present';
                if (value.includes('absent')) return 'absent';
                if (value.includes('week off')) return 'weekoff';
                if (value.includes('holiday')) return 'holiday';
                if (value.includes('not checked')) return 'pending';
                return 'neutral';
            }

            function renderSummary(records) {
                const summary = {
                    present: 0,
                    absent: 0,
                    weekOff: 0,
                    late: 0,
                    early: 0,
                    half: 0
                };
                records.forEach(function(item) {
                    const status = String(item.status || '').toLowerCase();
                    if (['present', 'checked in', 'checked out'].includes(status)) summary.present++;
                    if (status === 'absent') summary.absent++;
                    if (status === 'week off') summary.weekOff++;
                    if (item.lateMark) summary.late++;
                    if (item.early) summary.early++;
                    if (item.halfDay) summary.half++;
                });
                $('#sumPresent').text(summary.present);
                $('#sumAbsent').text(summary.absent);
                $('#sumWeekOff').text(summary.weekOff);
                $('#sumLate').text(summary.late);
                $('#sumEarly').text(summary.early);
                $('#sumHalf').text(summary.half);
            }

            function renderCalendar(records, month) {
                const $calendar = $('#emoCalendar').empty();
                const parts = month.split('-').map(Number);
                const year = parts[0],
                    monthIndex = parts[1] - 1;
                const firstWeekday = new Date(year, monthIndex, 1).getDay();
                const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                const recordsByDate = {};

                records.forEach(function(item) {
                    if (item.dateRaw) recordsByDate[item.dateRaw] = item;
                });

                weekdays.forEach(function(day) {
                    $calendar.append(`<div class="emo-calendar-weekday">${day}</div>`);
                });
                for (let blank = 0; blank < firstWeekday; blank++) {
                    $calendar.append('<div class="emo-calendar-blank"></div>');
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const date = new Date(year, monthIndex, day);
                    const dateKey =
                        `${year}-${String(monthIndex + 1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
                    const item = recordsByDate[dateKey];
                    const isFuture = date > today;
                    const isToday = date.getTime() === today.getTime();
                    let cardClass = 'emo-calendar-day';
                    if (isFuture) cardClass += ' is-future';
                    if (isToday) cardClass += ' is-today';

                    let body = '';
                    if (item) {
                        const currentStatusClass = statusClass(item.status);

                        if (item.festivalName) {
                            cardClass += ' is-holiday';
                        } else if (currentStatusClass === 'present') {
                            cardClass += ' is-present';
                        } else if (currentStatusClass === 'absent') {
                            cardClass += ' is-absent';
                        } else if (currentStatusClass === 'weekoff') {
                            cardClass += ' is-weekoff';
                        } else if (currentStatusClass === 'holiday') {
                            cardClass += ' is-holiday';
                        }

                        let flags = '';

                        if (!item.festivalName) {
                            if (item.lateMark) flags += '<span class="emo-calendar-flag">Late</span>';
                            if (item.early) flags += '<span class="emo-calendar-flag early">Early</span>';
                        }

                        const displayStatus = item.festivalName ?
                            item.festivalName : ['checked in', 'checked out'].includes(
                                String(item.status || '').toLowerCase()
                            ) ? 'Present' : (item.status || 'Unknown');

                        body = `
                            <span class="emo-calendar-status emo-status-${item.festivalName ? 'holiday' : currentStatusClass}">
                                ${escapeHtml(displayStatus)}
                            </span>
                            ${!item.festivalName && flags ? `<div class="emo-calendar-flags">${flags}</div>` : ''}
                        `;
                    } else if (isFuture) {
                        body = '<span class="emo-calendar-line">Upcoming</span>';
                    } else {
                        body = '<span class="emo-calendar-line">No record</span>';
                    }

                    $calendar.append(`
                    <div class="${cardClass}">
                        <div class="emo-calendar-date">
                           ${item ? `
                                                <div style="display:flex; flex-direction:column; align-items:flex-start;">
                                                    <span class="emo-calendar-status emo-status-${item.festivalName ? 'holiday' : statusClass(item.status)}">
                                                        ${escapeHtml(
                                                            item.festivalName
                                                                ? item.festivalName
                                                                : ['present', 'checked in', 'checked out'].includes(String(item.status || '').toLowerCase())
                                                                    ? (item.halfDay ? 'Half Day' : 'Full Day')
                                                                    : (item.status || 'Unknown')
                                                        )}
                                                    </span>

                                                    ${item.leaveApproved ? '<span style="color:#198754;font-size:15px;font-weight:600;margin-top:12px;">Leave Approved</span>' : ''}
                                                </div>
                                            ` : '<span></span>'}

                            <span class="emo-calendar-number">${day}</span>
                        </div>

                        ${item && !item.festivalName ? `
                                            <div class="emo-calendar-details">
                                                <div class="emo-calendar-line">
                                                    Work Hrs <strong>${escapeHtml(item.duration || '-')}</strong>
                                                </div>
                                                ${body.replace(/<span class="emo-calendar-status[^>]*>.*?<\/span>/s, '')}
                                            </div>
                                        ` : (!item ? body : '')}

                        ${item ? `
                                            <div class="emo-calendar-salary">
                                                <span>Salary</span>
                                                <strong>
                                                    ${new Intl.NumberFormat('en-IN', {
                                                        style: 'currency',
                                                        currency: 'INR',
                                                        maximumFractionDigits: 2
                                                    }).format(Number(item.dailySalary || 0))}
                                                </strong>
                                            </div>
                                        ` : ''}
                    </div>
                `);
                }
            }

            function loadOverview() {
                const employeeId = $employee.val();
                const employeeSource = $employee.find(':selected').data('source');
                const month = $month.val();
                $('#emoError').hide().text('');
                if (!employeeId) {
                    toastr.error('Please select an employee.');
                    return;
                }
                if (!month) {
                    toastr.error('Please select a month.');
                    return;
                }

                $loadBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading');
                $('#emoInitialState').hide();
                $('#emoOverviewContent').hide();
                $('#emoLoading').show();

                $.ajax({
                    url: dataUrl,
                    type: 'GET',
                    data: {
                        employeeId: employeeId,
                        employeeSource: employeeSource,
                        month: month
                    },
                    success: function(response) {
                        const records = response.data || [];
                        const employee = response.employee || {};
                        const formatCurrency = (amount) => {
                            return new Intl.NumberFormat('en-IN', {
                                style: 'currency',
                                currency: 'INR',
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }).format(Number(amount || 0));
                        };

                        $('#emoBasicSalary').text(formatCurrency(response.basicSalary));
                        $('#emoNetAmount').text(formatCurrency(response.netAmount));
                        $('#emoEmployeeName').text(employee.name || '-');
                        $('#emoAvatar').text(employee.name ? employee.name.charAt(0).toUpperCase() :
                            'E');
                        $('#emoEmployeeMonth').text(monthLabel(response.month || month));
                        $('#emoRecordCount').text(new Date(Number(month.split('-')[0]), Number(month
                            .split('-')[1]), 0).getDate() + ' Days');
                        renderSummary(records);
                        renderCalendar(records, response.month || month);
                        $('#emoLoading').hide();
                        $('#emoOverviewContent').show();
                    },
                    error: function(xhr) {
                        let message = 'Unable to load monthly overview. Please try again.';

                        if (xhr.responseJSON?.message) {
                            message = xhr.responseJSON.message;
                        } else if (xhr.responseJSON?.error) {
                            message = xhr.responseJSON.error;
                        }

                        $('#emoLoading').hide();
                        $('#emoInitialState').show();

                        toastr.error(message);
                    },
                    complete: function() {
                        $loadBtn.prop('disabled', false).html(
                            '<i class="fas fa-search"></i><span class="emo-btn-text">View Overview</span>'
                        );
                    }
                });
            }

            $loadBtn.on('click', loadOverview);
            $employee.on('change', function() {
                if ($(this).val()) loadOverview();
            });
            $month.on('change', function() {
                if ($employee.val()) loadOverview();
            });
        });
    </script>
@endpush
