@extends('employee.layouts.app')
@section('title', 'My Leave')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">My Leave</div>
                </div>
                <button type="button" class="btn btn-primary" id="btnApply">
                    <i class="ti ti-plus me-1"></i> Apply Leave
                </button>
            </div>

            <div class="row" id="balanceCards"></div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Leave Type</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Days</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>HR Remark</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="historyBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="applyModal" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="applyForm" novalidate>
                @csrf
                <div class="modal-header">
                    <h4 class="mb-0">Apply Leave</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger py-2 d-none" id="applyError"></div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Leave Type *</label>
                            <select class="form-select" name="leaveTypeId" id="leaveTypeId"></select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">From Date *</label>
                            <input type="text" class="form-control" name="fromDate" id="fromDate" autocomplete="off">
                        </div>
                        <div class="col-6">
                            <label class="form-label">To Date *</label>
                            <input type="text" class="form-control" name="toDate" id="toDate" autocomplete="off">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Day Type</label>
                            <select class="form-select" name="dayType" id="dayType">
                                <option value="full">Full Day</option>
                                <option value="first_half">First Half</option>
                                <option value="second_half">Second Half</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Total Days</label>
                            <input type="text" class="form-control bg-light" id="totalDays" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Reason *</label>
                            <textarea class="form-control" name="reason" rows="2" maxlength="1000"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Document (jpg, png, pdf - max 2MB)</label>
                            <input type="file" class="form-control" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');
            const token = "{{ csrf_token() }}";
            const badge = { Pending: 'bg-warning', Approved: 'bg-success', Rejected: 'bg-danger', Cancelled: 'bg-secondary' };
            const errorText = xhr => Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                xhr.responseJSON?.message || 'Something went wrong.';
            let balances = [];

            function load() {
                $.get("{{ route('employee.leave.data') }}", res => {
                    balances = res.balances;

                    $('#balanceCards').html(balances.map(b => `
                        <div class="col-md-3 col-6">
                            <div class="card"><div class="card-body">
                                <div class="fw-bold">
                                    ${esc(b.name)} (${esc(b.code)})
                                    <span class="badge ${b.isPaid ? 'bg-success' : 'bg-warning text-dark'}">
                                        ${b.isPaid ? 'Paid' : 'Unpaid'}
                                    </span>
                                </div>
                                <h3 class="my-1">${b.available === null ? '&infin;' : b.available}</h3>
                                <small class="text-muted">Total: ${b.entitled ?? '-'} | Used: ${b.approved} | Pending: ${b.pending}</small>
                            </div></div>
                        </div>`).join(''));

                    // $('#leaveTypeId').html('<option value="">Select leave type</option>' + balances.map(b =>
                    //     `<option value="${b.id}">${esc(b.name)} (${b.available === null ? 'Unlimited' : b.available + ' left'})</option>`
                    // ).join(''));
                    $('#leaveTypeId').html('<option value="">Select leave type</option>' + balances.map(b => {
                        const exhausted = b.isLimited && b.available !== null && Number(b.available) <= 0;

                        const balanceText = !b.isLimited || b.available === null
                            ? 'Unlimited'
                            : `${b.available} left`;

                        const paidText = b.isPaid ? 'Paid' : 'Unpaid';

                        return `<option value="${b.id}" ${exhausted ? 'disabled' : ''}>
                            ${esc(b.name)} (${paidText} - ${balanceText}${exhausted ? ' - Exhausted' : ''})
                        </option>`;
                    }).join(''));

                    $('#historyBody').html(res.history.map(r => `
                        <tr>
                            <td>${esc(r.leaveName)}</td>
                            <td>${r.fromDate}</td>
                            <td>${r.toDate}</td>
                            <td>${r.totalDays}${r.dayType !== 'full' ? ' (' + r.dayType.replace('_', ' ') + ')' : ''}</td>
                            <td>${esc(r.reason)} ${r.attachment ? `<a href="${esc(r.attachment)}"><i class="ti ti-paperclip"></i></a>` : ''}</td>
                            <td><span class="badge ${badge[r.status]}">${r.status}</span></td>
                            <td>${esc(r.remark || '-')}</td>
                            <td>${r.status === 'Pending' ? `<button class="btn btn-sm btn-danger btn-cancel" data-id="${r.id}">Cancel</button>` : '-'}</td>
                        </tr>`).join('') || '<tr><td colspan="8" class="text-center text-muted py-4">No leave records.</td></tr>');
                }).fail(xhr => window.toastr?.error(errorText(xhr)));
            }

            const picker = { dateFormat: 'd-m-Y', disableMobile: true, onChange: () => preview() };
            const from = flatpickr('#fromDate', picker);
            const to = flatpickr('#toDate', picker);
            let request = 0;

            function preview() {
                const current = ++request;
                const type = balances.find(b => b.id == $('#leaveTypeId').val());
                const half = type?.allowHalfDay && $('#fromDate').val() === $('#toDate').val();
                $('#dayType option:not([value="full"])').prop('disabled', !half);
                if (!half) $('#dayType').val('full');
                $('#totalDays').val('');
                $('#btnSave').prop('disabled', false);

                if (!type || !$('#fromDate').val() || !$('#toDate').val()) return;

                $.get("{{ route('employee.leave.preview') }}", {
                    leaveTypeId: type.id,
                    fromDate: $('#fromDate').val(),
                    toDate: $('#toDate').val(),
                    dayType: $('#dayType').val()
                }).done(res => {
                    if (current !== request) return;
                    $('#totalDays').val(res.days);

                    const selectedType = balances.find(b => b.id == $('#leaveTypeId').val());

                    if (
                        selectedType &&
                        selectedType.isLimited &&
                        selectedType.available !== null &&
                        Number(res.days) > Number(selectedType.available)
                    ) {
                        $('#applyError')
                            .text(`Insufficient leave balance. Available: ${selectedType.available} day(s).`)
                            .removeClass('d-none');

                        $('#btnSave').prop('disabled', true);
                    } else {
                        $('#applyError').addClass('d-none');
                        $('#btnSave').prop('disabled', false);
                    }
                }).fail(xhr => {
                    if (current === request) $('#applyError').text(errorText(xhr)).removeClass('d-none');
                });
            }
            $('#leaveTypeId, #dayType').on('change', preview);

            $('#btnApply').on('click', () => {
                $('#applyForm')[0].reset();
                from.clear();
                to.clear();
                $('#applyError').addClass('d-none');
                $('#applyModal').modal('show');
            });

            $('#applyForm').on('submit', function(e) {
                e.preventDefault();
                $('#btnSave').prop('disabled', true);
                $.ajax({
                    url: "{{ route('employee.leave.store') }}",
                    method: 'POST',
                    data: new FormData(this),
                    processData: false,
                    contentType: false
                }).done(res => {
                    $('#applyModal').modal('hide');
                    window.toastr?.success(res.success);
                    load();
                }).fail(xhr => $('#applyError').text(errorText(xhr)).removeClass('d-none'))
                  .always(() => $('#btnSave').prop('disabled', false));
            });

            $(document).on('click', '.btn-cancel', function() {
                if (!confirm('Are you sure you want to cancel this leave?')) return;
                $.post("{{ url('employee/leave') }}/" + $(this).data('id') + '/cancel', { _token: token })
                    .done(res => window.toastr?.success(res.success))
                    .fail(xhr => window.toastr?.error(errorText(xhr)))
                    .always(load);
            });

            load();
        });
    </script>
@endpush
