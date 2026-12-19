<?php


namespace App\Http\Controllers\Employee\Accountant;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.accountant.dashboard',);
    }

}
