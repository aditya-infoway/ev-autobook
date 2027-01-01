@extends('employee.layouts.app')
@section('title', 'Help Desk')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Help Desk</div>
                    <p class="text-muted mb-0">Manage employee support tickets</p>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" id="btnTicketTypes">
                        <i class="ti ti-category me-1"></i> Ticket Types
                    </button>

                    <select class="form-select" id="filterStatus" style="width:180px;">
                        <option value="">All Tickets</option>
                        <option value="Pending">Pending</option>
                        <option value="Accepted">Accepted</option>
                        <option value="Rejected">Rejected</option>
                        <option value="In Process">In Process</option>
                        <option value="Resolved">Resolved</option>
                    </select>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="helpDeskTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Ticket No</th>
                                    <th>Employee ID</th>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Ticket Type</th>
                                    <th>Priority</th>
                                    <th>Description</th>
                                    <th>Created On</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Ticket Action Modal --}}
    <div class="modal fade" id="actionModal" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="mb-0" id="actionTitle">Update Ticket</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-danger py-2 d-none" id="actionError"></div>

                    <div class="mb-3">
                        <label class="form-label">Ticket Status</label>
                        <select class="form-select" id="ticketAction">
                            <option value="Accepted">Accepted</option>
                            <option value="Rejected">Rejected</option>
                            <option value="In Process">In Process</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Remark</label>
                        <textarea class="form-control" id="remark" rows="3" maxlength="1000"
                            placeholder="Enter remark (optional)"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnConfirm">Update Status</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Ticket Types Modal --}}
    <div class="modal fade" id="ticketTypesModal" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="mb-0">Manage Ticket Types</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-danger py-2 d-none" id="typeError"></div>

                    <form id="ticketTypeForm">
                        <input type="hidden" id="ticketTypeId" name="id">

                        <div class="row align-items-end">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ticket Type <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="ticketTypeName"
                                    name="ticketType" maxlength="100" required
                                    placeholder="Enter ticket type">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="ticketTypeStatus" name="status">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <button type="submit" class="btn btn-primary w-100" id="btnSaveType">
                                    Save Type
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="ticketTypesTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Ticket Type</th>
                                    <th>Status</th>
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
@endsection

