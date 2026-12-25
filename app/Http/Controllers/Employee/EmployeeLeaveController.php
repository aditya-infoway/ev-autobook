<?php

namespace App\Http\Controllers\Employee;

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

class EmployeeLeaveController extends Controller
{
    public function __construct(private LeaveService $leave)
    {
    }

    public function index()
    {
        return view('employee.leave');
    }

    // Balance + history
    public function data()
    {
        [$companyId, $employeeId] = $this->auth();
        $year = $this->leave->year(Session::get('companyyearId'));
        $profile = $this->leave->profile($companyId, $employeeId);

        // $balances = $this->leave->types($companyId, $profile)->map(fn ($t) => [
        //     'id'           => $t->id,
        //     'name'         => $t->leaveName,
        //     'code'         => $t->leaveCode,
        //     'allowHalfDay' => (bool) $t->allowHalfDay,
        // ] + $this->leave->balance($companyId, $employeeId, $t, $profile, $year));

        $balances = $this->leave->types($companyId, $profile)->map(fn ($t) => [
            'id'           => $t->id,
            'name'         => $t->leaveName,
            'code'         => $t->leaveCode,
            'isPaid'       => (bool) $t->isPaid,
            'isLimited'    => (bool) $t->isLimited,
            'allowHalfDay' => (bool) $t->allowHalfDay,
        ] + $this->leave->balance($companyId, $employeeId, $t, $profile, $year));

        $history = DB::table('leaveapplication as l')
            ->join('leavetype as t', 't.id', '=', 'l.leaveTypeId')
            ->where('l.companyId', $companyId)
            ->where('l.employeeId', $employeeId)
            ->where('l.companyyearId', $year->id)
            ->where('l.delete', 0)
            ->orderByDesc('l.id')
            ->select('l.*', 't.leaveName')
            ->get()
            ->map(fn ($r) => [
                'id'         => $r->id,
                'leaveName'  => $r->leaveName,
                'fromDate'   => Carbon::parse($r->fromDate)->format('d-m-Y'),
                'toDate'     => Carbon::parse($r->toDate)->format('d-m-Y'),
                'dayType'    => $r->dayType,
                'totalDays'  => (float) $r->totalDays,
                'reason'     => $r->reason,
                'status'     => $r->status,
                'remark'     => $r->actionRemark,
                'attachment' => $r->attachment ? route('employee.leave.attachment', $r->id) : null,
            ]);

        return response()->json(['balances' => $balances, 'history' => $history]);
    }

    // Form me "kitne din" dikhane ke liye
    public function preview(Request $request)
    {
        [$companyId, $employeeId] = $this->auth();

        $input = $request->validate([
            'leaveTypeId' => 'required|integer',
            'fromDate'    => 'required|date_format:d-m-Y',
            'toDate'      => 'required|date_format:d-m-Y',
            'dayType'     => 'required|in:full,first_half,second_half',
        ]);

        [$type, $from, $to, $profile] = $this->resolve($companyId, $employeeId, $input);

        return response()->json([
            'days' => $this->leave->countDays($companyId, $profile, $type, $from, $to, $input['dayType']),
        ]);
    }

