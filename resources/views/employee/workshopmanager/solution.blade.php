@extends('employee.layouts.app')
@section('title', 'Solution')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Solution</div>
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
            <div class="page-btn">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-solution"><i
                    class="ti ti-circle-plus me-1"></i>Add Solution</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="solutionTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Complaint Name</th>
                                <th>Solution Name</th>
                                <th>Solution Description</th>
                                <th>Status</th>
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

<div class="modal fade" id="add-solution">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Solution</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addSolutionForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Select Complaint</label>
                                <select id="add_complaintId" name="complaintId" class="form-select select2">
                                    <option value="">Select Scheme</option>
                                    @foreach($complaintList as $complaint)
                                        <option value="{{$complaint->id}}">{{$complaint->complaintName}}</option>
                                    @endforeach
                                </select>
                                <div id="add-add_complaintId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Solution Name</label>
                                <input type="text" class="form-control" placeholder="Enter Solution Name" name="solutionName" id="add_solutionName">
                                <div id="add-add_solutionName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label fw-semibold">Solution Description</label>
                                <textarea type="text" class="form-control" placeholder="Enter Solution Description" name="solutionDescription" id="add_solutionDescription"></textarea>
                                <div id="add-add_solutionDescription-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                         <!-- Status Toggle -->
                        <div class="mt-5">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                                <input type="checkbox" id="status-add" name="status" class="check" checked="">
                                <label for="status-add" class="checktoggle"></label>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="addSolutionSubmit" class="btn btn-primary">Add Solution</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-solution">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Solution</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editSolutionForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Select Complaint</label>
                            <select id="edit_complaintId" name="complaintId" class="form-select select2">
                                <option value="">Select Scheme</option>
                                @foreach($complaintList as $complaint)
                                    <option value="{{$complaint->id}}">{{$complaint->complaintName}}</option>
                                @endforeach
                            </select>
                            <div id="edit-edit_complaintId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Solution Name</label>
                            <input type="text" class="form-control" placeholder="Enter Solution Name" name="solutionName" id="edit_solutionName">
                            <div id="edit-edit_solutionName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label fw-semibold">Solution Description</label>
                            <textarea type="text" class="form-control" placeholder="Enter Solution Description" name="solutionDescription" id="edit_solutionDescription"></textarea>
                            <div id="edit-edit_solutionDescription-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <!-- Status Toggle -->
                    <div class="mt-5">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                            <input type="checkbox" id="edit_status" name="status" class="check">
                            <label for="edit_status" class="checktoggle"></label>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="editSolutionSubmit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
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
        if ($.fn.DataTable.isDataTable('#solutionTable')) {
            $('#solutionTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#solutionTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('employee.workshopmanager.solution.data') }}",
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
                      <a class="me-2 p-2 edit-solution-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-solution-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'complaintName',
                    name: 'complaintName'
                },
                {
                    data: 'solutionName',
                    name: 'solutionName'
                },
                {
                    data: 'solutionDescription',
                    name: 'solutionDescription'
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'text-center',
                    render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>`
                },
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

        // Add finance validation
        $('#addSolutionForm').validate({
            rules: {
                complaintId: {
                    required: true,
                },
                solutionName: {
                    required: true,
                },
            },
            messages: {
                complaintId: {
                    required: "Please select complaint",
                },
                solutionName: {
                    required: "Please enter solution name",
                },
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
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#add-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);
                fd.set('status', $('#status-add').is(':checked') ? 1 : 0);

                $.ajax({
                    url: "{{ route('employee.workshopmanager.solution.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addSolutionSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-solution').modal('hide');
                        form.reset();
                        $('#addSolutionForm').validate().resetForm();
                        $('#addSolutionForm .is-valid, #addSolutionForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Solution added') || alert('Solution added');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#add-${(el.attr('id')||k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                        errSpan.insertAfter(el);
                                    }
                                }
                            });
                        } else {
                            window.toastr?.error('Error adding solution') || alert('Error adding solution');
                        }
                    },
                    complete: function() {
                        $('#addSolutionSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add solution end

        // ============ Edit button - load existing solution data ============
        $('#solutionTable').on('click', '.edit-solution-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/employee/workshop-manager/solution/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    // Populate other fields
                    $('#edit_complaintId').val(d.complaintId || '');
                    $('#edit_solutionName').val(d.solutionName || '');
                    $('#edit_solutionDescription').val(d.solutionDescription || '');

                    // Show modal
                    $('#edit-solution').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ========== Edit finance Validation & AJAX ==========
        $('#editSolutionForm').validate({
            rules: {
                complaintId: {
                    required: true,
                },
                solutionName: {
                    required: true,
                },
            },
            messages: {
                complaintId: {
                    required: "Please select complaint",
                },
                solutionName: {
                    required: "Please enter solution name",
                },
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
            highlight: function(el) {
                $(el).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function(el) {
                $(el).removeClass('is-invalid').addClass('is-valid');
                const id = el.id || el.name;
                $(`#edit-${id}-error`).addClass('d-none').text('');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const fd = new FormData(form);
                fd.set('status', $('#edit_status').is(':checked') ? 1 : 0);

                // ensure encrypted id present
                const enc = $('#edit_encrypted_id').val();
                if (!enc) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/employee/workshop-manager/solution/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editSolutionSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-solution').modal('hide');
                        $('#editSolutionForm')[0].reset();
                        $('#editSolutionForm').validate().resetForm();
                        $('#editSolutionForm .is-valid, #editSolutionForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Solution updated') || alert('Solution updated');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                const el = $(`[name="${k}"]`);
                                if (el.length) {
                                    el.addClass('is-invalid');
                                    const target = $(`#edit-${(el.attr('id')||k)}-error`);
                                    if (target.length) {
                                        target.removeClass('d-none').text(errs[k][0]);
                                    } else {
                                        const errSpan = $(`<span class="text-danger small">${errs[k][0]}</span>`);
                                        errSpan.insertAfter(el);
                                    }
                                }
                            });
                        } else {
                            window.toastr?.error('Error updating solution') || alert('Error updating solution');
                        }
                    },
                    complete: function() {
                        $('#editSolutionSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit solution end

        // ------------- DELETE -------------
        $('#solutionTable').on('click', '.delete-solution-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('employee/workshop-manager/solution/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this solution?",
                icon: "question",
                showCancelButton: true,
                cancelButtonText: 'No',
                buttonsStyling: false,
                confirmButtonText: "Yes",
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            table.ajax.reload(null, false);
                            toastr.success(res.success || 'Deleted');
                        },
                        error: function() {
                            toastr.error('Delete failed');
                        }
                    });
                }
            });
        });

    }); // end ready
</script>
@endpush