<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Country;
use App\Models\Customervoice;
use App\Models\Gatepass;
use App\Models\Gatepassvoice;
use App\Models\Jobcard;
use App\Models\Jobcarddetails;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

class JobCardController extends Controller
{
    public function index()
    {
        return view('pages.jobcard');
    }

    // ───────────────────────── CREATE PAGE ─────────────────────────
    public function add()
    {
        $companyId = Session::get('companyId');

        // Sirf wahi gate pass jinka job card abhi nahi bana (aur vehicle abhi "In" hai)
        $gatePassList = Gatepass::where('companyId', $companyId)
            ->where('delete', 0)
            ->where('gatePassStatus', 'In')
            // ->where('approvalStatus', 1)   // sirf approved chahiye to ye line on karo
            ->whereNotIn('id', function ($q) use ($companyId) {
                $q->select('gatepassId')
                  ->from('jobcard')
                  ->where('companyId', $companyId)
                  ->where('delete', 0)
                  ->where('gatepassId', '>', 0);
            })
            ->orderBy('id', 'desc')
            ->get(['id', 'gatePassNo', 'customerName', 'mobileNo']);

        $complaintList = Complaint::where('delete', 0)
            ->where('companyId', $companyId)
            ->get();

        $customervoiceList = Customervoice::where('delete', 0)
            ->where('companyId', $companyId)
            ->orderBy('customerVoice')
            ->get();

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        return view('pages.create_jobcard', compact(
            'gatePassList', 'complaintList', 'customervoiceList', 'countries', 'usercompany'
        ));
    }

    // ───────────────────── GATE PASS DETAILS (AJAX) ─────────────────────
    public function gatePassDetails(Request $request)
    {
        $companyId = Session::get('companyId');

        $gp = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            ->leftJoin('lead as l',    'l.id', '=', 'gp.leadId')
            ->where('gp.id', $request->gatepassId)
            ->where('gp.companyId', $companyId)
            ->where('gp.delete', 0)
            ->select(
                'gp.id', 'gp.customerName', 'gp.mobileNo', 'gp.address',
                'gp.chassisNo', 'gp.batteryNo', 'gp.motorNo', 'gp.chargerNo',
                'gp.registrationNo', 'gp.kms',
                'l.useraccountId',
                DB::raw("COALESCE(m.modelName,  gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName, gp.customColourName)  as colourName")
            )
            ->first();

        if (!$gp) {
            return response()->json(['status' => false, 'message' => 'Gate pass not found.'], 404);
        }

        if (Jobcard::where('gatepassId', $gp->id)->where('delete', 0)->exists()) {
            return response()->json(['status' => false, 'message' => 'Job card already created for this gate pass.'], 422);
        }

        $voices = Gatepassvoice::where('gatepassId', $gp->id)
            ->where('delete', 0)
            ->get(['id', 'customervoiceId', 'voiceText']);

        return response()->json([
            'status' => true,
            'data'   => $gp,
            'voices' => $voices,
        ]);
    }

