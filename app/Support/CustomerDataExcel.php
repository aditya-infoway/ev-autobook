<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/** Demo file banana, Excel padhna aur export karna */
class CustomerDataExcel
{
    public const SHEET = 'Customer Data';
    public const MAX_ROWS = 5000;

    /** Khali demo file: sheet 1 me heading, sheet 2 me samjhane ke liye example */
    public static function template(): Spreadsheet
    {
        $book  = new Spreadsheet();
        $sheet = self::headerSheet($book);

        $col = 1;
        foreach (CustomerDataFields::all() as [$label, $type]) {
            $letter = Coordinate::stringFromColumnIndex($col++);

            // mobile, chassis, aadhar jaise number Excel 9.8E+11 na bana de
            $format = match ($type) {
                'date'  => 'dd-mm-yyyy',
                'money' => '0.00',
                default => '@',
            };
            $sheet->getStyle("{$letter}:{$letter}")->getNumberFormat()->setFormatCode($format);

            $options = self::options($type);
            if ($options) {
                $v = new DataValidation();
                $v->setType(DataValidation::TYPE_LIST)
                    ->setAllowBlank(true)
                    ->setShowDropDown(true)
                    ->setShowErrorMessage(true)
                    ->setFormula1('"' . implode(',', $options) . '"');
                $sheet->setDataValidation("{$letter}2:{$letter}" . (self::MAX_ROWS + 1), $v);
            }
        }

        $help = $book->createSheet();
        $help->setTitle('Instructions');
        $help->fromArray(['Column', 'Instructions', 'Required', 'Example'], null, 'A1');
        $row = 2;
        foreach (CustomerDataFields::all() as $key => [$label, $type]) {
            $hint = match (true) {
                $type === 'date'   => 'Date: dd-mm-yyyy',
                $type === 'money'  => 'Numbers only',
                $type === 'mobile' => 'Enter a 10-digit mobile number',
                (bool) self::options($type) => implode(' / ', self::options($type)),
                default            => 'Text',
            };
            $help->fromArray([$label, $hint, in_array($key, CustomerDataFields::REQUIRED) ? 'Haan' : ''], null, "A{$row}");
            $help->setCellValueExplicit("D{$row}", self::example($key, $type), DataType::TYPE_STRING);
            $row++;
        }
        $help->getStyle('A1:D1')->getFont()->setBold(true);
        foreach (['A' => 32, 'B' => 28, 'C' => 10, 'D' => 28] as $c => $w) {
            $help->getColumnDimension($c)->setWidth($w);
        }

        $book->setActiveSheetIndex(0);

        return $book;
    }

    /** Database ki rows (arrays) ko Excel me */
    public static function export(iterable $rows): Spreadsheet
    {
        $book  = new Spreadsheet();
        $sheet = self::headerSheet($book);

        $n = 2;
        foreach ($rows as $r) {
            $col = 1;
            foreach (CustomerDataFields::all() as $key => [$label, $type]) {
                $cell  = Coordinate::stringFromColumnIndex($col++) . $n;
                $value = (string) ($r[$key] ?? '');
                if ($value === '') continue;

                if ($type === 'money') {
                    $sheet->setCellValueExplicit($cell, $value, DataType::TYPE_NUMERIC);
                } else {
                    if ($type === 'date') $value = date('d-m-Y', strtotime($value));
                    // STRING: "=..." wala text formula ban kar na chale
                    $sheet->setCellValueExplicit($cell, $value, DataType::TYPE_STRING);
                }
            }
            $n++;
        }

        return $book;
    }

    /**
     * Excel/CSV padho.
     * Return: ['rows' => [excelRowNo => data], 'errors' => [..], 'unknown' => [..]]
     */
    public static function read(string $path): array
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $book  = $reader->load($path);
        $sheet = $book->getSheetByName(self::SHEET) ?? $book->getSheet(0);

        // Heading ke naam se column pehchante hain, order badal sakta hai
        $byLabel = [];
        foreach (CustomerDataFields::all() as $key => [$label]) {
            $byLabel[self::norm($label)] = $key;
        }

