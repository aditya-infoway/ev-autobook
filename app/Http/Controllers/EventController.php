<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Lead;
use App\Models\Testdrive;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
    {
        $companyId = Session::get('companyId');
        $userCompany = UserCompany::where('companyId', $companyId)->first();

        $employeeList = Employee::where('delete', 0)
            ->whereIn('roleId', [2,4,12])
            ->where('companyId', $companyId)
            ->orderBy('name', 'ASC')
            ->get();

        return view('pages.event', compact('userCompany','employeeList'));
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
        $moduleType = $request->input('moduleType', 'all');

        // base query: join with category to get categoryName
        $base = DB::table('event as e')
            ->select([
                'e.id',
                'e.eventName',
                'e.eventPrintName',
                'e.zone',
                'e.rmName',
                'e.amName',
                'e.eventLocation',
                'e.dayOfActivity',
                'e.enquiry',
                'e.testDrive',
                'e.booking',
                'e.sales',
                DB::raw("DATE_FORMAT(e.eventStartDate, '%d-%m-%Y') as eventStartDate"),
                DB::raw("DATE_FORMAT(e.eventEndDate, '%d-%m-%Y') as eventEndDate"),
            ])
            ->where('e.companyId', $companyId)
            ->where('e.companyyearId', $companyyearId)
            ->where('e.delete', false);

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('e.eventName', 'like', "%{$search}%")
                ->orWhere('e.eventPrintName', 'like', "%{$search}%")
                ->orWhere('e.zone', 'like', "%{$search}%")
                ->orWhere('e.amName', 'like', "%{$search}%")
                ->orWhere('e.eventLocation', 'like', "%{$search}%")
                ->orWhere('e.dayOfActivity', 'like', "%{$search}%")
                ->orWhere('e.enquiry', 'like', "%{$search}%")
                ->orWhere('e.testDrive', 'like', "%{$search}%")
                ->orWhere('e.booking', 'like', "%{$search}%")
                ->orWhere('e.sales', 'like', "%{$search}%")
                ->orWhere('e.rmName', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // ordering (simple)
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $columnsMap = [0=>'e.id', 1=>'e.eventName', 2=>'e.zone', 3=>'e.amName', 4=>'e.rmName', 5=>'e.dayOfActivity'];
        $orderBy = $columnsMap[$orderIndex] ?? 'e.id';

        $rows = $base->orderBy($orderBy, $orderDir)
                    ->offset($start)->limit($length)->get();

        $userCompany = UserCompany::where('companyId', $companyId)->first();

        $data = $rows->map(function ($r) use ($userCompany) {
            try {
                $enc = Crypt::encryptString((string)$r->id);
            } catch (\Exception $e) {
                $enc = (string)$r->id;
            }
            return [
                'id' => $r->id,
                'encrypted_id' => $enc,
                'eventName' => $r->eventName,
                'eventPrintName' => $r->eventPrintName,
                'eventStartDate' => $r->eventStartDate,
                'eventEndDate' => $r->eventEndDate,
                'zone' => $r->zone,
                'rmName' => $r->rmName,
                'amName' => $r->amName,
                'eventLocation' => $r->eventLocation,
                'dayOfActivity' => $r->dayOfActivity,
                'enquiry' => $r->enquiry,
                'testDrive' => $r->testDrive,
                'booking' => $r->booking,
                'sales' => $r->sales,
                'dealerLocation' => $userCompany?->dealerLocation,
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    // store new variant
    public function store(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $data = $request->only([
            'eventName','eventPrintName','eventStartDate','eventEndDate','zone','rmName','amName','eventLocation','dayOfActivity','enquiry','testDrive','booking','sales'
        ]);

        $data['employeeId'] = !empty($request->employeeId)
            ? implode(',', $request->employeeId)
            : null;

        $data['eventStartDate'] = $parseDate($request->eventStartDate);
        $data['eventEndDate'] = $parseDate($request->eventEndDate);
        $data['companyId'] = $companyId;
        $data['companyyearId'] = $companyyearId;
        $data['createdBy'] = $companyId;
        $data['createdType'] = 'Super Admin';

        Event::create($data);

        return response()->json(['success' => 'Create event successfully.']);
    }

     // get single variant for edit
    public function edit($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $event = Event::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$event) return response()->json(['error' => 'Not found'], 404);

        return response()->json([
            'id' => $encryptedId,
            'data' => $event
        ]);
    }

     // update event
    public function update(Request $request, $encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $event = Event::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$event) return response()->json(['error' => 'Not found'], 404);

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $data = $request->only([
            'eventName','eventPrintName','eventStartDate','eventEndDate','zone','rmName','amName','eventLocation','dayOfActivity','enquiry','testDrive','booking','sales'
        ]);

        $data['eventStartDate'] = $parseDate($request->eventStartDate);
        $data['eventEndDate'] = $parseDate($request->eventEndDate);

        $data['employeeId'] = !empty($request->employeeId)
            ? implode(',', $request->employeeId)
            : null;

        $event->fill($data);
        $event->save();

        return response()->json(['success' => 'Event updated successfully.']);
    }

    // soft delete
    public function destroy($encryptedId)
    {
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('companyId');
        $event = Event::where('id', $id)->where('companyId', $companyId)->where('delete', false)->first();
        if (!$event) return response()->json(['error' => 'Not found'], 404);

        $event->delete = true;
        $event->save();

        return response()->json(['success' => 'Event deleted successfully.']);
    }

    public function eventRegister()
    {
        return view('pages.event_register');
    }

    /** Cards aur table dono isi query se chalenge, taaki count match ho */
    private function eventLeadBaseQuery($companyId, $eventId)
    {
        // Ek lead = ek row
        $booking = DB::table('booking')
            ->selectRaw("leadId, MAX(isBooking) as isBooking, MAX(NULLIF(invoiceNo, '')) as invoiceNo")
            ->where('companyId', $companyId)
            ->where('delete', 0)
            ->groupBy('leadId');

        return DB::table('lead')
            ->leftJoinSub($booking, 'bk', 'bk.leadId', '=', 'lead.id')
            ->where('lead.companyId', $companyId)
            ->where('lead.eventId', $eventId)
            ->where('lead.delete', 0);
    }

    public function eventRegisterDetails($encrypted_id)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) abort(401);

        try {
            $eventId = Crypt::decryptString($encrypted_id);
        } catch (\Exception $e) {
            abort(404);
        }

        $event = Event::where('id', $eventId)
            ->where('companyId', $companyId)
            ->where('delete', false)
            ->firstOrFail();

        $counts = $this->eventLeadBaseQuery($companyId, $eventId)
            ->selectRaw("
                COUNT(*) as totalLead,
                SUM(CASE WHEN bk.leadId IS NOT NULL AND COALESCE(lead.leadStatus, '') != 'Lost' THEN 1 ELSE 0 END) as booked,
                SUM(CASE WHEN bk.invoiceNo IS NOT NULL AND COALESCE(lead.leadStatus, '') != 'Lost' THEN 1 ELSE 0 END) as sales
            ")
            ->first();

        $totalLead       = (int) $counts->totalLead;
        $totalBookedLead = (int) $counts->booked;
        $totalSalesLead  = (int) $counts->sales;

        $totalTestDrive = DB::table('testdrive as td')
            ->join('lead as l', 'l.id', '=', 'td.leadId')
            ->where('td.companyId', $companyId)
            ->where('td.delete', 0)
            ->where('l.companyId', $companyId)
            ->where('l.eventId', $eventId)
            ->where('l.delete', 0)
            ->count();

        return view('pages.event_register_details', compact(
            'event', 'eventId', 'totalLead', 'totalTestDrive', 'totalBookedLead', 'totalSalesLead'
        ));
    }

    public function eventLeadGetData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $eventId = $request->eventId;
        if (!$eventId) return response()->json(['error' => 'Invalid id'], 422);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $base = $this->eventLeadBaseQuery($companyId, $eventId)
            ->leftJoin('models', 'models.id', '=', 'lead.modelsId')
            ->leftJoin('variant', 'variant.id', '=', 'lead.variantId')
            ->leftJoin('colour', 'colour.id', '=', 'lead.colourId')
            ->leftJoin('company as c', function ($join) {
                $join->on('c.id', '=', 'lead.createdBy')
                    ->where('lead.createdType', 'Super Admin');
            })
            ->leftJoin('branch as b', function ($join) {
                $join->on('b.id', '=', 'lead.createdBy')
                    ->whereIn('lead.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin('employee as e', function ($join) {
                $join->on('e.id', '=', 'lead.createdBy')
                    ->whereNotIn('lead.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            });

        $recordsTotal = (clone $base)->count();

        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('lead.leadNo', 'like', "%{$search}%")
                    ->orWhere('lead.customerName', 'like', "%{$search}%")
                    ->orWhere('lead.mobileNo', 'like', "%{$search}%")
                    ->orWhere('models.modelName', 'like', "%{$search}%")
                    ->orWhere('variant.variantName', 'like', "%{$search}%")
                    ->orWhere('colour.colourName', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();

        $data = $base->select([
                'lead.leadNo',
                'lead.customerName',
                'models.modelName',
                'variant.variantName',
                'colour.colourName',
                DB::raw("COALESCE(c.companyName, b.branchName, e.name) as createdByName"),
                DB::raw("
                    CASE
                        WHEN lead.leadStatus = 'Lost' THEN 'Lost'
                        WHEN bk.invoiceNo IS NOT NULL THEN 'Sales'
                        WHEN bk.isBooking = 1 THEN 'Delivered'
                        WHEN bk.leadId IS NOT NULL THEN 'Booked'
                        ELSE COALESCE(NULLIF(TRIM(lead.leadStatus), ''), 'Other')
                    END as leadStatus
                "),
            ])
            ->orderBy('lead.id', 'desc')
            ->offset($start)->limit($length)
            ->get();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    public function eventExpanseGetData(Request $request)
    {
        $companyId = Session::get('companyId');
        $companyyearId = Session::get('companyyearId');
        
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // PLAIN IDs — NO decrypt
       $eventId   = $request->eventId;

        if (!$eventId) {
            return response()->json(['error' => 'Invalid id'], 422);
        }

        // DataTable Inputs
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = $request->input('search.value', '');

        // MAIN DB NAME
        $mainDb = config('database.connections.mysql.database');

        // BASE QUERY
        $baseQuery = DB::table('eventexpanse as ee')
            ->leftJoin("$mainDb.company as c", function ($join) {
                $join->on('c.id', '=', 'ee.createdBy')
                    ->where('ee.createdType', 'Super Admin');
            })
            ->leftJoin("$mainDb.branch as b", function($join) {
                    $join->on('b.id', '=', 'ee.createdBy')
                        ->where('ee.createdType', 'Branch');
                })
            ->leftJoin("$mainDb.employee as e", function ($join) {
                $join->on('e.id', '=', 'ee.createdBy')
                    ->whereNotIn('ee.createdType', ['Super Admin', 'Branch']);
            })
            ->where('ee.companyId', $companyId)
            ->where('ee.eventId', $eventId)
            ->where('ee.delete', 0)
            ->select([
                'ee.expanseName',
                'ee.expanseAmount',
                'ee.status',
                'ee.expanseBill',
                'ee.narration',
                'ee.createdType',
                DB::raw("DATE_FORMAT(ee.expanseDate, '%d-%m-%Y') as expanseDate"),
                DB::raw("COALESCE(c.companyName, b.branchName, e.name) as createdByName"),

            ]);

        // SEARCH
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('ee.expanseName', 'like', "%$search%")
                    ->orWhere('ee.expanseAmount', 'like', "%$search%")
                    ->orWhere('ee.status', 'like', "%$search%");
            });
        }

        // FILTERED COUNT
        $recordsFiltered = $baseQuery->count();

        // DATA
        $data = $baseQuery->skip($start)->take($length)->get();

        // TOTAL RECORDS
        $recordsTotal = DB::table('eventexpanse')
            ->where('companyId', $companyId)
            ->where('eventId', $eventId)
            ->where('delete', 0)
            ->count();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }

    public function eventPhotosData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $eventId = $request->eventId;
        if (!$eventId) return response()->json(['photos' => []]);

        $images = DB::table('eventimages')
            ->where('companyId', $companyId)
            ->where('eventId', $eventId)
            ->where('delete', 0)
            ->orderBy('id', 'asc')
            ->get(['imagePath', 'id']);

        $photos = $images->map(function ($img) {
            return [
                'url'     => '/' . $img->imagePath,
                'caption' => 'Photo #' . $img->id,
            ];
        });

        return response()->json(['photos' => $photos]);
    }

    public function eventVideoData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) return response()->json(['error' => 'Unauthenticated'], 401);

        $eventId = $request->eventId;
        if (!$eventId) return response()->json(['videos' => []]);

        $videos = DB::table('eventvideos')
            ->where('companyId', $companyId)
            ->where('eventId', $eventId)
            ->where('delete', 0)
            ->orderBy('id', 'asc')
            ->get(['videoPath', 'id']);

        $videoList = $videos->map(function ($vid) {
            return [
                'url'     => '/' . $vid->videoPath,
                'caption' => 'Video #' . $vid->id,
            ];
        });

        return response()->json(['videos' => $videoList]);
    }

}