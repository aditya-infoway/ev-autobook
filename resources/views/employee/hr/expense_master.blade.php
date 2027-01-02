@extends('employee.layouts.app')
@section('title', 'Expense Master')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Expense Master</div>
                    <p class="text-muted mb-0">Manage expense categories</p>
                </div>

                <div class="page-btn">
                    <button type="button" class="btn btn-primary" id="addExpenseBtn">
                        <i class="ti ti-circle-plus me-1"></i>
                        Add Category
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0"
                            id="expenseCategoryTable">

                            <thead class="thead-light">
                                <tr>
                                    <th width="70">Sr. No.</th>
                                    <th>Category Name</th>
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

    {{-- Add / Edit Modal --}}
    <div class="modal fade" id="expenseCategoryModal" tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold" id="expenseModalTitle">
                        Add Expense Category
                    </h5>

                    <button type="button" class="btn text-white p-0"
                        data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="expenseCategoryForm">
                    @csrf

                    <input type="hidden" name="id" id="expenseCategoryId">

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">
                                Category Name <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="categoryName"
                                id="categoryName"
                                class="form-control"
                                maxlength="100"
                                placeholder="Enter expense category">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="status" id="categoryStatus"
                                class="form-select select2">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary"
                            id="saveExpenseCategoryBtn">
                            Save Category
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {

        const esc = value => $('<div>').text(value ?? '').html();

        const modalElement = document.getElementById('expenseCategoryModal');
        const expenseModal = bootstrap.Modal.getOrCreateInstance(modalElement);

        // DataTable
        const table = $('#expenseCategoryTable').DataTable({

            processing: true,

            ajax: {
                url: "{{ route('employee.hr.expense.data') }}",
                type: "GET",
                dataSrc: 'data'
            },

            columns: [
                {
                    data: null,
                    searchable: false,
                    orderable: false,
                    render: (data, type, row, meta) => meta.row + 1
                },
                {
                    data: 'categoryName',
                    render: data => `<strong>${esc(data)}</strong>`
                },
                {
                    data: 'status',
                    render: data => {
                        return data == 1
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                    }
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    render: (data, type, row) => `
                        <div class="edit-delete-action">

                            <a href="javascript:void(0);"
                                class="edit-expense-category me-2"
                                data-id="${row.id}"
                                data-name="${esc(row.categoryName)}"
                                data-status="${row.status}"
                                style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #dee2e6;border-radius:6px;background:#fff;">
                                <i data-feather="edit" style="width:16px;height:16px;"></i>
                            </a>

                            <a href="javascript:void(0);"
                                class="delete-expense-category"
                                data-id="${row.id}"
                                style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #dee2e6;border-radius:6px;background:#fff;">
                                <i data-feather="trash-2" style="width:16px;height:16px;"></i>
                            </a>

                        </div>
                    `
                },
            ],

            order: [[1, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],

            language: {
                processing: '<div class="spinner-border text-primary"></div>',
                emptyTable: 'No expense categories found.',
                lengthMenu: 'Row Per Page _MENU_',
                paginate: {
                    next: '<i class="ti ti-chevron-right"></i>',
                    previous: '<i class="ti ti-chevron-left"></i>'
                }
            },
            drawCallback: function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }
        });

        // Add Category
        $('#addExpenseBtn').on('click', function () {

            $('#expenseCategoryForm')[0].reset();
            $('#expenseCategoryId').val('');
            $('#categoryStatus').val('1');

            $('#expenseModalTitle').text('Add Expense Category');
            $('#saveExpenseCategoryBtn').text('Save Category');

            expenseModal.show();
        });

        // Edit Category
        $(document).on('click', '.edit-expense-category', function () {

            const id = $(this).data('id');
            const name = $(this).attr('data-name');
            const status = $(this).data('status');

            $('#expenseCategoryId').val(id);
            $('#categoryName').val(name);
            $('#categoryStatus').val(status);

            $('#expenseModalTitle').text('Edit Expense Category');
            $('#saveExpenseCategoryBtn').text('Update Category');

            expenseModal.show();
        });

        // Save Category
        $('#expenseCategoryForm').on('submit', function (e) {

            e.preventDefault();

            const btn = $('#saveExpenseCategoryBtn');

            btn.prop('disabled', true).text('Saving...');

            $.ajax({

                url: "{{ route('employee.hr.expense.store') }}",
                type: "POST",
                data: $(this).serialize(),

                success: function (response) {

                    if (typeof Swal !== 'undefined') {
                        Swal.fire(
                            'Success',
                            response.success,
                            'success'
                        );
                    } else {
                        window.toastr?.success(response.success);
                    }

                    expenseModal.hide();

                    $('#expenseCategoryForm')[0].reset();

                    table.ajax.reload(null, false);
                },

                error: function (xhr) {

                    const message = xhr.status === 422
                        ? (xhr.responseJSON?.message || 'This expense category already exists.')
                        : 'Unable to save expense category. Please try again.';

                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error', message, 'error');
                    } else {
                        window.toastr?.error(message);
                    }
                },

                complete: function () {
                    btn.prop('disabled', false);

                    btn.text(
                        $('#expenseCategoryId').val()
                            ? 'Update Category'
                            : 'Save Category'
                    );
                }

            });

        });

        // Delete Category
        $(document).on('click', '.delete-expense-category', function () {

            const id = $(this).data('id');

            if (typeof Swal !== 'undefined') {

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This expense category will be deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then(result => {

                    if (result.isConfirmed) {
                        deleteExpenseCategory(id);
                    }

                });

            } else if (confirm('Are you sure you want to delete this category?')) {

                deleteExpenseCategory(id);

            }

        });

        function deleteExpenseCategory(id) {

            $.ajax({

                url: "{{ url('employee/hr/expense-master') }}/" + id,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function (response) {

                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Deleted!', response.success, 'success');
                    } else {
                        window.toastr?.success(response.success);
                    }

                    table.ajax.reload(null, false);
                },

                error: function (xhr) {

                    const message = xhr.responseJSON?.message ||
                        'Unable to delete expense category.';

                    window.toastr?.error(message);
                }

            });

        }

    });
</script>
@endpush
