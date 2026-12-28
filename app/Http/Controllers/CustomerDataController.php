<?php

namespace App\Http\Controllers;

use App\Models\CustomerData;
use App\Models\Enquirysource;
use App\Models\Enquirytype;
use App\Models\Profession;
use App\Support\CustomerDataExcel;
use App\Support\CustomerDataFields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CustomerDataController extends Controller
{
    // Document Status ke flags (RTO Document screen inhe booking table me save karti hai)
    private const STEP_COLUMNS = [
        'invoiceStepStatus', 'insuranceStepStatus', 'rtoStepStatus',
        'warrantyStepStatus', 'subsidyStepStatus', 'hsrpStepStatus',
    ];

    private const SEARCH_COLUMNS = [
        'customerName', 'mobileNo', 'cityName', 'bookingNo', 'quotationNo', 'modelName', 'variantName',
        'colourName', 'chassisNo', 'batteryNo', 'motorNo', 'dmsInvoiceNo', 'policyNo',
        'rtoApplicationNo', 'rtoRegistrationNo',
    ];

    public function index()
    {
        return view('pages.customer_data', [
            'fields' => CustomerDataFields::all(),
            'groups' => CustomerDataFields::groups(),
        ]);
    }

    public function getData(Request $request)
    {
        if (!Session::get('companyId')) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = min(100, max(1, (int) $request->input('length', 10)));

        $base  = $this->combinedQuery();
        $total = (clone $base)->count();

        $this->applySearch($base, $request);
        $filtered = (clone $base)->count();

        // column 0 = #, uske baad fields usi order me
        $keys     = CustomerDataFields::keys();
        $orderBy  = $keys[(int) $request->input('order.0.column', 0) - 1] ?? 'id';
        $orderDir = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        // default order: booking wale pehle, phir import wale (dono me latest upar)
        if ($orderBy === 'id') $base->orderBy('rowSource');

        $rows = $base->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $fields = CustomerDataFields::all();
        $data = $rows->map(function ($r) use ($fields) {
            $raw = (array) $r;
            // booking row delete nahi hogi, isliye uski id nahi bhejte
            $out = [
                'rowSource'    => $r->rowSource,
                'encrypted_id' => $r->rowSource === 'import' ? Crypt::encryptString((string) $r->id) : null,
            ];

            foreach ($fields as $key => [$label, $type]) {
                $v = $raw[$key] ?? '';
                if ($type === 'date' && $v !== '') $v = date('d-m-Y', strtotime($v));
                $out[$key] = $v;
            }
            $steps = CustomerDataFields::steps($raw);
            $out['steps'] = $r->rowSource === 'booking' ? $this->bookingSteps($steps, $raw) : $steps;

            return $out;
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function demo()
    {
        return $this->download(CustomerDataExcel::template(), 'customer_data_demo.xlsx');
    }

    public function export(Request $request)
    {
        @set_time_limit(300);

        $query = $this->combinedQuery();
        $this->applySearch($query, $request);

        $rows = (function () use ($query) {
            foreach ($query->orderByDesc('rowSource')->orderBy('id')->cursor() as $r) {
                yield (array) $r;
            }
        })();

        return $this->download(CustomerDataExcel::export($rows), 'customer_data_' . date('d-m-Y_His') . '.xlsx');
    }

    public function import(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
        if (session('companyYearStatus') == 1) {
            return response()->json([
                'error' => 'The current financial year is closed. Import is not allowed.'
            ], 422);
        }

        $request->validate(
            [
                'excelFile' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
            ],
            [
                'excelFile.required' => 'Please select an Excel file.',
                'excelFile.file'    => 'The uploaded file is invalid.',
                'excelFile.mimes'   => 'Only XLSX, XLS, CSV, and TXT files are allowed.',
                'excelFile.max'     => 'The file size must not exceed 5MB.',
            ]
        );

        @set_time_limit(300);

        try {
            $result = CustomerDataExcel::read($request->file('excelFile')->getRealPath());
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'error' => 'Unable to read the uploaded file. Please use the provided demo file.'
            ], 422);
        }

        $errors = $result['errors'];
        $imported = 0;

        DB::transaction(function () use ($result, $companyId, $companyyearId, &$errors, &$imported) {
            // Pehle se saved chassis no dobara import na ho
            $seen = $this->baseQuery()->whereNotNull('chassisNo')->pluck('chassisNo')
                ->mapWithKeys(fn ($c) => [strtoupper($c) => true])->all();

            foreach ($result['rows'] as $rowNo => $data) {
                $chassis = strtoupper((string) $data['chassisNo']);
                if ($chassis !== '') {
                    if (isset($seen[$chassis])) {
                        $errors[] = "Row {$rowNo} - Chassis No {$data['chassisNo']} already exists.";
                        continue;
                    }
                    $seen[$chassis] = true;
                }

                CustomerData::create($data + [
                    'companyId'     => $companyId,
                    'companyyearId' => $companyyearId,
                    'delete'        => 0,
                ]);
                $imported++;
            }
        });

        return response()->json([
            'imported' => $imported,
            'skipped'  => count($errors),
            'errors'   => array_slice($errors, 0, 100),
            'unknown'  => $result['unknown'],
        ]);
    }

    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid ID'], 404);
        }

        $done = $this->baseQuery()->where('id', $id)->update(['delete' => 1]);

        return $done
            ? response()->json(['success' => 'Customer data deleted successfully.'])
            : response()->json(['error' => 'Customer record not found.'], 404);
    }

    private function baseQuery()
    {
        return CustomerData::query()
            ->where('companyId', Session::get('companyId'))
            ->where('companyyearId', Session::get('companyyearId'))
            ->where('delete', 0);
    }

    /** customer_data + delivered booking (isBooking = 1) ek saath */
    public function combinedQuery()
    {
        $keys = array_values(array_unique(array_merge(CustomerDataFields::keys(), self::SEARCH_COLUMNS)));

        $table = (new CustomerData)->getTable();

        $imported = $this->onlyVisible($this->baseQuery(), $table)->toBase()
            ->select(array_merge(
                ['id', DB::raw("'import' as rowSource")],
                $keys,
                array_map(fn ($c) => DB::raw("NULL as `{$c}`"), self::STEP_COLUMNS)
            ));

        return DB::query()->fromSub($imported->unionAll($this->bookingQuery($keys)), 't');
    }

    private function bookingQuery(array $keys)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        $customerTable = (new CustomerData)->getTable();

        // text column ko customerdata wale collation me convert karta hai
        $t = fn (string $col) => "CONVERT({$col} USING utf8mb4) COLLATE utf8mb4_unicode_ci";

        // Customer Data field => booking side ka column
        $map = [
            // customer
            'customerName' => "COALESCE({$t('ua.accountName')}, {$t('l.customerName')})",
            'mobileNo'     => "COALESCE({$t('ua.mobileNo')}, {$t('l.mobileNo')})",
            'address'      => $t('l.address'),
            'cityName'     => $t('ct.cityName'),
            'panNo'        => $t('ua.panNo'),
            'aadharCardNo' => $t('ua.aadharCardNo'),

            // lead / quotation
            'leadNo'               => $t('l.leadNo'),
            'leadDate'             => 'l.date',
            'quotationNo'          => $t('l.quotationNo'),
            'quotationDate'        => 'l.quotationData',
            'salesExecutive'       => $t('em.name'),
            'enquirySource'        => $t('es.source'),
            'enquiryType'          => $t('et.type'),
            'profession'           => $t('pr.professionName'),
            'expectedPurchaseDate' => 'l.expectedPurchaseDate',
            'expectedDeliveryDate' => 'l.expectedDeliveryDate',
            'expectedDeliveryTime' => $t("DATE_FORMAT(l.expectedDeliveryTime, '%h:%i %p')"),
            'followUpDate'         => 'l.followUpDate',
            'leadStatus'           => $t('l.leadStatus'),
            'enquiryStatus'        => $t('l.enquiryStatus'),
            'dmsEnquiryNo'         => $t('l.dmsEnquiryNo'),
            'dmsEnquiryDate'       => 'l.dmsEnquiryDate',
            'customerRating'       => $t('l.customerRating'),

            // booking
            'bookingNo'          => $t('b.bookingNo'),
            'bookingDate'        => 'b.bookingDate',
            'requiredChoiceNo'   => $t('b.requiredChoiceNo'),
            'suggestNo'          => $t('b.suggestNo'),
            'nomineeName'        => $t('b.nomineeName'),
            'nomineeDateOfBirth' => 'b.nomineeDateOfBirth',
            'relationNominee'    => $t('b.relationNominee'),

            // vehicle
            'modelName'   => $t('m.modelName'),
            'variantName' => $t('v.variantName'),
            'colourName'  => $t('c.colourName'),
            'chassisNo'   => $t('pd.chassisNo'),
            'batteryNo'   => $t('pd.batteryNo'),
            'motorNo'     => $t('pd.motorNo'),
            'keyNo'       => $t('pd.keyNo'),
            'chargerNo'   => $t('pd.chargerNo'),

            // price
            'purchasePrice'         => 'l.purchasePrice',
            'purchasePriceTax'      => 'l.purchasePriceTax',
            'exShowroomPrice'       => 'l.exShowroomPrice',
            'subsidyAmount'         => 'l.subsidy',
            'insuranceCharge'       => 'l.insurance',
            'roadSideAssistance'    => 'l.roadSideAssistance',
            'rtoRegistrationCharge' => 'l.RTORegistrationCharge',
            'exWarrantyCharge'      => 'l.exWarranty3_2',
            'hypothecationCharge'   => 'l.hypothecationCharge',
            'hsrpCharge'            => 'l.hsrpCharge',
            'pdiCharge'             => 'l.pdi',
            'exchangeDiscount'      => 'b.exchangeDiscount',
            'totalAmount'           => 'l.totalAmount',
            'actualAmount'          => 'b.actualAmount',
            'invoiceAmount'         => 'b.invoiceAmount',
            'paymentType'           => $t('l.paymentType'),

            // finance
            'financeBy'        => $t('fac.accountName'),
            'financeExecutive' => $t('f.salesExecutiveName'),
            'financeScheme'    => $t('fs.schemeName'),
            'loanROI'          => 'l.loanROI',
            'marginMoney'      => 'l.marginMoney',
            'financeAmount'    => 'l.financeAmount',
            'emiAmount'        => 'l.emiAmount',
            'tenureInMonth'    => 'l.tenureInMonth',
            'processingCharge' => 'l.processingCharge',
            'stampDuty'        => 'l.stampDuty',
            'doCharge'         => 'l.doCharge',
            'otherCharge'      => 'l.otherCharge',
            'financeStatus'    => "CASE WHEN l.financeStatus = 2 THEN 'Success' ELSE 'Pending' END",

            // exchange / broker
            'changeVehicle'           => "CASE WHEN l.changeVehicle = 1 THEN 'Yes' ELSE 'No' END",
            'existingCustomerModel'   => $t('l.existingCustomerModel'),
            'existingCustomerVariant' => $t('l.existingCustomerVariant'),
            'existingVehicleYear'     => $t('l.existingVehicleYear'),
            'customerExpectedPrice'   => 'l.customerExpectedPrice',
            'marketPrice'             => 'l.marketPrice',
            'differenceAmount'        => 'l.differenceAmount',
            'brokerName'              => $t('brk.brokerName'),
            'brokerAmount'            => 'b.brokerAmount',
            'brokerStatus'            => "CASE WHEN l.brokerStatus = 2 THEN 'Success' ELSE 'Pending' END",
            'rtoNo'                   => $t('l.rtoNo'),

            // delivery checklist
            'warrantyBook'      => $t('b.warrantyBook'),
            'odoMeter'          => $t('b.odoMeter'),
            'matin'             => $t('b.matin'),
            'grabRail'          => $t('b.grabRail'),
            'lhMirror'          => $t('b.lhMirror'),
            'rhMirror'          => $t('b.rhMirror'),
            'toolKit'           => $t('b.toolKit'),
            'ladiesFootrest'    => $t('b.ladiesFootrest'),
            'manual'            => $t('b.manual'),
            'crashGuard'        => $t('b.crashGuard'),
            'frontTyrePressure' => $t('b.frontTyrePressure'),
            'rearTyrePressure'  => $t('b.rearTyrePressure'),

            // documents (RTO Document screen)
            'dmsInvoiceNo'            => $t('b.dmsInvoiceNo'),
            'dmsInvoiceDate'          => 'b.dmsInvoiceDate',
            'policyNo'                => $t('b.policyNo'),
            'companyName'             => $t('b.companyName'),
            'insuranceDate'           => 'b.insuranceDate',
            'dueDate'                 => 'b.dueDate',
            'rtoApplicationNo'        => $t('b.rtoApplicationNo'),
            'rtoApplicationDate'      => 'b.rtoApplicationDate',
            'rtoRegistrationNo'       => $t('b.rtoRegistrationNo'),
            'rtoRegistrationDate'     => 'b.rtoRegistrationDate',
            'extendedWarrantyBattery' => $t('b.extendedWarrantyBattery'),
            'subsidyToken'            => $t('b.subsidyToken'),
            'subsidyStatus'           => $t('b.subsidyStatus'),
            'numberPlateFitment'      => $t('b.numberPlateFitment'),
        ];

        // jis field ka mapping nahi hai wo booking row me blank rahega
        $select = ['b.id as id', DB::raw("'booking' as rowSource")];
        foreach ($keys as $key) {
            $expr = $this->safeExpression($map[$key] ?? 'NULL');
            $select[] = DB::raw("{$expr} as `{$key}`");
        }
        foreach (self::STEP_COLUMNS as $column) {
            $select[] = DB::raw($this->safeExpression("b.{$column}") . " as `{$column}`");
        }

        return DB::table('booking as b')
            ->join('lead as l', 'l.id', '=', 'b.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->leftJoin('employee as em', 'l.salesexecutiveId', '=', 'em.id')
            ->leftJoin((new Enquirysource)->getTable() . ' as es', 'l.enquirysourceId', '=', 'es.id')
            ->leftJoin((new Enquirytype)->getTable() . ' as et', 'l.enquirytypeId', '=', 'et.id')
            ->leftJoin((new Profession)->getTable() . ' as pr', 'l.professionId', '=', 'pr.id')
            ->leftJoin('useraccount as fac', 'l.financeLedgerId', '=', 'fac.id')
            ->leftJoin('finance as f', 'l.financeId', '=', 'f.id')
            ->leftJoin('financescheme as fs', 'l.financeschemeId', '=', 'fs.id')
            ->leftJoin('broker as brk', 'l.brokerId', '=', 'brk.id')
            ->where('l.companyId', $companyId)
            ->where('l.companyyearId', $companyyearId)
            ->where('l.delete', 0)
            ->where('b.delete', 0)
            ->where('b.isBooking', 1)
            // jo chassis Customer Data me already hai wo dobara na dikhe
            ->whereNotExists(function ($q) use ($customerTable, $companyId, $companyyearId) {
                $q->select(DB::raw(1))
                    ->from("{$customerTable} as cd")
                    ->whereRaw('cd.chassisNo = CONVERT(pd.chassisNo USING utf8mb4) COLLATE utf8mb4_unicode_ci')
                    ->where('cd.chassisNo', '!=', '')
                    ->where('cd.companyId', $companyId)
                    ->where('cd.companyyearId', $companyyearId)
                    ->where('cd.delete', 0);

                $this->onlyVisible($q, 'cd');
            })
            ->select($select);
    }

    /** booking row ka Document Status wahi jo RTO Document screen par hai */
    private function bookingSteps(array $steps, array $raw): array
    {
        // step ke naam me ye word ho => booking ka ye flag
        $flags = [
            'hsrp'         => 'hsrpStepStatus',
            'plate'        => 'hsrpStepStatus',
            'subsidy'      => 'subsidyStepStatus',
            'warranty'     => 'warrantyStepStatus',
            'insurance'    => 'insuranceStepStatus',
            'invoice'      => 'invoiceStepStatus',
            'rto'          => 'rtoStepStatus',
            'registration' => 'rtoStepStatus',
        ];

        foreach ($steps as $name => $done) {
            foreach ($flags as $word => $column) {
                if (stripos($name, $word) !== false) {
                    $steps[$name] = (int) $raw[$column] === 1;
                    break;
                }
            }
        }

        return $steps;
    }

    /** expression me koi column database me na ho to NULL (Unknown column error nahi aayega) */
    private function safeExpression(string $expr): string
    {
        static $columns = [];

        $tables = [
            'l' => 'lead', 'b' => 'booking', 'ua' => 'useraccount', 'ct' => 'city', 'm' => 'models',
            'v' => 'variant', 'c' => 'colour', 'pd' => 'purchasedetails', 'em' => 'employee',
            'es' => (new Enquirysource)->getTable(), 'et' => (new Enquirytype)->getTable(),
            'pr' => (new Profession)->getTable(), 'fac' => 'useraccount', 'f' => 'finance',
            'fs' => 'financescheme', 'brk' => 'broker',
        ];

        preg_match_all('/\b([a-z]+)\.([A-Za-z_]\w*)/', $expr, $matches, PREG_SET_ORDER);

        foreach ($matches as [, $alias, $column]) {
            $table = $tables[$alias];
            $columns[$table] ??= array_map('strtolower', Schema::getColumnListing($table));

            if (!in_array(strtolower($column), $columns[$table], true)) return 'NULL';
        }

        return $expr;
    }

    private function applySearch($query, Request $request): void
    {
        $search = trim((string) $request->input('search.value', ''));
        if ($search === '') return;

        $query->where(function ($q) use ($search) {
            foreach (self::SEARCH_COLUMNS as $c) {
                $q->orWhere($c, 'like', "%{$search}%");
            }
        });
    }

    private function download(Spreadsheet $book, string $name)
    {
        return response()->streamDownload(
            fn () => (new Xlsx($book))->save('php://output'),
            $name,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /** Job card se bana customer tabhi dikhe jab us job card ka invoice ban chuka ho */
    private function onlyVisible($query, string $table)
    {
        return $query->where(function ($q) use ($table) {
            $q->whereNull("{$table}.jobcardId")
            ->orWhereExists(function ($sub) use ($table) {
                $sub->select(DB::raw(1))
                    ->from('jobcard as vjc')
                    ->whereColumn('vjc.id', "{$table}.jobcardId")
                    ->where('vjc.delete', 0)
                    ->whereNotNull('vjc.jcInvoiceNo');
            });
        });
    }
}