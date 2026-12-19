<?php

namespace App\Http\Controllers;

use App\Models\CompanyYear;
use App\Models\Ladger;
use App\Models\Useraccount;
use App\Models\UserCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Traits\PdfHelper;
use App\Mail\DeliveryMail;
use App\Models\Branch;
use App\Models\Payment;

abstract class Controller
{
    use PdfHelper;

    //
    /**
     * Return financial year start Carbon, end Carbon, and label "YY-YY" for a date.
     * Example: input 2025-11-12 -> returns [2025-04-01, 2026-03-31, "25-26"]
     */
    public function getFinancialYearBounds(Carbon $date)
    {
        $year = (int) $date->year;
        $month = (int) $date->month;

        if ($month >= 4) {
            // FY starts this year Apr 1 and ends next year Mar 31
            $fyStart = Carbon::create($year, 4, 1)->startOfDay();
            $fyEnd   = Carbon::create($year + 1, 3, 31)->endOfDay();
            $startSuffix = substr((string)$year, -2);           // "25"
            $endSuffix   = substr((string)($year + 1), -2);     // "26"
        } else {
            // date is Jan-Mar -> FY started last year Apr 1 and ends this year Mar 31
            $fyStart = Carbon::create($year - 1, 4, 1)->startOfDay();
            $fyEnd   = Carbon::create($year, 3, 31)->endOfDay();
            $startSuffix = substr((string)($year - 1), -2);
            $endSuffix   = substr((string)$year, -2);
        }

        $fyLabel = $startSuffix . '-' . $endSuffix; // "25-26"
        return [$fyStart, $fyEnd, $fyLabel];
    }

    public function getFinancialYearFromCompany()
    {
        $companyyearId = Session::get('companyyearId');

        if (!$companyyearId) {
            return null;
        }

        // 1) Get CompanyYear record
        $companyYear = CompanyYear::where('id', $companyyearId)
            ->where('delete', false)
            ->first();

        if (!$companyYear) {
            return null;
        }

        // 2) Get start & end dates
        $startDate = Carbon::parse($companyYear->startDate);
        $endDate   = Carbon::parse($companyYear->endDate);

        // 3) Generate FY label (YY-YY)
        $startSuffix = $startDate->format('y'); // e.g. 25
        $endSuffix   = $endDate->format('y');   // e.g. 26

        $fyLabel = $startSuffix . '-' . $endSuffix;

        return [
            'fyStart' => $startDate->startOfDay(),
            'fyEnd'   => $endDate->endOfDay(),
            'fyLabel' => $fyLabel
        ];
    }

    public static function numberToWordsIndian($number)
    {
        $number = round($number, 2);

        $words = [
            0 => '',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety',
        ];

        $digits = [
            '',
            'Hundred',
            'Thousand',
            'Lakh',
            'Crore'
        ];

        $no = floor($number);
        $point = round(($number - $no) * 100);

        if ($no == 0) {
            return 'Zero Only';
        }

        $str = [];
        $i = 0;

        while ($no > 0) {
            // First group = 3 digits, then groups of 2 digits
            $divider = ($i == 0) ? 1000 : 100;

            $chunk = $no % $divider;
            $no = floor($no / $divider);

            if ($chunk) {
                $chunkWords = '';

                // Handle 3-digit chunk (for first group)
                if ($divider == 1000 && $chunk > 99) {
                    $hundreds = floor($chunk / 100);
                    $remainder = $chunk % 100;

                    $chunkWords .= $words[$hundreds] . ' Hundred ';

                    if ($remainder > 0) {
                        if ($remainder < 21) {
                            $chunkWords .= $words[$remainder] . ' ';
                        } else {
                            $chunkWords .=
                                $words[floor($remainder / 10) * 10] . ' ' .
                                $words[$remainder % 10] . ' ';
                        }
                    }
                } else {
                    if ($chunk < 21) {
                        $chunkWords .= $words[$chunk] . ' ';
                    } else {
                        $chunkWords .=
                            $words[floor($chunk / 10) * 10] . ' ' .
                            $words[$chunk % 10] . ' ';
                    }
                }

                $label = '';

                if ($i == 0) {
                    $label = '';
                } elseif ($i == 1) {
                    $label = 'Thousand';
                } elseif ($i == 2) {
                    $label = 'Lakh';
                } elseif ($i == 3) {
                    $label = 'Crore';
                }

                $str[] = trim($chunkWords . ' ' . $label);
            }

            $i++;
        }

        $result = trim(implode(' ', array_reverse($str)));

        if ($point > 0) {
            if ($point < 21) {
                $result .= ' and ' . $words[$point];
            } else {
                $result .= ' and ' .
                    $words[floor($point / 10) * 10] . ' ' .
                    $words[$point % 10];
            }

            $result .= ' Paise';
        }

        return preg_replace('/\s+/', ' ', trim($result)) . ' Only';
    }

