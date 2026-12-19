<?php


namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {
        return view('broker.dashboard',);
    }

}
