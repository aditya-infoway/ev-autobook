<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploader;
use App\Http\Controllers\Concerns\BuildsJobCardBill;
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
use App\Models\CustomerData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class JobCardController extends Controller
{

    use BuildsJobCardBill;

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

        $customerGroups = CustomerDataFields::groups();

        $edit = null;   // edit() isi page ko data ke saath kholta hai

        return view('pages.create_jobcard', compact(
            'gatePassList', 'complaintList', 'customervoiceList', 'countries', 'usercompany', 'customerGroups', 'edit'
        ));
    }

    // ───────────────────────── EDIT PAGE ─────────────────────────
    public function edit($encId)
    {
        $jobcard = $this->jobcardFromEncrypted($encId);

        if ($reason = $this->lockReason($jobcard)) {
            return redirect()->route('job-card')->with('error', $reason);
        }

        $gatepass = Gatepass::where('id', $jobcard->gatepassId)
            ->where('companyId', $jobcard->companyId)
            ->where('delete', 0)
            ->first();

        if (!$gatepass) {
            return redirect()->route('job-card')->with('error', 'This job card has no gate pass, so it cannot be edited here.');
        }

        $party = DB::table('useraccount')->where('id', $jobcard->useraccountId)
            ->first(['id', 'accountName', 'mobileNo']);

        $customer = $this->jobcardCustomer($jobcard->id);
        $newCustomer = [];

        if ($customer) {
            foreach (CustomerDataFields::all() as $key => [$label, $type]) {
                $value = (string) $customer->getAttribute($key);
                if ($type === 'date') $value = $this->viewDate($value);
                $newCustomer[$key] = $value;
            }
        }

        $edit = [
            'id'            => $jobcard->id,
            'jobCardNo'     => $jobcard->jobCardNo,
            'gatepassId'    => $gatepass->id,
            'useraccountId' => $jobcard->useraccountId,
            'party'         => $party,
            'dmsNo'         => $jobcard->dmsNo ?? '',
            'dmsDate'       => $this->viewDate($jobcard->dmsDate),
            'dmsProof'      => $jobcard->dmsProof ? asset($jobcard->dmsProof) : '',
            'isNewCustomer' => (bool) $customer,
            'newCustomer'   => $newCustomer,
            'services'      => $this->editServices($jobcard),
            'updateUrl'     => route('job-card.update', $encId),
        ];

        // create page ka hi data, sirf gate pass list me yahi gate pass
        return $this->add()->with([
            'edit'         => $edit,
            'gatePassList' => collect([$gatepass]),
        ]);
    }

    private function jobcardFromEncrypted($encId): Jobcard
    {
        try {
            $id = (int) Crypt::decryptString($encId);
        } catch (\Exception $e) {
            abort(404);
        }

        return Jobcard::where('id', $id)
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->firstOrFail();
    }

    // null = edit ho sakta hai
    private function lockReason($jobcard): ?string
    {
        if ($jobcard->status === 'Closed') return 'Closed job card cannot be edited.';
        if (!empty($jobcard->jcInvoiceNo)) return 'Invoice is already generated, job card cannot be edited.';
        if (session('companyYearStatus') == 1) return 'The current financial year is closed. Edit is not allowed.';
        if ((int) $jobcard->companyyearId !== (int) Session::get('companyyearId')) {
            return 'This job card belongs to another financial year.';
        }

        return null;
    }

    // is job card se bana New Customer (nahi to null)
    private function jobcardCustomer(int $jobcardId): ?CustomerData
    {
        return CustomerData::where('jobcardId', $jobcardId)
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->first();
    }

    private function viewDate($value): string
    {
        $value = (string) $value;
        if ($value === '' || str_starts_with($value, '0000')) return '';

        return date('d-m-Y', strtotime($value));
    }

    // saved services + gate pass me baad me judi voices
    private function editServices(Jobcard $jobcard): array
    {
        $gpVoices = Gatepassvoice::where('gatepassId', $jobcard->gatepassId)
            ->where('delete', 0)
            ->get(['customervoiceId', 'voiceText'])
            ->filter(fn ($v) => $v->customervoiceId)
            ->keyBy(fn ($v) => (int) $v->customervoiceId);

        $rows = DB::table('jobcarddetails as jd')
            ->leftJoin('customervoice as cv', 'jd.customervoiceId', '=', 'cv.id')
            ->leftJoin('complaint as cmp',    'jd.complaintId',     '=', 'cmp.id')
            ->leftJoin('solution as sol',     'jd.solutionId',      '=', 'sol.id')
            ->where('jd.jobcardId', $jobcard->id)
            ->where('jd.delete', 0)
            ->orderBy('jd.id')
            ->get(['jd.id', 'jd.customervoiceId', 'jd.complaintId', 'jd.solutionId',
                   'cv.customerVoice', 'cmp.complaintName', 'sol.solutionName']);

        $seen = [];
        $services = [];

        foreach ($rows as $r) {
            $voiceId = (int) $r->customervoiceId;
            // gate pass voice ki pehli row delete nahi hogi
            $fromGatePass = $gpVoices->has($voiceId) && !isset($seen[$voiceId]);
            $seen[$voiceId] = true;

            $services[] = [
                'id'              => $r->id,
                'customervoiceId' => $voiceId,
                'voiceText'       => $r->customerVoice ?? optional($gpVoices->get($voiceId))->voiceText ?? '',
                'pickVoice'       => false,
                'complaintId'     => $r->complaintId,
                'complaintText'   => $r->complaintName ?? '',
                'solutionId'      => $r->solutionId,
                'solutionText'    => $r->solutionName ?? '',
                'fromGatePass'    => $fromGatePass,
            ];
        }

        foreach ($gpVoices as $voiceId => $voice) {
            if (isset($seen[$voiceId])) continue;

            $services[] = [
                'id' => '', 'customervoiceId' => $voiceId, 'voiceText' => $voice->voiceText, 'pickVoice' => false,
                'complaintId' => '', 'complaintText' => '', 'solutionId' => '', 'solutionText' => '',
                'fromGatePass' => true,
            ];
        }

        return $services;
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

        // edit / view me apna job card chalega
        if (Jobcard::where('gatepassId', $gp->id)->where('delete', 0)
                ->where('id', '!=', (int) $request->jobcardId)->exists()) {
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
                'jc.status',
                'jc.jcInvoiceNo',
                'jc.companyyearId',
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
        // list page ke column number ke hisab se
        $columnsMap = [
            0 => 'jc.id',
            2 => 'ua.accountName',
            3 => 'ua.mobileNo',
            4 => 'ct.cityName',
            5 => 'jc.jobCardNo',
            6 => 'jc.jobCardDate',
            7 => 'jc.jobCardTime',
            8 => 'gp.gatePassNo',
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
                'status'       => $r->status ?? '',
                'canEdit'      => $this->lockReason($r) === null,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    // ───────────────────── STORE / UPDATE ke common kaam ─────────────────────
    private function validateJobcard(Request $request, $companyId, bool $isNewCustomer, ?Jobcard $jobcard = null): void
    {
        // booking wala customer chuna ho to party wahi rahegi
        if (!$isNewCustomer && $request->customerSource === 'booking') {
            $party = $this->bookingParty((int) $request->customerId);
            if ($party) $request->merge(['useraccountId' => $party->id]);
        }

        if ($isNewCustomer) {
            $this->validateNewCustomer($request);

            // step 1 me number khali ho aur new customer form me bhara ho to wahi use karo
            foreach (self::VEHICLE_FIELDS as $f) {
                if (!$request->filled($f) && $request->filled("newCustomer.$f")) {
                    $request->merge([$f => $request->input("newCustomer.$f")]);
                }
            }
        }

        // is gate pass ki voices master se delete ho chuki hon to bhi valid rahengi
        $gatePassVoiceIds = Gatepassvoice::where('gatepassId', (int) $request->gatepassId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->pluck('customervoiceId')
            ->all();

        // edit me pehle se saved voice / complaint master se delete ho to bhi valid
        $savedComplaintIds = [];
        if ($jobcard) {
            $saved = Jobcarddetails::where('jobcardId', $jobcard->id)->where('delete', 0)->get();
            $gatePassVoiceIds  = array_merge($gatePassVoiceIds, $saved->pluck('customervoiceId')->all());
            $savedComplaintIds = $saved->pluck('complaintId')->all();
        }

        $dmsRule   = $isNewCustomer ? 'nullable' : 'required';
        $proofRule = $isNewCustomer || !empty($jobcard?->dmsProof) ? 'nullable' : 'required';

        $request->validate([
            'chassisNo' => 'nullable|string|max:100',
            'batteryNo' => 'nullable|string|max:100',
            'motorNo'   => 'nullable|string|max:100',
            'chargerNo' => 'nullable|string|max:100',

            'gatepassId' => [
                'required', 'integer',
                Rule::exists('gatepass', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
                Rule::unique('jobcard', 'gatepassId')->ignore($jobcard?->id)->where(fn($q) => $q->where('delete', 0)),
            ],
            'useraccountId' => [
                'required', 'integer',
                Rule::exists('useraccount', 'id')->where(fn($q) => $q->where('companyId', $companyId)->where('delete', 0)),
            ],

            'services'                   => 'required|array|min:1',
            'services.*.id'              => 'nullable|integer',
            'services.*.customervoiceId' => [
                'required', 'integer',
                Rule::exists('customervoice', 'id')->where(fn($q) => $q->where('companyId', $companyId)
                    ->where(fn($w) => $w->where('delete', 0)->orWhereIn('id', $gatePassVoiceIds))),
            ],
            'services.*.complaintId'     => [
                'required', 'integer',
                Rule::exists('complaint', 'id')->where(fn($q) => $q->where('companyId', $companyId)
                    ->where(fn($w) => $w->where('delete', 0)->orWhereIn('id', $savedComplaintIds))),
            ],
            'services.*.solutionId'      => 'required|integer|exists:solution,id',

            'dmsNo'    => [$dmsRule, 'string', 'max:100'],
            'dmsDate'  => [$dmsRule, 'date_format:d-m-Y'],
            'dmsProof' => [$proofRule, 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],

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
    }

    // ───────────────────────── STORE ─────────────────────────
    public function store(Request $request)
    {
        $companyId     = session('companyId');
        $companyyearId = session('companyyearId');

        $isNewCustomer = $request->input('customerType') === 'new';

        $this->validateJobcard($request, $companyId, $isNewCustomer);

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

            if ($isNewCustomer) {
                $chassis = trim((string) ($gatepass->chassisNo ?: $request->chassisNo));

                if ($chassis !== '' && $this->chassisExists($chassis)) {
                    DB::rollBack();
                    return response()->json([
                        'status'  => false,
                        'message' => "Chassis No {$chassis} already exists. Please use Old Customer.",
                    ], 422);
                }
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

            // DMS proof (image / pdf) - New Customer me optional
            $proofPath = null;
            if ($request->hasFile('dmsProof')) {
                $proof     = $request->file('dmsProof');
                $proofName = 'dms_' . uniqid('', true) . '.' . $proof->extension();
                $proof->move(public_path('upload/jobcard'), $proofName);

                $proofPath  = 'upload/jobcard/' . $proofName;
                $newFiles[] = public_path($proofPath);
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

                'dmsNo'             => $request->filled('dmsNo') ? trim($request->dmsNo) : null,
                'dmsDate'           => $request->filled('dmsDate')
                                        ? Carbon::createFromFormat('d-m-Y', $request->dmsDate)->format('Y-m-d')
                                        : null,
                'dmsProof'          => $proofPath,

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

            if ($isNewCustomer) {
                $this->saveNewCustomer($request, $gatepass, $jobcard->id, $companyyearId);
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

    // ───────────────────────── UPDATE ─────────────────────────
    public function update(Request $request, $encId)
    {
        $companyId = Session::get('companyId');
        $jobcard   = $this->jobcardFromEncrypted($encId);

        if ($reason = $this->lockReason($jobcard)) {
            return response()->json(['status' => false, 'message' => $reason], 422);
        }

        // gate pass aur customer type edit me badalte nahi
        $isNewCustomer = (bool) $this->jobcardCustomer($jobcard->id);
        $request->merge([
            'gatepassId'   => $jobcard->gatepassId,
            'customerType' => $isNewCustomer ? 'new' : 'old',
        ]);

        $this->validateJobcard($request, $companyId, $isNewCustomer, $jobcard);

        $newFiles = [];
        $oldProof = null;

        DB::beginTransaction();

        try {
            // lock ke baad dobara check: beech me close ho sakta hai
            $jobcard = Jobcard::where('id', $jobcard->id)->lockForUpdate()->first();

            if ($reason = $this->lockReason($jobcard)) {
                DB::rollBack();
                return response()->json(['status' => false, 'message' => $reason], 422);
            }

            $gatepass = Gatepass::where('id', $jobcard->gatepassId)
                ->where('companyId', $companyId)
                ->where('delete', 0)
                ->lockForUpdate()
                ->firstOrFail();

            if ($isNewCustomer) {
                $chassis = trim((string) ($gatepass->chassisNo ?: $request->chassisNo));

                if ($chassis !== '' && strcasecmp($chassis, (string) $jobcard->chassisNo) !== 0
                        && $this->chassisExists($chassis, $jobcard->id)) {
                    DB::rollBack();
                    return response()->json(['status' => false, 'message' => "Chassis No {$chassis} already exists."], 422);
                }
            }

            $gpVoiceIds = Gatepassvoice::where('gatepassId', $gatepass->id)
                ->where('delete', 0)
                ->pluck('customervoiceId')
                ->map(fn($v) => (int) $v)
                ->filter()->unique()->values()->all();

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

            $missing = [];
            foreach (self::VEHICLE_FIELDS as $f) {
                if (blank($gatepass->$f) && $request->filled($f)) $missing[$f] = trim($request->input($f));
            }
            if ($missing) $gatepass->update($missing);

            $data = [
                'useraccountId' => (int) $request->useraccountId,
                'chassisNo'     => $gatepass->chassisNo,
                'batteryNo'     => $gatepass->batteryNo,
                'motorNo'       => $gatepass->motorNo,
                'chargerNo'     => $gatepass->chargerNo,
                'dmsNo'         => $request->filled('dmsNo') ? trim($request->dmsNo) : null,
                'dmsDate'       => $request->filled('dmsDate')
                                    ? Carbon::createFromFormat('d-m-Y', $request->dmsDate)->format('Y-m-d')
                                    : null,
            ];

            // nayi DMS proof upload ki ho tabhi badlo
            if ($request->hasFile('dmsProof')) {
                $proof     = $request->file('dmsProof');
                $proofName = 'dms_' . uniqid('', true) . '.' . $proof->extension();
                $proof->move(public_path('upload/jobcard'), $proofName);

                $data['dmsProof'] = 'upload/jobcard/' . $proofName;
                $newFiles[]       = public_path($data['dmsProof']);
                $oldProof         = $jobcard->dmsProof;
            }

            $jobcard->update($data);

            // services : purani row update, nayi add, hatayi hui delete = 1
            $existing = Jobcarddetails::where('jobcardId', $jobcard->id)->where('delete', 0)->pluck('id')->all();
            $kept = [];

            foreach ($request->services as $service) {
                $row = [
                    'customervoiceId' => (int) $service['customervoiceId'],
                    'complaintId'     => (int) $service['complaintId'],
                    'solutionId'      => (int) $service['solutionId'],
                ];
                $detailId = (int) ($service['id'] ?? 0);

                if (in_array($detailId, $existing)) {
                    Jobcarddetails::where('id', $detailId)->update($row);
                    $kept[] = $detailId;
                } else {
                    Jobcarddetails::create($row + ['companyId' => $companyId, 'jobcardId' => $jobcard->id]);
                }
            }

            if ($removed = array_diff($existing, $kept)) {
                Jobcarddetails::whereIn('id', $removed)->update(['delete' => 1]);
            }

            if ($isNewCustomer) {
                $this->saveNewCustomer($request, $gatepass, $jobcard->id, $jobcard->companyyearId);
            }

            $this->saveCheckpointImages($request, $gatepass, $postedVoiceIds, $newFiles);

            DB::commit();

            if ($oldProof) File::delete(public_path($oldProof));

            return response()->json(['status' => true, 'success' => 'Job card updated successfully.']);

        } catch (\Throwable $e) {
            DB::rollBack();
            File::delete($newFiles);
            report($e);

            return response()->json(['status' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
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

    private function validateNewCustomer(Request $request): void
    {
        $rules = [];
        $names = [];

        foreach (CustomerDataFields::all() as $key => [$label, $type]) {
            $rule = [in_array($key, CustomerDataFields::REQUIRED) ? 'required' : 'nullable'];

            if ($type === 'date')        $rule[] = 'date_format:d-m-Y';
            elseif ($type === 'money')   $rule[] = 'numeric';
            elseif ($type === 'mobile')  $rule[] = 'digits:10';
            elseif ($type === 'yesno')   $rule[] = 'in:Yes,No';
            elseif (str_starts_with($type, 'select:')) $rule[] = 'in:' . substr($type, 7);
            else array_push($rule, 'string', $type === 'long' ? 'max:1000' : 'max:255');

            $rules["newCustomer.$key"] = $rule;
            $names["newCustomer.$key"] = $label;
        }

        $request->validate($rules, [], $names);
    }

    private function chassisExists(string $chassis, int $ignoreJobcardId = 0): bool
    {
        // list me dikhne wale (customer data + booking)
        if (app(CustomerDataController::class)->combinedQuery()->where('chassisNo', $chassis)->exists()) {
            return true;
        }

        // abhi hidden (job card bana hai, invoice baaki)
        return CustomerData::where('companyId', Session::get('companyId'))
            ->where('companyyearId', Session::get('companyyearId'))
            ->where('delete', 0)
            ->where('chassisNo', $chassis)
            ->where('jobcardId', '!=', $ignoreJobcardId)
            ->whereIn('jobcardId', Jobcard::where('delete', 0)->select('id'))
            ->exists();
    }

    private function saveNewCustomer(Request $request, Gatepass $gatepass, int $jobcardId, $companyyearId): void
    {
        $input = (array) $request->input('newCustomer', []);
        $data  = [];

        // sari field, khali = null (edit me value hata sakte hain)
        foreach (CustomerDataFields::all() as $key => [$label, $type]) {
            $value = $input[$key] ?? null;
            if ($value === '') $value = null;
            if ($type === 'date' && $value !== null) {
                $value = Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d');
            }
            $data[$key] = $value;
        }

        // vehicle number job card / gate pass wale hi rahenge
        foreach (self::VEHICLE_FIELDS as $f) {
            if (filled($gatepass->$f)) $data[$f] = $gatepass->$f;
        }

        if ($existing = $this->jobcardCustomer($jobcardId)) {
            CustomerData::where('id', $existing->id)->update($data);
            return;
        }

        CustomerData::create(array_filter($data, fn ($v) => $v !== null) + [
            'companyId'     => $gatepass->companyId,
            'companyyearId' => $companyyearId,
            'delete'        => 0,
            'jobcardId'     => $jobcardId,
        ]);
    }

    // ───────────────────────── VIEW PAGE ─────────────────────────
    public function show($encId)
    {
        $record  = $this->jobcardFromEncrypted($encId);
        $jobcard = $this->findJobcard($record->id, $record->companyId);

        // gate pass ka data wahi jo create page par dikhta hai
        $gatePass = $record->gatepassId
            ? $this->gatePassDetails(new Request(['gatepassId' => $record->gatepassId, 'jobcardId' => $record->id]))->getData(true)
            : [];
        if (empty($gatePass['status'])) $gatePass = [];

        $customerDetails = [];
        if ($customer = $this->jobcardCustomer($record->id)) {
            foreach (CustomerDataFields::all() as $key => [$label, $type]) {
                $value = (string) $customer->getAttribute($key);
                if ($type === 'date') $value = $this->viewDate($value);
                if ($value !== '') $customerDetails[$label] = $value;
            }
        }

        return view('pages.jobcard_view', [
            'jobcard'         => $jobcard,
            'record'          => $record,
            'gatePass'        => $gatePass,
            'services'        => $this->jobcardServices($record->id),
            'voiceRows'       => $this->editServices($record),
            'customerDetails' => $customerDetails,
            'dmsDate'         => $this->viewDate($record->dmsDate),
            'canEdit'         => $this->lockReason($record) === null,
            'encryptedId'     => $encId,
        ]);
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

        // wahi calculation jo invoice me use hota hai (BuildsJobCardBill)
        $bill = $this->buildBill($id, $companyId);

        $userCompany = UserCompany::leftJoin('state', 'state.id', '=', 'usercompany.stateId')
            ->leftJoin('city', 'city.id', '=', 'usercompany.cityId')
            ->where('companyId', $companyId)
            ->select('usercompany.*', 'state.stateName', 'state.iso2', 'city.cityName')
            ->first();

        return view('pages.jobcard_print', [
            'jobcard'       => $jobcard,
            'userCompany'   => $userCompany,
            'services'      => $this->jobcardServices($id),
            'jcInvoiceNo'   => $bill['jobcard']->jcInvoiceNo,
            'sameState'     => $bill['sameState'],
            'labours'       => $bill['labour'],
            'parts'         => $bill['parts'],
            'summary'       => $bill['summary'],
            'vehicleImages' => $this->printImages($id),
        ]);
    }

    // gate pass ki vehicle images, print ke liye base64 me
    private function printImages(int $jobcardId): array
    {
        $gp = Gatepass::find(Jobcard::where('id', $jobcardId)->value('gatepassId'));
        if (!$gp) return [];

        $labels = [
            'frontImage' => 'Front', 'rearImage' => 'Rear', 'lhSideImage' => 'LH Side', 'rhSideImage' => 'RH Side',
            'odoMeterImage' => 'Odo Meter', 'bootSpaceImage' => 'Boot Space', 'chassisNoImage' => 'Chassis No',
            'motorNoImage' => 'Motor No', 'batteryNoImage' => 'Battery No', 'chargerNoImage' => 'Charger No',
            'registrationNoImage' => 'Registration No', 'kmReadingImage' => 'KM Reading',
        ];

        $images = [];
        foreach ($labels as $key => $label) {
            $path = $gp->$key ? public_path($gp->$key) : null;
            if (!$path || !File::isFile($path) || !preg_match('/\.(jpe?g|png|webp)$/i', $path)) continue;

            $images[] = [
                'label'  => $label,
                'base64' => 'data:' . File::mimeType($path) . ';base64,' . base64_encode(File::get($path)),
            ];
        }

        return $images;
    }

    public function getJobCardDetails($id)
    {
        $jobcard = Jobcard::find($id);

        return response()->json([
            'useraccountId' => $jobcard->useraccountId ?? null,
        ]);
    }
}