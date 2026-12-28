@extends('layouts.app')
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
                <a href="{{ route('create-job-card') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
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
                                <th>Gate Pass No</th>
                                <th>Status</th>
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
            ajax: "{{ route('job-card.data') }}",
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
                        const viewUrl = "{{ route('job-card.view', ':id') }}".replace(':id', enc);
                        const editUrl = "{{ route('job-card.edit', ':id') }}".replace(':id', enc);
                        const pdfUrl  = "{{ route('job-card.pdf', ':id') }}".replace(':id', enc);

                        return `<div class="edit-delete-action d-flex justify-content-center gap-1">
                                    <a class="btn p-2" href="${viewUrl}" title="View"><i class="ti ti-eye"></i></a>
                                    ${row.canEdit
                                        ? `<a class="btn p-2" href="${editUrl}" title="Edit"><i class="ti ti-edit"></i></a>`
                                        : ''}
                                    <a class="btn p-2" href="${pdfUrl}" target="_blank" title="Print"><i class="ti ti-printer"></i></a>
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
                {
                    data: 'gatePassNo',
                    name: 'gatePassNo'
                },
                {
                    data: 'status',
                    orderable: false,
                    render: (status) => status
                        ? $('<span class="badge">').addClass(status === 'Closed' ? 'bg-success' : 'bg-warning text-dark').text(status)[0].outerHTML
                        : ''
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

        @if(session('error'))
            toastr.error(@json(session('error')));
        @endif

        // refresh
        $('#refreshBtn').on('click', function() {
            table.ajax.reload(null, false);
        });

    }); // end ready
</script>
@endpush