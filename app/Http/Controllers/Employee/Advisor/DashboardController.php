<?php

namespace App\Http\Controllers\Employee\Advisor;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.advisor.dashboard',);
    }

}
