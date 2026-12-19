<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AUTOBOOK - Automobile Solution</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.31.0/dist/tabler-icons.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #f0f5fe 0%, #e9f0fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .account-content { width: 100%; max-width: 1400px; margin: 0 auto; }

        .premium-card-bg {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(2px);
            border-radius: 48px;
            box-shadow: 0 35px 68px rgba(0, 20, 50, 0.12), 0 8px 20px rgba(0, 0, 0, 0.05);
            padding: 2rem 2.2rem 2.8rem;
            transition: all 0.2s;
        }

        .brand-logo { text-align: center; margin-bottom: 1.5rem; }
        .brand-logo img {
            max-width: 220px;
            width: 70%;
            filter: drop-shadow(0 8px 18px rgba(0,51,153,0.12));
            transition: transform 0.2s;
        }
        .brand-logo img:hover { transform: scale(1.02); }

        /* Header */
        .dashboard-header-premium {
            background: linear-gradient(105deg, #002b7a 0%, #0a3f9e 100%);
            border-radius: 32px;
            padding: 1.2rem 2rem;
            margin-bottom: 2.8rem;
            box-shadow: 0 20px 35px -12px rgba(0,51,153,0.3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .welcome-text h2 {
            font-weight: 700;
            font-size: 1.9rem;
            letter-spacing: -0.3px;
            color: white;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .welcome-text h2 i {
            font-size: 2rem;
            background: rgba(255,255,255,0.2);
            padding: 8px;
            border-radius: 60px;
        }
        .datetime-panel {
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(6px);
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 500;
            text-align: center;
            min-width: 210px;
        }
        .date-display {
            font-size: 0.85rem;
            letter-spacing: 0.3px;
            color: #e0edff;
            margin-bottom: 4px;
            font-weight: 500;
            text-transform: capitalize;
        }
        .time-display {
            font-size: 1.35rem;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
            letter-spacing: 1px;
        }
        .time-display i { font-size: 1rem; margin-right: 5px; opacity: 0.9; }
        #currentTime { display: inline-block; }

        /* Rows: 3 cards per row, wraps on small screens */
        .role-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }
        .role-row + .role-row { margin-top: 2rem; }

        /* Cards */
        .role-master-card {
            flex: 1 1 280px;
            min-width: 0;
            background: #ffffff;
            border-radius: 40px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            cursor: pointer;
            box-shadow: 0 25px 45px -18px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(0, 51, 153, 0.1);
            position: relative;
            animation: cardGlow 0.5s ease-out forwards;
            opacity: 0;
        }
        .role-master-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 35px 55px -20px rgba(0, 51, 153, 0.35);
            border-color: rgba(0, 102, 255, 0.3);
        }
        .role-master-card:active {
            transform: scale(0.97);
            transition-duration: 0.08s;
        }
        .role-row:nth-of-type(1) .role-master-card:nth-child(1) { animation-delay: 0.05s; }
        .role-row:nth-of-type(1) .role-master-card:nth-child(2) { animation-delay: 0.10s; }
        .role-row:nth-of-type(1) .role-master-card:nth-child(3) { animation-delay: 0.15s; }
        .role-row:nth-of-type(2) .role-master-card:nth-child(1) { animation-delay: 0.20s; }
        .role-row:nth-of-type(2) .role-master-card:nth-child(2) { animation-delay: 0.25s; }
        .role-row:nth-of-type(2) .role-master-card:nth-child(3) { animation-delay: 0.30s; }

        .card-img-modern {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: #eef3fc;
        }
        .card-img-modern img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .role-master-card:hover .card-img-modern img { transform: scale(1.05); }
        .card-img-modern::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40%;
            background: linear-gradient(to top, rgba(0,0,0,0.05), transparent);
            pointer-events: none;
        }
        .badge-icon {
            position: absolute;
            top: 18px;
            right: 18px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(6px);
            border-radius: 60px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #003399;
            z-index: 3;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
        }
        .card-label {
            padding: 1.2rem 1rem;
            background: white;
            text-align: center;
            border-top: 1px solid rgba(0,51,153,0.08);
        }
        .card-label h3 {
            font-size: 1.9rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #003399, #1f5fd9);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }
        .card-label .sub-role {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            color: #6c86a3;
            margin-top: 6px;
        }

        /* Hover accent per card */
        .card-admin:hover   { box-shadow: 0 35px 55px -20px rgba(0,51,153,0.4); }
        .card-sales:hover   { box-shadow: 0 35px 55px -20px rgba(34,139,34,0.35); }
        .card-service:hover { box-shadow: 0 35px 55px -20px rgba(0,120,200,0.4); }
        .card-spare:hover   { box-shadow: 0 35px 55px -20px rgba(210,105,30,0.35); }
        .card-rto:hover     { box-shadow: 0 35px 55px -20px rgba(111,66,193,0.4); }
        .card-account:hover { box-shadow: 0 35px 55px -20px rgba(202,108,44,0.4); }

        @keyframes cardGlow {
            0%   { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #eef2fa; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #a0bbdf; border-radius: 10px; }

        .ti { font-family: 'tabler-icons' !important; }

        /* Responsive */
        @media (max-width: 1100px) {
            .dashboard-header-premium { flex-direction: column; text-align: center; }
        }
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .premium-card-bg { padding: 1.5rem; }
            .role-row { gap: 1.5rem; }
            .role-row + .role-row { margin-top: 1.5rem; }
            .card-label h3 { font-size: 1.6rem; }
            .card-img-modern { height: 180px; }
            .welcome-text h2 { font-size: 1.5rem; }
            .datetime-panel { width: 100%; padding: 0.4rem 1rem; min-width: 180px; }
            .time-display { font-size: 1.15rem; }
            .date-display { font-size: 0.75rem; }
        }
        @media (max-width: 550px) {
            .card-img-modern { height: 160px; }
            .card-label h3 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>
<div class="main-wrapper sign-up w-100">
    <div class="account-content">
        <div class="premium-card-bg">

            <!-- Brand Logo -->
            <div class="brand-logo">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="AUTOBOOK | Premium Automobile" onerror="this.src='https://placehold.co/400x120?text=AUTOBOOK+Premium'">
            </div>

            <!-- Header with Date + Time -->
            <div class="dashboard-header-premium">
                <div class="welcome-text">
                    <h2><i class="ti ti-crown"></i> Welcome, Super Admin</h2>
                </div>
                <div class="datetime-panel">
                    <div class="date-display">
                        <i class="far fa-calendar-alt me-1"></i> <span id="currentDate">Loading...</span>
                    </div>
                    <div class="time-display">
                        <i class="fas fa-clock"></i> <span id="currentTime">--:--:--</span>
                    </div>
                </div>
            </div>

            <!-- Row 1: Admin, Sales, Service -->
            <div class="role-row">
                <div class="role-master-card card-admin" data-role="admin">
                    <div class="card-img-modern">
                        <img src="{{ asset('assets/img/admin.png') }}" alt="Admin Dashboard" onerror="this.src='https://placehold.co/600x400/0a3f9e/white?text=Admin+Hub'">
                        <div class="badge-icon"><i class="ti ti-user-shield"></i></div>
                    </div>
                    <div class="card-label">
                        <h3>Admin</h3>
                        <div class="sub-role"><i class="fas fa-chalkboard-user me-1"></i> Master Control</div>
                    </div>
                </div>

                <div class="role-master-card card-sales" data-role="sales">
                    <div class="card-img-modern">
                        <img src="{{ asset('assets/img/sales.jpeg') }}" alt="Sales Performance" onerror="this.src='https://placehold.co/600x400/2c7a4d/white?text=Sales+Boost'">
                        <div class="badge-icon"><i class="ti ti-chart-line"></i></div>
                    </div>
                    <div class="card-label">
                        <h3>Sales</h3>
                        <div class="sub-role"><i class="fas fa-chart-simple me-1"></i> Revenue & CRM</div>
                    </div>
                </div>

                <div class="role-master-card card-service" data-role="service">
                    <div class="card-img-modern">
                        <img src="{{ asset('assets/img/service.png') }}" alt="Service Center" onerror="this.src='https://placehold.co/600x400/2c6e9e/white?text=Service+Workshop'">
                        <div class="badge-icon"><i class="ti ti-tools"></i></div>
                    </div>
                    <div class="card-label">
                        <h3>Service</h3>
                        <div class="sub-role"><i class="fas fa-wrench me-1"></i> Maintenance & Repair</div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Spare, RTO, Account -->
            <div class="role-row">
                <div class="role-master-card card-spare" data-role="spare">
                    <div class="card-img-modern">
                        <img src="{{ asset('assets/img/spare.png') }}" alt="Spare Parts Inventory" onerror="this.src='https://placehold.co/600x400/b45f2b/white?text=Spare+Parts+Pro'">
                        <div class="badge-icon"><i class="ti ti-package"></i></div>
                    </div>
                    <div class="card-label">
                        <h3>Spare</h3>
                        <div class="sub-role"><i class="fas fa-boxes me-1"></i> Inventory & Logistics</div>
                    </div>
                </div>

                <!-- RTO (new) -->
                <!-- <div class="role-master-card card-rto" data-role="rto">
                    <div class="card-img-modern">
                        <img src="{{ asset('assets/img/rto.png') }}" alt="RTO Registration" onerror="this.src='https://placehold.co/600x400/6f42c1/white?text=RTO+Desk'">
                        <div class="badge-icon"><i class="ti ti-license"></i></div>
                    </div>
                    <div class="card-label">
                        <h3>RTO</h3>
                        <div class="sub-role"><i class="fas fa-id-card me-1"></i> Registration & Permits</div>
                    </div>
                </div> -->

                <div class="role-master-card card-account" data-role="account">
                    <div class="card-img-modern">
                        <img src="{{ asset('assets/img/account.png') }}" alt="Account & Finance" onerror="this.src='https://placehold.co/600x400/c26b2e/white?text=Financial+Hub'">
                        <div class="badge-icon"><i class="ti ti-coin"></i></div>
                    </div>
                    <div class="card-label">
                        <h3>Account</h3>
                        <div class="sub-role"><i class="fas fa-file-invoice-dollar me-1"></i> Ledger & Analytics</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live date & time
    function updateDateTime() {
        const now = new Date();
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        const dateSpan = document.getElementById('currentDate');
        const timeSpan = document.getElementById('currentTime');
        if (dateSpan) dateSpan.innerText = now.toLocaleDateString(undefined, dateOptions);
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
            $card.css('transition', '0.1s').css('transform', 'scale(0.98)');

            let token = $('meta[name="csrf-token"]').attr('content');
            if (!token) {
                console.warn("CSRF token missing, fallback used.");
                token = '{{ csrf_token() }}';
            }

            $.ajax({
                url: "{{ route('set.role') }}",
                type: "POST",
                data: { role: role, _token: token },
                success: function (response) {
                    if (response && response.status) {
                        window.location.href = response.redirect;
                    } else {
                        console.warn("Redirect URL missing, using fallback");
                        window.location.href = "/dashboard/" + role;
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Role selection error:", error);
                    if (xhr.status === 419) {
                        alert("Session expired. Please refresh the page.");
                    } else if (confirm("Auto role simulation. Proceed to " + role.toUpperCase() + " dashboard?")) {
                        window.location.href = "/" + role + "/dashboard";
                    }
                },
                complete: function () {
                    $card.css('transform', '');
                }
            });
        });
    });
</script>
</body>
</html>