@extends('layouts.app')
@section('title', 'Sold Out Stock')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                   <div class="section-title mb-2">Sold Stock Register</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="assets/img/icons/pdf.svg" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="assets/img/icons/excel.svg" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <!-- <div class="page-btn">
                <a href="purchase_entry" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Stock</a>
            </div> -->
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="stockTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Customer Name</th>
                                <th>MobileNo</th>
                                <th>Q. No</th>
                                <th>Item Name</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>MU Number</th>
                                <th>MFG Date</th>
                                <th>Chassis Number</th>
                                <th>Engine Number</th>
                                <th>Key Number</th>
                                <th>Battery Make</th>
                                <th>Battery Number</th>
                                <th>FR</th>
                                <th>PR</th>
                                <th>Invoice DAte</th>
                                <th>Invoice No</th>
                                <th>Created By</th>
                                <th>Created Type</th>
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
    if ($.fn.DataTable.isDataTable('#stockTable')) {
        $('#stockTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#stockTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('sold-out-stock.data') }}",
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'accountName', name: 'accountName' },
            { data: 'mobileNo', name: 'mobileNo' },
            { data: 'quotationNo', name: 'quotationNo' },
            { data: 'itemName', name: 'itemName' },
            { data: 'modelName', name: 'modelName' },
            { data: 'variantName', name: 'variantName' },
            { data: 'colourName', name: 'colourName' },
            { data: 'muNo', name: 'muNo' },
            { data: 'mfgDate', name: 'mfgDate' },
            { data: 'chassisNo', name: 'chassisNo' },
            { data: 'engineNo', name: 'engineNo' },
            { data: 'keyNo', name: 'keyNo' },
            { data: 'batteryMake', name: 'batteryMake' },
            { data: 'batteryNo', name: 'batteryNo' },
            { data: 'fr', name: 'fr' },
            { data: 'pr', name: 'pr' },
            { data: 'invoiceDate', name: 'invoiceDate' },
            { data: 'invoiceNo', name: 'invoiceNo' },
            { data: 'companyName', name: 'companyName' },
            { data: 'createdType', name: 'createdType' },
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