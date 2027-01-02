@extends('employee.layouts.app')
@section('title', $salary ? 'Salary Slip Maker' : 'Create Document')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/plugins/quill/quill.snow.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/hr-documents.css') }}?v={{ filemtime(public_path('assets/css/hr-documents.css')) }}">
@endpush
@section('content')
@php
    $heading = $salary ? 'Salary Slip Maker' : 'Create Document';
    $fields = ['employee'=>'Employee name','code'=>'Employee ID','designation'=>'Designation','department'=>'Department','joined'=>'Joining date','branch'=>'Branch'];
    if ($salary) $fields += ['days'=>'Paid days','lop'=>'Unpaid days','bank'=>'Bank','account'=>'Account (masked)','uan'=>'UAN','pan'=>'PAN','payment'=>'Payment mode','ref'=>'Payment reference'];
@endphp
<div class="page-wrapper bg-light-blue">
<div class="content" id="hrDocs" data-kind="{{ $salary ? 'salary' : 'letter' }}" data-url="{{ route('employee.hr.documents.index') }}" data-salary="{{ route('employee.hr.documents.salary') }}">
    <div class="page-header flex-wrap gap-2 mb-3">
        <div class="page-title"><div class="section-title">{{ $heading }}</div></div>
        <div class="hd-actions">
            <button class="btn btn-outline-secondary" id="hdNew"><i class="ti ti-plus"></i> New</button>
            <a class="btn btn-outline-secondary" href="{{ route('employee.hr.documents.'.($salary ? 'salary' : 'index')) }}"><i class="ti ti-arrow-left"></i> Back to list</a>
            <button class="btn btn-secondary" id="hdPrint"><i class="ti ti-printer"></i> Print / PDF</button>
            <button class="btn btn-primary" id="hdSave"><i class="ti ti-device-floppy"></i> Save</button>
        </div>
    </div>
    <div id="hdAlert" role="status" hidden></div>
    <div class="hd-work">
        <section class="hd-panel">
            <header><strong><i class="ti ti-edit"></i> {{ $salary ? 'Slip editor' : 'Document editor' }}</strong><span id="hdState">New draft</span></header>
            @unless($salary)
                <div class="hd-setup">
                    <div>
                        <label for="hdCategory" class="form-label">Document Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="hdCategory" required>
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('employee.hr.documents.categories') }}"><i class="ti ti-settings"></i> Manage categories</a>
                    </div>
                    <div>
                        <label class="form-label" for="hdPreset">Starting format</label>
                        <select class="form-select" id="hdPreset">
                            <option>Employment certificate</option><option>Experience letter</option>
                            <option>Office notice</option><option>Blank letter</option>
                            <option>Letter Head</option><option>Offer Letter</option><option>Onboard Letter</option>
                        </select>
                    </div>
                </div>
            @endunless
            <div class="hd-tabs">
                <button data-tab="blocks" class="chosen">Blocks</button>
                <button data-tab="details">Details</button>
                @if($salary)<button data-tab="pay">Pay items</button>@endif
                <button data-tab="body">{{ $salary ? 'Notes' : 'Content' }}</button>
                <button data-tab="design">Design</button>
            </div>
            <div id="hdRemoved" hidden aria-live="polite"></div>
            <form id="hdForm" autocomplete="off">
                @csrf
                <div data-pane="blocks" id="tbControls">
                    <div class="tb-bar">
                        <select id="tbLayout" class="form-select" aria-label="Starting layout">
                            <option value="">Choose layout…</option><option value="classic">Classic</option>
                            <option value="modern">Modern</option><option value="blank">Blank page</option>
                        </select>
                        <button type="button" id="tbUndo" title="Undo layout change" aria-label="Undo"><i class="ti ti-arrow-back-up"></i></button>
                        <button type="button" id="tbRedo" title="Redo layout change" aria-label="Redo"><i class="ti ti-arrow-forward-up"></i></button>
                    </div>
                    <div id="tbInspector" hidden></div>
                    <p class="tb-hint">Drag a block onto the page or tap to insert. Double-click text to edit it.</p>
                    <div id="tbPalette"></div>
                    <details id="tbLayers"><summary>Layers</summary><div></div></details>
                </div>
                <div data-pane="details" hidden>
                    <div class="hd-grid">
                        <label class="hd-wide">Employee {{ $salary ? '*' : '' }}
                            <select class="form-select select2" id="hdEmployee" data-placeholder="Select employee">
                                <option value="">Select employee</option>
                                @foreach($employees as $e)<option value="{{ $e->id }}">{{ $e->name }} · {{ $e->id }}</option>@endforeach
                            </select>
                        </label>
                        @if($salary)
                        <label>Pay period<input type="month" class="form-control" id="hdPeriod" value="{{ today()->format('Y-m') }}"></label>
                        @endif
                        <label>{{ $salary ? 'Payment date' : 'Issue date' }}<input type="date" data-field="date" class="form-control" value="{{ today()->toDateString() }}"></label>
                    </div>
                    <h6>Employee details</h6>
                    <div class="hd-grid">
                        @foreach($fields as $key=>$caption)
                        <label>{{ $caption }}<input data-field="{{ $key }}" class="form-control" maxlength="100" placeholder="{{ $caption }}" @if(in_array($key,['days','lop'])) type="number" min="0" max="31" step="0.01" @endif></label>
                        @endforeach
                    </div>
                    <div class="hd-lines" id="extra"></div>
                    <button type="button" class="hd-add" data-add="extra">+ Add custom field</button>
                </div>
                @if($salary)
                <div data-pane="pay" hidden>
                    <div class="hd-import"><span id="hdSource">Select an employee to check finalized salary records.</span>
                        <button type="button" id="hdImport" class="btn btn-sm btn-outline-secondary" disabled>Import pay</button>
                    </div>
                    @foreach(['earnings'=>'Earnings','deductions'=>'Deductions'] as $key=>$caption)
                        <h6>{{ $caption }} <span id="sum-{{ $key }}"></span></h6>
                        <div id="{{ $key }}" class="hd-lines"></div>
                        <button type="button" class="hd-add" data-add="{{ $key }}">+ Add {{ $key === 'earnings' ? 'earning' : 'deduction' }}</button>
                    @endforeach
                </div>
                @endif
                <div data-pane="body" hidden>
                    <div class="hd-actions mb-3">
                        <select id="hdMerge" class="form-select">
                            @foreach(['company'=>'Company','date'=>'Date']+$fields+($salary ? ['period'=>'Pay period','net'=>'Net pay'] : []) as $key=>$caption)
                            <option value="{{ $key }}">{{ $caption }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-secondary btn-sm" id="hdInsert">Insert field</button>
                    </div>
                    <div id="hdEditor"></div>
                    <small>Inserted fields update automatically in the preview. Use Ctrl+Z to undo.</small>
                </div>
                <div data-pane="design" hidden>
                    <div class="hd-grid">
                        <div class="hd-wide">
                            <label>Company logo<input type="file" accept="image/jpeg,image/png,image/webp" class="form-control" id="hdLogo"></label>
                            <button class="hd-add" type="button" id="hdRemoveLogo">Remove logo</button>
                        </div>
                        <label class="hd-wide">Document heading<input class="form-control" data-field="heading" maxlength="160" value="{{ $salary ? 'Salary Slip' : 'Letter Head' }}"></label>
                        <label class="hd-wide">Company name<input class="form-control" data-field="company" maxlength="160" value="{{ $company?->companyName }}"></label>
                        <label class="hd-wide">Address<textarea rows="2" class="form-control" data-field="address" maxlength="500">{{ $company?->companyAddress }}</textarea></label>
                        <label>Accent color<input type="color" class="form-control" data-style="accent" value="#003399"></label>
                        <label>Font family<select class="form-select" data-style="font">
                            @foreach(\App\Http\Controllers\Employee\Hr\DocumentController::FONTS as $family)
                                <option>{{ $family }}</option>
                            @endforeach
                        </select></label>
                        <label>Font size<select class="form-select" data-style="size">@foreach([11,12,13,14,15,16] as $size)<option value="{{ $size }}" @selected($size===13)>{{ $size }} px</option>@endforeach</select></label>
                        <label>Header<select class="form-select" data-style="header"><option>Classic</option><option>Centered</option><option>Minimal</option></select></label>
                        @if($salary)
                        <label>Amount in words<select class="form-select" data-style="words"><option>Show</option><option>Hide</option></select></label>
                        @endif
                        <label class="hd-wide">Signature label<input class="form-control" data-field="signer" value="Authorized signatory" maxlength="120"></label>
                        <label class="hd-wide">Footer<input class="form-control" data-field="footer" value="Private and confidential" maxlength="200"></label>
                    </div>
                    <small>Leave a field blank to hide it in the preview.</small>
                </div>
            </form>
            <div class="hd-tools">
                <button class="btn btn-outline-secondary btn-sm" id="hdTemplate">Save as template</button>
                <button class="btn btn-sm btn-secondary" id="hdCopy">Save a copy</button>
            </div>
        </section>
        <section class="hd-panel hd-output">
            <header><strong><i class="ti ti-file-description"></i> A4 canvas</strong>
                <button id="tbPreview" type="button" aria-pressed="false">Preview</button></header>
            <div id="hdCanvas">
                <article id="hdPaper"></article>
                <div hidden id="tbParts">
                    <div id="hdTop"></div>
                    <div id="hdInfo"></div>
                    <div id="hdPay"></div>
                    <div id="hdText"></div>
                    <div id="hdSign"></div>
                    <div id="hdFoot"></div>
                </div>
            </div>
        </section>
    </div>

</div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/hr-template-builder.js') }}?v={{ filemtime(public_path('assets/js/hr-template-builder.js')) }}"></script>
<script src="{{ asset('assets/js/hr-documents.js') }}?v={{ filemtime(public_path('assets/js/hr-documents.js')) }}"></script>
@endpush