@extends('employee.layouts.app')

@section('title','Dashboard')

@section('content')
<style>
    .custom-table thead,
    .custom-table tfoot {
        display: table;
        width: 100%;
        table-layout: fixed;
    }

    .custom-table tbody.tbody-scroll {
        display: block;
        height: 205px;
        /* ✅ FIXED HEIGHT */
        overflow-y: auto;
        /* ✅ SCROLL ENABLE */
        width: 100%;
    }

    .custom-table tbody.tbody-scroll tr {
        display: table;
        width: 100%;
        table-layout: fixed;
    }
    .dashboar-header{
        background-color: #003399;
        color: white !important;
        border-radius: 6px;
        height: 85px;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2 dashboar-header p-2 mb-4">
            <div>
                <h2 class="text-white ps-3">Welcome, Sales Manager !</h2>

            </div>
            <div class="input-icon-start position-relative">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <!-- <input type="text" class="form-control date-range bookingrange" placeholder="Search Product"> -->
                <input type="text" class="form-control date-range reportdategrange">
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6 col-sm-6 col-12 d-flex">
                <div class="card bg-primary sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center"> <span
                            class="sale-icon bg-white text-primary"> <i class="ti ti-user-shield fs-24"></i>
                        </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Total Team Leader</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">{{ $totalTeamLeader }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 col-12 d-flex">
                <div class="card bg-secondary sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center"> <span
                            class="sale-icon bg-white text-secondary"> <i class="ti ti-user fs-24"></i>
                        </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Total Sales Executive</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">{{ $totalSalesExecutive }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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

        <div class="workshop-card card border model-card">
            <div class="card-body p-0 mb-5">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-secondary">
                            <tr>
                                <th>Branch Name</th>
                                <th>Total Lead</th>
                                <th>Hot</th>
                                <th>Warm</th>
                                <th>Cold</th>
                                <th>Booked</th>
                                <th>Sales</th>
                                <th>Lost</th>
                            </tr>
                        </thead>
                        <tbody id="branch-lead-body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-12">
                <div class="workshop-card card border model-card">
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                        <h4 class="mb-0 text-white">Model Enquiries</h4>
                        <i class="bi bi-bar-chart-line fs-5 text-primary"></i>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 custom-table">
                                <thead>
                                    <tr>
                                        <th><i class="bi bi-bicycle me-1"></i> Model</th>
                                        <th><i class="bi bi-info-circle me-1"></i> Enquiries</th>
                                        <th><i class="bi bi-fire me-1"></i> <span class="hot-percent-label">Hot (%)</span></th>
                                    </tr>
                                </thead>

                                <tbody id="model-analysis-body" class="tbody-scroll">
                                    <!-- dynamic rows -->
                                </tbody>

                                <tfoot>
                                    <tr class="fw-bold">
                                        <td>Total</td>
                                        <td>0</td>
                                        <td>0 (0%)</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Toggle Filters -->
                    <div class="card-footer d-flex flex-wrap gap-3 justify-content-between border-top flex=row">
                        <div class="form-check form-switch">
                            <input class="form-check-input hot-switch" type="checkbox" checked>
                            <label class="form-check-label">Hot</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input warm-switch" type="checkbox">
                            <label class="form-check-label">Warm</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input cold-switch" type="checkbox">
                            <label class="form-check-label">Cold</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input booked-switch" type="checkbox">
                            <label class="form-check-label">Booked</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input lost-switch" type="checkbox">
                            <label class="form-check-label">Lost</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-12">
                <div class="workshop-card card border source-card">
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                        <h4 class="mb-0 text-white">Source Enquiries</h4>
                        <i class="bi bi-bar-chart-line fs-5 text-primary"></i>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 custom-table">
                                <thead>
                                    <tr>
                                        <th><i class="bi bi-bicycle me-1"></i> Source</th>
                                        <th><i class="bi bi-info-circle me-1"></i> Enquiries</th>
                                        <th><i class="bi bi-fire me-1"></i> <span class="hot-percent-label">Hot (%)</span></th>
                                    </tr>
                                </thead>

                                <tbody id="source-analysis-body" class="tbody-scroll">
                                    <!-- dynamic rows -->
                                </tbody>

                                <tfoot>
                                    <tr class="fw-bold">
                                        <td>Total</td>
                                        <td>0</td>
                                        <td>0 (0%)</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Toggle Filters -->
                    <div class="card-footer d-flex flex-wrap gap-3 justify-content-between border-top flex=row">
                        <div class="form-check form-switch">
                            <input class="form-check-input hot-switch" type="checkbox" checked>
                            <label class="form-check-label">Hot</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input warm-switch" type="checkbox">
                            <label class="form-check-label">Warm</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input cold-switch" type="checkbox">
                            <label class="form-check-label">Cold</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input booked-switch" type="checkbox">
                            <label class="form-check-label">Booked</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input lost-switch" type="checkbox">
                            <label class="form-check-label">Lost</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection


@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let modelStatus = "Hot";
    let sourceStatus = "Hot";

    const statusColumnMap = {
        'Hot': 'hot',
        'Warm': 'warm',
        'Cold': 'cold',
        'Booked': 'booked',
        'Lost': 'lost',
    };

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

        $('.reportdategrange').daterangepicker({
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD-MM-YYYY'
            },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment()],
                'Last Month': [
                    moment().subtract(1, 'month').startOf('month'),
                    moment().subtract(1, 'month').endOf('month')
                ]
            }
        }, updateDateDisplay);

        updateDateDisplay(start, end);

        modelReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), modelStatus);
        sourceReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), sourceStatus);
        branchLeadReport(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));

    }

    // --------------------------------------------------
    // ON APPLY DATE RANGE
    // --------------------------------------------------
    $('.reportdategrange').on('apply.daterangepicker', function(ev, picker) {
        modelReports(
            picker.startDate.format('YYYY-MM-DD'),
            picker.endDate.format('YYYY-MM-DD'),
            modelStatus
        );

        sourceReports(
            picker.startDate.format('YYYY-MM-DD'),
            picker.endDate.format('YYYY-MM-DD'),
            sourceStatus
        );

        branchLeadReport(picker.startDate.format('YYYY-MM-DD'), picker.endDate.format('YYYY-MM-DD'));
    });


    // --------------------------------------------------
    // AJAX FUNCTION
    // --------------------------------------------------
    function modelReports(startDate, endDate, status) {

        $.ajax({
            url: "{{ route('employee.salesmanager.dashboard.model-chart-data') }}",
            type: "GET",
            data: {
                startDate: startDate,
                endDate: endDate,
                status: status
            },
            success: function(res) {

                // ---------------------------------
                // MODEL ANALYSIS TABLE
                // ---------------------------------
                let html = "";
                let key = statusColumnMap[status];

                res.modelAnalysis.forEach(row => {
                    html += `
                    <tr>
                        <td>${row.modelName}</td>
                        <td>${row.total}</td>
                        <td>${row[key] ?? 0} (${row.percent}%)</td>
                    </tr>
                `;
                });

                $("#model-analysis-body").html(html);

                // FOOTER UPDATE
                $("#model-analysis-body").closest("table").find("tfoot").html(`
                <tr class="fw-bold">
                    <td>Total</td>
                    <td>${res.footer.total}</td>
                    <td>${res.footer.active_count} (${res.footer.percent}%)</td>
                </tr>
            `);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    function sourceReports(startDate, endDate, status) {

        $.ajax({
            url: "{{ route('employee.salesmanager.enquiry-source.report-chart') }}",
            type: "GET",
            data: {
                startDate: startDate,
                endDate: endDate,
                status: status
            },
            success: function(res) {

                // ---------------------------------
                // MODEL ANALYSIS TABLE
                // ---------------------------------
                let html = "";
                let key = statusColumnMap[status];

                res.modelAnalysis.forEach(row => {
                    html += `
                        <tr>
                            <td>${row.source}</td>
                            <td>${row.total}</td>
                            <td>${row[key] ?? 0} (${row.percent}%)</td>
                        </tr>
                    `;
                });

                $("#source-analysis-body").html(html);

                // FOOTER UPDATE
                $("#source-analysis-body").closest("table").find("tfoot").html(`
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td>${res.footer.total}</td>
                        <td>${res.footer.active_count} (${res.footer.percent}%)</td>
                    </tr>
                `);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    // --------------------------------------------------
    // BRANCH WISE LEAD COUNT
    // --------------------------------------------------
    function branchLeadReport(startDate, endDate) {
        $.ajax({
            url: "{{ route('employee.salesmanager.dashboard.branch-lead-count') }}",
            type: "GET",
            data: {
                startDate: startDate,
                endDate: endDate
            },
            success: function(res) {
                let html = "";

                res.rows.forEach(row => {
                    html += `
                        <tr>
                            <td>${row.branchName}</td>
                            <td>${row.total}</td>
                            <td>${row.hot}</td>
                            <td>${row.warm}</td>
                            <td>${row.cold}</td>
                            <td>${row.booked}</td>
                            <td>${row.sale}</td>
                            <td>${row.lost}</td>
                        </tr>
                    `;
                });

                // Footer / Total row
                html += `
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td>${res.footer.total}</td>
                        <td>${res.footer.hot}</td>
                        <td>${res.footer.warm}</td>
                        <td>${res.footer.cold}</td>
                        <td>${res.footer.booked}</td>
                        <td>${res.footer.sale}</td>
                        <td>${res.footer.lost}</td>
                    </tr>
                `;

                $("#branch-lead-body").html(html);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    $(".model-card .form-check-input").on("change", function() {

        $(".model-card .form-check-input").not(this).prop("checked", false);

        modelStatus = $(this).siblings("label").text().trim();

        // UPDATE TABLE HEADER TITLE
        $(".model-card .hot-percent-label").text(`${modelStatus} (%)`);

        const drp = $('.reportdategrange').data('daterangepicker');

        modelReports(
            drp.startDate.format("YYYY-MM-DD"),
            drp.endDate.format("YYYY-MM-DD"),
            modelStatus
        );
    });

    $(".source-card .form-check-input").on("change", function() {

        $(".source-card .form-check-input").not(this).prop("checked", false);

        sourceStatus = $(this).siblings("label").text().trim();

        // UPDATE TABLE HEADER TITLE
        $(".source-card .hot-percent-label").text(`${sourceStatus} (%)`);

        const drp = $('.reportdategrange').data('daterangepicker');

        sourceReports(
            drp.startDate.format("YYYY-MM-DD"),
            drp.endDate.format("YYYY-MM-DD"),
            sourceStatus
        );
    });
</script>
@endpush