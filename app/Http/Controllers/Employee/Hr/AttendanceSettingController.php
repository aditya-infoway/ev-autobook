<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AttendanceSettingController extends Controller
{
    public function index()
    {
        return view('employee.hr.attendance_setting');
    }

    public function data()
    {
        return response()->json([
            'data' => AttendanceSetting::where('companyId', $this->companyId())
                ->where('delete', 0)
                ->orderBy('id', 'desc')
                ->first(),
        ]);
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();
        $id = $request->input('id');

        $data = $request->validate([
            'overtimeType' => 'required|in:Fixed Per Hour Pay,Percentage Per Hour Pay',
            'overtimePayPerHour' => 'required|numeric|min:0',
            'overtimeBufferPeriod' => 'required|integer|min:0',
            'overtimePeriod' => 'required|integer|in:15,30,45,60',

            'lateComingPenalty' => 'required|boolean',
            'lateComingAllowedDays' => 'required|integer|min:0',
            'latePenaltyPeriod' => 'required|in:Fixed Penalty Per Day,Percentage Per Day',
            'latePerDayPenalty' => 'required|numeric|min:0',

            // 'workingHourType' => 'required|in:Fixed,Flexible',
        ]);

        if ($id) {
            AttendanceSetting::where('companyId', $companyId)
                ->where('delete', 0)
                ->findOrFail($id)
                ->update($data);
        } else {
            AttendanceSetting::create($data + [
                'companyId' => $companyId,
                'delete' => 0,
                'status' => 1,
            ]);
        }

        return response()->json([
            'success' => 'Attendance setting saved successfully.',
        ]);
    }

    private function companyId()
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId && Session::get('employeeId'), 401);

        return $companyId;
    }
}
