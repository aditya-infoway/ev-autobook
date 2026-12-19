@extends('mainbranch.layouts.app')
@section('title', 'Booking Balance')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2 me-2">Booking Balance</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <!-- <input type="text" class="form-control date-range reportdategrange" placeholder="Date select"> -->
                <input type="text" class="form-control date-range reportdategrange">
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="booking-balance-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>

        </div>
        <div class="row">
            <div class="col-xl-4 col-sm-6 col-12 d-flex">
                <div class="card bg-secondary sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center"> <span
                            class="sale-icon bg-white text-secondary"> <i class="fa-solid fa-indian-rupee-sign"></i> </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Invoice Amount</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">{{ \App\Http\Controllers\Controller::indian($totalAmount) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6 col-12 d-flex">
                <div class="card bg-primary sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center"> <span
                            class="sale-icon bg-white text-primary"> <i class="fa-solid fa-indian-rupee-sign"></i> </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Pending Amount</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">{{ \App\Http\Controllers\Controller::indian($pendingAmount) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6 col-12 d-flex">
                <div class="card bg-teal sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center"> <span
                            class="sale-icon bg-white text-teal"> <i class="fa-solid fa-indian-rupee-sign"></i> </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Received Amount</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">{{ \App\Http\Controllers\Controller::indian($totalPaid) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product List -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="todayFllowupTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Lead Date</th>
                                <th>Lead Id</th>
                                <th>Customer Name</th>
                                <th>Contact</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Age Lead</th>
                                <th>Invoice Amount</th>
                                <th>Received Amount</th>
                                <th>Pending Amount</th>
                                <th>Suggest Chassis No</th>
                                <th>Payment History</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- /Product List -->
    </div>
</div>
@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // --------------------------------------------------
    // DATE RANGE PICKER
    // --------------------------------------------------
    if ($('.reportdategrange').length > 0) {

            // set input field text
            function updateDateDisplay(start, end) {
                $('.reportdategrange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
            }

            const fy = getFinancialYearRange();

            const prevFyStart = moment(fy.start).subtract(1, 'year');
            const prevFyEnd   = moment(fy.end).subtract(1, 'year');

            var start = moment(fy.start)
            var end = moment(fy.end)

            $('.reportdategrange').daterangepicker({
                startDate: start,
                endDate: end,
                locale: { format: 'DD-MM-YYYY' },
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1,'days'), moment().subtract(1,'days')],
                    'Last 7 Days': [moment().subtract(6,'days'), moment()],
                    'Last 30 Days': [moment().subtract(29,'days'), moment()],
                    'This Month': [moment().startOf('month'), moment()],
                    'Last Month': [
                        moment().subtract(1,'month').startOf('month'),
                        moment().subtract(1,'month').endOf('month')
                    ],
                    'Current Year': [fy.start, fy.end],
                    'Previous Year': [prevFyStart, prevFyEnd]
                }
            }, updateDateDisplay);

            updateDateDisplay(start, end);

            // loadReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
        }

    // --------------------------------------------------
    // ON APPLY DATE RANGE
    // --------------------------------------------------
    $('.reportdategrange').on('apply.daterangepicker', function(ev, picker) {
        // loadReports(
        //     picker.startDate.format('YYYY-MM-DD'),
        //     picker.endDate.format('YYYY-MM-DD'),
        //     activeStatus
        // );

        table.ajax.reload();
    });


     // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#todayFllowupTable')) {
        $('#todayFllowupTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
     const table = $('#todayFllowupTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.booking-balance.data') }}",
            data: function (d) {
                const drp = $('.reportdategrange').data('daterangepicker');

                d.startDate = drp.startDate.format('YYYY-MM-DD');
                d.endDate   = drp.endDate.format('YYYY-MM-DD');
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "date" },
            { data: "quotationNo" },
            { data: "accountName" },
            { data: "mobileNo" },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "dayCount" },
            { data: 'baseAmount', name: 'baseAmount', className:'text-right', render: d => `<span class="badge bg-secondary">${d}</span>` },
            { data: 'receivedAmount', name: 'receivedAmount', className:'text-right', render: d => `<span class="badge bg-teal">${d}</span>` },
            { data: 'pendingAmount', name: 'pendingAmount', className:'text-right', render: d => `<span class="badge bg-primary">${d}</span>` },
            {
                data: 'suggestChassisNo',
                name: 'suggestChassisNo',
                className: 'text-center',
                render: function (d) {
                    if (d && d !== "") {
                        // Value exists → warning badge
                        return `<span class="badge bg-warning">${d}</span>`;
                    } else {
                        // No value → no badge
                        return '';
                    }
                }
            },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    return `
                    <div class="edit-delete-action">
                        <a class="p-2 me-2" href="/main-branch/booking-balance/payment-history/${row.encrypted_id}">
                            <i data-feather="eye" class="feather-eye"></i>
                        </a>
                    </div>`;
                }
            },
        ],
        order: [[0, 'asc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });


</script>
@endpush