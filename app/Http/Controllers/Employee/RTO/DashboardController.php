<?php


namespace App\Http\Controllers\Employee\RTO;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.rto.dashboard',);
    }

}
