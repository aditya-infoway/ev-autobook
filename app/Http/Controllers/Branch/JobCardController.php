<?php
namespace App\Http\Controllers\Branch;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Country;
use App\Models\Customervoice;
use App\Models\Jobcard;
use App\Models\Jobcarddetails;
use App\Models\Jobcardlabour;
use App\Models\Jobcardpart;
use App\Models\Lead;
use App\Models\ModelItem;
use App\Models\Useraccount;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class JobCardController extends Controller
{
    public function index()
    {
        return view('branch.jobcard');
    }

    public function add()
    {
        $companyId = Session::get('company_id');

        $complaintList = Complaint::where('delete', 0)
                            ->where('companyId', $companyId)
                            ->get();

        $customervoiceList = Customervoice::where('delete', 0)
                            ->where('companyId', $companyId)
                            ->get();

         // Custom type ke liye
        $modelList = ModelItem::where('delete', 0)
                        ->where('companyId', $companyId)->get();

        $useraccountList = Useraccount::leftJoin('city as ct', 'useraccount.cityId', '=', 'ct.id')
            ->whereIn('useraccount.groupId', [31, 35])
            ->where('useraccount.companyId', $companyId)
            ->orderBy('useraccount.accountName')
            ->where('useraccount.delete', false)
            ->get(['useraccount.id', 'useraccount.accountName','useraccount.mobileNo','ct.cityName']);

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();
                            
        return view('branch.create_jobcard', compact('complaintList','customervoiceList','useraccountList','modelList', 'countries'));
    }

    public function searchParty(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $q = trim($request->input('q'));

        if (strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        // Adjust table/column names as per your DB
        $results = DB::table('appointment as ap')                  // ya 'quotations' ya jo bhi table ho
            ->leftJoin('lead as l', 'ap.leadId', '=', 'l.id')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->select(
                'l.id',
                'ua.accountName',
                'ua.mobileNo',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                'pd.chargerNo',
                'pd.keyNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ct.cityName',
                'b.invoiceNo',
                'ap.registrationNo',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
            )
            ->where(function ($query) use ($q) {
                $query->where('ua.accountName', 'LIKE', "%{$q}%")
                    ->orWhere('ua.mobileNo', 'LIKE', "%{$q}%")
                    ->orWhere('pd.chassisNo', 'LIKE', "%{$q}%")
                    ->orWhere('ap.registrationNo', 'LIKE', "%{$q}%");
            })
            ->where('ap.companyId', $companyId)
            ->where('ap.branchId', $branchId)
            ->limit(15)
            ->get();

        return response()->json(['data' => $results]);
    }

    public function getAllParty(Request $request)
    {
        $companyId = Session::get('company_id');
        $branchId = Session::get('branchId');

        $results = DB::table('appointment as ap')
            ->leftJoin('lead as l', 'ap.leadId', '=', 'l.id')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->select(
                'l.id',
                'ua.accountName',
                'ua.mobileNo',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                'pd.chargerNo',
                'pd.keyNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ct.cityName',
                'b.invoiceNo',
                'ap.registrationNo',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
            )
            ->whereNotNull('l.id')
            ->where('ap.companyId', $companyId)
            ->where('ap.branchId', $branchId)
            ->orderBy('ua.accountName')
            ->get();

        return response()->json(['data' => $results]);
    }

    public function getData(Request $request)
    {
        $companyId     = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $branchId = Session::get('branchId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // ── Base query ────────────────────────────────────────────────────────
        $base = DB::table('jobcard as jc')

            // ── Appointment type: lead → useraccount ──
            ->leftJoin('lead as l',          'l.id',            '=', 'jc.leadId')
            ->leftJoin('useraccount as lua',  'lua.id',          '=', 'l.useraccountId')
            ->leftJoin('city as lct',         'lct.id',          '=', 'lua.cityId')

            // ── Custom type: direct useraccount on jobcard ──
            ->leftJoin('useraccount as cua',  'cua.id',          '=', 'jc.useraccountId')
            ->leftJoin('city as cct',         'cct.id',          '=', 'cua.cityId')

            ->select([
                'jc.id',
                'jc.type',
                'jc.jobCardNo',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTime"),

                // Appointment type se → lead → useraccount
                'lua.accountName  as appt_accountName',
                'lua.mobileNo     as appt_mobileNo',
                'lct.cityName     as appt_cityName',

                // Custom type se → jobcard.useraccountId → useraccount
                'cua.accountName  as custom_accountName',
                'cua.mobileNo     as custom_mobileNo',
                'cct.cityName     as custom_cityName',
            ])
            ->where('jc.companyId',    $companyId)
            ->where('jc.companyyearId', $companyyearId)
            ->where('jc.branchId', $branchId)
            ->where('jc.delete', 0);

        $total = (int) $base->count();

        // ── Search ────────────────────────────────────────────────────────────
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('lua.accountName', 'like', "%{$search}%")
                ->orWhere('lua.mobileNo',   'like', "%{$search}%")
                ->orWhere('lct.cityName',   'like', "%{$search}%")
                ->orWhere('cua.accountName','like', "%{$search}%")
                ->orWhere('cua.mobileNo',   'like', "%{$search}%")
                ->orWhere('cct.cityName',   'like', "%{$search}%")
                ->orWhere('jc.jobCardNo',   'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ── Ordering ──────────────────────────────────────────────────────────
        $orderIndex  = $request->input('order.0.column', null);
        $orderDir    = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap  = [
            0 => 'jc.id',
            1 => 'jc.jobCardNo',
            2 => 'jc.jobCardDate',
            3 => 'jc.jobCardTime',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'jc.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)
                    ->limit($length)
                    ->get();

        // ── Map rows — type wise data pick karo ───────────────────────────────
        $data = $rows->map(function ($r) {
            try {
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }

            // Type ke hisaab se sahi name/mobile/city lo
            if ($r->type === 'Custom') {
                $accountName = $r->custom_accountName ?? '';
                $mobileNo    = $r->custom_mobileNo    ?? '';
                $cityName    = $r->custom_cityName     ?? '';
            } else {
                // Appointment (default)
                $accountName = $r->appt_accountName ?? '';
                $mobileNo    = $r->appt_mobileNo    ?? '';
                $cityName    = $r->appt_cityName    ?? '';
            }

            return [
                'id'           => $r->id,
                'encrypted_id' => $enc,
                'type'         => $r->type,
                'accountName'  => $accountName,
                'mobileNo'     => $mobileNo,
                'cityName'     => $cityName,
                'jobCardNo'    => $r->jobCardNo,
                'jobCardDate'  => $r->jobCardDate,
                'jobCardTime'  => $r->jobCardTime,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function store(Request $request)
    {
        // ── 1. Validation ──────────────────────────────────────────────────────
        $type = $request->input('type', 'Appointment');

        $rules = [
            'type' => 'required|in:Appointment,Custom',
            'kms'  => 'nullable|integer|min:0',
            'registrationNo' => 'nullable|string|max:50',

            'services'                       => 'required|array|min:1',
            'services.*.customervoiceId'     => 'required|integer',
            'services.*.complaintId'         => 'required|integer',
            'services.*.solutionId'          => 'required|integer',

            'labours'                        => 'nullable|array',
            'labours.*.labourcodeId'         => 'required_with:labours|integer',
            'labours.*.qty'                  => 'required_with:labours|numeric|min:0.01',
            'labours.*.rate'                 => 'required_with:labours|numeric|min:0',
            'labours.*.taxSlab'              => 'nullable|numeric|min:0',
            'labours.*.netAmount'            => 'nullable|numeric|min:0',

            'parts'                          => 'nullable|array',
            'parts.*.partsId'                => 'required_with:parts|integer',
            'parts.*.qty'                    => 'required_with:parts|numeric|min:0.01',
            'parts.*.salesPrice'             => 'required_with:parts|numeric|min:0',
            'parts.*.taxSlab'                => 'nullable|numeric|min:0',
            'parts.*.discount'               => 'nullable|numeric|min:0|max:100',
            'parts.*.netAmount'              => 'nullable|numeric|min:0',

            // Images
            'chassisImage'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'batteryImage'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'motorImage'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'chargerImage'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'keyImage'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'metinImage'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'guardsImage'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'mirrorImage'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'warrantyBookImage'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'toolKitImage'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'lediseFootRestImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'odoMeterImage'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'manualImage'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'leftImage'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'rightImage'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'topImage'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'bottomImage'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];

        // Type ke hisaab se alag validation
        if ($type === 'Appointment') {
            $rules['leadId'] = 'required|integer|exists:lead,id';
        } else {
            $rules['customUseraccountId'] = 'required|integer|exists:useraccount,id';
            $rules['customModelsId']      = 'required|integer';
            $rules['customVariantId']     = 'required|integer';
            $rules['customColourId']      = 'required|integer';
            $rules['customInvoiceNo']     = 'required|string|max:100';
            $rules['customInvoiceDate']   = 'required|string|max:20';
            $rules['customChassisNo']     = 'required|string|max:100';
            $rules['customBatteryNo']     = 'required|string|max:100';
            $rules['customMotorNo']       = 'required|string|max:100';
            $rules['customChargerNo']     = 'required|string|max:100';
            $rules['customKeyNo']         = 'required|string|max:100';
            $rules['registrationNo']      = 'required|string|max:50';
        }

        $request->validate($rules, [
            'leadId.required'                      => 'Please select a party.',
            'leadId.exists'                        => 'Selected party is invalid.',
            'customUseraccountId.required'         => 'Please select a party.',
            'customUseraccountId.exists'           => 'Selected party is invalid.',
            'customModelsId.required'              => 'Model is required.',
            'customVariantId.required'             => 'Variant is required.',
            'customColourId.required'              => 'Colour is required.',
            'customInvoiceNo.required'             => 'Invoice No is required.',
            'customInvoiceDate.required'           => 'Invoice Date is required.',
            'customChassisNo.required'             => 'Chassis No is required.',
            'customBatteryNo.required'             => 'Battery No is required.',
            'customMotorNo.required'               => 'Motor No is required.',
            'customChargerNo.required'             => 'Charger No is required.',
            'customKeyNo.required'                 => 'Key No is required.',
            'registrationNo.required'              => 'Registration No is required.',
            'services.required'                    => 'Please add at least one service.',
            'services.min'                         => 'Please add at least one service.',
            'services.*.customervoiceId.required'  => 'Customer voice is required for each service row.',
            'services.*.complaintId.required'      => 'Complaint is required for each service row.',
            'services.*.solutionId.required'       => 'Solution is required for each service row.',
            'labours.*.labourcodeId.required_with' => 'Labour item is required for each labour row.',
            'labours.*.qty.required_with'          => 'Qty is required for each labour row.',
            'parts.*.partsId.required_with'        => 'Part item is required for each part row.',
            'parts.*.qty.required_with'            => 'Qty is required for each part row.',
        ]);

        // ── 2. Session data ────────────────────────────────────────────────────
        $companyId     = session('company_id');
        $companyyearId = session('companyyearId');
        $branchId = session('branchId');

        // ── 3. Labour totals (server-side) ─────────────────────────────────────
        $labourTotal    = 0;
        $labourTaxTotal = 0;
        $labourData     = [];

        foreach (($request->labours ?? []) as $row) {
            $qty    = (float) ($row['qty']     ?? 0);
            $rate   = (float) ($row['rate']    ?? 0);
            $tax    = (float) ($row['taxSlab'] ?? 0);

            $amount = round($rate * $qty, 2);
            $cgst   = round($amount * ($tax / 2) / 100, 2);
            $sgst   = round($amount * ($tax / 2) / 100, 2);
            $net    = round($amount + $cgst + $sgst, 2);

            $labourTotal    += $amount;
            $labourTaxTotal += ($cgst + $sgst);

            $labourData[] = [
                'companyId'    => $companyId,
                'labourcodeId' => (int) $row['labourcodeId'],
                'qty'          => $qty,
                'rate'         => $rate,
                'amount'       => $amount,
                'taxSlab'      => $tax,
                'cgst'         => $cgst,
                'sgst'         => $sgst,
                'igst'         => 0,
                'netAmount'    => $net,
            ];
        }

        // ── 4. Parts totals (server-side) ──────────────────────────────────────
        $partTotal    = 0;
        $partTaxTotal = 0;
        $partData     = [];

        foreach (($request->parts ?? []) as $row) {
            $qty        = (float) ($row['qty']        ?? 0);
            $price      = (float) ($row['salesPrice'] ?? 0);
            $tax        = (float) ($row['taxSlab']    ?? 0);
            $disc       = (float) ($row['discount']   ?? 0);

            $amount     = round($price * $qty, 2);
            $discAmount = round($amount * $disc / 100, 2);
            $afterDisc  = round($amount - $discAmount, 2);
            $cgst       = round($afterDisc * ($tax / 2) / 100, 2);
            $sgst       = round($afterDisc * ($tax / 2) / 100, 2);
            $net        = round($afterDisc + $cgst + $sgst, 2);

            $partTotal    += $afterDisc;
            $partTaxTotal += ($cgst + $sgst);

            $partData[] = [
                'companyId'  => $companyId,
                'partsId'    => (int) $row['partsId'],
                'qty'        => $qty,
                'salesPrice' => $price,
                'amount'     => $amount,
                'discount'   => $disc,
                'discAmount' => $discAmount,
                'taxSlab'    => $tax,
                'cgst'       => $cgst,
                'sgst'       => $sgst,
                'igst'       => 0,
                'netAmount'  => $net,
            ];
        }

        $grandTotal = round($labourTotal + $labourTaxTotal + $partTotal + $partTaxTotal, 2);

        // ── 5. Image upload ────────────────────────────────────────────────────
        $imageFields = [
            'chassisImage', 'batteryImage', 'motorImage', 'chargerImage', 'keyImage',
            'metinImage', 'guardsImage', 'mirrorImage', 'warrantyBookImage', 'toolKitImage',
            'lediseFootRestImage', 'odoMeterImage', 'manualImage',
            'leftImage', 'rightImage', 'topImage', 'bottomImage',
        ];

        $imagePaths = [];
        $savedFiles = [];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $relativePath = ImageUploader::store($request->file($field), 'upload/job_card', $field);
                $imagePaths[$field] = $relativePath;
                $savedFiles[]       = public_path($relativePath);
            }
        }

        // ── 6. Party / Vehicle info based on type ──────────────────────────────
        $leadId        = 0;
        $useraccountId = 0;
        $vehicleFields = [];   // extra fields jo jobcard table mein save honge

        if ($type === 'Appointment') {
            $leadId = (int) $request->leadId;
            $lead   = Lead::where('id', $leadId)->first();
            $useraccountId = $lead?->useraccountId;

        } else {
            // Custom type
            $useraccountId = (int) $request->customUseraccountId;

            // Invoice date format convert (DD-MM-YYYY → Y-m-d)
            $customInvoiceDate = null;
            if ($request->filled('customInvoiceDate')) {
                try {
                    $customInvoiceDate = Carbon::createFromFormat('d-m-Y', $request->customInvoiceDate)
                                            ->format('Y-m-d');
                } catch (\Exception $e) {
                    // agar format galat ho to null rakhte hain
                    $customInvoiceDate = null;
                }
            }

            $vehicleFields = [
                'modelsId'    => $request->customModelsId   ?: null,
                'variantId'   => $request->customVariantId  ?: null,
                'colourId'    => $request->customColourId   ?: null,
                'invoiceNo'   => $request->customInvoiceNo  ?: null,
                'invoiceDate' => $customInvoiceDate,
                'chassisNo'   => $request->customChassisNo  ?: null,
                'batteryNo'   => $request->customBatteryNo  ?: null,
                'motorNo'     => $request->customMotorNo    ?: null,
                'chargerNo'   => $request->customChargerNo  ?: null,
                'keyNo'       => $request->customKeyNo      ?: null,
            ];
        }

        // ── 7. Generate job card number ────────────────────────────────────────
        $jobCardNo = $this->generateJobCardNo($companyId);

        // ── 8. DB Transaction ──────────────────────────────────────────────────
        DB::beginTransaction();

        try {
            // 8a. Parent Jobcard row
            $jobcard = Jobcard::create(array_merge(
                [
                    'companyId'      => $companyId,
                    'companyyearId'  => $companyyearId,
                    'branchId'       => $branchId,
                    'type'           => $type,
                    'jobCardNo'      => $jobCardNo,
                    'jobCardDate'    => now()->format('Y-m-d'),
                    'jobCardTime'    => now()->format('H:i:s'),
                    'leadId'         => $leadId,
                    'useraccountId'  => $useraccountId,
                    'registrationNo' => $request->registrationNo ?: null,
                    'kms'            => $request->kms            ?: null,
                    'labourTotal'    => round($labourTotal,    2),
                    'partTotal'      => round($partTotal,      2),
                    'labourTaxTotal' => round($labourTaxTotal, 2),
                    'partTaxTotal'   => round($partTaxTotal,   2),
                    'grandTotal'     => $grandTotal,
                    'createdBy'      => $branchId,
                    'createdType'    => 'Branch',
                ],
                $vehicleFields,   // Custom fields (modelsId, variantId, etc.)
                $imagePaths       // Image paths
            ));

            // 8b. Service rows
            foreach ($request->services as $service) {
                Jobcarddetails::create([
                    'companyId'       => $companyId,
                    'jobcardId'       => $jobcard->id,
                    'customervoiceId' => (int) $service['customervoiceId'],
                    'complaintId'     => (int) $service['complaintId'],
                    'solutionId'      => (int) $service['solutionId'],
                ]);
            }

            // 8c. Labour rows
            foreach ($labourData as $row) {
                Jobcardlabour::create(array_merge($row, ['jobcardId' => $jobcard->id]));
            }

            // 8d. Part rows
            foreach ($partData as $row) {
                Jobcardpart::create(array_merge($row, ['jobcardId' => $jobcard->id]));
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => 'Job card created successfully.',
                'id'      => $jobcard->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            // Rollback: uploaded images delete karo
            foreach ($savedFiles as $absolutePath) {
                if (File::exists($absolutePath)) {
                    File::delete($absolutePath);
                }
            }

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, $id)
    {
        $companyId = Session::get('company_id');

        try {
            $decryptedId = Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $jobcard = DB::table('jobcard as jc')

            // Common: useraccount (Appointment → lead → ua, Custom → jc.useraccountId)
            ->leftJoin('useraccount as ua',    'ua.id',  '=', 'jc.useraccountId')
            ->leftJoin('city as ct',           'ct.id',  '=', 'ua.cityId')

            // Appointment type joins
            ->leftJoin('lead as l',            'l.id',   '=', 'jc.leadId')
            ->leftJoin('booking as b',         'b.leadId','=', 'l.id')
            ->leftJoin('purchasedetails as pd','pd.id',  '=', 'b.purchasedetailsId')

            // Appointment: model/variant/colour from lead
            ->leftJoin('models as lm',  'lm.id', '=', 'l.modelsId')
            ->leftJoin('variant as lv', 'lv.id', '=', 'l.variantId')
            ->leftJoin('colour as lc',  'lc.id', '=', 'l.colourId')

            // Custom: model/variant/colour from jobcard directly
            ->leftJoin('models as jm',  'jm.id', '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id', '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id','=', 'jc.colourId')

            ->where('jc.id', $decryptedId)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->select(
                'jc.id', 'jc.type', 'jc.jobCardNo', 'jc.registrationNo', 'jc.kms',
                'jc.labourTotal', 'jc.partTotal', 'jc.labourTaxTotal',
                'jc.partTaxTotal', 'jc.grandTotal',

                // Images
                'jc.chassisImage', 'jc.batteryImage', 'jc.motorImage',
                'jc.chargerImage', 'jc.keyImage', 'jc.metinImage',
                'jc.guardsImage', 'jc.mirrorImage', 'jc.warrantyBookImage',
                'jc.toolKitImage', 'jc.lediseFootRestImage', 'jc.odoMeterImage',
                'jc.manualImage', 'jc.leftImage', 'jc.rightImage',
                'jc.topImage', 'jc.bottomImage',

                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTime"),

                // Party info (dono type ke liye jc.useraccountId pe join)
                'ua.accountName', 'ua.mobileNo', 'ct.cityName',

                // Appointment: model/variant/colour/invoice from lead+booking
                'lm.modelName   as appt_modelName',
                'lv.variantName as appt_variantName',
                'lc.colourName  as appt_colourName',
                'b.invoiceNo    as appt_invoiceNo',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as appt_invoiceDate"),
                'pd.chassisNo   as appt_chassisNo',
                'pd.batteryNo   as appt_batteryNo',
                'pd.motorNo     as appt_motorNo',
                'pd.chargerNo   as appt_chargerNo',
                'pd.keyNo       as appt_keyNo',

                // Custom: model/variant/colour/invoice from jobcard
                'jm.modelName   as custom_modelName',
                'jv.variantName as custom_variantName',
                'jco.colourName as custom_colourName',
                'jc.invoiceNo   as custom_invoiceNo',
                DB::raw("DATE_FORMAT(jc.invoiceDate, '%d-%m-%Y') as custom_invoiceDate"),
                'jc.chassisNo   as custom_chassisNo',
                'jc.batteryNo   as custom_batteryNo',
                'jc.motorNo     as custom_motorNo',
                'jc.chargerNo   as custom_chargerNo',
                'jc.keyNo       as custom_keyNo',
            )
            ->first();

        if (!$jobcard) abort(404);

        // ── Type wise fields resolve karo ─────────────────────────────────────
        if ($jobcard->type === 'Custom') {
            $jobcard->modelName   = $jobcard->custom_modelName;
            $jobcard->variantName = $jobcard->custom_variantName;
            $jobcard->colourName  = $jobcard->custom_colourName;
            $jobcard->invoiceNo   = $jobcard->custom_invoiceNo;
            $jobcard->invoiceDate = $jobcard->custom_invoiceDate;
            $jobcard->chassisNo   = $jobcard->custom_chassisNo;
            $jobcard->batteryNo   = $jobcard->custom_batteryNo;
            $jobcard->motorNo     = $jobcard->custom_motorNo;
            $jobcard->chargerNo   = $jobcard->custom_chargerNo;
            $jobcard->keyNo       = $jobcard->custom_keyNo;
        } else {
            $jobcard->modelName   = $jobcard->appt_modelName;
            $jobcard->variantName = $jobcard->appt_variantName;
            $jobcard->colourName  = $jobcard->appt_colourName;
            $jobcard->invoiceNo   = $jobcard->appt_invoiceNo;
            $jobcard->invoiceDate = $jobcard->appt_invoiceDate;
            $jobcard->chassisNo   = $jobcard->appt_chassisNo;
            $jobcard->batteryNo   = $jobcard->appt_batteryNo;
            $jobcard->motorNo     = $jobcard->appt_motorNo;
            $jobcard->chargerNo   = $jobcard->appt_chargerNo;
            $jobcard->keyNo       = $jobcard->appt_keyNo;
        }

        $services = DB::table('jobcarddetails as jd')
            ->leftJoin('customervoice as cv', 'jd.customervoiceId', '=', 'cv.id')
            ->leftJoin('complaint as cmp',    'jd.complaintId',     '=', 'cmp.id')
            ->leftJoin('solution as sol',     'jd.solutionId',      '=', 'sol.id')
            ->where('jd.jobcardId', $decryptedId)
            ->where('jd.delete', 0)
            ->select('cv.customerVoice', 'cmp.complaintName', 'sol.solutionName')
            ->get();

        $labours = DB::table('jobcardlabour as jl')
            ->leftJoin('labourcode as lc', 'jl.labourcodeId', '=', 'lc.id')
            ->where('jl.jobcardId', $decryptedId)
            ->where('jl.delete', 0)
            ->select(
                'lc.labourName', 'lc.labourCode', 'lc.hsnCode',
                'jl.qty', 'jl.rate', 'jl.amount',
                'jl.taxSlab', 'jl.cgst', 'jl.sgst', 'jl.netAmount'
            )
            ->get();

        $parts = DB::table('jobcardpart as jp')
            ->leftJoin('parts as p', 'jp.partsId', '=', 'p.id')
            ->where('jp.jobcardId', $decryptedId)
            ->where('jp.delete', 0)
            ->select(
                'p.partName', 'p.partCode', 'p.hsnCode',
                'jp.qty', 'jp.salesPrice', 'jp.amount',
                'jp.discount', 'jp.discAmount',
                'jp.taxSlab', 'jp.cgst', 'jp.sgst', 'jp.netAmount'
            )
            ->get();

        $encryptedId = $id;

        return view('branch.jobcard_details', compact(
            'jobcard', 'services', 'labours', 'parts', 'encryptedId'
        ));
    }

    public function jobCardPDF($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('company_id');

        $jobcard = DB::table('jobcard as jc')

            // Common: useraccount (dono type ke liye jc.useraccountId pe join)
            ->leftJoin('useraccount as ua',    'ua.id',   '=', 'jc.useraccountId')
            ->leftJoin('city as ct',           'ct.id',   '=', 'ua.cityId')

            // Appointment type joins
            ->leftJoin('lead as l',            'l.id',    '=', 'jc.leadId')
            ->leftJoin('booking as b',         'b.leadId','=', 'l.id')
            ->leftJoin('purchasedetails as pd','pd.id',   '=', 'b.purchasedetailsId')

            // Appointment: model/variant/colour from lead
            ->leftJoin('models as lm',  'lm.id',  '=', 'l.modelsId')
            ->leftJoin('variant as lv', 'lv.id',  '=', 'l.variantId')
            ->leftJoin('colour as lc',  'lc.id',  '=', 'l.colourId')

            // Custom: model/variant/colour from jobcard directly
            ->leftJoin('models as jm',  'jm.id',  '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id',  '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id', '=', 'jc.colourId')

            ->where('jc.id', $id)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->select(
                'jc.id', 'jc.type', 'jc.jobCardNo', 'jc.registrationNo', 'jc.kms',
                'jc.labourTotal', 'jc.partTotal', 'jc.labourTaxTotal',
                'jc.partTaxTotal', 'jc.grandTotal',

                // Images
                'jc.chassisImage', 'jc.batteryImage', 'jc.motorImage',
                'jc.chargerImage', 'jc.keyImage', 'jc.metinImage',
                'jc.guardsImage', 'jc.mirrorImage', 'jc.warrantyBookImage',
                'jc.toolKitImage', 'jc.lediseFootRestImage', 'jc.odoMeterImage',
                'jc.manualImage', 'jc.leftImage', 'jc.rightImage',
                'jc.topImage', 'jc.bottomImage',

                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTime"),

                // Party info
                'ua.accountName', 'ua.mobileNo', 'ct.cityName',

                // Appointment: model/variant/colour/invoice from lead+booking+purchasedetails
                'lm.modelName   as appt_modelName',
                'lv.variantName as appt_variantName',
                'lc.colourName  as appt_colourName',
                'b.invoiceNo    as appt_invoiceNo',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as appt_invoiceDate"),
                'pd.chassisNo   as appt_chassisNo',
                'pd.batteryNo   as appt_batteryNo',
                'pd.motorNo     as appt_motorNo',
                'pd.chargerNo   as appt_chargerNo',
                'pd.keyNo       as appt_keyNo',

                // Custom: model/variant/colour/invoice from jobcard
                'jm.modelName   as custom_modelName',
                'jv.variantName as custom_variantName',
                'jco.colourName as custom_colourName',
                'jc.invoiceNo   as custom_invoiceNo',
                DB::raw("DATE_FORMAT(jc.invoiceDate, '%d-%m-%Y') as custom_invoiceDate"),
                'jc.chassisNo   as custom_chassisNo',
                'jc.batteryNo   as custom_batteryNo',
                'jc.motorNo     as custom_motorNo',
                'jc.chargerNo   as custom_chargerNo',
                'jc.keyNo       as custom_keyNo',
            )
            ->first();

        if (!$jobcard) {
            abort(404, "Record not found");
        }

        // ── Type wise fields resolve karo ─────────────────────────────────────
        if ($jobcard->type === 'Custom') {
            $jobcard->modelName   = $jobcard->custom_modelName;
            $jobcard->variantName = $jobcard->custom_variantName;
            $jobcard->colourName  = $jobcard->custom_colourName;
            $jobcard->invoiceNo   = $jobcard->custom_invoiceNo;
            $jobcard->invoiceDate = $jobcard->custom_invoiceDate;
            $jobcard->chassisNo   = $jobcard->custom_chassisNo;
            $jobcard->batteryNo   = $jobcard->custom_batteryNo;
            $jobcard->motorNo     = $jobcard->custom_motorNo;
            $jobcard->chargerNo   = $jobcard->custom_chargerNo;
            $jobcard->keyNo       = $jobcard->custom_keyNo;
        } else {
            $jobcard->modelName   = $jobcard->appt_modelName;
            $jobcard->variantName = $jobcard->appt_variantName;
            $jobcard->colourName  = $jobcard->appt_colourName;
            $jobcard->invoiceNo   = $jobcard->appt_invoiceNo;
            $jobcard->invoiceDate = $jobcard->appt_invoiceDate;
            $jobcard->chassisNo   = $jobcard->appt_chassisNo;
            $jobcard->batteryNo   = $jobcard->appt_batteryNo;
            $jobcard->motorNo     = $jobcard->appt_motorNo;
            $jobcard->chargerNo   = $jobcard->appt_chargerNo;
            $jobcard->keyNo       = $jobcard->appt_keyNo;
        }

        // ── Company details ───────────────────────────────────────────────────
        $userCompany = UserCompany::leftJoin('state', 'state.id', '=', 'usercompany.stateId')
            ->leftJoin('city', 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select(
                'usercompany.*',
                'state.stateName',
                'state.iso2',
                'city.cityName'
            )
            ->first();

        // ── Services ─────────────────────────────────────────────────────────
        $services = DB::table('jobcarddetails as jd')
            ->leftJoin('customervoice as cv', 'jd.customervoiceId', '=', 'cv.id')
            ->leftJoin('complaint as cmp',    'jd.complaintId',     '=', 'cmp.id')
            ->leftJoin('solution as sol',     'jd.solutionId',      '=', 'sol.id')
            ->where('jd.jobcardId', $id)
            ->where('jd.delete', 0)
            ->select('cv.customerVoice', 'cmp.complaintName', 'sol.solutionName')
            ->get();

        // ── Labours ──────────────────────────────────────────────────────────
        $labours = DB::table('jobcardlabour as jl')
            ->leftJoin('labourcode as lc', 'jl.labourcodeId', '=', 'lc.id')
            ->where('jl.jobcardId', $id)
            ->where('jl.delete', 0)
            ->select(
                'lc.labourName', 'lc.labourCode', 'lc.hsnCode',
                'jl.qty', 'jl.rate', 'jl.amount',
                'jl.taxSlab', 'jl.cgst', 'jl.sgst', 'jl.netAmount'
            )
            ->get();

        // ── Parts ─────────────────────────────────────────────────────────────
        $parts = DB::table('jobcardpart as jp')
            ->leftJoin('parts as p', 'jp.partsId', '=', 'p.id')
            ->where('jp.jobcardId', $id)
            ->where('jp.delete', 0)
            ->select(
                'p.partName', 'p.partCode', 'p.hsnCode',
                'jp.qty', 'jp.salesPrice', 'jp.amount',
                'jp.discount', 'jp.discAmount',
                'jp.taxSlab', 'jp.cgst', 'jp.sgst', 'jp.netAmount'
            )
            ->get();

        // ── Vehicle images → base64 for DomPDF ───────────────────────────────
        $imgDefs = [
            'chassisImage'        => 'Chassis',
            'batteryImage'        => 'Battery',
            'motorImage'          => 'Motor',
            'chargerImage'        => 'Charger',
            'keyImage'            => 'Key',
            'metinImage'          => 'Metin',
            'guardsImage'         => 'Guards',
            'mirrorImage'         => 'Mirror',
            'warrantyBookImage'   => 'Warranty Book',
            'toolKitImage'        => 'Tool Kit',
            'lediseFootRestImage' => 'Ledise Foot Rest',
            'odoMeterImage'       => 'Odo Meter',
            'manualImage'         => 'Manual',
            'leftImage'           => 'Left Side',
            'rightImage'          => 'Right Side',
            'topImage'            => 'Top Side',
            'bottomImage'         => 'Bottom Side',
        ];

        $vehicleImages = [];
        foreach ($imgDefs as $field => $label) {
            $path   = $jobcard->$field ?? null;
            $base64 = null;

            if ($path) {
                $fullPath = public_path($path);
                if (file_exists($fullPath)) {
                    $ext    = pathinfo($fullPath, PATHINFO_EXTENSION);
                    $data   = file_get_contents($fullPath);
                    $base64 = 'data:image/' . $ext . ';base64,' . base64_encode($data);
                }
            }

            $vehicleImages[] = [
                'label'  => $label,
                'base64' => $base64,
            ];
        }

        return view('pages.jobcard_print', [
            'jobcard'       => $jobcard,
            'userCompany'   => $userCompany,
            'services'      => $services,
            'labours'       => $labours,
            'parts'         => $parts,
            'vehicleImages' => $vehicleImages,
        ]);
    }

    public function getJobCardDetails($id)
    {
        $jobcard = jobcard::find($id);

        return response()->json([
            'useraccountId' => $jobcard->useraccountId ?? null,
        ]);
    }

}