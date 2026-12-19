@extends('layouts.app')
@section('title', 'Purchase Order List')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Purchase Order List</div>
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
                <a href="{{ route('purchase-order') }}" class="btn btn-primary px-4"><i class="ti ti-arrow-left"></i> Back</a>
            </div>
        </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="purchaseTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                 <th>Lead Id</th>
                                <th>Cus. Name</th>
                                <th>Number</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Ex.pu. Date</th>
                                <th>Souce</th>
                                <th>Profession</th>
                                <th>Booking Date</th>
                                <th>Lead Status</th>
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
    if ($.fn.DataTable.isDataTable('#purchaseTable')) {
        $('#purchaseTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
     const table = $('#purchaseTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('purchase-order-details.data') }}",
            type: "GET",
            data: {
                colourId: "{{ $colourId }}",
                qty: "{{ $qty }}"
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: "quotationNo" },
            { data: "accountName" },
            { data: "mobileNo" },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "expectedPurchaseDate" },
            { data: "source" },
            { data: "professionName" },
            { data: "bookingDate" },
            {
                data: "leadStatus",
                className: "text-center",
                render: function (status) {

                    let badge = "bg-secondary"; // default

                    switch(status) {
                        case "Hot":
                            badge = "bg-warning";
                            break;
                        case "Booked":
                            badge = "bg-secondary";
                            break;
                    }

                    return `<span class="badge ${badge}">${status}</span>`;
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

</script>
@endpush
