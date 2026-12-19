@extends('mainbranch.layouts.app')
@section('title', 'Finance Scheme')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Finance Scheme</div>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-scheme"><i
                        class="ti ti-circle-plus me-1"></i>Add Finance Scheme</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="schemeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Financer</th>
                                <th>Scheme Name</th>
                                <th>Loan ROI</th>
                                <th>Processing Charge</th>
                                <th>Stamp Duty</th>
                                <th>Do Charge</th>
                                <th>Other Charge</th>
                                <th>EMI</th>
                                <th>Value Type</th>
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

<div class="modal fade" id="add-scheme">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add Finance Scheme</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addSchemeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="row pb-3">
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label">Financer</label>
                            <select class="form-control select2" id="add_useraccountId" name="useraccountId">
                                <option value="">Select Financer</option>
                                @foreach($useraccountList as $useraccount)
                                    <option value="{{ $useraccount->id }}">{{ $useraccount->accountName }}</option>
                                @endforeach
                            </select>
                            <div id="add-add_useraccountId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Scheme Name</label>
                            <input type="text" class="form-control" placeholder="Enter Scheme Name" name="schemeName" id="add_schemeName">
                            <div id="add-add_schemeName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Load ROI</label>
                            <input type="text" class="form-control" placeholder="Enter Load ROI" name="loanROI" id="add_loanROI">
                            <div id="add-add_loanROI-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Processing Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Processing Charge" name="processingCharge" id="add_processingCharge">
                            <div id="add-add_processingCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Stamp Duty</label>
                            <input type="text" class="form-control" placeholder="Enter Stamp Duty" name="stampDuty" id="add_stampDuty">
                            <div id="add-add_stampDuty-error" class="invalid-feedback d-none"></div>
                        </div>
                        
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Do Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Do Charge" name="doCharge" id="add_doCharge">
                            <div id="add-add_doCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Other Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Other Charge" name="otherCharge" id="add_otherCharge">
                            <div id="add-add_otherCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">EMI</label>
                            <input type="text" class="form-control" placeholder="Enter EMI" name="emiMonth" id="add_emiMonth">
                            <div id="add-add_emiMonth-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Quotation Value Type</label>
                            <select class="form-control" name="valueType" id="add_valueType">
                                <option value="auto">Auto (values are set automatically from the scheme)</option>
                                <option value="manual">Manual (values are entered in the quotation)</option>
                            </select>
                            <div id="add-add_valueType-error" class="invalid-feedback d-none"></div>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="addSchemeSubmit" class="btn btn-primary">Add Scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-scheme">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Finance Scheme</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editSchemeForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row pb-3">
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label">Financer</label>
                            <select class="form-control select2" id="edit_useraccountId" name="useraccountId">
                                <option value="">Select Financer</option>
                                @foreach($useraccountList as $useraccount)
                                    <option value="{{ $useraccount->id }}">{{ $useraccount->accountName }}</option>
                                @endforeach
                            </select>
                            <div id="edit-edit_useraccountId-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Scheme Name</label>
                            <input type="text" class="form-control" placeholder="Enter Scheme Name" name="schemeName" id="edit_schemeName">
                            <div id="edit-edit_schemeName-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Load ROI</label>
                            <input type="text" class="form-control" placeholder="Enter Load ROI" name="loanROI" id="edit_loanROI">
                            <div id="edit-edit_loanROI-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Processing Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Processing Charge" name="processingCharge" id="edit_processingCharge">
                            <div id="edit-edit_processingCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Stamp Duty</label>
                            <input type="text" class="form-control" placeholder="Enter Stamp Duty" name="stampDuty" id="edit_stampDuty">
                            <div id="edit-edit_stampDuty-error" class="invalid-feedback d-none"></div>
                        </div>
                        
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Do Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Do Charge" name="doCharge" id="edit_doCharge">
                            <div id="edit-edit_doCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Other Charge</label>
                            <input type="text" class="form-control" placeholder="Enter Other Charge" name="otherCharge" id="edit_otherCharge">
                            <div id="edit-edit_otherCharge-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">EMI</label>
                            <input type="text" class="form-control" placeholder="Enter EMI" name="emiMonth" id="edit_emiMonth">
                            <div id="edit-edit_emiMonth-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Quotation Value Type</label>
                            <select class="form-control" name="valueType" id="edit_valueType">
                                <option value="auto" selected>Auto (values are set automatically from the scheme)</option>
                                <option value="manual">Manual (values are entered in the quotation)</option>
                            </select>
                            <div id="edit-edit_valueType-error" class="invalid-feedback d-none"></div>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="editSchemeSubmit" class="btn btn-primary">Save Changes</button>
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
        if ($.fn.DataTable.isDataTable('#schemeTable')) {
            $('#schemeTable').DataTable().destroy();
        }

        // DataTable (shows categoryName returned by server)
        const table = $('#schemeTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('main-branch.finance-scheme.data') }}",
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
                      <a class="me-2 p-2 edit-scheme-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-scheme-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'accountName',
                    name: 'accountName'
                },
                {
                    data: 'schemeName',
                    name: 'schemeName'
                },
                {
                    data: 'loanROI',
                    name: 'loanROI'
                },
                {
                    data: 'processingCharge',
                    name: 'processingCharge'
                },
                {
                    data: 'stampDuty',
                    name: 'stampDuty'
                },
                {
                    data: 'doCharge',
                    name: 'doCharge'
                },
                {
                    data: 'otherCharge',
                    name: 'otherCharge'
                },
                {
                    data: 'emiMonth',
                    name: 'emiMonth'
                },
                {
                    data: 'valueType',
                    name: 'valueType',
                    className: 'text-center',
                    render: d => `<span class="badge ${d === 'manual' ? 'bg-warning' : 'bg-info'}">${d === 'manual' ? 'Manual' : 'Auto'}</span>`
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
        $('#addSchemeForm').validate({
            rules: {
                useraccountId: {
                    required: true,
                },
                schemeName: {
                    required: true,
                },
                loanROI: {
                    required: true,
                    number: true,
                },
                processingCharge: {
                    required: true,
                    number: true,
                },
                stampDuty: {
                    required: true,
                    number: true,
                },
                doCharge: {
                    required: true,
                    number: true,
                },
                otherCharge: {
                    required: true,
                    number: true,
                },
                emiMonth: {
                    required: true,
                    number: true,
                },
                valueType: { required: true },
            },
            messages: {
                useraccountId: {
                    required: "Please enter financer",
                },
                schemeName: {
                    required: "Please enter scheme name",
                },
                loanROI: {
                    required: "Please enter loan ROI",
                    number: "Please enter only number",
                },
                processingCharge: {
                    required: "Please enter processing charge",
                    number: "Please enter only number",
                },
                stampDuty: {
                    required: "Please enter stamp duty",
                    number: "Please enter only number",
                },
                doCharge: {
                    required: "Please enter do charge",
                    number: "Please enter only number",
                },
                otherCharge: {
                    required: "Please enter other charge",
                    number: "Please enter only number",
                },
                emiMonth: {
                    required: "Please enter emi",
                    number: "Please enter only number",
                },
                valueType: { required: "Please select value type" },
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
                    url: "{{ route('main-branch.finance-scheme.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addSchemeSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-scheme').modal('hide');
                        form.reset();
                        $('#addSchemeForm').validate().resetForm();
                        $('#addSchemeForm .is-valid, #addSchemeForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Scheme added') || alert('Scheme added');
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
                            window.toastr?.error('Error adding scheme') || alert('Error adding scheme');
                        }
                    },
                    complete: function() {
                        $('#addSchemeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add scheme end

        // ============ Edit button - load existing scheme data ============
        $('#schemeTable').on('click', '.edit-scheme-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/main-branch/finance-scheme/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Set status checkbox
                    $('#edit_status').prop('checked', Number(d.status) === 1);

                    $('#edit_useraccountId').val(d.useraccountId || '');
                    $('#edit_schemeName').val(d.schemeName || '');
                    $('#edit_loanROI').val(d.loanROI || '');
                    $('#edit_processingCharge').val(d.processingCharge || '');
                    $('#edit_stampDuty').val(d.stampDuty || '');
                    $('#edit_doCharge').val(d.doCharge || '');
                    $('#edit_otherCharge').val(d.otherCharge || '');
                    $('#edit_emiMonth').val(d.emiMonth || '');
                    $('#edit_valueType').val(d.valueType || 'auto');

                    // Show modal
                    $('#edit-scheme').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });

        function formatDate(dateStr) {
            if (!dateStr) return '';

            let date = dateStr.split(' ')[0]; // remove time
            let parts = date.split('-');
            return parts[2] + '-' + parts[1] + '-' + parts[0];
        }

        // ========== Edit finance Validation & AJAX ==========
        $('#editSchemeForm').validate({
            rules: {
                useraccountId: {
                    required: true,
                },
                schemeName: {
                    required: true,
                },
                loanROI: {
                    required: true,
                    number: true,
                },
                processingCharge: {
                    required: true,
                    number: true,
                },
                stampDuty: {
                    required: true,
                    number: true,
                },
                doCharge: {
                    required: true,
                    number: true,
                },
                otherCharge: {
                    required: true,
                    number: true,
                },
                emiMonth: {
                    required: true,
                    number: true,
                },
                valueType: { required: true },
            },
            messages: {
                useraccountId: {
                    required: "Please enter financer",
                },
                schemeName: {
                    required: "Please enter scheme name",
                },
                loanROI: {
                    required: "Please enter loan ROI",
                    number: "Please enter only number",
                },
                processingCharge: {
                    required: "Please enter processing charge",
                    number: "Please enter only number",
                },
                stampDuty: {
                    required: "Please enter stamp duty",
                    number: "Please enter only number",
                },
                doCharge: {
                    required: "Please enter do charge",
                    number: "Please enter only number",
                },
                otherCharge: {
                    required: "Please enter other charge",
                    number: "Please enter only number",
                },
                emiMonth: {
                    required: "Please enter emi",
                    number: "Please enter only number",
                },
                valueType: { required: "Please select value type" },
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
                    url: `/main-branch/finance-scheme/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editSchemeubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-scheme').modal('hide');
                        $('#editSchemeForm')[0].reset();
                        $('#editSchemeForm').validate().resetForm();
                        $('#editSchemeForm .is-valid, #editSchemeForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('scheme updated') || alert('scheme updated');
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
                            window.toastr?.error('Error updating scheme') || alert('Error updating scheme');
                        }
                    },
                    complete: function() {
                        $('#editSchemeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit scheme end

        // ------------- DELETE -------------
        $('#schemeTable').on('click', '.delete-scheme-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('main-branch/finance-scheme/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this scheme?",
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