    public static function indian($num) {
        $num = number_format((float)$num, 2, '.', '');
        $x = explode('.', $num);
        $int = $x[0];
        $dec = $x[1];

        $last3 = substr($int, -3);
        $rest = substr($int, 0, -3);
        if ($rest != '') {
            $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
            $formatted = $rest . "," . $last3;
        } else {
            $formatted = $last3;
        }

        return $formatted . "." . $dec;
    }

    public function excelDateToMysql($value)
    {
        if (!$value) return null;

        // If Excel numeric date
        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                ->format('Y-m-d');
        }

        // If string date like 10/12/2025 or 10-12-2025
        try {
            return \Carbon\Carbon::createFromFormat('m/d/Y', $value)->format('Y-m-d');
        } catch (\Exception $e) {
            try {
                return \Carbon\Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }
    }

    /**
     * Company ki purchaseBillSerial setting: 'Individual Series' (default) ya 'Common Series'
     */
    protected function getPurchaseBillSerialType($companyId)
    {
        $type = DB::table('company')->where('id', $companyId)->value('purchaseBillSerial');
        return $type === 'Common Series' ? 'Common Series' : 'Individual Series';
    }

    /**
     * MERGE mode: vehicle + accessories + spare part teeno ka ek common serial.
     * Format: prefix/FY/001
     * Teeno tables ki last billNo ka aakhri number dekh kar max + 1 banata hai.
     */
    protected function mergedPurchaseBillNoGenerate($companyId)
    {
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('purchasePrefix') ?? '';

        $fyData  = $this->getFinancialYearFromCompany();
        $fyLabel = $fyData['fyLabel'] ?? null;

        $tables = ['purchase', 'accessoriesipurchase', 'sparepartpurchase'];

        $maxSeq = 0;
        foreach ($tables as $table) {
            // billNo ka last segment (/ ke baad wala number) nikaal ke max lo
            // delete filter jaan bhoojkar nahi lagaya, taaki delete hui bill ka number dobara na bane
            $seq = (int) DB::table($table)
                ->where('companyId', $companyId)
                ->where('companyyearId', $companyyearId)
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(billNo, '/', -1) AS UNSIGNED)) as maxSeq")
                ->value('maxSeq');

