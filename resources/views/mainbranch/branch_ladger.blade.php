@extends('mainbranch.layouts.app')
@section('title', 'Branch Ledger')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Branch Ledger</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="branchLedgerTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Branch Code</th>
                                <th>Branch Name</th>
                                <th>Owner Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Closing Balance</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="branch-ledger-modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title"><h4>Branch Ledger</h4></div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">From Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" id="fromDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">To Date</label>
                        <div class="input-group">
                            <input type="text" class="form-control datepicker" id="toDate" placeholder="Select Date">
                            <span class="input-group-text calendar-icon"><i class="fa-solid fa-calendar"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="viewLedgerBtn">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {

    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    function setFinancialYearDates() {
        const today = new Date();
        const fyYear = (today.getMonth() + 1 >= 4) ? today.getFullYear() : today.getFullYear() - 1;
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        $('#fromDate').val(`01-04-${fyYear}`);
        $('#toDate').val(`${dd}-${mm}-${today.getFullYear()}`);
    }

    $('#branch-ledger-modal').on('shown.bs.modal', setFinancialYearDates);

    if ($.fn.DataTable.isDataTable('#branchLedgerTable')) {
        $('#branchLedgerTable').DataTable().destroy();
    }

    const table = $('#branchLedgerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('main-branch.branch-ladger.data') }}" },
        columns: [
            { data: null, orderable: false, searchable: false,
              render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1 },
            { data: 'branchCode',     name: 'branchCode' },
            { data: 'branchName',     name: 'branchName' },
            { data: 'accountName',    name: 'accountName' },
            { data: 'mobileNo',       name: 'mobileNo' },
            { data: 'cityName',       name: 'cityName' },
            { data: 'stateName',      name: 'stateName' },
            { data: 'closingBalance', name: 'closingBalance', orderable: false, searchable: false },
            { data: null, orderable: false, searchable: false, className: 'text-center action-table-data',
              render: () => `
                <div class="view-details-action">
                    <a data-bs-toggle="modal" data-bs-target="#branch-ledger-modal" class="p-2 me-2" href="javascript:void(0);">
                        <i data-feather="eye" class="feather-eye"></i>
                    </a>
                </div>`
            }
        ],
        order: [[2, 'asc']],
        pageLength: 15,
        lengthMenu: [15, 30, 50, 70, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function () {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    $('#refreshBtn').on('click', function () { table.ajax.reload(null, false); });

    let selectedEncryptedId = null;

    $(document).on('click', '.view-details-action a', function () {
        const rowData = table.row($(this).parents('tr')).data();
        selectedEncryptedId = rowData.encrypted_id;
    });

    $('#viewLedgerBtn').on('click', function () {
        const fromDate = $('#fromDate').val();
        const toDate   = $('#toDate').val();

        if (!fromDate || !toDate) { window.toastr?.error('Please select both From Date and To Date'); return; }
        if (!selectedEncryptedId) { window.toastr?.error('No branch selected'); return; }

        let url = `{{ route('main-branch.branch-ladger.details', ':id') }}`.replace(':id', selectedEncryptedId);
        url += `?from=${encodeURIComponent(fromDate)}&to=${encodeURIComponent(toDate)}`;
        window.location.href = url;
    });

});
</script>
@endpush