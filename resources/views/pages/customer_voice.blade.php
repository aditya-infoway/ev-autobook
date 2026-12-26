@extends('layouts.app')
@section('title', 'Customer Voice')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Customer Voice</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-customer-voice"><i
                        class="ti ti-circle-plus me-1"></i>Add Customer Voice</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="customerVoiceTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Customer Voice</th>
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

<div class="modal fade" id="add-customer-voice">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Customer Voice</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addCustomerVoiceForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label class="form-label fw-semibold">Customer Voice</label>
                                <input type="text" class="form-control" placeholder="Enter Customer Voice" name="customerVoice" id="add_customerVoice">
                                <div id="add-add_customerVoice-error" class="invalid-feedback d-none"></div>
                            </div>
                        </div>

                    <!-- Check Point Type (multiple) -->
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">Check Point Type<span class="text-danger ms-1">*</span></label>
                            <button type="button" class="btn btn-sm btn-primary add-checkpoint-btn" data-target="#addCheckpointList">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                        <div id="addCheckpointList"></div>
                        <div id="add-add_checkpoint_first-error" class="text-danger small d-none"></div>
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
                    <button type="submit" id="addCustomerVoiceSubmit" class="btn btn-primary">Add Customer Voice</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-customer-voice">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Customer Voice</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editCustomerVoiceForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label class="form-label fw-semibold">Customer Voice</label>
                            <input type="text" class="form-control" placeholder="Enter Customer Voice" name="customerVoice" id="edit_customerVoice">
                            <div id="edit-edit_customerVoice-error" class="invalid-feedback d-none"></div>
                        </div>
                    </div>

                    <!-- Check Point Type (multiple) -->
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">Check Point Type<span class="text-danger ms-1">*</span></label>
                            <button type="button" class="btn btn-sm btn-primary add-checkpoint-btn" data-target="#editCheckpointList">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                        <div id="editCheckpointList"></div>
                        <div id="edit-edit_checkpoint_first-error" class="text-danger small d-none"></div>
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
                    <button type="submit" id="editCustomerVoiceSubmit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="view-customer-voice">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Customer Voice Details</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-3"><strong>Customer Voice:</strong> <span id="view_customerVoice"></span></p>
                <table class="table table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Check Point Type</th>
                        </tr>
                    </thead>
                    <tbody id="view_checkpoints"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // ---------- Check point rows ----------
        function addCheckpointRow(list, value = '') {
            const row = $(`
                <div class="input-group mb-2 checkpoint-row">
                    <input type="text" class="form-control" name="checkpoints[]" maxlength="255" placeholder="Enter Check Point Type">
                    <button type="button" class="btn btn-danger remove-checkpoint-btn"><i class="ti ti-trash"></i></button>
                </div>`);
            row.find('input').val(value);

            // pehli row required hai: id do aur delete button hata do
            if (!$(list).children('.checkpoint-row').length) {
                const prefix = list === '#addCheckpointList' ? 'add' : 'edit';
                row.find('input').attr('id', `${prefix}_checkpoint_first`);
                row.find('.remove-checkpoint-btn').remove();
            }
            $(list).append(row);
            return row;
        }

        function resetCheckpoints(list) {
            $(list).empty();
            addCheckpointRow(list);
        }

        resetCheckpoints('#addCheckpointList');

        $(document).on('click', '.add-checkpoint-btn', function() {
            addCheckpointRow($(this).data('target')).find('input').focus();
        });

        $(document).on('click', '.remove-checkpoint-btn', function() {
            $(this).closest('.checkpoint-row').remove();
        });

        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#customerVoiceTable')) {
            $('#customerVoiceTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#customerVoiceTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('customer-voice.data') }}",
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
                      <a class="me-2 p-2 view-customer-voice-btn" href="#" data-id="${enc}">
                        <i data-feather="eye"></i>
                      </a>
                      <a class="me-2 p-2 edit-customer-voice-btn" href="#" data-id="${enc}">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-customer-voice-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'customerVoice',
                    name: 'customerVoice',
                    render: $.fn.dataTable.render.text()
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
        $('#addCustomerVoiceForm').validate({
            rules: {
                customerVoice: {
                    required: true,
                },
                'checkpoints[]': {
                    required: true,
                    normalizer: v => $.trim(v),
                },
            },
            messages: {
                customerVoice: {
                    required: "Please enter customer voice",
                },
                'checkpoints[]': {
                    required: "Please enter check point type",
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
                    url: "{{ route('customer-voice.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addCustomerVoiceSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-customer-voice').modal('hide');
                        form.reset();
                        resetCheckpoints('#addCheckpointList');
                        $('#addCustomerVoiceForm').validate().resetForm();
                        $('#addCustomerVoiceForm .is-valid, #addCustomerVoiceForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Customer voice added') || alert('Customer voice added');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                if (k.startsWith('checkpoints')) toastr.error(errs[k][0]);
                                const el = $(`#add-customer-voice [name="${k}"]`);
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
                            window.toastr?.error('Error adding customer voice') || alert('Error adding customer voice');
                        }
                    },
                    complete: function() {
                        $('#addCustomerVoiceSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add scheme end

        // ============ Edit button - load existing scheme data ============
        $('#customerVoiceTable').on('click', '.edit-customer-voice-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/customer-voice/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // pichli baar ke error saaf karo
                    $('#editCustomerVoiceForm').validate().resetForm();
                    $('#editCustomerVoiceForm .is-valid, #editCustomerVoiceForm .is-invalid').removeClass('is-valid is-invalid');
                    $('#edit-edit_customerVoice-error, #edit-edit_checkpoint_first-error').addClass('d-none').text('');

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    // Populate other fields
                    $('#edit_customerVoice').val(d.customerVoice || '');

                    // Check points
                    $('#editCheckpointList').empty();
                    (d.checkpoints || []).forEach(c => addCheckpointRow('#editCheckpointList', c.checkPointType));
                    // purane record me check point na ho to ek khali row
                    if (!(d.checkpoints || []).length) addCheckpointRow('#editCheckpointList');

                    // Show modal
                    $('#edit-customer-voice').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ============ View (eye) button ============
        $('#customerVoiceTable').on('click', '.view-customer-voice-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');

            $.get(`/customer-voice/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};
                    const list = d.checkpoints || [];
                    const body = $('#view_checkpoints').empty();

                    $('#view_customerVoice').text(d.customerVoice || '');

                    if (!list.length) {
                        body.append('<tr><td colspan="2" class="text-center">No check point added</td></tr>');
                    }
                    list.forEach(function(c, i) {
                        $('<tr>')
                            .append($('<td>').text(i + 1))
                            .append($('<td>').text(c.checkPointType))
                            .appendTo(body);
                    });

                    $('#view-customer-voice').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });

        // ========== Edit finance Validation & AJAX ==========
        $('#editCustomerVoiceForm').validate({
            rules: {
                customerVoice: {
                    required: true,
                },
                'checkpoints[]': {
                    required: true,
                    normalizer: v => $.trim(v),
                },
            },
            messages: {
                customerVoice: {
                    required: "Please enter customer voice",
                },
                'checkpoints[]': {
                    required: "Please enter check point type",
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
                    url: `/customer-voice/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editCustomerVoiceSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-customer-voice').modal('hide');
                        $('#editCustomerVoiceForm')[0].reset();
                        $('#editCustomerVoiceForm').validate().resetForm();
                        $('#editCustomerVoiceForm .is-valid, #editCustomerVoiceForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Customer voice updated') || alert('Customer voice updated');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errs = xhr.responseJSON.errors;
                            Object.keys(errs).forEach(function(k) {
                                if (k.startsWith('checkpoints')) toastr.error(errs[k][0]);
                                const el = $(`#edit-customer-voice [name="${k}"]`);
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
                            window.toastr?.error('Error updating customer voice') || alert('Error updating customer voice');
                        }
                    },
                    complete: function() {
                        $('#editCustomerVoiceSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit scheme end

        // ------------- DELETE -------------
        $('#customerVoiceTable').on('click', '.delete-customer-voice-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('customer-voice/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this customer voice?",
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