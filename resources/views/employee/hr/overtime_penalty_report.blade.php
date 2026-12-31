@extends('employee.layouts.app')

@section('title', 'Overtime & Penalties Report')

@section('content')
    <style>
        .op-wrapper { overflow-x: auto; }
        .op-table { width: 100%; min-width: 760px; border-collapse: collapse; margin: 0 !important; }
        .op-table th, .op-table td { padding: 12px 16px; border-bottom: 1px solid #dee2e6; vertical-align: middle; }
        .op-table th { font-weight: 500; color: #212b36; }
        .op-table .emp { background: #f4f9ff; }
        .op-table .ot-head { background: #d6e6ff !important; text-align: center; }
        .op-table td.ot { background: #f4f9ff; text-align: center; }
        .op-table .pen-head { background: #ffecef !important; text-align: center; border-left: 8px solid #fff; }
        .op-table td.pen { background: #fff6f7; text-align: center; border-left: 8px solid #fff; }
        .op-table tbody td.emp { background: #fff; }

        .op-link {
            background: none; border: 0; padding: 0; color: #212b36; text-align: left;
            text-decoration: underline dotted; text-underline-offset: 4px;
        }
        .op-link:hover { color: #0d6efd; }
        .op-sub { font-size: 12px; color: #6c757d; }

        /* Same fixed width for both panels, whatever the data is */
        #otCanvas.offcanvas,
        #penCanvas.offcanvas {
            width: 720px !important;
            min-width: 720px !important;
            max-width: 720px !important;
        }

        @media (max-width: 767px) {
            #otCanvas.offcanvas,
            #penCanvas.offcanvas {
                width: 100vw !important;
                min-width: 100vw !important;
                max-width: 100vw !important;
            }
        }

        .op-detail { width: 100%; table-layout: fixed; word-wrap: break-word; border: 1px solid #dee2e6; border-collapse: collapse; }
        .op-detail th, .op-detail td { padding: 12px 14px; border-bottom: 1px solid #dee2e6; }
        .op-detail th { font-weight: 500; }
        .op-detail.is-ot th { background: #d6e6ff; }
        .op-detail.is-pen th { background: #ffecef; }
        .op-detail.is-pen { min-width: 600px; }
        .op-detail th,
        .op-detail th .op-sort { color: #212b36 !important; }
        .op-detail th .op-sort,
        .op-detail th .op-sort:hover,
        .op-detail th .op-sort:focus {
            background: transparent !important;
            border: 0;
            box-shadow: none;
            padding: 0;
            font-weight: 500;
        }

                /* Header par black border */
        #opTable {
            border-collapse: collapse !important;
        }

        #opTable thead th {
            border: 1px solid #000 !important;
        }
    </style>

    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <div class="page-header">
                <h4 class="fw-bold mb-0">Overtime &amp; Penalties Report</h4>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('employee.hr.overtime.penalty.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-8 col-md-2">
                                <label for="month" class="form-label">Select Month</label>
                                <select name="month" id="month" class="form-select select2"
                                    onchange="this.form.submit()">
                                    @for ($i = 0; $i < 12; $i++)
                                        @php $m = today()->startOfMonth()->subMonths($i); @endphp
                                        <option value="{{ $m->format('Y-m') }}" @selected($month === $m->format('Y-m'))>
                                            {{ $m->format('M Y') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="op-wrapper">
                    <table class="op-table" id="opTable">
                        <thead>
                            <tr>
                                <th rowspan="2" class="emp">Employee</th>
                                <th rowspan="2" class="emp">Roles</th>
                                <th colspan="2" class="ot-head">Overtime</th>
                                <th class="pen-head">Penalties</th>
                            </tr>
                            <tr>
                                <th class="ot-head">Hours</th>
                                <th class="ot-head">Pay</th>
                                <th class="pen-head">Late Coming</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                @php
                                    $hours = intdiv($row['minutes'], 60) . 'h ' . str_pad($row['minutes'] % 60, 2, '0', STR_PAD_LEFT) . 'm';
                                @endphp
                                <tr>
                                    <td class="emp" data-order="{{ $row['name'] }}">
                                        <div>{{ $row['name'] }}</div>
                                        <div class="op-sub">{{ $row['code'] }}</div>
                                    </td>
                                    <td class="emp">
                                        <div>{{ $row['designation'] }}</div>
                                        <div class="op-sub">{{ $row['department'] }}</div>
                                    </td>
                                    <td class="ot" data-order="{{ $row['minutes'] }}">
                                        @if ($row['minutes'] > 0)
                                            <button type="button" class="op-link" data-bs-toggle="offcanvas"
                                                data-bs-target="#otCanvas" data-key="{{ $row['key'] }}">{{ $hours }}</button>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="ot" data-order="{{ $row['overtimePay'] }}">
                                        @if ($row['overtimePay'] > 0)
                                            <button type="button" class="op-link" data-bs-toggle="offcanvas"
                                                data-bs-target="#otCanvas" data-key="{{ $row['key'] }}">₹ {{ number_format($row['overtimePay'], 2) }}</button>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="pen" data-order="{{ $row['penalty'] }}">
                                        @if ($row['penalty'] > 0)
                                            <button type="button" class="op-link" data-bs-toggle="offcanvas"
                                                data-bs-target="#penCanvas" data-key="{{ $row['key'] }}">₹ {{ number_format($row['penalty'], 2) }}</button>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Overtime details --}}
    <div class="offcanvas offcanvas-end op-canvas" tabindex="-1" id="otCanvas">
        <div class="offcanvas-header align-items-start">
            <div>
                <h5 class="offcanvas-title op-name"></h5>
                <div class="op-sub op-meta"></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <h6 class="fw-semibold mb-3">Overtime</h6>
            <table class="op-detail is-ot">
                <thead>
                    <tr>
                        <th><button type="button" class="op-sort" data-field="sort">Date ↕</button></th>
                        <th><button type="button" class="op-sort" data-field="minutes">Overtime ↕</button></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Penalty details --}}
    <div class="offcanvas offcanvas-end op-canvas" tabindex="-1" id="penCanvas">
        <div class="offcanvas-header align-items-start">
            <div>
                <h5 class="offcanvas-title op-name"></h5>
                <div class="op-sub op-meta"></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <h6 class="fw-semibold mb-3">Penalties</h6>
            <div class="table-responsive">
                <table class="op-detail is-pen">
                    <colgroup>
                        <col style="width: 21%">
                        <col style="width: 27%">
                        <col style="width: 18%">
                        <col style="width: 34%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th><button type="button" class="op-sort" data-field="sort">Date ↕</button></th>
                            <th>Type</th>
                            <th><button type="button" class="op-sort" data-field="amount">Amount ↕</button></th>
                            <th>Penalty Remark</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const details = @json($details);

            $('#opTable').DataTable({
                order: [],
                pageLength: 15,
                lengthMenu: [15, 30, 50, 100],
                dom: '<"p-3"f>rt<"d-flex justify-content-between align-items-center p-3"lp>',
                language: {
                    search: '',
                    searchPlaceholder: 'Search employee...',
                    emptyTable: 'No overtime or penalties in this month.',
                    lengthMenu: 'Row Per Page _MENU_',
                    paginate: {
                        next: '<i class="ti ti-chevron-right"></i>',
                        previous: '<i class="ti ti-chevron-left"></i>'
                    }
                }
            });

            const money = v => '₹ ' + Number(v).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            const hours = m => Math.floor(m / 60) + 'h ' + String(m % 60).padStart(2, '0') + 'm';

            const cell = (main, sub) => {
                const td = $('<td>').append($('<div>').text(main));
                if (sub) td.append($('<div class="op-sub">').text(sub));
                return td;
            };

            function render($canvas) {
                const isOt = $canvas.attr('id') === 'otCanvas';
                const list = details[$canvas.data('key')][isOt ? 'overtime' : 'penalties'];
                const $body = $canvas.find('tbody').empty();

                list.forEach(item => {
                    const $tr = $('<tr>').append(cell(item.date, item.day));

                    if (isOt) {
                        $tr.append(cell(hours(item.minutes), money(item.amount)));
                    } else {
                        $tr.append(cell(item.type), cell(money(item.amount)), cell(item.remark));
                    }

                    $body.append($tr);
                });

                if (!list.length) {
                    $body.append($('<tr>').append(
                        $('<td class="text-center text-muted">').attr('colspan', isOt ? 2 : 4).text('No records.')
                    ));
                }
            }

            $('#otCanvas, #penCanvas').on('show.bs.offcanvas', function(e) {
                const key = $(e.relatedTarget).data('key');
                const $canvas = $(this).data('key', key);

                $canvas.find('.op-name').text(details[key].name);
                $canvas.find('.op-meta').text(details[key].meta);
                render($canvas);
            });

            $('.op-sort').on('click', function() {
                const $canvas = $(this).closest('.offcanvas');
                const field = $(this).data('field');
                const type = $canvas.attr('id') === 'otCanvas' ? 'overtime' : 'penalties';
                const dir = $(this).data('dir') === 1 ? -1 : 1;
                $(this).data('dir', dir);

                details[$canvas.data('key')][type].sort((a, b) => (a[field] > b[field] ? 1 : a[field] < b[field] ? -1 : 0) * dir);
                render($canvas);
            });
        });
    </script>
@endpush