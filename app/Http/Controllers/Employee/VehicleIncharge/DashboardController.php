<?php


namespace App\Http\Controllers\Employee\VehicleIncharge;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('employee.vehicleincharge.dashboard',);
    }

}
