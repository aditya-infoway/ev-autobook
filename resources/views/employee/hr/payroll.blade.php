@extends('employee.layouts.app')

@section('title', 'Monthly Payroll')

@section('content')
    <style>
        .payroll-table-wrapper {
            overflow-x: auto;
        }

        .payroll-table {
            width: max-content;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 12px;
        }

        .payroll-table th,
        .payroll-table td {
            border-right: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            padding: 8px 10px;
            text-align: center;
            vertical-align: middle;
            white-space: pre-line;
        }

        .payroll-table th {
            background: #e9ecef;
            color: #212b36;
            font-weight: 600;
        }

        .payroll-table thead th {
            position: sticky;
            top: 0;
            z-index: 3;
            background: #e9ecef !important;
        }

        .payroll-table tbody tr:hover td {
            background-color: #f8f9fa;
        }

        .payroll-table tr> :first-child {
            border-left: 1px solid #e5e7eb;
        }

        .payroll-table .fix-1 {
            position: sticky !important;
            left: 0 !important;
            min-width: 110px;
            width: 110px;
            z-index: 5;
            background: #fff !important;
            box-sizing: border-box;
        }

        .payroll-table td.fix-1,
        .payroll-table th.fix-1 {
            position: sticky !important;
            left: 0 !important;
        }

        .payroll-table thead .fix-1 {
            z-index: 7;
            background: #e9ecef !important;
        }

        .payroll-table .fix-2 {
            position: sticky !important;
            left: 110px !important;
            min-width: 180px;
            width: 180px;
            z-index: 4;
            background: #fff !important;
            box-sizing: border-box;
        }

        .payroll-table .fix-3 {
            position: sticky !important;
            left: 290px !important;
            min-width: 150px;
            width: 150px;
            z-index: 3;
            background: #fff !important;
            box-sizing: border-box;
        }


        .payroll-table thead .fix-1,
        .payroll-table thead .fix-2,
        .payroll-table thead .fix-3 {
            z-index: 6;
            background: #e9ecef !important;
        }

        .payroll-table tbody .fix-1,
        .payroll-table tbody .fix-2,
        .payroll-table tbody .fix-3 {
            background: #fff !important;
        }

        .payroll-table tbody tr:hover .fix-1,
        .payroll-table tbody tr:hover .fix-2,
        .payroll-table tbody tr:hover .fix-3 {
            background: #f8f9fa !important;
        }

        /* Soft status colors */
        .cell-present {
            background-color: #e8f5e9 !important;
        }

        .cell-late {
            background-color: #fff9c4 !important;
        }

        .cell-half {
            background-color: #ffe0b2 !important;
        }

        .cell-ot {
            background-color: #e1f5fe !important;
        }

        .cell-auto {
            background-color: #eceff1 !important;
        }

        .cell-absent {
            background-color: #ffebee !important;
        }

        .cell-leave {
            background-color: #e3f2fd !important;
        }

        .cell-final {
            background-color: #e8f5e9 !important;
            font-weight: 600;
        }

        #payrollTable_filter {
            text-align: left;
        }

        #payrollTable_filter label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #payrollTable_filter input {
            margin-left: 0;
        }

        /* Mobile cards */
        .payroll-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
            padding: 14px 16px;
            margin-bottom: 12px;
        }

        .payroll-card .emp-name {
            font-weight: 600;
            font-size: 15px;
            color: #212b36;
        }

        .payroll-card .emp-meta {
            font-size: 12px;
            color: #6c757d;
        }

        .payroll-stat {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 8px 6px;
            text-align: center;
        }

        .payroll-stat .label {
            font-size: 10px;
            color: #6c757d;
            text-transform: uppercase;
        }

        .payroll-stat .value {
            font-size: 14px;
            font-weight: 600;
            color: #212b36;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 3px;
            display: inline-block;
            margin-right: 4px;
            vertical-align: middle;
        }

        .payroll-footer-host .footer-left,
        .payroll-footer-host .footer-right {
            display: flex;
            align-items: center;
        }

        .payroll-footer-host .dataTables_length label {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            margin-bottom: 0;
        }

        .payroll-footer-host {
            border-top: 1px solid #e5e7eb;
            background: #fff;
        }

        .payroll-footer-host .row {
            margin: 0;
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">

            {{-- Page Header --}}
            <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1">Monthly Payroll</h4>
                    <h6 class="text-muted mb-0">View and export monthly employee payroll</h6>
                </div>
            </div>

            {{-- Month + Export --}}
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('employee.hr.payroll.index') }}" method="GET">
                        <div class="row align-items-end g-2">
                            <div class="col-6 col-md-2">
                                <label for="month" class="form-label">Select Month</label>
                                <select name="month" id="month" class="form-select select2" required
                                    onchange="this.form.submit()">
                                    @for ($i = 0; $i < 12; $i++)
                                        @php
                                            $m = today()->copy()->startOfMonth()->subMonths($i);
                                        @endphp
                                        <option value="{{ $m->format('Y-m') }}"
                                            {{ request('month', today()->format('Y-m')) == $m->format('Y-m') ? 'selected' : '' }}>
                                            {{ $m->format('M Y') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary"
                                    formaction="{{ route('employee.hr.payroll.export') }}">
                                    <i class="ti ti-file-spreadsheet"></i>
                                    Export Excel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if (!empty($table) && count($table) > 0)
                @php
                    $headerRow = $table[0];
                    $secondHeaderByColumn = collect($table[1] ?? [])->keyBy('column');

                    // Merge weekday into date headers (col >= 4)
                    $mergedHeaders = [];
                    foreach ($headerRow as $headerCell) {
                        $column = $headerCell['column'] ?? 0;

                        if (($headerCell['rowspan'] ?? 1) == 1 && $column >= 4) {
                            $weekdayCell = $secondHeaderByColumn->get($column);
                            if ($weekdayCell && !empty($weekdayCell['value'])) {
                                $headerCell['value'] = trim($headerCell['value'] ?? '') . "\n" . $weekdayCell['value'];
                            }
                        }

                        $mergedHeaders[$column] = $headerCell;
                    }

                    // Determine all columns present in the first data row (skip 2 header rows)
                    $firstDataRow = $table[2] ?? [];
                    $allColumns = [];
                    foreach ($firstDataRow as $cell) {
                        $allColumns[] = $cell['column'] ?? 0;
                    }
                    sort($allColumns);

                    // Build a clean 1-to-1 header row matching body columns
                    $cleanHeaderRow = [];
                    foreach ($allColumns as $col) {
                        if ($col == 1) {
                            $cleanHeaderRow[] = ['column' => 1, 'value' => 'Employee Code'];
                        } elseif ($col == 2) {
                            $cleanHeaderRow[] = ['column' => 2, 'value' => 'Employee Name'];
                        } elseif ($col == 3) {
                            $cleanHeaderRow[] = ['column' => 3, 'value' => 'Designation'];
                        } else {
                            $h = $mergedHeaders[$col] ?? ['column' => $col, 'value' => ''];
                            $cleanHeaderRow[] = ['column' => $col, 'value' => $h['value'] ?? ''];
                        }
                    }
                    $headerRow = $cleanHeaderRow;

                    // Map Excel RGB → soft CSS class
                    $colorClass = function ($hex) {
                        if (!$hex) {
                            return '';
                        }
                        $hex = strtoupper($hex);
                        return match (true) {
                            in_array($hex, ['92D050', '00B050']) => 'cell-present',
                            $hex === 'FFFF00' => 'cell-late',
                            $hex === 'FFC000' => 'cell-half',
                            $hex === '00B0F0' => 'cell-ot',
                            $hex === 'BFBFBF' => 'cell-auto',
                            $hex === 'FF0000' => 'cell-absent',
                            $hex === 'DDEBF7' => 'cell-leave',
                            default => '',
                        };
                    };

                    // Data rows only (skip 2 header rows; last row is totals)
                    $dataRows = array_slice($table, 2);
                    $hasTotals = count($dataRows) > 0;
                    $totalRow = $hasTotals ? array_pop($dataRows) : null;
                @endphp

                {{-- Legend --}}
                <div class="card mb-3">
                    <div class="card-body py-2 px-3">
                        <div class="d-flex flex-wrap gap-3 small text-muted align-items-center">
                            <span><span class="legend-dot"
                                    style="background:#e8f5e9;border:1px solid #c8e6c9;"></span>Present</span>
                            <span><span class="legend-dot"
                                    style="background:#fff9c4;border:1px solid #fff59d;"></span>Late</span>
                            <span><span class="legend-dot" style="background:#ffe0b2;border:1px solid #ffcc80;"></span>Half
                                Day</span>
                            <span><span class="legend-dot"
                                    style="background:#e1f5fe;border:1px solid #81d4fa;"></span>OT</span>
                            <span><span class="legend-dot" style="background:#e3f2fd;border:1px solid #90caf9;"></span>Leave
                                / Holiday</span>
                            <span><span class="legend-dot"
                                    style="background:#ffebee;border:1px solid #ef9a9a;"></span>Absent / UL</span>
                            <span><span class="legend-dot" style="background:#eceff1;border:1px solid #cfd8dc;"></span>Auto
                                Out</span>
                        </div>
                    </div>
                </div>

                {{-- ========== DESKTOP TABLE ========== --}}
                <div class="card d-none d-lg-block" id="listViewSection">
                    <div class="card-body p-0">
                        {{-- <div class="table-responsive payroll-table-wrapper"> --}}
                        <div class="payroll-table-wrapper" style="overflow-x: auto;">
                            <table class="table datatable table-bordered payroll-table" id="payrollTable">
                                <thead class="thead-light">
                                    <tr>
                                        @foreach ($headerRow as $loopIndex => $cell)
                                            <th @if (!empty($cell['colspan']) && $cell['colspan'] > 1) colspan="{{ $cell['colspan'] }}" @endif
                                                class="@if ($loopIndex == 0) fix-1 @elseif (($cell['column'] ?? 0) == 2) fix-2 @elseif (($cell['column'] ?? 0) == 3) fix-3 @endif">
                                                {{ $cell['value'] ?? '' }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dataRows as $row)
                                        <tr>
                                            @foreach ($row as $cellIndex => $cell)
                                                @php
                                                    $cls = $colorClass($cell['color'] ?? null);
                                                    $col = $cell['column'] ?? 0;
                                                    // Soft highlight Net / Final if green in Excel
                                                    if (
                                                        in_array(strtoupper($cell['color'] ?? ''), [
                                                            '92D050',
                                                            '00B050',
                                                        ]) &&
                                                        $col > 3
                                                    ) {
                                                        $cls = 'cell-final';
                                                    }
                                                @endphp
                                                <td
                                                    class="@if ($loop->first) fix-1 @elseif ($col == 2) fix-2 @elseif ($col == 3) fix-3 @endif {{ $cls }}">
                                                    {{ $cell['value'] ?? '' }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach

                                    @if ($totalRow)
                                        <tr class="fw-semibold">
                                            @foreach ($totalRow as $cellIndex => $cell)
                                                @php $col = $cell['column'] ?? 0; @endphp
                                                <td
                                                    class="@if ($cellIndex == 0) fix-1 @elseif ($col == 2) fix-2 @elseif ($col == 3) fix-3 @endif">
                                                    {{ $cell['value'] ?? '' }}</td>
                                            @endforeach
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- ========== MOBILE CARDS ========== --}}
                <div class="d-lg-none" id="mobilePayrollCards">
                    @foreach ($dataRows as $row)
                        @php
                            $byCol = collect($row)->keyBy('column');
                            $code = $byCol->get(1)['value'] ?? '-';
                            $name = $byCol->get(2)['value'] ?? '-';
                            $desig = $byCol->get(3)['value'] ?? '-';

                            // Summary columns: last 15 columns pattern from controller
                            // Safer: take last cells by position
                            $cells = array_values($row);
                            $n = count($cells);

                            // Offsets from end (Final is last)
                            $final = $cells[$n - 1]['value'] ?? '-';
                            $incentive = $cells[$n - 2]['value'] ?? '-';
                            $advance = $cells[$n - 3]['value'] ?? '-';
                            $net = $cells[$n - 4]['value'] ?? '-';
                            $otAmt = $cells[$n - 5]['value'] ?? '-';
                            $otDays = $cells[$n - 6]['value'] ?? '-';
                            $lateAmt = $cells[$n - 7]['value'] ?? '-';
                            $late = $cells[$n - 8]['value'] ?? '-';
                            $halfAmt = $cells[$n - 9]['value'] ?? '-';
                            $half = $cells[$n - 10]['value'] ?? '-';
                            $presentAmt = $cells[$n - 11]['value'] ?? '-';
                            $present = $cells[$n - 12]['value'] ?? '-';
                        @endphp

                        <div class="payroll-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="emp-name">{{ $name }}</div>
                                    <div class="emp-meta">{{ $code }} · {{ $desig }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted">Final</div>
                                    <div class="fw-bold text-success">{{ $final }}</div>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="payroll-stat">
                                        <div class="label">Present</div>
                                        <div class="value">{{ $present }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payroll-stat">
                                        <div class="label">Half</div>
                                        <div class="value">{{ $half }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payroll-stat">
                                        <div class="label">Late</div>
                                        <div class="value">{{ $late }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payroll-stat">
                                        <div class="label">OT Days</div>
                                        <div class="value">{{ $otDays }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payroll-stat">
                                        <div class="label">Net</div>
                                        <div class="value">{{ $net }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payroll-stat">
                                        <div class="label">Advance</div>
                                        <div class="value">{{ $advance }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if (empty($dataRows))
                        <div class="text-center p-4 text-muted">No payroll records for this month.</div>
                    @endif
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center p-4">
                        <p class="text-muted mb-0">No payroll records found for this month.</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            if ($('#payrollTable').length) {
                if ($.fn.DataTable.isDataTable('#payrollTable')) {
                    $('#payrollTable').DataTable().destroy();
                }

                var payrollTable = $('#payrollTable').DataTable({
                    processing: false,
                    serverSide: false,
                    ordering: false,
                    searching: true,
                    pageLength: 15,
                    lengthMenu: [15, 30, 50, 70, 100],
                    scrollX: false, // we use own wrapper + sticky
                    dom: '<"row align-items-center p-3"<"col-md-6"f><"col-md-6 text-md-end"i>>' +
                        'rt' +
                        '<"payroll-footer-row d-flex justify-content-between align-items-center p-3"<"footer-left"l><"footer-right"p>>',
                    language: {
                        search: '',
                        searchPlaceholder: 'Search employee...',
                        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                        lengthMenu: 'Row Per Page _MENU_',
                        paginate: {
                            next: '<i class="ti ti-chevron-right"></i>',
                            previous: '<i class="ti ti-chevron-left"></i>'
                        }
                    },
                    drawCallback: function() {
                        if (typeof feather !== 'undefined') feather.replace();

                        // Move footer (Row Per Page + Pagination) outside the horizontal scroll wrapper
                        var $cardBody = $('#payrollTable').closest('.card-body');
                        var $wrapper = $cardBody.find('.payroll-table-wrapper');
                        var $footerRow = $cardBody.find('.payroll-footer-row');

                        if ($footerRow.length && $wrapper.length) {
                            var $host = $cardBody.find('.payroll-footer-host');
                            if (!$host.length) {
                                $host = $('<div class="payroll-footer-host"></div>');
                                $wrapper.after($host);
                            }
                            $footerRow.appendTo($host);
                        }
                    }
                });
            }
        });
    </script>
@endpush
