@extends('branch.layouts.app')
@section('title', 'Scheme')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Scheme</div>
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
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="schemeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Description Scheme</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Scheme Type</th>
                                <th>Scheme Amount</th>
                                <th>From Date</th>
                                <th>To Date</th>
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
        if ($.fn.DataTable.isDataTable('#schemeTable')) {
            $('#schemeTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#schemeTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('branch.scheme.data') }}",
            columns: [
                {
                    data: null, orderable: false, searchable: false,
                    render: function (d, t, r, m) { return m.row + m.settings._iDisplayStart + 1; }
                },
                { data: 'descriptionScheme', name: 'descriptionScheme' },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-start',
                    render: (data, type, row) => {
                        return `
                            <div class="wrap-250"> ${row.modelName}</div>
                        `;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-start',
                    render: (data, type, row) => {
                        return `
                            <div class="wrap-250"> ${row.variantName}</div>
                        `;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-start',
                    render: (data, type, row) => {
                        return `
                            <div class="wrap-250"> ${row.colourName}</div>
                        `;
                    }
                },
                { data: 'schemeTypeName', name: 'schemeTypeName' },
                { data: 'schemeAmount',   name: 'schemeAmount' },
                { data: 'fromDate',       name: 'fromDate' },
                { data: 'toDate',         name: 'toDate' },
                {
                    data: 'status', name: 'status', className: 'text-center',
                    render: function (d) {
                        return '<span class="badge ' + (d === 'Active' ? 'bg-success' : 'bg-danger') + '">' + d + '</span>';
                    }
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