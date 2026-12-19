// app/Http/Kernel.php

class Kernel extends HttpKernel
{
    // ...

    protected $routeMiddleware = [
        // existing middleware...
        'user.loggedin' => \App\Http\Middleware\EnsureUserLoggedIn::class,
        'company.db' => \App\Http\Middleware\CompanyDBMiddleware::class,
        'company.selected' => \App\Http\Middleware\EnsureCompanySelected::class,
        'branch.auth' => \App\Http\Middleware\EnsureBranchLoggedIn::class,
        'employee.auth' => \App\Http\Middleware\EnsureEmployeeLoggedIn::class,
        'broker.auth' => \App\Http\Middleware\EnsureBrokerLoggedIn::class,
        'finance.auth' => \App\Http\Middleware\EnsureFinanceLoggedIn::class,
        'employee.role' => \App\Http\Middleware\EmployeeRoleMiddleware::class,
        'module.mode' => \App\Http\Middleware\EnsureModuleMode::class,
        'role.selected'   => \App\Http\Middleware\EnsureRoleSelected::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        $schedule->command('send:service-reminders')
            ->dailyAt('09:00')
            ->timezone('Asia/Kolkata');
    }
}
