@extends('mainbranch.layouts.app')
@section('title', 'Lead Booking Report')

@php
    $isClosed = session('companyYearStatus') == 1;
@endphp

@section('content')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Lead Booking Report</div>
                </div>
            </div>
            <div class="me-2" style="width: 200px;">
                <select class="form-select select2" id="modelsId" name="modelsId">
                    <option value="">Select Model</option>
                    @foreach($modelsList as $models)
                    <option value="{{ $models->id }}"> {{ $models->modelName }} </option>
                    @endforeach
                </select>
            </div>
            <div class="me-2" style="width: 200px;">
                <select class="form-select select2" name="variantId" id="variantId">
                    <option value="">Select Variant</option>
                </select>
            </div>
            <div class="me-2" style="width: 200px;">
                <select class="form-select select2" name="colourId" id="colourId">
                    <option value="">Select Colour</option>
                </select>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf">
                        <img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img">
                    </a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="lead-booking-report">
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

        <!-- Product List -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="leadTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Lead Date</th>
                                <th>Q. No</th>
                                <th>Customer Name</th>
                                <th>Contact</th>
                                <th>City</th>
                                <th>Model</th>
                                <th>Variant</th>
                                <th>Colour</th>
                                <th>Booking Amount</th>
                                <th>Booking Print</th>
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
    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

     // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#leadTable')) {
        $('#leadTable').DataTable().destroy();
    }

    $('#modelsId').select2({
        placeholder: "Select Model",
        allowClear: true,
        width: '100%'
    });
    $('#variantId').select2({
        placeholder: "Select Variant",
        allowClear: true,
        width: '100%'
    });
    $('#colourId').select2({
        placeholder: "Select Colour",
        allowClear: true,
        width: '100%'
    });

    $('#modelsId').on('change', function() {

        const modelsId = $(this).val();

        table.ajax.reload();

        // Reset state and city selectors
        $('#variantId').html('<option value="">Loading…</option>').trigger('change.select2');
        $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');


        if (!modelsId) {
            $('#variantId').html('<option value="">Select Variant</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('main-branch.variant.list') }}?modelsId=" + modelsId,
            method: 'GET',
            dataType: 'json'
        }).done(function(variant) {
            let html = '<option value="">Select variant</option>';
            variant.forEach(function(v) {
                html += `<option value="${v.id}">${v.variantName}</option>`;
            });
            $('#variantId').html(html).trigger('change.select2');
            table.ajax.reload();

        }).fail(function() {
            console.error("Failed to load states.");
            $('#variantId').html('<option value="">Select variant</option>').trigger('change.select2');
            table.ajax.reload();
        });
    });

    // When variant changes -> load colour
    $('#variantId').on('change', function() {
        const variantId = $(this).val();

        $('#colourId').html('<option value="">Loading…</option>').trigger('change.select2');

        if (!variantId) {
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            return;
        }

        $.ajax({
            url: "{{ route('main-branch.colour.list') }}?variantId=" + variantId,
            method: 'GET',
            dataType: 'json'
        }).done(function(cities) {
            let html = '<option value="">Select Colour</option>';
            cities.forEach(function(c) {
                html += `<option value="${c.id}">${c.colourName}</option>`;
            });
            $('#colourId').html(html).trigger('change.select2');
            table.ajax.reload();

        }).fail(function() {
            console.error("Failed to load cities.");
            $('#colourId').html('<option value="">Select Colour</option>').trigger('change.select2');
            table.ajax.reload();
        });
    });

    $('#colourId').on('change', function() {
        table.ajax.reload();
    });

    // DataTable (shows categoryName returned by server)
     const table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.lead-booking-report.data') }}",
            data: function (d) {
                d.modelsId = $('#modelsId').val();
                d.variantId = $('#variantId').val();
                d.colourId  = $('#colourId').val();
            }
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            
            { data: "date" },
            { data: "quotationNo" },
            { data: "accountName" },
            { data: "mobileNo" },
            { data: "cityName" },
            { data: "modelName" },
            { data: "variantName" },
            { data: "colourName" },
            { data: "amount" },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                    <div class="edit-delete-action">
                        <a class="p-2 print-btn" href="/main-branch/lead-booking-print/${enc}" target="_blank">
                            <i data-feather="printer" class="feather-eye"></i>
                        </a>
                    </div>`;
                }
            },
            
        ],
        order: [[0, 'asc']],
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