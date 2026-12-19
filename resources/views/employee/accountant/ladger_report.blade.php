@extends('employee.layouts.app')
@section('title', 'Ledger Report')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Ledger Report</div>
                </div>
            </div>
            <div class="module-toggle me-2 mb-2">
                    <input type="radio" id="mod_all" name="ledgerType" value="all">
                    <input type="radio" id="mod_sales" name="ledgerType" value="ledger" checked>
                    <input type="radio" id="mod_workshop" name="ledgerType" value="default">

                    <div class="toggle-bg"></div>

                    <label for="mod_all">All</label>
                    <label for="mod_sales">Ledger</label>
                    <label for="mod_workshop">Default</label>
                </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf" id="exportPDFBtn" data-type="ledger-report">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="ledger-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="bankPaymentTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Account Name</th>
                                <th>Group</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Closing Balance</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /product list -->
    </div>

</div>

<div class="modal fade" id="ledger-report-modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Ledger Report</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="variant-list.html">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="grn-record-date" class="form-label">From Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" id="fromDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="grn-record-date" class="form-label">To Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker" id="toDate" placeholder="Select Date">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Display Type</label>
                            <select class="form-select">
                                <option value="">Select Display Type</option>
                                <option value="type1">Type 1</option>
                                <option value="type2">Type 2</option>
                                <option value="type3">Type 3</option>
                                <!-- Add more options as needed -->
                            </select>
                        </div>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="viewLedgerBtn">OK</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    function setFinancialYearDates() {
        const today = new Date();

        let fyYear;
        if (today.getMonth() + 1 >= 4) {
            // April or later → current year
            fyYear = today.getFullYear();
        } else {
            // Jan–Mar → previous year
            fyYear = today.getFullYear() - 1;
        }

        // Format: DD-MM-YYYY
        const fromDate = `01-04-${fyYear}`;

        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const yyyy = today.getFullYear();
        const toDate = `${dd}-${mm}-${yyyy}`;

        // Set values
        $('#fromDate').val(fromDate); // From Date
        $('#toDate').val(toDate);   // To Date
    }

    // When modal opens
    $('#ledger-report-modal').on('shown.bs.modal', function () {
        setFinancialYearDates();
    });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#bankPaymentTable')) {
        $('#bankPaymentTable').DataTable().destroy();
    }

    let ledgerType = 'ledger';

    // DataTable (shows categoryName returned by server)
    const table = $('#bankPaymentTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.accountant.ladger.data') }}",
            data: function (d) {
                d.ledgerType = ledgerType;   // 👈 send to backend
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'accountName', name: 'accountName' },
            { data: 'groupName', name: 'groupName' },
            { 
                data: 'address1', 
                name: 'address1',
                render: function(data) {
                    return `<div style="white-space: normal; word-break: break-word;">${data ?? ''}</div>`;
                }
            },
            { data: 'cityName', name: 'cityName' },
            { data: 'stateName', name: 'stateName' },
            { data: 'currentBalance', name: 'currentBalance' },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="view-details-action">
                        <a data-bs-toggle="modal"
                            data-bs-target="#ledger-report-modal" class="p-2 me-2"
                            href="javascript:void(0);">
                            <i data-feather="eye" class="feather-eye"></i>
                        </a>
                    </div>`;
              }
            }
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

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

    /* TOGGLE CHANGE */
    $('input[name="ledgerType"]').on('change', function () {
        ledgerType = this.value;
        table.ajax.reload();   // 👈 reload datatable
    });

    // Store selected account when eye icon is clicked
    let selectedEncryptedId = null;

    $(document).on('click', '.view-details-action a', function () {
        const rowData = $('#bankPaymentTable').DataTable().row($(this).parents('tr')).data();
        selectedEncryptedId = rowData.encrypted_id;
    });

    // When OK is clicked in modal
    $('#viewLedgerBtn').on('click', function () {
        const fromDate = $('#fromDate').val();
        const toDate   = $('#toDate').val();
        
        if (!fromDate || !toDate) {
            window.toastr?.error('Please select both From Date and To Date');
            return;
        }

        if (!selectedEncryptedId) {
            window.toastr?.error('No account selected');
            return;
        }

        // Optional: get display type
        const displayType = $('select.form-select').val() || '';

        // Build URL
        let url = `{{ route('employee.accountant.ladger.details', ':id') }}`
                    .replace(':id', selectedEncryptedId);

        url += `?from=${encodeURIComponent(fromDate)}&to=${encodeURIComponent(toDate)}`;
        if (displayType) {
            url += `&type=${encodeURIComponent(displayType)}`;
        }

        // console.log("URL=",url);
        
        window.location.href = url;
    });


}); // end ready
</script>
@endpush
