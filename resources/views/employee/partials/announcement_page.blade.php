@extends('employee.layouts.app')
@section('title', $heading)
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hr-announcements.css') }}?v={{ filemtime(public_path('assets/css/hr-announcements.css')) }}">
@endpush
@section('content')
@php
    $category = $mode === 'category';
    $manage = $mode !== 'inbox';
    $base = $manage ? 'employee.hr.announcements.' : 'employee.announcements.';
    $fields = $category ? ['ID','Category Name','Status','Created At','Action'] :
        ['ID','Title','Category','Message','Media', ...($manage ? ['Employees'] : []),'Pull Date','Created At','Action'];
@endphp
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header flex-wrap gap-2">
            <div class="page-title"><div class="section-title">{{ $heading }}</div></div>
            @if($manage)
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary" href="{{ route($base.($category ? 'index' : 'category')) }}">
                    {{ $category ? 'Announcements' : 'Categories' }}
                </a>
                <button class="btn btn-primary" id="annAdd"><i class="ti ti-plus me-1"></i>{{ $category ? 'Add Category' : 'Create Announcement' }}</button>
            </div>
            @endif
        </div>
        <div id="annNotice" class="alert d-none" role="status"></div>
        <div class="card">
            <div class="card-header"><h5 class="text-white mb-0"><i class="ti ti-speakerphone me-2"></i>{{ $category ? 'Announcement Categories' : ($manage ? 'Saved Announcements' : 'My Announcements') }}</h5></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle w-100" id="annTable" data-mode="{{ $mode }}"
                    data-url="{{ route($base.($category ? 'category.data' : 'data')) }}"
                    data-media="{{ route($base.'media', ['id'=>'FILE_ID']) }}">
                    <thead class="thead-light"><tr>@foreach($fields as $field)<th>{{ $field }}</th>@endforeach</tr></thead>
                </table>
            </div>
        </div>
    </div>
</div>
@if($manage)
<div class="modal fade ann-modal" id="annEditor" tabindex="-1" aria-labelledby="annHeading" data-bs-focus="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable {{ $category ? '' : 'modal-lg' }}">
        <form class="modal-content" id="annForm" action="{{ route($base.($category ? 'category.save' : 'save')) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h4 id="annHeading" class="text-white mb-0">{{ $heading }}</h4>
                <button type="button" class="ann-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" role="alert"></div>
                <div class="row g-3">
                @if($category)
                    <div class="col-12">
                        <label class="form-label" for="annName">Category Name *</label>
                        <input class="form-control" id="annName" name="name" required maxlength="100" placeholder="Enter category name">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="annActive">Status *</label>
                        <select class="form-select select2" name="active" id="annActive"><option value="1">Active</option><option value="0">Inactive</option></select>
                    </div>
                @else
                    @if(!$categories->contains('active',1))
                        <div class="col-12"><a href="{{ route($base.'category') }}">Add an active category to create announcements.</a></div>
                    @endif
                    <div class="col-md-5">
                        <label class="form-label" for="annCategory">Select Category *</label>
                        <select name="category_id" id="annCategory" class="form-select select2" required>
                            <option value="">Select category</option>
                            @foreach($categories as $c)
                            <option value="{{ $c->id }}" data-active="{{ $c->active }}" @disabled(!$c->active)>{{ $c->name }}{{ $c->active ? '' : ' (inactive)' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="annTitle">Announcement Title *</label>
                        <input class="form-control" id="annTitle" name="title" required maxlength="180" placeholder="Enter announcement title">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="annMessage">Add Message *</label>
                        <textarea class="form-control" id="annMessage" name="message" required rows="4" maxlength="10000" placeholder="Write your message"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="annFiles">Add Media</label>
                        <input class="form-control" type="file" id="annFiles" name="media[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.mp4">
                        <small>JPG, PNG, WebP, PDF or MP4 · 10 files max · 10 MB each · 35 MB per upload</small>
                        <div id="annExisting"></div><div id="annPreview" class="d-flex flex-wrap gap-2"></div>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="annDate">Pull Date *</label>
                        <input type="date" id="annDate" class="form-control" name="publish_date" value="{{ today()->toDateString() }}" required>
                        <small>Visible to employees from this date.</small>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="annPeople">Select Employees *</label>
                        <details id="annPicker">
                            <summary class="form-select" id="annPeople">Choose employees</summary>
                            <div class="border rounded p-2">
                                <input type="search" id="annSearch" class="form-control mb-2" placeholder="Search by name or ID" aria-label="Search employees">
                                <label><input id="annAll" type="checkbox" class="form-check-input me-1"> <strong>Select All</strong></label>
                                <div id="annOptions">
                                    @forelse($employees as $person)
                                        <label><input type="checkbox" class="form-check-input me-1" name="employees[]" value="{{ $person->id }}"> {{ $person->name }} · {{ $person->id }}</label>
                                    @empty
                                        No employees available
                                    @endforelse
                                </div>
                            </div>
                        </details>
                        <div id="annCount" aria-live="polite"></div>
                    </div>
                @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger"><i class="ti ti-device-floppy me-1"></i>Save</button>
            </div>
        </form>
    </div>
</div>
@endif
<div class="modal fade ann-modal" id="annRead" tabindex="-1" aria-labelledby="annSubject">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header"><h4 class="text-white mb-0" id="annSubject"></h4>
                <button type="button" class="ann-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/hr-announcements.js') }}?v={{ filemtime(public_path('assets/js/hr-announcements.js')) }}"></script>
@endpush