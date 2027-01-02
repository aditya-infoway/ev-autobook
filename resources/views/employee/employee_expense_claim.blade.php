@extends('employee.layouts.app')
@section('title', 'Expense Claim')

@section('content')
    <div class="page-wrapper bg-light-blue">
        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <div class="section-title mb-2">Expense Claim</div>
                    <p class="text-muted mb-0">Submit and track your expense claims</p>
                </div>

                <div class="page-btn">
                    <button type="button" class="btn btn-primary" id="addExpenseBtn">
                        <i class="ti ti-circle-plus me-1"></i> Add Expense
                    </button>
                </div>
            </div>

            {{-- My Expense Claims --}}
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0"
                            id="employeeExpenseTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Expense Name</th>
                                    <th>Category</th>
                                    <th>Expense Date</th>
                                    <th>Expense Proof</th>
                                    <th>Description</th>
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

    {{-- Expense Claim Modal --}}
    <div class="modal fade" id="expenseClaimModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-theme text-white">
                    <h5 class="modal-title fw-bold">Submit Expense Claim</h5>

                    <button type="button" class="btn text-white p-0"
                        data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="expenseClaimForm" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="row">

                            {{-- Category --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Select Category <span class="text-danger">*</span>
                                </label>

                                <select name="expenseCategoryId" id="expenseCategoryId"
                                    class="form-select select2">
                                    <option value="">Select Category</option>
                                </select>
                            </div>

                            {{-- Expense Name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Expense Name <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="expenseName" id="expenseName"
                                    class="form-control" maxlength="150"
                                    placeholder="Enter expense name">
                            </div>

                            {{-- Expense Date --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Expense Date <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <input type="text"
                                        class="form-control datepicker"
                                        name="expenseDate"
                                        id="expenseDate"
                                        placeholder="Select Date"
                                        autocomplete="off"
                                        readonly>

                                    <span class="input-group-text calendar-icon"
                                        style="cursor: pointer;">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>
                                </div>
                            </div>

                            {{-- Expense Proof --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Expense Proof <span class="text-danger">*</span>
                                </label>

                                <input type="file" name="expenseProof" id="expenseProof"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.pdf">

                                <small class="text-muted">
                                    JPG, JPEG, PNG or PDF (Maximum 5 MB)
                                </small>
                            </div>

                            {{-- Description --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Expense Description <span class="text-danger">*</span>
                                </label>

                                <textarea name="description" id="expenseDescription"
                                    class="form-control" rows="4" maxlength="2000"
                                    placeholder="Enter expense description..."></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-secondary me-2"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-danger">
                            <i class="ti ti-check me-1"></i>
                            Submit Expense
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

        const modalElement = document.getElementById('expenseClaimModal');
        const expenseModal = bootstrap.Modal.getOrCreateInstance(modalElement);

        function statusBadge(status) {
            const colors = {
                'Paid': 'bg-success',
                'Unpaid': 'bg-warning'
            };

            return `<span class="badge ${colors[status] || 'bg-secondary'}">
                ${esc(status)}
            </span>`;
        }

        // Expense Claims DataTable
        const table = $('#employeeExpenseTable').DataTable({

            processing: true,

            ajax: {
                url: "{{ route('employee.expense.data') }}",
                type: "GET",

                dataSrc: function (response) {

                    let options = '<option value="">Select Category</option>';

                    (response.categories || []).forEach(function (category) {
                        options += `
                            <option value="${category.id}">
                                ${esc(category.categoryName)}
                            </option>
                        `;
                    });

                    $('#expenseCategoryId').html(options);

                    return response.claims || [];
                },

                error: function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error', 'Unable to load expense claims.', 'error');
                    }
                }
            },

            columns: [
                {
                    data: 'expenseName',
                    render: data => `<strong>${esc(data)}</strong>`
                },
                {
                    data: 'categoryName',
                    render: data => esc(data)
                },
                {
                    data: 'expenseDate',
                    render: data => esc(data)
                },
                {
                    data: 'expenseProof',
                    orderable: false,
                    searchable: false,

                    render: function(data, type, row) {
                        if (!data) return '-';

                        const url = "{{ url('employee/expense') }}/" +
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
                {
                    data: 'description',
                    render: data => `
                        <div style="min-width:180px;white-space:normal;">
                            ${esc(data)}
                        </div>
                    `
                },
                {
                    data: 'status',
                    render: data => statusBadge(data)
                }
            ],

            order: [[2, 'desc']],
            pageLength: 15,
            lengthMenu: [15, 30, 50, 70, 100],

            language: {
                emptyTable: 'No expense claims found.',
                processing: 'Loading expense claims...',
                paginate: {
                    previous: '<i class="ti ti-chevron-left"></i>',
                    next: '<i class="ti ti-chevron-right"></i>'
                }
            }

        });

        // Open Expense Modal
        $('#addExpenseBtn').on('click', function () {

            $('#expenseClaimForm')[0].reset();

            $('#expenseCategoryId').val('').trigger('change');

            expenseModal.show();
        });

        // Submit Expense Claim
        $('#expenseClaimForm').on('submit', function (e) {

            e.preventDefault();

            const btn = $('#submitExpenseBtn');

            btn.prop('disabled', true).text('Submitting...');

            $.ajax({

                url: "{{ route('employee.expense.store') }}",
                type: "POST",

                data: new FormData(this),

                processData: false,
                contentType: false,

                success: function (response) {

                    if (typeof Swal !== 'undefined') {
                        Swal.fire(
                            'Success',
                            response.success || 'Expense claim submitted successfully.',
                            'success'
                        );
                    } else {
                        window.toastr?.success(response.success);
                    }

                    expenseModal.hide();

                    $('#expenseClaimForm')[0].reset();
                    $('#expenseCategoryId').val('').trigger('change');

                    table.ajax.reload(null, false);
                },

                error: function (xhr) {

                    let message =
                        Object.values(xhr.responseJSON?.errors || {})[0]?.[0] ||
                        xhr.responseJSON?.message ||
                        'Unable to submit expense claim.';

                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error', message, 'error');
                    } else {
                        window.toastr?.error(message);
                    }
                },

                complete: function () {
                    btn.prop('disabled', false).text('Submit Claim');
                }

            });

        });

    });
</script>
@endpush
