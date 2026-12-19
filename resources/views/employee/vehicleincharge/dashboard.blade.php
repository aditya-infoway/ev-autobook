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

    .stats-card {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: 0.3s;
        border: none;
    }

    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 18px;
        font-weight: 600;
        font-size: 15px;
    }

    .stats-body {
        padding: 20px;
        text-align: center;
    }

    .stats-body h2 {
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stats-body p {
        margin-bottom: 15px;
        font-size: 14px;
        color: #6c757d;
    }

    .progress {
        height: 8px;
        border-radius: 50px;
        background: #eee;
    }

    .progress-bar {
        border-radius: 50px;
    }

    /* Card Colors */
    .blue-card { background: #f4f8ff; }
    .yellow-card { background: #fff8e6; }
    .green-card { background: #f1fff5; }
    .red-card { background: #fff2f2; }

    .icon-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .dashboar-header{
        background-color: #003399;
        color: white !important;
        border-radius: 6px;
        min-height: 85px;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2 dashboar-header p-3 mb-4">
            <div>
                <h2 class="text-white">Welcome, Vehicle Incharge !</h2>

            </div>
            <div class="input-icon-start position-relative">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <!-- <input type="text" class="form-control date-range bookingrange" placeholder="Search Product"> -->
                <input type="text" class="form-control date-range reportdategrange">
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
        'Alloted': 'alloted',
        'Sold': 'sold',
        'Regi. Process': 'regi_process'
    };

    // --------------------------------------------------
    // DATE RANGE PICKER
    // --------------------------------------------------
    if ($('.reportdategrange').length > 0) {

        const fy = getFinancialYearRange();

        var start = fy.start;
        var end = fy.end;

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
                ],
                'This Year': [fy.start, fy.end]
            }
        }, updateDateDisplay);

        updateDateDisplay(start, end);

        dashboardCount(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), sourceStatus);

    }

    // --------------------------------------------------
    // ON APPLY DATE RANGE
    // --------------------------------------------------
    $('.reportdategrange').on('apply.daterangepicker', function(ev, picker) {

        // dashboardCount(
        //     picker.startDate.format('YYYY-MM-DD'),
        //     picker.endDate.format('YYYY-MM-DD'),
        // );
    });

</script>
@endpush