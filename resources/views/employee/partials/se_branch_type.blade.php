@if(!empty($hasBranch))
<div class="{{ $col }}">
    <label class="form-label fw-bold">Account Of</label>
    <div class="d-flex flex-wrap gap-3">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $prefix }}_main" value="Main Branch" checked>
            <label class="form-check-label" for="{{ $prefix }}_main">{{ $usercompany->companyName ?? 'Main Branch' }}</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $prefix }}_branch" value="Branch">
            <label class="form-check-label" for="{{ $prefix }}_branch">{{ $branchData->branchName ?? 'Branch' }}</label>
        </div>
    </div>
</div>
@endif
