<?php

namespace App\Http\Controllers\Employee\Mechanical;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.mechanical.dashboard');
    }

}
