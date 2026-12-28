@if($page['animation'] === 'car')
    <svg class="year-drive" viewBox="0 0 250 61" aria-hidden="true">
        <path d="M12 56H238" stroke="#cedbf4" stroke-width="2" stroke-dasharray="6 4"/>
        <text x="125" y="19" text-anchor="middle" font-size="17" font-weight="800" fill="#003399">{{ $page["start_year"] }} <tspan fill="#e30715">→ {{ $page["end_year"] }}</tspan></text>
        <image class="car" href="{{ \App\LoginPage::url($page,'car') }}" y="27" width="84" height="28" transform="translate(83 0)"/>
        <g stroke-width="2" stroke-linecap="round">
            <path class="spark" stroke="#e30715" d="M49 4v5m0 10v5M39 14h5m10 0h5M42 7l3 3m8 8 3 3m0-14-3 3m-8 8-3 3"/>
            <path class="spark" stroke="#003399" d="M201 4v5m0 10v5m-10-10h5m10 0h5M194 7l3 3m8 8 3 3m0-14-3 3m-8 8-3 3"/>
        </g>
    </svg>
@elseif($page['animation'] === 'gif' && isset($page['images']['gif']))
    <img class="login-gif d-block mx-auto mw-100 mb-2" src="{{ \App\LoginPage::url($page,'gif') }}" alt="">
@endif
<img class="login-logo-art d-block mx-auto mw-100" src="{{ \App\LoginPage::url($page,'logo') }}" alt="{{ $page['brand'] }}">
