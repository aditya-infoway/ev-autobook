<?php

namespace App\Http\Controllers\Employee\SalesManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Followuphistory;
use App\Models\Leadfeedback;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FollowupController extends Controller
{   
    public function index($encryptedId){
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $usercompany = UserCompany::where('companyId', $companyId)->first();
        
        $lead = Lead::where('lead.id', $id)
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->first();

        $lastFollowUp = Followuphistory::leftJoin("company as c", function ($join) {
            $join->on('c.id', '=', 'followuphistory.createdBy')
                ->where('followuphistory.createdType', 'Super Admin');
        })
        ->leftJoin("branch as b", function($join) {
                $join->on('b.id', '=', 'followuphistory.createdBy')
                    ->where('followuphistory.createdType', 'Branch');
            })
        ->leftJoin("employee as e", function ($join) {
            $join->on('e.id', '=', 'followuphistory.createdBy')
                ->whereNotIn('followuphistory.createdType', ['Super Admin', 'Branch', 'Main Branch']);
        })
        ->where('followuphistory.companyId', $companyId)
        ->where('followuphistory.leadId', $id)
        ->where('followuphistory.delete', false)
        ->orderBy('followuphistory.id', 'desc')
        ->select(
            'followuphistory.*',
            DB::raw("COALESCE(c.companyName, b.branchName, e.name) as followupCreatedByName")
        )
        ->first();

        $leadfeedbackData = Leadfeedback::where('leadId', $id)
        ->where('companyId', $companyId)
        ->where('delete', false)
        ->orderBy('id', 'desc')
        ->first();

        $followupCount = Followuphistory::where('leadId', $id)
        ->where('companyId', $companyId)
        ->where('delete', false)
        ->count();

        $feedbackCount = Leadfeedback::where('leadId', $id)
        ->where('companyId', $companyId)
        ->where('delete', false)
        ->count();

        $historyCount = $followupCount + $feedbackCount;


        return view('employee.salesmanager.followup',  compact('usercompany','lead','lastFollowUp','historyCount','leadfeedbackData','encryptedId'));

    }

    public function followupHistoryView($encryptedId){
        try {
            $id = (int) Crypt::decryptString($encryptedId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid id'], 404);
        }

        $companyId = Session::get('company_id');
        $usercompany = UserCompany::where('companyId', $companyId)->first();

        $lead = Lead::leftJoin("company as c", function($join) {
                $join->on('c.id', '=', 'lead.createdBy')
                     ->where('lead.createdType', 'Super Admin');
            })
            ->leftJoin("branch as b", function($join) {
                $join->on('b.id', '=', 'lead.createdBy')
                    ->whereIn('lead.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as e", function($join) {
                $join->on('e.id', '=', 'lead.createdBy')
                    ->whereNotIn('lead.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->where('lead.id', $id)
            ->where('lead.companyId', $companyId)
            ->where('lead.delete', false)
            ->select(
                'lead.*',
                DB::raw("COALESCE(c.companyName, b.branchName, e.name) as createdByName")
            )
            ->first();

        $followupHistoryList = Followuphistory::leftJoin("company as c", function($join) {
                $join->on('c.id', '=', 'followuphistory.createdBy')
                     ->where('followuphistory.createdType', 'Super Admin');
            })
            ->leftJoin("branch as b", function($join) {
                $join->on('b.id', '=', 'followuphistory.createdBy')
                    ->whereIn('followuphistory.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as e", function($join) {
                $join->on('e.id', '=', 'followuphistory.createdBy')
                     ->whereNotIn('followuphistory.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->where('followuphistory.leadId', $id)
            ->where('followuphistory.companyId', $companyId)
            ->where('followuphistory.delete', false)
            ->select(
                'followuphistory.*',
                DB::raw("COALESCE(c.companyName, b.branchName, e.name) as createdByName")
            )
            ->get();

        $leadfeedbackList = Leadfeedback::leftJoin("company as c", function($join) {
                $join->on('c.id', '=', 'leadfeedback.createdBy')
                     ->where('leadfeedback.createdType', 'Super Admin');
            })
             ->leftJoin("branch as b", function($join) {
                $join->on('b.id', '=', 'leadfeedback.createdBy')
                    ->whereIn('leadfeedback.createdType', ['Branch', 'Main Branch']);
            })
            ->leftJoin("employee as e", function($join) {
                $join->on('e.id', '=', 'leadfeedback.createdBy')
                    ->whereNotIn('leadfeedback.createdType', ['Super Admin', 'Branch', 'Main Branch']);
            })
            ->where('leadfeedback.leadId', $id)
            ->where('leadfeedback.companyId', $companyId)
            ->where('leadfeedback.delete', false)
            ->select(
                'leadfeedback.*',
                DB::raw("COALESCE(c.companyName, b.branchName, e.name) as createdByName")
            )
            ->get();

        return view('employee.salesmanager.followup_history',  compact('usercompany','lead','followupHistoryList','leadfeedbackList','encryptedId'));

    }

    public function followupHistorystore(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        // --- SAFE DATE PARSER ---
        $parseDate = function ($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $parseTime = function($time) {
            if (empty($time)) return null;
            return \Carbon\Carbon::createFromFormat('g:i A', $time)->format('H:i:s');
        };

        $leadId = $request->leadId;
        // Get existing lead data first
        $lead = Lead::where('id', $leadId)->first();

        $expectedPurchase = $parseDate($request->expectedPurchaseDate);
        
        if($expectedPurchase != $lead->expectedPurchaseDate){
            if($lead->leadStatus != 'Booked' && $lead->leadStatus != 'Alloted' && $lead->leadStatus != 'Sold' && $lead->leadStatus != 'Lost'){
                if ($expectedPurchase) {
                    $today = \Carbon\Carbon::parse($lead->date);
                    $purchaseDate = \Carbon\Carbon::parse($expectedPurchase);
        
                    $diffDays = $today->diffInDays($purchaseDate, false);
        
                    if ($diffDays >= 0 && $diffDays <= 7) {
                        $leadStatus = 'Hot';
                    } elseif ($diffDays >= 8 && $diffDays <= 15) {
                        $leadStatus = 'Warm';
                    } else {
                        $leadStatus = 'Cold';
                    }
                } else {
                    $leadStatus = 'Cold'; // default if date not entered
                }
            }else{
                $leadStatus = $lead->leadStatus;
            }
        }else{
            $leadStatus = $lead->leadStatus;
        }

        $today = \Carbon\Carbon::today()->format('Y-m-d');

        // Previous Pending Followup ko Attend mark karo
        Followuphistory::where('leadId', $leadId)
            ->whereDate('followUpDate', '<=', $today)
            ->where('status', 0) // pending
            ->update([
                'status' => 1, // attend
            ]);

        // INSERT INTO followuphistory TABLE
        Followuphistory::create([
            'companyId'            => $companyId,
            'leadId'               => $leadId,
            'followUpDate'         => $parseDate($request->followUpDate),
            'expectedPurchaseDate' => $parseDate($request->expectedPurchaseDate),
            'callTime'             => $parseTime($request->callTime),
            'callResponse'         => $request->callResponse,
            'callDiscussion'       => $request->callDiscussion,
            'enquiryStatus'        => $request->enquiryStatus ?? '',
            'createdBy'            => $employeeId,
            'createdType'          => 'Sales Manager',
        ]);

        // UPDATE LEAD TABLE WITH LATEST CALL DETAILS
        Lead::where('id', $leadId)->update([
            'followUpDate'         => $parseDate($request->followUpDate),
            'expectedPurchaseDate' => $parseDate($request->expectedPurchaseDate),
            'callResponse'         => $request->callResponse,
            'enquiryStatus'        => $request->enquiryStatus ?? '',
            'callTime'             => $parseTime($request->callTime),
            'callDiscussion'       => $request->callDiscussion,
            'leadStatus'           => $leadStatus,
        ]);

        return response()->json(['success' => 'Followup saved successfully!']);
    }

    public function followupHistoryAddFeedback(Request $request)
    {
        $companyId = Session::get('company_id');
        $employeeId = Session::get('employeeId');

        // --- SAFE DATE PARSER ---
        $parseDate = function ($date) {
            if (empty($date)) return null;
            return \Carbon\Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        };

        $leadId = $request->leadId;
        // Get existing lead data first
        $lead = Lead::where('id', $leadId)->first();

        $callResponse = $request->feedbackCallResponse;
        if($callResponse == 'Connected'){
            $followUpDate = null;
        }else{
            $followUpDate = $parseDate($request->feedbackFollowUpDate);
        }

        // INSERT INTO Leadfeedback TABLE
        Leadfeedback::create([
            'companyId'            => $companyId,
            'leadId'               => $leadId,
            'followUpDate'         => $followUpDate,
            'callResponse'         => $request->feedbackCallResponse,
            'feedbackType'         => $request->feedbackType,
            'feedback'             => $request->feedback,
            'subFeedback'          => $request->subFeedback,
            'createdBy'            => $employeeId,
            'createdType'          => 'Sales Manager',
        ]);

        // --- UPDATE LEAD TABLE ---
        // Always update callResponse
        $leadUpdate = [
            'callResponse' => $callResponse
        ];

        // Only update followUpDate if NOT connected
        if ($callResponse != 'Connected') {
            $leadUpdate['followUpDate'] = $followUpDate;
        }

        Lead::where('id', $leadId)->update($leadUpdate);

        return response()->json(['success' => 'FeedBack saved successfully!']);
    }

     public function todayFollowupView(){
        $companyId = Session::get('company_id');

        $todayPending = Followuphistory::leftJoin('lead as l', 'l.id', '=', 'followuphistory.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('followuphistory as fh2', 'fh2.leadId', '=', 'l.id') // self join for count
            ->whereDate('followuphistory.followUpDate', today())
            ->where('followuphistory.companyId', $companyId)
            ->where('followuphistory.status', 0)
            ->select([
                'l.id as leadId',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created',
                DB::raw('COUNT(fh2.id) as followupCount')
            ])
            ->groupBy(
                'l.id',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created'
            )
            ->get();

        $todayAttend = Followuphistory::leftJoin('lead as l', 'l.id', '=', 'followuphistory.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('followuphistory as fh2', 'fh2.leadId', '=', 'l.id') // self join for count
            ->whereDate('followuphistory.followUpDate', today())
            ->where('followuphistory.companyId', $companyId)
            ->where('followuphistory.status', 1)
            ->select([
                'l.id as leadId',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created',
                DB::raw('COUNT(fh2.id) as followupCount')
            ])
            ->groupBy(
                'l.id',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created'
            )
            ->get();

        $delays = Followuphistory::leftJoin('lead as l', 'l.id', '=', 'followuphistory.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('followuphistory as fh2', 'fh2.leadId', '=', 'l.id') // self join for count
            ->where('followuphistory.companyId', $companyId)
            ->whereDate('followuphistory.followUpDate','<',today())
            ->where('followuphistory.status', 0)
            ->whereIn('l.leadStatus', ['Hot','Warm','Cold','Booked'])
            ->select([
                'l.id as leadId',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created',
                DB::raw('COUNT(fh2.id) as followupCount')
            ])
            ->groupBy(
                'l.id',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created'
            )
            ->get();

            $upcomings  = Followuphistory::leftJoin('lead as l', 'l.id', '=', 'followuphistory.leadId')
            ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
            ->leftJoin('followuphistory as fh2', 'fh2.leadId', '=', 'l.id') // self join for count
            ->whereDate('followuphistory.followUpDate', today()->addDay())
            ->where('followuphistory.companyId', $companyId)
            ->where('followuphistory.status', 0)
            ->select([
                'l.id as leadId',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created',
                DB::raw('COUNT(fh2.id) as followupCount')
            ])
            ->groupBy(
                'l.id',
                'l.quotationNo',
                'l.expectedPurchaseDate',
                'ua.accountName',
                'followuphistory.callResponse',
                'followuphistory.callDiscussion',
                'followuphistory.created'
            )
            ->get();

        return view('pages.today_followup',compact('todayPending','delays','todayAttend','upcomings'));
    }

    public function todayFollowupData(Request $request)
    {
        $companyId = Session::get('companyId');
        if (!$companyId) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $draw   = (int) $request->input('draw', 1);
        $start  = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $search = trim($request->input('search.value', ''));


        // Base query + LAST FOLLOWUP subquery
        $base = DB::table('lead as l')

        ->leftJoin('useraccount as ua', 'l.useraccountId', '=', 'ua.id')
        ->leftJoin("company as c", 'l.createdBy', '=', 'c.id')

        // ---- LAST FOLLOWUP ----
        ->leftJoin(DB::raw("
            (
                SELECT fh.*
                FROM followuphistory fh
                INNER JOIN (
                    SELECT leadId, MAX(id) AS max_id
                    FROM followuphistory
                    GROUP BY leadId
                ) AS last_fh
                ON last_fh.max_id = fh.id
            ) AS fh
        "), 'fh.leadId', '=', 'l.id')

        // ---- LAST FOLLOWUP COMPANY JOIN ----
        ->leftJoin("company as fc", function($j){
            $j->on('fh.createdBy', '=', 'fc.id');
        })

        // ---- SECOND LAST FOLLOWUP ----
        ->leftJoin(DB::raw("
            (
                SELECT fh2.*
                FROM followuphistory fh2
                INNER JOIN (
                    SELECT a.leadId, a.id AS second_id
                    FROM followuphistory a
                    INNER JOIN (
                        SELECT id, leadId,
                            ROW_NUMBER() OVER (PARTITION BY leadId ORDER BY id DESC) AS rn
                        FROM followuphistory
                    ) b
                    ON a.id = b.id AND a.leadId = b.leadId
                    WHERE b.rn = 2
                ) AS x
                ON x.second_id = fh2.id
            ) AS fh_prev
        "), 'fh_prev.leadId', '=', 'l.id')

        // ---- FOLLOWUP COUNT ----
        ->leftJoin(DB::raw("
            (
                SELECT leadId, COUNT(*) AS followupCount
                FROM followuphistory
                GROUP BY leadId
            ) AS f
        "), 'l.id', '=', 'f.leadId')

        ->select([
            'l.id',
            'c.companyName',
            'ua.accountName',
            'ua.mobileNo',
            'l.leadStatus',
            'l.enquiryStatus',
            'l.quotationNo',
            'l.callResponse',
            DB::raw("DATE_FORMAT(l.expectedPurchaseDate, '%d-%m-%Y') as expectedPurchaseDate"),
            DB::raw("DATE_FORMAT(l.callTime, '%h:%i %p') as callTime"),
            DB::raw("IFNULL(f.followupCount, 0) as followupCount"),
            DB::raw("DATEDIFF(CURDATE(), l.date) AS dayCount"),

            // followup company
            'fc.companyName as followupCompany',
            'fh.createdType as followupCreatedType',

            // NEW STATUS LOGIC 
            DB::raw("
                CASE 
                    WHEN DATE(fh.created) = CURDATE()
                    THEN 'ATTANDED'
                    ELSE 'PENDING'
                END AS currentFollowupStatus
            "),
        ])

        // ---- FINAL CONDITION ----
        ->where(function ($q) {
            $q->whereDate('fh.followUpDate', DB::raw('CURDATE()'))        // last is today
            ->orWhere(function ($q2) {
                $q2->orWhereRaw('DATE(fh.followUpDate) <> CURDATE()')   // last is NOT today
                    ->whereDate('fh_prev.followUpDate', DB::raw('CURDATE()')) // second last is today
                    ->whereDate('fh.created', DB::raw('CURDATE()'));  
            });
        })

        ->where('l.companyId', $companyId)
        ->where('l.delete', 0);


            // dd($base->toSql(), $base->getBindings());
            // exit;

        $total = (int) $base->count();

        // Search filter
        if ($search !== '') {
            $base->where(function($q) use ($search) {
                $q->where('ua.accountName', 'like', "%{$search}%")
                ->orWhere('ua.mobileNo', 'like', "%{$search}%")
                ->orWhere('l.quotationNo', 'like', "%{$search}%")
                ->orWhere('l.enquiryStatus', 'like', "%{$search}%")
                ->orWhere('l.callResponse', 'like', "%{$search}%")
                ->orWhere('l.leadStatus', 'like', "%{$search}%");
            });
        }

        $filtered = (int) $base->count();

        // Ordering
        $orderIndex = $request->input('order.0.column', null);
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $columnsMap = [
            0 => 'l.id',
            1 => 'l.leadStatus',
            2 => 'l.quotationNo',
            3 => 'l.enquiryStatus',
            4 => 'ua.accountName',
            5 => 'ua.mobileNo'
        ];

        $orderBy = $columnsMap[$orderIndex] ?? 'l.id';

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
                'companyName' => $r->companyName,
                'accountName' => $r->accountName,
                'mobileNo' => $r->mobileNo ?? '',
                'leadStatus' => $r->leadStatus ?? '',
                'enquiryStatus' => $r->enquiryStatus ?? '',
                'quotationNo' => $r->quotationNo ?? '',
                'callResponse' => $r->callResponse ?? '',
                'expectedPurchaseDate' => $r->expectedPurchaseDate ?? '',
                'callTime' => $r->callTime ?? '',
                'followupCount' => $r->followupCount ?? 0,
                'dayCount' => $r->dayCount ?? 0,
                'followupCompany' => $r->followupCompany ?? '',
                'followupCreatedType' => $r->followupCreatedType ?? '',
                'currentFollowupStatus' => $r->currentFollowupStatus ?? '',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }


}