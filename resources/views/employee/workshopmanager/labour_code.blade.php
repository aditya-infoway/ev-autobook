@extends('employee.layouts.app')
@section('title', 'Labour Code')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Labour Code</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-labour"><i
                        class="ti ti-circle-plus me-1"></i>Add Labour Code</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="labourTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Labour Name</th>
                                <th>Labour Code</th>
                                <th>HSN Code</th>
                                <th>Labour Time</th>
                                <th>Labour Rate</th>
                                <th>Tax Slab</th>
                                <th>Total Labour Charge</th>
                                <th>Taxable Labour Charge</th>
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

<div class="modal fade" id="add-labour">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Labour Code</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addLabourCodeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Labour Name</label>
                                <input type="text" class="form-control" placeholder="Enter Labour Name" name="labourName" id="add_labourName">
                                <div id="add-add_labourName-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Labour Code</label>
                                <input type="text" class="form-control" placeholder="Enter Labour Code" name="labourCode" id="add_labourCode">
                                <div id="add-add_labourCode-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">HSN Code</label>
                                <input type="text" class="form-control" placeholder="Enter HSN Code" name="hsnCode" id="add_hsnCode">
                                <div id="add-add_hsnCode-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Labour Time</label>
                                <input type="text" class="form-control" placeholder="Enter Labour Time" name="labourTime" id="add_labourTime">
                                <div id="add-add_labourTime-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Labour Rate</label>
                                <input type="text" class="form-control" placeholder="Enter Labour Rate" name="labourRate" id="add_labourRate">
                                <div id="add-add_labourRate-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label">Tax Slab</label>
                                <select class="form-select" name="taxSlab" id="add_taxSlab">
                                    <option selected disabled>Choose tax slab</option>
                                    <option value="0">0%</option>
                                    <option value="5">5%</option>
                                    <option value="12">12%</option>
                                    <option value="18">18%</option>
                                    <option value="28">28%</option>
                                </select>
                                <div id="add-add_taxSlab-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Total Labour Charge</label>
                                <input type="text" class="form-control" placeholder="Enter Total Labour Charge" name="totalLabourCharge" id="add_totalLabourCharge">
                                <div id="add-add_totalLabourCharge-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="form-label fw-semibold">Taxable Labour Charge</label>
                                <input type="text" class="form-control" placeholder="Enter Taxable Labour Charge" name="taxableLabourCharge" id="add_taxableLabourCharge" readonly>
                                <div id="add-add_taxableLabourCharge-error" class="invalid-feedback d-none"></div>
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
                    <button type="submit" id="addLabourCodeSubmit" class="btn btn-primary">Add Labour Code</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-labour">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Labour Code</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editLabourCodeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Labour Name</label>
                            <input type="text" class="form-control" placeholder="Enter Labour Name" name="labourName" id="edit_labourName">
                            <div id="edit-edit_labourName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Labour Code</label>
                            <input type="text" class="form-control" placeholder="Enter Labour Code" name="labourCode" id="edit_labourCode">
                            <div id="edit-edit_labourCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">HSN Code</label>
                            <input type="text" class="form-control" placeholder="Enter HSN Code" name="hsnCode" id="edit_hsnCode">
                            <div id="edit-edit_hsnCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Labour Time</label>
                            <input type="text" class="form-control" placeholder="Enter Labour Time" name="labourTime" id="edit_labourTime">
                            <div id="edit-edit_labourTime-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Labour Rate</label>
                            <input type="text" class="form-control" placeholder="Enter Labour Rate" name="labourRate" id="edit_labourRate">
                            <div id="edit-edit_labourRate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label">Tax Slab</label>
                            <select class="form-select" name="taxSlab" id="edit_taxSlab">
                                <option selected disabled>Choose tax slab</option>
                                <option value="0">0%</option>
                                <option value="5">5%</option>
                                <option value="12">12%</option>
                                <option value="18">18%</option>
                                <option value="28">28%</option>
                            </select>
                            <div id="edit-edit_taxSlab-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Total Labour Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Total Labour Charge" name="totalLabourCharge" id="edit_totalLabourCharge">
                            <div id="edit-edit_totalLabourCharge-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="form-label fw-semibold">Taxable Labour Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Taxable Labour Charge" name="taxableLabourCharge" id="edit_taxableLabourCharge" readonly>
                            <div id="edit-edit_taxableLabourCharge-error" class="invalid-feedback d-none"></div>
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
                    <button type="submit" id="editLabourCodeSubmit" class="btn btn-primary">Save Changes</button>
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
        if ($.fn.DataTable.isDataTable('#labourTable')) {
            $('#labourTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#labourTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('employee.workshopmanager.labour-code.data') }}",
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
                      <a class="me-2 p-2 edit-labour-code-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-labour-code-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'labourName',
                    name: 'labourName'
                },
                {
                    data: 'labourCode',
                    name: 'labourCode'
                },
                {
                    data: 'hsnCode',
                    name: 'hsnCode'
                },
                {
                    data: 'labourTime',
                    name: 'labourTime'
                },
                {
                    data: 'labourRate',
                    name: 'labourRate'
                },
                {
                    data: 'taxSlab',
                    name: 'taxSlab'
                },
                {
                    data: 'totalLabourCharge',
                    name: 'totalLabourCharge'
                },
                {
                    data: 'taxableLabourCharge',
                    name: 'taxableLabourCharge'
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

        // ================= TAXABLE LABOUR CHARGE CALCULATION =================

        // Add this code inside $(function() { ... });

        function calculateTaxableLabourCharge(prefix = 'add') {

            let labourRate = parseFloat($(`#${prefix}_labourRate`).val()) || 0;
            let taxSlab = parseFloat($(`#${prefix}_taxSlab`).val()) || 0;

            // Tax amount calculation
            let taxAmount = (labourRate * taxSlab) / 100;

            // Taxable Labour Charge
            let taxableCharge = labourRate + taxAmount;

            // Set value with 2 decimal
            $(`#${prefix}_taxableLabourCharge`).val(taxableCharge.toFixed(2));
        }

        // Auto calculate on change
        $('#add_labourRate, #add_taxSlab').on('keyup change', function () {
            calculateTaxableLabourCharge('add');
        });

        $('#edit_labourRate, #edit_taxSlab').on('keyup change', function () {
            calculateTaxableLabourCharge('edit');
        });

        // Add finance validation
        $('#addLabourCodeForm').validate({
            rules: {
                labourName: {
                    required: true,
                },
                labourCode: {
                    required: true,
                },
                hsnCode: {
                    required: true,
                },
                labourTime: {
                    required: true,
                },
                taxSlab: {
                    required: true,
                },
                labourRate: {
                    required: true,
                    number: true,
                },
                totalLabourCharge: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                labourName: {
                    required: "Please enter labour name",
                },
                labourCode: {
                    required: "Please enter labour code",
                },
                hsnCode: {
                    required: "Please enter hsn code",
                },
                labourTime: {
                    required: "Please enter labour time",
                },
                taxSlab: {
                    required: "Please select tax slab",
                },
                labourRate: {
                    required: "Please enter labour rate",
                    number: "Please enter only number",
                },
                totalLabourCharge: {
                    required: "Please enter total labour charge",
                    number: "Please enter only number",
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
                    url: "{{ route('employee.workshopmanager.labour-code.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addLabourCodeSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-labour').modal('hide');
                        form.reset();
                        $('#addLabourCodeForm').validate().resetForm();
                        $('#addLabourCodeForm .is-valid, #addLabourCodeForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Labour code added') || alert('Labour code added');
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
                            window.toastr?.error('Error adding labour code') || alert('Error adding labour code');
                        }
                    },
                    complete: function() {
                        $('#addLabourCodeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add scheme end

        // ============ Edit button - load existing scheme data ============
        $('#labourTable').on('click', '.edit-labour-code-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/employee/workshop-manager/labour-code/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    // Populate other fields
                    $('#edit_labourName').val(d.labourName || '');
                    $('#edit_labourCode').val(d.labourCode || '');
                    $('#edit_hsnCode').val(d.hsnCode || '');
                    $('#edit_labourTime').val(d.labourTime || '');
                    $('#edit_labourRate').val(d.labourRate || '');
                    $('#edit_taxSlab').val(d.taxSlab || '');
                    $('#edit_totalLabourCharge').val(d.totalLabourCharge || '');
                    $('#edit_taxableLabourCharge').val(d.taxableLabourCharge || '');

                    // Show modal
                    $('#edit-labour').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ========== Edit finance Validation & AJAX ==========
        $('#editLabourCodeForm').validate({
            rules: {
                labourName: {
                    required: true,
                },
                labourCode: {
                    required: true,
                },
                hsnCode: {
                    required: true,
                },
                labourTime: {
                    required: true,
                },
                taxSlab: {
                    required: true,
                },
                labourRate: {
                    required: true,
                    number: true,
                },
                totalLabourCharge: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                labourName: {
                    required: "Please enter labour name",
                },
                labourCode: {
                    required: "Please enter labour code",
                },
                hsnCode: {
                    required: "Please enter hsn code",
                },
                labourTime: {
                    required: "Please enter labour time",
                },
                taxSlab: {
                    required: "Please select tax slab",
                },
                labourRate: {
                    required: "Please enter labour rate",
                    number: "Please enter only number",
                },
                totalLabourCharge: {
                    required: "Please enter total labour charge",
                    number: "Please enter only number",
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
                    url: `/employee/workshop-manager/labour-code/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editLabourCodeSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-labour').modal('hide');
                        $('#editLabourCodeForm')[0].reset();
                        $('#editLabourCodeForm').validate().resetForm();
                        $('#editLabourCodeForm .is-valid, #editLabourCodeForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Labour code updated') || alert('Labour code updated');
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
                            window.toastr?.error('Error updating labour code') || alert('Error updating labour code');
                        }
                    },
                    complete: function() {
                        $('#editLabourCodeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit scheme end

        // ------------- DELETE -------------
        $('#labourTable').on('click', '.delete-labour-code-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('employee/workshop-manager/labour-code/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this labour code?",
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