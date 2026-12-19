@extends('layouts.app')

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
                <h2 class="text-white">Welcome, Super Admin !</h2>
            </div>
            <div class="input-icon-start position-relative">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <input type="text" class="form-control date-range reportdategrange">
            </div>
        </div>

        @if(session('role') == 'admin')
            <div class="row">
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-teal sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-teal"> <i class="ti ti-building fs-24"></i> </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Branch</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">{{ $totalBranch }}</h4> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-primary sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-primary"> <i class="ti ti-users fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Employee</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">{{ $totalEmployee }}</h4> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-secondary sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-secondary"> <i class="ti ti-book-2 fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Ledger</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white">{{ $totalLedger }}</h4> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(session('role') == 'sales')
            <div class="row">
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-teal sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-teal"> <i class="ti ti-shopping-cart fs-24"></i> </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Purchase</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white" id="totalPurchase"></h4> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-primary sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-primary"> <i class="ti ti-currency-rupee fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Sales</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white" id="totalSales"></h4> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-secondary sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-secondary"> <i class="ti ti-box fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Present Stock </p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white" id="totalStock"></h4> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-12 d-flex">
                    <div class="card bg-info sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center"> <span
                                class="sale-icon bg-white text-info"> <i class="ti ti-user-plus fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">Total Lead</p>
                                <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                    <h4 class="text-white" id="totalLead"></h4> 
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
                                    <h4 class="mb-1" id="hotLead"></h4>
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
                                    <h4 class="mb-1" id="warmLead"></h4>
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
                                    <h4 class="mb-1" id="coldLead"></h4>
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
                                    <h4 class="mb-1" id="bookedLead"></h4>
                                    <p>Booked Lead</p>
                                </div> <span class="revenue-icon bg-indigo-transparent text-indigo"> <i class="fa-solid fa-circle-check fs-16"></i> </span>
                            </div>
                        </div>
                    </div>
                </div> <!-- /Returns -->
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

            <div class="row">

                <!-- Top Selling Products -->
                <div class="col-xxl-6 col-md-6 d-flex">
                    <div class="card flex-fill sales-card">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-pink fs-16 me-2">
                                    <i class="ti ti-box"></i>
                                </span>
                                <h5 class="card-title mb-0">Sales Payment</h5>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body sales-body pt-0">
                            <!-- Table Header -->
                            <div class="row fw-bold border-bottom py-2 text-center sales-row bg-lightgray">
                                <div class="col-4">Name</div>
                                <div class="col-4">Invoice No</div>
                                <div class="col-4">Amount</div>
                            </div>

                            <!-- Scrollable Area -->
                            <div class="sales-scroll">
                                <!-- Row 1 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Kashyap Enterprise Limited">
                                        Kashyap Enterprise Limited
                                    </div>
                                    <div class="col-4 text-truncate" title="DN123456789">
                                        DN123456789
                                    </div>
                                    <div class="col-4">50,000</div>
                                </div>

                                <!-- Row 2 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Ramesh and Sons Pvt Ltd">
                                        Ramesh and Sons Pvt Ltd
                                    </div>
                                    <div class="col-4 text-truncate" title="DN124567">
                                        DN124567
                                    </div>
                                    <div class="col-4">32,000</div>
                                </div>
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Kashyap Enterprise Limited">
                                        Kashyap Enterprise Limited
                                    </div>
                                    <div class="col-4 text-truncate" title="DN123456789">
                                        DN123456789
                                    </div>
                                    <div class="col-4">50,000</div>
                                </div>

                                <!-- Row 2 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Ramesh and Sons Pvt Ltd">
                                        Ramesh and Sons Pvt Ltd
                                    </div>
                                    <div class="col-4 text-truncate" title="DN124567">
                                        DN124567
                                    </div>
                                    <div class="col-4">32,000</div>
                                </div>
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Kashyap Enterprise Limited">
                                        Kashyap Enterprise Limited
                                    </div>
                                    <div class="col-4 text-truncate" title="DN123456789">
                                        DN123456789
                                    </div>
                                    <div class="col-4">50,000</div>
                                </div>

                                <!-- Row 2 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Ramesh and Sons Pvt Ltd">
                                        Ramesh and Sons Pvt Ltd
                                    </div>
                                    <div class="col-4 text-truncate" title="DN124567">
                                        DN124567
                                    </div>
                                    <div class="col-4">32,000</div>
                                </div>
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Kashyap Enterprise Limited">
                                        Kashyap Enterprise Limited
                                    </div>
                                    <div class="col-4 text-truncate" title="DN123456789">
                                        DN123456789
                                    </div>
                                    <div class="col-4">50,000</div>
                                </div>

                                <!-- Row 2 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Ramesh and Sons Pvt Ltd">
                                        Ramesh and Sons Pvt Ltd
                                    </div>
                                    <div class="col-4 text-truncate" title="DN124567">
                                        DN124567
                                    </div>
                                    <div class="col-4">32,000</div>
                                </div>

                                <!-- Row 3 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Suresh Kumar">
                                        Suresh Kumar
                                    </div>
                                    <div class="col-4 text-truncate" title="DN125">
                                        DN125
                                    </div>
                                    <div class="col-4">75,000</div>
                                </div>

                                <!-- Row 4 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Meena Textiles International">
                                        Meena Textiles International
                                    </div>
                                    <div class="col-4 text-truncate" title="DN126">
                                        DN126
                                    </div>
                                    <div class="col-4">45,500</div>
                                </div>

                                <!-- Row 5 -->
                                <div class="row py-2 border-bottom text-center sales-row">
                                    <div class="col-4 text-truncate" title="Rajesh Kumar Trading Company">
                                        Rajesh Kumar Trading Company
                                    </div>
                                    <div class="col-4 text-truncate" title="DN127">
                                        DN127
                                    </div>
                                    <div class="col-4">80,000</div>
                                </div>

                                <!-- Add more rows to test scroll -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- /Top Selling Products -->

                <div class="col-xxl-6 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-primary fs-16 me-2"><i class="ti ti-bolt"></i></span>
                                <h5 class="card-title mb-0">Shortcut</h5>
                            </div>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row g-2 mb-4">
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="{{ route('create-item.index') }}" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-brand-codepen"></i>
                                        </span>
                                        <p>Veh. Item</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="{{ route('accessories-item') }}" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-brand-codepen"></i>
                                        </span>
                                        <p>Acc.Item</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="{{ route('create-lead') }}" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-report-analytics"></i>
                                        </span>
                                        <p>Lead</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="{{ route('vehicle-purchase') }}" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-shopping-cart"></i>
                                        </span>
                                        <p>Veh. Purchase</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="{{ route('purchase-accessories-register') }}" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-shopping-cart"></i>
                                        </span>
                                        <p>Acc. Purchase</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="{{ route('create-account.index') }}" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-user"></i>
                                        </span>
                                        <p>Account</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-exchange"></i>
                                        </span>
                                        <p>Contra</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2 d-none d-md-block">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-notebook"></i>
                                        </span>
                                        <p>JV</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-chart-bar"></i>
                                        </span>
                                        <p>Dynamic</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-map-pin"></i>
                                        </span>
                                        <p>Tracking</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-share"></i>
                                        </span>
                                        <p>Source</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-shield-exclamation"></i>
                                        </span>
                                        <p>Due Insurance</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-message-dots"></i>
                                        </span>
                                        <p>FeedBack</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-calendar-clock"></i>
                                        </span>
                                        <p>Follow Up</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-mail-opened"></i>
                                        </span>
                                        <p>Enquiry Status</p>
                                    </a>
                                </div>
                                <div class="col-3 col-sm-3 col-md-2">
                                    <a href="#" class="link-item">
                                        <span class="link-icon">
                                            <i class="ti ti-user-check"></i>
                                        </span>
                                        <p>Ledger</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <div class="search-set">
                        <h2 class="text-white">Follow Ups Reminder</h2>
                    </div>

                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">

                        <!-- Sort By -->
                        <div class="dropdown">
                            <!-- <input type="text" class="form-control date-range followupdategrange"> -->
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Lead ID</th>
                                    <th>Name</th>
                                    <th>Model</th>
                                    <th>Call Time</th>
                                    <th>Enquiry Status</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="follow-up-body">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">

                <!-- Team Leader Card -->
                <div class="col-xl-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill team-leader-card">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-primary fs-16 me-2">
                                    <i class="ti ti-users"></i>
                                </span>
                                <h5 class="card-title mb-0">Team Leader</h5>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body team-leader-body pt-0">
                            <!-- Table Header -->
                            <div class="row fw-bold border-bottom py-2 text-center team-leader-row bg-lightgray">
                                <div class="col-3">Lead No</div>
                                <div class="col-3">Customer Name</div>
                                <div class="col-3">Employee Name</div>
                                <div class="col-3">Model</div>
                            </div>

                            <!-- Scrollable Data Area -->
                            <div class="team-leader-scroll" id="teamLeader">
                                
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-6 col-sm-12 col-12 d-flex">
                    <div class="card flex-fill team-leader-card">
                        <!-- Card Header -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-inline-flex align-items-center">
                                <span class="title-icon bg-soft-primary fs-16 me-2">
                                    <i class="ti ti-users"></i>
                                </span>
                                <h5 class="card-title mb-0">Sales Executive</h5>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body team-leader-body pt-0">
                            <!-- Table Header -->
                            <div class="row fw-bold border-bottom py-2 text-center team-leader-row bg-lightgray">
                                <div class="col-3">Lead No</div>
                                <div class="col-3">Customer Name</div>
                                <div class="col-3">Employee Name</div>
                                <div class="col-3">Model</div>
                            </div>

                            <!-- Scrollable Data Area -->
                            <div class="team-leader-scroll" id="salesExecutive">
                                
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endif

        @if(session('role') == 'account')
        <div id="accountDashboard">

            {{-- ROW 1: Cash + Bank balances (dynamic, jitne account utne card) --}}
            <div class="row" id="accBalances">
                <div class="col-12 text-center text-muted py-3">Loading...</div>
            </div>

            {{-- ROW 2: Pending / Approved / Rejected --}}
            <div class="row">
                <div class="col-xl-4 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1" id="accPendingAmt">₹ 0.00</h4>
                                <p class="mb-0">Payment Pending (<span id="accPendingCnt">0</span>)</p>
                            </div>
                            <span class="revenue-icon bg-orange-transparent text-orange"><i class="ti ti-clock fs-16"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1" id="accApprovedAmt">₹ 0.00</h4>
                                <p class="mb-0">Payment Approved (<span id="accApprovedCnt">0</span>)</p>
                            </div>
                            <span class="revenue-icon bg-teal-transparent text-teal"><i class="ti ti-circle-check fs-16"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 col-12 d-flex">
                    <div class="card revenue-widget flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1" id="accRejectedAmt">₹ 0.00</h4>
                                <p class="mb-0">Payment Reject (<span id="accRejectedCnt">0</span>)</p>
                            </div>
                            <span class="revenue-icon bg-danger-transparent text-danger"><i class="ti ti-circle-x fs-16"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ROW 3: Left = 4 voucher totals | Right = Day Balance --}}
            <div class="row">
                <div class="col-xl-6 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <p class="text-muted mb-1">Cash Payment</p>
                                        <h4 class="mb-0 text-danger" id="accCashPayment">₹ 0.00</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <p class="text-muted mb-1">Bank Payment</p>
                                        <h4 class="mb-0 text-danger" id="accBankPayment">₹ 0.00</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <p class="text-muted mb-1">Cash Receipt</p>
                                        <h4 class="mb-0 text-success" id="accCashReceipt">₹ 0.00</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <p class="text-muted mb-1">Bank Receipt</p>
                                        <h4 class="mb-0 text-success" id="accBankReceipt">₹ 0.00</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title mb-0">Day Balance</h5>
                            <div class="input-group" style="max-width:200px;">
                                <input type="text" class="form-control datepicker" id="dayBalanceDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="border rounded">
                                        <div class="bg-light fw-bold px-3 py-2 border-bottom">Payment</div>
                                        <div class="p-3">
                                            <div class="d-flex justify-content-between"><span>Cash</span><span id="dbPayCash">₹ 0.00</span></div>
                                            <div class="d-flex justify-content-between"><span>Bank</span><span id="dbPayBank">₹ 0.00</span></div>
                                            <hr class="my-2">
                                            <div class="d-flex justify-content-between fw-bold text-danger"><span>Total</span><span id="dbPayTotal">₹ 0.00</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded">
                                        <div class="bg-light fw-bold px-3 py-2 border-bottom">Receipts</div>
                                        <div class="p-3">
                                            <div class="d-flex justify-content-between"><span>Cash</span><span id="dbRecCash">₹ 0.00</span></div>
                                            <div class="d-flex justify-content-between"><span>Bank</span><span id="dbRecBank">₹ 0.00</span></div>
                                            <hr class="my-2">
                                            <div class="d-flex justify-content-between fw-bold text-success"><span>Total</span><span id="dbRecTotal">₹ 0.00</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ROW 4: Due Payment --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Due Payment <small class="text-muted">(next 7 days)</small></h5>
                </div>
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-lg-6 border-end">
                            <div class="d-flex justify-content-between bg-light fw-bold px-3 py-2 border-bottom">
                                <span>Purchase</span><span id="duePurchaseTotal">₹ 0.00</span>
                            </div>
                            <div class="table-responsive" style="max-height:320px; overflow-y:auto;">
                                <table class="table table-sm mb-0">
                                    <thead class="thead-light">
                                        <tr><th>Type</th><th>Party</th><th>Bill No</th><th>Due Date</th><th class="text-end">Amount</th></tr>
                                    </thead>
                                    <tbody id="duePurchaseBody"></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex justify-content-between bg-light fw-bold px-3 py-2 border-bottom">
                                <span>Sales</span><span id="dueSalesTotal">₹ 0.00</span>
                            </div>
                            <div class="table-responsive" style="max-height:320px; overflow-y:auto;">
                                <table class="table table-sm mb-0">
                                    <thead class="thead-light">
                                        <tr><th>Type</th><th>Party</th><th>Bill No</th><th>Due Date</th><th class="text-end">Amount</th></tr>
                                    </thead>
                                    <tbody id="dueSalesBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @endif
    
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

    const ACC_URL = {
        data: "{{ route('account-dashboard-data') }}",
        day:  "{{ route('account-day-balance') }}",
        due:  "{{ route('account-due-payments') }}",
    };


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

        const fy = getFinancialYearRange();

        @if(session('role') == 'account')
            // Account role: default = current month (1st se aaj tak)
            var start = moment().startOf('month');
            var end   = moment();
        @else
            // Baaki roles: default = financial year
            var start = fy.start;
            var end   = fy.end;
        @endif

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

        modelReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), modelStatus);
        sourceReports(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), sourceStatus);
        dashboardCount(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'), sourceStatus);

        if ($('#accountDashboard').length) {
            accountDashboard(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
        }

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

        dashboardCount(
            picker.startDate.format('YYYY-MM-DD'),
            picker.endDate.format('YYYY-MM-DD'),
        );

        if ($('#accountDashboard').length) {
            accountDashboard(
                picker.startDate.format('YYYY-MM-DD'),
                picker.endDate.format('YYYY-MM-DD')
            );
        }
    });


    // --------------------------------------------------
    // AJAX FUNCTION
    // --------------------------------------------------
    function modelReports(startDate, endDate, status) {

        $.ajax({
            url: "{{ route('dynemice-reports.chart-data') }}",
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
            url: "{{ route('enquiry-source.report-chart') }}",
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

    followUpReports();

    function followUpReports() {

        $.ajax({
            url: "{{ route('dashboard-follow-up') }}",
            type: "GET",
            data: {},
            success: function(res) {

                let html = "";

                if (res.data.length === 0) {
                    html = `
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No follow-ups found
                            </td>
                        </tr>
                    `;
                } else {
                    res.data.forEach(row => {

                        let badge =
                            row.currentFollowupStatus === 'ATTANDED' ?
                            `<span class="badge badge-soft-success">
                                    <i class="ti ti-checks me-1"></i>Attanded
                                </span>` :
                            `<span class="badge badge-soft-warning">
                                    <i class="ti ti-clock me-1"></i>Pending
                                </span>`;

                        html += `
                            <tr>
                                <td>${row.quotationNo}</td>
                                <td><h6 class="fw-medium mb-0">${row.accountName}</h6></td>
                                <td>${row.modelName ?? '-'}</td>
                                <td>${row.followUpDate} - ${row.callTime}</td>
                                <td>${row.enquiryStatus}</td>
                                <td>${badge}</td>
                            </tr>
                        `;
                    });
                }

                $("#follow-up-body").html(html);


            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    function dashboardCount(startDate, endDate) {

        $.ajax({
            url: "{{ route('dashboard-count') }}",
            type: "GET",
            data: {
                startDate: startDate,
                endDate: endDate
            },
            success: function(res) {
                $("#totalPurchase").text(res.totalPurchase);
                $("#totalSales").text(res.totalSales);
                $("#totalStock").text(res.totalPresentStockAmount);
                $("#totalLead").text(res.totalLead);

                $("#bookedLead").text(res.booked);
                $("#hotLead").text(res.hot);
                $("#warmLead").text(res.warm);
                $("#coldLead").text(res.cold);

                // TEAM LEADER DATA
                let html = '';

                if(res.teamLeaderLead.length > 0){

                    res.teamLeaderLead.forEach(function(row){

                        html += `
                        <div class="row py-2 border-bottom text-center team-leader-row">
                            <div class="col-3 text-truncate" title="${row.quotationNo ?? ''}">
                                ${row.quotationNo ?? '-'}
                            </div>
                            <div class="col-3 text-truncate" title="${row.customerName ?? ''}">
                                ${row.customerName ?? '-'}
                            </div>
                            <div class="col-3 text-truncate" title="${row.name ?? ''}">
                                ${row.name ?? '-'}
                            </div>
                            <div class="col-3 text-truncate" title="${row.modelName ?? ''}">
                                ${row.modelName ?? '-'}
                            </div>
                        </div>
                        `;

                    });

                }else{

                    html = `
                    <div class="text-center py-3 text-muted">
                        No Data Found
                    </div>
                    `;

                }

                $("#teamLeader").html(html);

                // sales Executive DATA
                let htmlSalesExecutive = '';

                if(res.salesExecutiveLead.length > 0){

                    res.salesExecutiveLead.forEach(function(row){

                        htmlSalesExecutive += `
                        <div class="row py-2 border-bottom text-center team-leader-row">
                            <div class="col-3 text-truncate" title="${row.quotationNo ?? ''}">
                                ${row.quotationNo ?? '-'}
                            </div>
                            <div class="col-3 text-truncate" title="${row.customerName ?? ''}">
                                ${row.customerName ?? '-'}
                            </div>
                            <div class="col-3 text-truncate" title="${row.name ?? ''}">
                                ${row.name ?? '-'}
                            </div>
                            <div class="col-3 text-truncate" title="${row.modelName ?? ''}">
                                ${row.modelName ?? '-'}
                            </div>
                        </div>
                        `;

                    });

                }else{

                    htmlSalesExecutive = `
                    <div class="text-center py-3 text-muted">
                        No Data Found
                    </div>
                    `;

                }

                $("#salesExecutive").html(htmlSalesExecutive);
                
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    function inr(v) {
        return '₹ ' + Number(v || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function esc(s) {
        return $('<div>').text(s ?? '-').html();
    }

    // ---------- Top date range wale cards ----------
    function accountDashboard(startDate, endDate) {
        $.get(ACC_URL.data, { startDate: startDate, endDate: endDate }, function (res) {

            // Cash + Bank balance cards
            let html = '';
            if (res.accounts.length === 0) {
                html = '<div class="col-12 text-center text-muted py-3">No cash / bank account found</div>';
            }
            res.accounts.forEach(a => {
                const isCash = a.type === 'cash';
                html += `
                <div class="col-xl-3 col-md-4 col-sm-6 col-12 d-flex">
                    <div class="card ${isCash ? 'bg-teal' : 'bg-primary'} sale-widget flex-fill">
                        <div class="card-body d-flex align-items-center">
                            <span class="sale-icon bg-white ${isCash ? 'text-teal' : 'text-primary'}">
                                <i class="ti ${isCash ? 'ti-cash' : 'ti-building-bank'} fs-24"></i>
                            </span>
                            <div class="ms-2">
                                <p class="text-white mb-1">${esc(a.name)}</p>
                                <h4 class="text-white mb-0">${inr(a.balance)} ${esc(a.drcr ?? '')}</h4>
                            </div>
                        </div>
                    </div>
                </div>`;
            });
            $('#accBalances').html(html);

            // Pending / Approved / Rejected
            $('#accPendingAmt').text(inr(res.status.pending.amount));   $('#accPendingCnt').text(res.status.pending.count);
            $('#accApprovedAmt').text(inr(res.status.approved.amount)); $('#accApprovedCnt').text(res.status.approved.count);
            $('#accRejectedAmt').text(inr(res.status.rejected.amount)); $('#accRejectedCnt').text(res.status.rejected.count);

            // 4 voucher totals
            $('#accCashPayment').text(inr(res.totals.cashPayment));
            $('#accBankPayment').text(inr(res.totals.bankPayment));
            $('#accCashReceipt').text(inr(res.totals.cashReceipt));
            $('#accBankReceipt').text(inr(res.totals.bankReceipt));
        }).fail(xhr => console.error(xhr.responseText));
    }

    // ---------- Day Balance (single date) ----------
    function accountDayBalance(date) {
        $.get(ACC_URL.day, { date: date }, function (res) {
            $('#dbPayCash').text(inr(res.payment.cash));
            $('#dbPayBank').text(inr(res.payment.bank));
            $('#dbPayTotal').text(inr(res.payment.total));
            $('#dbRecCash').text(inr(res.receipt.cash));
            $('#dbRecBank').text(inr(res.receipt.bank));
            $('#dbRecTotal').text(inr(res.receipt.total));
        }).fail(xhr => console.error(xhr.responseText));
    }

    // ---------- Due Payment ----------
    function dueRows(list) {
        if (!list.length) {
            return '<tr><td colspan="5" class="text-center text-muted py-3">No due entries</td></tr>';
        }
        return list.map(r => {
            const d = parseInt(r.daysLeft);
            const badge = d === 0
                ? `<span class="badge badge-soft-warning">Today</span>`
                : `<span class="badge badge-soft-info">${d}d left</span>`;
            return `<tr>
                <td>${esc(r.source)}</td>
                <td>${esc(r.accountName)}</td>
                <td>${esc(r.billNo)}</td>
                <td>${esc(r.dueDate)}<br>${badge}</td>
                <td class="text-end">${inr(r.amount)}</td>
            </tr>`;
        }).join('');
    }

    function accountDuePayments() {
        $.get(ACC_URL.due, function (res) {
            $('#duePurchaseBody').html(dueRows(res.purchase));
            $('#dueSalesBody').html(dueRows(res.sales));
            $('#duePurchaseTotal').text(inr(res.purchaseTotal));
            $('#dueSalesTotal').text(inr(res.salesTotal));
        }).fail(xhr => console.error(xhr.responseText));
    }

    // ---------- Init (sirf account role me) ----------
    if ($('#accountDashboard').length) {

        // Cash Payment page jaisa hi: aaj ki date DD-MM-YYYY me set karo
        $('#dayBalanceDate').val(moment().format('DD-MM-YYYY'));

        let lastDayDate = null;

        function loadDayBalanceFromInput() {
            const val = $('#dayBalanceDate').val();          // DD-MM-YYYY
            const m = moment(val, 'DD-MM-YYYY', true);
            if (!m.isValid()) return;

            const ymd = m.format('YYYY-MM-DD');
            if (ymd === lastDayDate) return;                 // duplicate call roko
            lastDayDate = ymd;

            accountDayBalance(ymd);
        }

        // Date select hone par (alag-alag datepicker plugins ke events cover)
        $('#dayBalanceDate').on('change changeDate dp.change', loadDayBalanceFromInput);

        loadDayBalanceFromInput();
        accountDuePayments();
    }

</script>
@endpush