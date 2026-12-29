<link rel="stylesheet" href="{{ asset('assets/css/happy-customers.css') }}?v={{ filemtime(public_path('assets/css/happy-customers.css')) }}">
@php
    $postGroups = [
        ['hc','happy-customers','Happy Customers','Family','Customer name','delivery-sample.png',
            ['Midnight Gold','Victory Lane','Blush Bouquet','Coastal Drive','The Polaroid','Royal Celebration','Sunset Miles','First Edition','Electric Blue']],
        ['ann','marriage-anniversary','Marriage Anniversary','Couple','Couple names','celebration-samples.png',
            ['Rose Garden','Emerald Vows','Champagne Letters']],
        ['bday','birthday','Birthday Wishes','Birthday','Birthday name','celebration-samples.png',
            ['Lilac Party','Disco Nights','Birthday Pop']],
        ['ny','new-year-2027','Happy New Year 2027',null,null,null,
            ['gold'=>'Golden Midnight','neon'=>'Neon Drive','pastel'=>'Cloud Nine']],
    ];
@endphp
<nav class="hc-nav" aria-label="Post categories">
    @foreach($postGroups as $group)
        <a href="#{{ $group[1] }}">{{ $group[2] }}</a>
    @endforeach
</nav>
@foreach($postGroups as [$prefix,$sectionId,$sectionName,$photoType,$nameLabel,$sampleImage,$themes])
<section class="hc" data-group="{{ $prefix }}" id="{{ $sectionId }}" aria-labelledby="{{ $prefix }}-title"
    data-company="{{ $company->companyName ?? session('companyName') }}"
    data-city="{{ $company->city ?? '' }}" data-phone="{{ ($company->mobileNo ?? '') ?: ($company->phoneNo ?? '') }}"
    data-logo="{{ !empty($company->logoImages) ? asset('company_logo/'.basename($company->logoImages)) : '' }}"
    data-sample="{{ asset('assets/img/'.$sampleImage) }}">
    <div class="hc-heading">
        <div>
            <h3 class="abm-section-title" id="{{ $prefix }}-title">{{ $sectionName }}</h3>
            @if($prefix === 'ny')
                <p>Ready to share with your company branding. Download a 1080 × 1350 PNG.</p>
            @else
            <p>One photo, {{ count($themes) }} designs. Download your favourite as a 1080 × 1350 PNG.</p>
            @endif
        </div>
        @if($photoType)
        <div class="hc-picker">
            <label for="{{ $prefix }}-file">Upload {{ $photoType }} Photo</label>
            <input type="file" id="{{ $prefix }}-file" accept="image/jpeg,image/png,image/webp">
        </div>
        @endif
    </div>
    @if($photoType)
    <div class="hc-tools">
        <label>{{ $nameLabel }} (optional)<input type="text" maxlength="54" id="{{ $prefix }}-name" placeholder="Enter a name" autocomplete="off"></label>
        <label>Photo size<select id="{{ $prefix }}-fit"><option value="fill">Fill frame</option><option value="fit">Show full photo</option></select></label>
        <label>Position<input id="{{ $prefix }}-position" type="range" min="0" max="100" value="50"></label>
        <button type="button" id="{{ $prefix }}-reset">Reset</button>
    </div>
    <p role="status" id="{{ $prefix }}-status">Sample preview · Choose a photo to enable downloads.</p>
    @else
        <p role="status" id="ny-status"></p>
    @endif
    <div class="hc-grid">
        @foreach($themes as $key => $theme)
            <article>
                @if($photoType)
                <label for="{{ $prefix }}-file" class="hc-photo" title="Click to upload your photo">
                    <canvas width="540" height="675" aria-label="{{ $theme }} {{ $sectionName }} post"></canvas>
                </label>
                @else
                <canvas width="540" height="675" data-art="{{ asset('assets/img/ny2027-'.$key.'.png') }}" aria-label="{{ $theme }} {{ $sectionName }} post"></canvas>
                @endif
                <div class="hc-actions">
                    <strong>{{ $theme }}</strong>
                    @if($photoType)
                    <button type="button" class="hc-upload"><i class="ti ti-camera"></i> Upload {{ $photoType }} Photo</button>
                    @endif
                    <button type="button" class="hc-download" disabled aria-label="Download {{ $theme }} PNG"><i class="ti ti-download"></i> {{ $photoType ? 'PNG' : 'Download PNG' }}</button>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endforeach
<script defer src="{{ asset('assets/js/happy-customers.js') }}?v={{ filemtime(public_path('assets/js/happy-customers.js')) }}"></script>
