<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Useraccount;
use App\Models\Country;
use App\Models\Company;
use App\Models\UserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProfileController extends Controller
{
    // public function index()
    // {
    //     // Get session data
    //     $companyId = Session::get('companyId');

    //     // Fetch company using companyId from usercompany table
    //     $company = Company::where('id', $companyId)->first();

    //     // If company not found
    //     if (! $company) {
    //         return redirect()->route('select-company')->withErrors(['Company not found.']);
    //     }

    //     // Load countries list
    //     $countries = Country::all();

    //     // Return edit view
    //     return view('pages.profile', compact('company', 'countries'));
    // }
    public function index()
    {
        // Get session data
        $companyId = Session::get('companyId');

        // Fetch Company record
        $company = Company::where('id', $companyId)->first();

        // Fetch UserCompany record
        $usercompany = UserCompany::where('companyId', $companyId)->first();

        // Check records
        if (! $company || ! $usercompany) {
            return redirect()->route('select-company')
                ->withErrors(['Company details not found.']);
        }

        // Load countries list
        $countries = Country::all();

        // Return merged view
        return view('pages.merged_profile', compact(
            'company',
            'usercompany',
            'countries'
        ));
    }

    public function update(Request $request)
    {
        $companyId = Session::get('companyId');

        if (!$companyId) {
            return response()->json([
                'status' => false,
                'message' => 'Company session expired'
            ], 401);
        }

        // Update Company
        $company = Company::find($companyId);

        if (!$company) {
            return response()->json([
                'status' => false,
                'message' => 'Company not found'
            ], 404);
        }

        $company->update([
            'companyName'        => $request->companyName,
            'companyAddress'     => $request->companyAddress,
            'countryId'          => $request->countryId,
            'stateId'            => $request->stateId,
            'cityId'             => $request->cityId,
            'pincode'            => $request->pincode,

            'purchasePrefix'     => strtoupper($request->purchasePrefix),
            'vehiclePurchaseOrderPrefix'     => strtoupper($request->vehiclePurchaseOrderPrefix),
            'stockTransferPrefix'     => strtoupper($request->stockTransferPrefix),
            'salesPrefix'        => strtoupper($request->salesPrefix),
            'leadPrefix'         => strtoupper($request->leadPrefix),
            'quotationPrefix'    => strtoupper($request->quotationPrefix),
            'orderPrefix'        => strtoupper($request->orderPrefix),
            'bookingPrefix'      => strtoupper($request->bookingPrefix),
            'invoicePrefix'      => strtoupper($request->invoicePrefix),
            'docketPrefix'       => strtoupper($request->docketPrefix),
            'cashPaymentPrefix'  => strtoupper($request->cashPaymentPrefix),
            'cashReceptPrefix'   => strtoupper($request->cashReceptPrefix),
            'bankPaymentPrefix'  => strtoupper($request->bankPaymentPrefix),
            'bankReceptPrefix'   => strtoupper($request->bankReceptPrefix),
            'journalPrefix'      => strtoupper($request->journalPrefix),
            'vehicleSrPrefix'    => strtoupper($request->vehicleSrPrefix),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully'
        ]);
    }

    public function changePassword(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'current_password'          => 'required',
            'new_password'               => [
                'required',
                'min:8',
                'different:current_password',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/',
            ],
            'new_password_confirmation'  => 'required|same:new_password',
        ], [
            'current_password.required'  => 'Current password is required',
            'new_password.required'      => 'New password is required',
            'new_password.min'           => 'Password must be at least 8 characters',
            'new_password.different'     => 'New password cannot be same as current password',
            'new_password.regex'         => 'Password must contain uppercase, lowercase, number and special character',
            'new_password_confirmation.required' => 'Please confirm your new password',
            'new_password_confirmation.same'     => 'Passwords do not match',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please fix the errors',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Logged-in user (session-based). Adjust this line as per your auth setup.
        $companyId = Session::get('companyId');

        $company = Company::find($companyId);

        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Company not found',
            ], 404);
        }

        // Verify current password
        if (!Hash::check($request->current_password, $company->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
                'errors'  => [
                    'current_password' => ['Current password is incorrect'],
                ],
            ], 422);
        }

        // Update password
        $company->password = Hash::make($request->new_password);
        $company->save();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ]);
    }

}