            if ($seq > $maxSeq) {
                $maxSeq = $seq;
            }
        }

        $seqPadded = str_pad($maxSeq + 1, 3, '0', STR_PAD_LEFT);

        return sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);
    }

    /**
     * MERGE mode (sales): vehicle sales + direct sales + spare part sales ka ek common serial.
     * Setting wahi: company.purchaseBillSerial
     * Prefix: company.invoicePrefix
     * Format: prefix/FY/001
     */
    protected function mergedSalesInvoiceNoGenerate($companyId)
    {
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('invoicePrefix') ?? '';

        $fyData  = $this->getFinancialYearFromCompany();
        $fyLabel = $fyData['fyLabel'] ?? null;

        // table, invoice number wala column, year wala column
        $sources = [
            ['table' => 'booking',        'col' => 'invoiceNo', 'yearCol' => 'invoiceCompanyYearId'],
            ['table' => 'directsales',    'col' => 'billNo',    'yearCol' => 'companyyearId'],
            ['table' => 'sparepartsales', 'col' => 'invoiceNo', 'yearCol' => 'companyyearId'],
        ];

        $maxSeq = 0;
        foreach ($sources as $s) {
            // delete filter jaan bhoojkar nahi lagaya, taaki delete hui entry ka number dobara na bane
            $seq = (int) DB::table($s['table'])
                ->where('companyId', $companyId)
                ->where($s['yearCol'], $companyyearId)
                ->whereNotNull($s['col'])
                ->where($s['col'], '!=', '')
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX({$s['col']}, '/', -1) AS UNSIGNED)) as maxSeq")
                ->value('maxSeq');

            if ($seq > $maxSeq) {
                $maxSeq = $seq;
            }
        }

        $seqPadded = str_pad($maxSeq + 1, 3, '0', STR_PAD_LEFT);

        return sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);
    }

    public function vehiclePurchaseBillNoGenerate($companyId){
        if ($this->getPurchaseBillSerialType($companyId) === 'Common Series') {
            return $this->mergedPurchaseBillNoGenerate($companyId);
        }

        $companyyearId = Session::get('companyyearId');

        // get prefix from companies table (assumes table 'companies' with column 'purchasePrefix')
        $prefix = DB::table('company')->where('id', $companyId)->value('purchasePrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count purchases for this company inside the same financial year
        $existingCount = DB::table('purchase')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $billNo = sprintf('%s/%s/%s/%s', $prefix,'V', $fyLabel, $seqPadded);

        return $billNo;
    }

    public function vehicleDirectSalesBillNoGenerate($companyId){
        if ($this->getPurchaseBillSerialType($companyId) === 'Common Series') {
            return $this->mergedSalesInvoiceNoGenerate($companyId);
        }

        $companyyearId = Session::get('companyyearId');

        // get prefix from companies table (assumes table 'companies' with column 'invoicePrefix')
        $prefix = DB::table('company')->where('id', $companyId)->value('invoicePrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count directsales for this company inside the same financial year
        $existingCount = DB::table('directsales')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $billNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $billNo;
    }

    public function vehiclePurchaseOrderNoGenerate($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('vehiclePurchaseOrderPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('purchaseorder')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $orderNo = sprintf('%s/%s/%s/%s', $prefix,'V', $fyLabel, $seqPadded);

        return $orderNo;
    }

    public function accessoriesPurchaseBillNoGenerate($companyId){
        if ($this->getPurchaseBillSerialType($companyId) === 'Common Series') {
            return $this->mergedPurchaseBillNoGenerate($companyId);
        }

        $companyyearId = Session::get('companyyearId');

        // get prefix from companies table (assumes table 'companies' with column 'purchasePrefix')
        $prefix = DB::table('company')->where('id', $companyId)->value('purchasePrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count accessoriesipurchase for this company inside the same financial year
        $existingCount = DB::table('accessoriesipurchase')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $billNo = sprintf('%s/%s/%s/%s', $prefix,'A', $fyLabel, $seqPadded);

        return $billNo;
    }

    public function sparePartPurchaseBillNoGenerate($companyId){
        if ($this->getPurchaseBillSerialType($companyId) === 'Common Series') {
            return $this->mergedPurchaseBillNoGenerate($companyId);
        }

        $companyyearId = Session::get('companyyearId');

        // get prefix from companies table (assumes table 'companies' with column 'purchasePrefix')
        $prefix = DB::table('company')->where('id', $companyId)->value('purchasePrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count sparepartpurchase for this company inside the same financial year
        $existingCount = DB::table('sparepartpurchase')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $billNo = sprintf('%s/%s/%s/%s', $prefix,'SP', $fyLabel, $seqPadded);

        return $billNo;
    }

    public function accessoriesPurchaseOrderNoGenerate($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('accessoriesPurchaseOrderPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('accessoriespurchaseorder')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $orderNo = sprintf('%s/%s/%s/%s', $prefix,'A', $fyLabel, $seqPadded);

        return $orderNo;
    }

    public function sparePartPurchaseOrderNoGenerate($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('sparePartPurchaseOrderPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('sparepartpurchaseorder')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $orderNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $orderNo;
    }

    public function sparePartInvoiceNoGenerate($companyId){
        if ($this->getPurchaseBillSerialType($companyId) === 'Common Series') {
            return $this->mergedSalesInvoiceNoGenerate($companyId);
        }

        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('invoicePrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('sparepartsales')
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->where('companyyearId', $companyyearId)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $invoiceNo = sprintf('%s/%s/%s/%s', $prefix, 'SP', $fyLabel, $seqPadded);

        return $invoiceNo;
    }

    public function generateQuotationNo($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('quotationPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('lead')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('createQuotation', 1)
            ->where('delete', 0)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $quotationNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $quotationNo;

    }

    public function generateLeadNo($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('leadPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('lead')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('delete', 0)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $quotationNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $quotationNo;

    }

    public function generateBookingNo($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('bookingPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count booking for this company inside the same financial year
        $existingCount = DB::table('booking')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('companyyearId', $companyyearId)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $bookingNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $bookingNo;
    }

    public function generateInvoiceNo($companyId){
        if ($this->getPurchaseBillSerialType($companyId) === 'Common Series') {
            return $this->mergedSalesInvoiceNoGenerate($companyId);
        }

        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('invoicePrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count booking for this company inside the same financial year
        $existingCount = DB::table('booking')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('invoiceCompanyYearId', $companyyearId)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $invoiceNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $invoiceNo;
    }

    public function vehicleStockTrasferCodeGenerate($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('stockTransferPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('stocktransfer')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('delete', 0)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $stockTransferCode = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $stockTransferCode;

    }

    public function generateCashPaymentCode($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('cashPaymentPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count payment for this company inside the same financial year
        //    - assumes payment table is named 'payment' and date column is 'date'
        $existingCount = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('voucherType', 'CASH PAYMENT')
            ->where('delete', false)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $unicode = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $unicode;

    }

    public function generateBankPaymentCode($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('bankPaymentPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count payment for this company inside the same financial year
        $existingCount = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('voucherType', 'BANK PAYMENT')
            ->where('delete', false)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $unicode = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $unicode;

    }

    public function generateCashReceiptCode($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('cashReceptPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count payment for this company inside the same financial year
        //    - assumes payment table is named 'payment' and date column is 'date'
        $existingCount = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('voucherType', 'CASH RECEIPT')
            ->where('delete', false)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $unicode = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $unicode;

    }

    public function generateBankReceiptCode($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('bankReceptPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count payment for this company inside the same financial year
        $existingCount = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('voucherType', 'BANK RECEIPT')
            ->where('delete', false)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $unicode = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $unicode;

    }

    public function generateContraCode($companyId){
        $companyyearId = Session::get('companyyearId');

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count payment for this company inside the same financial year
        $existingCount = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('voucherType', 'CONTRA')
            ->where('delete', false)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $unicode = sprintf('%s/%s', $fyLabel, $seqPadded);

        return $unicode;

    }

    public function generateJournalEntriesCode($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('journalPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        // count payment for this company inside the same financial year
        $existingCount = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('voucherType', 'JOURNAL ENTRIES')
            ->where('delete', false)
            ->count();

        // next sequence (zero-padded to 3 digits)
        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        // final bill no
        $unicode = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $unicode;

    }

    public function generateJobCardNo($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('jobCardPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('jobcard')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('delete', 0)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $jobCardNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $jobCardNo;

    }

    public function jobCardInvoiceNoGenerate($companyId)
    {
        $prefix  = trim((string) DB::table('company')->where('id', $companyId)->value('invoicePrefix')) ?: 'JCI';
        $fyLabel = $this->getFinancialYearFromCompany()['fyLabel'] ?? null;

        $maxSeq = (int) DB::table('jobcard')
            ->where('companyId', $companyId)
            ->where('companyyearId', Session::get('companyyearId'))
            ->whereNotNull('jcInvoiceNo')
            ->selectRaw("MAX(CAST(SUBSTRING_INDEX(jcInvoiceNo, '/', -1) AS UNSIGNED)) as maxSeq")
            ->value('maxSeq');

        return sprintf('%s/%s/%s', $prefix, $fyLabel, str_pad($maxSeq + 1, 3, '0', STR_PAD_LEFT));
    }

    public function generateGatePassNo($companyId){
        $companyyearId = Session::get('companyyearId');

        $prefix = DB::table('company')->where('id', $companyId)->value('gatePassPrefix') ?? '';

        $fyData = $this->getFinancialYearFromCompany();

        $fyLabel = $fyData['fyLabel'] ?? null;

        $existingCount = DB::table('gatepass')
            ->where('companyId', $companyId)
            ->where('companyyearId', $companyyearId)
            ->where('delete', 0)
            ->count();

        $nextSeq = $existingCount + 1;
        $seqPadded = str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

        $gatePassNo = sprintf('%s/%s/%s', $prefix, $fyLabel, $seqPadded);

        return $gatePassNo;

    }

    // Format: EST/25-26/001
    public function generateEstimateNo($companyId): string
    {
        $ESTIMATE_PREFIX = 'EST';
        $fyLabel = $this->getFinancialYearFromCompany()['fyLabel'] ?? null;

        // delete filter nahi lagaya, taaki delete hue estimate ka number dobara na bane
        $maxSeq = (int) DB::table('gatepassestimate')
            ->where('companyId', $companyId)
            ->where('companyyearId', Session::get('companyyearId'))
            ->selectRaw("MAX(CAST(SUBSTRING_INDEX(estimateNo, '/', -1) AS UNSIGNED)) as maxSeq")
            ->value('maxSeq');

        return sprintf('%s/%s/%s', $ESTIMATE_PREFIX, $fyLabel, str_pad($maxSeq + 1, 3, '0', STR_PAD_LEFT));
    }

     public function purchaseGSTLedger($companyId, $purchaseId, $accessoriesipurchaseId, $cgst, $sgst, $igst, $createdBy, $createdType)
    {
        // ✅ Get GST Accounts
        $purchaseCgstAcc = Useraccount::where('groupId', 8)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['purchase cgst'])
            ->first();

        $cgstAcc = Useraccount::where('groupId', 8)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['cgst'])
            ->first();

        $purchaseSgstAcc = Useraccount::where('groupId', 8)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['purchase sgst'])
            ->first();

        $sgstAcc = Useraccount::where('groupId', 8)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['sgst'])
            ->first();

        $purchaseIgstAcc = Useraccount::where('groupId', 8)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['purchase igst'])
            ->first();

        $igstAcc = Useraccount::where('groupId', 8)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['igst'])
            ->first();

        $today = date('Y-m-d');
        $addType = Session::get('app_mode');

        // ✅ CGST Entry
        if ($cgst > 0 && $purchaseCgstAcc) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $purchaseCgstAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $cgst,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $purchaseCgstAcc->updateBalance($cgst, 'DR');

            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $cgstAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $cgst,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $cgstAcc->updateBalance($cgst, 'DR');
        }

        // ✅ SGST Entry
        if ($sgst > 0 && $purchaseSgstAcc) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $purchaseSgstAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $sgst,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $purchaseSgstAcc->updateBalance($sgst, 'DR');

            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $sgstAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $sgst,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $sgstAcc->updateBalance($sgst, 'DR');
        }

        // ✅ IGST Entry
        if ($igst > 0 && $purchaseIgstAcc) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $purchaseIgstAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $igst,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $purchaseIgstAcc->updateBalance($igst, 'DR');

            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $igstAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $igst,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $igstAcc->updateBalance($igst, 'DR');
        }
    }

    public function purchaseLedger($companyId, $purchaseId, $accessoriesipurchaseId, $totalValue, $createdBy, $createdType)
    {
        // Get GST Accounts
        $purchaseLedger = Useraccount::where('groupId', 24)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['purchase ledger'])
            ->first();

        $today = date('Y-m-d');
        $addType = Session::get('app_mode');

        // CGST Entry
        if ($totalValue > 0 && $purchaseLedger) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $purchaseLedger->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $totalValue,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $purchaseLedger->updateBalance($totalValue, 'DR');
        }
    }

    public function purchaseFreightInsuranceOtherLedger($companyId, $purchaseId, $accessoriesipurchaseId, $freightCharge, $insurance, $otherCharge, $createdBy, $createdType)
    {
        // Get Accounts
        $freightChargeAcc = Useraccount::where('groupId', 38)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['freight charge'])
            ->first();

        $purchaseInsuranceAcc = Useraccount::where('groupId', 39)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['purchase insurance'])
            ->first();

        $otherChargeAcc = Useraccount::where('groupId', 38)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['other charge'])
            ->first();

        $today = date('Y-m-d');
        $addType = Session::get('app_mode');

        // Freight Charge Entry
        if ($freightCharge > 0 && $freightChargeAcc) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $freightChargeAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $freightCharge,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $freightChargeAcc->updateBalance($freightCharge, 'DR');
        }

        // Insurance Entry
        if ($insurance > 0 && $purchaseInsuranceAcc) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $purchaseInsuranceAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $insurance,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $purchaseInsuranceAcc->updateBalance($insurance, 'DR');
        }

        // Other Charge Entry
        if ($otherCharge > 0 && $otherChargeAcc) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $otherChargeAcc->id,
                'purchaseId' => $purchaseId,
                'accessoriesipurchaseId' => $accessoriesipurchaseId,
                'date' => $today,
                'paymentCollectedByModules' => 'PUR',
                'debit' => $otherCharge,
                'credit' => 0,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $otherChargeAcc->updateBalance($otherCharge, 'DR');
        }
    }

    public function purchaseRoundOffLedger($companyId, $purchaseId, $accessoriesipurchaseId, $roundAmount, $createdBy, $createdType)
    {
        // Get Accounts
        $acc = Useraccount::where('groupId', 38)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['round off expenses'])
            ->first();

        if (!$acc || $roundAmount == 0) return;

        $today = date('Y-m-d');
        $addType = Session::get('app_mode');

        // DR / CR decide
        $debit  = $roundAmount > 0 ? abs($roundAmount) : 0;
        $credit = $roundAmount < 0 ? abs($roundAmount) : 0;

        // round off Entry
        Ladger::create([
            'companyId' => $companyId,
            'useraccountId' => $acc->id,
            'purchaseId' => $purchaseId,
            'accessoriesipurchaseId' => $accessoriesipurchaseId,
            'date' => $today,
            'paymentCollectedByModules' => 'PUR',
            'debit' => $debit,
            'credit' => $credit,
            'addType' => $addType,
            'createdBy' => $createdBy,
            'createdType' => $createdType,
        ]);

        // Balance update
        $acc->updateBalance(abs($roundAmount), $roundAmount > 0 ? 'DR' : 'CR');
        
    }

    public function salesLedger($companyId, $leadId, $totalValue, $createdBy, $createdType)
    {
        // Get GST Accounts
        $salesLedger = Useraccount::where('groupId', 27)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['sales ledger'])
            ->first();

        $today = date('Y-m-d');
        $addType = Session::get('app_mode');

        // CGST Entry
        if ($totalValue > 0 && $salesLedger) {
            Ladger::create([
                'companyId' => $companyId,
                'useraccountId' => $salesLedger->id,
                'leadId' => $leadId,
                'date' => $today,
                'paymentCollectedByModules' => 'SALE',
                'debit' => 0,
                'credit' => $totalValue,
                'addType' => $addType,
                'createdBy' => $createdBy,
                'createdType' => $createdType,
            ]);

            $salesLedger->updateBalance($totalValue, 'CR');
        }
    }

    public function updatePurchaseGSTLedger($companyId, $purchaseId, $accessoriesipurchaseId, $cgst, $sgst, $igst, $createdBy, $createdType)
    {
        $today   = date('Y-m-d');
        $addType = Session::get('app_mode');

        $gstAccounts = [
            [
                'purchase' => 'purchase cgst',
                'actual'   => 'cgst',
                'amount'   => $cgst
            ],
            [
                'purchase' => 'purchase sgst',
                'actual'   => 'sgst',
                'amount'   => $sgst
            ],
            [
                'purchase' => 'purchase igst',
                'actual'   => 'igst',
                'amount'   => $igst
            ]
        ];

        foreach ($gstAccounts as $row) {

            $accounts = [
                $row['purchase'],
                $row['actual']
            ];

            foreach ($accounts as $accountName) {

                $acc = Useraccount::where('groupId', 8)
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->whereRaw('LOWER(accountName) = ?', [$accountName])
                    ->first();

                if (!$acc) continue;

                $newAmount = floatval($row['amount']);

                // 🔹 OLD ENTRY FIND
                $oldEntry = Ladger::where('companyId', $companyId)
                    ->where('useraccountId', $acc->id)
                    ->where(function ($q) use ($purchaseId, $accessoriesipurchaseId) {

                        if (!empty($purchaseId)) {
                            $q->where('purchaseId', $purchaseId);
                        }

                        if (!empty($accessoriesipurchaseId)) {
                            $q->orWhere('accessoriesipurchaseId', $accessoriesipurchaseId);
                        }

                    })
                    ->first();

                $oldAmount = $oldEntry ? floatval($oldEntry->debit) : 0;

                // 🔹 DIFFERENCE
                $difference = $newAmount - $oldAmount;

                // 🔹 UPDATE / CREATE
                if ($oldEntry) {

                    if ($newAmount > 0) {
                        $oldEntry->update([
                            'debit'  => $newAmount,
                            'credit' => 0,
                        ]);
                    } else {
                        // delete if zero
                        $oldEntry->delete();
                    }

                } else {

                    if ($newAmount > 0) {
                        Ladger::create([
                            'companyId' => $companyId,
                            'useraccountId' => $acc->id,
                            'purchaseId' => $purchaseId,
                            'accessoriesipurchaseId' => $accessoriesipurchaseId,
                            'date' => $today,
                            'paymentCollectedByModules' => 'PUR',
                            'debit' => $newAmount,
                            'credit' => 0,
                            'addType' => $addType,
                            'createdBy' => $createdBy,
                            'createdType' => $createdType,
                        ]);
                    }
                }

                // 🔹 BALANCE UPDATE
                if ($difference != 0) {
                    $acc->updateBalance(
                        abs($difference),
                        $difference > 0 ? 'DR' : 'CR'
                    );
                }
            }
        }
    }

    public function updatePurchaseLedger($companyId, $purchaseId, $accessoriesipurchaseId, $totalValue, $createdBy, $createdType)
    {
        $today   = date('Y-m-d');
        $addType = Session::get('app_mode');

        $acc = Useraccount::where('groupId', 24)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['purchase ledger'])
            ->first();

        $newAmount = floatval($totalValue);

        // 🔹 OLD ENTRY FIND
        $oldEntry = Ladger::where('companyId', $companyId)
            ->where('useraccountId', $acc->id)
            ->where(function ($q) use ($purchaseId, $accessoriesipurchaseId) {

                if (!empty($purchaseId)) {
                    $q->where('purchaseId', $purchaseId);
                }

                if (!empty($accessoriesipurchaseId)) {
                    $q->orWhere('accessoriesipurchaseId', $accessoriesipurchaseId);
                }

            })
            ->first();

        $oldAmount = $oldEntry ? floatval($oldEntry->debit) : 0;

        // 🔹 DIFFERENCE
        $difference = $newAmount - $oldAmount;

        // 🔹 UPDATE / CREATE
        if ($oldEntry) {

            if ($newAmount > 0) {
                $oldEntry->update([
                    'debit'  => $newAmount,
                    'credit' => 0,
                ]);
            } else {
                // delete if zero
                $oldEntry->delete();
            }

        } else {

            if ($newAmount > 0) {
                Ladger::create([
                    'companyId' => $companyId,
                    'useraccountId' => $acc->id,
                    'purchaseId' => $purchaseId,
                    'accessoriesipurchaseId' => $accessoriesipurchaseId,
                    'date' => $today,
                    'paymentCollectedByModules' => 'PUR',
                    'debit' => $newAmount,
                    'credit' => 0,
                    'addType' => $addType,
                    'createdBy' => $createdBy,
                    'createdType' => $createdType,
                ]);
            }
        }

        // 🔹 BALANCE UPDATE
        if ($difference != 0) {
            $acc->updateBalance(
                abs($difference),
                $difference > 0 ? 'DR' : 'CR'
            );
        }
            
        
    }

    public function updatePurchaseFreightInsuranceOtherLedger($companyId, $purchaseId, $accessoriesipurchaseId, $freightCharge, $insurance, $otherCharge, $createdBy, $createdType) {
        $today   = date('Y-m-d');
        $addType = Session::get('app_mode');

        $entries = [
            [
                'groupId' => 38,
                'name'    => 'freight charge',
                'amount'  => $freightCharge
            ],
            [
                'groupId' => 39,
                'name'    => 'purchase insurance',
                'amount'  => $insurance
            ],
            [
                'groupId' => 38,
                'name'    => 'other charge',
                'amount'  => $otherCharge
            ]
        ];

        foreach ($entries as $row) {

            $acc = Useraccount::where('groupId', $row['groupId'])
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->whereRaw('LOWER(accountName) = ?', [$row['name']])
                ->first();

            if (!$acc) continue;

            $newAmount = floatval($row['amount']);

            // 🔹 OLD ENTRY FIND
            $oldEntry = Ladger::where('companyId', $companyId)
                ->where('useraccountId', $acc->id)
                ->where(function ($q) use ($purchaseId, $accessoriesipurchaseId) {

                    if (!empty($purchaseId)) {
                        $q->where('purchaseId', $purchaseId);
                    }

                    if (!empty($accessoriesipurchaseId)) {
                        $q->orWhere('accessoriesipurchaseId', $accessoriesipurchaseId);
                    }

                })
                ->first();

            $oldAmount = $oldEntry ? floatval($oldEntry->debit) : 0;

            // 🔹 DIFFERENCE
            $difference = $newAmount - $oldAmount;

            // 🔹 UPDATE / CREATE / DELETE
            if ($oldEntry) {

                if ($newAmount > 0) {
                    $oldEntry->update([
                        'debit'  => $newAmount,
                        'credit' => 0,
                    ]);
                } else {
                    $oldEntry->delete();
                }

            } else {

                if ($newAmount > 0) {
                    Ladger::create([
                        'companyId' => $companyId,
                        'useraccountId' => $acc->id,
                        'purchaseId' => $purchaseId,
                        'accessoriesipurchaseId' => $accessoriesipurchaseId,
                        'date' => $today,
                        'paymentCollectedByModules' => 'PUR',
                        'debit' => $newAmount,
                        'credit' => 0,
                        'addType' => $addType,
                        'createdBy' => $createdBy,
                        'createdType' => $createdType,
                    ]);
                }
            }

            // 🔹 BALANCE UPDATE
            if ($difference != 0) {
                $acc->updateBalance(
                    abs($difference),
                    $difference > 0 ? 'DR' : 'CR'
                );
            }
        }
    }

    public function updatePurchaseRoundOffLedger($companyId, $purchaseId, $accessoriesipurchaseId, $roundAmount, $createdBy, $createdType) {
        $today   = date('Y-m-d');
        $addType = Session::get('app_mode');

        // 🔹 Get Account
        $acc = Useraccount::where('groupId', 38)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', ['round off expenses'])
            ->first();

        if (!$acc) return;

        $newAmount = floatval($roundAmount);

        // 🔹 OLD ENTRY FIND
        $oldEntry = Ladger::where('companyId', $companyId)
            ->where('useraccountId', $acc->id)
            ->where(function ($q) use ($purchaseId, $accessoriesipurchaseId) {

                if (!empty($purchaseId)) {
                    $q->where('purchaseId', $purchaseId);
                }

                if (!empty($accessoriesipurchaseId)) {
                    $q->orWhere('accessoriesipurchaseId', $accessoriesipurchaseId);
                }

            })
            ->first();

        // 🔹 OLD AMOUNT (handle DR/CR both)
        $oldAmount = 0;
        if ($oldEntry) {
            $oldAmount = $oldEntry->debit > 0
                ? floatval($oldEntry->debit)
                : -floatval($oldEntry->credit);
        }

        // 🔹 DIFFERENCE
        $difference = $newAmount - $oldAmount;

        // 🔹 DELETE IF ZERO
        if ($newAmount == 0) {
            if ($oldEntry) {
                $oldEntry->delete();
            }
        } else {

            // DR / CR decide
            $debit  = $newAmount > 0 ? abs($newAmount) : 0;
            $credit = $newAmount < 0 ? abs($newAmount) : 0;

            if ($oldEntry) {
                // 🔹 UPDATE
                $oldEntry->update([
                    'debit'  => $debit,
                    'credit' => $credit,
                ]);
            } else {
                // 🔹 CREATE
                Ladger::create([
                    'companyId' => $companyId,
                    'useraccountId' => $acc->id,
                    'purchaseId' => $purchaseId,
                    'accessoriesipurchaseId' => $accessoriesipurchaseId,
                    'date' => $today,
                    'paymentCollectedByModules' => 'PUR',
                    'debit' => $debit,
                    'credit' => $credit,
                    'addType' => $addType,
                    'createdBy' => $createdBy,
                    'createdType' => $createdType,
                ]);
            }
        }

        // 🔹 BALANCE UPDATE
        if ($difference != 0) {
            $acc->updateBalance(
                abs($difference),
                $difference > 0 ? 'DR' : 'CR'
            );
        }
    }

    public function getRequiredAccount($companyId, $accountName, $groupId)
    {
        $account = Useraccount::where('groupId', $groupId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->whereRaw('LOWER(accountName) = ?', [strtolower($accountName)])
            ->first();

        if (!$account) {
            throw new \Exception("Please create {$accountName} account first.");
        }

        return $account;
    }

    public function sendDeliveryChallanEmail($companyId, $leadId)
    {
        try {

            // PDF me bahut saari images hoti hain
            @ini_set('memory_limit', '512M');
            @set_time_limit(120);

            $mainDb = config('database.connections.mysql.database');

            /* ---------------- COMPANY ---------------- */
            $userCompany = UserCompany::leftJoin("$mainDb.state", 'state.id', '=', 'usercompany.stateId')
                ->leftJoin("$mainDb.city", 'city.id', '=', 'usercompany.cityId')
                ->where('usercompany.companyId', $companyId)
                ->select('usercompany.*', 'state.stateName', 'city.cityName')
                ->first();

            if (!$userCompany) {
                Log::warning('Delivery Email: Company not found', ['companyId' => $companyId]);
                return;
            }


            if ($userCompany->emailMessageSetting != 'Yes') {
                return;
            }

            /* ---------------- LEAD (deliveryPrint jaisi hi query) ---------------- */
            $lead = DB::table('lead')
                ->leftJoin('booking', 'booking.leadID', '=', 'lead.id')
                ->leftJoin('purchasedetails', 'purchasedetails.id', '=', 'booking.purchasedetailsId')
                ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
                ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
                ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
                ->leftJoin('useraccount as fac', 'lead.financeLedgerId', '=', 'fac.id')
                ->leftJoin('finance as f', 'lead.financeId', '=', 'f.id')
                ->leftJoin('financescheme as fs', 'lead.financeschemeId', '=', 'fs.id')
                // NOTE: agar company/employee table main DB me hai to $mainDb prefix rakho,
                // company DB me hai to prefix hata do
                ->leftJoin("$mainDb.company as com", function ($join) {
                    $join->on('com.id', '=', 'lead.createdBy')
                        ->where('lead.createdType', 'Super Admin');
                })
                ->leftJoin('branch as br', function ($join) {
                    $join->on('br.id', '=', 'lead.createdBy')
                        ->whereIn('lead.createdType', ['Branch', 'Main Branch']);
                })
                ->leftJoin("$mainDb.employee as emp", function ($join) {
                    $join->on('emp.id', '=', 'lead.createdBy')
                        ->whereNotIn('lead.createdType', ['Super Admin', 'Branch', 'Main Branch']);
                })
                ->select(
                    'lead.*',
                    'booking.*',
                    'booking.branchId as bookingBranchId',
                    'purchasedetails.chassisNo',
                    'purchasedetails.batteryNo',
                    'purchasedetails.keyNo',
                    'purchasedetails.motorNo',
                    'models.modelName',
                    'variant.variantName',
                    'colour.colourName',
                    'fac.accountName as financeName',
                    'f.salesExecutiveName',
                    'fs.schemeName',
                    DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                    DB::raw("COALESCE(com.contactNo, br.mobileNo, emp.mobileNo) as createdByMobileNo")
                )
                ->where('lead.id', $leadId)
                ->first();

            if (!$lead) {
                Log::warning('Delivery Email: Lead not found', ['leadId' => $leadId]);
                return;
            }

            /* ---------------- BRANCH ---------------- */
            $branch = Branch::leftJoin("$mainDb.state", 'state.id', '=', 'branch.stateId')
                ->leftJoin("$mainDb.city", 'city.id', '=', 'branch.cityId')
                ->where('branch.companyId', $companyId)
                ->where('branch.id', $lead->bookingBranchId)
                ->select('branch.*', 'state.stateName', 'city.cityName')
                ->first();

            /* ---------------- CUSTOMER ---------------- */
            $useraccount = Useraccount::leftJoin("$mainDb.state", 'state.id', '=', 'useraccount.stateId')
                ->leftJoin("$mainDb.city", 'city.id', '=', 'useraccount.cityId')
                ->where('useraccount.companyId', $companyId)
                ->where('useraccount.id', $lead->useraccountId)
                ->select('useraccount.*', 'state.stateName', 'city.cityName')
                ->first();

            if (!$useraccount || empty($useraccount->email)) {
                Log::warning('Delivery Email: Customer email not found', [
                    'leadId'        => $leadId,
                    'useraccountId' => $lead->useraccountId ?? null,
                ]);
                return;
            }

            /* ---------------- PAYMENTS ---------------- */
            $paymentList = Payment::where('leadId', $leadId)
                ->where('companyId', $companyId)
                ->where('managePayment', 'Lead')
                ->where('delete', 0)
                ->get();

            /* ---------------- PDF ---------------- */
            // View ke andar images ko base64 karne ke liye helper (closure)
            $pdfImg = fn ($path, $w = 300, $h = 220) => $this->pdfImage($path, $w, $h);

            $pdf = Pdf::loadView('pages.delivery_print', [
                'lead'        => $lead,
                'userCompany' => $userCompany,
                'branch'      => $branch,
                'useraccount' => $useraccount,
                'paymentList' => $paymentList,
                'isPdf'       => true,     // print button, JS, 2nd copy sab band
                'pdfImg'      => $pdfImg,
            ]);

            $pdf = $this->pdfOptions($pdf);
            $pdfContent = $pdf->output();

            /* ---------------- FILE NAME ---------------- */
            $fileName = preg_replace(
                '/[\/\\\\:*?"<>|\s]+/',
                '-',
                'Delivery-Challan-' . ($useraccount->accountName ?? '') . '-' . $leadId
            );
            $fileName = trim($fileName, '- ') . '.pdf';

            /* ---------------- SEND MAIL ---------------- */
            Mail::to($useraccount->email)->send(
                new DeliveryMail(
                    $lead,
                    $userCompany,
                    $useraccount,
                    $pdfContent,
                    $fileName
                )
            );

            Log::info('Delivery Challan Email Sent Successfully', [
                'leadId' => $leadId,
                'email'  => $useraccount->email,
                'file'   => $fileName,
            ]);

        } catch (\Throwable $e) {

            Log::error('Delivery Challan Email Send Error', [
                'leadId'  => $leadId,
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
        }
    }

}

