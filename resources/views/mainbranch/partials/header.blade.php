<!-- Header -->
<div class="header">
    <div class="main-header">
        <!-- Logo -->
        <div class="header-left active">
            <a href="{{ route('main-branch.dashboard') }}" class="logo logo-normal">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
            <a href="{{ route('main-branch.dashboard') }}" class="logo logo-white">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
            <a href="{{ route('main-branch.dashboard') }}" class="logo-small">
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
                    <a href="{{ route('main-branch.select-role') }}" class="btn btn-primary btn-md d-inline-flex align-items-center" style="border-radius: 20px;">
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
                            <h6 class="fw-medium">{{ session('branchName', 'Main Branch') }}</h6>
                            <p>Branch Super Admin</p>
                        </div>
                    </div>
                    <a class="dropdown-item" href="{{ route('main-branch.profile.index') }}"><i
                            class="ti ti-user-circle me-2"></i>My Profile</a>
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
                <a class="dropdown-item" href="{{ route('main-branch.profile.index') }}"><i
                        class="ti ti-user-circle me-2"></i>My Profile</a>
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
        <a href="{{ route('main-branch.dashboard') }}" class="logo logo-normal">
            <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
        </a>
        <a href="{{ route('main-branch.dashboard') }}" class="logo logo-white">
            <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
        </a>
        <a href="{{ route('main-branch.dashboard') }}" class="logo-small">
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
                        <li><span class="submenu-line"></span><a href="{{ route('main-branch.dashboard') }}">Dashboard</a></li>
                         @if(session('role') == 'sales')
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.inventory-overview') }}">Inventory</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.branch-wise-inventory') }}">Branch Wise Inventory</a></li>
                        @endif
                    </ul>
                </li>

                @if(session('role') == 'admin')

                    <li>
                        <a href="{{ route('main-branch.create-employee.index') }}">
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.category.index') }}">Category</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.model.index') }}">Model</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.variant.index') }}">Variant</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.variant-price.index') }}">Variant Price</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.colour.index') }}">Colour</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-group.index') }}">Group</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.create-item.index') }}">Create Vehicle</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.sub-dealer-variant-price.index') }}">Sub Dealer Variant Price</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.create-account.index') }}">
                            <i class="ti ti-file-invoice fs-16 me-2"></i>
                            <span>Ledger Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.create-broker') }}">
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.scheme-type.index') }}">Scheme Type</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.scheme.index') }}">Scheme</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.finance-scheme.index') }}">Finance Scheme</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-refresh fs-16 me-2"></i>
                            <span>Exchange Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.exchange-bonus.index') }}">Exchange Bonus</a></li>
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.service.index') }}">Service</a></li>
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.enquiry-type.index') }}">Enquiry Type</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.enquiry-source.index') }}">Enquiry Source</a>
                            </li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.profession.index') }}">Profession</a></li>
                            </li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.banker.index') }}">Banker</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.create-finance.index') }}">Finance</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-help-circle fs-16 me-2"></i>
                            <span>Account Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.payment-group.index') }}">Account</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tool fs-16 me-2"></i>
                            <span>Spare Part Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.part-type.index') }}">Part Type</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.spare-part-brand.index') }}">Spare Part Brand</a></li>
                        </ul>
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-purchase-order') }}">Vehicle Purchase Order</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-shopping-cart fs-16 me-2"></i>
                            <span>Purchase Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-purchase') }}">Vehicle Purchase Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.grn-approval') }}">GRN Approval</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-package fs-16 me-2"></i>
                            <span>Stock Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-stock-register') }}">Vehicle Stock Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.chassis-register') }}">Chassis Register</a></li>
                            <!-- <li><span class="submenu-line"></span><a href="{{ route('stock-reject-report') }}">Stock Reject Report</a></li> -->
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-users fs-16 me-2"></i>
                            <span>Leads Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.create-lead') }}">Lead Builder</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.quotation') }}">Quotation</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.old-quote.index') }}">Old Qoute Record</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.test-drive') }}">Test Drive Register</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>Booking Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.booking') }}">Booking</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.chassis-allocation') }}">Vehicle Delivery</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.lead-booking-report') }}">Lead Booking Report</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.booking-refund') }}">Booking Refund</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-car-garage fs-16 me-2"></i>
                            <span>RTO Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.rto-vehicle-delivery') }}">Vehicle Delivery</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.rto-register') }}">RTO Register</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-circle-check fs-16 me-2"></i>
                            <span>Approval</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.chassis-approved-request') }}">Chassis Approved Request</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-stock-approval') }}">Vehicle Stock Approval</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.gate-pass-approval') }}">Gate Pass Approval</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.tracking') }}">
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.sales-invoice') }}">Sales Invoice</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.direct-sales') }}">Direct Sales</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-transfer fs-16 me-2"></i>
                            <span>Stock Transfer</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-stock-transfer') }}">Vehicle Stock Transfer</a></li>
                        </ul>
                    </li>
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-chart-line fs-16 me-2"></i>
                            <span>P&L Analisis</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.b2c-report') }}">B2C Report</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('main-branch.vehicle-ledger') }}">
                            <i class="ti ti-book-2 fs-16 me-2"></i>
                            <span>Vehicle Ledger</span>
                        </a>
                    </li>

                @endif

                @if(session('role') == 'service')
                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-tools fs-16 me-2"></i>
                            <span>Labour Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.labour-code.index') }}">Labour Code</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.parts.index') }}">
                            <i class="ti ti-tool fs-16 me-2"></i>
                            <span>Parts Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.customer-voice.index') }}">
                            <i class="ti ti-message-chatbot fs-16 me-2"></i>
                            <span>Customer Voice Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.complaint.index') }}">
                            <i class="ti ti-message-report fs-16 me-2"></i>
                            <span>Complaint Master</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.solution.index') }}">
                            <i class="ti ti-settings-check fs-16 me-2"></i>
                            <span>Solution Master</span>
                        </a>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-door-enter fs-16 me-2"></i>
                            <span>Gate Pass</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.gate-pass') }}">In</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.gate-pass-out') }}">Out</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.appointment') }}">
                            <i class="ti ti-calendar-event fs-16 me-2"></i>
                            <span>Appointment</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.job-card') }}">
                            <i class="ti ti-clipboard-text fs-16 me-2"></i>
                            <span>Job Card</span>
                        </a>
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.spare-part-item') }}">Create Spare Part</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.spare-part-item.barcode-manager') }}">Barcode Manager</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.spare-part-purchase-order') }}">Spare Part Purchase Order</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.purchase-spare-part-register') }}">Spare Part Purchase Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.spare-part-stock-report') }}">Spare Part Stock Register</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.spare-part.sales-register') }}">
                            <i class="ti ti-file-invoice fs-16 me-2"></i>
                            <span>Sales Register</span>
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.vehicle-purchase') }}">Vehicle Purchase Register</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.purchase-spare-part-register') }}">Spare Part Purchase Register</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                           <i class="ti ti-currency-rupee fs-16 me-2"></i>
                            <span>Sales Master</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.sales-invoice') }}">Vehicle Sales</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.direct-sales') }}">Direct Sales</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.spare-part.sales-register') }}">Spare Part Sales</a></li>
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
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.payment.index') }}">Payment</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.receipt.index') }}">Receipt</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.contra.index') }}">Contra</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.journal-entries') }}">Journal Entries</a></li>
                        </ul>
                    </li>

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-gift fs-16 me-2"></i>
                            <span>Cash/Bank <br>Register</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.cash-book') }}">Cash Book</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.bank-book') }}">Bank Book</a></li>
                        </ul>
                    </li>

                    <!-- <li>
                        <a href="{{ route('main-branch.day-book.index') }}">
                            <i class="ti ti-book-2 fs-16 me-2"></i>
                            <span>Day Book</span>
                        </a>
                    </li> -->

                    <li class="submenu">
                        <a href="javascript:void(0);">
                            <i class="ti ti-circle-check-filled fs-16 me-2"></i>
                            <span>Payment Approval</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.payment-pending') }}">Pending</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.payment-approval') }}">Approval</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.payment-rejected') }}">Rejected</a></li>
                            <li><span class="submenu-line"></span><a href="{{ route('main-branch.payment-deleted') }}">Deleted</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.booking-balance.index') }}">
                            <i class="ti ti-credit-card fs-16 me-2"></i>
                            <span>Booking Balance</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.ladger.index') }}">
                            <i class="ti ti-file-text fs-16 me-2"></i>
                            <span>Ledger Report</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('main-branch.branch-ladger.index') }}">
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