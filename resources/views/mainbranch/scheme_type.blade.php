@extends('mainbranch.layouts.app')
@section('title', 'Scheme Type')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Scheme Type</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-scheme-type"><i
                        class="ti ti-circle-plus me-1"></i>Add Scheme Type</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="schemeTypeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Scheme Type</th>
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

<div class="modal fade" id="add-scheme-type">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Scheme Type</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addSchemeTypeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                        <div class="form-group mt-3">
                            <label class="form-label fw-semibold">Scheme Type</label>
                            <input type="text" class="form-control" placeholder="Enter Scheme Type" name="schemeTypeName" id="add_schemeTypeName">
                            <div id="add-add_schemeTypeName-error" class="invalid-feedback d-none"></div>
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
                    <button type="submit" id="addSchemeTypeSubmit" class="btn btn-primary">Add Scheme Type</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-scheme-type">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Scheme Type</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editSchemeTypeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="form-group mt-3">
                        <label class="form-label fw-semibold">Scheme Type</label>
                        <input type="text" class="form-control" placeholder="Enter Scheme Type" name="schemeTypeName" id="edit_schemeTypeName">
                        <div id="edit-edit_schemeTypeName-error" class="invalid-feedback d-none"></div>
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
                    <button type="submit" id="editSchemeTypeSubmit" class="btn btn-primary">Save Changes</button>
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
        if ($.fn.DataTable.isDataTable('#schemeTypeTable')) {
            $('#schemeTypeTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#schemeTypeTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('main-branch.scheme-type.data') }}",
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
                      <a class="me-2 p-2 edit-scheme-type-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-scheme-type-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'schemeTypeName',
                    name: 'schemeTypeName'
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
        $('#addSchemeTypeForm').validate({
            rules: {
                schemeTypeName: {
                    required: true,
                },
            },
            messages: {
                schemeTypeName: {
                    required: "Please enter scheme type",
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
                    url: "{{ route('main-branch.scheme-type.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addSchemeTypeSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-scheme-type').modal('hide');
                        form.reset();
                        $('#addSchemeTypeForm').validate().resetForm();
                        $('#addSchemeTypeForm .is-valid, #addSchemeTypeForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Scheme type added') || alert('Scheme type added');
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
                            window.toastr?.error('Error adding scheme type') || alert('Error adding scheme type');
                        }
                    },
                    complete: function() {
                        $('#addSchemeTypeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add scheme end

        // ============ Edit button - load existing scheme data ============
        $('#schemeTypeTable').on('click', '.edit-scheme-type-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/main-branch/scheme-type/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    // Populate other fields
                    $('#edit_schemeTypeName').val(d.schemeTypeName || '');

                    // Show modal
                    $('#edit-scheme-type').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ========== Edit finance Validation & AJAX ==========
        $('#editSchemeTypeForm').validate({
            rules: {
                schemeTypeName: {
                    required: true,
                },
            },
            messages: {
                schemeTypeName: {
                    required: "Please enter scheme type",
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
                    url: `/main-branch/scheme-type/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editSchemeTypeSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-scheme-type').modal('hide');
                        $('#editSchemeTypeForm')[0].reset();
                        $('#editSchemeTypeForm').validate().resetForm();
                        $('#editSchemeTypeForm .is-valid, #editSchemeTypeForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('scheme type updated') || alert('scheme type updated');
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
                            window.toastr?.error('Error updating scheme type') || alert('Error updating scheme type');
                        }
                    },
                    complete: function() {
                        $('#editSchemeTypeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit scheme end

        // ------------- DELETE -------------
        $('#schemeTypeTable').on('click', '.delete-scheme-type-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('main-branch/scheme-type/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this scheme type?",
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