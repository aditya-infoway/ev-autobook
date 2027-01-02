@extends('employee.layouts.app')
@section('title', $salary ? 'Salary Slip Maker' : 'Create Document')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hr-documents.css') }}?v={{ filemtime(public_path('assets/css/hr-documents.css')) }}">
@endpush
@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content" id="hrDocs" data-kind="{{ $salary ? 'salary' : 'letter' }}"
         data-url="{{ route('employee.hr.documents.index') }}"
         data-editor="{{ route('employee.hr.documents.'.($salary ? 'salary' : 'index').'.create') }}">
        @csrf
        <div class="page-header flex-wrap gap-2 mb-3">
            <div class="page-title"><div class="section-title">{{ $salary ? 'Salary Slip Maker' : 'Create Document' }}</div></div>
            <a href="{{ route('employee.hr.documents.'.($salary ? 'salary' : 'index').'.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i>{{ $salary ? 'Create Salary Slip' : 'Create Document' }}
            </a>
        </div>
        <div id="hdAlert" role="status" hidden></div>
        <section class="hd-panel" id="hdArchive">
            <header><strong><i class="ti ti-folder"></i> {{ $salary ? 'Saved Salary Slips' : 'Saved Documents' }} &amp; Templates</strong></header>
            <div class="table-responsive p-3">
                <table id="hdTable" class="table table-bordered align-middle w-100">
                    <thead class="thead-light"><tr>
                        <th>ID</th><th>Title</th><th>{{ $salary ? 'Type' : 'Category / Type' }}</th>
                        <th>Employee</th><th>Period</th><th>Updated</th><th>Action</th>
                    </tr></thead>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
@push('scripts')
<script defer src="{{ asset('assets/plugins/hr-pdf/html2canvas.min.js') }}"></script>
<script defer src="{{ asset('assets/plugins/hr-pdf/jspdf.umd.min.js') }}"></script>
<script defer src="{{ asset('assets/js/hr-document-library.js') }}?v={{ filemtime(public_path('assets/js/hr-document-library.js')) }}"></script>
@endpush
