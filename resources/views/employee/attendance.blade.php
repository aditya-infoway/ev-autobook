@extends('employee.layouts.app')
@section('title', 'My Attendance')

@section('content')
    <style>
        /* ==========================================
               ATTENDANCE PAGE - PROFESSIONAL COLORFUL UI
               CSS ONLY - Existing functionality unchanged
            ========================================== */

        .att-wrap {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Main report card */
        .att-report-card {
            background: linear-gradient(135deg, #ffffff, #f8faff);
            border: 1px solid #e4eaf5;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 4px 18px rgba(30, 64, 175, 0.045);
        }

        .att-report-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .att-report-head h5 {
            font-size: 19px;
            font-weight: 700;
            margin: 0;
            color: #172554;
        }

        /* Attendance summary rings */
        .att-ring-grid {
            display: grid;
            grid-template-columns: repeat(9, minmax(0, 1fr));
            gap: 14px;
        }

        .att-ring {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 5px;
            border-radius: 12px;
            transition: background .2s ease;
        }

        .att-ring:hover {
            background: #f1f5ff;
        }

        .att-ring svg {
            width: 86px;
            height: 86px;
            transform: rotate(-90deg);
        }

        .att-ring .track {
            fill: none;
            stroke: #e9edf4;
            stroke-width: 6;
        }

        .att-ring .bar {
            fill: none;
            stroke-width: 6;
            stroke-linecap: round;
        }

        .att-ring .num {
            position: relative;
            font-size: 21px;
            font-weight: 750;
            margin-top: -59px;
            margin-bottom: 30px;
        }

        .att-ring .lbl {
            font-size: 13px;
            color: #475569;
            font-weight: 600;
            text-align: center;
            line-height: 1.4;
        }

        /* Attendance record scrolling */
        .att-scroll {
            max-height: calc(100vh - 400px);
            overflow-y: auto;
            padding: 2px 5px 5px 0;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .att-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .att-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* Individual attendance card */
        .att-day {
            background: #fff;
            border: 1px solid #e3eaf3;
            border-radius: 15px;
            margin-bottom: 16px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .att-day:hover {
            border-color: #c7d7f5;
            box-shadow: 0 5px 18px rgba(37, 99, 235, .07);
        }

        /* Card header */
        .att-day-head {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px 16px;
            padding: 15px 18px;
            background: #f8faff;
            border-bottom: 1px solid #e8edf5;
            font-size: 13px;
            color: #64748b;
        }

        .att-day-head .d {
            font-size: 14px;
            font-weight: 700;
            color: #1e40af;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .att-day-head .d i {
            font-size: 17px;
            color: #6366f1;
        }

        .att-day-head .sep {
            color: #cbd5e1;
        }

        .att-day-head .emp-code {
            font-weight: 700;
            color: #334155;
        }

        .att-day-head strong {
            color: #334155;
            font-weight: 650;
        }

        /* Status alignment */
        .att-day-head .att-status-group {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .att-day-head .status-label {
            font-size: 16px;
            font-weight: 600;
            color: #64748b;
        }

        .att-day-head .att-status-group .badge-status {
            margin-left: 0;
        }


        /* Premium Attendance Status */
        .att-day-head .badge-status {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 6px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .15px;
            border: 1px solid transparent;
            box-shadow: none;
            white-space: nowrap;
        }

        .att-day-head .badge-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, .65);
        }

        .att-day-head .badge-status.present {
            color: #087443;
            background: linear-gradient(135deg, #e8fff2, #d5f8e5);
            border-color: #b8ebce;
        }

        .att-day-head .badge-status.absent {
            color: #c62828;
            background: linear-gradient(135deg, #fff0f0, #ffe1e1);
            border-color: #f5c5c5;
        }

        .att-day-head .badge-status.checkedin {
            color: #2454bd;
            background: linear-gradient(135deg, #edf4ff, #dce9ff);
            border-color: #c5d8ff;
        }


        /* Attendance card body */
        .att-day-body {
            display: grid;
            grid-template-columns:
                minmax(0, 1fr) minmax(0, 1fr) 24px minmax(180px, 210px);
            gap: 14px 18px;
            padding: 20px 18px;
            background-color: #F8FAFF;
        }

        .att-day-body .in-loc {
            grid-column: 1;
            grid-row: 1;
        }

        .att-day-body .out-loc {
            grid-column: 1;
            grid-row: 2;
        }

        .att-day-body .in-photo {
            grid-column: 2;
            grid-row: 1;
        }

        .att-day-body .out-photo {
            grid-column: 2;
            grid-row: 2;
        }

        .att-day-body .att-hours {
            grid-column: 4;
            grid-row: 1 / span 2;
            text-align: right;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-left: 1px solid #e8edf5;
            padding-left: 18px;
        }

        .att-col {
            min-width: 0;
        }

        .att-col .k {
            font-size: 13px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .att-col .v {
            font-size: 14px;
            color: #334155;
            margin-top: 7px;
            line-height: 1.6;
            font-weight: 500;
            word-break: break-word;
        }

        .att-col .v.muted {
            color: #94a3b8;
        }

        .att-col.in-loc,
        .att-col.in-photo {
            border-bottom: 1px solid #edf1f6;
            padding-bottom: 15px;
        }

        .att-col.out-loc,
        .att-col.out-photo {
            padding-top: 5px;
        }

        /* Employee attendance photos */
        .att-photo {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            overflow: hidden;
            background: #eff6ff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dbeafe;
        }

        .att-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .att-photo i {
            font-size: 23px;
            color: #94a3b8;
        }

        .view-photo {
            cursor: pointer;
        }

        /* Work hours */
        .att-hours .k {
            font-size: 12px;
            color: #64748b;
            font-weight: 700;
        }

        .att-hours .val {
            font-size: 25px;
            font-weight: 750;
            color: #0f766e;
            margin-top: 5px;
        }

        .att-hours .val small {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
        }

        .att-hours .att-lbl {
            font-size: 12px;
            color: #64748b;
            font-weight: 650;
            margin-top: 17px;
        }

        .att-bar {
            height: 8px;
            border-radius: 10px;
            background: #e2e8f0;
            margin-top: 9px;
            overflow: hidden;
        }

        .att-bar>span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 10px;
        }

        .att-times {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #64748b;
            margin-top: 9px;
        }

        .att-times .mid {
            color: #94a3b8;
            font-size: 15px;
        }

        /* Check In / Check Out buttons */
        #btnSelfCheckIn,
        #btnSelfCheckOut {
            border-radius: 9px;
            padding: 10px 17px;
            font-size: 14px;
            font-weight: 650;
            transition: all .2s ease;
        }

        #btnSelfCheckIn {
            background: #10b981;
            border-color: #10b981;
            box-shadow: 0 3px 9px rgba(16, 185, 129, .15);
        }

        #btnSelfCheckIn:hover:not(:disabled) {
            background: #059669;
        }

        #btnSelfCheckOut {
            box-shadow: 0 3px 9px rgba(239, 68, 68, .12);
        }

        #btnSelfCheckIn:disabled,
        #btnSelfCheckOut:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /* Month filter */
        #monthGroup .form-select {
            min-height: 40px;
            border-radius: 9px;
            border-color: #dbe3ef;
            font-size: 14px;
            color: #334155;
            font-weight: 500;
        }

        /* Capture modal */
        #selfAttModal .modal-content {
            border-radius: 16px;
            overflow: hidden;
            border: 0;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .18);
        }

        #selfAttModal .modal-header {
            background: linear-gradient(110deg, #1e40af, #6366f1);
            color: #fff;
            border: 0;
            padding: 18px 22px;
        }

        #selfAttModal .modal-header h4 {
            color: #fff;
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        #selfAttModal .modal-body {
            padding: 22px;
        }

        #selfAttModal .modal-footer {
            border: 0;
            padding: 14px 22px 20px;
            gap: 10px;
        }

        .capture-box {
            border: 2px dashed #cbd5e1;
            border-radius: 13px;
            padding: 18px;
            text-align: center;
            background: #f8faff;
            min-height: 170px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .capture-box img {
            max-width: 100%;
            max-height: 240px;
            border-radius: 10px;
        }

        #captureGeo {
            font-size: 13px;
            color: #64748b;
            word-break: break-word;
            margin: 0;
        }

        /* Photo preview */
        #photoView {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, .7);
            backdrop-filter: blur(8px);
        }

        #photoView.open {
            display: flex;
        }

        #photoView img {
            max-width: min(92vw, 560px);
            max-height: 80vh;
            border-radius: 14px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .3);
        }

        #photoView button {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #1e293b;
            font-size: 25px;
            line-height: 1;
        }

        /* Today's summary, if used */
        .att-today-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .att-today-col {
            background: #fff;
            border: 1px solid #e3eaf3;
            border-radius: 13px;
            padding: 17px 18px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .att-today-col .lbl {
            font-size: 13px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
        }

        .att-today-col .val {
            font-size: 23px;
            font-weight: 750;
            color: #1e293b;
        }

        .att-today-col .sub {
            font-size: 13px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .att-today-col.in .val {
            color: #059669;
        }

        .att-today-col.out .val {
            color: #dc2626;
        }

        /* Tablet */
        @media (max-width: 1199px) {
            .att-ring-grid {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }

        /* Mobile */
        @media (max-width: 991px) {
            .att-scroll {
                max-height: none;
            }

            .att-day-body {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            .att-day-body .att-hours {
                grid-column: 1 / -1;
                grid-row: 3;
                border-left: 0;
                border-top: 1px solid #e8edf5;
                padding: 15px 0 0;
                text-align: left;
            }
        }

        @media (max-width: 767px) {
            .page-header {
                flex-direction: column;
                align-items: stretch !important;
                gap: 12px;
            }

            .page-header>.d-flex.gap-2 {
                flex-wrap: wrap;
                width: 100%;
            }

            .page-header>.d-flex.gap-2 #monthGroup {
                width: 100% !important;
                flex: 0 0 100%;
            }

            .page-header>.d-flex.gap-2 #btnSelfCheckIn,
            .page-header>.d-flex.gap-2 #btnSelfCheckOut {
                flex: 1 1 0;
            }

            .att-report-card {
                padding: 17px 12px;
            }

            .att-report-head h5 {
                font-size: 17px;
            }

            .att-ring-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
            }

            .att-ring svg {
                width: 72px;
                height: 72px;
            }

            .att-ring .num {
                font-size: 18px;
                margin-top: -50px;
                margin-bottom: 25px;
            }

            .att-ring .lbl {
                font-size: 12px;
            }

            .att-day-head {
                padding: 13px;
                gap: 9px;
            }

            .att-day-head .badge-status {
                margin-left: 0;
            }

            .att-day-body {
                padding: 16px 13px;
                gap: 14px;
            }

            .att-col .k {
                font-size: 12px;
            }

            .att-col .v {
                font-size: 13px;
            }

            .att-hours .val {
                font-size: 23px;
            }

            .page-wrapper,
            .content {
                overflow-x: hidden;
                max-width: 100%;
            }
        }

        @media (max-width: 575px) {
            .att-today-row {
                grid-template-columns: 1fr;
            }

            .att-day-body {
                grid-template-columns: 1fr 1fr;
            }

            .att-day-body .att-hours {
                grid-column: 1 / -1;
            }

            .att-day-head .sep {
                display: none;
            }

            .att-day-head .badge-status {
                margin-left: 0;
                padding: 4px 12px;
                border-radius: 5px;
                font-size: 12px;
                font-weight: 600;
            }
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">

            {{-- Header --}}
            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">My Attendance</div>
                </div>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <div class="input-group" id="monthGroup" style="width:170px;">
                        <select class="form-select select 2" id="filterMonth">
                            @for ($i = 0; $i < 12; $i++)
                                @php $m = today()->copy()->subMonths($i); @endphp
                                <option value="{{ $m->format('Y-m') }}" {{ $i === 0 ? 'selected' : '' }}>
                                    {{ $m->format('M Y') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <button type="button" class="btn btn-success" id="btnSelfCheckIn">
                        <i class="ti ti-login me-1"></i> Check In
                    </button>
                    <button type="button" class="btn btn-danger" id="btnSelfCheckOut" disabled>
                        <i class="ti ti-logout me-1"></i> Check Out
                    </button>
                </div>
            </div>
            <div id="selfError" class="alert alert-danger py-2 d-none"></div>
            <div class="att-wrap">

                {{-- Summary report card --}}
                <div class="att-report-card">
                    <div class="att-report-head">
                        <h5>My Attendance Report</h5>
                        {{-- <span class="att-break-btn">Break Journey</span> --}}
                    </div>
                    <div class="att-ring-grid" id="ringGrid"></div>
                </div>

                {{-- Scrollable day records --}}
                <div class="att-scroll">
                    <div id="attDayList">
                        <div class="text-center text-muted py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="selfAttModal" data-bs-backdrop="static" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="selfAttTitle">Check In</h4>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="selfModalError" class="alert alert-danger py-2 d-none"></div>
                    <div class="capture-box">
                        <input type="file" id="selfPhoto" accept="image/*" capture="user" class="d-none">
                        <video id="selfVideo" autoplay playsinline muted
                            style="display:none; width:100%; max-height:300px; border-radius:8px; background:#000;"></video>
                        <img id="selfPreview" style="display:none;">
                        <p id="captureGeo"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-outline-secondary" id="selfRetake" style="display:none;"></button>
                    <button type="button" class="btn btn-primary px-4" id="selfCapture"
                        style="display:none;">Capture</button>
                    <button type="button" class="btn btn-success px-4" id="selfSave" style="display:none;"
                        disabled>Confirm &amp; Save</button>
                </div>
            </div>
        </div>
    </div>
    <div id="photoView">
        <button type="button" aria-label="Close">&times;</button>
        <img src="" alt="Photo">
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const dataUrl = "{{ route('employee.attendance.data') }}";
            const storeUrl = "{{ route('employee.attendance.store') }}";
            const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');

            let type = 'checkIn';

            const RING_COLORS = {
                present: '#10b981',
                weekoff: '#ec4899',
                absent: '#3b82f6',
                paidleave: '#f59e0b',
                early: '#8b5cf6',
                latemark: '#ef4444',
                halfday: '#22c55e',
                holiday: '#0ea5e9',
                paidday: '#f97316'
            };

            function renderRings(stats) {
                const items = [
                    ['Present', stats.present, 'present'],
                    ['Week Off', stats.weekOff, 'weekoff'],
                    ['Absent', stats.absent, 'absent'],
                    ['Paid Leave', stats.paidLeave, 'paidleave'],
                    ['Early', stats.early, 'early'],
                    ['Late Mark', stats.lateMark, 'latemark'],
                    ['Half Day', stats.halfDay, 'halfday'],
                    ['Company Holiday', stats.holiday, 'holiday'],
                    ['Paid Day', stats.paidDay, 'paidday'],
                ];
                const max = Math.max(1, ...items.map(i => i[1]));
                const grid = $('#ringGrid').empty();

                items.forEach(([label, val, key]) => {
                    const pct = Math.min(1, val / max);
                    const r = 30,
                        c = 2 * Math.PI * r;
                    const dash = c * pct;
                    const color = RING_COLORS[key];
                    grid.append(`
                <div class="att-ring">
                    <svg viewBox="0 0 74 74">
                        <circle class="track" cx="37" cy="37" r="${r}"></circle>
                        <circle class="bar" cx="37" cy="37" r="${r}"
                                stroke="${color}"
                                stroke-dasharray="${dash} ${c}"></circle>
                    </svg>
                    <div class="num" style="color:${color}">${val}</div>
                    <div class="lbl">${label}</div>
                </div>
            `);
                });
            }

            function loadAttendance() {
                $.get(dataUrl, {
                    month: $('#filterMonth').val()
                }, function(res) {
                    const rows = res.data || [];
                    const list = $('#attDayList').empty();

                    // ---- Compute summary stats from rows ----
                    const stats = {
                        present: 0,
                        weekOff: 0,
                        absent: 0,
                        paidLeave: 0,
                        early: 0,
                        lateMark: 0,
                        halfDay: 0,
                        holiday: 0,
                        paidDay: 0
                    };
                    let total = rows.length;

                    rows.forEach(r => {
                        const st = (r.status || '').toLowerCase();
                        if (st.includes('checked out') || st.includes('present')) stats.present++;
                        else if (st.includes('absent')) stats.absent++;
                        else if (st.includes('half')) stats.halfDay++;
                        else if (st.includes('leave')) stats.paidLeave++;
                        else if (st.includes('holiday')) stats.holiday++;
                        // else just counted in total; extend mapping as needed
                    });

                    renderRings(stats);

                    if (!rows.length) {
                        list.html(
                            '<div class="text-center text-muted py-5">No attendance records yet.</div>');
                        updateTodayStrip(null);
                        return;
                    }

                    rows.forEach(r => {
                        const badgeClass = (r.status || '').toLowerCase().includes('absent') ?
                            'absent' :
                            ((r.checkIn !== '-' && r.checkOut === '-') ? 'checkedin' : 'present');
                        const inLoc = r.checkInLocation || '-';
                        const outLoc = r.checkOutLocation || '-';
                        const inPhoto = r.checkInPhoto ?
                            `<span class="att-photo view-photo"><img src="${esc(r.checkInPhoto)}"></span>` :
                            `<span class="att-photo"><i class="ti ti-user"></i></span>`;
                        const outPhoto = r.checkOutPhoto ?
                            `<span class="att-photo view-photo"><img src="${esc(r.checkOutPhoto)}"></span>` :
                            `<span class="att-photo"><i class="ti ti-user"></i></span>`;

                        const pct = r.runningSeconds !== null ? Math.min(100, (r.runningSeconds / (
                            9 * 3600)) * 100) : 100;
                        const workHrs = r.runningSeconds !== null ?
                            fmtDuration(r.runningSeconds) :
                            (r.duration && r.duration !== '-' ? r.duration.substring(0, 5) : '-');

                        list.append(`
                            <div class="att-day">
                                <div class="att-day-head">
                                    <span class="d"><i class="ti ti-calendar-event"></i> ${esc(r.date)}</span>
                                    <span class="sep">|</span>
                                    <span>Employee Code: <span class="emp-code">${esc(r.employeeCode || r.employeeId || '-')}</span></span>
                                    <span class="sep">|</span>
                                    <span>Sign In Login Type: <strong>${esc(r.loginTypeIn || '-')}</strong></span>
                                    <span class="sep">|</span>
                                    <span>Sign Out Login Type: <strong>${esc(r.loginTypeOut || '-')}</strong></span>
                                    <span class="att-status-group">
                                        <span class="status-label">Status : </span>
                                        <span class="badge-status ${badgeClass}">${esc(r.status || '-')}</span>
                                    </span>
                                </div>
                                <div class="att-day-body">
                                    <div class="att-col in-loc">
                                        <div class="k">Check In Location</div>
                                        <div class="v ${r.checkInLocation ? '' : 'muted'}">${esc(inLoc)}</div>
                                    </div>
                                    <div class="att-col in-photo">
                                        <div class="k">Check In Photo</div>
                                        <div class="v">${inPhoto}</div>
                                    </div>
                                    <div class="att-col out-loc">
                                        <div class="k">Check Out Location</div>
                                        <div class="v ${r.checkOutLocation ? '' : 'muted'}">${esc(outLoc)}</div>
                                    </div>
                                    <div class="att-col out-photo">
                                        <div class="k">Check Out Photo</div>
                                        <div class="v">${outPhoto}</div>
                                    </div>
                                    <div class="att-col att-hours">
                                        <div class="k">Work Hrs</div>
                                        <div class="val">${workHrs} <small>hr</small></div>
                                        <div class="att-lbl">Attendance</div>
                                        <div class="att-bar"><span style="width:${pct}%"></span></div>
                                        <div class="att-times">
                                            <span>${esc(r.checkIn || '-')}</span>
                                            <span class="mid"><i class="ti ti-clock"></i></span>
                                            <span>${esc(r.checkOut || '-')}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                    });

                    // Today's strip
                    const today = "{{ today()->toDateString() }}";
                    const todayRow = rows.find(r => r.dateRaw === today);
                    updateTodayStrip(todayRow);
                }).fail(() => {
                    $('#attDayList').html(
                        '<div class="text-center text-danger py-5">Failed to load attendance.</div>');
                });
            }

            function fmtDuration(s) {
                return [s / 3600, (s % 3600) / 60, s % 60].map(n => String(Math.floor(n)).padStart(2, '0')).join(
                    ':');
            }

            function updateTodayStrip(row) {
                const inDone = row && row.checkIn !== '-';
                const outDone = row && row.checkOut !== '-';
                $('#btnSelfCheckIn').prop('disabled', !!inDone);
                $('#btnSelfCheckOut').prop('disabled', !inDone || !!outDone);
            }

            $(document).on('click', '.view-photo', function() {
                $('#photoView img').attr('src', $(this).find('img').attr('src'));
                $('#photoView').addClass('open');
            });
            $('#photoView').on('click', function(e) {
                if (!$(e.target).is('img')) $(this).removeClass('open');
            });

            loadAttendance();
            $('#filterMonth').on('change', loadAttendance);

            // ---------- Check In / Check Out with camera ----------
            const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            const MAX_BYTES = 2 * 1024 * 1024;
            let stream = null,
                shot = null,
                geo = null,
                token = 0,
                modalOpen = false;

            const modalError = msg => $('#selfModalError').text(msg || '').toggleClass('d-none', !msg);
            const errorText = xhr => {
                if ([401, 419].includes(xhr.status)) return 'Session expired. Refresh and log in again.';
                const errs = xhr.responseJSON?.errors;
                return (errs && Object.values(errs)[0][0]) || xhr.responseJSON?.message ||
                    'Something went wrong. Try again.';
            };

            function stopStream() {
                if (stream) stream.getTracks().forEach(t => t.stop());
                stream = null;
                $('#selfVideo').prop('srcObject', null);
            }

            function resetModal() {
                stopStream();
                shot = geo = null;
                token++;
                modalError('');
                $('#selfVideo, #selfPreview, #selfCapture, #selfRetake, #selfSave').hide();
                $('#captureGeo').text('');
                $('#selfSave').prop('disabled', true).text('Confirm & Save');
            }

            function startCamera() {
                const mine = ++token;
                modalError('');
                $('#selfPreview, #selfSave, #selfRetake, #selfCapture').hide();
                if (!navigator.mediaDevices?.getUserMedia) {
                    return modalError('Camera needs a secure (HTTPS) connection.');
                }
                navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: 'user'
                        },
                        audio: false
                    })
                    .then(s => {
                        if (!modalOpen || mine !== token) return s.getTracks().forEach(t => t.stop());
                        stream = s;
                        $('#selfVideo').prop('srcObject', s).show();
                        $('#selfCapture').show();
                    })
                    .catch(err => modalError(
                        err.name === 'NotAllowedError' ?
                        'Camera permission denied. Allow camera access and try again.' :
                        err.name === 'NotFoundError' ? 'No camera found. Connect a camera and try again.' :
                        'Camera is busy or unavailable.'));
            }

            function openCapture(t) {
                type = t;
                resetModal();
                modalOpen = true;
                $('#selfAttTitle').text(t === 'checkIn' ? 'Check In' : 'Check Out');
                $('#selfAttModal').modal('show');
                if (isMobile) {
                    $('#selfRetake').text('Take Photo').show();
                    $('#selfPhoto').val('')[0].click();
                } else {
                    startCamera();
                }
            }

            function handleShot(blob) {
                if (blob.size > MAX_BYTES) return modalError('Photo is too large. Try again.');
                modalError('');
                shot = blob;
                geo = null;
                $('#selfSave').prop('disabled', true).show();
                $('#selfVideo, #selfCapture').hide();
                $('#selfPreview').attr('src', URL.createObjectURL(blob)).show();
                $('#selfRetake').text('Retake').show();
                locate(blob);
            }

            $('#selfCapture').on('click', function() {
                const video = document.getElementById('selfVideo');
                if (!video.videoWidth) return modalError('Camera is not ready yet.');
                const scale = Math.min(1, 1280 / Math.max(video.videoWidth, video.videoHeight));
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth * scale;
                canvas.height = video.videoHeight * scale;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                stopStream();
                canvas.toBlob(blob => blob ? handleShot(blob) : modalError('Could not capture photo.'),
                    'image/jpeg', 0.8);
            });

            $('#selfPhoto').on('change', async function() {
                const file = this.files[0];
                if (!file) return;
                if (!/^image\//.test(file.type)) return modalError('Please take a photo.');
                try {
                    const img = await createImageBitmap(file);
                    const scale = Math.min(1, 1280 / Math.max(img.width, img.height));
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width * scale;
                    canvas.height = img.height * scale;
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(blob => blob ? handleShot(blob) : modalError('Could not read photo.'),
                        'image/jpeg', 0.8);
                } catch (e) {
                    modalError('Could not read photo. Try again.');
                }
            });

            $('#selfRetake').on('click', function() {
                shot = geo = null;
                token++;
                $('#selfPreview, #selfSave').hide();
                $('#captureGeo').text('');
                if (isMobile) $('#selfPhoto').val('')[0].click();
                else startCamera();
            });

            function locate(current) {
                $('#captureGeo').text('Getting location...');
                if (!navigator.geolocation) return modalError('Location is not supported on this device.');
                let best = null,
                    done = false,
                    watch, timer;

                const finish = failMsg => {
                    if (done) return;
                    done = true;
                    clearTimeout(timer);
                    navigator.geolocation.clearWatch(watch);
                    if (current !== shot) return;
                    if (failMsg || !best) {
                        $('#captureGeo').text('');
                        return modalError(failMsg || 'Location not found. Turn on GPS and Retake.');
                    }
                    const lat = best.latitude.toFixed(6),
                        lng = best.longitude.toFixed(6);
                    const show = address => {
                        if (current !== shot) return;
                        geo = {
                            lat,
                            lng,
                            address: address.slice(0, 500)
                        };
                        const low = best.accuracy > 100 ? ' (low accuracy: go to an open area and Retake)' :
                            '';
                        $('#captureGeo').text(`${address} (±${Math.round(best.accuracy)} m)${low}`);
                        $('#selfSave').prop('disabled', false);
                    };
                    fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&zoom=18&lat=${lat}&lon=${lng}&accept-language=en`
                        )
                        .then(r => r.json())
                        .then(d => show(d.display_name || '-'))
                        .catch(() => show('Address not available'));
                };

                watch = navigator.geolocation.watchPosition(pos => {
                    if (!best || pos.coords.accuracy < best.accuracy) best = pos.coords;
                    if (best.accuracy <= 30) finish();
                }, err => finish(err.code === 1 ? 'Location permission denied. Allow location and Retake.' :
                    null), {
                    enableHighAccuracy: true,
                    maximumAge: 0
                });
                timer = setTimeout(() => finish(), 15000);
            }

            $('#selfSave').on('click', function() {
                if (!shot || !geo) return modalError('Photo and location are required.');
                modalError('');

                const fd = new FormData();
                fd.append('_token', "{{ csrf_token() }}");
                fd.append('_type', type);
                fd.append(type + 'Photo', shot, 'photo.jpg');
                fd.append(type + 'Lat', geo.lat);
                fd.append(type + 'Lng', geo.lng);
                fd.append(type + 'Location', geo.address);

                const $btn = $(this).prop('disabled', true).text('Saving...');
                $.ajax({
                        url: storeUrl,
                        method: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false
                    })
                    .done(res => {
                        window.toastr?.success(res.success || 'Saved');
                        $('#selfAttModal').modal('hide');
                        loadAttendance();
                    })
                    .fail(xhr => {
                        $btn.prop('disabled', false).text('Confirm & Save');
                        modalError(errorText(xhr));
                        if (xhr.status === 422)
                            loadAttendance(); // e.g. already captured: refresh button states
                    });
            });

            $('#selfAttModal').on('hidden.bs.modal', () => {
                modalOpen = false;
                resetModal();
            });

            $('#btnSelfCheckIn').on('click', () => openCapture('checkIn'));
            $('#btnSelfCheckOut').on('click', () => openCapture('checkOut'));
        });
    </script>
@endpush
