<?php

namespace App\Http\Controllers\Employee\Hr; // <-- MUST match case

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('employee.hr.dashboard');
    }
}