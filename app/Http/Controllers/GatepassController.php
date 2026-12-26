<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploader;
use App\Models\Colour;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Customervoice;
use App\Models\Employee;
use App\Models\Gatepass;
use App\Models\Gatepasscheckpoint;
use App\Models\Gatepassvoice;
use App\Models\ModelItem;
use App\Models\UserCompany;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class GatepassController extends Controller
{
    public function index()
    {
        $companyId = Session::get('companyId');
 
        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();
 
        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();
 
        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();
 
        return view('pages.gate_pass', compact('modelsList', 'variantList', 'colourList'));
    }

    public function add()
    {
        $companyId = Session::get('companyId');
 
        // Custom type ke liye model list (job card jaisa hi)
        $modelList = ModelItem::where('delete', 0)
                        ->where('companyId', $companyId)
                        ->get();

        $countries = Country::orderByRaw("name = 'India' DESC")
            ->orderBy('name', 'ASC')
            ->get();

        $usercompany = UserCompany::where('companyId', $companyId)
            ->first();

        $workshopManagerList = Employee::where('delete', 0)
                        ->where('companyId', $companyId)
                        ->where('roleId', 16)
                        ->get();

        $customerVoiceList = Customervoice::with('checkpoints')
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->where('status', 1)
            ->orderBy('customerVoice')
            ->get();

        $voiceCheckpoints = $this->voiceCheckpointMap($customerVoiceList);

        $gatePassNo = $this->generateGatePassNo($companyId);
 
        return view('pages.gate_pass_entry', compact('gatePassNo','modelList','countries','usercompany','workshopManagerList','customerVoiceList','voiceCheckpoints'));
    }

    public function getData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);
 
        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));
 
        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');
 
        // direct column map (LIKE match)
        $columnMap = [
            'gatePassNo'     => 'gp.gatePassNo',
            'customerName'   => 'gp.customerName',
            'mobileNo'       => 'gp.mobileNo',
            'chassisNo'      => 'gp.chassisNo',
            'batteryNo'      => 'gp.batteryNo',
            'motorNo'        => 'gp.motorNo',
            'chargerNo'      => 'gp.chargerNo',
            'registrationNo' => 'gp.registrationNo',
        ];
 
        // dropdown fields -> exact match (custom "Other" naam bhi COALESCE se cover hota hai)
        $exactMatchColumns = [
            'modelName'   => 'COALESCE(m.modelName, gp.customModelName)',
            'variantName' => 'COALESCE(v.variantName, gp.customVariantName)',
            'colourName'  => 'COALESCE(c.colourName, gp.customColourName)',
            'approvalStatus' => 'gp.approvalStatus',
        ];
 
        $base = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            ->leftJoin('gatepassestimate as ge', function ($join) {
                $join->on('ge.gatepassId', '=', 'gp.id')->where('ge.delete', 0);
            })
            ->leftJoin('company as acom', function ($join) {
                $join->on('acom.id', '=', 'gp.approvedBy')->where('gp.approvedType', 'Super Admin');
            })
            ->leftJoin('branch as abr', function ($join) {
                $join->on('abr.id', '=', 'gp.approvedBy')->whereIn('gp.approvedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as aemp', function ($join) {
                $join->on('aemp.id', '=', 'gp.approvedBy')->whereNotIn('gp.approvedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'gp.id',
                'ge.id as estimateId',
                'gp.gatePassNo',
                DB::raw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') as gatePassDate"),
                DB::raw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') as gatePassTime"),
                'gp.customerName',
                'gp.mobileNo',
                'gp.registrationNo',
                'gp.chassisNo',
                'gp.batteryNo',
                'gp.motorNo',
                'gp.chargerNo',
                'gp.gatePassStatus',
                'gp.approvalStatus',
                'gp.approvedType',
                DB::raw("COALESCE(acom.companyName, abr.branchName, aemp.name) as approvedByName"),
                DB::raw("DATE_FORMAT(gp.approvedTime, '%d-%m-%Y %h:%i %p') as approvedTime"),
                DB::raw("COALESCE(m.modelName,  gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName, gp.customColourName)  as colourName"),
            ])
            ->where('gp.companyId', $companyId)
            ->where('gp.companyyearId', $companyyearId)
            ->where('gp.gatePassStatus', 'In')
            ->where('gp.delete', 0);
 
        $total = (int) $base->count();
 
        // ---- global search (DataTable default) ----
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('gp.gatePassNo', 'like', "%{$search}%")
                  ->orWhere('gp.customerName', 'like', "%{$search}%")
                  ->orWhere('gp.mobileNo', 'like', "%{$search}%")
                  ->orWhere('gp.registrationNo', 'like', "%{$search}%")
                  ->orWhere('gp.chassisNo', 'like', "%{$search}%")
                  ->orWhere('gp.batteryNo', 'like', "%{$search}%")
                  ->orWhere('gp.motorNo', 'like', "%{$search}%")
                  ->orWhere('gp.chargerNo', 'like', "%{$search}%")
                  ->orWhereRaw("COALESCE(m.modelName, gp.customModelName) like ?", ["%{$search}%"])
                  ->orWhereRaw("COALESCE(v.variantName, gp.customVariantName) like ?", ["%{$search}%"])
                  ->orWhereRaw("COALESCE(c.colourName, gp.customColourName) like ?", ["%{$search}%"])
                  ->orWhereRaw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }
 
        // ---- dropdown/input field filter ----
        if ($searchField === 'gatePassDate' && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                $base->whereBetween('gp.gatePassDate', [$from, $to]);
            } catch (\Exception $e) {
                // invalid date, ignore
            }
        }
        elseif ($searchField === 'gatePassTime' && $searchValue !== '') {
            $base->whereRaw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif (isset($exactMatchColumns[$searchField]) && $searchValue !== '') {
            $base->whereRaw($exactMatchColumns[$searchField] . " = ?", [$searchValue]);
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $base->where($columnMap[$searchField], 'like', "%{$searchValue}%");
        }
 
        $filtered = (int) $base->count();
 
        $rows = $base->orderBy('gp.id', 'desc')->offset($start)->limit($length)->get();
 
        $data = $rows->map(function ($r) {
            try { $enc = Crypt::encryptString((string) $r->id); }
            catch (\Exception $e) { $enc = (string) $r->id; }
 
            return [
                'id'             => $r->id,
                'encrypted_id'   => $enc,
                'estimate_id'    => $r->estimateId ? Crypt::encryptString((string) $r->estimateId) : null,
                'modelName'      => $r->modelName,
                'variantName'    => $r->variantName,
                'colourName'     => $r->colourName,
                'registrationNo' => $r->registrationNo,
                'chassisNo'      => $r->chassisNo,
                'batteryNo'      => $r->batteryNo,
                'motorNo'        => $r->motorNo,
                'chargerNo'      => $r->chargerNo,
                'gatePassNo'     => $r->gatePassNo,
                'gatePassDate'   => $r->gatePassDate,
                'gatePassTime'   => $r->gatePassTime,
                'customerName'   => $r->customerName,
                'mobileNo'       => $r->mobileNo,
                'gatePassStatus' => $r->gatePassStatus ?: 'In',
                'approvalStatus' => (int) $r->approvalStatus,
                'approvedType'   => $r->approvedType,
                'approvedByName' => $r->approvedByName,
                'approvedTime'   => $r->approvedTime,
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
        // ── 1. Validation ────────────────────────────────────────────────────
        $rules = [
            'modelsId'  => ['nullable', 'regex:/^(\d+|other)$/'],
            'variantId' => ['nullable', 'regex:/^(\d+|other)$/'],
            'colourId'  => ['nullable', 'regex:/^(\d+|other)$/'],

            'customModelName'   => 'required_if:modelsId,other|nullable|string|max:100',
            'customVariantName' => 'required_if:variantId,other|nullable|string|max:100',
            'customColourName'  => 'required_if:colourId,other|nullable|string|max:100',
 
            'chassisNo' => 'nullable|string|max:100',
            'motorNo'   => 'nullable|string|max:100',
            'batteryNo' => 'nullable|string|max:100',
            'chargerNo' => 'nullable|string|max:100',
            'registrationNo' => 'nullable|string|max:50',
            'kms'            => 'nullable|integer|min:0',
 
            'gatePassDate' => 'required|string|max:20',
            'gatePassTime' => 'nullable|string|max:20',
 
            'receivedBy'      => 'nullable|string|max:100',
            'workshopManager' => 'nullable|string|max:100',
 
            'customerVoices'   => 'nullable|array',
            'customerVoices.*' => 'nullable|integer',
 
            // Checklist
            'checklist' => 'nullable|array',

            'checklist.frontTyrePressure' => 'nullable|in:Yes,No',
            'checklist.rearTyrePressure'  => 'nullable|in:Yes,No',
            'checklist.screwMissing'      => 'nullable|in:Yes,No',
            'checklist.charger'           => 'nullable|in:Yes,No',
            'checklist.manual'            => 'nullable|in:Yes,No',
            'checklist.lhMirror'          => 'nullable|in:Yes,No',
            'checklist.rhMirror'          => 'nullable|in:Yes,No',
            'checklist.rearNumberPlate'   => 'nullable|in:Yes,No',
            'checklist.key'               => 'nullable|in:Yes,No',
            'checklist.kitchen'           => 'nullable|in:Yes,No',
            'checklist.floorMate'         => 'nullable|in:Yes,No',
            'checklist.seatCover'         => 'nullable|in:Yes,No',
            'checklist.helmet'            => 'nullable|in:Yes,No',
            'checklist.bootSpaceClear'    => 'nullable|in:Yes,No',
            'checklist.frontNumberPlate'  => 'nullable|in:Yes,No',
 
            // Vehicle images — 6 boxes only
            'frontImage'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'rearImage'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'lhSideImage'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'rhSideImage'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'odoMeterImage'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'bootSpaceImage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',

            'chassisNoImage'      => 'required_with:chassisNo|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'motorNoImage'        => 'required_with:motorNo|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'batteryNoImage'      => 'required_with:batteryNo|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'chargerNoImage'      => 'required_with:chargerNo|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'registrationNoImage' => 'required_with:registrationNo|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'kmReadingImage'      => 'required_with:kms|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
 
        $rules = array_merge($rules, $this->appointmentRules(), $this->checkpointRules());

        $request->validate($rules, [
            'gatePassDate.required'  => 'Please select gate pass date.',
        ]);
 
        $companyId     = session('companyId');
        $companyyearId = session('companyyearId');
 
        // ── 2. Gate pass date/time ──────────────────────────────────────────
        $gatePassDate = now()->format('Y-m-d');
        try {
            $gatePassDate = Carbon::createFromFormat('d-m-Y', $request->gatePassDate)->format('Y-m-d');
        } catch (\Exception $e) {
            try {
                $gatePassDate = Carbon::parse($request->gatePassDate)->format('Y-m-d');
            } catch (\Exception $e2) {
                $gatePassDate = now()->format('Y-m-d');
            }
        }
 
        $gatePassTime = now()->format('H:i:s');
        if ($request->filled('gatePassTime')) {
            try {
                $gatePassTime = Carbon::createFromFormat('h:i A', $request->gatePassTime)->format('H:i:s');
            } catch (\Exception $e) {
                try {
                    $gatePassTime = Carbon::parse($request->gatePassTime)->format('H:i:s');
                } catch (\Exception $e2) {
                    $gatePassTime = now()->format('H:i:s');
                }
            }
        }
 
        // ── 3. Vehicle image upload ──────────────────────────────────────────
        $imageFields = [
            'frontImage', 'rearImage', 'lhSideImage', 'rhSideImage', 'odoMeterImage', 'bootSpaceImage',
            'chassisNoImage', 'motorNoImage', 'batteryNoImage', 'chargerNoImage', 'registrationNoImage', 'kmReadingImage',
        ];
 
        $imagePaths = [];
        $savedFiles = [];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $relativePath = ImageUploader::store($request->file($field), 'upload/gate_pass', $field);
                $imagePaths[$field] = $relativePath;
                $savedFiles[]       = public_path($relativePath);
            }
        }

        // ── Checklist data ─────────────────────────────────────────────────────
        $checklist = $request->input('checklist', []);

        $isOtherModel   = $request->modelsId  === 'other';
        $isOtherVariant = $request->variantId === 'other';
        $isOtherColour  = $request->colourId  === 'other';
 
        // ── 5. DB Transaction ─────────────────────────────────────────────────
        DB::beginTransaction();
 
        try {
            $gatepass = Gatepass::create(array_merge(
                [
                    'companyId'       => $companyId,
                    'companyyearId'   => $companyyearId,
                    'gatePassNo'      => $request->gatePassNo,
                    'gatePassDate'    => $gatePassDate,
                    'gatePassTime'    => $gatePassTime,
                    'customerName'    => $request->customerName ?: null,
                    'mobileNo'        => $request->mobileNo ?: null,
                    'address'         => $request->address ?: null,

                    'modelsId'          => $isOtherModel   ? 0 : ($request->modelsId  ?: 0),
                    'customModelName'   => $isOtherModel   ? trim($request->customModelName)   : null,

                    'variantId'         => $isOtherVariant ? 0 : ($request->variantId ?: 0),
                    'customVariantName' => $isOtherVariant ? trim($request->customVariantName) : null,

                    'colourId'          => $isOtherColour  ? 0 : ($request->colourId  ?: 0),
                    'customColourName'  => $isOtherColour  ? trim($request->customColourName)  : null,

                    'chassisNo'       => $request->chassisNo ?: null,
                    'batteryNo'       => $request->batteryNo ?: null,
                    'motorNo'         => $request->motorNo   ?: null,
                    'chargerNo'       => $request->chargerNo ?: null,
                    'registrationNo'  => $request->registrationNo ?: null,
                    'kms'             => $request->kms ?: null,
                    'receivedBy'      => $request->receivedBy ?: null,
                    'workshopManager' => $request->workshopManager ?: null,

                    // ─────────────────────────────
                    // Checklist directly in gatepass
                    // ─────────────────────────────
                    'frontTyrePressure' => $checklist['frontTyrePressure'] ?? 'Yes',
                    'rearTyrePressure' => $checklist['rearTyrePressure'] ?? 'Yes',
                    'screwMissing' =>  $checklist['screwMissing'] ?? 'Yes',
                    'charger' => $checklist['charger'] ?? 'Yes',
                    'manual' => $checklist['manual'] ?? 'Yes',
                    'lhMirror' =>  $checklist['lhMirror'] ?? 'Yes',
                    'rhMirror' => $checklist['rhMirror'] ?? 'Yes',
                    'rearNumberPlate' => $checklist['rearNumberPlate'] ?? 'Yes',
                    'key' => $checklist['key'] ?? 'Yes',
                    'kitchen' => $checklist['kitchen'] ?? 'Yes',
                    'floorMate' => $checklist['floorMate'] ?? 'Yes',
                    'seatCover' => $checklist['seatCover'] ?? 'Yes',
                    'helmet' => $checklist['helmet'] ?? 'Yes',
                    'bootSpaceClear' => $checklist['bootSpaceClear'] ?? 'Yes',
                    'frontNumberPlate' => $checklist['frontNumberPlate'] ?? 'Yes',

                    'createdBy'       => $companyId,
                    'createdType'     => 'Super Admin',
                ],
                $imagePaths,
                $this->appointmentFields($request)
            ));

 
            // 5b. Customer voice rows — selected from Customer Voice master
            $voiceIds = collect($request->customerVoices ?? [])
                ->filter()
                ->map(fn($v) => (int) $v)
                ->unique()
                ->values();

            if ($voiceIds->isNotEmpty()) {
                $masterVoices = Customervoice::with('checkpoints')
                    ->where('companyId', $companyId)
                    ->where('delete', 0)
                    ->whereIn('id', $voiceIds)
                    ->get()
                    ->keyBy('id');

                foreach ($voiceIds as $voiceId) {
                    $master = $masterVoices->get($voiceId);
                    if (!$master) continue;

                    Gatepassvoice::create([
                        'companyId'       => $companyId,
                        'gatepassId'      => $gatepass->id,
                        'customervoiceId' => $master->id,
                        'voiceText'       => $master->customerVoice,
                    ]);
                }

                // Check point type + images
                $this->saveVoiceCheckpoints($request, $gatepass, $masterVoices, $voiceIds, collect(), $savedFiles);
            }
            DB::commit();
 
            return response()->json([
                'status'  => true,
                'success' => 'Gate pass created successfully.',
                'id'      => $gatepass->id,
            ], 201);
 
        } catch (\Throwable $e) {
            DB::rollBack();
 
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

    private function checkpointRules(): array
    {
        return [
            'checkpointImages'       => 'nullable|array',
            'checkpointImages.*.*.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
            'keepImages'             => 'nullable|array',
        ];
    }

    // [voiceId => [ {key, type}, ... ]]
    private function voiceCheckpointMap($voices): array
    {
        $map = [];
        foreach ($voices as $voice) {
            $map[$voice->id] = $voice->checkpoints->map(fn($c) => [
                'key'  => md5(trim($c->checkPointType)),
                'type' => $c->checkPointType,
            ])->values()->all();
        }
        return $map;
    }

    // Har voice ke check point save karta hai, aur rakhi gayi purani images return karta hai
    private function saveVoiceCheckpoints(Request $request, Gatepass $gatepass, $masterVoices, $voiceIds, $savedRows, array &$newFiles): array
    {
        $kept = [];

        foreach ($voiceIds as $voiceId) {
            $master = $masterVoices->get($voiceId);
            if (!$master) continue;

            $items = [];

            // Is gate pass me pehle se saved
            foreach ($savedRows->where('customervoiceId', $voiceId) as $row) {
                $items[md5(trim($row->checkPointType))] = ['type' => $row->checkPointType, 'images' => $row->images ?? []];
            }

            // Master me jo naye hain
            foreach ($master->checkpoints as $cp) {
                $key = md5(trim($cp->checkPointType));
                if (!isset($items[$key])) $items[$key] = ['type' => $cp->checkPointType, 'images' => []];
            }

            foreach ($items as $key => $item) {
                // sirf wahi purani image jo DB me thi aur form se wapas aayi
                $images = array_values(array_intersect(
                    $item['images'],
                    (array) $request->input("keepImages.$voiceId.$key", [])
                ));
                $kept = array_merge($kept, $images);

                foreach ((array) $request->file("checkpointImages.$voiceId.$key", []) as $file) {
                    if (!$file->isValid()) continue;

                    $path       = ImageUploader::store($file, 'upload/gate_pass', 'checkpoint_' . uniqid());
                    $images[]   = $path;
                    $newFiles[] = public_path($path);
                }

                Gatepasscheckpoint::create([
                    'companyId'       => $gatepass->companyId,
                    'gatepassId'      => $gatepass->id,
                    'customervoiceId' => $voiceId,
                    'checkPointType'  => $item['type'],
                    'images'          => $images,
                ]);
            }
        }

        return $kept;
    }

    private array $checklistKeys = [
        'frontTyrePressure','rearTyrePressure','screwMissing','charger','manual','lhMirror','rhMirror',
        'rearNumberPlate','key','kitchen','floorMate','seatCover','helmet','bootSpaceClear','frontNumberPlate',
    ];

    private function validationRules(?Gatepass $gp = null): array
    {
        $img = 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240';

        // Edit me agar image pehle se saved hai to dobara required nahi
        $pair = fn($field, $imgCol) => (($gp && $gp->$imgCol) ? '' : "required_with:$field|") . $img;

        $rules = [
            'modelsId'  => ['nullable', 'regex:/^(\d+|other)$/'],
            'variantId' => ['nullable', 'regex:/^(\d+|other)$/'],
            'colourId'  => ['nullable', 'regex:/^(\d+|other)$/'],

            'customModelName'   => 'required_if:modelsId,other|nullable|string|max:100',
            'customVariantName' => 'required_if:variantId,other|nullable|string|max:100',
            'customColourName'  => 'required_if:colourId,other|nullable|string|max:100',

            'chassisNo' => 'nullable|string|max:100',
            'motorNo'   => 'nullable|string|max:100',
            'batteryNo' => 'nullable|string|max:100',
            'chargerNo' => 'nullable|string|max:100',
            'registrationNo' => 'nullable|string|max:50',
            'kms'            => 'nullable|integer|min:0',

            'gatePassDate' => 'required|string|max:20',
            'gatePassTime' => 'nullable|string|max:20',

            'receivedBy'      => 'nullable|string|max:100',
            'workshopManager' => 'nullable|string|max:100',

            'customerVoices'   => 'nullable|array',
            'customerVoices.*' => 'nullable|integer',

            'checklist' => 'nullable|array',

            'frontImage'     => $img,
            'rearImage'      => $img,
            'lhSideImage'    => $img,
            'rhSideImage'    => $img,
            'odoMeterImage'  => $img,
            'bootSpaceImage' => $img,

            'chassisNoImage'      => $pair('chassisNo', 'chassisNoImage'),
            'motorNoImage'        => $pair('motorNo', 'motorNoImage'),
            'batteryNoImage'      => $pair('batteryNo', 'batteryNoImage'),
            'chargerNoImage'      => $pair('chargerNo', 'chargerNoImage'),
            'registrationNoImage' => $pair('registrationNo', 'registrationNoImage'),
            'kmReadingImage'      => $pair('kms', 'kmReadingImage'),
        ];

        foreach ($this->checklistKeys as $k) {
            $rules["checklist.$k"] = 'nullable|in:Yes,No';
        }

        return $rules;
    }

    public function edit($id)
    {
        try {
            $gpId = Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $companyId = Session::get('companyId');

        $gatepass = Gatepass::where('id', $gpId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$gatepass) abort(404);

        // Sirf In + Pending hone par hi edit allowed
        if ($gatepass->gatePassStatus !== 'In' || (int) $gatepass->approvalStatus !== 0) {
            return redirect()->route('gate-pass');
        }

        $modelList = ModelItem::where('delete', 0)->where('companyId', $companyId)->get();
        $countries = Country::orderByRaw("name = 'India' DESC")->orderBy('name', 'ASC')->get();
        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $workshopManagerList = Employee::where('delete', 0)
            ->where('companyId', $companyId)->where('roleId', 16)->get();

        $savedVoiceIds = Gatepassvoice::where('gatepassId', $gatepass->id)
            ->where('delete', 0)->pluck('customervoiceId');

        // Active voices + is gate pass me pehle se saved voices (inactive ho to bhi)
        $customerVoiceList = Customervoice::with('checkpoints')
            ->where('companyId', $companyId)
            ->where(function ($q) use ($savedVoiceIds) {
                $q->where(function ($a) {
                    $a->where('delete', 0)->where('status', 1);
                })->orWhereIn('id', $savedVoiceIds);
            })
            ->orderBy('customerVoice')->get();

        $voiceCheckpoints = $this->voiceCheckpointMap($customerVoiceList);

        // Saved check points + images
        $savedCheckpoints = [];
        foreach (Gatepasscheckpoint::where('gatepassId', $gatepass->id)->orderBy('id')->get() as $row) {
            $savedCheckpoints[$row->customervoiceId][] = [
                'key'    => md5(trim($row->checkPointType)),
                'type'   => $row->checkPointType,
                'images' => collect($row->images ?? [])
                                ->map(fn($p) => ['path' => $p, 'url' => asset($p)])->values(),
            ];
        }

        $gatePassNo = $gatepass->gatePassNo;

        $gpDate = $gatepass->gatePassDate ? Carbon::parse($gatepass->gatePassDate)->format('d-m-Y') : '';
        $gpTime = $gatepass->gatePassTime ? Carbon::parse($gatepass->gatePassTime)->format('h:i A') : '';

        // Existing images (sirf jo saved hain)
        $imageFields = [
            'frontImage','rearImage','lhSideImage','rhSideImage','odoMeterImage','bootSpaceImage',
            'chassisNoImage','motorNoImage','batteryNoImage','chargerNoImage','registrationNoImage','kmReadingImage',
        ];
        $images = [];
        foreach ($imageFields as $f) {
            if (!empty($gatepass->$f)) $images[$f] = asset($gatepass->$f);
        }

        $checklist = [];
        foreach ($this->checklistKeys as $k) {
            $checklist[$k] = $gatepass->$k ?: 'Yes';
        }

        $preset = [
            'modelsId'          => $gatepass->customModelName   ? 'other' : ($gatepass->modelsId  ?: ''),
            'variantId'         => $gatepass->customVariantName ? 'other' : ($gatepass->variantId ?: ''),
            'colourId'          => $gatepass->customColourName  ? 'other' : ($gatepass->colourId  ?: ''),
            'customModelName'   => $gatepass->customModelName,
            'customVariantName' => $gatepass->customVariantName,
            'customColourName'  => $gatepass->customColourName,
            'images'            => $images,
            'checklist'         => $checklist,
            'voiceIds'          => $savedVoiceIds->values(),
            'checkpoints'       => $savedCheckpoints,
        ];

        $encId = $id;

        return view('pages.gate_pass_entry', compact(
            'gatePassNo','modelList','countries','usercompany','workshopManagerList',
            'customerVoiceList','voiceCheckpoints','gatepass','gpDate','gpTime','preset','encId'
        ));
    }

    public function update(Request $request, $id)
    {
        try {
            $gpId = Crypt::decryptString($id);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid gate pass.'], 404);
        }

        $companyId = session('companyId');

        $gatepass = Gatepass::where('id', $gpId)
            ->where('companyId', $companyId)
            ->where('gatePassStatus', 'In')
            ->where('delete', 0)
            ->first();

        if (!$gatepass) {
            return response()->json(['status' => false, 'message' => 'Gate pass not found.'], 404);
        }

        if ((int) $gatepass->approvalStatus !== 0) {
            return response()->json(['status' => false, 'message' => 'Only pending gate pass can be edited.'], 422);
        }

        $request->validate(array_merge($this->validationRules($gatepass), $this->appointmentRules(), $this->checkpointRules()), [
            'gatePassDate.required' => 'Please select gate pass date.',
        ]);

        // Date / Time
        try {
            $gatePassDate = Carbon::createFromFormat('d-m-Y', $request->gatePassDate)->format('Y-m-d');
        } catch (\Exception $e) {
            try { $gatePassDate = Carbon::parse($request->gatePassDate)->format('Y-m-d'); }
            catch (\Exception $e2) { $gatePassDate = $gatepass->gatePassDate; }
        }

        $gatePassTime = $gatepass->gatePassTime;
        if ($request->filled('gatePassTime')) {
            try {
                $gatePassTime = Carbon::createFromFormat('h:i A', $request->gatePassTime)->format('H:i:s');
            } catch (\Exception $e) {
                try { $gatePassTime = Carbon::parse($request->gatePassTime)->format('H:i:s'); }
                catch (\Exception $e2) {}
            }
        }

        // Naye images upload (purani files commit ke baad delete hongi)
        $imageFields = [
            'frontImage','rearImage','lhSideImage','rhSideImage','odoMeterImage','bootSpaceImage',
            'chassisNoImage','motorNoImage','batteryNoImage','chargerNoImage','registrationNoImage','kmReadingImage',
        ];

        $newPaths = [];
        $newFiles = [];
        $oldFiles = [];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $rel = ImageUploader::store($request->file($field), 'upload/gate_pass', $field);
                $newPaths[$field] = $rel;
                $newFiles[]       = public_path($rel);
                if (!empty($gatepass->$field)) $oldFiles[] = public_path($gatepass->$field);
            }
        }

        $checklist = $request->input('checklist', []);
        $checklistData = [];
        foreach ($this->checklistKeys as $k) {
            $checklistData[$k] = $checklist[$k] ?? 'Yes';
        }

        $isOtherModel   = $request->modelsId  === 'other';
        $isOtherVariant = $request->variantId === 'other';
        $isOtherColour  = $request->colourId  === 'other';

        DB::beginTransaction();

        try {
            // Row lock + dobara check (approval beech me na ho gaya ho)
            $gatepass = Gatepass::where('id', $gatepass->id)->lockForUpdate()->first();
            if ((int) $gatepass->approvalStatus !== 0 || $gatepass->gatePassStatus !== 'In') {
                DB::rollBack();
                foreach ($newFiles as $p) { if (File::exists($p)) File::delete($p); }
                return response()->json(['status' => false, 'message' => 'Only pending gate pass can be edited.'], 422);
            }

            $gatepass->update(array_merge([
                'gatePassDate' => $gatePassDate,
                'gatePassTime' => $gatePassTime,
                'customerName' => $request->customerName ?: null,
                'mobileNo'     => $request->mobileNo ?: null,
                'address'      => $request->address ?: null,

                'modelsId'          => $isOtherModel   ? 0 : ($request->modelsId  ?: 0),
                'customModelName'   => $isOtherModel   ? trim($request->customModelName)   : null,
                'variantId'         => $isOtherVariant ? 0 : ($request->variantId ?: 0),
                'customVariantName' => $isOtherVariant ? trim($request->customVariantName) : null,
                'colourId'          => $isOtherColour  ? 0 : ($request->colourId  ?: 0),
                'customColourName'  => $isOtherColour  ? trim($request->customColourName)  : null,

                'chassisNo'      => $request->chassisNo ?: null,
                'batteryNo'      => $request->batteryNo ?: null,
                'motorNo'        => $request->motorNo ?: null,
                'chargerNo'      => $request->chargerNo ?: null,
                'registrationNo' => $request->registrationNo ?: null,
                'kms'            => $request->kms ?: null,
                'workshopManager'=> $request->workshopManager ?: null,
            ], $checklistData, $newPaths, $this->appointmentFields($request)));

            // Purane check points (images) delete karne se pehle yaad rakho
            $savedRows     = Gatepasscheckpoint::where('gatepassId', $gatepass->id)->get();
            $savedVoiceIds = Gatepassvoice::where('gatepassId', $gatepass->id)->pluck('customervoiceId');

            // Customer voices: purani hata ke nayi bana do (Out abhi hua nahi, to outStatus nahi hai)
            Gatepassvoice::where('gatepassId', $gatepass->id)->delete();

            $voiceIds = collect($request->customerVoices ?? [])
                ->filter()->map(fn($v) => (int) $v)->unique()->values();

            Gatepasscheckpoint::where('gatepassId', $gatepass->id)->delete();
            $keptImages = [];

            if ($voiceIds->isNotEmpty()) {
                $masterVoices = Customervoice::with('checkpoints')
                    ->where('companyId', $companyId)
                    ->where(function ($q) use ($savedVoiceIds) {
                        $q->where('delete', 0)->orWhereIn('id', $savedVoiceIds);
                    })
                    ->whereIn('id', $voiceIds)->get()->keyBy('id');

                foreach ($voiceIds as $voiceId) {
                    $master = $masterVoices->get($voiceId);
                    if (!$master) continue;

                    Gatepassvoice::create([
                        'companyId'       => $companyId,
                        'gatepassId'      => $gatepass->id,
                        'customervoiceId' => $master->id,
                        'voiceText'       => $master->customerVoice,
                    ]);
                }

                $keptImages = $this->saveVoiceCheckpoints($request, $gatepass, $masterVoices, $voiceIds, $savedRows, $newFiles);
            }

            // Jo purani images hata di gayi, unki files commit ke baad delete hongi
            $allOld = $savedRows->flatMap(fn($r) => $r->images ?? [])->all();
            foreach (array_diff($allOld, $keptImages) as $path) {
                $oldFiles[] = public_path($path);
            }

            DB::commit();

            foreach ($oldFiles as $p) { if (File::exists($p)) File::delete($p); }

            return response()->json([
                'status'  => true,
                'success' => 'Gate pass updated successfully.',
                'id'      => $gatepass->id,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            foreach ($newFiles as $p) { if (File::exists($p)) File::delete($p); }

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function appointmentList()
    {
        $companyId = Session::get('companyId');

        $rows = DB::table('appointment as ap')
            ->join('lead as l', 'ap.leadId', '=', 'l.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->where('ap.companyId', $companyId)
            ->where('ap.delete', 0)
            ->orderBy('ap.id', 'desc')
            ->select(
                'ap.id as appointmentId',
                'ap.registrationNo',
                DB::raw("DATE_FORMAT(ap.visitDate, '%d-%m-%Y') as visitDate"),
                'ua.accountName',
                'ua.mobileNo',
                'ua.address1',
                'ct.cityName',
                'l.modelsId',
                'l.variantId',
                'l.colourId',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                'pd.chargerNo'
            )
            ->get()
            ->unique('appointmentId')
            ->values();

        return response()->json(['data' => $rows]);
    }

    private function appointmentRules(): array
    {
        $companyId = Session::get('companyId');

        return [
            'type' => 'required|in:Appointment,Custom',
            'appointmentId' => [
                'required_if:type,Appointment',
                'nullable',
                'integer',
                Rule::exists('appointment', 'id')->where(function ($q) use ($companyId) {
                    $q->where('companyId', $companyId)->where('delete', 0);
                }),
            ],
        ];
    }

    private function appointmentFields(Request $request): array
    {
        if ($request->type !== 'Appointment') {
            return ['type' => 'Custom', 'appointmentId' => 0, 'leadId' => 0];
        }

        // leadId browser se nahi, database se lenge
        $leadId = DB::table('appointment')
            ->where('id', $request->appointmentId)
            ->where('companyId', Session::get('companyId'))
            ->value('leadId');

        return [
            'type'          => 'Appointment',
            'appointmentId' => (int) $request->appointmentId,
            'leadId'        => (int) $leadId,
        ];
    }

    public function show(Request $request, $id)
    {
        $companyId = Session::get('companyId');

        try {
            $decryptedId = Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(404);
        }

        $gatepass = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            ->where('gp.id', $decryptedId)
            ->where('gp.companyId', $companyId)
            ->where('gp.delete', 0)
            ->select(
                'gp.*',
                DB::raw("COALESCE(m.modelName,  gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName, gp.customColourName)  as colourName"),
                DB::raw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') as gatePassDateFmt"),
                DB::raw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') as gatePassTimeFmt"),
                DB::raw("DATE_FORMAT(gp.gatePassOutDate, '%d-%m-%Y') as gatePassOutDateFmt"),
                DB::raw("TIME_FORMAT(gp.gatePassOutTime, '%h:%i %p') as gatePassOutTimeFmt")
            )
            ->first();

        if (!$gatepass) abort(404);

        // Workshop manager ka naam (gatepass me id save hoti hai)
        $manager = Employee::find($gatepass->workshopManager);
        $gatepass->workshopManagerName = $manager->name ?? $gatepass->workshopManager;

        // Customer voices
        $voices = Gatepassvoice::where('gatepassId', $decryptedId)->get();

        $voiceCheckpoints = Gatepasscheckpoint::where('gatepassId', $decryptedId)
            ->orderBy('id')->get()->groupBy('customervoiceId');

        $encId = $id;
        return view('pages.gate_pass_details', compact('gatepass', 'voices', 'voiceCheckpoints', 'encId'));
    }

    private array $allowedImageFields = [
        'frontImage','rearImage','lhSideImage','rhSideImage','odoMeterImage','bootSpaceImage',
        'chassisNoImage','motorNoImage','batteryNoImage','chargerNoImage','registrationNoImage','kmReadingImage',
    ];

    public function uploadImage(Request $request)
    {
        $request->validate([
            'id'    => 'required|string',
            'field' => ['required', 'in:' . implode(',', $this->allowedImageFields)],
            'file'  => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
        ]);

        $companyId = Session::get('companyId');

        try {
            $gatepassId = Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Invalid gate pass.'], 404);
        }

        $gp = DB::table('gatepass')
            ->where('id', $gatepassId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$gp) {
            return response()->json(['status' => false, 'message' => 'Gate pass not found.'], 404);
        }

        // Sirf pending (khali) slot me upload allow
        $field = $request->field;
        if (!empty($gp->$field)) {
            return response()->json(['status' => false, 'message' => 'Image already uploaded.'], 422);
        }

        $file = $request->file('file');

        if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
            // PDF ko seedha save karo (image helper PDF ke liye nahi hota)
            $dir = public_path('upload/gate_pass');
            if (!File::exists($dir)) File::makeDirectory($dir, 0755, true);

            $name = $field . '_' . time() . '_' . uniqid() . '.pdf';
            $file->move($dir, $name);
            $relativePath = 'upload/gate_pass/' . $name;
        } else {
            $relativePath = ImageUploader::store($file, 'upload/gate_pass', $field);
        }

        DB::table('gatepass')->where('id', $gatepassId)->update([$field => $relativePath]);

        return response()->json([
            'status'  => true,
            'success' => 'File uploaded successfully.',
            'path'    => asset($relativePath),
        ]);
    }

    public function downloadImage(Request $request)
    {
        $request->validate([
            'id'    => 'required|string',
            'field' => ['required', 'in:' . implode(',', $this->allowedImageFields)],
        ]);

        try {
            $gatepassId = Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            abort(404);
        }

        $gp = DB::table('gatepass')
            ->where('id', $gatepassId)
            ->where('companyId', Session::get('companyId'))
            ->where('delete', 0)
            ->first();

        $field = $request->field;
        if (!$gp || empty($gp->$field)) abort(404);

        $absolute = public_path($gp->$field);
        if (!File::exists($absolute)) abort(404);

        $ext = pathinfo($absolute, PATHINFO_EXTENSION);

        // "/" aur "\" jaise characters ko "-" se badal do
        $safeNo   = preg_replace('/[^A-Za-z0-9._-]+/', '-', $gp->gatePassNo);
        $fileName = trim($safeNo, '-') . '_' . $field . '.' . $ext;

        return response()->download($absolute, $fileName);
    }

    public function gatePassOut()
    {
        $companyId = Session::get('companyId');
 
        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();
 
        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();
 
        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();
 
        return view('pages.gate_pass_out', compact('modelsList', 'variantList', 'colourList'));
    }

    // Sirf wahi gate pass jo Out ho sakta hai: In + Approved + Job Card Invoice bana hua
    private function readyForOutQuery($companyId)
    {
        return Gatepass::where('gatepass.companyId', $companyId)
            ->where('gatepass.gatePassStatus', 'In')
            ->where('gatepass.approvalStatus', 1)
            ->where('gatepass.delete', 0)
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('jobcard')
                ->whereColumn('jobcard.gatepassId', 'gatepass.id')
                ->whereColumn('jobcard.companyId', 'gatepass.companyId')
                ->where('jobcard.delete', 0)
                ->whereNotNull('jobcard.jcInvoiceNo');
            });
    }

    public function outAdd()
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');

        $gatePassList = $this->readyForOutQuery($companyId)
            ->where('gatepass.companyyearId', $companyyearId)
            ->orderBy('gatepass.id', 'desc')
            ->get(['gatepass.id', 'gatepass.gatePassNo']);

        $currentDate = now()->format('d-m-Y');
        $currentTime = now()->format('h:i A');

        return view('pages.gate_pass_out_entry', compact('gatePassList', 'currentDate', 'currentTime'));
    }

    public function getOutData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        // LIKE match columns
        $columnMap = [
            'gatePassNo'              => 'gp.gatePassNo',
            'customerName'            => 'gp.customerName',
            'mobileNo'                => 'gp.mobileNo',
            'outName'                 => 'gp.outName',
            'outMobileNo'             => 'gp.outMobileNo',
            'chassisNo'               => 'gp.chassisNo',
            'batteryNo'               => 'gp.batteryNo',
            'motorNo'                 => 'gp.motorNo',
            'chargerNo'               => 'gp.chargerNo',
            'registrationNo'          => 'gp.registrationNo',
            'serviceTechnicianRemark' => 'gp.serviceTechnicianRemark',
            'workshopManagerRemark'   => 'gp.workshopManagerRemark',
        ];

        // Exact match columns (dropdown)
        $exactMatchColumns = [
            'modelName'        => 'COALESCE(m.modelName, gp.customModelName)',
            'variantName'      => 'COALESCE(v.variantName, gp.customVariantName)',
            'colourName'       => 'COALESCE(c.colourName, gp.customColourName)',
            'invoiceGenerated' => 'gp.invoiceGenerated',
            'paymentReceived'  => 'gp.paymentReceived',
            'customerRating'   => 'gp.customerRating',
        ];

        $base = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            ->select([
                'gp.id',
                'gp.gatePassNo',
                DB::raw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') as gatePassDate"),
                DB::raw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') as gatePassTime"),
                DB::raw("DATE_FORMAT(gp.gatePassOutDate, '%d-%m-%Y') as gatePassOutDate"),
                DB::raw("TIME_FORMAT(gp.gatePassOutTime, '%h:%i %p') as gatePassOutTime"),
                'gp.customerName',
                'gp.mobileNo',
                'gp.outName',
                'gp.outMobileNo',
                'gp.registrationNo',
                'gp.chassisNo',
                'gp.batteryNo',
                'gp.motorNo',
                'gp.chargerNo',
                'gp.invoiceGenerated',
                'gp.paymentReceived',
                'gp.serviceTechnicianRemark',
                'gp.workshopManagerRemark',
                'gp.customerRating',
                'gp.gatePassStatus',
                DB::raw("COALESCE(m.modelName,  gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName, gp.customColourName)  as colourName"),
            ])
            ->where('gp.companyId', $companyId)
            ->where('gp.companyyearId', $companyyearId)
            ->where('gp.gatePassStatus', 'Out')
            ->where('gp.delete', 0);

        $total = (int) $base->count();

        // ---- global search ----
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('gp.gatePassNo', 'like', "%{$search}%")
                ->orWhere('gp.customerName', 'like', "%{$search}%")
                ->orWhere('gp.mobileNo', 'like', "%{$search}%")
                ->orWhere('gp.outName', 'like', "%{$search}%")
                ->orWhere('gp.outMobileNo', 'like', "%{$search}%")
                ->orWhere('gp.registrationNo', 'like', "%{$search}%")
                ->orWhere('gp.chassisNo', 'like', "%{$search}%")
                ->orWhere('gp.batteryNo', 'like', "%{$search}%")
                ->orWhere('gp.motorNo', 'like', "%{$search}%")
                ->orWhere('gp.chargerNo', 'like', "%{$search}%")
                ->orWhere('gp.serviceTechnicianRemark', 'like', "%{$search}%")
                ->orWhere('gp.workshopManagerRemark', 'like', "%{$search}%")
                ->orWhereRaw("COALESCE(m.modelName, gp.customModelName) like ?", ["%{$search}%"])
                ->orWhereRaw("COALESCE(v.variantName, gp.customVariantName) like ?", ["%{$search}%"])
                ->orWhereRaw("COALESCE(c.colourName, gp.customColourName) like ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(gp.gatePassOutDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // ---- field filter ----
        $dateColumns = [
            'gatePassDate'    => 'gp.gatePassDate',     // In date
            'gatePassOutDate' => 'gp.gatePassOutDate',  // Out date
        ];
        $timeColumns = [
            'gatePassTime'    => 'gp.gatePassTime',     // In time
            'gatePassOutTime' => 'gp.gatePassOutTime',  // Out time
        ];

        if (isset($dateColumns[$searchField])) {
            if ($dateFrom && $dateTo) {
                try {
                    $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                    $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                    $base->whereBetween($dateColumns[$searchField], [$from, $to]);
                } catch (\Exception $e) {
                    // invalid date, ignore
                }
            }
        }
        elseif (isset($timeColumns[$searchField]) && $searchValue !== '') {
            $base->whereRaw("TIME_FORMAT(" . $timeColumns[$searchField] . ", '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif (isset($exactMatchColumns[$searchField]) && $searchValue !== '') {
            $base->whereRaw($exactMatchColumns[$searchField] . " = ?", [$searchValue]);
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $base->where($columnMap[$searchField], 'like', "%{$searchValue}%");
        }

        $filtered = (int) $base->count();

        $rows = $base
            ->orderBy('gp.gatePassOutDate', 'desc')
            ->orderBy('gp.gatePassOutTime', 'desc')
            ->orderBy('gp.id', 'desc')
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $rows->map(function ($r) {
            try { $enc = Crypt::encryptString((string) $r->id); }
            catch (\Exception $e) { $enc = (string) $r->id; }

            return [
                'id'                      => $r->id,
                'encrypted_id'            => $enc,
                'gatePassNo'              => $r->gatePassNo,
                'gatePassDate'            => $r->gatePassDate,
                'gatePassTime'            => $r->gatePassTime,
                'gatePassOutDate'         => $r->gatePassOutDate,
                'gatePassOutTime'         => $r->gatePassOutTime,
                'customerName'            => $r->customerName,
                'mobileNo'                => $r->mobileNo,
                'outName'                 => $r->outName,
                'outMobileNo'             => $r->outMobileNo,
                'modelName'               => $r->modelName,
                'variantName'             => $r->variantName,
                'colourName'              => $r->colourName,
                'registrationNo'          => $r->registrationNo,
                'chassisNo'               => $r->chassisNo,
                'batteryNo'               => $r->batteryNo,
                'motorNo'                 => $r->motorNo,
                'chargerNo'               => $r->chargerNo,
                'invoiceGenerated'        => $r->invoiceGenerated,
                'paymentReceived'         => $r->paymentReceived,
                'serviceTechnicianRemark' => $r->serviceTechnicianRemark,
                'workshopManagerRemark'   => $r->workshopManagerRemark,
                'customerRating'          => $r->customerRating,
                'gatePassStatus'          => $r->gatePassStatus ?: 'Out',
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function outVoices(Request $request)
    {
        $companyId = Session::get('companyId');

        $gp = $this->readyForOutQuery($companyId)
            ->where('gatepass.id', $request->gatepassId)
            ->first();

        if (!$gp) {
            return response()->json(['status' => false, 'message' => 'Gate pass not found.'], 404);
        }

        $voices = Gatepassvoice::where('gatepassId', $gp->id)
            ->where('delete', 0)
            ->get(['id', 'voiceText']);

        return response()->json([
            'status'       => true,
            'customerName' => $gp->customerName,
            'mobileNo'     => $gp->mobileNo,
            'voices'       => $voices,
        ]);
    }

    public function outStore(Request $request)
    {
        $request->validate([
            'gatepassId'              => 'required|integer',
            'gatePassOutDate'         => 'required|string|max:20',
            'gatePassOutTime'         => 'required|string|max:20',
            'outName'                 => 'required|string|max:100',
            'outMobileNo'             => 'required|digits:10',
            'invoiceGenerated'        => 'required|in:Yes,No',
            'paymentReceived'         => 'required|in:Yes,No',
            'serviceTechnicianRemark' => 'nullable|string|max:2000',
            'workshopManagerRemark'   => 'nullable|string|max:2000',
            'customerRating'          => 'nullable|numeric|min:0|max:5',
            'voiceStatus'             => 'nullable|array',
            'voiceStatus.*'           => 'nullable|in:Yes,No',
        ], [
            'gatepassId.required'      => 'Please select gate pass no.',
            'gatePassOutDate.required' => 'Please select date.',
            'gatePassOutTime.required' => 'Please select time.',
            'outName.required'     => 'Please enter name.',
            'outMobileNo.required' => 'Please enter mobile no.',
            'outMobileNo.digits'   => 'Mobile no must be exactly 10 digits.',
        ]);

        $companyId = session('companyId');

        // Date / Time parse
        try {
            $outDate = Carbon::createFromFormat('d-m-Y', $request->gatePassOutDate)->format('Y-m-d');
        } catch (\Exception $e) {
            try { $outDate = Carbon::parse($request->gatePassOutDate)->format('Y-m-d'); }
            catch (\Exception $e2) { $outDate = now()->format('Y-m-d'); }
        }

        try {
            $outTime = Carbon::createFromFormat('h:i A', $request->gatePassOutTime)->format('H:i:s');
        } catch (\Exception $e) {
            try { $outTime = Carbon::parse($request->gatePassOutTime)->format('H:i:s'); }
            catch (\Exception $e2) { $outTime = now()->format('H:i:s'); }
        }

        DB::beginTransaction();

        try {
            // Row lock: double submit se bachne ke liye
            $gatepass = $this->readyForOutQuery($companyId)
                ->where('gatepass.id', $request->gatepassId)
                ->lockForUpdate()
                ->first();

            if (!$gatepass) {
                DB::rollBack();
                return response()->json([
                    'status'  => false,
                    'message' => 'This gate pass is not available (already Out or not found).',
                ], 422);
            }

            // Gate pass ki row me hi Out ka data + status Out
            $gatepass->update([
                'gatePassOutDate'         => $outDate,
                'gatePassOutTime'         => $outTime,
                'outName'                 => trim($request->outName),
                'outMobileNo'             => $request->outMobileNo,
                'invoiceGenerated'        => $request->invoiceGenerated,
                'paymentReceived'         => $request->paymentReceived,
                'serviceTechnicianRemark' => $request->serviceTechnicianRemark ?: null,
                'workshopManagerRemark'   => $request->workshopManagerRemark ?: null,
                'customerRating'          => $request->filled('customerRating') ? $request->customerRating : null,
                'gatePassStatus'          => 'Out',
            ]);

            // Customer voice Yes/No: sirf isi gate pass ki voices
            $voices   = Gatepassvoice::where('gatepassId', $gatepass->id)->where('delete', 0)->get();
            $statuses = $request->input('voiceStatus', []);

            foreach ($voices as $v) {
                $v->update([
                    'outStatus' => ($statuses[$v->id] ?? 'Yes') === 'No' ? 'No' : 'Yes',
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'success' => 'Gate pass out created successfully.',
                'id'      => $gatepass->id,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function approvalIndex()
    {
        $companyId = Session::get('companyId');

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('modelName')->get();

        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();

        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();

        return view('pages.gate_pass_approval', compact('modelsList', 'variantList', 'colourList'));
    }

    public function approvalData(Request $request)
    {
        $companyId     = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $draw       = (int) $request->input('draw', 1);
        $start      = max(0, (int) $request->input('start', 0));
        $length     = max(1, (int) $request->input('length', 10));
        $search     = trim($request->input('search.value', ''));
        $filterType = trim($request->input('filterType', 'Pending'));

        $searchField = $request->input('searchField', '');
        $searchValue = trim($request->input('searchValue', ''));
        $dateFrom    = $request->input('dateFrom', '');
        $dateTo      = $request->input('dateTo', '');

        $columnMap = [
            'gatePassNo'     => 'gp.gatePassNo',
            'customerName'   => 'gp.customerName',
            'mobileNo'       => 'gp.mobileNo',
            'chassisNo'      => 'gp.chassisNo',
            'batteryNo'      => 'gp.batteryNo',
            'motorNo'        => 'gp.motorNo',
            'chargerNo'      => 'gp.chargerNo',
            'registrationNo' => 'gp.registrationNo',
        ];

        $exactMatchColumns = [
            'modelName'   => 'COALESCE(m.modelName, gp.customModelName)',
            'variantName' => 'COALESCE(v.variantName, gp.customVariantName)',
            'colourName'  => 'COALESCE(c.colourName, gp.customColourName)',
        ];

        $base = DB::table('gatepass as gp')
            ->leftJoin('models as m',  'm.id', '=', 'gp.modelsId')
            ->leftJoin('variant as v', 'v.id', '=', 'gp.variantId')
            ->leftJoin('colour as c',  'c.id', '=', 'gp.colourId')
            // created by
            ->leftJoin('company as com', function ($join) {
                $join->on('com.id', '=', 'gp.createdBy')->where('gp.createdType', 'Super Admin');
            })
            ->leftJoin('branch as br', function ($join) {
                $join->on('br.id', '=', 'gp.createdBy')->whereIn('gp.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as emp', function ($join) {
                $join->on('emp.id', '=', 'gp.createdBy')->whereNotIn('gp.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            // approved by
            ->leftJoin('company as acom', function ($join) {
                $join->on('acom.id', '=', 'gp.approvedBy')->where('gp.approvedType', 'Super Admin');
            })
            ->leftJoin('branch as abr', function ($join) {
                $join->on('abr.id', '=', 'gp.approvedBy')->whereIn('gp.approvedType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as aemp', function ($join) {
                $join->on('aemp.id', '=', 'gp.approvedBy')->whereNotIn('gp.approvedType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->select([
                'gp.id',
                'gp.gatePassNo',
                'gp.gatePassStatus',
                'gp.approvalStatus',
                'gp.customerName',
                'gp.mobileNo',
                'gp.chassisNo',
                'gp.batteryNo',
                'gp.motorNo',
                'gp.chargerNo',
                'gp.registrationNo',
                'gp.createdType',
                'gp.approvedType',
                DB::raw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') as gatePassDate"),
                DB::raw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') as gatePassTime"),
                DB::raw("COALESCE(m.modelName,  gp.customModelName)   as modelName"),
                DB::raw("COALESCE(v.variantName, gp.customVariantName) as variantName"),
                DB::raw("COALESCE(c.colourName, gp.customColourName)  as colourName"),
                DB::raw("COALESCE(com.companyName, br.branchName, emp.name) as createdByName"),
                DB::raw("DATE_FORMAT(gp.created, '%d-%m-%Y %h:%i %p') as created"),
                DB::raw("COALESCE(acom.companyName, abr.branchName, aemp.name) as approvedByName"),
                DB::raw("DATE_FORMAT(gp.approvedTime, '%d-%m-%Y %h:%i %p') as approvedTime"),
            ])
            ->where('gp.companyId', $companyId)
            ->where('gp.companyyearId', $companyyearId)
            ->where('gp.delete', 0);

        // TAB FILTER
        if ($filterType === 'Approved') {
            $base->where('gp.approvalStatus', 1);
        } elseif ($filterType === 'Rejected') {
            $base->where('gp.approvalStatus', 2);
        } else {
            $base->where('gp.approvalStatus', 0);
        }

        $total = (int) $base->count();

        // global search
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('gp.gatePassNo', 'like', "%{$search}%")
                ->orWhere('gp.customerName', 'like', "%{$search}%")
                ->orWhere('gp.mobileNo', 'like', "%{$search}%")
                ->orWhere('gp.chassisNo', 'like', "%{$search}%")
                ->orWhere('gp.batteryNo', 'like', "%{$search}%")
                ->orWhere('gp.motorNo', 'like', "%{$search}%")
                ->orWhere('gp.chargerNo', 'like', "%{$search}%")
                ->orWhere('gp.registrationNo', 'like', "%{$search}%")
                ->orWhereRaw("COALESCE(m.modelName, gp.customModelName) like ?", ["%{$search}%"])
                ->orWhereRaw("COALESCE(v.variantName, gp.customVariantName) like ?", ["%{$search}%"])
                ->orWhereRaw("COALESCE(c.colourName, gp.customColourName) like ?", ["%{$search}%"])
                ->orWhereRaw("DATE_FORMAT(gp.gatePassDate, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
            });
        }

        // entry date range (gate pass date)
        $entryFrom = $request->input('entryFrom', '');
        $entryTo   = $request->input('entryTo', '');
        if ($entryFrom && $entryTo) {
            try {
                $eFrom = Carbon::createFromFormat('d-m-Y', $entryFrom)->startOfDay();
                $eTo   = Carbon::createFromFormat('d-m-Y', $entryTo)->endOfDay();
                $base->whereBetween('gp.gatePassDate', [$eFrom, $eTo]);
            } catch (\Exception $e) {}
        }

        // field filter
        if ($searchField === 'gatePassDate' && $dateFrom && $dateTo) {
            try {
                $from = Carbon::createFromFormat('d-m-Y', $dateFrom)->startOfDay();
                $to   = Carbon::createFromFormat('d-m-Y', $dateTo)->endOfDay();
                $base->whereBetween('gp.gatePassDate', [$from, $to]);
            } catch (\Exception $e) {}
        }
        elseif ($searchField === 'gatePassTime' && $searchValue !== '') {
            $base->whereRaw("TIME_FORMAT(gp.gatePassTime, '%h:%i %p') like ?", ["%{$searchValue}%"]);
        }
        elseif ($searchField === 'createdByName' && $searchValue !== '') {
            $base->whereRaw("COALESCE(com.companyName, br.branchName, emp.name) like ?", ["%{$searchValue}%"]);
        }
        elseif (isset($exactMatchColumns[$searchField]) && $searchValue !== '') {
            $base->whereRaw($exactMatchColumns[$searchField] . " = ?", [$searchValue]);
        }
        elseif ($searchField && $searchValue !== '' && isset($columnMap[$searchField])) {
            $base->where($columnMap[$searchField], 'like', "%{$searchValue}%");
        }

        $filtered = (int) $base->count();

        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $rows = $base->orderBy('gp.id', $orderDir)->offset($start)->limit($length)->get();

        $data = $rows->map(function ($r) {
            try { $enc = Crypt::encryptString((string) $r->id); }
            catch (\Exception $e) { $enc = (string) $r->id; }

            return [
                'id'               => $r->id,
                'encrypted_id'     => $enc,
                'gatePassNo'       => $r->gatePassNo,
                'gatePassDate'     => $r->gatePassDate,
                'gatePassTime'     => $r->gatePassTime,
                'gatePassStatus'   => $r->gatePassStatus ?: 'In',
                'approvalStatus'   => (int) $r->approvalStatus,
                'customerName'     => $r->customerName,
                'mobileNo'         => $r->mobileNo,
                'modelName'        => $r->modelName,
                'variantName'      => $r->variantName,
                'colourName'       => $r->colourName,
                'chassisNo'        => $r->chassisNo,
                'batteryNo'        => $r->batteryNo,
                'motorNo'          => $r->motorNo,
                'chargerNo'        => $r->chargerNo,
                'registrationNo'   => $r->registrationNo,
                'createdType'      => $r->createdType,
                'createdByName'    => $r->createdByName,
                'created'          => $r->created,
                'approvedType'     => $r->approvedType,
                'approvedByName'   => $r->approvedByName,
                'approvedTime'     => $r->approvedTime,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function updateApprovalStatus(Request $request)
    {
        $request->validate([
            'gatepassId'     => 'required|integer',
            'approvalStatus' => 'required|in:0,1,2',
        ]);

        $companyId = Session::get('companyId');

        $gp = Gatepass::where('id', $request->gatepassId)
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->first();

        if (!$gp) {
            return response()->json(['success' => false, 'message' => 'Gate pass not found.'], 404);
        }

        // Gate pass Out ho chuka hai to status change allowed nahi
        if ($gp->gatePassStatus !== 'In') {
            return response()->json([
                'success' => false,
                'message' => 'Status cannot be changed because gate pass is already Out.'
            ], 422);
        }

        $status = (int) $request->approvalStatus;

        $gp->update([
            'approvalStatus' => $status,
            'approvedBy'     => $status === 0 ? null : $companyId,
            'approvedType'   => $status === 0 ? null : 'Super Admin',
            'approvedTime'   => $status === 0 ? null : now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }

}