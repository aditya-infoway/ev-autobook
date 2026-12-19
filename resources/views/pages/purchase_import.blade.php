@extends('layouts.app')
@section('title', 'Vehicle Purchase Import')

@section('content')
<style>
    .duplicate-cell {
        background-color: #f8d7da !important;
        color: #842029;
        font-weight: 600;
    }

    .mismatch-cell {
        background-color: #fff3cd !important;
        color: #664d03;
        font-weight: 600;
    }

    .card .card-header {
        background: transparent;
        color: #003399;
        font-weight: 700;
    }

    /* Unified Error Card Styles */
    .error-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
        position: relative;
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    .error-card:hover {
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }
    
    .error-card-bg {
        position: absolute;
        top: 0;
        right: 0;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, var(--error-bg-color, rgba(220, 53, 69, 0.05)) 0%, transparent 70%);
        z-index: 0;
        opacity: 0.6;
    }
    
    .error-header {
        background: linear-gradient(90deg, var(--header-bg-start, #fff5f5), var(--header-bg-end, #fff));
        border-bottom: 2px solid var(--border-color, #f1aeb5);
        padding: 1.25rem 1.5rem;
        position: relative;
        z-index: 1;
        border-radius: 12px 12px 0 0 !important;
    }
    
    .error-icon-wrapper {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--icon-gradient-start, #dc3545), var(--icon-gradient-end, #bb2d3b));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px var(--icon-shadow, rgba(220, 53, 69, 0.3));
    }
    
    .error-main-icon {
        font-size: 24px;
        color: white;
    }
    
    .error-count-badge .badge {
        box-shadow: 0 4px 8px var(--badge-shadow, rgba(220, 53, 69, 0.2));
        animation: pulse 2s infinite;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 50px;
    }
    
    .error-item {
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
        border-left: 4px solid transparent;
    }
    
    .error-item:hover {
        background-color: var(--item-hover-bg, rgba(255, 243, 205, 0.3));
        border-left-color: var(--border-color, #f1aeb5);
    }
    
    .data-highlight {
        background: linear-gradient(90deg, var(--highlight-bg-start, #fff3cd), var(--highlight-bg-end, #ffe8a1));
        border: 1px solid var(--highlight-border, #ffc107);
        font-family: inherit;
        font-size: 1.1rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        margin: 0.25rem;
    }
    
    .error-detail-card {
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid var(--border-color, #003399);
        margin: 1rem 0;
        padding: 1rem;
    }
    
    .error-detail-icon {
        width: 40px;
        height: 40px;
        background: var(--detail-icon-bg, #e7f1ff);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }
    
    .serial-badge .badge {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        background: linear-gradient(135deg, #6c757d, #495057);
        color: white;
        box-shadow: 0 4px 8px rgba(108, 117, 125, 0.2);
    }
    
    .action-card {
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    /* Error Type Specific Variables */
    .error-type-party {
        --header-bg-start: #fff9e6;
        --header-bg-end: #fff;
        --border-color: #ffd966;
        --icon-gradient-start: #ffc107;
        --icon-gradient-end: #e6ac00;
        --icon-shadow: rgba(255, 193, 7, 0.3);
        --badge-shadow: rgba(255, 193, 7, 0.2);
        --error-bg-color: rgba(255, 193, 7, 0.05);
        --item-hover-bg: rgba(255, 248, 225, 0.3);
        --highlight-bg-start: #e7f1ff;
        --highlight-bg-end: #d4e4ff;
        --highlight-border: #003399;
        --detail-icon-bg: #fff3cd;
    }
    
    .error-type-item {
        --header-bg-start: #e8f1ff;
        --header-bg-end: #fff;
        --border-color: #b6d4fe;
        --icon-gradient-start: #0d6efd;
        --icon-gradient-end: #0a58ca;
        --icon-shadow: rgba(13, 110, 253, 0.3);
        --badge-shadow: rgba(13, 110, 253, 0.2);
        --error-bg-color: rgba(13, 110, 253, 0.05);
        --item-hover-bg: rgba(13, 110, 253, 0.05);
        --highlight-bg-start: #e8f1ff;
        --highlight-bg-end: #d4e4ff;
        --highlight-border: #0d6efd;
        --detail-icon-bg: #e7f1ff;
    }
    
    .error-type-chassis {
        --header-bg-start: #ffe6e6;
        --header-bg-end: #fff;
        --border-color: #ffb3b3;
        --icon-gradient-start: #dc3545;
        --icon-gradient-end: #bb2d3b;
        --icon-shadow: rgba(220, 53, 69, 0.3);
        --badge-shadow: rgba(220, 53, 69, 0.2);
        --error-bg-color: rgba(220, 53, 69, 0.05);
        --item-hover-bg: rgba(255, 243, 205, 0.3);
        --highlight-bg-start: #fff3cd;
        --highlight-bg-end: #ffe8a1;
        --highlight-border: #ffc107;
        --detail-icon-bg: #ffe6e6;
    }
    
    .error-type-engine {
        --header-bg-start: #fff0e6;
        --header-bg-end: #fff;
        --border-color: #ffcc99;
        --icon-gradient-start: #fd7e14;
        --icon-gradient-end: #e9690c;
        --icon-shadow: rgba(253, 126, 20, 0.3);
        --badge-shadow: rgba(253, 126, 20, 0.2);
        --error-bg-color: rgba(253, 126, 20, 0.05);
        --item-hover-bg: rgba(255, 243, 205, 0.3);
        --highlight-bg-start: #fff3cd;
        --highlight-bg-end: #ffe8a1;
        --highlight-border: #ffc107;
        --detail-icon-bg: #fff0e6;
    }
    
    .error-type-terms {
        --header-bg-start: #f2e6ff;
        --header-bg-end: #fff;
        --border-color: #d9b3ff;
        --icon-gradient-start: #6f42c1;
        --icon-gradient-end: #5a32a3;
        --icon-shadow: rgba(111, 66, 193, 0.3);
        --badge-shadow: rgba(111, 66, 193, 0.2);
        --error-bg-color: rgba(111, 66, 193, 0.05);
        --item-hover-bg: rgba(242, 230, 255, 0.3);
        --highlight-bg-start: #f2e6ff;
        --highlight-bg-end: #e6d9ff;
        --highlight-border: #6f42c1;
        --detail-icon-bg: #f2e6ff;
    }
    
    .error-type-variant {
        --header-bg-start: #e6fff2;
        --header-bg-end: #fff;
        --border-color: #99ffcc;
        --icon-gradient-start: #198754;
        --icon-gradient-end: #146c43;
        --icon-shadow: rgba(25, 135, 84, 0.3);
        --badge-shadow: rgba(25, 135, 84, 0.2);
        --error-bg-color: rgba(25, 135, 84, 0.05);
        --item-hover-bg: rgba(230, 255, 242, 0.3);
        --highlight-bg-start: #e6fff2;
        --highlight-bg-end: #d9ffe6;
        --highlight-border: #198754;
        --detail-icon-bg: #e6fff2;
    }
    
    .error-type-purchase_rate {
        --header-bg-start: #fff2e6;
        --header-bg-end: #fff;
        --border-color: #ffcc99;
        --icon-gradient-start: #ff6b35;
        --icon-gradient-end: #e65a2b;
        --icon-shadow: rgba(255, 107, 53, 0.3);
        --badge-shadow: rgba(255, 107, 53, 0.2);
        --error-bg-color: rgba(255, 107, 53, 0.05);
        --item-hover-bg: rgba(255, 242, 230, 0.3);
        --highlight-bg-start: #fff2e6;
        --highlight-bg-end: #ffe6d9;
        --highlight-border: #ff6b35;
        --detail-icon-bg: #fff2e6;
    }
    
    .error-type-tax {
        --header-bg-start: #e6f7ff;
        --header-bg-end: #fff;
        --border-color: #99ddff;
        --icon-gradient-start: #17a2b8;
        --icon-gradient-end: #138496;
        --icon-shadow: rgba(23, 162, 184, 0.3);
        --badge-shadow: rgba(23, 162, 184, 0.2);
        --error-bg-color: rgba(23, 162, 184, 0.05);
        --item-hover-bg: rgba(230, 247, 255, 0.3);
        --highlight-bg-start: #e6f7ff;
        --highlight-bg-end: #d9f0ff;
        --highlight-border: #17a2b8;
        --detail-icon-bg: #e6f7ff;
    }
    
    .error-type-credit {
        --header-bg-start: #fff5e6;
        --header-bg-end: #fff;
        --border-color: #ffd699;
        --icon-gradient-start: #ffc107;
        --icon-gradient-end: #e6ac00;
        --icon-shadow: rgba(255, 193, 7, 0.3);
        --badge-shadow: rgba(255, 193, 7, 0.2);
        --error-bg-color: rgba(255, 193, 7, 0.05);
        --item-hover-bg: rgba(255, 245, 230, 0.3);
        --highlight-bg-start: #fff5e6;
        --highlight-bg-end: #ffe9cc;
        --highlight-border: #ffc107;
        --detail-icon-bg: #fff5e6;
    }
    
    .error-type-cash {
        --header-bg-start: #e6ffe6;
        --header-bg-end: #fff;
        --border-color: #99ff99;
        --icon-gradient-start: #28a745;
        --icon-gradient-end: #218838;
        --icon-shadow: rgba(40, 167, 69, 0.3);
        --badge-shadow: rgba(40, 167, 69, 0.2);
        --error-bg-color: rgba(40, 167, 69, 0.05);
        --item-hover-bg: rgba(230, 255, 230, 0.3);
        --highlight-bg-start: #e6ffe6;
        --highlight-bg-end: #d9ffd9;
        --highlight-border: #28a745;
        --detail-icon-bg: #e6ffe6;
    }
    
    .error-type-bank {
        --header-bg-start: #e6f2ff;
        --header-bg-end: #fff;
        --border-color: #99c2ff;
        --icon-gradient-start: #007bff;
        --icon-gradient-end: #0066cc;
        --icon-shadow: rgba(0, 123, 255, 0.3);
        --badge-shadow: rgba(0, 123, 255, 0.2);
        --error-bg-color: rgba(0, 123, 255, 0.05);
        --item-hover-bg: rgba(230, 242, 255, 0.3);
        --highlight-bg-start: #e6f2ff;
        --highlight-bg-end: #d9e6ff;
        --highlight-border: #007bff;
        --detail-icon-bg: #e6f2ff;
    }

    /* Error Type Icons */
    .error-type-icon {
        margin-right: 10px;
    }
    
    .error-type-party .error-type-icon { color: #ffc107; }
    .error-type-item .error-type-icon { color: #0d6efd; }
    .error-type-chassis .error-type-icon { color: #dc3545; }
    .error-type-engine .error-type-icon { color: #fd7e14; }
    .error-type-terms .error-type-icon { color: #6f42c1; }
    .error-type-variant .error-type-icon { color: #198754; }
    .error-type-purchase_rate .error-type-icon { color: #ff6b35; }
    .error-type-tax .error-type-icon { color: #17a2b8; }
    .error-type-credit .error-type-icon { color: #ffc107; }
    .error-type-cash .error-type-icon { color: #28a745; }
    .error-type-bank .error-type-icon { color: #007bff; }

    /* Additional styles */
    .item-code-highlight {
        background: linear-gradient(90deg, #f8f9fa, #e9ecef);
        border: 1px solid #dee2e6;
        font-family: 'Courier New', monospace;
        font-size: 1rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        margin-left: 10px;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .error-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }
        
        .error-count-badge {
            margin-top: 10px;
        }
        
        .accordion-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }
        
        .data-highlight {
            margin: 10px 0;
            width: 100%;
        }
        
        .error-icon-wrapper {
            width: 40px;
            height: 40px;
        }
        
        .error-main-icon {
            font-size: 20px;
        }
    }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Vehicle Purchase Import</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="vehicle-purchase-demo">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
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
            <div class="col-lg-12 col-md-12" id="formDiv">
                <form id="importForm" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Attachment:</label>
                        <div id="file-drop-area"
                            class="file-drop-area border border-2 border-dashed rounded p-4 text-center">
                            <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2 text-muted"></i>
                            <p class="text-muted mb-1">Drop Files here or click to upload</p>
                            <small class="text-muted">Allowed EXCEL<br>max size
                                of 5 MB</small>
                            <input type="file" name="file" id="file-input" class="file-input" hidden>
                        </div>
                        <span class="text-danger small" id="fileError"></span>
                    </div>
                    <div class="text-center">
                        <button type="button" id="importBtn" class="btn btn-primary mt-2">
                            Import Purchase
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-12 col-md-12 d-none" id="tableDiv">
                <div class="d-flex justify-content-end mb-2">
                    <a href="#" class="btn btn-secondary px-4 me-2" onclick="location.reload(); return false;">Cancel</a>
                    <button class="btn btn-primary" id="finalImportBtn" disabled>
                        Final Import
                    </button>
                </div>
                <div class="table-responsive"
                    style="border: 1px solid #dee2e6;">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>PARTY NAME</th>
                                <th>PURCHASE BILL NO</th>
                                <th>PURCHASE DATE</th>
                                <th>LOCATION</th>
                                <th>NARRATION</th>
                                <th>TERMS</th>
                                <th>DUE DATE</th>
                                <th>MODE</th>
                                <th>ACCOUNT NAME</th>
                                <th>CHEQUE NO</th>
                                <th>CHEQUE DATE</th>
                                <th>CHEQUE CLEAR DATE</th>
                                <th>PAYMENT NARRATION</th>
                                <th>FREIGHT</th>
                                <th>INSURANCE</th>
                                <th>OTHER</th>
                                <th>ROUND</th>
                                <th>ITEM NAME</th>
                                <th>ITEM CODE</th>
                                <th class="text-danger">CHASSIS NO</th>
                                <th class="text-danger">ENGINE NO</th>
                                <th>PURCHASE RATE</th>
                                <th>TAX</th>
                            </tr>
                        </thead>
                        <tbody id="purchaseTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Unified Error Display Section -->
        @if(count($errorsByType) > 0)
            <div class="row animate__animated animate__fadeIn">
                <div class="col-12">
                    <!-- Loop through each error type -->
                    @foreach($errorsByType as $errorType => $errors)
                        @php
                            // Map error types to CSS classes and icons
                            $errorTypeMap = [
                                'PARTY NOT FOUND' => [
                                    'class' => 'error-type-party',
                                    'icon' => 'fa-user-xmark',
                                    'title' => 'PARTY NOT FOUND',
                                    'color' => 'warning'
                                ],
                                'ITEM NOT FOUND' => [
                                    'class' => 'error-type-item',
                                    'icon' => 'fa-box-open',
                                    'title' => 'ITEMS NOT FOUND',
                                    'color' => 'primary'
                                ],
                                'DUPLICATE CHASSIS NO' => [
                                    'class' => 'error-type-chassis',
                                    'icon' => 'fa-car-side',
                                    'title' => 'DUPLICATE CHASSIS NUMBERS DETECTED',
                                    'color' => 'danger'
                                ],
                                'DUPLICATE ENGINE NO' => [
                                    'class' => 'error-type-engine',
                                    'icon' => 'fa-gears',
                                    'title' => 'DUPLICATE ENGINE NUMBERS DETECTED',
                                    'color' => 'warning'
                                ],
                                'INVALID TERMS' => [
                                    'class' => 'error-type-terms',
                                    'icon' => 'fa-calendar-days',
                                    'title' => 'INVALID TERMS',
                                    'color' => 'danger'
                                ],
                                'VARIANT NOT FOUND' => [
                                    'class' => 'error-type-variant',
                                    'icon' => 'fa-cube',
                                    'title' => 'VARIANT NOT FOUND',
                                    'color' => 'success'
                                ],
                                'PURCHASE RATE MISMATCH' => [
                                    'class' => 'error-type-purchase_rate',
                                    'icon' => 'fa-indian-rupee-sign',
                                    'title' => 'PURCHASE RATE MISMATCH',
                                    'color' => 'warning'
                                ],
                                'TAX MISMATCH' => [
                                    'class' => 'error-type-tax',
                                    'icon' => 'fa-percent',
                                    'title' => 'TAX MISMATCH',
                                    'color' => 'info'
                                ],
                                'CREDIT DUE DATE REQUIRED' => [
                                    'class' => 'error-type-credit',
                                    'icon' => 'fa-clock',
                                    'title' => 'CREDIT DUE DATE REQUIRED',
                                    'color' => 'warning'
                                ],
                                'CASH MODE INVALID' => [
                                    'class' => 'error-type-cash',
                                    'icon' => 'fa-money-bill-wave',
                                    'title' => 'CASH MODE INVALID',
                                    'color' => 'success'
                                ],
                                'INVALID CASH ACCOUNT' => [
                                    'class' => 'error-type-cash',
                                    'icon' => 'fa-building-columns',
                                    'title' => 'INVALID CASH ACCOUNT',
                                    'color' => 'danger'
                                ],
                                'INVALID BANK MODE' => [
                                    'class' => 'error-type-bank',
                                    'icon' => 'fa-bank',
                                    'title' => 'INVALID BANK MODE',
                                    'color' => 'primary'
                                ],
                                'INVALID BANK ACCOUNT' => [
                                    'class' => 'error-type-bank',
                                    'icon' => 'fa-building-columns',
                                    'title' => 'INVALID BANK ACCOUNT',
                                    'color' => 'danger'
                                ],
                                'CHEQUE DETAILS REQUIRED' => [
                                    'class' => 'error-type-bank',
                                    'icon' => 'fa-file-invoice',
                                    'title' => 'CHEQUE DETAILS REQUIRED',
                                    'color' => 'warning'
                                ],
                                'INVALID CREDIT FIELDS' => [
                                    'class' => 'error-type-credit',
                                    'icon' => 'fa-exclamation-circle',
                                    'title' => 'INVALID CREDIT FIELDS',
                                    'color' => 'danger'
                                ],
                                'INVALID CASH EXTRA FIELDS' => [
                                    'class' => 'error-type-cash',
                                    'icon' => 'fa-exclamation-circle',
                                    'title' => 'INVALID CASH EXTRA FIELDS',
                                    'color' => 'danger'
                                ],
                                'INVALID BANK EXTRA FIELDS' => [
                                    'class' => 'error-type-bank',
                                    'icon' => 'fa-exclamation-circle',
                                    'title' => 'INVALID BANK EXTRA FIELDS',
                                    'color' => 'danger'
                                ],
                            ];

                            // Default if error type not in map
                            $errorConfig = $errorTypeMap[$errorType] ?? [
                                'class' => 'error-type-default',
                                'icon' => 'fa-triangle-exclamation',
                                'title' => $errorType,
                                'color' => 'danger'
                            ];
                        @endphp
                        
                        <!-- Error Card with unified design -->
                        <div class="card error-card {{ $errorConfig['class'] }}" style="animation: fadeIn 0.5s ease;">
                            <!-- Animated Background Effect -->
                            <div class="error-card-bg"></div>
                            
                            <!-- Header with Icon -->
                            <div class="card-header error-header">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="d-flex align-items-center">
                                        <div class="error-icon-wrapper me-3">
                                            <i class="fa-solid {{ $errorConfig['icon'] }} error-main-icon"></i>
                                        </div>
                                        <div>
                                            <h4 class="mb-0 fw-bold">
                                                <i class="fa-solid {{ $errorConfig['icon'] }} error-type-icon"></i>
                                                {{ $errorConfig['title'] }}
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="error-count-badge">
                                        <span class="badge bg-{{ $errorConfig['color'] }} rounded-pill fs-12 p-2">
                                            <i class="fa-solid fa-exclamation-circle me-2"></i>
                                            {{ $errorCounts[$errorType] ?? 0 }} Error{{ $errorCounts[$errorType] ?? 0 > 1 ? 's' : '' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Error List Container -->
                            <div class="card-body p-0">
                                <div class="accordion" id="errorAccordion{{ str_replace(' ', '', $errorType) }}">
                                    @foreach($errors as $index => $error)
                                        @php
                                            $rowData = json_decode($error->data, true);
                                            // Determine which data to highlight based on error type
                                            $highlightData = '';
                                            if (str_contains($errorType, 'PARTY')) {
                                                $highlightData = $rowData[1] ?? 'N/A';
                                            } elseif (str_contains($errorType, 'ITEM')) {
                                                $highlightData = $rowData[18] ?? 'N/A';
                                            } elseif (str_contains($errorType, 'CHASSIS')) {
                                                $highlightData = $rowData[20] ?? 'N/A';
                                            } elseif (str_contains($errorType, 'ENGINE')) {
                                                $highlightData = $rowData[21] ?? 'N/A';
                                            } elseif (str_contains($errorType, 'TERMS')) {
                                                $highlightData = $rowData[6] ?? 'N/A';
                                            } elseif (str_contains($errorType, 'PURCHASE RATE')) {
                                                $highlightData = $rowData[22] ?? 'N/A';
                                            } elseif (str_contains($errorType, 'TAX')) {
                                                $highlightData = $rowData[23] ?? 'N/A';
                                            } else {
                                                $highlightData = $error->purchaseBillNo ?? 'N/A';
                                            }
                                        @endphp
                                        
                                        <!-- Individual Error Item -->
                                        <div class="error-item border-bottom">
                                            <div class="accordion-item border-0 bg-transparent">
                                                <!-- Error Item Header (Always Visible) -->
                                                <div class="accordion-header" id="heading{{ str_replace(' ', '', $errorType) }}{{ $index }}">
                                                    <div class="p-4 d-flex align-items-center justify-content-between" 
                                                        data-bs-toggle="collapse" 
                                                        data-bs-target="#collapse{{ str_replace(' ', '', $errorType) }}{{ $index }}" 
                                                        aria-expanded="true" 
                                                        aria-controls="collapse{{ str_replace(' ', '', $errorType) }}{{ $index }}"
                                                        style="cursor: pointer;">
                                                        
                                                        <!-- Left side: Serial and Bill Info -->
                                                        <div class="d-flex align-items-center">
                                                            <div class="serial-badge me-3">
                                                                <span class="badge rounded-circle p-2">#{{ $loop->iteration }}</span>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-1 fw-semibold">SR NO: {{ $rowData[0] ?? 'N/A' }}</h6>
                                                                <p class="mb-0 text-muted fs-12">
                                                                    <i class="fa-solid fa-file-invoice me-1"></i>
                                                                    Purchase Bill: <strong>{{ $error->purchaseBillNo ?? '-' }}</strong>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Middle: Highlighted Data -->
                                                        <div class="d-flex align-items-center">
                                                            <div class="data-highlight px-3 py-2 rounded">
                                                                <i class="fa-solid {{ $errorConfig['icon'] }} me-2"></i>
                                                                <strong>{{ $highlightData }}</strong>
                                                                @if(str_contains($errorType, 'ITEM') && !empty($rowData[19]))
                                                                <div class="item-code-highlight d-inline-block ms-2">
                                                                    <i class="fa-solid fa-hashtag me-1"></i>
                                                                    {{ $rowData[19] }}
                                                                </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Right side: Toggle and Status -->
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa-solid fa-chevron-down text-muted"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Collapsible Error Details -->
                                                <div id="collapse{{ str_replace(' ', '', $errorType) }}{{ $index }}" 
                                                    class="accordion-collapse collapse" 
                                                    aria-labelledby="heading{{ str_replace(' ', '', $errorType) }}{{ $index }}" 
                                                    data-bs-parent="#errorAccordion{{ str_replace(' ', '', $errorType) }}">
                                                    
                                                    <div class="accordion-body pt-0">
                                                        <div class="row">
                                                            <!-- Error Details -->
                                                            <div class="col-md-8">
                                                                <div class="error-detail-card p-3">
                                                                    <div class="d-flex">
                                                                        <div class="error-detail-icon me-3">
                                                                            <i class="fa-solid fa-circle-info text-{{ $errorConfig['color'] }}"></i>
                                                                        </div>
                                                                        <div>
                                                                            <p class="mb-2 fw-semibold">{{ $error->errorType }}</p>
                                                                            <p class="mb-2">{{ $error->error }}</p>
                                                                            <div class="alert alert-light border mt-3">
                                                                                <div class="d-flex align-items-center">
                                                                                    <i class="fa-solid fa-lightbulb text-{{ $errorConfig['color'] }} me-2"></i>
                                                                                    <small class="text-muted">
                                                                                        @if(str_contains($errorType, 'PARTY'))
                                                                                            This party name was not found in the system. Please check the spelling or add the party to the system.
                                                                                        @elseif(str_contains($errorType, 'ITEM'))
                                                                                            This item was not found in the system inventory. Please check the item name/code or add the item to the inventory.
                                                                                        @elseif(str_contains($errorType, 'CHASSIS') || str_contains($errorType, 'ENGINE'))
                                                                                            This vehicle identifier already exists in the system. Each vehicle must have a unique identifier.
                                                                                        @elseif(str_contains($errorType, 'TERMS'))
                                                                                            The payment terms entered are invalid or not recognized in the system. Please use valid payment terms like "Credit", "Cash", "Bank".
                                                                                        @elseif(str_contains($errorType, 'RATE') || str_contains($errorType, 'TAX'))
                                                                                            The value entered does not match the master data. Please verify the correct value.
                                                                                        @else
                                                                                            Please check the data and correct the error before proceeding.
                                                                                        @endif
                                                                                    </small>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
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

    document.addEventListener('DOMContentLoaded', function() {
        const fileDropArea = document.getElementById('file-drop-area');
        const fileInput = document.getElementById('file-input');

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileDropArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Highlight drop area when a file is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            fileDropArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileDropArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            fileDropArea.classList.add('is-dragover');
        }

        function unhighlight() {
            fileDropArea.classList.remove('is-dragover');
        }

        // Handle dropped files
        fileDropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        // Handle file selection from click
        fileDropArea.addEventListener('click', function() {
            fileInput.click();
        });

        fileInput.addEventListener('change', function() {
            const files = this.files;
            handleFiles(files);
        });

        function handleFiles(files) {
            // You can add logic here to process the files
            // e.g., display file names, preview images, or upload them
            if (files.length > 0) {
                console.log("Files received:", files);
                // Example: Displaying file names
                const fileList = document.createElement('div');
                fileList.className = 'mt-3 text-start';
                for (const file of files) {
                    const p = document.createElement('p');
                    p.textContent = `• ${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
                    fileList.appendChild(p);
                }
                fileDropArea.appendChild(fileList);
            }
        }
    });


    $('#importBtn').on('click', function() {

        $('#fileError').text('');
        let fileInput = $('#file-input')[0];

        // File validation
        if (fileInput.files.length === 0) {
            $('#fileError').text('Please select Excel file');
            return;
        }

        let formData = new FormData();
        formData.append('file', fileInput.files[0]);

        $.ajax({
            url: "{{ route('purchase-import-preview') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend() {
                $('#importBtn').prop('disabled', true).text('Processing...');
            },
            success(res) {

                $('#formDiv').addClass('d-none');
                $('#tableDiv').removeClass('d-none');

                $('#purchaseTableBody').empty();
                $('#finalImportBtn').prop('disabled', false);

                let rows = res.data.slice(1); // skip header

                // ===============================
                // 1️⃣ DUPLICATE CHASSIS / ENGINE
                // ===============================
                let chassisMap = {};
                let engineMap = {};

                rows.forEach(row => {
                    let chassis = (row[20] ?? '').toString().trim().toUpperCase();
                    let engine = (row[21] ?? '').toString().trim().toUpperCase();

                    if (chassis) chassisMap[chassis] = (chassisMap[chassis] || 0) + 1;
                    if (engine) engineMap[engine] = (engineMap[engine] || 0) + 1;
                });

                let hasDuplicate = false;

                // ===============================
                // 2️⃣ PURCHASE BILL NO MISMATCH
                // ===============================
                const billNoIndex = 2;

                const skipCompareCols = [
                    0, // SR NO
                    18, // ITEM NAME
                    19, // ITEM CODE
                    20, // CHASSIS NO
                    21, // ENGINE NO
                    22, // PURCHASE RATE
                    23 // TAX
                ];

                let billGroups = {};
                rows.forEach((row, index) => {
                    let billNo = (row[billNoIndex] ?? '').toString().trim();
                    if (!billNo) return;

                    if (!billGroups[billNo]) billGroups[billNo] = [];
                    billGroups[billNo].push({
                        row,
                        index
                    });
                });

                let mismatchMap = {};
                let hasMismatch = false;

                Object.values(billGroups).forEach(group => {
                    if (group.length < 2) return;

                    let baseRow = group[0].row;

                    group.forEach(item => {
                        let rowIndex = item.index;
                        let row = item.row;

                        if (!mismatchMap[rowIndex]) mismatchMap[rowIndex] = {};

                        row.forEach((cell, colIndex) => {
                            if (skipCompareCols.includes(colIndex)) return;

                            let baseVal = (baseRow[colIndex] ?? '').toString().trim().toUpperCase();
                            let curVal = (cell ?? '').toString().trim().toUpperCase();

                            if (baseVal !== curVal) {
                                mismatchMap[rowIndex][colIndex] = true;
                                hasMismatch = true;
                            }
                        });
                    });
                });

                // ===============================
                // 3️⃣ RENDER TABLE
                // ===============================
                rows.forEach((row, index) => {

                    let chassis = (row[20] ?? '').toString().trim().toUpperCase();
                    let engine = (row[21] ?? '').toString().trim().toUpperCase();

                    let chassisClass = '';
                    let engineClass = '';

                    if (chassis && chassisMap[chassis] > 1) {
                        chassisClass = 'duplicate-cell';
                        hasDuplicate = true;
                    }

                    if (engine && engineMap[engine] > 1) {
                        engineClass = 'duplicate-cell';
                        hasDuplicate = true;
                    }

                    let mismatch = mismatchMap[index] || {};

                    let tr = `<tr>
                    <td>${row[0] ?? ''}</td>
                    <td class="${mismatch[1] ? 'mismatch-cell' : ''}">${row[1] ?? ''}</td>
                    <td>${row[2] ?? ''}</td>
                    <td class="${mismatch[3] ? 'mismatch-cell' : ''}">${row[3] ?? ''}</td>
                    <td class="${mismatch[4] ? 'mismatch-cell' : ''}">${row[4] ?? ''}</td>
                    <td class="${mismatch[5] ? 'mismatch-cell' : ''}">${row[5] ?? ''}</td>
                    <td class="${mismatch[6] ? 'mismatch-cell' : ''}">${row[6] ?? ''}</td>
                    <td class="${mismatch[7] ? 'mismatch-cell' : ''}">${row[7] ?? ''}</td>
                    <td class="${mismatch[8] ? 'mismatch-cell' : ''}">${row[8] ?? ''}</td>
                    <td class="${mismatch[9] ? 'mismatch-cell' : ''}">${row[9] ?? ''}</td>
                    <td class="${mismatch[10] ? 'mismatch-cell' : ''}">${row[10] ?? ''}</td>
                    <td class="${mismatch[11] ? 'mismatch-cell' : ''}">${row[11] ?? ''}</td>
                    <td class="${mismatch[12] ? 'mismatch-cell' : ''}">${row[12] ?? ''}</td>
                    <td class="${mismatch[13] ? 'mismatch-cell' : ''}">${row[13] ?? ''}</td>
                    <td class="${mismatch[14] ? 'mismatch-cell' : ''}">${row[14] ?? ''}</td>
                    <td class="${mismatch[15] ? 'mismatch-cell' : ''}">${row[15] ?? ''}</td>
                    <td class="${mismatch[16] ? 'mismatch-cell' : ''}">${row[16] ?? ''}</td>
                    <td class="${mismatch[17] ? 'mismatch-cell' : ''}">${row[17] ?? ''}</td>
                    <td>${row[18] ?? ''}</td>
                    <td>${row[19] ?? ''}</td>
                    <td class="${chassisClass}">${chassis}</td>
                    <td class="${engineClass}">${engine}</td>
                    <td>${row[22] ?? ''}</td>
                    <td>${row[23] ?? ''}</td>
                </tr>`;

                    $('#purchaseTableBody').append(tr);
                });

                // ===============================
                // 4️⃣ FINAL BUTTON RULE
                // ===============================
                if (hasDuplicate || hasMismatch) {
                    $('#finalImportBtn').prop('disabled', true);
                    toastr.error('Fix duplicate or mismatch data before final import');
                }
            },
            error(xhr) {
                if (xhr.status === 422) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('Something went wrong');
                }
            },
            complete() {
                $('#importBtn').prop('disabled', false).text('Import Purchase');
            }
        });
    });

    $('#finalImportBtn').on('click', function() {

        if ($(this).prop('disabled')) return;

        let fileInput = $('#file-input')[0];

        if (fileInput.files.length === 0) {
            toastr.error('Excel file missing');
            return;
        }

        let formData = new FormData();
        formData.append('file', fileInput.files[0]);

        $.ajax({
            url: "{{ route('purchase-import-store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend() {
                $('#finalImportBtn').prop('disabled', true).text('Validating...');
            },
            success(res) {
                toastr.success(res.message);
                location.reload(); // or redirect
            },
            error(xhr) {
                if (xhr.status === 422) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('Import failed');
                }
                location.reload(); // or redirect
            },
            complete() {
                $('#finalImportBtn').prop('disabled', false).text('Final Import');
            }
        });
    });

    $('#exportExcelBtn').on('click', function () {

        const type = $(this).data('type');

        const form = $('<form>', {
            method: 'POST',
            action: "{{ route('export.excel') }}"
        });

        form.append(`@csrf`);
        form.append(`<input type="hidden" name="type" value="${type}">`);

        $('body').append(form);
        form.submit();
        form.remove();
    });
</script>
@endpush