@extends('mainbranch.layouts.app')
@section('title', 'Exchange Bonus')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Exchange Bonus</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a>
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
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-exchange-bonus"><i
                        class="ti ti-circle-plus me-1"></i>Add Exchange Bonus</a>
            </div>
        </div>
        <!-- /product list -->
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-bordered" id="exchangeTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th class="no-sort text-center">Action</th>
                                <th>Model</th>
                                <th>Exchange Bonus Amount</th>
                                <th>Company Share</th>
                                <th>Dealer Share</th>
                                <th>From Date</th>
                                <th>To Date</th>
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

    <div class="modal fade" id="add-exchange-bonus">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Exchange Bonus</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="addExchangeBonusForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row pb-3">
                            <div class="form-group col-md-4 mt-3">
                                <label class="form-label fw-semibold">Select Model</label>
                                <select id="add_modelsId" name="modelsId" class="form-select select2">
                                    <option value="">Select Model</option>
                                </select>
                                <div id="add-add_modelsId-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Ex-change Bonus Amount</label>
                                <input type="text" class="form-control" placeholder="Ex-change Amount" name="exchangeBonusAmount" id="add_exchangeBonusAmount">
                                <div id="add-add_exchangeBonusAmount-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="form-group col-md-4 mt-3">
                                <label class="form-label fw-semibold">Company Share</label>
                                <input type="text" class="form-control" placeholder="Enter Company Share" name="companyShare" id="add_companyShare">
                                <div id="add-add_companyShare-error" class="invalid-feedback d-none"></div>
                            </div>

                            <div class="form-group col-md-4 mt-3">
                                <label class="form-label fw-semibold">Dealer Share</label>
                                <input type="text" class="form-control" placeholder="Enter Dealer Share" name="dealerShare" id="add_dealerShare">
                                <div id="add-add_dealerShare-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Date -->
                            <div class="col-md-4 col-sm-6 mt-3">
                                <label class="form-label fw-semibold">From Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker require-feild"
                                        placeholder="Select Date" name="fromDate" id="add_fromDate">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="add-add_fromDate-error" class="invalid-feedback d-none"></div>
                            </div>

                            <!-- Date -->
                            <div class="col-md-4 col-sm-6 mt-3">
                                <label class="form-label fw-semibold">To Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control datepicker require-feild"
                                        placeholder="Select Date" name="toDate" id="add_toDate">
                                    <span class="input-group-text calendar-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                                <div id="add-add_toDate-error" class="invalid-feedback d-none"></div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="addSchemeSubmit" class="btn btn-primary">Add Exchange Bonus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<div class="modal fade" id="edit-exchange-bonus">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Exchange Bonus</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editExchangeBonusForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <input type="hidden" name="encrypted_id" id="edit_encrypted_id">
                <div class="modal-body">
                    <div class="row pb-3">
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Select Model</label>
                            <select id="edit_modelsId" name="modelsId" class="form-select select2">
                                <option value="">Select Model</option>
                            </select>
                            <div id="edit-edit_modelsId-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                           <label class="form-label fw-semibold">Ex-change Bonus Amount</label>
                            <input type="text" class="form-control" placeholder="Ex-change Amount" name="exchangeBonusAmount" id="edit_exchangeBonusAmount">
                            <div id="edit-edit_exchangeBonusAmount-error" class="invalid-feedback d-none"></div>
                        </div>
                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Company Share</label>
                            <input type="text" class="form-control" placeholder="Enter Company Share" name="companyShare" id="edit_companyShare">
                            <div id="edit-edit_companyShare-error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="form-group col-md-4 mt-3">
                            <label class="form-label fw-semibold">Dealer Share</label>
                            <input type="text" class="form-control" placeholder="Enter Dealer Share" name="dealerShare" id="edit_dealerShare">
                            <div id="edit-edit_dealerShare-error" class="invalid-feedback d-none"></div>
                        </div>

                        <!-- Date -->
                        <div class="col-md-4 col-sm-6 mt-3">
                            <label class="form-label fw-semibold">From Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild"
                                    placeholder="Select Date" name="fromDate" id="edit_fromDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-edit_fromDate-error" class="invalid-feedback d-none"></div>
                        </div>
                        <!-- Date -->
                        <div class="col-md-4 col-sm-6 mt-3">
                            <label class="form-label fw-semibold">To Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control datepicker require-feild"
                                    placeholder="Select Date" name="toDate" id="edit_toDate">
                                <span class="input-group-text calendar-icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                            </div>
                            <div id="edit-edit_toDate-error" class="invalid-feedback d-none"></div>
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

        // fetch model list once and populate selects
        let MODELS_OPTIONS = []; 
        function loadModels() {
            return $.getJSON("{{ route('main-branch.model.list') }}")
                .done(function(list){
                    MODELS_OPTIONS = list || [];
                    const addSel = $('#add_modelsId');
                    const editSel = $('#edit_modelsId');
                    addSel.empty().append('<option value="">Select Models</option>');
                    editSel.empty().append('<option value="">Select Models</option>');
                    MODELS_OPTIONS.forEach(function(m){
                        const opt = `<option value="${m.id}">${m.modelName}</option>`;
                        addSel.append(opt);
                        editSel.append(opt);
                    });
                }).fail(function(){
                    toastr.error('Failed to load model');
                });
        }

        // call once on page load
        loadModels();

        function getNameField(obj) {
            return obj.name ?? obj.stateName ?? obj.cityName ?? '';
        }

        // Destroy existing if re-initialized
        if ($.fn.DataTable.isDataTable('#exchangeTable')) {
            $('#exchangeTable').DataTable().destroy();
        }

        // DataTable (shows exchange bonus returned by server)
        const table = $('#exchangeTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('main-branch.exchange-bonus.data') }}",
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
                      <a class="me-2 p-2 edit-exchange-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-exchange-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
                    }
                },
                {
                    data: 'modelName',
                    name: 'modelName'
                },
                {
                    data: 'exchangeBonusAmount',
                    name: 'exchangeBonusAmount'
                },
                {
                    data: 'companyShare',
                    name: 'companyShare'
                },
                {
                    data: 'dealerShare',
                    name: 'dealerShare'
                },
                {
                    data: 'fromDate',
                    name: 'fromDate'
                },
                {
                    data: 'toDate',
                    name: 'toDate'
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

        $.validator.addMethod(
            "shareTotalMatch",
            function (value, element) {

                const exchangeBonus = parseFloat($('#add_exchangeBonusAmount').val()) || 0;
                const companyShare  = parseFloat($('#add_companyShare').val()) || 0;
                const dealerShare   = parseFloat($('#add_dealerShare').val()) || 0;

                // ✅ Allow empty fields to be handled by required rule
                if (!exchangeBonus || !companyShare || !dealerShare) {
                    return true;
                }

                // ✅ Compare with precision safety
                return (companyShare + dealerShare).toFixed(2) === exchangeBonus.toFixed(2);
            },
            "Company Share + Dealer Share must be equal to Exchange Bonus Amount"
        );

        $.validator.addMethod(
            "shareTotalMatchEdit",
            function (value, element) {

                const exchangeBonus = parseFloat($('#edit_exchangeBonusAmount').val()) || 0;
                const companyShare  = parseFloat($('#edit_companyShare').val()) || 0;
                const dealerShare   = parseFloat($('#edit_dealerShare').val()) || 0;

                // ✅ Allow empty fields to be handled by required rule
                if (!exchangeBonus || !companyShare || !dealerShare) {
                    return true;
                }

                // ✅ Compare with precision safety
                return (companyShare + dealerShare).toFixed(2) === exchangeBonus.toFixed(2);
            },
            "Company Share + Dealer Share must be equal to Exchange Bonus Amount"
        );

        // Add exchange bonus validation
        $('#addExchangeBonusForm').validate({
            rules: {
                modelsId: {
                    required: true,
                },
                fromDate: {
                    required: true,
                },
                toDate: {
                    required: true,
                },
                exchangeBonusAmount: {
                    required: true,
                    number: true,
                },
                companyShare: {
                    required: true,
                    number: true,
                    shareTotalMatch: true
                },
                dealerShare: {
                    required: true,
                    number: true,
                    shareTotalMatch: true
                },
            },
            messages: {
                modelsId: {
                    required: "Please select Model",
                },
                fromDate: {
                    required: "Please select From Date",
                },
                toDate: {
                    required: "Please select To Date",
                },
                exchangeBonusAmount: {
                    required: "Please enter Exchange Bonus Amount",
                    number: "Please enter only number",
                },
                companyShare: {
                    required: "Please enter company share",
                    number: "Please enter only number",
                    shareTotalMatch: "Company Share + Dealer Share must equal Exchange Bonus Amount"
                },
                dealerShare: {
                    required: "Please enter dealer share",
                    number: "Please enter only number",
                    shareTotalMatch: "Company Share + Dealer Share must equal Exchange Bonus Amount"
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

                $.ajax({
                    url: "{{ route('main-branch.exchange-bonus.store') }}",
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#addSchemeSubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#add-exchange-bonus').modal('hide');
                        form.reset();
                        $('#addExchangeBonusForm').validate().resetForm();
                        $('#addExchangeBonusForm .is-valid, #addExchangeBonusForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('exchange bonus added') || alert('exchange bonus added');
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
                            window.toastr?.error('Error adding exchange bonus') || alert('Error adding exchange bonus');
                        }
                    },
                    complete: function() {
                        $('#addSchemeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // add exchange bonus end

        // ============ Edit button - load existing exchange data ============
        $('#exchangeTable').on('click', '.edit-exchange-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            if (!enc) {
                toastr.error('Invalid ID');
                return;
            }

            $.get(`/main-branch/exchange-bonus/edit/${enc}`)
                .done(function(res) {
                    const d = res.data || {};

                    $('#edit_encrypted_id').val(enc);

                    // Populate Model select first
                    const editModelSel = $('#edit_modelsId');
                    editModelSel.val(d.modelsId).trigger('change.select2');

                    // Populate other fields
                    $('#edit_exchangeBonusAmount').val(d.exchangeBonusAmount || '');
                    $('#edit_companyShare').val(d.companyShare || '');
                    $('#edit_dealerShare').val(d.dealerShare || '');
                    $('#edit_fromDate').val(d.fromDate || '');
                    $('#edit_toDate').val(d.toDate || '');

                    // Show modal
                    $('#edit-exchange-bonus').modal('show');
                })
                .fail(function() {
                    toastr.error('Unable to fetch data');
                });
        });


        // ========== Edit exchange bonus Validation & AJAX ==========
        $('#editExchangeBonusForm').validate({
            rules: {
                modelsId: {
                    required: true,
                },
                fromDate: {
                    required: true,
                },
                toDate: {
                    required: true,
                },
                exchangeBonusAmount: {
                    required: true,
                    number: true,
                },
                companyShare: {
                    required: true,
                    number: true,
                    shareTotalMatchEdit: true
                },
                dealerShare: {
                    required: true,
                    number: true,
                    shareTotalMatchEdit: true
                },
            },
            messages: {
                modelsId: {
                    required: "Please select Model",
                },
                fromDate: {
                    required: "Please select From Date",
                },
                toDate: {
                    required: "Please select To Date",
                },
                exchangeBonusAmount: {
                    required: "Please enter Exchange Bonus Amount",
                    number: "Please enter only number",
                },
                companyShare: {
                    required: "Please enter Company Share",
                    number: "Please enter only number",
                    shareTotalMatchEdit: "Company Share + Dealer Share must equal Exchange Bonus Amount"
                },
                dealerShare: {
                    required: "Please enter Dealer Share",
                    number: "Please enter only number",
                    shareTotalMatchEdit: "Company Share + Dealer Share must equal Exchange Bonus Amount"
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

                // ensure encrypted id present
                const enc = $('#edit_encrypted_id').val();
                if (!enc) {
                    window.toastr?.error('Invalid record') || alert('Invalid record');
                    return;
                }

                $.ajax({
                    url: `/main-branch/exchange-bonus/update/${enc}`,
                    method: 'POST',
                    data: fd,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#editSchemeubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        $('#edit-exchange-bonus').modal('hide');
                        $('#editExchangeBonusForm')[0].reset();
                        $('#editExchangeBonusForm').validate().resetForm();
                        $('#editExchangeBonusForm .is-valid, #editExchangeBonusForm .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        if (res && res.success) {
                            window.toastr?.success(res.success) || alert(res.success);
                        } else {
                            window.toastr?.success('Exchange Bonus updated') || alert('Exchange Bonus updated');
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
                            window.toastr?.error('Error updating Exchange Bonus') || alert('Error updating Exchange Bonus');
                        }
                    },
                    complete: function() {
                        $('#editSchemeSubmit').prop('disabled', false);
                    }
                });

            } // submitHandler
        }); // edit exchange end

        // ------------- DELETE -------------
        $('#exchangeTable').on('click', '.delete-exchange-btn', function(e) {
            e.preventDefault();
            const enc = $(this).data('id');
            const url = "{{ url('main-branch/exchange-bonus/delete') }}/" + enc;

            Swal.fire({
                text: "Are you sure you want to delete this exchange bonus?",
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