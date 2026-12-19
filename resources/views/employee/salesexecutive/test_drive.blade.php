@extends('employee.layouts.app')
@section('title', 'Test Drive Reports')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title">Test Drive Analysis</div>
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
            <!-- Chart -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div id="modal-chart" class="chart-set"></div>
                    </div>
                </div>
            </div>
            <!-- /Chart -->
            <div class="col-lg-4 col-md-12">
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
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-fire me-1"></i> <span class="hot-percent-label">Test Drive</span></th>
                                    </tr>
                                </thead>
                                <tbody id="model-analysis-body" style="height: 300px;">
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product List -->
        <div class="add-item mb-3">
            <div class="page-title">
                <div class="section-title mb-0">Test Drive Reports</div>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="testDriveReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Total Test Drive</th>
                                <th>View</th>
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

let activeStatus = "Hot"; 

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
            ]
        }
    }, updateDateDisplay);

    updateDateDisplay(start, end);

    loadReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), activeStatus);
}

// --------------------------------------------------
// ON APPLY DATE RANGE
// --------------------------------------------------
$('.reportdategrange').on('apply.daterangepicker', function(ev, picker) {
    loadReports(
        picker.startDate.format('YYYY-MM-DD'),
        picker.endDate.format('YYYY-MM-DD'),
        activeStatus
    );
});

let reportChart = null;

// --------------------------------------------------
// AJAX FUNCTION
// --------------------------------------------------
function loadReports(startDate, endDate, status) {

    $.ajax({
        url: "{{ route('employee.salesexecutive.test-drive.chart-data') }}",
        type: "GET",
        data: {
            startDate: startDate,
            endDate: endDate,
            status: status
        },
        success: function(res) {

            // ---------------------------------
            // UPDATE CHART
            // ---------------------------------
            if (reportChart) reportChart.destroy();

            reportChart = new ApexCharts(
                document.querySelector("#modal-chart"),
                {
                    chart: { type: 'bar', height: 350 },
                    series: [{ name: status, data: res.chart.values }],
                    xaxis: { categories: res.chart.labels }
                }
            );
            reportChart.render();

            // ---------------------------------
            // MODEL ANALYSIS TABLE
            // ---------------------------------
            let html = "";
            let key = status.toLowerCase();

            res.modelAnalysis.forEach(row => {
                html += `
                    <tr>
                        <td>${row.modelName}</td>
                        <td>${row.totalTestDrive}</td>
                    </tr>
                `;
            });

            $("#model-analysis-body").html(html);

        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });
}

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#testDriveReportTable')) {
        $('#testDriveReportTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#testDriveReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employee.salesexecutive.test-drive.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "totalTestDrive" },

            { data: null, orderable:false, searchable:false,
              render: (data, type, row) => {
                  return `
                    <a class="p-2 me-2" href="/employee/sales-executive/test-drive-details/${row.encryptedColourId}">
                        <i data-feather="eye" class="feather-eye"></i>
                    </a>`;
              }
            },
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