    // ───────────────────────── LIST (DataTable) ─────────────────────────
    public function getData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = DB::table('jobcard as jc')
            ->leftJoin('gatepass as gp', 'gp.id', '=', 'jc.gatepassId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'jc.useraccountId')
            ->leftJoin('city as ct',        'ct.id', '=', 'ua.cityId')
            ->select([
                'jc.id',
                'jc.jobCardNo',
                'gp.gatePassNo',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTime"),
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
            ])
            ->where('jc.companyId', $companyId)
            ->where('jc.companyyearId', $companyyearId)
            ->where('jc.delete', 0);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                  ->orWhere('ua.mobileNo',  'like', "%{$search}%")
                  ->orWhere('ct.cityName',  'like', "%{$search}%")
                  ->orWhere('jc.jobCardNo', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        $orderIndex = $request->input('order.0.column', null);
        $orderDir   = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [
            0 => 'jc.id',
            1 => 'jc.jobCardNo',
            2 => 'jc.jobCardDate',
            3 => 'jc.jobCardTime',
        ];
        $orderBy = $columnsMap[$orderIndex] ?? 'jc.id';

        $rows = $base->orderBy($orderBy, $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try { $enc = Crypt::encryptString((string) $r->id); }
            catch (\Exception $e) { $enc = (string) $r->id; }

            return [
                'id'           => $r->id,
                'encrypted_id' => $enc,
                'accountName'  => $r->accountName ?? '',
                'mobileNo'     => $r->mobileNo ?? '',
                'cityName'     => $r->cityName ?? '',
                'gatePassNo'    => $r->gatePassNo,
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

    // ───────────────────────── STORE ─────────────────────────
    public function store(Request $request)
    {
        $companyId     = session('companyId');
        $companyyearId = session('companyyearId');

        $request->validate([
            'gatepassId' => [
                'required', 'integer',
                Rule::exists('gatepass', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
                Rule::unique('jobcard', 'gatepassId')->where(fn($q) => $q->where('delete', 0)),
            ],
            'useraccountId' => [
                'required', 'integer',
                Rule::exists('useraccount', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
            ],

            'services'                   => 'required|array|min:1',
            'services.*.customervoiceId' => [
                'required', 'integer',
                Rule::exists('customervoice', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
            ],
            'services.*.complaintId'     => [
                'required', 'integer',
                Rule::exists('complaint', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
            ],
            'services.*.solutionId'      => 'required|integer|exists:solution,id',
        ], [
            'gatepassId.required'                 => 'Please select a gate pass.',
            'gatepassId.unique'                   => 'Job card already created for this gate pass.',
            'useraccountId.required'              => 'Please select a party.',
            'services.required'                   => 'Please add at least one service.',
            'services.min'                        => 'Please add at least one service.',
            'services.*.customervoiceId.required' => 'Customer voice is required for each service row.',
            'services.*.complaintId.required'     => 'Complaint is required for each service row.',
            'services.*.solutionId.required'      => 'Solution is required for each service row.',
        ]);

        DB::beginTransaction();

        try {
            // Row lock: double submit se bachne ke liye
            $gatepass = Gatepass::where('id', $request->gatepassId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->first();

            if (!$gatepass || Jobcard::where('gatepassId', $gatepass->id)->where('delete', 0)->exists()) {
                DB::rollBack();
                return response()->json([
                    'status'  => false,
                    'message' => 'Job card already created for this gate pass.',
                ], 422);
            }

            // Gate pass ki saari customer voices services me honi chahiye (hata nahi sakte)
            $gpVoiceIds = Gatepassvoice::where('gatepassId', $gatepass->id)
                ->where('delete', 0)
                ->pluck('customervoiceId')
                ->map(fn($v) => (int) $v)
                ->unique()->values()->all();

            $postedVoiceIds = collect($request->services)
                ->pluck('customervoiceId')
                ->map(fn($v) => (int) $v)
                ->unique()->values()->all();

            if (array_diff($gpVoiceIds, $postedVoiceIds)) {
                DB::rollBack();
                return response()->json([
                    'status'  => false,
                    'message' => 'All gate pass customer voices must be included in services.',
                ], 422);
            }

            $jobcard = Jobcard::create([
                'companyId'         => $companyId,
                'companyyearId'     => $companyyearId,
                'jobCardNo'         => $this->generateJobCardNo($companyId),
                'jobCardDate'       => now()->format('Y-m-d'),
                'jobCardTime'       => now()->format('H:i:s'),
                'gatepassId'        => $gatepass->id,
                'leadId'            => (int) $gatepass->leadId,
                'useraccountId'     => (int) $request->useraccountId,

                // Vehicle details gate pass se copy
                'modelsId'          => $gatepass->modelsId  ?: 0,
                'variantId'         => $gatepass->variantId ?: 0,
                'colourId'          => $gatepass->colourId  ?: 0,
                'customModelName'   => $gatepass->customModelName,
                'customVariantName' => $gatepass->customVariantName,
                'customColourName'  => $gatepass->customColourName,
                'chassisNo'         => $gatepass->chassisNo,
                'batteryNo'         => $gatepass->batteryNo,
                'motorNo'           => $gatepass->motorNo,
                'chargerNo'         => $gatepass->chargerNo,
                'registrationNo'    => $gatepass->registrationNo,
                'kms'               => $gatepass->kms,

                'createdBy'         => $companyId,
                'createdType'       => 'Super Admin',
            ]);

            foreach ($request->services as $service) {
                Jobcarddetails::create([
                    'companyId'       => $companyId,
                    'jobcardId'       => $jobcard->id,
                    'customervoiceId' => (int) $service['customervoiceId'],
                    'complaintId'     => (int) $service['complaintId'],
                    'solutionId'      => (int) $service['solutionId'],
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => 'Job card created successfully.',
                'id'      => $jobcard->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ───────────────────────── SHOW / PDF ─────────────────────────
    private function findJobcard(int $id, $companyId)
    {
        $jobcard = DB::table('jobcard as jc')
            ->leftJoin('useraccount as ua',    'ua.id',   '=', 'jc.useraccountId')
            ->leftJoin('city as ct',           'ct.id',   '=', 'ua.cityId')

            // Purane "Appointment" type job card ke liye
            ->leftJoin('lead as l',            'l.id',    '=', 'jc.leadId')
            ->leftJoin('booking as b',         'b.leadId','=', 'l.id')
            ->leftJoin('purchasedetails as pd','pd.id',   '=', 'b.purchasedetailsId')
            ->leftJoin('models as lm',  'lm.id',  '=', 'l.modelsId')
            ->leftJoin('variant as lv', 'lv.id',  '=', 'l.variantId')
            ->leftJoin('colour as lc',  'lc.id',  '=', 'l.colourId')

            // Gatepass / Custom type: vehicle details jobcard me hi hain
            ->leftJoin('models as jm',  'jm.id',  '=', 'jc.modelsId')
            ->leftJoin('variant as jv', 'jv.id',  '=', 'jc.variantId')
            ->leftJoin('colour as jco', 'jco.id', '=', 'jc.colourId')

            ->where('jc.id', $id)
            ->where('jc.companyId', $companyId)
            ->where('jc.delete', 0)
            ->select(
                'jc.id', 'jc.jobCardNo', 'jc.registrationNo', 'jc.kms',
                DB::raw("DATE_FORMAT(jc.jobCardDate, '%d-%m-%Y') as jobCardDate"),
                DB::raw("TIME_FORMAT(jc.jobCardTime, '%h:%i %p') as jobCardTime"),

                'ua.accountName', 'ua.mobileNo', 'ct.cityName',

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

                DB::raw("COALESCE(jm.modelName,  jc.customModelName)   as custom_modelName"),
                DB::raw("COALESCE(jv.variantName, jc.customVariantName) as custom_variantName"),
                DB::raw("COALESCE(jco.colourName, jc.customColourName)  as custom_colourName"),
                'jc.invoiceNo   as custom_invoiceNo',
                DB::raw("DATE_FORMAT(jc.invoiceDate, '%d-%m-%Y') as custom_invoiceDate"),
                'jc.chassisNo   as custom_chassisNo',
                'jc.batteryNo   as custom_batteryNo',
                'jc.motorNo     as custom_motorNo',
                'jc.chargerNo   as custom_chargerNo',
                'jc.keyNo       as custom_keyNo'
            )
            ->first();

        if (!$jobcard) return null;

        $prefix = '';
        foreach (['modelName','variantName','colourName','invoiceNo','invoiceDate',
                  'chassisNo','batteryNo','motorNo','chargerNo','keyNo'] as $f) {
            $jobcard->$f = $jobcard->{$prefix . $f};
        }

        return $jobcard;
    }

    private function jobcardServices(int $id)
    {
        return DB::table('jobcarddetails as jd')
            ->leftJoin('customervoice as cv', 'jd.customervoiceId', '=', 'cv.id')
            ->leftJoin('complaint as cmp',    'jd.complaintId',     '=', 'cmp.id')
            ->leftJoin('solution as sol',     'jd.solutionId',      '=', 'sol.id')
            ->where('jd.jobcardId', $id)
            ->where('jd.delete', 0)
            ->select('cv.customerVoice', 'cmp.complaintName', 'sol.solutionName')
            ->get();
    }

    public function show(Request $request, $id)
    {
        try {
            $decryptedId = (int) Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $jobcard = $this->findJobcard($decryptedId, Session::get('companyId'));
        if (!$jobcard) abort(404);

        $services    = $this->jobcardServices($decryptedId);
        $encryptedId = $id;

        return view('pages.jobcard_details', compact('jobcard', 'services', 'encryptedId'));
    }

    public function jobCardPDF($encId)
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            return abort(404, "Invalid ID");
        }

        $companyId = Session::get('companyId');

        $jobcard = $this->findJobcard($id, $companyId);
        if (!$jobcard) abort(404, "Record not found");

        $userCompany = UserCompany::leftJoin('state', 'state.id', '=', 'usercompany.stateId')
            ->leftJoin('city', 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select('usercompany.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        $services = $this->jobcardServices($id);

        return view('pages.jobcard_print', [
            'jobcard'     => $jobcard,
            'userCompany' => $userCompany,
            'services'    => $services,
        ]);
    }

    public function getJobCardDetails($id)
    {
        $jobcard = Jobcard::find($id);

        return response()->json([
            'useraccountId' => $jobcard->useraccountId ?? null,
        ]);
    }
}