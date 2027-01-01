@extends('employee.layouts.app')
@section('title', 'Employee Help Desk')

@section('content')
    <div class="page-wrapper">
        <div class="content">

            {{-- Page Header --}}
            <div class="page-header">
                <div class="page-title">
                    <h4>Help Desk</h4>
                </div>

                <div class="page-btn">
                    <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#createTicketModal">
                        <i class="ti ti-circle-plus me-1"></i>Create Ticket
                    </a>
                </div>
            </div>

            {{-- My Tickets Table --}}
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="employeeHelpDeskTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Ticket No.</th>
                                    <th>Ticket Type</th>
                                    <th>Priority</th>
                                    <th>Created On (Date &amp; Time)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Create Ticket Modal --}}
    <div class="modal fade" id="createTicketModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold">Create Ticket</h5>

                    <button type="button" class="btn text-white p-0" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="createTicketForm">
                    @csrf

                    <div class="modal-body">
                        <div class="row">

                            {{-- Ticket Number --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ticket No.</label>
                                <input type="text" id="ticketNo" class="form-control" value="Generating..." readonly>
                            </div>

                            {{-- Ticket Type --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Select Ticket Type <span class="text-danger">*</span>
                                </label>

                                <select name="ticketTypeId" id="ticketTypeId" class="form-select" required>
                                    <option value="">Select Ticket Type</option>
                                </select>
                            </div>

                            {{-- Priority --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Priority <span class="text-danger">*</span>
                                </label>

                                <select name="priority" id="priority" class="form-select" required>
                                    <option value="">Select Priority</option>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    <option value="Urgent">Urgent</option>
                                </select>
                            </div>

                            {{-- Description --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Description <span class="text-danger">*</span>
                                </label>

                                <textarea name="description" id="description" class="form-control" rows="4" maxlength="2000"
                                    placeholder="Describe your issue..." required></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary" id="submitTicketBtn">
                            Submit Ticket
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

            // Generate Ticket Number when modal opens
            $('#createTicketModal').on('show.bs.modal', function() {

                $('#ticketNo').val('Generating...');

                $.ajax({
                    url: "{{ route('employee.helpdesk.next-ticket-no') }}",
                    type: "GET",

                    success: function(response) {
                        $('#ticketNo').val(response.ticketNo);
                    },

                    error: function() {
                        $('#ticketNo').val('Unable to generate');
                        Swal.fire('Error', 'Unable to generate ticket number.', 'error');
                    }
                });

            });

            // ======================================
            // ESCAPE HTML
            // ======================================

            function esc(value) {
                return $('<div>').text(value ?? '').html();
            }

            // ======================================
            // STATUS BADGE
            // ======================================

            function statusBadge(status) {

                const colors = {
                    'Pending': 'bg-warning',
                    'Accepted': 'bg-info',
                    'Rejected': 'bg-danger',
                    'In Process': 'bg-primary',
                    'Resolved': 'bg-success'
                };

                return `<span class="badge ${colors[status] || 'bg-secondary'}">
                    ${esc(status)}
                </span>`;
            }

            // ======================================
            // PRIORITY BADGE
            // ======================================

            function priorityBadge(priority) {

                const colors = {
                    'Low': 'bg-success',
                    'Medium': 'bg-info',
                    'High': 'bg-warning',
                    'Urgent': 'bg-danger'
                };

                return `<span class="badge ${colors[priority] || 'bg-secondary'}">
                    ${esc(priority)}
                </span>`;
            }

            // ======================================
            // EMPLOYEE TICKET DATATABLE
            // ======================================

            const table = $('#employeeHelpDeskTable').DataTable({

                processing: true,

                ajax: {
                    url: "{{ route('employee.helpdesk.data') }}",
                    type: "GET",

                    dataSrc: function(response) {

                        // Load active Ticket Types from HR Master
                        let options = '<option value="">Select Ticket Type</option>';

                        (response.types || []).forEach(function(type) {
                            options += `
                                <option value="${type.id}">
                                    ${esc(type.ticketType)}
                                </option>
                            `;
                        });

                        $('#ticketTypeId').html(options);

                        return response.tickets || [];
                    },

                    error: function() {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Error', 'Unable to load tickets.', 'error');
                        }
                    }
                },

                columns: [{
                        data: 'ticketNo',
                        render: data => esc(data)
                    },
                    {
                        data: 'ticketType',
                        render: data => esc(data)
                    },
                    {
                        data: 'priority',
                        render: data => priorityBadge(data)
                    },
                    {
                        data: 'created',
                        render: data => esc(data)
                    },
                    {
                        data: 'status',
                        render: data => statusBadge(data)
                    }
                ],

                order: [
                    [0, 'desc']
                ],
                pageLength: 15,
                lengthMenu: [15, 30, 50, 70, 100],
                pagingType: 'simple_numbers',

                language: {
                    emptyTable: 'No tickets found.',
                    processing: 'Loading tickets...',
                    paginate: {
                        previous: '<i class="ti ti-chevron-left"></i>',
                        next: '<i class="ti ti-chevron-right"></i>'
                    }
                }

            });

            // ======================================
            // CREATE TICKET
            // ======================================

            $('#createTicketForm').on('submit', function(e) {

                e.preventDefault();

                const btn = $('#submitTicketBtn');

                btn.prop('disabled', true).text('Submitting...');

                $.ajax({

                    url: "{{ route('employee.helpdesk.store') }}",
                    type: "POST",
                    data: $(this).serialize(),

                    success: function(response) {

                        if (typeof Swal !== 'undefined') {
                            Swal.fire(
                                'Success',
                                response.success || 'Ticket submitted successfully.',
                                'success'
                            );
                        }

                        $('#createTicketForm')[0].reset();

                        $('#createTicketModal').modal('hide');

                        table.ajax.reload(null, false);
                    },

                    error: function(xhr) {

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;
                            let message = '';

                            $.each(errors, function(key, value) {
                                message += value[0] + '<br>';
                            });

                            if (typeof Swal !== 'undefined') {
                                Swal.fire('Validation Error', message, 'error');
                            } else {
                                alert(message.replace(/<br>/g, '\n'));
                            }

                        } else {

                            let message = xhr.responseJSON?.message ||
                                'Unable to submit ticket.';

                            if (typeof Swal !== 'undefined') {
                                Swal.fire('Error', message, 'error');
                            } else {
                                alert(message);
                            }
                        }
                    },

                    complete: function() {
                        btn.prop('disabled', false).text('Submit Ticket');
                    }

                });

            });

        });
    </script>
@endpush
