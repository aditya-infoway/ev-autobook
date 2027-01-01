@extends('employee.layouts.app')
@section('title', 'Create Policy')
@push('styles')
    <link rel="stylesheet"
        href="{{ asset('assets/css/hr-policy.css') }}?v={{ filemtime(public_path('assets/css/hr-policy.css')) }}">

    <style>
        #policyModal .select2-container--default .select2-selection--multiple {
            max-height: 120px;
            overflow-y: auto;
        }
    </style>
@endpush
@section('content')

    <div class="page-wrapper bg-light-blue">
        <div class="content">
            <div class="page-header flex-wrap gap-2">
                <div class="page-title">
                    <div class="section-title mb-2">Create Policy</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="{{ route('employee.hr.policy.categories') }}"><i
                            class="ti ti-category me-1"></i>Policy Category</a>
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#policyModal">
                        <i class="ti ti-plus me-1"></i>Create Policy
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 text-white"><i class="ti ti-files me-2"></i>Saved Policies</h5>
                </div>
                <div class="card-body table-responsive">
                    <table id="policyTable" class="table table-bordered align-middle w-100"
                        data-url="{{ route('employee.hr.policy.data') }}"
                        data-view="{{ route('employee.hr.policy.view', ['id' => 'POLICY_ID']) }}"
                        data-download="{{ route('employee.hr.policy.download', ['id' => 'POLICY_ID']) }}">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Policy Title</th>
                                <th>Category</th>
                                <th>Employees</th>
                                <th>Created At</th>
                                <th>Document</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="policyModal" class="modal fade" tabindex="-1" data-bs-focus="false" aria-labelledby="policyHeading">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content" id="policyForm" action="{{ route('employee.hr.policy.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h4 id="policyHeading" class="text-white mb-0"><i class="ti ti-file-plus me-2"></i>Create Policy</h4>
                    <button class="policy-close" data-bs-dismiss="modal" type="button" aria-label="Close"><i
                            class="ti ti-x"></i></button>
                </div>
                <div class="modal-body">
                    <div role="alert" class="alert alert-danger d-none"></div>
                    @if ($categories->isEmpty())
                        <div class="alert alert-warning">Add an active <a class="alert-link"
                                href="{{ route('employee.hr.policy.categories') }}">policy category</a> first.</div>
                    @endif
                    @if ($employees->isEmpty())
                        <div class="alert alert-warning">No employees found for this company.</div>
                    @endif

                    <div class="row g-3">

                        {{-- Policy Title --}}
                        <div class="col-12">
                            <label class="form-label" for="policyTitle">
                                Policy Title <span class="text-danger">*</span>
                            </label>
                            <input class="form-control" id="policyTitle" name="title" maxlength="180" required
                                placeholder="Enter policy title">
                        </div>

                        {{-- Policy Category --}}
                        <div class="col-12">
                            <label class="form-label" for="policyCategory">
                                Select Category <span class="text-danger">*</span>
                            </label>
                            <select id="policyCategory" name="category_id" class="form-select select2"
                                data-placeholder="Select category" required>
                                <option value=""></option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Policy Document --}}
                        <div class="col-12">
                            <label class="form-label" for="policyDocument">
                                Policy Document <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control" id="policyDocument" name="document" required
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                            <small class="text-muted">
                                PDF, DOC, DOCX, JPG, JPEG, PNG or WebP · Maximum 10 MB
                            </small>
                        </div>

                        {{-- Select Employees --}}
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0" for="policyEmployees">
                                    Select Employees <span class="text-danger">*</span>
                                </label>

                                <div class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input" id="selectAllEmployees">
                                    <label class="form-check-label" for="selectAllEmployees">
                                        Select All
                                    </label>
                                </div>
                            </div>

                            <select id="policyEmployees" class="form-select select2" name="employees[]"
                                data-placeholder="Search and select employees" multiple required>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->name }} · #{{ $employee->id }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="policy-count">
                                <i class="ti ti-users me-2"></i>
                                <span id="employeeCount" aria-live="polite">0 selected</span>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-danger" @disabled($categories->isEmpty() || $employees->isEmpty())><i
                                class="ti ti-file-plus me-1"></i>Save Policy</button>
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

    <script>
        $(function() {
            $('#selectAllEmployees').on('change', function() {
                const allSelected = $(this).is(':checked');

                const employees = $('#policyEmployees option').map(function() {
                    return this.value;
                }).get();

                $('#policyEmployees')
                    .val(allSelected ? employees : [])
                    .trigger('change');
            });
        });
    </script>
@endpush
