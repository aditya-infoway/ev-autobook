<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Broker\LoginController;
use App\Http\Controllers\Broker\UsercompanyController;
use App\Http\Controllers\Broker\DashboardController;
use App\Http\Controllers\Broker\LeadController;
use App\Http\Controllers\Broker\ProfileController;
use App\Http\Controllers\UseraccountController;

/*
|--------------------------------------------------------------------------
| Broker Login (NO middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('broker')->group(function () {

    Route::get('/', [LoginController::class, 'showSigninForm'])
        ->name('broker.login');

    Route::get('/login', [LoginController::class, 'showSigninForm']);

    Route::post('/login', [LoginController::class, 'signin'])
        ->name('broker.login.submit');

    Route::get('/logout', [LoginController::class, 'logout'])
        ->name('broker.logout');
});

/*
|--------------------------------------------------------------------------
| Broker Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware([
    'broker.auth',
    \App\Http\Middleware\EnsureBrokerLoggedIn::class,
])->group(function () {

    // select company
    Route::get('/broker/select-company', [UsercompanyController::class, 'selectCompany'])->name('broker.select-company');
    Route::post('/broker/select-year', [UsercompanyController::class, 'selectYear'])->name('broker.select-year');

    Route::middleware([\App\Http\Middleware\EnsureCompanySelected::class])->group(function () {

        Route::view('/comming-soon', 'broker.comming_soon')->name('comming-soon');
        // select role
        Route::prefix('broker')
        ->name('broker.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // profile
            Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
            Route::post('/profile-update', [ProfileController::class, 'update'])->name('profile.update');

            Route::get('/create-account/group-account-list/{id}', [UseraccountController::class, 'getGroupAccountListBroker'])->name('create-account.group-account-list');
            
            // exchange-lead
            Route::get('/exchange-lead', [LeadController::class, 'index'])->name('exchange-lead');
            Route::get('/exchange-lead/data', [LeadController::class, 'getData'])->name('exchange-lead.data');
            Route::get('/exchange-lead/details/{id}', [LeadController::class, 'details'])->name('exchange-lead.details');
            Route::post('/exchange-lead/store', [LeadController::class, 'store'])->name('exchange-lead.store');

        });

    });

});
