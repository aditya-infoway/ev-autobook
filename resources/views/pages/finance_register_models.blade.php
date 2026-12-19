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
            <div class="page-btn">
                <a href="{{ route('finance-register') }}" class="btn btn-primary px-4">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="modelsTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Total Enq.</th>
                                <th>Finance Amount</th>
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

const encScheme = "{{ $encScheme }}";

const table = $('#modelsTable').DataTable({
    processing: true, serverSide: true, ordering: false,
    ajax: {
        url: "{{ route('finance-register-models.data') }}", type: "GET",
        data: d => Object.assign(d, getRange(), { encScheme: encScheme })
    },
    columns: [
        { data: null, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
        { data: "modelName" },
        { data: "variantName" },
        { data: "colourName" },
        { data: null, render: (d, t, row) => {
            const r = getRange();
            return `${row.totalEnq}
              <a class="p-2 me-2" href="/finance-register-details/${encScheme}/${row.encryptedColourId}?startDate=${r.startDate}&endDate=${r.endDate}">
                <i data-feather="eye" class="feather-eye"></i></a>`;
        }},
        { data: "financeAmount", render: d => Number(d).toLocaleString('en-IN') },
    ],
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

$('.reportdategrange').on('apply.daterangepicker', () => table.ajax.reload());
</script>
@endpush