@extends('layouts.app')
@section('title', 'Scheme Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Scheme Register – {{ $scheme->descriptionScheme }}</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <!-- <input type="text" class="form-control date-range reportdategrange" placeholder="Date select"> -->
                <input type="text" class="form-control date-range reportdategrange">
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="scheme-register-details-report">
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
            <div class="page-btn">
                <a href="{{ url()->previous() }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="hypothicationReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Branch</th>
                                <th>Quotation No</th>
                                <th>Booking No</th><th>Booking Date</th>
                                <th>Customer Name</th><th>Contact No</th>
                                <th>Model</th><th>Variant</th><th>Colour</th>
                                <th>Sales Executive</th><th>Chassis No</th>
                                <th>Scheme On</th><th>Scheme Discount</th><th>Invoice Amt</th>
                                <th>Created By</th><th>Created Type</th>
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
    if ($.fn.DataTable.isDataTable('#hypothicationReportTable')) {
        $('#hypothicationReportTable').DataTable().destroy();
    }

    let columns = [
        { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
    ];

    columns.push(
        { data: "branchName" }, { data: "quotationNo" },
        { data: "bookingNo" }, { data: "bookingDate" },
        { data: "accountName" }, { data: "mobileNo" },
        { data: "modelName" }, { data: "variantName" }, { data: "colourName" },
        { data: "salesexecutiveName" }, { data: "chassisNo" },
        { data: "component" },
        { data: "schemeDiscount", createdCell: td => $(td).addClass('bg-light') },
        { data: "invoiceAmount" }, { data: "createdByName" }, { data: "createdType" }
    );

    // DataTable (shows categoryName returned by server)
    const table = $('#hypothicationReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('scheme-register-details.data') }}",
            type: "GET",
            data: function (d) {
                const picker = $('.reportdategrange').data('daterangepicker');
                d.startDate = picker.startDate.format('YYYY-MM-DD');
                d.endDate   = picker.endDate.format('YYYY-MM-DD');
                d.schemeId  = "{{ $schemeId }}";
                d.colourId  = "{{ $colourId }}";
            }
        },
        columns: columns,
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