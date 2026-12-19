@extends('layouts.app')
@section('title', 'Finance Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-0">Finance Register – {{ $scheme->financeName }} - {{ $scheme->schemeName }}</div>
                </div>
            </div>
            <div class="input-icon-start position-relative me-2 my-2">
                <span class="input-icon-addon fs-16 text-gray-9"><i class="ti ti-calendar"></i></span>
                <input type="text" class="form-control date-range reportdategrange">
            </div>
            <ul class="table-top-head mt-2">
                <li>
                    <a data-bs-toggle="tooltip" title="Excel" id="exportExcelBtn">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li><a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a></li>
                <li><a data-bs-toggle="tooltip" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a></li>
            </ul>
            <div class="page-btn">
                <a href="{{ url()->previous() }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="financeDetailsTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Branch</th>
                                <th>Booking No</th>
                                <th>Booking Date</th>
                                <th>Quotation No</th>
                                <th>DMS Enquiry No</th>
                                <th>DMS Enquiry Date</th>
                                <th>Customer Name</th>
                                <th>Contact No</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Finance</th>
                                <th>Finance Scheme</th>
                                <th>Finance Executive</th>
                                <th>Total Amount</th>
                                <th>Finance Amount</th>
                                <th>Margin Money</th>
                                <th>EMI</th>
                                <th>Tenure (Months)</th>
                                <th>Loan ROI</th>
                                <th>Processing Charge</th>
                                <th>Stamp Duty</th>
                                <th>DO Charge</th>
                                <th>Other Charge</th>
                                <th>Down Payment</th>
                                <th>Invoice No</th>
                                <th>Invoice Amt</th>
                                <th>Created By</th>
                                <th>Created Type</th>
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
<script>
$.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

const schemeId = "{{ $schemeId }}";
const colourId = "{{ $colourId }}";

// URL se date range (page 2 se aayi hui)
const qs = new URLSearchParams(window.location.search);
var start = qs.get('startDate') ? moment(qs.get('startDate')) : moment().startOf('month');
var end   = qs.get('endDate')   ? moment(qs.get('endDate'))   : moment();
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

let columns = [
    { data: null, orderable: false, searchable: false, render: (d,t,r,m) => m.row + m.settings._iDisplayStart + 1 },
];

columns.push(
    { data: "branchName" },
    { data: "bookingNo" },
    { data: "bookingDate" },
    { data: "quotationNo" },
    { data: "dmsEnquiryNo" },
    { data: "dmsEnquiryDate" },
    { data: "accountName" },
    { data: "mobileNo" },
    { data: "modelName" },
    { data: "variantName" },
    { data: "colourName" },
    { data: "chassisNo" },
    { data: "financeName" },
    { data: "schemeName" },
    { data: "financeExecutive" },
    { data: "totalAmount" },
    { data: "financeAmount", createdCell: td => $(td).addClass('bg-light') },
    { data: "marginMoney" },
    { data: "emiAmount" },
    { data: "tenureInMonth" },
    { data: "loanROI" },
    { data: "processingCharge" },
    { data: "stampDuty" },
    { data: "doCharge" },
    { data: "otherCharge" },
    { data: "downPaymentStatus", render: d => `<span class="badge ${d === 'Received' ? 'bg-success' : 'bg-warning'}">${d}</span>` },
    { data: "invoiceNo" },
    { data: "invoiceAmount" },
    { data: "createdByName" },
    { data: "createdType" }
);

const ajaxUrl = "{{ route('finance-register-details.data') }}";

const table = $('#financeDetailsTable').DataTable({
    processing: true, serverSide: true, ordering: false,
    ajax: {
        url: ajaxUrl, type: "GET",
        data: d => Object.assign(d, getRange(), { schemeId: schemeId, colourId: colourId })
    },
    columns: columns,
    pageLength: 15,
    lengthMenu: [15,30,50,70,100],
    language: {
        processing: '<div class="spinner-border text-primary" role="status"></div>',
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        lengthMenu: "Row Per Page _MENU_",
        paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
    }
});

$('.reportdategrange').on('apply.daterangepicker', function () { table.ajax.reload(); });
$('#refreshBtn').on('click', function () { table.ajax.reload(null, false); });

// Excel export: current date range + search ke saath
$('#exportExcelBtn').on('click', function () {
    const params = Object.assign({ export: 1, schemeId: schemeId, colourId: colourId }, getRange(), {
        search: { value: table.search() }
    });
    window.location.href = ajaxUrl + '?' + $.param(params);
});
</script>
@endpush