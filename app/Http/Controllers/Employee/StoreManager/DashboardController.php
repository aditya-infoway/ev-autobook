<?php

namespace App\Http\Controllers\Employee\StoreManager;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.storemanager.dashboard');
    }

}