@push('scripts')
<script>
$(function () {
    const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');

    const statusBadge = {
        Pending: 'bg-warning',
        Accepted: 'bg-info',
        Rejected: 'bg-danger',
        'In Process': 'bg-primary',
        Resolved: 'bg-success'
    };

    const priorityBadge = {
        Low: 'bg-secondary',
        Medium: 'bg-info',
        High: 'bg-warning',
        Urgent: 'bg-danger'
    };

    let currentTicketId = null;

    const table = $('#helpDeskTable').DataTable({
        ajax: {
            url: "{{ route('employee.hr.helpdesk.data') }}",
            data: d => {
                d.status = $('#filterStatus').val();
            }
        },
        columns: [
            {
                data: 'ticketNo',
                render: d => `<strong>${esc(d)}</strong>`
            },
            {
                data: 'employeeId',
                render: d => `#${esc(d)}`
            },
            {
                data: 'employeeName',
                render: d => esc(d)
            },
            {
                data: 'department',
                render: d => esc(d)
            },
                data: 'ticketType',
                render: d => esc(d)
            },
            {
                data: 'priority',
                render: d => `<span class="badge ${priorityBadge[d] || 'bg-secondary'}">${esc(d)}</span>`
            },
            {
                data: 'description',
                render: d => `<div style="min-width:180px;white-space:normal;">${esc(d)}</div>`
            },
            {
                data: 'created',
                render: d => esc(d)
            },
            {
                data: 'status',
                render: (d, t, r) => {
                    return `<span class="badge ${statusBadge[d] || 'bg-secondary'}">${esc(d)}</span>` +
                        (r.remark ? `<div class="small text-muted mt-1">${esc(r.remark)}</div>` : '');
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: (d, t, r) => {
                    if (r.status === 'Resolved' || r.status === 'Rejected') {
                        return '<span class="text-muted">Closed</span>';
                    }

                    return `<button type="button"
                        class="btn btn-sm btn-primary btn-ticket-action"
                        data-id="${r.id}"
                        data-status="${esc(r.status)}">
                        <i class="ti ti-edit me-1"></i> Update
                    </button>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: {
                next: '<i class="ti ti-chevron-right"></i>',
                previous: '<i class="ti ti-chevron-left"></i>'
            }
        }
    });

    $('#filterStatus').on('change', () => table.ajax.reload());

    // Open ticket action modal
    $(document).on('click', '.btn-ticket-action', function () {
        currentTicketId = $(this).data('id');

        $('#ticketAction').val($(this).data('status') === 'Pending'
            ? 'Accepted'
            : $(this).data('status'));

        $('#remark').val('');
        $('#actionError').addClass('d-none');

        $('#actionModal').modal('show');
    });

    // Update ticket status
    $('#btnConfirm').on('click', function () {
        if (!currentTicketId) return;

        const $btn = $(this).prop('disabled', true);

        $.post("{{ url('employee/hr/help-desk') }}/" + currentTicketId + '/action', {
            _token: "{{ csrf_token() }}",
            action: $('#ticketAction').val(),
            remark: $('#remark').val()
        }).done(res => {
            $('#actionModal').modal('hide');
            window.toastr?.success(res.success);
            table.ajax.reload(null, false);
        }).fail(xhr => {
            const msg = Object.values(xhr.responseJSON?.errors || {})[0]?.[0]
                || xhr.responseJSON?.message
                || 'Something went wrong.';

            $('#actionError').text(msg).removeClass('d-none');
        }).always(() => $btn.prop('disabled', false));
    });

    // Ticket Types
    function loadTicketTypes() {
        $.get("{{ route('employee.hr.helpdesk.types') }}")
            .done(res => {
                let html = '';

                (res.data || []).forEach(type => {
                    html += `
                        <tr>
                            <td>${esc(type.ticketType)}</td>
                            <td>
                                <span class="badge ${Number(type.status) === 1 ? 'bg-success' : 'bg-secondary'}">
                                    ${Number(type.status) === 1 ? 'Active' : 'Inactive'}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary btn-edit-type"
                                    data-id="${type.id}"
                                    data-name="${esc(type.ticketType)}"
                                    data-status="${type.status}">
                                    <i class="ti ti-edit"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-type"
                                    data-id="${type.id}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });

                $('#ticketTypesTable tbody').html(
                    html || '<tr><td colspan="3" class="text-center text-muted">No ticket types found.</td></tr>'
                );
            });
    }

    $('#btnTicketTypes').on('click', function () {
        resetTypeForm();
        loadTicketTypes();
        $('#ticketTypesModal').modal('show');
    });

    function resetTypeForm() {
        $('#ticketTypeForm')[0].reset();
        $('#ticketTypeId').val('');
        $('#ticketTypeStatus').val('1');
        $('#btnSaveType').text('Save Type');
        $('#typeError').addClass('d-none');
    }

    $('#ticketTypeForm').on('submit', function (e) {
        e.preventDefault();

        const $btn = $('#btnSaveType').prop('disabled', true);

        $.post("{{ route('employee.hr.helpdesk.types.store') }}", {
            _token: "{{ csrf_token() }}",
            id: $('#ticketTypeId').val(),
            ticketType: $('#ticketTypeName').val(),
            status: $('#ticketTypeStatus').val()
        }).done(res => {
            window.toastr?.success(res.success);
            resetTypeForm();
            loadTicketTypes();
        }).fail(xhr => {
            const msg = Object.values(xhr.responseJSON?.errors || {})[0]?.[0]
                || xhr.responseJSON?.message
                || 'Something went wrong.';

            $('#typeError').text(msg).removeClass('d-none');
        }).always(() => $btn.prop('disabled', false));
    });

    $(document).on('click', '.btn-edit-type', function () {
        $('#ticketTypeId').val($(this).data('id'));
        $('#ticketTypeName').val($(this).data('name'));
        $('#ticketTypeStatus').val($(this).data('status'));
        $('#btnSaveType').text('Update Type');
        $('#typeError').addClass('d-none');
    });

    $(document).on('click', '.btn-delete-type', function () {
        const id = $(this).data('id');

        if (!confirm('Are you sure you want to delete this ticket type?')) return;

        $.ajax({
            url: "{{ url('employee/hr/help-desk/types') }}/" + id,
            type: 'DELETE',
            data: { _token: "{{ csrf_token() }}" }
        }).done(res => {
            window.toastr?.success(res.success);
            loadTicketTypes();
        }).fail(xhr => {
            window.toastr?.error(xhr.responseJSON?.message || 'Unable to delete ticket type.');
        });
    });

});
</script>
@endpush
