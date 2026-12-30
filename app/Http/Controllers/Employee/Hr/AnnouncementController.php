<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;

class AnnouncementController extends Controller
{
    public function category()
    {
        return view('employee.hr.announcement_category');
    }

    public function announcements()
    {
        return view('employee.hr.announcements');
    }
}