    public function store(Request $request)
    {
        [$companyId, $employeeId] = $this->auth();

        $input = $request->validate([
            'leaveTypeId' => 'required|integer',
            'fromDate'    => 'required|date_format:d-m-Y',
            'toDate'      => 'required|date_format:d-m-Y',
            'dayType'     => 'required|in:full,first_half,second_half',
            'reason'      => 'required|string|max:1000',
            'attachment'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = null;

        try {
            DB::transaction(function () use ($request, $input, $companyId, $employeeId, &$path) {
                // Lock: ek employee ki do request ek saath balance cross na kare
                Employee::where('id', $employeeId)->lockForUpdate()->first();

                [$type, $from, $to, $profile] = $this->resolve($companyId, $employeeId, $input);
                $year = $this->leave->year(Session::get('companyyearId'));
                $dayType = $input['dayType'];

                if ($from->lt(Carbon::parse($year->startDate)->startOfDay())
                    || $to->gt(Carbon::parse($year->endDate)->startOfDay())) {
                    $this->fail('fromDate', 'Leave dates must fall within the current company year.');
                }
                if ($from->lt(today()->subDays($type->backDateDays))) {
                    $this->fail('fromDate', "Leave applications cannot be submitted more than {$type->backDateDays} days in advance of the allowed backdate period.");
                }
                if ($type->minNoticeDays && $from->lt(today()->addDays($type->minNoticeDays))) {
                    $this->fail('fromDate', "This leave must be applied for at least {$type->minNoticeDays} days in advance.");
                }

                $days = $this->leave->countDays($companyId, $profile, $type, $from, $to, $dayType);

                if ($days <= 0) {
                    $this->fail('fromDate', 'The selected dates fall on a weekly off or holiday. Please select valid working dates.');
                }
                if ($type->maxConsecutiveDays && $days > $type->maxConsecutiveDays) {
                    $this->fail('toDate', "You can apply for a maximum of {$type->maxConsecutiveDays} consecutive days at a time.");
                }
                if ($type->documentAfterDays && $days > $type->documentAfterDays && !$request->hasFile('attachment')) {
                    $this->fail('attachment', "A supporting document is required for leave exceeding {$type->documentAfterDays} days.");
                }

                $overlap = LeaveApplication::where('companyId', $companyId)
                    ->where('employeeId', $employeeId)
                    ->where('delete', 0)
                    ->whereIn('status', ['Pending', 'Approved'])
                    ->where('fromDate', '<=', $to->toDateString())
                    ->where('toDate', '>=', $from->toDateString())
                    ->get()
                    // Same din first half + second half allowed hai
                    ->reject(fn ($a) => $dayType !== 'full' && $a->dayType !== 'full' && $a->dayType !== $dayType);

                if ($overlap->isNotEmpty()) {
                    $this->fail('fromDate', 'A leave application already exists for the selected dates.');
                }

                $balance = $this->leave->balance($companyId, $employeeId, $type, $profile, $year);

                if ($balance['available'] !== null && $days > $balance['available']) {
                    $this->fail('leaveTypeId', "Insufficient leave balance. Available balance: {$balance['available']} days.");
                }

                if ($request->hasFile('attachment')) {
                    // Private storage: medical document public URL par nahi jayega
                    $path = $request->file('attachment')->store("leave/{$companyId}", 'local');
                }

                LeaveApplication::create([
                    'companyId'     => $companyId,
                    'branchId'      => Session::get('branch_id', 0),
                    'companyyearId' => $year->id,
                    'employeeId'    => $employeeId,
                    'leaveTypeId'   => $type->id,
                    'fromDate'      => $from->toDateString(),
                    'toDate'        => $to->toDateString(),
                    'dayType'       => $dayType,
                    'totalDays'     => $days,
                    'isPaid'        => $type->isPaid,
                    'reason'        => $input['reason'],
                    'attachment'    => $path,
                    'status'        => 'Pending',
                ]);
            });
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        return response()->json(['success' => 'Leave application submitted successfully. Awaiting HR approval.']);
    }

    // Employee sirf apni Pending leave cancel kar sakta hai
    public function cancel($id)
    {
        [$companyId, $employeeId] = $this->auth();

        $done = LeaveApplication::where('id', $id)
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('delete', 0)
            ->where('status', 'Pending')
            ->update(['status' => 'Cancelled']);

        if (!$done) {
            return response()->json(['message' => 'Only pending leave applications can be cancelled.'], 422);
        }

        return response()->json(['success' => 'Leave application cancelled successfully.']);
    }

    public function attachment($id)
    {
        [$companyId, $employeeId] = $this->auth();

        $leave = LeaveApplication::where('id', $id)
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('delete', 0)
            ->firstOrFail();

        abort_unless($leave->attachment && Storage::disk('local')->exists($leave->attachment), 404);

        return Storage::disk('local')->download($leave->attachment);
    }

    private function auth(): array
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
        abort_unless($companyId && $employeeId, 401);

        $active = Employee::where('id', $employeeId)->where('companyId', $companyId)
            ->where('delete', 0)->where('status', 1)->exists();
        abort_unless($active, 403, 'Your account is not active.');

        return [$companyId, $employeeId];
    }

    private function resolve($companyId, $employeeId, array $input): array
    {
        $profile = $this->leave->profile($companyId, $employeeId);

        $type = LeaveType::where('id', $input['leaveTypeId'])
            ->where('companyId', $companyId)
            ->where('delete', 0)->where('status', 1)->first();

        if (!$type || !$this->leave->eligible($type, $profile)) {
            $this->fail('leaveTypeId', 'Please select a valid leave type.');
        }

        $from = Carbon::createFromFormat('!d-m-Y', $input['fromDate']);
        $to = Carbon::createFromFormat('!d-m-Y', $input['toDate']);

        if ($to->lt($from)) {
            $this->fail('toDate', 'The To Date cannot be earlier than the From Date.');
        }
        if ($from->diffInDays($to) > 366) {
            $this->fail('toDate', 'The selected date range cannot exceed 366 days.');
        }
        if ($input['dayType'] !== 'full' && (!$type->allowHalfDay || !$from->equalTo($to))) {
            $this->fail('dayType', 'Half-day leave is allowed only for a single date and eligible leave types.');
        }

        return [$type, $from, $to, $profile];
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
