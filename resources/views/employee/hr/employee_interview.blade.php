@extends('employee.layouts.app')
@section('title', 'Employee Interview')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <div class="section-title mb-2">Employee Interview</div>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li>
                        <a data-bs-toggle="tooltip" title="Filter" id="btnToggleFilter"><i class="ti ti-filter" id="filterIcon"></i></a>
                    </li>
                    <li>
                        <a data-bs-toggle="tooltip" title="Refresh" id="refreshBtn"><i class="ti ti-refresh"></i></a>
                    </li>
                    <li>
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="page-btn">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-interview"><i
                            class="ti ti-circle-plus me-1"></i>Add Interview</a>
                </div>
            </div>

            {{-- Filter Section (Hidden by default) --}}
            <div class="row mb-3 d-none" id="filterSection">
                <div class="col-md-12">
                    <div class="border rounded p-3 bg-light">
                        <div class="row">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="form-label text-muted small mb-1">Employee Name</label>
                                <input type="text" class="form-control" id="filterName" placeholder="Filter by name">
                            </div>
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="form-label text-muted small mb-1">Status</label>
                                <select class="form-select select2" id="filterStatus">
                                    <option value="">All</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Selected">Selected</option>
                                    <option value="Rejected">Rejected</option>
                                    <option value="On Hold">On Hold</option>
                                    <option value="Joined">Joined</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table datatable table-bordered" id="interviewTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th class="no-sort text-center">Action</th>
                                    <th>Employee Name</th>
                                    <th>Mobile No</th>
                                    <th>Email</th>
                                    <th>Country</th>
                                    <th>State</th>
                                    <th>City</th>
                                    <th>Status</th>
                                    <th>Resume</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Interview Modal -->
    <div class="modal fade" id="add-interview">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Interview</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addInterviewForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Employee Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="add_name"
                                    placeholder="Enter Employee Name">
                                <div id="add-add_name-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="mobileNo" id="add_mobileNo"
                                    placeholder="Enter Mobile Number">
                                <div id="add-add_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" id="add_email"
                                    placeholder="Enter Email">
                                <div id="add-add_email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <select class="form-select select2" name="countryId" id="add_countryId">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State</label>
                                <select class="form-select select2" name="stateId" id="add_stateId">
                                    <option value="">Select State</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <select class="form-select select2" name="cityId" id="add_cityId">
                                    <option value="">Select City</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="add_status">
                                    <option value="Pending">Pending</option>
                                    <option value="Selected">Selected</option>
                                    <option value="Rejected">Rejected</option>
                                    <option value="On Hold">On Hold</option>
                                    <option value="Joined">Joined</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Resume</label>
                                {{-- <input type="file" class="form-control" name="resume" id="add_resume" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"> --}}
                                <input type="file" class="form-control" name="resume" id="add_resume"
                                    placeholder="Upload Resume">
                                <div id="add-add_resume-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" id="add_address" rows="2" placeholder="Enter Address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addInterviewSubmit">Add Interview</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Interview Modal -->
    <div class="modal fade" id="edit-interview">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Edit Interview</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editInterviewForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Employee Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="edit_name">
                                <div id="edit-edit_name-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="mobileNo" id="edit_mobileNo">
                                <div id="edit-edit_mobileNo-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" id="edit_email">
                                <div id="edit-edit_email-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <select class="form-select select2" name="countryId" id="edit_countryId">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State</label>
                                <select class="form-select select2" name="stateId" id="edit_stateId">
                                    <option value="">Select State</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <select class="form-select select2" name="cityId" id="edit_cityId">
                                    <option value="">Select City</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="edit_status">
                                    <option value="Pending">Pending</option>
                                    <option value="Selected">Selected</option>
                                    <option value="Rejected">Rejected</option>
                                    <option value="On Hold">On Hold</option>
                                    <option value="Joined">Joined</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Resume <small class="text-muted">(Leave blank to keep
                                        current)</small></label>
                                <input type="file" class="form-control" name="resume" id="edit_resume">
                                <div id="edit-edit_resume-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" id="edit_address" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="editInterviewSubmit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        $(function() {
            // Initialize filter dropdowns
            $('#filterStatus').select2({
                width: '100%',
                minimumResultsForSearch: Infinity
            });
                        // CSRF
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.validator.addMethod("validResume", function(value, element) {
                if (!element.files || !element.files.length) return true; // optional
                var allowed = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg'];
                var ext = element.files[0].name.split('.').pop().toLowerCase();
                return allowed.indexOf(ext) !== -1;
            }, "Only PDF, Word, or Image files are allowed.");

            // Destroy existing if re-initialized
            if ($.fn.DataTable.isDataTable('#interviewTable')) {
                $('#interviewTable').DataTable().destroy();
            }

            // DataTable
            const table = $('#interviewTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('employee.hr.interview.data') }}",
                    data: function(d) {
                        d.search = $('#searchName').val();
                        d.name = $('#filterName').val();
                        d.status = $('#filterStatus').val();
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
                            const enc = row.encrypted_id;
                            return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-interview-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-interview">
                        <i data-feather="edit"></i>
                      </a>
                    </div>`;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'mobileNo',
                        name: 'mobileNo'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'countryName',
                        name: 'countryName'
                    },
                    {
                        data: 'stateName',
                        name: 'stateName'
                    },
                    {
                        data: 'cityName',
                        name: 'cityName'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(d) {
                            let badgeClass = 'bg-warning'; // Default for Pending / On Hold
                            if (d === 'Selected' || d === 'Joined') badgeClass = 'bg-success';
                            if (d === 'Rejected') badgeClass = 'bg-danger';
                            if (d === 'On Hold') badgeClass = 'bg-secondary';

                            return `<span class="badge ${badgeClass}">${d}</span>`;
                        }
                    },
                    {
                        data: 'resume',
                        name: 'resume',
                        orderable: false,
                        searchable: false,
                        render: d => d ?
                            `<a href="${d}" target="_blank" class="btn btn-sm border me-2 fs-14"><i class="ti ti-eye"></i></a>` :
                            'N/A'
                    },
                ],
                order: [
                    [0, 'desc']
                ],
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

            // Toggle Filter Section
            $('#btnToggleFilter').on('click', function(e) {
                e.preventDefault();
                $('#filterSection').toggleClass('d-none');
                $('#filterIcon').toggleClass('text-danger'); // <-- Add this line
            });

            // Auto-filter on typing Name
            let typingTimer;
            $('#filterName').on('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function() {
                    table.ajax.reload();
                }, 500); // Waits 500ms after typing stops to prevent spamming the server
            });

            // Auto-filter on changing Status
            $('#filterStatus').on('change', function() {
                table.ajax.reload();
            });

            // Also make the main Search bar auto-filter
            $('#searchName').on('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function() {
                    table.ajax.reload();
                }, 500);
            });

            // refresh
            $('#refreshBtn').on('click', function() {
                table.ajax.reload(null, false);
            });

            // ==========================================
            // ADD MODAL: Country -> State -> City
            // ==========================================
            $('#add_countryId').on('change', function() {
                const countryId = $(this).val();
                $('#add_stateId').html('<option value="">Loading…</option>');
                $('#add_cityId').html('<option value="">Select City</option>');

                if (!countryId) {
                    $('#add_stateId').html('<option value="">Select State</option>');
                    return;
                }

                $.getJSON("{{ url('/api/states') }}/" + countryId)
                    .done(function(states) {
                        let html = '<option value="">Select State</option>';
                        states.forEach(function(s) {
                            html += `<option value="${s.id}">${s.stateName}</option>`;
                        });
                        $('#add_stateId').html(html);
                    });
            });

            $('#add_stateId').on('change', function() {
                const stateId = $(this).val();
                $('#add_cityId').html('<option value="">Loading…</option>');

                if (!stateId) {
                    $('#add_cityId').html('<option value="">Select City</option>');
                    return;
                }

                $.getJSON("{{ url('/api/cities') }}/" + stateId)
                    .done(function(cities) {
                        let html = '<option value="">Select City</option>';
                        cities.forEach(function(c) {
                            html += `<option value="${c.id}">${c.cityName}</option>`;
                        });
                        $('#add_cityId').html(html);
                    });
            });

            // ==========================================
            // ADD FORM VALIDATION & SUBMIT
            // ==========================================
            $('#addInterviewForm').validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    mobileNo: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    resume: {
                        validResume: true
                    },
                    countryId: {
                        required: true
                    },
                    stateId: {
                        required: true
                    },
                    cityId: {
                        required: true
                    },
                    address: {
                        required: true
                    }
                },

                messages: {
                    name: {
                        required: "Please enter employee name"
                    },
                    email: {
                        required: "Please enter email",
                        email: "Please enter a valid email"
                    },
                    mobileNo: {
                        required: "Please enter mobile number",
                        digits: "Only digits are allowed",
                        minlength: "Mobile number must be 10 digits",
                        maxlength: "Mobile number must be 10 digits"
                    },
                    countryId: {
                        required: "Please select country"
                    },
                    stateId: {
                        required: "Please select state"
                    },
                    cityId: {
                        required: "Please select city"
                    },
                    address: {
                        required: "Please enter address"
                    }
                },
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    const id = element.attr('id') || element.attr('name');
                    const target = $(`#add-${id}-error`); // <-- Fixed to #add-
                    if (target.length) {
                        target.removeClass('d-none').html(
                            `<span class="text-danger small">${error.text()}</span>`);
                    } else {
                        error.addClass('text-danger small').insertAfter(element);
                    }
                },
                highlight: function(el) {
                    $(el).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(el) {
                    $(el).removeClass('is-invalid').addClass('is-valid');
                    $(`#add-${el.id}-error`).addClass('d-none').text(''); // <-- CORRECT
                },
                submitHandler: function(form, event) {
                    event.preventDefault();
                    const fd = new FormData(form);

                    $.ajax({
                        url: "{{ route('employee.hr.interview.store') }}",
                        method: 'POST',
                        data: fd,
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            $('#addInterviewSubmit').prop('disabled', true);
                        },
                        success: function(res) {
                            $('#add-interview').modal('hide');
                            form.reset();
                            $('#addInterviewForm').validate().resetForm();
                            $('#addInterviewForm .is-valid, #addInterviewForm .is-invalid')
                                .removeClass('is-valid is-invalid');
                            table.ajax.reload(null, false);
                            window.toastr?.success(res.success) || alert(res.success);
                        },
                        error: function(xhr) {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON
                                .errors) {
                                const errs = xhr.responseJSON.errors;
                                Object.keys(errs).forEach(function(k) {
                                    const el = $(`#add_${k}`);
                                    if (el.length) {
                                        el.addClass('is-invalid');
                                        $(`#add-add_${k}-error`).removeClass(
                                            'd-none').html(
                                            `<span class="text-danger small">${errs[k][0]}</span>`
                                            );
                                    }
                                });
                            } else {
                                window.toastr?.error('Error adding interview') || alert(
                                    'Error adding interview');
                            }
                        },
                        complete: function() {
                            $('#addInterviewSubmit').prop('disabled', false);
                        }
                    });
                }
            });

            // ==========================================
            // EDIT MODAL: Load Data
            // ==========================================
            $('#interviewTable').on('click', '.edit-interview-btn', function(e) {
                e.preventDefault();

                $('#edit_resume').val('');
                $('#editInterviewForm').validate().resetForm();

                const enc = $(this).data('id');
                if (!enc) return;

                // Reset Form
                $('#editInterviewForm')[0].reset();
                $('#editInterviewForm').validate().resetForm();
                $('#editInterviewForm .is-valid, #editInterviewForm .is-invalid').removeClass(
                    'is-valid is-invalid');

                $.get(`/employee/hr/employee-interview/edit/${enc}`)
                    .done(function(res) {
                        const d = res.data || {};
                        $('#edit_encrypted_id').val(res.id || enc);

                        $('#edit_name').val(d.name || '');
                        $('#edit_mobileNo').val(d.mobileNo || '');
                        $('#edit_email').val(d.email || '');
                        $('#edit_address').val(d.address || '');
                        $('#edit_status').val(d.status || 'Pending');

                        // Country set
                        $('#edit_countryId').val(d.countryId).trigger('change');

                        // Load States
                        $.getJSON("{{ url('/api/states') }}/" + d.countryId)
                            .done(function(states) {
                                let html = '<option value="">Select State</option>';
                                states.forEach(function(s) {
                                    html +=
                                        `<option value="${s.id}">${s.stateName}</option>`;
                                });
                                $('#edit_stateId').html(html);
                                $('#edit_stateId').val(d.stateId).trigger('change');

                                // Load Cities
                                $.getJSON("{{ url('/api/cities') }}/" + d.stateId)
                                    .done(function(cities) {
                                        let html = '<option value="">Select City</option>';
                                        cities.forEach(function(c) {
                                            html +=
                                                `<option value="${c.id}">${c.cityName}</option>`;
                                        });
                                        $('#edit_cityId').html(html);
                                        $('#edit_cityId').val(d.cityId).trigger('change');
                                    });
                            });

                        $('#edit-interview').modal('show');
                    })
                    .fail(function() {
                        alert('Unable to fetch data');
                    });
            });

            // ==========================================
            // EDIT FORM VALIDATION & SUBMIT
            // ==========================================
            $('#editInterviewForm').validate({
                ignore: ":hidden, [type=file], [type=hidden], .select2-hidden-accessible",
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    mobileNo: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    countryId: {
                        required: true
                    },
                    stateId: {
                        required: true
                    },
                    cityId: {
                        required: true
                    }
                },

                messages: {
                    name: {
                        required: "Please enter employee name"
                    },
                    email: {
                        required: "Please enter email",
                        email: "Please enter a valid email"
                    },
                    mobileNo: {
                        required: "Please enter mobile number",
                        digits: "Only digits are allowed",
                        minlength: "Mobile number must be 10 digits",
                        maxlength: "Mobile number must be 10 digits"
                    },
                    countryId: {
                        required: "Please select country"
                    },
                    stateId: {
                        required: "Please select state"
                    },
                    cityId: {
                        required: "Please select city"
                    },
                    address: {
                        required: "Please enter address"
                    }
                },
                errorClass: 'is-invalid',
                validClass: 'is-valid',
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    const id = element.attr('id') || element.attr('name');
                    const target = $(`#edit-${id}-error`);
                    if (target.length) {
                        target.removeClass('d-none').html(
                            `<span class="text-danger small">${error.text()}</span>`
                            ); // <-- Added red text
                    } else {
                        error.addClass('text-danger small').insertAfter(element);
                    }
                },
                highlight: function(el) {
                    $(el).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(el) {
                    $(el).removeClass('is-invalid').addClass('is-valid');
                    $(`#edit-${el.id}-error`).addClass('d-none').text('');
                },
                submitHandler: function(form, event) {
                    event.preventDefault();
                    const fd = new FormData(form);
                    const enc = $('#edit_encrypted_id').val();

                    if (!enc) {
                        window.toastr?.error('Invalid record') || alert('Invalid record');
                        return;
                    }

                    $.ajax({
                        url: `/employee/hr/employee-interview/update/${enc}`,
                        method: 'POST',
                        data: fd,
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            $('#editInterviewSubmit').prop('disabled', true);
                        },
                        success: function(res) {
                            $('#edit-interview').modal('hide');
                            table.ajax.reload(null, false);
                            window.toastr?.success(res.success) || alert(res.success);
                        },
                        error: function(xhr) {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON
                                .errors) {
                                const errs = xhr.responseJSON.errors;
                                Object.keys(errs).forEach(function(k) {
                                    const el = $(`#edit_${k}`);
                                    if (el.length) {
                                        el.addClass('is-invalid');
                                        $(`#edit-edit_${k}-error`).removeClass(
                                            'd-none').html(
                                            `<span class="text-danger small">${errs[k][0]}</span>`
                                            );
                                    }
                                });
                            } else {
                                window.toastr?.error('Error updating interview') || alert(
                                    'Error updating interview');
                            }
                        },
                        complete: function() {
                            $('#editInterviewSubmit').prop('disabled', false);
                        }
                    });
                }
            });

        }); // end ready
    </script>
@endpush