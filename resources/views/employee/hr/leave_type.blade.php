@extends('employee.layouts.app')
@section('title', 'Leave Master')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Leave Master</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" id="btnDefaults">Load Default Leaves</button>
                    <button type="button" class="btn btn-primary" id="btnAdd"><i class="ti ti-plus me-1"></i> Add Leave Type</button>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Code</th><th>Name</th><th>Days / Year</th><th>Paid</th>
                                    <th>Gender</th><th>Status</th><th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="typeBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="typeModal" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content" id="typeForm" novalidate>
                @csrf
                <input type="hidden" name="id">
                <div class="modal-header">
                    <h4 class="mb-0">Leave Type</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger py-2 d-none" id="typeError"></div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Leave Name *</label>
                            <input type="text" class="form-control" name="leaveName" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Code *</label>
                            <input type="text" class="form-control" name="leaveCode" maxlength="10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender">
                                <option value="All">All</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Days Per Year</label>
                            <input type="number" min="0" step="0.5" class="form-control" name="daysPerYear" value="12">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Max Days At Once (0 = no limit)</label>
                            <input type="number" min="0" step="1" class="form-control" name="maxConsecutiveDays" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Notice Days</label>
                            <input type="number" min="0" step="1" class="form-control" name="minNoticeDays" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Back Date Days</label>
                            <input type="number" min="0" step="1" class="form-control" name="backDateDays" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Document If Days More Than (0 = no)</label>
                            <input type="number" min="0" step="1" class="form-control" name="documentAfterDays" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Paid Leave</label>
                            <select class="form-select" name="isPaid">
                                <option value="1" selected>Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Limited Balance</label>
                            <select class="form-select" name="isLimited">
                                <option value="1" selected>Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pro-rata (new joiner)</label>
                            <select class="form-select" name="proRata">
                                <option value="1" selected>Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Half Day Allowed</label>
                            <select class="form-select" name="allowHalfDay">
                                <option value="1" selected>Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sandwich Rule</label>
                            <select class="form-select" name="sandwichRule">
                                <option value="1">Yes</option>
                                <option value="0" selected>No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Active</label>
                            <select class="form-select" name="status">
                                <option value="1" selected>Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            const esc = v => $('<div>').text(v ?? '').html().replace(/"/g, '&quot;');
            const url = "{{ url('employee/hr/leave-type') }}";
            const token = "{{ csrf_token() }}";
            const errorText = xhr => Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                xhr.responseJSON?.message || 'Something went wrong.';
            let rows = [];

            function load() {
                $.get("{{ route('employee.hr.leavetype.data') }}", res => {
                    rows = res.data;
                    $('#typeBody').html(rows.map(r => `
                        <tr>
                            <td>${esc(r.leaveCode)}</td>
                            <td>${esc(r.leaveName)}</td>
                            <td>${Number(r.isLimited) ? Number(r.daysPerYear) : 'Unlimited'}</td>
                            <td>${Number(r.isPaid) ? 'Yes' : 'No'}</td>
                            <td>${esc(r.gender)}</td>
                            <td><span class="badge ${Number(r.status) ? 'bg-success' : 'bg-secondary'}">${Number(r.status) ? 'Active' : 'Inactive'}</span></td>
                            <td>
                                <button class="btn btn-sm border btn-edit" data-id="${r.id}"><i class="ti ti-edit"></i></button>
                                <button class="btn btn-sm border btn-delete" data-id="${r.id}"><i class="ti ti-trash"></i></button>
                            </td>
                        </tr>`).join('') || '<tr><td colspan="7" class="text-center text-muted py-4">No leave types.</td></tr>');
                });
            }

            function open(row) {
                const form = $('#typeForm')[0];
                form.reset();
                form.elements.id.value = '';
                if (row) {
                    Object.entries(row).forEach(([key, value]) => {
                        const el = form.elements[key];
                        if (el && key !== '_token') el.value = typeof value === 'boolean' ? Number(value) : value;
                    });
                    form.elements.daysPerYear.value = Number(row.daysPerYear);
                }
                $('#typeError').addClass('d-none');
                $('#typeModal').modal('show');
            }

            $('#btnAdd').on('click', () => open());
            $(document).on('click', '.btn-edit', function() {
                open(rows.find(r => r.id == $(this).data('id')));
            });

            $('#typeForm').on('submit', function(e) {
                e.preventDefault();
                $.post(url, $(this).serialize()).done(res => {
                    $('#typeModal').modal('hide');
                    window.toastr?.success(res.success);
                    load();
                }).fail(xhr => $('#typeError').text(errorText(xhr)).removeClass('d-none'));
            });

            $(document).on('click', '.btn-delete', function() {
                if (!confirm('Are you sure you want to delete this leave type?')) return;
                $.post(url + '/' + $(this).data('id'), { _token: token, _method: 'DELETE' })
                    .done(load).fail(xhr => window.toastr?.error(errorText(xhr)));
            });

            $('#btnDefaults').on('click', () => {
                $.post("{{ route('employee.hr.leavetype.defaults') }}", { _token: token })
                    .done(res => { window.toastr?.success(res.success); load(); })
                    .fail(xhr => window.toastr?.error(errorText(xhr)));
            });

            load();
        });
    </script>
@endpush
