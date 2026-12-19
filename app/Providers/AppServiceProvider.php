<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::middleware('web')->group(function () {
            require base_path('routes/branch.php');
            require base_path('routes/main_branch.php');
            require base_path('routes/employee.php');
            require base_path('routes/broker.php');
            require base_path('routes/finance.php');
        });
    }
}
