@extends('mainbranch.layouts.app')
@section('title', 'Category')

@section('content')
<div class="page-wrapper bg-light-blue">
            <div class="content">
                <div class="page-header">
                    <div class="add-item d-flex">
                        <div class="page-title">
                            <div class="section-title mb-2">Category</div>
                        </div>
                    </div>
                    <ul class="table-top-head">
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh" id="refreshBtn"><i
                                    class="ti ti-refresh"></i></a>
                        </li>
                        <li>
                            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                    class="ti ti-chevron-up"></i></a>
                        </li>
                    </ul>
                    <div class="page-btn">
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-category"><i
                                class="ti ti-circle-plus me-1"></i>Add Category</a>
                    </div>
                </div>
                <div class="card">

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table datatable table-bordered" id="categoryTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th class="text-center">Action</th>
                                        <th>Category</th>
                                        <th>Created On</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

<!-- Add Category Modal -->
<div class="modal fade" id="add-category" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addCategoryForm" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger ms-1">*</span></label>
                        <input type="text" name="categoryName" id="addCategoryName" class="form-control" placeholder="Category">
                        <div class="invalid-feedback d-none" id="add-categoryName-error"></div>
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                            <input type="checkbox" id="status-add" name="status" class="check" checked="">
                            <label for="status-add" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Add Category Modal -->

<!-- Edit Category Modal -->
<div class="modal fade" id="edit-category" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="editCategoryForm" autocomplete="off">
                @csrf
                <input type="hidden" id="editCategoryId" name="id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger ms-1">*</span></label>
                        <input type="text" name="categoryName" id="editCategoryName" class="form-control" placeholder="Category">
                        <div class="invalid-feedback d-none" id="edit-categoryName-error"></div>
                    </div>
                     <div class="mb-0">
                       <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                            <input type="checkbox" id="edit_status" name="status" class="check">
                            <label for="edit_status" class="checktoggle"></label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Edit Category Modal -->

@endsection

@push('scripts')
<script>
$(function() {
    // CSRF for all AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#categoryTable')) {
        $('#categoryTable').DataTable().destroy();
    }

    let moduleType = 'all';

    const table = $('#categoryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.category.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
                render: (data, type, row) => {
                    const enc = row.encrypted_id;
                    return `
                        <div class="edit-delete-action">
                            <a class="me-2 p-2 edit-category-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-category">
                                <i data-feather="edit" class="feather-edit"></i>
                            </a>
                            <a class="p-2 delete-category-btn" href="javascript:void(0);" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#delete-modal">
                                <i data-feather="trash-2" class="feather-trash-2"></i>
                            </a>
                        </div>`;
                }
            },
            { data: 'categoryName', name: 'categoryName' },
            { data: 'created', name: 'created' },
            { data: 'status', name: 'status', className: 'text-center' },
        ],
        order: [[0, 'desc']],
        pageLength: 15,
        lengthMenu: [15,30,50,70,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    $('#refreshBtn').on('click', function() {
        table.ajax.reload(null, false);
    });

    // ---------- Add Category ----------
    $('#addCategoryForm').validate({
        rules: {
            categoryName: {
                required: true,
                minlength: 2
            },
        },
        messages: {
            categoryName: {
                required: "Please enter a category name",
            },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorPlacement: function(error, element) {
            // Display error below input
            const id = element.attr('id');
            $(`#add-${id}-error`).removeClass('d-none').html(error.text());
        },
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
            const id = $(element).attr('id');
            $(`#add-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            // Gather form data
            let formData = {
                categoryName: $('#addCategoryName').val(),
                status: $('#status-add').is(':checked') ? 1 : 0
                
            };

            $.ajax({
                url: "{{ route('main-branch.category.store') }}",
                method: 'POST',
                data: formData,
                success: function(res) {
                    $('#add-category').modal('hide');
                    $('#addCategoryForm')[0].reset();
                    $('#addCategoryForm .form-control').removeClass('is-valid');
                    table.ajax.reload(null, false);
                    toastr.success(res.success || 'Category added successfully.');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        if (errors.categoryName) {
                            $('#addCategoryName').addClass('is-invalid');
                            $('#add-categoryName-error').removeClass('d-none').text(errors.categoryName[0]);
                        }
                    } else {
                        toastr.error(res.message || 'Error adding category.');
                    }
                }
            });
        }
    });

    // ---------- Open Edit Modal & Fill ----------
    // fetch details for edit (delegated click)
    $('#categoryTable').on('click', '.edit-category-btn', function(e) {
        e.preventDefault();
        const encId = $(this).data('id'); // encrypted id
        const fetchUrl = "{{ url('main-branch/category/edit') }}/" + encId;

        // fetch and populate...
        $.get(fetchUrl, function(data) {
            $('#editCategoryId').val(encId); // store encrypted id to send back on update
            $('#editCategoryName').val(data.categoryName);
             $('#edit_status').prop('checked', Number(data.status) === 1);
        }).fail(function() {
            alert('Failed to fetch category details.');
            $('#edit-category').modal('hide');
        });
    });

    // ---------- Edit Category Validation + Submit ----------
    $('#editCategoryForm').validate({
        rules: {
            categoryName: {
                required: true,
                minlength: 2
            },
        },
        messages: {
            categoryName: {
                required: "Please enter a category name",
                minlength: "Category name must be at least 2 characters"
            },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorPlacement: function(error, element) {
            const id = element.attr('id');
            $(`#edit-${id}-error`).removeClass('d-none').html(error.text());
        },
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
            const id = $(element).attr('id');
            $(`#edit-${id}-error`).addClass('d-none').text('');
        },
        submitHandler: function(form, event) {
            event.preventDefault();

            // get encrypted id stored when opening modal
            const encId = $('#editCategoryId').val();
            if (!encId) {
                alert('Missing category id.');
                return;
            }

            const updateUrl = "{{ url('main-branch/category/update') }}/" + encId;
            const formData = {
                categoryName: $('#editCategoryName').val(),
                status: $('#edit_status').is(':checked') ? 1 : 0
            };

            // clear any previous server errors
            $('#editCategoryForm .invalid-feedback').addClass('d-none').text('');
            $('#editCategoryForm .form-control').removeClass('is-invalid');

            $.ajax({
                url: updateUrl,
                method: 'POST',
                data: formData,
                success: function(res) {
                    $('#edit-category').modal('hide');
                    table.ajax.reload(null, false);
                    toastr.success(res.success || 'Category updated.');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        if (errors.categoryName) {
                            $('#editCategoryName').addClass('is-invalid');
                            $('#edit-categoryName-error').removeClass('d-none').text(errors.categoryName[0]);
                        }
                    } else {
                        toastr.error('Error updating category.');
                    }
                }
            });
        }
    });

    // ---------- Delete Category ----------
    $('#categoryTable').on('click', '.delete-category-btn', function(e) {
        e.preventDefault();
        const encId = $(this).data('id'); // encrypted id
        const deleteUrl = "{{ url('main-branch/category/delete') }}/" + encId;

        Swal.fire({
            text: "Are you sure you want to delete this category?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            buttonsStyling: false,
            confirmButtonText: "Yes",
            customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl,
                    type: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        table.ajax.reload(null, false);
                        toastr.success(res.success || 'Category deleted successfully.');
                    },
                    error: function(xhr) {

                        let msg = 'Something went wrong!';

                        // ✅ Backend error message show
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            msg = xhr.responseJSON.error;
                        }

                        toastr.error(msg);
                    }
                });
            }
        });
    });


}); // end ready
</script>
@endpush
