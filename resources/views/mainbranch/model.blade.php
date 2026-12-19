@extends('mainbranch.layouts.app')
@section('title', 'Model')

@section('content')
<div class="page-wrapper bg-light-blue">
  <div class="content">
    <div class="page-header">
      <div class="add-item d-flex">
          <div class="page-title">
              <div class="section-title mb-2">Model</div>
          </div>
      </div>

      <ul class="table-top-head">
        <li><a href="javascript:void(0);" id="refreshBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a></li>
      </ul>

      <div class="page-btn">
        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-model"><i class="ti ti-circle-plus me-1"></i>Add Model</a>
      </div>
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table datatable table-bordered" id="modelTable">
            <thead class="thead-light">
              <tr>
                <th>#</th>
                <th class="text-center">Action</th>
                <th>Model Name</th>
                <th>Category</th>
                <th>Created On</th>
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

<!-- Add Model Modal -->
<div class="modal fade" id="add-model" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Model</h5>
        <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
      </div>

      <form id="addModelForm" enctype="multipart/form-data" autocomplete="off">
        @csrf
        <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Model Name</label>
              <input type="text" name="modelName" id="addModelName" class="form-control" placeholder="Enter model name">
              <div class="invalid-feedback d-none" id="add-addModelName-error"></div>
            </div>

           <div class="mb-3">
              <label class="form-label">Select Category</label>
              <select name="categoryId" id="addCategorySelect" class="form-select select2">
                <option value="">Select category</option>
                <!-- options populated dynamically -->
              </select>
              <div class="invalid-feedback d-none" id="add-addCategorySelect-error"></div>
            </div>

            <div class="mb-0">
                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                    <span class="status-label">Status</span>
                    <input type="checkbox" id="addStatus" name="status" class="check" checked="">
                    <label for="addStatus" class="checktoggle"></label>
                </div>
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Model</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Model Modal -->
<div class="modal fade" id="edit-model" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Model</h5>
        <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal">&times;</button>
      </div>

      <form id="editModelForm" enctype="multipart/form-data" autocomplete="off">
        @csrf
        <input type="hidden" id="editModelId" name="id">
        <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Model Name</label>
              <input type="text" name="modelName" id="editModelName" class="form-control" placeholder="Enter model name">
              <div class="invalid-feedback d-none" id="edit-editModelName-error"></div>
            </div>

            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="categoryId" id="editCategorySelect" class="form-select select2">
                <option value="">Select category</option>
                <!-- populated dynamically -->
              </select>
              <div class="invalid-feedback d-none" id="edit-editCategorySelect-error"></div>
            </div>

            <div class="mb-0">
                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                    <span class="status-label">Status</span>
                    <input type="checkbox" id="editStatus" name="status" class="check">
                    <label for="editStatus" class="checktoggle"></label>
                </div>
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Model</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<!-- libraries (ensure these exist in layout if you prefer CDN there) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // fetch category list once and populate selects
    let CATEGORY_OPTIONS = []; // array of {id, categoryName}
    function loadCategories() {
        return $.getJSON("{{ route('main-branch.category.list') }}")
            .done(function(list){
                CATEGORY_OPTIONS = list || [];
                const addSel = $('#addCategorySelect');
                const editSel = $('#editCategorySelect');
                addSel.empty().append('<option value="">Select category</option>');
                editSel.empty().append('<option value="">Select category</option>');
                CATEGORY_OPTIONS.forEach(function(c){
                    const opt = `<option value="${c.id}">${c.categoryName}</option>`;
                    addSel.append(opt);
                    editSel.append(opt);
                });
            }).fail(function(){
                toastr.error('Failed to load categories');
            });
    }

    // call once on page load
    loadCategories();

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#modelTable')) {
        $('#modelTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#modelTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('main-branch.model.data') }}",
        },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: null, orderable:false, searchable:false, className:'text-center action-table-data',
              render: (data, type, row) => {
                  const enc = row.encrypted_id;
                  return `
                    <div class="edit-delete-action">
                      <a class="me-2 p-2 edit-model-btn" href="#" data-id="${enc}" data-bs-toggle="modal" data-bs-target="#edit-model">
                        <i data-feather="edit"></i>
                      </a>
                      <a class="p-2 delete-model-btn" href="#" data-id="${enc}">
                        <i data-feather="trash-2"></i>
                      </a>
                    </div>`;
              }
            },
            { data: 'modelName', name: 'modelName' },
            { data: 'categoryName', name: 'categoryName' }, // now uses categoryName
            { data: 'created', name: 'created' },
            { data: 'status', name: 'status', className:'text-center', render: d => `<span class="badge ${d === 'Active' ? 'bg-success' : 'bg-danger'}">${d}</span>` },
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

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

   // ---------------- Add validation (with file checks) ----------------
    /**
     * Requirements:
     * - image: required, jpg|jpeg|png|gif, max 2 MB
     * - brochure: required, pdf, max 5 MB
     */


    // Now the add form validation
    $('#addModelForm').validate({
        rules: {
            modelName: { required:true, minlength:2 },
            categoryId: { required: true }
        },
        messages: {
            modelName: {
                required: "Please enter model name",
                minlength: "Model name must be at least 2 characters"
            },
            categoryId: {
                required: "Please choose a category"
            }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorPlacement: function(err, el){
            // show errors in your existing elements if present
            const id = el.attr('id');
            const target = $(`#add-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(err.text());
            } else {
                err.insertAfter(el);
            }
        },
        highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el){ $(el).removeClass('is-invalid').addClass('is-valid'); const id = el.id; $(`#add-${id}-error`).addClass('d-none').text(''); },
        submitHandler: function(form, e){
            e.preventDefault();

            // Build FormData
            const fd = new FormData(form);
            fd.set('categoryId', $('#addCategorySelect').val());
            fd.set('status', $('#addStatus').is(':checked') ? 1 : 0);

            $.ajax({
                url: "{{ route('main-branch.model.store') }}",
                method: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                success: function(res){
                    $('#add-model').modal('hide');
                    form.reset();
                    table.ajax.reload(null,false);
                    toastr.success(res.success || 'Model added');
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        // Show server side errors near fields
                        if (errs.modelName) { $('#addModelName').addClass('is-invalid'); $('#add-addModelName-error').removeClass('d-none').text(errs.modelName[0]); }
                        if (errs.categoryId) { $('#addCategorySelect').addClass('is-invalid'); $('#add-addCategorySelect-error').removeClass('d-none').text(errs.categoryId[0]); }
                    } else {
                        toastr.error('Error adding model');
                    }
                }
            });
        }
    });


    // ------------- EDIT (fetch) -------------
    $('#modelTable').on('click', '.edit-model-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/model/edit') }}/" + enc;

        $.get(url).done(function(data){
            $('#editModelId').val(enc);
            $('#editModelName').val(data.modelName);
            // set category select to returned categoryId (server returns categoryId)
            $('#editCategorySelect').val(data.categoryId || '');

            $('#editStatus').prop('checked', Number(data.status) === 1);

        }).fail(function(){ toastr.error('Failed to fetch details'); $('#edit-model').modal('hide'); });
    });

    // ---------- Edit form validation (files optional) ----------
    $('#editModelForm').validate({
        rules: {
            modelName: { required:true, minlength:2 },
            categoryId: { required:true },
        },
        messages: {
            modelName: {
                required: "Please enter model name",
                minlength: "Model name must be at least 2 characters"
            },
            categoryId: {
                required: "Please choose a category"
            },
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorPlacement: function(err, el){
            const id = el.attr('id');
            const target = $(`#edit-${id}-error`);
            if (target.length) {
                target.removeClass('d-none').html(err.text());
            } else {
                err.insertAfter(el);
            }
        },
        highlight: function(el){ $(el).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(el){ $(el).removeClass('is-invalid').addClass('is-valid'); const id = el.id; $(`#edit-${id}-error`).addClass('d-none').text(''); },
        submitHandler: function(form, e){
            e.preventDefault();
            const enc = $('#editModelId').val();
            if (!enc) { toastr.error('Missing model id'); return; }

            // Build FormData and send
            const url = "{{ url('main-branch/model/update') }}/" + enc;
            const fd = new FormData(form);
            fd.set('categoryId', $('#editCategorySelect').val());
            fd.set('status', $('#editStatus').is(':checked') ? 1 : 0);

            $.ajax({
                url: url,
                method: 'POST',
                data: fd,
                contentType:false,
                processData:false,
                success: function(res){
                    $('#edit-model').modal('hide');
                    table.ajax.reload(null,false);
                    toastr.success(res.success || 'Model updated');
                },
                error: function(xhr){
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors){
                        const errs = xhr.responseJSON.errors;
                        if (errs.modelName){ $('#editModelName').addClass('is-invalid'); $('#edit-editModelName-error').removeClass('d-none').text(errs.modelName[0]); }
                        if (errs.categoryId){ $('#editCategorySelect').addClass('is-invalid'); $('#edit-editCategorySelect-error').removeClass('d-none').text(errs.categoryId[0]); }
                    } else {
                        toastr.error('Error updating model');
                    }
                }
            });
        }
    });

    // ------------- DELETE -------------
    $('#modelTable').on('click', '.delete-model-btn', function(e){
        e.preventDefault();
        const enc = $(this).data('id');
        const url = "{{ url('main-branch/model/delete') }}/" + enc;

        Swal.fire({
            text: "Are you sure you want to delete this model?",
            icon: "question",
            showCancelButton: true,
            cancelButtonText: 'No',
            buttonsStyling: false,
            confirmButtonText: "Yes",
            customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-secondary' }
        }).then(function(result){
            if (result.isConfirmed){
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res){
                        table.ajax.reload(null,false);
                        toastr.success(res.success || 'Deleted');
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
