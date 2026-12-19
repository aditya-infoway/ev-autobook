<?php

namespace App\Http\Controllers\Employee\SalesExecutive;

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
                    ->whereIn('followuphistory.createdType', ['Branch', 'Main Branch']);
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


        return view('employee.salesexecutive.followup',  compact('usercompany','lead','lastFollowUp','historyCount','leadfeedbackData','encryptedId'));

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

        return view('employee.salesexecutive.followup_history',  compact('usercompany','lead','followupHistoryList','leadfeedbackList','encryptedId'));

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
            'createdType'          => 'Sales Executive',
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
            'createdType'          => 'Sales Executive',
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


}