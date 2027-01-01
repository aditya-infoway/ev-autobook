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
            background: #f8faff;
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
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 8px;
            align-items: start;
            width: 100%;
        }

        .att-ring {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 10px 2px;
            min-width: 0;
            border-radius: 12px;
            transition: background .2s ease;
        }

        .att-ring:hover {
            background: #f1f5ff;
        }

        .att-ring svg {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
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
            font-size: 19px;
            font-weight: 750;
            margin-top: -48px;
            margin-bottom: 23px;
        }

        .att-ring .lbl {
            font-size: 11px;
            color: #475569;
            font-weight: 600;
            text-align: center;
            line-height: 1.35;
            min-height: 30px;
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
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 13px 16px;
            background: #fff;
            border-bottom: 1px solid #e9edf3;
        }

        .att-day-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .att-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #174ea6;
            font-size: 13px;
            font-weight: 700;
        }

        .att-date i {
            font-size: 16px;
        }

        .att-meta-item {
            color: #64748b;
            font-size: 11px;
            white-space: nowrap;
        }

        .att-meta-item strong {
            color: #334155;
            font-weight: 600;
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
        .att-status-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 7px;
        }

        .att-status-group .status-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        .att-flag {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .att-flag.late {
            background: #fef2f2;
            color: #dc2626;
        }

        .att-flag.early {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .att-flag.half {
            background: #fff7ed;
            color: #c2410c;
        }

        .att-flag.festival {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .att-flag.holiday {
            background: #ecfdf5;
            color: #047857;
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

        .att-day-head .badge-status.weekoff {
            color: #7c3aed;
            background: #f3e8ff;
            border: 1px solid #ddd6fe;
        }

        .att-day-head .badge-status.upcoming {
            color: #64748b;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
        }

        .att-day-head .badge-status.notcheckedin {
            color: #b45309;
            background: #fff7ed;
            border: 1px solid #fed7aa;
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

        /* Check In / Check Out Time Colors */
        .att-times span:first-child {
            color: #059669;
            background: #ecfdf5;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 700;
        }

        .att-times span:last-child {
            color: #eb2525;
            background: #eff6ff;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 700;
        }

        .att-times span {
            white-space: nowrap;
            font-size: 11px;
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
                align-items: flex-start;
                flex-direction: column;
                padding: 12px;
            }

            .att-day-meta {
                gap: 9px;
                width: 100%;
            }

            .att-status-group {
                justify-content: flex-start;
                width: 100%;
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




        /* =========================================
                                                                               ATTENDANCE MODAL - PROFESSIONAL DESIGN
                                                                            ========================================= */

        #selfAttModal .modal-dialog {
            max-width: 900px;
            width: calc(100% - 30px);
        }

        #selfAttModal .modal-content {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .18);
        }

        #selfAttModal .modal-header {
            background: #fff;
            color: #1e293b;
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        #selfAttModal .modal-header h4 {
            color: #1e293b;
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        #selfAttModal .modal-header-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #64748b;
        }

        #selfAttModal .modal-header .close {
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 50%;
            font-size: 21px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #selfAttModal .modal-body {
            padding: 20px;
            background: #fff;
        }

        #selfAttModal .modal-footer {
            padding: 13px 20px;
            border-top: 1px solid #e5e7eb;
            background: #fff;
        }

        #selfAttModal .modal-footer .btn {
            border-radius: 6px;
            font-size: 13px;
            padding: 8px 20px;
        }

        .att-capture-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .att-capture-panel {
            min-width: 0;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
        }

        .att-capture-panel.in-panel {
            border-top: 3px solid #2563eb;
        }

        .att-capture-panel.out-panel {
            border-top: 3px solid #2563eb;
        }

        .att-capture-panel h5 {
            color: #334155;
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .att-capture-panel .capture-description {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .att-capture-panel .capture-stage {
            min-height: 190px;
        }

        .att-capture-placeholder,
        .capture-placeholder {
            min-height: 190px;
            border: 1px dashed #cbd5e1;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 12px;
            color: #94a3b8;
            font-size: 12px;
            background: #f8fafc;
        }

        /* Completed attendance preview */

        .att-completed-action:disabled {
            opacity: 1;
            cursor: default;
        }

        .att-completed-time {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 11px 12px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .att-completed-time .time-label {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
        }

        .att-completed-time strong {
            font-size: 17px;
            color: #0f766e;
            font-weight: 750;
        }

        .att-completed-photo {
            height: 155px;
            margin: 12px;
            border: 2px solid #2563eb;
            border-radius: 7px;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .att-completed-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .att-completed-photo .no-photo {
            color: #94a3b8;
            text-align: center;
            font-size: 12px;
        }

        .att-completed-photo .no-photo i {
            display: block;
            font-size: 35px;
            margin-bottom: 7px;
        }

        .att-completed-details {
            padding: 0 12px 13px;
        }

        .att-completed-details .detail-row {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin-top: 7px;
            font-size: 11px;
            color: #475569;
            line-height: 1.5;
        }

        .att-completed-details .detail-row i {
            color: #2563eb;
            font-size: 14px;
            flex-shrink: 0;
        }

        .att-completed-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #15803d;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 10px;
        }

        .att-completed-status.out {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .att-completed-content {
            border: 0;
            padding: 0;
            margin: 0;
            background: transparent;
            box-shadow: none;
        }

        @media (max-width: 767px) {
            #selfAttModal .modal-dialog {
                width: calc(100% - 20px);
                margin: 10px auto;
            }

            #selfAttModal .modal-body {
                padding: 12px;
            }

            .att-capture-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .att-completed-card {
                min-height: auto;
            }

            .att-completed-photo {
                height: 190px;
            }
        }

        /* Attendance Preview Button */
        .btn-preview-record {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;

            padding: 6px 13px;
            border: 1px solid #ef4444;
            border-radius: 7px;

            background: #fff;
            color: #dc2626;

            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.1px;

            cursor: pointer;
            white-space: nowrap;

            transition: all 0.2s ease;
        }

        .btn-preview-record i {
            font-size: 15px;
        }

        .btn-preview-record:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
            box-shadow: 0 3px 9px rgba(220, 38, 38, 0.18);
            transform: translateY(-1px);
        }

        .btn-preview-record:active {
            transform: scale(0.97);
        }

        .btn-preview-record:focus-visible {
            outline: 2px solid rgba(220, 38, 38, 0.3);
            outline-offset: 2px;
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

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <div class="modal-header-info">
                        <h4 id="selfAttTitle">Attendance Capture</h4>

                        <div class="modal-header-meta">
                            <span id="modalAttendanceDate">
                                <i class="ti ti-calendar me-1"></i>
                                {{ today()->format('d-m-Y') }}
                            </span>
                        </div>
                    </div>

                    <button type="button" class="close bg-danger text-white" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div id="selfModalError" class="alert alert-danger py-2 d-none"></div>

                    <div class="att-capture-grid">

                        <!-- CHECK IN PANEL -->
                        <div class="att-capture-panel in-panel">

                            <h5>
                                <i class="ti ti-login text-success me-1"></i>
                                Check In
                            </h5>

                            <div class="capture-description">
                                Check in with your photo and location.
                            </div>

                            <div class="capture-stage" id="selfCaptureStageIn">

                                <div class="capture-placeholder">
                                    Select Check In to start camera capture.
                                </div>

                            </div>

                        </div>

                        <!-- CHECK OUT PANEL -->
                        <div class="att-capture-panel out-panel">

                            <h5>
                                <i class="ti ti-logout text-danger me-1"></i>
                                Check Out
                            </h5>

                            <div class="capture-description">
                                Check out with your photo and location.
                            </div>

                            <div class="capture-stage" id="selfCaptureStageOut">

                                <div class="capture-placeholder">
                                    Select Check Out to start camera capture.
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- EXISTING CAMERA ELEMENTS - DO NOT DUPLICATE -->
                    <div class="capture-box" id="selfCaptureBox" style="display:none;">

                        <input type="file" id="selfPhoto" accept="image/*" capture="user" class="d-none">

                        <video id="selfVideo" autoplay playsinline muted
                            style="display:none; width:100%; max-height:300px; border-radius:8px; background:#000;">
                        </video>

                        <img id="selfPreview" style="display:none;">

                        <p id="captureGeo"></p>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button" class="btn btn-outline-secondary" id="selfRetake" style="display:none;">
                    </button>

                    <button type="button" class="btn btn-primary px-4" id="selfCapture" style="display:none;">
                        Capture
                    </button>

                    <button type="button" class="btn btn-success px-4" id="selfSave" style="display:none;" disabled>
                        Confirm &amp; Save
                    </button>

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
            let todayAttendanceRow = null;
            let attendanceRows = [];

            const RING_COLORS = {
                present: '#10b981',
                weekoff: '#ec4899',
                absent: '#3b82f6',
                paidleave: '#f59e0b',
                unpaidleave: '#f97316',
                early: '#8b5cf6',
                latemark: '#ef4444',
                halfday: '#22c55e',
                holiday: '#0ea5e9',
                festivalhalfday: '#d97706',
                paidholiday: '#16a34a',
                unpaidholiday: '#f97316',
                paidday: '#f97316'
            };

            function renderRings(stats) {
                const items = [
                    ['Present', stats.present, 'present'],
                    ['Week Off', stats.weekOff, 'weekoff'],
                    ['Absent', stats.absent, 'absent'],
                    ['Paid Leave', stats.paidLeave, 'paidleave'],
                    ['Unpaid Leave', stats.unpaidLeave, 'unpaidleave'],
                    ['Early', stats.early, 'early'],
                    ['Late Mark', stats.lateMark, 'latemark'],
                    ['Half Day', stats.halfDay, 'halfday'],
                    ['Festival Half Day', stats.festivalHalfDay, 'festivalhalfday'],
                    ['Paid Holiday', stats.paidHoliday, 'paidholiday'],
                    ['Unpaid Holiday', stats.unpaidHoliday, 'unpaidholiday'],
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
                    attendanceRows = rows;
                    updateTodayStrip(todayAttendanceRow);

                    const list = $('#attDayList').empty();

                    // ---- Compute summary stats from rows ----
                    const stats = {
                        present: 0,
                        weekOff: 0,
                        absent: 0,
                        paidLeave: 0,
                        unpaidLeave: 0,
                        early: 0,
                        lateMark: 0,
                        halfDay: 0,
                        festivalHalfDay: 0,
                        paidHoliday: 0,
                        unpaidHoliday: 0,
                        paidDay: 0
                    };
                    let total = rows.length;

                    rows.forEach((r, index) => {
                        const st = (r.status || '').toLowerCase();

                        const paidLeave = Number(r.leavePaidDays || 0);
                        const unpaidLeave = Number(r.leaveUnpaidDays || 0);
                        const present = Number(r.presentDays || 0);

                        const hasAttendance = r.checkIn && r.checkIn !== '-';

                        // Present
                        stats.present += present;

                        // Week Off
                        if (st.includes('week off')) {
                            stats.weekOff++;
                        }

                        // Absent
                        if (st.includes('absent')) {
                            stats.absent++;
                        }

                        // Paid and Unpaid Leave
                        stats.paidLeave += paidLeave;
                        stats.unpaidLeave += unpaidLeave;

                        // Shift-based Half Day
                        if (r.halfDay) {
                            stats.halfDay++;
                        }

                        // Festival Half Day
                        if (r.festivalHalfDay) {
                            stats.festivalHalfDay++;
                        }
                        // it will show 0.5 instead of 1
                        // if (r.festivalHalfDay) {
                        //     stats.festivalHalfDay += 0.5;
                        // } 

                        // Full-Day Festival
                        if (r.festivalDayType === 'full') {
                            if (r.festivalPaid === true || Number(r.festivalPaid) === 1) {
                                stats.paidHoliday++;
                            } else {
                                stats.unpaidHoliday++;
                            }
                        }

                        // Early and Late Mark
                        if (r.early) stats.early++;
                        if (r.lateMark) stats.lateMark++;

                        // Paid Day Calculation
                        const isPaidFestival =
                            r.festivalPaid === true || Number(r.festivalPaid) === 1;

                        if (r.festivalDayType === 'full') {

                            if (isPaidFestival) {
                                stats.paidDay += 1;
                            }

                        } else if (r.festivalDayType === 'half') {

                            if (isPaidFestival) {
                                stats.paidDay += hasAttendance ? 1 : 0.5;
                            } else {
                                stats.paidDay += hasAttendance ? 0.5 : 0;
                            }

                        } else if (st.includes('week off')) {

                            stats.paidDay += 1;

                        } else {

                            stats.paidDay += present + paidLeave;
                        }
                    });

                    renderRings(stats);

                    if (!rows.length) {
                        todayAttendanceRow = null;

                        list.html(
                            '<div class="text-center text-muted py-5">No attendance records yet.</div>'
                        );

                        updateTodayStrip(null);
                        return;
                    }

                    rows.forEach((r, index) => {
                        const status = (r.status || '').toLowerCase();

                        const badgeClass = status.includes('absent') ? 'absent' :
                            status.includes('week off') ? 'weekoff' :
                            status.includes('not checked in') ? 'notcheckedin' :
                            status.includes('checked in') ? 'checkedin' :
                            'present';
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

                                    <div class="att-day-meta">
                                        <span class="att-date">
                                            <i class="ti ti-calendar-event"></i>
                                            ${esc(r.date)}
                                        </span>

                                        <span class="att-meta-item">
                                            Check In Type:
                                            <strong>${esc(r.loginTypeIn || '-')}</strong>
                                        </span>

                                        <span class="att-meta-item">
                                            Check Out Type:
                                            <strong>${esc(r.loginTypeOut || '-')}</strong>
                                        </span>
                                    </div>

                                    <div class="att-status-group">

                                        <span class="status-label">Status:</span>

                                        <span class="badge-status ${badgeClass}">
                                            ${esc(r.status || '-')}
                                        </span>

                                        ${r.lateMark ? `
                                                            <span class="att-flag late">Late Mark</span>
                                                        ` : ''}

                                        ${r.early ? `
                                                            <span class="att-flag early">Early</span>
                                                        ` : ''}

                                        ${r.halfDay ? `
                                                            <span class="att-flag half">Half Day</span>
                                                        ` : ''}

                                        ${r.festivalName ? `
                                                            <span class="att-flag festival">
                                                                ${esc(r.festivalName)}
                                                            </span>
                                                        ` : ''}

                                        ${r.festivalDayType === 'full' && r.festivalPaid !== null ? `
                                                            <span class="att-flag holiday">
                                                                ${r.festivalPaid ? 'Paid Holiday' : 'Unpaid Holiday'}
                                                            </span>
                                                        ` : ''}

                                        ${r.festivalHalfDay ? `
                                                            <span class="att-flag half">
                                                                Festival Half Day
                                                            </span>
                                                        ` : ''}

                                        <button type="button"
                                            class="btn-preview-record"
                                            data-index="${index}"
                                            title="Preview Attendance">
                                            <i class="ti ti-eye"></i>
                                            <span>Preview</span>
                                        </button>

                                    </div>
                                </div>

                                <div class="att-day-body">

                                    <div class="att-col in-loc">
                                        <div class="k">Check In Location</div>
                                        <div class="v ${r.checkInLocation ? '' : 'muted'}">
                                            ${esc(inLoc)}
                                        </div>
                                    </div>

                                    <div class="att-col in-photo">
                                        <div class="k">Check In Photo</div>
                                        <div class="v">${inPhoto}</div>
                                    </div>

                                    <div class="att-col out-loc">
                                        <div class="k">Check Out Location</div>
                                        <div class="v ${r.checkOutLocation ? '' : 'muted'}">
                                            ${esc(outLoc)}
                                        </div>
                                    </div>

                                    <div class="att-col out-photo">
                                        <div class="k">Check Out Photo</div>
                                        <div class="v">${outPhoto}</div>
                                    </div>

                                    <div class="att-col att-hours">
                                        <div class="k">Work Hrs</div>

                                        <div class="val"
                                            data-running-seconds="${r.runningSeconds !== null ? r.runningSeconds : ''}">
                                            ${workHrs} <small>hr</small>
                                        </div>

                                        <div class="att-lbl">Attendance</div>

                                        <div class="att-bar">
                                            <span style="width:${pct}%"></span>
                                        </div>

                                        <div class="att-times">
                                            <span>${esc(r.checkIn || '-')}</span>
                                            <span class="mid">
                                                <i class="ti ti-clock"></i>
                                            </span>
                                            <span>${esc(r.checkOut || '-')}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        `);
                    });

                    // Today's strip
                    const today = "{{ today()->toDateString() }}";
                    todayAttendanceRow = rows.find(r => r.dateRaw === today) || null;
                    updateTodayStrip(todayAttendanceRow);
                }).fail(() => {
                    $('#attDayList').html(
                        '<div class="text-center text-danger py-5">Failed to load attendance.</div>');
                });
            }

            function fmtDuration(s) {
                return [s / 3600, (s % 3600) / 60, s % 60].map(n => String(Math.floor(n)).padStart(2, '0')).join(
                    ':');
            }
            // Live Work Hours Counter
            setInterval(function() {

                $('.att-hours .val[data-running-seconds]:not([data-running-seconds=""])').each(function() {

                    let seconds = Number($(this).attr('data-running-seconds'));

                    if (!Number.isFinite(seconds) || seconds < 0) return;

                    seconds++;

                    $(this).attr('data-running-seconds', seconds);

                    $(this).html(
                        fmtDuration(seconds) + ' <small>hr</small>'
                    );

                });

            }, 1000);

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
                        err.name === 'NotFoundError' ?
                        'No camera found. Connect a camera and try again.' :
                        'Camera is busy or unavailable.'
                    ));
            }


            // Read-only Attendance Preview
            $(document).on('click', '.btn-preview-record', function() {

                const index = Number($(this).attr('data-index'));
                const row = attendanceRows[index];

                if (!row) return;

                resetModal();
                modalOpen = true;

                $('#selfAttTitle').text('Attendance Preview');

                // Show both panels
                $('.in-panel, .out-panel').show();

                // Clear previous content
                // Preserve the live file input and its change handler across modal openings.
                $('#selfCaptureBox').appendTo('#selfAttModal .modal-body').hide();
                $('#selfCaptureStageIn').empty();
                $('#selfCaptureStageOut').empty();



                // Hide capture controls
                $('#selfCapture, #selfRetake, #selfSave').hide();

                modalError('');

                // Show selected record date in modal header
                $('#modalAttendanceDate').html(`
        <i class="ti ti-calendar me-1"></i>
        ${esc(row.date || 'Not Available')}
    `);

                const status = (row.status || '').toLowerCase();
                const isAbsent = status.includes('absent');
                const isCheckInDone = row.checkIn && row.checkIn !== '-';
                const isCheckOutDone = row.checkOut && row.checkOut !== '-';

                function previewMapLink(lat, lng) {
                    if (lat == null || lng == null || lat === '' || lng === '') {
                        return `<span style="font-size:12px;color:#94a3b8;">Not Available</span>`;
                    }

                    return `
            <a href="https://www.google.com/maps?q=${encodeURIComponent(lat + ',' + lng)}"
               target="_blank"
               rel="noopener noreferrer"
               style="font-size:12px;color:#2563eb;font-weight:600;text-decoration:none;">
                <i class="ti ti-map-pin me-1"></i>
                View on Google Maps
            </a>
        `;
                }

                function previewPhoto(photo, title) {
                    if (!photo) {
                        return `
                <div class="text-muted" style="font-size:12px;">
                    Not Available
                </div>
            `;
                    }

                    return `
            <img src="${esc(photo)}"
                 alt="${title} Photo"
                 style="width:100%;max-width:180px;height:120px;
                        object-fit:cover;border-radius:7px;">
        `;
                }

                // Reusable identical layout for Check In and Check Out
                function previewDetails(title, time, loginType, location, lat, lng, photo, completed) {

                    const headingColor = title === 'Check In' ? '#15803d' : '#2563eb';

                    let recordStatus = isAbsent ?
                        'Absent' :
                        completed ?
                        'Completed' :
                        'Not Completed';

                    let statusColor = isAbsent ? '#dc2626' : completed ? '#15803d' : '#64748b';

                    return `
            <div style="padding:12px;background:#f8fafc;
                        border:1px solid #e2e8f0;border-radius:7px;">

                <div style="color:${headingColor};
                            font-weight:600;margin-bottom:12px;">
                    <i class="ti ti-circle-check me-1"></i>
                    ${title} Details
                </div>

                <div style="font-size:12px;color:#64748b;margin-bottom:5px;">
                    Attendance Date
                </div>
                <div style="font-weight:600;margin-bottom:12px;">
                    ${esc(row.date || 'Not Available')}
                </div>

                <div style="font-size:12px;color:#64748b;margin-bottom:5px;">
                    ${title} Time
                </div>
                <div style="font-weight:600;margin-bottom:12px;">
                    ${esc(completed ? time : 'Not Available')}
                </div>

                <div style="font-size:12px;color:#64748b;margin-bottom:5px;">
                    ${title} Type
                </div>
                <div style="font-weight:600;margin-bottom:12px;">
                    ${esc(completed ? (loginType || 'Not Available') : 'Not Available')}
                </div>

                <div style="font-size:12px;color:#64748b;margin-bottom:5px;">
                    ${title} Location
                </div>
                <div style="font-size:12px;margin-bottom:8px;">
                    ${esc(completed ? (location || 'Not Available') : 'Not Available')}
                </div>

                <div class="mb-3">
                    ${completed
                        ? previewMapLink(lat, lng)
                        : '<span style="font-size:12px;color:#94a3b8;">Not Available</span>'
                    }
                </div>

                <div style="font-size:12px;color:#64748b;margin-bottom:7px;">
                    ${title} Photo
                </div>

                ${previewPhoto(completed ? photo : null, title)}

                <div style="margin-top:12px;">
                    <span style="display:inline-block;padding:5px 9px;
                                 border-radius:5px;font-size:11px;
                                 font-weight:700;color:${statusColor};
                                 background:${isAbsent ? '#fef2f2' : completed ? '#f0fdf4' : '#f1f5f9'};">
                        ${recordStatus}
                    </span>
                </div>

            </div>
        `;
                }

                // Left panel: Check In
                $('#selfCaptureStageIn').html(
                    previewDetails(
                        'Check In',
                        row.checkIn,
                        row.loginTypeIn,
                        row.checkInLocation,
                        row.checkInLat,
                        row.checkInLng,
                        row.checkInPhoto,
                        !!isCheckInDone
                    )
                );

                // Right panel: Check Out - same exact layout
                $('#selfCaptureStageOut').html(
                    previewDetails(
                        'Check Out',
                        row.checkOut,
                        row.loginTypeOut,
                        row.checkOutLocation,
                        row.checkOutLat,
                        row.checkOutLng,
                        row.checkOutPhoto,
                        !!isCheckOutDone
                    )
                );

                $('#selfModalError').addClass('d-none');

                $('#selfAttModal').modal('show');
            });


            function openCapture(t) {
                type = t;

                resetModal();
                modalOpen = true;
                $('.in-panel, .out-panel').show();

                $('#selfAttTitle').text(t === 'checkIn' ? 'Check In' : 'Check Out');

                $('#modalAttendanceDate').html(`
                    <i class="ti ti-calendar me-1"></i>
                    {{ today()->format('d-m-Y') }}
                `);

                // Reset both stages
                // Preserve the live file input and its change handler across modal openings.
                $('#selfCaptureBox').appendTo('#selfAttModal .modal-body').hide();
                $('#selfCaptureStageIn').empty();
                $('#selfCaptureStageOut').empty();

                if (t === 'checkIn') {

                    // Check In: Camera on left side
                    $('#selfCaptureBox')
                        .appendTo('#selfCaptureStageIn')
                        .show();

                    $('.out-panel').hide();

                } else {

                    // Check Out: Show saved Check In details on left
                    const row = todayAttendanceRow;

                    if (row) {
                        const photo = row.checkInPhoto ?
                            `<img src="${esc(row.checkInPhoto)}"
                        style="width:100%;max-width:180px;height:120px;object-fit:cover;border-radius:7px;">` :
                            '<div class="text-muted">No Check In photo available</div>';

                        $('#selfCaptureStageIn').html(`
                <div style="padding:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:7px;">

                    <div style="color:#15803d;font-weight:600;margin-bottom:12px;">
                        <i class="ti ti-circle-check me-1"></i>
                        Check In Completed
                    </div>

                    <div style="font-size:12px;color:#64748b;margin-bottom:5px;">
                        Check In Time
                    </div>
                    <div style="font-weight:600;margin-bottom:12px;">
                        ${esc(row.checkIn || '-')}
                    </div>

                    <div style="font-size:12px;color:#64748b;margin-bottom:5px;">
                        Check In Location
                    </div>
                    <div style="font-size:12px;margin-bottom:8px;">
                            ${esc(row.checkInLocation || '-')}
                        </div>

                        ${
                            row.checkInLat != null && row.checkInLng != null
                                ? `
                                                                                <a href="https://www.google.com/maps?q=${encodeURIComponent(
                                                                                    row.checkInLat + ',' + row.checkInLng
                                                                                )}"
                                                                                   target="_blank"
                                                                                   rel="noopener noreferrer"
                                                                                   style="display:inline-block;font-size:12px;color:#2563eb;font-weight:600;text-decoration:none;">
                                                                                    <i class="ti ti-map-pin me-1"></i>
                                                                                    View on Google Maps
                                                                                </a>
                                                                            `
                            : '<span style="font-size:12px;color:#94a3b8;">Map location unavailable</span>'
                    }

                    <div style="font-size:12px;color:#64748b;margin-bottom:7px;">
                        Check In Photo
                    </div>
                    ${photo}

                    </div>
                    `);
                    } else {
                        $('#selfCaptureStageIn').html(`
                        <div class="att-capture-placeholder">
                            Check In details not found.
                        </div>
                    `);
                    }

                    // Check Out: Camera on right side
                    $('#selfCaptureBox')
                        .appendTo('#selfCaptureStageOut')
                        .show();
                }

                $('#selfAttModal').modal('show');

                if (isMobile) {
                    $('#selfRetake').text('Take Photo').show();
                    if (!navigator.userAgent.includes('EVAutoBookAndroid')) $('#selfPhoto').val('')[0].click();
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

                if (isMobile) {
                    $('#selfPhoto').val('')[0].click();
                } else {
                    startCamera();
                }
            });

            function locate(current) {
                $('#captureGeo').text('Getting location...');
                const useNative = navigator.userAgent.includes('EVAutoBookAndroid/1.1') && window.Capacitor?.nativePromise;
                if (!useNative && !navigator.geolocation) return modalError('Location is not supported on this device.');
                let best = null,
                    done = false,
                    watch, timer;

                const finish = failMsg => {
                    if (done) return;
                    done = true;
                    clearTimeout(timer);
                    if (watch != null) navigator.geolocation.clearWatch(watch);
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

                if (useNative) {
                    window.Capacitor.nativePromise('AttendanceLocation', 'locate', {}).then(coords => {
                        best = coords;
                        finish();
                    }, err => finish(err.message || 'Location unavailable. Please retry.'));
                    return;
                }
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

            $('#selfSave').on('click', async function() {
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
                const action = type;
                const photo = shot;
                let response;
                try {
                    response = await fetch(storeUrl, {
                        method: 'POST',
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: fd
                    });
                } catch {
                    // An interrupted response can still follow a successful commit.
                }

                let saved = response?.status === 204 && !response.redirected;
                let message;
                if (response?.redirected || [401, 419].includes(response?.status)) {
                    message = 'Session expired. Please sign in again.';
                } else if (response?.status === 413) {
                    message = 'Photo is too large. Retake the photo.';
                } else if (!saved) {
                    if (response?.status === 422 || response?.status === 403) {
                        const data = await response.json().catch(() => null);
                        message = data?.errors && Object.values(data.errors)[0]?.[0] || data?.message;
                    }
                    // Verify the signed-in employee's attendance before offering a retry.
                    if (!message || response?.status === 422) {
                        const today = "{{ today()->toDateString() }}";
                        try {
                            const url = new URL(dataUrl, location.href);
                            url.searchParams.set('month', today.slice(0, 7));
                            const check = await fetch(url, {cache: 'no-store', headers: {Accept: 'application/json'}});
                            if (check.ok && !check.redirected) {
                                const row = (await check.json()).data.find(r => r.dateRaw === today);
                                saved = !!row?.[action] && row[action] !== '-';
                                if (!saved && !message) message = 'Attendance not recorded. Please try again.';
                            }
                        } catch {
                            // No confirmation available. Never automatically repeat the POST.
                        }
                    }
                }
                if (saved) {
                    if (photo === shot) $('#selfAttModal').modal('hide');
                    loadAttendance();
                    window.toastr?.success(action === 'checkIn' ? 'Check In recorded.' : 'Check Out recorded.');
                } else if (photo === shot) {
                    $btn.prop('disabled', false).text('Confirm & Save');
                    modalError(message || 'Could not verify attendance. Check your connection and attendance list before retrying.');
                }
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
