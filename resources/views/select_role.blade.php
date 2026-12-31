<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AUTOBOOK - Automobile Solution</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v={{ filemtime(public_path('assets/css/login.css')) }}">
</head>
<body class="role-screen">
<header>
    <img src="{{ asset('assets/img/logo-main.png') }}" alt="AutoBook">
    <div class="clock">
        <div class="watch" aria-hidden="true">
            <svg viewBox="-50 -50 100 100" fill="white">
                <circle r="48" fill="none" stroke="#031945" stroke-width="4"/>
                <circle r="45" fill="none" stroke="#c5dcff" stroke-width="3" stroke-dasharray=".35 4.65" pathLength="300"/>
                @for($tick = 0; $tick < 12; $tick++)
                    <path d="M0 -46V-39" stroke="{{ $tick === 0 ? '#ff4656' : '#fff' }}" stroke-width="3" transform="rotate({{ $tick * 30 }})"/>
                @endfor
                <g text-anchor="middle" font-size="13" font-weight="700">
                    <text y="-25">12</text><text x="31" y="5">3</text>
                    <text y="36">6</text><text x="-31" y="5">9</text>
                </g>
                <g stroke-linecap="round" stroke="white">
                    <path id="hourHand" d="M0 3V-21" stroke-width="5"/>
                    <path id="minuteHand" d="M0 4V-35" stroke-width="3"/>
                    <path id="secondHand" d="M0 10V-41" stroke="#ff364c" stroke-width="2"/>
                </g>
                <circle r="4" fill="#ff3048" stroke="white"/>
            </svg>
        </div>
        <div><div id="currentDate"></div><div id="currentTime"></div></div>
    </div>
    <details class="profile">
        <summary aria-label="Profile menu"><img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt=""></summary>
        <nav aria-label="Profile">
            <div class="profile-user">
                <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="">
                <div>{{ isset($branchPanel) ? session('branchName', $panelLabel) : session('companyName','Company') }}<small>{{ $panelLabel ?? 'Super Admin' }}</small></div>
            </div>
            @isset($branchPanel)
            <a href="{{ route($branchPanel.'.profile.index') }}" data-needs-role><i class="ti ti-user-circle"></i>My Profile</a>
            @else
            <a href="{{ route('profile.index') }}" data-needs-role><i class="ti ti-user-circle"></i>My Profile</a>
            <a href="{{ route('edit-company') }}"><i class="ti ti-file-text"></i>Edit Company</a>
            <a href="{{ route('sales-register') }}" data-needs-role><i class="ti ti-file-text"></i>Reports</a>
            <a href="{{ route('settings.index') }}" data-needs-role><i class="ti ti-settings-2"></i>Settings</a>
            @endisset
            <a href="{{ route('signin.form') }}"><i class="ti ti-login"></i>Login Page</a>
            <a href="{{ route(($branchPanel ?? '') === 'branch' ? 'branch.logout' : 'logout') }}"><i class="ti ti-logout"></i>Logout</a>
        </nav>
    </details>
</header>
@php($art = \App\LoginPage::settings())
<main>
    <div class="hero">
        <div class="identity"><i class="ti ti-user-shield"></i> Welcome, {{ $panelLabel ?? 'Super Admin' }}</div>
        <h1>Choose your role</h1>
        <p>Select a role to open your dashboard.</p>
        <img src="{{ \App\LoginPage::url($art,'role_banner') }}" alt="">
    </div>
    <div id="role-request" role="status" hidden></div>
    <div class="roles">
        @foreach([
            ['admin','Admin','Master control','user-shield'],
            ['sales','Sales','Revenue & CRM','chart-line'],
            ['service','Service','Maintenance & repair','tools'],
            ['spare','Spare','Inventory & logistics','package'],
            ['account','Account','Ledger & analytics','coin']
        ] as [$role,$label,$description,$icon])
            <button type="button" class="role-master-card" data-role="{{ $role }}">
                <span class="photo"><img src="{{ \App\LoginPage::url($art,'role_'.$role) }}" alt=""></span>
                <span class="role-info">
                    <i class="symbol ti ti-{{ $icon }}" aria-hidden="true"></i>
                    <span><strong>{{ $label }}</strong><small>{{ $description }}</small></span>
                    <i class="arrow ti ti-arrow-up-right" aria-hidden="true"></i>
                </span>
            </button>
        @endforeach
    </div>
</main>
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script>
    const profile = document.querySelector('.profile');
    const notice = document.getElementById('role-request');
    let destination = null;
    document.addEventListener('click', event => {
        if (!profile.contains(event.target)) profile.open = false;
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && profile.open) {
            profile.open = false;
            profile.querySelector('summary').focus();
        }
    });
    profile.querySelectorAll('[data-needs-role]').forEach(link => {
        link.addEventListener('click', event => {
            if (@json((isset($branchPanel) || session('app_mode') === 'sales') && session()->has('role'))) return;
            event.preventDefault();
            profile.open = false;
            notice.hidden = false;
            if (@json(!isset($branchPanel) && session('app_mode') !== 'sales')) {
                notice.textContent = 'Switch to Sales mode to open ' + link.textContent + '.';
                return;
            }
            destination = link.href;
            notice.textContent = 'Select your role to open ' + link.textContent + '. ';
            const cancel = document.createElement('a');
            cancel.href = '#';
            cancel.textContent = 'Cancel';
            cancel.onclick = e => {
                e.preventDefault();
                destination = null;
                notice.hidden = true;
            };
            notice.append(cancel);
        });
    });
    // Live date & time
    function updateDateTime() {
        const now = new Date();
        const minutes = now.getMinutes() + now.getSeconds() / 60;
        document.getElementById('hourHand').setAttribute('transform', 'rotate(' + (now.getHours() % 12 * 30 + minutes / 2) + ')');
        document.getElementById('minuteHand').setAttribute('transform', 'rotate(' + minutes * 6 + ')');
        document.getElementById('secondHand').setAttribute('transform', 'rotate(' + now.getSeconds() * 6 + ')');
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        const dateSpan = document.getElementById('currentDate');
        const timeSpan = document.getElementById('currentTime');
        if (dateSpan) dateSpan.innerText = now.toLocaleDateString(undefined, innerWidth <= 720
            ? { day:'numeric', month:'short', year:'numeric' } : dateOptions);
        if (timeSpan) timeSpan.innerText = now.toLocaleTimeString(undefined, timeOptions);
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    $(document).ready(function () {
        // Role selection (AJAX)
        $('.role-master-card').click(function (e) {
            e.preventDefault();
            const role = $(this).data('role');
            if (!role) return;

            const $card = $(this);
            $card.attr('aria-busy', 'true');

            let token = $('meta[name="csrf-token"]').attr('content');
            if (!token) {
                console.warn("CSRF token missing, fallback used.");
                token = '{{ csrf_token() }}';
            }

            $.ajax({
                url: "{{ route(isset($branchPanel) ? $branchPanel.'.set-role' : 'set.role') }}",
                type: "POST",
                data: { role: role, _token: token },
                success: function (response) {
                    if (response && response.status) {
                        window.location.href = destination || response.redirect;
                    } else {
                        alert('Please select your role again.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Role selection error:", error);
                    if (xhr.status === 419) {
                        alert("Session expired. Please refresh the page.");
                    } else { alert('Could not select role. Please try again.');
                    }
                },
                complete: function () {
                    $card.removeAttr('aria-busy');
                }
            });
        });
    });
</script>
</body>
</html>
