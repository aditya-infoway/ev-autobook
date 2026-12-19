@extends('employee.layouts.app')
@section('title', 'Create Account')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Create Account</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.teamleader.user-create-account.add') }}" class="btn btn-primary"><i
                        class="ti ti-circle-plus me-1"></i>Create Account</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable mb-0 table-bordered" id="createAccoutnTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th class="no-sort text-center">Action (View)</th>
                                <th>Account Name</th>
                                <th>Group</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Number</th>
                                <!-- <th>Opening Balance</th>
                                <th>Current Balance</th> -->
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#createAccoutnTable')) {
        $('#createAccoutnTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#createAccoutnTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.teamleader.create-account.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    if (row.can_edit) {
                        return `
                            <div class="edit-delete-action">
                            <a class="me-2 p-2" href="/employee/team-leader/user-create-account/edit/${enc}">
                                <i data-feather="edit"></i>
                            </a>
                            </div>`;
                    }

                    return '';
                }
            },
            { data: 'accountName', name: 'accountName' },
            { data: 'groupName', name: 'groupName' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-start',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div class="wrap-250"> ${row.address1}</div>
                    `;
                }
            },
            { data: 'cityName', name: 'cityName' },
            { data: 'stateName', name: 'stateName' },
            { data: 'mobileNo', name: 'mobileNo' },
            // { data: 'openingBalance', name: 'openingBalance' },
            // { data: 'currentBalance', name: 'currentBalance' },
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


}); // end ready
</script>
@endpush
