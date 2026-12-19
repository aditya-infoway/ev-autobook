@extends('layouts.app')
@section('title', 'Branch Wise Lead Report')

@section('content')
<style>
    #branchLeadTable thead th,
    #branchLeadTable tbody td,
    #branchLeadTable tfoot td {
        text-align: center;
        border: 1px solid #ccc;
        white-space: nowrap;
        vertical-align: middle;
    }
    #branchLeadTable thead th { color: #000; font-weight: 700; }
    #branchLeadTable tbody td.col-branch { text-align: left; font-weight: 600; }
    #branchLeadTable tfoot td { font-weight: 700; }
    #branchLeadTable .eye-link { color: #E20A17; font-size: 20px; margin-left: 6px; text-decoration: none; }
    #branchLeadTable .eye-link:hover { opacity: .7; }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">

        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Branch Wise Lead Report</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a href="javascript:void(0);" id="btnExportExcel" title="Excel">
                        <img src="assets/img/icons/excel.svg" alt="img">
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0);" id="btnRefresh" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div id="tableLoader" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Loading report…</p>
                </div>

                <div class="table-responsive" id="tableWrapper" style="display:none;">
                    <table class="table table-bordered mb-0" id="branchLeadTable">
                        <thead id="tableHead"></thead>
                        <tbody id="tableBody"></tbody>
                        <tfoot id="tableFoot"></tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

$(document).ready(function () {
    loadReport();

    $('#btnRefresh').on('click', loadReport);

    $('#btnExportExcel').on('click', function () {
        const wb = XLSX.utils.table_to_book(document.getElementById('branchLeadTable'), { sheet: 'Branch Wise Lead' });
        XLSX.writeFile(wb, 'Branch_Wise_Lead_Report.xlsx');
    });
});

function loadReport() {
    $('#tableLoader').show();
    $('#tableWrapper').hide();

    $.get('{{ route("branch-wise-lead.data") }}', function (res) {
        buildTable(res);
        $('#tableLoader').hide();
        $('#tableWrapper').show();
    }).fail(function () {
        $('#tableLoader').html('<p class="text-danger py-3 px-3">Failed to load data. Please refresh.</p>');
    });
}

const DETAILS_URL = '{{ route("branch-wise-lead.details") }}';

function eyeLink(encBranch, encStatus) {
    const url = DETAILS_URL
        + '?branch=' + encodeURIComponent(encBranch)
        + '&status=' + encodeURIComponent(encStatus);
    return $('<a>')
        .addClass('eye-link')
        .attr({ href: url, title: 'View Details' })
        .html('<i class="ti ti-eye"></i>');
}

function countCell(qty, encBranch, encStatus) {
    const $td = $('<td>');
    $td.append($('<span>').text(qty));
    if (qty > 0) {
        $td.append(eyeLink(encBranch, encStatus));
    }
    return $td;
}

function buildTable(res) {
    const statuses    = res.statuses;
    const encStatuses = res.encStatuses;
    const $head = $('#tableHead').empty();
    const $body = $('#tableBody').empty();
    const $foot = $('#tableFoot').empty();

    // Header
    const $hr = $('<tr>');
    $hr.append($('<th>').text('Sr No'));
    $hr.append($('<th>').text('Branch'));
    $hr.append($('<th>').text('Total Lead'));
    statuses.forEach(st => $hr.append($('<th>').text(st)));
    $head.append($hr);

    // Body
    res.rows.forEach(function (row) {
        const $tr = $('<tr>');
        $tr.append($('<td>').text(row.srNo));
        $tr.append($('<td>').addClass('col-branch').text(row.branchName));

        // Total lead (status = ALL)
        const $totalTd = countCell(row.total, row.encBranchId, encStatuses['__ALL__']);
        $totalTd.css('font-weight', '700');
        $tr.append($totalTd);

        // Status wise
        statuses.forEach(function (st) {
            $tr.append(countCell(row.statuses[st] || 0, row.encBranchId, encStatuses[st]));
        });

        $body.append($tr);
    });

    // Footer
    const $fr = $('<tr>');
    $fr.append($('<td>').attr('colspan', 2).text('TOTAL'));
    $fr.append($('<td>').text(res.grandTotal));
    statuses.forEach(st => $fr.append($('<td>').text(res.colTotals[st] || 0)));
    $foot.append($fr);
}
</script>
@endpush