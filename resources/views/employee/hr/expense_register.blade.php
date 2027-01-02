@extends('employee.layouts.app')
@section('title', 'Expense Register')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Expense Register</div>
                    <p class="text-muted mb-0">
                        Manage employee expense claims and payment status
                    </p>
                </div>

                <div class="d-flex gap-2">
                    <select class="form-select" id="filterStatus" style="width:180px;">
                        <option value="">All Claims</option>
                        <option value="Unpaid">Unpaid</option>
                        <option value="Paid">Paid</option>
                    </select>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="expenseRegisterTable">

                            <thead class="thead-light">
                                <tr>
                                    <th width="70">Sr. No.</th>
                                    <th width="90">Image</th>
                                    <th>Employee Name</th>
                                    <th>Designation</th>
                                    <th>Category</th>
                                    <th>Expense Name</th>
                                    <th>Expense Date</th>
                                    <th>Expense Proof</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody></tbody>

                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Expense Status Modal --}}
    <div class="modal fade" id="expenseActionModal" tabindex="-1" data-bs-focus="false">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="mb-0">Update Expense Status</h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-danger py-2 d-none" id="expenseActionError"></div>

                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>

                        <select class="form-select select2" id="expenseActionStatus">
                            <option value="Unpaid">Unpaid</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>

                </div>

               <div class="modal-footer">
                    <button type="button"
                        class="btn btn-secondary me-2"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button"
                        class="btn btn-primary"
                        id="btnUpdateExpense">
                        Update Status
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            const esc = value =>
                $('<div>').text(value ?? '').html().replace(/"/g, '&quot;');

            let currentExpenseId = null;

            const expenseActionModal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById('expenseActionModal')
            );

            function statusBadge(status) {

                if (!status) return '-';

                return status === 'Paid' ?
                    '<span class="badge bg-success">Paid</span>' :
                    '<span class="badge bg-warning">Unpaid</span>';
            }

            // DataTable
            const table = $('#expenseRegisterTable').DataTable({

                processing: true,

                ajax: {
                    url: "{{ route('employee.hr.expense-register.data') }}",
                    type: 'GET',

                    data: function(d) {
                        d.status = $('#filterStatus').val();
                    },

                    dataSrc: 'data',

                    error: function() {
                        window.toastr?.error('Unable to load expense register.');
                    }
                },

                columns: [

                    // Sr. No.
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (data, type, row, meta) =>
                            meta.row + meta.settings._iDisplayStart + 1
                    },

                    // Employee Image
                    {
                        data: 'employeePhoto',
                        orderable: false,
                        searchable: false,

                        render: function(data) {

                            if (!data) return '-';

                            const photoUrl = "{{ asset('') }}" + data;

                            return `
                        <img src="${esc(photoUrl)}"
                            alt="Employee"
                            onerror="this.outerHTML='-';"
                            style="width:38px;height:38px;object-fit:cover;border-radius:50%;border:1px solid #dee2e6;">
                    `;
                        }
                    },

                    // Employee Name
                    {
                        data: 'employeeName',
                        render: data =>
                            data ? `<strong>${esc(data)}</strong>` : '-'
                    },

                    // Designation
                    {
                        data: 'designation',
                        render: data => data ? esc(data) : '-'
                    },

                    // Category
                    {
                        data: 'categoryName',
                        render: data => data ? esc(data) : '-'
                    },

                    // Expense Name
                    {
                        data: 'expenseName',
                        render: data =>
                            data ? `<strong>${esc(data)}</strong>` : '-'
                    },

                    // Expense Date
                    {
                        data: 'expenseDate',
                        render: data => data ? esc(data) : '-'
                    },

                    // Expense Proof - Open in New Tab
                    {
                        data: 'expenseProof',
                        orderable: false,
                        searchable: false,

                        render: function(data, type, row) {
                            if (!data) return '-';

                            const url = "{{ url('employee/hr/expense-register') }}/" +
                                row.id + '/proof';

                            return `
                                <a href="${url}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-sm"
                                    style="width:28px;height:26px;padding:3px;
                                        border:1px solid #dee2e6;
                                        border-radius:5px;background:#fff;">
                                    <i class="ti ti-eye"></i>
                                </a>
                            `;
                        }
                    },

                    // Description
                    {
                        data: 'description',

                        render: data => data ? `
                    <div style="min-width:180px;white-space:normal;">
                        ${esc(data)}
                    </div>
                ` : '-'
                    },

                    // Status
                    {
                        data: 'status',
                        render: data => statusBadge(data)
                    },

                    // Action
                    {
                        data: null,
                        orderable: false,
                        searchable: false,

                        render: function(data, type, row) {

                            return `
                        <button type="button"
                            class="btn btn-sm btn-primary btn-expense-action"
                            data-id="${row.id}"
                            data-status="${esc(row.status)}">
                            <i class="ti ti-edit me-1"></i> Update
                        </button>
                    `;
                        }
                    }

                ],

                order: [
                    [0, 'asc']
                ],
                pageLength: 15,
                lengthMenu: [15, 30, 50, 70, 100],
                pagingType: 'simple_numbers',

                language: {
                    processing: '<div class="spinner-border text-primary"></div>',
                    emptyTable: 'No expense claims found.',
                    lengthMenu: 'Row Per Page _MENU_',

                    paginate: {
                        next: '<i class="ti ti-chevron-right"></i>',
                        previous: '<i class="ti ti-chevron-left"></i>'
                    }
                }
            });

            // Status Filter
            $('#filterStatus').on('change', function() {
                table.ajax.reload();
            });

            // Open Status Modal
            $(document).on('click', '.btn-expense-action', function() {

                currentExpenseId = $(this).data('id');

                $('#expenseActionStatus').val($(this).data('status'));

                $('#expenseActionError').addClass('d-none').text('');

                expenseActionModal.show();
            });

            // Update Payment Status
            $('#btnUpdateExpense').on('click', function() {

                if (!currentExpenseId) return;

                const $btn = $(this).prop('disabled', true);

                $.post(
                    "{{ url('employee/hr/expense-register') }}/" +
                    currentExpenseId + '/action', {
                        _token: "{{ csrf_token() }}",
                        status: $('#expenseActionStatus').val()
                    }
                ).done(function(res) {

                    expenseActionModal.hide();

                    window.toastr?.success(res.success);

                    table.ajax.reload(null, false);

                }).fail(function(xhr) {

                    const msg =
                        Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                        xhr.responseJSON?.message ||
                        'Unable to update expense status.';

                    $('#expenseActionError')
                        .text(msg)
                        .removeClass('d-none');

                }).always(function() {
                    $btn.prop('disabled', false);
                });

            });

        });
    </script>
@endpush
