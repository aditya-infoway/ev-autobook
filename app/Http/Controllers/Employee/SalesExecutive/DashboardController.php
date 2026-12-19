<?php


namespace App\Http\Controllers\Employee\SalesExecutive;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.salesexecutive.dashboard',);
    }

}
