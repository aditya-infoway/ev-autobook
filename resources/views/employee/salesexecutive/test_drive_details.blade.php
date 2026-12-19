@extends('employee.layouts.app')
@section('title', 'Test Drive Details')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Test Drive Details</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                        <i class="ti ti-refresh"></i>
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                        <i class="ti ti-chevron-up"></i>
                    </a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('employee.salesexecutive.test-drive') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

        <!-- Product List -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="testDriveTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Lead Id</th>
                                <th>Cus. Name</th>
                                <th>Number</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Test Drive Date</th>
                                <th>Test Drive From Time</th>
                                <th>Test Drive To Time</th>
                                <th>Duration</th>
                                <th>Vehicle Speedometer Running</th>
                                <th>Licence No</th>
                                <th>Feedback</th>
                                <th>Place of Test Drive</th>
                                <th>Remarks</th>
                                <th>Created By</th>
                                <th>Created Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- /Product List -->
    </div>
</div>
@endsection

@push('scripts')
<script>
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

     // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#testDriveTable')) {
        $('#testDriveTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#testDriveTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('employee.salesexecutive.test-drive-details.data') }}",
            type: "GET",
            data: {
                modelsId: "{{ $modelsId }}",
                variantId: "{{ $variantId }}",
                colourId: "{{ $colourId }}"
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "quotationNo" },
            { data: "customerName" },
            { data: "mobileNo" },
            { data: "cityName" },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "testDriveDate" },
            { data: "testDriveFromTime" },
            { data: "testDriveToTime" },
            { data: "testDriveDuration" },
            { data: "vehicleSpeedometerRunning" },
            { data: "licenceNo" },
            { data: "testDriveFeedback" },
            { data: "testDrivePlace" },
            { data: "testDriveRemarks" },
            { data: "createdByName" },
            { data: "createdType" },
            {
                data: 'status',
                name: 'status',
                className: 'text-center',
                render: function (status) {

                    let badge = 'bg-secondary';   // default

                    if (status === 'Pending') badge = 'bg-warning';
                    else if (status === 'Lost') badge = 'bg-danger';
                    else if (status === 'Sold') badge = 'bg-success';

                    return `<span class="badge ${badge}">${status}</span>`;
                }
            },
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


</script>
@endpush