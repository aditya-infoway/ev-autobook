@extends('employee.layouts.app')
@section('title', 'Parts')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Parts</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-parts"><i
                        class="ti ti-circle-plus me-1"></i>Add Parts</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="partsTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Part Name</th>
                                <th>Part Code</th>
                                <th>Short Name</th>
                                <th>HSN Code</th>
                                <th>Tax Slab</th>
                                <th>Group</th>
                                <th>Unit</th>
                                <th>Purchese Price</th>
                                <th>Sales Price</th>
                                <th>Opening Stock</th>
                                <th>Status</th>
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

<div class="modal fade" id="add-parts">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Parts</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addPartsForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Part Name</label>
                            <input type="text" class="form-control" placeholder="Enter Part Name" name="partName" id="add_partName">
                            <div id="add-add_partName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Part Code</label>
                            <input type="text" class="form-control" placeholder="Enter Part Code" name="partCode" id="add_partCode">
                            <div id="add-add_partCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Short Name</label>
                            <input type="text" class="form-control" placeholder="Enter Short" name="shortName" id="add_shortName">
                            <div id="add-add_shortName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">HSN Code</label>
                            <input type="text" class="form-control" placeholder="Enter HSN Code" name="hsnCode" id="add_hsnCode">
                            <div id="add-add_hsnCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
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
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">List of Group</label>
                            <select class="form-select" name="listofGroup" id="add_listofGroup">
                                <option selected disabled>Select group</option>
                                <option>Group A</option>
                                <option>Group B</option>
                                <option>Group C</option>
                            </select>
                            <div id="add-add_listofGroup-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Unit</label>
                            <select class="form-select" name="unit" id="add_unit">
                                <option selected disabled>Select unit</option>
                                <option>Piece</option>
                                <option>Box</option>
                                <option>Kg</option>
                                <option>Lit</option>
                                <option>Set</option>
                                <option>Dozen</option>
                            </select>
                            <div id="add-add_unit-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Purchese Price (Without GST)</label>
                            <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePrice" id="add_purchesePrice">
                            <div id="add-add_purchesePrice-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Sales Price (Without GST)</label>
                            <input type="text" class="form-control" placeholder="Enter Sales Price" name="salesPrice" id="add_salesPrice">
                            <div id="add-add_salesPrice-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Op. Stock </label>
                            <input type="text" class="form-control" placeholder="Enter P. Stock" name="openingStock" id="add_openingStock">
                            <div id="add-add_openingStock-error" class="invalid-feedback d-none"></div>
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
                    <button type="submit" id="addPartsSubmit" class="btn btn-primary">Add Parts</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-parts">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Parts</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editPartsForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Part Name</label>
                            <input type="text" class="form-control" placeholder="Enter Part Name" name="partName" id="edit_partName">
                            <div id="edit-edit_partName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Part Code</label>
                            <input type="text" class="form-control" placeholder="Enter Part Code" name="partCode" id="edit_partCode">
                            <div id="edit-edit_partCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Short Name</label>
                            <input type="text" class="form-control" placeholder="Enter Short" name="shortName" id="edit_shortName">
                            <div id="edit-edit_shortName-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">HSN Code</label>
                            <input type="text" class="form-control" placeholder="Enter HSN Code" name="hsnCode" id="edit_hsnCode">
                            <div id="edit-edit_hsnCode-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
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
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">List of Group</label>
                            <select class="form-select" name="listofGroup" id="edit_listofGroup">
                                <option selected disabled>Select group</option>
                                <option>Group A</option>
                                <option>Group B</option>
                                <option>Group C</option>
                            </select>
                            <div id="edit-edit_listofGroup-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Unit</label>
                            <select class="form-select" name="unit" id="edit_unit">
                                <option selected disabled>Select unit</option>
                                <option>Piece</option>
                                <option>Box</option>
                                <option>Kg</option>
                                <option>Lit</option>
                                <option>Set</option>
                                <option>Dozen</option>
                            </select>
                            <div id="edit-edit_unit-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Purchese Price (Without GST)</label>
                            <input type="text" class="form-control" placeholder="Enter Purchese Price" name="purchesePrice" id="edit_purchesePrice">
                            <div id="edit-edit_purchesePrice-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="form-label fw-semibold">Sales Price (Without GST)</label>
                            <input type="text" class="form-control" placeholder="Enter Sales Price" name="salesPrice" id="edit_salesPrice">
                            <div id="edit-edit_salesPrice-error" class="invalid-feedback d-none"></div>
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
                    <button type="submit" id="editPartsSubmit" class="btn btn-primary">Save Changes</button>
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
        if ($.fn.DataTable.isDataTable('#partsTable')) {
            $('#partsTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#partsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('employee.workshopmanager.parts.data') }}",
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
                      <a class="me-2 p-2 edit-parts-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-parts-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'partName',
                    name: 'partName'
                },
                {
                    data: 'partCode',
                    name: 'partCode'
                },
                {
                    data: 'shortName',
                    name: 'shortName'
                },
                {
                    data: 'hsnCode',
                    name: 'hsnCode'
                },
                {
                    data: 'taxSlab',
                    name: 'taxSlab'
                },
                {
                    data: 'listofGroup',
                    name: 'listofGroup'
                },
                {
                    data: 'unit',
                    name: 'unit'
                },
                {
                    data: 'purchesePrice',
                    name: 'purchesePrice'
                },
                {
                    data: 'salesPrice',
                    name: 'salesPrice'
                },
                {
                    data: 'openingStock',
                    name: 'openingStock'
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
        $('#addPartsForm').validate({
            rules: {
                partName: {
                    required: true,
                },
                partCode: {
                    required: true,
                },
                shortName: {
                    required: true,
                },
                hsnCode: {
                    required: true,
                },
                taxSlab: {
                    required: true,
                },
                listofGroup: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                purchesePrice: {
                    required: true,
                    number: true,
                },
                salesPrice: {
                    required: true,
                    number: true,
                },
                openingStock: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                partName: {
                    required: "Please enter part name",
                },
                partCode: {
                    required: "Please enter part code",
                },
                shortName: {
                    required: "Please enter short name",
                },
                hsnCode: {
                    required: "Please enter hsn code",
                },
                taxSlab: {
                    required: "Please select tax slab",
                },
                listofGroup: {
                    required: "Please select group",
                },
                unit: {
                    required: "Please select unit",
                },
                purchesePrice: {
                    required: "Please enter purchese price",
                    number: "Please enter only number",
                },
                salesPrice: {
                    required: "Please enter sales price",
                    number: "Please enter only number",
                },
                openingStock: {
                    required: "Please enter opening stock",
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
                    url: "{{ route('employee.workshopmanager.parts.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addPartsSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-parts').modal('hide');
                        form.reset();
                        $('#addPartsForm').validate().resetForm();
                        $('#addPartsForm .is-valid, #addPartsForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Parts added') || alert('Parts added');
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
                            window.toastr?.error('Error adding parts') || alert('Error adding parts');
                        }
                    },
                    complete: function() {
                        $('#addPartsSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add parts end

        // ============ Edit button - load existing parts data ============
        $('#partsTable').on('click', '.edit-parts-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/employee/workshop-manager/parts/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    // Populate other fields
                    $('#edit_partName').val(d.partName || '');
                    $('#edit_partCode').val(d.partCode || '');
                    $('#edit_hsnCode').val(d.hsnCode || '');
                    $('#edit_shortName').val(d.shortName || '');
                    $('#edit_taxSlab').val(d.taxSlab || '');
                    $('#edit_listofGroup').val(d.listofGroup || '');
                    $('#edit_unit').val(d.unit || '');
                    $('#edit_purchesePrice').val(d.purchesePrice || '');
                    $('#edit_salesPrice').val(d.salesPrice || '');

                    // Show modal
                    $('#edit-parts').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ========== Edit finance Validation & AJAX ==========
        $('#editPartsForm').validate({
            rules: {
                partName: {
                    required: true,
                },
                partCode: {
                    required: true,
                },
                shortName: {
                    required: true,
                },
                hsnCode: {
                    required: true,
                },
                taxSlab: {
                    required: true,
                },
                listofGroup: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                purchesePrice: {
                    required: true,
                    number: true,
                },
                salesPrice: {
                    required: true,
                    number: true,
                },
                openingStock: {
                    required: true,
                    number: true,
                },
            },
            messages: {
                partName: {
                    required: "Please enter part name",
                },
                partCode: {
                    required: "Please enter part code",
                },
                shortName: {
                    required: "Please enter short name",
                },
                hsnCode: {
                    required: "Please enter hsn code",
                },
                taxSlab: {
                    required: "Please select tax slab",
                },
                listofGroup: {
                    required: "Please select group",
                },
                unit: {
                    required: "Please select unit",
                },
                purchesePrice: {
                    required: "Please enter purchese price",
                    number: "Please enter only number",
                },
                salesPrice: {
                    required: "Please enter sales price",
                    number: "Please enter only number",
                },
                openingStock: {
                    required: "Please enter opening stock",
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
                    url: `/employee/workshop-manager/parts/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editPartsSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-parts').modal('hide');
                        $('#editPartsForm')[0].reset();
                        $('#editPartsForm').validate().resetForm();
                        $('#editPartsForm .is-valid, #editPartsForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Parts updated') || alert('Parts updated');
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
                            window.toastr?.error('Error updating parts') || alert('Error updating parts');
                        }
                    },
                    complete: function() {
                        $('#editPartsSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit parts end

        // ------------- DELETE -------------
        $('#partsTable').on('click', '.delete-parts-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('employee/workshop-manager/parts/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this parts?",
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