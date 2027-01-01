<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use App\Models\Festival;
use Carbon\Carbon;
use App\Services\LeaveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveBalanceReportController extends Controller
{
    public function __invoke(Request $request, LeaveService $leave)
    {
        $company = session('company_id');
        abort_unless($company && session('employeeId'), 401);

        $year = DB::table('companyyear as y')
            ->join('usercompany as c', 'c.id', '=', 'y.usercompanyId')
            ->where('c.companyId', $company)->where('y.id', session('companyyearId'))
            ->where('y.delete', 0)->first(['y.id', 'y.startDate', 'y.endDate']);
        abort_unless($year, 403, 'Select a company and financial year first.');


        $min = Carbon::parse($year->startDate)->toDateString();
        $max = Carbon::parse($year->endDate)->toDateString();
        $filters = $request->validate([
            'per_page' => 'sometimes|integer|in:10,25,50,100',
            'page' => 'sometimes|integer|min:1',
            'q' => 'nullable|string|max:100',
            'branch' => 'nullable|integer|min:0',
            'role' => 'nullable|integer|min:1',
            'type' => 'nullable|integer|min:1',
            'activity' => 'nullable|in:Approved,Pending,None',
            'from' => ['sometimes', 'date_format:Y-m-d', "after_or_equal:$min", "before_or_equal:$max"],
            'to' => ['sometimes', 'date_format:Y-m-d', "after_or_equal:$min", "before_or_equal:$max"],
        ]);
        $search = trim($filters['q'] ?? '');
        $from = $filters['from'] ?? $min;
        $to = $filters['to'] ?? $max;
        abort_if($from > $to, 422, 'Choose an end date on or after the start date.');
        $filtered = $from !== $min || $to !== $max;

        $allTypes = LeaveType::where('companyId', $company)->where('delete', 0)
            ->orderBy('leaveName')->orderBy('id')->get();

        $types = empty($filters['type']) ? $allTypes : $allTypes->where('id', $filters['type']);
        $staff = DB::table('employee as e')
            ->leftJoin('role as r', 'r.id', '=', 'e.roleId')
            ->leftJoin('branch as b', fn($join) => $join->on('b.id', '=', 'e.branchId')->where('b.companyId', $company))
            ->where('e.companyId', $company)
            ->where('e.delete', 0)
            ->whereExists(function ($query) use ($company) {
                $query->select(DB::raw(1))
                    ->from('employeeregister as er')
                    ->whereColumn('er.employeeId', 'e.id')
                    ->where('er.companyId', $company)
                    ->where('er.employeeSource', 'employee')
                    ->where('er.delete', 0);
            });
        $roles = (clone $staff)->whereNotNull('r.id')->distinct()->orderBy('r.roleName')->pluck('r.roleName', 'r.id');
        $branches = (clone $staff)->distinct()->orderBy('b.branchName')->pluck('b.branchName', 'b.id');
        if (isset($filters['branch'])) {
            (int) $filters['branch'] === 0 ? $staff->whereNull('b.id') : $staff->where('b.id', $filters['branch']);
        }
        if (!empty($filters['activity'])) {
            $activity = $filters['activity'];
            $matching = DB::table('leaveapplication')->select('employeeId')
                ->where('companyId', $company)->where('companyyearId', $year->id)
                ->where('delete', 0)->whereIn('leaveTypeId', $types->pluck('id'))
                ->where('fromDate', '<=', $to)->where('toDate', '>=', $from)
                ->whereIn('status', $activity === 'None' ? ['Approved', 'Pending'] : [$activity]);
            $staff->whereIn('e.id', $matching, 'and', $activity === 'None');
        }
        $employees = $staff
            ->when($filters['role'] ?? null, fn($query, $role) => $query->where('e.roleId', $role))
            ->when($search !== '', fn($query) => $query->where(
                fn($where) =>
                $where->where('e.name', 'like', "%{$search}%")->orWhere('r.roleName', 'like', "%{$search}%")
            ))
            ->orderBy('e.name')->orderBy('e.id')
            ->paginate($filters['per_page'] ?? 10, ['e.id', 'e.name', 'r.roleName', 'b.branchName'])->withQueryString();

        // Batch only the employees on this page, matching LeaveService::profile().
        $ids = $employees->pluck('id');
        $profiles = DB::table('employeeregister')
            ->whereIn('id', DB::table('employeeregister')->selectRaw('MAX(id)')
                ->where('companyId', $company)->where('employeeSource', 'employee')
                ->where('delete', 0)->whereIn('employeeId', $ids)->groupBy('employeeId'))
            ->get(['employeeId', 'gender', 'joiningDate', 'weeklyOff'])->keyBy('employeeId');

        $applications = DB::table('leaveapplication')
            ->where('companyId', $company)->where('companyyearId', $year->id)
            ->where('delete', 0)->whereIn('employeeId', $ids)
            ->whereIn('status', ['Approved', 'Pending']);
        $usage = (clone $applications)
            ->selectRaw("employeeId, leaveTypeId,
                SUM(CASE WHEN status = 'Approved' THEN totalDays ELSE 0 END) AS usedDays,
                SUM(CASE WHEN status = 'Pending' THEN totalDays ELSE 0 END) AS heldDays")
            ->groupBy('employeeId', 'leaveTypeId')->get()
            ->keyBy(fn($row) => $row->employeeId . ':' . $row->leaveTypeId);

        // Keep the annual balance intact when filtering approved usage.
        $period = [];
        if ($filtered) {
            $holidays = null;
            $byId = $types->keyBy('id');
            $rows = $applications->where('status', 'Approved')
                ->where('fromDate', '<=', $to)->where('toDate', '>=', $from)
                ->get(['employeeId', 'leaveTypeId', 'fromDate', 'toDate', 'dayType', 'totalDays']);
            foreach ($rows as $row) {
                $type = $byId->get($row->leaveTypeId);
                if (!$type) {
                    continue;
                }
                $key = $row->employeeId . ':' . $type->id;
                $days = (float) $row->totalDays;
                if ($row->fromDate < $from || $row->toDate > $to) {
                    $holidays ??= Festival::dateMap($company, $min, $max);
                    $days = min($days, $leave->daysInPeriod(
                        $profiles->get($row->employeeId),
                        $type,
                        Carbon::parse($row->fromDate),
                        Carbon::parse($row->toDate),
                        $row->dayType,
                        $holidays,
                        $from,
                        $to
                    ));
                }
                $period[$key] = ($period[$key] ?? 0) + $days;
            }
        }

        foreach ($employees as $employee) {
            $profile = $profiles->get($employee->id);
            $employee->balances = [];
            foreach ($types as $type) {
                $days = $usage->get($employee->id . ':' . $type->id);
                $eligible = $leave->eligible($type, $profile);
                $limit = $eligible ? $leave->entitlement($type, $profile, $year) : null;
                $employee->balances[$type->id] = [
                    'eligible' => $eligible,
                    'used' => $filtered ? ($period[$employee->id . ':' . $type->id] ?? 0) : (float) ($days->usedDays ?? 0),
                ]
                    + $leave->summarize($limit, $days->usedDays ?? 0, $days->heldDays ?? 0);
            }
        }

        $view = $request->ajax() ? 'employee.hr.leave_balance_results' : 'employee.hr.leave_balance_report';

        return view($view, compact('filters', 'roles', 'branches', 'allTypes', 'min', 'max', 'from', 'to', 'filtered', 'types', 'employees', 'search'));
    }
}
