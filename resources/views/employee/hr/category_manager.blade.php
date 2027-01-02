@extends('employee.layouts.app')
@section('title', $categoryLabel)
@section('content')
@push('styles')
    <style>
        #categoryModal .modal-footer {
            gap: 10px;
        }
    </style>
@endpush
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header flex-wrap gap-2">
            <div class="page-title"><div class="section-title mb-2">{{ $categoryLabel }}</div></div>
            @if($module === 'documents')
                <a class="btn btn-outline-secondary ms-auto" href="{{ route('employee.hr.documents.index') }}">Create Document</a>
            @endif
            <button type="button" id="addCategory" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Add {{ $categoryLabel }}</button>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-12 col-md-4 col-xl-3">
                        <label for="categoryFilter" class="form-label">Status</label>
                        <select id="categoryFilter" class="form-select select2" data-placeholder="All statuses">
                            <option value="">All statuses</option>
                            <option>Active</option><option>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="categoryTable" class="table table-bordered align-middle w-100" data-url="{{ route('employee.hr.'.$module.'.categories.data') }}">
                        <thead class="thead-light"><tr>
                            <th>ID</th><th>Category Name</th><th>Status</th><th>Created At</th><th>Action</th>
                        </tr></thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryHeading" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-centered">
        <form id="categoryForm" data-label="{{ $categoryLabel }}" class="modal-content" method="post" action="{{ route('employee.hr.'.$module.'.categories.save') }}">
            @csrf
            <input type="hidden" name="id">
            <div class="modal-header">
                <h4 class="mb-0" id="categoryHeading">Add {{ $categoryLabel }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div role="alert" class="alert alert-danger d-none"></div>
                <label for="categoryName" class="form-label">Category Name <span class="text-danger">*</span></label>
                <input id="categoryName" name="name" class="form-control mb-3" required maxlength="100" placeholder="Enter category name">
                <label for="categoryStatus" class="form-label">Status <span class="text-danger">*</span></label>
                <select id="categoryStatus" name="status" class="form-select select2" required>
                    <option value="1">Active</option><option value="0">Inactive</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Save Category</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $.extend(true, $.fn.dataTable.defaults, {
            pagingType: 'simple_numbers',
            language: {
                paginate: {
                    previous: '<i class="ti ti-chevron-left"></i>',
                    next: '<i class="ti ti-chevron-right"></i>'
                }
            }
        });
    </script>

    <script src="{{ asset('assets/js/hr-policy.js') }}?v={{ filemtime(public_path('assets/js/hr-policy.js')) }}"></script>
@endpush
