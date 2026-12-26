<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploader;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Country;
use App\Models\Customervoice;
use App\Models\Employee;
use App\Models\Gatepass;
use App\Models\Gatepasscheckpoint;
use App\Models\Gatepassvoice;
use App\Models\Jobcard;
use App\Models\Jobcarddetails;
use App\Models\UserCompany;
use App\Support\CustomerDataFields;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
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

    // Gate pass me khali hon to Job Card se bhare ja sakte hain
    private const VEHICLE_FIELDS = ['chassisNo', 'batteryNo', 'motorNo', 'chargerNo'];

    // ───────────────────── STEP 1: GATE PASS KA POORA DATA (AJAX) ─────────────────────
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
                'gp.*',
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

        // jis voice me id nahi hai (0 / null), use Customer Voice master me naam se dhundho
        $masterIds = Customervoice::where('companyId', $companyId)
            ->where('delete', 0)
            ->get(['id', 'customerVoice'])
            ->mapWithKeys(fn($m) => [mb_strtolower(trim($m->customerVoice)) => $m->id]);

        foreach ($voices as $voice) {
            if (!$voice->customervoiceId) {
                $voice->customervoiceId = $masterIds[mb_strtolower(trim((string) $voice->voiceText))] ?? 0;
            }
        }

        $manager = Employee::find($gp->workshopManager ?? null);

        $info = [
            'Gate Pass No'    => $gp->gatePassNo,
            'Date'            => $gp->gatePassDate ? date('d-m-Y', strtotime($gp->gatePassDate)) : '',
            'Time'            => $gp->gatePassTime ? date('h:i A', strtotime($gp->gatePassTime)) : '',
            'Type'            => $gp->type ?? '',
            'Customer Name'   => $gp->customerName,
            'Mobile No'       => $gp->mobileNo,
            'Address'         => $gp->address,
            'Model'           => $gp->modelName,
            'Variant'         => $gp->variantName,
            'Colour'          => $gp->colourName,
            'Registration No' => $gp->registrationNo,
            'KM Reading'      => $gp->kms,
            'Received By'     => $gp->receivedBy ?? '',
            'Workshop Manager' => $manager->name ?? ($gp->workshopManager ?? ''),
        ];

        $checklistLabels = [
            'frontTyrePressure' => 'Front Tyre Pressure', 'rearTyrePressure' => 'Rear Tyre Pressure',
            'screwMissing' => 'Screw Missing', 'charger' => 'Charger', 'manual' => 'Manual',
            'lhMirror' => 'LH Mirror', 'rhMirror' => 'RH Mirror', 'rearNumberPlate' => 'Rear Number Plate',
            'key' => 'Key', 'kitchen' => 'Kitchen', 'floorMate' => 'Floor Mate', 'seatCover' => 'Seat Cover',
            'helmet' => 'Helmet', 'bootSpaceClear' => 'Boot Space Clear', 'frontNumberPlate' => 'Front Number Plate',
        ];
        $checklist = [];
        foreach ($checklistLabels as $key => $label) {
            $checklist[$label] = $gp->$key ?? '';
        }

        $imageLabels = [
            'frontImage' => 'Front', 'rearImage' => 'Rear', 'lhSideImage' => 'LH Side', 'rhSideImage' => 'RH Side',
            'odoMeterImage' => 'Odo Meter', 'bootSpaceImage' => 'Boot Space', 'chassisNoImage' => 'Chassis No',
            'motorNoImage' => 'Motor No', 'batteryNoImage' => 'Battery No', 'chargerNoImage' => 'Charger No',
            'registrationNoImage' => 'Registration No', 'kmReadingImage' => 'KM Reading',
        ];
        $images = [];
        foreach ($imageLabels as $key => $label) {
            if (!empty($gp->$key)) $images[] = ['label' => $label, 'url' => asset($gp->$key)];
        }

        $vehicle = [];
        foreach (self::VEHICLE_FIELDS as $f) {
            $vehicle[$f] = $gp->$f ?? '';
        }

        return response()->json([
            'status'        => true,
            'info'          => $info,
            'vehicle'       => $vehicle,
            'checklist'     => $checklist,
            'images'        => $images,
            'voices'        => $voices,
            'checkpoints'   => $this->checkpointMap($gp->id, $companyId),
            'useraccountId' => $gp->useraccountId,
        ]);
    }

    // ───────────────────── STEP 2: CUSTOMER SEARCH (booking + customerdata) ─────────────────────
    public function customerSearch(Request $request)
    {
        $term = trim((string) $request->input('q', ''));
        if (mb_strlen($term) < 2) return response()->json([]);

        // Customer Data page wali hi query, taaki data dono jagah same rahe
        $rows = app(CustomerDataController::class)->combinedQuery()
            ->where(function ($q) use ($term) {
                foreach (array_merge(['customerName', 'mobileNo'], self::VEHICLE_FIELDS) as $column) {
                    $q->orWhere($column, 'like', "%{$term}%");
                }
            })
            ->orderBy('rowSource')->orderByDesc('id')
            ->limit(20)
            ->get();

        return response()->json($rows->map(fn ($r) => [
            'id'           => $r->id,
            'source'       => $r->rowSource,
            'customerName' => $r->customerName,
            'mobileNo'     => $r->mobileNo,
            'chassisNo'    => $r->chassisNo,
            'batteryNo'    => $r->batteryNo,
            'motorNo'      => $r->motorNo,
            'chargerNo'    => $r->chargerNo ?? '',
        ]));
    }

    public function customerDetails(Request $request)
    {
        $source = $request->input('source') === 'booking' ? 'booking' : 'import';
        $id     = (int) $request->input('id');

        $row = app(CustomerDataController::class)->combinedQuery()
            ->where('rowSource', $source)->where('id', $id)->first();

        if (!$row) {
            return response()->json(['message' => 'Customer not found.'], 404);
        }

        $raw = (array) $row;
        $details = [];
        foreach (CustomerDataFields::all() as $key => [$label, $type]) {
            $value = $raw[$key] ?? '';
            if ($value === '') continue;
            if ($type === 'date') $value = date('d-m-Y', strtotime($value));
            $details[] = ['label' => $label, 'value' => $value];
        }

        $party = $source === 'booking' ? $this->bookingParty($id) : null;

        return response()->json([
            'source'  => $source,
            'details' => $details,
            'party'   => $party,
            'documents' => $source === 'booking' ? $this->bookingDocuments($id) : [],
        ]);
    }

    // Booking se jude saare images / documents
    private function bookingDocuments(int $bookingId): array
    {
        $companyId = Session::get('companyId');

        $row = DB::table('booking as b')
            ->join('lead as l', 'l.id', '=', 'b.leadId')
            ->leftJoin('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->where('b.id', $bookingId)
            ->where('b.delete', 0)
            ->where('l.companyId', $companyId)
            ->where('l.delete', 0)
            ->select(
                'b.*',
                'ua.panImage', 'ua.aadharImage',
                'l.rcBookImage as exRcBook', 'l.leftImage as exLeft', 'l.rightImage as exRight',
                'l.topImage as exTop', 'l.bottomImage as exBottom', 'l.meterImage as exMeter'
            )
            ->first();

        if (!$row) return [];

        $labels = [
            'panImage' => 'PAN Card', 'aadharImage' => 'Aadhar Card', 'doLetter' => 'DO Letter',

            // Delivery challan
            'chassisImage' => 'Chassis', 'batteryImage' => 'Battery', 'motorImage' => 'Motor',
            'chargerImage' => 'Charger', 'keyImage' => 'Key', 'warrantyBookImage' => 'Warranty Book',
            'odoMeterImage' => 'ODO Meter', 'vehicleLeftImage' => 'Vehicle Left',
            'vehicleRightImage' => 'Vehicle Right', 'vehicleTopImage' => 'Vehicle Top',
            'vehicleBottomImage' => 'Vehicle Bottom', 'vehicleDeliveryImage' => 'Vehicle Delivery',
            'pmeImage' => 'PME',

            // RTO documents
            'dmsInvoiceFile' => 'DMS Invoice', 'insurancePDF' => 'Insurance', 'rcBook' => 'RC Book',
            'extendedWarrantyBatteryImage' => 'Ext. Warranty Battery',
            'extendedWarrantyCertificate' => 'Ext. Warranty Certificate',
            'subsidyAcknowledge' => 'Subsidy Acknowledge',
            'frontNumberPlateImage' => 'Front Number Plate', 'rearNumberPlateImage' => 'Rear Number Plate',

            // Exchange vehicle
            'exRcBook' => 'Exchange RC Book', 'exLeft' => 'Exchange Left', 'exRight' => 'Exchange Right',
            'exTop' => 'Exchange Top', 'exBottom' => 'Exchange Bottom', 'exMeter' => 'Exchange Meter',
        ];

        $documents = [];
        foreach ($labels as $field => $label) {
            if (!empty($row->$field)) {
                $documents[] = ['label' => $label, 'url' => asset($row->$field)];
            }
        }

        $proofs = DB::table('payment')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('managePayment', 'Lead')
            ->where('leadId', $row->leadId)
            ->where('paymentProof', '<>', '')
            ->pluck('paymentProof');

        foreach ($proofs as $i => $path) {
            $documents[] = ['label' => 'Payment Proof ' . ($i + 1), 'url' => asset($path)];
        }

        return $documents;
    }

    // [voiceId => [ {key, type, images[]} ]] : gate pass me saved + master ke check point
    private function checkpointMap(int $gatepassId, $companyId): array
    {
        $items = [];

        foreach (Gatepasscheckpoint::where('gatepassId', $gatepassId)->orderBy('id')->get() as $row) {
            $key = md5(trim($row->checkPointType));
            $items[$row->customervoiceId][$key] = [
                'key'    => $key,
                'type'   => $row->checkPointType,
                'images' => array_map(fn($p) => asset($p), $row->images ?? []),
            ];
        }

        $masters = Customervoice::with('checkpoints')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->get();

        foreach ($masters as $master) {
            foreach ($master->checkpoints as $cp) {
                $key = md5(trim($cp->checkPointType));
                if (!isset($items[$master->id][$key])) {
                    $items[$master->id][$key] = ['key' => $key, 'type' => $cp->checkPointType, 'images' => []];
                }
            }
        }

        return array_map('array_values', $items);
    }

    // Job card se upload hui images usi gate pass ke check point me save hoti hain
    private function saveCheckpointImages(Request $request, Gatepass $gatepass, array $voiceIds, array &$newFiles): void
    {
        foreach ($voiceIds as $voiceId) {
            $uploads = (array) $request->file("checkpointImages.$voiceId", []);
            if (!$uploads) continue;

            $rows = Gatepasscheckpoint::where('gatepassId', $gatepass->id)
                ->where('customervoiceId', $voiceId)
                ->get()
                ->keyBy(fn($r) => md5(trim($r->checkPointType)));

            $master = Customervoice::with('checkpoints')
                ->where('companyId', $gatepass->companyId)
                ->find($voiceId);

            $masterTypes = $master
                ? $master->checkpoints->keyBy(fn($c) => md5(trim($c->checkPointType)))
                : collect();

            foreach ($uploads as $key => $files) {
                $row  = $rows->get($key);
                $type = $row->checkPointType ?? optional($masterTypes->get($key))->checkPointType;
                if ($type === null) continue;   // galat / purana key

                $images = $row->images ?? [];
                foreach ((array) $files as $file) {
                    if (!$file->isValid()) continue;

                    $path       = ImageUploader::store($file, 'upload/gate_pass', 'checkpoint_' . uniqid());
                    $images[]   = $path;
                    $newFiles[] = public_path($path);
                }

                if ($row) {
                    $row->update(['images' => $images]);
                } else {
                    Gatepasscheckpoint::create([
                        'companyId'       => $gatepass->companyId,
                        'gatepassId'      => $gatepass->id,
                        'customervoiceId' => $voiceId,
                        'checkPointType'  => $type,
                        'images'          => $images,
                    ]);
                }
            }
        }
    }

    // booking ke lead wala useraccount
    private function bookingParty(int $bookingId)
    {
        return DB::table('booking as b')
            ->join('lead as l', 'l.id', '=', 'b.leadId')
            ->join('useraccount as ua', 'ua.id', '=', 'l.useraccountId')
            ->where('b.id', $bookingId)
            ->where('b.delete', 0)
            ->where('b.isBooking', 1)
            ->where('l.companyId', Session::get('companyId'))
            ->where('l.delete', 0)
            ->select('ua.id', 'ua.accountName', 'ua.mobileNo')
            ->first();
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

        // booking wala customer chuna ho to party wahi rahegi (browser ki value par bharosa nahi)
        if ($request->customerSource === 'booking') {
            $party = $this->bookingParty((int) $request->customerId);
            if ($party) $request->merge(['useraccountId' => $party->id]);
        }

        // is gate pass ki voices master se delete ho chuki hon to bhi valid rahengi
        $gatePassVoiceIds = Gatepassvoice::where('gatepassId', (int) $request->gatepassId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->pluck('customervoiceId')
            ->all();

        $request->validate([
            'chassisNo' => 'nullable|string|max:100',
            'batteryNo' => 'nullable|string|max:100',
            'motorNo'   => 'nullable|string|max:100',
            'chargerNo' => 'nullable|string|max:100',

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
                Rule::exists('customervoice', 'id')->where(fn($q) => $q->where('companyId', $companyId)
                    ->where(fn($w) => $w->where('delete', 0)->orWhereIn('id', $gatePassVoiceIds))),
            ],
            'services.*.complaintId'     => [
                'required', 'integer',
                Rule::exists('complaint', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
            ],
            'services.*.solutionId'      => 'required|integer|exists:solution,id',

            'dmsNo'    => 'required|string|max:100',
            'dmsDate'  => 'required|date_format:d-m-Y',
            'dmsProof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',

            'checkpointImages'       => 'nullable|array',
            'checkpointImages.*.*.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'dmsNo.required'                      => 'Please enter DMS No.',
            'dmsDate.required'                    => 'Please select DMS date.',
            'dmsDate.date_format'                 => 'DMS date must be in dd-mm-yyyy format.',
            'dmsProof.required'                   => 'Please upload DMS proof.',
            'dmsProof.mimes'                      => 'DMS proof must be an image (jpg, png, webp) or PDF.',
            'dmsProof.max'                        => 'DMS proof must not be larger than 5 MB.',
            'gatepassId.required'                 => 'Please select a gate pass.',
            'gatepassId.unique'                   => 'Job card already created for this gate pass.',
            'useraccountId.required'              => 'Please select a party.',
            'services.required'                   => 'Please add at least one service.',
            'services.min'                        => 'Please add at least one service.',
            'services.*.customervoiceId.required' => 'Customer voice is required for each service row.',
            'services.*.complaintId.required'     => 'Complaint is required for each service row.',
            'services.*.solutionId.required'      => 'Solution is required for each service row.',
        ]);

        $newFiles = [];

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
                ->filter()                      // bina id wali voice form me select karwayi jati hai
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

            // jo number gate pass me khali tha aur ab enter kiya, wo gate pass me bhi save
            $missing = [];
            foreach (self::VEHICLE_FIELDS as $f) {
                if (blank($gatepass->$f) && $request->filled($f)) $missing[$f] = trim($request->input($f));
            }
            if ($missing) $gatepass->update($missing);

            // DMS proof (image / pdf)
            $proof     = $request->file('dmsProof');
            $proofName = 'dms_' . uniqid('', true) . '.' . $proof->extension();
            $proof->move(public_path('upload/jobcard'), $proofName);
            $newFiles[] = public_path('upload/jobcard/' . $proofName);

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

                'dmsNo'             => trim($request->dmsNo),
                'dmsDate'           => Carbon::createFromFormat('d-m-Y', $request->dmsDate)->format('Y-m-d'),
                'dmsProof'          => 'upload/jobcard/' . $proofName,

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

            $this->saveCheckpointImages($request, $gatepass, $postedVoiceIds, $newFiles);

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => 'Job card created successfully.',
                'id'      => $jobcard->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            File::delete($newFiles);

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

        foreach (['modelName','variantName','colourName','invoiceNo','invoiceDate',
                  'chassisNo','batteryNo','motorNo','chargerNo','keyNo'] as $f) {
            $jobcard->$f = $jobcard->{'custom_' . $f} ?: $jobcard->{'appt_' . $f};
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