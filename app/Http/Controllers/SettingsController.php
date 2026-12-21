<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserCompany;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SettingsController extends Controller
{
    public function index()
    {
        // Get session data
        $companyId = Session::get('companyId');

        $usercompany = UserCompany::where('companyId', $companyId)->first();

        // Return edit view
        return view('pages.settings',compact('usercompany'));
    }

    public function updateExchangeMarketPrice(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'exChangeMarketPrice' => $request->status ? 1 : 0
        ]);

        return response()->json(['success' => true]);
    }

    public function updateGRNManage(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'grnStatus' => $request->grnStatus
        ]);

        return response()->json(['success' => true]);
    }

    public function updateSettingsQuotation(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'quotationSetting' => $request->quotationSetting
        ]);

        return response()->json(['success' => true]);
    }

    public function updateChassisApproval(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'chassisApprovalSetting' => $request->chassisApprovalSetting
        ]);

        return response()->json(['success' => true]);
    }

    public function updateDocumentInfo(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'documentInfoSetting' => $request->documentInfoSetting
        ]);

        return response()->json(['success' => true]);
    }

    public function updateGRNApprovalSetting(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'grnApprovalSetting' => $request->grnApprovalSetting
        ]);

        return response()->json(['success' => true]);
    }

    public function updateAdvancedLeadSetting(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'advancedLeadSetting' => $request->advancedLeadSetting
        ]);

        return response()->json(['success' => true]);
    }

    public function updateVehicleImages(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'vehicleImages' => $request->status ? 1 : 0
        ]);

        return response()->json(['success' => true]);
    }

    public function updateEmailMessageSetting(Request $request)
    {
        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'emailMessageSetting' => $request->emailMessageSetting
        ]);

        return response()->json(['success' => true]);
    }

    public function updateServiceReminderDays(Request $request)
    {
        $request->validate([
            'serviceReminderDays' => 'required|integer|min:1|max:365',
        ]);

        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'serviceReminderDays' => $request->serviceReminderDays
        ]);

        return response()->json(['success' => true]);
    }

    public function updateTermsCondition(Request $request)
    {
        $request->validate([
            'type'  => 'required|in:quotationTerms,deliveryChallanTerms,directSalesTerms,salesTerms,stockTransferTerms',
            'terms' => 'nullable|string',
        ]);

        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            $request->type => $request->terms
        ]);

        return response()->json(['success' => true]);
    }

    public function updateQuotationEditAfterBooking(Request $request)
    {
        $request->validate([
            'allowQuotationEditAfterBooking' => 'required|in:Yes,No',
        ]);

        $companyId = Session::get('companyId');

        UserCompany::where('companyId', $companyId)->update([
            'allowQuotationEditAfterBooking' => $request->allowQuotationEditAfterBooking
        ]);

        return response()->json(['success' => true]);
    }

}