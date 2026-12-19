<?php

namespace App\Http\Controllers\MainBranch;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Country;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $branchId = Session::get('branchId');

        $branch = Branch::where('id', $branchId)->first();

        if (! $branch) {
            return redirect()->route('signin.form')->withErrors(['Branch not found.']);
        }

        $countries = Country::all();

        return view('mainbranch.profile', compact('branch', 'countries'));
    }

    public function update(Request $request)
    {
        $branchId = Session::get('branchId');

        if (!$branchId) {
            return response()->json([
                'status'  => false,
                'message' => 'Branch session expired'
            ], 401);
        }

        $branch = Branch::find($branchId);

        if (!$branch) {
            return response()->json([
                'status'  => false,
                'message' => 'Branch not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'branchName'         => 'required|string|max:255',
            'branchType'         => 'required|in:Sales,WorkShop,Both',
            'address1'           => 'required|string|max:255',
            'address2'           => 'nullable|string|max:255',
            'gstNo'              => 'nullable|string|max:50',
            'cin'                => 'nullable|string|max:50',
            'area'               => 'required|string|max:255',
            'pinCode'            => 'required|numeric',
            'mobileNo'           => 'required|digits_between:10,15',
            'phoneNo'            => 'nullable|digits_between:6,15',
            'countryId'          => 'required|integer',
            'stateId'            => 'required|integer',
            'districtId'         => 'required|integer',
            'cityId'             => 'required|integer',
            'accountHolderName'  => 'nullable|string|max:255',
            'bankName'           => 'nullable|string|max:255',
            'accountNumber'      => 'nullable|string|max:50',
            'ifscCode'           => 'nullable|string|max:20',
            'logoImages'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Handle logo upload
        if ($request->hasFile('logoImages')) {

            // Delete old logo if exists
            if ($branch->logoImages && file_exists(public_path('branch_logo/'.$branch->logoImages))) {
                unlink(public_path('branch_logo/'.$branch->logoImages));
            }

            $file = $request->file('logoImages');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('branch_logo'), $filename);

            $branch->logoImages = $filename;
        }

        $branch->branchName        = $request->branchName;
        $branch->branchType        = $request->branchType;
        $branch->address1          = $request->address1;
        $branch->address2          = $request->address2;
        $branch->gstNo             = $request->gstNo;
        $branch->cin               = $request->cin;
        $branch->area              = $request->area;
        $branch->pinCode           = $request->pinCode;
        $branch->mobileNo          = $request->mobileNo;
        $branch->phoneNo           = $request->phoneNo;
        $branch->countryId         = $request->countryId;
        $branch->stateId           = $request->stateId;
        $branch->districtId        = $request->districtId;
        $branch->cityId            = $request->cityId;
        $branch->accountHolderName = $request->accountHolderName;
        $branch->bankName          = $request->bankName;
        $branch->accountNumber     = $request->accountNumber;
        $branch->ifscCode          = $request->ifscCode;
        $branch->save();

        return response()->json([
            'status'  => true,
            'message' => 'Profile updated successfully'
        ]);
    }
    public function changePassword(Request $request)
    {
        $branchId = Session::get('branchId');

        if (!$branchId) {
            return response()->json([
                'success' => false,
                'message' => 'Branch session expired'
            ], 401);
        }

        $branch = Branch::find($branchId);

        if (!$branch) {
            return response()->json([
                'success' => false,
                'message' => 'Branch not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string|min:6',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'different:current_password',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
            ],
            'new_password_confirmation' => 'required|same:new_password',
        ], [
            'new_password.regex' => 'Password must contain uppercase, lowercase, number and special character',
            'new_password.different' => 'New password cannot be same as current password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (!Hash::check($request->current_password, $branch->password)) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'current_password' => ['Current password is incorrect']
                ]
            ], 422);
        }

        $branch->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }
}