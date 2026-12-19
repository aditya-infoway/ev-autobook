<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureBranchLoggedIn;
use App\Http\Middleware\EnsureEmployeeLoggedIn;
use App\Http\Middleware\EmployeeRoleMiddleware;
use App\Http\Middleware\CompanyDBMiddleware;
use App\Http\Middleware\EnsureCompanySelected;
use App\Http\Middleware\EnsureModuleMode;
use App\Http\Middleware\EnsureRoleSelected;
use App\Http\Middleware\EnsureBrokerLoggedIn;
use App\Http\Middleware\EnsureFinanceLoggedIn;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'branch.auth'   => EnsureBranchLoggedIn::class,
            'employee.auth'   => EnsureEmployeeLoggedIn::class,
            'broker.auth'   => EnsureBrokerLoggedIn::class,
            'finance.auth'   => EnsureFinanceLoggedIn::class,
            'company.db'      => CompanyDBMiddleware::class,
            'company.selected'=> EnsureCompanySelected::class,
            'module.mode' => EnsureModuleMode::class,
            'role.selected'    => EnsureRoleSelected::class,
            'employee.role'   => EmployeeRoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
