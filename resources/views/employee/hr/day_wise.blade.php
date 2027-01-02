@extends('employee.layouts.app')
@section('title','Employee Day Wise Master')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hr-day.css') }}?v={{ filemtime(public_path('assets/css/hr-day.css')) }}">
@endpush
@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content" id="dayReport">
        <form class="day-filters" data-month="{{ array_key_last($months) }}" action="{{ route('employee.hr.day-wise') }}">
            <header class="day-banner">
                <i class="ti ti-calendar-stats" aria-hidden="true"></i>
                <div>
                    <h1>Employee Day Wise Master</h1>
                    <small class="day-range"><i class="ti ti-calendar"></i> <span>{{ $start->startOfMonth()->format('j M') }} – {{ $end->endOfMonth()->format('j M Y') }}</span></small>
                </div>
                <a id="dayExport" class="btn btn-outline-secondary {{ empty($reports) ? 'disabled' : '' }}"
                       @if($reports) href="{{ request()->fullUrlWithQuery(['export'=>1]) }}" @else aria-disabled="true" @endif>
                <i class="ti ti-file-spreadsheet me-1"></i> Export Excel
            </a>
            </header>
            @php
                $choices = [
                    'month'=>['Month',$months],
                    'branch'=>['Branch',$staff->mapWithKeys(fn($p)=>[$p->branch ?? 0=>$p->branchName ?? 'Main Branch'])->sort()],
                    'employee'=>['Employee',$staff->mapWithKeys(fn($p)=>[$p->id=>$p->name.' · '.$p->id])],
                    'role'=>['Role',$staff->whereNotNull('role')->pluck('roleName','role')->sort()],
                    'day'=>['Day filter',collect(['Full Day','Half Day','Absent','Incomplete','Checked In','Not Checked In','Late In','Early Out','Leave','Holiday','Week Off'])->mapWithKeys(fn($v)=>[$v=>$v])],
                ];
            @endphp
            <div class="day-controls">
            @foreach($choices as $name=>[$label,$options])
                <div class="filter-{{ $name }}">
                    <label class="day-label" for="day-{{ $name }}">{{ $label }}@if($name==='employee')<span class="text-danger"> *</span>@endif</label>
                    <select name="{{ $name }}" id="day-{{ $name }}" class="form-select select2">
                        @if($name!=='month')<option value="">{{ ['day'=>'All days','branch'=>'Choose Branch','employee'=>'Select Employee','role'=>'Roles'][$name] }}</option>@endif
                        @foreach($options as $id=>$value)
                            <option value="{{ $id }}" @selected((string)($name==='month'?$month:($filters[$name]??''))===(string)$id)>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
                <div class="day-actions">
                    <button class="btn btn-primary" type="submit"><i class="ti ti-search"></i> Search</button>
                    <button class="btn btn-outline-secondary" type="button" id="dayReset"><i class="ti ti-refresh"></i> Reset</button>
                </div>
            </div>
        </form>
        <div id="dayError" role="alert" class="alert alert-danger" hidden></div>
        <div id="dayResults" aria-live="polite">@include('employee.hr.day_rows')</div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/hr-day.js') }}?v={{ filemtime(public_path('assets/js/hr-day.js')) }}"></script>
@endpush
