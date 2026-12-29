@extends('layouts.app')
@section('title', 'Shift Master')

@section('content')\
    <style>

    </style>
    <div class="page-wrapper">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <h4>Shift Master</h4>
                </div>

                <div class="page-btn">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addShiftModal">
                        <i class="ti ti-circle-plus me-1"></i>Add Shift
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="shiftTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th class="text-center">Action</th>
                                    <th>Shift Code</th>
                                    <th>Shift Name</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Break Start</th>
                                    <th>Break End</th>
                                    <th>Total Working Hours</th>
                                    <th>Half Day Working Hours</th>
                                    <th>Grace Time</th>
                                    <th>Shift Type</th>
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
    {{-- Add Shift Modal --}}
    <div class="modal fade" id="addShiftModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold">Add Shift</h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="addShiftForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Code</label>
                                <input type="text" name="shiftCode" class="form-control" placeholder="Enter Shift Code">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Name <span class="text-danger">*</span></label>
                                <input type="text" name="shiftName" class="form-control" placeholder="Enter Name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Start Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time" placeholder="Choose time..."
                                        name="shiftStartTime" autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift End Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time" placeholder="Choose time..."
                                        name="shiftEndTime" autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Break Start</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time" placeholder="Choose time..."
                                        name="breakStart" autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Break End</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time" placeholder="Choose time..."
                                        name="breakEnd" autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Working Hours</label>
                                <input type="number" step="0.01" name="totalWorkingHours" class="form-control" placeholder="Total Working Hours" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Half Day Working Hours</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    max="999.99"
                                    name="halfDayWorkingHours"
                                    class="form-control"
                                    placeholder="Enter Half Day Hours">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grace Time (Minutes)</label>
                                <input type="number" name="graceTime" class="form-control" min="0" value="0">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Type</label>
                                <select name="shiftType" class="form-select select 2">
                                    <option value="Fixed">Fixed</option>
                                    <option value="Flexible">Flexible</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select select 2">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Shift</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    {{-- Edit Shift Modal --}}
    <div class="modal fade" id="editShiftModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold">Edit Shift</h5>
                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="editShiftForm">
                    @csrf
                    <input type="hidden" name="id" id="editShiftId">

                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Code</label>
                                <input type="text" name="shiftCode" id="editShiftCode" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Name <span class="text-danger">*</span></label>
                                <input type="text" name="shiftName" id="editShiftName" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Start Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time"
                                        placeholder="Choose time..." name="shiftStartTime" id="editShiftStartTime"
                                        autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift End Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time"
                                        placeholder="Choose time..." name="shiftEndTime" id="editShiftEndTime"
                                        autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Break Start</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time"
                                        placeholder="Choose time..." name="breakStart" id="editBreakStart"
                                        autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Break End</label>
                                <div class="input-group">
                                    <input type="text" class="form-control flatpickr-time"
                                        placeholder="Choose time..." name="breakEnd" id="editBreakEnd"
                                        autocomplete="off">
                                    <span class="input-group-text calendar-icon"><i class="ti ti-clock"></i></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Working Hours</label>
                                <input type="number" step="0.01" name="totalWorkingHours" id="editTotalWorkingHours"
                                    class="form-control" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Half Day Working Hours</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    max="999.99"
                                    name="halfDayWorkingHours"
                                    id="editHalfDayWorkingHours"
                                    class="form-control"
                                    placeholder="Enter Half Day Hours">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grace Time (Minutes)</label>
                                <input type="number" name="graceTime" id="editGraceTime" class="form-control"
                                    min="0">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift Type</label>
                                <select name="shiftType" id="editShiftType" class="form-select">
                                    <option value="Fixed">Fixed</option>
                                    <option value="Flexible">Flexible</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" id="editShiftStatus" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Shift</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            flatpickr('.flatpickr-time', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'H:i',
                altInput: true,
                altFormat: 'h:i K',
                time_24hr: false,
                allowInput: true,

                onChange: function() {
                    calculateAddShiftHours();
                }
            });

            $('.flatpickr-time').on('click', function() {
                this._flatpickr?.open();
            });

            const table = $('#shiftTable').DataTable({
                processing: true,
                serverSide: true,

                ajax: "{{ route('create-shift.data') }}",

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
                        className: 'text-center',
                        render: (data, type, row) => `
    <div class="edit-delete-action">
        <a href="#" class="edit-shift-btn" data-id="${row.id}"
           style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #dee2e6;border-radius:6px;background:#fff;">
            <i data-feather="edit" style="width:16px;height:16px;"></i>
        </a>
    </div>
`
                    },
                    {
                        data: 'shiftCode',
                        name: 'shiftCode'
                    },
                    {
                        data: 'shiftName',
                        name: 'shiftName'
                    },
                    {
                        data: 'shiftStartTime',
                        name: 'shiftStartTime'
                    },
                    {
                        data: 'shiftEndTime',
                        name: 'shiftEndTime'
                    },
                    {
                        data: 'breakStart',
                        name: 'breakStart'
                    },
                    {
                        data: 'breakEnd',
                        name: 'breakEnd'
                    },
                    {
                        data: 'totalWorkingHours',
                        name: 'totalWorkingHours'
                    },
                    {
                        data: 'halfDayWorkingHours',
                        name: 'halfDayWorkingHours',
                        defaultContent: '-'
                    },
                    {
                        data: 'graceTime',
                        name: 'graceTime'
                    },
                    {
                        data: 'shiftType',
                        name: 'shiftType'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: d => d == 1 ?
                            '<span class="badge bg-success">Active</span>' :
                            '<span class="badge bg-danger">Inactive</span>'
                    }
                ],

                order: [
                    [0, 'desc']
                ],
                pageLength: 15,
                lengthMenu: [15, 30, 50, 70, 100],
                pagingType: 'simple_numbers',
                language: {
                    paginate: {
                        previous: '<i class="ti ti-chevron-left"></i>',
                        next: '<i class="ti ti-chevron-right"></i>'
                    }
                },

                drawCallback: function() {
                    if (typeof feather !== 'undefined') {
                        feather.replace();
                    }
                }
            });

            // ======================================
            // AUTOMATIC WORKING HOURS - ADD SHIFT
            // ======================================

            function calculateAddShiftHours() {

                let start = $('#addShiftForm [name="shiftStartTime"]').val();
                let end = $('#addShiftForm [name="shiftEndTime"]').val();
                let breakStart = $('#addShiftForm [name="breakStart"]').val();
                let breakEnd = $('#addShiftForm [name="breakEnd"]').val();

                let totalField = $('#addShiftForm [name="totalWorkingHours"]');

                if (!start || !end) {
                    totalField.val('');
                    return;
                }

                function toMinutes(time) {
                    const [hm, ap] = time.trim().split(' ');
                    let [h, m] = hm.split(':').map(Number);
                    if (ap) {
                        const p = ap.toUpperCase();
                        if (p === 'PM' && h !== 12) h += 12;
                        if (p === 'AM' && h === 12) h = 0;
                    }
                    return h * 60 + m;
                }

                let startMinutes = toMinutes(start);
                let endMinutes = toMinutes(end);

                if (endMinutes <= startMinutes) {
                    endMinutes += 1440;
                }

                let workingMinutes = endMinutes - startMinutes;

                if (breakStart && breakEnd) {

                    let breakStartMinutes = toMinutes(breakStart);
                    let breakEndMinutes = toMinutes(breakEnd);

                    if (breakStartMinutes < startMinutes) {
                        breakStartMinutes += 1440;
                    }

                    if (breakEndMinutes <= breakStartMinutes) {
                        breakEndMinutes += 1440;
                    }

                    workingMinutes -= (breakEndMinutes - breakStartMinutes);
                }

                if (workingMinutes < 0) {
                    totalField.val('');
                    return;
                }

                totalField.val((workingMinutes / 60).toFixed(2));
            }

            $('#addShiftForm [name="shiftStartTime"], #addShiftForm [name="shiftEndTime"], #addShiftForm [name="breakStart"], #addShiftForm [name="breakEnd"]')
                .on('change', calculateAddShiftHours);

            // ======================================
            // SAVE SHIFT
            // ======================================

            $('#addShiftForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('create-shift.store') }}",
                    type: "POST",
                    data: $(this).serialize(),

                    success: function(response) {

                        if (response.status) {

                            Swal.fire('Success', response.message, 'success');

                            $('#addShiftForm')[0].reset();
                            $('#addShiftModal').modal('hide');

                            $('#shiftTable').DataTable().ajax.reload();
                        }
                    },

                    error: function(xhr) {

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;
                            let message = '';

                            $.each(errors, function(key, value) {
                                message += value[0] + '<br>';
                            });

                            Swal.fire('Validation Error', message, 'error');

                        } else {
                            Swal.fire('Error', 'Unable to save shift.', 'error');
                        }
                    }
                });
            });

            // ======================================
            // LOAD SHIFT DETAILS FOR EDIT
            // ======================================

            $(document).on('click', '.edit-shift-btn', function(e) {

                e.preventDefault();

                let id = $(this).data('id');

                $.ajax({
                    url: "{{ url('/create-shift/edit') }}/" + id,
                    type: "GET",

                    success: function(response) {

                        if (response.status) {

                            let data = response.data;

                            $('#editShiftId').val(data.id);
                            $('#editShiftCode').val(data.shiftCode);
                            $('#editShiftName').val(data.shiftName);

                            $('#editShiftStartTime').val(data.shiftStartTime ? moment(data
                                .shiftStartTime, 'HH:mm:ss').format('hh:mm A') : '');
                            $('#editShiftEndTime').val(data.shiftEndTime ? moment(data
                                .shiftEndTime, 'HH:mm:ss').format('hh:mm A') : '');
                            $('#editBreakStart').val(data.breakStart ? moment(data.breakStart,
                                'HH:mm:ss').format('hh:mm A') : '');
                            $('#editBreakEnd').val(data.breakEnd ? moment(data.breakEnd,
                                'HH:mm:ss').format('hh:mm A') : '');

                            $('#editTotalWorkingHours').val(data.totalWorkingHours);
                            $('#editHalfDayWorkingHours').val(data.halfDayWorkingHours);
                            $('#editGraceTime').val(data.graceTime);
                            $('#editShiftType').val(data.shiftType);
                            $('#editShiftStatus').val(data.status);

                            $('#editShiftModal').modal('show');
                        }
                    },

                    error: function() {
                        Swal.fire('Error', 'Unable to load shift details.', 'error');
                    }
                });

            });

            // ======================================
            // UPDATE SHIFT
            // ======================================

            $('#editShiftForm').on('submit', function(e) {

                e.preventDefault();

                let id = $('#editShiftId').val();

                $.ajax({
                    url: "{{ url('/create-shift/update') }}/" + id,
                    type: "POST",
                    data: $(this).serialize(),

                    success: function(response) {

                        if (response.status) {

                            Swal.fire('Success', response.message, 'success');

                            $('#editShiftForm')[0].reset();

                            $('#editShiftModal').modal('hide');

                            $('#shiftTable').DataTable().ajax.reload();
                        }
                    },

                    error: function(xhr) {

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;
                            let message = '';

                            $.each(errors, function(key, value) {
                                message += value[0] + '<br>';
                            });

                            Swal.fire('Validation Error', message, 'error');

                        } else {
                            Swal.fire('Error', 'Unable to update shift.', 'error');
                        }
                    }
                });

            });
        });
    </script>
@endpush
