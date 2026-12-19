@extends('employee.layouts.app')
@section('title', 'Gate Pass Out')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Gate Pass Out</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <select class="form-select" id="searchField" style="min-width:190px;">
                        <option value="gatePassNo">Gate Pass No</option>
                        <option value="gatePassDate">In Date</option>
                        <option value="gatePassTime">In Time</option>
                        <option value="gatePassOutDate">Out Date</option>
                        <option value="gatePassOutTime">Out Time</option>
                        <option value="customerName">Customer Name</option>
                        <option value="mobileNo">Mobile No</option>
                        <option value="outName">Out Name</option>
                        <option value="outMobileNo">Out Mobile No</option>
                        <option value="modelName">Model</option>
                        <option value="variantName">Variant</option>
                        <option value="colourName">Colour</option>
                        <option value="chassisNo">Chassis No</option>
                        <option value="batteryNo">Battery No</option>
                        <option value="motorNo">Motor No</option>
                        <option value="chargerNo">Charger No</option>
                        <option value="registrationNo">Registration No</option>
                        <option value="invoiceGenerated">Invoice Generated</option>
                        <option value="paymentReceived">Payment Received</option>
                        <option value="serviceTechnicianRemark">Service Technician Remark</option>
                        <option value="workshopManagerRemark">Workshop Manager Remark</option>
                        <option value="customerRating">Customer Rating</option>
                    </select>
                </li>
                <li>
                    <span id="searchValueContainer" style="display:inline-block; min-width:200px;"></span>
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
            <div class="page-btn">
                <a href="{{ route('employee.workshopmanager.gate-pass-out-entry') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Gate Pass Out</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="appointmentTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Gate Pass No</th>
                                <th>In Date</th>
                                <th>In Time</th>
                                <th>Out Date</th>
                                <th>Out Time</th>
                                <th>Customer Name</th>
                                <th>Mobile No</th>
                                <th>Out Name</th>
                                <th>Out Mobile No</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th>Charger No</th>
                                <th>Registration No</th>
                                <th>Invoice Generated</th>
                                <th>Payment Received</th>
                                <th>Service Technician Remark</th>
                                <th>Workshop Manager Remark</th>
                                <th>Rating</th>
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

