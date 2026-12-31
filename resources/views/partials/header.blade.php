<!-- Header -->
<div class="header">
    <div class="main-header">
        <!-- Logo -->
        <div class="header-left active">
            <a href="{{ route('dashboard') }}" class="logo logo-normal">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
            <a href="{{ route('dashboard') }}" class="logo logo-white">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
            <a href="{{ route('dashboard') }}" class="logo-small">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
        </div>
        <!-- /Logo -->
        <a id="mobile_btn" class="mobile_btn" href="#sidebar">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        <!-- Header Menu -->
        <ul class="nav user-menu">

            <!-- Search -->
            <li class="nav-item dropdown has-arrow main-drop select-store-dropdown nav-searchinputs">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link select-store"
                    data-bs-toggle="dropdown">
                    <span class="user-info">
                        <span class="user-letter">
                            <img src="{{ asset('assets/img/store/store-01.png') }}" alt="Store Logo" class="img-fluid">
                        </span>
                        <span class="user-detail">
                            <span class="user-name">Main Branch</span>
                        </span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="{{ asset('assets/img/store/store-01.png') }}" alt="Store Logo" class="img-fluid">Branch 1
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="{{ asset('assets/img/store/store-02.png') }}" alt="Store Logo" class="img-fluid">Branch 2
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item">
                        <img src="{{ asset('assets/img/store/store-03.png') }}" alt="Store Logo" class="img-fluid">Branch 3
                    </a>

                </div>
            </li>

            <li class="nav-item dropdown has-arrow main-drop select-store-dropdown nav-searchinputs d-flex">
                <input type="text" class="form-control require-feild" placeholder="Party, Q.No, M.No" id="search" name="search">
                <button class="btn btn-primary ms-2"><i class="fa-solid fa-magnifying-glass"></i></button>
            </li>

           
                <li class="nav-item dropdown link-nav">
                    <a href="{{ route('select-role') }}" class="btn btn-primary btn-md d-inline-flex align-items-center" style="border-radius: 20px;">
                        <i class="ti ti-home me-1"></i>Home Page
                    </a>
                </li>

            <li>
                <div class="capsule-group">
                    <input type="radio" id="dateHeader1" name="dateHeader" checked>
                    <label for="optionC" id="headerDateSpan"><i class="ti ti-calendar"></i>11-12-2025</label>

                    <input type="radio" id="dateHeader2" name="dateHeader">
                    <label for="optionD" id="headerTimeSpan"><i class="ti ti-clock"></i> 06:48 PM</label>
                </div>
            </li>


            <li class="nav-item dropdown link-nav">
                <a href="javascript:void(0);" class="btn btn-primary btn-md d-inline-flex align-items-center"
                    data-bs-toggle="dropdown">
                    <i class="ti ti-circle-plus me-1"></i>Add New
                </a>
                <div class="dropdown-menu dropdown-xl dropdown-menu-center">
                    <div class="row g-2">
                        <div class="col-md-2">
                            <a href="create_item.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-brand-codepen"></i>
                                </span>
                                <p>Item</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="sm_variant.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-square-plus"></i>
                                </span>
                                <p>Variant</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="purchese_entry.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-shopping-bag"></i>
                                </span>
                                <p>Purchase</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="modal.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-shopping-cart"></i>
                                </span>
                                <p>Lead</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="sales_register.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <p>Sales</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="quotation_pdf.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-device-floppy"></i>
                                </span>
                                <p>Quotation</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="debit_note.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-copy"></i>
                                </span>
                                <p>Debit Note</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="credit_note.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-user"></i>
                                </span>
                                <p>Credit Note</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="u_create_customer.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-users"></i>
                                </span>
                                <p>Account</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="sales-report.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-shield"></i>
                                </span>
                                <p>Biller</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="suppliers.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-user-check"></i>
                                </span>
                                <p>Supplier</p>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="stock-transfer.html" class="link-item">
                                <span class="link-icon">
                                    <i class="ti ti-truck"></i>
                                </span>
                                <p>Transfer</p>
                            </a>
                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen">
                    <i class="ti ti-maximize"></i>
                </a>
            </li>
            <li class="nav-item nav-item-box">
                <a href="email.html">
                    <i class="ti ti-mail"></i>
                    <span class="badge rounded-pill">1</span>
                </a>
            </li>
            <!-- Notifications -->
            <li class="nav-item dropdown nav-item-box">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                    <i class="ti ti-bell"></i>
                </a>
                <div class="dropdown-menu notifications">
                    <div class="topnav-dropdown-header">
                        <h5 class="notification-title">Notifications</h5>
                        <a href="javascript:void(0)" class="clear-noti">Mark all as read</a>
                    </div>
                    <div class="noti-content">
                        <ul class="notification-list">
                            <li class="notification-message">
                                <a href="activities.html">
                                    <div class="media d-flex">
                                        <span class="avatar flex-shrink-0">
                                            <img alt="Img" src="{{ asset('assets/img/profiles/avatar-13.jpg') }}">
                                        </span>
                                        <div class="flex-grow-1">
                                            <p class="noti-details"><span class="noti-title">James Kirwin</span>
                                                confirmed his order. Order No: #78901.Estimated delivery: 2 days
                                            </p>
                                            <p class="noti-time">4 mins ago</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="activities.html">
                                    <div class="media d-flex">
                                        <span class="avatar flex-shrink-0">
                                            <img alt="Img" src="{{ asset('assets/img/profiles/avatar-03.jpg') }}">
                                        </span>
                                        <div class="flex-grow-1">
                                            <p class="noti-details"><span class="noti-title">Leo Kelly</span>
                                                cancelled his order scheduled for 17 Jan 2025</p>
                                            <p class="noti-time">10 mins ago</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="activities.html" class="recent-msg">
                                    <div class="media d-flex">
                                        <span class="avatar flex-shrink-0">
                                            <img alt="Img" src="{{ asset('assets/img/profiles/avatar-17.jpg') }}">
                                        </span>
                                        <div class="flex-grow-1">
                                            <p class="noti-details">Payment of $50 received for Order #67890
                                                from <span class="noti-title">Antonio Engle</span></p>
                                            <p class="noti-time">05 mins ago</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="activities.html" class="recent-msg">
                                    <div class="media d-flex">
                                        <span class="avatar flex-shrink-0">
                                            <img alt="Img" src="{{ asset('assets/img/profiles/avatar-02.jpg') }}">
                                        </span>
                                        <div class="flex-grow-1">
                                            <p class="noti-details"><span class="noti-title">Andrea</span>
                                                confirmed his order. Order No: #73401.Estimated delivery: 3 days
                                            </p>
                                            <p class="noti-time">4 mins ago</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="topnav-dropdown-footer d-flex align-items-center gap-3">
                        <a href="#" class="btn btn-secondary btn-md w-100">Cancel</a>
                        <a href="activities.html" class="btn btn-primary btn-md w-100">View all</a>
                    </div>
                </div>
            </li>
            <!-- /Notifications -->

            <li class="nav-item nav-item-box">
                <a href="general-settings.html"><i class="ti ti-settings"></i></a>
            </li>
            <li class="nav-item dropdown has-arrow main-drop profile-nav">
                <a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
                    <span class="user-info p-0">
                        <span class="user-letter">
                            <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="Img" class="img-fluid">
                        </span>
                    </span>
                </a>
                <div class="dropdown-menu menu-drop-user">
                    <div class="profileset d-flex align-items-center">
                        <span class="user-img me-2">
                            <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="Img">
                        </span>
                        <div>
                            <h6 class="fw-medium">{{ session('companyName', 'Company') }}</h6>
                            <p>Super Admin</p>
                        </div>
                    </div>
                    <a class="dropdown-item" href="{{ route('profile.index') }}"><i
                            class="ti ti-user-circle me-2"></i>My Profile</a>
                    {{-- <a class="dropdown-item" href="{{ route('edit-company') }}"><i
                            class="ti ti-file-text me-2"></i>Edit Company</a> --}}
                    <a class="dropdown-item" href="sales-report.html"><i
                            class="ti ti-file-text me-2"></i>Reports</a>
                    <a class="dropdown-item" href="{{ route('settings.index') }}"><i
                            class="ti ti-settings-2 me-2"></i>Settings</a>
                    <a class="dropdown-item" href="{{ route('signin.form') }}"><i class="ti ti-login me-2"></i>Login Page</a>
                    <hr class="my-2">
                    <a class="dropdown-item logout pb-0" href="{{ route('logout') }}"><i
                            class="ti ti-logout me-2"></i>Logout</a>
                </div>
            </li>
        </ul>
        <!-- /Header Menu -->

        <!-- Mobile Menu -->
        <div class="dropdown mobile-user-menu">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
            <div class="dropdown-menu dropdown-menu-right">
                {{-- NEW: Home Page (mobile) --}}
                <a class="dropdown-item fw-semibold text-primary" href="{{ route('select-role') }}">
                    <i class="ti ti-home me-2"></i>Home Page
                </a>
                <hr class="my-2">

                <a class="dropdown-item" href="{{ route('profile.index') }}"><i
                        class="ti ti-user-circle me-2"></i>My Profile</a>
                {{-- <a class="dropdown-item" href="{{ route('edit-company') }}"><i
                        class="ti ti-file-text me-2"></i>Edit Company</a> --}}
                <a class="dropdown-item" href="sales-report.html"><i
                        class="ti ti-file-text me-2"></i>Reports</a>
                <a class="dropdown-item" href="{{ route('settings.index') }}"><i
                        class="ti ti-settings-2 me-2"></i>Settings</a>
                <a class="dropdown-item" href="{{ route('signin.form') }}"><i class="ti ti-login me-2"></i>Login Page</a>
                <hr class="my-2">
                <a class="dropdown-item logout pb-0" href="{{ route('logout') }}"><i
                        class="ti ti-logout me-2"></i>Logout</a>
            </div>
        </div>
        <!-- /Mobile Menu -->
    </div>
