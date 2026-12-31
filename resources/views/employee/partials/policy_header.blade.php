<div class="header d-flex align-items-center justify-content-between px-3">
    <img src="{{ asset('assets/img/logo-main.png') }}" width="144" alt="AutoBook">
    <div class="dropdown">
        <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ti ti-user-circle fs-20"></i> Profile
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <span class="dropdown-header">{{ session('employeeName', 'Employee') }}</span>
            @include('employee.partials.policy_link')
            <a class="dropdown-item text-danger" href="{{ route('employee.logout') }}"><i class="ti ti-logout me-2"></i>Logout</a>
        </div>
    </div>
</div>
