<?php

namespace App\Http\Controllers\Employee\ServiceManager;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.servicemanager.dashboard',);
    }

}
