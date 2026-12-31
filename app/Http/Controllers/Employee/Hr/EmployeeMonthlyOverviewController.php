<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Models\EmployeeSalaryRecord;
use App\Services\SalaryCalculationService;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Festival;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Concerns\ExportsExcel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class EmployeeMonthlyOverviewController extends Controller
{

    use ExportsExcel;
    /**
     * Employee Monthly Overview page
     */
    public function index()
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId, 401);

        // Employees from employee table
        $employees = DB::table('employee')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(function ($employee) {
                $employee->employeeSource = 'employee';
                return $employee;
            });

        // Selected candidates from employeeinterview table
        $interviewees = DB::table('employeeinterview')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 'Selected')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(function ($interview) {
                $interview->employeeSource = 'interview';
                return $interview;
            });

        // Combine both sources
        $employees = $employees
            ->concat($interviewees)
            ->sortBy('name')
            ->values();

        return view(
            'employee.hr.employee_monthly_overview',
            compact('employees')
        );
    }

    /**
     * Monthly overview data for selected employee
     */
    public function data(Request $request)
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId, 401);

        $input = $request->validate([
            'employeeId'     => 'required|integer',
            'employeeSource' => 'required|in:employee,interview',
            'month'           => 'required|date_format:Y-m',
        ]);

        $employeeId = (int) $input['employeeId'];
        $employeeSource = $input['employeeSource'];
        $month = $input['month'];

        // Verify employee belongs to the logged-in company
        $employeeTable = $employeeSource === 'interview'
            ? 'employeeinterview'
            : 'employee';

        $employee = DB::table($employeeTable)
            ->where('id', $employeeId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$employee) {
            return response()->json([
                'error' => 'Selected employee not found.',
            ], 404);
        }

        // Month range
        try {
            $startDate = Carbon::createFromFormat('!Y-m', $month)
                ->startOfMonth();
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Invalid month.',
            ], 422);
        }

        // Do not allow future months
        if ($startDate->gt(today())) {
            return response()->json([
                'error' => 'Future months are not available.',
            ], 422);
        }

        $endDate = $startDate->copy()->endOfMonth();

        // Show records only up to today
        if ($endDate->gt(today())) {
            $endDate = today()->copy();
        }

        // Calculate and save daily salary records
        $salaryService = app(SalaryCalculationService::class);

        $salaryService->calculateAndSaveEmployeeMonth(
            $companyId,
            $employeeId,
            $month,
            $employeeSource
        );

        // Fetch saved daily salary records
        $salaryRecords = EmployeeSalaryRecord::where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', $employeeSource)
            ->where('delete', 0)
            ->whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->get()
            ->keyBy(function ($record) {
                return Carbon::parse($record->date)->toDateString();
            });

        // Employee's Basic Salary
        $basicSalary = (float) (
            DB::table('employeeregister')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', $employeeSource)
            ->where('delete', 0)
            ->orderByDesc('id')
            ->value('basicSalary') ?? 0
        );

        // Total Net Salary for selected month
        // $netAmount = round(
        //     $salaryRecords->sum('earnedSalary'),
        //     2
        // );            

        // Employee's registered Weekly Off
        $weeklyOff = DB::table('employeeregister')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('employeeSource', $employeeSource)
            ->where('delete', 0)
            ->orderByDesc('id')
            ->value('weeklyOff') ?: 'Sunday';

        // Employee's assigned active Shift
        $shift = DB::table('employeeregister as er')
            ->join('shift as s', 's.id', '=', 'er.shiftId')
            ->where('er.companyId', $companyId)
            ->where('er.employeeId', $employeeId)
            ->where('er.employeeSource', $employeeSource)
            ->where('er.delete', 0)
            ->where('s.companyId', $companyId)
            ->where('s.delete', 0)
            ->where('s.status', 1)
            ->orderByDesc('er.id')
            ->select(
                's.shiftStartTime',
                's.shiftEndTime',
                's.graceTime',
                's.breakStart',
                's.breakEnd',
                's.totalWorkingHours'
            )
            ->first();

        // Festival / Holiday dates
        $festivalMap = Festival::dateMap(
            $companyId,
            $startDate->toDateString(),
            $endDate->toDateString()
        );

        // Approved leave dates for selected employee
        $approvedLeaveDates = [];

        $approvedLeaves = DB::table('leaveapplication')
            ->where('companyId', $companyId)
            ->where('employeeId', $employeeId)
            ->where('delete', 0)
            ->where('status', 'Approved')
            ->whereDate('fromDate', '<=', $endDate->toDateString())
            ->whereDate('toDate', '>=', $startDate->toDateString())
            ->get(['fromDate', 'toDate']);

        if ($employeeSource !== 'employee') {
            $approvedLeaves = collect();
        }

        foreach ($approvedLeaves as $leave) {
            $leaveStart = Carbon::parse($leave->fromDate)->startOfDay();
            $leaveEnd = Carbon::parse($leave->toDate)->startOfDay();

            if ($leaveStart->lt($startDate)) {
                $leaveStart = $startDate->copy();
            }

            if ($leaveEnd->gt($endDate)) {
                $leaveEnd = $endDate->copy();
            }

            for ($day = $leaveStart->copy(); $day->lte($leaveEnd); $day->addDay()) {
                $dateKey = $day->toDateString();

                if ($day->format('l') === $weeklyOff) {
                    continue;
                }

                if (($festivalMap[$dateKey]['day_type'] ?? null) === 'full') {
                    continue;
                }

                $approvedLeaveDates[$dateKey] = true;
            }
        }

        // Attendance records for selected employee
        $rows = DB::table('attendance as a')
            ->where('a.companyId', $companyId)
            ->where('a.employeeId', $employeeId)
            ->where('a.employeeSource', $employeeSource)
            ->where('a.delete', 0)
            ->whereBetween('a.date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->orderBy('a.date', 'desc')
            ->orderBy('a.id', 'desc')
            ->get()
            ->groupBy(function ($row) {
                return Carbon::parse($row->date)->toDateString();
            });

        $data = [];

        // Generate every date in selected month
        for (
            $date = $endDate->copy();
            $date->gte($startDate);
            $date->subDay()
        ) {
            $dateRaw = $date->toDateString();

            $festival = $festivalMap[$dateRaw] ?? null;

            // Existing attendance record
            $record = $rows->get($dateRaw)?->first();

            if ($record) {

                // Late Mark
                $lateMark = false;

                if ($record->checkIn && $shift && $shift->shiftStartTime) {
                    $shiftStart = Carbon::parse(
                        $dateRaw . ' ' . $shift->shiftStartTime
                    );

                    $lateLimit = $shiftStart->copy()->addMinutes(
                        (int) $shift->graceTime
                    );

                    $checkInTime = Carbon::parse(
                        $dateRaw . ' ' . $record->checkIn
                    );

                    $lateMark = $checkInTime->gt($lateLimit);
                }

                // Early Departure
                $early = false;

                if ($record->checkOut && $shift && $shift->shiftEndTime) {
                    $shiftEnd = Carbon::parse(
                        $dateRaw . ' ' . $shift->shiftEndTime
                    );

                    $checkOutTime = Carbon::parse(
                        $dateRaw . ' ' . $record->checkOut
                    );

                    $early = $checkOutTime->lt($shiftEnd);
                }

                // Live working hours for today's open attendance
                $running = $record->checkIn &&
                    !$record->checkOut &&
                    $dateRaw === today()->toDateString();

                // Duration
                $duration = '-';

                if ($record->checkIn && $record->checkOut) {
                    $duration = Carbon::parse($record->checkIn)
                        ->diff(Carbon::parse($record->checkOut))
                        ->format('%H:%I:%S');
                }

                // Half Day calculation
                $halfDay = false;

                if (
                    $record->checkIn &&
                    $record->checkOut &&
                    $shift &&
                    $shift->totalWorkingHours
                ) {
                    $checkInTime = Carbon::parse(
                        $dateRaw . ' ' . $record->checkIn
                    );

                    $checkOutTime = Carbon::parse(
                        $dateRaw . ' ' . $record->checkOut
                    );

                    // Total elapsed working seconds
                    $workedSeconds = max(
                        0,
                        $checkInTime->diffInSeconds($checkOutTime, false)
                    );

                    // Actual break overlap
                    if ($shift->breakStart && $shift->breakEnd) {
                        $breakStart = Carbon::parse(
                            $dateRaw . ' ' . $shift->breakStart
                        );

                        $breakEnd = Carbon::parse(
                            $dateRaw . ' ' . $shift->breakEnd
                        );

                        $overlapStart = $checkInTime->max($breakStart);
                        $overlapEnd = $checkOutTime->min($breakEnd);

                        if ($overlapEnd->gt($overlapStart)) {
                            $workedSeconds -= $overlapEnd
                                ->diffInSeconds($overlapStart);
                        }
                    }

                    // Half Day threshold = 50% of required hours + 1 hour
                    $requiredSeconds =
                        (float) $shift->totalWorkingHours * 3600;

                    $halfDayThreshold =
                        ($requiredSeconds / 2) + 3600;

                    $halfDay = $workedSeconds < $halfDayThreshold;
                }

                $data[] = [
                    'id' => $record->id,

                    'date' => $date->format('d-m-Y'),
                    'dateRaw' => $dateRaw,
                    'dayName' => $date->format('l'),

                    'employeeId' => $employeeId,
                    'employeeName' => $employee->name,

                    'checkIn' => $record->checkIn
                        ? Carbon::parse($record->checkIn)->format('h:i:s A')
                        : '-',

                    'checkOut' => $record->checkOut
                        ? Carbon::parse($record->checkOut)->format('h:i:s A')
                        : '-',

                    'duration' => $duration,

                    'runningSeconds' => $running
                        ? max(
                            0,
                            now()->timestamp -
                                Carbon::parse(
                                    "{$dateRaw} {$record->checkIn}"
                                )->timestamp
                        )
                        : null,

                    'checkInPhoto' => $record->checkInPhoto
                        ? asset($record->checkInPhoto)
                        : null,

                    'checkOutPhoto' => $record->checkOutPhoto
                        ? asset($record->checkOutPhoto)
                        : null,

                    'checkInLocation' => $record->checkInLocation,
                    'checkInLat' => $record->checkInLat,
                    'checkInLng' => $record->checkInLng,

                    'checkOutLocation' => $record->checkOutLocation,
                    'checkOutLat' => $record->checkOutLat,
                    'checkOutLng' => $record->checkOutLng,

                    'lateMark' => $lateMark,
                    'early' => $early,
                    'halfDay' => $halfDay,

                    // Festival details
                    'festivalName' => $festival['name'] ?? null,
                    'festivalType' => $festival['holiday_type'] ?? null,
                    'festivalDayType' => $festival['day_type'] ?? null,
                    'festivalPaid' => $festival['is_paid'] ?? null,

                    'festivalHalfDay' =>
                    $festival && $festival['day_type'] === 'half',

                    'status' => $record->status ?: 'Present',
                    'dailySalary' => (float) (
                        $salaryRecords->get($dateRaw)?->earnedSalary ?? 0
                    ),
                    'overtimeMinutes' => (int) (
                        $salaryRecords->get($dateRaw)?->overtimeMinutes ?? 0
                    ),
                    'overtimePay' => (float) (
                        $salaryRecords->get($dateRaw)?->overtimePay ?? 0
                    ),
                    'latePenalty' => (float) (
                        $salaryRecords->get($dateRaw)?->latePenalty ?? 0
                    ),
                    'leaveApproved' => isset($approvedLeaveDates[$dateRaw]),
                ];

                continue;
            }

            // No attendance record
            if ($festival && $festival['day_type'] === 'full') {
                $status = $festival['is_paid']
                    ? 'Paid Holiday'
                    : 'Unpaid Holiday';
            } elseif ($date->format('l') === $weeklyOff) {
                $status = 'Week Off';
            } elseif ($date->isToday() && !isset($approvedLeaveDates[$dateRaw])) {
                $status = 'Not Checked In';
            } else {
                $status = 'Absent';
            }

            $data[] = [
                'id' => null,

                'date' => $date->format('d-m-Y'),
                'dateRaw' => $dateRaw,
                'dayName' => $date->format('l'),

                'employeeId' => $employeeId,
                'employeeName' => $employee->name,

                'checkIn' => '-',
                'checkOut' => '-',
                'duration' => '-',
                'runningSeconds' => null,

                'checkInPhoto' => null,
                'checkOutPhoto' => null,

                'checkInLocation' => null,
                'checkInLat' => null,
                'checkInLng' => null,

                'checkOutLocation' => null,
                'checkOutLat' => null,
                'checkOutLng' => null,

                'lateMark' => false,
                'early' => false,
                'halfDay' => false,

                // Festival details
                'festivalName' => $festival['name'] ?? null,
                'festivalType' => $festival['holiday_type'] ?? null,
                'festivalDayType' => $festival['day_type'] ?? null,
                'festivalPaid' => $festival['is_paid'] ?? null,

                'festivalHalfDay' =>
                $festival && $festival['day_type'] === 'half',

                'festivalHalfDay' =>
                $festival && $festival['day_type'] === 'half',

                'status' => $status,
                'dailySalary' => (float) ($salaryRecords->get($dateRaw)?->earnedSalary ?? 0),
                'overtimeMinutes' => (int) (
                    $salaryRecords->get($dateRaw)?->overtimeMinutes ?? 0
                ),
                'overtimePay' => (float) (
                    $salaryRecords->get($dateRaw)?->overtimePay ?? 0
                ),
                'latePenalty' => (float) (
                    $salaryRecords->get($dateRaw)?->latePenalty ?? 0
                ),
                'leaveApproved' => isset($approvedLeaveDates[$dateRaw]),
            ];
        }

        // Total Net Amount from daily salaries displayed in calendar
        $netAmount = round(
            collect($data)->sum(function ($item) {
                return (float) ($item['dailySalary'] ?? 0)
                    + (float) ($item['overtimePay'] ?? 0)
                    - (float) ($item['latePenalty'] ?? 0);
            }),
            2
        );

        $totalOvertimeMinutes = collect($data)->sum('overtimeMinutes');
        $totalOvertimePay = round(collect($data)->sum('overtimePay'), 2);
        $totalLatePenalty = round(collect($data)->sum('latePenalty'), 2);

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
            ],
            'month' => $month,
            'basicSalary' => $basicSalary,
            'totalOvertimeMinutes' => $totalOvertimeMinutes,
            'totalOvertimePay' => $totalOvertimePay,
            'totalLatePenalty' => $totalLatePenalty,
            'netAmount' => $netAmount,
            'data' => $data,
        ]);
    }

    /**
     * Export Employee Monthly Overview as a formatted XLSX file
     */
    public function exportExcel(Request $request)
    {
        // Reuse existing monthly overview data
        $response = $this->data($request);

        if ($response->getStatusCode() !== 200) {
            return $response;
        }

        $result = $response->getData(true);

        $employeeName = $result['employee']['name'] ?? 'Employee';
        $month = $result['month'] ?? now()->format('Y-m');

        $safeName = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '-',
            $employeeName
        );

        $fileName = 'employee-monthly-overview-' .
            $safeName . '-' . $month . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Monthly Overview');

        // -------------------------------------------------
        // TITLE
        // -------------------------------------------------

        $sheet->mergeCells('A1:P1');

        $sheet->setCellValue(
            'A1',
            'EMPLOYEE MONTHLY ATTENDANCE OVERVIEW'
        );

        $sheet->getStyle('A1:P1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '17365D'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(32);

        // -------------------------------------------------
        // EMPLOYEE SUMMARY
        // -------------------------------------------------

        $sheet->setCellValue('A3', 'Employee Name');
        $sheet->setCellValue('B3', $employeeName);

        $sheet->setCellValue('D3', 'Month');
        $sheet->setCellValue('E3', $month);

        $sheet->setCellValue('G3', 'Basic Salary');
        $sheet->setCellValue('H3', (float) ($result['basicSalary'] ?? 0));

        $sheet->setCellValue('J3', 'Net Amount');
        $sheet->setCellValue('K3', (float) ($result['netAmount'] ?? 0));

        $sheet->getStyle('A3:K3')->applyFromArray([
            'font' => [
                'size' => 11,
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        foreach (['A3', 'D3', 'G3', 'J3'] as $cell) {
            $sheet->getStyle($cell)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '17365D'],
                ],
            ]);
        }

        $sheet->getStyle('H3')->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->getStyle('K3')->getNumberFormat()
            ->setFormatCode('#,##0.00');

        // -------------------------------------------------
        // ATTENDANCE SECTION TITLE
        // -------------------------------------------------

        $sheet->mergeCells('A5:P5');

        $sheet->setCellValue(
            'A5',
            'DAILY ATTENDANCE DETAILS'
        );

        $sheet->getStyle('A5:P5')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '305496'],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(5)->setRowHeight(24);

        // -------------------------------------------------
        // TABLE HEADINGS
        // -------------------------------------------------

        $headings = [
            '#',
            'Date',
            'Day',
            'Check In',
            'Check Out',
            'Duration',
            'Status',
            'Late Mark',
            'Early Departure',
            'Half Day',
            'Festival',
            'Festival Type',
            'Festival Day Type',
            'Festival Paid',
            'Approved Leave',
            'Daily Salary',
        ];

        $headerRow = 6;

        foreach ($headings as $index => $heading) {
            $column = Coordinate::stringFromColumnIndex($index + 1);

            $sheet->setCellValueExplicit(
                $column . $headerRow,
                $heading,
                DataType::TYPE_STRING
            );
        }

        $lastColumn = Coordinate::stringFromColumnIndex(
            count($headings)
        );

        $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ]);

        $sheet->getRowDimension($headerRow)->setRowHeight(32);

        // -------------------------------------------------
        // ATTENDANCE DATA
        // -------------------------------------------------

        $rowNumber = 7;
        $serialNumber = 1;

        foreach ($result['data'] ?? [] as $row) {

            $values = [
                $serialNumber++,
                $row['date'] ?? '-',
                $row['dayName'] ?? '-',
                $row['checkIn'] ?? '-',
                $row['checkOut'] ?? '-',
                $row['duration'] ?? '-',
                $row['status'] ?? '-',

                !empty($row['lateMark']) ? 'Yes' : 'No',
                !empty($row['early']) ? 'Yes' : 'No',
                !empty($row['halfDay']) ? 'Yes' : 'No',

                $row['festivalName'] ?? '-',
                $row['festivalType'] ?? '-',
                $row['festivalDayType'] ?? '-',

                isset($row['festivalPaid'])
                    ? ($row['festivalPaid'] ? 'Yes' : 'No')
                    : '-',

                !empty($row['leaveApproved']) ? 'Yes' : 'No',

                (float) ($row['dailySalary'] ?? 0),
            ];

            foreach ($values as $index => $value) {

                $column = Coordinate::stringFromColumnIndex(
                    $index + 1
                );

                $cell = $column . $rowNumber;

                if (is_int($value) || is_float($value)) {
                    $sheet->setCellValueExplicit(
                        $cell,
                        $value,
                        DataType::TYPE_NUMERIC
                    );
                } else {
                    $sheet->setCellValueExplicit(
                        $cell,
                        (string) $value,
                        DataType::TYPE_STRING
                    );
                }
            }

            $rowNumber++;
        }

        // -------------------------------------------------
        // TABLE FORMATTING
        // -------------------------------------------------

        $lastDataRow = max(6, $rowNumber - 1);

        $sheet->getStyle("A7:P{$lastDataRow}")
            ->applyFromArray([
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'bottom' => [
                        'borderStyle' => Border::BORDER_HAIR,
                        'color' => ['rgb' => 'D9E2F3'],
                    ],
                ],
            ]);

        $sheet->getStyle("P7:P{$lastDataRow}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        // -------------------------------------------------
        // COLUMN WIDTHS
        // -------------------------------------------------

        $widths = [
            'A' => 7,
            'B' => 15,
            'C' => 15,
            'D' => 17,
            'E' => 17,
            'F' => 14,
            'G' => 20,
            'H' => 13,
            'I' => 20,
            'J' => 13,
            'K' => 22,
            'L' => 20,
            'M' => 20,
            'N' => 15,
            'O' => 17,
            'P' => 16,
        ];

        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        // -------------------------------------------------
        // FILTER AND FREEZE
        // -------------------------------------------------

        if ($rowNumber > 7) {
            $sheet->setAutoFilter("A6:P{$lastDataRow}");
        }

        $sheet->freezePane('A7');

        // -------------------------------------------------
        // DOWNLOAD XLSX
        // -------------------------------------------------

        return response()->streamDownload(
            function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');

                $spreadsheet->disconnectWorksheets();
            },
            $fileName,
            [
                'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }
}
