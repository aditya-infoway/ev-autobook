@extends('layouts.app')
@section('title', 'Scheme Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Scheme Register Analysis</div>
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
                        <img src="assets/img/icons/pdf.svg" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="assets/img/icons/excel.svg" alt="img">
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
                            <table class="table table-bordered mb-0 custom-table" style="height: 340px;">
                                <thead>
                                    <tr>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-bicycle me-1"></i> Model</th>
                                        <th style="background-color: #e7efff !important;"><i class="bi bi-info-circle me-1"></i> Enquiries</th>
                                    </tr>
                                </thead>
                                <tbody id="model-analysis-body" style="height: 205px;">
                                    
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
                <div class="section-title mb-0">Scheme Register</div>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dynamicReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Scheme</th>
                                <th>Scheme Type</th>
                                <th>Scheme Amount</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Total Enq.</th>
                                <th>Total Discount</th>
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
$.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

let reportChart = null;
var start = moment().startOf('month'), end = moment();
const fy = getFinancialYearRange();

function updateDateDisplay(s, e) {
    $('.reportdategrange').val(s.format('DD-MM-YYYY') + ' - ' + e.format('DD-MM-YYYY'));
}

$('.reportdategrange').daterangepicker({
    startDate: start, endDate: end, locale: { format: 'DD-MM-YYYY' },
    ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1,'days'), moment().subtract(1,'days')],
        'Last 7 Days': [moment().subtract(6,'days'), moment()],
        'Last 30 Days': [moment().subtract(29,'days'), moment()],
        'This Month': [moment().startOf('month'), moment()],
        'Last Month': [moment().subtract(1,'month').startOf('month'), moment().subtract(1,'month').endOf('month')],
        'This Year': [fy.start, fy.end]
    }
}, updateDateDisplay);
updateDateDisplay(start, end);

function getRange() {
    const p = $('.reportdategrange').data('daterangepicker');
    return { startDate: p.startDate.format('YYYY-MM-DD'), endDate: p.endDate.format('YYYY-MM-DD') };
}

function loadChart() {
    $.get("{{ route('scheme-register.chart-data') }}", getRange(), function (res) {
        if (reportChart) reportChart.destroy();
        reportChart = new ApexCharts(document.querySelector("#modal-chart"), {
            chart: { type: 'bar', height: 350 },
            series: [{ name: 'Enquiries', data: res.chart.values }],
            xaxis: { categories: res.chart.labels }
        });
        reportChart.render();

        let html = '';
        res.chart.labels.forEach((l, i) => {
            html += `<tr><td>${l}</td><td>${res.chart.values[i]}</td></tr>`;
        });
        $("#model-analysis-body").html(html);
    });
}

const table = $('#dynamicReportTable').DataTable({
    processing: true, serverSide: true,
    ajax: { url: "{{ route('scheme-register.data') }}", type: "GET", data: d => Object.assign(d, getRange()) },
    columns: [
        { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
        { data: "descriptionScheme" },
        { data: "schemeTypeName" },
        { data: "schemeAmount" },
        { data: "fromDate" },
        { data: "toDate" },
        { data: null, orderable:false, searchable:false,
          render: (d, t, row) => {
              const r = getRange();
              return `${row.totalEnq}
                <a class="p-2 me-2" href="/scheme-register-models/${row.encryptedSchemeId}?startDate=${r.startDate}&endDate=${r.endDate}">
                    <i data-feather="eye" class="feather-eye"></i></a>`;
          }
        },
        { data: "totalDiscount", orderable:false, searchable:false },
    ],
    ordering: false,
    pageLength: 15,
    lengthMenu: [15,30,50,70,100],
    language: {
        processing: '<div class="spinner-border text-primary" role="status"></div>',
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        lengthMenu: "Row Per Page _MENU_",
        paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
    },
    drawCallback: () => { if (typeof feather !== 'undefined') feather.replace(); }
});

loadChart();
$('.reportdategrange').on('apply.daterangepicker', function () {
    loadChart();
    table.ajax.reload();
});
</script>
@endpush
