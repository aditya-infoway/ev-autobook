@extends('mainbranch.layouts.app')
@section('title', 'Vehicle Ledger')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Vehicle Ledger</div>
                </div>
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="vehicle-ladger-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>

        <div class="card modern-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="ledgerTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Chassis No</th>
                                <th>Customer</th>
                                <th>Location</th>
                                <th class="text-end">Total Amount</th>
                                <th class="text-end">Received Amount</th>
                                <th class="text-end">Pending Amount</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    if ($.fn.DataTable.isDataTable('#ledgerTable')) {
        $('#ledgerTable').DataTable().destroy();
    }

    const inr = n => '₹ ' + Number(n || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });

    const table = $('#ledgerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('main-branch.vehicle-ledger.data') }}" },
        columns: [
            {
                data: null, orderable: false, searchable: false,
                render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
            },
            { data: 'chassisNo', name: 'chassisNo' },
            { data: 'accountName', name: 'accountName' },
            {
                data: 'location', name: 'location',
                render: d => '<span class="badge bg-info">' + d + '</span>'
            },
            {
                data: 'totalAmount', name: 'totalAmount', className: 'text-end',
                render: d => inr(d)
            },
            {
                data: 'receivedAmount', name: 'receivedAmount', className: 'text-end',
                render: d => '<span class="text-success fw-semibold">' + inr(d) + '</span>'
            },
            {
                data: 'pendingAmount', name: 'pendingAmount', className: 'text-end',
                render: d => {
                    const cls = parseFloat(d) > 0 ? 'text-danger' : 'text-success';
                    return '<span class="' + cls + ' fw-semibold">' + inr(d) + '</span>';
                }
            },
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        }
    });

    $('#refreshBtn').on('click', () => table.ajax.reload(null, false));

    // ---------- EXCEL EXPORT (search ke hisaab se) ----------
    $('#exportExcelBtn').on('click', function (e) {
        e.preventDefault();

        const ord = table.order()[0] || [0, 'desc'];

        $.get("{{ route('main-branch.vehicle-ledger.data') }}", {
            draw: 1,
            start: 0,
            length: -1,                      // saara filtered data
            'search[value]': table.search(), // abhi ka search
            'order[0][column]': ord[0],      // abhi ki sorting
            'order[0][dir]': ord[1]
        }, function (res) {

            const rows = res.data || [];
            if (!rows.length) {
                toastr.warning('No data to export');
                return;
            }

            const aoa = [['#', 'Chassis No', 'Customer', 'Location', 'Total Amount', 'Received Amount', 'Pending Amount']];

            let sumTotal = 0, sumReceived = 0, sumPending = 0;

            rows.forEach(function (r, i) {
                aoa.push([
                    i + 1,
                    String(r.chassisNo || ''),
                    r.accountName || '',
                    r.location || '',
                    Number(r.totalAmount) || 0,
                    Number(r.receivedAmount) || 0,
                    Number(r.pendingAmount) || 0
                ]);

                sumTotal    += Number(r.totalAmount) || 0;
                sumReceived += Number(r.receivedAmount) || 0;
                sumPending  += Number(r.pendingAmount) || 0;
            });

            aoa.push(['', '', '', 'TOTAL', sumTotal, sumReceived, sumPending]);

            const ws = XLSX.utils.aoa_to_sheet(aoa);
            ws['!cols'] = [
                { wch: 6 }, { wch: 24 }, { wch: 26 }, { wch: 18 },
                { wch: 16 }, { wch: 18 }, { wch: 16 }
            ];

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Vehicle Ledger');
            XLSX.writeFile(wb, 'Vehicle_Ledger.xlsx');

        }).fail(function () {
            toastr.error('Export failed. Please try again.');
        });
    });
</script>
@endpush