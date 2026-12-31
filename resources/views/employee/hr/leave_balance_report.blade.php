@extends('employee.layouts.app')
@section('title', 'Leave Balance Report')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/leave-balance.css') }}?v={{ filemtime(public_path('assets/css/leave-balance.css')) }}">
@endpush

@section('content')
<div class="page-wrapper bg-light-blue">
    <main class="content lb-report">
        <header class="lb-banner">
            <div>
                <span class="lb-kicker">HRMS &nbsp; / &nbsp; LEAVE</span>
                <h1>Leave Balance Report</h1>
            </div>
            <button type="button" class="btn lb-year" id="lb-range" aria-expanded="false" aria-label="Choose report dates"
                data-min="{{ $min }}" data-max="{{ $max }}">
                <i class="ti ti-calendar"></i>
                <span>{{ \Carbon\Carbon::parse($from)->format('d M Y') }} – {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</span>
                <i class="ti ti-chevron-down"></i>
            </button>
        </header>
        <section class="card lb-sheet" aria-label="Employee leave balances">
            <form class="lb-filters card-body" id="lb-filters" method="get" action="{{ route('employee.hr.leave-balance.index') }}">
                <input type="hidden" name="from" value="{{ $from }}">
                <input type="hidden" name="to" value="{{ $to }}">
                <div class="lb-query"><label class="form-label" for="lb-q">Employee</label>
                    <input class="form-control" id="lb-q" type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Name or role">
                </div>
                <div>
                    <label class="form-label" for="lb-branch">Branch</label>
                    <select class="form-select select2" id="lb-branch" name="branch" data-placeholder="All branches" data-allow-clear="true">
                        <option value="">All branches</option>
                        @foreach($branches as $id => $name)
                            <option value="{{ $id ?: 0 }}" @selected((string)($filters['branch'] ?? '') === (string)($id ?: 0))>{{ $name ?: 'Head office / Unassigned' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="lb-role">Role</label>
                    <select class="form-select select2" id="lb-role" name="role" data-placeholder="All roles" data-allow-clear="true">
                        <option value="">All roles</option>
                        @foreach($roles as $id => $name)
                            <option value="{{ $id }}" @selected(($filters['role'] ?? '') == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="lb-type">Leave type</label>
                    <select class="form-select select2" id="lb-type" name="type" data-placeholder="All leave types" data-allow-clear="true">
                        <option value="">All leave types</option>
                        @foreach($allTypes as $type)
                            <option value="{{ $type->id }}" @selected(($filters['type'] ?? '') == $type->id)>{{ $type->leaveName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="lb-activity">Applications</label>
                    <select class="form-select select2" id="lb-activity" name="activity" data-placeholder="All employees" data-allow-clear="true">
                        <option value="">All employees</option>
                        @foreach(['Approved'=>'Has approved', 'Pending'=>'Has pending', 'None'=>'No approved or pending'] as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['activity'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lb-actions">
                    <button class="btn btn-danger" type="submit"><i class="ti ti-adjustments-horizontal"></i> Apply</button>
                    <a class="btn btn-secondary" id="lb-reset" href="{{ route('employee.hr.leave-balance.index') }}"><i class="ti ti-refresh"></i> Reset</a>
                </div>
            </form>
            <div id="lb-error" class="alert alert-danger m-3" role="alert" hidden></div>
            <div id="lb-results" aria-live="polite" aria-busy="false">
                @include('employee.hr.leave_balance_results')
            </div>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/leave-balance.js') }}?v={{ filemtime(public_path('assets/js/leave-balance.js')) }}"></script>
@endpush