</div>
<!-- /Header -->

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo active">
        <a href="{{ route('dashboard') }}" class="logo logo-normal">
            <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
        </a>
        <a href="{{ route('dashboard') }}" class="logo logo-white">
            <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
        </a>
        <a href="{{ route('dashboard') }}" class="logo-small">
            <img src="{{ asset('assets/img/favicon.png') }}" alt="Img">
        </a>
        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->
    <div class="modern-profile p-3 pb-0">
        <div class="text-center rounded bg-light p-3 mb-4 user-profile">
            <div class="avatar avatar-lg online mb-3">
                <img src="{{ asset('assets/img/customer/customer15.jpg') }}" alt="Img" class="img-fluid rounded-circle">
            </div>
            <h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
            <p class="fs-12 mb-0">System Admin</p>
        </div>
        <div class="sidebar-nav mb-3">
            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent"
                role="tablist">
                <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                <li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
                <li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
            </ul>
        </div>
    </div>
    <div class="sidebar-header p-3 pb-0 pt-2">
        <div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
            <div class="avatar avatar-md onlin">
                <img src="{{ asset('assets/img/customer/customer15.jpg') }}" alt="Img" class="img-fluid rounded-circle">
            </div>
            <div class="text-start sidebar-profile-info ms-2">
                <h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
                <p class="fs-12">System Admin</p>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between menu-item mb-3">
            <div>
                <a href="index.html" class="btn btn-sm btn-icon bg-light">
                    <i class="ti ti-layout-grid-remove"></i>
                </a>
            </div>
            <div>
                <a href="chat.html" class="btn btn-sm btn-icon bg-light">
                    <i class="ti ti-brand-hipchat"></i>
                </a>
            </div>
            <div>
                <a href="email.html" class="btn btn-sm btn-icon bg-light position-relative">
                    <i class="ti ti-message"></i>
                </a>
            </div>
            <div class="notification-item">
                <a href="activities.html" class="btn btn-sm btn-icon bg-light position-relative">
                    <i class="ti ti-bell"></i>
                    <span class="notification-status-dot"></span>
                </a>
            </div>
            <div class="me-0">
                <a href="general-settings.html" class="btn btn-sm btn-icon bg-light">
                    <i class="ti ti-settings"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>

                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="ti ti-layout-grid fs-16 me-2"></i>
                        <span>Dashboard</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><span class="submenu-line"></span><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        @if(session('role') == 'sales')
                            <li><span class="submenu-line"></span><a href="{{ route('inventory-overview') }}">Inventory</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-wise-inventory') }}">Branch Wise Inventory</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-wise-lead') }}">Branch Wise Lead</a></li>
                        @endif
                    </ul>
                </li>

                @if(session('role') == 'admin')
                    <li>
                        <a href="{{ route('create-branch.index') }}">
                            <i class="ti ti-building-bank fs-16 me-2"></i>
                            <span>Branch Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('create-employee.index') }}">
                            <i class="ti ti-users fs-16 me-2"></i>
                            <span>Employee Master</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-car fs-16 me-2"></i>
                            <span>Vehicle Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('category.index') }}">Category</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('model.index') }}">Model</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('variant.index') }}">Variant</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('variant-price.index') }}">Variant Price</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('colour.index') }}">Colour</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-group.index') }}">Group</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('create-item.index') }}">Create Vehicle</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('sub-dealer-variant-price.index') }}">Sub Dealer Variant Price</a></li>
                        </ul>
                    </li>

                    <!-- <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tool fs-16 me-2"></i>
                            <span>Accessories Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('accessories-item') }}">Create Accessories</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('accessories-item.barcode-manager') }}">Barcode Manager</a></li>
                        </ul>
                    </li> -->

                    <li>
                        <a href="{{ route('create-account.index') }}">
                            <i class="ti ti-file-invoice fs-16 me-2"></i>
                            <span>Ledger Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('create-broker') }}">
                            <i class="ti ti-user-star fs-16 me-2"></i>
                            <span>Broker Master</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-gift fs-16 me-2"></i>
                            <span>Scheme Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('scheme-type.index') }}">Scheme Type</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('scheme.index') }}">Scheme</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('finance-scheme.index') }}">Finance Scheme</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-refresh fs-16 me-2"></i>
                            <span>Exchange Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('exchange-bonus.index') }}">Exchange Bonus</a></li>
                            </li>

                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tools fs-16 me-2"></i>
                            <span>Service Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('service.index') }}">Service</a></li>
                            </li>
                        </ul>
                    </li>

                    <!-- ===== ENQUIRY SETTING ===== -->
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-help-circle fs-16 me-2"></i>
                            <span>Enquiry Setting</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('enquiry-type.index') }}">Enquiry Type</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('enquiry-source.index') }}">Enquiry Source</a>
                            </li>
                            <li><span class="submenu-line"></span><a href="{{ route('profession.index') }}">Profession</a></li>
                            </li>
                            <li><span class="submenu-line"></span><a href="{{ route('banker.index') }}">Banker</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('create-finance.index') }}">Finance</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-help-circle fs-16 me-2"></i>
                            <span>Account Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('payment-group.index') }}">Account</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tool fs-16 me-2"></i>
                            <span>Spare Part Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('part-type.index') }}">Part Type</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('spare-part-brand.index') }}">Spare Part Brand</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('business-document.index') }}">
                            <i class="ti ti-file-description fs-16 me-2"></i>
                            <span>Business Document</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>BTL Activity</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('event.index') }}">BTL Event</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('event-register') }}">BTL Register</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('create-shift') }}">
                            <i class="ti ti-clock fs-16 me-2"></i>
                            <span>Shift Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('festival.index') }}">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>Festival Master</span>
                        </a>
                    </li>
                @endif

                @if(session('role') == 'sales')
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-receipt fs-16 me-2"></i>
                            <span>Purchase Order</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-purchase-order') }}">Vehicle Purchase Order</a></li>
                            <!-- <li><span class="submenu-line"></span><a href="{{ route('accessories-purchase-order') }}">Accessories Purchase Order</a></li> -->
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-shopping-cart fs-16 me-2"></i>
                            <span>Purchase Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-purchase') }}">Vehicle Purchase Register</a></li>
                            <!-- <li><span class="submenu-line"></span><a href="{{ route('purchase-accessories-register') }}">Accessories Purchase Register</a></li> -->
                            <li><span class="submenu-line"></span><a href="{{ route('grn-approval') }}">GRN Approval</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-package fs-16 me-2"></i>
                            <span>Stock Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-stock-register') }}">Vehicle Stock Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('chassis-register') }}">Chassis Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('stock-reject-report') }}">Stock Reject Report</a></li>
                            <!-- <li><span class="submenu-line"></span><a href="{{ route('accessories-stock-report') }}">Accessories Stock Register</a></li> -->
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-users fs-16 me-2"></i>
                            <span>Leads Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('create-lead') }}">Lead Builder</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('quotation') }}">Quotation</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('old-quote.index') }}">Old Qoute Record</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('test-drive') }}">Test Drive Register</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>Booking Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('booking') }}">Booking</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('chassis-allocation') }}">Vehicle Delivery</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('lead-booking-report') }}">Lead Booking Report</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('booking-refund') }}">Booking Refund</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-car-garage fs-16 me-2"></i>
                            <span>RTO Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('rto-vehicle-delivery') }}">Vehicle Delivery</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('rto-register') }}">RTO Register</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('customer-data') }}">
                            <i class="ti ti-user fs-16 me-2"></i>
                            <span>Customer Data</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-circle-check fs-16 me-2"></i>
                            <span>Approval</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('chassis-approved-request') }}">Chassis Approved Request</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-stock-approval') }}">Vehicle Stock Approval</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('gate-pass-approval') }}">Gate Pass Approval</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('tracking') }}">
                            <i class="ti ti-map-pin-check fs-16 me-2"></i>
                            <span>Tracking</span>
                        </a>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                           <i class="ti ti-currency-rupee fs-16 me-2"></i>
                            <span>Sales Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('sales-invoice') }}">Sales Invoice</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('direct-sales') }}">Direct Sales</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-transfer fs-16 me-2"></i>
                            <span>Stock Transfer</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-stock-transfer') }}">Vehicle Stock Transfer</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('b2b-report') }}">B2B Report</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-ladger.index') }}">Branch Ledger</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-chart-line fs-16 me-2"></i>
                            <span>P&L Analisis</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('b2c-report') }}">B2C Report</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('pl.b2b-report') }}">B2B Report</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('vehicle-ledger') }}">
                            <i class="ti ti-book-2 fs-16 me-2"></i>
                            <span>Vehicle Ledger</span>
                        </a>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-report-analytics fs-16 me-2"></i>
                            <span>Reports</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('scheme-register') }}">Scheme Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('finance-register') }}">Finance Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('source-wise-lead') }}">Source Wise Lead</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('marketing.index') }}">
                            <i class="ti ti-speakerphone fs-16 me-2"></i>
                            <span>Marketing</span>
                        </a>
                    </li>

                @endif

                @if(session('role') == 'account')
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-shopping-cart fs-16 me-2"></i>
                            <span>Purchase Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('vehicle-purchase') }}">Vehicle Purchase Register</a></li>
                            <!-- <li><span class="submenu-line"></span><a href="{{ route('purchase-accessories-register') }}">Accessories Purchase Register</a></li> -->
                            <li><span class="submenu-line"></span><a href="{{ route('purchase-spare-part-register') }}">Spare Part Purchase Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('purchase-register') }}">Purchase Register</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                           <i class="ti ti-currency-rupee fs-16 me-2"></i>
                            <span>Sales Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('sales-invoice') }}">Vehicle Sales</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('direct-sales') }}">Direct Sales</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('spare-part.sales-register') }}">Spare Part Sales</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('sales-register') }}">Sales Register</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-file-dollar fs-16 me-2"></i>
                            <span>Accounting</span>
                            <span class="menu-arrow"></span>
                        </a>

                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('comming-soon') }}">Debit Note </a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('comming-soon') }}">Credit Note</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('payment.index') }}">Payment</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('receipt.index') }}">Receipt</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('contra.index') }}">Contra</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('journal-entries') }}">Journal Entries</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-gift fs-16 me-2"></i>
                            <span>Cash/Bank <br>Register</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('cash-book') }}">Cash Book</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('bank-book') }}">Bank Book</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('day-book.index') }}">
                            <i class="ti ti-book-2 fs-16 me-2"></i>
                            <span>Day Book</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-circle-check-filled fs-16 me-2"></i>
                            <span>Payment Approval</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('payment-pending') }}">Pending</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('payment-approval') }}">Approval</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('payment-rejected') }}">Rejected</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('payment-deleted') }}">Deleted</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-circle-check-filled fs-16 me-2"></i>
                            <span>Branch Payment Approval</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-payment-pending') }}">Pending</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-payment-approval') }}">Approval</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-payment-rejected') }}">Rejected</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('branch-payment-deleted') }}">Deleted</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('booking-balance.index') }}">
                            <i class="ti ti-credit-card fs-16 me-2"></i>
                            <span>Booking Balance</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('ladger.index') }}">
                            <i class="ti ti-file-text fs-16 me-2"></i>
                            <span>Ledger Report</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('branch-ladger.index') }}">
                            <i class="ti ti-file-text fs-16 me-2"></i>
                            <span>Branch Ledger</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('comming-soon') }}">
                            <i class="ti ti-scale fs-16 me-2"></i>
                            <span>Balance Sheet</span>
                        </a>
                    </li>

                @endif

                @if(session('role') == 'service')
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tools fs-16 me-2"></i>
                            <span>Service Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('labour-code.index') }}">Labour Code</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('customer-voice.index') }}">Customer Voice</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('complaint.index') }}">Complaint</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('solution.index') }}">Solution</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('appointment') }}">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>Appointment</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-door-enter fs-16 me-2"></i>
                            <span>Job Card Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('gate-pass') }}">Gate Pass In</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('job-card') }}">Job Card Open</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('job-card-solution') }}">Job Card Solution</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('job-card-close') }}">Job Card Close</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('job-card-invoice') }}">Invoice</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('gate-pass-out') }}">Gate Pass Out</a></li>
                        </ul>
                    </li>

                @endif
                
                @if(session('role') == 'spare')
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tool fs-16 me-2"></i>
                            <span>Spare Part Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('spare-part-item') }}">Create Spare Part</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('spare-part-item.barcode-manager') }}">Barcode Manager</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('spare-part-purchase-order') }}">Spare Part Purchase Order</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('purchase-spare-part-register') }}">Spare Part Purchase Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('spare-part-stock-report') }}">Spare Part Stock Register</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('spare-part.sales-register') }}">
                            <i class="ti ti-file-invoice fs-16 me-2"></i>
                            <span>Sales Register</span>
                        </a>
                    </li>
                @endif
                
                @if(session('role') == 'rto')
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>Booking Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('rto-vehicle-delivery') }}">Vehicle Delivery</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('rto-register') }}">
                            <i class="ti ti-file-certificate fs-16 me-2"></i>
                            <span>RTO Register</span>
                        </a>
                    </li>
                @endif

                <li>
                    <a href="{{ route('logout') }}" class="text-primary" style="padding-left: 0px;">
                        <i class="ti ti-logout fs-16 me-2"></i>
                        <span class="text-primary">Logout</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

</div>
<!-- /Sidebar -->