<script>
    $(function() {

        // CSRF
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        if ($.fn.DataTable.isDataTable('#appointmentTable')) {
            $('#appointmentTable').DataTable().destroy();
        }

        // ===== Field -> input type config =====
        let modelOptionsHtml = '';
        @foreach($modelsList as $md)
            modelOptionsHtml += `<option value="{{ e($md->modelName) }}">{{ e($md->modelName) }}</option>`;
        @endforeach

        let variantOptionsHtml = '';
        @foreach($variantList as $vr)
            variantOptionsHtml += `<option value="{{ e($vr->variantName) }}">{{ e($vr->variantName) }}</option>`;
        @endforeach

        let colourOptionsHtml = '';
        @foreach($colourList as $cl)
            colourOptionsHtml += `<option value="{{ e($cl->colourName) }}">{{ e($cl->colourName) }}</option>`;
        @endforeach

        const yesNoOptions = `<option value="Yes">Yes</option><option value="No">No</option>`;

        let ratingOptions = '';
        for (let r = 0; r <= 5; r += 0.5) {
            ratingOptions += `<option value="${r.toFixed(1)}">${r.toFixed(1)}</option>`;
        }

        const searchFieldConfig = {
            gatePassNo:              { label: 'Gate Pass No',              type: 'text' },
            gatePassDate:            { label: 'In Date',                   type: 'daterange' },
            gatePassTime:            { label: 'In Time',                   type: 'text' },
            gatePassOutDate:         { label: 'Out Date',                  type: 'daterange' },
            gatePassOutTime:         { label: 'Out Time',                  type: 'text' },
            customerName:            { label: 'Customer Name',             type: 'text' },
            mobileNo:                { label: 'Mobile No',                 type: 'text' },
            outName:                 { label: 'Out Name',                  type: 'text' },
            outMobileNo:             { label: 'Out Mobile No',             type: 'text' },
            modelName:               { label: 'Model',                     type: 'select', options: modelOptionsHtml },
            variantName:             { label: 'Variant',                   type: 'select', options: variantOptionsHtml },
            colourName:              { label: 'Colour',                    type: 'select', options: colourOptionsHtml },
            chassisNo:               { label: 'Chassis No',                type: 'text' },
            batteryNo:               { label: 'Battery No',                type: 'text' },
            motorNo:                 { label: 'Motor No',                  type: 'text' },
            chargerNo:               { label: 'Charger No',                type: 'text' },
            registrationNo:          { label: 'Registration No',           type: 'text' },
            invoiceGenerated:        { label: 'Invoice Generated',         type: 'select', options: yesNoOptions },
            paymentReceived:         { label: 'Payment Received',          type: 'select', options: yesNoOptions },
            serviceTechnicianRemark: { label: 'Service Technician Remark', type: 'text' },
            workshopManagerRemark:   { label: 'Workshop Manager Remark',   type: 'text' },
            customerRating:          { label: 'Customer Rating',           type: 'select', options: ratingOptions },
        };

        // helpers
        function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

        function yesNoBadge(v) {
            if (v === 'Yes') return '<span class="badge bg-success">Yes</span>';
            if (v === 'No')  return '<span class="badge bg-danger">No</span>';
            return '';
        }

        function remarkCell(v) {
            if (!v) return '';
            const short = v.length > 40 ? v.substring(0, 40) + '...' : v;
            return `<span title="${esc(v)}">${esc(short)}</span>`;
        }

        const table = $('#appointmentTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('employee.workshopmanager.gate-pass-out.data') }}",
                data: function (d) {
                    const fieldKey = $('#searchField').val();
                    const cfg = searchFieldConfig[fieldKey];
                    d.searchField = fieldKey;

                    if (cfg && cfg.type === 'daterange') {
                        const val = $('#searchValue').val();
                        if (val && val.includes(' - ')) {
                            const parts = val.split(' - ');
                            d.dateFrom = parts[0];
                            d.dateTo   = parts[1];
                        }
                    } else {
                        d.searchValue = $('#searchValue').val();
                    }
                }
            },
            columns: [
                {
                    data: null, orderable: false, searchable: false,
                    render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1
                },
                {
                    data: null, orderable: false, searchable: false,
                    className: 'text-center action-table-data',
                    render: (data, type, row) => {
                        const enc = row.encrypted_id;
                        const pdfUrl  = "{{ route('employee.gate-pass.print', ':id') }}".replace(':id', enc);
                        const showUrl = "{{ route('employee.workshopmanager.gate-pass.show', ':id') }}".replace(':id', enc);
                        return `<div class="edit-delete-action">
                                    <a class="p-2" href="${showUrl}"><i data-feather="eye"></i></a>
                                    <a class="p-2 print-btn ms-2" href="${pdfUrl}" target="_blank"><i data-feather="printer"></i></a>
                                </div>`;
                    }
                },
                { data: 'gatePassNo',      name: 'gatePassNo' },
                { data: 'gatePassDate',    name: 'gatePassDate' },
                { data: 'gatePassTime',    name: 'gatePassTime' },
                { data: 'gatePassOutDate', name: 'gatePassOutDate' },
                { data: 'gatePassOutTime', name: 'gatePassOutTime' },
                { data: 'customerName',    name: 'customerName' },
                { data: 'mobileNo',        name: 'mobileNo' },
                { data: 'outName',         name: 'outName' },
                { data: 'outMobileNo',     name: 'outMobileNo' },
                { data: 'modelName',       name: 'modelName' },
                { data: 'variantName',     name: 'variantName' },
                { data: 'colourName',      name: 'colourName' },
                { data: 'chassisNo',       name: 'chassisNo' },
                { data: 'batteryNo',       name: 'batteryNo' },
                { data: 'motorNo',         name: 'motorNo' },
                { data: 'chargerNo',       name: 'chargerNo' },
                { data: 'registrationNo',  name: 'registrationNo' },
                { data: 'invoiceGenerated', name: 'invoiceGenerated', render: (d) => yesNoBadge(d) },
                { data: 'paymentReceived',  name: 'paymentReceived',  render: (d) => yesNoBadge(d) },
                { data: 'serviceTechnicianRemark', name: 'serviceTechnicianRemark', render: (d) => remarkCell(d) },
                { data: 'workshopManagerRemark',   name: 'workshopManagerRemark',   render: (d) => remarkCell(d) },
                { data: 'customerRating',  name: 'customerRating',
                  render: (d) => (d === null || d === '') ? '' : parseFloat(d).toFixed(1) },
            ],
            order: [[0, 'desc']],
            pageLength: 15,
            lengthMenu: [15, 30, 50, 70, 100],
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

        $('#refreshBtn').on('click', function() {
            table.ajax.reload(null, false);
        });

        // ===== Render input based on selected field =====
        function renderSearchInput(fieldKey) {
            const cfg = searchFieldConfig[fieldKey];
            const $container = $('#searchValueContainer');
            $container.empty();
            if (!cfg) return;

            if (cfg.type === 'text') {
                $container.html(`<input type="text" class="form-control" id="searchValue" placeholder="Enter ${cfg.label}">`);
                $('#searchValue').on('keyup change', function () { table.draw(); });
            }
            else if (cfg.type === 'select') {
                $container.html(`<select class="form-select select2" id="searchValue" style="width:200px;">
                    <option value="">Select ${cfg.label}</option>${cfg.options}</select>`);
                $('#searchValue').select2({ dropdownAutoWidth: true, width: '200px' });
                $('#searchValue').on('change', function () { table.draw(); });
            }
            else if (cfg.type === 'daterange') {
                $container.html(`<input type="text" class="form-control" id="searchValue" placeholder="Select Date Range" autocomplete="off">`);
                $('#searchValue').daterangepicker({
                    autoUpdateInput: false,
                    locale: { format: 'DD-MM-YYYY', cancelLabel: 'Clear' }
                });
                $('#searchValue').on('apply.daterangepicker', function (ev, picker) {
                    $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
                    table.draw();
                });
                $('#searchValue').on('cancel.daterangepicker', function () {
                    $(this).val('');
                    table.draw();
                });
            }
        }

        $('#searchField').on('change', function () {
            renderSearchInput($(this).val());
            table.draw();
        });

        // page load par default input
        renderSearchInput('gatePassNo');

    }); // end ready
</script>
@endpush