@extends('layouts.app')
@section('title', 'Create BTL')

@section('content')
<style>
    .select2-container--default .select2-selection--multiple {
        min-height: 38px !important;
        height: auto !important; /* 🔥 important */
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 4px 6px;
        display: flex;
        align-items: center;
    }

    /* Allow wrap */
    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap; /* 🔥 main fix */
        gap: 4px;
    }

    /* Better spacing */
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        margin: 2px 2px;
    }
</style>
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Create BTL</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel" id="exportExcelBtn" data-type="event-report">
                        <img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-event"><i
                    class="ti ti-circle-plus me-1"></i>Add BTL</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="eventTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Event Name</th>
                                <th>Event Print Name</th>
                                <th>Event Start Date</th>
                                <th>Event End Date</th>
                                <th>Zone</th>
                                <th>RM Name</th>
                                <th>AM Name</th>
                                <th>Event Location</th>
                                <th>Day of Activity</th>
                                <th>Enquiry</th>
                                <th>Test Drive</th>
                                <th>Booking</th>
                                <th>Sales</th>
                                <th class="no-sort text-center">Action</th>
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

<!-- Add event -->
<div class="modal fade" id="add-event">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add BTL</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addEventForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Event Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Event Name" name="eventName" id="add_eventName">
                            <div id="add-add_eventName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Event Print Name (Short)<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Event Print Name" name="eventPrintName" id="add_eventPrintName">
                            <div id="add-add_eventPrintName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Event Start Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="add_eventStartDate" name="eventStartDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-add_eventStartDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Event End Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="add_eventEndDate" name="eventEndDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="add-add_eventEndDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Zone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Zone" name="zone" id="add_zone">
                            <div id="add-add_zone-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">RM Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter RM Name" name="rmName" id="add_rmName">
                            <div id="add-add_rmName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">AM Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter AM Name" name="amName" id="add_amName">
                            <div id="add-add_amName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Company Name" name="companyName" id="add_companyName" value="{{ $userCompany->companyName }}" readonly>
                            <div id="add-add_companyName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Company Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Company Code" name="dealerCode" id="add_dealerCode" value="{{ $userCompany->dealerCode }}" readonly>
                            <div id="add-add_dealerCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Event Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Location" name="eventLocation" id="add_eventLocation">
                            <div id="add-add_eventLocation-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">How many day of activity ? <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter" name="dayOfActivity" id="add_dayOfActivity">
                            <div id="add-add_dayOfActivity-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Enquiry<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Enquiry" name="enquiry" id="add_enquiry">
                            <div id="add-add_enquiry-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Test Drive<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Test Drive" name="testDrive" id="add_testDrive">
                            <div id="add-add_testDrive-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Booking<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Booking" name="booking" id="add_booking">
                            <div id="add-add_booking-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sales<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Sales" name="sales" id="add_sales">
                            <div id="add-add_sales-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Assign To<span class="text-danger">*</span></label>
                            <select name="employeeId[]" 
                                    id="add_employeeId" 
                                    class="form-select select2" 
                                    multiple>
                                @foreach($employeeList as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="add-add_employeeId-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addEventSubmit">Add BTL</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Add event -->

<!-- edit event -->
<div class="modal fade" id="edit-event">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit BTL</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editEventForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                     <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Event Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Event Name" name="eventName" id="edit_eventName">
                            <div id="edit-edit_eventName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Event Print Name (Short)<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Event Print Name" name="eventPrintName" id="edit_eventPrintName">
                            <div id="edit-edit_eventPrintName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Event Start Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="edit_eventStartDate" name="eventStartDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-edit_eventStartDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Event End Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild" placeholder="Select Date" id="edit_eventEndDate" name="eventEndDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-edit_eventEndDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Zone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Zone" name="zone" id="edit_zone">
                            <div id="edit-edit_zone-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">RM Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter RM Name" name="rmName" id="edit_rmName">
                            <div id="edit-edit_rmName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">AM Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter AM Name" name="amName" id="edit_amName">
                            <div id="edit-edit_amName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Company Name" name="companyName" id="edit_companyName" value="{{ $userCompany->companyName }}">
                            <div id="edit-edit_companyName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Company Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Company Code" name="dealerCode" id="edit_dealerCode" value="{{ $userCompany->dealerCode }}">
                            <div id="edit-edit_dealerCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Event Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Location" name="eventLocation" id="edit_eventLocation">
                            <div id="edit-edit_eventLocation-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">How many day of activity ? <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter" name="dayOfActivity" id="edit_dayOfActivity">
                            <div id="edit-edit_dayOfActivity-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Enquiry<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Enquiry" name="enquiry" id="edit_enquiry">
                            <div id="edit-edit_enquiry-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Test Drive<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Test Drive" name="testDrive" id="edit_testDrive">
                            <div id="edit-edit_testDrive-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Booking<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Booking" name="booking" id="edit_booking">
                            <div id="edit-edit_booking-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sales<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Sales" name="sales" id="edit_sales">
                            <div id="edit-edit_sales-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Assign To<span class="text-danger">*</span></label>
                            <select name="employeeId[]" 
                                    id="edit_employeeId" 
                                    class="form-select select2" 
                                    multiple>
                                @foreach($employeeList as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="edit-edit_employeeId-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="editEventSubmit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /edit event -->
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#eventTable')) {
        $('#eventTable').DataTable().destroy();
    }

    // DataTable (shows categoryName returned by server)
    const table = $('#eventTable').DataTable({
        processing: true,
        serverSide: true,
         ajax: {
            url: "{{ route('event.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'eventName', name: 'eventName' },
            { data: 'eventPrintName', name: 'eventPrintName' },
            { data: 'eventStartDate', name: 'eventStartDate' },
            { data: 'eventEndDate', name: 'eventEndDate' },
            { data: 'zone', name: 'zone' },
            { data: 'rmName', name: 'rmName' },
            { data: 'amName', name: 'amName' },
            { data: 'eventLocation', name: 'eventLocation' },
            { data: 'dayOfActivity', name: 'dayOfActivity' },
            { data: 'enquiry', name: 'enquiry' },
            { data: 'testDrive', name: 'testDrive' },
            { data: 'booking', name: 'booking' },
            { data: 'sales', name: 'sales' },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-event-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-event-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10,25,50,100],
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

    // Add Variant validation
    $('#addEventForm').validate({
        rules: {
            eventName: { required: true, minlength: 2 },
            eventPrintName: { required: true, minlength: 2 },
            eventStartDate: { required: true },
            eventEndDate: { required: true },
            zone: { required: true },
            rmName: { required: true },
            amName: { required: true },
            eventLocation: { required: true },
            dayOfActivity: { required: true, number: true },
            enquiry: { required: true, number: true },
            testDrive: { required: true, number: true },
            booking: { required: true, number: true },
            sales: { required: true, number: true },
            "employeeId[]": { required: true },
        },
        messages: {
            eventName: { required: "Please enter event name", minlength: "At least 2 characters" },
            eventPrintName: { required: "Please enter event print name", minlength: "At least 2 characters" },
            eventStartDate: { required: "Please select a event start date" },
            eventEndDate: { required: "Please select a event end date" },
            zone: { required: "Please enter zone" },
            rmName: { required: "Please enter rm name" },
            amName: { required: "Please enter am name" },
            eventLocation: { required: "Please enter event location" },
            dayOfActivity: { required: "Please enter day of activity", number: "Please enter only number" },
            enquiry: { required: "Please enter enquiry", number: "Please enter only number" },
            testDrive: { required: "Please enter test drive", number: "Please enter only number" },
            booking: { required: "Please enter booking", number: "Please enter only number" },
            sales: { required: "Please enter sales", number: "Please enter only number" },
            "employeeId[]": { required: "Please select assing to" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#add-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el){
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);
            fd.set('status', $('#status-add').is(':checked') ? 1 : 0);

            $.ajax({
                url: "{{ route('event.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#addEventSubmit').prop('disabled', true); },
                success: function(res){
                    $('#add-event').modal('hide');
                    form.reset();
                    $('#addEventForm').validate().resetForm();
                    $('#addEventForm .is-valid, #addEventForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Event added') || alert('Event added'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#add-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error adding event') || alert('Error adding event');
                    }
                },
                complete: function(){ $('#addEventSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // add event end

     // ============ Edit button - load existing data ============
    $('#eventTable').on('click', '.edit-event-btn', function (e) {
        e.preventDefault();
        const enc = $(this).data('id');
        if (!enc) { alert('Invalid ID'); return; }

        $.get(`/event/edit/${enc}`)
        .done(function (res) {
            // expecting res.data to have the fields
            const d = res.data || {};
            $('#edit_encrypted_id').val(res.id || enc);

            // Date dd-mm-yyyy format
            if (d.eventStartDate) {
                let date = new Date(d.eventStartDate);

                let day   = String(date.getDate()).padStart(2, '0');
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let year  = date.getFullYear();

                $('#edit_eventStartDate').val(`${day}-${month}-${year}`);
            }

            if (d.eventEndDate) {
                let date = new Date(d.eventEndDate);

                let day   = String(date.getDate()).padStart(2, '0');
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let year  = date.getFullYear();

                $('#edit_eventEndDate').val(`${day}-${month}-${year}`);
            }

            // map fields safely
            $('#edit_eventName').val(d.eventName || '');
            $('#edit_eventPrintName').val(d.eventPrintName || '');
            $('#edit_zone').val(d.zone || '');
            $('#edit_rmName').val(d.rmName || '');
            $('#edit_amName').val(d.amName || '');
            $('#edit_eventLocation').val(d.eventLocation || '');
            $('#edit_dayOfActivity').val(d.dayOfActivity || '');
            $('#edit_enquiry').val(d.enquiry || '');
            $('#edit_testDrive').val(d.testDrive || '');
            $('#edit_booking').val(d.booking || '');
            $('#edit_sales').val(d.sales || '');

            // Employee Multiple Select
            if (d.employeeId) {

                let employeeIds = d.employeeId.toString().split(',');

                $('#edit_employeeId')
                    .val(employeeIds)
                    .trigger('change');
            }

            $('#edit-event').modal('show');
        })
        .fail(function () {
            alert('Unable to fetch data');
        });
    });

    // ========== Edit event Validation & AJAX ==========
    $('#editEventForm').validate({
       rules: {
            eventName: { required: true, minlength: 2 },
            eventPrintName: { required: true, minlength: 2 },
            eventStartDate: { required: true },
            eventEndDate: { required: true },
            zone: { required: true },
            rmName: { required: true },
            amName: { required: true },
            eventLocation: { required: true },
            dayOfActivity: { required: true, number: true },
            enquiry: { required: true, number: true },
            testDrive: { required: true, number: true },
            booking: { required: true, number: true },
            sales: { required: true, number: true },
            "employeeId[]": { required: true },
        },
        messages: {
            eventName: { required: "Please enter event name", minlength: "At least 2 characters" },
            eventPrintName: { required: "Please enter event print name", minlength: "At least 2 characters" },
            eventStartDate: { required: "Please select a event start date" },
            eventEndDate: { required: "Please select a event end date" },
            zone: { required: "Please enter zone" },
            rmName: { required: "Please enter rm name" },
            amName: { required: "Please enter am name" },
            eventLocation: { required: "Please enter event location" },
            dayOfActivity: { required: "Please enter day of activity", number: "Please enter only number" },
            enquiry: { required: "Please enter enquiry", number: "Please enter only number" },
            testDrive: { required: "Please enter test drive", number: "Please enter only number" },
            booking: { required: "Please enter booking", number: "Please enter only number" },
            sales: { required: "Please enter sales", number: "Please enter only number" },
            "employeeId[]": { required: "Please select assing to" },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: 'span',
        errorPlacement: function(error, element) {
            const id = element.attr('id') || element.attr('name');
            const target = $(`#edit-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(error.text());
            } else {
                if (element.hasClass('select2-hidden-accessible')) element.next('.select2').after(error);
                else error.insertAfter(element);
            }
        },
        highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el){
            $(el).removeClass('is-invalid').addClass('is-valid');
            const id = el.id || el.name;
            $(`#edit-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            const fd = new FormData(form);

            // ensure encrypted id present
            const enc = $('#edit_encrypted_id').val();
            if (!enc) {
                window.toastr?.error('Invalid record') || alert('Invalid record');
                return;
            }

            $.ajax({
                url: `/event/update/${enc}`,
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                beforeSend: function(){ $('#editEventSubmit').prop('disabled', true); },
                success: function(res){
                    $('#edit-event').modal('hide');
                    $('#editEventForm')[0].reset();
                    $('#editEventForm').validate().resetForm();
                    $('#editEventForm .is-valid, #editEventForm .is-invalid').removeClass('is-valid is-invalid');
                    if (typeof table !== 'undefined') table.ajax.reload(null, false);
                    if (res && res.success) { window.toastr?.success(res.success) || alert(res.success); }
                    else { window.toastr?.success('Event updated') || alert('Event updated'); }
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        Object.keys(errs).forEach(function(k){
                            const el = $(`[name="${k}"]`);
                            if (el.length) {
                                el.addClass('is-invalid');
                                const target = $(`#edit-${(el.attr('id')||k)}-error`);
                                if (target.length) { target.removeClass('d-none').text(errs[k][0]); }
                                else { const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`); errSpan.insertAfter(el); }
                            }
                        });
                    } else {
                        window.toastr?.error('Error updating event') || alert('Error updating event');
                    }
                },
                complete: function(){ $('#editEventSubmit').prop('disabled', false); }
            });

        } // submitHandler
    }); // edit event end

     // ------------- DELETE -------------
    $('#eventTable').on('click', '.delete-event-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('/event/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this event?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            buttonsStyling: false,
            confirmButtonText: "Yes",
            customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-secondary' }
        }).then(function(result){
            if (result.isConfirmed){
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res){
                        table.ajax.reload(null,false);
                        toastr.success(res.success || 'Deleted');
                    },
                    error: function(xhr) {

                        let msg = 'Something went wrong!';

                        // ✅ Backend error message show
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            msg = xhr.responseJSON.error;
                        }

                        toastr.error(msg);
                    }
                });
            }
        });
    });

}); // end ready
</script>
@endpush
