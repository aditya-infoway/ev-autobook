<?php

namespace App\Http\Controllers\Employee\WorkShopManager;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.workshopmanager.dashboard',);
    }

}
