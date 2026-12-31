@extends('employee.layouts.app')
@section('title', 'Policy')
@section('content')
<div class="page-wrapper bg-light-blue {{ $policyOnly ? 'ms-0' : '' }}">
    <div class="content">
        <div class="page-header">
            <div class="page-title"><div class="section-title mb-2">Policy</div></div>
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="ti ti-files text-white fs-20"></i>
                <h5 class="text-white mb-0">Policies assigned to me</h5>
            </div>
            <div class="card-body table-responsive">
                <table id="assignedPolicies" class="table table-bordered align-middle w-100">
                    <thead class="thead-light"><tr>
                        <th>Policy Title</th><th>Category</th><th>Created At</th><th>Document</th><th>Actions</th>
                    </tr></thead>
                    <tbody>
                    @foreach($policies as $policy)
                        <tr>
                            <td class="fw-semibold text-wrap">{{ $policy->title }}</td>
                            <td class="text-wrap">{{ $policy->category }}</td>
                            <td data-order="{{ $policy->created_at }}">{{ \Carbon\Carbon::parse($policy->created_at)->format('d M Y, h:i A') }}</td>
                            <td><i class="ti ti-file-text me-1"></i>{{ strtoupper(pathinfo($policy->path, PATHINFO_EXTENSION)) }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" title="View" aria-label="View {{ $policy->title }}" target="_blank" rel="noopener" href="{{ route('employee.policies.view', $policy->id) }}"><i class="ti ti-eye fs-16" aria-hidden="true"></i></a>
                                    <a class="btn btn-sm btn-secondary" title="Download" aria-label="Download {{ $policy->title }}" href="{{ route('employee.policies.download', $policy->id) }}"><i class="ti ti-download fs-16" aria-hidden="true"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $('#assignedPolicies').DataTable({
        order: [[2, 'desc']],
        columnDefs: [{targets: 4, searchable: false, orderable: false}],
        language: {emptyTable: 'No policies assigned to you yet.', searchPlaceholder: 'Search policies'}
    });
</script>
@endpush
