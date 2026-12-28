<?php

namespace App\Http\Controllers\Employee\Hr;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSalaryRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Http\Controllers\Employee\Hr\EmployeeMonthlyOverviewController;

class PayrollController extends Controller
{
    /**
     * Payroll page
     */
    public function index()
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId, 401);

        return view('employee.hr.payroll');
    }

    /**
     * Export all employees payroll in one Excel sheet
     */
    public function exportExcel(Request $request)
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId, 401);

        $input = $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        $month = $input['month'];

        $startDate = Carbon::createFromFormat('!Y-m', $month)
            ->startOfMonth();

        if ($startDate->gt(today())) {
            return back()->withErrors([
                'month' => 'Future months are not available.',
            ]);
        }

        $monthEnd = $startDate->copy()->endOfMonth();

        // Keep future date columns blank for the current month.
        $lastDate = $monthEnd->copy();

        // Get regular employees
        $employees = DB::table('employee')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(function ($employee) {
                $employee->employeeSource = 'employee';
                return $employee;
            });

        // Get selected interviewees
        $interviewees = DB::table('employeeinterview')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 'Selected')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(function ($employee) {
                $employee->employeeSource = 'interview';
                return $employee;
            });

        $employees = $employees
            ->concat($interviewees)
            ->sortBy('name')
            ->values();

        if ($employees->isEmpty()) {
            return back()->withErrors([
                'month' => 'No employees found.',
            ]);
        }

        // Reuse the existing Monthly Overview calculation.
        $monthlyOverview = app(EmployeeMonthlyOverviewController::class);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Monthly Payroll');

        // -------------------------------------------------
        // HEADINGS
        // -------------------------------------------------

        $dates = [];

        for (
            $date = $startDate->copy();
            $date->lte($lastDate);
            $date->addDay()
        ) {
            $dates[] = $date->copy();
        }

        $headings = ['Employee Name', 'Designation'];

        foreach ($dates as $date) {
            $headings[] = $date->format('d-m-Y') . "\n" .
                $date->format('l');
        }

        $headings = array_merge($headings, [
            'Days',
            'Basic Salary',
            'Per Day',
            'Present',
            'Half Day',
            'Late Mark',
            'Earned Salary',
            'Final',
        ]);

        $sheet->fromArray($headings, null, 'A1');

        // -------------------------------------------------
        // EMPLOYEE PAYROLL DATA
        // -------------------------------------------------

        $rowNumber = 2;

        // Days, Basic, Per Day, Present, Half Day, Late, Earned, Final
        $totals = array_fill(0, 8, 0);

        $summaryStartColumn = count($dates) + 3;

        $times = [];

        foreach ($employees as $employee) {

            // Latest employee registration
            $profile = DB::table('employeeregister')
                ->where('companyId', $companyId)
                ->where('employeeId', $employee->id)
                ->where('employeeSource', $employee->employeeSource)
                ->where('delete', 0)
                ->orderByDesc('id')
                ->first();

            // Skip employees who do not have an employee registration profile.
            if (!$profile) {
                continue;
            }

            $basicSalary = (float) ($profile->basicSalary ?? 0);

            $designation = $profile->designation ?? '-';

            $weeklyOff = $profile->weeklyOff ?: 'Sunday';

            // Calculate monthly working days using the same
            // weekly-off basis as SalaryCalculationService.
            $workingDays = 0;

            foreach ($dates as $date) {
                if ($date->format('l') !== $weeklyOff) {
                    $workingDays++;
                }
            }

            $perDaySalary = $workingDays > 0
                ? round($basicSalary / $workingDays, 2)
                : 0;

            // Reuse existing Monthly Overview data.
            $dataRequest = Request::create(
                '/employee-monthly-overview/data',
                'GET',
                [
                    'employeeId' => $employee->id,
                    'employeeSource' => $employee->employeeSource,
                    'month' => $month,
                ]
            );

            $response = $monthlyOverview->data($dataRequest);

            if ($response->getStatusCode() !== 200) {
                continue;
            }

            $result = $response->getData(true);

            $dailyData = collect($result['data'] ?? [])
                ->keyBy('dateRaw');

            // Use Monthly Overview's netAmount.
            $earnedSalary = (float) ($result['netAmount'] ?? 0);

            $presentCount = 0;
            $halfDayCount = 0;
            $lateMarkCount = 0;

            $sheet->setCellValue('A' . $rowNumber, $employee->name);
            $sheet->setCellValue('B' . $rowNumber, $designation);

            // Date cells
            foreach ($dates as $index => $date) {

                $day = $dailyData->get($date->toDateString());

                if (!$day) {
                    continue;
                }

                $cellValue = '';

                if (!empty($day['id'])) {

                    $presentCount++;

                    if (!empty($day['halfDay'])) {
                        $halfDayCount++;
                        $cellValue = 'HD';
                    } else {
                        $cellValue = 'P';
                    }

                    if (!empty($day['lateMark'])) {
                        $lateMarkCount++;
                        $cellValue .= ' L';
                    }
                } elseif (!empty($day['festivalHalfDay'])) {

                    $cellValue = !empty($day['festivalPaid']) ? 'PH' : 'UH';
                } elseif (!empty($day['leaveApproved'])) {

                    $cellValue = ($day['dailySalary'] ?? 0) > 0 ? 'PL' : 'UL';
                } else {

                    $codes = [
                        'Week Off' => 'WO',
                        'Paid Holiday' => 'PH',
                        'Unpaid Holiday' => 'UH',
                        'Absent' => 'A',
                    ];

                    $cellValue = $codes[$day['status'] ?? ''] ?? '';
                }

                $cell = Coordinate::stringFromColumnIndex($index + 3) . $rowNumber;
                $sheet->setCellValue($cell, $cellValue);

                $lines = [];

                foreach (['checkIn', 'checkOut'] as $key) {
                    $time = $day[$key] ?? '-';

                    // Skip empty and auto check-out times
                    if ($time !== '-' && $time !== '11:59:59 PM') {
                        $lines[] = Carbon::parse($time)->format('h:i A');
                    }
                }

                if ($lines) {
                    $times[$cell] = implode("\n", $lines);
                }
            }

            $summaryValues = [
                $workingDays,
                $basicSalary,
                $perDaySalary,
                $presentCount,
                $halfDayCount,
                $lateMarkCount,
                $earnedSalary,
                $earnedSalary,
            ];

            foreach ($summaryValues as $index => $value) {
                $sheet->setCellValue(
                    Coordinate::stringFromColumnIndex($summaryStartColumn + $index) . $rowNumber,
                    $value
                );

                $totals[$index] += $value;
            }

            $rowNumber++;
        }

        // -------------------------------------------------
        // TOTAL ROW
        // -------------------------------------------------

        $totalRow = $rowNumber;

        $sheet->setCellValue('A' . $totalRow, 'TOTAL');

        foreach ($totals as $index => $value) {
            $sheet->setCellValue(
                Coordinate::stringFromColumnIndex($summaryStartColumn + $index) . $totalRow,
                $value
            );
        }

        $this->applyDesign($sheet, $totalRow);

        foreach ($times as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        // -------------------------------------------------
        // DOWNLOAD EXCEL
        // -------------------------------------------------

        $fileName = 'monthly-payroll-' . $month . '.xlsx';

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

    /**
     * Colors and layout of the payroll sheet
     */
    private function applyDesign($sheet, int $totalRow): void
    {
        $lastIndex = Coordinate::columnIndexFromString($sheet->getHighestColumn());
        $col = fn(int $i) => Coordinate::stringFromColumnIndex($i);
        $last = $col($lastIndex);
        $firstSummary = $lastIndex - 7;

        $fill = function (string $range, string $rgb) use ($sheet) {
            $sheet->getStyle($range)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB($rgb);
        };

        // Black text, thin borders, centered
        $sheet->getStyle("A1:{$last}{$totalRow}")->applyFromArray([
            'font' => [
                'name' => 'Calibri',
                'size' => 10,
                'color' => ['rgb' => '000000'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Headers: blue summary block, red Sundays
        $fill($col($firstSummary) . "1:{$last}1", '00B0F0');

        for ($i = 3; $i < $firstSummary; $i++) {
            if (str_contains((string) $sheet->getCell($col($i) . '1')->getValue(), 'Sunday')) {
                $fill($col($i) . '1', 'FF0000');
            }
        }

        // Attendance colors
        $colors = [
            'P' => '92D050',
            'P L' => 'FFFF00',
            'HD' => 'FFC000',
            'HD L' => 'FFC000',
            'A' => 'FF0000',
            'WO' => 'FF0000',
            'PH' => 'DDEBF7',
            'UH' => 'DDEBF7',
            'PL' => 'DDEBF7',
            'UL' => 'FF0000',
        ];

        for ($row = 2; $row < $totalRow; $row++) {
            for ($i = 3; $i < $firstSummary; $i++) {
                $cell = $col($i) . $row;
                $value = (string) $sheet->getCell($cell)->getValue();

                if (isset($colors[$value])) {
                    $fill($cell, $colors[$value]);
                }
            }

            $sheet->getRowDimension($row)->setRowHeight(30);
        }

        // Green Earned Salary and Final columns
        if ($totalRow > 2) {
            $fill($col($lastIndex - 1) . '2:' . $last . ($totalRow - 1), '92D050');
        }

        // Money format: Basic, Per Day, Earned, Final
        foreach ([1, 2, 6, 7] as $offset) {
            $column = $col($firstSummary + $offset);

            $sheet->getStyle("{$column}2:{$column}{$totalRow}")
                ->getNumberFormat()
                ->setFormatCode('#,##0.00');
        }

        // Widths and freeze
        $sheet->getColumnDimension('A')->setWidth(26);
        $sheet->getColumnDimension('B')->setWidth(20);

        for ($i = 3; $i <= $lastIndex; $i++) {
            $sheet->getColumnDimension($col($i))->setWidth($i < $firstSummary ? 11 : 12);
        }

        $sheet->getRowDimension(1)->setRowHeight(32);
        $sheet->freezePane('C2');
    }
}
