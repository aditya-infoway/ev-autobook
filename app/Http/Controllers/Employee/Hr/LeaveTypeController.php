<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class LeaveTypeController extends Controller
{
    public function index()
    {
        return view('employee.hr.leave_type');
    }

    public function data()
    {
        return response()->json([
            'data' => LeaveType::where('companyId', $this->companyId())
                ->where('delete', 0)->orderBy('leaveName')->get(),
        ]);
    }

    // Add + Update
    public function store(Request $request)
    {
        $companyId = $this->companyId();
        $id = $request->input('id');

        $data = $request->validate([
            'leaveName'          => 'required|string|max:100',
            'leaveCode'          => [
                'required', 'string', 'max:10',
                Rule::unique('leavetype', 'leaveCode')
                    ->where('companyId', $companyId)->where('delete', 0)->ignore($id),
            ],
            'isPaid'             => 'required|boolean',
            'isLimited'          => 'required|boolean',
            'daysPerYear'        => 'required|numeric|between:0,366',
            'proRata'            => 'required|boolean',
            'allowHalfDay'       => 'required|boolean',
            'sandwichRule'       => 'required|boolean',
            'maxConsecutiveDays' => 'required|integer|between:0,366',
            'minNoticeDays'      => 'required|integer|between:0,366',
            'backDateDays'       => 'required|integer|between:0,366',
            'documentAfterDays'  => 'required|integer|between:0,366',
            'gender'             => 'required|in:All,Male,Female',
            'status'             => 'required|boolean',
        ]);

        if ($id) {
            LeaveType::where('companyId', $companyId)->where('delete', 0)->findOrFail($id)->update($data);
        } else {
            LeaveType::create($data + ['companyId' => $companyId]);
        }

        return response()->json(['success' => 'Leave type saved successfully.']);
    }

    public function destroy($id)
    {
        LeaveType::where('companyId', $this->companyId())->findOrFail($id)->update(['delete' => 1]);

        return response()->json(['success' => 'Leave type deleted successfully.']);
    }

    // Common leave types ek click me. Din apni company policy / state law ke hisab se badlein.
    public function defaults()
    {
        $companyId = $this->companyId();

        $base = [
            'isPaid' => 1, 'isLimited' => 1, 'proRata' => 1, 'allowHalfDay' => 1, 'sandwichRule' => 0,
            'maxConsecutiveDays' => 0, 'minNoticeDays' => 0, 'backDateDays' => 0,
            'documentAfterDays' => 0, 'gender' => 'All', 'status' => 1,
        ];

        $types = [
            ['leaveName' => 'Casual Leave', 'leaveCode' => 'CL', 'daysPerYear' => 12, 'maxConsecutiveDays' => 3],
            ['leaveName' => 'Sick Leave', 'leaveCode' => 'SL', 'daysPerYear' => 12, 'backDateDays' => 7, 'documentAfterDays' => 2],
            ['leaveName' => 'Earned Leave', 'leaveCode' => 'EL', 'daysPerYear' => 15, 'allowHalfDay' => 0, 'minNoticeDays' => 7],
            ['leaveName' => 'Maternity Leave', 'leaveCode' => 'ML', 'daysPerYear' => 182, 'gender' => 'Female', 'proRata' => 0, 'allowHalfDay' => 0, 'sandwichRule' => 1, 'documentAfterDays' => 1, 'backDateDays' => 7],
            ['leaveName' => 'Paternity Leave', 'leaveCode' => 'PL', 'daysPerYear' => 5, 'gender' => 'Male', 'proRata' => 0, 'allowHalfDay' => 0, 'backDateDays' => 7],
            ['leaveName' => 'Leave Without Pay', 'leaveCode' => 'LWP', 'daysPerYear' => 0, 'isPaid' => 0, 'isLimited' => 0],
        ];

        foreach ($types as $type) {
            $exists = LeaveType::where('companyId', $companyId)->where('delete', 0)
                ->where('leaveCode', $type['leaveCode'])->exists();

            if (!$exists) {
                LeaveType::create($type + $base + ['companyId' => $companyId]);
            }
        }

        return response()->json(['success' => 'Default leave types added successfully.']);
    }

    private function companyId()
    {
        $companyId = Session::get('company_id');
        abort_unless($companyId && Session::get('employeeId'), 401);

        return $companyId;
    }
}
