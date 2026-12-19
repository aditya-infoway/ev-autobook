<?php

namespace App\Http\Controllers\Employee\SalesExecutive;

use App\Http\Controllers\Controller;
use App\Models\Banker;
use App\Models\City;
use App\Models\Colour;
use App\Models\Country;
use App\Models\Enquirysource;
use App\Models\Enquirytype;
use Illuminate\Http\Request;
use App\Models\Eventexpanse;
use App\Models\Eventimages;
use App\Models\Eventvideos;
use App\Models\ModelItem;
use App\Models\Profession;
use App\Models\Useraccount;
use App\Models\UserCompany;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function index()
    {
        $companyId = Session::get('company_id');

        $modelsList = ModelItem::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('modelName')
            ->get();

        $enquirysourceList = Enquirysource::where('companyId', $companyId)
            ->where('delete', 0)
            ->orderBy('source')
            ->get();

        $citys = City::orderBy('cityName', 'ASC')
            ->get();

        // NEW: filter dropdowns
        $variantList = Variant::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('variantName')
            ->get(['variantName'])->unique('variantName')->values();

        $colourList = Colour::where('companyId', $companyId)
            ->where('delete', 0)->orderBy('colourName')
            ->get(['colourName'])->unique('colourName')->values();

        // loads blade that contains datatable + modals
        return view('employee.salesexecutive.event', compact('modelsList', 'citys', 'enquirysourceList',
            'variantList', 'colourList')); // keep your blade name
    }

    public function getData(Request $request)
    {
        $companyId = Session::get('company_id');
        $companyyearId = Session::get('companyyearId');
        $employeeId = Session::get('employeeId');
        if (! $companyId) return response()->json(['error'=>'Unauthenticated'], 401);

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));

        $startDate = $request->startDate;
        $endDate   = $request->endDate;

        // base query: join with category to get categoryName
        $base = DB::table('event as e')
            ->select([
                'e.id',
                'e.eventName',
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
            ->whereRaw("FIND_IN_SET(?, e.employeeId)", [$employeeId])
            ->where('e.delete', false);

        if (!empty($startDate) && !empty($endDate)) {
            $base->whereDate('e.eventStartDate', '>=', $startDate)
                ->whereDate('e.eventEndDate', '<=', $endDate);
        }

        $total = (int) $base->count();

        if ($search !== '') {
            $base->where(function($q) use ($search){
                $q->where('e.eventName', 'like', "%{$search}%")
                ->orWhere('e.eventLocation', 'like', "%{$search}%")
                ->orWhere('e.dayOfActivity', 'like', "%{$search}%")
                ->orWhere('e.enquiry', 'like', "%{$search}%")
                ->orWhere('e.testDrive', 'like', "%{$search}%")
                ->orWhere('e.booking', 'like', "%{$search}%")
                ->orWhere('e.sales', 'like', "%{$search}%");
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
                $enc = Crypt::encryptString((string) $r->id);
            } catch (\Exception $e) {
                $enc = (string) $r->id;
            }

            return [
                'id'             => $r->id,
                'encrypted_id'   => $enc,
                'eventName'      => $r->eventName,
                'eventLocation'      => $r->eventLocation,
                'eventStartDate' => $r->eventStartDate,
                'eventEndDate'   => $r->eventEndDate,
                'dayOfActivity'  => $r->dayOfActivity,
                'enquiry'        => $r->enquiry,
                'testDrive'      => $r->testDrive,
                'booking'        => $r->booking,
                'sales'          => $r->sales,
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

    public function photoStore(Request $request): JsonResponse
    {
        $request->validate([
            'eventId'  => ['required',],
            'images'   => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ], [
            'eventId.required'  => 'Event ID is required.',
            'images.required'   => 'Please select at least one photo.',
            'images.*.image'    => 'Each file must be a valid image.',
            'images.*.mimes'    => 'Allowed: JPG, PNG, GIF, WEBP.',
            'images.*.max'      => 'Each image must be smaller than 5 MB.',
        ]);
 
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');
 
        foreach ($request->file('images') as $image) {
 
            // Move image to public/upload/event/
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload/event'), $filename);
 
            Eventimages::create([
                'companyId' => $companyId,
                'eventId'    => $request->eventId,
                'employeeId' => $employeeId,
                'imagePath'  => 'upload/event/' . $filename,
                'createdBy' => $employeeId,
                'createdType' => 'Sales Executive',
            ]);
        }
 
        return response()->json([
            'success' => count($request->file('images')) . ' photo(s) uploaded successfully!',
        ]);
    }

    public function videoStore(Request $request): JsonResponse
    {
        $request->validate([
            'eventId' => ['required'],
            'video'   => [
                'required',
                'file',
                'mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,video/webm',
                'max:51200', // 50 MB — apni zaroorat ke hisaab se badal sakte hain
            ],
        ], [
            'eventId.required' => 'Event ID is required.',
            'video.required'   => 'Please select a video.',
            'video.mimetypes'  => 'Allowed video formats: MP4, MOV, AVI, MKV, WEBM.',
            'video.max'        => 'Video must be smaller than 50 MB.',
        ]);

        $companyId  = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        $video    = $request->file('video');
        $filename = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
        $video->move(public_path('upload/event_video'), $filename);

        Eventvideos::create([
            'companyId'   => $companyId,
            'eventId'     => $request->eventId,
            'employeeId'  => $employeeId,
            'videoPath'   => 'upload/event_video/' . $filename,
            'createdBy'   => $employeeId,
            'createdType' => 'Sales Executive',
        ]);

        return response()->json([
            'success' => 'Video uploaded successfully!',
        ]);
    }

    public function expanseStore(Request $request): JsonResponse
    {
        $request->validate([
            'eventId'       => ['required', 'integer'],
            'expanseName'   => ['required', 'string', 'min:2'],
            'expanseDate'   => ['required', 'string'],
            'expanseAmount' => ['required', 'numeric'],
            'expanseBill'   => ['required', 'file', 'mimes:jpeg,jpg,png,gif,webp,pdf', 'max:5120'],
            'status'        => ['required', 'in:Paid,Unpaid'],
            'narration'     => ['nullable', 'string'],
        ], [
            'eventId.required'       => 'Event ID is required.',
            'expanseName.required'   => 'Please enter expanse name.',
            'expanseDate.required'   => 'Please select expanse date.',
            'expanseAmount.required' => 'Please enter expanse amount.',
            'expanseAmount.numeric'  => 'Please enter only number.',
            'expanseBill.required'   => 'Please select expanse bill.',
            'expanseBill.mimes'      => 'Allowed: JPG, PNG, GIF, WEBP, PDF.',
            'expanseBill.max'        => 'File must be smaller than 5 MB.',
            'status.required'        => 'Please select status.',
        ]);

        $companyId  = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        $filename = null;
        if ($request->hasFile('expanseBill')) {
            $file     = $request->file('expanseBill');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/event_expanse'), $filename);
        }

        // SAFE DATE PARSER
        $parseDate = function($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        Eventexpanse::create([
            'companyId'     => $companyId,
            'eventId'       => $request->eventId,
            'employeeId'    => $employeeId,
            'expanseName'   => $request->expanseName,
            'expanseDate'   => $parseDate($request->expanseDate),
            'expanseAmount' => $request->expanseAmount,
            'status'        => $request->status,
            'expanseBill'   => $filename ? 'upload/event_expanse/' . $filename : null,
            'narration'     => $request->narration,
            'createdBy'     => $employeeId,
            'createdType'   => 'Sales Executive'
        ]);

        return response()->json([
            'success' => 'Expanse added successfully!',
        ]);
    }

}