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
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PayrollController extends Controller
{
    // Money rules. 0 = no money added or deducted.
    // private const LATE_MARK_DEDUCTION = 0;   // per late mark
    // private const OT_DAY_AMOUNT = 0;         // per OT day
    // private const OT_MIN_MINUTES = 60;       // extra minutes before a day is shown as OT

    // Payroll page: shows the same table as the Excel file
    public function index(Request $request)
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId, 401);

        $month = $request->input('month', today()->format('Y-m'));
        $table = null;

        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $month)) {

            $spreadsheet = $this->buildSpreadsheet($companyId, $month);

            if ($spreadsheet) {
                $table = $this->toTable($spreadsheet->getActiveSheet());
                $spreadsheet->disconnectWorksheets();
            }
        }

        return view('employee.hr.payroll', compact('table', 'month'));
    }

    public function exportExcel(Request $request)
    {
        $companyId = Session::get('company_id');

        abort_unless($companyId, 401);

        $month = $request->validate(['month' => 'required|date_format:Y-m'])['month'];

        $spreadsheet = $this->buildSpreadsheet($companyId, $month);

        if (!$spreadsheet) {
            return back()->withErrors(['month' => 'No payroll data for this month.']);
        }

        return response()->streamDownload(
            function () use ($spreadsheet) {
                (new Xlsx($spreadsheet))->save('php://output');
                $spreadsheet->disconnectWorksheets();
            },
            'monthly-payroll-' . $month . '.xlsx',
            [
                'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }

    // Calculation and design, used by both the page and the Excel file
    private function buildSpreadsheet($companyId, string $month): ?Spreadsheet
    {
        $startDate = Carbon::createFromFormat('!Y-m', $month)->startOfMonth();

        if ($startDate->gt(today())) {
            return null;
        }

        // All dates of the month (future dates stay blank)
        $dates = [];

        for ($date = $startDate->copy(); $date->month === $startDate->month; $date->addDay()) {
            $dates[] = $date->copy();
        }

        $employees = DB::table('employee')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->get(['id', 'name'])
            ->map(function ($e) {
                $e->employeeSource = 'employee';
                return $e;
            });

        $interviewees = DB::table('employeeinterview')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 'Selected')
            ->get(['id', 'name'])
            ->map(function ($e) {
                $e->employeeSource = 'interview';
                return $e;
            });

        $employees = $employees->concat($interviewees)->sortBy('name')->values();

        if ($employees->isEmpty()) {
            return null;
        }

        $monthlyOverview = app(EmployeeMonthlyOverviewController::class);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Monthly Payroll');

        $col = fn(int $i) => Coordinate::stringFromColumnIndex($i);

        $first = count($dates) + 4; // first summary column
        $last = $col($first + 14);

        // ---------------- Two-row header ----------------

        foreach (['Employee ID', 'Employee Name', 'Designation'] as $i => $title) {
            $c = $col($i + 1);
            $sheet->setCellValue("{$c}1", $title);
            $sheet->mergeCells("{$c}1:{$c}2");
        }

        foreach ($dates as $i => $date) {
            $c = $col($i + 4);
            $sheet->setCellValue("{$c}1", $date->format('d-m-Y'));
            $sheet->setCellValue("{$c}2", $date->format('l'));
        }

        // title => [offset, width in columns]
        $summaryHeadings = [
            'Days' => [0, 1],
            'Salary' => [1, 1],
            'Per Day' => [2, 1],
            'Present' => [3, 2],
            'Half Day' => [5, 2],
            'Late Mark' => [7, 1],
            'Late Penalty' => [8, 1],
            'Overtime Minutes' => [9, 1],
            'Overtime Pay' => [10, 1],
            'Net Salary' => [11, 1],
            'Advance' => [12, 1],
            'Incentive' => [13, 1],
            'Final' => [14, 1],
        ];

        foreach ($summaryHeadings as $title => [$offset, $span]) {
            $from = $col($first + $offset);
            $to = $col($first + $offset + $span - 1);

            $sheet->setCellValue("{$from}1", $title);
            $sheet->mergeCells($span === 1 ? "{$from}1:{$from}2" : "{$from}1:{$to}2");
        }

        // ---------------- Employee rows ----------------

        $row = 3;
        $colors = [];
        $totals = array_fill(0, 15, 0);

        foreach ($employees as $employee) {

            $profile = DB::table('employeeregister')
                ->where('companyId', $companyId)
                ->where('employeeId', $employee->id)
                ->where('employeeSource', $employee->employeeSource)
                ->where('delete', 0)
                ->orderByDesc('id')
                ->first();

            if (!$profile) {
                continue;
            }

            $response = $monthlyOverview->data(Request::create(
                '/employee-monthly-overview/data',
                'GET',
                [
                    'employeeId' => $employee->id,
                    'employeeSource' => $employee->employeeSource,
                    'month' => $month,
                ]
            ));

            if ($response->getStatusCode() !== 200) {
                continue;
            }

            $result = $response->getData(true);
            $dailyData = collect($result['data'] ?? [])->keyBy('dateRaw');

            // Saved daily salary calculations
            $salaryRecords = EmployeeSalaryRecord::where('companyId', $companyId)
                ->where('employeeId', $employee->id)
                ->where('employeeSource', $employee->employeeSource)
                ->where('delete', 0)
                ->whereBetween('date', [
                    $dates[0]->toDateString(),
                    end($dates)->toDateString(),
                ])
                ->get()
                ->keyBy(fn($r) => Carbon::parse($r->date)->toDateString());

            $basicSalary = (float) ($profile->basicSalary ?? 0);
            $weeklyOff = $profile->weeklyOff ?: 'Sunday';

            $workingDays = count(array_filter(
                $dates,
                fn($d) => $d->format('l') !== $weeklyOff
            ));

            $perDay = $workingDays > 0 ? round($basicSalary / $workingDays, 2) : 0;

            $present = $half = $late = 0;
            $halfAmount = 0;
            $lateAmount = 0;
            $otMinutes = 0;
            $otAmount = 0;

            $sheet->setCellValueExplicit(
                "A{$row}",
                (string) (($profile->employeeCode ?? null) ?: $employee->id),
                DataType::TYPE_STRING
            );
            $sheet->setCellValue("B{$row}", $employee->name);
            $sheet->setCellValue("C{$row}", $profile->designation ?? '-');

            foreach ($dates as $i => $date) {

                $dateRaw = $date->toDateString();
                $day = $dailyData->get($dateRaw);

                if (!$day) {
                    continue;
                }

                $cell = $col($i + 4) . $row;
                $text = '';
                $color = null;

                if (!empty($day['id'])) {

                    $isHalf = !empty($day['halfDay']);
                    $salaryRecord = $salaryRecords->get($dateRaw);

                    $isLate = $salaryRecord
                        ? (bool) $salaryRecord->lateMark
                        : !empty($day['lateMark']);

                    $isOt = $salaryRecord && (int) $salaryRecord->overtimeMinutes > 0;

                    $lateAmount += (float) ($salaryRecord->latePenalty ?? 0);
                    $otMinutes += (int) ($salaryRecord->overtimeMinutes ?? 0);
                    $otAmount += (float) ($salaryRecord->overtimePay ?? 0);

                    if ($isHalf) {
                        $half++;
                        $halfAmount += (float) ($day['dailySalary'] ?? 0);
                    } elseif (($day['checkOut'] ?? '-') !== '11:59:59 PM') {
                        $present++;
                    }

                    $late += $isLate ? 1 : 0;
                    // $otDays += $isOt ? 1 : 0;

                    $lines = [];

                    foreach (['checkIn', 'checkOut'] as $key) {
                        $time = $day[$key] ?? '-';

                        if ($time === '11:59:59 PM') {
                            $lines[] = 'Auto Out';
                        } elseif ($time !== '-') {
                            $lines[] = Carbon::parse($time)->format('h:i A');
                        }
                    }

                    $text = implode("\n", $lines);

                    if (in_array('Auto Out', $lines, true)) {
                        $color = 'BFBFBF';
                    } elseif ($isHalf) {
                        $color = 'FFC000';
                    } elseif ($isLate) {
                        $color = 'FFFF00';
                    } elseif ($isOt) {
                        $color = '00B0F0';
                    } else {
                        $color = '92D050';
                    }
                } elseif (!empty($day['leaveApproved'])) {

                    $paid = ($day['dailySalary'] ?? 0) > 0;
                    $text = $paid ? 'PL' : 'UL';
                    $color = $paid ? 'DDEBF7' : 'FF0000';
                } else {

                    $status = $day['status'] ?? '';

                    if (!empty($day['festivalHalfDay'])) {
                        $text = !empty($day['festivalPaid']) ? 'PH' : 'UH';
                        $color = 'DDEBF7';
                    } elseif ($status === 'Paid Holiday') {
                        $text = 'PH';
                        $color = 'DDEBF7';
                    } elseif ($status === 'Unpaid Holiday') {
                        $text = 'UH';
                        $color = 'DDEBF7';
                    } elseif ($status === 'Week Off' || $status === 'Absent') {
                        $color = 'FF0000';
                    }
                }

                $sheet->setCellValue($cell, $text);

                if ($color) {
                    $colors[$cell] = $color;
                }
            }

            $earned = round(
                collect($result['data'] ?? [])->sum('dailySalary'),
                2
            );

            $salary = max(0, round(
                $earned - $lateAmount + $otAmount,
                2
            ));
            $advance = 0;   // not stored in the system yet
            $incentive = 0; // not stored in the system yet

            $values = [
                count($dates),
                $basicSalary,
                $perDay,
                $present,
                round($earned - $halfAmount, 2),
                $half,
                round($halfAmount, 2),
                $late,
                $lateAmount,
                $otMinutes,
                $otAmount,
                $salary,
                $advance,
                $incentive,
                round($salary - $advance + $incentive, 2),
            ];

            foreach ($values as $i => $value) {
                $sheet->setCellValue($col($first + $i) . $row, $value);
                $totals[$i] += $value;
            }

            $row++;
        }

        // ---------------- Totals ----------------

        $totalRow = $row;

        foreach ([1, 4, 6, 8, 9, 10, 11, 12, 13, 14] as $i) {
            $sheet->setCellValue($col($first + $i) . $totalRow, $totals[$i]);
        }

        // ---------------- Design ----------------

        $fill = function (string $range, string $rgb) use ($sheet) {
            $sheet->getStyle($range)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB($rgb);
        };

        $sheet->getStyle("A1:{$last}{$totalRow}")->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10, 'color' => ['rgb' => '000000']],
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

        $fill($col($first) . "1:{$last}2", '00B0F0');

        foreach ($dates as $i => $date) {
            if ($date->format('l') === 'Sunday') {
                $c = $col($i + 4);
                $fill("{$c}1:{$c}2", 'FF0000');
            }
        }

        foreach ($colors as $cell => $color) {
            $fill($cell, $color);
        }

        if ($totalRow > 3) {
            foreach ([11, 14] as $i) {
                $c = $col($first + $i);
                $fill("{$c}3:{$c}" . ($totalRow - 1), '92D050');
            }
        }

        foreach ([1, 2, 4, 6, 8, 10, 11, 14] as $i) {
            $c = $col($first + $i);
            $sheet->getStyle("{$c}3:{$c}{$totalRow}")
                ->getNumberFormat()->setFormatCode('0.00');
        }
        $otMinutesColumn = $col($first + 9);

        $sheet->getStyle("{$otMinutesColumn}3:{$otMinutesColumn}{$totalRow}")
            ->getNumberFormat()
            ->setFormatCode('0');

        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(20);

        for ($i = 4; $i <= $first + 14; $i++) {
            $sheet->getColumnDimension($col($i))->setWidth($i < $first ? 11 : 10);
        }

        for ($r = 3; $r < $totalRow; $r++) {
            $sheet->getRowDimension($r)->setRowHeight(30);
        }

        $sheet->freezePane('D3');

        return $spreadsheet;
    }

    // Sheet cells to rows for the Blade table
    private function toTable($sheet): array
    {
        $spans = [];
        $hidden = [];

        foreach ($sheet->getMergeCells() as $range) {
            $cells = Coordinate::extractAllCellReferencesInRange($range);
            [[$c1, $r1], [$c2, $r2]] = Coordinate::rangeBoundaries($range);

            $spans[$cells[0]] = [$c2 - $c1 + 1, $r2 - $r1 + 1];

            foreach (array_slice($cells, 1) as $cell) {
                $hidden[$cell] = true;
            }
        }

        $lastColumn = Coordinate::columnIndexFromString($sheet->getHighestColumn());
        $rows = [];

        for ($r = 1; $r <= $sheet->getHighestRow(); $r++) {
            $row = [];

            for ($c = 1; $c <= $lastColumn; $c++) {
                $ref = Coordinate::stringFromColumnIndex($c) . $r;

                if (isset($hidden[$ref])) {
                    continue;
                }

                $fill = $sheet->getStyle($ref)->getFill();

                $row[] = [
                    'column' => $c,
                    'value' => $sheet->getCell($ref)->getFormattedValue(),
                    'colspan' => $spans[$ref][0] ?? 1,
                    'rowspan' => $spans[$ref][1] ?? 1,
                    'color' => $fill->getFillType() === Fill::FILL_SOLID
                        ? $fill->getStartColor()->getRGB()
                        : null,
                ];
            }

            $rows[] = $row;
        }

        return $rows;
    }
}
