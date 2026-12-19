@extends('branch.layouts.app')
@section('title', 'Create Broker')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Create Broker</div>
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
                    <table class="table datatable table-bordered" id="brokerTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Broker Name</th>
                                <th>Mobile No</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>Address</th>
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
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });


    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#brokerTable')) {
        $('#brokerTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#brokerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('branch.create-broker.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'brokerName', name: 'brokerName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'email', name: 'email' },
            { data: 'city', name: 'city' },
            { data: 'address', name: 'address' },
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
