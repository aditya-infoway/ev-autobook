<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Services\LeaveService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LeaveApprovalController extends Controller
{
    public function __construct(private LeaveService $leave)
    {
    }

    public function index()
    {
        return view('employee.hr.leave_approval');
    }

    public function data(Request $request)
    {
        $companyId = $this->companyId();
        $status = $request->input('status');

        $rows = DB::table('leaveapplication as l')
            ->join('leavetype as t', 't.id', '=', 'l.leaveTypeId')
            ->join('employee as e', 'e.id', '=', 'l.employeeId')
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->when($status, fn ($q) => $q->where('l.status', $status))
            ->orderByDesc('l.id')
            ->select('l.*', 't.leaveName', 'e.name as employeeName')
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'           => $r->id,
                'employeeName' => $r->employeeName,
                'leaveName'    => $r->leaveName,
                'fromDate'     => Carbon::parse($r->fromDate)->format('d-m-Y'),
                'toDate'       => Carbon::parse($r->toDate)->format('d-m-Y'),
                'dayType'      => $r->dayType,
                'totalDays'    => (float) $r->totalDays,
                'reason'       => $r->reason,
                'status'       => $r->status,
                'remark'       => $r->actionRemark,
                'isOwn'        => (int) $r->employeeId === (int) Session::get('employeeId'),
                'attachment'   => $r->attachment ? route('employee.hr.leave.attachment', $r->id) : null,
            ];
        });

        return response()->json(['data' => $data]);
    }

    // Approve / Reject / Cancel
    public function action(Request $request, $id)
    {
        $companyId = $this->companyId();

        $input = $request->validate([
            'action' => 'required|in:Approved,Rejected,Cancelled',
            'remark' => 'required_unless:action,Approved|nullable|string|max:500',
        ], [
            'remark.required_unless' => 'A remark is required to reject or cancel a leave application.',
        ]);

        // Transaction se pehle sirf employeeId nikalte hain, taaki andar pehla read lock wala ho
        $employeeId = LeaveApplication::where('id', $id)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->firstOrFail()->employeeId;

        DB::transaction(function () use ($id, $employeeId, $companyId, $input) {
            // Apply wale lock jaisa hi lock, fir fresh record
            Employee::where('id', $employeeId)->lockForUpdate()->first();
            $leave = LeaveApplication::where('id', $id)->lockForUpdate()->first();

            if ((int) $leave->employeeId === (int) Session::get('employeeId')) {
                $this->fail('You cannot take action on your own leave application.');
            }

            // Cancel sirf Approved par, Approve/Reject sirf Pending par
            $required = $input['action'] === 'Cancelled' ? 'Approved' : 'Pending';
            if ($leave->status !== $required) {
                $this->fail("This leave is now {$leave->status}. Please refresh the page.");
            }

            if ($input['action'] === 'Approved') {
                $type = LeaveType::where('companyId', $companyId)->findOrFail($leave->leaveTypeId);
                $profile = $this->leave->profile($companyId, $leave->employeeId);
                $year = $this->leave->year($leave->companyyearId);
                $balance = $this->leave->balance($companyId, $leave->employeeId, $type, $profile, $year);
                $days = (float) $leave->totalDays;

                if ($balance['entitled'] !== null && $balance['approved'] + $days > $balance['entitled']) {
                    $this->fail('The employee has insufficient leave balance.');
                }
            }

            $leave->update([
                'status'       => $input['action'],
                'actionBy'     => Session::get('employeeId'),
                'actionAt'     => now(),
                'actionRemark' => $input['remark'] ?? null,
            ]);
        });

        return response()->json(['success' => "Leave {$input['action']} successfully."]);
    }

    public function attachment($id)
    {
        $leave = LeaveApplication::where('id', $id)
            ->where('companyId', $this->companyId())
            ->where('delete', 0)
            ->firstOrFail();

        abort_unless($leave->attachment && Storage::disk('local')->exists($leave->attachment), 404);

        return Storage::disk('local')->download($leave->attachment);
    }

    private function companyId()
    {
        $companyId = Session::get('company_id');
        abort_unless($companyId && Session::get('employeeId'), 401);

        return $companyId;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['action' => $message]);
    }
}
