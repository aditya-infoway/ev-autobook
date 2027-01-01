@extends('employee.layouts.app')
@section('title', 'Ticket Type')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Ticket Type</div>
                    <p class="text-muted mb-0">Create and manage help desk ticket types</p>
                </div>

                <div class="page-btn">
                    <button type="button" class="btn btn-primary" id="btnAddType">
                        <i class="ti ti-circle-plus me-1"></i> Add Ticket Type
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="ticketTypesTable">
                            <thead class="thead-light">
                                <tr>
                                    <th width="70">#</th>
                                    <th>Ticket Type</th>
                                    <th width="150">Status</th>
                                    <th width="150">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Add / Edit Ticket Type Modal --}}
    <div class="modal fade" id="ticketTypeModal" tabindex="-1" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="mb-0" id="ticketTypeModalTitle">Add Ticket Type</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="ticketTypeForm">
                    <div class="modal-body">

                        <div class="alert alert-danger py-2 d-none" id="typeError"></div>

                        <input type="hidden" id="ticketTypeId" name="id">

                        <div class="mb-3">
                            <label class="form-label">
                                Ticket Type <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="ticketTypeName" name="ticketType" maxlength="100"
                                 placeholder="Enter ticket type">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select select2" id="ticketTypeStatus" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSaveType">
                            Save Type
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            const esc = value => $('<div>').text(value ?? '').html();

            const modalElement = document.getElementById('ticketTypeModal');
            const ticketTypeModal = bootstrap.Modal.getOrCreateInstance(modalElement);

            let ticketTypes = [];

            function loadTicketTypes() {

                $('#ticketTypesTable tbody').html(`
            <tr>
                <td colspan="4" class="text-center text-muted py-3">
                    Loading...
                </td>
            </tr>
        `);

                $.get("{{ route('employee.hr.helpdesk.types') }}")
                    .done(function(res) {

                        ticketTypes = res.data || [];

                        let html = '';

                        ticketTypes.forEach(function(type, index) {

                            html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td><strong>${esc(type.ticketType)}</strong></td>
                            <td>
                                <span class="badge ${Number(type.status) === 1 ? 'bg-success' : 'bg-secondary'}">
                                    ${Number(type.status) === 1 ? 'Active' : 'Inactive'}
                                </span>
                            </td>
                            <td>
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary btn-edit-type me-1"
                                    data-id="${type.id}">
                                    <i class="ti ti-edit"></i>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-delete-type"
                                    data-id="${type.id}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                        });

                        $('#ticketTypesTable tbody').html(
                            html || `
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No ticket types found.
                            </td>
                        </tr>
                    `
                        );
                    })
                    .fail(function() {
                        $('#ticketTypesTable tbody').html(`
                    <tr>
                        <td colspan="4" class="text-center text-danger py-4">
                            Unable to load ticket types.
                        </td>
                    </tr>
                `);
                    });
            }

            function resetTypeForm() {
                $('#ticketTypeForm')[0].reset();
                $('#ticketTypeId').val('');
                $('#ticketTypeStatus').val('1');
                $('#ticketTypeModalTitle').text('Add Ticket Type');
                $('#btnSaveType').text('Save Type');
                $('#typeError').addClass('d-none').text('');
            }

            $('#btnAddType').on('click', function() {
                resetTypeForm();
                ticketTypeModal.show();
            });

            $('#ticketTypeForm').on('submit', function(e) {

                e.preventDefault();

                $('#typeError').addClass('d-none').text('');

                const $btn = $('#btnSaveType');
                $btn.prop('disabled', true).text('Saving...');

                $.post("{{ route('employee.hr.helpdesk.types.store') }}", {
                        _token: "{{ csrf_token() }}",
                        id: $('#ticketTypeId').val(),
                        ticketType: $('#ticketTypeName').val(),
                        status: $('#ticketTypeStatus').val()
                    })
                    .done(function(res) {
                        ticketTypeModal.hide();
                        window.toastr?.success(res.success);
                        resetTypeForm();
                        loadTicketTypes();
                    })
                    .fail(function(xhr) {
                        const msg =
                            Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                            xhr.responseJSON?.message ||
                            'Something went wrong.';

                        $('#typeError').text(msg).removeClass('d-none');
                    })
                    .always(function() {
                        $btn.prop('disabled', false);
                        $btn.text($('#ticketTypeId').val() ? 'Update Type' : 'Save Type');
                    });
            });

            $(document).on('click', '.btn-edit-type', function() {

                const id = $(this).data('id');
                const type = ticketTypes.find(item => Number(item.id) === Number(id));

                if (!type) return;

                resetTypeForm();

                $('#ticketTypeId').val(type.id);
                $('#ticketTypeName').val(type.ticketType);
                $('#ticketTypeStatus').val(String(type.status));

                $('#ticketTypeModalTitle').text('Edit Ticket Type');
                $('#btnSaveType').text('Update Type');

                ticketTypeModal.show();
            });

            $(document).on('click', '.btn-delete-type', function() {

                const id = $(this).data('id');

                if (!confirm('Are you sure you want to delete this ticket type?')) return;

                $.ajax({
                        url: "{{ url('employee/hr/help-desk/types') }}/" + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        }
                    })
                    .done(function(res) {
                        window.toastr?.success(res.success);
                        loadTicketTypes();
                    })
                    .fail(function(xhr) {
                        window.toastr?.error(
                            xhr.responseJSON?.message || 'Unable to delete ticket type.'
                        );
                    });
            });

            loadTicketTypes();

        });
    </script>
@endpush
