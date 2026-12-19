@extends('employee.layouts.app')
@section('title', 'Appointment')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Appointment</div>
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
                <a href="{{ route('employee.workshopmanager.appointment-entry') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Appointment</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="appointmentTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Party Name</th>
                                <th>Mobile No</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Invoice Date</th>
                                <th>Registration No</th>
                                <th>Visit Date</th>
                                <th>Visit Time</th>
                                <th>Appointment Date & Time</th>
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
        if ($.fn.DataTable.isDataTable('#appointmentTable')) {
            $('#appointmentTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#appointmentTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('employee.workshopmanager.appointment.data') }}",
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
                        return ``;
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
                    data: 'modelName',
                    name: 'modelName'
                },
                {
                    data: 'variantName',
                    name: 'variantName'
                },
                {
                    data: 'colourName',
                    name: 'colourName'
                },
                {
                    data: 'chassisNo',
                    name: 'chassisNo'
                },
                {
                    data: 'invoiceDate',
                    name: 'invoiceDate'
                },
                {
                    data: 'registrationNo',
                    name: 'registrationNo'
                },
                {
                    data: 'visitDate',
                    name: 'visitDate'
                },
                {
                    data: 'visitTime',
                    name: 'visitTime'
                },
                {
                    data: 'appointmentDateTime',
                    name: 'appointmentDateTime'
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