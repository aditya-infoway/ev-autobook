<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AUTOBOOK - Automobile Solution</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <!-- Google Fonts + Font Awesome + Tabler Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.31.0/dist/tabler-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #f0f5fe 0%, #e9f0fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .account-content {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .premium-card-bg {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(2px);
            border-radius: 48px;
            box-shadow: 0 35px 68px rgba(0, 20, 50, 0.12), 0 8px 20px rgba(0, 0, 0, 0.05);
            padding: 2rem 2.2rem 2.8rem;
            transition: all 0.2s;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .brand-logo img {
            max-width: 220px;
            width: 70%;
            filter: drop-shadow(0 8px 18px rgba(0,51,153,0.12));
            transition: transform 0.2s;
        }
        .brand-logo img:hover {
            transform: scale(1.02);
        }

        /* Dashboard Header - Premium */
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
        }
        .time-display {
            font-size: 1.35rem;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            font-feature-settings: 'tnum';
            letter-spacing: 1px;
        }
        .time-display i {
            font-size: 1rem;
            margin-right: 5px;
            opacity: 0.9;
        }

        /* Premium Grid */
        .premium-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
        }
        .grid-col {
            flex: 1;
            min-width: 280px;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        /* Super Cards */
        .role-master-card {
            background: #ffffff;
            border-radius: 40px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            cursor: pointer;
            box-shadow: 0 25px 45px -18px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(0, 51, 153, 0.1);
            position: relative;
        }
        .role-master-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 35px 55px -20px rgba(0, 51, 153, 0.35);
            border-color: rgba(0, 102, 255, 0.3);
        }
        .card-img-modern {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: #fafcff;
        }
        .card-img-modern img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .role-master-card:hover .card-img-modern img {
            transform: scale(1.05);
        }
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
        .card-admin:hover { box-shadow: 0 35px 55px -20px rgba(0,51,153,0.4); }
        .card-sales:hover { box-shadow: 0 35px 55px -20px rgba(34,139,34,0.35); }
        .card-service:hover { box-shadow: 0 35px 55px -20px rgba(0,120,200,0.4); }
        .card-spare:hover { box-shadow: 0 35px 55px -20px rgba(210,105,30,0.35); }
        .card-account:hover { box-shadow: 0 35px 55px -20px rgba(202,108,44,0.4); }

        .double-row {
            display: flex;
            gap: 2rem;
            margin-top: 0.5rem;
            flex-wrap: wrap;
        }
        .double-card {
            flex: 1;
            min-width: 280px;
        }

        /* Responsive */
        @media (max-width: 1100px) {
            .premium-grid { flex-direction: column; gap: 1.8rem; }
            .double-row { margin-top: 0; }
            .dashboard-header-premium { flex-direction: column; text-align: center; }
        }
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .premium-card-bg { padding: 1.5rem; }
            .card-label h3 { font-size: 1.6rem; }
            .card-img-modern { height: 180px; }
            .welcome-text h2 { font-size: 1.5rem; }
            .datetime-panel { padding: 0.4rem 1rem; min-width: 180px; }
            .time-display { font-size: 1.15rem; }
        }
        @media (max-width: 550px) {
            .card-img-modern { height: 160px; }
            .card-label h3 { font-size: 1.4rem; }
        }

        /* Animations */
        @keyframes cardGlow {
            0% { opacity: 0; transform: translateY(20px);}
            100% { opacity: 1; transform: translateY(0);}
        }
        .role-master-card {
            animation: cardGlow 0.5s ease-out forwards;
            opacity: 0;
        }
        .role-master-card:nth-child(1) { animation-delay: 0.05s; }
        .role-master-card:nth-child(2) { animation-delay: 0.1s; }
        .role-master-card:nth-child(3) { animation-delay: 0.15s; }
        .double-card .role-master-card { animation-delay: 0.2s; }
        .double-card:last-child .role-master-card { animation-delay: 0.25s; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #eef2fa; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #a0bbdf; border-radius: 10px; }

        .role-master-card:active {
            transform: scale(0.97);
            transition-duration: 0.08s;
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

        /* live clock blink effect for seconds */
        @keyframes subtlePulse {
            0% { opacity: 1; }
            100% { opacity: 0.7; }
        }
        .seconds-blink {
            animation: subtlePulse 1s infinite;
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

            <!-- Premium Dashboard Header with DATE + TIME together -->
            <div class="dashboard-header-premium">
                <div class="welcome-text">
                    <h2>
                        <i class="ti ti-crown"></i> 
                        Welcome, Main Branch
                    </h2>
                </div>
                <!-- Date & Time Panel - Dynamic Both -->
                <div class="datetime-panel">
                    <div class="date-display">
                        <i class="far fa-calendar-alt me-1"></i> <span id="currentDate">Loading...</span>
                    </div>
                    <div class="time-display">
                        <i class="fas fa-clock"></i> <span id="currentTime">--:--:--</span>
                    </div>
                </div>
            </div>

            <!-- First Row: Admin, Sales, Service -->
            <div class="premium-grid">
                <div class="grid-col" style="flex-direction: inherit; flex-wrap: wrap; gap: 2rem;">
                    <!-- Admin Card -->
                    <div class="role-master-card card-admin" data-role="admin" style="flex:1;">
                        <div class="card-img-modern">
                            <img src="{{ asset('assets/img/admin.png') }}" alt="Admin Dashboard" onerror="this.src='https://placehold.co/600x400/0a3f9e/white?text=Admin+Hub'">
                            <div class="badge-icon"><i class="ti ti-user-shield"></i></div>
                        </div>
                        <div class="card-label">
                            <h3>Admin</h3>
                            <div class="sub-role"><i class="fas fa-chalkboard-user me-1"></i> Master Control</div>
                        </div>
                    </div>
                    <!-- Sales Card -->
                    <div class="role-master-card card-sales" data-role="sales" style="flex:1;">
                        <div class="card-img-modern">
                            <img src="{{ asset('assets/img/sales.jpeg') }}" alt="Sales Performance" onerror="this.src='https://placehold.co/600x400/2c7a4d/white?text=Sales+Boost'">
                            <div class="badge-icon"><i class="ti ti-chart-line"></i></div>
                        </div>
                        <div class="card-label">
                            <h3>Sales</h3>
                            <div class="sub-role"><i class="fas fa-chart-simple me-1"></i> Revenue & CRM</div>
                        </div>
                    </div>
                    <!-- Service Card -->
                    <div class="role-master-card card-service" data-role="service" style="flex:1;">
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
            </div>

            <!-- Second Row: Spare + Account -->
            <div class="double-row mt-4">
                <div class="double-card">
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
                </div>
                <div class="double-card">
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
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ---------- LIVE DATE & TIME with both fields ----------
    function updateDateTime() {
        const now = new Date();
        
        // Format Date: "Friday, April 11, 2026" style (full date)
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const formattedDate = now.toLocaleDateString(undefined, dateOptions);
        
        // Format Time: "02:35:45 PM" with seconds for professional feel
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        let formattedTime = now.toLocaleTimeString(undefined, timeOptions);
        
        // Optional: Add a small leading zero consistency (already handled by locale)
        const dateSpan = document.getElementById('currentDate');
        const timeSpan = document.getElementById('currentTime');
        
        if (dateSpan) dateSpan.innerText = formattedDate;
        if (timeSpan) timeSpan.innerText = formattedTime;
    }
    
    // Initialize immediately and set interval every second
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    $(document).ready(function() {
        // Role selection handler with AJAX (same robust behavior)
        $('.role-master-card').click(function(e) {
            e.preventDefault();
            const role = $(this).data('role');
            if (!role) return;
            
            const $card = $(this);
            $card.css('transition', '0.1s');
            $card.css('transform', 'scale(0.98)');
            
            let token = $('meta[name="csrf-token"]').attr('content');
            if (!token) {
                console.warn("CSRF token missing, fallback used.");
                token = '{{ csrf_token() }}';
            }
            
            $.ajax({
                url: "{{ route('main-branch.set-role') }}",
                type: "POST",
                data: {
                    role: role,
                    _token: token
                },
                success: function(response) {
                    if (response && response.status) {
                        window.location.href = response.redirect;
                    } else {
                        console.warn("Redirect URL missing, using fallback");
                        window.location.href = "/dashboard/" + role;
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Role selection error:", error);
                    if (xhr.status === 419) {
                        alert("Session expired. Please refresh the page.");
                    } else {
                        if (confirm("Auto role simulation. Proceed to " + role.toUpperCase() + " dashboard?")) {
                            window.location.href = "/" + role + "/dashboard";
                        }
                    }
                },
                complete: function() {
                    $card.css('transform', '');
                }
            });
        });
        
        // Hover micro interactions for images
        $('.role-master-card').on('mouseenter', function() {
            $(this).find('.card-img-modern img').css('transform', 'scale(1.02)');
        }).on('mouseleave', function() {
            $(this).find('.card-img-modern img').css('transform', 'scale(1)');
        });
    });
</script>

<!-- additional style for the live time & date elegance -->
<style>
    .datetime-panel {
        transition: all 0.2s;
        font-family: 'Inter', monospace;
    }
    .time-display {
        font-variant-numeric: tabular-nums;
        letter-spacing: 0.5px;
    }
    .date-display {
        font-weight: 500;
        text-transform: capitalize;
    }
    .role-date {
        font-size: 0.8rem;
        opacity: 0.95;
    }
    /* premium card image fallback */
    .card-img-modern img {
        object-fit: cover;
        width: 100%;
        height: 100%;
        background: linear-gradient(125deg, #f3f9ff, #eef2f9);
    }
    .role-master-card {
        background: #ffffff;
    }
    .dashboard-header-premium .welcome-text h2 i.ti-crown {
        font-size: 2rem;
    }
    .ti {
        font-family: 'tabler-icons' !important;
    }
    .card-img-modern {
        background: #eef3fc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .premium-card-bg {
        transition: all 0.2s;
    }
    @media (max-width: 768px) {
        .datetime-panel {
            width: 100%;
            text-align: center;
        }
        .time-display {
            font-size: 1.2rem;
        }
        .date-display {
            font-size: 0.75rem;
        }
    }
    /* extra micro-animation for time updates */
    #currentTime {
        display: inline-block;
    }
</style>
</body>
</html>