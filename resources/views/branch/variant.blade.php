@extends('branch.layouts.app')
@section('title', 'Variant')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Variant</div>
                </div>
            </div>
            <ul class="table-top-head">
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" id="refreshBtn" title="Refresh"><i class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="variantTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Variant Name</th>
                                <th>Model</th>
                                <th>Subsidy</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<!-- jQuery Validate CDN -->
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {
    // setup CSRF for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#variantTable')) {
        $('#variantTable').DataTable().destroy();
    }

    // DataTable initialization
    window.table = $('#variantTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('branch.variant.data') }}",
            type: 'GET',
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'variantName', name: 'variantName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'subsidy', name: 'subsidy' },
            { data: 'status', name: 'status', className:'text-center', render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>` },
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

});
</script>
@endpush
