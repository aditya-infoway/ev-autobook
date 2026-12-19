@extends('layouts.app')
@section('title', 'Gate Pass In')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Gate Pass In</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <select class="form-select" id="searchField" style="min-width:170px;">
                        <option value="gatePassNo">Gate Pass No</option>
                        <option value="gatePassDate">Gate Pass Date</option>
                        <option value="gatePassTime">Gate Pass Time</option>
                        <option value="customerName">Customer Name</option>
                        <option value="mobileNo">Mobile No</option>
                        <option value="modelName">Model</option>
                        <option value="variantName">Variant</option>
                        <option value="colourName">Colour</option>
                        <option value="chassisNo">Chassis No</option>
                        <option value="batteryNo">Battery No</option>
                        <option value="motorNo">Motor No</option>
                        <option value="chargerNo">Charger No</option>
                        <option value="registrationNo">Registration No</option>
                        <option value="approvalStatus">Approval Status</option>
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
                <a href="{{ route('gate-pass-entry') }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add
                    Gate Pass In</a>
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
                                <th>Estimate</th>
                                <th>Gate Pass No</th>
                                <th>Gate Pass Date</th>
                                <th>Gate Pass Time</th>
                                <th>Custom Name</th>
                                <th>Mobile No</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Chassis No</th>
                                <th>Battery No</th>
                                <th>Motor No</th>
                                <th>Charger No</th>
                                <th>Registration No</th>
                                <th>Approval</th>
                                <th>Approved By</th>
                                <th>Approved Type</th>
                                <th>Approved Date & Time</th>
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

        const table = $('#appointmentTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('gate-pass.data') }}",
                data: function (d) {
                    const fieldKey = $('#searchField').val();
                    d.searchField = fieldKey;

                    if (fieldKey === 'gatePassDate') {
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
                        const enc     = row.encrypted_id;
                        const pdfUrl  = "{{ route('gate-pass.print', ':id') }}".replace(':id', enc);
                        const showUrl = "{{ route('gate-pass.show', ':id') }}".replace(':id', enc);
                        const editUrl = "{{ route('gate-pass.edit', ':id') }}".replace(':id', enc);
                        const isPending = Number(row.approvalStatus) === 0;

                        return `<div class="edit-delete-action">
                                    <a class="p-2" href="${showUrl}" title="View"><i data-feather="eye"></i></a>
                                    ${isPending ? `<a class="p-2 ms-1" href="${editUrl}" title="Edit"><i data-feather="edit"></i></a>` : ''}
                                    <a class="p-2 print-btn ms-1" href="${pdfUrl}" target="_blank" title="Print"><i data-feather="printer"></i></a>
                                </div>`;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-center action-table-data',
                    render: (data, type, row) => {
                        if (row.estimate_id) {
                            const printUrl = "{{ route('gate-pass.estimate.print', ':id') }}".replace(':id', row.estimate_id);

                            return `<div class="edit-delete-action">
                                       <a class="p-2 ms-1" href="${printUrl}" target="_blank" title="Print Estimate"><i data-feather="printer"></i></a>
                                    </div>`;
                        }

                        const addUrl = "{{ route('gate-pass.estimate.create', ':id') }}".replace(':id', row.encrypted_id);

                        return `<div class="edit-delete-action">
                                   <a class="p-2 ms-1" href="${addUrl}" title="Add Estimate"><i data-feather="plus"></i></a>
                                </div>`;
                    }
                },
                { data: 'gatePassNo',     name: 'gatePassNo' },
                { data: 'gatePassDate',   name: 'gatePassDate' },
                { data: 'gatePassTime',   name: 'gatePassTime' },
                { data: 'customerName',   name: 'customerName' },
                { data: 'mobileNo',       name: 'mobileNo' },
                { data: 'modelName',      name: 'modelName' },
                { data: 'variantName',    name: 'variantName' },
                { data: 'colourName',     name: 'colourName' },
                { data: 'chassisNo',      name: 'chassisNo' },
                { data: 'batteryNo',      name: 'batteryNo' },
                { data: 'motorNo',        name: 'motorNo' },
                { data: 'chargerNo',      name: 'chargerNo' },
                { data: 'registrationNo', name: 'registrationNo' },
                {
                    data: 'approvalStatus', name: 'approvalStatus',
                    render: function (d) {
                        const map = { '0': ['bg-warning', 'Pending'], '1': ['bg-success', 'Approved'], '2': ['bg-danger', 'Reject'] };
                        const [cls, label] = map[String(d)] ?? ['bg-secondary', 'Unknown'];
                        return `<span class="badge ${cls}">${label}</span>`;
                    }
                },
                { data: 'approvedByName', name: 'approvedByName', render: d => d || '-' },
                { data: 'approvedType', name: 'approvedType', render: d => d || '-' },
                { data: 'approvedTime',   name: 'approvedTime',   render: d => d || '-' },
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

        /* ══════════ FILTER (same as Quotation page) ══════════ */

        // ===== Master data from server (for dropdown fields) =====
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

        // ===== Field -> input type config =====
        const searchFieldConfig = {
            gatePassNo:     { label: 'Gate Pass No',   type: 'text' },
            gatePassDate:   { label: 'Gate Pass Date', type: 'daterange' },
            gatePassTime:   { label: 'Gate Pass Time', type: 'text' },
            customerName:   { label: 'Customer Name',  type: 'text' },
            mobileNo:       { label: 'Mobile No',      type: 'text' },
            modelName:      { label: 'Model',          type: 'select', options: modelOptionsHtml },
            variantName:    { label: 'Variant',        type: 'select', options: variantOptionsHtml },
            colourName:     { label: 'Colour',         type: 'select', options: colourOptionsHtml },
            chassisNo:      { label: 'Chassis No',     type: 'text' },
            batteryNo:      { label: 'Battery No',     type: 'text' },
            motorNo:        { label: 'Motor No',       type: 'text' },
            chargerNo:      { label: 'Charger No',     type: 'text' },
            registrationNo: { label: 'Registration No',type: 'text' },
            approvalStatus: { label: 'Approval Status', type: 'select', options: `
                <option value="0">Pending</option>
                <option value="1">Approved</option>
                <option value="2">Reject</option>` },
        };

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