<!-- Header -->
<div class="header">
    <div class="main-header">
        <!-- Logo -->
        <div class="header-left active">
            <a href="{{ route('employee.hr.dashboard') }}" class="logo logo-normal">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
            <a href="{{ route('employee.hr.dashboard') }}" class="logo logo-white">
                <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
            </a>
            <a href="{{ route('employee.hr.dashboard') }}" class="logo-small">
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
                <a href="javascript:void(0);" class="dropdown-toggle nav-link select-store" data-bs-toggle="dropdown">
                    <span class="user-info">
                        <span class="user-letter">
                            <img src="{{ asset('assets/img/store/store-01.png') }}" alt="Store Logo" class="img-fluid">
                        </span>
                        <span class="user-detail">
                            <span class="user-name">Main Branch</span>
                        </span>
                    </span>
                </a>
            </li>

            <li class="nav-item dropdown has-arrow main-drop select-store-dropdown nav-searchinputs d-flex">
                <input type="text" class="form-control require-feild" placeholder="Party, Q.No, M.No" id="search"
                    name="search">
                <button class="btn btn-primary ms-2"><i class="fa-solid fa-magnifying-glass"></i></button>
            </li>

            <li>
                <div class="capsule-group">
                    <input type="radio" id="dateHeader1" name="dateHeader" checked>
                    <label for="optionC" id="headerDateSpan"><i class="ti ti-calendar"></i>11-12-2025</label>

                    <input type="radio" id="dateHeader2" name="dateHeader">
                    <label for="optionD" id="headerTimeSpan"><i class="ti ti-clock"></i> 06:48 PM</label>
                </div>
            </li>

            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen">
                    <i class="ti ti-maximize"></i>
                </a>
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
                            <h6 class="fw-medium">{{ session('employeeName', 'Employee') }}</h6>
                            <p>HR</p>
                        </div>
                    </div>
                    <a class="dropdown-item" href="{{ route('profile.index') }}"><i
                            class="ti ti-user-circle me-2"></i>My Profile</a>
                    <hr class="my-2">
                    <a class="dropdown-item" href="{{ route('employee.leave.index') }}"><i
                            class="ti ti-calendar-user me-2"></i>Leave</a>
                    @include('employee.partials.policy_link')
                    <a class="dropdown-item" href="{{ route('employee.attendance.index') }}"><i
                            class="ti ti-calendar-check me-2"></i>Attendance</a>
                    <a class="dropdown-item" href="{{ route('employee.helpdesk.index') }}">
                        <i class="ti ti-headset me-2"></i>Help Desk
                    </a>
                    <a class="dropdown-item" href="{{ route('employee.expense.index') }}">
                        <i class="ti ti-receipt me-2"></i>Expense
                    </a>
                    <hr class="my-2">
                    <a class="dropdown-item logout pb-0" href="{{ route('employee.logout') }}"><i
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
                <a class="dropdown-item" href="{{ route('profile.index') }}"><i class="ti ti-user-circle me-2"></i>My
                    Profile</a>
                <hr class="my-2">
                <a class="dropdown-item" href="{{ route('employee.leave.index') }}"><i
                        class="ti ti-calendar-user me-2"></i>Leave</a>
                @include('employee.partials.policy_link')
                <a class="dropdown-item" href="{{ route('employee.attendance.index') }}"><i
                        class="ti ti-calendar-check me-2"></i>Attendance</a>
                <a class="dropdown-item" href="{{ route('employee.helpdesk.index') }}">
                    <i class="ti ti-headset me-2"></i>Help Desk
                </a>
                <a class="dropdown-item" href="{{ route('employee.expense.index') }}">
                    <i class="ti ti-receipt me-2"></i>Expense
                </a>
                <hr class="my-2">
                <a class="dropdown-item logout pb-0" href="{{ route('employee.logout') }}"><i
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
        <a href="{{ route('employee.hr.dashboard') }}" class="logo logo-normal">
            <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
        </a>
        <a href="{{ route('employee.hr.dashboard') }}" class="logo logo-white">
            <img src="{{ asset('assets/img/logo-main.png') }}" alt="Img">
        </a>
        <a href="{{ route('employee.hr.dashboard') }}" class="logo-small">
            <img src="{{ asset('assets/img/favicon.png') }}" alt="Img">
        </a>
        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->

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
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.dashboard') }}">Dashboard</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="ti ti-calendar-cog fs-16 me-2"></i>
                        <span>Leave Master</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.leavetype.index') }}">Leave</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('employee.hr.leave-balance.index') }}"
                        class="{{ request()->routeIs('employee.hr.leave-balance.index') ? 'active' : '' }}">
                        <i class="ti ti-report-analytics fs-16 me-2"></i>
                        <span>Leave Balance Report</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('employee.hr.day-wise') }}" class="{{ request()->routeIs('employee.hr.day-wise') ? 'active' : '' }}">
                        <i class="ti ti-calendar-stats fs-16 me-2"></i>
                        <span>Employee Day Wise Master</span>
                    </a>
                </li>


                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="ti ti-users fs-16 me-2"></i>
                        <span>Employee</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.interview.index') }}">Employee Interview</a></li>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.register.list') }}">Employee Register</a></li>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.monthly-overview.index') }}">Employee Overview</a></li>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.payroll.index') }}">Monthly Payroll</a></li>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.overtime.penalty.index') }}">Overtime & Penalties
                                Report</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="ti ti-calendar-check fs-16 me-2"></i>
                        <span>Attendance</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><span class="submenu-line"></span><a
                                href="{{ route('employee.hr.attendance.day.index') }}">Attendance Day</a></li>
                        <li>
                            <span class="submenu-line"></span>
                            <a href="{{ route('employee.announcement-comming-soon') }}">
                                Attendance Register
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="ti ti-calendar-x fs-16 me-2"></i>
                        <span>Leave Approval</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><span class="submenu-line"></span><a href="{{ route('employee.hr.leave.index') }}">Leave
                                Approval</a></li>
                    </ul>
                </li>

                {{-- Help Desk --}}
                <li class="submenu">
                    <a href="javascript:void(0);"
                        class="{{ request()->routeIs('employee.hr.helpdesk.*') ? 'subdrop active' : '' }}">
                        <i class="ti ti-headset fs-16 me-2"></i>
                        <span>Help Desk</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul>
                        <li>
                            <span class="submenu-line"></span>
                            <a href="{{ route('employee.hr.helpdesk.index') }}"
                                class="{{ request()->routeIs('employee.hr.helpdesk.index') ? 'active' : '' }}">
                                Employee Tickets
                            </a>
                        </li>

                        <li>
                            <span class="submenu-line"></span>
                            <a href="{{ route('employee.hr.helpdesk.type.index') }}"
                                class="{{ request()->routeIs('employee.hr.helpdesk.type.index') ? 'active' : '' }}">
                                Ticket Type Master
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('employee.hr.attendance-setting.index') }}">
                        <i class="ti ti-settings fs-16 me-2"></i>
                        <span>Attendance Setting</span>
                    </a>
                </li>

                <li class="submenu">
                    <a href="javascript:void(0);"
                        class="{{ request()->routeIs('employee.hr.policy.*') ? 'subdrop active' : '' }}">
                        <i class="ti ti-files fs-16 me-2"></i>
                        <span>Policy Document</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><span class="submenu-line"></span><a
                                class="{{ request()->routeIs('employee.hr.policy.categories') ? 'active' : '' }}"
                                href="{{ route('employee.hr.policy.categories') }}">Policy Category</a></li>
                        <li><span class="submenu-line"></span><a
                                class="{{ request()->routeIs('employee.hr.policy.create') ? 'active' : '' }}"
                                href="{{ route('employee.hr.policy.create') }}">Create Policy</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="#" class="{{ request()->routeIs('employee.hr.documents.index*', 'employee.hr.documents.categories') ? 'subdrop active' : '' }}">
                        <i class="ti ti-folder-open fs-16 me-2"></i><span>Document Center</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        @foreach(['categories' => 'Document Category', 'index' => 'Create Document'] as $page => $label)
                            <li><span class="submenu-line"></span>
                                <a class="{{ request()->routeIs('employee.hr.documents.'.$page.'*') ? 'active' : '' }}"
                                   href="{{ route('employee.hr.documents.'.$page) }}">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li>
                    <a href="{{ route('employee.hr.documents.salary') }}" class="{{ request()->routeIs('employee.hr.documents.salary*') ? 'active' : '' }}">
                        <i class="ti ti-file-invoice fs-16 me-2"></i><span>Salary Slip Maker</span>
                    </a>
                </li>

                {{-- ANNOUNCEMENTS --}}
                <li class="submenu">
                    <a href="javascript:void(0);"
                        class="{{ request()->routeIs('employee.hr.announcements.*') ? 'subdrop active' : '' }}">
                        <i class="ti ti-speakerphone fs-16 me-2"></i>
                        <span>Announcements</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul>
                        <li>
                            <span class="submenu-line"></span>
                            <a class="{{ request()->routeIs('employee.hr.announcements.category') ? 'active' : '' }}"
                                href="{{ route('employee.hr.announcements.category') }}">
                                Create Category
                            </a>
                        </li>

                        <li>
                            <span class="submenu-line"></span>
                            <a class="{{ request()->routeIs('employee.hr.announcements.index') ? 'active' : '' }}"
                                href="{{ route('employee.hr.announcements.index') }}">
                                Create Announcements
                            </a>
                        </li>
                    </ul>
                </li>


                {{-- EXPENSE --}}
                <li class="submenu">
                    <a href="javascript:void(0);"
                        class="{{ request()->routeIs('employee.hr.expense.*') || request()->routeIs('employee.hr.expense-register.*') ? 'subdrop active' : '' }}">

                        <i class="ti ti-receipt fs-16 me-2"></i>
                        <span>Expense</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul>
                        <li>
                            <span class="submenu-line"></span>
                            <a class="{{ request()->routeIs('employee.hr.expense.index') ? 'active' : '' }}"
                                href="{{ route('employee.hr.expense.index') }}">
                                Expense Master
                            </a>
                        </li>

                        <li>
                            <span class="submenu-line"></span>
                            <a class="{{ request()->routeIs('employee.hr.expense-register.*') ? 'active' : '' }}"
                                href="{{ route('employee.hr.expense-register.index') }}">
                                Expense Register
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('employee.logout') }}" class="text-primary" style="padding-left: 0px;">
                        <i class="ti ti-logout fs-16 me-2"></i>
                        <span class="text-primary">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->
