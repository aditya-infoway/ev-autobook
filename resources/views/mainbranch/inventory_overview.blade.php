@extends('mainbranch.layouts.app')
@section('title', 'Inventory Overview')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Inventory Overview</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <input type="text" class="form-control date-range reportdategrange">
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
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
            <!-- Profit -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $hotLead }}</h4>
                                <p>Hot Lead</p>
                            </div>
                            <span class="revenue-icon bg-cyan-transparent text-cyan">
                                <i class="fa-solid fa-fire fs-16"></i>
                            </span>
                        </div>

                    </div>
                </div>
            </div>
            <!-- /Profit -->
            <!-- Invoice -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $warmLead }}</h4>
                                <p>Warm Lead</p>
                            </div> <span class="revenue-icon bg-teal-transparent text-teal"> <i class="fa-solid fa-sun fs-16"></i> </span>
                        </div>
                    </div>
                </div>
            </div> <!-- /Invoice --> <!-- Expenses -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $coldLead }}</h4>
                                <p>Cold Lead</p>
                            </div> <span class="revenue-icon bg-orange-transparent text-orange"> <i class="fa-solid fa-snowflake fs-16"></i> </span>
                        </div>
                    </div>
                </div>
            </div> <!-- /Expenses --> <!-- Returns -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1">{{ $bookedLead }}</h4>
                                <p>Booked Lead</p>
                            </div> <span class="revenue-icon bg-indigo-transparent text-indigo"> <i class="fa-solid fa-circle-check fs-16"></i> </span>
                        </div>
                    </div>
                </div>
            </div> <!-- /Returns -->
        </div>
        
        <div class="row">
            <!-- Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div id="modal-chart" class="chart-set"></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->
            <div class="col-lg-6 col-md-12">
                <div class="workshop-card card border">
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                        <h4 class="mb-0 text-white">Model Analysis</h4>
                        <i class="bi bi-bar-chart-line fs-5 text-primary"></i>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 custom-table">
                                <thead>
                                    <tr>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-bicycle me-1"></i> Model</th>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-info-circle me-1"></i> Inventory</th>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-fire me-1"></i> Transit</th>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-fire me-1"></i> Purchase</th>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-fire me-1"></i> Sale</th>
                                    </tr>
                                </thead>
                                <tbody id="model-analysis-body" style="height: 205px;">
                                    
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td style="background-color: #e7efff !important;">Total</td>
                                        <td style="background-color: #e7efff !important;">0</td>
                                        <td style="background-color: #e7efff !important;">0</td>
                                        <td style="background-color: #e7efff !important;">0</td>
                                        <td style="background-color: #e7efff !important;">0</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dynamicReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Purchase Order</th>
                                <th>Stock</th>
                                <th>Transit</th>
                                <th>Booked</th>
                                <th>Hot</th>
                                <th>Lost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add more rows as needed -->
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

    var start = moment().startOf('month'); // 1st of this month
    var end = moment(); // today

    // set input field text
    function updateDateDisplay(start, end) {
        $('.reportdategrange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
    }

    const fy = getFinancialYearRange();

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
            'This Year': [fy.start, fy.end]
        }
    }, updateDateDisplay);

    updateDateDisplay(start, end);

    loadReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
}

// --------------------------------------------------
// ON APPLY DATE RANGE
// --------------------------------------------------
$('.reportdategrange').on('apply.daterangepicker', function(ev, picker) {
    loadReports(
        picker.startDate.format('YYYY-MM-DD'),
        picker.endDate.format('YYYY-MM-DD')
    );
});

let reportChart = null;

// --------------------------------------------------
// AJAX FUNCTION
// --------------------------------------------------
function loadReports(startDate, endDate) {

    $.ajax({
        url: "{{ route('main-branch.inventory-overview.report-chart') }}",
        type: "GET",
        data: {
            startDate: startDate,
            endDate: endDate
        },
        success: function(res) {

            // ---------------------------------
            // UPDATE CHART
            // ---------------------------------

            var columns = [];

            res.chart.labels.forEach((label, index) => {
                columns.push([label, res.chart.values[index]]);
            });

            var chart = c3.generate({
                bindto: '#modal-chart',
                data: {
                    columns: columns,
                    type: 'pie'
                },
                legend: { show: true },
                padding: { top: 0, bottom: 0 }
            });

            // ---------------------------------
            // MODEL ANALYSIS TABLE
            // ---------------------------------
            let html = "";

            res.modelAnalysis.forEach(row => {
                html += `
                    <tr>
                        <td>${row.modelName}</td>
                        <td>${row.inventory}</td>
                        <td>${row.transit}</td>
                        <td>${row.purchaseCount}</td>
                        <td>${row.sellCount}</td>
                    </tr>
                `;
            });

            $("#model-analysis-body").html(html);

            // FOOTER UPDATE
            $("table tfoot").html(`
                <tr class="fw-bold">
                    <td>Total</td>
                    <td>${res.footer.totalInventory}</td>
                    <td>${res.footer.totalTransit}</td>
                    <td>${res.footer.totalPurchase}</td>
                    <td>${res.footer.totalSell}</td>
                </tr>
            `);
        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });
}

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#dynamicReportTable')) {
        $('#dynamicReportTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#dynamicReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('main-branch.inventory-overview.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "purchaseOrder" },
            { data: "stock" },
            { data: "transit" },
            { data: "booked" },
            { data: "hot" },
            { data: "lost" },
        ],
        order: [[0, 'desc']],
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