@extends('employee.layouts.app')
@section('title', 'Accessories Request')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Accessories Request</div>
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

        </div>

        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="paymentReportTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>Quotation No</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Number of Accessories</th>
                                <th>Action</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add more rows as needed -->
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
    if ($.fn.DataTable.isDataTable('#paymentReportTable')) {
        $('#paymentReportTable').DataTable().destroy();
    }

    let columns = [
        { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
    ];

    columns.push(
        { data: "accountName" },
        { data: "mobileNo" },
        { data: "quotationNo" },
        { data: "modelName" },
        { data: "variantName" },
        { data: "colourName" },
        { data: "chassisNo" },
        { data: "totalAccessories" },
        { data: null, orderable:false, searchable:false,
            render: (data, type, row) => {
                return `
                    <a class="p-2 me-2" href="#">
                        <i data-feather="eye" class="feather-eye"></i>
                    </a>`;
            }
        },
        {
            data: 'status',
            name: 'status',
            className: 'text-center',
            render: function (status) {

                let badge = 'bg-secondary';   // default

                if (status === 'Pending') badge = 'bg-warning';
                else if (status === 'Sold') badge = 'bg-success';

                return `<span class="badge ${badge}">${status}</span>`;
            }
        },
    );
    
    // DataTable (shows categoryName returned by server)
    const table = $('#paymentReportTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employee.storemanager.accessories-request.data') }}",
        columns: columns,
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
