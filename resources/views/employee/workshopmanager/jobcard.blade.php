@extends('employee.layouts.app')
@section('title', 'Job Card')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Job Card</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.workshopmanager.create-job-card') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Job Card</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="jobcardTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Party Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>Job Card No</th>
                                <th>Job Card Date</th>
                                <th>Job Card Time</th>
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

@endsection

@push('scripts')

<script>
    $(function() {

        // CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#jobcardTable')) {
            $('#jobcardTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#jobcardTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('employee.workshopmanager.job-card.data') }}",
            columns: [{
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-center action-table-data',
                    render: (data, type, row) => {
                        const enc = row.encrypted_id;
                        const pdfUrl = "{{ route('employee.workshopmanager.job-card.pdf', ':id') }}";
                        const url = pdfUrl.replace(':id', enc);
                        return `<div class="edit-delete-action">
                                    <a class="p-2" href="/employee/workshop-manager/job-card/${enc}">
                                        <i data-feather="eye"></i>
                                    </a>
                                    <a class="p-2 print-btn ms-2" href="${url}" target="_blank">
                                        <i data-feather="printer"></i>
                                    </a>
                                </div>`;
                    }
                },
                {
                    data: 'accountName',
                    name: 'accountName'
                },
                {
                    data: 'mobileNo',
                    name: 'mobileNo'
                },
                {
                    data: 'cityName',
                    name: 'cityName'
                },
                {
                    data: 'jobCardNo',
                    name: 'jobCardNo'
                },
                {
                    data: 'jobCardDate',
                    name: 'jobCardDate'
                },
                {
                    data: 'jobCardTime',
                    name: 'jobCardTime'
                },
            ],
            order: [
                [0, 'desc']
            ],
            pageLength: 15,
            lengthMenu: [15,30,50,70,100],
            language: {
                processing: '<div class="spinner-border text-primary" role="status"></div>',
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                lengthMenu: "Row Per Page _MENU_",
                paginate: {
                    next: '<i class="ti ti-chevron-right"></i>',
                    previous: '<i class="ti ti-chevron-left"></i>'
                }
            },
            drawCallback: function() {
                if (typeof feather !== 'undefined') feather.replace();
            }
        });

        // refresh
        $('#refreshBtn').on('click', function() {
            table.ajax.reload(null, false);
        });

    }); // end ready
</script>
@endpush