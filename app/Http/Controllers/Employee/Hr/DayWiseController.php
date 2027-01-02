<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\Festival;
use App\Services\AttendanceDay;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DayWiseController extends Controller
{
    public function __invoke(Request $request, AttendanceDay $calculator)
    {
        $company = session('company_id');
        abort_unless($company && session('employeeId'), 401);
        $year = DB::table('companyyear as y')->join('usercompany as c', 'c.id', '=', 'y.usercompanyId')
            ->where('c.companyId', $company)->where('y.id', session('companyyearId'))->where('y.delete', 0)
            ->first(['y.startDate', 'y.endDate']);
        abort_unless($year, 403);
        $min = CarbonImmutable::parse($year->startDate)->startOfDay();
        $max = CarbonImmutable::parse($year->endDate)->startOfDay()->min(CarbonImmutable::today());
        $months = [];
        for ($m = $min->startOfMonth(); $m <= $max; $m = $m->addMonth()) {
            $months[$m->format('Y-m')] = $m->format('F Y');
        }
        if (! $months) {
            return response('No elapsed days in this financial year.', 422);
        }
        $filters = $request->validate([
            'month' => 'sometimes|in:'.implode(',', array_keys($months)),
            'branch' => 'nullable|integer|min:0', 'role' => 'nullable|integer|min:1', 'employee' => 'nullable|integer|min:1',
            'day' => 'nullable|in:Full Day,Half Day,Absent,Incomplete,Checked In,Not Checked In,Late In,Early Out,Leave,Holiday,Week Off',
            'export' => 'sometimes|boolean',
        ]);
        $month = $filters['month'] ?? array_key_last($months);
        $start = CarbonImmutable::parse($month.'-01')->max($min);
        $end = $start->endOfMonth()->startOfDay()->min($max);
        $scope = ['companyId' => $company, 'employeeSource' => 'employee', 'delete' => 0];
        $staff = DB::table('employee as e')->where('e.companyId', $company)->where('e.delete', 0)
            ->leftJoin('branch as b', fn ($j) => $j->on('b.id', '=', 'e.branchId')->where('b.companyId', $company))
            ->leftJoin('role as r', 'r.id', '=', 'e.roleId')
            ->select('e.id', 'e.name', 'e.joiningDate', 'e.departmentType', 'b.id as branch', 'b.branchName', 'r.id as role', 'r.roleName')
            ->orderBy('e.name')->orderBy('e.id')->get();
        $people = $staff->filter(fn ($p) => (! isset($filters['branch']) || (int) $p->branch === (int) $filters['branch']) &&
            (! isset($filters['role']) || $p->role == $filters['role']) &&
            $p->id === (int) ($filters['employee'] ?? 0));
        $ids = $people->pluck('id');
        $profiles = DB::table('employeeregister')->where($scope)->whereIn('employeeId', $ids)->orderBy('id')
            ->get(['employeeId', 'employeeCode', 'designation', 'weeklyOff', 'joiningDate', 'shiftId'])->keyBy('employeeId');
        $shifts = DB::table('shift')->where('companyId', $company)->where('delete', 0)->get()->keyBy('id');
        $dates = [$start->toDateString(), $end->toDateString()];
        $records = DB::table('attendance')->where($scope)->whereIn('employeeId', $ids)->whereBetween('date', $dates)
            ->orderBy('id')->get(['employeeId', 'date', 'checkIn', 'checkOut'])->groupBy(['employeeId', 'date']);
        $leaves = DB::table('leaveapplication')->where('companyId', $company)->where('delete', 0)->where('status', 'Approved')
            ->whereIn('employeeId', $ids)->where('fromDate', '<=', $dates[1])->where('toDate', '>=', $dates[0])
            ->get(['employeeId', 'fromDate', 'toDate', 'dayType', 'isPaid'])->groupBy('employeeId');
        $holidays = Festival::dateMap($company, ...$dates);
        $labels = AttendanceDay::LABELS;
        $reports = [];
        foreach ($people as $person) {
            $profile = $profiles[$person->id] ?? null;
            $shift = $shifts[$profile->shiftId ?? 0] ?? null;
            $joined = ($profile->joiningDate ?? null) ?: $person->joiningDate;
            $days = [];
            for ($date = $start; $date <= $end; $date = $date->addDay()) {
                $key = $date->toDateString();
                $entries = $records[$person->id][$key] ?? [];
                if ($joined && $key < substr($joined, 0, 10) && ! $entries) {
                    continue;
                }
                $special = $date->format('l') === ($profile->weeklyOff ?? 'Sunday') ? 'Week Off' : null;
                foreach ($leaves[$person->id] ?? [] as $leave) {
                    if ($key >= substr($leave->fromDate, 0, 10) && $key <= substr($leave->toDate, 0, 10)) {
                        $special = (str_contains($leave->dayType ?? '', 'half') ? 'Half ' : '').($leave->isPaid ? 'Paid Leave' : 'Unpaid Leave');
                        break;
                    }
                }
                if (isset($holidays[$key])) {
                    $special = ($holidays[$key]['day_type'] === 'half' ? 'Half Holiday' : 'Holiday');
                }
                $day = $calculator->calculate($date, $shift, $entries, $special);
                $matches = match ($filters['day'] ?? '') {
                    '' => true, 'Late In' => $day['late'], 'Early Out' => $day['early'],
                    'Leave','Holiday','Week Off' => str_contains($special ?? '', $filters['day']),
                    default => explode(' · ', $day['values'][0])[0] === $filters['day'],
                };
                if ($matches) {
                    $days[$key] = $day;
                }
            }
            if (! $days && ! empty($filters['day'])) {
                continue;
            }
            $reports[] = [
                'person' => $person, 'code' => $profile->employeeCode ?? $person->id,
                'designation' => $profile->designation ?? $person->roleName, 'days' => $days,
                'total' => AttendanceDay::duration(array_sum(array_column($days, 'seconds'))),
                'counts' => array_count_values(array_map(fn ($d) => $d['values'][0], $days)),
            ];
        }
        if ($request->boolean('export')) {
            abort_if(! $reports, 422, 'Select an employee with matching attendance first.');
            return $this->excel($reports, $month);
        }
        // Keep a single month axis, independent of joining dates and punch availability.
        $calendar = [];
        for ($date = $start->startOfMonth(); $date <= $end->endOfMonth(); $date = $date->addDay()) {
            $calendar[$date->toDateString()] = $date->format('D d');
        }
        return response()->view($request->ajax() ? 'employee.hr.day_rows' : 'employee.hr.day_wise',
            compact('calendar', 'reports', 'labels', 'months', 'month', 'staff', 'start', 'end', 'filters'))
            ->header('Cache-Control', 'private, no-store');
    }

    private function excel(array $reports, string $month)
    {
        $book = new Spreadsheet;
        $sheet = $book->getActiveSheet();
        $sheet->fromArray(['Employee', 'Code', 'Branch', 'Role', 'Designation', 'Date', ...AttendanceDay::LABELS, 'Punch details']);
        $row = 1;
        foreach ($reports as $report) {
            $p = $report['person'];
            foreach ($report['days'] as $date => $day) {
                $row++;
                $cells = [$p->name, $report['code'], $p->branchName ?? 'Main Branch', $p->roleName, $report['designation'], $date, ...$day['values'], $day['punches']];
                foreach ($cells as $i => $value) {
                    $sheet->setCellValueExplicit([$i + 1, $row], (string) $value, DataType::TYPE_STRING);
                }
            }
        }
        $sheet->freezePane('C2')->setAutoFilter('A1:P'.$row);
        $sheet->getStyle('A1:P1')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:P1')->getFill()->setFillType('solid')->getStartColor()->setRGB('003399');
        foreach (range('A','P') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return response()->streamDownload(fn () => (new Xlsx($book))->save('php://output'),"Attendance-$month.xlsx",
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
