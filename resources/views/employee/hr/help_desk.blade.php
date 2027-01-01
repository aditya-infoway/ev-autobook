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
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="helpDeskTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Employee Name</th>
                                    <th>Department</th>
                                    <th>Ticket No.</th>
                                    <th>Ticket Type</th>
                                    <th>Priority</th>
                                    <th>Description</th>
                                    <th>Update Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            const esc = value => $('<div>').text(value ?? '').html();

            const priorityBadge = {
                Low: 'bg-secondary',
                Medium: 'bg-info',
                High: 'bg-warning',
                Urgent: 'bg-danger'
            };

            const table = $('#helpDeskTable').DataTable({

                ajax: {
                    url: "{{ route('employee.hr.helpdesk.data') }}",
                    dataSrc: 'data'
                },

                columns: [{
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
                    {
                        data: 'ticketNo',
                        render: d => `<strong>${esc(d)}</strong>`
                    },
                    {
                        data: 'ticketType',
                        render: d => esc(d)
                    },
                    {
                        data: 'priority',
                        render: d =>
                            `<span class="badge ${priorityBadge[d] || 'bg-secondary'}">
                        ${esc(d)}
                    </span>`
                    },
                    {
                        data: 'description',
                        render: d =>
                            `<div style="min-width:180px;white-space:normal;">
                        ${esc(d)}
                    </div>`
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (d, t, r) => {

                            return `
                        <div class="d-flex align-items-center gap-2"
                             style="min-width:210px;">

                            <select class="form-select form-select-sm ticket-status-select"
                                data-id="${r.id}"
                                style="min-width:125px;">

                                <option value="">Select Status</option>
                                <option value="Accepted">Accept</option>
                                <option value="Rejected">Reject</option>
                                <option value="In Process">In Process</option>
                                <option value="Resolved">Resolved</option>

                            </select>

                            <button type="button"
                                class="btn btn-sm btn-primary btn-update-ticket"
                                data-id="${r.id}">
                                Update
                            </button>

                        </div>
                    `;
                        }
                    }
                ],

                order: [
                    [0, 'desc']
                ],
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

            // Update Ticket Status
            $(document).on('click', '.btn-update-ticket', function() {

                const id = $(this).data('id');
                const $btn = $(this);

                const action = $btn.closest('td')
                    .find('.ticket-status-select')
                    .val();

                if (!action) {
                    window.toastr?.warning('Please select ticket status.');
                    return;
                }

                $btn.prop('disabled', true).text('Updating...');

                $.post("{{ url('employee/hr/help-desk') }}/" + id + '/action', {

                        _token: "{{ csrf_token() }}",
                        action: action

                    })
                    .done(function(res) {

                        window.toastr?.success(res.success);

                        table.ajax.reload(null, false);

                    })
                    .fail(function(xhr) {

                        const msg =
                            Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                            xhr.responseJSON?.message ||
                            'Unable to update ticket status.';

                        window.toastr?.error(msg);

                    })
                    .always(function() {

                        $btn.prop('disabled', false).text('Update');

                    });

            });

        });
    </script>
@endpush
