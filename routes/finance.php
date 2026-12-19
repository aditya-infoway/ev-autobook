<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Finance\LoginController;
use App\Http\Controllers\Finance\UsercompanyController;
use App\Http\Controllers\Finance\DashboardController;
use App\Http\Controllers\Finance\LeadController;
use App\Http\Controllers\FinanceSchemeController;

/*
|--------------------------------------------------------------------------
| Finance Login (NO middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('finance')->group(function () {

    Route::get('/', [LoginController::class, 'showSigninForm'])
        ->name('finance.login');

    Route::get('/login', [LoginController::class, 'showSigninForm']);

    Route::post('/login', [LoginController::class, 'signin'])
        ->name('finance.login.submit');

    Route::get('/logout', [LoginController::class, 'logout'])
        ->name('finance.logout');
});

/*
|--------------------------------------------------------------------------
| Finance Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'finance.auth',
    \App\Http\Middleware\EnsureFinanceLoggedIn::class,
])->group(function () {

    // select company
    Route::get('/finance/select-company', [UsercompanyController::class, 'selectCompany'])->name('finance.select-company');
    Route::post('/finance/select-year', [UsercompanyController::class, 'selectYear'])->name('finance.select-year');

    Route::middleware([\App\Http\Middleware\EnsureCompanySelected::class])->group(function () {

        Route::view('/comming-soon', 'finance.comming_soon')->name('comming-soon');
        // select role
        Route::prefix('finance')
        ->name('finance.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::get('/get-finance-scheme/{id}', [FinanceSchemeController::class, 'getFinanceSchemeData'])->name('get-finance-scheme');

            Route::get('/pending-finance-lead', [LeadController::class, 'index'])->name('pending-finance-lead');
            Route::get('/pending-finance-lead/data', [LeadController::class, 'getData'])->name('pending-finance-lead.data');
            Route::get('/pending-finance-lead/details/{id}', [LeadController::class, 'details'])->name('pending-finance-lead.details');
            Route::post('/pending-finance-lead/store', [LeadController::class, 'store'])->name('pending-finance-lead.store');

        });

    });

});
