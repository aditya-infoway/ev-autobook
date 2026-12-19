<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Scheme;
use App\Models\Colour;
use App\Models\Complaint;
use App\Models\Labourcode;
use App\Models\Schemetype;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        return view('pages.appointment');
    }

    public function add()
    {
        $complaints = Complaint::where('companyId', Session::get('companyId'))
            ->where('delete', false)
            ->where('status', 1)
            ->orderBy('complaintName')
            ->get(['id', 'complaintName', 'complaintCode']);

        return view('pages.appointment_entry', compact('complaints'));
    }

    public function searchParty(Request $request)
    {
        $q = trim($request->input('q'));

        if (strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $companyId = Session::get('companyId');

        // Adjust table/column names as per your DB schema
        $results = DB::table('lead as l')                  // ya 'quotations' ya jo bhi table ho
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
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ct.cityName',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
            )
            ->where('l.companyId', $companyId)
            ->where(function ($query) use ($q) {
                $query->where('ua.accountName', 'LIKE', "%{$q}%")
                    ->orWhere('ua.mobileNo', 'LIKE', "%{$q}%")
                    ->orWhere('pd.chassisNo', 'LIKE', "%{$q}%")
                    ->orWhere('pd.motorNo', 'LIKE', "%{$q}%")
                    ->orWhere('pd.batteryNo', 'LIKE', "%{$q}%");
            })
            ->limit(15)
            ->get();

        return response()->json(['data' => $results]);
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        // base query: join with category to get categoryName
        $base = DB::table('appointment as ap')
            ->leftJoin('lead as l', 'l.id', '=', 'ap.leadId')
            ->leftJoin('models as m', 'l.modelsId', '=', 'm.id')
            ->leftJoin('variant as v', 'l.variantId', '=', 'v.id')
            ->leftJoin('colour as c', 'l.colourId', '=', 'c.id')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('city as ct', 'ua.cityId', '=', 'ct.id')
            ->leftJoin('booking as b', 'l.id', '=', 'b.leadId')
            ->leftJoin('purchasedetails as pd', 'b.purchasedetailsId', '=', 'pd.id')
            ->select([
                'ap.id',
                'ap.registrationNo',
                'm.modelName',
                'v.variantName',
                'c.colourName',
                'ua.accountName',
                'ua.mobileNo',
                'ct.cityName',
                'pd.chassisNo',
                'pd.batteryNo',
                'pd.motorNo',
                DB::raw("DATE_FORMAT(b.invoiceDate, '%d-%m-%Y') as invoiceDate"),
                DB::raw("DATE_FORMAT(ap.visitDate, '%d-%m-%Y') as visitDate"),
                DB::raw("TIME_FORMAT(ap.visitTime, '%h:%i %p') as visitTime"),
                DB::raw("DATE_FORMAT(ap.appointmentDateTime, '%d-%m-%Y %h:%i %p') as appointmentDateTime"),
            ])
            ->where('ap.companyId', $companyId)
            ->where('ap.companyyearId', $companyyearId)
            ->where('ap.delete', 0);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->Where('m.modelName', 'like', "%{$search}%")
                ->orWhere('v.variantName', 'like', "%{$search}%")
                ->orWhere('c.colourName', 'like', "%{$search}%")
                ->orWhere('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('ct.cityName', 'like', "%{$search}%")
                ->orWhere('b.invoiceDate', 'like', "%{$search}%")
                ->orWhere('pd.chassisNo', 'like', "%{$search}%")
                ->orWhere('ap.registrationNo', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'ap.id', 1=>'m.modelName', 2=>'v.variantName', 3=>'c.colourName', 4=>'ua.accountName', 5=>'ua.mobileNo'];
        $orderBy = $columnsMap[$orderIndex] ?? 'ap.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $data = $rows->map(function($r){
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }

            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'cityName' => $r->cityName ?? '',
                'modelName' => $r->modelName,
                'variantName' => $r->variantName,
                'colourName' => $r->colourName,
                'invoiceDate' => $r->invoiceDate,
                'chassisNo' => $r->chassisNo,
                'batteryNo' => $r->batteryNo,
                'motorNo' => $r->motorNo,
                'registrationNo' => $r->registrationNo,
                'visitDate' => $r->visitDate,
                'visitTime' => $r->visitTime,
                'appointmentDateTime' => $r->appointmentDateTime,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $validator = Validator::make(
            $request->all(),
            [
                'leadId' => 'required',
                'complaintId' => 'required|array|min:1',
                'complaintId.*' => [
                    'required',
                    'distinct',
                    Rule::exists('complaint', 'id')->where(function ($query) use ($companyId) {
                        $query->where('companyId', $companyId)
                            ->where('delete', 0)
                            ->where('status', 1);
                    }),
                ],
            ],
            [
                'leadId.required' => 'Please select Party',
                'complaintId.required' => 'Please select Complaint',
                'complaintId.*.required' => 'Please select Complaint',
                'complaintId.*.distinct' => 'Same complaint selected twice',
                'complaintId.*.exists' => 'Invalid complaint selected',
            ]
        );

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $parseDate = fn($date) => empty($date) ? null
            : Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');

        $parseTime = fn($time) => empty($time) ? null
            : Carbon::createFromFormat('g:i A', $time)->format('H:i:s');

        $parseDateTime = fn($dateTime) => empty($dateTime) ? null
            : Carbon::createFromFormat('d-m-Y g:i A', $dateTime)->format('Y-m-d H:i:s');

        $data = $request->only(['leadId', 'registrationNo']);

        $data['visitDate'] = $parseDate($request->visitDate);
        $data['visitTime'] = $parseTime($request->visitTime);
        $data['appointmentDateTime'] = $parseDateTime($request->appointmentDateTime);
        $data['companyId'] = $companyId;
        $data['companyyearId'] = $companyyearId;
        $data['createdBy'] = $companyId;
        $data['createdType'] = 'Super Admin';

        // Dono table me save ho, ya kisi me nahi
        DB::transaction(function () use ($data, $companyId, $request) {
            $appointment = Appointment::create($data);

            foreach ($request->complaintId as $complaintId) {
                $appointment->complaints()->create(['companyId' => $companyId, 'complaintId' => $complaintId]);
            }
        });

        return response()->json(['success' => 'Appointment added successfully.']);
    }

}