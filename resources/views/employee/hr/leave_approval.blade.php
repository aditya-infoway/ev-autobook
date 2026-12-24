@extends('employee.layouts.app')
@section('title', 'Leave Approval')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Leave Approval</div>
                </div>
                <select class="form-select" id="filterStatus" style="width:180px;">
                    <option value="">All</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Rejected">Rejected</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="leaveTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Employee</th>
                                    <th>Leave Type</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Days</th>
                                    <th>Reason</th>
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

    <div class="modal fade" id="actionModal" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="mb-0" id="actionTitle"></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger py-2 d-none" id="actionError"></div>
                    <label class="form-label">Remark</label>
                    <textarea class="form-control" id="remark" rows="3" maxlength="500"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnConfirm">Confirm</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');
            const badge = { Pending: 'bg-warning', Approved: 'bg-success', Rejected: 'bg-danger', Cancelled: 'bg-secondary' };
            const text = d => esc(d);
            const button = (r, action, label, color) =>
                `<button class="btn btn-sm btn-${color} btn-action me-1" data-id="${r.id}" data-action="${action}">${label}</button>`;
            let current = {};

            const table = $('#leaveTable').DataTable({
                ajax: {
                    url: "{{ route('employee.hr.leave.data') }}",
                    data: d => { d.status = $('#filterStatus').val(); }
                },
                columns: [
                    { data: 'employeeName', render: text },
                    { data: 'leaveName', render: text },
                    { data: 'fromDate' },
                    { data: 'toDate' },
                    { data: 'totalDays', render: (d, t, r) => r.dayType === 'full' ? d : `${d} (${r.dayType.replace('_', ' ')})` },
                    { data: 'reason', render: (d, t, r) => esc(d) + (r.attachment ? ` <a href="${esc(r.attachment)}"><i class="ti ti-paperclip"></i></a>` : '') },
                    { data: 'status', render: (d, t, r) => `<span class="badge ${badge[d]}">${d}</span>` + (r.remark ? `<div class="small text-muted">${esc(r.remark)}</div>` : '') },
                    {
                        data: null,
                        render: (d, t, r) => {
                            if (r.isOwn) return '<span class="text-muted">Own leave</span>';
                            if (r.status === 'Pending') return button(r, 'Approved', 'Approve', 'success') + button(r, 'Rejected', 'Reject', 'danger');
                            if (r.status === 'Approved') return button(r, 'Cancelled', 'Cancel', 'outline-danger');
                            return '-';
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
                },
            });

            $('#filterStatus').on('change', () => table.ajax.reload());

            $(document).on('click', '.btn-action', function() {
                current = { id: $(this).data('id'), action: $(this).data('action') };
                $('#actionTitle').text({ Approved: 'Approve Leave', Rejected: 'Reject Leave', Cancelled: 'Cancel Approved Leave' }[current.action]);
                $('#remark').val('');
                $('#actionError').addClass('d-none');
                $('#actionModal').modal('show');
            });

            $('#btnConfirm').on('click', function() {
                const $btn = $(this).prop('disabled', true);
                $.post("{{ url('employee/hr/leave') }}/" + current.id + '/action', {
                    _token: "{{ csrf_token() }}",
                    action: current.action,
                    remark: $('#remark').val()
                }).done(res => {
                    $('#actionModal').modal('hide');
                    window.toastr?.success(res.success);
                    table.ajax.reload(null, false);
                }).fail(xhr => {
                    const msg = Object.values(xhr.responseJSON?.errors || {})[0]?.[0] || xhr.responseJSON?.message || 'Something went wrong.';
                    $('#actionError').text(msg).removeClass('d-none');
                }).always(() => $btn.prop('disabled', false));
            });
        });
    </script>
@endpush