        $map = $unknown = [];
        $lastCol = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());
        for ($c = 1; $c <= $lastCol; $c++) {
            $letter  = Coordinate::stringFromColumnIndex($c);
            $heading = trim((string) $sheet->getCell($letter . '1')->getValue());
            if ($heading === '') continue;

            $key = $byLabel[self::norm($heading)] ?? null;
            if ($key === null)               $unknown[] = $heading;
            elseif (!in_array($key, $map))   $map[$letter] = $key;
        }

        foreach (CustomerDataFields::REQUIRED as $key) {
            if (!in_array($key, $map)) {
                $label = CustomerDataFields::all()[$key][0];
                return [
                    'rows' => [],
                    'errors' => ["Required column \"{$label}\" is missing. Please use the demo file."],
                    'unknown' => $unknown
                ];
            }
        }

        $lastRow = $sheet->getHighestDataRow();
        if ($lastRow - 1 > self::MAX_ROWS) {
            return [
                'rows' => [],
                'errors' => ['You can import a maximum of ' . self::MAX_ROWS . ' rows per file.'],
                'unknown' => $unknown
            ];
        }

        $fields = CustomerDataFields::all();
        $rows = $errors = [];

        for ($n = 2; $n <= $lastRow; $n++) {
            $data  = array_fill_keys(CustomerDataFields::keys(), null);
            $bad   = [];
            $empty = true;

            foreach ($map as $letter => $key) {
                [$label, $type] = $fields[$key];
                $cell = $sheet->getCell($letter . $n);
                $raw  = $cell->isFormula() ? $cell->getOldCalculatedValue() : $cell->getValue();
                $raw  = is_object($raw) ? (string) $raw : $raw;
                if ($raw === null || trim((string) $raw) === '') continue;

                $empty = false;
                [$value, $error] = self::clean($raw, $type);
                if ($error) $bad[] = "{$label}: {$error}";
                else        $data[$key] = $value;
            }

            if ($empty) continue;

            foreach (CustomerDataFields::REQUIRED as $key) {
                $label = $fields[$key][0];
                if ($data[$key] === null && !preg_grep('/^' . preg_quote($label, '/') . ':/', $bad)) {
                    $bad[] = "{$label}: This field is required.";
                }
            }

            if ($bad) $errors[] = "Row {$n} - " . implode(', ', $bad);
            else      $rows[$n] = $data;
        }

        return ['rows' => $rows, 'errors' => $errors, 'unknown' => $unknown];
    }

    /** @return array{0: ?string, 1: ?string} [value, error] */
    private static function clean(mixed $raw, string $type): array
    {
        if (is_float($raw) && floor($raw) == $raw) $raw = number_format($raw, 0, '.', '');
        $v = trim((string) $raw);

        if ($type === 'date') {
            // Excel ki asli date (serial number)
            if (is_numeric($v) && $v > 1 && $v < 100000) {
                return [ExcelDate::excelToDateTimeObject((float) $v)->format('Y-m-d'), null];
            }
            foreach (['d-m-Y', 'd/m/Y', 'd.m.Y', 'Y-m-d'] as $format) {
                $d = \DateTime::createFromFormat('!' . $format, $v);
                $e = \DateTime::getLastErrors();
                if ($d && (!$e || !$e['warning_count'] && !$e['error_count']) && $d->format('Y') >= 1900) {
                    return [$d->format('Y-m-d'), null];
                }
            }
            return [null, "Invalid date \"{$v}\". Please use dd-mm-yyyy format."];
        }

        if ($type === 'money') {
            $num = str_replace([',', '₹', '%', ' '], '', $v);
            return is_numeric($num) && abs((float) $num) < 1e10
                ? [number_format((float) $num, 2, '.', ''), null]
                : [null, "Invalid numeric value \"{$v}\"."];
        }

        if ($type === 'mobile') {
            $num = preg_replace('/[\s\-]/', '', $v);
            return preg_match('/^\d{10}$/', $num)
            ? [$num, null]
            : [null, 'Mobile number must contain exactly 10 digits.'];
        }

        if ($options = self::options($type)) {
            foreach ($options as $o) {
                if (strcasecmp($o, $v) === 0) return [$o, null];
            }
            return [null, 'Allowed values: ' . implode(' / ', $options) . '.'];
        }

        $max = $type === 'long' ? 5000 : 150;
        return mb_strlen($v) <= $max
            ? [$v, null]
            : [null, "Maximum {$max} characters are allowed."];
    }

    private static function options(string $type): array
    {
        if ($type === 'yesno') return ['Yes', 'No'];

        return str_starts_with($type, 'select:') ? explode(',', substr($type, 7)) : [];
    }

    private static function headerSheet(Spreadsheet $book)
    {
        $sheet = $book->getActiveSheet();
        $sheet->setTitle(self::SHEET);

        $col = 1;
        foreach (CustomerDataFields::all() as $key => [$label]) {
            $letter = Coordinate::stringFromColumnIndex($col++);
            $sheet->setCellValue("{$letter}1", $label);
            $sheet->getColumnDimension($letter)->setWidth(max(14, strlen($label) + 4));
            if (in_array($key, CustomerDataFields::REQUIRED)) {
                $sheet->getStyle("{$letter}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFF2CC');
            }
        }
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->getFont()->setBold(true);
        $sheet->freezePane('B2');

        return $sheet;
    }

    private static function example(string $key, string $type): string
    {
        $special = [
            'customerName' => 'Ramesh Patel', 'mobileNo' => '9876543210', 'cityName' => 'Surat',
            'chassisNo' => 'ME4ABC123456789', 'modelName' => 'Model X', 'bookingNo' => 'BK-001',
        ];
        if (isset($special[$key])) return $special[$key];
        if ($type === 'date') return '15-12-2026';
        if ($type === 'money') return '1000';

        return self::options($type)[0] ?? '';
    }

    private static function norm(string $s): string
    {
        return strtolower(preg_replace('/[^a-z0-9+%&]/i', '', $s));
    }
}
