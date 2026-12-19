<?php
// =====================================================================
// FILE: app/Http/Controllers/Concerns/ExportsExcel.php
// (naya folder "Concerns" bana lo agar nahi hai)
//
// Install (sirf ek baar, agar maatwebsite/excel pehle se installed nahi hai):
//     composer require phpoffice/phpspreadsheet
// =====================================================================

namespace App\Http\Controllers\Concerns;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

trait ExportsExcel
{
    /**
     * Query ka SAARA data (no pagination) Excel me download karta hai.
     *
     * @param string   $fileName  e.g. lead_report_16-10-2026.xlsx
     * @param array    $headings  column headings ("#" automatic add hota hai)
     * @param mixed    $query     filters lagi hui DB query (get() se pehle)
     * @param callable $mapper    function ($row) => [value1, value2, ...]
     */
    protected function downloadExcel(string $fileName, array $headings, $query, callable $mapper)
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Report');

        $headings = array_merge(['#'], $headings);
        $lastCol  = Coordinate::stringFromColumnIndex(count($headings));

        // ---- heading row ----
        foreach ($headings as $i => $h) {
            $col = Coordinate::stringFromColumnIndex($i + 1);
            $sheet->setCellValueExplicit($col . '1', (string) $h, DataType::TYPE_STRING);
            $sheet->getColumnDimension($col)->setWidth($i === 0 ? 6 : 20);
        }

        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1A56DB'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->freezePane('A2');

        // ---- data rows (cursor = memory friendly, saare records) ----
        $rowNo = 2;
        $sn    = 1;

        foreach ($query->cursor() as $r) {
            $values = array_merge([$sn++], $mapper($r));

            foreach ($values as $i => $v) {
                $cell = Coordinate::stringFromColumnIndex($i + 1) . $rowNo;

                // numbers = numeric, baaki sab TEXT (mobile / chassis no ke leading zero na ude)
                if (is_int($v) || is_float($v)) {
                    $sheet->setCellValueExplicit($cell, $v, DataType::TYPE_NUMERIC);
                } else {
                    $sheet->setCellValueExplicit($cell, (string) ($v ?? ''), DataType::TYPE_STRING);
                }
            }
            $rowNo++;
        }

        if ($rowNo > 2) {
            $sheet->setAutoFilter("A1:{$lastCol}" . ($rowNo - 1));
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    protected function exportFileName(string $prefix): string
    {
        return $prefix . '_' . now()->format('d-m-Y_His') . '.xlsx';
    }

    // Payment badge ka same logic (JS getPaymentStatus jaisa)
    protected function exportPaymentStatus($invoiceAmount, $paymentAmount, $totalAmount): string
    {
        $invoice = round((float) $invoiceAmount, 2);
        $payment = round((float) $paymentAmount, 2);
        $total   = round((float) $totalAmount, 2);

        if ($invoice == 0) {
            if ($total == 0) return 'Pending';
            $invoice = $total;
        }
        if ($payment == 0)        return 'Pending';
        if ($payment == $invoice) return 'Completed';
        if ($payment < $invoice)  return 'Short';
        return 'Extra';
    }

    // Booking request status text
    protected function exportRequestStatus($v): string
    {
        return match ((string) $v) {
            '0'     => 'Pending',
            '1'     => 'Approved',
            '2'     => 'Reject',
            '3'     => 'Chassis Pending',
            default => '',
        };
    }

    // Broker / Finance status text (vehicle delivery)
    protected function exportApprovalStatus($v): string
    {
        return match ((string) $v) {
            '0'     => 'Pending',
            '1'     => 'Reject',
            '2'     => 'Approved',
            default => 'N/A',
        };
    }
}